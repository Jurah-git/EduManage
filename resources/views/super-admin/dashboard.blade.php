@extends('super-admin.layouts.app')

@section('title', 'Tableau de bord SaaS')
@section('page-heading', 'Tableau de bord SaaS')

@section('content')
    @php
    $newDemoCount = \App\Services\DemoService::unreadCount();
@endphp
    @if($newDemoCount)
        <a href="{{ route('super-admin.demo.index') }}" class="alert alert-info d-block mb-3 text-decoration-none" role="status">
            <i class="bi bi-rocket-takeoff me-1"></i>
            {{ $newDemoCount }} nouveau(x) compte(s) démo — consulter les essais gratuits
        </a>
    @endif

@php
    $money = fn ($value) => number_format((float) $value, 0, ',', ' ') . ' Ar';

    $maxRevenu = max(1, max($revenusGraphique ?: [0]));

    $stats = [
        ['Établissements', $totalEcoles, 'buildings', 'blue', 'Total des établissements'],
        ['Écoles actives', $ecolesActives, 'check-circle', 'green', 'Accès autorisé'],
        ['Utilisateurs', $totalUtilisateurs, 'people', 'purple', 'Toutes les écoles'],
        ['Écoles suspendues', $ecolesSuspendues, 'pause-circle', 'red', 'Accès suspendu'],
        ['Abonnements expirés', $abonnementsExpires, 'calendar-x', 'red', 'Renouvellement nécessaire'],
        ['Échéances proches', $abonnementsBientotExpires, 'clock-history', 'orange', 'Dans les 30 prochains jours'],
        ['Revenus du mois', $money($revenusMois), 'wallet2', 'green', 'Montants enregistrés'],
        ['Revenus cumulés', $money($revenusTotal), 'graph-up-arrow', 'blue', 'Depuis le début'],
    ];

    $repartition = [
        ['Actifs', $abonnementsActifs, '#16a34a'],
        ['Échéances proches', $abonnementsBientotExpires, '#d97706'],
        ['Expirés', $abonnementsExpires, '#dc3545'],
        ['Sans expiration', $sansExpiration, '#64748b'],
        ['Suspendus', $ecolesSuspendues, '#8b5cf6'],
    ];

    $statuts = [
        'actif' => ['Actif', 'green'],
        'bientot_expire' => ['Échéance proche', 'orange'],
        'expire' => ['Expiré', 'red'],
        'sans_expiration' => ['Sans expiration', 'blue'],
        'suspendu' => ['Suspendu', 'purple'],
    ];
@endphp

<style>
.sdp {
    --sd-bg: #fff;
    --sd-text: #172033;
    --sd-muted: #64748b;
    --sd-border: #e2e8f0;
    --sd-soft: #f8fafc;
    --sd-accent: #b12643;
    color: var(--sd-text);
}

html[data-theme="dark"] .sdp {
    --sd-bg: #172131;
    --sd-text: #f1f5f9;
    --sd-muted: #a5b4c8;
    --sd-border: #303e51;
    --sd-soft: #202c3d;
    --sd-accent: #fb8298;
}

.sdp * {
    box-sizing: border-box;
}

.sdp .sd-muted {
    color: var(--sd-muted) !important;
}

.sdp .sd-hero {
    position: relative;
    overflow: hidden;
    padding: 30px;
    border-radius: 20px;
    background: linear-gradient(115deg,#111c30,#22344e 60%,#8c203c);
    color: #fff;
}

.sdp .sd-hero::after {
    content: '';
    position: absolute;
    right: -90px;
    top: -140px;
    width: 380px;
    height: 380px;
    border: 55px solid rgba(255,255,255,.045);
    border-radius: 50%;
    pointer-events: none;
}

.sdp .sd-hero-content {
    position: relative;
    z-index: 1;
}

.sdp .sd-eyebrow {
    color: #fda4af;
    font-size: 10px;
    letter-spacing: 1.8px;
    font-weight: 800;
}

.sdp .sd-hero h1 {
    color: #fff !important;
    font-size: clamp(21px,3vw,29px);
    font-weight: 800;
    margin: 12px 0;
}

.sdp .sd-hero p {
    color: #cbd5e1 !important;
    font-size: 13px;
    line-height: 1.7;
}

.sdp .sd-btn {
    display: inline-flex;
    align-items: center;
    justify-content: center;
    gap: 8px;
    border-radius: 10px;
    padding: 11px 16px;
    background: #b12643;
    color: #fff !important;
    text-decoration: none;
    font-size: 12px;
    font-weight: 700;
    transition: .2s;
}

.sdp .sd-btn:hover {
    background: #d13b57;
}

.sdp .sd-btn-ghost {
    background: rgba(255,255,255,.08);
    border: 1px solid rgba(255,255,255,.22);
}

.sdp .sd-grid {
    display: grid;
    grid-template-columns: repeat(4,minmax(0,1fr));
    gap: 15px;
}

.sdp .sd-card {
    background: var(--sd-bg);
    border: 1px solid var(--sd-border);
    border-radius: 16px;
    box-shadow: 0 4px 18px rgba(15,23,42,.035);
    color: var(--sd-text);
    min-width: 0;
}

.sdp .sd-stat {
    padding: 19px;
    transition: transform .2s, box-shadow .2s;
}

.sdp .sd-stat:hover {
    transform: translateY(-3px);
    box-shadow: 0 10px 25px rgba(15,23,42,.08);
}

.sdp .sd-icon {
    width: 42px;
    height: 42px;
    display: inline-flex;
    align-items: center;
    justify-content: center;
    border-radius: 12px;
    font-size: 19px;
    flex-shrink: 0;
}

.sdp .sd-blue {
    color: #2563eb;
    background: #eaf1ff;
}

.sdp .sd-green {
    color: #15803d;
    background: #e8f8ee;
}

.sdp .sd-red {
    color: #dc3545;
    background: #ffedf0;
}

.sdp .sd-orange {
    color: #b45309;
    background: #fff4dc;
}

.sdp .sd-purple {
    color: #7c3aed;
    background: #f1ebff;
}

html[data-theme="dark"] .sdp .sd-blue {
    color: #93c5fd;
    background: #213b62;
}

html[data-theme="dark"] .sdp .sd-green {
    color: #86efac;
    background: #193e31;
}

html[data-theme="dark"] .sdp .sd-red {
    color: #fda4af;
    background: #492533;
}

html[data-theme="dark"] .sdp .sd-orange {
    color: #fcd34d;
    background: #46381f;
}

html[data-theme="dark"] .sdp .sd-purple {
    color: #c4b5fd;
    background: #392c57;
}

.sdp .sd-stat-label {
    color: var(--sd-muted);
    font-size: 12px;
    font-weight: 600;
    margin-top: 17px;
}

.sdp .sd-stat-value {
    color: var(--sd-text) !important;
    font-size: clamp(19px,2vw,28px);
    font-weight: 850;
    margin: 7px 0;
    overflow-wrap: anywhere;
    font-variant-numeric: tabular-nums;
}

.sdp .sd-stat-footer {
    color: var(--sd-muted);
    font-size: 10px;
}

.sdp .sd-section {
    display: flex;
    justify-content: space-between;
    align-items: center;
    flex-wrap: wrap;
    gap: 10px;
    margin-bottom: 18px;
}

.sdp .sd-title {
    color: var(--sd-text) !important;
    font-size: 16px;
    font-weight: 800;
    margin: 0 0 5px;
}

.sdp .sd-subtitle {
    color: var(--sd-muted);
    font-size: 11px;
    margin: 0;
}

.sdp .sd-link {
    color: var(--sd-accent) !important;
    font-size: 12px;
    font-weight: 700;
    text-decoration: none;
}

.sdp .sd-chart {
    display: flex;
    align-items: stretch;
    height: 230px;
    gap: 15px;
    padding-top: 15px;
}

.sdp .sd-chart-col {
    flex: 1;
    min-width: 0;
    display: flex;
    flex-direction: column;
    align-items: center;
}

.sdp .sd-chart-track {
    flex: 1;
    width: 100%;
    display: flex;
    align-items: flex-end;
    justify-content: center;
    border-bottom: 1px solid var(--sd-border);
    background: repeating-linear-gradient(
        to top,
        transparent 0,
        transparent calc(25% - 1px),
        var(--sd-border) calc(25% - 1px),
        var(--sd-border) 25%
    );
}

.sdp .sd-chart-bar {
    width: 65%;
    max-width: 48px;
    min-height: 3px;
    border-radius: 7px 7px 0 0;
    background: linear-gradient(to top,#8c203c,#df6178);
    transition: .2s;
}

.sdp .sd-chart-bar:hover {
    filter: brightness(1.15);
}

.sdp .sd-chart-month {
    color: var(--sd-muted);
    font-size: 11px;
    margin-top: 12px;
}

.sdp .sd-progress {
    height: 7px;
    background: var(--sd-soft);
    border-radius: 20px;
    overflow: hidden;
}

.sdp .sd-progress-fill {
    height: 100%;
    border-radius: 20px;
}

.sdp .sd-legend {
    width: 9px;
    height: 9px;
    border-radius: 50%;
    flex-shrink: 0;
}

.sdp .sd-table {
    width: 100%;
    border-collapse: collapse;
    color: var(--sd-text);
}

.sdp .sd-table th {
    padding: 13px 12px;
    background: var(--sd-soft);
    color: var(--sd-muted);
    font-size: 10px;
    text-transform: uppercase;
    letter-spacing: .5px;
    text-align: left;
    white-space: nowrap;
}

.sdp .sd-table td {
    padding: 15px 12px;
    border-bottom: 1px solid var(--sd-border);
    color: var(--sd-text);
    font-size: 12px;
    vertical-align: middle;
}

.sdp .sd-table tr:last-child td {
    border-bottom: 0;
}

.sdp .sd-table tbody tr:hover {
    background: var(--sd-soft);
}

.sdp .sd-pill {
    display: inline-flex;
    align-items: center;
    border-radius: 20px;
    padding: 6px 10px;
    font-size: 10px;
    font-weight: 700;
    white-space: nowrap;
}

.sdp .sd-empty {
    padding: 35px 15px;
    text-align: center;
    color: var(--sd-muted);
    font-size: 12px;
}

.sdp .sd-empty i {
    display: block;
    font-size: 30px;
    margin-bottom: 10px;
}

.sdp .sd-list-item {
    display: flex;
    align-items: center;
    gap: 12px;
    padding: 13px 0;
    border-bottom: 1px solid var(--sd-border);
}

.sdp .sd-list-item:last-child {
    border-bottom: 0;
}

.sdp .sd-list-main {
    flex: 1;
    min-width: 0;
}

.sdp .sd-list-main strong {
    display: block;
    color: var(--sd-text);
    font-size: 12px;
    overflow-wrap: anywhere;
}

.sdp .sd-list-main small {
    display: block;
    color: var(--sd-muted);
    font-size: 10px;
    margin-top: 4px;
}

.sdp .sd-shortcut {
    display: flex;
    align-items: center;
    gap: 13px;
    padding: 18px;
    text-decoration: none;
    color: var(--sd-text);
    transition: .2s;
}

.sdp .sd-shortcut:hover {
    border-color: var(--sd-accent);
    color: var(--sd-text);
    transform: translateY(-2px);
}

@media(max-width: 1200px) {
    .sdp .sd-grid {
        grid-template-columns: repeat(2,minmax(0,1fr));
    }
}

@media(max-width: 576px) {
    .sdp .sd-grid {
        gap: 10px;
    }

    .sdp .sd-stat {
        padding: 13px;
    }

    .sdp .sd-hero {
        padding: 22px;
    }

    .sdp .sd-stat-label {
        font-size: 11px;
    }

    .sdp .sd-stat-value {
        font-size: 19px;
    }

    .sdp .sd-chart {
        height: 185px;
        gap: 7px;
    }
}
</style>

<div class="sdp">

    {{-- BANNIERE PRINCIPALE --}}
    <div class="sd-hero mb-4">

        <div class="sd-hero-content">

            <div class="sd-eyebrow">
                <i class="bi bi-shield-check me-2"></i>
                EDUMANAGE / CONTROL CENTER
            </div>

            <h1>Bienvenue, {{ $superAdmin->name }}</h1>

            <p class="mb-4">
                Pilotez vos établissements, vos abonnements
                et les performances de votre plateforme SaaS.
            </p>

            <div class="d-flex flex-wrap gap-2">

                <a href="{{ route('super-admin.ecoles.create') }}"
                    class="sd-btn">
                    <i class="bi bi-plus-lg"></i>
                    Nouvel établissement
                </a>

                <a href="{{ route('super-admin.abonnements.index') }}"
                    class="sd-btn sd-btn-ghost">
                    <i class="bi bi-calendar-check"></i>
                    Gérer les abonnements
                </a>

            </div>

        </div>

    </div>

    {{-- INDICATEURS --}}
    <div class="sd-section">

        <div>
            <h2 class="sd-title">Vue d'ensemble</h2>
            <p class="sd-subtitle">
                Indicateurs clés de votre plateforme.
            </p>
        </div>

        <span class="sd-muted small">
            <i class="bi bi-calendar3 me-1"></i>
            {{ now()->locale('fr')->translatedFormat('d F Y') }}
        </span>

    </div>

    <div class="sd-grid mb-4">

        @foreach($stats as $stat)

            <div class="sd-card sd-stat">

                <div class="d-flex justify-content-between align-items-center">

                    <div class="sd-icon sd-{{ $stat[3] }}">
                        <i class="bi bi-{{ $stat[2] }}"></i>
                    </div>

                    <i class="bi bi-arrow-up-right sd-muted small"></i>

                </div>

                <div class="sd-stat-label">
                    {{ $stat[0] }}
                </div>

                <div class="sd-stat-value">
                    {{ $stat[1] }}
                </div>

                <div class="sd-stat-footer">
                    {{ $stat[4] }}
                </div>

            </div>

        @endforeach

    </div>

    {{-- GRAPHIQUES --}}
    <div class="row g-3 mb-4">

        <div class="col-xl-7">

            <div class="sd-card p-4 h-100">

                <div class="sd-section">

                    <div>
                        <h2 class="sd-title">Revenus SaaS</h2>
                        <p class="sd-subtitle">
                            Évolution sur les six derniers mois
                        </p>
                    </div>

                    <div class="sd-icon sd-green">
                        <i class="bi bi-bar-chart-line"></i>
                    </div>

                </div>

                <div class="sd-stat-value">
                    {{ $money(array_sum($revenusGraphique)) }}
                </div>

                <div class="sd-muted small">
                    Total des six derniers mois
                </div>

                <div class="sd-chart">

                    @foreach($revenusGraphique as $index => $montant)

                        <div class="sd-chart-col">

                            <div class="sd-chart-track">

                                <div class="sd-chart-bar"
                                    role="img"
                                    aria-label="{{ $moisGraphique[$index] }} : {{ $money($montant) }}"
                                    title="{{ $money($montant) }}"
                                    style="height:{{ ($montant / $maxRevenu) * 100 }}%">
                                </div>

                            </div>

                            <div class="sd-chart-month">
                                {{ $moisGraphique[$index] }}
                            </div>

                        </div>

                    @endforeach

                </div>

            </div>

        </div>

        <div class="col-xl-5">

            <div class="sd-card p-4 h-100">

                <div class="sd-section">

                    <div>
                        <h2 class="sd-title">État des abonnements</h2>
                        <p class="sd-subtitle">
                            Répartition des établissements
                        </p>
                    </div>

                    <div class="sd-icon sd-purple">
                        <i class="bi bi-pie-chart"></i>
                    </div>

                </div>

                <div class="sd-stat-value mb-3">
                    {{ $totalEcoles }}
                    <span class="sd-muted" style="font-size:12px">
                        établissements
                    </span>
                </div>

                @foreach($repartition as $item)

                    <div class="mb-3">

                        <div class="d-flex align-items-center gap-2 mb-2">

                            <span class="sd-legend"
                                style="background:{{ $item[2] }}">
                            </span>

                            <span style="font-size:12px">
                                {{ $item[0] }}
                            </span>

                            <strong class="ms-auto" style="font-size:12px">
                                {{ $item[1] }}
                            </strong>

                        </div>

                        <div class="sd-progress">

                            <div class="sd-progress-fill"
                                style="background:{{ $item[2] }};
                                width:{{ $totalEcoles > 0 ? ($item[1] / $totalEcoles) * 100 : 0 }}%">
                            </div>

                        </div>

                    </div>

                @endforeach

                <a href="{{ route('super-admin.abonnements.index') }}"
                    class="sd-link">

                    Gérer les abonnements
                    <i class="bi bi-arrow-right ms-1"></i>

                </a>

            </div>

        </div>

    </div>

    {{-- ECHEANCES ET RENOUVELLEMENTS --}}
    <div class="row g-3 mb-4">

        <div class="col-xl-6">

            <div class="sd-card p-4 h-100">

                <div class="sd-section">

                    <div>
                        <h2 class="sd-title">Échéances à surveiller</h2>
                        <p class="sd-subtitle">
                            Abonnements expirés ou proches de leur échéance
                        </p>
                    </div>

                    <div class="sd-icon sd-orange">
                        <i class="bi bi-bell"></i>
                    </div>

                </div>

                @forelse($echeances as $ecole)

                    <div class="sd-list-item">

                        <div class="sd-icon sd-{{ $ecole->abonnementExpire() ? 'red' : 'orange' }}">
                            <i class="bi bi-calendar-event"></i>
                        </div>

                        <div class="sd-list-main">

                            <strong>{{ $ecole->nom }}</strong>

                            <small>
                                Expiration :
                                {{ $ecole->date_expiration->format('d/m/Y') }}
                            </small>

                        </div>

                        @if($ecole->abonnementExpire())

                            <span class="sd-pill sd-red">
                                Expiré
                            </span>

                        @else

                            <span class="sd-pill sd-orange">
                                J-{{ $ecole->joursRestants() }}
                            </span>

                        @endif

                    </div>

                @empty

                    <div class="sd-empty">
                        <i class="bi bi-check-circle"></i>
                        Aucune échéance à surveiller.
                    </div>

                @endforelse

                <a href="{{ route('super-admin.abonnements.index') }}"
                    class="sd-link d-inline-block mt-3">

                    Voir les abonnements
                    <i class="bi bi-arrow-right ms-1"></i>

                </a>

            </div>

        </div>

        <div class="col-xl-6">

            <div class="sd-card p-4 h-100">

                <div class="sd-section">

                    <div>
                        <h2 class="sd-title">Derniers renouvellements</h2>
                        <p class="sd-subtitle">
                            {{ $totalRenouvellements }} renouvellement(s) enregistré(s)
                        </p>
                    </div>

                    <div class="sd-icon sd-green">
                        <i class="bi bi-arrow-repeat"></i>
                    </div>

                </div>

                @forelse($renouvellements as $abonnement)

                    <div class="sd-list-item">

                        <div class="sd-icon sd-green">
                            <i class="bi bi-check2"></i>
                        </div>

                        <div class="sd-list-main">

                            <strong>
                                {{ $abonnement->ecole?->nom ?? 'Établissement supprimé' }}
                            </strong>

                            <small>
                                {{ $abonnement->duree_mois }} mois
                                · {{ $abonnement->created_at->format('d/m/Y') }}
                            </small>

                        </div>

                        <div class="text-end">

                            <strong style="font-size:12px">
                                {{ $abonnement->montant !== null ? $money($abonnement->montant) : 'Non renseigné' }}
                            </strong>

                            <div class="sd-muted" style="font-size:10px">
                                {{ $abonnement->nouvelle_expiration?->format('d/m/Y') }}
                            </div>

                        </div>

                    </div>

                @empty

                    <div class="sd-empty">
                        <i class="bi bi-clock-history"></i>
                        Aucun renouvellement enregistré.
                    </div>

                @endforelse

            </div>

        </div>

    </div>

    {{-- RACCOURCIS --}}
    <div class="sd-section">

        <div>
            <h2 class="sd-title">Accès rapides</h2>
            <p class="sd-subtitle">
                Principaux modules d'administration.
            </p>
        </div>

    </div>

    <div class="row g-3 mb-4">

        @php
            $raccourcis = [
                ['Établissements', 'Gérer les écoles', 'buildings', 'blue', 'super-admin.ecoles.index'],
                ['Abonnements SaaS', 'Gérer les renouvellements', 'calendar-check', 'green', 'super-admin.abonnements.index'],
                ['Corbeille', 'Restaurer les données', 'trash3', 'red', 'super-admin.corbeille.index'],
            ];
        @endphp

        @foreach($raccourcis as $raccourci)

            <div class="col-md-6 col-xl-4">

                <a href="{{ route($raccourci[4]) }}"
                    class="sd-card sd-shortcut">

                    <div class="sd-icon sd-{{ $raccourci[3] }}">
                        <i class="bi bi-{{ $raccourci[2] }}"></i>
                    </div>

                    <div class="sd-list-main">

                        <strong>{{ $raccourci[0] }}</strong>

                        <small>{{ $raccourci[1] }}</small>

                    </div>

                    <i class="bi bi-chevron-right sd-muted"></i>

                </a>

            </div>

        @endforeach

    </div>

    {{-- ETABLISSEMENTS RECENTS --}}
    <div class="sd-card p-4 mb-4">

        <div class="sd-section">

            <div>
                <h2 class="sd-title">Derniers établissements</h2>
                <p class="sd-subtitle">
                    Les établissements récemment enregistrés.
                </p>
            </div>

            <a href="{{ route('super-admin.ecoles.index') }}"
                class="sd-link">

                Voir tout
                <i class="bi bi-arrow-right ms-1"></i>

            </a>

        </div>

        <div class="table-responsive">

            <table class="sd-table">

                <thead>
                    <tr>
                        <th>Établissement</th>
                        <th>Utilisateurs</th>
                        <th>Abonnement</th>
                        <th>Expiration</th>
                        <th>Action</th>
                    </tr>
                </thead>

                <tbody>

                    @forelse($etablissements as $etablissement)

                        @php
                            $etat = $statuts[$etablissement->statutAbonnement()]
                                ?? ['Inconnu', 'blue'];
                        @endphp

                        <tr>

                            <td>

                                <div class="d-flex align-items-center gap-3">

                                    <div class="sd-icon sd-blue">
                                        <i class="bi bi-building"></i>
                                    </div>

                                    <div>
                                        <strong>{{ $etablissement->nom }}</strong>
                                        <div class="sd-muted small">
                                            {{ $etablissement->slug }}
                                        </div>
                                    </div>

                                </div>

                            </td>

                            <td>
                                {{ $etablissement->users_count }}
                            </td>

                            <td>
                                <span class="sd-pill sd-{{ $etat[1] }}">
                                    {{ $etat[0] }}
                                </span>
                            </td>

                            <td>
                                {{ $etablissement->date_expiration?->format('d/m/Y') ?? 'Non définie' }}
                            </td>

                            <td>

                                <a href="{{ route('super-admin.ecoles.edit', $etablissement->id) }}"
                                    class="sd-link"
                                    title="Modifier l'établissement">

                                    <i class="bi bi-pencil-square"></i>

                                </a>

                            </td>

                        </tr>

                    @empty

                        <tr>
                            <td colspan="5">
                                <div class="sd-empty">
                                    <i class="bi bi-buildings"></i>
                                    Aucun établissement enregistré.
                                </div>
                            </td>
                        </tr>

                    @endforelse

                </tbody>

            </table>

        </div>

    </div>

    {{-- PIED DE PAGE --}}
    <div class="d-flex justify-content-between flex-wrap gap-2 sd-muted"
        style="font-size:11px;padding:8px 0 15px">

        <span>
            © {{ now()->year }} EduManage SaaS
        </span>

        <span>
            <i class="bi bi-shield-lock me-1"></i>
            Centre d'administration sécurisé
        </span>

    </div>

</div>

@endsection