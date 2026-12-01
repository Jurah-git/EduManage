@extends('layouts.app')

@section('content')
<div class="container-fluid py-4">
    <div class="mb-4">
        <a href="{{ route('eleve.bibliotheque') }}" class="text-decoration-none"><i class="bi bi-arrow-left"></i> Catalogue</a>
        <h2 class="fw-bold mt-3"><i class="bi bi-journal-arrow-up text-primary me-2"></i>Mes emprunts</h2>
        <p class="text-muted">Historique des emprunts associés à votre dossier élève.</p>
    </div>

    <div class="card border-0 shadow-sm rounded-4 mb-4">
        <div class="card-body p-4">
            <div class="fw-semibold">{{ $eleve->prenom }} {{ $eleve->nom }}</div>
            <small class="text-muted">Matricule : {{ $eleve->matricule ?? 'Non renseigné' }}</small>
        </div>
    </div>

    <div class="card border-0 shadow-sm rounded-4">
        <div class="table-responsive">
            <table class="table table-hover align-middle mb-0">
                <thead class="table-light"><tr><th class="ps-4">Livre</th><th>Date d'emprunt</th><th>Retour prévu</th><th>Retour effectif</th><th>Statut</th></tr></thead>
                <tbody>
                @forelse($emprunts as $emprunt)
                    <tr>
                        <td class="ps-4">
                            <div class="fw-semibold">{{ $emprunt->livre->titre ?? 'Livre indisponible' }}</div>
                            <small class="text-muted">{{ $emprunt->livre->auteur ?? '' }}</small>
                        </td>
                        <td>{{ \Carbon\Carbon::parse($emprunt->date_emprunt)->format('d/m/Y') }}</td>
                        <td>{{ \Carbon\Carbon::parse($emprunt->date_retour_prevue)->format('d/m/Y') }}</td>
                        <td>{{ $emprunt->date_retour ? \Carbon\Carbon::parse($emprunt->date_retour)->format('d/m/Y') : '—' }}</td>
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
                    <tr><td colspan="5" class="text-center text-muted py-5"><i class="bi bi-journal-x fs-2 d-block mb-2"></i>Vous n'avez aucun emprunt enregistré.</td></tr>
                @endforelse
                </tbody>
            </table>
        </div>
        @if($emprunts->hasPages())<div class="card-footer bg-transparent p-3">{{ $emprunts->links() }}</div>@endif
    </div>
</div>
@endsection