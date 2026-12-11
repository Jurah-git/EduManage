@extends('super-admin.layouts.app')

@section('title', 'Gestion des établissements')
@section('page-heading', 'Gestion des établissements')

@section('content')

    <style>
        .sa-page {
            color: #252b36;
        }

        .sa-header {
            background: linear-gradient(120deg, #20232b, #383b45);
            border-radius: 18px;
            padding: 28px;
            color: #fff;
            box-shadow: 0 8px 25px rgba(0, 0, 0, .10);
        }

        .sa-header-icon {
            width: 52px;
            height: 52px;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            background: rgba(230, 57, 70, .18);
            color: #ff6875;
            border-radius: 15px;
            font-size: 25px;
            flex-shrink: 0;
        }

        .sa-btn-red {
            background: #e63946;
            color: #fff;
            border: 1px solid #e63946;
            border-radius: 10px;
            padding: 11px 18px;
            font-weight: 600;
            transition: .2s;
        }

        .sa-btn-red:hover {
            background: #bd1e32;
            border-color: #bd1e32;
            color: #fff;
            transform: translateY(-1px);
        }

        .sa-card {
            background: #fff;
            border: 1px solid #edf0f3;
            border-radius: 17px;
            box-shadow: 0 5px 20px rgba(20, 25, 35, .05);
            overflow: hidden;
        }

        .sa-card-header {
            padding: 22px 24px;
            border-bottom: 1px solid #edf0f3;
        }

        .sa-search .form-control {
            min-height: 46px;
            border-color: #e5e7eb;
            border-radius: 10px 0 0 10px;
            box-shadow: none;
        }

        .sa-search .form-control:focus {
            border-color: #e63946;
        }

        .sa-search .btn {
            border-radius: 0 10px 10px 0;
        }

        .sa-table {
            min-width: 950px;
        }

        .sa-table thead th {
            background: #f8f9fb;
            color: #687080;
            font-size: 11px;
            text-transform: uppercase;
            letter-spacing: .7px;
            font-weight: 700;
            padding: 16px 14px;
            border-bottom: 1px solid #edf0f3;
            white-space: nowrap;
        }

        .sa-table tbody td {
            padding: 17px 14px;
            border-bottom: 1px solid #f0f1f3;
            vertical-align: middle;
        }

        .sa-table tbody tr:last-child td {
            border-bottom: 0;
        }

        .sa-table tbody tr:hover {
            background: #fffafb;
        }

        .sa-school-icon {
            width: 40px;
            height: 40px;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            background: #fff0f1;
            color: #e63946;
            border-radius: 11px;
            font-size: 19px;
            flex-shrink: 0;
        }

        .sa-badge-active {
            background: #e8f8ef;
            color: #16834a;
            padding: 7px 11px;
            border-radius: 20px;
            font-size: 11px;
            font-weight: 700;
            white-space: nowrap;
        }

        .sa-badge-suspended {
            background: #fff0f0;
            color: #d52d3b;
            padding: 7px 11px;
            border-radius: 20px;
            font-size: 11px;
            font-weight: 700;
            white-space: nowrap;
        }

        .sa-count {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            min-width: 34px;
            height: 30px;
            padding: 0 9px;
            background: #f1f2f5;
            color: #343a46;
            border-radius: 9px;
            font-weight: 700;
            font-size: 12px;
        }

        .sa-btn-edit,
        .sa-btn-delete {
            border-radius: 9px;
            padding: 7px 12px;
            font-size: 12px;
            font-weight: 600;
            text-decoration: none;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 6px;
            transition: .2s;
            white-space: nowrap;
        }

        .sa-btn-edit {
            border: 1px solid #f2c4c8;
            color: #d52d3b;
            background: #fff;
        }

        .sa-btn-edit:hover {
            background: #e63946;
            border-color: #e63946;
            color: #fff;
        }

        .sa-btn-delete {
            border: 1px solid #f0c4c8;
            color: #d52d3b;
            background: #fff;
        }

        .sa-btn-delete:hover {
            background: #d52d3b;
            border-color: #d52d3b;
            color: #fff;
        }

        .sa-empty {
            padding: 55px 20px;
            text-align: center;
            color: #8a909c;
        }

        .sa-empty i {
            font-size: 45px;
            color: #e63946;
            opacity: .65;
        }

        .sa-back {
            color: #626b78;
            border: 1px solid #dfe2e7;
            border-radius: 10px;
            padding: 10px 16px;
            font-weight: 600;
            text-decoration: none;
            display: inline-flex;
            align-items: center;
            transition: .2s;
        }

        .sa-back:hover {
            background: #252a33;
            color: #fff;
            border-color: #252a33;
        }

        .sa-pagination {
            padding: 20px 24px;
            border-top: 1px solid #edf0f3;
        }

        .sa-pagination nav {
            display: flex;
            justify-content: flex-end;
        }

        @media(max-width:767px) {
            .sa-header {
                padding: 20px;
            }

            .sa-card-header {
                padding: 18px;
            }

            .sa-header-actions {
                width: 100%;
            }

            .sa-header-actions a {
                width: 100%;
                justify-content: center;
            }
        }
    </style>

    <div class="container-fluid py-4 sa-page">

        {{-- EN-TÊTE --}}
        <div class="sa-header mb-4">
            <div class="d-flex flex-wrap justify-content-between align-items-center gap-3">

                <div class="d-flex align-items-center gap-3">
                    <div class="sa-header-icon">
                        <i class="bi bi-buildings"></i>
                    </div>

                    <div>
                        <h2 class="fw-bold mb-1 text-white">
                            Gestion des établissements
                        </h2>
                        <p class="mb-0 text-white-50">
                            Administration centralisée des écoles EduManage.
                        </p>
                    </div>
                </div>

                <div class="sa-header-actions">
                    <a href="{{ route('super-admin.ecoles.create') }}"
                        class="btn sa-btn-red d-inline-flex align-items-center">
                        <i class="bi bi-plus-circle me-2"></i>
                        Nouvel établissement
                    </a>
                </div>

            </div>
        </div>

        {{-- MESSAGES --}}
        @if (session('success'))
            <div class="alert alert-success alert-dismissible fade show rounded-3 shadow-sm mb-4">
                <i class="bi bi-check-circle-fill me-2"></i>
                {{ session('success') }}
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
        @endif

        @if (session('error'))
            <div class="alert alert-danger alert-dismissible fade show rounded-3 shadow-sm mb-4">
                <i class="bi bi-exclamation-triangle-fill me-2"></i>
                {{ session('error') }}
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
        @endif

        @if ($errors->any())
            <div class="alert alert-danger rounded-3 mb-4">
                <strong>Certaines informations doivent être corrigées.</strong>
                <ul class="mb-0 mt-2">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        {{-- RECHERCHE --}}
        <div class="sa-card mb-4">
            <div class="card-body p-3">
                <form method="GET" action="{{ route('super-admin.ecoles.index') }}">
                    <div class="input-group sa-search">

                        <input type="text" name="search" class="form-control"
                            placeholder="Rechercher une école, un email ou un identifiant..."
                            value="{{ request('search') }}">

                        <button class="btn sa-btn-red" type="submit">
                            <i class="bi bi-search me-1"></i>
                            Rechercher
                        </button>

                        @if (request('search'))
                            <a href="{{ route('super-admin.ecoles.index') }}" class="btn btn-outline-secondary">
                                <i class="bi bi-x-circle me-1"></i>
                                Réinitialiser
                            </a>
                        @endif

                    </div>
                </form>
            </div>
        </div>

        {{-- LISTE DES ÉTABLISSEMENTS --}}
        <div class="sa-card">

            <div class="sa-card-header d-flex flex-wrap justify-content-between align-items-center gap-2">
                <div>
                    <h5 class="fw-bold mb-1">
                        <i class="bi bi-list-ul me-2" style="color:#e63946;"></i>
                        Liste des établissements
                    </h5>

                    <small class="text-muted">
                        {{ $ecoles->total() }} établissement(s) enregistré(s)
                    </small>
                </div>

                <span class="badge rounded-pill px-3 py-2" style="background:#fff0f1;color:#d52d3b;">
                    <i class="bi bi-database me-1"></i>
                    Base SaaS
                </span>
            </div>

            <div class="table-responsive">
                <table class="table sa-table align-middle mb-0">

                    <thead>
                        <tr>
                            <th class="ps-4">Établissement</th>
                            <th>Contact</th>
                            <th>Utilisateurs</th>
                            <th>Expiration</th>
                            <th>Statut</th>
                            <th class="text-end pe-4">Actions</th>
                        </tr>
                    </thead>

                    <tbody>
                        @forelse($ecoles as $ecole)
                            <tr>

                                {{-- ÉTABLISSEMENT --}}
                                <td class="ps-4">
                                    <div class="d-flex align-items-center gap-3">

                                        <div class="sa-school-icon">
                                            <i class="bi bi-building"></i>
                                        </div>

                                        <div>
                                            <div class="fw-bold text-dark">
                                                {{ $ecole->nom }}
                                            </div>

                                            <small class="text-muted d-block">
                                                {{ $ecole->slug }}
                                            </small>

                                            @if ($ecole->administrateurPrincipal)
                                                <div class="mt-2">
                                                    <span class="badge rounded-pill"
                                                        style="background:#fff0f1;color:#d52d3b;">
                                                        <i class="bi bi-person-badge me-1"></i>
                                                        Administrateur principal
                                                    </span>

                                                    <div class="small fw-semibold text-dark mt-1">
                                                        {{ $ecole->administrateurPrincipal->name }}
                                                    </div>

                                                    <div class="small text-muted">
                                                        <i class="bi bi-envelope me-1"></i>
                                                        {{ $ecole->administrateurPrincipal->email }}
                                                    </div>
                                                </div>
                                            @else
                                                <div class="small text-muted mt-2">
                                                    Aucun administrateur principal actif
                                                </div>
                                            @endif
                                        </div>
                                    </div>
                                </td>

                                {{-- CONTACT --}}
                                <td>
                                    <div class="text-dark">
                                        <i class="bi bi-envelope me-1 text-muted"></i>
                                        {{ $ecole->email ?: '—' }}
                                    </div>

                                    <small class="text-muted">
                                        <i class="bi bi-telephone me-1"></i>
                                        {{ $ecole->telephone ?: '—' }}
                                    </small>
                                </td>

                                {{-- UTILISATEURS --}}
                                <td>
                                    <span class="sa-count">
                                        <i class="bi bi-people me-1"></i>
                                        {{ $ecole->users_count }}
                                    </span>
                                </td>

                                {{-- EXPIRATION --}}
                                <td>
                                    @if ($ecole->date_expiration)
                                        <span class="text-dark">
                                            <i class="bi bi-calendar-event me-1 text-muted"></i>
                                            {{ $ecole->date_expiration->format('d/m/Y') }}
                                        </span>
                                    @else
                                        <span class="text-muted">Sans date</span>
                                    @endif
                                </td>

                                {{-- STATUT --}}
                                <td>
                                    @if ($ecole->statut === 'active')
                                        <span class="sa-badge-active">
                                            <i class="bi bi-check-circle-fill me-1"></i>
                                            Active
                                        </span>
                                    @else
                                        <span class="sa-badge-suspended">
                                            <i class="bi bi-pause-circle-fill me-1"></i>
                                            Suspendue
                                        </span>
                                    @endif
                                </td>

                                {{-- ACTIONS --}}
                                <td class="text-end pe-4">
                                    <div class="d-flex justify-content-end flex-wrap gap-2">

                                        <a href="{{ route('super-admin.ecoles.edit', $ecole) }}" class="sa-btn-edit">
                                            <i class="bi bi-pencil-square"></i>
                                            Modifier
                                        </a>

                                        @if ((int) $ecole->id !== 1)
                                            <form method="POST"
                                                action="{{ route('super-admin.ecoles.destroy', $ecole->id) }}"
                                                onsubmit="return confirm('ATTENTION !\n\nConfirmer la suppression logique de cet établissement ?\n\nL’établissement sera placé dans la corbeille. Ses utilisateurs et ses données ne seront pas physiquement supprimés.');">

                                                @csrf
                                                @method('DELETE')

                                                <button type="submit" class="sa-btn-delete">
                                                    <i class="bi bi-trash"></i>
                                                    Supprimer
                                                </button>
                                            </form>
                                        @else
                                            <span class="badge bg-secondary">
                                                <i class="bi bi-shield-lock me-1"></i>
                                                Établissement protégé
                                            </span>
                                        @endif

                                    </div>
                                </td>

                            </tr>

                        @empty

                            <tr>
                                <td colspan="6">
                                    <div class="sa-empty">
                                        <i class="bi bi-buildings d-block mb-3"></i>

                                        <h5 class="fw-bold text-dark">
                                            Aucun établissement trouvé
                                        </h5>

                                        <p class="mb-3">
                                            Aucun établissement ne correspond à votre recherche.
                                        </p>

                                        <a href="{{ route('super-admin.ecoles.create') }}" class="btn sa-btn-red">
                                            <i class="bi bi-plus-circle me-2"></i>
                                            Ajouter un établissement
                                        </a>
                                    </div>
                                </td>
                            </tr>
                        @endforelse
                    </tbody>

                </table>
            </div>

            {{-- PAGINATION --}}
            @if ($ecoles->hasPages())
                <div class="sa-pagination">
                    {{ $ecoles->withQueryString()->links() }}
                </div>
            @endif

        </div>

        {{-- RETOUR --}}
        <div class="mt-4">
            <a href="{{ route('super-admin.dashboard') }}" class="sa-back">
                <i class="bi bi-arrow-left me-2"></i>
                Retour au portail Super Admin
            </a>
        </div>

    </div>

@endsection
