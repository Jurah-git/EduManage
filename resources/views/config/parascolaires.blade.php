@extends('layouts.app')

@section('content')

    @php
        $edition = $activiteEnEdition ?? null;

        $joursSemaine = [
            'lundi' => 'Lundi',
            'mardi' => 'Mardi',
            'mercredi' => 'Mercredi',
            'jeudi' => 'Jeudi',
            'vendredi' => 'Vendredi',
            'samedi' => 'Samedi',
            'dimanche' => 'Dimanche',
        ];

        $nombreActivites = $activites->count();
        $nombreActives = $activites->where('actif', true)->count();
        $nombreInactives = $nombreActivites - $nombreActives;

        $joursSelectionnes = old('jours', $edition?->jours ?? []);
        $activiteInscriptionEnErreur = $activites->firstWhere('id', old('activite_parascolaire_id'));
    @endphp

    <div class="para-page">

        {{-- EN-TÊTE --}}
        <div class="para-header">
            <div>
                <div class="para-eyebrow">
                    <i class="bi bi-stars"></i> ESPACE DE CONFIGURATION
                </div>
                <h2>Activités parascolaires</h2>
                <p>Organisez, personnalisez et gérez les activités proposées aux élèves.</p>
            </div>

            <div class="para-header-actions">
                @if (auth()->user()->aPermission('parascolaires.inscrire'))
                    <a href="{{ route('admin.activites.inscriptions') }}" class="para-inscriptions-btn">
                        <i class="bi bi-people-fill"></i>
                        Gestion des inscriptions
                    </a>
                @endif

                @if (auth()->user()->aPermission('parascolaires.creer'))
                    <button type="button" class="para-main-btn" onclick="ouvrirModal()">
                        <i class="bi bi-plus-lg"></i>
                        Ajouter une activité
                    </button>
                @endif
            </div>
        </div>

        {{-- MESSAGES --}}
        @if (session('success'))
            <div class="para-alert para-alert-success">
                <i class="bi bi-check-circle-fill"></i>
                {{ session('success') }}
            </div>
        @endif

        @if (session('error'))
            <div class="para-alert para-alert-error">
                <i class="bi bi-exclamation-triangle-fill"></i>
                {{ session('error') }}
            </div>
        @endif

        @if ($errors->any())
            <div class="para-alert para-alert-error">
                <i class="bi bi-exclamation-triangle-fill"></i>
                <div>
                    <strong>Vérifiez les informations saisies :</strong>
                    <ul>
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            </div>
        @endif

        {{-- STATISTIQUES --}}
        <div class="para-stats">
            <div class="para-stat-card">
                <div class="para-stat-icon stat-blue"><i class="bi bi-grid-fill"></i></div>
                <div>
                    <span>Total des activités</span>
                    <strong>{{ $nombreActivites }}</strong>
                </div>
            </div>

            <div class="para-stat-card">
                <div class="para-stat-icon stat-green"><i class="bi bi-check-circle-fill"></i></div>
                <div>
                    <span>Activités actives</span>
                    <strong>{{ $nombreActives }}</strong>
                </div>
            </div>

            <div class="para-stat-card">
                <div class="para-stat-icon stat-orange"><i class="bi bi-pause-circle-fill"></i></div>
                <div>
                    <span>Activités inactives</span>
                    <strong>{{ $nombreInactives }}</strong>
                </div>
            </div>
        </div>

        {{-- LISTE DES ACTIVITÉS --}}
        <section class="para-list-section">

            <div class="para-section-heading">
                <div>
                    <span class="para-section-kicker">VOTRE ÉTABLISSEMENT</span>
                    <h3><i class="bi bi-collection-fill"></i> Activités enregistrées</h3>
                    <p>{{ $nombreActivites }} activité(s) disponible(s) dans votre établissement</p>
                </div>
            </div>

            @if ($activites->isEmpty())
                <div class="para-empty">
                    <div class="para-empty-icon"><i class="bi bi-stars"></i></div>
                    <h4>Aucune activité pour le moment</h4>
                    <p>Ajoutez votre première activité parascolaire pour commencer.</p>

                    @if (auth()->user()->aPermission('parascolaires.creer'))
                        <button type="button" class="para-main-btn" onclick="ouvrirModal()">
                            <i class="bi bi-plus-lg"></i> Ajouter une activité
                        </button>
                    @endif
                </div>
            @else
                <div class="para-activities-grid">

                    @foreach ($activites as $activite)
                        <article class="para-activity-card"
                            style="--para-bg-image: {{ $activite->image_url ? "url('" . $activite->image_url . "')" : 'none' }}">

                            <div class="para-card-overlay"></div>

                            <div class="para-card-inner">

                                {{-- HAUT DE CARTE --}}
                                <div class="para-activity-top">
                                    <div class="para-activity-icon">
                                        <i class="bi bi-stars"></i>
                                    </div>

                                    <span
                                        class="para-status-badge {{ $activite->actif ? 'status-active' : 'status-inactive' }}">
                                        <i
                                            class="bi {{ $activite->actif ? 'bi-check-circle-fill' : 'bi-pause-circle-fill' }}"></i>
                                        {{ $activite->actif ? 'Active' : 'Inactive' }}
                                    </span>
                                </div>

                                {{-- CONTENU --}}
                                <div class="para-activity-content">

                                    <span class="para-category">{{ $activite->categorie }}</span>

                                    <h4>{{ $activite->nom }}</h4>

                                    <p class="para-activity-description">
                                        {{ $activite->description ?: 'Aucune description renseignée.' }}
                                    </p>

                                    <div class="para-activity-details">

                                        <div>
                                            <i class="bi bi-calendar-week"></i>
                                            <span>
                                                @if ($activite->jours && count($activite->jours))
                                                    {{ collect($joursSemaine)->only($activite->jours)->values()->implode(', ') }}
                                                @else
                                                    Jours non définis
                                                @endif
                                            </span>
                                        </div>

                                        <div>
                                            <i class="bi bi-clock"></i>
                                            <span>
                                                @if ($activite->heure_debut && $activite->heure_fin)
                                                    {{ substr($activite->heure_debut, 0, 5) }} –
                                                    {{ substr($activite->heure_fin, 0, 5) }}
                                                @else
                                                    Horaires non définis
                                                @endif
                                            </span>
                                        </div>

                                        <div>
                                            <i class="bi bi-cash-stack"></i>
                                            <span>
                                                @if ($activite->periodicite === 'Gratuit')
                                                    Gratuit
                                                @elseif ($activite->tarif_indicatif !== null)
                                                    {{ number_format((float) $activite->tarif_indicatif, 0, ',', ' ') }} Ar
                                                    @if ($activite->periodicite)
                                                        / {{ $activite->periodicite }}
                                                    @endif
                                                @else
                                                    Tarif non défini
                                                @endif
                                            </span>
                                        </div>

                                    </div>
                                </div>

                                {{-- ACTIONS --}}
                                <div class="para-activity-actions">

                                    @if (auth()->user()->aPermission('parascolaires.modifier'))
                                        <a href="{{ route('config.parascolaires.edit', $activite->id) }}"
                                            class="para-action-btn action-edit">
                                            <i class="bi bi-pencil-square"></i> Modifier
                                        </a>
                                    @endif

                                    @if ($activite->actif && auth()->user()->aPermission('parascolaires.inscrire'))
                                        <button type="button" class="para-action-btn action-inscription"
                                            onclick="ouvrirInscription({{ $activite->id }}, @js($activite->nom), @js($activite->tarif_indicatif), @js($activite->periodicite))">
                                            <i class="bi bi-person-plus-fill"></i> Inscrire un élève
                                        </button>
                                    @endif

                                    @if (auth()->user()->aPermission('parascolaires.modifier'))
                                        <form action="{{ route('config.parascolaires.toggle', $activite->id) }}"
                                            method="POST">
                                            @csrf
                                            @method('PATCH')
                                            <button type="submit"
                                                class="para-action-btn {{ $activite->actif ? 'action-pause' : 'action-enable' }}">
                                                <i
                                                    class="bi {{ $activite->actif ? 'bi-pause-circle' : 'bi-play-circle' }}"></i>
                                                {{ $activite->actif ? 'Désactiver' : 'Activer' }}
                                            </button>
                                        </form>
                                    @endif

                                    @if (auth()->user()->aPermission('parascolaires.supprimer'))
                                        <form action="{{ route('config.parascolaires.destroy', $activite->id) }}"
                                            method="POST"
                                            onsubmit="return confirm('Voulez-vous vraiment supprimer cette activité ?');">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="para-action-btn action-delete">
                                                <i class="bi bi-trash3"></i> Supprimer
                                            </button>
                                        </form>
                                    @endif

                                </div>
                            </div>
                        </article>
                    @endforeach

                </div>
            @endif
        </section>

        {{-- INFORMATION --}}
        <div class="para-information">
            <i class="bi bi-info-circle-fill"></i>
            <p>
                <strong>Information :</strong>
                les tarifs affichés sont indicatifs. La gestion des activités parascolaires
                est indépendante des frais d'écolage et des paiements.
            </p>
        </div>
    </div>

    {{-- POPUP AJOUT / MODIFICATION --}}
    <dialog class="para-modal" id="paraModal">
        <div class="para-modal-content">

            <div class="para-modal-header">
                <div class="para-modal-heading">
                    <div class="para-heading-icon">
                        <i class="bi {{ $edition ? 'bi-pencil-square' : 'bi-plus-circle' }}"></i>
                    </div>
                    <div>
                        <h3>{{ $edition ? 'Modifier une activité' : 'Nouvelle activité' }}</h3>
                        <p>Personnalisez les informations de votre activité.</p>
                    </div>
                </div>

                <button type="button" class="para-modal-close" onclick="fermerModal()">
                    <i class="bi bi-x-lg"></i>
                </button>
            </div>

            <form id="paraForm"
                action="{{ $edition ? route('config.parascolaires.update', $edition->id) : route('config.parascolaires.store') }}"
                method="POST" enctype="multipart/form-data">

                @csrf
                @if ($edition)
                    @method('PUT')
                @endif

                <div class="para-form-grid">

                    <div class="para-field">
                        <label for="nom">Nom de l'activité <span>*</span></label>
                        <input type="text" id="nom" name="nom" value="{{ old('nom', $edition?->nom) }}"
                            placeholder="Ex : Football, Danse..." maxlength="150" required>
                    </div>

                    <div class="para-field">
                        <label for="categorie">Catégorie <span>*</span></label>
                        <select id="categorie" name="categorie" required>
                            <option value="">Choisir une catégorie</option>
                            @foreach (['Sport', 'Culture', 'Art', 'Musique', 'Informatique', 'Langues', 'Scientifique', 'Autre'] as $categorie)
                                <option value="{{ $categorie }}" @selected(old('categorie', $edition?->categorie) === $categorie)>
                                    {{ $categorie }}
                                </option>
                            @endforeach
                        </select>
                    </div>

                    <div class="para-field para-field-full">
                        <label for="description">Description</label>
                        <textarea id="description" name="description" rows="3" placeholder="Présentez brièvement cette activité...">{{ old('description', $edition?->description) }}</textarea>
                    </div>

                    {{-- IMAGE --}}
                    <div class="para-field para-field-full">
                        <label for="image">Image personnalisée de l'activité</label>

                        <label for="image" class="para-upload-zone">
                            <i class="bi bi-cloud-arrow-up-fill"></i>
                            <strong>Choisir une image</strong>
                            <span>JPG, PNG ou WEBP — maximum 4 Mo</span>
                            <input type="file" id="image" name="image"
                                accept="image/jpeg,image/png,image/webp">
                        </label>

                        @if ($edition?->image)
                            <div class="para-current-image">
                                <span>Image actuelle</span>
                                <img src="{{ $edition->image_url }}" alt="Image actuelle">
                            </div>
                        @endif

                        <div class="para-preview-container" id="paraPreviewContainer" style="display:none;">
                            <span>Aperçu de la nouvelle image</span>
                            <img id="paraImagePreview" src="" alt="Aperçu">
                        </div>
                    </div>

                    <div class="para-field">
                        <label for="tarif_indicatif">Tarif indicatif (Ar)</label>
                        <input type="number" id="tarif_indicatif" name="tarif_indicatif"
                            value="{{ old('tarif_indicatif', $edition?->tarif_indicatif) }}" min="0"
                            step="0.01" placeholder="Ex : 10000">
                        <small>Ce tarif est informatif uniquement.</small>
                    </div>

                    <div class="para-field">
                        <label for="periodicite">Périodicité du tarif</label>
                        <select id="periodicite" name="periodicite">
                            <option value="">Non définie</option>
                            @foreach (['Séance', 'Semaine', 'Mois', 'Trimestre', 'Année', 'Gratuit'] as $periodicite)
                                <option value="{{ $periodicite }}" @selected(old('periodicite', $edition?->periodicite) === $periodicite)>
                                    {{ $periodicite }}
                                </option>
                            @endforeach
                        </select>
                    </div>

                    <div class="para-field para-field-full">
                        <label>Jours de l'activité</label>
                        <div class="para-days">
                            @foreach ($joursSemaine as $valeur => $libelle)
                                <label class="para-day-option">
                                    <input type="checkbox" name="jours[]" value="{{ $valeur }}"
                                        @checked(in_array($valeur, $joursSelectionnes ?? []))>
                                    <span>{{ $libelle }}</span>
                                </label>
                            @endforeach
                        </div>
                    </div>

                    <div class="para-field">
                        <label for="heure_debut">Heure de début</label>
                        <input type="time" id="heure_debut" name="heure_debut"
                            value="{{ old('heure_debut', $edition?->heure_debut ? substr($edition->heure_debut, 0, 5) : '') }}">
                    </div>

                    <div class="para-field">
                        <label for="heure_fin">Heure de fin</label>
                        <input type="time" id="heure_fin" name="heure_fin"
                            value="{{ old('heure_fin', $edition?->heure_fin ? substr($edition->heure_fin, 0, 5) : '') }}">
                    </div>

                    <div class="para-field para-field-full">
                        <label>Statut de l'activité</label>
                        <div class="para-status-input">
                            <input type="hidden" name="actif" value="0">
                            <label class="para-switch">
                                <input type="checkbox" name="actif" value="1" @checked((bool) old('actif', $edition?->actif ?? true))>
                                <span class="para-switch-slider"></span>
                            </label>
                            <span>
                                Activité disponible
                                <small>Décochez pour enregistrer l'activité comme inactive.</small>
                            </span>
                        </div>
                    </div>
                </div>

                <div class="para-form-footer">
                    <button type="submit" class="para-submit-btn">
                        <i class="bi bi-check-lg"></i>
                        {{ $edition ? 'Enregistrer les modifications' : 'Créer l’activité' }}
                    </button>
                    <button type="button" class="para-secondary-btn" onclick="fermerModal()">
                        Annuler
                    </button>
                </div>
            </form>
        </div>
    </dialog>

    {{-- POPUP INSCRIPTION --}}
    <dialog class="para-modal para-inscription-modal" id="inscriptionModal">
        <div class="para-modal-content">

            <div class="para-modal-header">
                <div class="para-modal-heading">
                    <div class="para-heading-icon"><i class="bi bi-person-plus-fill"></i></div>
                    <div>
                        <h3>Inscrire un élève</h3>
                        <p>Enregistrez un élève à cette activité.</p>
                    </div>
                </div>
                <button type="button" class="para-modal-close" onclick="fermerInscription()">
                    <i class="bi bi-x-lg"></i>
                </button>
            </div>

            <form action="{{ route('config.parascolaires.inscrire') }}" method="POST">
                @csrf

                <input type="hidden" name="activite_parascolaire_id" id="inscription_activite_id"
                    value="{{ old('activite_parascolaire_id') }}">

                <div class="para-inscription-info">
                    <div class="para-inscription-info-icon"><i class="bi bi-stars"></i></div>
                    <div>
                        <span>ACTIVITÉ SÉLECTIONNÉE</span>
                        <h4 id="inscription_activite_nom">Nom de l'activité</h4>
                        <div class="para-inscription-details">
                            <span><i class="bi bi-cash-stack"></i> <span id="inscription_activite_tarif">Tarif non
                                    défini</span></span>
                            <span><i class="bi bi-calendar-check"></i> <span
                                    id="inscription_activite_periodicite">Périodicité non définie</span></span>
                        </div>
                    </div>
                </div>

                <div class="para-field">
                    <label for="inscription_eleve_id">Sélectionner un élève <span>*</span></label>
                    <select name="eleve_id" id="inscription_eleve_id" required>
                        <option value="">Choisir un élève</option>
                        @forelse ($eleves as $eleve)
                            <option value="{{ $eleve->id }}" @selected((string) old('eleve_id') === (string) $eleve->id)>
                                {{ $eleve->nom }} {{ $eleve->prenom }} — {{ $eleve->matricule }}
                            </option>
                        @empty
                            <option value="" disabled>Aucun élève enregistré</option>
                        @endforelse
                    </select>
                </div>

                <div class="para-field" style="margin-top:18px;">
                    <label for="inscription_observations">Observations</label>
                    <textarea name="observations" id="inscription_observations" rows="3" maxlength="1000"
                        placeholder="Informations complémentaires...">{{ old('observations') }}</textarea>
                </div>

                <div class="para-form-footer">
                    <button type="submit" class="para-submit-btn">
                        <i class="bi bi-check-circle"></i> Confirmer l'inscription
                    </button>
                    <button type="button" class="para-secondary-btn" onclick="fermerInscription()">
                        Annuler
                    </button>
                </div>
            </form>
        </div>
    </dialog>

    <style>
        .para-page {
            --p-primary: #2563eb;
            --p-text: #17243b;
            --p-muted: #718096;
            --p-border: #e2e8f0;
            --p-surface: #ffffff;
            --p-bg: #f1f5fb;
            color: var(--p-text);
            font-family: "Segoe UI", Arial, sans-serif;
            width: 100%;
        }

        .para-page *,
        .para-modal * {
            box-sizing: border-box;
        }

        .para-header {
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 20px;
            margin-bottom: 25px;
        }

        .para-eyebrow {
            color: var(--p-primary);
            font-size: 10px;
            font-weight: 850;
            letter-spacing: 1.7px;
            margin-bottom: 8px;
        }

        .para-header h2 {
            margin: 0;
            color: var(--p-text);
            font-size: 26px;
            font-weight: 850;
            letter-spacing: -.5px;
        }

        .para-header p {
            color: var(--p-muted);
            font-size: 13px;
            margin: 7px 0 0;
        }

        .para-header-actions {
            display: flex;
            flex-wrap: wrap;
            gap: 10px;
        }

        .para-main-btn,
        .para-inscriptions-btn,
        .para-submit-btn {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 9px;
            min-height: 43px;
            padding: 11px 17px;
            border-radius: 10px;
            font-size: 12px;
            font-weight: 750;
            text-decoration: none;
            cursor: pointer;
            transition: .2s ease;
        }

        .para-main-btn,
        .para-submit-btn {
            border: 0;
            color: white !important;
            background: linear-gradient(135deg, #2563eb, #1d4ed8);
            box-shadow: 0 5px 14px rgba(37, 99, 235, .18);
        }

        .para-inscriptions-btn {
            border: 1px solid #bfdbfe;
            color: #1d4ed8 !important;
            background: #eff6ff;
        }

        .para-main-btn:hover,
        .para-submit-btn:hover,
        .para-inscriptions-btn:hover {
            transform: translateY(-2px);
        }

        .para-alert {
            display: flex;
            gap: 11px;
            padding: 14px 16px;
            border-radius: 11px;
            margin-bottom: 18px;
            font-size: 13px;
        }

        .para-alert-success {
            color: #166534;
            background: #dcfce7;
            border: 1px solid #bbf7d0;
        }

        .para-alert-error {
            color: #991b1b;
            background: #fee2e2;
            border: 1px solid #fecaca;
        }

        .para-alert ul {
            margin: 7px 0 0;
            padding-left: 18px;
        }

        .para-stats {
            display: grid;
            grid-template-columns: repeat(3, minmax(0, 1fr));
            gap: 16px;
            margin-bottom: 28px;
        }

        .para-stat-card {
            display: flex;
            align-items: center;
            gap: 14px;
            min-height: 100px;
            padding: 19px;
            background: var(--p-surface);
            border: 1px solid var(--p-border);
            border-radius: 16px;
            box-shadow: 0 5px 18px rgba(15, 23, 42, .04);
        }

        .para-stat-icon {
            width: 48px;
            height: 48px;
            display: flex;
            align-items: center;
            justify-content: center;
            border-radius: 14px;
            font-size: 20px;
            flex-shrink: 0;
        }

        .stat-blue {
            color: #2563eb;
            background: #dbeafe;
        }

        .stat-green {
            color: #15803d;
            background: #dcfce7;
        }

        .stat-orange {
            color: #c2410c;
            background: #ffedd5;
        }

        .para-stat-card span {
            display: block;
            color: var(--p-muted);
            font-size: 11px;
            font-weight: 650;
        }

        .para-stat-card strong {
            display: block;
            margin-top: 5px;
            font-size: 27px;
            font-weight: 850;
        }

        .para-section-heading {
            margin-bottom: 17px;
        }

        .para-section-kicker {
            color: var(--p-primary);
            font-size: 9px;
            font-weight: 850;
            letter-spacing: 1.5px;
        }

        .para-section-heading h3 {
            margin: 5px 0;
            font-size: 18px;
            font-weight: 850;
        }

        .para-section-heading h3 i {
            color: var(--p-primary);
        }

        .para-section-heading p {
            margin: 0;
            color: var(--p-muted);
            font-size: 11px;
        }

        .para-activities-grid {
            display: grid;
            grid-template-columns: repeat(2, minmax(0, 1fr));
            gap: 18px;
        }

        /* CARTES AVEC PHOTOGRAPHIE */
        .para-activity-card {
            position: relative;
            min-width: 0;
            min-height: 370px;
            border-radius: 18px;
            overflow: hidden;
            isolation: isolate;
            background: #10213b;
            box-shadow: 0 8px 24px rgba(15, 23, 42, .12);
            transition: transform .25s ease, box-shadow .25s ease;
        }

        .para-activity-card::before {
            content: "";
            position: absolute;
            inset: 0;
            z-index: -2;
            background-image: var(--para-bg-image);
            background-size: cover;
            background-position: center;
            transition: transform .55s ease;
        }

        .para-activity-card:hover::before {
            transform: scale(1.06);
        }

        .para-card-overlay {
            position: absolute;
            inset: 0;
            z-index: -1;
            background: linear-gradient(180deg,
                    rgba(7, 18, 37, .38) 0%,
                    rgba(7, 18, 37, .52) 38%,
                    rgba(7, 18, 37, .94) 100%);
        }

        .para-card-inner {
            position: relative;
            z-index: 1;
            min-height: 370px;
            display: flex;
            flex-direction: column;
            padding: 19px;
        }

        .para-activity-card:hover {
            transform: translateY(-4px);
            box-shadow: 0 15px 32px rgba(15, 23, 42, .2);
        }

        .para-activity-top {
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 10px;
            margin-bottom: 30px;
        }

        .para-activity-icon {
            width: 45px;
            height: 45px;
            display: flex;
            align-items: center;
            justify-content: center;
            border-radius: 14px;
            color: white;
            background: rgba(255, 255, 255, .16);
            border: 1px solid rgba(255, 255, 255, .25);
            backdrop-filter: blur(8px);
            font-size: 20px;
        }

        .para-status-badge {
            display: inline-flex;
            align-items: center;
            gap: 6px;
            padding: 7px 11px;
            border-radius: 30px;
            font-size: 10px;
            font-weight: 800;
            backdrop-filter: blur(8px);
        }

        .status-active {
            color: #bbf7d0;
            background: rgba(22, 101, 52, .75);
        }

        .status-inactive {
            color: #fde68a;
            background: rgba(146, 64, 14, .8);
        }

        .para-activity-content {
            flex: 1;
        }

        .para-category {
            display: inline-block;
            padding: 6px 10px;
            border-radius: 6px;
            color: #fff;
            background: rgba(37, 99, 235, .82);
            font-size: 9px;
            font-weight: 850;
            letter-spacing: .7px;
            text-transform: uppercase;
        }

        .para-activity-content h4 {
            margin: 12px 0 7px;
            color: white;
            font-size: 22px;
            font-weight: 850;
            letter-spacing: -.3px;
        }

        .para-activity-description {
            min-height: 34px;
            margin: 0 0 16px;
            color: rgba(255, 255, 255, .82);
            font-size: 11px;
            line-height: 1.65;
        }

        .para-activity-details {
            display: flex;
            flex-direction: column;
            gap: 10px;
            padding: 14px 0;
            border-top: 1px solid rgba(255, 255, 255, .2);
        }

        .para-activity-details>div {
            display: flex;
            align-items: flex-start;
            gap: 10px;
            color: rgba(255, 255, 255, .9);
            font-size: 11px;
            line-height: 1.5;
        }

        .para-activity-details i {
            width: 16px;
            color: #93c5fd;
            font-size: 14px;
            flex-shrink: 0;
        }

        .para-activity-actions {
            display: flex;
            flex-wrap: wrap;
            gap: 7px;
            padding-top: 14px;
            border-top: 1px solid rgba(255, 255, 255, .2);
        }

        .para-activity-actions form {
            margin: 0;
        }

        .para-action-btn {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 6px;
            min-height: 33px;
            padding: 8px 10px;
            border: 1px solid transparent;
            border-radius: 8px;
            font-size: 10px;
            font-weight: 800;
            text-decoration: none;
            cursor: pointer;
            transition: .2s;
        }

        .para-action-btn:hover {
            transform: translateY(-2px);
            filter: brightness(1.08);
        }

        .action-edit {
            color: #dbeafe;
            background: rgba(37, 99, 235, .42);
            border-color: rgba(147, 197, 253, .35);
        }

        .action-inscription {
            color: #bbf7d0;
            background: rgba(5, 150, 105, .38);
            border-color: rgba(110, 231, 183, .3);
        }

        .action-pause {
            color: #fde68a;
            background: rgba(180, 83, 9, .4);
            border-color: rgba(253, 230, 138, .3);
        }

        .action-enable {
            color: #bbf7d0;
            background: rgba(22, 101, 52, .55);
            border-color: rgba(134, 239, 172, .3);
        }

        .action-delete {
            color: #fecaca;
            background: rgba(185, 28, 28, .4);
            border-color: rgba(252, 165, 165, .3);
        }

        .para-empty {
            padding: 48px 20px;
            text-align: center;
            background: var(--p-surface);
            border: 1px dashed var(--p-border);
            border-radius: 16px;
        }

        .para-empty-icon {
            width: 65px;
            height: 65px;
            display: grid;
            place-items: center;
            margin: 0 auto 15px;
            border-radius: 18px;
            color: var(--p-primary);
            background: #dbeafe;
            font-size: 27px;
        }

        .para-empty h4 {
            font-size: 17px;
            font-weight: 800;
        }

        .para-empty p {
            color: var(--p-muted);
            font-size: 12px;
            margin-bottom: 18px;
        }

        .para-information {
            display: flex;
            gap: 11px;
            align-items: flex-start;
            padding: 15px;
            margin-top: 25px;
            border: 1px solid #bfdbfe;
            border-radius: 11px;
            color: #1e40af;
            background: #eff6ff;
        }

        .para-information p {
            margin: 0;
            font-size: 11px;
            line-height: 1.6;
        }

        /* MODALES */
        .para-modal {
            width: min(850px, calc(100% - 30px));
            max-width: 850px;
            max-height: 90vh;
            padding: 0;
            border: 1px solid var(--p-border);
            border-radius: 18px;
            color: var(--p-text);
            background: var(--p-surface);
            overflow: auto;
        }

        .para-modal::backdrop {
            background: rgba(5, 12, 25, .78);
            backdrop-filter: blur(5px);
        }

        .para-modal-content {
            padding: 24px;
        }

        .para-modal-header {
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 15px;
            margin-bottom: 22px;
            padding-bottom: 17px;
            border-bottom: 1px solid var(--p-border);
        }

        .para-modal-heading {
            display: flex;
            align-items: center;
            gap: 13px;
        }

        .para-heading-icon {
            width: 45px;
            height: 45px;
            display: grid;
            place-items: center;
            border-radius: 13px;
            color: #2563eb;
            background: #dbeafe;
            font-size: 20px;
        }

        .para-modal-header h3 {
            margin: 0;
            font-size: 17px;
            font-weight: 850;
        }

        .para-modal-header p {
            margin: 5px 0 0;
            color: var(--p-muted);
            font-size: 11px;
        }

        .para-modal-close {
            width: 37px;
            height: 37px;
            border: 1px solid var(--p-border);
            border-radius: 10px;
            color: var(--p-text);
            background: var(--p-bg);
            cursor: pointer;
        }

        .para-form-grid {
            display: grid;
            grid-template-columns: repeat(2, minmax(0, 1fr));
            gap: 18px;
        }

        .para-field {
            display: flex;
            flex-direction: column;
            min-width: 0;
        }

        .para-field-full {
            grid-column: 1/-1;
        }

        .para-field>label {
            margin-bottom: 8px;
            color: var(--p-text);
            font-size: 12px;
            font-weight: 750;
        }

        .para-field>label span {
            color: #dc2626;
        }

        .para-field input:not([type=checkbox]):not([type=file]),
        .para-field select,
        .para-field textarea {
            width: 100%;
            min-height: 43px;
            padding: 11px 13px;
            border: 1px solid var(--p-border);
            border-radius: 9px;
            outline: none;
            color: var(--p-text);
            background: var(--p-bg);
            font: 12px "Segoe UI", Arial, sans-serif;
        }

        .para-field textarea {
            resize: vertical;
            min-height: 85px;
        }

        .para-field input:focus,
        .para-field select:focus,
        .para-field textarea:focus {
            border-color: var(--p-primary);
            box-shadow: 0 0 0 3px rgba(37, 99, 235, .1);
        }

        .para-field small {
            margin-top: 6px;
            color: var(--p-muted);
            font-size: 10px;
        }

        .para-upload-zone {
            display: flex;
            flex-direction: column;
            align-items: center;
            gap: 7px;
            padding: 23px;
            border: 2px dashed var(--p-border);
            border-radius: 13px;
            background: var(--p-bg);
            cursor: pointer;
            text-align: center;
        }

        .para-upload-zone i {
            color: var(--p-primary);
            font-size: 28px;
        }

        .para-upload-zone strong {
            font-size: 12px;
        }

        .para-upload-zone span {
            color: var(--p-muted);
            font-size: 10px;
        }

        .para-upload-zone input {
            max-width: 230px;
            font-size: 11px;
        }

        .para-current-image,
        .para-preview-container {
            display: flex;
            flex-direction: column;
            align-items: flex-start;
            gap: 8px;
            margin-top: 13px;
            color: var(--p-muted);
            font-size: 11px;
        }

        .para-current-image img,
        .para-preview-container img {
            width: 190px;
            height: 115px;
            object-fit: cover;
            border-radius: 11px;
            border: 1px solid var(--p-border);
        }

        .para-days {
            display: flex;
            flex-wrap: wrap;
            gap: 8px;
        }

        .para-day-option {
            position: relative;
            cursor: pointer;
        }

        .para-day-option input {
            position: absolute;
            opacity: 0;
        }

        .para-day-option span {
            display: block;
            padding: 9px 12px;
            border: 1px solid var(--p-border);
            border-radius: 8px;
            color: var(--p-muted);
            background: var(--p-bg);
            font-size: 11px;
        }

        .para-day-option input:checked+span {
            color: #1d4ed8;
            border-color: #93c5fd;
            background: #dbeafe;
        }

        .para-status-input {
            display: flex;
            align-items: center;
            gap: 13px;
            padding: 13px;
            border: 1px solid var(--p-border);
            border-radius: 10px;
            background: var(--p-bg);
        }

        .para-status-input>span {
            font-size: 12px;
            font-weight: 700;
        }

        .para-status-input small {
            display: block;
            font-weight: 400;
        }

        .para-switch {
            position: relative;
            display: inline-block;
            width: 43px;
            height: 24px;
            flex-shrink: 0;
        }

        .para-switch input {
            opacity: 0;
            width: 0;
            height: 0;
        }

        .para-switch-slider {
            position: absolute;
            inset: 0;
            border-radius: 30px;
            background: #cbd5e1;
            cursor: pointer;
            transition: .25s;
        }

        .para-switch-slider::before {
            content: "";
            position: absolute;
            width: 18px;
            height: 18px;
            left: 3px;
            top: 3px;
            border-radius: 50%;
            background: white;
            transition: .25s;
        }

        .para-switch input:checked+.para-switch-slider {
            background: #16a34a;
        }

        .para-switch input:checked+.para-switch-slider::before {
            transform: translateX(19px);
        }

        .para-form-footer {
            display: flex;
            flex-wrap: wrap;
            gap: 10px;
            margin-top: 23px;
            padding-top: 18px;
            border-top: 1px solid var(--p-border);
        }

        .para-secondary-btn {
            min-height: 43px;
            padding: 10px 17px;
            border: 1px solid var(--p-border);
            border-radius: 9px;
            color: var(--p-text);
            background: var(--p-bg);
            font-size: 12px;
            font-weight: 700;
            cursor: pointer;
        }

        /* INSCRIPTION */
        .para-inscription-info {
            display: flex;
            gap: 14px;
            padding: 16px;
            margin-bottom: 20px;
            border: 1px solid #bfdbfe;
            border-radius: 12px;
            background: #eff6ff;
        }

        .para-inscription-info-icon {
            width: 43px;
            height: 43px;
            display: grid;
            place-items: center;
            flex-shrink: 0;
            border-radius: 11px;
            color: #2563eb;
            background: #dbeafe;
        }

        .para-inscription-info-content>span {
            color: #2563eb;
            font-size: 9px;
            font-weight: 850;
        }

        .para-inscription-info h4 {
            margin: 5px 0 10px;
            color: #17243b;
            font-size: 16px;
        }

        .para-inscription-details {
            display: flex;
            flex-wrap: wrap;
            gap: 12px;
        }

        .para-inscription-details>span {
            display: flex;
            gap: 7px;
            color: #475569;
            font-size: 11px;
        }


        /* =========================================================
       THÈMES — FORMULAIRES, MODALES ET CARTES
       ========================================================= */

        /* Variables communes */
        .para-page,
        .para-modal {
            --p-primary: #2563eb;
            --p-text: #17243b;
            --p-muted: #718096;
            --p-border: #e2e8f0;
            --p-surface: #ffffff;
            --p-bg: #f1f5fb;
            --p-input-bg: #f1f5fb;
            --p-input-text: #17243b;
            --p-input-border: #cbd5e1;
            --p-option-bg: #ffffff;
            --p-option-text: #17243b;
            --p-info-bg: #eff6ff;
            --p-info-border: #bfdbfe;
            --p-info-text: #1e40af;
        }

        /* MODE CLAIR */
        html[data-app-theme="light"] .para-page,
        html[data-app-theme="light"] .para-modal {
            color-scheme: light;
        }

        /* MODE SOMBRE */
        html[data-app-theme="dark"] .para-page,
        html[data-app-theme="dark"] .para-modal {
            --p-primary: #60a5fa;
            --p-text: #e5eaf3;
            --p-muted: #a4b0c3;
            --p-border: #334155;
            --p-surface: #172235;
            --p-bg: #111c2e;
            --p-input-bg: #0f1b2d;
            --p-input-text: #e5eaf3;
            --p-input-border: #475569;
            --p-option-bg: #172235;
            --p-option-text: #e5eaf3;
            --p-info-bg: #172b47;
            --p-info-border: #29466c;
            --p-info-text: #bfdbfe;

            color-scheme: dark;
        }

        /* Fond et texte des fenêtres */
        html[data-app-theme="dark"] .para-modal {
            background: var(--p-surface) !important;
            color: var(--p-text) !important;
            border-color: var(--p-border) !important;
        }

        html[data-app-theme="dark"] .para-modal-content {
            background: var(--p-surface);
            color: var(--p-text);
        }

        html[data-app-theme="dark"] .para-modal-header {
            border-bottom-color: var(--p-border);
        }

        html[data-app-theme="dark"] .para-modal-header h3,
        html[data-app-theme="dark"] .para-modal-heading h3,
        html[data-app-theme="dark"] .para-field>label {
            color: var(--p-text) !important;
        }

        html[data-app-theme="dark"] .para-modal-header p,
        html[data-app-theme="dark"] .para-field small {
            color: var(--p-muted) !important;
        }

        /* Champs texte, listes, dates et zones de texte */
        html[data-app-theme="dark"] .para-field input:not([type="checkbox"]):not([type="file"]),
        html[data-app-theme="dark"] .para-field select,
        html[data-app-theme="dark"] .para-field textarea {
            color: var(--p-input-text) !important;
            background-color: var(--p-input-bg) !important;
            border-color: var(--p-input-border) !important;
            color-scheme: dark;
        }

        html[data-app-theme="dark"] .para-field input::placeholder,
        html[data-app-theme="dark"] .para-field textarea::placeholder {
            color: #8493a8 !important;
            opacity: 1;
        }

        html[data-app-theme="dark"] .para-field select option {
            color: var(--p-option-text) !important;
            background-color: var(--p-option-bg) !important;
        }

        html[data-app-theme="dark"] .para-field input:focus,
        html[data-app-theme="dark"] .para-field select:focus,
        html[data-app-theme="dark"] .para-field textarea:focus {
            border-color: #60a5fa !important;
            box-shadow: 0 0 0 3px rgba(96, 165, 250, .16) !important;
            outline: none;
        }

        /* Bouton fermer */
        html[data-app-theme="dark"] .para-modal-close {
            color: var(--p-text);
            background: var(--p-bg);
            border-color: var(--p-border);
        }

        /* Zone d'importation d'image */
        html[data-app-theme="dark"] .para-upload-zone {
            color: var(--p-text);
            background: #111c2e;
            border-color: #475569;
        }

        html[data-app-theme="dark"] .para-upload-zone strong {
            color: #e5eaf3;
        }

        html[data-app-theme="dark"] .para-upload-zone span {
            color: #a4b0c3;
        }

        html[data-app-theme="dark"] .para-upload-zone input {
            color: #e5eaf3;
        }

        html[data-app-theme="dark"] .para-current-image,
        html[data-app-theme="dark"] .para-preview-container {
            color: #a4b0c3;
        }

        /* Sélection des jours */
        html[data-app-theme="dark"] .para-day-option span {
            color: #cbd5e1;
            background: #111c2e;
            border-color: #475569;
        }

        html[data-app-theme="dark"] .para-day-option input:checked+span {
            color: #bfdbfe;
            background: #1e3a5f;
            border-color: #3b82f6;
        }

        /* Statut de l'activité */
        html[data-app-theme="dark"] .para-status-input {
            color: var(--p-text);
            background: #111c2e;
            border-color: #334155;
        }

        html[data-app-theme="dark"] .para-status-input>span {
            color: #e5eaf3;
        }

        html[data-app-theme="dark"] .para-status-input small {
            color: #a4b0c3;
        }

        /* Informations de l'activité dans le formulaire d'inscription */
        html[data-app-theme="dark"] .para-inscription-info {
            background: #172b47 !important;
            border-color: #29466c !important;
        }

        html[data-app-theme="dark"] .para-inscription-info h4 {
            color: #e5eaf3 !important;
        }

        html[data-app-theme="dark"] .para-inscription-info-content>span {
            color: #93c5fd !important;
        }

        html[data-app-theme="dark"] .para-inscription-details>span {
            color: #cbd5e1 !important;
        }

        html[data-app-theme="dark"] .para-inscription-info-icon {
            color: #93c5fd;
            background: #1e3a5f;
        }

        /* Boutons secondaires */
        html[data-app-theme="dark"] .para-secondary-btn {
            color: #e5eaf3;
            background: #26364d;
            border-color: #475569;
        }

        html[data-app-theme="dark"] .para-secondary-btn:hover {
            background: #334155;
        }

        /* Boutons d'en-tête */
        html[data-app-theme="dark"] .para-inscriptions-btn {
            color: #bfdbfe !important;
            background: #172b47;
            border-color: #29466c;
        }

        /* Bloc d'information */
        html[data-app-theme="dark"] .para-information {
            color: #bfdbfe;
            background: #172b47;
            border-color: #29466c;
        }

        /* Alertes */
        html[data-app-theme="dark"] .para-alert-success {
            color: #bbf7d0;
            background: #123525;
            border-color: #166534;
        }

        html[data-app-theme="dark"] .para-alert-error {
            color: #fecaca;
            background: #451a1a;
            border-color: #991b1b;
        }

        /* Cartes statistiques */
        html[data-app-theme="dark"] .para-stat-card {
            background: #172235;
            border-color: #334155;
        }

        html[data-app-theme="dark"] .stat-blue {
            color: #93c5fd;
            background: #1e3a5f;
        }

        html[data-app-theme="dark"] .stat-green {
            color: #86efac;
            background: #143b2b;
        }

        html[data-app-theme="dark"] .stat-orange {
            color: #fdba74;
            background: #452b17;
        }

        /* Carte vide */
        html[data-app-theme="dark"] .para-empty {
            background: #172235;
            border-color: #475569;
        }

        html[data-app-theme="dark"] .para-empty-icon {
            color: #93c5fd;
            background: #1e3a5f;
        }

        html[data-app-theme="dark"] .para-empty h4 {
            color: #e5eaf3;
        }

        html[data-app-theme="dark"] .para-empty p {
            color: #a4b0c3;
        }

        /* =========================================================
       THÈME ULTRA PRO
       ========================================================= */
        html[data-app-theme="ultra-pro"] .para-page,
        html[data-app-theme="ultra-pro"] .para-modal {
            --p-primary: #60a5fa;
        }

        /* =========================================================
       THÈME ÉMERAUDE
       ========================================================= */
        html[data-app-theme="emerald"] .para-page,
        html[data-app-theme="emerald"] .para-modal {
            --p-primary: #059669;
        }

        /* =========================================================
       THÈME CRÈME PRESTIGE
       ========================================================= */
        html[data-app-theme="warm"] .para-page,
        html[data-app-theme="warm"] .para-modal {
            --p-primary: #d97706;
        }

        /* =========================================================
       RESPONSIVE
       ========================================================= */
        @media(max-width:900px) {
            .para-activities-grid {
                grid-template-columns: 1fr;
            }
        }

        @media(max-width:650px) {
            .para-header {
                align-items: flex-start;
                flex-direction: column;
            }

            .para-header-actions {
                width: 100%;
                flex-direction: column;
            }

            .para-header-actions>* {
                width: 100%;
            }

            .para-stats {
                grid-template-columns: 1fr;
                gap: 10px;
            }

            .para-stat-card {
                min-height: 75px;
            }

            .para-form-grid {
                grid-template-columns: 1fr;
            }

            .para-field-full {
                grid-column: auto;
            }

            .para-modal {
                max-height: 94vh;
            }

            .para-modal-content {
                padding: 16px;
            }

            .para-activity-actions {
                flex-direction: row;
            }

            .para-action-btn {
                flex: 1 1 auto;
            }

            .para-activity-actions form {
                flex: 1 1 auto;
            }

            .para-activity-actions form button {
                width: 100%;
            }
        }


        /* RESPONSIVE */
        @media(max-width:900px) {
            .para-activities-grid {
                grid-template-columns: 1fr;
            }
        }

        @media(max-width:650px) {
            .para-header {
                align-items: flex-start;
                flex-direction: column;
            }

            .para-header-actions {
                width: 100%;
                flex-direction: column;
            }

            .para-header-actions>* {
                width: 100%;
            }

            .para-stats {
                grid-template-columns: 1fr;
                gap: 10px;
            }

            .para-stat-card {
                min-height: 75px;
            }

            .para-form-grid {
                grid-template-columns: 1fr;
            }

            .para-field-full {
                grid-column: auto;
            }

            .para-modal {
                max-height: 94vh;
            }

            .para-modal-content {
                padding: 16px;
            }

            .para-activity-actions {
                flex-direction: row;
            }

            .para-action-btn {
                flex: 1 1 auto;
            }

            .para-activity-actions form {
                flex: 1 1 auto;
            }

            .para-activity-actions form button {
                width: 100%;
            }
        }
    </style>

    <script>
        function ouvrirModal() {
            const modal = document.getElementById('paraModal');
            if (modal && !modal.open) modal.showModal();
        }

        function fermerModal() {
            const modal = document.getElementById('paraModal');
            if (modal && modal.open) modal.close();

            const url = new URL(window.location.href);

            if (url.pathname.includes('/config/parascolaires/')) {
                window.location.href = "{{ route('config.parascolaires') }}";
            }
        }

        function ouvrirInscription(id, nom, tarif, periodicite) {
            const modal = document.getElementById('inscriptionModal');
            if (!modal) return;

            document.getElementById('inscription_activite_id').value = id;
            document.getElementById('inscription_activite_nom').textContent = nom;

            let tarifTexte = 'Tarif non défini';

            if (periodicite === 'Gratuit') {
                tarifTexte = 'Gratuit';
            } else if (tarif !== null && tarif !== '') {
                tarifTexte = Number(tarif).toLocaleString('fr-FR') + ' Ar';
                if (periodicite) tarifTexte += ' / ' + periodicite;
            }

            document.getElementById('inscription_activite_tarif').textContent = tarifTexte;
            document.getElementById('inscription_activite_periodicite').textContent =
                periodicite || 'Périodicité non définie';

            if (!modal.open) modal.showModal();
        }

        function fermerInscription() {
            const modal = document.getElementById('inscriptionModal');
            if (modal && modal.open) modal.close();
        }

        document.addEventListener('DOMContentLoaded', function() {
            const modalActivite = document.getElementById('paraModal');
            const modalInscription = document.getElementById('inscriptionModal');

            [modalActivite, modalInscription].forEach(function(modal) {
                if (!modal) return;

                modal.addEventListener('click', function(event) {
                    if (event.target === modal) modal.close();
                });
            });

            const imageInput = document.getElementById('image');
            const preview = document.getElementById('paraImagePreview');
            const previewContainer = document.getElementById('paraPreviewContainer');

            if (imageInput) {
                imageInput.addEventListener('change', function() {
                    if (!this.files || !this.files[0]) {
                        previewContainer.style.display = 'none';
                        preview.src = '';
                        return;
                    }

                    const fichier = this.files[0];

                    if (fichier.size > 4 * 1024 * 1024) {
                        alert('L’image ne doit pas dépasser 4 Mo.');
                        this.value = '';
                        previewContainer.style.display = 'none';
                        return;
                    }

                    preview.src = URL.createObjectURL(fichier);
                    previewContainer.style.display = 'flex';
                });
            }

            @if ($activiteInscriptionEnErreur)
                ouvrirInscription(
                    @js($activiteInscriptionEnErreur->id),
                    @js($activiteInscriptionEnErreur->nom),
                    @js($activiteInscriptionEnErreur->tarif_indicatif),
                    @js($activiteInscriptionEnErreur->periodicite)
                );
            @elseif ($edition || $errors->any())
                ouvrirModal();
            @endif
        });
    </script>

@endsection
