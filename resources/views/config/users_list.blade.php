@extends('layouts.app')

@section('content')

    <style>
        /* =========================================================
           EDUMANAGE PREMIUM — USERS LIST
        ========================================================= */

        .users-page {
            --up-primary: #24364b;
            --up-primary-2: #395b76;
            --up-border: #e3e9ef;
            --up-muted: #8491a0;
            --up-text: #29394b;
            --up-card: #ffffff;
            --up-soft: #f7f9fc;
            --up-table-head: #f1f5f9;
            --up-shadow: 0 5px 22px rgba(20, 40, 65, .055);

            color: var(--up-text);
        }

        /* HEADER */
        .users-page .users-header {
            background: linear-gradient(120deg, #24364b, #395b76);
            padding: 23px 26px;
            color: white;
            position: relative;
            overflow: hidden;
        }

        .users-page .users-header::after {
            content: "";
            position: absolute;
            width: 190px;
            height: 190px;
            border-radius: 50%;
            background: rgba(255, 255, 255, .05);
            right: -50px;
            top: -100px;
            pointer-events: none;
        }

        .users-page .header-icon {
            width: 45px;
            height: 45px;
            border-radius: 13px;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            background: rgba(255, 255, 255, .13);
            border: 1px solid rgba(255, 255, 255, .15);
            color: #e5c78d;
            font-size: 1.25rem;
            flex-shrink: 0;
        }

        .users-page .users-header h4 {
            color: white;
            font-weight: 750;
            font-size: 1.12rem;
            margin: 0;
        }

        .users-page .header-subtitle {
            color: rgba(255, 255, 255, .7);
            font-size: .82rem;
            margin: 5px 0 0;
        }

        .users-page .users-card {
            background: var(--up-card);
            border: 1px solid var(--up-border);
            border-radius: 18px;
            overflow: hidden;
            box-shadow: var(--up-shadow);
        }

        .users-page .btn-add-user {
            background: #e5c78d;
            color: #263b50;
            border: 0;
            border-radius: 10px;
            padding: 10px 15px;
            font-size: .84rem;
            font-weight: 750;
            text-decoration: none;
            display: inline-flex;
            align-items: center;
            gap: 7px;
            position: relative;
            z-index: 2;
            transition: .2s;
        }

        .users-page .btn-add-user:hover {
            background: #f0d8a8;
            color: #263b50;
            transform: translateY(-1px);
        }

        /* STATISTICS */
        .users-page .stat-card {
            height: 100%;
            padding: 17px;
            background: var(--up-card);
            border: 1px solid var(--up-border);
            border-radius: 14px;
            display: flex;
            align-items: center;
            gap: 13px;
        }

        .users-page .stat-icon {
            width: 43px;
            height: 43px;
            border-radius: 12px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 1.2rem;
            flex-shrink: 0;
        }

        .users-page .stat-icon.total {
            background: #eaf2fb;
            color: #386b9b;
        }

        .users-page .stat-icon.active {
            background: #e7f6ee;
            color: #25805d;
        }

        .users-page .stat-icon.inactive {
            background: #f0f2f5;
            color: #778392;
        }

        .users-page .stat-label {
            color: var(--up-muted);
            font-size: .76rem;
            margin-bottom: 3px;
        }

        .users-page .stat-value {
            color: var(--up-text);
            font-size: 1.3rem;
            font-weight: 800;
            line-height: 1.2;
        }

        /* FILTERS */
        .users-page .filter-panel {
            background: var(--up-soft);
            border: 1px solid var(--up-border);
            border-radius: 14px;
            padding: 16px;
        }

        .users-page .filter-label {
            color: var(--up-muted);
            font-size: .75rem;
            font-weight: 750;
            margin-bottom: 7px;
            display: block;
        }

        .users-page .filter-control {
            min-height: 42px;
            background: var(--up-card);
            color: var(--up-text);
            border: 1px solid var(--up-border);
            border-radius: 9px;
            font-size: .84rem;
        }

        .users-page .filter-control:focus {
            border-color: #7da6cc;
            box-shadow: 0 0 0 3px rgba(67, 130, 185, .12);
            outline: none;
        }

        .users-page .search-wrapper {
            position: relative;
        }

        .users-page .search-wrapper>i {
            position: absolute;
            left: 13px;
            top: 50%;
            transform: translateY(-50%);
            color: var(--up-muted);
            pointer-events: none;
        }

        .users-page .search-wrapper input {
            padding-left: 38px;
        }

        /* TABLE */
        .users-page .table-responsive {
            border: 1px solid var(--up-border);
            border-radius: 12px;
        }

        .users-page .table {
            margin-bottom: 0;
            color: var(--up-text);
            background: var(--up-card);
            min-width: 900px;
        }

        .users-page .table thead th {
            position: sticky;
            top: 0;
            z-index: 1;
            background: var(--up-table-head);
            color: var(--up-muted);
            font-size: .75rem;
            font-weight: 800;
            text-transform: uppercase;
            letter-spacing: .45px;
            padding: 15px 13px;
            white-space: nowrap;
            border-bottom: 1px solid var(--up-border);
        }

        .users-page .table tbody td {
            padding: 13px;
            font-size: .84rem;
            vertical-align: middle;
            border-color: var(--up-border);
            color: var(--up-text);
        }

        .users-page .table tbody tr {
            transition: background .18s ease;
        }

        .users-page .table tbody tr:hover {
            background: var(--up-soft);
        }

        .users-page .user-avatar {
            width: 44px;
            height: 44px;
            object-fit: cover;
            border-radius: 50%;
            border: 2px solid var(--up-border);
            flex-shrink: 0;
        }

        .users-page .user-name {
            font-weight: 750;
            color: var(--up-text);
            font-size: .86rem;
        }

        .users-page .user-email {
            color: var(--up-muted);
            font-size: .76rem;
            margin-top: 3px;
        }

        .users-page .user-identity {
            min-width: 190px;
        }

        /* BADGES */
        .users-page .role-badge {
            display: inline-flex;
            align-items: center;
            gap: 5px;
            background: #edf3f8;
            color: #3d5c78;
            border: 1px solid #dce7f0;
            font-size: .72rem;
            font-weight: 700;
            padding: 6px 9px;
            border-radius: 7px;
            margin: 2px;
            white-space: nowrap;
        }

        .users-page .role-badge.admin {
            background: #fff0ee;
            color: #b54e43;
            border-color: #f2d4d0;
        }

        .users-page .status-badge {
            display: inline-flex;
            align-items: center;
            gap: 6px;
            border-radius: 30px;
            padding: 7px 10px;
            font-size: .73rem;
            font-weight: 750;
            white-space: nowrap;
        }

        .users-page .status-badge.active {
            background: #e8f6ef;
            color: #21805d;
        }

        .users-page .status-badge.inactive {
            background: #f0f2f5;
            color: #778392;
        }

        .users-page .status-dot {
            width: 7px;
            height: 7px;
            border-radius: 50%;
            background: currentColor;
        }

        /* ACTIONS */
        .users-page .action-group {
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 6px;
        }

        .users-page .action-btn {
            width: 34px;
            height: 34px;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            border-radius: 9px;
            border: 1px solid transparent;
            transition: .2s;
            text-decoration: none;
            font-size: .9rem;
        }

        .users-page .action-view {
            background: #eaf3fb;
            color: #3475aa;
            border-color: #d9e9f7;
        }

        .users-page .action-edit {
            background: #fff5df;
            color: #ae7b25;
            border-color: #f5e5bd;
        }

        .users-page .action-delete {
            background: #fff0ef;
            color: #c24f4f;
            border-color: #f3d8d5;
        }

        .users-page .action-btn:hover:not(:disabled) {
            transform: translateY(-2px);
            filter: brightness(.96);
        }

        .users-page .action-btn:disabled {
            opacity: .35;
            cursor: not-allowed;
        }

        /* TABLE FOOTER */
        .users-page .table-footer {
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 12px;
            flex-wrap: wrap;
            color: var(--up-muted);
            font-size: .8rem;
        }

        .users-page .table-footer strong {
            color: var(--up-text);
        }

        .users-page .empty-state {
            padding: 42px 20px !important;
            text-align: center;
            color: var(--up-muted) !important;
        }

        .users-page .empty-state i {
            display: block;
            font-size: 2rem;
            margin-bottom: 10px;
            opacity: .6;
        }

        /* ALERT */
        .users-page .alert {
            border-radius: 11px;
            font-size: .86rem;
        }

        /* MODALS */
        .users-page .modal-content {
            background: var(--up-card);
            color: var(--up-text);
            border: 1px solid var(--up-border);
            border-radius: 18px;
            overflow: hidden;
            box-shadow: 0 18px 60px rgba(0, 0, 0, .2);
        }

        .users-page .modal-icon {
            width: 65px;
            height: 65px;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            margin: 0 auto 17px;
            font-size: 1.8rem;
        }

        .users-page .modal-icon.warning {
            background: #fff3df;
            color: #d18a20;
        }

        .users-page .modal-icon.danger {
            background: #ffebeb;
            color: #d34b4b;
        }

        .users-page .modal-title {
            font-size: 1.15rem;
            font-weight: 800;
            color: var(--up-text);
        }

        .users-page .modal-description {
            color: var(--up-muted);
            font-size: .87rem;
            line-height: 1.7;
        }

        .users-page .modal-footer {
            border-top: 1px solid var(--up-border);
            padding: 16px 22px;
        }

        .users-page .btn-modal {
            border-radius: 10px;
            padding: 10px 18px;
            font-weight: 650;
        }

        /* DARK THEME */
        html[data-app-theme="dark"] .users-page {
            --up-primary: #93c5fd;
            --up-border: #33445e;
            --up-muted: #a2b1c5;
            --up-text: #e2e8f0;
            --up-card: #182338;
            --up-soft: #111c30;
            --up-table-head: #1b2940;
            --up-shadow: 0 6px 22px rgba(0, 0, 0, .18);
        }

        html[data-app-theme="dark"] .users-page .users-card,
        html[data-app-theme="dark"] .users-page .stat-card {
            background: #182338;
            border-color: #33445e;
        }

        html[data-app-theme="dark"] .users-page .filter-panel {
            background: #1b2940;
            border-color: #33445e;
        }

        html[data-app-theme="dark"] .users-page .filter-control {
            background: #111c30;
            color: #e2e8f0;
            border-color: #33445e;
        }

        html[data-app-theme="dark"] .users-page .table-responsive {
            border-color: #33445e;
        }

        html[data-app-theme="dark"] .users-page .table {
            --bs-table-bg: #182338;
            --bs-table-color: #e2e8f0;
            --bs-table-border-color: #33445e;
            --bs-table-hover-bg: #22334c;
            --bs-table-hover-color: #f1f5f9;
            background: #182338;
            color: #e2e8f0;
        }

        html[data-app-theme="dark"] .users-page .table thead th {
            background: #1b2940;
            color: #a2b1c5;
            border-color: #33445e;
        }

        html[data-app-theme="dark"] .users-page .table tbody td {
            color: #dce6f2;
            border-color: #33445e;
        }

        html[data-app-theme="dark"] .users-page .table tbody tr:hover {
            background: #22334c;
        }

        html[data-app-theme="dark"] .users-page .user-name,
        html[data-app-theme="dark"] .users-page .stat-value {
            color: #e2e8f0;
        }

        html[data-app-theme="dark"] .users-page .user-avatar {
            border-color: #40536e;
        }

        html[data-app-theme="dark"] .users-page .role-badge {
            background: #263a55;
            color: #b8d5f4;
            border-color: #3b5574;
        }

        html[data-app-theme="dark"] .users-page .role-badge.admin {
            background: #492b32;
            color: #ffb4b4;
            border-color: #70414a;
        }

        html[data-app-theme="dark"] .users-page .status-badge.active {
            background: #173e35;
            color: #86efac;
        }

        html[data-app-theme="dark"] .users-page .status-badge.inactive {
            background: #293548;
            color: #b7c2d0;
        }

        html[data-app-theme="dark"] .users-page .action-view {
            background: #203b58;
            color: #93c5fd;
            border-color: #385575;
        }

        html[data-app-theme="dark"] .users-page .action-edit {
            background: #45391f;
            color: #f0c879;
            border-color: #66522a;
        }

        html[data-app-theme="dark"] .users-page .action-delete {
            background: #49272e;
            color: #fda4af;
            border-color: #70414a;
        }

        html[data-app-theme="dark"] .users-page .modal-content {
            background: #182338;
            border-color: #33445e;
        }

        html[data-app-theme="dark"] .users-page .modal-title {
            color: #e2e8f0;
        }

        html[data-app-theme="dark"] .users-page .modal-footer {
            border-color: #33445e;
        }

        html[data-app-theme="dark"] .users-page .btn-light {
            background: #26364d;
            color: #e2e8f0;
            border-color: #40536e;
        }

        html[data-app-theme="dark"] .users-page .btn-light:hover {
            background: #344861;
            color: white;
        }

        html[data-app-theme="dark"] .users-page .stat-icon.total {
            background: #203b58;
            color: #93c5fd;
        }

        html[data-app-theme="dark"] .users-page .stat-icon.active {
            background: #173e35;
            color: #86efac;
        }

        html[data-app-theme="dark"] .users-page .stat-icon.inactive {
            background: #293548;
            color: #b7c2d0;
        }

        /* ULTRA PRO */
        html[data-app-theme="ultra-pro"] .users-page {
            --up-border: #334155;
            --up-muted: #9aaabe;
            --up-text: #e5edf7;
            --up-card: #1e293b;
            --up-soft: #263449;
            --up-table-head: #1b2940;
        }

        html[data-app-theme="ultra-pro"] .users-page .filter-control {
            background: #263449;
            color: #e5edf7;
            border-color: #334155;
        }

        html[data-app-theme="ultra-pro"] .users-page .table {
            --bs-table-bg: #1e293b;
            --bs-table-color: #e5edf7;
            --bs-table-border-color: #334155;
            --bs-table-hover-bg: #263449;
        }

        html[data-app-theme="ultra-pro"] .users-page .table thead th {
            background: #1b2940;
            color: #9aaabe;
        }

        html[data-app-theme="ultra-pro"] .users-page .table tbody td,
        html[data-app-theme="ultra-pro"] .users-page .user-name {
            color: #e5edf7;
        }

        /* EMERALD */
        html[data-app-theme="emerald"] .users-page {
            --up-primary: #16865d;
        }

        html[data-app-theme="emerald"] .users-page .header-icon {
            color: #a8f0cb;
        }

        html[data-app-theme="emerald"] .users-page .btn-add-user {
            background: #d6f5e4;
            color: #146c43;
        }

        /* WARM */
        html[data-app-theme="warm"] .users-page {
            --up-primary: #b66b37;
        }

        html[data-app-theme="warm"] .users-page .header-icon {
            color: #ffe0bd;
        }

        /* RESPONSIVE */
        @media(max-width:767.98px) {
            .users-page .users-header {
                padding: 19px;
            }

            .users-page .users-header h4 {
                font-size: 1rem;
            }

            .users-page .btn-add-user {
                width: 100%;
                justify-content: center;
            }

            .users-page .stat-card {
                padding: 13px;
            }
        }

        @media print {

            .users-page .users-header,
            .users-page .filter-panel,
            .users-page .action-group,
            .users-page .btn-add-user,
            .users-page .modal,
            .users-page .table-footer {
                display: none !important;
            }

            .users-page .users-card {
                box-shadow: none !important;
                border: 0 !important;
            }
        }
    </style>

    <div class="container-fluid px-3 px-md-4 py-4 users-page">

        <div class="users-card">

            {{-- EN-TÊTE --}}
            <div class="users-header d-flex justify-content-between align-items-center flex-wrap gap-3">

                <div class="d-flex align-items-center gap-3 position-relative">
                    <div class="header-icon">
                        <i class="bi bi-people-fill"></i>
                    </div>

                    <div>
                        <h4>Gestion des utilisateurs</h4>
                        <p class="header-subtitle">
                            Administration des comptes et des accès EduManage.
                        </p>
                    </div>
                </div>

                <a href="{{ route('config.users.create') }}" class="btn-add-user">
                    <i class="bi bi-person-plus-fill"></i>
                    Ajouter un utilisateur
                </a>

            </div>

            <div class="p-3 p-md-4">

                {{-- MESSAGES --}}
                @if (session('success'))
                    <div class="alert alert-success alert-dismissible fade show mb-4">
                        <i class="bi bi-check-circle-fill me-2"></i>
                        {{ session('success') }}
                        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                    </div>
                @endif

                {{-- STATISTIQUES --}}
                <div class="row g-3 mb-4">

                    <div class="col-md-4">
                        <div class="stat-card">
                            <div class="stat-icon total">
                                <i class="bi bi-people-fill"></i>
                            </div>
                            <div>
                                <div class="stat-label">Total des utilisateurs</div>
                                <div class="stat-value">{{ $users->count() }}</div>
                            </div>
                        </div>
                    </div>

                    <div class="col-md-4">
                        <div class="stat-card">
                            <div class="stat-icon active">
                                <i class="bi bi-person-check-fill"></i>
                            </div>
                            <div>
                                <div class="stat-label">Comptes actifs</div>
                                <div class="stat-value">
                                    {{ $users->where('statut', true)->count() }}
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="col-md-4">
                        <div class="stat-card">
                            <div class="stat-icon inactive">
                                <i class="bi bi-person-x-fill"></i>
                            </div>
                            <div>
                                <div class="stat-label">Comptes inactifs</div>
                                <div class="stat-value">
                                    {{ $users->where('statut', false)->count() }}
                                </div>
                            </div>
                        </div>
                    </div>

                </div>

                {{-- FILTRES --}}
                <div class="filter-panel mb-4">
                    <div class="row g-3 align-items-end">

                        <div class="col-lg-6">
                            <label for="userSearch" class="filter-label">
                                <i class="bi bi-search me-1"></i>
                                Rechercher un utilisateur
                            </label>

                            <div class="search-wrapper">
                                <i class="bi bi-search"></i>
                                <input type="search" id="userSearch" class="form-control filter-control"
                                    placeholder="Nom, e-mail, téléphone ou fonction...">
                            </div>
                        </div>

                        <div class="col-md-6 col-lg-3">
                            <label for="roleFilter" class="filter-label">Filtrer par rôle</label>

                            <select id="roleFilter" class="form-select filter-control">
                                <option value="">Tous les rôles</option>
                                <option value="administrateur principal">Administrateur principal</option>
                                @foreach ($users->flatMap(fn($u) => $u->getRoleNames())->unique()->sort() as $role)
                                    <option value="{{ mb_strtolower($role) }}">
                                        {{ $role }}
                                    </option>
                                @endforeach
                                <option value="sans rôle">Sans rôle</option>
                            </select>
                        </div>

                        <div class="col-md-6 col-lg-3">
                            <label for="statusFilter" class="filter-label">Filtrer par statut</label>

                            <select id="statusFilter" class="form-select filter-control">
                                <option value="">Tous les statuts</option>
                                <option value="actif">Actif</option>
                                <option value="inactif">Inactif</option>
                            </select>
                        </div>

                    </div>
                </div>

                {{-- TABLEAU --}}
                <div class="table-responsive">

                    <table class="table table-hover align-middle" id="usersTable">

                        <thead>
                            <tr>
                                <th>Utilisateur</th>
                                <th>Téléphone</th>
                                <th>Fonction</th>
                                <th>Rôle</th>
                                <th>Statut</th>
                                <th>Date de création</th>
                                <th class="text-center">Actions</th>
                            </tr>
                        </thead>

                        <tbody>

                            @forelse($users as $user)
                                @php
                                    $roleNames =
                                        $user->id == 1
                                            ? ['Administrateur principal']
                                            : $user->getRoleNames()->toArray();

                                    $roleSearch = mb_strtolower(implode(' ', $roleNames));
                                    $statusSearch = $user->statut ? 'actif' : 'inactif';
                                @endphp

                                <tr class="user-row"
                                    data-search="{{ mb_strtolower($user->name . ' ' . $user->email . ' ' . ($user->telephone ?? '') . ' ' . ($user->fonction ?? '')) }}"
                                    data-role="{{ $roleSearch ?: 'sans rôle' }}" data-status="{{ $statusSearch }}">

                                    {{-- UTILISATEUR --}}
                                    <td>
                                        <div class="d-flex align-items-center gap-2 user-identity">

                                            @if ($user->photo)
                                                <img src="{{ asset('storage/' . $user->photo) }}" class="user-avatar"
                                                    alt="Photo de {{ $user->name }}">
                                            @else
                                                <img src="https://ui-avatars.com/api/?name={{ urlencode($user->name) }}&background=34495e&color=fff"
                                                    class="user-avatar" alt="Avatar de {{ $user->name }}">
                                            @endif

                                            <div>
                                                <div class="user-name">{{ $user->name }}</div>
                                                <div class="user-email">{{ $user->email }}</div>
                                            </div>

                                        </div>
                                    </td>

                                    <td>{{ $user->telephone ?: 'Non renseigné' }}</td>

                                    <td>{{ $user->fonction ?: 'Non renseignée' }}</td>

                                    {{-- RÔLES --}}
                                    <td>
                                        @if ($user->id == 1)
                                            <span class="role-badge admin">
                                                <i class="bi bi-shield-fill-check"></i>
                                                Administrateur principal
                                            </span>
                                        @else
                                            @forelse($user->getRoleNames() as $role)
                                                <span class="role-badge">{{ $role }}</span>
                                            @empty
                                                <span class="text-muted small">Sans rôle</span>
                                            @endforelse
                                        @endif
                                    </td>

                                    {{-- STATUT --}}
                                    <td>
                                        @if ($user->statut)
                                            <span class="status-badge active">
                                                <span class="status-dot"></span>
                                                Actif
                                            </span>
                                        @else
                                            <span class="status-badge inactive">
                                                <span class="status-dot"></span>
                                                Inactif
                                            </span>
                                        @endif
                                    </td>

                                    <td>
                                        {{ $user->created_at?->format('d/m/Y') ?? '—' }}
                                    </td>

                                    {{-- ACTIONS --}}
                                    <td>
                                        <div class="action-group">

                                            <a href="{{ route('config.users.show', $user) }}"
                                                class="action-btn action-view" title="Voir les détails"
                                                aria-label="Voir les détails">
                                                <i class="bi bi-eye"></i>
                                            </a>

                                            <a href="{{ route('config.users.edit', $user) }}"
                                                class="action-btn action-edit" title="Modifier" aria-label="Modifier">
                                                <i class="bi bi-pencil-square"></i>
                                            </a>

                                            <button type="button" class="action-btn action-delete"
                                                title="{{ $user->id == 1 ? 'Compte protégé' : 'Supprimer' }}"
                                                aria-label="Supprimer" data-bs-toggle="modal"
                                                data-bs-target="#deleteModal" data-user-id="{{ $user->id }}"
                                                data-user-name="{{ $user->name }}" @disabled($user->id == 1)>
                                                <i class="bi bi-trash"></i>
                                            </button>

                                        </div>
                                    </td>

                                </tr>

                            @empty

                                <tr>
                                    <td colspan="7" class="empty-state">
                                        <i class="bi bi-people"></i>
                                        Aucun utilisateur trouvé.
                                    </td>
                                </tr>
                            @endforelse

                            <tr id="noSearchResults" style="display:none;">
                                <td colspan="7" class="empty-state">
                                    <i class="bi bi-search"></i>
                                    Aucun utilisateur ne correspond à votre recherche.
                                </td>
                            </tr>

                        </tbody>

                    </table>

                </div>

                <div class="table-footer mt-3">
                    <div>
                        Nombre d'utilisateurs :
                        <strong>{{ $users->count() }}</strong>
                        <span class="mx-1">|</span>
                        Résultats affichés :
                        <strong id="visibleUsersCount">{{ $users->count() }}</strong>
                    </div>

                    <button type="button" class="btn btn-sm btn-outline-secondary" id="resetFilters">
                        <i class="bi bi-arrow-counterclockwise me-1"></i>
                        Réinitialiser les filtres
                    </button>
                </div>

            </div>
        </div>
    </div>

    {{-- MODALE CONFIRMATION SUPPRESSION --}}
    <div class="modal fade users-page" id="deleteModal" tabindex="-1" aria-labelledby="deleteModalTitle"
        aria-hidden="true">

        <div class="modal-dialog modal-dialog-centered">

            <div class="modal-content">

                <div class="modal-body text-center p-4 p-md-5">

                    <div class="modal-icon warning">
                        <i class="bi bi-exclamation-triangle-fill"></i>
                    </div>

                    <h5 class="modal-title mb-2" id="deleteModalTitle">
                        Confirmer la suppression
                    </h5>

                    <p class="modal-description mb-2">
                        Voulez-vous vraiment supprimer le compte de :
                    </p>

                    <div class="fw-bold mb-3" id="deleteUserName"></div>

                    <p class="modal-description mb-0">
                        Cette opération peut être bloquée si le compte possède des données associées.
                    </p>

                </div>

                <div class="modal-footer justify-content-center">

                    <button type="button" class="btn btn-light btn-modal" data-bs-dismiss="modal">
                        Annuler
                    </button>

                    <form id="deleteUserForm" method="POST" class="m-0">
                        @csrf
                        @method('DELETE')

                        <button type="submit" class="btn btn-danger btn-modal">
                            <i class="bi bi-trash me-1"></i>
                            Confirmer
                        </button>
                    </form>

                </div>

            </div>
        </div>
    </div>

    {{-- MODALE AVERTISSEMENT --}}
    @if (session('delete_warning') || session('error'))
        <div class="modal fade users-page" id="deleteWarningModal" tabindex="-1" aria-hidden="true">

            <div class="modal-dialog modal-dialog-centered">

                <div class="modal-content">

                    <div class="modal-body text-center p-4 p-md-5">

                        <div class="modal-icon danger">
                            <i class="bi bi-shield-exclamation"></i>
                        </div>

                        <h5 class="modal-title mb-3">
                            Suppression impossible
                        </h5>

                        <p class="modal-description mb-0">
                            {{ session('delete_warning') ?? session('error') }}
                        </p>

                        <div class="alert alert-warning text-start small mt-4 mb-0">
                            <i class="bi bi-info-circle-fill me-2"></i>
                            Les données historiques sont conservées pour protéger l'intégrité d'EduManage.
                        </div>

                    </div>

                    <div class="modal-footer justify-content-center">
                        <button type="button" class="btn btn-primary btn-modal" data-bs-dismiss="modal">
                            <i class="bi bi-check-lg me-1"></i>
                            Compris
                        </button>
                    </div>

                </div>
            </div>
        </div>
    @endif

    {{-- JAVASCRIPT --}}
    <script>
        document.addEventListener('DOMContentLoaded', function() {

            /* CONFIRMATION DE SUPPRESSION */
            const deleteModal = document.getElementById('deleteModal');

            if (deleteModal) {
                deleteModal.addEventListener('show.bs.modal', function(event) {

                    const button = event.relatedTarget;

                    if (!button) return;

                    const userId = button.getAttribute('data-user-id');
                    const userName = button.getAttribute('data-user-name');

                    document.getElementById('deleteUserName').textContent = userName;

                    document.getElementById('deleteUserForm').action =
                        "{{ url('/users') }}/" + encodeURIComponent(userId);
                });
            }

            /* RECHERCHE ET FILTRES */
            const searchInput = document.getElementById('userSearch');
            const roleFilter = document.getElementById('roleFilter');
            const statusFilter = document.getElementById('statusFilter');
            const resetButton = document.getElementById('resetFilters');
            const visibleCount = document.getElementById('visibleUsersCount');
            const noResults = document.getElementById('noSearchResults');

            const rows = Array.from(document.querySelectorAll('.user-row'));

            function filterUsers() {

                const search = (searchInput?.value || '').toLocaleLowerCase().trim();
                const role = (roleFilter?.value || '').toLocaleLowerCase().trim();
                const status = (statusFilter?.value || '').toLocaleLowerCase().trim();

                let visible = 0;

                rows.forEach(function(row) {

                    const searchText = (row.dataset.search || '').toLocaleLowerCase();
                    const rowRole = (row.dataset.role || '').toLocaleLowerCase();
                    const rowStatus = (row.dataset.status || '').toLocaleLowerCase();

                    const matchesSearch = !search || searchText.includes(search);

                    const matchesRole = !role ||
                        (role === 'administrateur principal' ?
                            rowRole.includes('administrateur principal') :
                            role === 'sans rôle' ?
                            rowRole === 'sans rôle' || rowRole === '' :
                            rowRole.split(' ').includes(role) || rowRole.includes(role));

                    const matchesStatus = !status || rowStatus === status;

                    const show = matchesSearch && matchesRole && matchesStatus;

                    row.style.display = show ? '' : 'none';

                    if (show) visible++;
                });

                if (visibleCount) {
                    visibleCount.textContent = visible;
                }

                if (noResults) {
                    noResults.style.display = visible === 0 && rows.length > 0 ? '' : 'none';
                }
            }

            searchInput?.addEventListener('input', filterUsers);
            roleFilter?.addEventListener('change', filterUsers);
            statusFilter?.addEventListener('change', filterUsers);

            resetButton?.addEventListener('click', function() {
                if (searchInput) searchInput.value = '';
                if (roleFilter) roleFilter.value = '';
                if (statusFilter) statusFilter.value = '';

                filterUsers();
            });

            /* AFFICHER AUTOMATIQUEMENT L'AVERTISSEMENT */
            const warningModal = document.getElementById('deleteWarningModal');

            if (warningModal && typeof bootstrap !== 'undefined') {
                bootstrap.Modal.getOrCreateInstance(warningModal).show();
            }

        });
    </script>

@endsection
