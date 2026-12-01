@extends('layouts.app')

@section('content')

<div class="container-fluid py-4">

    <div class="d-flex flex-wrap justify-content-between align-items-center gap-3 mb-4">

        <div>
            <div class="d-flex align-items-center gap-2 mb-2">
                <i class="bi bi-book-half text-primary fs-3"></i>
                <span class="badge text-bg-primary">Bibliothèque numérique</span>
            </div>

            <h2 class="fw-bold mb-1">{{ $livre->titre }}</h2>

            <p class="text-muted mb-0">
                <i class="bi bi-person me-1"></i>
                {{ $livre->auteur }}
            </p>
        </div>

        <a href="{{ route('eleve.bibliotheque') }}"
           class="btn btn-outline-secondary rounded-3">
            <i class="bi bi-arrow-left me-2"></i>
            Retour au catalogue
        </a>

    </div>

    <div class="card border-0 shadow-sm rounded-4 overflow-hidden">

        <div class="card-header bg-dark text-white py-3">
            <div class="d-flex flex-wrap justify-content-between align-items-center gap-2">

                <div>
                    <i class="bi bi-file-earmark-pdf me-2"></i>
                    Lecteur PDF
                </div>

                @if($livre->nombre_pages)
                    <span class="badge bg-secondary">
                        {{ $livre->nombre_pages }} pages
                    </span>
                @endif

            </div>
        </div>

        <div class="card-body p-0">

            <iframe
                src="{{ route('eleve.bibliotheque.lire', $livre) }}#toolbar=1&navpanes=1&scrollbar=1&view=FitH"
                title="Lecture du livre : {{ $livre->titre }}"
                style="display:block; width:100%; height:calc(100vh - 230px); min-height:650px; border:0;"
                loading="eager"
                referrerpolicy="same-origin">
            </iframe>

        </div>
    </div>

    <div class="text-muted small mt-3">
        <i class="bi bi-info-circle me-1"></i>
        Utilisez les commandes du lecteur PDF pour naviguer dans les pages
        et ajuster le zoom.
    </div>

</div>

@endsection