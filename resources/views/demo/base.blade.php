<!doctype html>
<html lang="fr">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1, viewport-fit=cover">
<meta name="referrer" content="no-referrer">
<meta name="robots" content="noindex,nofollow">
<title>@yield('title') — EduManage</title>
<style>
*{box-sizing:border-box}body{margin:0;min-height:100vh;min-height:100dvh;background:#eaf0f8;color:#182a43;font:16px/1.55 system-ui,-apple-system,"Segoe UI",sans-serif;display:grid;place-items:center;padding:24px}
.demo-shell{display:grid;grid-template-columns:minmax(0, .9fr) minmax(0,1.1fr);width:min(100%,1000px);background:#fff;border-radius:24px;overflow:hidden;box-shadow:0 24px 70px #10274d26}
.demo-info{background:radial-gradient(ellipse at 15% 10%,#214d84,#091d3e 72%);color:white;padding:clamp(24px,5vw,50px);display:flex;flex-direction:column;justify-content:center}
.logo{display:flex;gap:13px;align-items:center;font-size:25px;font-weight:800;letter-spacing:-.6px}.logo-mark{border-radius:14px;background:#f7c948;color:#0d2649;padding:8px 12px;font-size:21px}.demo-info h2{font-size:clamp(27px,4vw,42px);line-height:1.15;letter-spacing:-1.2px;margin:48px 0 12px}.demo-info p{color:#d4e3f8}.demo-info ul{list-style:none;padding:0;margin:18px 0 0}.demo-info li{margin:12px 0}.demo-info li::before{content:"✓";color:#ffdb72;margin-right:12px;font-weight:bold}
.demo-form{padding:clamp(23px,5vw,50px);min-width:0}h1{font-size:clamp(25px,3vw,32px);line-height:1.2;margin:10px 0}p{margin:10px 0 22px}.muted{color:#52647b}.pill{display:inline-block;background:#dcfce7;color:#166534;border-radius:999px;padding:5px 13px;font-size:13px;font-weight:700}label{display:block;font-size:14px;font-weight:650;margin:12px 0 5px}input:not([type=checkbox]){width:100%;min-height:46px;border:1px solid #aabbd0;border-radius:9px;padding:11px 13px;font:inherit;color:#172b4d;background:white}input:focus-visible,button:focus-visible,a:focus-visible{outline:3px solid #2e78d3;outline-offset:2px}.check{display:flex;align-items:flex-start;gap:9px;font-weight:400}input[type=checkbox]{width:18px;height:18px;flex:none;margin-top:4px;accent-color:#174b91}.btn{display:block;text-align:center;border:0;border-radius:10px;background:#174b91;color:white;font:inherit;font-weight:700;text-decoration:none;padding:13px 15px;width:100%;cursor:pointer;margin-top:18px}.btn:hover{background:#0c346e}.back{display:block;text-align:center;color:#174b91;font-weight:650;margin-top:19px;font-size:14px}.alert{border-radius:9px;padding:13px;background:#ecfdf5;color:#115e36;margin:12px 0;overflow-wrap:anywhere}.alert.error{background:#fef2f2;color:#991b1b}.alert ul{margin:0;padding-left:20px}.note{background:#f0f5fa;padding:12px;border-radius:9px;font-size:14px}
@media(max-width:700px){body{padding:12px}.demo-shell{grid-template-columns:1fr;border-radius:17px}.demo-info{padding:23px}.demo-info h2{margin:21px 0 4px;font-size:28px}.demo-info ul{display:none}.demo-info p{margin:8px 0}.demo-form{padding:24px}.logo{font-size:22px}}
</style>
</head>
<body><main class="demo-shell">
<aside class="demo-info">
<div class="logo"><span class="logo-mark">E</span> EduManage</div>
<h2>Découvrez votre espace de gestion scolaire.</h2>
<p>Un établissement de démonstration personnel, sans engagement.</p>
<ul><li>Accès réservé à votre établissement test</li><li>Aucune carte bancaire requise</li><li>Expiration automatique de l'essai</li></ul>
</aside>
<section class="demo-form">
@yield('content')
</section>
</main></body></html>
