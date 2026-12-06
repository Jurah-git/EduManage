@extends('layouts.app')

@section('content')
    <div class="enseignant-create-page">

        {{-- EN-TÊTE PRINCIPAL --}}
        <section class="enseignant-create-hero">
            <div class="enseignant-hero-decoration enseignant-hero-decoration-one"></div>
            <div class="enseignant-hero-decoration enseignant-hero-decoration-two"></div>

            <div class="enseignant-hero-content">
                <div class="enseignant-hero-text">
                    <div class="enseignant-hero-eyebrow">
                        <i class="bi bi-mortarboard-fill"></i>
                        ESPACE ENSEIGNANTS
                    </div>

                    <h1>Ajouter un enseignant</h1>
                    <p>
                        Enregistrez un nouvel enseignant et complétez sa fiche
                        administrative au sein de votre établissement scolaire.
                    </p>
                </div>

                <div class="enseignant-hero-actions">
                    <a href="{{ route('enseignants.index') }}" class="enseignant-btn-hero-secondary">
                        <i class="bi bi-arrow-left"></i>
                        <span>Retour à la liste</span>
                    </a>
                </div>
            </div>
        </section>

        {{-- ERREURS DE VALIDATION --}}
        @if ($errors->any())
            <div class="alert alert-danger alert-dismissible fade show enseignant-alert" role="alert">
                <div class="d-flex align-items-center gap-2 mb-2">
                    <i class="bi bi-exclamation-triangle-fill"></i>
                    <strong>Veuillez corriger les erreurs suivantes :</strong>
                </div>

                <ul class="mb-0">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>

                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Fermer"></button>
            </div>
        @endif

        {{-- INFORMATIONS GÉNÉRALES --}}
        <div class="enseignant-overview-grid">

            <div class="enseignant-overview-card">
                <div class="enseignant-overview-icon icon-blue">
                    <i class="bi bi-person-vcard"></i>
                </div>
                <div>
                    <div class="enseignant-overview-label">Fiche enseignant</div>
                    <div class="enseignant-overview-description">
                        Informations personnelles et administratives
                    </div>
                </div>
            </div>

            <div class="enseignant-overview-card">
                <div class="enseignant-overview-icon icon-gold">
                    <i class="bi bi-camera"></i>
                </div>
                <div>
                    <div class="enseignant-overview-label">Photo et identité</div>
                    <div class="enseignant-overview-description">
                        Identification de l'enseignant
                    </div>
                </div>
            </div>

            <div class="enseignant-overview-card">
                <div class="enseignant-overview-icon icon-green">
                    <i class="bi bi-shield-check"></i>
                </div>
                <div>
                    <div class="enseignant-overview-label">Enregistrement</div>
                    <div class="enseignant-overview-description">
                        Création d'une nouvelle fiche
                    </div>
                </div>
            </div>

        </div>

        {{-- FORMULAIRE --}}
        <section class="enseignant-panel">

            <div class="enseignant-panel-heading">
                <div class="enseignant-heading-left">
                    <div class="enseignant-heading-icon">
                        <i class="bi bi-person-plus-fill"></i>
                    </div>

                    <div>
                        <h2>Informations de l'enseignant</h2>
                        <p>
                            Renseignez les informations nécessaires à la création de sa fiche.
                        </p>
                    </div>
                </div>

                <span class="enseignant-form-label">
                    <i class="bi bi-plus-circle me-1"></i>
                    Nouvelle fiche
                </span>
            </div>

            <div class="enseignant-panel-body">

                {{-- BANDEAU D'INFORMATION --}}
                <div class="enseignant-info">
                    <div class="enseignant-info-icon">
                        <i class="bi bi-info-circle-fill"></i>
                    </div>

                    <div>
                        <strong>Création d'une nouvelle fiche enseignant</strong>
                        <p>
                            Complétez les champs du formulaire avec des informations exactes.
                            Les champs obligatoires sont indiqués dans le formulaire.
                            Vérifiez les données avant de valider l'enregistrement.
                        </p>
                    </div>
                </div>

                {{-- FORMULAIRE LARAVEL --}}
                <form action="{{ route('enseignants.store') }}" method="POST" enctype="multipart/form-data">

                    @csrf

                    @include('enseignants._form', [
                        'enseignant' => new \App\Models\Enseignant(),
                    ])

                    {{-- ACTIONS --}}
                    <div class="enseignant-form-footer">

                        <div class="enseignant-footer-note">
                            <i class="bi bi-shield-check me-1"></i>
                            Les informations seront enregistrées dans la fiche de l'enseignant.
                        </div>

                        <div class="enseignant-footer-actions">

                            <a href="{{ route('enseignants.index') }}" class="enseignant-btn-cancel">
                                <i class="bi bi-x-circle"></i>
                                Annuler
                            </a>

                            <button type="submit" class="enseignant-btn-save">
                                <i class="bi bi-check2-circle"></i>
                                Enregistrer l'enseignant
                            </button>

                        </div>
                    </div>

                </form>

            </div>
        </section>

    </div>

    <style>
        /* =========================================================
               ENSEIGNANTS - CRÉATION
               Style premium inspiré de livres/index
            ========================================================= */

        .enseignant-create-page {
            --ec-navy: #0b1933;
            --ec-navy-light: #142b50;
            --ec-blue: #2563eb;
            --ec-blue-light: #eaf1ff;
            --ec-gold: #f2cc70;
            --ec-text: #17243b;
            --ec-muted: #718096;
            --ec-border: #e6ebf2;
            --ec-card: #ffffff;
            --ec-soft: #f6f8fc;

            color: var(--ec-text);
            padding: 24px;
            max-width: 100%;
        }

        .enseignant-create-page *,
        .enseignant-create-page *::before,
        .enseignant-create-page *::after {
            box-sizing: border-box;
        }

        /* =========================================================
               HERO
            ========================================================= */

        .enseignant-create-hero {
            position: relative;
            overflow: hidden;
            padding: 34px 38px;
            margin-bottom: 25px;
            border-radius: 22px;
            background: linear-gradient(115deg,
                    #0b1933 0%,
                    #142e56 58%,
                    #1d4b85 100%);
            color: #fff;
            box-shadow: 0 12px 30px rgba(11, 25, 51, .16);
        }

        .enseignant-hero-content {
            position: relative;
            z-index: 2;
            display: flex;
            align-items: center;
            justify-content: space-between;
            flex-wrap: wrap;
            gap: 25px;
        }

        .enseignant-hero-decoration {
            position: absolute;
            border-radius: 50%;
            pointer-events: none;
            border: 1px solid rgba(255, 255, 255, .08);
        }

        .enseignant-hero-decoration-one {
            width: 280px;
            height: 280px;
            right: 12%;
            top: -170px;
            box-shadow:
                0 0 0 35px rgba(255, 255, 255, .025),
                0 0 0 70px rgba(255, 255, 255, .02);
        }

        .enseignant-hero-decoration-two {
            width: 170px;
            height: 170px;
            right: -45px;
            bottom: -105px;
            background: rgba(242, 204, 112, .07);
        }

        .enseignant-hero-eyebrow {
            display: inline-flex;
            align-items: center;
            gap: 9px;
            color: var(--ec-gold);
            font-size: .72rem;
            font-weight: 800;
            letter-spacing: 1.7px;
            margin-bottom: 12px;
        }

        .enseignant-hero-eyebrow i {
            font-size: 1rem;
        }

        .enseignant-hero-text h1 {
            color: #fff;
            font-size: clamp(1.65rem, 3vw, 2.15rem);
            font-weight: 800;
            letter-spacing: -.6px;
            margin: 0 0 9px;
        }

        .enseignant-hero-text p {
            color: rgba(255, 255, 255, .75);
            margin: 0;
            font-size: .94rem;
            max-width: 650px;
        }

        .enseignant-hero-actions {
            display: flex;
            align-items: center;
            flex-wrap: wrap;
            gap: 11px;
        }

        .enseignant-btn-hero-secondary {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 9px;
            padding: 12px 18px;
            border-radius: 11px;
            text-decoration: none;
            font-size: .88rem;
            font-weight: 750;
            color: #fff;
            background: rgba(255, 255, 255, .09);
            border: 1px solid rgba(255, 255, 255, .23);
            transition: all .2s ease;
        }

        .enseignant-btn-hero-secondary:hover {
            color: #fff;
            background: rgba(255, 255, 255, .17);
            transform: translateY(-2px);
        }

        /* =========================================================
               ALERTES
            ========================================================= */

        .enseignant-alert {
            border: 0;
            border-radius: 13px;
            padding: 16px 19px;
            margin-bottom: 20px;
            box-shadow: 0 4px 15px rgba(0, 0, 0, .04);
            font-size: .84rem;
        }

        .enseignant-alert ul {
            padding-left: 22px;
        }

        .enseignant-alert li {
            margin-top: 4px;
        }

        /* =========================================================
               CARTES D'APERÇU
            ========================================================= */

        .enseignant-overview-grid {
            display: grid;
            grid-template-columns: repeat(3, minmax(0, 1fr));
            gap: 16px;
            margin-bottom: 23px;
        }

        .enseignant-overview-card {
            display: flex;
            align-items: center;
            gap: 15px;
            padding: 19px 21px;
            min-height: 92px;
            background: var(--ec-card);
            border: 1px solid var(--ec-border);
            border-radius: 16px;
            box-shadow: 0 4px 15px rgba(20, 40, 75, .035);
            transition: transform .2s ease, box-shadow .2s ease;
        }

        .enseignant-overview-card:hover {
            transform: translateY(-3px);
            box-shadow: 0 9px 22px rgba(20, 40, 75, .07);
        }

        .enseignant-overview-icon {
            width: 48px;
            height: 48px;
            flex: 0 0 48px;
            display: flex;
            align-items: center;
            justify-content: center;
            border-radius: 14px;
            font-size: 1.3rem;
        }

        .enseignant-overview-icon.icon-blue {
            background: #eaf1ff;
            color: #2563eb;
        }

        .enseignant-overview-icon.icon-gold {
            background: #fff6df;
            color: #b98216;
        }

        .enseignant-overview-icon.icon-green {
            background: #e7f8ef;
            color: #16834b;
        }

        .enseignant-overview-label {
            font-weight: 800;
            font-size: .94rem;
            color: var(--ec-text);
            margin-bottom: 4px;
        }

        .enseignant-overview-description {
            color: var(--ec-muted);
            font-size: .78rem;
        }

        /* =========================================================
               PANNEAU PRINCIPAL
            ========================================================= */

        .enseignant-panel {
            background: var(--ec-card);
            border: 1px solid var(--ec-border);
            border-radius: 18px;
            box-shadow: 0 5px 20px rgba(20, 40, 75, .045);
            overflow: hidden;
            margin-bottom: 23px;
        }

        .enseignant-panel-heading {
            display: flex;
            align-items: center;
            justify-content: space-between;
            flex-wrap: wrap;
            gap: 15px;
            padding: 22px 25px;
            border-bottom: 1px solid var(--ec-border);
        }

        .enseignant-heading-left {
            display: flex;
            align-items: center;
            gap: 13px;
        }

        .enseignant-heading-icon {
            width: 43px;
            height: 43px;
            display: flex;
            align-items: center;
            justify-content: center;
            flex: 0 0 43px;
            border-radius: 13px;
            color: var(--ec-blue);
            background: var(--ec-blue-light);
            font-size: 1.15rem;
        }

        .enseignant-panel-heading h2 {
            font-size: 1.02rem;
            font-weight: 800;
            color: var(--ec-text);
            margin: 0 0 4px;
        }

        .enseignant-panel-heading p {
            color: var(--ec-muted);
            font-size: .8rem;
            margin: 0;
        }

        .enseignant-form-label {
            display: inline-flex;
            align-items: center;
            padding: 8px 13px;
            color: #2563eb;
            background: var(--ec-blue-light);
            border-radius: 30px;
            font-size: .75rem;
            font-weight: 750;
            white-space: nowrap;
        }

        .enseignant-panel-body {
            padding: 23px 25px 25px;
        }

        /* =========================================================
               BANDEAU D'INFORMATION
            ========================================================= */

        .enseignant-info {
            display: flex;
            align-items: flex-start;
            gap: 13px;
            padding: 16px 18px;
            margin-bottom: 25px;
            border: 1px solid var(--ec-border);
            border-left: 4px solid var(--ec-blue);
            border-radius: 12px;
            background: var(--ec-blue-light);
        }

        .enseignant-info-icon {
            flex-shrink: 0;
            color: var(--ec-blue);
            font-size: 1.25rem;
        }

        .enseignant-info strong {
            display: block;
            margin-bottom: 4px;
            color: var(--ec-text);
            font-size: .84rem;
            font-weight: 800;
        }

        .enseignant-info p {
            color: var(--ec-muted);
            font-size: .78rem;
            line-height: 1.6;
            margin: 0;
        }

        /* =========================================================
               CHAMPS DU FORMULAIRE
               Styles limités au formulaire de cette page
            ========================================================= */

        .enseignant-create-page form .form-label {
            display: block;
            margin-bottom: 8px;
            color: var(--ec-text);
            font-size: .8rem;
            font-weight: 750;
        }

        .enseignant-create-page form .form-control,
        .enseignant-create-page form .form-select {
            min-height: 43px;
            border: 1px solid var(--ec-border);
            border-radius: 10px;
            background-color: var(--ec-card);
            color: var(--ec-text);
            font-size: .83rem;
            box-shadow: none;
            transition: border-color .2s, box-shadow .2s;
        }

        .enseignant-create-page form textarea.form-control {
            min-height: 100px;
        }

        .enseignant-create-page form .form-control:focus,
        .enseignant-create-page form .form-select:focus {
            border-color: var(--ec-blue);
            box-shadow: 0 0 0 3px rgba(37, 99, 235, .11);
        }

        .enseignant-create-page form .form-control::placeholder {
            color: #9aa6b6;
        }

        .enseignant-create-page form .form-text {
            color: var(--ec-muted);
            font-size: .72rem;
        }

        .enseignant-create-page form input[type="file"] {
            padding: 8px;
        }

        .enseignant-create-page form input[type="file"]::file-selector-button {
            margin-right: 10px;
            padding: 7px 12px;
            border: 0;
            border-radius: 7px;
            color: var(--ec-blue);
            background: var(--ec-blue-light);
            font-size: .75rem;
            font-weight: 750;
        }

        /* =========================================================
               PIED DU FORMULAIRE
            ========================================================= */

        .enseignant-form-footer {
            display: flex;
            align-items: center;
            justify-content: space-between;
            flex-wrap: wrap;
            gap: 14px;
            padding-top: 22px;
            margin-top: 25px;
            border-top: 1px solid var(--ec-border);
        }

        .enseignant-footer-note {
            color: var(--ec-muted);
            font-size: .77rem;
        }

        .enseignant-footer-note i {
            color: var(--ec-blue);
        }

        .enseignant-footer-actions {
            display: flex;
            align-items: center;
            flex-wrap: wrap;
            gap: 9px;
        }

        .enseignant-btn-cancel,
        .enseignant-btn-save {
            min-height: 43px;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 8px;
            padding: 0 17px;
            border-radius: 10px;
            font-size: .83rem;
            font-weight: 750;
            text-decoration: none;
            transition: all .2s ease;
            cursor: pointer;
        }

        .enseignant-btn-cancel {
            color: var(--ec-muted);
            background: var(--ec-soft);
            border: 1px solid var(--ec-border);
        }

        .enseignant-btn-cancel:hover {
            color: var(--ec-blue);
            border-color: var(--ec-blue);
            background: var(--ec-blue-light);
        }

        .enseignant-btn-save {
            color: #17243b;
            background: linear-gradient(135deg, #ffe39a, #f2cc70);
            border: 1px solid #e8c15f;
            box-shadow: 0 4px 10px rgba(185, 130, 22, .13);
        }

        .enseignant-btn-save:hover {
            color: #17243b;
            transform: translateY(-2px);
            box-shadow: 0 7px 16px rgba(185, 130, 22, .2);
        }

        /* =========================================================
               THÈME SOMBRE
            ========================================================= */

        html[data-app-theme="dark"] .enseignant-create-page {
            --ec-text: #e7edf7;
            --ec-muted: #a1aec2;
            --ec-border: #2a3b54;
            --ec-card: #17263d;
            --ec-soft: #1d304b;
            --ec-blue-light: #203b64;
        }

        html[data-app-theme="dark"] .enseignant-create-hero {
            background: linear-gradient(115deg, #101d32, #172d4d 60%, #1d416c);
        }

        html[data-app-theme="dark"] .enseignant-overview-icon.icon-blue,
        html[data-app-theme="dark"] .enseignant-heading-icon {
            color: #8eb5ff;
            background: #203b64;
        }

        html[data-app-theme="dark"] .enseignant-overview-icon.icon-gold {
            color: #f2cc70;
            background: #493c24;
        }

        html[data-app-theme="dark"] .enseignant-overview-icon.icon-green {
            color: #73d6a0;
            background: #1d4537;
        }

        html[data-app-theme="dark"] .enseignant-form-label {
            color: #a8c8ff;
            background: #203b64;
        }

        html[data-app-theme="dark"] .enseignant-info {
            background: #203b64;
            border-color: #304b70;
            border-left-color: #5799ef;
        }

        html[data-app-theme="dark"] .enseignant-create-page form .form-control,
        html[data-app-theme="dark"] .enseignant-create-page form .form-select {
            color: var(--ec-text);
            background-color: #122138;
            border-color: var(--ec-border);
        }

        html[data-app-theme="dark"] .enseignant-create-page form .form-control::placeholder {
            color: #8393aa;
        }

        html[data-app-theme="dark"] .enseignant-create-page form .form-select option {
            color: #e7edf7;
            background: #17263d;
        }

        html[data-app-theme="dark"] .enseignant-create-page form input[type="file"]::file-selector-button {
            color: #a8c8ff;
            background: #203b64;
        }

        html[data-app-theme="dark"] .enseignant-btn-cancel {
            color: #bdc9dc;
            background: #20324c;
            border-color: var(--ec-border);
        }

        /* =========================================================
               THÈME ULTRA PRO
            ========================================================= */

        html[data-app-theme="ultra-pro"] .enseignant-create-hero {
            background: linear-gradient(115deg, #07162d 0%, #102d55 65%, #24558f 100%);
        }

        html[data-app-theme="ultra-pro"] .enseignant-panel,
        html[data-app-theme="ultra-pro"] .enseignant-overview-card {
            box-shadow: 0 7px 24px rgba(8, 26, 54, .075);
        }

        /* =========================================================
               THÈME ÉMERAUDE
            ========================================================= */

        html[data-app-theme="emerald"] .enseignant-create-page {
            --ec-blue: #0d936c;
            --ec-blue-light: #e4f7ef;
        }

        html[data-app-theme="emerald"] .enseignant-create-hero {
            background: linear-gradient(115deg, #073c32 0%, #0b6650 60%, #15936d 100%);
        }

        html[data-app-theme="emerald"] .enseignant-heading-icon,
        html[data-app-theme="emerald"] .enseignant-form-label {
            color: #0d936c;
            background: #e4f7ef;
        }

        html[data-app-theme="emerald"] .enseignant-info {
            border-left-color: #0d936c;
        }

        html[data-app-theme="emerald"] .enseignant-create-page form .form-control:focus,
        html[data-app-theme="emerald"] .enseignant-create-page form .form-select:focus {
            border-color: #0d936c;
            box-shadow: 0 0 0 3px rgba(13, 147, 108, .12);
        }

        /* =========================================================
               THÈME CRÈME / PRESTIGE
            ========================================================= */

        html[data-app-theme="warm"] .enseignant-create-page {
            --ec-text: #443626;
            --ec-muted: #8a7965;
            --ec-border: #e9ddc9;
            --ec-card: #fffdf8;
            --ec-soft: #f8f1e5;
            --ec-blue: #946a2c;
            --ec-blue-light: #f7edda;
        }

        html[data-app-theme="warm"] .enseignant-create-hero {
            background: linear-gradient(115deg, #392b20 0%, #665037 58%, #947344 100%);
        }

        html[data-app-theme="warm"] .enseignant-heading-icon,
        html[data-app-theme="warm"] .enseignant-form-label {
            color: #946a2c;
            background: #f7edda;
        }

        html[data-app-theme="warm"] .enseignant-info {
            border-left-color: #a77b3b;
        }

        html[data-app-theme="warm"] .enseignant-create-page form .form-control:focus,
        html[data-app-theme="warm"] .enseignant-create-page form .form-select:focus {
            border-color: #a77b3b;
            box-shadow: 0 0 0 3px rgba(167, 123, 59, .12);
        }

        /* =========================================================
               RESPONSIVE
            ========================================================= */

        @media (max-width: 1100px) {
            .enseignant-overview-grid {
                grid-template-columns: repeat(2, minmax(0, 1fr));
            }

            .enseignant-overview-card:last-child {
                grid-column: span 2;
            }
        }

        @media (max-width: 768px) {
            .enseignant-create-page {
                padding: 14px;
            }

            .enseignant-create-hero {
                padding: 27px 23px;
                border-radius: 17px;
            }

            .enseignant-hero-content {
                align-items: flex-start;
            }

            .enseignant-hero-actions {
                width: 100%;
            }

            .enseignant-hero-actions a {
                width: 100%;
            }

            .enseignant-overview-grid {
                grid-template-columns: 1fr;
                gap: 10px;
            }

            .enseignant-overview-card:last-child {
                grid-column: auto;
            }

            .enseignant-overview-card {
                min-height: 78px;
                padding: 14px 17px;
            }

            .enseignant-panel-heading {
                padding: 18px;
            }

            .enseignant-panel-body {
                padding: 18px;
            }

            .enseignant-form-footer {
                align-items: stretch;
                flex-direction: column;
            }

            .enseignant-footer-actions {
                width: 100%;
            }

            .enseignant-footer-actions a,
            .enseignant-footer-actions button {
                flex: 1;
            }
        }

        @media (max-width: 520px) {
            .enseignant-create-page {
                padding: 10px;
            }

            .enseignant-create-hero {
                padding: 23px 18px;
            }

            .enseignant-hero-text h1 {
                font-size: 1.55rem;
            }

            .enseignant-hero-text p {
                font-size: .82rem;
            }

            .enseignant-panel-heading {
                align-items: flex-start;
            }

            .enseignant-form-label {
                display: none;
            }

            .enseignant-info {
                padding: 13px;
            }

            .enseignant-footer-actions {
                flex-direction: column;
            }

            .enseignant-footer-actions a,
            .enseignant-footer-actions button {
                width: 100%;
                flex: auto;
            }
        }
    </style>
@endsection
