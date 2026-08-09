{{-- 🧮 SIMULASI: KALKULATOR STOIKIOMETRI & MOL --}}
<div class="space-y-4">
  <div class="grid lg:grid-cols-2 gap-6">

    {{-- Konversi Mol --}}
    <div class="pro-card p-5 space-y-4">
      <h4 class="font-bold text-sm flex items-center gap-2" style="color:#1e293b;">⚖️ Konversi Mol (Jembatan Mol)</h4>
      <div>
        <label class="text-xs font-semibold mb-1 block" style="color:#64748b;">Pilih Unsur/Senyawa</label>
        <select id="mol-compound" class="w-full p-2.5 rounded-xl text-sm"
                style="background:#f8fafc; border:1px solid #e2e8f0; color:#1e293b;">
          <option value="H2O|18|1">H₂O (Air, Mr=18)</option>
          <option value="NaCl|58.5|1">NaCl (Garam, Mr=58.5)</option>
          <option value="CO2|44|1">CO₂ (Mr=44)</option>
          <option value="CaCO3|100|1">CaCO₃ (Mr=100)</option>
          <option value="H2SO4|98|1">H₂SO₄ (Mr=98)</option>
          <option value="Fe2O3|160|1">Fe₂O₃ (Mr=160)</option>
          <option value="C6H12O6|180|1">C₆H₁₂O₆ Glukosa (Mr=180)</option>
          <option value="NH3|17|1">NH₃ (Mr=17)</option>
          <option value="HCl|36.5|1">HCl (Mr=36.5)</option>
          <option value="custom|custom|1">🔧 Kustom...</option>
        </select>
      </div>
      <div id="custom-mr-wrap" class="hidden">
        <label class="text-xs font-semibold mb-1 block" style="color:#64748b;">Mr Kustom</label>
        <input type="number" id="custom-mr" placeholder="contoh: 74.5" class="w-full p-2.5 rounded-xl text-sm"
               style="background:#f8fafc; border:1px solid #e2e8f0; color:#1e293b;">
      </div>
      <div>
        <label class="text-xs font-semibold mb-1 block" style="color:#64748b;">Masukkan Nilai</label>
        <div class="flex gap-2">
          <input type="number" id="mol-input" placeholder="0" step="any" class="flex-1 p-2.5 rounded-xl text-sm"
                 style="background:#f8fafc; border:1px solid #e2e8f0; color:#1e293b;">
          <select id="mol-from" class="p-2.5 rounded-xl text-sm"
                  style="background:#f8fafc; border:1px solid #e2e8f0; color:#1e293b;">
            <option value="mol">mol</option>
            <option value="gram">gram</option>
            <option value="liter">liter (STP)</option>
            <option value="partikel">partikel</option>
          </select>
        </div>
      </div>

      {{-- Diagram Jembatan Mol --}}
      <canvas id="mol-bridge-canvas" width="340" height="120" class="w-full rounded-xl" style="background:#f8fafc; border:1px solid #e2e8f0;"></canvas>

      {{-- Results --}}
      <div id="mol-results" class="space-y-2"></div>
    </div>

    {{-- Pereaksi Pembatas --}}
    <div class="pro-card p-5 space-y-4">
      <h4 class="font-bold text-sm flex items-center gap-2" style="color:#1e293b;">🔥 Pereaksi Pembatas</h4>
      <p class="text-xs" style="color:#64748b;">Masukkan reaksi: A + B → C. Tentukan pereaksi mana yang habis lebih dulu.</p>

      <div class="grid grid-cols-2 gap-3">
        <div>
          <label class="text-xs font-semibold mb-1 block" style="color:#fb7185;">Koef. A</label>
          <input type="number" id="lr-coef-a" value="1" min="1" class="w-full p-2 rounded-lg text-sm"
                 style="background:rgba(251,113,133,0.1); border:1px solid rgba(251,113,133,0.3); color:#1e293b;">
        </div>
        <div>
          <label class="text-xs font-semibold mb-1 block" style="color:#2dd4bf;">Koef. B</label>
          <input type="number" id="lr-coef-b" value="1" min="1" class="w-full p-2 rounded-lg text-sm"
                 style="background:rgba(45,212,191,0.1); border:1px solid #ccfbf1; color:#1e293b;">
        </div>
        <div>
          <label class="text-xs font-semibold mb-1 block" style="color:#fb7185;">Mol A (tersedia)</label>
          <input type="number" id="lr-mol-a" value="2" step="any" class="w-full p-2 rounded-lg text-sm"
                 style="background:rgba(251,113,133,0.1); border:1px solid rgba(251,113,133,0.3); color:#1e293b;">
        </div>
        <div>
          <label class="text-xs font-semibold mb-1 block" style="color:#2dd4bf;">Mol B (tersedia)</label>
          <input type="number" id="lr-mol-b" value="3" step="any" class="w-full p-2 rounded-lg text-sm"
                 style="background:rgba(45,212,191,0.1); border:1px solid #ccfbf1; color:#1e293b;">
        </div>
        <div>
          <label class="text-xs font-semibold mb-1 block" style="color:#fbbf24;">Koef. Produk C</label>
          <input type="number" id="lr-coef-c" value="2" min="1" class="w-full p-2 rounded-lg text-sm"
                 style="background:rgba(251,191,36,0.1); border:1px solid rgba(251,191,36,0.3); color:#1e293b;">
        </div>
      </div>
      <button onclick="calcLimitingReagent()" class="btn-primary w-full text-sm py-2.5">
        🔍 Tentukan Pereaksi Pembatas
      </button>
      <div id="lr-result" class="p-4 rounded-xl text-sm space-y-1 hidden"
           style="background:#ffffff; border:1px solid #e2e8f0;">
      </div>

      {{-- Bar visualizer --}}
      <canvas id="lr-bar-canvas" width="340" height="100" class="w-full rounded-xl hidden" style="background:#f8fafc; border:1px solid #e2e8f0;"></canvas>
    </div>
  </div>

  {{-- Hukum Dasar Kimia Quiz --}}
  <div class="pro-card p-5 space-y-3">
    <h4 class="font-bold text-sm" style="color:#1e293b;">📜 Hukum Dasar Kimia (Kalkulator)</h4>
    <div class="grid sm:grid-cols-2 lg:grid-cols-4 gap-3 text-xs">
      <div class="p-3 rounded-xl space-y-1" style="background:rgba(99,102,241,0.1); border:1px solid rgba(99,102,241,0.25);">
        <div class="font-bold" style="color:#818cf8;">Lavoisier (Kekekalan Massa)</div>
        <div style="color:#64748b;">Massa Reaktan = Massa Produk</div>
        <div style="color:#64748b;">Reactants: <input type="number" id="lav-r" value="50" class="w-16 px-1 rounded text-xs" style="background:#f8fafc; color:#1e293b; border:1px solid #e2e8f0;"> g</div>
        <div id="lav-result" class="font-bold mt-1" style="color:#2dd4bf;">Produk = 50 g</div>
      </div>
      <div class="p-3 rounded-xl space-y-1" style="background:rgba(45,212,191,0.1); border:1px solid rgba(45,212,191,0.25);">
        <div class="font-bold" style="color:#2dd4bf;">Proust (Perbandingan Tetap)</div>
        <div style="color:#64748b;">H₂O = H:O = 1:8</div>
        <div style="color:#64748b;">Massa H₂O: <input type="number" id="proust-m" value="18" class="w-16 px-1 rounded text-xs" style="background:#f8fafc; color:#1e293b; border:1px solid #ccfbf1;"> g</div>
        <div id="proust-result" class="font-bold mt-1" style="color:#818cf8;">H=2g, O=16g</div>
      </div>
      <div class="p-3 rounded-xl space-y-1" style="background:rgba(251,191,36,0.1); border:1px solid rgba(251,191,36,0.25);">
        <div class="font-bold" style="color:#fbbf24;">Gay-Lussac (Perbandingan Volume)</div>
        <div style="color:#64748b;">2H₂ + O₂ → 2H₂O</div>
        <div style="color:#64748b;">Vol H₂: <input type="number" id="gl-v" value="4" class="w-16 px-1 rounded text-xs" style="background:#f8fafc; color:#1e293b; border:1px solid rgba(251,191,36,0.3);"> L</div>
        <div id="gl-result" class="font-bold mt-1" style="color:#f97316;">O₂=2L, H₂O=4L</div>
      </div>
      <div class="p-3 rounded-xl space-y-1" style="background:rgba(251,113,133,0.1); border:1px solid rgba(251,113,133,0.25);">
        <div class="font-bold" style="color:#fb7185;">Persentase Komposisi</div>
        <div style="color:#64748b;">% unsur dalam senyawa</div>
        <div style="color:#64748b;">Mr atom: <input type="number" id="pct-atom" value="16" class="w-14 px-1 rounded text-xs" style="background:#f8fafc; color:#1e293b; border:1px solid rgba(251,113,133,0.3);"> Mr total: <input type="number" id="pct-total" value="18" class="w-14 px-1 rounded text-xs mt-1" style="background:#f8fafc; color:#1e293b; border:1px solid rgba(251,113,133,0.3);"></div>
        <div id="pct-result" class="font-bold mt-1" style="color:#2dd4bf;">% = 88.89%</div>
      </div>
    </div>
  </div>
</div>

<script>
(function() {
  const NA = 6.022e23;
  const VMOL = 22.4;

  function drawBridge(mol, mr, gram, liter, partikel) {
    const c = document.getElementById('mol-bridge-canvas');
    const ctx = c.getContext('2d');
    const W = c.width, H = c.height;
    ctx.clearRect(0,0,W,H);
    ctx.textAlign = 'center';

    // Center circle (MOL)
    ctx.beginPath(); ctx.arc(W/2, H/2, 30, 0, Math.PI*2);
    const g = ctx.createRadialGradient(W/2,H/2,0,W/2,H/2,30);
    g.addColorStop(0,'rgba(99,102,241,0.8)'); g.addColorStop(1,'rgba(99,102,241,0.2)');
    ctx.fillStyle=g; ctx.fill();
    ctx.strokeStyle='rgba(99,102,241,0.8)'; ctx.lineWidth=2; ctx.stroke();
    ctx.fillStyle='#1e293b'; ctx.font='bold 11px sans-serif'; ctx.textBaseline='middle';
    ctx.fillText('MOL', W/2, H/2);

    const boxes = [
      {x:40, y:H/2, label:'GRAM', val:gram.toFixed(3)+'g', stroke:'#fb7185', fill:'rgba(251,113,133,0.15)'},
      {x:W-40, y:H/2, label:'PARTIKEL', val:partikel.toExponential(3), stroke:'#2dd4bf', fill:'rgba(45,212,191,0.15)'},
      {x:W/2, y:25, label:'LITER STP', val:liter.toFixed(3)+'L', stroke:'#fbbf24', fill:'rgba(251,191,36,0.15)'},
    ];

    boxes.forEach(b => {
      ctx.beginPath(); ctx.roundRect(b.x-38, b.y-18, 76, 36, 8);
      ctx.fillStyle = b.fill; ctx.fill();
      ctx.strokeStyle = b.stroke+'88'; ctx.lineWidth=1.5; ctx.stroke();
      ctx.fillStyle = b.stroke; ctx.font='bold 9px sans-serif'; ctx.textBaseline='top';
      ctx.fillText(b.label, b.x, b.y-15);
      ctx.fillStyle='#1e293b'; ctx.font='bold 10px sans-serif'; ctx.textBaseline='middle';
      ctx.fillText(b.val, b.x, b.y+6);

      // Arrow
      ctx.strokeStyle='rgba(0,0,0,0.3)'; ctx.lineWidth=1; ctx.setLineDash([3,3]);
      ctx.beginPath();
      if (b.x < W/2-50) { ctx.moveTo(b.x+38, b.y); ctx.lineTo(W/2-32, b.y); }
      else if (b.x > W/2+50) { ctx.moveTo(W/2+32, b.y); ctx.lineTo(b.x-38, b.y); }
      else { ctx.moveTo(W/2, H/2-32); ctx.lineTo(W/2, b.y+18); }
      ctx.stroke(); ctx.setLineDash([]);
    });
  }

  function calcMol() {
    const compound = document.getElementById('mol-compound').value;
    const parts = compound.split('|');
    let mr = parseFloat(parts[1]);
    if (compound.startsWith('custom')) {
      mr = parseFloat(document.getElementById('custom-mr').value) || 1;
      document.getElementById('custom-mr-wrap').classList.remove('hidden');
    } else {
      document.getElementById('custom-mr-wrap').classList.add('hidden');
    }

    const val = parseFloat(document.getElementById('mol-input').value) || 0;
    const from = document.getElementById('mol-from').value;
    let mol;
    if (from === 'mol') mol = val;
    else if (from === 'gram') mol = val / mr;
    else if (from === 'liter') mol = val / VMOL;
    else mol = val / NA;

    const gram = mol * mr, liter = mol * VMOL, partikel = mol * NA;

    drawBridge(mol, mr, gram, liter, partikel);

    document.getElementById('mol-results').innerHTML = `
      <div class="grid grid-cols-2 gap-2 text-xs">
        <div class="p-2.5 rounded-xl" style="background:rgba(99,102,241,0.1);border:1px solid #e2e8f0;">
          <div style="color:#818cf8;" class="font-bold">Jumlah Mol</div>
          <div style="color:#1e293b;" class="font-mono">${mol.toExponential(4)} mol</div>
        </div>
        <div class="p-2.5 rounded-xl" style="background:rgba(251,113,133,0.1);border:1px solid rgba(251,113,133,0.3);">
          <div style="color:#fb7185;" class="font-bold">Massa (gram)</div>
          <div style="color:#1e293b;" class="font-mono">${gram.toFixed(4)} g</div>
        </div>
        <div class="p-2.5 rounded-xl" style="background:rgba(251,191,36,0.1);border:1px solid rgba(251,191,36,0.3);">
          <div style="color:#fbbf24;" class="font-bold">Volume STP</div>
          <div style="color:#1e293b;" class="font-mono">${liter.toFixed(4)} L</div>
        </div>
        <div class="p-2.5 rounded-xl" style="background:rgba(45,212,191,0.1);border:1px solid #ccfbf1;">
          <div style="color:#2dd4bf;" class="font-bold">Partikel</div>
          <div style="color:#1e293b;" class="font-mono">${partikel.toExponential(4)}</div>
        </div>
      </div>`;
  }

  window.calcLimitingReagent = function() {
    const ca = parseFloat(document.getElementById('lr-coef-a').value) || 1;
    const cb = parseFloat(document.getElementById('lr-coef-b').value) || 1;
    const cc = parseFloat(document.getElementById('lr-coef-c').value) || 2;
    const ma = parseFloat(document.getElementById('lr-mol-a').value) || 0;
    const mb = parseFloat(document.getElementById('lr-mol-b').value) || 0;

    const ratioA = ma / ca, ratioB = mb / cb;
    const limitingIs = ratioA <= ratioB ? 'A' : 'B';
    const minRatio = Math.min(ratioA, ratioB);
    const usedA = minRatio * ca, usedB = minRatio * cb;
    const sisaA = ma - usedA, sisaB = mb - usedB;
    const prodC = minRatio * cc;

    const res = document.getElementById('lr-result');
    res.classList.remove('hidden');
    res.innerHTML = `
      <div class="font-bold mb-2" style="color:#${limitingIs==='A'?'fb7185':'2dd4bf'};">⚠️ Pereaksi Pembatas: Reaktan ${limitingIs}</div>
      <div style="color:#64748b;">Mol A/koef A = ${ma}/${ca} = <strong style="color:#fb7185;">${ratioA.toFixed(4)}</strong></div>
      <div style="color:#64748b;">Mol B/koef B = ${mb}/${cb} = <strong style="color:#2dd4bf;">${ratioB.toFixed(4)}</strong></div>
      <div style="color:#64748b;">Nilai rasio terkecil = <strong style="color:#fbbf24;">${minRatio.toFixed(4)}</strong></div>
      <hr style="border-color:rgba(99,102,241,0.2);" class="my-2">
      <div style="color:#64748b;">A terpakai: ${usedA.toFixed(4)} mol | Sisa: <strong style="color:#fb7185;">${sisaA.toFixed(4)} mol</strong></div>
      <div style="color:#64748b;">B terpakai: ${usedB.toFixed(4)} mol | Sisa: <strong style="color:#2dd4bf;">${sisaB.toFixed(4)} mol</strong></div>
      <div style="color:#fbbf24;" class="font-bold mt-1">Produk C terbentuk: ${prodC.toFixed(4)} mol</div>`;

    // Bar chart
    const bc = document.getElementById('lr-bar-canvas');
    bc.classList.remove('hidden');
    const bctx = bc.getContext('2d');
    const W = bc.width, H = bc.height;
    bctx.clearRect(0,0,W,H);
    const maxM = Math.max(ma, mb, prodC);
    const bars = [
      {label:'Mol A (awal)', val:ma, color:'#fb7185'},
      {label:'Mol B (awal)', val:mb, color:'#2dd4bf'},
      {label:'A terpakai', val:usedA, color:'rgba(251,113,133,0.4)'},
      {label:'B terpakai', val:usedB, color:'rgba(45,212,191,0.4)'},
      {label:'Produk C', val:prodC, color:'#fbbf24'},
    ];
    const bw = W / bars.length - 10;
    bars.forEach((b,i) => {
      const bh = (b.val/maxM) * (H - 30);
      const bx = i * (bw + 10) + 5, by = H - 25 - bh;
      bctx.fillStyle = b.color; bctx.beginPath(); bctx.roundRect(bx, by, bw, bh, 4); bctx.fill();
      bctx.fillStyle='rgba(0,0,0,0.8)'; bctx.font='8px sans-serif'; bctx.textAlign='center';
      bctx.fillText(b.val.toFixed(2), bx+bw/2, by-3);
      bctx.fillText(b.label.substring(0,8), bx+bw/2, H-10);
    });
  };

  // Hukum kimia live calc
  document.getElementById('lav-r').addEventListener('input', e => {
    document.getElementById('lav-result').textContent = `Produk = ${e.target.value} g`;
  });
  document.getElementById('proust-m').addEventListener('input', e => {
    const m = parseFloat(e.target.value)||0;
    const h = (m * 2/18).toFixed(3), o = (m * 16/18).toFixed(3);
    document.getElementById('proust-result').textContent = `H=${h}g, O=${o}g`;
  });
  document.getElementById('gl-v').addEventListener('input', e => {
    const v = parseFloat(e.target.value)||0;
    document.getElementById('gl-result').textContent = `O₂=${(v/2).toFixed(2)}L, H₂O=${v.toFixed(2)}L`;
  });
  function calcPct() {
    const a = parseFloat(document.getElementById('pct-atom').value)||1;
    const t = parseFloat(document.getElementById('pct-total').value)||1;
    document.getElementById('pct-result').textContent = `% = ${(a/t*100).toFixed(2)}%`;
  }
  document.getElementById('pct-atom').addEventListener('input', calcPct);
  document.getElementById('pct-total').addEventListener('input', calcPct);

  document.getElementById('mol-compound').addEventListener('change', calcMol);
  document.getElementById('mol-input').addEventListener('input', calcMol);
  document.getElementById('mol-from').addEventListener('change', calcMol);
  document.getElementById('custom-mr').addEventListener('input', calcMol);
  calcMol();
})();
</script>
