@extends('layouts.app')

@section('content')
    <div class="container-fluid px-3 px-md-4 py-4 ecole-identite-page">

        {{-- EN-TÊTE --}}
        <div class="ecole-header mb-4">
            <div class="d-flex justify-content-between align-items-center flex-wrap gap-3">
                <div>
                    <div class="ecole-eyebrow">
                        <i class="bi bi-gear-fill"></i>
                        CONFIGURATION DE L'ÉTABLISSEMENT
                    </div>

                    <h2 class="ecole-title mb-1">
                        <i class="bi bi-building"></i>
                        Identité de l'école
                    </h2>

                    <p class="ecole-subtitle mb-0">
                        Gérez le nom, le logo et les coordonnées de votre établissement.
                    </p>
                </div>

                <div class="ecole-header-icon">
                    <i class="bi bi-buildings"></i>
                </div>
            </div>
        </div>

        {{-- SUCCÈS --}}
        @if (session('success'))
            <div class="alert ecole-success-alert alert-dismissible fade show mb-4" role="alert">
                <i class="bi bi-check-circle-fill me-2"></i>
                {{ session('success') }}

                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Fermer"></button>
            </div>
        @endif

        {{-- ERREURS --}}
        @if ($errors->any())
            <div class="alert ecole-error-alert mb-4">
                <div class="d-flex align-items-start gap-2">
                    <i class="bi bi-exclamation-triangle-fill"></i>
                    <div>
                        <strong>Veuillez corriger les erreurs suivantes :</strong>
                        <ul class="mb-0 mt-2">
                            @foreach ($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                </div>
            </div>
        @endif

        <div class="row g-4">

            {{-- FORMULAIRE --}}
            <div class="col-lg-8">
                <div class="ecole-card h-100">

                    <div class="ecole-card-header">
                        <div class="d-flex align-items-center gap-3">
                            <div class="ecole-card-icon">
                                <i class="bi bi-pencil-square"></i>
                            </div>

                            <div>
                                <h5 class="mb-0">Informations de l'Ã©tablissement</h5>
                                <small>CoordonnÃ©es et identitÃ© officielle</small>
                            </div>
                        </div>
                    </div>

                    <div class="ecole-card-body">

                        <form action="{{ route('config.ecole-identite.update') }}" method="POST"
                            enctype="multipart/form-data" id="ecoleIdentiteForm">

                            @csrf

                            {{-- NOM --}}
                            <div class="ecole-form-group mb-4">
                                <label for="nom_ecole" class="ecole-label">
                                    <i class="bi bi-building"></i>
                                    Nom de l'Ã©cole
                                </label>

                                <input type="text" name="nom_ecole" id="nom_ecole" class="form-control ecole-input"
                                    value="{{ old('nom_ecole', $ecole->nom_ecole ?? '') }}"
                                    placeholder="Ex : EPP / CEG / LycÃ©e ...">
                            </div>

                            {{-- ADRESSE --}}
                            <div class="ecole-form-group mb-4">
                                <label for="adresse" class="ecole-label">
                                    <i class="bi bi-geo-alt"></i>
                                    Adresse
                                </label>

                                <input type="text" name="adresse" id="adresse" class="form-control ecole-input"
                                    value="{{ old('adresse', $ecole->adresse ?? '') }}"
                                    placeholder="Adresse de l'Ã©tablissement">
                            </div>

                            {{-- TÃ‰LÃ‰PHONE --}}
                            <div class="ecole-form-group mb-4">
                                <label for="telephone" class="ecole-label">
                                    <i class="bi bi-telephone"></i>
                                    TÃ©lÃ©phone
                                </label>

                                <input type="text" name="telephone" id="telephone" class="form-control ecole-input"
                                    value="{{ old('telephone', $ecole->telephone ?? '') }}" placeholder="+261 ...">
                            </div>

                            {{-- EMAIL --}}
                            <div class="ecole-form-group mb-4">
                                <label for="email" class="ecole-label">
                                    <i class="bi bi-envelope"></i>
                                    Adresse e-mail
                                </label>

                                <input type="email" name="email" id="email" class="form-control ecole-input"
                                    value="{{ old('email', $ecole->email ?? '') }}" placeholder="ecole@example.com">
                            </div>

                            {{-- LOGO --}}
                            <div class="ecole-form-group mb-4">
                                <label for="logo" class="ecole-label">
                                    <i class="bi bi-image"></i>
                                    Logo de l'Ã©cole
                                </label>

                                <input type="file" name="logo" id="logo" class="form-control ecole-input"
                                    accept="image/png,image/jpeg,image/webp">

                                <div class="ecole-field-help">
                                    <i class="bi bi-info-circle"></i>
                                    Formats acceptÃ©s : JPG, PNG, WEBP. Taille maximale : 2 Mo.
                                </div>

                                {{-- SUPPRESSION LOGO --}}
                                @if (!empty($ecole?->logo))
                                    <div class="ecole-delete-logo mt-3">
                                        <div class="form-check">
                                            <input class="form-check-input" type="checkbox" name="supprimer_logo"
                                                value="1" id="supprimer_logo">

                                            <label class="form-check-label" for="supprimer_logo">
                                                <i class="bi bi-trash3"></i>
                                                Supprimer le logo actuel
                                            </label>
                                        </div>
                                    </div>
                                @endif
                            </div>


                            {{-- IMAGE DE FOND DE LA BARRE SUPÃ‰RIEURE --}}
                            <div class="ecole-form-group mb-4">
                                <label for="image_fond_contenu" class="ecole-label">
                                    <i class="bi bi-image-fill"></i>
                                    Photo d'arriÃ¨re-plan de la barre supÃ©rieure
                                </label>

                                <input type="file" name="image_fond_contenu" id="image_fond_contenu"
                                    class="form-control ecole-input" accept="image/png,image/jpeg,image/webp">

                                <div class="ecole-field-help">
                                    <i class="bi bi-info-circle"></i>
                                    Formats acceptÃ©s : JPG, PNG, WEBP. Taille maximale : 4 Mo.
                                    Cette photo sera affichÃ©e derriÃ¨re le nom de l'Ã©cole,
                                    ses coordonnÃ©es, les notifications et le profil utilisateur.
                                </div>

                                @if (!empty($ecole?->image_fond_contenu))
                                    <div class="ecole-delete-logo mt-3">
                                        <div class="form-check">
                                            <input class="form-check-input" type="checkbox"
                                                name="supprimer_image_fond_contenu" value="1"
                                                id="supprimer_image_fond_contenu">

                                            <label class="form-check-label" for="supprimer_image_fond_contenu">
                                                <i class="bi bi-trash3"></i>
                                                Supprimer la photo actuelle
                                            </label>
                                        </div>
                                    </div>
                                @endif
                            </div>


                            {{-- ACTIONS --}}
                            <div class="ecole-form-actions">
                                <button type="reset" class="btn ecole-reset-btn">
                                    <i class="bi bi-arrow-counterclockwise"></i>
                                    RÃ©initialiser
                                </button>

                                <button type="submit" class="btn ecole-save-btn">
                                    <i class="bi bi-save2"></i>
                                    Enregistrer les modifications
                                </button>
                            </div>

                        </form>
                    </div>
                </div>
            </div>

            {{-- APERÃ‡U DU LOGO --}}
            <div class="col-lg-4">
                <div class="ecole-card ecole-preview-card h-100">

                    <div class="ecole-card-header ecole-preview-header">
                        <div class="d-flex align-items-center gap-3">
                            <div class="ecole-card-icon">
                                <i class="bi bi-image"></i>
                            </div>

                            <div>
                                <h5 class="mb-0">AperÃ§u du logo</h5>
                                <small>IdentitÃ© visuelle de l'Ã©cole</small>
                            </div>
                        </div>
                    </div>

                    <div class="ecole-preview-body">

                        <div class="ecole-logo-container" id="logoPreviewContainer">

                            @if (!empty($ecole?->logo))
                                <img src="{{ $ecole->logo_url }}" alt="Logo de l'Ã©cole" id="logoPreview"
                                    class="ecole-logo-preview">
                            @else
                                <div class="ecole-logo-empty" id="logoEmpty">
                                    <i class="bi bi-building"></i>
                                    <span>Aucun logo enregistrÃ©</span>
                                </div>

                                <img src="" alt="AperÃ§u du nouveau logo" id="logoPreview"
                                    class="ecole-logo-preview d-none">
                            @endif

                        </div>

                        <div class="ecole-preview-separator"></div>

                        <div class="ecole-school-identity">
                            <div class="ecole-school-name" id="previewNom">
                                {{ $ecole->nom_ecole ?? 'Nom de votre Ã©cole' }}
                            </div>

                            <div class="ecole-school-address" id="previewAdresse">
                                <i class="bi bi-geo-alt"></i>
                                {{ $ecole->adresse ?? 'Adresse de lâ€™Ã©tablissement' }}
                            </div>

                            @if (!empty($ecole?->telephone))
                                <div class="ecole-school-contact">
                                    <i class="bi bi-telephone"></i>
                                    {{ $ecole->telephone }}
                                </div>
                            @endif

                            @if (!empty($ecole?->email))
                                <div class="ecole-school-contact">
                                    <i class="bi bi-envelope"></i>
                                    {{ $ecole->email }}
                                </div>
                            @endif
                        </div>

                        <div class="ecole-preview-note">
                            <i class="bi bi-lightbulb"></i>
                            Le logo et les informations enregistrÃ©s peuvent Ãªtre utilisÃ©s dans les documents de
                            l'Ã©tablissement.
                        </div>


                        <div class="ecole-preview-separator"></div>

                        <div class="w-100 text-start">
                            <div class="ecole-label mb-2">
                                <i class="bi bi-image"></i>
                                AperÃ§u de l'image de fond
                            </div>

                            <div class="ecole-background-preview-container">
                                @if (!empty($ecole?->image_fond_contenu))
                                    <img src="{{ $ecole->image_fond_contenu_url }}"
                                        alt="Image de fond actuelle" id="fondContenuPreview"
                                        class="ecole-background-preview">
                                @else
                                    <div id="fondContenuEmpty" class="ecole-background-empty">
                                        <i class="bi bi-images"></i>
                                        <span>Aucune image de fond enregistrÃ©e</span>
                                    </div>

                                    <img src="" alt="AperÃ§u de la nouvelle image de fond" id="fondContenuPreview"
                                        class="ecole-background-preview d-none">
                                @endif
                            </div>
                        </div>


                    </div>
                </div>
            </div>

        </div>
    </div>

    <style>
        /* =====================================================
                           IDENTITÃ‰ DE L'Ã‰COLE â€” STYLE PRINCIPAL
                        ===================================================== */

        .ecole-identite-page {
            --ecole-primary: #2563eb;
            --ecole-primary-dark: #1d4ed8;
            --ecole-gold: #f2cc70;
            --ecole-heading: #14213d;
            --ecole-text: #475569;
            --ecole-muted: #64748b;
            --ecole-surface: #ffffff;
            --ecole-background: #f8fafc;
            --ecole-border: #e2e8f0;
            --ecole-input-bg: #ffffff;
            --ecole-input-border: #cbd5e1;
            --ecole-success-bg: #dcfce7;
            --ecole-success-text: #166534;
            --ecole-danger-bg: #fef2f2;
            --ecole-danger-text: #991b1b;

            color: var(--ecole-text);
        }

        /* EN-TÃŠTE */

        .ecole-header {
            padding: 25px 28px;
            border-radius: 17px;
            color: #ffffff;
            background: linear-gradient(120deg, #0b1933 0%, #15366b 65%, #1d4ed8 100%);
            box-shadow: 0 8px 22px rgba(15, 35, 75, .15);
            position: relative;
            overflow: hidden;
        }

        .ecole-header::after {
            content: "";
            position: absolute;
            width: 230px;
            height: 230px;
            border: 35px solid rgba(255, 255, 255, .06);
            border-radius: 50%;
            right: -65px;
            top: -105px;
            pointer-events: none;
        }

        .ecole-eyebrow {
            color: var(--ecole-gold);
            font-size: 11px;
            font-weight: 800;
            letter-spacing: 1.5px;
            margin-bottom: 9px;
        }

        .ecole-title {
            color: #ffffff;
            font-size: 24px;
            font-weight: 800;
        }

        .ecole-title i {
            color: var(--ecole-gold);
            margin-right: 7px;
        }

        .ecole-subtitle {
            color: rgba(255, 255, 255, .78);
            font-size: 13px;
        }

        .ecole-header-icon {
            width: 62px;
            height: 62px;
            display: flex;
            align-items: center;
            justify-content: center;
            color: var(--ecole-gold);
            background: rgba(255, 255, 255, .12);
            border: 1px solid rgba(255, 255, 255, .18);
            border-radius: 16px;
            font-size: 30px;
            position: relative;
            z-index: 1;
        }

        /* ALERTES */

        .ecole-success-alert {
            color: var(--ecole-success-text);
            background: var(--ecole-success-bg);
            border: 1px solid rgba(22, 163, 74, .2);
            border-radius: 11px;
            padding: 15px 18px;
        }

        .ecole-error-alert {
            color: var(--ecole-danger-text);
            background: var(--ecole-danger-bg);
            border: 1px solid rgba(220, 38, 38, .2);
            border-radius: 11px;
            padding: 16px 18px;
        }

        .ecole-error-alert>div>i {
            font-size: 20px;
            margin-top: 2px;
        }

        /* CARTES */

        .ecole-card {
            background: var(--ecole-surface);
            border: 1px solid var(--ecole-border);
            border-radius: 16px;
            overflow: hidden;
            box-shadow: 0 5px 18px rgba(15, 23, 42, .05);
        }

        .ecole-card-header {
            padding: 19px 22px;
            color: #ffffff;
            background: linear-gradient(120deg, #0b1933, #1d4ed8);
        }

        .ecole-card-icon {
            width: 42px;
            height: 42px;
            min-width: 42px;
            display: flex;
            align-items: center;
            justify-content: center;
            border-radius: 11px;
            color: #f2cc70;
            background: rgba(255, 255, 255, .13);
            font-size: 19px;
        }

        .ecole-card-header h5 {
            font-size: 15px;
            font-weight: 800;
            color: #ffffff;
        }

        .ecole-card-header small {
            display: block;
            margin-top: 3px;
            color: rgba(255, 255, 255, .7);
            font-size: 11px;
        }

        .ecole-card-body {
            padding: 25px;
        }

        /* FORMULAIRE */

        .ecole-label {
            display: block;
            color: var(--ecole-heading);
            font-size: 13px;
            font-weight: 700;
            margin-bottom: 8px;
        }

        .ecole-label i {
            color: var(--ecole-primary);
            margin-right: 5px;
        }

        .ecole-input {
            min-height: 45px;
            color: var(--ecole-heading) !important;
            background-color: var(--ecole-input-bg) !important;
            border: 1px solid var(--ecole-input-border) !important;
            border-radius: 9px !important;
            font-size: 13px;
            padding: 10px 13px;
            box-shadow: none !important;
            transition: .2s ease;
        }

        .ecole-input:focus {
            border-color: var(--ecole-primary) !important;
            box-shadow: 0 0 0 3px rgba(37, 99, 235, .12) !important;
        }

        .ecole-input::placeholder {
            color: var(--ecole-muted) !important;
            opacity: .8;
        }

        .ecole-input[type="file"] {
            padding: 8px 10px;
        }

        .ecole-input[type="file"]::file-selector-button {
            border: 0;
            border-radius: 6px;
            background: var(--ecole-background);
            color: var(--ecole-heading);
            padding: 6px 12px;
            margin-right: 12px;
            font-size: 12px;
            font-weight: 600;
        }

        .ecole-field-help {
            color: var(--ecole-muted);
            font-size: 11px;
            margin-top: 8px;
        }

        .ecole-field-help i {
            color: var(--ecole-primary);
            margin-right: 4px;
        }

        .ecole-delete-logo {
            padding: 12px 14px;
            border-radius: 9px;
            border: 1px solid rgba(220, 38, 38, .2);
            background: var(--ecole-danger-bg);
        }

        .ecole-delete-logo .form-check {
            display: flex;
            align-items: center;
            gap: 8px;
            margin: 0;
        }

        .ecole-delete-logo .form-check-input {
            margin: 0;
            cursor: pointer;
        }

        .ecole-delete-logo .form-check-label {
            color: #dc2626;
            font-size: 12px;
            font-weight: 700;
            cursor: pointer;
        }

        .ecole-delete-logo .form-check-label i {
            margin-right: 4px;
        }

        /* BOUTONS */

        .ecole-form-actions {
            display: flex;
            justify-content: flex-end;
            flex-wrap: wrap;
            gap: 10px;
            padding-top: 20px;
            margin-top: 25px;
            border-top: 1px solid var(--ecole-border);
        }

        .ecole-reset-btn,
        .ecole-save-btn {
            border-radius: 9px;
            padding: 10px 17px;
            font-size: 12px;
            font-weight: 700;
            transition: .2s ease;
        }

        .ecole-reset-btn {
            color: var(--ecole-text);
            background: var(--ecole-surface);
            border: 1px solid var(--ecole-border);
        }

        .ecole-reset-btn:hover {
            color: #ffffff;
            background: #64748b;
            border-color: #64748b;
        }

        .ecole-save-btn {
            color: #ffffff;
            background: linear-gradient(120deg, #1d4ed8, #2563eb);
            border: 0;
            box-shadow: 0 4px 12px rgba(37, 99, 235, .2);
        }

        .ecole-save-btn:hover {
            color: #ffffff;
            background: linear-gradient(120deg, #1e40af, #1d4ed8);
            transform: translateY(-1px);
            box-shadow: 0 6px 15px rgba(37, 99, 235, .3);
        }

        /* APERÃ‡U */

        .ecole-preview-header {
            background: linear-gradient(120deg, #111827, #334155);
        }

        .ecole-preview-body {
            display: flex;
            flex-direction: column;
            align-items: center;
            justify-content: center;
            padding: 25px 22px;
            min-height: 350px;
            text-align: center;
        }

        .ecole-logo-container {
            width: 100%;
            min-height: 190px;
            display: flex;
            align-items: center;
            justify-content: center;
        }

        .ecole-logo-preview {
            display: block;
            max-width: 100%;
            max-height: 180px;
            object-fit: contain;
            border-radius: 10px;
        }

        .ecole-logo-empty {
            width: 175px;
            height: 175px;
            display: flex;
            flex-direction: column;
            align-items: center;
            justify-content: center;
            gap: 10px;
            color: var(--ecole-muted);
            background: var(--ecole-background);
            border: 1px dashed var(--ecole-border);
            border-radius: 18px;
        }

        .ecole-logo-empty i {
            font-size: 57px;
            color: var(--ecole-primary);
        }

        .ecole-logo-empty span {
            font-size: 11px;
        }

        .ecole-preview-separator {
            width: 65px;
            height: 3px;
            border-radius: 10px;
            background: var(--ecole-gold);
            margin: 22px 0;
        }

        .ecole-school-name {
            color: var(--ecole-heading);
            font-size: 17px;
            font-weight: 800;
            margin-bottom: 9px;
            overflow-wrap: anywhere;
        }

        .ecole-school-address,
        .ecole-school-contact {
            color: var(--ecole-muted);
            font-size: 12px;
            margin-bottom: 7px;
            overflow-wrap: anywhere;
        }

        .ecole-school-address i,
        .ecole-school-contact i {
            color: var(--ecole-primary);
            margin-right: 5px;
        }

        .ecole-preview-note {
            margin-top: 25px;
            padding: 12px;
            color: var(--ecole-muted);
            background: var(--ecole-background);
            border: 1px solid var(--ecole-border);
            border-radius: 9px;
            font-size: 11px;
            line-height: 1.6;
            text-align: left;
        }

        .ecole-preview-note i {
            color: var(--ecole-primary);
            margin-right: 5px;
        }

        /* =====================================================
                           THÃˆME SOMBRE
                        ===================================================== */

        html[data-app-theme="dark"] .ecole-identite-page {
            --ecole-heading: #f1f5f9;
            --ecole-text: #d1d5db;
            --ecole-muted: #9ca3af;
            --ecole-surface: #172033;
            --ecole-background: #111827;
            --ecole-border: #334155;
            --ecole-input-bg: #1e293b;
            --ecole-input-border: #475569;
            --ecole-success-bg: #123c2a;
            --ecole-success-text: #bbf7d0;
            --ecole-danger-bg: #451a1a;
            --ecole-danger-text: #fecaca;
        }

        html[data-app-theme="dark"] .ecole-header {
            background: linear-gradient(120deg, #080f1e, #142747 65%, #1e40af);
        }

        html[data-app-theme="dark"] .ecole-card,
        html[data-app-theme="dark"] .ecole-card-body,
        html[data-app-theme="dark"] .ecole-preview-body {
            background-color: var(--ecole-surface);
        }

        html[data-app-theme="dark"] .ecole-card-header {
            background: linear-gradient(120deg, #0b1933, #1e3a8a);
        }

        html[data-app-theme="dark"] .ecole-preview-header {
            background: linear-gradient(120deg, #111827, #263449);
        }

        html[data-app-theme="dark"] .ecole-input,
        html[data-app-theme="dark"] .ecole-input:focus {
            color: #f1f5f9 !important;
            background-color: #1e293b !important;
            border-color: #475569 !important;
        }

        html[data-app-theme="dark"] .ecole-input::placeholder {
            color: #94a3b8 !important;
        }

        html[data-app-theme="dark"] .ecole-input[type="file"]::file-selector-button {
            color: #e2e8f0;
            background: #334155;
        }

        html[data-app-theme="dark"] .ecole-reset-btn {
            color: #e2e8f0;
            background: #1e293b;
            border-color: #475569;
        }

        html[data-app-theme="dark"] .ecole-reset-btn:hover {
            background: #64748b;
            color: #ffffff;
        }

        html[data-app-theme="dark"] .ecole-logo-empty {
            background: #1e293b;
            border-color: #475569;
        }

        html[data-app-theme="dark"] .ecole-delete-logo {
            background: #451a1a;
            border-color: #7f1d1d;
        }

        html[data-app-theme="dark"] .ecole-delete-logo .form-check-label {
            color: #fca5a5;
        }

        html[data-app-theme="dark"] .ecole-success-alert .btn-close {
            filter: invert(1);
        }

        /* =====================================================
                           ULTRA PRO
                        ===================================================== */

        html[data-app-theme="ultra-pro"] .ecole-identite-page {
            --ecole-heading: #eaf0ff;
            --ecole-text: #cbd5e1;
            --ecole-muted: #94a3b8;
            --ecole-surface: #111c32;
            --ecole-background: #0b1528;
            --ecole-border: #263957;
            --ecole-input-bg: #17253c;
            --ecole-input-border: #3b5275;
            --ecole-success-bg: #123c2a;
            --ecole-success-text: #bbf7d0;
            --ecole-danger-bg: #451a1a;
            --ecole-danger-text: #fecaca;
        }

        html[data-app-theme="ultra-pro"] .ecole-header {
            background: linear-gradient(120deg, #050b18, #102747 65%, #1e40af);
        }

        html[data-app-theme="ultra-pro"] .ecole-card,
        html[data-app-theme="ultra-pro"] .ecole-preview-body {
            background-color: var(--ecole-surface);
        }

        html[data-app-theme="ultra-pro"] .ecole-input {
            color: #eaf0ff !important;
            background-color: var(--ecole-input-bg) !important;
            border-color: var(--ecole-input-border) !important;
        }

        html[data-app-theme="ultra-pro"] .ecole-input::placeholder {
            color: #94a3b8 !important;
        }

        html[data-app-theme="ultra-pro"] .ecole-input[type="file"]::file-selector-button {
            color: #eaf0ff;
            background: #263957;
        }

        html[data-app-theme="ultra-pro"] .ecole-reset-btn {
            color: #eaf0ff;
            background: #1b2c48;
            border-color: #3b5275;
        }

        html[data-app-theme="ultra-pro"] .ecole-logo-empty {
            background: #17253c;
            border-color: #3b5275;
        }

        html[data-app-theme="ultra-pro"] .ecole-delete-logo {
            background: #451a1a;
            border-color: #7f1d1d;
        }

        html[data-app-theme="ultra-pro"] .ecole-delete-logo .form-check-label {
            color: #fca5a5;
        }

        html[data-app-theme="ultra-pro"] .ecole-success-alert .btn-close {
            filter: invert(1);
        }

        /* =====================================================
                           Ã‰MERAUDE
                        ===================================================== */

        html[data-app-theme="emerald"] .ecole-identite-page {
            --ecole-primary: #059669;
            --ecole-primary-dark: #047857;
            --ecole-heading: #123c32;
            --ecole-text: #36594e;
            --ecole-muted: #648276;
            --ecole-surface: #ffffff;
            --ecole-background: #f0fdf8;
            --ecole-border: #cce9dc;
            --ecole-input-bg: #ffffff;
            --ecole-input-border: #b7dfcd;
            --ecole-success-bg: #dcfce7;
            --ecole-success-text: #166534;
        }

        html[data-app-theme="emerald"] .ecole-header {
            background: linear-gradient(120deg, #064e3b, #047857 65%, #10b981);
        }

        html[data-app-theme="emerald"] .ecole-eyebrow,
        html[data-app-theme="emerald"] .ecole-title i {
            color: #a7f3d0;
        }

        html[data-app-theme="emerald"] .ecole-card-header {
            background: linear-gradient(120deg, #065f46, #059669);
        }

        html[data-app-theme="emerald"] .ecole-save-btn {
            background: linear-gradient(120deg, #047857, #059669);
        }

        /* =====================================================
                           CRÃˆME PRESTIGE
                        ===================================================== */

        html[data-app-theme="warm"] .ecole-identite-page {
            --ecole-primary: #a16207;
            --ecole-primary-dark: #854d0e;
            --ecole-heading: #49351e;
            --ecole-text: #66543d;
            --ecole-muted: #927d60;
            --ecole-surface: #fffdf8;
            --ecole-background: #faf4e8;
            --ecole-border: #e8dcc5;
            --ecole-input-bg: #fffdf8;
            --ecole-input-border: #ddc9a8;
            --ecole-success-bg: #e8f5e9;
            --ecole-success-text: #2e6b3f;
        }

        html[data-app-theme="warm"] .ecole-header {
            background: linear-gradient(120deg, #49351e, #78552d 65%, #a16207);
        }

        html[data-app-theme="warm"] .ecole-eyebrow,
        html[data-app-theme="warm"] .ecole-title i {
            color: #f6d68a;
        }

        html[data-app-theme="warm"] .ecole-card-header {
            background: linear-gradient(120deg, #49351e, #78552d);
        }

        html[data-app-theme="warm"] .ecole-save-btn {
            background: linear-gradient(120deg, #854d0e, #b7791f);
        }

        /* RESPONSIVE */

        @media (max-width: 768px) {
            .ecole-header {
                padding: 20px;
            }

            .ecole-title {
                font-size: 20px;
            }

            .ecole-header-icon {
                display: none;
            }

            .ecole-card-body {
                padding: 18px;
            }

            .ecole-preview-body {
                min-height: auto;
            }

            .ecole-form-actions {
                flex-direction: column-reverse;
            }

            .ecole-form-actions button {
                width: 100%;
            }
        }


        /* APERÃ‡U DE L'IMAGE DE FOND */

        .ecole-background-preview-container {
            width: 100%;
            min-height: 150px;
            overflow: hidden;
            border: 1px solid var(--ecole-border);
            border-radius: 12px;
            background: var(--ecole-background);
        }

        .ecole-background-preview {
            display: block;
            width: 100%;
            height: 180px;
            object-fit: cover;
        }

        .ecole-background-empty {
            min-height: 150px;
            display: flex;
            flex-direction: column;
            align-items: center;
            justify-content: center;
            gap: 8px;
            color: var(--ecole-muted);
            font-size: 12px;
        }

        .ecole-background-empty i {
            color: var(--ecole-primary);
            font-size: 35px;
        }
    </style>

    <script>
        document.addEventListener('DOMContentLoaded', function() {


            // AperÃ§u de l'image de fond sÃ©lectionnÃ©e
            const fondInput = document.getElementById('image_fond_contenu');
            const fondPreview = document.getElementById('fondContenuPreview');
            const fondEmpty = document.getElementById('fondContenuEmpty');

            if (fondInput && fondPreview) {
                fondInput.addEventListener('change', function() {
                    const file = this.files && this.files[0];

                    if (!file) {
                        return;
                    }

                    if (!file.type.startsWith('image/')) {
                        return;
                    }

                    const reader = new FileReader();

                    reader.onload = function(event) {
                        fondPreview.src = event.target.result;
                        fondPreview.classList.remove('d-none');

                        if (fondEmpty) {
                            fondEmpty.classList.add('d-none');
                        }
                    };

                    reader.readAsDataURL(file);
                });
            }


            // AperÃ§u du logo sÃ©lectionnÃ©
            const logoInput = document.getElementById('logo');
            const logoPreview = document.getElementById('logoPreview');
            const logoEmpty = document.getElementById('logoEmpty');

            if (logoInput && logoPreview) {
                logoInput.addEventListener('change', function() {

                    const file = this.files && this.files[0];

                    if (!file) {
                        return;
                    }

                    if (!file.type.startsWith('image/')) {
                        return;
                    }

                    const reader = new FileReader();

                    reader.onload = function(event) {
                        logoPreview.src = event.target.result;
                        logoPreview.classList.remove('d-none');

                        if (logoEmpty) {
                            logoEmpty.classList.add('d-none');
                        }
                    };

                    reader.readAsDataURL(file);
                });
            }

            // AperÃ§u instantanÃ© du nom
            const nomInput = document.getElementById('nom_ecole');
            const previewNom = document.getElementById('previewNom');

            if (nomInput && previewNom) {
                nomInput.addEventListener('input', function() {
                    previewNom.textContent = this.value.trim() || 'Nom de votre Ã©cole';
                });
            }

            // AperÃ§u instantanÃ© de l'adresse
            const adresseInput = document.getElementById('adresse');
            const previewAdresse = document.getElementById('previewAdresse');

            if (adresseInput && previewAdresse) {
                adresseInput.addEventListener('input', function() {
                    const icon = document.createElement('i');
                    icon.className = 'bi bi-geo-alt';

                    previewAdresse.textContent = '';
                    previewAdresse.appendChild(icon);
                    previewAdresse.appendChild(
                        document.createTextNode(' ' + (this.value.trim() ||
                            'Adresse de lâ€™Ã©tablissement'))
                    );
                });
            }

        });
    </script>
@endsection

