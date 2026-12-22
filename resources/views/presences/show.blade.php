@extends('layouts.app')
@section('content')
@include('presences.style')
<div class="presence-page">
    <header class="p-hero"><div><h1>Fiche P-{{ $fiche->id }}</h1><div class="p-muted">{{ $fiche->classe_nom }} · {{ $fiche->matiere_nom }} · {{ \Illuminate\Support\Carbon::parse($fiche->date_cours)->format('d/m/Y') }} · {{ substr($fiche->heure_debut,0,5) }} – {{ substr($fiche->heure_fin,0,5) }}</div></div>
    <div class="p-actions">@if(auth()->user()->aPermission('presences.imprimer') && $fiche->statut!=='annulee')<a class="btn p-primary" href="{{ route('presences.imprimer',$fiche->id) }}">Imprimer la fiche vierge</a>@endif<a class="btn p-outline" href="{{ route('presences.index') }}">Retour</a></div></header>
    <div class="p-notice">{{ $fiche->statut==='annulee'?'Fiche annulée — exclue des rapports.':($fiche->statut==='validee'?'Fiche enregistrée par '.$fiche->saisi_nom:'Fiche en attente de saisie administrative.') }}</div>
    <div class="p-stats">
        <div class="p-stat"><span>Effectif</span><strong>{{ $lignes->count() }}</strong></div>
        <div class="p-stat"><span>Présents</span><strong>{{ $lignes->where('statut','present')->count() }}</strong></div>
        <div class="p-stat"><span>Absents</span><strong>{{ $lignes->where('statut','absent')->count() }}</strong></div>
    </div>
    <section class="p-panel"><h2>Résultats de présence</h2><div class="p-table-wrap"><table class="p-table">
        <thead><tr><th>Élève</th><th>Statut</th><th>Justification</th></tr></thead><tbody>
        @foreach($lignes as $l)
            <tr><td><strong>{{ $l->ordre }}. {{ $l->nom }} {{ $l->prenom }}</strong><div class="p-muted">{{ $l->matricule }}</div></td>
                <td>@if($l->statut==='present')<span class="p-chip p-present">Présent</span>@elseif($l->statut==='absent')<span class="p-chip p-absent">Absent</span>@else<span class="p-chip p-pending">Non saisi</span>@endif</td><td>{{ $l->justification ?: '—' }}</td></tr>
        @endforeach
        </tbody></table></div></section>
</div>
@endsection
