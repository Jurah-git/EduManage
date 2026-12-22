<style>
    .presence-page { --p-primary:#174b91; --p-bg:#fff; --p-text:#14213d; --p-muted:#61738a; --p-border:#dce5ef; --p-soft:#f4f7fb; color:var(--p-text); max-width:1420px; margin:auto; min-width:0; }
    html[data-app-theme="dark"] .presence-page { --p-primary:#8ebcff; --p-bg:#111827; --p-text:#edf3fc; --p-muted:#a5b4c8; --p-border:#334155; --p-soft:#182337; }
    html[data-app-theme="emerald"] .presence-page { --p-primary:#047857; --p-soft:#ecfdf5; }
    html[data-app-theme="warm"] .presence-page { --p-primary:#92400e; --p-soft:#fff7ed; }
    html[data-app-theme="ultra-pro"] .presence-page { --p-primary:#1d4ed8; }
    .presence-page .p-hero { padding:22px 24px; border:1px solid var(--p-border); border-radius:16px; background:var(--p-bg); display:flex; gap:15px; align-items:center; justify-content:space-between; flex-wrap:wrap; margin-bottom:18px; }
    .presence-page h1 { font-size:clamp(21px,3vw,29px); font-weight:800; margin:0 0 5px; }
    .presence-page h2 { font-size:18px; font-weight:750; margin:0 0 14px; }
    .presence-page .p-panel { background:var(--p-bg); border:1px solid var(--p-border); border-radius:14px; padding:20px; margin-bottom:18px; min-width:0; }
    .presence-page .p-muted { color:var(--p-muted); font-size:14px; }
    .presence-page .p-fields { display:grid; grid-template-columns:repeat(auto-fit,minmax(min(190px,100%),1fr)); gap:12px; align-items:end; }
    .presence-page label { font-size:13px; font-weight:700; margin:0 0 6px; }
    .presence-page .form-control,.presence-page .form-select { color:var(--p-text); background-color:var(--p-bg); border-color:var(--p-border); min-height:42px; }
    .presence-page .p-primary { background:var(--p-primary); color:#fff!important; border:0; font-weight:650; min-height:40px; }
    html[data-app-theme="dark"] .presence-page .p-primary { color:#09182c!important; }
    .presence-page .p-outline { background:var(--p-soft); color:var(--p-primary)!important; border:1px solid var(--p-border); }
    .presence-page .p-actions { display:flex; gap:7px; align-items:center; flex-wrap:wrap; }
    .presence-page .p-table { width:100%; border-collapse:collapse; color:var(--p-text); font-size:14px; }
    .presence-page .p-table th { background:var(--p-soft); font-size:12px; text-transform:uppercase; letter-spacing:.03em; text-align:left; }
    .presence-page .p-table th,.presence-page .p-table td { padding:11px 12px; border-bottom:1px solid var(--p-border); vertical-align:middle; }
    .presence-page .p-table tbody tr:last-child td { border-bottom:0; }
    .presence-page .p-table-wrap { overflow-x:auto; }
    .presence-page .p-chip { display:inline-block; border-radius:999px; padding:4px 9px; font-size:12px; font-weight:750; white-space:nowrap; }
    .presence-page .p-present { background:#dcfce7;color:#166534; }
    .presence-page .p-absent { background:#fee2e2;color:#991b1b; }
    .presence-page .p-pending { background:#fef3c7;color:#92400e; }
    .presence-page .p-neutral { background:#e2e8f0;color:#334155; }
    .presence-page .p-choice { display:flex; flex-wrap:wrap; gap:10px; }
    .presence-page .p-choice label { padding:9px 12px; border:1px solid var(--p-border); border-radius:8px; background:var(--p-soft); cursor:pointer; margin:0; white-space:nowrap; }
    .presence-page .p-choice input { margin-right:5px; accent-color:var(--p-primary); }
    .presence-page .p-stats { display:grid; grid-template-columns:repeat(3,minmax(0,1fr)); gap:12px; margin-bottom:18px; }
    .presence-page .p-stat { background:var(--p-bg); border:1px solid var(--p-border); border-radius:12px; padding:16px; }
    .presence-page .p-stat strong { display:block;font-size:25px;margin-top:4px; }
    .presence-page .p-stat span { font-size:13px; color:var(--p-muted); }
    .presence-page .p-notice { padding:12px 14px; background:var(--p-soft); border-left:3px solid var(--p-primary); border-radius:8px; margin-bottom:16px; color:var(--p-text); font-size:13px; }
    @media(max-width:640px) { .presence-page .p-hero,.presence-page .p-panel {padding:14px;} .presence-page .p-stats {grid-template-columns:1fr;} .presence-page .p-table th,.presence-page .p-table td {padding:10px 8px;} }
</style>
