@extends('layouts.app')
@section('content')
@include('presences.style')
<div class="presence-page">
    <header class="p-hero"><div><h1>Rapport des présences</h1><div class="p-muted">Bilan par élève et par cours enregistré, et non par journée.</div></div><a class="btn p-outline" href="{{ route('presences.index') }}">Retour</a></header>
    @include('presences.messages')
    <section class="p-panel"><form class="p-fields" method="GET" action="{{ route('presences.rapports') }}">
        <div><label>Du</label><input class="form-control" name="debut" type="date" value="{{ $debut }}" required></div>
        <div><label>Au</label><input class="form-control" name="fin" type="date" value="{{ $fin }}" required></div>
        <div><label>Classe</label><select class="form-select" name="classe_id"><option value="">Toutes les classes</option>@foreach($classes as $cl)<option value="{{ $cl->id }}" @selected((string)$classeId===(string)$cl->id)>{{ $cl->nom }}</option>@endforeach</select></div>
        <button class="btn p-primary" type="submit">Afficher le rapport</button>
    </form></section>
    <div class="p-stats">
        <div class="p-stat"><span>Cours enregistrés</span><strong>{{ $totaux->cours ?? 0 }}</strong></div>
        <div class="p-stat"><span>Présences cumulées</span><strong>{{ $totaux->presents ?? 0 }}</strong></div>
        <div class="p-stat"><span>Absences cumulées</span><strong>{{ $totaux->absents ?? 0 }}</strong></div>
    </div>
    <section class="p-panel"><h2>Assiduité par élève</h2><div class="p-table-wrap"><table class="p-table"><thead><tr><th>Élève</th><th>Présences</th><th>Absences</th><th>Taux de présence</th></tr></thead><tbody>
    @forelse($rapport as $r)
        <tr><td><strong>{{ $r->nom }} {{ $r->prenom }}</strong><div class="p-muted">{{ $r->matricule }}</div></td><td>{{ $r->presents }}</td><td>{{ $r->absents }}</td><td>{{ $r->presents+$r->absents ? number_format($r->presents/($r->presents+$r->absents)*100,1,',',' ') : '0' }} %</td></tr>
    @empty<tr><td colspan="4" class="p-muted">Aucune donnée enregistrée pour cette période.</td></tr>@endforelse
    </tbody></table></div><div class="mt-3">{{ $rapport->links('pagination::bootstrap-5') }}</div></section>
</div>
@endsection
