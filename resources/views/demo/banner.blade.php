@php
    $demoSchool = auth()->user()?->ecole;
@endphp
@if($demoSchool?->isDemo())
<div role="status" style="margin:0 0 16px;padding:13px 16px;border:1px solid #e1bd65;border-radius:10px;background:#fff4d2;color:#674100;display:flex;gap:12px;align-items:center;justify-content:space-between;flex-wrap:wrap;overflow-wrap:anywhere">
<div><strong>Mode démonstration</strong><br><small>Utilisez uniquement des données fictives. Certaines actions sont réservées aux abonnés.</small></div>
<div style="font-weight:700" id="demo-remaining" data-end="{{ $demoSchool->demo_expires_at?->toIso8601String() }}">Fin : {{ $demoSchool->demo_expires_at?->copy()->timezone('Indian/Antananarivo')->format('d/m/Y H:i') }} (Madagascar)</div>
</div>
<script>
(function(){
    const el=document.getElementById('demo-remaining'); if(!el) return;
    const end=Date.parse(el.dataset.end);
    function tick(){
        const ms=Math.max(0,end-Date.now());
        if (!Number.isFinite(ms)) return;
        if(ms===0){el.textContent='Essai terminé — actualisez la page';return;}
        const minutes=Math.ceil(ms/60000);
        el.textContent='Temps restant : '+Math.floor(minutes/60)+' h '+(minutes%60)+' min';
    }
    tick();setInterval(tick,30000);
})();
</script>
@endif
