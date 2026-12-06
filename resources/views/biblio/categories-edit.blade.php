@extends('layouts.app')

@section('content')
    <div class="categories-edit-page">

        {{-- HERO --}}
        <div class="categories-edit-hero">
            <div class="categories-edit-hero-decoration"></div>

            <div class="categories-edit-hero-content">
                <div class="categories-edit-eyebrow">
                    <i class="bi bi-book-half"></i>
                    Bibliothèque
                </div>

                <h1>
                    <i class="bi bi-pencil-square me-2"></i>
                    Modifier la catégorie
                </h1>

                <p>
                    Modifiez les informations et le statut de cette catégorie de livres.
                </p>

                <div class="categories-edit-hero-actions">
                    <a href="{{ route('categories-livres.index') }}" class="categories-edit-btn categories-edit-btn-light">
                        <i class="bi bi-arrow-left me-2"></i>
                        Retour aux catégories
                    </a>
                </div>
            </div>
        </div>

        {{-- ERREURS --}}
        @if ($errors->any())
            <div class="categories-edit-alert">
                <div class="categories-edit-alert-icon">
                    <i class="bi bi-exclamation-triangle-fill"></i>
                </div>
                <div>
                    <strong>Veuillez vérifier les informations saisies.</strong>
                    <ul class="mb-0 mt-2">
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            </div>
        @endif

        {{-- FORMULAIRE --}}
        <form method="POST" action="{{ route('categories-livres.update', $categorie) }}">
            @csrf
            @method('PUT')

            <div class="categories-edit-card">

                <div class="categories-edit-card-header">
                    <div class="categories-edit-card-icon">
                        <i class="bi bi-pencil-square"></i>
                    </div>
                    <div>
                        <h5>Informations de la catégorie</h5>
                        <p>Renseignez les informations à mettre à jour.</p>
                    </div>
                </div>

                <div class="categories-edit-card-body">

                    {{-- NOM --}}
                    <div class="categories-edit-field">
                        <label for="nom">
                            <i class="bi bi-tag me-2"></i>
                            Nom de la catégorie <span>*</span>
                        </label>

                        <input type="text" name="nom" id="nom" class="form-control"
                            value="{{ old('nom', $categorie->nom) }}" maxlength="100" required
                            placeholder="Ex. Romans, Sciences, Histoire...">
                        @error('nom')
                            <small class="categories-edit-error">{{ $message }}</small>
                        @enderror
                    </div>

                    {{-- DESCRIPTION --}}
                    <div class="categories-edit-field">
                        <label for="description">
                            <i class="bi bi-card-text me-2"></i>
                            Description
                        </label>

                        <textarea name="description" id="description" class="form-control" rows="4"
                            placeholder="Décrivez cette catégorie...">{{ old('description', $categorie->description) }}</textarea>

                        @error('description')
                            <small class="categories-edit-error">{{ $message }}</small>
                        @enderror
                    </div>

                    {{-- STATUT --}}
                    <div class="categories-edit-status">
                        <div class="categories-edit-status-info">
                            <div class="categories-edit-status-icon">
                                <i class="bi bi-toggle-on"></i>
                            </div>
                            <div>
                                <strong>Statut de la catégorie</strong>
                                <p>Activez ou désactivez cette catégorie dans la bibliothèque.</p>
                            </div>
                        </div>

                        <div class="form-check form-switch categories-edit-switch">
                            <input type="hidden" name="actif" value="0">

                            <input class="form-check-input" type="checkbox" name="actif" value="1"
                                id="categorieActif" @checked(old('actif', $categorie->actif))>

                            <label class="form-check-label" for="categorieActif">
                                Catégorie active
                            </label>
                        </div>
                    </div>

                </div>

                {{-- ACTIONS --}}
                <div class="categories-edit-card-footer">
                    <a href="{{ route('categories-livres.index') }}" class="categories-edit-btn categories-edit-btn-cancel">
                        <i class="bi bi-x-lg me-2"></i>
                        Annuler
                    </a>

                    <button type="submit" class="categories-edit-btn categories-edit-btn-primary">
                        <i class="bi bi-save me-2"></i>
                        Enregistrer les modifications
                    </button>
                </div>

            </div>
        </form>
    </div>

    <style>
        /* =====================================================
       CATEGORIES EDIT - STYLE PREMIUM
    ===================================================== */

        .categories-edit-page {
            --ce-text: #17243a;
            --ce-muted: #718096;
            --ce-border: #e5eaf1;
            --ce-card: #ffffff;
            --ce-soft: #f6f8fc;
            --ce-blue: #2563eb;
            --ce-blue-light: #eaf1ff;
            --ce-input: #ffffff;

            padding: 24px;
            color: var(--ce-text);
        }

        /* HERO */

        .categories-edit-hero {
            position: relative;
            overflow: hidden;
            padding: 32px 36px;
            margin-bottom: 26px;
            border-radius: 22px;
            color: #ffffff;
            background: linear-gradient(120deg, #0b1933 0%, #142e56 55%, #1d4b85 100%);
            box-shadow: 0 12px 30px rgba(11, 25, 51, .16);
        }

        .categories-edit-hero-decoration {
            position: absolute;
            width: 280px;
            height: 280px;
            right: -65px;
            top: -150px;
            border: 35px solid rgba(255, 255, 255, .06);
            border-radius: 50%;
            pointer-events: none;
        }

        .categories-edit-hero-content {
            position: relative;
            z-index: 1;
        }

        .categories-edit-eyebrow {
            display: inline-flex;
            align-items: center;
            gap: 8px;
            margin-bottom: 13px;
            color: #f2cc70;
            font-size: .78rem;
            font-weight: 800;
            text-transform: uppercase;
            letter-spacing: 1.4px;
        }

        .categories-edit-hero h1 {
            margin: 0 0 10px;
            color: #ffffff;
            font-size: clamp(1.55rem, 3vw, 2rem);
            font-weight: 800;
        }

        .categories-edit-hero p {
            margin: 0;
            color: rgba(255, 255, 255, .75);
            font-size: .95rem;
        }

        .categories-edit-hero-actions {
            display: flex;
            flex-wrap: wrap;
            gap: 10px;
            margin-top: 24px;
        }

        /* BOUTONS */

        .categories-edit-btn {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            min-height: 43px;
            padding: 10px 18px;
            border-radius: 10px;
            font-size: .88rem;
            font-weight: 700;
            text-decoration: none;
            border: 1px solid transparent;
            transition: all .2s ease;
            cursor: pointer;
        }

        .categories-edit-btn:hover {
            transform: translateY(-2px);
        }

        .categories-edit-btn-light {
            color: #ffffff;
            border-color: rgba(255, 255, 255, .35);
            background: rgba(255, 255, 255, .09);
        }

        .categories-edit-btn-light:hover {
            color: #ffffff;
            background: rgba(255, 255, 255, .18);
        }

        .categories-edit-btn-primary {
            color: #17243a;
            background: linear-gradient(135deg, #ffe39a, #f2cc70);
            box-shadow: 0 5px 12px rgba(242, 204, 112, .2);
        }

        .categories-edit-btn-primary:hover {
            color: #17243a;
            box-shadow: 0 8px 18px rgba(242, 204, 112, .3);
        }

        .categories-edit-btn-cancel {
            color: var(--ce-muted);
            background: var(--ce-card);
            border-color: var(--ce-border);
        }

        .categories-edit-btn-cancel:hover {
            color: var(--ce-text);
            background: var(--ce-soft);
        }

        /* ALERTES */

        .categories-edit-alert {
            display: flex;
            align-items: flex-start;
            gap: 14px;
            padding: 17px 20px;
            margin-bottom: 22px;
            color: #842029;
            background: #fff0f0;
            border: 1px solid #f5c2c7;
            border-radius: 14px;
        }

        .categories-edit-alert-icon {
            font-size: 1.2rem;
            padding-top: 2px;
        }

        .categories-edit-alert ul {
            padding-left: 20px;
            font-size: .88rem;
        }

        /* CARTE */

        .categories-edit-card {
            overflow: hidden;
            background: var(--ce-card);
            border: 1px solid var(--ce-border);
            border-radius: 18px;
            box-shadow: 0 5px 20px rgba(20, 40, 70, .045);
        }

        .categories-edit-card-header {
            display: flex;
            align-items: center;
            gap: 14px;
            padding: 22px 26px;
            border-bottom: 1px solid var(--ce-border);
        }

        .categories-edit-card-icon {
            display: flex;
            align-items: center;
            justify-content: center;
            width: 46px;
            height: 46px;
            flex-shrink: 0;
            color: var(--ce-blue);
            background: var(--ce-blue-light);
            border-radius: 13px;
            font-size: 1.25rem;
        }

        .categories-edit-card-header h5 {
            margin: 0 0 4px;
            color: var(--ce-text);
            font-size: 1rem;
            font-weight: 800;
        }

        .categories-edit-card-header p {
            margin: 0;
            color: var(--ce-muted);
            font-size: .83rem;
        }

        .categories-edit-card-body {
            padding: 26px;
        }

        /* CHAMPS */

        .categories-edit-field {
            margin-bottom: 23px;
        }

        .categories-edit-field label {
            display: block;
            margin-bottom: 9px;
            color: var(--ce-text);
            font-size: .88rem;
            font-weight: 750;
        }

        .categories-edit-field label i {
            color: var(--ce-blue);
        }

        .categories-edit-field label span {
            color: #dc3545;
        }

        .categories-edit-field .form-control {
            min-height: 46px;
            padding: 11px 14px;
            color: var(--ce-text);
            background: var(--ce-input);
            border: 1px solid var(--ce-border);
            border-radius: 10px;
            font-size: .9rem;
            box-shadow: none;
        }

        .categories-edit-field textarea.form-control {
            min-height: 115px;
            resize: vertical;
        }

        .categories-edit-field .form-control::placeholder {
            color: var(--ce-muted);
            opacity: .7;
        }

        .categories-edit-field .form-control:focus {
            color: var(--ce-text);
            background: var(--ce-input);
            border-color: var(--ce-blue);
            box-shadow: 0 0 0 3px color-mix(in srgb, var(--ce-blue) 13%, transparent);
        }

        .categories-edit-error {
            display: block;
            margin-top: 6px;
            color: #dc3545;
        }

        /* STATUT */

        .categories-edit-status {
            display: flex;
            align-items: center;
            justify-content: space-between;
            flex-wrap: wrap;
            gap: 18px;
            padding: 18px;
            background: var(--ce-soft);
            border: 1px solid var(--ce-border);
            border-radius: 13px;
        }

        .categories-edit-status-info {
            display: flex;
            align-items: center;
            gap: 13px;
        }

        .categories-edit-status-icon {
            display: flex;
            align-items: center;
            justify-content: center;
            width: 42px;
            height: 42px;
            flex-shrink: 0;
            color: var(--ce-blue);
            background: var(--ce-blue-light);
            border-radius: 11px;
            font-size: 1.2rem;
        }

        .categories-edit-status-info strong {
            display: block;
            margin-bottom: 3px;
            color: var(--ce-text);
            font-size: .9rem;
        }

        .categories-edit-status-info p {
            margin: 0;
            color: var(--ce-muted);
            font-size: .8rem;
        }

        .categories-edit-switch {
            display: flex;
            align-items: center;
            gap: 9px;
            margin: 0;
        }

        .categories-edit-switch .form-check-input {
            width: 2.6em;
            height: 1.35em;
            margin: 0;
            cursor: pointer;
            background-color: #aab4c3;
            border-color: #aab4c3;
        }

        .categories-edit-switch .form-check-input:checked {
            background-color: var(--ce-blue);
            border-color: var(--ce-blue);
        }

        .categories-edit-switch .form-check-label {
            color: var(--ce-text);
            font-size: .85rem;
            font-weight: 700;
            cursor: pointer;
        }

        /* FOOTER */

        .categories-edit-card-footer {
            display: flex;
            justify-content: flex-end;
            flex-wrap: wrap;
            gap: 10px;
            padding: 20px 26px;
            border-top: 1px solid var(--ce-border);
            background: var(--ce-soft);
        }

        /* =====================================================
       DARK
    ===================================================== */

        html[data-app-theme="dark"] .categories-edit-page {
            --ce-text: #e7edf7;
            --ce-muted: #a1aec2;
            --ce-border: #2a3b54;
            --ce-card: #17263d;
            --ce-soft: #1d304b;
            --ce-blue: #79aaff;
            --ce-blue-light: #203b64;
            --ce-input: #122138;
        }

        html[data-app-theme="dark"] .categories-edit-hero {
            background: linear-gradient(120deg, #0b1933, #142e56, #1d4b85);
        }

        html[data-app-theme="dark"] .categories-edit-alert {
            color: #ffb8bd;
            background: #3a202b;
            border-color: #673442;
        }

        /* =====================================================
       ULTRA PRO
    ===================================================== */

        html[data-app-theme="ultra-pro"] .categories-edit-page {
            --ce-text: #17243a;
            --ce-muted: #718096;
            --ce-border: #dce5f2;
            --ce-card: #ffffff;
            --ce-soft: #f2f6fc;
            --ce-blue: #3478f6;
            --ce-blue-light: #eaf1ff;
            --ce-input: #ffffff;
        }

        html[data-app-theme="ultra-pro"] .categories-edit-hero {
            background: linear-gradient(120deg, #08172f, #102c55, #1b4b8c);
            box-shadow: 0 15px 35px rgba(10, 30, 65, .2);
        }

        /* =====================================================
       EMERALD
    ===================================================== */

        html[data-app-theme="emerald"] .categories-edit-page {
            --ce-text: #173d32;
            --ce-muted: #66877b;
            --ce-border: #d5ebe1;
            --ce-card: #ffffff;
            --ce-soft: #f0faf5;
            --ce-blue: #0d936c;
            --ce-blue-light: #e4f7ef;
            --ce-input: #ffffff;
        }

        html[data-app-theme="emerald"] .categories-edit-hero {
            background: linear-gradient(120deg, #073c32, #0b6650, #15936d);
        }

        html[data-app-theme="emerald"] .categories-edit-btn-primary {
            color: #073c32;
            background: linear-gradient(135deg, #b9f0d5, #70d6aa);
        }

        /* =====================================================
       WARM / CREME PRESTIGE
    ===================================================== */

        html[data-app-theme="warm"] .categories-edit-page {
            --ce-text: #443626;
            --ce-muted: #8a7965;
            --ce-border: #e9ddc9;
            --ce-card: #fffdf8;
            --ce-soft: #f8f1e5;
            --ce-blue: #946a2c;
            --ce-blue-light: #f7edda;
            --ce-input: #fffdf8;
        }

        html[data-app-theme="warm"] .categories-edit-hero {
            background: linear-gradient(120deg, #392b20, #665037, #947344);
        }

        html[data-app-theme="warm"] .categories-edit-btn-primary {
            color: #443626;
            background: linear-gradient(135deg, #f6dfaa, #dfbd79);
        }

        /* =====================================================
       RESPONSIVE
    ===================================================== */

        @media (max-width: 768px) {
            .categories-edit-page {
                padding: 14px;
            }

            .categories-edit-hero {
                padding: 26px 22px;
            }

            .categories-edit-card-header,
            .categories-edit-card-body {
                padding: 20px;
            }

            .categories-edit-card-footer {
                padding: 18px 20px;
            }
        }

        @media (max-width: 520px) {
            .categories-edit-page {
                padding: 10px;
            }

            .categories-edit-hero {
                padding: 23px 18px;
                border-radius: 17px;
            }

            .categories-edit-hero h1 {
                font-size: 1.4rem;
            }

            .categories-edit-card-header,
            .categories-edit-card-body {
                padding: 17px;
            }

            .categories-edit-card-footer {
                padding: 16px;
                flex-direction: column-reverse;
            }

            .categories-edit-card-footer .categories-edit-btn {
                width: 100%;
            }

            .categories-edit-status {
                align-items: flex-start;
                flex-direction: column;
            }

            .categories-edit-switch {
                padding-left: 0;
            }
        }
    </style>
@endsection
