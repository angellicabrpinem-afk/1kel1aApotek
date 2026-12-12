<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>GoApotek | Pilih Anggota</title>
    <style>
        :root {
            color-scheme: light;
            --ink: #203334;
            --muted: #647779;
            --teal: #087f82;
            --teal-dark: #075e61;
            --mint: #e7f7f3;
            --line: #d6e9e5;
        }

        * { box-sizing: border-box; }

        body {
            min-height: 100vh;
            margin: 0;
            padding: 32px 18px;
            display: grid;
            place-items: center;
            color: var(--ink);
            background: linear-gradient(145deg, #f1fbf8, #e1f3f1 55%, #f8fcfb);
            font-family: "Segoe UI", Arial, sans-serif;
        }

        .page { width: min(920px, 100%); }

        .brand {
            margin-bottom: 28px;
            text-align: center;
        }

        .brand-icon { font-size: 40px; }
        .brand h1 { margin: 8px 0 4px; font-size: clamp(30px, 6vw, 44px); }
        .brand p { margin: 0; color: var(--muted); }

        .panel {
            padding: clamp(24px, 5vw, 44px);
            border: 1px solid var(--line);
            border-radius: 24px;
            background: rgba(255, 255, 255, .92);
            box-shadow: 0 18px 48px rgba(27, 86, 82, .12);
        }

        .panel h2 { margin: 0; text-align: center; font-size: 25px; }
        .intro { margin: 8px 0 28px; color: var(--muted); text-align: center; }

        .members {
            display: grid;
            grid-template-columns: repeat(2, minmax(0, 1fr));
            gap: 18px;
        }

        .member {
            display: flex;
            min-height: 150px;
            align-items: center;
            gap: 18px;
            padding: 24px;
            border: 1px solid var(--line);
            border-radius: 18px;
            color: var(--ink);
            background: #fbfefd;
            text-decoration: none;
            transition: transform .2s, border-color .2s, box-shadow .2s;
        }

        .member:hover, .member:focus-visible {
            transform: translateY(-3px);
            border-color: var(--teal);
            box-shadow: 0 10px 24px rgba(27, 86, 82, .12);
        }

        .avatar {
            display: grid;
            width: 64px;
            height: 64px;
            flex: 0 0 64px;
            place-items: center;
            border-radius: 50%;
            background: var(--mint);
            font-size: 30px;
        }

        .member strong { display: block; color: var(--teal-dark); font-size: 22px; }
        .member span:last-child { color: var(--muted); font-size: 14px; }

        .login {
            display: block;
            width: fit-content;
            margin: 28px auto 0;
            padding: 11px 22px;
            border: 1px solid var(--teal);
            border-radius: 999px;
            color: var(--teal-dark);
            font-weight: 600;
            text-decoration: none;
        }

        .login:hover, .login:focus-visible { color: #fff; background: var(--teal); }

        @media (max-width: 580px) {
            .members { grid-template-columns: 1fr; }
            .member { min-height: 120px; }
        }
    </style>
</head>
<body>
    <div class="page">
        <header class="brand">
            <div class="brand-icon" aria-hidden="true">🍀</div>
            <h1>GoApotek</h1>
            <p>Selamat datang, silakan pilih halaman anggota.</p>
        </header>

        <main class="panel">
            <h2>Pilih Anggota</h2>
            <p class="intro">Pilih nama untuk langsung membuka halaman beranda.</p>

            <div class="members">
                <a class="member" href="alisa/beranda.php">
                    <span class="avatar" aria-hidden="true">🌷</span>
                    <span><strong>Alisa</strong><span>Masuk ke beranda Alisa</span></span>
                </a>
                <a class="member" href="ismi/beranda.php">
                    <span class="avatar" aria-hidden="true">🌿</span>
                    <span><strong>Ismi</strong><span>Masuk ke beranda Ismi</span></span>
                </a>
            </div>

            <a class="login" href="index.php">Masuk ke Login GoApotek</a>
        </main>
    </div>
</body>
</html>
