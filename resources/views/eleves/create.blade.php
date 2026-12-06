@extends('layouts.app')

@section('content')
    <div class="container-fluid mt-4 student-create-page">

        <div class="card border-0 shadow-lg student-create-card overflow-hidden">

            {{-- HEADER --}}
            <div class="student-create-header">

                <div>
                    <div class="student-create-eyebrow">
                        <i class="bi bi-mortarboard-fill"></i>
                        GESTION DES ÉLÈVES
                    </div>

                    <h3 class="mb-1 fw-bold">
                        Ajouter un élève
                    </h3>

                    <p class="mb-0 student-create-subtitle">
                        Enregistrez un nouvel élève dans votre établissement.
                    </p>
                </div>

                <div class="student-create-badge">
                    <i class="bi bi-person-plus-fill"></i>
                    Nouveau dossier
                </div>

            </div>

            {{-- BODY --}}
            <div class="card-body student-create-body">

                {{-- ERREURS --}}
                @if ($errors->any())
                    <div class="alert alert-danger student-create-alert">
                        <div class="d-flex align-items-center gap-2 mb-2">
                            <i class="bi bi-exclamation-triangle-fill"></i>
                            <strong>Veuillez vérifier les informations saisies.</strong>
                        </div>

                        <ul class="mb-0 ps-4">
                            @foreach ($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                @endif

                <form method="POST" action="{{ route('eleves.store') }}" enctype="multipart/form-data">

                    @csrf

                    {{-- PHOTO --}}
                    <div class="create-section">

                        <div class="create-section-heading">
                            <div class="create-section-icon blue">
                                <i class="bi bi-camera-fill"></i>
                            </div>

                            <div>
                                <h5>Photo de l'élève</h5>
                                <p>Ajoutez une photo pour identifier facilement l'élève.</p>
                            </div>
                        </div>

                        <div class="create-photo-container">

                            <div class="create-photo-preview">
                                <img id="studentPhotoPreview"
                                    src="https://ui-avatars.com/api/?name=Nouvel+Eleve&background=0D8ABC&color=fff&size=300"
                                    alt="Aperçu de la photo">
                            </div>

                            <div class="create-photo-content">
                                <h6>Photo de profil</h6>

                                <p>
                                    Sélectionnez une image depuis votre ordinateur.
                                </p>

                                <label for="studentPhotoInput" class="btn student-photo-button">
                                    <i class="bi bi-cloud-arrow-up"></i>
                                    Choisir une photo
                                </label>

                                <input type="file" name="photo" id="studentPhotoInput" class="d-none" accept="image/*">

                                <div class="create-photo-help">
                                    <i class="bi bi-info-circle"></i>
                                    La photo est facultative.
                                </div>
                            </div>

                        </div>

                    </div>

                    {{-- INFORMATIONS PERSONNELLES --}}
                    <div class="create-section">

                        <div class="create-section-heading">
                            <div class="create-section-icon purple">
                                <i class="bi bi-person-fill"></i>
                            </div>

                            <div>
                                <h5>Informations personnelles</h5>
                                <p>Renseignez les informations d'identité du nouvel élève.</p>
                            </div>
                        </div>

                        <div class="row g-4">

                            {{-- NOM --}}
                            <div class="col-md-6">
                                <label for="nom" class="student-form-label">
                                    Nom <span class="required-star">*</span>
                                </label>

                                <div class="student-input-wrapper">
                                    <i class="bi bi-person"></i>

                                    <input type="text" name="nom" id="nom" value="{{ old('nom') }}"
                                        class="form-control student-form-control" placeholder="Saisir le nom" required>
                                </div>
                            </div>

                            {{-- PRÉNOM --}}
                            <div class="col-md-6">
                                <label for="prenom" class="student-form-label">
                                    Prénom <span class="required-star">*</span>
                                </label>

                                <div class="student-input-wrapper">
                                    <i class="bi bi-person-badge"></i>

                                    <input type="text" name="prenom" id="prenom" value="{{ old('prenom') }}"
                                        class="form-control student-form-control" placeholder="Saisir le prénom" required>
                                </div>
                            </div>

                            {{-- SEXE --}}
                            <div class="col-md-6">
                                <label for="sexe" class="student-form-label">
                                    Sexe
                                </label>

                                <div class="student-input-wrapper">
                                    <i class="bi bi-gender-ambiguous"></i>

                                    <select name="sexe" id="sexe" class="form-select student-form-control">
                                        <option value="">Choisir le sexe</option>

                                        <option value="Masculin" {{ old('sexe') == 'Masculin' ? 'selected' : '' }}>
                                            Masculin
                                        </option>

                                        <option value="Féminin" {{ old('sexe') == 'Féminin' ? 'selected' : '' }}>
                                            Féminin
                                        </option>
                                    </select>
                                </div>
                            </div>

                            {{-- DATE DE NAISSANCE --}}
                            <div class="col-md-6">
                                <label for="date_naissance" class="student-form-label">
                                    Date de naissance
                                </label>

                                <div class="student-input-wrapper">
                                    <i class="bi bi-calendar-event"></i>

                                    <input type="date" name="date_naissance" id="date_naissance"
                                        value="{{ old('date_naissance') }}" class="form-control student-form-control">
                                </div>
                            </div>

                        </div>

                    </div>

                    {{-- INFORMATIONS SCOLAIRES --}}
                    <div class="create-section">

                        <div class="create-section-heading">
                            <div class="create-section-icon green">
                                <i class="bi bi-mortarboard-fill"></i>
                            </div>

                            <div>
                                <h5>Informations scolaires</h5>
                                <p>Choisissez la classe dans laquelle inscrire l'élève.</p>
                            </div>
                        </div>

                        <div class="row g-4">

                            {{-- CLASSE --}}
                            <div class="col-md-6">
                                <label for="classe_id" class="student-form-label">
                                    Classe <span class="required-star">*</span>
                                </label>

                                <div class="student-input-wrapper">
                                    <i class="bi bi-book-half"></i>

                                    <select name="classe_id" id="classe_id" class="form-select student-form-control"
                                        required>
                                        <option value="">Choisir une classe</option>

                                        @foreach ($classes as $classe)
                                            <option value="{{ $classe->id }}"
                                                {{ old('classe_id') == $classe->id ? 'selected' : '' }}>
                                                {{ $classe->nom }}
                                            </option>
                                        @endforeach
                                    </select>
                                </div>
                            </div>

                        </div>

                        {{-- INFORMATION AUTOMATIQUE --}}
                        <div class="student-auto-info">
                            <div class="student-auto-icon">
                                <i class="bi bi-magic"></i>
                            </div>

                            <div>
                                <h6>Génération automatique</h6>

                                <p class="mb-0">
                                    Le <strong>matricule</strong> et le
                                    <strong>numéro de classe</strong> seront générés
                                    automatiquement lors de l'enregistrement.
                                </p>
                            </div>
                        </div>

                    </div>

                    {{-- ACTIONS --}}
                    <div class="student-create-actions">

                        <div class="student-create-note">
                            <i class="bi bi-shield-check"></i>
                            Vérifiez les informations avant l'enregistrement.
                        </div>

                        <div class="d-flex flex-wrap gap-2">

                            <button type="submit" class="btn student-submit-button">
                                <i class="bi bi-check-circle-fill"></i>
                                Enregistrer l'élève
                            </button>

                            <a href="{{ route('eleves.index') }}" class="btn student-cancel-button">
                                <i class="bi bi-arrow-left"></i>
                                Retour
                            </a>

                        </div>

                    </div>

                </form>

            </div>
        </div>

    </div>

    {{-- APERÇU PHOTO --}}
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            const input = document.getElementById('studentPhotoInput');
            const preview = document.getElementById('studentPhotoPreview');

            if (input && preview) {
                input.addEventListener('change', function(event) {
                    const file = event.target.files[0];

                    if (file && file.type.startsWith('image/')) {
                        preview.src = URL.createObjectURL(file);
                    }
                });
            }
        });
    </script>

    <style>
        /* =====================================================
               PAGE CRÉATION ÉLÈVE
            ===================================================== */

        .student-create-page {
            --create-navy: #0b1933;
            --create-blue: #2563eb;
            --create-gold: #f2cc70;
            --create-text: #0f172a;
            --create-muted: #64748b;
            --create-surface: #ffffff;
            --create-soft: #f8fafc;
            --create-border: #e2e8f0;
        }

        .student-create-card {
            border-radius: 23px;
            background: var(--create-surface);
            border: 1px solid var(--create-border) !important;
            box-shadow: 0 15px 45px rgba(15, 23, 42, .08) !important;
        }

        /* HEADER */

        .student-create-header {
            background: linear-gradient(120deg, #0b1933, #142b50 55%, #1d4d91);
            color: #fff;
            padding: 30px 36px;
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 20px;
            position: relative;
            overflow: hidden;
        }

        .student-create-header::after {
            content: "";
            position: absolute;
            width: 260px;
            height: 260px;
            border: 1px solid rgba(255, 255, 255, .08);
            border-radius: 50%;
            right: 100px;
            top: -150px;
            box-shadow: 0 0 0 35px rgba(255, 255, 255, .025),
                0 0 0 70px rgba(255, 255, 255, .02);
        }

        .student-create-header>div {
            position: relative;
            z-index: 1;
        }

        .student-create-eyebrow {
            color: var(--create-gold);
            font-size: 10px;
            font-weight: 800;
            letter-spacing: 1.7px;
            margin-bottom: 9px;
        }

        .student-create-header h3 {
            font-size: 25px;
            letter-spacing: -.5px;
        }

        .student-create-subtitle {
            font-size: 13px;
            color: rgba(255, 255, 255, .72);
        }

        .student-create-badge {
            background: rgba(255, 255, 255, .12);
            border: 1px solid rgba(255, 255, 255, .2);
            color: #fff;
            padding: 12px 18px;
            border-radius: 13px;
            font-size: 13px;
            font-weight: 800;
            white-space: nowrap;
            backdrop-filter: blur(10px);
        }

        .student-create-badge i {
            color: var(--create-gold);
            margin-right: 7px;
        }

        /* BODY */

        .student-create-body {
            padding: 32px 36px;
        }

        .student-create-alert {
            border-radius: 13px;
            font-size: 13px;
            margin-bottom: 28px;
        }

        /* SECTIONS */

        .create-section {
            padding-bottom: 30px;
            margin-bottom: 30px;
            border-bottom: 1px solid var(--create-border);
        }

        .create-section:last-of-type {
            margin-bottom: 25px;
        }

        .create-section-heading {
            display: flex;
            align-items: center;
            gap: 13px;
            margin-bottom: 25px;
        }

        .create-section-heading h5 {
            color: var(--create-text);
            font-size: 16px;
            font-weight: 800;
            margin: 0 0 4px;
        }

        .create-section-heading p {
            color: var(--create-muted);
            font-size: 12px;
            margin: 0;
        }

        .create-section-icon {
            width: 43px;
            height: 43px;
            border-radius: 13px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 19px;
            flex-shrink: 0;
        }

        .create-section-icon.blue {
            background: #dbeafe;
            color: #2563eb;
        }

        .create-section-icon.purple {
            background: #ede9fe;
            color: #7c3aed;
        }

        .create-section-icon.green {
            background: #dcfce7;
            color: #16a34a;
        }

        /* PHOTO */

        .create-photo-container {
            display: flex;
            align-items: center;
            gap: 25px;
            padding: 22px;
            border-radius: 17px;
            background: var(--create-soft);
            border: 1px solid var(--create-border);
        }

        .create-photo-preview {
            width: 115px;
            height: 115px;
            border-radius: 17px;
            overflow: hidden;
            flex-shrink: 0;
            border: 4px solid var(--create-surface);
            box-shadow: 0 6px 18px rgba(15, 23, 42, .12);
        }

        .create-photo-preview img {
            width: 100%;
            height: 100%;
            object-fit: cover;
        }

        .create-photo-content h6 {
            color: var(--create-text);
            font-size: 14px;
            font-weight: 800;
            margin-bottom: 6px;
        }

        .create-photo-content p {
            color: var(--create-muted);
            font-size: 12px;
            margin-bottom: 12px;
        }

        .student-photo-button {
            background: #eff6ff;
            color: #2563eb;
            border: 1px solid #bfdbfe;
            border-radius: 9px;
            padding: 9px 15px;
            font-size: 12px;
            font-weight: 800;
            cursor: pointer;
        }

        .student-photo-button:hover {
            background: #dbeafe;
            color: #1d4ed8;
        }

        .create-photo-help {
            margin-top: 10px;
            color: var(--create-muted);
            font-size: 11px;
        }

        /* FORMULAIRES */

        .student-form-label {
            display: block;
            color: var(--create-text);
            font-size: 12px;
            font-weight: 800;
            margin-bottom: 9px;
        }

        .required-star {
            color: #dc2626;
        }

        .student-input-wrapper {
            position: relative;
        }

        .student-input-wrapper>i {
            position: absolute;
            left: 14px;
            top: 50%;
            transform: translateY(-50%);
            color: #64748b;
            font-size: 15px;
            z-index: 2;
            pointer-events: none;
        }

        .student-form-control {
            min-height: 47px;
            border: 1px solid var(--create-border);
            border-radius: 11px;
            background-color: var(--create-soft);
            color: var(--create-text);
            padding: 10px 14px 10px 42px;
            font-size: 13px;
            font-weight: 600;
            box-shadow: none !important;
            transition: all .2s ease;
        }

        .student-form-control:focus {
            background-color: var(--create-surface);
            border-color: #60a5fa;
            box-shadow: 0 0 0 3px rgba(37, 99, 235, .1) !important;
        }

        .student-form-control::placeholder {
            color: #94a3b8;
            font-weight: 400;
        }

        /* GÉNÉRATION AUTOMATIQUE */

        .student-auto-info {
            display: flex;
            align-items: center;
            gap: 15px;
            padding: 18px 20px;
            margin-top: 25px;
            border-radius: 14px;
            background: #eff6ff;
            border: 1px solid #bfdbfe;
        }

        .student-auto-icon {
            width: 42px;
            height: 42px;
            flex-shrink: 0;
            border-radius: 12px;
            display: flex;
            align-items: center;
            justify-content: center;
            background: #dbeafe;
            color: #2563eb;
            font-size: 19px;
        }

        .student-auto-info h6 {
            color: #1e40af;
            font-size: 13px;
            font-weight: 800;
            margin-bottom: 5px;
        }

        .student-auto-info p {
            color: #475569;
            font-size: 12px;
            line-height: 1.6;
        }

        /* ACTIONS */

        .student-create-actions {
            display: flex;
            align-items: center;
            justify-content: space-between;
            flex-wrap: wrap;
            gap: 16px;
            padding-top: 22px;
            border-top: 1px solid var(--create-border);
        }

        .student-create-note {
            display: flex;
            align-items: center;
            gap: 8px;
            color: var(--create-muted);
            font-size: 11px;
            font-weight: 600;
        }

        .student-create-note i {
            color: #16a34a;
            font-size: 16px;
        }

        .student-submit-button,
        .student-cancel-button {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 8px;
            padding: 12px 19px;
            border-radius: 10px;
            font-size: 12px;
            font-weight: 800;
            transition: all .2s ease;
        }

        .student-submit-button {
            color: #fff;
            background: linear-gradient(135deg, #2563eb, #1d4ed8);
            border: 0;
            box-shadow: 0 5px 14px rgba(37, 99, 235, .2);
        }

        .student-submit-button:hover {
            color: #fff;
            background: linear-gradient(135deg, #1d4ed8, #1e40af);
            transform: translateY(-2px);
        }

        .student-cancel-button {
            color: #fff;
            background: #0f172a;
            border: 1px solid #0f172a;
        }

        .student-cancel-button:hover {
            color: #fff;
            background: #1e293b;
            transform: translateY(-2px);
        }

        /* RESPONSIVE */

        @media (max-width: 768px) {
            .student-create-header {
                align-items: flex-start;
                flex-direction: column;
                padding: 25px 22px;
            }

            .student-create-body {
                padding: 25px 20px;
            }

            .create-photo-container {
                align-items: flex-start;
                flex-direction: column;
            }

            .student-create-actions {
                align-items: stretch;
                flex-direction: column;
            }

            .student-create-actions>div:last-child {
                width: 100%;
            }

            .student-create-actions .btn {
                flex: 1;
            }
        }

        @media (max-width: 480px) {
            .student-create-body {
                padding: 20px 14px;
            }

            .student-create-header h3 {
                font-size: 21px;
            }

            .create-section-heading h5 {
                font-size: 14px;
            }

            .student-auto-info {
                align-items: flex-start;
                padding: 15px;
            }

            .student-submit-button,
            .student-cancel-button {
                padding: 11px 12px;
                font-size: 11px;
            }
        }

        /* =====================================================
               THÈME SOMBRE / ULTRA PRO
            ===================================================== */

        html[data-app-theme="dark"] .student-create-page,
        html[data-app-theme="ultra-pro"] .student-create-page {
            --create-surface: #172235;
            --create-soft: #1e293b;
            --create-border: #334155;
            --create-text: #f1f5f9;
            --create-muted: #a7b4c7;
        }

        html[data-app-theme="dark"] .student-form-control,
        html[data-app-theme="ultra-pro"] .student-form-control {
            color: #f1f5f9;
            color-scheme: dark;
        }

        html[data-app-theme="dark"] .student-form-control:focus,
        html[data-app-theme="ultra-pro"] .student-form-control:focus {
            background: #172235;
        }

        html[data-app-theme="dark"] .student-auto-info,
        html[data-app-theme="ultra-pro"] .student-auto-info {
            background: #1e3a5f;
            border-color: #334e70;
        }

        html[data-app-theme="dark"] .student-auto-info h6,
        html[data-app-theme="ultra-pro"] .student-auto-info h6 {
            color: #bfdbfe;
        }

        html[data-app-theme="dark"] .student-auto-info p,
        html[data-app-theme="ultra-pro"] .student-auto-info p {
            color: #cbd5e1;
        }

        /* =====================================================
               THÈME ÉMERAUDE
            ===================================================== */

        html[data-app-theme="emerald"] .student-create-header {
            background: linear-gradient(120deg, #064e3b, #065f46, #047857);
        }

        html[data-app-theme="emerald"] .student-submit-button {
            background: linear-gradient(135deg, #059669, #047857);
            box-shadow: 0 5px 14px rgba(5, 150, 105, .2);
        }

        html[data-app-theme="emerald"] .student-submit-button:hover {
            background: linear-gradient(135deg, #047857, #065f46);
        }

        html[data-app-theme="emerald"] .student-form-control:focus {
            border-color: #34d399;
            box-shadow: 0 0 0 3px rgba(5, 150, 105, .1) !important;
        }

        html[data-app-theme="emerald"] .student-auto-info {
            background: #ecfdf5;
            border-color: #a7f3d0;
        }

        html[data-app-theme="emerald"] .student-auto-icon {
            background: #d1fae5;
            color: #047857;
        }

        html[data-app-theme="emerald"] .student-auto-info h6 {
            color: #065f46;
        }

        /* =====================================================
               THÈME CRÈME / PRESTIGE
            ===================================================== */

        html[data-app-theme="warm"] .student-create-header {
            background: linear-gradient(120deg, #292018, #51402d, #78603c);
        }

        html[data-app-theme="warm"] .student-create-eyebrow {
            color: #f5d69a;
        }

        html[data-app-theme="warm"] .student-submit-button {
            background: linear-gradient(135deg, #9a7540, #79572e);
            box-shadow: 0 5px 14px rgba(121, 87, 46, .2);
        }

        html[data-app-theme="warm"] .student-submit-button:hover {
            background: linear-gradient(135deg, #79572e, #624522);
        }

        html[data-app-theme="warm"] .student-form-control:focus {
            border-color: #c4a574;
            box-shadow: 0 0 0 3px rgba(154, 117, 64, .1) !important;
        }

        html[data-app-theme="warm"] .student-auto-info {
            background: #f8f1e5;
            border-color: #e8d6b5;
        }

        html[data-app-theme="warm"] .student-auto-icon {
            background: #f0e2c8;
            color: #79572e;
        }

        html[data-app-theme="warm"] .student-auto-info h6 {
            color: #79572e;
        }

        html[data-app-theme="warm"] .student-auto-info p {
            color: #6b5a43;
        }
    </style>
@endsection
