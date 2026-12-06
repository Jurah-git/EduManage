@extends('layouts.app')

@section('content')
    <div class="container-fluid py-4 admin-messages">

        {{-- EN-TÊTE --}}
        <div class="admin-msg-header mb-4">
            <div class="d-flex justify-content-between align-items-center flex-wrap gap-3 position-relative">

                <div>
                    <div class="admin-msg-eyebrow">
                        <i class="bi bi-chat-square-dots me-2"></i>
                        ESPACE ADMINISTRATION
                    </div>

                    <h2 class="fw-bold mb-2">
                        <i class="bi bi-envelope-paper-fill me-2"></i>
                        Messages des parents
                    </h2>

                    <p class="mb-0">
                        Consultez les conversations et répondez aux familles de l'établissement.
                    </p>
                </div>

                <div class="admin-msg-total">
                    <div class="admin-msg-total-icon">
                        <i class="bi bi-chat-left-text-fill"></i>
                    </div>

                    <div>
                        <strong>{{ $conversations->total() }}</strong>
                        <span>Conversation(s)</span>
                    </div>
                </div>

            </div>
        </div>

        {{-- CENTRE DE COMMUNICATION --}}
        <div class="admin-msg-welcome mb-4">
            <div class="d-flex align-items-center gap-3">

                <div class="admin-msg-welcome-icon">
                    <i class="bi bi-headset"></i>
                </div>

                <div>
                    <h5 class="fw-bold mb-1">Centre de communication</h5>
                    <p class="mb-0">
                        Gérez les demandes, accompagnez les familles et assurez le suivi des échanges.
                    </p>
                </div>

            </div>
        </div>

        {{-- LISTE DES CONVERSATIONS --}}
        <div class="card admin-msg-list-card">

            <div class="admin-msg-list-header">
                <div class="d-flex align-items-center gap-3">

                    <div class="admin-msg-list-icon">
                        <i class="bi bi-inboxes-fill"></i>
                    </div>

                    <div>
                        <h5 class="fw-bold mb-1">Liste des conversations</h5>
                        <p class="mb-0">Historique des échanges avec les parents</p>
                    </div>

                </div>

                <span class="admin-msg-list-count">
                    {{ $conversations->total() }} résultat(s)
                </span>
            </div>

            <div class="card-body p-0">

                @forelse($conversations as $conversation)
                    @php
                        $parent = $conversation->parent;

                        $nomParent = trim(($parent?->prenom ?? '') . ' ' . ($parent?->nom ?? ''));

                        if (!$nomParent) {
                            $nomParent = $parent?->user?->name ?? 'Parent';
                        }

                        $dernierMessage = $conversation->dernierMessage;

                        $initiales = collect(explode(' ', $nomParent))
                            ->filter()
                            ->take(2)
                            ->map(fn($mot) => mb_strtoupper(mb_substr($mot, 0, 1)))
                            ->implode('');
                    @endphp

                    <a href="{{ route('admin.messagerie.show', $conversation->id) }}"
                        class="admin-conversation-link text-decoration-none">

                        <div class="conversation-card">

                            {{-- AVATAR --}}
                            <div class="avatar-parent">
                                {{ $initiales ?: 'P' }}
                            </div>

                            {{-- INFORMATIONS --}}
                            <div class="conversation-info">

                                <div class="conversation-top-line">

                                    <h6 class="conversation-name mb-1">
                                        {{ $nomParent }}
                                    </h6>

                                    <small class="conversation-date">
                                        <i class="bi bi-clock me-1"></i>
                                        {{ $conversation->last_message_at?->format('d/m/Y H:i') ?? $conversation->created_at->format('d/m/Y') }}
                                    </small>

                                </div>

                                <p class="conversation-preview mb-0">
                                    @if ($dernierMessage)
                                        {{ $dernierMessage->contenu }}
                                    @else
                                        <span class="fst-italic">Aucun message pour le moment.</span>
                                    @endif
                                </p>

                            </div>

                            {{-- STATUT --}}
                            <div class="conversation-status">

                                @if ($conversation->messages_non_lus > 0)
                                    <span class="conversation-unread">
                                        <i class="bi bi-envelope-fill me-1"></i>
                                        {{ $conversation->messages_non_lus }} non lu(s)
                                    </span>
                                @else
                                    <span class="conversation-read">
                                        <i class="bi bi-check2-all me-1"></i>
                                        Lu
                                    </span>
                                @endif

                                <div class="conversation-arrow">
                                    <i class="bi bi-chevron-right"></i>
                                </div>

                            </div>

                        </div>

                    </a>

                @empty

                    {{-- AUCUNE CONVERSATION --}}
                    <div class="admin-msg-empty">

                        <div class="admin-msg-empty-icon">
                            <i class="bi bi-inbox"></i>
                        </div>

                        <h5 class="fw-bold mt-3">Aucune conversation</h5>

                        <p class="mb-0">
                            Les messages envoyés par les parents apparaîtront ici.
                        </p>

                    </div>
                @endforelse

            </div>

            {{-- PAGINATION --}}
            @if ($conversations->hasPages())
                <div class="admin-msg-pagination">
                    {{ $conversations->links() }}
                </div>
            @endif

        </div>

    </div>

    <style>
        /* ==========================================
       ADMIN MESSAGERIE
    ========================================== */

        .admin-messages {
            --admin-msg-primary: #0b1933;
            --admin-msg-blue: #2563eb;
            --admin-msg-gold: #ffc928;
            --admin-msg-border: #e5eaf2;
            --admin-msg-muted: #718096;
            --admin-msg-card: #ffffff;
            --admin-msg-soft: #f7f9fc;

            color: #26344b;
        }

        /* ==========================================
       BANDEAU PRINCIPAL
    ========================================== */

        .admin-msg-header {
            position: relative;
            overflow: hidden;
            padding: 30px 32px;
            border-radius: 20px;
            color: white;
            background: linear-gradient(120deg, #0b1933 0%, #173b78 65%, #2563eb 100%);
            box-shadow: 0 12px 30px rgba(11, 25, 51, .15);
        }

        .admin-msg-header::after {
            content: "";
            position: absolute;
            width: 250px;
            height: 250px;
            border: 35px solid rgba(255, 255, 255, .055);
            border-radius: 50%;
            right: -70px;
            top: -125px;
            pointer-events: none;
        }

        .admin-msg-header>div {
            z-index: 1;
        }

        .admin-msg-eyebrow {
            color: #f2cc70;
            font-size: .72rem;
            font-weight: 800;
            letter-spacing: 1.5px;
            margin-bottom: 10px;
        }

        .admin-msg-header h2 {
            color: #fff;
            font-size: 1.65rem;
        }

        .admin-msg-header p {
            color: rgba(255, 255, 255, .76);
        }

        .admin-msg-total {
            display: flex;
            align-items: center;
            gap: 13px;
            padding: 13px 18px;
            min-width: 180px;
            border: 1px solid rgba(255, 255, 255, .2);
            border-radius: 14px;
            background: rgba(255, 255, 255, .10);
            backdrop-filter: blur(5px);
        }

        .admin-msg-total-icon {
            width: 42px;
            height: 42px;
            display: flex;
            align-items: center;
            justify-content: center;
            border-radius: 12px;
            color: #172c50;
            background: #f2cc70;
            font-size: 1.2rem;
        }

        .admin-msg-total strong,
        .admin-msg-total span {
            display: block;
        }

        .admin-msg-total strong {
            color: white;
            font-size: 1.3rem;
            line-height: 1.2;
        }

        .admin-msg-total span {
            color: rgba(255, 255, 255, .75);
            font-size: .75rem;
        }

        /* ==========================================
       CENTRE DE COMMUNICATION
    ========================================== */

        .admin-msg-welcome {
            padding: 21px 24px;
            border: 1px solid #dce7f7;
            border-radius: 16px;
            background: linear-gradient(120deg, #f4f8ff, #ffffff);
            box-shadow: 0 4px 16px rgba(20, 40, 80, .035);
        }

        .admin-msg-welcome-icon {
            width: 52px;
            height: 52px;
            flex-shrink: 0;
            display: flex;
            align-items: center;
            justify-content: center;
            border-radius: 15px;
            color: white;
            background: linear-gradient(135deg, #2563eb, #173b78);
            font-size: 1.4rem;
        }

        .admin-msg-welcome h5 {
            color: #26344b;
            font-size: 1rem;
        }

        .admin-msg-welcome p {
            color: #718096;
            font-size: .85rem;
        }

        /* ==========================================
       CARTE DES CONVERSATIONS
    ========================================== */

        .admin-msg-list-card {
            overflow: hidden;
            border: 1px solid var(--admin-msg-border);
            border-radius: 18px;
            background: var(--admin-msg-card);
            box-shadow: 0 7px 24px rgba(20, 40, 80, .05);
        }

        .admin-msg-list-header {
            display: flex;
            align-items: center;
            justify-content: space-between;
            flex-wrap: wrap;
            gap: 15px;
            padding: 20px 24px;
            border-bottom: 1px solid var(--admin-msg-border);
            background: var(--admin-msg-soft);
        }

        .admin-msg-list-icon {
            width: 42px;
            height: 42px;
            display: flex;
            align-items: center;
            justify-content: center;
            border-radius: 12px;
            color: white;
            background: linear-gradient(135deg, #2563eb, #173b78);
            font-size: 1.15rem;
        }

        .admin-msg-list-header h5 {
            color: #26344b;
            font-size: 1rem;
        }

        .admin-msg-list-header p {
            color: var(--admin-msg-muted);
            font-size: .8rem;
        }

        .admin-msg-list-count {
            padding: 7px 12px;
            border-radius: 20px;
            background: #e8efff;
            color: #2453a5;
            font-size: .76rem;
            font-weight: 700;
        }

        /* ==========================================
       CONVERSATION
    ========================================== */

        .admin-conversation-link {
            display: block;
            color: inherit;
        }

        .conversation-card {
            display: flex;
            align-items: center;
            gap: 15px;
            padding: 19px 24px;
            border-bottom: 1px solid var(--admin-msg-border);
            transition: background .2s ease, padding .2s ease;
        }

        .admin-conversation-link:last-child .conversation-card {
            border-bottom: 0;
        }

        .admin-conversation-link:hover .conversation-card {
            background: #f1f5fb;
            padding-left: 29px;
        }

        /* AVATAR */

        .avatar-parent {
            width: 49px;
            height: 49px;
            flex-shrink: 0;
            display: flex;
            align-items: center;
            justify-content: center;
            border-radius: 15px;
            color: #ffc928;
            background: linear-gradient(135deg, #0b1933, #173b78);
            font-size: 1rem;
            font-weight: 800;
            box-shadow: 0 4px 10px rgba(11, 25, 51, .12);
        }

        /* INFORMATIONS */

        .conversation-info {
            flex: 1;
            min-width: 0;
        }

        .conversation-top-line {
            display: flex;
            align-items: center;
            justify-content: space-between;
            flex-wrap: wrap;
            gap: 5px 15px;
        }

        .conversation-name {
            color: #26344b;
            font-size: .94rem;
            font-weight: 750;
        }

        .conversation-date {
            color: #8995a7;
            font-size: .73rem;
            white-space: nowrap;
        }

        .conversation-preview {
            max-width: 100%;
            overflow: hidden;
            color: #718096;
            font-size: .83rem;
            text-overflow: ellipsis;
            white-space: nowrap;
        }

        /* STATUT */

        .conversation-status {
            display: flex;
            flex-direction: column;
            align-items: flex-end;
            gap: 9px;
            flex-shrink: 0;
        }

        .conversation-unread,
        .conversation-read {
            display: inline-flex;
            align-items: center;
            padding: 6px 10px;
            border-radius: 20px;
            font-size: .7rem;
            font-weight: 700;
            white-space: nowrap;
        }

        .conversation-unread {
            color: #fff;
            background: #dc3545;
        }

        .conversation-read {
            color: #16834d;
            background: #e7f7ed;
        }

        .conversation-arrow {
            color: #9aa6b6;
            font-size: .9rem;
            transition: transform .2s ease;
        }

        .admin-conversation-link:hover .conversation-arrow {
            color: #2563eb;
            transform: translateX(4px);
        }

        /* ==========================================
       ÉTAT VIDE
    ========================================== */

        .admin-msg-empty {
            padding: 55px 20px;
            text-align: center;
        }

        .admin-msg-empty-icon {
            width: 85px;
            height: 85px;
            display: flex;
            align-items: center;
            justify-content: center;
            margin: 0 auto;
            border-radius: 24px;
            color: #2563eb;
            background: #eaf1ff;
            font-size: 2.6rem;
        }

        .admin-msg-empty h5 {
            color: #26344b;
        }

        .admin-msg-empty p {
            color: #8491a4;
            font-size: .88rem;
        }

        /* ==========================================
       PAGINATION
    ========================================== */

        .admin-msg-pagination {
            padding: 17px 23px;
            border-top: 1px solid var(--admin-msg-border);
            background: var(--admin-msg-soft);
        }

        .admin-msg-pagination nav {
            display: flex;
            justify-content: flex-end;
        }

        .admin-msg-pagination p {
            margin-bottom: 0;
        }

        /* ==========================================
       RESPONSIVE
    ========================================== */

        @media(max-width: 767px) {

            .admin-msg-header {
                padding: 23px 20px;
            }

            .admin-msg-header h2 {
                font-size: 1.35rem;
            }

            .admin-msg-total {
                width: 100%;
            }

            .admin-msg-welcome {
                padding: 17px;
            }

            .admin-msg-list-header {
                padding: 17px;
            }

            .conversation-card {
                gap: 11px;
                padding: 16px 13px;
            }

            .admin-conversation-link:hover .conversation-card {
                padding-left: 13px;
            }

            .avatar-parent {
                width: 42px;
                height: 42px;
                border-radius: 13px;
            }

            .conversation-top-line {
                align-items: flex-start;
                flex-direction: column;
                gap: 3px;
            }

            .conversation-name {
                font-size: .85rem;
            }

            .conversation-date {
                font-size: .68rem;
            }

            .conversation-preview {
                font-size: .76rem;
            }

            .conversation-unread,
            .conversation-read {
                padding: 5px 7px;
                font-size: .64rem;
            }

            .admin-msg-pagination {
                padding: 15px;
                overflow-x: auto;
            }
        }

        @media(max-width: 420px) {

            .conversation-card {
                gap: 8px;
                padding: 14px 10px;
            }

            .avatar-parent {
                width: 37px;
                height: 37px;
                font-size: .85rem;
            }

            .conversation-status {
                gap: 5px;
            }

            .conversation-unread,
            .conversation-read {
                font-size: .59rem;
            }

            .conversation-arrow {
                font-size: .75rem;
            }
        }

        /* ==========================================
       MODE SOMBRE
    ========================================== */

        html[data-app-theme="dark"] .admin-messages {
            color: #e2e8f0;
        }

        html[data-app-theme="dark"] .admin-msg-welcome,
        html[data-app-theme="dark"] .admin-msg-list-card {
            background: #111827;
            border-color: #263449;
        }

        html[data-app-theme="dark"] .admin-msg-welcome h5,
        html[data-app-theme="dark"] .admin-msg-list-header h5,
        html[data-app-theme="dark"] .conversation-name,
        html[data-app-theme="dark"] .admin-msg-empty h5 {
            color: #f1f5f9;
        }

        html[data-app-theme="dark"] .admin-msg-welcome p,
        html[data-app-theme="dark"] .admin-msg-list-header p,
        html[data-app-theme="dark"] .conversation-preview,
        html[data-app-theme="dark"] .conversation-date,
        html[data-app-theme="dark"] .admin-msg-empty p {
            color: #aab8cc;
        }

        html[data-app-theme="dark"] .admin-msg-list-header,
        html[data-app-theme="dark"] .admin-msg-pagination {
            background: #162036;
            border-color: #263449;
        }

        html[data-app-theme="dark"] .conversation-card {
            border-color: #263449;
        }

        html[data-app-theme="dark"] .admin-conversation-link:hover .conversation-card {
            background: #1a2940;
        }

        html[data-app-theme="dark"] .admin-msg-list-count {
            color: #bfdbfe;
            background: #1e3a5f;
        }

        html[data-app-theme="dark"] .conversation-read {
            color: #9de5b8;
            background: #143526;
        }

        html[data-app-theme="dark"] .admin-msg-empty-icon {
            color: #93c5fd;
            background: #1e3a5f;
        }

        /* ==========================================
       ULTRA PRO
    ========================================== */

        html[data-app-theme="ultra-pro"] .admin-msg-header {
            background: linear-gradient(120deg, #071426, #142e52 65%, #24518c);
        }

        html[data-app-theme="ultra-pro"] .admin-msg-list-card {
            border-color: #d9e3f1;
            box-shadow: 0 10px 30px rgba(15, 23, 42, .07);
        }

        html[data-app-theme="ultra-pro"] .admin-msg-welcome {
            border-color: #d9e3f1;
            background: #f1f5fb;
        }

        html[data-app-theme="ultra-pro"] .admin-conversation-link:hover .conversation-card {
            background: #edf3fb;
        }

        /* ==========================================
       ÉMERAUDE
    ========================================== */

        html[data-app-theme="emerald"] .admin-msg-header {
            background: linear-gradient(120deg, #063c35, #087f67);
        }

        html[data-app-theme="emerald"] .admin-msg-eyebrow {
            color: #a7f3d0;
        }

        html[data-app-theme="emerald"] .admin-msg-welcome {
            background: #f0faf5;
            border-color: #cde9da;
        }

        html[data-app-theme="emerald"] .admin-msg-welcome-icon,
        html[data-app-theme="emerald"] .admin-msg-list-icon {
            background: linear-gradient(135deg, #059669, #065f46);
        }

        html[data-app-theme="emerald"] .admin-msg-list-count {
            background: #dcfce7;
            color: #166534;
        }

        html[data-app-theme="emerald"] .admin-conversation-link:hover .conversation-card {
            background: #eaf4ef;
        }

        html[data-app-theme="emerald"] .avatar-parent {
            background: linear-gradient(135deg, #065f46, #087f67);
            color: #d1fae5;
        }

        /* ==========================================
       CRÈME PRESTIGE
    ========================================== */

        html[data-app-theme="warm"] .admin-msg-header {
            background: linear-gradient(120deg, #332719, #69502e);
        }

        html[data-app-theme="warm"] .admin-msg-eyebrow {
            color: #f5d99a;
        }

        html[data-app-theme="warm"] .admin-msg-welcome {
            background: #faf6ee;
            border-color: #e7e0d5;
        }

        html[data-app-theme="warm"] .admin-msg-welcome-icon,
        html[data-app-theme="warm"] .admin-msg-list-icon {
            background: linear-gradient(135deg, #a98243, #705025);
        }

        html[data-app-theme="warm"] .admin-msg-list-count {
            background: #f1e8d7;
            color: #705025;
        }

        html[data-app-theme="warm"] .admin-conversation-link:hover .conversation-card {
            background: #f5efe5;
        }

        html[data-app-theme="warm"] .avatar-parent {
            background: linear-gradient(135deg, #57432b, #80643c);
            color: #f5d99a;
        }
    </style>
@endsection
