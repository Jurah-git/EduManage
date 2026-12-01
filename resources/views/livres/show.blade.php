@extends('layouts.app')

@section('content')
<div class="container-fluid py-4">
    <div class="mb-4">
        <a href="{{ route('livres.index') }}" class="text-decoration-none"><i class="bi bi-arrow-left"></i> Retour au catalogue</a>
        <h2 class="fw-bold mt-3"><i class="bi bi-book me-2 text-primary"></i>Détails du livre</h2>
    </div>

    <div class="card border-0 shadow-sm rounded-4 mb-4">
        <div class="card-body p-4">
            <div class="d-flex flex-wrap justify-content-between gap-3">
                <div>
                    <span class="badge text-bg-primary mb-2">{{ $livre->categorie->nom ?? 'Sans catégorie' }}</span>
                    <h3 class="fw-bold">{{ $livre->titre }}</h3>
                    <p class="text-muted mb-3">Par {{ $livre->auteur }}</p>
                </div>
                <div>
                    @if($livre->actif)<span class="badge text-bg-success">Actif</span>@else<span class="badge text-bg-secondary">Désactivé</span>@endif
                    <a href="{{ route('livres.edit', $livre) }}" class="btn btn-primary rounded-3 ms-2"><i class="bi bi-pencil me-1"></i> Modifier</a>
                </div>
            </div>
            <div class="row g-3 mt-2">
                <div class="col-md-3"><div class="p-3 rounded-3 bg-body-secondary"><small class="text-muted d-block">ISBN</small><strong>{{ $livre->isbn ?: 'Non renseigné' }}</strong></div></div>
                <div class="col-md-3"><div class="p-3 rounded-3 bg-body-secondary"><small class="text-muted d-block">Éditeur</small><strong>{{ $livre->editeur ?: 'Non renseigné' }}</strong></div></div>
                <div class="col-md-2"><div class="p-3 rounded-3 bg-body-secondary"><small class="text-muted d-block">Année</small><strong>{{ $livre->annee_publication ?: '—' }}</strong></div></div>
                <div class="col-md-2"><div class="p-3 rounded-3 bg-body-secondary"><small class="text-muted d-block">Total</small><strong>{{ $livre->quantite_totale }}</strong></div></div>
                <div class="col-md-2"><div class="p-3 rounded-3 bg-body-secondary"><small class="text-muted d-block">Disponible</small><strong>{{ $livre->quantite_disponible }}</strong></div></div>
                <div class="col-12"><small class="text-muted">Emplacement</small><div>{{ $livre->emplacement ?: 'Non renseigné' }}</div></div>
                @if($livre->description)<div class="col-12"><small class="text-muted">Description</small><p class="mb-0">{{ $livre->description }}</p></div>@endif
            </div>
        </div>
    </div>

    <div class="card border-0 shadow-sm rounded-4">
        <div class="card-header bg-transparent border-0 p-4"><h5 class="fw-bold mb-0">Historique des emprunts</h5></div>
        <div class="table-responsive">
            <table class="table table-hover align-middle mb-0">
                <thead class="table-light"><tr><th class="ps-4">Élève</th><th>Date d'emprunt</th><th>Retour prévu</th><th>Retour effectif</th><th>Statut</th></tr></thead>
                <tbody>
                @forelse($emprunts as $emprunt)
                    <tr>
                        <td class="ps-4">{{ $emprunt->eleve->prenom ?? '' }} {{ $emprunt->eleve->nom ?? 'Élève inconnu' }}</td>
                        <td>{{ $emprunt->date_emprunt ? \Carbon\Carbon::parse($emprunt->date_emprunt)->format('d/m/Y') : '—' }}</td>
                        <td>{{ $emprunt->date_retour_prevue ? \Carbon\Carbon::parse($emprunt->date_retour_prevue)->format('d/m/Y') : '—' }}</td>
                        <td>{{ $emprunt->date_retour ? \Carbon\Carbon::parse($emprunt->date_retour)->format('d/m/Y') : '—' }}</td>
                        <td><span class="badge {{ $emprunt->statut === 'retourne' ? 'text-bg-success' : 'text-bg-warning' }}">{{ $emprunt->statut === 'retourne' ? 'Retourné' : 'En cours' }}</span></td>
                    </tr>
                @empty
                    <tr><td colspan="5" class="text-center text-muted py-4">Aucun emprunt enregistré pour ce livre.</td></tr>
                @endforelse
                </tbody>
            </table>
        </div>
        @if($emprunts->hasPages())<div class="card-footer bg-transparent">{{ $emprunts->links() }}</div>@endif
    </div>
</div>
@endsection