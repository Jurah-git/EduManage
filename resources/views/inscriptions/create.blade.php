@extends('layouts.app')

@section('content')

    <style>
        /* =========================================================
           INSCRIPTIONS — CREATE — ULTRA PRO PREMIUM
        ========================================================= */

        .ins-create {
            --ins-primary: #2563eb;
            --ins-primary-dark: #1d4ed8;
            --ins-gold: #f2cc70;
            --ins-bg: #f4f7fc;
            --ins-card: #ffffff;
            --ins-border: #e5eaf2;
            --ins-text: #17243b;
            --ins-muted: #718096;
            --ins-soft: #f7f9fd;
            --ins-input: #ffffff;
            --ins-input-border: #dce4ef;
            --ins-shadow: 0 8px 28px rgba(15, 35, 70, .055);
            padding: 24px;
            min-height: 100vh;
            color: var(--ins-text);
            background: var(--ins-bg);
        }

        .ins-create * {
            box-sizing: border-box;
        }

        /* HEADER */

        .ins-create-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            gap: 18px;
            flex-wrap: wrap;
            margin-bottom: 22px;
        }

        .ins-create-eyebrow {
            display: inline-flex;
            align-items: center;
            gap: 8px;
            color: var(--ins-primary);
            font-size: 10px;
            font-weight: 900;
            letter-spacing: 1.5px;
            text-transform: uppercase;
            margin-bottom: 8px;
        }

        .ins-create-eyebrow::before {
            content: '';
            width: 23px;
            height: 2px;
            border-radius: 5px;
            background: var(--ins-gold);
        }

        .ins-create-header h2 {
            color: var(--ins-text);
            font-size: 27px;
            font-weight: 900;
            letter-spacing: -.7px;
            margin: 0 0 6px;
        }

        .ins-create-header p {
            color: var(--ins-muted);
            font-size: 13px;
            margin: 0;
        }

        .ins-back-btn {
            display: inline-flex;
            align-items: center;
            gap: 9px;
            padding: 11px 16px;
            border: 1px solid var(--ins-border);
            border-radius: 11px;
            background: var(--ins-card);
            color: var(--ins-text) !important;
            text-decoration: none !important;
            font-size: 12px;
            font-weight: 800;
            transition: .2s;
        }

        .ins-back-btn:hover {
            border-color: var(--ins-primary);
            color: var(--ins-primary) !important;
            transform: translateY(-2px);
        }

        /* HERO */

        .ins-create-banner {
            position: relative;
            display: flex;
            align-items: center;
            gap: 19px;
            padding: 25px 27px;
            margin-bottom: 21px;
            overflow: hidden;
            border-radius: 17px;
            color: white;
            background: linear-gradient(115deg, #0b1933 0%, #173d78 55%, #2563eb 100%);
            box-shadow: 0 12px 28px rgba(19, 55, 110, .16);
        }

        .ins-create-banner::before,
        .ins-create-banner::after {
            content: '';
            position: absolute;
            border: 1px solid rgba(255, 255, 255, .09);
            border-radius: 50%;
            pointer-events: none;
        }

        .ins-create-banner::before {
            width: 220px;
            height: 220px;
            right: 7%;
            top: -135px;
        }

        .ins-create-banner::after {
            width: 150px;
            height: 150px;
            right: 17%;
            bottom: -115px;
        }

        .ins-create-banner-icon {
            position: relative;
            z-index: 1;
            width: 59px;
            height: 59px;
            display: flex;
            align-items: center;
            justify-content: center;
            flex-shrink: 0;
            border: 1px solid rgba(255, 255, 255, .2);
            border-radius: 16px;
            background: rgba(255, 255, 255, .12);
            font-size: 27px;
        }

        .ins-create-banner-content {
            position: relative;
            z-index: 1;
        }

        .ins-create-banner h4 {
            font-size: 17px;
            font-weight: 900;
            margin: 0 0 6px;
        }

        .ins-create-banner p {
            color: rgba(255, 255, 255, .78);
            font-size: 12px;
            line-height: 1.6;
            margin: 0;
            max-width: 650px;
        }

        /* ANNÉE SCOLAIRE */

        .ins-year-card {
            display: flex;
            justify-content: space-between;
            align-items: center;
            gap: 15px;
            flex-wrap: wrap;
            padding: 17px 20px;
            margin-bottom: 21px;
            border: 1px solid var(--ins-border);
            border-radius: 14px;
            background: var(--ins-card);
            box-shadow: var(--ins-shadow);
        }

        .ins-year-label {
            display: flex;
            align-items: center;
            gap: 13px;
        }

        .ins-year-icon {
            width: 45px;
            height: 45px;
            display: flex;
            align-items: center;
            justify-content: center;
            border-radius: 13px;
            background: #edf4ff;
            color: #2563eb;
            font-size: 20px;
        }

        .ins-year-label small {
            display: block;
            color: var(--ins-muted);
            font-size: 10px;
            font-weight: 900;
            letter-spacing: .8px;
            margin-bottom: 4px;
        }

        .ins-year-label strong {
            color: var(--ins-text);
            font-size: 14px;
            font-weight: 900;
        }

        .ins-year-status {
            display: inline-flex;
            align-items: center;
            gap: 7px;
            padding: 7px 12px;
            border-radius: 30px;
            background: #eafaf2;
            color: #07834d;
            font-size: 10px;
            font-weight: 900;
        }

        /* ALERTES */

        .ins-validation-alert {
            border-radius: 12px;
            margin-bottom: 20px;
            font-size: 13px;
        }

        .ins-validation-alert ul {
            padding-left: 20px;
        }

        /* LAYOUT */

        .ins-create-layout {
            display: grid;
            grid-template-columns: minmax(0, 1fr) 310px;
            gap: 22px;
            align-items: start;
        }

        .ins-create-main {
            display: flex;
            flex-direction: column;
            gap: 19px;
            min-width: 0;
        }

        /* CARTES */

        .ins-create-card,
        .ins-summary-card {
            background: var(--ins-card);
            border: 1px solid var(--ins-border);
            border-radius: 15px;
            overflow: hidden;
            box-shadow: var(--ins-shadow);
        }

        .ins-create-card-header {
            display: flex;
            align-items: center;
            gap: 13px;
            padding: 18px 21px;
            border-bottom: 1px solid var(--ins-border);
            background: var(--ins-soft);
        }

        .ins-create-section-icon {
            width: 43px;
            height: 43px;
            display: flex;
            align-items: center;
            justify-content: center;
            flex-shrink: 0;
            border-radius: 12px;
            font-size: 19px;
        }

        .ins-section-blue {
            color: #2563eb;
            background: #eaf2ff;
        }

        .ins-section-purple {
            color: #7c3aed;
            background: #f2edff;
        }

        .ins-section-orange {
            color: #ea580c;
            background: #fff2e7;
        }

        .ins-create-card-header h5 {
            color: var(--ins-text);
            font-size: 14px;
            font-weight: 900;
            margin: 0 0 4px;
        }

        .ins-create-card-header p {
            color: var(--ins-muted);
            font-size: 11px;
            margin: 0;
        }

        .ins-create-card-body {
            padding: 22px;
        }

        /* FORMULAIRE */

        .ins-create-grid {
            display: grid;
            grid-template-columns: repeat(2, minmax(0, 1fr));
            gap: 18px;
        }

        .ins-create-field {
            min-width: 0;
        }

        .ins-create-field.full {
            grid-column: 1 / -1;
        }

        .ins-create-field label {
            display: block;
            color: var(--ins-text);
            font-size: 11px;
            font-weight: 900;
            margin-bottom: 8px;
        }

        .ins-required {
            color: #ef4444;
        }

        .ins-create-input,
        .ins-create-select,
        .ins-create-textarea {
            width: 100%;
            border: 1px solid var(--ins-input-border);
            border-radius: 10px;
            background: var(--ins-input);
            color: var(--ins-text);
            outline: none;
            font-family: inherit;
            font-size: 12px;
            transition: .2s;
        }

        .ins-create-input,
        .ins-create-select {
            height: 45px;
            padding: 0 13px;
        }

        .ins-create-textarea {
            min-height: 115px;
            padding: 13px;
            resize: vertical;
        }

        .ins-create-input:focus,
        .ins-create-select:focus,
        .ins-create-textarea:focus {
            border-color: var(--ins-primary);
            box-shadow: 0 0 0 3px rgba(37, 99, 235, .10);
        }

        .ins-create-input[readonly] {
            background: var(--ins-soft);
            cursor: not-allowed;
        }

        .ins-create-input.is-invalid,
        .ins-create-select.is-invalid,
        .ins-create-textarea.is-invalid {
            border-color: #ef4444;
        }

        .ins-field-help {
            color: var(--ins-muted);
            font-size: 10px;
            margin-top: 6px;
        }

        .ins-field-error {
            color: #dc2626;
            font-size: 11px;
            font-weight: 700;
            margin-top: 6px;
        }

        /* NOTE */

        .ins-student-note {
            display: flex;
            align-items: flex-start;
            gap: 10px;
            padding: 12px 14px;
            border: 1px dashed var(--ins-border);
            border-radius: 10px;
            background: var(--ins-soft);
            color: var(--ins-muted);
            font-size: 11px;
            line-height: 1.7;
        }

        .ins-student-note strong {
            color: var(--ins-text);
        }

        /* TYPE AUTOMATIQUE */

        .ins-type-options {
            display: grid;
            grid-template-columns: 1fr;
            gap: 12px;
        }

        .ins-type-option {
            position: relative;
        }

        .ins-type-option label {
            display: block;
            height: 100%;
            padding: 15px;
            margin: 0;
            border: 1px solid var(--ins-border);
            border-radius: 12px;
            background: var(--ins-soft);
            cursor: default;
        }

        .ins-type-option strong {
            display: block;
            color: var(--ins-text);
            font-size: 13px;
            margin-bottom: 5px;
        }

        .ins-type-option span {
            color: var(--ins-muted);
            font-size: 11px;
            font-weight: 500;
        }

        #type_inscription_auto {
            padding: 15px;
            border: 1px solid var(--ins-border);
            border-radius: 12px;
            background: var(--ins-soft);
        }

        /* ÉLÈVE SÉLECTIONNÉ */

        .ins-selected-student {
            display: flex;
            align-items: center;
            gap: 15px;
            flex-wrap: wrap;
            padding: 17px;
            border: 1px solid #dbe8fb;
            border-radius: 13px;
            background: #f4f8ff;
        }

        .ins-selected-avatar {
            width: 61px;
            height: 61px;
            display: flex;
            align-items: center;
            justify-content: center;
            flex-shrink: 0;
            overflow: hidden;
            border: 3px solid white;
            border-radius: 50%;
            background: #dcecff;
            color: #2469a8;
            box-shadow: 0 3px 10px rgba(15, 23, 42, .1);
            font-size: 23px;
            font-weight: 900;
        }

        .ins-selected-avatar img {
            width: 100%;
            height: 100%;
            object-fit: cover;
        }

        .ins-selected-info {
            flex: 1;
            min-width: 140px;
        }

        .ins-selected-info strong {
            display: block;
            color: #1e293b;
            font-size: 14px;
            font-weight: 900;
            margin-bottom: 5px;
        }

        .ins-selected-info span {
            color: #64748b;
            font-size: 11px;
        }

        .ins-change-student {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 7px;
            padding: 11px 15px;
            border: 0;
            border-radius: 10px;
            background: linear-gradient(135deg, #2563eb, #1d4ed8);
            color: white;
            font-size: 11px;
            font-weight: 900;
            cursor: pointer;
            transition: .2s;
        }

        .ins-change-student:hover {
            transform: translateY(-2px);
            box-shadow: 0 5px 13px rgba(37, 99, 235, .2);
        }

        /* RÉCAPITULATIF */

        .ins-create-summary {
            position: sticky;
            top: 20px;
        }

        .ins-summary-header {
            padding: 19px;
            border-bottom: 1px solid var(--ins-border);
            background: var(--ins-soft);
        }

        .ins-summary-header h5 {
            color: var(--ins-text);
            font-size: 14px;
            font-weight: 900;
            margin: 0;
        }

        .ins-summary-header p {
            color: var(--ins-muted);
            font-size: 11px;
            margin: 5px 0 0;
        }

        .ins-summary-body {
            padding: 19px;
        }

        .ins-summary-row {
            display: flex;
            justify-content: space-between;
            align-items: flex-start;
            gap: 12px;
            margin-bottom: 16px;
            font-size: 11px;
        }

        .ins-summary-row span {
            color: var(--ins-muted);
        }

        .ins-summary-row strong {
            color: var(--ins-text);
            text-align: right;
            font-weight: 900;
            max-width: 60%;
        }

        .ins-summary-divider {
            border: 0;
            border-top: 1px dashed var(--ins-border);
            margin: 17px 0;
        }

        .ins-summary-total {
            display: flex;
            justify-content: space-between;
            align-items: center;
            gap: 10px;
            padding: 14px;
            border: 1px solid var(--ins-border);
            border-radius: 11px;
            background: var(--ins-soft);
        }

        .ins-summary-total span {
            color: var(--ins-muted);
            font-size: 11px;
            font-weight: 800;
        }

        .ins-summary-total strong {
            color: var(--ins-text);
            font-size: 16px;
            font-weight: 900;
        }

        /* ACTIONS */

        .ins-create-actions {
            display: flex;
            flex-direction: column;
            gap: 10px;
            margin-top: 19px;
        }

        .ins-submit-btn {
            width: 100%;
            min-height: 46px;
            border: 0;
            border-radius: 10px;
            background: linear-gradient(135deg, #2563eb, #1d4ed8);
            color: white;
            font-size: 12px;
            font-weight: 900;
            cursor: pointer;
            box-shadow: 0 5px 14px rgba(37, 99, 235, .18);
            transition: .2s;
        }

        .ins-submit-btn:hover:not(:disabled) {
            transform: translateY(-2px);
            box-shadow: 0 8px 18px rgba(37, 99, 235, .25);
        }

        .ins-submit-btn:disabled {
            opacity: .5;
            cursor: not-allowed;
        }

        .ins-cancel-btn {
            display: flex;
            align-items: center;
            justify-content: center;
            min-height: 43px;
            border: 1px solid var(--ins-border);
            border-radius: 10px;
            background: var(--ins-card);
            color: var(--ins-muted) !important;
            text-decoration: none !important;
            font-size: 11px;
            font-weight: 900;
            transition: .2s;
        }

        .ins-cancel-btn:hover {
            border-color: var(--ins-primary);
            color: var(--ins-primary) !important;
        }

        /* MODALE */

        .ins-eleve-modal {
            overflow: hidden;
            border: 1px solid var(--ins-border);
            border-radius: 17px;
            background: var(--ins-card);
            box-shadow: 0 20px 65px rgba(0, 0, 0, .2);
        }

        .ins-modal-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            padding: 21px 24px;
            border: 0;
            color: white;
            background: linear-gradient(115deg, #0b1933, #17447f, #2563eb);
        }

        .ins-modal-header h5 {
            font-size: 15px;
            font-weight: 900;
            margin: 0 0 5px;
        }

        .ins-modal-header p {
            color: rgba(255, 255, 255, .75);
            font-size: 11px;
            margin: 0;
        }

        .ins-eleve-modal .modal-body {
            padding: 21px;
            background: var(--ins-card);
        }

        .ins-modal-search {
            display: flex;
            align-items: center;
            gap: 12px;
            padding: 0 14px;
            margin-bottom: 18px;
            border: 1px solid var(--ins-input-border);
            border-radius: 11px;
            background: var(--ins-soft);
            transition: .2s;
        }

        .ins-modal-search:focus-within {
            border-color: var(--ins-primary);
            box-shadow: 0 0 0 3px rgba(37, 99, 235, .09);
        }

        .ins-modal-search span {
            color: var(--ins-muted);
            font-size: 17px;
        }

        .ins-modal-search input {
            width: 100%;
            height: 46px;
            border: 0;
            outline: none;
            background: transparent;
            color: var(--ins-text);
            font-size: 12px;
        }

        .ins-eleve-table {
            width: 100%;
            min-width: 850px;
            border-collapse: separate;
            border-spacing: 0 7px;
            margin-bottom: 0;
        }

        .ins-eleve-table thead th {
            padding: 13px 14px;
            border: 0;
            background: var(--ins-soft);
            color: var(--ins-muted);
            font-size: 10px;
            font-weight: 900;
            letter-spacing: .5px;
            text-transform: uppercase;
            white-space: nowrap;
        }

        .ins-eleve-row {
            cursor: pointer;
            background: var(--ins-card);
            outline: 2px solid transparent;
            outline-offset: -2px;
            transition: .2s;
        }

        .ins-eleve-row td {
            padding: 12px 14px;
            border-top: 1px solid var(--ins-border);
            border-bottom: 1px solid var(--ins-border);
            color: var(--ins-text);
            font-size: 11px;
            transition: .2s;
        }

        .ins-eleve-row td:first-child {
            border-left: 1px solid var(--ins-border);
            border-radius: 10px 0 0 10px;
        }

        .ins-eleve-row td:last-child {
            border-right: 1px solid var(--ins-border);
            border-radius: 0 10px 10px 0;
        }

        .ins-eleve-row strong {
            color: var(--ins-text);
            font-weight: 900;
        }

        .ins-eleve-row:hover {
            outline-color: #4389d8;
            background: #edf5ff;
            box-shadow: 0 4px 14px rgba(37, 99, 235, .10);
            transform: translateY(-1px);
        }

        .ins-eleve-row:hover td {
            background: #edf5ff;
            color: #174d83;
        }

        .ins-eleve-row:focus {
            outline: 2px solid var(--ins-primary);
        }

        .ins-modal-avatar {
            width: 43px;
            height: 43px;
            display: block;
            border: 2px solid white;
            border-radius: 50%;
            object-fit: cover;
            box-shadow: 0 2px 7px rgba(15, 23, 42, .12);
        }

        .ins-modal-initial {
            display: flex;
            align-items: center;
            justify-content: center;
            background: linear-gradient(135deg, #dbeafe, #bfdbfe);
            color: #1d4ed8;
            font-size: 16px;
            font-weight: 900;
        }

        .ins-eleve-modal .modal-footer {
            padding: 14px 21px;
            border-top: 1px solid var(--ins-border);
            background: var(--ins-soft);
        }

        .ins-eleve-modal .modal-footer .text-muted {
            color: var(--ins-muted) !important;
            font-size: 11px;
        }

        /* =========================================================
           THÈME SOMBRE
        ========================================================= */

        html[data-app-theme="dark"] .ins-create {
            --ins-bg: #101a2c;
            --ins-card: #182338;
            --ins-border: #2b3a52;
            --ins-text: #e5edf8;
            --ins-muted: #94a3b8;
            --ins-soft: #1b2940;
            --ins-input: #111c30;
            --ins-input-border: #34445e;
            --ins-shadow: 0 6px 20px rgba(0, 0, 0, .15);
        }

        html[data-app-theme="dark"] .ins-create-header h2,
        html[data-app-theme="dark"] .ins-create-card-header h5,
        html[data-app-theme="dark"] .ins-summary-header h5,
        html[data-app-theme="dark"] .ins-summary-row strong,
        html[data-app-theme="dark"] .ins-year-label strong {
            color: #edf4ff;
        }

        html[data-app-theme="dark"] .ins-back-btn {
            background: #1b2940;
            border-color: #34445e;
            color: #dce6f4 !important;
        }

        html[data-app-theme="dark"] .ins-year-icon {
            background: #203653;
            color: #60a5fa;
        }

        html[data-app-theme="dark"] .ins-year-status {
            background: #15372f;
            color: #4ade80;
        }

        html[data-app-theme="dark"] .ins-section-blue {
            background: #203653;
            color: #60a5fa;
        }

        html[data-app-theme="dark"] .ins-section-purple {
            background: #30284b;
            color: #c4b5fd;
        }

        html[data-app-theme="dark"] .ins-section-orange {
            background: #493126;
            color: #fdba74;
        }

        html[data-app-theme="dark"] .ins-create-input,
        html[data-app-theme="dark"] .ins-create-select,
        html[data-app-theme="dark"] .ins-create-textarea {
            color: #e2e8f0;
        }

        html[data-app-theme="dark"] .ins-create-input::placeholder,
        html[data-app-theme="dark"] .ins-create-textarea::placeholder,
        html[data-app-theme="dark"] .ins-modal-search input::placeholder {
            color: #71839c;
        }

        html[data-app-theme="dark"] .ins-create-input[readonly] {
            background: #1c2b43;
            color: #a9bdd6;
        }

        html[data-app-theme="dark"] .ins-create-select option {
            background: #111c30;
            color: #e2e8f0;
        }

        html[data-app-theme="dark"] .ins-student-note {
            background: #1b2940;
            border-color: #34445e;
            color: #a7b7cc;
        }

        html[data-app-theme="dark"] .ins-student-note strong {
            color: #dce8f8;
        }

        html[data-app-theme="dark"] .ins-selected-student {
            background: #1b2b43;
            border-color: #334b69;
        }

        html[data-app-theme="dark"] .ins-selected-avatar {
            background: #254264;
            color: #93c5fd;
            border-color: #34445e;
        }

        html[data-app-theme="dark"] .ins-selected-info strong {
            color: #e6eef9;
        }

        html[data-app-theme="dark"] .ins-selected-info span {
            color: #95a9c3;
        }

        html[data-app-theme="dark"] #type_inscription_auto {
            background: #1b2940;
            border-color: #34445e;
        }

        html[data-app-theme="dark"] #type_inscription_titre {
            color: #e5edf8;
        }

        html[data-app-theme="dark"] #type_inscription_description {
            color: #95a9c3;
        }

        html[data-app-theme="dark"] .ins-summary-total {
            background: #111c30;
            border-color: #2b3a52;
        }

        html[data-app-theme="dark"] .ins-cancel-btn {
            background: #1b2940;
            border-color: #34445e;
            color: #aebed2 !important;
        }

        html[data-app-theme="dark"] .ins-validation-alert {
            background: #3b202b;
            border-color: #713343;
            color: #fecdd3;
        }

        html[data-app-theme="dark"] .ins-create .alert-warning {
            background: #3b3220;
            border-color: #66502b;
            color: #fcd38b;
        }

        html[data-app-theme="dark"] .ins-create .alert-danger {
            background: #3b202b;
            border-color: #713343;
            color: #fecdd3;
        }

        html[data-app-theme="dark"] #modalSelectionEleve .ins-eleve-modal {
            background: #182338;
            border-color: #2b3a52;
        }

        html[data-app-theme="dark"] #modalSelectionEleve .modal-body {
            background: #141f33;
        }

        html[data-app-theme="dark"] #modalSelectionEleve .ins-modal-search {
            background: #111c30;
            border-color: #33445e;
        }

        html[data-app-theme="dark"] #modalSelectionEleve .ins-modal-search input {
            color: #e2e8f0;
        }

        html[data-app-theme="dark"] #modalSelectionEleve .ins-eleve-table thead th {
            background: #202d43;
            color: #9fb1c8;
        }

        html[data-app-theme="dark"] #modalSelectionEleve .ins-eleve-row {
            background: #182338;
        }

        html[data-app-theme="dark"] #modalSelectionEleve .ins-eleve-row td {
            background: #182338;
            color: #cbd5e1;
            border-color: #2b3a52;
        }

        html[data-app-theme="dark"] #modalSelectionEleve .ins-eleve-row strong {
            color: #e5edf8;
        }

        html[data-app-theme="dark"] #modalSelectionEleve .ins-eleve-row:hover,
        html[data-app-theme="dark"] #modalSelectionEleve .ins-eleve-row:hover td {
            background: #233651;
            color: #dbeafe;
        }

        html[data-app-theme="dark"] #modalSelectionEleve .ins-modal-avatar {
            border-color: #34445e;
        }

        html[data-app-theme="dark"] #modalSelectionEleve .ins-modal-initial {
            background: linear-gradient(135deg, #254264, #315b83);
            color: #bfdbfe;
        }

        html[data-app-theme="dark"] #modalSelectionEleve .badge.bg-primary {
            background: #254c79 !important;
            color: #bfdbfe;
        }

        html[data-app-theme="dark"] #modalSelectionEleve .badge.bg-dark {
            background: #334155 !important;
            color: #e2e8f0;
        }

        html[data-app-theme="dark"] #modalSelectionEleve .badge.bg-secondary {
            background: #3b4b63 !important;
            color: #dbeafe;
        }

        /* =========================================================
           ULTRA PRO
        ========================================================= */

        html[data-app-theme="ultra-pro"] .ins-create {
            --ins-bg: #0b1220;
            --ins-card: #151f32;
            --ins-border: #293951;
            --ins-text: #eaf0fa;
            --ins-muted: #91a2bb;
            --ins-soft: #1b2940;
            --ins-input: #101a2b;
            --ins-input-border: #34465f;
            --ins-shadow: 0 8px 28px rgba(0, 0, 0, .2);
        }

        html[data-app-theme="ultra-pro"] .ins-create-header h2,
        html[data-app-theme="ultra-pro"] .ins-create-card-header h5,
        html[data-app-theme="ultra-pro"] .ins-summary-header h5,
        html[data-app-theme="ultra-pro"] .ins-summary-row strong {
            color: #edf4ff;
        }

        html[data-app-theme="ultra-pro"] .ins-create-card-header,
        html[data-app-theme="ultra-pro"] .ins-summary-header {
            background: #1b2940;
        }

        html[data-app-theme="ultra-pro"] .ins-selected-student {
            background: #1b2b43;
            border-color: #334b69;
        }

        html[data-app-theme="ultra-pro"] .ins-selected-info strong {
            color: #e6eef9;
        }

        html[data-app-theme="ultra-pro"] .ins-student-note {
            background: #1b2940;
            border-color: #34445e;
            color: #a7b7cc;
        }

        html[data-app-theme="ultra-pro"] .ins-student-note strong {
            color: #e5edf8;
        }

        html[data-app-theme="ultra-pro"] .ins-summary-total {
            background: #101a2b;
            border-color: #293951;
        }

        html[data-app-theme="ultra-pro"] .ins-cancel-btn {
            background: #1b2940;
            border-color: #34445e;
        }

        html[data-app-theme="ultra-pro"] #type_inscription_auto {
            background: #1b2940;
            border-color: #34445e;
        }

        /* =========================================================
           ÉMERAUDE
        ========================================================= */

        html[data-app-theme="emerald"] .ins-create {
            --ins-primary: #059669;
            --ins-primary-dark: #047857;
        }

        html[data-app-theme="emerald"] .ins-create-eyebrow {
            color: #059669;
        }

        html[data-app-theme="emerald"] .ins-create-banner {
            background: linear-gradient(115deg, #064e3b, #047857, #10b981);
        }

        html[data-app-theme="emerald"] .ins-back-btn:hover,
        html[data-app-theme="emerald"] .ins-create-field input:focus,
        html[data-app-theme="emerald"] .ins-create-field select:focus,
        html[data-app-theme="emerald"] .ins-create-field textarea:focus {
            border-color: #10b981;
        }

        html[data-app-theme="emerald"] .ins-submit-btn,
        html[data-app-theme="emerald"] .ins-change-student {
            background: linear-gradient(135deg, #059669, #047857);
        }

        html[data-app-theme="emerald"] .ins-change-student:hover {
            background: #047857;
        }

        html[data-app-theme="emerald"] .ins-modal-header {
            background: linear-gradient(115deg, #064e3b, #047857, #10b981);
        }

        /* =========================================================
           CRÈME PRESTIGE
        ========================================================= */

        html[data-app-theme="warm"] .ins-create {
            --ins-bg: #f7f3eb;
            --ins-card: #fffdf8;
            --ins-border: #e9dfce;
            --ins-text: #3d3428;
            --ins-muted: #8d806e;
            --ins-soft: #f8f4ec;
            --ins-input: #fffdf8;
            --ins-input-border: #e4d9c8;
            --ins-shadow: 0 8px 25px rgba(87, 65, 36, .055);
        }

        html[data-app-theme="warm"] .ins-create-eyebrow {
            color: #9a6b25;
        }

        html[data-app-theme="warm"] .ins-create-banner {
            background: linear-gradient(115deg, #332719, #6b4b28, #9a713d);
        }

        html[data-app-theme="warm"] .ins-year-icon {
            background: #f5ead6;
            color: #946522;
        }

        html[data-app-theme="warm"] .ins-submit-btn,
        html[data-app-theme="warm"] .ins-change-student {
            background: linear-gradient(135deg, #a87935, #805923);
        }

        html[data-app-theme="warm"] .ins-modal-header {
            background: linear-gradient(115deg, #332719, #6b4b28, #9a713d);
        }

        /* RESPONSIVE */

        @media (max-width: 1100px) {
            .ins-create-layout {
                grid-template-columns: 1fr;
            }

            .ins-create-summary {
                position: static;
            }
        }

        @media (max-width: 768px) {
            .ins-create {
                padding: 15px;
            }

            .ins-create-header h2 {
                font-size: 23px;
            }

            .ins-create-banner {
                padding: 19px;
            }

            .ins-create-card-header,
            .ins-create-card-body {
                padding: 16px;
            }

            .ins-create-grid {
                grid-template-columns: 1fr;
            }

            .ins-create-field.full {
                grid-column: auto;
            }

            .ins-selected-student {
                align-items: flex-start;
            }

            .ins-change-student {
                width: 100%;
            }

            .ins-eleve-modal .modal-body {
                padding: 13px;
            }

            #modalSelectionEleve .ins-eleve-table {
                min-width: 850px;
            }
        }

        @media (max-width: 520px) {
            .ins-create {
                padding: 11px;
            }

            .ins-create-header h2 {
                font-size: 21px;
            }

            .ins-back-btn {
                width: 100%;
                justify-content: center;
            }

            .ins-create-banner {
                align-items: flex-start;
                gap: 12px;
                padding: 16px;
            }

            .ins-create-banner-icon {
                width: 45px;
                height: 45px;
                font-size: 21px;
            }

            .ins-create-banner h4 {
                font-size: 14px;
            }

            .ins-create-banner p {
                font-size: 11px;
            }

            .ins-year-card {
                padding: 14px;
            }

            .ins-summary-body {
                padding: 15px;
            }
        }
    </style>

    <div class="ins-create">

        {{-- HEADER --}}
        <div class="ins-create-header">
            <div>
                <div class="ins-create-eyebrow">GESTION SCOLAIRE</div>
                <h2>🎓 Nouvelle inscription</h2>
                <p>Création d'un dossier administratif et affectation scolaire d'un élève.</p>
            </div>

            <a href="{{ route('inscriptions.index') }}" class="ins-back-btn">
                <i class="bi bi-arrow-left"></i>
                Retour à la liste
            </a>
        </div>

        {{-- HERO --}}
        <div class="ins-create-banner">
            <div class="ins-create-banner-icon">
                <i class="bi bi-mortarboard-fill"></i>
            </div>

            <div class="ins-create-banner-content">
                <h4>Bienvenue dans le formulaire d'inscription</h4>
                <p>
                    Sélectionnez un élève existant et renseignez les informations
                    de son inscription pour l'année scolaire.
                </p>
            </div>
        </div>

        {{-- ANNÉE SCOLAIRE ACTIVE --}}
        <div class="ins-year-card">
            <div class="ins-year-label">
                <div class="ins-year-icon">
                    <i class="bi bi-calendar3"></i>
                </div>

                <div>
                    <small>ANNÉE SCOLAIRE ACTIVE</small>
                    <strong>{{ $anneeScolaire->nom ?? 'Aucune année scolaire active' }}</strong>
                </div>
            </div>

            @if ($anneeScolaire)
                <span class="ins-year-status">
                    <i class="bi bi-check-circle-fill"></i>
                    Année active
                </span>
            @else
                <span class="badge bg-danger">Aucune année active</span>
            @endif
        </div>

        {{-- ERREURS --}}
        @if ($errors->any())
            <div class="alert alert-danger ins-validation-alert">
                <strong>
                    <i class="bi bi-exclamation-triangle-fill me-1"></i>
                    Vérifiez les informations du formulaire.
                </strong>

                <ul class="mb-0 mt-2">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        {{-- FORMULAIRE --}}
        <form action="{{ route('inscriptions.store') }}" method="POST">
            @csrf

            <div class="ins-create-layout">

                {{-- COLONNE PRINCIPALE --}}
                <div class="ins-create-main">

                    {{-- 1. IDENTIFICATION DE L'ÉLÈVE --}}
                    <div class="ins-create-card">

                        <div class="ins-create-card-header">
                            <div class="ins-create-section-icon ins-section-blue">
                                <i class="bi bi-person-vcard-fill"></i>
                            </div>

                            <div>
                                <h5>Identification de l'élève</h5>
                                <p>Recherchez et sélectionnez l'élève à inscrire.</p>
                            </div>
                        </div>

                        <div class="ins-create-card-body">

                            <input type="hidden" name="eleve_id" id="eleve_id" value="{{ old('eleve_id', $eleves->firstWhere('id', request()->query('eleve_id'))?->id) }}">

                            <div id="eleveSelectionne" class="ins-selected-student">

                                <div class="ins-selected-avatar" id="eleveAvatar">
                                    <i class="bi bi-person-fill"></i>
                                </div>

                                <div class="ins-selected-info">
                                    <strong id="eleveNomAffiche">Aucun élève sélectionné</strong>
                                    <span id="eleveMatriculeAffiche">
                                        Veuillez choisir un élève dans la liste.
                                    </span>
                                </div>

                                <button type="button" class="ins-change-student" data-bs-toggle="modal"
                                    data-bs-target="#modalSelectionEleve">
                                    <i class="bi bi-people-fill"></i>
                                    Choisir un élève
                                </button>

                            </div>

                            @error('eleve_id')
                                <div class="ins-field-error">{{ $message }}</div>
                            @enderror

                            <div class="ins-student-note mt-3">
                                <i class="bi bi-info-circle-fill"></i>
                                <div>
                                    Cette opération crée une inscription pour un élève existant.
                                    Elle ne crée pas de nouvelle fiche élève et ne modifie pas son matricule.
                                </div>
                            </div>

                        </div>
                    </div>

                    {{-- POPUP DE SÉLECTION DES ÉLÈVES --}}
                    <div class="modal fade" id="modalSelectionEleve" tabindex="-1" aria-hidden="true">

                        <div class="modal-dialog modal-xl modal-dialog-centered modal-dialog-scrollable">

                            <div class="modal-content ins-eleve-modal">

                                <div class="modal-header ins-modal-header">

                                    <div>
                                        <h5 class="modal-title">
                                            <i class="bi bi-mortarboard-fill me-1"></i>
                                            Sélectionner un élève
                                        </h5>

                                        <p>Recherchez l'élève concerné par cette inscription.</p>
                                    </div>

                                    <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"
                                        aria-label="Fermer"></button>

                                </div>

                                <div class="modal-body">

                                    <div class="ins-modal-search">
                                        <i class="bi bi-search"></i>

                                        <input type="text" id="rechercheEleveModal"
                                            placeholder="Rechercher par nom, prénom ou matricule...">
                                    </div>

                                    <div class="table-responsive">

                                        <table class="table align-middle ins-eleve-table">

                                            <thead>
                                                <tr>
                                                    <th>Photo</th>
                                                    <th>Nom</th>
                                                    <th>Prénom</th>
                                                    <th>Classe</th>
                                                    <th>Sexe</th>
                                                    <th>Numéro</th>
                                                    <th>Matricule</th>
                                                </tr>
                                            </thead>

                                            <tbody id="listeElevesModal">

                                                @foreach ($eleves as $eleve)
                                                    <tr class="ins-eleve-row" role="button" tabindex="0"
                                                        data-id="{{ $eleve->id }}" data-nom="{{ $eleve->nom }}"
                                                        data-prenom="{{ $eleve->prenom }}"
                                                        data-matricule="{{ $eleve->matricule }}"
                                                        data-photo="{{ $eleve->photo ? $eleve->photo_url : '' }}"
                                                        data-deja-inscrit="{{ in_array($eleve->id, $elevesAvecHistorique) ? 'oui' : 'non' }}"
                                                        data-recherche="{{ strtolower($eleve->nom . ' ' . $eleve->prenom . ' ' . $eleve->matricule . ' ' . ($eleve->classe->nom ?? '')) }}">

                                                        <td>
                                                            @if ($eleve->photo)
                                                                <img src="{{ $eleve->photo_url }}"
                                                                    class="ins-modal-avatar" alt="Photo de l'élève">
                                                            @else
                                                                <div class="ins-modal-avatar ins-modal-initial">
                                                                    {{ strtoupper(substr($eleve->prenom, 0, 1)) }}
                                                                </div>
                                                            @endif
                                                        </td>

                                                        <td>
                                                            <strong>{{ $eleve->nom }}</strong>
                                                        </td>

                                                        <td>{{ $eleve->prenom }}</td>

                                                        <td>
                                                            <span class="badge bg-primary">
                                                                {{ $eleve->classe->nom ?? '-' }}
                                                            </span>
                                                        </td>

                                                        <td>{{ $eleve->sexe }}</td>

                                                        <td>
                                                            <span class="badge bg-dark">
                                                                N° {{ $eleve->numero_classe ?? '-' }}
                                                            </span>
                                                        </td>

                                                        <td>
                                                            <span class="badge bg-secondary">
                                                                {{ $eleve->matricule }}
                                                            </span>
                                                        </td>

                                                    </tr>
                                                @endforeach

                                                <tr id="aucunEleveTrouve" style="display:none;">
                                                    <td colspan="7" class="text-center text-muted py-4">
                                                        <i class="bi bi-search me-1"></i>
                                                        Aucun élève correspondant à votre recherche.
                                                    </td>
                                                </tr>

                                            </tbody>
                                        </table>

                                    </div>
                                </div>

                                <div class="modal-footer">
                                    <span class="text-muted me-auto">
                                        <i class="bi bi-people me-1"></i>
                                        {{ count($eleves) }} élève(s) disponible(s)
                                    </span>
                                </div>

                            </div>
                        </div>
                    </div>

                    {{-- 2. AFFECTATION SCOLAIRE --}}
                    <div class="ins-create-card">

                        <div class="ins-create-card-header">
                            <div class="ins-create-section-icon ins-section-purple">
                                <i class="bi bi-journal-bookmark-fill"></i>
                            </div>

                            <div>
                                <h5>Affectation scolaire</h5>
                                <p>Définissez la classe et les informations de l'inscription.</p>
                            </div>
                        </div>

                        <div class="ins-create-card-body">

                            <div class="ins-create-grid">

                                {{-- ANNÉE SCOLAIRE --}}
                                <div class="ins-create-field full">

                                    <label>
                                        Année scolaire
                                        <span class="ins-required">*</span>
                                    </label>

                                    @if ($anneeScolaire)
                                        <input type="hidden" name="annee_scolaire_id"
                                            value="{{ old('annee_scolaire_id', $anneeScolaire->id) }}">

                                        <input type="text" class="ins-create-input" value="{{ $anneeScolaire->nom }}"
                                            readonly>
                                    @else
                                        <input type="hidden" name="annee_scolaire_id" value="">

                                        <div class="alert alert-warning mb-0">
                                            <i class="bi bi-exclamation-triangle me-1"></i>
                                            Vous devez activer une année scolaire avant de créer une inscription.
                                        </div>
                                    @endif

                                    @error('annee_scolaire_id')
                                        <div class="ins-field-error">{{ $message }}</div>
                                    @enderror

                                </div>

                                {{-- CLASSE --}}
                                <div class="ins-create-field">

                                    <label for="classe_id">
                                        Classe attribuée
                                        <span class="ins-required">*</span>
                                    </label>

                                    <select name="classe_id" id="classe_id"
                                        class="ins-create-select @error('classe_id') is-invalid @enderror" required>

                                        <option value="">-- Choisir une classe --</option>

                                        @foreach ($classes as $classe)
                                            <option value="{{ $classe->id }}"
                                                {{ old('classe_id') == $classe->id ? 'selected' : '' }}>
                                                {{ $classe->nom }}
                                            </option>
                                        @endforeach

                                    </select>

                                    @error('classe_id')
                                        <div class="ins-field-error">{{ $message }}</div>
                                    @enderror

                                </div>

                                {{-- DATE --}}
                                <div class="ins-create-field">

                                    <label for="date_inscription">
                                        Date d'inscription
                                        <span class="ins-required">*</span>
                                    </label>

                                    <input type="date" name="date_inscription" id="date_inscription"
                                        class="ins-create-input @error('date_inscription') is-invalid @enderror"
                                        value="{{ old('date_inscription', date('Y-m-d')) }}" required>

                                    @error('date_inscription')
                                        <div class="ins-field-error">{{ $message }}</div>
                                    @enderror

                                </div>

                                {{-- TYPE AUTOMATIQUE --}}
                                <div class="ins-create-field full">

                                    <label>Type d'inscription</label>

                                    <div class="ins-type-options">

                                        <div class="ins-type-option" id="type_inscription_auto">

                                            <div class="ins-type-badge">

                                                <strong id="type_inscription_titre">
                                                    <i class="bi bi-person-fill me-1"></i>
                                                    Sélectionnez un élève
                                                </strong>

                                                <span id="type_inscription_description">
                                                    Le type d'inscription sera déterminé automatiquement.
                                                </span>

                                            </div>

                                        </div>

                                    </div>

                                    <input type="hidden" name="type" value="">

                                </div>

                            </div>
                        </div>
                    </div>

                    {{-- 3. INFORMATIONS ADMINISTRATIVES --}}
                    <div class="ins-create-card">

                        <div class="ins-create-card-header">
                            <div class="ins-create-section-icon ins-section-orange">
                                <i class="bi bi-clipboard-data-fill"></i>
                            </div>

                            <div>
                                <h5>Informations administratives</h5>
                                <p>Ajoutez les remarques éventuelles concernant cette inscription.</p>
                            </div>
                        </div>

                        <div class="ins-create-card-body">

                            <div class="ins-create-grid">

                                <div class="ins-create-field full">

                                    <label for="observations">
                                        Observations administratives
                                    </label>

                                    <textarea name="observations" id="observations"
                                        class="ins-create-textarea @error('observations') is-invalid @enderror" rows="4"
                                        placeholder="Informations complémentaires, remarques administratives...">{{ old('observations') }}</textarea>

                                    @error('observations')
                                        <div class="ins-field-error">{{ $message }}</div>
                                    @enderror

                                </div>

                            </div>
                        </div>
                    </div>

                </div>

                {{-- COLONNE RÉCAPITULATIF --}}
                <div class="ins-create-summary">

                    <div class="ins-summary-card">

                        <div class="ins-summary-header">
                            <h5>
                                <i class="bi bi-clipboard-check me-1"></i>
                                Récapitulatif
                            </h5>

                            <p>Résumé du dossier à enregistrer.</p>
                        </div>

                        <div class="ins-summary-body">

                            <div class="ins-summary-row">
                                <span>Année scolaire</span>
                                <strong>{{ $anneeScolaire->nom ?? 'Non définie' }}</strong>
                            </div>

                            <div class="ins-summary-row">
                                <span>Type de dossier</span>
                                <strong id="ins_summary_type">Nouvelle inscription</strong>
                            </div>

                            <div class="ins-summary-row">
                                <span>Date</span>
                                <strong id="ins_summary_date">{{ date('d/m/Y') }}</strong>
                            </div>

                            <div class="ins-summary-row">
                                <span>Classe choisie</span>
                                <strong id="ins_summary_classe">Non sélectionnée</strong>
                            </div>

                            <hr class="ins-summary-divider">

                            <div class="ins-student-note">
                                <i class="bi bi-cash-coin"></i>
                                <div>
                                    Les frais d'inscription ou de réinscription seront
                                    générés automatiquement après la validation du dossier,
                                    selon les tarifs scolaires configurés.
                                </div>
                            </div>

                            {{-- ACTIONS --}}
                            <div class="ins-create-actions">

                                <button type="submit" class="ins-submit-btn" {{ !$anneeScolaire ? 'disabled' : '' }}>
                                    <i class="bi bi-check-circle-fill me-1"></i>
                                    Enregistrer l'inscription
                                </button>

                                <a href="{{ route('inscriptions.index') }}" class="ins-cancel-btn">
                                    <i class="bi bi-x-circle me-1"></i>
                                    Annuler
                                </a>

                            </div>

                        </div>
                    </div>

                    {{-- INFORMATION --}}
                    <div class="ins-student-note mt-3">
                        <i class="bi bi-shield-lock-fill"></i>
                        <div>
                            Le dossier sera enregistré avec le statut
                            <strong>En attente</strong>.
                            Il devra être validé ultérieurement.
                        </div>
                    </div>

                </div>

            </div>
        </form>

    </div>

    <script>
        document.addEventListener('DOMContentLoaded', function() {

            // 1. FORMULAIRE ET RÉSUMÉ
            const classeSelect = document.getElementById('classe_id');
            const dateInput = document.getElementById('date_inscription');
            const summaryClasse = document.getElementById('ins_summary_classe');
            const summaryDate = document.getElementById('ins_summary_date');
            const summaryType = document.getElementById('ins_summary_type');

            // 2. SÉLECTION ÉLÈVE
            const modal = document.getElementById('modalSelectionEleve');
            const recherche = document.getElementById('rechercheEleveModal');
            const lignes = document.querySelectorAll('.ins-eleve-row');
            const aucunResultat = document.getElementById('aucunEleveTrouve');

            const champEleve = document.getElementById('eleve_id');
            const avatar = document.getElementById('eleveAvatar');
            const nomAffiche = document.getElementById('eleveNomAffiche');
            const matriculeAffiche = document.getElementById('eleveMatriculeAffiche');

            const typeTitre = document.getElementById('type_inscription_titre');
            const typeDescription = document.getElementById('type_inscription_description');

            // 3. RÉSUMÉ CLASSE
            function updateClasse() {
                if (!classeSelect) return;

                const option = classeSelect.options[classeSelect.selectedIndex];

                summaryClasse.textContent =
                    option && option.value !== '' ? option.text.trim() : 'Non sélectionnée';
            }

            // 4. RÉSUMÉ DATE
            function updateDate() {
                if (!dateInput || !dateInput.value) {
                    summaryDate.textContent = 'Non définie';
                    return;
                }

                const parts = dateInput.value.split('-');

                summaryDate.textContent =
                    parts.length === 3 ?
                    parts[2] + '/' + parts[1] + '/' + parts[0] :
                    dateInput.value;
            }

            // 5. TYPE D'INSCRIPTION AUTOMATIQUE
            function actualiserTypeInscription(dejaInscrit) {

                if (dejaInscrit) {

                    if (typeTitre) {
                        typeTitre.innerHTML =
                            '<i class="bi bi-arrow-repeat me-1"></i> Réinscription';
                    }

                    if (typeDescription) {
                        typeDescription.textContent =
                            'Cet élève possède déjà un historique dans l’établissement.';
                    }

                    if (summaryType) {
                        summaryType.textContent = 'Réinscription';
                    }

                } else {

                    if (typeTitre) {
                        typeTitre.innerHTML =
                            '<i class="bi bi-person-plus-fill me-1"></i> Nouvelle inscription';
                    }

                    if (typeDescription) {
                        typeDescription.textContent =
                            'Cet élève sera inscrit pour la première fois dans l’établissement.';
                    }

                    if (summaryType) {
                        summaryType.textContent = 'Nouvelle inscription';
                    }
                }
            }

            // 6. RECHERCHE DANS LA POPUP
            if (recherche) {

                recherche.addEventListener('input', function() {

                    const terme = this.value.toLowerCase().trim();
                    let nombreVisible = 0;

                    lignes.forEach(function(ligne) {

                        const contenu = ligne.dataset.recherche || '';
                        const correspond = contenu.includes(terme);

                        ligne.style.display = correspond ? '' : 'none';

                        if (correspond) {
                            nombreVisible++;
                        }
                    });

                    if (aucunResultat) {
                        aucunResultat.style.display =
                            nombreVisible === 0 ? '' : 'none';
                    }
                });
            }

            // 7. FERMETURE POPUP
            function fermerPopupEleve() {

                const modalElement = document.getElementById('modalSelectionEleve');

                if (!modalElement) return;

                modalElement.classList.remove('show');
                modalElement.style.display = 'none';
                modalElement.setAttribute('aria-hidden', 'true');
                modalElement.removeAttribute('aria-modal');

                document.body.classList.remove('modal-open');
                document.body.style.removeProperty('overflow');
                document.body.style.removeProperty('padding-right');

                document.querySelectorAll('.modal-backdrop').forEach(function(backdrop) {
                    backdrop.remove();
                });
            }

            // 8. SÉLECTION ÉLÈVE
            function selectionnerEleve(ligne) {

                const id = ligne.dataset.id;
                const nom = ligne.dataset.nom;
                const prenom = ligne.dataset.prenom;
                const matricule = ligne.dataset.matricule;
                const photo = ligne.dataset.photo;
                const dejaInscrit = ligne.dataset.dejaInscrit;

                champEleve.value = id;

                nomAffiche.textContent = nom + ' ' + prenom;
                matriculeAffiche.textContent = 'Matricule : ' + matricule;

                avatar.innerHTML = '';

                if (photo) {

                    const image = document.createElement('img');

                    image.src = photo;
                    image.alt = 'Photo de ' + prenom;

                    avatar.appendChild(image);

                } else {

                    avatar.textContent = prenom.charAt(0).toUpperCase();
                }

                actualiserTypeInscription(dejaInscrit === 'oui');

                fermerPopupEleve();
            }

            // 9. CLIC SUR TOUTE LA LIGNE
            lignes.forEach(function(ligne) {

                ligne.addEventListener('click', function() {
                    selectionnerEleve(this);
                });

                // Entrée ou espace au clavier
                ligne.addEventListener('keydown', function(event) {

                    if (event.key === 'Enter' || event.key === ' ') {

                        event.preventDefault();
                        selectionnerEleve(this);
                    }
                });
            });

            // 10. RÉINITIALISER LA RECHERCHE À L'OUVERTURE
            if (modal) {

                modal.addEventListener('show.bs.modal', function() {

                    recherche.value = '';

                    lignes.forEach(function(ligne) {
                        ligne.style.display = '';
                    });

                    if (aucunResultat) {
                        aucunResultat.style.display = 'none';
                    }

                    setTimeout(function() {
                        recherche.focus();
                    }, 300);
                });
            }

            // 11. RESTAURER L'ÉLÈVE APRÈS ERREUR
            const ancienEleveId = champEleve.value;

            if (ancienEleveId) {

                const ligneExistante = Array.from(lignes).find(function(ligne) {
                    return ligne.dataset.id === ancienEleveId;
                });

                if (ligneExistante) {
                    selectionnerEleve(ligneExistante);
                }
            }

            // 12. ÉVÉNEMENTS DU RÉCAPITULATIF
            if (classeSelect) {
                classeSelect.addEventListener('change', updateClasse);
            }

            if (dateInput) {
                dateInput.addEventListener('change', updateDate);
            }

            // INITIALISATION
            updateClasse();
            updateDate();

        });
    </script>

@endsection
