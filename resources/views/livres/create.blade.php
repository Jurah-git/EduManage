@extends('layouts.app')

@section('content')
    <div class="livre-create-page">

        {{-- BANDEAU PRINCIPAL --}}
        <div class="livre-hero">
            <div class="livre-hero-content">
                <div class="livre-hero-icon">
                    <i class="bi bi-journal-plus"></i>
                </div>

                <div>
                    <div class="livre-hero-eyebrow">
                        <span></span>
                        ESPACE BIBLIOTHÈQUE
                    </div>

                    <h1>Ajouter un livre</h1>
                    <p>Enrichissez le catalogue avec un nouvel ouvrage physique ou numérique.</p>
                </div>
            </div>

            <a href="{{ route('livres.index') }}" class="livre-hero-btn">
                <i class="bi bi-arrow-left"></i>
                <span>Retour au catalogue</span>
            </a>
        </div>

        {{-- ERREURS --}}
        @if ($errors->any())
            <div class="livre-alert alert-danger">
                <div class="livre-alert-icon">
                    <i class="bi bi-exclamation-triangle-fill"></i>
                </div>

                <div>
                    <strong>Veuillez corriger les informations suivantes :</strong>
                    <ul class="mb-0 mt-2">
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            </div>
        @endif

        <form method="POST" action="{{ route('livres.store') }}" enctype="multipart/form-data">
            @csrf

            {{-- INTRODUCTION --}}
            <div class="livre-form-intro">
                <div class="livre-form-intro-icon">
                    <i class="bi bi-pencil-square"></i>
                </div>
                <div>
                    <h5>Fiche bibliographique</h5>
                    <p>Complétez les différentes rubriques pour enregistrer votre ouvrage.</p>
                </div>
                <span class="livre-required"><span>*</span> Champs obligatoires</span>
            </div>

            {{-- INFORMATIONS GÉNÉRALES --}}
            <section class="livre-form-card">
                <div class="livre-section-heading">
                    <div class="livre-section-icon blue">
                        <i class="bi bi-book-half"></i>
                    </div>
                    <div>
                        <h5>Informations générales</h5>
                        <p>Identification et présentation de l'ouvrage</p>
                    </div>
                    <span class="livre-section-number">01</span>
                </div>

                <div class="livre-form-grid">
                    <div class="livre-field col-span-2">
                        <label for="titre">Titre du livre <span>*</span></label>
                        <div class="livre-input-wrap">
                            <i class="bi bi-book"></i>
                            <input type="text" id="titre" name="titre" value="{{ old('titre') }}" maxlength="255"
                                placeholder="Ex. Les Misérables" required>
                        </div>
                    </div>

                    <div class="livre-field col-span-2">
                        <label for="auteur">Auteur <span>*</span></label>
                        <div class="livre-input-wrap">
                            <i class="bi bi-person"></i>
                            <input type="text" id="auteur" name="auteur" value="{{ old('auteur') }}" maxlength="255"
                                placeholder="Nom de l'auteur" required>
                        </div>
                    </div>

                    <div class="livre-field">
                        <label for="categorie_id">Catégorie</label>
                        <div class="livre-input-wrap">
                            <i class="bi bi-collection"></i>
                            <select id="categorie_id" name="categorie_id">
                                <option value="">Sans catégorie</option>
                                @foreach ($categories as $categorie)
                                    <option value="{{ $categorie->id }}" @selected(old('categorie_id') == $categorie->id)>
                                        {{ $categorie->nom }}
                                    </option>
                                @endforeach
                            </select>
                        </div>
                    </div>

                    <div class="livre-field">
                        <label for="langue">Langue</label>
                        <div class="livre-input-wrap">
                            <i class="bi bi-translate"></i>
                            <select id="langue" name="langue">
                                <option value="">Non précisée</option>
                                @foreach (['Malagasy', 'Français', 'Anglais', 'Autre'] as $langue)
                                    <option value="{{ $langue }}" @selected(old('langue') === $langue)>
                                        {{ $langue }}
                                    </option>
                                @endforeach
                            </select>
                        </div>
                    </div>

                    <div class="livre-field">
                        <label for="type_ouvrage">Type d'ouvrage</label>
                        <div class="livre-input-wrap">
                            <i class="bi bi-journals"></i>
                            <select id="type_ouvrage" name="type_ouvrage">
                                <option value="">Non précisé</option>
                                @foreach (['Roman', 'Nouvelle', 'Poésie', 'Théâtre', 'Manuel scolaire', 'Dictionnaire', 'Encyclopédie', 'Autre'] as $type)
                                    <option value="{{ $type }}" @selected(old('type_ouvrage') === $type)>
                                        {{ $type }}
                                    </option>
                                @endforeach
                            </select>
                        </div>
                    </div>

                    <div class="livre-field">
                        <label for="matiere">Matière</label>
                        <div class="livre-input-wrap">
                            <i class="bi bi-mortarboard"></i>
                            <select id="matiere" name="matiere">
                                <option value="">Non concerné / non précisée</option>
                                @foreach (['Mathématiques', 'Histoire-Géographie', 'Physique-Chimie', 'SVT', 'Français', 'Malagasy', 'Anglais', 'Informatique', 'Philosophie', 'Autre'] as $matiere)
                                    <option value="{{ $matiere }}" @selected(old('matiere') === $matiere)>
                                        {{ $matiere }}
                                    </option>
                                @endforeach
                            </select>
                        </div>
                    </div>

                    <div class="livre-field">
                        <label for="niveau">Niveau scolaire</label>
                        <div class="livre-input-wrap">
                            <i class="bi bi-mortarboard-fill"></i>
                            <select id="niveau" name="niveau">
                                <option value="">Tous niveaux / non précisé</option>
                                @foreach (['6e', '5e', '4e', '3e', 'Seconde', 'Première', 'Terminale', 'Collège', 'Lycée'] as $niveau)
                                    <option value="{{ $niveau }}" @selected(old('niveau') === $niveau)>
                                        {{ $niveau }}
                                    </option>
                                @endforeach
                            </select>
                        </div>
                    </div>
                </div>
            </section>

            {{-- RÉFÉRENCES ET EMPLACEMENT --}}
            <section class="livre-form-card">
                <div class="livre-section-heading">
                    <div class="livre-section-icon gold">
                        <i class="bi bi-upc-scan"></i>
                    </div>
                    <div>
                        <h5>Référencement et emplacement</h5>
                        <p>Informations éditoriales et localisation physique</p>
                    </div>
                    <span class="livre-section-number">02</span>
                </div>

                <div class="livre-form-grid">
                    <div class="livre-field">
                        <label for="isbn">ISBN</label>
                        <div class="livre-input-wrap">
                            <i class="bi bi-upc"></i>
                            <input type="text" id="isbn" name="isbn" value="{{ old('isbn') }}" maxlength="30"
                                placeholder="Ex. 978-...">
                        </div>
                    </div>

                    <div class="livre-field">
                        <label for="editeur">Éditeur</label>
                        <div class="livre-input-wrap">
                            <i class="bi bi-building"></i>
                            <input type="text" id="editeur" name="editeur" value="{{ old('editeur') }}"
                                maxlength="150" placeholder="Nom de la maison d'édition">
                        </div>
                    </div>

                    <div class="livre-field">
                        <label for="annee_publication">Année de publication</label>
                        <div class="livre-input-wrap">
                            <i class="bi bi-calendar3"></i>
                            <input type="number" id="annee_publication" name="annee_publication"
                                value="{{ old('annee_publication') }}" min="1000" max="{{ date('Y') + 1 }}"
                                placeholder="Ex. 2024">
                        </div>
                    </div>

                    <div class="livre-field">
                        <label for="emplacement">Emplacement physique</label>
                        <div class="livre-input-wrap">
                            <i class="bi bi-geo-alt"></i>
                            <input type="text" id="emplacement" name="emplacement" value="{{ old('emplacement') }}"
                                placeholder="Ex. Rayon A-01">
                        </div>
                    </div>
                </div>
            </section>

            {{-- STOCK --}}
            <section class="livre-form-card">
                <div class="livre-section-heading">
                    <div class="livre-section-icon green">
                        <i class="bi bi-box-seam"></i>
                    </div>
                    <div>
                        <h5>Gestion du stock</h5>
                        <p>Définissez la quantité réelle disponible dans la bibliothèque</p>
                    </div>
                    <span class="livre-section-number">03</span>
                </div>

                <div class="livre-stock-panel">
                    <div class="livre-stock-info">
                        <div class="livre-stock-icon">
                            <i class="bi bi-stack"></i>
                        </div>
                        <div>
                            <strong>Quantité totale réelle <span>*</span></strong>
                            <p>Nombre d'exemplaires physiques de cet ouvrage.</p>
                        </div>
                    </div>

                    <div class="livre-stock-input">
                        <input type="number" id="quantite_totale" name="quantite_totale"
                            value="{{ old('quantite_totale', 0) }}" min="0" required>
                        <span>exemplaire(s)</span>
                    </div>

                    <div class="livre-stock-note">
                        <i class="bi bi-info-circle"></i>
                        Laissez 0 si l'ouvrage est uniquement une référence de catalogue.
                    </div>
                </div>
            </section>

            {{-- VERSION NUMÉRIQUE --}}
            <section class="livre-form-card">
                <div class="livre-section-heading">
                    <div class="livre-section-icon red">
                        <i class="bi bi-file-earmark-pdf"></i>
                    </div>
                    <div>
                        <h5>Version numérique</h5>
                        <p>Ajoutez un document PDF pour la consultation en ligne</p>
                    </div>
                    <span class="livre-section-number">04</span>
                </div>

                <div class="livre-pdf-panel">
                    <div class="livre-pdf-heading">
                        <div class="livre-pdf-icon">
                            <i class="bi bi-file-earmark-pdf-fill"></i>
                        </div>
                        <div>
                            <strong>Document PDF</strong>
                            <p>Format PDF uniquement, maximum 50 Mo.</p>
                        </div>
                    </div>

                    <div class="livre-form-grid">
                        <div class="livre-field">
                            <label for="fichier_pdf">Fichier du livre</label>
                            <div class="livre-file-wrap">
                                <input type="file" id="fichier_pdf" name="fichier_pdf" accept=".pdf,application/pdf">
                            </div>
                            <small class="livre-help">Sélectionnez le fichier PDF depuis votre ordinateur.</small>
                        </div>

                        <div class="livre-field">
                            <label for="nombre_pages">Nombre de pages</label>
                            <div class="livre-input-wrap">
                                <i class="bi bi-file-text"></i>
                                <input type="number" id="nombre_pages" name="nombre_pages"
                                    value="{{ old('nombre_pages') }}" min="1" placeholder="Ex. 120">
                            </div>
                        </div>
                    </div>

                    <div class="livre-reading-option">
                        <div class="livre-reading-icon">
                            <i class="bi bi-book-half"></i>
                        </div>

                        <div class="livre-reading-text">
                            <strong>Autoriser la lecture en ligne</strong>
                            <p>Permettre aux élèves de consulter le PDF depuis leur espace.</p>
                        </div>

                        <div class="form-check form-switch">
                            <input type="hidden" name="lecture_en_ligne" value="0">
                            <input class="form-check-input" type="checkbox" role="switch" name="lecture_en_ligne"
                                value="1" id="lecture_en_ligne" @checked(old('lecture_en_ligne', false))>
                        </div>
                    </div>
                </div>
            </section>

            {{-- DESCRIPTION --}}
            <section class="livre-form-card">
                <div class="livre-section-heading">
                    <div class="livre-section-icon purple">
                        <i class="bi bi-card-text"></i>
                    </div>
                    <div>
                        <h5>Description de l'ouvrage</h5>
                        <p>Ajoutez un résumé ou des informations complémentaires</p>
                    </div>
                    <span class="livre-section-number">05</span>
                </div>

                <div class="livre-field">
                    <label for="description">Description</label>
                    <textarea id="description" name="description" rows="5"
                        placeholder="Présentez brièvement le contenu, le sujet ou les particularités de cet ouvrage...">{{ old('description') }}</textarea>
                </div>
            </section>

            {{-- ACTIONS --}}
            <div class="livre-form-actions">
                <a href="{{ route('livres.index') }}" class="livre-cancel-btn">
                    <i class="bi bi-x-lg"></i>
                    Annuler
                </a>

                <button type="submit" class="livre-submit-btn">
                    <i class="bi bi-check2-circle"></i>
                    Enregistrer le livre
                </button>
            </div>

        </form>

        <div class="livre-page-footer">
            <span><i class="bi bi-shield-check me-1"></i> Gestion du catalogue de la bibliothèque</span>
            <span>EduManage · Bibliothèque</span>
        </div>
    </div>

    <style>
        /* =====================================================
               LIVRES - FORMULAIRE PREMIUM EDUMANAGE
            ===================================================== */

        .livre-create-page {
            --lc-navy: #0b1933;
            --lc-blue: #1749a7;
            --lc-gold: #ffc928;
            --lc-text: #1e293b;
            --lc-muted: #64748b;
            --lc-border: #e2e8f0;
            --lc-card: #ffffff;
            --lc-soft: #f8fafc;

            color: var(--lc-text);
        }

        .livre-create-page * {
            box-sizing: border-box;
        }

        /* BANDEAU */

        .livre-hero {
            position: relative;
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 22px;
            padding: 30px 34px;
            margin-bottom: 25px;
            overflow: hidden;
            border-radius: 22px;
            color: #fff;
            background: linear-gradient(120deg, #0b1933 0%, #142d52 60%, #1d416d 100%);
            box-shadow: 0 12px 30px rgba(8, 25, 51, .18);
        }

        .livre-hero::before {
            content: "";
            position: absolute;
            width: 260px;
            height: 260px;
            right: 12%;
            top: -155px;
            border: 1px solid rgba(255, 255, 255, .10);
            border-radius: 50%;
            box-shadow: 0 0 0 28px rgba(255, 255, 255, .025),
                0 0 0 58px rgba(255, 255, 255, .02);
            pointer-events: none;
        }

        .livre-hero-content {
            position: relative;
            z-index: 1;
            display: flex;
            align-items: center;
            gap: 20px;
        }

        .livre-hero-icon {
            width: 66px;
            height: 66px;
            flex: 0 0 66px;
            display: grid;
            place-items: center;
            border: 1px solid rgba(255, 201, 40, .4);
            border-radius: 19px;
            color: #ffd45c;
            background: rgba(255, 255, 255, .09);
            font-size: 29px;
        }

        .livre-hero-eyebrow {
            display: flex;
            align-items: center;
            gap: 9px;
            margin-bottom: 7px;
            color: #f2cc70;
            font-size: 10px;
            font-weight: 800;
            letter-spacing: 1.8px;
        }

        .livre-hero-eyebrow span {
            width: 7px;
            height: 7px;
            border-radius: 50%;
            background: #ffc928;
            box-shadow: 0 0 10px rgba(255, 201, 40, .7);
        }

        .livre-hero h1 {
            margin: 0;
            color: #fff;
            font-size: clamp(23px, 3vw, 30px);
            font-weight: 800;
            letter-spacing: -.6px;
        }

        .livre-hero p {
            margin: 7px 0 0;
            color: rgba(255, 255, 255, .75);
            font-size: 13px;
        }

        .livre-hero-btn {
            position: relative;
            z-index: 1;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 9px;
            padding: 13px 19px;
            border: 1px solid rgba(255, 255, 255, .2);
            border-radius: 12px;
            color: #fff;
            background: rgba(255, 255, 255, .10);
            font-size: 13px;
            font-weight: 750;
            text-decoration: none;
            white-space: nowrap;
            transition: .2s ease;
        }

        .livre-hero-btn:hover {
            color: #17243b;
            background: #ffc928;
            border-color: #ffc928;
            transform: translateY(-2px);
        }

        /* ALERTES */

        .livre-alert {
            display: flex;
            align-items: flex-start;
            gap: 13px;
            padding: 17px 19px;
            margin-bottom: 20px;
            border: 1px solid #fecaca;
            border-radius: 12px;
            background: #fff1f2;
            color: #991b1b;
            font-size: 12px;
        }

        .livre-alert-icon {
            font-size: 20px;
        }

        /* INTRODUCTION */

        .livre-form-intro {
            display: flex;
            align-items: center;
            gap: 13px;
            padding: 17px 20px;
            margin-bottom: 17px;
            border: 1px solid var(--lc-border);
            border-radius: 13px;
            background: var(--lc-card);
        }

        .livre-form-intro-icon {
            width: 42px;
            height: 42px;
            flex: 0 0 42px;
            display: grid;
            place-items: center;
            border-radius: 11px;
            background: rgba(23, 73, 167, .10);
            color: #1749a7;
            font-size: 19px;
        }

        .livre-form-intro h5 {
            margin: 0 0 4px;
            color: var(--lc-navy);
            font-size: 14px;
            font-weight: 800;
        }

        .livre-form-intro p {
            margin: 0;
            color: var(--lc-muted);
            font-size: 11px;
        }

        .livre-required {
            margin-left: auto;
            color: var(--lc-muted);
            font-size: 10px;
            white-space: nowrap;
        }

        .livre-required span,
        .livre-field label span,
        .livre-stock-info strong span {
            color: #dc3545;
        }

        /* CARTES DE FORMULAIRE */

        .livre-form-card {
            padding: 23px;
            margin-bottom: 18px;
            border: 1px solid var(--lc-border);
            border-radius: 14px;
            background: var(--lc-card);
            box-shadow: 0 3px 13px rgba(15, 23, 42, .035);
        }

        .livre-section-heading {
            position: relative;
            display: flex;
            align-items: center;
            gap: 13px;
            padding-bottom: 18px;
            margin-bottom: 21px;
            border-bottom: 1px solid var(--lc-border);
        }

        .livre-section-icon {
            width: 43px;
            height: 43px;
            flex: 0 0 43px;
            display: grid;
            place-items: center;
            border-radius: 12px;
            font-size: 19px;
        }

        .livre-section-icon.blue {
            background: rgba(37, 99, 235, .11);
            color: #2563eb;
        }

        .livre-section-icon.gold {
            background: rgba(255, 201, 40, .17);
            color: #a87900;
        }

        .livre-section-icon.green {
            background: rgba(16, 185, 129, .12);
            color: #059669;
        }

        .livre-section-icon.red {
            background: rgba(220, 53, 69, .10);
            color: #dc3545;
        }

        .livre-section-icon.purple {
            background: rgba(139, 92, 246, .11);
            color: #8b5cf6;
        }

        .livre-section-heading h5 {
            margin: 0 0 4px;
            color: var(--lc-navy);
            font-size: 14px;
            font-weight: 800;
        }

        .livre-section-heading p {
            margin: 0;
            color: var(--lc-muted);
            font-size: 11px;
        }

        .livre-section-number {
            margin-left: auto;
            color: var(--lc-muted);
            font-size: 20px;
            font-weight: 850;
            opacity: .35;
        }

        /* GRILLE ET CHAMPS */

        .livre-form-grid {
            display: grid;
            grid-template-columns: repeat(2, minmax(0, 1fr));
            gap: 19px 22px;
        }

        .livre-field {
            min-width: 0;
        }

        .livre-field.col-span-2 {
            grid-column: span 2;
        }

        .livre-field label {
            display: block;
            margin-bottom: 8px;
            color: var(--lc-text);
            font-size: 11px;
            font-weight: 750;
        }

        .livre-input-wrap {
            position: relative;
            display: flex;
            align-items: center;
        }

        .livre-input-wrap>i {
            position: absolute;
            left: 13px;
            z-index: 1;
            color: #8b9ab0;
            font-size: 14px;
            pointer-events: none;
        }

        .livre-input-wrap input,
        .livre-input-wrap select,
        .livre-field textarea {
            width: 100%;
            min-width: 0;
            min-height: 45px;
            padding: 10px 13px 10px 39px;
            border: 1px solid var(--lc-border);
            border-radius: 9px;
            outline: none;
            background: var(--lc-soft);
            color: var(--lc-text);
            font-family: inherit;
            font-size: 12px;
            transition: border-color .2s ease, box-shadow .2s ease, background .2s ease;
        }

        .livre-input-wrap select {
            cursor: pointer;
        }

        .livre-input-wrap input::placeholder,
        .livre-field textarea::placeholder {
            color: #94a3b8;
            opacity: 1;
        }

        .livre-input-wrap input:focus,
        .livre-input-wrap select:focus,
        .livre-field textarea:focus,
        .livre-file-wrap input:focus {
            border-color: #4b83dc;
            background: var(--lc-card);
            box-shadow: 0 0 0 3px rgba(37, 99, 235, .10);
        }

        .livre-field textarea {
            display: block;
            min-height: 125px;
            padding: 13px 14px;
            resize: vertical;
            line-height: 1.6;
        }

        .livre-help {
            display: block;
            margin-top: 7px;
            color: var(--lc-muted);
            font-size: 10px;
        }

        /* STOCK */

        .livre-stock-panel {
            padding: 19px;
            border: 1px solid var(--lc-border);
            border-radius: 11px;
            background: var(--lc-soft);
        }

        .livre-stock-info {
            display: flex;
            align-items: center;
            gap: 12px;
        }

        .livre-stock-icon {
            width: 42px;
            height: 42px;
            display: grid;
            place-items: center;
            border-radius: 11px;
            background: rgba(16, 185, 129, .12);
            color: #059669;
            font-size: 19px;
        }

        .livre-stock-info strong {
            display: block;
            color: var(--lc-text);
            font-size: 12px;
        }

        .livre-stock-info p {
            margin: 4px 0 0;
            color: var(--lc-muted);
            font-size: 10px;
        }

        .livre-stock-input {
            display: flex;
            align-items: center;
            gap: 11px;
            margin-top: 17px;
        }

        .livre-stock-input input {
            width: 150px;
            min-height: 45px;
            padding: 9px 13px;
            border: 1px solid var(--lc-border);
            border-radius: 9px;
            outline: none;
            background: var(--lc-card);
            color: var(--lc-text);
            font-size: 16px;
            font-weight: 800;
        }

        .livre-stock-input input:focus {
            border-color: #059669;
            box-shadow: 0 0 0 3px rgba(16, 185, 129, .10);
        }

        .livre-stock-input span {
            color: var(--lc-muted);
            font-size: 11px;
        }

        .livre-stock-note {
            display: flex;
            align-items: center;
            gap: 7px;
            margin-top: 14px;
            color: var(--lc-muted);
            font-size: 10px;
        }

        .livre-stock-note i {
            color: #2563eb;
        }

        /* PDF */

        .livre-pdf-panel {
            padding: 19px;
            border: 1px solid var(--lc-border);
            border-radius: 11px;
            background: var(--lc-soft);
        }

        .livre-pdf-heading {
            display: flex;
            align-items: center;
            gap: 12px;
            margin-bottom: 20px;
        }

        .livre-pdf-icon {
            width: 43px;
            height: 43px;
            display: grid;
            place-items: center;
            border-radius: 11px;
            background: rgba(220, 53, 69, .11);
            color: #dc3545;
            font-size: 21px;
        }

        .livre-pdf-heading strong {
            display: block;
            color: var(--lc-text);
            font-size: 12px;
        }

        .livre-pdf-heading p {
            margin: 4px 0 0;
            color: var(--lc-muted);
            font-size: 10px;
        }

        .livre-file-wrap input {
            display: block;
            width: 100%;
            min-height: 45px;
            padding: 7px;
            border: 1px solid var(--lc-border);
            border-radius: 9px;
            background: var(--lc-card);
            color: var(--lc-text);
            font-size: 11px;
        }

        .livre-file-wrap input::file-selector-button {
            padding: 7px 12px;
            margin-right: 10px;
            border: 0;
            border-radius: 6px;
            background: #e8efff;
            color: #1749a7;
            font-size: 10px;
            font-weight: 750;
            cursor: pointer;
        }

        .livre-reading-option {
            display: flex;
            align-items: center;
            gap: 12px;
            padding: 14px;
            margin-top: 20px;
            border: 1px solid var(--lc-border);
            border-radius: 10px;
            background: var(--lc-card);
        }

        .livre-reading-icon {
            width: 37px;
            height: 37px;
            flex: 0 0 37px;
            display: grid;
            place-items: center;
            border-radius: 9px;
            background: rgba(37, 99, 235, .10);
            color: #2563eb;
        }

        .livre-reading-text {
            flex: 1;
            min-width: 0;
        }

        .livre-reading-text strong {
            display: block;
            color: var(--lc-text);
            font-size: 11px;
        }

        .livre-reading-text p {
            margin: 4px 0 0;
            color: var(--lc-muted);
            font-size: 10px;
        }

        .livre-reading-option .form-check {
            margin: 0;
            padding-left: 2.5em;
        }

        .livre-reading-option .form-check-input {
            width: 2.4em;
            height: 1.25em;
            margin-top: 0;
            cursor: pointer;
        }

        .livre-reading-option .form-check-input:checked {
            background-color: #1749a7;
            border-color: #1749a7;
        }

        /* ACTIONS */

        .livre-form-actions {
            display: flex;
            align-items: center;
            justify-content: flex-end;
            gap: 10px;
            padding: 19px 21px;
            margin-top: 20px;
            border: 1px solid var(--lc-border);
            border-radius: 13px;
            background: var(--lc-card);
        }

        .livre-cancel-btn,
        .livre-submit-btn {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 8px;
            min-height: 43px;
            padding: 11px 19px;
            border-radius: 9px;
            font-size: 12px;
            font-weight: 750;
            text-decoration: none;
            transition: .2s ease;
            cursor: pointer;
        }

        .livre-cancel-btn {
            border: 1px solid var(--lc-border);
            background: var(--lc-soft);
            color: var(--lc-text);
        }

        .livre-cancel-btn:hover {
            border-color: #94a3b8;
            background: var(--lc-border);
            color: var(--lc-text);
        }

        .livre-submit-btn {
            border: 1px solid #1749a7;
            background: linear-gradient(110deg, #1749a7, #0b1933);
            color: #fff;
            box-shadow: 0 4px 12px rgba(18, 63, 157, .15);
        }

        .livre-submit-btn:hover {
            color: #ffc928;
            transform: translateY(-2px);
            box-shadow: 0 7px 17px rgba(18, 63, 157, .22);
        }

        .livre-page-footer {
            display: flex;
            justify-content: space-between;
            flex-wrap: wrap;
            gap: 10px;
            padding-top: 17px;
            margin-top: 21px;
            border-top: 1px solid var(--lc-border);
            color: var(--lc-muted);
            font-size: 10px;
        }

        /* =====================================================
               MODE SOMBRE
            ===================================================== */

        html[data-app-theme="dark"] .livre-create-page {
            --lc-navy: #f1f5f9;
            --lc-blue: #8bb5ff;
            --lc-text: #e2e8f0;
            --lc-muted: #a6b5ca;
            --lc-border: #334155;
            --lc-card: #17243a;
            --lc-soft: #101c30;
        }

        html[data-app-theme="dark"] .livre-form-card,
        html[data-app-theme="dark"] .livre-form-intro,
        html[data-app-theme="dark"] .livre-form-actions {
            background: #17243a;
            border-color: #334155;
        }

        html[data-app-theme="dark"] .livre-form-intro h5,
        html[data-app-theme="dark"] .livre-section-heading h5 {
            color: #f1f5f9;
        }

        html[data-app-theme="dark"] .livre-input-wrap input,
        html[data-app-theme="dark"] .livre-input-wrap select,
        html[data-app-theme="dark"] .livre-field textarea,
        html[data-app-theme="dark"] .livre-stock-panel,
        html[data-app-theme="dark"] .livre-pdf-panel {
            background: #101c30;
            border-color: #40516b;
            color: #e2e8f0;
        }

        html[data-app-theme="dark"] .livre-stock-input input,
        html[data-app-theme="dark"] .livre-file-wrap input,
        html[data-app-theme="dark"] .livre-reading-option {
            background: #17243a;
            border-color: #40516b;
            color: #e2e8f0;
        }

        html[data-app-theme="dark"] .livre-reading-text strong,
        html[data-app-theme="dark"] .livre-stock-info strong,
        html[data-app-theme="dark"] .livre-pdf-heading strong {
            color: #f1f5f9;
        }

        html[data-app-theme="dark"] .livre-cancel-btn {
            background: #101c30;
            border-color: #40516b;
            color: #e2e8f0;
        }

        html[data-app-theme="dark"] .livre-alert {
            background: #421e2a;
            border-color: #7f293d;
            color: #fecaca;
        }

        /* =====================================================
               ULTRA PRO
            ===================================================== */

        html[data-app-theme="ultra-pro"] .livre-create-page {
            --lc-navy: #f5f7fb;
            --lc-text: #e5edf8;
            --lc-muted: #a6b5ca;
            --lc-border: #34445c;
            --lc-card: #152238;
            --lc-soft: #101c30;
        }

        html[data-app-theme="ultra-pro"] .livre-hero {
            background: linear-gradient(120deg, #071426, #102b4b 65%, #17436c);
        }

        html[data-app-theme="ultra-pro"] .livre-form-card,
        html[data-app-theme="ultra-pro"] .livre-form-intro,
        html[data-app-theme="ultra-pro"] .livre-form-actions {
            background: #152238;
            border-color: #34445c;
        }

        html[data-app-theme="ultra-pro"] .livre-input-wrap input,
        html[data-app-theme="ultra-pro"] .livre-input-wrap select,
        html[data-app-theme="ultra-pro"] .livre-field textarea,
        html[data-app-theme="ultra-pro"] .livre-stock-panel,
        html[data-app-theme="ultra-pro"] .livre-pdf-panel {
            background: #101c30;
            border-color: #34445c;
            color: #e5edf8;
        }

        html[data-app-theme="ultra-pro"] .livre-stock-input input,
        html[data-app-theme="ultra-pro"] .livre-file-wrap input,
        html[data-app-theme="ultra-pro"] .livre-reading-option {
            background: #152238;
            border-color: #34445c;
            color: #e5edf8;
        }

        html[data-app-theme="ultra-pro"] .livre-reading-text strong,
        html[data-app-theme="ultra-pro"] .livre-stock-info strong,
        html[data-app-theme="ultra-pro"] .livre-pdf-heading strong {
            color: #f5f7fb;
        }

        /* =====================================================
               ÉMERAUDE
            ===================================================== */

        html[data-app-theme="emerald"] .livre-hero {
            background: linear-gradient(120deg, #063b35, #075b50 65%, #087466);
        }

        html[data-app-theme="emerald"] .livre-submit-btn {
            background: linear-gradient(110deg, #087f5b, #064e3b);
            border-color: #087f5b;
        }

        html[data-app-theme="emerald"] .livre-form-intro-icon {
            background: rgba(8, 127, 91, .12);
            color: #087f5b;
        }

        html[data-app-theme="emerald"] .livre-input-wrap input:focus,
        html[data-app-theme="emerald"] .livre-input-wrap select:focus,
        html[data-app-theme="emerald"] .livre-field textarea:focus {
            border-color: #087f5b;
            box-shadow: 0 0 0 3px rgba(8, 127, 91, .10);
        }

        /* =====================================================
               CRÈME PRESTIGE
            ===================================================== */

        html[data-app-theme="warm"] .livre-create-page {
            --lc-navy: #49351f;
            --lc-blue: #93651f;
            --lc-text: #493c2d;
            --lc-muted: #88765e;
            --lc-border: #e8dcc5;
            --lc-card: #fffdf8;
            --lc-soft: #f8f0df;
        }

        html[data-app-theme="warm"] .livre-hero {
            background: linear-gradient(120deg, #46351f, #69502e 65%, #82643b);
        }

        html[data-app-theme="warm"] .livre-submit-btn {
            background: linear-gradient(110deg, #93651f, #63461d);
            border-color: #93651f;
        }

        html[data-app-theme="warm"] .livre-form-intro-icon {
            background: #f2e7d0;
            color: #79521d;
        }

        /* RESPONSIVE */

        @media (max-width: 768px) {
            .livre-hero {
                align-items: flex-start;
                flex-direction: column;
                padding: 24px 21px;
            }

            .livre-hero-content {
                align-items: flex-start;
                gap: 14px;
            }

            .livre-hero-icon {
                width: 52px;
                height: 52px;
                flex-basis: 52px;
                border-radius: 15px;
                font-size: 23px;
            }

            .livre-hero-btn {
                width: 100%;
            }

            .livre-form-card {
                padding: 18px;
            }

            .livre-required {
                display: none;
            }
        }

        @media (max-width: 576px) {
            .livre-form-grid {
                grid-template-columns: 1fr;
                gap: 15px;
            }

            .livre-field.col-span-2 {
                grid-column: auto;
            }

            .livre-form-intro {
                align-items: flex-start;
                padding: 14px;
            }

            .livre-section-heading {
                gap: 10px;
            }

            .livre-section-number {
                font-size: 16px;
            }

            .livre-section-heading p {
                line-height: 1.5;
            }

            .livre-stock-input input {
                width: 110px;
            }

            .livre-reading-option {
                align-items: flex-start;
                gap: 9px;
                padding: 11px;
            }

            .livre-reading-option .form-check {
                margin-left: auto;
            }

            .livre-form-actions {
                flex-direction: column-reverse;
                align-items: stretch;
                padding: 14px;
            }

            .livre-cancel-btn,
            .livre-submit-btn {
                width: 100%;
            }

            .livre-page-footer {
                flex-direction: column;
            }
        }
    </style>
@endsection
