@extends('layouts.app')

@section('content')
    <style>
        /* =========================================
           PARENT - DETAIL ANNONCE
        ========================================= */

        .parent-annonce-show {
            --annonce-primary: #2563eb;
            --annonce-navy: #0b1933;
            --annonce-gold: #d69e20;
            --annonce-muted: #718096;
            --annonce-border: #e5eaf2;
            color: #26344b;
        }

        .parent-annonce-show .announcement-top {
            display: flex;
            align-items: center;
            justify-content: space-between;
            flex-wrap: wrap;
            gap: 15px;
            margin-bottom: 25px;
        }

        .parent-annonce-show .announcement-heading {
            display: flex;
            align-items: center;
            gap: 13px;
        }

        .parent-annonce-show .announcement-heading-icon {
            width: 48px;
            height: 48px;
            display: flex;
            align-items: center;
            justify-content: center;
            border-radius: 15px;
            background: rgba(37, 99, 235, .1);
            color: #2563eb;
            font-size: 23px;
        }

        .parent-annonce-show .page-title {
            margin: 0;
            color: #0b1933;
            font-size: 1.4rem;
            font-weight: 800;
            letter-spacing: -.4px;
        }

        .parent-annonce-show .page-subtitle {
            margin: 4px 0 0;
            color: var(--annonce-muted);
            font-size: .88rem;
        }

        .parent-annonce-show .btn-back {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 8px;
            padding: 10px 17px;
            border-radius: 11px;
            font-weight: 650;
            transition: .2s ease;
        }

        .parent-annonce-show .btn-back:hover {
            transform: translateY(-2px);
        }

        /* Carte principale */

        .parent-annonce-show .announcement-card {
            border: 1px solid var(--annonce-border);
            border-radius: 20px;
            overflow: hidden;
            background: #fff;
            box-shadow: 0 12px 35px rgba(15, 23, 42, .065);
        }

        .parent-annonce-show .announcement-banner {
            position: relative;
            padding: 28px 32px;
            color: #fff;
            background: linear-gradient(120deg, #0b1933, #1d477d);
            overflow: hidden;
        }

        .parent-annonce-show .announcement-banner::after {
            content: "";
            position: absolute;
            width: 180px;
            height: 180px;
            right: -45px;
            top: -90px;
            border: 25px solid rgba(255, 255, 255, .055);
            border-radius: 50%;
            pointer-events: none;
        }

        .parent-annonce-show .banner-label {
            display: inline-flex;
            align-items: center;
            gap: 8px;
            margin-bottom: 12px;
            color: #f5d47d;
            font-size: .78rem;
            font-weight: 750;
            text-transform: uppercase;
            letter-spacing: 1px;
        }

        .parent-annonce-show .banner-title {
            position: relative;
            z-index: 1;
            margin: 0;
            color: #fff;
            font-size: 1.65rem;
            font-weight: 850;
            line-height: 1.35;
        }

        .parent-annonce-show .announcement-body {
            padding: 30px 32px;
        }

        /* Métadonnées */

        .parent-annonce-show .announcement-meta {
            display: flex;
            align-items: center;
            flex-wrap: wrap;
            gap: 12px;
            margin-bottom: 25px;
        }

        .parent-annonce-show .category-badge {
            display: inline-flex;
            align-items: center;
            gap: 7px;
            padding: 8px 13px;
            border-radius: 9px;
            background: #eff6ff;
            color: #1d4ed8;
            font-size: .78rem;
            font-weight: 750;
        }

        .parent-annonce-show .published-badge {
            display: inline-flex;
            align-items: center;
            gap: 7px;
            padding: 8px 13px;
            border-radius: 9px;
            background: #dcfce7;
            color: #166534;
            font-size: .78rem;
            font-weight: 750;
        }

        .parent-annonce-show .date-information {
            display: flex;
            align-items: center;
            gap: 9px;
            color: #718096;
            font-size: .84rem;
            margin-bottom: 22px;
        }

        .parent-annonce-show .date-information i {
            color: var(--annonce-gold);
            font-size: 17px;
        }

        .parent-annonce-show .announcement-divider {
            border: 0;
            border-top: 1px solid var(--annonce-border);
            opacity: 1;
            margin: 22px 0;
        }

        /* Contenu */

        .parent-annonce-show .announcement-content {
            color: #34445b;
            font-size: .97rem;
            line-height: 1.95;
            white-space: pre-line;
            overflow-wrap: anywhere;
        }

        /* Pied de page */

        .parent-annonce-show .announcement-footer {
            display: flex;
            align-items: center;
            justify-content: space-between;
            flex-wrap: wrap;
            gap: 15px;
            margin-top: 28px;
            padding-top: 20px;
            border-top: 1px solid var(--annonce-border);
        }

        .parent-annonce-show .official-message {
            display: flex;
            align-items: center;
            gap: 9px;
            color: #718096;
            font-size: .82rem;
        }

        .parent-annonce-show .official-message i {
            color: var(--annonce-gold);
            font-size: 18px;
        }

        .parent-annonce-show .btn-return {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 8px;
            padding: 11px 19px;
            border: 0;
            border-radius: 11px;
            background: linear-gradient(135deg, #2563eb, #1746a2);
            color: #fff;
            font-size: .86rem;
            font-weight: 750;
            text-decoration: none;
            box-shadow: 0 5px 13px rgba(37, 99, 235, .2);
            transition: .2s ease;
        }

        .parent-annonce-show .btn-return:hover {
            color: #fff;
            transform: translateY(-2px);
            box-shadow: 0 8px 18px rgba(37, 99, 235, .25);
        }

        /* =========================================
           THEME SOMBRE
        ========================================= */

        html[data-app-theme="dark"] .parent-annonce-show {
            color: #e2e8f0;
        }

        html[data-app-theme="dark"] .parent-annonce-show .page-title {
            color: #f8fafc;
        }

        html[data-app-theme="dark"] .parent-annonce-show .page-subtitle {
            color: #aab8cc;
        }

        html[data-app-theme="dark"] .parent-annonce-show .announcement-card {
            background: #111827;
            border-color: #263449;
        }

        html[data-app-theme="dark"] .parent-annonce-show .announcement-banner {
            background: linear-gradient(120deg, #101827, #1e3a5f);
        }

        html[data-app-theme="dark"] .parent-annonce-show .announcement-content {
            color: #e2e8f0;
        }

        html[data-app-theme="dark"] .parent-annonce-show .date-information,
        html[data-app-theme="dark"] .parent-annonce-show .official-message {
            color: #aab8cc;
        }

        html[data-app-theme="dark"] .parent-annonce-show .announcement-divider,
        html[data-app-theme="dark"] .parent-annonce-show .announcement-footer {
            border-color: #334155;
        }

        html[data-app-theme="dark"] .parent-annonce-show .category-badge {
            background: #1e3a5f;
            color: #93c5fd;
        }

        html[data-app-theme="dark"] .parent-annonce-show .published-badge {
            background: #14532d;
            color: #bbf7d0;
        }

        html[data-app-theme="dark"] .parent-annonce-show .btn-back {
            color: #cbd5e1;
            border-color: #475569;
        }

        /* =========================================
           THEME ULTRA PRO
        ========================================= */

        html[data-app-theme="ultra-pro"] .parent-annonce-show .announcement-card {
            border-color: rgba(37, 99, 235, .13);
            box-shadow: 0 15px 40px rgba(15, 23, 42, .08);
        }

        html[data-app-theme="ultra-pro"] .parent-annonce-show .announcement-banner {
            background: linear-gradient(120deg, #101d36, #234879);
        }

        /* =========================================
           THEME EMERAUDE
        ========================================= */

        html[data-app-theme="emerald"] .parent-annonce-show .announcement-card {
            background: #f8fcfa;
            border-color: #d1e7dd;
        }

        html[data-app-theme="emerald"] .parent-annonce-show .announcement-banner {
            background: linear-gradient(120deg, #104536, #176b50);
        }

        html[data-app-theme="emerald"] .parent-annonce-show .banner-label {
            color: #a7f3d0;
        }

        html[data-app-theme="emerald"] .parent-annonce-show .announcement-content {
            color: #174536;
        }

        html[data-app-theme="emerald"] .parent-annonce-show .category-badge {
            background: #d1fae5;
            color: #065f46;
        }

        html[data-app-theme="emerald"] .parent-annonce-show .announcement-divider,
        html[data-app-theme="emerald"] .parent-annonce-show .announcement-footer {
            border-color: #d1e7dd;
        }

        html[data-app-theme="emerald"] .parent-annonce-show .btn-return {
            background: linear-gradient(135deg, #16845e, #116044);
        }

        /* =========================================
           THEME CREME PRESTIGE
        ========================================= */

        html[data-app-theme="warm"] .parent-annonce-show .announcement-card {
            background: #fffdf9;
            border-color: #e7e0d5;
        }

        html[data-app-theme="warm"] .parent-annonce-show .announcement-banner {
            background: linear-gradient(120deg, #463724, #705638);
        }

        html[data-app-theme="warm"] .parent-annonce-show .banner-label {
            color: #f5d9a7;
        }

        html[data-app-theme="warm"] .parent-annonce-show .announcement-content {
            color: #51402d;
        }

        html[data-app-theme="warm"] .parent-annonce-show .page-title {
            color: #51402d;
        }

        html[data-app-theme="warm"] .parent-annonce-show .category-badge {
            background: #f5ead7;
            color: #805c32;
        }

        html[data-app-theme="warm"] .parent-annonce-show .announcement-divider,
        html[data-app-theme="warm"] .parent-annonce-show .announcement-footer {
            border-color: #e7e0d5;
        }

        html[data-app-theme="warm"] .parent-annonce-show .btn-return {
            background: linear-gradient(135deg, #8b6538, #624626);
        }

        /* =========================================
           RESPONSIVE
        ========================================= */

        @media (max-width: 768px) {

            .parent-annonce-show .announcement-top {
                align-items: flex-start;
            }

            .parent-annonce-show .page-title {
                font-size: 1.2rem;
            }

            .parent-annonce-show .announcement-banner {
                padding: 23px 20px;
            }

            .parent-annonce-show .banner-title {
                font-size: 1.35rem;
            }

            .parent-annonce-show .announcement-body {
                padding: 23px 20px;
            }

            .parent-annonce-show .announcement-content {
                font-size: .92rem;
            }

        }

        @media (max-width: 576px) {

            .parent-annonce-show .btn-back {
                width: 100%;
            }

            .parent-annonce-show .announcement-footer {
                align-items: stretch;
                flex-direction: column;
            }

            .parent-annonce-show .btn-return {
                width: 100%;
            }

        }
    </style>

    <div class="container-fluid py-4 parent-annonce-show">

        {{-- EN-TETE --}}
        <div class="announcement-top">

            <div class="announcement-heading">

                <div class="announcement-heading-icon">
                    <i class="bi bi-megaphone-fill"></i>
                </div>

                <div>
                    <h2 class="page-title">
                        Détail de l'annonce
                    </h2>

                    <p class="page-subtitle">
                        Communication officielle de votre établissement.
                    </p>
                </div>

            </div>

            <a href="{{ route('parent.annonces.index') }}" class="btn btn-outline-secondary btn-back">

                <i class="bi bi-arrow-left"></i>
                Retour aux annonces

            </a>

        </div>

        {{-- ANNONCE --}}
        <div class="announcement-card">

            {{-- BANNIERE --}}
            <div class="announcement-banner">

                <div class="banner-label">
                    <i class="bi bi-megaphone"></i>
                    Communication de l'établissement
                </div>

                <h1 class="banner-title">
                    {{ $annonce->titre }}
                </h1>

            </div>

            <div class="announcement-body">

                {{-- INFORMATIONS --}}
                <div class="announcement-meta">

                    <span class="category-badge">
                        <i class="bi bi-tag-fill"></i>
                        {{ ucfirst($annonce->categorie) }}
                    </span>

                    <span class="published-badge">
                        <i class="bi bi-check-circle-fill"></i>
                        Publiée
                    </span>

                </div>

                {{-- DATE --}}
                <div class="date-information">

                    <i class="bi bi-calendar3"></i>

                    <span>
                        Publiée le
                        {{ $annonce->date_publication?->format('d/m/Y à H:i') ?? 'Date non disponible' }}
                    </span>

                </div>

                <hr class="announcement-divider">

                {{-- CONTENU DE L'ANNONCE --}}
                <div class="announcement-content">
                    {{ $annonce->contenu }}
                </div>

                {{-- PIED DE PAGE --}}
                <div class="announcement-footer">

                    <div class="official-message">

                        <i class="bi bi-building-fill"></i>

                        Communication officielle de l'école

                    </div>

                    <a href="{{ route('parent.annonces.index') }}" class="btn-return">

                        <i class="bi bi-arrow-left"></i>
                        Retour à la liste

                    </a>

                </div>

            </div>

        </div>

    </div>
@endsection
