<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Registro de Personal - Alcaldía San Salvador Sur</title>
    <link href="https://googleapis.com" rel="stylesheet">
    <style>
        body { font-family: 'Plus Jakarta Sans', sans-serif; background: linear-gradient(135deg, #1933a7 0%, #0d3168 100%); min-height: 100vh; color: #334155; margin: 0; padding: 20px;}
        .card { background: white; padding: 35px; border-radius: 10px; box-shadow: 0 4px 15px rgba(0,0,0,0.08); width: 100%; max-width: 550px; border-top: 5px solid #041E42; }
        h1 { color: #041E42; text-align: center; font-size: 22px; margin-bottom: 5px; }
        p.subtitulo { text-align: center; color: #64748b; font-size: 14px; margin-bottom: 20px; border-bottom: 2px solid #CAFBFF; padding-bottom: 10px; }
        .grid-2 { display: grid; grid-template-columns: 1fr 1fr; gap: 15px; }
        label { font-weight: 600; color: #041E42; display: block; margin-top: 12px; font-size: 13px; }
        input, select { width: 100%; padding: 10px; margin-top: 5px; border: 1px solid #cbd5e1; border-radius: 6px; box-sizing: border-box; font-family: inherit; }
        button { background-color: #041E42; color: white; border: none; padding: 12px; margin-top: 25px; width: 100%; border-radius: 6px; font-size: 16px; cursor: pointer; font-weight: 700; }
        button:hover { background-color: #0a2d5e; }
        .link-login { display: block; text-align: center; margin-top: 15px; color: #041E42; text-decoration: none; font-size: 14px; font-weight: 600; }
        .alerta-error { background-color: #fee2e2; color: #991b1b; padding: 10px; border-radius: 6px; margin-bottom: 15px; font-size: 13px; }
    </style>
</head>
<body>

<div class="card">
    <div style="text-align: center; margin-bottom: 15px;">
    <img src="{{ asset('img/logoSSS2.jpeg') }}" alt="Logotipo oficial de la Alcaldía Municipal de San Salvador Sur, con la identificación institucional de la municipalidad sobre un fondo blanco." style="max-height: 200px; width: auto;">
</div>
    <h1> Alcaldía San Salvador Sur</h1>
    <p class="subtitulo">Registro de Nuevo Empleado</p>

    @if($errors->any())
        <div class="alerta-error">
            @foreach($errors->all() as $error)
                <div>• {{ $error }}</div>
            @endforeach
        </div>
    @endif

    <form action="{{ route('register.post') }}" method="POST">
                @csrf
        <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 12px;">
            <div>
                <label>Nombre:</label>
                <input type="text" name="nombre" placeholder="Ej. Juan" required>
            </div>
            <div>
                <label>Apellido:</label>
                <input type="text" name="apellido" placeholder="Ej. Pérez" required>
            </div>
        </div>

        <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 12px;">
            <div>
                <label>Cargo:</label>
                <input type="text" name="cargo" placeholder="Ej. Auxiliar Administrativo" required>
            </div>
            <div>
                <label>Departamento / Unidad:</label>
                <input type="text" name="departamento_unidad" placeholder="Ej. Catastro / TI" required>
            </div>
        </div>

        <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 12px;">
            <div>
                <label>Teléfono Ext. / Celular:</label>
                <input type="text" name="telefono" placeholder="Ej. 7777-0000" required>
            </div>
            <div>
                <label>Nombre de Usuario:</label>
                <input type="text" name="nombre_solicitante" placeholder="Ej. jperez" autocomplete="new-password" required>
            </div>
        </div>

        <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 12px;">
            <div>
                <label>Distrito Municipal:</label>
                <select name="distrito" required>
                    <option value="San Marcos">San Marcos</option>
                    <option value="Santo Tomas">Santo Tomás</option>
                    <option value="Panchimalco">Panchimalco</option>
                    <option value="Santiago Texacuangos">Santiago Texacuangos</option>
                    <option value="Rosario de Mora">Rosario de Mora</option>
                </select>
            </div>
            <div>
                <label>Correo Institucional:</label>
                <input type="email" name="correo" placeholder="nombre.apellido@sansalvadorsur.gob.sv" autocomplete="off" required>
            </div>
        </div>

                <label>Contraseña (mínimo 6 caracteres):</label>
        <div style="position: relative; width: 100%; display: flex; align-items: center;">
            <input type="password" id="pass-reg" name="password" minlength="6" placeholder="••••••••" autocomplete="new-password" required style="width: 100%; padding-right: 42px;">
            <button type="button" onclick="togglePass('pass-reg', this)" aria-label="Mostrar contraseña" style="position: absolute; right: 12px; top: 50%; transform: translateY(-50%); width: auto; margin: 0; padding: 0; background: none; border: none; cursor: pointer; color: #64748b; display: flex; align-items: center;">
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

        <button type="submit">Crear Mi Cuenta</button>
    </form>
    <a href="{{ route('login') }}" class="link-login">¿Ya tienes una cuenta? Inicia sesión</a>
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
