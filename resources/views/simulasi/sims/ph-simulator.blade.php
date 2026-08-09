{{-- 🧪 SIMULASI: pH ASAM BASA --}}
<div class="space-y-4">
  <div class="grid lg:grid-cols-2 gap-6">

    {{-- Controls --}}
    <div class="space-y-4">
      <div class="pro-card p-5 space-y-4">
        <h4 class="font-bold text-sm flex items-center gap-2" style="color:#1e293b;">⚙️ Pilih Larutan</h4>
        <div>
          <label class="text-xs font-semibold mb-1 block" style="color:#64748b;">Jenis Zat</label>
          <select id="ph-substance" class="w-full p-2.5 rounded-xl text-sm font-medium"
                  style="background:#f8fafc; border:1px solid #e2e8f0; color:#1e293b;">
            <optgroup label="── Asam Kuat ──">
              <option value="HCl|strong|acid">HCl (Asam Klorida)</option>
              <option value="H2SO4|strong|acid">H₂SO₄ (Asam Sulfat)</option>
              <option value="HNO3|strong|acid">HNO₃ (Asam Nitrat)</option>
              <option value="HBr|strong|acid">HBr (Asam Bromida)</option>
            </optgroup>
            <optgroup label="── Asam Lemah ──">
              <option value="CH3COOH|weak_a|acid" data-ka="1.8e-5">CH₃COOH (Asam Asetat, Ka=1.8×10⁻⁵)</option>
              <option value="HF|weak_a|acid" data-ka="6.8e-4">HF (Asam Fluorida, Ka=6.8×10⁻⁴)</option>
              <option value="HCN|weak_a|acid" data-ka="6.2e-10">HCN (Asam Sianida, Ka=6.2×10⁻¹⁰)</option>
            </optgroup>
            <optgroup label="── Basa Kuat ──">
              <option value="NaOH|strong|base">NaOH (Natrium Hidroksida)</option>
              <option value="KOH|strong|base">KOH (Kalium Hidroksida)</option>
              <option value="Ca(OH)2|strong2|base">Ca(OH)₂ (Kalsium Hidroksida)</option>
            </optgroup>
            <optgroup label="── Basa Lemah ──">
              <option value="NH3|weak_b|base" data-kb="1.8e-5">NH₃ (Amonia, Kb=1.8×10⁻⁵)</option>
              <option value="N2H4|weak_b|base" data-kb="9.8e-7">N₂H₄ (Hidrazin, Kb=9.8×10⁻⁷)</option>
            </optgroup>
            <optgroup label="── Netral ──">
              <option value="H2O|neutral|neutral">H₂O (Air Murni)</option>
            </optgroup>
          </select>
        </div>
        <div>
          <label class="text-xs font-semibold mb-1 block" style="color:#64748b;">Konsentrasi: <span id="ph-conc-val">0.1</span> M</label>
          <input type="range" id="ph-conc" min="-4" max="0" step="0.1" value="-1" class="w-full accent-indigo-500">
          <div class="flex justify-between text-[10px] mt-1" style="color:#64748b;">
            <span>0.0001 M</span><span>0.001 M</span><span>0.01 M</span><span>0.1 M</span><span>1 M</span>
          </div>
        </div>
      </div>

      {{-- pH Scale --}}
      <div class="pro-card p-5 space-y-3">
        <h4 class="font-bold text-sm" style="color:#1e293b;">🌡️ Skala pH</h4>
        <canvas id="ph-scale-canvas" width="360" height="60" class="w-full rounded-lg"></canvas>
        <div class="text-center">
          <div class="text-4xl font-black mb-1" id="ph-value-display" style="color:#1e293b; font-family:monospace;">7.00</div>
          <div id="ph-label" class="text-xs font-semibold px-3 py-1 rounded-full inline-block" style="background:rgba(99,102,241,0.2); color:#818cf8;">Netral</div>
        </div>
      </div>
    </div>

    {{-- Result Panel --}}
    <div class="space-y-4">
      {{-- Indicator Colors --}}
      <div class="pro-card p-5 space-y-3">
        <h4 class="font-bold text-sm" style="color:#1e293b;">🎨 Warna Indikator</h4>
        <div class="space-y-2" id="indicator-list">
          <!-- injected by JS -->
        </div>
      </div>

      {{-- Calculation --}}
      <div class="pro-card p-5 space-y-3">
        <h4 class="font-bold text-sm" style="color:#1e293b;">📐 Detail Perhitungan</h4>
        <div id="ph-calc-detail" class="text-xs space-y-1.5 font-mono" style="color:#64748b;">
          <!-- injected by JS -->
        </div>
      </div>

      {{-- Particle Animation --}}
      <div class="pro-card p-4">
        <h4 class="font-bold text-sm mb-3" style="color:#1e293b;">🔬 Visualisasi Ion</h4>
        <canvas id="ph-particle-canvas" width="340" height="160" class="w-full rounded-xl" style="background:#050510;"></canvas>
        <p class="text-[10px] text-center mt-2" style="color:#64748b;">Merah = H⁺/H₃O⁺ | Biru = OH⁻ | Abu-abu = molekul netral</p>
      </div>
    </div>
  </div>
</div>

<script>
(function() {
  const indicators = [
    {name:'Lakmus Merah',     range:[4.5,8.3], acidColor:'#ef4444', baseColor:'#3b82f6'},
    {name:'Lakmus Biru',      range:[4.5,8.3], acidColor:'#ef4444', baseColor:'#3b82f6'},
    {name:'Fenolftalein',     range:[8.2,10],  acidColor:'transparent', baseColor:'#ec4899'},
    {name:'Metil Merah',      range:[4.4,6.2], acidColor:'#ef4444', baseColor:'#f59e0b'},
    {name:'Metil Jingga',     range:[3.1,4.4], acidColor:'#ef4444', baseColor:'#f97316'},
    {name:'Bromtimol Biru',   range:[6.0,7.6], acidColor:'#eab308', baseColor:'#3b82f6'},
  ];

  const substanceSel = document.getElementById('ph-substance');
  const concSlider   = document.getElementById('ph-conc');
  const phDisplay    = document.getElementById('ph-value-display');
  const phLabel      = document.getElementById('ph-label');
  const phCalc       = document.getElementById('ph-calc-detail');

  let particles = [], animId2;

  function calcPH(type, subtype, conc, ka, kb) {
    let ph = 7, detail = '';
    if (type === 'neutral') { ph = 7; detail = 'Air murni: [H⁺] = [OH⁻] = 10⁻⁷ M\npH = 7 (Netral)'; }
    else if (subtype === 'strong' && type === 'acid') {
      const h = conc; ph = -Math.log10(h);
      detail = `Asam kuat → ionisasi sempurna\n[H⁺] = ${conc.toExponential(2)} M\npH = -log(${conc.toExponential(2)}) = ${ph.toFixed(4)}`;
    } else if (subtype === 'strong2' && type === 'base') {
      const oh = 2 * conc; ph = 14 + Math.log10(oh);
      detail = `Basa kuat 2 valensi → [OH⁻] = 2×${conc.toExponential(2)} = ${oh.toExponential(2)} M\npOH = -log(${oh.toExponential(2)}) = ${(-Math.log10(oh)).toFixed(4)}\npH = 14 - pOH = ${ph.toFixed(4)}`;
    } else if (subtype === 'strong' && type === 'base') {
      const oh = conc; ph = 14 + Math.log10(oh);
      detail = `Basa kuat → ionisasi sempurna\n[OH⁻] = ${conc.toExponential(2)} M\npOH = ${(-Math.log10(oh)).toFixed(4)}\npH = 14 - pOH = ${ph.toFixed(4)}`;
    } else if (subtype === 'weak_a') {
      const h = Math.sqrt(ka * conc);
      ph = -Math.log10(h);
      const alpha = (h / conc * 100).toFixed(2);
      detail = `Asam lemah: [H⁺] = √(Ka × C)\n= √(${ka} × ${conc.toExponential(2)})\n= ${h.toExponential(4)} M\nα (derajat ionisasi) = ${alpha}%\npH = ${ph.toFixed(4)}`;
    } else if (subtype === 'weak_b') {
      const oh = Math.sqrt(kb * conc);
      const poh = -Math.log10(oh);
      ph = 14 - poh;
      const alpha = (oh / conc * 100).toFixed(2);
      detail = `Basa lemah: [OH⁻] = √(Kb × C)\n= √(${kb} × ${conc.toExponential(2)})\n= ${oh.toExponential(4)} M\nα = ${alpha}%\npOH = ${poh.toFixed(4)}\npH = 14 - pOH = ${ph.toFixed(4)}`;
    }
    return {ph: Math.max(0, Math.min(14, ph)), detail};
  }

  function update() {
    const parts = substanceSel.value.split('|');
    const name = parts[0], subtype = parts[1], type = parts[2];
    const concExp = parseFloat(concSlider.value);
    const conc = Math.pow(10, concExp);
    document.getElementById('ph-conc-val').textContent = conc.toExponential(4) + '';

    const sel = substanceSel.selectedOptions[0];
    const ka = parseFloat(sel.dataset.ka || 0);
    const kb = parseFloat(sel.dataset.kb || 0);
    const {ph, detail} = calcPH(type, subtype, conc, ka, kb);

    phDisplay.textContent = ph.toFixed(2);
    phCalc.innerHTML = detail.split('\n').map(l => `<div style="color:#4338ca;">${l}</div>`).join('');

    const color = phToColor(ph);
    phDisplay.style.color = color;

    let labelText, labelStyle;
    if (ph < 6) { labelText = `Asam (pH ${ph.toFixed(2)})`; labelStyle = 'background:rgba(239,68,68,0.2); color:#f87171;'; }
    else if (ph > 8) { labelText = `Basa (pH ${ph.toFixed(2)})`; labelStyle = 'background:rgba(59,130,246,0.2); color:#60a5fa;'; }
    else { labelText = `Netral (pH ${ph.toFixed(2)})`; labelStyle = 'background:rgba(45,212,191,0.2); color:#2dd4bf;'; }
    phLabel.textContent = labelText; phLabel.style = labelStyle;

    drawScale(ph);
    renderIndicators(ph);
    initParticles(ph, type, subtype, conc);
  }

  function phToColor(ph) {
    if (ph < 2) return '#ef4444'; if (ph < 4) return '#f97316';
    if (ph < 6) return '#eab308'; if (ph < 8) return '#22c55e';
    if (ph < 10) return '#3b82f6'; if (ph < 12) return '#6366f1'; return '#7c3aed';
  }

  function drawScale(ph) {
    const c = document.getElementById('ph-scale-canvas');
    const ctx = c.getContext('2d');
    const W = c.width, H = c.height;
    ctx.clearRect(0,0,W,H);

    const grad = ctx.createLinearGradient(0,0,W,0);
    const stops = ['#ef4444','#f97316','#eab308','#84cc16','#22c55e','#14b8a6','#3b82f6','#6366f1','#7c3aed'];
    stops.forEach((c,i) => grad.addColorStop(i/(stops.length-1), c));
    ctx.fillStyle = grad; ctx.beginPath();
    ctx.roundRect(0, 15, W, 20, 10); ctx.fill();

    // Ticks
    for (let i=0; i<=14; i++) {
      const x = (i/14)*W;
      ctx.fillStyle = 'rgba(0,0,0,0.7)'; ctx.font = '8px sans-serif';
      ctx.textAlign = 'center'; ctx.fillText(i, x, 50);
    }

    // Indicator line
    const px = (ph/14) * W;
    ctx.fillStyle='#1e293b'; ctx.shadowColor = '#fff'; ctx.shadowBlur = 6;
    ctx.beginPath(); ctx.arc(px, 25, 8, 0, Math.PI*2); ctx.fill();
    ctx.shadowBlur = 0;
    ctx.fillStyle = phToColor(ph); ctx.beginPath(); ctx.arc(px, 25, 5.5, 0, Math.PI*2); ctx.fill();

    // Labels
    ctx.fillStyle = 'rgba(239,68,68,0.8)'; ctx.font = 'bold 8px sans-serif'; ctx.textAlign = 'left'; ctx.fillText('ASAM', 2, 12);
    ctx.fillStyle = 'rgba(59,130,246,0.8)'; ctx.textAlign = 'right'; ctx.fillText('BASA', W-2, 12);
    ctx.fillStyle = 'rgba(0,0,0,0.5)'; ctx.textAlign = 'center'; ctx.fillText('NETRAL', W/2, 12);
  }

  function renderIndicators(ph) {
    const list = document.getElementById('indicator-list');
    list.innerHTML = indicators.map(ind => {
      let color, state;
      if (ph < ind.range[0]) { color = ind.acidColor; state = 'Asam (warna 1)'; }
      else if (ph > ind.range[1]) { color = ind.baseColor; state = 'Basa (warna 2)'; }
      else { color = `linear-gradient(90deg, ${ind.acidColor}, ${ind.baseColor})`; state = `Transisi (${ind.range[0]}-${ind.range[1]})`; }

      const bgStyle = color.includes('gradient') ? `background:${color};` : color === 'transparent' ? 'background:rgba(0,0,0,0.05); border:1px dashed rgba(0,0,0,0.2);' : `background:${color};`;
      return `<div class="flex items-center justify-between text-xs">
        <span style="color:#64748b;">${ind.name}</span>
        <div class="flex items-center gap-2">
          <div class="w-8 h-4 rounded" style="${bgStyle}"></div>
          <span style="color:#64748b; font-size:10px;">${state}</span>
        </div>
      </div>`;
    }).join('');
  }

  // Particle animation
  function initParticles(ph, type, subtype, conc) {
    cancelAnimationFrame(animId2);
    const c2 = document.getElementById('ph-particle-canvas');
    const ctx2 = c2.getContext('2d');
    const W = c2.width, H = c2.height;
    particles = [];
    const n = 40;
    // ratio of H+ vs OH-
    let hRatio = ph < 7 ? (7 - ph) / 7 : 0;
    let ohRatio = ph > 7 ? (ph - 7) / 7 : 0;

    for (let i=0; i<n; i++) {
      let ptype = 'neutral';
      const r = Math.random();
      if (r < hRatio * 0.8) ptype = 'h';
      else if (r < hRatio * 0.8 + ohRatio * 0.8) ptype = 'oh';
      particles.push({
        x: Math.random()*W, y: Math.random()*H,
        vx: (Math.random()-0.5)*1.2, vy: (Math.random()-0.5)*1.2,
        type: ptype, r: ptype==='neutral'?4:3
      });
    }

    function drawParticles() {
      ctx2.clearRect(0,0,W,H);
      particles.forEach(p => {
        p.x += p.vx; p.y += p.vy;
        if (p.x<0||p.x>W) p.vx*=-1; if (p.y<0||p.y>H) p.vy*=-1;
        const color = p.type==='h'?'#ef4444': p.type==='oh'?'#3b82f6':'#94a3b8';
        const grd = ctx2.createRadialGradient(p.x,p.y,0,p.x,p.y,p.r*2);
        grd.addColorStop(0, color.replace(')', ',0.8)').replace('rgb','rgba'));
        grd.addColorStop(1, 'rgba(0,0,0,0)');
        ctx2.beginPath(); ctx2.arc(p.x,p.y,p.r*2,0,Math.PI*2); ctx2.fillStyle=grd; ctx2.fill();
        ctx2.beginPath(); ctx2.arc(p.x,p.y,p.r,0,Math.PI*2); ctx2.fillStyle=color; ctx2.fill();
        ctx2.fillStyle='#fff'; ctx2.font='6px sans-serif'; ctx2.textAlign='center';
        ctx2.fillText(p.type==='h'?'H⁺':p.type==='oh'?'OH⁻':'M', p.x, p.y+2);
      });
      animId2 = requestAnimationFrame(drawParticles);
    }
    drawParticles();
  }

  substanceSel.addEventListener('change', update);
  concSlider.addEventListener('input', update);
  update();
})();
</script>
