<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield('code') — @yield('title') | Purna Nindya</title>
    <style>
        *, *::before, *::after { box-sizing: border-box; }
        body {
            margin: 0;
            min-height: 100vh;
            display: grid;
            place-items: center;
            padding: 24px;
            font-family: 'Segoe UI', system-ui, -apple-system, BlinkMacSystemFont, Roboto, sans-serif;
            color: #143d2b;
            background-color: #f3f6f3;
            background-image:
                linear-gradient(115deg, transparent 0 69%, rgba(104, 166, 132, 0.08) 69% 84%, transparent 84%),
                linear-gradient(115deg, transparent 0 88%, rgba(237, 148, 30, 0.11) 88% 92%, transparent 92%);
        }
        .card {
            width: 100%;
            max-width: 520px;
            background: #ffffff;
            border: 1px solid #dfe8e2;
            border-radius: 28px;
            padding: 40px 32px;
            text-align: center;
            box-shadow: 0 12px 32px rgba(16, 61, 43, 0.07);
        }
        .logo-wrap {
            width: 68px;
            height: 68px;
            margin: 0 auto 20px;
            border-radius: 9999px;
            border: 3px solid #e99428;
            background: #fbf6ea;
            display: grid;
            place-items: center;
            padding: 6px;
        }
        .logo-wrap img {
            width: 100%;
            height: 100%;
            object-fit: contain;
        }
        .badge {
            display: inline-block;
            padding: 5px 14px;
            border-radius: 9999px;
            background: #e4f3e9;
            color: #176543;
            font-size: 12px;
            font-weight: 700;
            letter-spacing: 0.1em;
            text-transform: uppercase;
        }
        .code {
            margin: 14px 0 6px;
            font-size: 56px;
            font-weight: 800;
            line-height: 1;
            color: #103d2b;
            letter-spacing: -0.03em;
        }
        h1 {
            margin: 0 0 12px;
            font-size: 22px;
            font-weight: 700;
            color: #143d2b;
        }
        p {
            margin: 0 auto 28px;
            max-width: 400px;
            font-size: 15px;
            line-height: 1.6;
            color: #5e7266;
        }
        .actions {
            display: flex;
            flex-wrap: wrap;
            justify-content: center;
            gap: 12px;
        }
        .btn {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            min-height: 44px;
            padding: 0 22px;
            border-radius: 12px;
            font-size: 14px;
            font-weight: 700;
            text-decoration: none;
            cursor: pointer;
            transition: filter 0.15s ease, background-color 0.15s ease;
        }
        .btn-primary {
            background: #e99428;
            color: #2a1b06;
            border: 1px solid #e99428;
        }
        .btn-primary:hover {
            filter: brightness(0.95);
        }
        .btn-secondary {
            background: #ffffff;
            color: #28513d;
            border: 1px solid #d3ddd6;
        }
        .btn-secondary:hover {
            background: #f3f7f4;
        }
        .footer {
            margin-top: 28px;
            padding-top: 18px;
            border-top: 1px solid #edf2ee;
            font-size: 12px;
            color: #7b8d82;
        }
    </style>
</head>
<body>
    <main class="card" role="main">
        <div class="logo-wrap">
            <img src="/images/Purna%20Nindya%20Connection%20Logo.webp" alt="Logo Purna Nindya">
        </div>
        <span class="badge">Paguyuban Purna Nindya</span>
        <div class="code">@yield('code')</div>
        <h1>@yield('title')</h1>
        <p>@yield('message')</p>
        <div class="actions">
            <a href="{{ url('/') }}" class="btn btn-primary">Kembali ke Beranda</a>
            <button type="button" class="btn btn-secondary" onclick="window.history.back()">Halaman Sebelumnya</button>
        </div>
        <div class="footer">
            Purna Bakti PT Nindya Karya
        </div>
    </main>
</body>
</html>
