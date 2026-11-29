@extends('layouts.app')

@section('content')

    <div class="container-fluid py-4">

        {{-- EN-TÊTE --}}
        <div class="d-flex flex-wrap justify-content-between align-items-center mb-4 gap-3">

            <div>
                <h2 class="fw-bold">
                    <i class="fas fa-futbol me-2 text-primary"></i>
                    Activités parascolaires
                </h2>

                <p class="text-muted mb-0">
                    Découvrez les activités proposées par notre établissement
                    et demandez directement l'inscription de vos enfants.
                </p>
            </div>

            <a href="{{ route('parent.activites.demandes') }}" class="btn btn-outline-primary">
                <i class="fas fa-clipboard-list me-2"></i>
                Mes demandes d'inscription
            </a>

        </div>

        {{-- MESSAGES --}}
        @if (session('success'))
            <div class="alert alert-success alert-dismissible fade show shadow-sm">
                <i class="fas fa-check-circle me-2"></i>
                {{ session('success') }}
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
        @endif

        @if ($errors->any())
            <div class="alert alert-danger shadow-sm">
                <div class="fw-bold mb-2">
                    <i class="fas fa-exclamation-circle me-2"></i>
                    Impossible d'envoyer la demande.
                </div>

                <ul class="mb-0">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        {{-- ANNÉE SCOLAIRE --}}
        <div class="card shadow-sm border-0 mb-4">
            <div class="card-body">
                <div class="d-flex align-items-center">

                    <i class="fas fa-calendar-alt fa-2x text-primary me-3"></i>

                    <div>
                        <h6 class="fw-bold mb-1">Année scolaire active</h6>

                        @if ($anneeActive)
                            <span class="text-success fw-semibold">
                                {{ $anneeActive->nom }}
                            </span>
                        @else
                            <span class="text-danger">
                                Aucune année scolaire active.
                            </span>
                        @endif
                    </div>

                </div>
            </div>
        </div>

        {{-- INFORMATIONS --}}
        <div class="alert alert-info border-0 shadow-sm mb-4">
            <i class="fas fa-info-circle me-2"></i>
            Sélectionnez votre enfant dans la fiche de l'activité souhaitée,
            puis cliquez sur « Demander l'inscription ».
            Votre demande sera transmise à l'administration pour validation.
        </div>

        {{-- LISTE DES ACTIVITÉS --}}
        <div class="row">

            @forelse($activites as $activite)
                <div class="col-md-6 col-xl-4 mb-4">

                    <div class="card shadow-sm border-0 h-100">

                        {{-- INFORMATIONS ACTIVITÉ --}}
                        <div class="card-body">

                            <div class="d-flex justify-content-between align-items-center mb-3">

                                <span class="badge bg-primary">
                                    {{ $activite->categorie ?? 'Activité' }}
                                </span>

                                <i class="fas fa-running fa-2x text-primary"></i>

                            </div>

                            <h5 class="fw-bold">
                                {{ $activite->nom }}
                            </h5>

                            <p class="text-muted">
                                {{ $activite->description ?? 'Aucune description disponible.' }}
                            </p>

                            <hr>

                            {{-- TARIF --}}
                            <p class="mb-3">
                                <i class="fas fa-money-bill-wave text-success me-2"></i>
                                <strong>Tarif indicatif :</strong><br>

                                @if ($activite->tarif_indicatif !== null)
                                    <span class="fw-semibold text-success">
                                        {{ number_format((float) $activite->tarif_indicatif, 0, ',', ' ') }} Ar
                                    </span>
                                @else
                                    À confirmer auprès de l'administration
                                @endif
                            </p>

                            {{-- PÉRIODICITÉ --}}
                            @if ($activite->periodicite)
                                <p class="mb-3">
                                    <i class="fas fa-clock text-primary me-2"></i>
                                    <strong>Périodicité :</strong>
                                    {{ $activite->periodicite }}
                                </p>
                            @endif

                            {{-- JOURS --}}
                            @if (!empty($activite->jours))
                                <p class="mb-3">
                                    <i class="fas fa-calendar-day text-primary me-2"></i>
                                    <strong>Jours :</strong>
                                    {{ implode(', ', $activite->jours) }}
                                </p>
                            @endif

                            {{-- HORAIRES --}}
                            @if ($activite->heure_debut && $activite->heure_fin)
                                <p class="mb-0">
                                    <i class="fas fa-hourglass-half text-primary me-2"></i>
                                    <strong>Horaires :</strong>
                                    {{ substr($activite->heure_debut, 0, 5) }}
                                    -
                                    {{ substr($activite->heure_fin, 0, 5) }}
                                </p>
                            @endif

                        </div>

                        {{-- FORMULAIRE DE DEMANDE --}}
                        <div class="card-footer bg-light border-0 p-3">

                            @if ($anneeActive && $parent->eleves->isNotEmpty())
                                <form method="POST" action="{{ route('parent.activites.store') }}">

                                    @csrf

                                    <input type="hidden" name="activite_parascolaire_id" value="{{ $activite->id }}">

                                    <label class="form-label fw-semibold">
                                        <i class="fas fa-user-graduate text-primary me-1"></i>
                                        Choisir votre enfant
                                    </label>

                                    <select name="eleve_id" class="form-select mb-3" required>

                                        <option value="">
                                            -- Sélectionner un enfant --
                                        </option>

                                        @foreach ($parent->eleves as $eleve)
                                            <option value="{{ $eleve->id }}"
                                                {{ old('eleve_id') == $eleve->id ? 'selected' : '' }}>
                                                {{ $eleve->prenom }} {{ $eleve->nom }}
                                            </option>
                                        @endforeach

                                    </select>

                                    <button type="submit" class="btn btn-primary w-100">

                                        <i class="fas fa-paper-plane me-2"></i>
                                        Demander l'inscription

                                    </button>

                                </form>
                            @elseif(!$anneeActive)
                                <div class="alert alert-warning mb-0">
                                    <i class="fas fa-exclamation-triangle me-1"></i>
                                    Aucune année scolaire active.
                                </div>
                            @else
                                <div class="alert alert-info mb-0">
                                    <i class="fas fa-info-circle me-1"></i>
                                    Aucun enfant n'est associé à votre compte.
                                </div>
                            @endif

                        </div>

                    </div>

                </div>

            @empty

                <div class="col-12">
                    <div class="alert alert-info shadow-sm">
                        <i class="fas fa-info-circle me-2"></i>
                        Aucune activité parascolaire n'est actuellement disponible.
                    </div>
                </div>
            @endforelse

        </div>

    </div>

@endsection
