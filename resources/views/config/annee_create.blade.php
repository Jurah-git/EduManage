@extends('layouts.app')

@section('content')
    <div class="container-fluid px-3 px-md-4 py-4 annee-create-page">

        {{-- EN-TÊTE --}}
        <div class="annee-header mb-4">
            <div class="d-flex justify-content-between align-items-center flex-wrap gap-3">
                <div>
                    <div class="annee-eyebrow">
                        <i class="bi bi-calendar-check"></i>
                        CONFIGURATION SCOLAIRE
                    </div>

                    <h2 class="annee-title mb-1">
                        <i class="bi bi-calendar-plus"></i>
                        Ajouter une année scolaire
                    </h2>

                    <p class="annee-subtitle mb-0">
                        Créez et configurez une nouvelle période scolaire pour votre établissement.
                    </p>
                </div>

                <a href="{{ route('config.annees-scolaires.index') }}" class="btn annee-back-btn">
                    <i class="bi bi-arrow-left"></i>
                    Retour aux années scolaires
                </a>
            </div>
        </div>

        {{-- ERREURS --}}
        @if ($errors->any())
            <div class="alert annee-error-alert mb-4">
                <div class="d-flex align-items-start gap-2">
                    <i class="bi bi-exclamation-triangle-fill"></i>
                    <div>
                        <strong>Veuillez corriger les erreurs suivantes :</strong>
                        <ul class="mb-0 mt-2">
                            @foreach ($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                </div>
            </div>
        @endif

        <div class="row justify-content-center">
            <div class="col-xl-10">

                <div class="annee-main-card">

                    {{-- EN-TÊTE DE CARTE --}}
                    <div class="annee-card-header">
                        <div class="d-flex align-items-center gap-3">
                            <div class="annee-card-icon">
                                <i class="bi bi-calendar3"></i>
                            </div>

                            <div>
                                <h5 class="mb-0">Nouvelle année scolaire</h5>
                                <small>Informations et période de fonctionnement</small>
                            </div>
                        </div>

                        <span class="annee-badge">
                            <i class="bi bi-plus-circle"></i>
                            Création
                        </span>
                    </div>

                    {{-- FORMULAIRE --}}
                    <div class="annee-card-body">

                        <form action="{{ route('config.annees-scolaires.store') }}" method="POST" id="anneeForm">
                            @csrf

                            <div class="annee-section-title mb-3">
                                <i class="bi bi-pencil-square"></i>
                                Informations générales
                            </div>

                            <div class="row g-4">

                                {{-- ANNÉE SCOLAIRE --}}
                                <div class="col-md-4">
                                    <div class="annee-form-group">
                                        <label for="nom" class="annee-label">
                                            Année scolaire
                                            <span class="required-star">*</span>
                                        </label>

                                        <div class="annee-input-wrapper">
                                            <i class="bi bi-calendar-range"></i>

                                            <input type="text" id="nom" name="nom"
                                                class="form-control annee-input @error('nom') is-invalid @enderror"
                                                placeholder="Ex : 2026-2027" value="{{ old('nom') }}" maxlength="20"
                                                required>
                                        </div>

                                        @error('nom')
                                            <div class="invalid-feedback d-block">{{ $message }}</div>
                                        @enderror

                                        <small class="annee-help">
                                            Exemple : 2026-2027
                                        </small>
                                    </div>
                                </div>

                                {{-- DATE DE DÉBUT --}}
                                <div class="col-md-4">
                                    <div class="annee-form-group">
                                        <label for="date_debut" class="annee-label">
                                            Date de début
                                            <span class="required-star">*</span>
                                        </label>

                                        <div class="annee-input-wrapper">
                                            <i class="bi bi-calendar-event"></i>

                                            <input type="date" id="date_debut" name="date_debut"
                                                class="form-control annee-input @error('date_debut') is-invalid @enderror"
                                                value="{{ old('date_debut') }}" required>
                                        </div>

                                        @error('date_debut')
                                            <div class="invalid-feedback d-block">{{ $message }}</div>
                                        @enderror

                                        <small class="annee-help">
                                            Premier jour de l'année scolaire.
                                        </small>
                                    </div>
                                </div>

                                {{-- DATE DE FIN --}}
                                <div class="col-md-4">
                                    <div class="annee-form-group">
                                        <label for="date_fin" class="annee-label">
                                            Date de fin
                                            <span class="required-star">*</span>
                                        </label>

                                        <div class="annee-input-wrapper">
                                            <i class="bi bi-calendar-check"></i>

                                            <input type="date" id="date_fin" name="date_fin"
                                                class="form-control annee-input @error('date_fin') is-invalid @enderror"
                                                value="{{ old('date_fin') }}" required>
                                        </div>

                                        @error('date_fin')
                                            <div class="invalid-feedback d-block">{{ $message }}</div>
                                        @enderror

                                        <small class="annee-help">
                                            Dernier jour de l'année scolaire.
                                        </small>
                                    </div>
                                </div>

                            </div>

                            {{-- APERÇU DE LA PÉRIODE --}}
                            <div class="annee-period-preview mt-4">
                                <div class="d-flex align-items-center gap-2 mb-3">
                                    <i class="bi bi-clock-history"></i>
                                    <strong>Aperçu de la période scolaire</strong>
                                </div>

                                <div class="row align-items-center g-3">
                                    <div class="col-md-5">
                                        <div class="annee-period-box">
                                            <small>Date de début</small>
                                            <strong id="previewDebut">Non définie</strong>
                                        </div>
                                    </div>

                                    <div class="col-md-2 text-center">
                                        <i class="bi bi-arrow-right annee-period-arrow"></i>
                                    </div>

                                    <div class="col-md-5">
                                        <div class="annee-period-box">
                                            <small>Date de fin</small>
                                            <strong id="previewFin">Non définie</strong>
                                        </div>
                                    </div>
                                </div>

                                <div id="periodeStatus" class="annee-period-status mt-3">
                                    <i class="bi bi-info-circle"></i>
                                    Renseignez les deux dates pour visualiser la période.
                                </div>
                            </div>

                            {{-- INFORMATION --}}
                            <div class="annee-info mt-4">
                                <div class="annee-info-icon">
                                    <i class="bi bi-info-circle-fill"></i>
                                </div>

                                <div>
                                    <strong>Information importante</strong>
                                    <p class="mb-0">
                                        Une année scolaire doit avoir une date de fin postérieure
                                        à sa date de début.
                                    </p>
                                    <small>
                                        Exemple : 01/09/2026 → 31/07/2027
                                    </small>
                                </div>
                            </div>

                            {{-- BOUTONS --}}
                            <div class="annee-form-actions mt-4">

                                <a href="{{ route('config.annees-scolaires.index') }}" class="btn annee-cancel-btn">
                                    <i class="bi bi-x-circle"></i>
                                    Annuler
                                </a>

                                <button type="reset" class="btn annee-reset-btn">
                                    <i class="bi bi-arrow-counterclockwise"></i>
                                    Réinitialiser
                                </button>

                                <button type="submit" class="btn annee-save-btn">
                                    <i class="bi bi-save2"></i>
                                    Enregistrer l'année scolaire
                                </button>

                            </div>

                        </form>
                    </div>
                </div>

            </div>
        </div>
    </div>

    <style>
        /* =====================================================
       BASE
    ===================================================== */

        .annee-create-page {
            --annee-primary: #2563eb;
            --annee-primary-dark: #1d4ed8;
            --annee-gold: #f2cc70;
            --annee-heading: #14213d;
            --annee-text: #475569;
            --annee-muted: #64748b;
            --annee-surface: #ffffff;
            --annee-background: #f8fafc;
            --annee-border: #e2e8f0;
            --annee-input-bg: #ffffff;
            --annee-input-border: #cbd5e1;
            --annee-info-bg: #eff6ff;
            --annee-info-text: #1e40af;
            --annee-danger-bg: #fef2f2;
            --annee-danger-text: #991b1b;

            color: var(--annee-text);
        }

        /* EN-TÊTE */

        .annee-header {
            padding: 25px 28px;
            border-radius: 17px;
            color: #ffffff;
            background: linear-gradient(120deg, #0b1933 0%, #15366b 65%, #1d4ed8 100%);
            box-shadow: 0 8px 22px rgba(15, 35, 75, .15);
            position: relative;
            overflow: hidden;
        }

        .annee-header::after {
            content: "";
            position: absolute;
            width: 230px;
            height: 230px;
            border: 35px solid rgba(255, 255, 255, .06);
            border-radius: 50%;
            right: -65px;
            top: -105px;
            pointer-events: none;
        }

        .annee-eyebrow {
            color: var(--annee-gold);
            font-size: 11px;
            font-weight: 800;
            letter-spacing: 1.5px;
            margin-bottom: 9px;
        }

        .annee-title {
            color: #ffffff;
            font-size: 23px;
            font-weight: 800;
        }

        .annee-title i {
            color: var(--annee-gold);
            margin-right: 7px;
        }

        .annee-subtitle {
            color: rgba(255, 255, 255, .78);
            font-size: 13px;
        }

        .annee-back-btn {
            position: relative;
            z-index: 1;
            color: #ffffff;
            background: rgba(255, 255, 255, .12);
            border: 1px solid rgba(255, 255, 255, .28);
            border-radius: 9px;
            padding: 10px 16px;
            font-size: 12px;
            font-weight: 700;
            transition: .2s ease;
        }

        .annee-back-btn:hover {
            color: #0b1933;
            background: var(--annee-gold);
            border-color: var(--annee-gold);
        }

        /* ERREURS */

        .annee-error-alert {
            background: var(--annee-danger-bg);
            color: var(--annee-danger-text);
            border: 1px solid rgba(220, 38, 38, .2);
            border-radius: 11px;
            padding: 16px 18px;
        }

        .annee-error-alert>div>i {
            font-size: 20px;
            margin-top: 2px;
        }

        /* CARTE */

        .annee-main-card {
            background: var(--annee-surface);
            border: 1px solid var(--annee-border);
            border-radius: 16px;
            overflow: hidden;
            box-shadow: 0 5px 18px rgba(15, 23, 42, .05);
        }

        .annee-card-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            flex-wrap: wrap;
            gap: 12px;
            padding: 19px 23px;
            color: #ffffff;
            background: linear-gradient(120deg, #0b1933, #1d4ed8);
        }

        .annee-card-icon {
            width: 43px;
            height: 43px;
            min-width: 43px;
            display: flex;
            align-items: center;
            justify-content: center;
            border-radius: 11px;
            color: var(--annee-gold);
            background: rgba(255, 255, 255, .13);
            font-size: 19px;
        }

        .annee-card-header h5 {
            color: #ffffff;
            font-size: 15px;
            font-weight: 800;
        }

        .annee-card-header small {
            display: block;
            margin-top: 3px;
            color: rgba(255, 255, 255, .72);
            font-size: 11px;
        }

        .annee-badge {
            padding: 7px 12px;
            border-radius: 8px;
            color: #f2cc70;
            background: rgba(255, 255, 255, .12);
            font-size: 11px;
            font-weight: 700;
        }

        .annee-card-body {
            padding: 26px;
        }

        /* TITRE DE SECTION */

        .annee-section-title {
            color: var(--annee-heading);
            font-size: 14px;
            font-weight: 800;
        }

        .annee-section-title i {
            color: var(--annee-primary);
            margin-right: 6px;
        }

        /* CHAMPS */

        .annee-label {
            display: block;
            color: var(--annee-heading);
            font-size: 13px;
            font-weight: 700;
            margin-bottom: 9px;
        }

        .required-star {
            color: #ef4444;
            margin-left: 2px;
        }

        .annee-input-wrapper {
            position: relative;
        }

        .annee-input-wrapper>i {
            position: absolute;
            left: 13px;
            top: 50%;
            transform: translateY(-50%);
            color: var(--annee-primary);
            z-index: 2;
            pointer-events: none;
        }

        .annee-input {
            min-height: 46px;
            padding: 10px 12px 10px 39px;
            color: var(--annee-heading) !important;
            background-color: var(--annee-input-bg) !important;
            border: 1px solid var(--annee-input-border) !important;
            border-radius: 9px !important;
            font-size: 13px;
            box-shadow: none !important;
            transition: .2s ease;
        }

        .annee-input:focus {
            border-color: var(--annee-primary) !important;
            box-shadow: 0 0 0 3px rgba(37, 99, 235, .12) !important;
        }

        .annee-input::placeholder {
            color: var(--annee-muted) !important;
            opacity: .8;
        }

        .annee-input.is-invalid {
            border-color: #dc3545 !important;
        }

        .annee-help {
            display: block;
            margin-top: 7px;
            color: var(--annee-muted);
            font-size: 11px;
        }

        /* APERÇU PÉRIODE */

        .annee-period-preview {
            padding: 18px;
            background: var(--annee-background);
            border: 1px solid var(--annee-border);
            border-radius: 12px;
        }

        .annee-period-preview>div:first-child {
            color: var(--annee-heading);
            font-size: 13px;
        }

        .annee-period-preview>div:first-child i {
            color: var(--annee-primary);
            font-size: 17px;
        }

        .annee-period-box {
            display: flex;
            flex-direction: column;
            gap: 6px;
            padding: 13px 15px;
            background: var(--annee-surface);
            border: 1px solid var(--annee-border);
            border-radius: 9px;
        }

        .annee-period-box small {
            color: var(--annee-muted);
            font-size: 11px;
        }

        .annee-period-box strong {
            color: var(--annee-heading);
            font-size: 14px;
            font-weight: 800;
        }

        .annee-period-arrow {
            color: var(--annee-primary);
            font-size: 22px;
        }

        .annee-period-status {
            padding: 10px 12px;
            color: var(--annee-muted);
            background: var(--annee-surface);
            border: 1px solid var(--annee-border);
            border-radius: 8px;
            font-size: 11px;
        }

        .annee-period-status.valid {
            color: #15803d;
            background: #dcfce7;
            border-color: #bbf7d0;
        }

        .annee-period-status.invalid {
            color: #b91c1c;
            background: #fee2e2;
            border-color: #fecaca;
        }

        /* INFORMATION */

        .annee-info {
            display: flex;
            align-items: flex-start;
            gap: 13px;
            padding: 16px 18px;
            color: var(--annee-info-text);
            background: var(--annee-info-bg);
            border: 1px solid rgba(37, 99, 235, .15);
            border-radius: 11px;
        }

        .annee-info-icon {
            width: 38px;
            height: 38px;
            min-width: 38px;
            display: flex;
            align-items: center;
            justify-content: center;
            border-radius: 10px;
            background: rgba(37, 99, 235, .1);
            font-size: 18px;
        }

        .annee-info strong {
            display: block;
            font-size: 12px;
            margin-bottom: 4px;
        }

        .annee-info p {
            font-size: 12px;
        }

        .annee-info small {
            font-size: 11px;
            opacity: .85;
        }

        /* BOUTONS */

        .annee-form-actions {
            display: flex;
            justify-content: flex-end;
            align-items: center;
            flex-wrap: wrap;
            gap: 10px;
            padding-top: 20px;
            border-top: 1px solid var(--annee-border);
        }

        .annee-cancel-btn,
        .annee-reset-btn,
        .annee-save-btn {
            border-radius: 9px;
            padding: 10px 16px;
            font-size: 12px;
            font-weight: 700;
            transition: .2s ease;
        }

        .annee-cancel-btn {
            color: var(--annee-text);
            background: var(--annee-surface);
            border: 1px solid var(--annee-border);
        }

        .annee-cancel-btn:hover {
            color: #ffffff;
            background: #64748b;
            border-color: #64748b;
        }

        .annee-reset-btn {
            color: var(--annee-primary);
            background: var(--annee-surface);
            border: 1px solid var(--annee-primary);
        }

        .annee-reset-btn:hover {
            color: #ffffff;
            background: var(--annee-primary);
        }

        .annee-save-btn {
            color: #ffffff;
            background: linear-gradient(120deg, #1d4ed8, #2563eb);
            border: 0;
            box-shadow: 0 4px 12px rgba(37, 99, 235, .2);
        }

        .annee-save-btn:hover {
            color: #ffffff;
            background: linear-gradient(120deg, #1e40af, #1d4ed8);
            transform: translateY(-1px);
            box-shadow: 0 6px 15px rgba(37, 99, 235, .3);
        }

        /* =====================================================
       THÈME SOMBRE
    ===================================================== */

        html[data-app-theme="dark"] .annee-create-page {
            --annee-heading: #f1f5f9;
            --annee-text: #d1d5db;
            --annee-muted: #9ca3af;
            --annee-surface: #172033;
            --annee-background: #111827;
            --annee-border: #334155;
            --annee-input-bg: #1e293b;
            --annee-input-border: #475569;
            --annee-info-bg: #172c4b;
            --annee-info-text: #bfdbfe;
            --annee-danger-bg: #451a1a;
            --annee-danger-text: #fecaca;
        }

        html[data-app-theme="dark"] .annee-header {
            background: linear-gradient(120deg, #080f1e, #142747 65%, #1e40af);
        }

        html[data-app-theme="dark"] .annee-main-card {
            background: var(--annee-surface);
        }

        html[data-app-theme="dark"] .annee-card-body {
            background: var(--annee-surface);
        }

        html[data-app-theme="dark"] .annee-card-header {
            background: linear-gradient(120deg, #0b1933, #1e3a8a);
        }

        html[data-app-theme="dark"] .annee-input {
            color: #f1f5f9 !important;
            background-color: #1e293b !important;
            border-color: #475569 !important;
            color-scheme: dark;
        }

        html[data-app-theme="dark"] .annee-input::placeholder {
            color: #94a3b8 !important;
        }

        html[data-app-theme="dark"] .annee-period-status.valid {
            color: #bbf7d0;
            background: #123c2a;
            border-color: #166534;
        }

        html[data-app-theme="dark"] .annee-period-status.invalid {
            color: #fecaca;
            background: #451a1a;
            border-color: #7f1d1d;
        }

        html[data-app-theme="dark"] .annee-cancel-btn,
        html[data-app-theme="dark"] .annee-reset-btn {
            background: #1e293b;
            border-color: #475569;
            color: #e2e8f0;
        }

        html[data-app-theme="dark"] .annee-cancel-btn:hover {
            background: #64748b;
            color: #ffffff;
        }

        html[data-app-theme="dark"] .annee-reset-btn:hover {
            background: var(--annee-primary);
            color: #ffffff;
        }

        /* =====================================================
       ULTRA PRO
    ===================================================== */

        html[data-app-theme="ultra-pro"] .annee-create-page {
            --annee-heading: #eaf0ff;
            --annee-text: #cbd5e1;
            --annee-muted: #94a3b8;
            --annee-surface: #111c32;
            --annee-background: #0b1528;
            --annee-border: #263957;
            --annee-input-bg: #17253c;
            --annee-input-border: #3b5275;
            --annee-info-bg: #172c4b;
            --annee-info-text: #bfdbfe;
            --annee-danger-bg: #451a1a;
            --annee-danger-text: #fecaca;
        }

        html[data-app-theme="ultra-pro"] .annee-header {
            background: linear-gradient(120deg, #050b18, #102747 65%, #1e40af);
        }

        html[data-app-theme="ultra-pro"] .annee-main-card,
        html[data-app-theme="ultra-pro"] .annee-card-body {
            background: var(--annee-surface);
        }

        html[data-app-theme="ultra-pro"] .annee-card-header {
            background: linear-gradient(120deg, #0b1933, #1e3a8a);
        }

        html[data-app-theme="ultra-pro"] .annee-input {
            color: #eaf0ff !important;
            background: #17253c !important;
            border-color: #3b5275 !important;
            color-scheme: dark;
        }

        html[data-app-theme="ultra-pro"] .annee-input::placeholder {
            color: #94a3b8 !important;
        }

        html[data-app-theme="ultra-pro"] .annee-cancel-btn,
        html[data-app-theme="ultra-pro"] .annee-reset-btn {
            background: #1b2c48;
            border-color: #3b5275;
            color: #eaf0ff;
        }

        html[data-app-theme="ultra-pro"] .annee-period-status.valid {
            color: #bbf7d0;
            background: #123c2a;
            border-color: #166534;
        }

        html[data-app-theme="ultra-pro"] .annee-period-status.invalid {
            color: #fecaca;
            background: #451a1a;
            border-color: #7f1d1d;
        }

        /* =====================================================
       ÉMERAUDE
    ===================================================== */

        html[data-app-theme="emerald"] .annee-create-page {
            --annee-primary: #059669;
            --annee-primary-dark: #047857;
            --annee-heading: #123c32;
            --annee-text: #36594e;
            --annee-muted: #648276;
            --annee-surface: #ffffff;
            --annee-background: #f0fdf8;
            --annee-border: #cce9dc;
            --annee-input-bg: #ffffff;
            --annee-input-border: #b7dfcd;
            --annee-info-bg: #ecfdf5;
            --annee-info-text: #065f46;
        }

        html[data-app-theme="emerald"] .annee-header {
            background: linear-gradient(120deg, #064e3b, #047857 65%, #10b981);
        }

        html[data-app-theme="emerald"] .annee-eyebrow,
        html[data-app-theme="emerald"] .annee-title i {
            color: #a7f3d0;
        }

        html[data-app-theme="emerald"] .annee-card-header {
            background: linear-gradient(120deg, #065f46, #059669);
        }

        html[data-app-theme="emerald"] .annee-save-btn {
            background: linear-gradient(120deg, #047857, #059669);
        }

        html[data-app-theme="emerald"] .annee-input:focus {
            border-color: #059669 !important;
            box-shadow: 0 0 0 3px rgba(5, 150, 105, .12) !important;
        }

        /* =====================================================
       CRÈME PRESTIGE
    ===================================================== */

        html[data-app-theme="warm"] .annee-create-page {
            --annee-primary: #a16207;
            --annee-primary-dark: #854d0e;
            --annee-heading: #49351e;
            --annee-text: #66543d;
            --annee-muted: #927d60;
            --annee-surface: #fffdf8;
            --annee-background: #faf4e8;
            --annee-border: #e8dcc5;
            --annee-input-bg: #fffdf8;
            --annee-input-border: #ddc9a8;
            --annee-info-bg: #fef7e6;
            --annee-info-text: #854d0e;
        }

        html[data-app-theme="warm"] .annee-header {
            background: linear-gradient(120deg, #49351e, #78552d 65%, #a16207);
        }

        html[data-app-theme="warm"] .annee-eyebrow,
        html[data-app-theme="warm"] .annee-title i {
            color: #f6d68a;
        }

        html[data-app-theme="warm"] .annee-card-header {
            background: linear-gradient(120deg, #49351e, #78552d);
        }

        html[data-app-theme="warm"] .annee-save-btn {
            background: linear-gradient(120deg, #854d0e, #b7791f);
        }

        html[data-app-theme="warm"] .annee-input:focus {
            border-color: #a16207 !important;
            box-shadow: 0 0 0 3px rgba(161, 98, 7, .12) !important;
        }

        /* RESPONSIVE */

        @media (max-width: 768px) {
            .annee-header {
                padding: 20px;
            }

            .annee-title {
                font-size: 19px;
            }

            .annee-card-body {
                padding: 17px;
            }

            .annee-form-actions {
                flex-direction: column-reverse;
                align-items: stretch;
            }

            .annee-form-actions .btn {
                width: 100%;
            }

            .annee-period-arrow {
                transform: rotate(90deg);
            }

            .annee-period-preview .col-md-2 {
                padding: 0;
            }
        }
    </style>

    <script>
        document.addEventListener('DOMContentLoaded', function() {

            const dateDebut = document.getElementById('date_debut');
            const dateFin = document.getElementById('date_fin');

            const previewDebut = document.getElementById('previewDebut');
            const previewFin = document.getElementById('previewFin');
            const periodeStatus = document.getElementById('periodeStatus');

            function formaterDate(date) {
                if (!date) return 'Non définie';

                const morceaux = date.split('-');

                if (morceaux.length !== 3) return date;

                return morceaux[2] + '/' + morceaux[1] + '/' + morceaux[0];
            }

            function actualiserPeriode() {

                const debut = dateDebut.value;
                const fin = dateFin.value;

                previewDebut.textContent = formaterDate(debut);
                previewFin.textContent = formaterDate(fin);

                periodeStatus.className = 'annee-period-status mt-3';

                if (!debut || !fin) {
                    periodeStatus.innerHTML =
                        '<i class="bi bi-info-circle"></i> Renseignez les deux dates pour visualiser la période.';
                    return;
                }

                if (fin > debut) {
                    periodeStatus.classList.add('valid');
                    periodeStatus.innerHTML =
                        '<i class="bi bi-check-circle-fill"></i> La période scolaire est cohérente.';
                } else {
                    periodeStatus.classList.add('invalid');
                    periodeStatus.innerHTML =
                        '<i class="bi bi-exclamation-circle-fill"></i> La date de fin doit être postérieure à la date de début.';
                }
            }

            if (dateDebut && dateFin) {

                dateDebut.addEventListener('change', function() {
                    dateFin.min = this.value || '';
                    actualiserPeriode();
                });

                dateFin.addEventListener('change', actualiserPeriode);

                // Initialisation avec les anciennes valeurs après validation Laravel
                if (dateDebut.value) {
                    dateFin.min = dateDebut.value;
                }

                actualiserPeriode();
            }

            // Réinitialisation de l'aperçu
            const form = document.getElementById('anneeForm');

            if (form) {
                form.addEventListener('reset', function() {
                    setTimeout(function() {
                        if (dateFin) {
                            dateFin.removeAttribute('min');
                        }

                        actualiserPeriode();
                    }, 0);
                });
            }

        });
    </script>
@endsection
