@extends('layouts.app')

@section('content')
    <div class="eleve-emprunts-page">
        <div class="container-fluid py-4">

            {{-- EN-TÊTE --}}
            <div class="emprunts-hero mb-4">
                <div class="emprunts-hero-content">
                    <div class="emprunts-hero-icon">
                        <i class="bi bi-journal-arrow-up"></i>
                    </div>

                    <div>
                        <span class="emprunts-eyebrow">ESPACE ÉLÈVE · BIBLIOTHÈQUE</span>
                        <h2>Mes emprunts</h2>
                        <p>Consultez l'historique et le suivi de vos emprunts de livres.</p>
                    </div>
                </div>

                <div class="emprunts-hero-decoration">
                    <i class="bi bi-book-half"></i>
                </div>

                <a href="{{ route('eleve.bibliotheque') }}" class="emprunts-back-link">
                    <i class="bi bi-arrow-left"></i>
                    Retour au catalogue
                </a>
            </div>

            {{-- IDENTITÉ ÉLÈVE --}}
            <div class="emprunts-student-card mb-4">
                <div class="emprunts-student-icon">
                    <i class="bi bi-person-badge"></i>
                </div>

                <div class="emprunts-student-info">
                    <span class="emprunts-info-label">DOSSIER ÉLÈVE</span>
                    <h5>{{ $eleve->prenom }} {{ $eleve->nom }}</h5>
                    <p>
                        <i class="bi bi-card-text me-1"></i>
                        Matricule :
                        <strong>{{ $eleve->matricule ?? 'Non renseigné' }}</strong>
                    </p>
                </div>

                <div class="emprunts-student-decoration">
                    <i class="bi bi-shield-check"></i>
                    <span>Compte élève</span>
                </div>
            </div>

            {{-- HISTORIQUE --}}
            <div class="emprunts-section-heading mb-3">
                <div>
                    <span class="emprunts-eyebrow-small">SUIVI DOCUMENTAIRE</span>
                    <h4>Historique de mes emprunts</h4>
                    <p>Retrouvez les informations relatives à chaque livre emprunté.</p>
                </div>

                <div class="emprunts-section-icon">
                    <i class="bi bi-clock-history"></i>
                </div>
            </div>

            <div class="emprunts-table-card">
                <div class="emprunts-table-header">
                    <div class="emprunts-table-header-icon">
                        <i class="bi bi-list-ul"></i>
                    </div>
                    <div>
                        <h5>Liste des emprunts</h5>
                        <p>Dates, retours et état de vos emprunts</p>
                    </div>
                </div>

                <div class="table-responsive">
                    <table class="table table-hover align-middle mb-0 emprunts-table">
                        <thead>
                            <tr>
                                <th class="ps-4">Livre</th>
                                <th>Date d'emprunt</th>
                                <th>Retour prévu</th>
                                <th>Retour effectif</th>
                                <th>Statut</th>
                            </tr>
                        </thead>

                        <tbody>
                            @forelse($emprunts as $emprunt)
                                <tr>
                                    <td class="ps-4">
                                        <div class="emprunts-book-cell">
                                            <div class="emprunts-book-icon">
                                                <i class="bi bi-book-half"></i>
                                            </div>

                                            <div class="emprunts-book-info">
                                                <strong>
                                                    {{ $emprunt->livre->titre ?? 'Livre indisponible' }}
                                                </strong>

                                                <small>
                                                    {{ $emprunt->livre->auteur ?? '' }}
                                                </small>
                                            </div>
                                        </div>
                                    </td>

                                    <td>
                                        <div class="emprunts-date">
                                            <i class="bi bi-calendar3"></i>
                                            {{ \Carbon\Carbon::parse($emprunt->date_emprunt)->format('d/m/Y') }}
                                        </div>
                                    </td>

                                    <td>
                                        <div class="emprunts-date">
                                            <i class="bi bi-calendar-check"></i>
                                            {{ \Carbon\Carbon::parse($emprunt->date_retour_prevue)->format('d/m/Y') }}
                                        </div>
                                    </td>

                                    <td>
                                        @if ($emprunt->date_retour)
                                            <div class="emprunts-date">
                                                <i class="bi bi-check-circle"></i>
                                                {{ \Carbon\Carbon::parse($emprunt->date_retour)->format('d/m/Y') }}
                                            </div>
                                        @else
                                            <span class="emprunts-no-date">Non retourné</span>
                                        @endif
                                    </td>

                                    <td>
                                        @if ($emprunt->statut === 'retourne')
                                            <span class="emprunts-status status-returned">
                                                <i class="bi bi-check-circle-fill"></i>
                                                Retourné
                                            </span>
                                        @elseif($emprunt->estEnRetard())
                                            <span class="emprunts-status status-late">
                                                <i class="bi bi-exclamation-circle-fill"></i>
                                                En retard
                                            </span>
                                        @elseif($emprunt->date_retour_prevue && $emprunt->date_retour_prevue->isToday())
                                            <span class="badge bg-warning text-dark">
                                                <i class="bi bi-calendar-event me-1"></i> Retour aujourd'hui
                                            </span>
                                        @else
                                            <span class="emprunts-status status-current">
                                                <i class="bi bi-hourglass-split"></i>
                                                En cours
                                            </span>
                                        @endif
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="5" class="emprunts-empty-cell">
                                        <div class="emprunts-empty">
                                            <div class="emprunts-empty-icon">
                                                <i class="bi bi-journal-x"></i>
                                            </div>
                                            <h5>Aucun emprunt enregistré</h5>
                                            <p>Vous n'avez aucun emprunt enregistré pour le moment.</p>
                                            <a href="{{ route('eleve.bibliotheque') }}" class="btn emprunts-btn-primary">
                                                <i class="bi bi-book-half me-2"></i>
                                                Découvrir le catalogue
                                            </a>
                                        </div>
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>

                @if ($emprunts->hasPages())
                    <div class="emprunts-pagination">
                        {{ $emprunts->links() }}
                    </div>
                @endif
            </div>

        </div>
    </div>

    <style>
        .eleve-emprunts-page {
            --ee-primary: #2563eb;
            --ee-navy: #0b1933;
            --ee-text: #17243b;
            --ee-muted: #718096;
            --ee-border: #e7edf5;
            --ee-card: #ffffff;
            --ee-soft: #f5f8fd;
            --ee-table-head: #f4f7fc;
            --ee-table-row: #ffffff;
            --ee-table-hover: #f3f7ff;
            --ee-shadow: 0 8px 28px rgba(15, 35, 70, .07);
            color: var(--ee-text);
        }

        /* HERO */
        .eleve-emprunts-page .emprunts-hero {
            position: relative;
            overflow: hidden;
            padding: 27px 32px;
            border-radius: 22px;
            color: #fff;
            background: linear-gradient(115deg, #0b1933 0%, #123b79 65%, #2563eb 100%);
            box-shadow: 0 12px 30px rgba(11, 25, 51, .16);
        }

        .eleve-emprunts-page .emprunts-hero-content {
            position: relative;
            z-index: 2;
            display: flex;
            align-items: center;
            gap: 19px;
        }

        .eleve-emprunts-page .emprunts-hero-icon {
            width: 64px;
            height: 64px;
            flex-shrink: 0;
            display: flex;
            align-items: center;
            justify-content: center;
            color: #f6d37d;
            background: rgba(255, 255, 255, .12);
            border: 1px solid rgba(255, 255, 255, .2);
            border-radius: 18px;
            font-size: 28px;
        }

        .eleve-emprunts-page .emprunts-eyebrow {
            display: block;
            margin-bottom: 6px;
            color: #f6d37d;
            font-size: 10px;
            font-weight: 800;
            letter-spacing: 1.8px;
        }

        .eleve-emprunts-page .emprunts-hero h2 {
            margin: 0 0 6px;
            color: #fff;
            font-size: clamp(23px, 3vw, 29px);
            font-weight: 800;
        }

        .eleve-emprunts-page .emprunts-hero p {
            margin: 0;
            color: rgba(255, 255, 255, .77);
            font-size: 13px;
        }

        .eleve-emprunts-page .emprunts-hero-decoration {
            position: absolute;
            top: 50%;
            right: 35px;
            transform: translateY(-50%) rotate(-12deg);
            color: rgba(255, 255, 255, .075);
            font-size: 120px;
        }

        .eleve-emprunts-page .emprunts-back-link {
            position: relative;
            z-index: 2;
            display: inline-flex;
            align-items: center;
            gap: 8px;
            margin-top: 20px;
            padding: 8px 13px;
            color: #fff;
            background: rgba(255, 255, 255, .11);
            border: 1px solid rgba(255, 255, 255, .2);
            border-radius: 9px;
            text-decoration: none;
            font-size: 11px;
            font-weight: 700;
            transition: .2s ease;
        }

        .eleve-emprunts-page .emprunts-back-link:hover {
            color: #fff;
            background: rgba(255, 255, 255, .2);
        }

        /* IDENTITÉ ÉLÈVE */
        .eleve-emprunts-page .emprunts-student-card {
            display: flex;
            align-items: center;
            gap: 16px;
            padding: 20px 23px;
            background: var(--ee-card);
            border: 1px solid var(--ee-border);
            border-radius: 17px;
            box-shadow: var(--ee-shadow);
        }

        .eleve-emprunts-page .emprunts-student-icon {
            width: 49px;
            height: 49px;
            flex-shrink: 0;
            display: flex;
            align-items: center;
            justify-content: center;
            color: var(--ee-primary);
            background: rgba(37, 99, 235, .09);
            border-radius: 14px;
            font-size: 22px;
        }

        .eleve-emprunts-page .emprunts-student-info {
            min-width: 0;
        }

        .eleve-emprunts-page .emprunts-info-label {
            display: block;
            margin-bottom: 4px;
            color: var(--ee-primary);
            font-size: 9px;
            font-weight: 800;
            letter-spacing: 1.3px;
        }

        .eleve-emprunts-page .emprunts-student-info h5 {
            margin: 0 0 5px;
            color: var(--ee-text);
            font-size: 15px;
            font-weight: 800;
        }

        .eleve-emprunts-page .emprunts-student-info p {
            margin: 0;
            color: var(--ee-muted);
            font-size: 11px;
        }

        .eleve-emprunts-page .emprunts-student-info p strong {
            color: var(--ee-text);
        }

        .eleve-emprunts-page .emprunts-student-decoration {
            display: flex;
            align-items: center;
            gap: 7px;
            margin-left: auto;
            padding: 9px 12px;
            color: #16834c;
            background: #e6f7ee;
            border-radius: 9px;
            font-size: 10px;
            font-weight: 700;
        }

        /* TITRE SECTION */
        .eleve-emprunts-page .emprunts-section-heading {
            display: flex;
            align-items: center;
            justify-content: space-between;
        }

        .eleve-emprunts-page .emprunts-eyebrow-small {
            display: block;
            margin-bottom: 5px;
            color: var(--ee-primary);
            font-size: 9px;
            font-weight: 800;
            letter-spacing: 1.6px;
        }

        .eleve-emprunts-page .emprunts-section-heading h4 {
            margin: 0 0 5px;
            color: var(--ee-text);
            font-size: 17px;
            font-weight: 800;
        }

        .eleve-emprunts-page .emprunts-section-heading p {
            margin: 0;
            color: var(--ee-muted);
            font-size: 11px;
        }

        .eleve-emprunts-page .emprunts-section-icon {
            width: 42px;
            height: 42px;
            display: flex;
            align-items: center;
            justify-content: center;
            color: var(--ee-primary);
            background: var(--ee-soft);
            border-radius: 12px;
            font-size: 19px;
        }

        /* TABLEAU */
        .eleve-emprunts-page .emprunts-table-card {
            overflow: hidden;
            background: var(--ee-card);
            border: 1px solid var(--ee-border);
            border-radius: 18px;
            box-shadow: var(--ee-shadow);
        }

        .eleve-emprunts-page .emprunts-table-header {
            display: flex;
            align-items: center;
            gap: 12px;
            padding: 18px 22px;
            border-bottom: 1px solid var(--ee-border);
        }

        .eleve-emprunts-page .emprunts-table-header-icon {
            width: 39px;
            height: 39px;
            display: flex;
            align-items: center;
            justify-content: center;
            color: var(--ee-primary);
            background: rgba(37, 99, 235, .09);
            border-radius: 11px;
            font-size: 17px;
        }

        .eleve-emprunts-page .emprunts-table-header h5 {
            margin: 0 0 3px;
            color: var(--ee-text);
            font-size: 14px;
            font-weight: 800;
        }

        .eleve-emprunts-page .emprunts-table-header p {
            margin: 0;
            color: var(--ee-muted);
            font-size: 10px;
        }

        .eleve-emprunts-page .emprunts-table {
            --bs-table-color: var(--ee-text);
            --bs-table-bg: var(--ee-table-row);
            --bs-table-hover-color: var(--ee-text);
            --bs-table-hover-bg: var(--ee-table-hover);
            --bs-table-border-color: var(--ee-border);
            color: var(--ee-text) !important;
            background: var(--ee-table-row) !important;
            font-size: 11px;
        }

        .eleve-emprunts-page .emprunts-table thead th {
            padding: 15px 13px;
            color: var(--ee-muted) !important;
            background: var(--ee-table-head) !important;
            border-bottom: 1px solid var(--ee-border) !important;
            font-size: 9px;
            font-weight: 800;
            text-transform: uppercase;
            letter-spacing: .5px;
            white-space: nowrap;
        }

        .eleve-emprunts-page .emprunts-table tbody tr {
            background: var(--ee-table-row) !important;
            transition: background .2s ease;
        }

        .eleve-emprunts-page .emprunts-table tbody tr:hover {
            background: var(--ee-table-hover) !important;
        }

        .eleve-emprunts-page .emprunts-table tbody td {
            padding: 15px 13px;
            color: var(--ee-text) !important;
            background: var(--ee-table-row) !important;
            border-bottom: 1px solid var(--ee-border) !important;
            vertical-align: middle;
        }

        .eleve-emprunts-page .emprunts-table tbody tr:hover td {
            background: var(--ee-table-hover) !important;
        }

        .eleve-emprunts-page .emprunts-table tbody tr:last-child td {
            border-bottom: 0 !important;
        }

        /* LIVRE */
        .eleve-emprunts-page .emprunts-book-cell {
            display: flex;
            align-items: center;
            gap: 11px;
            min-width: 180px;
        }

        .eleve-emprunts-page .emprunts-book-icon {
            width: 38px;
            height: 38px;
            flex-shrink: 0;
            display: flex;
            align-items: center;
            justify-content: center;
            color: #c29437;
            background: rgba(232, 185, 79, .15);
            border-radius: 11px;
            font-size: 17px;
        }

        .eleve-emprunts-page .emprunts-book-info {
            display: flex;
            flex-direction: column;
            gap: 4px;
            min-width: 0;
        }

        .eleve-emprunts-page .emprunts-book-info strong {
            color: var(--ee-text);
            font-size: 11px;
            font-weight: 800;
            overflow-wrap: anywhere;
        }

        .eleve-emprunts-page .emprunts-book-info small {
            color: var(--ee-muted);
            font-size: 10px;
        }

        /* DATES */
        .eleve-emprunts-page .emprunts-date {
            display: inline-flex;
            align-items: center;
            gap: 7px;
            white-space: nowrap;
            color: var(--ee-text);
            font-size: 11px;
        }

        .eleve-emprunts-page .emprunts-date i {
            color: var(--ee-primary);
            font-size: 13px;
        }

        .eleve-emprunts-page .emprunts-no-date {
            color: var(--ee-muted);
            font-size: 10px;
            font-style: italic;
        }

        /* STATUTS */
        .eleve-emprunts-page .emprunts-status {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 6px;
            padding: 7px 10px;
            border-radius: 8px;
            font-size: 10px;
            font-weight: 800;
            white-space: nowrap;
        }

        .eleve-emprunts-page .status-returned {
            color: #16834c;
            background: #e6f7ee;
        }

        .eleve-emprunts-page .status-late {
            color: #c03935;
            background: #fdebea;
        }

        .eleve-emprunts-page .status-current {
            color: #9a6a0b;
            background: #fff4d9;
        }

        /* VIDE */
        .eleve-emprunts-page .emprunts-empty-cell {
            padding: 0 !important;
            text-align: center;
        }

        .eleve-emprunts-page .emprunts-empty {
            padding: 45px 20px;
        }

        .eleve-emprunts-page .emprunts-empty-icon {
            width: 62px;
            height: 62px;
            display: flex;
            align-items: center;
            justify-content: center;
            margin: 0 auto 15px;
            color: var(--ee-primary);
            background: var(--ee-soft);
            border-radius: 19px;
            font-size: 26px;
        }

        .eleve-emprunts-page .emprunts-empty h5 {
            margin-bottom: 7px;
            color: var(--ee-text);
            font-size: 15px;
            font-weight: 800;
        }

        .eleve-emprunts-page .emprunts-empty p {
            margin-bottom: 17px;
            color: var(--ee-muted);
            font-size: 11px;
        }

        .eleve-emprunts-page .emprunts-btn-primary {
            padding: 10px 16px;
            color: #fff;
            background: linear-gradient(135deg, #2563eb, #1746a2);
            border: 0;
            border-radius: 9px;
            font-size: 11px;
            font-weight: 700;
        }

        .eleve-emprunts-page .emprunts-btn-primary:hover {
            color: #fff;
            transform: translateY(-2px);
        }

        /* PAGINATION */
        .eleve-emprunts-page .emprunts-pagination {
            padding: 15px 20px;
            border-top: 1px solid var(--ee-border);
        }

        .eleve-emprunts-page .emprunts-pagination nav {
            display: flex;
            justify-content: center;
        }

        /* THÈME SOMBRE */
        html[data-app-theme="dark"] .eleve-emprunts-page {
            --ee-text: #edf3ff;
            --ee-muted: #a7b5ca;
            --ee-border: #293b56;
            --ee-card: #14243b;
            --ee-soft: #1b304b;
            --ee-table-head: #1b304b;
            --ee-table-row: #14243b;
            --ee-table-hover: #203650;
            --ee-shadow: 0 8px 28px rgba(0, 0, 0, .16);
        }

        html[data-app-theme="dark"] .eleve-emprunts-page .emprunts-student-decoration {
            color: #8ce0b2;
            background: #174333;
        }

        html[data-app-theme="dark"] .eleve-emprunts-page .status-returned {
            color: #8ce0b2;
            background: #174333;
        }

        html[data-app-theme="dark"] .eleve-emprunts-page .status-late {
            color: #ffaaa5;
            background: #542b30;
        }

        html[data-app-theme="dark"] .eleve-emprunts-page .status-current {
            color: #f4d17c;
            background: #51401f;
        }

        html[data-app-theme="dark"] .eleve-emprunts-page .emprunts-table,
        html[data-app-theme="dark"] .eleve-emprunts-page .emprunts-table thead,
        html[data-app-theme="dark"] .eleve-emprunts-page .emprunts-table tbody,
        html[data-app-theme="dark"] .eleve-emprunts-page .emprunts-table tr,
        html[data-app-theme="dark"] .eleve-emprunts-page .emprunts-table th,
        html[data-app-theme="dark"] .eleve-emprunts-page .emprunts-table td {
            color: var(--ee-text) !important;
        }

        html[data-app-theme="dark"] .eleve-emprunts-page .emprunts-table thead th {
            background: var(--ee-table-head) !important;
        }

        html[data-app-theme="dark"] .eleve-emprunts-page .emprunts-table tbody td {
            background: var(--ee-table-row) !important;
        }

        html[data-app-theme="dark"] .eleve-emprunts-page .emprunts-table tbody tr:hover td {
            background: var(--ee-table-hover) !important;
        }

        /* THÈME ULTRA PRO */
        html[data-app-theme="ultra-pro"] .eleve-emprunts-page {
            --ee-text: #e8efff;
            --ee-muted: #a5b4d0;
            --ee-border: #2c3d5a;
            --ee-card: #111e33;
            --ee-soft: #1a2b45;
            --ee-table-head: #1a2b45;
            --ee-table-row: #111e33;
            --ee-table-hover: #203550;
            --ee-shadow: 0 9px 30px rgba(0, 0, 0, .2);
        }

        html[data-app-theme="ultra-pro"] .eleve-emprunts-page .emprunts-student-decoration {
            color: #8ce0b2;
            background: #174333;
        }

        html[data-app-theme="ultra-pro"] .eleve-emprunts-page .status-returned {
            color: #8ce0b2;
            background: #174333;
        }

        html[data-app-theme="ultra-pro"] .eleve-emprunts-page .status-late {
            color: #ffaaa5;
            background: #542b30;
        }

        html[data-app-theme="ultra-pro"] .eleve-emprunts-page .status-current {
            color: #f4d17c;
            background: #51401f;
        }

        html[data-app-theme="ultra-pro"] .eleve-emprunts-page .emprunts-table,
        html[data-app-theme="ultra-pro"] .eleve-emprunts-page .emprunts-table thead,
        html[data-app-theme="ultra-pro"] .eleve-emprunts-page .emprunts-table tbody,
        html[data-app-theme="ultra-pro"] .eleve-emprunts-page .emprunts-table tr,
        html[data-app-theme="ultra-pro"] .eleve-emprunts-page .emprunts-table th,
        html[data-app-theme="ultra-pro"] .eleve-emprunts-page .emprunts-table td {
            color: var(--ee-text) !important;
        }

        html[data-app-theme="ultra-pro"] .eleve-emprunts-page .emprunts-table thead th {
            background: var(--ee-table-head) !important;
        }

        html[data-app-theme="ultra-pro"] .eleve-emprunts-page .emprunts-table tbody td {
            background: var(--ee-table-row) !important;
        }

        html[data-app-theme="ultra-pro"] .eleve-emprunts-page .emprunts-table tbody tr:hover td {
            background: var(--ee-table-hover) !important;
        }

        /* THÈME ÉMERAUDE */
        html[data-app-theme="emerald"] .eleve-emprunts-page {
            --ee-primary: #059669;
        }

        html[data-app-theme="emerald"] .eleve-emprunts-page .emprunts-hero {
            background: linear-gradient(115deg, #073b32 0%, #08765a 65%, #10a879 100%);
        }

        html[data-app-theme="emerald"] .eleve-emprunts-page .emprunts-student-icon,
        html[data-app-theme="emerald"] .eleve-emprunts-page .emprunts-section-icon,
        html[data-app-theme="emerald"] .eleve-emprunts-page .emprunts-table-header-icon {
            color: #059669;
        }

        /* THÈME CRÈME PRESTIGE */
        html[data-app-theme="warm"] .eleve-emprunts-page {
            --ee-primary: #9b6b25;
            --ee-text: #493923;
            --ee-muted: #8c7b62;
            --ee-border: #eadfc9;
            --ee-card: #fffdf8;
            --ee-soft: #f7f0e3;
            --ee-table-head: #f7f0e3;
            --ee-table-row: #fffdf8;
            --ee-table-hover: #f8f0e2;
            --ee-shadow: 0 8px 25px rgba(95, 70, 30, .07);
        }

        html[data-app-theme="warm"] .eleve-emprunts-page .emprunts-hero {
            background: linear-gradient(115deg, #47351e 0%, #80602f 65%, #b58b46 100%);
        }

        html[data-app-theme="warm"] .eleve-emprunts-page .emprunts-student-decoration {
            color: #28734b;
            background: #e8f3e8;
        }

        /* RESPONSIVE */
        @media (max-width: 767.98px) {
            .eleve-emprunts-page .emprunts-hero {
                padding: 22px 19px;
                border-radius: 17px;
            }

            .eleve-emprunts-page .emprunts-hero-icon {
                width: 53px;
                height: 53px;
                border-radius: 15px;
                font-size: 23px;
            }

            .eleve-emprunts-page .emprunts-hero-decoration {
                right: 8px;
                font-size: 85px;
            }

            .eleve-emprunts-page .emprunts-student-card {
                padding: 16px;
                flex-wrap: wrap;
            }

            .eleve-emprunts-page .emprunts-student-decoration {
                margin-left: 65px;
            }

            .eleve-emprunts-page .emprunts-section-heading h4 {
                font-size: 15px;
            }

            .eleve-emprunts-page .emprunts-table-header {
                padding: 15px;
            }

            .eleve-emprunts-page .emprunts-table {
                min-width: 760px;
            }
        }

        @media (max-width: 420px) {
            .eleve-emprunts-page .emprunts-hero-content {
                gap: 12px;
            }

            .eleve-emprunts-page .emprunts-hero p {
                font-size: 11px;
            }

            .eleve-emprunts-page .emprunts-student-decoration {
                margin-left: 0;
            }
        }
    </style>
@endsection
