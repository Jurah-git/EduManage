@extends('layouts.app')

@section('content')
    <div class="container-fluid py-4 permissions-page">

        {{-- EN-TÊTE --}}
        <div class="permissions-header mb-4">
            <div class="d-flex justify-content-between align-items-center flex-wrap gap-3">
                <div>
                    <div class="permissions-eyebrow">
                        <i class="bi bi-shield-check"></i>
                        GESTION DES ACCÈS
                    </div>

                    <h2 class="permissions-title mb-1">
                        <i class="bi bi-shield-lock-fill"></i>
                        Permissions du rôle : {{ $role->name }}
                    </h2>

                    <p class="permissions-subtitle mb-0">
                        Configurez précisément les autorisations accordées à ce rôle.
                    </p>
                </div>

                <a href="{{ route('config.roles.index') }}" class="btn permissions-back-btn">
                    <i class="bi bi-arrow-left"></i>
                    Retour aux rôles
                </a>
            </div>
        </div>

        {{-- ERREURS --}}
        @if ($errors->any())
            <div class="alert permissions-error-alert mb-4">
                <div class="d-flex align-items-start gap-2">
                    <i class="bi bi-exclamation-triangle-fill"></i>
                    <div>
                        <strong>Une erreur est survenue :</strong>
                        <ul class="mb-0 mt-2">
                            @foreach ($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                </div>
            </div>
        @endif

        {{-- INFORMATION --}}
        <div class="permissions-info mb-4">
            <div class="permissions-info-icon">
                <i class="bi bi-info-circle-fill"></i>
            </div>
            <div>
                <strong>Configuration des autorisations</strong>
                <p class="mb-0">
                    Cochez les permissions nécessaires, puis cliquez sur
                    <strong>Enregistrer les permissions</strong> pour appliquer les modifications.
                </p>
            </div>
        </div>

        @php
            $permissionsSelectionnees = old('permissions', $selectedPermissions);
        @endphp

        <form action="{{ route('config.roles.permissions.update', $role) }}" method="POST" id="permissionsForm">
            @csrf
            @method('PUT')

            {{-- CONTENU --}}
            <div class="permissions-main-card">

                <div class="permissions-card-heading">
                    <div>
                        <h5 class="mb-1">
                            <i class="bi bi-grid-3x3-gap-fill"></i>
                            Autorisations par module
                        </h5>
                        <p class="mb-0">
                            Activez ou désactivez les différentes actions.
                        </p>
                    </div>

                    <div class="permissions-role-badge">
                        <i class="bi bi-person-badge"></i>
                        {{ $role->name }}
                    </div>
                </div>

                <div class="permissions-card-body">

                    @foreach ($modules as $moduleKey => $moduleLabel)
                        @php
                            $actionsDuModule = $permissionsParModule[$moduleKey] ?? [];
                        @endphp

                        @if (count($actionsDuModule))
                            <div class="module-permission mb-4">

                                {{-- TITRE MODULE --}}
                                <div class="module-permission-heading">
                                    <div class="module-icon">
                                        <i class="bi bi-grid-fill"></i>
                                    </div>

                                    <div>
                                        <h5 class="mb-0">{{ $moduleLabel }}</h5>
                                        <small>
                                            {{ count($actionsDuModule) }}
                                            autorisation(s) disponible(s)
                                        </small>
                                    </div>
                                </div>

                                {{-- TABLEAU --}}
                                <div class="table-responsive">
                                    <table class="table permission-table align-middle mb-0">
                                        <thead>
                                            <tr>
                                                <th class="module-column">
                                                    Module
                                                </th>

                                                @foreach ($actionsDuModule as $actionKey => $actionLabel)
                                                    <th class="text-center">
                                                        {{ $actionLabel }}
                                                    </th>
                                                @endforeach
                                            </tr>
                                        </thead>

                                        <tbody>
                                            <tr>
                                                <th class="module-name-cell">
                                                    <i class="bi bi-folder2-open"></i>
                                                    {{ $moduleLabel }}
                                                </th>

                                                @foreach ($actionsDuModule as $actionKey => $actionLabel)
                                                    @php
                                                        $permissionName = $moduleKey . '.' . $actionKey;

                                                        $permissionExiste = $permissions->contains(
                                                            'name',
                                                            $permissionName,
                                                        );

                                                        $estCochee = in_array(
                                                            $permissionName,
                                                            $permissionsSelectionnees,
                                                            true,
                                                        );
                                                    @endphp

                                                    <td class="text-center permission-cell">
                                                        @if ($permissionExiste)
                                                            <label
                                                                class="permission-toggle {{ $estCochee ? 'active' : '' }}">

                                                                <input type="checkbox"
                                                                    class="form-check-input permission-checkbox"
                                                                    name="permissions[]" value="{{ $permissionName }}"
                                                                    aria-label="{{ $moduleLabel }} - {{ $actionLabel }}"
                                                                    {{ $estCochee ? 'checked' : '' }}>

                                                                <span class="permission-status">
                                                                    {{ $estCochee ? 'Autorisé' : 'Refusé' }}
                                                                </span>

                                                            </label>
                                                        @else
                                                            <span class="permission-missing">
                                                                <i class="bi bi-exclamation-circle"></i>
                                                                Absente
                                                            </span>
                                                        @endif
                                                    </td>
                                                @endforeach
                                            </tr>
                                        </tbody>
                                    </table>
                                </div>

                            </div>
                        @endif
                    @endforeach

                </div>
            </div>

            {{-- ACTIONS --}}
            <div class="permissions-actions mt-4">

                <div class="d-flex flex-wrap gap-2">
                    <button type="button" id="selectAllPermissions" class="btn permissions-select-btn">
                        <i class="bi bi-check2-square"></i>
                        Tout cocher
                    </button>

                    <button type="button" id="clearAllPermissions" class="btn permissions-clear-btn">
                        <i class="bi bi-square"></i>
                        Tout décocher
                    </button>
                </div>

                <button type="submit" class="btn permissions-save-btn">
                    <i class="bi bi-save2"></i>
                    Enregistrer les permissions
                </button>

            </div>
        </form>
    </div>

    <style>
        /* =====================================================
       BASE
    ===================================================== */

        .permissions-page {
            --perm-primary: #2563eb;
            --perm-primary-dark: #1d4ed8;
            --perm-gold: #f2cc70;
            --perm-heading: #14213d;
            --perm-text: #475569;
            --perm-muted: #64748b;
            --perm-surface: #ffffff;
            --perm-background: #f8fafc;
            --perm-border: #e2e8f0;
            --perm-table-head: #f1f5f9;
            --perm-table-cell: #ffffff;
            --perm-module-bg: #ffffff;
            --perm-input-bg: #ffffff;
            --perm-input-border: #cbd5e1;
            --perm-info-bg: #eff6ff;
            --perm-info-text: #1e40af;
            --perm-danger-bg: #fef2f2;
            --perm-danger-text: #991b1b;

            color: var(--perm-text);
        }

        /* EN-TÊTE */

        .permissions-header {
            padding: 25px 28px;
            border-radius: 17px;
            color: #ffffff;
            background: linear-gradient(120deg, #0b1933 0%, #15366b 65%, #1d4ed8 100%);
            box-shadow: 0 8px 22px rgba(15, 35, 75, .15);
            position: relative;
            overflow: hidden;
        }

        .permissions-header::after {
            content: "";
            position: absolute;
            width: 230px;
            height: 230px;
            border: 35px solid rgba(255, 255, 255, .06);
            border-radius: 50%;
            right: -65px;
            top: -105px;
            pointer-events: none;
        }

        .permissions-eyebrow {
            color: #f2cc70;
            font-size: 11px;
            font-weight: 800;
            letter-spacing: 1.5px;
            margin-bottom: 9px;
        }

        .permissions-eyebrow i {
            margin-right: 5px;
        }

        .permissions-title {
            color: #ffffff;
            font-size: 23px;
            font-weight: 800;
        }

        .permissions-title>i {
            color: #f2cc70;
            margin-right: 7px;
        }

        .permissions-subtitle {
            color: rgba(255, 255, 255, .78);
            font-size: 13px;
        }

        .permissions-back-btn {
            color: #ffffff;
            background: rgba(255, 255, 255, .12);
            border: 1px solid rgba(255, 255, 255, .28);
            border-radius: 9px;
            padding: 10px 16px;
            font-weight: 600;
            transition: .2s ease;
            position: relative;
            z-index: 1;
        }

        .permissions-back-btn:hover {
            color: #0b1933;
            background: #f2cc70;
            border-color: #f2cc70;
            transform: translateY(-1px);
        }

        /* ALERTES */

        .permissions-error-alert {
            background: var(--perm-danger-bg);
            color: var(--perm-danger-text);
            border: 1px solid rgba(220, 38, 38, .2);
            border-radius: 11px;
            padding: 16px 18px;
        }

        .permissions-error-alert>div>i {
            font-size: 20px;
            margin-top: 2px;
        }

        /* INFORMATION */

        .permissions-info {
            display: flex;
            align-items: center;
            gap: 13px;
            padding: 16px 19px;
            background: var(--perm-info-bg);
            color: var(--perm-info-text);
            border: 1px solid rgba(37, 99, 235, .15);
            border-radius: 12px;
        }

        .permissions-info-icon {
            width: 39px;
            height: 39px;
            min-width: 39px;
            display: flex;
            align-items: center;
            justify-content: center;
            background: rgba(37, 99, 235, .1);
            border-radius: 10px;
            font-size: 19px;
        }

        .permissions-info strong {
            font-size: 13px;
        }

        .permissions-info p {
            font-size: 12px;
            margin-top: 3px;
        }

        /* CARTE PRINCIPALE */

        .permissions-main-card {
            background: var(--perm-surface);
            border: 1px solid var(--perm-border);
            border-radius: 16px;
            overflow: hidden;
            box-shadow: 0 5px 18px rgba(15, 23, 42, .05);
        }

        .permissions-card-heading {
            display: flex;
            justify-content: space-between;
            align-items: center;
            flex-wrap: wrap;
            gap: 15px;
            padding: 20px 23px;
            border-bottom: 1px solid var(--perm-border);
            background: var(--perm-background);
        }

        .permissions-card-heading h5 {
            color: var(--perm-heading);
            font-weight: 800;
            font-size: 16px;
        }

        .permissions-card-heading h5 i {
            color: var(--perm-primary);
            margin-right: 7px;
        }

        .permissions-card-heading p {
            color: var(--perm-muted);
            font-size: 12px;
        }

        .permissions-role-badge {
            display: inline-flex;
            align-items: center;
            gap: 7px;
            padding: 8px 13px;
            border-radius: 8px;
            background: rgba(37, 99, 235, .09);
            color: var(--perm-primary);
            font-size: 12px;
            font-weight: 700;
        }

        .permissions-card-body {
            padding: 23px;
        }

        /* MODULES */

        .module-permission {
            padding: 17px;
            background: var(--perm-module-bg);
            border: 1px solid var(--perm-border);
            border-radius: 13px;
            transition: .2s ease;
        }

        .module-permission:last-child {
            margin-bottom: 0 !important;
        }

        .module-permission-heading {
            display: flex;
            align-items: center;
            gap: 11px;
            margin-bottom: 15px;
        }

        .module-icon {
            width: 38px;
            height: 38px;
            min-width: 38px;
            display: flex;
            align-items: center;
            justify-content: center;
            color: var(--perm-primary);
            background: rgba(37, 99, 235, .1);
            border-radius: 10px;
            font-size: 17px;
        }

        .module-permission-heading h5 {
            color: var(--perm-heading);
            font-size: 14px;
            font-weight: 800;
        }

        .module-permission-heading small {
            color: var(--perm-muted);
            font-size: 11px;
        }

        /* TABLEAUX */

        .permission-table {
            border-color: var(--perm-border);
            color: var(--perm-text);
            width: 100%;
        }

        .permission-table th,
        .permission-table td {
            vertical-align: middle;
            white-space: nowrap;
            border-color: var(--perm-border);
            padding: 11px 13px;
        }

        .permission-table thead th {
            background: var(--perm-table-head) !important;
            color: var(--perm-heading) !important;
            font-size: 11px;
            font-weight: 800;
            text-transform: uppercase;
            letter-spacing: .3px;
        }

        .permission-table .module-column {
            min-width: 180px;
        }

        .permission-table tbody th {
            background: var(--perm-table-head) !important;
        }

        .permission-table tbody td {
            background: var(--perm-table-cell) !important;
        }

        .module-name-cell {
            color: var(--perm-heading) !important;
            font-size: 12px;
            font-weight: 700;
        }

        .module-name-cell i {
            color: var(--perm-primary);
            margin-right: 5px;
        }

        .permission-cell {
            min-width: 125px;
        }

        /* TOGGLE */

        .permission-toggle {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 7px;
            min-width: 108px;
            padding: 7px 10px;
            border-radius: 8px;
            background: #fee2e2;
            color: #991b1b;
            cursor: pointer;
            transition: .2s ease;
            border: 1px solid #fecaca;
            margin: 0;
        }

        .permission-toggle.active {
            background: #dcfce7;
            color: #166534;
            border-color: #bbf7d0;
        }

        .permission-toggle:hover {
            transform: translateY(-1px);
            box-shadow: 0 3px 8px rgba(0, 0, 0, .06);
        }

        .permission-toggle .form-check-input {
            margin: 0;
            cursor: pointer;
            width: 15px;
            height: 15px;
            border-color: var(--perm-input-border);
        }

        .permission-toggle .form-check-input:checked {
            background-color: #16a34a;
            border-color: #16a34a;
        }

        .permission-status {
            font-size: 11px;
            font-weight: 800;
        }

        .permission-missing {
            color: #d97706;
            font-size: 11px;
            font-weight: 700;
        }

        /* ACTIONS */

        .permissions-actions {
            display: flex;
            justify-content: space-between;
            align-items: center;
            flex-wrap: wrap;
            gap: 12px;
        }

        .permissions-select-btn,
        .permissions-clear-btn,
        .permissions-save-btn {
            border-radius: 9px;
            padding: 10px 16px;
            font-size: 12px;
            font-weight: 700;
            transition: .2s ease;
        }

        .permissions-select-btn {
            color: var(--perm-primary);
            background: var(--perm-surface);
            border: 1px solid var(--perm-primary);
        }

        .permissions-select-btn:hover {
            color: #ffffff;
            background: var(--perm-primary);
        }

        .permissions-clear-btn {
            color: var(--perm-text);
            background: var(--perm-surface);
            border: 1px solid var(--perm-border);
        }

        .permissions-clear-btn:hover {
            color: #ffffff;
            background: #64748b;
            border-color: #64748b;
        }

        .permissions-save-btn {
            color: #ffffff;
            background: linear-gradient(120deg, #1d4ed8, #2563eb);
            border: 0;
            box-shadow: 0 4px 12px rgba(37, 99, 235, .2);
        }

        .permissions-save-btn:hover {
            color: #ffffff;
            background: linear-gradient(120deg, #1e40af, #1d4ed8);
            transform: translateY(-1px);
            box-shadow: 0 6px 15px rgba(37, 99, 235, .3);
        }

        /* =====================================================
       THÈME SOMBRE
    ===================================================== */

        html[data-app-theme="dark"] .permissions-page {
            --perm-heading: #f1f5f9;
            --perm-text: #d1d5db;
            --perm-muted: #9ca3af;
            --perm-surface: #172033;
            --perm-background: #111827;
            --perm-border: #334155;
            --perm-table-head: #253248;
            --perm-table-cell: #172033;
            --perm-module-bg: #172033;
            --perm-input-bg: #1e293b;
            --perm-input-border: #475569;
            --perm-info-bg: #172c4b;
            --perm-info-text: #bfdbfe;
            --perm-danger-bg: #451a1a;
            --perm-danger-text: #fecaca;
        }

        html[data-app-theme="dark"] .permissions-header {
            background: linear-gradient(120deg, #080f1e, #142747 65%, #1e40af);
        }

        html[data-app-theme="dark"] .permissions-back-btn {
            color: #f1f5f9;
        }

        html[data-app-theme="dark"] .permissions-card-heading,
        html[data-app-theme="dark"] .module-permission,
        html[data-app-theme="dark"] .permissions-main-card {
            background-color: var(--perm-surface);
        }

        html[data-app-theme="dark"] .permission-table,
        html[data-app-theme="dark"] .permission-table th,
        html[data-app-theme="dark"] .permission-table td {
            color: var(--perm-text);
            border-color: var(--perm-border);
        }

        html[data-app-theme="dark"] .permission-table thead th,
        html[data-app-theme="dark"] .permission-table tbody th {
            background: var(--perm-table-head) !important;
            color: var(--perm-heading) !important;
        }

        html[data-app-theme="dark"] .permission-table tbody td {
            background: var(--perm-table-cell) !important;
            color: var(--perm-text) !important;
        }

        html[data-app-theme="dark"] .permissions-select-btn,
        html[data-app-theme="dark"] .permissions-clear-btn {
            background: #1e293b;
            color: #dbeafe;
            border-color: #475569;
        }

        html[data-app-theme="dark"] .permissions-select-btn:hover {
            background: var(--perm-primary);
            color: #ffffff;
        }

        html[data-app-theme="dark"] .permissions-clear-btn:hover {
            background: #64748b;
            color: #ffffff;
        }

        html[data-app-theme="dark"] .permissions-role-badge {
            background: #1e3a5f;
            color: #bfdbfe;
        }

        html[data-app-theme="dark"] .permission-toggle {
            background: #451a1a;
            color: #fecaca;
            border-color: #7f1d1d;
        }

        html[data-app-theme="dark"] .permission-toggle.active {
            background: #123c2a;
            color: #bbf7d0;
            border-color: #166534;
        }

        html[data-app-theme="dark"] .permission-toggle .form-check-input {
            background-color: #334155;
            border-color: #64748b;
        }

        html[data-app-theme="dark"] .permission-toggle .form-check-input:checked {
            background-color: #16a34a;
            border-color: #16a34a;
        }

        /* =====================================================
       ULTRA PRO
    ===================================================== */

        html[data-app-theme="ultra-pro"] .permissions-page {
            --perm-heading: #eaf0ff;
            --perm-text: #cbd5e1;
            --perm-muted: #94a3b8;
            --perm-surface: #111c32;
            --perm-background: #0b1528;
            --perm-border: #263957;
            --perm-table-head: #1b2c48;
            --perm-table-cell: #111c32;
            --perm-module-bg: #111c32;
            --perm-info-bg: #172c4b;
            --perm-info-text: #bfdbfe;
            --perm-danger-bg: #451a1a;
            --perm-danger-text: #fecaca;
        }

        html[data-app-theme="ultra-pro"] .permissions-header {
            background: linear-gradient(120deg, #050b18, #102747 65%, #1e40af);
        }

        html[data-app-theme="ultra-pro"] .permissions-main-card,
        html[data-app-theme="ultra-pro"] .permissions-card-heading,
        html[data-app-theme="ultra-pro"] .module-permission {
            background-color: var(--perm-surface);
        }

        html[data-app-theme="ultra-pro"] .permission-table,
        html[data-app-theme="ultra-pro"] .permission-table th,
        html[data-app-theme="ultra-pro"] .permission-table td {
            color: var(--perm-text);
            border-color: var(--perm-border);
        }

        html[data-app-theme="ultra-pro"] .permission-table thead th,
        html[data-app-theme="ultra-pro"] .permission-table tbody th {
            background: var(--perm-table-head) !important;
            color: var(--perm-heading) !important;
        }

        html[data-app-theme="ultra-pro"] .permission-table tbody td {
            background: var(--perm-table-cell) !important;
            color: var(--perm-text) !important;
        }

        html[data-app-theme="ultra-pro"] .permissions-select-btn,
        html[data-app-theme="ultra-pro"] .permissions-clear-btn {
            background: #1b2c48;
            color: #dbeafe;
            border-color: #3b5275;
        }

        html[data-app-theme="ultra-pro"] .permissions-role-badge {
            background: #1e3a5f;
            color: #bfdbfe;
        }

        html[data-app-theme="ultra-pro"] .permission-toggle {
            background: #451a1a;
            color: #fecaca;
            border-color: #7f1d1d;
        }

        html[data-app-theme="ultra-pro"] .permission-toggle.active {
            background: #123c2a;
            color: #bbf7d0;
            border-color: #166534;
        }

        /* =====================================================
       ÉMERAUDE
    ===================================================== */

        html[data-app-theme="emerald"] .permissions-page {
            --perm-primary: #059669;
            --perm-primary-dark: #047857;
            --perm-heading: #123c32;
            --perm-text: #36594e;
            --perm-muted: #648276;
            --perm-surface: #ffffff;
            --perm-background: #f0fdf8;
            --perm-border: #cce9dc;
            --perm-table-head: #e5f5ed;
            --perm-table-cell: #ffffff;
            --perm-module-bg: #ffffff;
            --perm-info-bg: #ecfdf5;
            --perm-info-text: #065f46;
        }

        html[data-app-theme="emerald"] .permissions-header {
            background: linear-gradient(120deg, #064e3b, #047857 65%, #10b981);
        }

        html[data-app-theme="emerald"] .permissions-eyebrow,
        html[data-app-theme="emerald"] .permissions-title>i {
            color: #a7f3d0;
        }

        html[data-app-theme="emerald"] .permissions-save-btn {
            background: linear-gradient(120deg, #047857, #059669);
        }

        html[data-app-theme="emerald"] .permission-toggle.active {
            background: #d1fae5;
            color: #065f46;
            border-color: #a7f3d0;
        }

        /* =====================================================
       CRÈME PRESTIGE
    ===================================================== */

        html[data-app-theme="warm"] .permissions-page {
            --perm-primary: #a16207;
            --perm-primary-dark: #854d0e;
            --perm-heading: #49351e;
            --perm-text: #66543d;
            --perm-muted: #927d60;
            --perm-surface: #fffdf8;
            --perm-background: #faf4e8;
            --perm-border: #e8dcc5;
            --perm-table-head: #f3ead9;
            --perm-table-cell: #fffdf8;
            --perm-module-bg: #fffdf8;
            --perm-info-bg: #fef7e6;
            --perm-info-text: #854d0e;
        }

        html[data-app-theme="warm"] .permissions-header {
            background: linear-gradient(120deg, #49351e, #78552d 65%, #a16207);
        }

        html[data-app-theme="warm"] .permissions-eyebrow,
        html[data-app-theme="warm"] .permissions-title>i {
            color: #f6d68a;
        }

        html[data-app-theme="warm"] .permissions-save-btn {
            background: linear-gradient(120deg, #854d0e, #b7791f);
        }

        html[data-app-theme="warm"] .permission-toggle.active {
            background: #dcfce7;
            color: #166534;
            border-color: #bbf7d0;
        }

        /* RESPONSIVE */

        @media (max-width: 768px) {
            .permissions-header {
                padding: 20px;
            }

            .permissions-title {
                font-size: 19px;
            }

            .permissions-card-body {
                padding: 13px;
            }

            .module-permission {
                padding: 12px;
            }

            .permissions-actions {
                align-items: stretch;
            }

            .permissions-actions>.btn {
                width: 100%;
            }

            .permissions-actions>div {
                width: 100%;
            }

            .permissions-actions>div .btn {
                flex: 1;
            }

            .permissions-role-badge {
                width: fit-content;
            }
        }
    </style>

    <script>
        document.addEventListener('DOMContentLoaded', function() {

            const checkboxes = document.querySelectorAll('.permission-checkbox');
            const selectAllButton = document.getElementById('selectAllPermissions');
            const clearAllButton = document.getElementById('clearAllPermissions');

            function actualiserEtat(checkbox) {
                const label = checkbox.closest('.permission-toggle');

                if (!label) return;

                const status = label.querySelector('.permission-status');

                if (checkbox.checked) {
                    label.classList.add('active');
                    status.textContent = 'Autorisé';
                } else {
                    label.classList.remove('active');
                    status.textContent = 'Refusé';
                }
            }

            checkboxes.forEach(function(checkbox) {
                checkbox.addEventListener('change', function() {
                    actualiserEtat(checkbox);
                });

                actualiserEtat(checkbox);
            });

            if (selectAllButton) {
                selectAllButton.addEventListener('click', function() {
                    checkboxes.forEach(function(checkbox) {
                        checkbox.checked = true;
                        actualiserEtat(checkbox);
                    });
                });
            }

            if (clearAllButton) {
                clearAllButton.addEventListener('click', function() {
                    checkboxes.forEach(function(checkbox) {
                        checkbox.checked = false;
                        actualiserEtat(checkbox);
                    });
                });
            }

        });
    </script>
@endsection
