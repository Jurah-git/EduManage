<!DOCTYPE html>
<html lang="fr">




@php
    $notificationMessages = collect();
    $notificationAnnouncements = collect();
    $notificationActivityRequests = collect();
    $notificationParentActivityResponses = collect();

    $notificationMessageCount = 0;
    $notificationAnnouncementCount = 0;
    $notificationActivityCount = 0;
    $notificationParentActivityCount = 0;
    $notificationCount = 0;

    if (Auth::check()) {
        $userConnecte = Auth::user();
        $parentConnecte = $userConnecte->parentEleve;
        $ecoleId = (int) $userConnecte->ecole_id;

        $estAdministrateur = (int) $userConnecte->id === 1 || $userConnecte->hasRole('Administrateur');

        // ==========================================
        // NOTIFICATIONS DES MESSAGES
        // ==========================================

        if ($ecoleId > 0) {
            $messageQuery = \App\Models\Message::query()
                ->where('ecole_id', $ecoleId)
                ->where('sender_id', '!=', $userConnecte->id)
                ->whereNull('read_at')
                ->whereHas('conversation', function ($query) use ($ecoleId) {
                    $query->where('ecole_id', $ecoleId);
                });

            if (!$estAdministrateur && $parentConnecte && (int) $parentConnecte->ecole_id === $ecoleId) {
                $messageQuery->whereHas('conversation', function ($query) use ($parentConnecte, $ecoleId) {
                    $query->where('parent_id', $parentConnecte->id)->where('ecole_id', $ecoleId);
                });
            } elseif (!$estAdministrateur) {
                $messageQuery->whereRaw('1 = 0');
            }

            $notificationMessageCount = (clone $messageQuery)->count();

            $notificationMessages = (clone $messageQuery)
                ->with(['conversation.parent.user', 'expediteur'])
                ->latest()
                ->take(6)
                ->get();
        }

        // ==========================================
        // NOTIFICATIONS DES ANNONCES
        // ==========================================

        if ($ecoleId > 0 && !$estAdministrateur && $parentConnecte && (int) $parentConnecte->ecole_id === $ecoleId) {
            $annonceQuery = \App\Models\Annonce::query()
                ->where('ecole_id', $ecoleId)
                ->where('statut', 'publie')
                ->whereIn('public_cible', ['tous', 'parents'])
                ->whereNotNull('date_publication')
                ->where('date_publication', '<=', now())
                ->whereDoesntHave('lecturesParents', function ($query) use ($parentConnecte) {
                    $query->where('parent_id', $parentConnecte->id)->whereNotNull('read_at');
                });

            $notificationAnnouncementCount = (clone $annonceQuery)->count();

            $notificationAnnouncements = (clone $annonceQuery)->latest('date_publication')->take(6)->get();
        }

        // ==========================================
        // NOTIFICATIONS DES DEMANDES D'ACTIVITÉS
        // ADMINISTRATEURS DE L'ÉCOLE
        // ==========================================

        if ($ecoleId > 0 && $estAdministrateur) {
            $activityRequestQuery = \App\Models\InscriptionActivite::query()
                ->where('ecole_id', $ecoleId)
                ->where('statut', 'en_attente')
                ->where('notification_vue', false);

            $notificationActivityCount = (clone $activityRequestQuery)->count();

            $notificationActivityRequests = (clone $activityRequestQuery)
                ->with(['eleve', 'activite'])
                ->latest()
                ->take(6)
                ->get();
        }

        // ==========================================
        // NOTIFICATIONS DES RÉPONSES AUX PARENTS
        // ==========================================

        if ($ecoleId > 0 && !$estAdministrateur && $parentConnecte && (int) $parentConnecte->ecole_id === $ecoleId) {
            $elevesIdsParent = $parentConnecte->eleves()->pluck('eleves.id');

            $parentActivityQuery = \App\Models\InscriptionActivite::query()
                ->where('ecole_id', $ecoleId)
                ->whereIn('eleve_id', $elevesIdsParent)
                ->whereIn('statut', ['acceptee', 'refusee', 'annulee'])
                ->where('notification_parent_vue', false);

            $notificationParentActivityCount = (clone $parentActivityQuery)->count();

            $notificationParentActivityResponses = (clone $parentActivityQuery)
                ->with(['eleve', 'activite'])
                ->latest()
                ->take(6)
                ->get();
        }

        // ==========================================
        // TOTAL DES NOTIFICATIONS
        // ==========================================

        $notificationCount =
            $notificationMessageCount +
            $notificationAnnouncementCount +
            $notificationActivityCount +
            $notificationParentActivityCount;
    }
@endphp




<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1, viewport-fit=cover">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <!-- RESTAURATION IMMÉDIATE DU THÈME -->
    <script>
        (function() {
            const KEY = 'edumanage_theme_choice';
            const themes = ['default', 'dark', 'ultra-pro', 'emerald', 'warm'];

            try {
                const savedTheme = localStorage.getItem(KEY) || 'default';
                const theme = themes.includes(savedTheme) ? savedTheme : 'default';

                document.documentElement.setAttribute('data-app-theme', theme);

                if (theme === 'dark') {
                    document.documentElement.style.colorScheme = 'dark';
                } else {
                    document.documentElement.style.colorScheme = 'light';
                }
            } catch (e) {
                document.documentElement.setAttribute('data-app-theme', 'default');
            }
        })();
    </script>

    <!-- RESTAURATION IMMÉDIATE DE L'ÉTAT DU SIDEBAR -->
    <script>
        (function() {
            try {
                if (localStorage.getItem('edumanage_sidebar_collapsed') === 'true') {
                    document.documentElement.classList.add('sidebar-collapsed');
                }
            } catch (e) {}
        })();
    </script>

    <!-- COULEURS CRITIQUES : APPLIQUÉES AVANT LE PREMIER AFFICHAGE -->
    <style id="edumanage-critical-theme">
        html {
            min-height: 100%;
            background: #f1f5fb;
        }

        html[data-app-theme="dark"] {
            min-height: 100%;
            background: #090e1a !important;
            color-scheme: dark;
        }

        html[data-app-theme="dark"] body,
        html[data-app-theme="dark"] .content {
            background: #090e1a !important;
            color: #e2e8f0 !important;
        }

        html[data-app-theme="dark"] .content-main {
            color: #e2e8f0 !important;
        }

        html[data-app-theme="dark"] .topbar {
            background: #0d1526 !important;
            border-bottom-color: #1e293b !important;
        }

        html[data-app-theme="dark"] .sidebar {
            background: linear-gradient(165deg, #0b1933 0%, #061329 100%) !important;
        }

        /* Le menu est réduit dès que le HTML est analysé, sans attendre JavaScript. */
        html.sidebar-collapsed body .sidebar {
            width: 82px !important;
        }

        html.sidebar-collapsed body .content {
            margin-left: 82px !important;
        }

        html.sidebar-collapsed body .sidebar-title,
        html.sidebar-collapsed body .sidebar-menu .menu-section-title,
        html.sidebar-collapsed body .sidebar-menu>a span,
        html.sidebar-collapsed body .sidebar-menu>a .menu-arrow {
            display: none !important;
        }

        html.sidebar-collapsed body .sidebar-header {
            justify-content: center;
            padding: 15px 8px;
        }

        html.sidebar-collapsed body .sidebar-menu {
            padding: 17px 9px;
        }

        html.sidebar-collapsed body .sidebar-menu>a,
        html.sidebar-collapsed body .sidebar-menu>a.sidebar-link {
            justify-content: center;
            width: 100%;
            min-height: 46px;
            margin: 5px 0;
            padding: 10px 5px;
            gap: 0;
        }

        html.sidebar-collapsed body .sidebar-menu>a>i:first-child,
        html.sidebar-collapsed body .sidebar-menu>a.sidebar-link>i:first-child {
            width: auto;
            min-width: auto;
            margin: 0;
            font-size: 19px;
        }

        html.sidebar-collapsed body .sidebar-menu .submenu {
            display: none !important;
        }

        @media (max-width: 480px) {
            html.sidebar-collapsed body .sidebar {
                width: 70px !important;
            }

            html.sidebar-collapsed body .content {
                margin-left: 70px !important;
            }

            html.sidebar-collapsed body .sidebar-menu {
                padding-left: 7px;
                padding-right: 7px;
            }
        }
    </style>

    <title>EduManage</title>
    <link rel="icon" type="image/svg+xml" href="{{ asset('favicon.svg') }}">

    <link rel="shortcut icon" href="{{ asset('favicon.svg') }}">

    <link rel="manifest" href="/manifest.webmanifest">
    <meta name="apple-mobile-web-app-capable" content="yes">
    <meta name="apple-mobile-web-app-title" content="EduManage">
    <meta name="theme-color" content="#0b1933">

    @vite(['resources/css/app.css', 'resources/js/app.js'])

    <style>
        /* ==========================================
   EDUMANAGE — DESIGN PROFESSIONNEL
   Bleu marine, bleu royal et jaune doré
========================================== */

        /* ================= BODY ================= */

        * {
            box-sizing: border-box;
        }

        body {
            margin: 0;
            padding: 0;
            font-family: "Segoe UI", Arial, sans-serif;
            background: #f1f5fb;
            color: #17243b;
        }

        /* ==========================================
   SIDEBAR
========================================== */

        .sidebar {
            position: fixed;
            top: 0;
            left: 0;
            width: 270px;
            height: 100vh;
            display: flex;
            flex-direction: column;
            overflow: hidden;
            z-index: 1000;
            color: #e8efff;
            background: linear-gradient(165deg, #0b1933 0%, #061329 100%);
            border-right: 1px solid rgba(125, 161, 220, 0.12);
            box-shadow: 8px 0 30px rgba(2, 8, 23, 0.16);
        }

        /* ================= SIDEBAR HEADER ================= */

        .sidebar-header {
            flex-shrink: 0;
            min-height: 82px;
            display: flex;
            align-items: center;
            gap: 12px;
            padding: 15px 18px;
            border-bottom: 1px solid rgba(125, 161, 220, 0.22);
            background: rgba(255, 255, 255, 0.015);
        }

        .sidebar-header .app-logo {
            width: 43px;
            height: 43px;
            min-width: 43px;
            object-fit: contain;
            padding: 3px;
            border-radius: 9px;
            background: #ffffff;
            box-shadow: 0 4px 12px rgba(0, 0, 0, 0.15);
            transition: transform 0.25s ease;
        }

        .sidebar-header .app-logo:hover {
            transform: scale(1.05);
        }

        .sidebar-title {
            display: flex;
            flex-direction: column;
            min-width: 0;
        }

        .sidebar-title h3 {
            margin: 0;
            color: #ffffff;
            font-size: 19px;
            font-weight: 750;
            letter-spacing: -0.3px;
        }

        .sidebar-title span {
            display: block;
            margin-top: 4px;
            color: #8da7d5;
            font-size: 10px;
            letter-spacing: 1px;
            text-transform: uppercase;
        }

        /* ==========================================
   SIDEBAR MENU
========================================== */

        .sidebar-menu {
            flex: 1;
            min-height: 0;
            overflow-y: auto;
            overflow-x: hidden;
            padding: 17px 12px 20px;
            scrollbar-width: thin;
            scrollbar-color: #30466b transparent;
        }

        .sidebar-menu::-webkit-scrollbar {
            width: 4px;
        }

        .sidebar-menu::-webkit-scrollbar-track {
            background: transparent;
        }

        .sidebar-menu::-webkit-scrollbar-thumb {
            background: #30466b;
            border-radius: 10px;
        }

        .sidebar-menu::-webkit-scrollbar-thumb:hover {
            background: #526b96;
        }

        /* ================= SECTION TITLES ================= */

        .menu-section-title {
            display: flex;
            align-items: center;
            gap: 9px;
            margin: 2px 8px 10px;
            padding: 0 0 2px;
            color: #8ba5d3;
            font-size: 10px;
            font-weight: 700;
            letter-spacing: 1.25px;
            text-transform: uppercase;
        }

        .menu-section-admin {
            margin: 20px 3px 12px;
            padding: 15px 5px 0;
            border-top: 1px solid rgba(125, 161, 220, 0.25);
            font-size: 12px;
        }

        .menu-section-admin i {
            color: #ffc928;
            font-size: 18px;
        }

        /* ================= MAIN MENU LINKS ================= */

        .sidebar-menu>a,
        .sidebar-menu>a.sidebar-link {
            box-sizing: border-box;
            width: 100%;
            min-height: 42px;
            display: flex;
            align-items: center;
            gap: 11px;
            margin: 3px 0;
            padding: 10px 11px;
            border-radius: 9px;
            color: #d4def3;
            background: transparent;
            text-decoration: none;
            font-size: 12.5px;
            font-weight: 500;
            line-height: 1.4;
            transition:
                background 0.2s ease,
                color 0.2s ease,
                box-shadow 0.2s ease;
        }

        .sidebar-menu>a>i:first-child,
        .sidebar-menu>a.sidebar-link>i:first-child {
            width: 19px;
            min-width: 19px;
            color: #a8badb;
            font-size: 15px;
            text-align: center;
            transition: color 0.2s ease;
        }

        .sidebar-menu>a>span,
        .sidebar-menu>a.sidebar-link>span {
            flex: 1;
            min-width: 0;
        }

        /* Flèche des sous-menus */

        .sidebar-menu>a .menu-arrow {
            width: auto;
            min-width: auto;
            margin-left: auto;
            color: #7f9ed8;
            font-size: 11px;
            transition: transform 0.2s ease, color 0.2s ease;
        }

        /* Survol */

        .sidebar-menu>a:hover {
            color: #ffffff;
            background: rgba(76, 119, 198, 0.15);
        }

        .sidebar-menu>a:hover>i:first-child {
            color: #ffc928;
        }

        /* Menu actif */

        .sidebar-menu>a.active {
            color: #ffffff;
            background: linear-gradient(100deg, #123f9d, #0c347a);
            box-shadow: inset 3px 0 0 #ffc928;
        }

        .sidebar-menu>a.active>i:first-child {
            color: #ffc928;
        }

        /* Flèche tournée si aria-expanded est activé */

        .sidebar-menu>a.menu-toggle[aria-expanded="true"] .menu-arrow {
            transform: rotate(90deg);
            color: #ffc928;
        }

        /* ==========================================
   SUBMENUS
========================================== */

        .sidebar-menu .submenu {
            display: none;
            margin: 3px 0 8px 21px;
            padding: 4px 0 4px 12px;
            border-left: 1px solid rgba(125, 161, 220, 0.28);
        }

        .sidebar-menu .submenu a {
            display: block;
            margin: 2px 0;
            padding: 9px 10px;
            border-radius: 7px;
            color: #9fb2d3;
            background: transparent;
            text-decoration: none;
            font-size: 11.5px;
            line-height: 1.4;
            transition: background 0.2s ease, color 0.2s ease;
        }

        .sidebar-menu .submenu a:hover {
            color: #ffffff;
            background: rgba(76, 119, 198, 0.15);
        }

        .sidebar-menu .submenu a.active {
            color: #ffd34f;
            background: rgba(255, 201, 40, 0.08);
        }


        /* ==========================================
           NOTIFICATIONS - STYLE PROFESSIONNEL
        ========================================== */

        .notification-wrapper {
            position: relative;
            display: flex;
            align-items: center;
        }

        .notification-bell {
            position: relative;
            width: 43px;
            height: 43px;
            display: flex;
            align-items: center;
            justify-content: center;
            border: 1px solid #e2e8f0;
            border-radius: 12px;
            background: #f8fafc;
            color: #334155;
            cursor: pointer;
            transition: all .2s ease;
        }

        .notification-bell:hover {
            background: #edf3ff;
            border-color: #cbd8ed;
            color: #1d4ed8;
        }

        .notification-bell i {
            font-size: 19px;
        }

        .notification-count {
            position: absolute;
            top: -5px;
            right: -5px;
            min-width: 19px;
            height: 19px;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 0 5px;
            border: 2px solid #fff;
            border-radius: 20px;
            background: #dc2626;
            color: #fff;
            font-size: 10px;
            font-weight: 800;
        }

        .notification-panel {
            position: absolute;
            top: calc(100% + 12px);
            right: 0;
            z-index: 2100;
            width: 360px;
            max-width: calc(100vw - 25px);
            max-height: 490px;
            display: none;
            overflow: hidden;
            border: 1px solid #e2e8f0;
            border-radius: 15px;
            background: #fff;
            box-shadow: 0 15px 45px rgba(15, 23, 42, .18);
        }

        .notification-panel.show {
            display: block;
            animation: notificationAppear .18s ease;
        }

        @keyframes notificationAppear {
            from {
                opacity: 0;
                transform: translateY(-7px);
            }

            to {
                opacity: 1;
                transform: translateY(0);
            }
        }

        .notification-header {
            display: flex;
            align-items: center;
            justify-content: space-between;
            padding: 15px 17px;
            border-bottom: 1px solid #edf0f5;
        }

        .notification-header strong {
            color: #0b1933;
            font-size: 14px;
        }

        .notification-header span {
            color: #64748b;
            font-size: 11px;
        }

        .notification-list {
            max-height: 350px;
            overflow-y: auto;
        }

        .notification-section-title {
            padding: 11px 15px 7px;
            color: #64748b;
            font-size: 10px;
            font-weight: 800;
            letter-spacing: .8px;
            text-transform: uppercase;
        }

        .notification-item {
            display: flex;
            gap: 11px;
            padding: 12px 15px;
            border-bottom: 1px solid #f1f5f9;
            color: inherit;
            text-decoration: none;
            transition: background .2s ease;
        }

        .notification-item:hover {
            background: #f5f8ff;
        }

        .notification-icon {
            width: 36px;
            height: 36px;
            min-width: 36px;
            display: flex;
            align-items: center;
            justify-content: center;
            border-radius: 10px;
            background: #eaf1ff;
            color: #2563eb;
            font-size: 16px;
        }

        .notification-icon.announcement {
            background: #fff5dc;
            color: #b7791f;
        }

        .notification-content {
            min-width: 0;
            flex: 1;
        }

        .notification-content strong {
            display: block;
            margin-bottom: 3px;
            color: #17243b;
            font-size: 12px;
            font-weight: 700;
        }

        .notification-content p {
            margin: 0;
            color: #64748b;
            font-size: 11px;
            line-height: 1.5;
            overflow-wrap: anywhere;
        }

        .notification-content small {
            display: block;
            margin-top: 5px;
            color: #94a3b8;
            font-size: 10px;
        }

        .notification-empty {
            padding: 30px 15px;
            color: #94a3b8;
            text-align: center;
            font-size: 12px;
        }

        .notification-empty i {
            display: block;
            margin-bottom: 9px;
            font-size: 26px;
        }

        .notification-footer {
            padding: 12px;
            border-top: 1px solid #edf0f5;
            text-align: center;
        }

        .notification-footer a {
            color: #2563eb;
            font-size: 12px;
            font-weight: 700;
            text-decoration: none;
        }

        .notification-footer a:hover {
            text-decoration: underline;
        }

        /* Notifications en mode sombre */

        html[data-app-theme="dark"] .notification-bell {
            background: #162036;
            border-color: #263554;
            color: #f1f5f9;
        }

        html[data-app-theme="dark"] .notification-panel {
            background: #111827;
            border-color: #263554;
        }

        html[data-app-theme="dark"] .notification-header,
        html[data-app-theme="dark"] .notification-footer,
        html[data-app-theme="dark"] .notification-item {
            border-color: #263554;
        }

        html[data-app-theme="dark"] .notification-header strong,
        html[data-app-theme="dark"] .notification-content strong {
            color: #f8fafc;
        }

        html[data-app-theme="dark"] .notification-item:hover {
            background: #1e293b;
        }

        html[data-app-theme="dark"] .notification-content p,
        html[data-app-theme="dark"] .notification-section-title {
            color: #a5b4c8;
        }

        @media (max-width: 480px) {
            .notification-panel {
                position: fixed;
                top: 75px;
                right: 10px;
                width: calc(100vw - 20px);
            }
        }

        /* ==========================================
   CONTENT AREA
========================================== */

        .content {
            margin-left: 270px;
            min-height: 100vh;
            display: flex;
            flex-direction: column;
            background: #f1f5fb;
        }

        /* Conteneur du contenu des pages */

        .content>.p-4 {
            flex: 1;
            padding: 26px !important;
        }

        /* ==========================================
   TOPBAR / HEADER
========================================== */

        .topbar {
            position: sticky;
            top: 0;
            z-index: 900;
            min-height: 82px;
            box-sizing: border-box;
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 20px;
            padding: 15px 26px;
            background: rgba(255, 255, 255, 0.97);
            border-bottom: 1px solid #e2e8f0;
            box-shadow: 0 4px 18px rgba(15, 23, 42, 0.04);
            backdrop-filter: blur(12px);
        }

        .topbar.has-school-background {
            background-image:
                linear-gradient(90deg,
                    rgba(7, 20, 42, 0.78),
                    rgba(7, 20, 42, 0.48)),
                var(--topbar-bg-image);
            background-size: cover;
            background-position: center;
            background-repeat: no-repeat;
            border-bottom: 1px solid rgba(255, 255, 255, 0.2);
        }

        .topbar.has-school-background .school-name,
        .topbar.has-school-background .school-meta {
            color: #fff !important;
            text-shadow: 0 1px 4px rgba(0, 0, 0, 0.55);
        }


        /* Lisibilité des informations de l'école */
        .topbar.has-school-background .school-name,
        .topbar.has-school-background .school-meta {
            color: #ffffff !important;
            text-shadow: 0 1px 4px rgba(0, 0, 0, 0.55);
        }

        .topbar h4 {
            margin: 0;
            color: #0b1933;
            font-size: 19px;
            font-weight: 750;
            letter-spacing: -0.3px;
        }

        .topbar p {
            margin: 5px 0 0;
            color: #64748b;
            font-size: 12px;
        }

        /* Nom de l'établissement */

        .school-name {
            color: #0b1933;
            font-size: 17px;
            font-weight: 750;
        }

        .school-meta {
            margin-top: 4px;
            color: #64748b;
            font-size: 12px;
        }

        /* Informations utilisateur */

        .topbar .user-info,
        .topbar-right {
            display: flex;
            align-items: center;
            gap: 14px;
        }

        .user-box {
            display: flex;
            align-items: center;
            gap: 11px;
            padding: 7px 12px;
            border: 1px solid #e2e8f0;
            border-radius: 12px;
            background: #f8fafc;
            transition: border-color 0.2s ease, background 0.2s ease;
        }

        .user-box:hover {
            border-color: #cbd8ed;
            background: #f1f5fb;
        }

        /* Avatar utilisateur */

        .avatar {
            width: 42px;
            height: 42px;
            flex-shrink: 0;
            border-radius: 50%;
            object-fit: cover;
            border: 2px solid #ffffff;
            box-shadow: 0 3px 9px rgba(0, 0, 0, 0.12);
        }

        .username {
            color: #0b1933;
            font-size: 12.5px;
            font-weight: 650;
            overflow-wrap: anywhere;
        }

        /* ==========================================
   AVATAR ÉLÈVE
========================================== */

        .student-avatar {
            width: 55px !important;
            height: 55px !important;
            min-width: 55px;
            min-height: 55px;
            max-width: 55px;
            max-height: 55px;
            display: block;
            border: 3px solid #ffffff;
            border-radius: 50% !important;
            object-fit: cover;
            box-shadow: 0 4px 10px rgba(0, 0, 0, 0.15);
            transition: transform 0.25s ease, box-shadow 0.25s ease;
        }

        .student-avatar:hover {
            transform: scale(1.06);
            box-shadow: 0 8px 20px rgba(0, 0, 0, 0.2);
        }

        /* ==========================================
   LOGOUT BUTTON
========================================== */

        .logout-btn {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 8px;
            padding: 10px 14px;
            border: 1px solid rgba(220, 38, 38, 0.12);
            border-radius: 10px;
            color: #ffffff;
            background: linear-gradient(135deg, #dc2626, #b91c1c);
            text-decoration: none;
            white-space: nowrap;
            font-size: 12px;
            font-weight: 650;
            transition: transform 0.2s ease, box-shadow 0.2s ease;
        }

        .logout-btn:hover {
            color: #ffffff;
            transform: translateY(-1px);
            box-shadow: 0 6px 16px rgba(220, 38, 38, 0.24);
        }

        /* ==========================================
   RESPONSIVE
========================================== */

        @media (max-width: 992px) {
            .sidebar {
                width: 245px;
            }

            .content {
                margin-left: 245px;
            }

            .topbar {
                padding: 14px 18px;
                gap: 12px;
            }

            .content>.p-4 {
                padding: 18px !important;
            }
        }

        @media (max-width: 768px) {
            .sidebar {
                width: 225px;
            }

            .content {
                margin-left: 225px;
            }

            .sidebar-menu>a,
            .sidebar-menu>a.sidebar-link {
                font-size: 11.5px;
                padding: 10px 9px;
            }

            .topbar {
                align-items: flex-start;
                flex-direction: column;
                padding: 14px 16px;
            }

            .topbar-right {
                width: 100%;
                flex-wrap: wrap;
            }
        }

        @media (max-width: 480px) {
            .sidebar {
                width: 205px;
            }

            .content {
                margin-left: 205px;
            }

            .sidebar-header {
                padding: 12px;
                gap: 9px;
            }

            .sidebar-title h3 {
                font-size: 16px;
            }

            .sidebar-title span {
                font-size: 9px;
            }

            .sidebar-menu {
                padding-right: 8px;
                padding-left: 8px;
            }

            .content>.p-4 {
                padding: 12px !important;
            }

            .school-name {
                font-size: 15px;
            }

            .user-box {
                padding: 6px 8px;
            }

        }

        /* ===== FINITION PROFESSIONNELLE DU MENU ===== */

        .sidebar-menu>.sidebar-link {
            display: flex;
            align-items: center;
            gap: 12px;
            padding: 12px 16px;
            margin: 4px 10px;
            border-radius: 9px;
            color: #d5deed;
            text-decoration: none;
            font-size: 14px;
            font-weight: 500;
            transition: background 0.25s ease, color 0.25s ease;
        }

        .sidebar-menu>.sidebar-link>i:first-child {
            width: 20px;
            text-align: center;
            font-size: 17px;
            color: #c3cddd;
            transition: color 0.25s ease;
        }

        /* Survol */
        .sidebar-menu>.sidebar-link:hover {
            background: rgba(230, 184, 74, 0.12);
            color: #f2cc70;
        }

        .sidebar-menu>.sidebar-link:hover>i:first-child {
            color: #f2cc70;
        }

        /* Flèches des sous-menus */
        .sidebar-menu .menu-arrow {
            margin-left: auto;
            font-size: 12px;
            color: #93a4bd;
            transition: transform 0.25s ease, color 0.25s ease;
        }

        /* Rotation de la flèche lorsque le menu est ouvert */
        .sidebar-menu .menu-toggle[aria-expanded="true"] .menu-arrow {
            transform: rotate(90deg);
            color: #f2cc70;
        }

        /* Titre des sections */
        .sidebar-menu .menu-section-title {
            padding: 18px 16px 8px;
            color: #8fa2bd;
            font-size: 10px;
            font-weight: 700;
            letter-spacing: 1.5px;
            text-transform: uppercase;
        }

        /* Section administration */
        .sidebar-menu .menu-section-admin {
            display: flex;
            align-items: center;
            gap: 9px;
            color: #f2cc70;
        }

        .sidebar-menu .menu-section-admin i {
            font-size: 13px;
        }

        /* Sous-menus */
        .sidebar-menu .submenu {
            padding: 3px 10px 8px 42px;
        }

        .sidebar-menu .submenu a {
            display: block;
            padding: 9px 10px;
            border-left: 2px solid rgba(242, 204, 112, 0.25);
            color: #b8c5d8;
            text-decoration: none;
            font-size: 13px;
            transition: color 0.2s ease, background 0.2s ease;
        }

        .sidebar-menu .submenu a:hover {
            color: #f2cc70;
            background: rgba(230, 184, 74, 0.08);
            border-left-color: #f2cc70;
        }



        /* =====================================================
   IMAGE DE FOND DE LA ZONE PRINCIPALE
===================================================== */

        .content-main {
            position: relative;
            isolation: isolate;
            min-height: calc(100vh - 75px);
            background-color: #f1f5fb;

            background-image:
                linear-gradient(var(--content-bg-overlay, rgba(241, 245, 251, .82)),
                    var(--content-bg-overlay, rgba(241, 245, 251, .82))),
                var(--content-bg-image, none);

            background-size: cover;
            background-position: center;
            background-repeat: no-repeat;
            background-attachment: fixed;
        }

        /* Mode sombre */
        html[data-app-theme="dark"] .content-main {
            --content-bg-overlay: rgba(9, 14, 26, .82);
            background-color: #090e1a !important;
        }

        /* Ultra Pro */
        html[data-app-theme="ultra-pro"] .content-main {
            --content-bg-overlay: rgba(11, 25, 51, .82);
            background-color: #0b1933;
        }

        /* Émeraude */
        html[data-app-theme="emerald"] .content-main {
            --content-bg-overlay: rgba(236, 253, 245, .84);
            background-color: #ecfdf5;
        }

        /* Crème Prestige */
        html[data-app-theme="warm"] .content-main {
            --content-bg-overlay: rgba(255, 247, 237, .84);
            background-color: #fff7ed;
        }

        @media (max-width: 768px) {
            .content-main {
                background-attachment: scroll;
                background-position: center;
            }
        }


        /* ==========================================
   SIDEBAR RÉTRACTABLE - EDUMANAGE
========================================== */

        .sidebar {
            transition: width .28s ease, box-shadow .28s ease;
        }

        .content {
            transition: margin-left .28s ease;
        }

        /* Bouton réduire / agrandir */

        /* ==========================================
   BOUTON RÉTRACTABLE AU-DESSUS DU MENU
========================================== */

        .sidebar-collapse-wrapper {
            display: flex;
            justify-content: flex-end;
            padding: 0 8px 12px;
            margin-bottom: 8px;
            border-bottom: 1px solid rgba(125, 161, 220, .16);
        }

        .sidebar-collapse-btn {
            width: 34px;
            height: 34px;
            display: flex;
            align-items: center;
            justify-content: center;
            border: 1px solid rgba(255, 255, 255, .16);
            border-radius: 9px;
            background: rgba(255, 255, 255, .07);
            color: #dbeafe;
            cursor: pointer;
            transition: all .2s ease;
        }

        .sidebar-collapse-btn:hover {
            background: rgba(255, 201, 40, .16);
            border-color: #ffc928;
            color: #ffc928;
        }

        .sidebar-collapse-btn i {
            font-size: 17px;
        }

        /* Mode réduit */
        html.sidebar-collapsed body .sidebar-collapse-wrapper {
            justify-content: center;
            padding: 0 0 12px;
        }



        /* Préparer l'espace du bouton */

        .sidebar-header {
            position: relative;
            padding-right: 52px;
        }

        /* Mode réduit */

        html.sidebar-collapsed body .sidebar {
            width: 82px !important;
        }

        html.sidebar-collapsed body .content {
            margin-left: 82px !important;
        }

        /* Masquer les textes */

        html.sidebar-collapsed body .sidebar-title,
        html.sidebar-collapsed body .sidebar-menu .menu-section-title,
        html.sidebar-collapsed body .sidebar-menu>a span,
        html.sidebar-collapsed body .sidebar-menu>a .menu-arrow {
            display: none !important;
        }

        /* Centrer les icônes */

        html.sidebar-collapsed body .sidebar-header {
            justify-content: center;
            padding: 15px 8px;
        }



        html.sidebar-collapsed body .sidebar-menu {
            padding: 17px 9px;
        }

        html.sidebar-collapsed body .sidebar-menu>a,
        html.sidebar-collapsed body .sidebar-menu>a.sidebar-link {
            position: relative;
            justify-content: center;
            width: 100%;
            min-height: 46px;
            margin: 5px 0;
            padding: 10px 5px;
            gap: 0;
        }

        html.sidebar-collapsed body .sidebar-menu>a>i:first-child,
        html.sidebar-collapsed body .sidebar-menu>a.sidebar-link>i:first-child {
            width: auto;
            min-width: auto;
            margin: 0;
            font-size: 19px;
        }

        /* Masquer les sous-menus en mode réduit */

        html.sidebar-collapsed body .sidebar-menu .submenu {
            display: none !important;
        }

        /* Tooltip des rubriques */

        html.sidebar-collapsed body .sidebar-menu>a[title]::after {
            content: attr(title);
            position: absolute;
            left: calc(100% + 12px);
            top: 50%;
            transform: translateY(-50%) translateX(-5px);
            z-index: 3000;
            width: max-content;
            max-width: 230px;
            padding: 9px 12px;
            border: 1px solid rgba(255, 255, 255, .12);
            border-radius: 8px;
            background: #142644;
            color: #fff;
            font-size: 12px;
            font-weight: 600;
            white-space: normal;
            opacity: 0;
            visibility: hidden;
            pointer-events: none;
            box-shadow: 0 8px 22px rgba(0, 0, 0, .2);
            transition: .18s ease;
        }

        html.sidebar-collapsed body .sidebar-menu>a:hover::after {
            opacity: 1;
            visibility: visible;
            transform: translateY(-50%) translateX(0);
        }

        /* Icône active */

        html.sidebar-collapsed body .sidebar-menu>a.active {
            box-shadow: inset 0 0 0 1px rgba(255, 201, 40, .25);
        }

        /* Transition des éléments */

        .sidebar-menu>a,
        .sidebar-header .app-logo {
            transition: all .25s ease;
        }

        /* Petits écrans */

        @media (max-width: 480px) {
            html.sidebar-collapsed body .sidebar {
                width: 70px !important;
            }

            html.sidebar-collapsed body .content {
                margin-left: 70px !important;
            }

            html.sidebar-collapsed body .sidebar-menu {
                padding-left: 7px;
                padding-right: 7px;
            }
        }
    </style>
    <style id="edumanage-themes-dark-sidebar">
        /* Verrouillage de la sidebar toujours sombre */
        html body .sidebar {
            background: linear-gradient(165deg, #0b1933 0%, #061329 100%) !important;
            color: #e8efff !important;
            border-right: 1px solid rgba(125, 161, 220, 0.14) !important;
        }

        /* Sélecteur dans la topbar */
        /* =====================================================
   MENU APPARENCE - EDUMANAGE
===================================================== */

        .theme-dropdown {
            position: relative;
        }

        .theme-btn {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 9px;
            height: 42px;
            padding: 0 16px;
            border: 1px solid rgba(255, 255, 255, 0.22);
            border-radius: 12px;
            background: linear-gradient(135deg, #334155, #1e293b);
            color: #fff;
            font-size: 13px;
            font-weight: 600;
            transition: all .25s ease;
            box-shadow: 0 3px 10px rgba(0, 0, 0, .12);
        }

        .theme-btn:hover,
        .theme-btn:focus {
            background: linear-gradient(135deg, #475569, #334155);
            color: #fff;
            transform: translateY(-1px);
            box-shadow: 0 5px 14px rgba(0, 0, 0, .16);
        }

        .theme-btn i {
            font-size: 16px;
        }

        .theme-menu {
            min-width: 210px;
            padding: 7px;
            margin-top: 8px !important;
            border: 1px solid #e5eaf1;
            border-radius: 13px;
            background: #fff;
            box-shadow: 0 12px 30px rgba(15, 23, 42, .16);
            z-index: 2000;
        }

        .theme-menu .dropdown-item {
            display: flex;
            align-items: center;
            gap: 11px;
            padding: 10px 12px;
            margin: 2px 0;
            border-radius: 9px;
            font-size: 13px;
            font-weight: 500;
            color: #334155;
            transition: background .2s ease, color .2s ease;
        }

        .theme-menu .dropdown-item i {
            width: 18px;
            text-align: center;
            font-size: 16px;
        }

        .theme-menu .dropdown-item:hover {
            background: #edf3ff;
            color: #2563eb;
        }

        .theme-menu .dropdown-item.active-theme {
            background: #e8f0ff;
            color: #2563eb;
            font-weight: 700;
        }

        /* Adaptation du bouton dans le topbar sur petits écrans */
        @media (max-width: 768px) {
            .theme-btn {
                height: 38px;
                padding: 0 11px;
                font-size: 12px;
            }

            .theme-menu {
                min-width: 195px;
            }
        }

        .theme-select-wrap select {
            border: none;
            background: transparent;
            font-size: 12px;
            font-weight: 600;
            color: inherit;
            cursor: pointer;
            outline: none;
        }

        /* ==========================================
       1. MODE SOMBRE COMPLET (Contenu + Topbar)
    ========================================== */
        html[data-app-theme="dark"] body,
        html[data-app-theme="dark"] .content {
            background: #090e1a !important;
            color: #e2e8f0 !important;
        }

        html[data-app-theme="dark"] .topbar {
            background: rgba(13, 21, 38, 0.95) !important;
            border-bottom-color: #1e293b !important;
        }

        html[data-app-theme="dark"] .school-name,
        html[data-app-theme="dark"] .topbar h4,
        html[data-app-theme="dark"] .username {
            color: #f8fafc !important;
        }

        html[data-app-theme="dark"] .school-meta,
        html[data-app-theme="dark"] .topbar p {
            color: #94a3b8 !important;
        }

        html[data-app-theme="dark"] .user-box,
        html[data-app-theme="dark"] .theme-select-wrap {
            background: #162036 !important;
            border-color: #263554 !important;
            color: #f1f5f9 !important;
        }

        /* =====================================================
        CONSERVATION DE LA PHOTO DE FOND DU TOPBAR
        POUR TOUS LES THEMES EDUMANAGE
        ===================================================== */

        html[data-app-theme] .topbar.has-school-background {
            background-image:
                linear-gradient(90deg,
                    rgba(7, 20, 42, 0.78),
                    rgba(7, 20, 42, 0.48)),
                var(--topbar-bg-image) !important;

            background-size: cover !important;
            background-position: center !important;
            background-repeat: no-repeat !important;
        }

        /* Texte lisible sur la photo */
        html[data-app-theme] .topbar.has-school-background .school-name,
        html[data-app-theme] .topbar.has-school-background .school-meta {
            color: #ffffff !important;
            text-shadow: 0 1px 4px rgba(0, 0, 0, 0.65);
        }

        html[data-app-theme="dark"] .theme-select-wrap select option {
            background: #0f172a;
            color: #f8fafc;
        }

        html[data-app-theme="dark"] .content>.p-4 .card,
        html[data-app-theme="dark"] .content>.p-4 .modal-content {
            background-color: #111827 !important;
            color: #e2e8f0 !important;
            border-color: #1e293b !important;
        }

        html[data-app-theme="dark"] .content>.p-4 .table {
            color: #e2e8f0 !important;
            border-color: #1e293b !important;
        }

        html[data-app-theme="dark"] .content>.p-4 .form-control,
        html[data-app-theme="dark"] .content>.p-4 .form-select {
            background-color: #0f172a !important;
            color: #f8fafc !important;
            border-color: #334155 !important;
        }

        /* ==========================================
       2. ULTRA PRO (Glassmorphism & Royal Gold)
    ========================================== */
        html[data-app-theme="ultra-pro"] body,
        html[data-app-theme="ultra-pro"] .content {
            background: #eef3fa !important;
            background-image: radial-gradient(circle at 15% 0%, rgba(37, 99, 235, 0.07), transparent 45%) !important;
        }

        html[data-app-theme="ultra-pro"] .topbar {
            background: rgba(255, 255, 255, 0.85) !important;
            backdrop-filter: blur(14px);
            border-bottom-color: rgba(15, 23, 42, 0.08) !important;
        }

        html[data-app-theme="ultra-pro"] .user-box,
        html[data-app-theme="ultra-pro"] .theme-select-wrap {
            border-radius: 999px !important;
            border-color: rgba(37, 99, 235, 0.18) !important;
            box-shadow: 0 2px 8px rgba(15, 23, 42, 0.04);
        }

        html[data-app-theme="ultra-pro"] .avatar {
            border-color: #ffc928 !important;
        }

        html[data-app-theme="ultra-pro"] .content>.p-4 .card {
            border-radius: 14px !important;
            border-color: rgba(15, 23, 42, 0.07) !important;
            box-shadow: 0 6px 20px rgba(15, 23, 42, 0.05) !important;
        }

        /* ==========================================
       3. ÉMERAUDE DOUX (Contenu apaisant)
    ========================================== */
        html[data-app-theme="emerald"] body,
        html[data-app-theme="emerald"] .content {
            background: #f0f7f4 !important;
        }

        html[data-app-theme="emerald"] .topbar {
            background: rgba(255, 255, 255, 0.95) !important;
            border-bottom-color: #d1e7dd !important;
        }

        html[data-app-theme="emerald"] .sidebar-menu>a.active {
            background: linear-gradient(100deg, #059669, #047857) !important;
            box-shadow: inset 3px 0 0 #6ee7b7 !important;
        }

        /* ==========================================
       4. CRÈME PRESTIGE (Chaud & Académique)
    ========================================== */
        html[data-app-theme="warm"] body,
        html[data-app-theme="warm"] .content {
            background: #faf7f2 !important;
        }

        html[data-app-theme="warm"] .topbar {
            background: rgba(255, 253, 250, 0.96) !important;
            border-bottom-color: #e7e0d5 !important;
        }

        html[data-app-theme="warm"] .sidebar-menu>a.active {
            background: linear-gradient(100deg, #b45309, #92400e) !important;
            box-shadow: inset 3px 0 0 #fde68a !important;
        }


        /* =====================================================
   EDUMANAGE — TOPBAR PREMIUM SANS REDONDANCE
===================================================== */

        /* Structure générale */
        .topbar {
            min-height: 88px;
            padding: 13px 26px;
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 20px;
        }

        /* Conserver la photo de fond avec un voile élégant */
        .topbar.has-school-background {
            background-image:
                linear-gradient(100deg,
                    rgba(5, 17, 37, 0.88),
                    rgba(8, 27, 52, 0.70)),
                var(--topbar-bg-image) !important;

            background-size: cover !important;
            background-position: center !important;
            background-repeat: no-repeat !important;
        }

        /* Nouveau contexte à gauche */
        .topbar-context {
            display: flex;
            align-items: center;
            gap: 13px;
            min-width: 0;
            flex: 1 1 auto;
        }

        .topbar-context-icon {
            width: 46px;
            height: 46px;
            flex: 0 0 46px;

            display: flex;
            align-items: center;
            justify-content: center;

            color: #ffd45b;
            background: rgba(255, 255, 255, 0.12);

            border: 1px solid rgba(255, 212, 91, 0.45);
            border-radius: 14px;

            box-shadow: 0 5px 16px rgba(0, 0, 0, 0.18);
        }

        .topbar-context-icon i {
            font-size: 19px;
        }

        .topbar-context-text {
            display: flex;
            flex-direction: column;
            gap: 3px;
        }

        .topbar-context-label {
            color: #ffd45b;
            font-size: 9px;
            font-weight: 800;
            letter-spacing: 2px;
        }

        .topbar-context-text strong {
            color: #ffffff;
            font-size: 16px;
            font-weight: 800;
            line-height: 1.3;
        }

        .topbar-context-text small {
            color: rgba(255, 255, 255, 0.75);
            font-size: 10px;
        }

        /* Commandes à droite */
        .topbar-right {
            display: flex;
            align-items: center;
            justify-content: flex-end;
            gap: 11px;
            flex: 0 0 auto;
        }

        /* Apparence */
        .topbar .theme-btn {
            min-height: 43px;
            padding: 0 14px;

            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 8px;

            color: #ffffff !important;
            background: rgba(255, 255, 255, 0.12) !important;

            border: 1px solid rgba(255, 255, 255, 0.24) !important;
            border-radius: 12px;

            font-size: 11px;
            font-weight: 700;
        }

        .topbar .theme-btn i {
            color: #ffd45b;
            font-size: 16px;
        }

        /* Notifications */
        .topbar .notification-bell {
            width: 43px;
            height: 43px;

            display: flex;
            align-items: center;
            justify-content: center;

            color: #ffffff !important;
            background: rgba(255, 255, 255, 0.12) !important;

            border: 1px solid rgba(255, 255, 255, 0.24) !important;
            border-radius: 12px;

            font-size: 16px;
        }

        .topbar .notification-bell:hover,
        .topbar .theme-btn:hover {
            background: rgba(255, 255, 255, 0.22) !important;
            border-color: #ffd45b !important;
        }

        /* Profil */
        .topbar .user-box {
            min-height: 47px;
            padding: 5px 12px 5px 6px;

            display: flex;
            align-items: center;
            gap: 9px;

            background: rgba(9, 25, 49, 0.78);
            border: 1px solid rgba(255, 255, 255, 0.20);
            border-radius: 14px;
        }

        .topbar .avatar {
            width: 36px;
            height: 36px;
            flex: 0 0 36px;

            object-fit: cover;
            border: 2px solid #ffd45b;
            border-radius: 11px;
        }

        .topbar .username {
            max-width: 175px;
            color: #ffffff !important;

            font-size: 10px;
            font-weight: 700;

            overflow: hidden;
            white-space: nowrap;
            text-overflow: ellipsis;
        }

        /* Déconnexion */
        .topbar .logout-btn {
            min-height: 43px;
            padding: 0 13px;

            display: inline-flex;
            align-items: center;
            justify-content: center;

            color: #ffffff !important;
            background: rgba(160, 35, 48, 0.25) !important;

            border: 1px solid rgba(255, 140, 150, 0.45) !important;
            border-radius: 12px;

            font-size: 10px;
            font-weight: 800;
            text-decoration: none;
        }

        .topbar .logout-btn:hover {
            background: #c93646 !important;
            border-color: #ff8995 !important;
        }

        /* Tablette */
        @media (max-width: 1000px) {
            .topbar {
                padding: 12px 16px;
                gap: 12px;
            }

            .topbar-context-text small {
                display: none;
            }

            .topbar .username {
                max-width: 120px;
            }

            .topbar-right {
                gap: 7px;
            }
        }

        /* Mobile */
        @media (max-width: 700px) {
            .topbar {
                min-height: auto;
                flex-wrap: wrap;
                padding: 12px;
            }

            .topbar-context {
                width: 100%;
                flex: 1 1 100%;
            }

            .topbar-right {
                width: 100%;
                justify-content: flex-end;
                flex-wrap: wrap;
            }

            .topbar .username {
                max-width: 115px;
            }

            .topbar .logout-btn {
                padding: 0 9px;
            }
        }

        @media (max-width: 400px) {
            .topbar-context-text strong {
                font-size: 14px;
            }

            .topbar .theme-btn span {
                display: none;
            }

            .topbar .theme-btn {
                width: 43px;
                padding: 0;
            }
        }


/* =====================================================
   CORRECTION CONTRASTE TOPBAR SANS FOND PERSONNALISE
===================================================== */

/* Thèmes clairs : barre supérieure sans image */
html:not([data-app-theme="dark"]) body:not(.has-school-background) .topbar:not(.has-school-background),
html[data-app-theme="default"] .topbar:not(.has-school-background),
html[data-app-theme="ultra-pro"] .topbar:not(.has-school-background),
html[data-app-theme="emerald"] .topbar:not(.has-school-background),
html[data-app-theme="warm"] .topbar:not(.has-school-background) {
    background: #ffffff !important;
    background-image: none !important;
    border-bottom: 1px solid #e2e8f0 !important;
    box-shadow: 0 4px 16px rgba(15, 23, 42, 0.06);
}

html:not([data-app-theme="dark"]) .topbar:not(.has-school-background) .topbar-context-label,
html:not([data-app-theme="dark"]) .topbar:not(.has-school-background) .topbar-context-text strong,
html:not([data-app-theme="dark"]) .topbar:not(.has-school-background) .topbar-context-text small,
html:not([data-app-theme="dark"]) .topbar:not(.has-school-background) .username {
    color: #172b4d !important;
}

html:not([data-app-theme="dark"]) .topbar:not(.has-school-background) .topbar-context-icon {
    color: #1d4ed8 !important;
    background: #eff6ff !important;
    border-color: #bfdbfe !important;
    box-shadow: none !important;
}

html:not([data-app-theme="dark"]) .topbar:not(.has-school-background) .theme-btn,
html:not([data-app-theme="dark"]) .topbar:not(.has-school-background) .notification-bell {
    color: #1e293b !important;
    background: #f1f5f9 !important;
    border: 1px solid #cbd5e1 !important;
}

html:not([data-app-theme="dark"]) .topbar:not(.has-school-background) .theme-btn i {
    color: #b7791f !important;
}

html:not([data-app-theme="dark"]) .topbar:not(.has-school-background) .user-box {
    background: #f1f5f9 !important;
    border-color: #cbd5e1 !important;
}

html:not([data-app-theme="dark"]) .topbar:not(.has-school-background) .logout-btn {
    color: #b91c1c !important;
    background: #fef2f2 !important;
    border-color: #fecaca !important;
}

html:not([data-app-theme="dark"]) .topbar:not(.has-school-background) .logout-btn:hover {
    color: #ffffff !important;
    background: #c93646 !important;
}

/* Le mode sombre conserve son apparence */
html[data-app-theme="dark"] .topbar:not(.has-school-background) {
    background: linear-gradient(100deg, #0b1933, #142b4d) !important;
}

html[data-app-theme="dark"] .topbar:not(.has-school-background) .topbar-context-text strong,
html[data-app-theme="dark"] .topbar:not(.has-school-background) .username {
    color: #ffffff !important;
}

    </style>

<style id="edumanage-desktop-responsive">

/* =====================================================
   EDUMANAGE - OPTIMISATION RESPONSIVE ORDINATEUR
===================================================== */

@media screen and (min-width: 1001px) {

    :root {
        --em-sidebar-width: 270px;
        --em-sidebar-collapsed: 82px;
        --em-content-padding: 24px;
        --em-topbar-height: 76px;
        --em-topbar-padding: 22px;
    }

    html body .sidebar {
        width: var(--em-sidebar-width) !important;
        height: 100vh;
        height: 100dvh;
        box-sizing: border-box;
    }

    html body .content {
        margin-left: var(--em-sidebar-width) !important;
        width: calc(100% - var(--em-sidebar-width));
        max-width: calc(100% - var(--em-sidebar-width));
        min-width: 0;
        min-height: 100vh;
        box-sizing: border-box;
        transition: margin-left .28s ease,
                    width .28s ease,
                    max-width .28s ease;
    }

    /* Sidebar retractable */

    html.sidebar-collapsed body .sidebar {
        width: var(--em-sidebar-collapsed) !important;
    }

    html.sidebar-collapsed body .content {
        margin-left: var(--em-sidebar-collapsed) !important;
        width: calc(100% - var(--em-sidebar-collapsed));
        max-width: calc(100% - var(--em-sidebar-collapsed));
    }

    /* Zone principale */

    html body .content > .p-4 {
        width: 100%;
        max-width: 100%;
        min-width: 0;
        padding: var(--em-content-padding) !important;
        box-sizing: border-box;
    }

    .content > .p-4 > .container-fluid {
        width: 100%;
        max-width: 100%;
        min-width: 0;
    }

    .content > .p-4 > .container {
        max-width: 100%;
    }

    .content .row > * {
        min-width: 0;
    }

    /* Barre superieure */

    html body .content > .topbar {
        width: 100%;
        max-width: 100%;
        min-width: 0;
        min-height: var(--em-topbar-height) !important;
        height: auto;
        padding: 10px var(--em-topbar-padding) !important;
        gap: 12px !important;
        box-sizing: border-box;
        flex-wrap: wrap;
        align-items: center;
        overflow: visible;
    }

    .topbar > div:first-child {
        flex: 1 1 180px;
        min-width: 0;
    }

    .topbar .topbar-right {
        display: flex;
        align-items: center;
        justify-content: flex-end;
        flex-wrap: wrap;
        gap: 8px !important;
        min-width: 0;
        max-width: 100%;
    }

    .topbar .topbar-context-text {
        min-width: 0;
    }

    .topbar .topbar-context-text strong {
        display: block;
        font-size: 16px;
        line-height: 1.3;
        overflow-wrap: anywhere;
    }

    .topbar .topbar-context-text small {
        font-size: 11px;
    }

    .topbar .username {
        max-width: 135px;
        overflow: hidden;
        white-space: nowrap;
        text-overflow: ellipsis;
    }

    /* Menu vertical */

    .sidebar .sidebar-menu {
        flex: 1;
        min-height: 0;
        overflow-y: auto;
        overflow-x: hidden;
        scrollbar-width: thin;
    }

    /* Tableaux et composants */

    .content .table-responsive {
        width: 100%;
        max-width: 100%;
        min-width: 0;
        overflow-x: auto;
        -webkit-overflow-scrolling: touch;
    }

    .content .card,
    .content .card-body {
        min-width: 0;
        max-width: 100%;
    }

    .content img,
    .content canvas,
    .content video {
        max-width: 100%;
    }

    .content .form-control,
    .content .form-select {
        max-width: 100%;
        min-width: 0;
    }

    .content .modal-dialog {
        max-width: calc(100vw - 32px);
    }
}

/* =====================================================
   GRANDS ECRANS
===================================================== */

@media screen and (min-width: 1600px) {

    :root {
        --em-sidebar-width: 270px;
        --em-content-padding: 26px;
        --em-topbar-height: 78px;
    }
}

/* =====================================================
   ECRANS INTERMEDIAIRES
===================================================== */

@media screen and (min-width: 1441px) and (max-width: 1599px) {

    :root {
        --em-sidebar-width: 250px;
        --em-content-padding: 20px;
        --em-topbar-height: 72px;
    }
}

/* =====================================================
   PC PORTABLE - 1366 x 768
===================================================== */

@media screen and (min-width: 1281px) and (max-width: 1440px) {

    :root {
        --em-sidebar-width: 230px;
        --em-sidebar-collapsed: 72px;
        --em-content-padding: 16px;
        --em-topbar-height: 68px;
        --em-topbar-padding: 16px;
    }
}

/* =====================================================
   PC - 1280 x 1024 ET ECRANS PLUS ETROITS
===================================================== */

@media screen and (min-width: 1001px) and (max-width: 1280px) {

    :root {
        --em-sidebar-width: 220px;
        --em-sidebar-collapsed: 72px;
        --em-content-padding: 14px;
        --em-topbar-height: 68px;
        --em-topbar-padding: 14px;
    }

    .topbar .username {
        max-width: 105px;
    }

    .topbar .topbar-context-text strong {
        font-size: 14px;
    }

    .topbar .topbar-context-text small {
        font-size: 10px;
    }
}

/* =====================================================
   MENU COMPACT SUR LES ORDINATEURS
===================================================== */

@media screen and (min-width: 1001px) and (max-width: 1440px) {

    .sidebar .sidebar-header {
        padding: 13px 12px !important;
        gap: 10px;
    }

    .sidebar .sidebar-title {
        min-width: 0;
    }

    .sidebar .sidebar-title h3 {
        font-size: 17px !important;
        overflow-wrap: anywhere;
    }

    .sidebar .sidebar-menu {
        padding: 10px 9px 15px !important;
    }

    .sidebar .sidebar-menu > a,
    .sidebar .sidebar-menu > a.sidebar-link {
        padding: 10px 9px !important;
        font-size: 12px !important;
        min-height: 38px;
    }

    .sidebar .menu-section-title {
        font-size: 10px !important;
        margin-top: 10px;
        margin-bottom: 6px;
    }

    html.sidebar-collapsed body .sidebar-menu {
        padding-left: 7px !important;
        padding-right: 7px !important;
    }

    html.sidebar-collapsed body .sidebar-menu > a {
        justify-content: center;
        padding-left: 0 !important;
        padding-right: 0 !important;
    }
}

/* =====================================================
   ECRANS DE FAIBLE HAUTEUR
===================================================== */

@media screen and (min-width: 1001px) and (max-height: 800px) {

    .sidebar .sidebar-header {
        padding-top: 10px !important;
        padding-bottom: 10px !important;
    }

    .sidebar .sidebar-collapse-wrapper {
        padding-top: 4px !important;
        padding-bottom: 4px !important;
    }

    .sidebar .sidebar-menu {
        padding-top: 7px !important;
    }

    .sidebar .sidebar-menu > a,
    .sidebar .sidebar-menu > a.sidebar-link {
        padding-top: 8px !important;
        padding-bottom: 8px !important;
        min-height: 36px;
    }

    .notification-panel {
        max-height: min(490px, calc(100dvh - 110px));
    }
}

/* Respect des preferences d'accessibilite */

@media (prefers-reduced-motion: reduce) {

    .sidebar,
    .content {
        transition: none !important;
    }
}

</style>
<style id="edumanage-sidebar-professional">

/* SIDEBAR PREMIUM EDUMANAGE */

html body .sidebar {
    background: linear-gradient(
        165deg,
        #101e35 0%,
        #0b172c 45%,
        #071225 100%
    ) !important;

    border-right: 1px solid #26364e !important;
    box-shadow: 5px 0 25px rgba(5, 15, 35, .12);
    color: #e2eaf7 !important;
}

/* En-tete */

html body .sidebar .sidebar-header {
    min-height: 75px;
    padding: 16px 14px !important;
    gap: 12px;
    background: rgba(255, 255, 255, .025);
    border-bottom: 1px solid rgba(148, 163, 184, .13);
    box-sizing: border-box;
}

.sidebar .sidebar-header img {
    max-width: 43px;
    max-height: 43px;
    object-fit: contain;
    border-radius: 11px;
}

.sidebar .sidebar-title {
    min-width: 0;
}

html body .sidebar .sidebar-title h3 {
    color: #ffffff !important;
    font-size: 18px !important;
    font-weight: 800;
    letter-spacing: -.5px;
    margin-bottom: 4px;
}

.sidebar .sidebar-title p,
.sidebar .sidebar-title small {
    color: #9aacc7 !important;
    font-size: 10px;
    letter-spacing: .5px;
}

/* Navigation */

html body .sidebar .sidebar-menu {
    padding: 12px 10px 18px !important;
    scrollbar-width: thin;
    scrollbar-color: #304766 transparent;
}

.sidebar .sidebar-menu::-webkit-scrollbar {
    width: 4px;
}

.sidebar .sidebar-menu::-webkit-scrollbar-thumb {
    background: #304766;
    border-radius: 10px;
}

/* Titres des sections */

html body .sidebar .menu-section-title {
    color: #8da1bf !important;
    font-size: 9px !important;
    font-weight: 800;
    letter-spacing: 1.2px;
    text-transform: uppercase;
    padding: 8px 10px 5px;
    margin-top: 12px;
    margin-bottom: 5px;
}

/* Liens principaux */

html body .sidebar .sidebar-menu > a,
html body .sidebar .sidebar-menu > a.sidebar-link {
    position: relative;
    display: flex;
    align-items: center;
    gap: 11px;
    min-height: 40px;
    padding: 10px 11px !important;
    margin: 3px 0;
    border: 1px solid transparent;
    border-radius: 9px !important;
    color: #c8d6ea !important;
    background: transparent;
    font-size: 12px !important;
    font-weight: 600;
    text-decoration: none;
    box-sizing: border-box;
    transition:
        background .18s ease,
        color .18s ease,
        border-color .18s ease;
}

.sidebar .sidebar-menu > a > span {
    min-width: 0;
    overflow-wrap: anywhere;
}

html body .sidebar .sidebar-menu > a > i {
    color: #9db3d2 !important;
    font-size: 17px;
    width: 23px;
    flex-shrink: 0;
    text-align: center;
}

/* Survol */

html body .sidebar .sidebar-menu > a:hover {
    color: #ffffff !important;
    background: rgba(93, 130, 185, .13) !important;
    border-color: rgba(148, 163, 184, .08);
}

html body .sidebar .sidebar-menu > a:hover > i {
    color: #f4ca68 !important;
}

/* Menu actif */

html body .sidebar .sidebar-menu > a.active {
    color: #ffffff !important;
    background: linear-gradient(
        100deg,
        #243d60,
        #192d49
    ) !important;

    border-color: rgba(234, 191, 88, .13);
    box-shadow: inset 3px 0 0 #eabf58 !important;
    font-weight: 700;
}

html body .sidebar .sidebar-menu > a.active > i {
    color: #f4ca68 !important;
}

.sidebar .sidebar-menu .menu-arrow {
    margin-left: auto;
    font-size: 10px !important;
    opacity: .65;
}

/* Sous-menus */

html body .sidebar .submenu {
    margin: 5px 0 8px 20px;
    padding: 3px 0 3px 9px;
    border-left: 1px solid #354a67;
}

html body .sidebar .submenu a {
    display: flex;
    align-items: center;
    gap: 8px;
    padding: 9px 10px;
    margin: 2px 0;
    color: #aebfd7 !important;
    font-size: 11.5px;
    border-radius: 7px;
    text-decoration: none;
}

html body .sidebar .submenu a:hover,
html body .sidebar .submenu a.active {
    color: #f4ca68 !important;
    background: rgba(234, 191, 88, .08) !important;
}

/* Bouton de reduction */

html body .sidebar .sidebar-collapse-wrapper {
    padding: 8px 12px;
}

.sidebar .sidebar-collapse-wrapper button {
    min-height: 32px;
    border: 1px solid #304766 !important;
    border-radius: 8px !important;
    background: #172a46 !important;
    color: #c8d6ea !important;
}

.sidebar .sidebar-collapse-wrapper button:hover {
    color: #f4ca68 !important;
    border-color: #b39450 !important;
}

/* Navigation clavier */

.sidebar a:focus-visible,
.sidebar button:focus-visible {
    outline: 2px solid #f4ca68;
    outline-offset: 2px;
}

/* Mode retracte */

html.sidebar-collapsed body .sidebar .sidebar-header {
    justify-content: center;
    padding: 12px 5px !important;
}

html.sidebar-collapsed body .sidebar .sidebar-menu {
    padding: 10px 7px !important;
}

html.sidebar-collapsed body .sidebar .sidebar-menu > a {
    justify-content: center;
    padding: 11px 0 !important;
    gap: 0;
    min-height: 43px;
}

html.sidebar-collapsed body .sidebar .sidebar-menu > a > i {
    width: auto;
    font-size: 19px;
    margin: 0 !important;
}

html.sidebar-collapsed body .sidebar .sidebar-collapse-wrapper {
    justify-content: center;
    padding: 8px 5px;
}

/* Optimisation PC portable */

@media screen and (min-width: 1001px) and (max-height: 800px) {

    html body .sidebar .sidebar-header {
        min-height: 65px;
        padding-top: 10px !important;
        padding-bottom: 10px !important;
    }

    html body .sidebar .sidebar-menu {
        padding-top: 6px !important;
    }

    html body .sidebar .sidebar-menu > a {
        min-height: 35px;
        padding-top: 8px !important;
        padding-bottom: 8px !important;
        margin: 2px 0;
    }

    html body .sidebar .menu-section-title {
        margin-top: 7px;
        margin-bottom: 3px;
        padding-top: 5px;
    }
}

@media (prefers-reduced-motion: reduce) {
    .sidebar,
    .sidebar a {
        transition: none !important;
    }
}

</style>
<style id="edumanage-responsive-v1">

/* ==========================================
   EDUMANAGE - RESPONSIVE MOBILE ET TABLETTE
========================================== */

html,
body {
    max-width: 100%;
}

.content,
.content-main,
.content > .p-4 {
    min-width: 0;
}

.edm-mobile-toggle,
.edm-mobile-overlay,
.edm-mobile-close {
    display: none;
}

[hidden] {
    display: none !important;
}

.content-main img,
.content-main video {
    max-width: 100%;
}

.table-responsive {
    max-width: 100%;
    overflow-x: auto;
    -webkit-overflow-scrolling: touch;
}

/* TABLETTES ET TELEPHONES */

@media (max-width: 1024px) {

    html body .sidebar,
    html.sidebar-collapsed body .sidebar {
        position: fixed !important;
        top: 0;
        left: 0;
        bottom: 0;
        width: 280px !important;
        max-width: 85vw;
        height: 100vh;
        height: 100dvh;
        z-index: 1040 !important;
        transform: translateX(-105%);
        visibility: hidden;
        transition: transform .25s ease,
                    visibility .25s ease !important;
        padding-top: env(safe-area-inset-top, 0px);
        padding-bottom: env(safe-area-inset-bottom, 0px);
    }

    html.edm-mobile-open body .sidebar {
        transform: translateX(0);
        visibility: visible;
    }

    html body .content,
    html.sidebar-collapsed body .content {
        margin-left: 0 !important;
        width: 100% !important;
        max-width: 100%;
        min-height: 100vh;
        min-height: 100dvh;
    }

    html.edm-mobile-open body {
        overflow: hidden;
    }

    .edm-mobile-overlay {
        position: fixed;
        inset: 0;
        z-index: 1035;
        background: rgba(2, 8, 23, .65);
        backdrop-filter: blur(3px);
    }

    html.edm-mobile-open .edm-mobile-overlay {
        display: block;
    }

    .edm-mobile-toggle {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        flex: 0 0 44px;
        width: 44px;
        height: 44px;
        border: 1px solid #cbd5e1;
        border-radius: 12px;
        background: #eff6ff;
        color: #174b91;
        font-size: 24px;
        cursor: pointer;
    }

    html[data-app-theme="dark"] .edm-mobile-toggle,
    .topbar.has-school-background .edm-mobile-toggle {
        background: #162036;
        border-color: #334155;
        color: #ffffff;
    }

    html[data-app-theme="emerald"] .edm-mobile-toggle {
        background: #d1fae5;
        border-color: #a7f3d0;
        color: #047857;
    }

    html[data-app-theme="warm"] .edm-mobile-toggle {
        background: #ffedd5;
        border-color: #fed7aa;
        color: #92400e;
    }

    .edm-mobile-close {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        position: absolute;
        right: 10px;
        top: 18px;
        width: 40px;
        height: 40px;
        border: 1px solid #475569;
        border-radius: 10px;
        background: #172a46;
        color: #ffffff;
        font-size: 22px;
        cursor: pointer;
    }

    html body .sidebar .sidebar-collapse-wrapper {
        display: none !important;
    }

    html body .sidebar .sidebar-header {
        position: relative;
        padding-right: 58px !important;
    }

    .sidebar-menu {
        overscroll-behavior: contain;
        -webkit-overflow-scrolling: touch;
    }

    html body .sidebar .sidebar-menu > a,
    html body .sidebar .submenu a {
        min-height: 44px;
        font-size: 13px;
    }

    html body .topbar {
        display: flex !important;
        flex-direction: row !important;
        flex-wrap: wrap;
        align-items: center !important;
        justify-content: space-between;
        gap: 10px !important;
        min-height: 68px !important;
        padding: 12px !important;
        padding-top: calc(12px + env(safe-area-inset-top, 0px)) !important;
    }

    .edm-mobile-context {
        flex: 1 1 150px;
        min-width: 0;
        overflow-wrap: anywhere;
    }

    html body .topbar-right {
        flex: 1 1 auto !important;
        width: auto !important;
        max-width: 100%;
        min-width: 0;
        flex-wrap: wrap !important;
        justify-content: flex-end;
        gap: 8px !important;
    }

    .topbar-context-text {
        min-width: 0;
    }

    .topbar-context-text strong {
        font-size: 14px !important;
    }

    .topbar-context-text small,
    .school-meta {
        font-size: 11px !important;
        overflow-wrap: anywhere;
    }

    html body .content > .p-4 {
        padding: 16px !important;
    }

    .content-main {
        background-attachment: scroll !important;
    }

    .topbar .theme-btn,
    .topbar .notification-bell,
    .topbar .logout-btn {
        min-height: 44px !important;
        min-width: 44px;
    }

    .notification-panel {
        max-width: calc(100vw - 24px) !important;
        max-height: 70vh;
        max-height: 70dvh;
        overflow-y: auto;
    }

    .modal-dialog {
        max-width: calc(100% - 24px);
        margin-left: auto;
        margin-right: auto;
    }
}

/* TELEPHONES */

@media (max-width: 767.98px) {

    html body .content > .p-4 {
        padding: 10px !important;
        padding-bottom: calc(16px + env(safe-area-inset-bottom, 0px)) !important;
    }

    html body .topbar-right {
        flex: 1 1 100% !important;
        justify-content: flex-end;
    }

    .topbar-context-label {
        font-size: 9px !important;
        letter-spacing: .7px !important;
    }

    .topbar .theme-btn {
        padding: 0 10px !important;
    }

    .topbar .theme-btn > span,
    #installPwaButton > span {
        display: none !important;
    }

    .topbar .theme-btn i {
        font-size: 17px !important;
    }

    .topbar .user-box {
        min-width: 0;
        max-width: 100%;
        padding: 5px 8px !important;
    }

    .topbar .avatar {
        width: 34px !important;
        height: 34px !important;
    }

    .topbar .username {
        font-size: 11px !important;
        overflow-wrap: anywhere;
    }

    .topbar .logout-btn {
        padding: 8px !important;
        font-size: 11px !important;
    }

    .notification-panel {
        position: absolute !important;
        top: calc(100% + 10px) !important;
        right: 0;
        width: 340px;
        max-width: calc(100vw - 24px) !important;
    }

    .notification-list {
        max-height: 45vh;
        max-height: 45dvh;
    }

    .theme-menu {
        max-width: calc(100vw - 24px);
    }

    /* Eviter le zoom automatique de Safari iPhone */

    input:not([type="checkbox"]):not([type="radio"]),
    select,
    textarea {
        font-size: 16px !important;
    }

    .modal-dialog {
        margin-top: 12px;
        margin-bottom: 12px;
    }

    .modal-body {
        min-width: 0;
    }

    .modal-footer {
        flex-wrap: wrap;
    }
}

@media (prefers-reduced-motion: reduce) {
    html body .sidebar,
    .edm-mobile-overlay {
        transition: none !important;
    }
}

</style>

<style id="edumanage-notification-mobile">

@media (max-width: 1024px) {

    html body .notification-panel {
        position: fixed !important;
        top: 25vh !important;
        left: 12px !important;
        right: 12px !important;
        bottom: auto !important;

        width: auto !important;
        min-width: 0 !important;
        max-width: 480px !important;

        margin-left: auto !important;
        margin-right: auto !important;

        transform: none !important;

        max-height: 65vh !important;
        max-height: 65dvh !important;

        overflow-y: auto !important;
        overflow-x: hidden !important;

        border-radius: 16px !important;
        z-index: 1050 !important;

        box-shadow: 0 15px 45px rgba(0, 0, 0, .25);
    }

    .notification-panel .notification-header {
        flex-wrap: wrap;
        gap: 8px;
        padding: 14px !important;
    }

    .notification-panel .notification-list {
        max-height: 45vh !important;
        overflow-y: auto !important;
        overscroll-behavior: contain;
        -webkit-overflow-scrolling: touch;
    }

    .notification-panel .notification-content {
        min-width: 0;
        overflow-wrap: anywhere;
    }

    .notification-panel .notification-item {
        min-width: 0;
        max-width: 100%;
    }

    .notification-panel .notification-footer {
        padding: 12px !important;
    }
}

</style>

</head>

<body>

    <div class="sidebar">

        <!-- HEADER FIXE -->

        <div class="sidebar-header">


            @if (isset($ecole) && $ecole && !empty($ecole->logo_url))
                <img src="{{ $ecole->logo_url }}" alt="Logo de l'école" class="app-logo"
                    onerror="this.onerror=null; this.src='{{ asset('images/Logo%20Edumanage_apprentissage.jpeg') }}';">
            @else
                <img src="{{ asset('images/Logo%20Edumanage_apprentissage.jpeg') }}" alt="Logo EduManage"
                    class="app-logo">
            @endif


            <div class="sidebar-title">
                @if (auth()->user()->hasRole('Super Administrateur SaaS'))
                    <h3>EduManage SaaS</h3>
                    <span>Administration centrale</span>
                @elseif (isset($ecole) && $ecole && $ecole->nom_ecole)
                    <h3>{{ $ecole->nom_ecole }}</h3>
                    <span>ERP Scolaire</span>
                @else
                    <h3>EduManage</h3>
                    <span>Gestion scolaire</span>
                @endif
            </div>

        </div>


        <!-- MENUS SCROLLABLES -->

        <div class="sidebar-menu">

            <!-- BOUTON RÉDUIRE / AGRANDIR LE MENU -->
            <div class="sidebar-collapse-wrapper">
                <button type="button" class="sidebar-collapse-btn" id="sidebarCollapseBtn" aria-label="Réduire le menu"
                    title="Réduire le menu">
                    <i class="bi bi-layout-sidebar-inset"></i>
                </button>
            </div>

            @if (auth()->user()->hasRole('Super Administrateur SaaS'))
                {{-- MENU SUPER ADMINISTRATEUR SAAS --}}

                <div class="menu-section-title">
                    <i class="bi bi-shield-lock-fill"></i>
                    ADMINISTRATION CENTRALE
                </div>

                <a href="{{ route('super-admin.dashboard') }}"
                    class="sidebar-link {{ request()->routeIs('super-admin.dashboard') ? 'active' : '' }}">
                    <i class="bi bi-speedometer2"></i>
                    <span>Tableau de bord SaaS</span>
                </a>

                <a href="{{ route('super-admin.ecoles.index') }}"
                    class="sidebar-link {{ request()->routeIs('super-admin.ecoles.*') ? 'active' : '' }}">
                    <i class="bi bi-buildings"></i>
                    <span>Gestion des établissements</span>
                </a>

                <div class="menu-section-title">
                    <i class="bi bi-graph-up-arrow"></i>
                    GESTION SAAS
                </div>

                <a href="javascript:void(0)" class="sidebar-link disabled" title="Module à développer">
                    <i class="bi bi-people"></i>
                    <span>Administrateurs</span>
                    <small class="ms-auto">À venir</small>
                </a>

                <a href="javascript:void(0)" class="sidebar-link disabled" title="Module à développer">
                    <i class="bi bi-credit-card"></i>
                    <span>Abonnements</span>
                    <small class="ms-auto">À venir</small>
                </a>

                <a href="javascript:void(0)" class="sidebar-link disabled" title="Module à développer">
                    <i class="bi bi-wallet2"></i>
                    <span>Paiements SaaS</span>
                    <small class="ms-auto">À venir</small>
                </a>

                <a href="javascript:void(0)" class="sidebar-link disabled" title="Module à développer">
                    <i class="bi bi-bar-chart-line"></i>
                    <span>Statistiques</span>
                    <small class="ms-auto">À venir</small>
                </a>

                <div class="menu-section-title">
                    <i class="bi bi-gear-fill"></i>
                    CONFIGURATION
                </div>

                <a href="javascript:void(0)" class="sidebar-link disabled" title="Module à développer">
                    <i class="bi bi-sliders"></i>
                    <span>Paramètres SaaS</span>
                    <small class="ms-auto">À venir</small>
                </a>
            @else
                {{-- MENU PRINCIPAL : MASQUÉ POUR LES ÉLÈVES --}}
                @php
                    $estAdministrateurEcole = auth()->user()->role === 'administrateur';
                    $peutVoir = fn($permission) => $estAdministrateurEcole || auth()->user()->aPermission($permission);
                @endphp
                @unless (auth()->user()->hasRole('eleve'))
                    <div class="menu-section-title">ESPACE PRINCIPAL</div>

                    <a href="{{ auth()->user()->parentEleve ? route('parent.dashboard') : route('dashboard') }}"
                        class="sidebar-link {{ request()->routeIs('dashboard', 'parent.dashboard') ? 'active' : '' }}">
                        <i class="bi bi-grid"></i>
                        <span>Tableau de bord</span>
                    </a>
                @endunless
            @endif

            {{-- MENU RESERVE A L'ESPACE PARENT --}}
            @if (auth()->user()->parentEleve)
                <div class="menu-section-title">
                    ESPACE PARENT
                </div>

                <a href="{{ route('parent.enfants') }}"
                    class="sidebar-link {{ request()->routeIs('parent.enfants') ? 'active' : '' }}">
                    <i class="bi bi-people"></i>
                    <span>Mes enfants</span>
                </a>

                <a href="{{ route('parent.emploi-temps') }}"
                    class="sidebar-link {{ request()->routeIs('parent.emploi-temps') ? 'active' : '' }}">
                    <i class="bi bi-calendar-week"></i>
                    <span>Emploi du temps</span>
                </a>

                <a href="{{ route('parent.notes.index') }}"
                    class="sidebar-link {{ request()->routeIs('parent.notes.*') ? 'active' : '' }}">
                    <i class="bi bi-journal-check"></i>
                    <span>Notes et bulletins</span>
                </a>

                <a href="{{ route('parent.frais') }}"
                    class="sidebar-link {{ request()->routeIs('parent.frais') ? 'active' : '' }}">
                    <i class="bi bi-wallet2"></i>
                    <span>Frais et écolages</span>
                </a>

                <a href="{{ route('parent.paiements.historique') }}"
                    class="sidebar-link {{ request()->routeIs('parent.paiements.*') ? 'active' : '' }}">
                    <i class="bi bi-receipt"></i>
                    <span>Historique des paiements</span>
                </a>

                <a href="{{ route('parent.annonces.index') }}"
                    class="sidebar-link {{ request()->routeIs('parent.annonces.*') ? 'active' : '' }}">
                    <i class="bi bi-megaphone"></i>
                    <span>Annonces</span>
                </a>

                <a href="{{ route('parent.messagerie.index') }}"
                    class="sidebar-link {{ request()->routeIs('parent.messagerie.*') ? 'active' : '' }}">
                    <i class="bi bi-chat-dots"></i>
                    <span>Messagerie</span>
                </a>

                <a href="{{ route('parent.activites.index') }}"
                    class="sidebar-link {{ request()->routeIs('parent.activites.*') ? 'active' : '' }}">
                    <i class="bi bi-trophy"></i>
                    <span>Activités parascolaires</span>
                </a>
            @endif
            {{-- FIN MENU PARENT --}}

            {{-- MENU RESERVE A L'ESPACE ELEVE --}}
            @if (auth()->user()->hasRole('eleve'))
                <div class="menu-section-title">ESPACE ÉLÈVE</div>

                <a href="{{ route('eleve.dashboard') }}"
                    class="sidebar-link {{ request()->routeIs('eleve.dashboard') ? 'active' : '' }}">
                    <i class="bi bi-grid"></i>
                    <span>Tableau de bord</span>
                </a>

                <a href="{{ route('eleve.notes') }}"
                    class="sidebar-link {{ request()->routeIs('eleve.notes') ? 'active' : '' }}">
                    <i class="bi bi-journal-check"></i>
                    <span>Mes notes</span>
                </a>

                <a href="{{ route('eleve.bulletins.index') }}"
                    class="sidebar-link {{ request()->routeIs('eleve.bulletins.*') ? 'active' : '' }}">
                    <i class="bi bi-file-earmark-text"></i>
                    <span>Mes bulletins</span>
                </a>


                <a href="{{ route('eleve.bibliotheque') }}"
                    class="sidebar-link {{ request()->routeIs('eleve.bibliotheque') ? 'active' : '' }}">
                    <i class="bi bi-book-half"></i>
                    <span>Catalogue bibliothèque</span>
                </a>

                <a href="{{ route('eleve.bibliotheque.emprunts') }}"
                    class="sidebar-link {{ request()->routeIs('eleve.bibliotheque.emprunts') ? 'active' : '' }}">
                    <i class="bi bi-journal-arrow-up"></i>
                    <span>Mes emprunts</span>
                </a>
            @endif

            @unless (auth()->user()->hasRole('eleve'))
                @if (auth()->user()->aPermission('eleves.voir'))
                    <a href="#" class="sidebar-link menu-toggle" data-target="eleve">
                        <i class="bi bi-people"></i>
                        <span>Élèves</span>
                        <i class="bi bi-chevron-right menu-arrow"></i>
                    </a>
                    <div id="eleve" class="submenu">

                        <a href="{{ route('eleves.index') }}">Liste des élèves</a>
                    </div>
                @endif

                @if (auth()->user()->aPermission('inscriptions.voir'))
                    <a href="#" class="sidebar-link menu-toggle" data-target="inscriptions">
                        <i class="bi bi-file-earmark-text"></i>
                        <span>Inscriptions</span>
                        <i class="bi bi-chevron-right menu-arrow"></i>
                    </a>
                    <div id="inscriptions" class="submenu">

                        <a href="{{ route('inscriptions.index') }}">
                            <i class="bi bi-list-ul"></i>
                            Liste des inscriptions
                        </a>

                    </div>
                @endif

                @if (auth()->user()->aPermission('classes.voir'))
                    <a href="#" class="sidebar-link menu-toggle" data-target="classe">
                        <i class="bi bi-mortarboard"></i>
                        <span>Classes et niveaux</span>
                        <i class="bi bi-chevron-right menu-arrow"></i>
                    </a>
                    <div id="classe" class="submenu">

                        <a href="{{ route('classes.index') }}">Liste des classes</a>
                    </div>
                @endif

                @if (auth()->user()->aPermission('matieres.voir'))
                    <a href="#" class="sidebar-link menu-toggle" data-target="matiere">
                        <i class="bi bi-book"></i>
                        <span>Matières et programmes</span>
                        <i class="bi bi-chevron-right menu-arrow"></i>
                    </a>
                    <div id="matiere" class="submenu">

                        <a href="{{ route('matieres.index') }}">Liste des matières</a>
                        <a href="{{ route('coefficients.index') }}">Coefficients</a>
                    </div>
                @endif

                @if (auth()->user()->aPermission('enseignants.voir'))
                    <a href="#" class="sidebar-link menu-toggle" data-target="enseignant">
                        <i class="bi bi-person"></i>
                        <span>Enseignants</span>
                        <i class="bi bi-chevron-right menu-arrow"></i>
                    </a>
                    <div id="enseignant" class="submenu">

                        <a href="{{ route('enseignants.index') }}">Liste des enseignants</a>
                    </div>
                @endif

                @if (auth()->user()->aPermission('salles.voir') || auth()->id() === 1)
                    <a href="{{ route('salles.index') }}"
                        class="sidebar-link {{ request()->routeIs('salles.*') ? 'active' : '' }}" title="Salles">
                        <i class="bi bi-door-open"></i>
                        <span>Salles</span>
                    </a>
                @endif

                @if (auth()->user()->aPermission('emploi_temps.voir'))
                    <a href="#" class="sidebar-link menu-toggle" data-target="emploi">
                        <i class="bi bi-calendar-week"></i>
                        <span>Emploi du temps</span>
                        <i class="bi bi-chevron-right menu-arrow"></i>
                    </a>
                    <div id="emploi" class="submenu">

                        <a href="{{ route('emplois-temps.index') }}">Liste</a>
                    </div>
                @endif

                @if (!auth()->user()->parentEleve && !auth()->user()->eleve && !auth()->user()->hasRole('Parent')
                    && !auth()->user()->ecole?->isDemo()
                    && (auth()->user()->aPermission('presences.voir')
                        || auth()->user()->aPermission('presences.imprimer')
                        || auth()->user()->aPermission('presences.creer')
                        || auth()->user()->aPermission('presences.modifier')
                        || auth()->user()->aPermission('presences.supprimer')
                        || auth()->user()->aPermission('presences.rapports')))
                    <a href="#" class="sidebar-link menu-toggle" data-target="presences-menu">
                        <i class="bi bi-clipboard-check"></i>
                        <span>Présences</span>
                        <i class="bi bi-chevron-right menu-arrow"></i>
                    </a>
                    <div id="presences-menu" class="submenu">
                        <a href="{{ route('presences.index') }}" class="{{ request()->routeIs('presences.index', 'presences.imprimer', 'presences.saisie', 'presences.show') ? 'active' : '' }}">Fiches et saisie</a>
                        @if (auth()->user()->aPermission('presences.rapports'))
                            <a href="{{ route('presences.rapports') }}" class="{{ request()->routeIs('presences.rapports') ? 'active' : '' }}">Rapports des présences</a>
                        @endif
                    </div>
                @endif

                @if (auth()->user()->aPermission('notes.voir') || auth()->user()->aPermission('bulletins.voir'))
                    <a href="#" class="sidebar-link menu-toggle" data-target="bulletin">
                        <i class="bi bi-journal-check"></i>
                        <span>Notes et bulletins</span>
                        <i class="bi bi-chevron-right menu-arrow"></i>
                    </a>
                    <div id="bulletin" class="submenu">
                        <a href="{{ route('bulletin.saisie') }}">Saisie des notes</a>
                        <a href="{{ route('bulletin.generer') }}">Générer les bulletins</a>
                    </div>
                @endif

                @if (auth()->user()->aPermission('pointage.voir'))
                    <a href="{{ route('config.pointage') }}" class="sidebar-link">
                        <i class="bi bi-calendar-check"></i>
                        <span>Pointage</span>
                    </a>
                @endif


                @if (auth()->user()->aPermission('frais.dashboard') ||
                        auth()->user()->aPermission('frais.types_voir') ||
                        auth()->user()->aPermission('frais.tarifs_voir') ||
                        auth()->user()->aPermission('frais.tarifs_gerer') ||
                        auth()->user()->aPermission('frais.situations_voir') ||
                        auth()->user()->aPermission('frais.encaisser') ||
                        auth()->user()->aPermission('frais.paiements_voir') ||
                        auth()->user()->aPermission('frais.recus_voir') ||
                        auth()->user()->aPermission('frais.rapports_voir'))
                    <a href="#" class="sidebar-link menu-toggle" data-target="finances">
                        <i class="bi bi-wallet2"></i>
                        <span>Frais et écolages</span>
                        <i class="bi bi-chevron-right menu-arrow"></i>
                    </a>

                    <div id="finances" class="submenu">

                        @if (auth()->user()->aPermission('frais.dashboard'))
                            <a href="{{ route('frais.dashboard') }}">
                                <i class="bi bi-speedometer2"></i>
                                Tableau de bord financier
                            </a>
                        @endif

                        @if (auth()->user()->aPermission('frais.types_voir'))
                            <a href="{{ route('frais.types.index') }}">
                                <i class="bi bi-tags"></i>
                                Types de frais
                            </a>
                        @endif

                        @if (auth()->user()->aPermission('frais.tarifs_voir'))
                            <a href="{{ route('frais.tarifs.index') }}">
                                <i class="bi bi-cash-stack"></i>
                                Tarifs scolaires
                            </a>
                        @endif

                        @if (auth()->user()->aPermission('frais.tarifs_gerer'))
                            <a href="{{ route('frais.generation.index') }}">
                                <i class="bi bi-calendar2-check"></i>
                                Génération des frais mensuels
                            </a>
                        @endif

                        @if (auth()->user()->aPermission('frais.situations_voir'))
                            <a href="{{ route('frais.situations.index') }}">
                                <i class="bi bi-person-lines-fill"></i>
                                Situations financières
                            </a>
                        @endif

                        @if (auth()->user()->aPermission('frais.encaisser'))
                            <a href="{{ route('frais.paiements.create') }}">
                                <i class="bi bi-cash-coin"></i>
                                Nouvel encaissement
                            </a>
                        @endif

                        @if (auth()->user()->aPermission('frais.paiements_voir'))
                            <a href="{{ route('frais.paiements.index') }}">
                                <i class="bi bi-receipt"></i>
                                Liste des paiements
                            </a>
                        @endif

                        @if (auth()->user()->aPermission('frais.recus_voir'))
                            <a href="{{ route('frais.recus.index') }}">
                                <i class="bi bi-file-earmark-text"></i>
                                Reçus de paiement
                            </a>
                        @endif

                        @if (auth()->user()->aPermission('frais.rapports_voir'))
                            <a href="{{ route('frais.rapports.index') }}">
                                <i class="bi bi-bar-chart-line"></i>
                                Rapports financiers
                            </a>
                        @endif
                        <!-- <a href="{{ route('config.mode.paiement') }}">Modes de paiement</a> -->

                    </div>
                @endif

                @if (auth()->check() &&
                        (auth()->id() === 1 ||
                            auth()->user()->aPermission('parents.voir') ||
                            auth()->user()->aPermission('annonces.voir')))
                    <a href="#" class="sidebar-link menu-toggle" data-target="communication">
                        <i class="bi bi-megaphone"></i>
                        <span>Annonces et communication</span>
                        <i class="bi bi-chevron-right menu-arrow"></i>
                    </a>

                    <div id="communication" class="submenu">

                        @if (auth()->user()->aPermission('parents.voir'))
                            <a href="{{ route('parents.index') }}">
                                <i class="bi bi-people"></i>
                                Parents
                            </a>
                        @endif

                        @if (auth()->user()->aPermission('annonces.voir'))
                            <a href="{{ route('annonces.index') }}">
                                <i class="bi bi-megaphone"></i>
                                Annonce
                            </a>
                        @endif

                        @if (auth()->user()->aPermission('messagerie_parents.voir'))
                            <a href="{{ route('admin.messagerie.index') }}"
                                class="{{ request()->routeIs('admin.messagerie.*') ? 'active' : '' }}">
                                <i class="bi bi-chat-dots"></i>
                                Messagerie des parents
                            </a>
                        @endif

                    </div>
                @endif

                @if (auth()->check() && (auth()->user()->aPermission('bibliotheque.voir') || auth()->user()->aPermission('bibliotheque.livres_voir')))
                    <a href="#" class="sidebar-link menu-toggle" data-target="livre">
                        <i class="bi bi-journal-bookmark"></i>
                        <span>Bibliothèque</span>
                        <i class="bi bi-chevron-right menu-arrow"></i>
                    </a>

                    <div id="livre" class="submenu">

                        @if (auth()->user()->aPermission('bibliotheque.voir') || auth()->user()->aPermission('bibliotheque.livres_voir'))
                            <a href="{{ route('livres.index') }}"
                                class="{{ request()->routeIs('livres.*', 'categories-livres.*', 'biblio.index') ? 'active' : '' }}">
                                <i class="bi bi-book"></i>
                                Catalogue des livres
                            </a>
                        @endif

                        @if (auth()->user()->aPermission('bibliotheque.voir'))
                            <a href="{{ route('biblio.emprunt') }}"
                                class="{{ request()->routeIs('biblio.emprunt*') ? 'active' : '' }}">
                                <i class="bi bi-arrow-left-right"></i>
                                Emprunts
                            </a>
                        @endif

                    </div>
                @endif

                @if (auth()->check() && (auth()->user()->role === 'administrateur' || auth()->id() === 1))
                    <div class="menu-section-title menu-section-admin">
                        <i class="bi bi-shield-check"></i>
                        ADMINISTRATION
                    </div>

                    <a href="#" class="sidebar-link menu-toggle" data-target="config">
                        <i class="bi bi-people"></i>
                        <span>Utilisateurs</span>
                        <i class="bi bi-chevron-right menu-arrow"></i>
                    </a>
                    <div id="config" class="submenu">
                        <a href="{{ route('config.users.create') }}">Ajouter un utilisateur</a>
                        <a href="{{ route('config.users.list') }}">Liste des utilisateurs</a>
                    </div>

                    <a href="#" class="sidebar-link menu-toggle" data-target="permissions">
                        <i class="bi bi-shield-lock"></i>
                        <span>Rôles et permissions</span>
                        <i class="bi bi-chevron-right menu-arrow"></i>
                    </a>

                    <div id="permissions" class="submenu">
                        @if (auth()->check() &&
                                ((int) auth()->id() === 1 ||
                                    strtolower((string) auth()->user()->role) === 'administrateur' ||
                                    auth()->user()->hasRole('Administrateur')))
                            <a href="{{ route('config.roles.index') }}">
                                <i class="bi bi-shield-check"></i>
                                Gestion des rôles
                            </a>

                            <a href="{{ route('config.users.list') }}">
                                <i class="bi bi-people"></i>
                                Gestion des utilisateurs
                            </a>
                        @endif
                    </div>


                    <a href="#" class="sidebar-link menu-toggle" data-target="rapports">
                        <i class="bi bi-bar-chart-line"></i>
                        <span>Rapports et statistiques</span>
                        <i class="bi bi-chevron-right menu-arrow"></i>
                    </a>
                    <div id="rapports" class="submenu">
                        <a href="{{ route('dashboard') }}">Tableau de bord</a>
                    </div>



                    <a href="#" class="sidebar-link menu-toggle" data-target="securite">
                        <i class="bi bi-database"></i>
                        <span>Sauvegardes et sécurité</span>
                        <i class="bi bi-chevron-right menu-arrow"></i>
                    </a>
                    <div id="securite" class="submenu">
                        <a href="{{ route('config.users.list') }}">Gestion des accès</a>
                    </div>
                @endif

                @if (auth()->user()->aPermission('annees_scolaires.voir') ||
                        auth()->user()->aPermission('parascolaires.voir') ||
                        auth()->user()->aPermission('rang_matiere.voir') ||
                        auth()->id() === 1)
                    <a href="#" class="sidebar-link menu-toggle" data-target="parametres">
                        <i class="bi bi-gear"></i>
                        <span>Paramètres</span>
                        <i class="bi bi-chevron-right menu-arrow"></i>
                    </a>

                    <div id="parametres" class="submenu">

                        @if (auth()->id() === 1 || auth()->user()->aPermission('periodes.voir'))
                            <a href="{{ route('periodes.index') }}" class="sidebar-link">
                                <i class="bi bi-calendar-week"></i>
                                <span>Périodes</span>
                            </a>
                        @endif

                        @if (auth()->user()->role === 'administrateur' || auth()->id() === 1)
                            <a href="{{ route('config.ecole-identite') }}">
                                <i class="bi bi-building"></i> Identité de l'école
                            </a>
                        @endif

                        @if (auth()->id() === 1 || auth()->user()->aPermission('annees_scolaires.voir'))
                            <a href="{{ route('config.annees-scolaires.index') }}">Années scolaires</a>
                        @endif

                        @if (auth()->id() === 1 || auth()->user()->aPermission('parascolaires.voir'))
                            <a href="{{ route('config.parascolaires') }}">Activités parascolaires</a>
                        @endif

                        @if (auth()->id() === 1 || auth()->user()->aPermission('rang_matiere.voir'))
                            <a href="{{ route('config.rang_matiere') }}">Rang par matière</a>
                        @endif

                    </div>
                @endif
            @endunless

        </div>

    </div>


    <!-- ================= CONTENT ================= -->
    <div class="content">

        <!-- TOPBAR -->
        <div class="topbar
         @if (!empty($ecole?->image_fond_contenu)) has-school-background @endif"
            @if (!empty($ecole?->image_fond_contenu)) style="--topbar-bg-image: url('{{ $ecole->image_fond_contenu_url }}');" @endif>


            <div>
                <div class="topbar-context-text">
                    @if (auth()->user()->hasRole('Super Administrateur SaaS'))
                        <span class="topbar-context-label">ADMINISTRATION CENTRALE</span>
                        <strong>Pilotage EduManage SaaS</strong>
                        <small>Gestion globale des établissements et des services</small>
                    @else
                        <span class="topbar-context-label">PILOTAGE SCOLAIRE</span>
                        <strong>Administration &amp; suivi</strong>
                        <small>Votre espace de gestion au quotidien</small>
                    @endif
                </div>

                <div class="school-meta">
                    @if ($ecole?->adresse)
                        📍 {{ $ecole->adresse }}
                    @endif

                    @if ($ecole?->telephone)
                        | 📞 {{ $ecole->telephone }}
                    @endif

                    @if ($ecole?->email)
                        | ✉️ {{ $ecole->email }}
                    @endif
                </div>
            </div>

            <div class="topbar-right">


                <button type="button" id="installPwaButton" hidden aria-label="Installer EduManage"
                    title="Installer EduManage"
                    style="min-height:43px;padding:0 13px;border:1px solid #ffc928;border-radius:9px;background:#ffc928;color:#0b1933;font-weight:700;cursor:pointer;">

                    <i class="bi bi-download"></i>

                    <span>Installer EduManage</span>

                </button>




                <!-- NOTIFICATIONS -->
                <div class="notification-wrapper">
                    <button type="button" class="notification-bell" id="notificationBell"
                        aria-label="Afficher les notifications" aria-expanded="false"
                        aria-controls="notificationPanel">
                        <i class="bi bi-bell-fill"></i>

                        @if ($notificationCount > 0)
                            <span class="notification-count">
                                {{ $notificationCount > 99 ? '99+' : $notificationCount }}
                            </span>
                        @endif
                    </button>

                    <div class="notification-panel" id="notificationPanel">
                        <div class="notification-header">
                            <strong>Notifications</strong>
                            <span>{{ $notificationCount }} non lue(s)</span>
                        </div>

                        <div class="notification-list">
                            @if ($notificationMessages->isNotEmpty())
                                <div class="notification-section-title">Messages</div>

                                @foreach ($notificationMessages as $message)
                                    @php
                                        $conversation = $message->conversation;
                                        $expediteur = $message->expediteur;
                                    @endphp

                                    @if ($conversation)
                                        @if ($estAdministrateur)
                                            <a href="{{ route('admin.messagerie.show', $conversation->id) }}"
                                                class="notification-item">
                                            @else
                                                <a href="{{ route('parent.messagerie.index') }}"
                                                    class="notification-item">
                                        @endif

                                        <div class="notification-icon">
                                            <i class="bi bi-chat-dots-fill"></i>
                                        </div>

                                        <div class="notification-content">
                                            <strong>{{ $expediteur?->name ?? 'Nouveau message' }}</strong>
                                            <p>{{ \Illuminate\Support\Str::limit($message->contenu ?? 'Vous avez reçu un nouveau message.', 85) }}
                                            </p>
                                            <small>{{ $message->created_at?->diffForHumans() }}</small>
                                        </div>
                                        </a>
                                    @endif
                                @endforeach
                            @endif

                            @if ($notificationAnnouncements->isNotEmpty())
                                <div class="notification-section-title">Annonces</div>

                                @foreach ($notificationAnnouncements as $annonce)
                                    <a href="{{ route('parent.annonces.show', $annonce->id) }}"
                                        class="notification-item">

                                        <div class="notification-icon announcement">
                                            <i class="bi bi-megaphone-fill"></i>
                                        </div>

                                        <div class="notification-content">
                                            <strong>{{ $annonce->titre }}</strong>
                                            <p>{{ \Illuminate\Support\Str::limit(strip_tags($annonce->contenu ?? ''), 85) }}
                                            </p>
                                            <small>{{ \Carbon\Carbon::parse($annonce->date_publication)->diffForHumans() }}</small>
                                        </div>
                                    </a>
                                @endforeach
                            @endif



                            @if ($notificationActivityRequests->isNotEmpty() && (int) Auth::id() === 1)
                                <div class="notification-section-title">
                                    Demandes d'inscription aux activités
                                </div>

                                @foreach ($notificationActivityRequests as $demande)
                                    <a href="{{ route('admin.activites.inscriptions.notification', $demande->id) }}"
                                        class="notification-item">

                                        <div class="notification-icon announcement">
                                            <i class="bi bi-person-plus-fill"></i>
                                        </div>

                                        <div class="notification-content">
                                            <strong>Nouvelle demande d'inscription</strong>

                                            <p>
                                                {{ $demande->eleve?->nom ?? '' }}
                                                {{ $demande->eleve?->prenom ?? '' }}
                                                — {{ $demande->activite?->nom ?? 'Activité' }}
                                            </p>

                                            <small>
                                                {{ $demande->created_at?->diffForHumans() }}
                                            </small>
                                        </div>

                                    </a>
                                @endforeach
                            @endif


                            {{-- ==========================================
                                RÉPONSES AUX DEMANDES D'ACTIVITÉS - PARENTS
                            ========================================== --}}

                            @if ($notificationParentActivityResponses->isNotEmpty())
                                <div class="notification-section-title">
                                    Réponses aux demandes d'activités
                                </div>

                                @foreach ($notificationParentActivityResponses as $demande)
                                    @php
                                        $statutNotification = [
                                            'acceptee' => [
                                                'titre' => 'Demande acceptée',
                                                'icone' => 'bi-check-circle-fill',
                                            ],
                                            'refusee' => [
                                                'titre' => 'Demande refusée',
                                                'icone' => 'bi-x-circle-fill',
                                            ],
                                            'annulee' => [
                                                'titre' => 'Demande annulée',
                                                'icone' => 'bi-slash-circle-fill',
                                            ],
                                        ];

                                        $notificationInfo = $statutNotification[$demande->statut] ?? [
                                            'titre' => 'Demande mise à jour',
                                            'icone' => 'bi-info-circle-fill',
                                        ];
                                    @endphp

                                    <a href="{{ route('parent.activites.demandes') }}" class="notification-item">

                                        <div class="notification-icon announcement">
                                            <i class="bi {{ $notificationInfo['icone'] }}"></i>
                                        </div>

                                        <div class="notification-content">
                                            <strong>{{ $notificationInfo['titre'] }}</strong>

                                            <p>
                                                {{ $demande->eleve?->nom ?? '' }}
                                                {{ $demande->eleve?->prenom ?? '' }}
                                                — {{ $demande->activite?->nom ?? 'Activité' }}
                                            </p>

                                            <small>
                                                {{ $demande->updated_at?->diffForHumans() }}
                                            </small>
                                        </div>
                                    </a>
                                @endforeach
                            @endif


                            @if (
                                $notificationMessages->isEmpty() &&
                                    $notificationAnnouncements->isEmpty() &&
                                    $notificationActivityRequests->isEmpty() &&
                                    $notificationParentActivityResponses->isEmpty())
                                <div class="notification-empty">
                                    <i class="bi bi-bell-slash"></i>
                                    Aucune nouvelle notification
                                </div>
                            @endif
                        </div>

                        @if ((int) Auth::id() === 1)
                            <div class="notification-footer">
                                <a href="{{ route('admin.messagerie.index') }}">Voir tous les messages</a>
                            </div>
                        @elseif (Auth::user()->parentEleve)
                            <div class="notification-footer">
                                <a href="{{ route('parent.messagerie.index') }}">Voir mes messages</a>
                            </div>
                        @endif
                    </div>
                </div>
                <!-- USER -->
                <div class="user-box">

                    <img class="avatar"
                        src="{{ Auth::user()->photo
                            ? Auth::user()->photo_url
                            : 'https://ui-avatars.com/api/?name=' . urlencode(Auth::user()->email) }}"
                        alt="Photo de profil">

                    <span class="username">
                        {{ Auth::user()->email }}
                    </span>

                </div>

                <!-- LOGOUT -->
                <a href="{{ route('logout') }}"
                    onclick="event.preventDefault(); document.getElementById('logout-form').submit();"
                    class="logout-btn">
                    🚪 Déconnexion
                </a>

                <form id="logout-form" action="{{ route('logout') }}" method="POST" style="display:none;">
                    @csrf
                </form>

            </div>

        </div>


        <!-- CONTENT -->
        <div class="p-4">
            @include('demo.banner')
            @yield('content')
        </div>


    </div>

    <!-- JS -->

    <script>
        (function() {
            function initMenus() {
                const menuToggles = document.querySelectorAll('.menu-toggle');

                menuToggles.forEach(function(item) {
                    if (item.dataset.menuInitialized === 'true') {
                        return;
                    }

                    item.dataset.menuInitialized = 'true';

                    const target = item.getAttribute('data-target');
                    const submenu = document.getElementById(target);

                    if (!submenu) return;

                    item.setAttribute('aria-expanded', 'false');
                    submenu.style.display = 'none';

                    item.addEventListener('click', function(event) {
                        event.preventDefault();

                        const isOpen = submenu.style.display === 'block';

                        menuToggles.forEach(function(otherItem) {
                            const otherTarget = otherItem.getAttribute('data-target');
                            const otherSubmenu = document.getElementById(otherTarget);

                            if (otherSubmenu && otherSubmenu !== submenu) {
                                otherSubmenu.style.display = 'none';
                                otherItem.setAttribute('aria-expanded', 'false');
                            }
                        });

                        if (isOpen) {
                            submenu.style.display = 'none';
                            item.setAttribute('aria-expanded', 'false');
                        } else {
                            submenu.style.display = 'block';
                            item.setAttribute('aria-expanded', 'true');
                        }
                    });
                });
            }

            if (document.readyState === 'loading') {
                document.addEventListener('DOMContentLoaded', initMenus, {
                    once: true
                });
            } else {
                initMenus();
            }

            window.addEventListener('pageshow', initMenus);
        })();
    </script>


    <script id="edumanage-theme-dropdown-script">
        (function() {
            const KEY = 'edumanage_theme_choice';

            const themes = [{
                    id: 'default',
                    label: 'Clair Classique',
                    icon: 'bi-sun'
                },
                {
                    id: 'dark',
                    label: 'Mode Sombre',
                    icon: 'bi-moon'
                },
                {
                    id: 'ultra-pro',
                    label: 'Ultra Pro',
                    icon: 'bi-gem'
                },
                {
                    id: 'emerald',
                    label: 'Émeraude',
                    icon: 'bi-leaf'
                },
                {
                    id: 'warm',
                    label: 'Crème Prestige',
                    icon: 'bi-cup-hot'
                }
            ];

            function getSavedTheme() {
                try {
                    const saved = localStorage.getItem(KEY) || 'default';
                    return themes.some(t => t.id === saved) ? saved : 'default';
                } catch (e) {
                    return 'default';
                }
            }

            function applyTheme(themeId) {
                const validTheme = themes.some(t => t.id === themeId) ?
                    themeId :
                    'default';

                document.documentElement.setAttribute('data-app-theme', validTheme);

                try {
                    localStorage.setItem(KEY, validTheme);
                } catch (e) {}

                document.querySelectorAll('.theme-menu [data-theme]').forEach(item => {
                    item.classList.toggle(
                        'active-theme',
                        item.dataset.theme === validTheme
                    );
                });
            }

            function initThemeDropdown() {
                const topbarRight = document.querySelector('.topbar .topbar-right');

                if (!topbarRight) return;

                // Empêche la création de plusieurs boutons
                if (document.getElementById('edumanage-theme-dropdown')) {
                    applyTheme(getSavedTheme());
                    return;
                }

                const wrapper = document.createElement('div');
                wrapper.className = 'dropdown theme-dropdown';
                wrapper.id = 'edumanage-theme-dropdown';

                wrapper.innerHTML = `
            <button type="button"
                class="theme-btn dropdown-toggle"
                data-bs-toggle="dropdown"
                aria-expanded="false">

                <i class="bi bi-palette2"></i>
                <span>Apparence</span>

            </button>

            <ul class="dropdown-menu dropdown-menu-end theme-menu">
                ${themes.map(theme => `
                                                                                                                                                                                                                                                    <li>
                                                                                                                                                                                                                                                        <button type="button"
                                                                                                                                                                                                                                                            class="dropdown-item"
                                                                                                                                                                                                                                                            data-theme="${theme.id}">
                                                                                                                                                                                                                                                            <i class="bi ${theme.icon}"></i>
                                                                                                                                                                                                                                                            <span>${theme.label}</span>
                                                                                                                                                                                                                                                        </button>
                                                                                                                                                                                                                                                    </li>
                                                                                                                                                                                                                                                `).join('')}
            </ul>
        `;

                // Gestion du clic sur les thèmes
                wrapper.querySelectorAll('[data-theme]').forEach(item => {
                    item.addEventListener('click', function() {
                        const selectedTheme = this.dataset.theme;

                        // Appliquer le thème immédiatement
                        applyTheme(selectedTheme);

                        // Fermer le dropdown immédiatement
                        const toggle = wrapper.querySelector('.theme-btn');

                        if (window.bootstrap && toggle) {
                            const dropdown = bootstrap.Dropdown.getOrCreateInstance(toggle);
                            dropdown.hide();
                        }
                    });
                });

                // Ajouter le bouton dans la barre supérieure
                topbarRight.prepend(wrapper);


                // ==========================================
                // MENU NOTIFICATION PUSH - EDUMANAGE
                // ==========================================

                const pushWrapper = document.createElement('div');
                pushWrapper.className = 'dropdown theme-dropdown';
                pushWrapper.id = 'edumanage-push-dropdown';

                pushWrapper.innerHTML = `
    <button type="button"
        class="theme-btn dropdown-toggle"
        data-bs-toggle="dropdown"
        aria-expanded="false">

        <i class="bi bi-bell-fill"></i>
        <span>Notification Push</span>

    </button>

    <ul class="dropdown-menu dropdown-menu-end theme-menu">
        <li>
            <button type="button"
                class="dropdown-item"
                data-push-action="enable">
                <i class="bi bi-bell-fill text-success"></i>
                <span>Activer les notifications Push</span>
            </button>
        </li>

        <li>
            <button type="button"
                class="dropdown-item"
                data-push-action="disable">
                <i class="bi bi-bell-slash-fill text-danger"></i>
                <span>Désactiver les notifications Push</span>
            </button>
        </li>
    </ul>
`;

                // Placer juste à côté d'Apparence
                wrapper.after(pushWrapper);

                // Gestion des actions
                pushWrapper.querySelectorAll('[data-push-action]').forEach(item => {
                    item.addEventListener('click', async function() {

                        const action = this.dataset.pushAction;

                        try {
                            if (!window.EduManagePush) {
                                alert('Le système de notifications Push est indisponible.');
                                return;
                            }

                            if (action === 'enable') {
                                await window.EduManagePush.enable();
                            }

                            if (action === 'disable') {
                                await window.EduManagePush.disable();
                            }

                        } catch (error) {
                            console.error('Erreur Notification Push :', error);
                            alert(
                                'Une erreur est survenue lors de la configuration des notifications.'
                            );
                        }

                        const toggle = pushWrapper.querySelector('.theme-btn');

                        if (window.bootstrap && toggle) {
                            bootstrap.Dropdown.getOrCreateInstance(toggle).hide();
                        }
                    });
                });


                // Restaurer le thème sauvegardé
                applyTheme(getSavedTheme());
            }

            function startTheme() {
                applyTheme(getSavedTheme());
                initThemeDropdown();
            }

            if (document.readyState === 'loading') {
                document.addEventListener('DOMContentLoaded', startTheme, {
                    once: true
                });
            } else {
                startTheme();
            }

            window.addEventListener('pageshow', function() {
                applyTheme(getSavedTheme());
                initThemeDropdown();
            });

        })();
    </script>

    <script>
        /* ==========================================
                                                                                                                                                                       SIDEBAR RÉTRACTABLE - EDUMANAGE
                                                                                                                                                                    ========================================== */

        (function() {
            const STORAGE_KEY = 'edumanage_sidebar_collapsed';

            function initSidebarCollapse() {
                const sidebar = document.querySelector('.sidebar');
                const button = document.getElementById('sidebarCollapseBtn');

                if (!sidebar || !button) return;

                // Restaurer l'état enregistré
                let isCollapsed = false;

                try {
                    isCollapsed = localStorage.getItem(STORAGE_KEY) === 'true';
                } catch (e) {}

                function applyState(collapsed, save = true) {
                    document.documentElement.classList.toggle('sidebar-collapsed', collapsed);
                    document.body.classList.toggle('sidebar-collapsed', collapsed);

                    button.innerHTML = collapsed ?
                        '<i class="bi bi-layout-sidebar"></i>' :
                        '<i class="bi bi-layout-sidebar-inset"></i>';

                    button.setAttribute(
                        'aria-label',
                        collapsed ? 'Agrandir le menu' : 'Réduire le menu'
                    );

                    button.setAttribute(
                        'title',
                        collapsed ? 'Agrandir le menu' : 'Réduire le menu'
                    );

                    if (save) {
                        try {
                            localStorage.setItem(STORAGE_KEY, collapsed ? 'true' : 'false');
                        } catch (e) {}
                    }
                }

                applyState(isCollapsed, false);

                if (button.dataset.initialized === 'true') return;
                button.dataset.initialized = 'true';

                // Bouton de réduction
                button.addEventListener('click', function() {
                    isCollapsed = !document.body.classList.contains('sidebar-collapsed');
                    applyState(isCollapsed);
                });

                // Ajouter les infobulles aux rubriques
                sidebar.querySelectorAll('.sidebar-menu > a').forEach(function(link) {
                    const label = link.querySelector('span');

                    if (label && label.textContent.trim()) {
                        link.setAttribute('title', label.textContent.trim());
                    }
                });

                // En mode réduit, un clic sur une rubrique
                // agrandit la sidebar pour afficher son sous-menu.
                sidebar.querySelectorAll('.menu-toggle').forEach(function(link) {
                    link.addEventListener('click', function() {
                        if (document.body.classList.contains('sidebar-collapsed')) {
                            isCollapsed = false;
                            applyState(false);
                        }
                    }, true);
                });
            }

            if (document.readyState === 'loading') {
                document.addEventListener('DOMContentLoaded', initSidebarCollapse, {
                    once: true
                });
            } else {
                initSidebarCollapse();
            }

            window.addEventListener('pageshow', initSidebarCollapse);
        })();
    </script>


    <script id="edumanage-pwa-registration">
        (function() {
            'use strict';

            const installButton = document.getElementById('installPwaButton');
            const INSTALL_STATE_KEY = 'edumanage_pwa_installed_v2';

            let deferredPrompt = null;
            let installed = false;

            function isStandalone() {
                return (
                    (window.matchMedia &&
                        window.matchMedia('(display-mode: standalone)').matches) ||
                    (window.matchMedia &&
                        window.matchMedia('(display-mode: minimal-ui)').matches) ||
                    window.navigator.standalone === true
                );
            }

            function wasInstalled() {
                try {
                    return localStorage.getItem(INSTALL_STATE_KEY) === 'true';
                } catch (error) {
                    return false;
                }
            }

            function hideInstallButton() {
                if (installButton) {
                    installButton.hidden = true;
                    installButton.style.display = 'none';
                }
            }

            function showInstallButton() {
                if (installButton && !installed) {
                    installButton.hidden = false;
                    installButton.style.display = 'inline-flex';
                }
            }

            function saveInstalledState() {
                try {
                    localStorage.setItem(INSTALL_STATE_KEY, 'true');
                } catch (error) {
                    console.warn('EduManage : stockage indisponible.');
                }
            }

            function checkInstallation() {
                installed = isStandalone() || wasInstalled();

                if (installed) {
                    hideInstallButton();
                } else {
                    showInstallButton();
                }
            }

            // Affichage initial du bouton si EduManage n'est pas installe.
            checkInstallation();

            // Enregistrement du Service Worker.
            if ('serviceWorker' in navigator) {
                window.addEventListener('load', function() {
                    navigator.serviceWorker.register('/sw.js', {
                        scope: '/'
                    }).catch(function(error) {
                        console.warn('EduManage : erreur Service Worker.', error);
                    });
                });
            }

            // Le navigateur propose l'installation.
            window.addEventListener('beforeinstallprompt', function(event) {
                event.preventDefault();

                if (installed) {
                    return;
                }

                deferredPrompt = event;
                showInstallButton();
            });

            // Clic sur le bouton Installer.
            if (installButton) {
                installButton.addEventListener('click', async function() {
                    if (installed) {
                        hideInstallButton();
                        return;
                    }

                    if (!deferredPrompt) {
                        window.alert(
                            'Pour installer EduManage, ouvrez le menu de votre navigateur et choisissez Installer EduManage.'
                        );
                        return;
                    }

                    deferredPrompt.prompt();

                    const choice = await deferredPrompt.userChoice;
                    deferredPrompt = null;

                    if (choice.outcome === 'accepted') {
                        installed = true;
                        saveInstalledState();
                        hideInstallButton();
                    } else {
                        showInstallButton();
                    }
                });
            }

            // Confirmation de l'installation.
            window.addEventListener('appinstalled', function() {
                installed = true;
                deferredPrompt = null;
                saveInstalledState();
                hideInstallButton();
            });

            // Surveillance du mode application.
            if (window.matchMedia) {
                const displayMode = window.matchMedia('(display-mode: standalone)');

                if (displayMode.addEventListener) {
                    displayMode.addEventListener('change', checkInstallation);
                }
            }
        })();
    </script>

    <script>
        (function() {
            'use strict';

            const CHECK_URL = @json(route('notifications.sound.check'));
            const STORAGE_KEY = 'edumanage_notification_sound';

            // Ouverture / fermeture du panneau des notifications
            const notificationBell = document.getElementById('notificationBell');
            const notificationPanel = document.getElementById('notificationPanel');

            if (notificationBell && notificationPanel) {
                notificationBell.addEventListener('click', function(event) {
                    event.preventDefault();
                    event.stopPropagation();

                    const isOpen = notificationPanel.classList.toggle('show');
                    notificationBell.setAttribute('aria-expanded', String(isOpen));
                });

                // Fermer le panneau en cliquant à l'extérieur
                document.addEventListener('click', function(event) {
                    if (
                        !notificationPanel.contains(event.target) &&
                        !notificationBell.contains(event.target)
                    ) {
                        notificationPanel.classList.remove('show');
                        notificationBell.setAttribute('aria-expanded', 'false');
                    }
                });

                // Empêcher la fermeture lors d'un clic à l'intérieur du panneau
                notificationPanel.addEventListener('click', function(event) {
                    event.stopPropagation();
                });
            }

            let enabled = localStorage.getItem(STORAGE_KEY) !== 'false';
            let audioContext = null;
            let previous = {
                messages: {{ $notificationMessageCount }},
                total: {{ $notificationCount }}
            };

            function unlockAudio() {
                if (!audioContext) {
                    const AudioContextClass =
                        window.AudioContext || window.webkitAudioContext;

                    if (AudioContextClass) {
                        audioContext = new AudioContextClass();
                    }
                }

                if (audioContext?.state === 'suspended') {
                    audioContext.resume();
                }
            }

            document.addEventListener('click', unlockAudio, {
                once: true
            });
            document.addEventListener('keydown', unlockAudio, {
                once: true
            });

            function playSound(type = 'notification') {
                if (!enabled || !audioContext ||
                    audioContext.state !== 'running') return;

                const notes = type === 'message' ? [660, 880] : [880, 660];

                notes.forEach((frequency, index) => {
                    const oscillator = audioContext.createOscillator();
                    const gain = audioContext.createGain();

                    const start = audioContext.currentTime + index * 0.16;

                    oscillator.type = 'sine';
                    oscillator.frequency.value = frequency;

                    gain.gain.setValueAtTime(0.0001, start);
                    gain.gain.exponentialRampToValueAtTime(0.12, start + 0.025);
                    gain.gain.exponentialRampToValueAtTime(0.0001, start + 0.13);

                    oscillator.connect(gain);
                    gain.connect(audioContext.destination);

                    oscillator.start(start);
                    oscillator.stop(start + 0.14);
                });
            }

            // Bouton pour activer/désactiver les sons
            function createSoundButton() {
                const header = document.querySelector('.notification-header');

                if (!header || document.getElementById('edumanageSoundToggle')) {
                    return;
                }

                const button = document.createElement('button');

                button.id = 'edumanageSoundToggle';
                button.type = 'button';
                button.style.cssText =
                    'border:0;background:transparent;padding:6px 10px;' +
                    'cursor:pointer;font-size:18px;color:inherit;';

                function updateButton() {
                    button.innerHTML = enabled ?
                        '<i class="bi bi-volume-up-fill"></i>' :
                        '<i class="bi bi-volume-mute-fill"></i>';

                    button.title = enabled ?
                        'Désactiver les sons' :
                        'Activer les sons';

                    button.setAttribute('aria-label', button.title);
                }

                button.addEventListener('click', function() {
                    enabled = !enabled;

                    localStorage.setItem(STORAGE_KEY, String(enabled));

                    if (enabled) unlockAudio();

                    updateButton();
                });

                updateButton();
                header.appendChild(button);
            }


            async function refreshNotificationPanel() {
                try {
                    const pageResponse = await fetch(window.location.href, {
                        credentials: 'same-origin',
                        cache: 'no-store',
                        headers: {
                            'X-Requested-With': 'XMLHttpRequest'
                        }
                    });

                    if (!pageResponse.ok) return;

                    const html = await pageResponse.text();
                    const doc = new DOMParser().parseFromString(html, 'text/html');

                    const newList = doc.querySelector('.notification-list');
                    const currentList = document.querySelector('.notification-list');

                    if (!newList || !currentList) return;

                    currentList.innerHTML = newList.innerHTML;

                    const newHeaderCount = doc.querySelector('.notification-header span');
                    const currentHeaderCount = document.querySelector('.notification-header span');

                    if (newHeaderCount && currentHeaderCount) {
                        currentHeaderCount.textContent = newHeaderCount.textContent;
                    }

                    const bell = document.getElementById('notificationBell');
                    let badge = bell?.querySelector('.notification-count');

                    const total = parseInt(
                        doc.querySelector('.notification-header span')?.textContent || '0',
                        10
                    );

                    if (bell) {
                        if (total > 0) {
                            if (!badge) {
                                badge = document.createElement('span');
                                badge.className = 'notification-count';
                                bell.appendChild(badge);
                            }

                            badge.textContent = total > 99 ? '99+' : total;
                        } else if (badge) {
                            badge.remove();
                        }
                    }

                } catch (error) {
                    console.warn('Actualisation du panneau impossible.');
                }
            }
            async function checkNotifications() {
                try {
                    const response = await fetch(CHECK_URL, {
                        method: 'GET',
                        credentials: 'same-origin',
                        cache: 'no-store',
                        headers: {
                            'Accept': 'application/json',
                            'X-Requested-With': 'XMLHttpRequest'
                        }
                    });

                    if (!response.ok) return;

                    const data = await response.json();

                    if (
                        data.notifications &&
                        Notification.permission === 'granted' &&
                        navigator.serviceWorker
                    ) {
                        const registration = await navigator.serviceWorker.ready;

                        const lastSeen = JSON.parse(
                            sessionStorage.getItem('edumanage_push_seen') || '[]'
                        );

                        for (const notification of data.notifications) {
                            if (!lastSeen.includes(notification.id)) {
                                await registration.showNotification(notification.title, {
                                    body: notification.body,
                                    icon: '/pwa-icons/icon-192x192.png',
                                    badge: '/pwa-icons/icon-192x192.png',
                                    data: {
                                        url: notification.url
                                    },
                                    tag: notification.id
                                });

                                lastSeen.push(notification.id);
                            }
                        }

                        sessionStorage.setItem(
                            'edumanage_push_seen',
                            JSON.stringify(lastSeen.slice(-100))
                        );
                    }

                    if (data.total !== previous.total) {
                        await refreshNotificationPanel();
                    }

                    if (data.messages > previous.messages) {
                        playSound('message');
                    } else if (data.total > previous.total) {
                        playSound('notification');
                    }

                    previous.messages = data.messages;
                    previous.total = data.total;

                } catch (error) {
                    console.warn('Vérification des notifications impossible.');
                }
            }

            function initialize() {
                createSoundButton();

                // Vérification toutes les 15 secondes
                setInterval(checkNotifications, 15000);
            }

            if (document.readyState === 'loading') {
                document.addEventListener('DOMContentLoaded', initialize);
            } else {
                initialize();
            }

        })();
    </script>

    <script>
        (function() {
            'use strict';

            const VAPID_PUBLIC_KEY = @json(config('services.webpush.public_key'));
            const STORE_URL = @json(route('push-subscriptions.store'));
            const DELETE_URL = @json(route('push-subscriptions.destroy'));
            const CSRF_TOKEN = @json(csrf_token());

            function urlBase64ToUint8Array(base64String) {
                const padding = '='.repeat((4 - base64String.length % 4) % 4);
                const base64 = (base64String + padding)
                    .replace(/-/g, '+')
                    .replace(/_/g, '/');

                const raw = window.atob(base64);
                return Uint8Array.from(raw, char => char.charCodeAt(0));
            }

            async function getRegistration() {
                if (!('serviceWorker' in navigator)) {
                    throw new Error('Service Worker non supporté.');
                }

                return await navigator.serviceWorker.ready;
            }

            async function enablePush() {
                if (!('PushManager' in window) || !('Notification' in window)) {
                    alert('Les notifications Push ne sont pas supportées.');
                    return;
                }

                if (!VAPID_PUBLIC_KEY) {
                    alert('La clé publique VAPID est absente.');
                    return;
                }

                const permission = await Notification.requestPermission();

                if (permission !== 'granted') {
                    alert('Autorisation des notifications refusée.');
                    return;
                }

                const registration = await getRegistration();

                let subscription = await registration.pushManager.getSubscription();

                if (!subscription) {
                    subscription = await registration.pushManager.subscribe({
                        userVisibleOnly: true,
                        applicationServerKey: urlBase64ToUint8Array(VAPID_PUBLIC_KEY)
                    });
                }

                const response = await fetch(STORE_URL, {
                    method: 'POST',
                    credentials: 'same-origin',
                    headers: {
                        'Content-Type': 'application/json',
                        'Accept': 'application/json',
                        'X-CSRF-TOKEN': CSRF_TOKEN
                    },
                    body: JSON.stringify(subscription.toJSON())
                });

                if (!response.ok) {
                    throw new Error('Impossible d’enregistrer l’abonnement.');
                }

                alert('Notifications Push activées avec succès !');
            }

            async function disablePush() {
                const registration = await getRegistration();
                const subscription = await registration.pushManager.getSubscription();

                if (!subscription) {
                    alert('Aucun abonnement Push actif.');
                    return;
                }

                const response = await fetch(DELETE_URL, {
                    method: 'DELETE',
                    credentials: 'same-origin',
                    headers: {
                        'Content-Type': 'application/json',
                        'Accept': 'application/json',
                        'X-CSRF-TOKEN': CSRF_TOKEN
                    },
                    body: JSON.stringify({
                        endpoint: subscription.endpoint
                    })
                });

                if (!response.ok) {
                    throw new Error('Impossible de supprimer l’abonnement.');
                }

                await subscription.unsubscribe();

                alert('Notifications Push désactivées.');
            }

            window.EduManagePush = {
                enable: enablePush,
                disable: disablePush
            };

        })();
    </script>



<script id="edumanage-responsive-js-v1">
(function () {
    function initResponsiveLayout() {

        const root = document.documentElement;
        const body = document.body;
        const sidebar = document.querySelector('.sidebar');
        const topbar = document.querySelector('.topbar');
        const mobile = window.matchMedia('(max-width: 1024px)');

        if (!sidebar || !topbar) return;
        if (document.getElementById('edmMobileToggle')) return;

        sidebar.id = sidebar.id || 'edmSidebar';

        const toggle = document.createElement('button');
        toggle.type = 'button';
        toggle.id = 'edmMobileToggle';
        toggle.className = 'edm-mobile-toggle';
        toggle.innerHTML = '<i class="bi bi-list"></i>';
        toggle.setAttribute('aria-label', 'Ouvrir le menu');
        toggle.setAttribute('aria-controls', sidebar.id);
        toggle.setAttribute('aria-expanded', 'false');

        const context = topbar.firstElementChild;

        if (context) {
            context.classList.add('edm-mobile-context');
        }

        topbar.prepend(toggle);

        const overlay = document.createElement('div');
        overlay.className = 'edm-mobile-overlay';
        overlay.setAttribute('aria-hidden', 'true');
        body.appendChild(overlay);

        const closeButton = document.createElement('button');
        closeButton.type = 'button';
        closeButton.className = 'edm-mobile-close';
        closeButton.innerHTML = '<i class="bi bi-x-lg"></i>';
        closeButton.setAttribute('aria-label', 'Fermer le menu');

        const header = sidebar.querySelector('.sidebar-header');

        if (header) {
            header.appendChild(closeButton);
        }

        function removeCollapsedState() {
            root.classList.remove('sidebar-collapsed');
            body.classList.remove('sidebar-collapsed');
        }

        function setOpen(open, restoreFocus = false) {

            open = Boolean(open && mobile.matches);

            root.classList.toggle('edm-mobile-open', open);

            toggle.setAttribute('aria-expanded', String(open));
            toggle.setAttribute(
                'aria-label',
                open ? 'Fermer le menu' : 'Ouvrir le menu'
            );

            if (mobile.matches) {
                removeCollapsedState();

                if (open) {
                    sidebar.removeAttribute('inert');
                    sidebar.removeAttribute('aria-hidden');
                    closeButton.focus();
                } else {
                    if (restoreFocus) toggle.focus();
                    sidebar.setAttribute('inert', '');
                    sidebar.setAttribute('aria-hidden', 'true');
                }
            } else {
                sidebar.removeAttribute('inert');
                sidebar.removeAttribute('aria-hidden');
            }
        }

        function syncLayout() {

            if (mobile.matches) {
                removeCollapsedState();
                setOpen(false);
            } else {
                setOpen(false);

                let collapsed = false;

                try {
                    collapsed = localStorage.getItem(
                        'edumanage_sidebar_collapsed'
                    ) === 'true';
                } catch (e) {}

                root.classList.toggle('sidebar-collapsed', collapsed);
                body.classList.toggle('sidebar-collapsed', collapsed);
            }
        }

        toggle.addEventListener('click', function () {
            setOpen(!root.classList.contains('edm-mobile-open'));
        });

        closeButton.addEventListener('click', function () {
            setOpen(false, true);
        });

        overlay.addEventListener('click', function () {
            setOpen(false, true);
        });

        document.addEventListener('keydown', function (event) {
            if (!root.classList.contains('edm-mobile-open')) return;

            if (event.key === 'Escape') {
                setOpen(false, true);
            }

            if (event.key === 'Tab') {
                const elements = Array.from(
                    sidebar.querySelectorAll(
                        'a[href], button:not([disabled]), [tabindex="0"]'
                    )
                ).filter(el => el.getClientRects().length > 0);

                if (!elements.length) return;

                const first = elements[0];
                const last = elements[elements.length - 1];

                if (event.shiftKey && document.activeElement === first) {
                    event.preventDefault();
                    last.focus();
                } else if (!event.shiftKey && document.activeElement === last) {
                    event.preventDefault();
                    first.focus();
                }
            }
        });

        sidebar.addEventListener('click', function (event) {
            const link = event.target.closest('a[href]');

            if (!link || link.classList.contains('menu-toggle')) return;

            const href = link.getAttribute('href') || '';

            if (href && href !== '#' && !href.startsWith('javascript:')) {
                setOpen(false, true);
            }
        });

        if (mobile.addEventListener) {
            mobile.addEventListener('change', syncLayout);
        } else {
            mobile.addListener(syncLayout);
        }

        const observer = new MutationObserver(function () {
            if (mobile.matches) {
                if (
                    root.classList.contains('sidebar-collapsed') ||
                    body.classList.contains('sidebar-collapsed')
                ) {
                    removeCollapsedState();
                }
            }
        });

        observer.observe(root, {
            attributes: true,
            attributeFilter: ['class']
        });

        observer.observe(body, {
            attributes: true,
            attributeFilter: ['class']
        });

        window.addEventListener('pageshow', syncLayout);

        syncLayout();
    }

    if (document.readyState === 'loading') {
        document.addEventListener('DOMContentLoaded', initResponsiveLayout);
    } else {
        initResponsiveLayout();
    }
})();
</script>
</body>

</html>
