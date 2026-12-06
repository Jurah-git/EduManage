@extends('layouts.app')

@section('content')

    <div class="parent-notes-page">

        {{-- EN-TÊTE --}}
        <div class="notes-hero">
            <div>
                <span class="notes-eyebrow">ESPACE PARENT</span>
                <h2>
                    <i class="fas fa-graduation-cap"></i>
                    Notes et bulletins
                </h2>
                <p>Suivez les résultats scolaires et la progression de vos enfants.</p>
            </div>

            <div class="notes-hero-icon">
                <i class="fas fa-chart-line"></i>
            </div>
        </div>

        {{-- SÉLECTION DE L'ENFANT --}}
        <div class="notes-selection-card">

            <div class="selection-heading">
                <div class="selection-icon">
                    <i class="fas fa-user-graduate"></i>
                </div>
                <div>
                    <h3>Choisir un enfant</h3>
                    <p>Sélectionnez l'élève dont vous souhaitez consulter les résultats.</p>
                </div>
            </div>

            <form method="GET" action="{{ route('parent.notes.index') }}">
                <div class="selection-control">
                    <select name="enfant" class="notes-select" onchange="this.form.submit()">
                        @forelse($eleves as $eleve)
                            <option value="{{ $eleve->id }}" @selected($enfant && $enfant->id == $eleve->id)>
                                {{ $eleve->prenom }} {{ $eleve->nom }}
                            </option>
                        @empty
                            <option value="">Aucun enfant associé</option>
                        @endforelse
                    </select>

                    <span class="select-arrow">
                        <i class="fas fa-chevron-down"></i>
                    </span>
                </div>
            </form>

            @if ($enfant)
                <div class="selected-child">
                    <div class="selected-child-avatar">
                        <i class="fas fa-user-graduate"></i>
                    </div>

                    <div class="selected-child-info">
                        <span>ÉLÈVE SÉLECTIONNÉ</span>
                        <strong>{{ $enfant->prenom }} {{ $enfant->nom }}</strong>
                        <small>
                            <i class="fas fa-school"></i>
                            Classe : {{ $enfant->classe->nom ?? 'Non renseignée' }}
                        </small>
                    </div>

                    <div class="selected-child-status">
                        <i class="fas fa-check-circle"></i>
                        Sélectionné
                    </div>
                </div>
            @endif

        </div>

        @if (!$enfant)

            <div class="notes-empty">
                <div class="empty-icon">
                    <i class="fas fa-users"></i>
                </div>
                <h3>Aucun enfant associé</h3>
                <p>Aucun élève n'est actuellement associé à votre compte parent.</p>
            </div>
        @else
            {{-- =====================================
             RÉSULTATS SCOLAIRES
        ====================================== --}}

            <section class="notes-section">

                <div class="section-heading">
                    <div class="section-heading-icon blue">
                        <i class="fas fa-book-open"></i>
                    </div>

                    <div>
                        <h3>Résultats scolaires</h3>
                        <p>Notes journalières et compositions de l'élève.</p>
                    </div>

                    <div class="section-heading-count">
                        {{ $notes->count() }} note(s)
                    </div>
                </div>

                <div class="section-content">

                    @if ($notes->isEmpty())
                        <div class="notes-empty-inline">
                            <i class="fas fa-clipboard-list"></i>
                            <strong>Aucune note disponible</strong>
                            <p>Les notes de cet enfant ne sont pas encore disponibles.</p>
                        </div>
                    @else
                        @foreach ($notes->groupBy(function ($note) {
            return $note->periode ? $note->periode->nom : 'Période non définie';
        }) as $periodeNom => $notesPeriode)
                            <div class="periode-block">

                                <div class="periode-heading">
                                    <div class="periode-icon">
                                        <i class="fas fa-calendar-alt"></i>
                                    </div>
                                    <h4>{{ $periodeNom }}</h4>
                                    <span>{{ $notesPeriode->count() }} évaluation(s)</span>
                                </div>

                                <div class="table-responsive notes-table-wrapper">

                                    <table class="notes-table">

                                        <thead>
                                            <tr>
                                                <th>Matière</th>
                                                <th>Type d'évaluation</th>
                                                <th>Note obtenue</th>
                                                <th>Coefficient</th>
                                            </tr>
                                        </thead>

                                        <tbody>

                                            @foreach ($notesPeriode as $note)
                                                <tr>

                                                    <td>
                                                        <div class="matiere-cell">
                                                            <div class="matiere-icon">
                                                                <i class="fas fa-book"></i>
                                                            </div>
                                                            <strong>
                                                                {{ $note->matiere->nom ?? 'Matière inconnue' }}
                                                            </strong>
                                                        </div>
                                                    </td>

                                                    <td>
                                                        @if ($note->type === 'composition')
                                                            <span class="evaluation-badge composition">
                                                                <i class="fas fa-file-alt"></i>
                                                                Composition
                                                            </span>
                                                        @else
                                                            <span class="evaluation-badge journalier">
                                                                <i class="fas fa-pen"></i>
                                                                Journalier
                                                            </span>
                                                        @endif
                                                    </td>

                                                    <td>
                                                        <span class="note-value">
                                                            {{ rtrim(rtrim(number_format($note->valeur, 2, '.', ''), '0'), '.') }}
                                                            <span>/</span>
                                                            {{ rtrim(rtrim(number_format($note->base, 2, '.', ''), '0'), '.') }}
                                                        </span>
                                                    </td>

                                                    <td>
                                                        <span class="coefficient-badge">
                                                            {{ $note->coef }}
                                                        </span>
                                                    </td>

                                                </tr>
                                            @endforeach

                                        </tbody>

                                    </table>

                                </div>

                            </div>
                        @endforeach
                    @endif

                </div>

            </section>

            {{-- =====================================
             BULLETINS SCOLAIRES
        ====================================== --}}

            <section class="notes-section bulletins-section">

                <div class="section-heading">
                    <div class="section-heading-icon red">
                        <i class="fas fa-file-pdf"></i>
                    </div>

                    <div>
                        <h3>Bulletins scolaires</h3>
                        <p>Consultez les bulletins publiés par l'établissement.</p>
                    </div>

                    <div class="section-heading-count">
                        {{ $bulletins->count() }} bulletin(s)
                    </div>
                </div>

                <div class="section-content">

                    @if ($bulletins->isEmpty())
                        <div class="notes-empty-inline">
                            <i class="fas fa-file-circle-xmark"></i>
                            <strong>Aucun bulletin disponible</strong>
                            <p>Les bulletins de cet enfant ne sont pas encore publiés.</p>
                        </div>
                    @else
                        <div class="bulletins-grid">

                            @foreach ($bulletins as $bulletin)
                                <article class="bulletin-card">

                                    <div class="bulletin-card-header">
                                        <div class="bulletin-icon">
                                            <i class="fas fa-file-pdf"></i>
                                        </div>

                                        <div class="bulletin-heading">
                                            <strong>Bulletin scolaire</strong>
                                            <span>Document de résultats</span>
                                        </div>

                                        <span class="bulletin-status">
                                            <i class="fas fa-check-circle"></i>
                                            Disponible
                                        </span>
                                    </div>

                                    <div class="bulletin-periods">

                                        <span class="period-label">
                                            <i class="fas fa-calendar-alt"></i>
                                            Période(s) concernée(s)
                                        </span>

                                        <div class="period-tags">

                                            @forelse($bulletin->periode_noms as $periodeNom)
                                                <span class="period-tag">
                                                    {{ $periodeNom }}
                                                </span>

                                            @empty

                                                <span class="period-not-defined">
                                                    Période non précisée
                                                </span>
                                            @endforelse

                                        </div>

                                    </div>

                                    <div class="bulletin-preview">

                                        @if ($bulletin->image_src)
                                            <a href="{{ $bulletin->image_src }}" target="_blank" rel="noopener noreferrer"
                                                class="bulletin-image-link" title="Ouvrir le bulletin">
                                                <img src="{{ $bulletin->image_src }}" alt="Bulletin scolaire"
                                                    class="bulletin-image" loading="lazy">

                                                <span class="bulletin-image-overlay">
                                                    <i class="fas fa-search-plus"></i>
                                                    Agrandir le bulletin
                                                </span>
                                            </a>
                                        @else
                                            <div class="bulletin-unavailable">
                                                <i class="fas fa-file-circle-exclamation"></i>
                                                <strong>Image indisponible</strong>
                                                <span>Le document ne peut pas être affiché.</span>
                                            </div>
                                        @endif

                                    </div>

                                    <div class="bulletin-footer">
                                        <span>
                                            <i class="fas fa-clock"></i>
                                            Enregistré le :
                                            {{ $bulletin->created_at?->format('d/m/Y') ?? 'Date inconnue' }}
                                        </span>

                                        @if ($bulletin->image_src)
                                            <a href="{{ $bulletin->image_src }}" target="_blank" rel="noopener noreferrer"
                                                class="bulletin-open-link">
                                                <i class="fas fa-external-link-alt"></i>
                                                Ouvrir
                                            </a>
                                        @endif
                                    </div>

                                </article>
                            @endforeach

                        </div>
                    @endif

                </div>

            </section>

        @endif

    </div>

    <style>
        /* =========================================
       PAGE NOTES ET BULLETINS
    ========================================= */

        .parent-notes-page {
            --notes-primary: #2563eb;
            --notes-navy: #10213f;
            --notes-gold: #f2cc70;
            --notes-bg: #f3f6fc;
            --notes-card: #ffffff;
            --notes-text: #1e293b;
            --notes-muted: #64748b;
            --notes-border: #e5eaf2;

            padding: 8px 4px 30px;
            color: var(--notes-text);
        }

        /* EN-TÊTE */

        .notes-hero {
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 20px;
            margin-bottom: 22px;
            padding: 23px 26px;
            border-radius: 18px;
            color: #fff;
            background: linear-gradient(120deg, #0b1933, #173d73, #2563eb);
            box-shadow: 0 8px 22px rgba(15, 35, 70, .15);
        }

        .notes-eyebrow {
            display: block;
            margin-bottom: 6px;
            color: var(--notes-gold);
            font-size: 10px;
            font-weight: 800;
            letter-spacing: 1.8px;
        }

        .notes-hero h2 {
            margin: 0;
            color: #fff;
            font-size: 23px;
            font-weight: 800;
        }

        .notes-hero h2 i {
            margin-right: 8px;
            color: var(--notes-gold);
        }

        .notes-hero p {
            margin: 6px 0 0;
            color: #d8e5fa;
            font-size: 12px;
        }

        .notes-hero-icon {
            display: flex;
            align-items: center;
            justify-content: center;
            width: 62px;
            height: 62px;
            flex-shrink: 0;
            border: 1px solid rgba(255, 255, 255, .2);
            border-radius: 16px;
            background: rgba(255, 255, 255, .12);
            color: var(--notes-gold);
            font-size: 28px;
        }

        /* SÉLECTION */

        .notes-selection-card {
            margin-bottom: 22px;
            padding: 19px 21px;
            border: 1px solid var(--notes-border);
            border-radius: 15px;
            background: var(--notes-card);
            box-shadow: 0 4px 14px rgba(15, 35, 70, .06);
        }

        .selection-heading {
            display: flex;
            align-items: center;
            gap: 11px;
            margin-bottom: 13px;
        }

        .selection-icon {
            display: flex;
            align-items: center;
            justify-content: center;
            width: 39px;
            height: 39px;
            flex-shrink: 0;
            border-radius: 11px;
            background: #eaf1ff;
            color: var(--notes-primary);
            font-size: 17px;
        }

        .selection-heading h3 {
            margin: 0 0 3px;
            color: var(--notes-text);
            font-size: 14px;
            font-weight: 800;
        }

        .selection-heading p {
            margin: 0;
            color: var(--notes-muted);
            font-size: 11px;
        }

        .selection-control {
            position: relative;
            max-width: 460px;
        }

        .notes-select {
            width: 100%;
            min-height: 43px;
            padding: 10px 38px 10px 13px;
            appearance: none;
            border: 1px solid var(--notes-border);
            border-radius: 9px;
            outline: none;
            background: var(--notes-bg);
            color: var(--notes-text);
            font-size: 12px;
            font-weight: 700;
        }

        .notes-select:focus {
            border-color: var(--notes-primary);
            box-shadow: 0 0 0 3px rgba(37, 99, 235, .1);
        }

        .select-arrow {
            position: absolute;
            top: 50%;
            right: 14px;
            transform: translateY(-50%);
            color: var(--notes-muted);
            pointer-events: none;
            font-size: 11px;
        }

        .selected-child {
            display: flex;
            align-items: center;
            gap: 11px;
            margin-top: 15px;
            padding: 11px 13px;
            border: 1px solid #dbeafe;
            border-radius: 10px;
            background: #f5f8ff;
        }

        .selected-child-avatar {
            display: flex;
            align-items: center;
            justify-content: center;
            width: 38px;
            height: 38px;
            flex-shrink: 0;
            border-radius: 10px;
            background: #dbeafe;
            color: #2563eb;
            font-size: 17px;
        }

        .selected-child-info {
            display: flex;
            flex-direction: column;
            min-width: 0;
        }

        .selected-child-info>span {
            color: #64748b;
            font-size: 8px;
            font-weight: 800;
            letter-spacing: 1px;
        }

        .selected-child-info strong {
            color: #1e3a8a;
            font-size: 12px;
            font-weight: 800;
        }

        .selected-child-info small {
            margin-top: 2px;
            color: #64748b;
            font-size: 10px;
        }

        .selected-child-status {
            margin-left: auto;
            color: #15803d;
            font-size: 10px;
            font-weight: 700;
            white-space: nowrap;
        }

        /* SECTIONS */

        .notes-section {
            margin-bottom: 22px;
            overflow: hidden;
            border: 1px solid var(--notes-border);
            border-radius: 16px;
            background: var(--notes-card);
            box-shadow: 0 4px 15px rgba(15, 35, 70, .06);
        }

        .section-heading {
            display: flex;
            align-items: center;
            gap: 12px;
            padding: 17px 20px;
            border-bottom: 1px solid var(--notes-border);
        }

        .section-heading-icon {
            display: flex;
            align-items: center;
            justify-content: center;
            width: 42px;
            height: 42px;
            flex-shrink: 0;
            border-radius: 12px;
            font-size: 18px;
        }

        .section-heading-icon.blue {
            background: #eaf1ff;
            color: #2563eb;
        }

        .section-heading-icon.red {
            background: #fff0f0;
            color: #dc2626;
        }

        .section-heading h3 {
            margin: 0 0 3px;
            color: var(--notes-text);
            font-size: 15px;
            font-weight: 800;
        }

        .section-heading p {
            margin: 0;
            color: var(--notes-muted);
            font-size: 10px;
        }

        .section-heading-count {
            margin-left: auto;
            padding: 6px 10px;
            border-radius: 20px;
            background: var(--notes-bg);
            color: var(--notes-muted);
            font-size: 10px;
            font-weight: 800;
            white-space: nowrap;
        }

        .section-content {
            padding: 18px 20px;
        }

        /* PÉRIODES */

        .periode-block+.periode-block {
            margin-top: 22px;
        }

        .periode-heading {
            display: flex;
            align-items: center;
            gap: 9px;
            margin-bottom: 11px;
        }

        .periode-icon {
            display: flex;
            align-items: center;
            justify-content: center;
            width: 31px;
            height: 31px;
            flex-shrink: 0;
            border-radius: 9px;
            background: #eaf1ff;
            color: #2563eb;
            font-size: 13px;
        }

        .periode-heading h4 {
            margin: 0;
            color: var(--notes-text);
            font-size: 13px;
            font-weight: 800;
        }

        .periode-heading>span {
            margin-left: auto;
            color: var(--notes-muted);
            font-size: 10px;
        }

        /* TABLEAU NOTES */

        .notes-table-wrapper {
            overflow-x: auto;
            border: 1px solid var(--notes-border);
            border-radius: 10px;
        }

        .notes-table {
            width: 100%;
            min-width: 580px;
            margin: 0;
            border-collapse: separate;
            border-spacing: 0;
            color: var(--notes-text);
            font-size: 11px;
        }

        .notes-table thead th {
            padding: 11px 13px;
            border-bottom: 1px solid var(--notes-border);
            background: var(--notes-bg);
            color: var(--notes-muted);
            font-size: 9px;
            font-weight: 800;
            text-transform: uppercase;
            letter-spacing: .5px;
            white-space: nowrap;
        }

        .notes-table tbody td {
            padding: 10px 13px;
            border-bottom: 1px solid var(--notes-border);
            background: var(--notes-card);
            vertical-align: middle;
        }

        .notes-table tbody tr:last-child td {
            border-bottom: 0;
        }

        .notes-table tbody tr:hover td {
            background: var(--notes-bg);
        }

        .matiere-cell {
            display: flex;
            align-items: center;
            gap: 9px;
        }

        .matiere-icon {
            display: flex;
            align-items: center;
            justify-content: center;
            width: 29px;
            height: 29px;
            flex-shrink: 0;
            border-radius: 8px;
            background: var(--notes-bg);
            color: var(--notes-primary);
            font-size: 11px;
        }

        .matiere-cell strong {
            color: var(--notes-text);
            font-size: 11px;
        }

        .evaluation-badge {
            display: inline-flex;
            align-items: center;
            gap: 5px;
            padding: 5px 8px;
            border-radius: 6px;
            font-size: 9px;
            font-weight: 800;
            white-space: nowrap;
        }

        .evaluation-badge.composition {
            background: #eaf1ff;
            color: #2563eb;
        }

        .evaluation-badge.journalier {
            background: #e0f2fe;
            color: #0369a1;
        }

        .note-value {
            display: inline-flex;
            align-items: center;
            gap: 4px;
            color: #15803d;
            font-size: 13px;
            font-weight: 900;
            white-space: nowrap;
        }

        .note-value span {
            color: var(--notes-muted);
            font-weight: 500;
        }

        .coefficient-badge {
            display: inline-block;
            min-width: 27px;
            padding: 5px 7px;
            border-radius: 6px;
            background: var(--notes-bg);
            color: var(--notes-text);
            font-size: 10px;
            font-weight: 800;
            text-align: center;
        }

        /* BULLETINS */

        .bulletins-grid {
            display: grid;
            grid-template-columns: repeat(2, minmax(0, 1fr));
            gap: 17px;
        }

        .bulletin-card {
            min-width: 0;
            overflow: hidden;
            border: 1px solid var(--notes-border);
            border-radius: 13px;
            background: var(--notes-card);
            transition: transform .2s ease, box-shadow .2s ease;
        }

        .bulletin-card:hover {
            transform: translateY(-3px);
            box-shadow: 0 8px 20px rgba(15, 35, 70, .09);
        }

        .bulletin-card-header {
            display: flex;
            align-items: center;
            gap: 10px;
            padding: 13px;
            border-bottom: 1px solid var(--notes-border);
            background: var(--notes-bg);
        }

        .bulletin-icon {
            display: flex;
            align-items: center;
            justify-content: center;
            width: 39px;
            height: 39px;
            flex-shrink: 0;
            border-radius: 10px;
            background: #fee2e2;
            color: #dc2626;
            font-size: 18px;
        }

        .bulletin-heading {
            display: flex;
            flex-direction: column;
            min-width: 0;
        }

        .bulletin-heading strong {
            color: var(--notes-text);
            font-size: 12px;
            font-weight: 800;
        }

        .bulletin-heading span {
            margin-top: 2px;
            color: var(--notes-muted);
            font-size: 9px;
        }

        .bulletin-status {
            display: inline-flex;
            align-items: center;
            gap: 4px;
            margin-left: auto;
            padding: 5px 7px;
            border-radius: 20px;
            background: #dcfce7;
            color: #15803d;
            font-size: 8px;
            font-weight: 800;
            white-space: nowrap;
        }

        .bulletin-periods {
            padding: 12px 13px 8px;
        }

        .period-label {
            display: block;
            margin-bottom: 7px;
            color: var(--notes-muted);
            font-size: 9px;
            font-weight: 700;
        }

        .period-label i {
            margin-right: 4px;
            color: var(--notes-primary);
        }

        .period-tags {
            display: flex;
            flex-wrap: wrap;
            gap: 5px;
        }

        .period-tag {
            display: inline-block;
            padding: 5px 8px;
            border: 1px solid var(--notes-border);
            border-radius: 6px;
            background: var(--notes-bg);
            color: var(--notes-text);
            font-size: 9px;
            font-weight: 700;
        }

        .period-not-defined {
            color: var(--notes-muted);
            font-size: 10px;
        }

        .bulletin-preview {
            padding: 5px 13px 12px;
        }

        .bulletin-image-link {
            position: relative;
            display: flex;
            align-items: center;
            justify-content: center;
            min-height: 180px;
            overflow: hidden;
            border: 1px solid var(--notes-border);
            border-radius: 9px;
            background: var(--notes-bg);
        }

        .bulletin-image {
            display: block;
            width: 100%;
            max-height: 340px;
            object-fit: contain;
            transition: transform .25s ease;
        }

        .bulletin-image-link:hover .bulletin-image {
            transform: scale(1.025);
        }

        .bulletin-image-overlay {
            position: absolute;
            inset: auto 0 0;
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 7px;
            padding: 10px;
            background: rgba(11, 25, 51, .82);
            color: #fff;
            font-size: 10px;
            font-weight: 700;
            opacity: 0;
            transition: opacity .2s ease;
        }

        .bulletin-image-link:hover .bulletin-image-overlay {
            opacity: 1;
        }

        .bulletin-unavailable {
            display: flex;
            flex-direction: column;
            align-items: center;
            justify-content: center;
            min-height: 140px;
            gap: 6px;
            border: 1px dashed var(--notes-border);
            border-radius: 9px;
            background: var(--notes-bg);
            color: var(--notes-muted);
            text-align: center;
        }

        .bulletin-unavailable i {
            color: #d97706;
            font-size: 25px;
        }

        .bulletin-unavailable strong {
            color: var(--notes-text);
            font-size: 11px;
        }

        .bulletin-unavailable span {
            font-size: 9px;
        }

        .bulletin-footer {
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 8px;
            padding: 10px 13px;
            border-top: 1px solid var(--notes-border);
            color: var(--notes-muted);
            font-size: 9px;
        }

        .bulletin-footer>span {
            min-width: 0;
        }

        .bulletin-footer i {
            margin-right: 3px;
        }

        .bulletin-open-link {
            display: inline-flex;
            align-items: center;
            gap: 5px;
            padding: 6px 9px;
            border-radius: 7px;
            background: var(--notes-primary);
            color: #fff;
            font-size: 9px;
            font-weight: 800;
            text-decoration: none;
            white-space: nowrap;
        }

        .bulletin-open-link:hover {
            color: #fff;
            filter: brightness(.92);
        }

        /* ÉTATS VIDES */

        .notes-empty,
        .notes-empty-inline {
            padding: 35px 18px;
            text-align: center;
        }

        .notes-empty {
            border: 1px dashed var(--notes-border);
            border-radius: 15px;
            background: var(--notes-card);
        }

        .notes-empty .empty-icon {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            width: 62px;
            height: 62px;
            margin-bottom: 12px;
            border-radius: 50%;
            background: var(--notes-bg);
            color: var(--notes-primary);
            font-size: 25px;
        }

        .notes-empty h3 {
            margin: 0 0 6px;
            color: var(--notes-text);
            font-size: 16px;
            font-weight: 800;
        }

        .notes-empty p,
        .notes-empty-inline p {
            margin: 0;
            color: var(--notes-muted);
            font-size: 11px;
        }

        .notes-empty-inline>i {
            display: block;
            margin-bottom: 10px;
            color: var(--notes-muted);
            font-size: 30px;
        }

        .notes-empty-inline strong {
            display: block;
            margin-bottom: 5px;
            color: var(--notes-text);
            font-size: 13px;
        }

        /* =========================================
       RESPONSIVE
    ========================================= */

        @media (max-width: 800px) {
            .bulletins-grid {
                grid-template-columns: 1fr;
            }
        }

        @media (max-width: 600px) {
            .notes-hero {
                padding: 18px;
            }

            .notes-hero h2 {
                font-size: 19px;
            }

            .notes-hero-icon {
                width: 48px;
                height: 48px;
                font-size: 21px;
            }

            .notes-selection-card {
                padding: 15px;
            }

            .selected-child {
                flex-wrap: wrap;
            }

            .selected-child-status {
                margin-left: 49px;
            }

            .section-heading {
                padding: 13px;
                gap: 9px;
            }

            .section-heading-icon {
                width: 36px;
                height: 36px;
                font-size: 15px;
            }

            .section-heading h3 {
                font-size: 13px;
            }

            .section-heading p {
                font-size: 9px;
            }

            .section-heading-count {
                padding: 5px 7px;
                font-size: 8px;
            }

            .section-content {
                padding: 13px;
            }

            .bulletin-card-header {
                padding: 11px;
            }
        }

        /* =========================================
       THEME SOMBRE
    ========================================= */

        html[data-app-theme="dark"] .parent-notes-page {
            --notes-bg: #172338;
            --notes-card: #111c2e;
            --notes-text: #e5edf8;
            --notes-muted: #a7b5c9;
            --notes-border: #2a3a52;
        }

        html[data-app-theme="dark"] .selected-child {
            background: #172b48;
            border-color: #304b70;
        }

        html[data-app-theme="dark"] .selected-child-info strong {
            color: #dbeafe;
        }

        html[data-app-theme="dark"] .selected-child-avatar {
            background: #263e60;
            color: #93c5fd;
        }

        html[data-app-theme="dark"] .evaluation-badge.composition {
            background: #1e3a65;
            color: #93c5fd;
        }

        html[data-app-theme="dark"] .evaluation-badge.journalier {
            background: #16405a;
            color: #7dd3fc;
        }

        html[data-app-theme="dark"] .bulletin-status {
            background: #123b2a;
            color: #86efac;
        }

        /* =========================================
       THEME ULTRA PRO
    ========================================= */

        html[data-app-theme="ultra-pro"] .parent-notes-page {
            --notes-primary: #60a5fa;
            --notes-bg: #17243a;
            --notes-card: #101d32;
            --notes-text: #eaf1fb;
            --notes-muted: #a6b8d0;
            --notes-border: #30435e;
        }

        html[data-app-theme="ultra-pro"] .selected-child {
            background: #172b48;
            border-color: #304b70;
        }

        html[data-app-theme="ultra-pro"] .selected-child-info strong {
            color: #dbeafe;
        }

        html[data-app-theme="ultra-pro"] .bulletin-status {
            background: #123b2a;
            color: #86efac;
        }

        /* =========================================
       THEME ÉMERAUDE
    ========================================= */

        html[data-app-theme="emerald"] .parent-notes-page {
            --notes-primary: #059669;
            --notes-navy: #064e3b;
        }

        html[data-app-theme="emerald"] .notes-hero {
            background: linear-gradient(120deg, #064e3b, #047857, #10b981);
        }

        html[data-app-theme="emerald"] .notes-hero h2 i,
        html[data-app-theme="emerald"] .notes-eyebrow {
            color: #a7f3d0;
        }

        html[data-app-theme="emerald"] .section-heading-icon.blue,
        html[data-app-theme="emerald"] .periode-icon {
            background: #d1fae5;
            color: #047857;
        }

        /* =========================================
       THEME CRÈME PRESTIGE
    ========================================= */

        html[data-app-theme="warm"] .parent-notes-page {
            --notes-primary: #a87932;
            --notes-navy: #594126;
            --notes-bg: #faf5eb;
            --notes-card: #fffdf8;
            --notes-text: #493a29;
            --notes-muted: #8b7961;
            --notes-border: #eadfc9;
        }

        html[data-app-theme="warm"] .notes-hero {
            background: linear-gradient(120deg, #49351f, #76552e, #a87932);
        }

        html[data-app-theme="warm"] .notes-hero h2 i,
        html[data-app-theme="warm"] .notes-eyebrow {
            color: #f5d99e;
        }

        html[data-app-theme="warm"] .section-heading-icon.blue,
        html[data-app-theme="warm"] .periode-icon {
            background: #f5ead5;
            color: #946c2f;
        }

        html[data-app-theme="warm"] .selected-child {
            background: #faf2e3;
            border-color: #eadfc9;
        }

        html[data-app-theme="warm"] .selected-child-info strong {
            color: #594126;
        }
    </style>

@endsection
