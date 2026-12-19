@extends('layouts.app')

@section('content')
    <div class="emprunts-page">

        {{-- HERO --}}
        <div class="emprunts-hero">
            <div class="emprunts-hero-decoration"></div>

            <div class="emprunts-hero-content">
                <div class="emprunts-eyebrow">
                    <i class="bi bi-book-half"></i>
                    Gestion de la bibliothèque
                </div>

                <div class="emprunts-hero-main">
                    <div>
                        <h1>
                            <i class="bi bi-arrow-left-right me-2"></i>
                            Gestion des emprunts
                        </h1>
                        <p>Enregistrez les emprunts de livres et suivez les retours des élèves.</p>
                    </div>
                </div>

                <div class="emprunts-hero-bottom">
                    <a href="{{ route('biblio.index') }}" class="emprunts-back">
                        <i class="bi bi-arrow-left me-2"></i>
                        Retour à la bibliothèque
                    </a>
                </div>
            </div>
        </div>

        {{-- MESSAGES --}}
        @if (session('success'))
            <div class="emprunts-alert emprunts-alert-success alert-dismissible fade show">
                <i class="bi bi-check-circle-fill"></i>
                <span>{{ session('success') }}</span>
                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Fermer"></button>
            </div>
        @endif

        @if ($errors->any())
            <div class="emprunts-alert emprunts-alert-danger">
                <i class="bi bi-exclamation-triangle-fill"></i>
                <div>
                    <strong>Une erreur est survenue :</strong>
                    <ul class="mb-0 mt-2">
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            </div>
        @endif

        <div class="d-flex flex-wrap gap-2 mb-4">
            <a class="btn btn-outline-secondary" href="{{ route('biblio.emprunt') }}">Tous</a>
            <a class="btn btn-outline-primary" href="{{ route('biblio.emprunt', ['statut' => 'en_cours']) }}">En cours : {{ $enCours }}</a>
            <a class="btn btn-outline-warning" href="{{ route('biblio.emprunt', ['statut' => 'aujourdhui']) }}">Retour aujourd'hui : {{ $aRendre }}</a>
            <a class="btn btn-outline-danger" href="{{ route('biblio.emprunt', ['statut' => 'retard']) }}">En retard : {{ $enRetard }}</a>
            <a class="btn btn-outline-success" href="{{ route('biblio.emprunt', ['statut' => 'retourne']) }}">Retournés</a>
        </div>

        @if (auth()->user()->aPermission('bibliotheque.valider'))
        {{-- NOUVEL EMPRUNT --}}
        <div class="emprunts-card mb-4">

            <div class="emprunts-card-header">
                <div class="emprunts-card-heading">
                    <div class="emprunts-card-icon">
                        <i class="bi bi-plus-circle"></i>
                    </div>
                    <div>
                        <h5>Nouvel emprunt</h5>
                        <p>Renseignez les informations du livre et de l'élève.</p>
                    </div>
                </div>
                <span class="emprunts-required-note">* Champs obligatoires</span>
            </div>

            <div class="emprunts-card-body">
                <form method="POST" action="{{ route('biblio.emprunt.store') }}">
                    @csrf

                    <div class="row g-4">

                        {{-- LIVRE --}}
                        <div class="col-md-6">
                            <div class="emprunts-field">
                                <label for="livre_id">
                                    <i class="bi bi-book me-2"></i>
                                    Livre disponible <span>*</span>
                                </label>

                                <select name="livre_id" id="livre_id" class="form-select" required>
                                    <option value="">Sélectionner un livre</option>
                                    @foreach ($livres as $livre)
                                        <option value="{{ $livre->id }}" @selected(old('livre_id') == $livre->id)>
                                            {{ $livre->titre }} — {{ $livre->quantite_disponible }} disponible(s)
                                        </option>
                                    @endforeach
                                </select>

                                @if ($livres->isEmpty())
                                    <small class="emprunts-help">
                                        <i class="bi bi-info-circle me-1"></i>
                                        Aucun livre actif disponible actuellement.
                                    </small>
                                @endif

                                @error('livre_id')
                                    <small class="emprunts-error">{{ $message }}</small>
                                @enderror
                            </div>
                        </div>

                        {{-- ELEVE --}}
                        <div class="col-md-6">
                            <div class="emprunts-field">
                                <label for="eleve_id">
                                    <i class="bi bi-person me-2"></i>
                                    Élève <span>*</span>
                                </label>

                                <select name="eleve_id" id="eleve_id" class="form-select" required>
                                    <option value="">Sélectionner un élève</option>
                                    @foreach ($eleves as $eleve)
                                        <option value="{{ $eleve->id }}" @selected(old('eleve_id') == $eleve->id)>
                                            {{ $eleve->prenom }} {{ $eleve->nom }} —
                                            {{ $eleve->matricule ?? 'Sans matricule' }}
                                        </option>
                                    @endforeach
                                </select>

                                @error('eleve_id')
                                    <small class="emprunts-error">{{ $message }}</small>
                                @enderror
                            </div>
                        </div>

                        {{-- DATE EMPRUNT --}}
                        <div class="col-md-4">
                            <div class="emprunts-field">
                                <label for="date_emprunt">
                                    <i class="bi bi-calendar-check me-2"></i>
                                    Date d'emprunt <span>*</span>
                                </label>

                                <input type="date" name="date_emprunt" id="date_emprunt" class="form-control"
                                    value="{{ old('date_emprunt', now()->toDateString()) }}" required>

                                @error('date_emprunt')
                                    <small class="emprunts-error">{{ $message }}</small>
                                @enderror
                            </div>
                        </div>

                        {{-- DATE RETOUR --}}
                        <div class="col-md-4">
                            <div class="emprunts-field">
                                <label for="date_retour_prevue">
                                    <i class="bi bi-calendar-event me-2"></i>
                                    Date de retour prévue <span>*</span>
                                </label>

                                <input type="date" name="date_retour_prevue" id="date_retour_prevue" class="form-control"
                                    value="{{ old('date_retour_prevue', now()->addDays(14)->toDateString()) }}" required>

                                @error('date_retour_prevue')
                                    <small class="emprunts-error">{{ $message }}</small>
                                @enderror
                            </div>
                        </div>

                        {{-- OBSERVATIONS --}}
                        <div class="col-md-4">
                            <div class="emprunts-field">
                                <label for="observations">
                                    <i class="bi bi-chat-left-text me-2"></i>
                                    Observations
                                </label>

                                <textarea name="observations" id="observations" rows="2" class="form-control"
                                    placeholder="Remarque facultative...">{{ old('observations') }}</textarea>

                                @error('observations')
                                    <small class="emprunts-error">{{ $message }}</small>
                                @enderror
                            </div>
                        </div>

                    </div>

                    <div class="emprunts-form-footer">
                        <button type="submit" class="emprunts-btn emprunts-btn-primary">
                            <i class="bi bi-check-lg me-2"></i>
                            Enregistrer l'emprunt
                        </button>
                    </div>
                </form>
            </div>
        </div>

        @endif

        {{-- HISTORIQUE --}}
        <div class="emprunts-card">

            <div class="emprunts-card-header">
                <div class="emprunts-card-heading">
                    <div class="emprunts-card-icon">
                        <i class="bi bi-clock-history"></i>
                    </div>
                    <div>
                        <h5>Historique des emprunts</h5>
                        <p>Consultez les emprunts et enregistrez les retours de livres.</p>
                    </div>
                </div>

                <div class="emprunts-count">
                    <i class="bi bi-arrow-left-right me-1"></i>
                    {{ $emprunts->total() }} emprunt(s)
                </div>
            </div>

            <div class="table-responsive emprunts-table-wrapper">
                <table class="table emprunts-table align-middle mb-0">
                    <thead>
                        <tr>
                            <th class="ps-4">Livre</th>
                            <th>Élève</th>
                            <th>Emprunt</th>
                            <th>Retour prévu</th>
                            <th>Statut</th>
                            <th class="text-end pe-4">Action</th>
                        </tr>
                    </thead>

                    <tbody>
                        @forelse($emprunts as $emprunt)
                            <tr>
                                <td class="ps-4">
                                    <div class="emprunts-book-name">
                                        <div class="emprunts-book-icon">
                                            <i class="bi bi-book"></i>
                                        </div>
                                        <span>{{ $emprunt->livre->titre ?? 'Livre supprimé' }}</span>
                                    </div>
                                </td>

                                <td>
                                    <div class="emprunts-student">
                                        <i class="bi bi-person-circle"></i>
                                        <span>
                                            {{ $emprunt->eleve->prenom ?? '' }}
                                            {{ $emprunt->eleve->nom ?? 'Élève inconnu' }}
                                        </span>
                                    </div>
                                </td>

                                <td>
                                    <span class="emprunts-date">
                                        <i class="bi bi-calendar3 me-1"></i>
                                        {{ \Carbon\Carbon::parse($emprunt->date_emprunt)->format('d/m/Y') }}
                                    </span>
                                </td>

                                <td>
                                    <span class="emprunts-date">
                                        <i class="bi bi-calendar-event me-1"></i>
                                        {{ \Carbon\Carbon::parse($emprunt->date_retour_prevue)->format('d/m/Y') }}
                                    </span>
                                </td>

                                <td>
                                    @if ($emprunt->statut === 'retourne')
                                        <span class="emprunts-status emprunts-status-returned">
                                            <span class="emprunts-status-dot"></span>
                                            Retourné
                                        </span>
                                    @elseif($emprunt->estEnRetard())
                                        <span class="emprunts-status emprunts-status-late">
                                            <span class="emprunts-status-dot"></span>
                                            En retard
                                        </span>
                                    @else
                                        @if ($emprunt->date_retour_prevue && $emprunt->date_retour_prevue->isToday())
    <span class="badge bg-warning text-dark">
        <i class="bi bi-calendar-event me-1"></i>
        Retour aujourd'hui
    </span>
@else
    <span class="emprunts-status emprunts-status-progress">
                                            <span class="emprunts-status-dot"></span>
                                            En cours
                                        </span>
@endif
                                    @endif
                                </td>

                                <td class="text-end pe-4">
                                    @if ($emprunt->statut === 'en_cours' && auth()->user()->aPermission('bibliotheque.valider'))
                                        <form method="POST" action="{{ route('biblio.emprunt.retour', $emprunt) }}"
                                            onsubmit="return confirm('Confirmer le retour de ce livre ?')">
                                            @csrf

                                            <button type="submit" class="emprunts-return-btn">
                                                <i class="bi bi-check-circle me-1"></i>
                                                Enregistrer le retour
                                            </button>
                                        </form>
                                    @elseif ($emprunt->statut !== 'en_cours')
                                        <small class="emprunts-return-date">
                                            <i class="bi bi-check2-circle me-1"></i>
                                            {{ $emprunt->date_retour ? \Carbon\Carbon::parse($emprunt->date_retour)->format('d/m/Y') : 'Terminé' }}
                                        </small>
                                    @endif
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="6">
                                    <div class="emprunts-empty">
                                        <div class="emprunts-empty-icon">
                                            <i class="bi bi-arrow-left-right"></i>
                                        </div>
                                        <h6>Aucun emprunt enregistré</h6>
                                        <p>Les nouveaux emprunts apparaîtront ici.</p>
                                    </div>
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            @if ($emprunts->hasPages())
                <div class="emprunts-card-footer">
                    <div class="emprunts-pagination-info">
                        Affichage de {{ $emprunts->firstItem() ?? 0 }}
                        à {{ $emprunts->lastItem() ?? 0 }}
                        sur {{ $emprunts->total() }} emprunt(s)
                    </div>

                    <div class="emprunts-pagination">
                        {{ $emprunts->links() }}
                    </div>
                </div>
            @endif

        </div>
    </div>

    <style>
        /* =====================================================
       EMPRUNTS - STYLE PREMIUM
    ===================================================== */

        .emprunts-page {
            --em-text: #17243a;
            --em-muted: #718096;
            --em-border: #e5eaf1;
            --em-card: #ffffff;
            --em-soft: #f6f8fc;
            --em-blue: #2563eb;
            --em-blue-light: #eaf1ff;
            --em-row-hover: #f7faff;
            --em-input: #ffffff;

            padding: 24px;
            color: var(--em-text);
        }

        /* HERO */

        .emprunts-hero {
            position: relative;
            overflow: hidden;
            padding: 30px 34px;
            margin-bottom: 25px;
            color: #ffffff;
            border-radius: 22px;
            background: linear-gradient(120deg, #0b1933 0%, #142e56 55%, #1d4b85 100%);
            box-shadow: 0 12px 30px rgba(11, 25, 51, .16);
        }

        .emprunts-hero-decoration {
            position: absolute;
            width: 300px;
            height: 300px;
            right: -80px;
            top: -170px;
            border: 38px solid rgba(255, 255, 255, .055);
            border-radius: 50%;
            pointer-events: none;
        }

        .emprunts-hero-content {
            position: relative;
            z-index: 1;
        }

        .emprunts-eyebrow {
            display: inline-flex;
            align-items: center;
            gap: 8px;
            margin-bottom: 14px;
            color: #f2cc70;
            font-size: .77rem;
            font-weight: 800;
            text-transform: uppercase;
            letter-spacing: 1.4px;
        }

        .emprunts-hero h1 {
            margin: 0 0 9px;
            color: #ffffff;
            font-size: clamp(1.55rem, 3vw, 2rem);
            font-weight: 800;
        }

        .emprunts-hero p {
            margin: 0;
            color: rgba(255, 255, 255, .76);
            font-size: .93rem;
        }

        .emprunts-hero-bottom {
            margin-top: 22px;
        }

        .emprunts-back {
            display: inline-flex;
            align-items: center;
            color: rgba(255, 255, 255, .83);
            font-size: .85rem;
            font-weight: 600;
            text-decoration: none;
            transition: color .2s ease;
        }

        .emprunts-back:hover {
            color: #f2cc70;
        }

        /* ALERTES */

        .emprunts-alert {
            display: flex;
            align-items: flex-start;
            gap: 12px;
            padding: 15px 18px;
            margin-bottom: 19px;
            border-radius: 12px;
            font-size: .89rem;
        }

        .emprunts-alert>i {
            padding-top: 2px;
            font-size: 1.1rem;
        }

        .emprunts-alert-success {
            color: #17613c;
            background: #eaf8f0;
            border: 1px solid #c5ead3;
        }

        .emprunts-alert-danger {
            color: #842029;
            background: #fff0f0;
            border: 1px solid #f5c2c7;
        }

        .emprunts-alert ul {
            padding-left: 19px;
        }

        /* CARTES */

        .emprunts-card {
            overflow: hidden;
            background: var(--em-card);
            border: 1px solid var(--em-border);
            border-radius: 18px;
            box-shadow: 0 5px 20px rgba(20, 40, 70, .045);
        }

        .emprunts-card-header {
            display: flex;
            align-items: center;
            justify-content: space-between;
            flex-wrap: wrap;
            gap: 15px;
            padding: 21px 25px;
            border-bottom: 1px solid var(--em-border);
        }

        .emprunts-card-heading {
            display: flex;
            align-items: center;
            gap: 13px;
        }

        .emprunts-card-icon {
            display: flex;
            align-items: center;
            justify-content: center;
            width: 45px;
            height: 45px;
            flex-shrink: 0;
            color: var(--em-blue);
            background: var(--em-blue-light);
            border-radius: 13px;
            font-size: 1.2rem;
        }

        .emprunts-card-header h5 {
            margin: 0 0 4px;
            color: var(--em-text);
            font-size: 1rem;
            font-weight: 800;
        }

        .emprunts-card-header p {
            margin: 0;
            color: var(--em-muted);
            font-size: .82rem;
        }

        .emprunts-required-note {
            color: var(--em-muted);
            font-size: .78rem;
            font-weight: 600;
        }

        .emprunts-card-body {
            padding: 25px;
        }

        /* FORMULAIRE */

        .emprunts-field label {
            display: block;
            margin-bottom: 9px;
            color: var(--em-text);
            font-size: .87rem;
            font-weight: 750;
        }

        .emprunts-field label i {
            color: var(--em-blue);
        }

        .emprunts-field label span {
            color: #dc3545;
        }

        .emprunts-field .form-control,
        .emprunts-field .form-select {
            min-height: 46px;
            padding: 10px 13px;
            color: var(--em-text);
            background-color: var(--em-input);
            border: 1px solid var(--em-border);
            border-radius: 10px;
            font-size: .88rem;
            box-shadow: none;
        }

        .emprunts-field textarea.form-control {
            min-height: 75px;
            resize: vertical;
        }

        .emprunts-field .form-control:focus,
        .emprunts-field .form-select:focus {
            color: var(--em-text);
            background-color: var(--em-input);
            border-color: var(--em-blue);
            box-shadow: 0 0 0 3px color-mix(in srgb, var(--em-blue) 13%, transparent);
        }

        .emprunts-field .form-control::placeholder {
            color: var(--em-muted);
            opacity: .7;
        }

        .emprunts-help {
            display: block;
            margin-top: 7px;
            color: var(--em-muted);
            font-size: .78rem;
        }

        .emprunts-error {
            display: block;
            margin-top: 6px;
            color: #dc3545;
            font-size: .78rem;
        }

        .emprunts-form-footer {
            display: flex;
            justify-content: flex-end;
            margin-top: 23px;
            padding-top: 19px;
            border-top: 1px solid var(--em-border);
        }

        .emprunts-btn {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            min-height: 44px;
            padding: 11px 19px;
            border: 1px solid transparent;
            border-radius: 10px;
            font-size: .87rem;
            font-weight: 750;
            cursor: pointer;
            transition: all .2s ease;
        }

        .emprunts-btn:hover {
            transform: translateY(-2px);
        }

        .emprunts-btn-primary {
            color: #17243a;
            background: linear-gradient(135deg, #ffe39a, #f2cc70);
            box-shadow: 0 5px 14px rgba(242, 204, 112, .2);
        }

        .emprunts-btn-primary:hover {
            color: #17243a;
            box-shadow: 0 8px 18px rgba(242, 204, 112, .3);
        }

        /* COMPTEUR */

        .emprunts-count {
            padding: 8px 12px;
            color: var(--em-blue);
            background: var(--em-blue-light);
            border-radius: 9px;
            font-size: .8rem;
            font-weight: 750;
        }

        /* TABLEAU */

        .emprunts-table {
            min-width: 900px;
            color: var(--em-text);
            border-collapse: separate;
            border-spacing: 0;
        }

        .emprunts-table thead th {
            padding-top: 15px;
            padding-bottom: 15px;
            color: var(--em-muted);
            background: var(--em-soft);
            border-bottom: 1px solid var(--em-border);
            font-size: .76rem;
            font-weight: 800;
            text-transform: uppercase;
            letter-spacing: .5px;
            white-space: nowrap;
        }

        .emprunts-table tbody td {
            padding-top: 15px;
            padding-bottom: 15px;
            color: var(--em-text);
            background: var(--em-card);
            border-bottom: 1px solid var(--em-border);
            font-size: .85rem;
        }

        .emprunts-table tbody tr:last-child td {
            border-bottom: 0;
        }

        .emprunts-table tbody tr:hover td {
            background: var(--em-row-hover);
        }

        /* LIVRE ET ELEVE */

        .emprunts-book-name,
        .emprunts-student {
            display: flex;
            align-items: center;
            gap: 10px;
            font-weight: 700;
        }

        .emprunts-book-icon {
            display: flex;
            align-items: center;
            justify-content: center;
            width: 34px;
            height: 34px;
            flex-shrink: 0;
            color: var(--em-blue);
            background: var(--em-blue-light);
            border-radius: 9px;
        }

        .emprunts-student {
            color: var(--em-text);
            font-weight: 600;
        }

        .emprunts-student>i {
            color: var(--em-muted);
            font-size: 1rem;
        }

        .emprunts-date {
            color: var(--em-muted);
            font-size: .82rem;
            white-space: nowrap;
        }

        /* STATUTS */

        .emprunts-status {
            display: inline-flex;
            align-items: center;
            gap: 7px;
            padding: 7px 11px;
            border-radius: 30px;
            font-size: .77rem;
            font-weight: 750;
            white-space: nowrap;
        }

        .emprunts-status-dot {
            width: 7px;
            height: 7px;
            border-radius: 50%;
        }

        .emprunts-status-returned {
            color: #16804a;
            background: #e8f8ef;
        }

        .emprunts-status-returned .emprunts-status-dot {
            background: #20a45d;
        }

        .emprunts-status-late {
            color: #b42332;
            background: #fff0f0;
        }

        .emprunts-status-late .emprunts-status-dot {
            background: #dc3545;
        }

        .emprunts-status-progress {
            color: #9a6811;
            background: #fff5dc;
        }

        .emprunts-status-progress .emprunts-status-dot {
            background: #e5a323;
        }

        /* RETOUR */

        .emprunts-return-btn {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            padding: 8px 11px;
            color: #16804a;
            background: #e8f8ef;
            border: 1px solid #c8ead5;
            border-radius: 9px;
            font-size: .78rem;
            font-weight: 750;
            white-space: nowrap;
            cursor: pointer;
            transition: all .2s ease;
        }

        .emprunts-return-btn:hover {
            color: #ffffff;
            background: #198754;
            border-color: #198754;
            transform: translateY(-2px);
        }

        .emprunts-return-date {
            color: var(--em-muted);
            font-size: .8rem;
        }

        /* VIDE */

        .emprunts-empty {
            display: flex;
            align-items: center;
            flex-direction: column;
            padding: 50px 20px;
            text-align: center;
        }

        .emprunts-empty-icon {
            display: flex;
            align-items: center;
            justify-content: center;
            width: 62px;
            height: 62px;
            margin-bottom: 15px;
            color: var(--em-blue);
            background: var(--em-blue-light);
            border-radius: 18px;
            font-size: 1.6rem;
        }

        .emprunts-empty h6 {
            margin: 0 0 7px;
            color: var(--em-text);
            font-size: .98rem;
            font-weight: 800;
        }

        .emprunts-empty p {
            margin: 0;
            color: var(--em-muted);
            font-size: .85rem;
        }

        /* PAGINATION */

        .emprunts-card-footer {
            display: flex;
            align-items: center;
            justify-content: space-between;
            flex-wrap: wrap;
            gap: 15px;
            padding: 16px 24px;
            background: var(--em-soft);
            border-top: 1px solid var(--em-border);
        }

        .emprunts-pagination-info {
            color: var(--em-muted);
            font-size: .82rem;
        }

        .emprunts-pagination nav {
            margin: 0;
        }

        .emprunts-pagination nav>div:first-child {
            display: none;
        }

        .emprunts-pagination nav>div:last-child {
            margin: 0;
        }

        .emprunts-pagination .pagination {
            margin: 0;
            gap: 4px;
        }

        .emprunts-pagination .page-link {
            color: var(--em-text);
            background: var(--em-card);
            border-color: var(--em-border);
            border-radius: 8px;
            font-size: .82rem;
        }

        .emprunts-pagination .page-item.active .page-link {
            color: #ffffff;
            background: var(--em-blue);
            border-color: var(--em-blue);
        }

        /* =====================================================
       DARK
    ===================================================== */

        html[data-app-theme="dark"] .emprunts-page {
            --em-text: #e7edf7;
            --em-muted: #a1aec2;
            --em-border: #2a3b54;
            --em-card: #17263d;
            --em-soft: #1d304b;
            --em-blue: #79aaff;
            --em-blue-light: #203b64;
            --em-row-hover: #1d304b;
            --em-input: #122138;
        }

        html[data-app-theme="dark"] .emprunts-hero {
            background: linear-gradient(120deg, #0b1933, #142e56, #1d4b85);
        }

        html[data-app-theme="dark"] .emprunts-alert-success {
            color: #9be2b8;
            background: #183c30;
            border-color: #285d47;
        }

        html[data-app-theme="dark"] .emprunts-alert-danger {
            color: #ffb8bd;
            background: #3a202b;
            border-color: #673442;
        }

        html[data-app-theme="dark"] .emprunts-status-returned {
            color: #9be2b8;
            background: #183c30;
        }

        html[data-app-theme="dark"] .emprunts-status-late {
            color: #ffb8bd;
            background: #3a202b;
        }

        html[data-app-theme="dark"] .emprunts-status-progress {
            color: #f3d18a;
            background: #49391f;
        }

        html[data-app-theme="dark"] .emprunts-return-btn {
            color: #9be2b8;
            background: #183c30;
            border-color: #285d47;
        }

        html[data-app-theme="dark"] .emprunts-return-btn:hover {
            color: #ffffff;
            background: #198754;
        }

        /* =====================================================
       ULTRA PRO
    ===================================================== */

        html[data-app-theme="ultra-pro"] .emprunts-page {
            --em-text: #17243a;
            --em-muted: #718096;
            --em-border: #dce5f2;
            --em-card: #ffffff;
            --em-soft: #f2f6fc;
            --em-blue: #3478f6;
            --em-blue-light: #eaf1ff;
            --em-row-hover: #f4f8ff;
            --em-input: #ffffff;
        }

        html[data-app-theme="ultra-pro"] .emprunts-hero {
            background: linear-gradient(120deg, #08172f, #102c55, #1b4b8c);
            box-shadow: 0 15px 35px rgba(10, 30, 65, .2);
        }

        /* =====================================================
       EMERALD
    ===================================================== */

        html[data-app-theme="emerald"] .emprunts-page {
            --em-text: #173d32;
            --em-muted: #66877b;
            --em-border: #d5ebe1;
            --em-card: #ffffff;
            --em-soft: #f0faf5;
            --em-blue: #0d936c;
            --em-blue-light: #e4f7ef;
            --em-row-hover: #f0faf5;
            --em-input: #ffffff;
        }

        html[data-app-theme="emerald"] .emprunts-hero {
            background: linear-gradient(120deg, #073c32, #0b6650, #15936d);
        }

        html[data-app-theme="emerald"] .emprunts-btn-primary {
            color: #073c32;
            background: linear-gradient(135deg, #b9f0d5, #70d6aa);
        }

        html[data-app-theme="emerald"] .emprunts-status-returned {
            color: #0b7653;
            background: #ddf7e9;
        }

        /* =====================================================
       WARM / CREME PRESTIGE
    ===================================================== */

        html[data-app-theme="warm"] .emprunts-page {
            --em-text: #443626;
            --em-muted: #8a7965;
            --em-border: #e9ddc9;
            --em-card: #fffdf8;
            --em-soft: #f8f1e5;
            --em-blue: #946a2c;
            --em-blue-light: #f7edda;
            --em-row-hover: #fbf5e9;
            --em-input: #fffdf8;
        }

        html[data-app-theme="warm"] .emprunts-hero {
            background: linear-gradient(120deg, #392b20, #665037, #947344);
        }

        html[data-app-theme="warm"] .emprunts-btn-primary {
            color: #443626;
            background: linear-gradient(135deg, #f6dfaa, #dfbd79);
        }

        html[data-app-theme="warm"] .emprunts-status-returned {
            color: #527a4d;
            background: #edf4df;
        }

        /* =====================================================
       RESPONSIVE
    ===================================================== */

        @media (max-width: 768px) {
            .emprunts-page {
                padding: 14px;
            }

            .emprunts-hero {
                padding: 25px 22px;
            }

            .emprunts-card-header {
                padding: 18px 20px;
            }

            .emprunts-card-body {
                padding: 20px;
            }

            .emprunts-card-footer {
                padding: 15px 20px;
            }
        }

        @media (max-width: 520px) {
            .emprunts-page {
                padding: 10px;
            }

            .emprunts-hero {
                padding: 22px 18px;
                border-radius: 17px;
            }

            .emprunts-hero h1 {
                font-size: 1.4rem;
            }

            .emprunts-card-header {
                align-items: flex-start;
                flex-direction: column;
                padding: 17px;
            }

            .emprunts-card-body {
                padding: 17px;
            }

            .emprunts-form-footer {
                justify-content: stretch;
            }

            .emprunts-form-footer .emprunts-btn {
                width: 100%;
            }

            .emprunts-card-footer {
                align-items: flex-start;
                flex-direction: column;
                padding: 15px 17px;
            }

            .emprunts-pagination {
                max-width: 100%;
                overflow-x: auto;
            }
        }
    </style>
@endsection
