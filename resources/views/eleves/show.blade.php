@extends('layouts.app')

@section('content')
    <style>
        /* =====================================================
                       FICHE ÉLÈVE - DESIGN PREMIUM
                    ===================================================== */

        .student-show-page {
            --student-navy: #0f172a;
            --student-blue: #2563eb;
            --student-gold: #f2cc70;
            --student-text: #0f172a;
            --student-muted: #64748b;
            --student-surface: #ffffff;
            --student-soft: #f8fafc;
            --student-border: #e2e8f0;
            --student-shadow: 0 15px 45px rgba(15, 23, 42, .08);
        }

        .student-card {
            border-radius: 24px;
            background: var(--student-surface);
            border: 1px solid var(--student-border) !important;
            box-shadow: var(--student-shadow) !important;
        }

        /* HEADER */

        .student-header {
            background: linear-gradient(120deg, #0b1933 0%, #142b50 55%, #1d4d91 100%);
            color: #fff;
            padding: 30px 36px;
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 20px;
            position: relative;
            overflow: hidden;
        }

        .student-header::after {
            content: "";
            position: absolute;
            width: 260px;
            height: 260px;
            border: 1px solid rgba(255, 255, 255, .08);
            border-radius: 50%;
            right: 100px;
            top: -150px;
            box-shadow: 0 0 0 35px rgba(255, 255, 255, .025),
                0 0 0 70px rgba(255, 255, 255, .02);
        }

        .student-header-content,
        .student-badge {
            position: relative;
            z-index: 1;
        }

        .student-eyebrow {
            color: var(--student-gold);
            font-size: 11px;
            font-weight: 800;
            letter-spacing: 1.8px;
            margin-bottom: 9px;
        }

        .student-eyebrow i {
            margin-right: 5px;
        }

        .student-header h3 {
            font-size: 25px;
            letter-spacing: -.5px;
        }

        .student-header-subtitle {
            font-size: 13px;
            color: rgba(255, 255, 255, .72);
        }

        .student-badge {
            background: rgba(255, 255, 255, .12);
            border: 1px solid rgba(255, 255, 255, .2);
            color: #fff;
            padding: 12px 19px;
            border-radius: 13px;
            font-size: 13px;
            font-weight: 800;
            letter-spacing: .5px;
            backdrop-filter: blur(10px);
            white-space: nowrap;
        }

        .student-badge i {
            color: var(--student-gold);
            margin-right: 7px;
        }

        /* PROFIL */

        .photo-section {
            height: 100%;
            min-height: 100%;
            background: linear-gradient(160deg, #f8fafc, #edf2ff);
            display: flex;
            flex-direction: column;
            justify-content: center;
            align-items: center;
            padding: 42px 25px;
            border-right: 1px solid var(--student-border);
        }

        .student-photo-wrapper {
            position: relative;
            margin-bottom: 20px;
        }

        .student-profile-photo {
            width: 190px;
            height: 190px;
            border-radius: 50%;
            object-fit: cover;
            border: 7px solid #fff;
            box-shadow: 0 12px 35px rgba(15, 23, 42, .17);
            transition: transform .3s ease, box-shadow .3s ease;
        }

        .student-profile-photo:hover {
            transform: scale(1.04);
            box-shadow: 0 18px 40px rgba(15, 23, 42, .22);
        }

        .student-photo-status {
            position: absolute;
            bottom: 12px;
            right: 10px;
            width: 34px;
            height: 34px;
            border-radius: 50%;
            background: #16a34a;
            color: #fff;
            border: 4px solid #fff;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 13px;
        }

        .student-profile-label {
            color: #64748b;
            font-size: 10px;
            font-weight: 800;
            letter-spacing: 1.6px;
            margin-bottom: 8px;
        }

        .student-name {
            color: #0f172a;
            font-size: 22px;
            font-weight: 800;
            text-align: center;
            line-height: 1.4;
            margin-bottom: 13px;
            overflow-wrap: anywhere;
        }

        .student-class {
            display: inline-flex;
            align-items: center;
            gap: 8px;
            background: linear-gradient(135deg, #2563eb, #1d4ed8);
            color: #fff;
            padding: 9px 19px;
            border-radius: 50px;
            font-size: 13px;
            font-weight: 700;
            box-shadow: 0 5px 15px rgba(37, 99, 235, .2);
        }

        .student-profile-divider {
            width: 100%;
            height: 1px;
            background: #dbe3ef;
            margin: 28px 0 18px;
        }

        .student-profile-detail {
            width: 100%;
            display: flex;
            justify-content: space-between;
            align-items: center;
            gap: 12px;
            padding: 11px 0;
            border-bottom: 1px dashed #dbe3ef;
            font-size: 12px;
        }

        .student-profile-detail:last-child {
            border-bottom: 0;
        }

        .student-profile-detail span {
            color: #64748b;
        }

        .student-profile-detail strong {
            color: #0f172a;
            font-weight: 800;
            text-align: right;
            overflow-wrap: anywhere;
        }

        /* INFORMATIONS */

        .info-section {
            padding: 38px;
        }

        .info-heading {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 28px;
        }

        .info-heading-eyebrow {
            color: #2563eb;
            font-size: 10px;
            font-weight: 800;
            letter-spacing: 1.5px;
            margin-bottom: 6px;
        }

        .info-section-title {
            color: var(--student-text);
            font-size: 21px;
            font-weight: 800;
            margin: 0;
        }

        .info-heading-icon {
            width: 46px;
            height: 46px;
            border-radius: 14px;
            display: flex;
            align-items: center;
            justify-content: center;
            background: #eff6ff;
            color: #2563eb;
            font-size: 20px;
        }

        /* INFO CARDS */

        .info-card {
            height: 100%;
            min-height: 130px;
            padding: 19px;
            border-radius: 17px;
            background: var(--student-soft);
            border: 1px solid var(--student-border);
            transition: transform .25s ease, box-shadow .25s ease, border-color .25s ease;
        }

        .info-card:hover {
            transform: translateY(-4px);
            border-color: #bfdbfe;
            box-shadow: 0 12px 25px rgba(15, 23, 42, .07);
        }

        .info-icon {
            width: 36px;
            height: 36px;
            border-radius: 11px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 16px;
            margin-bottom: 13px;
        }

        .info-icon.blue {
            background: #dbeafe;
            color: #2563eb;
        }

        .info-icon.purple {
            background: #ede9fe;
            color: #7c3aed;
        }

        .info-icon.orange {
            background: #ffedd5;
            color: #ea580c;
        }

        .info-icon.green {
            background: #dcfce7;
            color: #16a34a;
        }

        .info-icon.cyan {
            background: #cffafe;
            color: #0891b2;
        }

        .info-icon.gold {
            background: #fef3c7;
            color: #b45309;
        }

        .info-label {
            color: var(--student-muted);
            font-size: 11px;
            font-weight: 700;
            margin-bottom: 6px;
        }

        .info-value {
            color: var(--student-text);
            font-size: 16px;
            font-weight: 800;
            overflow-wrap: anywhere;
        }

        /* ACTIONS */

        .student-actions {
            display: flex;
            align-items: center;
            justify-content: space-between;
            flex-wrap: wrap;
            gap: 16px;
            padding-top: 23px;
            border-top: 1px solid var(--student-border);
            margin-top: 5px;
        }

        .student-actions-info {
            display: flex;
            align-items: center;
            gap: 8px;
            color: var(--student-muted);
            font-size: 12px;
            font-weight: 600;
        }

        .student-actions-info i {
            color: #16a34a;
            font-size: 16px;
        }

        .student-btn-edit,
        .student-btn-back {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 8px;
            padding: 11px 19px;
            border-radius: 11px;
            font-size: 13px;
            font-weight: 800;
            transition: all .2s ease;
        }

        .student-btn-edit {
            background: linear-gradient(135deg, #facc15, #eab308);
            color: #422006;
            border: 0;
            box-shadow: 0 5px 12px rgba(234, 179, 8, .18);
        }

        .student-btn-edit:hover {
            background: #eab308;
            color: #422006;
            transform: translateY(-2px);
        }

        .student-btn-back {
            background: #0f172a;
            color: #fff;
            border: 1px solid #0f172a;
        }

        .student-btn-back:hover {
            background: #1e293b;
            color: #fff;
            transform: translateY(-2px);
        }

        /* =====================================================
                       RESPONSIVE
                    ===================================================== */

        @media (max-width: 991px) {
            .photo-section {
                border-right: 0;
                border-bottom: 1px solid var(--student-border);
                padding: 35px 25px;
            }

            .student-profile-photo {
                width: 165px;
                height: 165px;
            }

            .info-section {
                padding: 30px;
            }
        }

        @media (max-width: 576px) {
            .student-show-page {
                padding-left: 10px;
                padding-right: 10px;
            }

            .student-header {
                flex-direction: column;
                align-items: flex-start;
                padding: 25px 22px;
            }

            .student-header h3 {
                font-size: 22px;
            }

            .student-badge {
                align-self: flex-start;
            }

            .info-section {
                padding: 23px 17px;
            }

            .info-section-title {
                font-size: 18px;
            }

            .info-card {
                min-height: 120px;
                padding: 16px;
            }

            .info-value {
                font-size: 14px;
            }

            .student-actions {
                align-items: stretch;
                flex-direction: column;
            }

            .student-actions>div:last-child {
                width: 100%;
            }

            .student-actions .btn {
                flex: 1;
            }
        }

        /* =====================================================
                       THÈME SOMBRE
                    ===================================================== */

        html[data-app-theme="dark"] .student-show-page,
        html[data-app-theme="ultra-pro"] .student-show-page {
            --student-surface: #172235;
            --student-soft: #1e293b;
            --student-border: #334155;
            --student-text: #f1f5f9;
            --student-muted: #a7b4c7;
            --student-shadow: 0 15px 45px rgba(0, 0, 0, .2);
        }

        html[data-app-theme="dark"] .photo-section,
        html[data-app-theme="ultra-pro"] .photo-section {
            background: linear-gradient(160deg, #1e293b, #172235);
        }

        html[data-app-theme="dark"] .student-name,
        html[data-app-theme="dark"] .student-profile-detail strong,
        html[data-app-theme="ultra-pro"] .student-name,
        html[data-app-theme="ultra-pro"] .student-profile-detail strong {
            color: #f1f5f9;
        }

        html[data-app-theme="dark"] .student-profile-label,
        html[data-app-theme="dark"] .student-profile-detail span,
        html[data-app-theme="ultra-pro"] .student-profile-label,
        html[data-app-theme="ultra-pro"] .student-profile-detail span {
            color: #a7b4c7;
        }

        html[data-app-theme="dark"] .student-profile-divider,
        html[data-app-theme="ultra-pro"] .student-profile-divider {
            background: #334155;
        }

        html[data-app-theme="dark"] .student-profile-detail,
        html[data-app-theme="ultra-pro"] .student-profile-detail {
            border-bottom-color: #334155;
        }

        html[data-app-theme="dark"] .info-heading-icon,
        html[data-app-theme="ultra-pro"] .info-heading-icon {
            background: #263c5c;
            color: #93c5fd;
        }

        /* =====================================================
                       THÈME ÉMERAUDE
                    ===================================================== */

        html[data-app-theme="emerald"] .student-header {
            background: linear-gradient(120deg, #064e3b, #065f46, #047857);
        }

        html[data-app-theme="emerald"] .info-heading-eyebrow {
            color: #059669;
        }

        html[data-app-theme="emerald"] .student-class {
            background: linear-gradient(135deg, #059669, #047857);
            box-shadow: 0 5px 15px rgba(5, 150, 105, .2);
        }

        html[data-app-theme="emerald"] .info-card:hover {
            border-color: #6ee7b7;
        }

        html[data-app-theme="emerald"] .info-heading-icon {
            background: #d1fae5;
            color: #047857;
        }

        /* =====================================================
                       THÈME CRÈME / PRESTIGE
                    ===================================================== */

        html[data-app-theme="warm"] .student-header {
            background: linear-gradient(120deg, #292018, #51402d, #78603c);
        }

        html[data-app-theme="warm"] .student-eyebrow {
            color: #f5d69a;
        }

        html[data-app-theme="warm"] .student-class {
            background: linear-gradient(135deg, #9a7540, #79572e);
        }

        html[data-app-theme="warm"] .info-heading-eyebrow {
            color: #9a7540;
        }

        html[data-app-theme="warm"] .info-heading-icon {
            background: #f5ead5;
            color: #8a6637;
        }

        html[data-app-theme="warm"] .info-card:hover {
            border-color: #d6bd91;
        }
            .student-btn-inscrire {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 8px;
            padding: 11px 19px;
            border-radius: 11px;
            font-size: 13px;
            font-weight: 800;
            background: linear-gradient(135deg, #16a34a, #15803d);
            color: #ffffff !important;
            border: 0;
            text-decoration: none;
            box-shadow: 0 5px 12px rgba(22, 163, 74, .20);
            transition: all .2s ease;
        }

        .student-btn-inscrire:hover {
            background: #15803d;
            color: #ffffff !important;
            transform: translateY(-2px);
        }

    </style>

    <div class="container-fluid mt-4 student-show-page">

        {{-- EN-TÊTE DE LA FICHE --}}
        <div class="card border-0 shadow-lg student-card overflow-hidden">

            <div class="student-header">
                <div class="student-header-content">
                    <div class="student-eyebrow">
                        <i class="bi bi-mortarboard-fill"></i>
                        DOSSIER SCOLAIRE
                    </div>

                    <h3 class="mb-1 fw-bold">
                        Fiche Élève
                    </h3>

                    <p class="student-header-subtitle mb-0">
                        Consultez les informations personnelles et scolaires de cet élève.
                    </p>
                </div>

                <div class="student-badge">
                    <i class="bi bi-person-vcard"></i>
                    {{ $eleve->matricule }}
                </div>
            </div>

            {{-- CONTENU --}}
            <div class="card-body p-0">
                <div class="row g-0">

                    {{-- PROFIL ÉLÈVE --}}
                    <div class="col-lg-4">
                        <div class="photo-section">

                            <div class="student-photo-wrapper">
                                @if ($eleve->photo_url)
                                    <img src="{{ $eleve->photo_url }}"
                                        alt="Photo de {{ $eleve->nom }} {{ $eleve->prenom }}"
                                        class="student-profile-photo">
                                @else
                                    <img src="https://ui-avatars.com/api/?name={{ urlencode($eleve->nom . ' ' . $eleve->prenom) }}&background=0D8ABC&color=fff&size=300"
                                        alt="Avatar de {{ $eleve->nom }} {{ $eleve->prenom }}"
                                        class="student-profile-photo">
                                @endif

                                <span class="student-photo-status">
                                    <i class="bi bi-check-lg"></i>
                                </span>
                            </div>

                            <div class="student-profile-label">
                                PROFIL DE L'ÉLÈVE
                            </div>

                            <h4 class="student-name">
                                {{ $eleve->nom }}
                                {{ $eleve->prenom }}
                            </h4>

                            <div class="student-class">
                                <i class="bi bi-book-half"></i>
                                {{ $eleve->classe->nom ?? '-' }}
                            </div>

                            <div class="student-profile-divider"></div>

                            <div class="student-profile-detail">
                                <span>Matricule</span>
                                <strong>{{ $eleve->matricule }}</strong>
                            </div>

                            <div class="student-profile-detail">
                                <span>Numéro de classe</span>
                                <strong>N° {{ $eleve->numero_classe ?? '-' }}</strong>
                            </div>

                        </div>
                    </div>

                    {{-- INFORMATIONS --}}
                    <div class="col-lg-8">
                        <div class="info-section">

                            <div class="info-heading">
                                <div>
                                    <div class="info-heading-eyebrow">
                                        INFORMATIONS GÉNÉRALES
                                    </div>
                                    <h4 class="info-section-title">
                                        Détails de l'élève
                                    </h4>
                                </div>

                                <div class="info-heading-icon">
                                    <i class="bi bi-person-lines-fill"></i>
                                </div>
                            </div>

                            <div class="row">

                                {{-- MATRICULE --}}
                                <div class="col-md-6 mb-4">
                                    <div class="info-card">
                                        <div class="info-icon blue">
                                            <i class="bi bi-person-vcard"></i>
                                        </div>
                                        <div class="info-label">Matricule</div>
                                        <div class="info-value">
                                            {{ $eleve->matricule }}
                                        </div>
                                    </div>
                                </div>

                                {{-- SEXE --}}
                                <div class="col-md-6 mb-4">
                                    <div class="info-card">
                                        <div class="info-icon purple">
                                            <i class="bi bi-gender-ambiguous"></i>
                                        </div>
                                        <div class="info-label">Sexe</div>
                                        <div class="info-value">
                                            {{ $eleve->sexe ?? '-' }}
                                        </div>
                                    </div>
                                </div>

                                {{-- DATE DE NAISSANCE --}}
                                <div class="col-md-6 mb-4">
                                    <div class="info-card">
                                        <div class="info-icon orange">
                                            <i class="bi bi-calendar-heart"></i>
                                        </div>
                                        <div class="info-label">Date de naissance</div>
                                        <div class="info-value">
                                            {{ $eleve->date_naissance ? \Carbon\Carbon::parse($eleve->date_naissance)->format('d/m/Y') : '-' }}
                                        </div>
                                    </div>
                                </div>

                                {{-- CLASSE --}}
                                <div class="col-md-6 mb-4">
                                    <div class="info-card">
                                        <div class="info-icon green">
                                            <i class="bi bi-mortarboard"></i>
                                        </div>
                                        <div class="info-label">Classe</div>
                                        <div class="info-value">
                                            {{ $eleve->classe->nom ?? '-' }}
                                        </div>
                                    </div>
                                </div>

                                {{-- NUMÉRO DE CLASSE --}}
                                <div class="col-md-6 mb-4">
                                    <div class="info-card">
                                        <div class="info-icon cyan">
                                            <i class="bi bi-list-ol"></i>
                                        </div>
                                        <div class="info-label">Numéro de classe</div>
                                        <div class="info-value">
                                            N° {{ $eleve->numero_classe ?? '-' }}
                                        </div>
                                    </div>
                                </div>

                                {{-- DATE D'INSCRIPTION --}}
                                <div class="col-md-6 mb-4">
                                    <div class="info-card">
                                        <div class="info-icon gold">
                                            <i class="bi bi-calendar-check"></i>
                                        </div>
                                        <div class="info-label">Date d'inscription</div>
                                        <div class="info-value">
                                            {{ $eleve->created_at ? $eleve->created_at->format('d/m/Y') : '-' }}
                                        </div>
                                    </div>
                                </div>

                            </div>

                            {{-- ACTIONS --}}
                            <div class="student-actions">

                                <div class="student-actions-info">
                                    <i class="bi bi-shield-check"></i>
                                    <span>Dossier scolaire de l'élève</span>
                                </div>

                                <div class="d-flex flex-wrap gap-2">

                                    @if (auth()->user()->aPermission('inscriptions.creer'))
    <a href="{{ route('inscriptions.create', ['eleve_id' => $eleve->id]) }}"
        class="btn student-btn-inscrire">
        <i class="bi bi-person-plus-fill"></i>
        Inscrire
    </a>
@endif

@if (auth()->user()->aPermission('eleves.modifier'))
                                        <a href="{{ route('eleves.edit', $eleve) }}" class="btn student-btn-edit">
                                            <i class="bi bi-pencil-square"></i>
                                            Modifier
                                        </a>
                                    @endif

                                    <a href="{{ route('eleves.index') }}" class="btn student-btn-back">
                                        <i class="bi bi-arrow-left"></i>
                                        Retour à la liste
                                    </a>

                                </div>
                            </div>

                        </div>
                    </div>

                </div>
            </div>

        </div>
    </div>
@endsection
