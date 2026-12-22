@extends('super-admin.layouts.app')
@section('title','Comptes démo')
@section('page-heading','Comptes démo')
@section('content')
<style>
.demoadmin{--d-bg:#fff;--d-fg:#172033;--d-muted:#586b80;--d-edge:#dce4ed;--d-soft:#f4f7fa;--d-accent:#a91e40;display:grid;gap:18px;color:var(--d-fg)}
html[data-theme="dark"] .demoadmin{--d-bg:#172131;--d-fg:#f1f5f9;--d-muted:#b3c3d7;--d-edge:#36455a;--d-soft:#202c3d;--d-accent:#fb91aa}
.demoadmin .dp-panel{border:1px solid var(--d-edge);background:var(--d-bg);border-radius:16px;padding:clamp(15px,3vw,25px);min-width:0}.demoadmin h1,.demoadmin h2,.demoadmin h3{color:var(--d-fg);margin:0 0 8px}.demoadmin h1{font-size:clamp(23px,3vw,32px)}.demoadmin h2{font-size:20px}.demoadmin h3{font-size:16px}.dp-muted{color:var(--d-muted);font-size:13px}.dp-grid{display:grid;grid-template-columns:repeat(auto-fit,minmax(130px,1fr));gap:12px}.dp-stat{background:var(--d-bg);border:1px solid var(--d-edge);padding:16px;border-radius:13px}.dp-stat strong{display:block;font-size:28px;color:var(--d-fg)}.dp-form{display:flex;flex-wrap:wrap;gap:12px;align-items:end}.dp-field{flex:1 1 145px;min-width:0}.dp-field label{display:block;font-size:13px;font-weight:700;margin-bottom:4px}.demoadmin input:not([type=checkbox]),.demoadmin select{width:100%;background:var(--d-soft);color:var(--d-fg);border:1px solid var(--d-edge);padding:10px;border-radius:8px;font:inherit;min-height:42px}.dp-btn{border:0;border-radius:8px;padding:10px 14px;background:#a91e40;color:white!important;text-decoration:none;font-size:13px;font-weight:700;cursor:pointer;display:inline-flex;justify-content:center;align-items:center;gap:6px;min-height:42px}.dp-btn.secondary{background:var(--d-soft);border:1px solid var(--d-edge);color:var(--d-fg)!important}.dp-list{display:grid;gap:10px}.dp-row{display:grid;grid-template-columns:minmax(0,1.4fr) minmax(0,1fr) minmax(0,1fr);gap:12px;align-items:center;border:1px solid var(--d-edge);border-radius:12px;padding:15px;overflow-wrap:anywhere}.dp-label{font-size:12px;font-weight:700;padding:4px 10px;border-radius:999px;display:inline-block;background:#e2e8f0;color:#334155}.dp-label.active{background:#dcfce7;color:#166534}.dp-label.expired{background:#fee2e2;color:#991b1b}.dp-label.suspended{background:#fef3c7;color:#92400e}.dp-label.converted{background:#dbeafe;color:#1e40af}.dp-actions{display:grid;gap:8px}.dp-actions form{display:flex;align-items:center;flex-wrap:wrap;gap:6px}.dp-actions input:not([type=checkbox]){width:auto;max-width:150px;flex:1}.dp-actions details{font-size:13px}.dp-actions summary{cursor:pointer;color:var(--d-accent);font-weight:700}.dp-info{border-left:3px solid #d97706;background:var(--d-soft);padding:10px 13px;margin:10px 0;border-radius:8px;font-size:13px}.dp-pager{overflow-x:auto}
@media(max-width:800px){.dp-row{grid-template-columns:1fr}.dp-actions{border-top:1px solid var(--d-edge);padding-top:10px}.dp-form>.dp-btn{flex:1 1 100%}.dp-stat{padding:12px}}
</style>
<div class="demoadmin">
<div class="dp-panel">
<h1>Comptes démo</h1><p class="dp-muted mb-0">Gérez les essais gratuits et les demandes d'activation d'EduManage.</p>
@if(session('success'))<div class="alert alert-success mt-3" role="status">{{ session('success') }}</div>@endif
@if($errors->any())<div class="alert alert-danger mt-3" role="alert">{{ $errors->first() }}</div>@endif
</div>
<div class="dp-grid">
@foreach([['Essais créés',$total],['Actifs',$active],['Liens en attente',$pending],['Nouveaux comptes',$unread]] as $stat)
<div class="dp-stat"><span class="dp-muted">{{ $stat[0] }}</span><strong>{{ $stat[1] }}</strong></div>
@endforeach
</div>
<div class="dp-panel">
<h2>Paramètres des inscriptions</h2>
<p class="dp-muted">Ces réglages s'appliquent aux nouveaux essais. Les essais existants conservent leur échéance.</p>
<div class="dp-info">Activez les inscriptions publiques seulement après les tests d'isolation et de réception des e-mails. Les essais sont limités aux modules autorisés ; les autres actions restent bloquées.</div>
<form method="POST" action="{{ route('super-admin.demo.settings') }}" class="dp-form">
@csrf @method('PATCH')
<div class="dp-field"><label for="enabled">Inscriptions publiques</label><select id="enabled" name="enabled"><option value="0" @selected(!$settings->enabled)>Fermées</option><option value="1" @selected($settings->enabled)>Ouvertes</option></select></div>
<div class="dp-field"><label for="hours">Durée (heures)</label><input id="hours" name="hours" type="number" min="24" max="168" value="{{ $settings->hours }}" required></div>
<div class="dp-field"><label for="max_active">Essais actifs max.</label><input id="max_active" name="max_active" type="number" min="1" max="20" value="{{ $settings->max_active }}" required></div>
<div class="dp-field"><label for="daily_limit">E-mails d'activation / jour</label><input id="daily_limit" name="daily_limit" type="number" min="1" max="50" value="{{ $settings->daily_limit }}" required></div>
<button class="dp-btn"><i class="bi bi-check2"></i> Enregistrer</button>
</form>
</div>
<div class="dp-panel">
<div class="d-flex flex-wrap justify-content-between align-items-start gap-2 mb-3">
<h2>Établissements démo</h2>
@if($unread)
<form action="{{ route('super-admin.demo.read') }}" method="POST">@csrf @method('PATCH')<button class="dp-btn secondary"><i class="bi bi-bell"></i> Marquer comme lus ({{ $unread }})</button></form>
@endif
</div>
<form method="GET" class="dp-form mb-3" action="{{ route('super-admin.demo.index') }}">
<div class="dp-field"><label for="search">Recherche</label><input id="search" name="search" maxlength="160" value="{{ request('search') }}" placeholder="Établissement, e-mail"></div>
<div class="dp-field"><label for="status">Statut</label><select id="status" name="status">
@foreach([''=>'Tous','active'=>'Actif','expired'=>'Expiré','suspended'=>'Suspendu','converted'=>'Converti','archived'=>'Archivé'] as $key=>$label)<option value="{{ $key }}" @selected($status===$key)>{{ $label }}</option>@endforeach
</select></div><button class="dp-btn secondary">Filtrer</button>
</form>
<div class="dp-list">
@forelse($demos as $trial)
@php
    $state = $trial->trashed() ? 'archived' : ($trial->demo_converted_at ? 'converted' : ($trial->statut !== 'active' ? 'suspended' : ($trial->abonnementExpire() ? 'expired' : 'active')));
    $labels = ['active'=>'Actif','expired'=>'Expiré','suspended'=>'Suspendu','converted'=>'Converti','archived'=>'Archivé'];
@endphp
<div class="dp-row">
<div><h3>{{ $trial->nom }} @if(!$trial->demo_seen_at)<span class="dp-label active">Nouveau</span>@endif</h3><div class="dp-muted">{{ $trial->email }} · {{ $trial->telephone ?: 'Sans téléphone' }}</div><div class="dp-muted">{{ $trial->users_count }} utilisateur(s)</div></div>
<div><span class="dp-label {{ $state }}">{{ $labels[$state] }}</span><div class="dp-muted mt-2">Début : {{ $trial->demo_started_at?->copy()->timezone('Indian/Antananarivo')->format('d/m/Y H:i') }}</div><div class="dp-muted">Fin : {{ $trial->demo_expires_at?->copy()->timezone('Indian/Antananarivo')->format('d/m/Y H:i') ?: '—' }}</div></div>
<div class="dp-actions">
@if(!$trial->trashed() && $trial->isDemo())
<form method="POST" action="{{ route('super-admin.demo.update',$trial->id) }}">@csrf @method('PATCH')<input type="hidden" name="action" value="extend"><input type="number" name="hours" min="1" max="168" value="48" aria-label="Heures de prolongation" required><button class="dp-btn">Prolonger (h)</button></form>
@if($trial->statut === 'active')
<form method="POST" action="{{ route('super-admin.demo.update',$trial->id) }}">@csrf @method('PATCH')<input type="hidden" name="action" value="suspend"><button class="dp-btn secondary">Suspendre</button></form>
@elseif(!$trial->abonnementExpire())
<form method="POST" action="{{ route('super-admin.demo.update',$trial->id) }}">@csrf @method('PATCH')<input type="hidden" name="action" value="resume"><button class="dp-btn secondary">Réactiver</button></form>
@endif
<details><summary>Transformer en client</summary>
<form method="POST" action="{{ route('super-admin.demo.update',$trial->id) }}" class="mt-2">@csrf @method('PATCH')
<input type="hidden" name="action" value="convert"><label class="dp-muted">Date d'expiration <input type="date" name="date_expiration" min="{{ today()->toDateString() }}" required></label>
<label class="dp-muted"><input type="checkbox" name="confirmation" value="1" required> J'autorise l'accès client complet après vérification du compte et des données.</label><button class="dp-btn">Convertir</button></form></details>
<form method="POST" action="{{ route('super-admin.ecoles.destroy',$trial->id) }}" onsubmit="return confirm('Archiver cet établissement de démonstration ?')">@csrf @method('DELETE')<button class="dp-btn secondary">Archiver</button></form>
@elseif($trial->demo_converted_at && !$trial->trashed())
<a class="dp-btn secondary" href="{{ route('super-admin.ecoles.edit',$trial->id) }}">Gérer le client</a>
@endif
</div></div>
@empty
<div class="dp-muted text-center p-4">Aucun établissement démo pour le moment.</div>
@endforelse
</div><div class="dp-pager mt-3">{{ $demos->links() }}</div>
<p class="dp-muted mt-2 mb-0">Heures affichées : Madagascar (UTC+3).</p>
</div>
</div>
@endsection
