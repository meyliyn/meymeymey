{{-- 🌡️ SIMULASI: TERMOKIMIA --}}
<div class="space-y-4">
  <div class="grid lg:grid-cols-2 gap-6">

    {{-- Reaksi Ekso/Endoterm --}}
    <div class="pro-card p-5 space-y-4">
      <h4 class="font-bold text-sm" style="color:#1e293b;">🔥 Kalorimeter Interaktif</h4>
      <div>
        <label class="text-xs font-semibold mb-1 block" style="color:#64748b;">Pilih Reaksi</label>
        <select id="thermo-reaction" class="w-full p-2.5 rounded-xl text-sm"
                style="background:#f8fafc; border:1px solid #e2e8f0; color:#1e293b;">
          <option value="exo|-890|CH4+2O2→CO2+2H2O|1">CH₄ + 2O₂ → CO₂ + 2H₂O (ΔH=-890 kJ/mol)</option>
          <option value="exo|-572|2H2+O2→2H2O|2">2H₂ + O₂ → 2H₂O (ΔH=-572 kJ/mol)</option>
          <option value="exo|-1560|C12H22O11+12O2→12CO2+11H2O|1">Pembakaran Gula C₁₂H₂₂O₁₁ (ΔH=-1560 kJ)</option>
          <option value="endo|+393|CaCO3→CaO+CO2|1">CaCO₃ → CaO + CO₂ (ΔH=+393 kJ/mol)</option>
          <option value="endo|+181|N2+O2→2NO|2">N₂ + O₂ → 2NO (ΔH=+181 kJ/mol)</option>
          <option value="endo|+483|H2O→H2+0.5O2|1">Elektrolisis H₂O (ΔH=+483 kJ/mol)</option>
        </select>
      </div>
      <div>
        <label class="text-xs font-semibold mb-1 block" style="color:#64748b;">Jumlah Mol Reaksi: <span id="thermo-mol-val">1.0</span> mol</label>
        <input type="range" id="thermo-mol" min="1" max="50" value="10" class="w-full accent-orange-500">
      </div>
      <div>
        <label class="text-xs font-semibold mb-1 block" style="color:#64748b;">Massa Air Kalorimeter: <span id="thermo-mass-val">100</span> g</label>
        <input type="range" id="thermo-mass" min="50" max="500" value="100" class="w-full accent-blue-500">
      </div>
      <button onclick="runCalorimeter()" class="btn-primary w-full text-sm py-2.5">
        🧪 Jalankan Reaksi
      </button>

      {{-- Thermometer Canvas --}}
      <div class="flex gap-4 items-end">
        <canvas id="thermo-canvas" width="80" height="220" class="rounded-xl" style="background:#f8fafc;"></canvas>
        <div class="flex-1 space-y-2 text-xs">
          <div class="p-3 rounded-xl" style="background:rgba(239,68,68,0.1); border:1px solid rgba(239,68,68,0.25);">
            <div style="color:#ef4444;">Jenis Reaksi</div>
            <div class="font-bold text-base" id="thermo-type" style="color:#1e293b;">—</div>
          </div>
          <div class="p-3 rounded-xl" style="background:rgba(251,191,36,0.1); border:1px solid rgba(251,191,36,0.25);">
            <div style="color:#fbbf24;">ΔH total</div>
            <div class="font-bold text-lg font-mono" id="thermo-dh" style="color:#1e293b;">— kJ</div>
          </div>
          <div class="p-3 rounded-xl" style="background:rgba(59,130,246,0.1); border:1px solid rgba(59,130,246,0.25);">
            <div style="color:#3b82f6;">ΔT air</div>
            <div class="font-bold text-lg font-mono" id="thermo-dt" style="color:#1e293b;">— °C</div>
          </div>
          <div class="p-3 rounded-xl" style="background:rgba(45,212,191,0.1); border:1px solid rgba(45,212,191,0.25);">
            <div style="color:#2dd4bf;">T akhir (dari 25°C)</div>
            <div class="font-bold text-xl font-mono" id="thermo-tf" style="color:#1e293b;">25.0 °C</div>
          </div>
        </div>
      </div>
    </div>

    {{-- Hukum Hess --}}
    <div class="pro-card p-5 space-y-4">
      <h4 class="font-bold text-sm" style="color:#1e293b;">📐 Hukum Hess & Energi Ikatan</h4>

      <div class="space-y-3">
        <p class="text-xs" style="color:#64748b;">Tentukan ΔH reaksi target menggunakan dua tahap reaksi antara (Hukum Hess):</p>
        <div class="space-y-2">
          <div class="flex items-center gap-2">
            <span class="text-xs w-20" style="color:#fb7185;">Reaksi 1:</span>
            <input id="hess-r1" type="text" value="A → B" class="flex-1 p-1.5 rounded-lg text-xs"
                   style="background:rgba(0,0,0,0.3); border:1px solid rgba(251,113,133,0.3); color:#1e293b;">
            <input id="hess-h1" type="number" value="-200" class="w-20 p-1.5 rounded-lg text-xs font-mono"
                   style="background:rgba(0,0,0,0.3); border:1px solid rgba(251,113,133,0.3); color:#1e293b;">
            <span class="text-xs" style="color:#64748b;">kJ</span>
          </div>
          <div class="flex items-center gap-2">
            <span class="text-xs w-20" style="color:#2dd4bf;">Reaksi 2:</span>
            <input id="hess-r2" type="text" value="B → C" class="flex-1 p-1.5 rounded-lg text-xs"
                   style="background:rgba(0,0,0,0.3); border:1px solid #ccfbf1; color:#1e293b;">
            <input id="hess-h2" type="number" value="-150" class="w-20 p-1.5 rounded-lg text-xs font-mono"
                   style="background:rgba(0,0,0,0.3); border:1px solid #ccfbf1; color:#1e293b;">
            <span class="text-xs" style="color:#64748b;">kJ</span>
          </div>
          <div class="flex items-center gap-2">
            <span class="text-xs w-20" style="color:#fbbf24;">Reaksi 3:</span>
            <input id="hess-r3" type="text" value="0" class="flex-1 p-1.5 rounded-lg text-xs"
                   style="background:rgba(0,0,0,0.3); border:1px solid rgba(251,191,36,0.3); color:#1e293b;">
            <input id="hess-h3" type="number" value="0" class="w-20 p-1.5 rounded-lg text-xs font-mono"
                   style="background:rgba(0,0,0,0.3); border:1px solid rgba(251,191,36,0.3); color:#1e293b;">
            <span class="text-xs" style="color:#64748b;">kJ</span>
          </div>
        </div>
        <div id="hess-result" class="p-3 rounded-xl text-sm font-bold text-center"
             style="background:rgba(99,102,241,0.15); border:1px solid #e2e8f0; color:#818cf8;">
          ΔH target (A→C) = −350 kJ
        </div>
        <canvas id="hess-diagram" width="360" height="160" class="w-full rounded-xl" style="background:#f8fafc;"></canvas>
      </div>

      {{-- Energi Ikatan --}}
      <div class="space-y-2">
        <h5 class="text-xs font-bold" style="color:#1e293b;">⚡ Kalkulator Energi Ikatan</h5>
        <p class="text-[10px]" style="color:#64748b;">ΔH = Σ Energi Ikatan Putus − Σ Energi Ikatan Baru</p>
        <div class="grid grid-cols-2 gap-2">
          <div>
            <label class="text-xs" style="color:#fb7185;">Ikatan Putus (kJ/mol)</label>
            <input id="ei-break" type="number" value="436" class="w-full p-1.5 rounded-lg text-xs font-mono"
                   style="background:rgba(0,0,0,0.3); border:1px solid rgba(251,113,133,0.3); color:#1e293b;">
          </div>
          <div>
            <label class="text-xs" style="color:#2dd4bf;">Ikatan Terbentuk (kJ/mol)</label>
            <input id="ei-form" type="number" value="498" class="w-full p-1.5 rounded-lg text-xs font-mono"
                   style="background:rgba(0,0,0,0.3); border:1px solid #ccfbf1; color:#1e293b;">
          </div>
        </div>
        <div id="ei-result" class="p-2 rounded-lg text-xs text-center font-mono"
             style="background:#ffffff; color:#fbbf24;">
          ΔH = 436 − 498 = −62 kJ/mol
        </div>
      </div>
    </div>
  </div>
</div>

<script>
(function() {
  function drawThermometer(tempC, maxT) {
    const c = document.getElementById('thermo-canvas');
    const ctx = c.getContext('2d');
    const W = c.width, H = c.height;
    ctx.clearRect(0,0,W,H);
    const cx=W/2, bulbR=14, tubeW=10;
    const tubeTop=30, tubeBot=H-40;
    const fillH = Math.max(0, Math.min(1, (tempC-10)/(maxT-10)));
    const fillY = tubeBot - (tubeBot-tubeTop) * fillH;
    const col = tempC > 40 ? '#ef4444' : tempC > 30 ? '#f97316' : tempC > 25 ? '#eab308' : '#3b82f6';

    // Tube bg
    ctx.fillStyle='rgba(0,0,0,0.05)'; ctx.beginPath(); ctx.roundRect(cx-tubeW/2, tubeTop, tubeW, tubeBot-tubeTop, 5); ctx.fill();
    // Fill
    ctx.fillStyle=col; ctx.beginPath(); ctx.roundRect(cx-tubeW/2, fillY, tubeW, tubeBot-fillY, 3); ctx.fill();
    // Bulb
    const bulbGrd = ctx.createRadialGradient(cx,tubeBot+bulbR,0,cx,tubeBot+bulbR,bulbR);
    bulbGrd.addColorStop(0, col); bulbGrd.addColorStop(1, col+'55');
    ctx.beginPath(); ctx.arc(cx, tubeBot+bulbR, bulbR, 0, Math.PI*2); ctx.fillStyle=bulbGrd; ctx.fill();
    // Tube border
    ctx.strokeStyle='rgba(0,0,0,0.2)'; ctx.lineWidth=1.5;
    ctx.beginPath(); ctx.roundRect(cx-tubeW/2, tubeTop, tubeW, tubeBot-tubeTop, 5); ctx.stroke();

    // Ticks
    for (let i=0; i<=5; i++) {
      const y = tubeBot - (tubeBot-tubeTop)*(i/5);
      const t = 10 + (maxT-10)*(i/5);
      ctx.strokeStyle='rgba(0,0,0,0.3)'; ctx.lineWidth=1;
      ctx.beginPath(); ctx.moveTo(cx+tubeW/2, y); ctx.lineTo(cx+tubeW/2+8, y); ctx.stroke();
      ctx.fillStyle='rgba(0,0,0,0.5)'; ctx.font='8px sans-serif'; ctx.textAlign='left';
      ctx.fillText(t.toFixed(0)+'°', cx+tubeW/2+10, y+3);
    }
    // Value
    ctx.fillStyle=col; ctx.font='bold 11px sans-serif'; ctx.textAlign='center';
    ctx.fillText(tempC.toFixed(1)+'°C', cx, tubeTop-8);
  }

  window.runCalorimeter = function() {
    const parts = document.getElementById('thermo-reaction').value.split('|');
    const rxnType = parts[0], dhPerMol = parseFloat(parts[1]);
    const molSlider = parseFloat(document.getElementById('thermo-mol').value) / 10;
    const mass = parseFloat(document.getElementById('thermo-mass').value);
    const c_water = 4.18; // J/g°C
    const T0 = 25;

    const dhTotal = dhPerMol * molSlider;
    const q = Math.abs(dhTotal) * 1000; // J
    const dT = rxnType==='exo' ? q/(mass*c_water) : -q/(mass*c_water);
    const Tf = T0 + dT;

    document.getElementById('thermo-type').textContent = rxnType==='exo' ? '🔥 Eksoterm (ΔH < 0)' : '❄️ Endoterm (ΔH > 0)';
    document.getElementById('thermo-dh').textContent = dhTotal.toFixed(1) + ' kJ';
    document.getElementById('thermo-dt').textContent = (dT>0?'+':'')+dT.toFixed(2) + ' °C';
    document.getElementById('thermo-tf').textContent = Tf.toFixed(1) + ' °C';
    document.getElementById('thermo-mol-val').textContent = molSlider.toFixed(1);
    document.getElementById('thermo-mass-val').textContent = mass;

    const maxT = Math.max(80, Tf + 10);
    drawThermometer(Tf, maxT);
  };

  // Hukum Hess live
  function updateHess() {
    const h1 = parseFloat(document.getElementById('hess-h1').value)||0;
    const h2 = parseFloat(document.getElementById('hess-h2').value)||0;
    const h3 = parseFloat(document.getElementById('hess-h3').value)||0;
    const total = h1 + h2 + h3;
    document.getElementById('hess-result').textContent = `ΔH reaksi target = ${total > 0 ? '+' : ''}${total.toFixed(1)} kJ`;
    document.getElementById('hess-result').style.color = total < 0 ? '#ef4444' : total > 0 ? '#3b82f6' : '#2dd4bf';
    drawHessDiagram(h1, h2, h3, total);
  }

  function drawHessDiagram(h1, h2, h3, total) {
    const c = document.getElementById('hess-diagram');
    const ctx = c.getContext('2d');
    const W = c.width, H = c.height;
    ctx.clearRect(0,0,W,H);

    const steps = [0, h1, h1+h2, h1+h2+h3];
    const minV = Math.min(...steps), maxV = Math.max(...steps);
    const range = maxV-minV || 1;
    const pad={l:40, r:20, t:20, b:20};
    const ch=H-pad.t-pad.b, cw=W-pad.l-pad.r;

    const toY = v => pad.t + ch - ((v-minV)/range)*ch;
    const xs = [pad.l, pad.l+cw/3, pad.l+cw*2/3, pad.l+cw];
    const labels = ['Reaktan','Antara 1','Antara 2','Produk'];

    for (let i=0; i<4; i++) {
      const y = toY(steps[i]);
      ctx.fillStyle='rgba(99,102,241,0.3)'; ctx.beginPath();
      ctx.roundRect(xs[i]-25, y-5, 50, 10, 3); ctx.fill();
      ctx.fillStyle='#1e293b'; ctx.font='8px sans-serif'; ctx.textAlign='center';
      ctx.fillText(labels[i], xs[i], y+16);
      ctx.fillStyle='#fbbf24'; ctx.fillText(steps[i].toFixed(0)+' kJ', xs[i], y-10);

      if (i>0) {
        const dh = steps[i]-steps[i-1];
        ctx.beginPath(); ctx.moveTo(xs[i-1], toY(steps[i-1]));
        ctx.lineTo(xs[i], toY(steps[i]));
        ctx.strokeStyle = dh<0?'#ef4444':'#3b82f6'; ctx.lineWidth=2; ctx.stroke();
      }
    }
    // Direct arrow
    ctx.setLineDash([4,4]);
    ctx.beginPath(); ctx.moveTo(xs[0], toY(steps[0])); ctx.lineTo(xs[3], toY(steps[0]));
    ctx.strokeStyle='rgba(0,0,0,0.2)'; ctx.lineWidth=1; ctx.stroke();
    ctx.setLineDash([]);
  }

  // Energi ikatan
  function updateEI() {
    const br = parseFloat(document.getElementById('ei-break').value)||0;
    const fm = parseFloat(document.getElementById('ei-form').value)||0;
    const dh = br - fm;
    document.getElementById('ei-result').textContent = `ΔH = ${br} − ${fm} = ${dh > 0?'+':''}${dh.toFixed(1)} kJ/mol (${dh<0?'Eksoterm':'dh>0?Endoterm:Netral'})`;
    document.getElementById('ei-result').style.color = dh<0?'#ef4444':dh>0?'#3b82f6':'#2dd4bf';
  }

  ['hess-h1','hess-h2','hess-h3'].forEach(id=>document.getElementById(id).addEventListener('input', updateHess));
  ['ei-break','ei-form'].forEach(id=>document.getElementById(id).addEventListener('input', updateEI));
  ['thermo-mol','thermo-mass'].forEach(id=>document.getElementById(id).addEventListener('input', ()=>{
    document.getElementById('thermo-mol-val').textContent = (parseFloat(document.getElementById('thermo-mol').value)/10).toFixed(1);
    document.getElementById('thermo-mass-val').textContent = document.getElementById('thermo-mass').value;
  }));

  updateHess(); updateEI(); drawThermometer(25, 80);
})();
</script>
