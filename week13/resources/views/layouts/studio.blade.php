<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield('title', 'Studio Halo — Laravel 13.45.0')</title>
    <style>
        :root {
            --paper: #F7F3EC;
            --surface: #FFFFFF;
            --ink: #1B1917;
            --muted: #645E57;
            --line: #E2D9CC;
            --accent: {{ $activeLanguage['accent'] ?? '#C84B31' }};
            --mono: ui-monospace, 'SFMono-Regular', Menlo, Monaco, Consolas, monospace;
            --serif: Georgia, 'Times New Roman', serif;
            --sans: system-ui, -apple-system, 'Segoe UI', Roboto, Helvetica, Arial, sans-serif;
        }
        * { box-sizing: border-box; }
        body {
            margin: 0;
            background: var(--paper);
            color: var(--ink);
            font-family: var(--sans);
            line-height: 1.55;
            -webkit-font-smoothing: antialiased;
        }
        a { color: inherit; }
        .shell {
            max-width: 1100px;
            margin: 0 auto;
            padding: 28px 20px 64px;
        }
        .topbar {
            display: flex;
            flex-wrap: wrap;
            align-items: center;
            justify-content: space-between;
            gap: 12px;
            padding-bottom: 18px;
            border-bottom: 1.5px solid var(--ink);
            margin-bottom: 28px;
        }
        .brand {
            display: inline-flex;
            align-items: center;
            gap: 10px;
            text-decoration: none;
            font-weight: 800;
            letter-spacing: -0.02em;
            font-size: 1.05rem;
        }
        .brand-dot {
            width: 12px;
            height: 12px;
            border-radius: 999px;
            background: var(--accent);
            display: inline-block;
        }
        .nav {
            display: flex;
            flex-wrap: wrap;
            gap: 8px;
            font-size: 0.88rem;
        }
        .nav a {
            text-decoration: none;
            padding: 6px 12px;
            border: 1px solid var(--line);
            border-radius: 999px;
            background: var(--surface);
            transition: border-color 0.15s ease, transform 0.15s ease;
        }
        .nav a:hover {
            border-color: var(--ink);
            transform: translateY(-1px);
        }
        .footer {
            margin-top: 48px;
            padding-top: 18px;
            border-top: 1px solid var(--line);
            display: flex;
            flex-wrap: wrap;
            justify-content: space-between;
            gap: 10px;
            font-size: 0.85rem;
            color: var(--muted);
        }
        .mono { font-family: var(--mono); }
    </style>
    @stack('styles')
</head>
<body>
    <div class="shell">
        <header class="topbar">
            <a href="{{ route('studio.poster') }}" class="brand">
                <span class="brand-dot" aria-hidden="true"></span>
                <span>STUDIO HALO</span>
                <span class="mono" style="font-size:0.78rem;font-weight:500;color:var(--muted);">PBKK · W13</span>
            </a>
            <nav class="nav" aria-label="Navigasi Studio Halo">
                <a href="{{ route('studio.poster') }}">Poster Tipografi</a>
                <a href="{{ route('studio.card', ['nama' => 'Mahasiswa PBKK']) }}">Kartu Personal</a>
                <a href="{{ route('studio.plain') }}">Plain Text</a>
                <a href="{{ route('api.hello') }}">JSON API</a>
            </nav>
        </header>

        <main>
            @yield('content')
        </main>

        <footer class="footer">
            <span>Studio Halo · Pemrograman Berbasis Kerangka Kerja (PBKK) Week 13</span>
            <span class="mono">Laravel {{ app()->version() }} · PHP {{ PHP_VERSION }}</span>
        </footer>
    </div>
</body>
</html>
