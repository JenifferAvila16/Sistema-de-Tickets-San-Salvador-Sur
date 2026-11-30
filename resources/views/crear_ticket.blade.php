<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Nuevo Ticket - Alcaldía Municipal de San Salvador Sur</title>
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
        .navbar {
            background-color: rgba(0, 0, 60, 0.95);
            border-bottom: 1px solid rgba(202, 251, 255, 0.2);
            padding: 12px 40px;
            display: flex;
            justify-content: space-between;
            align-items: center;
            color: white;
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
            gap: 25px;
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
        .btn-logout {
            background-color: rgba(220, 38, 38, 0.85);
            color: white !important;
            padding: 6px 14px !important;
            border-radius: 6px;
            border-bottom: none !important;
        }
        .btn-logout:hover { background-color: #dc2626; }
        .main-wrapper {
            padding: 40px 20px;
            display: flex;
            justify-content: center;
        }
        .container {
            width: 100%;
            max-width: 680px;
            background: #ffffff;
            padding: 40px;
            border-radius: 16px;
            box-shadow: 0 20px 40px rgba(0, 0, 0, 0.25);
        }
        .header-form {
            border-bottom: 2px solid #f1f5f9;
            padding-bottom: 15px;
            margin-bottom: 25px;
        }
        .header-form h1 {
            color: #000060;
            margin: 0 0 5px 0;
            font-size: 26px;
            font-weight: 700;
        }
        .header-form p {
            margin: 0;
            color: #64748b;
            font-size: 14px;
        }
        .grid-2 {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 18px;
        }
        .form-group { margin-bottom: 18px; }
        label {
            font-weight: 600;
            color: #000060;
            display: block;
            margin-bottom: 6px;
            font-size: 13.5px;
        }
        input[type="text"], select, textarea {
            width: 100%;
            padding: 11px 14px;
            border: 1.5px solid #cbd5e1;
            border-radius: 8px;
            font-family: inherit;
            font-size: 14px;
            color: #1e293b;
            background-color: #f8fafc;
            transition: all 0.2s;
        }
        input:focus, select:focus, textarea:focus {
            outline: none;
            border-color: #001BA0;
            background-color: #ffffff;
            box-shadow: 0 0 0 3px rgba(0, 27, 160, 0.1);
        }
        textarea { height: 110px; resize: vertical; }
        .file-box {
            border: 1.5px dashed #94a3b8;
            background-color: #f8fafc;
            padding: 14px;
            border-radius: 8px;
            font-size: 13px;
        }
        .btn-submit {
            background-color: #000060;
            color: white;
            border: none;
            padding: 14px 20px;
            margin-top: 10px;
            width: 100%;
            border-radius: 8px;
            font-size: 16px;
            cursor: pointer;
            font-weight: 700;
            letter-spacing: 0.3px;
            transition: background-color 0.2s;
        }
        .btn-submit:hover { background-color: #001BA0; }

        .banner { padding: 14px; border-radius: 8px; margin-bottom: 20px; font-weight: 600; text-align: center; font-size: 14px; }
        .success { background-color: #dcfce7; color: #166534; border: 1px solid #bbf7d0; }
        .error { background-color: #fee2e2; color: #991b1b; border: 1px solid #fecaca; }
    </style>
</head>
<body>

<nav class="navbar">
    <div class="navbar-links">
    <a href="/">Nuevo Ticket</a>
    <a href="/panel">Panel de Tickets</a>

    <!-- Estadísticas (Dashboard): Solo visible para Administrador y Técnico -->
    @if(in_array(strtolower(trim(session('usuario_rol'))), ['administrador', 'admin', 'tecnico']))
        <a href="/dashboard">Estadísticas</a>
    @endif

    <!-- Gestionar Usuarios: Solo visible para el Administrador -->
    @if(in_array(strtolower(trim(session('usuario_rol'))), ['administrador', 'admin']))
        <a href="/usuarios">Gestionar Usuarios</a>
    @endif

    <span class="user-pill">👤 {{ session('usuario_nombre') }}</span>
    <a href="{{ route('logout') }}" class="btn-logout">Cerrar Sesión</a>
</div>

</nav>

<div class="main-wrapper">
    <div class="container">
        @if(session('exito'))
            <div class="banner success">{{ session('exito') }}</div>
        @endif

        @if(session('error'))
            <div class="banner error">{{ session('error') }}</div>
        @endif

        <div class="header-form">
            <h1>Nuevo Ticket de Soporte</h1>
            <p>Completa los detalles del incidente para asignarlo al equipo técnico de tu distrito.</p>
        </div>

        <form action="{{ route('tickets.store') }}" method="POST" enctype="multipart/form-data">
            @csrf

            <div class="form-group">
                <label>Asunto del Problema:</label>
                <input type="text" name="asunto" placeholder="Ej. Error de acceso al portal de tributos..." required>
            </div>

            <div class="grid-2">
                <div class="form-group">
                    <label>Categoría:</label>
                    <select name="categoria">
                        <option value="Hardware">Hardware (Equipos, Impresoras, Redes)</option>
                        <option value="Software">Software (Sistemas, Correos, Portal)</option>
                    </select>
                </div>

                <div class="form-group">
                    <label>Prioridad:</label>
                    <select name="prioridad">
                        <option value="baja">Baja</option>
                        <option value="media" selected>Media</option>
                        <option value="alta">Alta</option>
                        <option value="urgente">Urgente</option>
                    </select>
                </div>
            </div>

            <div class="form-group">
                <label>Distrito Municipal:</label>
                <select name="distrito">
                    <option value="San Marcos">San Marcos</option>
                    <option value="Santo Tomas">Santo Tomás</option>
                    <option value="Panchimalco">Panchimalco</option>
                    <option value="Santiago Texacuangos">Santiago Texacuangos</option>
                    <option value="Rosario de Mora">Rosario de Mora</option>
                </select>
            </div>

            <div class="form-group">
                <label>Descripción detallada del fallo:</label>
                <textarea name="descripcion" placeholder="Describe detalladamente lo que ocurre con el equipo o sistema..." required></textarea>
            </div>

            <div class="form-group">
                <label>Evidencia / Captura de pantalla (Opcional):</label>
                <div class="file-box">
                    <input type="file" name="archivo" accept=".jpg,.jpeg,.png,.pdf">
                </div>
            </div>

            <button type="submit" class="btn-submit">Enviar Reporte a TI</button>
        </form>
    </div>
</div>

</body>
</html>


