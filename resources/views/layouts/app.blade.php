<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>{{ $title ?? 'Cicilan' }} — Cicilan</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=Public+Sans:wght@400;600;800&display=swap">
    <style>
        :root {
            --paper: #EEF3F0; --sheet: #FBFDFC; --ink: #1F2A44; --muted: #5A6780;
            --pen: #2B59C3; --stamp: #C8323C; --line: #C9D6CF; --ok: #1E7A52;
        }
        * { box-sizing: border-box; }
        body { margin: 0; background: var(--paper); color: var(--ink); font: 16px/1.5 "Public Sans", system-ui, sans-serif; }
        a { color: var(--pen); }
        .wrap { max-width: 960px; margin: 0 auto; padding: 0 20px; }
        header.top { border-bottom: 2px solid var(--ink); background: var(--sheet); }
        header.top .wrap { display: flex; align-items: center; justify-content: space-between; height: 60px; }
        .brand { font-weight: 800; font-size: 1.2rem; text-decoration: none; color: var(--ink); letter-spacing: -.02em; }
        main.wrap { padding: 32px 20px 64px; }
        h1 { font-size: 1.9rem; line-height: 1.2; letter-spacing: -.02em; margin: 0 0 4px; }
        h2 { font-size: 1.15rem; margin: 32px 0 12px; }
        .sub { color: var(--muted); margin: 0; }
        .num { font-variant-numeric: tabular-nums; }
        .row { display: flex; gap: 12px; align-items: center; flex-wrap: wrap; }
        .spread { justify-content: space-between; }
        .btn { display: inline-block; font: inherit; font-weight: 600; padding: 9px 16px; border: 2px solid var(--ink); border-radius: 6px; background: var(--ink); color: #fff; text-decoration: none; cursor: pointer; }
        .btn.ghost { background: transparent; color: var(--ink); }
        .btn.small { padding: 4px 10px; font-size: .9rem; }
        .btn.danger { background: transparent; border-color: var(--stamp); color: var(--stamp); }
        .btn:focus-visible, input:focus-visible, textarea:focus-visible, a:focus-visible { outline: 3px solid var(--pen); outline-offset: 2px; }
        .linkbtn { background: none; border: 0; padding: 0; font: inherit; color: var(--muted); text-decoration: underline; cursor: pointer; }
        .sheet { background: var(--sheet); border: 1px solid var(--line); border-radius: 8px; padding: 20px; }
        .flash { background: #E3F1EA; border-left: 4px solid var(--ok); padding: 10px 14px; margin-bottom: 24px; }
        .errors { background: #FBE9EA; border-left: 4px solid var(--stamp); padding: 10px 14px; margin-bottom: 16px; }
        .errors ul { margin: 0; padding-left: 18px; }
        form.grid { display: grid; gap: 14px; grid-template-columns: repeat(2, minmax(0, 1fr)); }
        form.grid .full { grid-column: 1 / -1; }
        label { display: block; font-weight: 600; font-size: .92rem; margin-bottom: 4px; }
        input, textarea { width: 100%; font: inherit; padding: 9px 11px; border: 1px solid #9FB1A8; border-radius: 6px; background: #fff; color: var(--ink); }
        .hint { color: var(--muted); font-size: .85rem; }
        table { width: 100%; border-collapse: collapse; }
        th, td { text-align: left; padding: 10px 8px; border-bottom: 1px solid var(--line); vertical-align: top; }
        th { font-size: .85rem; color: var(--muted); font-weight: 600; }
        td.r, th.r { text-align: right; }

        /* The installment card: one box per month, stamped when covered. */
        .card-grid { display: grid; grid-template-columns: repeat(auto-fill, minmax(44px, 1fr)); gap: 6px; }
        .month { aspect-ratio: 1; border: 1.5px dashed #9FB1A8; border-radius: 4px; display: grid; place-items: center; font-size: .78rem; color: var(--muted); position: relative; }
        .month.paid { border: 2px solid var(--stamp); color: var(--stamp); font-weight: 800; transform: rotate(-4deg); background: #FDF3F3; }
        .month.next { border: 2px solid var(--pen); color: var(--pen); font-weight: 600; }

        .plan { display: grid; grid-template-columns: 1fr auto; gap: 16px; padding: 20px 0; border-bottom: 1px solid var(--line); text-decoration: none; color: inherit; }
        .plan:hover h3 { text-decoration: underline; }
        .plan h3 { margin: 0; font-size: 1.15rem; }
        .meter { height: 8px; background: var(--line); border-radius: 4px; overflow: hidden; margin-top: 10px; }
        .meter span { display: block; height: 100%; background: var(--pen); }
        .stamp { display: inline-block; border: 2px solid var(--stamp); color: var(--stamp); font-weight: 800; padding: 0 8px; border-radius: 4px; transform: rotate(-4deg); }
        .figures { display: grid; grid-template-columns: repeat(4, minmax(0, 1fr)); gap: 0; border: 1px solid var(--line); border-radius: 8px; background: var(--sheet); margin: 24px 0; }
        .figures div { padding: 14px 16px; border-right: 1px solid var(--line); }
        .figures div:last-child { border-right: 0; }
        .figures dt { font-size: .85rem; color: var(--muted); }
        .figures dd { margin: 2px 0 0; font-size: 1.2rem; font-weight: 800; }
        .thumb { width: 72px; height: 72px; object-fit: cover; border-radius: 4px; border: 1px solid var(--line); display: block; }
        .empty { text-align: left; padding: 40px 0; }
        @media (max-width: 640px) {
            form.grid { grid-template-columns: 1fr; }
            .figures { grid-template-columns: repeat(2, minmax(0, 1fr)); }
            .figures div:nth-child(2) { border-right: 0; }
            .figures div:nth-child(-n+2) { border-bottom: 1px solid var(--line); }
            .hide-sm { display: none; }
        }
        @media (prefers-reduced-motion: reduce) { .month.paid, .stamp { transform: none; } }
    </style>
</head>
<body>
<header class="top">
    <div class="wrap">
        <a class="brand" href="{{ auth()->check() ? route('installments.index') : route('login') }}">Cicilan</a>
        @auth
            <form method="POST" action="{{ route('logout') }}" class="row">
                @csrf
                <span class="hint hide-sm">{{ auth()->user()->name }}</span>
                <button class="linkbtn">Keluar</button>
            </form>
        @endauth
    </div>
</header>
<main class="wrap">
    @if (session('status'))
        <div class="flash" role="status">{{ session('status') }}</div>
    @endif
    @if ($errors->any())
        <div class="errors" role="alert">
            <ul>@foreach ($errors->all() as $error)<li>{{ $error }}</li>@endforeach</ul>
        </div>
    @endif
    @yield('content')
</main>
</body>
</html>
