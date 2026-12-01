@extends('layouts.app')

@section('content')
<div class="container-fluid py-4">

    <div class="mb-4">
        <h2 class="fw-bold">
            <i class="bi bi-mortarboard-fill text-primary me-2"></i>
            Mon espace élève
        </h2>
        <p class="text-muted">
            Bienvenue dans votre espace scolaire personnel.
        </p>
    </div>

    <div class="card border-0 shadow-sm rounded-4 mb-4">
        <div class="card-body p-4">
            <h4 class="fw-bold mb-2">
                {{ $eleve->prenom }} {{ $eleve->nom }}
            </h4>

            <div class="text-muted">
                Matricule : {{ $eleve->matricule ?? 'Non renseigné' }}
            </div>

            <div class="text-muted">
                Classe : {{ $eleve->classe->nom ?? 'Non renseignée' }}
            </div>
        </div>
    </div>

    <div class="row g-4 mb-4">

        <div class="col-12 col-md-6">
            <div class="card border-0 shadow-sm rounded-4 h-100">
                <div class="card-body p-4">
                    <div class="text-muted mb-2">Mes notes</div>
                    <h2 class="fw-bold">{{ $totalNotes }}</h2>
                    <a href="{{ route('eleve.notes') }}"
                       class="btn btn-outline-primary mt-2">
                        Consulter mes notes
                    </a>
                </div>
            </div>
        </div>

        <div class="col-12 col-md-6">
            <div class="card border-0 shadow-sm rounded-4 h-100">
                <div class="card-body p-4">
                    <div class="text-muted mb-2">Mes bulletins</div>
                    <h2 class="fw-bold">{{ $totalBulletins }}</h2>
                    <a href="{{ route('eleve.bulletins.index') }}"
                       class="btn btn-outline-primary mt-2">
                        Consulter mes bulletins
                    </a>
                </div>
            </div>
        </div>

    </div>

</div>
@endsection