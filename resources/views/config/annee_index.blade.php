@extends('layouts.app')

@section('content')
    <div class="annees-index-page">

        {{-- EN-TÊTE --}}
        <div class="annees-header">
            <div class="annees-header-content">
                <div class="annees-icon">
                    <i class="bi bi-calendar3"></i>
                </div>

                <div>
                    <div class="annees-eyebrow">CONFIGURATION DE L'ÉTABLISSEMENT</div>
                    <h2>Années scolaires</h2>
                    <p>Gérez les années scolaires et définissez l'année en cours.</p>
                </div>
            </div>

            @if (auth()->user()->aPermission('annees_scolaires.creer'))
                <a href="{{ route('config.annees-scolaires.create') }}" class="annees-add-btn">
                    <i class="bi bi-plus-circle"></i>
                    <span>Ajouter une année</span>
                </a>
            @endif
        </div>

        {{-- MESSAGES --}}
        @if (session('success'))
            <div class="annees-alert annees-alert-success">
                <i class="bi bi-check-circle-fill"></i>
                <span>{{ session('success') }}</span>
            </div>
        @endif

        @if (session('error'))
            <div class="annees-alert annees-alert-danger">
                <i class="bi bi-exclamation-triangle-fill"></i>
                <span>{{ session('error') }}</span>
            </div>
        @endif

        {{-- STATISTIQUES --}}
        <div class="annees-stats">
            <div class="annees-stat-card">
                <div class="annees-stat-icon stat-blue">
                    <i class="bi bi-calendar-range"></i>
                </div>
                <div>
                    <span class="annees-stat-label">Total des années</span>
                    <strong>{{ $annees->count() }}</strong>
                </div>
            </div>

            <div class="annees-stat-card">
                <div class="annees-stat-icon stat-green">
                    <i class="bi bi-check-circle"></i>
                </div>
                <div>
                    <span class="annees-stat-label">Année en cours</span>
                    <strong>{{ $annees->where('active', true)->count() }}</strong>
                </div>
            </div>

            <div class="annees-stat-card">
                <div class="annees-stat-icon stat-orange">
                    <i class="bi bi-calendar-x"></i>
                </div>
                <div>
                    <span class="annees-stat-label">Années inactives</span>
                    <strong>{{ $annees->where('active', false)->count() }}</strong>
                </div>
            </div>
        </div>

        {{-- LISTE --}}
        <div class="annees-card">

            <div class="annees-card-header">
                <div>
                    <h5><i class="bi bi-list-ul"></i> Liste des années scolaires</h5>
                    <p>Consultez et gérez les périodes scolaires enregistrées.</p>
                </div>

                @if ($annees->count())
                    <div class="annees-search">
                        <i class="bi bi-search"></i>
                        <input type="text" id="anneeSearch" placeholder="Rechercher une année...">
                    </div>
                @endif
            </div>

            <div class="annees-card-body">
                @if ($annees->count())
                    <div class="table-responsive">
                        <table class="table annees-table align-middle" id="anneesTable">
                            <thead>
                                <tr>
                                    <th class="col-num">#</th>
                                    <th>ANNÉE SCOLAIRE</th>
                                    <th>DATE DE DÉBUT</th>
                                    <th>DATE DE FIN</th>
                                    <th>ÉTAT</th>
                                    <th class="text-center">ACTIONS</th>
                                </tr>
                            </thead>

                            <tbody>
                                @foreach ($annees as $annee)
                                    <tr>
                                        <td>
                                            <span class="annees-number">{{ $loop->iteration }}</span>
                                        </td>

                                        <td>
                                            <div class="annees-name">
                                                <div class="annees-row-icon">
                                                    <i class="bi bi-calendar-event"></i>
                                                </div>
                                                <strong>{{ $annee->nom }}</strong>
                                            </div>
                                        </td>

                                        <td>
                                            <span class="annees-date">
                                                <i class="bi bi-calendar2"></i>
                                                {{ \Carbon\Carbon::parse($annee->date_debut)->format('d/m/Y') }}
                                            </span>
                                        </td>

                                        <td>
                                            <span class="annees-date">
                                                <i class="bi bi-calendar2-check"></i>
                                                {{ \Carbon\Carbon::parse($annee->date_fin)->format('d/m/Y') }}
                                            </span>
                                        </td>

                                        <td>
                                            @if ($annee->active)
                                                <span class="annees-status status-active">
                                                    <span class="status-dot"></span>
                                                    Année en cours
                                                </span>
                                            @else
                                                <span class="annees-status status-inactive">
                                                    <span class="status-dot"></span>
                                                    Inactive
                                                </span>
                                            @endif
                                        </td>

                                        <td>
                                            <div class="annees-actions">
                                                <a href="{{ route('config.annees-scolaires.show', $annee) }}"
                                                    class="annee-action-btn action-view" title="Voir les détails">
                                                    <i class="bi bi-eye"></i>
                                                </a>

                                                @if (auth()->user()->aPermission('annees_scolaires.modifier'))
                                                    <a href="{{ route('config.annees-scolaires.edit', $annee) }}"
                                                        class="annee-action-btn action-edit" title="Modifier">
                                                        <i class="bi bi-pencil-square"></i>
                                                    </a>
                                                @endif

                                                @if (!$annee->active)
                                                    <form action="{{ route('config.annees-scolaires.activer', $annee) }}"
                                                        method="POST" class="d-inline">
                                                        @csrf
                                                        @method('PATCH')

                                                        <button type="submit" class="annee-action-btn action-activate"
                                                            title="Définir comme année en cours"
                                                            onclick="return confirm('Voulez-vous définir cette année scolaire comme année en cours ?')">
                                                            <i class="bi bi-check2-circle"></i>
                                                        </button>
                                                    </form>

                                                    @if (!$annee->active && auth()->user()->aPermission('annees_scolaires.supprimer'))
                                                        <form
                                                            action="{{ route('config.annees-scolaires.destroy', $annee) }}"
                                                            method="POST" class="d-inline">
                                                            @csrf
                                                            @method('DELETE')

                                                            <button type="submit" class="annee-action-btn action-delete"
                                                                title="Supprimer"
                                                                onclick="return confirm('Voulez-vous vraiment supprimer cette année scolaire ?')">
                                                                <i class="bi bi-trash3"></i>
                                                            </button>
                                                        </form>
                                                    @endif
                                                    
                                                @endif
                                            </div>
                                        </td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>

                    <div class="annees-no-result" id="anneesNoResult" style="display:none;">
                        <i class="bi bi-search"></i>
                        <strong>Aucun résultat trouvé</strong>
                        <span>Essayez avec un autre terme de recherche.</span>
                    </div>
                @else
                    <div class="annees-empty">
                        <div class="annees-empty-icon">
                            <i class="bi bi-calendar2-plus"></i>
                        </div>
                        <h5>Aucune année scolaire</h5>
                        <p>Aucune année scolaire n'a encore été enregistrée.</p>
                        <a href="{{ route('config.annees-scolaires.create') }}" class="annees-add-btn">
                            <i class="bi bi-plus-circle"></i>
                            Ajouter la première année
                        </a>
                    </div>
                @endif
            </div>

            @if ($annees->count())
                <div class="annees-card-footer">
                    <span>
                        <i class="bi bi-info-circle"></i>
                        {{ $annees->count() }} année(s) scolaire(s) enregistrée(s)
                    </span>
                    <span>Gestion des années scolaires</span>
                </div>
            @endif
        </div>
    </div>

    <style>
        /* =========================================
               ANNÉES SCOLAIRES - DESIGN PREMIUM
            ========================================= */

        .annees-index-page {
            --annees-primary: #2563eb;
            --annees-primary-dark: #173b78;
            --annees-gold: #f2c96d;
            --annees-text: #24344d;
            --annees-muted: #718096;
            --annees-border: #e5eaf2;
            --annees-surface: #ffffff;
            --annees-background: #f5f7fb;
            color: var(--annees-text);
            padding-bottom: 30px;
        }

        .annees-index-page .annees-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            gap: 20px;
            padding: 25px 28px;
            margin-bottom: 22px;
            border-radius: 18px;
            background: linear-gradient(115deg, #0b1933, #173b78 75%, #2459a5);
            color: #fff;
            box-shadow: 0 10px 28px rgba(15, 35, 70, .16);
            position: relative;
            overflow: hidden;
        }

        .annees-index-page .annees-header::after {
            content: "";
            position: absolute;
            width: 210px;
            height: 210px;
            right: 12%;
            top: -125px;
            border: 1px solid rgba(255, 255, 255, .12);
            border-radius: 50%;
            box-shadow: 0 0 0 25px rgba(255, 255, 255, .025),
                0 0 0 50px rgba(255, 255, 255, .025);
            pointer-events: none;
        }

        .annees-index-page .annees-header-content {
            display: flex;
            align-items: center;
            gap: 18px;
            position: relative;
            z-index: 1;
        }

        .annees-index-page .annees-icon {
            width: 58px;
            height: 58px;
            display: grid;
            place-items: center;
            flex-shrink: 0;
            border-radius: 16px;
            color: var(--annees-gold);
            background: rgba(255, 255, 255, .12);
            border: 1px solid rgba(242, 201, 109, .35);
            font-size: 27px;
        }

        .annees-index-page .annees-eyebrow {
            color: #f2c96d;
            font-size: 10px;
            font-weight: 800;
            letter-spacing: 1.6px;
            margin-bottom: 5px;
        }

        .annees-index-page .annees-header h2 {
            color: #fff;
            font-size: 25px;
            font-weight: 800;
            margin: 0 0 5px;
        }

        .annees-index-page .annees-header p {
            color: rgba(255, 255, 255, .72);
            font-size: 13px;
            margin: 0;
        }

        .annees-index-page .annees-add-btn {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 9px;
            padding: 12px 18px;
            border: 0;
            border-radius: 11px;
            background: linear-gradient(135deg, #f6d98e, #e9b94f);
            color: #172b4d;
            font-size: 13px;
            font-weight: 800;
            text-decoration: none;
            white-space: nowrap;
            position: relative;
            z-index: 1;
            transition: .2s ease;
        }

        .annees-index-page .annees-add-btn:hover {
            color: #10203a;
            transform: translateY(-2px);
            box-shadow: 0 7px 18px rgba(0, 0, 0, .18);
        }

        /* ALERTES */

        .annees-index-page .annees-alert {
            display: flex;
            align-items: center;
            gap: 11px;
            padding: 14px 17px;
            border-radius: 12px;
            margin-bottom: 18px;
            font-size: 13px;
            font-weight: 600;
        }

        .annees-index-page .annees-alert-success {
            color: #17643b;
            background: #e9f8ef;
            border: 1px solid #bce8cb;
        }

        .annees-index-page .annees-alert-danger {
            color: #a12b36;
            background: #fff0f0;
            border: 1px solid #f3c5c8;
        }

        /* STATISTIQUES */

        .annees-index-page .annees-stats {
            display: grid;
            grid-template-columns: repeat(3, minmax(0, 1fr));
            gap: 16px;
            margin-bottom: 22px;
        }

        .annees-index-page .annees-stat-card {
            display: flex;
            align-items: center;
            gap: 15px;
            padding: 19px;
            border-radius: 15px;
            background: var(--annees-surface);
            border: 1px solid var(--annees-border);
            box-shadow: 0 4px 15px rgba(20, 40, 75, .045);
        }

        .annees-index-page .annees-stat-icon {
            width: 46px;
            height: 46px;
            flex-shrink: 0;
            display: grid;
            place-items: center;
            border-radius: 13px;
            font-size: 21px;
        }

        .annees-index-page .stat-blue {
            background: #eaf1ff;
            color: #2563eb;
        }

        .annees-index-page .stat-green {
            background: #e7f8ee;
            color: #159451;
        }

        .annees-index-page .stat-orange {
            background: #fff3e4;
            color: #d97706;
        }

        .annees-index-page .annees-stat-label {
            display: block;
            color: var(--annees-muted);
            font-size: 11px;
            font-weight: 700;
            margin-bottom: 3px;
        }

        .annees-index-page .annees-stat-card strong {
            display: block;
            color: var(--annees-text);
            font-size: 23px;
            font-weight: 800;
            line-height: 1.2;
        }

        /* CARTE PRINCIPALE */

        .annees-index-page .annees-card {
            background: var(--annees-surface);
            border: 1px solid var(--annees-border);
            border-radius: 17px;
            overflow: hidden;
            box-shadow: 0 5px 20px rgba(20, 40, 75, .05);
        }

        .annees-index-page .annees-card-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            gap: 18px;
            padding: 21px 23px;
            border-bottom: 1px solid var(--annees-border);
        }

        .annees-index-page .annees-card-header h5 {
            display: flex;
            align-items: center;
            gap: 9px;
            color: var(--annees-text);
            font-size: 15px;
            font-weight: 800;
            margin: 0 0 5px;
        }

        .annees-index-page .annees-card-header h5 i {
            color: var(--annees-primary);
        }

        .annees-index-page .annees-card-header p {
            color: var(--annees-muted);
            font-size: 12px;
            margin: 0;
        }

        .annees-index-page .annees-search {
            display: flex;
            align-items: center;
            gap: 9px;
            width: 245px;
            padding: 9px 12px;
            border: 1px solid var(--annees-border);
            border-radius: 10px;
            background: var(--annees-background);
            color: var(--annees-muted);
        }

        .annees-index-page .annees-search input {
            width: 100%;
            min-width: 0;
            border: 0;
            outline: 0;
            background: transparent;
            color: var(--annees-text);
            font-size: 12px;
        }

        .annees-index-page .annees-search input::placeholder {
            color: var(--annees-muted);
        }

        /* TABLEAU */

        .annees-index-page .annees-card-body {
            padding: 0;
        }

        .annees-index-page .annees-table {
            width: 100%;
            margin: 0;
            color: var(--annees-text);
            border-collapse: separate;
            border-spacing: 0;
        }

        .annees-index-page .annees-table thead th {
            padding: 14px 16px;
            background: #edf2fa;
            color: #52647d;
            border-bottom: 1px solid var(--annees-border);
            font-size: 10px;
            font-weight: 800;
            letter-spacing: .65px;
            white-space: nowrap;
        }

        .annees-index-page .annees-table tbody td {
            padding: 15px 16px;
            background: var(--annees-surface);
            color: var(--annees-text);
            border-bottom: 1px solid var(--annees-border);
            font-size: 12px;
            vertical-align: middle;
        }

        .annees-index-page .annees-table tbody tr:last-child td {
            border-bottom: 0;
        }

        .annees-index-page .annees-table tbody tr:hover td {
            background: var(--annees-background);
        }

        .annees-index-page .annees-number {
            display: inline-grid;
            place-items: center;
            width: 27px;
            height: 27px;
            border-radius: 8px;
            background: var(--annees-background);
            color: var(--annees-muted);
            font-size: 11px;
            font-weight: 800;
        }

        .annees-index-page .annees-name {
            display: flex;
            align-items: center;
            gap: 10px;
            min-width: 150px;
        }

        .annees-index-page .annees-row-icon {
            width: 34px;
            height: 34px;
            display: grid;
            place-items: center;
            flex-shrink: 0;
            border-radius: 10px;
            background: #eaf1ff;
            color: #2563eb;
            font-size: 16px;
        }

        .annees-index-page .annees-name strong {
            color: var(--annees-text);
            font-size: 13px;
            font-weight: 800;
        }

        .annees-index-page .annees-date {
            display: inline-flex;
            align-items: center;
            gap: 7px;
            color: var(--annees-muted);
            white-space: nowrap;
        }

        .annees-index-page .annees-date i {
            color: var(--annees-primary);
        }

        .annees-index-page .annees-status {
            display: inline-flex;
            align-items: center;
            gap: 7px;
            padding: 7px 10px;
            border-radius: 30px;
            font-size: 10px;
            font-weight: 800;
            white-space: nowrap;
        }

        .annees-index-page .status-active {
            background: #e7f8ee;
            color: #167b46;
        }

        .annees-index-page .status-inactive {
            background: #edf0f4;
            color: #68778a;
        }

        .annees-index-page .status-dot {
            width: 7px;
            height: 7px;
            border-radius: 50%;
            background: currentColor;
        }

        .annees-index-page .annees-actions {
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 6px;
            white-space: nowrap;
        }

        .annees-index-page .annee-action-btn {
            width: 32px;
            height: 32px;
            display: inline-grid;
            place-items: center;
            border: 1px solid transparent;
            border-radius: 9px;
            font-size: 14px;
            text-decoration: none;
            cursor: pointer;
            transition: .18s ease;
        }

        .annees-index-page .annee-action-btn:hover {
            transform: translateY(-2px);
            filter: brightness(.95);
        }

        .annees-index-page .action-view {
            color: #2563eb;
            background: #eaf1ff;
            border-color: #d7e5ff;
        }

        .annees-index-page .action-edit {
            color: #a66a08;
            background: #fff4dc;
            border-color: #f5e3b8;
        }

        .annees-index-page .action-activate {
            color: #16834a;
            background: #e5f7ed;
            border-color: #c5ebd3;
        }

        .annees-index-page .action-delete {
            color: #dc3545;
            background: #fff0f0;
            border-color: #f5d1d4;
        }

        /* PIED DE CARTE */

        .annees-index-page .annees-card-footer {
            display: flex;
            justify-content: space-between;
            gap: 12px;
            padding: 13px 20px;
            background: var(--annees-background);
            border-top: 1px solid var(--annees-border);
            color: var(--annees-muted);
            font-size: 11px;
        }

        .annees-index-page .annees-card-footer i {
            margin-right: 5px;
            color: var(--annees-primary);
        }

        /* VIDE / RECHERCHE */

        .annees-index-page .annees-empty,
        .annees-index-page .annees-no-result {
            display: flex;
            flex-direction: column;
            align-items: center;
            justify-content: center;
            text-align: center;
            padding: 48px 20px;
        }

        .annees-index-page .annees-empty-icon {
            width: 65px;
            height: 65px;
            display: grid;
            place-items: center;
            margin-bottom: 15px;
            border-radius: 20px;
            background: #eaf1ff;
            color: #2563eb;
            font-size: 29px;
        }

        .annees-index-page .annees-empty h5,
        .annees-index-page .annees-no-result strong {
            color: var(--annees-text);
            font-size: 16px;
            font-weight: 800;
            margin-bottom: 6px;
        }

        .annees-index-page .annees-empty p,
        .annees-index-page .annees-no-result span {
            color: var(--annees-muted);
            font-size: 12px;
            margin-bottom: 17px;
        }

        .annees-index-page .annees-no-result {
            padding: 35px 20px;
        }

        .annees-index-page .annees-no-result>i {
            color: var(--annees-muted);
            font-size: 25px;
            margin-bottom: 10px;
        }

        /* =========================================
               THÈME SOMBRE
            ========================================= */

        html[data-app-theme="dark"] .annees-index-page {
            --annees-text: #e5edf8;
            --annees-muted: #a0aec0;
            --annees-border: #34445b;
            --annees-surface: #1c293b;
            --annees-background: #142033;
        }

        html[data-app-theme="dark"] .annees-index-page .annees-table thead th {
            background: #25364d;
            color: #cbd8e9;
        }

        html[data-app-theme="dark"] .annees-index-page .annees-table tbody td {
            background: #1c293b;
            color: #e5edf8;
        }

        html[data-app-theme="dark"] .annees-index-page .annees-table tbody tr:hover td {
            background: #25364d;
        }

        html[data-app-theme="dark"] .annees-index-page .annees-search {
            background: #142033;
        }

        html[data-app-theme="dark"] .annees-index-page .annees-row-icon {
            background: #263c60;
            color: #8bb5ff;
        }

        html[data-app-theme="dark"] .annees-index-page .annees-number {
            background: #25364d;
            color: #cbd8e9;
        }

        html[data-app-theme="dark"] .annees-index-page .status-inactive {
            background: #34445b;
            color: #cbd5e1;
        }

        /* =========================================
               THÈME ULTRA PRO
            ========================================= */

        html[data-app-theme="ultra-pro"] .annees-index-page {
            --annees-text: #e9efff;
            --annees-muted: #aab8d2;
            --annees-border: #34496b;
            --annees-surface: #172944;
            --annees-background: #102039;
        }

        html[data-app-theme="ultra-pro"] .annees-index-page .annees-table thead th {
            background: #213b60;
            color: #e2ebff;
        }

        html[data-app-theme="ultra-pro"] .annees-index-page .annees-table tbody td {
            background: #172944;
            color: #e9efff;
        }

        html[data-app-theme="ultra-pro"] .annees-index-page .annees-table tbody tr:hover td {
            background: #213b60;
        }

        html[data-app-theme="ultra-pro"] .annees-index-page .annees-search {
            background: #102039;
        }

        html[data-app-theme="ultra-pro"] .annees-index-page .annees-row-icon {
            background: #28466e;
            color: #a9caff;
        }

        html[data-app-theme="ultra-pro"] .annees-index-page .annees-number {
            background: #28405f;
            color: #d5e3fa;
        }

        html[data-app-theme="ultra-pro"] .annees-index-page .status-inactive {
            background: #34496b;
            color: #d3def0;
        }

        /* =========================================
               THÈME ÉMERAUDE
            ========================================= */

        html[data-app-theme="emerald"] .annees-index-page {
            --annees-primary: #059669;
            --annees-primary-dark: #065f46;
        }

        html[data-app-theme="emerald"] .annees-index-page .annees-header {
            background: linear-gradient(115deg, #064e3b, #047857 75%, #059669);
        }

        html[data-app-theme="emerald"] .annees-index-page .annees-icon {
            color: #a7f3d0;
            border-color: rgba(167, 243, 208, .35);
        }

        html[data-app-theme="emerald"] .annees-index-page .annees-card-header h5 i,
        html[data-app-theme="emerald"] .annees-index-page .annees-date i,
        html[data-app-theme="emerald"] .annees-index-page .annees-card-footer i {
            color: #059669;
        }

        html[data-app-theme="emerald"] .annees-index-page .annees-row-icon,
        html[data-app-theme="emerald"] .annees-index-page .annees-empty-icon {
            background: #d1fae5;
            color: #047857;
        }

        html[data-app-theme="emerald"] .annees-index-page .annees-number {
            background: #ecfdf5;
            color: #047857;
        }

        html[data-app-theme="emerald"] .annees-index-page .annees-add-btn {
            background: linear-gradient(135deg, #a7f3d0, #6ee7b7);
            color: #064e3b;
        }

        html[data-app-theme="emerald"] .annees-index-page .annees-table thead th {
            background: #ecfdf5;
            color: #065f46;
        }

        /* =========================================
               THÈME CRÈME PRESTIGE
            ========================================= */

        html[data-app-theme="warm"] .annees-index-page {
            --annees-text: #493b2c;
            --annees-muted: #897762;
            --annees-border: #e9ddc9;
            --annees-surface: #fffaf1;
            --annees-background: #f8f0e3;
            --annees-primary: #a66b24;
        }

        html[data-app-theme="warm"] .annees-index-page .annees-header {
            background: linear-gradient(115deg, #453322, #72502d 75%, #967044);
        }

        html[data-app-theme="warm"] .annees-index-page .annees-table thead th {
            background: #f1e5d2;
            color: #73532e;
        }

        html[data-app-theme="warm"] .annees-index-page .annees-table tbody td {
            background: #fffaf1;
        }

        html[data-app-theme="warm"] .annees-index-page .annees-table tbody tr:hover td {
            background: #f8f0e3;
        }

        html[data-app-theme="warm"] .annees-index-page .annees-row-icon,
        html[data-app-theme="warm"] .annees-index-page .annees-empty-icon {
            background: #f2e5ce;
            color: #95601e;
        }

        html[data-app-theme="warm"] .annees-index-page .annees-number {
            background: #f2e8d8;
            color: #73532e;
        }

        html[data-app-theme="warm"] .annees-index-page .annees-card-header h5 i,
        html[data-app-theme="warm"] .annees-index-page .annees-date i,
        html[data-app-theme="warm"] .annees-index-page .annees-card-footer i {
            color: #a66b24;
        }

        html[data-app-theme="warm"] .annees-index-page .annees-add-btn {
            background: linear-gradient(135deg, #f3dfb6, #dfbd80);
            color: #49351c;
        }

        /* RESPONSIVE */

        @media (max-width: 768px) {
            .annees-index-page .annees-header {
                align-items: flex-start;
                flex-direction: column;
                padding: 21px;
            }

            .annees-index-page .annees-header h2 {
                font-size: 21px;
            }

            .annees-index-page .annees-add-btn {
                width: 100%;
            }

            .annees-index-page .annees-stats {
                grid-template-columns: 1fr;
                gap: 10px;
            }

            .annees-index-page .annees-card-header {
                align-items: stretch;
                flex-direction: column;
            }

            .annees-index-page .annees-search {
                width: 100%;
            }

            .annees-index-page .annees-card-footer {
                flex-direction: column;
            }

            .annees-index-page .annees-table {
                min-width: 850px;
            }
        }

        @media (max-width: 420px) {
            .annees-index-page .annees-header-content {
                align-items: flex-start;
                gap: 12px;
            }

            .annees-index-page .annees-icon {
                width: 45px;
                height: 45px;
                font-size: 21px;
            }

            .annees-index-page .annees-header p {
                font-size: 11px;
            }
        }
    </style>

    <script>
        document.addEventListener('DOMContentLoaded', function() {
            const searchInput = document.getElementById('anneeSearch');
            const table = document.getElementById('anneesTable');
            const noResult = document.getElementById('anneesNoResult');

            if (!searchInput || !table) return;

            searchInput.addEventListener('input', function() {
                const search = this.value.toLocaleLowerCase('fr').trim();
                const rows = table.querySelectorAll('tbody tr');
                let visibleCount = 0;

                rows.forEach(function(row) {
                    const text = row.textContent.toLocaleLowerCase('fr');
                    const visible = text.includes(search);

                    row.style.display = visible ? '' : 'none';

                    if (visible) visibleCount++;
                });

                if (noResult) {
                    noResult.style.display = visibleCount === 0 ? 'flex' : 'none';
                }

                table.style.display = visibleCount === 0 ? 'none' : '';
            });
        });
    </script>
@endsection
