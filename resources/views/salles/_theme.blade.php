<style>
    .salles-page {
        --salles-card: #ffffff;
        --salles-text: #17243b;
        --salles-muted: #64748b;
        --salles-border: #e2e8f0;
        --salles-soft: #f1f5f9;
        --salles-accent: #2563eb;
        color: var(--salles-text);
    }

    html[data-app-theme="dark"] .salles-page {
        --salles-card: #111c30;
        --salles-text: #e2e8f0;
        --salles-muted: #a5b4c8;
        --salles-border: #29374d;
        --salles-soft: #1b2940;
        --salles-accent: #60a5fa;
    }

    html[data-app-theme="ultra-pro"] .salles-page {
        --salles-card: #ffffff;
        --salles-text: #172554;
        --salles-muted: #64748b;
        --salles-border: #dbeafe;
        --salles-soft: #eff6ff;
        --salles-accent: #4f46e5;
    }

    html[data-app-theme="emerald"] .salles-page {
        --salles-card: #ffffff;
        --salles-text: #14352b;
        --salles-muted: #527568;
        --salles-border: #cce5d9;
        --salles-soft: #eaf5ef;
        --salles-accent: #059669;
    }

    html[data-app-theme="warm"] .salles-page {
        --salles-card: #fffdf9;
        --salles-text: #3d3025;
        --salles-muted: #867466;
        --salles-border: #e9dfd2;
        --salles-soft: #f7f0e7;
        --salles-accent: #b45309;
    }

    .salles-page .card {
        color: var(--salles-text) !important;
        background: var(--salles-card) !important;
        border: 1px solid var(--salles-border) !important;
        border-radius: 16px;
        overflow: hidden;
    }

    .salles-page .card-header,
    .salles-page .card-footer {
        color: var(--salles-text) !important;
        background: var(--salles-soft) !important;
        border-color: var(--salles-border) !important;
    }

    .salles-page .card-body {
        color: var(--salles-text);
    }

    .salles-page h2,
    .salles-page h3,
    .salles-page h4,
    .salles-page h5,
    .salles-page label,
    .salles-page td,
    .salles-page th {
        color: var(--salles-text);
    }

    .salles-page .text-muted {
        color: var(--salles-muted) !important;
    }

    .salles-page .table {
        --bs-table-color: var(--salles-text);
        --bs-table-bg: var(--salles-card);
        --bs-table-hover-color: var(--salles-text);
        --bs-table-hover-bg: var(--salles-soft);
        color: var(--salles-text);
        margin-bottom: 0;
    }

    .salles-page .table thead th,
    .salles-page .table-light th {
        color: var(--salles-text) !important;
        background: var(--salles-soft) !important;
        border-color: var(--salles-border) !important;
        font-size: .82rem;
        font-weight: 700;
        white-space: nowrap;
    }

    .salles-page .table td {
        border-color: var(--salles-border);
        vertical-align: middle;
    }

    .salles-page .form-control,
    .salles-page .form-select {
        color: var(--salles-text) !important;
        background-color: var(--salles-card) !important;
        border-color: var(--salles-border) !important;
        border-radius: 9px;
        min-height: 42px;
    }

    .salles-page textarea.form-control {
        min-height: 100px;
    }

    .salles-page .form-control::placeholder {
        color: var(--salles-muted) !important;
        opacity: .8;
    }

    .salles-page .form-control:focus,
    .salles-page .form-select:focus {
        border-color: var(--salles-accent) !important;
        box-shadow: 0 0 0 .2rem color-mix(in srgb, var(--salles-accent) 18%, transparent) !important;
    }

    .salles-page .btn-primary {
        background: var(--salles-accent);
        border-color: var(--salles-accent);
    }

    .salles-page .btn-primary:hover {
        filter: brightness(.92);
    }

    .salles-page .btn-outline-secondary {
        color: var(--salles-muted);
        border-color: var(--salles-border);
    }

    .salles-page .btn-outline-secondary:hover {
        color: var(--salles-text);
        background: var(--salles-soft);
        border-color: var(--salles-border);
    }

    .salles-page .table-responsive {
        border-radius: 0 0 16px 16px;
    }

    .salles-page .salles-heading-icon {
        color: var(--salles-accent) !important;
    }

    .salles-page .salles-info-label {
        color: var(--salles-muted);
        font-size: .82rem;
        margin-bottom: 5px;
    }

    .salles-page .salles-info-value {
        color: var(--salles-text);
        font-weight: 600;
    }

    @media (max-width: 767.98px) {
        .salles-page .card-body {
            padding: 1rem !important;
        }

        .salles-page h2 {
            font-size: 1.35rem;
        }
    }
</style>