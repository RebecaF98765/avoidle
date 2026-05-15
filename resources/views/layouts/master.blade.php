<!DOCTYPE html>
<html lang="ca">
<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>@yield('title', config('app.name', 'Avoidle'))</title>

    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&display=swap" rel="stylesheet">

    <style>
        * { box-sizing: border-box; }

        :root{
            --bg: #f5f7fb;
            --panel: #ffffff;
            --text: #0f172a;
            --muted: #64748b;
            --border: #e2e8f0;
            --shadow: 0 10px 30px rgba(15, 23, 42, 0.06);
            --shadow2: 0 6px 18px rgba(15, 23, 42, 0.05);
            --radius: 18px;

            --sidebar-w: 280px;
        }

        body{
            margin: 0;
            font-family: Inter, system-ui, -apple-system, sans-serif;
            background: var(--bg);
            color: var(--text);
        }

        /* Shell */
        .shell{
            display: grid;
            grid-template-columns: var(--sidebar-w) 1fr;
            min-height: 100vh;
        }

        .main{
            padding: 28px 26px 0;
        }

        .page{
            max-width: 1100px;
            margin: 0 auto;
            padding-bottom: 240px; /* espai per teclat fixed */
        }

        /* Teclat fixed global */
        .keyboard-sticky{
            position: fixed;
            left: var(--sidebar-w);
            right: 0;
            bottom: 0;
            background: rgba(245,247,251,0.92);
            backdrop-filter: blur(14px);
            border-top: 1px solid var(--border);
            padding: 14px 18px;
            z-index: 60;
        }
        .keyboard-inner{
            max-width: 1100px;
            margin: 0 auto;
        }

        /* Responsive */
        @media (max-width: 980px){
            :root{ --sidebar-w: 0px; }
            .shell{ grid-template-columns: 1fr; }
            .main{ padding: 18px 16px 0; }
            .keyboard-sticky{ left: 0; }
        }
    </style>

    @stack('styles')
</head>
<body>

<div class="shell">
    @include('layouts.navigation')

    <main class="main">
        <div class="page">
            @yield('content')
        </div>
    </main>
</div>

@stack('scripts')
</body>
</html>