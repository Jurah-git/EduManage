@extends('layouts.app')

@section('content')
    <div class="livres-show-page">

        {{-- EN-TÊTE --}}
        <section class="livres-show-hero">
            <div class="livres-show-decoration decoration-one"></div>
            <div class="livres-show-decoration decoration-two"></div>

            <div class="livres-show-hero-content">
                <div>
                    <div class="livres-show-eyebrow">
                        <i class="bi bi-book-half"></i>
                        ESPACE BIBLIOTHÈQUE
                    </div>

                    <h1>Détails du livre</h1>
                    <p>Consultez les informations bibliographiques et l'historique des emprunts.</p>
                </div>

                <div class="livres-show-hero-actions">
                    <a href="{{ route('livres.index') }}" class="livres-show-btn-back">
                        <i class="bi bi-arrow-left"></i>
                        Retour au catalogue
                    </a>

                    @if (auth()->user()->aPermission('bibliotheque.modifier') || auth()->user()->aPermission('bibliotheque.livres_modifier'))
                    <a href="{{ route('livres.edit', $livre) }}" class="livres-show-btn-edit">
                        <i class="bi bi-pencil-square"></i>
                        Modifier le livre
                    </a>
                    @endif
                </div>
            </div>
        </section>

        {{-- IDENTITÉ DU LIVRE --}}
        <section class="livres-show-main-card">

            <div class="livres-show-book-header">
                <div class="livres-show-book-identity">
                    <div class="livres-show-book-cover">
                        <i class="bi bi-book-half"></i>
                    </div>

                    <div class="livres-show-book-title-area">
                        <div class="livres-show-category">
                            <i class="bi bi-tag-fill"></i>
                            {{ $livre->categorie->nom ?? 'Sans catégorie' }}
                        </div>

                        <h2>{{ $livre->titre }}</h2>

                        <p class="livres-show-author">
                            <i class="bi bi-person"></i>
                            Par {{ $livre->auteur }}
                        </p>
                    </div>
                </div>

                <div class="livres-show-status-area">
                    @if ($livre->actif)
                        <span class="livres-show-status status-active">
                            <span></span>
                            Actif
                        </span>
                    @else
                        <span class="livres-show-status status-inactive">
                            <span></span>
                            Désactivé
                        </span>
                    @endif
                </div>
            </div>

            <div class="livres-show-divider"></div>

            {{-- INFORMATIONS BIBLIOGRAPHIQUES --}}
            <div class="livres-show-section-title">
                <div class="livres-show-section-icon">
                    <i class="bi bi-journal-text"></i>
                </div>
                <div>
                    <h3>Informations bibliographiques</h3>
                    <p>Références et caractéristiques de l'ouvrage.</p>
                </div>
            </div>

            <div class="livres-show-info-grid">

                <div class="livres-show-info-card">
                    <div class="livres-show-info-icon icon-blue">
                        <i class="bi bi-upc-scan"></i>
                    </div>
                    <div class="livres-show-info-content">
                        <span>ISBN</span>
                        <strong>{{ $livre->isbn ?: 'Non renseigné' }}</strong>
                    </div>
                </div>

                <div class="livres-show-info-card">
                    <div class="livres-show-info-icon icon-gold">
                        <i class="bi bi-building"></i>
                    </div>
                    <div class="livres-show-info-content">
                        <span>Éditeur</span>
                        <strong>{{ $livre->editeur ?: 'Non renseigné' }}</strong>
                    </div>
                </div>

                <div class="livres-show-info-card">
                    <div class="livres-show-info-icon icon-purple">
                        <i class="bi bi-calendar3"></i>
                    </div>
                    <div class="livres-show-info-content">
                        <span>Année de publication</span>
                        <strong>{{ $livre->annee_publication ?: '—' }}</strong>
                    </div>
                </div>

                <div class="livres-show-info-card">
                    <div class="livres-show-info-icon icon-green">
                        <i class="bi bi-translate"></i>
                    </div>
                    <div class="livres-show-info-content">
                        <span>Langue</span>
                        <strong>{{ $livre->langue ?: 'Non précisée' }}</strong>
                    </div>
                </div>

                <div class="livres-show-info-card">
                    <div class="livres-show-info-icon icon-blue">
                        <i class="bi bi-bookmark"></i>
                    </div>
                    <div class="livres-show-info-content">
                        <span>Type d'ouvrage</span>
                        <strong>{{ $livre->type_ouvrage ?: 'Non précisé' }}</strong>
                    </div>
                </div>

                <div class="livres-show-info-card">
                    <div class="livres-show-info-icon icon-gold">
                        <i class="bi bi-mortarboard"></i>
                    </div>
                    <div class="livres-show-info-content">
                        <span>Matière</span>
                        <strong>{{ $livre->matiere ?: 'Non précisée' }}</strong>
                    </div>
                </div>

                <div class="livres-show-info-card">
                    <div class="livres-show-info-icon icon-purple">
                        <i class="bi bi-person-workspace"></i>
                    </div>
                    <div class="livres-show-info-content">
                        <span>Niveau scolaire</span>
                        <strong>{{ $livre->niveau ?: 'Tous niveaux' }}</strong>
                    </div>
                </div>

                <div class="livres-show-info-card">
                    <div class="livres-show-info-icon icon-green">
                        <i class="bi bi-geo-alt"></i>
                    </div>
                    <div class="livres-show-info-content">
                        <span>Emplacement</span>
                        <strong>{{ $livre->emplacement ?: 'Non renseigné' }}</strong>
                    </div>
                </div>

            </div>

            {{-- STOCK --}}
            <div class="livres-show-divider"></div>

            <div class="livres-show-section-title">
                <div class="livres-show-section-icon">
                    <i class="bi bi-box-seam"></i>
                </div>
                <div>
                    <h3>Gestion des exemplaires</h3>
                    <p>État du stock enregistré pour cet ouvrage.</p>
                </div>
            </div>

            <div class="livres-show-stock-grid">

                <div class="livres-show-stock-card stock-total">
                    <div class="livres-show-stock-icon">
                        <i class="bi bi-collection"></i>
                    </div>
                    <div>
                        <span>Quantité totale</span>
                        <strong>{{ $livre->quantite_totale }}</strong>
                        <small>Exemplaires enregistrés</small>
                    </div>
                </div>

                <div class="livres-show-stock-card stock-available">
                    <div class="livres-show-stock-icon">
                        <i class="bi bi-check-circle"></i>
                    </div>
                    <div>
                        <span>Disponibles</span>
                        <strong>{{ $livre->quantite_disponible }}</strong>
                        <small>Exemplaires disponibles</small>
                    </div>
                </div>

                <div class="livres-show-stock-card stock-borrowed">
                    <div class="livres-show-stock-icon">
                        <i class="bi bi-arrow-left-right"></i>
                    </div>
                    <div>
                        <span>Empruntés</span>
                        <strong>{{ max(0, (int) $livre->quantite_totale - (int) $livre->quantite_disponible) }}</strong>
                        <small>Différence entre total et disponible</small>
                    </div>
                </div>

            </div>

            {{-- DESCRIPTION --}}
            @if ($livre->description)
                <div class="livres-show-divider"></div>

                <div class="livres-show-section-title">
                    <div class="livres-show-section-icon">
                        <i class="bi bi-card-text"></i>
                    </div>
                    <div>
                        <h3>Description de l'ouvrage</h3>
                        <p>Présentation et contenu du livre.</p>
                    </div>
                </div>

                <div class="livres-show-description">
                    <i class="bi bi-quote"></i>
                    <p>{{ $livre->description }}</p>
                </div>
            @endif

        </section>

        {{-- HISTORIQUE DES EMPRUNTS --}}
        <section class="livres-show-history-card">

            <div class="livres-show-history-header">
                <div class="livres-show-section-title">
                    <div class="livres-show-section-icon">
                        <i class="bi bi-clock-history"></i>
                    </div>
                    <div>
                        <h3>Historique des emprunts</h3>
                        <p>Suivi des emprunts et des retours de cet ouvrage.</p>
                    </div>
                </div>

                <div class="livres-show-history-badge">
                    <i class="bi bi-journal-check"></i>
                    Historique
                </div>
            </div>

            <div class="table-responsive">
                <table class="table livres-show-table align-middle mb-0">
                    <thead>
                        <tr>
                            <th class="ps-4">Élève</th>
                            <th>Date d'emprunt</th>
                            <th>Retour prévu</th>
                            <th>Retour effectif</th>
                            <th>Statut</th>
                        </tr>
                    </thead>

                    <tbody>
                        @forelse($emprunts as $emprunt)
                            <tr>
                                <td class="ps-4">
                                    <div class="livres-show-student">
                                        <div class="livres-show-student-icon">
                                            <i class="bi bi-person"></i>
                                        </div>
                                        <strong>
                                            {{ $emprunt->eleve->prenom ?? '' }}
                                            {{ $emprunt->eleve->nom ?? 'Élève inconnu' }}
                                        </strong>
                                    </div>
                                </td>

                                <td>
                                    <span class="livres-show-date">
                                        <i class="bi bi-calendar-event"></i>
                                        {{ $emprunt->date_emprunt ? \Carbon\Carbon::parse($emprunt->date_emprunt)->format('d/m/Y') : '—' }}
                                    </span>
                                </td>

                                <td>
                                    <span class="livres-show-date">
                                        <i class="bi bi-calendar-check"></i>
                                        {{ $emprunt->date_retour_prevue ? \Carbon\Carbon::parse($emprunt->date_retour_prevue)->format('d/m/Y') : '—' }}
                                    </span>
                                </td>

                                <td>
                                    <span class="livres-show-date">
                                        <i class="bi bi-calendar2-check"></i>
                                        {{ $emprunt->date_retour ? \Carbon\Carbon::parse($emprunt->date_retour)->format('d/m/Y') : '—' }}
                                    </span>
                                </td>

                                <td>
                                    @if ($emprunt->statut === 'retourne')
                                        <span class="livres-show-loan-status loan-returned">
                                            <span></span>
                                            Retourné
                                        </span>
                                    @else
                                        <span class="livres-show-loan-status loan-pending">
                                            <span></span>
                                            En cours
                                        </span>
                                    @endif
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="5" class="livres-show-empty">
                                    <div class="livres-show-empty-icon">
                                        <i class="bi bi-journal-x"></i>
                                    </div>
                                    <strong>Aucun emprunt enregistré</strong>
                                    <p>Ce livre ne possède pas encore d'historique d'emprunt.</p>
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            @if ($emprunts->hasPages())
                <div class="livres-show-pagination">
                    {{ $emprunts->links() }}
                </div>
            @endif

        </section>

    </div>

    <style>
        /* =========================================================
       LIVRES - PAGE SHOW
       Identité visuelle premium EduManage
    ========================================================= */

        .livres-show-page {
            --ls-blue: #2563eb;
            --ls-navy: #0b1933;
            --ls-gold: #f2cc70;
            --ls-text: #17243b;
            --ls-muted: #718096;
            --ls-border: #e6ebf2;
            --ls-card: #ffffff;
            --ls-soft: #f6f8fc;

            padding: 24px;
            color: var(--ls-text);
        }

        /* HERO */

        .livres-show-hero {
            position: relative;
            overflow: hidden;
            padding: 32px 36px;
            margin-bottom: 23px;
            border-radius: 21px;
            color: #fff;
            background: linear-gradient(115deg, #0b1933 0%, #142e56 58%, #1d4b85 100%);
            box-shadow: 0 12px 30px rgba(11, 25, 51, .15);
        }

        .livres-show-hero-content {
            position: relative;
            z-index: 2;
            display: flex;
            align-items: center;
            justify-content: space-between;
            flex-wrap: wrap;
            gap: 22px;
        }

        .livres-show-decoration {
            position: absolute;
            border: 1px solid rgba(255, 255, 255, .08);
            border-radius: 50%;
            pointer-events: none;
        }

        .decoration-one {
            width: 260px;
            height: 260px;
            top: -165px;
            right: 15%;
            box-shadow: 0 0 0 35px rgba(255, 255, 255, .025),
                0 0 0 70px rgba(255, 255, 255, .02);
        }

        .decoration-two {
            width: 180px;
            height: 180px;
            right: -60px;
            bottom: -110px;
            background: rgba(242, 204, 112, .06);
        }

        .livres-show-eyebrow {
            display: flex;
            align-items: center;
            gap: 9px;
            color: var(--ls-gold);
            font-size: .72rem;
            font-weight: 800;
            letter-spacing: 1.6px;
            margin-bottom: 11px;
        }

        .livres-show-hero h1 {
            color: #fff;
            font-size: clamp(1.65rem, 3vw, 2.1rem);
            font-weight: 850;
            margin: 0 0 8px;
        }

        .livres-show-hero p {
            color: rgba(255, 255, 255, .75);
            font-size: .9rem;
            margin: 0;
        }

        .livres-show-hero-actions {
            display: flex;
            flex-wrap: wrap;
            gap: 10px;
        }

        .livres-show-btn-back,
        .livres-show-btn-edit {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 9px;
            padding: 12px 17px;
            border-radius: 10px;
            text-decoration: none;
            font-size: .83rem;
            font-weight: 750;
            transition: all .2s ease;
        }

        .livres-show-btn-back {
            color: #fff;
            background: rgba(255, 255, 255, .09);
            border: 1px solid rgba(255, 255, 255, .23);
        }

        .livres-show-btn-back:hover {
            color: #fff;
            background: rgba(255, 255, 255, .17);
            transform: translateY(-2px);
        }

        .livres-show-btn-edit {
            color: #17243b;
            background: linear-gradient(135deg, #ffe39a, #f2cc70);
        }

        .livres-show-btn-edit:hover {
            color: #17243b;
            transform: translateY(-2px);
            box-shadow: 0 6px 15px rgba(0, 0, 0, .15);
        }

        /* CARTE PRINCIPALE */

        .livres-show-main-card,
        .livres-show-history-card {
            background: var(--ls-card);
            border: 1px solid var(--ls-border);
            border-radius: 18px;
            box-shadow: 0 5px 20px rgba(20, 40, 75, .045);
            overflow: hidden;
            margin-bottom: 23px;
        }

        .livres-show-main-card {
            padding: 27px;
        }

        .livres-show-book-header {
            display: flex;
            justify-content: space-between;
            align-items: flex-start;
            flex-wrap: wrap;
            gap: 20px;
        }

        .livres-show-book-identity {
            display: flex;
            align-items: center;
            gap: 20px;
            min-width: 0;
        }

        .livres-show-book-cover {
            width: 76px;
            height: 88px;
            flex: 0 0 76px;
            display: flex;
            align-items: center;
            justify-content: center;
            border-radius: 12px 17px 17px 12px;
            color: #2563eb;
            background: linear-gradient(145deg, #eaf1ff, #dce8ff);
            box-shadow: inset 5px 0 0 rgba(37, 99, 235, .16),
                0 5px 12px rgba(37, 99, 235, .08);
            font-size: 2rem;
        }

        .livres-show-category {
            display: inline-flex;
            align-items: center;
            gap: 6px;
            color: #a57922;
            background: #fff6df;
            border-radius: 30px;
            padding: 6px 11px;
            font-size: .7rem;
            font-weight: 800;
            margin-bottom: 9px;
        }

        .livres-show-book-title-area h2 {
            color: var(--ls-text);
            font-size: clamp(1.25rem, 2.5vw, 1.65rem);
            font-weight: 850;
            line-height: 1.3;
            margin: 0 0 7px;
            overflow-wrap: anywhere;
        }

        .livres-show-author {
            color: var(--ls-muted);
            font-size: .85rem;
            margin: 0;
        }

        .livres-show-author i {
            margin-right: 5px;
        }

        .livres-show-status-area {
            padding-top: 5px;
        }

        .livres-show-status {
            display: inline-flex;
            align-items: center;
            gap: 8px;
            padding: 9px 13px;
            border-radius: 30px;
            font-size: .76rem;
            font-weight: 800;
        }

        .livres-show-status>span,
        .livres-show-loan-status>span {
            width: 7px;
            height: 7px;
            border-radius: 50%;
        }

        .status-active {
            color: #16834b;
            background: #e7f8ef;
        }

        .status-active>span {
            background: #20a45e;
        }

        .status-inactive {
            color: #687386;
            background: #eef1f5;
        }

        .status-inactive>span {
            background: #8a94a5;
        }

        .livres-show-divider {
            height: 1px;
            background: var(--ls-border);
            margin: 26px 0;
        }

        /* TITRES DE SECTIONS */

        .livres-show-section-title {
            display: flex;
            align-items: center;
            gap: 12px;
            margin-bottom: 19px;
        }

        .livres-show-section-icon {
            width: 42px;
            height: 42px;
            flex: 0 0 42px;
            display: flex;
            align-items: center;
            justify-content: center;
            color: var(--ls-blue);
            background: #eaf1ff;
            border-radius: 12px;
            font-size: 1.1rem;
        }

        .livres-show-section-title h3 {
            color: var(--ls-text);
            font-size: .98rem;
            font-weight: 850;
            margin: 0 0 4px;
        }

        .livres-show-section-title p {
            color: var(--ls-muted);
            font-size: .76rem;
            margin: 0;
        }

        /* INFORMATIONS */

        .livres-show-info-grid {
            display: grid;
            grid-template-columns: repeat(4, minmax(0, 1fr));
            gap: 13px;
        }

        .livres-show-info-card {
            display: flex;
            align-items: center;
            gap: 11px;
            min-width: 0;
            padding: 15px 13px;
            border: 1px solid var(--ls-border);
            border-radius: 12px;
            background: var(--ls-soft);
            transition: transform .2s ease, border-color .2s ease;
        }

        .livres-show-info-card:hover {
            transform: translateY(-2px);
            border-color: rgba(37, 99, 235, .3);
        }

        .livres-show-info-icon {
            width: 37px;
            height: 37px;
            flex: 0 0 37px;
            display: flex;
            align-items: center;
            justify-content: center;
            border-radius: 10px;
            font-size: .95rem;
        }

        .icon-blue {
            color: #2563eb;
            background: #e4edff;
        }

        .icon-gold {
            color: #a57922;
            background: #fff2d3;
        }

        .icon-purple {
            color: #8054c7;
            background: #f0e9ff;
        }

        .icon-green {
            color: #16834b;
            background: #e1f6e9;
        }

        .livres-show-info-content {
            min-width: 0;
        }

        .livres-show-info-content span {
            display: block;
            color: var(--ls-muted);
            font-size: .68rem;
            font-weight: 650;
            margin-bottom: 4px;
        }

        .livres-show-info-content strong {
            display: block;
            color: var(--ls-text);
            font-size: .8rem;
            font-weight: 800;
            overflow-wrap: anywhere;
        }

        /* STOCK */

        .livres-show-stock-grid {
            display: grid;
            grid-template-columns: repeat(3, minmax(0, 1fr));
            gap: 15px;
        }

        .livres-show-stock-card {
            display: flex;
            align-items: center;
            gap: 15px;
            padding: 19px;
            border-radius: 14px;
            border: 1px solid var(--ls-border);
            background: var(--ls-soft);
        }

        .livres-show-stock-icon {
            width: 48px;
            height: 48px;
            flex: 0 0 48px;
            display: flex;
            align-items: center;
            justify-content: center;
            border-radius: 13px;
            font-size: 1.25rem;
        }

        .stock-total .livres-show-stock-icon {
            color: #2563eb;
            background: #e4edff;
        }

        .stock-available .livres-show-stock-icon {
            color: #16834b;
            background: #e1f6e9;
        }

        .stock-borrowed .livres-show-stock-icon {
            color: #b98216;
            background: #fff2d3;
        }

        .livres-show-stock-card span,
        .livres-show-stock-card strong,
        .livres-show-stock-card small {
            display: block;
        }

        .livres-show-stock-card span {
            color: var(--ls-muted);
            font-size: .75rem;
            font-weight: 700;
        }

        .livres-show-stock-card strong {
            color: var(--ls-text);
            font-size: 1.55rem;
            line-height: 1.3;
            font-weight: 850;
            margin: 3px 0;
        }

        .livres-show-stock-card small {
            color: var(--ls-muted);
            font-size: .68rem;
        }

        /* DESCRIPTION */

        .livres-show-description {
            display: flex;
            align-items: flex-start;
            gap: 13px;
            padding: 20px;
            border-radius: 13px;
            border: 1px solid var(--ls-border);
            background: var(--ls-soft);
        }

        .livres-show-description>i {
            color: #c39a47;
            font-size: 1.5rem;
        }

        .livres-show-description p {
            color: var(--ls-text);
            font-size: .86rem;
            line-height: 1.8;
            margin: 0;
            white-space: pre-line;
        }

        /* HISTORIQUE */

        .livres-show-history-header {
            display: flex;
            align-items: center;
            justify-content: space-between;
            flex-wrap: wrap;
            gap: 15px;
            padding: 22px 25px;
            border-bottom: 1px solid var(--ls-border);
        }

        .livres-show-history-header .livres-show-section-title {
            margin: 0;
        }

        .livres-show-history-badge {
            display: inline-flex;
            align-items: center;
            gap: 7px;
            padding: 8px 12px;
            color: #2563eb;
            background: #eaf1ff;
            border-radius: 30px;
            font-size: .74rem;
            font-weight: 800;
        }

        .livres-show-table {
            min-width: 760px;
            color: var(--ls-text);
        }

        .livres-show-table thead th {
            padding: 15px 13px;
            color: #66758b;
            background: var(--ls-soft);
            border-bottom: 1px solid var(--ls-border);
            font-size: .71rem;
            font-weight: 850;
            letter-spacing: .45px;
            text-transform: uppercase;
            white-space: nowrap;
        }

        .livres-show-table tbody td {
            padding: 15px 13px;
            color: var(--ls-text);
            border-bottom: 1px solid var(--ls-border);
            font-size: .8rem;
            background: var(--ls-card);
        }

        .livres-show-table tbody tr:last-child td {
            border-bottom: 0;
        }

        .livres-show-table tbody tr:hover td {
            background: var(--ls-soft);
        }

        .livres-show-student {
            display: flex;
            align-items: center;
            gap: 10px;
        }

        .livres-show-student-icon {
            width: 35px;
            height: 35px;
            flex: 0 0 35px;
            display: flex;
            align-items: center;
            justify-content: center;
            border-radius: 10px;
            color: #2563eb;
            background: #eaf1ff;
            font-size: .9rem;
        }

        .livres-show-student strong {
            font-size: .8rem;
            font-weight: 750;
        }

        .livres-show-date {
            display: inline-flex;
            align-items: center;
            gap: 7px;
            color: var(--ls-muted);
            font-size: .76rem;
            white-space: nowrap;
        }

        .livres-show-date i {
            color: #8b9bb3;
        }

        .livres-show-loan-status {
            display: inline-flex;
            align-items: center;
            gap: 7px;
            padding: 7px 10px;
            border-radius: 30px;
            font-size: .72rem;
            font-weight: 800;
            white-space: nowrap;
        }

        .loan-returned {
            color: #16834b;
            background: #e7f8ef;
        }

        .loan-returned>span {
            background: #20a45e;
        }

        .loan-pending {
            color: #a57922;
            background: #fff6df;
        }

        .loan-pending>span {
            background: #d6a43e;
        }

        /* AUCUN EMPRUNT */

        .livres-show-empty {
            text-align: center;
            padding: 45px 20px !important;
        }

        .livres-show-empty-icon {
            width: 58px;
            height: 58px;
            display: flex;
            align-items: center;
            justify-content: center;
            margin: 0 auto 13px;
            border-radius: 17px;
            color: #8b9bb3;
            background: var(--ls-soft);
            font-size: 1.6rem;
        }

        .livres-show-empty strong {
            display: block;
            color: var(--ls-text);
            font-size: .9rem;
            margin-bottom: 5px;
        }

        .livres-show-empty p {
            color: var(--ls-muted);
            font-size: .77rem;
            margin: 0;
        }

        /* PAGINATION */

        .livres-show-pagination {
            padding: 16px 24px;
            border-top: 1px solid var(--ls-border);
        }

        .livres-show-pagination .pagination {
            margin: 0;
            gap: 4px;
        }

        .livres-show-pagination .page-link {
            color: var(--ls-blue);
            border: 1px solid var(--ls-border);
            border-radius: 8px;
            font-size: .78rem;
            box-shadow: none;
        }

        .livres-show-pagination .page-item.active .page-link {
            color: #fff;
            background: var(--ls-blue);
            border-color: var(--ls-blue);
        }

        /* =========================================================
       THÈME SOMBRE
    ========================================================= */

        html[data-app-theme="dark"] .livres-show-page {
            --ls-text: #e7edf7;
            --ls-muted: #a1aec2;
            --ls-border: #2a3b54;
            --ls-card: #17263d;
            --ls-soft: #1d304b;
        }

        html[data-app-theme="dark"] .livres-show-hero {
            background: linear-gradient(115deg, #101d32, #172d4d 60%, #1d416c);
        }

        html[data-app-theme="dark"] .livres-show-book-cover,
        html[data-app-theme="dark"] .livres-show-section-icon,
        html[data-app-theme="dark"] .livres-show-history-badge,
        html[data-app-theme="dark"] .livres-show-student-icon {
            color: #a8c8ff;
            background: #203b64;
        }

        html[data-app-theme="dark"] .livres-show-category {
            color: #f2cc70;
            background: #493c24;
        }

        html[data-app-theme="dark"] .livres-show-info-icon.icon-blue,
        html[data-app-theme="dark"] .livres-show-stock-icon {
            background: #203b64;
            color: #a8c8ff;
        }

        html[data-app-theme="dark"] .livres-show-info-icon.icon-gold,
        html[data-app-theme="dark"] .livres-show-stock-card.stock-borrowed .livres-show-stock-icon {
            color: #f2cc70;
            background: #493c24;
        }

        html[data-app-theme="dark"] .livres-show-info-icon.icon-purple {
            color: #c5a9ff;
            background: #382c56;
        }

        html[data-app-theme="dark"] .livres-show-info-icon.icon-green,
        html[data-app-theme="dark"] .stock-available .livres-show-stock-icon {
            color: #7ce0a7;
            background: #1d4537;
        }

        html[data-app-theme="dark"] .status-active,
        html[data-app-theme="dark"] .loan-returned {
            color: #7ce0a7;
            background: #1b4536;
        }

        html[data-app-theme="dark"] .status-inactive {
            color: #c0cad8;
            background: #344157;
        }

        html[data-app-theme="dark"] .loan-pending {
            color: #f2cc70;
            background: #493c24;
        }

        html[data-app-theme="dark"] .livres-show-table thead th {
            color: #a1aec2;
        }

        html[data-app-theme="dark"] .livres-show-description>i {
            color: #f2cc70;
        }

        /* =========================================================
       THÈME ULTRA PRO
    ========================================================= */

        html[data-app-theme="ultra-pro"] .livres-show-hero {
            background: linear-gradient(115deg, #07162d 0%, #102d55 65%, #24558f 100%);
        }

        html[data-app-theme="ultra-pro"] .livres-show-main-card,
        html[data-app-theme="ultra-pro"] .livres-show-history-card {
            box-shadow: 0 7px 24px rgba(8, 26, 54, .075);
        }

        /* =========================================================
       THÈME ÉMERAUDE
    ========================================================= */

        html[data-app-theme="emerald"] .livres-show-page {
            --ls-blue: #0d936c;
        }

        html[data-app-theme="emerald"] .livres-show-hero {
            background: linear-gradient(115deg, #073c32 0%, #0b6650 60%, #15936d 100%);
        }

        html[data-app-theme="emerald"] .livres-show-section-icon,
        html[data-app-theme="emerald"] .livres-show-history-badge,
        html[data-app-theme="emerald"] .livres-show-student-icon {
            color: #0d936c;
            background: #e4f7ef;
        }

        html[data-app-theme="emerald"] .livres-show-btn-edit {
            color: #073c32;
        }

        /* =========================================================
       THÈME CRÈME / PRESTIGE
    ========================================================= */

        html[data-app-theme="warm"] .livres-show-page {
            --ls-text: #443626;
            --ls-muted: #8a7965;
            --ls-border: #e9ddc9;
            --ls-card: #fffdf8;
            --ls-soft: #f8f1e5;
            --ls-blue: #946a2c;
        }

        html[data-app-theme="warm"] .livres-show-hero {
            background: linear-gradient(115deg, #392b20 0%, #665037 58%, #947344 100%);
        }

        html[data-app-theme="warm"] .livres-show-section-icon,
        html[data-app-theme="warm"] .livres-show-history-badge,
        html[data-app-theme="warm"] .livres-show-student-icon {
            color: #946a2c;
            background: #f7edda;
        }

        html[data-app-theme="warm"] .livres-show-book-cover {
            color: #946a2c;
            background: #f7edda;
        }

        /* =========================================================
       RESPONSIVE
    ========================================================= */

        @media (max-width: 1100px) {
            .livres-show-info-grid {
                grid-template-columns: repeat(2, minmax(0, 1fr));
            }
        }

        @media (max-width: 768px) {
            .livres-show-page {
                padding: 14px;
            }

            .livres-show-hero {
                padding: 25px 22px;
                border-radius: 17px;
            }

            .livres-show-hero-content {
                align-items: flex-start;
            }

            .livres-show-hero-actions {
                width: 100%;
            }

            .livres-show-hero-actions a {
                flex: 1;
            }

            .livres-show-main-card {
                padding: 20px;
            }

            .livres-show-stock-grid {
                grid-template-columns: 1fr;
            }

            .livres-show-history-header {
                padding: 19px;
            }
        }

        @media (max-width: 520px) {
            .livres-show-page {
                padding: 10px;
            }

            .livres-show-hero {
                padding: 22px 18px;
            }

            .livres-show-hero-actions {
                flex-direction: column;
            }

            .livres-show-hero-actions a {
                width: 100%;
            }

            .livres-show-book-identity {
                align-items: flex-start;
                gap: 13px;
            }

            .livres-show-book-cover {
                width: 57px;
                height: 68px;
                flex-basis: 57px;
                font-size: 1.5rem;
            }

            .livres-show-info-grid {
                grid-template-columns: 1fr;
            }

            .livres-show-book-header {
                flex-direction: column;
            }

            .livres-show-history-header {
                align-items: flex-start;
            }
        }
    </style>
@endsection
