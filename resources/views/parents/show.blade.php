@extends('layouts.app')

@section('content')
    @php
        $peutModifier = auth()->user()->aPermission('parents.modifier');
        $nombreEnfants = $parent->eleves->count();
    @endphp

    <div class="container-fluid px-3 px-md-4 py-4 parent-show-page">

        {{-- =========================================
             BANDEAU PRINCIPAL
        ========================================== --}}
        <div class="parent-show-hero">

            <div class="parent-show-hero-content">
                <div class="parent-show-hero-icon">
                    <i class="bi bi-person-vcard-fill"></i>
                </div>

                <div class="parent-show-hero-text">
                    <div class="parent-show-eyebrow">
                        <span></span>
                        ESPACE ADMINISTRATION
                    </div>

                    <h1>Fiche du parent</h1>

                    <p>
                        Consultation des informations et des enfants associés.
                    </p>
                </div>
            </div>

            <div class="parent-show-hero-actions">

                <a href="{{ route('parents.index') }}" class="parent-show-back">
                    <i class="bi bi-arrow-left"></i>
                    <span>Retour à la liste</span>
                </a>

                @if ($peutModifier)
                    <a href="{{ route('parents.edit', $parent->id) }}" class="parent-show-edit">
                        <i class="bi bi-pencil-square"></i>
                        <span>Modifier</span>
                    </a>
                @endif

            </div>
        </div>

        {{-- =========================================
             IDENTITÉ DU PARENT
        ========================================== --}}
        <div class="card parent-profile-card mb-4">

            <div class="card-body profile-card-body">

                <div class="profile-main">

                    <div class="parent-avatar">
                        {{ strtoupper(mb_substr($parent->prenom ?? '', 0, 1)) }}{{ strtoupper(mb_substr($parent->nom ?? '', 0, 1)) }}
                    </div>

                    <div class="profile-identity">

                        <div class="profile-reference">
                            <i class="bi bi-person-badge"></i>
                            FICHE PARENT #{{ $parent->id }}
                        </div>

                        <h2>
                            {{ $parent->nom }} {{ $parent->prenom }}
                        </h2>

                        <p>
                            <i class="bi bi-person-lines-fill me-1"></i>
                            Parent / Responsable légal
                        </p>

                        <div class="profile-badges">

                            <span class="profile-badge children-count-badge">
                                <i class="bi bi-people-fill"></i>
                                {{ $nombreEnfants }}
                                enfant(s) associé(s)
                            </span>

                            @if ($parent->user_id)
                                <span class="profile-badge account-active-badge">
                                    <i class="bi bi-shield-check"></i>
                                    Compte utilisateur associé
                                </span>
                            @else
                                <span class="profile-badge account-inactive-badge">
                                    <i class="bi bi-person-x"></i>
                                    Aucun compte de connexion
                                </span>
                            @endif

                        </div>
                    </div>
                </div>

                <div class="profile-side-info">
                    <div class="profile-side-icon">
                        <i class="bi bi-calendar-check"></i>
                    </div>

                    <div>
                        <small>Fiche créée le</small>
                        <strong>
                            {{ $parent->created_at?->format('d/m/Y') ?? '—' }}
                        </strong>
                        <span>
                            {{ $parent->created_at?->format('H:i') ?? '' }}
                        </span>
                    </div>
                </div>

            </div>
        </div>

        {{-- =========================================
             CONTENU PRINCIPAL
        ========================================== --}}
        <div class="row g-4">

            {{-- COORDONNÉES --}}
            <div class="col-lg-5">

                <div class="card parent-info-card h-100">

                    <div class="card-header parent-card-header">
                        <div class="section-heading">

                            <div class="section-icon">
                                <i class="bi bi-person-lines-fill"></i>
                            </div>

                            <div>
                                <h5>Coordonnées</h5>
                                <small>Informations personnelles du parent</small>
                            </div>

                        </div>
                    </div>

                    <div class="card-body parent-info-body">

                        {{-- Nom complet --}}
                        <div class="info-item">
                            <div class="info-item-icon">
                                <i class="bi bi-person"></i>
                            </div>

                            <div class="info-item-content">
                                <span class="info-label">Nom complet</span>
                                <span class="info-value">
                                    {{ $parent->nom }} {{ $parent->prenom }}
                                </span>
                            </div>
                        </div>

                        {{-- Téléphone principal --}}
                        <div class="info-item">
                            <div class="info-item-icon">
                                <i class="bi bi-telephone"></i>
                            </div>

                            <div class="info-item-content">
                                <span class="info-label">Téléphone principal</span>
                                <span class="info-value">
                                    {{ $parent->telephone ?: 'Non renseigné' }}
                                </span>
                            </div>
                        </div>

                        {{-- Téléphone secondaire --}}
                        <div class="info-item">
                            <div class="info-item-icon">
                                <i class="bi bi-phone"></i>
                            </div>

                            <div class="info-item-content">
                                <span class="info-label">Téléphone secondaire</span>
                                <span class="info-value">
                                    {{ $parent->telephone_secondaire ?: 'Non renseigné' }}
                                </span>
                            </div>
                        </div>

                        {{-- E-mail --}}
                        <div class="info-item">
                            <div class="info-item-icon">
                                <i class="bi bi-envelope"></i>
                            </div>

                            <div class="info-item-content">
                                <span class="info-label">Adresse e-mail</span>
                                <span class="info-value">
                                    {{ $parent->email ?: 'Non renseignée' }}
                                </span>
                            </div>
                        </div>

                        {{-- Profession --}}
                        <div class="info-item">
                            <div class="info-item-icon">
                                <i class="bi bi-briefcase"></i>
                            </div>

                            <div class="info-item-content">
                                <span class="info-label">Profession</span>
                                <span class="info-value">
                                    {{ $parent->profession ?: 'Non renseignée' }}
                                </span>
                            </div>
                        </div>

                        {{-- Adresse --}}
                        <div class="info-item">
                            <div class="info-item-icon">
                                <i class="bi bi-geo-alt"></i>
                            </div>

                            <div class="info-item-content">
                                <span class="info-label">Adresse</span>
                                <span class="info-value">
                                    {{ $parent->adresse ?: 'Non renseignée' }}
                                </span>
                            </div>
                        </div>

                        {{-- Date de création --}}
                        <div class="info-item">
                            <div class="info-item-icon">
                                <i class="bi bi-calendar-event"></i>
                            </div>

                            <div class="info-item-content">
                                <span class="info-label">Fiche créée le</span>
                                <span class="info-value">
                                    {{ $parent->created_at?->format('d/m/Y à H:i') ?? '—' }}
                                </span>
                            </div>
                        </div>

                    </div>
                </div>
            </div>

            {{-- ENFANTS ASSOCIÉS --}}
            <div class="col-lg-7">

                <div class="card parent-info-card h-100">

                    <div class="card-header parent-card-header">

                        <div class="children-heading">

                            <div class="section-heading">
                                <div class="section-icon">
                                    <i class="bi bi-mortarboard-fill"></i>
                                </div>

                                <div>
                                    <h5>Enfants associés</h5>
                                    <small>Élèves liés à ce parent</small>
                                </div>
                            </div>

                            <span class="children-badge">
                                {{ $nombreEnfants }}
                                <small>élève(s)</small>
                            </span>

                        </div>
                    </div>

                    <div class="card-body children-card-body">

                        @forelse ($parent->eleves as $eleve)
                            <div class="student-item">

                                <div class="student-avatar">
                                    <i class="bi bi-mortarboard-fill"></i>
                                </div>

                                <div class="student-content">

                                    <div class="student-name">
                                        {{ $eleve->nom }} {{ $eleve->prenom }}
                                    </div>

                                    <div class="student-matricule">
                                        <i class="bi bi-card-text me-1"></i>
                                        Matricule :
                                        {{ $eleve->matricule ?: 'Non renseigné' }}
                                    </div>

                                    <div class="student-badges">

                                        <span class="student-badge relationship-badge">
                                            <i class="bi bi-people me-1"></i>
                                            {{ $eleve->pivot->lien_parente ?: 'Autre' }}
                                        </span>

                                        @if ($eleve->pivot->responsable_legal)
                                            <span class="student-badge legal-badge">
                                                <i class="bi bi-shield-check me-1"></i>
                                                Responsable légal
                                            </span>
                                        @endif

                                        @if ($eleve->pivot->contact_principal)
                                            <span class="student-badge contact-badge">
                                                <i class="bi bi-telephone-fill me-1"></i>
                                                Contact principal
                                            </span>
                                        @endif

                                    </div>

                                </div>

                                <div class="student-status-icon">
                                    <i class="bi bi-check-circle-fill"></i>
                                </div>

                            </div>

                        @empty

                            <div class="empty-children">

                                <div class="empty-children-icon">
                                    <i class="bi bi-person-plus"></i>
                                </div>

                                <h6>Aucun enfant associé</h6>

                                <p>
                                    Ce parent n'est actuellement associé à aucun élève.
                                </p>

                                @if ($peutModifier)
                                    <a href="{{ route('parents.edit', $parent->id) }}" class="empty-children-action">
                                        <i class="bi bi-link-45deg me-1"></i>
                                        Associer un élève
                                    </a>
                                @endif

                            </div>
                        @endforelse

                    </div>
                </div>
            </div>

        </div>

    </div>

    <style>
        /* =========================================
               VARIABLES GÉNÉRALES
            ========================================= */

        .parent-show-page {
            --show-card: #ffffff;
            --show-text: #243447;
            --show-muted: #718096;
            --show-border: #e4eaf1;
            --show-soft: #f5f8fc;
            --show-primary: #102a43;
            color: var(--show-text);
        }

        /* =========================================
               BANDEAU PREMIUM
            ========================================= */

        .parent-show-page .parent-show-hero {
            position: relative;
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 24px;
            padding: 30px 34px;
            margin-bottom: 28px;
            overflow: hidden;
            border-radius: 22px;
            color: #fff;
            background: linear-gradient(120deg, #0b1933 0%, #142d52 60%, #1d416d 100%);
            box-shadow: 0 12px 30px rgba(8, 25, 51, .18);
        }

        .parent-show-page .parent-show-hero::before {
            content: "";
            position: absolute;
            width: 260px;
            height: 260px;
            right: 12%;
            top: -155px;
            border: 1px solid rgba(255, 255, 255, .10);
            border-radius: 50%;
            box-shadow:
                0 0 0 28px rgba(255, 255, 255, .025),
                0 0 0 58px rgba(255, 255, 255, .02);
            pointer-events: none;
        }

        .parent-show-page .parent-show-hero-content {
            position: relative;
            z-index: 1;
            display: flex;
            align-items: center;
            gap: 20px;
        }

        .parent-show-page .parent-show-hero-icon {
            width: 66px;
            height: 66px;
            flex: 0 0 66px;
            display: grid;
            place-items: center;
            border: 1px solid rgba(255, 201, 40, .4);
            border-radius: 19px;
            color: #ffd45c;
            background: rgba(255, 255, 255, .09);
            font-size: 29px;
        }

        .parent-show-page .parent-show-eyebrow {
            display: flex;
            align-items: center;
            gap: 9px;
            margin-bottom: 7px;
            color: #f2cc70;
            font-size: 10px;
            font-weight: 800;
            letter-spacing: 1.8px;
        }

        .parent-show-page .parent-show-eyebrow span {
            width: 7px;
            height: 7px;
            border-radius: 50%;
            background: #ffc928;
            box-shadow: 0 0 10px rgba(255, 201, 40, .7);
        }

        .parent-show-page .parent-show-hero h1 {
            margin: 0;
            color: #fff;
            font-size: clamp(23px, 3vw, 30px);
            font-weight: 800;
            letter-spacing: -.6px;
        }

        .parent-show-page .parent-show-hero p {
            margin: 7px 0 0;
            color: rgba(255, 255, 255, .75);
            font-size: 13px;
        }

        .parent-show-page .parent-show-hero-actions {
            position: relative;
            z-index: 1;
            display: flex;
            align-items: center;
            gap: 10px;
            flex-wrap: wrap;
        }

        .parent-show-page .parent-show-back,
        .parent-show-page .parent-show-edit {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 9px;
            padding: 12px 18px;
            border-radius: 12px;
            font-size: 13px;
            font-weight: 700;
            text-decoration: none;
            white-space: nowrap;
            transition: all .2s ease;
        }

        .parent-show-page .parent-show-back {
            color: #fff;
            background: rgba(255, 255, 255, .09);
            border: 1px solid rgba(255, 255, 255, .3);
        }

        .parent-show-page .parent-show-back:hover {
            color: #17243b;
            background: #fff;
            border-color: #fff;
            transform: translateY(-2px);
        }

        .parent-show-page .parent-show-edit {
            color: #17243b;
            background: linear-gradient(135deg, #ffdc78, #ffc928);
            border: 1px solid #ffc928;
            box-shadow: 0 4px 12px rgba(0, 0, 0, .12);
        }

        .parent-show-page .parent-show-edit:hover {
            color: #17243b;
            transform: translateY(-2px);
            box-shadow: 0 7px 17px rgba(0, 0, 0, .2);
        }

        /* =========================================
               CARTE PROFIL
            ========================================= */

        .parent-show-page .parent-profile-card,
        .parent-show-page .parent-info-card {
            background: var(--show-card);
            border: 1px solid var(--show-border);
            border-radius: 17px;
            overflow: hidden;
            box-shadow: 0 5px 18px rgba(15, 35, 60, .055);
        }

        .parent-show-page .profile-card-body {
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 25px;
            padding: 26px;
        }

        .parent-show-page .profile-main {
            display: flex;
            align-items: center;
            gap: 22px;
            min-width: 0;
        }

        .parent-show-page .parent-avatar {
            width: 88px;
            height: 88px;
            flex: 0 0 88px;
            display: grid;
            place-items: center;
            border: 4px solid var(--show-card);
            border-radius: 23px;
            color: #fff;
            background: linear-gradient(135deg, #173e68, #3274a9);
            box-shadow: 0 5px 15px rgba(16, 42, 67, .2);
            font-size: 28px;
            font-weight: 800;
        }

        .parent-show-page .profile-identity {
            min-width: 0;
        }

        .parent-show-page .profile-reference {
            display: flex;
            align-items: center;
            gap: 7px;
            margin-bottom: 6px;
            color: #3974a5;
            font-size: 10px;
            font-weight: 800;
            letter-spacing: .8px;
        }

        .parent-show-page .profile-identity h2 {
            margin: 0;
            color: var(--show-text);
            font-size: clamp(20px, 2.5vw, 25px);
            font-weight: 800;
            overflow-wrap: anywhere;
        }

        .parent-show-page .profile-identity>p {
            margin: 6px 0 13px;
            color: var(--show-muted);
            font-size: 12px;
        }

        .parent-show-page .profile-badges {
            display: flex;
            align-items: center;
            flex-wrap: wrap;
            gap: 8px;
        }

        .parent-show-page .profile-badge {
            display: inline-flex;
            align-items: center;
            gap: 6px;
            padding: 7px 11px;
            border: 1px solid transparent;
            border-radius: 30px;
            font-size: 11px;
            font-weight: 700;
        }

        .parent-show-page .children-count-badge {
            color: #245b91;
            background: #eaf2fb;
            border-color: #d9e8f7;
        }

        .parent-show-page .account-active-badge {
            color: #16734b;
            background: #e7f7ef;
            border-color: #c9ebd9;
        }

        .parent-show-page .account-inactive-badge {
            color: #687789;
            background: #f0f3f6;
            border-color: #e0e6ed;
        }

        .parent-show-page .profile-side-info {
            display: flex;
            align-items: center;
            gap: 12px;
            padding: 14px 17px;
            border: 1px solid var(--show-border);
            border-radius: 13px;
            background: var(--show-soft);
            flex-shrink: 0;
        }

        .parent-show-page .profile-side-icon {
            width: 39px;
            height: 39px;
            display: grid;
            place-items: center;
            border-radius: 11px;
            color: #2563a0;
            background: var(--show-card);
            font-size: 17px;
        }

        .parent-show-page .profile-side-info>div:last-child {
            display: flex;
            flex-direction: column;
            gap: 2px;
        }

        .parent-show-page .profile-side-info small {
            color: var(--show-muted);
            font-size: 10px;
        }

        .parent-show-page .profile-side-info strong {
            color: var(--show-text);
            font-size: 13px;
        }

        .parent-show-page .profile-side-info span {
            color: var(--show-muted);
            font-size: 10px;
        }

        /* =========================================
               EN-TÊTES DES CARTES
            ========================================= */

        .parent-show-page .parent-card-header {
            padding: 21px 23px;
            background: var(--show-card);
            border-bottom: 1px solid var(--show-border);
        }

        .parent-show-page .section-heading {
            display: flex;
            align-items: center;
            gap: 13px;
        }

        .parent-show-page .section-icon {
            width: 44px;
            height: 44px;
            flex: 0 0 44px;
            display: grid;
            place-items: center;
            border-radius: 13px;
            color: #2563a0;
            background: #eaf2fb;
            font-size: 19px;
        }

        .parent-show-page .section-heading h5 {
            margin: 0 0 4px;
            color: var(--show-text);
            font-size: 15px;
            font-weight: 800;
        }

        .parent-show-page .section-heading small {
            color: var(--show-muted);
            font-size: 11px;
        }

        /* =========================================
               COORDONNÉES
            ========================================= */

        .parent-show-page .parent-info-body {
            padding: 9px 23px 20px;
        }

        .parent-show-page .info-item {
            display: flex;
            align-items: flex-start;
            gap: 13px;
            padding: 15px 0;
            border-bottom: 1px solid var(--show-border);
        }

        .parent-show-page .info-item:last-child {
            border-bottom: 0;
        }

        .parent-show-page .info-item-icon {
            width: 35px;
            height: 35px;
            flex: 0 0 35px;
            display: grid;
            place-items: center;
            border-radius: 10px;
            color: #3974a5;
            background: var(--show-soft);
            font-size: 15px;
        }

        .parent-show-page .info-item-content {
            display: flex;
            flex-direction: column;
            gap: 4px;
            min-width: 0;
        }

        .parent-show-page .info-label {
            color: var(--show-muted);
            font-size: 11px;
        }

        .parent-show-page .info-value {
            color: var(--show-text);
            font-size: 13px;
            font-weight: 600;
            overflow-wrap: anywhere;
            white-space: pre-line;
        }

        /* =========================================
               ENFANTS ASSOCIÉS
            ========================================= */

        .parent-show-page .children-heading {
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 12px;
        }

        .parent-show-page .children-badge {
            display: inline-flex;
            align-items: center;
            gap: 5px;
            padding: 8px 12px;
            border-radius: 10px;
            color: #245b91;
            background: #eaf2fb;
            font-size: 15px;
            font-weight: 800;
            white-space: nowrap;
        }

        .parent-show-page .children-badge small {
            font-size: 10px;
            font-weight: 600;
        }

        .parent-show-page .children-card-body {
            padding: 8px 23px 20px;
        }

        .parent-show-page .student-item {
            display: flex;
            align-items: flex-start;
            gap: 14px;
            padding: 19px 0;
            border-bottom: 1px solid var(--show-border);
        }

        .parent-show-page .student-item:last-child {
            border-bottom: 0;
        }

        .parent-show-page .student-avatar {
            width: 46px;
            height: 46px;
            flex: 0 0 46px;
            display: grid;
            place-items: center;
            border-radius: 14px;
            color: #245b91;
            background: #eaf2fb;
            font-size: 20px;
        }

        .parent-show-page .student-content {
            flex: 1;
            min-width: 0;
        }

        .parent-show-page .student-name {
            margin-bottom: 5px;
            color: var(--show-text);
            font-size: 14px;
            font-weight: 800;
            overflow-wrap: anywhere;
        }

        .parent-show-page .student-matricule {
            color: var(--show-muted);
            font-size: 11px;
        }

        .parent-show-page .student-badges {
            display: flex;
            flex-wrap: wrap;
            gap: 7px;
            margin-top: 11px;
        }

        .parent-show-page .student-badge {
            display: inline-flex;
            align-items: center;
            padding: 6px 9px;
            border-radius: 7px;
            font-size: 10px;
            font-weight: 700;
        }

        .parent-show-page .relationship-badge {
            color: #65758a;
            background: var(--show-soft);
            border: 1px solid var(--show-border);
        }

        .parent-show-page .legal-badge {
            color: #245b91;
            background: #eaf2fb;
        }

        .parent-show-page .contact-badge {
            color: #16734b;
            background: #e7f7ef;
        }

        .parent-show-page .student-status-icon {
            padding-top: 3px;
            color: #1c9b66;
            font-size: 17px;
        }

        /* =========================================
               ÉTAT VIDE
            ========================================= */

        .parent-show-page .empty-children {
            display: flex;
            flex-direction: column;
            align-items: center;
            justify-content: center;
            min-height: 290px;
            padding: 35px 20px;
            text-align: center;
        }

        .parent-show-page .empty-children-icon {
            width: 68px;
            height: 68px;
            display: grid;
            place-items: center;
            margin-bottom: 17px;
            border-radius: 20px;
            color: var(--show-muted);
            background: var(--show-soft);
            font-size: 29px;
        }

        .parent-show-page .empty-children h6 {
            margin-bottom: 7px;
            color: var(--show-text);
            font-size: 15px;
            font-weight: 800;
        }

        .parent-show-page .empty-children p {
            margin-bottom: 17px;
            color: var(--show-muted);
            font-size: 12px;
        }

        .parent-show-page .empty-children-action {
            display: inline-flex;
            align-items: center;
            padding: 10px 15px;
            border-radius: 9px;
            color: #fff;
            background: #174a78;
            font-size: 12px;
            font-weight: 700;
            text-decoration: none;
            transition: .2s ease;
        }

        .parent-show-page .empty-children-action:hover {
            color: #fff;
            background: #23669d;
            transform: translateY(-2px);
        }

        /* =========================================
               THÈME SOMBRE
            ========================================= */

        html[data-app-theme="dark"] .parent-show-page {
            --show-card: #172235;
            --show-text: #e6edf7;
            --show-muted: #a5b2c5;
            --show-border: #304057;
            --show-soft: #202e43;
        }

        html[data-app-theme="dark"] .parent-show-page .parent-show-hero {
            background: linear-gradient(120deg, #080f1e, #101f38 65%, #172d4c);
            border: 1px solid rgba(255, 255, 255, .08);
        }

        html[data-app-theme="dark"] .parent-show-page .parent-avatar {
            border-color: #172235;
            background: linear-gradient(135deg, #24466e, #356c9d);
        }

        html[data-app-theme="dark"] .parent-show-page .profile-reference {
            color: #8bbcff;
        }

        html[data-app-theme="dark"] .parent-show-page .section-icon,
        html[data-app-theme="dark"] .parent-show-page .student-avatar,
        html[data-app-theme="dark"] .parent-show-page .info-item-icon {
            color: #9bc9ff;
            background: #263d5b;
        }

        html[data-app-theme="dark"] .parent-show-page .children-count-badge,
        html[data-app-theme="dark"] .parent-show-page .children-badge,
        html[data-app-theme="dark"] .parent-show-page .legal-badge {
            color: #b8d8ff;
            background: #263d5b;
            border-color: #385474;
        }

        html[data-app-theme="dark"] .parent-show-page .account-active-badge,
        html[data-app-theme="dark"] .parent-show-page .contact-badge {
            color: #8ce0b5;
            background: #183c32;
            border-color: #285b48;
        }

        html[data-app-theme="dark"] .parent-show-page .account-inactive-badge {
            color: #bdc9d8;
            background: #2b394d;
            border-color: #40516a;
        }

        /* =========================================
               THÈME ULTRA PRO
            ========================================= */

        html[data-app-theme="ultra-pro"] .parent-show-page {
            --show-card: #111e30;
            --show-text: #edf3fc;
            --show-muted: #a8b8cc;
            --show-border: #2b4059;
            --show-soft: #1b2c43;
        }

        html[data-app-theme="ultra-pro"] .parent-show-page .parent-show-hero {
            background: linear-gradient(120deg, #071426, #102b4b 65%, #17436c);
        }

        html[data-app-theme="ultra-pro"] .parent-show-page .parent-avatar {
            border-color: #111e30;
            background: linear-gradient(135deg, #24466e, #356c9d);
        }

        html[data-app-theme="ultra-pro"] .parent-show-page .profile-reference {
            color: #8fc2ff;
        }

        html[data-app-theme="ultra-pro"] .parent-show-page .section-icon,
        html[data-app-theme="ultra-pro"] .parent-show-page .student-avatar,
        html[data-app-theme="ultra-pro"] .parent-show-page .info-item-icon {
            color: #9bc9ff;
            background: #263d5b;
        }

        html[data-app-theme="ultra-pro"] .parent-show-page .children-count-badge,
        html[data-app-theme="ultra-pro"] .parent-show-page .children-badge,
        html[data-app-theme="ultra-pro"] .parent-show-page .legal-badge {
            color: #b8d8ff;
            background: #263d5b;
            border-color: #385474;
        }

        html[data-app-theme="ultra-pro"] .parent-show-page .account-active-badge,
        html[data-app-theme="ultra-pro"] .parent-show-page .contact-badge {
            color: #8ce0b5;
            background: #183c32;
            border-color: #285b48;
        }

        html[data-app-theme="ultra-pro"] .parent-show-page .account-inactive-badge {
            color: #bdc9d8;
            background: #2b394d;
            border-color: #40516a;
        }

        /* =========================================
               THÈME ÉMERAUDE
            ========================================= */

        html[data-app-theme="emerald"] .parent-show-page {
            --show-card: #f5fffb;
            --show-text: #123d35;
            --show-muted: #64877e;
            --show-border: #cce8dd;
            --show-soft: #eaf8f1;
        }

        html[data-app-theme="emerald"] .parent-show-page .parent-show-hero {
            background: linear-gradient(120deg, #063b35, #075b50 65%, #087466);
        }

        html[data-app-theme="emerald"] .parent-show-page .parent-avatar {
            background: linear-gradient(135deg, #087b62, #20a17c);
        }

        html[data-app-theme="emerald"] .parent-show-page .profile-reference {
            color: #07815f;
        }

        html[data-app-theme="emerald"] .parent-show-page .section-icon,
        html[data-app-theme="emerald"] .parent-show-page .student-avatar,
        html[data-app-theme="emerald"] .parent-show-page .info-item-icon {
            color: #087b62;
            background: #d9f4e9;
        }

        html[data-app-theme="emerald"] .parent-show-page .children-count-badge,
        html[data-app-theme="emerald"] .parent-show-page .children-badge,
        html[data-app-theme="emerald"] .parent-show-page .legal-badge {
            color: #087b62;
            background: #dff5e9;
            border-color: #c5ead8;
        }

        html[data-app-theme="emerald"] .parent-show-page .account-active-badge,
        html[data-app-theme="emerald"] .parent-show-page .contact-badge {
            color: #08734f;
            background: #d9f4e9;
            border-color: #bce6d0;
        }

        /* =========================================
               THÈME CRÈME PRESTIGE
            ========================================= */

        html[data-app-theme="warm"] .parent-show-page {
            --show-card: #fffaf1;
            --show-text: #493a29;
            --show-muted: #8a7861;
            --show-border: #e9dcc5;
            --show-soft: #f7efe2;
        }

        html[data-app-theme="warm"] .parent-show-page .parent-show-hero {
            background: linear-gradient(120deg, #46351f, #69502e 65%, #82643b);
        }

        html[data-app-theme="warm"] .parent-show-page .parent-avatar {
            background: linear-gradient(135deg, #80603a, #ad8950);
        }

        html[data-app-theme="warm"] .parent-show-page .profile-reference {
            color: #96703b;
        }

        html[data-app-theme="warm"] .parent-show-page .section-icon,
        html[data-app-theme="warm"] .parent-show-page .student-avatar,
        html[data-app-theme="warm"] .parent-show-page .info-item-icon {
            color: #8b632a;
            background: #f6ead2;
        }

        html[data-app-theme="warm"] .parent-show-page .children-count-badge,
        html[data-app-theme="warm"] .parent-show-page .children-badge,
        html[data-app-theme="warm"] .parent-show-page .legal-badge {
            color: #805b29;
            background: #f4e7cf;
            border-color: #ead9b8;
        }

        html[data-app-theme="warm"] .parent-show-page .account-active-badge,
        html[data-app-theme="warm"] .parent-show-page .contact-badge {
            color: #47734f;
            background: #e8f1df;
            border-color: #d2e3c4;
        }

        /* =========================================
               RESPONSIVE
            ========================================= */

        @media (max-width: 900px) {
            .parent-show-page .profile-card-body {
                align-items: flex-start;
                flex-direction: column;
            }

            .parent-show-page .profile-side-info {
                width: 100%;
            }
        }

        @media (max-width: 650px) {
            .parent-show-page .parent-show-hero {
                align-items: flex-start;
                flex-direction: column;
                padding: 24px 21px;
            }

            .parent-show-page .parent-show-hero-content {
                align-items: flex-start;
                gap: 14px;
            }

            .parent-show-page .parent-show-hero-icon {
                width: 52px;
                height: 52px;
                flex-basis: 52px;
                border-radius: 15px;
                font-size: 23px;
            }

            .parent-show-page .parent-show-hero-actions {
                width: 100%;
            }

            .parent-show-page .parent-show-back,
            .parent-show-page .parent-show-edit {
                flex: 1;
            }

            .parent-show-page .profile-card-body {
                padding: 20px;
            }

            .parent-show-page .profile-main {
                align-items: flex-start;
                gap: 15px;
            }

            .parent-show-page .parent-avatar {
                width: 65px;
                height: 65px;
                flex-basis: 65px;
                border-radius: 17px;
                font-size: 22px;
            }

            .parent-show-page .parent-card-header {
                padding: 17px;
            }

            .parent-show-page .parent-info-body,
            .parent-show-page .children-card-body {
                padding-right: 17px;
                padding-left: 17px;
            }

            .parent-show-page .student-item {
                gap: 10px;
            }

            .parent-show-page .student-avatar {
                width: 39px;
                height: 39px;
                flex-basis: 39px;
                border-radius: 11px;
            }
        }

        @media (max-width: 420px) {
            .parent-show-page .parent-show-hero-actions {
                flex-direction: column;
            }

            .parent-show-page .parent-show-back,
            .parent-show-page .parent-show-edit {
                width: 100%;
                flex: auto;
            }

            .parent-show-page .profile-main {
                flex-direction: column;
            }

            .parent-show-page .children-heading {
                align-items: flex-start;
            }
        }
    </style>
@endsection
