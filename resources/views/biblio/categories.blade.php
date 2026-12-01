@extends('layouts.app')

@section('content')
<div class="container-fluid py-4">
    <div class="d-flex justify-content-between align-items-center flex-wrap gap-3 mb-4">
        <div>
            <a href="{{ route('biblio.index') }}" class="text-decoration-none"><i class="bi bi-arrow-left"></i> Bibliothèque</a>
            <h2 class="fw-bold mt-2"><i class="bi bi-tags text-primary me-2"></i>Catégories de livres</h2>
            <p class="text-muted mb-0">Organisez les livres par catégorie.</p>
        </div>
        <a href="{{ route('categories-livres.create') }}" class="btn btn-primary rounded-3"><i class="bi bi-plus-lg me-1"></i> Nouvelle catégorie</a>
    </div>

    @if(session('success'))<div class="alert alert-success rounded-3">{{ session('success') }}</div>@endif
    @if(session('error'))<div class="alert alert-danger rounded-3">{{ session('error') }}</div>@endif

    <div class="card border-0 shadow-sm rounded-4">
        <div class="table-responsive">
            <table class="table table-hover align-middle mb-0">
                <thead class="table-light"><tr><th class="ps-4">Nom</th><th>Description</th><th>Nombre de livres</th><th>État</th><th class="text-end pe-4">Actions</th></tr></thead>
                <tbody>
                @forelse($categories as $categorie)
                    <tr>
                        <td class="ps-4 fw-semibold">{{ $categorie->nom }}</td>
                        <td>{{ \Illuminate\Support\Str::limit($categorie->description, 70) ?: '—' }}</td>
                        <td><span class="badge text-bg-info">{{ $categorie->livres_count }}</span></td>
                        <td>@if($categorie->actif)<span class="badge text-bg-success">Active</span>@else<span class="badge text-bg-secondary">Inactive</span>@endif</td>
                        <td class="text-end pe-4">
                            <div class="d-inline-flex gap-1">
                                <a href="{{ route('categories-livres.edit', $categorie) }}" class="btn btn-sm btn-outline-primary"><i class="bi bi-pencil"></i></a>
                                <form method="POST" action="{{ route('categories-livres.destroy', $categorie) }}" onsubmit="return confirm('Supprimer cette catégorie ?')">
                                    @csrf @method('DELETE')
                                    <button class="btn btn-sm btn-outline-danger"><i class="bi bi-trash"></i></button>
                                </form>
                            </div>
                        </td>
                    </tr>
                @empty
                    <tr><td colspan="5" class="text-center text-muted py-5">Aucune catégorie enregistrée.</td></tr>
                @endforelse
                </tbody>
            </table>
        </div>
        @if($categories->hasPages())<div class="card-footer bg-transparent p-3">{{ $categories->links() }}</div>@endif
    </div>
</div>
@endsection