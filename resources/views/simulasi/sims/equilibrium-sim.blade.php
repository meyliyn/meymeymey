{{-- ⚖️ SIMULASI: KESETIMBANGAN KIMIA & ASAS LE CHATELIER --}}
<div class="space-y-4">
  <div class="grid lg:grid-cols-3 gap-6">

    {{-- Controls --}}
    <div class="pro-card p-5 space-y-4">
      <h4 class="font-bold text-sm" style="color:#1e293b;">⚙️ Sistem Kesetimbangan</h4>
      <div>
        <label class="text-xs font-semibold mb-1 block" style="color:#64748b;">Pilih Reaksi</label>
        <select id="eq-reaction" class="w-full p-2.5 rounded-xl text-sm"
                style="background:#f8fafc; border:1px solid #e2e8f0; color:#1e293b;">
          <option value="N2+3H2=2NH3|exo|0.5|exo">N₂ + 3H₂ ⇌ 2NH₃ (Haber, Eksoterm)</option>
          <option value="2SO2+O2=2SO3|exo|0.3|exo">2SO₂ + O₂ ⇌ 2SO₃ (Eksoterm)</option>
          <option value="CO+3H2=CH4+H2O|exo|1.0|exo">CO + 3H₂ ⇌ CH₄ + H₂O</option>
          <option value="N2+O2=2NO|endo|1e-31|endo">N₂ + O₂ ⇌ 2NO (Endoterm)</option>
          <option value="H2+I2=2HI|none|54|none">H₂ + I₂ ⇌ 2HI (Kc=54 pada 430°C)</option>
        </select>
      </div>

      {{-- Konsentrasi Awal --}}
      <div class="space-y-2">
        <p class="text-xs font-bold" style="color:#64748b;">Konsentrasi Awal (M)</p>
        <div class="flex gap-2 items-center">
          <label class="text-xs w-16" style="color:#fb7185;">[A]₀</label>
          <input type="number" id="eq-a0" value="1.0" step="0.1" min="0.1" class="flex-1 p-1.5 rounded-lg text-xs font-mono"
                 style="background:rgba(0,0,0,0.3); border:1px solid rgba(251,113,133,0.3); color:#1e293b;">
        </div>
        <div class="flex gap-2 items-center">
          <label class="text-xs w-16" style="color:#2dd4bf;">[B]₀</label>
          <input type="number" id="eq-b0" value="1.0" step="0.1" min="0.1" class="flex-1 p-1.5 rounded-lg text-xs font-mono"
                 style="background:rgba(0,0,0,0.3); border:1px solid #ccfbf1; color:#1e293b;">
        </div>
      </div>

      {{-- Le Chatelier --}}
      <div class="space-y-2">
        <p class="text-xs font-bold" style="color:#64748b;">Gangguan Le Chatelier</p>
        <button onclick="applyDisturbance('addA')" class="w-full py-2 rounded-xl text-xs font-bold transition-all"
                style="background:rgba(251,113,133,0.2); border:1px solid rgba(251,113,133,0.3); color:#fb7185;">
          ➕ Tambah [A]
        </button>
        <button onclick="applyDisturbance('addB')" class="w-full py-2 rounded-xl text-xs font-bold transition-all"
                style="background:rgba(45,212,191,0.2); border:1px solid #ccfbf1; color:#2dd4bf;">
          ➕ Tambah [B]
        </button>
        <button onclick="applyDisturbance('removeC')" class="w-full py-2 rounded-xl text-xs font-bold transition-all"
                style="background:rgba(251,191,36,0.2); border:1px solid rgba(251,191,36,0.3); color:#fbbf24;">
          ➖ Kurangi [C]
        </button>
        <button onclick="applyDisturbance('tempUp')" class="w-full py-2 rounded-xl text-xs font-bold transition-all"
                style="background:rgba(239,68,68,0.2); border:1px solid rgba(239,68,68,0.3); color:#ef4444;">
          🌡️ Naikkan Suhu
        </button>
        <button onclick="resetEq()" class="w-full py-2 rounded-xl text-xs font-bold transition-all"
                style="background:rgba(99,102,241,0.2); border:1px solid #e2e8f0; color:#818cf8;">
          🔄 Reset
        </button>
      </div>

      {{-- Status --}}
      <div id="eq-status" class="p-3 rounded-xl text-xs text-center"
           style="background:rgba(45,212,191,0.1); border:1px solid #ccfbf1; color:#2dd4bf;">
        Kesetimbangan Tercapai
      </div>
    </div>

    {{-- Chart --}}
    <div class="lg:col-span-2 space-y-4">
      <div class="pro-card p-4">
        <h4 class="font-bold text-sm mb-3" style="color:#1e293b;">📈 Konsentrasi vs Waktu</h4>
        <canvas id="eq-chart" width="520" height="240" class="w-full rounded-xl" style="background:#f8fafc;"></canvas>
      </div>
      <div class="pro-card p-4">
        <h4 class="font-bold text-sm mb-3" style="color:#1e293b;">⚖️ Status Kesetimbangan Saat Ini</h4>
        <div class="grid grid-cols-3 gap-3 text-xs text-center">
          <div class="p-3 rounded-xl" style="background:rgba(251,113,133,0.1); border:1px solid rgba(251,113,133,0.3);">
            <div style="color:#fb7185;" class="font-bold text-xs">Konsentrasi A</div>
            <div class="text-xl font-black font-mono mt-1" id="conc-a-display" style="color:#1e293b;">—</div>
          </div>
          <div class="p-3 rounded-xl" style="background:rgba(45,212,191,0.1); border:1px solid #ccfbf1;">
            <div style="color:#2dd4bf;" class="font-bold text-xs">Konsentrasi B</div>
            <div class="text-xl font-black font-mono mt-1" id="conc-b-display" style="color:#1e293b;">—</div>
          </div>
          <div class="p-3 rounded-xl" style="background:rgba(251,191,36,0.1); border:1px solid rgba(251,191,36,0.3);">
            <div style="color:#fbbf24;" class="font-bold text-xs">Konsentrasi C</div>
            <div class="text-xl font-black font-mono mt-1" id="conc-c-display" style="color:#1e293b;">—</div>
          </div>
        </div>
        <div class="mt-3 p-3 rounded-xl" style="background:rgba(99,102,241,0.1); border:1px solid #e2e8f0;">
          <div class="text-xs font-bold mb-1" style="color:#818cf8;">Nilai Kc (Tetapan Kesetimbangan)</div>
          <div class="text-lg font-black font-mono" id="kc-display" style="color:#1e293b;">—</div>
          <div class="text-xs mt-1" id="kc-compare" style="color:#64748b;"></div>
        </div>
      </div>
    </div>
  </div>
</div>

<script>
(function() {
  let history = {a:[], b:[], c:[]};
  let cA, cB, cC, Kc, type, animRunning=false, animId4;

  function parseReaction() {
    const val = document.getElementById('eq-reaction').value.split('|');
    type = val[1];
    Kc = parseFloat(val[2]);
  }

  function resetEq() {
    parseReaction();
    cA = parseFloat(document.getElementById('eq-a0').value);
    cB = parseFloat(document.getElementById('eq-b0').value);
    cC = 0.001;
    history = {a:[cA],b:[cB],c:[cC]};
    runAnimation();
  }

  function runAnimation() {
    cancelAnimationFrame(animId4);
    animRunning = true;
    let step=0;

    function tick() {
      // Simple approximation: shift concentrations toward equilibrium
      const Qc = (cC*cC) / (cA * cB * cB * cB + 1e-20);
      const shift = (Kc - Qc) / (Kc + Qc + 0.01) * 0.02;
      cA = Math.max(0.001, cA - shift);
      cB = Math.max(0.001, cB - shift * 3);
      cC = Math.max(0.001, cC + shift * 2);

      history.a.push(cA); history.b.push(cB); history.c.push(cC);
      if (history.a.length > 120) {
        history.a.shift(); history.b.shift(); history.c.shift();
      }

      updateDisplays();
      drawChart();

      const atEq = Math.abs(shift) < 0.00005;
      document.getElementById('eq-status').textContent = atEq ? '✅ Kesetimbangan Tercapai' : '⏳ Menuju Kesetimbangan...';
      document.getElementById('eq-status').style.color = atEq ? '#2dd4bf' : '#fbbf24';

      step++;
      if (step < 200) animId4 = requestAnimationFrame(tick);
    }
    tick();
  }

  window.applyDisturbance = function(type_d) {
    const status = document.getElementById('eq-status');
    if (type_d==='addA') { cA *= 2; status.textContent = '⚠️ [A] ditambah → kesetimbangan bergeser ke kanan'; }
    else if (type_d==='addB') { cB *= 2; status.textContent = '⚠️ [B] ditambah → kesetimbangan bergeser ke kanan'; }
    else if (type_d==='removeC') { cC *= 0.5; status.textContent = '⚠️ [C] dikurangi → kesetimbangan bergeser ke kanan'; }
    else if (type_d==='tempUp') {
      if (type==='exo') { Kc *= 0.5; status.textContent = '⚠️ Suhu naik → Kc turun (reaksi eksoterm), geser ke kiri'; }
      else { Kc *= 2; status.textContent = '⚠️ Suhu naik → Kc naik (reaksi endoterm), geser ke kanan'; }
    }
    status.style.color = '#fbbf24';
    runAnimation();
  };

  window.resetEq = resetEq;

  function updateDisplays() {
    document.getElementById('conc-a-display').textContent = cA.toFixed(4);
    document.getElementById('conc-b-display').textContent = cB.toFixed(4);
    document.getElementById('conc-c-display').textContent = cC.toFixed(4);
    const Qc = (cC*cC) / (cA * cB * cB * cB + 1e-20);
    document.getElementById('kc-display').textContent = Kc.toExponential(3);
    const compare = Qc < Kc*0.95 ? '← Qc < Kc: Reaksi bergeser ke kanan (→ produk)' :
                    Qc > Kc*1.05 ? '→ Qc > Kc: Reaksi bergeser ke kiri (→ reaktan)' :
                    '✅ Qc ≈ Kc: Sistem dalam kesetimbangan';
    document.getElementById('kc-compare').textContent = compare;
  }

  function drawChart() {
    const c = document.getElementById('eq-chart');
    const ctx = c.getContext('2d');
    const W = c.width, H = c.height;
    ctx.clearRect(0,0,W,H);

    const all = [...history.a, ...history.b, ...history.c];
    const maxVal = Math.max(...all, 0.1);
    const pad = {l:40, r:20, t:20, b:30};
    const cw = W - pad.l - pad.r, ch = H - pad.t - pad.b;

    // Grid
    ctx.strokeStyle = 'rgba(0,0,0,0.05)'; ctx.lineWidth=1;
    for (let i=0; i<=5; i++) {
      const y = pad.t + ch - (i/5)*ch;
      ctx.beginPath(); ctx.moveTo(pad.l, y); ctx.lineTo(W-pad.r, y); ctx.stroke();
      ctx.fillStyle='rgba(0,0,0,0.3)'; ctx.font='9px sans-serif'; ctx.textAlign='right';
      ctx.fillText((maxVal*i/5).toFixed(3), pad.l-4, y+3);
    }

    function drawLine(data, color, label) {
      if (data.length < 2) return;
      ctx.beginPath();
      data.forEach((v, i) => {
        const x = pad.l + (i/(data.length-1)) * cw;
        const y = pad.t + ch - (v/maxVal) * ch;
        i===0 ? ctx.moveTo(x,y) : ctx.lineTo(x,y);
      });
      ctx.strokeStyle = color; ctx.lineWidth=2.5; ctx.stroke();
      // Legend
    }

    drawLine(history.a, '#fb7185', '[A]');
    drawLine(history.b, '#2dd4bf', '[B]');
    drawLine(history.c, '#fbbf24', '[C]');

    // Legend
    const legend = [{c:'#fb7185',l:'[A] Reaktan'},{c:'#2dd4bf',l:'[B] Reaktan'},{c:'#fbbf24',l:'[C] Produk'}];
    legend.forEach((l,i) => {
      ctx.fillStyle=l.c; ctx.fillRect(pad.l + i*120, H-15, 12, 6);
      ctx.fillStyle='rgba(0,0,0,0.6)'; ctx.font='9px sans-serif'; ctx.textAlign='left';
      ctx.fillText(l.l, pad.l + i*120 + 15, H-9);
    });

    ctx.fillStyle='rgba(0,0,0,0.3)'; ctx.font='9px sans-serif'; ctx.textAlign='center';
    ctx.fillText('Waktu (langkah simulasi) →', W/2, H-2);
  }

  document.getElementById('eq-reaction').addEventListener('change', resetEq);
  document.getElementById('eq-a0').addEventListener('change', resetEq);
  document.getElementById('eq-b0').addEventListener('change', resetEq);
  resetEq();
})();
</script>
