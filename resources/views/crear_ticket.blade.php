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
    <div class="navbar-brand" style="display: flex; align-items: center; gap: 12px;">
        <img src="{{ asset('img/logoSSS.jpeg') }}" alt="San Salvador Sur" style="height: 90px; width: auto; background: white; padding: 4px 8px; border-radius: 6px;">
        <div>
            <div style="font-weight: 700; font-size: 30px;">Alcaldía San Salvador Sur</div>
            <div style="font-size: 11px; color: #CAFBFF;">Sistema de Soporte Técnico</div>
        </div>
    </div>

    <div class="navbar-links">
        <a href="/" class="{{ request()->is('/') ? 'activo' : '' }}">Nuevo Ticket</a>
        <a href="/panel" class="{{ request()->is('panel') ? 'activo' : '' }}">Panel de Tickets</a>

        @if(in_array(strtolower(trim(session('usuario_rol'))), ['administrador', 'tecnico']))
            <a href="/dashboard" class="{{ request()->is('dashboard') ? 'activo' : '' }}">Estadísticas</a>
        @endif

        @if(strtolower(trim(session('usuario_rol'))) === 'administrador')
            <a href="/usuarios" class="{{ request()->is('usuarios') ? 'activo' : '' }}">Gestionar Usuarios</a>
        @endif

        <a href="/mi-perfil" class="user-pill" title="Editar mis datos">👤 {{ session('usuario_nombre') }} (Mi Perfil)</a>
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
                    <select name="categoria" required>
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

            <div class="grid-2">
    <div class="form-group">
        <label>Categoría:</label>
        <select name="categoria" required>
            <option value="Hardware">Hardware</option>
            <option value="Software">Software</option>
            <option value="Redes e Internet">Redes e Internet</option>
            <option value="Impresoras y Escáneres">Impresoras y Escáneres</option>
            <option value="Cuentas y Accesos">Cuentas y Accesos</option>
        </select>
    </div>
    <div class="form-group">
        <label>Subcategoría:</label>
        <input type="text" name="subcategoria" placeholder="Ej. Falla de encendido, Sin red, Office..." required>
    </div>
</div>

<div class="grid-2">
    <div class="form-group">
        <label>Distrito Municipal (Ubicación):</label>
        <select name="distrito" required>
            <option value="San Marcos">San Marcos</option>
            <option value="Santo Tomas">Santo Tomás</option>
            <option value="Panchimalco">Panchimalco</option>
            <option value="Santiago Texacuangos">Santiago Texacuangos</option>
            <option value="Rosario de Mora">Rosario de Mora</option>
        </select>
    </div>
    <div class="form-group">
        <label>Edificio:</label>
        <input type="text" name="edificio" placeholder="Ej. Edificio Central, Anexo 2, Alcaldía..." required>
    </div>
</div>

<div class="grid-2">
    <div class="form-group">
        <label>Departamento o Unidad:</label>
        <input type="text" name="departamento_unidad" placeholder="Ej. Registro Familiar, Catastro..." required>
    </div>
    <div class="form-group">
        <label>Teléfono o Extensión de Contacto:</label>
        <input type="text" name="telefono_contacto" placeholder="Ej. Ext. 104 / 2222-0000" required>
    </div>
</div>

<div class="grid-2">
    <div class="form-group">
        <label>Tipo de Equipo:</label>
        <select name="tipo_equipo" required>
            <option value="Computadora de Escritorio">Computadora de Escritorio</option>
            <option value="Laptop">Laptop</option>
            <option value="Impresora / Escáner">Impresora / Escáner</option>
            <option value="Teléfono IP">Teléfono IP</option>
            <option value="Router / Switch / Red">Router / Switch / Red</option>
            <option value="Otro Equipo">Otro Equipo</option>
        </select>
    </div>
    <div class="form-group">
        <label>Equipo Afectado (Marca / Modelo):</label>
        <input type="text" name="equipo_afectado" placeholder="Ej. Dell OptiPlex 3080 / HP LaserJet" required>
    </div>
</div>

<div class="grid-2">
    <div class="form-group">
        <label>Número de Inventario (Cuando corresponda):</label>
        <input type="text" name="numero_inventario" placeholder="Ej. INV-SSS-2026-045 (Opcional)">
    </div>
    <div class="form-group">
        <label>Ubicación Específica (Nivel / Oficina / Escritorio):</label>
        <input type="text" name="ubicacion_exacta" placeholder="Ej. 2do Nivel, Ventanilla 3" required>
    </div>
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


