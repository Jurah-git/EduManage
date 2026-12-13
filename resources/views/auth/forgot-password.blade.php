@extends('layouts.password')

@section('title', 'Mot de passe oublié')

@section('content')

<div class="page-icon">
    <i class="bi bi-envelope-paper"></i>
</div>

<h1>Mot de passe oublié ?</h1>

<p class="subtitle">
    Saisissez votre adresse email pour récupérer
    l'accès à votre compte EduManage.
</p>

@if (session('status'))
    <div class="alert alert-success" role="status">
        <strong>
            <i class="bi bi-check-circle-fill"></i>
            Demande enregistrée
        </strong>
        <br>
        {{ session('status') }}
        <br>
        Pensez à vérifier vos courriers indésirables.
    </div>
@endif

@if ($errors->any())
    <div class="alert alert-error" role="alert">
        <ul>
            @foreach ($errors->all() as $error)
                <li>{{ $error }}</li>
            @endforeach
        </ul>
    </div>
@endif

<form method="POST" action="{{ route('password.email') }}">
    @csrf

    <div class="field">
        <label for="email">Adresse email</label>

        <div class="input-wrap">
            <i class="bi bi-envelope input-icon"></i>

            <input type="email"
                   id="email"
                   name="email"
                   value="{{ old('email') }}"
                   placeholder="exemple@email.com"
                   autocomplete="email"
                   maxlength="255"
                   required autofocus>
        </div>
    </div>

    <button type="submit" class="primary-btn">
        <i class="bi bi-send-fill"></i>
        Envoyer le lien de récupération
    </button>
</form>

<p class="hint" style="text-align:center">
    Le lien de récupération est valable
    {{ config('auth.passwords.users.expire', 60) }} minutes.
</p>

<a href="{{ route('login') }}" class="back-link">
    <i class="bi bi-arrow-left"></i>
    Retour à la connexion
</a>

@endsection