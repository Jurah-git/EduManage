@extends('layouts.app')

@section('content')
<div class="container-fluid py-4">
    <div class="mb-4">
        <h2 class="fw-bold"><i class="bi bi-book-half text-primary me-2"></i>Catalogue de la bibliothèque</h2>
        <p class="text-muted">Consultez les livres et manuels proposés par votre établissement.</p>
    </div>

    <div class="card border-0 shadow-sm rounded-4 mb-4">
        <div class="card-body p-3">
            <form method="GET" action="{{ route('eleve.bibliotheque') }}" class="row g-2 align-items-end">
                <div class="col-12 col-md-4">
                    <label class="form-label fw-semibold">Recherche</label>
                    <input type="search" name="recherche" class="form-control"
                           value="{{ request('recherche') }}"
                           placeholder="Titre, auteur, matière, ISBN...">
                </div>

                <div class="col-6 col-md-2">
                    <label class="form-label fw-semibold">Langue</label>
                    <select name="langue" class="form-select">
                        <option value="">Toutes</option>
                        @foreach(['Malagasy', 'Français', 'Anglais', 'Autre'] as $langue)
                            <option value="{{ $langue }}" @selected(request('langue') === $langue)>
                                {{ $langue }}
                            </option>
                        @endforeach
                    </select>
                </div>

                <div class="col-6 col-md-2">
                    <label class="form-label fw-semibold">Niveau</label>
                    <select name="niveau" class="form-select">
                        <option value="">Tous</option>
                        @foreach(['6e', '5e', '4e', '3e', 'Seconde', 'Première', 'Terminale', 'Collège', 'Lycée'] as $niveau)
                            <option value="{{ $niveau }}" @selected(request('niveau') === $niveau)>
                                {{ $niveau }}
                            </option>
                        @endforeach
                    </select>
                </div>

                <div class="col-6 col-md-2">
                    <label class="form-label fw-semibold">Matière</label>
                    <select name="matiere" class="form-select">
                        <option value="">Toutes</option>
                        @foreach(['Mathématiques', 'Histoire-Géographie', 'Physique-Chimie', 'SVT', 'Français', 'Malagasy', 'Anglais', 'Informatique', 'Philosophie', 'Autre'] as $matiere)
                            <option value="{{ $matiere }}" @selected(request('matiere') === $matiere)>
                                {{ $matiere }}
                            </option>
                        @endforeach
                    </select>
                </div>

                <div class="col-6 col-md-2">
                    <label class="form-label fw-semibold">Type</label>
                    <select name="type_ouvrage" class="form-select">
                        <option value="">Tous</option>
                        @foreach(['Roman', 'Nouvelle', 'Poésie', 'Théâtre', 'Manuel scolaire', 'Dictionnaire', 'Encyclopédie', 'Autre'] as $type)
                            <option value="{{ $type }}" @selected(request('type_ouvrage') === $type)>
                                {{ $type }}
                            </option>
                        @endforeach
                    </select>
                </div>

                <div class="col-12 d-flex flex-wrap gap-2">
                    <button class="btn btn-primary">
                        <i class="bi bi-search me-1"></i> Rechercher
                    </button>
                    <a href="{{ route('eleve.bibliotheque') }}" class="btn btn-outline-secondary">
                        <i class="bi bi-arrow-counterclockwise me-1"></i> Réinitialiser
                    </a>
                    <a href="{{ route('eleve.bibliotheque.emprunts') }}" class="btn btn-outline-primary ms-md-auto rounded-3">
                        <i class="bi bi-journal-arrow-up me-1"></i> Mes emprunts
                    </a>
                </div>
            </form>
        </div>
    </div>

    <div class="row g-3">
        @forelse($livres as $livre)
            <div class="col-12 col-md-6 col-xl-4">
                <div class="card border-0 shadow-sm rounded-4 h-100">
                    <div class="card-body p-4">
                        <div class="d-flex justify-content-between align-items-start gap-2 mb-3">
                            <span class="badge text-bg-primary">
                                {{ $livre->categorie->nom ?? 'Général' }}
                            </span>

                            @if($livre->quantite_totale == 0)
                                <span class="badge text-bg-info">Référence catalogue</span>
                            @elseif($livre->quantite_disponible > 0)
                                <span class="badge text-bg-success">Disponible</span>
                            @else
                                <span class="badge text-bg-secondary">Indisponible</span>
                            @endif
                        </div>

                        <h5 class="fw-bold">{{ $livre->titre }}</h5>

                        <p class="text-muted mb-3">
                            <i class="bi bi-person me-1"></i>{{ $livre->auteur }}
                        </p>

                        @if($livre->langue)
                            <p class="small mb-1">
                                <strong>Langue :</strong> {{ $livre->langue }}
                            </p>
                        @endif

                        @if($livre->matiere)
                            <p class="small mb-1">
                                <strong>Matière :</strong> {{ $livre->matiere }}
                            </p>
                        @endif

                        @if($livre->niveau)
                            <p class="small mb-1">
                                <strong>Niveau :</strong> {{ $livre->niveau }}
                            </p>
                        @endif

                        @if($livre->type_ouvrage)
                            <p class="small mb-1">
                                <strong>Type :</strong> {{ $livre->type_ouvrage }}
                            </p>
                        @endif

                        @if($livre->editeur)
                            <p class="small text-muted mb-1">Éditeur : {{ $livre->editeur }}</p>
                        @endif

                        @if($livre->annee_publication)
                            <p class="small text-muted mb-1">Année : {{ $livre->annee_publication }}</p>
                        @endif

                        <div class="mt-3 pt-3 border-top d-flex justify-content-between">
                            <span class="text-muted small">Exemplaires disponibles</span>
                            <strong>{{ $livre->quantite_disponible }}</strong>
                        </div>

                        @if($livre->fichier_pdf && $livre->lecture_en_ligne)
                            <div class="mt-3">
                                <a
                                    href="{{ route('eleve.bibliotheque.lecture', $livre) }}"
                                    class="btn btn-primary rounded-3 w-100"
                                    target="_blank"
                                    rel="noopener"
                                >
                                    <i class="bi bi-book-half me-2"></i>
                                    Lire le livre
                                </a>
                                @if($livre->nombre_pages)
                                    <small class="text-muted d-block text-center mt-2">
                                        {{ $livre->nombre_pages }} pages
                                    </small>
                                @endif
                            </div>
                        @endif
                    </div>
                </div>
            </div>
        @empty
            <div class="col-12">
                <div class="card border-0 shadow-sm rounded-4">
                    <div class="card-body text-center py-5 text-muted">
                        <i class="bi bi-search fs-1 d-block mb-2"></i>
                        Aucun livre ne correspond à votre recherche.
                    </div>
                </div>
            </div>
        @endforelse
    </div>

    @if($livres->hasPages())
        <div class="mt-4">{{ $livres->links() }}</div>
    @endif
</div>
@endsection