@extends('layouts.app')

@section('content')
    <div class="enseignant-show-page">

        <style>
            /* =====================================================
               ENSEIGNANTS - FICHE DETAILLEE PREMIUM
            ===================================================== */

            .enseignant-show-page {
                --show-navy: #0b1933;
                --show-navy-light: #142e56;
                --show-hero-start: #0b1933;
                --show-hero-middle: #142e56;
                --show-hero-end: #1d4b85;
                --show-hero-accent: #f2cc70;
                --show-blue: #2563eb;
                --show-blue-soft: #eaf1ff;
                --show-bg: #f6f8fc;
                --show-surface: #ffffff;
                --show-soft: #f6f8fc;
                --show-text: #26364d;
                --show-heading: #17243b;
                --show-muted: #718096;
                --show-border: #e6ebf2;
                --show-success: #15966e;
                --show-success-soft: #e2f6ed;
                --show-danger: #dc5454;
                --show-danger-soft: #fff0f0;
                --show-shadow: 0 8px 28px rgba(30, 50, 80, .07);

                min-height: 100vh;
                padding: 26px;
                background: var(--show-bg);
                color: var(--show-text);
            }

            .enseignant-show-page *,
            .enseignant-show-page *::before,
            .enseignant-show-page *::after {
                box-sizing: border-box;
            }

            /* =====================================================
               THEME PAR DEFAUT
            ===================================================== */

            html[data-app-theme="default"] .enseignant-show-page {
                --show-hero-start: #0b1933;
                --show-hero-middle: #142e56;
                --show-hero-end: #1d4b85;
                --show-hero-accent: #f2cc70;
            }

            /* =====================================================
               MODE SOMBRE
            ===================================================== */

            html[data-app-theme="dark"] .enseignant-show-page {
                --show-navy: #0b1220;
                --show-navy-light: #1e293b;
                --show-hero-start: #111827;
                --show-hero-middle: #1e293b;
                --show-hero-end: #334155;
                --show-hero-accent: #93c5fd;
                --show-blue: #5799ef;
                --show-blue-soft: #263e5f;
                --show-bg: #111827;
                --show-surface: #1e293b;
                --show-soft: #263449;
                --show-text: #dce5f1;
                --show-heading: #f1f5f9;
                --show-muted: #a0aec0;
                --show-border: #35445b;
                --show-success: #45c99a;
                --show-success-soft: #193f36;
                --show-danger: #ff8585;
                --show-danger-soft: #482b32;
                --show-shadow: 0 8px 28px rgba(0, 0, 0, .20);
            }

            /* =====================================================
               ULTRA PRO
            ===================================================== */

            html[data-app-theme="ultra-pro"] .enseignant-show-page {
                --show-hero-start: #101d35;
                --show-hero-middle: #21477f;
                --show-hero-end: #315fa9;
                --show-hero-accent: #f2cc70;
                --show-bg: #eef2f8;
                --show-surface: #ffffff;
                --show-soft: #f5f7fb;
                --show-text: #29364b;
                --show-heading: #101d35;
                --show-muted: #748198;
                --show-border: #dce4ef;
                --show-blue: #315fa9;
                --show-blue-soft: #e8effb;
                --show-success: #16845f;
                --show-success-soft: #e0f3ea;
                --show-danger: #cc5151;
                --show-danger-soft: #fff0f0;
                --show-shadow: 0 12px 32px rgba(21, 42, 75, .10);
            }

            /* =====================================================
               EMERALD
            ===================================================== */

            html[data-app-theme="emerald"] .enseignant-show-page {
                --show-hero-start: #103c32;
                --show-hero-middle: #087653;
                --show-hero-end: #15966e;
                --show-hero-accent: #b9f3d5;
                --show-bg: #edf7f3;
                --show-surface: #ffffff;
                --show-soft: #f3faf7;
                --show-text: #23463d;
                --show-heading: #153c31;
                --show-muted: #718d82;
                --show-border: #d5e9df;
                --show-blue: #15966e;
                --show-blue-soft: #e0f5ec;
                --show-success: #12845f;
                --show-success-soft: #e0f5ec;
                --show-danger: #c94f59;
                --show-danger-soft: #fff0f0;
                --show-shadow: 0 8px 28px rgba(20, 100, 75, .08);
            }

            /* =====================================================
               WARM
            ===================================================== */

            html[data-app-theme="warm"] .enseignant-show-page {
                --show-hero-start: #49301e;
                --show-hero-middle: #80532e;
                --show-hero-end: #b77c40;
                --show-hero-accent: #ffe0a8;
                --show-bg: #f8f3ed;
                --show-surface: #fffdf9;
                --show-soft: #faf5ed;
                --show-text: #554438;
                --show-heading: #392b20;
                --show-muted: #958474;
                --show-border: #eadfd2;
                --show-blue: #b77c40;
                --show-blue-soft: #f8ead8;
                --show-success: #4b916c;
                --show-success-soft: #e7f3e9;
                --show-danger: #c85c55;
                --show-danger-soft: #fff0ec;
                --show-shadow: 0 8px 28px rgba(90, 60, 30, .07);
            }

            /* =====================================================
               HERO
            ===================================================== */

            .enseignant-show-page .show-hero {
                position: relative;
                overflow: hidden;
                display: flex;
                align-items: center;
                justify-content: space-between;
                gap: 22px;
                padding: 30px;
                margin-bottom: 25px;
                border-radius: 22px;
                color: #fff;
                background: linear-gradient(120deg,
                        var(--show-hero-start) 0%,
                        var(--show-hero-middle) 55%,
                        var(--show-hero-end) 100%);
                box-shadow: 0 12px 30px rgba(11, 25, 51, .18);
                transition: background .25s ease;
            }

            .enseignant-show-page .show-hero::before {
                content: "";
                position: absolute;
                width: 270px;
                height: 270px;
                top: -165px;
                right: 13%;
                border: 35px solid rgba(255, 255, 255, .08);
                border-radius: 50%;
            }

            .enseignant-show-page .show-hero::after {
                content: "";
                position: absolute;
                width: 180px;
                height: 180px;
                right: -70px;
                bottom: -115px;
                border: 25px solid var(--show-hero-accent);
                opacity: .15;
                border-radius: 50%;
            }

            .enseignant-show-page .show-hero-content,
            .enseignant-show-page .show-hero-actions {
                position: relative;
                z-index: 1;
            }

            .enseignant-show-page .show-eyebrow {
                display: inline-flex;
                align-items: center;
                gap: 8px;
                margin-bottom: 10px;
                color: var(--show-hero-accent);
                font-size: 11px;
                font-weight: 800;
                letter-spacing: 1.3px;
                text-transform: uppercase;
            }

            .enseignant-show-page .show-hero h2 {
                margin: 0 0 9px;
                color: #fff;
                font-size: 26px;
                font-weight: 850;
            }

            .enseignant-show-page .show-hero p {
                margin: 0;
                color: rgba(255, 255, 255, .82);
                font-size: 14px;
            }

            .enseignant-show-page .show-hero-actions {
                display: flex;
                align-items: center;
                gap: 12px;
            }

            .enseignant-show-page .show-back-btn {
                display: inline-flex;
                align-items: center;
                justify-content: center;
                gap: 8px;
                padding: 11px 17px;
                border: 1px solid rgba(255, 255, 255, .28);
                border-radius: 11px;
                color: #fff;
                background: rgba(255, 255, 255, .10);
                text-decoration: none;
                font-size: 13px;
                font-weight: 700;
                transition: .2s;
            }

            .enseignant-show-page .show-back-btn:hover {
                color: #fff;
                background: rgba(255, 255, 255, .20);
                transform: translateY(-2px);
            }

            .enseignant-show-page .show-hero-icon {
                width: 58px;
                height: 58px;
                display: flex;
                align-items: center;
                justify-content: center;
                border: 1px solid rgba(255, 255, 255, .17);
                border-radius: 17px;
                color: var(--show-hero-accent);
                background: rgba(255, 255, 255, .10);
                font-size: 27px;
            }

            /* ALERT */

            .enseignant-show-page .show-alert {
                padding: 14px 18px;
                margin-bottom: 20px;
                border-radius: 12px;
                font-size: 13px;
            }

            /* MAIN CARD */

            .enseignant-show-page .show-card {
                overflow: hidden;
                border: 1px solid var(--show-border);
                border-radius: 19px;
                background: var(--show-surface);
                box-shadow: var(--show-shadow);
            }

            .enseignant-show-page .show-card-header {
                display: flex;
                align-items: center;
                justify-content: space-between;
                gap: 15px;
                padding: 20px 25px;
                border-bottom: 1px solid var(--show-border);
                background: var(--show-soft);
            }

            .enseignant-show-page .show-card-heading {
                display: flex;
                align-items: center;
                gap: 12px;
            }

            .enseignant-show-page .show-card-icon {
                width: 43px;
                height: 43px;
                display: flex;
                align-items: center;
                justify-content: center;
                border-radius: 13px;
                color: var(--show-blue);
                background: var(--show-blue-soft);
                font-size: 20px;
            }

            .enseignant-show-page .show-card-header h5 {
                margin: 0;
                color: var(--show-heading);
                font-size: 16px;
                font-weight: 800;
            }

            .enseignant-show-page .show-card-header small {
                display: block;
                margin-top: 4px;
                color: var(--show-muted);
                font-size: 12px;
            }

            .enseignant-show-page .show-record-badge {
                display: inline-flex;
                align-items: center;
                gap: 6px;
                padding: 8px 12px;
                border-radius: 30px;
                color: var(--show-blue);
                background: var(--show-blue-soft);
                font-size: 11px;
                font-weight: 800;
                white-space: nowrap;
            }

            .enseignant-show-page .show-card-body {
                padding: 27px;
            }

            /* PROFILE */

            .enseignant-show-page .teacher-profile {
                position: relative;
                display: flex;
                align-items: center;
                gap: 25px;
                padding: 24px;
                margin-bottom: 29px;
                border: 1px solid var(--show-border);
                border-radius: 16px;
                background: var(--show-soft);
            }

            .enseignant-show-page .teacher-photo {
                width: 132px;
                height: 132px;
                flex-shrink: 0;
                display: flex;
                align-items: center;
                justify-content: center;
                overflow: hidden;
                border: 4px solid var(--show-surface);
                border-radius: 50%;
                background: var(--show-blue-soft);
                box-shadow: 0 5px 18px rgba(30, 50, 80, .12);
            }

            .enseignant-show-page .teacher-photo img {
                width: 100%;
                height: 100%;
                object-fit: cover;
            }

            .enseignant-show-page .teacher-photo i {
                color: var(--show-blue);
                font-size: 62px;
            }

            .enseignant-show-page .teacher-identity {
                min-width: 0;
            }

            .enseignant-show-page .teacher-identity h3 {
                margin: 0 0 10px;
                color: var(--show-heading);
                font-size: 25px;
                font-weight: 850;
                overflow-wrap: anywhere;
            }

            .enseignant-show-page .teacher-matricule {
                display: inline-flex;
                align-items: center;
                gap: 7px;
                margin-bottom: 13px;
                color: var(--show-muted);
                font-size: 13px;
            }

            .enseignant-show-page .teacher-matricule strong {
                color: var(--show-heading);
            }

            .enseignant-show-page .teacher-status {
                display: inline-flex;
                align-items: center;
                gap: 8px;
                padding: 8px 13px;
                border-radius: 30px;
                font-size: 12px;
                font-weight: 800;
            }

            .enseignant-show-page .teacher-status.active {
                color: var(--show-success);
                background: var(--show-success-soft);
            }

            .enseignant-show-page .teacher-status.inactive {
                color: var(--show-danger);
                background: var(--show-danger-soft);
            }

            .enseignant-show-page .status-dot {
                width: 7px;
                height: 7px;
                border-radius: 50%;
                background: currentColor;
            }

            /* INFORMATION SECTIONS */

            .enseignant-show-page .show-section {
                margin-top: 28px;
            }

            .enseignant-show-page .show-section-title {
                display: flex;
                align-items: center;
                gap: 11px;
                padding-bottom: 13px;
                margin-bottom: 17px;
                border-bottom: 1px solid var(--show-border);
                color: var(--show-heading);
                font-size: 15px;
                font-weight: 850;
            }

            .enseignant-show-page .show-section-title i {
                width: 34px;
                height: 34px;
                display: flex;
                align-items: center;
                justify-content: center;
                border-radius: 10px;
                color: var(--show-blue);
                background: var(--show-blue-soft);
                font-size: 16px;
            }

            .enseignant-show-page .info-grid {
                display: grid;
                grid-template-columns: repeat(2, minmax(0, 1fr));
                gap: 14px;
            }

            .enseignant-show-page .info-item {
                min-width: 0;
                padding: 17px;
                border: 1px solid var(--show-border);
                border-radius: 13px;
                background: var(--show-surface);
                transition: .2s;
            }

            .enseignant-show-page .info-item:hover {
                border-color: var(--show-blue);
                box-shadow: 0 5px 15px rgba(37, 99, 235, .06);
                transform: translateY(-2px);
            }

            .enseignant-show-page .info-label {
                display: flex;
                align-items: center;
                gap: 8px;
                margin-bottom: 9px;
                color: var(--show-muted);
                font-size: 11px;
                font-weight: 800;
                text-transform: uppercase;
                letter-spacing: .35px;
            }

            .enseignant-show-page .info-label i {
                color: var(--show-blue);
                font-size: 15px;
            }

            .enseignant-show-page .info-value {
                overflow-wrap: anywhere;
                color: var(--show-heading);
                font-size: 14px;
                font-weight: 700;
            }

            .enseignant-show-page .info-value.empty {
                color: var(--show-muted);
                font-weight: 500;
                font-style: italic;
            }

            /* ACTIONS */

            .enseignant-show-page .show-actions {
                display: flex;
                align-items: center;
                justify-content: space-between;
                flex-wrap: wrap;
                gap: 15px;
                padding-top: 23px;
                margin-top: 29px;
                border-top: 1px solid var(--show-border);
            }

            .enseignant-show-page .show-actions-note {
                color: var(--show-muted);
                font-size: 12px;
            }

            .enseignant-show-page .show-actions-buttons {
                display: flex;
                flex-wrap: wrap;
                gap: 10px;
            }

            .enseignant-show-page .show-action-btn {
                display: inline-flex;
                align-items: center;
                justify-content: center;
                gap: 8px;
                padding: 11px 17px;
                border-radius: 10px;
                text-decoration: none;
                font-size: 13px;
                font-weight: 750;
                transition: .2s;
            }

            .enseignant-show-page .show-edit-btn {
                border: 1px solid var(--show-blue);
                color: #fff;
                background: var(--show-blue);
                box-shadow: 0 4px 12px rgba(37, 99, 235, .16);
            }

            .enseignant-show-page .show-edit-btn:hover {
                border-color: var(--show-navy);
                color: #fff;
                background: var(--show-navy);
                transform: translateY(-2px);
            }

            .enseignant-show-page .show-list-btn {
                border: 1px solid var(--show-border);
                color: var(--show-text);
                background: var(--show-surface);
            }

            .enseignant-show-page .show-list-btn:hover {
                color: var(--show-heading);
                background: var(--show-soft);
                transform: translateY(-2px);
            }

            /* RESPONSIVE */

            @media (max-width: 768px) {
                .enseignant-show-page {
                    padding: 16px;
                }

                .enseignant-show-page .show-hero {
                    padding: 23px;
                }

                .enseignant-show-page .show-hero h2 {
                    font-size: 21px;
                }

                .enseignant-show-page .show-card-body {
                    padding: 19px;
                }

                .enseignant-show-page .show-card-header {
                    padding: 16px 18px;
                }

                .enseignant-show-page .teacher-profile {
                    gap: 18px;
                    padding: 18px;
                }

                .enseignant-show-page .teacher-photo {
                    width: 108px;
                    height: 108px;
                }

                .enseignant-show-page .teacher-identity h3 {
                    font-size: 20px;
                }
            }

            @media (max-width: 576px) {
                .enseignant-show-page .show-hero {
                    align-items: flex-start;
                    flex-direction: column;
                }

                .enseignant-show-page .show-hero-actions {
                    width: 100%;
                }

                .enseignant-show-page .show-hero-icon {
                    display: none;
                }

                .enseignant-show-page .show-back-btn {
                    width: 100%;
                }

                .enseignant-show-page .show-record-badge {
                    display: none;
                }

                .enseignant-show-page .teacher-profile {
                    flex-direction: column;
                    text-align: center;
                }

                .enseignant-show-page .teacher-identity {
                    width: 100%;
                }

                .enseignant-show-page .info-grid {
                    grid-template-columns: 1fr;
                }

                .enseignant-show-page .show-actions {
                    align-items: stretch;
                    flex-direction: column;
                }

                .enseignant-show-page .show-actions-buttons {
                    width: 100%;
                }

                .enseignant-show-page .show-action-btn {
                    flex: 1;
                }
            }
        </style>

        {{-- HERO --}}
        <div class="show-hero">
            <div class="show-hero-content">
                <div class="show-eyebrow">
                    <i class="bi bi-mortarboard-fill"></i>
                    Gestion du personnel
                </div>

                <h2>
                    <i class="bi bi-person-vcard me-2"></i>
                    Fiche de l'enseignant
                </h2>

                <p>
                    Consultez les informations personnelles et professionnelles de cet enseignant.
                </p>
            </div>

            <div class="show-hero-actions">
                <a href="{{ route('enseignants.index') }}" class="show-back-btn">
                    <i class="bi bi-arrow-left"></i>
                    Retour Ã  la liste
                </a>

                <div class="show-hero-icon">
                    <i class="bi bi-person-badge"></i>
                </div>
            </div>
        </div>

        {{-- MESSAGE DE SUCCÃˆS --}}
        @if (session('success'))
            <div class="alert alert-success show-alert">
                <i class="bi bi-check-circle-fill me-2"></i>
                {{ session('success') }}
            </div>
        @endif

        {{-- FICHE --}}
        <div class="show-card">

            <div class="show-card-header">
                <div class="show-card-heading">
                    <div class="show-card-icon">
                        <i class="bi bi-person-lines-fill"></i>
                    </div>

                    <div>
                        <h5>Informations de l'enseignant</h5>
                        <small>Fiche dÃ©taillÃ©e et renseignements personnels</small>
                    </div>
                </div>

                <span class="show-record-badge">
                    <i class="bi bi-shield-check"></i>
                    Fiche enregistrÃ©e
                </span>
            </div>

            <div class="show-card-body">

                {{-- PROFIL --}}
                <div class="teacher-profile">
                    <div class="teacher-photo">
                        @if ($enseignant->photo)
                            <img src="{{ $enseignant->photo_url }}"
                                alt="Photo de {{ $enseignant->prenom }} {{ $enseignant->nom }}">
                        @else
                            <i class="bi bi-person-fill"></i>
                        @endif
                    </div>

                    <div class="teacher-identity">
                        <h3>{{ $enseignant->nom }} {{ $enseignant->prenom }}</h3>

                        <div class="teacher-matricule">
                            <i class="bi bi-person-badge"></i>
                            Matricule :
                            <strong>{{ $enseignant->matricule ?: 'Non renseignÃ©' }}</strong>
                        </div>

                        <div>
                            @if ($enseignant->statut === 'actif')
                                <span class="teacher-status active">
                                    <span class="status-dot"></span>
                                    Enseignant actif
                                </span>
                            @else
                                <span class="teacher-status inactive">
                                    <span class="status-dot"></span>
                                    Enseignant inactif
                                </span>
                            @endif
                        </div>
                    </div>
                </div>

                {{-- INFORMATIONS PERSONNELLES --}}
                <div class="show-section">
                    <div class="show-section-title">
                        <i class="bi bi-person-circle"></i>
                        Informations personnelles
                    </div>

                    <div class="info-grid">

                        <div class="info-item">
                            <div class="info-label">
                                <i class="bi bi-gender-ambiguous"></i>
                                Sexe
                            </div>
                            <div class="info-value {{ !$enseignant->sexe ? 'empty' : '' }}">
                                {{ $enseignant->sexe ?: 'Non renseignÃ©' }}
                            </div>
                        </div>

                        <div class="info-item">
                            <div class="info-label">
                                <i class="bi bi-calendar-event"></i>
                                Date de naissance
                            </div>
                            <div class="info-value {{ !$enseignant->date_naissance ? 'empty' : '' }}">
                                {{ $enseignant->date_naissance?->format('d/m/Y') ?? 'Non renseignÃ©e' }}
                            </div>
                        </div>

                        <div class="info-item">
                            <div class="info-label">
                                <i class="bi bi-telephone"></i>
                                TÃ©lÃ©phone
                            </div>
                            <div class="info-value {{ !$enseignant->telephone ? 'empty' : '' }}">
                                {{ $enseignant->telephone ?: 'Non renseignÃ©' }}
                            </div>
                        </div>

                        <div class="info-item">
                            <div class="info-label">
                                <i class="bi bi-envelope"></i>
                                Adresse e-mail
                            </div>
                            <div class="info-value {{ !$enseignant->email ? 'empty' : '' }}">
                                {{ $enseignant->email ?: 'Non renseignÃ©e' }}
                            </div>
                        </div>

                        <div class="info-item">
                            <div class="info-label">
                                <i class="bi bi-geo-alt"></i>
                                Adresse
                            </div>
                            <div class="info-value {{ !$enseignant->adresse ? 'empty' : '' }}">
                                {{ $enseignant->adresse ?: 'Non renseignÃ©e' }}
                            </div>
                        </div>

                    </div>
                </div>

                {{-- INFORMATIONS PROFESSIONNELLES --}}
                <div class="show-section">
                    <div class="show-section-title">
                        <i class="bi bi-briefcase"></i>
                        Informations professionnelles
                    </div>

                    <div class="info-grid">

                        <div class="info-item">
                            <div class="info-label">
                                <i class="bi bi-award"></i>
                                DiplÃ´me
                            </div>
                            <div class="info-value {{ !$enseignant->diplome ? 'empty' : '' }}">
                                {{ $enseignant->diplome ?: 'Non renseignÃ©' }}
                            </div>
                        </div>

                        <div class="info-item">
                            <div class="info-label">
                                <i class="bi bi-book"></i>
                                SpÃ©cialitÃ©
                            </div>
                            <div class="info-value {{ !$enseignant->specialite ? 'empty' : '' }}">
                                {{ $enseignant->specialite ?: 'Non renseignÃ©e' }}
                            </div>
                        </div>

                        <div class="info-item">
                            <div class="info-label">
                                <i class="bi bi-calendar-check"></i>
                                Date de recrutement
                            </div>
                            <div class="info-value {{ !$enseignant->date_recrutement ? 'empty' : '' }}">
                                {{ $enseignant->date_recrutement?->format('d/m/Y') ?? 'Non renseignÃ©e' }}
                            </div>
                        </div>

                        <div class="info-item">
                            <div class="info-label">
                                <i class="bi bi-person-badge"></i>
                                Matricule
                            </div>
                            <div class="info-value {{ !$enseignant->matricule ? 'empty' : '' }}">
                                {{ $enseignant->matricule ?: 'Non renseignÃ©' }}
                            </div>
                        </div>

                    </div>
                </div>

                {{-- ACTIONS --}}
                <div class="show-actions">
                    <div class="show-actions-note">
                        <i class="bi bi-info-circle me-1"></i>
                        Consultez ou modifiez les informations de cette fiche.
                    </div>

                    <div class="show-actions-buttons">
                        <a href="{{ route('enseignants.index') }}" class="show-action-btn show-list-btn">
                            <i class="bi bi-list-ul"></i>
                            Retour Ã  la liste
                        </a>

                        <a href="{{ route('enseignants.edit', $enseignant) }}" class="show-action-btn show-edit-btn">
                            <i class="bi bi-pencil-square"></i>
                            Modifier la fiche
                        </a>
                    </div>
                </div>

            </div>
        </div>

    </div>
@endsection

