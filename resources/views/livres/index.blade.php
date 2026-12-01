@extends('layouts.app')

@section('content')
<div class="container-fluid py-4">
    <div class="d-flex flex-wrap justify-content-between align-items-center gap-3 mb-4">
        <div>
            <h2 class="fw-bold mb-1"><i class="bi bi-book-half me-2 text-primary"></i>Gestion des livres</h2>
            <p class="text-muted mb-0">Catalogue et gestion des exemplaires de la bibliothèque.</p>
        </div>
        <div class="d-flex gap-2">
            <a href="{{ route('categories-livres.index') }}" class="btn btn-outline-secondary rounded-3">
                <i class="bi bi-tags me-1"></i> Catégories
            </a>
            <a href="{{ route('livres.create') }}" class="btn btn-primary rounded-3">
                <i class="bi bi-plus-lg me-1"></i> Ajouter un livre
            </a>
        </div>
    </div>

    @if(session('success'))
        <div class="alert alert-success alert-dismissible fade show rounded-3">{{ session('success') }}<button class="btn-close" data-bs-dismiss="alert"></button></div>
    @endif
    @if(session('error'))
        <div class="alert alert-danger alert-dismissible fade show rounded-3">{{ session('error') }}<button class="btn-close" data-bs-dismiss="alert"></button></div>
    @endif

    <div class="card border-0 shadow-sm rounded-4 mb-4">
        <div class="card-body p-3">
            <form method="GET" action="{{ route('livres.index') }}" class="row g-2 align-items-end">
                <div class="col-12 col-md-4">
                    <label class="form-label fw-semibold">Recherche</label>
                    <input type="text" name="recherche" class="form-control" value="{{ request('recherche') }}" placeholder="Titre, auteur, ISBN, langue, matière...">
                </div>
                <div class="col-12 col-md-2">
                    <label class="form-label fw-semibold">Catégorie</label>
                    <select name="categorie_id" class="form-select">
                        <option value="">Toutes</option>
                        @foreach($categories as $categorie)
                            <option value="{{ $categorie->id }}" @selected(request('categorie_id') == $categorie->id)>{{ $categorie->nom }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="col-12 col-md-2">
                    <label class="form-label fw-semibold">Langue</label>
                    <select name="langue" class="form-select">
                        <option value="">Toutes</option>
                        @foreach(['Malagasy', 'Français', 'Anglais', 'Autre'] as $langue)
                            <option value="{{ $langue }}" @selected(request('langue') === $langue)>{{ $langue }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="col-12 col-md-2">
                    <label class="form-label fw-semibold">Niveau</label>
                    <select name="niveau" class="form-select">
                        <option value="">Tous</option>
                        @foreach(['6e', '5e', '4e', '3e', 'Seconde', 'Première', 'Terminale', 'Collège', 'Lycée'] as $niveau)
                            <option value="{{ $niveau }}" @selected(request('niveau') === $niveau)>{{ $niveau }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="col-12 col-md-2">
                    <label class="form-label fw-semibold">État</label>
                    <select name="statut" class="form-select">
                        <option value="">Tous</option>
                        <option value="actif" @selected(request('statut') === 'actif')>Actifs</option>
                        <option value="inactif" @selected(request('statut') === 'inactif')>Désactivés</option>
                    </select>
                </div>
                <div class="col-12 col-md-3">
                    <label class="form-label fw-semibold">Matière</label>
                    <select name="matiere" class="form-select">
                        <option value="">Toutes les matières</option>
                        @foreach(['Mathématiques', 'Histoire-Géographie', 'Physique-Chimie', 'SVT', 'Français', 'Malagasy', 'Anglais', 'Informatique', 'Philosophie', 'Autre'] as $matiere)
                            <option value="{{ $matiere }}" @selected(request('matiere') === $matiere)>{{ $matiere }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="col-12 col-md-3">
                    <label class="form-label fw-semibold">Type d'ouvrage</label>
                    <select name="type_ouvrage" class="form-select">
                        <option value="">Tous les types</option>
                        @foreach(['Roman', 'Nouvelle', 'Poésie', 'Théâtre', 'Manuel scolaire', 'Dictionnaire', 'Encyclopédie', 'Autre'] as $type)
                            <option value="{{ $type }}" @selected(request('type_ouvrage') === $type)>{{ $type }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="col-12 col-md-3 d-flex gap-2">
                    <button class="btn btn-primary flex-fill"><i class="bi bi-search"></i> Filtrer</button>
                    <a href="{{ route('livres.index') }}" class="btn btn-outline-secondary" title="Réinitialiser"><i class="bi bi-arrow-counterclockwise"></i></a>
                </div>
            </form>
        </div>
    </div>

    <div class="card border-0 shadow-sm rounded-4">
        <div class="card-header bg-transparent border-0 p-4 pb-0 d-flex justify-content-between">
            <h5 class="fw-bold mb-0">Catalogue des livres</h5>
            <span class="badge text-bg-primary">{{ $livres->total() }} livre(s)</span>
        </div>
        <div class="card-body p-0">
            <div class="table-responsive">
                <table class="table table-hover align-middle mb-0">
                    <thead class="table-light">
                        <tr>
                            <th class="ps-4">Livre</th>
                            <th>Classification</th>
                            <th>Catégorie</th>
                            <th>ISBN</th>
                            <th>Disponibilité</th>
                            <th>État</th>
                            <th class="text-end pe-4">Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                    @forelse($livres as $livre)
                        <tr>
                            <td class="ps-4">
                                <div class="fw-semibold">{{ $livre->titre }}</div>
                                <small class="text-muted">{{ $livre->auteur }}</small>
                            </td>
                            <td>
                                <div>{{ $livre->matiere ?: '—' }}</div>
                                <small class="text-muted">{{ $livre->langue ?: 'Langue non précisée' }} · {{ $livre->niveau ?: 'Tous niveaux' }}</small>
                                @if($livre->type_ouvrage)
                                    <div><small class="text-muted">{{ $livre->type_ouvrage }}</small></div>
                                @endif
                            </td>
                            <td>{{ $livre->categorie->nom ?? 'Non classé' }}</td>
                            <td><small>{{ $livre->isbn ?: '—' }}</small></td>
                            <td>
                                <span class="fw-semibold">{{ $livre->quantite_disponible }}</span>
                                <span class="text-muted">/ {{ $livre->quantite_totale }}</span>
                            </td>
                            <td>
                                @if($livre->actif)
                                    <span class="badge text-bg-success">Actif</span>
                                @else
                                    <span class="badge text-bg-secondary">Désactivé</span>
                                @endif
                            </td>
                            <td class="text-end pe-4">
                                <div class="d-inline-flex gap-1">
                                    <a href="{{ route('livres.show', $livre) }}" class="btn btn-sm btn-outline-info" title="Détails"><i class="bi bi-eye"></i></a>
                                    <a href="{{ route('livres.edit', $livre) }}" class="btn btn-sm btn-outline-primary" title="Modifier"><i class="bi bi-pencil"></i></a>
                                    <form method="POST" action="{{ route('livres.destroy', $livre) }}" onsubmit="return confirm('Confirmer la suppression de ce livre ?')">
                                        @csrf @method('DELETE')
                                        <button class="btn btn-sm btn-outline-danger" title="Supprimer"><i class="bi bi-trash"></i></button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr><td colspan="7" class="text-center py-5 text-muted"><i class="bi bi-inbox fs-2 d-block mb-2"></i>Aucun livre trouvé.</td></tr>
                    @endforelse
                    </tbody>
                </table>
            </div>
        </div>
        @if($livres->hasPages())
            <div class="card-footer bg-transparent border-0 p-3">{{ $livres->links() }}</div>
        @endif
    </div>
</div>
@endsection