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

<style id="sa-professional-sidebar">

    :root {
        --sa-pro-width: 280px;
        --sa-pro-compact: 80px;
        --sa-pro-bg: #101725;
        --sa-pro-surface: #1c2637;
        --sa-pro-border: #293447;
        --sa-pro-text: #e2e8f0;
        --sa-pro-muted: #94a3b8;
        --sa-pro-accent: #a91e3c;
    }

    /* SIDEBAR PRINCIPAL */

    #saSidebar {
        width: var(--sa-pro-width);
        background: linear-gradient(170deg, #172131, #101725 60%);
        color: var(--sa-pro-text);
        border-right: 1px solid var(--sa-pro-border);
        box-shadow: 8px 0 30px rgba(0, 0, 0, .08);
        transition: width .25s ease, transform .25s ease;
        overflow: hidden;
    }

    .sa-main {
        margin-left: var(--sa-pro-width);
        transition: margin-left .25s ease;
        min-width: 0;
    }

    /* LOGO */

    #saSidebar .sa-brand {
        padding: 22px 17px;
        border-bottom: 0;
        display: flex;
        align-items: center;
        justify-content: space-between;
    }

    #saSidebar .sa-brand-content {
        gap: 12px;
        min-width: 0;
    }

    .sa-pro-logo {
        width: 46px;
        height: 46px;
        flex: 0 0 46px;
        background: #ffffff;
        border-radius: 13px;
        padding: 4px;
        display: grid;
        place-items: center;
        overflow: hidden;
        box-shadow: 0 4px 15px rgba(0, 0, 0, .2);
    }

    .sa-pro-logo img {
        width: 100%;
        height: 100%;
        object-fit: contain;
        border-radius: 9px;
    }

    .sa-pro-brand-text {
        min-width: 0;
    }

    #saSidebar .sa-brand h2 {
        font-size: 21px;
        font-weight: 800;
        letter-spacing: -.7px;
        color: #ffffff !important;
        white-space: nowrap;
    }

    #saSidebar .sa-brand h2 span {
        color: #fb7185;
    }

    #saSidebar .sa-brand small {
        color: #94a3b8 !important;
        font-size: 8px;
        letter-spacing: 1.5px;
        font-weight: 700;
        white-space: nowrap;
    }

    /* ESPACE DE TRAVAIL */

    .sa-pro-workspace {
        margin: 0 14px 12px;
        padding: 13px 10px;
        display: flex;
        align-items: center;
        gap: 10px;
        background: var(--sa-pro-surface);
        border: 1px solid var(--sa-pro-border);
        border-radius: 13px;
    }

    .sa-pro-workspace-icon {
        width: 36px;
        height: 36px;
        flex: 0 0 36px;
        display: grid;
        place-items: center;
        color: #fb7185;
        background: rgba(251, 113, 133, .10);
        border-radius: 10px;
        font-size: 20px;
    }

    .sa-pro-workspace-text {
        flex: 1;
        min-width: 0;
    }

    .sa-pro-workspace-text strong {
        display: block;
        color: #f8fafc !important;
        font-size: 11px;
        font-weight: 700;
        white-space: nowrap;
    }

    .sa-pro-workspace-text small {
        display: block;
        color: #94a3b8 !important;
        font-size: 10px;
        margin-top: 4px;
    }

    .sa-pro-dot {
        width: 7px;
        height: 7px;
        flex: 0 0 7px;
        border-radius: 50%;
        background: #4ade80;
        box-shadow: 0 0 0 4px rgba(74, 222, 128, .10);
    }

    /* NAVIGATION */

    #saSidebar .sa-menu {
        flex: 1;
        min-height: 0;
        padding: 4px 12px 16px;
        overflow-y: auto;
        overflow-x: hidden;
        scrollbar-width: thin;
        scrollbar-color: #354155 transparent;
    }

    #saSidebar .sa-menu-label {
        padding: 20px 11px 7px;
        font-size: 9px;
        letter-spacing: 1.15px;
        color: #94a3b8 !important;
        font-weight: 700;
        white-space: nowrap;
    }

    #saSidebar .sa-link {
        position: relative;
        display: flex;
        align-items: center;
        gap: 11px;
        min-height: 45px;
        padding: 11px 12px;
        margin: 3px 0;
        border: 1px solid transparent;
        border-radius: 10px;
        color: #c4cfdf !important;
        font-size: 12px;
        font-weight: 600;
        text-decoration: none;
        transition: background .2s, color .2s, border-color .2s;
    }

    #saSidebar .sa-link > i:first-child {
        width: 22px;
        flex: 0 0 22px;
        font-size: 18px;
        color: #aab9cf;
        text-align: center;
    }

    .sa-pro-link-text {
        flex: 1;
        min-width: 0;
        white-space: nowrap;
    }

    #saSidebar a.sa-link:hover {
        background: #253044;
        color: #ffffff !important;
        border-color: #354155;
    }

    #saSidebar a.sa-link:hover > i:first-child {
        color: #ffffff;
    }

    #saSidebar .sa-link.active {
        background: linear-gradient(110deg, #a91e3c, #881b34);
        color: #ffffff !important;
        border-color: rgba(255, 255, 255, .10);
        box-shadow: 0 5px 15px rgba(169, 30, 60, .22);
    }

    #saSidebar .sa-link.active::before {
        content: "";
        position: absolute;
        left: 0;
        top: 11px;
        bottom: 11px;
        width: 3px;
        background: #fda4af;
        border-radius: 0 5px 5px 0;
    }

    #saSidebar .sa-link.active > i:first-child {
        color: #ffffff;
    }

    #saSidebar .sa-pro-arrow {
        width: auto;
        font-size: 10px;
        color: #94a3b8;
        margin-left: auto;
    }

    #saSidebar .sa-link.active .sa-pro-arrow {
        color: #fecdd3;
    }

    #saSidebar .sa-link.disabled {
        opacity: .65;
        cursor: not-allowed;
        background: transparent;
    }

    #saSidebar .sa-coming {
        font-size: 8px;
        color: #cbd5e1;
        background: #293447;
        padding: 4px 6px;
        border-radius: 5px;
        white-space: nowrap;
        font-weight: 600;
    }

    /* PROFIL ET PIED DU MENU */

    #saSidebar .sa-sidebar-footer {
        padding: 12px 14px;
        border-top: 1px solid var(--sa-pro-border);
    }

    .sa-pro-theme {
        display: flex;
        align-items: center;
        gap: 12px;
        width: 100%;
        padding: 10px 11px;
        margin-bottom: 10px;
        border: 0;
        background: transparent;
        border-radius: 9px;
        color: #c4cfdf;
        text-align: left;
        font-size: 12px;
        cursor: pointer;
    }

    .sa-pro-theme i {
        font-size: 17px;
    }

    .sa-pro-theme:hover {
        background: #253044;
        color: #ffffff;
    }

    .sa-pro-profile {
        padding: 12px;
        border: 1px solid var(--sa-pro-border);
        background: var(--sa-pro-surface);
        border-radius: 13px;
    }

    #saSidebar .sa-user {
        gap: 10px;
        margin-bottom: 12px;
        min-width: 0;
    }

    #saSidebar .sa-avatar {
        width: 38px;
        height: 38px;
        flex: 0 0 38px;
        border-radius: 11px;
        background: linear-gradient(135deg, #a91e3c, #713047);
        color: #ffffff !important;
        font-size: 13px;
        font-weight: 800;
    }

    .sa-pro-user-text {
        flex: 1;
        min-width: 0;
    }

    #saSidebar .sa-user strong {
        color: #ffffff !important;
        font-size: 11px;
        white-space: nowrap;
        overflow: hidden;
        text-overflow: ellipsis;
    }

    #saSidebar .sa-user small {
        color: #94a3b8 !important;
        font-size: 9px;
        white-space: nowrap;
    }

    #saSidebar .sa-logout {
        display: flex;
        align-items: center;
        gap: 10px;
        color: #fda4af !important;
        background: rgba(169, 30, 60, .10);
        border: 1px solid rgba(251, 113, 133, .12);
        padding: 9px 10px;
        border-radius: 9px;
        font-size: 11px;
        cursor: pointer;
    }

    #saSidebar .sa-logout:hover {
        background: #a91e3c;
        color: #ffffff !important;
    }

    #saSidebar .sa-logout i {
        font-size: 16px;
    }

    .sa-pro-copyright {
        text-align: center;
        color: #94a3b8;
        font-size: 9px;
        margin-top: 12px;
    }

    /* BOUTON DE REDUCTION */

    .sa-pro-desktop-toggle {
        width: 39px;
        height: 39px;
        display: grid;
        place-items: center;
        flex: 0 0 39px;
        border: 1px solid var(--border);
        border-radius: 10px;
        background: var(--surface-soft);
        color: var(--text-strong);
        font-size: 18px;
        cursor: pointer;
    }

    .sa-pro-desktop-toggle:hover {
        color: var(--red);
        border-color: var(--red);
    }

    #saSidebar a:focus-visible,
    #saSidebar button:focus-visible,
    .sa-pro-desktop-toggle:focus-visible {
        outline: 2px solid #fb7185;
        outline-offset: 3px;
    }

    .sa-pro-close,
    .sa-pro-overlay {
        display: none;
    }

    /* MODE COMPACT SUR ORDINATEUR */

    @media (min-width: 901px) {

        html[data-sa-compact="true"] #saSidebar {
            width: var(--sa-pro-compact);
        }

        html[data-sa-compact="true"] .sa-main {
            margin-left: var(--sa-pro-compact);
        }

        html[data-sa-compact="true"] .sa-pro-brand-text,
        html[data-sa-compact="true"] .sa-pro-workspace-text,
        html[data-sa-compact="true"] .sa-pro-dot,
        html[data-sa-compact="true"] .sa-pro-link-text,
        html[data-sa-compact="true"] .sa-pro-arrow,
        html[data-sa-compact="true"] .sa-coming,
        html[data-sa-compact="true"] .sa-pro-user-text,
        html[data-sa-compact="true"] .sa-pro-copyright {
            display: none !important;
        }

        html[data-sa-compact="true"] #saSidebar .sa-brand {
            justify-content: center;
            padding: 22px 8px;
        }

        html[data-sa-compact="true"] .sa-pro-workspace {
            margin: 0 12px 10px;
            padding: 9px;
            justify-content: center;
        }

        html[data-sa-compact="true"] #saSidebar .sa-menu {
            padding: 4px 10px 12px;
        }

        html[data-sa-compact="true"] #saSidebar .sa-menu-label {
            font-size: 0;
            padding: 0;
            height: 1px;
            margin: 14px 8px;
            background: var(--sa-pro-border);
        }

        html[data-sa-compact="true"] #saSidebar .sa-link {
            justify-content: center;
            padding: 12px 0;
            min-height: 46px;
        }

        html[data-sa-compact="true"] #saSidebar .sa-sidebar-footer {
            padding: 12px 10px;
        }

        html[data-sa-compact="true"] .sa-pro-profile {
            padding: 9px;
        }

        html[data-sa-compact="true"] #saSidebar .sa-user,
        html[data-sa-compact="true"] #saSidebar .sa-logout,
        html[data-sa-compact="true"] .sa-pro-theme {
            justify-content: center;
            padding-left: 0;
            padding-right: 0;
        }

    }

    /* RESPONSIVE MOBILE */

    @media (max-width: 900px) {

        #saSidebar {
            width: min(280px, 88vw);
            transform: translateX(-100%);
            visibility: hidden;
        }

        #saSidebar.open {
            transform: translateX(0);
            visibility: visible;
        }

        .sa-main {
            margin-left: 0;
        }

        .sa-pro-desktop-toggle {
            display: none;
        }

        .sa-pro-close {
            display: grid;
            place-items: center;
            width: 28px;
            height: 28px;
            border: 0;
            border-radius: 7px;
            background: #293447;
            color: #cbd5e1;
            cursor: pointer;
        }

        .sa-pro-overlay.open {
            display: block;
            position: fixed;
            inset: 0;
            z-index: 1090;
            background: rgba(2, 6, 23, .65);
            backdrop-filter: blur(3px);
        }

        body.sa-pro-menu-open {
            overflow: hidden;
        }

    }

    @media (prefers-reduced-motion: reduce) {
        #saSidebar,
        .sa-main,
        #saSidebar .sa-link {
            transition: none;
        }
    }

</style>

<style id="sa-topbar-professional">

.sa-topbar-pro {
    --sat-bg: #ffffff;
    --sat-text: #172033;
    --sat-muted: #64748b;
    --sat-border: #e2e8f0;
    --sat-soft: #f8fafc;
    position: sticky;
    top: 0;
    z-index: 100;
    min-height: 78px;
    height: auto;
    padding: 12px 26px;
    background: var(--sat-bg) !important;
    color: var(--sat-text);
    border-bottom: 1px solid var(--sat-border);
    box-shadow: 0 3px 15px rgba(15,23,42,.035);
    overflow: visible;
}

html[data-theme="dark"] .sa-topbar-pro {
    --sat-bg: #151e2d;
    --sat-text: #f1f5f9;
    --sat-muted: #a5b4c8;
    --sat-border: #303d50;
    --sat-soft: #202c3d;
}

.sa-topbar-pro .sa-topbar-left,
.sa-topbar-pro .sa-topbar-right {
    display: flex;
    align-items: center;
    gap: 15px;
}

.sat-heading {
    min-width: 0;
}

.sat-heading > strong {
    display: block;
    color: var(--sat-text);
    font-size: 17px;
    font-weight: 800;
    margin-top: 4px;
}

.sat-breadcrumb {
    display: flex;
    align-items: center;
    gap: 7px;
    font-size: 10px;
    color: var(--sat-muted);
}

.sat-breadcrumb a {
    color: var(--sat-muted);
    text-decoration: none;
}

.sat-date {
    display: flex;
    align-items: center;
    gap: 10px;
    color: var(--sat-muted);
    padding-right: 5px;
}

.sat-date > i {
    font-size: 18px;
}

.sat-date small,
.sat-date strong {
    display: block;
    white-space: nowrap;
}

.sat-date small {
    font-size: 10px;
}

.sat-date strong {
    font-size: 12px;
    color: var(--sat-text);
}

.sa-topbar-pro .sat-action {
    position: relative;
    display: inline-flex;
    align-items: center;
    justify-content: center;
    width: 42px;
    height: 42px;
    flex-shrink: 0;
    border: 1px solid var(--sat-border);
    background: var(--sat-soft);
    color: var(--sat-text);
    border-radius: 12px;
    font-size: 17px;
    text-decoration: none;
    transition: .2s;
}

.sa-topbar-pro .sat-action:hover {
    color: #e34b61;
    border-color: #e34b61;
}

.sat-count {
    position: absolute;
    top: -6px;
    right: -5px;
    min-width: 19px;
    height: 19px;
    padding: 0 4px;
    display: flex;
    align-items: center;
    justify-content: center;
    border: 2px solid var(--sat-bg);
    border-radius: 20px;
    background: #dc3545;
    color: white;
    font-size: 9px;
    font-weight: 800;
}

.sat-separator {
    height: 34px;
    width: 1px;
    background: var(--sat-border);
}

.sat-profile {
    position: relative;
}

.sat-profile-trigger {
    display: flex;
    align-items: center;
    gap: 10px;
    cursor: pointer;
    list-style: none;
}

.sat-profile-trigger::-webkit-details-marker {
    display: none;
}

.sat-avatar {
    width: 43px;
    height: 43px;
    border-radius: 13px;
    background: linear-gradient(135deg,#d83c54,#8c1735);
    color: #fff;
    display: flex;
    align-items: center;
    justify-content: center;
    font-weight: 800;
    font-size: 13px;
    flex-shrink: 0;
}

.sat-profile-info {
    max-width: 155px;
}

.sat-profile-info strong,
.sat-profile-info small {
    display: block;
    overflow: hidden;
    text-overflow: ellipsis;
    white-space: nowrap;
}

.sat-profile-info strong {
    color: var(--sat-text);
    font-size: 12px;
}

.sat-profile-info small {
    color: var(--sat-muted);
    font-size: 10px;
    margin-top: 3px;
}

.sat-chevron {
    color: var(--sat-muted);
    font-size: 11px;
}

.sat-dropdown {
    position: absolute;
    right: 0;
    top: calc(100% + 17px);
    width: 260px;
    background: var(--sat-bg);
    border: 1px solid var(--sat-border);
    border-radius: 15px;
    box-shadow: 0 15px 40px rgba(0,0,0,.16);
    padding: 7px;
    z-index: 110;
}

.sat-dropdown-head {
    padding: 13px;
    border-bottom: 1px solid var(--sat-border);
    margin-bottom: 5px;
}

.sat-dropdown-head strong,
.sat-dropdown-head small {
    display: block;
    overflow-wrap: anywhere;
}

.sat-dropdown-head strong {
    font-size: 13px;
    color: var(--sat-text);
}

.sat-dropdown-head small {
    color: var(--sat-muted);
    font-size: 11px;
    margin-top: 5px;
}

.sat-dropdown a,
.sat-dropdown button {
    width: 100%;
    display: flex;
    align-items: center;
    gap: 12px;
    padding: 12px;
    border: 0;
    border-radius: 9px;
    background: transparent;
    color: var(--sat-text);
    font-size: 12px;
    text-align: left;
    text-decoration: none;
}

.sat-dropdown a:hover,
.sat-dropdown button:hover {
    background: var(--sat-soft);
}

.sat-dropdown .sat-logout {
    color: #e34b61;
}

@media(max-width: 1200px) {
    .sat-date {
        display: none;
    }
}

@media(max-width: 900px) {
    .sa-topbar-pro {
        padding: 12px 16px;
        min-height: 68px;
    }

    .sa-topbar-pro .sa-topbar-left,
    .sa-topbar-pro .sa-topbar-right {
        gap: 9px;
    }

    .sat-profile-info,
    .sat-separator {
        display: none;
    }
}

@media(max-width: 576px) {
    .sat-breadcrumb,
    .sat-chevron {
        display: none;
    }

    .sat-heading > strong {
        font-size: 12px;
        margin: 0;
    }

    .sa-topbar-pro .sat-action,
    .sat-avatar {
        width: 34px;
        height: 34px;
        font-size: 13px;
        border-radius: 9px;
    }

    .sa-topbar-pro {
        padding: 10px;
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

    {{-- IDENTITE VISUELLE --}}
    <div class="sa-brand">

        <div class="sa-brand-content">

            <a href="{{ route('super-admin.dashboard') }}"
               class="sa-pro-logo"
               title="EduManage">

                <img src="{{ asset('images/Logo Edumanage_apprentissage.jpeg') }}"
                     alt="EduManage">

            </a>

            <div class="sa-pro-brand-text">
                <h2>EduManage<span>.</span></h2>
                <small>SAAS CONTROL CENTER</small>
            </div>

        </div>

        <button type="button"
                class="sa-pro-close"
                onclick="toggleSaSidebar()"
                aria-label="Fermer le menu">
            <i class="bi bi-x-lg"></i>
        </button>

    </div>

    {{-- ESPACE SUPER ADMIN --}}
    <div class="sa-pro-workspace">

        <div class="sa-pro-workspace-icon">
            <i class="bi bi-shield-check"></i>
        </div>

        <div class="sa-pro-workspace-text">
            <strong>Super Administration</strong>
            <small>Gestion globale SaaS</small>
        </div>

        <span class="sa-pro-dot"></span>

    </div>

    {{-- NAVIGATION --}}
    <nav class="sa-menu" aria-label="Navigation Super Admin">

        <div class="sa-menu-label">
            Vue d'ensemble
        </div>

        <a href="{{ route('super-admin.dashboard') }}"
           class="sa-link {{ request()->routeIs('super-admin.dashboard') ? 'active' : '' }}"
           title="Tableau de bord"
           @if(request()->routeIs('super-admin.dashboard')) aria-current="page" @endif>

            <i class="bi bi-grid-1x2"></i>
            <span class="sa-pro-link-text">Tableau de bord</span>
            <i class="bi bi-chevron-right sa-pro-arrow"></i>

        </a>

        <div class="sa-menu-label">
            Gestion de la plateforme
        </div>

        <a href="{{ route('super-admin.ecoles.index') }}"
           class="sa-link {{ request()->routeIs('super-admin.ecoles.*') ? 'active' : '' }}"
           title="Établissements"
           @if(request()->routeIs('super-admin.ecoles.*')) aria-current="page" @endif>

            <i class="bi bi-buildings"></i>
            <span class="sa-pro-link-text">Établissements</span>
            <i class="bi bi-chevron-right sa-pro-arrow"></i>

        </a>

        <a href="{{ route('super-admin.abonnements.index') }}"
           class="sa-link {{ request()->routeIs('super-admin.abonnements.*') ? 'active' : '' }}"
           title="Abonnements SaaS"
           @if(request()->routeIs('super-admin.abonnements.*')) aria-current="page" @endif>

            <i class="bi bi-calendar2-check"></i>
            <span class="sa-pro-link-text">Abonnements SaaS</span>
            <i class="bi bi-chevron-right sa-pro-arrow"></i>

        </a>

        @php
    $demoUnread = \App\Services\DemoService::unreadCount();
@endphp
        <a href="{{ route('super-admin.demo.index') }}"
           class="sa-link {{ request()->routeIs('super-admin.demo.*') ? 'active' : '' }}"
           title="Comptes démo">
            <i class="bi bi-rocket-takeoff"></i>
            <span class="sa-pro-link-text">Comptes démo</span>
            @if($demoUnread)
                <span class="badge rounded-pill bg-danger">{{ $demoUnread > 99 ? '99+' : $demoUnread }}</span>
            @else
                <i class="bi bi-chevron-right sa-pro-arrow"></i>
            @endif
        </a>

        <div class="sa-link disabled"
             title="Administrateurs - À venir"
             aria-disabled="true">

            <i class="bi bi-people"></i>
            <span class="sa-pro-link-text">Administrateurs</span>
            <span class="sa-coming">À venir</span>

        </div>

        <div class="sa-link disabled"
             title="Paiements SaaS - À venir"
             aria-disabled="true">

            <i class="bi bi-wallet2"></i>
            <span class="sa-pro-link-text">Paiements SaaS</span>
            <span class="sa-coming">À venir</span>

        </div>

        <div class="sa-menu-label">
            Pilotage
        </div>

        <div class="sa-link disabled"
             title="Statistiques - À venir"
             aria-disabled="true">

            <i class="bi bi-bar-chart-line"></i>
            <span class="sa-pro-link-text">Statistiques</span>
            <span class="sa-coming">À venir</span>

        </div>

        <div class="sa-menu-label">
            Système et sécurité
        </div>

        <a href="{{ route('super-admin.corbeille.index') }}"
           class="sa-link {{ request()->routeIs('super-admin.corbeille.*') ? 'active' : '' }}"
           title="Corbeille et récupération"
           @if(request()->routeIs('super-admin.corbeille.*')) aria-current="page" @endif>

            <i class="bi bi-trash3"></i>
            <span class="sa-pro-link-text">Corbeille et récupération</span>
            <i class="bi bi-chevron-right sa-pro-arrow"></i>

        </a>

        <div class="sa-link disabled"
             title="Paramètres SaaS - À venir"
             aria-disabled="true">

            <i class="bi bi-gear"></i>
            <span class="sa-pro-link-text">Paramètres SaaS</span>
            <span class="sa-coming">À venir</span>

        </div>

    </nav>

    {{-- PIED DU SIDEBAR --}}
    <div class="sa-sidebar-footer">



        <div class="sa-pro-profile">

            <div class="sa-user">

                <div class="sa-avatar">

                    {{ collect(explode(' ', trim($superAdmin->name ?? 'Super Administrateur')))
                        ->filter()
                        ->take(2)
                        ->map(fn($part) => mb_strtoupper(mb_substr($part, 0, 1)))
                        ->implode('') }}

                </div>

                <div class="sa-pro-user-text">

                    <strong title="{{ $superAdmin->name ?? 'Super Administrateur' }}">
                        {{ $superAdmin->name ?? 'Super Administrateur' }}
                    </strong>

                    <small>Super Administrateur SaaS</small>

                </div>

            </div>

            <form method="POST" action="{{ route('logout') }}">

                @csrf

                <button type="submit"
                        class="sa-logout"
                        title="Déconnexion">

                    <i class="bi bi-box-arrow-right"></i>
                    <span class="sa-pro-link-text">Déconnexion</span>

                </button>

            </form>

        </div>

        <div class="sa-pro-copyright">
            EduManage &copy; {{ now()->year }}
        </div>

    </div>

</aside>

<div class="sa-pro-overlay"
     id="saProOverlay"
     onclick="closeSaProSidebar()"
     aria-hidden="true"></div>

    <!-- MAIN -->
    <div class="sa-main">

        <!-- TOPBAR -->
        <header class="sa-topbar sa-topbar-pro">

    @php
        $saTopUser = auth()->user();

        $saInitials = collect(explode(' ', trim($saTopUser->name ?? 'Super Admin')))
            ->filter()
            ->take(2)
            ->map(fn ($part) => mb_strtoupper(mb_substr($part, 0, 1)))
            ->implode('');

        $saAlerts = \App\Models\Ecole::clients()->where('statut', 'active')
            ->whereNotNull('date_expiration')
            ->whereDate('date_expiration', '<=', today()->addDays(30))
            ->count();
    @endphp

    <div class="sa-topbar-left">

        <button type="button"
            class="sa-pro-desktop-toggle"
            id="saProDesktopToggle"
            onclick="toggleSaCompact()"
            aria-label="Réduire le menu"
            aria-controls="saSidebar"
            aria-expanded="true"
            title="Réduire le menu">
            <i class="bi bi-layout-sidebar-inset" id="saProToggleIcon"></i>
        </button>

        <button class="sa-mobile-toggle"
            type="button"
            onclick="toggleSaSidebar()"
            aria-label="Ouvrir le menu">
            <i class="bi bi-list"></i>
        </button>

        <div class="sat-heading">
            <div class="sat-breadcrumb">
                <i class="bi bi-house-door"></i>
                <a href="{{ route('super-admin.dashboard') }}">Control Center</a>
                <i class="bi bi-chevron-right"></i>
                <span>Administration</span>
            </div>

            <strong>@yield('page-heading', 'Control Center')</strong>
        </div>

    </div>

    <div class="sa-topbar-right">

        <div class="sat-date">
            <i class="bi bi-calendar3"></i>
            <div>
                <small>{{ ucfirst(now()->locale('fr')->translatedFormat('l')) }}</small>
                <strong>{{ now()->locale('fr')->translatedFormat('d M Y') }}</strong>
            </div>
        </div>

        <button type="button"
            class="sa-theme-toggle sat-action"
            id="saThemeToggle"
            onclick="toggleSaTheme()"
            aria-label="Changer le thème"
            title="Changer le thème">
            <i class="bi bi-moon-stars-fill" id="saThemeIcon"></i>
        </button>

        <a href="{{ route('super-admin.abonnements.index') }}"
            class="sat-action sat-notification"
            aria-label="{{ $saAlerts }} alertes d'abonnement"
            title="{{ $saAlerts }} abonnements expirés ou proches de leur échéance">

            <i class="bi bi-bell"></i>

            @if($saAlerts > 0)
                <span class="sat-count">
                    {{ $saAlerts > 99 ? '99+' : $saAlerts }}
                </span>
            @endif
        </a>

        <a href="{{ route('super-admin.demo.index') }}"
            class="sat-action sat-notification"
            aria-label="{{ $demoUnread }} nouveaux comptes démo"
            title="Comptes démo : {{ $demoUnread }} nouveaux">
            <i class="bi bi-rocket-takeoff"></i>
            @if($demoUnread > 0)
                <span class="sat-count">{{ $demoUnread > 99 ? '99+' : $demoUnread }}</span>
            @endif
        </a>
        <div class="sat-separator"></div>

        <details class="sat-profile">

            <summary class="sat-profile-trigger">

                <div class="sat-avatar">
                    {{ $saInitials }}
                </div>

                <div class="sat-profile-info">
                    <strong>{{ $saTopUser->name }}</strong>
                    <small>Super Administrateur</small>
                </div>

                <i class="bi bi-chevron-down sat-chevron"></i>

            </summary>

            <div class="sat-dropdown">

                <div class="sat-dropdown-head">
                    <strong>{{ $saTopUser->name }}</strong>
                    <small>{{ $saTopUser->email }}</small>
                </div>

                <a href="{{ route('super-admin.dashboard') }}">
                    <i class="bi bi-grid"></i>
                    Tableau de bord
                </a>

                <a href="{{ route('super-admin.abonnements.index') }}">
                    <i class="bi bi-calendar-check"></i>
                    Abonnements SaaS
                </a>

                <form method="POST" action="{{ route('logout') }}">
                    @csrf
                    <button type="submit" class="sat-logout">
                        <i class="bi bi-box-arrow-right"></i>
                        Se déconnecter
                    </button>
                </form>

            </div>

        </details>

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


<script id="sa-professional-script">

    const saCompactKey = 'edumanage_superadmin_compact';

    function applySaCompact(compact) {

        document.documentElement.setAttribute(
            'data-sa-compact',
            compact ? 'true' : 'false'
        );

        const button = document.getElementById('saProDesktopToggle');
        const icon = document.getElementById('saProToggleIcon');

        if (button) {

            const label = compact
                ? 'Développer le menu'
                : 'Réduire le menu';

            button.title = label;
            button.setAttribute('aria-label', label);
            button.setAttribute('aria-expanded', String(!compact));
        }

        if (icon) {
            icon.className = compact
                ? 'bi bi-layout-sidebar'
                : 'bi bi-layout-sidebar-inset';
        }
    }

    function toggleSaCompact() {

        const compact =
            document.documentElement.getAttribute('data-sa-compact') === 'true';

        applySaCompact(!compact);

        try {
            localStorage.setItem(saCompactKey, String(!compact));
        } catch (e) {}
    }

    function setSaProMobile(open) {

        const sidebar = document.getElementById('saSidebar');
        const overlay = document.getElementById('saProOverlay');
        const mobileButton = document.querySelector('.sa-mobile-toggle');

        sidebar.classList.toggle('open', open);
        overlay.classList.toggle('open', open);

        document.body.classList.toggle('sa-pro-menu-open', open);

        if (mobileButton) {
            mobileButton.setAttribute('aria-expanded', String(open));
        }
    }

    function closeSaProSidebar() {
        setSaProMobile(false);
    }

    window.toggleSaSidebar = function () {

        const sidebar = document.getElementById('saSidebar');

        setSaProMobile(!sidebar.classList.contains('open'));
    };

    document.addEventListener('DOMContentLoaded', function () {

        try {
            applySaCompact(localStorage.getItem(saCompactKey) === 'true');
        } catch (e) {
            applySaCompact(false);
        }

        const mobileButton = document.querySelector('.sa-mobile-toggle');

        if (mobileButton) {
            mobileButton.setAttribute('aria-controls', 'saSidebar');
            mobileButton.setAttribute('aria-expanded', 'false');
        }

        document.querySelectorAll('#saSidebar a.sa-link')
            .forEach(function (link) {

                link.addEventListener('click', function () {

                    if (window.innerWidth <= 900) {
                        closeSaProSidebar();
                    }

                });

            });

    });

    document.addEventListener('keydown', function (event) {

        if (event.key === 'Escape') {
            closeSaProSidebar();
        }

    });

    window.addEventListener('resize', function () {

        if (window.innerWidth > 900) {
            closeSaProSidebar();
        }

    });

</script>

</body>

</html>
