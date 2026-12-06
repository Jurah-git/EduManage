@extends('layouts.app')

@section('content')

    <div class="classes-page">

        <style>
            /* =====================================================
               VARIABLES ET STRUCTURE
            ===================================================== */

            .classes-page {
                --classes-card: #ffffff;
                --classes-text: #26364d;
                --classes-muted: #8793a5;
                --classes-border: #e8edf4;
                --classes-soft: #f7f9fc;
                --classes-row-hover: #f1f6fc;
                --classes-primary: #1765a9;
                --classes-primary-dark: #104c83;
                --classes-accent: #f2cc70;
                --classes-shadow: 0 8px 28px rgba(31, 45, 61, .055);
                --classes-banner-start: #0b1933;
                --classes-banner-mid: #123b70;
                --classes-banner-end: #1765a9;

                padding: 20px 24px;
                color: var(--classes-text);
            }

            /* =====================================================
               BANDEAU PRINCIPAL
            ===================================================== */

            .classes-hero {
                position: relative;
                overflow: hidden;
                isolation: isolate;
                padding: 27px 30px;
                margin-bottom: 21px;
                border-radius: 19px;
                color: #fff;
                background: linear-gradient(120deg,
                        var(--classes-banner-start),
                        var(--classes-banner-mid) 55%,
                        var(--classes-banner-end));
                box-shadow: 0 12px 30px rgba(17, 53, 99, .18);
                border: 1px solid rgba(255, 255, 255, .08);
            }

            .classes-hero::before {
                content: "";
                position: absolute;
                z-index: -1;
                width: 260px;
                height: 260px;
                right: 5%;
                top: -155px;
                border-radius: 50%;
                background: rgba(255, 255, 255, .07);
                border: 1px solid rgba(255, 255, 255, .08);
            }

            .classes-hero::after {
                content: "";
                position: absolute;
                z-index: -1;
                width: 180px;
                height: 180px;
                right: 22%;
                bottom: -135px;
                border-radius: 50%;
                background: rgba(242, 204, 112, .10);
            }

            .classes-hero-content {
                position: relative;
                z-index: 2;
                display: flex;
                align-items: center;
                justify-content: space-between;
                gap: 20px;
            }

            .classes-hero-left {
                display: flex;
                align-items: center;
                gap: 17px;
            }

            .classes-hero-icon {
                width: 58px;
                height: 58px;
                display: flex;
                align-items: center;
                justify-content: center;
                flex-shrink: 0;
                border-radius: 17px;
                color: var(--classes-accent);
                background: rgba(255, 255, 255, .12);
                border: 1px solid rgba(255, 255, 255, .18);
                font-size: 25px;
                box-shadow: inset 0 1px 0 rgba(255, 255, 255, .08);
            }

            .classes-hero h2 {
                margin: 0 0 7px;
                color: #fff;
                font-size: 24px;
                font-weight: 850;
                letter-spacing: -.5px;
            }

            .classes-hero p {
                margin: 0;
                color: rgba(255, 255, 255, .78);
                font-size: 13px;
            }

            /* =====================================================
               BOUTON NOUVELLE CLASSE
               DORÉ DANS TOUS LES THÈMES
            ===================================================== */

            .classes-page .btn-add-classe {
                display: inline-flex;
                align-items: center;
                justify-content: center;
                gap: 9px;
                padding: 12px 19px;
                border-radius: 11px;
                background: linear-gradient(135deg, #ffdc83, #f2bd45);
                color: #172b49;
                font-size: 13px;
                font-weight: 850;
                text-decoration: none;
                white-space: nowrap;
                border: 1px solid #f5c65e;
                transition: .25s ease;
                box-shadow: 0 5px 14px rgba(0, 0, 0, .16);
            }

            .classes-page .btn-add-classe i {
                font-size: 15px;
                color: #172b49;
            }

            .classes-page .btn-add-classe:hover {
                background: linear-gradient(135deg, #ffe7a8, #ffd16b);
                color: #10213b;
                border-color: #ffdc83;
                transform: translateY(-2px);
                box-shadow: 0 8px 19px rgba(0, 0, 0, .22);
            }

            /* =====================================================
               ALERTES
            ===================================================== */

            .classes-alert {
                padding: 13px 16px;
                border: none;
                border-radius: 11px;
                font-size: 13px;
                font-weight: 600;
                margin-bottom: 16px;
                box-shadow: 0 3px 12px rgba(0, 0, 0, .035);
            }

            /* =====================================================
               CARTE PRINCIPALE
            ===================================================== */

            .classes-card {
                height: calc(100vh - 190px);
                min-height: 400px;
                display: flex;
                flex-direction: column;
                overflow: hidden;
                background: var(--classes-card);
                border: 1px solid var(--classes-border);
                border-radius: 17px;
                box-shadow: var(--classes-shadow);
                transition: background .2s, border-color .2s;
            }

            /* =====================================================
               HEADER DU TABLEAU
            ===================================================== */

            .classes-card-header {
                flex-shrink: 0;
                display: flex;
                align-items: center;
                justify-content: space-between;
                gap: 20px;
                padding: 19px 22px;
                border-bottom: 1px solid var(--classes-border);
                background: var(--classes-card);
            }

            .classes-card-title h5 {
                margin: 0 0 5px;
                color: var(--classes-text);
                font-size: 16px;
                font-weight: 850;
            }

            .classes-card-title h5 i {
                color: var(--classes-primary);
            }

            .classes-card-title p {
                margin: 0;
                color: var(--classes-muted);
                font-size: 12px;
            }

            /* =====================================================
               RECHERCHE
            ===================================================== */

            .classes-search {
                position: relative;
                width: 280px;
                max-width: 100%;
            }

            .classes-search input {
                width: 100%;
                height: 42px;
                padding: 0 13px 0 39px;
                border: 1px solid var(--classes-border);
                border-radius: 10px;
                outline: none;
                background: var(--classes-soft);
                color: var(--classes-text);
                font-size: 12px;
                transition: .2s;
            }

            .classes-search input::placeholder {
                color: var(--classes-muted);
            }

            .classes-search input:focus {
                border-color: var(--classes-primary);
                background: var(--classes-card);
                box-shadow: 0 0 0 3px rgba(56, 165, 208, .11);
            }

            .classes-search i {
                position: absolute;
                left: 14px;
                top: 50%;
                transform: translateY(-50%);
                color: var(--classes-muted);
                font-size: 13px;
            }

            /* =====================================================
               TABLEAU SCROLLABLE
            ===================================================== */

            .classes-table-wrapper {
                flex: 1;
                min-height: 0;
                overflow-y: auto;
                overflow-x: auto;
                scrollbar-width: thin;
                scrollbar-color: #bdc9d8 transparent;
            }

            .classes-table-wrapper::-webkit-scrollbar {
                width: 7px;
                height: 7px;
            }

            .classes-table-wrapper::-webkit-scrollbar-track {
                background: transparent;
            }

            .classes-table-wrapper::-webkit-scrollbar-thumb {
                background: #bdc9d8;
                border-radius: 10px;
            }

            .classes-table {
                width: 100%;
                min-width: 600px;
                margin: 0;
                border-collapse: separate;
                border-spacing: 0;
            }

            .classes-table thead th {
                position: sticky;
                top: 0;
                z-index: 5;
                padding: 15px 20px;
                background: var(--classes-soft);
                color: var(--classes-muted);
                border-bottom: 1px solid var(--classes-border);
                font-size: 10px;
                font-weight: 850;
                letter-spacing: .8px;
                text-transform: uppercase;
                white-space: nowrap;
            }

            .classes-table tbody td {
                padding: 15px 20px;
                vertical-align: middle;
                border-bottom: 1px solid var(--classes-border);
                background: var(--classes-card);
                transition: background .18s;
            }

            .classes-table tbody tr {
                transition: background .2s;
            }

            .classes-table tbody tr:hover td {
                background: var(--classes-row-hover);
            }

            .classes-table tbody tr:last-child td {
                border-bottom: none;
            }

            /* =====================================================
               NOM DE CLASSE
            ===================================================== */

            .classe-name {
                display: flex;
                align-items: center;
                gap: 12px;
            }

            .classe-avatar {
                width: 42px;
                height: 42px;
                display: flex;
                align-items: center;
                justify-content: center;
                flex-shrink: 0;
                border-radius: 12px;
                background: #edf5ff;
                color: var(--classes-primary);
                font-size: 17px;
                border: 1px solid rgba(23, 101, 169, .06);
            }

            .classe-name strong {
                display: block;
                color: var(--classes-text);
                font-size: 13px;
                font-weight: 850;
            }

            .classe-name small {
                display: block;
                margin-top: 3px;
                color: var(--classes-muted);
                font-size: 10px;
            }

            /* =====================================================
               BADGE ÉLÈVES
            ===================================================== */

            .classe-eleves-badge {
                display: inline-flex;
                align-items: center;
                gap: 7px;
                padding: 8px 12px;
                border-radius: 9px;
                background: #edf5ff;
                color: var(--classes-primary);
                font-size: 11px;
                font-weight: 800;
                white-space: nowrap;
            }

            /* =====================================================
               ACTIONS
            ===================================================== */

            .classe-actions {
                display: flex;
                align-items: center;
                gap: 8px;
            }

            .classe-actions form {
                margin: 0;
            }

            .btn-classe-action {
                display: inline-flex;
                align-items: center;
                justify-content: center;
                gap: 6px;
                padding: 8px 11px;
                border-radius: 8px;
                border: none;
                font-size: 11px;
                font-weight: 750;
                text-decoration: none;
                white-space: nowrap;
                transition: .2s ease;
                cursor: pointer;
            }

            .btn-classe-action:hover {
                transform: translateY(-2px);
            }

            .btn-classe-edit {
                color: #a36b08;
                background: #fff6df;
            }

            .btn-classe-edit:hover {
                color: #fff;
                background: #d99a1b;
            }

            .btn-classe-delete {
                color: #c13b48;
                background: #fff0f1;
            }

            .btn-classe-delete:hover {
                color: #fff;
                background: #dc3545;
            }

            /* =====================================================
               AUCUNE CLASSE
            ===================================================== */

            .classes-empty {
                padding: 65px 20px !important;
                text-align: center;
                color: var(--classes-muted);
            }

            .classes-empty i {
                display: block;
                margin-bottom: 14px;
                font-size: 38px;
                color: var(--classes-muted);
                opacity: .65;
            }

            .classes-empty strong {
                display: block;
                margin-bottom: 6px;
                color: var(--classes-text);
                font-size: 14px;
                font-weight: 800;
            }

            .classes-empty span {
                font-size: 12px;
            }

            /* =====================================================
               AUCUN RÉSULTAT
            ===================================================== */

            .classes-no-result {
                display: none;
                padding: 40px 15px;
                text-align: center;
                color: var(--classes-muted);
                font-size: 13px;
            }

            .classes-no-result i {
                display: block;
                margin-bottom: 10px;
                font-size: 25px;
            }

            /* =====================================================
               FOOTER ET PAGINATION
            ===================================================== */

            .classes-card-footer {
                flex-shrink: 0;
                display: flex;
                align-items: center;
                justify-content: space-between;
                gap: 15px;
                flex-wrap: wrap;
                padding: 14px 22px;
                background: var(--classes-card);
                border-top: 1px solid var(--classes-border);
            }

            .classes-pagination-info {
                color: var(--classes-muted);
                font-size: 11px;
                font-weight: 600;
            }

            .classes-pagination-info strong {
                color: var(--classes-text);
                font-weight: 850;
            }

            .classes-pagination-controls {
                display: flex;
                align-items: center;
                justify-content: flex-end;
                gap: 18px;
                flex-wrap: wrap;
            }

            .classes-per-page {
                display: flex;
                align-items: center;
                gap: 8px;
                color: var(--classes-muted);
                font-size: 11px;
                font-weight: 600;
                margin: 0;
            }

            .classes-per-page select {
                padding: 7px 10px;
                border: 1px solid var(--classes-border);
                border-radius: 8px;
                background: var(--classes-soft);
                color: var(--classes-text);
                font-size: 11px;
                font-weight: 750;
                outline: none;
                cursor: pointer;
            }

            .classes-per-page select:focus {
                border-color: var(--classes-primary);
                box-shadow: 0 0 0 3px rgba(56, 165, 208, .10);
            }

            .classes-pagination nav {
                margin: 0;
            }

            .classes-pagination .pagination {
                margin: 0;
                gap: 4px;
            }

            .classes-pagination .page-link {
                padding: 7px 10px;
                border: 1px solid var(--classes-border);
                border-radius: 8px !important;
                background: var(--classes-card);
                color: var(--classes-text);
                font-size: 11px;
                font-weight: 750;
                box-shadow: none;
            }

            .classes-pagination .page-link:hover {
                border-color: var(--classes-primary);
                color: var(--classes-primary);
                background: var(--classes-soft);
            }

            .classes-pagination .page-item.active .page-link {
                border-color: var(--classes-primary);
                background: var(--classes-primary);
                color: #fff;
            }

            .classes-pagination .page-item.disabled .page-link {
                background: var(--classes-soft);
                color: var(--classes-muted);
            }

            /* =====================================================
               THÈME SOMBRE
            ===================================================== */

            html[data-app-theme="dark"] .classes-page,
            html[data-app-theme="ultra-pro"] .classes-page {
                --classes-card: #1e293b;
                --classes-text: #e5edf7;
                --classes-muted: #9aaabe;
                --classes-border: #334155;
                --classes-soft: #263449;
                --classes-row-hover: #293b52;
                --classes-primary: #93c5fd;
                --classes-primary-dark: #dbeafe;
                --classes-shadow: 0 8px 28px rgba(0, 0, 0, .20);
            }

            html[data-app-theme="dark"] .classes-hero,
            html[data-app-theme="ultra-pro"] .classes-hero {
                --classes-banner-start: #080f1e;
                --classes-banner-mid: #172c4b;
                --classes-banner-end: #263f61;
                --classes-accent: #f2cc70;
                box-shadow: 0 12px 30px rgba(0, 0, 0, .25);
                border-color: rgba(148, 163, 184, .15);
            }

            html[data-app-theme="dark"] .classes-hero-icon,
            html[data-app-theme="ultra-pro"] .classes-hero-icon {
                background: rgba(148, 163, 184, .13);
                border-color: rgba(148, 163, 184, .20);
            }

            html[data-app-theme="dark"] .classe-avatar,
            html[data-app-theme="ultra-pro"] .classe-avatar,
            html[data-app-theme="dark"] .classe-eleves-badge,
            html[data-app-theme="ultra-pro"] .classe-eleves-badge {
                background: #263f5d;
                color: #93c5fd;
                border-color: rgba(147, 197, 253, .12);
            }

            html[data-app-theme="dark"] .btn-classe-edit,
            html[data-app-theme="ultra-pro"] .btn-classe-edit {
                background: #493b1c;
                color: #facc75;
            }

            html[data-app-theme="dark"] .btn-classe-delete,
            html[data-app-theme="ultra-pro"] .btn-classe-delete {
                background: #49272e;
                color: #fda4af;
            }

            html[data-app-theme="dark"] .classes-table-wrapper::-webkit-scrollbar-thumb,
            html[data-app-theme="ultra-pro"] .classes-table-wrapper::-webkit-scrollbar-thumb {
                background: #475569;
            }

            html[data-app-theme="dark"] .classes-search input,
            html[data-app-theme="ultra-pro"] .classes-search input,
            html[data-app-theme="dark"] .classes-per-page select,
            html[data-app-theme="ultra-pro"] .classes-per-page select {
                color-scheme: dark;
            }

            /* =====================================================
               THÈME EMERALD
            ===================================================== */

            html[data-app-theme="emerald"] .classes-page {
                --classes-primary: #16865d;
                --classes-primary-dark: #116b4a;
                --classes-accent: #a7f3d0;
            }

            html[data-app-theme="emerald"] .classes-hero {
                --classes-banner-start: #073b2c;
                --classes-banner-mid: #08734f;
                --classes-banner-end: #15966b;
                --classes-accent: #a7f3d0;
                box-shadow: 0 12px 28px rgba(8, 115, 79, .16);
            }

            html[data-app-theme="emerald"] .classe-avatar,
            html[data-app-theme="emerald"] .classe-eleves-badge {
                background: #e2f5eb;
                color: #16865d;
            }

            html[data-app-theme="emerald"] .classes-pagination .page-item.active .page-link {
                background: #16865d;
                border-color: #16865d;
            }

            html[data-app-theme="emerald"] .classes-search input:focus,
            html[data-app-theme="emerald"] .classes-per-page select:focus {
                border-color: #16865d;
                box-shadow: 0 0 0 3px rgba(22, 134, 93, .12);
            }

            /* =====================================================
               THÈME WARM / CRÈME PRESTIGE
            ===================================================== */

            html[data-app-theme="warm"] .classes-page {
                --classes-card: #fffdf9;
                --classes-text: #51402f;
                --classes-muted: #9b8875;
                --classes-border: #eee3d5;
                --classes-soft: #faf4eb;
                --classes-row-hover: #fff8ee;
                --classes-primary: #b66b37;
                --classes-primary-dark: #87502c;
                --classes-accent: #f4d6a5;
                --classes-shadow: 0 8px 28px rgba(112, 75, 42, .07);
            }

            html[data-app-theme="warm"] .classes-hero {
                --classes-banner-start: #55351f;
                --classes-banner-mid: #8a542f;
                --classes-banner-end: #bd8050;
                --classes-accent: #f4d6a5;
                box-shadow: 0 12px 28px rgba(112, 75, 42, .16);
            }

            html[data-app-theme="warm"] .classe-avatar,
            html[data-app-theme="warm"] .classe-eleves-badge {
                background: #fff0df;
                color: #b66b37;
            }

            html[data-app-theme="warm"] .classes-pagination .page-item.active .page-link {
                background: #b66b37;
                border-color: #b66b37;
            }

            html[data-app-theme="warm"] .classes-search input:focus,
            html[data-app-theme="warm"] .classes-per-page select:focus {
                border-color: #b66b37;
                box-shadow: 0 0 0 3px rgba(182, 107, 55, .12);
            }

            /* =====================================================
               RESPONSIVE
            ===================================================== */

            @media (max-width: 768px) {

                .classes-page {
                    padding: 14px;
                }

                .classes-hero {
                    padding: 19px;
                }

                .classes-hero h2 {
                    font-size: 20px;
                }

                .classes-hero p {
                    font-size: 11px;
                }

                .classes-hero-icon {
                    width: 46px;
                    height: 46px;
                    font-size: 20px;
                }

                .classes-page .btn-add-classe {
                    padding: 10px 12px;
                    font-size: 11px;
                }

                .classes-card {
                    height: calc(100vh - 160px);
                    min-height: 360px;
                }

                .classes-card-header {
                    padding: 15px;
                    align-items: flex-start;
                    flex-direction: column;
                    gap: 13px;
                }

                .classes-search {
                    width: 100%;
                }

                .classes-card-footer {
                    padding: 13px;
                    flex-direction: column;
                    align-items: flex-start;
                }

                .classes-pagination-controls {
                    width: 100%;
                    justify-content: space-between;
                }

                .classes-pagination {
                    max-width: 100%;
                    overflow-x: auto;
                }
            }

            @media (max-width: 480px) {

                .classes-hero-content {
                    flex-direction: column;
                    align-items: stretch;
                }

                .classes-page .btn-add-classe {
                    width: 100%;
                }

                .classes-pagination-controls {
                    flex-direction: column;
                    align-items: flex-start;
                    gap: 12px;
                }

                .classe-actions {
                    flex-wrap: wrap;
                }
            }
        </style>

        {{-- =====================================================
         BANDEAU PRINCIPAL
    ====================================================== --}}

        <div class="classes-hero">

            <div class="classes-hero-content">

                <div class="classes-hero-left">

                    <div class="classes-hero-icon">
                        <i class="bi bi-mortarboard-fill"></i>
                    </div>

                    <div>
                        <h2>Gestion des classes</h2>
                        <p>Consultez et gérez les classes de votre établissement.</p>
                    </div>

                </div>

                @if (auth()->user()->aPermission('classes.creer'))
                    <a href="{{ route('classes.create') }}" class="btn-add-classe">
                        <i class="bi bi-plus-lg"></i>
                        Nouvelle classe
                    </a>
                @endif

            </div>

        </div>

        {{-- =====================================================
         ALERTES
    ====================================================== --}}

        @if (session('success'))
            <div class="alert alert-success classes-alert">
                <i class="bi bi-check-circle-fill me-2"></i>
                {{ session('success') }}
            </div>
        @endif

        @if (session('error'))
            <div class="alert alert-danger classes-alert">
                <i class="bi bi-exclamation-circle-fill me-2"></i>
                {{ session('error') }}
            </div>
        @endif

        {{-- =====================================================
         CARTE PRINCIPALE
    ====================================================== --}}

        <div class="classes-card">

            <div class="classes-card-header">

                <div class="classes-card-title">
                    <h5>
                        <i class="bi bi-list-ul me-2"></i>
                        Liste des classes
                    </h5>

                    <p>
                        Retrouvez toutes les classes enregistrées dans votre établissement.
                    </p>
                </div>

                <div class="classes-search">
                    <i class="bi bi-search"></i>

                    <input type="text" id="searchClasse" placeholder="Rechercher une classe..." autocomplete="off">
                </div>

            </div>

            {{-- TABLEAU --}}

            <div class="classes-table-wrapper">

                <table class="classes-table">

                    <thead>
                        <tr>
                            <th>Classe</th>
                            <th>Élèves inscrits</th>

                            @if (auth()->user()->aPermission('classes.modifier') || auth()->user()->aPermission('classes.supprimer'))
                                <th width="220">Actions</th>
                            @endif
                        </tr>
                    </thead>

                    <tbody id="classesTableBody">

                        @forelse($classes as $classe)
                            <tr class="classe-row">

                                <td>
                                    <div class="classe-name">

                                        <div class="classe-avatar">
                                            <i class="bi bi-mortarboard-fill"></i>
                                        </div>

                                        <div>
                                            <strong>{{ $classe->nom }}</strong>
                                            <small>Classe de l'établissement</small>
                                        </div>

                                    </div>
                                </td>

                                <td>
                                    <span class="classe-eleves-badge">
                                        <i class="bi bi-people-fill"></i>
                                        {{ $classe->eleves_count ?? 0 }}
                                        élève(s)
                                    </span>
                                </td>

                                @if (auth()->user()->aPermission('classes.modifier') || auth()->user()->aPermission('classes.supprimer'))
                                    <td>
                                        <div class="classe-actions">

                                            @if (auth()->user()->aPermission('classes.modifier'))
                                                <a href="{{ route('classes.edit', $classe) }}"
                                                    class="btn-classe-action btn-classe-edit">
                                                    <i class="bi bi-pencil-square"></i>
                                                    Modifier
                                                </a>
                                            @endif

                                            @if (auth()->user()->aPermission('classes.supprimer'))
                                                <form action="{{ route('classes.destroy', $classe) }}" method="POST"
                                                    onsubmit="return confirm('Voulez-vous vraiment supprimer cette classe ?')">
                                                    @csrf
                                                    @method('DELETE')

                                                    <button type="submit" class="btn-classe-action btn-classe-delete">
                                                        <i class="bi bi-trash3"></i>
                                                        Supprimer
                                                    </button>
                                                </form>
                                            @endif

                                        </div>
                                    </td>
                                @endif

                            </tr>

                        @empty

                            <tr>
                                <td colspan="{{ auth()->user()->aPermission('classes.modifier') || auth()->user()->aPermission('classes.supprimer') ? 3 : 2 }}"
                                    class="classes-empty">
                                    <i class="bi bi-mortarboard"></i>
                                    <strong>Aucune classe enregistrée</strong>
                                    <span>Les classes ajoutées apparaîtront ici.</span>
                                </td>
                            </tr>
                        @endforelse

                    </tbody>

                </table>

                <div class="classes-no-result" id="classesNoResult">
                    <i class="bi bi-search"></i>
                    Aucune classe ne correspond à votre recherche.
                </div>

            </div>

            {{-- FOOTER PAGINATION --}}

            @if ($classes->total() > 0)
                <div class="classes-card-footer">

                    <div class="classes-pagination-info">
                        Affichage
                        <strong>{{ $classes->firstItem() }}</strong>
                        à
                        <strong>{{ $classes->lastItem() }}</strong>
                        sur
                        <strong>{{ $classes->total() }}</strong>
                        classe(s)
                    </div>

                    <div class="classes-pagination-controls">

                        <form method="GET" action="{{ route('classes.index') }}" class="classes-per-page">

                            <label for="per_page">Afficher</label>

                            <select name="per_page" id="per_page" onchange="this.form.submit()">
                                <option value="10" {{ $perPage == 10 ? 'selected' : '' }}>10</option>
                                <option value="15" {{ $perPage == 15 ? 'selected' : '' }}>15</option>
                                <option value="25" {{ $perPage == 25 ? 'selected' : '' }}>25</option>
                                <option value="50" {{ $perPage == 50 ? 'selected' : '' }}>50</option>
                            </select>

                            <span>par page</span>

                        </form>

                        <div class="classes-pagination">
                            {{ $classes->onEachSide(1)->links('pagination::bootstrap-5') }}
                        </div>

                    </div>

                </div>
            @endif

        </div>

    </div>

    {{-- =====================================================
     RECHERCHE INSTANTANÉE
===================================================== --}}

    <script>
        document.addEventListener('DOMContentLoaded', function() {

            const searchInput = document.getElementById('searchClasse');
            const rows = document.querySelectorAll('.classe-row');
            const noResult = document.getElementById('classesNoResult');

            if (!searchInput) return;

            searchInput.addEventListener('input', function() {

                const searchValue = this.value.toLowerCase().trim();

                let visibleCount = 0;

                rows.forEach(function(row) {

                    const rowText = row.textContent.toLowerCase();
                    const isVisible = rowText.includes(searchValue);

                    row.style.display = isVisible ? '' : 'none';

                    if (isVisible) {
                        visibleCount++;
                    }

                });

                if (noResult) {
                    noResult.style.display =
                        visibleCount === 0 && rows.length > 0 ?
                        'block' :
                        'none';
                }

            });

        });
    </script>

@endsection
