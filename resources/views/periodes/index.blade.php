@extends('layouts.app')

<style>
    /* =========================================================
       EDUMANAGE - GESTION DES PÉRIODES
    ========================================================= */

    .periodes-page {
        --p-navy: #0b1933;
        --p-blue: #2563eb;
        --p-gold: #f2cc70;
        --p-text: #17233b;
        --p-muted: #718096;
        --p-border: #e7ecf3;
        --p-card: #ffffff;
        --p-soft: #f5f7fb;

        padding: 24px;
        color: var(--p-text);
    }

    .periodes-page * {
        box-sizing: border-box;
    }

    /* HERO */

    .periodes-hero {
        position: relative;
        overflow: hidden;
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 24px;
        padding: 32px;
        margin-bottom: 25px;
        border-radius: 22px;
        color: #fff;
        background: linear-gradient(120deg, #0b1933 0%, #142d56 55%, #2454a5 100%);
        box-shadow: 0 12px 30px rgba(11, 25, 51, .16);
    }

    .periodes-hero::before,
    .periodes-hero::after {
        content: "";
        position: absolute;
        border-radius: 50%;
        pointer-events: none;
    }

    .periodes-hero::before {
        width: 260px;
        height: 260px;
        right: 100px;
        top: -150px;
        border: 35px solid rgba(255, 255, 255, .06);
    }

    .periodes-hero::after {
        width: 180px;
        height: 180px;
        right: -45px;
        bottom: -110px;
        background: rgba(242, 204, 112, .12);
    }

    .periodes-hero-content {
        position: relative;
        z-index: 1;
    }

    .periodes-eyebrow {
        display: inline-flex;
        align-items: center;
        gap: 8px;
        margin-bottom: 12px;
        color: var(--p-gold);
        font-size: 11px;
        font-weight: 800;
        letter-spacing: 1.8px;
        text-transform: uppercase;
    }

    .periodes-hero h1 {
        margin: 0 0 10px;
        color: #fff;
        font-size: clamp(25px, 3vw, 34px);
        font-weight: 850;
        letter-spacing: -.7px;
    }

    .periodes-hero p {
        margin: 0;
        max-width: 600px;
        color: rgba(255, 255, 255, .76);
        font-size: 14px;
        line-height: 1.7;
    }

    .periodes-hero-action {
        position: relative;
        z-index: 2;
        flex-shrink: 0;
    }

    .btn-periode-primary {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        gap: 9px;
        padding: 13px 20px;
        border: 0;
        border-radius: 12px;
        color: #17233b !important;
        background: linear-gradient(135deg, #ffe6a0, #f2cc70);
        font-size: 13px;
        font-weight: 800;
        text-decoration: none !important;
        box-shadow: 0 6px 18px rgba(0, 0, 0, .15);
        transition: .2s ease;
    }

    .btn-periode-primary:hover {
        transform: translateY(-2px);
        box-shadow: 0 10px 22px rgba(0, 0, 0, .2);
    }

    /* STATISTIQUES */

    .periodes-stats {
        display: grid;
        grid-template-columns: repeat(3, minmax(0, 1fr));
        gap: 18px;
        margin-bottom: 25px;
    }

    .periode-stat-card {
        display: flex;
        align-items: center;
        gap: 16px;
        min-height: 112px;
        padding: 20px;
        border: 1px solid var(--p-border);
        border-radius: 17px;
        background: var(--p-card);
        box-shadow: 0 5px 18px rgba(20, 40, 80, .045);
        transition: .2s ease;
    }

    .periode-stat-card:hover {
        transform: translateY(-3px);
        box-shadow: 0 10px 25px rgba(20, 40, 80, .08);
    }

    .periode-stat-icon {
        display: flex;
        align-items: center;
        justify-content: center;
        width: 52px;
        height: 52px;
        flex-shrink: 0;
        border-radius: 15px;
        font-size: 22px;
    }

    .periode-stat-icon.blue {
        color: #2563eb;
        background: #eaf1ff;
    }

    .periode-stat-icon.gold {
        color: #b7791f;
        background: #fff6df;
    }

    .periode-stat-icon.green {
        color: #15966a;
        background: #e5f8ef;
    }

    .periode-stat-label {
        margin-bottom: 5px;
        color: var(--p-muted);
        font-size: 12px;
        font-weight: 650;
    }

    .periode-stat-value {
        color: var(--p-text);
        font-size: 25px;
        font-weight: 850;
        line-height: 1.2;
    }

    .periode-stat-description {
        margin-top: 4px;
        color: var(--p-muted);
        font-size: 11px;
    }

    /* PANEL PRINCIPAL */

    .periodes-panel {
        overflow: hidden;
        border: 1px solid var(--p-border);
        border-radius: 19px;
        background: var(--p-card);
        box-shadow: 0 6px 22px rgba(20, 40, 80, .045);
    }

    .periodes-panel-header {
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 15px;
        padding: 22px 25px;
        border-bottom: 1px solid var(--p-border);
    }

    .periodes-panel-title {
        display: flex;
        align-items: center;
        gap: 12px;
    }

    .periodes-panel-title-icon {
        display: flex;
        align-items: center;
        justify-content: center;
        width: 42px;
        height: 42px;
        border-radius: 12px;
        color: #2563eb;
        background: #edf3ff;
        font-size: 19px;
    }

    .periodes-panel-title h2 {
        margin: 0;
        color: var(--p-text);
        font-size: 17px;
        font-weight: 800;
    }

    .periodes-panel-title p {
        margin: 4px 0 0;
        color: var(--p-muted);
        font-size: 12px;
    }

    .periode-count-badge {
        display: inline-flex;
        align-items: center;
        gap: 7px;
        padding: 8px 12px;
        border-radius: 30px;
        color: #2454a5;
        background: #edf3ff;
        font-size: 12px;
        font-weight: 800;
        white-space: nowrap;
    }

    /* TABLEAU */

    .periodes-table-wrapper {
        width: 100%;
        overflow-x: auto;
    }

    .periodes-table {
        width: 100%;
        min-width: 650px;
        margin: 0;
        border-collapse: collapse;
    }

    .periodes-table thead th {
        padding: 16px 22px;
        border-bottom: 1px solid var(--p-border);
        color: #718096;
        background: var(--p-soft);
        font-size: 10px;
        font-weight: 850;
        letter-spacing: .8px;
        text-align: left;
        text-transform: uppercase;
        white-space: nowrap;
    }

    .periodes-table tbody td {
        padding: 17px 22px;
        border-bottom: 1px solid var(--p-border);
        color: var(--p-text);
        font-size: 13px;
        vertical-align: middle;
    }

    .periodes-table tbody tr:last-child td {
        border-bottom: 0;
    }

    .periodes-table tbody tr {
        transition: background .18s ease;
    }

    .periodes-table tbody tr:hover {
        background: rgba(37, 99, 235, .035);
    }

    .periode-name {
        display: flex;
        align-items: center;
        gap: 12px;
        font-weight: 800;
    }

    .periode-name-icon {
        display: flex;
        align-items: center;
        justify-content: center;
        width: 38px;
        height: 38px;
        flex-shrink: 0;
        border-radius: 11px;
        color: #2563eb;
        background: #edf3ff;
        font-size: 16px;
    }

    .periode-date {
        display: inline-flex;
        align-items: center;
        gap: 8px;
        color: var(--p-muted);
        font-size: 12px;
        font-weight: 650;
        white-space: nowrap;
    }

    .periode-date i {
        color: #2563eb;
        font-size: 14px;
    }

    .periode-actions {
        display: flex;
        align-items: center;
        justify-content: flex-end;
        gap: 8px;
    }

    .periode-action-btn {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        width: 35px;
        height: 35px;
        border: 1px solid transparent;
        border-radius: 10px;
        font-size: 14px;
        text-decoration: none !important;
        transition: .2s ease;
        cursor: pointer;
    }

    .periode-action-edit {
        color: #2563eb;
        background: #edf3ff;
    }

    .periode-action-edit:hover {
        color: #fff;
        background: #2563eb;
    }

    .periode-action-delete {
        color: #dc3545;
        background: #fff0f0;
    }

    .periode-action-delete:hover {
        color: #fff;
        background: #dc3545;
    }

    /* ALERTES */

    .periode-alert {
        display: flex;
        align-items: center;
        gap: 10px;
        padding: 14px 17px;
        margin-bottom: 20px;
        border: 1px solid #bcebd2;
        border-radius: 12px;
        color: #137347;
        background: #eafaf1;
        font-size: 13px;
        font-weight: 650;
    }

    .periode-alert-error {
        border-color: #f5c2c7;
        color: #b02a37;
        background: #fff0f1;
    }

    /* AUCUNE DONNÉE */

    .periodes-empty {
        padding: 55px 20px;
        text-align: center;
    }

    .periodes-empty-icon {
        display: flex;
        align-items: center;
        justify-content: center;
        width: 75px;
        height: 75px;
        margin: 0 auto 18px;
        border-radius: 22px;
        color: #2563eb;
        background: #edf3ff;
        font-size: 30px;
    }

    .periodes-empty h3 {
        margin: 0 0 8px;
        color: var(--p-text);
        font-size: 17px;
        font-weight: 800;
    }

    .periodes-empty p {
        margin: 0 0 20px;
        color: var(--p-muted);
        font-size: 13px;
    }

    /* PAGINATION */

    .periodes-pagination {
        display: flex;
        justify-content: center;
        padding: 20px;
        border-top: 1px solid var(--p-border);
    }

    .periodes-pagination nav {
        display: flex;
        justify-content: center;
    }

    .periodes-pagination p {
        margin-bottom: 0;
    }

    /* MODE SOMBRE */

    html[data-app-theme="dark"] .periodes-page {
        --p-text: #edf3ff;
        --p-muted: #a5b3c9;
        --p-border: #293951;
        --p-card: #142238;
        --p-soft: #1a2b43;
    }

    html[data-app-theme="dark"] .periode-stat-icon.blue,
    html[data-app-theme="dark"] .periodes-panel-title-icon,
    html[data-app-theme="dark"] .periode-name-icon,
    html[data-app-theme="dark"] .periode-count-badge {
        background: #203b65;
        color: #9fc2ff;
    }

    html[data-app-theme="dark"] .periode-stat-icon.gold {
        background: #493c22;
        color: #f2cc70;
    }

    html[data-app-theme="dark"] .periode-stat-icon.green {
        background: #194333;
        color: #7ce0b1;
    }

    html[data-app-theme="dark"] .periode-action-edit {
        background: #203b65;
        color: #9fc2ff;
    }

    html[data-app-theme="dark"] .periode-action-delete {
        background: #492b35;
        color: #ff9eaa;
    }

    html[data-app-theme="dark"] .periodes-table thead th {
        color: #a5b3c9;
    }

    html[data-app-theme="dark"] .periodes-table tbody tr:hover {
        background: rgba(96, 165, 250, .07);
    }

    /* AUTRES APPARENCES */

    html[data-app-theme="ultra-pro"] .periodes-hero {
        background: linear-gradient(120deg, #071329, #123c75 60%, #2563eb);
    }

    html[data-app-theme="emerald"] .periodes-hero {
        background: linear-gradient(120deg, #073b32, #087f65 60%, #10a37f);
    }

    html[data-app-theme="emerald"] .periode-stat-icon.blue,
    html[data-app-theme="emerald"] .periode-name-icon,
    html[data-app-theme="emerald"] .periodes-panel-title-icon {
        color: #087f65;
        background: #e2f7ef;
    }

    html[data-app-theme="warm"] .periodes-hero {
        background: linear-gradient(120deg, #482a1c, #92532f 60%, #c17b43);
    }

    /* RESPONSIVE */

    @media (max-width: 900px) {
        .periodes-stats {
            grid-template-columns: repeat(2, minmax(0, 1fr));
        }
    }

    @media (max-width: 650px) {
        .periodes-page {
            padding: 14px;
        }

        .periodes-hero {
            align-items: flex-start;
            flex-direction: column;
            padding: 25px 21px;
        }

        .periodes-hero-action {
            width: 100%;
        }

        .btn-periode-primary {
            width: 100%;
        }

        .periodes-stats {
            grid-template-columns: 1fr;
            gap: 12px;
        }

        .periode-stat-card {
            min-height: 90px;
        }

        .periodes-panel-header {
            align-items: flex-start;
            flex-direction: column;
            padding: 18px;
        }

        .periodes-table thead th,
        .periodes-table tbody td {
            padding: 14px;
        }
    }
</style>

@php
    $listePeriodes =
        $periodes instanceof \Illuminate\Contracts\Pagination\Paginator
            ? collect($periodes->items())
            : collect($periodes);

    $nombrePeriodesAffichees = $listePeriodes->count();

    $nombrePeriodesTotal = method_exists($periodes, 'total') ? $periodes->total() : $nombrePeriodesAffichees;

    $nombrePeriodesCompletes = $listePeriodes
        ->filter(function ($periode) {
            return !empty($periode->date_debut) && !empty($periode->date_fin);
        })
        ->count();
@endphp

@section('content')

    <div class="periodes-page">

        {{-- HERO --}}
        <div class="periodes-hero">
            <div class="periodes-hero-content">
                <div class="periodes-eyebrow">
                    <i class="bi bi-calendar3"></i>
                    ESPACE SCOLARITÉ
                </div>

                <h1>Gestion des périodes</h1>

                <p>
                    Organisez le calendrier scolaire et gérez les différentes
                    périodes de votre établissement en toute simplicité.
                </p>
            </div>

            <div class="periodes-hero-action">
                <a href="{{ route('periodes.create') }}" class="btn-periode-primary">
                    <i class="bi bi-plus-circle-fill"></i>
                    Nouvelle période
                </a>
            </div>
        </div>

        {{-- ALERTES --}}
        @if (session('success'))
            <div class="periode-alert">
                <i class="bi bi-check-circle-fill"></i>
                {{ session('success') }}
            </div>
        @endif

        @if (session('error'))
            <div class="periode-alert periode-alert-error">
                <i class="bi bi-exclamation-circle-fill"></i>
                {{ session('error') }}
            </div>
        @endif

        {{-- STATISTIQUES --}}
        <div class="periodes-stats">

            <div class="periode-stat-card">
                <div class="periode-stat-icon blue">
                    <i class="bi bi-calendar-week"></i>
                </div>

                <div>
                    <div class="periode-stat-label">Périodes au total</div>
                    <div class="periode-stat-value">
                        {{ $nombrePeriodesTotal }}
                    </div>
                    <div class="periode-stat-description">
                        Enregistrées dans l'établissement
                    </div>
                </div>
            </div>

            <div class="periode-stat-card">
                <div class="periode-stat-icon gold">
                    <i class="bi bi-calendar-check"></i>
                </div>

                <div>
                    <div class="periode-stat-label">Périodes affichées</div>
                    <div class="periode-stat-value">
                        {{ $nombrePeriodesAffichees }}
                    </div>
                    <div class="periode-stat-description">
                        Sur cette page
                    </div>
                </div>
            </div>

            <div class="periode-stat-card">
                <div class="periode-stat-icon green">
                    <i class="bi bi-calendar2-range"></i>
                </div>

                <div>
                    <div class="periode-stat-label">Dates renseignées</div>
                    <div class="periode-stat-value">
                        {{ $nombrePeriodesCompletes }}
                    </div>
                    <div class="periode-stat-description">
                        Avec une date de début et de fin
                    </div>
                </div>
            </div>

        </div>

        {{-- LISTE DES PÉRIODES --}}
        <div class="periodes-panel">

            <div class="periodes-panel-header">

                <div class="periodes-panel-title">
                    <div class="periodes-panel-title-icon">
                        <i class="bi bi-list-ul"></i>
                    </div>

                    <div>
                        <h2>Liste des périodes</h2>
                        <p>Consultez et gérez les périodes scolaires.</p>
                    </div>
                </div>

                <div class="periode-count-badge">
                    <i class="bi bi-collection"></i>
                    {{ $nombrePeriodesTotal }} période(s)
                </div>

            </div>

            @if ($nombrePeriodesAffichees > 0)
                <div class="periodes-table-wrapper">

                    <table class="periodes-table">

                        <thead>
                            <tr>
                                <th>Nom de la période</th>
                                <th>Date de début</th>
                                <th>Date de fin</th>
                                <th style="text-align: right;">Actions</th>
                            </tr>
                        </thead>

                        <tbody>

                            @foreach ($periodes as $periode)
                                <tr>

                                    <td>
                                        <div class="periode-name">
                                            <div class="periode-name-icon">
                                                <i class="bi bi-calendar-event"></i>
                                            </div>

                                            <span>
                                                {{ $periode->nom }}
                                            </span>
                                        </div>
                                    </td>

                                    <td>
                                        <span class="periode-date">
                                            <i class="bi bi-calendar-plus"></i>

                                            @if ($periode->date_debut)
                                                {{ \Carbon\Carbon::parse($periode->date_debut)->format('d/m/Y') }}
                                            @else
                                                Non renseignée
                                            @endif
                                        </span>
                                    </td>

                                    <td>
                                        <span class="periode-date">
                                            <i class="bi bi-calendar-check"></i>

                                            @if ($periode->date_fin)
                                                {{ \Carbon\Carbon::parse($periode->date_fin)->format('d/m/Y') }}
                                            @else
                                                Non renseignée
                                            @endif
                                        </span>
                                    </td>

                                    <td>
                                        <div class="periode-actions">

                                            <a href="{{ route('periodes.edit', $periode->id) }}"
                                                class="periode-action-btn periode-action-edit"
                                                title="Modifier cette période" aria-label="Modifier">
                                                <i class="bi bi-pencil-square"></i>
                                            </a>

                                            <form action="{{ route('periodes.destroy', $periode->id) }}" method="POST"
                                                onsubmit="return confirm('Voulez-vous vraiment supprimer cette période ?');"
                                                style="display:inline;">
                                                @csrf
                                                @method('DELETE')

                                                <button type="submit" class="periode-action-btn periode-action-delete"
                                                    title="Supprimer cette période" aria-label="Supprimer">
                                                    <i class="bi bi-trash3"></i>
                                                </button>
                                            </form>

                                        </div>
                                    </td>

                                </tr>
                            @endforeach

                        </tbody>

                    </table>

                </div>

                {{-- PAGINATION --}}
                @if (method_exists($periodes, 'links'))
                    <div class="periodes-pagination">
                        {{ $periodes->appends(request()->query())->links() }}
                    </div>
                @endif
            @else
                <div class="periodes-empty">

                    <div class="periodes-empty-icon">
                        <i class="bi bi-calendar-x"></i>
                    </div>

                    <h3>Aucune période enregistrée</h3>

                    <p>
                        Vous n'avez pas encore créé de période scolaire.
                        Commencez par ajouter votre première période.
                    </p>

                    <a href="{{ route('periodes.create') }}" class="btn-periode-primary">
                        <i class="bi bi-plus-circle-fill"></i>
                        Ajouter une période
                    </a>

                </div>
            @endif

        </div>

    </div>

@endsection
