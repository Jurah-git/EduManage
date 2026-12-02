@extends('layouts.app')

@section('content')

    <style>
        .users-create-page {
            --uc-bg: #ffffff;
            --uc-card: #ffffff;
            --uc-soft: #f5f8fc;
            --uc-border: #e2e8f0;
            --uc-text: #243247;
            --uc-muted: #718096;
            --uc-primary: #2457a7;
            --uc-primary-dark: #173b73;
            --uc-gold: #e9b949;
            color: var(--uc-text);
        }

        html[data-app-theme="dark"] .users-create-page {
            --uc-bg: #172235;
            --uc-card: #1e2c42;
            --uc-soft: #26364e;
            --uc-border: #3a4b64;
            --uc-text: #edf3fc;
            --uc-muted: #aab8cc;
            --uc-primary: #78aaff;
            --uc-primary-dark: #4d83d4;
            --uc-gold: #f2cc70;
        }

        html[data-app-theme="ultra-pro"] .users-create-page {
            --uc-bg: #111827;
            --uc-card: #182438;
            --uc-soft: #223149;
            --uc-border: #35445b;
            --uc-text: #f1f5f9;
            --uc-muted: #a8b5c7;
            --uc-primary: #75a9ff;
            --uc-primary-dark: #3976d8;
            --uc-gold: #f2cc70;
        }

        html[data-app-theme="emerald"] .users-create-page {
            --uc-primary: #16866b;
            --uc-primary-dark: #10634f;
            --uc-gold: #d8b45b;
        }

        html[data-app-theme="warm"] .users-create-page {
            --uc-bg: #fffaf0;
            --uc-card: #fffdf8;
            --uc-soft: #f7efe0;
            --uc-border: #e9dcc5;
            --uc-text: #493d30;
            --uc-muted: #887967;
            --uc-primary: #98713e;
            --uc-primary-dark: #76552e;
            --uc-gold: #d8b45b;
        }

        .users-create-page .create-card {
            background: var(--uc-card);
            border: 1px solid var(--uc-border);
            border-radius: 20px;
            overflow: hidden;
            box-shadow: 0 12px 35px rgba(15, 35, 65, .09);
        }

        .users-create-page .create-header {
            padding: 25px 30px;
            color: #fff;
            background: linear-gradient(120deg, #0b1933, #2457a7);
            border-bottom: 3px solid var(--uc-gold);
        }

        .users-create-page .create-header h4 {
            font-weight: 750;
            margin: 0;
        }

        .users-create-page .create-header p {
            margin: 7px 0 0;
            color: rgba(255, 255, 255, .78);
            font-size: .9rem;
        }

        .users-create-page .create-body {
            padding: 30px;
            background: var(--uc-bg);
        }

        .users-create-page .section-title {
            display: flex;
            align-items: center;
            gap: 11px;
            color: var(--uc-primary);
            font-size: 1.02rem;
            font-weight: 750;
            margin: 0 0 20px;
        }

        .users-create-page .section-icon {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            width: 37px;
            height: 37px;
            flex-shrink: 0;
            border-radius: 11px;
            color: var(--uc-primary);
            background: var(--uc-soft);
            font-size: 1.1rem;
        }

        .users-create-page .form-label {
            color: var(--uc-text);
            font-size: .88rem;
            font-weight: 650;
            margin-bottom: 7px;
        }

        .users-create-page .form-control,
        .users-create-page .form-select {
            min-height: 45px;
            color: var(--uc-text);
            background-color: var(--uc-card);
            border: 1px solid var(--uc-border);
            border-radius: 10px;
            padding: 10px 13px;
            font-size: .92rem;
            transition: border-color .2s, box-shadow .2s;
        }

        .users-create-page textarea.form-control {
            min-height: 90px;
        }

        .users-create-page .form-control:focus,
        .users-create-page .form-select:focus {
            color: var(--uc-text);
            background-color: var(--uc-card);
            border-color: var(--uc-primary);
            box-shadow: 0 0 0 3px color-mix(in srgb, var(--uc-primary) 16%, transparent);
        }

        .users-create-page .form-control::placeholder {
            color: var(--uc-muted);
            opacity: .8;
        }

        .users-create-page .form-text,
        .users-create-page .text-muted {
            color: var(--uc-muted) !important;
        }

        .users-create-page .section-divider {
            border: 0;
            border-top: 1px solid var(--uc-border);
            margin: 27px 0;
            opacity: 1;
        }

        .users-create-page .association-box {
            padding: 18px;
            background: var(--uc-soft);
            border: 1px solid var(--uc-border);
            border-radius: 13px;
            margin-bottom: 20px;
        }

        .users-create-page .association-box .form-control,
        .users-create-page .association-box .form-select {
            background-color: var(--uc-card);
        }

        /* PHOTO DE PROFIL - STYLE PROFESSIONNEL */
        .users-create-page .photo-profile-card {
            display: flex;
            align-items: center;
            gap: 25px;
            padding: 24px;
            background: var(--uc-soft);
            border: 1px solid var(--uc-border);
            border-radius: 16px;
        }

        .users-create-page .photo-preview-wrapper {
            position: relative;
            width: 116px;
            height: 116px;
            flex-shrink: 0;
        }

        .users-create-page .photo-preview {
            width: 116px;
            height: 116px;
            display: block;
            object-fit: cover;
            border-radius: 50%;
            border: 4px solid var(--uc-card);
            box-shadow: 0 4px 15px rgba(0, 0, 0, .13);
            background: var(--uc-card);
        }

        .users-create-page .photo-camera-icon {
            position: absolute;
            right: 0;
            bottom: 3px;
            width: 35px;
            height: 35px;
            display: flex;
            align-items: center;
            justify-content: center;
            color: #fff;
            background: var(--uc-primary);
            border: 3px solid var(--uc-card);
            border-radius: 50%;
            font-size: 15px;
        }

        .users-create-page .photo-upload-content {
            flex: 1;
            min-width: 0;
        }

        .users-create-page .photo-upload-title {
            color: var(--uc-text);
            font-size: 1rem;
            font-weight: 750;
            margin-bottom: 5px;
        }

        .users-create-page .photo-upload-description {
            color: var(--uc-muted);
            font-size: .86rem;
            margin-bottom: 14px;
        }

        .users-create-page .photo-file-input {
            display: none;
        }

        .users-create-page .photo-select-btn {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 9px;
            padding: 10px 17px;
            color: #fff;
            background: linear-gradient(120deg, #2457a7, #3478cf);
            border: 0;
            border-radius: 9px;
            font-size: .88rem;
            font-weight: 700;
            cursor: pointer;
            transition: .2s ease;
        }

        .users-create-page .photo-select-btn:hover {
            color: #fff;
            transform: translateY(-2px);
            box-shadow: 0 5px 14px rgba(36, 87, 167, .25);
        }

        .users-create-page .photo-file-name {
            display: block;
            margin-top: 10px;
            color: var(--uc-muted);
            font-size: .82rem;
            overflow-wrap: anywhere;
        }

        .users-create-page .photo-remove-btn {
            display: none;
            margin-top: 9px;
            padding: 0;
            color: #dc5454;
            background: none;
            border: 0;
            font-size: .83rem;
            font-weight: 650;
            cursor: pointer;
        }

        .users-create-page .photo-remove-btn:hover {
            color: #b02a37;
            text-decoration: underline;
        }

        .users-create-page .password-wrapper {
            position: relative;
        }

        .users-create-page .password-wrapper .form-control {
            padding-right: 48px;
        }

        .users-create-page .password-toggle {
            position: absolute;
            top: 50%;
            right: 7px;
            transform: translateY(-50%);
            width: 34px;
            height: 34px;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            border: 0;
            border-radius: 8px;
            background: transparent;
            color: var(--uc-muted);
            cursor: pointer;
            z-index: 2;
        }

        .users-create-page .password-toggle:hover {
            color: var(--uc-primary);
            background: var(--uc-soft);
        }

        .users-create-page .password-toggle:focus-visible {
            outline: 2px solid var(--uc-primary);
        }

        .users-create-page .form-actions {
            display: flex;
            flex-wrap: wrap;
            gap: 10px;
            padding-top: 5px;
        }

        .users-create-page .btn-create {
            color: #fff;
            background: linear-gradient(120deg, #16865f, #20a477);
            border: 0;
            border-radius: 10px;
            padding: 11px 22px;
            font-weight: 700;
            transition: transform .2s, box-shadow .2s;
        }

        .users-create-page .btn-create:hover {
            color: #fff;
            transform: translateY(-2px);
            box-shadow: 0 6px 16px rgba(22, 134, 95, .23);
        }

        .users-create-page .btn-back {
            color: var(--uc-text);
            background: var(--uc-soft);
            border: 1px solid var(--uc-border);
            border-radius: 10px;
            padding: 11px 20px;
            font-weight: 650;
        }

        .users-create-page .btn-back:hover {
            color: var(--uc-primary);
            border-color: var(--uc-primary);
        }

        .users-create-page .alert {
            border-radius: 11px;
        }

        .users-create-page .required-star {
            color: #dc3545;
        }

        @media (max-width: 767px) {
            .users-create-page .create-body {
                padding: 20px 16px;
            }

            .users-create-page .create-header {
                padding: 21px 18px;
            }

            .users-create-page .photo-profile-card {
                align-items: center;
                flex-direction: column;
                text-align: center;
                padding: 22px 15px;
            }

            .users-create-page .photo-upload-content {
                width: 100%;
            }

            .users-create-page .photo-select-btn {
                width: 100%;
            }

            .users-create-page .form-actions {
                flex-direction: column;
            }

            .users-create-page .form-actions .btn {
                width: 100%;
            }
        }
    </style>

    <div class="container-fluid users-create-page py-3 py-md-4">

        <div class="create-card">

            {{-- EN-TÊTE --}}
            <div class="create-header">
                <div class="d-flex align-items-center gap-3">
                    <div class="rounded-3 d-flex align-items-center justify-content-center"
                        style="width:48px;height:48px;background:rgba(255,255,255,.15);">
                        <i class="bi bi-person-plus-fill fs-3"></i>
                    </div>

                    <div>
                        <h4>Créer un compte utilisateur</h4>
                        <p>Enregistrez un nouvel utilisateur et configurez ses accès à EduManage.</p>
                    </div>
                </div>
            </div>

            <div class="create-body">

                {{-- ERREURS --}}
                @if ($errors->any())
                    <div class="alert alert-danger mb-4">
                        <div class="fw-bold mb-2">
                            <i class="bi bi-exclamation-triangle-fill me-2"></i>
                            Veuillez corriger les erreurs suivantes :
                        </div>
                        <ul class="mb-0 ps-4">
                            @foreach ($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                @endif

                <form method="POST" action="{{ route('config.users.store') }}" enctype="multipart/form-data">

                    @csrf

                    {{-- RÔLE ET ASSOCIATION --}}
                    <h5 class="section-title">
                        <span class="section-icon"><i class="bi bi-shield-lock"></i></span>
                        Rôle et association
                    </h5>

                    <div class="row">
                        <div class="col-lg-6 mb-3">
                            <label class="form-label">
                                Rôle du compte <span class="required-star">*</span>
                            </label>

                            <select name="role" id="roleUtilisateur" class="form-select" required>
                                <option value="">Sélectionner un rôle</option>
                                @foreach ($roles as $role)
                                    <option value="{{ $role->name }}" @selected(old('role') === $role->name)>
                                        {{ $role->name }}
                                    </option>
                                @endforeach
                            </select>
                        </div>
                    </div>

                    {{-- ASSOCIATION PARENT --}}
                    <div class="association-box" id="blocParent" style="display:none;">

                        <label class="form-label">
                            <i class="bi bi-people me-1"></i>
                            Fiche parent à associer <span class="required-star">*</span>
                        </label>

                        <select name="parent_id" id="parent_id" class="form-select">
                            <option value="">Sélectionner un parent</option>

                            @foreach ($parents as $parent)
                                <option value="{{ $parent->id }}" @selected(old('parent_id') == $parent->id)>
                                    {{ $parent->nom }} {{ $parent->prenom }}
                                    — {{ $parent->telephone ?? 'Sans téléphone' }}
                                </option>
                            @endforeach
                        </select>

                        @if ($parents->isEmpty())
                            <div class="alert alert-warning mt-3 mb-0">
                                <i class="bi bi-info-circle me-1"></i>
                                Tous les parents possèdent déjà un compte ou aucune fiche parent n'est disponible.
                            </div>
                        @endif
                    </div>

                    {{-- ASSOCIATION ÉLÈVE --}}
                    <div class="association-box" id="blocEleve" style="display:none;">

                        <label class="form-label">
                            <i class="bi bi-mortarboard me-1"></i>
                            Élève à associer au compte <span class="required-star">*</span>
                        </label>

                        <select name="eleve_id" id="eleve_id" class="form-select">
                            <option value="">Sélectionner un élève</option>

                            @foreach ($eleves as $eleve)
                                <option value="{{ $eleve->id }}" @selected(old('eleve_id') == $eleve->id)>
                                    {{ $eleve->nom }} {{ $eleve->prenom }}
                                    — {{ $eleve->matricule ?? 'Sans matricule' }}
                                </option>
                            @endforeach
                        </select>

                        @if ($eleves->isEmpty())
                            <div class="alert alert-warning mt-3 mb-0">
                                <i class="bi bi-info-circle me-1"></i>
                                Tous les élèves possèdent déjà un compte ou aucune fiche élève n'est disponible.
                            </div>
                        @endif

                        <small class="form-text d-block mt-2">
                            Le compte sera automatiquement associé à la fiche scolaire sélectionnée.
                        </small>
                    </div>

                    <hr class="section-divider">

                    {{-- PHOTO DE PROFIL --}}
                    <h5 class="section-title">
                        <span class="section-icon"><i class="bi bi-camera"></i></span>
                        Photo de profil
                    </h5>

                    <div class="photo-profile-card mb-4">

                        <div class="photo-preview-wrapper">
                            <img id="photoPreview" class="photo-preview"
                                src="https://ui-avatars.com/api/?name=Utilisateur&background=e9eff8&color=2457a7&size=200"
                                alt="Aperçu de la photo de profil">

                            <span class="photo-camera-icon">
                                <i class="bi bi-camera-fill"></i>
                            </span>
                        </div>

                        <div class="photo-upload-content">

                            <div class="photo-upload-title">
                                Photo de l'utilisateur
                            </div>

                            <div class="photo-upload-description">
                                Ajoutez une photo de profil pour identifier facilement cet utilisateur dans EduManage.
                            </div>

                            <input type="file" name="photo" id="photoInput" class="photo-file-input"
                                accept="image/jpeg,image/png,image/webp">

                            <label for="photoInput" class="photo-select-btn">
                                <i class="bi bi-cloud-arrow-up-fill"></i>
                                Choisir une photo
                            </label>

                            <span id="photoFileName" class="photo-file-name">
                                Aucune photo sélectionnée
                            </span>

                            <button type="button" id="removePhoto" class="photo-remove-btn">
                                <i class="bi bi-trash3 me-1"></i>
                                Retirer la photo
                            </button>

                            <small class="form-text d-block mt-2">
                                Formats acceptés : JPG, JPEG, PNG ou WEBP. Taille maximale : 2 Mo.
                            </small>

                        </div>
                    </div>

                    <hr class="section-divider">

                    {{-- INFORMATIONS PERSONNELLES --}}
                    <h5 class="section-title">
                        <span class="section-icon"><i class="bi bi-person-vcard"></i></span>
                        Informations personnelles
                    </h5>

                    <div class="row">

                        <div class="col-md-6 mb-3">
                            <label class="form-label">
                                Nom complet <span class="required-star">*</span>
                            </label>

                            <input type="text" name="name" class="form-control" value="{{ old('name') }}"
                                placeholder="Nom et prénom" required>
                        </div>

                        <div class="col-md-6 mb-3">
                            <label class="form-label">Sexe</label>

                            <select name="sexe" class="form-select">
                                <option value="">Sélectionner</option>
                                <option value="Masculin" @selected(old('sexe') == 'Masculin')>
                                    Masculin
                                </option>
                                <option value="Féminin" @selected(old('sexe') == 'Féminin')>
                                    Féminin
                                </option>
                            </select>
                        </div>

                        <div class="col-md-6 mb-3">
                            <label class="form-label">Date de naissance</label>

                            <input type="date" name="date_naissance" class="form-control"
                                value="{{ old('date_naissance') }}">
                        </div>

                        <div class="col-md-6 mb-3">
                            <label class="form-label">Téléphone</label>

                            <input type="text" name="telephone" class="form-control" value="{{ old('telephone') }}"
                                placeholder="Numéro de téléphone">
                        </div>

                        <div class="col-12 mb-3">
                            <label class="form-label">Adresse</label>

                            <textarea name="adresse" class="form-control" rows="3" placeholder="Adresse complète">{{ old('adresse') }}</textarea>
                        </div>

                    </div>

                    <hr class="section-divider">

                    {{-- INFORMATIONS PROFESSIONNELLES --}}
                    <h5 class="section-title">
                        <span class="section-icon"><i class="bi bi-briefcase"></i></span>
                        Informations professionnelles
                    </h5>

                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label class="form-label">Fonction</label>

                            <input type="text" name="fonction" class="form-control" value="{{ old('fonction') }}"
                                placeholder="Ex : Administrateur de l'établissement">
                        </div>
                    </div>

                    <hr class="section-divider">

                    {{-- INFORMATIONS DE CONNEXION --}}
                    <h5 class="section-title">
                        <span class="section-icon"><i class="bi bi-key"></i></span>
                        Informations de connexion
                    </h5>

                    <div class="row">

                        <div class="col-md-6 mb-3">
                            <label class="form-label">
                                Adresse e-mail <span class="required-star">*</span>
                            </label>

                            <input type="email" name="email" class="form-control" value="{{ old('email') }}"
                                placeholder="exemple@ecole.mg" autocomplete="email" required>
                        </div>

                        <div class="col-md-6 mb-3">
                            <label class="form-label">
                                Mot de passe <span class="required-star">*</span>
                            </label>

                            <div class="password-wrapper">
                                <input type="password" name="password" id="passwordUtilisateur" class="form-control"
                                    minlength="8" autocomplete="new-password" placeholder="Minimum 8 caractères"
                                    required>

                                <button type="button" class="password-toggle" data-target="passwordUtilisateur"
                                    aria-label="Afficher le mot de passe" title="Afficher ou masquer le mot de passe">
                                    <i class="bi bi-eye"></i>
                                </button>
                            </div>

                            <small class="form-text">
                                Le mot de passe doit contenir au minimum 8 caractères.
                            </small>
                        </div>

                        <div class="col-md-6 mb-3">
                            <label class="form-label">Statut du compte</label>

                            <select name="statut" class="form-select" required>
                                <option value="1" @selected(old('statut', '1') == '1')>
                                    Actif
                                </option>
                                <option value="0" @selected(old('statut') == '0')>
                                    Inactif
                                </option>
                            </select>
                        </div>

                    </div>

                    <hr class="section-divider">

                    {{-- BOUTONS --}}
                    <div class="form-actions">

                        <button type="submit" class="btn btn-create">
                            <i class="bi bi-check-circle-fill me-2"></i>
                            Créer le compte utilisateur
                        </button>

                        <a href="{{ route('config.users.list') }}" class="btn btn-back">
                            <i class="bi bi-arrow-left me-2"></i>
                            Retour à la liste
                        </a>

                    </div>

                </form>
            </div>
        </div>
    </div>

    <script>
        document.addEventListener('DOMContentLoaded', function() {

            // AFFICHAGE CONDITIONNEL PARENT / ÉLÈVE
            const roleSelect = document.getElementById('roleUtilisateur');

            const blocParent = document.getElementById('blocParent');
            const parentSelect = document.getElementById('parent_id');

            const blocEleve = document.getElementById('blocEleve');
            const eleveSelect = document.getElementById('eleve_id');

            function actualiserChamps() {

                const role = roleSelect.value.trim().toLowerCase();

                const estParent = role === 'parent';
                const estEleve = role === 'eleve' || role === 'élève';

                blocParent.style.display = estParent ? 'block' : 'none';
                parentSelect.required = estParent;
                parentSelect.disabled = !estParent;

                if (!estParent) {
                    parentSelect.value = '';
                }

                blocEleve.style.display = estEleve ? 'block' : 'none';
                eleveSelect.required = estEleve;
                eleveSelect.disabled = !estEleve;

                if (!estEleve) {
                    eleveSelect.value = '';
                }
            }

            roleSelect.addEventListener('change', actualiserChamps);
            actualiserChamps();


            // APERÇU ET GESTION DE LA PHOTO
            const photoInput = document.getElementById('photoInput');
            const photoPreview = document.getElementById('photoPreview');
            const photoFileName = document.getElementById('photoFileName');
            const removePhoto = document.getElementById('removePhoto');

            const photoParDefaut =
                'https://ui-avatars.com/api/?name=Utilisateur&background=e9eff8&color=2457a7&size=200';

            photoInput.addEventListener('change', function() {

                const file = this.files[0];

                if (!file) {
                    return;
                }

                const formatsAutorises = [
                    'image/jpeg',
                    'image/png',
                    'image/webp'
                ];

                if (!formatsAutorises.includes(file.type)) {
                    alert('Format non accepté. Choisissez une image JPG, PNG ou WEBP.');
                    this.value = '';
                    return;
                }

                if (file.size > 2 * 1024 * 1024) {
                    alert('La photo ne doit pas dépasser 2 Mo.');
                    this.value = '';
                    return;
                }

                const reader = new FileReader();

                reader.onload = function(event) {
                    photoPreview.src = event.target.result;
                };

                reader.readAsDataURL(file);

                photoFileName.textContent = file.name;
                removePhoto.style.display = 'inline-block';
            });

            removePhoto.addEventListener('click', function() {
                photoInput.value = '';
                photoPreview.src = photoParDefaut;
                photoFileName.textContent = 'Aucune photo sélectionnée';
                removePhoto.style.display = 'none';
            });


            // AFFICHER / MASQUER LE MOT DE PASSE
            document.querySelectorAll('.password-toggle').forEach(function(button) {

                button.addEventListener('click', function() {

                    const input = document.getElementById(this.dataset.target);
                    const icon = this.querySelector('i');

                    if (input.type === 'password') {
                        input.type = 'text';
                        icon.classList.remove('bi-eye');
                        icon.classList.add('bi-eye-slash');
                        this.setAttribute('aria-label', 'Masquer le mot de passe');
                    } else {
                        input.type = 'password';
                        icon.classList.remove('bi-eye-slash');
                        icon.classList.add('bi-eye');
                        this.setAttribute('aria-label', 'Afficher le mot de passe');
                    }
                });
            });

        });
    </script>

@endsection
