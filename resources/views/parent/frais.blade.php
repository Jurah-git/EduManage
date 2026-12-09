@extends('layouts.app')

@section('content')

    <div class="parent-frais-page">

        {{-- EN-TÊTE --}}
        <div class="frais-hero">
            <div>
                <span class="frais-eyebrow">ESPACE PARENT</span>
                <h2>
                    <i class="bi bi-wallet-fill"></i>
                    Frais et écolages
                </h2>
                <p>Consultez la situation financière de vos enfants.</p>
            </div>

            <a href="{{ route('parent.dashboard') }}" class="frais-back">
                <i class="bi bi-arrow-left"></i>
                Retour au tableau de bord
            </a>
        </div>

        @forelse($eleves as $eleve)
            @php
                $lignes = $fraisParEleve->get($eleve->id, collect());

                $totalDu = $lignes->sum(fn($f) => (float) $f->montant_du);
                $totalPaye = $lignes->sum(fn($f) => (float) $f->montant_paye);
                $reste = max(0, $totalDu - $totalPaye);

                $photo = $eleve->photo
                    ? (str_starts_with($eleve->photo, 'http')
                        ? $eleve->photo
                        : $eleve->photo_url)
                    : 'https://ui-avatars.com/api/?name=' .
                        urlencode($eleve->nom . ' ' . $eleve->prenom) .
                        '&background=1e3a8a&color=ffffff&size=160';

                $nombreRetards = $lignes
                    ->filter(function ($ligne) {
                        return $ligne->date_echeance &&
                            $ligne->date_echeance->lt(now()->startOfDay()) &&
                            $ligne->reste_a_payer > 0.009;
                    })
                    ->count();
            @endphp

            <section class="frais-eleve-card">

                {{-- IDENTITÉ DE L'ÉLÈVE --}}
                <div class="frais-eleve-header">

                    <div class="frais-eleve-identity">
                        <img src="{{ $photo }}" alt="Photo de {{ $eleve->nom }} {{ $eleve->prenom }}"
                            class="frais-eleve-photo"
                            onerror="this.onerror=null;this.src='https://ui-avatars.com/api/?name=Eleve&background=1e3a8a&color=ffffff&size=160';">

                        <div>
                            <span class="frais-label">SITUATION FINANCIÈRE DE</span>
                            <h3>{{ $eleve->nom }} {{ $eleve->prenom }}</h3>

                            <div class="frais-eleve-meta">
                                <span>
                                    <i class="bi bi-person-vcard"></i>
                                    {{ $eleve->matricule ?? 'Non renseigné' }}
                                </span>

                                <span>
                                    <i class="bi bi-mortarboard-fill"></i>
                                    {{ $eleve->classe->nom ?? 'Classe non renseignée' }}
                                </span>
                            </div>
                        </div>
                    </div>

                    <div class="frais-eleve-count">
                        <i class="bi bi-receipt-cutoff"></i>
                        <div>
                            <strong>{{ $lignes->count() }}</strong>
                            <span>Frais enregistrés</span>
                        </div>
                    </div>

                </div>

                <div class="frais-card-body">

                    {{-- RÉSUMÉ FINANCIER --}}
                    <div class="frais-summary-grid">

                        <div class="frais-summary-item total-du">
                            <div class="summary-top">
                                <span>Total dû</span>
                                <div class="summary-icon">
                                    <i class="bi bi-file-earmark-text"></i>
                                </div>
                            </div>

                            <strong>
                                {{ number_format($totalDu, 0, ',', ' ') }}
                                <small>Ar</small>
                            </strong>

                            <span class="summary-description">Montant total des frais</span>
                        </div>

                        <div class="frais-summary-item total-paye">
                            <div class="summary-top">
                                <span>Total payé</span>
                                <div class="summary-icon">
                                    <i class="bi bi-check-circle-fill"></i>
                                </div>
                            </div>

                            <strong>
                                {{ number_format($totalPaye, 0, ',', ' ') }}
                                <small>Ar</small>
                            </strong>

                            <span class="summary-description">Montant déjà réglé</span>
                        </div>

                        <div class="frais-summary-item total-reste">
                            <div class="summary-top">
                                <span>Reste à payer</span>
                                <div class="summary-icon">
                                    <i class="bi bi-hourglass-split"></i>
                                </div>
                            </div>

                            <strong>
                                {{ number_format($reste, 0, ',', ' ') }}
                                <small>Ar</small>
                            </strong>

                            <span class="summary-description">Solde restant à régler</span>
                        </div>

                    </div>

                    {{-- PROGRESSION DES PAIEMENTS --}}
                    @php
                        $progression = $totalDu > 0 ? min(100, max(0, ($totalPaye / $totalDu) * 100)) : 0;
                    @endphp

                    <div class="frais-progress-card">
                        <div class="progress-heading">
                            <div>
                                <i class="bi bi-pie-chart-fill"></i>
                                Progression des paiements
                            </div>
                            <strong>{{ number_format($progression, 1, ',', ' ') }} %</strong>
                        </div>

                        <div class="frais-progress-track">
                            <div class="frais-progress-bar" style="width: {{ $progression }}%"></div>
                        </div>

                        <div class="progress-footer">
                            <span>
                                <i class="bi bi-check-circle-fill"></i>
                                {{ number_format($totalPaye, 0, ',', ' ') }} Ar réglés
                            </span>

                            <span>
                                {{ number_format($reste, 0, ',', ' ') }} Ar restants
                            </span>
                        </div>
                    </div>

                    {{-- DÉTAIL DES FRAIS --}}
                    <div class="frais-detail-heading">
                        <div class="frais-detail-title">
                            <div class="detail-icon">
                                <i class="bi bi-list-ul"></i>
                            </div>

                            <div>
                                <h4>Détail des frais</h4>
                                <p>Historique des frais et des paiements.</p>
                            </div>
                        </div>

                        @if ($nombreRetards > 0)
                            <span class="retard-count">
                                <i class="bi bi-exclamation-circle-fill"></i>
                                {{ $nombreRetards }} en retard
                            </span>
                        @endif
                    </div>

                    @if ($lignes->isEmpty())
                        <div class="frais-empty">
                            <i class="bi bi-folder2-open"></i>
                            <strong>Aucun frais enregistré</strong>
                            <p>Aucun frais n'est actuellement enregistré pour cet enfant.</p>
                        </div>
                    @else
                        <div class="frais-table-wrapper">

                            <table class="frais-table">

                                <thead>
                                    <tr>
                                        <th>Libellé</th>
                                        <th>Échéance</th>
                                        <th class="text-end">Montant dû</th>
                                        <th class="text-end">Payé</th>
                                        <th class="text-end">Reste</th>
                                        <th class="text-center">Statut</th>
                                    </tr>
                                </thead>

                                <tbody>

                                    @foreach ($lignes as $ligne)
                                        @php
                                            $enRetard =
                                                $ligne->date_echeance &&
                                                $ligne->date_echeance->lt(now()->startOfDay()) &&
                                                $ligne->reste_a_payer > 0.009;
                                        @endphp

                                        <tr>

                                            <td>
                                                <div class="frais-libelle">
                                                    <div class="libelle-icon">
                                                        <i class="bi bi-receipt"></i>
                                                    </div>

                                                    <div>
                                                        <strong>{{ $ligne->libelle }}</strong>

                                                        @if ($ligne->mois || $ligne->annee)
                                                            <small>
                                                                {{ $ligne->mois ? str_pad($ligne->mois, 2, '0', STR_PAD_LEFT) . '/' : '' }}{{ $ligne->annee }}
                                                            </small>
                                                        @endif
                                                    </div>
                                                </div>
                                            </td>

                                            <td>
                                                <span class="echeance-value">
                                                    <i class="bi bi-calendar3"></i>
                                                    {{ $ligne->date_echeance ? $ligne->date_echeance->format('d/m/Y') : '—' }}
                                                </span>
                                            </td>

                                            <td class="text-end montant-cell">
                                                {{ number_format((float) $ligne->montant_du, 0, ',', ' ') }}
                                                <small>Ar</small>
                                            </td>

                                            <td class="text-end montant-paye-cell">
                                                {{ number_format((float) $ligne->montant_paye, 0, ',', ' ') }}
                                                <small>Ar</small>
                                            </td>

                                            <td class="text-end montant-reste-cell">
                                                {{ number_format((float) $ligne->reste_a_payer, 0, ',', ' ') }}
                                                <small>Ar</small>
                                            </td>

                                            <td class="text-center">

                                                @if ($ligne->statut_reel === 'paye')
                                                    <span class="frais-status status-paye">
                                                        <i class="bi bi-check-circle-fill"></i>
                                                        Payé
                                                    </span>
                                                @elseif($enRetard)
                                                    <span class="frais-status status-retard">
                                                        <i class="bi bi-exclamation-circle-fill"></i>
                                                        En retard
                                                    </span>
                                                @elseif($ligne->statut_reel === 'partiel')
                                                    <span class="frais-status status-partiel">
                                                        <i class="bi bi-circle-half"></i>
                                                        Partiel
                                                    </span>
                                                @else
                                                    <span class="frais-status status-impaye">
                                                        <i class="bi bi-clock-fill"></i>
                                                        Impayé
                                                    </span>
                                                @endif

                                            </td>

                                        </tr>
                                    @endforeach

                                </tbody>

                                <tfoot>
                                    <tr>
                                        <td colspan="2">
                                            <strong>TOTAL GÉNÉRAL</strong>
                                        </td>

                                        <td class="text-end">
                                            {{ number_format($totalDu, 0, ',', ' ') }}
                                            <small>Ar</small>
                                        </td>

                                        <td class="text-end">
                                            {{ number_format($totalPaye, 0, ',', ' ') }}
                                            <small>Ar</small>
                                        </td>

                                        <td class="text-end">
                                            {{ number_format($reste, 0, ',', ' ') }}
                                            <small>Ar</small>
                                        </td>

                                        <td></td>
                                    </tr>
                                </tfoot>

                            </table>

                        </div>
                    @endif

                </div>

            </section>

        @empty

            <div class="frais-no-child">
                <div class="empty-icon">
                    <i class="bi bi-mortarboard-fill"></i>
                </div>

                <h3>Aucun enfant associé</h3>
                <p>Aucun élève n'est actuellement lié à votre compte parent.</p>
                <small>Veuillez contacter l'administration de l'établissement.</small>
            </div>
        @endforelse

        {{-- INFORMATION --}}
        <div class="frais-information">
            <div class="information-icon">
                <i class="bi bi-info-circle-fill"></i>
            </div>

            <div>
                <strong>Information importante</strong>
                <p>
                    Cette page est réservée à la consultation.
                    Pour toute question concernant les frais, les paiements
                    ou les échéances, veuillez contacter l'administration de l'école.
                </p>
            </div>
        </div>

    </div>

    <style>
        /* =========================================
               PAGE FRAIS ET ÉCOLAGES
            ========================================= */

        .parent-frais-page {
            --frais-primary: #2563eb;
            --frais-navy: #10213f;
            --frais-gold: #f2cc70;
            --frais-bg: #f3f6fc;
            --frais-card: #ffffff;
            --frais-text: #1e293b;
            --frais-muted: #64748b;
            --frais-border: #e5eaf2;

            padding: 8px 4px 30px;
            color: var(--frais-text);
        }

        /* EN-TÊTE */

        .frais-hero {
            display: flex;
            justify-content: space-between;
            align-items: center;
            flex-wrap: wrap;
            gap: 18px;
            margin-bottom: 22px;
            padding: 22px 26px;
            border-radius: 18px;
            color: #fff;
            background: linear-gradient(120deg, #0b1933, #173d73, #2563eb);
            box-shadow: 0 8px 22px rgba(15, 35, 70, .15);
        }

        .frais-eyebrow {
            display: block;
            margin-bottom: 6px;
            color: var(--frais-gold);
            font-size: 10px;
            font-weight: 800;
            letter-spacing: 1.8px;
        }

        .frais-hero h2 {
            margin: 0;
            color: #fff;
            font-size: 23px;
            font-weight: 800;
        }

        .frais-hero h2 i {
            margin-right: 8px;
            color: var(--frais-gold);
        }

        .frais-hero p {
            margin: 6px 0 0;
            color: #d8e5fa;
            font-size: 12px;
        }

        .frais-back {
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

        .frais-back:hover {
            color: #fff;
            background: rgba(255, 255, 255, .2);
            transform: translateY(-2px);
        }

        /* CARTE ÉLÈVE */

        .frais-eleve-card {
            margin-bottom: 20px;
            overflow: hidden;
            border: 1px solid var(--frais-border);
            border-radius: 16px;
            background: var(--frais-card);
            box-shadow: 0 4px 15px rgba(15, 35, 70, .07);
        }

        .frais-eleve-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            flex-wrap: wrap;
            gap: 15px;
            padding: 16px 19px;
            border-bottom: 1px solid var(--frais-border);
            background: var(--frais-bg);
        }

        .frais-eleve-identity {
            display: flex;
            align-items: center;
            gap: 13px;
            min-width: 0;
        }

        .frais-eleve-photo {
            width: 62px;
            height: 62px;
            flex: 0 0 62px;
            object-fit: cover;
            border: 3px solid #dce8ff;
            border-radius: 12px;
        }

        .frais-label {
            display: block;
            margin-bottom: 4px;
            color: var(--frais-muted);
            font-size: 9px;
            font-weight: 800;
            letter-spacing: 1px;
        }

        .frais-eleve-identity h3 {
            margin: 0 0 6px;
            color: var(--frais-text);
            font-size: 16px;
            font-weight: 800;
        }

        .frais-eleve-meta {
            display: flex;
            flex-wrap: wrap;
            gap: 6px 14px;
            color: var(--frais-muted);
            font-size: 10px;
        }

        .frais-eleve-meta i {
            margin-right: 3px;
            color: var(--frais-primary);
        }

        .frais-eleve-count {
            display: flex;
            align-items: center;
            gap: 10px;
            padding: 9px 13px;
            border: 1px solid var(--frais-border);
            border-radius: 11px;
            background: var(--frais-card);
        }

        .frais-eleve-count>i {
            color: var(--frais-primary);
            font-size: 23px;
        }

        .frais-eleve-count div {
            display: flex;
            flex-direction: column;
        }

        .frais-eleve-count strong {
            color: var(--frais-text);
            font-size: 18px;
            line-height: 1.1;
        }

        .frais-eleve-count span {
            margin-top: 3px;
            color: var(--frais-muted);
            font-size: 9px;
        }

        .frais-card-body {
            padding: 18px;
        }

        /* RÉSUMÉ FINANCIER */

        .frais-summary-grid {
            display: grid;
            grid-template-columns: repeat(3, minmax(0, 1fr));
            gap: 13px;
            margin-bottom: 17px;
        }

        .frais-summary-item {
            min-width: 0;
            padding: 15px;
            border: 1px solid transparent;
            border-radius: 12px;
        }

        .frais-summary-item.total-du {
            color: #1d4ed8;
            background: #eff6ff;
            border-color: #dbeafe;
        }

        .frais-summary-item.total-paye {
            color: #15803d;
            background: #f0fdf4;
            border-color: #dcfce7;
        }

        .frais-summary-item.total-reste {
            color: #b45309;
            background: #fffbeb;
            border-color: #fef3c7;
        }

        .summary-top {
            display: flex;
            justify-content: space-between;
            align-items: center;
            gap: 8px;
            margin-bottom: 12px;
        }

        .summary-top>span {
            color: #64748b;
            font-size: 11px;
            font-weight: 700;
        }

        .summary-icon {
            display: flex;
            align-items: center;
            justify-content: center;
            width: 31px;
            height: 31px;
            border-radius: 9px;
            background: rgba(255, 255, 255, .7);
            font-size: 14px;
        }

        .frais-summary-item>strong {
            display: block;
            font-size: clamp(17px, 2vw, 22px);
            font-weight: 900;
            line-height: 1.2;
            overflow-wrap: anywhere;
        }

        .frais-summary-item>strong small {
            font-size: 12px;
            font-weight: 800;
        }

        .summary-description {
            display: block;
            margin-top: 7px;
            color: #64748b;
            font-size: 9px;
        }

        /* PROGRESSION */

        .frais-progress-card {
            margin-bottom: 23px;
            padding: 14px 15px;
            border: 1px solid var(--frais-border);
            border-radius: 11px;
            background: var(--frais-bg);
        }

        .progress-heading {
            display: flex;
            justify-content: space-between;
            align-items: center;
            gap: 10px;
            margin-bottom: 10px;
        }

        .progress-heading div {
            color: var(--frais-text);
            font-size: 11px;
            font-weight: 800;
        }

        .progress-heading div i {
            margin-right: 5px;
            color: var(--frais-primary);
        }

        .progress-heading>strong {
            color: var(--frais-primary);
            font-size: 13px;
            font-weight: 900;
        }

        .frais-progress-track {
            width: 100%;
            height: 9px;
            overflow: hidden;
            border-radius: 20px;
            background: var(--frais-border);
        }

        .frais-progress-bar {
            height: 100%;
            border-radius: 20px;
            background: linear-gradient(90deg, #2563eb, #10b981);
            transition: width .3s ease;
        }

        .progress-footer {
            display: flex;
            justify-content: space-between;
            gap: 10px;
            margin-top: 8px;
            color: var(--frais-muted);
            font-size: 9px;
        }

        .progress-footer i {
            margin-right: 3px;
            color: #16a34a;
        }

        /* TITRE DÉTAIL */

        .frais-detail-heading {
            display: flex;
            justify-content: space-between;
            align-items: center;
            flex-wrap: wrap;
            gap: 10px;
            margin-bottom: 12px;
        }

        .frais-detail-title {
            display: flex;
            align-items: center;
            gap: 9px;
        }

        .detail-icon {
            display: flex;
            align-items: center;
            justify-content: center;
            width: 35px;
            height: 35px;
            border-radius: 9px;
            background: #eaf1ff;
            color: var(--frais-primary);
            font-size: 14px;
        }

        .frais-detail-title h4 {
            margin: 0 0 3px;
            color: var(--frais-text);
            font-size: 13px;
            font-weight: 800;
        }

        .frais-detail-title p {
            margin: 0;
            color: var(--frais-muted);
            font-size: 10px;
        }

        .retard-count {
            display: inline-flex;
            align-items: center;
            gap: 5px;
            padding: 6px 9px;
            border: 1px solid #fecaca;
            border-radius: 20px;
            color: #dc2626;
            background: #fef2f2;
            font-size: 9px;
            font-weight: 800;
        }

        /* TABLEAU */

        .frais-table-wrapper {
            overflow-x: auto;
            border: 1px solid var(--frais-border);
            border-radius: 10px;
        }

        .frais-table {
            width: 100%;
            min-width: 790px;
            margin: 0;
            border-collapse: separate;
            border-spacing: 0;
            color: var(--frais-text);
            font-size: 11px;
        }

        .frais-table thead th {
            padding: 11px 12px;
            border-bottom: 1px solid var(--frais-border);
            background: var(--frais-bg);
            color: var(--frais-muted);
            font-size: 9px;
            font-weight: 800;
            text-transform: uppercase;
            letter-spacing: .4px;
            white-space: nowrap;
        }

        .frais-table tbody td {
            padding: 10px 12px;
            border-bottom: 1px solid var(--frais-border);
            background: var(--frais-card);
            vertical-align: middle;
        }

        .frais-table tbody tr:last-child td {
            border-bottom: 0;
        }

        .frais-table tbody tr:hover td {
            background: var(--frais-bg);
        }

        .frais-libelle {
            display: flex;
            align-items: center;
            gap: 9px;
            min-width: 160px;
        }

        .libelle-icon {
            display: flex;
            align-items: center;
            justify-content: center;
            width: 30px;
            height: 30px;
            flex-shrink: 0;
            border-radius: 8px;
            background: var(--frais-bg);
            color: var(--frais-primary);
            font-size: 12px;
        }

        .frais-libelle strong {
            display: block;
            color: var(--frais-text);
            font-size: 10px;
            font-weight: 800;
        }

        .frais-libelle small {
            display: block;
            margin-top: 3px;
            color: var(--frais-muted);
            font-size: 9px;
        }

        .echeance-value {
            color: var(--frais-muted);
            font-size: 10px;
            white-space: nowrap;
        }

        .echeance-value i {
            margin-right: 4px;
            color: var(--frais-primary);
        }

        .montant-cell {
            color: var(--frais-text);
            font-weight: 700;
            white-space: nowrap;
        }

        .montant-paye-cell {
            color: #16a34a;
            font-weight: 800;
            white-space: nowrap;
        }

        .montant-reste-cell {
            color: var(--frais-text);
            font-weight: 900;
            white-space: nowrap;
        }

        .frais-table td small {
            font-size: 9px;
            font-weight: 600;
        }

        .frais-status {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 5px;
            padding: 6px 9px;
            border-radius: 20px;
            font-size: 9px;
            font-weight: 800;
            white-space: nowrap;
        }

        .status-paye {
            color: #15803d;
            background: #dcfce7;
        }

        .status-retard {
            color: #dc2626;
            background: #fee2e2;
        }

        .status-partiel {
            color: #b45309;
            background: #fef3c7;
        }

        .status-impaye {
            color: #64748b;
            background: #e2e8f0;
        }

        /* TOTAL TABLEAU */

        .frais-table tfoot td {
            padding: 12px;
            border-top: 2px solid var(--frais-border);
            background: var(--frais-bg);
            color: var(--frais-text);
            font-size: 10px;
            font-weight: 900;
            white-space: nowrap;
        }

        .frais-table tfoot td:nth-child(4) {
            color: #16a34a;
        }

        /* ÉTATS VIDES */

        .frais-empty {
            padding: 35px 15px;
            border: 1px dashed var(--frais-border);
            border-radius: 11px;
            background: var(--frais-bg);
            text-align: center;
        }

        .frais-empty>i {
            display: block;
            margin-bottom: 10px;
            color: var(--frais-muted);
            font-size: 30px;
        }

        .frais-empty strong {
            display: block;
            margin-bottom: 5px;
            color: var(--frais-text);
            font-size: 13px;
        }

        .frais-empty p {
            margin: 0;
            color: var(--frais-muted);
            font-size: 10px;
        }

        .frais-no-child {
            padding: 50px 20px;
            border: 1px dashed var(--frais-border);
            border-radius: 16px;
            background: var(--frais-card);
            text-align: center;
        }

        .frais-no-child .empty-icon {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            width: 65px;
            height: 65px;
            margin-bottom: 13px;
            border-radius: 50%;
            background: var(--frais-bg);
            color: var(--frais-primary);
            font-size: 27px;
        }

        .frais-no-child h3 {
            margin: 0 0 6px;
            color: var(--frais-text);
            font-size: 17px;
            font-weight: 800;
        }

        .frais-no-child p {
            margin: 0 0 5px;
            color: var(--frais-muted);
            font-size: 12px;
        }

        .frais-no-child small {
            color: var(--frais-muted);
            font-size: 10px;
        }

        /* INFORMATION */

        .frais-information {
            display: flex;
            align-items: flex-start;
            gap: 11px;
            margin-top: 8px;
            padding: 14px 16px;
            border: 1px solid #bfdbfe;
            border-radius: 11px;
            background: #eff6ff;
        }

        .information-icon {
            color: #2563eb;
            font-size: 19px;
        }

        .frais-information strong {
            display: block;
            margin-bottom: 3px;
            color: #1e40af;
            font-size: 11px;
            font-weight: 800;
        }

        .frais-information p {
            margin: 0;
            color: #475569;
            font-size: 10px;
            line-height: 1.6;
        }

        /* =========================================
               RESPONSIVE
            ========================================= */

        @media (max-width: 750px) {
            .frais-summary-grid {
                grid-template-columns: 1fr;
                gap: 9px;
            }

            .frais-summary-item {
                padding: 12px;
            }

            .summary-top {
                margin-bottom: 7px;
            }

            .frais-summary-item>strong {
                font-size: 19px;
            }

            .frais-eleve-header {
                padding: 13px;
            }

            .frais-card-body {
                padding: 13px;
            }
        }

        @media (max-width: 600px) {
            .frais-hero {
                align-items: flex-start;
                padding: 18px;
            }

            .frais-hero h2 {
                font-size: 19px;
            }

            .frais-back {
                width: 100%;
                justify-content: center;
            }

            .frais-eleve-photo {
                width: 54px;
                height: 54px;
                flex-basis: 54px;
            }

            .frais-eleve-identity h3 {
                font-size: 14px;
            }

            .frais-eleve-meta {
                flex-direction: column;
                gap: 4px;
            }

            .progress-footer {
                flex-wrap: wrap;
            }

            .frais-information {
                padding: 12px;
            }
        }

        /* =========================================
               THEME SOMBRE
            ========================================= */

        html[data-app-theme="dark"] .parent-frais-page {
            --frais-bg: #172338;
            --frais-card: #111c2e;
            --frais-text: #e5edf8;
            --frais-muted: #a7b5c9;
            --frais-border: #2a3a52;
        }

        html[data-app-theme="dark"] .frais-summary-item.total-du {
            background: #172e50;
            border-color: #28476e;
            color: #93c5fd;
        }

        html[data-app-theme="dark"] .frais-summary-item.total-paye {
            background: #123425;
            border-color: #245c3d;
            color: #86efac;
        }

        html[data-app-theme="dark"] .frais-summary-item.total-reste {
            background: #3b2c15;
            border-color: #65491e;
            color: #fcd34d;
        }

        html[data-app-theme="dark"] .summary-top>span,
        html[data-app-theme="dark"] .summary-description {
            color: #c0ccdc;
        }

        html[data-app-theme="dark"] .summary-icon {
            background: rgba(255, 255, 255, .08);
        }

        html[data-app-theme="dark"] .status-paye {
            background: #123b2a;
            color: #86efac;
        }

        html[data-app-theme="dark"] .status-retard {
            background: #451f28;
            color: #fca5a5;
        }

        html[data-app-theme="dark"] .status-partiel {
            background: #453313;
            color: #fcd34d;
        }

        html[data-app-theme="dark"] .status-impaye {
            background: #29374b;
            color: #cbd5e1;
        }

        html[data-app-theme="dark"] .retard-count {
            background: #451f28;
            border-color: #71313c;
            color: #fca5a5;
        }

        html[data-app-theme="dark"] .frais-information {
            background: #172b48;
            border-color: #304b70;
        }

        html[data-app-theme="dark"] .frais-information strong {
            color: #bfdbfe;
        }

        html[data-app-theme="dark"] .frais-information p {
            color: #c0ccdc;
        }

        html[data-app-theme="dark"] .frais-eleve-photo {
            border-color: #334761;
        }

        /* =========================================
               THEME ULTRA PRO
            ========================================= */

        html[data-app-theme="ultra-pro"] .parent-frais-page {
            --frais-primary: #60a5fa;
            --frais-bg: #17243a;
            --frais-card: #101d32;
            --frais-text: #eaf1fb;
            --frais-muted: #a6b8d0;
            --frais-border: #30435e;
        }

        html[data-app-theme="ultra-pro"] .frais-summary-item.total-du {
            background: #172e50;
            border-color: #28476e;
            color: #93c5fd;
        }

        html[data-app-theme="ultra-pro"] .frais-summary-item.total-paye {
            background: #123425;
            border-color: #245c3d;
            color: #86efac;
        }

        html[data-app-theme="ultra-pro"] .frais-summary-item.total-reste {
            background: #3b2c15;
            border-color: #65491e;
            color: #fcd34d;
        }

        html[data-app-theme="ultra-pro"] .frais-information {
            background: #172b48;
            border-color: #304b70;
        }

        html[data-app-theme="ultra-pro"] .frais-information strong {
            color: #bfdbfe;
        }

        html[data-app-theme="ultra-pro"] .frais-information p {
            color: #c0ccdc;
        }

        /* =========================================
               THEME ÉMERAUDE
            ========================================= */

        html[data-app-theme="emerald"] .parent-frais-page {
            --frais-primary: #059669;
            --frais-navy: #064e3b;
        }

        html[data-app-theme="emerald"] .frais-hero {
            background: linear-gradient(120deg, #064e3b, #047857, #10b981);
        }

        html[data-app-theme="emerald"] .frais-hero h2 i,
        html[data-app-theme="emerald"] .frais-eyebrow {
            color: #a7f3d0;
        }

        html[data-app-theme="emerald"] .frais-progress-bar {
            background: linear-gradient(90deg, #059669, #34d399);
        }

        /* =========================================
               THEME CRÈME PRESTIGE
            ========================================= */

        html[data-app-theme="warm"] .parent-frais-page {
            --frais-primary: #a87932;
            --frais-navy: #594126;
            --frais-bg: #faf5eb;
            --frais-card: #fffdf8;
            --frais-text: #493a29;
            --frais-muted: #8b7961;
            --frais-border: #eadfc9;
        }

        html[data-app-theme="warm"] .frais-hero {
            background: linear-gradient(120deg, #49351f, #76552e, #a87932);
        }

        html[data-app-theme="warm"] .frais-hero h2 i,
        html[data-app-theme="warm"] .frais-eyebrow {
            color: #f5d99e;
        }

        html[data-app-theme="warm"] .frais-progress-bar {
            background: linear-gradient(90deg, #a87932, #d6a85b);
        }

        html[data-app-theme="warm"] .frais-information {
            background: #faf2e3;
            border-color: #eadfc9;
        }

        html[data-app-theme="warm"] .frais-information strong {
            color: #76552e;
        }

        html[data-app-theme="warm"] .frais-information p {
            color: #79674f;
        }
    </style>

@endsection
