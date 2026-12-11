@extends('layouts.app')

@section('content')
    @php
        $user = auth()->user();

        $peutVoir = $user->aPermission('parents.voir');
        $peutCreer = $user->aPermission('parents.creer');
        $peutModifier = $user->aPermission('parents.modifier');
        $peutSupprimer = $user->aPermission('parents.supprimer');
        $peutVoirMessagerie = $user->aPermission('messagerie_parents.voir');

        $afficherActions = $peutVoir || $peutModifier || $peutSupprimer || $peutVoirMessagerie;
    @endphp

    <div class="parents-page">

        {{-- BANDEAU PRINCIPAL --}}
        <div class="parents-hero">
            <div class="parents-hero-content">
                <div class="parents-hero-icon">
                    <i class="bi bi-people-fill"></i>
                </div>

                <div class="parents-hero-text">
                    <div class="parents-hero-eyebrow">
                        <span></span>
                        ESPACE ADMINISTRATION
                    </div>

                    <h1>Gestion des parents</h1>
                    <p>Annuaire des parents et responsables légaux de l’établissement.</p>
                </div>
            </div>

            @if ($peutCreer)
                <a href="{{ route('parents.create') }}" class="parents-hero-btn">
                    <i class="bi bi-plus-lg"></i>
                    <span>Ajouter un parent</span>
                </a>
            @endif
        </div>

        {{-- MESSAGE --}}
        @if (session('success'))
            <div class="alert alert-success alert-dismissible fade show parents-alert" role="alert">
                <i class="bi bi-check-circle-fill me-2"></i>
                {{ session('success') }}
                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Fermer"></button>
            </div>
        @endif

        @if ($errors->any())
            <div class="alert alert-danger parents-alert" role="alert">
                <strong><i class="bi bi-exclamation-triangle-fill me-2"></i>Une erreur est survenue.</strong>
                <ul class="mb-0 mt-2">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        {{-- STATISTIQUES --}}
        <div class="parents-stats">
            <div class="parents-stat-card">
                <div class="parents-stat-icon blue">
                    <i class="bi bi-people-fill"></i>
                </div>
                <div>
                    <span class="parents-stat-label">Parents enregistrés</span>
                    <strong class="parents-stat-value">{{ $parents->total() }}</strong>
                </div>
            </div>

            <div class="parents-stat-card">
                <div class="parents-stat-icon gold">
                    <i class="bi bi-person-check-fill"></i>
                </div>
                <div>
                    <span class="parents-stat-label">Fiches affichées</span>
                    <strong class="parents-stat-value">{{ $parents->count() }}</strong>
                </div>
            </div>

            <div class="parents-stat-card">
                <div class="parents-stat-icon green">
                    <i class="bi bi-telephone-fill"></i>
                </div>
                <div>
                    <span class="parents-stat-label">Contacts disponibles</span>
                    <strong class="parents-stat-value" id="parentsContactsCount">
                        {{ $parents->filter(fn($parent) => !empty($parent->telephone) || !empty($parent->email))->count() }}
                    </strong>
                </div>
            </div>
        </div>

        {{-- BARRE DE RECHERCHE --}}
        <div class="parents-directory-header">
            <div class="parents-directory-title">
                <div class="parents-directory-icon">
                    <i class="bi bi-card-list"></i>
                </div>

                <div>
                    <h5>Annuaire des parents</h5>
                    <p>
                        {{ $parents->total() }} parent(s) dans l'établissement
                    </p>
                </div>
            </div>

            <div class="parents-search">
                <i class="bi bi-search"></i>
                <input type="search" id="rechercheParent" placeholder="Nom, téléphone, e-mail, profession..."
                    autocomplete="off">
                <button type="button" id="effacerRecherche" title="Effacer la recherche" aria-label="Effacer">
                    <i class="bi bi-x-lg"></i>
                </button>
            </div>
        </div>

        {{-- ANNUAIRE --}}
        <div class="parents-list" id="listeParents">

            @forelse ($parents as $parent)
                @php
                    $nomComplet = trim(($parent->nom ?? '') . ' ' . ($parent->prenom ?? ''));

                    $telephoneWhatsApp = preg_replace('/\D+/', '', (string) $parent->telephone);

                    if (str_starts_with($telephoneWhatsApp, '00')) {
                        $telephoneWhatsApp = substr($telephoneWhatsApp, 2);
                    } elseif (str_starts_with($telephoneWhatsApp, '0')) {
                        $telephoneWhatsApp = '261' . substr($telephoneWhatsApp, 1);
                    }

                    $messageWhatsApp =
                        'Bonjour ' .
                        ($parent->prenom ?? '') .
                        ' ' .
                        ($parent->nom ?? '') .
                        ', nous vous contactons concernant la scolarité de votre enfant.';

                    $lienWhatsApp = $telephoneWhatsApp
                        ? 'https://wa.me/' . $telephoneWhatsApp . '?text=' . rawurlencode($messageWhatsApp)
                        : null;

                    $messageEmail =
                        'Bonjour ' .
                        ($parent->prenom ?? '') .
                        ' ' .
                        ($parent->nom ?? '') .
                        ",\n\n" .
                        "Nous vous contactons concernant la scolarité de votre enfant.\n\n" .
                        "Cordialement,\nAdministration de l'établissement.";

                    $lienEmail = $parent->email
                        ? 'mailto:' .
                            $parent->email .
                            '?subject=' .
                            rawurlencode('Communication de l’établissement') .
                            '&body=' .
                            rawurlencode($messageEmail)
                        : null;

                    $initiales =
                        strtoupper(mb_substr($parent->prenom ?? '', 0, 1)) .
                        strtoupper(mb_substr($parent->nom ?? '', 0, 1));
                @endphp

                <article class="parents-card"
                    data-search="{{ mb_strtolower($nomComplet . ' ' . $parent->telephone . ' ' . $parent->email . ' ' . $parent->profession, 'UTF-8') }}">

                    {{-- IDENTITÉ --}}
                    <div class="parents-card-main">

                        <div class="parents-avatar">
                            {{ $initiales ?: 'P' }}
                        </div>

                        <div class="parents-identity">
                            <div class="parents-name-line">
                                <h6 class="parents-name">{{ $nomComplet ?: 'Parent sans nom' }}</h6>
                                <span class="parents-reference">#{{ $parent->id }}</span>
                            </div>

                            <div class="parents-contact-list">

                                <div class="parents-contact">
                                    <i class="bi bi-telephone-fill"></i>
                                    <span>{{ $parent->telephone ?: 'Téléphone non renseigné' }}</span>
                                </div>

                                <div class="parents-contact">
                                    <i class="bi bi-envelope-fill"></i>
                                    <span>{{ $parent->email ?: 'E-mail non renseigné' }}</span>
                                </div>

                                @if ($parent->profession)
                                    <div class="parents-contact">
                                        <i class="bi bi-briefcase-fill"></i>
                                        <span>{{ $parent->profession }}</span>
                                    </div>
                                @endif

                            </div>

                            {{-- CONTACT DIRECT --}}
                            <div class="parents-contact-actions">

                                @if ($lienWhatsApp)
                                    <a href="{{ $lienWhatsApp }}" target="_blank" rel="noopener noreferrer"
                                        class="parents-contact-btn whatsapp">
                                        <i class="bi bi-whatsapp"></i>
                                        WhatsApp
                                    </a>
                                @else
                                    <span class="parents-contact-btn unavailable">
                                        <i class="bi bi-whatsapp"></i>
                                        WhatsApp indisponible
                                    </span>
                                @endif

                                @if ($lienEmail)
                                    <a href="{{ $lienEmail }}" class="parents-contact-btn email">
                                        <i class="bi bi-envelope-fill"></i>
                                        E-mail
                                    </a>
                                @else
                                    <span class="parents-contact-btn unavailable">
                                        <i class="bi bi-envelope"></i>
                                        E-mail indisponible
                                    </span>
                                @endif

                            </div>
                        </div>
                    </div>

                    {{-- CÔTÉ DROIT --}}
                    <div class="parents-card-side">

                        <div class="parents-children">
                            <div class="parents-children-icon">
                                <i class="bi bi-backpack-fill"></i>
                            </div>

                            <div>
                                <strong>{{ $parent->eleves_count ?? 0 }}</strong>
                                <span>Enfant(s)</span>
                            </div>
                        </div>

                        @if ($afficherActions)
                            <div class="parents-actions">

                                @if ($peutVoirMessagerie)
                                    <a href="{{ route('admin.messagerie.parent', $parent) }}"
                                        class="parents-action-btn discussion" title="Voir la discussion avec ce parent"
                                        aria-label="Discussions">
                                        <i class="bi bi-chat-dots-fill"></i>
                                    </a>
                                @endif

                                @if ($peutVoir)
                                    <a href="{{ route('parents.show', $parent) }}" class="parents-action-btn view"
                                        title="Consulter la fiche">
                                        <i class="bi bi-eye"></i>
                                    </a>
                                @endif

                                @if ($peutModifier)
                                    <a href="{{ route('parents.edit', $parent) }}" class="parents-action-btn edit"
                                        title="Modifier la fiche">
                                        <i class="bi bi-pencil-square"></i>
                                    </a>
                                @endif

                                @if ($peutSupprimer)
                                    <form action="{{ route('parents.destroy', $parent) }}" method="POST"
                                        onsubmit="return confirm('Voulez-vous vraiment supprimer cette fiche parent ?');">
                                        @csrf
                                        @method('DELETE')

                                        <button type="submit" class="parents-action-btn delete"
                                            title="Supprimer la fiche">
                                            <i class="bi bi-trash3"></i>
                                        </button>
                                    </form>
                                @endif

                            </div>
                        @endif
                    </div>
                </article>

            @empty

                <div class="parents-empty">
                    <div class="parents-empty-icon">
                        <i class="bi bi-people"></i>
                    </div>

                    <h5>Aucun parent enregistré</h5>
                    <p>Commencez par ajouter la première fiche parent à l'annuaire.</p>

                    @if ($peutCreer)
                        <a href="{{ route('parents.create') }}" class="parents-add-btn">
                            <i class="bi bi-person-plus-fill"></i>
                            Ajouter un parent
                        </a>
                    @endif
                </div>
            @endforelse

            {{-- AUCUN RÉSULTAT --}}
            <div id="aucunResultat" class="parents-empty" style="display:none;">
                <div class="parents-empty-icon">
                    <i class="bi bi-search"></i>
                </div>

                <h5>Aucun résultat trouvé</h5>
                <p>Aucun parent ne correspond à votre recherche.</p>
            </div>

        </div>

        {{-- PAGINATION --}}
        @if ($parents->hasPages())
            <div class="parents-pagination">
                {{ $parents->links() }}
            </div>
        @endif

        <div class="parents-footer">
            <span>
                <i class="bi bi-info-circle me-1"></i>
                Annuaire des parents et responsables légaux
            </span>
            <span>{{ $parents->total() }} fiche(s) enregistrée(s)</span>
        </div>

    </div>

    <style>
        /* =====================================================
                           PARENTS - DESIGN PREMIUM EDUMANAGE
                        ===================================================== */


        /* =========================================
           BANDEAU PREMIUM - GESTION DES PARENTS
        ========================================= */

        .parents-page .parents-hero {
            position: relative;
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 24px;
            padding: 30px 34px;
            margin-bottom: 28px;
            overflow: hidden;
            border-radius: 22px;
            color: #fff;
            background: linear-gradient(120deg, #0b1933 0%, #142d52 60%, #1d416d 100%);
            box-shadow: 0 12px 30px rgba(8, 25, 51, .18);
        }

        .parents-page .parents-hero::before {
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

        .parents-page .parents-hero-content {
            position: relative;
            z-index: 1;
            display: flex;
            align-items: center;
            gap: 20px;
        }

        .parents-page .parents-hero-icon {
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

        .parents-page .parents-hero-eyebrow {
            display: flex;
            align-items: center;
            gap: 9px;
            margin-bottom: 7px;
            color: #f2cc70;
            font-size: 10px;
            font-weight: 800;
            letter-spacing: 1.8px;
        }

        .parents-page .parents-hero-eyebrow span {
            width: 7px;
            height: 7px;
            border-radius: 50%;
            background: #ffc928;
            box-shadow: 0 0 10px rgba(255, 201, 40, .7);
        }

        .parents-page .parents-hero h1 {
            margin: 0;
            color: #fff;
            font-size: clamp(23px, 3vw, 30px);
            font-weight: 800;
            letter-spacing: -.6px;
        }

        .parents-page .parents-hero p {
            margin: 7px 0 0;
            color: rgba(255, 255, 255, .75);
            font-size: 13px;
        }

        .parents-page .parents-hero-btn {
            position: relative;
            z-index: 1;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 9px;
            padding: 13px 19px;
            border: 0;
            border-radius: 12px;
            color: #17243b;
            background: linear-gradient(135deg, #ffdc78, #ffc928);
            font-size: 13px;
            font-weight: 800;
            text-decoration: none;
            white-space: nowrap;
            box-shadow: 0 5px 14px rgba(0, 0, 0, .15);
            transition: transform .2s ease, box-shadow .2s ease;
        }

        .parents-page .parents-hero-btn:hover {
            color: #17243b;
            transform: translateY(-2px);
            box-shadow: 0 9px 20px rgba(0, 0, 0, .22);
        }

        /* Thème sombre */
        html[data-app-theme="dark"] .parents-page .parents-hero {
            background: linear-gradient(120deg, #080f1e, #101f38 65%, #172d4c);
            border: 1px solid rgba(255, 255, 255, .08);
        }

        /* Thème ultra professionnel */
        html[data-app-theme="ultra-pro"] .parents-page .parents-hero {
            background: linear-gradient(120deg, #071426, #102b4b 65%, #17436c);
        }

        /* Thème émeraude */
        html[data-app-theme="emerald"] .parents-page .parents-hero {
            background: linear-gradient(120deg, #063b35, #075b50 65%, #087466);
        }

        /* Thème crème prestige */
        html[data-app-theme="warm"] .parents-page .parents-hero {
            background: linear-gradient(120deg, #46351f, #69502e 65%, #82643b);
        }

        /* Responsive */
        @media (max-width: 650px) {
            .parents-page .parents-hero {
                align-items: flex-start;
                flex-direction: column;
                padding: 24px 21px;
            }

            .parents-page .parents-hero-content {
                align-items: flex-start;
                gap: 14px;
            }

            .parents-page .parents-hero-icon {
                width: 52px;
                height: 52px;
                flex-basis: 52px;
                border-radius: 15px;
                font-size: 23px;
            }

            .parents-page .parents-hero-btn {
                width: 100%;
            }
        }

        .parents-page {
            --pa-navy: #0b1933;
            --pa-blue: #123f9d;
            --pa-gold: #ffc928;
            --pa-text: #1e293b;
            --pa-muted: #64748b;
            --pa-border: #e2e8f0;
            --pa-card: #ffffff;
            --pa-soft: #f8fafc;

            color: var(--pa-text);
        }

        /* EN-TÊTE */

        .parents-heading {
            display: flex;
            align-items: center;
            justify-content: space-between;
            flex-wrap: wrap;
            gap: 18px;
            margin-bottom: 25px;
        }

        .parents-breadcrumb {
            display: flex;
            align-items: center;
            flex-wrap: wrap;
            gap: 9px;
            margin-bottom: 9px;
            color: var(--pa-blue);
            font-size: 12px;
            font-weight: 750;
        }

        .parents-breadcrumb i:first-child {
            font-size: 15px;
        }

        .parents-breadcrumb .bi-chevron-right {
            font-size: 9px;
            opacity: .55;
        }

        .parents-title {
            margin: 0 0 6px;
            color: var(--pa-navy);
            font-size: 24px;
            font-weight: 800;
            letter-spacing: -.5px;
        }

        .parents-subtitle {
            margin: 0;
            color: var(--pa-muted);
            font-size: 13px;
        }

        .parents-add-btn {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 9px;
            padding: 11px 18px;
            border: 1px solid var(--pa-blue);
            border-radius: 9px;
            background: linear-gradient(110deg, #1749a7, #0b1933);
            color: #ffffff;
            font-size: 12px;
            font-weight: 750;
            text-decoration: none;
            transition: .2s ease;
            box-shadow: 0 4px 12px rgba(18, 63, 157, .15);
        }

        .parents-add-btn:hover {
            color: var(--pa-gold);
            transform: translateY(-2px);
            box-shadow: 0 6px 16px rgba(18, 63, 157, .22);
        }

        .parents-alert {
            border-radius: 10px;
            font-size: 13px;
        }

        /* STATISTIQUES */

        .parents-stats {
            display: grid;
            grid-template-columns: repeat(3, minmax(0, 1fr));
            gap: 16px;
            margin-bottom: 24px;
        }

        .parents-stat-card {
            display: flex;
            align-items: center;
            gap: 14px;
            min-width: 0;
            padding: 17px;
            border: 1px solid var(--pa-border);
            border-radius: 11px;
            background: var(--pa-card);
            box-shadow: 0 3px 13px rgba(15, 23, 42, .035);
        }

        .parents-stat-icon {
            width: 43px;
            height: 43px;
            display: flex;
            align-items: center;
            justify-content: center;
            flex-shrink: 0;
            border-radius: 11px;
            font-size: 19px;
        }

        .parents-stat-icon.blue {
            background: rgba(18, 63, 157, .10);
            color: #1749a7;
        }

        .parents-stat-icon.gold {
            background: rgba(255, 201, 40, .18);
            color: #a87900;
        }

        .parents-stat-icon.green {
            background: rgba(16, 185, 129, .12);
            color: #059669;
        }

        .parents-stat-label {
            display: block;
            margin-bottom: 4px;
            color: var(--pa-muted);
            font-size: 10px;
            font-weight: 750;
            text-transform: uppercase;
            letter-spacing: .35px;
        }

        .parents-stat-value {
            display: block;
            color: var(--pa-navy);
            font-size: 22px;
            font-weight: 800;
            line-height: 1.2;
        }

        /* BARRE ANNUAIRE */

        .parents-directory-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            flex-wrap: wrap;
            gap: 16px;
            padding: 17px 19px;
            margin-bottom: 17px;
            border: 1px solid var(--pa-border);
            border-radius: 11px;
            background: var(--pa-card);
        }

        .parents-directory-title {
            display: flex;
            align-items: center;
            gap: 12px;
        }

        .parents-directory-icon {
            width: 39px;
            height: 39px;
            display: flex;
            align-items: center;
            justify-content: center;
            border-radius: 10px;
            background: var(--pa-navy);
            color: var(--pa-gold);
            font-size: 17px;
        }

        .parents-directory-title h5 {
            margin: 0 0 4px;
            color: var(--pa-navy);
            font-size: 14px;
            font-weight: 800;
        }

        .parents-directory-title p {
            margin: 0;
            color: var(--pa-muted);
            font-size: 11px;
        }

        .parents-search {
            display: flex;
            align-items: center;
            gap: 10px;
            width: min(100%, 380px);
            min-height: 42px;
            padding: 0 12px;
            border: 1px solid var(--pa-border);
            border-radius: 8px;
            background: var(--pa-soft);
        }

        .parents-search>i {
            color: var(--pa-muted);
            font-size: 14px;
        }

        .parents-search input {
            width: 100%;
            min-width: 0;
            border: 0;
            outline: none;
            background: transparent;
            color: var(--pa-text);
            font-size: 12px;
        }

        .parents-search input::placeholder {
            color: var(--pa-muted);
            opacity: 1;
        }

        .parents-search button {
            display: none;
            border: 0;
            background: transparent;
            color: var(--pa-muted);
            cursor: pointer;
            font-size: 12px;
        }

        .parents-search.has-value button {
            display: inline-flex;
        }

        /* CARTES PARENTS */

        .parents-list {
            display: grid;
            grid-template-columns: repeat(2, minmax(0, 1fr));
            gap: 17px;
        }

        .parents-card {
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 15px;
            min-width: 0;
            padding: 19px;
            border: 1px solid var(--pa-border);
            border-radius: 12px;
            background: var(--pa-card);
            box-shadow: 0 3px 13px rgba(15, 23, 42, .035);
            transition: border-color .2s ease, transform .2s ease, box-shadow .2s ease;
        }

        .parents-card:hover {
            border-color: #8aa9e0;
            transform: translateY(-2px);
            box-shadow: 0 7px 18px rgba(15, 23, 42, .07);
        }

        .parents-card-main {
            display: flex;
            align-items: flex-start;
            gap: 13px;
            flex: 1;
            min-width: 0;
        }

        .parents-avatar {
            display: flex;
            align-items: center;
            justify-content: center;
            width: 47px;
            height: 47px;
            min-width: 47px;
            border: 1px solid rgba(18, 63, 157, .15);
            border-radius: 12px;
            background: linear-gradient(145deg, #eaf0ff, #dce7ff);
            color: #123f9d;
            font-size: 14px;
            font-weight: 850;
        }

        .parents-identity {
            min-width: 0;
            flex: 1;
        }

        .parents-name-line {
            display: flex;
            align-items: center;
            flex-wrap: wrap;
            gap: 9px;
            margin-bottom: 9px;
        }

        .parents-name {
            margin: 0;
            color: var(--pa-navy);
            font-size: 14px;
            font-weight: 800;
            overflow-wrap: anywhere;
        }

        .parents-reference {
            padding: 3px 7px;
            border-radius: 5px;
            background: var(--pa-soft);
            color: var(--pa-muted);
            font-size: 10px;
            font-weight: 700;
        }

        /* CONTACTS */

        .parents-contact-list {
            display: flex;
            flex-direction: column;
            gap: 6px;
        }

        .parents-contact {
            display: flex;
            align-items: flex-start;
            gap: 8px;
            color: var(--pa-muted);
            font-size: 11px;
            line-height: 1.5;
            min-width: 0;
        }

        .parents-contact i {
            width: 14px;
            flex-shrink: 0;
            margin-top: 2px;
            color: #8b9ab0;
        }

        .parents-contact span {
            min-width: 0;
            overflow-wrap: anywhere;
        }

        /* BOUTONS CONTACT */

        .parents-contact-actions {
            display: flex;
            flex-wrap: wrap;
            gap: 7px;
            margin-top: 12px;
        }

        .parents-contact-btn {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 6px;
            padding: 7px 10px;
            border-radius: 7px;
            font-size: 10px;
            font-weight: 750;
            text-decoration: none;
            transition: .2s ease;
        }

        .parents-contact-btn.whatsapp {
            background: rgba(37, 211, 102, .12);
            color: #16834a;
        }

        .parents-contact-btn.whatsapp:hover {
            background: #16834a;
            color: #ffffff;
        }

        .parents-contact-btn.email {
            background: rgba(47, 128, 237, .12);
            color: #2866b1;
        }

        .parents-contact-btn.email:hover {
            background: #2866b1;
            color: #ffffff;
        }

        .parents-contact-btn.unavailable {
            background: var(--pa-soft);
            color: var(--pa-muted);
            opacity: .8;
        }

        /* ENFANTS ET ACTIONS */

        .parents-card-side {
            display: flex;
            flex-direction: column;
            align-items: flex-end;
            justify-content: space-between;
            align-self: stretch;
            gap: 13px;
            flex-shrink: 0;
        }

        .parents-children {
            display: flex;
            align-items: center;
            gap: 8px;
            padding: 7px 9px;
            border: 1px solid var(--pa-border);
            border-radius: 8px;
            background: var(--pa-soft);
        }

        .parents-children-icon {
            display: flex;
            align-items: center;
            justify-content: center;
            width: 29px;
            height: 29px;
            border-radius: 7px;
            background: rgba(255, 201, 40, .18);
            color: #a87900;
        }

        .parents-children strong {
            display: block;
            color: var(--pa-navy);
            font-size: 13px;
            font-weight: 850;
            line-height: 1.2;
        }

        .parents-children span {
            display: block;
            margin-top: 2px;
            color: var(--pa-muted);
            font-size: 9px;
        }

        .parents-actions {
            display: flex;
            align-items: center;
            gap: 5px;
        }

        .parents-actions form {
            margin: 0;
        }

        .parents-action-btn {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            width: 32px;
            height: 32px;
            border: 1px solid var(--pa-border);
            border-radius: 7px;
            background: var(--pa-soft);
            color: var(--pa-text);
            font-size: 13px;
            text-decoration: none;
            cursor: pointer;
            transition: .2s ease;
        }

        .parents-action-btn.view:hover {
            background: #2563eb;
            border-color: #2563eb;
            color: #ffffff;
        }

        .parents-action-btn.discussion {
            color: #0d9488;
            background: rgba(13, 148, 136, .09);
            border-color: rgba(13, 148, 136, .25);
        }

        .parents-action-btn.discussion:hover {
            background: #0d9488;
            border-color: #0d9488;
            color: #ffffff;
            transform: translateY(-2px);
        }

        .parents-action-btn.edit:hover {
            background: #d49b00;
            border-color: #d49b00;
            color: #ffffff;
        }

        .parents-action-btn.delete {
            color: #dc3545;
        }

        .parents-action-btn.delete:hover {
            background: #dc3545;
            border-color: #dc3545;
            color: #ffffff;
        }

        /* ÉTAT VIDE */

        .parents-empty {
            grid-column: 1 / -1;
            padding: 55px 15px;
            border: 1px dashed var(--pa-border);
            border-radius: 12px;
            background: var(--pa-card);
            text-align: center;
        }

        .parents-empty-icon {
            display: flex;
            align-items: center;
            justify-content: center;
            width: 64px;
            height: 64px;
            margin: 0 auto 15px;
            border-radius: 18px;
            background: var(--pa-soft);
            color: var(--pa-blue);
            font-size: 28px;
        }

        .parents-empty h5 {
            margin-bottom: 7px;
            color: var(--pa-navy);
            font-size: 16px;
            font-weight: 800;
        }

        .parents-empty p {
            margin-bottom: 17px;
            color: var(--pa-muted);
            font-size: 12px;
        }

        /* PAGINATION */

        .parents-pagination {
            display: flex;
            justify-content: center;
            margin-top: 25px;
        }

        .parents-footer {
            display: flex;
            justify-content: space-between;
            flex-wrap: wrap;
            gap: 10px;
            padding-top: 17px;
            margin-top: 23px;
            border-top: 1px solid var(--pa-border);
            color: var(--pa-muted);
            font-size: 10px;
        }

        /* =====================================================
                           MODE SOMBRE
                        ===================================================== */

        html[data-app-theme="dark"] .parents-page {
            --pa-navy: #f1f5f9;
            --pa-blue: #8bb5ff;
            --pa-text: #e2e8f0;
            --pa-muted: #a6b5ca;
            --pa-border: #334155;
            --pa-card: #17243a;
            --pa-soft: #101c30;
        }

        html[data-app-theme="dark"] .parents-title,
        html[data-app-theme="dark"] .parents-stat-value,
        html[data-app-theme="dark"] .parents-directory-title h5,
        html[data-app-theme="dark"] .parents-name,
        html[data-app-theme="dark"] .parents-children strong,
        html[data-app-theme="dark"] .parents-empty h5 {
            color: #f1f5f9;
        }

        html[data-app-theme="dark"] .parents-stat-card,
        html[data-app-theme="dark"] .parents-directory-header,
        html[data-app-theme="dark"] .parents-card,
        html[data-app-theme="dark"] .parents-empty {
            background: #17243a;
            border-color: #334155;
        }

        html[data-app-theme="dark"] .parents-avatar {
            background: #263b5b;
            border-color: #405777;
            color: #bfdbfe;
        }

        html[data-app-theme="dark"] .parents-search {
            background: #101c30;
            border-color: #40516b;
        }

        html[data-app-theme="dark"] .parents-search input {
            color: #f1f5f9;
        }

        html[data-app-theme="dark"] .parents-reference,
        html[data-app-theme="dark"] .parents-children,
        html[data-app-theme="dark"] .parents-action-btn,
        html[data-app-theme="dark"] .parents-contact-btn.unavailable {
            background: #101c30;
            border-color: #334155;
        }

        html[data-app-theme="dark"] .parents-children-icon {
            background: rgba(255, 201, 40, .13);
            color: #f5cc55;
        }

        html[data-app-theme="dark"] .parents-action-btn {
            color: #e2e8f0;
        }

        html[data-app-theme="dark"] .parents-action-btn.delete {
            color: #f87171;
        }

        html[data-app-theme="dark"] .parents-empty-icon {
            background: #263b5b;
            color: #93c5fd;
        }

        html[data-app-theme="dark"] .parents-alert.alert-success {
            background: #12382e;
            color: #a7f3d0;
            border: 1px solid #17634b;
        }

        html[data-app-theme="dark"] .parents-alert.alert-danger {
            background: #421e2a;
            color: #fecaca;
            border: 1px solid #7f293d;
        }

        /* =====================================================
                           ULTRA PRO
                        ===================================================== */

        html[data-app-theme="ultra-pro"] .parents-page {
            --pa-navy: #f5f7fb;
            --pa-blue: #78aaff;
            --pa-text: #e5edf8;
            --pa-muted: #a6b5ca;
            --pa-border: #34445c;
            --pa-card: #152238;
            --pa-soft: #101c30;
        }

        html[data-app-theme="ultra-pro"] .parents-card,
        html[data-app-theme="ultra-pro"] .parents-stat-card,
        html[data-app-theme="ultra-pro"] .parents-directory-header,
        html[data-app-theme="ultra-pro"] .parents-empty {
            background: #152238;
            border-color: #34445c;
        }

        html[data-app-theme="ultra-pro"] .parents-avatar {
            background: #263b5b;
            color: #bfdbfe;
        }

        html[data-app-theme="ultra-pro"] .parents-search,
        html[data-app-theme="ultra-pro"] .parents-children,
        html[data-app-theme="ultra-pro"] .parents-action-btn {
            background: #101c30;
            border-color: #34445c;
            color: #e5edf8;
        }

        /* =====================================================
                           ÉMERAUDE
                        ===================================================== */

        html[data-app-theme="emerald"] .parents-page {
            --pa-navy: #073b32;
            --pa-blue: #087f5b;
        }

        html[data-app-theme="emerald"] .parents-directory-icon {
            background: #073b32;
        }

        html[data-app-theme="emerald"] .parents-add-btn {
            background: linear-gradient(110deg, #087f5b, #064e3b);
            border-color: #087f5b;
        }

        html[data-app-theme="emerald"] .parents-card:hover {
            border-color: #087f5b;
        }

        /* =====================================================
                           CRÈME PRESTIGE
                        ===================================================== */

        html[data-app-theme="warm"] .parents-page {
            --pa-navy: #49351f;
            --pa-blue: #93651f;
            --pa-gold: #d6ad57;
            --pa-text: #493c2d;
            --pa-muted: #88765e;
            --pa-border: #e8dcc5;
            --pa-card: #fffdf8;
            --pa-soft: #f8f0df;
        }

        html[data-app-theme="warm"] .parents-directory-icon,
        html[data-app-theme="warm"] .parents-card-header {
            background: #49351f;
        }

        html[data-app-theme="warm"] .parents-add-btn {
            background: linear-gradient(110deg, #93651f, #63461d);
            border-color: #93651f;
        }

        html[data-app-theme="warm"] .parents-avatar {
            background: #f2e7d0;
            color: #79521d;
        }

        /* RESPONSIVE */

        @media (max-width: 1100px) {
            .parents-list {
                grid-template-columns: 1fr;
            }
        }

        @media (max-width: 768px) {
            .parents-stats {
                grid-template-columns: repeat(2, minmax(0, 1fr));
            }

            .parents-heading {
                align-items: flex-start;
            }

            .parents-add-btn {
                width: 100%;
            }
        }

        @media (max-width: 576px) {
            .parents-title {
                font-size: 21px;
            }

            .parents-stats {
                grid-template-columns: 1fr;
                gap: 10px;
            }

            .parents-stat-card {
                padding: 13px;
            }

            .parents-directory-header {
                align-items: stretch;
            }

            .parents-search {
                width: 100%;
            }

            .parents-card {
                align-items: flex-start;
                gap: 9px;
                padding: 14px;
            }

            .parents-card-main {
                gap: 9px;
            }

            .parents-avatar {
                width: 39px;
                height: 39px;
                min-width: 39px;
                font-size: 12px;
            }

            .parents-name {
                font-size: 12px;
            }

            .parents-contact {
                font-size: 10px;
            }

            .parents-contact-btn {
                padding: 6px 8px;
                font-size: 9px;
            }

            .parents-card-side {
                gap: 10px;
            }

            .parents-children {
                flex-direction: column;
                gap: 4px;
                padding: 6px;
            }

            .parents-children-icon {
                width: 25px;
                height: 25px;
            }

            .parents-children>div:last-child {
                text-align: center;
            }

            .parents-actions {
                flex-wrap: wrap;
                justify-content: flex-end;
            }

            .parents-action-btn {
                width: 29px;
                height: 29px;
            }

            .parents-footer {
                flex-direction: column;
            }
        }
    </style>

    <script>
        document.addEventListener('DOMContentLoaded', function() {
            const recherche = document.getElementById('rechercheParent');
            const liste = document.getElementById('listeParents');
            const aucunResultat = document.getElementById('aucunResultat');
            const boutonEffacer = document.getElementById('effacerRecherche');
            const zoneRecherche = document.querySelector('.parents-search');

            if (!recherche || !liste) return;

            function filtrerParents() {
                const terme = recherche.value.toLocaleLowerCase('fr').trim();
                const fiches = liste.querySelectorAll('.parents-card');

                let resultats = 0;

                fiches.forEach(function(fiche) {
                    const texte = fiche.dataset.search || '';
                    const correspond = texte.includes(terme);

                    fiche.style.display = correspond ? '' : 'none';

                    if (correspond) resultats++;
                });

                if (aucunResultat) {
                    aucunResultat.style.display =
                        resultats === 0 && fiches.length > 0 ? '' : 'none';
                }

                if (zoneRecherche) {
                    zoneRecherche.classList.toggle('has-value', recherche.value.length > 0);
                }
            }

            recherche.addEventListener('input', filtrerParents);

            if (boutonEffacer) {
                boutonEffacer.addEventListener('click', function() {
                    recherche.value = '';
                    filtrerParents();
                    recherche.focus();
                });
            }
        });
    </script>
@endsection
