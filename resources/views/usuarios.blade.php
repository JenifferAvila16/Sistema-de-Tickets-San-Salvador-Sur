<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Gestión de Usuarios - Alcaldía San Salvador Sur</title>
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
        .navbar-brand { display: flex; align-items: center; gap: 12px; }
        .navbar-brand img { height: 45px; width: auto; background: white; padding: 4px 8px; border-radius: 6px; }
        .navbar-links { display: flex; align-items: center; gap: 22px; flex-wrap: wrap; }
        .navbar-links a { color: #e2e8f0; text-decoration: none; font-size: 14px; font-weight: 600; padding-bottom: 4px; transition: 0.2s; }
        .navbar-links a:hover, .navbar-links a.activo { color: #CAFBFF; border-bottom: 2px solid #CAFBFF; }
        .user-pill { background: rgba(255, 255, 255, 0.1); padding: 6px 12px; border-radius: 20px; font-size: 13px; color: #CAFBFF; }
        .btn-logout { background-color: rgba(220, 38, 38, 0.85); color: white !important; padding: 6px 14px !important; border-radius: 6px; border-bottom: none !important; }

        /* Contenedor Principal */
        .main-wrapper { padding: 35px 20px; display: flex; justify-content: center; }
        .container { width: 100%; max-width: 1200px; background: #ffffff; padding: 35px; border-radius: 16px; box-shadow: 0 20px 40px rgba(0, 0, 0, 0.25); }
        .header-panel { display: flex; justify-content: space-between; align-items: center; border-bottom: 3px solid #CAFBFF; padding-bottom: 18px; margin-bottom: 22px; flex-wrap: wrap; gap: 15px; }
        .header-panel h1 { color: #000060; margin: 0; font-size: 25px; font-weight: 700; }

        /* Botones */
        .btn-crear { background-color: #000060; color: white; border: none; padding: 11px 18px; border-radius: 8px; font-weight: 700; font-size: 14px; cursor: pointer; }
        .btn-crear:hover { background-color: #001BA0; }

        /* Barra de Búsqueda y Filtros */
        .filtros-bar { display: flex; gap: 10px; background: #f8fafc; padding: 14px; border-radius: 10px; border: 1px solid #e2e8f0; margin-bottom: 22px; flex-wrap: wrap; }
        .filtros-bar input, .filtros-bar select { padding: 9px 12px; border: 1.5px solid #cbd5e1; border-radius: 6px; font-family: inherit; font-size: 13.5px; background: white; }
        .filtros-bar input { flex: 1; min-width: 220px; }
        .btn-filtrar { background: #001BA0; color: white; border: none; padding: 9px 18px; border-radius: 6px; cursor: pointer; font-weight: 700; font-size: 13.5px; }
        .btn-limpiar { background: #e2e8f0; color: #000060; text-decoration: none; padding: 9px 16px; border-radius: 6px; font-weight: 600; font-size: 13.5px; display: flex; align-items: center; }

        /* Tabla */
        .table-responsive { overflow-x: auto; }
        table { width: 100%; border-collapse: collapse; }
        th { background-color: #000060; color: white; font-size: 13px; text-transform: uppercase; letter-spacing: 0.4px; padding: 14px 15px; text-align: left; }
        td { padding: 13px 15px; border-bottom: 1px solid #e2e8f0; font-size: 14px; vertical-align: middle; }
        tr:hover { background-color: #f8fafc; }

        .badge { padding: 4px 10px; border-radius: 6px; font-size: 11px; font-weight: 700; text-transform: uppercase; display: inline-block; }
        .rol-administrador, .rol-admin { background: #e0e7ff; color: #1e1b4b; }
        .rol-tecnico { background: #dbeafe; color: #1e40af; }
        .rol-solicitante { background: #f1f5f9; color: #334155; }
        .estado-activo { background: #dcfce7; color: #166534; }
        .estado-inactivo { background: #fee2e2; color: #991b1b; }

        .acciones-cell { display: flex; gap: 6px; flex-wrap: wrap; }
        .btn-accion { border: none; padding: 6px 11px; border-radius: 6px; font-size: 12.5px; font-weight: 700; cursor: pointer; }
        .btn-editar { background: #001BA0; color: white; }
        .btn-suspender { background: #fee2e2; color: #991b1b; }
        .btn-activar { background: #dcfce7; color: #166534; }

        /* Ventanas Modales (Crear / Editar) */
        .modal-overlay { display: none; position: fixed; top: 0; left: 0; width: 100%; height: 100%; background: rgba(0, 0, 30, 0.65); justify-content: center; align-items: center; z-index: 1000; padding: 20px; }
        .modal-box { background: white; padding: 30px; border-radius: 14px; width: 100%; max-width: 480px; box-shadow: 0 20px 40px rgba(0,0,0,0.3); border-top: 5px solid #000060; }
        .modal-box h2 { color: #000060; margin: 0 0 15px 0; font-size: 20px; }
        .modal-box label { display: block; font-weight: 600; color: #000060; font-size: 13px; margin: 10px 0 4px 0; }
        .modal-box input, .modal-box select { width: 100%; padding: 9px 12px; border: 1.5px solid #cbd5e1; border-radius: 6px; font-family: inherit; font-size: 14px; }
        .modal-footer { display: flex; justify-content: flex-end; gap: 10px; margin-top: 20px; }
        .alerta-exito { background: #dcfce7; color: #166534; padding: 12px; border-radius: 8px; margin-bottom: 18px; font-weight: 600; text-align: center; }
        .alerta-error { background: #fee2e2; color: #991b1b; padding: 12px; border-radius: 8px; margin-bottom: 18px; font-weight: 600; }
    </style>
</head>
<body>

<nav class="navbar">
    <div class="navbar-brand">
        <img src="{{ asset('img/logoSSS.jpeg') }}" alt="San Salvador Sur">
        <div>
            <div style="font-weight: 700; font-size: 15px;">Alcaldía San Salvador Sur</div>
            <div style="font-size: 11px; color: #CAFBFF;">Administración de Personal</div>
        </div>
    </div>
        < class="navbar-links">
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
            <div class="alerta-exito">{{ session('exito') }}</div>
        @endif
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

        <div class="header-panel">
            <div>
                <h1>Gestión de Usuarios y Roles</h1>
                <p style="margin: 4px 0 0 0; color: #64748b; font-size: 14px;">Control centralizado de cuentas, permisos y contraseñas del personal municipal</p>
            </div>
            <button type="button" class="btn-crear" onclick="abrirModalCrear()">+ Nuevo Usuario</button>
        </div>

        <!-- Buscar y Filtrar Usuarios -->
        <form action="/usuarios" method="GET" class="filtros-bar">
            <input type="text" name="buscar" value="{{ request('buscar') }}" placeholder="🔍 Buscar por nombre, apellido o correo...">

            <<option value="solicitante">Solicitante</option>
<option value="tecnico">Técnico TI</option>
<option value="administrador">Administrador</option>


            <select name="distrito">
                <option value="">Todos los distritos</option>
                <option value="San Marcos" {{ request('distrito') == 'San Marcos' ? 'selected' : '' }}>San Marcos</option>
                <option value="Santo Tomas" {{ request('distrito') == 'Santo Tomas' ? 'selected' : '' }}>Santo Tomás</option>
                <option value="Panchimalco" {{ request('distrito') == 'Panchimalco' ? 'selected' : '' }}>Panchimalco</option>
                <option value="Santiago Texacuangos" {{ request('distrito') == 'Santiago Texacuangos' ? 'selected' : '' }}>Santiago Texacuangos</option>
                <option value="Rosario de Mora" {{ request('distrito') == 'Rosario de Mora' ? 'selected' : '' }}>Rosario de Mora</option>
            </select>

            <button type="submit" class="btn-filtrar">Filtrar</button>
            <a href="/usuarios" class="btn-limpiar">Limpiar</a>
        </form>

        <div class="table-responsive">
            <table>
                <thead>
                    <tr>
                        <th>ID</th>
                        <th>Nombre Completo</th>
                        <th>Correo Institucional</th>
                        <th>Distrito</th>
                        <th>Rol</th>
                        <th>Estado</th>
                        <th>Acciones</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($usuarios as $u)
                    <tr>
                        <td><strong>#{{ $u->id }}</strong></td>
                        <td>{{ $u->nombre }} {{ $u->apellido }}</td>
                        <td>{{ $u->correo_institucional }}</td>
                        <td>{{ $u->distrito }}</td>
                        <td>
                            @if($u->rol === 'administrador')
                                <span class="badge rol-administrador">Administrador</span>
                            @elseif($u->rol === 'tecnico')
                                <span class="badge rol-tecnico">Técnico TI</span>
                            @elseif($u->rol === 'solicitante')
                                <span class="badge rol-solicitante">Solicitante</span>
                            @endif
                        </td>
                        <td>
                            @if($u->estado === 'activo')
                                <span class="badge estado-activo">Activo</span>
                            @else
                                <span class="badge estado-inactivo">Inactivo</span>
                            @endif
                        </td>
                        <td class="acciones-cell">
                            <button class="btn-accion btn-editar" onclick="abrirModalEditar({
    id: {{ $u->id }}, nombre: '{{ $u->nombre }}', apellido: '{{ $u->apellido }}', correo: '{{ $u->correo_institucional }}', distrito: '{{ $u->distrito }}', rol: '{{ $u->rol }}' })">Editar</button>
                            @if($u->estado === 'activo')
                                <form action="{{ route('usuarios.estado', $u->id) }}" method="POST" style="display:inline;">
                                    @csrf
                                    <button type="submit" class="btn-accion btn-suspender">Suspender</button>
                                </form>
                            @else
                                <form action="{{ route('usuarios.estado', $u->id) }}" method="POST" style="display:inline;">
                                    @csrf
                                    <button type="submit" class="btn-accion btn-activar">Activar</button>
                                </form>
                            @endif
                        </td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>

        <!-- Modal Crear Usuario -->
<div id="modalCrear" class="modal-overlay">
    <div class="modal-box" style="max-width: 540px;">
        <h2>➕ Crear Nuevo Usuario</h2>
        <form action="{{ route('usuarios.store') }}" method="POST" autocomplete="off">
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
                    <input type="text" name="cargo" placeholder="Ej. Auxiliar" required>
                </div>
                <div>
                    <label>Departamento / Unidad:</label>
                    <input type="text" name="departamento_unidad" placeholder="Ej. Catastro" required>
                </div>
            </div>

            <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 12px;">
                <div>
                    <label>Teléfono:</label>
                    <input type="text" name="telefono" placeholder="Ej. 2222-0000" required>
                </div>
                <div>
                    <label>Nombre de Usuario:</label>
                    <input type="text" name="nombre_solicitante" placeholder="Ej. jperez" autocomplete="new-password" required>
                </div>
            </div>

            <label>Correo Institucional:</label>
            <input type="email" name="correo" placeholder="usuario@sansalvadorsur.gob.sv" autocomplete="off" required>

            <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 12px;">
                <div>
                    <label>Distrito:</label>
                    <select name="distrito" required>
                        <option value="San Marcos">San Marcos</option>
                        <option value="Santo Tomas">Santo Tomás</option>
                        <option value="Panchimalco">Panchimalco</option>
                        <option value="Santiago Texacuangos">Santiago Texacuangos</option>
                        <option value="Rosario de Mora">Rosario de Mora</option>
                    </select>
                </div>
                <div>
                    <label>Rol Asignado:</label>
                    <select name="rol" required>
                        <option value="solicitante">Solicitante</option>
                        <option value="tecnico">Técnico TI</option>
                        <option value="administrador">Administrador</option>
                    </select>
                </div>
            </div>

            <label>Contraseña Inicial (mínimo 6 caracteres):</label>
            <input type="password" name="password" minlength="6" placeholder="••••••••" autocomplete="new-password" required>

            <div class="modal-footer">
                <button type="button" class="btn-limpiar" style="border:none; cursor:pointer;" onclick="cerrarModales()">Cancelar</button>
                <button type="submit" class="btn-crear">Guardar Usuario</button>
            </div>
        </form>
    </div>
</div>

        <!-- Modal Editar Usuario -->
        <div id="modalEditar" class="modal-overlay">
            <div class="modal-box">
                <h2> Editar Usuario</h2>
                <form id="formEditar" method="POST" autocomplete="off">
                    @csrf
@method('PUT')

                    <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 10px;">
                        <div>
                            <label>Nombre:</label>
                            <input type="text" id="editNombre" name="nombre" required>
                        </div>
                        <div>
                            <label>Apellido:</label>
                            <input type="text" id="editApellido" name="apellido" required>
                        </div>
                    </div>
                    <label>Correo Institucional:</label>
                    <input type="email" id="editCorreo" name="correo" placeholder="correo@alcaldiasansalvadorsur.gob.sv" required>
                    <label>Cargo:</label>
                    <input type="text" name="cargo" placeholder="Ej. Auxiliar" required>
                    <label>Departamento / Unidad:</label>
                    <input type="text" name="departamento_unidad" placeholder="Ej. Catastro" required>
                    <label>Teléfono / Extensión:</label>
                    <input type="text" name="telefono" placeholder="Ej. 2222-0000" required>
                    <label>Nombre del Solicitante:</label>
                    <input type="text" name="nombre_solicitante" placeholder="Ej. jperez" required>
                    <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 10px;">
                        <div>
                            <label>Distrito:</label>
                            <select id="editDistrito" name="distrito" required>
                                <option value="San Marcos">San Marcos</option>
                                <option value="Santo Tomas">Santo Tomás</option>
                                <option value="Panchimalco">Panchimalco</option>
                                <option value="Santiago Texacuangos">Santiago Texacuangos</option>
                                <option value="Rosario de Mora">Rosario de Mora</option>
                            </select>
                        </div>
                        <div>
                            <label>Rol Asignado:</label>
                            <select id="editRol" name="rol" required>
                                <option value="solicitante">Solicitante</option>
                                <option value="tecnico">Técnico TI</option>
                                <option value="administrador">Administrador</option>
                            </select>
                </div>
            </div>

            <label>Restablecer Contraseña (dejar vacío para no cambiar):</label>
            <input type="password" name="nueva_password" placeholder="Nueva clave temporal..." autocomplete="new-password">

            <div class="modal-footer" style="margin-top: 20px; display: flex; justify-content: flex-end; gap: 10px;">
                <button type="button" class="btn-limpiar" style="border:none; cursor:pointer;" onclick="cerrarModales()">Cancelar</button>
                <button type="submit" class="btn-crear">Guardar Cambios</button>
            </div>
        </form>
    </div>
</div>

<script>
    function abrirModalCrear() {
        document.getElementById('modalCrear').style.display = 'flex';
    }

    function abrirModalEditar(datos) {
        document.getElementById('formEditar').action = '/usuarios/' + datos.id + '/editar';
        document.getElementById('editNombre').value = datos.nombre;
        document.getElementById('editApellido').value = datos.apellido;
        document.getElementById('editCorreo').value = datos.correo;
        document.getElementById('editDistrito').value = datos.distrito;
        document.getElementById('editRol').value = (datos.rol === 'admin') ? 'administrador' : datos.rol;
        document.getElementById('modalEditar').style.display = 'flex';
    }

    function cerrarModales() {
        document.getElementById('modalCrear').style.display = 'none';
        document.getElementById('modalEditar').style.display = 'none';
    }
</script>

</body>
</html>


