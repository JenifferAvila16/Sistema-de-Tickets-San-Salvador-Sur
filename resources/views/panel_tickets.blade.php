<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Panel de Soporte Técnico - Alcaldía Municipal de San Salvador Sur</title>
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

        /* Barra Superior Institucional */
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
        .navbar-brand {
            display: flex;
            align-items: center;
            gap: 12px;
        }
        .navbar-brand img {
            height: 45px;
            width: auto;
            background: white;
            padding: 4px 8px;
            border-radius: 6px;
        }
        .navbar-links {
            display: flex;
            align-items: center;
            gap: 22px;
            flex-wrap: wrap;
        }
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
        .btn-logout:hover { background-color: #dc2626; }

        /* Contenedor Principal */
        .main-wrapper {
            padding: 35px 20px;
            display: flex;
            justify-content: center;
        }
        .container {
            width: 100%;
            max-width: 1200px;
            background: #ffffff;
            padding: 35px;
            border-radius: 16px;
            box-shadow: 0 20px 40px rgba(0, 0, 0, 0.25);
        }
        .header-panel {
            display: flex;
            justify-content: space-between;
            align-items: center;
            border-bottom: 2px solid #f1f5f9;
            padding-bottom: 18px;
            margin-bottom: 22px;
            flex-wrap: wrap;
            gap: 15px;
        }
        .header-panel h1 {
            color: #000060;
            margin: 0;
            font-size: 26px;
            font-weight: 700;
        }
        .btn-nuevo {
            background-color: #000060;
            color: white;
            padding: 11px 18px;
            text-decoration: none;
            border-radius: 8px;
            font-weight: 700;
            font-size: 14px;
            transition: 0.2s;
        }
        .btn-nuevo:hover { background-color: #001BA0; }

        /* Barra de Filtros Superior */
        .filtros-bar {
            display: flex;
            gap: 10px;
            background: #f8fafc;
            padding: 14px;
            border-radius: 10px;
            border: 1px solid #e2e8f0;
            margin-bottom: 22px;
            flex-wrap: wrap;
        }
        .filtros-bar input, .filtros-bar select {
            padding: 9px 12px;
            border: 1.5px solid #cbd5e1;
            border-radius: 6px;
            font-family: inherit;
            font-size: 13.5px;
            background: white;
        }
        .filtros-bar input { flex: 1; min-width: 220px; }
        .btn-filtrar {
            background: #001BA0;
            color: white;
            border: none;
            padding: 9px 18px;
            border-radius: 6px;
            cursor: pointer;
            font-weight: 700;
            font-size: 13.5px;
        }
        .btn-filtrar:hover { background: #000060; }
        .btn-limpiar {
            background: #e2e8f0;
            color: #000060;
            text-decoration: none;
            padding: 9px 16px;
            border-radius: 6px;
            font-weight: 600;
            font-size: 13.5px;
            display: flex;
            align-items: center;
        }

        /* Tabla Estilizada */
        .table-responsive { overflow-x: auto; }
        table { width: 100%; border-collapse: collapse; }
        th {
            background-color: #000060;
            color: white;
            font-size: 13px;
            text-transform: uppercase;
            letter-spacing: 0.4px;
            padding: 14px 15px;
            text-align: left;
        }
        th:first-child { border-top-left-radius: 8px; }
        th:last-child { border-top-right-radius: 8px; }
        td {
            padding: 14px 15px;
            border-bottom: 1px solid #e2e8f0;
            font-size: 14px;
            vertical-align: middle;
        }
        tr:hover { background-color: #f8fafc; }

        /* Badges */
        .badge { padding: 5px 10px; border-radius: 6px; font-size: 11px; font-weight: 700; text-transform: uppercase; display: inline-block; }
        .prioridad-alta, .prioridad-urgente { background-color: #fee2e2; color: #991b1b; }
        .prioridad-media { background-color: #fef3c7; color: #92400e; }
        .prioridad-baja { background-color: #e0f2fe; color: #075985; }
        .estado-abierto { background-color: #dcfce7; color: #166534; }
        .estado-pendiente, .estado-asignado { background-color: #fef3c7; color: #92400e; }
        .estado-resuelto, .estado-cerrado { background-color: #f1f5f9; color: #475569; }
    </style>
</head>
<body>

<!-- Barra Institucional -->
<nav class="navbar">
    <div class="navbar-brand">
        <img src="{{ asset('img/logoSSS.jpeg') }}" alt="San Salvador Sur">
        <div>
            <div style="font-weight: 700; font-size: 25px;">Alcaldía Municipal de San Salvador Sur</div>
            <div style="font-size: 20px; color: #fefeff;">Soporte Técnico (TI)</div>
        </div>
    </div>

    <div class="navbar-links">
        <a href="/">Nuevo Ticket</a>
        <a href="/panel" class="activo">Panel de Tickets</a>
        <a href="/dashboard">Estadísticas</a>
        @if(session('usuario_rol') === 'administrador' || session('usuario_rol') === 'admin')
            <a href="/usuarios">Gestionar Usuarios</a>
        @endif
        <span class="user-pill"> {{ session('usuario_nombre') }}</span>
        <a href="{{ route('logout') }}" class="btn-logout">Cerrar Sesión</a>
    </div>
</nav>

<div class="main-wrapper">
    <div class="container">
        <div class="header-panel">
            <div>
                <h1>Panel de Soporte Técnico (TI)</h1>
                <p style="margin: 4px 0 0 0; color: #64748b; font-size: 14px;">Gestión de incidencidentes municipales por distrito</p>
            </div>
            <a href="/" class="btn-nuevo">+ Crear Nuevo Ticket</a>
        </div>

        <!-- Barra de Búsqueda y Filtros -->
        <form action="/panel" method="GET" class="filtros-bar">
            <input type="text" name="buscar" value="{{ request('buscar') }}" placeholder=" Buscar por asunto del reporte...">

            <select name="estado">
                <option value="">Todos los estados</option>
                <option value="abierto" {{ request('estado') == 'abierto' ? 'selected' : '' }}>Abierto</option>
                <option value="pendiente" {{ request('estado') == 'pendiente' ? 'selected' : '' }}>Pendiente</option>
                <option value="asignado" {{ request('estado') == 'asignado' ? 'selected' : '' }}>Asignado</option>
                <option value="resuelto" {{ request('estado') == 'resuelto' ? 'selected' : '' }}>Resuelto</option>
                <option value="cerrado" {{ request('estado') == 'cerrado' ? 'selected' : '' }}>Cerrado</option>
            </select>

            <select name="distrito">
                <option value="">Todos los distritos</option>
                <option value="San Marcos" {{ request('distrito') == 'San Marcos' ? 'selected' : '' }}>San Marcos</option>
                <option value="Santo Tomas" {{ request('distrito') == 'Santo Tomas' ? 'selected' : '' }}>Santo Tomás</option>
                <option value="Panchimalco" {{ request('distrito') == 'Panchimalco' ? 'selected' : '' }}>Panchimalco</option>
                <option value="Santiago Texacuangos" {{ request('distrito') == 'Santiago Texacuangos' ? 'selected' : '' }}>Santiago Texacuangos</option>
                <option value="Rosario de Mora" {{ request('distrito') == 'Rosario de Mora' ? 'selected' : '' }}>Rosario de Mora</option>
            </select>

            <button type="submit" class="btn-filtrar">Filtrar</button>
            <a href="/panel" class="btn-limpiar">Limpiar</a>
        </form>

               <div class="table-responsive">
            <table>
                <thead>
                    <tr>
                        <th>ID</th>
                        <th>Asunto</th>
                        <th>Reportado Por</th>
                        <th>Distrito</th>
                        <th>Prioridad</th>
                        <th>Estado Actual</th>
                        @if(in_array(strtolower(trim(session('usuario_rol'))), ['administrador', 'tecnico']))
                            <th>Actualizar Estado</th>
                        @endif
                    </tr>
                </thead>
                <tbody>
                    @foreach($tickets as $ticket)
                    <tr>
                        <td><strong style="color: #000060;">#{{ $ticket->id }}</strong></td>
                        <td>
                            <strong style="color: #0f172a;">{{ $ticket->asunto }}</strong><br>
                            <small style="color: #64748b;">{{ $ticket->categoria }}</small> |
                            <a href="{{ route('tickets.show', $ticket->id) }}" style="color: #001BA0; font-weight: 700; text-decoration: none; font-size: 13px;">
                                🔍 Ver detalles e historial
                            </a>
                        </td>
                        <td>{{ $ticket->reportado_por }} {{ $ticket->apellido ?? '' }}</td>
                        <td>{{ $ticket->distrito }}</td>
                        <td><span class="badge prioridad-{{ strtolower($ticket->prioridad) }}">{{ $ticket->prioridad }}</span></td>
                        <td><span class="badge estado-{{ strtolower($ticket->estado) }}">{{ $ticket->estado }}</span></td>

                        @if(in_array(strtolower(trim(session('usuario_rol'))), ['administrador', 'tecnico']))
                        <td>
                            <form action="{{ route('tickets.estado', $ticket->id) }}" method="POST" style="display: flex; flex-direction: column; gap: 6px;">
                                @csrf
                                <div style="display: flex; gap: 5px;">
                                    <select name="estado" style="padding: 6px; border-radius: 6px; border: 1px solid #cbd5e1; font-size: 13px; flex: 1;">
                                        <option value="abierto" {{ $ticket->estado == 'abierto' ? 'selected' : '' }}>Abierto</option>
                                        <option value="pendiente" {{ $ticket->estado == 'pendiente' ? 'selected' : '' }}>Pendiente</option>
                                        <option value="asignado" {{ $ticket->estado == 'asignado' ? 'selected' : '' }}>Asignado</option>
                                        <option value="resuelto" {{ $ticket->estado == 'resuelto' ? 'selected' : '' }}>Resuelto</option>
                                        <option value="cerrado" {{ $ticket->estado == 'cerrado' ? 'selected' : '' }}>Cerrado</option>
                                    </select>
                                    <button type="submit" style="background: #000060; color: white; border: none; padding: 6px 12px; border-radius: 6px; cursor: pointer; font-weight: 700; font-size: 13px;">Guardar</button>
                                </div>
                                <input type="text" name="comentario" placeholder="Comentario opcional..." style="padding: 6px 8px; border-radius: 6px; border: 1px solid #cbd5e1; font-size: 12px; width: 100%;">
                            </form>
                        </td>
                        @endif
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>
</div>

</body>
</html>
