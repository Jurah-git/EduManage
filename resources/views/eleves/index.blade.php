 @extends('layouts.app')

 @section('content')
     @php
         $nombreElevesAffiches = $eleves->count();
         $nombreClasses = $classes->count();

         $filtresActifs = collect([request('nom'), request('prenom'), request('classe_id'), request('numero_classe')])
             ->filter(fn($value) => $value !== null && $value !== '')
             ->count();
     @endphp

     <div class="eleves-index-page">

         {{-- EN-TÊTE PRINCIPAL --}}
         <section class="eleves-index-hero">
             <div class="eleves-hero-decoration eleves-hero-decoration-one"></div>
             <div class="eleves-hero-decoration eleves-hero-decoration-two"></div>

             <div class="eleves-hero-content">
                 <div class="eleves-hero-text">
                     <div class="eleves-hero-eyebrow">
                         <i class="bi bi-mortarboard-fill"></i>
                         ESPACE SCOLARITÉ
                     </div>

                     <h1>Gestion des élèves</h1>

                     <p>
                         Consultez, recherchez et gérez les dossiers scolaires
                         de tous les élèves de votre établissement.
                     </p>
                 </div>

                 <div class="eleves-hero-actions">
                     @if (auth()->user()->aPermission('eleves.creer'))
                         <a href="{{ route('eleves.create') }}" class="eleves-btn-hero-primary">
                             <i class="bi bi-plus-lg"></i>
                             <span>Nouvel élève</span>
                         </a>
                     @endif
                 </div>
             </div>
         </section>

         {{-- MESSAGES --}}
         @if (session('success'))
             <div class="alert alert-success alert-dismissible fade show eleves-alert" role="alert">
                 <i class="bi bi-check-circle-fill me-2"></i>
                 {{ session('success') }}
                 <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Fermer"></button>
             </div>
         @endif

         @if (session('error'))
             <div class="alert alert-danger alert-dismissible fade show eleves-alert" role="alert">
                 <i class="bi bi-exclamation-triangle-fill me-2"></i>
                 {{ session('error') }}
                 <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Fermer"></button>
             </div>
         @endif

         {{-- CARTES D'INFORMATION --}}
         <div class="eleves-overview-grid">

             <div class="eleves-overview-card">
                 <div class="eleves-overview-icon icon-blue">
                     <i class="bi bi-people-fill"></i>
                 </div>
                 <div>
                     <div class="eleves-overview-label">Élèves affichés</div>
                     <div class="eleves-overview-value">
                         {{ number_format($nombreElevesAffiches, 0, ',', ' ') }}
                     </div>
                     <div class="eleves-overview-description">Résultats de la page actuelle</div>
                 </div>
             </div>

             <div class="eleves-overview-card">
                 <div class="eleves-overview-icon icon-gold">
                     <i class="bi bi-building"></i>
                 </div>
                 <div>
                     <div class="eleves-overview-label">Classes disponibles</div>
                     <div class="eleves-overview-value">
                         {{ number_format($nombreClasses, 0, ',', ' ') }}
                     </div>
                     <div class="eleves-overview-description">Classes de l'établissement</div>
                 </div>
             </div>

             <div class="eleves-overview-card">
                 <div class="eleves-overview-icon icon-green">
                     <i class="bi bi-funnel-fill"></i>
                 </div>
                 <div>
                     <div class="eleves-overview-label">Filtres appliqués</div>
                     <div class="eleves-overview-value">
                         {{ $filtresActifs }}
                     </div>
                     <div class="eleves-overview-description">Critères de recherche actifs</div>
                 </div>
             </div>

         </div>

         {{-- FILTRES --}}
         <section class="eleves-panel eleves-filter-panel">

             <div class="eleves-panel-heading">
                 <div class="eleves-heading-left">
                     <div class="eleves-heading-icon">
                         <i class="bi bi-sliders"></i>
                     </div>
                     <div>
                         <h2>Recherche et filtres</h2>
                         <p>Retrouvez rapidement un élève selon vos critères.</p>
                     </div>
                 </div>

                 <span class="eleves-filter-label">
                     <i class="bi bi-search me-1"></i>
                     Filtrage
                 </span>
             </div>

             <div class="eleves-panel-body">
                 <form method="GET" action="{{ route('eleves.index') }}" class="eleves-filter-form">

                     {{-- NOM --}}
                     <div class="eleves-field">
                         <label for="filter-nom">
                             <i class="bi bi-person"></i>
                             Nom
                         </label>
                         <input type="text" id="filter-nom" name="nom" class="form-control"
                             value="{{ request('nom') }}" placeholder="Rechercher un nom">
                     </div>

                     {{-- PRÉNOM --}}
                     <div class="eleves-field">
                         <label for="filter-prenom">
                             <i class="bi bi-person-badge"></i>
                             Prénom
                         </label>
                         <input type="text" id="filter-prenom" name="prenom" class="form-control"
                             value="{{ request('prenom') }}" placeholder="Rechercher un prénom">
                     </div>

                     {{-- CLASSE --}}
                     <div class="eleves-field">
                         <label for="filter-classe">
                             <i class="bi bi-building"></i>
                             Classe
                         </label>
                         <select id="filter-classe" name="classe_id" class="form-select">
                             <option value="">Toutes les classes</option>

                             @foreach ($classes as $classe)
                                 <option value="{{ $classe->id }}"
                                     {{ request('classe_id') == $classe->id ? 'selected' : '' }}>
                                     {{ $classe->nom }}
                                 </option>
                             @endforeach
                         </select>
                     </div>

                     {{-- NUMÉRO --}}
                     <div class="eleves-field">
                         <label for="filter-numero">
                             <i class="bi bi-hash"></i>
                             N° de classe
                         </label>
                         <input type="number" id="filter-numero" name="numero_classe"
                             value="{{ request('numero_classe') }}" class="form-control" placeholder="Ex : 12"
                             min="1">
                     </div>

                     {{-- TRI --}}
                     <div class="eleves-field">
                         <label for="filter-sort">
                             <i class="bi bi-sort-alpha-down"></i>
                             Ordre de tri
                         </label>
                         <select id="filter-sort" name="sort" class="form-select">

                             <option value="nom_asc" {{ request('sort', 'nom_asc') == 'nom_asc' ? 'selected' : '' }}>
                                 Nom A → Z
                             </option>

                             <option value="nom_desc" {{ request('sort') == 'nom_desc' ? 'selected' : '' }}>
                                 Nom Z → A
                             </option>

                             <option value="prenom_asc" {{ request('sort') == 'prenom_asc' ? 'selected' : '' }}>
                                 Prénom A → Z
                             </option>

                             <option value="prenom_desc" {{ request('sort') == 'prenom_desc' ? 'selected' : '' }}>
                                 Prénom Z → A
                             </option>

                             <option value="numero_asc" {{ request('sort') == 'numero_asc' ? 'selected' : '' }}>
                                 Numéro croissant
                             </option>

                             <option value="numero_desc" {{ request('sort') == 'numero_desc' ? 'selected' : '' }}>
                                 Numéro décroissant
                             </option>

                         </select>
                     </div>

                     {{-- ACTIONS --}}
                     <div class="eleves-filter-actions">

                         <button type="submit" class="eleves-btn-search">
                             <i class="bi bi-search"></i>
                             Rechercher
                         </button>

                         <a href="{{ route('eleves.index') }}" class="eleves-btn-reset"
                             title="Réinitialiser les filtres">
                             <i class="bi bi-arrow-counterclockwise"></i>
                             <span>Réinitialiser</span>
                         </a>

                     </div>

                 </form>
             </div>
         </section>

         {{-- LISTE DES ÉLÈVES --}}
         <section class="eleves-panel eleves-list-panel">

             <div class="eleves-panel-heading eleves-list-heading">

                 <div class="eleves-heading-left">
                     <div class="eleves-heading-icon">
                         <i class="bi bi-people-fill"></i>
                     </div>

                     <div>
                         <h2>Répertoire des élèves</h2>
                         <p>Liste des dossiers scolaires de l'établissement.</p>
                     </div>
                 </div>

                 <div class="eleves-total-badge">
                     <i class="bi bi-person-lines-fill"></i>
                     {{ $nombreElevesAffiches }} résultat(s)
                 </div>

             </div>

             {{-- TABLEAU --}}
             <div class="eleves-table-container">
                 <div class="table-responsive">

                     <table class="table eleves-table align-middle mb-0">

                         <thead>
                             <tr>
                                 <th class="eleves-col-photo">Photo</th>
                                 <th>Nom</th>
                                 <th>Prénom</th>
                                 <th>Classe</th>
                                 <th>Sexe</th>
                                 <th>N°</th>
                                 <th>Matricule</th>
                                 <th class="text-end eleves-col-actions">Actions</th>
                             </tr>
                         </thead>

                         <tbody>

                             @forelse ($eleves as $eleve)
                                 <tr>

                                     {{-- PHOTO --}}
                                     <td class="eleves-photo-cell">
                                         @if ($eleve->photo)
                                             <img src="{{ asset('storage/' . $eleve->photo) }}"
                                                 class="eleves-student-photo"
                                                 alt="Photo de {{ $eleve->nom }} {{ $eleve->prenom }}">
                                         @else
                                             <div class="eleves-photo-placeholder">
                                                 <i class="bi bi-person-fill"></i>
                                             </div>
                                         @endif
                                     </td>

                                     {{-- NOM --}}
                                     <td>
                                         <div class="eleves-student-name">
                                             {{ $eleve->nom }}
                                         </div>
                                     </td>

                                     {{-- PRÉNOM --}}
                                     <td>
                                         <div class="eleves-student-firstname">
                                             {{ $eleve->prenom }}
                                         </div>
                                     </td>

                                     {{-- CLASSE --}}
                                     <td>
                                         <span class="eleves-class-badge">
                                             <i class="bi bi-mortarboard me-1"></i>
                                             {{ $eleve->classe->nom ?? 'Non assignée' }}
                                         </span>
                                     </td>

                                     {{-- SEXE --}}
                                     <td>
                                         <span class="eleves-gender">

                                             @if (strtolower($eleve->sexe ?? '') == 'masculin')
                                                 <i class="bi bi-gender-male gender-male"></i>
                                             @elseif (strtolower($eleve->sexe ?? '') == 'féminin' || strtolower($eleve->sexe ?? '') == 'feminin')
                                                 <i class="bi bi-gender-female gender-female"></i>
                                             @else
                                                 <i class="bi bi-person"></i>
                                             @endif

                                             {{ $eleve->sexe ?? '-' }}

                                         </span>
                                     </td>

                                     {{-- NUMÉRO --}}
                                     <td>
                                         @if ($eleve->numero_classe)
                                             <span class="eleves-number-badge">
                                                 N° {{ $eleve->numero_classe }}
                                             </span>
                                         @else
                                             <span class="eleves-muted-value">—</span>
                                         @endif
                                     </td>

                                     {{-- MATRICULE --}}
                                     <td>
                                         <span class="eleves-matricule">
                                             {{ $eleve->matricule ?? '-' }}
                                         </span>
                                     </td>

                                     {{-- ACTIONS --}}
                                     <td class="text-end eleves-actions-cell">
                                         <div class="eleves-action-group">

                                             {{-- VOIR --}}
                                             <a href="{{ route('eleves.show', $eleve) }}"
                                                 class="eleves-action-btn action-view" title="Voir la fiche"
                                                 aria-label="Voir la fiche">
                                                 <i class="bi bi-eye"></i>
                                             </a>

                                             {{-- MODIFIER --}}
                                             @if (auth()->user()->aPermission('eleves.modifier'))
                                                 <a href="{{ route('eleves.edit', $eleve) }}"
                                                     class="eleves-action-btn action-edit" title="Modifier l'élève"
                                                     aria-label="Modifier l'élève">
                                                     <i class="bi bi-pencil-square"></i>
                                                 </a>
                                             @endif

                                             {{-- SUPPRIMER --}}
                                             @if (auth()->user()->aPermission('eleves.supprimer'))
                                                 <form action="{{ route('eleves.destroy', $eleve) }}" method="POST"
                                                     onsubmit="return confirm('Êtes-vous sûr de vouloir supprimer cet élève ? Cette action est irréversible.')">

                                                     @csrf
                                                     @method('DELETE')

                                                     <button type="submit" class="eleves-action-btn action-delete"
                                                         title="Supprimer l'élève" aria-label="Supprimer l'élève">
                                                         <i class="bi bi-trash3"></i>
                                                     </button>

                                                 </form>
                                             @endif

                                         </div>
                                     </td>

                                 </tr>

                             @empty

                                 {{-- AUCUN RÉSULTAT --}}
                                 <tr>
                                     <td colspan="8" class="eleves-empty-cell">

                                         <div class="eleves-empty-state">

                                             <div class="eleves-empty-icon">
                                                 <i class="bi bi-person-x"></i>
                                             </div>

                                             <h3>Aucun élève trouvé</h3>

                                             <p>
                                                 Aucun élève ne correspond à votre recherche.
                                                 Modifiez vos filtres ou réinitialisez-les.
                                             </p>

                                             @if ($filtresActifs > 0)
                                                 <a href="{{ route('eleves.index') }}" class="eleves-empty-link">
                                                     <i class="bi bi-arrow-counterclockwise me-1"></i>
                                                     Réinitialiser les filtres
                                                 </a>
                                             @endif

                                         </div>

                                     </td>
                                 </tr>
                             @endforelse

                         </tbody>
                     </table>

                 </div>
             </div>

             {{-- PAGINATION --}}
             <div class="eleves-pagination">

                 <div class="eleves-pagination-info">
                     <i class="bi bi-info-circle me-1"></i>

                     Élèves affichés :
                     <strong>{{ $nombreElevesAffiches }}</strong>

                     @if ($filtresActifs > 0)
                         <span class="eleves-pagination-filter">
                             · {{ $filtresActifs }} filtre(s) actif(s)
                         </span>
                     @endif
                 </div>

                 @if (method_exists($eleves, 'links'))
                     <div class="eleves-pagination-links">
                         {{ $eleves->appends(request()->query())->links() }}
                     </div>
                 @endif

             </div>

         </section>

         {{-- FOOTER --}}
         <div class="eleves-page-footer">
             <i class="bi bi-mortarboard me-1"></i>
             EduManage · Gestion des dossiers scolaires
         </div>

     </div>

     <style>
         /* =========================================================
               EDUMANAGE — GESTION DES ÉLÈVES
               Design premium inspiré de la page Bibliothèque
            ========================================================= */

         .eleves-index-page {
             --ei-navy: #0b1933;
             --ei-navy-light: #142b50;
             --ei-blue: #2563eb;
             --ei-blue-light: #eaf1ff;
             --ei-gold: #f2cc70;
             --ei-text: #17243b;
             --ei-muted: #718096;
             --ei-border: #e6ebf2;
             --ei-card: #ffffff;
             --ei-soft: #f6f8fc;
             --ei-green: #16834b;

             color: var(--ei-text);
             padding: 24px;
             max-width: 100%;
             min-width: 0;
         }

         .eleves-index-page * {
             box-sizing: border-box;
         }

         /* HERO */

         .eleves-index-hero {
             position: relative;
             overflow: hidden;
             padding: 34px 38px;
             margin-bottom: 25px;
             border-radius: 22px;
             background: linear-gradient(115deg, #0b1933 0%, #142e56 58%, #1d4b85 100%);
             color: #fff;
             box-shadow: 0 12px 30px rgba(11, 25, 51, .16);
         }

         .eleves-hero-content {
             position: relative;
             z-index: 2;
             display: flex;
             align-items: center;
             justify-content: space-between;
             flex-wrap: wrap;
             gap: 25px;
         }

         .eleves-hero-decoration {
             position: absolute;
             border-radius: 50%;
             pointer-events: none;
             border: 1px solid rgba(255, 255, 255, .08);
         }

         .eleves-hero-decoration-one {
             width: 280px;
             height: 280px;
             right: 12%;
             top: -170px;
             box-shadow: 0 0 0 35px rgba(255, 255, 255, .025),
                 0 0 0 70px rgba(255, 255, 255, .02);
         }

         .eleves-hero-decoration-two {
             width: 170px;
             height: 170px;
             right: -45px;
             bottom: -105px;
             background: rgba(242, 204, 112, .07);
         }

         .eleves-hero-eyebrow {
             display: inline-flex;
             align-items: center;
             gap: 9px;
             color: var(--ei-gold);
             font-size: .72rem;
             font-weight: 800;
             letter-spacing: 1.7px;
             margin-bottom: 12px;
         }

         .eleves-hero-eyebrow i {
             font-size: 1rem;
         }

         .eleves-hero-text h1 {
             color: #fff;
             font-size: clamp(1.65rem, 3vw, 2.15rem);
             font-weight: 800;
             letter-spacing: -.6px;
             margin: 0 0 9px;
         }

         .eleves-hero-text p {
             color: rgba(255, 255, 255, .75);
             margin: 0;
             font-size: .94rem;
             max-width: 600px;
         }

         .eleves-hero-actions {
             display: flex;
             align-items: center;
             flex-wrap: wrap;
             gap: 11px;
         }

         .eleves-btn-hero-primary {
             display: inline-flex;
             align-items: center;
             justify-content: center;
             gap: 9px;
             padding: 12px 18px;
             border-radius: 11px;
             text-decoration: none;
             font-size: .88rem;
             font-weight: 750;
             color: #17243b;
             background: linear-gradient(135deg, #ffe39a, #f2cc70);
             box-shadow: 0 5px 14px rgba(0, 0, 0, .12);
             transition: all .2s ease;
         }

         .eleves-btn-hero-primary:hover {
             color: #17243b;
             transform: translateY(-2px);
             box-shadow: 0 8px 18px rgba(0, 0, 0, .18);
         }

         /* ALERTES */

         .eleves-alert {
             border: 0;
             border-radius: 13px;
             padding: 15px 18px;
             margin-bottom: 20px;
             box-shadow: 0 4px 15px rgba(0, 0, 0, .04);
         }

         /* CARTES D'APERÇU */

         .eleves-overview-grid {
             display: grid;
             grid-template-columns: repeat(3, minmax(0, 1fr));
             gap: 16px;
             margin-bottom: 23px;
         }

         .eleves-overview-card {
             display: flex;
             align-items: center;
             gap: 15px;
             padding: 19px 21px;
             min-height: 105px;
             background: var(--ei-card);
             border: 1px solid var(--ei-border);
             border-radius: 16px;
             box-shadow: 0 4px 15px rgba(20, 40, 75, .035);
             transition: transform .2s ease, box-shadow .2s ease;
         }

         .eleves-overview-card:hover {
             transform: translateY(-3px);
             box-shadow: 0 9px 22px rgba(20, 40, 75, .07);
         }

         .eleves-overview-icon {
             width: 48px;
             height: 48px;
             flex: 0 0 48px;
             display: flex;
             align-items: center;
             justify-content: center;
             border-radius: 14px;
             font-size: 1.3rem;
         }

         .icon-blue {
             background: #eaf1ff;
             color: #2563eb;
         }

         .icon-gold {
             background: #fff6df;
             color: #b98216;
         }

         .icon-green {
             background: #e7f8ef;
             color: #16834b;
         }

         .eleves-overview-label {
             font-weight: 800;
             font-size: .91rem;
             color: var(--ei-text);
             margin-bottom: 3px;
         }

         .eleves-overview-value {
             color: var(--ei-text);
             font-size: 1.25rem;
             font-weight: 850;
             line-height: 1.25;
             margin-bottom: 3px;
             font-variant-numeric: tabular-nums;
         }

         .eleves-overview-description {
             color: var(--ei-muted);
             font-size: .73rem;
         }

         /* PANNEAUX */

         .eleves-panel {
             background: var(--ei-card);
             border: 1px solid var(--ei-border);
             border-radius: 18px;
             box-shadow: 0 5px 20px rgba(20, 40, 75, .045);
             overflow: hidden;
             margin-bottom: 23px;
         }

         .eleves-panel-heading {
             display: flex;
             align-items: center;
             justify-content: space-between;
             flex-wrap: wrap;
             gap: 15px;
             padding: 22px 25px;
             border-bottom: 1px solid var(--ei-border);
         }

         .eleves-heading-left {
             display: flex;
             align-items: center;
             gap: 13px;
         }

         .eleves-heading-icon {
             width: 43px;
             height: 43px;
             display: flex;
             align-items: center;
             justify-content: center;
             flex: 0 0 43px;
             border-radius: 13px;
             color: var(--ei-blue);
             background: var(--ei-blue-light);
             font-size: 1.15rem;
         }

         .eleves-panel-heading h2 {
             font-size: 1.02rem;
             font-weight: 800;
             color: var(--ei-text);
             margin: 0 0 4px;
         }

         .eleves-panel-heading p {
             color: var(--ei-muted);
             font-size: .8rem;
             margin: 0;
         }

         .eleves-filter-label {
             display: inline-flex;
             align-items: center;
             padding: 7px 12px;
             color: #2563eb;
             background: var(--ei-blue-light);
             border-radius: 30px;
             font-size: .75rem;
             font-weight: 750;
         }

         .eleves-panel-body {
             padding: 23px 25px 25px;
         }

         /* FORMULAIRE DE FILTRES */

         .eleves-filter-form {
             display: grid;
             grid-template-columns: repeat(4, minmax(0, 1fr));
             gap: 18px 16px;
         }

         .eleves-field {
             min-width: 0;
         }

         .eleves-field label {
             display: flex;
             align-items: center;
             gap: 7px;
             color: var(--ei-text);
             font-size: .8rem;
             font-weight: 750;
             margin-bottom: 8px;
         }

         .eleves-field label i {
             color: var(--ei-blue);
             font-size: .9rem;
         }

         .eleves-field .form-control,
         .eleves-field .form-select {
             min-height: 43px;
             border: 1px solid var(--ei-border);
             border-radius: 10px;
             background-color: var(--ei-card);
             color: var(--ei-text);
             font-size: .83rem;
             box-shadow: none;
             transition: border-color .2s, box-shadow .2s;
         }

         .eleves-field .form-control::placeholder {
             color: #9aa6b6;
         }

         .eleves-field .form-control:focus,
         .eleves-field .form-select:focus {
             border-color: var(--ei-blue);
             box-shadow: 0 0 0 3px rgba(37, 99, 235, .11);
         }

         .eleves-filter-actions {
             display: flex;
             align-items: flex-end;
             gap: 9px;
             grid-column: span 2;
         }

         .eleves-btn-search,
         .eleves-btn-reset {
             min-height: 43px;
             display: inline-flex;
             align-items: center;
             justify-content: center;
             gap: 8px;
             border-radius: 10px;
             padding: 0 17px;
             font-size: .83rem;
             font-weight: 750;
             text-decoration: none;
             transition: all .2s ease;
         }

         .eleves-btn-search {
             flex: 1;
             border: 0;
             color: #fff;
             background: linear-gradient(135deg, #2563eb, #1748b5);
             box-shadow: 0 4px 10px rgba(37, 99, 235, .16);
         }

         .eleves-btn-search:hover {
             color: #fff;
             background: #1748b5;
             transform: translateY(-1px);
         }

         .eleves-btn-reset {
             color: var(--ei-muted);
             background: var(--ei-soft);
             border: 1px solid var(--ei-border);
         }

         .eleves-btn-reset:hover {
             color: var(--ei-blue);
             border-color: var(--ei-blue);
             background: var(--ei-blue-light);
         }

         /* LISTE ET TABLEAU */

         .eleves-list-heading {
             padding: 22px 25px;
         }

         .eleves-total-badge {
             display: inline-flex;
             align-items: center;
             gap: 8px;
             padding: 9px 14px;
             border-radius: 30px;
             color: #fff;
             background: linear-gradient(135deg, #2563eb, #1748b5);
             font-size: .79rem;
             font-weight: 800;
             box-shadow: 0 4px 10px rgba(37, 99, 235, .15);
         }

         .eleves-table-container {
             width: 100%;
         }

         .eleves-table {
             min-width: 1050px;
             color: var(--ei-text);
         }

         .eleves-table thead th {
             padding: 15px 13px;
             color: #66758b;
             background: var(--ei-soft);
             border-bottom: 1px solid var(--ei-border);
             font-size: .72rem;
             font-weight: 850;
             text-transform: uppercase;
             letter-spacing: .55px;
             white-space: nowrap;
         }

         .eleves-table thead th:first-child {
             padding-left: 25px;
         }

         .eleves-table tbody td {
             padding: 13px;
             border-bottom: 1px solid var(--ei-border);
             font-size: .82rem;
             vertical-align: middle;
             background: var(--ei-card);
         }

         .eleves-table tbody tr:last-child td {
             border-bottom: 0;
         }

         .eleves-table tbody tr {
             transition: background .18s ease;
         }

         .eleves-table tbody tr:hover td {
             background: var(--ei-soft);
         }

         .eleves-col-photo {
             width: 80px;
         }

         .eleves-col-actions {
             min-width: 125px;
             padding-right: 25px !important;
         }

         /* PHOTOS */

         .eleves-photo-cell {
             padding-left: 25px !important;
         }

         .eleves-student-photo,
         .eleves-photo-placeholder {
             width: 43px;
             height: 43px;
             border-radius: 50%;
             object-fit: cover;
             display: flex;
             align-items: center;
             justify-content: center;
             border: 2px solid var(--ei-border);
             background: var(--ei-soft);
         }

         .eleves-photo-placeholder {
             color: var(--ei-blue);
             font-size: 1.2rem;
         }

         /* IDENTITÉ */

         .eleves-student-name {
             color: var(--ei-text);
             font-weight: 800;
             font-size: .83rem;
         }

         .eleves-student-firstname {
             color: var(--ei-muted);
             font-size: .81rem;
             font-weight: 600;
         }

         /* CLASSE */

         .eleves-class-badge {
             display: inline-flex;
             align-items: center;
             justify-content: center;
             padding: 7px 10px;
             border-radius: 8px;
             background: #eaf1ff;
             color: #2563eb;
             font-weight: 750;
             font-size: .74rem;
             white-space: nowrap;
         }

         /* SEXE */

         .eleves-gender {
             display: inline-flex;
             align-items: center;
             gap: 7px;
             color: var(--ei-muted);
             font-size: .78rem;
             font-weight: 650;
             white-space: nowrap;
         }

         .eleves-gender i {
             font-size: .95rem;
         }

         .gender-male {
             color: #3182ce;
         }

         .gender-female {
             color: #c05c9a;
         }

         /* NUMÉRO ET MATRICULE */

         .eleves-number-badge {
             display: inline-flex;
             align-items: center;
             justify-content: center;
             padding: 6px 9px;
             background: var(--ei-soft);
             color: var(--ei-text);
             border: 1px solid var(--ei-border);
             border-radius: 7px;
             font-size: .73rem;
             font-weight: 800;
             white-space: nowrap;
         }

         .eleves-matricule {
             display: inline-block;
             padding: 6px 9px;
             border-radius: 7px;
             background: var(--ei-soft);
             color: var(--ei-muted);
             border: 1px solid var(--ei-border);
             font-size: .72rem;
             font-family: Consolas, monospace;
             white-space: nowrap;
         }

         .eleves-muted-value {
             color: var(--ei-muted);
         }

         /* ACTIONS */

         .eleves-actions-cell {
             padding-right: 25px !important;
         }

         .eleves-action-group {
             display: inline-flex;
             align-items: center;
             justify-content: flex-end;
             gap: 6px;
         }

         .eleves-action-group form {
             display: inline-flex;
             margin: 0;
         }

         .eleves-action-btn {
             width: 34px;
             height: 34px;
             display: inline-flex;
             align-items: center;
             justify-content: center;
             border-radius: 9px;
             border: 1px solid transparent;
             text-decoration: none;
             font-size: .9rem;
             cursor: pointer;
             transition: all .18s ease;
         }

         .action-view {
             color: #1686a8;
             background: #e7f7fb;
             border-color: #d5f0f7;
         }

         .action-view:hover {
             color: #fff;
             background: #1686a8;
         }

         .action-edit {
             color: #2563eb;
             background: #eaf1ff;
             border-color: #dce8ff;
         }

         .action-edit:hover {
             color: #fff;
             background: #2563eb;
         }

         .action-delete {
             color: #dc3545;
             background: #fff0f1;
             border-color: #ffdcdf;
         }

         .action-delete:hover {
             color: #fff;
             background: #dc3545;
         }

         /* ÉTAT VIDE */

         .eleves-empty-cell {
             padding: 55px 20px !important;
             text-align: center;
         }

         .eleves-empty-state {
             max-width: 380px;
             margin: 0 auto;
         }

         .eleves-empty-icon {
             width: 68px;
             height: 68px;
             display: flex;
             align-items: center;
             justify-content: center;
             margin: 0 auto 16px;
             border-radius: 20px;
             background: var(--ei-soft);
             color: #8b9bb3;
             font-size: 1.8rem;
         }

         .eleves-empty-state h3 {
             color: var(--ei-text);
             font-size: 1.05rem;
             font-weight: 800;
             margin-bottom: 7px;
         }

         .eleves-empty-state p {
             color: var(--ei-muted);
             font-size: .82rem;
             margin-bottom: 15px;
         }

         .eleves-empty-link {
             color: var(--ei-blue);
             font-size: .8rem;
             font-weight: 750;
             text-decoration: none;
         }

         .eleves-empty-link:hover {
             text-decoration: underline;
         }

         /* PAGINATION */

         .eleves-pagination {
             display: flex;
             align-items: center;
             justify-content: space-between;
             flex-wrap: wrap;
             gap: 12px;
             padding: 17px 24px;
             border-top: 1px solid var(--ei-border);
         }

         .eleves-pagination-info {
             color: var(--ei-muted);
             font-size: .77rem;
         }

         .eleves-pagination-info strong {
             color: var(--ei-text);
         }

         .eleves-pagination-filter {
             margin-left: 4px;
         }

         .eleves-pagination nav {
             margin: 0;
         }

         .eleves-pagination .pagination {
             margin: 0;
             gap: 4px;
         }

         .eleves-pagination .page-link {
             color: var(--ei-blue);
             border: 1px solid var(--ei-border);
             border-radius: 8px;
             font-size: .78rem;
             box-shadow: none;
         }

         .eleves-pagination .page-item.active .page-link {
             color: #fff;
             background: var(--ei-blue);
             border-color: var(--ei-blue);
         }

         .eleves-pagination .page-item.disabled .page-link {
             color: #a0aaba;
             background: var(--ei-soft);
         }

         .eleves-page-footer {
             text-align: center;
             margin-top: 22px;
             color: var(--ei-muted);
             font-size: .72rem;
         }

         /* =========================================================
               THÈME SOMBRE
            ========================================================= */

         html[data-app-theme="dark"] .eleves-index-page {
             --ei-text: #e7edf7;
             --ei-muted: #a1aec2;
             --ei-border: #2a3b54;
             --ei-card: #17263d;
             --ei-soft: #1d304b;
             --ei-blue-light: #203b64;
         }

         html[data-app-theme="dark"] .eleves-index-hero {
             background: linear-gradient(115deg, #101d32, #172d4d 60%, #1d416c);
         }

         html[data-app-theme="dark"] .eleves-overview-icon.icon-blue,
         html[data-app-theme="dark"] .eleves-heading-icon {
             color: #8eb5ff;
             background: #203b64;
         }

         html[data-app-theme="dark"] .eleves-overview-icon.icon-gold {
             color: #f2cc70;
             background: #493c24;
         }

         html[data-app-theme="dark"] .eleves-overview-icon.icon-green {
             color: #73d6a0;
             background: #1d4537;
         }

         html[data-app-theme="dark"] .eleves-filter-label {
             color: #a8c8ff;
             background: #203b64;
         }

         html[data-app-theme="dark"] .eleves-field .form-control,
         html[data-app-theme="dark"] .eleves-field .form-select {
             color: var(--ei-text);
             background-color: #122138;
             border-color: var(--ei-border);
         }

         html[data-app-theme="dark"] .eleves-field .form-control::placeholder {
             color: #8393aa;
         }

         html[data-app-theme="dark"] .eleves-field .form-select option {
             color: #e7edf7;
             background: #17263d;
         }

         html[data-app-theme="dark"] .eleves-class-badge {
             color: #a8c8ff;
             background: #203b64;
         }

         html[data-app-theme="dark"] .eleves-photo-placeholder {
             color: #a8c8ff;
             background: #203b64;
             border-color: var(--ei-border);
         }

         html[data-app-theme="dark"] .eleves-number-badge,
         html[data-app-theme="dark"] .eleves-matricule {
             color: #bdc9dc;
             background: #20324c;
             border-color: var(--ei-border);
         }

         html[data-app-theme="dark"] .action-view {
             color: #7bd6ee;
             background: #183c4c;
             border-color: #285366;
         }

         html[data-app-theme="dark"] .action-edit {
             color: #9bbdff;
             background: #203b64;
             border-color: #304f7c;
         }

         html[data-app-theme="dark"] .action-delete {
             color: #ff9ca5;
             background: #4a2935;
             border-color: #653542;
         }

         html[data-app-theme="dark"] .eleves-empty-icon {
             color: #a1aec2;
             background: #20324c;
         }

         html[data-app-theme="dark"] .eleves-pagination .page-link {
             color: #a8c8ff;
             background: #17263d;
             border-color: var(--ei-border);
         }

         html[data-app-theme="dark"] .eleves-pagination .page-item.active .page-link {
             color: #fff;
             background: var(--ei-blue);
             border-color: var(--ei-blue);
         }

         html[data-app-theme="dark"] .eleves-pagination .page-item.disabled .page-link {
             color: #8293aa;
             background: #20324c;
         }

         html[data-app-theme="dark"] .eleves-alert.alert-success {
             color: #8ce0b4;
             background: #203e35;
         }

         html[data-app-theme="dark"] .eleves-alert.alert-danger {
             color: #ffabb2;
             background: #4a2935;
         }

         /* =========================================================
               THÈME ULTRA PRO
            ========================================================= */

         html[data-app-theme="ultra-pro"] .eleves-index-page {
             --ei-blue: #3478f6;
             --ei-gold: #e8bd62;
         }

         html[data-app-theme="ultra-pro"] .eleves-index-hero {
             background: linear-gradient(115deg, #07162d 0%, #102d55 65%, #24558f 100%);
         }

         html[data-app-theme="ultra-pro"] .eleves-panel,
         html[data-app-theme="ultra-pro"] .eleves-overview-card {
             box-shadow: 0 7px 24px rgba(8, 26, 54, .075);
         }

         /* =========================================================
               THÈME ÉMERAUDE
            ========================================================= */

         html[data-app-theme="emerald"] .eleves-index-page {
             --ei-blue: #0d936c;
             --ei-blue-light: #e4f7ef;
         }

         html[data-app-theme="emerald"] .eleves-index-hero {
             background: linear-gradient(115deg, #073c32 0%, #0b6650 60%, #15936d 100%);
         }

         html[data-app-theme="emerald"] .eleves-heading-icon,
         html[data-app-theme="emerald"] .eleves-filter-label {
             color: #0d936c;
             background: #e4f7ef;
         }

         html[data-app-theme="emerald"] .eleves-btn-search,
         html[data-app-theme="emerald"] .eleves-total-badge {
             background: linear-gradient(135deg, #0d936c, #087253);
         }

         html[data-app-theme="emerald"] .eleves-field .form-control:focus,
         html[data-app-theme="emerald"] .eleves-field .form-select:focus {
             border-color: #0d936c;
             box-shadow: 0 0 0 3px rgba(13, 147, 108, .12);
         }

         html[data-app-theme="emerald"] .eleves-class-badge {
             color: #0d936c;
             background: #e4f7ef;
         }

         html[data-app-theme="emerald"] .eleves-empty-link {
             color: #0d936c;
         }

         /* =========================================================
               THÈME CRÈME / PRESTIGE
            ========================================================= */

         html[data-app-theme="warm"] .eleves-index-page {
             --ei-text: #443626;
             --ei-muted: #8a7965;
             --ei-border: #e9ddc9;
             --ei-card: #fffdf8;
             --ei-soft: #f8f1e5;
             --ei-blue: #946a2c;
             --ei-blue-light: #f7edda;
         }

         html[data-app-theme="warm"] .eleves-index-hero {
             background: linear-gradient(115deg, #392b20 0%, #665037 58%, #947344 100%);
         }

         html[data-app-theme="warm"] .eleves-heading-icon,
         html[data-app-theme="warm"] .eleves-filter-label {
             color: #946a2c;
             background: #f7edda;
         }

         html[data-app-theme="warm"] .eleves-btn-search,
         html[data-app-theme="warm"] .eleves-total-badge {
             background: linear-gradient(135deg, #a77b3b, #805b27);
         }

         html[data-app-theme="warm"] .eleves-field .form-control:focus,
         html[data-app-theme="warm"] .eleves-field .form-select:focus {
             border-color: #a77b3b;
             box-shadow: 0 0 0 3px rgba(167, 123, 59, .12);
         }

         html[data-app-theme="warm"] .eleves-class-badge {
             color: #946a2c;
             background: #f7edda;
         }

         html[data-app-theme="warm"] .eleves-photo-placeholder {
             color: #946a2c;
             background: #f7edda;
         }

         html[data-app-theme="warm"] .eleves-empty-link {
             color: #946a2c;
         }

         /* =========================================================
               RESPONSIVE
            ========================================================= */

         @media (max-width: 1100px) {
             .eleves-filter-form {
                 grid-template-columns: repeat(2, minmax(0, 1fr));
             }

             .eleves-filter-actions {
                 grid-column: span 2;
             }
         }

         @media (max-width: 768px) {
             .eleves-index-page {
                 padding: 14px;
             }

             .eleves-index-hero {
                 padding: 27px 23px;
                 border-radius: 17px;
             }

             .eleves-hero-content {
                 align-items: flex-start;
             }

             .eleves-hero-actions {
                 width: 100%;
             }

             .eleves-hero-actions a {
                 flex: 1;
             }

             .eleves-overview-grid {
                 grid-template-columns: 1fr;
                 gap: 10px;
             }

             .eleves-overview-card {
                 min-height: 85px;
                 padding: 14px 17px;
             }

             .eleves-panel-heading,
             .eleves-list-heading {
                 padding: 18px;
             }

             .eleves-panel-body {
                 padding: 18px;
             }

             .eleves-pagination {
                 padding: 16px 18px;
             }
         }

         @media (max-width: 520px) {
             .eleves-index-page {
                 padding: 10px;
             }

             .eleves-index-hero {
                 padding: 23px 18px;
             }

             .eleves-hero-text h1 {
                 font-size: 1.55rem;
             }

             .eleves-hero-text p {
                 font-size: .82rem;
             }

             .eleves-hero-actions {
                 flex-direction: column;
             }

             .eleves-hero-actions a {
                 width: 100%;
             }

             .eleves-filter-form {
                 grid-template-columns: 1fr;
             }

             .eleves-filter-actions {
                 grid-column: span 1;
                 flex-direction: column;
                 align-items: stretch;
             }

             .eleves-btn-search,
             .eleves-btn-reset {
                 width: 100%;
             }

             .eleves-panel-heading {
                 align-items: flex-start;
             }

             .eleves-pagination {
                 align-items: flex-start;
                 flex-direction: column;
             }

             .eleves-pagination-links {
                 max-width: 100%;
                 overflow-x: auto;
             }
         }

         @media print {
             .eleves-index-page {
                 background: #fff !important;
                 color: #000 !important;
             }

             .eleves-hero-actions,
             .eleves-filter-panel,
             .eleves-actions-cell,
             .eleves-pagination {
                 display: none !important;
             }

             .eleves-panel,
             .eleves-overview-card {
                 box-shadow: none !important;
             }

             .eleves-index-hero {
                 background: #fff !important;
                 color: #000 !important;
                 border: 1px solid #ddd;
             }

             .eleves-hero-text h1,
             .eleves-hero-text p {
                 color: #000 !important;
             }
         }
     </style>
 @endsection
