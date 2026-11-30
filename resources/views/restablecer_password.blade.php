<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Nueva Contraseña - Alcaldía San Salvador Sur</title>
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
        p.subtitulo { text-align: center; color: #64748b; font-size: 13.5px; margin-bottom: 20px; }
        label { font-weight: 600; color: #000060; display: block; margin-top: 14px; margin-bottom: 6px; font-size: 13.5px; }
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
            margin-top: 22px;
            width: 100%;
            border-radius: 8px;
            font-size: 15px;
            cursor: pointer;
            font-weight: 700;
        }
        button:hover { background-color: #001BA0; }
        .alerta-error { background-color: #fee2e2; color: #991b1b; padding: 12px; border-radius: 8px; margin-bottom: 15px; font-size: 13px; font-weight: 600; }
    </style>
</head>
<body>

<div class="card">
    <div class="logo-box">
        <img src="{{ asset('img/logoSSS.jpeg') }}" alt="Alcaldía San Salvador Sur">
    </div>
    <h1>Crear Nueva Contraseña</h1>
    <p class="subtitulo">Escribe y confirma tu nueva clave de acceso institucional.</p>

    @if(session('error'))
        <div class="alerta-error">{{ session('error') }}</div>
    @endif

    @if($errors->any())
        <div class="alerta-error">
            @foreach($errors->all() as $error)
                <div>• {{ $error }}</div>
            @endforeach
        </div>
    @endif

    <form action="{{ route('password.update') }}" method="POST">
        @csrf
        <input type="hidden" name="token" value="{{ $token }}">

        <label>Correo Institucional:</label>
        <input type="email" name="correo" value="{{ $email }}" readonly style="background: #e2e8f0; color: #475569;">

        <label>Nueva Contraseña (mínimo 6 caracteres):</label>
        <div style="position: relative; display: flex; align-items: center;">
            <input type="password" id="pass-nueva" name="password" placeholder="••••••••" required style="padding-right: 40px;">
            <span onclick="togglePass('pass-nueva')" style="position: absolute; right: 12px; cursor: pointer; color: #64748b;">👁️</span>
        </div>

        <label>Confirmar Nueva Contraseña:</label>
        <div style="position: relative; display: flex; align-items: center;">
            <input type="password" id="pass-confirm" name="password_confirmation" placeholder="••••••••" required style="padding-right: 40px;">
            <span onclick="togglePass('pass-confirm')" style="position: absolute; right: 12px; cursor: pointer; color: #64748b;">👁️</span>
        </div>

        <button type="submit">Guardar Nueva Contraseña</button>
    </form>
</div>

<script>
    function togglePass(id) {
        const input = document.getElementById(id);
        input.type = (input.type === 'password') ? 'text' : 'password';
    }
</script>

</body>
</html>
