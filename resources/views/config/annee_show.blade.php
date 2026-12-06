@extends('layouts.app')

@section('content')
    <div class="annee-show-page">

        {{-- EN-TÊTE --}}
        <div class="annee-show-header">
            <div class="annee-show-heading">
                <div class="annee-show-icon">
                    <i class="bi bi-calendar3"></i>
                </div>
                <div>
                    <div class="annee-show-eyebrow">CONFIGURATION DE L'ÉTABLISSEMENT</div>
                    <h2>Détail de l'année scolaire</h2>
                    <p>Consultez les informations et la période de cette année scolaire.</p>
                </div>
            </div>

            <a href="{{ route('config.annees-scolaires.index') }}" class="annee-show-back">
                <i class="bi bi-arrow-left"></i>
                Retour à la liste
            </a>
        </div>

        {{-- CARTE PRINCIPALE --}}
        <div class="annee-show-card">

            <div class="annee-show-card-header">
                <div class="annee-show-card-title">
                    <div class="annee-show-calendar-icon">
                        <i class="bi bi-calendar-check"></i>
                    </div>
                    <div>
                        <span>ANNÉE SCOLAIRE</span>
                        <h4>{{ $anneeScolaire->nom }}</h4>
                    </div>
                </div>

                @if ($anneeScolaire->active)
                    <span class="annee-show-status status-current">
                        <span class="status-dot"></span>
                        Année en cours
                    </span>
                @else
                    <span class="annee-show-status status-disabled">
                        <span class="status-dot"></span>
                        Année inactive
                    </span>
                @endif
            </div>

            <div class="annee-show-card-body">

                <div class="annee-show-section-title">
                    <i class="bi bi-info-circle"></i>
                    Informations générales
                </div>

                <div class="annee-show-info-grid">

                    {{-- NOM --}}
                    <div class="annee-show-info-box">
                        <div class="annee-show-info-icon icon-blue">
                            <i class="bi bi-calendar3"></i>
                        </div>
                        <div>
                            <span class="annee-show-label">Année scolaire</span>
                            <strong>{{ $anneeScolaire->nom }}</strong>
                        </div>
                    </div>

                    {{-- DATE DÉBUT --}}
                    <div class="annee-show-info-box">
                        <div class="annee-show-info-icon icon-green">
                            <i class="bi bi-calendar-event"></i>
                        </div>
                        <div>
                            <span class="annee-show-label">Date de début</span>
                            <strong>
                                {{ \Carbon\Carbon::parse($anneeScolaire->date_debut)->format('d/m/Y') }}
                            </strong>
                        </div>
                    </div>

                    {{-- DATE FIN --}}
                    <div class="annee-show-info-box">
                        <div class="annee-show-info-icon icon-orange">
                            <i class="bi bi-calendar-event"></i>
                        </div>
                        <div>
                            <span class="annee-show-label">Date de fin</span>
                            <strong>
                                {{ \Carbon\Carbon::parse($anneeScolaire->date_fin)->format('d/m/Y') }}
                            </strong>
                        </div>
                    </div>

                </div>

                {{-- PÉRIODE SCOLAIRE --}}
                <div class="annee-show-period">
                    <div class="annee-show-section-title">
                        <i class="bi bi-calendar-range"></i>
                        Période scolaire
                    </div>

                    <div class="annee-show-period-content">
                        <div class="period-date">
                            <span class="period-indicator indicator-start"></span>
                            <div>
                                <span class="period-label">Début de l'année</span>
                                <strong>
                                    {{ \Carbon\Carbon::parse($anneeScolaire->date_debut)->format('d/m/Y') }}
                                </strong>
                            </div>
                        </div>

                        <div class="period-line">
                            <i class="bi bi-arrow-right"></i>
                        </div>

                        <div class="period-date">
                            <span class="period-indicator indicator-end"></span>
                            <div>
                                <span class="period-label">Fin de l'année</span>
                                <strong>
                                    {{ \Carbon\Carbon::parse($anneeScolaire->date_fin)->format('d/m/Y') }}
                                </strong>
                            </div>
                        </div>
                    </div>
                </div>

                {{-- ÉTAT --}}
                <div class="annee-show-state">
                    <div class="annee-show-state-icon">
                        <i class="bi bi-shield-check"></i>
                    </div>

                    <div class="annee-show-state-content">
                        <strong>État de l'année scolaire</strong>

                        @if ($anneeScolaire->active)
                            <p>Cette année scolaire est actuellement définie comme année en cours.</p>
                        @else
                            <p>Cette année scolaire est enregistrée, mais elle n'est pas actuellement active.</p>
                        @endif
                    </div>

                    @if ($anneeScolaire->active)
                        <span class="annee-show-status status-current">
                            <span class="status-dot"></span>
                            Active
                        </span>
                    @else
                        <span class="annee-show-status status-disabled">
                            <span class="status-dot"></span>
                            Inactive
                        </span>
                    @endif
                </div>

                {{-- ACTIONS --}}
                <div class="annee-show-actions">
                    <a href="{{ route('config.annees-scolaires.edit', $anneeScolaire) }}" class="annee-show-btn btn-edit">
                        <i class="bi bi-pencil-square"></i>
                        Modifier l'année
                    </a>

                    @if (!$anneeScolaire->active)
                        <form action="{{ route('config.annees-scolaires.activer', $anneeScolaire) }}" method="POST"
                            class="d-inline">
                            @csrf
                            @method('PATCH')

                            <button type="submit" class="annee-show-btn btn-activate"
                                onclick="return confirm('Voulez-vous définir cette année scolaire comme année en cours ?')">
                                <i class="bi bi-check-circle"></i>
                                Définir comme année en cours
                            </button>
                        </form>
                    @endif

                    <a href="{{ route('config.annees-scolaires.index') }}" class="annee-show-btn btn-return">
                        <i class="bi bi-arrow-left"></i>
                        Retour à la liste
                    </a>
                </div>

            </div>
        </div>
    </div>

    <style>
        /* =========================================
       DÉTAIL ANNÉE SCOLAIRE - PREMIUM
    ========================================= */

        .annee-show-page {
            --show-primary: #2563eb;
            --show-text: #24344d;
            --show-muted: #718096;
            --show-border: #e5eaf2;
            --show-surface: #ffffff;
            --show-background: #f5f7fb;

            color: var(--show-text);
            padding-bottom: 30px;
        }

        /* EN-TÊTE */

        .annee-show-page .annee-show-header {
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
            position: relative;
            overflow: hidden;
        }

        .annee-show-page .annee-show-heading {
            display: flex;
            align-items: center;
            gap: 17px;
            position: relative;
            z-index: 1;
        }

        .annee-show-page .annee-show-icon {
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

        .annee-show-page .annee-show-eyebrow {
            color: #f2c96d;
            font-size: 10px;
            font-weight: 800;
            letter-spacing: 1.5px;
            margin-bottom: 5px;
        }

        .annee-show-page .annee-show-header h2 {
            color: white;
            font-size: 24px;
            font-weight: 800;
            margin: 0 0 5px;
        }

        .annee-show-page .annee-show-header p {
            color: rgba(255, 255, 255, .72);
            font-size: 12px;
            margin: 0;
        }

        .annee-show-page .annee-show-back {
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
            position: relative;
            z-index: 1;
            transition: .2s;
        }

        .annee-show-page .annee-show-back:hover {
            background: rgba(255, 255, 255, .2);
            color: white;
            transform: translateY(-2px);
        }

        /* CARTE */

        .annee-show-page .annee-show-card {
            background: var(--show-surface);
            border: 1px solid var(--show-border);
            border-radius: 17px;
            overflow: hidden;
            box-shadow: 0 5px 20px rgba(20, 40, 75, .05);
        }

        .annee-show-page .annee-show-card-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            gap: 15px;
            padding: 20px 24px;
            background: var(--show-background);
            border-bottom: 1px solid var(--show-border);
        }

        .annee-show-page .annee-show-card-title {
            display: flex;
            align-items: center;
            gap: 13px;
        }

        .annee-show-page .annee-show-calendar-icon {
            width: 43px;
            height: 43px;
            display: grid;
            place-items: center;
            border-radius: 12px;
            background: #eaf1ff;
            color: #2563eb;
            font-size: 20px;
        }

        .annee-show-page .annee-show-card-title span {
            display: block;
            color: var(--show-muted);
            font-size: 9px;
            font-weight: 800;
            letter-spacing: 1px;
            margin-bottom: 3px;
        }

        .annee-show-page .annee-show-card-title h4 {
            color: var(--show-text);
            font-size: 18px;
            font-weight: 800;
            margin: 0;
        }

        /* BADGES */

        .annee-show-page .annee-show-status {
            display: inline-flex;
            align-items: center;
            gap: 7px;
            padding: 8px 12px;
            border-radius: 30px;
            font-size: 11px;
            font-weight: 800;
            white-space: nowrap;
        }

        .annee-show-page .status-current {
            background: #e7f8ee;
            color: #167b46;
        }

        .annee-show-page .status-disabled {
            background: #edf0f4;
            color: #68778a;
        }

        .annee-show-page .status-dot {
            width: 7px;
            height: 7px;
            border-radius: 50%;
            background: currentColor;
        }

        /* CONTENU */

        .annee-show-page .annee-show-card-body {
            padding: 25px;
        }

        .annee-show-page .annee-show-section-title {
            display: flex;
            align-items: center;
            gap: 9px;
            color: var(--show-text);
            font-size: 14px;
            font-weight: 800;
            margin-bottom: 17px;
        }

        .annee-show-page .annee-show-section-title i {
            color: var(--show-primary);
            font-size: 17px;
        }

        .annee-show-page .annee-show-info-grid {
            display: grid;
            grid-template-columns: repeat(3, minmax(0, 1fr));
            gap: 15px;
        }

        .annee-show-page .annee-show-info-box {
            display: flex;
            align-items: center;
            gap: 13px;
            min-height: 95px;
            padding: 17px;
            border: 1px solid var(--show-border);
            border-radius: 13px;
            background: var(--show-surface);
        }

        .annee-show-page .annee-show-info-icon {
            width: 43px;
            height: 43px;
            display: grid;
            place-items: center;
            flex-shrink: 0;
            border-radius: 12px;
            font-size: 19px;
        }

        .annee-show-page .icon-blue {
            background: #eaf1ff;
            color: #2563eb;
        }

        .annee-show-page .icon-green {
            background: #e7f8ee;
            color: #159451;
        }

        .annee-show-page .icon-orange {
            background: #fff3e4;
            color: #d97706;
        }

        .annee-show-page .annee-show-label {
            display: block;
            color: var(--show-muted);
            font-size: 11px;
            font-weight: 600;
            margin-bottom: 5px;
        }

        .annee-show-page .annee-show-info-box strong {
            display: block;
            color: var(--show-text);
            font-size: 14px;
            font-weight: 800;
        }

        /* PÉRIODE */

        .annee-show-page .annee-show-period {
            margin-top: 28px;
            padding: 20px;
            border: 1px solid var(--show-border);
            border-radius: 14px;
            background: var(--show-background);
        }

        .annee-show-page .annee-show-period-content {
            display: flex;
            align-items: center;
            gap: 20px;
            padding: 10px 5px 2px;
        }

        .annee-show-page .period-date {
            display: flex;
            align-items: center;
            gap: 12px;
        }

        .annee-show-page .period-indicator {
            width: 12px;
            height: 12px;
            border-radius: 50%;
            flex-shrink: 0;
        }

        .annee-show-page .indicator-start {
            background: #16a34a;
            box-shadow: 0 0 0 5px rgba(22, 163, 74, .12);
        }

        .annee-show-page .indicator-end {
            background: #2563eb;
            box-shadow: 0 0 0 5px rgba(37, 99, 235, .12);
        }

        .annee-show-page .period-label {
            display: block;
            color: var(--show-muted);
            font-size: 10px;
            font-weight: 700;
            margin-bottom: 4px;
        }

        .annee-show-page .period-date strong {
            display: block;
            color: var(--show-text);
            font-size: 14px;
            font-weight: 800;
        }

        .annee-show-page .period-line {
            flex: 1;
            min-width: 30px;
            height: 2px;
            display: flex;
            align-items: center;
            justify-content: flex-end;
            background: var(--show-border);
            color: var(--show-primary);
            font-size: 15px;
        }

        /* ÉTAT */

        .annee-show-page .annee-show-state {
            display: flex;
            align-items: center;
            gap: 13px;
            margin-top: 20px;
            padding: 17px;
            border: 1px solid var(--show-border);
            border-radius: 13px;
            background: var(--show-surface);
        }

        .annee-show-page .annee-show-state-icon {
            width: 42px;
            height: 42px;
            display: grid;
            place-items: center;
            flex-shrink: 0;
            border-radius: 12px;
            background: #eaf1ff;
            color: #2563eb;
            font-size: 19px;
        }

        .annee-show-page .annee-show-state-content {
            flex: 1;
        }

        .annee-show-page .annee-show-state-content strong {
            display: block;
            color: var(--show-text);
            font-size: 13px;
            font-weight: 800;
            margin-bottom: 4px;
        }

        .annee-show-page .annee-show-state-content p {
            color: var(--show-muted);
            font-size: 11px;
            margin: 0;
        }

        /* ACTIONS */

        .annee-show-page .annee-show-actions {
            display: flex;
            flex-wrap: wrap;
            align-items: center;
            gap: 10px;
            margin-top: 26px;
            padding-top: 20px;
            border-top: 1px solid var(--show-border);
        }

        .annee-show-page .annee-show-btn {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 8px;
            min-height: 40px;
            padding: 10px 16px;
            border: 1px solid transparent;
            border-radius: 10px;
            font-size: 12px;
            font-weight: 800;
            text-decoration: none;
            cursor: pointer;
            transition: .2s;
        }

        .annee-show-page .annee-show-btn:hover {
            transform: translateY(-2px);
        }

        .annee-show-page .btn-edit {
            background: #fff3d9;
            color: #99610a;
            border-color: #f2dfb8;
        }

        .annee-show-page .btn-activate {
            background: #e7f8ee;
            color: #167b46;
            border-color: #c6ead3;
        }

        .annee-show-page .btn-return {
            background: var(--show-background);
            color: var(--show-text);
            border-color: var(--show-border);
        }

        /* =========================================
       THÈME SOMBRE
    ========================================= */

        html[data-app-theme="dark"] .annee-show-page {
            --show-text: #e5edf8;
            --show-muted: #a0aec0;
            --show-border: #34445b;
            --show-surface: #1c293b;
            --show-background: #142033;
        }

        html[data-app-theme="dark"] .annee-show-page .annee-show-calendar-icon,
        html[data-app-theme="dark"] .annee-show-page .annee-show-state-icon {
            background: #263c60;
            color: #8bb5ff;
        }

        html[data-app-theme="dark"] .annee-show-page .status-disabled {
            background: #34445b;
            color: #cbd5e1;
        }

        /* =========================================
       THÈME ULTRA PRO
    ========================================= */

        html[data-app-theme="ultra-pro"] .annee-show-page {
            --show-text: #e9efff;
            --show-muted: #aab8d2;
            --show-border: #34496b;
            --show-surface: #172944;
            --show-background: #102039;
        }

        html[data-app-theme="ultra-pro"] .annee-show-page .annee-show-calendar-icon,
        html[data-app-theme="ultra-pro"] .annee-show-page .annee-show-state-icon {
            background: #28466e;
            color: #a9caff;
        }

        html[data-app-theme="ultra-pro"] .annee-show-page .status-disabled {
            background: #34496b;
            color: #d3def0;
        }

        /* =========================================
       THÈME ÉMERAUDE
    ========================================= */

        html[data-app-theme="emerald"] .annee-show-page {
            --show-primary: #059669;
        }

        html[data-app-theme="emerald"] .annee-show-page .annee-show-header {
            background: linear-gradient(115deg, #064e3b, #047857 75%, #059669);
        }

        html[data-app-theme="emerald"] .annee-show-page .annee-show-icon {
            color: #a7f3d0;
            border-color: rgba(167, 243, 208, .35);
        }

        html[data-app-theme="emerald"] .annee-show-page .annee-show-calendar-icon,
        html[data-app-theme="emerald"] .annee-show-page .annee-show-state-icon {
            background: #d1fae5;
            color: #047857;
        }

        html[data-app-theme="emerald"] .annee-show-page .annee-show-section-title i {
            color: #059669;
        }

        /* =========================================
       THÈME CRÈME PRESTIGE
    ========================================= */

        html[data-app-theme="warm"] .annee-show-page {
            --show-text: #493b2c;
            --show-muted: #897762;
            --show-border: #e9ddc9;
            --show-surface: #fffaf1;
            --show-background: #f8f0e3;
            --show-primary: #a66b24;
        }

        html[data-app-theme="warm"] .annee-show-page .annee-show-header {
            background: linear-gradient(115deg, #453322, #72502d 75%, #967044);
        }

        html[data-app-theme="warm"] .annee-show-page .annee-show-icon {
            color: #f3dfb6;
        }

        html[data-app-theme="warm"] .annee-show-page .annee-show-calendar-icon,
        html[data-app-theme="warm"] .annee-show-page .annee-show-state-icon {
            background: #f2e5ce;
            color: #95601e;
        }

        html[data-app-theme="warm"] .annee-show-page .annee-show-section-title i {
            color: #a66b24;
        }

        /* RESPONSIVE */

        @media (max-width: 768px) {
            .annee-show-page .annee-show-header {
                align-items: stretch;
                flex-direction: column;
                padding: 21px;
            }

            .annee-show-page .annee-show-header h2 {
                font-size: 20px;
            }

            .annee-show-page .annee-show-back {
                width: 100%;
            }

            .annee-show-page .annee-show-info-grid {
                grid-template-columns: 1fr;
            }

            .annee-show-page .annee-show-period-content {
                align-items: flex-start;
                flex-direction: column;
                gap: 16px;
            }

            .annee-show-page .period-line {
                width: 2px;
                height: 20px;
                min-width: 0;
                margin-left: 5px;
                flex: none;
            }

            .annee-show-page .period-line i {
                display: none;
            }

            .annee-show-page .annee-show-state {
                align-items: flex-start;
                flex-wrap: wrap;
            }

            .annee-show-page .annee-show-state .annee-show-status {
                margin-left: 55px;
            }

            .annee-show-page .annee-show-actions {
                align-items: stretch;
                flex-direction: column;
            }

            .annee-show-page .annee-show-actions form {
                width: 100%;
            }

            .annee-show-page .annee-show-btn {
                width: 100%;
            }
        }

        @media (max-width: 420px) {
            .annee-show-page .annee-show-heading {
                align-items: flex-start;
                gap: 12px;
            }

            .annee-show-page .annee-show-icon {
                width: 45px;
                height: 45px;
                font-size: 21px;
            }

            .annee-show-page .annee-show-card-body {
                padding: 17px;
            }

            .annee-show-page .annee-show-card-header {
                align-items: flex-start;
                flex-direction: column;
            }
        }
    </style>
@endsection
