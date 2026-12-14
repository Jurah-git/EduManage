@extends('layouts.app')

@section('content')
    @php
        $dashboardUser = Auth::user();

        $dashboardName = $dashboardUser->name ?? 'Utilisateur';
        $dashboardRole = $dashboardUser->getRoleNames()->first() ?? 'Utilisateur';

        $dashboardInitials = collect(explode(' ', trim($dashboardName)))
            ->filter()
            ->take(2)
            ->map(fn($part) => mb_strtoupper(mb_substr($part, 0, 1)))
            ->implode('');

        /*
        |--------------------------------------------------------------------------
        | Permissions du tableau de bord
        |--------------------------------------------------------------------------
        */
        $canEleves = $dashboardUser->aPermission('eleves');
        $canClasses = $dashboardUser->aPermission('classes');
        $canEnseignants = $dashboardUser->aPermission('enseignants');
        $canUtilisateurs = $dashboardUser->aPermission('utilisateurs');
        $canInscriptions = $dashboardUser->aPermission('inscriptions');
        $canFinances = $dashboardUser->aPermission('paiements') || $dashboardUser->aPermission('frais');
        $canParascolaires = $dashboardUser->aPermission('parascolaires');
        $canCalendrier = $dashboardUser->aPermission('annees_scolaires');

        $canMoyenneClasse = $canEleves && $canClasses;
        $canRatioEnseignants = $canEleves && $canEnseignants;

        $hasStatsAccess = $canEleves || $canClasses || $canEnseignants || $canUtilisateurs;

        $hasOverviewAccess = $canMoyenneClasse || $canRatioEnseignants || $canUtilisateurs;

        $hasAnalysisAccess = $canEleves || $canCalendrier || $canInscriptions;

        $hasDashboardAccess =
            $hasStatsAccess || $hasOverviewAccess || $hasAnalysisAccess || $canFinances || $canParascolaires;

        /*
        |--------------------------------------------------------------------------
        | Valeurs par défaut
        |--------------------------------------------------------------------------
        */
        $totalEleves = (int) ($totalEleves ?? 0);
        $totalClasses = (int) ($totalClasses ?? 0);
        $totalEnseignants = (int) ($totalEnseignants ?? 0);
        $totalUsers = (int) ($totalUsers ?? 0);

        $elevesParClasse = collect($elevesParClasse ?? []);
        $elevesParSexe = collect($elevesParSexe ?? []);
        $encaissementsParMois = collect($encaissementsParMois ?? []);
        $activitesParascolaires = collect($activitesParascolaires ?? []);

        $moyenneElevesParClasse = $totalClasses > 0 ? round($totalEleves / $totalClasses, 1) : 0;

        $enseignantsPour100Eleves = $totalEleves > 0 ? round(($totalEnseignants / $totalEleves) * 100, 1) : 0;

        $dateAujourdhui = now()->locale('fr')->translatedFormat('l d F Y');
        $heureActuelle = now()->format('H:i');

        $couleursGraphique = ['#2864dc', '#8b5bd8', '#27a477', '#e9b949', '#e28c3b', '#df6485', '#21a6a6', '#718096'];

        /*
        |--------------------------------------------------------------------------
        | Graphique des élèves par classe
        |--------------------------------------------------------------------------
        */
        $classeTotal = (int) $elevesParClasse->sum('total');
        $classeGradientParts = [];
        $classeAngle = 0;

        foreach ($elevesParClasse as $index => $classe) {
            $pourcentage = $classeTotal > 0 ? ((int) ($classe['total'] ?? 0) / $classeTotal) * 100 : 0;

            $angleSuivant = $classeAngle + $pourcentage * 3.6;
            $couleur = $couleursGraphique[$index % count($couleursGraphique)];

            if ($pourcentage > 0) {
                $classeGradientParts[] = "{$couleur} {$classeAngle}deg {$angleSuivant}deg";
            }

            $classeAngle = $angleSuivant;
        }

        $classeGradient = count($classeGradientParts)
            ? 'conic-gradient(' . implode(', ', $classeGradientParts) . ')'
            : 'conic-gradient(#dfe5ed 0deg 360deg)';

        /*
        |--------------------------------------------------------------------------
        | Graphique par sexe
        |--------------------------------------------------------------------------
        */
        $sexeTotal = (int) $elevesParSexe->sum();

        $sexeGradientParts = [];
        $sexeAngle = 0;

        $couleursSexe = [
            'Garçons' => '#2864dc',
            'Filles' => '#df6485',
            'Non renseigné / Autre' => '#a5afbd',
        ];

        foreach ($elevesParSexe as $sexe => $nombre) {
            $pourcentage = $sexeTotal > 0 ? ((int) $nombre / $sexeTotal) * 100 : 0;

            $angleSuivant = $sexeAngle + $pourcentage * 3.6;
            $couleur = $couleursSexe[$sexe] ?? '#a5afbd';

            if ($pourcentage > 0) {
                $sexeGradientParts[] = "{$couleur} {$sexeAngle}deg {$angleSuivant}deg";
            }

            $sexeAngle = $angleSuivant;
        }

        $sexeGradient = count($sexeGradientParts)
            ? 'conic-gradient(' . implode(', ', $sexeGradientParts) . ')'
            : 'conic-gradient(#dfe5ed 0deg 360deg)';

        /*
        |--------------------------------------------------------------------------
        | Finances
        |--------------------------------------------------------------------------
        */
        $maxEncaissement = (float) ($encaissementsParMois->max('montant') ?: 1);
        $totalEncaisse = (float) ($totalEncaisse ?? 0);
        $totalPaiementsValides = (int) ($totalPaiementsValides ?? 0);
        $encaissementMois = (float) ($encaissementMois ?? 0);
        $nombrePaiementsMois = (int) ($nombrePaiementsMois ?? 0);

        /*
        |--------------------------------------------------------------------------
        | Inscriptions
        |--------------------------------------------------------------------------
        */
        $inscriptionsEnAttente = (int) ($inscriptionsEnAttente ?? 0);
        $inscriptionsValidees = (int) ($inscriptionsValidees ?? 0);
        $inscriptionsAnnulees = (int) ($inscriptionsAnnulees ?? 0);
        $totalInscriptions = (int) ($totalInscriptions ?? 0);

        $anneeScolaireActive = $anneeScolaireActive ?? null;
        $dateDebutAnnee = $dateDebutAnnee ?? null;
        $dateFinAnnee = $dateFinAnnee ?? null;
    @endphp

    <style>
        .dashboard-page {
            --db-bg: #f2f5fa;
            --db-surface: #fff;
            --db-soft: #f7f9fd;
            --db-border: #e5eaf2;
            --db-text: #43516a;
            --db-heading: #172943;
            --db-muted: #8794a8;
            --db-blue: #2864dc;
            --db-gold: #e9b949;
            --db-shadow: 0 8px 26px rgba(22, 43, 77, .055);
            min-height: calc(100vh - 70px);
            padding: 24px;
            color: var(--db-text);
            background: var(--db-bg);
            font-family: "Segoe UI", Arial, sans-serif;
            font-size: 13px;
        }

        .dashboard-page *,
        .dashboard-page *::before,
        .dashboard-page *::after {
            box-sizing: border-box;
        }

        .dashboard-page a {
            text-decoration: none;
        }

        .dashboard-page h1,
        .dashboard-page h2,
        .dashboard-page h3,
        .dashboard-page p {
            margin-top: 0;
        }

        .dashboard-container {
            max-width: 1650px;
            margin: 0 auto;
        }

        .db-header {
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 20px;
            margin-bottom: 18px;
        }

        .db-eyebrow {
            display: flex;
            align-items: center;
            gap: 8px;
            margin-bottom: 7px;
            color: var(--db-blue);
            font-size: 10px;
            font-weight: 850;
            letter-spacing: 1.3px;
            text-transform: uppercase;
        }

        .db-eyebrow span {
            width: 7px;
            height: 7px;
            border-radius: 50%;
            background: #27b47e;
            box-shadow: 0 0 0 4px rgba(39, 180, 126, .13);
        }

        .db-header h1 {
            margin-bottom: 6px;
            color: var(--db-heading);
            font-size: 26px;
            font-weight: 850;
            letter-spacing: -.7px;
        }

        .db-header-subtitle,
        .db-section-description,
        .db-panel-subtitle {
            color: var(--db-muted);
        }

        .db-header-subtitle {
            margin-bottom: 0;
            font-size: 12px;
        }

        .db-date-card {
            display: flex;
            align-items: center;
            gap: 11px;
            padding: 11px 15px;
            border: 1px solid var(--db-border);
            border-radius: 13px;
            background: var(--db-surface);
            box-shadow: var(--db-shadow);
        }

        .db-date-icon {
            display: flex;
            align-items: center;
            justify-content: center;
            width: 39px;
            height: 39px;
            border-radius: 11px;
            color: var(--db-blue);
            background: #eaf1ff;
            font-size: 17px;
        }

        .db-date-label {
            margin-bottom: 3px;
            color: var(--db-muted);
            font-size: 9px;
        }

        .db-date-value {
            color: var(--db-heading);
            font-size: 11px;
            font-weight: 800;
            text-transform: capitalize;
        }

        .db-activities-section {
            margin-bottom: 20px;
        }

        .db-activities-box,
        .db-panel,
        .db-chart-panel,
        .db-calendar-panel,
        .db-finance-panel,
        .db-inscription-panel {
            min-width: 0;
            padding: 20px;
            border: 1px solid var(--db-border);
            border-radius: 14px;
            background: var(--db-surface);
            box-shadow: var(--db-shadow);
        }

        .db-activities-box {
            padding: 15px 17px;
            border-radius: 15px;
        }

        .db-activities-heading {
            display: flex;
            align-items: center;
            gap: 9px;
            margin-bottom: 12px;
        }

        .db-activities-heading-icon {
            display: flex;
            align-items: center;
            justify-content: center;
            width: 32px;
            height: 32px;
            border-radius: 9px;
            color: #bd8b28;
            background: rgba(233, 185, 73, .16);
            font-size: 15px;
        }

        .db-activities-heading h2 {
            margin: 0 0 3px;
            color: var(--db-heading);
            font-size: 12px;
            font-weight: 850;
        }

        .db-activities-heading p {
            margin: 0;
            color: var(--db-muted);
            font-size: 9px;
        }

        .db-activities-list {
            display: flex;
            align-items: stretch;
            gap: 10px;
            flex-wrap: wrap;
        }

        .db-activity-card {
            position: relative;
            display: flex;
            align-items: flex-end;
            width: 155px;
            min-height: 91px;
            overflow: hidden;
            padding: 10px;
            border: 1px solid rgba(255, 255, 255, .18);
            border-radius: 11px;
            color: #fff;
            background: linear-gradient(145deg, rgba(12, 29, 57, .48), rgba(8, 20, 42, .88)), linear-gradient(135deg, #315b91, #152d52);
            background-size: cover;
            background-position: center;
            box-shadow: 0 4px 12px rgba(13, 31, 58, .13);
            transition: transform .2s, box-shadow .2s;
        }

        .db-activity-card:hover {
            transform: translateY(-3px);
            box-shadow: 0 8px 18px rgba(13, 31, 58, .2);
        }

        .db-activity-card::before {
            content: "";
            position: absolute;
            inset: 0;
            background: linear-gradient(0deg, rgba(5, 17, 37, .88), rgba(5, 17, 37, .04) 85%);
            pointer-events: none;
        }

        .db-activity-content {
            position: relative;
            z-index: 1;
            width: 100%;
            min-width: 0;
        }

        .db-activity-category {
            display: inline-block;
            max-width: 100%;
            overflow: hidden;
            margin-bottom: 5px;
            padding: 3px 6px;
            border: 1px solid rgba(255, 255, 255, .25);
            border-radius: 20px;
            color: #fff;
            background: rgba(255, 255, 255, .16);
            font-size: 8px;
            font-weight: 750;
            text-overflow: ellipsis;
            white-space: nowrap;
        }

        .db-activity-name {
            margin: 0;
            color: #fff;
            font-size: 11px;
            font-weight: 850;
            line-height: 1.3;
            overflow-wrap: anywhere;
        }

        .db-activities-empty,
        .db-indicator-empty,
        .db-chart-empty {
            padding: 18px;
            border: 1px dashed var(--db-border);
            border-radius: 10px;
            color: var(--db-muted);
            background: var(--db-soft);
            font-size: 11px;
            text-align: center;
        }

        .db-welcome {
            position: relative;
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 20px;
            min-height: 145px;
            overflow: hidden;
            padding: 25px 30px;
            margin-bottom: 23px;
            border: 1px solid rgba(255, 255, 255, .12);
            border-radius: 17px;
            color: #fff;
            background: radial-gradient(circle at 85% 20%, rgba(255, 255, 255, .14), transparent 24%), linear-gradient(115deg, #102c58, #174a9d 58%, #2869cf);
            box-shadow: 0 10px 28px rgba(26, 70, 145, .17);
        }

        .db-welcome::before,
        .db-welcome::after {
            content: "";
            position: absolute;
            border: 1px solid rgba(255, 255, 255, .12);
            border-radius: 50%;
            pointer-events: none;
        }

        .db-welcome::before {
            width: 220px;
            height: 220px;
            top: -135px;
            right: 10%;
        }

        .db-welcome::after {
            width: 170px;
            height: 170px;
            right: 3%;
            bottom: -125px;
        }

        .db-welcome-content,
        .db-welcome-profile {
            position: relative;
            z-index: 1;
        }

        .db-welcome-label {
            margin-bottom: 9px;
            color: #c9dcff;
            font-size: 10px;
            font-weight: 800;
            letter-spacing: 1.2px;
            text-transform: uppercase;
        }

        .db-welcome h2 {
            margin-bottom: 8px;
            color: #fff;
            font-size: 23px;
            font-weight: 850;
        }

        .db-welcome p {
            margin-bottom: 0;
            color: #d8e6ff;
            font-size: 12px;
        }

        .db-welcome-profile {
            display: flex;
            align-items: center;
            gap: 12px;
            min-width: 205px;
            padding: 12px 16px;
            border: 1px solid rgba(255, 255, 255, .19);
            border-radius: 13px;
            background: rgba(255, 255, 255, .10);
            backdrop-filter: blur(8px);
        }

        .db-welcome-avatar {
            display: flex;
            align-items: center;
            justify-content: center;
            width: 43px;
            height: 43px;
            flex-shrink: 0;
            border-radius: 12px;
            color: #17345f;
            background: linear-gradient(145deg, #f5d98d, #d7a93d);
            font-size: 15px;
            font-weight: 900;
        }

        .db-welcome-name {
            margin-bottom: 4px;
            color: #fff;
            font-size: 12px;
            font-weight: 800;
            overflow-wrap: anywhere;
        }

        .db-welcome-role {
            color: #c9dcff;
            font-size: 10px;
        }

        .db-section {
            margin-bottom: 23px;
        }

        .db-section-heading,
        .db-panel-header {
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 12px;
            margin-bottom: 13px;
        }

        .db-section-title {
            margin-bottom: 4px;
            color: var(--db-heading);
            font-size: 14px;
            font-weight: 850;
        }

        .db-section-description {
            margin-bottom: 0;
            font-size: 10px;
        }

        .db-live-label {
            display: inline-flex;
            align-items: center;
            gap: 6px;
            padding: 6px 10px;
            border: 1px solid #d2efdf;
            border-radius: 20px;
            color: #21966b;
            background: #e7f7ef;
            font-size: 9px;
            font-weight: 800;
            white-space: nowrap;
        }

        .db-live-label span {
            width: 6px;
            height: 6px;
            border-radius: 50%;
            background: #28ae78;
        }

        .db-stats-grid {
            display: grid;
            grid-template-columns: repeat(4, minmax(0, 1fr));
            gap: 15px;
        }

        .db-stat-card {
            min-width: 0;
            padding: 19px;
            overflow: hidden;
            border: 1px solid var(--db-border);
            border-radius: 14px;
            background: var(--db-surface);
            box-shadow: var(--db-shadow);
            transition: transform .2s, box-shadow .2s, border-color .2s;
        }

        .db-stat-card:hover {
            transform: translateY(-3px);
            border-color: rgba(40, 100, 220, .25);
            box-shadow: 0 10px 25px rgba(22, 43, 77, .09);
        }

        .db-stat-top {
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 10px;
            margin-bottom: 17px;
        }

        .db-stat-icon,
        .db-stat-arrow {
            display: flex;
            align-items: center;
            justify-content: center;
        }

        .db-stat-icon {
            width: 43px;
            height: 43px;
            border-radius: 12px;
            font-size: 19px;
        }

        .db-stat-arrow {
            width: 27px;
            height: 27px;
            border-radius: 8px;
            color: var(--db-muted);
            background: var(--db-soft);
            font-size: 12px;
        }

        .db-stat-label {
            margin-bottom: 7px;
            color: var(--db-muted);
            font-size: 11px;
            font-weight: 650;
        }

        .db-stat-value {
            margin-bottom: 9px;
            color: var(--db-heading);
            font-size: 27px;
            font-weight: 900;
            letter-spacing: -.8px;
            line-height: 1;
            font-variant-numeric: tabular-nums;
        }

        .db-stat-footer {
            display: flex;
            align-items: center;
            gap: 5px;
            color: var(--db-muted);
            font-size: 9px;
        }

        .db-stat-footer i {
            color: #27a979;
        }

        .db-icon-blue {
            background: #eaf1ff;
            color: #3672df;
        }

        .db-icon-purple {
            background: #f1eaff;
            color: #8b5bd8;
        }

        .db-icon-green {
            background: #e5f7ee;
            color: #27a477;
        }

        .db-icon-orange {
            background: #fff1e3;
            color: #e28c3b;
        }

        .db-panel-title {
            margin-bottom: 4px;
            color: var(--db-heading);
            font-size: 13px;
            font-weight: 850;
        }

        .db-panel-subtitle {
            margin-bottom: 0;
            font-size: 10px;
        }

        .db-indicator-list {
            display: flex;
            flex-direction: column;
            gap: 19px;
        }

        .db-indicator {
            min-width: 0;
        }

        .db-indicator-top {
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 10px;
            margin-bottom: 8px;
        }

        .db-indicator-name {
            display: flex;
            align-items: center;
            gap: 8px;
            color: var(--db-text);
            font-size: 11px;
            font-weight: 700;
        }

        .db-indicator-name i {
            color: var(--db-blue);
        }

        .db-indicator-value {
            color: var(--db-heading);
            font-size: 11px;
            font-weight: 850;
        }

        .db-progress {
            width: 100%;
            height: 8px;
            overflow: hidden;
            border-radius: 20px;
            background: var(--db-soft);
        }

        .db-progress-fill {
            height: 100%;
            border-radius: inherit;
        }

        .db-progress-blue {
            background: linear-gradient(90deg, #3677e8, #6b9af0);
        }

        .db-progress-purple {
            background: linear-gradient(90deg, #8156d8, #b18af1);
        }

        .db-progress-green {
            background: linear-gradient(90deg, #20a878, #68cda4);
        }

        .db-indicator-note {
            margin-top: 6px;
            color: var(--db-muted);
            font-size: 9px;
        }

        .db-extra-grid {
            display: grid;
            grid-template-columns: repeat(2, minmax(0, 1fr));
            gap: 16px;
            align-items: stretch;
        }

        .db-chart-content {
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 25px;
            min-height: 190px;
            flex-wrap: wrap;
        }

        .db-donut {
            position: relative;
            display: flex;
            align-items: center;
            justify-content: center;
            width: 165px;
            height: 165px;
            flex-shrink: 0;
            border-radius: 50%;
        }

        .db-donut::after {
            content: "";
            position: absolute;
            width: 105px;
            height: 105px;
            border-radius: 50%;
            background: var(--db-surface);
        }

        .db-donut-center {
            position: relative;
            z-index: 1;
            text-align: center;
        }

        .db-donut-number {
            color: var(--db-heading);
            font-size: 23px;
            font-weight: 900;
            line-height: 1.2;
        }

        .db-donut-label {
            margin-top: 3px;
            color: var(--db-muted);
            font-size: 9px;
        }

        .db-chart-legend {
            display: flex;
            flex-direction: column;
            gap: 11px;
            min-width: 130px;
            max-width: 230px;
        }

        .db-legend-item {
            display: flex;
            align-items: flex-start;
            gap: 8px;
            color: var(--db-text);
            font-size: 10px;
        }

        .db-legend-dot {
            width: 9px;
            height: 9px;
            flex-shrink: 0;
            margin-top: 2px;
            border-radius: 3px;
        }

        .db-legend-name {
            flex: 1;
            overflow-wrap: anywhere;
        }

        .db-legend-value {
            color: var(--db-heading);
            font-weight: 850;
            white-space: nowrap;
        }

        .db-calendar-toolbar {
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 10px;
            margin-bottom: 16px;
        }

        .db-calendar-month {
            color: var(--db-heading);
            font-size: 15px;
            font-weight: 850;
            text-transform: capitalize;
        }

        .db-calendar-actions {
            display: flex;
            gap: 6px;
        }

        .db-calendar-button {
            display: flex;
            align-items: center;
            justify-content: center;
            width: 32px;
            height: 32px;
            border: 1px solid var(--db-border);
            border-radius: 8px;
            color: var(--db-text);
            background: var(--db-soft);
            cursor: pointer;
            transition: .2s;
        }

        .db-calendar-button:hover {
            border-color: var(--db-blue);
            color: var(--db-blue);
        }

        .db-calendar-grid {
            display: grid;
            grid-template-columns: repeat(7, minmax(0, 1fr));
            gap: 5px;
        }

        .db-calendar-weekday {
            padding: 7px 0;
            color: var(--db-muted);
            font-size: 9px;
            font-weight: 850;
            text-align: center;
        }

        .db-calendar-day {
            position: relative;
            display: flex;
            align-items: center;
            justify-content: center;
            min-height: 38px;
            border-radius: 8px;
            color: var(--db-text);
            background: var(--db-soft);
            font-size: 10px;
        }

        .db-calendar-day.is-outside {
            opacity: .3;
            background: transparent;
        }

        .db-calendar-day.is-today {
            color: #fff;
            background: var(--db-blue);
            font-weight: 900;
            box-shadow: 0 3px 8px rgba(40, 100, 220, .22);
        }

        .db-calendar-day.is-school-start::after,
        .db-calendar-day.is-school-end::after {
            content: "";
            position: absolute;
            bottom: 4px;
            width: 5px;
            height: 5px;
            border-radius: 50%;
            background: var(--db-gold);
        }

        .db-calendar-day.is-today.is-school-start::after,
        .db-calendar-day.is-today.is-school-end::after {
            background: #fff;
        }

        .db-calendar-legend {
            display: flex;
            flex-wrap: wrap;
            gap: 13px;
            margin-top: 14px;
            color: var(--db-muted);
            font-size: 9px;
        }

        .db-calendar-legend span {
            display: flex;
            align-items: center;
            gap: 5px;
        }

        .db-calendar-legend i {
            display: inline-block;
            width: 7px;
            height: 7px;
            border-radius: 50%;
        }

        .db-calendar-note {
            margin-top: 13px;
            padding: 11px;
            border: 1px solid var(--db-border);
            border-radius: 9px;
            color: var(--db-muted);
            background: var(--db-soft);
            font-size: 10px;
            line-height: 1.6;
        }

        .db-inscription-stats {
            display: grid;
            grid-template-columns: repeat(3, minmax(0, 1fr));
            gap: 10px;
        }

        .db-inscription-item {
            padding: 15px 10px;
            border: 1px solid var(--db-border);
            border-radius: 11px;
            background: var(--db-soft);
            text-align: center;
        }

        .db-inscription-number {
            margin-bottom: 5px;
            color: var(--db-heading);
            font-size: 23px;
            font-weight: 900;
        }

        .db-inscription-label {
            color: var(--db-muted);
            font-size: 9px;
            font-weight: 750;
        }

        .db-status-dot {
            display: inline-block;
            width: 7px;
            height: 7px;
            margin-right: 4px;
            border-radius: 50%;
        }

        .db-status-orange {
            background: #e9a23b;
        }

        .db-status-green {
            background: #27a477;
        }

        .db-status-red {
            background: #df6485;
        }

        .db-finance-summary {
            display: grid;
            grid-template-columns: repeat(2, minmax(0, 1fr));
            gap: 12px;
            margin-bottom: 22px;
        }

        .db-finance-box {
            padding: 16px;
            border: 1px solid var(--db-border);
            border-radius: 11px;
            background: var(--db-soft);
        }

        .db-finance-label {
            margin-bottom: 7px;
            color: var(--db-muted);
            font-size: 10px;
        }

        .db-finance-value {
            color: var(--db-heading);
            font-size: 20px;
            font-weight: 900;
            overflow-wrap: anywhere;
        }

        .db-finance-unit {
            margin-top: 5px;
            color: var(--db-muted);
            font-size: 9px;
        }

        .db-bars {
            display: flex;
            align-items: flex-end;
            justify-content: space-around;
            gap: 12px;
            height: 165px;
            padding: 10px 5px 0;
            border-bottom: 1px solid var(--db-border);
        }

        .db-bar-column {
            display: flex;
            flex: 1;
            flex-direction: column;
            align-items: center;
            justify-content: flex-end;
            gap: 6px;
            min-width: 0;
            height: 100%;
        }

        .db-bar-value {
            color: var(--db-muted);
            font-size: 8px;
            text-align: center;
            overflow-wrap: anywhere;
        }

        .db-bar {
            width: min(34px, 75%);
            min-height: 2px;
            border-radius: 6px 6px 0 0;
            background: linear-gradient(180deg, #6598f0, #2864dc);
            transition: height .3s;
        }

        .db-bar-month {
            color: var(--db-muted);
            font-size: 9px;
            text-align: center;
            white-space: nowrap;
        }

        .db-info-grid {
            display: grid;
            grid-template-columns: repeat(2, minmax(0, 1fr));
            gap: 15px;
            margin-top: 16px;
        }

        .db-info-card {
            display: flex;
            align-items: center;
            gap: 13px;
            padding: 16px;
            border: 1px solid var(--db-border);
            border-radius: 12px;
            background: var(--db-surface);
        }

        .db-info-icon {
            display: flex;
            align-items: center;
            justify-content: center;
            width: 39px;
            height: 39px;
            flex-shrink: 0;
            border-radius: 11px;
            color: #c28d24;
            background: #fff4dc;
            font-size: 17px;
        }

        .db-info-title {
            margin-bottom: 4px;
            color: var(--db-muted);
            font-size: 9px;
        }

        .db-info-value {
            color: var(--db-heading);
            font-size: 15px;
            font-weight: 850;
        }

        .db-footer {
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 12px;
            padding: 20px 2px 5px;
            color: var(--db-muted);
            font-size: 9px;
        }

        .db-footer-brand {
            color: var(--db-heading);
            font-weight: 850;
        }

        .db-footer-brand span {
            color: var(--db-gold);
        }

        /* Thème sombre */
        html[data-app-theme="dark"] .dashboard-page {
            --db-bg: #111c2e;
            --db-surface: #1d2b42;
            --db-soft: #24354e;
            --db-border: #344861;
            --db-text: #d4deec;
            --db-heading: #f0f4fb;
            --db-muted: #a3b1c5;
            --db-shadow: 0 7px 24px rgba(0, 0, 0, .18);
        }

        html[data-app-theme="dark"] .dashboard-page .db-date-icon,
        html[data-app-theme="dark"] .dashboard-page .db-icon-blue {
            background: #293f61;
            color: #8cb9ff;
        }

        html[data-app-theme="dark"] .dashboard-page .db-icon-purple {
            background: #3d315c;
            color: #c4a2ff;
        }

        html[data-app-theme="dark"] .dashboard-page .db-icon-green {
            background: #26483e;
            color: #80d6ae;
        }

        html[data-app-theme="dark"] .dashboard-page .db-icon-orange {
            background: #51402e;
            color: #ffc27e;
        }

        html[data-app-theme="dark"] .dashboard-page .db-info-icon {
            background: #51452f;
            color: #f3ca70;
        }

        html[data-app-theme="ultra-pro"] .dashboard-page {
            --db-bg: #eef3fb;
            --db-surface: #fff;
            --db-soft: #f3f6fc;
            --db-border: #dce5f2;
            --db-text: #34445d;
            --db-heading: #10294b;
            --db-muted: #7889a2;
            --db-blue: #245bc5;
            --db-gold: #d9a52e;
            --db-shadow: 0 9px 28px rgba(20, 48, 91, .075);
        }

        html[data-app-theme="emerald"] .dashboard-page {
            --db-bg: #edf7f3;
            --db-surface: #fff;
            --db-soft: #f2faf6;
            --db-border: #d8ebe2;
            --db-text: #365b4d;
            --db-heading: #153f31;
            --db-muted: #78988a;
            --db-blue: #16845e;
            --db-gold: #c79c3c;
            --db-shadow: 0 8px 25px rgba(20, 90, 63, .06);
        }

        html[data-app-theme="warm"] .dashboard-page {
            --db-bg: #f8f3ed;
            --db-surface: #fffdfa;
            --db-soft: #faf5ee;
            --db-border: #eee2d3;
            --db-text: #665747;
            --db-heading: #392d22;
            --db-muted: #a18d78;
            --db-blue: #a66a36;
            --db-gold: #d4a64d;
            --db-shadow: 0 8px 25px rgba(100, 68, 35, .06);
        }

        @media (max-width: 1100px) {
            .db-stats-grid {
                grid-template-columns: repeat(2, minmax(0, 1fr));
            }
        }

        @media (max-width: 760px) {
            .dashboard-page {
                padding: 15px;
            }

            .db-header {
                align-items: flex-start;
                flex-direction: column;
            }

            .db-date-card {
                width: 100%;
            }

            .db-welcome {
                align-items: flex-start;
                flex-direction: column;
                padding: 22px;
            }

            .db-welcome h2 {
                font-size: 20px;
            }

            .db-welcome-profile {
                width: 100%;
            }

            .db-extra-grid,
            .db-info-grid {
                grid-template-columns: 1fr;
            }

            .db-activities-list {
                flex-wrap: nowrap;
                overflow-x: auto;
                padding-bottom: 5px;
            }

            .db-activity-card {
                flex: 0 0 145px;
            }
        }

        @media (max-width: 450px) {
            .dashboard-page {
                padding: 10px;
            }

            .db-stats-grid {
                gap: 9px;
            }

            .db-stat-card {
                padding: 13px;
            }

            .db-stat-value {
                font-size: 22px;
            }

            .db-stat-icon {
                width: 36px;
                height: 36px;
                font-size: 16px;
            }

            .db-panel,
            .db-chart-panel,
            .db-calendar-panel,
            .db-finance-panel,
            .db-inscription-panel {
                padding: 14px;
            }

            .db-chart-content {
                gap: 15px;
            }

            .db-donut {
                width: 140px;
                height: 140px;
            }

            .db-donut::after {
                width: 90px;
                height: 90px;
            }

            .db-inscription-stats {
                gap: 6px;
            }

            .db-inscription-item {
                padding: 11px 5px;
            }

            .db-inscription-number {
                font-size: 19px;
            }

            .db-finance-value {
                font-size: 15px;
            }

            .db-calendar-day {
                min-height: 33px;
            }

            .db-footer {
                align-items: flex-start;
                flex-direction: column;
            }
        }

        @media print {
            .dashboard-page {
                padding: 0;
                color: #000 !important;
                background: #fff !important;
            }

            .db-welcome {
                print-color-adjust: exact;
                -webkit-print-color-adjust: exact;
            }
        }

        /* DEBUT BANDEAU MULTI-THEMES */

        .dashboard-page {
            --welcome-bg: linear-gradient(120deg, #102e59, #174b91, #3265b5);
            --welcome-text: #ffffff;
            --welcome-muted: #d8e6ff;
            --welcome-accent: #c9dcff;
            --welcome-avatar-bg: #ffffff;
            --welcome-avatar-text: #174b91;
        }

        html[data-app-theme="dark"] .dashboard-page {
            --welcome-bg: linear-gradient(120deg, #0f172a, #1e293b, #334155);
            --welcome-text: #f8fafc;
            --welcome-muted: #cbd5e1;
            --welcome-accent: #94a3b8;
            --welcome-avatar-bg: #334155;
            --welcome-avatar-text: #f8fafc;
        }

        html[data-app-theme="ultra-pro"] .dashboard-page {
            --welcome-bg: linear-gradient(120deg, #111827, #29344d 65%, #725b32);
            --welcome-text: #ffffff;
            --welcome-muted: #f5e7ca;
            --welcome-accent: #f5ce78;
            --welcome-avatar-bg: #d6b46a;
            --welcome-avatar-text: #111827;
        }

        html[data-app-theme="emerald"] .dashboard-page {
            --welcome-bg: linear-gradient(120deg, #064e3b, #047857, #16865c);
            --welcome-text: #ffffff;
            --welcome-muted: #d1fae5;
            --welcome-accent: #a7f3d0;
            --welcome-avatar-bg: #d1fae5;
            --welcome-avatar-text: #065f46;
        }

        html[data-app-theme="warm"] .dashboard-page {
            --welcome-bg: linear-gradient(120deg, #74452f, #9a6135, #b87542);
            --welcome-text: #ffffff;
            --welcome-muted: #fff1df;
            --welcome-accent: #fde6b8;
            --welcome-avatar-bg: #fff1df;
            --welcome-avatar-text: #74452f;
        }

        .dashboard-page .db-welcome {
            background: var(--welcome-bg) !important;
            color: var(--welcome-text) !important;
            transition: background .3s ease, color .3s ease;
        }

        .dashboard-page .db-welcome h2,
        .dashboard-page .db-welcome-name {
            color: var(--welcome-text) !important;
        }

        .dashboard-page .db-welcome p {
            color: var(--welcome-muted) !important;
        }

        .dashboard-page .db-welcome-label,
        .dashboard-page .db-welcome-role {
            color: var(--welcome-accent) !important;
        }

        .dashboard-page .db-welcome-profile {
            background: rgba(255, 255, 255, .10) !important;
            border: 1px solid rgba(255, 255, 255, .20) !important;
            color: var(--welcome-text) !important;
        }

        .dashboard-page .db-welcome-avatar {
            background: var(--welcome-avatar-bg) !important;
            color: var(--welcome-avatar-text) !important;
        }

        .dashboard-page .db-welcome::before,
        .dashboard-page .db-welcome::after {
            border-color: rgba(255, 255, 255, .15);
        }

        /* FIN BANDEAU MULTI-THEMES */

    </style>

    <div class="dashboard-page">
        <div class="dashboard-container">

            {{-- EN-TÊTE --}}
            <header class="db-header">
                <div>
                    <div class="db-eyebrow"><span></span> Espace de gestion</div>
                    <h1>Tableau de bord</h1>
                    <p class="db-header-subtitle">Vue générale de votre établissement scolaire.</p>
                </div>

                <div class="db-date-card">
                    <div class="db-date-icon"><i class="bi bi-calendar3"></i></div>
                    <div>
                        <div class="db-date-label">Nous sommes le</div>
                        <div class="db-date-value">{{ $dateAujourdhui }}</div>
                    </div>
                </div>
            </header>



            {{-- ACTIVITÉS PARASCOLAIRES --}}
            @if ($canParascolaires)
                <section class="db-activities-section">
                    <div class="db-activities-box">
                        <div class="db-activities-heading">
                            <div class="db-activities-heading-icon">
                                <i class="bi bi-stars"></i>
                            </div>
                            <div>
                                <h2>Activités parascolaires</h2>
                                <p>Découvrez les activités proposées par l'établissement</p>
                            </div>
                        </div>

                        <div class="db-activities-list">
                            @forelse ($activitesParascolaires as $activite)
                                @php $activityImage = $activite->image_url; @endphp

                                <div class="db-activity-card"
                                    @if ($activityImage) style="background-image:linear-gradient(145deg,rgba(12,29,57,.35),rgba(8,20,42,.55)),url('{{ $activityImage }}');" @endif
                                    title="{{ $activite->nom }}">
                                    <div class="db-activity-content">
                                        @if ($activite->categorie)
                                            <span class="db-activity-category">{{ $activite->categorie }}</span>
                                        @endif
                                        <h3 class="db-activity-name">{{ $activite->nom }}</h3>
                                    </div>
                                </div>
                            @empty
                                <div class="db-activities-empty">
                                    <i class="bi bi-info-circle me-1"></i>
                                    Aucune activité parascolaire active n'est disponible pour le moment.
                                </div>
                            @endforelse
                        </div>
                    </div>
                </section>
            @endif

            {{-- BIENVENUE : TOUJOURS VISIBLE --}}
            <section class="db-welcome">
                <div class="db-welcome-content">
                    <div class="db-welcome-label">Bienvenue sur EduManage</div>
                    <h2>Bonjour, {{ $dashboardName }} !</h2>
                    <p>Gérez votre établissement et consultez les indicateurs essentiels de votre espace de travail.</p>
                </div>

                <div class="db-welcome-profile">
                    <div class="db-welcome-avatar">{{ $dashboardInitials ?: 'EM' }}</div>
                    <div>
                        <div class="db-welcome-name">{{ $dashboardName }}</div>
                        <div class="db-welcome-role">
                            <i class="bi bi-shield-check me-1"></i>
                            {{ ucfirst($dashboardRole) }}
                        </div>
                    </div>
                </div>
            </section>

            {{-- STATISTIQUES GÉNÉRALES --}}
            @if ($hasStatsAccess)
                <section class="db-section">
                    <div class="db-section-heading">
                        <div>
                            <h2 class="db-section-title">Indicateurs de l'établissement</h2>
                            <p class="db-section-description">Effectifs enregistrés dans EduManage.</p>
                        </div>
                        <div class="db-live-label"><span></span> Données enregistrées</div>
                    </div>

                    <div class="db-stats-grid">
                        @if ($canEleves)
                            <div class="db-stat-card">
                                <div class="db-stat-top">
                                    <div class="db-stat-icon db-icon-blue"><i class="bi bi-mortarboard-fill"></i></div>
                                    <div class="db-stat-arrow"><i class="bi bi-people"></i></div>
                                </div>
                                <div class="db-stat-label">Total des élèves</div>
                                <div class="db-stat-value">{{ number_format($totalEleves, 0, ',', ' ') }}</div>
                                <div class="db-stat-footer"><i class="bi bi-check-circle-fill"></i> Élèves enregistrés</div>
                            </div>
                        @endif

                        @if ($canClasses)
                            <div class="db-stat-card">
                                <div class="db-stat-top">
                                    <div class="db-stat-icon db-icon-purple"><i class="bi bi-door-open-fill"></i></div>
                                    <div class="db-stat-arrow"><i class="bi bi-grid"></i></div>
                                </div>
                                <div class="db-stat-label">Classes</div>
                                <div class="db-stat-value">{{ number_format($totalClasses, 0, ',', ' ') }}</div>
                                <div class="db-stat-footer"><i class="bi bi-check-circle-fill"></i> Classes enregistrées
                                </div>
                            </div>
                        @endif

                        @if ($canEnseignants)
                            <div class="db-stat-card">
                                <div class="db-stat-top">
                                    <div class="db-stat-icon db-icon-green"><i class="bi bi-person-workspace"></i></div>
                                    <div class="db-stat-arrow"><i class="bi bi-person-badge"></i></div>
                                </div>
                                <div class="db-stat-label">Enseignants</div>
                                <div class="db-stat-value">{{ number_format($totalEnseignants, 0, ',', ' ') }}</div>
                                <div class="db-stat-footer"><i class="bi bi-check-circle-fill"></i> Enseignants enregistrés
                                </div>
                            </div>
                        @endif

                        @if ($canUtilisateurs)
                            <div class="db-stat-card">
                                <div class="db-stat-top">
                                    <div class="db-stat-icon db-icon-orange"><i class="bi bi-person-gear"></i></div>
                                    <div class="db-stat-arrow"><i class="bi bi-shield-lock"></i></div>
                                </div>
                                <div class="db-stat-label">Comptes utilisateurs</div>
                                <div class="db-stat-value">{{ number_format($totalUsers, 0, ',', ' ') }}</div>
                                <div class="db-stat-footer"><i class="bi bi-check-circle-fill"></i> Comptes enregistrés
                                </div>
                            </div>
                        @endif
                    </div>
                </section>
            @endif

            {{-- APERÇU DES EFFECTIFS --}}
            @if ($hasOverviewAccess)
                <section class="db-section">
                    <div class="db-panel">
                        <div class="db-panel-header">
                            <div>
                                <h3 class="db-panel-title">Aperçu des effectifs</h3>
                                <p class="db-panel-subtitle">Indicateurs calculés à partir des données disponibles.</p>
                            </div>
                            <i class="bi bi-bar-chart-line" style="font-size:20px;color:var(--db-blue);"></i>
                        </div>

                        <div class="db-indicator-list">

                            {{-- Moyenne élèves par classe : élèves + classes --}}
                            @if ($canMoyenneClasse)
                                <div class="db-indicator">
                                    <div class="db-indicator-top">
                                        <div class="db-indicator-name">
                                            <i class="bi bi-people-fill"></i> Moyenne d'élèves par classe
                                        </div>
                                        <div class="db-indicator-value">
                                            {{ number_format($moyenneElevesParClasse, 1, ',', ' ') }}
                                        </div>
                                    </div>
                                    <div class="db-progress">
                                        <div class="db-progress-fill db-progress-blue"
                                            style="width:{{ min(100, $moyenneElevesParClasse > 0 ? ($moyenneElevesParClasse / max(1, $totalEleves)) * 100 : 0) }}%;">
                                        </div>
                                    </div>
                                    <div class="db-indicator-note">
                                        {{ number_format($totalEleves, 0, ',', ' ') }} élèves répartis dans
                                        {{ number_format($totalClasses, 0, ',', ' ') }} classes.
                                    </div>
                                </div>
                            @endif

                            {{-- Enseignants pour 100 élèves : élèves + enseignants --}}
                            @if ($canRatioEnseignants)
                                <div class="db-indicator">
                                    <div class="db-indicator-top">
                                        <div class="db-indicator-name">
                                            <i class="bi bi-person-workspace"></i> Enseignants pour 100 élèves
                                        </div>
                                        <div class="db-indicator-value">
                                            {{ number_format($enseignantsPour100Eleves, 1, ',', ' ') }}
                                        </div>
                                    </div>
                                    <div class="db-progress">
                                        <div class="db-progress-fill db-progress-purple"
                                            style="width:{{ min(100, $enseignantsPour100Eleves * 5) }}%;">
                                        </div>
                                    </div>
                                    <div class="db-indicator-note">
                                        Rapport entre le nombre d'enseignants et le nombre d'élèves.
                                    </div>
                                </div>
                            @endif

                            {{-- Comptes utilisateurs : permission utilisateurs --}}
                            @if ($canUtilisateurs)
                                <div class="db-indicator">
                                    <div class="db-indicator-top">
                                        <div class="db-indicator-name">
                                            <i class="bi bi-person-check-fill"></i> Comptes utilisateurs
                                        </div>
                                        <div class="db-indicator-value">
                                            {{ number_format($totalUsers, 0, ',', ' ') }}
                                        </div>
                                    </div>
                                    <div class="db-progress">
                                        <div class="db-progress-fill db-progress-green"
                                            style="width:{{ $totalUsers > 0 ? 100 : 0 }}%;"></div>
                                    </div>
                                    <div class="db-indicator-note">
                                        Nombre total de comptes présents dans le système.
                                    </div>
                                </div>
                            @endif
                        </div>
                    </div>
                </section>
            @endif

            {{-- ANALYSE DE L'ÉTABLISSEMENT --}}
            @if ($hasAnalysisAccess)
                <section class="db-section">
                    <div class="db-section-heading">
                        <div>
                            <h2 class="db-section-title">Analyse de l'établissement</h2>
                            <p class="db-section-description">
                                Répartition des effectifs, inscriptions et calendrier scolaire.
                            </p>
                        </div>
                    </div>

                    <div class="db-extra-grid">

                        {{-- ÉLÈVES PAR CLASSE --}}
                        @if ($canEleves)
                            <div class="db-chart-panel">
                                <div class="db-panel-header">
                                    <div>
                                        <h3 class="db-panel-title">Élèves par classe</h3>
                                        <p class="db-panel-subtitle">Répartition des élèves enregistrés.</p>
                                    </div>
                                    <i class="bi bi-pie-chart-fill" style="font-size:20px;color:var(--db-blue);"></i>
                                </div>

                                @if ($classeTotal > 0)
                                    <div class="db-chart-content">
                                        <div class="db-donut" style="background:{{ $classeGradient }};">
                                            <div class="db-donut-center">
                                                <div class="db-donut-number">{{ $classeTotal }}</div>
                                                <div class="db-donut-label">Élèves</div>
                                            </div>
                                        </div>

                                        <div class="db-chart-legend">
                                            @foreach ($elevesParClasse as $index => $classe)
                                                <div class="db-legend-item">
                                                    <span class="db-legend-dot"
                                                        style="background:{{ $couleursGraphique[$index % count($couleursGraphique)] }};"></span>
                                                    <span class="db-legend-name">{{ $classe['label'] ?? 'Classe' }}</span>
                                                    <span
                                                        class="db-legend-value">{{ (int) ($classe['total'] ?? 0) }}</span>
                                                </div>
                                            @endforeach
                                        </div>
                                    </div>
                                @else
                                    <div class="db-chart-empty">Aucun élève enregistré pour le moment.</div>
                                @endif
                            </div>

                            {{-- RÉPARTITION PAR SEXE --}}
                            <div class="db-chart-panel">
                                <div class="db-panel-header">
                                    <div>
                                        <h3 class="db-panel-title">Répartition par sexe</h3>
                                        <p class="db-panel-subtitle">Selon les informations enregistrées.</p>
                                    </div>
                                    <i class="bi bi-gender-ambiguous" style="font-size:21px;color:var(--db-blue);"></i>
                                </div>

                                @if ($sexeTotal > 0)
                                    <div class="db-chart-content">
                                        <div class="db-donut" style="background:{{ $sexeGradient }};">
                                            <div class="db-donut-center">
                                                <div class="db-donut-number">{{ $sexeTotal }}</div>
                                                <div class="db-donut-label">Élèves</div>
                                            </div>
                                        </div>

                                        <div class="db-chart-legend">
                                            @foreach ($elevesParSexe as $sexe => $nombre)
                                                <div class="db-legend-item">
                                                    <span class="db-legend-dot"
                                                        style="background:{{ $couleursSexe[$sexe] ?? '#a5afbd' }};"></span>
                                                    <span class="db-legend-name">{{ $sexe }}</span>
                                                    <span class="db-legend-value">{{ $nombre }}</span>
                                                </div>
                                            @endforeach
                                        </div>
                                    </div>
                                @else
                                    <div class="db-chart-empty">Aucune information sur le sexe des élèves.</div>
                                @endif
                            </div>
                        @endif

                        {{-- CALENDRIER --}}
                        @if ($canCalendrier)
                            <div class="db-calendar-panel">
                                <div class="db-panel-header">
                                    <div>
                                        <h3 class="db-panel-title">Calendrier</h3>
                                        <p class="db-panel-subtitle">Consultez le calendrier mensuel.</p>
                                    </div>
                                    <i class="bi bi-calendar-month" style="font-size:21px;color:var(--db-blue);"></i>
                                </div>

                                <div class="db-calendar-toolbar">
                                    <div class="db-calendar-month" id="db-calendar-month"></div>
                                    <div class="db-calendar-actions">
                                        <button type="button" class="db-calendar-button" id="db-calendar-prev"
                                            aria-label="Mois précédent">
                                            <i class="bi bi-chevron-left"></i>
                                        </button>
                                        <button type="button" class="db-calendar-button" id="db-calendar-today"
                                            aria-label="Mois actuel">
                                            <i class="bi bi-calendar-check"></i>
                                        </button>
                                        <button type="button" class="db-calendar-button" id="db-calendar-next"
                                            aria-label="Mois suivant">
                                            <i class="bi bi-chevron-right"></i>
                                        </button>
                                    </div>
                                </div>

                                <div class="db-calendar-grid">
                                    <div class="db-calendar-weekday">Lun</div>
                                    <div class="db-calendar-weekday">Mar</div>
                                    <div class="db-calendar-weekday">Mer</div>
                                    <div class="db-calendar-weekday">Jeu</div>
                                    <div class="db-calendar-weekday">Ven</div>
                                    <div class="db-calendar-weekday">Sam</div>
                                    <div class="db-calendar-weekday">Dim</div>
                                </div>

                                <div class="db-calendar-grid" id="db-calendar-days"></div>

                                <div class="db-calendar-legend">
                                    <span><i style="background:#2864dc;"></i> Aujourd'hui</span>
                                    <span><i style="background:#e9b949;"></i> Début / fin d'année scolaire</span>
                                </div>

                                <div class="db-calendar-note">
                                    @if ($anneeScolaireActive)
                                        <strong>{{ $anneeScolaireActive->nom }}</strong><br>
                                        Année scolaire active :
                                        {{ $anneeScolaireActive->date_debut?->format('d/m/Y') ?? 'Date non définie' }}
                                        au
                                        {{ $anneeScolaireActive->date_fin?->format('d/m/Y') ?? 'Date non définie' }}.
                                    @else
                                        Aucune année scolaire active n'est actuellement définie.
                                    @endif
                                </div>
                            </div>
                        @endif

                        {{-- SUIVI DES INSCRIPTIONS --}}
                        @if ($canInscriptions)
                            <div class="db-inscription-panel">
                                <div class="db-panel-header">
                                    <div>
                                        <h3 class="db-panel-title">Suivi des inscriptions</h3>
                                        <p class="db-panel-subtitle">
                                            {{ $anneeScolaireActive ? $anneeScolaireActive->nom : 'Toutes les années scolaires' }}
                                        </p>
                                    </div>
                                    <i class="bi bi-clipboard-check" style="font-size:21px;color:var(--db-blue);"></i>
                                </div>

                                <div class="db-inscription-stats">
                                    <div class="db-inscription-item">
                                        <div class="db-inscription-number">{{ $inscriptionsEnAttente }}</div>
                                        <div class="db-inscription-label">
                                            <span class="db-status-dot db-status-orange"></span> En attente
                                        </div>
                                    </div>

                                    <div class="db-inscription-item">
                                        <div class="db-inscription-number">{{ $inscriptionsValidees }}</div>
                                        <div class="db-inscription-label">
                                            <span class="db-status-dot db-status-green"></span> Validées
                                        </div>
                                    </div>

                                    <div class="db-inscription-item">
                                        <div class="db-inscription-number">{{ $inscriptionsAnnulees }}</div>
                                        <div class="db-inscription-label">
                                            <span class="db-status-dot db-status-red"></span> Annulées
                                        </div>
                                    </div>
                                </div>

                                <div class="db-calendar-note">
                                    <strong>{{ $totalInscriptions }}</strong> inscription(s) au total.<br>
                                    Les chiffres correspondent aux inscriptions de l'année scolaire active lorsqu'elle est
                                    définie.
                                </div>
                            </div>
                        @endif
                    </div>
                </section>
            @endif

            {{-- SITUATION FINANCIÈRE --}}
            @if ($canFinances)
                <section class="db-section">
                    <div class="db-finance-panel">
                        <div class="db-panel-header">
                            <div>
                                <h3 class="db-panel-title">Situation financière</h3>
                                <p class="db-panel-subtitle">Encaissements issus des paiements validés.</p>
                            </div>
                            <i class="bi bi-cash-stack" style="font-size:22px;color:var(--db-blue);"></i>
                        </div>

                        <div class="db-finance-summary">
                            <div class="db-finance-box">
                                <div class="db-finance-label">Total encaissé</div>
                                <div class="db-finance-value">{{ number_format($totalEncaisse, 0, ',', ' ') }} Ar</div>
                                <div class="db-finance-unit">
                                    {{ number_format($totalPaiementsValides, 0, ',', ' ') }} paiement(s) validé(s)
                                </div>
                            </div>

                            <div class="db-finance-box">
                                <div class="db-finance-label">Encaissements de ce mois</div>
                                <div class="db-finance-value">{{ number_format($encaissementMois, 0, ',', ' ') }} Ar</div>
                                <div class="db-finance-unit">
                                    {{ number_format($nombrePaiementsMois, 0, ',', ' ') }} paiement(s) validé(s) ce mois
                                </div>
                            </div>
                        </div>

                        <div class="db-panel-header" style="margin-bottom:10px;">
                            <div>
                                <h3 class="db-panel-title">Évolution des encaissements</h3>
                                <p class="db-panel-subtitle">Les six derniers mois.</p>
                            </div>
                        </div>

                        @if ($encaissementsParMois->isNotEmpty())
                            <div class="db-bars">
                                @foreach ($encaissementsParMois as $mois)
                                    @php
                                        $montantMois = (float) ($mois['montant'] ?? 0);
                                        $hauteurBarre =
                                            $montantMois > 0 ? max(4, ($montantMois / $maxEncaissement) * 100) : 2;
                                    @endphp

                                    <div class="db-bar-column">
                                        <div class="db-bar-value">
                                            {{ $montantMois > 0 ? number_format($montantMois, 0, ',', ' ') : '0' }}
                                        </div>
                                        <div class="db-bar" style="height:{{ $hauteurBarre }}%;"
                                            title="{{ $mois['label'] ?? '' }} : {{ number_format($montantMois, 0, ',', ' ') }} Ar">
                                        </div>
                                        <div class="db-bar-month">{{ $mois['label'] ?? '' }}</div>
                                    </div>
                                @endforeach
                            </div>
                        @else
                            <div class="db-chart-empty">
                                Aucune donnée d'encaissement disponible pour cette période.
                            </div>
                        @endif
                    </div>
                </section>
            @endif

            {{-- INFORMATIONS COMPLÉMENTAIRES : TOUJOURS VISIBLES --}}
            <section class="db-info-grid">
                <div class="db-info-card">
                    <div class="db-info-icon"><i class="bi bi-clock-history"></i></div>
                    <div>
                        <div class="db-info-title">Heure de consultation</div>
                        <div class="db-info-value" id="dashboard-clock">{{ $heureActuelle }}</div>
                    </div>
                </div>

                <div class="db-info-card">
                    <div class="db-info-icon"><i class="bi bi-shield-check"></i></div>
                    <div>
                        <div class="db-info-title">Espace de travail</div>
                        <div class="db-info-value">EduManage</div>
                    </div>
                </div>
            </section>

            {{-- FOOTER --}}
            <footer class="db-footer">
                <div>
                    <span class="db-footer-brand">Edu<span>Manage</span></span>
                    <span> · Système de gestion scolaire</span>
                </div>
                <div>Tableau de bord · {{ now()->format('Y') }}</div>
            </footer>

        </div>
    </div>

    {{-- HORLOGE ET CALENDRIER --}}
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            /* HORLOGE */
            const clock = document.getElementById('dashboard-clock');

            function updateClock() {
                if (!clock) return;

                clock.textContent = new Intl.DateTimeFormat('fr-FR', {
                    hour: '2-digit',
                    minute: '2-digit',
                    second: '2-digit'
                }).format(new Date());
            }

            updateClock();

            if (clock) {
                setInterval(updateClock, 1000);
            }

            /* CALENDRIER */
            const monthElement = document.getElementById('db-calendar-month');
            const daysElement = document.getElementById('db-calendar-days');

            // Aucun calendrier n'est présent si le compte n'a pas la permission.
            if (!monthElement || !daysElement) return;

            const today = new Date();
            today.setHours(0, 0, 0, 0);

            let displayedMonth = new Date(today.getFullYear(), today.getMonth(), 1);

            const schoolStartValue = @json($dateDebutAnnee);
            const schoolEndValue = @json($dateFinAnnee);

            function parseDate(value) {
                if (!value) return null;

                const parts = String(value).split('-').map(Number);

                if (parts.length !== 3 || parts.some(Number.isNaN)) {
                    return null;
                }

                return new Date(parts[0], parts[1] - 1, parts[2]);
            }

            const schoolStart = parseDate(schoolStartValue);
            const schoolEnd = parseDate(schoolEndValue);

            function sameDay(date1, date2) {
                return date1 && date2 &&
                    date1.getFullYear() === date2.getFullYear() &&
                    date1.getMonth() === date2.getMonth() &&
                    date1.getDate() === date2.getDate();
            }

            function renderCalendar() {
                const year = displayedMonth.getFullYear();
                const month = displayedMonth.getMonth();

                monthElement.textContent = new Intl.DateTimeFormat('fr-FR', {
                    month: 'long',
                    year: 'numeric'
                }).format(displayedMonth);

                daysElement.innerHTML = '';

                const firstDay = new Date(year, month, 1);
                const lastDay = new Date(year, month + 1, 0);
                const offset = (firstDay.getDay() + 6) % 7;
                const totalCells = Math.ceil((offset + lastDay.getDate()) / 7) * 7;

                for (let index = 0; index < totalCells; index++) {
                    const date = new Date(year, month, index - offset + 1);
                    const day = document.createElement('div');

                    day.className = 'db-calendar-day';
                    day.textContent = date.getDate();

                    if (date.getMonth() !== month) {
                        day.classList.add('is-outside');
                    }

                    if (sameDay(date, today)) {
                        day.classList.add('is-today');
                        day.title = "Aujourd'hui";
                    }

                    if (sameDay(date, schoolStart)) {
                        day.classList.add('is-school-start');
                        day.title = "Début de l'année scolaire";
                    }

                    if (sameDay(date, schoolEnd)) {
                        day.classList.add('is-school-end');
                        day.title = "Fin de l'année scolaire";
                    }

                    daysElement.appendChild(day);
                }
            }

            document.getElementById('db-calendar-prev')
                ?.addEventListener('click', function() {
                    displayedMonth.setMonth(displayedMonth.getMonth() - 1);
                    renderCalendar();
                });

            document.getElementById('db-calendar-next')
                ?.addEventListener('click', function() {
                    displayedMonth.setMonth(displayedMonth.getMonth() + 1);
                    renderCalendar();
                });

            document.getElementById('db-calendar-today')
                ?.addEventListener('click', function() {
                    displayedMonth = new Date(today.getFullYear(), today.getMonth(), 1);
                    renderCalendar();
                });

            renderCalendar();
        });
    </script>
@endsection
