@extends('layouts.app')

@section('content')

    <style>
        /* =========================================================
       EDUMANAGE PREMIUM — CRÉATION D'UN RÔLE
    ========================================================= */

        .role-create-page {
            --rc-border: #e3e9ef;
            --rc-muted: #8491a0;
            --rc-text: #29394b;
            --rc-card: #ffffff;
            --rc-soft: #f7f9fc;
            --rc-shadow: 0 5px 22px rgba(20, 40, 65, .055);

            color: var(--rc-text);
        }

        /* CARTE PRINCIPALE */
        .role-create-page .create-card {
            background: var(--rc-card);
            border: 1px solid var(--rc-border);
            border-radius: 18px;
            overflow: hidden;
            box-shadow: var(--rc-shadow);
        }

        /* HEADER */
        .role-create-page .create-header {
            background: linear-gradient(120deg, #24364b, #395b76);
            padding: 23px 26px;
            color: white;
            position: relative;
            overflow: hidden;
        }

        .role-create-page .create-header::after {
            content: "";
            position: absolute;
            width: 190px;
            height: 190px;
            border-radius: 50%;
            background: rgba(255, 255, 255, .05);
            right: -50px;
            top: -100px;
            pointer-events: none;
        }

        .role-create-page .header-icon {
            width: 45px;
            height: 45px;
            border-radius: 13px;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            background: rgba(255, 255, 255, .13);
            border: 1px solid rgba(255, 255, 255, .15);
            color: #e5c78d;
            font-size: 1.25rem;
            flex-shrink: 0;
        }

        .role-create-page .create-header h4 {
            color: white;
            font-weight: 750;
            font-size: 1.12rem;
            margin: 0;
        }

        .role-create-page .header-subtitle {
            color: rgba(255, 255, 255, .7);
            font-size: .82rem;
            margin: 5px 0 0;
        }

        /* BOUTON RETOUR */
        .role-create-page .btn-back {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 7px;
            padding: 9px 13px;
            border-radius: 9px;
            border: 1px solid var(--rc-border);
            background: var(--rc-card);
            color: var(--rc-text);
            text-decoration: none;
            font-size: .82rem;
            font-weight: 700;
            transition: .2s;
        }

        .role-create-page .btn-back:hover {
            background: var(--rc-soft);
            transform: translateY(-1px);
            color: var(--rc-text);
        }

        /* CONTENU */
        .role-create-page .form-section {
            max-width: 680px;
            margin: 0 auto;
        }

        .role-create-page .section-heading {
            display: flex;
            align-items: center;
            gap: 11px;
            padding-bottom: 16px;
            margin-bottom: 23px;
            border-bottom: 1px solid var(--rc-border);
        }

        .role-create-page .section-icon {
            width: 39px;
            height: 39px;
            display: flex;
            align-items: center;
            justify-content: center;
            border-radius: 11px;
            background: #eaf2fb;
            color: #386b9b;
            font-size: 1.1rem;
            flex-shrink: 0;
        }

        .role-create-page .section-heading h5 {
            color: var(--rc-text);
            font-weight: 800;
            font-size: .96rem;
            margin: 0;
        }

        .role-create-page .section-heading p {
            color: var(--rc-muted);
            font-size: .76rem;
            margin: 3px 0 0;
        }

        /* FORMULAIRE */
        .role-create-page .form-label {
            color: var(--rc-text);
            font-size: .82rem;
            font-weight: 750;
            margin-bottom: 8px;
        }

        .role-create-page .required-mark {
            color: #dc5555;
        }

        .role-create-page .form-control {
            min-height: 46px;
            background: var(--rc-card);
            color: var(--rc-text);
            border: 1px solid var(--rc-border);
            border-radius: 10px;
            font-size: .86rem;
            padding: 10px 13px;
            box-shadow: none;
            transition: .2s;
        }

        .role-create-page .form-control::placeholder {
            color: var(--rc-muted);
            opacity: 1;
        }

        .role-create-page .form-control:focus {
            background: var(--rc-card);
            color: var(--rc-text);
            border-color: #7da6cc;
            box-shadow: 0 0 0 3px rgba(67, 130, 185, .12);
        }

        .role-create-page .form-control.is-invalid {
            border-color: #dc5555;
        }

        .role-create-page .invalid-feedback {
            font-size: .76rem;
        }

        .role-create-page .form-text {
            color: var(--rc-muted);
            font-size: .75rem;
            margin-top: 8px;
            line-height: 1.5;
        }

        /* CHAMP AVEC ICÔNE */
        .role-create-page .input-wrapper {
            position: relative;
        }

        .role-create-page .input-wrapper>i {
            position: absolute;
            left: 14px;
            top: 50%;
            transform: translateY(-50%);
            color: var(--rc-muted);
            pointer-events: none;
        }

        .role-create-page .input-wrapper .form-control {
            padding-left: 42px;
        }

        /* INFORMATION */
        .role-create-page .info-box {
            display: flex;
            align-items: flex-start;
            gap: 12px;
            padding: 15px;
            border-radius: 12px;
            background: #edf5fc;
            border: 1px solid #d8e8f6;
            color: #3d6689;
        }

        .role-create-page .info-icon {
            width: 32px;
            height: 32px;
            border-radius: 9px;
            display: flex;
            align-items: center;
            justify-content: center;
            flex-shrink: 0;
            background: #dcecf9;
            color: #3475aa;
            font-size: 1rem;
        }

        .role-create-page .info-title {
            font-size: .82rem;
            font-weight: 800;
            margin-bottom: 4px;
        }

        .role-create-page .info-text {
            font-size: .76rem;
            line-height: 1.55;
            margin: 0;
        }

        /* ERREURS */
        .role-create-page .error-box {
            background: #fff0ef;
            border: 1px solid #f3d8d5;
            color: #b84d4d;
            border-radius: 11px;
            padding: 14px 16px;
            font-size: .82rem;
        }

        .role-create-page .error-box ul {
            padding-left: 20px;
            margin: 8px 0 0;
        }

        .role-create-page .error-box li+li {
            margin-top: 4px;
        }

        /* ACTIONS */
        .role-create-page .form-actions {
            display: flex;
            justify-content: flex-end;
            align-items: center;
            gap: 9px;
            padding-top: 21px;
            margin-top: 25px;
            border-top: 1px solid var(--rc-border);
        }

        .role-create-page .btn-cancel {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 7px;
            padding: 10px 15px;
            border-radius: 9px;
            background: var(--rc-card);
            border: 1px solid var(--rc-border);
            color: var(--rc-text);
            text-decoration: none;
            font-size: .82rem;
            font-weight: 750;
            transition: .2s;
        }

        .role-create-page .btn-cancel:hover {
            background: var(--rc-soft);
            color: var(--rc-text);
        }

        .role-create-page .btn-submit {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 8px;
            padding: 10px 17px;
            border-radius: 9px;
            border: 0;
            background: #24364b;
            color: white;
            font-size: .82rem;
            font-weight: 750;
            transition: .2s;
        }

        .role-create-page .btn-submit:hover {
            background: #395b76;
            color: white;
            transform: translateY(-1px);
        }

        /* ALERTES BOOTSTRAP */
        .role-create-page .alert {
            border-radius: 11px;
            font-size: .84rem;
        }

        /* =========================================================
       MODE SOMBRE — DARK
    ========================================================= */

        html[data-app-theme="dark"] .role-create-page {
            --rc-border: #33445e;
            --rc-muted: #a2b1c5;
            --rc-text: #e2e8f0;
            --rc-card: #182338;
            --rc-soft: #111c30;
            --rc-shadow: 0 6px 22px rgba(0, 0, 0, .18);
        }

        html[data-app-theme="dark"] .role-create-page .create-card {
            background: #182338;
            border-color: #33445e;
        }

        html[data-app-theme="dark"] .role-create-page .btn-back,
        html[data-app-theme="dark"] .role-create-page .btn-cancel {
            background: #182338;
            color: #e2e8f0;
            border-color: #33445e;
        }

        html[data-app-theme="dark"] .role-create-page .btn-back:hover,
        html[data-app-theme="dark"] .role-create-page .btn-cancel:hover {
            background: #293950;
            color: #ffffff;
        }

        html[data-app-theme="dark"] .role-create-page .section-icon {
            background: #203b58;
            color: #93c5fd;
        }

        html[data-app-theme="dark"] .role-create-page .form-control {
            background: #111c30;
            color: #e2e8f0;
            border-color: #33445e;
        }

        html[data-app-theme="dark"] .role-create-page .form-control::placeholder {
            color: #8fa1b8;
        }

        html[data-app-theme="dark"] .role-create-page .form-control:focus {
            background: #111c30;
            color: #ffffff;
            border-color: #6b9bc9;
        }

        html[data-app-theme="dark"] .role-create-page .info-box {
            background: #203b58;
            border-color: #385575;
            color: #c4ddf5;
        }

        html[data-app-theme="dark"] .role-create-page .info-icon {
            background: #294b6c;
            color: #93c5fd;
        }

        html[data-app-theme="dark"] .role-create-page .error-box {
            background: #49272e;
            border-color: #70414a;
            color: #fda4af;
        }

        html[data-app-theme="dark"] .role-create-page .btn-submit {
            background: #315d86;
            color: #ffffff;
        }

        html[data-app-theme="dark"] .role-create-page .btn-submit:hover {
            background: #3d719f;
        }

        html[data-app-theme="dark"] .role-create-page .alert-danger {
            background: #49272e;
            color: #fda4af;
            border-color: #70414a;
        }

        html[data-app-theme="dark"] .role-create-page .alert-success {
            background: #173e35;
            color: #86efac;
            border-color: #285c4b;
        }

        html[data-app-theme="dark"] .role-create-page .btn-close {
            filter: invert(1) grayscale(100%) brightness(200%);
        }

        /* =========================================================
       ULTRA PRO
    ========================================================= */

        html[data-app-theme="ultra-pro"] .role-create-page {
            --rc-border: #334155;
            --rc-muted: #9aaabe;
            --rc-text: #e5edf7;
            --rc-card: #1e293b;
            --rc-soft: #263449;
            --rc-shadow: 0 6px 22px rgba(0, 0, 0, .2);
        }

        html[data-app-theme="ultra-pro"] .role-create-page .create-card {
            background: #1e293b;
            border-color: #334155;
        }

        html[data-app-theme="ultra-pro"] .role-create-page .btn-back,
        html[data-app-theme="ultra-pro"] .role-create-page .btn-cancel {
            background: #1e293b;
            color: #e5edf7;
            border-color: #334155;
        }

        html[data-app-theme="ultra-pro"] .role-create-page .btn-back:hover,
        html[data-app-theme="ultra-pro"] .role-create-page .btn-cancel:hover {
            background: #263449;
            color: #ffffff;
        }

        html[data-app-theme="ultra-pro"] .role-create-page .section-icon {
            background: #203b58;
            color: #93c5fd;
        }

        html[data-app-theme="ultra-pro"] .role-create-page .form-control {
            background: #263449;
            color: #e5edf7;
            border-color: #334155;
        }

        html[data-app-theme="ultra-pro"] .role-create-page .form-control:focus {
            background: #263449;
            color: #ffffff;
            border-color: #6b9bc9;
        }

        html[data-app-theme="ultra-pro"] .role-create-page .info-box {
            background: #203b58;
            border-color: #385575;
            color: #c4ddf5;
        }

        html[data-app-theme="ultra-pro"] .role-create-page .info-icon {
            background: #294b6c;
            color: #93c5fd;
        }

        html[data-app-theme="ultra-pro"] .role-create-page .error-box {
            background: #49272e;
            border-color: #70414a;
            color: #fda4af;
        }

        html[data-app-theme="ultra-pro"] .role-create-page .btn-submit {
            background: #315d86;
            color: #ffffff;
        }

        html[data-app-theme="ultra-pro"] .role-create-page .btn-submit:hover {
            background: #3d719f;
        }

        html[data-app-theme="ultra-pro"] .role-create-page .alert-danger {
            background: #49272e;
            color: #fda4af;
            border-color: #70414a;
        }

        html[data-app-theme="ultra-pro"] .role-create-page .btn-close {
            filter: invert(1) grayscale(100%) brightness(200%);
        }

        /* =========================================================
       EMERALD
    ========================================================= */

        html[data-app-theme="emerald"] .role-create-page .create-header {
            background: linear-gradient(120deg, #126347, #16865d);
        }

        html[data-app-theme="emerald"] .role-create-page .header-icon {
            color: #a8f0cb;
        }

        html[data-app-theme="emerald"] .role-create-page .section-icon {
            background: #e2f5eb;
            color: #16865d;
        }

        html[data-app-theme="emerald"] .role-create-page .btn-submit {
            background: #16865d;
        }

        html[data-app-theme="emerald"] .role-create-page .btn-submit:hover {
            background: #126b4a;
        }

        /* =========================================================
       CRÈME PRESTIGE — WARM
    ========================================================= */

        html[data-app-theme="warm"] .role-create-page .create-header {
            background: linear-gradient(120deg, #75451f, #b66b37);
        }

        html[data-app-theme="warm"] .role-create-page .header-icon {
            color: #ffe0bd;
        }

        html[data-app-theme="warm"] .role-create-page .section-icon {
            background: #f8eadb;
            color: #a96c3d;
        }

        html[data-app-theme="warm"] .role-create-page .btn-submit {
            background: #9c6437;
        }

        html[data-app-theme="warm"] .role-create-page .btn-submit:hover {
            background: #75451f;
        }

        /* RESPONSIVE */
        @media(max-width:767.98px) {
            .role-create-page .create-header {
                padding: 19px;
            }

            .role-create-page .create-header h4 {
                font-size: 1rem;
            }

            .role-create-page .form-actions {
                flex-direction: column-reverse;
                align-items: stretch;
            }

            .role-create-page .btn-cancel,
            .role-create-page .btn-submit {
                width: 100%;
            }
        }
    </style>

    <div class="container-fluid px-3 px-md-4 py-4 role-create-page">

        {{-- NAVIGATION --}}
        <div class="d-flex align-items-center gap-3 mb-4 flex-wrap">

            <a href="{{ route('config.roles.index') }}" class="btn-back">
                <i class="bi bi-arrow-left"></i>
                Retour
            </a>

            <div>
                <h5 class="fw-bold mb-1" style="color:var(--rc-text)">
                    Création d'un rôle
                </h5>
                <p class="mb-0" style="color:var(--rc-muted);font-size:.8rem">
                    Ajoutez un nouveau profil d'accès à EduManage.
                </p>
            </div>

        </div>

        {{-- CARTE PRINCIPALE --}}
        <div class="create-card">

            {{-- HEADER --}}
            <div class="create-header d-flex align-items-center gap-3">

                <div class="header-icon">
                    <i class="bi bi-shield-plus"></i>
                </div>

                <div>
                    <h4>Nouveau rôle</h4>
                    <p class="header-subtitle">
                        Définissez le nom du rôle avant de configurer ses permissions.
                    </p>
                </div>

            </div>

            <div class="p-3 p-md-4">

                <div class="form-section">

                    {{-- ERREURS --}}
                    @if ($errors->any())
                        <div class="error-box mb-4">
                            <div class="fw-bold">
                                <i class="bi bi-exclamation-triangle-fill me-2"></i>
                                Veuillez corriger les erreurs suivantes :
                            </div>

                            <ul>
                                @foreach ($errors->all() as $error)
                                    <li>{{ $error }}</li>
                                @endforeach
                            </ul>
                        </div>
                    @endif

                    {{-- TITRE DE SECTION --}}
                    <div class="section-heading">

                        <div class="section-icon">
                            <i class="bi bi-card-list"></i>
                        </div>

                        <div>
                            <h5>Informations du rôle</h5>
                            <p>Renseignez les informations principales du nouveau rôle.</p>
                        </div>

                    </div>

                    {{-- FORMULAIRE --}}
                    <form action="{{ route('config.roles.store') }}" method="POST">
                        @csrf

                        <div class="mb-4">

                            <label for="name" class="form-label">
                                Nom du rôle
                                <span class="required-mark">*</span>
                            </label>

                            <div class="input-wrapper">
                                <i class="bi bi-shield-check"></i>

                                <input type="text" id="name" name="name"
                                    class="form-control @error('name') is-invalid @enderror" value="{{ old('name') }}"
                                    placeholder="Ex. : Enseignant, Comptable, Secrétaire" maxlength="100" required
                                    autofocus>
                            </div>

                            @error('name')
                                <div class="invalid-feedback d-block">
                                    {{ $message }}
                                </div>
                            @enderror

                            <div class="form-text">
                                <i class="bi bi-info-circle me-1"></i>
                                Choisissez un nom clair et facilement identifiable.
                                Vous pourrez ensuite définir les permissions de ce rôle.
                            </div>

                        </div>

                        {{-- INFORMATION IMPORTANTE --}}
                        <div class="info-box mb-4">

                            <div class="info-icon">
                                <i class="bi bi-info-circle-fill"></i>
                            </div>

                            <div>
                                <div class="info-title">
                                    Rôle administrateur protégé
                                </div>

                                <p class="info-text">
                                    Le rôle <strong>Administrateur</strong> est réservé
                                    au système. Il ne peut pas être recréé depuis ce formulaire.
                                    Les permissions du nouveau rôle pourront être configurées
                                    après sa création.
                                </p>
                            </div>

                        </div>

                        {{-- ACTIONS --}}
                        <div class="form-actions">

                            <a href="{{ route('config.roles.index') }}" class="btn-cancel">
                                <i class="bi bi-x-circle"></i>
                                Annuler
                            </a>

                            <button type="submit" class="btn-submit">
                                <i class="bi bi-check-circle-fill"></i>
                                Créer le rôle
                            </button>

                        </div>

                    </form>

                </div>

            </div>

        </div>

    </div>

@endsection
