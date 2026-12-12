<!DOCTYPE html>
<html lang="fr" data-theme="light">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>@yield('title', 'Control Center') - EduManage SaaS</title>

    <link rel="icon" type="image/png" href="{{ asset('favicon.png') }}">

    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">

    @vite(['resources/css/app.css', 'resources/js/app.js'])

    {{-- RESTAURATION DU THÈME AVANT AFFICHAGE --}}
    <script>
        (function() {
            try {
                const theme = localStorage.getItem('edumanage_superadmin_theme');

                if (theme === 'dark' || theme === 'light') {
                    document.documentElement.setAttribute('data-theme', theme);
                }
            } catch (e) {
                document.documentElement.setAttribute('data-theme', 'light');
            }
        })();
    </script>

    <style>
        :root {
            color-scheme: light;

            --red: #e63946;
            --red-dark: #b91c2c;
            --red-light: #fff0f1;

            --sidebar: #171719;
            --sidebar-soft: #222225;

            --background: #f5f5f7;
            --surface: #ffffff;
            --surface-soft: #f8f9fb;

            --text: #25252b;
            --text-strong: #24242a;
            --muted: #92929d;

            --border: #ececf0;
            --input-bg: #ffffff;

            --table-head: #f8f9fb;
            --table-hover: #fffafb;

            --shadow: 0 4px 18px rgba(0, 0, 0, .035);
        }

        /* VARIABLES MODE SOMBRE */

        html[data-theme="dark"] {
            color-scheme: dark;

            --red: #f05260;
            --red-dark: #d93645;
            --red-light: #3b2026;

            --background: #111318;
            --surface: #1b1e26;
            --surface-soft: #222630;

            --text: #e5e7eb;
            --text-strong: #f5f5f7;
            --muted: #a0a6b2;

            --border: #303541;
            --input-bg: #222630;

            --table-head: #252a35;
            --table-hover: #29232b;

            --shadow: 0 5px 20px rgba(0, 0, 0, .18);
        }

        * {
            box-sizing: border-box;
        }

        body {
            margin: 0;
            font-family: "Segoe UI", Arial, sans-serif;
            background: var(--background);
            color: var(--text);
            transition: background .25s ease, color .25s ease;
        }

        /* SIDEBAR */

        .sa-sidebar {
            position: fixed;
            top: 0;
            left: 0;
            bottom: 0;
            width: 270px;
            background: linear-gradient(180deg, #202023 0%, #121214 100%);
            color: white;
            display: flex;
            flex-direction: column;
            z-index: 1100;
            transition: transform .3s ease;
            box-shadow: 5px 0 25px rgba(0, 0, 0, .08);
        }

        .sa-brand {
            padding: 25px 22px;
            border-bottom: 1px solid rgba(255, 255, 255, .07);
        }

        .sa-brand-content {
            display: flex;
            align-items: center;
            gap: 13px;
        }

        .sa-logo {
            width: 48px;
            height: 48px;
            display: flex;
            justify-content: center;
            align-items: center;
            border-radius: 15px;
            background: linear-gradient(135deg, #ff5361, #c11228);
            color: white;
            font-size: 25px;
            box-shadow: 0 5px 18px rgba(230, 57, 70, .35);
        }

        .sa-brand h2 {
            font-size: 19px;
            font-weight: 850;
            margin: 0;
            letter-spacing: .3px;
            color: white;
        }

        .sa-brand small {
            display: block;
            font-size: 10px;
            color: #ff6874;
            font-weight: 800;
            letter-spacing: 2px;
            margin-top: 4px;
        }

        .sa-menu {
            flex: 1;
            padding: 22px 13px;
            overflow-y: auto;
        }

        .sa-menu::-webkit-scrollbar {
            width: 4px;
        }

        .sa-menu::-webkit-scrollbar-thumb {
            background: #49494f;
            border-radius: 10px;
        }

        .sa-menu-label {
            padding: 13px 13px 8px;
            color: #77777f;
            font-size: 10px;
            font-weight: 800;
            letter-spacing: 1.5px;
            text-transform: uppercase;
        }

        .sa-link {
            display: flex;
            align-items: center;
            gap: 13px;
            padding: 12px 14px;
            margin: 4px 0;
            color: #b9b9c2;
            text-decoration: none;
            border-radius: 11px;
            font-size: 13px;
            font-weight: 600;
            transition: all .2s ease;
        }

        .sa-link i {
            width: 23px;
            font-size: 18px;
            text-align: center;
        }

        .sa-link:hover {
            color: white;
            background: rgba(230, 57, 70, .12);
        }

        .sa-link.active {
            color: white;
            background: linear-gradient(105deg, #e63946, #bd1e32);
            box-shadow: 0 5px 16px rgba(230, 57, 70, .25);
        }

        .sa-link.disabled {
            opacity: .42;
            cursor: not-allowed;
        }

        .sa-coming {
            margin-left: auto;
            font-size: 9px;
            color: #ff858e;
            font-weight: 800;
        }

        /* SIDEBAR FOOTER */

        .sa-sidebar-footer {
            padding: 16px;
            border-top: 1px solid rgba(255, 255, 255, .08);
        }

        .sa-user {
            display: flex;
            align-items: center;
            gap: 11px;
            margin-bottom: 14px;
        }

        .sa-avatar {
            width: 41px;
            height: 41px;
            display: grid;
            place-items: center;
            border-radius: 13px;
            background: rgba(230, 57, 70, .17);
            color: #ff6571;
            font-size: 19px;
        }

        .sa-user strong {
            display: block;
            color: white;
            font-size: 12px;
        }

        .sa-user small {
            display: block;
            color: #92929d;
            font-size: 10px;
            margin-top: 3px;
        }

        .sa-logout {
            width: 100%;
            padding: 11px 13px;
            border: 1px solid rgba(255, 255, 255, .09);
            border-radius: 10px;
            background: rgba(255, 255, 255, .04);
            color: #ff8991;
            text-align: left;
            font-size: 12px;
            font-weight: 700;
            transition: .2s;
        }

        .sa-logout:hover {
            background: rgba(230, 57, 70, .17);
            border-color: rgba(230, 57, 70, .3);
            color: white;
        }

        /* MAIN */

        .sa-main {
            margin-left: 270px;
            min-height: 100vh;
        }

        /* TOPBAR */

        .sa-topbar {
            height: 78px;
            padding: 0 30px;
            background: var(--surface);
            border-bottom: 1px solid var(--border);
            display: flex;
            align-items: center;
            justify-content: space-between;
            position: sticky;
            top: 0;
            z-index: 900;
            transition: background .25s ease, border-color .25s ease;
        }

        .sa-topbar-left {
            display: flex;
            align-items: center;
            gap: 13px;
        }

        .sa-topbar-title strong {
            display: block;
            font-size: 15px;
            font-weight: 800;
            color: var(--text-strong);
        }

        .sa-topbar-title small {
            display: block;
            color: var(--muted);
            font-size: 11px;
            margin-top: 4px;
        }

        .sa-topbar-right {
            display: flex;
            align-items: center;
            gap: 14px;
        }

        .sa-status {
            display: flex;
            align-items: center;
            gap: 8px;
            padding: 9px 14px;
            background: #fff0f1;
            color: #c92537;
            border: 1px solid #ffdade;
            border-radius: 30px;
            font-size: 11px;
            font-weight: 800;
        }

        .sa-status-dot {
            width: 7px;
            height: 7px;
            background: #e63946;
            border-radius: 50%;
            box-shadow: 0 0 0 4px rgba(230, 57, 70, .12);
        }

        /* BOUTON MODE CLAIR / SOMBRE */

        .sa-theme-toggle {
            width: 42px;
            height: 42px;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            border: 1px solid var(--border);
            border-radius: 12px;
            background: var(--surface-soft);
            color: var(--text-strong);
            font-size: 19px;
            cursor: pointer;
            transition: all .2s ease;
        }

        .sa-theme-toggle:hover {
            color: var(--red);
            border-color: var(--red);
            transform: translateY(-1px);
        }

        .sa-theme-toggle:focus-visible {
            outline: 3px solid rgba(230, 57, 70, .25);
            outline-offset: 2px;
        }

        .sa-mobile-toggle {
            display: none;
            border: 0;
            background: transparent;
            font-size: 25px;
            color: var(--red);
        }

        /* CONTENT */

        .sa-content {
            padding: 30px;
            min-height: calc(100vh - 78px);
            background: var(--background);
            transition: background .25s ease;
        }

        /* ELEMENTS COMMUNS DES PAGES */

        .sa-content .card {
            background-color: var(--surface);
            color: var(--text);
            border: 1px solid var(--border);
            border-radius: 15px;
            box-shadow: var(--shadow);
        }

        .sa-content .card-header,
        .sa-content .card-footer {
            background-color: var(--surface);
            color: var(--text);
            border-color: var(--border);
        }

        .sa-content .btn-primary {
            background: var(--red);
            border-color: var(--red);
            color: #fff;
        }

        .sa-content .btn-primary:hover {
            background: var(--red-dark);
            border-color: var(--red-dark);
            color: #fff;
        }

        .sa-content .text-primary {
            color: var(--red) !important;
        }

        .sa-content .bg-primary {
            background-color: var(--red) !important;
        }

        .sa-content .form-control,
        .sa-content .form-select {
            background-color: var(--input-bg);
            color: var(--text);
            border-color: var(--border);
        }

        .sa-content .form-control:focus,
        .sa-content .form-select:focus {
            background-color: var(--input-bg);
            color: var(--text);
            border-color: #f08a92;
            box-shadow: 0 0 0 .2rem rgba(230, 57, 70, .12);
        }

        .sa-content .form-control::placeholder {
            color: var(--muted);
        }

        .sa-content .form-select option {
            background: var(--surface);
            color: var(--text);
        }

        .sa-content .table {
            --bs-table-bg: var(--surface);
            --bs-table-color: var(--text);
            --bs-table-border-color: var(--border);
            color: var(--text);
        }

        .sa-content .table-light,
        .sa-content .table-light th {
            --bs-table-bg: var(--table-head);
            --bs-table-color: var(--text);
            background-color: var(--table-head) !important;
            color: var(--text) !important;
        }

        .sa-content .table tbody tr:hover {
            --bs-table-bg: var(--table-hover);
        }

        .sa-content .text-muted {
            color: var(--muted) !important;
        }

        .sa-content .bg-white {
            background-color: var(--surface) !important;
        }

        .sa-content .border,
        .sa-content .border-top,
        .sa-content .border-bottom {
            border-color: var(--border) !important;
        }

        .sa-content hr {
            border-color: var(--border);
            opacity: 1;
        }

        .sa-content .input-group-text {
            background-color: var(--surface-soft);
            color: var(--text);
            border-color: var(--border);
        }

        .sa-content .page-link {
            background-color: var(--surface);
            color: var(--text);
            border-color: var(--border);
        }

        .sa-content .page-item.active .page-link {
            background-color: var(--red);
            border-color: var(--red);
            color: #fff;
        }

        .sa-content .page-item.disabled .page-link {
            background-color: var(--surface-soft);
            color: var(--muted);
        }

        .sa-content .alert-success {
            background-color: #e8f8ef;
            color: #16834a;
            border-color: #c5ebd3;
        }

        .sa-content .alert-danger {
            background-color: #fff0f1;
            color: #bd1e32;
            border-color: #ffd5d9;
        }

        /* CORRECTIONS SPÉCIFIQUES MODE SOMBRE */

        html[data-theme="dark"] body {
            background: var(--background);
            color: var(--text);
        }

        html[data-theme="dark"] .sa-content {
            color: var(--text);
        }

        html[data-theme="dark"] .sa-content h1,
        html[data-theme="dark"] .sa-content h2,
        html[data-theme="dark"] .sa-content h3,
        html[data-theme="dark"] .sa-content h4,
        html[data-theme="dark"] .sa-content h5,
        html[data-theme="dark"] .sa-content h6,
        html[data-theme="dark"] .sa-content .fw-bold,
        html[data-theme="dark"] .sa-content .fw-semibold {
            color: var(--text-strong);
        }

        html[data-theme="dark"] .sa-content .text-dark {
            color: var(--text) !important;
        }

        html[data-theme="dark"] .sa-content .bg-light {
            background-color: var(--surface-soft) !important;
            color: var(--text) !important;
        }

        html[data-theme="dark"] .sa-content .btn-light {
            background-color: var(--surface-soft);
            border-color: var(--border);
            color: var(--text);
        }

        html[data-theme="dark"] .sa-content .btn-outline-secondary {
            color: #c1c6d0;
            border-color: #555d6b;
        }

        html[data-theme="dark"] .sa-content .btn-outline-secondary:hover {
            background-color: #343a46;
            color: #fff;
        }

        html[data-theme="dark"] .sa-content .badge.bg-light {
            background-color: #343a46 !important;
            color: #e5e7eb !important;
        }

        html[data-theme="dark"] .sa-content .table-hover tbody tr:hover {
            background-color: var(--table-hover);
        }

        html[data-theme="dark"] .sa-content .alert-success {
            background-color: #183527;
            color: #8ee0ad;
            border-color: #285a3e;
        }

        html[data-theme="dark"] .sa-content .alert-danger {
            background-color: #3b2026;
            color: #ff9ba3;
            border-color: #68323a;
        }

        html[data-theme="dark"] .sa-content .invalid-feedback {
            color: #ff929b;
        }

        html[data-theme="dark"] .sa-content .is-invalid {
            border-color: #e66a75;
        }

        html[data-theme="dark"] .sa-content .sa-card,
        html[data-theme="dark"] .sa-content .sa-edit-card,
        html[data-theme="dark"] .sa-content .sa-create-card {
            background: var(--surface);
            border-color: var(--border);
        }

        html[data-theme="dark"] .sa-content .sa-card-header,
        html[data-theme="dark"] .sa-content .sa-edit-card-header,
        html[data-theme="dark"] .sa-content .sa-create-card-header {
            background: var(--surface);
            border-color: var(--border);
        }

        html[data-theme="dark"] .sa-content .sa-table thead th {
            background: var(--table-head);
            color: #c8cdd7;
            border-color: var(--border);
        }

        html[data-theme="dark"] .sa-content .sa-table tbody td {
            border-color: var(--border);
        }

        html[data-theme="dark"] .sa-content .sa-table tbody tr:hover {
            background: var(--table-hover);
        }

        html[data-theme="dark"] .sa-content .sa-count {
            background: #343a46;
            color: #e5e7eb;
        }

        html[data-theme="dark"] .sa-content .sa-btn-edit {
            background: var(--surface);
            color: #ff8991;
            border-color: #75404a;
        }

        html[data-theme="dark"] .sa-content .sa-btn-edit:hover {
            background: var(--red);
            color: #fff;
        }

        html[data-theme="dark"] .sa-content .sa-badge-active {
            background: #183c2a;
            color: #8ee0ad;
        }

        html[data-theme="dark"] .sa-content .sa-badge-suspended {
            background: #43242a;
            color: #ff9ba3;
        }

        html[data-theme="dark"] .sa-content .sa-empty {
            color: var(--muted);
        }

        html[data-theme="dark"] .sa-content .sa-empty h5 {
            color: var(--text-strong);
        }

        html[data-theme="dark"] .sa-content .sa-edit-info,
        html[data-theme="dark"] .sa-content .sa-create-info {
            background: #38242a;
            border-color: #60333c;
            color: #ffb0b7;
        }

        html[data-theme="dark"] .sa-content .sa-btn-light,
        html[data-theme="dark"] .sa-content .sa-back {
            background: var(--surface-soft);
            color: var(--text);
            border-color: var(--border);
        }

        html[data-theme="dark"] .sa-content .sa-btn-light:hover,
        html[data-theme="dark"] .sa-content .sa-back:hover {
            background: #343a46;
            color: #fff;
        }

        html[data-theme="dark"] .sa-content .sa-pagination {
            border-color: var(--border);
        }

        /* MOBILE */

        @media(max-width: 900px) {
            .sa-sidebar {
                transform: translateX(-100%);
            }

            .sa-sidebar.open {
                transform: translateX(0);
            }

            .sa-main {
                margin-left: 0;
            }

            .sa-mobile-toggle {
                display: block;
            }

            .sa-topbar {
                padding: 0 16px;
            }

            .sa-content {
                padding: 18px;
            }
        }

        @media(max-width: 520px) {
            .sa-status {
                font-size: 0;
                padding: 10px;
            }

            .sa-status-dot {
                width: 9px;
                height: 9px;
            }

            .sa-topbar-title strong {
                font-size: 13px;
            }

            .sa-topbar-right {
                gap: 8px;
            }

            .sa-theme-toggle {
                width: 38px;
                height: 38px;
            }
        }
    </style>
</head>

<body>

    @php
        $superAdmin = auth()->user();
    @endphp

    <!-- SIDEBAR -->
    <aside class="sa-sidebar" id="saSidebar">

        <div class="sa-brand">
            <div class="sa-brand-content">
                <div class="sa-logo">
                    <i class="bi bi-command"></i>
                </div>

                <div>
                    <h2>EduManage</h2>
                    <small>CONTROL CENTER</small>
                </div>
            </div>
        </div>

        <nav class="sa-menu">

            <div class="sa-menu-label">Vue générale</div>

            <a href="{{ route('super-admin.dashboard') }}"
                class="sa-link {{ request()->routeIs('super-admin.dashboard') ? 'active' : '' }}">
                <i class="bi bi-grid-fill"></i>
                Tableau de bord SaaS
            </a>

            <div class="sa-menu-label">Administration SaaS</div>

            <a href="{{ route('super-admin.ecoles.index') }}"
                class="sa-link {{ request()->routeIs('super-admin.ecoles.*') ? 'active' : '' }}">
                <i class="bi bi-buildings-fill"></i>
                Établissements
            </a>
            <a href="{{ route('super-admin.corbeille.index') }}"
                class="sa-link {{ request()->routeIs('super-admin.corbeille.*') ? 'active' : '' }}">
                <i class="bi bi-trash3-fill"></i>
                Corbeille et récupération
            </a>


            <a href="#" class="sa-link disabled" title="Module à développer">
                <i class="bi bi-person-badge-fill"></i>
                Administrateurs
                <span class="sa-coming">À venir</span>
            </a>

            <a href="#" class="sa-link disabled" title="Module à développer">
                <i class="bi bi-gem"></i>
                Abonnements
                <span class="sa-coming">À venir</span>
            </a>

            <a href="#" class="sa-link disabled" title="Module à développer">
                <i class="bi bi-credit-card-fill"></i>
                Paiements SaaS
                <span class="sa-coming">À venir</span>
            </a>

            <div class="sa-menu-label">Pilotage</div>

            <a href="#" class="sa-link disabled" title="Module à développer">
                <i class="bi bi-graph-up-arrow"></i>
                Statistiques
                <span class="sa-coming">À venir</span>
            </a>

            <a href="#" class="sa-link disabled" title="Module à développer">
                <i class="bi bi-sliders"></i>
                Paramètres SaaS
                <span class="sa-coming">À venir</span>
            </a>

        </nav>

        <div class="sa-sidebar-footer">

            <div class="sa-user">
                <div class="sa-avatar">
                    <i class="bi bi-shield-lock-fill"></i>
                </div>

                <div>
                    <strong>{{ $superAdmin->name ?? 'Super Administrateur' }}</strong>
                    <small>Super Administrateur SaaS</small>
                </div>
            </div>

            <form method="POST" action="{{ route('logout') }}">
                @csrf

                <button type="submit" class="sa-logout">
                    <i class="bi bi-box-arrow-left me-2"></i>
                    Déconnexion
                </button>
            </form>

        </div>

    </aside>

    <!-- MAIN -->
    <div class="sa-main">

        <!-- TOPBAR -->
        <header class="sa-topbar">

            <div class="sa-topbar-left">

                <button class="sa-mobile-toggle" type="button" onclick="toggleSaSidebar()"
                    aria-label="Ouvrir le menu">
                    <i class="bi bi-list"></i>
                </button>

                <div class="sa-topbar-title">
                    <strong>@yield('page-heading', 'Control Center')</strong>
                    <small>Centre de contrôle de la plateforme EduManage</small>
                </div>

            </div>

            <div class="sa-topbar-right">

                {{-- BOUTON DE CHANGEMENT DE THÈME --}}
                <button type="button" class="sa-theme-toggle" id="saThemeToggle" onclick="toggleSaTheme()"
                    aria-label="Activer le mode sombre" title="Activer le mode sombre">
                    <i class="bi bi-moon-stars-fill" id="saThemeIcon"></i>
                </button>

                <div class="sa-status">
                    <span class="sa-status-dot"></span>
                    PLATEFORME SAAS
                </div>

            </div>

        </header>

        <!-- PAGE CONTENT -->
        <main class="sa-content">
            @yield('content')
        </main>

    </div>

    <script>
        /* MENU MOBILE */
        function toggleSaSidebar() {
            document.getElementById('saSidebar').classList.toggle('open');
        }

        /* THÈME CLAIR / SOMBRE */

        const saThemeKey = 'edumanage_superadmin_theme';

        function applySaTheme(theme) {
            const selectedTheme = theme === 'dark' ? 'dark' : 'light';

            document.documentElement.setAttribute('data-theme', selectedTheme);

            const icon = document.getElementById('saThemeIcon');
            const button = document.getElementById('saThemeToggle');

            if (icon && button) {
                if (selectedTheme === 'dark') {
                    icon.className = 'bi bi-sun-fill';

                    button.setAttribute('aria-label', 'Activer le mode clair');
                    button.setAttribute('title', 'Activer le mode clair');
                } else {
                    icon.className = 'bi bi-moon-stars-fill';

                    button.setAttribute('aria-label', 'Activer le mode sombre');
                    button.setAttribute('title', 'Activer le mode sombre');
                }
            }
        }

        function toggleSaTheme() {
            const currentTheme =
                document.documentElement.getAttribute('data-theme') || 'light';

            const newTheme = currentTheme === 'dark' ? 'light' : 'dark';

            applySaTheme(newTheme);

            try {
                localStorage.setItem(saThemeKey, newTheme);
            } catch (e) {
                console.warn('Impossible de mémoriser le thème.');
            }
        }

        /* INITIALISATION */
        document.addEventListener('DOMContentLoaded', function() {
            let savedTheme = 'light';

            try {
                savedTheme = localStorage.getItem(saThemeKey) || 'light';
            } catch (e) {
                savedTheme = 'light';
            }

            applySaTheme(savedTheme);
        });
    </script>

</body>

</html>
