@extends('layouts.app')

@section('content')

    <div class="container-fluid py-4 annonces-page">

        @php
            $totalAnnonces = $annonces->total();
            $publiees = $annonces->getCollection()->where('statut', 'publie')->count();
            $brouillons = $annonces->getCollection()->where('statut', 'brouillon')->count();

            $peutCreer = auth()->user()->aPermission('annonces.creer');
            $peutModifier = auth()->user()->aPermission('annonces.modifier');
            $peutSupprimer = auth()->user()->aPermission('annonces.supprimer');

            $peutGerer = $peutModifier || $peutSupprimer;
        @endphp

        {{-- BANDEAU PRINCIPAL --}}
        <div class="annonces-banner mb-4">
            <div class="annonces-banner-content">
                <div class="annonces-banner-icon">
                    <i class="bi bi-megaphone-fill"></i>
                </div>

                <div class="flex-grow-1">
                    <span class="annonces-eyebrow">COMMUNICATION DE L'ÉTABLISSEMENT</span>
                    <h2>Gestion des annonces</h2>
                    <p>Centralisez, publiez et gérez les communications destinées aux familles et à votre établissement.</p>
                </div>

                @if ($peutCreer)
                    <a href="{{ route('annonces.create') }}" class="btn-annonce-create">
                        <i class="bi bi-plus-circle-fill"></i>
                        <span>Nouvelle annonce</span>
                    </a>
                @endif
            </div>

            <div class="annonces-banner-decoration decoration-one"></div>
            <div class="annonces-banner-decoration decoration-two"></div>
        </div>

        {{-- MESSAGES --}}
        @if (session('success'))
            <div class="alert alert-success alert-dismissible fade show annonces-alert" role="alert">
                <i class="bi bi-check-circle-fill me-2"></i>
                {{ session('success') }}
                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Fermer"></button>
            </div>
        @endif

        @if (session('error'))
            <div class="alert alert-danger alert-dismissible fade show annonces-alert" role="alert">
                <i class="bi bi-exclamation-triangle-fill me-2"></i>
                {{ session('error') }}
                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Fermer"></button>
            </div>
        @endif

        {{-- STATISTIQUES --}}
        <div class="annonces-stats-grid mb-4">

            <div class="annonce-stat-card stat-total">
                <div class="annonce-stat-info">
                    <span class="annonce-stat-label">Total des annonces</span>
                    <h3>{{ $totalAnnonces }}</h3>
                    <small>Enregistrées dans le système</small>
                </div>
                <div class="annonce-stat-icon">
                    <i class="bi bi-megaphone-fill"></i>
                </div>
            </div>

            <div class="annonce-stat-card stat-published">
                <div class="annonce-stat-info">
                    <span class="annonce-stat-label">Publiées sur cette page</span>
                    <h3>{{ $publiees }}</h3>
                    <small>Communications publiées</small>
                </div>
                <div class="annonce-stat-icon">
                    <i class="bi bi-check-circle-fill"></i>
                </div>
            </div>

            <div class="annonce-stat-card stat-draft">
                <div class="annonce-stat-info">
                    <span class="annonce-stat-label">Brouillons sur cette page</span>
                    <h3>{{ $brouillons }}</h3>
                    <small>Annonces en préparation</small>
                </div>
                <div class="annonce-stat-icon">
                    <i class="bi bi-file-earmark-text-fill"></i>
                </div>
            </div>

        </div>

        {{-- LISTE DES ANNONCES --}}
        <div class="annonces-table-card">

            <div class="annonces-table-header">
                <div>
                    <div class="annonces-section-title">
                        <span class="annonces-section-icon">
                            <i class="bi bi-list-ul"></i>
                        </span>
                        <div>
                            <h5>Liste des annonces</h5>
                            <p>Consultez et gérez toutes vos communications.</p>
                        </div>
                    </div>
                </div>

                <span class="annonces-count-badge">
                    <i class="bi bi-collection me-1"></i>
                    {{ $totalAnnonces }} annonce(s)
                </span>
            </div>

            @if ($annonces->count() > 0)
                <div class="table-responsive">
                    <table class="table annonces-table align-middle mb-0">

                        <thead>
                            <tr>
                                <th class="annonce-col-title">Annonce</th>
                                <th>Catégorie</th>
                                <th>Public cible</th>
                                <th>Statut</th>
                                <th>Date de publication</th>
                                @if ($peutGerer)
                                    <th class="text-end">Actions</th>
                                @endif
                            </tr>
                        </thead>

                        <tbody>
                            @foreach ($annonces as $annonce)
                                @php
                                    $categories = [
                                        'information' => [
                                            'label' => 'Information',
                                            'icon' => 'bi-info-circle-fill',
                                            'class' => 'category-info',
                                        ],
                                        'evenement' => [
                                            'label' => 'Événement',
                                            'icon' => 'bi-calendar-event-fill',
                                            'class' => 'category-event',
                                        ],
                                        'reunion' => [
                                            'label' => 'Réunion',
                                            'icon' => 'bi-people-fill',
                                            'class' => 'category-meeting',
                                        ],
                                        'urgence' => [
                                            'label' => 'Urgence',
                                            'icon' => 'bi-exclamation-triangle-fill',
                                            'class' => 'category-urgent',
                                        ],
                                        'autre' => [
                                            'label' => 'Autre',
                                            'icon' => 'bi-tag-fill',
                                            'class' => 'category-other',
                                        ],
                                    ];

                                    $categorie = strtolower($annonce->categorie ?? 'autre');
                                    $categorieInfo = $categories[$categorie] ?? $categories['autre'];
                                @endphp

                                <tr>
                                    {{-- TITRE --}}
                                    <td>
                                        <div class="annonce-title-cell">
                                            <div class="annonce-row-icon">
                                                <i class="bi bi-megaphone-fill"></i>
                                            </div>

                                            <div class="annonce-title-content">
                                                <strong>{{ $annonce->titre }}</strong>
                                                <span>
                                                    {{ \Illuminate\Support\Str::limit(strip_tags($annonce->contenu), 75) }}
                                                </span>
                                            </div>
                                        </div>
                                    </td>

                                    {{-- CATÉGORIE --}}
                                    <td>
                                        <span class="annonce-category {{ $categorieInfo['class'] }}">
                                            <i class="bi {{ $categorieInfo['icon'] }}"></i>
                                            {{ $categorieInfo['label'] }}
                                        </span>
                                    </td>

                                    {{-- PUBLIC --}}
                                    <td>
                                        @if ($annonce->public_cible === 'parents')
                                            <span class="annonce-public public-parents">
                                                <i class="bi bi-people-fill"></i>
                                                Parents
                                            </span>
                                        @else
                                            <span class="annonce-public public-all">
                                                <i class="bi bi-globe2"></i>
                                                Tous
                                            </span>
                                        @endif
                                    </td>

                                    {{-- STATUT --}}
                                    <td>
                                        @if ($annonce->statut === 'publie')
                                            <span class="annonce-status status-published">
                                                <span class="status-dot"></span>
                                                Publiée
                                            </span>
                                        @else
                                            <span class="annonce-status status-draft">
                                                <span class="status-dot"></span>
                                                Brouillon
                                            </span>
                                        @endif
                                    </td>

                                    {{-- DATE --}}
                                    <td>
                                        <div class="annonce-date">
                                            <i class="bi bi-calendar3"></i>
                                            <span>
                                                {{ $annonce->date_publication?->format('d/m/Y H:i') ?? '—' }}
                                            </span>
                                        </div>
                                    </td>

                                    {{-- ACTIONS --}}
                                    @if ($peutGerer)
                                        <td>
                                            <div class="annonce-actions">

                                                {{-- MODIFIER --}}
                                                @if ($peutModifier)
                                                    <a href="{{ route('annonces.edit', $annonce) }}"
                                                        class="annonce-action-btn action-edit" title="Modifier"
                                                        aria-label="Modifier">
                                                        <i class="bi bi-pencil-square"></i>
                                                    </a>

                                                    {{-- PUBLIER / RETIRER --}}
                                                    @if ($annonce->statut === 'brouillon')
                                                        <form action="{{ route('annonces.publier', $annonce) }}"
                                                            method="POST"
                                                            onsubmit="return confirm('Voulez-vous publier cette annonce ?')">
                                                            @csrf

                                                            <button type="submit" class="annonce-action-btn action-publish"
                                                                title="Publier" aria-label="Publier">
                                                                <i class="bi bi-send-fill"></i>
                                                            </button>
                                                        </form>
                                                    @else
                                                        <form action="{{ route('annonces.depublier', $annonce) }}"
                                                            method="POST"
                                                            onsubmit="return confirm('Voulez-vous retirer cette annonce de la publication ?')">
                                                            @csrf

                                                            <button type="submit"
                                                                class="annonce-action-btn action-unpublish"
                                                                title="Retirer de la publication"
                                                                aria-label="Retirer de la publication">
                                                                <i class="bi bi-eye-slash-fill"></i>
                                                            </button>
                                                        </form>
                                                    @endif
                                                @endif

                                                {{-- SUPPRIMER --}}
                                                @if ($peutSupprimer)
                                                    <form action="{{ route('annonces.destroy', $annonce) }}" method="POST"
                                                        onsubmit="return confirm('Voulez-vous vraiment supprimer cette annonce ?')">
                                                        @csrf
                                                        @method('DELETE')

                                                        <button type="submit" class="annonce-action-btn action-delete"
                                                            title="Supprimer" aria-label="Supprimer">
                                                            <i class="bi bi-trash3-fill"></i>
                                                        </button>
                                                    </form>
                                                @endif

                                            </div>
                                        </td>
                                    @endif
                                </tr>
                            @endforeach
                        </tbody>

                    </table>
                </div>
            @else
                {{-- AUCUNE ANNONCE --}}
                <div class="annonces-empty-state">
                    <div class="empty-icon">
                        <i class="bi bi-megaphone"></i>
                    </div>

                    <h5>Aucune annonce enregistrée</h5>
                    <p>Commencez par créer votre première annonce pour communiquer avec les familles.</p>

                    @if ($peutCreer)
                        <a href="{{ route('annonces.create') }}" class="btn-annonce-create empty-create-btn">
                            <i class="bi bi-plus-circle-fill"></i>
                            Créer une annonce
                        </a>
                    @endif
                </div>
            @endif

            {{-- PAGINATION --}}
            @if ($annonces->hasPages())
                <div class="annonces-pagination">
                    {{ $annonces->links() }}
                </div>
            @endif

        </div>

    </div>

    <style>
        /* =========================================================
                           GESTION DES ANNONCES - DESIGN PREMIUM
                        ========================================================= */

        .annonces-page {
            --ann-primary: #2563eb;
            --ann-primary-dark: #1746a2;
            --ann-gold: #f2c66d;
            --ann-bg: #ffffff;
            --ann-card: #ffffff;
            --ann-text: #17243b;
            --ann-muted: #718096;
            --ann-border: #e7edf5;
            --ann-soft: #f5f8fc;
            --ann-shadow: 0 8px 28px rgba(20, 40, 75, .07);
            color: var(--ann-text);
        }

        /* BANDEAU */

        .annonces-banner {
            position: relative;
            overflow: hidden;
            border-radius: 22px;
            padding: 30px 34px;
            color: #fff;
            background: linear-gradient(115deg, #0b1933 0%, #12366d 58%, #1d58a8 100%);
            box-shadow: 0 12px 30px rgba(11, 25, 51, .18);
        }

        .annonces-banner-content {
            position: relative;
            z-index: 2;
            display: flex;
            align-items: center;
            gap: 22px;
        }

        .annonces-banner-icon {
            width: 68px;
            height: 68px;
            flex-shrink: 0;
            display: flex;
            align-items: center;
            justify-content: center;
            border-radius: 19px;
            color: #f8d98d;
            background: rgba(255, 255, 255, .12);
            border: 1px solid rgba(255, 255, 255, .18);
            font-size: 30px;
        }

        .annonces-eyebrow {
            display: block;
            margin-bottom: 6px;
            color: #f2d48e;
            font-size: 10px;
            font-weight: 800;
            letter-spacing: 1.7px;
        }

        .annonces-banner h2 {
            margin: 0 0 7px;
            color: #fff;
            font-size: 27px;
            font-weight: 800;
        }

        .annonces-banner p {
            margin: 0;
            max-width: 680px;
            color: rgba(255, 255, 255, .78);
            font-size: 13px;
        }

        .btn-annonce-create {
            position: relative;
            z-index: 2;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 9px;
            flex-shrink: 0;
            padding: 12px 19px;
            border: 1px solid #f5d58c;
            border-radius: 12px;
            color: #17243b;
            background: linear-gradient(135deg, #ffe7a9, #edc66f);
            font-size: 13px;
            font-weight: 800;
            text-decoration: none;
            box-shadow: 0 5px 14px rgba(0, 0, 0, .12);
            transition: .2s ease;
        }

        .btn-annonce-create:hover {
            color: #17243b;
            transform: translateY(-2px);
            box-shadow: 0 8px 20px rgba(0, 0, 0, .2);
        }

        .annonces-banner-decoration {
            position: absolute;
            border: 1px solid rgba(255, 255, 255, .08);
            border-radius: 50%;
            pointer-events: none;
        }

        .decoration-one {
            width: 220px;
            height: 220px;
            right: 8%;
            top: -130px;
        }

        .decoration-two {
            width: 160px;
            height: 160px;
            right: 2%;
            bottom: -115px;
        }

        /* ALERTES */

        .annonces-alert {
            border: 0;
            border-radius: 12px;
            box-shadow: var(--ann-shadow);
        }

        /* STATISTIQUES */

        .annonces-stats-grid {
            display: grid;
            grid-template-columns: repeat(3, minmax(0, 1fr));
            gap: 17px;
        }

        .annonce-stat-card {
            position: relative;
            overflow: hidden;
            display: flex;
            align-items: center;
            justify-content: space-between;
            min-height: 132px;
            padding: 22px 24px;
            border: 1px solid var(--ann-border);
            border-radius: 17px;
            background: var(--ann-card);
            box-shadow: var(--ann-shadow);
            transition: .2s ease;
        }

        .annonce-stat-card:hover {
            transform: translateY(-3px);
            box-shadow: 0 12px 28px rgba(20, 40, 75, .11);
        }

        .annonce-stat-label {
            display: block;
            margin-bottom: 8px;
            color: var(--ann-muted);
            font-size: 12px;
            font-weight: 700;
        }

        .annonce-stat-info h3 {
            margin: 0 0 4px;
            color: var(--ann-text);
            font-size: 29px;
            font-weight: 800;
        }

        .annonce-stat-info small {
            color: var(--ann-muted);
            font-size: 11px;
        }

        .annonce-stat-icon {
            width: 53px;
            height: 53px;
            display: flex;
            align-items: center;
            justify-content: center;
            border-radius: 16px;
            font-size: 23px;
        }

        .stat-total .annonce-stat-icon {
            color: #2563eb;
            background: #eaf1ff;
        }

        .stat-published .annonce-stat-icon {
            color: #15945c;
            background: #e6f7ef;
        }

        .stat-draft .annonce-stat-icon {
            color: #c58a17;
            background: #fff5df;
        }

        /* TABLEAU */

        .annonces-table-card {
            overflow: hidden;
            border: 1px solid var(--ann-border);
            border-radius: 18px;
            background: var(--ann-card);
            box-shadow: var(--ann-shadow);
        }

        .annonces-table-header {
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 15px;
            padding: 21px 24px;
            border-bottom: 1px solid var(--ann-border);
        }

        .annonces-section-title {
            display: flex;
            align-items: center;
            gap: 12px;
        }

        .annonces-section-icon {
            width: 42px;
            height: 42px;
            display: flex;
            align-items: center;
            justify-content: center;
            border-radius: 12px;
            color: var(--ann-primary);
            background: rgba(37, 99, 235, .09);
            font-size: 19px;
        }

        .annonces-section-title h5 {
            margin: 0 0 4px;
            color: var(--ann-text);
            font-size: 15px;
            font-weight: 800;
        }

        .annonces-section-title p {
            margin: 0;
            color: var(--ann-muted);
            font-size: 11px;
        }

        .annonces-count-badge {
            padding: 8px 12px;
            border: 1px solid var(--ann-border);
            border-radius: 30px;
            color: var(--ann-muted);
            background: var(--ann-soft);
            font-size: 11px;
            font-weight: 700;
            white-space: nowrap;
        }

        .annonces-table {
            color: var(--ann-text);
        }

        .annonces-table thead th {
            padding: 14px 17px;
            border-bottom: 1px solid var(--ann-border);
            color: var(--ann-muted);
            background: var(--ann-soft);
            font-size: 10px;
            font-weight: 800;
            letter-spacing: .55px;
            text-transform: uppercase;
            white-space: nowrap;
        }

        .annonces-table tbody td {
            padding: 15px 17px;
            border-bottom: 1px solid var(--ann-border);
            color: var(--ann-text);
            background: var(--ann-card);
            font-size: 12px;
        }

        .annonces-table tbody tr:last-child td {
            border-bottom: 0;
        }

        .annonces-table tbody tr {
            transition: background .18s ease;
        }

        .annonces-table tbody tr:hover td {
            background: var(--ann-soft);
        }

        .annonce-title-cell {
            display: flex;
            align-items: center;
            gap: 11px;
            min-width: 210px;
        }

        .annonce-row-icon {
            width: 39px;
            height: 39px;
            flex-shrink: 0;
            display: flex;
            align-items: center;
            justify-content: center;
            border-radius: 11px;
            color: var(--ann-primary);
            background: rgba(37, 99, 235, .09);
            font-size: 16px;
        }

        .annonce-title-content {
            display: flex;
            flex-direction: column;
            gap: 4px;
            min-width: 0;
        }

        .annonce-title-content strong {
            color: var(--ann-text);
            font-size: 12px;
            font-weight: 800;
        }

        .annonce-title-content span {
            max-width: 260px;
            overflow: hidden;
            color: var(--ann-muted);
            font-size: 10px;
            text-overflow: ellipsis;
            white-space: nowrap;
        }

        /* CATÉGORIES */

        .annonce-category,
        .annonce-public {
            display: inline-flex;
            align-items: center;
            gap: 6px;
            padding: 6px 10px;
            border-radius: 30px;
            font-size: 10px;
            font-weight: 700;
            white-space: nowrap;
        }

        .category-info {
            color: #2563eb;
            background: #eaf1ff;
        }

        .category-event {
            color: #13834e;
            background: #e5f7ed;
        }

        .category-meeting {
            color: #a66a0b;
            background: #fff3d9;
        }

        .category-urgent {
            color: #c33232;
            background: #ffebeb;
        }

        .category-other {
            color: #68758a;
            background: #edf0f4;
        }

        .public-parents {
            color: #087f9d;
            background: #e2f6fb;
        }

        .public-all {
            color: #2563eb;
            background: #eaf1ff;
        }

        /* STATUTS */

        .annonce-status {
            display: inline-flex;
            align-items: center;
            gap: 7px;
            padding: 6px 10px;
            border-radius: 30px;
            font-size: 10px;
            font-weight: 800;
            white-space: nowrap;
        }

        .status-dot {
            width: 7px;
            height: 7px;
            border-radius: 50%;
        }

        .status-published {
            color: #12804d;
            background: #e5f7ed;
        }

        .status-published .status-dot {
            background: #16a05e;
        }

        .status-draft {
            color: #a66a0b;
            background: #fff3d9;
        }

        .status-draft .status-dot {
            background: #d99a22;
        }

        /* DATE */

        .annonce-date {
            display: flex;
            align-items: center;
            gap: 7px;
            color: var(--ann-muted);
            font-size: 11px;
            white-space: nowrap;
        }

        .annonce-date i {
            color: var(--ann-primary);
        }

        /* ACTIONS */

        .annonce-actions {
            display: flex;
            justify-content: flex-end;
            align-items: center;
            gap: 6px;
        }

        .annonce-actions form {
            margin: 0;
        }

        .annonce-action-btn {
            width: 32px;
            height: 32px;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            border: 1px solid transparent;
            border-radius: 9px;
            background: transparent;
            font-size: 13px;
            text-decoration: none;
            cursor: pointer;
            transition: .18s ease;
        }

        .action-edit {
            color: #2563eb;
            border-color: #d9e6ff;
            background: #f0f5ff;
        }

        .action-publish {
            color: #13834e;
            border-color: #ccebd9;
            background: #effaf3;
        }

        .action-unpublish {
            color: #b77913;
            border-color: #f3e2bd;
            background: #fff9eb;
        }

        .action-delete {
            color: #cf3d3d;
            border-color: #f3d5d5;
            background: #fff3f3;
        }

        .annonce-action-btn:hover {
            transform: translateY(-2px);
            filter: brightness(.96);
        }

        /* ÉTAT VIDE */

        .annonces-empty-state {
            padding: 60px 20px;
            text-align: center;
        }

        .empty-icon {
            width: 76px;
            height: 76px;
            display: flex;
            align-items: center;
            justify-content: center;
            margin: 0 auto 18px;
            border-radius: 23px;
            color: var(--ann-primary);
            background: var(--ann-soft);
            font-size: 32px;
        }

        .annonces-empty-state h5 {
            margin-bottom: 8px;
            color: var(--ann-text);
            font-size: 17px;
            font-weight: 800;
        }

        .annonces-empty-state p {
            margin-bottom: 20px;
            color: var(--ann-muted);
            font-size: 12px;
        }

        .empty-create-btn {
            display: inline-flex;
        }

        /* PAGINATION */

        .annonces-pagination {
            display: flex;
            justify-content: center;
            padding: 17px 20px;
            border-top: 1px solid var(--ann-border);
        }

        .annonces-pagination nav p {
            color: var(--ann-muted);
            font-size: 11px;
        }

        /* =========================================================
                           THÈME SOMBRE
                        ========================================================= */

        html[data-app-theme="dark"] .annonces-page {
            --ann-bg: #111c2e;
            --ann-card: #172438;
            --ann-text: #e7edf7;
            --ann-muted: #9baac0;
            --ann-border: #2b3b52;
            --ann-soft: #1d2d43;
            --ann-shadow: 0 8px 25px rgba(0, 0, 0, .18);
        }

        html[data-app-theme="dark"] .annonce-stat-card,
        html[data-app-theme="dark"] .annonces-table-card {
            background: var(--ann-card);
        }

        html[data-app-theme="dark"] .annonces-table thead th {
            color: #aebbd0;
            background: #1d2d43;
            border-color: var(--ann-border);
        }

        html[data-app-theme="dark"] .annonces-table tbody td {
            color: var(--ann-text);
            background: var(--ann-card);
            border-color: var(--ann-border);
        }

        html[data-app-theme="dark"] .annonces-table tbody tr:hover td {
            background: #20324a;
        }

        html[data-app-theme="dark"] .annonces-count-badge {
            color: #c1cde0;
            background: #20324a;
            border-color: var(--ann-border);
        }

        html[data-app-theme="dark"] .annonces-section-title h5,
        html[data-app-theme="dark"] .annonce-stat-info h3,
        html[data-app-theme="dark"] .annonce-title-content strong,
        html[data-app-theme="dark"] .annonces-empty-state h5 {
            color: #edf3ff;
        }

        html[data-app-theme="dark"] .annonce-row-icon,
        html[data-app-theme="dark"] .annonces-section-icon,
        html[data-app-theme="dark"] .empty-icon {
            background: #233b5c;
            color: #8db8ff;
        }

        html[data-app-theme="dark"] .stat-total .annonce-stat-icon {
            color: #8db8ff;
            background: #233b5c;
        }

        html[data-app-theme="dark"] .stat-published .annonce-stat-icon {
            color: #70d9a0;
            background: #1c4539;
        }

        html[data-app-theme="dark"] .stat-draft .annonce-stat-icon {
            color: #f3c56e;
            background: #4a3c25;
        }

        html[data-app-theme="dark"] .category-info,
        html[data-app-theme="dark"] .public-all {
            color: #9dc0ff;
            background: #233b5c;
        }

        html[data-app-theme="dark"] .category-event {
            color: #7ce0aa;
            background: #1d4436;
        }

        html[data-app-theme="dark"] .category-meeting {
            color: #f1c979;
            background: #493a22;
        }

        html[data-app-theme="dark"] .category-urgent {
            color: #ff9999;
            background: #4a292e;
        }

        html[data-app-theme="dark"] .category-other {
            color: #bdc8d8;
            background: #344258;
        }

        html[data-app-theme="dark"] .public-parents {
            color: #7ed9ed;
            background: #1c4050;
        }

        html[data-app-theme="dark"] .status-published {
            color: #7ce0aa;
            background: #1d4436;
        }

        html[data-app-theme="dark"] .status-draft {
            color: #f1c979;
            background: #493a22;
        }

        html[data-app-theme="dark"] .action-edit {
            color: #9dc0ff;
            background: #233b5c;
            border-color: #34547e;
        }

        html[data-app-theme="dark"] .action-publish {
            color: #7ce0aa;
            background: #1d4436;
            border-color: #286348;
        }

        html[data-app-theme="dark"] .action-unpublish {
            color: #f1c979;
            background: #493a22;
            border-color: #6a5229;
        }

        html[data-app-theme="dark"] .action-delete {
            color: #ff9999;
            background: #4a292e;
            border-color: #703940;
        }

        /* =========================================================
                           THÈME ULTRA PRO
                        ========================================================= */

        html[data-app-theme="ultra-pro"] .annonces-page {
            --ann-primary: #60a5fa;
            --ann-card: #17243a;
            --ann-text: #edf3ff;
            --ann-muted: #a1b1c9;
            --ann-border: #30435f;
            --ann-soft: #1d2d47;
            --ann-shadow: 0 10px 28px rgba(0, 0, 0, .2);
        }

        html[data-app-theme="ultra-pro"] .annonce-stat-card,
        html[data-app-theme="ultra-pro"] .annonces-table-card {
            background: var(--ann-card);
        }

        html[data-app-theme="ultra-pro"] .annonces-table thead th {
            color: #a1b1c9;
            background: #1d2d47;
            border-color: var(--ann-border);
        }

        html[data-app-theme="ultra-pro"] .annonces-table tbody td {
            color: var(--ann-text);
            background: var(--ann-card);
            border-color: var(--ann-border);
        }

        html[data-app-theme="ultra-pro"] .annonces-table tbody tr:hover td {
            background: #223653;
        }

        html[data-app-theme="ultra-pro"] .annonces-section-title h5,
        html[data-app-theme="ultra-pro"] .annonce-stat-info h3,
        html[data-app-theme="ultra-pro"] .annonce-title-content strong,
        html[data-app-theme="ultra-pro"] .annonces-empty-state h5 {
            color: #edf3ff;
        }

        html[data-app-theme="ultra-pro"] .annonces-count-badge {
            color: #c4d1e5;
            background: #223653;
            border-color: var(--ann-border);
        }

        /* =========================================================
                           THÈME ÉMERAUDE
                        ========================================================= */

        html[data-app-theme="emerald"] .annonces-page {
            --ann-primary: #16865b;
            --ann-card: #f8fffb;
            --ann-text: #173b2d;
            --ann-muted: #648273;
            --ann-border: #d8ebe0;
            --ann-soft: #edf8f1;
            --ann-shadow: 0 8px 25px rgba(20, 90, 60, .07);
        }

        html[data-app-theme="emerald"] .annonces-banner {
            background: linear-gradient(115deg, #103b2c, #176b4b 65%, #269568);
        }

        html[data-app-theme="emerald"] .annonce-stat-card,
        html[data-app-theme="emerald"] .annonces-table-card {
            background: var(--ann-card);
        }

        html[data-app-theme="emerald"] .annonces-table thead th {
            color: #648273;
            background: #edf8f1;
            border-color: var(--ann-border);
        }

        html[data-app-theme="emerald"] .annonces-table tbody td {
            color: var(--ann-text);
            background: var(--ann-card);
            border-color: var(--ann-border);
        }

        html[data-app-theme="emerald"] .annonces-table tbody tr:hover td {
            background: #edf8f1;
        }

        html[data-app-theme="emerald"] .annonces-section-title h5,
        html[data-app-theme="emerald"] .annonce-stat-info h3,
        html[data-app-theme="emerald"] .annonce-title-content strong,
        html[data-app-theme="emerald"] .annonces-empty-state h5 {
            color: #173b2d;
        }

        html[data-app-theme="emerald"] .annonces-count-badge {
            color: #47735e;
            background: #edf8f1;
            border-color: #d8ebe0;
        }

        html[data-app-theme="emerald"] .annonces-section-icon,
        html[data-app-theme="emerald"] .annonce-row-icon,
        html[data-app-theme="emerald"] .empty-icon {
            color: #16865b;
            background: #e2f3e9;
        }

        /* =========================================================
                           THÈME CRÈME / PRESTIGE
                        ========================================================= */

        html[data-app-theme="warm"] .annonces-page {
            --ann-primary: #9b6a27;
            --ann-card: #fffdf8;
            --ann-text: #443525;
            --ann-muted: #897a65;
            --ann-border: #eee3d1;
            --ann-soft: #f8f1e6;
            --ann-shadow: 0 8px 25px rgba(90, 65, 30, .07);
        }

        html[data-app-theme="warm"] .annonces-banner {
            background: linear-gradient(115deg, #382b20, #70502e 65%, #98703c);
        }

        html[data-app-theme="warm"] .annonce-stat-card,
        html[data-app-theme="warm"] .annonces-table-card {
            background: var(--ann-card);
        }

        html[data-app-theme="warm"] .annonces-table thead th {
            color: #897a65;
            background: #f8f1e6;
            border-color: var(--ann-border);
        }

        html[data-app-theme="warm"] .annonces-table tbody td {
            color: var(--ann-text);
            background: var(--ann-card);
            border-color: var(--ann-border);
        }

        html[data-app-theme="warm"] .annonces-table tbody tr:hover td {
            background: #faf3e8;
        }

        html[data-app-theme="warm"] .annonces-section-title h5,
        html[data-app-theme="warm"] .annonce-stat-info h3,
        html[data-app-theme="warm"] .annonce-title-content strong,
        html[data-app-theme="warm"] .annonces-empty-state h5 {
            color: #443525;
        }

        html[data-app-theme="warm"] .annonces-count-badge {
            color: #806b4d;
            background: #f8f1e6;
            border-color: #eee3d1;
        }

        html[data-app-theme="warm"] .annonces-section-icon,
        html[data-app-theme="warm"] .annonce-row-icon,
        html[data-app-theme="warm"] .empty-icon {
            color: #9b6a27;
            background: #f5ead6;
        }

        /* RESPONSIVE */

        @media (max-width: 991px) {
            .annonces-stats-grid {
                grid-template-columns: repeat(2, minmax(0, 1fr));
            }

            .annonce-stat-card:last-child {
                grid-column: span 2;
            }

            .annonces-table {
                min-width: 950px;
            }
        }

        @media (max-width: 767px) {
            .annonces-banner {
                padding: 23px 20px;
            }

            .annonces-banner-content {
                flex-wrap: wrap;
                gap: 15px;
            }

            .annonces-banner-icon {
                width: 52px;
                height: 52px;
                font-size: 23px;
                border-radius: 15px;
            }

            .annonces-banner h2 {
                font-size: 21px;
            }

            .annonces-banner p {
                font-size: 12px;
            }

            .btn-annonce-create {
                width: 100%;
            }

            .annonces-stats-grid {
                grid-template-columns: 1fr;
                gap: 12px;
            }

            .annonce-stat-card,
            .annonce-stat-card:last-child {
                grid-column: auto;
                min-height: 112px;
            }

            .annonces-table-header {
                align-items: flex-start;
                flex-direction: column;
                padding: 17px;
            }

            .annonces-pagination {
                overflow-x: auto;
                justify-content: flex-start;
            }
        }
    </style>

@endsection
