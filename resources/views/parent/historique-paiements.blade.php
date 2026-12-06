@extends('layouts.app')

@section('content')

    <div class="container-fluid py-4 parent-historique-page">

        @php
            $paiementsValides = $paiements->where('statut', 'valide');
            $totalValide = $paiementsValides->sum('montant_total');
            $totalAnnule = $paiements->where('statut', 'annule')->sum('montant_total');
            $nombreAnnule = $paiements->where('statut', 'annule')->count();
        @endphp

        {{-- EN-TÊTE --}}
        <div class="history-hero mb-4">
            <div class="history-hero-content">
                <div class="history-icon">
                    <i class="fas fa-receipt"></i>
                </div>

                <div>
                    <span class="history-eyebrow">ESPACE PARENT</span>
                    <h2>Historique des paiements</h2>
                    <p>Retrouvez et consultez tous les paiements scolaires de vos enfants.</p>
                </div>
            </div>

            <a href="{{ route('parent.dashboard') }}" class="history-back">
                <i class="fas fa-arrow-left me-2"></i> Retour
            </a>
        </div>

        {{-- STATISTIQUES --}}
        <div class="row g-3 mb-4">

            <div class="col-12 col-sm-6 col-xl-3">
                <div class="history-stat">
                    <div class="stat-icon blue"><i class="fas fa-receipt"></i></div>
                    <div>
                        <span>Nombre de paiements</span>
                        <h3>{{ $paiements->count() }}</h3>
                        <small>Tous statuts confondus</small>
                    </div>
                </div>
            </div>

            <div class="col-12 col-sm-6 col-xl-3">
                <div class="history-stat">
                    <div class="stat-icon green"><i class="fas fa-check-circle"></i></div>
                    <div>
                        <span>Paiements validés</span>
                        <h3>{{ $paiementsValides->count() }}</h3>
                        <small>Transactions confirmées</small>
                    </div>
                </div>
            </div>

            <div class="col-12 col-sm-6 col-xl-3">
                <div class="history-stat">
                    <div class="stat-icon emerald"><i class="fas fa-wallet"></i></div>
                    <div>
                        <span>Total validé</span>
                        <h3 class="stat-amount">
                            {{ number_format((float) $totalValide, 0, ',', ' ') }} <small>Ar</small>
                        </h3>
                        <small>Montant réellement encaissé</small>
                    </div>
                </div>
            </div>

            <div class="col-12 col-sm-6 col-xl-3">
                <div class="history-stat">
                    <div class="stat-icon red"><i class="fas fa-ban"></i></div>
                    <div>
                        <span>Total annulé</span>
                        <h3 class="stat-amount text-danger">
                            {{ number_format((float) $totalAnnule, 0, ',', ' ') }} <small>Ar</small>
                        </h3>
                        <small>{{ $nombreAnnule }} paiement(s) annulé(s)</small>
                    </div>
                </div>
            </div>

        </div>

        {{-- HISTORIQUE --}}
        <div class="history-main-card">

            <div class="history-card-header">
                <div class="d-flex align-items-center gap-3">
                    <div class="history-header-icon">
                        <i class="fas fa-history"></i>
                    </div>
                    <div>
                        <h5>Détail de l'historique</h5>
                        <p>Les paiements sont regroupés par enfant.</p>
                    </div>
                </div>

                <span class="history-total-badge">
                    {{ $paiements->count() }} opération(s)
                </span>
            </div>

            <div class="history-card-body">

                @forelse($eleves as $eleve)
                    @php
                        $paiementsEleve = $paiements->where('eleve_id', $eleve->id);
                        $totalEleve = $paiementsEleve->where('statut', 'valide')->sum('montant_total');
                    @endphp

                    <section class="history-child">

                        {{-- IDENTITÉ ENFANT --}}
                        <div class="child-heading">

                            <div class="child-identity">
                                <div class="child-avatar">
                                    <i class="fas fa-user-graduate"></i>
                                </div>

                                <div>
                                    <h6>{{ $eleve->nom }} {{ $eleve->prenom }}</h6>
                                    <span>
                                        <i class="fas fa-school me-1"></i>
                                        {{ $eleve->classe->nom ?? 'Classe non renseignée' }}
                                    </span>
                                </div>
                            </div>

                            <div class="child-payment-summary">
                                <span class="child-count">
                                    <i class="fas fa-receipt me-1"></i>
                                    {{ $paiementsEleve->count() }} paiement(s)
                                </span>

                                <div class="child-total">
                                    <small>Total validé</small>
                                    <strong>
                                        {{ number_format((float) $totalEleve, 0, ',', ' ') }} Ar
                                    </strong>
                                </div>
                            </div>

                        </div>

                        {{-- TABLEAU DES PAIEMENTS --}}
                        @if ($paiementsEleve->isEmpty())
                            <div class="history-empty-child">
                                <div class="empty-icon">
                                    <i class="fas fa-receipt"></i>
                                </div>
                                <div>
                                    <strong>Aucun paiement enregistré</strong>
                                    <p>Il n'y a encore aucun paiement pour cet enfant.</p>
                                </div>
                            </div>
                        @else
                            <div class="history-table-wrapper">
                                <table class="table table-hover align-middle history-table">

                                    <thead>
                                        <tr>
                                            <th>Numéro</th>
                                            <th>Date</th>
                                            <th>Montant</th>
                                            <th>Mode de paiement</th>
                                            <th>Frais concernés</th>
                                            <th>Statut</th>
                                        </tr>
                                    </thead>

                                    <tbody>
                                        @foreach ($paiementsEleve as $paiement)
                                            <tr>

                                                <td>
                                                    <span class="payment-number">
                                                        {{ $paiement->numero_paiement }}
                                                    </span>
                                                </td>

                                                <td>
                                                    <span class="payment-date">
                                                        <i class="far fa-calendar-alt me-1"></i>
                                                        {{ $paiement->date_paiement ? $paiement->date_paiement->format('d/m/Y H:i') : '—' }}
                                                    </span>
                                                </td>

                                                <td>
                                                    <strong class="payment-amount">
                                                        {{ number_format((float) $paiement->montant_total, 0, ',', ' ') }}
                                                        Ar
                                                    </strong>
                                                </td>

                                                <td>
                                                    <span class="payment-mode">
                                                        <i class="fas fa-wallet me-1"></i>
                                                        {{ $paiement->mode_paiement ? ucfirst(str_replace('_', ' ', $paiement->mode_paiement)) : '—' }}
                                                    </span>
                                                </td>

                                                <td>
                                                    <div class="payment-details">
                                                        @forelse($paiement->details as $detail)
                                                            <div class="payment-detail-item">
                                                                <span>
                                                                    {{ $detail->eleveFrais->libelle ?? 'Frais scolaire' }}
                                                                </span>
                                                                <strong>
                                                                    {{ number_format((float) $detail->montant_paye, 0, ',', ' ') }}
                                                                    Ar
                                                                </strong>
                                                            </div>
                                                        @empty
                                                            <span class="text-muted small">Non détaillé</span>
                                                        @endforelse
                                                    </div>
                                                </td>

                                                <td>
                                                    @if ($paiement->statut === 'valide')
                                                        <span class="payment-status validated">
                                                            <i class="fas fa-check-circle"></i>
                                                            Validé
                                                        </span>
                                                    @else
                                                        <span class="payment-status cancelled">
                                                            <i class="fas fa-times-circle"></i>
                                                            Annulé
                                                        </span>
                                                    @endif
                                                </td>

                                            </tr>
                                        @endforeach
                                    </tbody>

                                </table>
                            </div>
                        @endif

                    </section>

                    @if (!$loop->last)
                        <div class="history-separator"></div>
                    @endif

                @empty

                    <div class="history-empty">
                        <div class="empty-icon-large">
                            <i class="fas fa-user-graduate"></i>
                        </div>
                        <h5>Aucun enfant associé</h5>
                        <p>Aucun enfant n'est actuellement lié à votre compte parent.</p>
                    </div>
                @endforelse

            </div>
        </div>

        {{-- INFORMATION --}}
        <div class="history-information mt-4">
            <div class="information-icon">
                <i class="fas fa-info-circle"></i>
            </div>
            <div>
                <strong>Information importante</strong>
                <p>
                    Cette page est réservée à la consultation. Pour toute question concernant
                    un paiement, veuillez contacter l'administration de l'établissement.
                </p>
            </div>
        </div>

    </div>

    <style>
        /* =====================================================
       BASE
    ===================================================== */

        .parent-historique-page {
            --h-bg: #f5f7fb;
            --h-card: #ffffff;
            --h-text: #24324a;
            --h-muted: #7b879b;
            --h-border: #e5eaf2;
            --h-table-head: #f1f5fa;
            --h-table-row: #ffffff;
            --h-table-hover: #f5f8ff;
            --h-soft: #edf3ff;
            --h-primary: #2563eb;
            color: var(--h-text);
        }

        .parent-historique-page .history-hero {
            background: linear-gradient(120deg, #102544, #174b88 65%, #2563eb);
            border-radius: 20px;
            padding: 27px 30px;
            color: #fff;
            display: flex;
            justify-content: space-between;
            align-items: center;
            gap: 20px;
            box-shadow: 0 12px 30px rgba(20, 57, 105, .18);
        }

        .parent-historique-page .history-hero-content {
            display: flex;
            align-items: center;
            gap: 18px;
        }

        .parent-historique-page .history-icon {
            width: 62px;
            height: 62px;
            border-radius: 17px;
            display: grid;
            place-items: center;
            background: rgba(255, 255, 255, .14);
            border: 1px solid rgba(255, 255, 255, .2);
            font-size: 26px;
            flex-shrink: 0;
        }

        .parent-historique-page .history-eyebrow {
            display: block;
            font-size: 10px;
            font-weight: 800;
            letter-spacing: 2px;
            color: #bcd5ff;
            margin-bottom: 5px;
        }

        .parent-historique-page .history-hero h2 {
            font-size: 25px;
            font-weight: 800;
            margin: 0 0 5px;
            color: #fff;
        }

        .parent-historique-page .history-hero p {
            color: rgba(255, 255, 255, .76);
            margin: 0;
            font-size: 13px;
        }

        .parent-historique-page .history-back {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            padding: 11px 17px;
            color: #fff;
            border: 1px solid rgba(255, 255, 255, .35);
            background: rgba(255, 255, 255, .10);
            border-radius: 11px;
            text-decoration: none;
            font-weight: 700;
            font-size: 13px;
            white-space: nowrap;
            transition: .2s ease;
        }

        .parent-historique-page .history-back:hover {
            background: #fff;
            color: #174b88;
        }

        /* STATISTIQUES */

        .parent-historique-page .history-stat {
            height: 100%;
            min-height: 125px;
            display: flex;
            align-items: center;
            gap: 15px;
            padding: 20px;
            background: var(--h-card);
            color: var(--h-text);
            border: 1px solid var(--h-border);
            border-radius: 16px;
            box-shadow: 0 8px 28px rgba(20, 43, 82, .07);
            transition: .2s ease;
        }

        .parent-historique-page .history-stat:hover {
            transform: translateY(-3px);
        }

        .parent-historique-page .stat-icon {
            width: 49px;
            height: 49px;
            border-radius: 14px;
            display: grid;
            place-items: center;
            font-size: 19px;
            flex-shrink: 0;
        }

        .parent-historique-page .stat-icon.blue {
            color: #2563eb;
            background: #eaf1ff;
        }

        .parent-historique-page .stat-icon.green {
            color: #15945c;
            background: #e7f8ef;
        }

        .parent-historique-page .stat-icon.emerald {
            color: #079b84;
            background: #e2f8f3;
        }

        .parent-historique-page .stat-icon.red {
            color: #dc3545;
            background: #fff0f1;
        }

        .parent-historique-page .history-stat span {
            display: block;
            color: var(--h-muted);
            font-size: 12px;
            font-weight: 600;
            margin-bottom: 5px;
        }

        .parent-historique-page .history-stat h3 {
            font-size: 25px;
            font-weight: 850;
            margin: 0;
            color: var(--h-text);
        }

        .parent-historique-page .history-stat h3.text-danger {
            color: #dc3545 !important;
        }

        .parent-historique-page .history-stat h3.stat-amount {
            font-size: 20px;
            white-space: nowrap;
        }

        .parent-historique-page .history-stat h3 small {
            font-size: 12px;
            font-weight: 700;
        }

        .parent-historique-page .history-stat small {
            display: block;
            color: var(--h-muted);
            font-size: 10px;
            margin-top: 5px;
        }

        /* CARTE HISTORIQUE */

        .parent-historique-page .history-main-card {
            background: var(--h-card);
            color: var(--h-text);
            border: 1px solid var(--h-border);
            border-radius: 18px;
            overflow: hidden;
            box-shadow: 0 8px 28px rgba(20, 43, 82, .07);
        }

        .parent-historique-page .history-card-header {
            padding: 20px 24px;
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 15px;
            background: var(--h-card);
            border-bottom: 1px solid var(--h-border);
        }

        .parent-historique-page .history-header-icon {
            width: 43px;
            height: 43px;
            border-radius: 13px;
            display: grid;
            place-items: center;
            background: #eaf1ff;
            color: #2563eb;
            font-size: 18px;
        }

        .parent-historique-page .history-card-header h5 {
            font-size: 16px;
            font-weight: 800;
            color: var(--h-text);
            margin: 0 0 4px;
        }

        .parent-historique-page .history-card-header p {
            font-size: 11px;
            color: var(--h-muted);
            margin: 0;
        }

        .parent-historique-page .history-total-badge {
            background: #eaf1ff;
            color: #2563eb;
            padding: 8px 13px;
            border-radius: 30px;
            font-size: 11px;
            font-weight: 800;
            white-space: nowrap;
        }

        .parent-historique-page .history-card-body {
            padding: 24px;
            background: var(--h-card);
        }

        /* ENFANT */

        .parent-historique-page .history-child {
            min-width: 0;
        }

        .parent-historique-page .child-heading {
            display: flex;
            justify-content: space-between;
            align-items: center;
            gap: 15px;
            margin-bottom: 17px;
        }

        .parent-historique-page .child-identity {
            display: flex;
            align-items: center;
            gap: 13px;
        }

        .parent-historique-page .child-avatar {
            width: 47px;
            height: 47px;
            display: grid;
            place-items: center;
            border-radius: 14px;
            background: #e5efff;
            color: #2563eb;
            font-size: 20px;
        }

        .parent-historique-page .child-identity h6 {
            font-size: 15px;
            font-weight: 850;
            color: var(--h-text);
            margin: 0 0 5px;
        }

        .parent-historique-page .child-identity span {
            font-size: 11px;
            color: var(--h-muted);
        }

        .parent-historique-page .child-payment-summary {
            display: flex;
            align-items: center;
            gap: 17px;
        }

        .parent-historique-page .child-count {
            padding: 8px 12px;
            border-radius: 30px;
            background: #eaf1ff;
            color: #2563eb;
            font-size: 11px;
            font-weight: 800;
            white-space: nowrap;
        }

        .parent-historique-page .child-total {
            text-align: right;
        }

        .parent-historique-page .child-total small {
            display: block;
            color: var(--h-muted);
            font-size: 10px;
            margin-bottom: 3px;
        }

        .parent-historique-page .child-total strong {
            font-size: 14px;
            color: #15945c;
            font-weight: 850;
            white-space: nowrap;
        }

        .parent-historique-page .history-separator {
            height: 1px;
            background: var(--h-border);
            margin: 27px 0;
        }

        /* =====================================================
       TABLEAU : FONDS ET TEXTES EXPLICITEMENT CONTRÔLÉS
    ===================================================== */

        .parent-historique-page .history-table-wrapper {
            width: 100%;
            overflow-x: auto;
            border: 1px solid var(--h-border);
            border-radius: 13px;
            background: var(--h-card);
        }

        .parent-historique-page table.history-table {
            width: 100%;
            min-width: 1000px;
            margin: 0;
            color: var(--h-text) !important;
            background-color: var(--h-card) !important;
            border-color: var(--h-border) !important;

            --bs-table-color: var(--h-text);
            --bs-table-bg: var(--h-card);
            --bs-table-border-color: var(--h-border);
            --bs-table-striped-color: var(--h-text);
            --bs-table-striped-bg: var(--h-bg);
            --bs-table-hover-color: var(--h-text);
            --bs-table-hover-bg: var(--h-table-hover);
        }

        .parent-historique-page .history-table thead,
        .parent-historique-page .history-table thead tr {
            background: var(--h-table-head) !important;
        }

        .parent-historique-page .history-table thead th {
            background: var(--h-table-head) !important;
            color: var(--h-muted) !important;
            font-size: 10px;
            font-weight: 850;
            text-transform: uppercase;
            letter-spacing: .45px;
            padding: 14px 13px;
            border-bottom: 1px solid var(--h-border) !important;
            border-color: var(--h-border) !important;
            white-space: nowrap;
            box-shadow: none !important;
        }

        .parent-historique-page .history-table tbody,
        .parent-historique-page .history-table tbody tr {
            background: var(--h-table-row) !important;
        }

        .parent-historique-page .history-table tbody td {
            background: var(--h-table-row) !important;
            color: var(--h-text) !important;
            padding: 14px 13px;
            border-bottom: 1px solid var(--h-border) !important;
            border-color: var(--h-border) !important;
            font-size: 12px;
            vertical-align: middle;
            box-shadow: none !important;
        }

        .parent-historique-page .history-table tbody tr:last-child td {
            border-bottom: 0 !important;
        }

        .parent-historique-page .history-table.table-hover tbody tr:hover>* {
            background: var(--h-table-hover) !important;
            color: var(--h-text) !important;
            --bs-table-bg-state: var(--h-table-hover);
            --bs-table-color-state: var(--h-text);
        }

        .parent-historique-page .payment-number {
            color: #2563eb !important;
            font-weight: 800;
            white-space: nowrap;
        }

        .parent-historique-page .payment-date {
            color: var(--h-muted) !important;
            font-size: 11px;
            white-space: nowrap;
        }

        .parent-historique-page .payment-amount {
            color: var(--h-text) !important;
            font-weight: 850;
            white-space: nowrap;
        }

        .parent-historique-page .payment-mode {
            color: var(--h-muted) !important;
            white-space: nowrap;
            font-size: 11px;
        }

        .parent-historique-page .payment-details {
            min-width: 140px;
        }

        .parent-historique-page .payment-detail-item {
            display: flex;
            flex-direction: column;
            gap: 3px;
            padding: 4px 0;
        }

        .parent-historique-page .payment-detail-item+.payment-detail-item {
            border-top: 1px dashed var(--h-border);
        }

        .parent-historique-page .payment-detail-item span {
            font-size: 11px;
            color: var(--h-text) !important;
            font-weight: 650;
        }

        .parent-historique-page .payment-detail-item strong {
            font-size: 11px;
            color: var(--h-muted) !important;
        }

        .parent-historique-page .payment-status {
            display: inline-flex;
            align-items: center;
            gap: 6px;
            padding: 7px 11px;
            border-radius: 30px;
            font-size: 10px;
            font-weight: 850;
            white-space: nowrap;
        }

        .parent-historique-page .payment-status.validated {
            color: #14804d !important;
            background: #e4f7ed !important;
        }

        .parent-historique-page .payment-status.cancelled {
            color: #c52d3c !important;
            background: #fff0f1 !important;
        }

        /* ÉTATS VIDES */

        .parent-historique-page .history-empty-child {
            display: flex;
            align-items: center;
            gap: 14px;
            padding: 20px;
            border: 1px dashed var(--h-border);
            border-radius: 13px;
            background: var(--h-bg);
        }

        .parent-historique-page .empty-icon {
            width: 42px;
            height: 42px;
            display: grid;
            place-items: center;
            border-radius: 12px;
            background: #edf1f7;
            color: #8290a5;
            font-size: 17px;
            flex-shrink: 0;
        }

        .parent-historique-page .history-empty-child strong {
            display: block;
            color: var(--h-text);
            font-size: 12px;
            margin-bottom: 4px;
        }

        .parent-historique-page .history-empty-child p {
            color: var(--h-muted);
            font-size: 11px;
            margin: 0;
        }

        .parent-historique-page .history-empty {
            padding: 55px 20px;
            text-align: center;
        }

        .parent-historique-page .empty-icon-large {
            width: 75px;
            height: 75px;
            border-radius: 22px;
            display: grid;
            place-items: center;
            margin: 0 auto 18px;
            background: #edf3ff;
            color: #2563eb;
            font-size: 30px;
        }

        .parent-historique-page .history-empty h5 {
            color: var(--h-text);
            font-size: 17px;
            font-weight: 850;
        }

        .parent-historique-page .history-empty p {
            color: var(--h-muted);
            font-size: 12px;
            margin: 0;
        }

        /* INFORMATION */

        .parent-historique-page .history-information {
            display: flex;
            align-items: flex-start;
            gap: 13px;
            padding: 17px 20px;
            border-radius: 14px;
            background: #edf5ff;
            border: 1px solid #dceaff;
        }

        .parent-historique-page .information-icon {
            color: #2563eb;
            font-size: 19px;
            padding-top: 2px;
        }

        .parent-historique-page .history-information strong {
            display: block;
            color: #174b88;
            font-size: 12px;
            font-weight: 850;
            margin-bottom: 4px;
        }

        .parent-historique-page .history-information p {
            color: #536b8a;
            font-size: 11px;
            margin: 0;
            line-height: 1.6;
        }

        /* =====================================================
       MODE SOMBRE : FORCER TOUS LES FONDS
    ===================================================== */

        html[data-app-theme="dark"] .parent-historique-page {
            --h-bg: #111c2d;
            --h-card: #172438;
            --h-text: #e5edf8;
            --h-muted: #a5b4c9;
            --h-border: #304158;
            --h-table-head: #22334b;
            --h-table-row: #172438;
            --h-table-hover: #263a54;
            --h-soft: #233d60;
            --h-primary: #8dbaff;
            color: #e5edf8 !important;
        }

        html[data-app-theme="dark"] .parent-historique-page .history-stat,
        html[data-app-theme="dark"] .parent-historique-page .history-main-card,
        html[data-app-theme="dark"] .parent-historique-page .history-card-header,
        html[data-app-theme="dark"] .parent-historique-page .history-card-body,
        html[data-app-theme="dark"] .parent-historique-page .history-table-wrapper {
            background-color: #172438 !important;
            color: #e5edf8 !important;
            border-color: #304158 !important;
        }

        html[data-app-theme="dark"] .parent-historique-page .history-stat span,
        html[data-app-theme="dark"] .parent-historique-page .history-stat small,
        html[data-app-theme="dark"] .parent-historique-page .history-card-header p,
        html[data-app-theme="dark"] .parent-historique-page .child-identity span,
        html[data-app-theme="dark"] .parent-historique-page .child-total small,
        html[data-app-theme="dark"] .parent-historique-page .payment-date,
        html[data-app-theme="dark"] .parent-historique-page .payment-mode {
            color: #a5b4c9 !important;
        }

        html[data-app-theme="dark"] .parent-historique-page .history-stat h3,
        html[data-app-theme="dark"] .parent-historique-page .history-card-header h5,
        html[data-app-theme="dark"] .parent-historique-page .child-identity h6,
        html[data-app-theme="dark"] .parent-historique-page .payment-amount,
        html[data-app-theme="dark"] .parent-historique-page .history-empty h5 {
            color: #e5edf8 !important;
        }

        html[data-app-theme="dark"] .parent-historique-page .history-header-icon,
        html[data-app-theme="dark"] .parent-historique-page .history-total-badge,
        html[data-app-theme="dark"] .parent-historique-page .child-count,
        html[data-app-theme="dark"] .parent-historique-page .child-avatar {
            background: #263e5d !important;
            color: #9cc5ff !important;
        }

        html[data-app-theme="dark"] .parent-historique-page .stat-icon.blue,
        html[data-app-theme="dark"] .parent-historique-page .stat-icon.green,
        html[data-app-theme="dark"] .parent-historique-page .stat-icon.emerald,
        html[data-app-theme="dark"] .parent-historique-page .stat-icon.red {
            background: #26364d !important;
        }

        html[data-app-theme="dark"] .parent-historique-page table.history-table,
        html[data-app-theme="dark"] .parent-historique-page .history-table thead,
        html[data-app-theme="dark"] .parent-historique-page .history-table thead tr,
        html[data-app-theme="dark"] .parent-historique-page .history-table tbody,
        html[data-app-theme="dark"] .parent-historique-page .history-table tbody tr,
        html[data-app-theme="dark"] .parent-historique-page .history-table tbody td {
            background-color: #172438 !important;
            color: #e5edf8 !important;
            border-color: #304158 !important;
        }

        html[data-app-theme="dark"] .parent-historique-page .history-table thead th {
            background-color: #22334b !important;
            color: #c5d6ec !important;
            border-color: #304158 !important;
        }

        html[data-app-theme="dark"] .parent-historique-page .history-table.table-hover tbody tr:hover>* {
            background-color: #263a54 !important;
            color: #f0f5fc !important;
        }

        html[data-app-theme="dark"] .parent-historique-page .payment-number {
            color: #91baff !important;
        }

        html[data-app-theme="dark"] .parent-historique-page .payment-detail-item span {
            color: #e5edf8 !important;
        }

        html[data-app-theme="dark"] .parent-historique-page .payment-detail-item strong {
            color: #a5b4c9 !important;
        }

        html[data-app-theme="dark"] .parent-historique-page .history-empty-child,
        html[data-app-theme="dark"] .parent-historique-page .empty-icon {
            background: #1e3048 !important;
            border-color: #304158 !important;
            color: #b2c3d9 !important;
        }

        html[data-app-theme="dark"] .parent-historique-page .history-empty-child strong,
        html[data-app-theme="dark"] .parent-historique-page .history-empty-child p,
        html[data-app-theme="dark"] .parent-historique-page .history-empty p {
            color: #a5b4c9 !important;
        }

        html[data-app-theme="dark"] .parent-historique-page .empty-icon-large {
            background: #263e5d !important;
            color: #9cc5ff !important;
        }

        html[data-app-theme="dark"] .parent-historique-page .history-information {
            background: #1b304b !important;
            border-color: #304b6b !important;
        }

        html[data-app-theme="dark"] .parent-historique-page .history-information strong,
        html[data-app-theme="dark"] .parent-historique-page .information-icon {
            color: #9cc5ff !important;
        }

        html[data-app-theme="dark"] .parent-historique-page .history-information p {
            color: #b3c8e3 !important;
        }

        /* =====================================================
       ULTRA PRO
    ===================================================== */

        html[data-app-theme="ultra-pro"] .parent-historique-page {
            --h-bg: #111b2c;
            --h-card: #18253a;
            --h-text: #edf1f7;
            --h-muted: #a3afc0;
            --h-border: #344158;
            --h-table-head: #24334a;
            --h-table-row: #18253a;
            --h-table-hover: #293b53;
        }

        html[data-app-theme="ultra-pro"] .parent-historique-page .history-hero {
            background: linear-gradient(120deg, #0a1426, #1c2d49);
            border: 1px solid #b58c48;
        }

        html[data-app-theme="ultra-pro"] .parent-historique-page .history-eyebrow,
        html[data-app-theme="ultra-pro"] .parent-historique-page .history-icon {
            color: #e4c47e;
        }

        html[data-app-theme="ultra-pro"] .parent-historique-page .history-back {
            border-color: #b58c48;
            color: #f1d69b;
        }

        html[data-app-theme="ultra-pro"] .parent-historique-page .history-back:hover {
            background: #d4ad62;
            color: #142035;
        }

        html[data-app-theme="ultra-pro"] .parent-historique-page .history-stat,
        html[data-app-theme="ultra-pro"] .parent-historique-page .history-main-card,
        html[data-app-theme="ultra-pro"] .parent-historique-page .history-card-header,
        html[data-app-theme="ultra-pro"] .parent-historique-page .history-card-body,
        html[data-app-theme="ultra-pro"] .parent-historique-page .history-table-wrapper {
            background: #18253a !important;
            color: #edf1f7 !important;
            border-color: #344158 !important;
        }

        html[data-app-theme="ultra-pro"] .parent-historique-page .history-table thead th {
            background: #24334a !important;
            color: #e1c27f !important;
        }

        html[data-app-theme="ultra-pro"] .parent-historique-page table.history-table,
        html[data-app-theme="ultra-pro"] .parent-historique-page .history-table tbody,
        html[data-app-theme="ultra-pro"] .parent-historique-page .history-table tbody tr,
        html[data-app-theme="ultra-pro"] .parent-historique-page .history-table tbody td {
            background: #18253a !important;
            color: #edf1f7 !important;
            border-color: #344158 !important;
        }

        html[data-app-theme="ultra-pro"] .parent-historique-page .history-table.table-hover tbody tr:hover>* {
            background: #293b53 !important;
            color: #fff !important;
        }

        html[data-app-theme="ultra-pro"] .parent-historique-page .history-header-icon,
        html[data-app-theme="ultra-pro"] .parent-historique-page .history-total-badge,
        html[data-app-theme="ultra-pro"] .parent-historique-page .child-count,
        html[data-app-theme="ultra-pro"] .parent-historique-page .child-avatar {
            background: #293c57 !important;
            color: #e5c57e !important;
        }

        html[data-app-theme="ultra-pro"] .parent-historique-page .history-empty-child,
        html[data-app-theme="ultra-pro"] .parent-historique-page .empty-icon {
            background: #142238 !important;
            border-color: #344158 !important;
            color: #d4ad62 !important;
        }

        html[data-app-theme="ultra-pro"] .parent-historique-page .empty-icon-large {
            background: #293c57 !important;
            color: #e5c57e !important;
        }

        html[data-app-theme="ultra-pro"] .parent-historique-page .history-information {
            background: #1d2e46 !important;
            border-color: #3d4c61 !important;
        }

        html[data-app-theme="ultra-pro"] .parent-historique-page .history-information strong,
        html[data-app-theme="ultra-pro"] .parent-historique-page .information-icon {
            color: #e5c57e !important;
        }

        html[data-app-theme="ultra-pro"] .parent-historique-page .history-information p {
            color: #c0cad8 !important;
        }

        /* =====================================================
       ÉMERAUDE
    ===================================================== */

        html[data-app-theme="emerald"] .parent-historique-page {
            --h-primary: #07856d;
        }

        html[data-app-theme="emerald"] .parent-historique-page .history-hero {
            background: linear-gradient(120deg, #064c43, #07856d, #10a58a);
        }

        html[data-app-theme="emerald"] .parent-historique-page .history-header-icon,
        html[data-app-theme="emerald"] .parent-historique-page .history-total-badge,
        html[data-app-theme="emerald"] .parent-historique-page .child-count {
            background: #e1f6ef;
            color: #087c65;
        }

        html[data-app-theme="emerald"] .parent-historique-page .child-avatar,
        html[data-app-theme="emerald"] .parent-historique-page .empty-icon-large {
            background: #e1f6ef;
            color: #07856d;
        }

        html[data-app-theme="emerald"] .parent-historique-page .history-table thead th {
            background: #edf8f4 !important;
            color: #176e5c !important;
        }

        html[data-app-theme="emerald"] .parent-historique-page .history-information {
            background: #eaf8f2;
            border-color: #d1eee2;
        }

        html[data-app-theme="emerald"] .parent-historique-page .history-information strong,
        html[data-app-theme="emerald"] .parent-historique-page .information-icon {
            color: #087c65;
        }

        html[data-app-theme="emerald"] .parent-historique-page .history-information p {
            color: #477565;
        }

        /* =====================================================
       CRÈME PRESTIGE
    ===================================================== */

        html[data-app-theme="warm"] .parent-historique-page {
            --h-bg: #f8f3e9;
            --h-card: #fffdf8;
            --h-text: #514332;
            --h-muted: #8d7e68;
            --h-border: #eadfcb;
            --h-table-head: #f5eddf;
            --h-table-row: #fffdf8;
            --h-table-hover: #f9f1e4;
        }

        html[data-app-theme="warm"] .parent-historique-page .history-hero {
            background: linear-gradient(120deg, #59432d, #8b6842, #b18b5b);
        }

        html[data-app-theme="warm"] .parent-historique-page .history-header-icon,
        html[data-app-theme="warm"] .parent-historique-page .history-total-badge,
        html[data-app-theme="warm"] .parent-historique-page .child-count,
        html[data-app-theme="warm"] .parent-historique-page .child-avatar,
        html[data-app-theme="warm"] .parent-historique-page .empty-icon-large {
            background: #f2e8d6;
            color: #8a673d;
        }

        html[data-app-theme="warm"] .parent-historique-page .history-table thead th {
            background: #f5eddf !important;
            color: #725a3b !important;
        }

        html[data-app-theme="warm"] .parent-historique-page .history-information {
            background: #f7f0e3;
            border-color: #eadcc4;
        }

        html[data-app-theme="warm"] .parent-historique-page .history-information strong,
        html[data-app-theme="warm"] .parent-historique-page .information-icon {
            color: #86633c;
        }

        html[data-app-theme="warm"] .parent-historique-page .history-information p {
            color: #79694f;
        }

        /* RESPONSIVE */

        @media (max-width: 767.98px) {
            .parent-historique-page .history-hero {
                align-items: flex-start;
                flex-direction: column;
                padding: 22px;
            }

            .parent-historique-page .history-hero h2 {
                font-size: 20px;
            }

            .parent-historique-page .history-icon {
                width: 50px;
                height: 50px;
                font-size: 21px;
            }

            .parent-historique-page .history-back {
                width: 100%;
            }

            .parent-historique-page .history-card-header {
                padding: 17px;
                align-items: flex-start;
                flex-direction: column;
            }

            .parent-historique-page .history-card-body {
                padding: 17px;
            }

            .parent-historique-page .child-heading {
                align-items: flex-start;
                flex-direction: column;
            }

            .parent-historique-page .child-payment-summary {
                width: 100%;
                justify-content: space-between;
            }

            .parent-historique-page .history-stat {
                min-height: 105px;
                padding: 15px;
            }

            .parent-historique-page .history-stat h3 {
                font-size: 22px;
            }

            .parent-historique-page .history-stat h3.stat-amount {
                font-size: 18px;
            }
        }

        @media (max-width: 420px) {
            .parent-historique-page .history-hero-content {
                align-items: flex-start;
            }

            .parent-historique-page .history-hero h2 {
                font-size: 18px;
            }

            .parent-historique-page .history-hero p {
                font-size: 11px;
            }

            .parent-historique-page .child-payment-summary {
                align-items: flex-start;
                flex-direction: column;
            }

            .parent-historique-page .child-total {
                text-align: left;
            }
        }
    </style>

@endsection
