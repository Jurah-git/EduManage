@extends('layouts.app')

@section('content')

    <div class="edit-inscription-page">
        <style>
            /* =====================================================
               INSCRIPTIONS - MODIFICATION PREMIUM EDUMANAGE
            ===================================================== */

            .edit-inscription-page {
                --edit-bg: #f3f6fc;
                --edit-card: #ffffff;
                --edit-text: #172b46;
                --edit-muted: #718096;
                --edit-border: #e5ebf4;
                --edit-soft: #f6f8fc;
                --edit-input: #ffffff;
                --edit-input-text: #263445;
                --edit-primary: #2563eb;
                --edit-gold: #f2cc70;
                min-height: 100vh;
                padding: 25px;
                color: var(--edit-text);
                background: var(--edit-bg);
            }

            .edit-inscription {
                max-width: 1250px;
                margin: auto;
            }

            /* TOPBAR */

            .edit-topbar {
                display: flex;
                align-items: center;
                justify-content: space-between;
                gap: 15px;
                flex-wrap: wrap;
                margin-bottom: 22px;
            }

            .edit-topbar h2 {
                font-size: 25px;
                font-weight: 850;
                color: var(--edit-text);
                margin: 0 0 6px;
                letter-spacing: -.5px;
            }

            .edit-topbar p {
                color: var(--edit-muted);
                font-size: 13px;
                margin: 0;
            }

            .edit-back-btn {
                display: inline-flex;
                align-items: center;
                gap: 9px;
                padding: 11px 16px;
                background: var(--edit-card);
                border: 1px solid var(--edit-border);
                color: var(--edit-text) !important;
                border-radius: 11px;
                text-decoration: none;
                font-size: 13px;
                font-weight: 750;
                transition: .2s ease;
            }

            .edit-back-btn:hover {
                transform: translateY(-2px);
                border-color: var(--edit-primary);
            }

            /* BANNIÈRE PREMIUM */

            .edit-header {
                position: relative;
                overflow: hidden;
                display: flex;
                align-items: center;
                gap: 18px;
                padding: 29px 31px;
                border-radius: 19px;
                margin-bottom: 24px;
                color: #fff;
                background: linear-gradient(120deg, #0b1933 0%, #142e55 48%, #245da5 100%);
                border: 1px solid rgba(242, 204, 112, .28);
                box-shadow: 0 10px 28px rgba(11, 25, 51, .17);
                isolation: isolate;
            }

            .edit-header::before {
                content: "";
                position: absolute;
                width: 300px;
                height: 300px;
                right: -95px;
                top: -185px;
                border-radius: 50%;
                border: 1px solid rgba(255, 255, 255, .13);
                box-shadow:
                    0 0 0 25px rgba(255, 255, 255, .025),
                    0 0 0 55px rgba(255, 255, 255, .02);
                pointer-events: none;
                z-index: -1;
            }

            .edit-header::after {
                content: "";
                position: absolute;
                width: 180px;
                height: 180px;
                right: 190px;
                bottom: -145px;
                border-radius: 50%;
                background: rgba(242, 204, 112, .09);
                pointer-events: none;
                z-index: -1;
            }

            .edit-header-icon {
                width: 59px;
                height: 59px;
                flex-shrink: 0;
                display: flex;
                align-items: center;
                justify-content: center;
                border-radius: 16px;
                background: rgba(255, 255, 255, .13);
                border: 1px solid rgba(255, 255, 255, .18);
                color: var(--edit-gold);
                font-size: 25px;
            }

            .edit-header-content {
                min-width: 0;
            }

            .edit-header-eyebrow {
                display: block;
                color: var(--edit-gold);
                font-size: 10px;
                font-weight: 850;
                letter-spacing: 1.7px;
                text-transform: uppercase;
                margin-bottom: 7px;
            }

            .edit-header h3 {
                font-weight: 850;
                font-size: 20px;
                margin: 0 0 7px;
                color: #fff;
            }

            .edit-header p {
                margin: 0;
                font-size: 13px;
                color: rgba(255, 255, 255, .77);
            }

            .edit-reference {
                margin-left: auto;
                position: relative;
                z-index: 1;
                padding: 12px 17px;
                background: rgba(255, 255, 255, .10);
                border: 1px solid rgba(242, 204, 112, .35);
                border-radius: 12px;
                color: #fff;
                font-size: 12px;
                font-weight: 850;
                white-space: nowrap;
                text-align: center;
            }

            .edit-reference small {
                display: block;
                color: var(--edit-gold);
                font-size: 9px;
                letter-spacing: 1px;
                margin-bottom: 5px;
            }

            /* ALERTES */

            .edit-validation-alert {
                border-radius: 13px;
                margin-bottom: 20px;
                padding: 17px 20px;
            }

            /* CARTES */

            .edit-card {
                background: var(--edit-card);
                border: 1px solid var(--edit-border);
                border-radius: 17px;
                box-shadow: 0 5px 20px rgba(30, 50, 80, .045);
                margin-bottom: 21px;
                overflow: hidden;
                transition: box-shadow .2s ease, border-color .2s ease;
            }

            .edit-card:hover {
                box-shadow: 0 8px 25px rgba(30, 50, 80, .065);
            }

            .edit-card-header {
                display: flex;
                align-items: center;
                gap: 14px;
                padding: 19px 24px;
                border-bottom: 1px solid var(--edit-border);
                background: var(--edit-card);
            }

            .edit-card-icon {
                width: 43px;
                height: 43px;
                flex-shrink: 0;
                display: flex;
                align-items: center;
                justify-content: center;
                border-radius: 13px;
                font-size: 19px;
            }

            .edit-icon-blue {
                background: #eaf2ff;
                color: #2563eb;
            }

            .edit-icon-purple {
                background: #f1edff;
                color: #7653cb;
            }

            .edit-icon-orange {
                background: #fff3e7;
                color: #d97706;
            }

            .edit-card-header h5 {
                margin: 0 0 5px;
                font-size: 15px;
                font-weight: 850;
                color: var(--edit-text);
            }

            .edit-card-header p {
                margin: 0;
                color: var(--edit-muted);
                font-size: 12px;
            }

            .edit-card-body {
                padding: 24px;
            }

            /* CHAMPS */

            .edit-field {
                margin-bottom: 21px;
            }

            .edit-field:last-child {
                margin-bottom: 0;
            }

            .edit-label {
                display: block;
                font-size: 12px;
                font-weight: 800;
                margin-bottom: 8px;
                color: var(--edit-text);
            }

            .edit-required {
                color: #ef4444;
            }

            .edit-control {
                display: block;
                width: 100%;
                min-height: 46px;
                border: 1px solid var(--edit-border);
                border-radius: 11px;
                padding: 10px 13px;
                background: var(--edit-input);
                color: var(--edit-input-text);
                outline: none;
                font-size: 13px;
                transition: border-color .2s, box-shadow .2s;
            }

            .edit-control:focus {
                border-color: var(--edit-primary);
                box-shadow: 0 0 0 3px rgba(37, 99, 235, .11);
            }

            .edit-control option {
                background: var(--edit-card);
                color: var(--edit-text);
            }

            textarea.edit-control {
                min-height: 120px;
                resize: vertical;
            }

            .edit-control.is-invalid {
                border-color: #ef4444;
            }

            .edit-error {
                color: #dc3545;
                font-size: 11px;
                margin-top: 6px;
            }

            .edit-help {
                color: var(--edit-muted);
                font-size: 11px;
                margin-top: 7px;
                line-height: 1.6;
            }

            /* PROFIL ÉLÈVE */

            .edit-student {
                display: flex;
                align-items: center;
                gap: 15px;
                padding: 18px;
                border-radius: 14px;
                background: var(--edit-soft);
                border: 1px solid var(--edit-border);
                margin-bottom: 24px;
            }

            .edit-student-avatar {
                width: 56px;
                height: 56px;
                flex-shrink: 0;
                display: flex;
                align-items: center;
                justify-content: center;
                border-radius: 50%;
                background: #dbeafe;
                color: #2563eb;
                font-size: 21px;
                font-weight: 850;
            }

            .edit-student-info {
                flex: 1;
                min-width: 0;
            }

            .edit-student-info strong {
                display: block;
                font-size: 15px;
                font-weight: 850;
                color: var(--edit-text);
                margin-bottom: 5px;
            }

            .edit-student-info span {
                color: var(--edit-muted);
                font-size: 12px;
            }

            .edit-student-tag {
                padding: 7px 11px;
                background: rgba(37, 99, 235, .10);
                color: #2563eb;
                border-radius: 20px;
                font-size: 10px;
                font-weight: 850;
                white-space: nowrap;
            }

            /* TYPE AUTOMATIQUE */

            .edit-type {
                display: flex;
                align-items: center;
                gap: 14px;
                padding: 17px;
                border-radius: 13px;
                background: #eff6ff;
                border: 1px solid #d7e7fb;
            }

            .edit-type-icon {
                width: 42px;
                height: 42px;
                display: flex;
                align-items: center;
                justify-content: center;
                flex-shrink: 0;
                background: rgba(37, 99, 235, .10);
                color: #2563eb;
                border-radius: 11px;
                font-size: 19px;
            }

            .edit-type strong {
                display: block;
                font-size: 14px;
                color: #245d96;
                margin-bottom: 5px;
            }

            .edit-type span {
                font-size: 12px;
                color: #65778d;
                line-height: 1.5;
            }

            /* ACTIONS */

            .edit-actions {
                display: flex;
                justify-content: flex-end;
                gap: 11px;
                flex-wrap: wrap;
                padding: 20px 23px;
                background: var(--edit-card);
                border: 1px solid var(--edit-border);
                border-radius: 16px;
                margin-top: 5px;
                box-shadow: 0 5px 18px rgba(30, 50, 80, .035);
            }

            .edit-btn {
                border: 0;
                border-radius: 11px;
                padding: 12px 19px;
                font-size: 13px;
                font-weight: 800;
                text-decoration: none;
                display: inline-flex;
                align-items: center;
                justify-content: center;
                gap: 8px;
                cursor: pointer;
                transition: .2s ease;
            }

            .edit-btn:hover {
                transform: translateY(-2px);
            }

            .edit-btn-primary {
                background: linear-gradient(135deg, #1d4ed8, #2563eb);
                color: white;
                box-shadow: 0 5px 14px rgba(37, 99, 235, .2);
            }

            .edit-btn-primary:hover {
                color: white;
                box-shadow: 0 7px 18px rgba(37, 99, 235, .27);
            }

            .edit-btn-secondary {
                background: var(--edit-soft);
                color: var(--edit-text);
                border: 1px solid var(--edit-border);
            }

            .edit-btn-secondary:hover {
                background: var(--edit-border);
                color: var(--edit-text);
            }

            /* =====================================================
               THÈME CLAIR CLASSIQUE
            ===================================================== */

            html[data-app-theme="clair"] .edit-inscription-page,
            html[data-app-theme="light"] .edit-inscription-page {
                --edit-bg: #f3f6fc;
                --edit-card: #ffffff;
                --edit-text: #172b46;
                --edit-muted: #718096;
                --edit-border: #e5ebf4;
                --edit-soft: #f6f8fc;
                --edit-input: #ffffff;
                --edit-input-text: #263445;
                --edit-primary: #2563eb;
            }

            /* =====================================================
               THÈMES SOMBRES
            ===================================================== */

            html[data-app-theme="dark"] .edit-inscription-page,
            html[data-app-theme="ultra-pro"] .edit-inscription-page {
                --edit-bg: #0c1424;
                --edit-card: #172338;
                --edit-text: #e7edf7;
                --edit-muted: #9aaac0;
                --edit-border: #30415b;
                --edit-soft: #1d2d45;
                --edit-input: #101c30;
                --edit-input-text: #e5edf8;
                --edit-primary: #60a5fa;
                --edit-gold: #f2cc70;
            }

            html[data-app-theme="dark"] .edit-back-btn,
            html[data-app-theme="ultra-pro"] .edit-back-btn {
                background: #172338;
                color: #e7edf7 !important;
                border-color: #30415b;
            }

            html[data-app-theme="dark"] .edit-card,
            html[data-app-theme="ultra-pro"] .edit-card {
                box-shadow: 0 6px 22px rgba(0, 0, 0, .15);
            }

            html[data-app-theme="dark"] .edit-student,
            html[data-app-theme="ultra-pro"] .edit-student {
                background: #1d2d45;
                border-color: #354d6c;
            }

            html[data-app-theme="dark"] .edit-student-info strong,
            html[data-app-theme="ultra-pro"] .edit-student-info strong {
                color: #f1f5f9;
            }

            html[data-app-theme="dark"] .edit-student-info span,
            html[data-app-theme="ultra-pro"] .edit-student-info span {
                color: #a5b4c8;
            }

            html[data-app-theme="dark"] .edit-student-avatar,
            html[data-app-theme="ultra-pro"] .edit-student-avatar {
                background: #263f5d;
                color: #93c5fd;
            }

            html[data-app-theme="dark"] .edit-student-tag,
            html[data-app-theme="ultra-pro"] .edit-student-tag {
                background: #263f5d;
                color: #93c5fd;
            }

            html[data-app-theme="dark"] .edit-type,
            html[data-app-theme="ultra-pro"] .edit-type {
                background: #172b45;
                border-color: #29496e;
            }

            html[data-app-theme="dark"] .edit-type strong,
            html[data-app-theme="ultra-pro"] .edit-type strong {
                color: #93c5fd;
            }

            html[data-app-theme="dark"] .edit-type span,
            html[data-app-theme="ultra-pro"] .edit-type span {
                color: #a5b4c8;
            }

            html[data-app-theme="dark"] .edit-type-icon,
            html[data-app-theme="ultra-pro"] .edit-type-icon {
                background: #233b5d;
                color: #93c5fd;
            }

            html[data-app-theme="dark"] .edit-btn-secondary,
            html[data-app-theme="ultra-pro"] .edit-btn-secondary {
                background: #24344c;
                border-color: #3b4d66;
                color: #e2e8f0;
            }

            html[data-app-theme="dark"] .edit-btn-secondary:hover,
            html[data-app-theme="ultra-pro"] .edit-btn-secondary:hover {
                background: #30445f;
                color: #fff;
            }

            html[data-app-theme="dark"] .edit-inscription-page .alert-danger,
            html[data-app-theme="ultra-pro"] .edit-inscription-page .alert-danger {
                background: #451f2b;
                border-color: #7f293b;
                color: #fecdd3;
            }

            /* =====================================================
               THÈME ÉMERAUDE
            ===================================================== */

            html[data-app-theme="emerald"] .edit-inscription-page {
                --edit-primary: #16865d;
                --edit-gold: #f2cc70;
            }

            html[data-app-theme="emerald"] .edit-header {
                background: linear-gradient(120deg, #092d27 0%, #105c49 52%, #16865d 100%);
                border-color: rgba(242, 204, 112, .3);
            }

            html[data-app-theme="emerald"] .edit-icon-blue {
                background: #e2f5eb;
                color: #16865d;
            }

            html[data-app-theme="emerald"] .edit-icon-purple {
                background: #e8f5ee;
                color: #16865d;
            }

            html[data-app-theme="emerald"] .edit-icon-orange {
                background: #fff3e7;
                color: #b66b37;
            }

            html[data-app-theme="emerald"] .edit-btn-primary {
                background: linear-gradient(135deg, #16865d, #0d704d);
            }

            html[data-app-theme="emerald"] .edit-student-tag {
                background: rgba(22, 134, 93, .11);
                color: #16865d;
            }

            html[data-app-theme="emerald"] .edit-type {
                background: #e8f6ee;
                border-color: #c9e9d6;
            }

            html[data-app-theme="emerald"] .edit-type strong {
                color: #13734f;
            }

            html[data-app-theme="emerald"] .edit-type-icon {
                background: #d6efdf;
                color: #16865d;
            }

            /* =====================================================
               THÈME CRÈME PRESTIGE / WARM
            ===================================================== */

            html[data-app-theme="warm"] .edit-inscription-page {
                --edit-bg: #f8f3eb;
                --edit-card: #fffdf9;
                --edit-text: #49372b;
                --edit-muted: #907d6d;
                --edit-border: #eadfce;
                --edit-soft: #f8f1e7;
                --edit-input: #fffdf9;
                --edit-input-text: #49372b;
                --edit-primary: #b66b37;
                --edit-gold: #f5d69b;
            }

            html[data-app-theme="warm"] .edit-header {
                background: linear-gradient(120deg, #39291f 0%, #75472e 52%, #b66b37 100%);
                border-color: rgba(245, 214, 155, .35);
            }

            html[data-app-theme="warm"] .edit-icon-blue {
                background: #fff0df;
                color: #b66b37;
            }

            html[data-app-theme="warm"] .edit-icon-purple {
                background: #f8eadc;
                color: #95613c;
            }

            html[data-app-theme="warm"] .edit-icon-orange {
                background: #fff0df;
                color: #b66b37;
            }

            html[data-app-theme="warm"] .edit-btn-primary {
                background: linear-gradient(135deg, #b66b37, #92512b);
            }

            html[data-app-theme="warm"] .edit-student-tag {
                background: #f8eadc;
                color: #92512b;
            }

            html[data-app-theme="warm"] .edit-type {
                background: #fff3e6;
                border-color: #ead7c0;
            }

            html[data-app-theme="warm"] .edit-type strong {
                color: #92512b;
            }

            html[data-app-theme="warm"] .edit-type-icon {
                background: #f7e4d1;
                color: #b66b37;
            }

            /* =====================================================
               RESPONSIVE
            ===================================================== */

            @media(max-width: 768px) {
                .edit-inscription-page {
                    padding: 14px;
                }

                .edit-topbar h2 {
                    font-size: 21px;
                }

                .edit-header {
                    padding: 21px;
                    flex-wrap: wrap;
                }

                .edit-header-icon {
                    width: 49px;
                    height: 49px;
                    font-size: 21px;
                }

                .edit-header h3 {
                    font-size: 17px;
                }

                .edit-reference {
                    margin-left: 0;
                    width: 100%;
                    text-align: left;
                }

                .edit-card-header,
                .edit-card-body {
                    padding: 17px;
                }

                .edit-student {
                    align-items: flex-start;
                    flex-wrap: wrap;
                }

                .edit-student-tag {
                    margin-left: 71px;
                }

                .edit-actions {
                    flex-direction: column-reverse;
                }

                .edit-btn {
                    width: 100%;
                }
            }

            @media(max-width: 480px) {
                .edit-inscription-page {
                    padding: 10px;
                }

                .edit-header {
                    gap: 13px;
                    padding: 17px;
                }

                .edit-header h3 {
                    font-size: 15px;
                }

                .edit-header p {
                    font-size: 12px;
                }

                .edit-card-header {
                    gap: 10px;
                }

                .edit-card-icon {
                    width: 38px;
                    height: 38px;
                }

                .edit-student {
                    gap: 11px;
                    padding: 13px;
                }

                .edit-student-info strong {
                    font-size: 13px;
                }
            }
        </style>

        <div class="edit-inscription">

            {{-- TOPBAR --}}
            <div class="edit-topbar">
                <div>
                    <h2><i class="bi bi-pencil-square me-2"></i>Modifier une inscription</h2>
                    <p>Gestion et mise à jour du dossier administratif de l'élève.</p>
                </div>

                <a href="{{ route('inscriptions.index') }}" class="edit-back-btn">
                    <i class="bi bi-arrow-left"></i>
                    Retour aux inscriptions
                </a>
            </div>

            {{-- BANNIÈRE --}}
            <div class="edit-header">
                <div class="edit-header-icon">
                    <i class="bi bi-journal-text"></i>
                </div>

                <div class="edit-header-content">
                    <span class="edit-header-eyebrow">Gestion des inscriptions</span>
                    <h3>Modification du dossier d'inscription</h3>
                    <p>Vérifiez les informations avant d'enregistrer les modifications.</p>
                </div>

                <div class="edit-reference">
                    <small>NUMÉRO DU DOSSIER</small>
                    INS-{{ str_pad($inscription->id, 5, '0', STR_PAD_LEFT) }}
                </div>
            </div>

            {{-- ERREURS --}}
            @if ($errors->any())
                <div class="alert alert-danger edit-validation-alert">
                    <strong><i class="bi bi-exclamation-triangle me-2"></i>Veuillez corriger les erreurs suivantes
                        :</strong>
                    <ul class="mb-0 mt-2">
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            <form method="POST" action="{{ route('inscriptions.update', $inscription->id) }}">
                @csrf
                @method('PUT')

                {{-- 1. INFORMATIONS DE L'ÉLÈVE --}}
                <div class="edit-card">

                    <div class="edit-card-header">
                        <div class="edit-card-icon edit-icon-blue">
                            <i class="bi bi-person-badge"></i>
                        </div>
                        <div>
                            <h5>Informations de l'élève</h5>
                            <p>Sélectionnez l'élève concerné par cette inscription.</p>
                        </div>
                    </div>

                    <div class="edit-card-body">

                        <div class="edit-student" id="editStudentInfo">
                            <div class="edit-student-avatar" id="editStudentAvatar">
                                <i class="bi bi-person-fill"></i>
                            </div>

                            <div class="edit-student-info">
                                <strong>{{ $inscription->eleve->nom ?? '' }}
                                    {{ $inscription->eleve->prenom ?? '' }}</strong>
                                <span>Matricule : {{ $inscription->eleve->matricule ?? 'Non renseigné' }}</span>
                            </div>

                            <span class="edit-student-tag">ÉLÈVE SÉLECTIONNÉ</span>
                        </div>

                        <div class="edit-field">
                            <label class="edit-label" for="edit_eleve_id">
                                Élève <span class="edit-required">*</span>
                            </label>

                            <select name="eleve_id" id="edit_eleve_id"
                                class="edit-control @error('eleve_id') is-invalid @enderror" required>

                                @foreach ($eleves as $eleve)
                                    <option value="{{ $eleve->id }}" data-matricule="{{ $eleve->matricule }}"
                                        data-nom="{{ $eleve->nom }}" data-prenom="{{ $eleve->prenom }}"
                                        data-deja-inscrit="{{ in_array($eleve->id, $elevesAvecHistorique) ? 'oui' : 'non' }}"
                                        {{ old('eleve_id', $inscription->eleve_id) == $eleve->id ? 'selected' : '' }}>
                                        {{ $eleve->nom }} {{ $eleve->prenom }} — {{ $eleve->matricule }}
                                    </option>
                                @endforeach

                            </select>

                            @error('eleve_id')
                                <div class="edit-error">{{ $message }}</div>
                            @enderror

                            <div class="edit-help">
                                Le changement d'élève actualise automatiquement les informations affichées.
                            </div>
                        </div>

                        <div class="edit-field">
                            <label class="edit-label">Type d'inscription automatique</label>

                            <div class="edit-type">
                                <div class="edit-type-icon">
                                    <i class="bi bi-arrow-repeat"></i>
                                </div>

                                <div>
                                    <strong id="edit_type_titre">Chargement...</strong>
                                    <span id="edit_type_description">
                                        Type déterminé selon l'historique de l'élève.
                                    </span>
                                </div>
                            </div>
                        </div>

                    </div>
                </div>

                {{-- 2. DÉTAILS DE L'INSCRIPTION --}}
                <div class="edit-card">

                    <div class="edit-card-header">
                        <div class="edit-card-icon edit-icon-purple">
                            <i class="bi bi-clipboard-check"></i>
                        </div>
                        <div>
                            <h5>Détails de l'inscription</h5>
                            <p>Année scolaire, classe, date et statut du dossier.</p>
                        </div>
                    </div>

                    <div class="edit-card-body">

                        <div class="row">

                            <div class="col-md-6">
                                <div class="edit-field">
                                    <label class="edit-label" for="edit_classe_id">
                                        Classe <span class="edit-required">*</span>
                                    </label>

                                    <select name="classe_id" id="edit_classe_id"
                                        class="edit-control @error('classe_id') is-invalid @enderror" required>

                                        @foreach ($classes as $classe)
                                            <option value="{{ $classe->id }}"
                                                {{ old('classe_id', $inscription->classe_id) == $classe->id ? 'selected' : '' }}>
                                                {{ $classe->nom }}
                                            </option>
                                        @endforeach

                                    </select>

                                    @error('classe_id')
                                        <div class="edit-error">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>

                            <div class="col-md-6">
                                <div class="edit-field">
                                    <label class="edit-label" for="edit_annee_scolaire_id">
                                        Année scolaire <span class="edit-required">*</span>
                                    </label>

                                    <select name="annee_scolaire_id" id="edit_annee_scolaire_id"
                                        class="edit-control @error('annee_scolaire_id') is-invalid @enderror" required>

                                        @foreach ($anneesScolaires as $annee)
                                            <option value="{{ $annee->id }}"
                                                {{ old('annee_scolaire_id', $inscription->annee_scolaire_id) == $annee->id ? 'selected' : '' }}>
                                                {{ $annee->nom }} {{ $annee->active ? '(Active)' : '' }}
                                            </option>
                                        @endforeach

                                    </select>

                                    @error('annee_scolaire_id')
                                        <div class="edit-error">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>

                            <div class="col-md-6">
                                <div class="edit-field">
                                    <label class="edit-label" for="edit_date_inscription">
                                        Date d'inscription <span class="edit-required">*</span>
                                    </label>

                                    <input type="date" name="date_inscription" id="edit_date_inscription"
                                        class="edit-control @error('date_inscription') is-invalid @enderror"
                                        value="{{ old('date_inscription', $inscription->date_inscription?->format('Y-m-d')) }}"
                                        required>

                                    @error('date_inscription')
                                        <div class="edit-error">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>

                            <div class="col-md-6">
                                <div class="edit-field">
                                    <label class="edit-label" for="edit_statut">
                                        Statut <span class="edit-required">*</span>
                                    </label>

                                    <select name="statut" id="edit_statut"
                                        class="edit-control @error('statut') is-invalid @enderror" required>

                                        <option value="en_attente"
                                            {{ old('statut', $inscription->statut) == 'en_attente' ? 'selected' : '' }}>
                                            En attente
                                        </option>

                                        <option value="validee"
                                            {{ old('statut', $inscription->statut) == 'validee' ? 'selected' : '' }}>
                                            Validée
                                        </option>

                                        <option value="annulee"
                                            {{ old('statut', $inscription->statut) == 'annulee' ? 'selected' : '' }}>
                                            Annulée
                                        </option>

                                    </select>

                                    @error('statut')
                                        <div class="edit-error">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>

                        </div>

                    </div>
                </div>

                {{-- 3. FRAIS ET OBSERVATIONS --}}
                <div class="edit-card">

                    <div class="edit-card-header">
                        <div class="edit-card-icon edit-icon-orange">
                            <i class="bi bi-wallet2"></i>
                        </div>
                        <div>
                            <h5>Informations financières et observations</h5>
                            <p>Montant des frais et informations complémentaires.</p>
                        </div>
                    </div>

                    <div class="edit-card-body">

                        <div class="edit-field">
                            <label class="edit-label" for="edit_frais_inscription">
                                Frais d'inscription (Ar)
                            </label>

                            <input type="number" name="frais_inscription" id="edit_frais_inscription"
                                class="edit-control @error('frais_inscription') is-invalid @enderror" min="0"
                                step="0.01" value="{{ old('frais_inscription', $inscription->frais_inscription) }}"
                                placeholder="0">

                            <div class="edit-help">
                                Indiquez le montant des frais d'inscription. Saisissez 0 si aucun frais n'est demandé.
                            </div>

                            @error('frais_inscription')
                                <div class="edit-error">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="edit-field">
                            <label class="edit-label" for="edit_observations">
                                Observations administratives
                            </label>

                            <textarea name="observations" id="edit_observations" class="edit-control @error('observations') is-invalid @enderror"
                                placeholder="Ajouter une observation...">{{ old('observations', $inscription->observations) }}</textarea>

                            @error('observations')
                                <div class="edit-error">{{ $message }}</div>
                            @enderror
                        </div>

                    </div>
                </div>

                {{-- ACTIONS --}}
                <div class="edit-actions">

                    <a href="{{ route('inscriptions.show', $inscription->id) }}" class="edit-btn edit-btn-secondary">
                        <i class="bi bi-x-circle"></i>
                        Annuler
                    </a>

                    <button type="submit" class="edit-btn edit-btn-primary">
                        <i class="bi bi-save2"></i>
                        Enregistrer les modifications
                    </button>

                </div>

            </form>

        </div>
    </div>

    {{-- JAVASCRIPT : TYPE AUTOMATIQUE ET ÉLÈVE SÉLECTIONNÉ --}}
    <script>
        document.addEventListener('DOMContentLoaded', function() {

            const selectEleve = document.getElementById('edit_eleve_id');

            const titre = document.getElementById('edit_type_titre');
            const description = document.getElementById('edit_type_description');

            const studentInfo = document.getElementById('editStudentInfo');
            const studentAvatar = document.getElementById('editStudentAvatar');

            if (!selectEleve || !titre || !description || !studentInfo) {
                return;
            }

            function actualiserType() {

                const option = selectEleve.options[selectEleve.selectedIndex];

                if (!option || !option.value) {
                    titre.textContent = 'Aucun élève sélectionné';
                    description.textContent = 'Veuillez sélectionner un élève.';
                    return;
                }

                const dejaInscrit = option.dataset.dejaInscrit === 'oui';

                if (dejaInscrit) {
                    titre.textContent = 'Réinscription';
                    description.textContent =
                        'Cet élève possède déjà un historique dans l’établissement.';
                } else {
                    titre.textContent = 'Nouvelle inscription';
                    description.textContent =
                        'Cet élève sera inscrit pour la première fois dans l’établissement.';
                }

                const nom = option.dataset.nom || '';
                const prenom = option.dataset.prenom || '';
                const matricule = option.dataset.matricule || 'Non renseigné';

                const strong = studentInfo.querySelector('strong');
                const span = studentInfo.querySelector('span');

                if (strong) {
                    strong.textContent = nom + ' ' + prenom;
                }

                if (span) {
                    span.textContent = 'Matricule : ' + matricule;
                }

                if (studentAvatar) {
                    studentAvatar.textContent = prenom.charAt(0).toUpperCase() || '👨‍🎓';
                }
            }

            selectEleve.addEventListener('change', actualiserType);

            // Initialisation avec l'élève déjà sélectionné
            actualiserType();

        });
    </script>

@endsection
