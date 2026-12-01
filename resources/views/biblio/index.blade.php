@extends('layouts.app')

@section('content')
<div class="container-fluid py-4">
    <div class="d-flex flex-wrap justify-content-between align-items-center gap-3 mb-4">
        <div>
            <h2 class="fw-bold mb-1"><i class="bi bi-building-check text-primary me-2"></i>Bibliothèque</h2>
            <p class="text-muted mb-0">Vue générale des livres, exemplaires et emprunts.</p>
        </div>
        <div class="d-flex gap-2">
            <a href="{{ route('livres.index') }}" class="btn btn-outline-primary rounded-3"><i class="bi bi-book me-1"></i> Livres</a>
            <a href="{{ route('categories-livres.index') }}" class="btn btn-outline-secondary rounded-3"><i class="bi bi-tags me-1"></i> Catégories</a>
            <a href="{{ route('biblio.emprunt') }}" class="btn btn-primary rounded-3"><i class="bi bi-arrow-left-right me-1"></i> Emprunts</a>
        </div>
    </div>

    <div class="row g-3 mb-4">
        <div class="col-12 col-sm-6 col-xl">
            <div class="card border-0 shadow-sm rounded-4 h-100"><div class="card-body p-4"><div class="text-muted">Titres enregistrés</div><div class="fs-2 fw-bold">{{ $totalLivres }}</div><i class="bi bi-book text-primary fs-4"></i></div></div>
        </div>
        <div class="col-12 col-sm-6 col-xl">
            <div class="card border-0 shadow-sm rounded-4 h-100"><div class="card-body p-4"><div class="text-muted">Total exemplaires</div><div class="fs-2 fw-bold">{{ $totalExemplaires }}</div><i class="bi bi-collection text-info fs-4"></i></div></div>
        </div>
        <div class="col-12 col-sm-6 col-xl">
            <div class="card border-0 shadow-sm rounded-4 h-100"><div class="card-body p-4"><div class="text-muted">Disponibles</div><div class="fs-2 fw-bold text-success">{{ $exemplairesDisponibles }}</div><i class="bi bi-check-circle text-success fs-4"></i></div></div>
        </div>
        <div class="col-12 col-sm-6 col-xl">
            <div class="card border-0 shadow-sm rounded-4 h-100"><div class="card-body p-4"><div class="text-muted">Emprunts en cours</div><div class="fs-2 fw-bold">{{ $empruntsEnCours }}</div><i class="bi bi-arrow-left-right text-warning fs-4"></i></div></div>
        </div>
        <div class="col-12 col-sm-6 col-xl">
            <div class="card border-0 shadow-sm rounded-4 h-100"><div class="card-body p-4"><div class="text-muted">En retard</div><div class="fs-2 fw-bold text-danger">{{ $empruntsEnRetard }}</div><i class="bi bi-clock-history text-danger fs-4"></i></div></div>
        </div>
    </div>

    <div class="card border-0 shadow-sm rounded-4">
        <div class="card-header bg-transparent border-0 p-4 d-flex justify-content-between align-items-center">
            <h5 class="fw-bold mb-0">Derniers emprunts</h5>
            <a href="{{ route('biblio.emprunt') }}" class="btn btn-sm btn-outline-primary rounded-3">Tout afficher</a>
        </div>
        <div class="table-responsive">
            <table class="table table-hover align-middle mb-0">
                <thead class="table-light"><tr><th class="ps-4">Livre</th><th>Élève</th><th>Emprunté le</th><th>Retour prévu</th><th>Statut</th></tr></thead>
                <tbody>
                @forelse($derniersEmprunts as $emprunt)
                    <tr>
                        <td class="ps-4 fw-semibold">{{ $emprunt->livre->titre ?? 'Livre supprimé' }}</td>
                        <td>{{ $emprunt->eleve->prenom ?? '' }} {{ $emprunt->eleve->nom ?? 'Élève inconnu' }}</td>
                        <td>{{ \Carbon\Carbon::parse($emprunt->date_emprunt)->format('d/m/Y') }}</td>
                        <td>{{ \Carbon\Carbon::parse($emprunt->date_retour_prevue)->format('d/m/Y') }}</td>
                        <td>
                            @if($emprunt->statut === 'retourne')
                                <span class="badge text-bg-success">Retourné</span>
                            @elseif($emprunt->date_retour_prevue && \Carbon\Carbon::parse($emprunt->date_retour_prevue)->isPast())
                                <span class="badge text-bg-danger">En retard</span>
                            @else
                                <span class="badge text-bg-warning">En cours</span>
                            @endif
                        </td>
                    </tr>
                @empty
                    <tr><td colspan="5" class="text-center text-muted py-5">Aucun emprunt pour le moment.</td></tr>
                @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection