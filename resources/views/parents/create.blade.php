@extends('layouts.app')

@section('content')

    @php
        $peutCreer = auth()->user()->aPermission('parents.creer');
    @endphp

    <div class="container-fluid px-3 px-md-4 py-4 parent-form-page">

        {{-- BANDEAU PRINCIPAL --}}
        <div class="parent-create-hero">
            <div class="parent-create-hero-content">
                <div class="parent-create-hero-icon">
                    <i class="bi bi-person-plus-fill"></i>
                </div>

                <div class="parent-create-hero-text">
                    <div class="parent-create-eyebrow">
                        <span></span>
                        ESPACE ADMINISTRATION
                    </div>

                    <h1>Ajouter un parent</h1>

                    <p>
                        Enregistrez les coordonnées et associez les enfants du parent.
                    </p>
                </div>
            </div>

            <a href="{{ route('parents.index') }}" class="parent-create-back">
                <i class="bi bi-arrow-left"></i>
                <span>Retour à la liste</span>
            </a>
        </div>

        {{-- ERREURS DE VALIDATION --}}
        @if ($errors->any())
            <div class="alert alert-danger parent-error-alert">
                <div class="fw-bold mb-2">
                    <i class="bi bi-exclamation-triangle-fill me-2"></i>
                    Veuillez corriger les erreurs suivantes :
                </div>

                <ul class="mb-0">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <form action="{{ route('parents.store') }}" method="POST">
            @csrf

            {{-- INFORMATIONS PERSONNELLES --}}
            <div class="card form-card mb-4">

                <div class="card-header form-card-header">
                    <div class="section-heading">
                        <div class="section-icon">
                            <i class="bi bi-person-vcard-fill"></i>
                        </div>

                        <div>
                            <h5>Informations personnelles</h5>
                            <small>
                                Les champs marqués d'un astérisque sont obligatoires.
                            </small>
                        </div>
                    </div>
                </div>

                <div class="card-body form-card-body">
                    <div class="row g-4">

                        <div class="col-md-6">
                            <label for="nom" class="form-label">
                                Nom <span class="text-danger">*</span>
                            </label>

                            <input type="text" id="nom" name="nom"
                                class="form-control @error('nom') is-invalid @enderror" value="{{ old('nom') }}"
                                placeholder="Nom de famille" required maxlength="255">

                            @error('nom')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="col-md-6">
                            <label for="prenom" class="form-label">
                                Prénom <span class="text-danger">*</span>
                            </label>

                            <input type="text" id="prenom" name="prenom"
                                class="form-control @error('prenom') is-invalid @enderror" value="{{ old('prenom') }}"
                                placeholder="Prénom" required maxlength="255">

                            @error('prenom')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="col-md-6">
                            <label for="telephone" class="form-label">
                                <i class="bi bi-telephone me-1"></i>
                                Téléphone principal
                            </label>

                            <input type="tel" id="telephone" name="telephone"
                                class="form-control @error('telephone') is-invalid @enderror" value="{{ old('telephone') }}"
                                placeholder="Ex. : 034 00 000 00" maxlength="30">

                            @error('telephone')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="col-md-6">
                            <label for="telephone_secondaire" class="form-label">
                                <i class="bi bi-phone me-1"></i>
                                Téléphone secondaire
                            </label>

                            <input type="tel" id="telephone_secondaire" name="telephone_secondaire"
                                class="form-control @error('telephone_secondaire') is-invalid @enderror"
                                value="{{ old('telephone_secondaire') }}" placeholder="Numéro secondaire" maxlength="30">

                            @error('telephone_secondaire')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="col-md-6">
                            <label for="email" class="form-label">
                                <i class="bi bi-envelope me-1"></i>
                                Adresse e-mail
                            </label>

                            <input type="email" id="email" name="email"
                                class="form-control @error('email') is-invalid @enderror" value="{{ old('email') }}"
                                placeholder="exemple@email.com" maxlength="255">

                            @error('email')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="col-md-6">
                            <label for="profession" class="form-label">
                                <i class="bi bi-briefcase me-1"></i>
                                Profession
                            </label>

                            <input type="text" id="profession" name="profession"
                                class="form-control @error('profession') is-invalid @enderror"
                                value="{{ old('profession') }}" placeholder="Profession" maxlength="255">

                            @error('profession')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="col-12">
                            <label for="adresse" class="form-label">
                                <i class="bi bi-geo-alt me-1"></i>
                                Adresse
                            </label>

                            <textarea id="adresse" name="adresse" rows="3" class="form-control @error('adresse') is-invalid @enderror"
                                placeholder="Adresse complète..." maxlength="2000">{{ old('adresse') }}</textarea>

                            @error('adresse')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                    </div>
                </div>
            </div>

            {{-- ENFANTS ASSOCIÉS --}}
            <div class="card form-card mb-4">

                <div class="card-header form-card-header">
                    <div class="section-heading">
                        <div class="section-icon">
                            <i class="bi bi-people-fill"></i>
                        </div>

                        <div>
                            <h5>Enfants associés</h5>
                            <small>
                                Sélectionnez les élèves dont cette personne est le parent
                                ou le responsable légal.
                            </small>
                        </div>
                    </div>
                </div>

                <div class="card-body form-card-body">

                    <div class="association-info">
                        <i class="bi bi-info-circle-fill"></i>
                        <div>
                            <strong>Association des élèves</strong>
                            <p>
                                Vous pouvez associer plusieurs enfants à un même parent.
                                Cette association ne crée ni ne modifie les fiches des élèves.
                            </p>
                        </div>
                    </div>

                    <div class="search-eleve-wrapper mb-3">
                        <label for="rechercheEleve" class="form-label">
                            <i class="bi bi-search me-1"></i>
                            Rechercher un élève
                        </label>

                        <input type="search" id="rechercheEleve" class="form-control"
                            placeholder="Nom, prénom ou matricule...">
                    </div>

                    @if ($eleves->isEmpty())
                        <div class="empty-eleves">
                            <div class="empty-eleves-icon">
                                <i class="bi bi-mortarboard"></i>
                            </div>

                            <h6>Aucun élève disponible</h6>

                            <p class="mb-0">
                                Aucun élève enregistré pour le moment.
                            </p>
                        </div>
                    @else
                        <div class="table-responsive eleves-table-wrapper">
                            <table class="table align-middle mb-0" id="tableauEleves">

                                <thead>
                                    <tr>
                                        <th class="text-center">Associer</th>
                                        <th>Élève</th>
                                        <th>Matricule</th>
                                        <th>Lien de parenté</th>
                                        <th class="text-center">Responsable légal</th>
                                        <th class="text-center">Contact principal</th>
                                    </tr>
                                </thead>

                                <tbody>
                                    @foreach ($eleves as $eleve)
                                        <tr class="ligne-eleve">

                                            <td class="text-center">
                                                <input type="checkbox" class="checkbox-visible choix-eleve"
                                                    name="eleves[{{ $eleve->id }}][id]" value="{{ $eleve->id }}"
                                                    id="eleve_{{ $eleve->id }}"
                                                    aria-label="Associer {{ $eleve->nom }} {{ $eleve->prenom }}"
                                                    {{ old('eleves.' . $eleve->id . '.id') ? 'checked' : '' }}>
                                            </td>

                                            <td>
                                                <label for="eleve_{{ $eleve->id }}" class="nom-eleve">
                                                    <span class="eleve-avatar">
                                                        {{ strtoupper(substr($eleve->prenom ?? '', 0, 1)) }}{{ strtoupper(substr($eleve->nom ?? '', 0, 1)) }}
                                                    </span>

                                                    <span class="eleve-identite">
                                                        <strong>
                                                            {{ $eleve->nom }} {{ $eleve->prenom }}
                                                        </strong>
                                                        <small>Élève</small>
                                                    </span>
                                                </label>
                                            </td>

                                            <td>
                                                <span class="matricule-badge">
                                                    {{ $eleve->matricule ?: '—' }}
                                                </span>
                                            </td>

                                            <td>
                                                <select class="form-select lien-parente"
                                                    name="eleves[{{ $eleve->id }}][lien_parente]"
                                                    aria-label="Lien de parenté pour {{ $eleve->nom }}" disabled>

                                                    <option value="Père"
                                                        {{ old('eleves.' . $eleve->id . '.lien_parente', 'Autre') === 'Père' ? 'selected' : '' }}>
                                                        Père
                                                    </option>

                                                    <option value="Mère"
                                                        {{ old('eleves.' . $eleve->id . '.lien_parente', 'Autre') === 'Mère' ? 'selected' : '' }}>
                                                        Mère
                                                    </option>

                                                    <option value="Tuteur"
                                                        {{ old('eleves.' . $eleve->id . '.lien_parente', 'Autre') === 'Tuteur' ? 'selected' : '' }}>
                                                        Tuteur
                                                    </option>

                                                    <option value="Autre"
                                                        {{ old('eleves.' . $eleve->id . '.lien_parente', 'Autre') === 'Autre' ? 'selected' : '' }}>
                                                        Autre
                                                    </option>
                                                </select>
                                            </td>

                                            <td class="text-center">
                                                <input type="checkbox" class="checkbox-visible responsable-legal"
                                                    name="eleves[{{ $eleve->id }}][responsable_legal]" value="1"
                                                    aria-label="Responsable légal pour {{ $eleve->nom }}" disabled
                                                    {{ old('eleves.' . $eleve->id . '.responsable_legal') ? 'checked' : '' }}>
                                            </td>

                                            <td class="text-center">
                                                <input type="checkbox" class="checkbox-visible contact-principal"
                                                    name="eleves[{{ $eleve->id }}][contact_principal]" value="1"
                                                    aria-label="Contact principal pour {{ $eleve->nom }}" disabled
                                                    {{ old('eleves.' . $eleve->id . '.contact_principal') ? 'checked' : '' }}>
                                            </td>

                                        </tr>
                                    @endforeach
                                </tbody>

                            </table>
                        </div>

                        <div id="aucunEleveTrouve" class="empty-search-result d-none">
                            <i class="bi bi-search"></i>
                            <span>Aucun élève ne correspond à votre recherche.</span>
                        </div>
                    @endif

                </div>
            </div>

            {{-- BOUTONS D'ACTION --}}
            <div class="form-actions mb-4">

                <a href="{{ route('parents.index') }}" class="btn-cancel">
                    <i class="bi bi-x-circle me-1"></i>
                    Annuler
                </a>

                @if ($peutCreer)
                    <button type="submit" class="btn-save-parent">
                        <i class="bi bi-check-circle-fill me-2"></i>
                        Enregistrer le parent
                    </button>
                @endif

            </div>

        </form>
    </div>

    <style>
        /* =========================================
               VARIABLES ET STRUCTURE GÉNÉRALE
            ========================================= */

        .parent-form-page {
            --parent-primary: #102a43;
            --parent-accent: #ffc928;
            --parent-card: #ffffff;
            --parent-text: #243447;
            --parent-muted: #718096;
            --parent-border: #e2e8f0;
            --parent-soft: #f5f8fc;
            color: var(--parent-text);
        }

        .parent-form-page .form-card {
            background: var(--parent-card);
            border: 1px solid var(--parent-border);
            border-radius: 17px;
            overflow: hidden;
            box-shadow: 0 5px 18px rgba(15, 35, 60, .055);
        }

        .parent-form-page .form-card-header {
            padding: 22px 25px;
            background: var(--parent-card);
            border-bottom: 1px solid var(--parent-border);
        }

        .parent-form-page .form-card-body {
            padding: 26px;
        }

        .parent-form-page .section-heading {
            display: flex;
            align-items: center;
            gap: 15px;
        }

        .parent-form-page .section-icon {
            width: 45px;
            height: 45px;
            flex: 0 0 45px;
            display: grid;
            place-items: center;
            border-radius: 13px;
            background: rgba(37, 99, 235, .09);
            color: #2563eb;
            font-size: 20px;
        }

        .parent-form-page .section-heading h5 {
            margin: 0 0 4px;
            color: var(--parent-text);
            font-size: 16px;
            font-weight: 800;
        }

        .parent-form-page .section-heading small {
            color: var(--parent-muted);
            font-size: 12px;
        }

        /* =========================================
               BANDEAU PREMIUM
            ========================================= */

        .parent-form-page .parent-create-hero {
            position: relative;
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 24px;
            padding: 30px 34px;
            margin-bottom: 28px;
            overflow: hidden;
            border-radius: 22px;
            color: #fff;
            background: linear-gradient(120deg, #0b1933 0%, #142d52 60%, #1d416d 100%);
            box-shadow: 0 12px 30px rgba(8, 25, 51, .18);
        }

        .parent-form-page .parent-create-hero::before {
            content: "";
            position: absolute;
            width: 260px;
            height: 260px;
            right: 12%;
            top: -155px;
            border: 1px solid rgba(255, 255, 255, .10);
            border-radius: 50%;
            box-shadow:
                0 0 0 28px rgba(255, 255, 255, .025),
                0 0 0 58px rgba(255, 255, 255, .02);
            pointer-events: none;
        }

        .parent-form-page .parent-create-hero-content {
            position: relative;
            z-index: 1;
            display: flex;
            align-items: center;
            gap: 20px;
        }

        .parent-form-page .parent-create-hero-icon {
            width: 66px;
            height: 66px;
            flex: 0 0 66px;
            display: grid;
            place-items: center;
            border: 1px solid rgba(255, 201, 40, .4);
            border-radius: 19px;
            color: #ffd45c;
            background: rgba(255, 255, 255, .09);
            font-size: 29px;
        }

        .parent-form-page .parent-create-eyebrow {
            display: flex;
            align-items: center;
            gap: 9px;
            margin-bottom: 7px;
            color: #f2cc70;
            font-size: 10px;
            font-weight: 800;
            letter-spacing: 1.8px;
        }

        .parent-form-page .parent-create-eyebrow span {
            width: 7px;
            height: 7px;
            border-radius: 50%;
            background: #ffc928;
            box-shadow: 0 0 10px rgba(255, 201, 40, .7);
        }

        .parent-form-page .parent-create-hero h1 {
            margin: 0;
            color: #fff;
            font-size: clamp(23px, 3vw, 30px);
            font-weight: 800;
            letter-spacing: -.6px;
        }

        .parent-form-page .parent-create-hero p {
            margin: 7px 0 0;
            color: rgba(255, 255, 255, .75);
            font-size: 13px;
        }

        .parent-form-page .parent-create-back {
            position: relative;
            z-index: 1;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 9px;
            padding: 12px 18px;
            border: 1px solid rgba(255, 255, 255, .3);
            border-radius: 12px;
            color: #fff;
            background: rgba(255, 255, 255, .09);
            font-size: 13px;
            font-weight: 700;
            text-decoration: none;
            white-space: nowrap;
            transition: all .2s ease;
        }

        .parent-form-page .parent-create-back:hover {
            color: #17243b;
            background: #ffc928;
            border-color: #ffc928;
            transform: translateY(-2px);
        }

        /* =========================================
               CHAMPS DU FORMULAIRE
            ========================================= */

        .parent-form-page .form-label {
            display: block;
            margin-bottom: 8px;
            color: var(--parent-text);
            font-size: 13px;
            font-weight: 700;
        }

        .parent-form-page .form-control,
        .parent-form-page .form-select {
            min-height: 44px;
            padding: 10px 13px;
            border: 1px solid var(--parent-border);
            border-radius: 10px;
            color: var(--parent-text);
            background-color: var(--parent-card);
            font-size: 13px;
            transition: border-color .2s, box-shadow .2s;
        }

        .parent-form-page textarea.form-control {
            min-height: 95px;
            resize: vertical;
        }

        .parent-form-page .form-control::placeholder {
            color: var(--parent-muted);
            opacity: .75;
        }

        .parent-form-page .form-control:focus,
        .parent-form-page .form-select:focus {
            color: var(--parent-text);
            background-color: var(--parent-card);
            border-color: #527ba5;
            box-shadow: 0 0 0 .2rem rgba(37, 99, 235, .12);
        }

        /* =========================================
               INFORMATION ASSOCIATION
            ========================================= */

        .parent-form-page .association-info {
            display: flex;
            align-items: flex-start;
            gap: 13px;
            padding: 16px 18px;
            margin-bottom: 23px;
            border: 1px solid rgba(37, 99, 235, .15);
            border-radius: 12px;
            background: rgba(37, 99, 235, .055);
            color: var(--parent-text);
        }

        .parent-form-page .association-info>i {
            margin-top: 2px;
            color: #2563eb;
            font-size: 19px;
        }

        .parent-form-page .association-info strong {
            display: block;
            margin-bottom: 3px;
            font-size: 13px;
        }

        .parent-form-page .association-info p {
            margin: 0;
            color: var(--parent-muted);
            font-size: 12px;
            line-height: 1.6;
        }

        .parent-form-page .search-eleve-wrapper {
            max-width: 480px;
        }

        /* =========================================
               TABLEAU DES ÉLÈVES
            ========================================= */

        .parent-form-page .eleves-table-wrapper {
            border: 1px solid var(--parent-border);
            border-radius: 12px;
        }

        .parent-form-page #tableauEleves {
            color: var(--parent-text);
            border-collapse: separate;
            border-spacing: 0;
        }

        .parent-form-page #tableauEleves thead th {
            padding: 15px 13px;
            background: var(--parent-soft);
            color: var(--parent-muted);
            border-bottom: 1px solid var(--parent-border);
            font-size: 10px;
            font-weight: 800;
            letter-spacing: .55px;
            text-transform: uppercase;
            white-space: nowrap;
        }

        .parent-form-page #tableauEleves tbody td {
            padding: 13px;
            color: var(--parent-text);
            background: var(--parent-card);
            border-bottom: 1px solid var(--parent-border);
            vertical-align: middle;
            font-size: 12px;
        }

        .parent-form-page #tableauEleves tbody tr:last-child td {
            border-bottom: 0;
        }

        .parent-form-page .ligne-eleve {
            transition: background-color .15s ease;
        }

        .parent-form-page .ligne-eleve:hover td {
            background: var(--parent-soft);
        }

        .parent-form-page .ligne-eleve.eleve-selectionne td,
        .parent-form-page .ligne-eleve:has(.choix-eleve:checked) td {
            background: rgba(37, 99, 235, .07);
        }

        .parent-form-page .nom-eleve {
            display: inline-flex;
            align-items: center;
            gap: 10px;
            margin: 0;
            cursor: pointer;
        }

        .parent-form-page .eleve-avatar {
            width: 36px;
            height: 36px;
            flex: 0 0 36px;
            display: grid;
            place-items: center;
            border-radius: 11px;
            color: #24558a;
            background: #e8f1fc;
            font-size: 12px;
            font-weight: 800;
        }

        .parent-form-page .eleve-identite {
            display: flex;
            flex-direction: column;
            gap: 3px;
        }

        .parent-form-page .eleve-identite strong {
            color: var(--parent-text);
            font-size: 12px;
            font-weight: 700;
        }

        .parent-form-page .eleve-identite small {
            color: var(--parent-muted);
            font-size: 10px;
        }

        .parent-form-page .matricule-badge {
            display: inline-block;
            padding: 5px 9px;
            border-radius: 7px;
            color: var(--parent-muted);
            background: var(--parent-soft);
            font-size: 11px;
            font-weight: 700;
        }

        .parent-form-page #tableauEleves .form-select {
            min-width: 115px;
            min-height: 37px;
            padding: 7px 28px 7px 10px;
            font-size: 12px;
        }

        /* =========================================
               CASES À COCHER
            ========================================= */

        .parent-form-page #tableauEleves input.checkbox-visible {
            appearance: none;
            -webkit-appearance: none;
            display: inline-grid;
            place-content: center;
            width: 23px;
            height: 23px;
            min-width: 23px;
            margin: 0;
            background-color: var(--parent-card);
            border: 2px solid #8292a5;
            border-radius: 6px;
            cursor: pointer;
            vertical-align: middle;
            transition: background-color .15s ease,
                border-color .15s ease,
                box-shadow .15s ease;
        }

        .parent-form-page #tableauEleves input.checkbox-visible:checked {
            background-color: #174a78;
            border-color: #174a78;
        }

        .parent-form-page #tableauEleves input.checkbox-visible:checked::after {
            content: "";
            width: 6px;
            height: 11px;
            border: solid #fff;
            border-width: 0 2.5px 2.5px 0;
            transform: rotate(45deg);
            margin-top: -3px;
        }

        .parent-form-page #tableauEleves input.checkbox-visible:focus-visible {
            outline: 3px solid rgba(23, 74, 120, .25);
            outline-offset: 3px;
        }

        .parent-form-page #tableauEleves input.checkbox-visible:disabled {
            background-color: #e8edf2;
            border-color: #b9c4d0;
            cursor: not-allowed;
            opacity: .8;
        }

        /* =========================================
               ÉTATS VIDES
            ========================================= */

        .parent-form-page .empty-eleves {
            padding: 45px 20px;
            text-align: center;
            border: 1px dashed var(--parent-border);
            border-radius: 13px;
            background: var(--parent-soft);
        }

        .parent-form-page .empty-eleves-icon {
            width: 62px;
            height: 62px;
            display: grid;
            place-items: center;
            margin: 0 auto 15px;
            border-radius: 18px;
            color: var(--parent-muted);
            background: var(--parent-card);
            font-size: 28px;
        }

        .parent-form-page .empty-eleves h6 {
            color: var(--parent-text);
            font-weight: 800;
        }

        .parent-form-page .empty-eleves p {
            color: var(--parent-muted);
            font-size: 13px;
        }

        .parent-form-page .empty-search-result {
            padding: 22px;
            margin-top: 12px;
            border-radius: 10px;
            color: var(--parent-muted);
            background: var(--parent-soft);
            text-align: center;
            font-size: 13px;
        }

        .parent-form-page .empty-search-result i {
            margin-right: 7px;
        }

        /* =========================================
               ALERTES
            ========================================= */

        .parent-form-page .parent-error-alert {
            border-radius: 12px;
        }

        /* =========================================
               BOUTONS DE FIN DE FORMULAIRE
            ========================================= */

        .parent-form-page .form-actions {
            display: flex;
            justify-content: flex-end;
            align-items: center;
            gap: 10px;
            flex-wrap: wrap;
        }

        .parent-form-page .btn-cancel,
        .parent-form-page .btn-save-parent {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            min-height: 44px;
            padding: 11px 20px;
            border-radius: 10px;
            font-size: 13px;
            font-weight: 700;
            text-decoration: none;
            transition: all .2s ease;
        }

        .parent-form-page .btn-cancel {
            color: var(--parent-text);
            background: var(--parent-card);
            border: 1px solid var(--parent-border);
        }

        .parent-form-page .btn-cancel:hover {
            background: var(--parent-soft);
            transform: translateY(-1px);
        }

        .parent-form-page .btn-save-parent {
            color: #17243b;
            background: linear-gradient(135deg, #ffdc78, #ffc928);
            border: 1px solid #ffc928;
            box-shadow: 0 4px 12px rgba(190, 142, 20, .17);
            cursor: pointer;
        }

        .parent-form-page .btn-save-parent:hover {
            color: #17243b;
            transform: translateY(-2px);
            box-shadow: 0 7px 17px rgba(190, 142, 20, .25);
        }

        /* =========================================
               THÈME SOMBRE
            ========================================= */

        html[data-app-theme="dark"] .parent-form-page {
            --parent-card: #172235;
            --parent-text: #e6edf7;
            --parent-muted: #a5b2c5;
            --parent-border: #304057;
            --parent-soft: #202e43;
        }

        html[data-app-theme="dark"] .parent-form-page .parent-create-hero {
            background: linear-gradient(120deg, #080f1e, #101f38 65%, #172d4c);
            border: 1px solid rgba(255, 255, 255, .08);
        }

        html[data-app-theme="dark"] .parent-form-page .section-icon {
            background: rgba(96, 165, 250, .13);
            color: #8bbcff;
        }

        html[data-app-theme="dark"] .parent-form-page .association-info {
            background: rgba(59, 130, 246, .10);
            border-color: rgba(96, 165, 250, .20);
        }

        html[data-app-theme="dark"] .parent-form-page .association-info>i {
            color: #8bbcff;
        }

        html[data-app-theme="dark"] .parent-form-page .eleve-avatar {
            color: #b8d8ff;
            background: #263d5b;
        }

        html[data-app-theme="dark"] .parent-form-page #tableauEleves thead th {
            background: #202e43;
            color: #b8c5d8;
            border-color: #304057;
        }

        html[data-app-theme="dark"] .parent-form-page #tableauEleves tbody td {
            background: #172235;
            color: #e6edf7;
            border-color: #304057;
        }

        html[data-app-theme="dark"] .parent-form-page .ligne-eleve:hover td {
            background: #202e43;
        }

        html[data-app-theme="dark"] .parent-form-page .ligne-eleve.eleve-selectionne td,
        html[data-app-theme="dark"] .parent-form-page .ligne-eleve:has(.choix-eleve:checked) td {
            background: #243a56;
        }

        html[data-app-theme="dark"] .parent-form-page .matricule-badge {
            background: #26364d;
        }

        html[data-app-theme="dark"] .parent-form-page #tableauEleves input.checkbox-visible:disabled {
            background: #354258;
            border-color: #56657b;
        }

        /* =========================================
               THÈME ULTRA PRO
            ========================================= */

        html[data-app-theme="ultra-pro"] .parent-form-page {
            --parent-card: #111e30;
            --parent-text: #edf3fc;
            --parent-muted: #a8b8cc;
            --parent-border: #2b4059;
            --parent-soft: #1b2c43;
        }

        html[data-app-theme="ultra-pro"] .parent-form-page .parent-create-hero {
            background: linear-gradient(120deg, #071426, #102b4b 65%, #17436c);
        }

        html[data-app-theme="ultra-pro"] .parent-form-page .section-icon {
            color: #8fc2ff;
            background: rgba(96, 165, 250, .13);
        }

        html[data-app-theme="ultra-pro"] .parent-form-page .association-info {
            background: rgba(59, 130, 246, .10);
            border-color: #29496b;
        }

        html[data-app-theme="ultra-pro"] .parent-form-page #tableauEleves thead th {
            background: #1b2c43;
            color: #b7c9df;
        }

        html[data-app-theme="ultra-pro"] .parent-form-page #tableauEleves tbody td {
            background: #111e30;
            color: #edf3fc;
            border-color: #2b4059;
        }

        html[data-app-theme="ultra-pro"] .parent-form-page .ligne-eleve:hover td {
            background: #1b2c43;
        }

        html[data-app-theme="ultra-pro"] .parent-form-page .ligne-eleve.eleve-selectionne td,
        html[data-app-theme="ultra-pro"] .parent-form-page .ligne-eleve:has(.choix-eleve:checked) td {
            background: #213b5b;
        }

        html[data-app-theme="ultra-pro"] .parent-form-page .eleve-avatar {
            color: #b8d8ff;
            background: #263d5b;
        }

        /* =========================================
               THÈME ÉMERAUDE
            ========================================= */

        html[data-app-theme="emerald"] .parent-form-page {
            --parent-card: #f5fffb;
            --parent-text: #123d35;
            --parent-muted: #64877e;
            --parent-border: #cce8dd;
            --parent-soft: #eaf8f1;
        }

        html[data-app-theme="emerald"] .parent-form-page .parent-create-hero {
            background: linear-gradient(120deg, #063b35, #075b50 65%, #087466);
        }

        html[data-app-theme="emerald"] .parent-form-page .section-icon {
            color: #087b62;
            background: #d9f4e9;
        }

        html[data-app-theme="emerald"] .parent-form-page .association-info {
            background: #e5f8ef;
            border-color: #c5ead8;
        }

        html[data-app-theme="emerald"] .parent-form-page .association-info>i {
            color: #07815f;
        }

        html[data-app-theme="emerald"] .parent-form-page #tableauEleves thead th {
            background: #eaf8f1;
            color: #52786b;
        }

        html[data-app-theme="emerald"] .parent-form-page #tableauEleves tbody td {
            background: #f5fffb;
            color: #123d35;
            border-color: #cce8dd;
        }

        html[data-app-theme="emerald"] .parent-form-page .ligne-eleve:hover td {
            background: #eaf8f1;
        }

        html[data-app-theme="emerald"] .parent-form-page .ligne-eleve.eleve-selectionne td,
        html[data-app-theme="emerald"] .parent-form-page .ligne-eleve:has(.choix-eleve:checked) td {
            background: #dff5e9;
        }

        html[data-app-theme="emerald"] .parent-form-page .eleve-avatar {
            color: #087b62;
            background: #d9f4e9;
        }

        /* =========================================
               THÈME CRÈME PRESTIGE
            ========================================= */

        html[data-app-theme="warm"] .parent-form-page {
            --parent-card: #fffaf1;
            --parent-text: #493a29;
            --parent-muted: #8a7861;
            --parent-border: #e9dcc5;
            --parent-soft: #f7efe2;
        }

        html[data-app-theme="warm"] .parent-form-page .parent-create-hero {
            background: linear-gradient(120deg, #46351f, #69502e 65%, #82643b);
        }

        html[data-app-theme="warm"] .parent-form-page .section-icon {
            color: #8b632a;
            background: #f6ead2;
        }

        html[data-app-theme="warm"] .parent-form-page .association-info {
            background: #f8f0e1;
            border-color: #ead9b8;
        }

        html[data-app-theme="warm"] .parent-form-page .association-info>i {
            color: #96703b;
        }

        html[data-app-theme="warm"] .parent-form-page #tableauEleves thead th {
            background: #f7efe2;
            color: #806e55;
        }

        html[data-app-theme="warm"] .parent-form-page #tableauEleves tbody td {
            background: #fffaf1;
            color: #493a29;
            border-color: #e9dcc5;
        }

        html[data-app-theme="warm"] .parent-form-page .ligne-eleve:hover td {
            background: #f7efe2;
        }

        html[data-app-theme="warm"] .parent-form-page .ligne-eleve.eleve-selectionne td,
        html[data-app-theme="warm"] .parent-form-page .ligne-eleve:has(.choix-eleve:checked) td {
            background: #f2e5cc;
        }

        html[data-app-theme="warm"] .parent-form-page .eleve-avatar {
            color: #805b29;
            background: #f4e7cf;
        }

        /* =========================================
               RESPONSIVE
            ========================================= */

        @media (max-width: 768px) {
            .parent-form-page .form-card-header {
                padding: 18px;
            }

            .parent-form-page .form-card-body {
                padding: 19px;
            }

            .parent-form-page .eleves-table-wrapper {
                overflow-x: auto;
            }
        }

        @media (max-width: 650px) {
            .parent-form-page .parent-create-hero {
                align-items: flex-start;
                flex-direction: column;
                padding: 24px 21px;
            }

            .parent-form-page .parent-create-hero-content {
                align-items: flex-start;
                gap: 14px;
            }

            .parent-form-page .parent-create-hero-icon {
                width: 52px;
                height: 52px;
                flex-basis: 52px;
                border-radius: 15px;
                font-size: 23px;
            }

            .parent-form-page .parent-create-back {
                width: 100%;
            }

            .parent-form-page .form-actions {
                flex-direction: column-reverse;
                align-items: stretch;
            }

            .parent-form-page .btn-cancel,
            .parent-form-page .btn-save-parent {
                width: 100%;
            }
        }
    </style>

    <script>
        document.addEventListener('DOMContentLoaded', function() {

            const lignes = document.querySelectorAll('.ligne-eleve');
            const recherche = document.getElementById('rechercheEleve');
            const aucunTrouve = document.getElementById('aucunEleveTrouve');

            // Active ou désactive les options d'un élève
            function actualiserLigne(ligne) {
                const choix = ligne.querySelector('.choix-eleve');

                if (!choix) return;

                const controles = ligne.querySelectorAll(
                    '.lien-parente, .responsable-legal, .contact-principal'
                );

                controles.forEach(function(controle) {
                    controle.disabled = !choix.checked;
                });

                ligne.classList.toggle('eleve-selectionne', choix.checked);
            }

            // Initialisation des lignes
            lignes.forEach(function(ligne) {
                const choix = ligne.querySelector('.choix-eleve');

                actualiserLigne(ligne);

                choix.addEventListener('change', function() {
                    actualiserLigne(ligne);
                });
            });

            // Recherche par nom, prénom ou matricule
            if (recherche) {
                recherche.addEventListener('input', function() {
                    const terme = this.value
                        .toLocaleLowerCase('fr')
                        .trim();

                    let nombreVisible = 0;

                    lignes.forEach(function(ligne) {
                        const texte = ligne.textContent
                            .toLocaleLowerCase('fr');

                        const correspond = texte.includes(terme);

                        ligne.style.display = correspond ? '' : 'none';

                        if (correspond) {
                            nombreVisible++;
                        }
                    });

                    if (aucunTrouve) {
                        aucunTrouve.classList.toggle(
                            'd-none',
                            nombreVisible !== 0
                        );
                    }
                });
            }
        });
    </script>

@endsection
