@extends('layouts.app')

@section('content')

    @php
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
        $nombreEleves = $parent->eleves->count();

        $nomAnnee = data_get($anneeActive, 'nom') ?? (data_get($anneeActive, 'libelle') ?? 'Année scolaire active');
    @endphp

    <div class="parent-para-page">

        {{-- EN-TÊTE --}}
        <div class="parent-para-header">
            <div>
                <div class="parent-para-eyebrow">
                    <i class="bi bi-stars"></i>
                    ESPACE PARENT
                </div>

                <h2>Activités parascolaires</h2>

                <p>
                    Découvrez les activités proposées par l'établissement
                    et inscrivez vos enfants.
                </p>
            </div>

            <a href="{{ route('parent.activites.demandes') }}" class="parent-history-btn">
                <i class="bi bi-clock-history"></i>
                Mes demandes d'inscription
            </a>
        </div>

        {{-- ANNÉE SCOLAIRE --}}
        <div class="parent-school-year">
            <div class="parent-year-icon">
                <i class="bi bi-calendar2-check-fill"></i>
            </div>

            <div>
                <span>ANNÉE SCOLAIRE</span>
                <strong>{{ $nomAnnee }}</strong>
                <small>
                    @if ($anneeActive)
                        Les demandes d'inscription sont ouvertes selon les activités disponibles.
                    @else
                        Aucune année scolaire active pour le moment.
                    @endif
                </small>
            </div>

            <div class="parent-year-status">
                <i class="bi bi-circle-fill"></i>
                {{ $anneeActive ? 'Année active' : 'Non disponible' }}
            </div>
        </div>

        {{-- MESSAGES --}}
        @if (session('success'))
            <div class="parent-para-alert alert-success">
                <i class="bi bi-check-circle-fill"></i>
                <span>{{ session('success') }}</span>
            </div>
        @endif

        @if (session('error'))
            <div class="parent-para-alert alert-error">
                <i class="bi bi-exclamation-triangle-fill"></i>
                <span>{{ session('error') }}</span>
            </div>
        @endif

        @if ($errors->any())
            <div class="parent-para-alert alert-error">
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
        <div class="parent-para-stats">

            <div class="parent-stat-card">
                <div class="parent-stat-icon stat-blue">
                    <i class="bi bi-grid-fill"></i>
                </div>
                <div>
                    <span>Activités proposées</span>
                    <strong>{{ $nombreActivites }}</strong>
                </div>
            </div>

            <div class="parent-stat-card">
                <div class="parent-stat-icon stat-green">
                    <i class="bi bi-people-fill"></i>
                </div>
                <div>
                    <span>Mes enfants</span>
                    <strong>{{ $nombreEleves }}</strong>
                </div>
            </div>

            <div class="parent-stat-card">
                <div class="parent-stat-icon stat-orange">
                    <i class="bi bi-calendar-check-fill"></i>
                </div>
                <div>
                    <span>Année scolaire</span>
                    <strong class="parent-stat-year">
                        {{ $anneeActive ? 'Active' : 'Inactive' }}
                    </strong>
                </div>
            </div>

        </div>

        {{-- TITRE DE LA LISTE --}}
        <section class="parent-para-list">

            <div class="parent-section-heading">
                <div>
                    <span class="parent-section-kicker">
                        DÉCOUVRIR ET PARTICIPER
                    </span>

                    <h3>
                        <i class="bi bi-collection-fill"></i>
                        Activités disponibles
                    </h3>

                    <p>
                        {{ $nombreActivites }}
                        activité(s) proposée(s) par votre établissement.
                    </p>
                </div>
            </div>

            {{-- AUCUNE ACTIVITÉ --}}
            @if ($activites->isEmpty())
                <div class="parent-para-empty">
                    <div class="parent-empty-icon">
                        <i class="bi bi-stars"></i>
                    </div>

                    <h4>Aucune activité disponible</h4>

                    <p>
                        Les activités parascolaires seront affichées ici
                        dès qu'elles seront proposées par l'établissement.
                    </p>
                </div>
            @else
                <div class="parent-activities-grid">

                    @foreach ($activites as $activite)
                        <article class="parent-activity-card"
                            style="--parent-activity-bg:
                        {{ $activite->image ? "url('" . asset('storage/' . $activite->image) . "')" : 'none' }}">

                            <div class="parent-card-overlay"></div>

                            <div class="parent-card-inner">

                                {{-- HAUT DE CARTE --}}
                                <div class="parent-activity-top">

                                    <div class="parent-activity-icon">
                                        <i class="bi bi-stars"></i>
                                    </div>

                                    <span
                                        class="parent-status-badge
                                    {{ $activite->actif ? 'status-active' : 'status-inactive' }}">

                                        <i
                                            class="bi {{ $activite->actif ? 'bi-check-circle-fill' : 'bi-pause-circle-fill' }}"></i>

                                        {{ $activite->actif ? 'Disponible' : 'Inactive' }}
                                    </span>

                                </div>

                                {{-- INFORMATIONS --}}
                                <div class="parent-activity-content">

                                    <span class="parent-category">
                                        {{ $activite->categorie }}
                                    </span>

                                    <h4>{{ $activite->nom }}</h4>

                                    <p class="parent-activity-description">
                                        {{ $activite->description ?: 'Aucune description renseignée.' }}
                                    </p>

                                    <div class="parent-activity-details">

                                        {{-- JOURS --}}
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

                                        {{-- HORAIRES --}}
                                        <div>
                                            <i class="bi bi-clock"></i>

                                            <span>
                                                @if ($activite->heure_debut && $activite->heure_fin)
                                                    {{ substr($activite->heure_debut, 0, 5) }}
                                                    –
                                                    {{ substr($activite->heure_fin, 0, 5) }}
                                                @else
                                                    Horaires non définis
                                                @endif
                                            </span>
                                        </div>

                                        {{-- TARIF --}}
                                        <div>
                                            <i class="bi bi-cash-stack"></i>

                                            <span>
                                                @if ($activite->periodicite === 'Gratuit')
                                                    Gratuit
                                                @elseif ($activite->tarif_indicatif !== null)
                                                    {{ number_format((float) $activite->tarif_indicatif, 0, ',', ' ') }}
                                                    Ar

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

                                {{-- INSCRIPTION PARENT --}}
                                <div class="parent-activity-actions">

                                    @if ($activite->actif && $anneeActive && $parent->eleves->isNotEmpty())
                                        <form action="{{ route('parent.activites.store') }}" method="POST"
                                            class="parent-inscription-form">

                                            @csrf

                                            <input type="hidden" name="activite_parascolaire_id"
                                                value="{{ $activite->id }}">

                                            <div class="parent-child-select">
                                                <label for="eleve_{{ $activite->id }}">
                                                    <i class="bi bi-person-fill"></i>
                                                    Choisir votre enfant
                                                </label>

                                                <select name="eleve_id" id="eleve_{{ $activite->id }}" required>

                                                    <option value="">
                                                        Sélectionner un élève
                                                    </option>

                                                    @foreach ($parent->eleves as $eleve)
                                                        <option value="{{ $eleve->id }}" @selected((string) old('eleve_id') === (string) $eleve->id)>

                                                            {{ $eleve->nom }}
                                                            {{ $eleve->prenom }}

                                                            @if ($eleve->matricule)
                                                                — {{ $eleve->matricule }}
                                                            @endif

                                                        </option>
                                                    @endforeach

                                                </select>
                                            </div>

                                            <button type="submit" class="parent-register-btn">

                                                <i class="bi bi-person-plus-fill"></i>
                                                Demander l'inscription
                                            </button>

                                        </form>
                                    @elseif (!$activite->actif)
                                        <div class="parent-unavailable">
                                            <i class="bi bi-pause-circle-fill"></i>
                                            Cette activité n'est pas disponible actuellement.
                                        </div>
                                    @elseif (!$anneeActive)
                                        <div class="parent-unavailable">
                                            <i class="bi bi-calendar-x"></i>
                                            Aucune année scolaire active.
                                        </div>
                                    @else
                                        <div class="parent-unavailable">
                                            <i class="bi bi-people-fill"></i>
                                            Aucun enfant associé à votre compte.
                                        </div>
                                    @endif

                                </div>

                            </div>
                        </article>
                    @endforeach

                </div>
            @endif

        </section>

        {{-- INFORMATION --}}
        <div class="parent-para-information">
            <i class="bi bi-info-circle-fill"></i>

            <p>
                <strong>Information :</strong>
                les tarifs affichés sont indicatifs. Une demande d'inscription
                doit être envoyée pour chaque enfant et chaque activité.
                Vous pouvez suivre l'évolution de vos demandes dans
                <strong>Mes demandes d'inscription</strong>.
            </p>
        </div>

    </div>

    <style>
        .parent-para-page {
            --pp-primary: #2563eb;
            --pp-text: #17243b;
            --pp-muted: #718096;
            --pp-border: #e2e8f0;
            --pp-surface: #ffffff;
            --pp-bg: #f1f5fb;

            width: 100%;
            color: var(--pp-text);
            font-family: "Segoe UI", Arial, sans-serif;
        }

        .parent-para-page *,
        .parent-para-page *::before,
        .parent-para-page *::after {
            box-sizing: border-box;
        }

        /* EN-TÊTE */

        .parent-para-header {
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 20px;
            margin-bottom: 24px;
        }

        .parent-para-eyebrow {
            color: var(--pp-primary);
            font-size: 10px;
            font-weight: 850;
            letter-spacing: 1.7px;
            margin-bottom: 8px;
        }

        .parent-para-header h2 {
            margin: 0;
            color: var(--pp-text);
            font-size: 26px;
            font-weight: 850;
            letter-spacing: -.5px;
        }

        .parent-para-header p {
            color: var(--pp-muted);
            font-size: 13px;
            margin: 7px 0 0;
        }

        .parent-history-btn {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 9px;
            min-height: 43px;
            padding: 11px 17px;
            border: 1px solid #bfdbfe;
            border-radius: 10px;
            color: #1d4ed8 !important;
            background: #eff6ff;
            font-size: 12px;
            font-weight: 750;
            text-decoration: none;
            transition: .2s ease;
            white-space: nowrap;
        }

        .parent-history-btn:hover {
            transform: translateY(-2px);
            background: #dbeafe;
        }

        /* ANNÉE SCOLAIRE */

        .parent-school-year {
            display: flex;
            align-items: center;
            gap: 15px;
            padding: 17px 19px;
            margin-bottom: 20px;
            border: 1px solid var(--pp-border);
            border-radius: 15px;
            background: var(--pp-surface);
            box-shadow: 0 5px 18px rgba(15, 23, 42, .04);
        }

        .parent-year-icon {
            width: 47px;
            height: 47px;
            display: grid;
            place-items: center;
            flex-shrink: 0;
            border-radius: 14px;
            color: #2563eb;
            background: #dbeafe;
            font-size: 20px;
        }

        .parent-school-year>div:nth-child(2) {
            flex: 1;
        }

        .parent-school-year>div:nth-child(2) span {
            display: block;
            color: var(--pp-muted);
            font-size: 9px;
            font-weight: 850;
            letter-spacing: 1.2px;
        }

        .parent-school-year strong {
            display: block;
            margin-top: 3px;
            font-size: 15px;
            font-weight: 850;
        }

        .parent-school-year small {
            display: block;
            margin-top: 4px;
            color: var(--pp-muted);
            font-size: 10px;
        }

        .parent-year-status {
            display: inline-flex;
            align-items: center;
            gap: 7px;
            padding: 8px 11px;
            border-radius: 30px;
            color: {{ $anneeActive ? '#15803d' : '#b45309' }};
            background: {{ $anneeActive ? '#dcfce7' : '#ffedd5' }};
            font-size: 10px;
            font-weight: 800;
            white-space: nowrap;
        }

        .parent-year-status i {
            font-size: 7px;
        }

        /* ALERTES */

        .parent-para-alert {
            display: flex;
            align-items: flex-start;
            gap: 11px;
            padding: 14px 16px;
            border-radius: 11px;
            margin-bottom: 18px;
            font-size: 13px;
        }

        .parent-para-alert>i {
            margin-top: 1px;
        }

        .parent-para-alert ul {
            margin: 7px 0 0;
            padding-left: 18px;
        }

        .alert-success {
            color: #166534;
            background: #dcfce7;
            border: 1px solid #bbf7d0;
        }

        .alert-error {
            color: #991b1b;
            background: #fee2e2;
            border: 1px solid #fecaca;
        }

        /* STATISTIQUES */

        .parent-para-stats {
            display: grid;
            grid-template-columns: repeat(3, minmax(0, 1fr));
            gap: 16px;
            margin-bottom: 28px;
        }

        .parent-stat-card {
            display: flex;
            align-items: center;
            gap: 14px;
            min-height: 100px;
            padding: 19px;
            background: var(--pp-surface);
            border: 1px solid var(--pp-border);
            border-radius: 16px;
            box-shadow: 0 5px 18px rgba(15, 23, 42, .04);
        }

        .parent-stat-icon {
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

        .parent-stat-card span {
            display: block;
            color: var(--pp-muted);
            font-size: 11px;
            font-weight: 650;
        }

        .parent-stat-card strong {
            display: block;
            margin-top: 5px;
            font-size: 27px;
            font-weight: 850;
        }

        .parent-stat-card .parent-stat-year {
            font-size: 19px;
        }

        /* TITRE */

        .parent-section-heading {
            margin-bottom: 17px;
        }

        .parent-section-kicker {
            color: var(--pp-primary);
            font-size: 9px;
            font-weight: 850;
            letter-spacing: 1.5px;
        }

        .parent-section-heading h3 {
            margin: 5px 0;
            font-size: 18px;
            font-weight: 850;
        }

        .parent-section-heading h3 i {
            color: var(--pp-primary);
        }

        .parent-section-heading p {
            margin: 0;
            color: var(--pp-muted);
            font-size: 11px;
        }

        /* GRILLE */

        .parent-activities-grid {
            display: grid;
            grid-template-columns: repeat(2, minmax(0, 1fr));
            gap: 18px;
        }

        /* CARTES IDENTIQUES AU DESIGN ADMIN */

        .parent-activity-card {
            position: relative;
            min-width: 0;
            min-height: 420px;
            border-radius: 18px;
            overflow: hidden;
            isolation: isolate;
            background: #10213b;
            box-shadow: 0 8px 24px rgba(15, 23, 42, .12);
            transition: transform .25s ease, box-shadow .25s ease;
        }

        .parent-activity-card::before {
            content: "";
            position: absolute;
            inset: 0;
            z-index: -2;
            background-image: var(--parent-activity-bg);
            background-size: cover;
            background-position: center;
            transition: transform .55s ease;
        }

        .parent-activity-card:hover::before {
            transform: scale(1.06);
        }

        .parent-activity-card:hover {
            transform: translateY(-4px);
            box-shadow: 0 15px 32px rgba(15, 23, 42, .2);
        }

        .parent-card-overlay {
            position: absolute;
            inset: 0;
            z-index: -1;
            background: linear-gradient(180deg,
                    rgba(7, 18, 37, .38) 0%,
                    rgba(7, 18, 37, .52) 35%,
                    rgba(7, 18, 37, .96) 100%);
        }

        .parent-card-inner {
            position: relative;
            z-index: 1;
            min-height: 420px;
            display: flex;
            flex-direction: column;
            padding: 19px;
        }

        .parent-activity-top {
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 10px;
            margin-bottom: 25px;
        }

        .parent-activity-icon {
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

        .parent-status-badge {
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

        .parent-activity-content {
            flex: 1;
        }

        .parent-category {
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

        .parent-activity-content h4 {
            margin: 12px 0 7px;
            color: white;
            font-size: 22px;
            font-weight: 850;
            letter-spacing: -.3px;
        }

        .parent-activity-description {
            min-height: 34px;
            margin: 0 0 16px;
            color: rgba(255, 255, 255, .82);
            font-size: 11px;
            line-height: 1.65;
        }

        .parent-activity-details {
            display: flex;
            flex-direction: column;
            gap: 10px;
            padding: 14px 0;
            border-top: 1px solid rgba(255, 255, 255, .2);
        }

        .parent-activity-details>div {
            display: flex;
            align-items: flex-start;
            gap: 10px;
            color: rgba(255, 255, 255, .9);
            font-size: 11px;
            line-height: 1.5;
        }

        .parent-activity-details i {
            width: 16px;
            color: #93c5fd;
            font-size: 14px;
            flex-shrink: 0;
        }

        /* FORMULAIRE PARENT */

        .parent-activity-actions {
            padding-top: 14px;
            margin-top: 8px;
            border-top: 1px solid rgba(255, 255, 255, .2);
        }

        .parent-inscription-form {
            display: flex;
            flex-direction: column;
            gap: 11px;
        }

        .parent-child-select label {
            display: block;
            margin-bottom: 7px;
            color: #dbeafe;
            font-size: 11px;
            font-weight: 750;
        }

        .parent-child-select label i {
            margin-right: 5px;
            color: #93c5fd;
        }

        .parent-child-select select {
            width: 100%;
            min-height: 42px;
            padding: 9px 12px;
            border: 1px solid rgba(255, 255, 255, .25);
            border-radius: 9px;
            outline: none;
            color: #17243b;
            background: #fff;
            font-size: 12px;
        }

        .parent-child-select select:focus {
            border-color: #93c5fd;
            box-shadow: 0 0 0 3px rgba(147, 197, 253, .2);
        }

        .parent-register-btn {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 8px;
            width: 100%;
            min-height: 40px;
            padding: 10px 14px;
            border: 1px solid rgba(110, 231, 183, .3);
            border-radius: 9px;
            color: #bbf7d0;
            background: rgba(5, 150, 105, .48);
            font-size: 11px;
            font-weight: 850;
            cursor: pointer;
            transition: .2s ease;
        }

        .parent-register-btn:hover {
            transform: translateY(-2px);
            filter: brightness(1.12);
            background: rgba(5, 150, 105, .7);
        }

        .parent-unavailable {
            display: flex;
            align-items: flex-start;
            gap: 9px;
            padding: 11px;
            border: 1px solid rgba(253, 230, 138, .25);
            border-radius: 9px;
            color: #fde68a;
            background: rgba(146, 64, 14, .35);
            font-size: 11px;
            line-height: 1.5;
        }

        /* VIDE */

        .parent-para-empty {
            padding: 48px 20px;
            text-align: center;
            background: var(--pp-surface);
            border: 1px dashed var(--pp-border);
            border-radius: 16px;
        }

        .parent-empty-icon {
            width: 65px;
            height: 65px;
            display: grid;
            place-items: center;
            margin: 0 auto 15px;
            border-radius: 18px;
            color: var(--pp-primary);
            background: #dbeafe;
            font-size: 27px;
        }

        .parent-para-empty h4 {
            font-size: 17px;
            font-weight: 800;
        }

        .parent-para-empty p {
            color: var(--pp-muted);
            font-size: 12px;
            margin-bottom: 0;
        }

        /* INFORMATION */

        .parent-para-information {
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

        .parent-para-information>i {
            flex-shrink: 0;
        }

        .parent-para-information p {
            margin: 0;
            font-size: 11px;
            line-height: 1.6;
        }

        /* THÈME SOMBRE */

        html[data-app-theme="dark"] .parent-para-page {
            --pp-text: #e5eaf3;
            --pp-muted: #a4b0c3;
            --pp-border: #334155;
            --pp-surface: #172235;
            --pp-bg: #111c2e;
        }

        html[data-app-theme="dark"] .parent-history-btn {
            color: #bfdbfe !important;
            background: #172b47;
            border-color: #29466c;
        }

        html[data-app-theme="dark"] .parent-para-information {
            color: #bfdbfe;
            background: #172b47;
            border-color: #29466c;
        }

        html[data-app-theme="dark"] .parent-year-icon {
            color: #bfdbfe;
            background: #1e3a5f;
        }

        /* ULTRA PRO */

        html[data-app-theme="ultra-pro"] .parent-para-page {
            --pp-primary: #60a5fa;
        }

        /* ÉMERAUDE */

        html[data-app-theme="emerald"] .parent-para-page {
            --pp-primary: #059669;
        }

        /* CRÈME / WARM */

        html[data-app-theme="warm"] .parent-para-page {
            --pp-primary: #d97706;
        }

        /* RESPONSIVE */

        @media (max-width: 900px) {
            .parent-activities-grid {
                grid-template-columns: 1fr;
            }
        }

        @media (max-width: 650px) {
            .parent-para-header {
                align-items: flex-start;
                flex-direction: column;
            }

            .parent-history-btn {
                width: 100%;
            }

            .parent-para-stats {
                grid-template-columns: 1fr;
                gap: 10px;
            }

            .parent-stat-card {
                min-height: 75px;
            }

            .parent-school-year {
                align-items: flex-start;
                flex-wrap: wrap;
            }

            .parent-year-status {
                margin-left: 62px;
            }

            .parent-activity-card,
            .parent-card-inner {
                min-height: 420px;
            }
        }
    </style>

@endsection
