@extends('super-admin.layouts.app')

@section('title', 'Modifier un établissement')
@section('page-heading', 'Modifier un établissement')

@section('content')

    <style>
        .sa-edit-page {
            color: #252b36;
        }

        .sa-edit-header {
            background: linear-gradient(120deg, #20232b, #383b45);
            border-radius: 18px;
            padding: 26px;
            color: #fff;
            box-shadow: 0 8px 25px rgba(0, 0, 0, .10);
        }

        .sa-edit-icon {
            width: 52px;
            height: 52px;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            background: rgba(230, 57, 70, .18);
            color: #ff6875;
            border-radius: 15px;
            font-size: 25px;
            flex-shrink: 0;
        }

        .sa-edit-card {
            background: #fff;
            border: 1px solid #edf0f3;
            border-radius: 18px;
            box-shadow: 0 5px 20px rgba(20, 25, 35, .05);
            overflow: hidden;
        }

        .sa-edit-card-header {
            padding: 22px 26px;
            border-bottom: 1px solid #edf0f3;
        }

        .sa-edit-card-body {
            padding: 28px;
        }

        .sa-edit-page .form-label {
            color: #343a46;
            font-size: 13px;
            font-weight: 700;
            margin-bottom: 8px;
        }

        .sa-edit-page .form-control,
        .sa-edit-page .form-select {
            min-height: 46px;
            border: 1px solid #e2e5ea;
            border-radius: 10px;
            box-shadow: none;
            font-size: 14px;
        }

        .sa-edit-page textarea.form-control {
            min-height: 100px;
        }

        .sa-edit-page .form-control:focus,
        .sa-edit-page .form-select:focus {
            border-color: #e63946;
            box-shadow: 0 0 0 3px rgba(230, 57, 70, .10);
        }

        .sa-edit-page .input-group-text {
            background: #f8f9fb;
            border-color: #e2e5ea;
            color: #737b88;
            border-radius: 10px 0 0 10px;
        }

        .sa-edit-page .input-group .form-control {
            border-radius: 0 10px 10px 0;
        }

        .sa-btn-red {
            background: #e63946;
            color: #fff;
            border: 1px solid #e63946;
            border-radius: 10px;
            padding: 11px 20px;
            font-weight: 600;
            transition: .2s;
        }

        .sa-btn-red:hover {
            background: #bd1e32;
            border-color: #bd1e32;
            color: #fff;
            transform: translateY(-1px);
        }

        .sa-btn-light {
            background: #fff;
            color: #555e6b;
            border: 1px solid #dfe2e7;
            border-radius: 10px;
            padding: 11px 20px;
            font-weight: 600;
            text-decoration: none;
        }

        .sa-btn-light:hover {
            background: #f3f4f6;
            color: #252b36;
        }

        .sa-edit-divider {
            border-color: #edf0f3;
            opacity: 1;
        }

        .sa-required {
            color: #e63946;
        }

        .sa-edit-info {
            background: #fff5f5;
            border: 1px solid #ffe0e3;
            border-radius: 12px;
            padding: 14px 16px;
            color: #8f3540;
            font-size: 13px;
        }

        .sa-admin-info {
            background: #f0f5ff;
            border: 1px solid #dce7ff;
            color: #35558c;
            padding: 14px 16px;
            border-radius: 12px;
            font-size: 13px;
        }

        .sa-section-title {
            font-weight: 800;
            color: #273449;
            font-size: 16px;
        }

        @media (max-width:767px) {
            .sa-edit-header {
                padding: 20px;
            }

            .sa-edit-card-body {
                padding: 20px;
            }

            .sa-edit-card-header {
                padding: 18px 20px;
            }

            .sa-edit-actions {
                flex-direction: column-reverse;
            }

            .sa-edit-actions a,
            .sa-edit-actions button {
                width: 100%;
                justify-content: center;
            }
        }
    </style>

    <div class="container-fluid py-4 sa-edit-page">

        {{-- EN-TÊTE --}}
        <div class="sa-edit-header mb-4">
            <div class="d-flex flex-wrap justify-content-between align-items-center gap-3">

                <div class="d-flex align-items-center gap-3">
                    <div class="sa-edit-icon">
                        <i class="bi bi-pencil-square"></i>
                    </div>

                    <div>
                        <h2 class="fw-bold text-white mb-1">
                            Modifier l'établissement
                        </h2>

                        <p class="text-white-50 mb-0">
                            Mettre à jour les informations de
                            <strong class="text-white">{{ $etablissement->nom }}</strong>.
                        </p>
                    </div>
                </div>

                <a href="{{ route('super-admin.ecoles.index') }}" class="sa-btn-light d-inline-flex align-items-center">
                    <i class="bi bi-arrow-left me-2"></i>
                    Retour à la liste
                </a>
            </div>
        </div>

        {{-- SUCCÈS --}}
        @if (session('success'))
            <div class="alert alert-success alert-dismissible fade show rounded-3 shadow-sm mb-4">
                <i class="bi bi-check-circle-fill me-2"></i>
                {{ session('success') }}

                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Fermer"></button>
            </div>
        @endif

        {{-- ERREURS --}}
        @if ($errors->any())
            <div class="alert alert-danger rounded-3 mb-4">
                <div class="fw-bold mb-2">
                    <i class="bi bi-exclamation-triangle-fill me-2"></i>
                    Certaines informations doivent être corrigées.
                </div>

                <ul class="mb-0 ps-4">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <div class="sa-edit-card">

            <div class="sa-edit-card-header">
                <h5 class="fw-bold mb-1">
                    <i class="bi bi-building me-2" style="color:#e63946;"></i>
                    Modification de l'établissement
                </h5>

                <small class="text-muted">
                    Modifiez les informations puis enregistrez les changements.
                </small>
            </div>

            <div class="sa-edit-card-body">

                <div class="sa-edit-info mb-4">
                    <i class="bi bi-info-circle-fill me-2"></i>
                    Les champs marqués d'un astérisque
                    (<span class="sa-required">*</span>) sont obligatoires.
                </div>

                <form method="POST" action="{{ route('super-admin.ecoles.update', $etablissement->id) }}">

                    @csrf
                    @method('PUT')

                    {{-- ÉTABLISSEMENT --}}
                    <div class="sa-section-title mb-3">
                        <i class="bi bi-building me-2" style="color:#e63946;"></i>
                        Informations de l'établissement
                    </div>

                    <div class="row g-4">

                        <div class="col-md-6">
                            <label for="nom" class="form-label">
                                Nom de l'établissement <span class="sa-required">*</span>
                            </label>

                            <input type="text" id="nom" name="nom"
                                value="{{ old('nom', $etablissement->nom) }}"
                                class="form-control @error('nom') is-invalid @enderror" required>

                            @error('nom')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="col-md-6">
                            <label for="slug" class="form-label">
                                Identifiant URL (slug) <span class="sa-required">*</span>
                            </label>

                            <input type="text" id="slug" name="slug"
                                value="{{ old('slug', $etablissement->slug) }}"
                                class="form-control @error('slug') is-invalid @enderror" required>

                            @error('slug')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="col-md-6">
                            <label for="email" class="form-label">E-mail de l'établissement</label>

                            <div class="input-group">
                                <span class="input-group-text"><i class="bi bi-envelope"></i></span>
                                <input type="email" id="email" name="email"
                                    value="{{ old('email', $etablissement->email) }}"
                                    class="form-control @error('email') is-invalid @enderror"
                                    placeholder="contact@ecole.com">
                            </div>

                            @error('email')
                                <div class="text-danger small mt-1">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="col-md-6">
                            <label for="telephone" class="form-label">Téléphone</label>

                            <div class="input-group">
                                <span class="input-group-text"><i class="bi bi-telephone"></i></span>
                                <input type="text" id="telephone" name="telephone"
                                    value="{{ old('telephone', $etablissement->telephone) }}"
                                    class="form-control @error('telephone') is-invalid @enderror"
                                    placeholder="034 00 000 00">
                            </div>

                            @error('telephone')
                                <div class="text-danger small mt-1">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="col-12">
                            <label for="adresse" class="form-label">Adresse de l'établissement</label>

                            <textarea id="adresse" name="adresse" rows="3" class="form-control @error('adresse') is-invalid @enderror"
                                placeholder="Adresse complète...">{{ old('adresse', $etablissement->adresse) }}</textarea>

                            @error('adresse')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="col-md-6">
                            <label for="statut" class="form-label">
                                Statut de l'établissement <span class="sa-required">*</span>
                            </label>

                            <select id="statut" name="statut" class="form-select @error('statut') is-invalid @enderror"
                                required>
                                <option value="active" @selected(old('statut', $etablissement->statut) === 'active')>
                                    Active
                                </option>

                                <option value="suspendue" @selected(old('statut', $etablissement->statut) === 'suspendue')>
                                    Suspendue
                                </option>
                            </select>

                            @error('statut')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="col-md-6">
                            <label for="date_expiration" class="form-label">
                                Date d'expiration
                            </label>

                            <input type="date" id="date_expiration" name="date_expiration"
                                value="{{ old('date_expiration', $etablissement->date_expiration?->format('Y-m-d')) }}"
                                class="form-control @error('date_expiration') is-invalid @enderror">

                            @error('date_expiration')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror

                            <small class="text-muted d-block mt-2">
                                Laissez vide si aucune date d'expiration n'est définie.
                            </small>
                        </div>

                    </div>

                    <hr class="sa-edit-divider my-4">

                    {{-- COMPTE ADMINISTRATEUR --}}
                    <div class="sa-section-title mb-3">
                        <i class="bi bi-person-lock me-2" style="color:#e63946;"></i>
                        Compte administrateur
                    </div>

                    <div class="sa-admin-info mb-4">
                        <i class="bi bi-shield-lock-fill me-2"></i>

                        @if ($administrateur)
                            Modifiez les identifiants de connexion de l'administrateur.
                            Laissez le mot de passe vide pour conserver l'ancien.
                        @else
                            Aucun compte administrateur principal actif n'est associé à cet établissement.
                            La suppression ou la modification d'un autre utilisateur n'est pas autorisée ici.
                        @endif
                    </div>

                    <div class="row g-4">

                        <div class="col-md-6">
                            <label for="admin_name" class="form-label">
                                Nom complet de l'administrateur
                            </label>

                            <input type="text" id="admin_name" name="admin_name"
                                value="{{ old('admin_name', $administrateur?->name) }}"
                                class="form-control @error('admin_name') is-invalid @enderror"
                                placeholder="Nom et prénom">

                            @error('admin_name')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="col-md-6">
                            <label for="admin_email" class="form-label">
                                E-mail de connexion
                            </label>

                            <input type="email" id="admin_email" name="admin_email"
                                value="{{ old('admin_email', $administrateur?->email) }}"
                                class="form-control @error('admin_email') is-invalid @enderror"
                                placeholder="administrateur@ecole.com">

                            @error('admin_email')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="col-md-6">
                            <label for="admin_password" class="form-label">
                                Nouveau mot de passe
                            </label>

                            <input type="password" id="admin_password" name="admin_password"
                                class="form-control @error('admin_password') is-invalid @enderror"
                                placeholder="Laisser vide pour conserver l'ancien" minlength="8"
                                autocomplete="new-password">

                            @error('admin_password')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror

                            <small class="text-muted d-block mt-2">
                                Minimum 8 caractères. Facultatif.
                            </small>
                        </div>

                        <div class="col-md-6">
                            <label for="admin_password_confirmation" class="form-label">
                                Confirmer le nouveau mot de passe
                            </label>

                            <input type="password" id="admin_password_confirmation" name="admin_password_confirmation"
                                class="form-control" placeholder="Répéter le nouveau mot de passe" minlength="8"
                                autocomplete="new-password">
                        </div>

                    </div>

                    <hr class="sa-edit-divider my-4">

                    {{-- ACTIONS --}}
                    <div class="d-flex flex-wrap gap-2 justify-content-end sa-edit-actions">

                        <a href="{{ route('super-admin.ecoles.index') }}"
                            class="sa-btn-light d-inline-flex align-items-center">
                            <i class="bi bi-x-circle me-2"></i>
                            Annuler
                        </a>

                        <button type="submit" class="sa-btn-red d-inline-flex align-items-center">
                            <i class="bi bi-save me-2"></i>
                            Enregistrer les modifications
                        </button>

                    </div>

                </form>

                @if ($administrateur)
                    <hr class="sa-edit-divider my-4">

                    <div class="d-flex flex-wrap justify-content-between align-items-center gap-3">
                        <div>
                            <div class="fw-bold text-dark">
                                <i class="bi bi-person-x text-danger me-2"></i>
                                Suppression du compte administrateur
                            </div>

                            <small class="text-muted">
                                Seul le compte administrateur principal de cet établissement sera concerné.
                            </small>
                        </div>

                        @if (!in_array((int) $administrateur->id, [1, 11, 12, 15], true))
                            <form method="POST"
                                action="{{ route('super-admin.ecoles.administrateur.destroy', [$etablissement->id, $administrateur->id]) }}"
                                onsubmit="return confirm('Confirmer la suppression logique du compte administrateur {{ addslashes($administrateur->name) }} ?');">
                                @csrf
                                @method('DELETE')

                                <button type="submit" class="btn btn-outline-danger rounded-3">
                                    <i class="bi bi-trash me-2"></i>
                                    Supprimer ce compte
                                </button>
                            </form>
                        @else
                            <span class="badge bg-secondary">
                                <i class="bi bi-shield-lock me-1"></i>
                                Compte protégé
                            </span>
                        @endif
                    </div>
                @endif

            </div>
        </div>
    </div>

@endsection
