@extends('layouts.password')

@section('title', 'Réinitialiser le mot de passe')

@section('content')

<div class="page-icon">
    <i class="bi bi-shield-lock"></i>
</div>

<h1>Nouveau mot de passe</h1>

<p class="subtitle">
    Choisissez un nouveau mot de passe
    pour sécuriser votre compte EduManage.
</p>

@if ($errors->any())
    <div class="alert alert-error" role="alert">
        <ul>
            @foreach ($errors->all() as $error)
                <li>{{ $error }}</li>
            @endforeach
        </ul>
    </div>
@endif

<form method="POST" action="{{ route('password.store') }}">
    @csrf

    <input type="hidden" name="token"
           value="{{ $request->route('token') }}">

    <div class="field">
        <label for="email">Adresse email</label>

        <div class="input-wrap">
            <i class="bi bi-envelope input-icon"></i>

            <input type="email"
                   id="email"
                   name="email"
                   value="{{ old('email', $request->email) }}"
                   autocomplete="email"
                   maxlength="255"
                   required>
        </div>
    </div>

    <div class="field">
        <label for="password">Nouveau mot de passe</label>

        <div class="input-wrap">
            <i class="bi bi-lock input-icon"></i>

            <input type="password"
                   id="password"
                   name="password"
                   autocomplete="new-password"
                   minlength="8"
                   required>

            <button type="button"
                    class="toggle-password"
                    data-toggle-password="password"
                    aria-label="Afficher le mot de passe"
                    aria-pressed="false">
                <i class="bi bi-eye"></i>
            </button>
        </div>

        <div class="strength-track">
            <div id="strengthBar"></div>
        </div>

        <div id="strengthText" class="hint" aria-live="polite">
            Utilisez au moins 8 caractères.
        </div>
    </div>

    <div class="field">
        <label for="password_confirmation">
            Confirmer le mot de passe
        </label>

        <div class="input-wrap">
            <i class="bi bi-lock-fill input-icon"></i>

            <input type="password"
                   id="password_confirmation"
                   name="password_confirmation"
                   autocomplete="new-password"
                   minlength="8"
                   required>

            <button type="button"
                    class="toggle-password"
                    data-toggle-password="password_confirmation"
                    aria-label="Afficher la confirmation"
                    aria-pressed="false">
                <i class="bi bi-eye"></i>
            </button>
        </div>

        <div class="hint" id="matchText" aria-live="polite"></div>
    </div>

    <button type="submit" class="primary-btn">
        <i class="bi bi-check-circle-fill"></i>
        Enregistrer le nouveau mot de passe
    </button>
</form>

<a href="{{ route('password.request') }}" class="back-link">
    Lien expiré ? Demander un nouveau lien
</a>

<a href="{{ route('login') }}" class="back-link">
    <i class="bi bi-arrow-left"></i>
    Retour à la connexion
</a>

@endsection

@section('scripts')
<script>
    const password = document.getElementById('password');
    const confirmation = document.getElementById('password_confirmation');

    function checkPassword() {
        const value = password.value;

        let score = 0;

        if (value.length >= 8) score++;
        if (value.length >= 12) score++;
        if (/[a-z]/.test(value) && /[A-Z]/.test(value)) score++;
        if (/\d/.test(value)) score++;
        if (/[^a-zA-Z0-9]/.test(value)) score++;

        const colors = ['#dc2626','#dc2626','#f59e0b','#eab308','#16a34a','#15803d'];
        const labels = ['Très faible','Faible','Moyen','Correct','Fort','Très fort'];

        const bar = document.getElementById('strengthBar');
        bar.style.width = value ? ((score + 1) / 6 * 100) + '%' : '0';
        bar.style.background = colors[score];

        document.getElementById('strengthText').textContent =
            value ? 'Indicateur de robustesse : ' + labels[score] :
                'Utilisez au moins 8 caractères.';

        const mismatch = confirmation.value !== '' &&
            confirmation.value !== value;

        confirmation.setCustomValidity(
            mismatch ? 'Les mots de passe ne correspondent pas.' : ''
        );

        document.getElementById('matchText').textContent =
            confirmation.value === '' ? '' :
                mismatch ? 'Les mots de passe ne correspondent pas.' :
                    'Les mots de passe correspondent.';
    }

    password.addEventListener('input', checkPassword);
    confirmation.addEventListener('input', checkPassword);
</script>
@endsection