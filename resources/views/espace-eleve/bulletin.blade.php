@extends('layouts.app')

@section('content')
<div class="container-fluid py-4">

    <div class="d-flex justify-content-between align-items-center flex-wrap gap-3 mb-4">

        <div>
            <h2 class="fw-bold">
                <i class="bi bi-file-earmark-medical text-primary me-2"></i>
                Mon bulletin #{{ $bulletin->id }}
            </h2>

            <p class="text-muted mb-0">
                {{ $eleve->prenom }} {{ $eleve->nom }}
            </p>
        </div>

        <a href="{{ route('eleve.bulletins.download', $bulletin->id) }}"
           class="btn btn-primary">
            <i class="bi bi-download me-2"></i>
            Télécharger
        </a>

    </div>

    <div class="card border-0 shadow-sm rounded-4">
        <div class="card-body p-3 p-md-4">

            <div class="mb-3">
                @forelse($bulletin->periode_noms as $periodeNom)
                    <span class="badge bg-light text-dark border me-1">
                        {{ $periodeNom }}
                    </span>
                @empty
                    <span class="text-muted">
                        Période non précisée
                    </span>
                @endforelse
            </div>

            @if($bulletin->image_src)
                <img
                    src="{{ $bulletin->image_src }}"
                    alt="Mon bulletin scolaire"
                    class="img-fluid rounded border d-block mx-auto"
                    style="max-height:1000px; width:100%; object-fit:contain;"
                >
            @else
                <div class="alert alert-warning">
                    Image du bulletin indisponible.
                </div>
            @endif

        </div>
    </div>

    <a href="{{ route('eleve.bulletins.index') }}"
       class="btn btn-outline-secondary mt-3">
        <i class="bi bi-arrow-left me-2"></i>
        Retour à mes bulletins
    </a>

</div>
@endsection