@extends('layouts.app')

@section('content')
<div class="container-fluid py-4">

    <div class="mb-4">
        <h2 class="fw-bold">
            <i class="bi bi-file-earmark-medical text-primary me-2"></i>
            Mes bulletins scolaires
        </h2>
        <p class="text-muted">
            Retrouvez les bulletins enregistrés pour votre dossier.
        </p>
    </div>

    @if($bulletins->isEmpty())

        <div class="card border-0 shadow-sm rounded-4">
            <div class="card-body text-center py-5">
                <i class="bi bi-file-earmark-x fs-1 text-muted"></i>
                <p class="text-muted mt-3 mb-0">
                    Aucun bulletin disponible pour le moment.
                </p>
            </div>
        </div>

    @else

        <div class="row g-4">

            @foreach($bulletins as $bulletin)
                <div class="col-12 col-md-6 col-xl-4">

                    <div class="card border-0 shadow-sm rounded-4 h-100">
                        <div class="card-body p-4">

                            <div class="d-flex justify-content-between align-items-center mb-3">
                                <strong>Bulletin #{{ $bulletin->id }}</strong>
                                <span class="badge bg-success">Disponible</span>
                            </div>

                            <div class="mb-3">
                                @forelse($bulletin->periode_noms as $periodeNom)
                                    <span class="badge bg-light text-dark border me-1 mb-1">
                                        {{ $periodeNom }}
                                    </span>
                                @empty
                                    <span class="text-muted small">
                                        Période non précisée
                                    </span>
                                @endforelse
                            </div>

                            @if($bulletin->image_src)
                                <a href="{{ route('eleve.bulletins.show', $bulletin->id) }}">
                                    <img
                                        src="{{ $bulletin->image_src }}"
                                        alt="Mon bulletin scolaire"
                                        class="img-fluid rounded border"
                                        style="width:100%; max-height:350px; object-fit:contain;"
                                    >
                                </a>

                                <a href="{{ route('eleve.bulletins.show', $bulletin->id) }}"
                                   class="btn btn-outline-primary w-100 mt-3">
                                    Consulter le bulletin
                                </a>
                            @else
                                <div class="alert alert-warning">
                                    Image du bulletin indisponible.
                                </div>
                            @endif

                            <div class="text-muted small mt-3">
                                Enregistré le :
                                {{ $bulletin->created_at?->format('d/m/Y') }}
                            </div>

                        </div>
                    </div>

                </div>
            @endforeach

        </div>

    @endif

</div>
@endsection