<!DOCTYPE html>
<html lang="fr">
<head><meta charset="UTF-8"><meta name="viewport" content="width=device-width, initial-scale=1">
<title>Fiche de présence P-{{ $fiche->id }}</title>
<style>
    *{box-sizing:border-box} body{margin:0;background:#edf1f6;color:#14213d;font-family:Arial,sans-serif;font-size:12px}
    .tools {display:flex;justify-content:space-between;gap:12px;max-width:210mm;margin:16px auto;padding:0 10px;flex-wrap:wrap}
    .tools a,.tools button {font:inherit;padding:10px 15px;border-radius:8px;border:1px solid #174b91;color:#174b91;background:white;text-decoration:none;cursor:pointer}
    .tools button{background:#174b91;color:white;font-weight:bold}
    .sheet{background:white;max-width:210mm;margin:0 auto 20px;padding:12mm;box-shadow:0 4px 20px #bac8d8}
    .head{border-bottom:2px solid #14213d;display:flex;align-items:flex-start;justify-content:space-between;gap:10px;padding-bottom:12px;margin-bottom:14px}
    h1{font-size:20px;margin:7px 0 0} h2{font-size:15px;margin:0;color:#174b91} .ref{text-align:right;white-space:nowrap;font-size:11px}
    .meta{display:grid;grid-template-columns:1fr 1fr;gap:8px 14px;margin-bottom:12px} .meta div{border-bottom:1px solid #bbc5d2;padding:4px 0;overflow-wrap:anywhere}
    .note{font-size:11px;margin:10px 0} table{width:100%;border-collapse:collapse;table-layout:fixed;font-size:11px}
    th,td{border:1px solid #637083;padding:5px 6px;text-align:left;vertical-align:middle;overflow-wrap:anywhere}
    th{background:#e8edf5;font-weight:bold} th:nth-child(1){width:7%} th:nth-child(2){width:18%} th:nth-child(3){width:39%} th:nth-child(4),th:nth-child(5){width:18%;text-align:center}
    td:nth-child(4),td:nth-child(5){text-align:center} .case{width:4mm;height:4mm;border:1.3px solid #111;display:inline-block;vertical-align:middle}
    .end{break-inside:avoid;page-break-inside:avoid;margin-top:14px} .totals{display:flex;flex-wrap:wrap;gap:15px;justify-content:space-between;font-weight:bold;border:1px solid #64748b;padding:9px}
    .sign{display:grid;grid-template-columns:1fr 1fr;gap:20px;margin-top:18px}.sign div{height:48px;border-bottom:1px solid #333;text-align:center}
    @page{size:A4 portrait;margin:12mm}
    @media print{body{background:#fff;color:#000}.tools{display:none}.sheet{padding:0;margin:0;box-shadow:none;max-width:none}.head,h2{color:#000}thead{display:table-header-group}tr{break-inside:avoid;page-break-inside:avoid}th{background:#eee;print-color-adjust:exact;-webkit-print-color-adjust:exact}}
    @media screen and (max-width:600px){.sheet{padding:12px;min-width:0}.head{flex-direction:column}.ref{text-align:left}.meta{grid-template-columns:1fr}th,td{padding:4px;font-size:10px}}
</style></head>
<body>
<div class="tools"><a href="{{ route('presences.index') }}">← Retour aux présences</a><button type="button" onclick="window.print()">Imprimer / Enregistrer en PDF</button></div>
<main class="sheet">
    <div class="head"><div><h2>{{ $etablissement->nom }}</h2><h1>Fiche de présence des élèves</h1></div><div class="ref"><strong>FICHE P-{{ $fiche->id }}</strong><div>Année : {{ $fiche->annee_nom }}</div></div></div>
    <div class="meta">
        <div><strong>Classe :</strong> {{ $fiche->classe_nom }}</div><div><strong>Date :</strong> {{ \Illuminate\Support\Carbon::parse($fiche->date_cours)->format('d/m/Y') }}</div>
        <div><strong>Matière :</strong> {{ $fiche->matiere_nom }}</div><div><strong>Horaire :</strong> {{ substr($fiche->heure_debut,0,5) }} – {{ substr($fiche->heure_fin,0,5) }}</div>
        <div><strong>Enseignant :</strong> {{ $fiche->enseignant_nom }}</div><div><strong>Salle :</strong> {{ $fiche->salle_nom ?: '........................' }}</div>
    </div>
    <p class="note">Cocher une seule case par élève, puis remettre cette fiche signée à l'administration à la fin du cours.</p>
    <table><thead><tr><th>N°</th><th>Matricule</th><th>Nom et prénom</th><th>Présent</th><th>Absent</th></tr></thead><tbody>
        @foreach($lignes as $l)
        <tr><td>{{ $l->ordre }}</td><td>{{ $l->matricule ?: '—' }}</td><td>{{ $l->nom }} {{ $l->prenom }}</td><td><span class="case"></span></td><td><span class="case"></span></td></tr>
        @endforeach
    </tbody></table>
    <div class="end"><div class="totals"><span>Effectif : {{ $lignes->count() }}</span><span>Présents : ...........</span><span>Absents : ...........</span></div>
        <p>Observations : ..............................................................................................................................</p>
        <div class="sign"><div>Signature de l'enseignant</div><div>Visa de l'administration</div></div>
    </div>
</main></body></html>
