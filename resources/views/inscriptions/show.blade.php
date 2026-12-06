@extends('layouts.app')

@section('content')
    <div class="container-fluid py-4 inscription-show-page">

        <style>
            /* =====================================================
               1. VARIABLES GÉNÉRALES
            ===================================================== */

            .inscription-show-page {
                --show-navy: #0b1933;
                --show-blue: #245db5;
                --show-gold: #f2cc70;

                --show-text: #26364b;
                --show-muted: #7b899b;
                --show-border: #e5ebf3;
                --show-card: #ffffff;
                --show-soft: #f5f8fc;

                --show-hero-bg: linear-gradient(115deg,
                        #0b1933 0%,
                        #142e56 58%,
                        #1d4b85 100%);

                --show-accent: #245db5;
                --show-accent-soft: #eaf1ff;
                --show-accent-border: #dce7fa;

                --show-shadow: 0 8px 28px rgba(20, 40, 75, .055);

                color: var(--show-text);
            }

            .show-inscription {
                max-width: 1250px;
                margin: auto;
            }

            /* =====================================================
               2. BANDEAU PRINCIPAL
               Même système que livres/index.blade.php
            ===================================================== */

            .show-header {
                position: relative;
                overflow: hidden;
                background: var(--show-hero-bg);
                color: #ffffff;
                border-radius: 20px;
                padding: 32px 35px;
                margin-bottom: 25px;
                box-shadow: 0 12px 30px rgba(11, 25, 51, .17);

                display: flex;
                justify-content: space-between;
                align-items: center;
                flex-wrap: wrap;
                gap: 22px;

                transition: background .25s ease, box-shadow .25s ease;
            }

            .show-header::before {
                content: "";
                position: absolute;
                width: 330px;
                height: 330px;
                right: -95px;
                top: -195px;
                border-radius: 50%;
                border: 1px solid rgba(255, 255, 255, .17);
                box-shadow:
                    0 0 0 35px rgba(255, 255, 255, .035),
                    0 0 0 75px rgba(255, 255, 255, .025);
                pointer-events: none;
            }

            .show-header::after {
                content: "";
                position: absolute;
                width: 180px;
                height: 180px;
                right: 210px;
                bottom: -135px;
                border-radius: 50%;
                background: rgba(255, 255, 255, .07);
                pointer-events: none;
            }

            .show-header-content,
            .show-reference {
                position: relative;
                z-index: 2;
            }

            .show-eyebrow {
                display: inline-flex;
                align-items: center;
                gap: 8px;
                color: var(--show-gold);
                font-size: 10px;
                font-weight: 850;
                letter-spacing: 1.7px;
                text-transform: uppercase;
                margin-bottom: 12px;
            }

            .show-header h3 {
                font-weight: 850;
                font-size: 26px;
                margin: 0 0 9px;
                letter-spacing: -.5px;
                color: #ffffff;
            }

            .show-header p {
                margin: 0;
                color: rgba(255, 255, 255, .78);
                font-size: 13px;
            }

            .show-header-icon {
                width: 45px;
                height: 45px;
                display: inline-flex;
                justify-content: center;
                align-items: center;
                border-radius: 13px;
                background: rgba(255, 255, 255, .12);
                border: 1px solid rgba(255, 255, 255, .2);
                color: var(--show-gold);
                margin-right: 10px;
                font-size: 20px;
                vertical-align: middle;
            }

            .show-reference {
                background: rgba(255, 255, 255, .09);
                border: 1px solid rgba(255, 255, 255, .22);
                border-radius: 15px;
                padding: 15px 23px;
                text-align: center;
                backdrop-filter: blur(8px);
                min-width: 190px;
            }

            .show-reference small {
                display: block;
                color: rgba(255, 255, 255, .72);
                font-size: 9px;
                font-weight: 850;
                letter-spacing: 1.4px;
                margin-bottom: 6px;
            }

            .show-reference strong {
                color: var(--show-gold);
                font-size: 22px;
                letter-spacing: 1px;
            }

            /* =====================================================
               3. CARTES
            ===================================================== */

            .show-card {
                background: var(--show-card);
                border: 1px solid var(--show-border);
                border-radius: 17px;
                box-shadow: var(--show-shadow);
                margin-bottom: 22px;
                overflow: hidden;
                transition: .2s ease;
            }

            .show-card:hover {
                box-shadow: 0 11px 32px rgba(20, 40, 75, .085);
                border-color: var(--show-accent-border);
            }

            .show-card-header {
                padding: 19px 24px;
                border-bottom: 1px solid var(--show-border);
                display: flex;
                align-items: center;
                gap: 13px;
                background: var(--show-soft);
            }

            .show-section-icon {
                width: 42px;
                height: 42px;
                flex-shrink: 0;
                display: flex;
                align-items: center;
                justify-content: center;
                border-radius: 13px;
                background: var(--show-accent-soft);
                color: var(--show-accent);
                border: 1px solid var(--show-accent-border);
                font-size: 18px;
            }

            .show-card-header h5 {
                margin: 0;
                font-size: 14px;
                font-weight: 850;
                color: var(--show-text);
            }

            .show-card-header p {
                margin: 5px 0 0;
                color: var(--show-muted);
                font-size: 11px;
            }

            .show-card-body {
                padding: 24px;
            }

            /* =====================================================
               4. PROFIL ÉLÈVE
            ===================================================== */

            .student-profile {
                display: flex;
                align-items: center;
                gap: 21px;
                padding: 22px;
                background: var(--show-soft);
                border: 1px solid var(--show-border);
                border-radius: 15px;
                position: relative;
                overflow: hidden;
            }

            .student-profile::before {
                content: "";
                position: absolute;
                left: 0;
                top: 15%;
                bottom: 15%;
                width: 4px;
                background: linear-gradient(180deg,
                        var(--show-accent),
                        var(--show-gold));
                border-radius: 0 5px 5px 0;
            }

            .student-photo,
            .student-initial {
                width: 96px;
                height: 96px;
                border-radius: 50%;
                flex-shrink: 0;
            }

            .student-photo {
                object-fit: cover;
                border: 4px solid var(--show-card);
                box-shadow: 0 4px 15px rgba(0, 0, 0, .13);
            }

            .student-initial {
                background: var(--show-accent-soft);
                color: var(--show-accent);
                display: flex;
                align-items: center;
                justify-content: center;
                font-size: 31px;
                font-weight: 850;
                border: 4px solid var(--show-card);
            }

            .student-profile h4 {
                font-weight: 850;
                font-size: 20px;
                margin: 0 0 10px;
                color: var(--show-text);
            }

            .student-profile p {
                margin: 0 0 7px;
                color: var(--show-muted);
                font-size: 12px;
            }

            .student-profile p strong {
                color: var(--show-text);
                font-weight: 800;
            }

            .student-profile p i {
                color: var(--show-accent);
            }

            /* =====================================================
               5. INFORMATIONS
            ===================================================== */

            .info-item {
                padding: 18px;
                border: 1px solid var(--show-border);
                border-radius: 13px;
                height: 100%;
                background: var(--show-card);
                transition: .2s ease;
            }

            .info-item:hover {
                border-color: var(--show-accent-border);
                transform: translateY(-2px);
                box-shadow: 0 5px 15px rgba(30, 70, 130, .05);
            }

            .info-label {
                display: block;
                color: var(--show-muted);
                font-size: 9px;
                font-weight: 850;
                margin-bottom: 10px;
                text-transform: uppercase;
                letter-spacing: .8px;
            }

            .info-value {
                display: block;
                color: var(--show-text);
                font-size: 13px;
                font-weight: 800;
                overflow-wrap: anywhere;
            }

            /* =====================================================
               6. BADGES
            ===================================================== */

            .status-badge,
            .type-badge {
                display: inline-flex;
                align-items: center;
                gap: 7px;
                padding: 8px 13px;
                border-radius: 30px;
                font-size: 10px;
                font-weight: 850;
                white-space: nowrap;
            }

            .status-attente {
                color: #946200;
                background: #fff3cd;
            }

            .status-validee {
                color: #146c43;
                background: #d1e7dd;
            }

            .status-annulee {
                color: #b02a37;
                background: #f8d7da;
            }

            .type-badge {
                border-radius: 9px;
                background: var(--show-accent-soft);
                color: var(--show-accent);
                border: 1px solid var(--show-accent-border);
            }

            /* =====================================================
               7. FINANCES
            ===================================================== */

            .financial-box {
                padding: 25px;
                border-radius: 15px;
                background: var(--show-accent-soft);
                border: 1px solid var(--show-accent-border);
                display: flex;
                align-items: center;
                justify-content: space-between;
                flex-wrap: wrap;
                gap: 15px;
                position: relative;
                overflow: hidden;
            }

            .financial-box::after {
                content: "";
                position: absolute;
                width: 160px;
                height: 160px;
                right: 70px;
                top: -110px;
                border-radius: 50%;
                border: 1px solid var(--show-accent-border);
                box-shadow: 0 0 0 25px rgba(100, 130, 180, .025);
            }

            .financial-label {
                display: block;
                color: var(--show-muted);
                font-size: 11px;
                font-weight: 800;
                margin-bottom: 8px;
                text-transform: uppercase;
                letter-spacing: .6px;
            }

            .financial-box strong {
                color: var(--show-accent);
                font-size: 29px;
                font-weight: 900;
                letter-spacing: -.5px;
            }

            .financial-icon {
                width: 57px;
                height: 57px;
                display: flex;
                align-items: center;
                justify-content: center;
                background: rgba(100, 130, 180, .1);
                color: var(--show-accent);
                border: 1px solid var(--show-accent-border);
                border-radius: 16px;
                font-size: 25px;
                position: relative;
                z-index: 1;
            }

            /* =====================================================
               8. OBSERVATIONS
            ===================================================== */

            .observation-box {
                background: var(--show-soft);
                border: 1px solid var(--show-border);
                border-left: 4px solid var(--show-accent);
                border-radius: 12px;
                padding: 19px;
                color: var(--show-text);
                font-size: 13px;
                line-height: 1.8;
                white-space: pre-line;
                overflow-wrap: anywhere;
            }

            /* =====================================================
               9. BOUTONS
            ===================================================== */

            .show-actions {
                display: flex;
                justify-content: flex-end;
                gap: 10px;
                flex-wrap: wrap;
                margin-top: 8px;
                padding: 17px;
                background: var(--show-card);
                border: 1px solid var(--show-border);
                border-radius: 15px;
                box-shadow: var(--show-shadow);
            }

            .show-btn {
                border: 0;
                border-radius: 10px;
                padding: 12px 18px;
                font-size: 12px;
                font-weight: 800;
                text-decoration: none;
                display: inline-flex;
                align-items: center;
                justify-content: center;
                gap: 8px;
                cursor: pointer;
                transition: .2s ease;
            }

            .show-btn:hover {
                transform: translateY(-2px);
            }

            .show-btn-primary {
                background: linear-gradient(120deg,
                        var(--show-accent),
                        var(--show-accent));
                color: #ffffff;
                box-shadow: 0 5px 13px rgba(36, 93, 181, .18);
            }

            .show-btn-primary:hover {
                filter: brightness(.9);
                color: #ffffff;
            }

            .show-btn-secondary {
                background: var(--show-soft);
                border: 1px solid var(--show-border);
                color: var(--show-text);
            }

            .show-btn-secondary:hover {
                background: var(--show-border);
                color: var(--show-text);
            }

            /* =====================================================
               10. THÈME SOMBRE
            ===================================================== */

            html[data-app-theme="dark"] .inscription-show-page {
                --show-hero-bg: linear-gradient(115deg,
                        #101d32 0%,
                        #172d4d 60%,
                        #1d416c 100%);

                --show-card: #1e293b;
                --show-text: #e5edf7;
                --show-muted: #9aaabe;
                --show-border: #334155;
                --show-soft: #263449;

                --show-accent: #93c5fd;
                --show-accent-soft: #263f5d;
                --show-accent-border: #385575;

                --show-shadow: 0 6px 22px rgba(0, 0, 0, .16);
            }

            html[data-app-theme="dark"] .status-attente {
                background: #493b1c;
                color: #facc75;
            }

            html[data-app-theme="dark"] .status-validee {
                background: #173e35;
                color: #86efac;
            }

            html[data-app-theme="dark"] .status-annulee {
                background: #49272e;
                color: #fda4af;
            }

            html[data-app-theme="dark"] .financial-icon {
                background: rgba(147, 197, 253, .12);
            }

            /* =====================================================
               11. THÈME ULTRA PRO
            ===================================================== */

            html[data-app-theme="ultra-pro"] .inscription-show-page {
                --show-hero-bg: linear-gradient(115deg,
                        #07162d 0%,
                        #102d55 58%,
                        #24558f 100%);

                --show-card: #1e293b;
                --show-text: #e5edf7;
                --show-muted: #9aaabe;
                --show-border: #334155;
                --show-soft: #263449;

                --show-accent: #93c5fd;
                --show-accent-soft: #263f5d;
                --show-accent-border: #385575;

                --show-shadow: 0 6px 22px rgba(0, 0, 0, .18);
            }

            html[data-app-theme="ultra-pro"] .status-attente {
                background: #493b1c;
                color: #facc75;
            }

            html[data-app-theme="ultra-pro"] .status-validee {
                background: #173e35;
                color: #86efac;
            }

            html[data-app-theme="ultra-pro"] .status-annulee {
                background: #49272e;
                color: #fda4af;
            }

            html[data-app-theme="ultra-pro"] .financial-icon {
                background: rgba(147, 197, 253, .12);
            }

            /* =====================================================
               12. THÈME ÉMERAUDE
            ===================================================== */

            html[data-app-theme="emerald"] .inscription-show-page {
                --show-hero-bg: linear-gradient(115deg,
                        #073c32 0%,
                        #0b6650 58%,
                        #15936d 100%);

                --show-accent: #16865d;
                --show-accent-soft: #e2f5eb;
                --show-accent-border: #ccebd9;
            }

            html[data-app-theme="emerald"] .student-initial {
                background: #e2f5eb;
                color: #16865d;
            }

            html[data-app-theme="emerald"] .financial-box {
                background: linear-gradient(120deg, #e8f7ef, #f7fcf9);
                border-color: #d0ecdc;
            }

            html[data-app-theme="emerald"] .financial-box strong,
            html[data-app-theme="emerald"] .financial-icon {
                color: #16865d;
            }

            html[data-app-theme="emerald"] .financial-icon {
                background: rgba(22, 134, 93, .1);
            }

            html[data-app-theme="emerald"] .show-btn-primary {
                background: linear-gradient(120deg, #126c4c, #1b9b6b);
            }

            html[data-app-theme="emerald"] .show-btn-primary:hover {
                background: linear-gradient(120deg, #0d593d, #16865d);
            }

            /* =====================================================
               13. THÈME CRÈME PRESTIGE
            ===================================================== */

            html[data-app-theme="warm"] .inscription-show-page {
                --show-hero-bg: linear-gradient(115deg,
                        #392b20 0%,
                        #665037 58%,
                        #947344 100%);

                --show-accent: #b66b37;
                --show-accent-soft: #fff0df;
                --show-accent-border: #f5dfc7;
            }

            html[data-app-theme="warm"] .student-initial {
                background: #fff0df;
                color: #a85e2c;
            }

            html[data-app-theme="warm"] .financial-box {
                background: linear-gradient(120deg, #fff3e5, #fffaf4);
                border-color: #f1dfc8;
            }

            html[data-app-theme="warm"] .financial-box strong,
            html[data-app-theme="warm"] .financial-icon {
                color: #a85e2c;
            }

            html[data-app-theme="warm"] .financial-icon {
                background: rgba(182, 107, 55, .1);
            }

            html[data-app-theme="warm"] .show-btn-primary {
                background: linear-gradient(120deg, #9e582b, #c47b45);
            }

            html[data-app-theme="warm"] .show-btn-primary:hover {
                background: linear-gradient(120deg, #844722, #a85e2c);
            }

            /* =====================================================
               14. RESPONSIVE
            ===================================================== */

            @media(max-width: 768px) {
                .inscription-show-page {
                    padding-left: 12px;
                    padding-right: 12px;
                }

                .show-header {
                    padding: 24px;
                }

                .show-header h3 {
                    font-size: 21px;
                }

                .show-card-body {
                    padding: 17px;
                }

                .show-card-header {
                    padding: 16px 18px;
                }

                .financial-box strong {
                    font-size: 24px;
                }
            }

            @media(max-width: 600px) {
                .show-header {
                    align-items: stretch;
                }

                .show-reference {
                    width: 100%;
                }

                .student-profile {
                    align-items: center;
                    flex-direction: column;
                    text-align: center;
                }

                .student-profile h4 {
                    font-size: 18px;
                }

                .show-actions {
                    flex-direction: column;
                }

                .show-btn {
                    width: 100%;
                }
            }

            /* =====================================================
               15. IMPRESSION
            ===================================================== */

            @media print {
                @page {
                    size: A4;
                    margin: 15mm;
                }

                body {
                    background: white !important;
                    color: #263445 !important;
                }

                .show-actions,
                .sidebar,
                .topbar,
                .show-btn {
                    display: none !important;
                }

                .inscription-show-page {
                    padding: 0 !important;
                }

                .show-inscription {
                    max-width: 100%;
                }

                .show-card {
                    background: white !important;
                    border: 1px solid #ddd !important;
                    box-shadow: none !important;
                    break-inside: avoid;
                }

                .show-card-header h5,
                .info-value,
                .student-profile h4,
                .observation-box {
                    color: #263445 !important;
                }

                .show-header {
                    box-shadow: none !important;
                    print-color-adjust: exact;
                    -webkit-print-color-adjust: exact;
                }

                .student-profile,
                .info-item,
                .observation-box {
                    background: white !important;
                }

                .financial-box {
                    print-color-adjust: exact;
                    -webkit-print-color-adjust: exact;
                }
            }
        </style>

        <div class="show-inscription">

            {{-- =====================================================
             EN-TÊTE
        ====================================================== --}}

            <div class="show-header">

                <div class="show-header-content">

                    <div class="show-eyebrow">
                        <i class="bi bi-shield-check"></i>
                        EDUMANAGE · GESTION SCOLAIRE
                    </div>

                    <h3>
                        <span class="show-header-icon">
                            <i class="bi bi-folder2-open"></i>
                        </span>
                        Dossier d'inscription
                    </h3>

                    <p>
                        Consultation détaillée et suivi du dossier de l'élève.
                    </p>

                </div>

                <div class="show-reference">
                    <small>NUMÉRO DU DOSSIER</small>
                    <strong>
                        INS-{{ str_pad($inscription->id, 5, '0', STR_PAD_LEFT) }}
                    </strong>
                </div>

            </div>

            {{-- =====================================================
             IDENTITÉ DE L'ÉLÈVE
        ====================================================== --}}

            <div class="show-card">

                <div class="show-card-header">
                    <div class="show-section-icon">
                        <i class="bi bi-person-badge"></i>
                    </div>

                    <div>
                        <h5>Identité de l'élève</h5>
                        <p>Informations personnelles de l'élève concerné.</p>
                    </div>
                </div>

                <div class="show-card-body">

                    <div class="student-profile">

                        @if ($inscription->eleve && $inscription->eleve->photo)
                            <img src="{{ asset('storage/' . $inscription->eleve->photo) }}" class="student-photo"
                                alt="Photo de l'élève">
                        @else
                            <div class="student-initial">
                                {{ strtoupper(substr($inscription->eleve->prenom ?? 'E', 0, 1)) }}
                            </div>
                        @endif

                        <div>
                            <h4>
                                {{ $inscription->eleve->nom ?? 'Élève inconnu' }}
                                {{ $inscription->eleve->prenom ?? '' }}
                            </h4>

                            <p>
                                <i class="bi bi-upc-scan me-1"></i>
                                Matricule :
                                <strong>
                                    {{ $inscription->eleve->matricule ?? 'Non renseigné' }}
                                </strong>
                            </p>

                            <p>
                                <i class="bi bi-list-ol me-1"></i>
                                Numéro dans la classe :
                                <strong>
                                    {{ $inscription->eleve->numero_classe ?? 'Non renseigné' }}
                                </strong>
                            </p>
                        </div>

                    </div>

                    <div class="row g-3 mt-2">

                        <div class="col-md-4">
                            <div class="info-item">
                                <span class="info-label">Sexe</span>
                                <span class="info-value">
                                    {{ $inscription->eleve->sexe ?? 'Non renseigné' }}
                                </span>
                            </div>
                        </div>

                        <div class="col-md-4">
                            <div class="info-item">
                                <span class="info-label">Date de naissance</span>
                                <span class="info-value">
                                    {{ $inscription->eleve->date_naissance
                                        ? \Carbon\Carbon::parse($inscription->eleve->date_naissance)->format('d/m/Y')
                                        : 'Non renseignée' }}
                                </span>
                            </div>
                        </div>

                        <div class="col-md-4">
                            <div class="info-item">
                                <span class="info-label">Classe actuelle de l'élève</span>
                                <span class="info-value">
                                    {{ $inscription->eleve->classe->nom ?? 'Non renseignée' }}
                                </span>
                            </div>
                        </div>

                    </div>

                </div>
            </div>

            {{-- =====================================================
             INFORMATIONS DE L'INSCRIPTION
        ====================================================== --}}

            <div class="show-card">

                <div class="show-card-header">
                    <div class="show-section-icon">
                        <i class="bi bi-journal-check"></i>
                    </div>

                    <div>
                        <h5>Informations de l'inscription</h5>
                        <p>Année scolaire, classe et statut du dossier.</p>
                    </div>
                </div>

                <div class="show-card-body">

                    <div class="row g-3">

                        <div class="col-md-6">
                            <div class="info-item">
                                <span class="info-label">Type d'inscription</span>

                                <span class="info-value">
                                    @if ($inscription->type === 'reinscription')
                                        <span class="type-badge">
                                            <i class="bi bi-arrow-repeat"></i>
                                            Réinscription
                                        </span>
                                    @else
                                        <span class="type-badge">
                                            <i class="bi bi-person-plus"></i>
                                            Nouvelle inscription
                                        </span>
                                    @endif
                                </span>
                            </div>
                        </div>

                        <div class="col-md-6">
                            <div class="info-item">
                                <span class="info-label">Statut du dossier</span>

                                <span class="info-value">
                                    @if ($inscription->statut === 'validee')
                                        <span class="status-badge status-validee">
                                            <i class="bi bi-check-circle-fill"></i>
                                            Validée
                                        </span>
                                    @elseif($inscription->statut === 'annulee')
                                        <span class="status-badge status-annulee">
                                            <i class="bi bi-x-circle-fill"></i>
                                            Annulée
                                        </span>
                                    @else
                                        <span class="status-badge status-attente">
                                            <i class="bi bi-clock-fill"></i>
                                            En attente
                                        </span>
                                    @endif
                                </span>
                            </div>
                        </div>

                        <div class="col-md-6">
                            <div class="info-item">
                                <span class="info-label">Classe d'inscription</span>
                                <span class="info-value">
                                    {{ $inscription->classe->nom ?? 'Non renseignée' }}
                                </span>
                            </div>
                        </div>

                        <div class="col-md-6">
                            <div class="info-item">
                                <span class="info-label">Année scolaire</span>
                                <span class="info-value">
                                    {{ $inscription->anneeScolaire->nom ?? 'Non renseignée' }}
                                </span>
                            </div>
                        </div>

                        <div class="col-md-6">
                            <div class="info-item">
                                <span class="info-label">Date d'inscription</span>
                                <span class="info-value">
                                    {{ $inscription->date_inscription?->format('d/m/Y') ?? 'Non renseignée' }}
                                </span>
                            </div>
                        </div>

                        <div class="col-md-6">
                            <div class="info-item">
                                <span class="info-label">Numéro du dossier</span>
                                <span class="info-value">
                                    INS-{{ str_pad($inscription->id, 5, '0', STR_PAD_LEFT) }}
                                </span>
                            </div>
                        </div>

                    </div>

                </div>
            </div>

            {{-- =====================================================
             INFORMATIONS FINANCIÈRES
        ====================================================== --}}

            <div class="show-card">

                <div class="show-card-header">
                    <div class="show-section-icon">
                        <i class="bi bi-wallet2"></i>
                    </div>

                    <div>
                        <h5>Informations financières</h5>
                        <p>Montant des frais d'inscription enregistrés.</p>
                    </div>
                </div>

                <div class="show-card-body">

                    <div class="financial-box">

                        <div>
                            <span class="financial-label">
                                Frais d'inscription
                            </span>

                            <strong>
                                {{ number_format((float) $inscription->frais_inscription, 2, ',', ' ') }}
                                Ar
                            </strong>
                        </div>

                        <div class="financial-icon">
                            <i class="bi bi-cash-stack"></i>
                        </div>

                    </div>

                </div>
            </div>

            {{-- =====================================================
             OBSERVATIONS
        ====================================================== --}}

            <div class="show-card">

                <div class="show-card-header">
                    <div class="show-section-icon">
                        <i class="bi bi-chat-left-text"></i>
                    </div>

                    <div>
                        <h5>Observations</h5>
                        <p>Informations complémentaires relatives à ce dossier.</p>
                    </div>
                </div>

                <div class="show-card-body">

                    <div class="observation-box">
                        {{ $inscription->observations ?: 'Aucune observation enregistrée pour cette inscription.' }}
                    </div>

                </div>
            </div>

            {{-- =====================================================
             ACTIONS
        ====================================================== --}}

            <div class="show-actions">

                <a href="{{ route('inscriptions.index') }}" class="show-btn show-btn-secondary">
                    <i class="bi bi-arrow-left"></i>
                    Retour à la liste
                </a>

                <button type="button" onclick="window.print()" class="show-btn show-btn-secondary">
                    <i class="bi bi-printer"></i>
                    Imprimer
                </button>

                <a href="{{ route('inscriptions.edit', $inscription->id) }}" class="show-btn show-btn-primary">
                    <i class="bi bi-pencil-square"></i>
                    Modifier le dossier
                </a>

            </div>

        </div>
    </div>
@endsection
