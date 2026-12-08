@extends('layouts.app')

@section('content')

    <div class="container-fluid py-4 messagerie-parent">

        {{-- EN-TÊTE --}}
        <div class="messagerie-header mb-4">
            <div class="d-flex justify-content-between align-items-center flex-wrap gap-3 position-relative">
                <div>
                    <div class="messagerie-eyebrow">
                        <i class="bi bi-chat-square-dots me-2"></i>
                        ESPACE PARENT
                    </div>

                    <h2 class="fw-bold mb-2">
                        <i class="bi bi-chat-dots-fill me-2"></i>
                        Contacter l'administration
                    </h2>

                    <p class="mb-0">
                        Échangez directement avec l'administration de l'établissement.
                    </p>
                </div>

                <div class="messagerie-private-badge">
                    <i class="bi bi-shield-lock-fill me-2"></i>
                    Discussion privée
                </div>
            </div>
        </div>

        {{-- CONFIRMATION --}}
        @if (session('success'))
            <div class="alert alert-success alert-dismissible fade show messagerie-alert" role="alert">
                <i class="bi bi-check-circle-fill me-2"></i>
                {{ session('success') }}

                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Fermer"></button>
            </div>
        @endif

        {{-- ERREURS --}}
        @if ($errors->any())
            <div class="alert alert-danger messagerie-alert">
                <div class="fw-bold mb-2">
                    <i class="bi bi-exclamation-triangle-fill me-2"></i>
                    Une opération n'a pas pu être effectuée.
                </div>

                @foreach ($errors->all() as $error)
                    <div>{{ $error }}</div>
                @endforeach
            </div>
        @endif

        {{-- CARTE DE MESSAGERIE --}}
        <div class="chat-card">

            {{-- EN-TÊTE DE CONVERSATION --}}
            <div class="chat-header">
                <div class="chat-avatar">
                    <i class="bi bi-headset"></i>
                </div>

                <div class="flex-grow-1">
                    <h5 class="fw-bold mb-1">
                        Administration EduManage
                    </h5>

                    <div class="chat-subtitle">
                        <span class="chat-online-indicator"></span>
                        Service de communication avec les parents
                    </div>
                </div>

                <div class="chat-header-icon">
                    <i class="bi bi-shield-check"></i>
                </div>
            </div>

            {{-- HISTORIQUE --}}
            <div class="chat-body" id="chatMessages">

                <div class="chat-date-separator">
                    <span>Historique de la conversation</span>
                </div>

                @forelse($messages as $message)
                    @php
                        $estParent = (int) $message->sender_id === (int) auth()->id();
                    @endphp

                    <div class="chat-message-row {{ $estParent ? 'chat-message-right' : 'chat-message-left' }}">

                        @unless ($estParent)
                            <div class="message-avatar message-avatar-admin">
                                <i class="bi bi-headset"></i>
                            </div>
                        @endunless

                        <div class="message {{ $estParent ? 'message-parent' : 'message-admin' }}">

                            {{-- AUTEUR ET MENU --}}
                            <div class="message-toolbar">

                                <div class="message-author">
                                    @if ($estParent)
                                        <i class="bi bi-person-circle"></i>
                                        Vous
                                    @else
                                        <i class="bi bi-building"></i>
                                        Administration
                                    @endif
                                </div>

                                {{-- MENU TROIS POINTS --}}
                                <div class="dropdown message-options">

                                    <button type="button" class="message-options-toggle" data-bs-toggle="dropdown"
                                        data-bs-boundary="viewport" aria-expanded="false" title="Options du message"
                                        aria-label="Options du message">

                                        <i class="bi bi-three-dots-vertical"></i>

                                    </button>

                                    <ul class="dropdown-menu dropdown-menu-end">

                                        {{-- COPIER --}}
                                        <li>
                                            <button type="button" class="dropdown-item js-copy-message"
                                                data-copy="{{ $message->contenu }}">

                                                <i class="bi bi-clipboard"></i>
                                                Copier le message

                                            </button>
                                        </li>

                                        {{-- MODIFIER : SES PROPRES MESSAGES UNIQUEMENT --}}
                                        @if ($estParent)
                                            <li>
                                                <button type="button" class="dropdown-item" data-bs-toggle="modal"
                                                    data-bs-target="#editMessageModal"
                                                    data-message-content="{{ $message->contenu }}"
                                                    data-edit-url="{{ route('parent.messagerie.messages.modifier', $message->id) }}">

                                                    <i class="bi bi-pencil-square"></i>
                                                    Modifier

                                                </button>
                                            </li>
                                        @endif

                                        <li>
                                            <hr class="dropdown-divider">
                                        </li>

                                        {{-- SUPPRIMER POUR MOI --}}
                                        <li>
                                            <form action="{{ route('parent.messagerie.messages.masquer', $message->id) }}"
                                                method="POST"
                                                onsubmit="return confirm('Voulez-vous masquer ce message uniquement dans votre espace ?');">

                                                @csrf

                                                <button type="submit" class="dropdown-item text-warning">
                                                    <i class="bi bi-eye-slash"></i>
                                                    Supprimer pour moi seul
                                                </button>

                                            </form>
                                        </li>

                                        {{-- SUPPRIMER POUR TOUT LE MONDE --}}
                                        @if ($estParent)
                                            <li>
                                                <form
                                                    action="{{ route('parent.messagerie.messages.supprimer', $message->id) }}"
                                                    method="POST"
                                                    onsubmit="return confirm('Attention ! Ce message sera définitivement supprimé pour vous et pour l’administration. Continuer ?');">

                                                    @csrf
                                                    @method('DELETE')

                                                    <button type="submit" class="dropdown-item text-danger">
                                                        <i class="bi bi-trash3"></i>
                                                        Supprimer pour tout le monde
                                                    </button>

                                                </form>
                                            </li>
                                        @endif

                                    </ul>
                                </div>
                            </div>

                            {{-- CONTENU --}}
                            <div class="message-content">{{ $message->contenu }}</div>

                            {{-- DATE ET STATUT --}}
                            <div class="message-meta">
                                <span>
                                    {{ $message->created_at->format('d/m/Y à H:i') }}
                                </span>

                                @if ($estParent)
                                    <span class="message-read-status">
                                        @if ($message->read_at)
                                            <i class="bi bi-check2-all text-info" title="Lu par l'administration"></i>
                                        @else
                                            <i class="bi bi-check2" title="Envoyé, non lu"></i>
                                        @endif
                                    </span>
                                @endif
                            </div>

                        </div>

                        @if ($estParent)
                            <div class="message-avatar message-avatar-parent">
                                <i class="bi bi-person-fill"></i>
                            </div>
                        @endif

                    </div>

                @empty

                    <div class="chat-empty-state">
                        <div class="chat-empty-icon">
                            <i class="bi bi-chat-square-text"></i>
                        </div>

                        <h5 class="fw-bold mt-3">
                            Bienvenue dans votre messagerie
                        </h5>

                        <p class="mb-0">
                            Vous n'avez pas encore de message.
                            <br>
                            Envoyez votre première demande à l'administration.
                        </p>
                    </div>
                @endforelse

            </div>

            {{-- ZONE D'ENVOI : MÊME PRÉSENTATION QUE L'ADMIN --}}
            <div class="chat-footer">

                <div class="reply-title">
                    <i class="bi bi-pencil-square"></i>
                    Votre message
                </div>

                <form action="{{ route('parent.messagerie.envoyer') }}" method="POST">
                    @csrf

                    <div class="reply-wrapper">

                        <textarea id="messageContent" name="contenu" class="form-control reply-input" rows="2" maxlength="3000"
                            placeholder="Écrivez votre message à l'administration..." required>{{ old('contenu') }}</textarea>

                        <button type="submit" class="reply-send" title="Envoyer le message"
                            aria-label="Envoyer le message">

                            <i class="bi bi-send-fill"></i>

                        </button>

                    </div>

                    <div class="reply-info">
                        <span>
                            <i class="bi bi-lock-fill me-1"></i>
                            Votre conversation est privée.
                        </span>

                        <span class="counter" id="messageCounter">0 / 3000</span>
                    </div>

                </form>

            </div>

        </div>

    </div>

    {{-- MODALE DE MODIFICATION --}}
    <div class="modal fade edit-message-modal" id="editMessageModal" tabindex="-1"
        aria-labelledby="editMessageModalLabel" aria-hidden="true">

        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content">

                <div class="modal-header">
                    <h5 class="modal-title" id="editMessageModalLabel">
                        <i class="bi bi-pencil-square me-2"></i>
                        Modifier votre message
                    </h5>

                    <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"
                        aria-label="Fermer"></button>
                </div>

                <form id="editMessageForm" method="POST">
                    @csrf
                    @method('PUT')

                    <div class="modal-body">

                        <label for="editMessageContent" class="form-label fw-semibold">
                            Contenu du message
                        </label>

                        <textarea id="editMessageContent" name="contenu" class="form-control" rows="6" maxlength="3000" required></textarea>

                        <div class="text-end mt-2">
                            <small class="text-muted" id="editMessageCounter">
                                0 / 3000
                            </small>
                        </div>

                    </div>

                    <div class="modal-footer">

                        <button type="button" class="btn btn-light" data-bs-dismiss="modal">
                            Annuler
                        </button>

                        <button type="submit" class="btn btn-save-message">
                            <i class="bi bi-check-lg me-1"></i>
                            Enregistrer
                        </button>

                    </div>
                </form>

            </div>
        </div>
    </div>

    <style>
        /* ==========================================
           MESSAGERIE PARENT
        ========================================== */

        .messagerie-parent {
            --msg-primary: #0b1933;
            --msg-blue: #2563eb;
            --msg-gold: #d69e20;
            --msg-border: #e4eaf2;
            --msg-muted: #718096;
            color: #26344b;
        }

        /* EN-TÊTE */

        .messagerie-parent .messagerie-header {
            position: relative;
            overflow: hidden;
            padding: 30px 32px;
            border-radius: 20px;
            color: white;
            background: linear-gradient(120deg, #0b1933 0%, #172c50 65%, #2563a5 100%);
            box-shadow: 0 12px 30px rgba(11, 25, 51, .14);
        }

        .messagerie-parent .messagerie-header::after {
            content: "";
            position: absolute;
            width: 240px;
            height: 240px;
            border: 35px solid rgba(255, 255, 255, .055);
            border-radius: 50%;
            right: -65px;
            top: -120px;
            pointer-events: none;
        }

        .messagerie-parent .messagerie-eyebrow {
            color: #f2cc70;
            font-size: .72rem;
            font-weight: 800;
            letter-spacing: 1.5px;
            margin-bottom: 10px;
        }

        .messagerie-parent .messagerie-header h2 {
            color: white;
            font-size: 1.65rem;
        }

        .messagerie-parent .messagerie-header p {
            color: rgba(255, 255, 255, .76);
        }

        .messagerie-parent .messagerie-private-badge {
            padding: 11px 17px;
            border: 1px solid rgba(255, 255, 255, .25);
            border-radius: 30px;
            color: #fff;
            background: rgba(255, 255, 255, .10);
            font-size: .85rem;
            font-weight: 600;
            backdrop-filter: blur(5px);
        }

        .messagerie-parent .messagerie-private-badge i {
            color: #f2cc70;
        }

        .messagerie-parent .messagerie-alert {
            border: none;
            border-radius: 13px;
            box-shadow: 0 4px 15px rgba(0, 0, 0, .04);
        }

        /* CARTE PRINCIPALE */

        .messagerie-parent .chat-card {
            display: flex;
            flex-direction: column;
            height: calc(100vh - 230px);
            min-height: 520px;
            border: 1px solid var(--msg-border);
            border-radius: 20px;
            overflow: hidden;
            background: #fff;
            box-shadow: 0 12px 35px rgba(15, 23, 42, .07);
        }

        /* EN-TÊTE CONVERSATION */

        .messagerie-parent .chat-header {
            display: flex;
            align-items: center;
            gap: 15px;
            padding: 22px 25px;
            color: #fff;
            background: linear-gradient(120deg, #0b1933, #1b365e);
            border-bottom: 3px solid var(--msg-gold);
            flex-shrink: 0;
        }

        .messagerie-parent .chat-avatar {
            width: 55px;
            height: 55px;
            min-width: 55px;
            display: flex;
            align-items: center;
            justify-content: center;
            border-radius: 17px;
            background: linear-gradient(135deg, #f5d47d, #d69e20);
            color: #17243b;
            font-size: 25px;
            box-shadow: 0 5px 15px rgba(0, 0, 0, .15);
        }

        .messagerie-parent .chat-header h5 {
            color: white;
            font-size: 1.05rem;
        }

        .messagerie-parent .chat-subtitle {
            color: rgba(255, 255, 255, .7);
            font-size: .8rem;
        }

        .messagerie-parent .chat-online-indicator {
            display: inline-block;
            width: 8px;
            height: 8px;
            margin-right: 5px;
            border-radius: 50%;
            background: #4ade80;
        }

        .messagerie-parent .chat-header-icon {
            margin-left: auto;
            color: #f2cc70;
            font-size: 1.7rem;
        }

        /* HISTORIQUE */

        .messagerie-parent .chat-body {
            padding: 28px;
            flex: 1;
            min-height: 0;
            overflow-y: auto;
            overscroll-behavior: contain;
            background: #f4f6fa;
            scroll-behavior: smooth;
        }

        .messagerie-parent .chat-body::-webkit-scrollbar {
            width: 7px;
        }

        .messagerie-parent .chat-body::-webkit-scrollbar-thumb {
            background: #cbd5e1;
            border-radius: 10px;
        }

        .messagerie-parent .chat-date-separator {
            display: flex;
            justify-content: center;
            margin-bottom: 24px;
        }

        .messagerie-parent .chat-date-separator span {
            padding: 6px 13px;
            border-radius: 20px;
            background: rgba(148, 163, 184, .15);
            color: #64748b;
            font-size: .75rem;
            font-weight: 650;
        }

        /* MESSAGES */

        .messagerie-parent .chat-message-row {
            display: flex;
            align-items: flex-end;
            gap: 10px;
            margin-bottom: 19px;
        }

        .messagerie-parent .chat-message-left {
            justify-content: flex-start;
        }

        .messagerie-parent .chat-message-right {
            justify-content: flex-end;
        }

        .messagerie-parent .message {
            position: relative;
            max-width: 76%;
            min-width: 120px;
            padding: 14px 17px 11px;
            border-radius: 17px;
            overflow-wrap: anywhere;
            word-break: break-word;
            box-shadow: 0 3px 10px rgba(15, 23, 42, .045);
        }

        .messagerie-parent .message-parent {
            color: #fff;
            background: linear-gradient(135deg, #102342, #1b365e);
            border-bottom-right-radius: 5px;
        }

        .messagerie-parent .message-admin {
            color: #26344b;
            background: #fff;
            border: 1px solid #e7ebf2;
            border-bottom-left-radius: 5px;
        }

        .messagerie-parent .message-toolbar {
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 12px;
            margin-bottom: 8px;
        }

        .messagerie-parent .message-author {
            display: flex;
            align-items: center;
            gap: 7px;
            min-width: 0;
            flex-wrap: wrap;
            font-size: .77rem;
            font-weight: 750;
            opacity: .85;
        }

        .messagerie-parent .message-parent .message-author {
            color: #f5d47d;
        }

        .messagerie-parent .message-admin .message-author {
            color: #31517d;
        }

        /* MENU TROIS POINTS */

        .messagerie-parent .message-options {
            flex-shrink: 0;
        }

        .messagerie-parent .message-options-toggle {
            width: 30px;
            height: 30px;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            border: 0;
            border-radius: 9px;
            background: rgba(148, 163, 184, .15);
            color: inherit;
            opacity: .85;
            transition: .2s ease;
        }

        .messagerie-parent .message-options-toggle:hover,
        .messagerie-parent .message-options-toggle:focus {
            background: rgba(148, 163, 184, .3);
            opacity: 1;
        }

        .messagerie-parent .message-options-toggle::after {
            display: none;
        }

        .messagerie-parent .message-options .dropdown-menu {
            min-width: 220px;
            padding: 7px;
            border: 1px solid #e2e8f0;
            border-radius: 12px;
            box-shadow: 0 12px 30px rgba(15, 23, 42, .16);
            z-index: 1080;
        }

        .messagerie-parent .message-options .dropdown-item {
            display: flex;
            align-items: center;
            gap: 10px;
            padding: 9px 11px;
            border-radius: 8px;
            font-size: .83rem;
            font-weight: 600;
            cursor: pointer;
            white-space: normal;
        }

        .messagerie-parent .message-options .dropdown-item i {
            width: 17px;
            text-align: center;
            font-size: 15px;
        }

        .messagerie-parent .message-options .dropdown-divider {
            margin: 6px 0;
        }

        .messagerie-parent .message-options .text-danger {
            color: #dc3545 !important;
        }

        .messagerie-parent .message-options .text-danger:hover {
            background: #fff1f2;
            color: #be123c !important;
        }

        .messagerie-parent .message-options form {
            margin: 0;
        }

        .messagerie-parent .message-options form button {
            width: 100%;
            text-align: left;
        }

        .messagerie-parent .message-content {
            font-size: .91rem;
            line-height: 1.65;
            white-space: pre-wrap;
        }

        .messagerie-parent .message-meta {
            display: flex;
            justify-content: flex-end;
            align-items: center;
            gap: 7px;
            margin-top: 9px;
            font-size: .69rem;
            opacity: .72;
        }

        .messagerie-parent .message-parent .message-meta {
            color: #dbeafe;
        }

        .messagerie-parent .message-admin .message-meta {
            color: #718096;
        }

        .messagerie-parent .message-read-status {
            font-size: .9rem;
        }

        .messagerie-parent .message-avatar {
            width: 34px;
            height: 34px;
            flex-shrink: 0;
            display: flex;
            align-items: center;
            justify-content: center;
            border-radius: 11px;
            font-size: 1rem;
        }

        .messagerie-parent .message-avatar-admin {
            color: #fff;
            background: linear-gradient(135deg, #2563eb, #173b78);
        }

        .messagerie-parent .message-avatar-parent {
            color: #173b78;
            background: #dce8fa;
        }

        /* CONVERSATION VIDE */

        .messagerie-parent .chat-empty-state {
            display: flex;
            flex-direction: column;
            align-items: center;
            justify-content: center;
            min-height: 350px;
            padding: 35px 15px;
            text-align: center;
        }

        .messagerie-parent .chat-empty-icon {
            width: 82px;
            height: 82px;
            display: flex;
            align-items: center;
            justify-content: center;
            border-radius: 25px;
            background: rgba(148, 163, 184, .13);
            color: #2563eb;
            font-size: 37px;
        }

        .messagerie-parent .chat-empty-state h5 {
            margin-top: 19px;
            color: #26344b;
            font-weight: 800;
        }

        .messagerie-parent .chat-empty-state p {
            color: #718096;
            font-size: .9rem;
            line-height: 1.7;
        }

        /* ==========================================
           ZONE D'ENVOI - IDENTIQUE AU CHAMP ADMIN
        ========================================== */

        .messagerie-parent .chat-footer {
            flex-shrink: 0;
            position: relative;
            z-index: 2;
            padding: 14px 20px;
            background: #fff;
            border-top: 1px solid var(--msg-border);
        }

        .messagerie-parent .reply-title {
            display: flex;
            align-items: center;
            gap: 8px;
            color: #26344b;
            font-size: .88rem;
            font-weight: 750;
            margin-bottom: 12px;
        }

        .messagerie-parent .reply-title i {
            color: var(--msg-gold);
            font-size: 17px;
        }

        .messagerie-parent .reply-wrapper {
            position: relative;
        }

        .messagerie-parent .reply-input {
            width: 100%;
            min-height: 62px;
            max-height: 130px;
            padding: 13px 60px 13px 16px;
            resize: vertical;
            border: 1px solid #dce3ed;
            border-radius: 14px !important;
            color: #26344b;
            background: #fff;
            font-size: .9rem;
            transition: .2s ease;
        }

        .messagerie-parent .reply-input:focus {
            border-color: var(--msg-gold);
            box-shadow: 0 0 0 4px rgba(214, 158, 32, .13);
            outline: none;
        }

        .messagerie-parent .reply-input::placeholder {
            color: #9aa7b8;
        }

        .messagerie-parent .reply-send {
            position: absolute;
            right: 11px;
            bottom: 11px;
            width: 40px;
            height: 40px;
            display: flex;
            align-items: center;
            justify-content: center;
            border: none;
            border-radius: 12px;
            background: linear-gradient(135deg, #2563eb, #1746a2);
            color: #fff;
            font-size: 18px;
            cursor: pointer;
            transition: .2s ease;
            box-shadow: 0 3px 9px rgba(37, 99, 235, .2);
        }

        .messagerie-parent .reply-send:hover {
            transform: scale(1.06);
            color: #fff;
        }

        .messagerie-parent .reply-send:disabled {
            opacity: .55;
            cursor: not-allowed;
            transform: none;
        }

        .messagerie-parent .reply-info {
            display: flex;
            justify-content: space-between;
            align-items: center;
            gap: 10px;
            margin-top: 6px;
            color: #8a97a8;
            font-size: .74rem;
        }

        .messagerie-parent .reply-info .counter {
            font-weight: 700;
            color: #64748b;
        }

        /* MODALE MODIFICATION */

        .messagerie-parent .edit-message-modal .modal-content {
            border: 0;
            border-radius: 18px;
            overflow: hidden;
            box-shadow: 0 20px 55px rgba(15, 23, 42, .2);
        }

        .messagerie-parent .edit-message-modal .modal-header {
            color: white;
            background: linear-gradient(120deg, #0b1933, #1b365e);
        }

        .messagerie-parent .edit-message-modal .modal-title {
            font-weight: 750;
        }

        .messagerie-parent .edit-message-modal .form-control {
            min-height: 130px;
            border-radius: 12px;
            resize: vertical;
        }

        .messagerie-parent .edit-message-modal .form-control:focus {
            border-color: #d69e20;
            box-shadow: 0 0 0 4px rgba(214, 158, 32, .13);
        }

        .messagerie-parent .btn-save-message {
            padding: 9px 17px;
            border: 0;
            border-radius: 9px;
            color: #fff;
            background: linear-gradient(135deg, #2563eb, #1746a2);
            font-weight: 650;
        }

        .messagerie-parent .btn-save-message:hover {
            color: #fff;
            background: #173b78;
        }

        /* ==========================================
           MODE SOMBRE
        ========================================== */

        html[data-app-theme="dark"] .messagerie-parent {
            color: #e2e8f0;
        }

        html[data-app-theme="dark"] .messagerie-parent .chat-card,
        html[data-app-theme="dark"] .messagerie-parent .chat-footer {
            background: #111827;
            border-color: #263449;
        }

        html[data-app-theme="dark"] .messagerie-parent .chat-body {
            background: #0b1220;
        }

        html[data-app-theme="dark"] .messagerie-parent .chat-date-separator span {
            background: #1e293b;
            color: #cbd5e1;
        }

        html[data-app-theme="dark"] .messagerie-parent .message-admin {
            background: #1e293b;
            color: #f1f5f9;
            border-color: #334155;
        }

        html[data-app-theme="dark"] .messagerie-parent .message-admin .message-author {
            color: #93c5fd;
        }

        html[data-app-theme="dark"] .messagerie-parent .message-admin .message-meta {
            color: #cbd5e1;
        }

        html[data-app-theme="dark"] .messagerie-parent .message-avatar-parent {
            background: #263c5a;
            color: #dbeafe;
        }

        html[data-app-theme="dark"] .messagerie-parent .chat-empty-state h5,
        html[data-app-theme="dark"] .messagerie-parent .reply-title {
            color: #f8fafc;
        }

        html[data-app-theme="dark"] .messagerie-parent .chat-empty-state p,
        html[data-app-theme="dark"] .messagerie-parent .reply-info {
            color: #94a3b8;
        }

        html[data-app-theme="dark"] .messagerie-parent .chat-empty-icon {
            background: #1e293b;
            color: #94a3b8;
        }

        html[data-app-theme="dark"] .messagerie-parent .reply-input {
            background: #0f172a;
            color: #f8fafc;
            border-color: #334155;
        }

        html[data-app-theme="dark"] .messagerie-parent .reply-input::placeholder {
            color: #94a3b8;
        }

        html[data-app-theme="dark"] .messagerie-parent .reply-info .counter {
            color: #cbd5e1;
        }

        html[data-app-theme="dark"] .messagerie-parent .message-options .dropdown-menu {
            background: #1e293b;
            border-color: #334155;
        }

        html[data-app-theme="dark"] .messagerie-parent .message-options .dropdown-item {
            color: #e2e8f0;
        }

        html[data-app-theme="dark"] .messagerie-parent .message-options .dropdown-item:hover {
            background: #334155;
        }

        html[data-app-theme="dark"] .messagerie-parent .message-options .text-danger {
            color: #fca5a5 !important;
        }

        html[data-app-theme="dark"] .messagerie-parent .message-options .text-danger:hover {
            background: #45252d;
        }

        html[data-app-theme="dark"] .messagerie-parent .edit-message-modal .modal-content,
        html[data-app-theme="dark"] .messagerie-parent .edit-message-modal .modal-body,
        html[data-app-theme="dark"] .messagerie-parent .edit-message-modal .modal-footer {
            background: #111827;
            color: #e2e8f0;
            border-color: #263449;
        }

        html[data-app-theme="dark"] .messagerie-parent .edit-message-modal .form-control {
            background: #0f172a;
            border-color: #334155;
            color: #f8fafc;
        }

        /* ==========================================
           ULTRA PRO
        ========================================== */

        html[data-app-theme="ultra-pro"] .messagerie-parent .chat-card {
            border-color: rgba(37, 99, 235, .15);
            box-shadow: 0 12px 32px rgba(15, 23, 42, .09);
        }

        html[data-app-theme="ultra-pro"] .messagerie-parent .chat-header {
            background: linear-gradient(120deg, #101d36, #234879);
        }

        html[data-app-theme="ultra-pro"] .messagerie-parent .chat-body {
            background: #eef3fa;
        }

        html[data-app-theme="ultra-pro"] .messagerie-parent .message-admin {
            background: #fff;
            border-color: #dbe5f3;
        }

        /* ==========================================
           ÉMERAUDE
        ========================================== */

        html[data-app-theme="emerald"] .messagerie-parent .messagerie-header,
        html[data-app-theme="emerald"] .messagerie-parent .chat-header {
            background: linear-gradient(120deg, #104536, #176b50);
        }

        html[data-app-theme="emerald"] .messagerie-parent .messagerie-eyebrow {
            color: #a7f3d0;
        }

        html[data-app-theme="emerald"] .messagerie-parent .chat-body {
            background: #eaf4ef;
        }

        html[data-app-theme="emerald"] .messagerie-parent .message-parent {
            background: linear-gradient(135deg, #14533e, #176b50);
        }

        html[data-app-theme="emerald"] .messagerie-parent .message-admin {
            background: #fff;
            color: #174536;
            border-color: #d1e7dd;
        }

        html[data-app-theme="emerald"] .messagerie-parent .message-admin .message-author {
            color: #176b50;
        }

        html[data-app-theme="emerald"] .messagerie-parent .chat-footer {
            background: #f8fcfa;
            border-color: #d1e7dd;
        }

        html[data-app-theme="emerald"] .messagerie-parent .reply-input:focus {
            border-color: #16845e;
            box-shadow: 0 0 0 4px rgba(22, 132, 94, .13);
        }

        html[data-app-theme="emerald"] .messagerie-parent .reply-send,
        html[data-app-theme="emerald"] .messagerie-parent .btn-save-message {
            background: linear-gradient(135deg, #16845e, #116044);
        }

        /* ==========================================
           CRÈME PRESTIGE
        ========================================== */

        html[data-app-theme="warm"] .messagerie-parent .messagerie-header,
        html[data-app-theme="warm"] .messagerie-parent .chat-header {
            background: linear-gradient(120deg, #463724, #705638);
        }

        html[data-app-theme="warm"] .messagerie-parent .messagerie-eyebrow {
            color: #f5d99a;
        }

        html[data-app-theme="warm"] .messagerie-parent .chat-body {
            background: #f5efe5;
        }

        html[data-app-theme="warm"] .messagerie-parent .message-parent {
            background: linear-gradient(135deg, #55412c, #755638);
        }

        html[data-app-theme="warm"] .messagerie-parent .message-admin {
            background: #fffdf9;
            color: #51402d;
            border-color: #e7e0d5;
        }

        html[data-app-theme="warm"] .messagerie-parent .message-admin .message-author {
            color: #8b6538;
        }

        html[data-app-theme="warm"] .messagerie-parent .chat-footer {
            background: #fffdf9;
            border-color: #e7e0d5;
        }

        html[data-app-theme="warm"] .messagerie-parent .reply-input {
            background: #fffdf9;
            border-color: #e7e0d5;
            color: #51402d;
        }

        html[data-app-theme="warm"] .messagerie-parent .reply-send,
        html[data-app-theme="warm"] .messagerie-parent .btn-save-message {
            background: linear-gradient(135deg, #8b6538, #624626);
        }

        /* RESPONSIVE */

        @media (max-width: 768px) {
            .messagerie-parent .messagerie-header {
                padding: 23px 20px;
            }

            .messagerie-parent .messagerie-header h2 {
                font-size: 1.35rem;
            }

            .messagerie-parent .chat-header {
                padding: 18px;
            }

            .messagerie-parent .chat-body {
                padding: 18px 14px;
            }

            .messagerie-parent .message {
                max-width: 88%;
            }

            .messagerie-parent .chat-footer {
                padding: 12px;
            }

            .messagerie-parent .chat-header-icon {
                display: none;
            }

            .messagerie-parent .chat-card {
                height: calc(100dvh - 190px);
                min-height: 480px;
            }
        }

        @media (max-width: 576px) {
            .messagerie-parent .chat-avatar {
                width: 46px;
                height: 46px;
                min-width: 46px;
                border-radius: 14px;
                font-size: 21px;
            }

            .messagerie-parent .message {
                max-width: 94%;
                padding: 12px 14px;
            }

            .messagerie-parent .chat-card {
                height: calc(100dvh - 170px);
                min-height: 430px;
            }

            .messagerie-parent .reply-info {
                font-size: .68rem;
            }
        }
    </style>

    {{-- SCRIPTS --}}
    <script>
        document.addEventListener('DOMContentLoaded', function() {

            // Défilement automatique vers le dernier message
            const chat = document.getElementById('chatMessages');

            if (chat) {
                chat.scrollTop = chat.scrollHeight;
            }

            // Compteur du champ d'envoi
            const textarea = document.getElementById('messageContent');
            const counter = document.getElementById('messageCounter');
            const maxLength = 3000;

            function updateCounter() {
                if (!textarea || !counter) return;

                counter.textContent = textarea.value.length + ' / ' + maxLength;

                if (textarea.value.length >= maxLength) {
                    counter.classList.add('text-danger');
                } else {
                    counter.classList.remove('text-danger');
                }
            }

            if (textarea) {
                textarea.addEventListener('input', updateCounter);
                updateCounter();
            }

            // COPIER UN MESSAGE
            document.querySelectorAll('.js-copy-message').forEach(function(button) {

                button.addEventListener('click', async function() {

                    const contenu = this.getAttribute('data-copy') || '';

                    try {
                        if (navigator.clipboard && window.isSecureContext) {
                            await navigator.clipboard.writeText(contenu);
                        } else {
                            const temp = document.createElement('textarea');

                            temp.value = contenu;
                            temp.style.position = 'fixed';
                            temp.style.opacity = '0';

                            document.body.appendChild(temp);
                            temp.select();
                            document.execCommand('copy');
                            temp.remove();
                        }

                        alert('Message copié dans le presse-papiers.');

                    } catch (error) {
                        alert('Impossible de copier ce message.');
                    }
                });
            });

            // MODIFICATION D'UN MESSAGE
            const editModal = document.getElementById('editMessageModal');
            const editForm = document.getElementById('editMessageForm');
            const editTextarea = document.getElementById('editMessageContent');
            const editCounter = document.getElementById('editMessageCounter');

            function updateEditCounter() {
                if (!editTextarea || !editCounter) return;

                editCounter.textContent = editTextarea.value.length + ' / 3000';
            }

            if (editModal && editForm && editTextarea) {

                editModal.addEventListener('show.bs.modal', function(event) {

                    const button = event.relatedTarget;

                    if (!button) return;

                    const contenu = button.getAttribute('data-message-content') || '';
                    const editUrl = button.getAttribute('data-edit-url') || '';

                    editTextarea.value = contenu;
                    editForm.action = editUrl;

                    updateEditCounter();
                });

                editTextarea.addEventListener('input', updateEditCounter);
            }

        });
    
        // ACTUALISATION AUTOMATIQUE DES MESSAGES SANS RECHARGER LA PAGE
        (function () {
            const chat = document.getElementById('chatMessages');

            if (!chat || window.__eduManageChatPollingStarted) return;

            window.__eduManageChatPollingStarted = true;

            let requeteEnCours = false;

            async function actualiserMessages() {
                if (document.visibilityState !== 'visible') return;
                if (requeteEnCours) return;

                // Ne pas interrompre une modification ou un menu ouvert.
                if (document.querySelector('.modal.show')) return;
                if (chat.querySelector('.dropdown-menu.show')) return;

                requeteEnCours = true;

                try {
                    const reponse = await fetch(window.location.href, {
                        method: 'GET',
                        credentials: 'same-origin',
                        cache: 'no-store',
                        headers: {
                            'X-Requested-With': 'XMLHttpRequest',
                            'Accept': 'text/html'
                        }
                    });

                    if (!reponse.ok) return;

                    const html = await reponse.text();
                    const documentActualise = new DOMParser()
                        .parseFromString(html, 'text/html');

                    const nouveauChat =
                        documentActualise.getElementById('chatMessages');

                    if (!nouveauChat) return;

                    if (nouveauChat.innerHTML === chat.innerHTML) return;

                    const procheDuBas =
                        chat.scrollHeight - chat.scrollTop - chat.clientHeight < 100;

                    const anciennePosition = chat.scrollTop;

                    chat.innerHTML = nouveauChat.innerHTML;

                    if (procheDuBas) {
                        chat.scrollTop = chat.scrollHeight;
                    } else {
                        chat.scrollTop = anciennePosition;
                    }

                } catch (erreur) {
                    console.warn(
                        'Actualisation de la messagerie impossible.',
                        erreur
                    );
                } finally {
                    requeteEnCours = false;
                }
            }

            // Vérification toutes les 5 secondes.
            const intervalle = setInterval(actualiserMessages, 5000);

            // Actualiser dès que l'utilisateur revient sur l'onglet.
            document.addEventListener('visibilitychange', function () {
                if (document.visibilityState === 'visible') {
                    actualiserMessages();
                }
            });

            window.addEventListener('beforeunload', function () {
                clearInterval(intervalle);
            }, { once: true });

        })();
</script>

@endsection
