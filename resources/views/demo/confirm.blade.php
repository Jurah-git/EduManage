@extends('demo.base')
@section('title','Activer mon essai')
@section('content')
<span class="pill">Essai gratuit · {{ $settings->hours }} heures</span>
<h1>Activez votre compte</h1>
<p class="muted">Choisissez un mot de passe. Votre essai commence à la validation de ce formulaire.</p>
@if($errors->any())<div class="alert error" role="alert"><ul>@foreach($errors->all() as $error)<li>{{ $error }}</li>@endforeach</ul></div>@endif
<form action="{{ route('demo.activate',['token'=>$token]) }}" method="POST">
@csrf
<label for="password">Mot de passe (10 caractères minimum)</label>
<input id="password" name="password" type="password" minlength="10" maxlength="72" autocomplete="new-password" required>
<label for="password_confirmation">Confirmer le mot de passe</label>
<input id="password_confirmation" name="password_confirmation" type="password" minlength="10" maxlength="72" autocomplete="new-password" required>
<button class="btn">Créer mon espace démo</button>
</form>
<a class="back" href="{{ route('login') }}">Retour à la connexion</a>
@endsection
