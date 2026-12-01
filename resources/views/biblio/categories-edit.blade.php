@extends('layouts.app')

@section('content')
<div class="container-fluid py-4">
    <div class="mb-4">
        <a href="{{ route('categories-livres.index') }}" class="text-decoration-none"><i class="bi bi-arrow-left"></i> Retour aux catégories</a>
        <h2 class="fw-bold mt-3"><i class="bi bi-pencil-square text-primary me-2"></i>Modifier la catégorie</h2>
    </div>
    @if($errors->any())<div class="alert alert-danger rounded-3"><ul class="mb-0">@foreach($errors->all() as $error)<li>{{ $error }}</li>@endforeach</ul></div>@endif
    <form method="POST" action="{{ route('categories-livres.update', $categorie) }}">
        @csrf
        @method('PUT')
        <div class="card border-0 shadow-sm rounded-4">
            <div class="card-body p-4">
                <div class="mb-3">
                    <label class="form-label fw-semibold">Nom *</label>
                    <input name="nom" class="form-control" value="{{ old('nom', $categorie->nom) }}" maxlength="100" required>
                </div>
                <div class="mb-3">
                    <label class="form-label fw-semibold">Description</label>
                    <textarea name="description" class="form-control" rows="4">{{ old('description', $categorie->description) }}</textarea>
                </div>
                <input type="hidden" name="actif" value="0">
                <div class="form-check form-switch">
                    <input class="form-check-input" type="checkbox" name="actif" value="1" id="categorieActif" @checked(old('actif', $categorie->actif))>
                    <label class="form-check-label fw-semibold" for="categorieActif">Catégorie active</label>
                </div>
            </div>
            <div class="card-footer bg-transparent border-0 p-4 text-end">
                <a href="{{ route('categories-livres.index') }}" class="btn btn-outline-secondary rounded-3">Annuler</a>
                <button class="btn btn-primary rounded-3"><i class="bi bi-save me-1"></i> Enregistrer</button>
            </div>
        </div>
    </form>
</div>
@endsection