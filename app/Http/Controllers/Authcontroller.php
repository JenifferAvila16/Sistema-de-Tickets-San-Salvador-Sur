<?php

namespace App\Http\Controllers;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\Mail;


use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\DB;



class AuthController extends Controller
{
    public function showLogin()
    {
        return view('login');
    }

        public function login(Request $request)
    {
        $usuario = DB::table('usuarios')->where('correo_institucional', $request->correo)->first();

        if ($usuario && Hash::check($request->password, $usuario->contrasena_hash)) {
            if ($usuario->estado !== 'activo') {
                return back()->with('error', 'Tu cuenta ha sido suspendida por el administrador.');
            }

            session([
                'usuario_id' => $usuario->id,
                'usuario_nombre' => $usuario->nombre . ' ' . $usuario->apellido,
                'usuario_rol' => $usuario->rol
            ]);

            return redirect('/');
        }

        return back()->with('error', 'Correo institucional o contraseña incorrectos.');
    }


    public function logout()
    {
        session()->flush();
        return redirect('/login');
    }
        //  formulario de auto-registro
    public function showRegister()
    {
        return view('register');
    }

    //nuevo usuario  guardado en la base de datos
       // Registro público de empleados
    public function register(Request $request)
    {
        $request->validate([
            'nombre' => 'required',
            'apellido' => 'required',
            'cargo' => 'required',
            'departamento_unidad' => 'required',
            'distrito' => 'required',
            'correo' => 'required|email|unique:usuarios,correo_institucional',
            'telefono' => 'required',
            'nombre_solicitante' => 'required|unique:usuarios,nombre_solicitante',
            'password' => 'required|min:6'
        ]);

        DB::table('usuarios')->insert([
            'nombre' => $request->nombre,
            'apellido' => $request->apellido,
            'cargo' => $request->cargo,
            'departamento_unidad' => $request->departamento_unidad,
            'distrito' => $request->distrito,
            'correo_institucional' => $request->correo,
            'telefono' => $request->telefono,
            'nombre_solicitante' => $request->nombre_solicitante,
            'contrasena_hash' => Hash::make($request->password),
            'rol' => 'solicitante',
            'estado' => 'activo',
            'fecha_creacion' => now(),
            'fecha_de_actualizacion' => now()
        ]);

        return redirect('/login')->with('exito', '✅ Cuenta creada exitosamente. Ya puedes iniciar sesión.');
    }

    // Crear usuario desde el panel de Administrador
    public function store(Request $request)
    {
        $request->validate([
            'nombre' => 'required|string|max:255',
            'apellido' => 'required|string|max:255',
            'cargo' => 'required|string|max:255',
            'departamento_unidad' => 'required|string|max:255',
            'distrito' => 'required|string|max:255',
            'correo' => 'required|email|unique:usuarios,correo_institucional',
            'telefono' => 'required|string|max:50',
            'nombre_solicitante' => 'required|string|unique:usuarios,nombre_solicitante',
            'rol' => 'required|in:solicitante,tecnico,administrador',
            'password' => 'required|string|min:6'
        ]);

        DB::table('usuarios')->insert([
            'nombre' => $request->nombre,
            'apellido' => $request->apellido,
            'cargo' => $request->cargo,
            'departamento_unidad' => $request->departamento_unidad,
            'distrito' => $request->distrito,
            'correo_institucional' => $request->correo,
            'telefono' => $request->telefono,
            'nombre_solicitante' => $request->nombre_solicitante,
            'contrasena_hash' => Hash::make($request->password),
            'rol' => $request->rol,
            'estado' => 'activo',
            'fecha_creacion' => now(),
            'fecha_de_actualizacion' => now()
        ]);

        return back()->with('exito', '✅ Usuario creado exitosamente.');
    }



        public function index(Request $request)
    {
        if (!session('usuario_id')) {
            return redirect('/login');
        }

        $query = DB::table('tickets')
            ->join('usuarios as solicitante', 'tickets.usuario_id', '=', 'solicitante.id')
            ->leftJoin('usuarios as tecnico', 'tickets.tecnico_id', '=', 'tecnico.id')
            ->select(
                'tickets.*',
                'solicitante.nombre as reportado_por',
                'solicitante.apellido',
                'solicitante.distrito',
                'tecnico.nombre as tecnico_nombre',
                'tecnico.apellido as tecnico_apellido'
            );

        $rolActual = strtolower(trim(session('usuario_rol')));

        // 1. Si es solicitante, ve solo los tickets que él creó
        if ($rolActual === 'solicitante') {
            $query->where('tickets.usuario_id', session('usuario_id'));
        }
        // 2. Si es técnico, ve solo los tickets que le asignaron
        elseif ($rolActual === 'tecnico') {
            $query->where('tickets.tecnico_id', session('usuario_id'));
        }
        // 3. Si es administrador, ve todos los tickets sin restricción

        if ($request->filled('buscar')) {
            $query->where('tickets.asunto', 'ILIKE', '%' . $request->buscar . '%');
        }
        if ($request->filled('estado')) {
            $query->where('tickets.estado', $request->estado);
        }
        if ($request->filled('distrito')) {
            $query->where('solicitante.distrito', $request->distrito);
        }

        $tickets = $query->orderBy('tickets.id', 'desc')->get();

        // Listado de técnicos activos para el selector del Administrador
        $tecnicos = DB::table('usuarios')
            ->where('rol', 'tecnico')
            ->where('estado', 'activo')
            ->get();

        return view('panel_tickets', compact('tickets', 'tecnicos'));
    }

    // Listado de  usuarios para el Administrador
    public function listarUsuarios(Request $request)
    {
        $this->verificarAdmin();
        $query = DB::table('usuarios');

        if ($request->filled('buscar')) {
            $query->where(function ($q) use ($request) {
                $q->where('nombre', 'ILIKE', '%' . $request->buscar . '%')
                ->orWhere('apellido', 'ILIKE', '%' . $request->buscar . '%')
                ->orWhere('correo_institucional', 'ILIKE', '%' . $request->buscar . '%');
            });
        }

        if ($request->filled('rol')) {
            $query->where('rol', $request->rol);
        }

        if ($request->filled('distrito')) {
            $query->where('distrito', $request->distrito);
        }

        $usuarios = $query->orderBy('id', 'asc')->get();

        return view('usuarios', compact('usuarios'));
    }
    //  formulario para pedir recuperación por correo
    public function showOlvidePassword()
    {
        $action = e(url()->current());
        $token = e(csrf_token());

        $html = <<<HTML
<!doctype html>
<html lang="es">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Recuperar contraseña</title>
</head>
<body>
    <main>
        <h1>Recuperar contraseña</h1>
        <form method="POST" action="{$action}">
            <input type="hidden" name="_token" value="{$token}">
            <label for="correo">Correo institucional</label>
            <input id="correo" type="email" name="correo" required>
            <button type="submit">Enviar enlace</button>
        </form>
    </main>
</body>
</html>
HTML;

        return response($html);
    }

    public function enviarEnlacePassword(Request $request)
    {
        $request->validate(['correo' => 'required|email']);

        $usuario = DB::table('usuarios')->where('correo_institucional', $request->correo)->first();

        if (!$usuario) {
            return back()->with('error', 'No encontramos ninguna cuenta registrada con ese correo institucional.');
        }

        $token = Str::random(60);

        DB::table('password_reset_tokens')->updateOrInsert(
            ['email' => $request->correo],
            ['token' => $token, 'created_at' => now()]
        );

        $enlace = url('/restablecer-password/' . $token . '?email=' . urlencode($request->correo));
        /* recuperación de contraseña */
        Mail::raw("Hola {$usuario->nombre},\n\nRecibimos una solicitud para restablecer tu contraseña en el Sistema de Tickets de la Alcaldía San Salvador Sur.\n\nHaz clic en el siguiente enlace para crear tu nueva contraseña:\n{$enlace}\n\nSi no solicitaste este cambio, ignora este mensaje.", function ($message) use ($request) {
            $message->to($request->correo)
                    ->subject('Recuperación de Contraseña - Soporte TI San Salvador Sur');
        });

        return back()->with('exito', ' Te hemos enviado un enlace de recuperación a tu correo institucional.');
    }
    public function showRestablecerPassword(Request $request, string $token)
    {
        return view('restablecer_password', ['token' => $token, 'email' => $request->email]);
    }
    public function actualizarPassword(Request $request)
    {
        $request->validate([
            'token' => 'required',
            'correo' => 'required|email',
            'password' => 'required|min:6|confirmed'
        ]);

        $registro = DB::table('password_reset_tokens')
            ->where('email', $request->correo)
            ->where('token', $request->token)
            ->first();

        if (!$registro) {
            return back()->with('error', 'El enlace de recuperación es inválido o ya expiró.');
        }

        DB::table('usuarios')
            ->where('correo_institucional', $request->correo)
            ->update([
                'contrasena_hash' => Hash::make($request->password),
                'fecha_de_actualizacion' => now()
            ]);

        DB::table('password_reset_tokens')->where('email', $request->correo)->delete();

        return redirect('/login')->with('exito', ' ¡Contraseña actualizada con éxito! Ya puedes iniciar sesión.');
    }
    // Crear usuario directamente desde el panel de Administrador
    public function crearUsuarioAdmin(Request $request)
    {
        $this->verificarAdmin();
        $request->validate([
            'nombre' => 'required',
            'apellido' => 'required',
            'cargo' => 'required',
            'departamento_unidad' => 'required',
            'distrito' => 'required',
            'correo' => 'required|email|unique:usuarios,correo_institucional',
            'telefono' => 'required',
            'nombre_solicitante' => 'required|unique:usuarios,nombre_solicitante',
            'rol' => 'required',
            'password' => 'required|min:6'
        ]);

        DB::table('usuarios')->insert([
            'nombre' => $request->nombre,
            'apellido' => $request->apellido,
            'cargo' => $request->cargo,
            'departamento_unidad' => $request->departamento_unidad,
            'distrito' => $request->distrito,
            'correo_institucional' => $request->correo,
            'telefono' => $request->telefono,
            'nombre_solicitante' => $request->nombre_solicitante,
            'contrasena_hash' => Hash::make($request->password),
            'rol' => $request->rol,
            'estado' => 'activo',
            'fecha_creacion' => now(),
            'fecha_de_actualizacion' => now()
        ]);

        return back()->with('exito', '✅ Usuario creado exitosamente.');
    }
        // Editar usuario desde el panel de Administrador
    public function editarUsuarioAdmin(Request $request, int $id)
    {
        $this->verificarAdmin();
        $datos = [
            'nombre' => $request->nombre,
            'apellido' => $request->apellido,
            'correo_institucional' => $request->correo,
            'distrito' => $request->distrito,
            'rol' => $request->rol,
            'fecha_de_actualizacion' => now()
        ];

        if ($request->filled('cargo')) {
            $datos['cargo'] = $request->cargo;
        }
        if ($request->filled('departamento_unidad')) {
            $datos['departamento_unidad'] = $request->departamento_unidad;
        }
        if ($request->filled('telefono')) {
            $datos['telefono'] = $request->telefono;
        }
        if ($request->filled('nombre_solicitante')) {
            $datos['nombre_solicitante'] = $request->nombre_solicitante;
        }
        if ($request->filled('nueva_password')) {
            $datos['contrasena_hash'] = Hash::make($request->nueva_password);
        }

        DB::table('usuarios')->where('id', $id)->update($datos);

        return back()->with('exito', '✅ Datos del usuario actualizados correctamente.');
    }
    // Mostrar formulario de Mi Perfil
        public function showPerfil()
    {
        if (!session('usuario_id')) {
            return redirect('/login');
        }

        $usuario = DB::table('usuarios')->where('id', session('usuario_id'))->first();
        return view('mi_perfil', compact('usuario'));
    }
    // Actualizar datos personales y contraseña propia
    public function updatePerfil(Request $request)
{
    if (!session('usuario_id')) {
        return redirect('/login');
    }
        $request->validate([
            'nombre' => 'required',
            'apellido' => 'required',
            'cargo' => 'required',
            'departamento_unidad' => 'required',
            'telefono' => 'required',
            'nueva_password' => 'nullable|min:6|confirmed'
        ]);

        $datos = [
            'nombre' => $request->nombre,
            'apellido' => $request->apellido,
            'cargo' => $request->cargo,
            'departamento_unidad' => $request->departamento_unidad,
            'telefono' => $request->telefono,
            'fecha_de_actualizacion' => now()
        ];

        // Si escribió una contraseña nueva, la encripta y guarda
        if ($request->filled('nueva_password')) {
            $datos['contrasena_hash'] = Hash::make($request->nueva_password);
        }

        DB::table('usuarios')->where('id', session('usuario_id'))->update($datos);

        // Actualiza el nombre en la sesión por si lo modificó
        session(['usuario_nombre' => $request->nombre . ' ' . $request->apellido]);

        return back()->with('exito', '✅ Tu perfil ha sido actualizado correctamente.');
    }
        private function verificarAdmin()
    {
        if (!session('usuario_id')) {
            abort(403, 'Debes iniciar sesión.');
        }

        if (strtolower(trim(session('usuario_rol'))) !== 'administrador') {
            abort(403, 'Acceso denegado: esta acción requiere privilegios de Administrador.');
        }
    }
        public function cambiarEstadoUsuario(int $id)
    {
        $this->verificarAdmin();

        $usuario = DB::table('usuarios')->where('id', $id)->first();
        if (!$usuario) {
            return back()->with('error', 'Usuario no encontrado.');
        }

        // Evitar que el administrador se desactive a sí mismo por accidente
        if ((int)$id === (int)session('usuario_id')) {
            return back()->with('error', 'No puedes desactivar tu propia cuenta de administrador.');
        }

        $nuevoEstado = ($usuario->estado === 'activo') ? 'inactivo' : 'activo';

        DB::table('usuarios')->where('id', $id)->update([
            'estado' => $nuevoEstado,
            'fecha_de_actualizacion' => now()
        ]);
        return back()->with('exito', 'Estado del usuario actualizado a ' . strtoupper($nuevoEstado) . '.');
    }
}


