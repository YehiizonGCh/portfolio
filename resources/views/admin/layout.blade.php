<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin — Portfolio</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600&display=swap" rel="stylesheet"/>
    <style>
    * { font-family: 'Inter', sans-serif; box-sizing: border-box; }

    .nav-link { transition: all 0.15s ease; text-decoration: none; }
    .nav-link:hover { background: #f1f5f9 !important; color: #0f172a !important; }

    /* Inputs globales */
    input[type=text], input[type=email], input[type=url],
    input[type=number], input[type=file], textarea, select {
        width: 100%;
        padding: 9px 12px;
        border: 1px solid #e2e8f0;
        border-radius: 8px;
        font-size: 13.5px;
        color: #0f172a;
        background: #ffffff;
        transition: border-color 0.15s, box-shadow 0.15s;
    }
    input:focus, textarea:focus, select:focus {
        outline: none;
        border-color: #6366f1;
        box-shadow: 0 0 0 3px rgba(99,102,241,0.1);
    }

    /* Labels */
    label {
        display: block;
        font-size: 13px;
        font-weight: 500;
        color: #374151;
        margin-bottom: 6px;
    }

    /* Cards */
    .admin-card {
        background: #ffffff;
        border: 1px solid #e2e8f0;
        border-radius: 12px;
        padding: 28px;
    }

    /* Botón primario */
    .btn-primary {
        display: inline-flex;
        align-items: center;
        gap: 6px;
        padding: 9px 18px;
        background: #6366f1;
        color: white;
        border: none;
        border-radius: 8px;
        font-size: 13.5px;
        font-weight: 500;
        cursor: pointer;
        text-decoration: none;
        transition: opacity 0.15s;
    }
    .btn-primary:hover { opacity: 0.85; }

    /* Botón secundario */
    .btn-secondary {
        display: inline-flex;
        align-items: center;
        gap: 6px;
        padding: 9px 18px;
        background: #ffffff;
        color: #374151;
        border: 1px solid #e2e8f0;
        border-radius: 8px;
        font-size: 13.5px;
        font-weight: 500;
        cursor: pointer;
        text-decoration: none;
        transition: background 0.15s;
    }
    .btn-secondary:hover { background: #f8fafc; }

    /* Botón danger */
    .btn-danger {
        display: inline-flex;
        align-items: center;
        gap: 6px;
        padding: 9px 18px;
        background: #fff1f2;
        color: #ef4444;
        border: 1px solid #fecdd3;
        border-radius: 8px;
        font-size: 13.5px;
        font-weight: 500;
        cursor: pointer;
        text-decoration: none;
        transition: background 0.15s;
    }
    .btn-danger:hover { background: #ffe4e6; }

    /* Badge nuevo */
    .badge-new {
        display: inline-block;
        padding: 2px 8px;
        background: #ede9fe;
        color: #6366f1;
        border-radius: 99px;
        font-size: 11px;
        font-weight: 600;
    }
</style>
</head>
<body style="background:#f8fafc; color:#0f172a; margin:0;">

<div style="display:flex; min-height:100vh;">

    <!-- Sidebar -->
    <aside style="width:240px; background:#ffffff; border-right:1px solid #e2e8f0; padding:20px 12px; display:flex; flex-direction:column; position:fixed; top:0; left:0; height:100vh; overflow-y:auto;">

        <!-- Logo -->
        <div style="padding:4px 12px; margin-bottom:28px;">
            <p style="font-size:11px; font-weight:600; color:#94a3b8; text-transform:uppercase; letter-spacing:0.08em; margin:0 0 4px;">Panel de control</p>
            <p style="font-size:15px; font-weight:600; color:#0f172a; margin:0;">Portfolio Admin</p>
        </div>

        <!-- Sección Contenido -->
        <p style="font-size:11px; font-weight:600; color:#94a3b8; text-transform:uppercase; letter-spacing:0.08em; padding:0 12px; margin:0 0 6px;">Contenido</p>

        <nav style="display:flex; flex-direction:column; gap:1px; margin-bottom:20px;">
            <a href="{{ route('admin.profile.edit', 1) }}" class="nav-link"
               style="display:flex; align-items:center; gap:10px; padding:8px 12px; border-radius:7px; font-size:13.5px; color:#475569;">
                <span>👤</span> Perfil
            </a>
            <a href="{{ route('admin.experiences.index') }}" class="nav-link"
               style="display:flex; align-items:center; gap:10px; padding:8px 12px; border-radius:7px; font-size:13.5px; color:#475569;">
                <span>💼</span> Experiencia
            </a>
            <a href="{{ route('admin.educations.index') }}" class="nav-link"
               style="display:flex; align-items:center; gap:10px; padding:8px 12px; border-radius:7px; font-size:13.5px; color:#475569;">
                <span>🎓</span> Educación
            </a>
            <a href="{{ route('admin.skills.index') }}" class="nav-link"
               style="display:flex; align-items:center; gap:10px; padding:8px 12px; border-radius:7px; font-size:13.5px; color:#475569;">
                <span>⚙️</span> Habilidades
            </a>
            <a href="{{ route('admin.projects.index') }}" class="nav-link"
               style="display:flex; align-items:center; gap:10px; padding:8px 12px; border-radius:7px; font-size:13.5px; color:#475569;">
                <span>🚀</span> Proyectos
            </a>
            <a href="{{ route('admin.certifications.index') }}" class="nav-link"
               style="display:flex; align-items:center; gap:10px; padding:8px 12px; border-radius:7px; font-size:13.5px; color:#475569;">
                <span>🏆</span> Certificaciones
            </a>
        </nav>

        <!-- Sección Comunicación -->
        <p style="font-size:11px; font-weight:600; color:#94a3b8; text-transform:uppercase; letter-spacing:0.08em; padding:0 12px; margin:0 0 6px;">Comunicación</p>

        <nav style="display:flex; flex-direction:column; gap:1px; margin-bottom:20px;">
            <a href="{{ route('admin.contacts.index') }}" class="nav-link"
               style="display:flex; align-items:center; gap:10px; padding:8px 12px; border-radius:7px; font-size:13.5px; color:#475569;">
                <span>📬</span> Mensajes
            </a>
        </nav>

        <!-- Sección Herramientas -->
        <p style="font-size:11px; font-weight:600; color:#94a3b8; text-transform:uppercase; letter-spacing:0.08em; padding:0 12px; margin:0 0 6px;">Herramientas</p>

        <nav style="display:flex; flex-direction:column; gap:1px;">
            <a href="{{ route('cv.download') }}" class="nav-link"
               style="display:flex; align-items:center; gap:10px; padding:8px 12px; border-radius:7px; font-size:13.5px; color:#475569;">
                <span>📄</span> Descargar CV
            </a>
            <a href="{{ route('home') }}" target="_blank" class="nav-link"
               style="display:flex; align-items:center; gap:10px; padding:8px 12px; border-radius:7px; font-size:13.5px; color:#475569;">
                <span>🌐</span> Ver Portfolio
            </a>
        </nav>

        <!-- Cerrar sesión -->
        <div style="margin-top:auto; padding-top:20px; border-top:1px solid #e2e8f0;">
            <form method="POST" action="{{ route('logout') }}">
                @csrf
                <button type="submit" class="nav-link"
                        style="display:flex; align-items:center; gap:10px; padding:8px 12px; border-radius:7px; font-size:13.5px; color:#ef4444; background:none; border:none; cursor:pointer; width:100%;">
                    <span>🚪</span> Cerrar sesión
                </button>
            </form>
        </div>

    </aside>

    <!-- Contenido principal -->
    <div style="margin-left:240px; flex:1; display:flex; flex-direction:column; min-height:100vh;">

        <!-- Topbar -->
        <header style="background:#ffffff; border-bottom:1px solid #e2e8f0; padding:0 32px; height:56px; display:flex; align-items:center; justify-content:space-between; position:sticky; top:0; z-index:10;">
            <div style="font-size:13px; color:#94a3b8;">
                Bienvenido al panel de administración
            </div>
            <div style="display:flex; align-items:center; gap:12px;">
                <div style="width:32px; height:32px; border-radius:50%; background:#6366f1; display:flex; align-items:center; justify-content:center; color:white; font-size:13px; font-weight:600;">
                    A
                </div>
            </div>
        </header>

        <!-- Main -->
        <main style="flex:1; padding:36px 40px; max-width:960px;">

            @if(session('success'))
                <div style="margin-bottom:20px; padding:12px 16px; background:#f0fdf4; border:1px solid #bbf7d0; border-radius:8px; color:#166534; font-size:13.5px; display:flex; align-items:center; gap:8px;">
                    ✅ {{ session('success') }}
                </div>
            @endif

            @yield('content')

        </main>

    </div>

</div>

</body>
</html>