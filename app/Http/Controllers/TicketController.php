<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
class TicketController extends Controller
{
 public function store(Request $request)
    {
        $request->validate([
            'asunto' => 'required|max:255',
            'categoria' => 'required',
            'prioridad' => 'required',
            'descripcion' => 'required',
            'archivo' => 'nullable|file|mimes:jpg,jpeg,png,pdf|max:5120',
        ]);

        try {
                        if (!session('usuario_id')) {
                return redirect('/login')->with('error', 'Tu sesión expiró. Inicia sesión de nuevo.');
            }

            $ubicacionCompleta = "Distrito: {$request->distrito} | Área: {$request->area} | Lugar: {$request->ubicacion_exacta}";

            $usuarioActual = DB::table('usuarios')->where('id', session('usuario_id'))->first();
            $nombreCompleto = $usuarioActual ? ($usuarioActual->nombre . ' ' . $usuarioActual->apellido) : 'Usuario';

            $ticketId = DB::table('tickets')->insertGetId([
                'usuario_id' => session('usuario_id'),
                'distrito' => $request->distrito,
                'categoria' => $request->categoria,
                'subcategoria' => $request->subcategoria,
                'prioridad' => $request->prioridad,
                'asunto' => $request->asunto,
                'descripcion_detallada' => $request->descripcion,
                'ubicacion' => "Distrito: {$request->distrito} | Edificio: {$request->edificio} | Unidad: {$request->departamento_unidad} | Lugar: {$request->ubicacion_exacta}",
                'edificio' => $request->edificio,
                'departamento_unidad' => $request->departamento_unidad,
                'equipo_afectado' => $request->equipo_afectado,
                'tipo_equipo' => $request->tipo_equipo,
                'numero_inventario' => $request->numero_inventario,
                'telefono_contacto' => $request->telefono_contacto,
                'estado'       => 'abierto',
    'fecha_creacion' => now(),
    'fecha_actualizacion' => now(),
]);

// Ahora sí, registra el historial cronológico debajo:
$usuarioActual = DB::table('usuarios')->where('id', session('usuario_id'))->first();
$nombreCompleto = $usuarioActual ? ($usuarioActual->nombre . ' ' . $usuarioActual->apellido) : 'Usuario';

DB::table('tickets_historial')->insert([
    'ticket_id' => $ticketId,
    'usuario_id' => session('usuario_id'),
    'estado_anterior' => 'nuevo',
    'estado_nuevo' => 'abierto',
    'comentario' => "Ticket creado por {$nombreCompleto}. Distrito de {$request->distrito}.",
    'fecha_cambio' => now()
]);
;

            if ($request->hasFile('archivo')) {
                $archivo = $request->file('archivo');
                $rutaGuardada = $archivo->store('adjuntos_tickets', 'public');

                DB::table('tickets_adjuntos')->insert([
                    'ticket_id' => $ticketId,
                    'nombre_archivo' => $archivo->getClientOriginalName(),
                    'ruta_almacenamiento' => $rutaGuardada,
                    'tipo_mime' => $archivo->getClientMimeType(),
                    'tamano_bytes' => $archivo->getSize(),
                ]);
            }

            return redirect('/')->with('exito', '¡Ticket creado exitosamente!');
        } catch (\Exception $e) {
            return redirect('/')->with('error', '❌ Error: ' . $e->getMessage());
        }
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

        if ($rolActual === 'solicitante') {
            $query->where('tickets.usuario_id', session('usuario_id'));
        } elseif ($rolActual === 'tecnico') {
            $query->where('tickets.tecnico_id', session('usuario_id'));
        }

        if ($request->filled('buscar')) {
            $query->where('tickets.asunto', 'ILIKE', '%' . $request->buscar . '%');
        }
        if ($request->filled('estado')) {
            $query->where('tickets.estado', $request->estado);
        }
        if ($request->filled('distrito')) {
            $query->where('solicitante.distrito', $request->distrito);
        }
                if ($request->filled('prioridad')) {
            $query->where('tickets.prioridad', $request->prioridad);
        }
        if ($request->filled('fecha')) {
            $query->whereDate('tickets.fecha_creacion', $request->fecha);
        }


        $tickets = $query->orderBy('tickets.id', 'desc')->get();

        $tecnicos = DB::table('usuarios')
            ->where('rol', 'tecnico')
            ->where('estado', 'activo')
            ->get();

        return view('panel_tickets', compact('tickets', 'tecnicos'));
    }



           public function actualizarEstado(Request $request, int $id)
    {
        if (!session('usuario_id')) {
            return redirect('/login');
        }

        $rolActual = strtolower(trim(session('usuario_rol')));
        $usuarioId = session('usuario_id');

        // 1. Validar permisos por rol
        if (!in_array($rolActual, ['administrador', 'tecnico'])) {
            abort(403, 'Acceso denegado: tu rol no tiene permisos para modificar tickets.');
        }

        try {
            $ticketActual = DB::table('tickets')->where('id', $id)->first();
            if (!$ticketActual) {
                abort(404, 'Ticket no encontrado.');
            }

            // Si es técnico, solo puede modificar sus tickets asignados
            if ($rolActual === 'tecnico' && (int)$ticketActual->tecnico_id !== (int)$usuarioId) {
                abort(403, 'Acceso denegado: solo puedes actualizar los tickets asignados a tu bandeja.');
            }

            // Solo el administrador puede asignar técnicos
            if ($rolActual !== 'administrador' && $request->filled('tecnico_id')) {
                abort(403, 'Acceso denegado: solo el administrador puede asignar técnicos.');
            }

            $estadoNuevo = $request->estado;
            $acciones = [];

            // 2. Preparar arreglo base de actualización
            $datosActualizar = [
                'fecha_actualizacion' => now()
            ];

            // 3. Procesar asignación de técnico y fecha_asignacion ANTES del update
            if ($rolActual === 'administrador' && $request->filled('tecnico_id')) {
                $nuevoTecnicoId = (int)$request->tecnico_id;

                if ($nuevoTecnicoId !== (int)$ticketActual->tecnico_id) {
                    $datosActualizar['tecnico_id'] = $nuevoTecnicoId;
                    $datosActualizar['fecha_asignacion'] = now();

                    $tec = DB::table('usuarios')->where('id', $nuevoTecnicoId)->first();
                    if ($tec) {
                        $acciones[] = "Ticket asignado al técnico {$tec->nombre} {$tec->apellido}.";
                    }

                    // Si estaba abierto y no eligieron otro estado manual, pasa a asignado
                    if ($ticketActual->estado === 'abierto' && $estadoNuevo === 'abierto') {
                        $estadoNuevo = 'asignado';
                    }
                } elseif (!$ticketActual->fecha_asignacion) {
                    $datosActualizar['fecha_asignacion'] = now();
                }
            }

            // 4. Registrar fecha_inicio_atencion estrictamente al pasar a 'en_proceso'
            if ($estadoNuevo === 'en_proceso' && !$ticketActual->fecha_inicio_atencion) {
                $datosActualizar['fecha_inicio_atencion'] = now();
            }

            // 5. Registrar fecha_resolucion al pasar a 'resuelto'
            if ($estadoNuevo === 'resuelto' && !$ticketActual->fecha_resolucion) {
                $datosActualizar['fecha_resolucion'] = now();
            }

            $datosActualizar['estado'] = $estadoNuevo;

            // 6. Ejecutar UN SOLO update() con todos los datos y fechas listos
            DB::table('tickets')->where('id', $id)->update($datosActualizar);

            // 7. Armar descripción cronológica para el historial
            if ($estadoNuevo !== $ticketActual->estado) {
                if ($estadoNuevo === 'en_proceso') {
                    $acciones[] = "Técnico inició la atención (En proceso).";
                } elseif ($estadoNuevo === 'en_espera') {
                    $acciones[] = "Atención puesta en espera.";
                } elseif ($estadoNuevo === 'resuelto') {
                    $acciones[] = "Ticket marcado como resuelto.";
                } elseif ($estadoNuevo === 'cancelado') {
                    $acciones[] = "Solicitud cancelada.";
                } else {
                    $acciones[] = "Estado cambiado a " . strtoupper(str_replace('_', ' ', $estadoNuevo)) . ".";
                }
            }

            if ($request->filled('comentario')) {
                $acciones[] = "Comentario: \"{$request->comentario}\"";
            }

            $comentarioFinal = count($acciones) > 0
                ? implode(' ', $acciones)
                : 'Actualización registrada desde el Panel de Soporte Técnico.';

            DB::table('tickets_historial')->insert([
                'ticket_id' => $id,
                'usuario_id' => $usuarioId,
                'estado_anterior' => $ticketActual->estado,
                'estado_nuevo' => $estadoNuevo,
                'comentario' => $comentarioFinal,
                'fecha_cambio' => now()
            ]);

            return redirect('/panel');
        } catch (\Exception $e) {
            return "Error al actualizar estado: " . $e->getMessage();
        }
    }

        public function show(int $id)
    {
        if (!session('usuario_id')) {
            return redirect('/login');
        }

        $ticket = DB::table('tickets')
            ->join('usuarios as solicitante', 'tickets.usuario_id', '=', 'solicitante.id')
            ->leftJoin('usuarios as tecnico', 'tickets.tecnico_id', '=', 'tecnico.id')
            ->select(
                'tickets.*',
                'solicitante.nombre as reportado_por',
                'solicitante.apellido',
                'solicitante.distrito',
                'tecnico.nombre as tecnico_nombre',
                'tecnico.apellido as tecnico_apellido'
            )
            ->where('tickets.id', $id)
            ->first();

        if (!$ticket) {
            abort(404, 'El ticket solicitado no existe.');
        }

        $rolActual = strtolower(trim(session('usuario_rol')));
        $usuarioId = session('usuario_id');

        if ($rolActual === 'solicitante' && (int)$ticket->usuario_id !== (int)$usuarioId) {
            abort(403, 'Acceso denegado: no tienes permiso para consultar este ticket.');
        }

        if ($rolActual === 'tecnico' && (int)$ticket->tecnico_id !== (int)$usuarioId) {
            abort(403, 'Acceso denegado: este ticket no está asignado a tu usuario.');
        }

                        $historial = DB::table('tickets_historial')
            ->join('usuarios', 'tickets_historial.usuario_id', '=', 'usuarios.id')
            ->select(
                'tickets_historial.*',
                'usuarios.nombre as modificado_por',
                'usuarios.apellido',
                'usuarios.rol',
                'usuarios.rol as rol_usuario'
            )
            ->where('tickets_historial.ticket_id', $id)
            ->orderBy('tickets_historial.fecha_cambio', 'asc')
            ->get();
        $adjuntos = DB::table('tickets_adjuntos')
            ->where('ticket_id', $id)
            ->get();

        return view('detalle_ticket', compact('ticket', 'historial', 'adjuntos'));
    }

    public function listarUsuarios()
    {
        if (!session('usuario_id')) {
            return redirect('/login');
        }

        if (session('usuario_rol') !== 'administrador' && session('usuario_rol') !== 'admin') {
            return redirect('/')->with('error', ' Acceso denegado. Solo los administradores pueden gestionar cuentas.');
        }

        $usuarios = DB::table('usuarios')->orderBy('id', 'asc')->get();
        return view('usuarios', compact('usuarios'));
    }

    public function cambiarEstadoUsuario(int $id)
    {
        if (session('usuario_rol') !== 'administrador' && session('usuario_rol') !== 'admin') {
            return redirect('/')->with('error', 'Acción no autorizada.');
        }

        // Evita que el administrador se bloquee a sí mismo por accidente
        if ($id === session('usuario_id')) {
            return redirect('/usuarios');
        }

        $usuario = DB::table('usuarios')->where('id', $id)->first();
        $nuevoEstado = ($usuario->estado === 'activo') ? 'inactivo' : 'activo';

        DB::table('usuarios')->where('id', $id)->update([
            'estado' => $nuevoEstado,
            'fecha_de_actualizacion' => now()
        ]);

        return redirect('/usuarios');
    }
    public function dashboard()
    {
        if (!session('usuario_id')) {
            return redirect('/login');
        }

        $rolActual = strtolower(trim(session('usuario_rol')));
        if (!in_array($rolActual, ['administrador', 'solicitante', 'tecnico'])) {
            return redirect('/panel')->with('error', '⛔ No tienes permisos para ver las estadísticas globales.');
        }

        try {
            $totalTickets = DB::table('tickets')->count();
            $abiertos = DB::table('tickets')->where('estado', 'abierto')->count();
            $pendientes = DB::table('tickets')->whereIn('estado', ['pendiente', 'asignado'])->count();
            $resueltos = DB::table('tickets')->whereIn('estado', ['resuelto', 'cerrado'])->count();

            $porDistrito = DB::table('tickets')
                ->join('usuarios', 'tickets.usuario_id', '=', 'usuarios.id')
                ->select('usuarios.distrito', DB::raw('count(tickets.id) as total'))
                ->groupBy('usuarios.distrito')
                ->orderBy('total', 'desc')
                ->get();

            $porCategoria = DB::table('tickets')
                ->select('categoria', DB::raw('count(id) as total'))
                ->groupBy('categoria')
                ->get();

            return view('dashboard', compact(
                'totalTickets', 'abiertos', 'pendientes', 'resueltos', 'porDistrito', 'porCategoria'
            ));
        } catch (\Exception $e) {
            return "Error al cargar estadísticas: " . $e->getMessage();
        }
    }
        public function exportarExcel(Request $request)
    {
        if (!session('usuario_id')) {
            return redirect('/login');
        }

        $rolActual = strtolower(trim(session('usuario_rol')));
        if (!in_array($rolActual, ['administrador', 'tecnico'])) {
            return redirect('/panel');
        }

        $query = DB::table('tickets')
            ->join('usuarios as solicitante', 'tickets.usuario_id', '=', 'solicitante.id')
            ->leftJoin('usuarios as tecnico', 'tickets.tecnico_id', '=', 'tecnico.id')
            ->select(
                'tickets.id',
                'tickets.asunto',
                'tickets.categoria',
                'tickets.prioridad',
                'tickets.estado',
                'tickets.ubicacion',
                'tickets.fecha_creacion',
                'solicitante.nombre as sol_nombre',
                'solicitante.apellido as sol_apellido',
                'solicitante.distrito',
                'tecnico.nombre as tec_nombre',
                'tecnico.apellido as tec_apellido'
            );

        if ($rolActual === 'tecnico') {
            $query->where('tickets.tecnico_id', session('usuario_id'));
        }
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
        $nombreArchivo = 'Reporte_Tickets_SSS_' . date('Y-m-d_His') . '.xls';
        $fechaGeneracion = date('d/m/Y h:i A');

        $html = '
        <html xmlns:x="urn:schemas-microsoft-com:office:excel">
        <head>
            <meta http-equiv="Content-Type" content="text/html; charset=utf-8">
            <style>
                body { font-family: Calibri, Arial, sans-serif; }
                .titulo { background-color: #000060; color: #ffffff; font-size: 16pt; font-weight: bold; text-align: center; padding: 12px; }
                .subtitulo { background-color: #CAFBFF; color: #000060; font-size: 11pt; font-weight: bold; text-align: center; padding: 8px; }
                th { background-color: #001BA0; color: #ffffff; font-weight: bold; border: 1px solid #000060; padding: 10px; text-align: center; }
                td { border: 1px solid #cbd5e1; padding: 8px; vertical-align: middle; }
                .texto-plano { mso-number-format:"\@"; text-align: center; }
                .centro { text-align: center; font-weight: bold; }
            </style>
        </head>
        <body>
            <table>
                <tr>
                    <td colspan="10" class="titulo">ALCALDÍA MUNICIPAL DE SAN SALVADOR SUR</td>
                </tr>
                <tr>
                    <td colspan="10" class="subtitulo">REPORTE DE SOPORTE TÉCNICO (TI) — Generado el: ' . $fechaGeneracion . '</td>
                </tr>
                <tr><td colspan="10"></td></tr>
                <thead>
                    <tr>
                        <th width="80">ID Ticket</th>
                        <th width="250">Asunto del Reporte</th>
                        <th width="130">Categoría</th>
                        <th width="110">Prioridad</th>
                        <th width="110">Estado</th>
                        <th width="180">Solicitante</th>
                        <th width="150">Distrito</th>
                        <th width="320">Ubicación Específica</th>
                        <th width="180">Técnico Asignado</th>
                        <th width="170">Fecha de Creación</th>
                    </tr>
                </thead>
                <tbody>';

        foreach ($tickets as $t) {
            $tecnico = $t->tec_nombre ? ($t->tec_nombre . ' ' . $t->tec_apellido) : 'Sin asignar';
            $fechaFormateada = $t->fecha_creacion ? date('d/m/Y h:i A', strtotime($t->fecha_creacion)) : '';

            $html .= '
                    <tr>
                        <td class="centro">#' . $t->id . '</td>
                        <td>' . htmlspecialchars($t->asunto) . '</td>
                        <td class="centro">' . htmlspecialchars($t->categoria) . '</td>
                        <td class="centro">' . strtoupper($t->prioridad) . '</td>
                        <td class="centro">' . strtoupper($t->estado) . '</td>
                        <td>' . htmlspecialchars($t->sol_nombre . ' ' . $t->sol_apellido) . '</td>
                        <td>' . htmlspecialchars($t->distrito) . '</td>
                        <td>' . htmlspecialchars($t->ubicacion) . '</td>
                        <td>' . htmlspecialchars($tecnico) . '</td>
                        <td class="texto-plano">' . $fechaFormateada . '</td>
                    </tr>';
        }

        $html .= '
                </tbody>
            </table>
        </body>
        </html>';

        return response($html, 200, [
            'Content-Type' => 'application/vnd.ms-excel; charset=UTF-8',
            'Content-Disposition' => "attachment; filename=\"$nombreArchivo\"",
        ]);
    }


}

