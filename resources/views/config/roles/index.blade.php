
@extends('layouts.app')

@section('content')

<style>
/* =========================================================
   EDUMANAGE PREMIUM — GESTION DES RÔLES
========================================================= */

.roles-page {
    --rp-primary: #24364b;
    --rp-primary-2: #395b76;
    --rp-border: #e3e9ef;
    --rp-muted: #8491a0;
    --rp-text: #29394b;
    --rp-card: #ffffff;
    --rp-soft: #f7f9fc;
    --rp-table-head: #f1f5f9;
    --rp-shadow: 0 5px 22px rgba(20, 40, 65, .055);

    color: var(--rp-text);
}

/* CARTE PRINCIPALE */
.roles-page .roles-card {
    background: var(--rp-card);
    border: 1px solid var(--rp-border);
    border-radius: 18px;
    overflow: hidden;
    box-shadow: var(--rp-shadow);
}

/* HEADER */
.roles-page .roles-header {
    background: linear-gradient(120deg, #24364b, #395b76);
    padding: 23px 26px;
    color: white;
    position: relative;
    overflow: hidden;
}

.roles-page .roles-header::after {
    content: "";
    position: absolute;
    width: 190px;
    height: 190px;
    border-radius: 50%;
    background: rgba(255,255,255,.05);
    right: -50px;
    top: -100px;
    pointer-events: none;
}

.roles-page .header-icon {
    width: 45px;
    height: 45px;
    border-radius: 13px;
    display: inline-flex;
    align-items: center;
    justify-content: center;
    background: rgba(255,255,255,.13);
    border: 1px solid rgba(255,255,255,.15);
    color: #e5c78d;
    font-size: 1.25rem;
    flex-shrink: 0;
}

.roles-page .roles-header h4 {
    color: white;
    font-weight: 750;
    font-size: 1.12rem;
    margin: 0;
}

.roles-page .header-subtitle {
    color: rgba(255,255,255,.7);
    font-size: .82rem;
    margin: 5px 0 0;
}

.roles-page .btn-add-role {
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

.roles-page .btn-add-role:hover {
    background: #f0d8a8;
    color: #263b50;
    transform: translateY(-1px);
}

/* STATISTIQUES */
.roles-page .stat-card {
    height: 100%;
    padding: 17px;
    background: var(--rp-card);
    border: 1px solid var(--rp-border);
    border-radius: 14px;
    display: flex;
    align-items: center;
    gap: 13px;
    transition: .2s;
}

.roles-page .stat-card:hover {
    transform: translateY(-2px);
    box-shadow: var(--rp-shadow);
}

.roles-page .stat-icon {
    width: 43px;
    height: 43px;
    border-radius: 12px;
    display: flex;
    align-items: center;
    justify-content: center;
    font-size: 1.2rem;
    flex-shrink: 0;
}

.roles-page .stat-icon.total {
    background: #eaf2fb;
    color: #386b9b;
}

.roles-page .stat-icon.permissions {
    background: #fff5df;
    color: #ae7b25;
}

.roles-page .stat-icon.custom {
    background: #e7f6ee;
    color: #25805d;
}

.roles-page .stat-label {
    color: var(--rp-muted);
    font-size: .76rem;
    margin-bottom: 3px;
}

.roles-page .stat-value {
    color: var(--rp-text);
    font-size: 1.3rem;
    font-weight: 800;
    line-height: 1.2;
}

.roles-page .stat-description {
    color: var(--rp-muted);
    font-size: .7rem;
    margin-top: 3px;
}

/* RECHERCHE */
.roles-page .filter-panel {
    background: var(--rp-soft);
    border: 1px solid var(--rp-border);
    border-radius: 14px;
    padding: 16px;
}

.roles-page .filter-label {
    color: var(--rp-muted);
    font-size: .75rem;
    font-weight: 750;
    margin-bottom: 7px;
    display: block;
}

.roles-page .search-wrapper {
    position: relative;
}

.roles-page .search-wrapper > i {
    position: absolute;
    left: 13px;
    top: 50%;
    transform: translateY(-50%);
    color: var(--rp-muted);
    pointer-events: none;
}

.roles-page .filter-control {
    min-height: 42px;
    background: var(--rp-card);
    color: var(--rp-text);
    border: 1px solid var(--rp-border);
    border-radius: 9px;
    font-size: .84rem;
}

.roles-page .search-wrapper input {
    padding-left: 38px;
}

.roles-page .filter-control:focus {
    border-color: #7da6cc;
    box-shadow: 0 0 0 3px rgba(67,130,185,.12);
    outline: none;
}

/* TABLEAU */
.roles-page .table-responsive {
    border: 1px solid var(--rp-border);
    border-radius: 12px;
}

.roles-page .table {
    margin-bottom: 0;
    color: var(--rp-text);
    background: var(--rp-card);
    min-width: 850px;
}

.roles-page .table thead th {
    position: sticky;
    top: 0;
    z-index: 1;
    background: var(--rp-table-head);
    color: var(--rp-muted);
    font-size: .75rem;
    font-weight: 800;
    text-transform: uppercase;
    letter-spacing: .45px;
    padding: 15px 13px;
    white-space: nowrap;
    border-bottom: 1px solid var(--rp-border);
}

.roles-page .table tbody td {
    padding: 14px 13px;
    font-size: .84rem;
    vertical-align: middle;
    border-color: var(--rp-border);
    color: var(--rp-text);
}

.roles-page .table tbody tr {
    transition: background .18s ease;
}

.roles-page .table tbody tr:hover {
    background: var(--rp-soft);
}

/* IDENTITÉ DU RÔLE */
.roles-page .role-identity {
    display: flex;
    align-items: center;
    gap: 11px;
    min-width: 180px;
}

.roles-page .role-avatar {
    width: 42px;
    height: 42px;
    border-radius: 12px;
    display: flex;
    align-items: center;
    justify-content: center;
    flex-shrink: 0;
    background: #eaf2fb;
    color: #386b9b;
    font-size: 1.15rem;
}

.roles-page .role-avatar.admin {
    background: #fff0ee;
    color: #b54e43;
}

.roles-page .role-name {
    color: var(--rp-text);
    font-weight: 750;
    font-size: .86rem;
}

.roles-page .role-reference {
    color: var(--rp-muted);
    font-size: .72rem;
    margin-top: 3px;
}

.roles-page .role-number {
    width: 28px;
    height: 28px;
    border-radius: 8px;
    display: inline-flex;
    align-items: center;
    justify-content: center;
    background: var(--rp-soft);
    color: var(--rp-muted);
    font-size: .75rem;
    font-weight: 800;
}

/* BADGES */
.roles-page .permission-badge {
    display: inline-flex;
    align-items: center;
    gap: 5px;
    background: #edf3f8;
    color: #3d5c78;
    border: 1px solid #dce7f0;
    font-size: .72rem;
    font-weight: 750;
    padding: 7px 10px;
    border-radius: 8px;
    white-space: nowrap;
}

.roles-page .permission-badge.admin {
    background: #fff5df;
    color: #ae7b25;
    border-color: #f5e5bd;
}

.roles-page .role-type-badge {
    display: inline-flex;
    align-items: center;
    gap: 7px;
    border-radius: 30px;
    padding: 7px 10px;
    font-size: .72rem;
    font-weight: 750;
    white-space: nowrap;
}

.roles-page .role-type-badge.admin {
    background: #fff0ee;
    color: #b54e43;
}

.roles-page .role-type-badge.custom {
    background: #e7f6ee;
    color: #25805d;
}

.roles-page .status-dot {
    width: 7px;
    height: 7px;
    border-radius: 50%;
    background: currentColor;
}

/* ACTIONS */
.roles-page .action-group {
    display: flex;
    align-items: center;
    justify-content: flex-end;
    gap: 7px;
}

.roles-page .action-btn {
    min-height: 34px;
    display: inline-flex;
    align-items: center;
    justify-content: center;
    gap: 6px;
    padding: 7px 10px;
    border-radius: 9px;
    border: 1px solid transparent;
    transition: .2s;
    text-decoration: none;
    font-size: .74rem;
    font-weight: 750;
    white-space: nowrap;
    cursor: pointer;
}

.roles-page .action-permissions {
    background: #eaf3fb;
    color: #3475aa;
    border-color: #d9e9f7;
}

.roles-page .action-delete {
    background: #fff0ef;
    color: #c24f4f;
    border-color: #f3d8d5;
}

.roles-page .action-btn:hover {
    transform: translateY(-2px);
    filter: brightness(.96);
}

.roles-page .admin-protected {
    display: inline-flex;
    align-items: center;
    gap: 5px;
    background: var(--rp-soft);
    color: var(--rp-muted);
    border: 1px solid var(--rp-border);
    border-radius: 8px;
    padding: 8px 11px;
    font-size: .72rem;
    font-weight: 750;
}

/* VIDE */
.roles-page .empty-state {
    padding: 45px 20px !important;
    text-align: center;
    color: var(--rp-muted) !important;
}

.roles-page .empty-state i {
    display: block;
    font-size: 2.3rem;
    margin-bottom: 12px;
    opacity: .6;
}

.roles-page .empty-state h6 {
    color: var(--rp-text);
    font-weight: 800;
    margin-bottom: 6px;
}

.roles-page .empty-state p {
    color: var(--rp-muted);
    font-size: .82rem;
}

/* FOOTER */
.roles-page .table-footer {
    display: flex;
    align-items: center;
    justify-content: space-between;
    gap: 12px;
    flex-wrap: wrap;
    color: var(--rp-muted);
    font-size: .8rem;
}

.roles-page .table-footer strong {
    color: var(--rp-text);
}

/* ALERTES */
.roles-page .alert {
    border-radius: 11px;
    font-size: .86rem;
}

/* =========================================================
   MODE SOMBRE — DARK
========================================================= */

html[data-app-theme="dark"] .roles-page {
    --rp-primary: #93c5fd;
    --rp-border: #33445e;
    --rp-muted: #a2b1c5;
    --rp-text: #e2e8f0;
    --rp-card: #182338;
    --rp-soft: #111c30;
    --rp-table-head: #1b2940;
    --rp-shadow: 0 6px 22px rgba(0,0,0,.18);
}

html[data-app-theme="dark"] .roles-page .roles-card,
html[data-app-theme="dark"] .roles-page .stat-card {
    background: #182338;
    border-color: #33445e;
}

html[data-app-theme="dark"] .roles-page .filter-panel {
    background: #1b2940;
    border-color: #33445e;
}

html[data-app-theme="dark"] .roles-page .filter-control {
    background: #111c30;
    color: #e2e8f0;
    border-color: #33445e;
}

html[data-app-theme="dark"] .roles-page .table-responsive {
    border-color: #33445e;
}

html[data-app-theme="dark"] .roles-page .table {
    --bs-table-bg: #182338;
    --bs-table-color: #e2e8f0;
    --bs-table-border-color: #33445e;
    --bs-table-hover-bg: #22334c;
    --bs-table-hover-color: #f1f5f9;
    background: #182338;
    color: #e2e8f0;
}

html[data-app-theme="dark"] .roles-page .table thead th {
    background: #1b2940;
    color: #a2b1c5;
    border-color: #33445e;
}

html[data-app-theme="dark"] .roles-page .table tbody td {
    color: #dce6f2;
    border-color: #33445e;
}

html[data-app-theme="dark"] .roles-page .table tbody tr:hover {
    background: #22334c;
}

html[data-app-theme="dark"] .roles-page .role-name,
html[data-app-theme="dark"] .roles-page .stat-value,
html[data-app-theme="dark"] .roles-page .empty-state h6 {
    color: #e2e8f0;
}

html[data-app-theme="dark"] .roles-page .role-number {
    background: #293950;
    color: #b7c2d0;
}

html[data-app-theme="dark"] .roles-page .role-avatar {
    background: #203b58;
    color: #93c5fd;
}

html[data-app-theme="dark"] .roles-page .role-avatar.admin {
    background: #492b32;
    color: #ffb4b4;
}

html[data-app-theme="dark"] .roles-page .permission-badge {
    background: #263a55;
    color: #b8d5f4;
    border-color: #3b5574;
}

html[data-app-theme="dark"] .roles-page .permission-badge.admin {
    background: #45391f;
    color: #f0c879;
    border-color: #66522a;
}

html[data-app-theme="dark"] .roles-page .role-type-badge.admin {
    background: #492b32;
    color: #ffb4b4;
}

html[data-app-theme="dark"] .roles-page .role-type-badge.custom {
    background: #173e35;
    color: #86efac;
}

html[data-app-theme="dark"] .roles-page .action-permissions {
    background: #203b58;
    color: #93c5fd;
    border-color: #385575;
}

html[data-app-theme="dark"] .roles-page .action-delete {
    background: #49272e;
    color: #fda4af;
    border-color: #70414a;
}

html[data-app-theme="dark"] .roles-page .admin-protected {
    background: #293548;
    color: #b7c2d0;
    border-color: #40536e;
}

html[data-app-theme="dark"] .roles-page .stat-icon.total {
    background: #203b58;
    color: #93c5fd;
}

html[data-app-theme="dark"] .roles-page .stat-icon.permissions {
    background: #45391f;
    color: #f0c879;
}

html[data-app-theme="dark"] .roles-page .stat-icon.custom {
    background: #173e35;
    color: #86efac;
}

html[data-app-theme="dark"] .roles-page .btn-outline-secondary {
    color: #cbd5e1;
    border-color: #52647c;
}

html[data-app-theme="dark"] .roles-page .alert-success {
    background: #173e35;
    color: #86efac;
    border-color: #285c4b;
}

html[data-app-theme="dark"] .roles-page .alert-danger {
    background: #49272e;
    color: #fda4af;
    border-color: #70414a;
}

/* =========================================================
   ULTRA PRO
========================================================= */

html[data-app-theme="ultra-pro"] .roles-page {
    --rp-border: #334155;
    --rp-muted: #9aaabe;
    --rp-text: #e5edf7;
    --rp-card: #1e293b;
    --rp-soft: #263449;
    --rp-table-head: #1b2940;
}

html[data-app-theme="ultra-pro"] .roles-page .filter-panel {
    background: #263449;
    border-color: #334155;
}

html[data-app-theme="ultra-pro"] .roles-page .filter-control {
    background: #263449;
    color: #e5edf7;
    border-color: #334155;
}

html[data-app-theme="ultra-pro"] .roles-page .table {
    --bs-table-bg: #1e293b;
    --bs-table-color: #e5edf7;
    --bs-table-border-color: #334155;
    --bs-table-hover-bg: #263449;
    background: #1e293b;
    color: #e5edf7;
}

html[data-app-theme="ultra-pro"] .roles-page .table thead th {
    background: #1b2940;
    color: #9aaabe;
}

html[data-app-theme="ultra-pro"] .roles-page .table tbody td,
html[data-app-theme="ultra-pro"] .roles-page .role-name,
html[data-app-theme="ultra-pro"] .roles-page .stat-value {
    color: #e5edf7;
}

html[data-app-theme="ultra-pro"] .roles-page .role-number {
    background: #263449;
    color: #cbd5e1;
}

html[data-app-theme="ultra-pro"] .roles-page .admin-protected {
    background: #263449;
    color: #cbd5e1;
}

/* =========================================================
   EMERALD
========================================================= */

html[data-app-theme="emerald"] .roles-page {
    --rp-primary: #16865d;
}

html[data-app-theme="emerald"] .roles-page .header-icon {
    color: #a8f0cb;
}

html[data-app-theme="emerald"] .roles-page .btn-add-role {
    background: #d6f5e4;
    color: #146c43;
}

html[data-app-theme="emerald"] .roles-page .stat-icon.total {
    background: #e2f5eb;
    color: #16865d;
}

html[data-app-theme="emerald"] .roles-page .action-permissions {
    background: #e2f5eb;
    color: #16865d;
    border-color: #c9ead8;
}

/* =========================================================
   CRÈME PRESTIGE — WARM
========================================================= */

html[data-app-theme="warm"] .roles-page {
    --rp-primary: #b66b37;
}

html[data-app-theme="warm"] .roles-page .header-icon {
    color: #ffe0bd;
}

html[data-app-theme="warm"] .roles-page .btn-add-role {
    background: #f3dfc8;
    color: #75451f;
}

html[data-app-theme="warm"] .roles-page .stat-icon.total {
    background: #f8eadb;
    color: #a96c3d;
}

html[data-app-theme="warm"] .roles-page .action-permissions {
    background: #f8eadb;
    color: #9c6437;
    border-color: #ead3ba;
}

/* RESPONSIVE */
@media(max-width:767.98px) {
    .roles-page .roles-header {
        padding: 19px;
    }

    .roles-page .roles-header h4 {
        font-size: 1rem;
    }

    .roles-page .btn-add-role {
        width: 100%;
        justify-content: center;
    }

    .roles-page .stat-card {
        padding: 13px;
    }

    .roles-page .table-footer {
        align-items: flex-start;
        flex-direction: column;
    }
}
</style>

<div class="container-fluid px-3 px-md-4 py-4 roles-page">

    <div class="roles-card">

        {{-- HEADER --}}
        <div class="roles-header d-flex justify-content-between align-items-center flex-wrap gap-3">

            <div class="d-flex align-items-center gap-3 position-relative">
                <div class="header-icon">
                    <i class="bi bi-shield-lock-fill"></i>
                </div>

                <div>
                    <h4>Gestion des rôles</h4>
                    <p class="header-subtitle">
                        Administration des rôles et des autorisations EduManage.
                    </p>
                </div>
            </div>

            <a href="{{ route('config.roles.create') }}" class="btn-add-role">
                <i class="bi bi-plus-circle-fill"></i>
                Nouveau rôle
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

            @if (session('error'))
                <div class="alert alert-danger alert-dismissible fade show mb-4">
                    <i class="bi bi-exclamation-triangle-fill me-2"></i>
                    {{ session('error') }}
                    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                </div>
            @endif

            {{-- STATISTIQUES --}}
            <div class="row g-3 mb-4">

                <div class="col-md-4">
                    <div class="stat-card">
                        <div class="stat-icon total">
                            <i class="bi bi-shield-check"></i>
                        </div>
                        <div>
                            <div class="stat-label">Total des rôles</div>
                            <div class="stat-value">{{ $roles->count() }}</div>
                            <div class="stat-description">Rôles enregistrés</div>
                        </div>
                    </div>
                </div>

                <div class="col-md-4">
                    <div class="stat-card">
                        <div class="stat-icon permissions">
                            <i class="bi bi-key-fill"></i>
                        </div>
                        <div>
                            <div class="stat-label">Permissions attribuées</div>
                            <div class="stat-value">
                                {{ $roles->sum('permissions_count') }}
                            </div>
                            <div class="stat-description">Permissions comptabilisées</div>
                        </div>
                    </div>
                </div>

                <div class="col-md-4">
                    <div class="stat-card">
                        <div class="stat-icon custom">
                            <i class="bi bi-person-badge-fill"></i>
                        </div>
                        <div>
                            <div class="stat-label">Rôles personnalisés</div>
                            <div class="stat-value">
                                {{ $roles->filter(fn($role) => mb_strtolower($role->name) !== 'administrateur')->count() }}
                            </div>
                            <div class="stat-description">Rôles configurables</div>
                        </div>
                    </div>
                </div>

            </div>

            {{-- RECHERCHE --}}
            <div class="filter-panel mb-4">
                <div class="row g-3 align-items-end">

                    <div class="col-lg-8">
                        <label for="roleSearch" class="filter-label">
                            <i class="bi bi-search me-1"></i>
                            Rechercher un rôle
                        </label>

                        <div class="search-wrapper">
                            <i class="bi bi-search"></i>
                            <input type="search" id="roleSearch"
                                   class="form-control filter-control"
                                   placeholder="Nom du rôle, type ou permissions...">
                        </div>
                    </div>

                    <div class="col-lg-4">
                        <label class="filter-label">Type de rôle</label>
                        <select id="roleTypeFilter" class="form-select filter-control">
                            <option value="">Tous les types</option>
                            <option value="administrateur">Administrateur principal</option>
                            <option value="personnalise">Rôle personnalisé</option>
                        </select>
                    </div>

                </div>
            </div>

            {{-- TABLEAU --}}
            <div class="table-responsive">

                <table class="table table-hover align-middle" id="rolesTable">

                    <thead>
                        <tr>
                            <th>N°</th>
                            <th>Nom du rôle</th>
                            <th>Permissions</th>
                            <th>Type</th>
                            <th class="text-end">Actions</th>
                        </tr>
                    </thead>

                    <tbody>

                        @forelse($roles as $role)

                            @php
                                $isAdmin = mb_strtolower($role->name) === 'administrateur';
                                $typeSearch = $isAdmin ? 'administrateur' : 'personnalise';
                            @endphp

                            <tr class="role-row"
                                data-search="{{ mb_strtolower($role->name . ' ' . ($isAdmin ? 'administrateur principal tous les droits' : 'role personnalise')) }}"
                                data-type="{{ $typeSearch }}">

                                <td>
                                    <span class="role-number">{{ $loop->iteration }}</span>
                                </td>

                                <td>
                                    <div class="role-identity">

                                        <div class="role-avatar {{ $isAdmin ? 'admin' : '' }}">
                                            <i class="bi {{ $isAdmin ? 'bi-shield-lock-fill' : 'bi-person-badge-fill' }}"></i>
                                        </div>

                                        <div>
                                            <div class="role-name">{{ $role->name }}</div>
                                            
                                        </div>

                                    </div>
                                </td>

                                <td>
                                    @if($isAdmin)
                                        <span class="permission-badge admin">
                                            <i class="bi bi-infinity"></i>
                                            Tous les droits
                                        </span>
                                    @else
                                        <span class="permission-badge">
                                            <i class="bi bi-key-fill"></i>
                                            {{ $role->permissions_count }} permission(s)
                                        </span>
                                    @endif
                                </td>

                                <td>
                                    @if($isAdmin)
                                        <span class="role-type-badge admin">
                                            <span class="status-dot"></span>
                                            Administrateur principal
                                        </span>
                                    @else
                                        <span class="role-type-badge custom">
                                            <span class="status-dot"></span>
                                            Rôle personnalisé
                                        </span>
                                    @endif
                                </td>

                                <td>
                                    <div class="action-group">

                                        @if($isAdmin)

                                            <span class="admin-protected">
                                                <i class="bi bi-lock-fill"></i>
                                                Protégé
                                            </span>

                                        @else

                                            <a href="{{ route('config.roles.permissions.edit', $role) }}"
                                               class="action-btn action-permissions"
                                               title="Gérer les permissions">
                                                <i class="bi bi-shield-check"></i>
                                                Permissions
                                            </a>

                                            <form action="{{ route('config.roles.destroy', $role) }}"
                                                  method="POST"
                                                  class="d-inline"
                                                  onsubmit="return confirm('Voulez-vous vraiment supprimer ce rôle ?')">
                                                @csrf
                                                @method('DELETE')

                                                <button type="submit"
                                                        class="action-btn action-delete"
                                                        title="Supprimer le rôle">
                                                    <i class="bi bi-trash3"></i>
                                                    Supprimer
                                                </button>
                                            </form>

                                        @endif

                                    </div>
                                </td>

                            </tr>

                        @empty

                            <tr>
                                <td colspan="5" class="empty-state">
                                    <i class="bi bi-shield-lock"></i>
                                    <h6>Aucun rôle enregistré</h6>
                                    <p>Créez votre premier rôle personnalisé.</p>

                                    <a href="{{ route('config.roles.create') }}" class="btn-add-role">
                                        <i class="bi bi-plus-circle-fill"></i>
                                        Créer un rôle
                                    </a>
                                </td>
                            </tr>

                        @endforelse

                        <tr id="noRoleResults" style="display:none;">
                            <td colspan="5" class="empty-state">
                                <i class="bi bi-search"></i>
                                <h6>Aucun résultat trouvé</h6>
                                <p>Essayez avec un autre nom de rôle.</p>
                            </td>
                        </tr>

                    </tbody>

                </table>

            </div>

            {{-- PIED DE TABLEAU --}}
            <div class="table-footer mt-3">

                <div>
                    Nombre de rôles :
                    <strong>{{ $roles->count() }}</strong>

                    <span class="mx-1">|</span>

                    Résultats affichés :
                    <strong id="visibleRolesCount">{{ $roles->count() }}</strong>
                </div>

                <button type="button" class="btn btn-sm btn-outline-secondary"
                        id="resetRoleFilters">
                    <i class="bi bi-arrow-counterclockwise me-1"></i>
                    Réinitialiser
                </button>

            </div>

        </div>
    </div>
</div>

{{-- JAVASCRIPT --}}
<script>
document.addEventListener('DOMContentLoaded', function () {

    const searchInput = document.getElementById('roleSearch');
    const typeFilter = document.getElementById('roleTypeFilter');
    const resetButton = document.getElementById('resetRoleFilters');
    const visibleCount = document.getElementById('visibleRolesCount');
    const noResults = document.getElementById('noRoleResults');

    const rows = Array.from(document.querySelectorAll('.role-row'));

    function filterRoles() {

        const search = (searchInput?.value || '').toLocaleLowerCase('fr').trim();
        const type = (typeFilter?.value || '').toLocaleLowerCase().trim();

        let visible = 0;

        rows.forEach(function (row) {

            const text = (row.dataset.search || '').toLocaleLowerCase();
            const rowType = (row.dataset.type || '').toLocaleLowerCase();

            const matchesSearch = !search || text.includes(search);
            const matchesType = !type || rowType === type;

            const show = matchesSearch && matchesType;

            row.style.display = show ? '' : 'none';

            if (show) visible++;
        });

        if (visibleCount) {
            visibleCount.textContent = visible;
        }

        if (noResults) {
            noResults.style.display =
                visible === 0 && rows.length > 0 ? '' : 'none';
        }
    }

    searchInput?.addEventListener('input', filterRoles);
    typeFilter?.addEventListener('change', filterRoles);

    resetButton?.addEventListener('click', function () {
        if (searchInput) searchInput.value = '';
        if (typeFilter) typeFilter.value = '';

        filterRoles();
    });

});
</script>

@endsection
