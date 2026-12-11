@extends('layouts.app')

<style>
    /* =========================================================
       EDUMANAGE - MODIFIER UNE PÉRIODE
    ========================================================= */

    .periode-edit-page {
        --pe-text: #17233b;
        --pe-muted: #718096;
        --pe-border: #e7ecf3;
        --pe-card: #ffffff;
        --pe-soft: #f5f7fb;

        padding: 24px;
        color: var(--pe-text);
    }

    .periode-edit-page * {
        box-sizing: border-box;
    }

    /* HERO */

    .pe-hero {
        position: relative;
        overflow: hidden;
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 20px;
        padding: 30px;
        margin-bottom: 25px;
        border-radius: 22px;
        color: #fff;
        background: linear-gradient(120deg, #0b1933 0%, #142d56 55%, #2454a5 100%);
        box-shadow: 0 12px 30px rgba(11, 25, 51, .16);
    }

    .pe-hero::after {
        content: "";
        position: absolute;
        width: 220px;
        height: 220px;
        right: 40px;
        top: -130px;
        border: 35px solid rgba(255, 255, 255, .06);
        border-radius: 50%;
        pointer-events: none;
    }

    .pe-hero-content {
        position: relative;
        z-index: 1;
    }

    .pe-eyebrow {
        display: inline-flex;
        align-items: center;
        gap: 8px;
        margin-bottom: 10px;
        color: #f2cc70;
        font-size: 11px;
        font-weight: 800;
        letter-spacing: 1.7px;
        text-transform: uppercase;
    }

    .pe-hero h1 {
        margin: 0 0 9px;
        color: #fff;
        font-size: clamp(24px, 3vw, 32px);
        font-weight: 850;
        letter-spacing: -.6px;
    }

    .pe-hero p {
        margin: 0;
        color: rgba(255, 255, 255, .76);
        font-size: 13px;
        line-height: 1.7;
    }

    .pe-hero-icon {
        position: relative;
        z-index: 1;
        display: flex;
        align-items: center;
        justify-content: center;
        width: 65px;
        height: 65px;
        flex-shrink: 0;
        border: 1px solid rgba(255, 255, 255, .2);
        border-radius: 19px;
        color: #f2cc70;
        background: rgba(255, 255, 255, .09);
        font-size: 29px;
    }

    /* LAYOUT */

    .pe-layout {
        display: grid;
        grid-template-columns: minmax(0, 1fr) 290px;
        gap: 22px;
        align-items: start;
    }

    .pe-card {
        overflow: hidden;
        border: 1px solid var(--pe-border);
        border-radius: 19px;
        background: var(--pe-card);
        box-shadow: 0 6px 22px rgba(20, 40, 80, .045);
    }

    .pe-card-header {
        display: flex;
        align-items: center;
        gap: 13px;
        padding: 22px 25px;
        border-bottom: 1px solid var(--pe-border);
    }

    .pe-header-icon {
        display: flex;
        align-items: center;
        justify-content: center;
        width: 43px;
        height: 43px;
        flex-shrink: 0;
        border-radius: 13px;
        color: #2563eb;
        background: #edf3ff;
        font-size: 19px;
    }

    .pe-card-header h2 {
        margin: 0;
        color: var(--pe-text);
        font-size: 16px;
        font-weight: 800;
    }

    .pe-card-header p {
        margin: 4px 0 0;
        color: var(--pe-muted);
        font-size: 12px;
    }

    .pe-form-body {
        padding: 25px;
    }

    /* FORMULAIRE */

    .pe-field {
        margin-bottom: 22px;
    }

    .pe-field label {
        display: block;
        margin-bottom: 9px;
        color: var(--pe-text);
        font-size: 12px;
        font-weight: 800;
    }

    .pe-field label i {
        margin-right: 6px;
        color: #2563eb;
    }

    .pe-input-wrapper {
        position: relative;
    }

    .pe-input-wrapper>i {
        position: absolute;
        top: 50%;
        left: 15px;
        z-index: 1;
        color: #718096;
        font-size: 16px;
        transform: translateY(-50%);
        pointer-events: none;
    }

    .pe-input {
        display: block;
        width: 100%;
        min-height: 48px;
        padding: 12px 15px 12px 43px;
        border: 1px solid var(--pe-border);
        border-radius: 11px;
        outline: none;
        color: var(--pe-text);
        background: var(--pe-card);
        font-size: 13px;
        transition: border-color .2s, box-shadow .2s;
    }

    .pe-input:focus {
        border-color: #2563eb;
        box-shadow: 0 0 0 3px rgba(37, 99, 235, .11);
    }

    .pe-input::placeholder {
        color: #a0aec0;
    }

    .pe-field-help {
        display: block;
        margin-top: 7px;
        color: var(--pe-muted);
        font-size: 11px;
    }

    .pe-error {
        display: block;
        margin-top: 7px;
        color: #dc3545;
        font-size: 11px;
        font-weight: 650;
    }

    .pe-date-grid {
        display: grid;
        grid-template-columns: repeat(2, minmax(0, 1fr));
        gap: 16px;
    }

    /* ACTIONS */

    .pe-form-actions {
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 12px;
        padding-top: 20px;
        margin-top: 10px;
        border-top: 1px solid var(--pe-border);
    }

    .pe-btn {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        gap: 9px;
        min-height: 45px;
        padding: 12px 19px;
        border: 0;
        border-radius: 11px;
        font-size: 12px;
        font-weight: 800;
        text-decoration: none !important;
        cursor: pointer;
        transition: .2s ease;
    }

    .pe-btn-primary {
        color: #17233b !important;
        background: linear-gradient(135deg, #ffe6a0, #f2cc70);
        box-shadow: 0 5px 14px rgba(180, 140, 50, .15);
    }

    .pe-btn-primary:hover {
        transform: translateY(-2px);
        box-shadow: 0 8px 18px rgba(180, 140, 50, .22);
    }

    .pe-btn-secondary {
        border: 1px solid var(--pe-border);
        color: var(--pe-text) !important;
        background: var(--pe-soft);
    }

    .pe-btn-secondary:hover {
        border-color: #2563eb;
        color: #2563eb !important;
    }

    /* PANNEAU LATÉRAL */

    .pe-sidebar {
        min-width: 0;
    }

    .pe-side-card {
        padding: 21px;
        margin-bottom: 17px;
        border: 1px solid var(--pe-border);
        border-radius: 17px;
        background: var(--pe-card);
        box-shadow: 0 5px 18px rgba(20, 40, 80, .04);
    }

    .pe-side-title {
        display: flex;
        align-items: center;
        gap: 10px;
        margin-bottom: 16px;
        color: var(--pe-text);
        font-size: 13px;
        font-weight: 850;
    }

    .pe-side-title i {
        color: #2563eb;
        font-size: 17px;
    }

    .pe-info-item {
        display: flex;
        align-items: flex-start;
        gap: 11px;
        padding: 12px 0;
        border-bottom: 1px solid var(--pe-border);
    }

    .pe-info-item:last-child {
        padding-bottom: 0;
        border-bottom: 0;
    }

    .pe-info-icon {
        display: flex;
        align-items: center;
        justify-content: center;
        width: 34px;
        height: 34px;
        flex-shrink: 0;
        border-radius: 10px;
        color: #2563eb;
        background: #edf3ff;
        font-size: 14px;
    }

    .pe-info-text strong {
        display: block;
        margin-bottom: 4px;
        color: var(--pe-text);
        font-size: 11px;
        font-weight: 800;
    }

    .pe-info-text span {
        display: block;
        color: var(--pe-muted);
        font-size: 11px;
        line-height: 1.5;
    }

    .pe-tip {
        padding: 15px;
        border: 1px solid #f2dfad;
        border-radius: 13px;
        color: #795719;
        background: #fff9e9;
        font-size: 11px;
        line-height: 1.7;
    }

    .pe-tip strong {
        display: block;
        margin-bottom: 5px;
        font-size: 12px;
    }

    /* ALERTES */

    .pe-alert {
        display: flex;
        align-items: flex-start;
        gap: 10px;
        padding: 13px 16px;
        margin-bottom: 18px;
        border: 1px solid #f5c2c7;
        border-radius: 11px;
        color: #b02a37;
        background: #fff0f1;
        font-size: 12px;
    }

    .pe-alert ul {
        padding-left: 18px;
        margin: 5px 0 0;
    }

    /* THÈMES */

    html[data-app-theme="dark"] .periode-edit-page {
        --pe-text: #edf3ff;
        --pe-muted: #a5b3c9;
        --pe-border: #293951;
        --pe-card: #142238;
        --pe-soft: #1a2b43;
    }

    html[data-app-theme="dark"] .pe-header-icon,
    html[data-app-theme="dark"] .pe-info-icon {
        color: #9fc2ff;
        background: #203b65;
    }

    html[data-app-theme="dark"] .pe-tip {
        border-color: #65502a;
        color: #f2cc70;
        background: #352d1e;
    }

    html[data-app-theme="ultra-pro"] .pe-hero {
        background: linear-gradient(120deg, #071329, #123c75 60%, #2563eb);
    }

    html[data-app-theme="emerald"] .pe-hero {
        background: linear-gradient(120deg, #073b32, #087f65 60%, #10a37f);
    }

    html[data-app-theme="emerald"] .pe-header-icon,
    html[data-app-theme="emerald"] .pe-info-icon {
        color: #087f65;
        background: #e2f7ef;
    }

    html[data-app-theme="warm"] .pe-hero {
        background: linear-gradient(120deg, #482a1c, #92532f 60%, #c17b43);
    }

    /* RESPONSIVE */

    @media (max-width: 900px) {
        .pe-layout {
            grid-template-columns: 1fr;
        }

        .pe-sidebar {
            display: grid;
            grid-template-columns: repeat(2, minmax(0, 1fr));
            gap: 15px;
        }

        .pe-side-card {
            margin-bottom: 0;
        }
    }

    @media (max-width: 600px) {
        .periode-edit-page {
            padding: 14px;
        }

        .pe-hero {
            padding: 23px 19px;
        }

        .pe-hero-icon {
            width: 48px;
            height: 48px;
            font-size: 21px;
        }

        .pe-date-grid,
        .pe-sidebar {
            grid-template-columns: 1fr;
        }

        .pe-form-body {
            padding: 19px;
        }

        .pe-card-header {
            padding: 18px;
        }

        .pe-form-actions {
            align-items: stretch;
            flex-direction: column-reverse;
        }

        .pe-form-actions .pe-btn {
            width: 100%;
        }
    }
</style>

@section('content')

    <div class="periode-edit-page">

        {{-- EN-TÊTE --}}
        <div class="pe-hero">
            <div class="pe-hero-content">
                <div class="pe-eyebrow">
                    <i class="bi bi-calendar3"></i>
                    ESPACE SCOLARITÉ
                </div>

                <h1>Modifier une période</h1>

                <p>
                    Mettez à jour les informations de cette période scolaire
                    et conservez un calendrier bien organisé.
                </p>
            </div>

            <div class="pe-hero-icon">
                <i class="bi bi-calendar2-check"></i>
            </div>
        </div>

        {{-- ERREURS DE VALIDATION --}}
        @if ($errors->any())
            <div class="pe-alert">
                <i class="bi bi-exclamation-triangle-fill"></i>

                <div>
                    <strong>Veuillez corriger les erreurs suivantes :</strong>

                    <ul>
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            </div>
        @endif

        <div class="pe-layout">

            {{-- FORMULAIRE --}}
            <div class="pe-card">

                <div class="pe-card-header">
                    <div class="pe-header-icon">
                        <i class="bi bi-pencil-square"></i>
                    </div>

                    <div>
                        <h2>Informations de la période</h2>
                        <p>Modifiez les informations ci-dessous.</p>
                    </div>
                </div>

                <div class="pe-form-body">

                    <form method="POST" action="{{ route('periodes.update', $periode->id) }}">

                        @csrf
                        @method('PUT')

                        {{-- NOM --}}
                        <div class="pe-field">
                            <label for="nom">
                                <i class="bi bi-card-heading"></i>
                                Nom de la période
                            </label>

                            <div class="pe-input-wrapper">
                                <i class="bi bi-calendar-event"></i>

                                <input type="text" id="nom" name="nom" class="pe-input"
                                    value="{{ old('nom', $periode->nom) }}" placeholder="Exemple : Premier trimestre"
                                    maxlength="255" required autofocus>
                            </div>

                            <span class="pe-field-help">
                                Modifiez le nom si nécessaire.
                            </span>

                            @error('nom')
                                <span class="pe-error">{{ $message }}</span>
                            @enderror
                        </div>

                        {{-- DATES --}}
                        <div class="pe-date-grid">

                            <div class="pe-field">
                                <label for="date_debut">
                                    <i class="bi bi-calendar-plus"></i>
                                    Date de début
                                </label>

                                <div class="pe-input-wrapper">
                                    <i class="bi bi-calendar-date"></i>

                                    <input type="date" id="date_debut" name="date_debut" class="pe-input"
                                        value="{{ old('date_debut', $periode->date_debut ? \Carbon\Carbon::parse($periode->date_debut)->format('Y-m-d') : '') }}"
                                        required>
                                </div>

                                @error('date_debut')
                                    <span class="pe-error">{{ $message }}</span>
                                @enderror
                            </div>

                            <div class="pe-field">
                                <label for="date_fin">
                                    <i class="bi bi-calendar-check"></i>
                                    Date de fin
                                </label>

                                <div class="pe-input-wrapper">
                                    <i class="bi bi-calendar-date"></i>

                                    <input type="date" id="date_fin" name="date_fin" class="pe-input"
                                        value="{{ old('date_fin', $periode->date_fin ? \Carbon\Carbon::parse($periode->date_fin)->format('Y-m-d') : '') }}"
                                        required>
                                </div>

                                @error('date_fin')
                                    <span class="pe-error">{{ $message }}</span>
                                @enderror
                            </div>

                        </div>

                        {{-- ACTIONS --}}
                        <div class="pe-form-actions">

                            <a href="{{ route('periodes.index') }}" class="pe-btn pe-btn-secondary">
                                <i class="bi bi-arrow-left"></i>
                                Retour à la liste
                            </a>

                            <button type="submit" class="pe-btn pe-btn-primary">
                                <i class="bi bi-arrow-repeat"></i>
                                Enregistrer les modifications
                            </button>

                        </div>

                    </form>

                </div>
            </div>

            {{-- PANNEAU LATÉRAL --}}
            <div class="pe-sidebar">

                <div class="pe-side-card">

                    <div class="pe-side-title">
                        <i class="bi bi-info-circle-fill"></i>
                        Informations utiles
                    </div>

                    <div class="pe-info-item">
                        <div class="pe-info-icon">
                            <i class="bi bi-tag"></i>
                        </div>

                        <div class="pe-info-text">
                            <strong>Nom de la période</strong>
                            <span>Choisissez un nom clair et facilement identifiable.</span>
                        </div>
                    </div>

                    <div class="pe-info-item">
                        <div class="pe-info-icon">
                            <i class="bi bi-calendar-plus"></i>
                        </div>

                        <div class="pe-info-text">
                            <strong>Date de début</strong>
                            <span>Vérifiez le premier jour de la période.</span>
                        </div>
                    </div>

                    <div class="pe-info-item">
                        <div class="pe-info-icon">
                            <i class="bi bi-calendar-check"></i>
                        </div>

                        <div class="pe-info-text">
                            <strong>Date de fin</strong>
                            <span>Vérifiez le dernier jour de la période.</span>
                        </div>
                    </div>

                </div>

                <div class="pe-side-card">

                    <div class="pe-side-title">
                        <i class="bi bi-lightbulb-fill"></i>
                        Conseil
                    </div>

                    <div class="pe-tip">
                        <strong>Vérifiez les dates avant validation</strong>
                        Assurez-vous que la date de fin est postérieure
                        ou égale à la date de début pour conserver
                        un calendrier scolaire cohérent.
                    </div>

                </div>

            </div>

        </div>

    </div>

@endsection
