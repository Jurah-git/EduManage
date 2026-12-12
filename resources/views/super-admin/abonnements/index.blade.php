@extends('super-admin.layouts.app')

@section('title', 'Abonnements SaaS')
@section('page-heading', 'Gestion des abonnements')

@section('content')

<style>
    .subs {
        --sub-card: #ffffff;
        --sub-text: #172033;
        --sub-muted: #64748b;
        --sub-border: #e2e8f0;
        --sub-soft: #f8fafc;
        color: var(--sub-text);
    }

    html[data-theme="dark"] .subs {
        --sub-card: #182235;
        --sub-text: #f1f5f9;
        --sub-muted: #aebdd0;
        --sub-border: #35445b;
        --sub-soft: #111827;
    }

    .subs .sub-hero {
        background: linear-gradient(120deg, #71152a, #b4233c);
        color: #ffffff;
        padding: 28px;
        border-radius: 20px;
        margin-bottom: 24px;
    }

    .subs .sub-hero h2 {
        color: #ffffff !important;
        font-weight: 800;
    }

    .subs .sub-hero p {
        color: #ffe4e6 !important;
        margin-bottom: 0;
    }

    .subs .sub-card {
        background: var(--sub-card);
        color: var(--sub-text);
        border: 1px solid var(--sub-border);
        border-radius: 16px;
        padding: 20px;
        height: 100%;
    }

    .subs .sub-stat {
        font-size: 30px;
        font-weight: 800;
        color: var(--sub-text);
    }

    .subs .sub-muted {
        color: var(--sub-muted) !important;
        font-size: 13px;
    }

    .subs .sub-icon {
        width: 43px;
        height: 43px;
        border-radius: 12px;
        display: grid;
        place-items: center;
        font-size: 20px;
        background: var(--sub-soft);
        margin-bottom: 12px;
    }

    .subs h3,
    .subs h4,
    .subs h5,
    .subs label,
    .subs strong {
        color: var(--sub-text) !important;
    }

    .subs .form-control,
    .subs .form-select {
        background-color: var(--sub-soft) !important;
        color: var(--sub-text) !important;
        border: 1px solid var(--sub-border) !important;
        border-radius: 10px;
        min-height: 42px;
    }

    .subs .form-control::placeholder {
        color: var(--sub-muted);
    }

    .subs .table {
        --bs-table-bg: transparent;
        --bs-table-color: var(--sub-text);
        --bs-table-border-color: var(--sub-border);
        color: var(--sub-text);
    }

    .subs .table th,
    .subs .table td {
        color: var(--sub-text) !important;
        vertical-align: middle;
        padding: 14px 10px;
    }

    .subs .table th {
        background: var(--sub-soft);
        font-size: 12px;
        white-space: nowrap;
    }

    .subs .sub-badge {
        display: inline-block;
        padding: 6px 10px;
        border-radius: 8px;
        font-size: 11px;
        font-weight: 700;
    }

    .subs .sub-active {
        background: #dcfce7;
        color: #166534;
    }

    .subs .sub-warning {
        background: #fef3c7;
        color: #92400e;
    }

    .subs .sub-danger {
        background: #fee2e2;
        color: #991b1b;
    }

    .subs .sub-neutral {
        background: #e2e8f0;
        color: #334155;
    }

    .subs .sub-renew {
        background: #15803d;
        color: #ffffff !important;
        border: none;
        border-radius: 9px;
        padding: 10px 14px;
        font-size: 12px;
        font-weight: 700;
        cursor: pointer;
    }

    .subs .sub-renew:hover {
        background: #166534;
    }

    .subs .sub-history {
        display: inline-flex;
        align-items: center;
        gap: 6px;
        border: 1px solid var(--sub-border);
        border-radius: 9px;
        padding: 9px 12px;
        color: var(--sub-text) !important;
        text-decoration: none;
        font-size: 12px;
    }

    .subs .sub-renew-form {
        background: var(--sub-soft);
        border: 1px solid var(--sub-border);
        border-radius: 12px;
        padding: 18px;
        margin-top: 12px;
    }

    .subs .sub-renew-form label {
        font-size: 12px;
        font-weight: 700;
        margin-bottom: 5px;
    }

    .subs details summary {
        list-style: none;
    }

    .subs details summary::-webkit-details-marker {
        display: none;
    }

    .subs .sub-school {
        border-bottom: 1px solid var(--sub-border);
        padding: 20px 0;
    }

    .subs .sub-school:last-child {
        border-bottom: 0;
    }

    .subs .sub-date-box {
        background: var(--sub-soft);
        border: 1px solid var(--sub-border);
        border-radius: 10px;
        padding: 12px;
    }

    .subs .sub-empty {
        text-align: center;
        padding: 40px 15px;
        color: var(--sub-muted);
    }

    @media(max-width: 576px) {
        .subs .sub-hero {
            padding: 20px;
        }

        .subs .sub-card {
            padding: 15px;
        }

        .subs .sub-stat {
            font-size: 24px;
        }
    }
</style>

@php
    $statistiques = [
        ['label' => 'Établissements', 'value' => $totalEcoles, 'icon' => 'bi-buildings', 'color' => '#64748b'],
        ['label' => 'Actifs (+30 jours)', 'value' => $totalActifs, 'icon' => 'bi-check-circle', 'color' => '#16a34a'],
        ['label' => 'Expiration prochaine', 'value' => $totalExpirations, 'icon' => 'bi-clock-history', 'color' => '#d97706'],
        ['label' => 'Expirés', 'value' => $totalExpires, 'icon' => 'bi-calendar-x', 'color' => '#dc2626'],
        ['label' => 'Suspendus', 'value' => $totalSuspendus, 'icon' => 'bi-slash-circle', 'color' => '#dc2626'],
        ['label' => 'Sans expiration', 'value' => $totalSansExpiration, 'icon' => 'bi-infinity', 'color' => '#64748b'],
    ];

    $statuts = [
        'actif' => ['Actif', 'sub-active'],
        'bientot_expire' => ['Expiration prochaine', 'sub-warning'],
        'expire' => ['Expiré', 'sub-danger'],
        'suspendu' => ['Suspendu', 'sub-danger'],
        'sans_expiration' => ['Sans expiration', 'sub-neutral'],
    ];
@endphp

<div class="container-fluid py-3 subs">

    <div class="sub-hero">
        <h2>
            <i class="bi bi-calendar-check me-2"></i>
            Abonnements SaaS
        </h2>
        <p>
            Gérez les abonnements et les renouvellements EduManage.
        </p>
    </div>

    @if(session('success'))
        <div class="alert alert-success">
            <i class="bi bi-check-circle me-2"></i>
            {{ session('success') }}
        </div>
    @endif

    @if($errors->any())
        <div class="alert alert-danger">
            @foreach($errors->all() as $error)
                <div>{{ $error }}</div>
            @endforeach
        </div>
    @endif

    <div class="row g-3 mb-4">
        @foreach($statistiques as $item)
            <div class="col-6 col-md-4 col-xl-2">
                <div class="sub-card">
                    <div class="sub-icon" style="color: {{ $item['color'] }}">
                        <i class="bi {{ $item['icon'] }}"></i>
                    </div>
                    <div class="sub-stat">
                        {{ $item['value'] }}
                    </div>
                    <div class="sub-muted">
                        {{ $item['label'] }}
                    </div>
                </div>
            </div>
        @endforeach
    </div>

    <div class="sub-card mb-4">

        <h5 class="fw-bold mb-3">
            <i class="bi bi-funnel me-2"></i>
            Rechercher un abonnement
        </h5>

        <form method="GET"
              action="{{ route('super-admin.abonnements.index') }}">

            <div class="row g-3">

                <div class="col-md-6">
                    <input type="search"
                           name="search"
                           class="form-control"
                           placeholder="Nom, email ou identifiant..."
                           value="{{ $search }}">
                </div>

                <div class="col-md-4">
                    <select name="statut" class="form-select">
                        <option value="">Tous les statuts</option>

                        @foreach($statuts as $key => $item)
                            <option value="{{ $key }}"
                                @selected($statut === $key)>
                                {{ $item[0] }}
                            </option>
                        @endforeach

                    </select>
                </div>

                <div class="col-md-2">
                    <button class="btn btn-danger w-100">
                        <i class="bi bi-search me-1"></i>
                        Filtrer
                    </button>
                </div>

            </div>

        </form>

    </div>

    <div class="sub-card mb-4">

        <h5 class="fw-bold mb-3">
            <i class="bi bi-buildings me-2"></i>
            Abonnements des établissements
        </h5>

        @forelse($ecoles as $ecole)

            @php
                $etat = $ecole->statutAbonnement();
                $badge = $statuts[$etat];
                $jours = $ecole->joursRestants();
                $nouvelleDate = $ecole->prochaineExpiration();
            @endphp

            <div class="sub-school">

                <div class="d-flex flex-wrap justify-content-between gap-3">

                    <div>
                        <h5 class="fw-bold mb-1">
                            <i class="bi bi-building me-1"></i>
                            {{ $ecole->nom }}
                        </h5>

                        <div class="sub-muted">
                            {{ $ecole->email ?? 'Aucun email' }}
                            · ID {{ $ecole->id }}
                        </div>
                    </div>

                    <div>
                        <span class="sub-badge {{ $badge[1] }}">
                            {{ $badge[0] }}
                        </span>
                    </div>

                </div>

                <div class="row g-3 my-2">

                    <div class="col-md-4">
                        <div class="sub-date-box">
                            <div class="sub-muted">
                                Date d'expiration
                            </div>

                            <strong>
                                {{ $ecole->date_expiration?->format('d/m/Y') ?? 'Non définie' }}
                            </strong>
                        </div>
                    </div>

                    <div class="col-md-4">
                        <div class="sub-date-box">
                            <div class="sub-muted">
                                Durée restante
                            </div>

                            @if($jours === null)
                                <strong>Illimitée</strong>
                            @elseif($jours < 0)
                                <strong class="text-danger">
                                    Expiré depuis {{ abs($jours) }} jour(s)
                                </strong>
                            @elseif($jours === 0)
                                <strong>Aujourd'hui</strong>
                            @else
                                <strong>{{ $jours }} jour(s)</strong>
                            @endif

                        </div>
                    </div>

                    <div class="col-md-4">
                        <div class="sub-date-box">
                            <div class="sub-muted">
                                Renouvellements enregistrés
                            </div>

                            <strong>
                                {{ $ecole->abonnements_count }}
                            </strong>
                        </div>
                    </div>

                </div>

                @if($jours !== null && $jours >= 0 && $jours <= 30)
                    <div class="alert alert-warning py-2 small">
                        <i class="bi bi-exclamation-triangle me-1"></i>

                        @if($jours === 0)
                            Cet abonnement expire aujourd'hui.
                        @else
                            Cet abonnement expire dans {{ $jours }} jour(s).
                        @endif
                    </div>
                @endif

                <a class="sub-history mb-2"
                   href="{{ route('super-admin.abonnements.historique', $ecole->id) }}">
                    <i class="bi bi-clock-history"></i>
                    Historique
                </a>

                <a class="sub-history mb-2"
                   href="{{ route('super-admin.ecoles.edit', $ecole->id) }}">
                    <i class="bi bi-pencil"></i>
                    Modifier l'établissement
                </a>

                <details>

                    <summary class="sub-renew d-inline-block">
                        <i class="bi bi-calendar-plus me-1"></i>
                        Renouveler l'abonnement
                    </summary>

                    <div class="sub-renew-form">

                        <h5 class="fw-bold mb-3">
                            Renouvellement de l'abonnement
                        </h5>

                        <div class="alert alert-success">
                            Nouvelle date d'expiration :
                            <b id="expiration-preview-{{ $ecole->id }}">
    {{ $ecole->prochaineExpiration(1)->format('d/m/Y') }}
</b>
                        </div>

                        @if($etat === 'suspendu')
                            <div class="alert alert-warning small">
                                Cet établissement restera suspendu
                                après le renouvellement.
                                Réactivez-le séparément si nécessaire.
                            </div>
                        @endif

                        <form method="POST"
                              action="{{ route('super-admin.abonnements.renouveler', $ecole->id) }}"
                              onsubmit="return confirm('Confirmer le renouvellement de cet abonnement ?')">

                            @csrf

                            <input type="hidden"
                                   name="expiration_attendue"
                                   value="{{ $ecole->date_expiration?->format('Y-m-d') }}">

                            <div class="row g-3">

                                <div class="col-md-4">

    <label for="duree-{{ $ecole->id }}">
        Durée du renouvellement
    </label>

    <select name="duree_mois"
            id="duree-{{ $ecole->id }}"
            class="form-select"
            data-abonnement-duree
            data-ecole="{{ $ecole->id }}"
            required>

        @for($mois = 1; $mois <= 12; $mois++)

            <option value="{{ $mois }}"
                    data-expiration="{{ $ecole->prochaineExpiration($mois)->format('d/m/Y') }}"
                    @selected($mois === 1)>

                {{ $mois }} mois
                {{ $mois === 12 ? '(1 an)' : '' }}

            </option>

        @endfor

    </select>

</div>

<div class="col-md-4">
    <label>Montant payé (Ar)</label>

                                    <input type="number"
                                           name="montant"
                                           min="0"
                                           step="0.01"
                                           class="form-control"
                                           placeholder="Facultatif">
                                </div>

                                <div class="col-md-4">
                                    <label>Mode de paiement</label>

                                    <select name="mode_paiement"
                                            class="form-select">

                                        <option value="">Non renseigné</option>
                                        <option value="Espèces">Espèces</option>
                                        <option value="MVola">MVola</option>
                                        <option value="Orange Money">Orange Money</option>
                                        <option value="Airtel Money">Airtel Money</option>
                                        <option value="Virement bancaire">Virement bancaire</option>
                                        <option value="Chèque">Chèque</option>
                                        <option value="Autre">Autre</option>

                                    </select>
                                </div>

                                <div class="col-md-4">
                                    <label>Référence du paiement</label>

                                    <input type="text"
                                           name="reference_paiement"
                                           maxlength="255"
                                           class="form-control"
                                           placeholder="Facultatif">
                                </div>

                                <div class="col-12">
                                    <label>Observation</label>

                                    <textarea name="observation"
                                              maxlength="2000"
                                              rows="2"
                                              class="form-control"
                                              placeholder="Note facultative"></textarea>
                                </div>

                                <div class="col-12">
                                    <div class="form-check">

                                        <input type="checkbox"
                                               class="form-check-input"
                                               name="confirmation"
                                               value="1"
                                               id="confirm-{{ $ecole->id }}"
                                               required>

                                        <label class="form-check-label"
                                               for="confirm-{{ $ecole->id }}">

                                            Je confirme le renouvellement
                                            de cet abonnement pour la durée sélectionnée.

                                        </label>

                                    </div>
                                </div>

                                <div class="col-12">
                                    <button type="submit"
                                            class="sub-renew">

                                        <i class="bi bi-check-circle me-1"></i>
                                        Confirmer le renouvellement

                                    </button>
                                </div>

                            </div>

                        </form>

                    </div>

                </details>

            </div>

        @empty

            <div class="sub-empty">
                <i class="bi bi-calendar-x fs-1"></i>
                <p class="mt-3">Aucun établissement trouvé.</p>
            </div>

        @endforelse

        <div class="mt-4">
            {{ $ecoles->links('pagination::bootstrap-5') }}
        </div>

    </div>

    <div class="sub-card">

        <h5 class="fw-bold mb-3">
            <i class="bi bi-clock-history me-2"></i>
            Derniers renouvellements
        </h5>

        <div class="table-responsive">

            <table class="table align-middle">

                <thead>
                    <tr>
                        <th>Établissement</th>
                        <th>Date</th>
                        <th>Durée</th>
                        <th>Montant</th>
                        <th>Expiration</th>
                    </tr>
                </thead>

                <tbody>

                    @forelse($historique as $item)

                        <tr>
                            <td>{{ $item->ecole?->nom ?? 'Indisponible' }}</td>

                            <td>{{ $item->created_at->format('d/m/Y') }}</td>

                            <td>{{ $item->duree_mois }} mois</td>

                            <td>
                                {{ $item->montant !== null
                                    ? number_format((float) $item->montant, 2, ',', ' ') . ' Ar'
                                    : 'Non renseigné' }}
                            </td>

                            <td>
                                {{ $item->nouvelle_expiration->format('d/m/Y') }}
                            </td>
                        </tr>

                    @empty

                        <tr>
                            <td colspan="5" class="text-center py-4">
                                Aucun renouvellement enregistré.
                            </td>
                        </tr>

                    @endforelse

                </tbody>

            </table>

        </div>

    </div>

</div>

<script>
    document.addEventListener('DOMContentLoaded', function () {

        document.querySelectorAll('[data-abonnement-duree]')
            .forEach(function (select) {

                function actualiserExpiration() {

                    const option = select.options[select.selectedIndex];

                    const preview = document.getElementById(
                        'expiration-preview-' + select.dataset.ecole
                    );

                    if (preview && option) {
                        preview.textContent = option.dataset.expiration;
                    }
                }

                select.addEventListener(
                    'change',
                    actualiserExpiration
                );

                actualiserExpiration();
            });
    });
</script>

@endsection