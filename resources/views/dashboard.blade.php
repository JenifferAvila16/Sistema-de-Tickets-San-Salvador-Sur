<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard Administrativo - Alcaldía San Salvador Sur</title>
    <body>

<div style="background-color: #000060; border-bottom: 1px solid rgba(194, 225, 228, 0.2); padding: 14px 40px; display: flex; justify-content: space-between; align-items: center; color: white; flex-wrap: wrap; gap: 15px;">
    <div style="display: flex; align-items: center; gap: 12px;">
        <img src="{{ asset('img/logoSSS.jpeg') }}" alt="San Salvador Sur" style="height: 45px; width: auto; background: white; padding: 4px 8px; border-radius: 6px;">
        <div>
            <div style="font-weight: 700; font-size: 35px;">Alcaldía Municipal de San Salvador Sur</div>
            <div style="font-size: 20px
            ; color: #CAFBFF;">Sistema de Soporte Técnico (TI)</div>
        </div>
    </div>

        <div class="navbar-links" style="display: flex; align-items: center; gap: 14px; flex-wrap: wrap;">
        <a href="/" style="background-color: rgba(255, 255, 255, 0.14) !important; color: #ffffff !important; text-decoration: none; font-size: 13.5px; font-weight: 600; padding: 8px 16px; border-radius: 8px; border: 1px solid rgba(255, 255, 255, 0.25);">Nuevo Ticket</a>

        <a href="/panel" style="background-color: rgba(255, 255, 255, 0.14) !important; color: #ffffff !important; text-decoration: none; font-size: 13.5px; font-weight: 600; padding: 8px 16px; border-radius: 8px; border: 1px solid rgba(255, 255, 255, 0.25);">Panel de Tickets</a>

        @if(in_array(strtolower(trim(session('usuario_rol'))), ['administrador', 'tecnico']))
            <a href="/dashboard" style="background-color: #CAFBFF !important; color: #000060 !important; text-decoration: none; font-size: 13.5px; font-weight: 700; padding: 8px 16px; border-radius: 8px;">Estadísticas</a>
        @endif

        @if(strtolower(trim(session('usuario_rol'))) === 'administrador')
            <a href="/usuarios" style="background-color: rgba(255, 255, 255, 0.14) !important; color: #ffffff !important; text-decoration: none; font-size: 13.5px; font-weight: 600; padding: 8px 16px; border-radius: 8px; border: 1px solid rgba(255, 255, 255, 0.25);">Gestionar Usuarios</a>
        @endif

        <a href="/mi-perfil" style="background-color: rgba(255, 255, 255, 0.18) !important; color: #CAFBFF !important; padding: 8px 16px; border-radius: 20px; font-size: 13px; font-weight: 600; text-decoration: none; border: 1px solid rgba(202, 251, 255, 0.4);">👤 {{ session('usuario_nombre') }} (Mi Perfil)</a>

        <a href="{{ route('logout') }}" style="background-color: #dc2626 !important; color: #ffffff !important; padding: 8px 16px; border-radius: 8px; text-decoration: none; font-size: 13.5px; font-weight: 600;">Cerrar Sesión</a>
    </div>

    </div>
    <link href="https://googleapis.com" rel="stylesheet">
    <style>
        /* Contenedor principal con márgenes amplios */
.dashboard-container {
    max-width: 1280px;
    margin: 35px auto;
    padding: 0 32px;
}

/* Fila superior de las 4 tarjetas de resumen */
.stats-grid {
    display: grid;
    grid-template-columns: repeat(auto-fit, minmax(230px, 1fr));
    gap: 24px;
    margin-bottom: 32px;
}

.stat-card {
    background: #ffffff;
    border-radius: 14px;
    padding: 24px 26px;
    box-shadow: 0 10px 25px rgba(0, 0, 0, 0.15);
}

/* Fila inferior de gráficas (Distrito y Categoría) */
.charts-grid {
    display: grid;
    grid-template-columns: repeat(auto-fit, minmax(420px, 1fr));
    gap: 28px;
}

.chart-card {
    background: #ffffff;
    border-radius: 14px;
    padding: 28px 32px;
    box-shadow: 0 10px 25px rgba(0, 0, 0, 0.15);
}
.progress-item {
    margin-bottom: 20px;
}
.navbar {
    background-color: #000060;
    border-bottom: 1px solid rgba(202, 251, 255, 0.2);
    padding: 12px 40px;
    display: flex;
    justify-content: space-between;
    align-items: center;
    color: white;
    flex-wrap: wrap;
    gap: 15px;
}
.navbar-links {
    display: flex;
    align-items: center;
    gap: 20px;
    flex-wrap: wrap;
}
.navbar-links a {
    color: #080a97 !important;
    text-decoration: none;
    font-size: 14px;
    font-weight: 600;
    padding: 6px 12px;
    border-radius: 6px;
}
.navbar-links a:hover, .navbar-links a.activo {
    background-color: rgba(202, 251, 255, 0.15);
    color: #0b828d !important;
}
.user-pill {
    background: rgba(255, 255, 255, 0.12);
    padding: 6px 14px;
    border-radius: 20px;
    font-size: 13px;
    color: #0f7e88 !important;
    font-weight: 600;
}
.btn-logout {
    background-color: #dc2626 !important;
    color: #0b752e !important;
    padding: 6px 14px !important;
    border-radius: 6px;
}

        body { font-family: 'Plus Jakarta Sans', sans-serif; background: linear-gradient(135deg, #0d217a 0%, #0d3168 100%); min-height: 100vh; color: #334155; margin: 0; padding: 20px;}
        .container { max-width: 1100px; margin: 0 auto; background: white; padding: 30px; border-radius: 10px; box-shadow: 0 4px 15px rgba(0,0,0,0.05); }
        .header-panel { display: flex; justify-content: space-between; align-items: center; border-bottom: 3px solid #CAFBFF; padding-bottom: 15px; margin-bottom: 25px; }
        h1, h2, h3 { color: #041E42; margin: 0; font-weight: 700; }
        .nav-links { display: flex; gap: 10px; }
        .btn { background-color: #041E42; color: white; padding: 10px 15px; text-decoration: none; border-radius: 6px; font-weight: 600; font-size: 14px; }
        .btn-secundario { background-color: #e2e8f0; color: #041E42; }

        .kpi-grid { display: grid; grid-template-columns: repeat(4, 1fr); gap: 20px; margin-bottom: 35px; }
        .kpi-card { background: #f8fafc; padding: 20px; border-radius: 8px; border-left: 5px solid #041E42; box-shadow: 0 2px 5px rgba(0,0,0,0.03); }
        .kpi-card.abiertos { border-left-color: #16a34a; }
        .kpi-card.pendientes { border-left-color: #eab308; }
        .kpi-card.resueltos { border-left-color: #64748b; }
        .kpi-numero { font-size: 32px; font-weight: 700; color: #041E42; margin: 5px 0; }
        .kpi-titulo { font-size: 13px; text-transform: uppercase; letter-spacing: 0.5px; color: #64748b; font-weight: 600; }

        .stats-grid { display: grid; grid-template-columns: 1fr 1fr; gap: 30px; }
        .stat-box { background: #f8fafc; padding: 25px; border-radius: 8px; border: 1px solid #e2e8f0; }
        .barra-item { margin-top: 15px; }
        .barra-header { display: flex; justify-content: space-between; font-size: 14px; font-weight: 600; margin-bottom: 5px; color: #041E42; }
        .barra-fondo { background: #e2e8f0; height: 10px; border-radius: 5px; overflow: hidden; }
        .barra-relleno { background: #041E42; height: 100%; border-radius: 5px; }

    </style>
</head>
<body>


    </div>
    <div class="kpi-grid">
        <div class="kpi-card">
            <div class="kpi-titulo">Total de Reportes</div>
            <div class="kpi-numero">{{ $totalTickets }}</div>
        </div>
        <div class="kpi-card abiertos">
            <div class="kpi-titulo">🟢 Abiertos (Nuevos)</div>
            <div class="kpi-numero">{{ $abiertos }}</div>
        </div>
        <div class="kpi-card pendientes">
            <div class="kpi-titulo">🟡 En Proceso / Pendientes</div>
            <div class="kpi-numero">{{ $pendientes }}</div>
        </div>
        <div class="kpi-card resueltos">
            <div class="kpi-titulo">⚪ Resueltos / Cerrados</div>
            <div class="kpi-numero">{{ $resueltos }}</div>
        </div>
    </div>

    <div class="stats-grid">
        <div class="stat-box">
            <h3 style="margin-bottom: 15px;"> Tickets por Distrito Municipal</h3>
            @foreach($porDistrito as $item)
                @php $porcentaje = $totalTickets > 0 ? round(($item->total / $totalTickets) * 100) : 0; @endphp
                <div class="barra-item">
                    <div class="barra-header">
                        <span>{{ $item->distrito }}</span>
                        <span>{{ $item->total }} ({{ $porcentaje }}%)</span>
                    </div>
                    <div class="barra-fondo">
                        <div class="barra-relleno" style="width: {{ $porcentaje }}%;"></div>
                    </div>
                </div>
            @endforeach
        </div>

        <div class="stat-box">
            <h3 style="margin-bottom: 15px;"> Distribución por Categoría</h3>
            @foreach($porCategoria as $cat)
                @php $porcentajeCat = $totalTickets > 0 ? round(($cat->total / $totalTickets) * 100) : 0; @endphp
                <div class="barra-item">
                    <div class="barra-header">
                        <span>{{ $cat->categoria }}</span>
                        <span>{{ $cat->total }} ({{ $porcentajeCat }}%)</span>
                    </div>
                    <div class="barra-fondo">
                        <div class="barra-relleno" style="width: {{ $porcentajeCat }}%; background-color: #0284c7;"></div>
                    </div>
                </div>
            @endforeach
        </div>
    </div>
</div>

</body>
</html>
