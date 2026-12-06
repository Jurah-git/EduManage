@extends('layouts.app')

@section('content')

    <div class="container-fluid py-4 annonce-edit-page">

        {{-- EN-TÊTE --}}
        <div class="annonce-edit-header mb-4">
            <div class="d-flex justify-content-between align-items-center flex-wrap gap-3">
                <div>
                    <div class="annonce-edit-eyebrow">
                        <i class="bi bi-megaphone me-2"></i>
                        COMMUNICATION DE L'ÉTABLISSEMENT
                    </div>

                    <h2 class="fw-bold mb-2">
                        <i class="bi bi-pencil-square me-2"></i>
                        Modifier une annonce
                    </h2>

                    <p class="mb-0">
                        Modifiez les informations de cette communication.
                    </p>
                </div>

                <a href="{{ route('annonces.index') }}" class="btn btn-retour-annonce">
                    <i class="bi bi-arrow-left me-2"></i>
                    Retour aux annonces
                </a>
            </div>
        </div>

        {{-- ERREURS --}}
        @if ($errors->any())
            <div class="alert alert-danger annonce-error-alert">
                <div class="d-flex align-items-center fw-bold mb-2">
                    <i class="bi bi-exclamation-triangle-fill me-2"></i>
                    Veuillez corriger les erreurs suivantes :
                </div>

                <ul class="mb-0 ps-4">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <form action="{{ route('annonces.update', $annonce) }}" method="POST">
            @csrf
            @method('PUT')

            <div class="row g-4">

                {{-- FORMULAIRE PRINCIPAL --}}
                <div class="col-xl-8">

                    <div class="card annonce-edit-card h-100">

                        <div class="annonce-edit-card-header">
                            <div class="d-flex align-items-center gap-3">
                                <div class="annonce-edit-icon">
                                    <i class="bi bi-file-earmark-text"></i>
                                </div>

                                <div>
                                    <h5 class="mb-1 fw-bold">Informations de l'annonce</h5>
                                    <p class="mb-0">Modifiez le titre et le contenu de votre communication.</p>
                                </div>
                            </div>
                        </div>

                        <div class="card-body p-4">

                            {{-- TITRE --}}
                            <div class="mb-4">
                                <label class="form-label fw-semibold" for="titre">
                                    Titre de l'annonce <span class="text-danger">*</span>
                                </label>

                                <input type="text" id="titre" name="titre"
                                    class="form-control annonce-input @error('titre') is-invalid @enderror"
                                    value="{{ old('titre', $annonce->titre) }}"
                                    placeholder="Ex : Réunion des parents d'élèves" maxlength="255" required>

                                @error('titre')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            {{-- CONTENU --}}
                            <div class="mb-3">
                                <div class="d-flex justify-content-between align-items-center flex-wrap gap-2">
                                    <label class="form-label fw-semibold mb-2" for="contenu">
                                        Contenu de l'annonce <span class="text-danger">*</span>
                                    </label>

                                    <span class="annonce-character-count">
                                        <span id="annonceContentCount">0</span> caractères
                                    </span>
                                </div>

                                <textarea id="contenu" name="contenu" rows="12"
                                    class="form-control annonce-input annonce-textarea @error('contenu') is-invalid @enderror"
                                    placeholder="Rédigez le contenu détaillé de votre annonce..." required>{{ old('contenu', $annonce->contenu) }}</textarea>

                                @error('contenu')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror

                                <small class="text-muted d-block mt-2">
                                    <i class="bi bi-info-circle me-1"></i>
                                    Veillez à rédiger un message clair et compréhensible pour les destinataires.
                                </small>
                            </div>

                        </div>
                    </div>

                </div>

                {{-- PARAMÈTRES --}}
                <div class="col-xl-4">

                    <div class="card annonce-edit-card mb-4">

                        <div class="annonce-edit-card-header">
                            <div class="d-flex align-items-center gap-3">
                                <div class="annonce-edit-icon">
                                    <i class="bi bi-sliders"></i>
                                </div>

                                <div>
                                    <h5 class="mb-1 fw-bold">Paramètres</h5>
                                    <p class="mb-0">Définissez la diffusion de l'annonce.</p>
                                </div>
                            </div>
                        </div>

                        <div class="card-body p-4">

                            {{-- CATÉGORIE --}}
                            <div class="mb-4">
                                <label class="form-label fw-semibold" for="categorie">
                                    Catégorie <span class="text-danger">*</span>
                                </label>

                                <select name="categorie" id="categorie"
                                    class="form-select annonce-input @error('categorie') is-invalid @enderror" required>
                                    @foreach ([
            'information' => 'Information',
            'evenement' => 'Événement',
            'reunion' => 'Réunion',
            'urgence' => 'Urgence',
            'autre' => 'Autre',
        ] as $value => $label)
                                        <option value="{{ $value }}"
                                            {{ old('categorie', $annonce->categorie) === $value ? 'selected' : '' }}>
                                            {{ $label }}
                                        </option>
                                    @endforeach
                                </select>

                                @error('categorie')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            {{-- PUBLIC CIBLE --}}
                            <div class="mb-4">
                                <label class="form-label fw-semibold" for="public_cible">
                                    Public concerné <span class="text-danger">*</span>
                                </label>

                                <select name="public_cible" id="public_cible"
                                    class="form-select annonce-input @error('public_cible') is-invalid @enderror" required>
                                    <option value="parents"
                                        {{ old('public_cible', $annonce->public_cible) === 'parents' ? 'selected' : '' }}>
                                        Parents
                                    </option>

                                    <option value="tous"
                                        {{ old('public_cible', $annonce->public_cible) === 'tous' ? 'selected' : '' }}>
                                        Tous les utilisateurs
                                    </option>
                                </select>

                                @error('public_cible')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror

                                <small class="text-muted d-block mt-2">
                                    <i class="bi bi-info-circle me-1"></i>
                                    Les parents verront les annonces destinées aux parents ou à tous.
                                </small>
                            </div>

                            {{-- STATUT --}}
                            <div class="mb-3">
                                <label class="form-label fw-semibold" for="statut">
                                    Statut <span class="text-danger">*</span>
                                </label>

                                <select name="statut" id="statut"
                                    class="form-select annonce-input @error('statut') is-invalid @enderror" required>
                                    <option value="brouillon"
                                        {{ old('statut', $annonce->statut) === 'brouillon' ? 'selected' : '' }}>
                                        Brouillon
                                    </option>

                                    <option value="publie"
                                        {{ old('statut', $annonce->statut) === 'publie' ? 'selected' : '' }}>
                                        Publiée
                                    </option>
                                </select>

                                @error('statut')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            {{-- APERÇU STATUT --}}
                            <div id="annonceStatusPreview" class="annonce-status-preview">
                                <div class="d-flex align-items-center gap-2 mb-2">
                                    <i id="annonceStatusIcon" class="bi bi-file-earmark"></i>
                                    <strong id="annonceStatusTitle">Brouillon</strong>
                                </div>

                                <p id="annonceStatusDescription" class="mb-0">
                                    Cette annonce n'est pas encore visible par les destinataires.
                                </p>
                            </div>

                        </div>
                    </div>

                    {{-- INFORMATION --}}
                    <div class="annonce-edit-info">
                        <div class="d-flex gap-3">
                            <div class="annonce-info-icon">
                                <i class="bi bi-info-circle-fill"></i>
                            </div>

                            <div>
                                <strong>Information importante</strong>
                                <p class="mb-0 mt-1">
                                    Les modifications d'une annonce publiée seront immédiatement visibles par les parents.
                                </p>
                            </div>
                        </div>
                    </div>

                </div>
            </div>

            {{-- ACTIONS --}}
            <div class="annonce-edit-actions mt-4">
                <div class="d-flex justify-content-between align-items-center flex-wrap gap-3">

                    <div class="text-muted small">
                        <i class="bi bi-shield-check me-1"></i>
                        Vérifiez les informations avant l'enregistrement.
                    </div>

                    <div class="d-flex gap-2 flex-wrap">
                        <a href="{{ route('annonces.index') }}" class="btn btn-annonce-cancel">
                            <i class="bi bi-x-lg me-1"></i>
                            Annuler
                        </a>

                        <button type="submit" class="btn btn-annonce-save">
                            <i class="bi bi-check2-circle me-2"></i>
                            Enregistrer les modifications
                        </button>
                    </div>

                </div>
            </div>

        </form>

    </div>

    <style>
        /* =========================================
       ANNONCES - MODIFICATION
    ========================================= */

        .annonce-edit-page {
            --annonce-primary: #2563eb;
            --annonce-primary-dark: #173b78;
            --annonce-gold: #f2cc70;
            --annonce-border: #e5eaf2;
            --annonce-muted: #718096;
            --annonce-card: #ffffff;
            --annonce-bg-soft: #f7f9fc;
            color: #243047;
        }

        .annonce-edit-header {
            position: relative;
            overflow: hidden;
            padding: 30px 32px;
            border-radius: 20px;
            color: #ffffff;
            background: linear-gradient(120deg, #0b1933 0%, #173b78 65%, #2563eb 100%);
            box-shadow: 0 12px 30px rgba(11, 25, 51, .15);
        }

        .annonce-edit-header::after {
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

        .annonce-edit-header>div {
            position: relative;
            z-index: 1;
        }

        .annonce-edit-header h2 {
            color: #fff;
            font-size: 1.65rem;
        }

        .annonce-edit-header p {
            color: rgba(255, 255, 255, .76);
        }

        .annonce-edit-eyebrow {
            color: var(--annonce-gold);
            font-size: .72rem;
            font-weight: 800;
            letter-spacing: 1.5px;
            margin-bottom: 10px;
        }

        .btn-retour-annonce {
            color: #fff;
            border: 1px solid rgba(255, 255, 255, .4);
            background: rgba(255, 255, 255, .1);
            border-radius: 11px;
            padding: 10px 16px;
            font-weight: 600;
            transition: .2s ease;
        }

        .btn-retour-annonce:hover {
            background: #fff;
            color: #173b78;
            border-color: #fff;
        }

        .annonce-error-alert {
            border-radius: 13px;
            border: none;
            box-shadow: 0 5px 18px rgba(220, 53, 69, .08);
        }

        .annonce-edit-card {
            background: var(--annonce-card);
            border: 1px solid var(--annonce-border);
            border-radius: 17px;
            overflow: hidden;
            box-shadow: 0 5px 20px rgba(20, 40, 80, .045);
        }

        .annonce-edit-card-header {
            padding: 20px 24px;
            border-bottom: 1px solid var(--annonce-border);
            background: var(--annonce-bg-soft);
        }

        .annonce-edit-card-header h5 {
            color: #243047;
            font-size: 1rem;
        }

        .annonce-edit-card-header p {
            color: var(--annonce-muted);
            font-size: .82rem;
        }

        .annonce-edit-icon {
            width: 43px;
            height: 43px;
            flex-shrink: 0;
            display: flex;
            align-items: center;
            justify-content: center;
            border-radius: 13px;
            color: #fff;
            background: linear-gradient(135deg, #2563eb, #173b78);
            font-size: 1.2rem;
        }

        .annonce-edit-page .form-label {
            color: #344054;
            font-size: .9rem;
            margin-bottom: 8px;
        }

        .annonce-input {
            border: 1px solid #dce3ed;
            border-radius: 10px;
            padding: 11px 13px;
            color: #263449;
            background-color: #fff;
            transition: border-color .2s, box-shadow .2s;
        }

        .annonce-input:focus {
            border-color: #6b9cff;
            box-shadow: 0 0 0 3px rgba(37, 99, 235, .11);
        }

        .annonce-input::placeholder {
            color: #a0aaba;
        }

        .annonce-textarea {
            min-height: 260px;
            resize: vertical;
            line-height: 1.7;
        }

        .annonce-character-count {
            color: var(--annonce-muted);
            font-size: .78rem;
            font-weight: 600;
        }

        .annonce-status-preview {
            padding: 15px;
            border-radius: 12px;
            background: #fff8e8;
            border: 1px solid #f3dfad;
            color: #805b12;
            transition: .2s ease;
        }

        .annonce-status-preview.is-published {
            background: #ecfdf3;
            border-color: #b7ebc9;
            color: #167344;
        }

        .annonce-status-preview p {
            font-size: .82rem;
            line-height: 1.5;
        }

        .annonce-edit-info {
            padding: 17px;
            border-radius: 14px;
            border: 1px solid #cfe1ff;
            background: #eff6ff;
            color: #24518c;
            font-size: .86rem;
        }

        .annonce-info-icon {
            font-size: 1.2rem;
            flex-shrink: 0;
        }

        .annonce-edit-info strong {
            font-size: .9rem;
        }

        .annonce-edit-info p {
            line-height: 1.55;
        }

        .annonce-edit-actions {
            padding: 20px 23px;
            background: var(--annonce-card);
            border: 1px solid var(--annonce-border);
            border-radius: 15px;
            box-shadow: 0 4px 16px rgba(20, 40, 80, .035);
        }

        .btn-annonce-cancel,
        .btn-annonce-save {
            border-radius: 10px;
            padding: 11px 17px;
            font-weight: 600;
            transition: .2s ease;
        }

        .btn-annonce-cancel {
            color: #475467;
            background: #fff;
            border: 1px solid #dce3ed;
        }

        .btn-annonce-cancel:hover {
            background: #f2f4f7;
            color: #243047;
        }

        .btn-annonce-save {
            color: #fff;
            background: linear-gradient(135deg, #2563eb, #173b78);
            border: 0;
            box-shadow: 0 5px 12px rgba(37, 99, 235, .2);
        }

        .btn-annonce-save:hover {
            color: #fff;
            transform: translateY(-1px);
            box-shadow: 0 8px 17px rgba(37, 99, 235, .28);
        }

        /* =========================================
       RESPONSIVE
    ========================================= */

        @media (max-width: 767px) {
            .annonce-edit-header {
                padding: 23px 20px;
            }

            .annonce-edit-header h2 {
                font-size: 1.35rem;
            }

            .btn-retour-annonce {
                width: 100%;
                text-align: center;
            }

            .annonce-edit-card-header {
                padding: 17px;
            }

            .annonce-edit-page .card-body {
                padding: 18px !important;
            }

            .annonce-edit-actions {
                padding: 16px;
            }

            .annonce-edit-actions>div {
                align-items: stretch !important;
            }

            .annonce-edit-actions .d-flex.gap-2 {
                width: 100%;
            }

            .annonce-edit-actions .btn {
                flex: 1;
            }
        }

        /* =========================================
       THEME SOMBRE
    ========================================= */

        html[data-app-theme="dark"] .annonce-edit-page {
            color: #e5e7eb;
        }

        html[data-app-theme="dark"] .annonce-edit-card,
        html[data-app-theme="dark"] .annonce-edit-actions {
            background: #172337;
            border-color: #304158;
        }

        html[data-app-theme="dark"] .annonce-edit-card-header {
            background: #1d2c43;
            border-color: #304158;
        }

        html[data-app-theme="dark"] .annonce-edit-card-header h5,
        html[data-app-theme="dark"] .annonce-edit-page .form-label {
            color: #e5e7eb;
        }

        html[data-app-theme="dark"] .annonce-edit-card-header p,
        html[data-app-theme="dark"] .annonce-character-count {
            color: #a8b6c9;
        }

        html[data-app-theme="dark"] .annonce-input {
            color: #e5e7eb;
            background-color: #111d30;
            border-color: #40516a;
        }

        html[data-app-theme="dark"] .annonce-input:focus {
            border-color: #679aff;
            background-color: #111d30;
        }

        html[data-app-theme="dark"] .annonce-input option {
            color: #e5e7eb;
            background: #172337;
        }

        html[data-app-theme="dark"] .annonce-input::placeholder {
            color: #8493a8;
        }

        html[data-app-theme="dark"] .annonce-edit-info {
            background: #172e4b;
            border-color: #31547e;
            color: #b9d7ff;
        }

        html[data-app-theme="dark"] .annonce-status-preview {
            background: #392f1b;
            border-color: #68532a;
            color: #f6d98c;
        }

        html[data-app-theme="dark"] .annonce-status-preview.is-published {
            background: #143526;
            border-color: #286b49;
            color: #9de5b8;
        }

        html[data-app-theme="dark"] .btn-annonce-cancel {
            background: #24344b;
            border-color: #40516a;
            color: #e5e7eb;
        }

        html[data-app-theme="dark"] .btn-annonce-cancel:hover {
            background: #30445f;
        }

        /* =========================================
       THEME ULTRA PRO
    ========================================= */

        html[data-app-theme="ultra-pro"] .annonce-edit-card,
        html[data-app-theme="ultra-pro"] .annonce-edit-actions {
            border-color: #354968;
            box-shadow: 0 8px 25px rgba(0, 0, 0, .2);
        }

        html[data-app-theme="ultra-pro"] .annonce-edit-header {
            background: linear-gradient(120deg, #071426, #142e52 65%, #24518c);
        }

        html[data-app-theme="ultra-pro"] .annonce-edit-card-header {
            background: #172943;
            border-color: #354968;
        }

        html[data-app-theme="ultra-pro"] .annonce-edit-card-header h5,
        html[data-app-theme="ultra-pro"] .annonce-edit-page .form-label {
            color: #edf3ff;
        }

        html[data-app-theme="ultra-pro"] .annonce-edit-card-header p,
        html[data-app-theme="ultra-pro"] .annonce-character-count {
            color: #aebed4;
        }

        html[data-app-theme="ultra-pro"] .annonce-input {
            background: #0e1d32;
            color: #edf3ff;
            border-color: #405675;
        }

        html[data-app-theme="ultra-pro"] .annonce-input option {
            background: #172943;
            color: #edf3ff;
        }

        html[data-app-theme="ultra-pro"] .annonce-edit-info {
            background: #172e4b;
            border-color: #31547e;
            color: #b9d7ff;
        }

        html[data-app-theme="ultra-pro"] .annonce-edit-actions {
            background: #14243a;
        }

        html[data-app-theme="ultra-pro"] .btn-annonce-cancel {
            background: #263b57;
            border-color: #405675;
            color: #edf3ff;
        }

        /* =========================================
       THEME ÉMERAUDE
    ========================================= */

        html[data-app-theme="emerald"] .annonce-edit-header {
            background: linear-gradient(120deg, #063c35, #087f67 70%, #10a37f);
        }

        html[data-app-theme="emerald"] .annonce-edit-icon {
            background: linear-gradient(135deg, #059669, #065f46);
        }

        html[data-app-theme="emerald"] .btn-annonce-save {
            background: linear-gradient(135deg, #059669, #065f46);
            box-shadow: 0 5px 12px rgba(5, 150, 105, .2);
        }

        html[data-app-theme="emerald"] .annonce-input:focus {
            border-color: #34b38a;
            box-shadow: 0 0 0 3px rgba(5, 150, 105, .12);
        }

        /* =========================================
       THEME CRÈME PRESTIGE
    ========================================= */

        html[data-app-theme="warm"] .annonce-edit-header {
            background: linear-gradient(120deg, #332719, #69502e 70%, #94713d);
        }

        html[data-app-theme="warm"] .annonce-edit-eyebrow {
            color: #f5d99a;
        }

        html[data-app-theme="warm"] .annonce-edit-icon {
            background: linear-gradient(135deg, #a98243, #705025);
        }

        html[data-app-theme="warm"] .btn-annonce-save {
            background: linear-gradient(135deg, #a98243, #705025);
            box-shadow: 0 5px 12px rgba(112, 80, 37, .2);
        }

        html[data-app-theme="warm"] .annonce-edit-card-header {
            background: #faf6ee;
            border-color: #e9dfcd;
        }

        html[data-app-theme="warm"] .annonce-edit-card-header h5 {
            color: #493923;
        }

        html[data-app-theme="warm"] .annonce-edit-card-header p {
            color: #89795e;
        }

        html[data-app-theme="warm"] .annonce-input:focus {
            border-color: #b99a65;
            box-shadow: 0 0 0 3px rgba(169, 130, 67, .12);
        }
    </style>

    <script>
        document.addEventListener('DOMContentLoaded', function() {

            // Compteur de caractères
            const contenu = document.getElementById('contenu');
            const compteur = document.getElementById('annonceContentCount');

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
            const statut = document.getElementById('statut');
            const preview = document.getElementById('annonceStatusPreview');
            const icon = document.getElementById('annonceStatusIcon');
            const title = document.getElementById('annonceStatusTitle');
            const description = document.getElementById('annonceStatusDescription');

            function actualiserStatut() {
                if (!statut || !preview || !icon || !title || !description) {
                    return;
                }

                if (statut.value === 'publie') {
                    preview.classList.add('is-published');
                    icon.className = 'bi bi-check-circle-fill';
                    title.textContent = 'Annonce publiée';
                    description.textContent =
                        'Cette annonce est destinée à être visible par les utilisateurs concernés.';
                } else {
                    preview.classList.remove('is-published');
                    icon.className = 'bi bi-file-earmark';
                    title.textContent = 'Brouillon';
                    description.textContent = 'Cette annonce n’est pas encore visible par les destinataires.';
                }
            }

            if (statut) {
                statut.addEventListener('change', actualiserStatut);
                actualiserStatut();
            }

        });
    </script>

@endsection
