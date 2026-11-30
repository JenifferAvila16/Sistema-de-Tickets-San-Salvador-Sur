<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Recuperar Contraseña - Alcaldía San Salvador Sur</title>
    <link href="https://googleapis.com" rel="stylesheet">
    <style>
        * { box-sizing: border-box; }
        body {
            font-family: 'Plus Jakarta Sans', sans-serif;
            background: linear-gradient(135deg, #000060 0%, #001BA0 100%);
            display: flex;
            justify-content: center;
            align-items: center;
            min-height: 100vh;
            margin: 0;
            padding: 20px;
        }
        .card {
            background: #ffffff;
            padding: 40px;
            border-radius: 16px;
            box-shadow: 0 20px 40px rgba(0, 0, 0, 0.25);
            width: 100%;
            max-width: 420px;
            border-top: 5px solid #CAFBFF;
        }
        .logo-box { text-align: center; margin-bottom: 15px; }
        .logo-box img { max-height: 70px; width: auto; }
        h1 { color: #000060; text-align: center; font-size: 22px; margin: 0 0 8px 0; font-weight: 700; }
        p.subtitulo { text-align: center; color: #64748b; font-size: 13.5px; margin-bottom: 22px; line-height: 1.5; }
        label { font-weight: 600; color: #000060; display: block; margin-bottom: 6px; font-size: 13.5px; }
        input {
            width: 100%;
            padding: 11px 14px;
            border: 1.5px solid #cbd5e1;
            border-radius: 8px;
            font-family: inherit;
            font-size: 14px;
            background: #f8fafc;
        }
        input:focus { outline: none; border-color: #001BA0; background: #fff; }
        button {
            background-color: #000060;
            color: white;
            border: none;
            padding: 13px;
            margin-top: 20px;
            width: 100%;
            border-radius: 8px;
            font-size: 15px;
            cursor: pointer;
            font-weight: 700;
            transition: 0.2s;
        }
        button:hover { background-color: #001BA0; }
        .alerta-error { background-color: #fee2e2; color: #991b1b; padding: 12px; border-radius: 8px; margin-bottom: 15px; font-size: 13px; text-align: center; font-weight: 600; }
        .alerta-exito { background-color: #dcfce7; color: #166534; padding: 12px; border-radius: 8px; margin-bottom: 15px; font-size: 13px; text-align: center; font-weight: 600; }
        .link-volver { display: block; text-align: center; margin-top: 20px; color: #001BA0; text-decoration: none; font-size: 13.5px; font-weight: 700; }
    </style>
</head>
<body>

<div class="card">
    <div class="logo-box">
        <img src="{{ asset('img/logoSSS.jpeg') }}" alt="Alcaldía San Salvador Sur">
    </div>
    <h1>Recuperar Contraseña</h1>
    <p class="subtitulo">Ingresa tu correo institucional y te enviaremos un enlace seguro para restablecer tu clave.</p>

    @if(session('error'))
        <div class="alerta-error">{{ session('error') }}</div>
    @endif

    @if(session('exito'))
        <div class="alerta-exito">{{ session('exito') }}</div>
    @endif

    <form action="{{ route('password.email') }}" method="POST">
        @csrf
        <label>Correo Institucional:</label>
        <input type="email" name="correo" placeholder="usuario@sansalvadorsur.gob.sv" required>

        <button type="submit">Enviar Enlace de Recuperación</button>
    </form>

    <a href="/login" class="link-volver">Volver al Inicio de Sesión</a>
</div>

</body>
</html>
