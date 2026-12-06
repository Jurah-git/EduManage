@extends('layouts.app')

@section('content')
    <div class="parent-enfants-page">

        <div class="children-header">
            <div>
                <span class="header-eyebrow">ESPACE PARENT</span>
                <h2><i class="bi bi-people-fill"></i> Mes enfants</h2>
                <p>Consultez les informations personnelles et scolaires de vos enfants.</p>
            </div>

            <div class="children-count">
                <i class="bi bi-person-hearts"></i>
                <div>
                    <strong>{{ $eleves->count() }}</strong>
                    <span>{{ $eleves->count() > 1 ? 'Enfants' : 'Enfant' }}</span>
                </div>
            </div>
        </div>

        @if ($eleves->isNotEmpty())
            <div class="children-grid">
                @foreach ($eleves as $eleve)
                    @php
                        $photo = $eleve->photo
                            ? (str_starts_with($eleve->photo, 'http')
                                ? $eleve->photo
                                : asset('storage/' . $eleve->photo))
                            : 'https://ui-avatars.com/api/?name=' .
                                urlencode($eleve->nom . ' ' . $eleve->prenom) .
                                '&background=1e3a8a&color=ffffff&size=160';

                        $classe = $eleve->classe->nom ?? 'Classe non définie';
                    @endphp

                    <article class="child-card">

                        <div class="child-card-header">
                            <div class="child-header-title">
                                <i class="bi bi-mortarboard-fill"></i>
                                <span>Fiche élève</span>
                            </div>

                            <span class="child-matricule">
                                {{ $eleve->matricule ?? 'Sans matricule' }}
                            </span>
                        </div>

                        <div class="child-card-body">

                            <div class="child-profile">
                                <img src="{{ $photo }}" alt="Photo de {{ $eleve->nom }} {{ $eleve->prenom }}"
                                    class="child-photo"
                                    onerror="this.onerror=null;this.src='https://ui-avatars.com/api/?name=Eleve&background=1e3a8a&color=ffffff&size=160';">

                                <div class="child-identity">
                                    <h3>{{ $eleve->nom }} {{ $eleve->prenom }}</h3>
                                    <span class="child-class">
                                        <i class="bi bi-book-fill"></i>
                                        {{ $classe }}
                                    </span>
                                    <span class="child-status">
                                        <i class="bi bi-check-circle-fill"></i>
                                        Élève associé à votre compte
                                    </span>
                                </div>
                            </div>

                            <div class="child-section-title">
                                <i class="bi bi-person-vcard-fill"></i>
                                Informations de l'élève
                            </div>

                            <div class="child-info-grid">

                                <div class="child-info">
                                    <span>Matricule</span>
                                    <strong>{{ $eleve->matricule ?? '—' }}</strong>
                                </div>

                                <div class="child-info">
                                    <span>Sexe</span>
                                    <strong>{{ $eleve->sexe ?? '—' }}</strong>
                                </div>

                                <div class="child-info">
                                    <span>Date de naissance</span>
                                    <strong>
                                        {{ $eleve->date_naissance ? \Carbon\Carbon::parse($eleve->date_naissance)->format('d/m/Y') : '—' }}
                                    </strong>
                                </div>

                                <div class="child-info">
                                    <span>Classe</span>
                                    <strong>{{ $classe }}</strong>
                                </div>

                                <div class="child-info">
                                    <span>Numéro de classe</span>
                                    <strong>{{ $eleve->numero_classe ?? '—' }}</strong>
                                </div>

                                <div class="child-info">
                                    <span>Date d'inscription</span>
                                    <strong>
                                        {{ $eleve->date_inscription ? \Carbon\Carbon::parse($eleve->date_inscription)->format('d/m/Y') : '—' }}
                                    </strong>
                                </div>

                            </div>

                            <div class="child-section-title parent-info-title">
                                <i class="bi bi-people-fill"></i>
                                Rattachement familial
                            </div>

                            <div class="child-info-grid parent-info-grid">

                                <div class="child-info">
                                    <span>Lien de parenté</span>
                                    <strong>{{ $eleve->pivot->lien_parente ?? '—' }}</strong>
                                </div>

                                <div class="child-info">
                                    <span>Responsable légal</span>
                                    <strong>
                                        {{ isset($eleve->pivot->responsable_legal) ? ($eleve->pivot->responsable_legal ? 'Oui' : 'Non') : '—' }}
                                    </strong>
                                </div>

                                <div class="child-info full-info">
                                    <span>Contact principal</span>
                                    <strong>{{ $eleve->pivot->contact_principal ?? '—' }}</strong>
                                </div>

                            </div>

                        </div>
                    </article>
                @endforeach
            </div>
        @else
            <div class="empty-children">
                <div class="empty-icon">
                    <i class="bi bi-people"></i>
                </div>
                <h3>Aucun enfant associé</h3>
                <p>Aucun élève n'est actuellement rattaché à votre compte parent.</p>
            </div>
        @endif

    </div>

    <style>
        /* =========================================
       PAGE MES ENFANTS
    ========================================= */

        .parent-enfants-page {
            --children-primary: #2563eb;
            --children-navy: #10213f;
            --children-gold: #f2cc70;
            --children-bg: #f3f6fc;
            --children-card: #ffffff;
            --children-text: #1e293b;
            --children-muted: #64748b;
            --children-border: #e5eaf2;

            color: var(--children-text);
            padding: 8px 4px 30px;
        }

        /* En-tête */

        .children-header {
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 20px;
            margin-bottom: 24px;
            padding: 22px 26px;
            color: #fff;
            border-radius: 18px;
            background: linear-gradient(120deg, #0b1933, #173d73, #2563eb);
            box-shadow: 0 8px 22px rgba(15, 35, 70, .15);
        }

        .header-eyebrow {
            display: inline-block;
            margin-bottom: 6px;
            color: var(--children-gold);
            font-size: 10px;
            font-weight: 800;
            letter-spacing: 1.8px;
        }

        .children-header h2 {
            margin: 0;
            font-size: 23px;
            font-weight: 800;
            color: #fff;
        }

        .children-header h2 i {
            margin-right: 8px;
            color: var(--children-gold);
        }

        .children-header p {
            margin: 6px 0 0;
            color: #d8e5fa;
            font-size: 12px;
        }

        .children-count {
            display: flex;
            align-items: center;
            gap: 12px;
            min-width: 105px;
            padding: 11px 15px;
            border: 1px solid rgba(255, 255, 255, .2);
            border-radius: 13px;
            background: rgba(255, 255, 255, .12);
        }

        .children-count>i {
            font-size: 25px;
            color: var(--children-gold);
        }

        .children-count div {
            display: flex;
            flex-direction: column;
        }

        .children-count strong {
            font-size: 21px;
            line-height: 1.1;
            color: #fff;
        }

        .children-count span {
            margin-top: 3px;
            color: #d8e5fa;
            font-size: 10px;
        }

        /* Grille : 3 enfants par ligne */

        .children-grid {
            display: grid;
            grid-template-columns: repeat(3, minmax(0, 1fr));
            gap: 18px;
            align-items: stretch;
        }

        /* Carte enfant */

        .child-card {
            min-width: 0;
            overflow: hidden;
            border: 1px solid var(--children-border);
            border-radius: 15px;
            background: var(--children-card);
            box-shadow: 0 4px 14px rgba(15, 35, 70, .07);
            transition: transform .2s ease, box-shadow .2s ease;
        }

        .child-card:hover {
            transform: translateY(-3px);
            box-shadow: 0 9px 22px rgba(15, 35, 70, .12);
        }

        .child-card-header {
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 7px;
            padding: 11px 13px;
            background: linear-gradient(110deg, #0b1933, #173d73);
            color: #fff;
        }

        .child-header-title {
            display: flex;
            align-items: center;
            gap: 6px;
            font-size: 11px;
            font-weight: 800;
            white-space: nowrap;
        }

        .child-header-title i {
            color: var(--children-gold);
            font-size: 13px;
        }

        .child-matricule {
            max-width: 58%;
            overflow: hidden;
            padding: 4px 7px;
            border: 1px solid rgba(242, 204, 112, .35);
            border-radius: 6px;
            background: rgba(242, 204, 112, .12);
            color: #ffe4a0;
            font-size: 9px;
            font-weight: 700;
            text-overflow: ellipsis;
            white-space: nowrap;
        }

        .child-card-body {
            padding: 13px;
        }

        /* Profil */

        .child-profile {
            display: flex;
            align-items: center;
            gap: 12px;
            min-height: 88px;
            padding-bottom: 13px;
            border-bottom: 1px solid var(--children-border);
        }

        .child-photo {
            flex: 0 0 66px;
            width: 66px;
            height: 66px;
            object-fit: cover;
            border: 3px solid #e5edff;
            border-radius: 12px;
            box-shadow: 0 3px 8px rgba(15, 35, 70, .1);
        }

        .child-identity {
            min-width: 0;
        }

        .child-identity h3 {
            margin: 0 0 6px;
            color: var(--children-text);
            font-size: 14px;
            font-weight: 800;
            line-height: 1.35;
            overflow-wrap: anywhere;
        }

        .child-class {
            display: inline-flex;
            align-items: center;
            gap: 5px;
            color: var(--children-primary);
            font-size: 11px;
            font-weight: 700;
        }

        .child-status {
            display: flex;
            align-items: center;
            gap: 4px;
            margin-top: 5px;
            color: #15945b;
            font-size: 9px;
            font-weight: 700;
        }

        /* Informations */

        .child-section-title {
            display: flex;
            align-items: center;
            gap: 7px;
            margin: 14px 0 9px;
            color: var(--children-navy);
            font-size: 11px;
            font-weight: 800;
        }

        .child-section-title i {
            color: var(--children-primary);
            font-size: 13px;
        }

        .child-info-grid {
            display: grid;
            grid-template-columns: repeat(2, minmax(0, 1fr));
            gap: 7px;
        }

        .child-info {
            min-width: 0;
            padding: 8px 9px;
            border: 1px solid var(--children-border);
            border-radius: 8px;
            background: var(--children-bg);
        }

        .child-info span {
            display: block;
            margin-bottom: 4px;
            color: var(--children-muted);
            font-size: 9px;
            font-weight: 600;
        }

        .child-info strong {
            display: block;
            color: var(--children-text);
            font-size: 10px;
            font-weight: 750;
            line-height: 1.4;
            overflow-wrap: anywhere;
        }

        .parent-info-title {
            margin-top: 15px;
        }

        .parent-info-grid .full-info {
            grid-column: 1 / -1;
        }

        /* Aucun enfant */

        .empty-children {
            padding: 55px 20px;
            text-align: center;
            border: 1px dashed #cbd5e1;
            border-radius: 16px;
            background: var(--children-card);
        }

        .empty-icon {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            width: 65px;
            height: 65px;
            margin-bottom: 14px;
            border-radius: 50%;
            background: #eaf1ff;
            color: var(--children-primary);
            font-size: 27px;
        }

        .empty-children h3 {
            margin: 0 0 7px;
            color: var(--children-text);
            font-size: 17px;
            font-weight: 800;
        }

        .empty-children p {
            margin: 0;
            color: var(--children-muted);
            font-size: 12px;
        }

        /* =========================================
       RESPONSIVE
    ========================================= */

        @media (max-width: 1100px) {
            .children-grid {
                grid-template-columns: repeat(2, minmax(0, 1fr));
                gap: 15px;
            }
        }

        @media (max-width: 650px) {
            .children-header {
                align-items: flex-start;
                padding: 17px;
            }

            .children-header h2 {
                font-size: 19px;
            }

            .children-header p {
                max-width: 230px;
                line-height: 1.5;
            }

            .children-count {
                min-width: auto;
                padding: 9px;
                gap: 7px;
            }

            .children-count>i {
                font-size: 19px;
            }

            .children-count strong {
                font-size: 17px;
            }

            .children-count span {
                font-size: 9px;
            }

            .children-grid {
                grid-template-columns: 1fr;
                gap: 13px;
            }

            .child-card-body {
                padding: 14px;
            }

            .child-photo {
                width: 72px;
                height: 72px;
                flex-basis: 72px;
            }
        }

        /* =========================================
       THEME SOMBRE
    ========================================= */

        html[data-app-theme="dark"] .parent-enfants-page {
            --children-bg: #172338;
            --children-card: #111c2e;
            --children-text: #e5edf8;
            --children-muted: #a7b5c9;
            --children-border: #2a3a52;
            --children-navy: #dce8fa;
        }

        html[data-app-theme="dark"] .child-card {
            border-color: var(--children-border);
        }

        html[data-app-theme="dark"] .child-info {
            background: #172338;
        }

        html[data-app-theme="dark"] .child-info strong,
        html[data-app-theme="dark"] .child-identity h3,
        html[data-app-theme="dark"] .child-section-title,
        html[data-app-theme="dark"] .empty-children h3 {
            color: #e5edf8;
        }

        html[data-app-theme="dark"] .child-photo {
            border-color: #334761;
        }

        html[data-app-theme="dark"] .empty-children {
            border-color: #3b4d66;
        }

        /* =========================================
       THEME ULTRA PRO
    ========================================= */

        html[data-app-theme="ultra-pro"] .parent-enfants-page {
            --children-primary: #60a5fa;
            --children-navy: #dbeafe;
            --children-bg: #17243a;
            --children-card: #101d32;
            --children-text: #eaf1fb;
            --children-muted: #a6b8d0;
            --children-border: #30435e;
        }

        html[data-app-theme="ultra-pro"] .child-info {
            background: #17243a;
        }

        html[data-app-theme="ultra-pro"] .child-info strong,
        html[data-app-theme="ultra-pro"] .child-identity h3,
        html[data-app-theme="ultra-pro"] .child-section-title {
            color: #eaf1fb;
        }

        html[data-app-theme="ultra-pro"] .child-photo {
            border-color: #304d76;
        }

        /* =========================================
       THEME ÉMERAUDE
    ========================================= */

        html[data-app-theme="emerald"] .parent-enfants-page {
            --children-primary: #059669;
            --children-navy: #064e3b;
        }

        html[data-app-theme="emerald"] .children-header {
            background: linear-gradient(120deg, #064e3b, #047857, #10b981);
        }

        html[data-app-theme="emerald"] .child-header-title i,
        html[data-app-theme="emerald"] .children-count>i {
            color: #a7f3d0;
        }

        html[data-app-theme="emerald"] .child-class,
        html[data-app-theme="emerald"] .child-section-title i {
            color: #059669;
        }

        /* =========================================
       THEME CRÈME PRESTIGE
    ========================================= */

        html[data-app-theme="warm"] .parent-enfants-page {
            --children-primary: #a87932;
            --children-navy: #594126;
            --children-bg: #faf5eb;
            --children-card: #fffdf8;
            --children-text: #493a29;
            --children-muted: #8b7961;
            --children-border: #eadfc9;
        }

        html[data-app-theme="warm"] .children-header {
            background: linear-gradient(120deg, #49351f, #76552e, #a87932);
        }

        html[data-app-theme="warm"] .child-info {
            background: #faf5eb;
        }

        html[data-app-theme="warm"] .child-info strong,
        html[data-app-theme="warm"] .child-identity h3,
        html[data-app-theme="warm"] .child-section-title {
            color: #594126;
        }

        html[data-app-theme="warm"] .child-class,
        html[data-app-theme="warm"] .child-section-title i {
            color: #a87932;
        }
    </style>
@endsection
