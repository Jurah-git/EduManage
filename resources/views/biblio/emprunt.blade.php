@extends('layouts.app')

@section('content')
<div class="container-fluid py-4">
    <div class="mb-4">
        <a href="{{ route('biblio.index') }}" class="text-decoration-none"><i class="bi bi-arrow-left"></i> Tableau de bord bibliothèque</a>
        <h2 class="fw-bold mt-3"><i class="bi bi-arrow-left-right text-primary me-2"></i>Gestion des emprunts</h2>
        <p class="text-muted">Enregistrer un nouvel emprunt et gérer les retours.</p>
    </div>

    @if(session('success'))<div class="alert alert-success alert-dismissible fade show rounded-3">{{ session('success') }}<button class="btn-close" data-bs-dismiss="alert"></button></div>@endif
    @if($errors->any())<div class="alert alert-danger rounded-3"><strong>Une erreur est survenue :</strong><ul class="mb-0 mt-2">@foreach($errors->all() as $error)<li>{{ $error }}</li>@endforeach</ul></div>@endif

    <div class="card border-0 shadow-sm rounded-4 mb-4">
        <div class="card-header bg-transparent border-0 p-4"><h5 class="fw-bold mb-0"><i class="bi bi-plus-circle me-2 text-primary"></i>Nouvel emprunt</h5></div>
        <div class="card-body px-4 pb-4">
            <form method="POST" action="{{ route('biblio.emprunt.store') }}">
                @csrf
                <div class="row g-3">
                    <div class="col-md-6">
                        <label class="form-label fw-semibold">Livre disponible *</label>
                        <select name="livre_id" class="form-select" required>
                            <option value="">Sélectionner un livre</option>
                            @foreach($livres as $livre)
                                <option value="{{ $livre->id }}" @selected(old('livre_id') == $livre->id)>{{ $livre->titre }} — {{ $livre->quantite_disponible }} disponible(s)</option>
                            @endforeach
                        </select>
                        @if($livres->isEmpty())<small class="text-muted">Aucun livre actif disponible actuellement.</small>@endif
                    </div>
                    <div class="col-md-6">
                        <label class="form-label fw-semibold">Élève *</label>
                        <select name="eleve_id" class="form-select" required>
                            <option value="">Sélectionner un élève</option>
                            @foreach($eleves as $eleve)
                                <option value="{{ $eleve->id }}" @selected(old('eleve_id') == $eleve->id)>{{ $eleve->prenom }} {{ $eleve->nom }} — {{ $eleve->matricule ?? 'Sans matricule' }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="col-md-4">
                        <label class="form-label fw-semibold">Date d'emprunt *</label>
                        <input type="date" name="date_emprunt" class="form-control" value="{{ old('date_emprunt', now()->toDateString()) }}" required>
                    </div>
                    <div class="col-md-4">
                        <label class="form-label fw-semibold">Date de retour prévue *</label>
                        <input type="date" name="date_retour_prevue" class="form-control" value="{{ old('date_retour_prevue', now()->addDays(14)->toDateString()) }}" required>
                    </div>
                    <div class="col-12">
                        <label class="form-label fw-semibold">Observations</label>
                        <textarea name="observations" rows="2" class="form-control" placeholder="Remarque facultative...">{{ old('observations') }}</textarea>
                    </div>
                </div>
                <div class="text-end mt-3"><button class="btn btn-primary rounded-3"><i class="bi bi-check-lg me-1"></i> Enregistrer l'emprunt</button></div>
            </form>
        </div>
    </div>

    <div class="card border-0 shadow-sm rounded-4">
        <div class="card-header bg-transparent border-0 p-4"><h5 class="fw-bold mb-0">Historique des emprunts</h5></div>
        <div class="table-responsive">
            <table class="table table-hover align-middle mb-0">
                <thead class="table-light"><tr><th class="ps-4">Livre</th><th>Élève</th><th>Emprunt</th><th>Retour prévu</th><th>Statut</th><th class="text-end pe-4">Action</th></tr></thead>
                <tbody>
                @forelse($emprunts as $emprunt)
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
                        <td class="text-end pe-4">
                            @if($emprunt->statut === 'en_cours')
                                <form method="POST" action="{{ route('biblio.emprunt.retour', $emprunt) }}" onsubmit="return confirm('Confirmer le retour de ce livre ?')">
                                    @csrf
                                    <button class="btn btn-sm btn-outline-success rounded-3"><i class="bi bi-check-circle me-1"></i> Enregistrer le retour</button>
                                </form>
                            @else
                                <small class="text-muted">{{ $emprunt->date_retour ? \Carbon\Carbon::parse($emprunt->date_retour)->format('d/m/Y') : 'Terminé' }}</small>
                            @endif
                        </td>
                    </tr>
                @empty
                    <tr><td colspan="6" class="text-center text-muted py-5">Aucun emprunt enregistré.</td></tr>
                @endforelse
                </tbody>
            </table>
        </div>
        @if($emprunts->hasPages())<div class="card-footer bg-transparent p-3">{{ $emprunts->links() }}</div>@endif
    </div>
</div>
@endsection