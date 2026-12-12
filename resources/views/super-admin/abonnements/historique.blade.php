@extends('super-admin.layouts.app')

@section('title', 'Historique des abonnements')
@section('page-heading', 'Historique des renouvellements')

@section('content')

<style>
    .ah {
        --ah-card: #ffffff;
        --ah-text: #172033;
        --ah-muted: #64748b;
        --ah-border: #e2e8f0;
        --ah-soft: #f8fafc;
        color: var(--ah-text);
    }

    html[data-theme="dark"] .ah {
        --ah-card: #182235;
        --ah-text: #f1f5f9;
        --ah-muted: #aebdd0;
        --ah-border: #35445b;
        --ah-soft: #111827;
    }

    .ah .ah-hero {
        background: linear-gradient(120deg, #71152a, #b4233c);
        border-radius: 20px;
        padding: 28px;
        color: #ffffff;
    }

    .ah .ah-hero h2 {
        color: #ffffff !important;
        font-weight: 800;
    }

    .ah .ah-hero p {
        color: #ffe4e6 !important;
    }

    .ah .ah-card {
        background: var(--ah-card);
        color: var(--ah-text);
        border: 1px solid var(--ah-border);
        border-radius: 16px;
        padding: 22px;
    }

    .ah .ah-label {
        color: var(--ah-muted) !important;
        font-size: 12px;
        margin-bottom: 5px;
    }

    .ah .ah-value {
        color: var(--ah-text) !important;
        font-weight: 700;
        overflow-wrap: anywhere;
    }

    .ah .ah-detail {
        background: var(--ah-soft);
        border: 1px solid var(--ah-border);
        border-radius: 10px;
        padding: 12px;
        height: 100%;
    }

    .ah h4,
    .ah h5 {
        color: var(--ah-text) !important;
    }

    .ah .ah-back {
        display: inline-block;
        color: #ffffff !important;
        border: 1px solid rgba(255,255,255,.5);
        border-radius: 10px;
        padding: 10px 15px;
        text-decoration: none;
    }
</style>

<div class="container-fluid py-3 ah">

    <div class="ah-hero mb-4">

        <h2>
            <i class="bi bi-clock-history me-2"></i>
            Historique des abonnements
        </h2>

        <p>
            {{ $etablissementHistorique->nom }} · Établissement #{{ $etablissementHistorique->id }}
        </p>

        <a href="{{ route('super-admin.abonnements.index') }}"
           class="ah-back">
            <i class="bi bi-arrow-left me-1"></i>
            Retour aux abonnements
        </a>

    </div>

    <div class="ah-card mb-4">

        <div class="row g-3">

            <div class="col-md-4">
                <div class="ah-detail">

                    <div class="ah-label">Établissement</div>

                    <div class="ah-value">
                        {{ $etablissementHistorique->nom }}
                    </div>

                </div>
            </div>

            <div class="col-md-4">
                <div class="ah-detail">

                    <div class="ah-label">Expiration actuelle</div>

                    <div class="ah-value">
                        {{ $etablissementHistorique->date_expiration?->format('d/m/Y') ?? 'Non définie' }}
                    </div>

                </div>
            </div>

            <div class="col-md-4">
                <div class="ah-detail">

                    <div class="ah-label">Nombre de renouvellements</div>

                    <div class="ah-value">
                        {{ $abonnements->total() }}
                    </div>

                </div>
            </div>

        </div>

    </div>

    @forelse($abonnements as $abonnement)

        <div class="ah-card mb-3">

            <div class="d-flex justify-content-between flex-wrap gap-2 mb-3">

                <h5 class="fw-bold">
                    <i class="bi bi-calendar-check me-1"></i>
                    Renouvellement #{{ $abonnement->id }}
                </h5>

                <span class="badge bg-success">
                    {{ $abonnement->duree_mois }} mois
                </span>

            </div>

            <div class="row g-3">

                @php
                    $details = [
                        'Date du renouvellement' => $abonnement->created_at->format('d/m/Y H:i'),

                        'Ancienne expiration' => $abonnement->ancienne_expiration?->format('d/m/Y') ?? 'Non définie',

                        'Nouvelle expiration' => $abonnement->nouvelle_expiration->format('d/m/Y'),

                        'Montant enregistré' => $abonnement->montant !== null
                            ? number_format((float) $abonnement->montant, 2, ',', ' ') . ' Ar'
                            : 'Non renseigné',

                        'Mode de paiement' => $abonnement->mode_paiement ?? 'Non renseigné',

                        'Référence' => $abonnement->reference_paiement ?? 'Non renseignée',

                        'Enregistré par' => $abonnement->superAdmin?->name ?? 'Compte indisponible',

                        'Observation' => $abonnement->observation ?? 'Aucune observation',
                    ];
                @endphp

                @foreach($details as $label => $value)

                    <div class="col-md-6 col-xl-3">

                        <div class="ah-detail">

                            <div class="ah-label">
                                {{ $label }}
                            </div>

                            <div class="ah-value">
                                {{ $value }}
                            </div>

                        </div>

                    </div>

                @endforeach

            </div>

        </div>

    @empty

        <div class="ah-card text-center py-5">

            <i class="bi bi-clock-history fs-1"></i>

            <h5 class="mt-3">Aucun renouvellement</h5>

            <div class="ah-label">
                Aucun renouvellement n'a encore été enregistré
                pour cet établissement.
            </div>

        </div>

    @endforelse

    <div class="mt-4">
        {{ $abonnements->links('pagination::bootstrap-5') }}
    </div>

</div>

@endsection