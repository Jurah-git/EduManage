@extends('layouts.app')

@section('content')
    <div class="livres-edit-page">

        {{-- EN-TÊTE --}}
        <section class="livres-edit-hero">
            <div class="livres-edit-decoration decoration-one"></div>
            <div class="livres-edit-decoration decoration-two"></div>

            <div class="livres-edit-hero-content">
                <div>
                    <div class="livres-edit-eyebrow">
                        <i class="bi bi-book-half"></i>
                        ESPACE BIBLIOTHÈQUE
                    </div>

                    <h1>Modifier un livre</h1>
                    <p>Actualisez les informations bibliographiques, le stock et la version numérique.</p>

                    <div class="livres-edit-current-book">
                        <i class="bi bi-journal-bookmark"></i>
                        {{ $livre->titre }}
                    </div>
                </div>

                <div class="livres-edit-hero-actions">
                    <a href="{{ route('livres.index') }}" class="livres-edit-btn-back">
                        <i class="bi bi-arrow-left"></i>
                        Retour au catalogue
                    </a>
                </div>
            </div>
        </section>

        {{-- ERREURS DE VALIDATION --}}
        @if ($errors->any())
            <div class="alert alert-danger alert-dismissible fade show livres-edit-alert" role="alert">
                <div class="d-flex align-items-start gap-2">
                    <i class="bi bi-exclamation-triangle-fill mt-1"></i>
                    <div>
                        <strong>Vérifiez les informations saisies.</strong>
                        <ul class="mb-0 mt-2 ps-3">
                            @foreach ($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                </div>
                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Fermer"></button>
            </div>
        @endif

        <form method="POST" action="{{ route('livres.update', $livre) }}" enctype="multipart/form-data">

            @csrf
            @method('PUT')

            {{-- IDENTIFICATION --}}
            <section class="livres-edit-panel">

                <div class="livres-edit-panel-header">
                    <div class="livres-edit-heading-left">
                        <div class="livres-edit-section-icon">
                            <i class="bi bi-journal-text"></i>
                        </div>
                        <div>
                            <h2>Identification de l'ouvrage</h2>
                            <p>Informations principales permettant d'identifier le livre.</p>
                        </div>
                    </div>
                    <span class="livres-edit-section-number">01</span>
                </div>

                <div class="livres-edit-panel-body">
                    <div class="livres-edit-form-grid">

                        <div class="livres-edit-field span-6">
                            <label for="titre">
                                Titre du livre <span class="required">*</span>
                            </label>
                            <div class="livres-edit-input-wrap">
                                <i class="bi bi-book input-icon"></i>
                                <input type="text" id="titre" name="titre" class="form-control"
                                    value="{{ old('titre', $livre->titre) }}" required maxlength="255"
                                    placeholder="Ex. Les Misérables">
                            </div>
                        </div>

                        <div class="livres-edit-field span-6">
                            <label for="auteur">
                                Auteur <span class="required">*</span>
                            </label>
                            <div class="livres-edit-input-wrap">
                                <i class="bi bi-person input-icon"></i>
                                <input type="text" id="auteur" name="auteur" class="form-control"
                                    value="{{ old('auteur', $livre->auteur) }}" required maxlength="255"
                                    placeholder="Nom de l'auteur">
                            </div>
                        </div>

                        <div class="livres-edit-field span-4">
                            <label for="categorie_id">Catégorie</label>
                            <select name="categorie_id" id="categorie_id" class="form-select">
                                <option value="">Sans catégorie</option>
                                @foreach ($categories as $categorie)
                                    <option value="{{ $categorie->id }}" @selected(old('categorie_id', $livre->categorie_id) == $categorie->id)>
                                        {{ $categorie->nom }}
                                    </option>
                                @endforeach
                            </select>
                        </div>

                        <div class="livres-edit-field span-4">
                            <label for="langue">Langue</label>
                            <select name="langue" id="langue" class="form-select">
                                <option value="">Non précisée</option>
                                @foreach (['Malagasy', 'Français', 'Anglais', 'Autre'] as $langue)
                                    <option value="{{ $langue }}" @selected(old('langue', $livre->langue) === $langue)>
                                        {{ $langue }}
                                    </option>
                                @endforeach
                            </select>
                        </div>

                        <div class="livres-edit-field span-4">
                            <label for="type_ouvrage">Type d'ouvrage</label>
                            <select name="type_ouvrage" id="type_ouvrage" class="form-select">
                                <option value="">Non précisé</option>
                                @foreach (['Roman', 'Nouvelle', 'Poésie', 'Théâtre', 'Manuel scolaire', 'Dictionnaire', 'Encyclopédie', 'Autre'] as $type)
                                    <option value="{{ $type }}" @selected(old('type_ouvrage', $livre->type_ouvrage) === $type)>
                                        {{ $type }}
                                    </option>
                                @endforeach
                            </select>
                        </div>

                    </div>
                </div>
            </section>

            {{-- CLASSIFICATION ET ÉDITION --}}
            <section class="livres-edit-panel">

                <div class="livres-edit-panel-header">
                    <div class="livres-edit-heading-left">
                        <div class="livres-edit-section-icon">
                            <i class="bi bi-mortarboard"></i>
                        </div>
                        <div>
                            <h2>Classification et édition</h2>
                            <p>Classement scolaire et références éditoriales de l'ouvrage.</p>
                        </div>
                    </div>
                    <span class="livres-edit-section-number">02</span>
                </div>

                <div class="livres-edit-panel-body">
                    <div class="livres-edit-form-grid">

                        <div class="livres-edit-field span-6">
                            <label for="matiere">Matière</label>
                            <select name="matiere" id="matiere" class="form-select">
                                <option value="">Non concerné / non précisée</option>
                                @foreach (['Mathématiques', 'Histoire-Géographie', 'Physique-Chimie', 'SVT', 'Français', 'Malagasy', 'Anglais', 'Informatique', 'Philosophie', 'Autre'] as $matiere)
                                    <option value="{{ $matiere }}" @selected(old('matiere', $livre->matiere) === $matiere)>
                                        {{ $matiere }}
                                    </option>
                                @endforeach
                            </select>
                        </div>

                        <div class="livres-edit-field span-6">
                            <label for="niveau">Niveau scolaire</label>
                            <select name="niveau" id="niveau" class="form-select">
                                <option value="">Tous niveaux / non précisé</option>
                                @foreach (['6e', '5e', '4e', '3e', 'Seconde', 'Première', 'Terminale', 'Collège', 'Lycée'] as $niveau)
                                    <option value="{{ $niveau }}" @selected(old('niveau', $livre->niveau) === $niveau)>
                                        {{ $niveau }}
                                    </option>
                                @endforeach
                            </select>
                        </div>

                        <div class="livres-edit-field span-4">
                            <label for="isbn">ISBN</label>
                            <div class="livres-edit-input-wrap">
                                <i class="bi bi-upc-scan input-icon"></i>
                                <input type="text" id="isbn" name="isbn" class="form-control"
                                    value="{{ old('isbn', $livre->isbn) }}" maxlength="30" placeholder="Référence ISBN">
                            </div>
                        </div>

                        <div class="livres-edit-field span-4">
                            <label for="editeur">Éditeur</label>
                            <div class="livres-edit-input-wrap">
                                <i class="bi bi-building input-icon"></i>
                                <input type="text" id="editeur" name="editeur" class="form-control"
                                    value="{{ old('editeur', $livre->editeur) }}" maxlength="150"
                                    placeholder="Nom de l'éditeur">
                            </div>
                        </div>

                        <div class="livres-edit-field span-4">
                            <label for="annee_publication">Année de publication</label>
                            <div class="livres-edit-input-wrap">
                                <i class="bi bi-calendar3 input-icon"></i>
                                <input type="number" id="annee_publication" name="annee_publication"
                                    class="form-control"
                                    value="{{ old('annee_publication', $livre->annee_publication) }}" min="1000"
                                    max="{{ date('Y') + 1 }}" placeholder="Ex. 2024">
                            </div>
                        </div>

                        <div class="livres-edit-field span-6">
                            <label for="emplacement">Emplacement dans la bibliothèque</label>
                            <div class="livres-edit-input-wrap">
                                <i class="bi bi-geo-alt input-icon"></i>
                                <input type="text" id="emplacement" name="emplacement" class="form-control"
                                    value="{{ old('emplacement', $livre->emplacement) }}"
                                    placeholder="Ex. Rayon A - Étagère 2">
                            </div>
                        </div>

                        <div class="livres-edit-field span-6">
                            <label for="quantite_totale">
                                Quantité totale réelle <span class="required">*</span>
                            </label>
                            <div class="livres-edit-input-wrap">
                                <i class="bi bi-box-seam input-icon"></i>
                                <input type="number" id="quantite_totale" name="quantite_totale" class="form-control"
                                    value="{{ old('quantite_totale', $livre->quantite_totale) }}" min="0"
                                    required>
                            </div>
                            <small class="livres-edit-help">
                                <i class="bi bi-info-circle"></i>
                                La quantité ne peut pas être inférieure aux emprunts en cours.
                            </small>
                        </div>

                    </div>
                </div>
            </section>

            {{-- DESCRIPTION --}}
            <section class="livres-edit-panel">

                <div class="livres-edit-panel-header">
                    <div class="livres-edit-heading-left">
                        <div class="livres-edit-section-icon">
                            <i class="bi bi-card-text"></i>
                        </div>
                        <div>
                            <h2>Description de l'ouvrage</h2>
                            <p>Présentation générale et informations complémentaires.</p>
                        </div>
                    </div>
                    <span class="livres-edit-section-number">03</span>
                </div>

                <div class="livres-edit-panel-body">
                    <div class="livres-edit-field">
                        <label for="description">Description</label>
                        <textarea name="description" id="description" rows="4" class="form-control"
                            placeholder="Présentez le contenu et les particularités de cet ouvrage...">{{ old('description', $livre->description) }}</textarea>
                    </div>
                </div>
            </section>

            {{-- VERSION NUMÉRIQUE --}}
            <section class="livres-edit-panel">

                <div class="livres-edit-panel-header">
                    <div class="livres-edit-heading-left">
                        <div class="livres-edit-section-icon pdf-icon">
                            <i class="bi bi-file-earmark-pdf"></i>
                        </div>
                        <div>
                            <h2>Version numérique</h2>
                            <p>Gérez le document PDF et les paramètres de lecture en ligne.</p>
                        </div>
                    </div>
                    <span class="livres-edit-section-number">04</span>
                </div>

                <div class="livres-edit-panel-body">

                    {{-- FICHIER EXISTANT --}}
                    @if ($livre->fichier_pdf)
                        <div class="livres-edit-pdf-current">
                            <div class="livres-edit-pdf-icon">
                                <i class="bi bi-file-earmark-pdf-fill"></i>
                            </div>
                            <div class="livres-edit-pdf-info">
                                <strong>Un fichier PDF est enregistré</strong>
                                <span>{{ basename($livre->fichier_pdf) }}</span>
                                <small>Laissez le champ vide pour conserver le fichier actuel.</small>
                            </div>
                            <div class="livres-edit-pdf-check">
                                <i class="bi bi-check-circle-fill"></i>
                            </div>
                        </div>
                    @else
                        <div class="livres-edit-pdf-missing">
                            <i class="bi bi-exclamation-circle-fill"></i>
                            <div>
                                <strong>Aucun fichier PDF associé</strong>
                                <p>Vous pouvez ajouter un document numérique à cet ouvrage.</p>
                            </div>
                        </div>
                    @endif

                    <div class="livres-edit-form-grid mt-4">

                        <div class="livres-edit-field span-6">
                            <label for="fichier_pdf">Remplacer ou ajouter le PDF</label>
                            <div class="livres-edit-file-zone">
                                <div class="livres-edit-file-icon">
                                    <i class="bi bi-cloud-arrow-up"></i>
                                </div>
                                <div class="livres-edit-file-content">
                                    <input type="file" id="fichier_pdf" name="fichier_pdf" class="form-control"
                                        accept=".pdf,application/pdf">
                                    <small>Format PDF uniquement, maximum 50 Mo.</small>
                                </div>
                            </div>
                        </div>

                        <div class="livres-edit-field span-6">
                            <label for="nombre_pages">Nombre de pages</label>
                            <div class="livres-edit-input-wrap">
                                <i class="bi bi-file-text input-icon"></i>
                                <input type="number" id="nombre_pages" name="nombre_pages" class="form-control"
                                    value="{{ old('nombre_pages', $livre->nombre_pages) }}" min="1"
                                    placeholder="Ex. 120">
                            </div>
                        </div>

                    </div>

                    <div class="livres-edit-divider"></div>

                    {{-- PARAMÈTRES DE LECTURE --}}
                    <div class="livres-edit-switch-list">

                        <div class="livres-edit-switch-card">
                            <div class="livres-edit-switch-icon">
                                <i class="bi bi-tablet"></i>
                            </div>
                            <div class="livres-edit-switch-content">
                                <strong>Lecture en ligne</strong>
                                <p>Autoriser les élèves à consulter ce livre en ligne.</p>
                            </div>
                            <div class="form-check form-switch livres-edit-switch">
                                <input type="hidden" name="lecture_en_ligne" value="0">
                                <input class="form-check-input" type="checkbox" role="switch" name="lecture_en_ligne"
                                    value="1" id="lecture_en_ligne" @checked(old('lecture_en_ligne', $livre->lecture_en_ligne))>
                            </div>
                        </div>

                        <div class="livres-edit-switch-card">
                            <div class="livres-edit-switch-icon active-icon">
                                <i class="bi bi-eye"></i>
                            </div>
                            <div class="livres-edit-switch-content">
                                <strong>Visibilité dans le catalogue</strong>
                                <p>Rendre ce livre actif et visible dans le catalogue des élèves.</p>
                            </div>
                            <div class="form-check form-switch livres-edit-switch">
                                <input type="hidden" name="actif" value="0">
                                <input class="form-check-input" type="checkbox" role="switch" name="actif"
                                    value="1" id="actif" @checked(old('actif', $livre->actif))>
                            </div>
                        </div>

                    </div>
                </div>
            </section>

            {{-- ACTIONS --}}
            <div class="livres-edit-footer">
                <div class="livres-edit-footer-note">
                    <i class="bi bi-shield-check"></i>
                    Vérifiez les informations avant d'enregistrer.
                </div>

                <div class="livres-edit-footer-actions">
                    <a href="{{ route('livres.index') }}" class="livres-edit-btn-cancel">
                        <i class="bi bi-x-lg"></i>
                        Annuler
                    </a>

                    <button type="submit" class="livres-edit-btn-save">
                        <i class="bi bi-save"></i>
                        Enregistrer les modifications
                    </button>
                </div>
            </div>

        </form>
    </div>

    <style>
        /* =========================================================
       LIVRES - PAGE EDIT
       Design premium EduManage
    ========================================================= */

        .livres-edit-page {
            --le-navy: #0b1933;
            --le-blue: #2563eb;
            --le-gold: #f2cc70;
            --le-text: #17243b;
            --le-muted: #718096;
            --le-border: #e6ebf2;
            --le-card: #ffffff;
            --le-soft: #f6f8fc;

            padding: 24px;
            color: var(--le-text);
        }

        /* HERO */

        .livres-edit-hero {
            position: relative;
            overflow: hidden;
            padding: 32px 36px;
            margin-bottom: 23px;
            border-radius: 21px;
            color: #fff;
            background: linear-gradient(115deg, #0b1933 0%, #142e56 58%, #1d4b85 100%);
            box-shadow: 0 12px 30px rgba(11, 25, 51, .15);
        }

        .livres-edit-hero-content {
            position: relative;
            z-index: 2;
            display: flex;
            align-items: center;
            justify-content: space-between;
            flex-wrap: wrap;
            gap: 22px;
        }

        .livres-edit-decoration {
            position: absolute;
            border: 1px solid rgba(255, 255, 255, .08);
            border-radius: 50%;
            pointer-events: none;
        }

        .livres-edit-hero .decoration-one {
            width: 260px;
            height: 260px;
            top: -165px;
            right: 15%;
            box-shadow: 0 0 0 35px rgba(255, 255, 255, .025),
                0 0 0 70px rgba(255, 255, 255, .02);
        }

        .livres-edit-hero .decoration-two {
            width: 180px;
            height: 180px;
            right: -60px;
            bottom: -110px;
            background: rgba(242, 204, 112, .06);
        }

        .livres-edit-eyebrow {
            display: flex;
            align-items: center;
            gap: 9px;
            color: var(--le-gold);
            font-size: .72rem;
            font-weight: 800;
            letter-spacing: 1.6px;
            margin-bottom: 11px;
        }

        .livres-edit-hero h1 {
            color: #fff;
            font-size: clamp(1.65rem, 3vw, 2.1rem);
            font-weight: 850;
            margin: 0 0 8px;
        }

        .livres-edit-hero p {
            color: rgba(255, 255, 255, .75);
            font-size: .9rem;
            margin: 0;
        }

        .livres-edit-current-book {
            display: inline-flex;
            align-items: center;
            gap: 8px;
            padding: 7px 11px;
            margin-top: 14px;
            border: 1px solid rgba(255, 255, 255, .17);
            border-radius: 8px;
            color: #ffe6a7;
            background: rgba(255, 255, 255, .08);
            font-size: .77rem;
            font-weight: 750;
        }

        .livres-edit-btn-back {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 9px;
            padding: 12px 17px;
            border-radius: 10px;
            color: #fff;
            background: rgba(255, 255, 255, .09);
            border: 1px solid rgba(255, 255, 255, .23);
            text-decoration: none;
            font-size: .83rem;
            font-weight: 750;
            transition: all .2s ease;
        }

        .livres-edit-btn-back:hover {
            color: #fff;
            background: rgba(255, 255, 255, .17);
            transform: translateY(-2px);
        }

        /* ALERTES */

        .livres-edit-alert {
            border: 0;
            border-radius: 13px;
            padding: 17px 20px;
            margin-bottom: 22px;
            box-shadow: 0 4px 15px rgba(220, 53, 69, .06);
            font-size: .84rem;
        }

        .livres-edit-alert ul {
            line-height: 1.8;
        }

        /* PANNEAUX */

        .livres-edit-panel {
            overflow: hidden;
            margin-bottom: 22px;
            border: 1px solid var(--le-border);
            border-radius: 18px;
            background: var(--le-card);
            box-shadow: 0 5px 20px rgba(20, 40, 75, .045);
        }

        .livres-edit-panel-header {
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 15px;
            padding: 21px 25px;
            border-bottom: 1px solid var(--le-border);
        }

        .livres-edit-heading-left {
            display: flex;
            align-items: center;
            gap: 13px;
        }

        .livres-edit-section-icon {
            width: 44px;
            height: 44px;
            flex: 0 0 44px;
            display: flex;
            align-items: center;
            justify-content: center;
            border-radius: 13px;
            color: var(--le-blue);
            background: #eaf1ff;
            font-size: 1.15rem;
        }

        .livres-edit-section-icon.pdf-icon {
            color: #dc3545;
            background: #fff0f1;
        }

        .livres-edit-panel-header h2 {
            color: var(--le-text);
            font-size: .98rem;
            font-weight: 850;
            margin: 0 0 4px;
        }

        .livres-edit-panel-header p {
            color: var(--le-muted);
            font-size: .77rem;
            margin: 0;
        }

        .livres-edit-section-number {
            color: #aab6c7;
            font-size: 1.15rem;
            font-weight: 850;
            letter-spacing: 1px;
        }

        .livres-edit-panel-body {
            padding: 25px;
        }

        /* GRILLE */

        .livres-edit-form-grid {
            display: grid;
            grid-template-columns: repeat(12, minmax(0, 1fr));
            gap: 21px 17px;
        }

        .livres-edit-field {
            min-width: 0;
        }

        .livres-edit-field.span-4 {
            grid-column: span 4;
        }

        .livres-edit-field.span-6 {
            grid-column: span 6;
        }

        .livres-edit-field label {
            display: block;
            color: var(--le-text);
            font-size: .81rem;
            font-weight: 750;
            margin-bottom: 8px;
        }

        .livres-edit-field label .required {
            color: #dc3545;
        }

        .livres-edit-field .form-control,
        .livres-edit-field .form-select {
            min-height: 44px;
            border: 1px solid var(--le-border);
            border-radius: 10px;
            color: var(--le-text);
            background-color: var(--le-card);
            font-size: .84rem;
            box-shadow: none;
            transition: border-color .2s, box-shadow .2s;
        }

        .livres-edit-field .form-control::placeholder {
            color: #9aa6b6;
        }

        .livres-edit-field .form-control:focus,
        .livres-edit-field .form-select:focus {
            border-color: var(--le-blue);
            box-shadow: 0 0 0 3px rgba(37, 99, 235, .11);
        }

        .livres-edit-input-wrap {
            position: relative;
        }

        .livres-edit-input-wrap .input-icon {
            position: absolute;
            top: 50%;
            left: 13px;
            z-index: 2;
            transform: translateY(-50%);
            color: #8b9bb3;
            font-size: .9rem;
            pointer-events: none;
        }

        .livres-edit-input-wrap .form-control {
            padding-left: 38px;
        }

        .livres-edit-field textarea.form-control {
            min-height: 115px;
            padding: 13px 15px;
            line-height: 1.7;
            resize: vertical;
        }

        .livres-edit-help {
            display: flex;
            align-items: flex-start;
            gap: 6px;
            color: var(--le-muted);
            font-size: .72rem;
            margin-top: 8px;
        }

        .livres-edit-help i {
            color: var(--le-blue);
            margin-top: 2px;
        }

        /* PDF EXISTANT */

        .livres-edit-pdf-current {
            display: flex;
            align-items: center;
            gap: 15px;
            padding: 17px;
            border: 1px solid #d9e9df;
            border-radius: 13px;
            background: #f0faf4;
        }

        .livres-edit-pdf-icon {
            width: 48px;
            height: 48px;
            flex: 0 0 48px;
            display: flex;
            align-items: center;
            justify-content: center;
            border-radius: 12px;
            color: #dc3545;
            background: #ffe5e8;
            font-size: 1.5rem;
        }

        .livres-edit-pdf-info {
            min-width: 0;
            flex: 1;
        }

        .livres-edit-pdf-info strong,
        .livres-edit-pdf-info span,
        .livres-edit-pdf-info small {
            display: block;
        }

        .livres-edit-pdf-info strong {
            color: #176b40;
            font-size: .83rem;
            margin-bottom: 4px;
        }

        .livres-edit-pdf-info span {
            color: #405c4c;
            font-size: .76rem;
            font-weight: 700;
            overflow-wrap: anywhere;
        }

        .livres-edit-pdf-info small {
            color: #688474;
            font-size: .71rem;
            margin-top: 4px;
        }

        .livres-edit-pdf-check {
            color: #20a45e;
            font-size: 1.3rem;
        }

        .livres-edit-pdf-missing {
            display: flex;
            align-items: center;
            gap: 13px;
            padding: 16px;
            border-radius: 12px;
            color: #946c20;
            background: #fff8e7;
            border: 1px solid #f3e4bc;
        }

        .livres-edit-pdf-missing>i {
            font-size: 1.35rem;
        }

        .livres-edit-pdf-missing strong {
            display: block;
            font-size: .83rem;
        }

        .livres-edit-pdf-missing p {
            margin: 3px 0 0;
            font-size: .74rem;
        }

        /* UPLOAD */

        .livres-edit-file-zone {
            display: flex;
            align-items: center;
            gap: 12px;
            padding: 13px;
            border: 1px dashed #b9c9e0;
            border-radius: 12px;
            background: var(--le-soft);
        }

        .livres-edit-file-icon {
            width: 42px;
            height: 42px;
            flex: 0 0 42px;
            display: flex;
            align-items: center;
            justify-content: center;
            color: var(--le-blue);
            background: #eaf1ff;
            border-radius: 11px;
            font-size: 1.2rem;
        }

        .livres-edit-file-content {
            min-width: 0;
            flex: 1;
        }

        .livres-edit-file-content .form-control {
            min-height: 38px;
            padding: 5px 8px;
            font-size: .75rem;
        }

        .livres-edit-file-content small {
            display: block;
            color: var(--le-muted);
            font-size: .7rem;
            margin-top: 6px;
        }

        /* SÉPARATEUR */

        .livres-edit-divider {
            height: 1px;
            margin: 25px 0;
            background: var(--le-border);
        }

        /* INTERRUPTEURS */

        .livres-edit-switch-list {
            display: grid;
            gap: 12px;
        }

        .livres-edit-switch-card {
            display: flex;
            align-items: center;
            gap: 14px;
            padding: 16px;
            border: 1px solid var(--le-border);
            border-radius: 13px;
            background: var(--le-soft);
        }

        .livres-edit-switch-icon {
            width: 43px;
            height: 43px;
            flex: 0 0 43px;
            display: flex;
            align-items: center;
            justify-content: center;
            border-radius: 12px;
            color: #2563eb;
            background: #eaf1ff;
            font-size: 1.1rem;
        }

        .livres-edit-switch-icon.active-icon {
            color: #16834b;
            background: #e1f6e9;
        }

        .livres-edit-switch-content {
            flex: 1;
            min-width: 0;
        }

        .livres-edit-switch-content strong {
            display: block;
            color: var(--le-text);
            font-size: .83rem;
            font-weight: 800;
            margin-bottom: 4px;
        }

        .livres-edit-switch-content p {
            color: var(--le-muted);
            font-size: .73rem;
            margin: 0;
        }

        .livres-edit-switch {
            padding-left: 2.5em;
            margin: 0;
        }

        .livres-edit-switch .form-check-input {
            width: 2.6em;
            height: 1.35em;
            margin-left: -2.5em;
            cursor: pointer;
            border-color: #b7c2d1;
            box-shadow: none;
        }

        .livres-edit-switch .form-check-input:checked {
            background-color: var(--le-blue);
            border-color: var(--le-blue);
        }

        .livres-edit-switch .form-check-input:focus {
            box-shadow: 0 0 0 3px rgba(37, 99, 235, .13);
        }

        /* PIED DE FORMULAIRE */

        .livres-edit-footer {
            display: flex;
            align-items: center;
            justify-content: space-between;
            flex-wrap: wrap;
            gap: 17px;
            padding: 19px 22px;
            margin-bottom: 25px;
            border: 1px solid var(--le-border);
            border-radius: 16px;
            background: var(--le-card);
            box-shadow: 0 5px 20px rgba(20, 40, 75, .04);
        }

        .livres-edit-footer-note {
            display: flex;
            align-items: center;
            gap: 8px;
            color: var(--le-muted);
            font-size: .77rem;
        }

        .livres-edit-footer-note i {
            color: #16834b;
            font-size: 1rem;
        }

        .livres-edit-footer-actions {
            display: flex;
            align-items: center;
            gap: 10px;
        }

        .livres-edit-btn-cancel,
        .livres-edit-btn-save {
            min-height: 43px;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 8px;
            padding: 0 17px;
            border-radius: 10px;
            font-size: .82rem;
            font-weight: 800;
            text-decoration: none;
            transition: all .2s ease;
        }

        .livres-edit-btn-cancel {
            color: var(--le-muted);
            background: var(--le-soft);
            border: 1px solid var(--le-border);
        }

        .livres-edit-btn-cancel:hover {
            color: var(--le-text);
            border-color: #aab6c7;
        }

        .livres-edit-btn-save {
            color: #fff;
            background: linear-gradient(135deg, #2563eb, #1748b5);
            border: 0;
            box-shadow: 0 4px 12px rgba(37, 99, 235, .17);
            cursor: pointer;
        }

        .livres-edit-btn-save:hover {
            color: #fff;
            background: #1748b5;
            transform: translateY(-2px);
            box-shadow: 0 7px 16px rgba(37, 99, 235, .23);
        }

        /* =========================================================
       THÈME SOMBRE
    ========================================================= */

        html[data-app-theme="dark"] .livres-edit-page {
            --le-text: #e7edf7;
            --le-muted: #a1aec2;
            --le-border: #2a3b54;
            --le-card: #17263d;
            --le-soft: #1d304b;
        }

        html[data-app-theme="dark"] .livres-edit-hero {
            background: linear-gradient(115deg, #101d32, #172d4d 60%, #1d416c);
        }

        html[data-app-theme="dark"] .livres-edit-section-icon {
            color: #a8c8ff;
            background: #203b64;
        }

        html[data-app-theme="dark"] .livres-edit-section-icon.pdf-icon {
            color: #ff9ca5;
            background: #4a2935;
        }

        html[data-app-theme="dark"] .livres-edit-field .form-control,
        html[data-app-theme="dark"] .livres-edit-field .form-select {
            color: var(--le-text);
            background-color: #122138;
            border-color: var(--le-border);
        }

        html[data-app-theme="dark"] .livres-edit-field .form-control::placeholder {
            color: #8393aa;
        }

        html[data-app-theme="dark"] .livres-edit-field .form-select option {
            color: #e7edf7;
            background: #17263d;
        }

        html[data-app-theme="dark"] .livres-edit-pdf-current {
            background: #1b4536;
            border-color: #285c43;
        }

        html[data-app-theme="dark"] .livres-edit-pdf-info strong {
            color: #8ce0ae;
        }

        html[data-app-theme="dark"] .livres-edit-pdf-info span {
            color: #c2e5d0;
        }

        html[data-app-theme="dark"] .livres-edit-pdf-info small {
            color: #a4cbb4;
        }

        html[data-app-theme="dark"] .livres-edit-pdf-missing {
            color: #f2cc70;
            background: #493c24;
            border-color: #65512b;
        }

        html[data-app-theme="dark"] .livres-edit-pdf-icon {
            background: #4a2935;
        }

        html[data-app-theme="dark"] .livres-edit-file-icon,
        html[data-app-theme="dark"] .livres-edit-switch-icon {
            color: #a8c8ff;
            background: #203b64;
        }

        html[data-app-theme="dark"] .livres-edit-switch-icon.active-icon {
            color: #7ce0a7;
            background: #1d4537;
        }

        html[data-app-theme="dark"] .livres-edit-switch .form-check-input {
            background-color: #344157;
            border-color: #52627a;
        }

        html[data-app-theme="dark"] .livres-edit-switch .form-check-input:checked {
            background-color: var(--le-blue);
            border-color: var(--le-blue);
        }

        html[data-app-theme="dark"] .livres-edit-btn-cancel {
            color: #c0cad8;
            background: #20324c;
            border-color: var(--le-border);
        }

        /* =========================================================
       THÈME ULTRA PRO
    ========================================================= */

        html[data-app-theme="ultra-pro"] .livres-edit-hero {
            background: linear-gradient(115deg, #07162d 0%, #102d55 65%, #24558f 100%);
        }

        html[data-app-theme="ultra-pro"] .livres-edit-panel,
        html[data-app-theme="ultra-pro"] .livres-edit-footer {
            box-shadow: 0 7px 24px rgba(8, 26, 54, .075);
        }

        /* =========================================================
       THÈME ÉMERAUDE
    ========================================================= */

        html[data-app-theme="emerald"] .livres-edit-page {
            --le-blue: #0d936c;
        }

        html[data-app-theme="emerald"] .livres-edit-hero {
            background: linear-gradient(115deg, #073c32 0%, #0b6650 60%, #15936d 100%);
        }

        html[data-app-theme="emerald"] .livres-edit-section-icon {
            color: #0d936c;
            background: #e4f7ef;
        }

        html[data-app-theme="emerald"] .livres-edit-btn-save {
            background: linear-gradient(135deg, #0d936c, #087253);
        }

        html[data-app-theme="emerald"] .livres-edit-field .form-control:focus,
        html[data-app-theme="emerald"] .livres-edit-field .form-select:focus {
            border-color: #0d936c;
            box-shadow: 0 0 0 3px rgba(13, 147, 108, .12);
        }

        /* =========================================================
       THÈME CRÈME / PRESTIGE
    ========================================================= */

        html[data-app-theme="warm"] .livres-edit-page {
            --le-text: #443626;
            --le-muted: #8a7965;
            --le-border: #e9ddc9;
            --le-card: #fffdf8;
            --le-soft: #f8f1e5;
            --le-blue: #946a2c;
        }

        html[data-app-theme="warm"] .livres-edit-hero {
            background: linear-gradient(115deg, #392b20 0%, #665037 58%, #947344 100%);
        }

        html[data-app-theme="warm"] .livres-edit-section-icon {
            color: #946a2c;
            background: #f7edda;
        }

        html[data-app-theme="warm"] .livres-edit-btn-save {
            background: linear-gradient(135deg, #a77b3b, #805b27);
        }

        html[data-app-theme="warm"] .livres-edit-field .form-control:focus,
        html[data-app-theme="warm"] .livres-edit-field .form-select:focus {
            border-color: #a77b3b;
            box-shadow: 0 0 0 3px rgba(167, 123, 59, .12);
        }

        /* =========================================================
       RESPONSIVE
    ========================================================= */

        @media (max-width: 1000px) {
            .livres-edit-form-grid {
                grid-template-columns: repeat(6, minmax(0, 1fr));
            }

            .livres-edit-field.span-4,
            .livres-edit-field.span-6 {
                grid-column: span 3;
            }
        }

        @media (max-width: 768px) {
            .livres-edit-page {
                padding: 14px;
            }

            .livres-edit-hero {
                padding: 25px 22px;
                border-radius: 17px;
            }

            .livres-edit-hero-content {
                align-items: flex-start;
            }

            .livres-edit-panel-header {
                padding: 18px;
            }

            .livres-edit-panel-body {
                padding: 19px;
            }

            .livres-edit-footer {
                align-items: flex-start;
                flex-direction: column;
            }

            .livres-edit-footer-actions {
                width: 100%;
            }

            .livres-edit-btn-cancel,
            .livres-edit-btn-save {
                flex: 1;
            }
        }

        @media (max-width: 520px) {
            .livres-edit-page {
                padding: 10px;
            }

            .livres-edit-hero {
                padding: 22px 18px;
            }

            .livres-edit-form-grid {
                grid-template-columns: 1fr;
            }

            .livres-edit-field.span-4,
            .livres-edit-field.span-6 {
                grid-column: span 1;
            }

            .livres-edit-section-number {
                display: none;
            }

            .livres-edit-pdf-current {
                align-items: flex-start;
            }

            .livres-edit-switch-card {
                flex-wrap: wrap;
            }

            .livres-edit-switch {
                margin-left: auto;
            }

            .livres-edit-footer-actions {
                flex-direction: column;
            }

            .livres-edit-btn-cancel,
            .livres-edit-btn-save {
                width: 100%;
            }
        }
    </style>
@endsection
