<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Mi Perfil - Alcaldía San Salvador Sur</title>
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
        .navbar-links { display: flex; align-items: center; gap: 20px; flex-wrap: wrap; }
        .navbar-links a { color: #ffffff !important; text-decoration: none; font-size: 14px; font-weight: 600; padding: 6px 12px; border-radius: 6px; }
        .navbar-links a:hover, .navbar-links a.activo { background-color: rgba(202, 251, 255, 0.15); color: #CAFBFF !important; }
        .user-pill { background: rgba(255, 255, 255, 0.12); padding: 6px 14px; border-radius: 20px; font-size: 13px; color: #CAFBFF; font-weight: 600; text-decoration: none; }
        .btn-logout { background-color: #dc2626 !important; color: #ffffff !important; padding: 6px 14px !important; border-radius: 6px; }

        .main-wrapper { padding: 35px 20px; display: flex; justify-content: center; }
        .card { background: #ffffff; padding: 35px 40px; border-radius: 16px; box-shadow: 0 20px 40px rgba(0, 0, 0, 0.25); width: 100%; max-width: 680px; border-top: 5px solid #CAFBFF; }
        h1 { color: #000060; margin: 0 0 6px 0; font-size: 24px; font-weight: 700; }
        p.subtitulo { color: #64748b; font-size: 14px; margin: 0 0 22px 0; border-bottom: 2px solid #f1f5f9; padding-bottom: 15px; }
        .grid-2 { display: grid; grid-template-columns: 1fr 1fr; gap: 15px; }
        label { font-weight: 600; color: #000060; display: block; margin-top: 14px; margin-bottom: 6px; font-size: 13.5px; }
        input { width: 100%; padding: 10px 14px; border: 1.5px solid #cbd5e1; border-radius: 8px; font-family: inherit; font-size: 14px; background: #f8fafc; }
        input:focus { outline: none; border-color: #001BA0; background: #ffffff; }
        input[readonly] { background: #e2e8f0; color: #475569; cursor: not-allowed; }
        .seccion-clave { margin-top: 25px; padding-top: 18px; border-top: 2px dashed #e2e8f0; }
        button[type="submit"] { background-color: #000060; color: white; border: none; padding: 13px; margin-top: 24px; width: 100%; border-radius: 8px; font-size: 15px; cursor: pointer; font-weight: 700; }
        button[type="submit"]:hover { background-color: #001BA0; }
        .alerta-exito { background: #dcfce7; color: #166534; padding: 12px; border-radius: 8px; margin-bottom: 18px; font-weight: 600; text-align: center; }
        .alerta-error { background: #fee2e2; color: #991b1b; padding: 12px; border-radius: 8px; margin-bottom: 18px; font-weight: 600; }
        @media (max-width: 600px) { .grid-2 { grid-template-columns: 1fr; } }
    </style>
</head>
<body>

<nav class="navbar">
    <div style="display: flex; align-items: center; gap: 12px;">
        <img src="{{ asset('img/logoSSS.jpeg') }}" alt="San Salvador Sur" style="height: 45px; width: auto; background: white; padding: 4px 8px; border-radius: 6px;">
        <div>
            <div style="font-weight: 700; font-size: 15px;">Alcaldía San Salvador Sur</div>
            <div style="font-size: 11px; color: #CAFBFF;">Configuración de Cuenta</div>
        </div>
    </div>

    <div class="navbar-links">
        <a href="/">Nuevo Ticket</a>
        <a href="/panel">Panel de Tickets</a>
        @if(in_array(strtolower(trim(session('usuario_rol'))), ['administrador', 'tecnico']))
            <a href="/dashboard">Estadísticas</a>
        @endif
        @if(strtolower(trim(session('usuario_rol'))) === 'administrador')
            <a href="/usuarios">Gestionar Usuarios</a>
        @endif
        <a href="/mi-perfil" class="user-pill activo">👤 {{ session('usuario_nombre') }}</a>
        <a href="{{ route('logout') }}" class="btn-logout">Cerrar Sesión</a>
    </div>
</nav>

<div class="main-wrapper">
    <div class="card">
        <h1>Mi Perfil Institucional</h1>
        <p class="subtitulo">Actualiza tu información laboral de contacto o cambia tu contraseña de acceso.</p>

        @if(session('exito'))
            <div class="alerta-exito">{{ session('exito') }}</div>
        @endif

        @if($errors->any())
            <div class="alerta-error">
                @foreach($errors->all() as $error)
                    <div>• {{ $error }}</div>
                @endforeach
            </div>
        @endif

        <form action="{{ route('perfil.update') }}" method="POST">
            @csrf
            @method('PUT')

            <div class="grid-2">
                <div>
                    <label>Nombre:</label>
                    <input type="text" name="nombre" value="{{ $usuario->nombre }}" required>
                </div>
                <div>
                    <label>Apellido:</label>
                    <input type="text" name="apellido" value="{{ $usuario->apellido }}" required>
                </div>
            </div>

            <div class="grid-2">
                <div>
                    <label>Cargo:</label>
                    <input type="text" name="cargo" value="{{ $usuario->cargo }}" required>
                </div>
                <div>
                    <label>Departamento / Unidad:</label>
                    <input type="text" name="departamento_unidad" value="{{ $usuario->departamento_unidad }}" required>
                </div>
            </div>

            <div class="grid-2">
                <div>
                    <label>Teléfono / Extensión:</label>
                    <input type="text" name="telefono" value="{{ $usuario->telefono }}" required>
                </div>
                <div>
                    <label>Distrito Municipal (Solo lectura):</label>
                    <input type="text" value="{{ $usuario->distrito }}" readonly>
                </div>
            </div>

            <div class="grid-2">
                <div>
                    <label>Correo Institucional (Solo lectura):</label>
                    <input type="email" value="{{ $usuario->correo_institucional }}" readonly>
                </div>
                <div>
                    <label>Rol Asignado:</label>
                    <input type="text" value="{{ strtoupper($usuario->rol) }}" readonly>
                </div>
            </div>

            <div class="seccion-clave">
                <strong style="color: #000060; font-size: 15px;"> Cambiar Contraseña (Opcional)</strong>
                <p style="margin: 4px 0 10px 0; color: #64748b; font-size: 12.5px;">Deja estos dos espacios en blanco si deseas conservar tu contraseña actual.</p>

                <div class="grid-2">
                    <div>
                        <label>Nueva Contraseña:</label>
                        <div style="position: relative; width: 100%; display: flex; align-items: center;">
                            <input type="password" id="pass-perfil-1" name="nueva_password" minlength="6" placeholder="Mínimo 6 caracteres" style="padding-right: 42px;">
                            <button type="button" onclick="togglePass('pass-perfil-1', this)" style="position: absolute; right: 12px; top: 50%; transform: translateY(-50%); background: none; border: none; padding: 0; cursor: pointer; color: #64748b; display: flex;">
                                <svg class="icono-ojo-abierto" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M2 12s3-7 10-7 10 7 10 7-3 7-10 7-10-7-10-7Z"/><circle cx="12" cy="12" r="3"/></svg>
                                <svg class="icono-ojo-cerrado" style="display: none;" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M9.88 9.88a3 3 0 1 0 4.24 4.24"/><path d="M10.73 5.08A10.43 10.43 0 0 1 12 5c7 0 10 7 10 7a13.16 13.16 0 0 1-1.67 2.68"/><path d="M6.61 6.61A13.526 13.526 0 0 0 2 12s3 7 10 7a9.74 9.74 0 0 0 5.39-1.61"/><line x1="2" y1="2" x2="22" y2="22"/></svg>
                            </button>
                        </div>
                    </div>

                    <div>
                        <label>Confirmar Nueva Contraseña:</label>
                        <div style="position: relative; width: 100%; display: flex; align-items: center;">
                            <input type="password" id="pass-perfil-2" name="nueva_password_confirmation" minlength="6" placeholder="Repite la nueva clave" style="padding-right: 42px;">
                            <button type="button" onclick="togglePass('pass-perfil-2', this)" style="position: absolute; right: 12px; top: 50%; transform: translateY(-50%); background: none; border: none; padding: 0; cursor: pointer; color: #64748b; display: flex;">
                                <svg class="icono-ojo-abierto" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M2 12s3-7 10-7 10 7 10 7-3 7-10 7-10-7-10-7Z"/><circle cx="12" cy="12" r="3"/></svg>
                                <svg class="icono-ojo-cerrado" style="display: none;" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M9.88 9.88a3 3 0 1 0 4.24 4.24"/><path d="M10.73 5.08A10.43 10.43 0 0 1 12 5c7 0 10 7 10 7a13.16 13.16 0 0 1-1.67 2.68"/><path d="M6.61 6.61A13.526 13.526 0 0 0 2 12s3 7 10 7a9.74 9.74 0 0 0 5.39-1.61"/><line x1="2" y1="2" x2="22" y2="22"/></svg>
                            </button>
                             <svg class="icono-ojo-cerrado" style="display: none;" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M9.88 9.88a3 3 0 1 0 4.24 4.24"/><path d="M10.73 5.08A10.43 10.43 0 0 1 12 5c7 0 10 7 10 7a13.16 13.16 0 0 1-1.67 2.68"/><path d="M6.61 6.61A13.526 13.526 0 0 0 2 12s3 7 10 7a9.74 9.74 0 0 0 5.39-1.61"/><line x1="2" y1="2" x2="22" y2="22"/></svg>
                            </button>
                        </div>
                    </div>
                </div>
            </div>

            <button type="submit">Guardar Cambios de Mi Perfil</button>
        </form>
    </div>
</div>

<script>
    function togglePass(inputId, btn) {
        const input = document.getElementById(inputId);
        const ojoAbierto = btn.querySelector('.icono-ojo-abierto');
        const ojoCerrado = btn.querySelector('.icono-ojo-cerrado');
        if (input.type === 'password') {
            input.type = 'text';
            ojoAbierto.style.display = 'none';
            ojoCerrado.style.display = 'block';
        } else {
            input.type = 'password';
            ojoAbierto.style.display = 'block';
            ojoCerrado.style.display = 'none';
        }
    }
</script>

</body>
</html>
