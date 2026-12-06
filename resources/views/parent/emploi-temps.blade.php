@extends('layouts.app')

@section('content')

    <div class="parent-emploi-page">

        {{-- EN-TÊTE --}}
        <div class="emploi-hero">
            <div>
                <span class="emploi-eyebrow">ESPACE PARENT</span>
                <h2>
                    <i class="bi bi-calendar-week"></i>
                    Emploi du temps
                </h2>
                <p>Consultez les horaires scolaires de vos enfants.</p>
            </div>

            <a href="{{ route('parent.dashboard') }}" class="emploi-back">
                <i class="bi bi-arrow-left"></i>
                Retour au tableau de bord
            </a>
        </div>

        @php
            $couleurs = [
                'Lundi' => '#2563eb',
                'Mardi' => '#7c3aed',
                'Mercredi' => '#0891b2',
                'Jeudi' => '#059669',
                'Vendredi' => '#d97706',
                'Samedi' => '#db2777',
            ];
        @endphp

        @forelse($eleves as $eleve)
            @php
                $photo = $eleve->photo
                    ? (str_starts_with($eleve->photo, 'http')
                        ? $eleve->photo
                        : asset('storage/' . $eleve->photo))
                    : 'https://ui-avatars.com/api/?name=' .
                        urlencode($eleve->nom . ' ' . $eleve->prenom) .
                        '&background=1e3a8a&color=ffffff&size=160';

                $emplois = $eleve->classe?->emploisTemps ?? collect();
            @endphp

            <section class="emploi-eleve-card">

                {{-- IDENTITÉ DE L'ÉLÈVE --}}
                <div class="eleve-card-header">

                    <div class="eleve-identity">
                        <img src="{{ $photo }}" alt="Photo de {{ $eleve->prenom }} {{ $eleve->nom }}"
                            class="eleve-photo"
                            onerror="this.onerror=null;this.src='https://ui-avatars.com/api/?name=Eleve&background=1e3a8a&color=ffffff&size=160';">

                        <div>
                            <span class="eleve-label">EMPLOI DU TEMPS DE</span>
                            <h3>{{ $eleve->prenom }} {{ $eleve->nom }}</h3>

                            <div class="eleve-meta">
                                <span>
                                    <i class="bi bi-person-vcard"></i>
                                    {{ $eleve->matricule ?? 'Non renseigné' }}
                                </span>
                                <span>
                                    <i class="bi bi-mortarboard-fill"></i>
                                    {{ $eleve->classe->nom ?? 'Non renseignée' }}
                                </span>
                            </div>
                        </div>
                    </div>

                    <div class="emploi-count">
                        <i class="bi bi-calendar-check"></i>
                        <div>
                            <strong>{{ $emplois->count() }}</strong>
                            <span>Emploi(s) publié(s)</span>
                        </div>
                    </div>

                </div>

                {{-- EMPLOIS DE LA CLASSE --}}
                <div class="eleve-card-body">

                    @forelse($emplois as $emploi)
                        <div class="emploi-publication">

                            <div class="publication-header">
                                <div>
                                    <span class="publication-label">PLANNING SCOLAIRE</span>
                                    <h4>
                                        <i class="bi bi-calendar3"></i>
                                        {{ $emploi->titre ?: 'Emploi du temps de la classe' }}
                                    </h4>
                                    <p>
                                        <i class="bi bi-mortarboard"></i>
                                        Année scolaire :
                                        {{ $emploi->anneeScolaire->nom ?? 'Non renseignée' }}
                                    </p>
                                </div>

                                <span class="publication-status">
                                    <i class="bi bi-check-circle-fill"></i>
                                    Publié
                                </span>
                            </div>

                            @if ($emploi->creneaux->isNotEmpty())
                                <div class="table-responsive emploi-table-wrapper">
                                    <table class="emploi-table">

                                        <thead>
                                            <tr>
                                                <th>Jour</th>
                                                <th>Horaires</th>
                                                <th>Matière</th>
                                                <th>Enseignant</th>
                                                <th>Salle</th>
                                            </tr>
                                        </thead>

                                        <tbody>

                                            @foreach ($jours as $jour)
                                                @php
                                                    $creneauxJour = $emploi->creneaux
                                                        ->where('jour', $jour)
                                                        ->sortBy('heure_debut');
                                                @endphp

                                                @if ($creneauxJour->isNotEmpty())
                                                    @foreach ($creneauxJour as $creneau)
                                                        <tr>

                                                            @if ($loop->first)
                                                                <th rowspan="{{ $creneauxJour->count() }}"
                                                                    class="jour-cell"
                                                                    style="--jour-color: {{ $couleurs[$jour] ?? '#2563eb' }}">
                                                                    <span>{{ $jour }}</span>
                                                                </th>
                                                            @endif

                                                            <td>
                                                                <span class="horaire-badge">
                                                                    <i class="bi bi-clock"></i>
                                                                    {{ \Illuminate\Support\Str::substr($creneau->heure_debut, 0, 5) }}
                                                                    -
                                                                    {{ \Illuminate\Support\Str::substr($creneau->heure_fin, 0, 5) }}
                                                                </span>
                                                            </td>

                                                            <td>
                                                                <strong class="matiere-name">
                                                                    {{ $creneau->matiere->nom ?? 'Matière non renseignée' }}
                                                                </strong>
                                                            </td>

                                                            <td>
                                                                <span class="enseignant-name">
                                                                    <i class="bi bi-person"></i>
                                                                    {{ $creneau->enseignant->nom ?? 'Non renseigné' }}
                                                                </span>
                                                            </td>

                                                            <td>
                                                                <span class="salle-badge">
                                                                    <i class="bi bi-door-open"></i>
                                                                    {{ $creneau->salle->nom ?? 'Non renseignée' }}
                                                                </span>
                                                            </td>

                                                        </tr>
                                                    @endforeach
                                                @endif
                                            @endforeach

                                        </tbody>
                                    </table>
                                </div>
                            @else
                                <div class="emploi-empty">
                                    <i class="bi bi-calendar-x"></i>
                                    <div>
                                        <strong>Aucun créneau enregistré</strong>
                                        <p>Aucun horaire n'est disponible pour cet emploi du temps.</p>
                                    </div>
                                </div>
                            @endif

                        </div>

                    @empty

                        <div class="emploi-empty emploi-empty-large">
                            <i class="bi bi-calendar-x"></i>
                            <div>
                                <strong>Aucun emploi du temps publié</strong>
                                <p>
                                    L'administration n'a pas encore publié
                                    l'emploi du temps de cette classe.
                                </p>
                            </div>
                        </div>
                    @endforelse

                </div>

            </section>

        @empty

            <div class="emploi-no-child">
                <div class="empty-icon">
                    <i class="bi bi-people"></i>
                </div>
                <h3>Aucun enfant associé</h3>
                <p>Aucun élève n'est actuellement lié à votre compte parent.</p>
            </div>
        @endforelse

    </div>

    <style>
        /* =========================================
       EMPLOI DU TEMPS - PARENT
    ========================================= */

        .parent-emploi-page {
            --emploi-primary: #2563eb;
            --emploi-navy: #10213f;
            --emploi-gold: #f2cc70;
            --emploi-bg: #f3f6fc;
            --emploi-card: #ffffff;
            --emploi-text: #1e293b;
            --emploi-muted: #64748b;
            --emploi-border: #e5eaf2;

            padding: 8px 4px 30px;
            color: var(--emploi-text);
        }

        /* En-tête */

        .emploi-hero {
            display: flex;
            justify-content: space-between;
            align-items: center;
            flex-wrap: wrap;
            gap: 18px;
            margin-bottom: 22px;
            padding: 22px 26px;
            border-radius: 18px;
            color: white;
            background: linear-gradient(120deg, #0b1933, #173d73, #2563eb);
            box-shadow: 0 8px 22px rgba(15, 35, 70, .15);
        }

        .emploi-eyebrow {
            display: inline-block;
            margin-bottom: 6px;
            color: var(--emploi-gold);
            font-size: 10px;
            font-weight: 800;
            letter-spacing: 1.8px;
        }

        .emploi-hero h2 {
            margin: 0;
            color: #fff;
            font-size: 23px;
            font-weight: 800;
        }

        .emploi-hero h2 i {
            margin-right: 8px;
            color: var(--emploi-gold);
        }

        .emploi-hero p {
            margin: 6px 0 0;
            color: #d8e5fa;
            font-size: 12px;
        }

        .emploi-back {
            display: inline-flex;
            align-items: center;
            gap: 8px;
            padding: 10px 14px;
            border: 1px solid rgba(255, 255, 255, .35);
            border-radius: 10px;
            color: #fff;
            background: rgba(255, 255, 255, .1);
            font-size: 11px;
            font-weight: 700;
            text-decoration: none;
            transition: .2s ease;
        }

        .emploi-back:hover {
            color: #fff;
            background: rgba(255, 255, 255, .2);
            transform: translateY(-2px);
        }

        /* Carte élève */

        .emploi-eleve-card {
            margin-bottom: 20px;
            overflow: hidden;
            border: 1px solid var(--emploi-border);
            border-radius: 16px;
            background: var(--emploi-card);
            box-shadow: 0 4px 15px rgba(15, 35, 70, .07);
        }

        .eleve-card-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            flex-wrap: wrap;
            gap: 15px;
            padding: 16px 19px;
            background: var(--emploi-bg);
            border-bottom: 1px solid var(--emploi-border);
        }

        .eleve-identity {
            display: flex;
            align-items: center;
            gap: 13px;
            min-width: 0;
        }

        .eleve-photo {
            width: 62px;
            height: 62px;
            flex: 0 0 62px;
            object-fit: cover;
            border: 3px solid #dce8ff;
            border-radius: 12px;
        }

        .eleve-label {
            display: block;
            margin-bottom: 4px;
            color: var(--emploi-muted);
            font-size: 9px;
            font-weight: 800;
            letter-spacing: 1px;
        }

        .eleve-identity h3 {
            margin: 0 0 6px;
            color: var(--emploi-text);
            font-size: 16px;
            font-weight: 800;
        }

        .eleve-meta {
            display: flex;
            flex-wrap: wrap;
            gap: 6px 14px;
            color: var(--emploi-muted);
            font-size: 10px;
        }

        .eleve-meta i {
            margin-right: 3px;
            color: var(--emploi-primary);
        }

        .emploi-count {
            display: flex;
            align-items: center;
            gap: 10px;
            padding: 9px 13px;
            border: 1px solid var(--emploi-border);
            border-radius: 11px;
            background: var(--emploi-card);
        }

        .emploi-count>i {
            color: var(--emploi-primary);
            font-size: 23px;
        }

        .emploi-count div {
            display: flex;
            flex-direction: column;
        }

        .emploi-count strong {
            color: var(--emploi-text);
            font-size: 18px;
            line-height: 1.1;
        }

        .emploi-count span {
            margin-top: 3px;
            color: var(--emploi-muted);
            font-size: 9px;
        }

        /* Corps */

        .eleve-card-body {
            padding: 17px;
        }

        /* Publication */

        .emploi-publication+.emploi-publication {
            margin-top: 22px;
            padding-top: 20px;
            border-top: 1px dashed var(--emploi-border);
        }

        .publication-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            flex-wrap: wrap;
            gap: 12px;
            margin-bottom: 13px;
        }

        .publication-label {
            display: block;
            margin-bottom: 5px;
            color: var(--emploi-primary);
            font-size: 9px;
            font-weight: 800;
            letter-spacing: 1px;
        }

        .publication-header h4 {
            margin: 0;
            color: var(--emploi-text);
            font-size: 14px;
            font-weight: 800;
        }

        .publication-header h4 i {
            margin-right: 5px;
            color: var(--emploi-primary);
        }

        .publication-header p {
            margin: 5px 0 0;
            color: var(--emploi-muted);
            font-size: 10px;
        }

        .publication-status {
            display: inline-flex;
            align-items: center;
            gap: 5px;
            padding: 6px 10px;
            border: 1px solid #bbf7d0;
            border-radius: 20px;
            color: #15803d;
            background: #f0fdf4;
            font-size: 10px;
            font-weight: 800;
        }

        /* Tableau */

        .emploi-table-wrapper {
            overflow-x: auto;
            border: 1px solid var(--emploi-border);
            border-radius: 10px;
        }

        .emploi-table {
            width: 100%;
            min-width: 690px;
            margin: 0;
            border-collapse: separate;
            border-spacing: 0;
            color: var(--emploi-text);
            font-size: 11px;
        }

        .emploi-table thead th {
            padding: 11px 12px;
            border-bottom: 1px solid var(--emploi-border);
            background: var(--emploi-bg);
            color: var(--emploi-muted);
            font-size: 9px;
            font-weight: 800;
            text-align: left;
            text-transform: uppercase;
            letter-spacing: .5px;
            white-space: nowrap;
        }

        .emploi-table tbody td,
        .emploi-table tbody th {
            padding: 10px 12px;
            border-bottom: 1px solid var(--emploi-border);
            background: var(--emploi-card);
            vertical-align: middle;
        }

        .emploi-table tbody tr:last-child td,
        .emploi-table tbody tr:last-child th {
            border-bottom: 0;
        }

        .emploi-table tbody tr:hover td {
            background: var(--emploi-bg);
        }

        .jour-cell {
            width: 105px;
            min-width: 105px;
            border-left: 4px solid var(--jour-color) !important;
            color: var(--jour-color) !important;
            background: var(--emploi-bg) !important;
            font-size: 11px;
            font-weight: 800;
            vertical-align: middle !important;
        }

        .horaire-badge {
            display: inline-flex;
            align-items: center;
            gap: 5px;
            padding: 5px 7px;
            border: 1px solid var(--emploi-border);
            border-radius: 6px;
            color: var(--emploi-primary);
            background: var(--emploi-bg);
            font-size: 10px;
            font-weight: 800;
            white-space: nowrap;
        }

        .matiere-name {
            color: var(--emploi-text);
            font-size: 11px;
        }

        .enseignant-name {
            color: var(--emploi-muted);
            font-size: 10px;
        }

        .enseignant-name i {
            margin-right: 3px;
            color: var(--emploi-primary);
        }

        .salle-badge {
            display: inline-flex;
            align-items: center;
            gap: 5px;
            padding: 5px 7px;
            border-radius: 6px;
            color: var(--emploi-muted);
            background: var(--emploi-bg);
            font-size: 10px;
            white-space: nowrap;
        }

        /* Messages vides */

        .emploi-empty {
            display: flex;
            align-items: center;
            gap: 13px;
            padding: 15px;
            border: 1px dashed var(--emploi-border);
            border-radius: 10px;
            background: var(--emploi-bg);
        }

        .emploi-empty>i {
            color: var(--emploi-primary);
            font-size: 25px;
        }

        .emploi-empty strong {
            display: block;
            margin-bottom: 3px;
            color: var(--emploi-text);
            font-size: 12px;
        }

        .emploi-empty p {
            margin: 0;
            color: var(--emploi-muted);
            font-size: 10px;
        }

        .emploi-empty-large {
            justify-content: center;
            padding: 25px;
        }

        .emploi-no-child {
            padding: 50px 20px;
            border: 1px dashed var(--emploi-border);
            border-radius: 16px;
            background: var(--emploi-card);
            text-align: center;
        }

        .emploi-no-child .empty-icon {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            width: 65px;
            height: 65px;
            margin-bottom: 13px;
            border-radius: 50%;
            color: var(--emploi-primary);
            background: var(--emploi-bg);
            font-size: 27px;
        }

        .emploi-no-child h3 {
            color: var(--emploi-text);
            font-size: 17px;
            font-weight: 800;
        }

        .emploi-no-child p {
            margin: 0;
            color: var(--emploi-muted);
            font-size: 12px;
        }

        /* =========================================
       RESPONSIVE
    ========================================= */

        @media (max-width: 700px) {
            .emploi-hero {
                align-items: flex-start;
                padding: 17px;
            }

            .emploi-hero h2 {
                font-size: 19px;
            }

            .eleve-card-header {
                padding: 13px;
            }

            .eleve-card-body {
                padding: 12px;
            }

            .eleve-photo {
                width: 54px;
                height: 54px;
                flex-basis: 54px;
            }

            .eleve-identity h3 {
                font-size: 14px;
            }

            .publication-header h4 {
                font-size: 12px;
            }

            .emploi-count {
                margin-left: 67px;
            }
        }

        @media (max-width: 430px) {
            .emploi-back {
                width: 100%;
                justify-content: center;
            }

            .eleve-meta {
                flex-direction: column;
                gap: 4px;
            }

            .emploi-count {
                margin-left: 0;
            }
        }

        /* =========================================
       THEME SOMBRE
    ========================================= */

        html[data-app-theme="dark"] .parent-emploi-page {
            --emploi-bg: #172338;
            --emploi-card: #111c2e;
            --emploi-text: #e5edf8;
            --emploi-muted: #a7b5c9;
            --emploi-border: #2a3a52;
            --emploi-navy: #dce8fa;
        }

        html[data-app-theme="dark"] .emploi-table tbody td,
        html[data-app-theme="dark"] .emploi-table tbody th {
            background: #111c2e;
        }

        html[data-app-theme="dark"] .emploi-table tbody tr:hover td {
            background: #1b2a40;
        }

        html[data-app-theme="dark"] .publication-status {
            color: #86efac;
            background: #123425;
            border-color: #245c3d;
        }

        html[data-app-theme="dark"] .emploi-empty {
            background: #172338;
        }

        html[data-app-theme="dark"] .eleve-photo {
            border-color: #334761;
        }

        /* =========================================
       THEME ULTRA PRO
    ========================================= */

        html[data-app-theme="ultra-pro"] .parent-emploi-page {
            --emploi-primary: #60a5fa;
            --emploi-bg: #17243a;
            --emploi-card: #101d32;
            --emploi-text: #eaf1fb;
            --emploi-muted: #a6b8d0;
            --emploi-border: #30435e;
        }

        html[data-app-theme="ultra-pro"] .emploi-table tbody td,
        html[data-app-theme="ultra-pro"] .emploi-table tbody th {
            background: #101d32;
        }

        html[data-app-theme="ultra-pro"] .emploi-table tbody tr:hover td {
            background: #1a2b43;
        }

        html[data-app-theme="ultra-pro"] .publication-status {
            color: #86efac;
            background: #123425;
            border-color: #245c3d;
        }

        /* =========================================
       THEME ÉMERAUDE
    ========================================= */

        html[data-app-theme="emerald"] .parent-emploi-page {
            --emploi-primary: #059669;
            --emploi-navy: #064e3b;
        }

        html[data-app-theme="emerald"] .emploi-hero {
            background: linear-gradient(120deg, #064e3b, #047857, #10b981);
        }

        html[data-app-theme="emerald"] .emploi-hero h2 i,
        html[data-app-theme="emerald"] .emploi-eyebrow {
            color: #a7f3d0;
        }

        /* =========================================
       THEME CRÈME PRESTIGE
    ========================================= */

        html[data-app-theme="warm"] .parent-emploi-page {
            --emploi-primary: #a87932;
            --emploi-navy: #594126;
            --emploi-bg: #faf5eb;
            --emploi-card: #fffdf8;
            --emploi-text: #493a29;
            --emploi-muted: #8b7961;
            --emploi-border: #eadfc9;
        }

        html[data-app-theme="warm"] .emploi-hero {
            background: linear-gradient(120deg, #49351f, #76552e, #a87932);
        }

        html[data-app-theme="warm"] .emploi-hero h2 i,
        html[data-app-theme="warm"] .emploi-eyebrow {
            color: #f5d99e;
        }

        html[data-app-theme="warm"] .publication-status {
            color: #477b4c;
            background: #edf6e9;
            border-color: #cde4c6;
        }
    </style>

@endsection
