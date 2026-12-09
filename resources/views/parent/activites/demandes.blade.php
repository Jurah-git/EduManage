@extends('layouts.app')

@section('content')

    @php
        $nombreDemandes = $demandes->count();
    @endphp

    <style>
        .parent-demandes-page {
            --dem-primary: #2563eb;
            --dem-text: #24324a;
            --dem-muted: #718096;
            --dem-surface: #fff;
            --dem-soft: #f4f7fc;
            --dem-border: #e3eaf3;
            --dem-shadow: 0 10px 30px rgba(15, 35, 70, .07);
            color: var(--dem-text);
        }

        .parent-demandes-page .dem-hero {
            position: relative;
            overflow: hidden;
            padding: 30px;
            border-radius: 20px;
            color: #fff;
            background: linear-gradient(120deg, #10254b, #1d4e91 65%, #2563eb);
            box-shadow: 0 12px 30px rgba(18, 48, 94, .18);
        }

        .parent-demandes-page .dem-hero::after {
            content: "";
            position: absolute;
            width: 230px;
            height: 230px;
            right: -65px;
            top: -100px;
            border: 35px solid rgba(255, 255, 255, .07);
            border-radius: 50%;
        }

        .parent-demandes-page .dem-hero-content {
            position: relative;
            z-index: 1;
        }

        .parent-demandes-page .dem-icon {
            display: inline-flex;
            width: 54px;
            height: 54px;
            align-items: center;
            justify-content: center;
            border-radius: 16px;
            color: #f8d77d;
            background: rgba(255, 255, 255, .13);
            font-size: 23px;
            flex-shrink: 0;
        }

        .parent-demandes-page .dem-hero h2 {
            color: #fff;
            font-size: 25px;
            font-weight: 800;
            margin: 0;
        }

        .parent-demandes-page .dem-hero p {
            color: rgba(255, 255, 255, .78);
            margin: 7px 0 0;
            font-size: 13px;
        }

        .parent-demandes-page .dem-btn {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 9px;
            padding: 11px 17px;
            border-radius: 11px;
            font-weight: 700;
            text-decoration: none;
            transition: .2s ease;
            cursor: pointer;
        }

        .parent-demandes-page .dem-btn-primary {
            background: #fff;
            color: #17458d;
            border: 1px solid rgba(255, 255, 255, .5);
        }

        .parent-demandes-page .dem-btn-primary:hover {
            background: #f8d77d;
            color: #172b4d;
            transform: translateY(-2px);
        }

        .parent-demandes-page .dem-btn-outline {
            color: var(--dem-primary);
            border: 1px solid var(--dem-border);
            background: var(--dem-surface);
        }

        .parent-demandes-page .dem-btn-outline:hover {
            background: var(--dem-soft);
            border-color: var(--dem-primary);
        }

        .parent-demandes-page .dem-btn-cancel {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 7px;
            width: 100%;
            padding: 9px 12px;
            margin-top: 9px;
            border: 1px solid #fecaca;
            border-radius: 9px;
            background: #fff1f2;
            color: #be123c;
            font-size: 11px;
            font-weight: 800;
            transition: .2s ease;
            white-space: nowrap;
            cursor: pointer;
        }

        .parent-demandes-page .dem-btn-cancel:hover {
            background: #be123c;
            border-color: #be123c;
            color: #fff;
            transform: translateY(-1px);
        }

        .parent-demandes-page .dem-card {
            margin-top: 24px;
            overflow: hidden;
            border: 1px solid var(--dem-border);
            border-radius: 18px;
            background: var(--dem-surface);
            box-shadow: var(--dem-shadow);
        }

        .parent-demandes-page .dem-card-header {
            display: flex;
            align-items: center;
            justify-content: space-between;
            flex-wrap: wrap;
            gap: 12px;
            padding: 19px 23px;
            color: #fff;
            background: linear-gradient(110deg, #173b73, #2563eb);
        }

        .parent-demandes-page .dem-card-header h5 {
            margin: 0;
            color: #fff;
            font-weight: 800;
            font-size: 16px;
        }

        .parent-demandes-page .dem-card-header i {
            color: #f8d77d;
        }

        .parent-demandes-page .dem-count {
            padding: 6px 12px;
            border-radius: 30px;
            background: rgba(255, 255, 255, .16);
            color: #fff;
            font-size: 12px;
            font-weight: 700;
        }

        .parent-demandes-page .dem-card-body {
            padding: 22px;
        }

        .parent-demandes-page .dem-table {
            width: 100%;
            margin: 0;
            border-collapse: separate;
            border-spacing: 0;
            color: var(--dem-text);
            vertical-align: middle;
        }

        .parent-demandes-page .dem-table thead th {
            padding: 15px 13px;
            background: var(--dem-soft);
            color: var(--dem-muted);
            border-bottom: 1px solid var(--dem-border);
            font-size: 11px;
            font-weight: 800;
            text-transform: uppercase;
            letter-spacing: .5px;
            white-space: nowrap;
        }

        .parent-demandes-page .dem-table tbody td {
            padding: 16px 13px;
            border-bottom: 1px solid var(--dem-border);
            color: var(--dem-text);
            font-size: 13px;
            background: var(--dem-surface);
        }

        .parent-demandes-page .dem-table tbody tr:last-child td {
            border-bottom: 0;
        }

        .parent-demandes-page .dem-table tbody tr:hover td {
            background: var(--dem-soft);
        }

        .parent-demandes-page .dem-child {
            font-weight: 800;
        }

        .parent-demandes-page .dem-activity {
            display: flex;
            align-items: center;
            gap: 9px;
            font-weight: 700;
        }

        .parent-demandes-page .dem-activity-icon {
            display: inline-flex;
            width: 36px;
            height: 36px;
            align-items: center;
            justify-content: center;
            border-radius: 10px;
            background: rgba(37, 99, 235, .10);
            color: var(--dem-primary);
            flex-shrink: 0;
            font-size: 16px;
        }

        .parent-demandes-page .dem-price {
            font-weight: 800;
            white-space: nowrap;
        }

        .parent-demandes-page .dem-status {
            display: inline-flex;
            align-items: center;
            gap: 6px;
            padding: 7px 11px;
            border-radius: 30px;
            font-size: 11px;
            font-weight: 800;
            white-space: nowrap;
        }

        .parent-demandes-page .status-pending {
            color: #946200;
            background: #fff2cc;
        }

        .parent-demandes-page .status-accepted {
            color: #137447;
            background: #d9f7e8;
        }

        .parent-demandes-page .status-refused {
            color: #b42335;
            background: #ffe1e5;
        }

        .parent-demandes-page .status-cancelled {
            color: #64748b;
            background: #e9edf2;
        }

        .parent-demandes-page .status-other {
            color: var(--dem-text);
            background: var(--dem-soft);
        }

        .parent-demandes-page .dem-action-cell {
            min-width: 160px;
        }

        .parent-demandes-page .dem-empty {
            padding: 55px 20px;
            text-align: center;
        }

        .parent-demandes-page .dem-empty-icon {
            display: inline-flex;
            width: 76px;
            height: 76px;
            align-items: center;
            justify-content: center;
            border-radius: 24px;
            background: var(--dem-soft);
            color: var(--dem-muted);
            font-size: 32px;
            margin-bottom: 17px;
        }

        .parent-demandes-page .dem-empty h5 {
            color: var(--dem-text);
            font-weight: 800;
        }

        .parent-demandes-page .dem-empty p {
            color: var(--dem-muted);
            max-width: 430px;
            margin: 8px auto 20px;
        }

        .parent-demandes-page .dem-alert {
            margin-top: 20px;
            padding: 14px 18px;
            border-radius: 12px;
        }

        .parent-demandes-page .dem-back {
            margin-top: 20px;
        }

        /* Thème sombre */
        html[data-app-theme="dark"] .parent-demandes-page,
        html[data-app-theme="ultra-pro"] .parent-demandes-page {
            --dem-text: #e6edf8;
            --dem-muted: #a1aec2;
            --dem-surface: #17243a;
            --dem-soft: #202f47;
            --dem-border: #34445d;
            --dem-shadow: 0 10px 30px rgba(0, 0, 0, .18);
        }

        html[data-app-theme="dark"] .parent-demandes-page .dem-table thead th,
        html[data-app-theme="ultra-pro"] .parent-demandes-page .dem-table thead th {
            background: #202f47 !important;
            color: #b8c7dc !important;
            border-color: #34445d !important;
        }

        html[data-app-theme="dark"] .parent-demandes-page .dem-table tbody td,
        html[data-app-theme="ultra-pro"] .parent-demandes-page .dem-table tbody td {
            background: #17243a !important;
            color: #e6edf8 !important;
            border-color: #34445d !important;
        }

        html[data-app-theme="dark"] .parent-demandes-page .dem-table tbody tr:hover td,
        html[data-app-theme="ultra-pro"] .parent-demandes-page .dem-table tbody tr:hover td {
            background: #263750 !important;
        }

        html[data-app-theme="dark"] .parent-demandes-page .dem-btn-cancel,
        html[data-app-theme="ultra-pro"] .parent-demandes-page .dem-btn-cancel {
            background: #482432;
            border-color: #854052;
            color: #fecdd3;
        }

        html[data-app-theme="emerald"] .parent-demandes-page .dem-hero {
            background: linear-gradient(120deg, #064e3b, #047857 65%, #10b981);
        }

        html[data-app-theme="emerald"] .parent-demandes-page .dem-card-header {
            background: linear-gradient(110deg, #065f46, #059669);
        }

        html[data-app-theme="warm"] .parent-demandes-page {
            --dem-text: #51402d;
            --dem-muted: #89765e;
            --dem-surface: #fffaf0;
            --dem-soft: #f6eddd;
            --dem-border: #e9dcc5;
        }

        html[data-app-theme="warm"] .parent-demandes-page .dem-hero {
            background: linear-gradient(120deg, #59432c, #8a673b 65%, #b58a4d);
        }

        html[data-app-theme="warm"] .parent-demandes-page .dem-card-header {
            background: linear-gradient(110deg, #72532f, #a77b3e);
        }

        @media (max-width: 768px) {
            .parent-demandes-page .dem-hero {
                padding: 22px 18px;
            }

            .parent-demandes-page .dem-hero h2 {
                font-size: 21px;
            }

            .parent-demandes-page .dem-card-body {
                padding: 13px;
            }

            .parent-demandes-page .dem-card-header {
                padding: 16px;
            }

            .parent-demandes-page .dem-hero .dem-btn {
                width: 100%;
            }

            .parent-demandes-page .dem-table {
                min-width: 950px;
            }
        }
    </style>

    <div class="container-fluid py-4 parent-demandes-page">

        {{-- EN-TÊTE --}}
        <div class="dem-hero">
            <div class="dem-hero-content d-flex flex-wrap justify-content-between align-items-center gap-4">

                <div class="d-flex align-items-center gap-3">
                    <div class="dem-icon">
                        <i class="bi bi-clipboard-check-fill"></i>
                    </div>

                    <div>
                        <h2>Mes demandes d'inscription</h2>
                        <p>
                            Consultez les demandes d'inscription aux activités
                            parascolaires de vos enfants.
                        </p>
                    </div>
                </div>

                <a href="{{ route('parent.activites.index') }}" class="dem-btn dem-btn-primary">
                    <i class="bi bi-stars"></i>
                    Découvrir les activités
                </a>

            </div>
        </div>

        {{-- MESSAGE DE SUCCÈS --}}
        @if (session('success'))
            <div class="alert alert-success alert-dismissible fade show shadow-sm dem-alert">
                <i class="bi bi-check-circle-fill me-2"></i>
                {{ session('success') }}
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
        @endif

        {{-- MESSAGE D'ERREUR --}}
        @if (session('error'))
            <div class="alert alert-danger alert-dismissible fade show shadow-sm dem-alert">
                <i class="bi bi-exclamation-circle-fill me-2"></i>
                {{ session('error') }}
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
        @endif

        {{-- ERREURS DE VALIDATION --}}
        @if ($errors->any())
            <div class="alert alert-danger shadow-sm dem-alert">
                <div class="fw-bold mb-1">
                    <i class="bi bi-exclamation-triangle-fill me-2"></i>
                    Impossible d'effectuer cette opération.
                </div>

                <ul class="mb-0 ps-4">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        {{-- HISTORIQUE --}}
        <div class="dem-card">

            <div class="dem-card-header">
                <h5>
                    <i class="bi bi-list-check me-2"></i>
                    Historique de mes demandes
                </h5>

                <span class="dem-count">
                    {{ $nombreDemandes }} demande(s)
                </span>
            </div>

            <div class="dem-card-body">

                @if ($demandes->isNotEmpty())
                    <div class="table-responsive">
                        <table class="table dem-table align-middle">

                            <thead>
                                <tr>
                                    <th>Enfant</th>
                                    <th>Activité</th>
                                    <th>Année scolaire</th>
                                    <th>Date de demande</th>
                                    <th>Tarif indicatif</th>
                                    <th>Statut / Action</th>
                                </tr>
                            </thead>

                            <tbody>

                                @foreach ($demandes as $demande)
                                    @php
                                        // Normalisation du statut pour éviter les différences
                                        // de majuscules et les espaces accidentels.
                                        $statut = strtolower(trim((string) $demande->statut));

                                        $estEnAttente = in_array(
                                            $statut,
                                            ['en_attente', 'en attente', 'pending'],
                                            true,
                                        );

                                        $estAcceptee = in_array($statut, ['acceptee', 'acceptée', 'accepted'], true);

                                        $estRefusee = in_array($statut, ['refusee', 'refusée', 'refused'], true);

                                        $estAnnulee = in_array(
                                            $statut,
                                            ['annulee', 'annulée', 'cancelled', 'canceled'],
                                            true,
                                        );
                                    @endphp

                                    <tr>

                                        {{-- ENFANT --}}
                                        <td>
                                            <div class="dem-child">
                                                {{ $demande->eleve->prenom ?? '' }}
                                                {{ $demande->eleve->nom ?? '' }}
                                            </div>
                                        </td>

                                        {{-- ACTIVITÉ --}}
                                        <td>
                                            <div class="dem-activity">

                                                <span class="dem-activity-icon">
                                                    <i class="bi bi-trophy-fill"></i>
                                                </span>

                                                <span>
                                                    {{ $demande->activite->nom ?? 'Activité indisponible' }}
                                                </span>

                                            </div>
                                        </td>

                                        {{-- ANNÉE SCOLAIRE --}}
                                        <td>
                                            {{ $demande->anneeScolaire->nom ?? 'Non renseignée' }}
                                        </td>

                                        {{-- DATE --}}
                                        <td>
                                            {{ $demande->date_demande ? \Illuminate\Support\Carbon::parse($demande->date_demande)->format('d/m/Y') : '-' }}
                                        </td>

                                        {{-- TARIF --}}
                                        <td>
                                            <span class="dem-price">
                                                {{ number_format((float) ($demande->tarif_applique ?? 0), 0, ',', ' ') }}
                                                Ar
                                            </span>
                                        </td>

                                        {{-- STATUT ET ACTION --}}
                                        <td class="dem-action-cell">

                                            @if ($estEnAttente)
                                                <span class="dem-status status-pending">
                                                    <i class="bi bi-clock-fill"></i>
                                                    En attente
                                                </span>

                                                {{-- BOUTON ANNULER --}}
                                                <form method="POST"
                                                    action="{{ route('parent.activites.annuler', $demande->id) }}"
                                                    onsubmit="return confirm('Voulez-vous vraiment annuler cette demande d’inscription ?');">

                                                    @csrf
                                                    @method('PATCH')

                                                    <button type="submit" class="dem-btn-cancel">
                                                        <i class="bi bi-x-circle-fill"></i>
                                                        Annuler ma demande
                                                    </button>

                                                </form>
                                            @elseif ($estAcceptee)
                                                <span class="dem-status status-accepted">
                                                    <i class="bi bi-check-circle-fill"></i>
                                                    Acceptée
                                                </span>
                                            @elseif ($estRefusee)
                                                <span class="dem-status status-refused">
                                                    <i class="bi bi-x-circle-fill"></i>
                                                    Refusée
                                                </span>
                                            @elseif ($estAnnulee)
                                                <span class="dem-status status-cancelled">
                                                    <i class="bi bi-slash-circle-fill"></i>
                                                    Annulée
                                                </span>
                                            @else
                                                <span class="dem-status status-other">
                                                    {{ $demande->statut ?: 'Statut inconnu' }}
                                                </span>
                                            @endif

                                        </td>

                                    </tr>
                                @endforeach

                            </tbody>

                        </table>
                    </div>
                @else
                    {{-- AUCUNE DEMANDE --}}
                    <div class="dem-empty">

                        <div class="dem-empty-icon">
                            <i class="bi bi-inbox-fill"></i>
                        </div>

                        <h5>Aucune demande pour le moment</h5>

                        <p>
                            Vous n'avez pas encore envoyé de demande
                            d'inscription à une activité parascolaire.
                        </p>

                        <a href="{{ route('parent.activites.index') }}" class="dem-btn dem-btn-primary"
                            style="background:#2563eb;color:#fff;border-color:#2563eb;">

                            <i class="bi bi-stars"></i>
                            Découvrir les activités

                        </a>

                    </div>
                @endif

            </div>
        </div>

        {{-- RETOUR --}}
        <div class="dem-back">
            <a href="{{ route('parent.activites.index') }}" class="dem-btn dem-btn-outline">
                <i class="bi bi-arrow-left"></i>
                Retour aux activités
            </a>
        </div>

    </div>

@endsection
