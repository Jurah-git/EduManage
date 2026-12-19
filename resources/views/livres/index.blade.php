@extends('layouts.app')

@section('content')
    <div class="livres-index-page">

        {{-- EN-TÊTE PRINCIPAL --}}
        <section class="livres-index-hero">
            <div class="livres-hero-decoration livres-hero-decoration-one"></div>
            <div class="livres-hero-decoration livres-hero-decoration-two"></div>

            <div class="livres-hero-content">
                <div class="livres-hero-text">
                    <div class="livres-hero-eyebrow">
                        <i class="bi bi-book-half"></i>
                        ESPACE BIBLIOTHÈQUE
                    </div>

                    <h1>Bibliothèque</h1>
                    <p>
                        Gérez le catalogue, les ouvrages et les exemplaires
                        de votre bibliothèque scolaire.
                    </p>
                </div>

                <div class="livres-hero-actions">
                    @if (auth()->user()->hasRole('Administrateur'))
                    <a href="{{ route('categories-livres.index') }}" class="livres-btn-hero-secondary">
                        <i class="bi bi-tags"></i>
                        <span>Catégories</span>
                    </a>
                    @endif

                    @if (auth()->user()->aPermission('bibliotheque.creer') || auth()->user()->aPermission('bibliotheque.livres_creer'))
                    <a href="{{ route('livres.create') }}" class="livres-btn-hero-primary">
                        <i class="bi bi-plus-lg"></i>
                        <span>Ajouter un livre</span>
                    </a>
                    @endif
                </div>
            </div>
        </section>

        {{-- MESSAGES --}}
        @if (session('success'))
            <div class="alert alert-success alert-dismissible fade show livres-alert" role="alert">
                <i class="bi bi-check-circle-fill me-2"></i>
                {{ session('success') }}
                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Fermer"></button>
            </div>
        @endif

        @if (session('error'))
            <div class="alert alert-danger alert-dismissible fade show livres-alert" role="alert">
                <i class="bi bi-exclamation-triangle-fill me-2"></i>
                {{ session('error') }}
                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Fermer"></button>
            </div>
        @endif

        {{-- CARTES D'INFORMATION --}}
        <div class="livres-overview-grid">
            <div class="livres-overview-card">
                <div class="livres-overview-icon icon-blue">
                    <i class="bi bi-collection"></i>
                </div>
                <div>
                    <div class="livres-overview-label">{{ $totalLivres }} ouvrages</div>
                    <div class="livres-overview-description">Ensemble des ouvrages enregistrés</div>
                </div>
            </div>

            <div class="livres-overview-card">
                <div class="livres-overview-icon icon-gold">
                    <i class="bi bi-funnel"></i>
                </div>
                <div>
                    <div class="livres-overview-label">{{ $totalExemplaires }} exemplaires</div>
                    <div class="livres-overview-description">Stock total</div>
                </div>
            </div>

            <div class="livres-overview-card">
                <div class="livres-overview-icon icon-green">
                    <i class="bi bi-journal-check"></i>
                </div>
                <div>
                    <div class="livres-overview-label">{{ $exemplairesDisponibles }} disponibles</div>
                    <div class="livres-overview-description">Consultez les exemplaires disponibles</div>
                </div>
            </div>
        </div>

        {{-- FILTRES --}}
        <section class="livres-panel livres-filter-panel">
            <div class="livres-panel-heading">
                <div class="livres-heading-left">
                    <div class="livres-heading-icon">
                        <i class="bi bi-sliders"></i>
                    </div>
                    <div>
                        <h2>Recherche et filtres</h2>
                        <p>Affinez votre recherche dans le catalogue.</p>
                    </div>
                </div>

                <span class="livres-filter-label">
                    <i class="bi bi-search me-1"></i>
                    Filtrage
                </span>
            </div>

            <div class="livres-panel-body">
                <form method="GET" action="{{ route('livres.index') }}" class="livres-filter-form">

                    <div class="livres-field livres-field-search">
                        <label for="recherche">
                            <i class="bi bi-search"></i>
                            Recherche
                        </label>
                        <input type="text" id="recherche" name="recherche" class="form-control"
                            value="{{ request('recherche') }}" placeholder="Titre, auteur, ISBN, langue, matière...">
                    </div>

                    <div class="livres-field">
                        <label for="categorie_id">
                            <i class="bi bi-tags"></i>
                            Catégorie
                        </label>
                        <select name="categorie_id" id="categorie_id" class="form-select">
                            <option value="">Toutes les catégories</option>
                            @foreach ($categories as $categorie)
                                <option value="{{ $categorie->id }}" @selected(request('categorie_id') == $categorie->id)>
                                    {{ $categorie->nom }}
                                </option>
                            @endforeach
                        </select>
                    </div>

                    <div class="livres-field">
                        <label for="langue">
                            <i class="bi bi-translate"></i>
                            Langue
                        </label>
                        <select name="langue" id="langue" class="form-select">
                            <option value="">Toutes les langues</option>
                            @foreach (['Malagasy', 'Français', 'Anglais', 'Autre'] as $langue)
                                <option value="{{ $langue }}" @selected(request('langue') === $langue)>
                                    {{ $langue }}
                                </option>
                            @endforeach
                        </select>
                    </div>

                    <div class="livres-field">
                        <label for="niveau">
                            <i class="bi bi-mortarboard"></i>
                            Niveau scolaire
                        </label>
                        <select name="niveau" id="niveau" class="form-select">
                            <option value="">Tous les niveaux</option>
                            @foreach (['6e', '5e', '4e', '3e', 'Seconde', 'Première', 'Terminale', 'Collège', 'Lycée'] as $niveau)
                                <option value="{{ $niveau }}" @selected(request('niveau') === $niveau)>
                                    {{ $niveau }}
                                </option>
                            @endforeach
                        </select>
                    </div>

                    <div class="livres-field">
                        <label for="statut">
                            <i class="bi bi-toggle-on"></i>
                            État
                        </label>
                        <select name="statut" id="statut" class="form-select">
                            <option value="">Tous les états</option>
                            <option value="actif" @selected(request('statut') === 'actif')>Actifs</option>
                            <option value="inactif" @selected(request('statut') === 'inactif')>Désactivés</option>
                        </select>
                    </div>

                    <div class="livres-field">
                        <label for="matiere">
                            <i class="bi bi-book"></i>
                            Matière
                        </label>
                        <select name="matiere" id="matiere" class="form-select">
                            <option value="">Toutes les matières</option>
                            @foreach (['Mathématiques', 'Histoire-Géographie', 'Physique-Chimie', 'SVT', 'Français', 'Malagasy', 'Anglais', 'Informatique', 'Philosophie', 'Autre'] as $matiere)
                                <option value="{{ $matiere }}" @selected(request('matiere') === $matiere)>
                                    {{ $matiere }}
                                </option>
                            @endforeach
                        </select>
                    </div>

                    <div class="livres-field">
                        <label for="type_ouvrage">
                            <i class="bi bi-journal-bookmark"></i>
                            Type d'ouvrage
                        </label>
                        <select name="type_ouvrage" id="type_ouvrage" class="form-select">
                            <option value="">Tous les types</option>
                            @foreach (['Roman', 'Nouvelle', 'Poésie', 'Théâtre', 'Manuel scolaire', 'Dictionnaire', 'Encyclopédie', 'Autre'] as $type)
                                <option value="{{ $type }}" @selected(request('type_ouvrage') === $type)>
                                    {{ $type }}
                                </option>
                            @endforeach
                        </select>
                    </div>

                    <div class="livres-filter-actions">
                        <button type="submit" class="livres-btn-search">
                            <i class="bi bi-search"></i>
                            Rechercher
                        </button>

                        <a href="{{ route('livres.index') }}" class="livres-btn-reset"
                            title="Réinitialiser les filtres">
                            <i class="bi bi-arrow-counterclockwise"></i>
                            <span>Réinitialiser</span>
                        </a>
                    </div>

                </form>
            </div>
        </section>

        {{-- CATALOGUE --}}
        <section class="livres-panel livres-catalogue-panel">

            <div class="livres-panel-heading livres-catalogue-heading">
                <div class="livres-heading-left">
                    <div class="livres-heading-icon">
                        <i class="bi bi-collection-fill"></i>
                    </div>
                    <div>
                        <h2>Catalogue des livres</h2>
                        <p>Liste des ouvrages correspondant à votre recherche.</p>
                    </div>
                </div>

                <div class="livres-total-badge">
                    <i class="bi bi-book-half"></i>
                    {{ $livres->total() }} livre(s)
                </div>
            </div>

            <div class="livres-table-container">
                <div class="table-responsive">
                    <table class="table livres-table align-middle mb-0">
                        <thead>
                            <tr>
                                <th class="livres-col-book">Livre</th>
                                <th>Classification</th>
                                <th>Catégorie</th>
                                <th>ISBN</th>
                                <th>Disponibilité</th>
                                <th>État</th>
                                <th class="text-end livres-col-actions">Actions</th>
                            </tr>
                        </thead>

                        <tbody>
                            @forelse($livres as $livre)
                                <tr>
                                    {{-- LIVRE --}}
                                    <td class="livres-book-cell">
                                        <div class="livres-book-icon">
                                            <i class="bi bi-book"></i>
                                        </div>
                                        <div class="livres-book-info">
                                            <div class="livres-book-title">{{ $livre->titre }}</div>
                                            <div class="livres-book-author">
                                                <i class="bi bi-person me-1"></i>
                                                {{ $livre->auteur }}
                                            </div>
                                        </div>
                                    </td>

                                    {{-- CLASSIFICATION --}}
                                    <td>
                                        <div class="livres-classification-main">
                                            {{ $livre->matiere ?: '—' }}
                                        </div>
                                        <div class="livres-classification-detail">
                                            {{ $livre->langue ?: 'Langue non précisée' }}
                                            <span class="livres-dot">·</span>
                                            {{ $livre->niveau ?: 'Tous niveaux' }}
                                        </div>
                                        @if ($livre->type_ouvrage)
                                            <span class="livres-type-tag">{{ $livre->type_ouvrage }}</span>
                                        @endif
                                    </td>

                                    {{-- CATÉGORIE --}}
                                    <td>
                                        <span class="livres-category">
                                            <i class="bi bi-tag"></i>
                                            {{ $livre->categorie->nom ?? 'Non classé' }}
                                        </span>
                                    </td>

                                    {{-- ISBN --}}
                                    <td>
                                        <span class="livres-isbn">
                                            {{ $livre->isbn ?: '—' }}
                                        </span>
                                    </td>

                                    {{-- DISPONIBILITÉ --}}
                                    <td>
                                        <div class="livres-stock">
                                            <span class="livres-stock-available">
                                                {{ $livre->quantite_disponible }}
                                            </span>
                                            <span class="livres-stock-separator">/</span>
                                            <span class="livres-stock-total">
                                                {{ $livre->quantite_totale }}
                                            </span>
                                        </div>
                                        <div class="livres-stock-caption">Exemplaires disponibles</div>
                                    </td>

                                    {{-- ÉTAT --}}
                                    <td>
                                        @if ($livre->actif)
                                            <span class="livres-status status-active">
                                                <span class="livres-status-dot"></span>
                                                Actif
                                            </span>
                                        @else
                                            <span class="livres-status status-inactive">
                                                <span class="livres-status-dot"></span>
                                                Désactivé
                                            </span>
                                        @endif
                                    </td>

                                    {{-- ACTIONS --}}
                                    <td class="text-end livres-actions-cell">
                                        <div class="livres-action-group">

                                            <a href="{{ route('livres.show', $livre) }}"
                                                class="livres-action-btn action-view" title="Consulter les détails"
                                                aria-label="Consulter les détails">
                                                <i class="bi bi-eye"></i>
                                            </a>

                                            @if (auth()->user()->aPermission('bibliotheque.modifier') || auth()->user()->aPermission('bibliotheque.livres_modifier'))
                                            <a href="{{ route('livres.edit', $livre) }}"
                                                class="livres-action-btn action-edit" title="Modifier le livre"
                                                aria-label="Modifier le livre">
                                                <i class="bi bi-pencil-square"></i>
                                            </a>
                                            @endif

                                            @if (auth()->user()->aPermission('bibliotheque.supprimer') || auth()->user()->aPermission('bibliotheque.livres_supprimer'))
                                            <form method="POST" action="{{ route('livres.destroy', $livre) }}"
                                                onsubmit="return confirm('Confirmer la suppression de ce livre ?')">
                                                @csrf
                                                @method('DELETE')

                                                <button type="submit" class="livres-action-btn action-delete"
                                                    title="Supprimer le livre" aria-label="Supprimer le livre">
                                                    <i class="bi bi-trash3"></i>
                                                </button>
                                            </form>
                                            @endif

                                        </div>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="7" class="livres-empty-cell">
                                        <div class="livres-empty-state">
                                            <div class="livres-empty-icon">
                                                <i class="bi bi-journal-x"></i>
                                            </div>
                                            <h3>Aucun livre trouvé</h3>
                                            <p>
                                                Aucun ouvrage ne correspond aux critères sélectionnés.
                                            </p>
                                            <a href="{{ route('livres.index') }}" class="livres-empty-link">
                                                <i class="bi bi-arrow-counterclockwise me-1"></i>
                                                Réinitialiser les filtres
                                            </a>
                                        </div>
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>

            {{-- PAGINATION --}}
            @if ($livres->hasPages())
                <div class="livres-pagination">
                    <div class="livres-pagination-info">
                        Affichage de
                        <strong>{{ $livres->firstItem() }}</strong>
                        à
                        <strong>{{ $livres->lastItem() }}</strong>
                        sur
                        <strong>{{ $livres->total() }}</strong>
                        livre(s)
                    </div>

                    <div>
                        {{ $livres->withQueryString()->links() }}
                    </div>
                </div>
            @endif

        </section>

    </div>

    <style>
        /* =========================================================
       LIVRES - PAGE INDEX
       Style premium EduManage
    ========================================================= */

        .livres-index-page {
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

        .livres-index-hero {
            position: relative;
            overflow: hidden;
            padding: 34px 38px;
            margin-bottom: 25px;
            border-radius: 22px;
            background: linear-gradient(115deg, #0b1933 0%, #142e56 58%, #1d4b85 100%);
            color: #fff;
            box-shadow: 0 12px 30px rgba(11, 25, 51, .16);
        }

        .livres-hero-content {
            position: relative;
            z-index: 2;
            display: flex;
            align-items: center;
            justify-content: space-between;
            flex-wrap: wrap;
            gap: 25px;
        }

        .livres-hero-decoration {
            position: absolute;
            border-radius: 50%;
            pointer-events: none;
            border: 1px solid rgba(255, 255, 255, .08);
        }

        .livres-hero-decoration-one {
            width: 280px;
            height: 280px;
            right: 12%;
            top: -170px;
            box-shadow: 0 0 0 35px rgba(255, 255, 255, .025),
                0 0 0 70px rgba(255, 255, 255, .02);
        }

        .livres-hero-decoration-two {
            width: 170px;
            height: 170px;
            right: -45px;
            bottom: -105px;
            background: rgba(242, 204, 112, .07);
        }

        .livres-hero-eyebrow {
            display: inline-flex;
            align-items: center;
            gap: 9px;
            color: var(--li-gold);
            font-size: .72rem;
            font-weight: 800;
            letter-spacing: 1.7px;
            margin-bottom: 12px;
        }

        .livres-hero-eyebrow i {
            font-size: 1rem;
        }

        .livres-hero-text h1 {
            color: #fff;
            font-size: clamp(1.65rem, 3vw, 2.15rem);
            font-weight: 800;
            letter-spacing: -.6px;
            margin: 0 0 9px;
        }

        .livres-hero-text p {
            color: rgba(255, 255, 255, .75);
            margin: 0;
            font-size: .94rem;
            max-width: 600px;
        }

        .livres-hero-actions {
            display: flex;
            align-items: center;
            flex-wrap: wrap;
            gap: 11px;
        }

        .livres-btn-hero-primary,
        .livres-btn-hero-secondary {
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
        }

        .livres-btn-hero-primary {
            color: #17243b;
            background: linear-gradient(135deg, #ffe39a, #f2cc70);
            box-shadow: 0 5px 14px rgba(0, 0, 0, .12);
        }

        .livres-btn-hero-primary:hover {
            color: #17243b;
            transform: translateY(-2px);
            box-shadow: 0 8px 18px rgba(0, 0, 0, .18);
        }

        .livres-btn-hero-secondary {
            color: #fff;
            background: rgba(255, 255, 255, .09);
            border: 1px solid rgba(255, 255, 255, .23);
        }

        .livres-btn-hero-secondary:hover {
            color: #fff;
            background: rgba(255, 255, 255, .17);
            transform: translateY(-2px);
        }

        /* ALERTES */

        .livres-alert {
            border: 0;
            border-radius: 13px;
            padding: 15px 18px;
            margin-bottom: 20px;
            box-shadow: 0 4px 15px rgba(0, 0, 0, .04);
        }

        /* CARTES D'APERÇU */

        .livres-overview-grid {
            display: grid;
            grid-template-columns: repeat(3, minmax(0, 1fr));
            gap: 16px;
            margin-bottom: 23px;
        }

        .livres-overview-card {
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

        .livres-overview-card:hover {
            transform: translateY(-3px);
            box-shadow: 0 9px 22px rgba(20, 40, 75, .07);
        }

        .livres-overview-icon {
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

        .livres-overview-label {
            font-weight: 800;
            font-size: .94rem;
            color: var(--li-text);
            margin-bottom: 4px;
        }

        .livres-overview-description {
            color: var(--li-muted);
            font-size: .78rem;
        }

        /* PANNEAUX */

        .livres-panel {
            background: var(--li-card);
            border: 1px solid var(--li-border);
            border-radius: 18px;
            box-shadow: 0 5px 20px rgba(20, 40, 75, .045);
            overflow: hidden;
            margin-bottom: 23px;
        }

        .livres-panel-heading {
            display: flex;
            align-items: center;
            justify-content: space-between;
            flex-wrap: wrap;
            gap: 15px;
            padding: 22px 25px;
            border-bottom: 1px solid var(--li-border);
        }

        .livres-heading-left {
            display: flex;
            align-items: center;
            gap: 13px;
        }

        .livres-heading-icon {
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

        .livres-panel-heading h2 {
            font-size: 1.02rem;
            font-weight: 800;
            color: var(--li-text);
            margin: 0 0 4px;
        }

        .livres-panel-heading p {
            color: var(--li-muted);
            font-size: .8rem;
            margin: 0;
        }

        .livres-filter-label {
            display: inline-flex;
            align-items: center;
            padding: 7px 12px;
            color: #2563eb;
            background: var(--li-blue-light);
            border-radius: 30px;
            font-size: .75rem;
            font-weight: 750;
        }

        .livres-panel-body {
            padding: 23px 25px 25px;
        }

        /* FORMULAIRE DE FILTRES */

        .livres-filter-form {
            display: grid;
            grid-template-columns: repeat(4, minmax(0, 1fr));
            gap: 18px 16px;
        }

        .livres-field {
            min-width: 0;
        }

        .livres-field-search {
            grid-column: span 2;
        }

        .livres-field label {
            display: flex;
            align-items: center;
            gap: 7px;
            color: var(--li-text);
            font-size: .8rem;
            font-weight: 750;
            margin-bottom: 8px;
        }

        .livres-field label i {
            color: var(--li-blue);
            font-size: .9rem;
        }

        .livres-field .form-control,
        .livres-field .form-select {
            min-height: 43px;
            border: 1px solid var(--li-border);
            border-radius: 10px;
            background-color: var(--li-card);
            color: var(--li-text);
            font-size: .83rem;
            box-shadow: none;
            transition: border-color .2s, box-shadow .2s;
        }

        .livres-field .form-control::placeholder {
            color: #9aa6b6;
        }

        .livres-field .form-control:focus,
        .livres-field .form-select:focus {
            border-color: var(--li-blue);
            box-shadow: 0 0 0 3px rgba(37, 99, 235, .11);
        }

        .livres-filter-actions {
            display: flex;
            align-items: flex-end;
            gap: 9px;
            grid-column: span 2;
        }

        .livres-btn-search,
        .livres-btn-reset {
            min-height: 43px;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 8px;
            border-radius: 10px;
            padding: 0 17px;
            font-size: .83rem;
            font-weight: 750;
            text-decoration: none;
            transition: all .2s ease;
        }

        .livres-btn-search {
            flex: 1;
            border: 0;
            color: #fff;
            background: linear-gradient(135deg, #2563eb, #1748b5);
            box-shadow: 0 4px 10px rgba(37, 99, 235, .16);
        }

        .livres-btn-search:hover {
            color: #fff;
            background: #1748b5;
            transform: translateY(-1px);
        }

        .livres-btn-reset {
            color: var(--li-muted);
            background: var(--li-soft);
            border: 1px solid var(--li-border);
        }

        .livres-btn-reset:hover {
            color: var(--li-blue);
            border-color: var(--li-blue);
            background: var(--li-blue-light);
        }

        /* CATALOGUE */

        .livres-catalogue-heading {
            padding: 22px 25px;
        }

        .livres-total-badge {
            display: inline-flex;
            align-items: center;
            gap: 8px;
            padding: 9px 14px;
            border-radius: 30px;
            color: #fff;
            background: linear-gradient(135deg, #2563eb, #1748b5);
            font-size: .79rem;
            font-weight: 800;
            box-shadow: 0 4px 10px rgba(37, 99, 235, .15);
        }

        .livres-table-container {
            width: 100%;
        }

        .livres-table {
            min-width: 1050px;
            color: var(--li-text);
        }

        .livres-table thead th {
            padding: 15px 13px;
            color: #66758b;
            background: var(--li-soft);
            border-bottom: 1px solid var(--li-border);
            font-size: .72rem;
            font-weight: 850;
            text-transform: uppercase;
            letter-spacing: .55px;
            white-space: nowrap;
        }

        .livres-table thead th:first-child {
            padding-left: 25px;
        }

        .livres-table tbody td {
            padding: 16px 13px;
            border-bottom: 1px solid var(--li-border);
            font-size: .82rem;
            vertical-align: middle;
            background: var(--li-card);
        }

        .livres-table tbody tr:last-child td {
            border-bottom: 0;
        }

        .livres-table tbody tr {
            transition: background .18s ease;
        }

        .livres-table tbody tr:hover td {
            background: var(--li-soft);
        }

        .livres-col-book {
            min-width: 220px;
        }

        .livres-col-actions {
            min-width: 125px;
            padding-right: 25px !important;
        }

        .livres-book-cell {
            display: flex;
            align-items: center;
            gap: 12px;
            min-width: 220px;
        }

        .livres-book-icon {
            width: 43px;
            height: 48px;
            flex: 0 0 43px;
            display: flex;
            align-items: center;
            justify-content: center;
            color: #2563eb;
            background: linear-gradient(145deg, #eaf1ff, #dce8ff);
            border-radius: 9px 12px 12px 9px;
            font-size: 1.15rem;
            box-shadow: inset 3px 0 0 rgba(37, 99, 235, .16);
        }

        .livres-book-info {
            min-width: 0;
        }

        .livres-book-title {
            color: var(--li-text);
            font-weight: 800;
            font-size: .85rem;
            line-height: 1.4;
            margin-bottom: 4px;
            overflow-wrap: anywhere;
        }

        .livres-book-author {
            color: var(--li-muted);
            font-size: .75rem;
        }

        .livres-classification-main {
            color: var(--li-text);
            font-size: .81rem;
            font-weight: 750;
            margin-bottom: 5px;
        }

        .livres-classification-detail {
            color: var(--li-muted);
            font-size: .72rem;
            white-space: nowrap;
        }

        .livres-dot {
            color: var(--li-gold);
            font-weight: 900;
            padding: 0 3px;
        }

        .livres-type-tag {
            display: inline-block;
            margin-top: 7px;
            padding: 4px 8px;
            border-radius: 6px;
            color: #596b85;
            background: var(--li-soft);
            border: 1px solid var(--li-border);
            font-size: .68rem;
            font-weight: 700;
        }

        .livres-category {
            display: inline-flex;
            align-items: center;
            gap: 6px;
            color: var(--li-text);
            font-size: .77rem;
            font-weight: 650;
        }

        .livres-category i {
            color: #b98216;
        }

        .livres-isbn {
            color: var(--li-muted);
            font-size: .76rem;
            font-family: monospace;
        }

        .livres-stock {
            display: flex;
            align-items: baseline;
            gap: 5px;
            font-size: .94rem;
            font-weight: 850;
            font-variant-numeric: tabular-nums;
        }

        .livres-stock-available {
            color: #16834b;
        }

        .livres-stock-separator,
        .livres-stock-total {
            color: var(--li-muted);
        }

        .livres-stock-caption {
            color: var(--li-muted);
            font-size: .67rem;
            margin-top: 3px;
        }

        .livres-status {
            display: inline-flex;
            align-items: center;
            gap: 7px;
            padding: 7px 10px;
            border-radius: 30px;
            font-size: .72rem;
            font-weight: 800;
            white-space: nowrap;
        }

        .livres-status-dot {
            width: 7px;
            height: 7px;
            border-radius: 50%;
        }

        .status-active {
            color: #16834b;
            background: #e7f8ef;
        }

        .status-active .livres-status-dot {
            background: #20a45e;
            box-shadow: 0 0 0 3px rgba(32, 164, 94, .12);
        }

        .status-inactive {
            color: #687386;
            background: #eef1f5;
        }

        .status-inactive .livres-status-dot {
            background: #8a94a5;
        }

        /* ACTIONS */

        .livres-action-group {
            display: inline-flex;
            align-items: center;
            justify-content: flex-end;
            gap: 6px;
        }

        .livres-action-group form {
            display: inline-flex;
            margin: 0;
        }

        .livres-action-btn {
            width: 34px;
            height: 34px;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            border-radius: 9px;
            border: 1px solid transparent;
            text-decoration: none;
            font-size: .9rem;
            cursor: pointer;
            transition: all .18s ease;
        }

        .action-view {
            color: #1686a8;
            background: #e7f7fb;
            border-color: #d5f0f7;
        }

        .action-view:hover {
            color: #fff;
            background: #1686a8;
        }

        .action-edit {
            color: #2563eb;
            background: #eaf1ff;
            border-color: #dce8ff;
        }

        .action-edit:hover {
            color: #fff;
            background: #2563eb;
        }

        .action-delete {
            color: #dc3545;
            background: #fff0f1;
            border-color: #ffdcdf;
        }

        .action-delete:hover {
            color: #fff;
            background: #dc3545;
        }

        /* ÉTAT VIDE */

        .livres-empty-cell {
            padding: 55px 20px !important;
            text-align: center;
        }

        .livres-empty-state {
            max-width: 380px;
            margin: 0 auto;
        }

        .livres-empty-icon {
            width: 68px;
            height: 68px;
            display: flex;
            align-items: center;
            justify-content: center;
            margin: 0 auto 16px;
            border-radius: 20px;
            background: var(--li-soft);
            color: #8b9bb3;
            font-size: 1.8rem;
        }

        .livres-empty-state h3 {
            color: var(--li-text);
            font-size: 1.05rem;
            font-weight: 800;
            margin-bottom: 7px;
        }

        .livres-empty-state p {
            color: var(--li-muted);
            font-size: .82rem;
            margin-bottom: 15px;
        }

        .livres-empty-link {
            color: var(--li-blue);
            font-size: .8rem;
            font-weight: 750;
            text-decoration: none;
        }

        .livres-empty-link:hover {
            text-decoration: underline;
        }

        /* PAGINATION */

        .livres-pagination {
            display: flex;
            align-items: center;
            justify-content: space-between;
            flex-wrap: wrap;
            gap: 12px;
            padding: 17px 24px;
            border-top: 1px solid var(--li-border);
        }

        .livres-pagination-info {
            color: var(--li-muted);
            font-size: .77rem;
        }

        .livres-pagination-info strong {
            color: var(--li-text);
        }

        .livres-pagination nav {
            margin: 0;
        }

        .livres-pagination .pagination {
            margin: 0;
            gap: 4px;
        }

        .livres-pagination .page-link {
            color: var(--li-blue);
            border: 1px solid var(--li-border);
            border-radius: 8px;
            font-size: .78rem;
            box-shadow: none;
        }

        .livres-pagination .page-item.active .page-link {
            color: #fff;
            background: var(--li-blue);
            border-color: var(--li-blue);
        }

        .livres-pagination .page-item.disabled .page-link {
            color: #a0aaba;
            background: var(--li-soft);
        }

        /* =========================================================
       THÈME SOMBRE
    ========================================================= */

        html[data-app-theme="dark"] .livres-index-page {
            --li-text: #e7edf7;
            --li-muted: #a1aec2;
            --li-border: #2a3b54;
            --li-card: #17263d;
            --li-soft: #1d304b;
            --li-blue-light: #203b64;
        }

        html[data-app-theme="dark"] .livres-index-hero {
            background: linear-gradient(115deg, #101d32, #172d4d 60%, #1d416c);
        }

        html[data-app-theme="dark"] .livres-overview-icon.icon-blue,
        html[data-app-theme="dark"] .livres-heading-icon {
            color: #8eb5ff;
            background: #203b64;
        }

        html[data-app-theme="dark"] .livres-overview-icon.icon-gold {
            color: #f2cc70;
            background: #493c24;
        }

        html[data-app-theme="dark"] .livres-overview-icon.icon-green {
            color: #73d6a0;
            background: #1d4537;
        }

        html[data-app-theme="dark"] .livres-filter-label {
            color: #a8c8ff;
            background: #203b64;
        }

        html[data-app-theme="dark"] .livres-field .form-control,
        html[data-app-theme="dark"] .livres-field .form-select {
            color: var(--li-text);
            background-color: #122138;
            border-color: var(--li-border);
        }

        html[data-app-theme="dark"] .livres-field .form-control::placeholder {
            color: #8393aa;
        }

        html[data-app-theme="dark"] .livres-field .form-select option {
            color: #e7edf7;
            background: #17263d;
        }

        html[data-app-theme="dark"] .livres-book-icon {
            color: #a8c8ff;
            background: #203b64;
            box-shadow: inset 3px 0 0 rgba(142, 181, 255, .2);
        }

        html[data-app-theme="dark"] .livres-type-tag,
        html[data-app-theme="dark"] .livres-btn-reset {
            color: #bdc9dc;
            background: #20324c;
            border-color: var(--li-border);
        }

        html[data-app-theme="dark"] .status-active {
            color: #7ce0a7;
            background: #1b4536;
        }

        html[data-app-theme="dark"] .status-inactive {
            color: #c0cad8;
            background: #344157;
        }

        html[data-app-theme="dark"] .action-view {
            color: #7bd6ee;
            background: #183c4c;
            border-color: #285366;
        }

        html[data-app-theme="dark"] .action-edit {
            color: #9bbdff;
            background: #203b64;
            border-color: #304f7c;
        }

        html[data-app-theme="dark"] .action-delete {
            color: #ff9ca5;
            background: #4a2935;
            border-color: #653542;
        }

        html[data-app-theme="dark"] .livres-empty-icon {
            color: #a1aec2;
            background: #20324c;
        }

        html[data-app-theme="dark"] .livres-pagination .page-link {
            color: #a8c8ff;
            background: #17263d;
            border-color: var(--li-border);
        }

        html[data-app-theme="dark"] .livres-pagination .page-item.active .page-link {
            color: #fff;
            background: var(--li-blue);
            border-color: var(--li-blue);
        }

        /* =========================================================
       THÈME ULTRA PRO
    ========================================================= */

        html[data-app-theme="ultra-pro"] .livres-index-page {
            --li-navy: #07162d;
            --li-blue: #3478f6;
            --li-gold: #e8bd62;
        }

        html[data-app-theme="ultra-pro"] .livres-index-hero {
            background: linear-gradient(115deg, #07162d 0%, #102d55 65%, #24558f 100%);
        }

        html[data-app-theme="ultra-pro"] .livres-panel,
        html[data-app-theme="ultra-pro"] .livres-overview-card {
            box-shadow: 0 7px 24px rgba(8, 26, 54, .075);
        }

        html[data-app-theme="ultra-pro"] .livres-panel-heading {
            border-bottom-color: var(--li-border);
        }

        /* =========================================================
       THÈME ÉMERAUDE
    ========================================================= */

        html[data-app-theme="emerald"] .livres-index-page {
            --li-blue: #0d936c;
            --li-blue-light: #e4f7ef;
        }

        html[data-app-theme="emerald"] .livres-index-hero {
            background: linear-gradient(115deg, #073c32 0%, #0b6650 60%, #15936d 100%);
        }

        html[data-app-theme="emerald"] .livres-heading-icon,
        html[data-app-theme="emerald"] .livres-filter-label {
            color: #0d936c;
            background: #e4f7ef;
        }

        html[data-app-theme="emerald"] .livres-btn-search,
        html[data-app-theme="emerald"] .livres-total-badge {
            background: linear-gradient(135deg, #0d936c, #087253);
        }

        html[data-app-theme="emerald"] .livres-field .form-control:focus,
        html[data-app-theme="emerald"] .livres-field .form-select:focus {
            border-color: #0d936c;
            box-shadow: 0 0 0 3px rgba(13, 147, 108, .12);
        }

        /* =========================================================
       THÈME CRÈME / PRESTIGE
    ========================================================= */

        html[data-app-theme="warm"] .livres-index-page {
            --li-text: #443626;
            --li-muted: #8a7965;
            --li-border: #e9ddc9;
            --li-card: #fffdf8;
            --li-soft: #f8f1e5;
            --li-blue: #946a2c;
            --li-blue-light: #f7edda;
        }

        html[data-app-theme="warm"] .livres-index-hero {
            background: linear-gradient(115deg, #392b20 0%, #665037 58%, #947344 100%);
        }

        html[data-app-theme="warm"] .livres-heading-icon,
        html[data-app-theme="warm"] .livres-filter-label {
            color: #946a2c;
            background: #f7edda;
        }

        html[data-app-theme="warm"] .livres-btn-search,
        html[data-app-theme="warm"] .livres-total-badge {
            background: linear-gradient(135deg, #a77b3b, #805b27);
        }

        html[data-app-theme="warm"] .livres-field .form-control:focus,
        html[data-app-theme="warm"] .livres-field .form-select:focus {
            border-color: #a77b3b;
            box-shadow: 0 0 0 3px rgba(167, 123, 59, .12);
        }

        html[data-app-theme="warm"] .livres-book-icon {
            color: #946a2c;
            background: #f7edda;
            box-shadow: inset 3px 0 0 rgba(148, 106, 44, .16);
        }

        /* =========================================================
       RESPONSIVE
    ========================================================= */

        @media (max-width: 1100px) {
            .livres-filter-form {
                grid-template-columns: repeat(2, minmax(0, 1fr));
            }

            .livres-field-search,
            .livres-filter-actions {
                grid-column: span 2;
            }
        }

        @media (max-width: 768px) {
            .livres-index-page {
                padding: 14px;
            }

            .livres-index-hero {
                padding: 27px 23px;
                border-radius: 17px;
            }

            .livres-hero-content {
                align-items: flex-start;
            }

            .livres-hero-actions {
                width: 100%;
            }

            .livres-hero-actions a {
                flex: 1;
            }

            .livres-overview-grid {
                grid-template-columns: 1fr;
                gap: 10px;
            }

            .livres-overview-card {
                min-height: 78px;
                padding: 14px 17px;
            }

            .livres-panel-heading,
            .livres-catalogue-heading {
                padding: 18px;
            }

            .livres-panel-body {
                padding: 18px;
            }

            .livres-pagination {
                padding: 16px 18px;
            }
        }

        @media (max-width: 520px) {
            .livres-index-page {
                padding: 10px;
            }

            .livres-index-hero {
                padding: 23px 18px;
            }

            .livres-hero-text h1 {
                font-size: 1.55rem;
            }

            .livres-hero-text p {
                font-size: .82rem;
            }

            .livres-hero-actions {
                flex-direction: column;
            }

            .livres-hero-actions a {
                width: 100%;
            }

            .livres-filter-form {
                grid-template-columns: 1fr;
            }

            .livres-field-search,
            .livres-filter-actions {
                grid-column: span 1;
            }

            .livres-filter-actions {
                flex-direction: column;
                align-items: stretch;
            }

            .livres-btn-search,
            .livres-btn-reset {
                width: 100%;
            }

            .livres-panel-heading {
                align-items: flex-start;
            }

            .livres-pagination {
                align-items: flex-start;
                flex-direction: column;
            }

            .livres-pagination>div:last-child {
                max-width: 100%;
                overflow-x: auto;
            }
        }
    </style>
@endsection
