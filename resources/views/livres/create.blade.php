@extends('layouts.app')

@section('content')
<div class="container-fluid py-4">
    <div class="mb-4">
        <a href="{{ route('livres.index') }}" class="text-decoration-none"><i class="bi bi-arrow-left"></i> Retour au catalogue</a>
        <h2 class="fw-bold mt-3"><i class="bi bi-plus-circle text-primary me-2"></i>Ajouter un livre</h2>
        <p class="text-muted">Renseignez les informations bibliographiques et scolaires de l'ouvrage.</p>
    </div>

    @if($errors->any())
        <div class="alert alert-danger rounded-3">
            <strong>Veuillez corriger les erreurs :</strong>
            <ul class="mb-0 mt-2">@foreach($errors->all() as $error)<li>{{ $error }}</li>@endforeach</ul>
        </div>
    @endif

    <form method="POST" action="{{ route('livres.store') }}" enctype="multipart/form-data">
        @csrf
        <div class="card border-0 shadow-sm rounded-4">
            <div class="card-body p-4">
                <h5 class="fw-bold mb-3">Informations générales</h5>
                <div class="row g-3">
                    <div class="col-md-6">
                        <label class="form-label fw-semibold">Titre *</label>
                        <input name="titre" class="form-control" value="{{ old('titre') }}" required maxlength="255">
                    </div>
                    <div class="col-md-6">
                        <label class="form-label fw-semibold">Auteur *</label>
                        <input name="auteur" class="form-control" value="{{ old('auteur') }}" required maxlength="255">
                    </div>
                    <div class="col-md-4">
                        <label class="form-label fw-semibold">Catégorie</label>
                        <select name="categorie_id" class="form-select">
                            <option value="">Sans catégorie</option>
                            @foreach($categories as $categorie)
                                <option value="{{ $categorie->id }}" @selected(old('categorie_id') == $categorie->id)>{{ $categorie->nom }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="col-md-4">
                        <label class="form-label fw-semibold">Langue</label>
                        <select name="langue" class="form-select">
                            <option value="">Non précisée</option>
                            @foreach(['Malagasy', 'Français', 'Anglais', 'Autre'] as $langue)
                                <option value="{{ $langue }}" @selected(old('langue') === $langue)>{{ $langue }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="col-md-4">
                        <label class="form-label fw-semibold">Type d'ouvrage</label>
                        <select name="type_ouvrage" class="form-select">
                            <option value="">Non précisé</option>
                            @foreach(['Roman', 'Nouvelle', 'Poésie', 'Théâtre', 'Manuel scolaire', 'Dictionnaire', 'Encyclopédie', 'Autre'] as $type)
                                <option value="{{ $type }}" @selected(old('type_ouvrage') === $type)>{{ $type }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="col-md-6">
                        <label class="form-label fw-semibold">Matière</label>
                        <select name="matiere" class="form-select">
                            <option value="">Non concerné / non précisée</option>
                            @foreach(['Mathématiques', 'Histoire-Géographie', 'Physique-Chimie', 'SVT', 'Français', 'Malagasy', 'Anglais', 'Informatique', 'Philosophie', 'Autre'] as $matiere)
                                <option value="{{ $matiere }}" @selected(old('matiere') === $matiere)>{{ $matiere }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="col-md-6">
                        <label class="form-label fw-semibold">Niveau scolaire</label>
                        <select name="niveau" class="form-select">
                            <option value="">Tous niveaux / non précisé</option>
                            @foreach(['6e', '5e', '4e', '3e', 'Seconde', 'Première', 'Terminale', 'Collège', 'Lycée'] as $niveau)
                                <option value="{{ $niveau }}" @selected(old('niveau') === $niveau)>{{ $niveau }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="col-md-4">
                        <label class="form-label fw-semibold">ISBN</label>
                        <input name="isbn" class="form-control" value="{{ old('isbn') }}" maxlength="30">
                    </div>
                    <div class="col-md-4">
                        <label class="form-label fw-semibold">Éditeur</label>
                        <input name="editeur" class="form-control" value="{{ old('editeur') }}" maxlength="150">
                    </div>
                    <div class="col-md-4">
                        <label class="form-label fw-semibold">Année de publication</label>
                        <input type="number" name="annee_publication" class="form-control" value="{{ old('annee_publication') }}" min="1000" max="{{ date('Y') + 1 }}">
                    </div>
                    <div class="col-md-6">
                        <label class="form-label fw-semibold">Emplacement</label>
                        <input name="emplacement" class="form-control" value="{{ old('emplacement') }}" placeholder="Ex. Rayon A-01">
                    </div>
                    <div class="col-md-6">
                        <label class="form-label fw-semibold">Quantité totale réelle *</label>
                        <input type="number" name="quantite_totale" class="form-control" value="{{ old('quantite_totale', 0) }}" min="0" required>
                        <small class="text-muted">Laissez 0 si l'ouvrage est seulement une référence de catalogue.</small>
                    </div>
                    <div class="col-12">
                        <hr class="my-2">
                        <h5 class="fw-bold mb-1">
                            <i class="bi bi-file-earmark-pdf text-danger me-2"></i>
                            Version numérique
                        </h5>
                        <p class="text-muted small mb-3">
                            Ajoutez un fichier PDF pour permettre aux élèves de lire cet ouvrage en ligne.
                        </p>
                    </div>

                    <div class="col-md-6">
                        <label class="form-label fw-semibold">Fichier PDF</label>
                        <input
                            type="file"
                            name="fichier_pdf"
                            class="form-control"
                            accept=".pdf,application/pdf"
                        >
                        <small class="text-muted">Format PDF uniquement, maximum 50 Mo.</small>
                    </div>

                    <div class="col-md-6">
                        <label class="form-label fw-semibold">Nombre de pages</label>
                        <input
                            type="number"
                            name="nombre_pages"
                            class="form-control"
                            value="{{ old('nombre_pages') }}"
                            min="1"
                            placeholder="Ex. 120"
                        >
                    </div>

                    <div class="col-12">
                        <input type="hidden" name="lecture_en_ligne" value="0">
                        <div class="form-check form-switch">
                            <input
                                class="form-check-input"
                                type="checkbox"
                                role="switch"
                                name="lecture_en_ligne"
                                value="1"
                                id="lecture_en_ligne"
                                @checked(old('lecture_en_ligne', false))
                            >
                            <label class="form-check-label fw-semibold" for="lecture_en_ligne">
                                Autoriser la lecture en ligne pour les élèves
                            </label>
                        </div>
                    </div>
                    <div class="col-12">
                        <label class="form-label fw-semibold">Description</label>
                        <textarea name="description" rows="4" class="form-control">{{ old('description') }}</textarea>
                    </div>
                </div>
            </div>
            <div class="card-footer bg-transparent border-0 p-4 d-flex justify-content-end gap-2">
                <a href="{{ route('livres.index') }}" class="btn btn-outline-secondary rounded-3">Annuler</a>
                <button class="btn btn-primary rounded-3"><i class="bi bi-check-lg me-1"></i> Enregistrer le livre</button>
            </div>
        </div>
    </form>
</div>
@endsection