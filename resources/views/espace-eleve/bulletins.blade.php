@extends('layouts.app')

@section('content')
    <div class="eleve-bulletins-page">

        {{-- HERO --}}
        <section class="eleve-bulletins-hero">
            <div class="eleve-bulletins-decoration decoration-one"></div>
            <div class="eleve-bulletins-decoration decoration-two"></div>

            <div class="eleve-bulletins-hero-content">
                <div>
                    <div class="eleve-bulletins-eyebrow">
                        <i class="bi bi-mortarboard-fill me-2"></i>
                        ESPACE SCOLAIRE
                    </div>

                    <h1>
                        <i class="bi bi-file-earmark-medical me-2"></i>
                        Mes bulletins scolaires
                    </h1>

                    <p>
                        Retrouvez et consultez les bulletins enregistrés dans votre dossier scolaire.
                    </p>

                    <div class="eleve-bulletins-hero-info">
                        <i class="bi bi-folder2-open me-2"></i>
                        {{ $bulletins->count() }} bulletin(s) enregistré(s)
                    </div>
                </div>

                <div class="eleve-bulletins-hero-icon">
                    <i class="bi bi-files"></i>
                </div>
            </div>
        </section>

        {{-- LISTE DES BULLETINS --}}
        @if ($bulletins->isEmpty())
            <section class="eleve-bulletins-empty-panel">
                <div class="eleve-bulletins-empty-icon">
                    <i class="bi bi-file-earmark-x"></i>
                </div>

                <h3>Aucun bulletin disponible</h3>

                <p>
                    Aucun bulletin scolaire n'a encore été enregistré dans votre dossier.
                    Vos bulletins apparaîtront ici dès leur publication.
                </p>
            </section>
        @else
            <div class="eleve-bulletins-section-heading">
                <div class="eleve-bulletins-section-title">
                    <div class="eleve-bulletins-section-icon">
                        <i class="bi bi-collection"></i>
                    </div>

                    <div>
                        <h3>Mes documents scolaires</h3>
                        <p>Consultez vos bulletins disponibles</p>
                    </div>
                </div>

                <div class="eleve-bulletins-counter">
                    {{ $bulletins->count() }} document(s)
                </div>
            </div>

            <div class="row g-4">

                @foreach ($bulletins as $bulletin)
                    <div class="col-12 col-md-6 col-xl-4">

                        <article class="eleve-bulletin-card">

                            {{-- EN-TÊTE DE LA CARTE --}}
                            <div class="eleve-bulletin-card-header">
                                <div class="eleve-bulletin-card-reference">
                                    <div class="eleve-bulletin-card-icon">
                                        <i class="bi bi-file-earmark-pdf"></i>
                                    </div>

                                    <div>
                                        <span class="eleve-bulletin-card-label">
                                            DOCUMENT SCOLAIRE
                                        </span>

                                        
                                    </div>
                                </div>

                                <span class="eleve-bulletin-available">
                                    <i class="bi bi-check-circle-fill"></i>
                                    Disponible
                                </span>
                            </div>

                            {{-- PÉRIODES --}}
                            <div class="eleve-bulletin-card-periods">
                                <div class="eleve-bulletin-card-period-label">
                                    <i class="bi bi-calendar3 me-1"></i>
                                    Période(s)
                                </div>

                                <div class="eleve-bulletin-card-period-list">
                                    @forelse($bulletin->periode_noms as $periodeNom)
                                        <span class="eleve-bulletin-period-tag">
                                            {{ $periodeNom }}
                                        </span>
                                    @empty
                                        <span class="eleve-bulletin-period-empty">
                                            Période non précisée
                                        </span>
                                    @endforelse
                                </div>
                            </div>

                            {{-- APERÇU DU BULLETIN --}}
                            <div class="eleve-bulletin-card-preview">

                                @if ($bulletin->image_src)
                                    <a href="{{ route('eleve.bulletins.show', $bulletin->id) }}"
                                        class="eleve-bulletin-image-link"
                                        aria-label="Consulter le bulletin numéro {{ $bulletin->id }}">

                                        <img src="{{ $bulletin->image_src }}"
                                            alt="Bulletin scolaire numéro {{ $bulletin->id }}"
                                            class="eleve-bulletin-thumbnail" loading="lazy">

                                        <div class="eleve-bulletin-image-overlay">
                                            <span>
                                                <i class="bi bi-eye me-2"></i>
                                                Aperçu du bulletin
                                            </span>
                                        </div>
                                    </a>
                                @else
                                    <div class="eleve-bulletin-image-unavailable">
                                        <div>
                                            <i class="bi bi-file-earmark-x"></i>
                                        </div>

                                        <strong>Image indisponible</strong>

                                        <span>
                                            L'aperçu de ce bulletin n'est pas disponible.
                                        </span>
                                    </div>
                                @endif

                            </div>

                            {{-- ACTION --}}
                            <div class="eleve-bulletin-card-footer">

                                @if ($bulletin->image_src)
                                    <a href="{{ route('eleve.bulletins.show', $bulletin->id) }}"
                                        class="eleve-bulletin-consult-button">
                                        <i class="bi bi-eye"></i>
                                        Consulter le bulletin
                                        <i class="bi bi-arrow-right ms-auto"></i>
                                    </a>
                                @else
                                    <button type="button" class="eleve-bulletin-disabled-button" disabled>
                                        <i class="bi bi-eye-slash"></i>
                                        Bulletin indisponible
                                    </button>
                                @endif

                                <div class="eleve-bulletin-created">
                                    <i class="bi bi-clock-history me-1"></i>
                                    Enregistré le :
                                    <strong>
                                        {{ $bulletin->created_at?->format('d/m/Y') ?? 'Date inconnue' }}
                                    </strong>
                                </div>

                            </div>

                        </article>

                    </div>
                @endforeach

            </div>
        @endif

    </div>

    <style>
        /* =========================================================
       ESPACE ÉLÈVE — LISTE DES BULLETINS
    ========================================================= */

        .eleve-bulletins-page {
            --el-navy: #0b1933;
            --el-blue: #2563eb;
            --el-blue-light: #eaf1ff;
            --el-gold: #f2cc70;
            --el-text: #17243b;
            --el-muted: #718096;
            --el-border: #e6ebf2;
            --el-card: #ffffff;
            --el-soft: #f6f8fc;

            color: var(--el-text);
            padding: 24px;
            max-width: 100%;
        }

        /* HERO */

        .eleve-bulletins-hero {
            position: relative;
            overflow: hidden;
            background: linear-gradient(115deg,
                    #0b1933 0%,
                    #142e56 58%,
                    #1d4b85 100%);
            border-radius: 22px;
            padding: 34px 38px;
            margin-bottom: 27px;
            box-shadow: 0 12px 28px rgba(11, 25, 51, .16);
        }

        .eleve-bulletins-hero-content {
            position: relative;
            z-index: 2;
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 24px;
        }

        .eleve-bulletins-eyebrow {
            color: var(--el-gold);
            font-size: 11px;
            font-weight: 800;
            letter-spacing: 1.8px;
            margin-bottom: 12px;
        }

        .eleve-bulletins-hero h1 {
            color: #ffffff !important;
            font-size: 27px;
            font-weight: 800;
            margin: 0 0 10px;
        }

        .eleve-bulletins-hero p {
            color: rgba(255, 255, 255, .76) !important;
            font-size: 14px;
            margin: 0 0 14px;
            max-width: 650px;
        }

        .eleve-bulletins-hero-info {
            display: inline-flex;
            align-items: center;
            color: #ffffff;
            font-size: 12px;
            font-weight: 600;
            background: rgba(255, 255, 255, .1);
            border: 1px solid rgba(255, 255, 255, .15);
            border-radius: 9px;
            padding: 8px 12px;
        }

        .eleve-bulletins-hero-icon {
            width: 76px;
            height: 76px;
            min-width: 76px;
            border-radius: 22px;
            display: flex;
            align-items: center;
            justify-content: center;
            background: rgba(255, 255, 255, .12);
            border: 1px solid rgba(255, 255, 255, .2);
            color: var(--el-gold);
            font-size: 34px;
        }

        .eleve-bulletins-decoration {
            position: absolute;
            border-radius: 50%;
            border: 1px solid rgba(255, 255, 255, .08);
            pointer-events: none;
        }

        .eleve-bulletins-decoration.decoration-one {
            width: 260px;
            height: 260px;
            right: 100px;
            top: -170px;
        }

        .eleve-bulletins-decoration.decoration-two {
            width: 180px;
            height: 180px;
            right: -45px;
            bottom: -115px;
        }

        /* EN-TÊTE DE SECTION */

        .eleve-bulletins-section-heading {
            display: flex;
            justify-content: space-between;
            align-items: center;
            gap: 15px;
            margin-bottom: 20px;
        }

        .eleve-bulletins-section-title {
            display: flex;
            align-items: center;
            gap: 13px;
        }

        .eleve-bulletins-section-icon {
            width: 43px;
            height: 43px;
            border-radius: 13px;
            display: flex;
            align-items: center;
            justify-content: center;
            background: var(--el-blue-light);
            color: var(--el-blue);
            font-size: 19px;
        }

        .eleve-bulletins-section-title h3 {
            font-size: 16px;
            font-weight: 800;
            color: var(--el-text);
            margin: 0 0 4px;
        }

        .eleve-bulletins-section-title p {
            font-size: 12px;
            color: var(--el-muted);
            margin: 0;
        }

        .eleve-bulletins-counter {
            padding: 8px 13px;
            border-radius: 10px;
            background: var(--el-card);
            border: 1px solid var(--el-border);
            color: var(--el-muted);
            font-size: 12px;
            font-weight: 700;
            white-space: nowrap;
        }

        /* CARTES BULLETINS */

        .eleve-bulletin-card {
            height: 100%;
            display: flex;
            flex-direction: column;
            background: var(--el-card);
            border: 1px solid var(--el-border);
            border-radius: 17px;
            overflow: hidden;
            box-shadow: 0 5px 18px rgba(20, 40, 75, .045);
            transition: transform .22s ease, box-shadow .22s ease;
        }

        .eleve-bulletin-card:hover {
            transform: translateY(-4px);
            box-shadow: 0 12px 28px rgba(20, 40, 75, .10);
        }

        /* EN-TÊTE CARTE */

        .eleve-bulletin-card-header {
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 10px;
            padding: 19px;
            border-bottom: 1px solid var(--el-border);
        }

        .eleve-bulletin-card-reference {
            display: flex;
            align-items: center;
            gap: 11px;
            min-width: 0;
        }

        .eleve-bulletin-card-icon {
            width: 42px;
            height: 42px;
            min-width: 42px;
            border-radius: 12px;
            display: flex;
            align-items: center;
            justify-content: center;
            background: var(--el-blue-light);
            color: var(--el-blue);
            font-size: 19px;
        }

        .eleve-bulletin-card-label {
            display: block;
            color: var(--el-muted);
            font-size: 9px;
            font-weight: 800;
            letter-spacing: 1px;
            margin-bottom: 4px;
        }

        .eleve-bulletin-card-reference h4 {
            color: var(--el-text);
            font-size: 15px;
            font-weight: 800;
            margin: 0;
        }

        .eleve-bulletin-available {
            display: inline-flex;
            align-items: center;
            gap: 5px;
            padding: 7px 9px;
            border-radius: 8px;
            background: #eaf8f0;
            color: #16834a;
            font-size: 10px;
            font-weight: 800;
            white-space: nowrap;
        }

        /* PÉRIODES */

        .eleve-bulletin-card-periods {
            padding: 15px 19px;
            border-bottom: 1px solid var(--el-border);
        }

        .eleve-bulletin-card-period-label {
            color: var(--el-muted);
            font-size: 10px;
            font-weight: 800;
            letter-spacing: .5px;
            text-transform: uppercase;
            margin-bottom: 9px;
        }

        .eleve-bulletin-card-period-list {
            display: flex;
            flex-wrap: wrap;
            gap: 6px;
        }

        .eleve-bulletin-period-tag {
            display: inline-flex;
            align-items: center;
            padding: 6px 9px;
            border-radius: 7px;
            background: var(--el-blue-light);
            color: var(--el-blue);
            border: 1px solid var(--el-border);
            font-size: 10px;
            font-weight: 700;
        }

        .eleve-bulletin-period-empty {
            color: var(--el-muted);
            font-size: 11px;
        }

        /* APERÇU IMAGE */

        .eleve-bulletin-card-preview {
            padding: 16px 19px 0;
        }

        .eleve-bulletin-image-link {
            position: relative;
            display: flex;
            justify-content: center;
            align-items: center;
            height: 240px;
            overflow: hidden;
            border: 1px solid var(--el-border);
            border-radius: 11px;
            background: #ffffff;
            text-decoration: none;
        }

        .eleve-bulletin-thumbnail {
            display: block;
            width: 100%;
            height: 100%;
            object-fit: contain;
            background: #ffffff;
            transition: transform .3s ease;
        }

        .eleve-bulletin-image-link:hover .eleve-bulletin-thumbnail {
            transform: scale(1.035);
        }

        .eleve-bulletin-image-overlay {
            position: absolute;
            inset: 0;
            display: flex;
            align-items: center;
            justify-content: center;
            background: rgba(11, 25, 51, .58);
            opacity: 0;
            transition: opacity .2s ease;
        }

        .eleve-bulletin-image-overlay span {
            background: #ffffff;
            color: #17243b;
            padding: 10px 15px;
            border-radius: 9px;
            font-size: 12px;
            font-weight: 700;
        }

        .eleve-bulletin-image-link:hover .eleve-bulletin-image-overlay {
            opacity: 1;
        }

        /* IMAGE INDISPONIBLE */

        .eleve-bulletin-image-unavailable {
            height: 240px;
            display: flex;
            flex-direction: column;
            align-items: center;
            justify-content: center;
            gap: 8px;
            border: 1px dashed var(--el-border);
            border-radius: 11px;
            background: var(--el-soft);
            text-align: center;
            padding: 15px;
        }

        .eleve-bulletin-image-unavailable>div {
            font-size: 34px;
            color: var(--el-muted);
        }

        .eleve-bulletin-image-unavailable strong {
            font-size: 13px;
            color: var(--el-text);
        }

        .eleve-bulletin-image-unavailable span {
            font-size: 11px;
            color: var(--el-muted);
        }

        /* PIED DE CARTE */

        .eleve-bulletin-card-footer {
            padding: 17px 19px 19px;
            margin-top: auto;
        }

        .eleve-bulletin-consult-button {
            display: flex;
            align-items: center;
            gap: 9px;
            width: 100%;
            padding: 12px 14px;
            border-radius: 10px;
            background: linear-gradient(135deg, #2563eb, #1d4ed8);
            color: #ffffff !important;
            text-decoration: none !important;
            font-size: 12px;
            font-weight: 700;
            transition: all .2s ease;
        }

        .eleve-bulletin-consult-button:hover {
            background: #1d4ed8;
            color: #ffffff !important;
            transform: translateY(-2px);
            box-shadow: 0 5px 12px rgba(37, 99, 235, .2);
        }

        .eleve-bulletin-disabled-button {
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 8px;
            width: 100%;
            padding: 12px;
            border: 1px solid var(--el-border);
            border-radius: 10px;
            background: var(--el-soft);
            color: var(--el-muted);
            font-size: 12px;
            font-weight: 700;
            cursor: not-allowed;
        }

        .eleve-bulletin-created {
            display: flex;
            align-items: center;
            flex-wrap: wrap;
            gap: 3px;
            margin-top: 14px;
            color: var(--el-muted);
            font-size: 10px;
        }

        .eleve-bulletin-created strong {
            color: var(--el-text);
            font-weight: 700;
        }

        /* AUCUN BULLETIN */

        .eleve-bulletins-empty-panel {
            background: var(--el-card);
            border: 1px solid var(--el-border);
            border-radius: 18px;
            padding: 60px 25px;
            text-align: center;
            box-shadow: 0 5px 18px rgba(20, 40, 75, .045);
        }

        .eleve-bulletins-empty-icon {
            width: 78px;
            height: 78px;
            border-radius: 22px;
            display: flex;
            align-items: center;
            justify-content: center;
            margin: 0 auto 18px;
            background: var(--el-soft);
            border: 1px solid var(--el-border);
            color: var(--el-muted);
            font-size: 34px;
        }

        .eleve-bulletins-empty-panel h3 {
            color: var(--el-text);
            font-size: 17px;
            font-weight: 800;
            margin-bottom: 9px;
        }

        .eleve-bulletins-empty-panel p {
            color: var(--el-muted);
            font-size: 13px;
            line-height: 1.7;
            max-width: 440px;
            margin: 0 auto;
        }

        /* =========================================================
       THÈME SOMBRE
    ========================================================= */

        html[data-app-theme="dark"] .eleve-bulletins-page {
            --el-text: #e6edf7;
            --el-muted: #a1b0c5;
            --el-border: #2a3b54;
            --el-card: #17263d;
            --el-soft: #1d304b;
            --el-blue-light: #203d68;
        }

        html[data-app-theme="dark"] .eleve-bulletins-page .eleve-bulletin-card {
            background: #17263d;
            border-color: #2a3b54;
        }

        html[data-app-theme="dark"] .eleve-bulletins-page .eleve-bulletin-card-reference h4,
        html[data-app-theme="dark"] .eleve-bulletins-page .eleve-bulletin-image-unavailable strong,
        html[data-app-theme="dark"] .eleve-bulletins-page .eleve-bulletin-created strong,
        html[data-app-theme="dark"] .eleve-bulletins-page .eleve-bulletins-empty-panel h3 {
            color: #e6edf7 !important;
        }

        html[data-app-theme="dark"] .eleve-bulletins-page .eleve-bulletin-available {
            background: #173d32;
            color: #75d6a5;
        }

        html[data-app-theme="dark"] .eleve-bulletins-page .eleve-bulletin-period-tag {
            background: #203d68;
            color: #a9c7ff;
            border-color: #304e77;
        }

        html[data-app-theme="dark"] .eleve-bulletins-page .eleve-bulletin-image-unavailable,
        html[data-app-theme="dark"] .eleve-bulletins-page .eleve-bulletin-disabled-button {
            background: #1d304b;
            border-color: #2a3b54;
            color: #a1b0c5;
        }

        html[data-app-theme="dark"] .eleve-bulletins-page .eleve-bulletin-consult-button {
            color: #ffffff !important;
        }

        html[data-app-theme="dark"] .eleve-bulletins-page .eleve-bulletins-empty-panel {
            background: #17263d;
            border-color: #2a3b54;
        }

        /* =========================================================
       THÈME ULTRA PRO
    ========================================================= */

        html[data-app-theme="ultra-pro"] .eleve-bulletins-page {
            --el-navy: #071426;
            --el-blue: #3978f6;
            --el-blue-light: #e9f0ff;
            --el-text: #14233c;
            --el-muted: #748198;
            --el-border: #dfe6f0;
            --el-card: #ffffff;
            --el-soft: #f3f6fb;
        }

        /* =========================================================
       THÈME ÉMERAUDE
    ========================================================= */

        html[data-app-theme="emerald"] .eleve-bulletins-page {
            --el-navy: #063d35;
            --el-blue: #059669;
            --el-blue-light: #e5f7ef;
            --el-gold: #a7f3d0;
            --el-text: #153b32;
            --el-muted: #6c8a80;
            --el-border: #dceee6;
            --el-card: #ffffff;
            --el-soft: #f1faf5;
        }

        html[data-app-theme="emerald"] .eleve-bulletins-hero {
            background: linear-gradient(115deg, #063d35 0%, #0b594b 58%, #13856c 100%);
        }

        html[data-app-theme="emerald"] .eleve-bulletin-consult-button {
            background: linear-gradient(135deg, #059669, #047857);
        }

        /* =========================================================
       THÈME CRÈME PRESTIGE
    ========================================================= */

        html[data-app-theme="warm"] .eleve-bulletins-page {
            --el-navy: #493b2d;
            --el-blue: #a8793f;
            --el-blue-light: #f7eddf;
            --el-gold: #e9c98e;
            --el-text: #45382b;
            --el-muted: #8b7b69;
            --el-border: #eadfce;
            --el-card: #fffdf9;
            --el-soft: #faf5ec;
        }

        html[data-app-theme="warm"] .eleve-bulletins-hero {
            background: linear-gradient(115deg, #493b2d 0%, #6b5540 58%, #92734e 100%);
        }

        html[data-app-theme="warm"] .eleve-bulletin-consult-button {
            background: linear-gradient(135deg, #a8793f, #89602f);
        }

        /* =========================================================
       RESPONSIVE
    ========================================================= */

        @media (max-width: 768px) {
            .eleve-bulletins-page {
                padding: 15px;
            }

            .eleve-bulletins-hero {
                padding: 27px 23px;
            }

            .eleve-bulletins-hero h1 {
                font-size: 22px;
            }

            .eleve-bulletins-hero-icon {
                width: 58px;
                height: 58px;
                min-width: 58px;
                font-size: 26px;
            }

            .eleve-bulletins-section-heading {
                align-items: flex-start;
            }

            .eleve-bulletin-card-header {
                padding: 16px;
            }
        }

        @media (max-width: 520px) {
            .eleve-bulletins-page {
                padding: 10px;
            }

            .eleve-bulletins-hero {
                border-radius: 17px;
                padding: 23px 19px;
            }

            .eleve-bulletins-hero-content {
                gap: 10px;
            }

            .eleve-bulletins-hero h1 {
                font-size: 19px;
            }

            .eleve-bulletins-hero p {
                font-size: 12px;
                line-height: 1.6;
            }

            .eleve-bulletins-hero-icon {
                display: none;
            }

            .eleve-bulletins-section-heading {
                flex-direction: column;
            }

            .eleve-bulletin-card {
                border-radius: 14px;
            }

            .eleve-bulletin-image-link,
            .eleve-bulletin-image-unavailable {
                height: 220px;
            }

            .eleve-bulletins-empty-panel {
                padding: 42px 18px;
            }
        }
    </style>
@endsection
