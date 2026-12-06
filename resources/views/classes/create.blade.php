@extends('layouts.app')

@section('content')
    <div class="classes-create-page">

        {{-- EN-TÊTE PRINCIPAL --}}
        <section class="classes-create-hero">
            <div class="classes-hero-decoration classes-hero-decoration-one"></div>
            <div class="classes-hero-decoration classes-hero-decoration-two"></div>

            <div class="classes-hero-content">
                <div class="classes-hero-text">
                    <div class="classes-hero-eyebrow">
                        <i class="bi bi-mortarboard-fill"></i>
                        GESTION SCOLAIRE
                    </div>

                    <h1>Créer une nouvelle classe</h1>
                    <p>
                        Configurez une nouvelle classe et préparez
                        l'organisation de vos élèves.
                    </p>
                </div>

                <div class="classes-hero-actions">
                    <a href="{{ route('classes.index') }}" class="classes-btn-hero-secondary">
                        <i class="bi bi-arrow-left"></i>
                        <span>Retour aux classes</span>
                    </a>
                </div>
            </div>
        </section>

        {{-- MESSAGES D'ERREUR --}}
        @if ($errors->any())
            <div class="alert alert-danger alert-dismissible fade show classes-alert" role="alert">
                <i class="bi bi-exclamation-triangle-fill me-2"></i>
                <strong>Vérifiez les informations saisies.</strong>

                <ul class="mb-0 mt-2">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>

                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Fermer"></button>
            </div>
        @endif

        {{-- CARTES D'INFORMATION --}}
        <div class="classes-overview-grid">

            <div class="classes-overview-card">
                <div class="classes-overview-icon icon-blue">
                    <i class="bi bi-mortarboard-fill"></i>
                </div>
                <div>
                    <div class="classes-overview-label">Nouvelle classe</div>
                    <div class="classes-overview-description">Créer une classe dans l'établissement</div>
                </div>
            </div>

            <div class="classes-overview-card">
                <div class="classes-overview-icon icon-gold">
                    <i class="bi bi-pencil-square"></i>
                </div>
                <div>
                    <div class="classes-overview-label">Identification</div>
                    <div class="classes-overview-description">Définir le nom de la classe</div>
                </div>
            </div>

            <div class="classes-overview-card">
                <div class="classes-overview-icon icon-green">
                    <i class="bi bi-shield-check"></i>
                </div>
                <div>
                    <div class="classes-overview-label">Enregistrement</div>
                    <div class="classes-overview-description">Validation avant création</div>
                </div>
            </div>

        </div>

        {{-- CONTENU PRINCIPAL --}}
        <div class="classes-create-grid">

            {{-- FORMULAIRE --}}
            <section class="classes-panel classes-form-panel">

                <div class="classes-panel-heading">
                    <div class="classes-heading-left">
                        <div class="classes-heading-icon">
                            <i class="bi bi-pencil-square"></i>
                        </div>

                        <div>
                            <h2>Informations de la classe</h2>
                            <p>Renseignez les informations nécessaires.</p>
                        </div>
                    </div>

                    <span class="classes-required-label">
                        <span></span>
                        Champ obligatoire
                    </span>
                </div>

                <div class="classes-panel-body">

                    <div class="classes-step">
                        <span class="classes-step-number">01</span>

                        <div>
                            <strong>Identification</strong>
                            <p>Définissez le nom de votre classe.</p>
                        </div>
                    </div>

                    <form method="POST" action="{{ route('classes.store') }}">
                        @csrf

                        <div class="classes-field">

                            <label for="nom">
                                <i class="bi bi-mortarboard"></i>
                                Nom de la classe
                                <span class="text-danger">*</span>
                            </label>

                            <div class="classes-input-wrapper">
                                <div class="classes-input-icon">
                                    <i class="bi bi-mortarboard-fill"></i>
                                </div>

                                <input type="text" id="nom" name="nom"
                                    class="form-control @error('nom') is-invalid @enderror"
                                    placeholder="Exemple : 6ème A, Terminale C..." value="{{ old('nom') }}"
                                    maxlength="100" required autofocus autocomplete="off">
                            </div>

                            @error('nom')
                                <div class="classes-field-error">
                                    <i class="bi bi-exclamation-circle"></i>
                                    {{ $message }}
                                </div>
                            @enderror

                            <small class="classes-input-help">
                                <i class="bi bi-info-circle"></i>
                                Choisissez un nom clair et facilement identifiable.
                            </small>

                        </div>

                        {{-- CONSEIL --}}
                        <div class="classes-tip">
                            <div class="classes-tip-icon">
                                <i class="bi bi-lightbulb-fill"></i>
                            </div>

                            <div>
                                <strong>Conseil</strong>
                                <p>
                                    Utilisez une nomenclature cohérente pour faciliter
                                    l'organisation des élèves et le suivi pédagogique.
                                </p>
                            </div>
                        </div>

                        {{-- BOUTONS --}}
                        <div class="classes-form-footer">

                            <a href="{{ route('classes.index') }}" class="classes-btn-cancel">
                                <i class="bi bi-x-lg"></i>
                                Annuler
                            </a>

                            <button type="submit" class="classes-btn-submit">
                                <i class="bi bi-check-circle-fill"></i>
                                Enregistrer la classe
                            </button>

                        </div>

                    </form>

                </div>
            </section>

            {{-- COLONNE APERÇU --}}
            <div class="classes-preview-column">

                {{-- APERÇU --}}
                <section class="classes-panel classes-preview-panel">

                    <div class="classes-panel-heading classes-preview-heading">
                        <div class="classes-heading-left">
                            <div class="classes-heading-icon">
                                <i class="bi bi-eye-fill"></i>
                            </div>

                            <div>
                                <h2>Aperçu en direct</h2>
                                <p>Visualisez votre nouvelle classe.</p>
                            </div>
                        </div>

                        <span class="classes-live-badge">
                            <span></span>
                            Live
                        </span>
                    </div>

                    <div class="classes-preview-body">

                        <div class="classes-preview-illustration">
                            <div class="classes-preview-circle">
                                <i class="bi bi-building"></i>
                            </div>

                            <div class="classes-preview-decoration decoration-one"></div>
                            <div class="classes-preview-decoration decoration-two"></div>
                        </div>

                        <span class="classes-preview-label">NOM DE LA CLASSE</span>

                        <h3 id="previewNom">
                            {{ old('nom') ?: 'Nom de votre classe' }}
                        </h3>

                        <div class="classes-preview-divider"></div>

                        <div class="classes-preview-info">

                            <div class="classes-info-item">
                                <div class="classes-info-icon blue">
                                    <i class="bi bi-people-fill"></i>
                                </div>

                                <div>
                                    <small>Effectif</small>
                                    <strong>0 élève</strong>
                                </div>
                            </div>

                            <div class="classes-info-item">
                                <div class="classes-info-icon purple">
                                    <i class="bi bi-calendar-check"></i>
                                </div>

                                <div>
                                    <small>Statut</small>
                                    <strong>Nouvelle classe</strong>
                                </div>
                            </div>

                        </div>

                        <div class="classes-preview-note">
                            <i class="bi bi-info-circle-fill"></i>
                            Cet aperçu est une simulation. Les informations définitives
                            seront enregistrées après validation.
                        </div>

                    </div>
                </section>

                {{-- AIDE --}}
                <div class="classes-help-card">
                    <div class="classes-help-icon">
                        <i class="bi bi-shield-check"></i>
                    </div>

                    <div>
                        <strong>Création sécurisée</strong>
                        <p>
                            Les informations seront soumises à la validation
                            de votre application avant leur enregistrement.
                        </p>
                    </div>
                </div>

            </div>

        </div>
    </div>

    <style>
        /* =========================================================
               CLASSES - CRÉATION
               Design premium EduManage inspiré de livres/index
            ========================================================= */

        .classes-create-page {
            --cc-blue: #2563eb;
            --cc-blue-light: #eaf1ff;
            --cc-gold: #f2cc70;
            --cc-text: #17243b;
            --cc-muted: #718096;
            --cc-border: #e6ebf2;
            --cc-card: #ffffff;
            --cc-soft: #f6f8fc;

            color: var(--cc-text);
            padding: 24px;
            max-width: 100%;
        }

        /* HERO */

        .classes-create-hero {
            position: relative;
            overflow: hidden;
            padding: 34px 38px;
            margin-bottom: 25px;
            border-radius: 22px;
            background: linear-gradient(115deg, #0b1933 0%, #142e56 58%, #1d4b85 100%);
            color: #fff;
            box-shadow: 0 12px 30px rgba(11, 25, 51, .16);
        }

        .classes-hero-content {
            position: relative;
            z-index: 2;
            display: flex;
            align-items: center;
            justify-content: space-between;
            flex-wrap: wrap;
            gap: 25px;
        }

        .classes-hero-decoration {
            position: absolute;
            border-radius: 50%;
            pointer-events: none;
            border: 1px solid rgba(255, 255, 255, .08);
        }

        .classes-hero-decoration-one {
            width: 280px;
            height: 280px;
            right: 12%;
            top: -170px;
            box-shadow:
                0 0 0 35px rgba(255, 255, 255, .025),
                0 0 0 70px rgba(255, 255, 255, .02);
        }

        .classes-hero-decoration-two {
            width: 170px;
            height: 170px;
            right: -45px;
            bottom: -105px;
            background: rgba(242, 204, 112, .07);
        }

        .classes-hero-eyebrow {
            display: inline-flex;
            align-items: center;
            gap: 9px;
            color: var(--cc-gold);
            font-size: .72rem;
            font-weight: 800;
            letter-spacing: 1.7px;
            margin-bottom: 12px;
        }

        .classes-hero-eyebrow i {
            font-size: 1rem;
        }

        .classes-hero-text h1 {
            color: #fff;
            font-size: clamp(1.65rem, 3vw, 2.15rem);
            font-weight: 800;
            letter-spacing: -.6px;
            margin: 0 0 9px;
        }

        .classes-hero-text p {
            color: rgba(255, 255, 255, .75);
            margin: 0;
            font-size: .94rem;
            max-width: 600px;
        }

        .classes-hero-actions {
            display: flex;
            align-items: center;
            flex-wrap: wrap;
            gap: 11px;
        }

        .classes-btn-hero-secondary {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 9px;
            padding: 12px 18px;
            border-radius: 11px;
            text-decoration: none;
            font-size: .88rem;
            font-weight: 750;
            transition: all .2s ease;
            color: #fff;
            background: rgba(255, 255, 255, .09);
            border: 1px solid rgba(255, 255, 255, .23);
        }

        .classes-btn-hero-secondary:hover {
            color: #fff;
            background: rgba(255, 255, 255, .17);
            transform: translateY(-2px);
        }

        /* ALERTES */

        .classes-alert {
            border: 0;
            border-radius: 13px;
            padding: 15px 18px;
            margin-bottom: 20px;
            box-shadow: 0 4px 15px rgba(0, 0, 0, .04);
        }

        /* CARTES D'APERÇU */

        .classes-overview-grid {
            display: grid;
            grid-template-columns: repeat(3, minmax(0, 1fr));
            gap: 16px;
            margin-bottom: 23px;
        }

        .classes-overview-card {
            display: flex;
            align-items: center;
            gap: 15px;
            padding: 19px 21px;
            min-height: 92px;
            background: var(--cc-card);
            border: 1px solid var(--cc-border);
            border-radius: 16px;
            box-shadow: 0 4px 15px rgba(20, 40, 75, .035);
            transition: transform .2s ease, box-shadow .2s ease;
        }

        .classes-overview-card:hover {
            transform: translateY(-3px);
            box-shadow: 0 9px 22px rgba(20, 40, 75, .07);
        }

        .classes-overview-icon {
            width: 48px;
            height: 48px;
            flex: 0 0 48px;
            display: flex;
            align-items: center;
            justify-content: center;
            border-radius: 14px;
            font-size: 1.3rem;
        }

        .icon-blue {
            background: #eaf1ff;
            color: #2563eb;
        }

        .icon-gold {
            background: #fff6df;
            color: #b98216;
        }

        .icon-green {
            background: #e7f8ef;
            color: #16834b;
        }

        .classes-overview-label {
            font-weight: 800;
            font-size: .94rem;
            color: var(--cc-text);
            margin-bottom: 4px;
        }

        .classes-overview-description {
            color: var(--cc-muted);
            font-size: .78rem;
        }

        /* GRILLE PRINCIPALE */

        .classes-create-grid {
            display: grid;
            grid-template-columns: minmax(0, 1.4fr) minmax(290px, .85fr);
            gap: 23px;
            align-items: start;
        }

        /* PANNEAUX */

        .classes-panel {
            background: var(--cc-card);
            border: 1px solid var(--cc-border);
            border-radius: 18px;
            box-shadow: 0 5px 20px rgba(20, 40, 75, .045);
            overflow: hidden;
        }

        .classes-panel-heading {
            display: flex;
            align-items: center;
            justify-content: space-between;
            flex-wrap: wrap;
            gap: 15px;
            padding: 22px 25px;
            border-bottom: 1px solid var(--cc-border);
        }

        .classes-heading-left {
            display: flex;
            align-items: center;
            gap: 13px;
            min-width: 0;
        }

        .classes-heading-icon {
            width: 43px;
            height: 43px;
            display: flex;
            align-items: center;
            justify-content: center;
            flex: 0 0 43px;
            border-radius: 13px;
            color: var(--cc-blue);
            background: var(--cc-blue-light);
            font-size: 1.15rem;
        }

        .classes-panel-heading h2 {
            font-size: 1.02rem;
            font-weight: 800;
            color: var(--cc-text);
            margin: 0 0 4px;
        }

        .classes-panel-heading p {
            color: var(--cc-muted);
            font-size: .8rem;
            margin: 0;
        }

        .classes-required-label {
            display: inline-flex;
            align-items: center;
            gap: 7px;
            color: var(--cc-muted);
            font-size: .72rem;
            font-weight: 750;
            white-space: nowrap;
        }

        .classes-required-label span {
            width: 7px;
            height: 7px;
            display: inline-block;
            border-radius: 50%;
            background: #dc3545;
        }

        .classes-panel-body {
            padding: 27px;
        }

        /* ÉTAPE */

        .classes-step {
            display: flex;
            align-items: center;
            gap: 13px;
            margin-bottom: 29px;
        }

        .classes-step-number {
            width: 42px;
            height: 42px;
            flex: 0 0 42px;
            border-radius: 12px;
            background: #eaf1ff;
            color: #2563eb;
            display: flex;
            align-items: center;
            justify-content: center;
            font-weight: 850;
            font-size: .8rem;
        }

        .classes-step strong {
            font-size: .86rem;
            display: block;
            color: var(--cc-text);
        }

        .classes-step p {
            font-size: .75rem;
            color: var(--cc-muted);
            margin: 3px 0 0;
        }

        /* CHAMP */

        .classes-field {
            margin-bottom: 23px;
        }

        .classes-field label {
            display: flex;
            align-items: center;
            gap: 8px;
            color: var(--cc-text);
            font-size: .82rem;
            font-weight: 750;
            margin-bottom: 9px;
        }

        .classes-field label i {
            color: var(--cc-blue);
        }

        .classes-input-wrapper {
            display: flex;
            align-items: center;
            min-height: 48px;
            border: 1px solid var(--cc-border);
            border-radius: 10px;
            background: var(--cc-card);
            overflow: hidden;
            transition: border-color .2s, box-shadow .2s;
        }

        .classes-input-wrapper:focus-within {
            border-color: var(--cc-blue);
            box-shadow: 0 0 0 3px rgba(37, 99, 235, .11);
        }

        .classes-input-icon {
            width: 48px;
            flex: 0 0 48px;
            display: flex;
            align-items: center;
            justify-content: center;
            color: var(--cc-blue);
            font-size: 1rem;
        }

        .classes-input-wrapper .form-control {
            min-height: 48px;
            border: 0;
            border-radius: 0;
            background: transparent;
            color: var(--cc-text);
            font-size: .85rem;
            box-shadow: none;
            padding-left: 0;
        }

        .classes-input-wrapper .form-control:focus {
            background: transparent;
            color: var(--cc-text);
            box-shadow: none;
        }

        .classes-input-wrapper .form-control::placeholder {
            color: #9aa6b6;
        }

        .classes-field-error {
            color: #dc3545;
            font-size: .75rem;
            margin-top: 8px;
        }

        .classes-input-help {
            display: block;
            color: var(--cc-muted);
            font-size: .73rem;
            margin-top: 10px;
        }

        .classes-input-help i {
            color: var(--cc-blue);
            margin-right: 4px;
        }

        /* CONSEIL */

        .classes-tip {
            display: flex;
            align-items: flex-start;
            gap: 13px;
            padding: 16px;
            background: var(--cc-soft);
            border: 1px solid var(--cc-border);
            border-radius: 12px;
            margin-top: 28px;
        }

        .classes-tip-icon {
            color: #b98216;
            font-size: 1.2rem;
            flex: 0 0 auto;
        }

        .classes-tip strong {
            font-size: .8rem;
            color: var(--cc-text);
        }

        .classes-tip p {
            margin: 5px 0 0;
            font-size: .75rem;
            color: var(--cc-muted);
            line-height: 1.6;
        }

        /* BOUTONS */

        .classes-form-footer {
            display: flex;
            justify-content: flex-end;
            gap: 10px;
            padding-top: 24px;
            margin-top: 25px;
            border-top: 1px solid var(--cc-border);
        }

        .classes-btn-cancel,
        .classes-btn-submit {
            min-height: 43px;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 8px;
            border-radius: 10px;
            padding: 0 18px;
            font-size: .82rem;
            font-weight: 750;
            text-decoration: none;
            transition: all .2s ease;
            cursor: pointer;
        }

        .classes-btn-cancel {
            color: var(--cc-muted);
            background: var(--cc-soft);
            border: 1px solid var(--cc-border);
        }

        .classes-btn-cancel:hover {
            color: var(--cc-text);
            border-color: var(--cc-muted);
        }

        .classes-btn-submit {
            color: #fff;
            background: linear-gradient(135deg, #2563eb, #1748b5);
            border: 0;
            box-shadow: 0 4px 10px rgba(37, 99, 235, .16);
        }

        .classes-btn-submit:hover {
            color: #fff;
            background: #1748b5;
            transform: translateY(-1px);
            box-shadow: 0 7px 16px rgba(37, 99, 235, .22);
        }

        /* APERÇU */

        .classes-preview-column {
            display: flex;
            flex-direction: column;
            gap: 17px;
        }

        .classes-preview-heading {
            padding: 20px 21px;
        }

        .classes-live-badge {
            display: inline-flex;
            align-items: center;
            gap: 7px;
            padding: 7px 11px;
            color: #16834b;
            background: #e7f8ef;
            border-radius: 30px;
            font-size: .72rem;
            font-weight: 800;
        }

        .classes-live-badge span {
            width: 7px;
            height: 7px;
            border-radius: 50%;
            background: #20a45e;
        }

        .classes-preview-body {
            padding: 23px;
        }

        .classes-preview-illustration {
            height: 140px;
            background: linear-gradient(135deg, #eaf1ff, #e7f8ef);
            border-radius: 14px;
            position: relative;
            display: flex;
            justify-content: center;
            align-items: center;
            overflow: hidden;
            margin-bottom: 24px;
        }

        .classes-preview-circle {
            width: 82px;
            height: 82px;
            background: #fff;
            color: #2563eb;
            border-radius: 23px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 2rem;
            box-shadow: 0 9px 25px rgba(37, 99, 235, .13);
            z-index: 1;
        }

        .classes-preview-decoration {
            position: absolute;
            border-radius: 50%;
            background: rgba(37, 99, 235, .09);
        }

        .decoration-one {
            width: 120px;
            height: 120px;
            left: -30px;
            bottom: -65px;
        }

        .decoration-two {
            width: 90px;
            height: 90px;
            right: -15px;
            top: -35px;
        }

        .classes-preview-label {
            font-size: .68rem;
            letter-spacing: 1.5px;
            color: var(--cc-muted);
            font-weight: 850;
        }

        .classes-preview-body h3 {
            font-size: 1.4rem;
            font-weight: 850;
            color: var(--cc-text);
            margin: 8px 0 19px;
            overflow-wrap: anywhere;
        }

        .classes-preview-divider {
            height: 1px;
            background: var(--cc-border);
            margin-bottom: 19px;
        }

        .classes-preview-info {
            display: flex;
            flex-direction: column;
            gap: 16px;
        }

        .classes-info-item {
            display: flex;
            align-items: center;
            gap: 12px;
        }

        .classes-info-icon {
            width: 40px;
            height: 40px;
            flex: 0 0 40px;
            border-radius: 11px;
            display: flex;
            align-items: center;
            justify-content: center;
        }

        .classes-info-icon.blue {
            color: #2563eb;
            background: #eaf1ff;
        }

        .classes-info-icon.purple {
            color: #8565bd;
            background: #f1edfb;
        }

        .classes-info-item small {
            display: block;
            font-size: .7rem;
            color: var(--cc-muted);
            margin-bottom: 3px;
        }

        .classes-info-item strong {
            font-size: .8rem;
            color: var(--cc-text);
        }

        .classes-preview-note {
            margin-top: 23px;
            padding: 12px;
            background: var(--cc-soft);
            border: 1px solid var(--cc-border);
            border-radius: 9px;
            color: var(--cc-muted);
            font-size: .7rem;
            line-height: 1.6;
        }

        .classes-preview-note i {
            color: var(--cc-blue);
            margin-right: 5px;
        }

        /* AIDE */

        .classes-help-card {
            display: flex;
            align-items: flex-start;
            gap: 13px;
            padding: 17px;
            background: var(--cc-card);
            border: 1px solid var(--cc-border);
            border-radius: 14px;
            box-shadow: 0 5px 20px rgba(20, 40, 75, .045);
        }

        .classes-help-icon {
            width: 40px;
            height: 40px;
            flex: 0 0 40px;
            background: #e7f8ef;
            color: #16834b;
            display: flex;
            align-items: center;
            justify-content: center;
            border-radius: 11px;
        }

        .classes-help-card strong {
            font-size: .8rem;
            color: var(--cc-text);
        }

        .classes-help-card p {
            color: var(--cc-muted);
            font-size: .72rem;
            line-height: 1.6;
            margin: 5px 0 0;
        }

        /* =========================================================
               THÈME SOMBRE
            ========================================================= */

        html[data-app-theme="dark"] .classes-create-page {
            --cc-text: #e7edf7;
            --cc-muted: #a1aec2;
            --cc-border: #2a3b54;
            --cc-card: #17263d;
            --cc-soft: #1d304b;
            --cc-blue-light: #203b64;
        }

        html[data-app-theme="dark"] .classes-create-hero {
            background: linear-gradient(115deg, #101d32, #172d4d 60%, #1d416c);
        }

        html[data-app-theme="dark"] .classes-overview-icon.icon-blue,
        html[data-app-theme="dark"] .classes-heading-icon,
        html[data-app-theme="dark"] .classes-step-number {
            color: #8eb5ff;
            background: #203b64;
        }

        html[data-app-theme="dark"] .classes-overview-icon.icon-gold {
            color: #f2cc70;
            background: #493c24;
        }

        html[data-app-theme="dark"] .classes-overview-icon.icon-green {
            color: #73d6a0;
            background: #1d4537;
        }

        html[data-app-theme="dark"] .classes-input-wrapper {
            background: #122138;
            border-color: var(--cc-border);
        }

        html[data-app-theme="dark"] .classes-input-wrapper .form-control {
            color: #e7edf7;
            background: transparent;
        }

        html[data-app-theme="dark"] .classes-input-wrapper .form-control::placeholder {
            color: #8393aa;
        }

        html[data-app-theme="dark"] .classes-input-icon {
            color: #8eb5ff;
        }

        html[data-app-theme="dark"] .classes-tip {
            background: #20324c;
            border-color: var(--cc-border);
        }

        html[data-app-theme="dark"] .classes-tip-icon {
            color: #f2cc70;
        }

        html[data-app-theme="dark"] .classes-tip strong {
            color: #e7edf7;
        }

        html[data-app-theme="dark"] .classes-live-badge {
            color: #73d6a0;
            background: #1d4537;
        }

        html[data-app-theme="dark"] .classes-preview-illustration {
            background: linear-gradient(135deg, #203b64, #1d4537);
        }

        html[data-app-theme="dark"] .classes-preview-circle {
            background: #eaf1ff;
            color: #2563eb;
        }

        html[data-app-theme="dark"] .classes-info-icon.blue {
            color: #8eb5ff;
            background: #203b64;
        }

        html[data-app-theme="dark"] .classes-info-icon.purple {
            color: #c2a6fa;
            background: #3a3154;
        }

        html[data-app-theme="dark"] .classes-help-icon {
            color: #73d6a0;
            background: #1d4537;
        }

        html[data-app-theme="dark"] .classes-btn-cancel:hover {
            color: #fff;
            background: #344157;
        }

        /* =========================================================
               THÈME ULTRA PRO
            ========================================================= */

        html[data-app-theme="ultra-pro"] .classes-create-page {
            --cc-blue: #3478f6;
            --cc-gold: #e8bd62;
        }

        html[data-app-theme="ultra-pro"] .classes-create-hero {
            background: linear-gradient(115deg, #07162d 0%, #102d55 65%, #24558f 100%);
        }

        html[data-app-theme="ultra-pro"] .classes-panel,
        html[data-app-theme="ultra-pro"] .classes-overview-card,
        html[data-app-theme="ultra-pro"] .classes-help-card {
            box-shadow: 0 7px 24px rgba(8, 26, 54, .075);
        }

        /* =========================================================
               THÈME ÉMERAUDE
            ========================================================= */

        html[data-app-theme="emerald"] .classes-create-page {
            --cc-blue: #0d936c;
            --cc-blue-light: #e4f7ef;
        }

        html[data-app-theme="emerald"] .classes-create-hero {
            background: linear-gradient(115deg, #073c32 0%, #0b6650 60%, #15936d 100%);
        }

        html[data-app-theme="emerald"] .classes-heading-icon,
        html[data-app-theme="emerald"] .classes-step-number {
            color: #0d936c;
            background: #e4f7ef;
        }

        html[data-app-theme="emerald"] .classes-input-wrapper:focus-within {
            border-color: #0d936c;
            box-shadow: 0 0 0 3px rgba(13, 147, 108, .12);
        }

        html[data-app-theme="emerald"] .classes-btn-submit {
            background: linear-gradient(135deg, #0d936c, #087253);
        }

        html[data-app-theme="emerald"] .classes-info-icon.blue {
            color: #0d936c;
            background: #e4f7ef;
        }

        /* =========================================================
               THÈME CRÈME / PRESTIGE
            ========================================================= */

        html[data-app-theme="warm"] .classes-create-page {
            --cc-text: #443626;
            --cc-muted: #8a7965;
            --cc-border: #e9ddc9;
            --cc-card: #fffdf8;
            --cc-soft: #f8f1e5;
            --cc-blue: #946a2c;
            --cc-blue-light: #f7edda;
        }

        html[data-app-theme="warm"] .classes-create-hero {
            background: linear-gradient(115deg, #392b20 0%, #665037 58%, #947344 100%);
        }

        html[data-app-theme="warm"] .classes-heading-icon,
        html[data-app-theme="warm"] .classes-step-number {
            color: #946a2c;
            background: #f7edda;
        }

        html[data-app-theme="warm"] .classes-btn-submit {
            background: linear-gradient(135deg, #a77b3b, #805b27);
        }

        html[data-app-theme="warm"] .classes-info-icon.blue {
            color: #946a2c;
            background: #f7edda;
        }

        /* =========================================================
               RESPONSIVE
            ========================================================= */

        @media (max-width: 1100px) {
            .classes-create-grid {
                grid-template-columns: minmax(0, 1fr) minmax(260px, .8fr);
            }
        }

        @media (max-width: 900px) {
            .classes-create-grid {
                grid-template-columns: 1fr;
            }

            .classes-preview-column {
                display: grid;
                grid-template-columns: 1fr 1fr;
                align-items: start;
            }
        }

        @media (max-width: 768px) {
            .classes-create-page {
                padding: 14px;
            }

            .classes-create-hero {
                padding: 27px 23px;
                border-radius: 17px;
            }

            .classes-hero-content {
                align-items: flex-start;
            }

            .classes-hero-actions {
                width: 100%;
            }

            .classes-hero-actions a {
                width: 100%;
            }

            .classes-overview-grid {
                grid-template-columns: 1fr;
                gap: 10px;
            }

            .classes-overview-card {
                min-height: 78px;
                padding: 14px 17px;
            }

            .classes-panel-heading {
                padding: 18px;
            }

            .classes-panel-body {
                padding: 18px;
            }
        }

        @media (max-width: 600px) {
            .classes-create-page {
                padding: 10px;
            }

            .classes-create-hero {
                padding: 23px 18px;
            }

            .classes-hero-text h1 {
                font-size: 1.55rem;
            }

            .classes-hero-text p {
                font-size: .82rem;
            }

            .classes-preview-column {
                display: flex;
            }

            .classes-panel-heading {
                align-items: flex-start;
            }

            .classes-required-label {
                width: 100%;
                margin-left: 56px;
            }

            .classes-form-footer {
                flex-direction: column-reverse;
            }

            .classes-btn-cancel,
            .classes-btn-submit {
                width: 100%;
            }
        }
    </style>

    <script>
        document.addEventListener('DOMContentLoaded', function() {
            const inputNom = document.getElementById('nom');
            const previewNom = document.getElementById('previewNom');

            if (inputNom && previewNom) {
                function actualiserApercu() {
                    const nom = inputNom.value.trim();
                    previewNom.textContent = nom || 'Nom de votre classe';
                }

                inputNom.addEventListener('input', actualiserApercu);
                actualiserApercu();
            }
        });
    </script>
@endsection
