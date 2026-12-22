@extends('layouts.app')
@section('content')
@include('presences.style')
<div class="presence-page">
    <header class="p-hero"><div><h1>{{ $fiche->statut==='validee' ? 'Corriger la fiche' : 'Saisie après le cours' }} P-{{ $fiche->id }}</h1>
        <div class="p-muted">{{ $fiche->classe_nom }} · {{ $fiche->matiere_nom }} · {{ \Illuminate\Support\Carbon::parse($fiche->date_cours)->format('d/m/Y') }} · {{ substr($fiche->heure_debut,0,5) }} – {{ substr($fiche->heure_fin,0,5) }}</div></div>
        <a class="btn p-outline" href="{{ route('presences.index') }}">Retour</a>
    </header>
    @include('presences.messages')
    <div class="p-notice">Reportez les cases cochées sur la feuille papier. Chaque élève doit avoir un statut. Aucun élève n'est déclaré présent automatiquement.</div>
    <form method="POST" action="{{ route('presences.enregistrer',$fiche->id) }}" id="presence-form">@csrf
        <input type="hidden" name="version" value="{{ old('version',$fiche->version) }}">
        <div class="p-stats" aria-live="polite">
            <div class="p-stat"><span>Présents</span><strong id="p-count-present">0</strong></div>
            <div class="p-stat"><span>Absents</span><strong id="p-count-absent">0</strong></div>
            <div class="p-stat"><span>Restent à saisir</span><strong id="p-count-empty">{{ $lignes->count() }}</strong></div>
        </div>
        <section class="p-panel"><div class="p-actions mb-3"><button type="button" class="btn p-outline" id="p-mark-all">Marquer les non renseignés présents</button></div>
        <div class="p-table-wrap"><table class="p-table"><thead><tr><th>Élève</th><th>Résultat papier</th><th>Motif / justification (facultatif)</th></tr></thead><tbody>
            @foreach($lignes as $l)
            <tr><td><strong>{{ $l->ordre }}. {{ $l->nom }} {{ $l->prenom }}</strong><div class="p-muted">{{ $l->matricule }}</div></td>
                <td><div class="p-choice">
                    <label><input type="radio" name="statuts[{{ $l->id }}]" value="present" required @checked(old('statuts.'.$l->id,$l->statut)==='present')>Présent</label>
                    <label><input type="radio" name="statuts[{{ $l->id }}]" value="absent" required @checked(old('statuts.'.$l->id,$l->statut)==='absent')>Absent</label>
                </div></td>
                <td><input name="justifications[{{ $l->id }}]" aria-label="Justification de {{ $l->nom }} {{ $l->prenom }}" class="form-control" maxlength="500" value="{{ old('justifications.'.$l->id,$l->justification) }}" placeholder="Motif de l'absence"></td>
            </tr>
            @endforeach
        </tbody></table></div>
        <div class="p-actions mt-3"><button type="submit" class="btn p-primary"><i class="bi bi-check2-circle me-1"></i>Enregistrer la fiche</button><a class="btn p-outline" href="{{ route('presences.index') }}">Retour sans enregistrer</a></div>
        </section>
    </form>
</div>
<script>
(() => {
    const form = document.getElementById('presence-form');
    if (!form) return;
    const rows = [...form.querySelectorAll('tbody tr')];
    const refresh = () => {
        let p=0, a=0;
        rows.forEach(row => {
            const checked=row.querySelector('input[type="radio"]:checked');
            const reason=row.querySelector('input[name^="justifications"]');
            if(checked?.value==='present') p++;
            if(checked?.value==='absent') a++;
            reason.disabled=checked?.value!=='absent';
        });
        document.getElementById('p-count-present').textContent=p;
        document.getElementById('p-count-absent').textContent=a;
        document.getElementById('p-count-empty').textContent=rows.length-p-a;
    };
    form.addEventListener('change',refresh);
    document.getElementById('p-mark-all').addEventListener('click',()=>{
        if(!confirm('Confirmez-vous que tous les élèves non renseignés sont présents selon la fiche papier ?')) return;
        rows.forEach(row=>{ if(!row.querySelector('input[type="radio"]:checked')) row.querySelector('input[value="present"]').checked=true; });
        refresh();
    });
    refresh();
})();
</script>
@endsection
