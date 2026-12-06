@extends('layouts.app')

@section('content')
    <div class="categories-index-page">

        {{-- HERO --}}
        <div class="categories-index-hero">
            <div class="categories-index-decoration"></div>

            <div class="categories-index-hero-content">
                <div class="categories-index-eyebrow">
                    <i class="bi bi-book-half"></i>
                    Gestion de la bibliothèque
                </div>

                <div class="categories-index-hero-main">
                    <div>
                        <h1>
                            <i class="bi bi-tags me-2"></i>
                            Catégories de livres
                        </h1>
                        <p>Organisez les livres et facilitez leur classement dans la bibliothèque.</p>
                    </div>

                    <a href="{{ route('categories-livres.create') }}" class="categories-index-btn categories-index-btn-gold">
                        <i class="bi bi-plus-lg me-2"></i>
                        Nouvelle catégorie
                    </a>
                </div>

                <div class="categories-index-hero-bottom">
                    <a href="{{ route('biblio.index') }}" class="categories-index-back">
                        <i class="bi bi-arrow-left me-2"></i>
                        Retour à la bibliothèque
                    </a>
                </div>
            </div>
        </div>

        {{-- MESSAGES --}}
        @if (session('success'))
            <div class="categories-index-alert categories-index-alert-success">
                <i class="bi bi-check-circle-fill"></i>
                <span>{{ session('success') }}</span>
            </div>
        @endif

        @if (session('error'))
            <div class="categories-index-alert categories-index-alert-danger">
                <i class="bi bi-exclamation-triangle-fill"></i>
                <span>{{ session('error') }}</span>
            </div>
        @endif

        {{-- TABLEAU --}}
        <div class="categories-index-card">

            <div class="categories-index-card-header">
                <div class="categories-index-card-heading">
                    <div class="categories-index-card-icon">
                        <i class="bi bi-list-ul"></i>
                    </div>
                    <div>
                        <h5>Liste des catégories</h5>
                        <p>Consultez et gérez les catégories enregistrées.</p>
                    </div>
                </div>

                <div class="categories-index-count">
                    <i class="bi bi-tags me-1"></i>
                    {{ $categories->total() }} catégorie(s)
                </div>
            </div>

            <div class="table-responsive categories-index-table-wrapper">
                <table class="table categories-index-table align-middle mb-0">
                    <thead>
                        <tr>
                            <th class="ps-4">Nom</th>
                            <th>Description</th>
                            <th>Nombre de livres</th>
                            <th>État</th>
                            <th class="text-end pe-4">Actions</th>
                        </tr>
                    </thead>

                    <tbody>
                        @forelse($categories as $categorie)
                            <tr>
                                <td class="ps-4">
                                    <div class="categories-index-name">
                                        <div class="categories-index-name-icon">
                                            <i class="bi bi-bookmark-fill"></i>
                                        </div>
                                        <span>{{ $categorie->nom }}</span>
                                    </div>
                                </td>

                                <td>
                                    <span class="categories-index-description">
                                        {{ \Illuminate\Support\Str::limit($categorie->description, 70) ?: '—' }}
                                    </span>
                                </td>

                                <td>
                                    <span class="categories-index-books-count">
                                        <i class="bi bi-book me-1"></i>
                                        {{ $categorie->livres_count }}
                                    </span>
                                </td>

                                <td>
                                    @if ($categorie->actif)
                                        <span class="categories-index-status categories-index-status-active">
                                            <span class="categories-index-status-dot"></span>
                                            Active
                                        </span>
                                    @else
                                        <span class="categories-index-status categories-index-status-inactive">
                                            <span class="categories-index-status-dot"></span>
                                            Inactive
                                        </span>
                                    @endif
                                </td>

                                <td class="text-end pe-4">
                                    <div class="categories-index-actions">

                                        <a href="{{ route('categories-livres.edit', $categorie) }}"
                                            class="categories-index-action categories-index-action-edit" title="Modifier"
                                            aria-label="Modifier la catégorie">
                                            <i class="bi bi-pencil-square"></i>
                                        </a>

                                        <form method="POST" action="{{ route('categories-livres.destroy', $categorie) }}"
                                            onsubmit="return confirm('Supprimer cette catégorie ?')">
                                            @csrf
                                            @method('DELETE')

                                            <button type="submit"
                                                class="categories-index-action categories-index-action-delete"
                                                title="Supprimer" aria-label="Supprimer la catégorie">
                                                <i class="bi bi-trash3"></i>
                                            </button>
                                        </form>

                                    </div>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="5">
                                    <div class="categories-index-empty">
                                        <div class="categories-index-empty-icon">
                                            <i class="bi bi-tags"></i>
                                        </div>
                                        <h6>Aucune catégorie enregistrée</h6>
                                        <p>Commencez par créer votre première catégorie de livres.</p>
                                        <a href="{{ route('categories-livres.create') }}"
                                            class="categories-index-btn categories-index-btn-gold">
                                            <i class="bi bi-plus-lg me-2"></i>
                                            Ajouter une catégorie
                                        </a>
                                    </div>
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            @if ($categories->hasPages())
                <div class="categories-index-card-footer">
                    <div class="categories-index-pagination-info">
                        Affichage de {{ $categories->firstItem() ?? 0 }}
                        à {{ $categories->lastItem() ?? 0 }}
                        sur {{ $categories->total() }} catégorie(s)
                    </div>

                    <div class="categories-index-pagination">
                        {{ $categories->links() }}
                    </div>
                </div>
            @endif

        </div>
    </div>

    <style>
        /* =====================================================
       CATEGORIES INDEX - STYLE PREMIUM
    ===================================================== */

        .categories-index-page {
            --ci-text: #17243a;
            --ci-muted: #718096;
            --ci-border: #e5eaf1;
            --ci-card: #ffffff;
            --ci-soft: #f6f8fc;
            --ci-blue: #2563eb;
            --ci-blue-light: #eaf1ff;
            --ci-row-hover: #f7faff;

            padding: 24px;
            color: var(--ci-text);
        }

        /* HERO */

        .categories-index-hero {
            position: relative;
            overflow: hidden;
            padding: 30px 34px;
            margin-bottom: 25px;
            color: #ffffff;
            border-radius: 22px;
            background: linear-gradient(120deg, #0b1933 0%, #142e56 55%, #1d4b85 100%);
            box-shadow: 0 12px 30px rgba(11, 25, 51, .16);
        }

        .categories-index-decoration {
            position: absolute;
            width: 300px;
            height: 300px;
            right: -80px;
            top: -170px;
            border: 38px solid rgba(255, 255, 255, .055);
            border-radius: 50%;
            pointer-events: none;
        }

        .categories-index-hero-content {
            position: relative;
            z-index: 1;
        }

        .categories-index-eyebrow {
            display: inline-flex;
            align-items: center;
            gap: 8px;
            margin-bottom: 14px;
            color: #f2cc70;
            font-size: .77rem;
            font-weight: 800;
            text-transform: uppercase;
            letter-spacing: 1.4px;
        }

        .categories-index-hero-main {
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 20px;
        }

        .categories-index-hero h1 {
            margin: 0 0 9px;
            color: #ffffff;
            font-size: clamp(1.55rem, 3vw, 2rem);
            font-weight: 800;
        }

        .categories-index-hero p {
            margin: 0;
            color: rgba(255, 255, 255, .76);
            font-size: .93rem;
        }

        .categories-index-hero-bottom {
            margin-top: 22px;
        }

        .categories-index-back {
            display: inline-flex;
            align-items: center;
            color: rgba(255, 255, 255, .83);
            font-size: .85rem;
            font-weight: 600;
            text-decoration: none;
            transition: color .2s ease;
        }

        .categories-index-back:hover {
            color: #f2cc70;
        }

        /* BOUTONS */

        .categories-index-btn {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            min-height: 43px;
            padding: 10px 17px;
            border: 1px solid transparent;
            border-radius: 10px;
            font-size: .87rem;
            font-weight: 750;
            text-decoration: none;
            transition: all .2s ease;
            cursor: pointer;
            white-space: nowrap;
        }

        .categories-index-btn:hover {
            transform: translateY(-2px);
        }

        .categories-index-btn-gold {
            color: #17243a;
            background: linear-gradient(135deg, #ffe39a, #f2cc70);
            box-shadow: 0 5px 14px rgba(242, 204, 112, .2);
        }

        .categories-index-btn-gold:hover {
            color: #17243a;
            box-shadow: 0 8px 18px rgba(242, 204, 112, .3);
        }

        /* ALERTES */

        .categories-index-alert {
            display: flex;
            align-items: center;
            gap: 12px;
            padding: 14px 18px;
            margin-bottom: 18px;
            border-radius: 12px;
            font-size: .9rem;
            font-weight: 600;
        }

        .categories-index-alert-success {
            color: #17613c;
            background: #eaf8f0;
            border: 1px solid #c5ead3;
        }

        .categories-index-alert-danger {
            color: #842029;
            background: #fff0f0;
            border: 1px solid #f5c2c7;
        }

        .categories-index-alert i {
            font-size: 1.1rem;
        }

        /* CARTE */

        .categories-index-card {
            overflow: hidden;
            background: var(--ci-card);
            border: 1px solid var(--ci-border);
            border-radius: 18px;
            box-shadow: 0 5px 20px rgba(20, 40, 70, .045);
        }

        .categories-index-card-header {
            display: flex;
            align-items: center;
            justify-content: space-between;
            flex-wrap: wrap;
            gap: 15px;
            padding: 21px 25px;
            border-bottom: 1px solid var(--ci-border);
        }

        .categories-index-card-heading {
            display: flex;
            align-items: center;
            gap: 13px;
        }

        .categories-index-card-icon {
            display: flex;
            align-items: center;
            justify-content: center;
            width: 45px;
            height: 45px;
            flex-shrink: 0;
            color: var(--ci-blue);
            background: var(--ci-blue-light);
            border-radius: 13px;
            font-size: 1.2rem;
        }

        .categories-index-card-header h5 {
            margin: 0 0 4px;
            color: var(--ci-text);
            font-size: 1rem;
            font-weight: 800;
        }

        .categories-index-card-header p {
            margin: 0;
            color: var(--ci-muted);
            font-size: .82rem;
        }

        .categories-index-count {
            padding: 8px 12px;
            color: var(--ci-blue);
            background: var(--ci-blue-light);
            border-radius: 9px;
            font-size: .8rem;
            font-weight: 750;
        }

        /* TABLEAU */

        .categories-index-table-wrapper {
            width: 100%;
        }

        .categories-index-table {
            min-width: 760px;
            color: var(--ci-text);
            border-collapse: separate;
            border-spacing: 0;
        }

        .categories-index-table thead th {
            padding-top: 15px;
            padding-bottom: 15px;
            color: var(--ci-muted);
            background: var(--ci-soft);
            border-bottom: 1px solid var(--ci-border);
            font-size: .76rem;
            font-weight: 800;
            text-transform: uppercase;
            letter-spacing: .55px;
            white-space: nowrap;
        }

        .categories-index-table tbody td {
            padding-top: 15px;
            padding-bottom: 15px;
            color: var(--ci-text);
            background: var(--ci-card);
            border-bottom: 1px solid var(--ci-border);
            font-size: .87rem;
        }

        .categories-index-table tbody tr:last-child td {
            border-bottom: 0;
        }

        .categories-index-table tbody tr {
            transition: background .2s ease;
        }

        .categories-index-table tbody tr:hover td {
            background: var(--ci-row-hover);
        }

        /* NOM */

        .categories-index-name {
            display: flex;
            align-items: center;
            gap: 11px;
            font-weight: 750;
        }

        .categories-index-name-icon {
            display: flex;
            align-items: center;
            justify-content: center;
            width: 35px;
            height: 35px;
            flex-shrink: 0;
            color: var(--ci-blue);
            background: var(--ci-blue-light);
            border-radius: 10px;
            font-size: .9rem;
        }

        .categories-index-description {
            color: var(--ci-muted);
            font-size: .85rem;
        }

        /* NOMBRE DE LIVRES */

        .categories-index-books-count {
            display: inline-flex;
            align-items: center;
            padding: 7px 11px;
            color: var(--ci-blue);
            background: var(--ci-blue-light);
            border-radius: 8px;
            font-size: .8rem;
            font-weight: 800;
            white-space: nowrap;
        }

        /* STATUT */

        .categories-index-status {
            display: inline-flex;
            align-items: center;
            gap: 7px;
            padding: 7px 11px;
            border-radius: 30px;
            font-size: .77rem;
            font-weight: 750;
            white-space: nowrap;
        }

        .categories-index-status-dot {
            width: 7px;
            height: 7px;
            border-radius: 50%;
        }

        .categories-index-status-active {
            color: #16804a;
            background: #e8f8ef;
        }

        .categories-index-status-active .categories-index-status-dot {
            background: #20a45d;
        }

        .categories-index-status-inactive {
            color: #778294;
            background: #edf0f4;
        }

        .categories-index-status-inactive .categories-index-status-dot {
            background: #929cab;
        }

        /* ACTIONS */

        .categories-index-actions {
            display: inline-flex;
            align-items: center;
            justify-content: flex-end;
            gap: 7px;
        }

        .categories-index-actions form {
            margin: 0;
        }

        .categories-index-action {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            width: 35px;
            height: 35px;
            border: 1px solid transparent;
            border-radius: 9px;
            font-size: .9rem;
            text-decoration: none;
            cursor: pointer;
            transition: all .2s ease;
        }

        .categories-index-action:hover {
            transform: translateY(-2px);
        }

        .categories-index-action-edit {
            color: var(--ci-blue);
            background: var(--ci-blue-light);
            border-color: color-mix(in srgb, var(--ci-blue) 15%, transparent);
        }

        .categories-index-action-edit:hover {
            color: #ffffff;
            background: var(--ci-blue);
        }

        .categories-index-action-delete {
            color: #dc3545;
            background: #fff0f0;
            border-color: #f5d0d3;
        }

        .categories-index-action-delete:hover {
            color: #ffffff;
            background: #dc3545;
            border-color: #dc3545;
        }

        /* AUCUN RÉSULTAT */

        .categories-index-empty {
            display: flex;
            align-items: center;
            flex-direction: column;
            padding: 55px 20px;
            text-align: center;
        }

        .categories-index-empty-icon {
            display: flex;
            align-items: center;
            justify-content: center;
            width: 65px;
            height: 65px;
            margin-bottom: 17px;
            color: var(--ci-blue);
            background: var(--ci-blue-light);
            border-radius: 20px;
            font-size: 1.7rem;
        }

        .categories-index-empty h6 {
            margin: 0 0 7px;
            color: var(--ci-text);
            font-size: 1rem;
            font-weight: 800;
        }

        .categories-index-empty p {
            margin-bottom: 18px;
            color: var(--ci-muted);
            font-size: .87rem;
        }

        /* PAGINATION */

        .categories-index-card-footer {
            display: flex;
            align-items: center;
            justify-content: space-between;
            flex-wrap: wrap;
            gap: 15px;
            padding: 16px 24px;
            background: var(--ci-soft);
            border-top: 1px solid var(--ci-border);
        }

        .categories-index-pagination-info {
            color: var(--ci-muted);
            font-size: .82rem;
        }

        .categories-index-pagination nav {
            margin: 0;
        }

        .categories-index-pagination nav>div:first-child {
            display: none;
        }

        .categories-index-pagination nav>div:last-child {
            margin: 0;
        }

        .categories-index-pagination .pagination {
            margin: 0;
            gap: 4px;
        }

        .categories-index-pagination .page-link {
            color: var(--ci-text);
            background: var(--ci-card);
            border-color: var(--ci-border);
            border-radius: 8px;
            font-size: .82rem;
        }

        .categories-index-pagination .page-item.active .page-link {
            color: #ffffff;
            background: var(--ci-blue);
            border-color: var(--ci-blue);
        }

        .categories-index-pagination .page-item.disabled .page-link {
            color: var(--ci-muted);
            background: var(--ci-soft);
        }

        /* =====================================================
       DARK
    ===================================================== */

        html[data-app-theme="dark"] .categories-index-page {
            --ci-text: #e7edf7;
            --ci-muted: #a1aec2;
            --ci-border: #2a3b54;
            --ci-card: #17263d;
            --ci-soft: #1d304b;
            --ci-blue: #79aaff;
            --ci-blue-light: #203b64;
            --ci-row-hover: #1d304b;
        }

        html[data-app-theme="dark"] .categories-index-hero {
            background: linear-gradient(120deg, #0b1933, #142e56, #1d4b85);
        }

        html[data-app-theme="dark"] .categories-index-alert-success {
            color: #9be2b8;
            background: #183c30;
            border-color: #285d47;
        }

        html[data-app-theme="dark"] .categories-index-alert-danger {
            color: #ffb8bd;
            background: #3a202b;
            border-color: #673442;
        }

        html[data-app-theme="dark"] .categories-index-status-active {
            color: #9be2b8;
            background: #183c30;
        }

        html[data-app-theme="dark"] .categories-index-status-inactive {
            color: #c0cad8;
            background: #2b3b50;
        }

        html[data-app-theme="dark"] .categories-index-action-delete {
            color: #ff9da5;
            background: #3a202b;
            border-color: #673442;
        }

        html[data-app-theme="dark"] .categories-index-action-delete:hover {
            color: #ffffff;
            background: #b83245;
        }

        html[data-app-theme="dark"] .categories-index-pagination .page-link {
            color: var(--ci-text);
            background: var(--ci-card);
            border-color: var(--ci-border);
        }

        /* =====================================================
       ULTRA PRO
    ===================================================== */

        html[data-app-theme="ultra-pro"] .categories-index-page {
            --ci-text: #17243a;
            --ci-muted: #718096;
            --ci-border: #dce5f2;
            --ci-card: #ffffff;
            --ci-soft: #f2f6fc;
            --ci-blue: #3478f6;
            --ci-blue-light: #eaf1ff;
            --ci-row-hover: #f4f8ff;
        }

        html[data-app-theme="ultra-pro"] .categories-index-hero {
            background: linear-gradient(120deg, #08172f, #102c55, #1b4b8c);
            box-shadow: 0 15px 35px rgba(10, 30, 65, .2);
        }

        /* =====================================================
       EMERALD
    ===================================================== */

        html[data-app-theme="emerald"] .categories-index-page {
            --ci-text: #173d32;
            --ci-muted: #66877b;
            --ci-border: #d5ebe1;
            --ci-card: #ffffff;
            --ci-soft: #f0faf5;
            --ci-blue: #0d936c;
            --ci-blue-light: #e4f7ef;
            --ci-row-hover: #f0faf5;
        }

        html[data-app-theme="emerald"] .categories-index-hero {
            background: linear-gradient(120deg, #073c32, #0b6650, #15936d);
        }

        html[data-app-theme="emerald"] .categories-index-btn-gold {
            color: #073c32;
            background: linear-gradient(135deg, #b9f0d5, #70d6aa);
        }

        html[data-app-theme="emerald"] .categories-index-status-active {
            color: #0b7653;
            background: #ddf7e9;
        }

        /* =====================================================
       WARM / CREME PRESTIGE
    ===================================================== */

        html[data-app-theme="warm"] .categories-index-page {
            --ci-text: #443626;
            --ci-muted: #8a7965;
            --ci-border: #e9ddc9;
            --ci-card: #fffdf8;
            --ci-soft: #f8f1e5;
            --ci-blue: #946a2c;
            --ci-blue-light: #f7edda;
            --ci-row-hover: #fbf5e9;
        }

        html[data-app-theme="warm"] .categories-index-hero {
            background: linear-gradient(120deg, #392b20, #665037, #947344);
        }

        html[data-app-theme="warm"] .categories-index-btn-gold {
            color: #443626;
            background: linear-gradient(135deg, #f6dfaa, #dfbd79);
        }

        html[data-app-theme="warm"] .categories-index-status-active {
            color: #527a4d;
            background: #edf4df;
        }

        /* =====================================================
       RESPONSIVE
    ===================================================== */

        @media (max-width: 768px) {
            .categories-index-page {
                padding: 14px;
            }

            .categories-index-hero {
                padding: 25px 22px;
            }

            .categories-index-hero-main {
                align-items: flex-start;
                flex-direction: column;
            }

            .categories-index-card-header {
                padding: 18px 20px;
            }

            .categories-index-card-footer {
                padding: 15px 20px;
            }
        }

        @media (max-width: 520px) {
            .categories-index-page {
                padding: 10px;
            }

            .categories-index-hero {
                padding: 22px 18px;
                border-radius: 17px;
            }

            .categories-index-hero h1 {
                font-size: 1.4rem;
            }

            .categories-index-hero-main>.categories-index-btn {
                width: 100%;
            }

            .categories-index-card-header {
                align-items: flex-start;
                flex-direction: column;
                padding: 17px;
            }

            .categories-index-card-footer {
                align-items: flex-start;
                flex-direction: column;
            }

            .categories-index-pagination {
                max-width: 100%;
                overflow-x: auto;
            }
        }
    </style>
@endsection
