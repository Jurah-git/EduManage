@extends('layouts.app')

@section('content')
    <div class="container-fluid py-4 parent-dashboard">

        {{-- EN-TÊTE --}}
        <div class="dashboard-hero mb-4">
            <div class="hero-content">
                <div class="hero-label">
                    <i class="bi bi-mortarboard-fill me-2"></i>
                    ESPACE PERSONNEL
                </div>

                <h2 class="hero-title">
                    <i class="bi bi-person-circle me-2"></i>
                    Espace Parent
                </h2>

                <p class="hero-description mb-0">
                    Bienvenue <strong>{{ $parent->prenom }} {{ $parent->nom }}</strong>.
                    Retrouvez ici les informations scolaires de vos enfants.
                </p>
            </div>

            <div class="hero-decoration">
                <i class="bi bi-building"></i>
            </div>
        </div>

        {{-- STATISTIQUES --}}
        <div class="row g-3 mb-4">

            <div class="col-md-4">
                <div class="dashboard-stat stat-blue">
                    <div class="stat-icon">
                        <i class="bi bi-mortarboard-fill"></i>
                    </div>
                    <div class="stat-content">
                        <span class="stat-label">Mes enfants</span>
                        <h3>{{ $parent->eleves->count() }}</h3>
                        <small>Enfants associés à mon compte</small>
                    </div>
                </div>
            </div>

            <div class="col-md-4">
                <div class="dashboard-stat stat-green">
                    <div class="stat-icon">
                        <i class="bi bi-person-check-fill"></i>
                    </div>
                    <div class="stat-content">
                        <span class="stat-label">Statut du compte</span>
                        <h3 class="stat-text">Parent actif</h3>
                        <small>Accès personnel sécurisé</small>
                    </div>
                </div>
            </div>

            <div class="col-md-4">
                <div class="dashboard-stat stat-gold">
                    <div class="stat-icon">
                        <i class="bi bi-building"></i>
                    </div>
                    <div class="stat-content">
                        <span class="stat-label">Plateforme</span>
                        <h3 class="stat-text">EduManage</h3>
                        <small>Gestion scolaire simplifiée</small>
                    </div>
                </div>
            </div>

        </div>

        {{-- INFORMATIONS DU PARENT --}}
        <div class="dashboard-panel mb-4">

            <div class="panel-heading">
                <div class="panel-heading-icon">
                    <i class="bi bi-person-vcard"></i>
                </div>
                <div>
                    <h5>Mes informations</h5>
                    <p>Informations personnelles de votre compte parent</p>
                </div>
            </div>

            <div class="row g-3">

                <div class="col-md-6">
                    <div class="info-item">
                        <span class="info-icon"><i class="bi bi-person"></i></span>
                        <div>
                            <small>Nom</small>
                            <strong>{{ $parent->nom }}</strong>
                        </div>
                    </div>
                </div>

                <div class="col-md-6">
                    <div class="info-item">
                        <span class="info-icon"><i class="bi bi-person"></i></span>
                        <div>
                            <small>Prénom</small>
                            <strong>{{ $parent->prenom }}</strong>
                        </div>
                    </div>
                </div>

                <div class="col-md-6">
                    <div class="info-item">
                        <span class="info-icon"><i class="bi bi-telephone"></i></span>
                        <div>
                            <small>Téléphone</small>
                            <strong>{{ $parent->telephone ?? 'Non renseigné' }}</strong>
                        </div>
                    </div>
                </div>

                <div class="col-md-6">
                    <div class="info-item">
                        <span class="info-icon"><i class="bi bi-envelope"></i></span>
                        <div>
                            <small>Adresse email</small>
                            <strong>{{ $parent->email ?? 'Non renseigné' }}</strong>
                        </div>
                    </div>
                </div>

            </div>
        </div>

        {{-- SERVICES SCOLAIRES --}}
        <div class="section-heading mb-3">
            <div>
                <span class="section-eyebrow">VOTRE ESPACE</span>
                <h4>
                    <i class="bi bi-grid-fill me-2"></i>
                    Mes services scolaires
                </h4>
                <p>Accédez rapidement aux différents services de l'établissement.</p>
            </div>
        </div>

        <div class="row g-3 mb-4">

            {{-- MES ENFANTS --}}
            <div class="col-md-6 col-xl-3">
                <a href="{{ route('parent.enfants') }}" class="parent-service-card service-blue">
                    <div class="service-top">
                        <div class="service-icon"><i class="bi bi-people-fill"></i></div>
                        <span class="service-arrow"><i class="bi bi-arrow-up-right"></i></span>
                    </div>
                    <h6>Mes enfants</h6>
                    <p>Consulter les informations de mes enfants inscrits.</p>
                    <span class="service-link">Consulter <i class="bi bi-arrow-right ms-1"></i></span>
                </a>
            </div>

            {{-- EMPLOI DU TEMPS --}}
            <div class="col-md-6 col-xl-3">
                <a href="{{ route('parent.emploi-temps') }}" class="parent-service-card service-green">
                    <div class="service-top">
                        <div class="service-icon"><i class="bi bi-calendar-week"></i></div>
                        <span class="service-arrow"><i class="bi bi-arrow-up-right"></i></span>
                    </div>
                    <h6>Emploi du temps</h6>
                    <p>Consulter les horaires et les matières de chaque enfant.</p>
                    <span class="service-link">Consulter <i class="bi bi-arrow-right ms-1"></i></span>
                </a>
            </div>

            {{-- NOTES ET BULLETINS --}}
            <div class="col-md-6 col-xl-3">
                <a href="{{ route('parent.notes.index') }}" class="parent-service-card service-indigo">
                    <div class="service-top">
                        <div class="service-icon"><i class="bi bi-mortarboard-fill"></i></div>
                        <span class="service-arrow"><i class="bi bi-arrow-up-right"></i></span>
                    </div>
                    <h6>Notes et bulletins</h6>
                    <p>Consulter les résultats scolaires et les bulletins de mes enfants.</p>
                    <span class="service-link">Consulter <i class="bi bi-arrow-right ms-1"></i></span>
                </a>
            </div>

            {{-- FRAIS ET ÉCOLAGES --}}
            <div class="col-md-6 col-xl-3">
                <a href="{{ route('parent.frais') }}" class="parent-service-card service-green">
                    <div class="service-top">
                        <div class="service-icon"><i class="bi bi-wallet2"></i></div>
                        <span class="service-arrow"><i class="bi bi-arrow-up-right"></i></span>
                    </div>
                    <h6>Frais et écolages</h6>
                    <p>Consulter les frais scolaires, les montants payés et les soldes.</p>
                    <span class="service-link">Consulter <i class="bi bi-arrow-right ms-1"></i></span>
                </a>
            </div>

            {{-- HISTORIQUE DES PAIEMENTS --}}
            <div class="col-md-6 col-xl-3">
                <a href="{{ route('parent.paiements.historique') }}" class="parent-service-card service-blue">
                    <div class="service-top">
                        <div class="service-icon"><i class="bi bi-receipt"></i></div>
                        <span class="service-arrow"><i class="bi bi-arrow-up-right"></i></span>
                    </div>
                    <h6>Historique des paiements</h6>
                    <p>Consulter les paiements et les reçus enregistrés pour vos enfants.</p>
                    <span class="service-link">Consulter <i class="bi bi-arrow-right ms-1"></i></span>
                </a>
            </div>

            {{-- ANNONCES --}}
            <div class="col-md-6 col-xl-3">
                <a href="{{ route('parent.annonces.index') }}" class="parent-service-card service-gold">
                    <div class="service-top">
                        <div class="service-icon"><i class="bi bi-megaphone-fill"></i></div>
                        <span class="service-arrow"><i class="bi bi-arrow-up-right"></i></span>
                    </div>
                    <h6>Annonces et communications</h6>
                    <p>Lire les informations et annonces de l'établissement.</p>
                    <span class="service-link">Consulter <i class="bi bi-arrow-right ms-1"></i></span>
                </a>
            </div>

            {{-- MESSAGERIE --}}
            <div class="col-md-6 col-xl-3">
                <a href="{{ route('parent.messagerie.index') }}" class="parent-service-card service-indigo">
                    <div class="service-top">
                        <div class="service-icon"><i class="bi bi-chat-dots-fill"></i></div>
                        <span class="service-arrow"><i class="bi bi-arrow-up-right"></i></span>
                    </div>
                    <h6>Discussion avec l'administration</h6>
                    <p>Envoyer un message et consulter les réponses de l'établissement.</p>
                    <span class="service-link">Ouvrir la discussion <i class="bi bi-arrow-right ms-1"></i></span>
                </a>
            </div>

            {{-- ACTIVITÉS PARASCOLAIRES --}}
            <div class="col-md-6 col-xl-3">
                <a href="{{ route('parent.activites.index') }}" class="parent-service-card service-green">
                    <div class="service-top">
                        <div class="service-icon"><i class="bi bi-trophy-fill"></i></div>
                        <span class="service-arrow"><i class="bi bi-arrow-up-right"></i></span>
                    </div>
                    <h6>Activités parascolaires</h6>
                    <p>Découvrir les activités proposées par l'école.</p>
                    <span class="service-link">Consulter <i class="bi bi-arrow-right ms-1"></i></span>
                </a>
            </div>

        </div>

        {{-- LISTE DES ENFANTS --}}
        <div class="dashboard-panel children-panel mb-4">

            <div class="children-heading">
                <div class="panel-heading mb-0">
                    <div class="panel-heading-icon">
                        <i class="bi bi-mortarboard-fill"></i>
                    </div>
                    <div>
                        <h5>Mes enfants inscrits</h5>
                        <p>Liste des élèves associés à votre compte</p>
                    </div>
                </div>

                <span class="children-count">
                    {{ $parent->eleves->count() }}
                    {{ $parent->eleves->count() > 1 ? 'enfants' : 'enfant' }}
                </span>
            </div>

            <div class="children-list">

                @forelse($parent->eleves as $eleve)
                    <div class="child-item">

                        <div class="child-avatar">
                            <i class="bi bi-person-badge-fill"></i>
                        </div>

                        <div class="child-information">
                            <h6>{{ $eleve->prenom }} {{ $eleve->nom }}</h6>

                            <div class="child-details">
                                <span>
                                    <i class="bi bi-card-text"></i>
                                    {{ $eleve->matricule ?? 'Matricule non renseigné' }}
                                </span>

                                <span>
                                    <i class="bi bi-building"></i>
                                    {{ $eleve->classe->nom ?? 'Classe non renseignée' }}
                                </span>

                                <span>
                                    <i class="bi bi-people"></i>
                                    {{ $eleve->pivot->lien_parente ?? 'Lien non renseigné' }}
                                </span>
                            </div>
                        </div>

                        <span class="child-status">
                            <i class="bi bi-check-circle-fill me-1"></i>
                            Élève associé
                        </span>

                    </div>

                @empty

                    <div class="empty-children">
                        <div class="empty-icon">
                            <i class="bi bi-person-x-fill"></i>
                        </div>
                        <h6>Aucun enfant associé</h6>
                        <p>Aucun enfant n'est actuellement associé à votre compte.</p>
                    </div>
                @endforelse

            </div>

            <div class="children-footer">
                <a href="{{ route('parent.enfants') }}" class="btn-children">
                    <i class="bi bi-eye-fill me-2"></i>
                    Voir tous mes enfants
                    <i class="bi bi-arrow-right ms-2"></i>
                </a>
            </div>

        </div>

        {{-- PIED DE PAGE --}}
        <div class="dashboard-security">
            <i class="bi bi-shield-lock-fill"></i>
            <span>Espace sécurisé — Consultation des informations scolaires uniquement.</span>
        </div>

    </div>

    <style>
        /* =========================================================
               DASHBOARD PARENT - EDUMANAGE PREMIUM
            ========================================================= */

        .parent-dashboard {
            --parent-primary: #2563eb;
            --parent-primary-dark: #1e40af;
            --parent-navy: #10213f;
            --parent-gold: #e5ad36;
            --parent-green: #16a36a;
            --parent-indigo: #635bdb;
            --parent-text: #17243b;
            --parent-muted: #718096;
            --parent-surface: #ffffff;
            --parent-border: #e8edf5;
            color: var(--parent-text);
        }

        /* CORRECTION POLICE DES ICÔNES */
        .parent-dashboard i.bi,
        .parent-dashboard .bi::before {
            font-family: "bootstrap-icons" !important;
            font-style: normal !important;
            font-weight: normal !important;
        }

        .parent-dashboard i.bi::before {
            display: inline-block;
            line-height: 1;
        }

        /* EN-TÊTE */
        .parent-dashboard .dashboard-hero {
            position: relative;
            overflow: hidden;
            padding: 32px 36px;
            border-radius: 20px;
            color: #fff;
            background: linear-gradient(115deg, #10213f 0%, #173d70 60%, #2563eb 100%);
            box-shadow: 0 12px 30px rgba(16, 33, 63, .16);
        }

        .parent-dashboard .hero-content {
            position: relative;
            z-index: 2;
        }

        .parent-dashboard .hero-label {
            display: inline-flex;
            align-items: center;
            padding: 7px 13px;
            border: 1px solid rgba(255, 255, 255, .2);
            border-radius: 30px;
            background: rgba(255, 255, 255, .11);
            color: #f5d88e;
            font-size: 10px;
            font-weight: 800;
            letter-spacing: 1.2px;
        }

        .parent-dashboard .hero-title {
            margin: 16px 0 8px;
            font-size: clamp(25px, 3vw, 34px);
            font-weight: 800;
            letter-spacing: -.7px;
        }

        .parent-dashboard .hero-description {
            color: rgba(255, 255, 255, .78);
            font-size: 14px;
        }

        .parent-dashboard .hero-description strong {
            color: #fff;
        }

        .parent-dashboard .hero-decoration {
            position: absolute;
            right: 45px;
            top: 50%;
            transform: translateY(-50%);
            color: rgba(255, 255, 255, .09);
            font-size: 125px;
        }

        /* STATISTIQUES */
        .parent-dashboard .dashboard-stat {
            position: relative;
            display: flex;
            align-items: center;
            gap: 17px;
            height: 100%;
            min-height: 125px;
            padding: 22px;
            overflow: hidden;
            background: var(--parent-surface);
            border: 1px solid var(--parent-border);
            border-radius: 17px;
            box-shadow: 0 5px 18px rgba(20, 40, 80, .045);
            transition: transform .2s ease, box-shadow .2s ease;
        }

        .parent-dashboard .dashboard-stat:hover {
            transform: translateY(-3px);
            box-shadow: 0 10px 24px rgba(20, 40, 80, .09);
        }

        .parent-dashboard .stat-icon {
            display: flex;
            align-items: center;
            justify-content: center;
            flex-shrink: 0;
            width: 57px;
            height: 57px;
            border-radius: 16px;
            font-size: 23px;
        }

        .parent-dashboard .stat-blue .stat-icon {
            color: #2563eb;
            background: #eaf1ff;
        }

        .parent-dashboard .stat-green .stat-icon {
            color: #159765;
            background: #e4f7ee;
        }

        .parent-dashboard .stat-gold .stat-icon {
            color: #bd8618;
            background: #fff4d9;
        }

        .parent-dashboard .stat-content {
            min-width: 0;
        }

        .parent-dashboard .stat-label {
            display: block;
            margin-bottom: 4px;
            color: var(--parent-muted);
            font-size: 12px;
            font-weight: 600;
        }

        .parent-dashboard .stat-content h3 {
            margin: 0;
            color: var(--parent-text);
            font-size: 27px;
            font-weight: 800;
        }

        .parent-dashboard .stat-content h3.stat-text {
            font-size: 20px;
        }

        .parent-dashboard .stat-content small {
            display: block;
            margin-top: 4px;
            color: var(--parent-muted);
            font-size: 11px;
        }

        /* PANNEAUX */
        .parent-dashboard .dashboard-panel {
            padding: 25px;
            background: var(--parent-surface);
            border: 1px solid var(--parent-border);
            border-radius: 18px;
            box-shadow: 0 5px 20px rgba(20, 40, 80, .045);
        }

        .parent-dashboard .panel-heading {
            display: flex;
            align-items: center;
            gap: 13px;
            margin-bottom: 22px;
        }

        .parent-dashboard .panel-heading-icon {
            display: flex;
            align-items: center;
            justify-content: center;
            width: 43px;
            height: 43px;
            flex-shrink: 0;
            border-radius: 13px;
            color: #2563eb;
            background: #eaf1ff;
            font-size: 18px;
        }

        .parent-dashboard .panel-heading h5 {
            margin: 0 0 4px;
            color: var(--parent-text);
            font-size: 16px;
            font-weight: 800;
        }

        .parent-dashboard .panel-heading p {
            margin: 0;
            color: var(--parent-muted);
            font-size: 12px;
        }

        /* INFORMATIONS */
        .parent-dashboard .info-item {
            display: flex;
            align-items: center;
            gap: 13px;
            min-height: 73px;
            padding: 13px 15px;
            border: 1px solid var(--parent-border);
            border-radius: 12px;
            background: var(--parent-surface);
        }

        .parent-dashboard .info-icon {
            display: flex;
            align-items: center;
            justify-content: center;
            width: 37px;
            height: 37px;
            flex-shrink: 0;
            border-radius: 10px;
            color: #2563eb;
            background: #eaf1ff;
        }

        .parent-dashboard .info-item small {
            display: block;
            margin-bottom: 3px;
            color: var(--parent-muted);
            font-size: 11px;
        }

        .parent-dashboard .info-item strong {
            display: block;
            color: var(--parent-text);
            font-size: 13px;
            font-weight: 700;
            overflow-wrap: anywhere;
        }

        /* TITRES DE SECTION */
        .parent-dashboard .section-heading {
            display: flex;
            justify-content: space-between;
            align-items: center;
        }

        .parent-dashboard .section-eyebrow {
            color: var(--parent-gold);
            font-size: 10px;
            font-weight: 800;
            letter-spacing: 1.5px;
        }

        .parent-dashboard .section-heading h4 {
            margin: 5px 0;
            color: var(--parent-text);
            font-size: 21px;
            font-weight: 800;
        }

        .parent-dashboard .section-heading h4 i {
            color: #2563eb;
        }

        .parent-dashboard .section-heading p {
            margin: 0;
            color: var(--parent-muted);
            font-size: 12px;
        }

        /* CARTES SERVICES */
        .parent-dashboard .parent-service-card {
            display: flex;
            flex-direction: column;
            height: 100%;
            min-height: 210px;
            padding: 21px;
            text-decoration: none;
            color: var(--parent-text);
            background: var(--parent-surface);
            border: 1px solid var(--parent-border);
            border-radius: 17px;
            box-shadow: 0 4px 15px rgba(20, 40, 80, .035);
            transition: transform .22s ease, box-shadow .22s ease, border-color .22s ease;
        }

        .parent-dashboard .parent-service-card:hover {
            transform: translateY(-5px);
            box-shadow: 0 12px 27px rgba(20, 40, 80, .10);
            border-color: rgba(37, 99, 235, .3);
            color: var(--parent-text);
        }

        .parent-dashboard .service-top {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 17px;
        }

        .parent-dashboard .service-icon {
            display: flex;
            align-items: center;
            justify-content: center;
            width: 49px;
            height: 49px;
            border-radius: 14px;
            font-size: 21px;
        }

        .parent-dashboard .service-arrow {
            display: flex;
            align-items: center;
            justify-content: center;
            width: 29px;
            height: 29px;
            border-radius: 50%;
            color: var(--parent-muted);
            background: rgba(120, 130, 150, .08);
            font-size: 11px;
            transition: .2s ease;
        }

        .parent-dashboard .parent-service-card:hover .service-arrow {
            transform: translate(2px, -2px);
            color: #fff;
            background: var(--parent-primary);
        }

        .parent-dashboard .parent-service-card h6 {
            margin: 0 0 8px;
            color: var(--parent-text);
            font-size: 14px;
            font-weight: 800;
            line-height: 1.4;
        }

        .parent-dashboard .parent-service-card p {
            flex: 1;
            margin: 0 0 15px;
            color: var(--parent-muted);
            font-size: 12px;
            line-height: 1.65;
        }

        .parent-dashboard .service-link {
            font-size: 11px;
            font-weight: 800;
        }

        .parent-dashboard .service-blue .service-icon {
            color: #2563eb;
            background: #eaf1ff;
        }

        .parent-dashboard .service-blue .service-link {
            color: #2563eb;
        }

        .parent-dashboard .service-green .service-icon {
            color: #159765;
            background: #e4f7ee;
        }

        .parent-dashboard .service-green .service-link {
            color: #159765;
        }

        .parent-dashboard .service-indigo .service-icon {
            color: #635bdb;
            background: #efedff;
        }

        .parent-dashboard .service-indigo .service-link {
            color: #635bdb;
        }

        .parent-dashboard .service-gold .service-icon {
            color: #bd8618;
            background: #fff4d9;
        }

        .parent-dashboard .service-gold .service-link {
            color: #bd8618;
        }

        /* ENFANTS */
        .parent-dashboard .children-panel {
            padding: 0;
            overflow: hidden;
        }

        .parent-dashboard .children-heading {
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 15px;
            padding: 22px 25px;
            border-bottom: 1px solid var(--parent-border);
        }

        .parent-dashboard .children-heading .panel-heading {
            margin: 0;
        }

        .parent-dashboard .children-count {
            padding: 7px 13px;
            color: #2563eb;
            background: #eaf1ff;
            border-radius: 30px;
            font-size: 11px;
            font-weight: 800;
            white-space: nowrap;
        }

        .parent-dashboard .children-list {
            padding: 10px 25px;
        }

        .parent-dashboard .child-item {
            display: flex;
            align-items: center;
            gap: 16px;
            padding: 18px 0;
            border-bottom: 1px solid var(--parent-border);
        }

        .parent-dashboard .child-item:last-child {
            border-bottom: 0;
        }

        .parent-dashboard .child-avatar {
            display: flex;
            align-items: center;
            justify-content: center;
            width: 51px;
            height: 51px;
            flex-shrink: 0;
            border-radius: 15px;
            color: #2563eb;
            background: #eaf1ff;
            font-size: 21px;
        }

        .parent-dashboard .child-information {
            flex: 1;
            min-width: 0;
        }

        .parent-dashboard .child-information h6 {
            margin: 0 0 8px;
            color: var(--parent-text);
            font-size: 14px;
            font-weight: 800;
        }

        .parent-dashboard .child-details {
            display: flex;
            flex-wrap: wrap;
            gap: 8px 18px;
        }

        .parent-dashboard .child-details span {
            color: var(--parent-muted);
            font-size: 11px;
        }

        .parent-dashboard .child-details i {
            margin-right: 5px;
            color: #2563eb;
        }

        .parent-dashboard .child-status {
            padding: 7px 12px;
            border-radius: 30px;
            color: #138451;
            background: #e4f7ee;
            font-size: 10px;
            font-weight: 800;
            white-space: nowrap;
        }

        .parent-dashboard .children-footer {
            padding: 16px 25px;
            border-top: 1px solid var(--parent-border);
            background: rgba(120, 130, 150, .025);
        }

        .parent-dashboard .btn-children {
            display: inline-flex;
            align-items: center;
            padding: 10px 17px;
            color: #fff;
            background: linear-gradient(110deg, #2563eb, #1746a2);
            border-radius: 10px;
            text-decoration: none;
            font-size: 12px;
            font-weight: 700;
            transition: .2s ease;
        }

        .parent-dashboard .btn-children:hover {
            color: #fff;
            transform: translateY(-2px);
            box-shadow: 0 6px 15px rgba(37, 99, 235, .22);
        }

        /* AUCUN ENFANT */
        .parent-dashboard .empty-children {
            padding: 35px 15px;
            text-align: center;
        }

        .parent-dashboard .empty-icon {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            width: 60px;
            height: 60px;
            margin-bottom: 12px;
            border-radius: 18px;
            color: #2563eb;
            background: #eaf1ff;
            font-size: 24px;
        }

        .parent-dashboard .empty-children h6 {
            color: var(--parent-text);
            font-weight: 800;
        }

        .parent-dashboard .empty-children p {
            margin: 0;
            color: var(--parent-muted);
            font-size: 12px;
        }

        /* SÉCURITÉ */
        .parent-dashboard .dashboard-security {
            display: flex;
            justify-content: center;
            align-items: center;
            gap: 8px;
            padding: 14px;
            color: var(--parent-muted);
            font-size: 11px;
            text-align: center;
        }

        .parent-dashboard .dashboard-security i {
            color: #159765;
            font-size: 14px;
        }

        /* THÈME SOMBRE */
        html[data-app-theme="dark"] .parent-dashboard,
        html[data-app-theme="ultra-pro"] .parent-dashboard {
            --parent-text: #edf3ff;
            --parent-muted: #aab8ce;
            --parent-surface: #17243a;
            --parent-border: rgba(255, 255, 255, .09);
        }

        html[data-app-theme="dark"] .parent-dashboard .dashboard-stat,
        html[data-app-theme="ultra-pro"] .parent-dashboard .dashboard-stat,
        html[data-app-theme="dark"] .parent-dashboard .dashboard-panel,
        html[data-app-theme="ultra-pro"] .parent-dashboard .dashboard-panel,
        html[data-app-theme="dark"] .parent-dashboard .parent-service-card,
        html[data-app-theme="ultra-pro"] .parent-dashboard .parent-service-card,
        html[data-app-theme="dark"] .parent-dashboard .info-item,
        html[data-app-theme="ultra-pro"] .parent-dashboard .info-item {
            background: var(--parent-surface);
            border-color: var(--parent-border);
        }

        html[data-app-theme="dark"] .parent-dashboard .children-footer,
        html[data-app-theme="ultra-pro"] .parent-dashboard .children-footer {
            background: rgba(255, 255, 255, .025);
        }

        html[data-app-theme="dark"] .parent-dashboard .service-arrow,
        html[data-app-theme="ultra-pro"] .parent-dashboard .service-arrow {
            background: rgba(255, 255, 255, .08);
        }

        /* THÈME ÉMERAUDE */
        html[data-app-theme="emerald"] .parent-dashboard {
            --parent-primary: #059669;
            --parent-primary-dark: #047857;
        }

        html[data-app-theme="emerald"] .parent-dashboard .dashboard-hero {
            background: linear-gradient(115deg, #064e3b, #047857 65%, #10b981);
        }

        html[data-app-theme="emerald"] .parent-dashboard .panel-heading-icon,
        html[data-app-theme="emerald"] .parent-dashboard .info-icon,
        html[data-app-theme="emerald"] .parent-dashboard .child-avatar {
            color: #059669;
            background: #d1fae5;
        }

        html[data-app-theme="emerald"] .parent-dashboard .btn-children {
            background: linear-gradient(110deg, #059669, #047857);
        }

        /* THÈME CRÈME PRESTIGE */
        html[data-app-theme="warm"] .parent-dashboard {
            --parent-text: #493a2c;
            --parent-muted: #8c7b68;
            --parent-surface: #fffdf8;
            --parent-border: #eee4d5;
        }

        html[data-app-theme="warm"] .parent-dashboard .dashboard-hero {
            background: linear-gradient(115deg, #493522, #76532c 65%, #a77a3c);
        }

        html[data-app-theme="warm"] .parent-dashboard .panel-heading-icon,
        html[data-app-theme="warm"] .parent-dashboard .info-icon,
        html[data-app-theme="warm"] .parent-dashboard .child-avatar {
            color: #9b702b;
            background: #f8edd7;
        }

        html[data-app-theme="warm"] .parent-dashboard .btn-children {
            background: linear-gradient(110deg, #9b702b, #76532c);
        }

        /* RESPONSIVE */
        @media (max-width: 767px) {
            .parent-dashboard .dashboard-hero {
                padding: 25px 21px;
            }

            .parent-dashboard .hero-decoration {
                right: 15px;
                font-size: 75px;
            }

            .parent-dashboard .hero-description {
                max-width: 85%;
                line-height: 1.6;
            }

            .parent-dashboard .dashboard-panel {
                padding: 19px;
            }

            .parent-dashboard .children-panel {
                padding: 0;
            }

            .parent-dashboard .children-heading {
                align-items: flex-start;
                padding: 18px;
            }

            .parent-dashboard .children-list {
                padding: 8px 18px;
            }

            .parent-dashboard .child-item {
                align-items: flex-start;
                flex-wrap: wrap;
            }

            .parent-dashboard .child-information {
                width: calc(100% - 70px);
            }

            .parent-dashboard .child-status {
                margin-left: 67px;
            }

            .parent-dashboard .children-footer {
                padding: 15px 18px;
            }

            .parent-dashboard .section-heading h4 {
                font-size: 19px;
            }
        }

        @media (prefers-reduced-motion: reduce) {

            .parent-dashboard *,
            .parent-dashboard *::before,
            .parent-dashboard *::after {
                transition: none !important;
                animation: none !important;
            }
        }
    </style>
@endsection
