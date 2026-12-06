@extends('layouts.app')

@section('content')

    <div class="container-fluid py-4 annonce-create-page">

        {{-- BANDEAU --}}
        <div class="annonce-create-banner mb-4">
            <div class="annonce-create-banner-content">
                <div class="annonce-create-banner-icon">
                    <i class="bi bi-megaphone-fill"></i>
                </div>

                <div class="flex-grow-1">
                    <span class="annonce-create-eyebrow">COMMUNICATION DE L'ÉTABLISSEMENT</span>
                    <h2>Nouvelle annonce</h2>
                    <p>Rédigez et diffusez une communication destinée aux parents et aux utilisateurs de l'établissement.
                    </p>
                </div>

                <a href="{{ route('annonces.index') }}" class="annonce-create-back">
                    <i class="bi bi-arrow-left"></i>
                    Retour aux annonces
                </a>
            </div>

            <div class="create-decoration create-decoration-one"></div>
            <div class="create-decoration create-decoration-two"></div>
        </div>

        {{-- ERREURS --}}
        @if ($errors->any())
            <div class="alert alert-danger alert-dismissible fade show annonce-create-alert" role="alert">
                <div class="d-flex align-items-start gap-2">
                    <i class="bi bi-exclamation-triangle-fill fs-5"></i>
                    <div>
                        <strong>Veuillez corriger les erreurs suivantes :</strong>
                        <ul class="mb-0 mt-2 ps-3">
                            @foreach ($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                </div>
                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Fermer"></button>
            </div>
        @endif

        <form action="{{ route('annonces.store') }}" method="POST" id="formNouvelleAnnonce">
            @csrf

            <div class="row g-4">

                {{-- FORMULAIRE PRINCIPAL --}}
                <div class="col-lg-8">
                    <div class="annonce-create-card h-100">

                        <div class="annonce-create-card-header">
                            <div class="annonce-create-section-icon">
                                <i class="bi bi-pencil-square"></i>
                            </div>
                            <div>
                                <h5>Informations de l'annonce</h5>
                                <p>Renseignez les informations et le contenu de votre communication.</p>
                            </div>
                        </div>

                        <div class="annonce-create-card-body">

                            {{-- TITRE --}}
                            <div class="mb-4">
                                <label for="titre" class="annonce-create-label">
                                    Titre de l'annonce <span class="required-star">*</span>
                                </label>

                                <input type="text" id="titre" name="titre"
                                    class="form-control annonce-create-input @error('titre') is-invalid @enderror"
                                    value="{{ old('titre') }}" placeholder="Exemple : Réunion des parents d'élèves"
                                    required>

                                @error('titre')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror

                                <small class="annonce-create-help">
                                    Choisissez un titre court et facile à comprendre.
                                </small>
                            </div>

                            {{-- CATÉGORIE --}}
                            <div class="mb-4">
                                <label for="categorie" class="annonce-create-label">
                                    Catégorie <span class="required-star">*</span>
                                </label>

                                <select id="categorie" name="categorie"
                                    class="form-select annonce-create-input @error('categorie') is-invalid @enderror"
                                    required>
                                    <option value="information"
                                        {{ old('categorie', 'information') === 'information' ? 'selected' : '' }}>
                                        Information</option>
                                    <option value="evenement" {{ old('categorie') === 'evenement' ? 'selected' : '' }}>
                                        Événement</option>
                                    <option value="reunion" {{ old('categorie') === 'reunion' ? 'selected' : '' }}>Réunion
                                    </option>
                                    <option value="urgence" {{ old('categorie') === 'urgence' ? 'selected' : '' }}>Urgence
                                    </option>
                                    <option value="autre" {{ old('categorie') === 'autre' ? 'selected' : '' }}>Autre
                                    </option>
                                </select>

                                @error('categorie')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            {{-- CONTENU --}}
                            <div class="mb-2">
                                <div class="d-flex justify-content-between align-items-center flex-wrap gap-2 mb-2">
                                    <label for="contenu" class="annonce-create-label mb-0">
                                        Contenu de l'annonce <span class="required-star">*</span>
                                    </label>

                                    <span class="annonce-character-count">
                                        <i class="bi bi-text-paragraph me-1"></i>
                                        <span id="compteurContenu">0</span> caractères
                                    </span>
                                </div>

                                <textarea id="contenu" name="contenu" rows="12"
                                    class="form-control annonce-create-input annonce-create-textarea @error('contenu') is-invalid @enderror"
                                    placeholder="Rédigez ici le contenu complet de votre annonce..." required>{{ old('contenu') }}</textarea>

                                @error('contenu')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror

                                <small class="annonce-create-help">
                                    Précisez les informations importantes : date, heure, lieu et consignes éventuelles.
                                </small>
                            </div>

                        </div>
                    </div>
                </div>

                {{-- PARAMÈTRES --}}
                <div class="col-lg-4">

                    <div class="annonce-create-card mb-4">

                        <div class="annonce-create-card-header">
                            <div class="annonce-create-section-icon">
                                <i class="bi bi-sliders"></i>
                            </div>
                            <div>
                                <h5>Paramètres</h5>
                                <p>Définissez les options de diffusion.</p>
                            </div>
                        </div>

                        <div class="annonce-create-card-body">

                            {{-- PUBLIC CIBLE --}}
                            <div class="mb-4">
                                <label for="public_cible" class="annonce-create-label">
                                    Public concerné <span class="required-star">*</span>
                                </label>

                                <select id="public_cible" name="public_cible"
                                    class="form-select annonce-create-input @error('public_cible') is-invalid @enderror"
                                    required>
                                    <option value="parents"
                                        {{ old('public_cible', 'parents') === 'parents' ? 'selected' : '' }}>
                                        Parents
                                    </option>
                                    <option value="tous" {{ old('public_cible') === 'tous' ? 'selected' : '' }}>
                                        Tous les utilisateurs (actuellement visible aux parents également)
                                    </option>
                                </select>

                                @error('public_cible')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror

                                <small class="annonce-create-help">
                                    Les parents verront les annonces destinées aux parents ou à tous.
                                </small>
                            </div>

                            <div class="annonce-create-separator"></div>

                            {{-- STATUT --}}
                            <div class="mb-3">
                                <label for="statut" class="annonce-create-label">
                                    Statut <span class="required-star">*</span>
                                </label>

                                <select id="statut" name="statut"
                                    class="form-select annonce-create-input @error('statut') is-invalid @enderror" required>
                                    <option value="brouillon"
                                        {{ old('statut', 'brouillon') === 'brouillon' ? 'selected' : '' }}>
                                        Enregistrer comme brouillon
                                    </option>
                                    <option value="publie" {{ old('statut') === 'publie' ? 'selected' : '' }}>
                                        Publier immédiatement
                                    </option>
                                </select>

                                @error('statut')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            {{-- APERÇU STATUT --}}
                            <div class="annonce-status-preview" id="apercuStatut">
                                <div class="status-preview-icon">
                                    <i class="bi bi-file-earmark-text-fill" id="iconeStatut"></i>
                                </div>
                                <div>
                                    <strong id="titreStatut">Enregistrement en brouillon</strong>
                                    <p id="descriptionStatut">
                                        L'annonce sera enregistrée sans être visible par les parents.
                                    </p>
                                </div>
                            </div>

                        </div>
                    </div>

                    {{-- RAPPEL --}}
                    <div class="annonce-create-info">
                        <div class="annonce-info-icon">
                            <i class="bi bi-info-circle-fill"></i>
                        </div>
                        <div>
                            <strong>À savoir</strong>
                            <p class="mb-0">
                                Une annonce enregistrée comme brouillon ne sera pas visible par les parents. Vous pourrez la
                                publier ultérieurement depuis la liste des annonces.
                            </p>
                        </div>
                    </div>

                </div>
            </div>

            {{-- ACTIONS --}}
            <div class="annonce-create-footer mt-4">
                <div class="annonce-footer-note">
                    <i class="bi bi-shield-check"></i>
                    <span>Vérifiez les informations avant l'enregistrement.</span>
                </div>

                <div class="d-flex flex-wrap justify-content-end gap-2">
                    <a href="{{ route('annonces.index') }}" class="annonce-btn-cancel">
                        <i class="bi bi-x-circle"></i>
                        Annuler
                    </a>

                    <button type="submit" class="annonce-btn-save" id="btnEnregistrerAnnonce">
                        <i class="bi bi-check-circle-fill"></i>
                        Enregistrer l'annonce
                    </button>
                </div>
            </div>

        </form>

    </div>

    <style>
        /* =========================================================
       CRÉATION D'ANNONCE - STYLE PREMIUM
    ========================================================= */

        .annonce-create-page {
            --create-primary: #2563eb;
            --create-text: #17243b;
            --create-muted: #718096;
            --create-card: #ffffff;
            --create-border: #e7edf5;
            --create-soft: #f5f8fc;
            --create-shadow: 0 8px 28px rgba(20, 40, 75, .07);
            color: var(--create-text);
        }

        /* BANDEAU */

        .annonce-create-banner {
            position: relative;
            overflow: hidden;
            padding: 29px 32px;
            border-radius: 22px;
            color: #fff;
            background: linear-gradient(115deg, #0b1933 0%, #12366d 58%, #1d58a8 100%);
            box-shadow: 0 12px 30px rgba(11, 25, 51, .18);
        }

        .annonce-create-banner-content {
            position: relative;
            z-index: 2;
            display: flex;
            align-items: center;
            gap: 21px;
        }

        .annonce-create-banner-icon {
            width: 65px;
            height: 65px;
            flex-shrink: 0;
            display: flex;
            align-items: center;
            justify-content: center;
            border: 1px solid rgba(255, 255, 255, .18);
            border-radius: 18px;
            color: #f8d98d;
            background: rgba(255, 255, 255, .12);
            font-size: 29px;
        }

        .annonce-create-eyebrow {
            display: block;
            margin-bottom: 6px;
            color: #f2d48e;
            font-size: 10px;
            font-weight: 800;
            letter-spacing: 1.7px;
        }

        .annonce-create-banner h2 {
            margin: 0 0 7px;
            color: #fff;
            font-size: 26px;
            font-weight: 800;
        }

        .annonce-create-banner p {
            max-width: 650px;
            margin: 0;
            color: rgba(255, 255, 255, .78);
            font-size: 12px;
        }

        .annonce-create-back {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 8px;
            flex-shrink: 0;
            padding: 11px 16px;
            border: 1px solid rgba(255, 255, 255, .28);
            border-radius: 11px;
            color: #fff;
            background: rgba(255, 255, 255, .09);
            font-size: 12px;
            font-weight: 700;
            text-decoration: none;
            transition: .2s ease;
        }

        .annonce-create-back:hover {
            color: #fff;
            background: rgba(255, 255, 255, .18);
            transform: translateY(-2px);
        }

        .create-decoration {
            position: absolute;
            border: 1px solid rgba(255, 255, 255, .08);
            border-radius: 50%;
            pointer-events: none;
        }

        .create-decoration-one {
            width: 210px;
            height: 210px;
            top: -125px;
            right: 12%;
        }

        .create-decoration-two {
            width: 160px;
            height: 160px;
            right: 3%;
            bottom: -115px;
        }

        /* ALERTES */

        .annonce-create-alert {
            border: 0;
            border-radius: 13px;
            box-shadow: var(--create-shadow);
        }

        /* CARTES */

        .annonce-create-card {
            overflow: hidden;
            border: 1px solid var(--create-border);
            border-radius: 18px;
            background: var(--create-card);
            box-shadow: var(--create-shadow);
        }

        .annonce-create-card-header {
            display: flex;
            align-items: center;
            gap: 13px;
            padding: 20px 23px;
            border-bottom: 1px solid var(--create-border);
        }

        .annonce-create-section-icon {
            width: 43px;
            height: 43px;
            flex-shrink: 0;
            display: flex;
            align-items: center;
            justify-content: center;
            border-radius: 12px;
            color: var(--create-primary);
            background: rgba(37, 99, 235, .09);
            font-size: 19px;
        }

        .annonce-create-card-header h5 {
            margin: 0 0 4px;
            color: var(--create-text);
            font-size: 15px;
            font-weight: 800;
        }

        .annonce-create-card-header p {
            margin: 0;
            color: var(--create-muted);
            font-size: 11px;
        }

        .annonce-create-card-body {
            padding: 24px;
        }

        /* CHAMPS */

        .annonce-create-label {
            display: block;
            margin-bottom: 9px;
            color: var(--create-text);
            font-size: 12px;
            font-weight: 800;
        }

        .required-star {
            color: #dc4545;
        }

        .annonce-create-input {
            min-height: 45px;
            padding: 11px 13px;
            border: 1px solid var(--create-border);
            border-radius: 10px;
            color: var(--create-text);
            background-color: var(--create-card);
            font-size: 12px;
            box-shadow: none;
            transition: border-color .2s ease, box-shadow .2s ease;
        }

        .annonce-create-input:focus {
            color: var(--create-text);
            background-color: var(--create-card);
            border-color: var(--create-primary);
            box-shadow: 0 0 0 3px rgba(37, 99, 235, .10);
        }

        .annonce-create-input::placeholder {
            color: #9ba8ba;
            opacity: 1;
        }

        .annonce-create-textarea {
            min-height: 260px;
            line-height: 1.7;
            resize: vertical;
        }

        .annonce-create-help {
            display: block;
            margin-top: 7px;
            color: var(--create-muted);
            font-size: 10px;
            line-height: 1.5;
        }

        .annonce-character-count {
            color: var(--create-muted);
            font-size: 10px;
            font-weight: 600;
        }

        .annonce-create-separator {
            height: 1px;
            margin: 20px 0;
            background: var(--create-border);
        }

        /* APERÇU STATUT */

        .annonce-status-preview {
            display: flex;
            align-items: flex-start;
            gap: 11px;
            margin-top: 20px;
            padding: 14px;
            border: 1px solid #f0dfb9;
            border-radius: 12px;
            background: #fff9eb;
        }

        .status-preview-icon {
            width: 35px;
            height: 35px;
            flex-shrink: 0;
            display: flex;
            align-items: center;
            justify-content: center;
            border-radius: 10px;
            color: #b77913;
            background: #ffedc7;
            font-size: 16px;
        }

        .annonce-status-preview strong {
            display: block;
            margin-bottom: 4px;
            color: #805514;
            font-size: 11px;
            font-weight: 800;
        }

        .annonce-status-preview p {
            margin: 0;
            color: #92764a;
            font-size: 10px;
            line-height: 1.5;
        }

        .annonce-status-preview.is-published {
            border-color: #ccebd9;
            background: #effaf3;
        }

        .annonce-status-preview.is-published .status-preview-icon {
            color: #13834e;
            background: #d8f2e2;
        }

        .annonce-status-preview.is-published strong {
            color: #126c42;
        }

        .annonce-status-preview.is-published p {
            color: #4e8769;
        }

        /* INFORMATION */

        .annonce-create-info {
            display: flex;
            align-items: flex-start;
            gap: 12px;
            padding: 17px;
            border: 1px solid #d6e8fb;
            border-radius: 14px;
            color: #245b91;
            background: #eff7ff;
        }

        .annonce-info-icon {
            width: 34px;
            height: 34px;
            flex-shrink: 0;
            display: flex;
            align-items: center;
            justify-content: center;
            border-radius: 10px;
            color: #2563eb;
            background: #dcecff;
            font-size: 15px;
        }

        .annonce-create-info strong {
            display: block;
            margin-bottom: 5px;
            color: #245b91;
            font-size: 12px;
            font-weight: 800;
        }

        .annonce-create-info p {
            color: #54799d;
            font-size: 10px;
            line-height: 1.6;
        }

        /* ACTIONS */

        .annonce-create-footer {
            display: flex;
            align-items: center;
            justify-content: space-between;
            flex-wrap: wrap;
            gap: 15px;
            padding: 19px 22px;
            border: 1px solid var(--create-border);
            border-radius: 16px;
            background: var(--create-card);
            box-shadow: var(--create-shadow);
        }

        .annonce-footer-note {
            display: flex;
            align-items: center;
            gap: 8px;
            color: var(--create-muted);
            font-size: 11px;
        }

        .annonce-footer-note i {
            color: #15945c;
            font-size: 16px;
        }

        .annonce-btn-cancel,
        .annonce-btn-save {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 8px;
            min-height: 42px;
            padding: 10px 17px;
            border-radius: 10px;
            font-size: 12px;
            font-weight: 800;
            text-decoration: none;
            transition: .2s ease;
            cursor: pointer;
        }

        .annonce-btn-cancel {
            border: 1px solid var(--create-border);
            color: var(--create-muted);
            background: var(--create-soft);
        }

        .annonce-btn-cancel:hover {
            color: var(--create-text);
            border-color: #bdc9d9;
        }

        .annonce-btn-save {
            border: 1px solid #1d4ed8;
            color: #fff;
            background: linear-gradient(135deg, #2563eb, #1746a2);
            box-shadow: 0 4px 12px rgba(37, 99, 235, .2);
        }

        .annonce-btn-save:hover {
            color: #fff;
            transform: translateY(-2px);
            box-shadow: 0 7px 16px rgba(37, 99, 235, .28);
        }

        .annonce-btn-save:disabled {
            opacity: .65;
            cursor: not-allowed;
            transform: none;
        }

        /* =========================================================
       THÈME SOMBRE
    ========================================================= */

        html[data-app-theme="dark"] .annonce-create-page {
            --create-primary: #8db8ff;
            --create-text: #e7edf7;
            --create-muted: #9baac0;
            --create-card: #172438;
            --create-border: #2b3b52;
            --create-soft: #1d2d43;
            --create-shadow: 0 8px 25px rgba(0, 0, 0, .18);
        }

        html[data-app-theme="dark"] .annonce-create-card,
        html[data-app-theme="dark"] .annonce-create-footer {
            background: var(--create-card);
        }

        html[data-app-theme="dark"] .annonce-create-card-header h5,
        html[data-app-theme="dark"] .annonce-create-label {
            color: #edf3ff;
        }

        html[data-app-theme="dark"] .annonce-create-input,
        html[data-app-theme="dark"] .annonce-create-input:focus {
            color: #e7edf7;
            background-color: #1d2d43;
            border-color: #3a4d67;
        }

        html[data-app-theme="dark"] .annonce-create-input::placeholder {
            color: #8495ad;
        }

        html[data-app-theme="dark"] .annonce-create-input option {
            color: #e7edf7;
            background: #1d2d43;
        }

        html[data-app-theme="dark"] .annonce-create-section-icon {
            color: #9dc0ff;
            background: #233b5c;
        }

        html[data-app-theme="dark"] .annonce-status-preview {
            border-color: #6a5229;
            background: #493a22;
        }

        html[data-app-theme="dark"] .annonce-status-preview strong {
            color: #f1c979;
        }

        html[data-app-theme="dark"] .annonce-status-preview p {
            color: #d2b77f;
        }

        html[data-app-theme="dark"] .annonce-status-preview .status-preview-icon {
            color: #f1c979;
            background: #604a28;
        }

        html[data-app-theme="dark"] .annonce-status-preview.is-published {
            border-color: #286348;
            background: #1d4436;
        }

        html[data-app-theme="dark"] .annonce-status-preview.is-published strong {
            color: #7ce0aa;
        }

        html[data-app-theme="dark"] .annonce-status-preview.is-published p {
            color: #9acfb1;
        }

        html[data-app-theme="dark"] .annonce-create-info {
            border-color: #294c71;
            background: #1c3048;
        }

        html[data-app-theme="dark"] .annonce-create-info strong {
            color: #a8ceff;
        }

        html[data-app-theme="dark"] .annonce-create-info p {
            color: #a0b9d6;
        }

        html[data-app-theme="dark"] .annonce-info-icon {
            color: #9dc0ff;
            background: #294568;
        }

        html[data-app-theme="dark"] .annonce-btn-cancel {
            color: #d3deed;
            background: #24354c;
            border-color: #3a4d67;
        }

        /* =========================================================
       THÈME ULTRA PRO
    ========================================================= */

        html[data-app-theme="ultra-pro"] .annonce-create-page {
            --create-primary: #60a5fa;
            --create-text: #edf3ff;
            --create-muted: #a1b1c9;
            --create-card: #17243a;
            --create-border: #30435f;
            --create-soft: #1d2d47;
            --create-shadow: 0 10px 28px rgba(0, 0, 0, .2);
        }

        html[data-app-theme="ultra-pro"] .annonce-create-card,
        html[data-app-theme="ultra-pro"] .annonce-create-footer {
            background: var(--create-card);
        }

        html[data-app-theme="ultra-pro"] .annonce-create-card-header h5,
        html[data-app-theme="ultra-pro"] .annonce-create-label {
            color: #edf3ff;
        }

        html[data-app-theme="ultra-pro"] .annonce-create-input,
        html[data-app-theme="ultra-pro"] .annonce-create-input:focus {
            color: #edf3ff;
            background-color: #1d2d47;
            border-color: #405574;
        }

        html[data-app-theme="ultra-pro"] .annonce-create-input option {
            color: #edf3ff;
            background: #1d2d47;
        }

        html[data-app-theme="ultra-pro"] .annonce-create-section-icon {
            color: #9dc5ff;
            background: #233b5c;
        }

        html[data-app-theme="ultra-pro"] .annonce-create-info {
            color: #a8ceff;
            border-color: #294c71;
            background: #1c3048;
        }

        html[data-app-theme="ultra-pro"] .annonce-create-info strong {
            color: #a8ceff;
        }

        html[data-app-theme="ultra-pro"] .annonce-create-info p {
            color: #a0b9d6;
        }

        html[data-app-theme="ultra-pro"] .annonce-create-input::placeholder {
            color: #8495ad;
        }

        html[data-app-theme="ultra-pro"] .annonce-btn-cancel {
            color: #d3deed;
            background: #24354c;
            border-color: #405574;
        }

        /* =========================================================
       THÈME ÉMERAUDE
    ========================================================= */

        html[data-app-theme="emerald"] .annonce-create-page {
            --create-primary: #16865b;
            --create-text: #173b2d;
            --create-muted: #648273;
            --create-card: #f8fffb;
            --create-border: #d8ebe0;
            --create-soft: #edf8f1;
            --create-shadow: 0 8px 25px rgba(20, 90, 60, .07);
        }

        html[data-app-theme="emerald"] .annonce-create-banner {
            background: linear-gradient(115deg, #103b2c, #176b4b 65%, #269568);
        }

        html[data-app-theme="emerald"] .annonce-create-section-icon {
            color: #16865b;
            background: #e2f3e9;
        }

        html[data-app-theme="emerald"] .annonce-create-input:focus {
            border-color: #16865b;
            box-shadow: 0 0 0 3px rgba(22, 134, 91, .10);
        }

        html[data-app-theme="emerald"] .annonce-create-info {
            color: #286347;
            border-color: #cde8d8;
            background: #edf8f1;
        }

        html[data-app-theme="emerald"] .annonce-create-info strong {
            color: #216342;
        }

        html[data-app-theme="emerald"] .annonce-create-info p {
            color: #547d65;
        }

        html[data-app-theme="emerald"] .annonce-info-icon {
            color: #16865b;
            background: #dcefe4;
        }

        html[data-app-theme="emerald"] .annonce-btn-save {
            border-color: #116c49;
            background: linear-gradient(135deg, #16865b, #116c49);
        }

        /* =========================================================
       THÈME CRÈME / PRESTIGE
    ========================================================= */

        html[data-app-theme="warm"] .annonce-create-page {
            --create-primary: #9b6a27;
            --create-text: #443525;
            --create-muted: #897a65;
            --create-card: #fffdf8;
            --create-border: #eee3d1;
            --create-soft: #f8f1e6;
            --create-shadow: 0 8px 25px rgba(90, 65, 30, .07);
        }

        html[data-app-theme="warm"] .annonce-create-banner {
            background: linear-gradient(115deg, #382b20, #70502e 65%, #98703c);
        }

        html[data-app-theme="warm"] .annonce-create-section-icon {
            color: #9b6a27;
            background: #f5ead6;
        }

        html[data-app-theme="warm"] .annonce-create-input:focus {
            border-color: #b88943;
            box-shadow: 0 0 0 3px rgba(155, 106, 39, .10);
        }

        html[data-app-theme="warm"] .annonce-create-info {
            color: #79572c;
            border-color: #eee0c8;
            background: #faf3e8;
        }

        html[data-app-theme="warm"] .annonce-create-info strong {
            color: #79572c;
        }

        html[data-app-theme="warm"] .annonce-create-info p {
            color: #897454;
        }

        html[data-app-theme="warm"] .annonce-info-icon {
            color: #9b6a27;
            background: #f1e3ca;
        }

        html[data-app-theme="warm"] .annonce-btn-save {
            border-color: #8b5e23;
            background: linear-gradient(135deg, #ad7a35, #80531d);
        }

        /* RESPONSIVE */

        @media (max-width: 991px) {
            .annonce-create-banner-content {
                flex-wrap: wrap;
            }

            .annonce-create-back {
                margin-left: 0;
            }
        }

        @media (max-width: 767px) {
            .annonce-create-banner {
                padding: 22px 19px;
            }

            .annonce-create-banner-content {
                gap: 14px;
            }

            .annonce-create-banner-icon {
                width: 52px;
                height: 52px;
                border-radius: 15px;
                font-size: 23px;
            }

            .annonce-create-banner h2 {
                font-size: 21px;
            }

            .annonce-create-banner p {
                font-size: 11px;
            }

            .annonce-create-back {
                width: 100%;
            }

            .annonce-create-card-body {
                padding: 18px;
            }

            .annonce-create-card-header {
                padding: 17px;
            }

            .annonce-create-footer {
                align-items: stretch;
                flex-direction: column;
                padding: 16px;
            }

            .annonce-create-footer>div:last-child {
                display: grid !important;
                grid-template-columns: 1fr 1fr;
            }

            .annonce-btn-cancel,
            .annonce-btn-save {
                padding: 10px 9px;
                font-size: 11px;
            }
        }
    </style>

    <script>
        document.addEventListener('DOMContentLoaded', function() {

            const contenu = document.getElementById('contenu');
            const compteur = document.getElementById('compteurContenu');

            const statut = document.getElementById('statut');
            const apercu = document.getElementById('apercuStatut');
            const icone = document.getElementById('iconeStatut');
            const titre = document.getElementById('titreStatut');
            const description = document.getElementById('descriptionStatut');

            // Compteur de caractères
            function actualiserCompteur() {
                if (contenu && compteur) {
                    compteur.textContent = contenu.value.length;
                }
            }

            if (contenu) {
                contenu.addEventListener('input', actualiserCompteur);
                actualiserCompteur();
            }

            // Aperçu du statut
            function actualiserStatut() {
                if (!statut || !apercu) return;

                if (statut.value === 'publie') {
                    apercu.classList.add('is-published');

                    icone.className = 'bi bi-check-circle-fill';
                    titre.textContent = 'Publication immédiate';
                    description.textContent =
                        'L’annonce sera publiée dès son enregistrement et visible par le public concerné.';
                } else {
                    apercu.classList.remove('is-published');

                    icone.className = 'bi bi-file-earmark-text-fill';
                    titre.textContent = 'Enregistrement en brouillon';
                    description.textContent = 'L’annonce sera enregistrée sans être visible par les parents.';
                }
            }

            if (statut) {
                statut.addEventListener('change', actualiserStatut);
                actualiserStatut();
            }

        });
    </script>

@endsection
