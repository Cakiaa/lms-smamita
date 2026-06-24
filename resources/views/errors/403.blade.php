<!doctype html>
<html lang="id" data-bs-theme="dark">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1, viewport-fit=cover">
    <title>403 — Akses Ditolak | {{ config('app.name') }}</title>
    <style>@import url("https://rsms.me/inter/inter.css");</style>
    <link rel="stylesheet" href="{{ asset('vendor/tabler/css/tabler.css') }}">
    <style>
        :root {
            --bg:         #1a2e35;
            --text:       #ececec;
            --text-muted: rgba(236,236,236,.55);
        }
        [data-bs-theme="light"] {
            --bg:         #f0f4f8;
            --text:       #1a2e35;
            --text-muted: rgba(26,46,53,.55);
        }

        *, *::before, *::after { box-sizing: border-box; }

        body {
            font-family: 'Inter', sans-serif;
            background: var(--bg);
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            margin: 0;
            padding: 1rem;
            transition: background .35s ease;
        }

        .error-container {
            text-align: center;
            max-width: 480px;
            width: 100%;
        }

        .error-icon {
            color: #F97316;
            margin-bottom: 1rem;
            animation: pulse-lock 2.5s ease-in-out infinite;
        }
        @keyframes pulse-lock {
            0%, 100% { transform: scale(1);    filter: drop-shadow(0 0 0px #F97316); }
            50%       { transform: scale(1.07); filter: drop-shadow(0 0 12px #F97316aa); }
        }

        .error-code {
            font-size: 5.5rem;
            font-weight: 900;
            line-height: 1;
            color: var(--text);
            letter-spacing: -4px;
            margin-bottom: .2rem;
            transition: color .35s;
        }

        .error-title {
            font-size: 1.35rem;
            font-weight: 700;
            color: var(--text);
            margin-bottom: .5rem;
            transition: color .35s;
        }

        .error-subtitle {
            font-size: .95rem;
            color: var(--text-muted);
            margin-bottom: 2rem;
            transition: color .35s;
        }

        .btn-home {
            display: inline-flex;
            align-items: center;
            gap: .5rem;
            background: #1B3D8C;
            color: #fff;
            font-weight: 600;
            font-size: .95rem;
            padding: .65rem 1.75rem;
            border-radius: 8px;
            text-decoration: none;
            transition: background .2s;
        }
        .btn-home:hover { background: #163275; color: #fff; }

        .btn-back {
            display: inline-flex;
            color: var(--text-muted);
            font-size: .9rem;
            text-decoration: none;
            margin-top: .75rem;
            transition: color .2s;
        }
        .btn-back:hover { color: var(--text); }
    </style>
</head>
<body>
    <div class="error-container">
        <div class="error-icon">
            <svg xmlns="http://www.w3.org/2000/svg" width="76" height="76"
                 fill="currentColor" viewBox="0 0 16 16">
                <path d="M8 1a2 2 0 0 1 2 2v4H6V3a2 2 0 0 1 2-2m3 6V3a3 3 0 0 0-6
                         0v4a2 2 0 0 0-2 2v5a2 2 0 0 0 2 2h6a2 2 0 0 0
                         2-2V9a2 2 0 0 0-2-2"/>
            </svg>
        </div>

        <div class="error-code">403</div>
        <div class="error-title">Akses Ditolak</div>
        <div class="error-subtitle">
            {{ isset($exception) && $exception->getMessage()
                ? $exception->getMessage()
                : 'Anda tidak memiliki izin untuk mengakses halaman ini.' }}
        </div>

        <div>
            <a href="{{ url('/dashboard') }}" class="btn-home">
                <svg xmlns="http://www.w3.org/2000/svg" width="18" height="18"
                     fill="currentColor" viewBox="0 0 16 16">
                    <path d="M8.354 1.146a.5.5 0 0 0-.708 0l-6 6-.006.007-.003.003A.5.5
                             0 0 0 1.5 7.5v7a.5.5 0 0 0 .5.5h4.5a.5.5 0 0
                             0 .5-.5v-4h2v4a.5.5 0 0 0 .5.5H14a.5.5 0 0 0
                             .5-.5v-7a.5.5 0 0 0-.146-.354L13 5.793V2.5a.5.5
                             0 0 0-.5-.5h-1a.5.5 0 0 0-.5.5v1.293z"/>
                </svg>
                Kembali ke Dashboard
            </a>
        </div>
        <div>
            <a href="javascript:history.back()" class="btn-back">
                ← Kembali ke halaman sebelumnya
            </a>
        </div>
    </div>
</body>
</html>
