
@extends('super-admin.layouts.app')

@section('title', 'Tableau de bord SaaS')
@section('page-heading', 'Tableau de bord SaaS')

@section('content')

<style>
    .saas-dashboard {
        color: #292930;
    }

    :root {
        --sa-red: #e63946;
        --sa-red-dark: #bd1e32;
        --sa-red-light: #fff0f1;
    }

    /* HERO */

    .saas-hero {
        position: relative;
        overflow: hidden;
        padding: 32px;
        border-radius: 22px;
        color: white;
        background: linear-gradient(120deg, #242428 0%, #3a2025 55%, #a91f32 100%);
        box-shadow: 0 12px 30px rgba(130, 25, 40, .14);
    }

    .saas-hero::before {
        content: '';
        position: absolute;
        width: 300px;
        height: 300px;
        border: 45px solid rgba(255,255,255,.045);
        border-radius: 50%;
        right: -90px;
        top: -150px;
    }

    .saas-hero::after {
        content: '';
        position: absolute;
        width: 180px;
        height: 180px;
        border: 25px solid rgba(255,255,255,.04);
        border-radius: 50%;
        right: 130px;
        bottom: -120px;
    }

    .saas-hero-content {
        position: relative;
        z-index: 2;
    }

    .saas-logo {
        width: 58px;
        height: 58px;
        border-radius: 17px;
        background: linear-gradient(135deg, #ff6975, #d51e36);
        color: white;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 28px;
        box-shadow: 0 8px 20px rgba(0,0,0,.2);
    }

    .saas-hero h3 {
        letter-spacing: .5px;
    }

    .saas-admin-badge {
        display: inline-flex;
        align-items: center;
        gap: 7px;
        background: rgba(255,255,255,.12);
        color: #fff;
        border: 1px solid rgba(255,255,255,.18);
        padding: 10px 16px;
        border-radius: 30px;
        font-size: 10px;
        font-weight: 800;
        letter-spacing: 1px;
    }

    .saas-btn {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        padding: 11px 19px;
        border-radius: 11px;
        background: #e63946;
        border: 1px solid #e63946;
        color: white;
        font-weight: 700;
        font-size: 13px;
        text-decoration: none;
        transition: .2s;
    }

    .saas-btn:hover {
        background: #bd1e32;
        border-color: #bd1e32;
        color: white;
        transform: translateY(-2px);
    }

    /* STATISTICS */

    .saas-stat {
        height: 100%;
        border: 1px solid #eeeeF2;
        border-radius: 18px;
        background: white;
        box-shadow: 0 5px 22px rgba(30,30,40,.045);
        transition: .25s;
    }

    .saas-stat:hover {
        transform: translateY(-5px);
        box-shadow: 0 12px 25px rgba(30,30,40,.09);
    }

    .saas-stat-icon {
        width: 49px;
        height: 49px;
        border-radius: 15px;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 23px;
    }

    .saas-stat-label {
        color: #858591;
        font-size: 10px;
        font-weight: 800;
        letter-spacing: .8px;
    }

    .saas-stat-value {
        font-size: 30px;
        font-weight: 850;
        color: #25252b;
        margin: 7px 0 0;
    }

    .saas-stat-footer {
        font-size: 11px;
        color: #9999a3;
        margin-top: 7px;
    }

    /* MODULES */

    .saas-section-title {
        font-weight: 850;
        color: #292930;
    }

    .saas-module {
        height: 100%;
        border: 1px solid #eeeeF2;
        border-radius: 18px;
        background: white;
        box-shadow: 0 5px 22px rgba(30,30,40,.045);
        transition: .25s;
    }

    .saas-module:hover {
        transform: translateY(-4px);
        box-shadow: 0 12px 25px rgba(30,30,40,.09);
    }

    .saas-module-icon {
        width: 53px;
        height: 53px;
        border-radius: 16px;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 24px;
    }

    .saas-module h5 {
        font-size: 16px;
        font-weight: 800;
        color: #292930;
    }

    .saas-module p {
        font-size: 12px;
        line-height: 1.7;
        color: #888894;
    }

    .saas-module-link {
        color: var(--sa-red);
        font-weight: 800;
        font-size: 12px;
    }

    .saas-coming {
        display: inline-flex;
        align-items: center;
        gap: 5px;
        background: #f1f1f4;
        color: #777783;
        border-radius: 20px;
        padding: 6px 11px;
        font-size: 10px;
        font-weight: 800;
    }

    /* TABLE */

    .saas-table-card {
        border: 1px solid #eeeeF2;
        border-radius: 19px;
        background: white;
        box-shadow: 0 5px 22px rgba(30,30,40,.045);
        overflow: hidden;
    }

    .saas-table {
        margin-bottom: 0;
    }

    .saas-table thead th {
        padding: 15px 13px;
        color: #858591;
        font-size: 10px;
        text-transform: uppercase;
        letter-spacing: .7px;
        font-weight: 850;
        background: #fafafd;
        border-bottom: 1px solid #eeeeF2;
        white-space: nowrap;
    }

    .saas-table tbody td {
        padding: 16px 13px;
        vertical-align: middle;
        border-bottom: 1px solid #f0f0f3;
    }

    .saas-table tbody tr:last-child td {
        border-bottom: 0;
    }

    .saas-table tbody tr:hover {
        background: #fffafa;
    }

    .saas-school-icon {
        width: 39px;
        height: 39px;
        display: flex;
        align-items: center;
        justify-content: center;
        background: #fff0f1;
        color: #e63946;
        border-radius: 12px;
        font-size: 18px;
    }

    .saas-status-active {
        display: inline-flex;
        align-items: center;
        gap: 6px;
        padding: 7px 12px;
        background: #e9f8ef;
        color: #198754;
        border-radius: 30px;
        font-size: 10px;
        font-weight: 800;
    }

    .saas-status-suspended {
        display: inline-flex;
        align-items: center;
        gap: 6px;
        padding: 7px 12px;
        background: #fff0f1;
        color: #d52d40;
        border-radius: 30px;
        font-size: 10px;
        font-weight: 800;
    }

    .saas-outline-btn {
        display: inline-flex;
        align-items: center;
        gap: 7px;
        padding: 9px 14px;
        border: 1px solid #f0c5ca;
        border-radius: 10px;
        color: #d52d40;
        background: white;
        font-size: 11px;
        font-weight: 800;
        text-decoration: none;
        transition: .2s;
    }

    .saas-outline-btn:hover {
        background: #fff0f1;
        color: #bd1e32;
    }

    .saas-footer {
        color: #9999a3;
        font-size: 11px;
    }

    @media(max-width: 576px) {
        .saas-hero {
            padding: 23px;
        }

        .saas-stat-value {
            font-size: 25px;
        }
    }
</style>

<div class="container-fluid py-3 saas-dashboard">

    {{-- HERO --}}
    <div class="saas-hero mb-4">

        <div class="saas-hero-content d-flex flex-wrap justify-content-between align-items-center gap-4">

            <div>
                <div class="d-flex align-items-center gap-3 mb-4">

                    <div class="saas-logo">
                        <i class="bi bi-command"></i>
                    </div>

                    <div>
                        <div class="small text-uppercase opacity-75 mb-1">
                            Centre de contrôle central
                        </div>

                        <h3 class="fw-bold mb-0">
                            EDUMANAGE SAAS
                        </h3>
                    </div>

                </div>

                <h3 class="fw-bold mb-2">
                    Bienvenue, {{ $superAdmin->name }}
                </h3>

                <p class="mb-0 opacity-75">
                    Pilotez l'ensemble de vos établissements depuis votre espace central.
                </p>
            </div>

            <div class="text-md-end">

                <div class="saas-admin-badge">
                    <i class="bi bi-shield-lock-fill"></i>
                    SUPER ADMINISTRATEUR
                </div>

                <div class="mt-3">
                    <a href="{{ route('super-admin.ecoles.index') }}" class="saas-btn">
                        <i class="bi bi-buildings me-2"></i>
                        Gérer les établissements
                    </a>
                </div>

            </div>

        </div>
    </div>

    {{-- STATISTIQUES --}}
    <div class="row g-3 mb-4">

        <div class="col-6 col-xl-3">
            <div class="card saas-stat">
                <div class="card-body p-4">

                    <div class="d-flex justify-content-between align-items-center">
                        <div class="saas-stat-icon" style="background:#fff0f1;color:#e63946;">
                            <i class="bi bi-buildings"></i>
                        </div>

                        <span class="small text-muted">Global</span>
                    </div>

                    <div class="mt-3">
                        <div class="saas-stat-label">
                            ÉTABLISSEMENTS
                        </div>

                        <h2 class="saas-stat-value">
                            {{ $totalEcoles }}
                        </h2>

                        <div class="saas-stat-footer">
                            Total des écoles enregistrées
                        </div>
                    </div>

                </div>
            </div>
        </div>

        <div class="col-6 col-xl-3">
            <div class="card saas-stat">
                <div class="card-body p-4">

                    <div class="d-flex justify-content-between align-items-center">
                        <div class="saas-stat-icon" style="background:#e9f8ef;color:#198754;">
                            <i class="bi bi-check-circle-fill"></i>
                        </div>

                        <span class="small text-muted">Opérationnels</span>
                    </div>

                    <div class="mt-3">
                        <div class="saas-stat-label">
                            ÉTABLISSEMENTS ACTIFS
                        </div>

                        <h2 class="saas-stat-value text-success">
                            {{ $ecolesActives }}
                        </h2>

                        <div class="saas-stat-footer">
                            Établissements disponibles
                        </div>
                    </div>

                </div>
            </div>
        </div>

        <div class="col-6 col-xl-3">
            <div class="card saas-stat">
                <div class="card-body p-4">

                    <div class="d-flex justify-content-between align-items-center">
                        <div class="saas-stat-icon" style="background:#fff0f1;color:#dc3545;">
                            <i class="bi bi-pause-circle-fill"></i>
                        </div>

                        <span class="small text-muted">Restreints</span>
                    </div>

                    <div class="mt-3">
                        <div class="saas-stat-label">
                            ÉTABLISSEMENTS SUSPENDUS
                        </div>

                        <h2 class="saas-stat-value text-danger">
                            {{ $ecolesSuspendues }}
                        </h2>

                        <div class="saas-stat-footer">
                            Établissements suspendus
                        </div>
                    </div>

                </div>
            </div>
        </div>

        <div class="col-6 col-xl-3">
            <div class="card saas-stat">
                <div class="card-body p-4">

                    <div class="d-flex justify-content-between align-items-center">
                        <div class="saas-stat-icon" style="background:#fff6e5;color:#d18a16;">
                            <i class="bi bi-people-fill"></i>
                        </div>

                        <span class="small text-muted">Toutes écoles</span>
                    </div>

                    <div class="mt-3">
                        <div class="saas-stat-label">
                            UTILISATEURS
                        </div>

                        <h2 class="saas-stat-value">
                            {{ $totalUtilisateurs }}
                        </h2>

                        <div class="saas-stat-footer">
                            Utilisateurs des établissements
                        </div>
                    </div>

                </div>
            </div>
        </div>

    </div>

    {{-- MODULES --}}
    <div class="d-flex justify-content-between align-items-center mb-3">

        <div>
            <h5 class="saas-section-title mb-1">
                Gestion de la plateforme
            </h5>

            <p class="text-muted small mb-0">
                Accédez rapidement aux fonctionnalités SaaS.
            </p>
        </div>

    </div>

    <div class="row g-3 mb-4">

        {{-- ETABLISSEMENTS --}}
        <div class="col-md-6 col-xl-4">

            <a href="{{ route('super-admin.ecoles.index') }}"
               class="text-decoration-none text-reset">

                <div class="card saas-module">
                    <div class="card-body p-4">

                        <div class="saas-module-icon mb-3"
                             style="background:#fff0f1;color:#e63946;">
                            <i class="bi bi-buildings-fill"></i>
                        </div>

                        <h5>Établissements</h5>

                        <p class="mb-3">
                            Créer, modifier, suspendre et réactiver les écoles.
                        </p>

                        <span class="saas-module-link">
                            Accéder à la gestion
                            <i class="bi bi-arrow-right ms-1"></i>
                        </span>

                    </div>
                </div>

            </a>

        </div>

        {{-- ABONNEMENTS --}}
        <div class="col-md-6 col-xl-4">

            <div class="card saas-module">
                <div class="card-body p-4">

                    <div class="saas-module-icon mb-3"
                         style="background:#f0edff;color:#7554c8;">
                        <i class="bi bi-gem"></i>
                    </div>

                    <h5>Abonnements</h5>

                    <p class="mb-3">
                        Forfaits, échéances et renouvellements des établissements.
                    </p>

                    <span class="saas-coming">
                        <i class="bi bi-hourglass-split"></i>
                        À développer
                    </span>

                </div>
            </div>

        </div>

        {{-- STATISTIQUES --}}
        <div class="col-md-6 col-xl-4">

            <div class="card saas-module">
                <div class="card-body p-4">

                    <div class="saas-module-icon mb-3"
                         style="background:#e9f8ef;color:#198754;">
                        <i class="bi bi-graph-up-arrow"></i>
                    </div>

                    <h5>Statistiques SaaS</h5>

                    <p class="mb-3">
                        Suivi de la croissance et de l'activité globale.
                    </p>

                    <span class="saas-coming">
                        <i class="bi bi-hourglass-split"></i>
                        À développer
                    </span>

                </div>
            </div>

        </div>

    </div>

    {{-- DERNIERS ETABLISSEMENTS --}}
    <div class="saas-table-card">

        <div class="p-4">

            <div class="d-flex flex-wrap justify-content-between align-items-center gap-3 mb-4">

                <div>
                    <h5 class="saas-section-title mb-1">
                        Derniers établissements
                    </h5>

                    <p class="text-muted small mb-0">
                        Les cinq établissements récemment enregistrés.
                    </p>
                </div>

                <a href="{{ route('super-admin.ecoles.index') }}"
                   class="saas-outline-btn">
                    Voir tous les établissements
                    <i class="bi bi-arrow-right"></i>
                </a>

            </div>

            <div class="table-responsive">

                <table class="table saas-table align-middle">

                    <thead>
                        <tr>
                            <th>Établissement</th>
                            <th>Utilisateurs</th>
                            <th>Statut</th>
                            <th>Expiration</th>
                        </tr>
                    </thead>

                    <tbody>

                        @forelse($etablissements as $etablissement)

                            <tr>

                                <td>
                                    <div class="d-flex align-items-center gap-3">

                                        <div class="saas-school-icon">
                                            <i class="bi bi-building"></i>
                                        </div>

                                        <div>
                                            <div class="fw-bold" style="font-size:13px;">
                                                {{ $etablissement->nom }}
                                            </div>

                                            <div class="text-muted small">
                                                {{ $etablissement->slug }}
                                            </div>
                                        </div>

                                    </div>
                                </td>

                                <td>
                                    <span class="fw-bold">
                                        {{ $etablissement->users_count }}
                                    </span>
                                </td>

                                <td>

                                    @if ($etablissement->statut === 'active')

                                        <span class="saas-status-active">
                                            <i class="bi bi-check-circle-fill"></i>
                                            Active
                                        </span>

                                    @else

                                        <span class="saas-status-suspended">
                                            <i class="bi bi-pause-circle-fill"></i>
                                            Suspendue
                                        </span>

                                    @endif

                                </td>

                                <td class="text-muted small">
                                    {{ $etablissement->date_expiration
                                        ? $etablissement->date_expiration->format('d/m/Y')
                                        : 'Non définie' }}
                                </td>

                            </tr>

                        @empty

                            <tr>
                                <td colspan="4" class="text-center text-muted py-5">

                                    <i class="bi bi-buildings fs-2 d-block mb-2"></i>

                                    Aucun établissement enregistré.

                                </td>
                            </tr>

                        @endforelse

                    </tbody>

                </table>

            </div>

        </div>

    </div>

    {{-- FOOTER --}}
    <div class="saas-footer text-center mt-4">
        <i class="bi bi-shield-lock me-1"></i>
        EduManage SaaS — Administration centrale sécurisée
    </div>

</div>

@endsection
