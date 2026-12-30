<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
class TicketController extends Controller
{
    public function store(Request $request)
    {
        if (!session('usuario_id')) {
            return redirect('/login');
        }

        $request->validate([
            'categoria' => 'required|string|max:100',
            'subcategoria' => 'nullable|string|max:100',
            'prioridad' => 'required|in:baja,media,alta,urgente',
            'asunto' => 'required|string|max:200',
            'descripcion' => 'required|string',
            'distrito' => 'required|string|max:100',
            'edificio' => 'nullable|string|max:120',
            'departamento_unidad' => 'nullable|string|max:120',
            'equipo_afectado' => 'nullable|string|max:120',
            'tipo_equipo' => 'nullable|string|max:100',
            'numero_inventario' => 'nullable|string|max:80',
            'telefono_contacto' => 'nullable|string|max:30',
            'ubicacion_exacta' => 'required|string|max:150',
            'adjuntos.*' => 'nullable|file|mimes:jpg,jpeg,png,pdf,doc,docx,xls,xlsx|max:5120',
        ]);

        try {
            $ticketId = DB::table('tickets')->insertGetId([
                'usuario_id' => session('usuario_id'),
                'categoria' => $request->categoria,
                'subcategoria' => $request->subcategoria,
                'prioridad' => strtolower(trim($request->prioridad)),
                'asunto' => $request->asunto,
                'descripcion_detallada' => $request->descripcion,
                'ubicacion' => "Distrito: {$request->distrito} | Edificio: {$request->edificio} | Unidad: {$request->departamento_unidad} | Lugar: {$request->ubicacion_exacta}",
                'edificio' => $request->edificio,
                'departamento_unidad' => $request->departamento_unidad,
                'equipo_afectado' => $request->equipo_afectado,
                'tipo_equipo' => $request->tipo_equipo,
                'numero_inventario' => $request->numero_inventario,
                'telefono_contacto' => $request->telefono_contacto,
                'estado' => 'abierto',
                'fecha_creacion' => now(),
                'fecha_actualizacion' => now(),
            ]);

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

            if ($request->hasFile('adjuntos')) {
                foreach ($request->file('adjuntos') as $archivo) {
                    if ($archivo->isValid()) {
                        $ruta = $archivo->store('adjuntos_tickets', 'public');
                        DB::table('tickets_adjuntos')->insert([
                            'ticket_id' => $ticketId,
                            'nombre_archivo' => $archivo->getClientOriginalName(),
                            'ruta_almacenamiento' => $ruta,
                            'tipo_mime' => $archivo->getClientMimeType(),
                            'tamano_bytes' => $archivo->getSize(),
                            'fecha_subida' => now()
                        ]);
                    }
                }
            }

            return redirect('/')->with('exito', 'Ticket creado correctamente con código TK-' . str_pad($ticketId, 5, '0', STR_PAD_LEFT));
        } catch (\Exception $e) {
            return back()->withInput()->withErrors(['error' => 'Error al guardar el ticket: ' . $e->getMessage()]);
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
                if ($request->filled('distrito')) {
            $distritoFiltro = $request->distrito;
            $query->where(function ($q) use ($distritoFiltro) {
                $q->where('tickets.ubicacion', 'ILIKE', '%' . $distritoFiltro . '%')
                ->orWhere('solicitante.distrito', $distritoFiltro);
            });
        }

        if ($request->filled('prioridad')) {
            $query->whereRaw('LOWER(TRIM(tickets.prioridad)) = ?', [strtolower(trim($request->prioridad))]);
        }



        $tickets = $query->orderBy('tickets.id', 'desc')->get();

        $tecnicos = DB::table('usuarios')
            ->where('rol', 'tecnico')
            ->where('estado', 'activo')
            ->get();

        return view('panel_tickets', compact('tickets', 'tecnicos'));
    }

    public function listarUsuarios(Request $request)
    {
        if (!session('usuario_id')) {
            return redirect('/login');
        }

        if (strtolower(trim(session('usuario_rol'))) !== 'administrador') {
            abort(403, 'Acceso denegado: solo el administrador puede listar usuarios.');
        }

        $query = DB::table('usuarios');

        if ($request->filled('buscar')) {
            $termino = '%' . trim($request->buscar) . '%';
            $query->where(function ($q) use ($termino) {
                $q->where('nombre', 'ILIKE', $termino)
            ->orWhere('apellido', 'ILIKE', $termino)
            ->orWhere('correo_institucional', 'ILIKE', $termino)
            ->orWhere('nombre_solicitante', 'ILIKE', $termino);
            });
        }

        if ($request->filled('rol')) {
            $query->whereRaw('LOWER(TRIM(rol)) = ?', [strtolower(trim($request->rol))]);
        }

        if ($request->filled('distrito')) {
            $query->where('distrito', $request->distrito);
        }

        $usuarios = $query->orderBy('id', 'asc')->get();

        return view('usuarios', compact('usuarios'));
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
                'usuarios.rol'
            )
            ->where('tickets_historial.ticket_id', $id)
            ->orderBy('tickets_historial.fecha_cambio', 'asc')
            ->get();

        $adjuntos = DB::table('tickets_adjuntos')
            ->where('ticket_id', $id)
            ->get();

        return view('detalle_ticket', compact('ticket', 'historial', 'adjuntos'));
    }

    public function actualizarEstado(Request $request, int $id)
    {
        // 1. Autenticación
        if (!session('usuario_id')) {
            return redirect('/login');
        }

        // 2. Autorización por rol
        $rolActual = strtolower(trim(session('usuario_rol')));
        $usuarioId = session('usuario_id');

        if (!in_array($rolActual, ['administrador', 'tecnico'])) {
            abort(403, 'Acceso denegado: tu rol no tiene permisos para modificar tickets.');
        }

        // 3. Validación de estado permitido y técnico activo
        $estadosPermitidos = ['abierto', 'asignado', 'en_proceso', 'en_espera', 'resuelto', 'cerrado', 'cancelado'];
        if (!in_array($request->estado, $estadosPermitidos)) {
            return back()->withErrors(['estado' => 'El estado seleccionado no es válido.']);
        }

        if ($request->filled('tecnico_id')) {
            if ($rolActual !== 'administrador') {
                abort(403, 'Acceso denegado: solo el administrador puede asignar técnicos.');
            }

            $tecnicoValido = DB::table('usuarios')
                ->where('id', (int)$request->tecnico_id)
                ->where('rol', 'tecnico')
                ->where('estado', 'activo')
                ->exists();

            if (!$tecnicoValido) {
                return back()->withErrors(['tecnico_id' => 'El técnico seleccionado no existe o está inactivo.']);
            }
        }

        // 4. Buscar ticket y verificar propiedad del técnico ANTES del try
        $ticketActual = DB::table('tickets')->where('id', $id)->first();
        if (!$ticketActual) {
            abort(404, 'Ticket no encontrado.');
        }

        if ($rolActual === 'tecnico' && (int)$ticketActual->tecnico_id !== (int)$usuarioId) {
            abort(403, 'Acceso denegado: solo puedes actualizar los tickets asignados a tu bandeja.');
        }

        try {
            $estadoNuevo = $request->estado;
            $acciones = [];

            // 5. Preparar actualización y fechas de trazabilidad
            $datosActualizar = [
                'fecha_actualizacion' => now()
            ];

            // Asignación de técnico y fecha_asignacion
            if ($rolActual === 'administrador' && $request->filled('tecnico_id')) {
                $nuevoTecnicoId = (int)$request->tecnico_id;

                if ($nuevoTecnicoId !== (int)$ticketActual->tecnico_id) {
                    $datosActualizar['tecnico_id'] = $nuevoTecnicoId;
                    $datosActualizar['fecha_asignacion'] = now();

                    $tec = DB::table('usuarios')->where('id', $nuevoTecnicoId)->first();
                    if ($tec) {
                        $acciones[] = "Ticket asignado al técnico {$tec->nombre} {$tec->apellido}.";
                    }

                    if ($ticketActual->estado === 'abierto' && $estadoNuevo === 'abierto') {
                        $estadoNuevo = 'asignado';
                    }
                } elseif (!$ticketActual->fecha_asignacion) {
                    $datosActualizar['fecha_asignacion'] = now();
                }
            }

            // Fecha de inicio de atención al pasar a 'en_proceso'
            if ($estadoNuevo === 'en_proceso' && !$ticketActual->fecha_inicio_atencion) {
                $datosActualizar['fecha_inicio_atencion'] = now();
            }

            // Fecha de resolución al pasar a 'resuelto'
            if ($estadoNuevo === 'resuelto' && !$ticketActual->fecha_resolucion) {
                $datosActualizar['fecha_resolucion'] = now();
            }

            $datosActualizar['estado'] = $estadoNuevo;

            // 6. Guardar actualización del ticket
            DB::table('tickets')->where('id', $id)->update($datosActualizar);

            // 7. Construir comentario cronológico detallado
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

            // 8. Registrar en historial cronológico
            DB::table('tickets_historial')->insert([
                'ticket_id' => $id,
                'usuario_id' => $usuarioId,
                'estado_anterior' => $ticketActual->estado,
                'estado_nuevo' => $estadoNuevo,
                'comentario' => $comentarioFinal,
                'fecha_cambio' => now()
            ]);

            return redirect('/panel')->with('exito', 'Ticket actualizado correctamente.');
        } catch (\Exception $e) {
            return "Error al actualizar estado: " . $e->getMessage();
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
                'tickets.fecha_resolucion',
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
            $distritoFiltro = $request->distrito;
            $query->where(function ($q) use ($distritoFiltro) {
                $q->where('tickets.ubicacion', 'ILIKE', '%' . $distritoFiltro . '%')
                  ->orWhere('solicitante.distrito', $distritoFiltro);
            });
        }
        if ($request->filled('prioridad')) {
            $query->whereRaw('LOWER(TRIM(tickets.prioridad)) = ?', [strtolower(trim($request->prioridad))]);
        }
        if ($request->filled('fecha')) {
            $query->whereDate('tickets.fecha_creacion', $request->fecha);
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
                    <td colspan="11" class="titulo">ALCALDÍA MUNICIPAL DE SAN SALVADOR SUR</td>
                </tr>
                <tr>
                    <td colspan="11" class="subtitulo">REPORTE DE SOPORTE TÉCNICO (TI) — Generado el: ' . $fechaGeneracion . '</td>
                </tr>
                <tr><td colspan="11"></td></tr>
                <thead>
                    <tr>
                        <th width="90">ID Ticket</th>
                        <th width="250">Asunto del Reporte</th>
                        <th width="130">Categoría</th>
                        <th width="110">Prioridad</th>
                        <th width="110">Estado</th>
                        <th width="180">Solicitante</th>
                        <th width="150">Distrito</th>
                        <th width="320">Ubicación Específica</th>
                        <th width="180">Técnico Asignado</th>
                        <th width="170">Fecha de Creación</th>
                        <th width="170">Tiempo de Resolución</th>
                    </tr>
                </thead>
                <tbody>';

        foreach ($tickets as $t) {
            $tecnico = $t->tec_nombre ? ($t->tec_nombre . ' ' . $t->tec_apellido) : 'Sin asignar';
            $fechaFormateada = $t->fecha_creacion ? date('d/m/Y h:i A', strtotime($t->fecha_creacion)) : '';
            $tiempoResolucion = ($t->fecha_creacion && $t->fecha_resolucion)
                ? \Carbon\Carbon::parse($t->fecha_creacion)->diffForHumans(\Carbon\Carbon::parse($t->fecha_resolucion), true)
                : 'En curso';

            $html .= '
                    <tr>
                        <td class="centro">TK-' . str_pad($t->id, 5, '0', STR_PAD_LEFT) . '</td>
                        <td>' . htmlspecialchars($t->asunto) . '</td>
                        <td class="centro">' . htmlspecialchars($t->categoria) . '</td>
                        <td class="centro">' . strtoupper($t->prioridad) . '</td>
                        <td class="centro">' . strtoupper(str_replace('_', ' ', $t->estado)) . '</td>
                        <td>' . htmlspecialchars($t->sol_nombre . ' ' . $t->sol_apellido) . '</td>
                        <td>' . htmlspecialchars($t->distrito) . '</td>
                        <td>' . htmlspecialchars($t->ubicacion) . '</td>
                        <td>' . htmlspecialchars($tecnico) . '</td>
                        <td class="texto-plano">' . $fechaFormateada . '</td>
                        <td class="centro">' . htmlspecialchars($tiempoResolucion) . '</td>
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
    public function dashboard()
    {
        if (!session('usuario_id')) {
            return redirect('/login');
        }

        $rolActual = strtolower(trim(session('usuario_rol')));
        if (!in_array($rolActual, ['administrador', 'tecnico'])) {
            return redirect('/panel');
        }

                $totalTickets = DB::table('tickets')->count();
        $abiertos = DB::table('tickets')->whereIn('estado', ['abierto', 'asignado'])->count();
        $pendientes = DB::table('tickets')->whereIn('estado', ['en_proceso', 'en_espera', 'pendiente'])->count();
        $enProceso = $pendientes;
        $resueltos = DB::table('tickets')->whereIn('estado', ['resuelto', 'cerrado'])->count();

        $porDistrito = DB::table('tickets')
            ->join('usuarios', 'tickets.usuario_id', '=', 'usuarios.id')
            ->select('usuarios.distrito', DB::raw('count(*) as total'))
            ->groupBy('usuarios.distrito')
            ->orderByDesc('total')
            ->get();

        $porCategoria = DB::table('tickets')
            ->select('categoria', DB::raw('count(*) as total'))
            ->groupBy('categoria')
            ->orderByDesc('total')
            ->get();

        return view('dashboard', compact(
            'totalTickets',
            'abiertos',
            'pendientes',
            'enProceso',
            'resueltos',
            'porDistrito',
            'porCategoria'
        ));
    }
}

