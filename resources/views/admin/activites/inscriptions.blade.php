@extends('layouts.app')

@section('content')
    @php
        $nombreInscriptions = $inscriptions->total();

        $statuts = [
            'acceptee' => [
                'label' => 'Acceptée',
                'class' => 'ins-status-accepted',
                'icon' => 'bi-check-circle-fill',
            ],
            'en_attente' => [
                'label' => 'En attente',
                'class' => 'ins-status-pending',
                'icon' => 'bi-hourglass-split',
            ],
            'refusee' => [
                'label' => 'Refusée',
                'class' => 'ins-status-refused',
                'icon' => 'bi-x-circle-fill',
            ],
            'annulee' => [
                'label' => 'Annulée',
                'class' => 'ins-status-cancelled',
                'icon' => 'bi-slash-circle-fill',
            ],
        ];
    @endphp

    <div class="ins-page">

        {{-- EN-TÊTE --}}
        <div class="ins-header">

            <div class="ins-header-content">

                <div class="ins-eyebrow">
                    <i class="bi bi-people-fill"></i>
                    GESTION PARASCOLAIRE
                </div>

                <h2>
                    <i class="bi bi-person-lines-fill"></i>
                    Inscriptions aux activités
                </h2>

                <p>
                    Consultez, suivez et gérez les inscriptions des élèves
                    aux activités parascolaires.
                </p>

            </div>

            <a href="{{ route('config.parascolaires') }}" class="ins-back-btn">

                <i class="bi bi-arrow-left"></i>
                Retour aux activités

            </a>

        </div>

        {{-- ALERTES --}}
        @if (session('success'))
            <div class="ins-alert ins-alert-success">

                <i class="bi bi-check-circle-fill"></i>

                <div>
                    {{ session('success') }}
                </div>

            </div>
        @endif

        @if (session('error'))
            <div class="ins-alert ins-alert-error">

                <i class="bi bi-exclamation-triangle-fill"></i>

                <div>
                    {{ session('error') }}
                </div>

            </div>
        @endif

        {{-- STATISTIQUE --}}
        <div class="ins-stats">

            <div class="ins-stat-card">

                <div class="ins-stat-icon ins-icon-blue">
                    <i class="bi bi-people-fill"></i>
                </div>

                <div class="ins-stat-content">
                    <span>Total des inscriptions</span>
                    <strong>{{ $nombreInscriptions }}</strong>
                    <small>Inscriptions enregistrées</small>
                </div>

            </div>

            <div class="ins-stat-card">

                <div class="ins-stat-icon ins-icon-green">
                    <i class="bi bi-check-circle-fill"></i>
                </div>

                <div class="ins-stat-content">
                    <span>Statut de gestion</span>
                    <strong>Suivi</strong>
                    <small>Gestion centralisée des élèves</small>
                </div>

            </div>

            <div class="ins-stat-card">

                <div class="ins-stat-icon ins-icon-orange">
                    <i class="bi bi-calendar-check-fill"></i>
                </div>

                <div class="ins-stat-content">
                    <span>Activités parascolaires</span>
                    <strong>Inscriptions</strong>
                    <small>Suivi des demandes</small>
                </div>

            </div>

        </div>

        {{-- LISTE --}}
        <section class="ins-list-section">

            <div class="ins-list-header">

                <div>

                    <div class="ins-list-title">

                        <div class="ins-list-title-icon">
                            <i class="bi bi-list-ul"></i>
                        </div>

                        <div>
                            <h3>Liste des inscriptions</h3>

                            <p>
                                Gérez les demandes et leur statut.
                            </p>
                        </div>

                    </div>

                </div>

                <div class="ins-total-badge">
                    <i class="bi bi-person-check-fill"></i>
                    {{ $nombreInscriptions }} inscription(s)
                </div>

            </div>

            {{-- TABLEAU --}}
            <div class="ins-table-wrapper">

                <table class="ins-table">

                    <thead>
                        <tr>
                            <th class="ins-th-number">N°</th>
                            <th>Élève</th>
                            <th>Classe</th>
                            <th>Activité</th>
                            <th>Année scolaire</th>
                            <th>Tarif</th>
                            <th>Date</th>
                            <th>Statut</th>
                            <th>Observations</th>
                            <th class="ins-th-action">Actions</th>
                        </tr>
                    </thead>

                    <tbody>

                        @forelse ($inscriptions as $inscription)
                            @php
                                $statut = $statuts[$inscription->statut] ?? [
                                    'label' => ucfirst($inscription->statut ?? 'Inconnu'),
                                    'class' => 'ins-status-cancelled',
                                    'icon' => 'bi-question-circle',
                                ];
                            @endphp

                            <tr>

                                {{-- NUMÉRO --}}
                                <td class="ins-number">
                                    {{ $inscriptions->firstItem() + $loop->index }}
                                </td>

                                {{-- ÉLÈVE --}}
                                <td>

                                    @if ($inscription->eleve)
                                        <div class="ins-student">

                                            <div class="ins-student-avatar">
                                                <i class="bi bi-person-fill"></i>
                                            </div>

                                            <div class="ins-student-info">

                                                <strong>
                                                    {{ $inscription->eleve->nom }}
                                                    {{ $inscription->eleve->prenom }}
                                                </strong>

                                                <small>
                                                    {{ $inscription->eleve->matricule ?? 'Matricule non défini' }}
                                                </small>

                                            </div>

                                        </div>
                                    @else
                                        <span class="ins-muted">
                                            Élève introuvable
                                        </span>
                                    @endif

                                </td>

                                {{-- CLASSE --}}
                                <td>

                                    <span class="ins-class-badge">
                                        <i class="bi bi-mortarboard-fill"></i>
                                        {{ $inscription->eleve?->classe?->nom ?? '—' }}
                                    </span>

                                </td>

                                {{-- ACTIVITÉ --}}
                                <td>

                                    <div class="ins-activity">

                                        <div class="ins-activity-icon">
                                            <i class="bi bi-stars"></i>
                                        </div>

                                        <strong>
                                            {{ $inscription->activite?->nom ?? 'Activité supprimée' }}
                                        </strong>

                                    </div>

                                </td>

                                {{-- ANNÉE SCOLAIRE --}}
                                <td>

                                    <span class="ins-year">
                                        <i class="bi bi-calendar3"></i>
                                        {{ $inscription->anneeScolaire?->nom ?? '—' }}
                                    </span>

                                </td>

                                {{-- TARIF --}}
                                <td>

                                    <div class="ins-price">
                                        {{ number_format((float) $inscription->tarif_applique, 0, ',', ' ') }}
                                        <small>Ar</small>
                                    </div>

                                </td>

                                {{-- DATE --}}
                                <td>

                                    <span class="ins-date">
                                        <i class="bi bi-clock"></i>

                                        {{ $inscription->date_demande ? $inscription->date_demande->format('d/m/Y') : '—' }}
                                    </span>

                                </td>

                                {{-- STATUT --}}
                                <td>

                                    <span class="ins-status {{ $statut['class'] }}">

                                        <i class="bi {{ $statut['icon'] }}"></i>

                                        {{ $statut['label'] }}

                                    </span>

                                </td>

                                {{-- OBSERVATIONS --}}
                                <td>

                                    @if ($inscription->observations)
                                        <div class="ins-observation">

                                            <span>
                                                {{ $inscription->observations }}
                                            </span>

                                        </div>
                                    @else
                                        <span class="ins-muted">—</span>
                                    @endif

                                </td>

                                {{-- ACTIONS --}}
                                <td>

                                    <form action="{{ route('admin.activites.inscriptions.statut', $inscription->id) }}"
                                        method="POST" class="ins-action-form">

                                        @csrf
                                        @method('PATCH')

                                        <select name="statut" class="ins-status-select" aria-label="Modifier le statut">

                                            <option value="en_attente" @selected($inscription->statut === 'en_attente')>
                                                En attente
                                            </option>

                                            <option value="acceptee" @selected($inscription->statut === 'acceptee')>
                                                Acceptée
                                            </option>

                                            <option value="refusee" @selected($inscription->statut === 'refusee')>
                                                Refusée
                                            </option>

                                            <option value="annulee" @selected($inscription->statut === 'annulee')>
                                                Annulée
                                            </option>

                                        </select>

                                        <button type="submit" class="ins-save-btn" title="Enregistrer le statut">

                                            <i class="bi bi-check-lg"></i>

                                        </button>

                                    </form>

                                </td>

                            </tr>

                        @empty

                            <tr>

                                <td colspan="10">

                                    <div class="ins-empty">

                                        <div class="ins-empty-icon">
                                            <i class="bi bi-people"></i>
                                        </div>

                                        <h4>Aucune inscription enregistrée</h4>

                                        <p>
                                            Les inscriptions aux activités parascolaires
                                            apparaîtront ici.
                                        </p>

                                        <a href="{{ route('config.parascolaires') }}" class="ins-empty-btn">

                                            <i class="bi bi-stars"></i>
                                            Voir les activités

                                        </a>

                                    </div>

                                </td>

                            </tr>
                        @endforelse

                    </tbody>

                </table>

            </div>

            {{-- PAGINATION --}}
            @if ($inscriptions->hasPages())
                <div class="ins-pagination">

                    <div class="ins-pagination-info">
                        Affichage de
                        <strong>{{ $inscriptions->firstItem() }}</strong>
                        à
                        <strong>{{ $inscriptions->lastItem() }}</strong>
                        sur
                        <strong>{{ $inscriptions->total() }}</strong>
                        inscription(s)
                    </div>

                    <div>
                        {{ $inscriptions->links() }}
                    </div>

                </div>
            @endif

        </section>

        {{-- INFORMATION --}}
        <div class="ins-information">

            <div class="ins-information-icon">
                <i class="bi bi-info-circle-fill"></i>
            </div>

            <div>

                <strong>Gestion des inscriptions</strong>

                <p>
                    Le changement de statut permet de suivre les demandes
                    d'inscription. Lorsqu'une inscription est acceptée,
                    le système peut générer la créance correspondante
                    dans le module financier.
                </p>

            </div>

        </div>

    </div>


    {{-- =========================================
         DESIGN
    ========================================= --}}

    <style>
        /* BASE */

        .ins-page {

            --ins-primary: #2563eb;
            --ins-text: #17243b;
            --ins-muted: #718096;
            --ins-border: #e2e8f0;
            --ins-surface: #ffffff;
            --ins-background: #f1f5fb;

            width: 100%;
            color: var(--ins-text);
            font-family: "Segoe UI", Arial, sans-serif;

        }

        .ins-page *,
        .ins-page *::before,
        .ins-page *::after {

            box-sizing: border-box;

        }

        /* HEADER */

        .ins-header {

            display: flex;
            justify-content: space-between;
            align-items: center;
            gap: 20px;
            margin-bottom: 25px;

        }

        .ins-eyebrow {

            color: var(--ins-primary);
            font-size: 10px;
            font-weight: 800;
            letter-spacing: 1.5px;
            margin-bottom: 8px;

        }

        .ins-header h2 {

            color: var(--ins-text);
            font-size: 25px;
            font-weight: 800;
            margin: 0;

        }

        .ins-header h2 i {

            color: var(--ins-primary);

        }

        .ins-header p {

            color: var(--ins-muted);
            font-size: 13px;
            margin: 7px 0 0;

        }

        /* BOUTON RETOUR */

        .ins-back-btn {

            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 8px;
            min-height: 43px;
            padding: 11px 16px;
            border: 1px solid var(--ins-border);
            border-radius: 10px;
            color: var(--ins-text) !important;
            background: var(--ins-surface);
            font-size: 12px;
            font-weight: 750;
            text-decoration: none;
            white-space: nowrap;
            transition: .2s;

        }

        .ins-back-btn:hover {

            color: var(--ins-primary) !important;
            border-color: var(--ins-primary);
            transform: translateY(-2px);

        }

        /* STATISTIQUES */

        .ins-stats {

            display: grid;
            grid-template-columns: repeat(3, minmax(0, 1fr));
            gap: 16px;
            margin-bottom: 25px;

        }

        .ins-stat-card {

            display: flex;
            align-items: center;
            gap: 15px;
            min-height: 110px;
            padding: 20px;
            border: 1px solid var(--ins-border);
            border-radius: 15px;
            background: var(--ins-surface);
            box-shadow: 0 4px 15px rgba(15, 23, 42, .035);

        }

        .ins-stat-icon {

            display: flex;
            align-items: center;
            justify-content: center;
            width: 50px;
            height: 50px;
            flex-shrink: 0;
            border-radius: 14px;
            font-size: 21px;

        }

        .ins-icon-blue {

            color: #2563eb;
            background: #dbeafe;

        }

        .ins-icon-green {

            color: #15803d;
            background: #dcfce7;

        }

        .ins-icon-orange {

            color: #c2410c;
            background: #ffedd5;

        }

        .ins-stat-content span {

            display: block;
            color: var(--ins-muted);
            font-size: 11px;
            font-weight: 650;

        }

        .ins-stat-content strong {

            display: block;
            color: var(--ins-text);
            font-size: 22px;
            font-weight: 800;
            margin: 4px 0;

        }

        .ins-stat-content small {

            display: block;
            color: var(--ins-muted);
            font-size: 10px;

        }

        /* LISTE */

        .ins-list-section {

            border: 1px solid var(--ins-border);
            border-radius: 15px;
            overflow: hidden;
            background: var(--ins-surface);
            box-shadow: 0 4px 15px rgba(15, 23, 42, .035);

        }

        .ins-list-header {

            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 15px;
            flex-wrap: wrap;
            padding: 20px;
            border-bottom: 1px solid var(--ins-border);

        }

        .ins-list-title {

            display: flex;
            align-items: center;
            gap: 13px;

        }

        .ins-list-title-icon {

            display: flex;
            align-items: center;
            justify-content: center;
            width: 43px;
            height: 43px;
            border-radius: 12px;
            color: var(--ins-primary);
            background: #dbeafe;
            font-size: 18px;

        }

        .ins-list-title h3 {

            color: var(--ins-text);
            font-size: 16px;
            font-weight: 800;
            margin: 0;

        }

        .ins-list-title p {

            color: var(--ins-muted);
            font-size: 11px;
            margin: 5px 0 0;

        }

        .ins-total-badge {

            display: inline-flex;
            align-items: center;
            gap: 8px;
            padding: 9px 13px;
            border-radius: 9px;
            color: #1d4ed8;
            background: #dbeafe;
            font-size: 11px;
            font-weight: 750;

        }

        /* TABLEAU */

        .ins-table-wrapper {

            width: 100%;
            overflow-x: auto;

        }

        .ins-table {

            width: 100%;
            min-width: 1250px;
            border-collapse: separate;
            border-spacing: 0;

        }

        .ins-table thead th {

            padding: 14px 12px;
            color: #64748b;
            background: #f8fafc;
            border-bottom: 1px solid var(--ins-border);
            font-size: 10px;
            font-weight: 800;
            text-transform: uppercase;
            letter-spacing: .5px;
            white-space: nowrap;

        }

        .ins-table tbody td {

            padding: 15px 12px;
            color: var(--ins-text);
            border-bottom: 1px solid var(--ins-border);
            font-size: 11px;
            vertical-align: middle;

        }

        .ins-table tbody tr:last-child td {

            border-bottom: none;

        }

        .ins-table tbody tr {

            transition: .15s;

        }

        .ins-table tbody tr:hover {

            background: rgba(37, 99, 235, .025);

        }

        .ins-th-number {

            width: 50px;
            text-align: center;

        }

        .ins-number {

            text-align: center;
            color: var(--ins-muted) !important;
            font-weight: 700;

        }

        /* ÉLÈVE */

        .ins-student {

            display: flex;
            align-items: center;
            gap: 10px;
            min-width: 180px;

        }

        .ins-student-avatar {

            display: flex;
            align-items: center;
            justify-content: center;
            width: 38px;
            height: 38px;
            flex-shrink: 0;
            border-radius: 11px;
            color: #2563eb;
            background: #dbeafe;
            font-size: 16px;

        }

        .ins-student-info strong {

            display: block;
            color: var(--ins-text);
            font-size: 11px;
            font-weight: 800;

        }

        .ins-student-info small {

            display: block;
            color: var(--ins-muted);
            font-size: 10px;
            margin-top: 4px;

        }

        /* CLASSE */

        .ins-class-badge {

            display: inline-flex;
            align-items: center;
            gap: 6px;
            padding: 7px 9px;
            border-radius: 7px;
            color: var(--ins-muted);
            background: var(--ins-background);
            font-size: 10px;
            font-weight: 700;
            white-space: nowrap;

        }

        .ins-class-badge i {

            color: var(--ins-primary);

        }

        /* ACTIVITÉ */

        .ins-activity {

            display: flex;
            align-items: center;
            gap: 9px;
            min-width: 150px;

        }

        .ins-activity-icon {

            display: flex;
            align-items: center;
            justify-content: center;
            width: 33px;
            height: 33px;
            flex-shrink: 0;
            border-radius: 9px;
            color: #7c3aed;
            background: #ede9fe;

        }

        .ins-activity strong {

            color: var(--ins-text);
            font-size: 11px;
            font-weight: 750;

        }

        /* ANNÉE */

        .ins-year {

            display: inline-flex;
            align-items: center;
            gap: 7px;
            color: var(--ins-muted);
            white-space: nowrap;

        }

        .ins-year i {

            color: var(--ins-primary);

        }

        /* TARIF */

        .ins-price {

            color: var(--ins-text);
            font-size: 11px;
            font-weight: 800;
            white-space: nowrap;

        }

        .ins-price small {

            color: var(--ins-muted);
            font-size: 10px;

        }

        /* DATE */

        .ins-date {

            display: inline-flex;
            align-items: center;
            gap: 7px;
            color: var(--ins-muted);
            white-space: nowrap;

        }

        .ins-date i {

            color: var(--ins-primary);

        }

        /* STATUT */

        .ins-status {

            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 6px;
            padding: 7px 10px;
            border-radius: 30px;
            font-size: 10px;
            font-weight: 800;
            white-space: nowrap;

        }

        .ins-status-accepted {

            color: #15803d;
            background: #dcfce7;

        }

        .ins-status-pending {

            color: #b45309;
            background: #fef3c7;

        }

        .ins-status-refused {

            color: #b91c1c;
            background: #fee2e2;

        }

        .ins-status-cancelled {

            color: #64748b;
            background: #e2e8f0;

        }

        /* OBSERVATIONS */

        .ins-observation {

            max-width: 170px;
            color: var(--ins-muted);
            font-size: 10px;
            line-height: 1.6;
            overflow-wrap: anywhere;

        }

        .ins-muted {

            color: var(--ins-muted);

        }

        /* ACTION */

        .ins-th-action {

            text-align: center;

        }

        .ins-action-form {

            display: flex;
            align-items: center;
            justify-content: center;
            gap: 7px;

        }

        .ins-status-select {

            min-width: 125px;
            min-height: 35px;
            padding: 7px 9px;
            border: 1px solid var(--ins-border);
            border-radius: 8px;
            outline: none;
            color: var(--ins-text);
            background: var(--ins-surface);
            font-size: 10px;
            font-weight: 650;

        }

        .ins-status-select:focus {

            border-color: var(--ins-primary);
            box-shadow: 0 0 0 3px rgba(37, 99, 235, .10);

        }

        .ins-save-btn {

            display: flex;
            align-items: center;
            justify-content: center;
            width: 35px;
            height: 35px;
            flex-shrink: 0;
            border: none;
            border-radius: 8px;
            color: #fff;
            background: #2563eb;
            font-size: 15px;
            cursor: pointer;
            transition: .2s;

        }

        .ins-save-btn:hover {

            background: #1d4ed8;
            transform: translateY(-1px);

        }

        /* EMPTY */

        .ins-empty {

            padding: 55px 20px;
            text-align: center;

        }

        .ins-empty-icon {

            display: flex;
            align-items: center;
            justify-content: center;
            width: 65px;
            height: 65px;
            margin: 0 auto 15px;
            border-radius: 18px;
            color: var(--ins-primary);
            background: #dbeafe;
            font-size: 26px;

        }

        .ins-empty h4 {

            color: var(--ins-text);
            font-size: 16px;
            font-weight: 800;
            margin-bottom: 8px;

        }

        .ins-empty p {

            color: var(--ins-muted);
            font-size: 12px;
            margin-bottom: 20px;

        }

        .ins-empty-btn {

            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 8px;
            padding: 11px 15px;
            border-radius: 9px;
            color: white !important;
            background: #2563eb;
            font-size: 11px;
            font-weight: 750;
            text-decoration: none;

        }

        /* PAGINATION */

        .ins-pagination {

            display: flex;
            align-items: center;
            justify-content: space-between;
            flex-wrap: wrap;
            gap: 15px;
            padding: 17px 20px;
            border-top: 1px solid var(--ins-border);

        }

        .ins-pagination-info {

            color: var(--ins-muted);
            font-size: 11px;

        }

        .ins-pagination-info strong {

            color: var(--ins-text);

        }

        .ins-pagination nav p {

            display: none;

        }

        .ins-pagination nav {

            margin: 0;

        }

        /* INFORMATION */

        .ins-information {

            display: flex;
            align-items: flex-start;
            gap: 13px;
            padding: 16px;
            margin-top: 22px;
            border: 1px solid #bfdbfe;
            border-radius: 12px;
            color: #1e40af;
            background: #eff6ff;

        }

        .ins-information-icon {

            display: flex;
            align-items: center;
            justify-content: center;
            width: 38px;
            height: 38px;
            flex-shrink: 0;
            border-radius: 10px;
            color: #2563eb;
            background: #dbeafe;
            font-size: 17px;

        }

        .ins-information strong {

            display: block;
            font-size: 12px;
            font-weight: 800;
            margin-bottom: 5px;

        }

        .ins-information p {

            font-size: 11px;
            line-height: 1.7;
            margin: 0;

        }

        /* ALERTES */

        .ins-alert {

            display: flex;
            align-items: flex-start;
            gap: 12px;
            padding: 14px 16px;
            border-radius: 11px;
            margin-bottom: 18px;
            font-size: 12px;

        }

        .ins-alert-success {

            color: #166534;
            background: #dcfce7;
            border: 1px solid #bbf7d0;

        }

        .ins-alert-error {

            color: #991b1b;
            background: #fee2e2;
            border: 1px solid #fecaca;

        }

        /* MODE SOMBRE */

        html[data-app-theme="dark"] .ins-page {

            --ins-text: #e5eaf3;
            --ins-muted: #a4b0c3;
            --ins-border: #334155;
            --ins-surface: #172235;
            --ins-background: #111c2e;

        }

        html[data-app-theme="dark"] .ins-list-section {

            box-shadow: none;

        }

        html[data-app-theme="dark"] .ins-table thead th {

            color: #a4b0c3;
            background: #111c2e;

        }

        html[data-app-theme="dark"] .ins-table tbody tr:hover {

            background: rgba(96, 165, 250, .04);

        }

        html[data-app-theme="dark"] .ins-student-avatar {

            color: #bfdbfe;
            background: #1e3a5f;

        }

        html[data-app-theme="dark"] .ins-activity-icon {

            color: #c4b5fd;
            background: #312e81;

        }

        html[data-app-theme="dark"] .ins-status-accepted {

            color: #bbf7d0;
            background: #123322;

        }

        html[data-app-theme="dark"] .ins-status-pending {

            color: #fde68a;
            background: #422d12;

        }

        html[data-app-theme="dark"] .ins-status-refused {

            color: #fecaca;
            background: #3b1d25;

        }

        html[data-app-theme="dark"] .ins-status-cancelled {

            color: #cbd5e1;
            background: #334155;

        }

        html[data-app-theme="dark"] .ins-total-badge {

            color: #bfdbfe;
            background: #1e3a5f;

        }

        html[data-app-theme="dark"] .ins-list-title-icon {

            color: #93c5fd;
            background: #1e3a5f;

        }

        html[data-app-theme="dark"] .ins-information {

            color: #bfdbfe;
            background: #172b47;
            border-color: #29466c;

        }

        html[data-app-theme="dark"] .ins-information-icon {

            color: #bfdbfe;
            background: #1e3a5f;

        }

        html[data-app-theme="dark"] .ins-alert-success {

            color: #bbf7d0;
            background: #123322;
            border-color: #245c3b;

        }

        html[data-app-theme="dark"] .ins-alert-error {

            color: #fecaca;
            background: #3b1d25;
            border-color: #71313b;

        }

        /* RESPONSIVE */

        @media (max-width: 1000px) {

            .ins-stats {

                grid-template-columns: repeat(2, minmax(0, 1fr));

            }

        }

        @media (max-width: 700px) {

            .ins-header {

                align-items: flex-start;
                flex-direction: column;

            }

            .ins-header h2 {

                font-size: 21px;

            }

            .ins-back-btn {

                width: 100%;

            }

            .ins-stats {

                grid-template-columns: 1fr;

            }

            .ins-list-header {

                align-items: flex-start;
                flex-direction: column;

            }

            .ins-pagination {

                align-items: flex-start;
                flex-direction: column;

            }

        }
    </style>
@endsection
