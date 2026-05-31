<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>TaskFlow – @yield('title', 'Task Manager')</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">
    <style>
        *, *::before, *::after { box-sizing: border-box; margin: 0; padding: 0; }

        :root {
            --bg: #0f172a;
            --surface: #1e293b;
            --surface2: #273549;
            --border: #334155;
            --text: #f1f5f9;
            --text-muted: #94a3b8;
            --accent: #6366f1;
            --accent-hover: #4f46e5;
            --green: #22c55e;
            --red: #ef4444;
            --yellow: #f59e0b;
            --radius: 10px;
        }

        body {
            font-family: 'Inter', sans-serif;
            background: var(--bg);
            color: var(--text);
            min-height: 100vh;
        }

        nav {
            background: var(--surface);
            border-bottom: 1px solid var(--border);
            padding: 0 2rem;
            display: flex;
            align-items: center;
            justify-content: space-between;
            height: 60px;
        }

        nav .brand {
            font-size: 1.25rem;
            font-weight: 700;
            color: var(--accent);
            text-decoration: none;
            letter-spacing: -0.5px;
        }

        nav .brand span { color: var(--text); }

        nav a.nav-btn {
            background: var(--accent);
            color: white;
            padding: 0.45rem 1rem;
            border-radius: var(--radius);
            text-decoration: none;
            font-size: 0.875rem;
            font-weight: 500;
            transition: background 0.2s;
        }
        nav a.nav-btn:hover { background: var(--accent-hover); }

        main { max-width: 1100px; margin: 0 auto; padding: 2rem 1.5rem; }

        /* Flash messages */
        .flash {
            padding: 0.85rem 1.25rem;
            border-radius: var(--radius);
            margin-bottom: 1.5rem;
            font-size: 0.9rem;
            font-weight: 500;
            display: flex;
            align-items: center;
            gap: 0.6rem;
        }
        .flash.success { background: #14532d; color: #86efac; border: 1px solid #166534; }
        .flash.error   { background: #450a0a; color: #fca5a5; border: 1px solid #7f1d1d; }

        /* Cards */
        .card {
            background: var(--surface);
            border: 1px solid var(--border);
            border-radius: var(--radius);
            padding: 1.5rem;
            margin-bottom: 1.5rem;
        }

        h1 { font-size: 1.6rem; font-weight: 700; margin-bottom: 0.25rem; }
        h2 { font-size: 1.1rem; font-weight: 600; margin-bottom: 1rem; }
        .subtitle { color: var(--text-muted); font-size: 0.9rem; margin-bottom: 2rem; }

        /* Forms */
        .form-group { margin-bottom: 1.25rem; }
        label { display: block; font-size: 0.85rem; font-weight: 500; color: var(--text-muted); margin-bottom: 0.4rem; }
        input[type=text], input[type=date], textarea, select {
            width: 100%;
            background: var(--bg);
            border: 1px solid var(--border);
            color: var(--text);
            padding: 0.6rem 0.9rem;
            border-radius: 8px;
            font-size: 0.9rem;
            font-family: inherit;
            transition: border-color 0.2s;
        }
        input:focus, textarea:focus, select:focus {
            outline: none;
            border-color: var(--accent);
        }
        textarea { resize: vertical; min-height: 80px; }
        select option { background: var(--surface); }

        .error-msg { color: #fca5a5; font-size: 0.8rem; margin-top: 0.3rem; }

        .btn {
            display: inline-flex;
            align-items: center;
            gap: 0.4rem;
            padding: 0.55rem 1.2rem;
            border: none;
            border-radius: 8px;
            font-size: 0.875rem;
            font-weight: 500;
            cursor: pointer;
            text-decoration: none;
            transition: all 0.2s;
        }
        .btn-primary  { background: var(--accent); color: white; }
        .btn-primary:hover  { background: var(--accent-hover); }
        .btn-secondary { background: var(--surface2); color: var(--text); border: 1px solid var(--border); }
        .btn-secondary:hover { background: var(--border); }
        .btn-danger   { background: transparent; color: var(--red); border: 1px solid var(--red); }
        .btn-danger:hover   { background: var(--red); color: white; }
        .btn-success  { background: var(--green); color: white; }
        .btn-success:hover  { opacity: 0.85; }
        .btn-sm { padding: 0.35rem 0.75rem; font-size: 0.8rem; }

        .badge {
            display: inline-block;
            padding: 0.2rem 0.6rem;
            border-radius: 99px;
            font-size: 0.75rem;
            font-weight: 600;
            color: white;
        }
    </style>
    @stack('styles')
</head>
<body>
    <nav>
        <a href="{{ route('tasks.index') }}" class="brand">Task<span>Flow</span></a>
        <a href="{{ route('tasks.create') }}" class="nav-btn">+ New Task</a>
    </nav>

    <main>
        @if(session('success'))
            <div class="flash success">✓ {{ session('success') }}</div>
        @endif
        @if(session('error'))
            <div class="flash error">✗ {{ session('error') }}</div>
        @endif

        @yield('content')
    </main>
</body>
</html>
