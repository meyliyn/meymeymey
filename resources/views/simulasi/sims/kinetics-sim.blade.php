{{-- ⚡ SIMULASI: LAJU REAKSI & TEORI TUMBUKAN --}}
<div class="space-y-4">
  <div class="grid lg:grid-cols-3 gap-6">

    {{-- Controls --}}
    <div class="space-y-4 pro-card p-5">
      <h4 class="font-bold text-sm" style="color:#1e293b;">⚙️ Faktor Laju Reaksi</h4>
      <div>
        <label class="text-xs font-semibold mb-1 block" style="color:#fbbf24;">🌡️ Suhu (T): <span id="temp-val">25</span>°C</label>
        <input type="range" id="sim-temp" min="0" max="100" value="25" class="w-full accent-yellow-400">
      </div>
      <div>
        <label class="text-xs font-semibold mb-1 block" style="color:#2dd4bf;">💧 Konsentrasi [A]: <span id="conc-val">0.5</span> M</label>
        <input type="range" id="sim-conc" min="1" max="20" value="5" class="w-full accent-teal-400">
      </div>
      <div>
        <label class="text-xs font-semibold mb-1 block" style="color:#818cf8;">⚗️ Luas Permukaan: <span id="surface-val">Normal</span></label>
        <input type="range" id="sim-surface" min="1" max="3" value="1" step="1" class="w-full accent-indigo-500">
      </div>
      <div>
        <label class="text-xs font-semibold mb-1 block" style="color:#fb7185;">⚡ Katalis</label>
        <div class="flex gap-2">
          <button id="cat-off" onclick="setCatalyst(false)" class="flex-1 py-2 rounded-xl text-xs font-bold transition-all"
                  style="background:rgba(251,113,133,0.3); border:1px solid #fb7185; color:#fb7185;">❌ Tanpa</button>
          <button id="cat-on" onclick="setCatalyst(true)" class="flex-1 py-2 rounded-xl text-xs font-bold transition-all"
                  style="background:#ffffff; border:1px solid rgba(251,113,133,0.2); color:#475569;">✅ Dengan</button>
        </div>
      </div>

      {{-- Rate Card --}}
      <div class="p-4 rounded-xl text-center" style="background:rgba(251,191,36,0.1); border:1px solid rgba(251,191,36,0.3);">
        <div class="text-xs font-bold uppercase tracking-wider mb-1" style="color:#fbbf24;">Laju Reaksi (v)</div>
        <div class="text-3xl font-black font-mono" id="rate-display" style="color:#1e293b;">0.000</div>
        <div class="text-xs mt-1" style="color:#64748b;">mol/L·s</div>
        <div class="text-xs mt-2 font-mono" id="rate-formula" style="color:#475569;"></div>
      </div>

      <div class="text-xs space-y-1 p-3 rounded-xl" style="background:#ffffff; border:1px solid #e2e8f0;">
        <div style="color:#64748b;">Tumbukan efektif: <span id="collision-rate" class="font-bold" style="color:#2dd4bf;">—</span></div>
        <div style="color:#64748b;">Ea aktif: <span id="ea-display" class="font-bold" style="color:#fbbf24;">—</span></div>
      </div>
    </div>

    {{-- Collision Canvas --}}
    <div class="lg:col-span-2 space-y-4">
      <div class="pro-card p-4">
        <h4 class="font-bold text-sm mb-2 flex items-center gap-2" style="color:#1e293b;">
          🔬 Visualisasi Tumbukan Molekul
          <span class="text-xs font-normal" id="collision-count" style="color:#64748b;"></span>
        </h4>
        <canvas id="kinetics-canvas" width="520" height="240" class="w-full rounded-xl" style="background:#f8fafc;"></canvas>
      </div>

      {{-- Energy Diagram --}}
      <div class="pro-card p-4">
        <h4 class="font-bold text-sm mb-2" style="color:#1e293b;">📈 Diagram Energi Aktivasi</h4>
        <canvas id="energy-canvas" width="520" height="180" class="w-full rounded-xl" style="background:#f8fafc;"></canvas>
      </div>
    </div>
  </div>

  {{-- Orde Reaksi --}}
  <div class="pro-card p-5 space-y-4">
    <h4 class="font-bold text-sm" style="color:#1e293b;">📐 Menentukan Orde Reaksi dari Data Eksperimen</h4>
    <p class="text-xs" style="color:#64748b;">Masukkan data percobaan untuk menentukan orde reaksi terhadap masing-masing pereaksi.</p>
    <div class="overflow-x-auto">
      <table class="w-full text-xs border-collapse">
        <thead>
          <tr style="background:rgba(99,102,241,0.2);">
            <th class="p-2 rounded-l text-left" style="color:#4338ca;">Percobaan</th>
            <th class="p-2 text-center" style="color:#fb7185;">[A] (M)</th>
            <th class="p-2 text-center" style="color:#2dd4bf;">[B] (M)</th>
            <th class="p-2 text-center rounded-r" style="color:#fbbf24;">v (M/s)</th>
          </tr>
        </thead>
        <tbody>
          <tr>
            <td class="p-2 text-center" style="color:#475569;">1</td>
            <td><input type="number" class="orde-data w-full p-1 rounded text-center font-mono" data-row="0" data-col="a" value="0.1" step="any" style="background:rgba(0,0,0,0.3); color:#1e293b; border:1px solid rgba(251,113,133,0.2);"></td>
            <td><input type="number" class="orde-data w-full p-1 rounded text-center font-mono" data-row="0" data-col="b" value="0.1" step="any" style="background:rgba(0,0,0,0.3); color:#1e293b; border:1px solid #ccfbf1;"></td>
            <td><input type="number" class="orde-data w-full p-1 rounded text-center font-mono" data-row="0" data-col="v" value="2e-4" step="any" style="background:rgba(0,0,0,0.3); color:#1e293b; border:1px solid rgba(251,191,36,0.2);"></td>
          </tr>
          <tr>
            <td class="p-2 text-center" style="color:#475569;">2</td>
            <td><input type="number" class="orde-data w-full p-1 rounded text-center font-mono" data-row="1" data-col="a" value="0.2" step="any" style="background:rgba(0,0,0,0.3); color:#1e293b; border:1px solid rgba(251,113,133,0.2);"></td>
            <td><input type="number" class="orde-data w-full p-1 rounded text-center font-mono" data-row="1" data-col="b" value="0.1" step="any" style="background:rgba(0,0,0,0.3); color:#1e293b; border:1px solid #ccfbf1;"></td>
            <td><input type="number" class="orde-data w-full p-1 rounded text-center font-mono" data-row="1" data-col="v" value="4e-4" step="any" style="background:rgba(0,0,0,0.3); color:#1e293b; border:1px solid rgba(251,191,36,0.2);"></td>
          </tr>
          <tr>
            <td class="p-2 text-center" style="color:#475569;">3</td>
            <td><input type="number" class="orde-data w-full p-1 rounded text-center font-mono" data-row="2" data-col="a" value="0.1" step="any" style="background:rgba(0,0,0,0.3); color:#1e293b; border:1px solid rgba(251,113,133,0.2);"></td>
            <td><input type="number" class="orde-data w-full p-1 rounded text-center font-mono" data-row="2" data-col="b" value="0.2" step="any" style="background:rgba(0,0,0,0.3); color:#1e293b; border:1px solid #ccfbf1;"></td>
            <td><input type="number" class="orde-data w-full p-1 rounded text-center font-mono" data-row="2" data-col="v" value="8e-4" step="any" style="background:rgba(0,0,0,0.3); color:#1e293b; border:1px solid rgba(251,191,36,0.2);"></td>
          </tr>
        </tbody>
      </table>
    </div>
    <button onclick="calcOrde()" class="btn-primary text-xs px-4 py-2">🔍 Hitung Orde Reaksi</button>
    <div id="orde-result" class="text-xs space-y-1 hidden p-4 rounded-xl" style="background:#ffffff; border:1px solid #e2e8f0;"></div>
  </div>
</div>

<script>
(function() {
  let catActive = false, particles3 = [], collisions = 0, animId3;

  window.setCatalyst = function(active) {
    catActive = active;
    document.getElementById('cat-on').style.background = active ? 'rgba(251,113,133,0.3)' : 'rgba(20,20,50,0.4)';
    document.getElementById('cat-on').style.color = active ? '#fb7185' : '#94a3b8';
    document.getElementById('cat-off').style.background = !active ? 'rgba(251,113,133,0.3)' : 'rgba(20,20,50,0.4)';
    document.getElementById('cat-off').style.color = !active ? '#fb7185' : '#94a3b8';
    updateRate();
  };

  function updateRate() {
    const T = parseFloat(document.getElementById('sim-temp').value);
    const concRaw = parseFloat(document.getElementById('sim-conc').value);
    const conc = concRaw / 20;
    const surf = parseInt(document.getElementById('sim-surface').value);
    document.getElementById('temp-val').textContent = T;
    document.getElementById('conc-val').textContent = conc.toFixed(2);
    document.getElementById('surface-val').textContent = ['','Normal','Serbuk','Koloid'][surf];

    const Ea = catActive ? 40 : 80; // kJ/mol
    const R = 8.314;
    const k = Math.exp(-Ea*1000/(R*(T+273.15))) * 1e8 * surf;
    const rate = k * conc * conc;
    const eff = (rate * 1e5).toFixed(1);

    document.getElementById('rate-display').textContent = rate.toExponential(3);
    document.getElementById('ea-display').textContent = Ea + ' kJ/mol';
    document.getElementById('collision-rate').textContent = eff + ' /s';
    document.getElementById('rate-formula').textContent = `k×[A]² = ${k.toExponential(2)} × ${conc.toFixed(2)}²`;

    drawEnergy(Ea, catActive);
    reloadParticles(T, conc, surf);
  }

  function drawEnergy(Ea, cat) {
    const c = document.getElementById('energy-canvas');
    const ctx = c.getContext('2d');
    const W = c.width, H = c.height;
    ctx.clearRect(0,0,W,H);

    const pad = 40;
    // Reaction coordinate path
    const reactH = H - 50, prodH = H - 35, peakH = H - 50 - Ea * 1.2;
    const catPeakH = H - 50 - (Ea * 0.5) * 1.2;

    // Grid
    ctx.strokeStyle = 'rgba(0,0,0,0.05)'; ctx.lineWidth=1;
    for (let y=0; y<=H; y+=30) { ctx.beginPath(); ctx.moveTo(0,y); ctx.lineTo(W,y); ctx.stroke(); }

    function drawCurve(peak, color, label) {
      ctx.beginPath();
      ctx.moveTo(pad, reactH);
      ctx.bezierCurveTo(W*0.25, reactH, W*0.35, peak, W*0.5, peak);
      ctx.bezierCurveTo(W*0.65, peak, W*0.75, prodH, W-pad, prodH);
      ctx.strokeStyle = color; ctx.lineWidth=2.5; ctx.stroke();
      // Label
      ctx.fillStyle = color; ctx.font='bold 10px sans-serif'; ctx.textAlign='center';
      ctx.fillText(label, W*0.5, peak-10);
      // Ea arrow
      ctx.strokeStyle = color+'88'; ctx.lineWidth=1; ctx.setLineDash([3,3]);
      ctx.beginPath(); ctx.moveTo(W*0.45, reactH); ctx.lineTo(W*0.45, peak); ctx.stroke();
      ctx.setLineDash([]);
      ctx.fillStyle = color; ctx.font='10px sans-serif'; ctx.textAlign='right';
      ctx.fillText('Ea', W*0.44, (reactH+peak)/2);
    }

    drawCurve(peakH, '#fbbf24', 'Ea = ' + Ea + ' kJ/mol');
    if (cat) drawCurve(catPeakH, '#2dd4bf', 'Ea katalitik = ' + (Ea*0.5).toFixed(0) + ' kJ/mol');

    // Reactant/Product labels
    ctx.fillStyle='#fb7185'; ctx.font='bold 11px sans-serif'; ctx.textAlign='left';
    ctx.fillText('Reaktan', pad, reactH-8);
    ctx.fillStyle='#818cf8'; ctx.textAlign='right';
    ctx.fillText('Produk', W-pad, prodH-8);

    // Axis
    ctx.fillStyle='rgba(0,0,0,0.4)'; ctx.font='9px sans-serif'; ctx.textAlign='center';
    ctx.fillText('Koordinat Reaksi →', W/2, H-4);
    ctx.save(); ctx.translate(12, H/2); ctx.rotate(-Math.PI/2);
    ctx.fillText('Energi (kJ/mol)', 0, 0); ctx.restore();
  }

  function reloadParticles(T, conc, surf) {
    cancelAnimationFrame(animId3);
    const c = document.getElementById('kinetics-canvas');
    const ctx = c.getContext('2d');
    const W = c.width, H = c.height;
    const speed = 0.5 + T/50;
    const n = Math.floor(conc * 40 + 10) * surf;
    particles3 = Array.from({length: Math.min(n,100)}, () => ({
      x: Math.random()*W, y: Math.random()*H,
      vx: (Math.random()-0.5)*speed*2, vy: (Math.random()-0.5)*speed*2,
      r: 6, type: Math.random()<0.5?'A':'B', reacted: false, reactTimer: 0
    }));
    collisions = 0;

    function step() {
      ctx.fillStyle = 'rgba(3,3,16,0.25)'; ctx.fillRect(0,0,W,H);
      particles3.forEach(p => {
        if (p.reacted) {
          p.reactTimer--;
          if (p.reactTimer <= 0) p.reacted = false;
        }
        p.x += p.vx; p.y += p.vy;
        if (p.x<p.r || p.x>W-p.r) p.vx*=-1;
        if (p.y<p.r || p.y>H-p.r) p.vy*=-1;

        const col = p.reacted ? '#fbbf24' : p.type==='A' ? '#fb7185' : '#2dd4bf';
        const grd = ctx.createRadialGradient(p.x,p.y,0,p.x,p.y,p.r*2);
        grd.addColorStop(0, col+'cc'); grd.addColorStop(1,'rgba(0,0,0,0)');
        ctx.beginPath(); ctx.arc(p.x,p.y,p.r*2,0,Math.PI*2); ctx.fillStyle=grd; ctx.fill();
        ctx.beginPath(); ctx.arc(p.x,p.y,p.r,0,Math.PI*2); ctx.fillStyle=col; ctx.fill();
        ctx.fillStyle='rgba(0,0,0,0.9)'; ctx.font='bold 7px sans-serif'; ctx.textAlign='center'; ctx.textBaseline='middle';
        ctx.fillText(p.reacted?'★':p.type, p.x, p.y);
      });

      // Collision detection
      for (let i=0; i<particles3.length-1; i++) {
        for (let j=i+1; j<particles3.length; j++) {
          const a=particles3[i], b=particles3[j];
          if (a.type!==b.type && !a.reacted && !b.reacted) {
            const dx=a.x-b.x, dy=a.y-b.y, d=Math.sqrt(dx*dx+dy*dy);
            if (d < a.r+b.r+2) {
              collisions++;
              a.reacted=true; b.reacted=true;
              a.reactTimer=15; b.reactTimer=15;
              // Bounce
              const nx=dx/d, ny=dy/d;
              a.vx+=nx; a.vy+=ny; b.vx-=nx; b.vy-=ny;
            }
          }
        }
      }
      document.getElementById('collision-count').textContent = `Tumbukan efektif: ${collisions}`;
      animId3 = requestAnimationFrame(step);
    }
    step();
  }

  window.calcOrde = function() {
    const getData = (row, col) => parseFloat(document.querySelector(`.orde-data[data-row="${row}"][data-col="${col}"]`).value) || 0;
    const a1=getData(0,'a'),a2=getData(1,'a'),a3=getData(2,'a');
    const b1=getData(0,'b'),b2=getData(1,'b'),b3=getData(2,'b');
    const v1=getData(0,'v'),v2=getData(1,'v'),v3=getData(2,'v');

    // orde x (A): bandingkan percobaan 1 dan 2 (B sama)
    let x=0, y=0;
    if (b1===b2 && a1>0 && a2>0 && v1>0 && v2>0)
      x = Math.round(Math.log(v2/v1) / Math.log(a2/a1));
    if (a1===a3 && b1>0 && b3>0 && v1>0 && v3>0)
      y = Math.round(Math.log(v3/v1) / Math.log(b3/b1));

    const k = v1 / (Math.pow(a1,x) * Math.pow(b1,y));
    const total = x + y;
    const res = document.getElementById('orde-result');
    res.classList.remove('hidden');
    res.innerHTML = `
      <div class="font-bold text-sm mb-2" style="color:#1e293b;">Hasil Analisis:</div>
      <div style="color:#fb7185;">Orde terhadap A (x) = <strong>${x}</strong></div>
      <div style="color:#2dd4bf;">Orde terhadap B (y) = <strong>${y}</strong></div>
      <div style="color:#fbbf24;">Orde Total = x + y = <strong>${total}</strong></div>
      <div style="color:#818cf8;" class="mt-1">Persamaan laju: v = k × [A]<sup>${x}</sup> × [B]<sup>${y}</sup></div>
      <div style="color:#64748b; font-mono;">Nilai k = ${k.toExponential(4)}</div>`;
  };

  ['sim-temp','sim-conc','sim-surface'].forEach(id => document.getElementById(id).addEventListener('input', updateRate));
  updateRate();
})();
</script>
