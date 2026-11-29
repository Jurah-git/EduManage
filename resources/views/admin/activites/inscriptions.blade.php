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
                                <td class="text-center">
                                    <div class="d-flex align-items-center justify-content-center gap-2">

                                        {{-- BOUTON VOIR --}}
                                        <button type="button" class="ins-view-btn" data-bs-toggle="modal"
                                            data-bs-target="#inscriptionModal{{ $inscription->id }}">
                                            <i class="bi bi-eye-fill"></i>
                                            Voir
                                        </button>

                                        {{-- ACTION ACTUELLE : MODIFIER LE STATUT --}}
                                        <form action="{{ route('admin.activites.inscriptions.statut', $inscription->id) }}"
                                            method="POST" class="d-flex align-items-center gap-1">

                                            @csrf
                                            @method('PATCH')

                                            <select name="statut" class="form-select form-select-sm">
                                                @foreach ($statuts as $valeur => $statut)
                                                    <option value="{{ $valeur }}" @selected($inscription->statut === $valeur)>
                                                        {{ $statut['label'] }}
                                                    </option>
                                                @endforeach
                                            </select>

                                            <button type="submit" class="btn btn-sm btn-primary"
                                                title="Modifier le statut">
                                                <i class="bi bi-check-lg"></i>
                                            </button>
                                        </form>

                                    </div>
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


        {{-- MODALES : DETAILS ET GESTION DES INSCRIPTIONS --}}
        @foreach ($inscriptions as $inscription)
            @php
                $eleve = $inscription->eleve;

                $statutActuel = $statuts[$inscription->statut]['label'] ?? $inscription->statut;
            @endphp

            <div class="modal fade" id="inscriptionModal{{ $inscription->id }}" tabindex="-1"
                aria-labelledby="inscriptionModalLabel{{ $inscription->id }}" aria-hidden="true">

                <div class="modal-dialog modal-dialog-centered modal-lg">
                    <div class="modal-content ins-modal-content">

                        {{-- EN-TETE --}}
                        <div class="modal-header ins-modal-header">
                            <div>
                                <span class="ins-modal-eyebrow">
                                    GESTION PARASCOLAIRE
                                </span>

                                <h5 class="modal-title" id="inscriptionModalLabel{{ $inscription->id }}">
                                    <i class="bi bi-person-vcard-fill"></i>
                                    Détails de la demande
                                </h5>
                            </div>

                            <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Fermer">
                            </button>
                        </div>

                        {{-- CONTENU --}}
                        <div class="modal-body ins-modal-body">

                            {{-- IDENTITE DE L'ELEVE --}}
                            <div class="ins-modal-student">

                                <div class="ins-modal-photo">
                                    @if ($eleve?->photo)
                                        <img src="{{ asset('storage/' . $eleve->photo) }}" alt="Photo de l'élève">
                                    @else
                                        <i class="bi bi-person-fill"></i>
                                    @endif
                                </div>

                                <div class="ins-modal-student-details">
                                    <span class="ins-modal-label">ÉLÈVE</span>

                                    <h4>
                                        {{ $eleve?->nom ?? '' }}
                                        {{ $eleve?->prenom ?? '' }}
                                    </h4>

                                    <p>
                                        <i class="bi bi-card-text"></i>
                                        Matricule :
                                        {{ $eleve?->matricule ?? 'Non renseigné' }}
                                    </p>
                                </div>
                            </div>

                            {{-- INFORMATIONS --}}
                            <div class="ins-modal-section-title">
                                <i class="bi bi-info-circle-fill"></i>
                                Informations de l'inscription
                            </div>

                            <div class="ins-modal-grid">

                                <div class="ins-modal-info">
                                    <span>Classe</span>
                                    <strong>
                                        {{ $eleve?->classe?->nom ?? 'Non renseignée' }}
                                    </strong>
                                </div>

                                <div class="ins-modal-info">
                                    <span>Sexe</span>
                                    <strong>{{ $eleve?->sexe ?? '—' }}</strong>
                                </div>

                                <div class="ins-modal-info">
                                    <span>Date de naissance</span>
                                    <strong>
                                        {{ $eleve?->date_naissance ? \Carbon\Carbon::parse($eleve->date_naissance)->format('d/m/Y') : '—' }}
                                    </strong>
                                </div>

                                <div class="ins-modal-info">
                                    <span>Activité demandée</span>
                                    <strong>
                                        {{ $inscription->activite?->nom ?? 'Activité supprimée' }}
                                    </strong>
                                </div>

                                <div class="ins-modal-info">
                                    <span>Année scolaire</span>
                                    <strong>
                                        {{ $inscription->anneeScolaire?->nom ?? '—' }}
                                    </strong>
                                </div>

                                <div class="ins-modal-info">
                                    <span>Tarif appliqué</span>
                                    <strong>
                                        {{ number_format((float) $inscription->tarif_applique, 0, ',', ' ') }} Ar
                                    </strong>
                                </div>

                                <div class="ins-modal-info">
                                    <span>Date de la demande</span>
                                    <strong>
                                        {{ $inscription->date_demande ? \Carbon\Carbon::parse($inscription->date_demande)->format('d/m/Y') : '—' }}
                                    </strong>
                                </div>

                                <div class="ins-modal-info">
                                    <span>Statut actuel</span>
                                    <strong>{{ $statutActuel }}</strong>
                                </div>

                            </div>

                            {{-- OBSERVATIONS --}}
                            <div class="ins-modal-observation">
                                <strong>
                                    <i class="bi bi-chat-left-text-fill"></i>
                                    Observations
                                </strong>

                                <p>
                                    {{ $inscription->observations ?: 'Aucune observation renseignée.' }}
                                </p>
                            </div>

                            {{-- DECISION ADMINISTRATIVE --}}
                            <div class="ins-modal-management">

                                <div class="ins-modal-management-heading">
                                    <div class="ins-modal-management-icon">
                                        <i class="bi bi-clipboard-check-fill"></i>
                                    </div>

                                    <div>
                                        <h6>Décision administrative</h6>
                                        <p>
                                            Sélectionnez la décision concernant cette demande.
                                        </p>
                                    </div>
                                </div>

                                <div class="ins-modal-buttons">

                                    {{-- ACCEPTER --}}
                                    <form action="{{ route('admin.activites.inscriptions.statut', $inscription->id) }}"
                                        method="POST" onsubmit="return confirm('Voulez-vous accepter cette demande ?')">

                                        @csrf
                                        @method('PATCH')

                                        <input type="hidden" name="statut" value="acceptee">

                                        <button type="submit" class="ins-decision-btn ins-decision-accept"
                                            @disabled($inscription->statut === 'acceptee')>

                                            <i class="bi bi-check-circle-fill"></i>
                                            Accepter
                                        </button>
                                    </form>

                                    {{-- REFUSER --}}
                                    <form action="{{ route('admin.activites.inscriptions.statut', $inscription->id) }}"
                                        method="POST" onsubmit="return confirm('Voulez-vous refuser cette demande ?')">

                                        @csrf
                                        @method('PATCH')

                                        <input type="hidden" name="statut" value="refusee">

                                        <button type="submit" class="ins-decision-btn ins-decision-refuse"
                                            @disabled($inscription->statut === 'refusee')>

                                            <i class="bi bi-x-circle-fill"></i>
                                            Refuser
                                        </button>
                                    </form>

                                    {{-- ANNULER --}}
                                    <form action="{{ route('admin.activites.inscriptions.statut', $inscription->id) }}"
                                        method="POST"
                                        onsubmit="return confirm('Voulez-vous annuler cette inscription ?')">

                                        @csrf
                                        @method('PATCH')

                                        <input type="hidden" name="statut" value="annulee">

                                        <button type="submit" class="ins-decision-btn ins-decision-cancel"
                                            @disabled($inscription->statut === 'annulee')>

                                            <i class="bi bi-slash-circle-fill"></i>
                                            Annuler
                                        </button>
                                    </form>

                                </div>
                            </div>

                        </div>

                        {{-- PIED DE FENETRE --}}
                        <div class="modal-footer ins-modal-footer">
                            <button type="button" class="ins-modal-close" data-bs-dismiss="modal">
                                <i class="bi bi-x-lg"></i>
                                Fermer
                            </button>
                        </div>

                    </div>
                </div>
            </div>
        @endforeach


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

        .ins-view-btn {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 6px;
            padding: 7px 12px;
            border: 1px solid #bfdbfe;
            border-radius: 8px;
            color: #1d4ed8;
            background: #eff6ff;
            font-size: 11px;
            font-weight: 750;
            white-space: nowrap;
            cursor: pointer;
            transition: .2s;
        }

        .ins-view-btn:hover {
            color: #fff;
            background: #2563eb;
            border-color: #2563eb;
        }


        /* =========================================
               BOUTON VOIR
            ========================================= */

        .ins-view-btn {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 7px;
            padding: 8px 13px;
            border: 1px solid #bfdbfe;
            border-radius: 8px;
            color: #1d4ed8;
            background: #eff6ff;
            font-size: 11px;
            font-weight: 750;
            white-space: nowrap;
            cursor: pointer;
            transition: all .2s ease;
        }

        .ins-view-btn:hover {
            color: #fff;
            background: #2563eb;
            border-color: #2563eb;
            transform: translateY(-1px);
        }

        /* =========================================
               MODALE
            ========================================= */

        .ins-modal-content {
            overflow: hidden;
            border: 1px solid #e2e8f0;
            border-radius: 17px;
            color: #17243b;
            background: #fff;
            box-shadow: 0 20px 60px rgba(0, 0, 0, .18);
        }

        .ins-modal-header {
            padding: 20px 24px;
            color: #fff;
            background: linear-gradient(120deg, #0b1933, #1d4ed8);
            border-bottom: none;
        }

        .ins-modal-eyebrow {
            color: #f2cc70;
            font-size: 9px;
            font-weight: 800;
            letter-spacing: 1.5px;
        }

        .ins-modal-header .modal-title {
            margin-top: 6px;
            font-size: 18px;
            font-weight: 800;
        }

        .ins-modal-header .modal-title i {
            margin-right: 5px;
            color: #f2cc70;
        }

        .ins-modal-header .btn-close {
            filter: invert(1);
        }

        .ins-modal-body {
            padding: 23px;
        }

        /* =========================================
               IDENTITE ELEVE
            ========================================= */

        .ins-modal-student {
            display: flex;
            align-items: center;
            gap: 17px;
            padding: 17px;
            margin-bottom: 23px;
            border: 1px solid #dbeafe;
            border-radius: 13px;
            background: #f8fafc;
        }

        .ins-modal-photo {
            display: flex;
            align-items: center;
            justify-content: center;
            width: 78px;
            height: 78px;
            flex-shrink: 0;
            overflow: hidden;
            border-radius: 13px;
            color: #2563eb;
            background: #dbeafe;
            font-size: 34px;
        }

        .ins-modal-photo img {
            width: 100%;
            height: 100%;
            object-fit: cover;
        }

        .ins-modal-label {
            color: #2563eb;
            font-size: 9px;
            font-weight: 800;
            letter-spacing: 1px;
        }

        .ins-modal-student h4 {
            margin: 5px 0;
            color: #17243b;
            font-size: 17px;
            font-weight: 800;
        }

        .ins-modal-student p {
            margin: 0;
            color: #718096;
            font-size: 11px;
        }

        /* =========================================
               INFORMATIONS
            ========================================= */

        .ins-modal-section-title {
            display: flex;
            align-items: center;
            gap: 8px;
            margin-bottom: 13px;
            color: #17243b;
            font-size: 13px;
            font-weight: 800;
        }

        .ins-modal-section-title i {
            color: #2563eb;
        }

        .ins-modal-grid {
            display: grid;
            grid-template-columns: repeat(2, minmax(0, 1fr));
            gap: 11px;
        }

        .ins-modal-info {
            padding: 13px;
            border: 1px solid #e2e8f0;
            border-radius: 10px;
            background: #fff;
        }

        .ins-modal-info span {
            display: block;
            margin-bottom: 6px;
            color: #718096;
            font-size: 10px;
        }

        .ins-modal-info strong {
            display: block;
            color: #17243b;
            font-size: 12px;
            font-weight: 750;
            overflow-wrap: anywhere;
        }

        /* =========================================
               OBSERVATIONS
            ========================================= */

        .ins-modal-observation {
            padding: 15px;
            margin-top: 16px;
            border-radius: 10px;
            background: #f1f5f9;
        }

        .ins-modal-observation strong {
            color: #17243b;
            font-size: 12px;
        }

        .ins-modal-observation strong i {
            margin-right: 5px;
            color: #2563eb;
        }

        .ins-modal-observation p {
            margin: 8px 0 0;
            color: #64748b;
            font-size: 11px;
            line-height: 1.7;
        }

        /* =========================================
               DECISION ADMINISTRATIVE
            ========================================= */

        .ins-modal-management {
            padding: 17px;
            margin-top: 19px;
            border: 1px solid #dbeafe;
            border-radius: 12px;
            background: #f8fafc;
        }

        .ins-modal-management-heading {
            display: flex;
            align-items: center;
            gap: 12px;
            margin-bottom: 17px;
        }

        .ins-modal-management-icon {
            display: flex;
            align-items: center;
            justify-content: center;
            width: 40px;
            height: 40px;
            flex-shrink: 0;
            border-radius: 10px;
            color: #2563eb;
            background: #dbeafe;
            font-size: 17px;
        }

        .ins-modal-management h6 {
            margin: 0 0 4px;
            color: #17243b;
            font-size: 13px;
            font-weight: 800;
        }

        .ins-modal-management-heading p {
            margin: 0;
            color: #718096;
            font-size: 10px;
        }

        .ins-modal-buttons {
            display: flex;
            flex-wrap: wrap;
            gap: 9px;
        }

        .ins-modal-buttons form {
            margin: 0;
        }

        .ins-decision-btn {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 7px;
            min-height: 39px;
            padding: 9px 15px;
            border: none;
            border-radius: 8px;
            color: #fff;
            font-size: 11px;
            font-weight: 750;
            cursor: pointer;
            transition: all .2s ease;
        }

        .ins-decision-btn:hover:not(:disabled) {
            filter: brightness(.92);
            transform: translateY(-1px);
        }

        .ins-decision-btn:disabled {
            opacity: .45;
            cursor: not-allowed;
        }

        .ins-decision-accept {
            background: #15803d;
        }

        .ins-decision-refuse {
            background: #dc2626;
        }

        .ins-decision-cancel {
            background: #64748b;
        }

        /* =========================================
               PIED DE FENETRE
            ========================================= */

        .ins-modal-footer {
            padding: 13px 22px;
            border-top: 1px solid #e2e8f0;
        }

        .ins-modal-close {
            display: inline-flex;
            align-items: center;
            gap: 7px;
            padding: 9px 15px;
            border: 1px solid #e2e8f0;
            border-radius: 8px;
            color: #475569;
            background: #fff;
            font-size: 11px;
            font-weight: 700;
            cursor: pointer;
        }

        .ins-modal-close:hover {
            background: #f1f5f9;
        }

        /* =========================================
               RESPONSIVE
            ========================================= */

        @media (max-width: 576px) {
            .ins-modal-body {
                padding: 15px;
            }

            .ins-modal-grid {
                grid-template-columns: 1fr;
            }

            .ins-modal-buttons {
                flex-direction: column;
            }

            .ins-modal-buttons form,
            .ins-decision-btn {
                width: 100%;
            }

            .ins-modal-student {
                align-items: flex-start;
            }
        }

        /* =========================================
               MODE SOMBRE
            ========================================= */

        html[data-app-theme="dark"] .ins-modal-content {
            color: #e5eaf3;
            background: #172235;
            border-color: #334155;
        }

        html[data-app-theme="dark"] .ins-modal-student,
        html[data-app-theme="dark"] .ins-modal-management {
            background: #111c2e;
            border-color: #334155;
        }

        html[data-app-theme="dark"] .ins-modal-student h4,
        html[data-app-theme="dark"] .ins-modal-section-title,
        html[data-app-theme="dark"] .ins-modal-info strong,
        html[data-app-theme="dark"] .ins-modal-management h6,
        html[data-app-theme="dark"] .ins-modal-observation strong {
            color: #e5eaf3;
        }

        html[data-app-theme="dark"] .ins-modal-info {
            background: #172235;
            border-color: #334155;
        }

        html[data-app-theme="dark"] .ins-modal-observation {
            background: #111c2e;
        }

        html[data-app-theme="dark"] .ins-modal-footer {
            border-color: #334155;
        }

        html[data-app-theme="dark"] .ins-modal-close {
            color: #e5eaf3;
            background: #172235;
            border-color: #334155;
        }
    </style>

@endsection
