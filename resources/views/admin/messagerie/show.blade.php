@extends('layouts.app')

@section('content')

    <style>
        /* =========================================
                               ADMIN MESSAGERIE - DISCUSSION
                            ========================================= */

        .admin-chat {
            --chat-navy: #0b1933;
            --chat-blue: #2563eb;
            --chat-gold: #d69e20;
            --chat-border: #e5eaf2;
            --chat-muted: #718096;
            color: #26344b;
        }

        .admin-chat .chat-heading {
            display: flex;
            align-items: center;
            gap: 13px;
        }

        .admin-chat .chat-heading-icon {
            width: 48px;
            height: 48px;
            display: flex;
            align-items: center;
            justify-content: center;
            border-radius: 15px;
            color: #d69e20;
            background: rgba(214, 158, 32, .12);
            font-size: 23px;
        }

        .admin-chat .chat-title {
            font-size: 1.45rem;
            font-weight: 800;
            color: #0b1933;
            letter-spacing: -.4px;
        }

        .admin-chat .chat-subtitle {
            color: var(--chat-muted);
            font-size: .9rem;
        }

        .admin-chat .chat-back {
            border-radius: 12px;
            padding: 10px 17px;
            font-weight: 600;
            transition: .2s ease;
        }

        .admin-chat .chat-back:hover {
            transform: translateY(-2px);
        }

        .admin-chat .chat-card {
            display: flex;
            flex-direction: column;
            height: calc(100vh - 230px);
            min-height: 520px;
            border: 1px solid var(--chat-border);
            border-radius: 20px;
            overflow: hidden;
            background: #fff;
            box-shadow: 0 12px 35px rgba(15, 23, 42, .07);
        }

        /* En-tête de conversation */

        .admin-chat .chat-header {
            position: relative;
            display: flex;
            align-items: center;
            gap: 15px;
            padding: 22px 25px;
            color: #fff;
            background: linear-gradient(120deg, #0b1933, #1b365e);
            flex-shrink: 0;
        }

        .admin-chat .chat-avatar {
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

        .admin-chat .chat-parent-name {
            color: #fff;
            font-size: 1.05rem;
            font-weight: 750;
            margin-bottom: 4px;
        }

        .admin-chat .chat-parent-email {
            color: rgba(255, 255, 255, .7);
            font-size: .84rem;
        }

        .admin-chat .chat-status {
            margin-left: auto;
            align-self: center;
            display: inline-flex;
            align-items: center;
            gap: 7px;
            padding: 7px 12px;
            border-radius: 30px;
            background: rgba(255, 255, 255, .11);
            color: #f8fafc;
            font-size: .75rem;
            font-weight: 650;
            white-space: nowrap;
        }

        .admin-chat .chat-status i {
            color: #86efac;
        }

        /* Historique */

        .admin-chat .chat-body {
            padding: 28px;
            flex: 1;
            min-height: 0;
            overflow-y: auto;
            overscroll-behavior: contain;
            background: #f4f6fa;
            scroll-behavior: smooth;
        }

        .admin-chat .chat-body::-webkit-scrollbar {
            width: 7px;
        }

        .admin-chat .chat-body::-webkit-scrollbar-thumb {
            background: #cbd5e1;
            border-radius: 10px;
        }

        .admin-chat .chat-day-label {
            display: flex;
            justify-content: center;
            margin-bottom: 24px;
        }

        .admin-chat .chat-day-label span {
            padding: 6px 13px;
            border-radius: 20px;
            background: rgba(148, 163, 184, .15);
            color: #64748b;
            font-size: .75rem;
            font-weight: 650;
        }

        .admin-chat .chat-message-row {
            display: flex;
            flex-direction: column;
            margin-bottom: 19px;
        }

        .admin-chat .message {
            position: relative;
            max-width: 76%;
            padding: 14px 17px 11px;
            border-radius: 17px;
            overflow-wrap: anywhere;
            box-shadow: 0 3px 10px rgba(15, 23, 42, .045);
        }

        .admin-chat .message-admin {
            margin-left: auto;
            color: #fff;
            background: linear-gradient(135deg, #102342, #1b365e);
            border-bottom-right-radius: 5px;
        }

        .admin-chat .message-parent {
            margin-right: auto;
            color: #26344b;
            background: #fff;
            border: 1px solid #e7ebf2;
            border-bottom-left-radius: 5px;
        }

        .admin-chat .message-author {
            display: flex;
            align-items: center;
            gap: 7px;
            font-size: .77rem;
            font-weight: 750;
            margin-bottom: 8px;
        }

        .admin-chat .message-admin .message-author {
            color: #f5d47d;
        }

        .admin-chat .message-parent .message-author {
            color: #31517d;
        }

        /* Menu trois points */

        .admin-chat .message-toolbar {
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 12px;
            margin-bottom: 8px;
        }

        .admin-chat .message-toolbar .message-author {
            min-width: 0;
            flex-wrap: wrap;
            margin-bottom: 0;
        }

        .admin-chat .message-options {
            flex-shrink: 0;
        }

        .admin-chat .message-options-toggle {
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

        .admin-chat .message-options-toggle:hover,
        .admin-chat .message-options-toggle:focus {
            background: rgba(148, 163, 184, .3);
            opacity: 1;
        }

        .admin-chat .message-options-toggle::after {
            display: none;
        }

        .admin-chat .message-options .dropdown-menu {
            min-width: 220px;
            padding: 7px;
            border: 1px solid #e2e8f0;
            border-radius: 12px;
            box-shadow: 0 12px 30px rgba(15, 23, 42, .16);
            z-index: 1080;
        }

        .admin-chat .message-options .dropdown-item {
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

        .admin-chat .message-options .dropdown-item i {
            width: 17px;
            text-align: center;
            font-size: 15px;
        }

        .admin-chat .message-options .dropdown-divider {
            margin: 6px 0;
        }

        .admin-chat .message-options .text-danger {
            color: #dc3545 !important;
        }

        .admin-chat .message-options .text-danger:hover {
            background: #fff1f2;
            color: #be123c !important;
        }

        .admin-chat .message-content {
            font-size: .91rem;
            line-height: 1.65;
            white-space: pre-wrap;
        }

        .admin-chat .message-date {
            display: flex;
            align-items: center;
            justify-content: flex-end;
            gap: 5px;
            margin-top: 9px;
            font-size: .69rem;
            opacity: .72;
        }

        .admin-chat .message-admin .message-date {
            color: #dbeafe;
        }

        .admin-chat .message-parent .message-date {
            color: #718096;
        }

        .admin-chat .message-read {
            color: #86efac;
            font-size: 16px;
        }

        .admin-chat .message-unread {
            color: #cbd5e1;
            font-size: 16px;
        }

        .admin-chat .deleted-account {
            display: inline-block;
            padding: 3px 7px;
            border-radius: 6px;
            background: #64748b;
            color: white;
            font-size: .65rem;
            font-weight: 650;
        }

        /* Conversation vide */

        .admin-chat .chat-empty {
            display: flex;
            flex-direction: column;
            align-items: center;
            justify-content: center;
            min-height: 350px;
            text-align: center;
        }

        .admin-chat .chat-empty-icon {
            width: 82px;
            height: 82px;
            display: flex;
            align-items: center;
            justify-content: center;
            border-radius: 25px;
            background: rgba(148, 163, 184, .13);
            color: #94a3b8;
            font-size: 37px;
        }

        .admin-chat .chat-empty h5 {
            margin-top: 19px;
            color: #26344b;
            font-weight: 800;
        }

        .admin-chat .chat-empty p {
            color: #718096;
            font-size: .9rem;
        }

        /* Zone de réponse */

        .admin-chat .chat-footer {
            flex-shrink: 0;
            position: relative;
            z-index: 2;
            padding: 14px 20px;
            background: #fff;
            border-top: 1px solid var(--chat-border);
        }

        .admin-chat .reply-title {
            display: flex;
            align-items: center;
            gap: 8px;
            color: #26344b;
            font-size: .88rem;
            font-weight: 750;
            margin-bottom: 12px;
        }

        .admin-chat .reply-title i {
            color: var(--chat-gold);
            font-size: 17px;
        }

        .admin-chat .reply-wrapper {
            position: relative;
        }

        .admin-chat .reply-input {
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

        .admin-chat .reply-input:focus {
            border-color: var(--chat-gold);
            box-shadow: 0 0 0 4px rgba(214, 158, 32, .13);
        }

        .admin-chat .reply-input::placeholder {
            color: #9aa7b8;
        }

        .admin-chat .reply-send {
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

        .admin-chat .reply-send:hover {
            transform: scale(1.06);
            color: #fff;
        }

        .admin-chat .reply-send:disabled {
            opacity: .55;
            cursor: not-allowed;
            transform: none;
        }

        .admin-chat .reply-info {
            display: flex;
            justify-content: space-between;
            align-items: center;
            gap: 10px;
            margin-top: 6px;
            color: #8a97a8;
            font-size: .74rem;
        }

        .admin-chat .reply-info .counter {
            font-weight: 700;
            color: #64748b;
        }

        /* Fenêtre de modification */

        .admin-chat .edit-message-modal .modal-content {
            border: 0;
            border-radius: 18px;
            overflow: hidden;
            box-shadow: 0 20px 55px rgba(15, 23, 42, .2);
        }

        .admin-chat .edit-message-modal .modal-header {
            color: white;
            background: linear-gradient(120deg, #0b1933, #1b365e);
        }

        .admin-chat .edit-message-modal .modal-title {
            font-weight: 750;
        }

        .admin-chat .edit-message-modal .form-control {
            min-height: 130px;
            border-radius: 12px;
            resize: vertical;
        }

        .admin-chat .edit-message-modal .form-control:focus {
            border-color: #d69e20;
            box-shadow: 0 0 0 4px rgba(214, 158, 32, .13);
        }

        /* Alertes */

        .admin-chat .alert {
            border-radius: 13px;
            border: 0;
        }

        /* =========================================
                               THEME CLAIR
                            ========================================= */

        html[data-app-theme="default"] .admin-chat .chat-card {
            background: #fff;
        }

        /* =========================================
                               THEME SOMBRE
                            ========================================= */

        html[data-app-theme="dark"] .admin-chat {
            color: #e2e8f0;
        }

        html[data-app-theme="dark"] .admin-chat .chat-title,
        html[data-app-theme="dark"] .admin-chat .reply-title,
        html[data-app-theme="dark"] .admin-chat .chat-empty h5 {
            color: #f8fafc;
        }

        html[data-app-theme="dark"] .admin-chat .chat-subtitle {
            color: #aab8cc;
        }

        html[data-app-theme="dark"] .admin-chat .chat-card {
            background: #111827;
            border-color: #263449;
        }

        html[data-app-theme="dark"] .admin-chat .chat-body {
            background: #0b1220;
        }

        html[data-app-theme="dark"] .admin-chat .message-parent {
            background: #1e293b;
            color: #f1f5f9;
            border-color: #334155;
        }

        html[data-app-theme="dark"] .admin-chat .message-parent .message-author {
            color: #93c5fd;
        }

        html[data-app-theme="dark"] .admin-chat .message-parent .message-date {
            color: #cbd5e1;
        }

        html[data-app-theme="dark"] .admin-chat .chat-day-label span {
            background: #1e293b;
            color: #cbd5e1;
        }

        html[data-app-theme="dark"] .admin-chat .chat-empty p,
        html[data-app-theme="dark"] .admin-chat .reply-info {
            color: #94a3b8;
        }

        html[data-app-theme="dark"] .admin-chat .chat-footer {
            background: #111827;
            border-color: #263449;
        }

        html[data-app-theme="dark"] .admin-chat .reply-input {
            background: #0f172a;
            color: #f8fafc;
            border-color: #334155;
        }

        html[data-app-theme="dark"] .admin-chat .reply-input::placeholder {
            color: #94a3b8;
        }

        html[data-app-theme="dark"] .admin-chat .reply-info .counter {
            color: #cbd5e1;
        }

        html[data-app-theme="dark"] .admin-chat .chat-empty-icon {
            background: #1e293b;
            color: #94a3b8;
        }

        html[data-app-theme="dark"] .admin-chat .chat-back {
            color: #cbd5e1;
            border-color: #475569;
        }

        html[data-app-theme="dark"] .admin-chat .message-options .dropdown-menu {
            background: #1e293b;
            border-color: #334155;
        }

        html[data-app-theme="dark"] .admin-chat .message-options .dropdown-item {
            color: #e2e8f0;
        }

        html[data-app-theme="dark"] .admin-chat .message-options .dropdown-item:hover {
            background: #334155;
        }

        html[data-app-theme="dark"] .admin-chat .message-options .text-danger {
            color: #fca5a5 !important;
        }

        html[data-app-theme="dark"] .admin-chat .message-options .text-danger:hover {
            background: #45252d;
        }

        html[data-app-theme="dark"] .admin-chat .edit-message-modal .modal-content {
            background: #111827;
            color: #e2e8f0;
        }

        html[data-app-theme="dark"] .admin-chat .edit-message-modal .modal-body {
            background: #111827;
        }

        html[data-app-theme="dark"] .admin-chat .edit-message-modal .form-control {
            background: #0f172a;
            border-color: #334155;
            color: #f8fafc;
        }

        /* =========================================
                               THEME ULTRA PRO
                            ========================================= */

        html[data-app-theme="ultra-pro"] .admin-chat .chat-card {
            background: #fff;
            border-color: rgba(37, 99, 235, .12);
            box-shadow: 0 15px 40px rgba(15, 23, 42, .08);
        }

        html[data-app-theme="ultra-pro"] .admin-chat .chat-body {
            background: #eef3fa;
        }

        html[data-app-theme="ultra-pro"] .admin-chat .chat-header {
            background: linear-gradient(120deg, #101d36, #234879);
        }

        /* =========================================
                               THEME EMERAUDE
                            ========================================= */

        html[data-app-theme="emerald"] .admin-chat .chat-card {
            background: #f8fcfa;
            border-color: #d1e7dd;
        }

        html[data-app-theme="emerald"] .admin-chat .chat-header {
            background: linear-gradient(120deg, #104536, #176b50);
        }

        html[data-app-theme="emerald"] .admin-chat .chat-body {
            background: #eaf4ef;
        }

        html[data-app-theme="emerald"] .admin-chat .message-admin {
            background: linear-gradient(135deg, #14533e, #176b50);
        }

        html[data-app-theme="emerald"] .admin-chat .message-parent {
            background: #fff;
            color: #174536;
            border-color: #d1e7dd;
        }

        html[data-app-theme="emerald"] .admin-chat .message-parent .message-author {
            color: #176b50;
        }

        html[data-app-theme="emerald"] .admin-chat .chat-footer {
            background: #f8fcfa;
            border-color: #d1e7dd;
        }

        html[data-app-theme="emerald"] .admin-chat .reply-input {
            border-color: #c6ded2;
        }

        html[data-app-theme="emerald"] .admin-chat .btn-reply,
        html[data-app-theme="emerald"] .admin-chat .reply-send {
            background: linear-gradient(135deg, #16845e, #116044);
            box-shadow: 0 5px 13px rgba(22, 132, 94, .2);
        }

        html[data-app-theme="emerald"] .admin-chat .chat-title {
            color: #174536;
        }

        /* =========================================
                               THEME CREME PRESTIGE
                            ========================================= */

        html[data-app-theme="warm"] .admin-chat .chat-card {
            background: #fffdf9;
            border-color: #e7e0d5;
        }

        html[data-app-theme="warm"] .admin-chat .chat-header {
            background: linear-gradient(120deg, #463724, #705638);
        }

        html[data-app-theme="warm"] .admin-chat .chat-body {
            background: #f5efe5;
        }

        html[data-app-theme="warm"] .admin-chat .message-admin {
            background: linear-gradient(135deg, #55412c, #755638);
        }

        html[data-app-theme="warm"] .admin-chat .message-parent {
            background: #fffdf9;
            color: #51402d;
            border-color: #e7e0d5;
        }

        html[data-app-theme="warm"] .admin-chat .message-parent .message-author {
            color: #8b6538;
        }

        html[data-app-theme="warm"] .admin-chat .chat-footer {
            background: #fffdf9;
            border-color: #e7e0d5;
        }

        html[data-app-theme="warm"] .admin-chat .reply-input {
            background: #fffdf9;
            border-color: #e7e0d5;
            color: #51402d;
        }

        html[data-app-theme="warm"] .admin-chat .chat-title {
            color: #51402d;
        }

        html[data-app-theme="warm"] .admin-chat .btn-reply,
        html[data-app-theme="warm"] .admin-chat .reply-send {
            background: linear-gradient(135deg, #8b6538, #624626);
        }

        /* =========================================
                               RESPONSIVE
                            ========================================= */

        @media (max-width: 768px) {
            .admin-chat .chat-heading {
                align-items: flex-start;
            }

            .admin-chat .chat-title {
                font-size: 1.2rem;
            }

            .admin-chat .chat-header {
                padding: 18px;
            }

            .admin-chat .chat-body {
                padding: 18px 14px;
            }

            .admin-chat .message {
                max-width: 88%;
            }

            .admin-chat .chat-footer {
                padding: 12px;
            }

            .admin-chat .chat-status {
                display: none;
            }

            .admin-chat .chat-card {
                height: calc(100dvh - 190px);
                min-height: 480px;
            }
        }

        @media (max-width: 576px) {
            .admin-chat .chat-top {
                align-items: flex-start !important;
            }

            .admin-chat .chat-back {
                width: 100%;
                justify-content: center;
            }

            .admin-chat .chat-avatar {
                width: 46px;
                height: 46px;
                min-width: 46px;
                border-radius: 14px;
                font-size: 21px;
            }

            .admin-chat .message {
                max-width: 94%;
                padding: 12px 14px;
            }

            .admin-chat .chat-card {
                height: calc(100dvh - 170px);
                min-height: 430px;
            }
        }
    </style>

    <div class="container-fluid py-4 admin-chat">

        @php
            $parent = $conversation->parent;

            $nomParent = trim(($parent?->prenom ?? '') . ' ' . ($parent?->nom ?? ''));

            if (!$nomParent) {
                $nomParent = $parent?->user?->name ?? 'Parent';
            }

            // Permissions de la messagerie des parents
            $peutRepondre = auth()->user()->aPermission('messagerie_parents.repondre');
            $peutModifier = auth()->user()->aPermission('messagerie_parents.modifier');
            $peutMasquer = auth()->user()->aPermission('messagerie_parents.masquer');
            $peutSupprimer = auth()->user()->aPermission('messagerie_parents.supprimer');
        @endphp

        {{-- EN-TETE DE PAGE --}}
        <div class="d-flex justify-content-between align-items-center flex-wrap gap-3 mb-4 chat-top">

            <div class="chat-heading">

                <div class="chat-heading-icon">
                    <i class="bi bi-chat-dots-fill"></i>
                </div>

                <div>
                    <h2 class="chat-title mb-1">
                        Discussion avec {{ $nomParent }}
                    </h2>

                    <p class="chat-subtitle mb-0">
                        Consultez les messages et répondez directement au parent.
                    </p>
                </div>

            </div>

            <a href="{{ route('admin.messagerie.index') }}"
                class="btn btn-outline-secondary chat-back d-inline-flex align-items-center">

                <i class="bi bi-arrow-left me-2"></i>
                Retour aux messages

            </a>

        </div>

        {{-- CONFIRMATION --}}
        @if (session('success'))
            <div class="alert alert-success alert-dismissible fade show mb-4" role="alert">

                <i class="bi bi-check-circle-fill me-2"></i>
                {{ session('success') }}

                <button type="button" class="btn-close" data-bs-dismiss="alert">
                </button>

            </div>
        @endif

        {{-- ERREURS --}}
        @if ($errors->any())
            <div class="alert alert-danger mb-4">

                <div class="fw-bold mb-2">
                    <i class="bi bi-exclamation-triangle-fill me-2"></i>
                    Une opération n'a pas pu être effectuée.
                </div>

                @foreach ($errors->all() as $error)
                    <div>{{ $error }}</div>
                @endforeach

            </div>
        @endif

        {{-- CARTE DE DISCUSSION --}}
        <div class="chat-card">

            {{-- IDENTITE DU PARENT --}}
            <div class="chat-header">

                <div class="chat-avatar">
                    <i class="bi bi-person-fill"></i>
                </div>

                <div class="flex-grow-1">

                    <div class="chat-parent-name">
                        {{ $nomParent }}
                    </div>

                    <div class="chat-parent-email">
                        <i class="bi bi-envelope me-1"></i>
                        {{ $parent?->email ?? ($parent?->user?->email ?? 'Parent EduManage') }}
                    </div>

                </div>

                <div class="chat-status">
                    <i class="bi bi-circle-fill"></i>
                    Messagerie
                </div>

            </div>

            {{-- HISTORIQUE --}}
            <div class="chat-body" id="chatMessages">

                @forelse($messages as $message)
                    @php
                        $estAdmin = (int) $message->sender_id === (int) auth()->id();
                    @endphp

                    <div class="chat-message-row {{ $estAdmin ? 'align-items-end' : 'align-items-start' }}">

                        <div class="message {{ $estAdmin ? 'message-admin' : 'message-parent' }}">

                            {{-- AUTEUR ET MENU --}}
                            <div class="message-toolbar">

                                <div class="message-author">

                                    @if ($estAdmin)
                                        <i class="bi bi-shield-check"></i>
                                        Administration
                                    @else
                                        <i class="bi bi-person-circle"></i>

                                        {{ $message->expediteur?->name ?? $nomParent }}

                                        @if ($message->expediteur?->trashed())
                                            <span class="deleted-account">
                                                Compte supprimé
                                            </span>
                                        @endif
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

                                        {{-- MODIFIER : UNIQUEMENT SES PROPRES MESSAGES --}}
                                        @if ($estAdmin && $peutModifier)
                                            <li>

                                                <button type="button" class="dropdown-item" data-bs-toggle="modal"
                                                    data-bs-target="#editMessageModal"
                                                    data-message-content="{{ $message->contenu }}"
                                                    data-edit-url="{{ route('admin.messagerie.messages.modifier', [$conversation->id, $message->id]) }}">

                                                    <i class="bi bi-pencil-square"></i>
                                                    Modifier

                                                </button>

                                            </li>
                                        @endif

                                        <li>
                                            <hr class="dropdown-divider">
                                        </li>

                                        {{-- MASQUER POUR SOI --}}
                                        @if ($peutMasquer)
                                            <li>

                                                <form method="POST"
                                                    action="{{ route('admin.messagerie.messages.masquer', [$conversation->id, $message->id]) }}"
                                                    onsubmit="return confirm('Masquer ce message uniquement dans votre messagerie ?')">

                                                    @csrf

                                                    <button type="submit" class="dropdown-item">

                                                        <i class="bi bi-eye-slash"></i>
                                                        Supprimer pour moi

                                                    </button>

                                                </form>

                                            </li>
                                        @endif

                                        {{-- SUPPRIMER POUR TOUT LE MONDE --}}
                                        @if ($estAdmin && $peutSupprimer)
                                            <li>

                                                <form method="POST"
                                                    action="{{ route('admin.messagerie.messages.supprimer', [$conversation->id, $message->id]) }}"
                                                    onsubmit="return confirm('Attention : ce message sera définitivement supprimé pour vous et pour le parent. Continuer ?')">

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

                            {{-- DATE ET LECTURE --}}
                            <div class="message-date">

                                {{ $message->created_at->format('d/m/Y à H:i') }}

                                @if ($estAdmin)
                                    @if ($message->read_at)
                                        <i class="bi bi-check2-all message-read" title="Lu par le parent"></i>
                                    @else
                                        <i class="bi bi-check2 message-unread" title="Envoyé, non lu"></i>
                                    @endif
                                @endif

                            </div>

                        </div>

                    </div>

                @empty

                    <div class="chat-empty">

                        <div class="chat-empty-icon">
                            <i class="bi bi-chat-square-text"></i>
                        </div>

                        <h5>Début de la conversation</h5>

                        <p class="mb-0">
                            Aucun message pour le moment. Envoyez votre premier message à ce parent.
                        </p>

                    </div>
                @endforelse

            </div>

            @if ($peutRepondre)
                {{-- FORMULAIRE DE REPONSE FIXE --}}
                <div class="chat-footer">

                    <form action="{{ route('admin.messagerie.repondre', $conversation->id) }}" method="POST"
                        id="replyForm">

                        @csrf

                        <div class="reply-title">
                            <i class="bi bi-pencil-square"></i>
                            Votre réponse
                        </div>

                        <div class="reply-wrapper">

                            <textarea name="contenu" id="replyMessage" class="form-control reply-input" rows="2" maxlength="3000"
                                placeholder="Écrire un message..." required>{{ old('contenu') }}</textarea>

                            <button type="submit" class="reply-send" id="replyButton" title="Envoyer le message"
                                aria-label="Envoyer le message">

                                <i class="bi bi-send-fill"></i>

                            </button>

                        </div>

                        <div class="reply-info">

                            <span>
                                <i class="bi bi-info-circle me-1"></i>
                                Maximum 3000 caractères
                            </span>

                            <span class="counter">
                                <span id="replyCount">0</span> / 3000
                            </span>

                        </div>

                    </form>

                </div>
            @endif

            {{-- FENETRE DE MODIFICATION --}}
            @if ($peutModifier)
                <div class="modal fade edit-message-modal" id="editMessageModal" tabindex="-1" aria-hidden="true">

                    <div class="modal-dialog modal-dialog-centered">

                        <div class="modal-content">

                            <div class="modal-header">

                                <h5 class="modal-title">
                                    <i class="bi bi-pencil-square me-2"></i>
                                    Modifier le message
                                </h5>

                                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"
                                    aria-label="Fermer">
                                </button>

                            </div>

                            <form method="POST" id="editMessageForm">

                                @csrf
                                @method('PUT')

                                <div class="modal-body p-4">

                                    <label for="editMessageContent" class="form-label fw-semibold">

                                        Contenu du message

                                    </label>

                                    <textarea name="contenu" id="editMessageContent" class="form-control" maxlength="3000" required></textarea>

                                    <div class="text-end small text-muted mt-2">
                                        Maximum 3000 caractères
                                    </div>

                                </div>

                                <div class="modal-footer">

                                    <button type="button" class="btn btn-outline-secondary" data-bs-dismiss="modal">

                                        Annuler

                                    </button>

                                    <button type="submit" class="btn btn-primary">

                                        <i class="bi bi-check2-circle me-1"></i>
                                        Enregistrer

                                    </button>

                                </div>

                            </form>

                        </div>

                    </div>

                </div>
            @endif

        </div>

        {{-- JAVASCRIPT --}}
        <script>
            document.addEventListener('DOMContentLoaded', function() {

                const chat = document.getElementById('chatMessages');
                const textarea = document.getElementById('replyMessage');
                const counter = document.getElementById('replyCount');
                const form = document.getElementById('replyForm');
                const button = document.getElementById('replyButton');

                // Aller automatiquement au dernier message
                if (chat) {
                    chat.scrollTop = chat.scrollHeight;
                }

                // Compteur de caractères
                function updateCounter() {
                    if (!textarea || !counter) return;
                    counter.textContent = textarea.value.length;
                }

                if (textarea) {
                    textarea.addEventListener('input', updateCounter);
                    updateCounter();
                }

                // Éviter les doubles clics lors de l'envoi
                if (form && button) {
                    form.addEventListener('submit', function() {

                        if (!form.checkValidity()) return;

                        button.disabled = true;
                        button.innerHTML = '<i class="bi bi-hourglass-split"></i>';

                    });
                }

                // =====================================
                // COPIER UN MESSAGE
                // =====================================

                document.querySelectorAll('.js-copy-message').forEach(function(copyButton) {

                    copyButton.addEventListener('click', async function() {

                        const contenu = this.dataset.copy || '';

                        try {

                            await navigator.clipboard.writeText(contenu);

                            alert('Message copié avec succès.');

                        } catch (error) {

                            const temporary = document.createElement('textarea');

                            temporary.value = contenu;
                            temporary.style.position = 'fixed';
                            temporary.style.opacity = '0';

                            document.body.appendChild(temporary);

                            temporary.select();

                            const copied = document.execCommand('copy');

                            temporary.remove();

                            alert(
                                copied ?
                                'Message copié avec succès.' :
                                'Impossible de copier le message.'
                            );

                        }

                    });

                });

                // =====================================
                // MODIFIER UN MESSAGE
                // =====================================

                const editMessageModal = document.getElementById('editMessageModal');

                if (editMessageModal) {

                    editMessageModal.addEventListener('show.bs.modal', function(event) {

                        const trigger = event.relatedTarget;

                        if (!trigger) return;

                        const contenu = trigger.getAttribute('data-message-content') || '';
                        const url = trigger.getAttribute('data-edit-url');

                        document.getElementById('editMessageContent').value = contenu;

                        document.getElementById('editMessageForm').action = url;

                    });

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
