@extends('layouts.app')

@section('content')
    <div class="annee-edit-page">

        {{-- EN-TÊTE --}}
        <div class="annee-edit-header">
            <div class="annee-edit-heading">
                <div class="annee-edit-icon">
                    <i class="bi bi-pencil-square"></i>
                </div>
                <div>
                    <div class="annee-edit-eyebrow">CONFIGURATION DE L'ÉTABLISSEMENT</div>
                    <h2>Modifier l'année scolaire</h2>
                    <p>Actualisez les informations et les dates de la période scolaire.</p>
                </div>
            </div>

            <a href="{{ route('config.annees-scolaires.index') }}" class="annee-edit-back">
                <i class="bi bi-arrow-left"></i>
                Retour à la liste
            </a>
        </div>

        {{-- CARTE FORMULAIRE --}}
        <div class="annee-edit-card">

            <div class="annee-edit-card-header">
                <div class="annee-edit-card-title">
                    <div class="annee-edit-card-icon">
                        <i class="bi bi-calendar3"></i>
                    </div>
                    <div>
                        <span>MODIFICATION EN COURS</span>
                        <h5>{{ $anneeScolaire->nom }}</h5>
                    </div>
                </div>

                @if ($anneeScolaire->active)
                    <span class="annee-edit-status status-current">
                        <span class="status-dot"></span>
                        Année en cours
                    </span>
                @else
                    <span class="annee-edit-status status-disabled">
                        <span class="status-dot"></span>
                        Année inactive
                    </span>
                @endif
            </div>

            <div class="annee-edit-card-body">

                {{-- ERREURS --}}
                @if ($errors->any())
                    <div class="annee-edit-errors">
                        <div class="annee-edit-errors-title">
                            <i class="bi bi-exclamation-triangle-fill"></i>
                            Veuillez corriger les erreurs suivantes :
                        </div>

                        <ul>
                            @foreach ($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                @endif

                <div class="annee-edit-section-title">
                    <i class="bi bi-info-circle"></i>
                    Informations de l'année scolaire
                </div>

                <form action="{{ route('config.annees-scolaires.update', $anneeScolaire) }}" method="POST"
                    id="anneeEditForm">
                    @csrf
                    @method('PUT')

                    <div class="annee-edit-form-grid">

                        {{-- NOM --}}
                        <div class="annee-edit-field">
                            <label for="nom">
                                <i class="bi bi-calendar3"></i>
                                Année scolaire
                                <span class="required-star">*</span>
                            </label>

                            <input type="text" id="nom" name="nom" class="@error('nom') is-invalid @enderror"
                                value="{{ old('nom', $anneeScolaire->nom) }}" placeholder="Ex : 2026-2027" required>

                            @error('nom')
                                <div class="annee-edit-invalid">{{ $message }}</div>
                            @enderror

                            <small>Exemple : 2026-2027</small>
                        </div>

                        {{-- DATE DÉBUT --}}
                        <div class="annee-edit-field">
                            <label for="date_debut">
                                <i class="bi bi-calendar-event"></i>
                                Date de début
                                <span class="required-star">*</span>
                            </label>

                            <input type="date" id="date_debut" name="date_debut"
                                class="@error('date_debut') is-invalid @enderror"
                                value="{{ old('date_debut', $anneeScolaire->date_debut->format('Y-m-d')) }}" required>

                            @error('date_debut')
                                <div class="annee-edit-invalid">{{ $message }}</div>
                            @enderror

                            <small>Premier jour de l'année scolaire.</small>
                        </div>

                        {{-- DATE FIN --}}
                        <div class="annee-edit-field">
                            <label for="date_fin">
                                <i class="bi bi-calendar-check"></i>
                                Date de fin
                                <span class="required-star">*</span>
                            </label>

                            <input type="date" id="date_fin" name="date_fin"
                                class="@error('date_fin') is-invalid @enderror"
                                value="{{ old('date_fin', $anneeScolaire->date_fin->format('Y-m-d')) }}" required>

                            @error('date_fin')
                                <div class="annee-edit-invalid">{{ $message }}</div>
                            @enderror

                            <small>Dernier jour de l'année scolaire.</small>
                        </div>

                    </div>

                    {{-- APERÇU DE LA PÉRIODE --}}
                    <div class="annee-edit-preview">
                        <div class="annee-edit-preview-heading">
                            <i class="bi bi-calendar-range"></i>
                            Aperçu de la période scolaire
                        </div>

                        <div class="annee-edit-preview-content">
                            <div class="annee-edit-preview-date">
                                <span class="preview-dot preview-start"></span>
                                <div>
                                    <small>Début</small>
                                    <strong id="previewDebut">--/--/----</strong>
                                </div>
                            </div>

                            <div class="annee-edit-preview-line">
                                <i class="bi bi-arrow-right"></i>
                            </div>

                            <div class="annee-edit-preview-date">
                                <span class="preview-dot preview-end"></span>
                                <div>
                                    <small>Fin</small>
                                    <strong id="previewFin">--/--/----</strong>
                                </div>
                            </div>
                        </div>

                        <div id="dateWarning" class="annee-edit-date-warning" style="display:none;">
                            <i class="bi bi-exclamation-circle"></i>
                            La date de fin doit être postérieure à la date de début.
                        </div>

                        <div id="dateSuccess" class="annee-edit-date-success" style="display:none;">
                            <i class="bi bi-check-circle"></i>
                            La période scolaire est cohérente.
                        </div>
                    </div>

                    {{-- INFORMATION --}}
                    <div class="annee-edit-info">
                        <div class="annee-edit-info-icon">
                            <i class="bi bi-lightbulb"></i>
                        </div>
                        <div>
                            <strong>Information importante</strong>
                            <p>
                                La date de fin doit être postérieure à la date de début.
                                Vérifiez les dates avant d'enregistrer les modifications.
                            </p>
                        </div>
                    </div>

                    {{-- BOUTONS --}}
                    <div class="annee-edit-actions">
                        <button type="submit" class="annee-edit-btn btn-save" id="saveAnneeBtn">
                            <i class="bi bi-save"></i>
                            Enregistrer les modifications
                        </button>

                        <a href="{{ route('config.annees-scolaires.index') }}" class="annee-edit-btn btn-cancel">
                            <i class="bi bi-x-circle"></i>
                            Annuler
                        </a>
                    </div>

                </form>
            </div>
        </div>
    </div>

    <style>
        /* =========================================
       MODIFICATION ANNÉE SCOLAIRE - PREMIUM
    ========================================= */

        .annee-edit-page {
            --edit-primary: #2563eb;
            --edit-text: #24344d;
            --edit-muted: #718096;
            --edit-border: #e5eaf2;
            --edit-surface: #ffffff;
            --edit-background: #f5f7fb;

            color: var(--edit-text);
            padding-bottom: 30px;
        }

        /* EN-TÊTE */

        .annee-edit-page .annee-edit-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            gap: 20px;
            padding: 25px 28px;
            margin-bottom: 22px;
            border-radius: 18px;
            background: linear-gradient(115deg, #0b1933, #173b78 75%, #2459a5);
            color: white;
            box-shadow: 0 10px 28px rgba(15, 35, 70, .16);
        }

        .annee-edit-page .annee-edit-heading {
            display: flex;
            align-items: center;
            gap: 17px;
        }

        .annee-edit-page .annee-edit-icon {
            width: 58px;
            height: 58px;
            display: grid;
            place-items: center;
            flex-shrink: 0;
            border-radius: 16px;
            color: #f2c96d;
            background: rgba(255, 255, 255, .12);
            border: 1px solid rgba(242, 201, 109, .35);
            font-size: 27px;
        }

        .annee-edit-page .annee-edit-eyebrow {
            color: #f2c96d;
            font-size: 10px;
            font-weight: 800;
            letter-spacing: 1.5px;
            margin-bottom: 5px;
        }

        .annee-edit-page .annee-edit-header h2 {
            color: white;
            font-size: 24px;
            font-weight: 800;
            margin: 0 0 5px;
        }

        .annee-edit-page .annee-edit-header p {
            color: rgba(255, 255, 255, .72);
            font-size: 12px;
            margin: 0;
        }

        .annee-edit-page .annee-edit-back {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 8px;
            padding: 11px 16px;
            border: 1px solid rgba(255, 255, 255, .25);
            border-radius: 10px;
            color: white;
            background: rgba(255, 255, 255, .1);
            text-decoration: none;
            font-size: 12px;
            font-weight: 700;
            white-space: nowrap;
            transition: .2s;
        }

        .annee-edit-page .annee-edit-back:hover {
            background: rgba(255, 255, 255, .2);
            color: white;
            transform: translateY(-2px);
        }

        /* CARTE */

        .annee-edit-page .annee-edit-card {
            background: var(--edit-surface);
            border: 1px solid var(--edit-border);
            border-radius: 17px;
            overflow: hidden;
            box-shadow: 0 5px 20px rgba(20, 40, 75, .05);
        }

        .annee-edit-page .annee-edit-card-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            gap: 15px;
            padding: 20px 24px;
            background: var(--edit-background);
            border-bottom: 1px solid var(--edit-border);
        }

        .annee-edit-page .annee-edit-card-title {
            display: flex;
            align-items: center;
            gap: 13px;
        }

        .annee-edit-page .annee-edit-card-icon {
            width: 43px;
            height: 43px;
            display: grid;
            place-items: center;
            border-radius: 12px;
            background: #fff3d9;
            color: #a66b16;
            font-size: 20px;
        }

        .annee-edit-page .annee-edit-card-title span {
            display: block;
            color: var(--edit-muted);
            font-size: 9px;
            font-weight: 800;
            letter-spacing: 1px;
            margin-bottom: 3px;
        }

        .annee-edit-page .annee-edit-card-title h5 {
            color: var(--edit-text);
            font-size: 17px;
            font-weight: 800;
            margin: 0;
        }

        /* STATUT */

        .annee-edit-page .annee-edit-status {
            display: inline-flex;
            align-items: center;
            gap: 7px;
            padding: 8px 12px;
            border-radius: 30px;
            font-size: 11px;
            font-weight: 800;
            white-space: nowrap;
        }

        .annee-edit-page .status-current {
            background: #e7f8ee;
            color: #167b46;
        }

        .annee-edit-page .status-disabled {
            background: #edf0f4;
            color: #68778a;
        }

        .annee-edit-page .status-dot {
            width: 7px;
            height: 7px;
            border-radius: 50%;
            background: currentColor;
        }

        /* CORPS */

        .annee-edit-page .annee-edit-card-body {
            padding: 25px;
        }

        .annee-edit-page .annee-edit-section-title {
            display: flex;
            align-items: center;
            gap: 9px;
            color: var(--edit-text);
            font-size: 14px;
            font-weight: 800;
            margin-bottom: 20px;
        }

        .annee-edit-page .annee-edit-section-title i {
            color: var(--edit-primary);
            font-size: 17px;
        }

        /* ERREURS */

        .annee-edit-page .annee-edit-errors {
            padding: 15px 18px;
            margin-bottom: 22px;
            border: 1px solid #f2c5ca;
            border-radius: 12px;
            background: #fff0f1;
            color: #a12b36;
            font-size: 12px;
        }

        .annee-edit-page .annee-edit-errors-title {
            display: flex;
            align-items: center;
            gap: 8px;
            font-weight: 800;
            margin-bottom: 8px;
        }

        .annee-edit-page .annee-edit-errors ul {
            margin: 0;
            padding-left: 25px;
        }

        .annee-edit-page .annee-edit-errors li {
            margin-top: 4px;
        }

        /* FORMULAIRE */

        .annee-edit-page .annee-edit-form-grid {
            display: grid;
            grid-template-columns: repeat(3, minmax(0, 1fr));
            gap: 18px;
        }

        .annee-edit-page .annee-edit-field label {
            display: block;
            color: var(--edit-text);
            font-size: 12px;
            font-weight: 800;
            margin-bottom: 9px;
        }

        .annee-edit-page .annee-edit-field label i {
            color: var(--edit-primary);
            margin-right: 5px;
        }

        .annee-edit-page .required-star {
            color: #dc3545;
        }

        .annee-edit-page .annee-edit-field input {
            display: block;
            width: 100%;
            min-height: 45px;
            padding: 10px 12px;
            border: 1px solid var(--edit-border);
            border-radius: 10px;
            outline: none;
            background: var(--edit-background);
            color: var(--edit-text);
            font-size: 13px;
            transition: .2s;
        }

        .annee-edit-page .annee-edit-field input:focus {
            border-color: var(--edit-primary);
            box-shadow: 0 0 0 3px rgba(37, 99, 235, .12);
            background: var(--edit-surface);
        }

        .annee-edit-page .annee-edit-field input.is-invalid {
            border-color: #dc3545;
        }

        .annee-edit-page .annee-edit-field small {
            display: block;
            margin-top: 7px;
            color: var(--edit-muted);
            font-size: 10px;
        }

        .annee-edit-page .annee-edit-invalid {
            color: #dc3545;
            font-size: 11px;
            margin-top: 6px;
        }

        /* APERÇU */

        .annee-edit-page .annee-edit-preview {
            margin-top: 25px;
            padding: 19px;
            border: 1px solid var(--edit-border);
            border-radius: 13px;
            background: var(--edit-background);
        }

        .annee-edit-page .annee-edit-preview-heading {
            display: flex;
            align-items: center;
            gap: 9px;
            color: var(--edit-text);
            font-size: 13px;
            font-weight: 800;
            margin-bottom: 18px;
        }

        .annee-edit-page .annee-edit-preview-heading i {
            color: var(--edit-primary);
            font-size: 17px;
        }

        .annee-edit-page .annee-edit-preview-content {
            display: flex;
            align-items: center;
            gap: 20px;
        }

        .annee-edit-page .annee-edit-preview-date {
            display: flex;
            align-items: center;
            gap: 12px;
        }

        .annee-edit-page .preview-dot {
            width: 12px;
            height: 12px;
            border-radius: 50%;
            flex-shrink: 0;
        }

        .annee-edit-page .preview-start {
            background: #16a34a;
            box-shadow: 0 0 0 5px rgba(22, 163, 74, .12);
        }

        .annee-edit-page .preview-end {
            background: #2563eb;
            box-shadow: 0 0 0 5px rgba(37, 99, 235, .12);
        }

        .annee-edit-page .annee-edit-preview-date small {
            display: block;
            color: var(--edit-muted);
            font-size: 10px;
            margin-bottom: 4px;
        }

        .annee-edit-page .annee-edit-preview-date strong {
            color: var(--edit-text);
            font-size: 14px;
            font-weight: 800;
        }

        .annee-edit-page .annee-edit-preview-line {
            flex: 1;
            min-width: 30px;
            height: 2px;
            display: flex;
            align-items: center;
            justify-content: flex-end;
            background: var(--edit-border);
            color: var(--edit-primary);
        }

        .annee-edit-page .annee-edit-date-warning,
        .annee-edit-page .annee-edit-date-success {
            margin-top: 15px;
            padding: 10px 12px;
            border-radius: 9px;
            font-size: 11px;
            font-weight: 700;
        }

        .annee-edit-page .annee-edit-date-warning {
            color: #a12b36;
            background: #fff0f1;
            border: 1px solid #f2c5ca;
        }

        .annee-edit-page .annee-edit-date-success {
            color: #167b46;
            background: #e7f8ee;
            border: 1px solid #c6ead3;
        }

        /* INFORMATION */

        .annee-edit-page .annee-edit-info {
            display: flex;
            align-items: flex-start;
            gap: 13px;
            margin-top: 20px;
            padding: 15px 17px;
            border: 1px solid #cfe1f9;
            border-radius: 12px;
            background: #eef6ff;
        }

        .annee-edit-page .annee-edit-info-icon {
            color: #2563eb;
            font-size: 20px;
        }

        .annee-edit-page .annee-edit-info strong {
            display: block;
            color: #1e4c91;
            font-size: 12px;
            font-weight: 800;
            margin-bottom: 4px;
        }

        .annee-edit-page .annee-edit-info p {
            color: #526d91;
            font-size: 11px;
            margin: 0;
            line-height: 1.6;
        }

        /* ACTIONS */

        .annee-edit-page .annee-edit-actions {
            display: flex;
            flex-wrap: wrap;
            gap: 10px;
            margin-top: 25px;
            padding-top: 20px;
            border-top: 1px solid var(--edit-border);
        }

        .annee-edit-page .annee-edit-btn {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 8px;
            min-height: 42px;
            padding: 11px 17px;
            border: 1px solid transparent;
            border-radius: 10px;
            font-size: 12px;
            font-weight: 800;
            text-decoration: none;
            cursor: pointer;
            transition: .2s;
        }

        .annee-edit-page .annee-edit-btn:hover {
            transform: translateY(-2px);
        }

        .annee-edit-page .btn-save {
            color: #172b4d;
            background: linear-gradient(135deg, #f6d98e, #e9b94f);
            border-color: #e9c875;
        }

        .annee-edit-page .btn-save:hover {
            color: #10203a;
            box-shadow: 0 5px 14px rgba(180, 130, 40, .2);
        }

        .annee-edit-page .btn-cancel {
            color: var(--edit-text);
            background: var(--edit-background);
            border-color: var(--edit-border);
        }

        /* =========================================
       THÈME SOMBRE
    ========================================= */

        html[data-app-theme="dark"] .annee-edit-page {
            --edit-text: #e5edf8;
            --edit-muted: #a0aec0;
            --edit-border: #34445b;
            --edit-surface: #1c293b;
            --edit-background: #142033;
        }

        html[data-app-theme="dark"] .annee-edit-page .annee-edit-card-icon {
            background: #3d3524;
            color: #f2ce7b;
        }

        html[data-app-theme="dark"] .annee-edit-page .status-disabled {
            background: #34445b;
            color: #cbd5e1;
        }

        html[data-app-theme="dark"] .annee-edit-page .annee-edit-errors {
            background: #3a2029;
            border-color: #713440;
            color: #ffb8c0;
        }

        html[data-app-theme="dark"] .annee-edit-page .annee-edit-info {
            background: #1b3556;
            border-color: #34577f;
        }

        html[data-app-theme="dark"] .annee-edit-page .annee-edit-info strong {
            color: #b9d7ff;
        }

        html[data-app-theme="dark"] .annee-edit-page .annee-edit-info p {
            color: #b1c9e8;
        }

        html[data-app-theme="dark"] .annee-edit-page .annee-edit-date-warning {
            background: #3a2029;
            border-color: #713440;
            color: #ffb8c0;
        }

        html[data-app-theme="dark"] .annee-edit-page .annee-edit-date-success {
            background: #173b2b;
            border-color: #286746;
            color: #a7efc2;
        }

        /* =========================================
       THÈME ULTRA PRO
    ========================================= */

        html[data-app-theme="ultra-pro"] .annee-edit-page {
            --edit-text: #e9efff;
            --edit-muted: #aab8d2;
            --edit-border: #34496b;
            --edit-surface: #172944;
            --edit-background: #102039;
        }

        html[data-app-theme="ultra-pro"] .annee-edit-page .annee-edit-card-icon {
            background: #3d3524;
            color: #f2ce7b;
        }

        html[data-app-theme="ultra-pro"] .annee-edit-page .status-disabled {
            background: #34496b;
            color: #d3def0;
        }

        html[data-app-theme="ultra-pro"] .annee-edit-page .annee-edit-errors {
            background: #3a2029;
            border-color: #713440;
            color: #ffb8c0;
        }

        html[data-app-theme="ultra-pro"] .annee-edit-page .annee-edit-info {
            background: #1b3556;
            border-color: #34577f;
        }

        html[data-app-theme="ultra-pro"] .annee-edit-page .annee-edit-info strong {
            color: #b9d7ff;
        }

        html[data-app-theme="ultra-pro"] .annee-edit-page .annee-edit-info p {
            color: #b1c9e8;
        }

        /* =========================================
       THÈME ÉMERAUDE
    ========================================= */

        html[data-app-theme="emerald"] .annee-edit-page {
            --edit-primary: #059669;
        }

        html[data-app-theme="emerald"] .annee-edit-page .annee-edit-header {
            background: linear-gradient(115deg, #064e3b, #047857 75%, #059669);
        }

        html[data-app-theme="emerald"] .annee-edit-page .annee-edit-icon {
            color: #a7f3d0;
            border-color: rgba(167, 243, 208, .35);
        }

        html[data-app-theme="emerald"] .annee-edit-page .annee-edit-section-title i {
            color: #059669;
        }

        html[data-app-theme="emerald"] .annee-edit-page .annee-edit-card-icon {
            background: #d1fae5;
            color: #047857;
        }

        html[data-app-theme="emerald"] .annee-edit-page .annee-edit-field input:focus {
            border-color: #059669;
            box-shadow: 0 0 0 3px rgba(5, 150, 105, .12);
        }

        /* =========================================
       THÈME CRÈME PRESTIGE
    ========================================= */

        html[data-app-theme="warm"] .annee-edit-page {
            --edit-text: #493b2c;
            --edit-muted: #897762;
            --edit-border: #e9ddc9;
            --edit-surface: #fffaf1;
            --edit-background: #f8f0e3;
            --edit-primary: #a66b24;
        }

        html[data-app-theme="warm"] .annee-edit-page .annee-edit-header {
            background: linear-gradient(115deg, #453322, #72502d 75%, #967044);
        }

        html[data-app-theme="warm"] .annee-edit-page .annee-edit-icon {
            color: #f3dfb6;
        }

        html[data-app-theme="warm"] .annee-edit-page .annee-edit-card-icon {
            background: #f2e5ce;
            color: #95601e;
        }

        html[data-app-theme="warm"] .annee-edit-page .annee-edit-info {
            background: #f7edda;
            border-color: #ead7b5;
        }

        html[data-app-theme="warm"] .annee-edit-page .annee-edit-info strong {
            color: #795322;
        }

        html[data-app-theme="warm"] .annee-edit-page .annee-edit-info p {
            color: #876d49;
        }

        html[data-app-theme="warm"] .annee-edit-page .annee-edit-section-title i {
            color: #a66b24;
        }

        /* RESPONSIVE */

        @media (max-width: 768px) {
            .annee-edit-page .annee-edit-header {
                align-items: stretch;
                flex-direction: column;
                padding: 21px;
            }

            .annee-edit-page .annee-edit-header h2 {
                font-size: 20px;
            }

            .annee-edit-page .annee-edit-back {
                width: 100%;
            }

            .annee-edit-page .annee-edit-form-grid {
                grid-template-columns: 1fr;
            }

            .annee-edit-page .annee-edit-card-header {
                align-items: flex-start;
                flex-direction: column;
            }

            .annee-edit-page .annee-edit-preview-content {
                align-items: flex-start;
                flex-direction: column;
                gap: 16px;
            }

            .annee-edit-page .annee-edit-preview-line {
                width: 2px;
                height: 20px;
                min-width: 0;
                flex: none;
                margin-left: 5px;
            }

            .annee-edit-page .annee-edit-preview-line i {
                display: none;
            }

            .annee-edit-page .annee-edit-actions {
                flex-direction: column;
            }

            .annee-edit-page .annee-edit-btn {
                width: 100%;
            }
        }

        @media (max-width: 420px) {
            .annee-edit-page .annee-edit-heading {
                align-items: flex-start;
                gap: 12px;
            }

            .annee-edit-page .annee-edit-icon {
                width: 45px;
                height: 45px;
                font-size: 21px;
            }

            .annee-edit-page .annee-edit-card-body {
                padding: 17px;
            }
        }
    </style>

    <script>
        document.addEventListener('DOMContentLoaded', function() {
            const dateDebut = document.getElementById('date_debut');
            const dateFin = document.getElementById('date_fin');
            const previewDebut = document.getElementById('previewDebut');
            const previewFin = document.getElementById('previewFin');
            const dateWarning = document.getElementById('dateWarning');
            const dateSuccess = document.getElementById('dateSuccess');
            const form = document.getElementById('anneeEditForm');

            if (!dateDebut || !dateFin || !form) return;

            function formatDate(value) {
                if (!value) return '--/--/----';

                const parts = value.split('-');

                if (parts.length !== 3) return '--/--/----';

                return parts[2] + '/' + parts[1] + '/' + parts[0];
            }

            function updatePreview() {
                const debut = dateDebut.value;
                const fin = dateFin.value;

                previewDebut.textContent = formatDate(debut);
                previewFin.textContent = formatDate(fin);

                if (!debut || !fin) {
                    dateWarning.style.display = 'none';
                    dateSuccess.style.display = 'none';
                    dateFin.setCustomValidity('');
                    return true;
                }

                if (fin <= debut) {
                    dateWarning.style.display = 'block';
                    dateSuccess.style.display = 'none';
                    dateFin.setCustomValidity(
                        'La date de fin doit être postérieure à la date de début.'
                    );
                    return false;
                }

                dateWarning.style.display = 'none';
                dateSuccess.style.display = 'block';
                dateFin.setCustomValidity('');

                return true;
            }

            dateDebut.addEventListener('change', function() {
                dateFin.min = dateDebut.value || '';
                updatePreview();
            });

            dateFin.addEventListener('change', updatePreview);

            form.addEventListener('submit', function(event) {
                if (!updatePreview()) {
                    event.preventDefault();
                    dateFin.reportValidity();
                }
            });

            dateFin.min = dateDebut.value || '';
            updatePreview();
        });
    </script>
@endsection
