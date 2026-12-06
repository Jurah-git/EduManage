@extends('layouts.app')

@section('content')
    <div class="eleve-dashboard-page">

        {{-- EN-TÊTE PRINCIPAL --}}
        <section class="eleve-dashboard-hero">
            <div class="eleve-hero-decoration eleve-hero-decoration-one"></div>
            <div class="eleve-hero-decoration eleve-hero-decoration-two"></div>

            <div class="eleve-hero-content">
                <div class="eleve-hero-text">
                    <div class="eleve-hero-eyebrow">
                        <i class="bi bi-mortarboard-fill"></i>
                        ESPACE PERSONNEL ÉLÈVE
                    </div>

                    <h1>Bienvenue, {{ $eleve->prenom }} {{ $eleve->nom }}</h1>

                    <p>
                        Retrouvez toutes vos informations scolaires,
                        vos notes et vos bulletins depuis votre espace personnel.
                    </p>
                </div>

                <div class="eleve-hero-icon">
                    <i class="bi bi-backpack2-fill"></i>
                </div>
            </div>
        </section>

        {{-- INFORMATIONS DE L'ÉLÈVE --}}
        <section class="eleve-panel eleve-profile-panel">

            <div class="eleve-panel-heading">
                <div class="eleve-heading-left">
                    <div class="eleve-heading-icon">
                        <i class="bi bi-person-vcard-fill"></i>
                    </div>

                    <div>
                        <h2>Mon profil scolaire</h2>
                        <p>Consultez vos informations personnelles scolaires.</p>
                    </div>
                </div>

                <span class="eleve-profile-badge">
                    <i class="bi bi-check-circle-fill"></i>
                    Élève
                </span>
            </div>

            <div class="eleve-profile-body">

                <div class="eleve-profile-identity">
                    <div class="eleve-profile-avatar">
                        <i class="bi bi-person-fill"></i>
                    </div>

                    <div class="eleve-profile-name">
                        <h3>{{ $eleve->prenom }} {{ $eleve->nom }}</h3>
                        <span>Mon identité scolaire</span>
                    </div>
                </div>

                <div class="eleve-profile-details">

                    <div class="eleve-detail-item">
                        <div class="eleve-detail-icon icon-blue">
                            <i class="bi bi-upc-scan"></i>
                        </div>

                        <div>
                            <span class="eleve-detail-label">Matricule</span>
                            <strong>{{ $eleve->matricule ?? 'Non renseigné' }}</strong>
                        </div>
                    </div>

                    <div class="eleve-detail-item">
                        <div class="eleve-detail-icon icon-gold">
                            <i class="bi bi-building"></i>
                        </div>

                        <div>
                            <span class="eleve-detail-label">Classe</span>
                            <strong>{{ $eleve->classe->nom ?? 'Non renseignée' }}</strong>
                        </div>
                    </div>

                </div>

            </div>
        </section>

        {{-- MES INFORMATIONS SCOLAIRES --}}
        <div class="eleve-section-heading">
            <div>
                <h2>Mon suivi scolaire</h2>
                <p>Accédez rapidement à vos résultats et documents scolaires.</p>
            </div>
        </div>

        <div class="eleve-overview-grid">

            {{-- NOTES --}}
            <div class="eleve-overview-card">
                <div class="eleve-overview-icon icon-blue">
                    <i class="bi bi-journal-check"></i>
                </div>

                <div class="eleve-overview-content">
                    <div class="eleve-overview-label">Mes notes</div>
                    <div class="eleve-overview-number">{{ $totalNotes }}</div>
                    <div class="eleve-overview-description">
                        Notes enregistrées
                    </div>
                </div>

                <div class="eleve-overview-arrow">
                    <i class="bi bi-arrow-up-right"></i>
                </div>

                <a href="{{ route('eleve.notes') }}" class="eleve-card-link" aria-label="Consulter mes notes"></a>
            </div>

            {{-- BULLETINS --}}
            <div class="eleve-overview-card">
                <div class="eleve-overview-icon icon-gold">
                    <i class="bi bi-file-earmark-text-fill"></i>
                </div>

                <div class="eleve-overview-content">
                    <div class="eleve-overview-label">Mes bulletins</div>
                    <div class="eleve-overview-number">{{ $totalBulletins }}</div>
                    <div class="eleve-overview-description">
                        Bulletins disponibles
                    </div>
                </div>

                <div class="eleve-overview-arrow">
                    <i class="bi bi-arrow-up-right"></i>
                </div>

                <a href="{{ route('eleve.bulletins.index') }}" class="eleve-card-link"
                    aria-label="Consulter mes bulletins"></a>
            </div>

        </div>

        {{-- ACCÈS RAPIDES --}}
        <section class="eleve-panel eleve-access-panel">

            <div class="eleve-panel-heading">
                <div class="eleve-heading-left">
                    <div class="eleve-heading-icon">
                        <i class="bi bi-grid-1x2-fill"></i>
                    </div>

                    <div>
                        <h2>Mes espaces scolaires</h2>
                        <p>Accédez directement aux fonctionnalités de votre espace.</p>
                    </div>
                </div>
            </div>

            <div class="eleve-access-grid">

                <a href="{{ route('eleve.notes') }}" class="eleve-access-item">
                    <div class="eleve-access-icon icon-blue">
                        <i class="bi bi-journal-bookmark-fill"></i>
                    </div>

                    <div class="eleve-access-text">
                        <strong>Consulter mes notes</strong>
                        <span>Suivre mes résultats scolaires</span>
                    </div>

                    <i class="bi bi-chevron-right eleve-access-chevron"></i>
                </a>

                <a href="{{ route('eleve.bulletins.index') }}" class="eleve-access-item">
                    <div class="eleve-access-icon icon-gold">
                        <i class="bi bi-file-earmark-pdf-fill"></i>
                    </div>

                    <div class="eleve-access-text">
                        <strong>Mes bulletins scolaires</strong>
                        <span>Consulter mes bulletins</span>
                    </div>

                    <i class="bi bi-chevron-right eleve-access-chevron"></i>
                </a>

            </div>
        </section>

    </div>

    <style>
        /* =========================================================
       ESPACE ÉLÈVE - DASHBOARD
       Design premium EduManage
    ========================================================= */

        .eleve-dashboard-page {
            --el-navy: #0b1933;
            --el-navy-light: #142b50;
            --el-blue: #2563eb;
            --el-blue-light: #eaf1ff;
            --el-gold: #f2cc70;
            --el-text: #17243b;
            --el-muted: #718096;
            --el-border: #e6ebf2;
            --el-card: #ffffff;
            --el-soft: #f6f8fc;

            color: var(--el-text);
            padding: 24px;
            max-width: 100%;
        }

        /* HERO */

        .eleve-dashboard-hero {
            position: relative;
            overflow: hidden;
            padding: 34px 38px;
            margin-bottom: 23px;
            border-radius: 22px;
            background: linear-gradient(115deg, #0b1933 0%, #142e56 58%, #1d4b85 100%);
            color: #fff;
            box-shadow: 0 12px 30px rgba(11, 25, 51, .16);
        }

        .eleve-hero-content {
            position: relative;
            z-index: 2;
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 25px;
        }

        .eleve-hero-decoration {
            position: absolute;
            border-radius: 50%;
            pointer-events: none;
            border: 1px solid rgba(255, 255, 255, .08);
        }

        .eleve-hero-decoration-one {
            width: 280px;
            height: 280px;
            right: 12%;
            top: -170px;
            box-shadow:
                0 0 0 35px rgba(255, 255, 255, .025),
                0 0 0 70px rgba(255, 255, 255, .02);
        }

        .eleve-hero-decoration-two {
            width: 170px;
            height: 170px;
            right: -45px;
            bottom: -105px;
            background: rgba(242, 204, 112, .07);
        }

        .eleve-hero-eyebrow {
            display: inline-flex;
            align-items: center;
            gap: 9px;
            color: var(--el-gold);
            font-size: .72rem;
            font-weight: 800;
            letter-spacing: 1.7px;
            margin-bottom: 12px;
        }

        .eleve-hero-text h1 {
            color: #fff;
            font-size: clamp(1.65rem, 3vw, 2.15rem);
            font-weight: 800;
            letter-spacing: -.6px;
            margin: 0 0 9px;
        }

        .eleve-hero-text p {
            color: rgba(255, 255, 255, .75);
            margin: 0;
            font-size: .94rem;
            max-width: 650px;
        }

        .eleve-hero-icon {
            width: 90px;
            height: 90px;
            flex: 0 0 90px;
            display: flex;
            align-items: center;
            justify-content: center;
            border-radius: 23px;
            color: var(--el-gold);
            background: rgba(255, 255, 255, .09);
            border: 1px solid rgba(255, 255, 255, .18);
            font-size: 3rem;
        }

        /* PANNEAUX */

        .eleve-panel {
            background: var(--el-card);
            border: 1px solid var(--el-border);
            border-radius: 18px;
            box-shadow: 0 5px 20px rgba(20, 40, 75, .045);
            overflow: hidden;
            margin-bottom: 23px;
        }

        .eleve-panel-heading {
            display: flex;
            align-items: center;
            justify-content: space-between;
            flex-wrap: wrap;
            gap: 15px;
            padding: 22px 25px;
            border-bottom: 1px solid var(--el-border);
        }

        .eleve-heading-left {
            display: flex;
            align-items: center;
            gap: 13px;
        }

        .eleve-heading-icon {
            width: 43px;
            height: 43px;
            display: flex;
            align-items: center;
            justify-content: center;
            flex: 0 0 43px;
            border-radius: 13px;
            color: var(--el-blue);
            background: var(--el-blue-light);
            font-size: 1.15rem;
        }

        .eleve-panel-heading h2 {
            font-size: 1.02rem;
            font-weight: 800;
            color: var(--el-text);
            margin: 0 0 4px;
        }

        .eleve-panel-heading p {
            color: var(--el-muted);
            font-size: .8rem;
            margin: 0;
        }

        /* PROFIL */

        .eleve-profile-badge {
            display: inline-flex;
            align-items: center;
            gap: 7px;
            padding: 8px 13px;
            border-radius: 30px;
            color: #16834b;
            background: #e7f8ef;
            font-size: .75rem;
            font-weight: 800;
        }

        .eleve-profile-body {
            padding: 24px 25px;
        }

        .eleve-profile-identity {
            display: flex;
            align-items: center;
            gap: 15px;
            margin-bottom: 23px;
        }

        .eleve-profile-avatar {
            width: 58px;
            height: 58px;
            flex: 0 0 58px;
            display: flex;
            align-items: center;
            justify-content: center;
            border-radius: 17px;
            color: var(--el-blue);
            background: var(--el-blue-light);
            font-size: 1.8rem;
        }

        .eleve-profile-name h3 {
            color: var(--el-text);
            font-size: 1.15rem;
            font-weight: 850;
            margin: 0 0 5px;
        }

        .eleve-profile-name span {
            color: var(--el-muted);
            font-size: .78rem;
        }

        .eleve-profile-details {
            display: grid;
            grid-template-columns: repeat(2, minmax(0, 1fr));
            gap: 15px;
        }

        .eleve-detail-item {
            display: flex;
            align-items: center;
            gap: 12px;
            padding: 15px;
            border: 1px solid var(--el-border);
            background: var(--el-soft);
            border-radius: 13px;
        }

        .eleve-detail-icon {
            width: 42px;
            height: 42px;
            flex: 0 0 42px;
            display: flex;
            align-items: center;
            justify-content: center;
            border-radius: 12px;
            font-size: 1.1rem;
        }

        .icon-blue {
            color: #2563eb;
            background: #eaf1ff;
        }

        .icon-gold {
            color: #b98216;
            background: #fff6df;
        }

        .eleve-detail-label {
            display: block;
            color: var(--el-muted);
            font-size: .73rem;
            margin-bottom: 4px;
        }

        .eleve-detail-item strong {
            display: block;
            color: var(--el-text);
            font-size: .84rem;
            font-weight: 800;
        }

        /* TITRE DE SECTION */

        .eleve-section-heading {
            margin: 27px 0 17px;
        }

        .eleve-section-heading h2 {
            color: var(--el-text);
            font-size: 1.08rem;
            font-weight: 850;
            margin: 0 0 5px;
        }

        .eleve-section-heading p {
            color: var(--el-muted);
            font-size: .8rem;
            margin: 0;
        }

        /* CARTES STATISTIQUES */

        .eleve-overview-grid {
            display: grid;
            grid-template-columns: repeat(2, minmax(0, 1fr));
            gap: 17px;
            margin-bottom: 23px;
        }

        .eleve-overview-card {
            position: relative;
            display: flex;
            align-items: center;
            gap: 17px;
            min-height: 132px;
            padding: 23px;
            background: var(--el-card);
            border: 1px solid var(--el-border);
            border-radius: 17px;
            box-shadow: 0 4px 15px rgba(20, 40, 75, .035);
            transition: transform .2s ease, box-shadow .2s ease;
            overflow: hidden;
        }

        .eleve-overview-card:hover {
            transform: translateY(-3px);
            box-shadow: 0 9px 22px rgba(20, 40, 75, .08);
        }

        .eleve-overview-icon {
            width: 55px;
            height: 55px;
            flex: 0 0 55px;
            display: flex;
            align-items: center;
            justify-content: center;
            border-radius: 16px;
            font-size: 1.55rem;
        }

        .eleve-overview-content {
            position: relative;
            z-index: 1;
        }

        .eleve-overview-label {
            color: var(--el-muted);
            font-size: .82rem;
            font-weight: 750;
            margin-bottom: 4px;
        }

        .eleve-overview-number {
            color: var(--el-text);
            font-size: 2rem;
            line-height: 1.15;
            font-weight: 850;
            font-variant-numeric: tabular-nums;
        }

        .eleve-overview-description {
            color: var(--el-muted);
            font-size: .73rem;
            margin-top: 5px;
        }

        .eleve-overview-arrow {
            margin-left: auto;
            align-self: flex-start;
            width: 32px;
            height: 32px;
            display: flex;
            align-items: center;
            justify-content: center;
            border-radius: 9px;
            color: var(--el-blue);
            background: var(--el-blue-light);
            transition: transform .2s;
        }

        .eleve-overview-card:hover .eleve-overview-arrow {
            transform: translate(2px, -2px);
        }

        .eleve-card-link {
            position: absolute;
            inset: 0;
            z-index: 2;
        }

        /* ACCÈS RAPIDES */

        .eleve-access-grid {
            display: grid;
            grid-template-columns: repeat(2, minmax(0, 1fr));
            gap: 15px;
            padding: 22px 25px;
        }

        .eleve-access-item {
            display: flex;
            align-items: center;
            gap: 13px;
            padding: 17px;
            border: 1px solid var(--el-border);
            border-radius: 13px;
            background: var(--el-soft);
            text-decoration: none;
            transition: all .2s ease;
        }

        .eleve-access-item:hover {
            border-color: var(--el-blue);
            background: var(--el-blue-light);
            transform: translateY(-2px);
        }

        .eleve-access-icon {
            width: 45px;
            height: 45px;
            flex: 0 0 45px;
            display: flex;
            align-items: center;
            justify-content: center;
            border-radius: 13px;
            font-size: 1.25rem;
        }

        .eleve-access-text {
            min-width: 0;
        }

        .eleve-access-text strong {
            display: block;
            color: var(--el-text);
            font-size: .84rem;
            font-weight: 800;
            margin-bottom: 4px;
        }

        .eleve-access-text span {
            display: block;
            color: var(--el-muted);
            font-size: .73rem;
        }

        .eleve-access-chevron {
            margin-left: auto;
            color: var(--el-muted);
            font-size: .85rem;
        }

        /* =========================================================
       THÈME SOMBRE
    ========================================================= */

        html[data-app-theme="dark"] .eleve-dashboard-page {
            --el-text: #e7edf7;
            --el-muted: #a1aec2;
            --el-border: #2a3b54;
            --el-card: #17263d;
            --el-soft: #1d304b;
            --el-blue-light: #203b64;
        }

        html[data-app-theme="dark"] .eleve-dashboard-hero {
            background: linear-gradient(115deg, #101d32, #172d4d 60%, #1d416c);
        }

        html[data-app-theme="dark"] .eleve-profile-badge {
            color: #7ce0a7;
            background: #1b4536;
        }

        html[data-app-theme="dark"] .eleve-detail-icon.icon-blue,
        html[data-app-theme="dark"] .eleve-heading-icon {
            color: #8eb5ff;
            background: #203b64;
        }

        html[data-app-theme="dark"] .eleve-detail-icon.icon-gold {
            color: #f2cc70;
            background: #493c24;
        }

        /* ULTRA PRO */

        html[data-app-theme="ultra-pro"] .eleve-dashboard-page {
            --el-navy: #07162d;
            --el-blue: #3478f6;
            --el-gold: #e8bd62;
        }

        html[data-app-theme="ultra-pro"] .eleve-dashboard-hero {
            background: linear-gradient(115deg, #07162d 0%, #102d55 65%, #24558f 100%);
        }

        html[data-app-theme="ultra-pro"] .eleve-panel,
        html[data-app-theme="ultra-pro"] .eleve-overview-card {
            box-shadow: 0 7px 24px rgba(8, 26, 54, .075);
        }

        /* ÉMERAUDE */

        html[data-app-theme="emerald"] .eleve-dashboard-page {
            --el-blue: #0d936c;
            --el-blue-light: #e4f7ef;
        }

        html[data-app-theme="emerald"] .eleve-dashboard-hero {
            background: linear-gradient(115deg, #073c32 0%, #0b6650 60%, #15936d 100%);
        }

        html[data-app-theme="emerald"] .eleve-heading-icon,
        html[data-app-theme="emerald"] .eleve-detail-icon.icon-blue {
            color: #0d936c;
            background: #e4f7ef;
        }

        /* CRÈME PRESTIGE */

        html[data-app-theme="warm"] .eleve-dashboard-page {
            --el-text: #443626;
            --el-muted: #8a7965;
            --el-border: #e9ddc9;
            --el-card: #fffdf8;
            --el-soft: #f8f1e5;
            --el-blue: #946a2c;
            --el-blue-light: #f7edda;
        }

        html[data-app-theme="warm"] .eleve-dashboard-hero {
            background: linear-gradient(115deg, #392b20 0%, #665037 58%, #947344 100%);
        }

        html[data-app-theme="warm"] .eleve-heading-icon,
        html[data-app-theme="warm"] .eleve-detail-icon.icon-blue {
            color: #946a2c;
            background: #f7edda;
        }

        /* RESPONSIVE */

        @media (max-width: 768px) {
            .eleve-dashboard-page {
                padding: 14px;
            }

            .eleve-dashboard-hero {
                padding: 27px 23px;
                border-radius: 17px;
            }

            .eleve-hero-icon {
                width: 65px;
                height: 65px;
                flex-basis: 65px;
                font-size: 2rem;
            }

            .eleve-profile-details,
            .eleve-access-grid {
                grid-template-columns: 1fr;
            }

            .eleve-panel-heading {
                padding: 18px;
            }

            .eleve-profile-body {
                padding: 20px 18px;
            }

            .eleve-access-grid {
                padding: 18px;
            }
        }

        @media (max-width: 520px) {
            .eleve-dashboard-page {
                padding: 10px;
            }

            .eleve-dashboard-hero {
                padding: 23px 18px;
            }

            .eleve-hero-icon {
                display: none;
            }

            .eleve-hero-text h1 {
                font-size: 1.45rem;
            }

            .eleve-hero-text p {
                font-size: .82rem;
            }

            .eleve-overview-grid {
                grid-template-columns: 1fr;
                gap: 11px;
            }

            .eleve-overview-card {
                padding: 18px;
                min-height: 115px;
            }

            .eleve-profile-identity {
                align-items: flex-start;
            }

            .eleve-profile-name h3 {
                font-size: 1rem;
            }
        }
    </style>
@endsection
