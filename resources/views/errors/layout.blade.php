{{-- Self-contained: no database, session, Vite or JavaScript, so it still works when those fail. --}}
<!DOCTYPE html>
<html lang="vi">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <meta name="robots" content="noindex">
        <title>{{ $title }} – Nihongo Visual</title>
        <link rel="icon" href="/favicon.svg?v=2" type="image/svg+xml">
        <style>
            :root { --bg: #fdfcf8; --card: #fff; --text: #141a2b; --muted: #59627a; --primary: #334fb8; --line: #dfe3f0; }
            @media (prefers-color-scheme: dark) { :root { --bg: #0e1220; --card: #171c2e; --text: #eef0f8; --muted: #a5adc4; --primary: #8ea3f5; --line: #2b3350; } }
            * { box-sizing: border-box; }
            body { margin: 0; min-height: 100vh; display: grid; place-items: center; padding: 24px; background: var(--bg); color: var(--text); font: 17px/1.6 system-ui, 'Segoe UI', sans-serif; }
            main { width: 100%; max-width: 520px; padding: 40px 32px; text-align: center; background: var(--card); border: 1px solid var(--line); border-radius: 24px; }
            .ja { margin: 0; color: var(--primary); font-size: 56px; font-weight: 700; line-height: 1.2; }
            .code { margin: 8px 0 0; color: var(--muted); font-weight: 600; }
            h1 { margin: 16px 0 8px; font-size: 26px; line-height: 1.3; }
            p { margin: 0; }
            .links { display: flex; flex-wrap: wrap; justify-content: center; gap: 12px; margin-top: 28px; }
            a { padding: 10px 20px; border: 2px solid var(--primary); border-radius: 12px; color: var(--primary); font-weight: 700; text-decoration: none; }
            a.main { background: var(--primary); color: var(--card); }
        </style>
    </head>
    <body>
        <main>
            <p class="ja" lang="ja" aria-hidden="true">{{ $ja }}</p>
            <p class="code">Lỗi {{ $code }}</p>
            <h1>{{ $title }}</h1>
            <p>{{ $message }}</p>
            <div class="links">
                <a class="main" href="/">Về trang chủ</a>
                @isset($link)<a href="{{ $link[0] }}">{{ $link[1] }}</a>@endisset
            </div>
        </main>
    </body>
</html>
