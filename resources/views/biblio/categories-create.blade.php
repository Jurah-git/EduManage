@extends('layouts.app')

@section('content')
    <div class="categories-create-page">

        {{-- EN-TÊTE PRINCIPAL --}}
        <section class="categories-create-hero">
            <div class="categories-hero-decoration categories-hero-decoration-one"></div>
            <div class="categories-hero-decoration categories-hero-decoration-two"></div>

            <div class="categories-hero-content">
                <div class="categories-hero-text">
                    <div class="categories-hero-eyebrow">
                        <i class="bi bi-book-half"></i>
                        ESPACE BIBLIOTHÈQUE
                    </div>

                    <h1>Nouvelle catégorie</h1>
                    <p>
                        Créez une catégorie pour organiser et classer
                        les ouvrages de votre bibliothèque scolaire.
                    </p>
                </div>

                <div class="categories-hero-actions">
                    <a href="{{ route('categories-livres.index') }}" class="categories-btn-hero-secondary">
                        <i class="bi bi-arrow-left"></i>
                        <span>Retour aux catégories</span>
                    </a>
                </div>
            </div>
        </section>

        {{-- ERREURS DE VALIDATION --}}
        @if ($errors->any())
            <div class="alert alert-danger alert-dismissible fade show categories-alert" role="alert">
                <i class="bi bi-exclamation-triangle-fill me-2"></i>
                <strong>Veuillez corriger les erreurs suivantes :</strong>

                <ul class="mb-0 mt-2">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>

                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Fermer"></button>
            </div>
        @endif

        {{-- INFORMATIONS --}}
        <div class="categories-overview-grid">

            <div class="categories-overview-card">
                <div class="categories-overview-icon icon-blue">
                    <i class="bi bi-folder-plus"></i>
                </div>
                <div>
                    <div class="categories-overview-label">Nouvelle catégorie</div>
                    <div class="categories-overview-description">
                        Créer un nouveau classement
                    </div>
                </div>
            </div>

            <div class="categories-overview-card">
                <div class="categories-overview-icon icon-gold">
                    <i class="bi bi-tags"></i>
                </div>
                <div>
                    <div class="categories-overview-label">Organisation</div>
                    <div class="categories-overview-description">
                        Regrouper les ouvrages par catégorie
                    </div>
                </div>
            </div>

            <div class="categories-overview-card">
                <div class="categories-overview-icon icon-green">
                    <i class="bi bi-journal-check"></i>
                </div>
                <div>
                    <div class="categories-overview-label">Catalogue</div>
                    <div class="categories-overview-description">
                        Faciliter la recherche des livres
                    </div>
                </div>
            </div>

        </div>

        {{-- FORMULAIRE --}}
        <section class="categories-panel">

            <div class="categories-panel-heading">
                <div class="categories-heading-left">
                    <div class="categories-heading-icon">
                        <i class="bi bi-folder2-open"></i>
                    </div>

                    <div>
                        <h2>Informations de la catégorie</h2>
                        <p>Renseignez les informations de la nouvelle catégorie.</p>
                    </div>
                </div>

                <span class="categories-required-label">
                    <i class="bi bi-pencil-square me-1"></i>
                    Création
                </span>
            </div>

            <div class="categories-panel-body">

                <form method="POST" action="{{ route('categories-livres.store') }}">
                    @csrf

                    <div class="categories-form-grid">

                        {{-- NOM --}}
                        <div class="categories-field categories-field-full">
                            <label for="nom">
                                <i class="bi bi-folder"></i>
                                Nom de la catégorie
                                <span class="text-danger">*</span>
                            </label>

                            <input type="text" id="nom" name="nom"
                                class="form-control @error('nom') is-invalid @enderror" value="{{ old('nom') }}"
                                maxlength="100" required autofocus placeholder="Ex. Romans, Sciences, Histoire...">

                            @error('nom')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror

                            <small class="categories-field-help">
                                <i class="bi bi-info-circle me-1"></i>
                                Le nom permet d'identifier rapidement cette catégorie.
                            </small>
                        </div>

                        {{-- DESCRIPTION --}}
                        <div class="categories-field categories-field-full">
                            <label for="description">
                                <i class="bi bi-card-text"></i>
                                Description
                                <span class="categories-optional">(Facultatif)</span>
                            </label>

                            <textarea id="description" name="description" class="form-control @error('description') is-invalid @enderror"
                                rows="5" placeholder="Décrivez brièvement les ouvrages qui appartiennent à cette catégorie...">{{ old('description') }}</textarea>

                            @error('description')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror

                            <small class="categories-field-help">
                                <i class="bi bi-lightbulb me-1"></i>
                                Ajoutez une description pour préciser le contenu de cette catégorie.
                            </small>
                        </div>

                    </div>

                    {{-- ACTIONS --}}
                    <div class="categories-form-footer">

                        <a href="{{ route('categories-livres.index') }}" class="categories-btn-reset">
                            <i class="bi bi-x-lg"></i>
                            <span>Annuler</span>
                        </a>

                        <button type="submit" class="categories-btn-submit">
                            <i class="bi bi-check-lg"></i>
                            <span>Enregistrer la catégorie</span>
                        </button>

                    </div>

                </form>

            </div>
        </section>

        {{-- CONSEIL --}}
        <div class="categories-tip">
            <div class="categories-tip-icon">
                <i class="bi bi-lightbulb"></i>
            </div>

            <div>
                <div class="categories-tip-title">Conseil d'organisation</div>
                <p>
                    Créez des catégories cohérentes comme Romans, Sciences,
                    Histoire ou Manuels scolaires afin de faciliter le classement
                    et la recherche des ouvrages.
                </p>
            </div>
        </div>

    </div>

    <style>
        /* =========================================================
               CATÉGORIES - CRÉATION
               Design premium EduManage
            ========================================================= */

        .categories-create-page {
            --li-navy: #0b1933;
            --li-navy-light: #142b50;
            --li-blue: #2563eb;
            --li-blue-light: #eaf1ff;
            --li-gold: #f2cc70;
            --li-text: #17243b;
            --li-muted: #718096;
            --li-border: #e6ebf2;
            --li-card: #ffffff;
            --li-soft: #f6f8fc;

            color: var(--li-text);
            padding: 24px;
            max-width: 100%;
        }

        /* HERO */

        .categories-create-hero {
            position: relative;
            overflow: hidden;
            padding: 34px 38px;
            margin-bottom: 25px;
            border-radius: 22px;
            background: linear-gradient(115deg, #0b1933 0%, #142e56 58%, #1d4b85 100%);
            color: #fff;
            box-shadow: 0 12px 30px rgba(11, 25, 51, .16);
        }

        .categories-hero-content {
            position: relative;
            z-index: 2;
            display: flex;
            align-items: center;
            justify-content: space-between;
            flex-wrap: wrap;
            gap: 25px;
        }

        .categories-hero-decoration {
            position: absolute;
            border-radius: 50%;
            pointer-events: none;
            border: 1px solid rgba(255, 255, 255, .08);
        }

        .categories-hero-decoration-one {
            width: 280px;
            height: 280px;
            right: 12%;
            top: -170px;
            box-shadow: 0 0 0 35px rgba(255, 255, 255, .025),
                0 0 0 70px rgba(255, 255, 255, .02);
        }

        .categories-hero-decoration-two {
            width: 170px;
            height: 170px;
            right: -45px;
            bottom: -105px;
            background: rgba(242, 204, 112, .07);
        }

        .categories-hero-eyebrow {
            display: inline-flex;
            align-items: center;
            gap: 9px;
            color: var(--li-gold);
            font-size: .72rem;
            font-weight: 800;
            letter-spacing: 1.7px;
            margin-bottom: 12px;
        }

        .categories-hero-eyebrow i {
            font-size: 1rem;
        }

        .categories-hero-text h1 {
            color: #fff;
            font-size: clamp(1.65rem, 3vw, 2.15rem);
            font-weight: 800;
            letter-spacing: -.6px;
            margin: 0 0 9px;
        }

        .categories-hero-text p {
            color: rgba(255, 255, 255, .75);
            margin: 0;
            font-size: .94rem;
            max-width: 600px;
        }

        .categories-hero-actions {
            display: flex;
            align-items: center;
            flex-wrap: wrap;
            gap: 11px;
        }

        .categories-btn-hero-secondary {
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

        .categories-btn-hero-secondary:hover {
            color: #fff;
            background: rgba(255, 255, 255, .17);
            transform: translateY(-2px);
        }

        /* ALERTES */

        .categories-alert {
            border: 0;
            border-radius: 13px;
            padding: 15px 18px;
            margin-bottom: 20px;
            box-shadow: 0 4px 15px rgba(0, 0, 0, .04);
        }

        /* CARTES D'APERÇU */

        .categories-overview-grid {
            display: grid;
            grid-template-columns: repeat(3, minmax(0, 1fr));
            gap: 16px;
            margin-bottom: 23px;
        }

        .categories-overview-card {
            display: flex;
            align-items: center;
            gap: 15px;
            padding: 19px 21px;
            min-height: 92px;
            background: var(--li-card);
            border: 1px solid var(--li-border);
            border-radius: 16px;
            box-shadow: 0 4px 15px rgba(20, 40, 75, .035);
            transition: transform .2s ease, box-shadow .2s ease;
        }

        .categories-overview-card:hover {
            transform: translateY(-3px);
            box-shadow: 0 9px 22px rgba(20, 40, 75, .07);
        }

        .categories-overview-icon {
            width: 48px;
            height: 48px;
            flex: 0 0 48px;
            display: flex;
            align-items: center;
            justify-content: center;
            border-radius: 14px;
            font-size: 1.3rem;
        }

        .categories-overview-icon.icon-blue {
            background: #eaf1ff;
            color: #2563eb;
        }

        .categories-overview-icon.icon-gold {
            background: #fff6df;
            color: #b98216;
        }

        .categories-overview-icon.icon-green {
            background: #e7f8ef;
            color: #16834b;
        }

        .categories-overview-label {
            font-weight: 800;
            font-size: .94rem;
            color: var(--li-text);
            margin-bottom: 4px;
        }

        .categories-overview-description {
            color: var(--li-muted);
            font-size: .78rem;
        }

        /* PANNEAU */

        .categories-panel {
            background: var(--li-card);
            border: 1px solid var(--li-border);
            border-radius: 18px;
            box-shadow: 0 5px 20px rgba(20, 40, 75, .045);
            overflow: hidden;
            margin-bottom: 23px;
        }

        .categories-panel-heading {
            display: flex;
            align-items: center;
            justify-content: space-between;
            flex-wrap: wrap;
            gap: 15px;
            padding: 22px 25px;
            border-bottom: 1px solid var(--li-border);
        }

        .categories-heading-left {
            display: flex;
            align-items: center;
            gap: 13px;
        }

        .categories-heading-icon {
            width: 43px;
            height: 43px;
            display: flex;
            align-items: center;
            justify-content: center;
            flex: 0 0 43px;
            border-radius: 13px;
            color: var(--li-blue);
            background: var(--li-blue-light);
            font-size: 1.15rem;
        }

        .categories-panel-heading h2 {
            font-size: 1.02rem;
            font-weight: 800;
            color: var(--li-text);
            margin: 0 0 4px;
        }

        .categories-panel-heading p {
            color: var(--li-muted);
            font-size: .8rem;
            margin: 0;
        }

        .categories-required-label {
            display: inline-flex;
            align-items: center;
            padding: 7px 12px;
            color: #2563eb;
            background: var(--li-blue-light);
            border-radius: 30px;
            font-size: .75rem;
            font-weight: 750;
        }

        .categories-panel-body {
            padding: 26px 25px;
        }

        /* CHAMPS */

        .categories-form-grid {
            display: grid;
            grid-template-columns: repeat(2, minmax(0, 1fr));
            gap: 23px 20px;
        }

        .categories-field {
            min-width: 0;
        }

        .categories-field-full {
            grid-column: span 2;
        }

        .categories-field label {
            display: flex;
            align-items: center;
            gap: 7px;
            color: var(--li-text);
            font-size: .84rem;
            font-weight: 750;
            margin-bottom: 9px;
        }

        .categories-field label i {
            color: var(--li-blue);
            font-size: .95rem;
        }

        .categories-optional {
            color: var(--li-muted);
            font-size: .75rem;
            font-weight: 500;
        }

        .categories-field .form-control {
            width: 100%;
            min-height: 47px;
            padding: 11px 14px;
            border: 1px solid var(--li-border);
            border-radius: 10px;
            background-color: var(--li-card);
            color: var(--li-text);
            font-size: .86rem;
            box-shadow: none;
            transition: border-color .2s, box-shadow .2s;
        }

        .categories-field textarea.form-control {
            min-height: 135px;
            resize: vertical;
        }

        .categories-field .form-control::placeholder {
            color: #9aa6b6;
        }

        .categories-field .form-control:focus {
            border-color: var(--li-blue);
            box-shadow: 0 0 0 3px rgba(37, 99, 235, .11);
        }

        .categories-field .form-control.is-invalid {
            border-color: #dc3545;
        }

        .categories-field-help {
            display: block;
            color: var(--li-muted);
            font-size: .75rem;
            margin-top: 8px;
        }

        .categories-field .invalid-feedback {
            font-size: .78rem;
        }

        /* ACTIONS */

        .categories-form-footer {
            display: flex;
            align-items: center;
            justify-content: flex-end;
            flex-wrap: wrap;
            gap: 10px;
            padding-top: 23px;
            margin-top: 26px;
            border-top: 1px solid var(--li-border);
        }

        .categories-btn-submit,
        .categories-btn-reset {
            min-height: 43px;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 8px;
            border-radius: 10px;
            padding: 0 18px;
            font-size: .83rem;
            font-weight: 750;
            text-decoration: none;
            transition: all .2s ease;
        }

        .categories-btn-submit {
            color: #fff;
            background: linear-gradient(135deg, #2563eb, #1748b5);
            border: 0;
            box-shadow: 0 4px 10px rgba(37, 99, 235, .16);
        }

        .categories-btn-submit:hover {
            color: #fff;
            background: #1748b5;
            transform: translateY(-1px);
        }

        .categories-btn-reset {
            color: var(--li-muted);
            background: var(--li-soft);
            border: 1px solid var(--li-border);
        }

        .categories-btn-reset:hover {
            color: var(--li-blue);
            border-color: var(--li-blue);
            background: var(--li-blue-light);
        }

        /* CONSEIL */

        .categories-tip {
            display: flex;
            align-items: flex-start;
            gap: 13px;
            padding: 17px 20px;
            background: var(--li-card);
            border: 1px solid var(--li-border);
            border-radius: 15px;
            box-shadow: 0 4px 15px rgba(20, 40, 75, .035);
        }

        .categories-tip-icon {
            width: 42px;
            height: 42px;
            flex: 0 0 42px;
            display: flex;
            align-items: center;
            justify-content: center;
            border-radius: 13px;
            background: #fff6df;
            color: #b98216;
            font-size: 1.2rem;
        }

        .categories-tip-title {
            color: var(--li-text);
            font-size: .86rem;
            font-weight: 800;
            margin-bottom: 4px;
        }

        .categories-tip p {
            color: var(--li-muted);
            font-size: .8rem;
            line-height: 1.5;
            margin: 0;
        }

        /* =========================================================
               THÈME SOMBRE
            ========================================================= */

        html[data-app-theme="dark"] .categories-create-page {
            --li-text: #e7edf7;
            --li-muted: #a1aec2;
            --li-border: #2a3b54;
            --li-card: #17263d;
            --li-soft: #1d304b;
            --li-blue-light: #203b64;
        }

        html[data-app-theme="dark"] .categories-create-hero {
            background: linear-gradient(115deg, #101d32, #172d4d 60%, #1d416c);
        }

        html[data-app-theme="dark"] .categories-overview-icon.icon-blue,
        html[data-app-theme="dark"] .categories-heading-icon {
            color: #8eb5ff;
            background: #203b64;
        }

        html[data-app-theme="dark"] .categories-overview-icon.icon-gold {
            color: #f2cc70;
            background: #493c24;
        }

        html[data-app-theme="dark"] .categories-overview-icon.icon-green {
            color: #73d6a0;
            background: #1d4537;
        }

        html[data-app-theme="dark"] .categories-required-label {
            color: #a8c8ff;
            background: #203b64;
        }

        html[data-app-theme="dark"] .categories-field .form-control {
            color: var(--li-text);
            background-color: #122138;
            border-color: var(--li-border);
        }

        html[data-app-theme="dark"] .categories-field .form-control::placeholder {
            color: #8393aa;
        }

        html[data-app-theme="dark"] .categories-tip-icon {
            color: #f2cc70;
            background: #493c24;
        }

        /* =========================================================
               THÈME ULTRA PRO
            ========================================================= */

        html[data-app-theme="ultra-pro"] .categories-create-page {
            --li-navy: #07162d;
            --li-blue: #3478f6;
            --li-gold: #e8bd62;
        }

        html[data-app-theme="ultra-pro"] .categories-create-hero {
            background: linear-gradient(115deg, #07162d 0%, #102d55 65%, #24558f 100%);
        }

        html[data-app-theme="ultra-pro"] .categories-panel,
        html[data-app-theme="ultra-pro"] .categories-overview-card,
        html[data-app-theme="ultra-pro"] .categories-tip {
            box-shadow: 0 7px 24px rgba(8, 26, 54, .075);
        }

        /* =========================================================
               THÈME ÉMERAUDE
            ========================================================= */

        html[data-app-theme="emerald"] .categories-create-page {
            --li-blue: #0d936c;
            --li-blue-light: #e4f7ef;
        }

        html[data-app-theme="emerald"] .categories-create-hero {
            background: linear-gradient(115deg, #073c32 0%, #0b6650 60%, #15936d 100%);
        }

        html[data-app-theme="emerald"] .categories-heading-icon,
        html[data-app-theme="emerald"] .categories-required-label {
            color: #0d936c;
            background: #e4f7ef;
        }

        html[data-app-theme="emerald"] .categories-btn-submit {
            background: linear-gradient(135deg, #0d936c, #087253);
        }

        html[data-app-theme="emerald"] .categories-field .form-control:focus {
            border-color: #0d936c;
            box-shadow: 0 0 0 3px rgba(13, 147, 108, .12);
        }

        /* =========================================================
               THÈME CRÈME / PRESTIGE
            ========================================================= */

        html[data-app-theme="warm"] .categories-create-page {
            --li-text: #443626;
            --li-muted: #8a7965;
            --li-border: #e9ddc9;
            --li-card: #fffdf8;
            --li-soft: #f8f1e5;
            --li-blue: #946a2c;
            --li-blue-light: #f7edda;
        }

        html[data-app-theme="warm"] .categories-create-hero {
            background: linear-gradient(115deg, #392b20 0%, #665037 58%, #947344 100%);
        }

        html[data-app-theme="warm"] .categories-heading-icon,
        html[data-app-theme="warm"] .categories-required-label {
            color: #946a2c;
            background: #f7edda;
        }

        html[data-app-theme="warm"] .categories-btn-submit {
            background: linear-gradient(135deg, #a77b3b, #805b27);
        }

        html[data-app-theme="warm"] .categories-field .form-control:focus {
            border-color: #a77b3b;
            box-shadow: 0 0 0 3px rgba(167, 123, 59, .12);
        }

        html[data-app-theme="warm"] .categories-tip-icon {
            color: #946a2c;
            background: #f7edda;
        }

        /* =========================================================
               RESPONSIVE
            ========================================================= */

        @media (max-width: 1100px) {
            .categories-overview-grid {
                grid-template-columns: repeat(2, minmax(0, 1fr));
            }
        }

        @media (max-width: 768px) {
            .categories-create-page {
                padding: 14px;
            }

            .categories-create-hero {
                padding: 27px 23px;
                border-radius: 17px;
            }

            .categories-hero-content {
                align-items: flex-start;
            }

            .categories-hero-actions {
                width: 100%;
            }

            .categories-hero-actions a {
                flex: 1;
            }

            .categories-overview-grid {
                grid-template-columns: 1fr;
                gap: 10px;
            }

            .categories-overview-card {
                min-height: 78px;
                padding: 14px 17px;
            }

            .categories-panel-heading {
                padding: 18px;
            }

            .categories-panel-body {
                padding: 18px;
            }
        }

        @media (max-width: 520px) {
            .categories-create-page {
                padding: 10px;
            }

            .categories-create-hero {
                padding: 23px 18px;
            }

            .categories-hero-text h1 {
                font-size: 1.55rem;
            }

            .categories-hero-text p {
                font-size: .82rem;
            }

            .categories-hero-actions {
                flex-direction: column;
            }

            .categories-hero-actions a {
                width: 100%;
            }

            .categories-form-grid {
                grid-template-columns: 1fr;
            }

            .categories-field-full {
                grid-column: span 1;
            }

            .categories-form-footer {
                flex-direction: column-reverse;
                align-items: stretch;
            }

            .categories-btn-submit,
            .categories-btn-reset {
                width: 100%;
            }

            .categories-panel-heading {
                align-items: flex-start;
            }
        }
    </style>
@endsection
