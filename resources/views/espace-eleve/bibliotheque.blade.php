@extends('layouts.app')

@section('content')
    <div class="eleve-bibliotheque-page">
        <div class="container-fluid py-4">

            {{-- EN-TÊTE --}}
            <div class="bibliotheque-hero mb-4">
                <div class="bibliotheque-hero-content">
                    <div class="bibliotheque-hero-icon">
                        <i class="bi bi-book-half"></i>
                    </div>
                    <div>
                        <span class="bibliotheque-eyebrow">ESPACE ÉLÈVE</span>
                        <h2>Catalogue de la bibliothèque</h2>
                        <p>Explorez les livres et manuels proposés par votre établissement.</p>
                    </div>
                </div>

                <div class="bibliotheque-hero-decoration">
                    <i class="bi bi-journal-bookmark-fill"></i>
                </div>
            </div>

            {{-- FILTRES --}}
            <div class="bibliotheque-panel mb-4">
                <div class="bibliotheque-panel-header">
                    <div class="bibliotheque-section-icon">
                        <i class="bi bi-sliders"></i>
                    </div>
                    <div>
                        <h5>Rechercher un ouvrage</h5>
                        <p>Affinez votre recherche grâce aux filtres ci-dessous.</p>
                    </div>
                </div>

                <div class="bibliotheque-panel-body">
                    <form method="GET" action="{{ route('eleve.bibliotheque') }}" class="row g-3 align-items-end">

                        <div class="col-12 col-md-6 col-xl-4">
                            <label class="bibliotheque-label">Recherche</label>
                            <div class="bibliotheque-input-icon">
                                <i class="bi bi-search"></i>
                                <input type="search" name="recherche" class="form-control"
                                    value="{{ request('recherche') }}" placeholder="Titre, auteur, matière, ISBN...">
                            </div>
                        </div>

                        <div class="col-6 col-md-3 col-xl-2">
                            <label class="bibliotheque-label">Langue</label>
                            <select name="langue" class="form-select">
                                <option value="">Toutes</option>
                                @foreach (['Malagasy', 'Français', 'Anglais', 'Autre'] as $langue)
                                    <option value="{{ $langue }}" @selected(request('langue') === $langue)>
                                        {{ $langue }}
                                    </option>
                                @endforeach
                            </select>
                        </div>

                        <div class="col-6 col-md-3 col-xl-2">
                            <label class="bibliotheque-label">Niveau</label>
                            <select name="niveau" class="form-select">
                                <option value="">Tous</option>
                                @foreach (['6e', '5e', '4e', '3e', 'Seconde', 'Première', 'Terminale', 'Collège', 'Lycée'] as $niveau)
                                    <option value="{{ $niveau }}" @selected(request('niveau') === $niveau)>
                                        {{ $niveau }}
                                    </option>
                                @endforeach
                            </select>
                        </div>

                        <div class="col-6 col-md-3 col-xl-2">
                            <label class="bibliotheque-label">Matière</label>
                            <select name="matiere" class="form-select">
                                <option value="">Toutes</option>
                                @foreach (['Mathématiques', 'Histoire-Géographie', 'Physique-Chimie', 'SVT', 'Français', 'Malagasy', 'Anglais', 'Informatique', 'Philosophie', 'Autre'] as $matiere)
                                    <option value="{{ $matiere }}" @selected(request('matiere') === $matiere)>
                                        {{ $matiere }}
                                    </option>
                                @endforeach
                            </select>
                        </div>

                        <div class="col-6 col-md-3 col-xl-2">
                            <label class="bibliotheque-label">Type</label>
                            <select name="type_ouvrage" class="form-select">
                                <option value="">Tous</option>
                                @foreach (['Roman', 'Nouvelle', 'Poésie', 'Théâtre', 'Manuel scolaire', 'Dictionnaire', 'Encyclopédie', 'Autre'] as $type)
                                    <option value="{{ $type }}" @selected(request('type_ouvrage') === $type)>
                                        {{ $type }}
                                    </option>
                                @endforeach
                            </select>
                        </div>

                        <div class="col-12 d-flex flex-wrap gap-2 mt-3">
                            <button type="submit" class="btn bibliotheque-btn-primary">
                                <i class="bi bi-search me-2"></i>Rechercher
                            </button>

                            <a href="{{ route('eleve.bibliotheque') }}" class="btn bibliotheque-btn-light">
                                <i class="bi bi-arrow-counterclockwise me-2"></i>Réinitialiser
                            </a>

                            <a href="{{ route('eleve.bibliotheque.emprunts') }}"
                                class="btn bibliotheque-btn-outline ms-md-auto">
                                <i class="bi bi-journal-arrow-up me-2"></i>Mes emprunts
                            </a>
                        </div>
                    </form>
                </div>
            </div>

            {{-- CATALOGUE --}}
            <div class="bibliotheque-catalogue-heading mb-3">
                <div>
                    <span class="bibliotheque-eyebrow-small">DÉCOUVERTE</span>
                    <h4>Les ouvrages disponibles dans le catalogue</h4>
                </div>
                <div class="bibliotheque-catalogue-icon">
                    <i class="bi bi-collection"></i>
                </div>
            </div>

            <div class="row g-3">
                @forelse($livres as $livre)
                    <div class="col-12 col-md-6 col-xl-4">
                        <div class="bibliotheque-book-card h-100">

                            <div class="bibliotheque-book-top">
                                <span class="bibliotheque-category">
                                    <i class="bi bi-bookmark-fill me-1"></i>
                                    {{ $livre->categorie->nom ?? 'Général' }}
                                </span>

                                @if ($livre->quantite_totale == 0)
                                    <span class="bibliotheque-status status-reference">
                                        <i class="bi bi-journal-text"></i>
                                        Référence catalogue
                                    </span>
                                @elseif($livre->quantite_disponible > 0)
                                    <span class="bibliotheque-status status-available">
                                        <i class="bi bi-check-circle-fill"></i>
                                        Disponible
                                    </span>
                                @else
                                    <span class="bibliotheque-status status-unavailable">
                                        <i class="bi bi-clock-history"></i>
                                        Indisponible
                                    </span>
                                @endif
                            </div>

                            <div class="bibliotheque-book-main">
                                <div class="bibliotheque-book-icon">
                                    <i class="bi bi-book-half"></i>
                                </div>

                                <h5 class="bibliotheque-book-title">{{ $livre->titre }}</h5>

                                <p class="bibliotheque-book-author">
                                    <i class="bi bi-person-circle me-2"></i>
                                    {{ $livre->auteur }}
                                </p>
                            </div>

                            <div class="bibliotheque-book-details">
                                @if ($livre->langue)
                                    <div class="bibliotheque-detail">
                                        <i class="bi bi-translate"></i>
                                        <span><strong>Langue</strong>{{ $livre->langue }}</span>
                                    </div>
                                @endif

                                @if ($livre->matiere)
                                    <div class="bibliotheque-detail">
                                        <i class="bi bi-journal-text"></i>
                                        <span><strong>Matière</strong>{{ $livre->matiere }}</span>
                                    </div>
                                @endif

                                @if ($livre->niveau)
                                    <div class="bibliotheque-detail">
                                        <i class="bi bi-mortarboard"></i>
                                        <span><strong>Niveau</strong>{{ $livre->niveau }}</span>
                                    </div>
                                @endif

                                @if ($livre->type_ouvrage)
                                    <div class="bibliotheque-detail">
                                        <i class="bi bi-bookmark"></i>
                                        <span><strong>Type</strong>{{ $livre->type_ouvrage }}</span>
                                    </div>
                                @endif
                            </div>

                            @if ($livre->editeur || $livre->annee_publication)
                                <div class="bibliotheque-publication">
                                    @if ($livre->editeur)
                                        <span><i class="bi bi-building me-1"></i>{{ $livre->editeur }}</span>
                                    @endif

                                    @if ($livre->annee_publication)
                                        <span><i class="bi bi-calendar3 me-1"></i>{{ $livre->annee_publication }}</span>
                                    @endif
                                </div>
                            @endif

                            <div class="bibliotheque-stock">
                                <div>
                                    <i class="bi bi-stack me-2"></i>
                                    <span>Exemplaires disponibles</span>
                                </div>
                                <strong>{{ $livre->quantite_disponible }}</strong>
                            </div>

                            @if ($livre->fichier_pdf && $livre->lecture_en_ligne)
                                <div class="bibliotheque-book-action">
                                    <a href="{{ route('eleve.bibliotheque.lecture', $livre) }}"
                                        class="btn bibliotheque-read-btn" target="_blank" rel="noopener">
                                        <i class="bi bi-book-half me-2"></i>
                                        Lire le livre
                                        <i class="bi bi-arrow-up-right ms-auto"></i>
                                    </a>

                                    @if ($livre->nombre_pages)
                                        <small>
                                            <i class="bi bi-file-earmark-text me-1"></i>
                                            {{ $livre->nombre_pages }} pages
                                        </small>
                                    @endif
                                </div>
                            @endif

                        </div>
                    </div>
                @empty
                    <div class="col-12">
                        <div class="bibliotheque-empty">
                            <div class="bibliotheque-empty-icon">
                                <i class="bi bi-search"></i>
                            </div>
                            <h5>Aucun ouvrage trouvé</h5>
                            <p>Aucun livre ne correspond à votre recherche.</p>
                            <a href="{{ route('eleve.bibliotheque') }}" class="btn bibliotheque-btn-primary">
                                <i class="bi bi-arrow-counterclockwise me-2"></i>
                                Voir tout le catalogue
                            </a>
                        </div>
                    </div>
                @endforelse
            </div>

            {{-- PAGINATION --}}
            @if ($livres->hasPages())
                <div class="bibliotheque-pagination mt-4">
                    {{ $livres->links() }}
                </div>
            @endif

        </div>
    </div>

    <style>
        .eleve-bibliotheque-page {
            --eb-primary: #2563eb;
            --eb-primary-dark: #1746a2;
            --eb-gold: #e8b94f;
            --eb-navy: #0b1933;
            --eb-text: #17243b;
            --eb-muted: #718096;
            --eb-border: #e7edf5;
            --eb-card: #ffffff;
            --eb-soft: #f5f8fd;
            --eb-input: #ffffff;
            --eb-shadow: 0 8px 28px rgba(15, 35, 70, .07);
            color: var(--eb-text);
        }

        .eleve-bibliotheque-page .bibliotheque-hero {
            position: relative;
            overflow: hidden;
            padding: 30px 34px;
            border-radius: 22px;
            color: #fff;
            background: linear-gradient(115deg, #0b1933 0%, #123b79 65%, #2563eb 100%);
            box-shadow: 0 12px 30px rgba(11, 25, 51, .16);
        }

        .eleve-bibliotheque-page .bibliotheque-hero-content {
            position: relative;
            z-index: 2;
            display: flex;
            align-items: center;
            gap: 20px;
        }

        .eleve-bibliotheque-page .bibliotheque-hero-icon {
            width: 66px;
            height: 66px;
            flex-shrink: 0;
            display: flex;
            align-items: center;
            justify-content: center;
            color: #f6d37d;
            font-size: 29px;
            border: 1px solid rgba(255, 255, 255, .2);
            border-radius: 19px;
            background: rgba(255, 255, 255, .12);
        }

        .eleve-bibliotheque-page .bibliotheque-eyebrow {
            display: block;
            margin-bottom: 6px;
            color: #f6d37d;
            font-size: 10px;
            font-weight: 800;
            letter-spacing: 2px;
        }

        .eleve-bibliotheque-page .bibliotheque-hero h2 {
            margin: 0 0 7px;
            color: #fff;
            font-size: clamp(22px, 3vw, 29px);
            font-weight: 800;
        }

        .eleve-bibliotheque-page .bibliotheque-hero p {
            margin: 0;
            color: rgba(255, 255, 255, .77);
            font-size: 13px;
        }

        .eleve-bibliotheque-page .bibliotheque-hero-decoration {
            position: absolute;
            right: 35px;
            top: 50%;
            transform: translateY(-50%) rotate(-13deg);
            color: rgba(255, 255, 255, .075);
            font-size: 125px;
        }

        .eleve-bibliotheque-page .bibliotheque-panel,
        .eleve-bibliotheque-page .bibliotheque-book-card,
        .eleve-bibliotheque-page .bibliotheque-empty {
            background: var(--eb-card);
            border: 1px solid var(--eb-border);
            border-radius: 19px;
            box-shadow: var(--eb-shadow);
        }

        .eleve-bibliotheque-page .bibliotheque-panel-header {
            display: flex;
            align-items: center;
            gap: 13px;
            padding: 20px 23px;
            border-bottom: 1px solid var(--eb-border);
        }

        .eleve-bibliotheque-page .bibliotheque-section-icon {
            width: 43px;
            height: 43px;
            display: flex;
            align-items: center;
            justify-content: center;
            border-radius: 13px;
            color: var(--eb-primary);
            background: rgba(37, 99, 235, .09);
            font-size: 19px;
        }

        .eleve-bibliotheque-page .bibliotheque-panel-header h5 {
            margin: 0 0 4px;
            color: var(--eb-text);
            font-size: 15px;
            font-weight: 800;
        }

        .eleve-bibliotheque-page .bibliotheque-panel-header p {
            margin: 0;
            color: var(--eb-muted);
            font-size: 12px;
        }

        .eleve-bibliotheque-page .bibliotheque-panel-body {
            padding: 22px 23px;
        }

        .eleve-bibliotheque-page .bibliotheque-label {
            display: block;
            margin-bottom: 7px;
            color: var(--eb-text);
            font-size: 12px;
            font-weight: 700;
        }

        .eleve-bibliotheque-page .form-control,
        .eleve-bibliotheque-page .form-select {
            min-height: 43px;
            color: var(--eb-text);
            background-color: var(--eb-input);
            border: 1px solid var(--eb-border);
            border-radius: 10px;
            font-size: 12px;
            box-shadow: none;
        }

        .eleve-bibliotheque-page .form-control:focus,
        .eleve-bibliotheque-page .form-select:focus {
            border-color: var(--eb-primary);
            box-shadow: 0 0 0 3px rgba(37, 99, 235, .11);
        }

        .eleve-bibliotheque-page .form-control::placeholder {
            color: var(--eb-muted);
            opacity: .75;
        }

        .eleve-bibliotheque-page .bibliotheque-input-icon {
            position: relative;
        }

        .eleve-bibliotheque-page .bibliotheque-input-icon>i {
            position: absolute;
            z-index: 2;
            top: 50%;
            left: 13px;
            transform: translateY(-50%);
            color: var(--eb-muted);
        }

        .eleve-bibliotheque-page .bibliotheque-input-icon input {
            padding-left: 38px;
        }

        .eleve-bibliotheque-page .bibliotheque-btn-primary,
        .eleve-bibliotheque-page .bibliotheque-btn-light,
        .eleve-bibliotheque-page .bibliotheque-btn-outline {
            min-height: 41px;
            padding: 10px 16px;
            border-radius: 10px;
            font-size: 12px;
            font-weight: 700;
            transition: .2s ease;
        }

        .eleve-bibliotheque-page .bibliotheque-btn-primary {
            color: #fff;
            background: linear-gradient(135deg, #2563eb, #1746a2);
            border: 0;
        }

        .eleve-bibliotheque-page .bibliotheque-btn-primary:hover {
            color: #fff;
            transform: translateY(-2px);
            box-shadow: 0 6px 15px rgba(37, 99, 235, .22);
        }

        .eleve-bibliotheque-page .bibliotheque-btn-light {
            color: var(--eb-text);
            background: var(--eb-soft);
            border: 1px solid var(--eb-border);
        }

        .eleve-bibliotheque-page .bibliotheque-btn-outline {
            color: var(--eb-primary);
            background: transparent;
            border: 1px solid var(--eb-primary);
        }

        .eleve-bibliotheque-page .bibliotheque-btn-light:hover,
        .eleve-bibliotheque-page .bibliotheque-btn-outline:hover {
            color: #fff;
            background: var(--eb-primary);
            border-color: var(--eb-primary);
        }

        .eleve-bibliotheque-page .bibliotheque-catalogue-heading {
            display: flex;
            align-items: center;
            justify-content: space-between;
        }

        .eleve-bibliotheque-page .bibliotheque-eyebrow-small {
            display: block;
            margin-bottom: 4px;
            color: var(--eb-primary);
            font-size: 9px;
            font-weight: 800;
            letter-spacing: 1.7px;
        }

        .eleve-bibliotheque-page .bibliotheque-catalogue-heading h4 {
            margin: 0;
            color: var(--eb-text);
            font-size: 17px;
            font-weight: 800;
        }

        .eleve-bibliotheque-page .bibliotheque-catalogue-icon {
            width: 39px;
            height: 39px;
            display: flex;
            align-items: center;
            justify-content: center;
            border-radius: 12px;
            color: var(--eb-primary);
            background: var(--eb-soft);
            font-size: 18px;
        }

        .eleve-bibliotheque-page .bibliotheque-book-card {
            display: flex;
            flex-direction: column;
            padding: 20px;
            transition: transform .22s ease, box-shadow .22s ease, border-color .22s ease;
        }

        .eleve-bibliotheque-page .bibliotheque-book-card:hover {
            transform: translateY(-4px);
            border-color: rgba(37, 99, 235, .3);
            box-shadow: 0 15px 35px rgba(15, 35, 70, .12);
        }

        .eleve-bibliotheque-page .bibliotheque-book-top {
            display: flex;
            align-items: flex-start;
            justify-content: space-between;
            flex-wrap: wrap;
            gap: 8px;
            min-height: 27px;
        }

        .eleve-bibliotheque-page .bibliotheque-category {
            padding: 6px 10px;
            color: #2456b2;
            background: rgba(37, 99, 235, .09);
            border-radius: 7px;
            font-size: 10px;
            font-weight: 800;
        }

        .eleve-bibliotheque-page .bibliotheque-status {
            display: inline-flex;
            align-items: center;
            gap: 5px;
            padding: 6px 9px;
            border-radius: 7px;
            font-size: 9px;
            font-weight: 800;
        }

        .eleve-bibliotheque-page .status-reference {
            color: #2563a8;
            background: #eaf3ff;
        }

        .eleve-bibliotheque-page .status-available {
            color: #16834c;
            background: #e6f7ee;
        }

        .eleve-bibliotheque-page .status-unavailable {
            color: #687386;
            background: #edf0f4;
        }

        .eleve-bibliotheque-page .bibliotheque-book-main {
            padding: 20px 0 15px;
            border-bottom: 1px solid var(--eb-border);
        }

        .eleve-bibliotheque-page .bibliotheque-book-icon {
            width: 44px;
            height: 44px;
            display: flex;
            align-items: center;
            justify-content: center;
            margin-bottom: 12px;
            border-radius: 13px;
            color: #d5a63e;
            background: linear-gradient(135deg, rgba(232, 185, 79, .2), rgba(232, 185, 79, .07));
            font-size: 21px;
        }

        .eleve-bibliotheque-page .bibliotheque-book-title {
            margin: 0 0 8px;
            color: var(--eb-text);
            font-size: 16px;
            font-weight: 800;
            line-height: 1.45;
            overflow-wrap: anywhere;
        }

        .eleve-bibliotheque-page .bibliotheque-book-author {
            margin: 0;
            color: var(--eb-muted);
            font-size: 12px;
        }

        .eleve-bibliotheque-page .bibliotheque-book-details {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 13px 10px;
            padding: 17px 0;
        }

        .eleve-bibliotheque-page .bibliotheque-detail {
            display: flex;
            align-items: flex-start;
            gap: 9px;
            min-width: 0;
        }

        .eleve-bibliotheque-page .bibliotheque-detail>i {
            flex-shrink: 0;
            margin-top: 2px;
            color: var(--eb-primary);
            font-size: 14px;
        }

        .eleve-bibliotheque-page .bibliotheque-detail span {
            display: flex;
            flex-direction: column;
            min-width: 0;
            color: var(--eb-text);
            font-size: 11px;
            overflow-wrap: anywhere;
        }

        .eleve-bibliotheque-page .bibliotheque-detail strong {
            margin-bottom: 3px;
            color: var(--eb-muted);
            font-size: 9px;
            font-weight: 700;
            text-transform: uppercase;
            letter-spacing: .4px;
        }

        .eleve-bibliotheque-page .bibliotheque-publication {
            display: flex;
            flex-wrap: wrap;
            gap: 8px 15px;
            padding: 11px 0;
            border-top: 1px dashed var(--eb-border);
            color: var(--eb-muted);
            font-size: 10px;
        }

        .eleve-bibliotheque-page .bibliotheque-stock {
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 10px;
            margin-top: auto;
            padding: 13px 14px;
            border: 1px solid var(--eb-border);
            border-radius: 10px;
            background: var(--eb-soft);
            color: var(--eb-muted);
            font-size: 11px;
        }

        .eleve-bibliotheque-page .bibliotheque-stock strong {
            color: var(--eb-primary);
            font-size: 17px;
            font-weight: 800;
        }

        .eleve-bibliotheque-page .bibliotheque-book-action {
            margin-top: 14px;
        }

        .eleve-bibliotheque-page .bibliotheque-read-btn {
            display: flex;
            align-items: center;
            width: 100%;
            min-height: 43px;
            padding: 10px 13px;
            color: #fff;
            background: linear-gradient(110deg, #2563eb, #1746a2);
            border: 0;
            border-radius: 10px;
            font-size: 12px;
            font-weight: 700;
            transition: .2s ease;
        }

        .eleve-bibliotheque-page .bibliotheque-read-btn:hover {
            color: #fff;
            transform: translateY(-2px);
            box-shadow: 0 6px 14px rgba(37, 99, 235, .2);
        }

        .eleve-bibliotheque-page .bibliotheque-book-action small {
            display: block;
            margin-top: 9px;
            color: var(--eb-muted);
            text-align: center;
            font-size: 10px;
        }

        .eleve-bibliotheque-page .bibliotheque-empty {
            padding: 55px 20px;
            text-align: center;
        }

        .eleve-bibliotheque-page .bibliotheque-empty-icon {
            width: 65px;
            height: 65px;
            display: flex;
            align-items: center;
            justify-content: center;
            margin: 0 auto 16px;
            border-radius: 20px;
            color: var(--eb-primary);
            background: var(--eb-soft);
            font-size: 27px;
        }

        .eleve-bibliotheque-page .bibliotheque-empty h5 {
            margin-bottom: 7px;
            color: var(--eb-text);
            font-size: 16px;
            font-weight: 800;
        }

        .eleve-bibliotheque-page .bibliotheque-empty p {
            margin-bottom: 18px;
            color: var(--eb-muted);
            font-size: 12px;
        }

        .eleve-bibliotheque-page .bibliotheque-pagination {
            display: flex;
            justify-content: center;
        }

        .eleve-bibliotheque-page .bibliotheque-pagination nav {
            max-width: 100%;
        }

        /* THÈME SOMBRE */
        html[data-app-theme="dark"] .eleve-bibliotheque-page {
            --eb-text: #edf3ff;
            --eb-muted: #a7b5ca;
            --eb-border: #293b56;
            --eb-card: #14243b;
            --eb-soft: #1b304b;
            --eb-input: #102039;
            --eb-shadow: 0 8px 28px rgba(0, 0, 0, .16);
        }

        html[data-app-theme="dark"] .eleve-bibliotheque-page .bibliotheque-category {
            color: #a9c8ff;
            background: #203d65;
        }

        html[data-app-theme="dark"] .eleve-bibliotheque-page .status-reference {
            color: #acd0ff;
            background: #203c5e;
        }

        html[data-app-theme="dark"] .eleve-bibliotheque-page .status-available {
            color: #8ce0b2;
            background: #174333;
        }

        html[data-app-theme="dark"] .eleve-bibliotheque-page .status-unavailable {
            color: #c1cad8;
            background: #344256;
        }

        /* THÈME ULTRA PRO */
        html[data-app-theme="ultra-pro"] .eleve-bibliotheque-page {
            --eb-text: #e8efff;
            --eb-muted: #a5b4d0;
            --eb-border: #2c3d5a;
            --eb-card: #111e33;
            --eb-soft: #1a2b45;
            --eb-input: #0c192d;
            --eb-shadow: 0 9px 30px rgba(0, 0, 0, .2);
        }

        html[data-app-theme="ultra-pro"] .eleve-bibliotheque-page .bibliotheque-category {
            color: #b7ceff;
            background: #203b65;
        }

        html[data-app-theme="ultra-pro"] .eleve-bibliotheque-page .status-reference {
            color: #b7d7ff;
            background: #203c5e;
        }

        html[data-app-theme="ultra-pro"] .eleve-bibliotheque-page .status-available {
            color: #8ce0b2;
            background: #174333;
        }

        html[data-app-theme="ultra-pro"] .eleve-bibliotheque-page .status-unavailable {
            color: #c1cad8;
            background: #344256;
        }

        /* THÈME ÉMERAUDE */
        html[data-app-theme="emerald"] .eleve-bibliotheque-page {
            --eb-primary: #059669;
            --eb-primary-dark: #047857;
        }

        html[data-app-theme="emerald"] .eleve-bibliotheque-page .bibliotheque-hero {
            background: linear-gradient(115deg, #073b32 0%, #08765a 65%, #10a879 100%);
        }

        html[data-app-theme="emerald"] .eleve-bibliotheque-page .bibliotheque-category {
            color: #047857;
            background: #e3f7ef;
        }

        html[data-app-theme="emerald"] .eleve-bibliotheque-page .bibliotheque-detail>i {
            color: #059669;
        }

        /* THÈME CRÈME PRESTIGE */
        html[data-app-theme="warm"] .eleve-bibliotheque-page {
            --eb-primary: #9b6b25;
            --eb-primary-dark: #79501c;
            --eb-text: #493923;
            --eb-muted: #8c7b62;
            --eb-border: #eadfc9;
            --eb-card: #fffdf8;
            --eb-soft: #f7f0e3;
            --eb-input: #fffdf8;
            --eb-shadow: 0 8px 25px rgba(95, 70, 30, .07);
        }

        html[data-app-theme="warm"] .eleve-bibliotheque-page .bibliotheque-hero {
            background: linear-gradient(115deg, #47351e 0%, #80602f 65%, #b58b46 100%);
        }

        html[data-app-theme="warm"] .eleve-bibliotheque-page .bibliotheque-category {
            color: #87601f;
            background: #f5ead2;
        }

        html[data-app-theme="warm"] .eleve-bibliotheque-page .bibliotheque-detail>i {
            color: #a77b32;
        }

        /* RESPONSIVE */
        @media (max-width: 767.98px) {
            .eleve-bibliotheque-page .bibliotheque-hero {
                padding: 23px 19px;
                border-radius: 17px;
            }

            .eleve-bibliotheque-page .bibliotheque-hero-icon {
                width: 52px;
                height: 52px;
                border-radius: 15px;
                font-size: 23px;
            }

            .eleve-bibliotheque-page .bibliotheque-hero-decoration {
                right: 8px;
                font-size: 85px;
            }

            .eleve-bibliotheque-page .bibliotheque-panel-header,
            .eleve-bibliotheque-page .bibliotheque-panel-body {
                padding: 17px;
            }

            .eleve-bibliotheque-page .bibliotheque-book-card {
                padding: 17px;
            }

            .eleve-bibliotheque-page .bibliotheque-catalogue-heading h4 {
                font-size: 15px;
            }
        }

        @media (max-width: 420px) {
            .eleve-bibliotheque-page .bibliotheque-book-details {
                grid-template-columns: 1fr;
            }

            .eleve-bibliotheque-page .bibliotheque-hero-content {
                gap: 12px;
            }

            .eleve-bibliotheque-page .bibliotheque-hero p {
                font-size: 11px;
            }
        }
    </style>
@endsection
