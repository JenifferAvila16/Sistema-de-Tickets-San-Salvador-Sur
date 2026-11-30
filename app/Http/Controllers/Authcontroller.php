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
    public function register(Request $request)
    {
        $request->validate([
            'nombre' => 'required|max:100',
            'apellido' => 'required|max:100',
            'cargo' => 'required|max:100',
            'departamento_unidad' => 'required|max:100',
            'distrito' => 'required',
            'telefono' => 'required|max:20',
            'correo_institucional' => 'required|email|unique:usuarios,correo_institucional',
            'password' => 'required|min:6'
        ]);

        DB::table('usuarios')->insert([
            'nombre' => $request->nombre,
            'apellido' => $request->apellido,
            'cargo' => $request->cargo,
            'departamento_unidad' => $request->departamento_unidad,
            'distrito' => $request->distrito,
            'correo_institucional' => $request->correo_institucional,
            'telefono' => $request->telefono,
            'nombre_solicitante' => $request->nombre . ' ' . $request->apellido,
            'contrasena_hash' => Hash::make($request->password),

            'rol' => 'solicitante',
            'estado' => 'activo',
            'fecha_creacion' => now(),
            'fecha_de_actualizacion' => now()
        ]);

        return redirect('/login')->with('exito', 'Cuenta creada con éxito. Ya puedes iniciar sesión.');
    }
        public function index(Request $request)
    {
        if (!session('usuario_id')) {
            return redirect('/login');
        }

        $query = DB::table('tickets')
            ->join('usuarios', 'tickets.usuario_id', '=', 'usuarios.id')
            ->select('tickets.*', 'usuarios.nombre as reportado_por', 'usuarios.apellido', 'usuarios.distrito');

        // Si es empleado solicitante, ve únicamente sus propios reportes
        if (session('usuario_rol') === 'solicitante') {
            $query->where('tickets.usuario_id', session('usuario_id'));
        }

        if ($request->filled('buscar')) {
            $query->where('tickets.asunto', 'ILIKE', '%' . $request->buscar . '%');
        }

        if ($request->filled('estado')) {
            $query->where('tickets.estado', $request->estado);
        }

        if ($request->filled('distrito')) {
            $query->where('usuarios.distrito', $request->distrito);
        }

        $tickets = $query->orderBy('tickets.id', 'desc')->get();

        return view('panel_tickets', compact('tickets'));
    }


    // Listado de  usuarios para el Administrador
    public function listarUsuarios()
    {
        if (!session('usuario_id')) return redirect('/login');

        $usuarios = DB::table('usuarios')->orderBy('id', 'asc')->get();
        return view('usuarios', compact('usuarios'));
    }

    public function cambiarEstadoUsuario(int $id)
    {
        $usuario = DB::table('usuarios')->where('id', $id)->first();
        $nuevoEstado = ($usuario->estado === 'activo') ? 'inactivo' : 'activo';

        DB::table('usuarios')->where('id', $id)->update([
            'estado' => $nuevoEstado,
            'fecha_de_actualizacion' => now()
        ]);

        return redirect('/usuarios');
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

}


