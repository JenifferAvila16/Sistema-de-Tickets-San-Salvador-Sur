<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">


    <title>Acceso Institucional - Alcaldía San Salvador Sur</title>
    <link href="https://googleapis.com" rel="stylesheet">
    <style>
            body { font-family: 'Plus Jakarta Sans', sans-serif; background: linear-gradient(135deg, #1933a7 0%, #0d3168 100%); min-height: 100vh; color: #334155; margin: 0; padding: 20px;}
        .login-card { background: white; padding: 40px; border-radius: 10px; box-shadow: 0 4px 15px rgba(0,0,0,0.08); width: 100%; max-width: 400px; border-top: 5px solid #000060; }
        h1 { color: #000060; text-align: center; font-size: 22px; margin-bottom: 5px; font-weight: 700; }
        p.subtitulo { text-align: center; color: #64748b; font-size: 14px; margin-bottom: 25px; border-bottom: 2px solid #CAFBFF; padding-bottom: 10px; }
        label { font-weight: 600; color:#000060; display: block; margin-top: 15px; font-size: 14px; }
        input { width: 100%; padding: 10px; margin-top: 5px; border: 1px solid #cbd5e1; border-radius: 6px; box-sizing: border-box; font-family: inherit; }
        button { background-color: #000060; color: white; border: none; padding: 12px; margin-top: 25px; width: 100%; border-radius: 6px; font-size: 16px; cursor: pointer; font-weight: 700; }
        button:hover { background-color: #0a2d5e; }
        .alerta-error { background-color: #fee2e2; color: #991b1b; padding: 10px; border-radius: 6px; margin-bottom: 15px; font-size: 13px; text-align: center; font-weight: 600; }
        .alerta-exito { background-color: #dcfce7; color: #166534; padding: 10px; border-radius: 6px; margin-bottom: 15px; font-size: 13px; text-align: center; font-weight: 600; }
        .btn-registro { display: block; text-align: center; margin-top: 20px; padding-top: 15px; border-top: 1px solid #e2e8f0; color: #000060; text-decoration: none; font-size: 14px; font-weight: 600; }
        .btn-registro:hover { text-decoration: underline; }
    </style>
</head>
<body>

<div class="login-card">
    <div style="text-align: center; margin-bottom: 18px;">
        <img src="{{ asset('img/logoSSS.jpeg') }}" alt="Alcaldía Municipal de San Salvador Sur" style="max-height: 175px; width: auto; display: inline-block;">
    </div>

    <h1> Alcaldía Municipal de San Salvador Sur</h1>
    <p class="subtitulo">Sistema de Soporte Técnico (TI)</p>

    @if(session('error'))
        <div class="alerta-error">{{ session('error') }}</div>
    @endif

    @if(session('exito'))
        <div class="alerta-exito">{{ session('exito') }}</div>
    @endif

    <form action="{{ route('login.post') }}" method="POST">
        @csrf

        <label>Correo Institucional:</label>
        <input type="email" name="correo" placeholder="usuario@sansalvadorsur.gob.sv" required>

        <!-- Campo de Contraseña con Iconos SVG -->
            <label>Contraseña (mínimo 6 caracteres):</label>
        <div style="position: relative; width: 100%; display: flex; align-items: center;">
            <input type="password" id="pass-login" name="password" minlength="6" placeholder="••••••••" autocomplete="new-password" required style="width: 100%; padding-right: 42px;">
            <button type="button" onclick="togglePass('pass-login', this)" aria-label="Mostrar contraseña" style="position: absolute; right: 12px; top: 50%; transform: translateY(-50%); width: auto; margin: 0; padding: 0; background: none; border: none; cursor: pointer; color: #64748b; display: flex; align-items: center;">
                <svg class="icono-ojo-abierto" xmlns="http://w3.org" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                    <path d="M2 12s3-7 10-7 10 7 10 7-3 7-10 7-10-7-10-7Z"/>
                    <circle cx="12" cy="12" r="3"/>
                </svg>
                <svg class="icono-ojo-cerrado" style="display: none;" xmlns="http://w3.org" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                    <path d="M9.88 9.88a3 3 0 1 0 4.24 4.24"/>
                    <path d="M10.73 5.08A10.43 10.43 0 0 1 12 5c7 0 10 7 10 7a13.16 13.16 0 0 1-1.67 2.68"/>
                    <path d="M6.61 6.61A13.526 13.526 0 0 0 2 12s3 7 10 7a9.74 9.74 0 0 0 5.39-1.61"/>
                    <line x1="2" y1="2" x2="22" y2="22"/>
                </svg>
            </button>
        </div>
        <button type="submit">Ingresar al Sistema</button>

        <div style="text-align: right; margin-top: 10px;">
            <a href="/olvide-password" style="color: #001BA0; font-size: 13px; text-decoration: none; font-weight: 600;">¿Olvidaste tu contraseña?</a>
            <div style="text-align: center; margin-top: 22px; padding-top: 18px; border-top: 1px solid #e2e8f0;">
        <p style="margin: 0 0 8px 0; color: #64748b; font-size: 13.5px;">¿Aún no tienes usuario registrado?</p>
        <a href="/registro" style="display: inline-block; background-color: #CAFBFF; color: #000060; text-decoration: none; font-weight: 700; font-size: 14px; padding: 10px 20px; border-radius: 8px; transition: 0.2s;">
            Crear Nueva Cuenta
        </a>
    </div>
        </div>
    </form>


<script>
    function togglePassword() {
        const input = document.getElementById('campo-password');
        const ojoAbierto = document.getElementById('icono-abierto');
        const ojoCerrado = document.getElementById('icono-cerrado');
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

