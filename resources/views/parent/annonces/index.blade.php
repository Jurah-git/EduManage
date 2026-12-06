@extends('layouts.app')

@section('content')
    <div class="container-fluid px-3 px-md-4 py-4 parent-annonces-page">

        {{-- BANDEAU PRINCIPAL --}}
        <div class="annonces-hero mb-4">
            <div class="annonces-hero-content">
                <div class="annonces-eyebrow">
                    <i class="bi bi-broadcast-pin"></i>
                    ESPACE PARENT
                </div>

                <h2>
                    <i class="bi bi-megaphone-fill me-2"></i>
                    Annonces et communications
                </h2>

                <p>
                    Retrouvez les informations, actualités et communications de votre établissement.
                </p>

                <div class="annonces-hero-info">
                    <i class="bi bi-info-circle me-1"></i>
                    Restez informé des dernières nouvelles de l'école.
                </div>
            </div>

            <div class="annonces-hero-count">
                <div class="annonces-count-icon">
                    <i class="bi bi-megaphone-fill"></i>
                </div>
                <strong>{{ $annonces->total() }}</strong>
                <span>annonce(s)</span>
            </div>

            <div class="annonces-hero-decoration">
                <i class="bi bi-megaphone"></i>
            </div>
        </div>

        {{-- TITRE DE SECTION --}}
        <div class="annonces-section-heading mb-3">
            <div>
                <h5>
                    <i class="bi bi-newspaper me-2"></i>
                    Communications de l'établissement
                </h5>
                <p>Consultez les annonces publiées par votre école.</p>
            </div>

            <span class="annonces-total-badge">
                {{ $annonces->total() }} résultat(s)
            </span>
        </div>

        {{-- LISTE DES ANNONCES --}}
        @forelse($annonces as $annonce)
            @php
                $couleurs = [
                    'information' => 'primary',
                    'evenement' => 'success',
                    'reunion' => 'warning',
                    'urgence' => 'danger',
                    'autre' => 'secondary',
                ];

                $icones = [
                    'information' => 'bi-info-circle-fill',
                    'evenement' => 'bi-calendar-event-fill',
                    'reunion' => 'bi-people-fill',
                    'urgence' => 'bi-exclamation-triangle-fill',
                    'autre' => 'bi-megaphone-fill',
                ];

                $categorie = strtolower($annonce->categorie ?? 'autre');
                $couleur = $couleurs[$categorie] ?? 'secondary';
                $icone = $icones[$categorie] ?? 'bi-megaphone-fill';

                $datePublication =
                    $annonce->date_publication?->format('d/m/Y à H:i') ?? $annonce->created_at?->format('d/m/Y');
            @endphp

            <article class="annonce-card mb-3">

                <div class="annonce-card-accent accent-{{ $couleur }}"></div>

                <div class="annonce-card-body">

                    <div class="annonce-topline">
                        <span class="annonce-category category-{{ $couleur }}">
                            <i class="bi {{ $icone }} me-1"></i>
                            {{ ucfirst($annonce->categorie ?? 'Information') }}
                        </span>

                        <span class="annonce-date">
                            <i class="bi bi-calendar3 me-1"></i>
                            {{ $datePublication }}
                        </span>
                    </div>

                    <h4 class="annonce-title">
                        {{ $annonce->titre }}
                    </h4>

                    <p class="annonce-description">
                        {{ \Illuminate\Support\Str::limit(strip_tags($annonce->contenu), 220) }}
                    </p>

                    <div class="annonce-footer">
                        <div class="annonce-footer-label">
                            <i class="bi bi-building me-1"></i>
                            Communication de l'établissement
                        </div>

                        <a href="{{ route('parent.annonces.show', $annonce->id) }}" class="btn btn-annonce-read">
                            <i class="bi bi-eye me-2"></i>
                            Lire l'annonce
                            <i class="bi bi-arrow-right ms-2"></i>
                        </a>
                    </div>

                </div>
            </article>

        @empty

            {{-- AUCUNE ANNONCE --}}
            <div class="annonces-empty">
                <div class="annonces-empty-icon">
                    <i class="bi bi-megaphone"></i>
                </div>

                <h4>Aucune annonce disponible</h4>

                <p>
                    Les nouvelles communications de l'école apparaîtront ici.
                    Revenez consulter cette page pour rester informé.
                </p>
            </div>
        @endforelse

        {{-- PAGINATION --}}
        @if ($annonces->hasPages())
            <div class="annonces-pagination mt-4">
                {{ $annonces->links() }}
            </div>
        @endif

    </div>

    <style>
        .parent-annonces-page {
            --ann-bg: #ffffff;
            --ann-text: #243447;
            --ann-muted: #718096;
            --ann-border: #e5eaf0;
            --ann-soft: #f5f8fc;
            --ann-primary: #174a78;
            --ann-primary-dark: #102a43;
            color: var(--ann-text);
        }

        /* BANDEAU */
        .parent-annonces-page .annonces-hero {
            position: relative;
            overflow: hidden;
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 25px;
            padding: 30px 34px;
            min-height: 190px;
            border-radius: 20px;
            color: #fff;
            background: linear-gradient(115deg, #0b1933 0%, #12375b 62%, #174a78 100%);
            box-shadow: 0 12px 28px rgba(9, 27, 52, .16);
        }

        .parent-annonces-page .annonces-hero-content {
            position: relative;
            z-index: 2;
        }

        .parent-annonces-page .annonces-eyebrow {
            display: inline-flex;
            align-items: center;
            gap: 8px;
            color: #f2cc70;
            font-size: .72rem;
            font-weight: 800;
            letter-spacing: 1.5px;
            margin-bottom: 12px;
        }

        .parent-annonces-page .annonces-hero h2 {
            color: #fff;
            font-size: clamp(1.4rem, 3vw, 2rem);
            font-weight: 800;
            margin: 0 0 8px;
        }

        .parent-annonces-page .annonces-hero-content>p {
            color: rgba(255, 255, 255, .78);
            margin: 0 0 13px;
            font-size: .94rem;
        }

        .parent-annonces-page .annonces-hero-info {
            color: rgba(255, 255, 255, .85);
            font-size: .82rem;
        }

        .parent-annonces-page .annonces-hero-info i {
            color: #f2cc70;
        }

        .parent-annonces-page .annonces-hero-count {
            position: relative;
            z-index: 2;
            min-width: 125px;
            padding: 17px 20px;
            display: flex;
            flex-direction: column;
            align-items: center;
            border: 1px solid rgba(255, 255, 255, .2);
            border-radius: 16px;
            background: rgba(255, 255, 255, .1);
            backdrop-filter: blur(5px);
        }

        .parent-annonces-page .annonces-count-icon {
            color: #f2cc70;
            font-size: 22px;
            margin-bottom: 5px;
        }

        .parent-annonces-page .annonces-hero-count strong {
            color: #fff;
            font-size: 1.9rem;
            line-height: 1.2;
            font-weight: 800;
        }

        .parent-annonces-page .annonces-hero-count span {
            color: rgba(255, 255, 255, .78);
            font-size: .76rem;
        }

        .parent-annonces-page .annonces-hero-decoration {
            position: absolute;
            right: 175px;
            top: -40px;
            color: rgba(255, 255, 255, .055);
            font-size: 210px;
            line-height: 1;
            pointer-events: none;
        }

        /* EN-TÊTE DE SECTION */
        .parent-annonces-page .annonces-section-heading {
            display: flex;
            justify-content: space-between;
            align-items: center;
            gap: 15px;
            padding: 8px 2px 13px;
        }

        .parent-annonces-page .annonces-section-heading h5 {
            color: var(--ann-text);
            font-size: 1rem;
            font-weight: 800;
            margin: 0 0 4px;
        }

        .parent-annonces-page .annonces-section-heading h5 i {
            color: var(--ann-primary);
        }

        .parent-annonces-page .annonces-section-heading p {
            color: var(--ann-muted);
            font-size: .82rem;
            margin: 0;
        }

        .parent-annonces-page .annonces-total-badge {
            padding: 8px 13px;
            border-radius: 30px;
            color: var(--ann-primary);
            background: var(--ann-soft);
            border: 1px solid var(--ann-border);
            font-size: .77rem;
            font-weight: 800;
            white-space: nowrap;
        }

        /* CARTES D'ANNONCES */
        .parent-annonces-page .annonce-card {
            position: relative;
            display: flex;
            overflow: hidden;
            background: var(--ann-bg);
            border: 1px solid var(--ann-border);
            border-radius: 16px;
            box-shadow: 0 5px 17px rgba(15, 35, 60, .045);
            transition: transform .2s ease, box-shadow .2s ease;
        }

        .parent-annonces-page .annonce-card:hover {
            transform: translateY(-2px);
            box-shadow: 0 10px 24px rgba(15, 35, 60, .09);
        }

        .parent-annonces-page .annonce-card-accent {
            width: 5px;
            flex-shrink: 0;
            background: var(--ann-primary);
        }

        .parent-annonces-page .accent-primary {
            background: #3478c7;
        }

        .parent-annonces-page .accent-success {
            background: #198754;
        }

        .parent-annonces-page .accent-warning {
            background: #d69b19;
        }

        .parent-annonces-page .accent-danger {
            background: #dc3545;
        }

        .parent-annonces-page .accent-secondary {
            background: #77818c;
        }

        .parent-annonces-page .annonce-card-body {
            width: 100%;
            min-width: 0;
            padding: 23px 25px;
        }

        .parent-annonces-page .annonce-topline {
            display: flex;
            flex-wrap: wrap;
            justify-content: space-between;
            align-items: center;
            gap: 10px;
            margin-bottom: 15px;
        }

        .parent-annonces-page .annonce-category {
            display: inline-flex;
            align-items: center;
            padding: 7px 12px;
            border-radius: 30px;
            font-size: .74rem;
            font-weight: 800;
        }

        .parent-annonces-page .category-primary {
            color: #2362a8;
            background: #e8f1fc;
        }

        .parent-annonces-page .category-success {
            color: #16734a;
            background: #e4f5eb;
        }

        .parent-annonces-page .category-warning {
            color: #8b6410;
            background: #fff3d7;
        }

        .parent-annonces-page .category-danger {
            color: #b02a37;
            background: #fce8ea;
        }

        .parent-annonces-page .category-secondary {
            color: #59636e;
            background: #edf0f3;
        }

        .parent-annonces-page .annonce-date {
            color: var(--ann-muted);
            font-size: .78rem;
            font-weight: 600;
        }

        .parent-annonces-page .annonce-title {
            color: var(--ann-text);
            font-size: 1.12rem;
            font-weight: 800;
            line-height: 1.4;
            margin: 0 0 9px;
        }

        .parent-annonces-page .annonce-description {
            color: var(--ann-muted);
            font-size: .9rem;
            line-height: 1.7;
            margin: 0 0 19px;
            overflow-wrap: anywhere;
        }

        .parent-annonces-page .annonce-footer {
            display: flex;
            justify-content: space-between;
            align-items: center;
            flex-wrap: wrap;
            gap: 12px;
            padding-top: 15px;
            border-top: 1px solid var(--ann-border);
        }

        .parent-annonces-page .annonce-footer-label {
            color: var(--ann-muted);
            font-size: .76rem;
        }

        .parent-annonces-page .annonce-footer-label i {
            color: var(--ann-primary);
        }

        .parent-annonces-page .btn-annonce-read {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            color: #fff;
            background: linear-gradient(135deg, #174a78, #102a43);
            border: 1px solid #174a78;
            border-radius: 9px;
            padding: 9px 15px;
            font-size: .82rem;
            font-weight: 700;
            transition: transform .2s ease, box-shadow .2s ease;
        }

        .parent-annonces-page .btn-annonce-read:hover {
            color: #fff;
            background: #183f60;
            transform: translateY(-1px);
            box-shadow: 0 4px 10px rgba(16, 42, 67, .15);
        }

        /* ÉTAT VIDE */
        .parent-annonces-page .annonces-empty {
            display: flex;
            flex-direction: column;
            align-items: center;
            justify-content: center;
            padding: 55px 20px;
            text-align: center;
            background: var(--ann-bg);
            border: 1px solid var(--ann-border);
            border-radius: 17px;
            box-shadow: 0 5px 18px rgba(15, 35, 60, .045);
        }

        .parent-annonces-page .annonces-empty-icon {
            width: 75px;
            height: 75px;
            display: flex;
            align-items: center;
            justify-content: center;
            margin-bottom: 17px;
            border-radius: 22px;
            color: var(--ann-primary);
            background: var(--ann-soft);
            font-size: 35px;
        }

        .parent-annonces-page .annonces-empty h4 {
            color: var(--ann-text);
            font-size: 1.12rem;
            font-weight: 800;
            margin-bottom: 8px;
        }

        .parent-annonces-page .annonces-empty p {
            max-width: 440px;
            color: var(--ann-muted);
            font-size: .88rem;
            line-height: 1.7;
            margin: 0;
        }

        /* PAGINATION */
        .parent-annonces-page .annonces-pagination {
            display: flex;
            justify-content: center;
        }

        .parent-annonces-page .annonces-pagination nav {
            max-width: 100%;
        }

        .parent-annonces-page .annonces-pagination .pagination {
            flex-wrap: wrap;
            gap: 4px;
        }

        .parent-annonces-page .annonces-pagination .page-link {
            color: var(--ann-primary);
            background: var(--ann-bg);
            border-color: var(--ann-border);
            border-radius: 7px;
            margin: 0 2px;
        }

        .parent-annonces-page .annonces-pagination .active>.page-link {
            color: #fff;
            background: var(--ann-primary);
            border-color: var(--ann-primary);
        }

        /* THÈME SOMBRE */
        html[data-app-theme="dark"] .parent-annonces-page {
            --ann-bg: #172235;
            --ann-text: #e7edf6;
            --ann-muted: #a5b3c5;
            --ann-border: #34445b;
            --ann-soft: #202f45;
            --ann-primary: #8bbcff;
        }

        html[data-app-theme="dark"] .parent-annonces-page .annonce-card,
        html[data-app-theme="dark"] .parent-annonces-page .annonces-empty {
            background: var(--ann-bg);
            border-color: var(--ann-border);
        }

        html[data-app-theme="dark"] .parent-annonces-page .category-primary {
            color: #a9ceff;
            background: #263d5b;
        }

        html[data-app-theme="dark"] .parent-annonces-page .category-success {
            color: #75d9a8;
            background: #183d35;
        }

        html[data-app-theme="dark"] .parent-annonces-page .category-warning {
            color: #f4d17e;
            background: #493b20;
        }

        html[data-app-theme="dark"] .parent-annonces-page .category-danger {
            color: #ff9ba5;
            background: #482a35;
        }

        html[data-app-theme="dark"] .parent-annonces-page .category-secondary {
            color: #c0cad8;
            background: #303e51;
        }

        html[data-app-theme="dark"] .parent-annonces-page .annonces-total-badge {
            color: #c6ddff;
            background: #263d5b;
            border-color: var(--ann-border);
        }

        html[data-app-theme="dark"] .parent-annonces-page .annonces-empty-icon {
            background: #263d5b;
            color: #a9ceff;
        }

        html[data-app-theme="dark"] .parent-annonces-page .annonces-pagination .page-link {
            color: #c6ddff;
            background: #172235;
            border-color: #34445b;
        }

        html[data-app-theme="dark"] .parent-annonces-page .annonces-pagination .active>.page-link {
            color: #fff;
            background: #2865a3;
            border-color: #2865a3;
        }

        /* THÈME ULTRA PRO */
        html[data-app-theme="ultra-pro"] .parent-annonces-page {
            --ann-bg: #111d30;
            --ann-text: #eaf0fa;
            --ann-muted: #a4b3c9;
            --ann-border: #34435a;
            --ann-soft: #1c2c43;
            --ann-primary: #9bc5ff;
        }

        html[data-app-theme="ultra-pro"] .parent-annonces-page .annonce-card,
        html[data-app-theme="ultra-pro"] .parent-annonces-page .annonces-empty {
            background: var(--ann-bg);
            border-color: var(--ann-border);
        }

        html[data-app-theme="ultra-pro"] .parent-annonces-page .category-primary {
            color: #a9ceff;
            background: #263d5b;
        }

        html[data-app-theme="ultra-pro"] .parent-annonces-page .category-success {
            color: #75d9a8;
            background: #183d35;
        }

        html[data-app-theme="ultra-pro"] .parent-annonces-page .category-warning {
            color: #f4d17e;
            background: #493b20;
        }

        html[data-app-theme="ultra-pro"] .parent-annonces-page .category-danger {
            color: #ff9ba5;
            background: #482a35;
        }

        html[data-app-theme="ultra-pro"] .parent-annonces-page .category-secondary {
            color: #c0cad8;
            background: #303e51;
        }

        html[data-app-theme="ultra-pro"] .parent-annonces-page .annonces-total-badge {
            color: #c6ddff;
            background: #263d5b;
            border-color: var(--ann-border);
        }

        html[data-app-theme="ultra-pro"] .parent-annonces-page .annonces-empty-icon {
            background: #263d5b;
            color: #a9ceff;
        }

        html[data-app-theme="ultra-pro"] .parent-annonces-page .annonces-pagination .page-link {
            color: #c6ddff;
            background: #111d30;
            border-color: #34435a;
        }

        html[data-app-theme="ultra-pro"] .parent-annonces-page .annonces-pagination .active>.page-link {
            color: #fff;
            background: #2865a3;
            border-color: #2865a3;
        }

        /* THÈME ÉMERAUDE */
        html[data-app-theme="emerald"] .parent-annonces-page {
            --ann-primary: #087f5b;
        }

        html[data-app-theme="emerald"] .parent-annonces-page .annonces-hero {
            background: linear-gradient(115deg, #073b32, #087f5b 70%, #15956c);
        }

        html[data-app-theme="emerald"] .parent-annonces-page .annonces-total-badge {
            color: #087f5b;
            background: #e1f5eb;
        }

        html[data-app-theme="emerald"] .parent-annonces-page .annonce-card-accent.accent-primary {
            background: #087f5b;
        }

        html[data-app-theme="emerald"] .parent-annonces-page .btn-annonce-read {
            background: linear-gradient(135deg, #087f5b, #075b45);
            border-color: #087f5b;
        }

        html[data-app-theme="emerald"] .parent-annonces-page .annonces-empty-icon {
            color: #087f5b;
            background: #e1f5eb;
        }

        /* THÈME CRÈME PRESTIGE */
        html[data-app-theme="warm"] .parent-annonces-page {
            --ann-bg: #fffaf0;
            --ann-text: #514332;
            --ann-muted: #88765f;
            --ann-border: #eadfca;
            --ann-soft: #f7efdf;
            --ann-primary: #8a6235;
        }

        html[data-app-theme="warm"] .parent-annonces-page .annonces-hero {
            background: linear-gradient(115deg, #443322, #76552f 65%, #987344);
        }

        html[data-app-theme="warm"] .parent-annonces-page .annonces-total-badge {
            color: #8a6235;
            background: #f1e5cf;
            border-color: #eadfca;
        }

        html[data-app-theme="warm"] .parent-annonces-page .annonce-card,
        html[data-app-theme="warm"] .parent-annonces-page .annonces-empty {
            background: #fffaf0;
            border-color: #eadfca;
        }

        html[data-app-theme="warm"] .parent-annonces-page .annonce-card-accent.accent-primary {
            background: #8a6235;
        }

        html[data-app-theme="warm"] .parent-annonces-page .btn-annonce-read {
            background: linear-gradient(135deg, #8a6235, #674522);
            border-color: #8a6235;
        }

        html[data-app-theme="warm"] .parent-annonces-page .annonces-empty-icon {
            color: #8a6235;
            background: #f1e5cf;
        }

        html[data-app-theme="warm"] .parent-annonces-page .annonces-pagination .page-link {
            color: #8a6235;
            background: #fffaf0;
            border-color: #eadfca;
        }

        html[data-app-theme="warm"] .parent-annonces-page .annonces-pagination .active>.page-link {
            color: #fff;
            background: #8a6235;
            border-color: #8a6235;
        }

        /* RESPONSIVE */
        @media (max-width: 768px) {
            .parent-annonces-page .annonces-hero {
                align-items: flex-start;
                flex-direction: column;
                padding: 24px 22px;
            }

            .parent-annonces-page .annonces-hero-count {
                flex-direction: row;
                justify-content: center;
                gap: 10px;
                width: 100%;
                min-width: 0;
                padding: 12px;
            }

            .parent-annonces-page .annonces-count-icon {
                margin: 0;
            }

            .parent-annonces-page .annonces-hero-count strong {
                font-size: 1.3rem;
            }

            .parent-annonces-page .annonces-hero-decoration {
                right: -20px;
                top: 15px;
                font-size: 130px;
            }

            .parent-annonces-page .annonce-card-body {
                padding: 19px 17px;
            }

            .parent-annonces-page .annonces-section-heading {
                align-items: flex-start;
            }

            .parent-annonces-page .annonce-footer {
                align-items: stretch;
                flex-direction: column;
            }

            .parent-annonces-page .btn-annonce-read {
                width: 100%;
            }
        }

        @media (max-width: 480px) {
            .parent-annonces-page .annonces-section-heading {
                flex-direction: column;
            }

            .parent-annonces-page .annonce-topline {
                align-items: flex-start;
                flex-direction: column;
            }

            .parent-annonces-page .annonce-title {
                font-size: 1rem;
            }
        }
    </style>
@endsection
