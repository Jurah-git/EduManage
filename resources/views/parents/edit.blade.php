@extends('layouts.app')

@section('content')
    @php
        $peutModifier = auth()->user()->aPermission('parents.modifier');
        $nombreEnfants = $parent->eleves->count();
    @endphp

    <div class="container-fluid px-3 px-md-4 py-4 parent-edit-page">

        {{-- Bandeau principal --}}
        <div class="parent-edit-hero mb-4">
            <div class="parent-edit-hero-content">
                <div class="parent-edit-eyebrow">
                    <i class="bi bi-people-fill"></i>
                    GESTION DES PARENTS
                </div>

                <h2>
                    <i class="bi bi-pencil-square me-2"></i>
                    Modifier un parent
                </h2>

                <p>
                    Modifiez les coordonnées et les enfants associés à ce parent.
                </p>

                <div class="parent-edit-reference">
                    <i class="bi bi-person-badge me-1"></i>
                    Fiche parent #{{ $parent->id }}
                    <span class="mx-2">•</span>
                    {{ $parent->nom }} {{ $parent->prenom }}
                </div>
            </div>

            <div class="parent-edit-hero-actions">
                <a href="{{ route('parents.index') }}" class="btn btn-hero-back">
                    <i class="bi bi-arrow-left me-2"></i>
                    Retour à la liste
                </a>
            </div>

            <div class="parent-edit-hero-decoration">
                <i class="bi bi-person-lines-fill"></i>
            </div>
        </div>

        {{-- Erreurs de validation --}}
        @if ($errors->any())
            <div class="alert alert-danger border-0 shadow-sm parent-edit-alert">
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

        <form action="{{ route('parents.update', $parent) }}" method="POST" id="formModifierParent">
            @csrf
            @method('PUT')

            {{-- Informations personnelles --}}
            <div class="card form-card mb-4">

                <div class="form-card-header">
                    <div class="section-icon">
                        <i class="bi bi-person-vcard-fill"></i>
                    </div>

                    <div>
                        <h5>Informations du parent</h5>
                        <p>Coordonnées et informations personnelles du responsable.</p>
                    </div>

                    <span class="section-number">01</span>
                </div>

                <div class="card-body p-4">
                    <div class="row g-3">

                        <div class="col-md-6">
                            <label for="nom" class="form-label">
                                Nom <span class="text-danger">*</span>
                            </label>
                            <input type="text" id="nom" name="nom"
                                class="form-control @error('nom') is-invalid @enderror"
                                value="{{ old('nom', $parent->nom) }}" maxlength="255" required>
                            @error('nom')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="col-md-6">
                            <label for="prenom" class="form-label">
                                Prénom <span class="text-danger">*</span>
                            </label>
                            <input type="text" id="prenom" name="prenom"
                                class="form-control @error('prenom') is-invalid @enderror"
                                value="{{ old('prenom', $parent->prenom) }}" maxlength="255" required>
                            @error('prenom')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="col-md-6">
                            <label for="telephone" class="form-label">
                                <i class="bi bi-telephone me-1"></i>
                                Téléphone principal
                            </label>
                            <input type="text" id="telephone" name="telephone"
                                class="form-control @error('telephone') is-invalid @enderror"
                                value="{{ old('telephone', $parent->telephone) }}" maxlength="30"
                                placeholder="Ex. : 034 00 000 00">
                            @error('telephone')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="col-md-6">
                            <label for="telephone_secondaire" class="form-label">
                                <i class="bi bi-telephone-plus me-1"></i>
                                Téléphone secondaire
                            </label>
                            <input type="text" id="telephone_secondaire" name="telephone_secondaire"
                                class="form-control @error('telephone_secondaire') is-invalid @enderror"
                                value="{{ old('telephone_secondaire', $parent->telephone_secondaire) }}" maxlength="30"
                                placeholder="Numéro secondaire">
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
                                class="form-control @error('email') is-invalid @enderror"
                                value="{{ old('email', $parent->email) }}" maxlength="255" placeholder="exemple@email.com">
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
                                value="{{ old('profession', $parent->profession) }}" maxlength="255"
                                placeholder="Profession du parent">
                            @error('profession')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="col-12">
                            <label for="adresse" class="form-label">
                                <i class="bi bi-geo-alt me-1"></i>
                                Adresse complète
                            </label>
                            <textarea id="adresse" name="adresse" class="form-control @error('adresse') is-invalid @enderror" rows="3"
                                maxlength="2000" placeholder="Saisissez l'adresse du parent...">{{ old('adresse', $parent->adresse) }}</textarea>
                            @error('adresse')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                    </div>
                </div>
            </div>

            {{-- Association des élèves --}}
            <div class="card form-card mb-4">

                <div class="form-card-header">
                    <div class="section-icon section-icon-green">
                        <i class="bi bi-mortarboard-fill"></i>
                    </div>

                    <div>
                        <h5>Enfants associés</h5>
                        <p>Gérez les élèves liés à ce parent et leurs responsabilités.</p>
                    </div>

                    <div class="ms-auto">
                        <span class="children-count" id="compteurEleves">
                            {{ $nombreEnfants }} enfant(s)
                        </span>
                    </div>
                </div>

                <div class="card-body p-4">

                    <div class="student-search mb-3">
                        <i class="bi bi-search"></i>
                        <input type="search" id="rechercheEleve" class="form-control"
                            placeholder="Rechercher un élève par nom ou matricule...">
                    </div>

                    @if ($eleves->isEmpty())
                        <div class="alert alert-warning mb-0">
                            <i class="bi bi-info-circle me-2"></i>
                            Aucun élève n'est encore enregistré dans le système.
                        </div>
                    @else
                        <div class="student-list">

                            @foreach ($eleves as $eleve)
                                @php
                                    $ancienneAssociation = $parent->eleves->firstWhere('id', $eleve->id);
                                    $cleEleve = 'eleves.' . $eleve->id;

                                    $ancienneSelection = old($cleEleve . '.id');

                                    $selectionne = session()->hasOldInput('eleves')
                                        ? (string) $ancienneSelection === (string) $eleve->id
                                        : $ancienneAssociation !== null;

                                    $lienParente = old(
                                        $cleEleve . '.lien_parente',
                                        $ancienneAssociation?->pivot?->lien_parente ?? 'Autre',
                                    );

                                    $responsableLegal = session()->hasOldInput('eleves')
                                        ? old($cleEleve . '.responsable_legal') == '1'
                                        : (bool) ($ancienneAssociation?->pivot?->responsable_legal ?? true);

                                    $contactPrincipal = session()->hasOldInput('eleves')
                                        ? old($cleEleve . '.contact_principal') == '1'
                                        : (bool) ($ancienneAssociation?->pivot?->contact_principal ?? false);
                                @endphp

                                <div class="student-edit-item {{ $selectionne ? 'student-selected' : '' }}"
                                    data-eleve-search="{{ strtolower($eleve->nom . ' ' . $eleve->prenom . ' ' . ($eleve->matricule ?? '')) }}">

                                    <div class="student-main">

                                        <div class="student-icon">
                                            <i class="bi bi-person-fill"></i>
                                        </div>

                                        <div class="flex-grow-1 min-w-0">

                                            <div class="form-check student-check">
                                                <input type="checkbox" class="form-check-input eleve-checkbox"
                                                    id="eleve_{{ $eleve->id }}"
                                                    name="eleves[{{ $eleve->id }}][id]" value="{{ $eleve->id }}"
                                                    {{ $selectionne ? 'checked' : '' }}>

                                                <label class="form-check-label fw-semibold"
                                                    for="eleve_{{ $eleve->id }}">
                                                    {{ $eleve->nom }} {{ $eleve->prenom }}
                                                </label>
                                            </div>

                                            <div class="student-matricule">
                                                <i class="bi bi-card-text me-1"></i>
                                                Matricule :
                                                <strong>{{ $eleve->matricule ?: 'Non renseigné' }}</strong>
                                            </div>
                                        </div>

                                        <div class="student-status">
                                            <span class="status-selected">
                                                <i class="bi bi-check-circle-fill me-1"></i>
                                                Associé
                                            </span>
                                        </div>

                                    </div>

                                    <div class="row g-3 eleve-details {{ $selectionne ? '' : 'details-disabled' }}"
                                        data-eleve-id="{{ $eleve->id }}">

                                        <div class="col-md-4">
                                            <label for="lien_{{ $eleve->id }}" class="form-label small">
                                                Lien de parenté
                                            </label>

                                            <select id="lien_{{ $eleve->id }}"
                                                name="eleves[{{ $eleve->id }}][lien_parente]"
                                                class="form-select form-select-sm lien-parente"
                                                {{ $selectionne ? '' : 'disabled' }}>
                                                <option value="Père" {{ $lienParente === 'Père' ? 'selected' : '' }}>
                                                    Père</option>
                                                <option value="Mère" {{ $lienParente === 'Mère' ? 'selected' : '' }}>
                                                    Mère</option>
                                                <option value="Tuteur" {{ $lienParente === 'Tuteur' ? 'selected' : '' }}>
                                                    Tuteur</option>
                                                <option value="Autre" {{ $lienParente === 'Autre' ? 'selected' : '' }}>
                                                    Autre</option>
                                            </select>
                                        </div>

                                        <div class="col-md-4 d-flex align-items-end">
                                            <div class="form-check option-check mb-2">
                                                <input type="checkbox" class="form-check-input option-eleve"
                                                    id="responsable_{{ $eleve->id }}"
                                                    name="eleves[{{ $eleve->id }}][responsable_legal]" value="1"
                                                    {{ $responsableLegal ? 'checked' : '' }}
                                                    {{ $selectionne ? '' : 'disabled' }}>

                                                <label class="form-check-label small"
                                                    for="responsable_{{ $eleve->id }}">
                                                    Responsable légal
                                                </label>
                                            </div>
                                        </div>

                                        <div class="col-md-4 d-flex align-items-end">
                                            <div class="form-check option-check mb-2">
                                                <input type="checkbox" class="form-check-input option-eleve"
                                                    id="contact_{{ $eleve->id }}"
                                                    name="eleves[{{ $eleve->id }}][contact_principal]" value="1"
                                                    {{ $contactPrincipal ? 'checked' : '' }}
                                                    {{ $selectionne ? '' : 'disabled' }}>

                                                <label class="form-check-label small" for="contact_{{ $eleve->id }}">
                                                    Contact principal
                                                </label>
                                            </div>
                                        </div>

                                    </div>
                                </div>
                            @endforeach

                        </div>

                        <div id="aucunEleveTrouve" class="empty-search d-none">
                            <i class="bi bi-search"></i>
                            <strong>Aucun élève trouvé</strong>
                            <span>Essayez avec un autre nom ou matricule.</span>
                        </div>
                    @endif
                </div>
            </div>

            {{-- Actions --}}
            <div class="edit-actions">
                <a href="{{ route('parents.index') }}" class="btn btn-cancel">
                    <i class="bi bi-x-circle me-2"></i>
                    Annuler
                </a>

                @if ($peutModifier)
                    <button type="submit" class="btn btn-save" id="btnEnregistrer">
                        <i class="bi bi-check-circle-fill me-2"></i>
                        Enregistrer les modifications
                    </button>
                @endif
            </div>

        </form>
    </div>

    <style>
        .parent-edit-page {
            --edit-bg: #ffffff;
            --edit-text: #243447;
            --edit-muted: #718096;
            --edit-border: #e5eaf0;
            --edit-soft: #f5f8fc;
            --edit-primary: #174a78;
            --edit-primary-dark: #102a43;
            --edit-gold: #f2cc70;
            --edit-green: #16845b;
            color: var(--edit-text);
        }

        /* Bandeau */
        .parent-edit-page .parent-edit-hero {
            position: relative;
            overflow: hidden;
            display: flex;
            justify-content: space-between;
            align-items: center;
            gap: 25px;
            padding: 30px 34px;
            border-radius: 20px;
            color: #fff;
            background: linear-gradient(115deg, #0b1933 0%, #12375b 62%, #174a78 100%);
            box-shadow: 0 12px 28px rgba(9, 27, 52, .16);
        }

        .parent-edit-page .parent-edit-hero-content {
            position: relative;
            z-index: 2;
        }

        .parent-edit-page .parent-edit-eyebrow {
            display: inline-flex;
            align-items: center;
            gap: 8px;
            color: var(--edit-gold);
            font-size: .72rem;
            font-weight: 800;
            letter-spacing: 1.5px;
            margin-bottom: 12px;
        }

        .parent-edit-page .parent-edit-hero h2 {
            color: #fff;
            font-size: clamp(1.45rem, 3vw, 2rem);
            font-weight: 800;
            margin: 0 0 8px;
        }

        .parent-edit-page .parent-edit-hero p {
            color: rgba(255, 255, 255, .78);
            margin: 0 0 13px;
            font-size: .94rem;
        }

        .parent-edit-page .parent-edit-reference {
            color: rgba(255, 255, 255, .85);
            font-size: .83rem;
        }

        .parent-edit-page .parent-edit-reference i {
            color: var(--edit-gold);
        }

        .parent-edit-page .parent-edit-hero-actions {
            position: relative;
            z-index: 2;
            flex-shrink: 0;
        }

        .parent-edit-page .btn-hero-back {
            border: 1px solid rgba(255, 255, 255, .35);
            color: #fff;
            background: rgba(255, 255, 255, .09);
            border-radius: 10px;
            padding: 11px 17px;
            font-weight: 600;
        }

        .parent-edit-page .btn-hero-back:hover {
            background: rgba(255, 255, 255, .19);
            color: #fff;
        }

        .parent-edit-page .parent-edit-hero-decoration {
            position: absolute;
            right: 180px;
            top: -45px;
            color: rgba(255, 255, 255, .055);
            font-size: 210px;
            line-height: 1;
            pointer-events: none;
        }

        /* Cartes */
        .parent-edit-page .form-card {
            background: var(--edit-bg);
            color: var(--edit-text);
            border: 1px solid var(--edit-border);
            border-radius: 17px;
            overflow: hidden;
            box-shadow: 0 5px 18px rgba(15, 35, 60, .055);
        }

        .parent-edit-page .form-card-header {
            position: relative;
            display: flex;
            align-items: center;
            gap: 14px;
            padding: 21px 25px;
            border-bottom: 1px solid var(--edit-border);
            background: var(--edit-bg);
        }

        .parent-edit-page .section-icon {
            width: 45px;
            height: 45px;
            display: flex;
            align-items: center;
            justify-content: center;
            flex-shrink: 0;
            border-radius: 13px;
            background: #eaf1f8;
            color: var(--edit-primary);
            font-size: 21px;
        }

        .parent-edit-page .section-icon-green {
            background: #e7f5ee;
            color: var(--edit-green);
        }

        .parent-edit-page .form-card-header h5 {
            color: var(--edit-text);
            font-weight: 800;
            font-size: 1rem;
            margin: 0 0 4px;
        }

        .parent-edit-page .form-card-header p {
            color: var(--edit-muted);
            font-size: .82rem;
            margin: 0;
        }

        .parent-edit-page .section-number {
            margin-left: auto;
            color: var(--edit-muted);
            font-size: 1.2rem;
            font-weight: 800;
            opacity: .45;
        }

        /* Formulaires */
        .parent-edit-page .form-label {
            color: var(--edit-text);
            font-size: .86rem;
            font-weight: 700;
            margin-bottom: 7px;
        }

        .parent-edit-page .form-label i {
            color: var(--edit-primary);
        }

        .parent-edit-page .form-control,
        .parent-edit-page .form-select {
            min-height: 43px;
            color: var(--edit-text);
            background-color: var(--edit-bg);
            border: 1px solid var(--edit-border);
            border-radius: 9px;
            padding: 10px 12px;
            font-size: .9rem;
        }

        .parent-edit-page textarea.form-control {
            min-height: 95px;
        }

        .parent-edit-page .form-control::placeholder {
            color: var(--edit-muted);
            opacity: .75;
        }

        .parent-edit-page .form-control:focus,
        .parent-edit-page .form-select:focus {
            color: var(--edit-text);
            background-color: var(--edit-bg);
            border-color: var(--edit-primary);
            box-shadow: 0 0 0 3px rgba(23, 74, 120, .12);
        }

        /* Recherche élève */
        .parent-edit-page .student-search {
            position: relative;
        }

        .parent-edit-page .student-search>i {
            position: absolute;
            left: 14px;
            top: 50%;
            transform: translateY(-50%);
            color: var(--edit-muted);
            z-index: 2;
        }

        .parent-edit-page .student-search .form-control {
            padding-left: 40px;
            min-height: 46px;
        }

        .parent-edit-page .children-count {
            display: inline-flex;
            align-items: center;
            padding: 8px 13px;
            border-radius: 30px;
            color: var(--edit-primary);
            background: var(--edit-soft);
            border: 1px solid var(--edit-border);
            font-size: .8rem;
            font-weight: 800;
            white-space: nowrap;
        }

        /* Liste des élèves */
        .parent-edit-page .student-list {
            border-top: 1px solid var(--edit-border);
        }

        .parent-edit-page .student-edit-item {
            padding: 19px 17px;
            border-bottom: 1px solid var(--edit-border);
            border-left: 3px solid transparent;
            transition: background .2s ease, border-color .2s ease;
        }

        .parent-edit-page .student-edit-item:last-child {
            border-bottom: 0;
        }

        .parent-edit-page .student-edit-item.student-selected {
            background: var(--edit-soft);
            border-left-color: var(--edit-primary);
        }

        .parent-edit-page .student-main {
            display: flex;
            align-items: center;
            gap: 13px;
        }

        .parent-edit-page .student-icon {
            width: 43px;
            height: 43px;
            flex-shrink: 0;
            display: flex;
            align-items: center;
            justify-content: center;
            border-radius: 13px;
            background: var(--edit-soft);
            border: 1px solid var(--edit-border);
            color: var(--edit-primary);
            font-size: 20px;
        }

        .parent-edit-page .student-check {
            margin: 0;
            display: flex;
            align-items: center;
            gap: 8px;
        }

        .parent-edit-page .student-check .form-check-label {
            color: var(--edit-text);
            font-size: .94rem;
            font-weight: 750;
        }

        .parent-edit-page .student-matricule {
            color: var(--edit-muted);
            font-size: .78rem;
            margin-top: 6px;
        }

        .parent-edit-page .student-matricule strong {
            color: var(--edit-text);
            font-weight: 600;
        }

        .parent-edit-page .status-selected {
            color: var(--edit-green);
            font-size: .75rem;
            font-weight: 750;
            white-space: nowrap;
        }

        .parent-edit-page .student-edit-item:not(.student-selected) .status-selected {
            display: none;
        }

        .parent-edit-page .eleve-details {
            margin-top: 18px;
            padding-top: 16px;
            border-top: 1px dashed var(--edit-border);
            transition: opacity .2s ease;
        }

        .parent-edit-page .eleve-details.details-disabled {
            opacity: .4;
        }

        .parent-edit-page .option-check {
            padding-left: 1.8rem;
        }

        .parent-edit-page .option-check .form-check-label {
            color: var(--edit-text);
            font-weight: 600;
        }

        /* Cases à cocher */
        .parent-edit-page input[type="checkbox"] {
            appearance: none;
            -webkit-appearance: none;
            display: inline-grid;
            place-content: center;
            width: 21px;
            height: 21px;
            min-width: 21px;
            margin: 0;
            background-color: var(--edit-bg);
            border: 1.7px solid #8998a8;
            border-radius: 5px;
            cursor: pointer;
            vertical-align: middle;
            transition: background-color .15s ease, border-color .15s ease, box-shadow .15s ease;
        }

        .parent-edit-page input[type="checkbox"]:checked {
            background-color: var(--edit-primary);
            border-color: var(--edit-primary);
        }

        .parent-edit-page input[type="checkbox"]:checked::after {
            content: "";
            width: 6px;
            height: 11px;
            border: solid #fff;
            border-width: 0 2px 2px 0;
            transform: rotate(45deg);
            margin-top: -2px;
        }

        .parent-edit-page input[type="checkbox"]:focus-visible {
            outline: 3px solid rgba(23, 74, 120, .22);
            outline-offset: 3px;
        }

        .parent-edit-page input[type="checkbox"]:disabled {
            background-color: var(--edit-soft);
            border-color: var(--edit-border);
            cursor: not-allowed;
        }

        .parent-edit-page .form-check-label {
            color: var(--edit-text);
            cursor: pointer;
        }

        .parent-edit-page .empty-search {
            display: flex;
            flex-direction: column;
            align-items: center;
            gap: 7px;
            padding: 35px 15px;
            color: var(--edit-muted);
        }

        .parent-edit-page .empty-search>i {
            font-size: 28px;
            opacity: .65;
        }

        .parent-edit-page .empty-search strong {
            color: var(--edit-text);
        }

        /* Actions */
        .parent-edit-page .edit-actions {
            display: flex;
            justify-content: flex-end;
            flex-wrap: wrap;
            gap: 10px;
            padding: 18px 20px;
            background: var(--edit-bg);
            border: 1px solid var(--edit-border);
            border-radius: 14px;
        }

        .parent-edit-page .btn-cancel,
        .parent-edit-page .btn-save {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            border-radius: 9px;
            padding: 11px 19px;
            font-weight: 700;
            font-size: .88rem;
        }

        .parent-edit-page .btn-cancel {
            color: var(--edit-text);
            background: var(--edit-soft);
            border: 1px solid var(--edit-border);
        }

        .parent-edit-page .btn-cancel:hover {
            background: var(--edit-border);
            color: var(--edit-text);
        }

        .parent-edit-page .btn-save {
            color: #fff;
            background: linear-gradient(135deg, #174a78, #102a43);
            border: 1px solid #174a78;
            box-shadow: 0 4px 10px rgba(16, 42, 67, .15);
        }

        .parent-edit-page .btn-save:hover {
            color: #fff;
            background: #183f60;
            transform: translateY(-1px);
        }

        .parent-edit-page .btn-save:disabled {
            opacity: .7;
            cursor: wait;
            transform: none;
        }

        .parent-edit-page .parent-edit-alert {
            border-radius: 12px;
        }

        /* Thème sombre */
        html[data-app-theme="dark"] .parent-edit-page {
            --edit-bg: #172235;
            --edit-text: #e7edf6;
            --edit-muted: #a5b3c5;
            --edit-border: #34445b;
            --edit-soft: #202f45;
            --edit-primary: #8bbcff;
            --edit-primary-dark: #dceaff;
            --edit-green: #63d6a0;
        }

        html[data-app-theme="dark"] .parent-edit-page .form-card,
        html[data-app-theme="dark"] .parent-edit-page .form-card-header,
        html[data-app-theme="dark"] .parent-edit-page .edit-actions {
            background: var(--edit-bg);
            color: var(--edit-text);
        }

        html[data-app-theme="dark"] .parent-edit-page .form-control,
        html[data-app-theme="dark"] .parent-edit-page .form-select {
            background-color: #111c2d;
            color: var(--edit-text);
            border-color: var(--edit-border);
        }

        html[data-app-theme="dark"] .parent-edit-page .form-control::placeholder {
            color: #8999ae;
        }

        html[data-app-theme="dark"] .parent-edit-page .section-icon {
            background: #263d5b;
            color: #a9ceff;
        }

        html[data-app-theme="dark"] .parent-edit-page .section-icon-green {
            background: #183d35;
            color: #70ddb0;
        }

        html[data-app-theme="dark"] .parent-edit-page .student-icon {
            background: #263d5b;
            color: #a9ceff;
            border-color: var(--edit-border);
        }

        html[data-app-theme="dark"] .parent-edit-page .student-edit-item.student-selected {
            background: #202f45;
        }

        html[data-app-theme="dark"] .parent-edit-page .children-count {
            background: #263d5b;
            color: #c6ddff;
            border-color: var(--edit-border);
        }

        html[data-app-theme="dark"] .parent-edit-page .btn-cancel {
            background: #26364c;
            border-color: #40516a;
            color: #e7edf6;
        }

        html[data-app-theme="dark"] .parent-edit-page input[type="checkbox"] {
            background-color: #111c2d;
            border-color: #8293aa;
        }

        html[data-app-theme="dark"] .parent-edit-page input[type="checkbox"]:checked {
            background-color: #3476bd;
            border-color: #3476bd;
        }

        html[data-app-theme="dark"] .parent-edit-page input[type="checkbox"]:disabled {
            background-color: #26364c;
            border-color: #43536a;
        }

        /* Thème ultra pro */
        html[data-app-theme="ultra-pro"] .parent-edit-page {
            --edit-bg: #111d30;
            --edit-text: #eaf0fa;
            --edit-muted: #a4b3c9;
            --edit-border: #34435a;
            --edit-soft: #1c2c43;
            --edit-primary: #9bc5ff;
            --edit-green: #6cdbad;
        }

        html[data-app-theme="ultra-pro"] .parent-edit-page .form-card,
        html[data-app-theme="ultra-pro"] .parent-edit-page .form-card-header,
        html[data-app-theme="ultra-pro"] .parent-edit-page .edit-actions {
            background: var(--edit-bg);
            color: var(--edit-text);
        }

        html[data-app-theme="ultra-pro"] .parent-edit-page .form-control,
        html[data-app-theme="ultra-pro"] .parent-edit-page .form-select {
            background: #0c1728;
            color: var(--edit-text);
            border-color: var(--edit-border);
        }

        html[data-app-theme="ultra-pro"] .parent-edit-page .section-icon {
            background: #263d5b;
            color: #a9ceff;
        }

        html[data-app-theme="ultra-pro"] .parent-edit-page .section-icon-green {
            background: #183d35;
            color: #70ddb0;
        }

        html[data-app-theme="ultra-pro"] .parent-edit-page .student-icon {
            background: #263d5b;
            color: #a9ceff;
        }

        html[data-app-theme="ultra-pro"] .parent-edit-page .student-edit-item.student-selected {
            background: #1c2c43;
        }

        html[data-app-theme="ultra-pro"] .parent-edit-page .children-count {
            background: #263d5b;
            color: #c6ddff;
            border-color: var(--edit-border);
        }

        html[data-app-theme="ultra-pro"] .parent-edit-page .btn-cancel {
            background: #26364c;
            border-color: #40516a;
            color: #e7edf6;
        }

        html[data-app-theme="ultra-pro"] .parent-edit-page input[type="checkbox"] {
            background-color: #0c1728;
            border-color: #8293aa;
        }

        html[data-app-theme="ultra-pro"] .parent-edit-page input[type="checkbox"]:checked {
            background-color: #3476bd;
            border-color: #3476bd;
        }

        /* Thème émeraude */
        html[data-app-theme="emerald"] .parent-edit-page {
            --edit-primary: #087f5b;
            --edit-primary-dark: #075b45;
            --edit-green: #087f5b;
        }

        html[data-app-theme="emerald"] .parent-edit-page .parent-edit-hero {
            background: linear-gradient(115deg, #073b32, #087f5b 70%, #15956c);
        }

        html[data-app-theme="emerald"] .parent-edit-page .section-icon {
            background: #e1f5eb;
            color: #087f5b;
        }

        html[data-app-theme="emerald"] .parent-edit-page .section-icon-green {
            background: #d8f3e5;
            color: #087f5b;
        }

        html[data-app-theme="emerald"] .parent-edit-page .btn-save {
            background: linear-gradient(135deg, #087f5b, #075b45);
            border-color: #087f5b;
        }

        html[data-app-theme="emerald"] .parent-edit-page input[type="checkbox"]:checked {
            background-color: #087f5b;
            border-color: #087f5b;
        }

        html[data-app-theme="emerald"] .parent-edit-page .student-edit-item.student-selected {
            border-left-color: #087f5b;
        }

        /* Thème crème prestige */
        html[data-app-theme="warm"] .parent-edit-page {
            --edit-bg: #fffaf0;
            --edit-text: #514332;
            --edit-muted: #88765f;
            --edit-border: #eadfca;
            --edit-soft: #f7efdf;
            --edit-primary: #8a6235;
            --edit-green: #64804c;
        }

        html[data-app-theme="warm"] .parent-edit-page .parent-edit-hero {
            background: linear-gradient(115deg, #443322, #76552f 65%, #987344);
        }

        html[data-app-theme="warm"] .parent-edit-page .section-icon {
            background: #f1e5cf;
            color: #8a6235;
        }

        html[data-app-theme="warm"] .parent-edit-page .section-icon-green {
            background: #e8eddc;
            color: #64804c;
        }

        html[data-app-theme="warm"] .parent-edit-page .btn-save {
            background: linear-gradient(135deg, #8a6235, #674522);
            border-color: #8a6235;
        }

        html[data-app-theme="warm"] .parent-edit-page input[type="checkbox"]:checked {
            background-color: #8a6235;
            border-color: #8a6235;
        }

        html[data-app-theme="warm"] .parent-edit-page .student-edit-item.student-selected {
            border-left-color: #8a6235;
        }

        /* Responsive */
        @media (max-width: 768px) {
            .parent-edit-page .parent-edit-hero {
                align-items: flex-start;
                flex-direction: column;
                padding: 24px 22px;
            }

            .parent-edit-page .parent-edit-hero-actions {
                width: 100%;
            }

            .parent-edit-page .btn-hero-back {
                width: 100%;
            }

            .parent-edit-page .parent-edit-hero-decoration {
                right: -15px;
                top: 15px;
                font-size: 130px;
            }

            .parent-edit-page .form-card-header {
                padding: 18px;
            }

            .parent-edit-page .card-body {
                padding: 18px !important;
            }

            .parent-edit-page .student-edit-item {
                padding: 16px 10px;
            }

            .parent-edit-page .student-status {
                display: none;
            }

            .parent-edit-page .edit-actions {
                flex-direction: column-reverse;
            }

            .parent-edit-page .edit-actions .btn {
                width: 100%;
            }
        }

        @media (max-width: 420px) {
            .parent-edit-page .section-number {
                display: none;
            }

            .parent-edit-page .children-count {
                font-size: .72rem;
                padding: 7px 9px;
            }

            .parent-edit-page .student-icon {
                width: 36px;
                height: 36px;
            }
        }
    </style>

    <script>
        document.addEventListener('DOMContentLoaded', function() {
            const recherche = document.getElementById('rechercheEleve');
            const lignes = document.querySelectorAll('.student-edit-item');
            const compteur = document.getElementById('compteurEleves');
            const aucunTrouve = document.getElementById('aucunEleveTrouve');
            const formulaire = document.getElementById('formModifierParent');
            const bouton = document.getElementById('btnEnregistrer');

            function actualiserAssociation(ligne) {
                const checkbox = ligne.querySelector('.eleve-checkbox');
                const details = ligne.querySelector('.eleve-details');

                if (!checkbox || !details) return;

                const controles = details.querySelectorAll('select, input');

                controles.forEach(function(controle) {
                    controle.disabled = !checkbox.checked;
                });

                details.classList.toggle('details-disabled', !checkbox.checked);
                ligne.classList.toggle('student-selected', checkbox.checked);
            }

            function actualiserCompteur() {
                let nombre = 0;

                document.querySelectorAll('.eleve-checkbox').forEach(function(checkbox) {
                    if (checkbox.checked) {
                        nombre++;
                    }
                });

                if (compteur) {
                    compteur.textContent = nombre + ' enfant(s)';
                }
            }

            lignes.forEach(function(ligne) {
                const checkbox = ligne.querySelector('.eleve-checkbox');

                if (!checkbox) return;

                actualiserAssociation(ligne);

                checkbox.addEventListener('change', function() {
                    actualiserAssociation(ligne);
                    actualiserCompteur();
                });
            });

            if (recherche) {
                recherche.addEventListener('input', function() {
                    const terme = recherche.value.trim().toLowerCase();
                    let visibles = 0;

                    lignes.forEach(function(ligne) {
                        const texte = ligne.dataset.eleveSearch || '';
                        const correspond = texte.includes(terme);

                        ligne.classList.toggle('d-none', !correspond);

                        if (correspond) {
                            visibles++;
                        }
                    });

                    if (aucunTrouve) {
                        aucunTrouve.classList.toggle('d-none', visibles !== 0);
                    }
                });
            }

            actualiserCompteur();

            if (formulaire && bouton) {
                formulaire.addEventListener('submit', function() {
                    bouton.disabled = true;
                    bouton.innerHTML =
                        '<span class="spinner-border spinner-border-sm me-2"></span>Enregistrement...';
                });
            }
        });
    </script>
@endsection
