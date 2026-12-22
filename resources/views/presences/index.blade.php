@extends('layouts.app')
@section('content')
@include('presences.style')
@php
    $u = auth()->user();
    $canPrint = $u->aPermission('presences.imprimer');
    $canSee = $u->aPermission('presences.voir');
    $canReport = $u->aPermission('presences.rapports');
    $canCancel = $u->aPermission('presences.supprimer');
    $nowLocal = now('Indian/Antananarivo');
@endphp
<div class="presence-page">
    <header class="p-hero"><div><h1><i class="bi bi-clipboard-check me-2"></i>Présences des élèves</h1>
        <div class="p-muted">Imprimer la fiche de cours, puis saisir les résultats après le retour du document papier.</div></div>
        @if($canReport)<a class="btn p-outline" href="{{ route('presences.rapports') }}"><i class="bi bi-bar-chart me-1"></i>Rapports</a>@endif
    </header>
    @include('presences.messages')
    <section class="p-panel">
        <form method="GET" action="{{ route('presences.index') }}" class="p-fields">
            <div><label for="p-date">Date du cours</label><input id="p-date" type="date" name="date" value="{{ $date }}" class="form-control" required></div>
            <div><label for="p-classe">Classe</label><select id="p-classe" name="classe_id" class="form-select"><option value="">Toutes les classes</option>
                @foreach($classes as $cl)<option value="{{ $cl->id }}" @selected((string)$classeId === (string)$cl->id)>{{ $cl->nom }}</option>@endforeach
            </select></div>
            <button type="submit" class="btn p-primary"><i class="bi bi-funnel me-1"></i>Afficher</button>
        </form>
        <div class="p-muted mt-2">Heures locales de Madagascar (UTC+3). La date sélectionnée sert à préparer les fiches.</div>
    </section>
    @if($canPrint)
    <section class="p-panel">
        <h2>Préparer une fiche de cours</h2>
        <div class="p-notice">La liste est figée à la préparation à partir des élèves actuellement dans la classe. Préparez la fiche avant le cours. Seuls les cours d'une année scolaire active sont proposés.</div>
        <div class="p-table-wrap"><table class="p-table">
            <thead><tr><th>Horaire</th><th>Classe / Matière</th><th>Enseignant</th><th>Action</th></tr></thead>
            <tbody>
                @forelse($cours as $c)
                <tr><td>{{ substr($c->heure_debut,0,5) }} – {{ substr($c->heure_fin,0,5) }}</td>
                    <td><strong>{{ $c->classe_nom }}</strong><div class="p-muted">{{ $c->matiere_nom }}</div></td>
                    <td>{{ $c->enseignant_nom }} {{ $c->enseignant_prenom }}</td>
                    <td><form method="POST" action="{{ route('presences.preparer') }}">@csrf
                        <input type="hidden" name="date_cours" value="{{ $date }}"><input type="hidden" name="mode" value="planning"><input type="hidden" name="creneau_id" value="{{ $c->id }}">
                        <button class="btn p-primary btn-sm" type="submit"><i class="bi bi-printer me-1"></i>Préparer et imprimer</button>
                    </form></td></tr>
                @empty
                <tr><td colspan="4" class="p-muted">Aucun cours publié pour cette date. Vous pouvez préparer une fiche manuellement.</td></tr>
                @endforelse
            </tbody>
        </table></div>
        <details class="mt-3" @if(old('mode') === 'manuel') open @endif>
            <summary class="fw-semibold" style="color:var(--p-primary);cursor:pointer">Préparer un cours hors planning</summary>
            <form class="p-fields mt-3" method="POST" action="{{ route('presences.preparer') }}">@csrf
                <input type="hidden" name="mode" value="manuel"><input type="hidden" name="date_cours" value="{{ $date }}">
                <div><label>Classe</label><select name="classe_id" class="form-select" required><option value="">Choisir</option>
                    @foreach($classes as $cl)<option value="{{ $cl->id }}" @selected((string)old('classe_id',$classeId)===(string)$cl->id)>{{ $cl->nom }}</option>@endforeach
                </select></div>
                <div><label>Matière</label><select name="matiere_id" class="form-select" required><option value="">Choisir</option>
                    @foreach($matieres as $m)<option value="{{ $m->id }}" @selected((string)old('matiere_id')===(string)$m->id)>{{ $m->nom }}</option>@endforeach
                </select></div>
                <div><label>Enseignant</label><select name="enseignant_id" class="form-select" required><option value="">Choisir</option>
                    @foreach($enseignants as $e)<option value="{{ $e->id }}" @selected((string)old('enseignant_id')===(string)$e->id)>{{ $e->nom }} {{ $e->prenom }}</option>@endforeach
                </select></div>
                <div><label>Début</label><input class="form-control" type="time" name="heure_debut" value="{{ old('heure_debut') }}" required></div>
                <div><label>Fin</label><input class="form-control" type="time" name="heure_fin" value="{{ old('heure_fin') }}" required></div>
                <button class="btn p-primary" type="submit"><i class="bi bi-printer me-1"></i>Préparer et imprimer</button>
            </form>
        </details>
    </section>
    @endif
    @if($history instanceof \Illuminate\Contracts\Pagination\Paginator)
    <section class="p-panel">
        <h2>Historique des fiches</h2>
        <div class="p-table-wrap"><table class="p-table">
            <thead><tr><th>Fiche / Date</th><th>Cours</th><th>Statut</th><th>Actions</th></tr></thead>
            <tbody>
            @forelse($history as $f)
                @php
                    $ended = $nowLocal->gte(\Illuminate\Support\Carbon::parse($f->date_cours.' '.$f->heure_fin,'Indian/Antananarivo'));
                    $editable = $f->statut !== 'annulee' && $ended && $u->aPermission('presences.'.($f->statut === 'validee' ? 'modifier' : 'creer'));
                @endphp
                <tr><td><strong>P-{{ $f->id }}</strong><div class="p-muted">{{ \Illuminate\Support\Carbon::parse($f->date_cours)->format('d/m/Y') }} · {{ substr($f->heure_debut,0,5) }} – {{ substr($f->heure_fin,0,5) }}</div></td>
                    <td><strong>{{ $f->classe_nom }} · {{ $f->matiere_nom }}</strong><div class="p-muted">{{ $f->enseignant_nom }}</div></td>
                    <td>@if($f->statut==='validee')<span class="p-chip p-present">Enregistrée</span>@elseif($f->statut==='annulee')<span class="p-chip p-neutral">Annulée</span>@else<span class="p-chip p-pending">À saisir</span>@endif</td>
                    <td><div class="p-actions">
                        @if($canPrint && $f->statut!=='annulee')<a class="btn btn-sm p-outline" href="{{ route('presences.imprimer',$f->id) }}"><i class="bi bi-printer"></i> Imprimer</a>@endif
                        @if($canSee)<a class="btn btn-sm p-outline" href="{{ route('presences.show',$f->id) }}">Voir</a>@endif
                        @if($editable)<a class="btn btn-sm p-primary" href="{{ route('presences.saisie',$f->id) }}">{{ $f->statut==='validee'?'Corriger':'Saisir' }}</a>@endif
                        @if($canCancel && $f->statut!=='annulee')<form method="POST" action="{{ route('presences.annuler',$f->id) }}" onsubmit="return confirm('Annuler cette fiche et la retirer des rapports ?')">@csrf @method('PATCH')<button type="submit" class="btn btn-sm btn-outline-danger">Annuler</button></form>@endif
                    </div></td>
                </tr>
            @empty
                <tr><td colspan="4" class="p-muted">Aucune fiche préparée.</td></tr>
            @endforelse
            </tbody>
        </table></div>
        <div class="mt-3">{{ $history->links('pagination::bootstrap-5') }}</div>
    </section>
    @endif
</div>
@endsection
