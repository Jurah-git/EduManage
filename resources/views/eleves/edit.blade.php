@extends('layouts.app')

@section('content')
    <div class="container-fluid mt-4 student-edit-page">

        <div class="card border-0 shadow-lg student-edit-card overflow-hidden">

            {{-- HEADER --}}
            <div class="student-edit-header">

                <div>
                    <div class="student-edit-eyebrow">
                        <i class="bi bi-mortarboard-fill"></i>
                        GESTION DES ÉLÈVES
                    </div>

                    <h3 class="mb-1 fw-bold">
                        Modifier un élève
                    </h3>

                    <p class="mb-0 student-edit-subtitle">
                        Modifiez les informations personnelles et scolaires de l'élève.
                    </p>
                </div>

                <div class="student-edit-badge">
                    <i class="bi bi-person-vcard"></i>
                    {{ $eleve->matricule }}
                </div>

            </div>

            {{-- BODY --}}
            <div class="card-body student-edit-body">

                {{-- ERREURS DE VALIDATION --}}
                @if ($errors->any())
                    <div class="alert student-edit-alert alert-danger">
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

                <form method="POST" action="{{ route('eleves.update', $eleve) }}" enctype="multipart/form-data">

                    @csrf
                    @method('PUT')

                    {{-- SECTION PHOTO --}}
                    <div class="edit-section">

                        <div class="edit-section-heading">
                            <div class="edit-section-icon blue">
                                <i class="bi bi-camera-fill"></i>
                            </div>

                            <div>
                                <h5>Photo de l'élève</h5>
                                <p>Modifiez la photo de profil si nécessaire.</p>
                            </div>
                        </div>

                        <div class="photo-edit-container">

                            <div class="photo-edit-preview">
                                @if ($eleve->photo_url)
                                    <img id="studentPhotoPreview" src="{{ $eleve->photo_url }}"
                                        alt="Photo actuelle de l'élève">
                                @else
                                    <img id="studentPhotoPreview"
                                        src="https://ui-avatars.com/api/?name={{ urlencode($eleve->nom . ' ' . $eleve->prenom) }}&background=0D8ABC&color=fff&size=300"
                                        alt="Avatar de l'élève">
                                @endif
                            </div>

                            <div class="photo-edit-content">
                                <h6>Photo actuelle</h6>

                                <p>
                                    Sélectionnez une nouvelle image pour remplacer la photo actuelle.
                                </p>

                                <label for="studentPhotoInput" class="btn student-photo-button">
                                    <i class="bi bi-cloud-arrow-up"></i>
                                    Choisir une photo
                                </label>

                                <input type="file" name="photo" id="studentPhotoInput" class="d-none" accept="image/*">

                                <div class="photo-edit-help">
                                    <i class="bi bi-info-circle"></i>
                                    Formats image acceptés selon les règles de validation du serveur.
                                </div>
                            </div>

                        </div>

                    </div>

                    {{-- SECTION INFORMATIONS PERSONNELLES --}}
                    <div class="edit-section">

                        <div class="edit-section-heading">
                            <div class="edit-section-icon purple">
                                <i class="bi bi-person-fill"></i>
                            </div>

                            <div>
                                <h5>Informations personnelles</h5>
                                <p>Renseignez les informations d'identité de l'élève.</p>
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

                                    <input type="text" name="nom" id="nom"
                                        value="{{ old('nom', $eleve->nom) }}" class="form-control student-form-control"
                                        placeholder="Nom de l'élève" required>
                                </div>
                            </div>

                            {{-- PRÉNOM --}}
                            <div class="col-md-6">
                                <label for="prenom" class="student-form-label">
                                    Prénom <span class="required-star">*</span>
                                </label>

                                <div class="student-input-wrapper">
                                    <i class="bi bi-person-badge"></i>

                                    <input type="text" name="prenom" id="prenom"
                                        value="{{ old('prenom', $eleve->prenom) }}"
                                        class="form-control student-form-control" placeholder="Prénom de l'élève" required>
                                </div>
                            </div>

                            {{-- MATRICULE --}}
                            <div class="col-md-6">
                                <label for="matricule" class="student-form-label">
                                    Matricule
                                </label>

                                <div class="student-input-wrapper">
                                    <i class="bi bi-card-text"></i>

                                    <input type="text" name="matricule" id="matricule"
                                        value="{{ old('matricule', $eleve->matricule) }}"
                                        class="form-control student-form-control" placeholder="Matricule de l'élève">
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

                                        <option value="Masculin"
                                            {{ old('sexe', $eleve->sexe) == 'Masculin' ? 'selected' : '' }}>
                                            Masculin
                                        </option>

                                        <option value="Féminin"
                                            {{ old('sexe', $eleve->sexe) == 'Féminin' ? 'selected' : '' }}>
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
                                        value="{{ old('date_naissance', $eleve->date_naissance ? \Carbon\Carbon::parse($eleve->date_naissance)->format('Y-m-d') : '') }}"
                                        class="form-control student-form-control">
                                </div>
                            </div>

                        </div>

                    </div>

                    {{-- SECTION SCOLARITÉ --}}
                    <div class="edit-section">

                        <div class="edit-section-heading">
                            <div class="edit-section-icon green">
                                <i class="bi bi-mortarboard-fill"></i>
                            </div>

                            <div>
                                <h5>Informations scolaires</h5>
                                <p>Définissez la classe actuelle de l'élève.</p>
                            </div>
                        </div>

                        <div class="row g-4">

                            {{-- CLASSE --}}
                            <div class="col-md-6">
                                <label for="classe_id" class="student-form-label">
                                    Classe
                                </label>

                                <div class="student-input-wrapper">
                                    <i class="bi bi-book-half"></i>

                                    <select name="classe_id" id="classe_id" class="form-select student-form-control">
                                        <option value="">Choisir une classe</option>

                                        @foreach ($classes as $classe)
                                            <option value="{{ $classe->id }}"
                                                {{ old('classe_id', $eleve->classe_id) == $classe->id ? 'selected' : '' }}>
                                                {{ $classe->nom }}
                                            </option>
                                        @endforeach
                                    </select>
                                </div>
                            </div>

                        </div>

                    </div>

                    {{-- ACTIONS --}}
                    <div class="student-edit-actions">

                        <div class="student-edit-note">
                            <i class="bi bi-shield-check"></i>
                            Les modifications seront enregistrées dans le dossier de l'élève.
                        </div>

                        <div class="d-flex flex-wrap gap-2">

                            <button type="submit" class="btn student-submit-button">
                                <i class="bi bi-check-circle-fill"></i>
                                Enregistrer les modifications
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

    {{-- APERÇU DE LA NOUVELLE PHOTO --}}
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
                   PAGE MODIFICATION ÉLÈVE
                ===================================================== */

        .student-edit-page {
            --edit-navy: #0b1933;
            --edit-blue: #2563eb;
            --edit-gold: #f2cc70;
            --edit-text: #0f172a;
            --edit-muted: #64748b;
            --edit-surface: #ffffff;
            --edit-soft: #f8fafc;
            --edit-border: #e2e8f0;
        }

        .student-edit-card {
            border-radius: 23px;
            background: var(--edit-surface);
            border: 1px solid var(--edit-border) !important;
            box-shadow: 0 15px 45px rgba(15, 23, 42, .08) !important;
        }

        /* HEADER */

        .student-edit-header {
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

        .student-edit-header::after {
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

        .student-edit-header>div {
            position: relative;
            z-index: 1;
        }

        .student-edit-eyebrow {
            color: var(--edit-gold);
            font-size: 10px;
            font-weight: 800;
            letter-spacing: 1.7px;
            margin-bottom: 9px;
        }

        .student-edit-header h3 {
            font-size: 25px;
            letter-spacing: -.5px;
        }

        .student-edit-subtitle {
            font-size: 13px;
            color: rgba(255, 255, 255, .72);
        }

        .student-edit-badge {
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

        .student-edit-badge i {
            color: var(--edit-gold);
            margin-right: 7px;
        }

        /* BODY */

        .student-edit-body {
            padding: 32px 36px;
        }

        .student-edit-alert {
            border-radius: 13px;
            font-size: 13px;
            margin-bottom: 28px;
        }

        /* SECTIONS */

        .edit-section {
            padding-bottom: 30px;
            margin-bottom: 30px;
            border-bottom: 1px solid var(--edit-border);
        }

        .edit-section:last-of-type {
            margin-bottom: 25px;
        }

        .edit-section-heading {
            display: flex;
            align-items: center;
            gap: 13px;
            margin-bottom: 25px;
        }

        .edit-section-heading h5 {
            color: var(--edit-text);
            font-size: 16px;
            font-weight: 800;
            margin: 0 0 4px;
        }

        .edit-section-heading p {
            color: var(--edit-muted);
            font-size: 12px;
            margin: 0;
        }

        .edit-section-icon {
            width: 43px;
            height: 43px;
            border-radius: 13px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 19px;
            flex-shrink: 0;
        }

        .edit-section-icon.blue {
            background: #dbeafe;
            color: #2563eb;
        }

        .edit-section-icon.purple {
            background: #ede9fe;
            color: #7c3aed;
        }

        .edit-section-icon.green {
            background: #dcfce7;
            color: #16a34a;
        }

        /* PHOTO */

        .photo-edit-container {
            display: flex;
            align-items: center;
            gap: 25px;
            padding: 22px;
            border-radius: 17px;
            background: var(--edit-soft);
            border: 1px solid var(--edit-border);
        }

        .photo-edit-preview {
            width: 115px;
            height: 115px;
            border-radius: 17px;
            overflow: hidden;
            flex-shrink: 0;
            border: 4px solid var(--edit-surface);
            box-shadow: 0 6px 18px rgba(15, 23, 42, .12);
        }

        .photo-edit-preview img {
            width: 100%;
            height: 100%;
            object-fit: cover;
        }

        .photo-edit-content h6 {
            color: var(--edit-text);
            font-size: 14px;
            font-weight: 800;
            margin-bottom: 6px;
        }

        .photo-edit-content p {
            color: var(--edit-muted);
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

        .photo-edit-help {
            margin-top: 10px;
            color: var(--edit-muted);
            font-size: 11px;
        }

        /* FORMULAIRES */

        .student-form-label {
            display: block;
            color: var(--edit-text);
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
            border: 1px solid var(--edit-border);
            border-radius: 11px;
            background-color: var(--edit-soft);
            color: var(--edit-text);
            padding: 10px 14px 10px 42px;
            font-size: 13px;
            font-weight: 600;
            box-shadow: none !important;
            transition: all .2s ease;
        }

        .student-form-control:focus {
            background-color: var(--edit-surface);
            border-color: #60a5fa;
            box-shadow: 0 0 0 3px rgba(37, 99, 235, .1) !important;
        }

        .student-form-control::placeholder {
            color: #94a3b8;
            font-weight: 400;
        }

        /* ACTIONS */

        .student-edit-actions {
            display: flex;
            align-items: center;
            justify-content: space-between;
            flex-wrap: wrap;
            gap: 16px;
            padding-top: 22px;
            border-top: 1px solid var(--edit-border);
        }

        .student-edit-note {
            display: flex;
            align-items: center;
            gap: 8px;
            color: var(--edit-muted);
            font-size: 11px;
            font-weight: 600;
        }

        .student-edit-note i {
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
            .student-edit-header {
                align-items: flex-start;
                flex-direction: column;
                padding: 25px 22px;
            }

            .student-edit-body {
                padding: 25px 20px;
            }

            .photo-edit-container {
                align-items: flex-start;
                flex-direction: column;
            }

            .student-edit-actions {
                align-items: stretch;
                flex-direction: column;
            }

            .student-edit-actions>div:last-child {
                width: 100%;
            }

            .student-edit-actions .btn {
                flex: 1;
            }
        }

        @media (max-width: 480px) {
            .student-edit-body {
                padding: 20px 14px;
            }

            .student-edit-header h3 {
                font-size: 21px;
            }

            .edit-section-heading h5 {
                font-size: 14px;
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

        html[data-app-theme="dark"] .student-edit-page,
        html[data-app-theme="ultra-pro"] .student-edit-page {
            --edit-surface: #172235;
            --edit-soft: #1e293b;
            --edit-border: #334155;
            --edit-text: #f1f5f9;
            --edit-muted: #a7b4c7;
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

        /* =====================================================
                   THÈME ÉMERAUDE
                ===================================================== */

        html[data-app-theme="emerald"] .student-edit-header {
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

        /* =====================================================
                   THÈME CRÈME / PRESTIGE
                ===================================================== */

        html[data-app-theme="warm"] .student-edit-header {
            background: linear-gradient(120deg, #292018, #51402d, #78603c);
        }

        html[data-app-theme="warm"] .student-edit-eyebrow {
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
    </style>
@endsection
