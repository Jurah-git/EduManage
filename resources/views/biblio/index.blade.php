@extends('layouts.app')

@section('content')
    <div class="biblio-dashboard-page">

        {{-- HERO --}}
        <div class="biblio-dashboard-hero">
            <div class="biblio-dashboard-decoration"></div>

            <div class="biblio-dashboard-hero-content">
                <div class="biblio-dashboard-eyebrow">
                    <i class="bi bi-building-check"></i>
                    Espace de gestion documentaire
                </div>

                <div class="biblio-dashboard-hero-main">
                    <div>
                        <h1>
                            <i class="bi bi-book-half me-2"></i>
                            Bibliothèque
                        </h1>
                        <p>Vue générale des livres, des exemplaires disponibles et des emprunts des élèves.</p>
                    </div>
                </div>

                <div class="biblio-dashboard-actions">
                    <a href="{{ route('livres.index') }}" class="biblio-dashboard-btn biblio-dashboard-btn-light">
                        <i class="bi bi-book me-2"></i>
                        Livres
                    </a>

                    <a href="{{ route('categories-livres.index') }}"
                        class="biblio-dashboard-btn biblio-dashboard-btn-light">
                        <i class="bi bi-tags me-2"></i>
                        Catégories
                    </a>

                    <a href="{{ route('biblio.emprunt') }}" class="biblio-dashboard-btn biblio-dashboard-btn-gold">
                        <i class="bi bi-arrow-left-right me-2"></i>
                        Gestion des emprunts
                    </a>
                </div>
            </div>
        </div>

        {{-- STATISTIQUES --}}
        <div class="biblio-dashboard-section-heading">
            <div>
                <h5><i class="bi bi-bar-chart-line me-2"></i>Vue d'ensemble</h5>
                <p>Les indicateurs principaux de votre bibliothèque.</p>
            </div>
        </div>

        <div class="row g-3 biblio-dashboard-stats mb-4">

            {{-- TITRES --}}
            <div class="col-12 col-sm-6 col-xl">
                <div class="biblio-stat-card">
                    <div class="biblio-stat-top">
                        <div class="biblio-stat-icon biblio-stat-blue">
                            <i class="bi bi-book"></i>
                        </div>
                        <span class="biblio-stat-label">Titres enregistrés</span>
                    </div>
                    <div class="biblio-stat-value">{{ $totalLivres }}</div>
                    <div class="biblio-stat-description">Références de livres</div>
                </div>
            </div>

            {{-- EXEMPLAIRES --}}
            <div class="col-12 col-sm-6 col-xl">
                <div class="biblio-stat-card">
                    <div class="biblio-stat-top">
                        <div class="biblio-stat-icon biblio-stat-cyan">
                            <i class="bi bi-collection"></i>
                        </div>
                        <span class="biblio-stat-label">Total exemplaires</span>
                    </div>
                    <div class="biblio-stat-value">{{ $totalExemplaires }}</div>
                    <div class="biblio-stat-description">Exemplaires physiques</div>
                </div>
            </div>

            {{-- DISPONIBLES --}}
            <div class="col-12 col-sm-6 col-xl">
                <div class="biblio-stat-card">
                    <div class="biblio-stat-top">
                        <div class="biblio-stat-icon biblio-stat-green">
                            <i class="bi bi-check-circle"></i>
                        </div>
                        <span class="biblio-stat-label">Disponibles</span>
                    </div>
                    <div class="biblio-stat-value biblio-stat-value-green">{{ $exemplairesDisponibles }}</div>
                    <div class="biblio-stat-description">Prêts à être empruntés</div>
                </div>
            </div>

            {{-- EN COURS --}}
            <div class="col-12 col-sm-6 col-xl">
                <div class="biblio-stat-card">
                    <div class="biblio-stat-top">
                        <div class="biblio-stat-icon biblio-stat-orange">
                            <i class="bi bi-arrow-left-right"></i>
                        </div>
                        <span class="biblio-stat-label">Emprunts en cours</span>
                    </div>
                    <div class="biblio-stat-value">{{ $empruntsEnCours }}</div>
                    <div class="biblio-stat-description">Livres actuellement empruntés</div>
                </div>
            </div>

            {{-- RETARDS --}}
            <div class="col-12 col-sm-6 col-xl">
                <div class="biblio-stat-card">
                    <div class="biblio-stat-top">
                        <div class="biblio-stat-icon biblio-stat-red">
                            <i class="bi bi-clock-history"></i>
                        </div>
                        <span class="biblio-stat-label">En retard</span>
                    </div>
                    <div class="biblio-stat-value biblio-stat-value-red">{{ $empruntsEnRetard }}</div>
                    <div class="biblio-stat-description">Retours à surveiller</div>
                </div>
            </div>

        </div>

        {{-- HISTORIQUE RECENT --}}
        <div class="biblio-dashboard-card">

            <div class="biblio-dashboard-card-header">
                <div class="biblio-dashboard-card-heading">
                    <div class="biblio-dashboard-card-icon">
                        <i class="bi bi-clock-history"></i>
                    </div>
                    <div>
                        <h5>Derniers emprunts</h5>
                        <p>Suivez les mouvements récents de livres dans la bibliothèque.</p>
                    </div>
                </div>

                <a href="{{ route('biblio.emprunt') }}" class="biblio-dashboard-see-all">
                    Tout afficher
                    <i class="bi bi-arrow-right ms-2"></i>
                </a>
            </div>

            <div class="table-responsive biblio-dashboard-table-wrapper">
                <table class="table biblio-dashboard-table align-middle mb-0">
                    <thead>
                        <tr>
                            <th class="ps-4">Livre</th>
                            <th>Élève</th>
                            <th>Emprunté le</th>
                            <th>Retour prévu</th>
                            <th>Statut</th>
                        </tr>
                    </thead>

                    <tbody>
                        @forelse($derniersEmprunts as $emprunt)
                            <tr>
                                <td class="ps-4">
                                    <div class="biblio-dashboard-book">
                                        <div class="biblio-dashboard-book-icon">
                                            <i class="bi bi-book"></i>
                                        </div>
                                        <span>{{ $emprunt->livre->titre ?? 'Livre supprimé' }}</span>
                                    </div>
                                </td>

                                <td>
                                    <div class="biblio-dashboard-student">
                                        <i class="bi bi-person-circle"></i>
                                        <span>
                                            {{ $emprunt->eleve->prenom ?? '' }}
                                            {{ $emprunt->eleve->nom ?? 'Élève inconnu' }}
                                        </span>
                                    </div>
                                </td>

                                <td>
                                    <span class="biblio-dashboard-date">
                                        <i class="bi bi-calendar3 me-1"></i>
                                        {{ \Carbon\Carbon::parse($emprunt->date_emprunt)->format('d/m/Y') }}
                                    </span>
                                </td>

                                <td>
                                    <span class="biblio-dashboard-date">
                                        <i class="bi bi-calendar-event me-1"></i>
                                        {{ \Carbon\Carbon::parse($emprunt->date_retour_prevue)->format('d/m/Y') }}
                                    </span>
                                </td>

                                <td>
                                    @if ($emprunt->statut === 'retourne')
                                        <span class="biblio-dashboard-status biblio-dashboard-status-returned">
                                            <span class="biblio-dashboard-status-dot"></span>
                                            Retourné
                                        </span>
                                    @elseif($emprunt->date_retour_prevue && \Carbon\Carbon::parse($emprunt->date_retour_prevue)->isPast())
                                        <span class="biblio-dashboard-status biblio-dashboard-status-late">
                                            <span class="biblio-dashboard-status-dot"></span>
                                            En retard
                                        </span>
                                    @else
                                        <span class="biblio-dashboard-status biblio-dashboard-status-progress">
                                            <span class="biblio-dashboard-status-dot"></span>
                                            En cours
                                        </span>
                                    @endif
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="5">
                                    <div class="biblio-dashboard-empty">
                                        <div class="biblio-dashboard-empty-icon">
                                            <i class="bi bi-journal-bookmark"></i>
                                        </div>
                                        <h6>Aucun emprunt pour le moment</h6>
                                        <p>Les nouveaux emprunts apparaîtront dans cet historique.</p>
                                        <a href="{{ route('biblio.emprunt') }}"
                                            class="biblio-dashboard-btn biblio-dashboard-btn-gold">
                                            <i class="bi bi-plus-lg me-2"></i>
                                            Enregistrer un emprunt
                                        </a>
                                    </div>
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

        </div>
    </div>

    <style>
        /* =====================================================
       BIBLIOTHEQUE DASHBOARD - STYLE PREMIUM
    ===================================================== */

        .biblio-dashboard-page {
            --bd-text: #17243a;
            --bd-muted: #718096;
            --bd-border: #e5eaf1;
            --bd-card: #ffffff;
            --bd-soft: #f6f8fc;
            --bd-blue: #2563eb;
            --bd-blue-light: #eaf1ff;
            --bd-row-hover: #f7faff;

            padding: 24px;
            color: var(--bd-text);
        }

        /* HERO */

        .biblio-dashboard-hero {
            position: relative;
            overflow: hidden;
            padding: 31px 35px;
            margin-bottom: 28px;
            color: #ffffff;
            border-radius: 22px;
            background: linear-gradient(120deg, #0b1933 0%, #142e56 55%, #1d4b85 100%);
            box-shadow: 0 12px 30px rgba(11, 25, 51, .16);
        }

        .biblio-dashboard-decoration {
            position: absolute;
            width: 310px;
            height: 310px;
            right: -85px;
            top: -175px;
            border: 38px solid rgba(255, 255, 255, .055);
            border-radius: 50%;
            pointer-events: none;
        }

        .biblio-dashboard-hero-content {
            position: relative;
            z-index: 1;
        }

        .biblio-dashboard-eyebrow {
            display: inline-flex;
            align-items: center;
            gap: 8px;
            margin-bottom: 14px;
            color: #f2cc70;
            font-size: .77rem;
            font-weight: 800;
            text-transform: uppercase;
            letter-spacing: 1.4px;
        }

        .biblio-dashboard-hero h1 {
            margin: 0 0 9px;
            color: #ffffff;
            font-size: clamp(1.6rem, 3vw, 2.1rem);
            font-weight: 800;
        }

        .biblio-dashboard-hero p {
            margin: 0;
            color: rgba(255, 255, 255, .76);
            font-size: .93rem;
        }

        .biblio-dashboard-actions {
            display: flex;
            flex-wrap: wrap;
            gap: 10px;
            margin-top: 25px;
        }

        /* BOUTONS */

        .biblio-dashboard-btn {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            min-height: 43px;
            padding: 10px 17px;
            border: 1px solid transparent;
            border-radius: 10px;
            font-size: .86rem;
            font-weight: 750;
            text-decoration: none;
            white-space: nowrap;
            transition: all .2s ease;
        }

        .biblio-dashboard-btn:hover {
            transform: translateY(-2px);
        }

        .biblio-dashboard-btn-light {
            color: #ffffff;
            background: rgba(255, 255, 255, .08);
            border-color: rgba(255, 255, 255, .32);
        }

        .biblio-dashboard-btn-light:hover {
            color: #ffffff;
            background: rgba(255, 255, 255, .18);
        }

        .biblio-dashboard-btn-gold {
            color: #17243a;
            background: linear-gradient(135deg, #ffe39a, #f2cc70);
            box-shadow: 0 5px 14px rgba(242, 204, 112, .2);
        }

        .biblio-dashboard-btn-gold:hover {
            color: #17243a;
            box-shadow: 0 8px 18px rgba(242, 204, 112, .3);
        }

        /* TITRE DE SECTION */

        .biblio-dashboard-section-heading {
            margin-bottom: 16px;
        }

        .biblio-dashboard-section-heading h5 {
            margin: 0 0 5px;
            color: var(--bd-text);
            font-size: 1rem;
            font-weight: 800;
        }

        .biblio-dashboard-section-heading h5 i {
            color: var(--bd-blue);
        }

        .biblio-dashboard-section-heading p {
            margin: 0;
            color: var(--bd-muted);
            font-size: .84rem;
        }

        /* STATISTIQUES */

        .biblio-stat-card {
            position: relative;
            height: 100%;
            min-height: 160px;
            padding: 20px;
            overflow: hidden;
            background: var(--bd-card);
            border: 1px solid var(--bd-border);
            border-radius: 17px;
            box-shadow: 0 5px 18px rgba(20, 40, 70, .04);
            transition: transform .2s ease, box-shadow .2s ease;
        }

        .biblio-stat-card:hover {
            transform: translateY(-3px);
            box-shadow: 0 10px 25px rgba(20, 40, 70, .08);
        }

        .biblio-stat-top {
            display: flex;
            align-items: center;
            gap: 11px;
            margin-bottom: 17px;
        }

        .biblio-stat-icon {
            display: flex;
            align-items: center;
            justify-content: center;
            width: 42px;
            height: 42px;
            flex-shrink: 0;
            border-radius: 12px;
            font-size: 1.15rem;
        }

        .biblio-stat-blue {
            color: var(--bd-blue);
            background: var(--bd-blue-light);
        }

        .biblio-stat-cyan {
            color: #0891b2;
            background: #e5f8fc;
        }

        .biblio-stat-green {
            color: #16804a;
            background: #e8f8ef;
        }

        .biblio-stat-orange {
            color: #b7791f;
            background: #fff5dc;
        }

        .biblio-stat-red {
            color: #dc3545;
            background: #fff0f0;
        }

        .biblio-stat-label {
            color: var(--bd-muted);
            font-size: .8rem;
            font-weight: 700;
            line-height: 1.4;
        }

        .biblio-stat-value {
            color: var(--bd-text);
            font-size: 2rem;
            font-weight: 850;
            line-height: 1.1;
            letter-spacing: -.7px;
        }

        .biblio-stat-value-green {
            color: #16804a;
        }

        .biblio-stat-value-red {
            color: #dc3545;
        }

        .biblio-stat-description {
            margin-top: 9px;
            color: var(--bd-muted);
            font-size: .76rem;
        }

        /* CARTE HISTORIQUE */

        .biblio-dashboard-card {
            overflow: hidden;
            background: var(--bd-card);
            border: 1px solid var(--bd-border);
            border-radius: 18px;
            box-shadow: 0 5px 20px rgba(20, 40, 70, .045);
        }

        .biblio-dashboard-card-header {
            display: flex;
            align-items: center;
            justify-content: space-between;
            flex-wrap: wrap;
            gap: 15px;
            padding: 21px 25px;
            border-bottom: 1px solid var(--bd-border);
        }

        .biblio-dashboard-card-heading {
            display: flex;
            align-items: center;
            gap: 13px;
        }

        .biblio-dashboard-card-icon {
            display: flex;
            align-items: center;
            justify-content: center;
            width: 45px;
            height: 45px;
            flex-shrink: 0;
            color: var(--bd-blue);
            background: var(--bd-blue-light);
            border-radius: 13px;
            font-size: 1.2rem;
        }

        .biblio-dashboard-card-header h5 {
            margin: 0 0 4px;
            color: var(--bd-text);
            font-size: 1rem;
            font-weight: 800;
        }

        .biblio-dashboard-card-header p {
            margin: 0;
            color: var(--bd-muted);
            font-size: .82rem;
        }

        .biblio-dashboard-see-all {
            display: inline-flex;
            align-items: center;
            padding: 9px 13px;
            color: var(--bd-blue);
            background: var(--bd-blue-light);
            border: 1px solid color-mix(in srgb, var(--bd-blue) 15%, transparent);
            border-radius: 9px;
            font-size: .81rem;
            font-weight: 750;
            text-decoration: none;
            transition: all .2s ease;
        }

        .biblio-dashboard-see-all:hover {
            color: #ffffff;
            background: var(--bd-blue);
        }

        /* TABLEAU */

        .biblio-dashboard-table {
            min-width: 760px;
            color: var(--bd-text);
            border-collapse: separate;
            border-spacing: 0;
        }

        .biblio-dashboard-table thead th {
            padding-top: 15px;
            padding-bottom: 15px;
            color: var(--bd-muted);
            background: var(--bd-soft);
            border-bottom: 1px solid var(--bd-border);
            font-size: .76rem;
            font-weight: 800;
            text-transform: uppercase;
            letter-spacing: .5px;
            white-space: nowrap;
        }

        .biblio-dashboard-table tbody td {
            padding-top: 15px;
            padding-bottom: 15px;
            color: var(--bd-text);
            background: var(--bd-card);
            border-bottom: 1px solid var(--bd-border);
            font-size: .85rem;
        }

        .biblio-dashboard-table tbody tr:last-child td {
            border-bottom: 0;
        }

        .biblio-dashboard-table tbody tr:hover td {
            background: var(--bd-row-hover);
        }

        /* LIVRES ET ELEVES */

        .biblio-dashboard-book,
        .biblio-dashboard-student {
            display: flex;
            align-items: center;
            gap: 10px;
        }

        .biblio-dashboard-book {
            font-weight: 750;
        }

        .biblio-dashboard-book-icon {
            display: flex;
            align-items: center;
            justify-content: center;
            width: 34px;
            height: 34px;
            flex-shrink: 0;
            color: var(--bd-blue);
            background: var(--bd-blue-light);
            border-radius: 9px;
        }

        .biblio-dashboard-student {
            color: var(--bd-text);
            font-weight: 600;
        }

        .biblio-dashboard-student i {
            color: var(--bd-muted);
            font-size: 1rem;
        }

        .biblio-dashboard-date {
            color: var(--bd-muted);
            font-size: .82rem;
            white-space: nowrap;
        }

        /* STATUTS */

        .biblio-dashboard-status {
            display: inline-flex;
            align-items: center;
            gap: 7px;
            padding: 7px 11px;
            border-radius: 30px;
            font-size: .77rem;
            font-weight: 750;
            white-space: nowrap;
        }

        .biblio-dashboard-status-dot {
            width: 7px;
            height: 7px;
            border-radius: 50%;
        }

        .biblio-dashboard-status-returned {
            color: #16804a;
            background: #e8f8ef;
        }

        .biblio-dashboard-status-returned .biblio-dashboard-status-dot {
            background: #20a45d;
        }

        .biblio-dashboard-status-late {
            color: #b42332;
            background: #fff0f0;
        }

        .biblio-dashboard-status-late .biblio-dashboard-status-dot {
            background: #dc3545;
        }

        .biblio-dashboard-status-progress {
            color: #9a6811;
            background: #fff5dc;
        }

        .biblio-dashboard-status-progress .biblio-dashboard-status-dot {
            background: #e5a323;
        }

        /* AUCUN EMPRUNT */

        .biblio-dashboard-empty {
            display: flex;
            align-items: center;
            flex-direction: column;
            padding: 48px 20px;
            text-align: center;
        }

        .biblio-dashboard-empty-icon {
            display: flex;
            align-items: center;
            justify-content: center;
            width: 62px;
            height: 62px;
            margin-bottom: 15px;
            color: var(--bd-blue);
            background: var(--bd-blue-light);
            border-radius: 18px;
            font-size: 1.6rem;
        }

        .biblio-dashboard-empty h6 {
            margin: 0 0 7px;
            color: var(--bd-text);
            font-size: .98rem;
            font-weight: 800;
        }

        .biblio-dashboard-empty p {
            margin: 0 0 17px;
            color: var(--bd-muted);
            font-size: .85rem;
        }

        /* =====================================================
       DARK
    ===================================================== */

        html[data-app-theme="dark"] .biblio-dashboard-page {
            --bd-text: #e7edf7;
            --bd-muted: #a1aec2;
            --bd-border: #2a3b54;
            --bd-card: #17263d;
            --bd-soft: #1d304b;
            --bd-blue: #79aaff;
            --bd-blue-light: #203b64;
            --bd-row-hover: #1d304b;
        }

        html[data-app-theme="dark"] .biblio-dashboard-hero {
            background: linear-gradient(120deg, #0b1933, #142e56, #1d4b85);
        }

        html[data-app-theme="dark"] .biblio-stat-cyan {
            color: #73d8ed;
            background: #193b4c;
        }

        html[data-app-theme="dark"] .biblio-stat-green,
        html[data-app-theme="dark"] .biblio-dashboard-status-returned {
            color: #9be2b8;
            background: #183c30;
        }

        html[data-app-theme="dark"] .biblio-stat-orange,
        html[data-app-theme="dark"] .biblio-dashboard-status-progress {
            color: #f3d18a;
            background: #49391f;
        }

        html[data-app-theme="dark"] .biblio-stat-red,
        html[data-app-theme="dark"] .biblio-dashboard-status-late {
            color: #ffb8bd;
            background: #3a202b;
        }

        html[data-app-theme="dark"] .biblio-stat-value-green {
            color: #9be2b8;
        }

        html[data-app-theme="dark"] .biblio-stat-value-red {
            color: #ff9da5;
        }

        /* =====================================================
       ULTRA PRO
    ===================================================== */

        html[data-app-theme="ultra-pro"] .biblio-dashboard-page {
            --bd-text: #17243a;
            --bd-muted: #718096;
            --bd-border: #dce5f2;
            --bd-card: #ffffff;
            --bd-soft: #f2f6fc;
            --bd-blue: #3478f6;
            --bd-blue-light: #eaf1ff;
            --bd-row-hover: #f4f8ff;
        }

        html[data-app-theme="ultra-pro"] .biblio-dashboard-hero {
            background: linear-gradient(120deg, #08172f, #102c55, #1b4b8c);
            box-shadow: 0 15px 35px rgba(10, 30, 65, .2);
        }

        /* =====================================================
       EMERALD
    ===================================================== */

        html[data-app-theme="emerald"] .biblio-dashboard-page {
            --bd-text: #173d32;
            --bd-muted: #66877b;
            --bd-border: #d5ebe1;
            --bd-card: #ffffff;
            --bd-soft: #f0faf5;
            --bd-blue: #0d936c;
            --bd-blue-light: #e4f7ef;
            --bd-row-hover: #f0faf5;
        }

        html[data-app-theme="emerald"] .biblio-dashboard-hero {
            background: linear-gradient(120deg, #073c32, #0b6650, #15936d);
        }

        html[data-app-theme="emerald"] .biblio-dashboard-btn-gold {
            color: #073c32;
            background: linear-gradient(135deg, #b9f0d5, #70d6aa);
        }

        html[data-app-theme="emerald"] .biblio-stat-green,
        html[data-app-theme="emerald"] .biblio-dashboard-status-returned {
            color: #0b7653;
            background: #ddf7e9;
        }

        /* =====================================================
       WARM / CREME PRESTIGE
    ===================================================== */

        html[data-app-theme="warm"] .biblio-dashboard-page {
            --bd-text: #443626;
            --bd-muted: #8a7965;
            --bd-border: #e9ddc9;
            --bd-card: #fffdf8;
            --bd-soft: #f8f1e5;
            --bd-blue: #946a2c;
            --bd-blue-light: #f7edda;
            --bd-row-hover: #fbf5e9;
        }

        html[data-app-theme="warm"] .biblio-dashboard-hero {
            background: linear-gradient(120deg, #392b20, #665037, #947344);
        }

        html[data-app-theme="warm"] .biblio-dashboard-btn-gold {
            color: #443626;
            background: linear-gradient(135deg, #f6dfaa, #dfbd79);
        }

        html[data-app-theme="warm"] .biblio-stat-green,
        html[data-app-theme="warm"] .biblio-dashboard-status-returned {
            color: #527a4d;
            background: #edf4df;
        }

        /* =====================================================
       RESPONSIVE
    ===================================================== */

        @media (max-width: 768px) {
            .biblio-dashboard-page {
                padding: 14px;
            }

            .biblio-dashboard-hero {
                padding: 25px 22px;
            }

            .biblio-dashboard-card-header {
                padding: 18px 20px;
            }

            .biblio-stat-card {
                min-height: 145px;
            }
        }

        @media (max-width: 520px) {
            .biblio-dashboard-page {
                padding: 10px;
            }

            .biblio-dashboard-hero {
                padding: 22px 18px;
                border-radius: 17px;
            }

            .biblio-dashboard-hero h1 {
                font-size: 1.45rem;
            }

            .biblio-dashboard-actions {
                flex-direction: column;
            }

            .biblio-dashboard-actions .biblio-dashboard-btn {
                width: 100%;
            }

            .biblio-dashboard-card-header {
                align-items: flex-start;
                flex-direction: column;
                padding: 17px;
            }

            .biblio-stat-card {
                min-height: 135px;
            }
        }
    </style>
@endsection
