<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="description" content="Sistema de citas del consultorio dental: pacientes, agenda y reportes.">
    <title>{{ $title ?? 'Citas' }} · Consultorio Dental</title>
    <style>
        :root { --fg:#1f2937; --bg:#f9fafb; --card:#fff; --brand:#0b5cad; --border:#d1d5db; --danger:#b91c1c; --ok:#166534; }
        * { box-sizing: border-box; }
        body { margin:0; font-family: system-ui, sans-serif; color:var(--fg); background:var(--bg); line-height:1.5; }
        header { background:var(--brand); }
        nav { display:flex; gap:1rem; padding:.75rem 1rem; max-width:960px; margin:auto; }
        nav a { color:#fff; text-decoration:none; padding:.25rem .5rem; border-radius:4px; }
        nav a[aria-current="page"] { background:#fff; color:var(--brand); font-weight:600; }
        main { max-width:960px; margin:1rem auto; padding:0 1rem; }
        h1 { font-size:1.5rem; } h2 { font-size:1.2rem; }
        .card { background:var(--card); border:1px solid var(--border); border-radius:8px; padding:1rem; margin-bottom:1rem; }
        .grid { display:grid; gap:.75rem; grid-template-columns:repeat(auto-fit,minmax(180px,1fr)); }
        label { display:block; font-weight:600; margin-bottom:.25rem; }
        input, select { width:100%; padding:.5rem; border:1px solid var(--border); border-radius:4px; font:inherit; }
        button { background:var(--brand); color:#fff; border:0; border-radius:4px; padding:.5rem 1rem; font:inherit; cursor:pointer; }
        button.danger { background:var(--danger); }
        .error { color:var(--danger); margin:.25rem 0 0; font-size:.9rem; }
        .flash { padding:.75rem 1rem; border-radius:4px; margin-bottom:1rem; }
        .flash.ok { background:#dcfce7; color:var(--ok); }
        .flash.bad { background:#fee2e2; color:var(--danger); }
        table { width:100%; border-collapse:collapse; }
        th, td { text-align:left; padding:.5rem; border-bottom:1px solid var(--border); }
        .table-wrap { overflow-x:auto; }
    </style>
    @livewireStyles
</head>
<body>
    <header>
        <nav aria-label="Principal">
            <a href="{{ route('appointments') }}" @if(request()->routeIs('appointments')) aria-current="page" @endif>Citas</a>
            <a href="{{ route('patients') }}" @if(request()->routeIs('patients')) aria-current="page" @endif>Pacientes</a>
            <a href="{{ route('reports') }}" @if(request()->routeIs('reports')) aria-current="page" @endif>Reportes</a>
        </nav>
    </header>
    <main>{{ $slot }}</main>
    @livewireScripts
</body>
</html>
