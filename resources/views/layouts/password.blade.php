<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="referrer" content="no-referrer">
    <meta name="robots" content="noindex,nofollow">

    <title>@yield('title') | EduManage</title>

    <link rel="stylesheet"
          href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">

    <style>
        :root {
            color-scheme: light;
            --navy: #071b3a;
            --blue: #174b91;
            --gold: #f5bd28;
            --page: #eaf0f8;
            --card: #ffffff;
            --text: #14213d;
            --muted: #64748b;
            --border: #dce4ef;
            --input: #f8fafc;
            --link: #174b91;
            --success-bg: #ecfdf5;
            --success: #166534;
            --error-bg: #fef2f2;
            --error: #b91c1c;
        }

        html[data-theme="dark"] {
            color-scheme: dark;
            --page: #081426;
            --card: #142238;
            --text: #f1f5f9;
            --muted: #b5c4d8;
            --border: #34465e;
            --input: #0d1b2e;
            --link: #93c5fd;
            --success-bg: #123b2c;
            --success: #a7f3d0;
            --error-bg: #49232d;
            --error: #fecaca;
        }

        * { box-sizing: border-box; }

        body {
            margin: 0;
            min-height: 100vh;
            display: grid;
            place-items: center;
            padding: 30px;
            background: var(--page);
            color: var(--text);
            font-family: Arial, sans-serif;
        }

        .auth-shell {
            width: 100%;
            max-width: 1000px;
            display: grid;
            grid-template-columns: .9fr 1.1fr;
            border-radius: 25px;
            overflow: hidden;
            background: var(--card);
            box-shadow: 0 25px 75px rgba(0,0,0,.16);
        }

        .brand-panel {
            padding: 55px 35px;
            display: flex;
            flex-direction: column;
            align-items: center;
            justify-content: center;
            text-align: center;
            background: linear-gradient(145deg,#071b3a,#174b91);
            color: white;
        }

        .brand-logo {
            width: 220px;
            max-width: 100%;
            height: 180px;
            object-fit: contain;
            border-radius: 18px;
        }

        .brand-panel h2 {
            font-size: 30px;
            margin: 24px 0 12px;
        }

        .brand-panel p {
            color: #c8d9f0;
            font-size: 14px;
            line-height: 1.8;
        }

        .gold-line {
            width: 55px;
            height: 4px;
            background: var(--gold);
            border-radius: 5px;
            margin: 18px auto;
        }

        .security-note {
            margin-top: 30px;
            padding: 16px;
            border: 1px solid rgba(255,255,255,.2);
            border-radius: 12px;
            font-size: 12px;
            line-height: 1.8;
        }

        .security-note i { color: var(--gold); }

        .form-panel {
            position: relative;
            padding: 55px 45px 35px;
            min-width: 0;
        }

        .theme-button {
            position: absolute;
            top: 16px;
            right: 16px;
            border: 1px solid var(--border);
            background: var(--input);
            color: var(--text);
            width: 38px;
            height: 38px;
            border-radius: 11px;
            cursor: pointer;
        }

        .page-icon {
            width: 65px;
            height: 65px;
            display: grid;
            place-items: center;
            border-radius: 20px;
            margin: 0 auto 20px;
            background: var(--input);
            border: 1px solid var(--border);
            color: var(--link);
            font-size: 28px;
        }

        h1 {
            font-size: 28px;
            text-align: center;
            margin: 0 0 12px;
            color: var(--text);
        }

        .subtitle {
            text-align: center;
            color: var(--muted);
            font-size: 14px;
            line-height: 1.7;
            margin-bottom: 30px;
        }

        .field { margin-bottom: 20px; }

        label {
            display: block;
            font-size: 13px;
            font-weight: 700;
            margin-bottom: 9px;
            color: var(--text);
        }

        .input-wrap { position: relative; }

        .input-icon {
            position: absolute;
            top: 50%;
            left: 15px;
            transform: translateY(-50%);
            color: var(--muted);
        }

        input {
            width: 100%;
            height: 54px;
            padding: 12px 45px;
            border: 1px solid var(--border);
            border-radius: 11px;
            background: var(--input);
            color: var(--text);
            font-size: 14px;
        }

        input:focus {
            outline: 2px solid var(--link);
            outline-offset: 2px;
        }

        .toggle-password {
            position: absolute;
            top: 50%;
            right: 12px;
            transform: translateY(-50%);
            background: transparent;
            border: 0;
            color: var(--muted);
            cursor: pointer;
            padding: 7px;
        }

        .primary-btn {
            width: 100%;
            min-height: 54px;
            padding: 15px;
            display: flex;
            justify-content: center;
            align-items: center;
            gap: 10px;
            border: 0;
            border-radius: 11px;
            background: linear-gradient(110deg,#174b91,#092751);
            color: white;
            font-size: 14px;
            font-weight: 700;
            text-decoration: none;
            cursor: pointer;
        }

        .primary-btn i { color: var(--gold); }
        .primary-btn:hover { filter: brightness(1.15); }
        .primary-btn:disabled { opacity: .7; cursor: wait; }

        .back-link {
            display: block;
            margin-top: 23px;
            text-align: center;
            color: var(--link);
            text-decoration: none;
            font-size: 13px;
            font-weight: 700;
        }

        .back-link:hover { text-decoration: underline; }

        .alert {
            padding: 15px;
            margin-bottom: 22px;
            border-radius: 12px;
            font-size: 13px;
            line-height: 1.7;
            overflow-wrap: anywhere;
        }

        .alert-success {
            background: var(--success-bg);
            color: var(--success);
        }

        .alert-error {
            background: var(--error-bg);
            color: var(--error);
        }

        .alert ul {
            margin: 0;
            padding-left: 20px;
        }

        .hint {
            color: var(--muted);
            font-size: 12px;
            line-height: 1.7;
            margin-top: 8px;
        }

        .strength-track {
            height: 5px;
            margin-top: 12px;
            background: var(--border);
            border-radius: 10px;
            overflow: hidden;
        }

        #strengthBar {
            height: 100%;
            width: 0;
            transition: width .2s;
        }

        footer {
            text-align: center;
            color: var(--muted);
            font-size: 11px;
            margin-top: 35px;
        }

        @media (max-width: 760px) {
            body { padding: 14px; }

            .auth-shell {
                max-width: 520px;
                grid-template-columns: 1fr;
            }

            .brand-panel { padding: 25px; }
            .brand-logo { height: 100px; width: 150px; }
            .brand-panel h2 { font-size: 23px; margin: 12px 0 0; }
            .brand-panel p, .security-note { display: none; }
            .form-panel { padding: 48px 24px 28px; }
            h1 { font-size: 24px; }
        }
    </style>

    <script>
        try {
            const saved = localStorage.getItem('edumanage_auth_theme');
            document.documentElement.dataset.theme = saved ||
                (matchMedia('(prefers-color-scheme: dark)').matches ? 'dark' : 'light');
        } catch (_) {}
    </script>
</head>
<body>

<main class="auth-shell">
    <section class="brand-panel">
        <img class="brand-logo"
             src="{{ asset('images/Logo Edumanage_apprentissage.jpeg') }}"
             alt="Logo EduManage">

        <h2>EduManage</h2>
        <div class="gold-line"></div>

        <p>
            Votre plateforme professionnelle<br>
            de gestion scolaire.
        </p>

        <div class="security-note">
            <i class="bi bi-shield-lock-fill"></i>
            Votre compte et vos données scolaires
            sont protégés.
        </div>
    </section>

    <section class="form-panel">

        <button type="button" class="theme-button"
                id="themeButton" aria-label="Changer le thème">
            <i class="bi bi-moon-stars"></i>
        </button>

        @yield('content')

        <footer>
            &copy; {{ date('Y') }} EduManage —
            ERP scolaire professionnel
        </footer>

    </section>
</main>

<script>
    document.getElementById('themeButton').addEventListener('click', () => {
        const root = document.documentElement;
        const theme = root.dataset.theme === 'dark' ? 'light' : 'dark';

        root.dataset.theme = theme;

        try {
            localStorage.setItem('edumanage_auth_theme', theme);
        } catch (_) {}
    });

    document.querySelectorAll('[data-toggle-password]').forEach(button => {
        button.addEventListener('click', () => {
            const input = document.getElementById(button.dataset.togglePassword);
            const visible = input.type === 'password';

            input.type = visible ? 'text' : 'password';
            button.setAttribute('aria-pressed', String(visible));
            button.setAttribute('aria-label',
                visible ? 'Masquer le mot de passe' : 'Afficher le mot de passe');

            button.innerHTML = visible
                ? '<i class="bi bi-eye-slash"></i>'
                : '<i class="bi bi-eye"></i>';
        });
    });

    document.querySelectorAll('form').forEach(form => {
        form.addEventListener('submit', () => {
            const button = form.querySelector('[type="submit"]');

            if (button) {
                button.disabled = true;
                button.textContent = 'Veuillez patienter...';
            }
        });
    });

    window.addEventListener('pageshow', event => {
        if (event.persisted) location.reload();
    });
</script>

@yield('scripts')

</body>
</html>