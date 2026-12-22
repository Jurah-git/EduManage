@extends('demo.base')
@section('title','Créer un compte démo')
@section('content')
<span class="pill">Essai gratuit · {{ $settings->hours }} heures</span>
<h1>Créer un compte démo</h1>
<p class="muted">Renseignez vos coordonnées. Un lien vous permettra de vérifier votre adresse et de choisir votre mot de passe.</p>
@if(session('status'))<div class="alert" role="status">{{ session('status') }}</div>@endif
@if($errors->any())<div class="alert error" role="alert"><ul>@foreach($errors->all() as $error)<li>{{ $error }}</li>@endforeach</ul></div>@endif
@if($settings->enabled)
<form method="POST" action="{{ route('demo.store') }}">
@csrf
<label for="name">Nom complet</label>
<input id="name" name="name" maxlength="120" value="{{ old('name') }}" autocomplete="name" required>
<label for="school">Nom de l'établissement de test</label>
<input id="school" name="school" maxlength="160" value="{{ old('school') }}" autocomplete="organization" required>
<label for="email">Adresse e-mail</label>
<input id="email" name="email" type="email" maxlength="191" value="{{ old('email') }}" autocomplete="email" required>
<label for="phone">Téléphone (facultatif)</label>
<input id="phone" name="phone" type="tel" maxlength="30" value="{{ old('phone') }}" autocomplete="tel">
<label class="check"><input type="checkbox" name="accept" value="1" @checked(old('accept')) required> <span>J'utiliserai uniquement des données fictives. Le compte et les données de test pourront être archivés ou supprimés après expiration.</span></label>
<button class="btn">Recevoir mon lien d'activation</button>
</form>
@else
<div class="note">Les inscriptions aux essais sont temporairement fermées. Revenez bientôt.</div>
@endif
<a class="back" href="{{ route('login') }}">← Retour à la connexion</a>
@endsection
