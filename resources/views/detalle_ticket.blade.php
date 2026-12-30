<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Detalle del Ticket #{{ $ticket->id }} - Alcaldía Municipal de San Salvador Sur</title>
    <link href="https://googleapis.com" rel="stylesheet">
    <style>
        * { box-sizing: border-box; }
        body {
            font-family: 'Plus Jakarta Sans', sans-serif;
            background: linear-gradient(135deg, #000060 0%, #001BA0 100%);
            min-height: 100vh;
            margin: 0;
            color: #1e293b;
        }

        /* Barra  Institucional */
        .navbar {
            background-color: rgba(0, 0, 60, 0.95);
            border-bottom: 1px solid rgba(202, 251, 255, 0.2);
            padding: 12px 40px;
            display: flex;
            justify-content: space-between;
            align-items: center;
            color: white;
            flex-wrap: wrap;
            gap: 15px;
        }
        .navbar-brand { display: flex; align-items: center; gap: 12px; }
        .navbar-brand img {
            height: 45px;
            width: auto;
            background: white;
            padding: 4px 8px;
            border-radius: 6px;
        }
        .navbar-links { display: flex; align-items: center; gap: 22px; flex-wrap: wrap; }
        .navbar-links a {
            color: #e2e8f0;
            text-decoration: none;
            font-size: 14px;
            font-weight: 600;
            padding-bottom: 4px;
            transition: 0.2s;
        }
        .navbar-links a:hover, .navbar-links a.activo {
            color: #CAFBFF;
            border-bottom: 2px solid #CAFBFF;
        }
        .user-pill {
            background: rgba(255, 255, 255, 0.1);
            padding: 6px 12px;
            border-radius: 20px;
            font-size: 13px;
            color: #CAFBFF;
        }
        .btn-logout {
            background-color: rgba(220, 38, 38, 0.85);
            color: white !important;
            padding: 6px 14px !important;
            border-radius: 6px;
            border-bottom: none !important;
        }
        .main-wrapper {
            padding: 35px 20px;
            display: flex;
            justify-content: center;
        }
        .container {
            width: 100%;
            max-width: 900px;
            background: #ffffff;
            padding: 40px;
            border-radius: 16px;
            box-shadow: 0 20px 40px rgba(0, 0, 0, 0.25);
        }
        .header-ticket {
            display: flex;
            justify-content: space-between;
            align-items: center;
            border-bottom: 3px solid #CAFBFF;
            padding-bottom: 18px;
            margin-bottom: 25px;
            gap: 15px;
            flex-wrap: wrap;
        }
        .header-ticket h1 {
            color: #000060;
            margin: 0;
            font-size: 24px;
            font-weight: 700;
        }
        .btn-volver {
            background-color: #000060;
            color: white;
            padding: 10px 16px;
            text-decoration: none;
            border-radius: 8px;
            font-weight: 700;
            font-size: 13.5px;
            transition: 0.2s;
        }
        .btn-volver:hover { background-color: #001BA0; }

        /* Ficha Técnica */
        .ficha-grid {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 16px;
            background: #f8fafc;
            padding: 20px;
            border-radius: 10px;
            border: 1px solid #e2e8f0;
            margin-bottom: 25px;
            font-size: 14px;
        }
        .ficha-item strong { color: #000060; }
        .badge {
            padding: 4px 10px;
            border-radius: 6px;
            font-size: 11px;
            font-weight: 700;
            text-transform: uppercase;
            display: inline-block;
        }
        .prioridad-alta, .prioridad-urgente { background-color: #fee2e2; color: #991b1b; }
        .prioridad-media { background-color: #fef3c7; color: #92400e; }
        .prioridad-baja { background-color: #e0f2fe; color: #075985; }
        .estado-abierto { background-color: #dcfce7; color: #166534; }
        .estado-pendiente, .estado-asignado { background-color: #fef3c7; color: #92400e; }
        .estado-resuelto, .estado-cerrado { background-color: #e2e8f0; color: #334155; }
        h3 {
            color: #000060;
            font-size: 17px;
            margin: 25px 0 12px 0;
            font-weight: 700;
        }
        .descripcion-box {
            background: #f8fafc;
            padding: 18px;
            border-radius: 10px;
            border: 1px solid #e2e8f0;
            line-height: 1.6;
            font-size: 14.5px;
            color: #334155;
        }

        /* archivos Adjuntos */
        .adjunto-link {
            display: inline-flex;
            align-items: center;
            gap: 8px;
            background: #eff6ff;
            color: #001BA0;
            border: 1px solid #bfdbfe;
            padding: 10px 16px;
            border-radius: 8px;
            text-decoration: none;
            font-weight: 600;
            font-size: 14px;
            margin-right: 10px;
            margin-bottom: 10px;
        }
        .adjunto-link:hover { background: #dbeafe; }

        /* Historial */
        .historial-lista {
            border-top: 2px solid #f1f5f9;
            padding-top: 10px;
            margin-top: 25px;
        }
        .historial-item {
            background: #f8fafc;
            border-left: 4px solid #001BA0;
            padding: 15px 18px;
            border-radius: 0 8px 8px 0;
            margin-bottom: 12px;
            border-top: 1px solid #e2e8f0;
            border-right: 1px solid #e2e8f0;
            border-bottom: 1px solid #e2e8f0;
        }
        .historial-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 6px;
            flex-wrap: wrap;
            gap: 8px;
        }
    </style>
</head>
<body>

<!-- Barra Institucional -->
<nav class="navbar">
    <div class="navbar-brand">
        <img src="{{ asset('img/logoSSS.jpeg') }}" alt="San Salvador Sur">
        <div>
            <div style="font-weight: 700; font-size: 15px;">Alcaldía San Salvador Sur</div>
            <div style="font-size: 11px; color: #CAFBFF;">Soporte Técnico (TI)</div>
        </div>
    </div>

    <div class="navbar-links">
        <a href="/mi-perfil" class="user-pill" style="text-decoration: none;" title="Editar mis datos">👤 {{ session('usuario_nombre') }} (Mi Perfil)</a>

        <a href="/">Nuevo Ticket</a>
        <a href="/panel" class="activo">Panel de Tickets</a>
        <a href="/dashboard">Estadísticas</a>
        @if(session('usuario_rol') === 'administrador' || session('usuario_rol') === 'admin')
            <a href="/usuarios">Gestionar Usuarios</a>
        @endif
        <span class="user-pill">👤 {{ session('usuario_nombre') }}</span>
        <a href="{{ route('logout') }}" class="btn-logout">Cerrar Sesión</a>
    </div>
</nav>

<div class="main-wrapper">
    <div    class="container">
        <div class="header-ticket">
            <h1>Ticket #{{ $ticket->id }}: {{ $ticket->asunto }}</h1>
            <a href="/panel" class="btn-volver">⬅ Volver al Panel</a>
        </div>

        <!-- Ficha Técnica -->
            <div class="ficha-grid">
                <div class="ficha-item">
    <strong>Número de Ticket:</strong> TK-{{ str_pad($ticket->id, 5, '0', STR_PAD_LEFT) }}
</div>
<div class="ficha-item">
    <strong>Técnico Asignado:</strong>
    {{ $ticket->tecnico_nombre ? $ticket->tecnico_nombre . ' ' . $ticket->tecnico_apellido : 'Sin asignar' }}
</div>
<div class="ficha-item">
    <strong>Fecha de Asignación:</strong>
    {{ $ticket->fecha_asignacion ? date('d/m/Y h:i A', strtotime($ticket->fecha_asignacion)) : 'Pendiente' }}
</div>
<div class="ficha-item">
    <strong>Fecha de Inicio de Atención:</strong>
    {{ $ticket->fecha_inicio_atencion ? date('d/m/Y h:i A', strtotime($ticket->fecha_inicio_atencion)) : 'Pendiente' }}
</div>
<div class="ficha-item">
    <strong>Fecha de Resolución:</strong>
    {{ $ticket->fecha_resolucion ? date('d/m/Y h:i A', strtotime($ticket->fecha_resolucion)) : 'En curso' }}
</div>
<div class="ficha-item">
    <strong>Tiempo de Respuesta (Asignación):</strong>
    @if($ticket->fecha_creacion && $ticket->fecha_asignacion)
        {{ \Carbon\Carbon::parse($ticket->fecha_creacion)->diffForHumans(\Carbon\Carbon::parse($ticket->fecha_asignacion), true) }}
    @else
        Pendiente de asignación
    @endif
</div>
<div class="ficha-item">
    <strong>Tiempo Total de Resolución:</strong>
    @if($ticket->fecha_creacion && $ticket->fecha_resolucion)
        {{ \Carbon\Carbon::parse($ticket->fecha_creacion)->diffForHumans(\Carbon\Carbon::parse($ticket->fecha_resolucion), true) }}
    @else
        En curso
    @endif
</div>
            <div class="ficha-item" style="grid-column: span 2;">
            <strong>Ubicación Específica:</strong> {{ $ticket->ubicacion }}
            </div>
            <div class="ficha-item"><strong>Solicitante:</strong> {{ $ticket->reportado_por }} {{ $ticket->apellido ?? '' }}</div>
            <div class="ficha-item"><strong>Distrito:</strong> {{ $ticket->distrito }}</div>
            <div class="ficha-item"><strong>Categoría:</strong> {{ $ticket->categoria }}</div>
            <div class="ficha-item"><strong>Subcategoría:</strong> {{ $ticket->subcategoria ?? 'N/A' }}</div>
            <div class="ficha-item"><strong>Tipo de Equipo:</strong> {{ $ticket->tipo_equipo ?? 'N/A' }}</div>
            <div class="ficha-item"><strong>Equipo Afectado:</strong> {{ $ticket->equipo_afectado ?? 'N/A' }}</div>
            <div class="ficha-item"><strong>N° de Inventario:</strong> {{ $ticket->numero_inventario ?? 'No aplica' }}</div>
            <div class="ficha-item"><strong>Teléfono / Extensión:</strong> {{ $ticket->telefono_contacto ?? 'N/A' }}</div>
            <div class="ficha-item">
                <strong>Prioridad:</strong>
                <span class="badge prioridad-{{ strtolower($ticket->prioridad) }}">{{ $ticket->prioridad }}</span>
            </div>
            <div class="ficha-item">
                <strong>Estado Actual:</strong>
                <span class="badge estado-{{ strtolower($ticket->estado) }}">{{ $ticket->estado }}</span>
            </div>
            <div class="ficha-item">
                <strong>Fecha de Creación:</strong>
                {{ \Carbon\Carbon::parse($ticket->fecha_creacion)->format('d/m/Y h:i A') }}
            </div>
        </div>

        <!-- Descripción -->
        <h3>Descripción Detallada del Problema</h3>
        <div class="descripcion-box">
            {{ $ticket->descripcion_detallada }}
        </div>

        <!-- Archivos Adjuntos -->
        <h3>Archivos Adjuntos </h3>
        @if($adjuntos->count() > 0)
            <div>
                @foreach($adjuntos as $adj)
                    <a href="{{ asset('storage/' . $adj->ruta_almacenamiento) }}" target="_blank" class="adjunto-link">
                        📄 {{ $adj->nombre_archivo }} (Ver / Descargar)
                    </a>
                @endforeach
            </div>
        @else
            <p style="color: #64748b; font-size: 14px; margin: 0;">No se adjuntaron archivos en este reporte.</p>
        @endif

        <div class="historial-lista">
            <h3>Historial de Cambios</h3>
                @foreach($historial as $item)
            <div style="border-left: 3px solid #001BA0; padding: 10px 16px; margin-bottom: 14px; background: #f8fafc; border-radius: 0 8px 8px 0;">
                <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 5px; flex-wrap: wrap; gap: 8px;">
                    <strong style="color: #000060; font-size: 13.5px;">
                        🕒 {{ date('d/m/Y h:i A', strtotime($item->fecha_cambio)) }} — {{ $item->modificado_por }} {{ $item->apellido ?? '' }}
                    </strong>
                    <span style="background: #e0e7ff; color: #1e1b4b; padding: 2px 8px; border-radius: 4px; font-size: 11.5px; font-weight: 700;">
                        {{ strtoupper(str_replace('_', ' ', $item->estado_anterior)) }} ➔ {{ strtoupper(str_replace('_', ' ', $item->estado_nuevo)) }}
                    </span>
                </div>
                <p style="margin: 0; color: #334155; font-size: 13.5px; line-height: 1.45;">
                    {{ $item->comentario ?? 'Cambio de estado registrado.' }}
                </p>
            </div>
        @endforeach

    </div>
</div>

</body>
</html>


