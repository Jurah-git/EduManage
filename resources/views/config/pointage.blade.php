@extends('layouts.app')

@section('content')
    @php
        $joursSelectionnes = old('jours_cours', $config->jours_cours ?? ['lun', 'mar', 'mer', 'jeu', 'ven']);

        $joursListe = [
            'lun' => 'Lundi',
            'mar' => 'Mardi',
            'mer' => 'Mercredi',
            'jeu' => 'Jeudi',
            'ven' => 'Vendredi',
            'sam' => 'Samedi',
        ];

        $modeActuel = old('mode_pointage', $config->mode_pointage ?? 'qr_badge');
    @endphp

    <div class="pointage-page">

        {{-- EN-TÊTE --}}
        <div class="pointage-heading">
            <div class="pointage-heading-content">
                <div class="pointage-breadcrumb">
                    <i class="bi bi-calendar-check"></i>
                    <span>Présences et discipline</span>
                    <i class="bi bi-chevron-right"></i>
                    <span>Configuration du pointage</span>
                </div>

                <h4 class="pointage-title">Paramètres de pointage scolaire</h4>

                <p class="pointage-subtitle">
                    Gérez les horaires, les jours de classe et les règles de suivi des présences de votre établissement.
                </p>
            </div>

            <a href="{{ route('dashboard') }}" class="pointage-back-btn">
                <i class="bi bi-arrow-left"></i>
                <span>Tableau de bord</span>
            </a>
        </div>

        {{-- MESSAGES --}}
        @if (session('success'))
            <div class="alert alert-success alert-dismissible fade show pointage-alert" role="alert">
                <i class="bi bi-check-circle-fill me-2"></i>
                {{ session('success') }}
                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Fermer"></button>
            </div>
        @endif

        @if ($errors->any())
            <div class="alert alert-danger pointage-alert" role="alert">
                <div class="fw-bold mb-2">
                    <i class="bi bi-exclamation-triangle-fill me-2"></i>
                    Certains champs nécessitent une correction.
                </div>
                <ul class="mb-0 ps-4">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        {{-- RÉSUMÉ --}}
        <div class="pointage-summary">
            <div class="pointage-summary-left">
                <div class="pointage-summary-icon">
                    <i class="bi bi-clock-history"></i>
                </div>

                <div>
                    <div class="pointage-summary-label">Planning horaire configuré</div>

                    <div id="pointageResumeText" class="pointage-summary-value">
                        Matin
                        {{ old('debut_matin', $config->debut_matin ?? '07:30') }}–{{ old('fin_matin', $config->fin_matin ?? '12:00') }}
                        <span class="pointage-summary-separator">|</span>
                        Après-midi
                        {{ old('debut_apres_midi', $config->debut_apres_midi ?? '14:00') }}–{{ old('fin_apres_midi', $config->fin_apres_midi ?? '17:00') }}
                        <span class="pointage-summary-separator">|</span>
                        Tolérance :
                        <strong
                            id="pointageResumeTol">{{ old('tolerance_retard', $config->tolerance_retard ?? 10) }}</strong>
                        min
                    </div>
                </div>
            </div>

            <div class="pointage-status">
                <span class="pointage-status-dot"></span>
                Configuration active
            </div>
        </div>

        {{-- FORMULAIRE --}}
        <form id="pointageConfigForm" action="{{ route('config.pointage.update') }}" method="POST">
            @csrf
            @method('PUT')

            <div class="row g-4">

                {{-- COLONNE GAUCHE --}}
                <div class="col-lg-7">

                    {{-- HORAIRES --}}
                    <div class="pointage-card mb-4">
                        <div class="pointage-card-header">
                            <div class="pointage-card-icon">
                                <i class="bi bi-alarm"></i>
                            </div>

                            <div>
                                <h5>Horaires de l'établissement</h5>
                                <p>Définissez les heures d'ouverture et les périodes de cours.</p>
                            </div>
                        </div>

                        <div class="pointage-card-body">

                            <div class="pointage-section-label">
                                <i class="bi bi-door-open"></i>
                                Accès à l'établissement
                            </div>

                            <div class="row g-3 mb-4">
                                <div class="col-md-6">
                                    <label for="ouverture_portail" class="pointage-label">
                                        Ouverture du portail
                                    </label>
                                    <div class="pointage-input-wrap">
                                        <i class="bi bi-clock"></i>
                                        <input type="time" id="ouverture_portail" name="ouverture_portail"
                                            class="form-control @error('ouverture_portail') is-invalid @enderror"
                                            value="{{ old('ouverture_portail', $config->ouverture_portail ?? '07:15') }}"
                                            required>
                                    </div>
                                    @error('ouverture_portail')
                                        <div class="invalid-feedback d-block">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>

                            <div class="pointage-section-label">
                                <i class="bi bi-sunrise"></i>
                                Période du matin
                            </div>

                            <div class="row g-3 mb-4">
                                <div class="col-md-6">
                                    <label for="debut_matin" class="pointage-label">Début des cours</label>
                                    <div class="pointage-input-wrap">
                                        <i class="bi bi-clock"></i>
                                        <input type="time" id="debut_matin" name="debut_matin"
                                            class="form-control @error('debut_matin') is-invalid @enderror"
                                            value="{{ old('debut_matin', $config->debut_matin ?? '07:30') }}" required>
                                    </div>
                                    @error('debut_matin')
                                        <div class="invalid-feedback d-block">{{ $message }}</div>
                                    @enderror
                                </div>

                                <div class="col-md-6">
                                    <label for="fin_matin" class="pointage-label">Fin des cours</label>
                                    <div class="pointage-input-wrap">
                                        <i class="bi bi-clock"></i>
                                        <input type="time" id="fin_matin" name="fin_matin"
                                            class="form-control @error('fin_matin') is-invalid @enderror"
                                            value="{{ old('fin_matin', $config->fin_matin ?? '12:00') }}" required>
                                    </div>
                                    @error('fin_matin')
                                        <div class="invalid-feedback d-block">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>

                            <div class="pointage-section-label">
                                <i class="bi bi-sunset"></i>
                                Période de l'après-midi
                            </div>

                            <div class="row g-3">
                                <div class="col-md-6">
                                    <label for="debut_apres_midi" class="pointage-label">Reprise des cours</label>
                                    <div class="pointage-input-wrap">
                                        <i class="bi bi-clock"></i>
                                        <input type="time" id="debut_apres_midi" name="debut_apres_midi"
                                            class="form-control @error('debut_apres_midi') is-invalid @enderror"
                                            value="{{ old('debut_apres_midi', $config->debut_apres_midi ?? '14:00') }}"
                                            required>
                                    </div>
                                    @error('debut_apres_midi')
                                        <div class="invalid-feedback d-block">{{ $message }}</div>
                                    @enderror
                                </div>

                                <div class="col-md-6">
                                    <label for="fin_apres_midi" class="pointage-label">Fin des cours</label>
                                    <div class="pointage-input-wrap">
                                        <i class="bi bi-clock"></i>
                                        <input type="time" id="fin_apres_midi" name="fin_apres_midi"
                                            class="form-control @error('fin_apres_midi') is-invalid @enderror"
                                            value="{{ old('fin_apres_midi', $config->fin_apres_midi ?? '17:00') }}"
                                            required>
                                    </div>
                                    @error('fin_apres_midi')
                                        <div class="invalid-feedback d-block">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>
                        </div>
                    </div>

                    {{-- JOURS DE CLASSE --}}
                    <div class="pointage-card">
                        <div class="pointage-card-header">
                            <div class="pointage-card-icon">
                                <i class="bi bi-calendar3"></i>
                            </div>

                            <div>
                                <h5>Jours de classe</h5>
                                <p>Déterminez les jours ouvrés de l'établissement.</p>
                            </div>
                        </div>

                        <div class="pointage-card-body">
                            <p class="pointage-description">
                                Les jours sélectionnés seront pris en compte pour le calcul des présences, retards et
                                absences.
                            </p>

                            <div class="pointage-days">
                                @foreach ($joursListe as $code => $jourNom)
                                    <label class="pointage-day-option">
                                        <input type="checkbox" name="jours_cours[]" value="{{ $code }}"
                                            {{ in_array($code, $joursSelectionnes) ? 'checked' : '' }}>
                                        <span class="pointage-day-check">
                                            <i class="bi bi-check2"></i>
                                        </span>
                                        <span class="pointage-day-name">{{ $jourNom }}</span>
                                    </label>
                                @endforeach
                            </div>

                            <div class="pointage-days-info">
                                <i class="bi bi-info-circle"></i>
                                <span>
                                    <strong id="pointageDaysCount">{{ count($joursSelectionnes) }}</strong>
                                    jour(s) sélectionné(s)
                                </span>
                            </div>
                        </div>
                    </div>
                </div>

                {{-- COLONNE DROITE --}}
                <div class="col-lg-5">

                    <div class="pointage-card pointage-rules-card">

                        <div class="pointage-card-header">
                            <div class="pointage-card-icon">
                                <i class="bi bi-sliders"></i>
                            </div>

                            <div>
                                <h5>Règles de pointage</h5>
                                <p>Configurez les conditions de suivi de l'assiduité.</p>
                            </div>
                        </div>

                        <div class="pointage-card-body">

                            {{-- TOLÉRANCE --}}
                            <div class="pointage-field-group">
                                <label for="tolerance_retard" class="pointage-label">
                                    Tolérance de retard
                                </label>

                                <div class="pointage-input-wrap">
                                    <i class="bi bi-stopwatch"></i>
                                    <input type="number" id="tolerance_retard" name="tolerance_retard" min="0"
                                        max="60"
                                        class="form-control @error('tolerance_retard') is-invalid @enderror"
                                        value="{{ old('tolerance_retard', $config->tolerance_retard ?? 10) }}" required>
                                    <span class="pointage-input-unit">min</span>
                                </div>

                                <small class="pointage-help">
                                    Délai accordé avant de considérer un élève en retard.
                                </small>

                                @error('tolerance_retard')
                                    <div class="invalid-feedback d-block">{{ $message }}</div>
                                @enderror
                            </div>

                            {{-- ABSENCE --}}
                            <div class="pointage-field-group">
                                <label for="seuil_absence" class="pointage-label">
                                    Seuil d'absence injustifiée
                                </label>

                                <div class="pointage-input-wrap">
                                    <i class="bi bi-hourglass-split"></i>
                                    <input type="number" id="seuil_absence" name="seuil_absence" min="5"
                                        max="240" class="form-control @error('seuil_absence') is-invalid @enderror"
                                        value="{{ old('seuil_absence', $config->seuil_absence ?? 30) }}" required>
                                    <span class="pointage-input-unit">min</span>
                                </div>

                                <small class="pointage-help">
                                    Temps après le début des cours avant de signaler une absence.
                                </small>

                                @error('seuil_absence')
                                    <div class="invalid-feedback d-block">{{ $message }}</div>
                                @enderror
                            </div>

                            {{-- MODE --}}
                            <div class="pointage-field-group">
                                <label for="mode_pointage" class="pointage-label">Méthode de pointage</label>

                                <div class="pointage-input-wrap pointage-select-wrap">
                                    <i class="bi bi-fingerprint"></i>
                                    <select id="mode_pointage" name="mode_pointage" class="form-select">
                                        <option value="qr_badge" {{ $modeActuel === 'qr_badge' ? 'selected' : '' }}>
                                            Badge / QR Code élève ou personnel
                                        </option>
                                        <option value="appel_manuel"
                                            {{ $modeActuel === 'appel_manuel' ? 'selected' : '' }}>
                                            Appel / Saisie manuelle
                                        </option>
                                        <option value="biometrie" {{ $modeActuel === 'biometrie' ? 'selected' : '' }}>
                                            Terminal / Empreinte
                                        </option>
                                    </select>
                                </div>
                            </div>

                            {{-- JUSTIFICATION --}}
                            <div class="pointage-field-group">
                                <label for="jours_justification" class="pointage-label">
                                    Délai de justification d'absence
                                </label>

                                <div class="pointage-input-wrap">
                                    <i class="bi bi-calendar2-check"></i>
                                    <input type="number" id="jours_justification" name="jours_justification"
                                        min="0" max="30" class="form-control"
                                        value="{{ old('jours_justification', $config->jours_justification ?? 3) }}">
                                    <span class="pointage-input-unit">jours</span>
                                </div>
                            </div>

                            {{-- OPTIONS --}}
                            <div class="pointage-options">
                                <div class="pointage-option">
                                    <div class="pointage-option-icon">
                                        <i class="bi bi-bell"></i>
                                    </div>

                                    <div class="pointage-option-text">
                                        <label for="alerter_parents">Notifications aux parents</label>
                                        <small>Signaler les retards et absences.</small>
                                    </div>

                                    <div class="form-check form-switch">
                                        <input class="form-check-input" type="checkbox" role="switch"
                                            id="alerter_parents" name="alerter_parents" value="1"
                                            {{ old('alerter_parents', $config->alerter_parents ?? true) ? 'checked' : '' }}>
                                    </div>
                                </div>

                                <div class="pointage-option">
                                    <div class="pointage-option-icon">
                                        <i class="bi bi-journal-check"></i>
                                    </div>

                                    <div class="pointage-option-text">
                                        <label for="inclure_bulletin">Assiduité sur les bulletins</label>
                                        <small>Reporter le bilan d'assiduité.</small>
                                    </div>

                                    <div class="form-check form-switch">
                                        <input class="form-check-input" type="checkbox" role="switch"
                                            id="inclure_bulletin" name="inclure_bulletin" value="1"
                                            {{ old('inclure_bulletin', $config->inclure_bulletin ?? true) ? 'checked' : '' }}>
                                    </div>
                                </div>
                            </div>

                            {{-- ACTIONS --}}
                            <div class="pointage-actions">
                                <button type="button" id="btnResetPointage" class="pointage-reset-btn">
                                    <i class="bi bi-arrow-counterclockwise"></i>
                                    Valeurs par défaut
                                </button>

                                <button type="submit" class="pointage-save-btn">
                                    <i class="bi bi-check2-circle"></i>
                                    Enregistrer
                                </button>
                            </div>
                        </div>
                    </div>

                </div>
            </div>
        </form>
    </div>

    <style>
        /* =====================================================
               POINTAGE - DESIGN PREMIUM EDUMANAGE
            ===================================================== */

        .pointage-page {
            --pt-navy: #0b1933;
            --pt-blue: #123f9d;
            --pt-gold: #ffc928;
            --pt-border: #e2e8f0;
            --pt-muted: #64748b;
            --pt-card: #ffffff;
            --pt-input: #ffffff;
            --pt-text: #1e293b;
            color: var(--pt-text);
        }

        .pointage-page .pointage-heading {
            display: flex;
            align-items: center;
            justify-content: space-between;
            flex-wrap: wrap;
            gap: 18px;
            margin-bottom: 25px;
        }

        .pointage-breadcrumb {
            display: flex;
            align-items: center;
            flex-wrap: wrap;
            gap: 9px;
            color: var(--pt-blue);
            font-size: 12px;
            font-weight: 700;
            margin-bottom: 9px;
        }

        .pointage-breadcrumb i:first-child {
            font-size: 15px;
        }

        .pointage-breadcrumb i.bi-chevron-right {
            font-size: 9px;
            opacity: .55;
        }

        .pointage-title {
            font-size: 23px;
            font-weight: 800;
            letter-spacing: -.5px;
            color: var(--pt-navy);
            margin-bottom: 6px;
        }

        .pointage-subtitle {
            color: var(--pt-muted);
            font-size: 13px;
            margin: 0;
            line-height: 1.6;
        }

        .pointage-back-btn {
            display: inline-flex;
            align-items: center;
            gap: 9px;
            padding: 10px 16px;
            border: 1px solid var(--pt-border);
            border-radius: 9px;
            background: var(--pt-card);
            color: var(--pt-text);
            text-decoration: none;
            font-size: 13px;
            font-weight: 700;
            transition: .2s ease;
        }

        .pointage-back-btn:hover {
            border-color: var(--pt-blue);
            color: var(--pt-blue);
            transform: translateY(-2px);
        }

        .pointage-alert {
            border-radius: 11px;
            padding: 15px 18px;
            font-size: 13px;
        }

        /* RÉSUMÉ */

        .pointage-summary {
            display: flex;
            justify-content: space-between;
            align-items: center;
            flex-wrap: wrap;
            gap: 15px;
            padding: 19px 22px;
            margin-bottom: 24px;
            background: linear-gradient(110deg, #ffffff, #f4f7ff);
            border: 1px solid #dce6f7;
            border-left: 4px solid var(--pt-blue);
            border-radius: 12px;
            box-shadow: 0 4px 16px rgba(15, 23, 42, .035);
        }

        .pointage-summary-left {
            display: flex;
            align-items: center;
            gap: 15px;
        }

        .pointage-summary-icon {
            width: 48px;
            height: 48px;
            display: flex;
            align-items: center;
            justify-content: center;
            flex-shrink: 0;
            border-radius: 12px;
            background: rgba(18, 63, 157, .10);
            color: var(--pt-blue);
            font-size: 21px;
        }

        .pointage-summary-label {
            color: var(--pt-muted);
            font-size: 10px;
            font-weight: 800;
            text-transform: uppercase;
            letter-spacing: .6px;
            margin-bottom: 5px;
        }

        .pointage-summary-value {
            color: var(--pt-navy);
            font-size: 13px;
            font-weight: 750;
            line-height: 1.6;
        }

        .pointage-summary-separator {
            color: #94a3b8;
            padding: 0 5px;
        }

        .pointage-status {
            display: inline-flex;
            align-items: center;
            gap: 8px;
            padding: 8px 13px;
            border-radius: 30px;
            background: #dcfce7;
            color: #047857;
            font-size: 11px;
            font-weight: 800;
        }

        .pointage-status-dot {
            width: 8px;
            height: 8px;
            border-radius: 50%;
            background: #10b981;
            box-shadow: 0 0 0 3px rgba(16, 185, 129, .14);
        }

        /* CARTES */

        .pointage-card {
            height: 100%;
            overflow: hidden;
            background: var(--pt-card);
            border: 1px solid var(--pt-border);
            border-radius: 12px;
            box-shadow: 0 4px 18px rgba(15, 23, 42, .045);
        }

        .pointage-card-header {
            display: flex;
            align-items: center;
            gap: 13px;
            padding: 17px 20px;
            background: var(--pt-navy);
            border-bottom: 2px solid var(--pt-gold);
        }

        .pointage-card-icon {
            width: 39px;
            height: 39px;
            display: flex;
            align-items: center;
            justify-content: center;
            flex-shrink: 0;
            border-radius: 10px;
            background: rgba(255, 201, 40, .13);
            color: var(--pt-gold);
            font-size: 18px;
        }

        .pointage-card-header h5 {
            color: #ffffff;
            font-size: 14px;
            font-weight: 800;
            margin: 0 0 4px;
        }

        .pointage-card-header p {
            color: #cbd5e1;
            font-size: 11px;
            margin: 0;
        }

        .pointage-card-body {
            padding: 23px;
        }

        .pointage-section-label {
            display: flex;
            align-items: center;
            gap: 8px;
            margin-bottom: 13px;
            padding-bottom: 9px;
            border-bottom: 1px solid var(--pt-border);
            color: var(--pt-blue);
            font-size: 12px;
            font-weight: 800;
            text-transform: uppercase;
            letter-spacing: .35px;
        }

        .pointage-section-label i {
            color: #d49b00;
            font-size: 15px;
        }

        /* CHAMPS */

        .pointage-label {
            display: block;
            margin-bottom: 8px;
            color: var(--pt-text);
            font-size: 12px;
            font-weight: 750;
        }

        .pointage-input-wrap {
            position: relative;
            display: flex;
            align-items: center;
        }

        .pointage-input-wrap>i {
            position: absolute;
            left: 12px;
            z-index: 2;
            color: #64748b;
            font-size: 14px;
            pointer-events: none;
        }

        .pointage-input-wrap .form-control,
        .pointage-input-wrap .form-select {
            min-height: 43px;
            padding: 9px 12px 9px 36px;
            border: 1px solid var(--pt-border);
            border-radius: 8px;
            background-color: var(--pt-input);
            color: var(--pt-text);
            font-size: 13px;
            font-weight: 600;
            box-shadow: none;
            transition: .2s ease;
        }

        .pointage-input-wrap .form-control:focus,
        .pointage-input-wrap .form-select:focus {
            border-color: var(--pt-blue);
            box-shadow: 0 0 0 3px rgba(18, 63, 157, .10);
        }

        .pointage-input-unit {
            position: absolute;
            right: 12px;
            color: var(--pt-muted);
            font-size: 11px;
            font-weight: 700;
            pointer-events: none;
        }

        .pointage-help {
            display: block;
            margin-top: 6px;
            color: var(--pt-muted);
            font-size: 10px;
            line-height: 1.5;
        }

        .pointage-field-group {
            margin-bottom: 21px;
        }

        .pointage-description {
            color: var(--pt-muted);
            font-size: 12px;
            line-height: 1.6;
            margin-bottom: 18px;
        }

        /* JOURS */

        .pointage-days {
            display: grid;
            grid-template-columns: repeat(3, minmax(0, 1fr));
            gap: 10px;
        }

        .pointage-day-option {
            position: relative;
            display: flex;
            align-items: center;
            gap: 9px;
            min-height: 43px;
            padding: 9px 10px;
            margin: 0;
            cursor: pointer;
            user-select: none;
            border: 1px solid var(--pt-border);
            border-radius: 8px;
            background: var(--pt-input);
            transition: .2s ease;
        }

        .pointage-day-option:hover {
            border-color: var(--pt-blue);
            transform: translateY(-1px);
        }

        .pointage-day-option input {
            position: absolute;
            opacity: 0;
            pointer-events: none;
        }

        .pointage-day-check {
            width: 19px;
            height: 19px;
            display: flex;
            align-items: center;
            justify-content: center;
            flex-shrink: 0;
            border: 1px solid #cbd5e1;
            border-radius: 5px;
            color: transparent;
            font-size: 13px;
            transition: .2s ease;
        }

        .pointage-day-name {
            color: var(--pt-text);
            font-size: 11px;
            font-weight: 700;
        }

        .pointage-day-option input:checked~.pointage-day-check {
            background: var(--pt-blue);
            border-color: var(--pt-blue);
            color: #ffffff;
        }

        .pointage-day-option:has(input:checked) {
            background: rgba(18, 63, 157, .055);
            border-color: var(--pt-blue);
        }

        .pointage-day-option input:focus-visible~.pointage-day-check {
            outline: 3px solid rgba(18, 63, 157, .25);
        }

        .pointage-days-info {
            display: flex;
            align-items: center;
            gap: 8px;
            margin-top: 17px;
            color: var(--pt-muted);
            font-size: 11px;
        }

        .pointage-days-info i {
            color: var(--pt-blue);
        }

        /* OPTIONS */

        .pointage-options {
            margin-top: 24px;
            border: 1px solid var(--pt-border);
            border-radius: 9px;
            overflow: hidden;
        }

        .pointage-option {
            display: flex;
            align-items: center;
            gap: 11px;
            padding: 13px;
            background: var(--pt-input);
        }

        .pointage-option+.pointage-option {
            border-top: 1px solid var(--pt-border);
        }

        .pointage-option-icon {
            width: 34px;
            height: 34px;
            display: flex;
            align-items: center;
            justify-content: center;
            flex-shrink: 0;
            border-radius: 8px;
            background: rgba(18, 63, 157, .09);
            color: var(--pt-blue);
            font-size: 15px;
        }

        .pointage-option-text {
            flex: 1;
            min-width: 0;
        }

        .pointage-option-text label {
            display: block;
            color: var(--pt-text);
            font-size: 11px;
            font-weight: 750;
            cursor: pointer;
        }

        .pointage-option-text small {
            display: block;
            margin-top: 3px;
            color: var(--pt-muted);
            font-size: 10px;
        }

        .pointage-option .form-check {
            margin: 0;
        }

        .pointage-option .form-check-input {
            width: 37px;
            height: 20px;
            margin: 0;
            cursor: pointer;
        }

        .pointage-option .form-check-input:checked {
            background-color: var(--pt-blue);
            border-color: var(--pt-blue);
        }

        /* ACTIONS */

        .pointage-actions {
            display: flex;
            align-items: center;
            justify-content: space-between;
            flex-wrap: wrap;
            gap: 10px;
            padding-top: 20px;
            margin-top: 23px;
            border-top: 1px solid var(--pt-border);
        }

        .pointage-reset-btn,
        .pointage-save-btn {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 8px;
            min-height: 42px;
            padding: 10px 15px;
            border-radius: 8px;
            font-size: 11px;
            font-weight: 750;
            cursor: pointer;
            transition: .2s ease;
        }

        .pointage-reset-btn {
            border: 1px solid var(--pt-border);
            background: var(--pt-input);
            color: var(--pt-text);
        }

        .pointage-reset-btn:hover {
            border-color: #94a3b8;
            background: #f1f5f9;
        }

        .pointage-save-btn {
            border: 1px solid var(--pt-blue);
            background: linear-gradient(110deg, #1749a7, #0b1933);
            color: #ffffff;
            box-shadow: 0 4px 10px rgba(18, 63, 157, .18);
        }

        .pointage-save-btn:hover {
            color: var(--pt-gold);
            transform: translateY(-2px);
            box-shadow: 0 6px 15px rgba(18, 63, 157, .25);
        }

        /* =====================================================
               MODE SOMBRE
            ===================================================== */

        html[data-app-theme="dark"] .pointage-page {
            --pt-navy: #111e35;
            --pt-border: #334155;
            --pt-muted: #a3b3c8;
            --pt-card: #17243a;
            --pt-input: #101c30;
            --pt-text: #e2e8f0;
        }

        html[data-app-theme="dark"] .pointage-title,
        html[data-app-theme="dark"] .pointage-summary-value {
            color: #f8fafc;
        }

        html[data-app-theme="dark"] .pointage-breadcrumb,
        html[data-app-theme="dark"] .pointage-section-label {
            color: #f5cc55;
        }

        html[data-app-theme="dark"] .pointage-summary {
            background: linear-gradient(110deg, #17243a, #1c2d49);
            border-color: #334155;
            border-left-color: #f5cc55;
        }

        html[data-app-theme="dark"] .pointage-summary-icon,
        html[data-app-theme="dark"] .pointage-option-icon {
            background: rgba(245, 204, 85, .12);
            color: #f5cc55;
        }

        html[data-app-theme="dark"] .pointage-back-btn {
            background: #17243a;
            border-color: #334155;
            color: #e2e8f0;
        }

        html[data-app-theme="dark"] .pointage-card {
            background: #17243a;
            border-color: #334155;
        }

        html[data-app-theme="dark"] .pointage-card-header {
            background: #0d1729;
        }

        html[data-app-theme="dark"] .pointage-card-body,
        html[data-app-theme="dark"] .pointage-option {
            background: #17243a;
        }

        html[data-app-theme="dark"] .pointage-input-wrap .form-control,
        html[data-app-theme="dark"] .pointage-input-wrap .form-select {
            background-color: #101c30;
            border-color: #3b4d68;
            color: #f1f5f9;
            color-scheme: dark;
        }

        html[data-app-theme="dark"] .pointage-input-wrap .form-select option {
            background: #17243a;
            color: #f1f5f9;
        }

        html[data-app-theme="dark"] .pointage-day-option {
            background: #101c30;
            border-color: #334155;
        }

        html[data-app-theme="dark"] .pointage-day-name,
        html[data-app-theme="dark"] .pointage-option-text label {
            color: #e2e8f0;
        }

        html[data-app-theme="dark"] .pointage-day-option:has(input:checked) {
            background: rgba(37, 99, 235, .18);
            border-color: #60a5fa;
        }

        html[data-app-theme="dark"] .pointage-option+.pointage-option {
            border-top-color: #334155;
        }

        html[data-app-theme="dark"] .pointage-reset-btn {
            background: #101c30;
            border-color: #3b4d68;
            color: #e2e8f0;
        }

        html[data-app-theme="dark"] .pointage-reset-btn:hover {
            background: #263750;
        }

        html[data-app-theme="dark"] .pointage-status {
            background: rgba(16, 185, 129, .15);
            color: #6ee7b7;
        }

        html[data-app-theme="dark"] .pointage-alert.alert-success {
            background: #12382e;
            color: #a7f3d0;
            border: 1px solid #17634b;
        }

        html[data-app-theme="dark"] .pointage-alert.alert-danger {
            background: #421e2a;
            color: #fecaca;
            border: 1px solid #7f293d;
        }

        /* =====================================================
               ULTRA PRO
            ===================================================== */

        html[data-app-theme="ultra-pro"] .pointage-page {
            --pt-navy: #081426;
            --pt-blue: #3978dc;
            --pt-gold: #e7bd68;
            --pt-border: #34445c;
            --pt-muted: #a6b5ca;
            --pt-card: #152238;
            --pt-input: #101c30;
            --pt-text: #e5edf8;
        }

        html[data-app-theme="ultra-pro"] .pointage-title,
        html[data-app-theme="ultra-pro"] .pointage-summary-value {
            color: #f5f7fb;
        }

        html[data-app-theme="ultra-pro"] .pointage-summary {
            background: linear-gradient(110deg, #152238, #1d304c);
            border-color: #34445c;
        }

        html[data-app-theme="ultra-pro"] .pointage-card-header {
            background: #081426;
        }

        html[data-app-theme="ultra-pro"] .pointage-input-wrap .form-control,
        html[data-app-theme="ultra-pro"] .pointage-input-wrap .form-select {
            background: #101c30;
            border-color: #34445c;
            color: #e5edf8;
            color-scheme: dark;
        }

        html[data-app-theme="ultra-pro"] .pointage-day-option,
        html[data-app-theme="ultra-pro"] .pointage-option,
        html[data-app-theme="ultra-pro"] .pointage-reset-btn {
            background: #101c30;
            border-color: #34445c;
        }

        html[data-app-theme="ultra-pro"] .pointage-day-name,
        html[data-app-theme="ultra-pro"] .pointage-option-text label,
        html[data-app-theme="ultra-pro"] .pointage-reset-btn {
            color: #e5edf8;
        }

        /* =====================================================
               ÉMERAUDE
            ===================================================== */

        html[data-app-theme="emerald"] .pointage-page {
            --pt-navy: #073b32;
            --pt-blue: #087f5b;
            --pt-gold: #d9b75d;
        }

        html[data-app-theme="emerald"] .pointage-card-header {
            background: #073b32;
        }

        html[data-app-theme="emerald"] .pointage-save-btn {
            background: linear-gradient(110deg, #087f5b, #064e3b);
            border-color: #087f5b;
        }

        html[data-app-theme="emerald"] .pointage-day-option:has(input:checked) {
            background: rgba(8, 127, 91, .08);
            border-color: #087f5b;
        }

        /* =====================================================
               CRÈME PRESTIGE
            ===================================================== */

        html[data-app-theme="warm"] .pointage-page {
            --pt-navy: #49351f;
            --pt-blue: #93651f;
            --pt-gold: #d6ad57;
            --pt-border: #e8dcc5;
            --pt-muted: #88765e;
            --pt-card: #fffdf8;
            --pt-input: #fffefa;
            --pt-text: #493c2d;
        }

        html[data-app-theme="warm"] .pointage-card-header {
            background: #49351f;
        }

        html[data-app-theme="warm"] .pointage-summary {
            background: linear-gradient(110deg, #fffdf8, #f8f0df);
            border-color: #e8dcc5;
        }

        html[data-app-theme="warm"] .pointage-save-btn {
            background: linear-gradient(110deg, #93651f, #63461d);
            border-color: #93651f;
        }

        html[data-app-theme="warm"] .pointage-day-option:has(input:checked) {
            background: rgba(147, 101, 31, .08);
            border-color: #93651f;
        }

        /* RESPONSIVE */

        @media (max-width: 768px) {
            .pointage-title {
                font-size: 20px;
            }

            .pointage-heading {
                align-items: flex-start !important;
            }

            .pointage-back-btn {
                width: 100%;
                justify-content: center;
            }

            .pointage-summary {
                align-items: flex-start;
                padding: 16px;
            }

            .pointage-summary-left {
                align-items: flex-start;
            }

            .pointage-card-body {
                padding: 17px;
            }

            .pointage-days {
                grid-template-columns: repeat(2, minmax(0, 1fr));
            }

            .pointage-actions {
                flex-direction: column-reverse;
            }

            .pointage-reset-btn,
            .pointage-save-btn {
                width: 100%;
            }
        }

        @media (max-width: 380px) {
            .pointage-days {
                grid-template-columns: 1fr;
            }
        }
    </style>

    <script>
        document.addEventListener('DOMContentLoaded', function() {
            const debutMatin = document.getElementById('debut_matin');
            const finMatin = document.getElementById('fin_matin');
            const debutAm = document.getElementById('debut_apres_midi');
            const finAm = document.getElementById('fin_apres_midi');
            const tolerance = document.getElementById('tolerance_retard');
            const resumeText = document.getElementById('pointageResumeText');
            const daysCount = document.getElementById('pointageDaysCount');

            function rafraichirResume() {
                resumeText.innerHTML =
                    `Matin ${debutMatin.value || '--:--'}–${finMatin.value || '--:--'} ` +
                    `<span class="pointage-summary-separator">|</span> Après-midi ${debutAm.value || '--:--'}–${finAm.value || '--:--'} ` +
                    `<span class="pointage-summary-separator">|</span> Tolérance : ` +
                    `<strong id="pointageResumeTol">${tolerance.value || 0}</strong> min`;
            }

            function actualiserJours() {
                const selected = document.querySelectorAll('input[name="jours_cours[]"]:checked');
                daysCount.textContent = selected.length;
            }

            [debutMatin, finMatin, debutAm, finAm, tolerance].forEach(input => {
                input.addEventListener('input', rafraichirResume);
            });

            document.querySelectorAll('input[name="jours_cours[]"]').forEach(cb => {
                cb.addEventListener('change', actualiserJours);
            });

            document.getElementById('btnResetPointage').addEventListener('click', function() {
                document.getElementById('ouverture_portail').value = '07:15';
                debutMatin.value = '07:30';
                finMatin.value = '12:00';
                debutAm.value = '14:00';
                finAm.value = '17:00';

                tolerance.value = '10';
                document.getElementById('seuil_absence').value = '30';
                document.getElementById('jours_justification').value = '3';
                document.getElementById('mode_pointage').value = 'qr_badge';

                document.getElementById('alerter_parents').checked = true;
                document.getElementById('inclure_bulletin').checked = true;

                document.querySelectorAll('input[name="jours_cours[]"]').forEach(cb => {
                    cb.checked = ['lun', 'mar', 'mer', 'jeu', 'ven'].includes(cb.value);
                });

                rafraichirResume();
                actualiserJours();
            });

            rafraichirResume();
            actualiserJours();
        });
        </script>

    {{-- POPUP : ACTION NON AUTORISÉE --}}
    @if (session('error'))
        <div class="modal fade" id="permissionDeniedModal" tabindex="-1"
            aria-labelledby="permissionDeniedModalLabel" aria-hidden="true">

            <div class="modal-dialog modal-dialog-centered">
                <div class="modal-content border-0 shadow-lg" style="border-radius: 18px; overflow: hidden;">

                    <div class="modal-body text-center p-4 p-md-5">

                        <div class="mb-3">
                            <div class="d-inline-flex align-items-center justify-content-center rounded-circle"
                                style="width: 75px; height: 75px; background: #fff0f0; color: #dc3545;">
                                <i class="bi bi-shield-lock-fill" style="font-size: 2.2rem;"></i>
                            </div>
                        </div>

                        <h5 class="fw-bold mb-2" id="permissionDeniedModalLabel">
                            Accès refusé
                        </h5>

                        <p class="text-muted mb-4">
                            {{ session('error') }}
                        </p>

                        <button type="button" class="btn px-4 py-2 text-white"
                            style="background: #142b4a; border-radius: 10px;"
                            data-bs-dismiss="modal">
                            <i class="bi bi-check-circle me-1"></i>
                            Compris
                        </button>

                    </div>
                </div>
            </div>
        </div>

        <script>
            document.addEventListener('DOMContentLoaded', function () {
                const modalElement = document.getElementById('permissionDeniedModal');

                if (modalElement && window.bootstrap && window.bootstrap.Modal) {
                    const modal = new window.bootstrap.Modal(modalElement);
                    modal.show();
                } else {
                    alert(@json(session('error')));
                }
            });
        </script>
    @endif

@endsection