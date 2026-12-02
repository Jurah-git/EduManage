@extends('layouts.app')

@section('content')

    <style>
        /* =========================================================
           EDUMANAGE — UTILISATEURS — ULTRA PRO PREMIUM
        ========================================================= */

        .user-edit-page {
            --ue-bg: #f3f6fa;
            --ue-card: #ffffff;
            --ue-border: #e5ebf2;
            --ue-text: #1e293b;
            --ue-muted: #94a3b8;
            --ue-input: #ffffff;
            --ue-input-border: #dce4ed;
            --ue-soft: #f8fafc;
            --ue-primary: #2563eb;
            --ue-primary-dark: #1d4ed8;

            color: var(--ue-text);
        }

        /* EN-TÊTE */

        .user-edit-page .page-header {
            background: linear-gradient(120deg, #172f50, #2563a6, #347fc0);
            border-radius: 18px;
            padding: 25px 28px;
            color: white;
            position: relative;
            overflow: hidden;
            box-shadow: 0 8px 22px rgba(37, 99, 235, .13);
        }

        .user-edit-page .page-header::before,
        .user-edit-page .page-header::after {
            content: "";
            position: absolute;
            border-radius: 50%;
            background: rgba(255, 255, 255, .05);
            pointer-events: none;
        }

        .user-edit-page .page-header::before {
            width: 210px;
            height: 210px;
            right: -65px;
            top: -115px;
        }

        .user-edit-page .page-header::after {
            width: 130px;
            height: 130px;
            right: 130px;
            bottom: -100px;
        }

        .user-edit-page .header-icon {
            width: 49px;
            height: 49px;
            border-radius: 14px;
            display: flex;
            align-items: center;
            justify-content: center;
            background: rgba(255, 255, 255, .15);
            border: 1px solid rgba(255, 255, 255, .18);
            color: #bfdbfe;
            font-size: 22px;
            flex-shrink: 0;
        }

        .user-edit-page .page-header h3 {
            color: #fff;
            font-size: 24px;
            font-weight: 800;
            margin: 0 0 5px;
        }

        .user-edit-page .breadcrumb-text {
            color: rgba(255, 255, 255, .72);
            font-size: 12px;
            margin-bottom: 7px;
        }

        .user-edit-page .header-description {
            color: rgba(255, 255, 255, .82);
            font-size: 13px;
        }

        .user-edit-page .btn-header-back {
            display: inline-flex;
            align-items: center;
            gap: 7px;
            color: white !important;
            text-decoration: none;
            background: rgba(255, 255, 255, .10);
            border: 1px solid rgba(255, 255, 255, .25);
            border-radius: 11px;
            padding: 10px 15px;
            font-size: 13px;
            font-weight: 700;
            position: relative;
            z-index: 2;
            transition: .2s;
        }

        .user-edit-page .btn-header-back:hover {
            background: rgba(255, 255, 255, .2);
            transform: translateY(-1px);
        }

        /* CARTES */

        .user-edit-page .premium-card,
        .user-edit-page .action-card {
            background: var(--ue-card);
            border: 1px solid var(--ue-border);
            border-radius: 16px;
            overflow: hidden;
            margin-bottom: 21px;
            box-shadow: 0 4px 15px rgba(15, 23, 42, .035);
        }

        .user-edit-page .premium-card-header {
            padding: 19px 22px;
            background: var(--ue-card);
            border-bottom: 1px solid var(--ue-border);
        }

        .user-edit-page .premium-card-body {
            padding: 22px;
        }

        .user-edit-page .section-icon {
            width: 43px;
            height: 43px;
            border-radius: 12px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 20px;
            flex-shrink: 0;
            background: #eff6ff;
            color: #2563eb;
        }

        .user-edit-page .section-icon.teal {
            background: #ecfeff;
            color: #0891b2;
        }

        .user-edit-page .section-icon.green {
            background: #ecfdf5;
            color: #059669;
        }

        .user-edit-page .section-title {
            color: var(--ue-text);
            font-size: 15px;
            font-weight: 800;
            margin-bottom: 4px;
        }

        .user-edit-page .section-subtitle {
            color: var(--ue-muted);
            font-size: 12px;
            margin: 0;
        }

        /* PROFIL */

        .user-edit-page .profile-cover {
            height: 85px;
            background: linear-gradient(120deg, #172f50, #2563a6, #3b82f6);
            position: relative;
            overflow: hidden;
        }

        .user-edit-page .profile-cover::after {
            content: "";
            position: absolute;
            width: 140px;
            height: 140px;
            border-radius: 50%;
            background: rgba(255, 255, 255, .07);
            right: -35px;
            top: -65px;
        }

        .user-edit-page .profile-content {
            padding: 0 22px 23px;
            text-align: center;
        }

        .user-edit-page .profile-avatar-wrapper {
            position: relative;
            display: inline-block;
            margin-top: -49px;
            z-index: 2;
        }

        .user-edit-page .profile-avatar {
            width: 112px;
            height: 112px;
            object-fit: cover;
            border-radius: 50%;
            border: 5px solid var(--ue-card);
            background: #e2e8f0;
            box-shadow: 0 5px 17px rgba(15, 23, 42, .15);
        }

        .user-edit-page .avatar-camera {
            position: absolute;
            right: 3px;
            bottom: 7px;
            width: 31px;
            height: 31px;
            border-radius: 50%;
            background: #2563eb;
            color: white;
            border: 3px solid var(--ue-card);
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 13px;
        }

        .user-edit-page .profile-name {
            color: var(--ue-text);
            font-size: 16px;
            font-weight: 800;
            margin: 13px 0 4px;
            overflow-wrap: anywhere;
        }

        .user-edit-page .profile-email {
            color: var(--ue-muted);
            font-size: 12px;
            overflow-wrap: anywhere;
        }

        .user-edit-page .profile-divider {
            height: 1px;
            background: var(--ue-border);
            margin: 20px 0;
        }

        /* CHAMPS */

        .user-edit-page .form-label {
            color: var(--ue-text);
            font-size: 12px;
            font-weight: 800;
            margin-bottom: 8px;
        }

        .user-edit-page .form-control,
        .user-edit-page .form-select {
            width: 100%;
            min-height: 44px;
            border: 1px solid var(--ue-input-border);
            border-radius: 10px;
            background: var(--ue-input);
            color: var(--ue-text);
            font-size: 13px;
            transition: .2s;
        }

        .user-edit-page textarea.form-control {
            min-height: 100px;
            resize: vertical;
            padding: 12px;
        }

        .user-edit-page .form-control::placeholder {
            color: var(--ue-muted);
            font-size: 12px;
        }

        .user-edit-page .form-control:focus,
        .user-edit-page .form-select:focus {
            border-color: #60a5fa;
            box-shadow: 0 0 0 3px rgba(59, 130, 246, .12);
            background: var(--ue-input);
            color: var(--ue-text);
        }

        .user-edit-page .form-select option {
            background: var(--ue-input);
            color: var(--ue-text);
        }

        .user-edit-page .form-text {
            color: var(--ue-muted);
            font-size: 11px;
        }

        /* PHOTO — ZONE PROFESSIONNELLE */

        .user-edit-page .photo-upload {
            border: 1px dashed #b9c9da;
            border-radius: 14px;
            padding: 15px;
            background: var(--ue-soft);
            transition: .2s;
        }

        .user-edit-page .photo-upload:hover {
            border-color: #3b82f6;
            background: #eff6ff;
        }

        .user-edit-page .photo-upload-inner {
            display: flex;
            align-items: center;
            gap: 13px;
        }

        .user-edit-page .photo-upload-icon {
            width: 46px;
            height: 46px;
            flex-shrink: 0;
            border-radius: 12px;
            display: flex;
            align-items: center;
            justify-content: center;
            background: #dbeafe;
            color: #2563eb;
            font-size: 21px;
        }

        .user-edit-page .photo-upload-text {
            flex: 1;
            min-width: 0;
            text-align: left;
        }

        .user-edit-page .photo-upload-text strong {
            display: block;
            color: var(--ue-text);
            font-size: 12px;
            font-weight: 800;
            margin-bottom: 3px;
        }

        .user-edit-page .photo-upload-text span {
            color: var(--ue-muted);
            font-size: 11px;
        }

        .user-edit-page .photo-select-btn {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 7px;
            background: #2563eb;
            color: #fff;
            border: 0;
            border-radius: 9px;
            padding: 10px 12px;
            font-size: 11px;
            font-weight: 800;
            cursor: pointer;
            transition: .2s;
            white-space: nowrap;
        }

        .user-edit-page .photo-select-btn:hover {
            background: #1d4ed8;
            transform: translateY(-1px);
        }

        .user-edit-page .photo-file-name {
            display: block;
            margin-top: 10px;
            padding: 8px 10px;
            border-radius: 8px;
            background: var(--ue-card);
            border: 1px solid var(--ue-border);
            color: var(--ue-muted);
            font-size: 11px;
            text-align: left;
            overflow-wrap: anywhere;
        }

        .user-edit-page .photo-file-name i {
            color: #2563eb;
            margin-right: 5px;
        }

        .user-edit-page .photo-input-hidden {
            display: none;
        }

        /* STATUT */

        .user-edit-page .status-panel,
        .user-edit-page .role-info {
            padding: 13px;
            border-radius: 11px;
            background: var(--ue-soft);
            border: 1px solid var(--ue-border);
        }

        .user-edit-page .status-dot {
            width: 9px;
            height: 9px;
            display: inline-block;
            border-radius: 50%;
            background: #10b981;
            margin-right: 7px;
        }

        .user-edit-page .status-help {
            color: var(--ue-muted);
            font-size: 11px;
            line-height: 1.6;
        }

        /* RÔLES */

        .user-edit-page .role-badge {
            display: inline-flex;
            align-items: center;
            gap: 6px;
            background: #eff6ff;
            color: #1d4ed8;
            border: 1px solid #dbeafe;
            font-size: 11px;
            font-weight: 800;
            padding: 8px 11px;
            border-radius: 9px;
            margin: 3px 4px 3px 0;
        }

        .user-edit-page .role-info {
            color: var(--ue-muted);
            font-size: 11px;
            line-height: 1.6;
        }

        /* SÉCURITÉ */

        .user-edit-page .security-notice {
            background: #eff6ff;
            border: 1px solid #dbeafe;
            border-radius: 11px;
            color: #1e40af;
            font-size: 12px;
            line-height: 1.7;
            padding: 13px 15px;
        }

        .user-edit-page .security-divider {
            border: 0;
            border-top: 1px solid var(--ue-border);
            margin: 22px 0;
        }

        .user-edit-page .password-optional {
            color: var(--ue-muted);
            font-size: 11px;
            font-weight: 500;
        }

        /* CHAMP MOT DE PASSE : OEIL À L'INTÉRIEUR */

        .user-edit-page .password-field {
            position: relative;
            width: 100%;
        }

        .user-edit-page .password-field .form-control {
            width: 100%;
            padding-right: 52px;
            border-radius: 10px !important;
        }

        .user-edit-page .password-toggle {
            position: absolute;
            top: 50%;
            right: 7px;
            transform: translateY(-50%);
            width: 35px;
            height: 34px;
            display: flex;
            align-items: center;
            justify-content: center;
            border: 0;
            border-radius: 8px;
            background: transparent;
            color: #64748b;
            cursor: pointer;
            z-index: 5;
            transition: .2s;
        }

        .user-edit-page .password-toggle:hover {
            background: #eff6ff;
            color: #2563eb;
        }

        .user-edit-page .password-toggle i {
            font-size: 17px;
        }

        /* EMAIL */

        .user-edit-page .email-group {
            display: flex;
            align-items: stretch;
            width: 100%;
        }

        .user-edit-page .email-icon {
            min-width: 44px;
            display: flex;
            align-items: center;
            justify-content: center;
            background: var(--ue-soft);
            color: var(--ue-muted);
            border: 1px solid var(--ue-input-border);
            border-right: 0;
            border-radius: 10px 0 0 10px;
        }

        .user-edit-page .email-group .form-control {
            border-radius: 0 10px 10px 0;
        }

        /* ALERTES */

        .user-edit-page .alert {
            border-radius: 12px;
            font-size: 13px;
        }

        .user-edit-page .alert ul {
            padding-left: 20px;
        }

        /* ACTIONS */

        .user-edit-page .btn-cancel {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            background: var(--ue-soft);
            color: var(--ue-muted);
            border: 1px solid var(--ue-border);
            border-radius: 10px;
            padding: 10px 17px;
            font-size: 12px;
            font-weight: 800;
            text-decoration: none;
        }

        .user-edit-page .btn-cancel:hover {
            background: var(--ue-border);
            color: var(--ue-text);
        }

        .user-edit-page .btn-save {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            background: linear-gradient(135deg, #2563eb, #1d4ed8);
            color: #fff;
            border: 0;
            border-radius: 10px;
            padding: 11px 18px;
            font-size: 12px;
            font-weight: 800;
            box-shadow: 0 5px 13px rgba(37, 99, 235, .17);
            transition: .2s;
        }

        .user-edit-page .btn-save:hover {
            background: linear-gradient(135deg, #1d4ed8, #1e40af);
            color: #fff;
            transform: translateY(-1px);
        }

        /* =========================================================
           MODE SOMBRE — ULTRA PRO
           Basé sur html[data-app-theme="dark"]
        ========================================================= */

        html[data-app-theme="dark"] .user-edit-page {
            --ue-bg: #111c30;
            --ue-card: #182338;
            --ue-border: #2b3a52;
            --ue-text: #e2e8f0;
            --ue-muted: #94a3b8;
            --ue-input: #111c30;
            --ue-input-border: #33445e;
            --ue-soft: #1b2940;
            color: #e2e8f0;
        }

        html[data-app-theme="dark"] .user-edit-page .premium-card,
        html[data-app-theme="dark"] .user-edit-page .action-card {
            background: #182338;
            border-color: #2b3a52;
            box-shadow: 0 5px 18px rgba(0, 0, 0, .16);
        }

        html[data-app-theme="dark"] .user-edit-page .premium-card-header {
            background: #1b2940;
            border-bottom-color: #2b3a52;
        }

        html[data-app-theme="dark"] .user-edit-page .section-title,
        html[data-app-theme="dark"] .user-edit-page .profile-name,
        html[data-app-theme="dark"] .user-edit-page .form-label {
            color: #e5edf8;
        }

        html[data-app-theme="dark"] .user-edit-page .section-subtitle,
        html[data-app-theme="dark"] .user-edit-page .profile-email,
        html[data-app-theme="dark"] .user-edit-page .form-text {
            color: #94a3b8;
        }

        html[data-app-theme="dark"] .user-edit-page .profile-avatar {
            border-color: #182338;
            background: #263750;
        }

        html[data-app-theme="dark"] .user-edit-page .avatar-camera {
            border-color: #182338;
            background: #2563a6;
        }

        html[data-app-theme="dark"] .user-edit-page .profile-divider,
        html[data-app-theme="dark"] .user-edit-page .security-divider {
            background: #2b3a52;
            border-top-color: #2b3a52;
        }

        html[data-app-theme="dark"] .user-edit-page .section-icon {
            background: #203653;
            color: #60a5fa;
        }

        html[data-app-theme="dark"] .user-edit-page .section-icon.teal {
            background: #153b4a;
            color: #67e8f9;
        }

        html[data-app-theme="dark"] .user-edit-page .section-icon.green {
            background: #15372f;
            color: #4ade80;
        }

        html[data-app-theme="dark"] .user-edit-page .form-control,
        html[data-app-theme="dark"] .user-edit-page .form-select {
            background: #111c30;
            border-color: #33445e;
            color: #e2e8f0;
        }

        html[data-app-theme="dark"] .user-edit-page .form-control::placeholder {
            color: #71839c;
        }

        html[data-app-theme="dark"] .user-edit-page .form-control:focus,
        html[data-app-theme="dark"] .user-edit-page .form-select:focus {
            border-color: #60a5fa;
            box-shadow: 0 0 0 3px rgba(96, 165, 250, .13);
        }

        html[data-app-theme="dark"] .user-edit-page .form-select option {
            background: #111c30;
            color: #e2e8f0;
        }

        html[data-app-theme="dark"] .user-edit-page .photo-upload {
            background: #111c30;
            border-color: #40516b;
        }

        html[data-app-theme="dark"] .user-edit-page .photo-upload:hover {
            background: #1b2940;
            border-color: #60a5fa;
        }

        html[data-app-theme="dark"] .user-edit-page .photo-upload-icon {
            background: #203653;
            color: #60a5fa;
        }

        html[data-app-theme="dark"] .user-edit-page .photo-upload-text strong {
            color: #e2e8f0;
        }

        html[data-app-theme="dark"] .user-edit-page .photo-upload-text span {
            color: #94a3b8;
        }

        html[data-app-theme="dark"] .user-edit-page .photo-file-name {
            background: #182338;
            border-color: #33445e;
            color: #aebed2;
        }

        html[data-app-theme="dark"] .user-edit-page .photo-file-name i {
            color: #60a5fa;
        }

        html[data-app-theme="dark"] .user-edit-page .status-panel,
        html[data-app-theme="dark"] .user-edit-page .role-info {
            background: #1b2940;
            border-color: #34445e;
            color: #aebed2;
        }

        html[data-app-theme="dark"] .user-edit-page .status-panel .text-dark {
            color: #e2e8f0 !important;
        }

        html[data-app-theme="dark"] .user-edit-page .role-badge {
            background: #203653;
            border-color: #344f70;
            color: #bfdbfe;
        }

        html[data-app-theme="dark"] .user-edit-page .security-notice {
            background: #1b3150;
            border-color: #294b73;
            color: #bfdbfe;
        }

        html[data-app-theme="dark"] .user-edit-page .password-toggle {
            color: #94a3b8;
        }

        html[data-app-theme="dark"] .user-edit-page .password-toggle:hover {
            background: #203653;
            color: #60a5fa;
        }

        html[data-app-theme="dark"] .user-edit-page .email-icon {
            background: #1b2940;
            border-color: #33445e;
            color: #94a3b8;
        }

        html[data-app-theme="dark"] .user-edit-page .btn-cancel {
            background: #1b2940;
            border-color: #34445e;
            color: #cbd5e1;
        }

        html[data-app-theme="dark"] .user-edit-page .btn-cancel:hover {
            background: #253650;
        }

        html[data-app-theme="dark"] .user-edit-page .alert-danger {
            background: #3b202b;
            border-color: #713343;
            color: #fecdd3;
        }

        html[data-app-theme="dark"] .user-edit-page .alert-danger .btn-close {
            filter: invert(1);
        }

        /* RESPONSIVE */

        @media (max-width: 767.98px) {
            .user-edit-page .page-header {
                padding: 19px;
                border-radius: 14px;
            }

            .user-edit-page .page-header h3 {
                font-size: 20px;
            }

            .user-edit-page .premium-card-header {
                padding: 16px;
            }

            .user-edit-page .premium-card-body {
                padding: 17px;
            }

            .user-edit-page .btn-save,
            .user-edit-page .btn-cancel {
                width: 100%;
            }

            .user-edit-page .photo-upload-inner {
                flex-wrap: wrap;
            }

            .user-edit-page .photo-select-btn {
                width: 100%;
            }
        }

        @media (prefers-reduced-motion: reduce) {

            .user-edit-page *,
            .user-edit-page *::before,
            .user-edit-page *::after {
                transition: none !important;
                animation: none !important;
            }
        }
    </style>

    <div class="container-fluid px-3 px-md-4 py-4 user-edit-page">

        {{-- EN-TÊTE --}}
        <div class="page-header mb-4">
            <div class="d-flex flex-wrap justify-content-between align-items-center gap-3 position-relative">

                <div class="d-flex align-items-start gap-3">
                    <div class="header-icon">
                        <i class="bi bi-person-gear"></i>
                    </div>

                    <div>
                        <div class="breadcrumb-text">
                            Configuration / Gestion des utilisateurs / Modification
                        </div>

                        <h3>Modifier un utilisateur</h3>

                        <p class="header-description mb-0">
                            Gérez le profil, les informations et la sécurité du compte.
                        </p>
                    </div>
                </div>

                <a href="{{ route('config.users.list') }}" class="btn-header-back">
                    <i class="bi bi-arrow-left"></i>
                    Retour à la liste
                </a>

            </div>
        </div>

        {{-- ERREURS --}}
        @if ($errors->any())
            <div class="alert alert-danger alert-dismissible fade show shadow-sm mb-4">
                <div class="fw-bold mb-2">
                    <i class="bi bi-exclamation-triangle-fill me-1"></i>
                    Certaines informations nécessitent votre attention.
                </div>

                <ul class="mb-0">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>

                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
        @endif

        {{-- FORMULAIRE --}}
        <form method="POST" action="{{ route('config.users.update', $user) }}" enctype="multipart/form-data">

            @csrf
            @method('PUT')

            <div class="row g-4">

                {{-- COLONNE GAUCHE --}}
                <div class="col-lg-4">

                    {{-- PROFIL ET PHOTO --}}
                    <div class="premium-card">

                        <div class="profile-cover"></div>

                        <div class="profile-content">

                            <div class="profile-avatar-wrapper">
                                @if ($user->photo)
                                    <img src="{{ asset('storage/' . $user->photo) }}" alt="Photo de profil"
                                        id="userPhotoPreview" class="profile-avatar">
                                @else
                                    <img src="https://ui-avatars.com/api/?name={{ urlencode($user->name) }}&background=34495e&color=fff&size=150"
                                        alt="Avatar" id="userPhotoPreview" class="profile-avatar">
                                @endif

                                <div class="avatar-camera">
                                    <i class="bi bi-camera-fill"></i>
                                </div>
                            </div>

                            <h5 class="profile-name">{{ $user->name }}</h5>
                            <div class="profile-email">{{ $user->email }}</div>

                            <div class="profile-divider"></div>

                            <div class="text-start">

                                <label class="form-label">
                                    <i class="bi bi-image me-1"></i>
                                    Photo de profil
                                </label>

                                <div class="photo-upload">

                                    <input type="file" name="photo" id="userPhotoInput" class="photo-input-hidden"
                                        accept="image/jpeg,image/png,image/webp">

                                    <div class="photo-upload-inner">

                                        <div class="photo-upload-icon">
                                            <i class="bi bi-cloud-arrow-up"></i>
                                        </div>

                                        <div class="photo-upload-text">
                                            <strong>Importer une photo</strong>
                                            <span>JPG, PNG ou WEBP — maximum 2 Mo</span>
                                        </div>

                                        <label for="userPhotoInput" class="photo-select-btn mb-0">
                                            <i class="bi bi-folder2-open"></i>
                                            Parcourir
                                        </label>

                                    </div>

                                    <div class="photo-file-name" id="photoFileName">
                                        <i class="bi bi-image"></i>
                                        Aucune nouvelle photo sélectionnée
                                    </div>

                                </div>

                                @error('photo')
                                    <div class="text-danger small mt-2">
                                        <i class="bi bi-exclamation-circle me-1"></i>
                                        {{ $message }}
                                    </div>
                                @enderror

                            </div>

                        </div>
                    </div>

                    {{-- STATUT --}}
                    <div class="premium-card">
                        <div class="premium-card-body">

                            <div class="d-flex align-items-center gap-2 mb-3">
                                <div class="section-icon green">
                                    <i class="bi bi-toggle2-on"></i>
                                </div>

                                <div>
                                    <div class="section-title">État du compte</div>
                                    <div class="section-subtitle">Disponibilité du compte utilisateur</div>
                                </div>
                            </div>

                            <label class="form-label">Statut du compte</label>

                            <select name="statut" class="form-select" required>
                                <option value="1" @selected(old('statut', (string) (int) $user->statut) == '1')>
                                    Actif
                                </option>

                                <option value="0" @selected(old('statut', (string) (int) $user->statut) == '0')>
                                    Inactif
                                </option>
                            </select>

                            <div class="status-panel mt-3">
                                <div class="d-flex align-items-center mb-1">
                                    <span class="status-dot"></span>
                                    <span class="fw-semibold small text-dark">Statut administratif</span>
                                </div>

                                <div class="status-help">
                                    Ce statut indique si le compte est déclaré actif ou inactif dans EduManage.
                                </div>
                            </div>

                        </div>
                    </div>

                    {{-- RÔLES --}}
                    <div class="premium-card">
                        <div class="premium-card-body">

                            <div class="d-flex align-items-center gap-2 mb-3">
                                <div class="section-icon">
                                    <i class="bi bi-shield-check"></i>
                                </div>

                                <div>
                                    <div class="section-title">Rôles & permissions</div>
                                    <div class="section-subtitle">Accès attribués au compte</div>
                                </div>
                            </div>

                            @forelse($user->getRoleNames() as $role)
                                <span class="role-badge">
                                    <i class="bi bi-shield-fill-check"></i>
                                    {{ $role }}
                                </span>
                            @empty
                                <span class="badge bg-secondary rounded-pill px-3 py-2">
                                    Aucun rôle attribué
                                </span>
                            @endforelse

                            <div class="role-info mt-3">
                                <i class="bi bi-info-circle me-1"></i>
                                Les rôles et permissions existants sont conservés lors de cette modification.
                            </div>

                        </div>
                    </div>

                </div>

                {{-- COLONNE DROITE --}}
                <div class="col-lg-8">

                    {{-- INFORMATIONS PERSONNELLES --}}
                    <div class="premium-card">

                        <div class="premium-card-header">
                            <div class="d-flex align-items-center gap-3">

                                <div class="section-icon">
                                    <i class="bi bi-person-vcard"></i>
                                </div>

                                <div>
                                    <div class="section-title">Informations personnelles</div>
                                    <p class="section-subtitle">
                                        Identité et coordonnées de l'utilisateur.
                                    </p>
                                </div>

                            </div>
                        </div>

                        <div class="premium-card-body">

                            <div class="row g-3">

                                {{-- NOM --}}
                                <div class="col-md-6">
                                    <label class="form-label">
                                        Nom complet <span class="text-danger">*</span>
                                    </label>

                                    <input type="text" name="name" class="form-control"
                                        value="{{ old('name', $user->name) }}" placeholder="Nom et prénom" required>
                                </div>

                                {{-- SEXE --}}
                                <div class="col-md-6">
                                    <label class="form-label">Sexe</label>

                                    <select name="sexe" class="form-select">
                                        <option value="">Sélectionner</option>

                                        <option value="Masculin" @selected(old('sexe', $user->sexe) == 'Masculin')>
                                            Masculin
                                        </option>

                                        <option value="Féminin" @selected(old('sexe', $user->sexe) == 'Féminin')>
                                            Féminin
                                        </option>
                                    </select>
                                </div>

                                {{-- DATE --}}
                                <div class="col-md-6">
                                    <label class="form-label">Date de naissance</label>

                                    <input type="date" name="date_naissance" class="form-control"
                                        value="{{ old('date_naissance', $user->date_naissance?->format('Y-m-d')) }}">
                                </div>

                                {{-- TELEPHONE --}}
                                <div class="col-md-6">
                                    <label class="form-label">Téléphone</label>

                                    <input type="text" name="telephone" class="form-control"
                                        value="{{ old('telephone', $user->telephone) }}"
                                        placeholder="Ex. : 034 XX XXX XX">
                                </div>

                                {{-- ADRESSE --}}
                                <div class="col-12">
                                    <label class="form-label">Adresse</label>

                                    <textarea name="adresse" class="form-control" rows="3" placeholder="Adresse complète">{{ old('adresse', $user->adresse) }}</textarea>
                                </div>

                                {{-- FONCTION --}}
                                <div class="col-12">
                                    <label class="form-label">Fonction</label>

                                    <input type="text" name="fonction" class="form-control"
                                        value="{{ old('fonction', $user->fonction) }}"
                                        placeholder="Ex. : Directeur, Enseignant, Secrétaire...">
                                </div>

                            </div>

                        </div>
                    </div>

                    {{-- CONNEXION ET SÉCURITÉ --}}
                    <div class="premium-card">

                        <div class="premium-card-header">
                            <div class="d-flex align-items-center gap-3">

                                <div class="section-icon teal">
                                    <i class="bi bi-lock"></i>
                                </div>

                                <div>
                                    <div class="section-title">Connexion & sécurité</div>
                                    <p class="section-subtitle">
                                        Adresse e-mail et gestion du mot de passe.
                                    </p>
                                </div>

                            </div>
                        </div>

                        <div class="premium-card-body">

                            {{-- EMAIL --}}
                            <div class="mb-4">

                                <label class="form-label">
                                    Adresse e-mail <span class="text-danger">*</span>
                                </label>

                                <div class="email-group">
                                    <span class="email-icon">
                                        <i class="bi bi-envelope"></i>
                                    </span>

                                    <input type="email" name="email" class="form-control"
                                        value="{{ old('email', $user->email) }}" required>
                                </div>

                            </div>

                            <div class="security-notice mb-4">
                                <i class="bi bi-shield-lock-fill me-1"></i>
                                <strong>Modification sécurisée du mot de passe.</strong>
                                Laissez les deux champs vides si vous ne souhaitez pas changer le mot de passe.
                                Pour le modifier, saisissez le nouveau mot de passe et confirmez-le.
                            </div>

                            {{-- NOUVEAU MOT DE PASSE --}}
                            <div class="mb-3">

                                <label class="form-label">
                                    <i class="bi bi-lock-fill me-1"></i>
                                    Nouveau mot de passe
                                    <span class="password-optional">(facultatif)</span>
                                </label>

                                <div class="password-field">

                                    <input type="password" name="password" id="password" class="form-control"
                                        minlength="8" autocomplete="new-password"
                                        placeholder="Saisir le nouveau mot de passe">

                                    <button type="button" class="password-toggle"
                                        onclick="togglePassword('password', 'iconPassword')"
                                        title="Afficher ou masquer le mot de passe"
                                        aria-label="Afficher ou masquer le mot de passe">

                                        <i class="bi bi-eye" id="iconPassword"></i>

                                    </button>

                                </div>

                                @error('password')
                                    <div class="text-danger small mt-2">
                                        <i class="bi bi-exclamation-circle me-1"></i>
                                        {{ $message }}
                                    </div>
                                @enderror

                            </div>

                            {{-- CONFIRMATION --}}
                            <div class="mb-2">

                                <label class="form-label">
                                    <i class="bi bi-check2-circle me-1"></i>
                                    Confirmation du nouveau mot de passe
                                </label>

                                <div class="password-field">

                                    <input type="password" name="password_confirmation" id="password_confirmation"
                                        class="form-control" minlength="8" autocomplete="new-password"
                                        placeholder="Répéter le nouveau mot de passe">

                                    <button type="button" class="password-toggle"
                                        onclick="togglePassword('password_confirmation', 'iconConfirmation')"
                                        title="Afficher ou masquer la confirmation"
                                        aria-label="Afficher ou masquer la confirmation">

                                        <i class="bi bi-eye" id="iconConfirmation"></i>

                                    </button>

                                </div>

                            </div>

                            <hr class="security-divider">

                            <div class="small text-muted">
                                <i class="bi bi-info-circle me-1"></i>
                                Le nouveau mot de passe doit contenir au minimum 8 caractères.
                                S'il est laissé vide, le mot de passe actuel sera conservé.
                            </div>

                        </div>
                    </div>

                    {{-- ACTIONS --}}
                    <div class="action-card">
                        <div class="p-3 p-md-4 d-flex flex-wrap justify-content-between align-items-center gap-3">

                            <div class="small text-muted">
                                <i class="bi bi-pencil-square me-1"></i>
                                Vérifiez les informations avant d'enregistrer.
                            </div>

                            <div class="d-flex flex-wrap gap-2">

                                <a href="{{ route('config.users.list') }}" class="btn-cancel">
                                    <i class="bi bi-x-lg me-1"></i>
                                    Annuler
                                </a>

                                <button type="submit" class="btn-save">
                                    <i class="bi bi-check2-circle me-1"></i>
                                    Enregistrer les modifications
                                </button>

                            </div>

                        </div>
                    </div>

                </div>

            </div>

        </form>

    </div>

    {{-- JAVASCRIPT --}}
    <script>
        /* Afficher / masquer les mots de passe */
        function togglePassword(inputId, iconId) {
            const input = document.getElementById(inputId);
            const icon = document.getElementById(iconId);

            if (!input || !icon) return;

            const afficher = input.type === 'password';

            input.type = afficher ? 'text' : 'password';

            icon.classList.toggle('bi-eye', !afficher);
            icon.classList.toggle('bi-eye-slash', afficher);
        }

        /* Aperçu de la photo et nom du fichier */
        document.addEventListener('DOMContentLoaded', function() {

            const photoInput = document.getElementById('userPhotoInput');
            const photoPreview = document.getElementById('userPhotoPreview');
            const photoFileName = document.getElementById('photoFileName');

            if (photoInput && photoPreview) {

                photoInput.addEventListener('change', function(event) {

                    const file = event.target.files[0];

                    if (!file) {
                        return;
                    }

                    const formatsAutorises = [
                        'image/jpeg',
                        'image/png',
                        'image/webp'
                    ];

                    if (!formatsAutorises.includes(file.type)) {
                        alert('Veuillez sélectionner une image JPG, PNG ou WEBP.');
                        photoInput.value = '';
                        photoFileName.innerHTML =
                            '<i class="bi bi-image"></i> Aucune nouvelle photo sélectionnée';
                        return;
                    }

                    if (file.size > 2 * 1024 * 1024) {
                        alert('La photo ne doit pas dépasser 2 Mo.');
                        photoInput.value = '';
                        photoFileName.innerHTML =
                            '<i class="bi bi-image"></i> Aucune nouvelle photo sélectionnée';
                        return;
                    }

                    const reader = new FileReader();

                    reader.onload = function(e) {
                        photoPreview.src = e.target.result;
                    };

                    reader.readAsDataURL(file);

                    if (photoFileName) {
                        photoFileName.innerHTML =
                            '<i class="bi bi-check-circle-fill"></i> ' + file.name;
                    }
                });
            }
        });
    </script>

    {{-- POPUP DE CONFIRMATION --}}
    @if (session('success'))
        <div id="successModal" class="success-overlay">

            <div class="success-box">

                <div class="success-icon">
                    <i class="bi bi-check-lg"></i>
                </div>

                <h3>Succès !</h3>

                <p>{{ session('success') }}</p>

                <button type="button" class="success-btn" onclick="closeSuccessModal()">
                    OK
                </button>

            </div>

        </div>

        <style>
            .success-overlay {
                position: fixed;
                inset: 0;
                background: rgba(15, 23, 42, .68);
                backdrop-filter: blur(5px);
                display: flex;
                justify-content: center;
                align-items: center;
                z-index: 99999;
                padding: 15px;
            }

            .success-box {
                background: #fff;
                width: 400px;
                max-width: 100%;
                padding: 35px 30px;
                border-radius: 18px;
                text-align: center;
                box-shadow: 0 20px 60px rgba(0, 0, 0, .25);
                animation: successScale .3s ease;
            }

            .success-icon {
                width: 72px;
                height: 72px;
                margin: 0 auto 15px;
                border-radius: 50%;
                background: #e8f8ef;
                color: #16a34a;
                display: flex;
                align-items: center;
                justify-content: center;
                font-size: 38px;
            }

            .success-box h3 {
                color: #1e293b;
                font-size: 23px;
                font-weight: 800;
                margin-bottom: 10px;
            }

            .success-box p {
                color: #64748b;
                font-size: 14px;
                margin-bottom: 24px;
            }

            .success-btn {
                background: #16a34a;
                color: white;
                border: none;
                padding: 11px 35px;
                border-radius: 9px;
                font-weight: 700;
                cursor: pointer;
            }

            .success-btn:hover {
                background: #15803d;
            }

            @keyframes successScale {
                from {
                    transform: scale(.85);
                    opacity: 0;
                }

                to {
                    transform: scale(1);
                    opacity: 1;
                }
            }
        </style>

        <script>
            function closeSuccessModal() {
                const modal = document.getElementById('successModal');

                if (modal) {
                    modal.style.opacity = '0';
                    modal.style.transition = 'opacity .3s ease';

                    setTimeout(function() {
                        modal.remove();
                    }, 300);
                }
            }
        </script>
    @endif

@endsection
