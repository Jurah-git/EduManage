@extends('layouts.app')

@section('content')
    <div class="inscriptions-index-page">

        {{-- EN-TÊTE PRINCIPAL --}}
        <section class="inscriptions-hero">
            <div class="inscriptions-hero-decoration inscriptions-decoration-one"></div>
            <div class="inscriptions-hero-decoration inscriptions-decoration-two"></div>

            <div class="inscriptions-hero-content">
                <div class="inscriptions-hero-text">
                    <div class="inscriptions-hero-eyebrow">
                        <i class="bi bi-person-vcard"></i>
                        GESTION DE LA SCOLARITÉ
                    </div>

                    <h1>Gestion des inscriptions</h1>
                    <p>
                        Gérez les inscriptions, les réinscriptions et les dossiers
                        administratifs des élèves de votre établissement.
                    </p>
                </div>

                <div class="inscriptions-hero-actions">
                    <a href="{{ route('inscriptions.create') }}" class="inscriptions-btn-hero-primary">
                        <i class="bi bi-plus-lg"></i>
                        <span>Nouvelle inscription</span>
                    </a>
                </div>
            </div>
        </section>

        {{-- MESSAGES --}}
        @if (session('success'))
            <div class="alert alert-success alert-dismissible fade show inscriptions-alert" role="alert">
                <i class="bi bi-check-circle-fill me-2"></i>
                {{ session('success') }}
                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Fermer"></button>
            </div>
        @endif

        @if (session('error'))
            <div class="alert alert-danger alert-dismissible fade show inscriptions-alert" role="alert">
                <i class="bi bi-exclamation-triangle-fill me-2"></i>
                {{ session('error') }}
                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Fermer"></button>
            </div>
        @endif

        {{-- CARTES D'APERÇU --}}
        <div class="inscriptions-overview-grid">

            <div class="inscriptions-overview-card">
                <div class="inscriptions-overview-icon icon-blue">
                    <i class="bi bi-mortarboard-fill"></i>
                </div>
                <div>
                    <div class="inscriptions-overview-label">Total des inscriptions</div>
                    <div class="inscriptions-overview-value">
                        {{ $inscriptions->total() }}
                    </div>
                    <div class="inscriptions-overview-description">Dossiers enregistrés</div>
                </div>
            </div>

            <div class="inscriptions-overview-card">
                <div class="inscriptions-overview-icon icon-green">
                    <i class="bi bi-check-circle-fill"></i>
                </div>
                <div>
                    <div class="inscriptions-overview-label">Inscriptions validées</div>
                    <div class="inscriptions-overview-value">
                        {{ $inscriptions->getCollection()->where('statut', 'validee')->count() }}
                    </div>
                    <div class="inscriptions-overview-description">Dossiers validés sur cette page</div>
                </div>
            </div>

            <div class="inscriptions-overview-card">
                <div class="inscriptions-overview-icon icon-gold">
                    <i class="bi bi-hourglass-split"></i>
                </div>
                <div>
                    <div class="inscriptions-overview-label">En attente</div>
                    <div class="inscriptions-overview-value">
                        {{ $inscriptions->getCollection()->where('statut', 'en_attente')->count() }}
                    </div>
                    <div class="inscriptions-overview-description">Dossiers à examiner sur cette page</div>
                </div>
            </div>

            <div class="inscriptions-overview-card">
                <div class="inscriptions-overview-icon icon-purple">
                    <i class="bi bi-wallet2"></i>
                </div>
                <div>
                    <div class="inscriptions-overview-label">Frais affichés</div>
                    <div class="inscriptions-overview-value inscriptions-money">
                        {{ number_format($inscriptions->getCollection()->sum('frais_inscription'), 0, ',', ' ') }}
                        <small>Ar</small>
                    </div>
                    <div class="inscriptions-overview-description">Montant cumulé sur cette page</div>
                </div>
            </div>

        </div>

        {{-- FILTRES --}}
        <section class="inscriptions-panel inscriptions-filter-panel">

            <div class="inscriptions-panel-heading">
                <div class="inscriptions-heading-left">
                    <div class="inscriptions-heading-icon">
                        <i class="bi bi-sliders"></i>
                    </div>
                    <div>
                        <h2>Recherche et filtres</h2>
                        <p>Retrouvez rapidement un dossier d'inscription.</p>
                    </div>
                </div>

                <span class="inscriptions-filter-label">
                    <i class="bi bi-search me-1"></i>
                    Filtrage
                </span>
            </div>

            <div class="inscriptions-panel-body">

                <form method="GET" action="{{ route('inscriptions.index') }}" class="inscriptions-filter-form">

                    {{-- RECHERCHE --}}
                    <div class="inscriptions-field inscriptions-field-search">
                        <label for="recherche">
                            <i class="bi bi-search"></i>
                            Nom, prénom ou matricule
                        </label>

                        <input type="text" id="recherche" name="recherche" class="form-control"
                            value="{{ request('recherche') }}" placeholder="Ex : Rakoto, ELV-2026...">
                    </div>

                    {{-- ANNÉE SCOLAIRE --}}
                    <div class="inscriptions-field">
                        <label for="annee_scolaire_id">
                            <i class="bi bi-calendar3"></i>
                            Année scolaire
                        </label>

                        <select name="annee_scolaire_id" id="annee_scolaire_id" class="form-select">
                            <option value="">Toutes les années</option>

                            @foreach ($anneesScolaires as $annee)
                                <option value="{{ $annee->id }}" @selected(request('annee_scolaire_id') == $annee->id)>
                                    {{ $annee->nom }}
                                </option>
                            @endforeach
                        </select>
                    </div>

                    {{-- CLASSE --}}
                    <div class="inscriptions-field">
                        <label for="classe_id">
                            <i class="bi bi-door-open"></i>
                            Classe
                        </label>

                        <select name="classe_id" id="classe_id" class="form-select">
                            <option value="">Toutes les classes</option>

                            @foreach ($classes as $classe)
                                <option value="{{ $classe->id }}" @selected(request('classe_id') == $classe->id)>
                                    {{ $classe->nom }}
                                </option>
                            @endforeach
                        </select>
                    </div>

                    {{-- STATUT --}}
                    <div class="inscriptions-field">
                        <label for="statut">
                            <i class="bi bi-flag"></i>
                            Statut
                        </label>

                        <select name="statut" id="statut" class="form-select">
                            <option value="">Tous les statuts</option>
                            <option value="en_attente" @selected(request('statut') == 'en_attente')>
                                En attente
                            </option>
                            <option value="validee" @selected(request('statut') == 'validee')>
                                Validée
                            </option>
                            <option value="annulee" @selected(request('statut') == 'annulee')>
                                Annulée
                            </option>
                        </select>
                    </div>

                    {{-- ACTIONS --}}
                    <div class="inscriptions-filter-actions">
                        <button type="submit" class="inscriptions-btn-search">
                            <i class="bi bi-search"></i>
                            Rechercher
                        </button>

                        <a href="{{ route('inscriptions.index') }}" class="inscriptions-btn-reset"
                            title="Réinitialiser les filtres">
                            <i class="bi bi-arrow-counterclockwise"></i>
                            <span>Réinitialiser</span>
                        </a>
                    </div>

                </form>

            </div>
        </section>

        {{-- LISTE DES INSCRIPTIONS --}}
        <section class="inscriptions-panel inscriptions-list-panel">

            <div class="inscriptions-panel-heading inscriptions-list-heading">
                <div class="inscriptions-heading-left">
                    <div class="inscriptions-heading-icon">
                        <i class="bi bi-folder2-open"></i>
                    </div>
                    <div>
                        <h2>Liste des inscriptions</h2>
                        <p>Consultez les dossiers d'inscription de votre établissement.</p>
                    </div>
                </div>

                <div class="inscriptions-total-badge">
                    <i class="bi bi-files"></i>
                    {{ $inscriptions->total() }} dossier(s)
                </div>
            </div>

            <div class="inscriptions-table-container">
                <div class="table-responsive">

                    <table class="table inscriptions-table align-middle mb-0">

                        <thead>
                            <tr>
                                <th class="inscriptions-col-student">Élève</th>
                                <th>Classe</th>
                                <th>Année scolaire</th>
                                <th>Type</th>
                                <th>Date</th>
                                <th>Frais</th>
                                <th>Statut</th>
                                <th class="text-end inscriptions-col-actions">Actions</th>
                            </tr>
                        </thead>

                        <tbody>

                            @forelse ($inscriptions as $inscription)
                                <tr>

                                    {{-- ÉLÈVE --}}
                                    <td>
                                        <div class="inscriptions-student-cell">

                                            @if ($inscription->eleve && $inscription->eleve->photo)
                                                <img src="{{ asset('storage/' . $inscription->eleve->photo) }}"
                                                    class="inscriptions-student-photo" alt="Photo de l'élève">
                                            @else
                                                <img src="https://ui-avatars.com/api/?name={{ urlencode(($inscription->eleve->nom ?? 'Élève') . ' ' . ($inscription->eleve->prenom ?? '')) }}&background=E8F0FE&color=2563EB&size=100"
                                                    class="inscriptions-student-photo" alt="Avatar de l'élève">
                                            @endif

                                            <div class="inscriptions-student-info">
                                                <div class="inscriptions-student-name">
                                                    {{ $inscription->eleve->nom ?? '—' }}
                                                    {{ $inscription->eleve->prenom ?? '' }}
                                                </div>

                                                <div class="inscriptions-student-matricule">
                                                    <i class="bi bi-card-text"></i>
                                                    {{ $inscription->eleve->matricule ?? 'Sans matricule' }}
                                                </div>
                                            </div>

                                        </div>
                                    </td>

                                    {{-- CLASSE --}}
                                    <td>
                                        <span class="inscriptions-class">
                                            <i class="bi bi-building"></i>
                                            {{ $inscription->classe->nom ?? '—' }}
                                        </span>
                                    </td>

                                    {{-- ANNÉE SCOLAIRE --}}
                                    <td>
                                        <div class="inscriptions-year">
                                            <i class="bi bi-calendar3"></i>
                                            {{ $inscription->anneeScolaire->nom ?? '—' }}
                                        </div>
                                    </td>

                                    {{-- TYPE --}}
                                    <td>
                                        @if ($inscription->type === 'nouvelle_inscription')
                                            <span class="inscriptions-type type-new">
                                                <i class="bi bi-person-plus"></i>
                                                Nouvelle
                                            </span>
                                        @else
                                            <span class="inscriptions-type type-renewal">
                                                <i class="bi bi-arrow-repeat"></i>
                                                Réinscription
                                            </span>
                                        @endif
                                    </td>

                                    {{-- DATE --}}
                                    <td>
                                        <div class="inscriptions-date">
                                            <i class="bi bi-calendar-event"></i>
                                            {{ $inscription->date_inscription?->format('d/m/Y') ?? '—' }}
                                        </div>
                                    </td>

                                    {{-- FRAIS --}}
                                    <td>
                                        <span class="inscriptions-fees">
                                            {{ number_format((float) $inscription->frais_inscription, 0, ',', ' ') }}
                                            <small>Ar</small>
                                        </span>
                                    </td>

                                    {{-- STATUT --}}
                                    <td>
                                        @if ($inscription->statut === 'validee')
                                            <span class="inscriptions-status status-validated">
                                                <span class="inscriptions-status-dot"></span>
                                                Validée
                                            </span>
                                        @elseif ($inscription->statut === 'annulee')
                                            <span class="inscriptions-status status-cancelled">
                                                <span class="inscriptions-status-dot"></span>
                                                Annulée
                                            </span>
                                        @else
                                            <span class="inscriptions-status status-pending">
                                                <span class="inscriptions-status-dot"></span>
                                                En attente
                                            </span>
                                        @endif
                                    </td>

                                    {{-- ACTIONS --}}
                                    <td class="text-end inscriptions-actions-cell">
                                        <div class="inscriptions-action-group">

                                            {{-- VOIR --}}
                                            <a href="{{ route('inscriptions.show', $inscription->id) }}"
                                                class="inscriptions-action-btn action-view" title="Voir le dossier"
                                                aria-label="Voir le dossier">
                                                <i class="bi bi-eye"></i>
                                            </a>

                                            {{-- MODIFIER --}}
                                            <a href="{{ route('inscriptions.edit', $inscription->id) }}"
                                                class="inscriptions-action-btn action-edit" title="Modifier"
                                                aria-label="Modifier">
                                                <i class="bi bi-pencil-square"></i>
                                            </a>

                                            {{-- SUPPRIMER --}}
                                            @if ($inscription->statut !== 'validee')
                                                <form action="{{ route('inscriptions.destroy', $inscription->id) }}"
                                                    method="POST"
                                                    onsubmit="return confirm('Voulez-vous vraiment supprimer cette inscription ?');">

                                                    @csrf
                                                    @method('DELETE')

                                                    <button type="submit" class="inscriptions-action-btn action-delete"
                                                        title="Supprimer" aria-label="Supprimer">
                                                        <i class="bi bi-trash3"></i>
                                                    </button>
                                                </form>
                                            @endif

                                        </div>
                                    </td>

                                </tr>

                            @empty

                                {{-- AUCUN RÉSULTAT --}}
                                <tr>
                                    <td colspan="8" class="inscriptions-empty-cell">
                                        <div class="inscriptions-empty-state">
                                            <div class="inscriptions-empty-icon">
                                                <i class="bi bi-folder-x"></i>
                                            </div>

                                            <h3>Aucune inscription trouvée</h3>

                                            <p>
                                                Aucun dossier ne correspond aux critères sélectionnés.
                                            </p>

                                            <a href="{{ route('inscriptions.create') }}" class="inscriptions-empty-link">
                                                <i class="bi bi-plus-circle me-1"></i>
                                                Créer une inscription
                                            </a>
                                        </div>
                                    </td>
                                </tr>
                            @endforelse

                        </tbody>
                    </table>

                </div>
            </div>

            {{-- PAGINATION --}}
            @if ($inscriptions->hasPages())
                <div class="inscriptions-pagination">

                    <div class="inscriptions-pagination-info">
                        Affichage de
                        <strong>{{ $inscriptions->firstItem() }}</strong>
                        à
                        <strong>{{ $inscriptions->lastItem() }}</strong>
                        sur
                        <strong>{{ $inscriptions->total() }}</strong>
                        dossier(s)
                    </div>

                    <div>
                        {{ $inscriptions->withQueryString()->links() }}
                    </div>

                </div>
            @endif

        </section>

    </div>

    <style>
        /* =========================================================
               INSCRIPTIONS - PAGE INDEX
               Style premium EduManage inspiré de la bibliothèque
            ========================================================= */

        .inscriptions-index-page {
            --ii-navy: #0b1933;
            --ii-navy-light: #142b50;
            --ii-blue: #2563eb;
            --ii-blue-light: #eaf1ff;
            --ii-gold: #f2cc70;
            --ii-text: #17243b;
            --ii-muted: #718096;
            --ii-border: #e6ebf2;
            --ii-card: #ffffff;
            --ii-soft: #f6f8fc;

            color: var(--ii-text);
            padding: 24px;
            max-width: 100%;
        }

        /* HERO */

        .inscriptions-hero {
            position: relative;
            overflow: hidden;
            padding: 34px 38px;
            margin-bottom: 25px;
            border-radius: 22px;
            background: linear-gradient(115deg, #0b1933 0%, #142e56 58%, #1d4b85 100%);
            color: #fff;
            box-shadow: 0 12px 30px rgba(11, 25, 51, .16);
        }

        .inscriptions-hero-content {
            position: relative;
            z-index: 2;
            display: flex;
            align-items: center;
            justify-content: space-between;
            flex-wrap: wrap;
            gap: 25px;
        }

        .inscriptions-hero-decoration {
            position: absolute;
            border-radius: 50%;
            pointer-events: none;
            border: 1px solid rgba(255, 255, 255, .08);
        }

        .inscriptions-decoration-one {
            width: 280px;
            height: 280px;
            right: 12%;
            top: -170px;
            box-shadow: 0 0 0 35px rgba(255, 255, 255, .025),
                0 0 0 70px rgba(255, 255, 255, .02);
        }

        .inscriptions-decoration-two {
            width: 170px;
            height: 170px;
            right: -45px;
            bottom: -105px;
            background: rgba(242, 204, 112, .07);
        }

        .inscriptions-hero-eyebrow {
            display: inline-flex;
            align-items: center;
            gap: 9px;
            color: var(--ii-gold);
            font-size: .72rem;
            font-weight: 800;
            letter-spacing: 1.7px;
            margin-bottom: 12px;
        }

        .inscriptions-hero-eyebrow i {
            font-size: 1rem;
        }

        .inscriptions-hero-text h1 {
            color: #fff;
            font-size: clamp(1.65rem, 3vw, 2.15rem);
            font-weight: 800;
            letter-spacing: -.6px;
            margin: 0 0 9px;
        }

        .inscriptions-hero-text p {
            color: rgba(255, 255, 255, .75);
            margin: 0;
            font-size: .94rem;
            max-width: 600px;
        }

        .inscriptions-hero-actions {
            display: flex;
            align-items: center;
            flex-wrap: wrap;
            gap: 11px;
        }

        .inscriptions-btn-hero-primary {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 9px;
            padding: 12px 18px;
            border-radius: 11px;
            color: #17243b;
            background: linear-gradient(135deg, #ffe39a, #f2cc70);
            box-shadow: 0 5px 14px rgba(0, 0, 0, .12);
            text-decoration: none;
            font-size: .88rem;
            font-weight: 750;
            transition: all .2s ease;
        }

        .inscriptions-btn-hero-primary:hover {
            color: #17243b;
            transform: translateY(-2px);
            box-shadow: 0 8px 18px rgba(0, 0, 0, .18);
        }

        /* ALERTES */

        .inscriptions-alert {
            border: 0;
            border-radius: 13px;
            padding: 15px 18px;
            margin-bottom: 20px;
            box-shadow: 0 4px 15px rgba(0, 0, 0, .04);
        }

        /* CARTES D'APERÇU */

        .inscriptions-overview-grid {
            display: grid;
            grid-template-columns: repeat(4, minmax(0, 1fr));
            gap: 16px;
            margin-bottom: 23px;
        }

        .inscriptions-overview-card {
            display: flex;
            align-items: center;
            gap: 15px;
            padding: 19px 21px;
            min-height: 112px;
            background: var(--ii-card);
            border: 1px solid var(--ii-border);
            border-radius: 16px;
            box-shadow: 0 4px 15px rgba(20, 40, 75, .035);
            transition: transform .2s ease, box-shadow .2s ease;
            min-width: 0;
        }

        .inscriptions-overview-card:hover {
            transform: translateY(-3px);
            box-shadow: 0 9px 22px rgba(20, 40, 75, .07);
        }

        .inscriptions-overview-icon {
            width: 48px;
            height: 48px;
            flex: 0 0 48px;
            display: flex;
            align-items: center;
            justify-content: center;
            border-radius: 14px;
            font-size: 1.3rem;
        }

        .inscriptions-overview-icon.icon-blue {
            background: #eaf1ff;
            color: #2563eb;
        }

        .inscriptions-overview-icon.icon-green {
            background: #e7f8ef;
            color: #16834b;
        }

        .inscriptions-overview-icon.icon-gold {
            background: #fff6df;
            color: #b98216;
        }

        .inscriptions-overview-icon.icon-purple {
            background: #f2edff;
            color: #7952c7;
        }

        .inscriptions-overview-label {
            font-weight: 800;
            font-size: .82rem;
            color: var(--ii-muted);
            margin-bottom: 4px;
        }

        .inscriptions-overview-value {
            color: var(--ii-text);
            font-size: 1.55rem;
            font-weight: 850;
            line-height: 1.2;
            overflow-wrap: anywhere;
            font-variant-numeric: tabular-nums;
        }

        .inscriptions-overview-value.inscriptions-money {
            font-size: 1.2rem;
        }

        .inscriptions-overview-value small {
            font-size: .72rem;
            font-weight: 750;
        }

        .inscriptions-overview-description {
            color: var(--ii-muted);
            font-size: .7rem;
            margin-top: 4px;
        }

        /* PANNEAUX */

        .inscriptions-panel {
            background: var(--ii-card);
            border: 1px solid var(--ii-border);
            border-radius: 18px;
            box-shadow: 0 5px 20px rgba(20, 40, 75, .045);
            overflow: hidden;
            margin-bottom: 23px;
        }

        .inscriptions-panel-heading {
            display: flex;
            align-items: center;
            justify-content: space-between;
            flex-wrap: wrap;
            gap: 15px;
            padding: 22px 25px;
            border-bottom: 1px solid var(--ii-border);
        }

        .inscriptions-heading-left {
            display: flex;
            align-items: center;
            gap: 13px;
            min-width: 0;
        }

        .inscriptions-heading-icon {
            width: 43px;
            height: 43px;
            display: flex;
            align-items: center;
            justify-content: center;
            flex: 0 0 43px;
            border-radius: 13px;
            color: var(--ii-blue);
            background: var(--ii-blue-light);
            font-size: 1.15rem;
        }

        .inscriptions-panel-heading h2 {
            font-size: 1.02rem;
            font-weight: 800;
            color: var(--ii-text);
            margin: 0 0 4px;
        }

        .inscriptions-panel-heading p {
            color: var(--ii-muted);
            font-size: .8rem;
            margin: 0;
        }

        .inscriptions-filter-label {
            display: inline-flex;
            align-items: center;
            padding: 7px 12px;
            color: #2563eb;
            background: var(--ii-blue-light);
            border-radius: 30px;
            font-size: .75rem;
            font-weight: 750;
        }

        .inscriptions-panel-body {
            padding: 23px 25px 25px;
        }

        /* FORMULAIRE DE FILTRES */

        .inscriptions-filter-form {
            display: grid;
            grid-template-columns: repeat(4, minmax(0, 1fr));
            gap: 18px 16px;
        }

        .inscriptions-field {
            min-width: 0;
        }

        .inscriptions-field-search {
            grid-column: span 2;
        }

        .inscriptions-field label {
            display: flex;
            align-items: center;
            gap: 7px;
            color: var(--ii-text);
            font-size: .8rem;
            font-weight: 750;
            margin-bottom: 8px;
        }

        .inscriptions-field label i {
            color: var(--ii-blue);
            font-size: .9rem;
        }

        .inscriptions-field .form-control,
        .inscriptions-field .form-select {
            min-height: 43px;
            border: 1px solid var(--ii-border);
            border-radius: 10px;
            background-color: var(--ii-card);
            color: var(--ii-text);
            font-size: .83rem;
            box-shadow: none;
            transition: border-color .2s, box-shadow .2s;
        }

        .inscriptions-field .form-control::placeholder {
            color: #9aa6b6;
        }

        .inscriptions-field .form-control:focus,
        .inscriptions-field .form-select:focus {
            border-color: var(--ii-blue);
            box-shadow: 0 0 0 3px rgba(37, 99, 235, .11);
        }

        .inscriptions-filter-actions {
            display: flex;
            align-items: flex-end;
            gap: 9px;
            grid-column: span 2;
        }

        .inscriptions-btn-search,
        .inscriptions-btn-reset {
            min-height: 43px;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 8px;
            border-radius: 10px;
            padding: 0 17px;
            font-size: .83rem;
            font-weight: 750;
            text-decoration: none;
            transition: all .2s ease;
        }

        .inscriptions-btn-search {
            flex: 1;
            border: 0;
            color: #fff;
            background: linear-gradient(135deg, #2563eb, #1748b5);
            box-shadow: 0 4px 10px rgba(37, 99, 235, .16);
        }

        .inscriptions-btn-search:hover {
            color: #fff;
            background: #1748b5;
            transform: translateY(-1px);
        }

        .inscriptions-btn-reset {
            color: var(--ii-muted);
            background: var(--ii-soft);
            border: 1px solid var(--ii-border);
        }

        .inscriptions-btn-reset:hover {
            color: var(--ii-blue);
            border-color: var(--ii-blue);
            background: var(--ii-blue-light);
        }

        /* TABLEAU */

        .inscriptions-list-heading {
            padding: 22px 25px;
        }

        .inscriptions-total-badge {
            display: inline-flex;
            align-items: center;
            gap: 8px;
            padding: 9px 14px;
            border-radius: 30px;
            color: #fff;
            background: linear-gradient(135deg, #2563eb, #1748b5);
            font-size: .79rem;
            font-weight: 800;
            box-shadow: 0 4px 10px rgba(37, 99, 235, .15);
            white-space: nowrap;
        }

        .inscriptions-table-container {
            width: 100%;
        }

        .inscriptions-table {
            min-width: 1120px;
            color: var(--ii-text);
        }

        .inscriptions-table thead th {
            padding: 15px 13px;
            color: #66758b;
            background: var(--ii-soft);
            border-bottom: 1px solid var(--ii-border);
            font-size: .72rem;
            font-weight: 850;
            text-transform: uppercase;
            letter-spacing: .55px;
            white-space: nowrap;
        }

        .inscriptions-table thead th:first-child {
            padding-left: 25px;
        }

        .inscriptions-table tbody td {
            padding: 15px 13px;
            border-bottom: 1px solid var(--ii-border);
            font-size: .82rem;
            vertical-align: middle;
            background: var(--ii-card);
        }

        .inscriptions-table tbody tr:last-child td {
            border-bottom: 0;
        }

        .inscriptions-table tbody tr {
            transition: background .18s ease;
        }

        .inscriptions-table tbody tr:hover td {
            background: var(--ii-soft);
        }

        .inscriptions-col-student {
            min-width: 235px;
        }

        .inscriptions-col-actions {
            min-width: 125px;
            padding-right: 25px !important;
        }

        /* ÉLÈVE */

        .inscriptions-student-cell {
            display: flex;
            align-items: center;
            gap: 12px;
            min-width: 220px;
        }

        .inscriptions-student-photo {
            width: 45px;
            height: 45px;
            flex: 0 0 45px;
            object-fit: cover;
            border-radius: 50%;
            border: 2px solid var(--ii-border);
            background: var(--ii-soft);
        }

        .inscriptions-student-info {
            min-width: 0;
        }

        .inscriptions-student-name {
            color: var(--ii-text);
            font-weight: 800;
            font-size: .83rem;
            line-height: 1.4;
            overflow-wrap: anywhere;
            margin-bottom: 4px;
        }

        .inscriptions-student-matricule {
            color: var(--ii-muted);
            font-size: .72rem;
            white-space: nowrap;
        }

        /* CLASSE ET ANNÉE */

        .inscriptions-class {
            display: inline-flex;
            align-items: center;
            gap: 6px;
            padding: 7px 10px;
            color: var(--ii-text);
            background: var(--ii-soft);
            border: 1px solid var(--ii-border);
            border-radius: 8px;
            font-size: .76rem;
            font-weight: 750;
            white-space: nowrap;
        }

        .inscriptions-class i {
            color: var(--ii-blue);
        }

        .inscriptions-year,
        .inscriptions-date {
            display: inline-flex;
            align-items: center;
            gap: 7px;
            color: var(--ii-muted);
            font-size: .76rem;
            white-space: nowrap;
        }

        .inscriptions-year i,
        .inscriptions-date i {
            color: var(--ii-blue);
        }

        /* TYPE */

        .inscriptions-type {
            display: inline-flex;
            align-items: center;
            gap: 6px;
            padding: 7px 9px;
            border-radius: 8px;
            font-size: .72rem;
            font-weight: 750;
            white-space: nowrap;
        }

        .type-new {
            color: #2563eb;
            background: #eaf1ff;
        }

        .type-renewal {
            color: #946a2c;
            background: #fff6df;
        }

        /* FRAIS */

        .inscriptions-fees {
            color: var(--ii-text);
            font-size: .82rem;
            font-weight: 850;
            white-space: nowrap;
            font-variant-numeric: tabular-nums;
        }

        .inscriptions-fees small {
            color: var(--ii-muted);
            font-size: .68rem;
            font-weight: 750;
        }

        /* STATUTS */

        .inscriptions-status {
            display: inline-flex;
            align-items: center;
            gap: 7px;
            padding: 7px 10px;
            border-radius: 30px;
            font-size: .72rem;
            font-weight: 800;
            white-space: nowrap;
        }

        .inscriptions-status-dot {
            width: 7px;
            height: 7px;
            flex: 0 0 7px;
            border-radius: 50%;
        }

        .status-validated {
            color: #16834b;
            background: #e7f8ef;
        }

        .status-validated .inscriptions-status-dot {
            background: #20a45e;
            box-shadow: 0 0 0 3px rgba(32, 164, 94, .12);
        }

        .status-pending {
            color: #b98216;
            background: #fff6df;
        }

        .status-pending .inscriptions-status-dot {
            background: #d99b28;
        }

        .status-cancelled {
            color: #dc3545;
            background: #fff0f1;
        }

        .status-cancelled .inscriptions-status-dot {
            background: #dc3545;
        }

        /* ACTIONS */

        .inscriptions-actions-cell {
            white-space: nowrap;
        }

        .inscriptions-action-group {
            display: inline-flex;
            align-items: center;
            justify-content: flex-end;
            gap: 6px;
        }

        .inscriptions-action-group form {
            display: inline-flex;
            margin: 0;
        }

        .inscriptions-action-btn {
            width: 34px;
            height: 34px;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            border-radius: 9px;
            border: 1px solid transparent;
            text-decoration: none;
            font-size: .9rem;
            cursor: pointer;
            transition: all .18s ease;
        }

        .inscriptions-action-btn:hover {
            transform: translateY(-2px);
        }

        .inscriptions-action-btn.action-view {
            color: #1686a8;
            background: #e7f7fb;
            border-color: #d5f0f7;
        }

        .inscriptions-action-btn.action-view:hover {
            color: #fff;
            background: #1686a8;
        }

        .inscriptions-action-btn.action-edit {
            color: #2563eb;
            background: #eaf1ff;
            border-color: #dce8ff;
        }

        .inscriptions-action-btn.action-edit:hover {
            color: #fff;
            background: #2563eb;
        }

        .inscriptions-action-btn.action-delete {
            color: #dc3545;
            background: #fff0f1;
            border-color: #ffdcdf;
        }

        .inscriptions-action-btn.action-delete:hover {
            color: #fff;
            background: #dc3545;
        }

        /* ÉTAT VIDE */

        .inscriptions-empty-cell {
            padding: 55px 20px !important;
            text-align: center;
        }

        .inscriptions-empty-state {
            max-width: 380px;
            margin: 0 auto;
        }

        .inscriptions-empty-icon {
            width: 68px;
            height: 68px;
            display: flex;
            align-items: center;
            justify-content: center;
            margin: 0 auto 16px;
            border-radius: 20px;
            background: var(--ii-soft);
            color: #8b9bb3;
            font-size: 1.8rem;
        }

        .inscriptions-empty-state h3 {
            color: var(--ii-text);
            font-size: 1.05rem;
            font-weight: 800;
            margin-bottom: 7px;
        }

        .inscriptions-empty-state p {
            color: var(--ii-muted);
            font-size: .82rem;
            margin-bottom: 15px;
        }

        .inscriptions-empty-link {
            display: inline-flex;
            align-items: center;
            color: var(--ii-blue);
            font-size: .8rem;
            font-weight: 750;
            text-decoration: none;
        }

        .inscriptions-empty-link:hover {
            text-decoration: underline;
        }

        /* PAGINATION */

        .inscriptions-pagination {
            display: flex;
            align-items: center;
            justify-content: space-between;
            flex-wrap: wrap;
            gap: 12px;
            padding: 17px 24px;
            border-top: 1px solid var(--ii-border);
        }

        .inscriptions-pagination-info {
            color: var(--ii-muted);
            font-size: .77rem;
        }

        .inscriptions-pagination-info strong {
            color: var(--ii-text);
        }

        .inscriptions-pagination nav {
            margin: 0;
        }

        .inscriptions-pagination .pagination {
            margin: 0;
            gap: 4px;
        }

        .inscriptions-pagination .page-link {
            color: var(--ii-blue);
            border: 1px solid var(--ii-border);
            border-radius: 8px;
            font-size: .78rem;
            box-shadow: none;
        }

        .inscriptions-pagination .page-item.active .page-link {
            color: #fff;
            background: var(--ii-blue);
            border-color: var(--ii-blue);
        }

        .inscriptions-pagination .page-item.disabled .page-link {
            color: #a0aaba;
            background: var(--ii-soft);
        }

        /* =========================================================
               THÈME SOMBRE
            ========================================================= */

        html[data-app-theme="dark"] .inscriptions-index-page {
            --ii-text: #e7edf7;
            --ii-muted: #a1aec2;
            --ii-border: #2a3b54;
            --ii-card: #17263d;
            --ii-soft: #1d304b;
            --ii-blue-light: #203b64;
        }

        html[data-app-theme="dark"] .inscriptions-hero {
            background: linear-gradient(115deg, #101d32, #172d4d 60%, #1d416c);
        }

        html[data-app-theme="dark"] .inscriptions-overview-icon.icon-blue,
        html[data-app-theme="dark"] .inscriptions-heading-icon {
            color: #8eb5ff;
            background: #203b64;
        }

        html[data-app-theme="dark"] .inscriptions-overview-icon.icon-gold {
            color: #f2cc70;
            background: #493c24;
        }

        html[data-app-theme="dark"] .inscriptions-overview-icon.icon-green {
            color: #73d6a0;
            background: #1d4537;
        }

        html[data-app-theme="dark"] .inscriptions-overview-icon.icon-purple {
            color: #c1a7ff;
            background: #382d58;
        }

        html[data-app-theme="dark"] .inscriptions-filter-label {
            color: #a8c8ff;
            background: #203b64;
        }

        html[data-app-theme="dark"] .inscriptions-field .form-control,
        html[data-app-theme="dark"] .inscriptions-field .form-select {
            color: var(--ii-text);
            background-color: #122138;
            border-color: var(--ii-border);
        }

        html[data-app-theme="dark"] .inscriptions-field .form-control::placeholder {
            color: #8393aa;
        }

        html[data-app-theme="dark"] .inscriptions-field .form-select option {
            color: #e7edf7;
            background: #17263d;
        }

        html[data-app-theme="dark"] .inscriptions-btn-reset,
        html[data-app-theme="dark"] .inscriptions-class {
            color: #bdc9dc;
            background: #20324c;
            border-color: var(--ii-border);
        }

        html[data-app-theme="dark"] .type-new {
            color: #a8c8ff;
            background: #203b64;
        }

        html[data-app-theme="dark"] .type-renewal {
            color: #f2cc70;
            background: #493c24;
        }

        html[data-app-theme="dark"] .status-validated {
            color: #7ce0a7;
            background: #1b4536;
        }

        html[data-app-theme="dark"] .status-pending {
            color: #f2cc70;
            background: #493c24;
        }

        html[data-app-theme="dark"] .status-cancelled {
            color: #ff9ca5;
            background: #4a2935;
        }

        html[data-app-theme="dark"] .inscriptions-action-btn.action-view {
            color: #7bd6ee;
            background: #183c4c;
            border-color: #285366;
        }

        html[data-app-theme="dark"] .inscriptions-action-btn.action-edit {
            color: #9bbdff;
            background: #203b64;
            border-color: #304f7c;
        }

        html[data-app-theme="dark"] .inscriptions-action-btn.action-delete {
            color: #ff9ca5;
            background: #4a2935;
            border-color: #653542;
        }

        html[data-app-theme="dark"] .inscriptions-empty-icon {
            color: #a1aec2;
            background: #20324c;
        }

        html[data-app-theme="dark"] .inscriptions-pagination .page-link {
            color: #a8c8ff;
            background: #17263d;
            border-color: var(--ii-border);
        }

        html[data-app-theme="dark"] .inscriptions-pagination .page-item.active .page-link {
            color: #fff;
            background: var(--ii-blue);
            border-color: var(--ii-blue);
        }

        html[data-app-theme="dark"] .inscriptions-alert.alert-success {
            color: #7ce0a7;
            background: #1b4536;
        }

        html[data-app-theme="dark"] .inscriptions-alert.alert-danger {
            color: #ff9ca5;
            background: #4a2935;
        }

        /* =========================================================
               THÈME ULTRA PRO
            ========================================================= */

        html[data-app-theme="ultra-pro"] .inscriptions-index-page {
            --ii-navy: #07162d;
            --ii-blue: #3478f6;
            --ii-gold: #e8bd62;
        }

        html[data-app-theme="ultra-pro"] .inscriptions-hero {
            background: linear-gradient(115deg, #07162d 0%, #102d55 65%, #24558f 100%);
        }

        html[data-app-theme="ultra-pro"] .inscriptions-panel,
        html[data-app-theme="ultra-pro"] .inscriptions-overview-card {
            box-shadow: 0 7px 24px rgba(8, 26, 54, .075);
        }

        html[data-app-theme="ultra-pro"] .inscriptions-panel-heading {
            border-bottom-color: var(--ii-border);
        }

        /* =========================================================
               THÈME ÉMERAUDE
            ========================================================= */

        html[data-app-theme="emerald"] .inscriptions-index-page {
            --ii-blue: #0d936c;
            --ii-blue-light: #e4f7ef;
        }

        html[data-app-theme="emerald"] .inscriptions-hero {
            background: linear-gradient(115deg, #073c32 0%, #0b6650 60%, #15936d 100%);
        }

        html[data-app-theme="emerald"] .inscriptions-heading-icon,
        html[data-app-theme="emerald"] .inscriptions-filter-label {
            color: #0d936c;
            background: #e4f7ef;
        }

        html[data-app-theme="emerald"] .inscriptions-btn-search,
        html[data-app-theme="emerald"] .inscriptions-total-badge {
            background: linear-gradient(135deg, #0d936c, #087253);
        }

        html[data-app-theme="emerald"] .inscriptions-field .form-control:focus,
        html[data-app-theme="emerald"] .inscriptions-field .form-select:focus {
            border-color: #0d936c;
            box-shadow: 0 0 0 3px rgba(13, 147, 108, .12);
        }

        html[data-app-theme="emerald"] .inscriptions-field label i,
        html[data-app-theme="emerald"] .inscriptions-empty-link {
            color: #0d936c;
        }

        /* =========================================================
               THÈME CRÈME / PRESTIGE
            ========================================================= */

        html[data-app-theme="warm"] .inscriptions-index-page {
            --ii-text: #443626;
            --ii-muted: #8a7965;
            --ii-border: #e9ddc9;
            --ii-card: #fffdf8;
            --ii-soft: #f8f1e5;
            --ii-blue: #946a2c;
            --ii-blue-light: #f7edda;
        }

        html[data-app-theme="warm"] .inscriptions-hero {
            background: linear-gradient(115deg, #392b20 0%, #665037 58%, #947344 100%);
        }

        html[data-app-theme="warm"] .inscriptions-heading-icon,
        html[data-app-theme="warm"] .inscriptions-filter-label {
            color: #946a2c;
            background: #f7edda;
        }

        html[data-app-theme="warm"] .inscriptions-btn-search,
        html[data-app-theme="warm"] .inscriptions-total-badge {
            background: linear-gradient(135deg, #a77b3b, #805b27);
        }

        html[data-app-theme="warm"] .inscriptions-field .form-control:focus,
        html[data-app-theme="warm"] .inscriptions-field .form-select:focus {
            border-color: #a77b3b;
            box-shadow: 0 0 0 3px rgba(167, 123, 59, .12);
        }

        html[data-app-theme="warm"] .inscriptions-field label i,
        html[data-app-theme="warm"] .inscriptions-empty-link {
            color: #946a2c;
        }

        html[data-app-theme="warm"] .inscriptions-class {
            color: #6e512a;
            background: #f7edda;
            border-color: #e9ddc9;
        }

        html[data-app-theme="warm"] .type-new {
            color: #795b2e;
            background: #f7edda;
        }

        html[data-app-theme="warm"] .type-renewal {
            color: #805b27;
            background: #f1e2c7;
        }

        /* =========================================================
               RESPONSIVE
            ========================================================= */

        @media (max-width: 1200px) {
            .inscriptions-overview-grid {
                grid-template-columns: repeat(2, minmax(0, 1fr));
            }
        }

        @media (max-width: 1100px) {
            .inscriptions-filter-form {
                grid-template-columns: repeat(2, minmax(0, 1fr));
            }

            .inscriptions-field-search,
            .inscriptions-filter-actions {
                grid-column: span 2;
            }
        }

        @media (max-width: 768px) {
            .inscriptions-index-page {
                padding: 14px;
            }

            .inscriptions-hero {
                padding: 27px 23px;
                border-radius: 17px;
            }

            .inscriptions-hero-content {
                align-items: flex-start;
            }

            .inscriptions-hero-actions {
                width: 100%;
            }

            .inscriptions-hero-actions a {
                flex: 1;
            }

            .inscriptions-overview-grid {
                grid-template-columns: repeat(2, minmax(0, 1fr));
                gap: 10px;
            }

            .inscriptions-overview-card {
                min-height: 95px;
                padding: 14px 15px;
                gap: 10px;
            }

            .inscriptions-overview-icon {
                width: 42px;
                height: 42px;
                flex-basis: 42px;
                font-size: 1.1rem;
            }

            .inscriptions-overview-value {
                font-size: 1.3rem;
            }

            .inscriptions-overview-value.inscriptions-money {
                font-size: 1rem;
            }

            .inscriptions-overview-description {
                font-size: .66rem;
            }

            .inscriptions-panel-heading,
            .inscriptions-list-heading {
                padding: 18px;
            }

            .inscriptions-panel-body {
                padding: 18px;
            }

            .inscriptions-pagination {
                padding: 16px 18px;
            }
        }

        @media (max-width: 520px) {
            .inscriptions-index-page {
                padding: 10px;
            }

            .inscriptions-hero {
                padding: 23px 18px;
            }

            .inscriptions-hero-text h1 {
                font-size: 1.55rem;
            }

            .inscriptions-hero-text p {
                font-size: .82rem;
            }

            .inscriptions-hero-actions {
                flex-direction: column;
            }

            .inscriptions-hero-actions a {
                width: 100%;
            }

            .inscriptions-overview-grid {
                grid-template-columns: 1fr;
                gap: 10px;
            }

            .inscriptions-overview-card {
                min-height: 82px;
            }

            .inscriptions-filter-form {
                grid-template-columns: 1fr;
            }

            .inscriptions-field-search,
            .inscriptions-filter-actions {
                grid-column: span 1;
            }

            .inscriptions-filter-actions {
                flex-direction: column;
                align-items: stretch;
            }

            .inscriptions-btn-search,
            .inscriptions-btn-reset {
                width: 100%;
            }

            .inscriptions-panel-heading {
                align-items: flex-start;
            }

            .inscriptions-pagination {
                align-items: flex-start;
                flex-direction: column;
            }

            .inscriptions-pagination>div:last-child {
                max-width: 100%;
                overflow-x: auto;
            }
        }
    </style>
@endsection
