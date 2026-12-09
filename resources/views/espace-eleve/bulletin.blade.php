@extends('layouts.app')

@section('content')

    <style>
        /* =========================================================
               ESPACE ÉLÈVE — BULLETIN SCOLAIRE
            ========================================================= */

        .eleve-notes-page {
            --en-navy: #0b1933;
            --en-blue: #2563eb;
            --en-blue-light: #eaf1ff;
            --en-gold: #f2cc70;
            --en-text: #17243b;
            --en-muted: #718096;
            --en-border: #e6ebf2;
            --en-card: #ffffff;
            --en-soft: #f6f8fc;
            --en-table-head: #f6f8fc;
            --en-table-row: #ffffff;
            --en-table-hover: #f1f5fb;

            color: var(--en-text);
            padding: 24px;
            max-width: 100%;
        }

        /* =========================================================
               BOUTONS RETOUR
            ========================================================= */

        .eleve-bulletin-back-container {
            margin-bottom: 18px;
        }

        .eleve-bulletin-back-button {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 9px;
            padding: 11px 17px;
            border-radius: 10px;
            background: #ffffff;
            border: 1px solid var(--en-border);
            color: #2563eb !important;
            text-decoration: none !important;
            font-size: 12px;
            font-weight: 800;
            box-shadow: 0 3px 10px rgba(20, 40, 75, .05);
            transition: all .2s ease;
        }

        .eleve-bulletin-back-button:hover {
            background: #2563eb;
            border-color: #2563eb;
            color: #ffffff !important;
            transform: translateX(-3px);
            box-shadow: 0 5px 14px rgba(37, 99, 235, .18);
        }

        .eleve-bulletin-back-button i {
            font-size: 15px;
        }

        .eleve-bulletin-bottom-back {
            display: flex;
            justify-content: center;
            margin-top: 22px;
        }

        /* =========================================================
               HERO
            ========================================================= */

        .eleve-notes-hero {
            position: relative;
            overflow: hidden;
            background: linear-gradient(115deg, #0b1933 0%, #142e56 58%, #1d4b85 100%);
            border-radius: 22px;
            padding: 34px 38px;
            margin-bottom: 24px;
            box-shadow: 0 12px 28px rgba(11, 25, 51, .16);
        }

        .eleve-notes-hero-content {
            position: relative;
            z-index: 2;
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 24px;
        }

        .eleve-notes-eyebrow {
            color: var(--en-gold);
            font-size: 11px;
            font-weight: 800;
            letter-spacing: 1.8px;
            margin-bottom: 12px;
        }

        .eleve-notes-hero h1 {
            color: #ffffff !important;
            font-size: 27px;
            font-weight: 800;
            margin: 0 0 10px;
        }

        .eleve-notes-hero p {
            color: rgba(255, 255, 255, .76) !important;
            font-size: 14px;
            margin: 0;
            max-width: 650px;
        }

        .eleve-notes-hero-icon {
            width: 76px;
            height: 76px;
            min-width: 76px;
            border-radius: 22px;
            display: flex;
            align-items: center;
            justify-content: center;
            background: rgba(255, 255, 255, .12);
            border: 1px solid rgba(255, 255, 255, .2);
            color: var(--en-gold);
            font-size: 34px;
        }

        .eleve-notes-decoration {
            position: absolute;
            border-radius: 50%;
            border: 1px solid rgba(255, 255, 255, .08);
            pointer-events: none;
        }

        .eleve-notes-decoration-one {
            width: 260px;
            height: 260px;
            right: 100px;
            top: -170px;
        }

        .eleve-notes-decoration-two {
            width: 180px;
            height: 180px;
            right: -45px;
            bottom: -115px;
        }

        /* =========================================================
               PANELS
            ========================================================= */

        .eleve-notes-panel {
            background: var(--en-card);
            border: 1px solid var(--en-border);
            border-radius: 18px;
            box-shadow: 0 5px 18px rgba(20, 40, 75, .045);
            margin-bottom: 24px;
            overflow: hidden;
        }

        .eleve-notes-panel-heading {
            padding: 21px 25px;
            border-bottom: 1px solid var(--en-border);
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 15px;
        }

        .eleve-notes-heading-left {
            display: flex;
            align-items: center;
            gap: 13px;
        }

        .eleve-notes-heading-icon {
            width: 43px;
            height: 43px;
            border-radius: 13px;
            display: flex;
            align-items: center;
            justify-content: center;
            background: var(--en-blue-light);
            color: var(--en-blue);
            font-size: 19px;
        }

        .eleve-notes-panel-heading h3 {
            font-size: 16px;
            font-weight: 800;
            margin: 0 0 4px;
            color: var(--en-text);
        }

        .eleve-notes-panel-heading p {
            font-size: 12px;
            color: var(--en-muted);
            margin: 0;
        }

        .eleve-notes-panel-body {
            padding: 25px;
        }

        .eleve-notes-total {
            background: var(--en-soft);
            color: var(--en-muted);
            border: 1px solid var(--en-border);
            padding: 8px 13px;
            border-radius: 10px;
            font-size: 12px;
            font-weight: 700;
            white-space: nowrap;
        }

        /* =========================================================
               IDENTITÉ ÉLÈVE
            ========================================================= */

        .eleve-notes-student-panel {
            display: flex;
            align-items: center;
            gap: 17px;
            padding: 21px 25px;
        }

        .eleve-notes-student-icon {
            width: 54px;
            height: 54px;
            min-width: 54px;
            display: flex;
            align-items: center;
            justify-content: center;
            background: var(--en-blue-light);
            color: var(--en-blue);
            border-radius: 16px;
            font-size: 24px;
        }

        .eleve-notes-student-info {
            flex: 1;
            min-width: 0;
        }

        .eleve-notes-label {
            display: block;
            color: var(--en-muted);
            font-size: 10px;
            font-weight: 800;
            letter-spacing: 1.3px;
            margin-bottom: 3px;
        }

        .eleve-notes-student-info h3 {
            font-size: 17px;
            font-weight: 800;
            margin: 0 0 5px;
            color: var(--en-text);
        }

        .eleve-notes-class {
            font-size: 13px;
            color: var(--en-muted);
        }

        .eleve-notes-student-status {
            padding: 8px 12px;
            background: #eaf8f0;
            color: #16834a;
            border-radius: 10px;
            font-size: 11px;
            font-weight: 700;
            white-space: nowrap;
        }

        /* =========================================================
               PÉRIODES
            ========================================================= */

        .eleve-notes-period {
            border: 1px solid var(--en-border);
            border-radius: 15px;
            overflow: hidden;
            margin-bottom: 25px;
            background: var(--en-card);
        }

        .eleve-notes-period:last-child {
            margin-bottom: 0;
        }

        .eleve-notes-period-heading {
            background: var(--en-soft);
            padding: 15px 18px;
            border-bottom: 1px solid var(--en-border);
        }

        .eleve-notes-period-title {
            display: flex;
            align-items: center;
            gap: 12px;
        }

        .eleve-notes-period-icon {
            width: 38px;
            height: 38px;
            border-radius: 11px;
            background: var(--en-blue-light);
            color: var(--en-blue);
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 17px;
        }

        .eleve-notes-period-title h4 {
            font-size: 14px;
            font-weight: 800;
            color: var(--en-text);
            margin: 0 0 3px;
        }

        .eleve-notes-period-title span {
            font-size: 11px;
            color: var(--en-muted);
        }

        /* =========================================================
               TABLEAU
            ========================================================= */

        .eleve-notes-page .eleve-notes-table {
            --bs-table-color: var(--en-text);
            --bs-table-bg: var(--en-table-row);
            --bs-table-border-color: var(--en-border);
            --bs-table-striped-color: var(--en-text);
            --bs-table-striped-bg: var(--en-soft);
            --bs-table-hover-color: var(--en-text);
            --bs-table-hover-bg: var(--en-table-hover);

            width: 100%;
            margin-bottom: 0;
            color: var(--en-text) !important;
            background-color: var(--en-table-row) !important;
            border-color: var(--en-border) !important;
        }

        .eleve-notes-page .eleve-notes-table>thead>tr>th {
            background-color: var(--en-table-head) !important;
            color: var(--en-muted) !important;
            font-size: 10px;
            font-weight: 800;
            text-transform: uppercase;
            letter-spacing: .7px;
            padding: 15px 18px;
            border-color: var(--en-border) !important;
            white-space: nowrap;
            box-shadow: none !important;
        }

        .eleve-notes-page .eleve-notes-table>tbody>tr>td {
            background-color: var(--en-table-row) !important;
            color: var(--en-text) !important;
            padding: 15px 18px;
            border-color: var(--en-border) !important;
            font-size: 13px;
            vertical-align: middle;
            box-shadow: none !important;
        }

        .eleve-notes-page .eleve-notes-table>tbody>tr {
            background-color: var(--en-table-row) !important;
            color: var(--en-text) !important;
        }

        .eleve-notes-page .eleve-notes-table>tbody>tr:hover>td {
            background-color: var(--en-table-hover) !important;
            color: var(--en-text) !important;
        }

        .eleve-notes-page .eleve-notes-table>tbody>tr:last-child>td {
            border-bottom: 0;
        }

        .eleve-notes-subject {
            display: flex;
            align-items: center;
            gap: 10px;
            font-weight: 700;
            color: var(--en-text) !important;
        }

        .eleve-notes-subject span {
            color: var(--en-text) !important;
        }

        .eleve-notes-subject-icon {
            width: 33px;
            height: 33px;
            min-width: 33px;
            border-radius: 9px;
            background: var(--en-soft);
            border: 1px solid var(--en-border);
            display: flex;
            align-items: center;
            justify-content: center;
            color: var(--en-blue);
        }

        .eleve-notes-type {
            display: inline-flex;
            align-items: center;
            gap: 6px;
            padding: 7px 10px;
            border-radius: 8px;
            font-size: 11px;
            font-weight: 700;
            white-space: nowrap;
        }

        .eleve-notes-type.composition {
            background: var(--en-blue-light);
            color: var(--en-blue);
        }

        .eleve-notes-type.journalier {
            background: #e8f5fc;
            color: #087ca8;
        }

        .eleve-notes-grade {
            display: inline-flex;
            align-items: center;
            gap: 5px;
            padding: 7px 11px;
            background: var(--en-soft);
            border: 1px solid var(--en-border);
            border-radius: 9px;
            color: var(--en-text) !important;
            font-size: 14px;
            font-weight: 800;
            font-variant-numeric: tabular-nums;
            white-space: nowrap;
        }

        .eleve-notes-grade-separator {
            color: var(--en-muted) !important;
            font-weight: 500;
        }

        .eleve-notes-coef {
            display: inline-flex;
            min-width: 31px;
            height: 29px;
            align-items: center;
            justify-content: center;
            border-radius: 8px;
            background: var(--en-soft);
            border: 1px solid var(--en-border);
            color: var(--en-text) !important;
            font-weight: 700;
            font-size: 12px;
        }

        /* =========================================================
               ÉTAT VIDE
            ========================================================= */

        .eleve-notes-empty {
            text-align: center;
            padding: 55px 20px;
        }

        .eleve-notes-empty-icon {
            width: 76px;
            height: 76px;
            border-radius: 22px;
            background: var(--en-soft);
            border: 1px solid var(--en-border);
            color: var(--en-muted);
            font-size: 32px;
            display: flex;
            align-items: center;
            justify-content: center;
            margin: 0 auto 18px;
        }

        .eleve-notes-empty h4 {
            font-size: 16px;
            font-weight: 800;
            color: var(--en-text);
            margin-bottom: 8px;
        }

        .eleve-notes-empty p {
            color: var(--en-muted);
            font-size: 13px;
            max-width: 420px;
            margin: 0 auto;
            line-height: 1.7;
        }

        /* =========================================================
               THÈME SOMBRE
            ========================================================= */

        html[data-app-theme="dark"] .eleve-notes-page {
            --en-text: #e6edf7;
            --en-muted: #a1b0c5;
            --en-border: #2a3b54;
            --en-card: #17263d;
            --en-soft: #1d304b;
            --en-blue-light: #203d68;
            --en-table-head: #1d304b;
            --en-table-row: #17263d;
            --en-table-hover: #243954;
        }

        html[data-app-theme="dark"] .eleve-notes-page .eleve-notes-table,
        html[data-app-theme="dark"] .eleve-notes-page .eleve-notes-table>thead,
        html[data-app-theme="dark"] .eleve-notes-page .eleve-notes-table>tbody {
            background-color: #17263d !important;
            color: #e6edf7 !important;
        }

        html[data-app-theme="dark"] .eleve-notes-page .eleve-notes-table>thead>tr>th {
            background-color: #1d304b !important;
            color: #a1b0c5 !important;
        }

        html[data-app-theme="dark"] .eleve-notes-page .eleve-notes-table>tbody>tr>td {
            background-color: #17263d !important;
            color: #e6edf7 !important;
        }

        html[data-app-theme="dark"] .eleve-notes-page .eleve-notes-table>tbody>tr:hover>td {
            background-color: #243954 !important;
            color: #ffffff !important;
        }

        html[data-app-theme="dark"] .eleve-notes-page .eleve-notes-subject,
        html[data-app-theme="dark"] .eleve-notes-page .eleve-notes-subject span,
        html[data-app-theme="dark"] .eleve-notes-page .eleve-notes-grade,
        html[data-app-theme="dark"] .eleve-notes-page .eleve-notes-coef {
            color: #e6edf7 !important;
        }

        html[data-app-theme="dark"] .eleve-notes-page .eleve-notes-type.composition {
            background: #203d68 !important;
            color: #a9c7ff !important;
        }

        html[data-app-theme="dark"] .eleve-notes-page .eleve-notes-type.journalier {
            background: #183b51 !important;
            color: #77d5f5 !important;
        }

        html[data-app-theme="dark"] .eleve-notes-page .eleve-notes-student-status {
            background: #173d32;
            color: #75d6a5;
        }

        html[data-app-theme="dark"] .eleve-notes-page .eleve-bulletin-back-button {
            background: #17263d;
            border-color: #2a3b54;
            color: #a9c7ff !important;
        }

        html[data-app-theme="dark"] .eleve-notes-page .eleve-bulletin-back-button:hover {
            background: #2563eb;
            border-color: #2563eb;
            color: #ffffff !important;
        }

        /* =========================================================
               THÈME ULTRA PRO
            ========================================================= */

        html[data-app-theme="ultra-pro"] .eleve-notes-page {
            --en-navy: #071426;
            --en-blue: #3978f6;
            --en-blue-light: #e9f0ff;
            --en-text: #14233c;
            --en-muted: #748198;
            --en-border: #dfe6f0;
            --en-card: #ffffff;
            --en-soft: #f3f6fb;
            --en-table-head: #f3f6fb;
            --en-table-row: #ffffff;
            --en-table-hover: #edf3fc;
        }

        /* =========================================================
               THÈME ÉMERAUDE
            ========================================================= */

        html[data-app-theme="emerald"] .eleve-notes-page {
            --en-navy: #063d35;
            --en-blue: #059669;
            --en-blue-light: #e5f7ef;
            --en-gold: #a7f3d0;
            --en-text: #153b32;
            --en-muted: #6c8a80;
            --en-border: #dceee6;
            --en-card: #ffffff;
            --en-soft: #f1faf5;
            --en-table-head: #f1faf5;
            --en-table-row: #ffffff;
            --en-table-hover: #eaf7f0;
        }

        html[data-app-theme="emerald"] .eleve-notes-hero {
            background: linear-gradient(115deg, #063d35 0%, #0b594b 58%, #13856c 100%);
        }

        html[data-app-theme="emerald"] .eleve-notes-page .eleve-bulletin-back-button {
            color: #059669 !important;
        }

        html[data-app-theme="emerald"] .eleve-notes-page .eleve-bulletin-back-button:hover {
            background: #059669;
            border-color: #059669;
            color: #ffffff !important;
        }

        /* =========================================================
               THÈME CRÈME PRESTIGE
            ========================================================= */

        html[data-app-theme="warm"] .eleve-notes-page {
            --en-navy: #493b2d;
            --en-blue: #a8793f;
            --en-blue-light: #f7eddf;
            --en-gold: #e9c98e;
            --en-text: #45382b;
            --en-muted: #8b7b69;
            --en-border: #eadfce;
            --en-card: #fffdf9;
            --en-soft: #faf5ec;
            --en-table-head: #faf5ec;
            --en-table-row: #fffdf9;
            --en-table-hover: #f6eddf;
        }

        html[data-app-theme="warm"] .eleve-notes-hero {
            background: linear-gradient(115deg, #493b2d 0%, #6b5540 58%, #92734e 100%);
        }

        html[data-app-theme="warm"] .eleve-notes-page .eleve-notes-student-status {
            background: #edf5e9;
            color: #527b43;
        }

        html[data-app-theme="warm"] .eleve-notes-page .eleve-bulletin-back-button {
            color: #a8793f !important;
        }

        html[data-app-theme="warm"] .eleve-notes-page .eleve-bulletin-back-button:hover {
            background: #a8793f;
            border-color: #a8793f;
            color: #ffffff !important;
        }

        /* =========================================================
               RESPONSIVE
            ========================================================= */

        @media (max-width: 768px) {
            .eleve-notes-page {
                padding: 15px;
            }

            .eleve-notes-hero {
                padding: 27px 23px;
            }

            .eleve-notes-hero h1 {
                font-size: 22px;
            }

            .eleve-notes-hero-icon {
                width: 58px;
                height: 58px;
                min-width: 58px;
                font-size: 26px;
            }

            .eleve-notes-panel-heading,
            .eleve-notes-panel-body {
                padding: 18px;
            }

            .eleve-notes-student-panel {
                padding: 18px;
                flex-wrap: wrap;
            }

            .eleve-notes-student-status {
                margin-left: 71px;
            }

            .eleve-notes-table {
                min-width: 650px;
            }
        }

        @media (max-width: 520px) {
            .eleve-notes-page {
                padding: 10px;
            }

            .eleve-bulletin-back-button {
                width: 100%;
                padding: 12px;
            }

            .eleve-notes-hero {
                border-radius: 17px;
                padding: 23px 19px;
            }

            .eleve-notes-hero-content {
                gap: 10px;
            }

            .eleve-notes-hero h1 {
                font-size: 19px;
            }

            .eleve-notes-hero p {
                font-size: 12px;
                line-height: 1.6;
            }

            .eleve-notes-hero-icon {
                display: none;
            }

            .eleve-notes-panel {
                border-radius: 14px;
            }

            .eleve-notes-panel-heading {
                align-items: flex-start;
                flex-direction: column;
            }

            .eleve-notes-total {
                margin-left: 56px;
            }

            .eleve-notes-student-info h3 {
                font-size: 15px;
            }

            .eleve-notes-student-status {
                margin-left: 0;
            }

            .eleve-notes-panel-body {
                padding: 12px;
            }

            .eleve-notes-period-heading {
                padding: 13px;
            }

            .eleve-notes-empty {
                padding: 40px 12px;
            }
        }
    </style>

    {{-- =========================================================
         CONTENU HTML
    ========================================================= --}}

    <div class="eleve-notes-page">

        {{-- BOUTON RETOUR --}}
        <div class="eleve-bulletin-back-container">
            <a href="{{ url('/espace-eleve/bulletins') }}" class="eleve-bulletin-back-button">
                <i class="bi bi-arrow-left"></i>
                <span>Retour à la liste des bulletins</span>
            </a>
        </div>

        {{-- HERO --}}
        <section class="eleve-notes-hero">
            <div class="eleve-notes-decoration eleve-notes-decoration-one"></div>
            <div class="eleve-notes-decoration eleve-notes-decoration-two"></div>

            <div class="eleve-notes-hero-content">
                <div>
                    <div class="eleve-notes-eyebrow">
                        <i class="bi bi-mortarboard-fill me-2"></i>
                        ESPACE SCOLAIRE
                    </div>

                    <h1>
                        <i class="bi bi-journal-check me-2"></i>
                        Mon bulletin scolaire
                    </h1>

                    <p>
                        Retrouvez vos notes journalières et vos compositions
                        classées par période scolaire.
                    </p>
                </div>

                <div class="eleve-notes-hero-icon">
                    <i class="bi bi-clipboard2-data"></i>
                </div>
            </div>
        </section>

        {{-- IDENTITÉ DE L'ÉLÈVE --}}
        <section class="eleve-notes-panel eleve-notes-student-panel">
            <div class="eleve-notes-student-icon">
                <i class="bi bi-person-badge-fill"></i>
            </div>

            <div class="eleve-notes-student-info">
                <span class="eleve-notes-label">ÉLÈVE</span>
                <h3>{{ $eleve->prenom }} {{ $eleve->nom }}</h3>

                <div class="eleve-notes-class">
                    <i class="bi bi-building me-1"></i>
                    {{ $eleve->classe->nom ?? 'Classe non renseignée' }}
                </div>
            </div>

            <div class="eleve-notes-student-status">
                <i class="bi bi-check-circle-fill me-1"></i>
                Espace personnel
            </div>
        </section>

        {{-- HISTORIQUE DES NOTES --}}
        <section class="eleve-notes-panel">

            <div class="eleve-notes-panel-heading">
                <div class="eleve-notes-heading-left">
                    <div class="eleve-notes-heading-icon">
                        <i class="bi bi-list-check"></i>
                    </div>

                    <div>
                        <h3>Historique des notes</h3>
                        <p>Vos évaluations regroupées par période</p>
                    </div>
                </div>

                <div class="eleve-notes-total">
                    <i class="bi bi-journal-text me-1"></i>
                    {{ $notes->count() }} note(s)
                </div>
            </div>

            <div class="eleve-notes-panel-body">

                @if ($notes->isEmpty())
                    <div class="eleve-notes-empty">
                        <div class="eleve-notes-empty-icon">
                            <i class="bi bi-clipboard-x"></i>
                        </div>

                        <h4>Aucun résultat disponible</h4>

                        <p>
                            Aucune note n'est disponible pour le moment.
                            Vos résultats apparaîtront ici dès leur publication.
                        </p>
                    </div>
                @else
                    @foreach ($notes->groupBy(function ($note) {
            return $note->periode ? $note->periode->nom : 'Période non définie';
        }) as $periodeNom => $notesPeriode)
                        <div class="eleve-notes-period">

                            <div class="eleve-notes-period-heading">
                                <div class="eleve-notes-period-title">
                                    <div class="eleve-notes-period-icon">
                                        <i class="bi bi-calendar3"></i>
                                    </div>

                                    <div>
                                        <h4>{{ $periodeNom }}</h4>
                                        <span>
                                            {{ $notesPeriode->count() }}
                                            évaluation(s)
                                        </span>
                                    </div>
                                </div>
                            </div>

                            <div class="table-responsive">
                                <table class="table eleve-notes-table align-middle mb-0">
                                    <thead>
                                        <tr>
                                            <th>Matière</th>
                                            <th>Évaluation</th>
                                            <th>Note obtenue</th>
                                            <th>Coefficient</th>
                                        </tr>
                                    </thead>

                                    <tbody>
                                        @foreach ($notesPeriode as $note)
                                            <tr>
                                                <td>
                                                    <div class="eleve-notes-subject">
                                                        <div class="eleve-notes-subject-icon">
                                                            <i class="bi bi-book-half"></i>
                                                        </div>

                                                        <span>
                                                            {{ $note->matiere->nom ?? 'Matière inconnue' }}
                                                        </span>
                                                    </div>
                                                </td>

                                                <td>
                                                    @if ($note->type === 'composition')
                                                        <span class="eleve-notes-type composition">
                                                            <i class="bi bi-journal-check"></i>
                                                            Composition
                                                        </span>
                                                    @else
                                                        <span class="eleve-notes-type journalier">
                                                            <i class="bi bi-pencil-square"></i>
                                                            Journalier
                                                        </span>
                                                    @endif
                                                </td>

                                                <td>
                                                    <span class="eleve-notes-grade">
                                                        {{ rtrim(rtrim(number_format($note->valeur, 2, '.', ''), '0'), '.') }}
                                                        <span class="eleve-notes-grade-separator">/</span>
                                                        {{ rtrim(rtrim(number_format($note->base, 2, '.', ''), '0'), '.') }}
                                                    </span>
                                                </td>

                                                <td>
                                                    <span class="eleve-notes-coef">
                                                        {{ $note->coef }}
                                                    </span>
                                                </td>
                                            </tr>
                                        @endforeach
                                    </tbody>
                                </table>
                            </div>

                        </div>
                    @endforeach
                @endif

            </div>
        </section>

        {{-- BOUTON RETOUR EN BAS --}}
        <div class="eleve-bulletin-bottom-back">
            <a href="{{ url('/espace-eleve/bulletins') }}" class="eleve-bulletin-back-button">
                <i class="bi bi-arrow-left"></i>
                Retour à la liste des bulletins
            </a>
        </div>

    </div>

@endsection
