{{-- 🔗 SIMULASI: IKATAN KIMIA --}}
<div class="space-y-4">
  <div class="grid lg:grid-cols-2 gap-6">
    <div class="pro-card p-5 space-y-4">
      <h4 class="font-bold text-sm" style="color:#1e293b;">⚙️ Jenis Ikatan & Molekul</h4>
      <div>
        <label class="text-xs font-semibold mb-1 block" style="color:#64748b;">Pilih Ikatan</label>
        <select id="bond-type" class="w-full p-2.5 rounded-xl text-sm"
                style="background:#f8fafc; border:1px solid #e2e8f0; color:#1e293b;">
          <optgroup label="Ikatan Ionik">
            <option value="ionic|NaCl|Na⁺|Cl⁻|Na melepas 1e⁻ ke Cl, membentuk NaCl|tetrahedral">NaCl (Natrium Klorida)</option>
            <option value="ionic|MgCl2|Mg²⁺|2Cl⁻|Mg melepas 2e⁻ ke 2Cl, membentuk MgCl₂|linear">MgCl₂ (Magnesium Klorida)</option>
            <option value="ionic|CaO|Ca²⁺|O²⁻|Ca melepas 2e⁻ ke O, membentuk CaO|linear">CaO (Kalsium Oksida)</option>
          </optgroup>
          <optgroup label="Ikatan Kovalen Non-Polar">
            <option value="covalent_np|H2|H|H|Berbagi 1 pasang elektron ikatan (PEI=1)|linear">H₂ (ikatan tunggal)</option>
            <option value="covalent_np|O2|O|O|Berbagi 2 pasang elektron ikatan (PEI=2)|linear">O₂ (ikatan rangkap 2)</option>
            <option value="covalent_np|N2|N|N|Berbagi 3 pasang elektron ikatan (PEI=3)|linear">N₂ (ikatan rangkap 3)</option>
          </optgroup>
          <optgroup label="Ikatan Kovalen Polar">
            <option value="covalent_p|HCl|H|Cl|Cl lebih elektronegatif (3.16 vs 2.20), δ+ pada H, δ- pada Cl|linear">HCl (μ=1.08 D)</option>
            <option value="covalent_p|H2O|O|2H|O elektronegatif, 2 PEB menyebabkan bentuk V (104.5°)|bent">H₂O (μ=1.85 D)</option>
            <option value="covalent_p|NH3|N|3H|N elektronegatif, 1 PEB menyebabkan bentuk piramida|pyramidal">NH₃ (μ=1.47 D)</option>
            <option value="covalent_p|CO2|C|2O|Polar pada tiap ikatan C=O, tapi total μ=0 (linear)|linear">CO₂ (μ=0, non-polar)</option>
          </optgroup>
          <optgroup label="Ikatan Kovalen Koordinasi">
            <option value="coord|H3O+|O|H|O menyumbang 1 PEB ke H⁺ untuk membentuk H₃O⁺|pyramidal">H₃O⁺ (Ion Hidronium)</option>
            <option value="coord|NH4+|N|4H|N menyumbang 1 PEB ke H⁺ untuk membentuk NH₄⁺|tetrahedral">NH₄⁺ (Ion Amonium)</option>
          </optgroup>
        </select>
      </div>
      <div id="bond-info" class="space-y-2 text-xs">
        <div class="p-3 rounded-xl" style="background:#ffffff; border:1px solid #e2e8f0;">
          <div class="font-bold text-base mb-1" id="bond-formula" style="color:#818cf8;"></div>
          <div id="bond-type-label" class="text-xs mb-2"></div>
          <div id="bond-desc" style="color:#64748b;"></div>
        </div>
        <div class="p-2 rounded-lg" style="background:rgba(45,212,191,0.1); border:1px solid #ccfbf1;">
          <span class="text-[10px] font-bold" style="color:#2dd4bf;">Geometri Molekul: </span>
          <span class="text-[10px]" id="bond-geometry" style="color:#1e293b;"></span>
        </div>
      </div>
      <div class="p-3 rounded-xl text-xs" style="background:#ffffff; border:1px solid #e2e8f0;">
        <p class="font-bold mb-2" style="color:#1e293b;">📊 Perbandingan Ikatan:</p>
        <table class="w-full text-[10px]">
          <thead><tr style="color:#64748b;"><th class="text-left">Sifat</th><th>Ionik</th><th>Kovalen</th></tr></thead>
          <tbody style="color:#475569;">
            <tr><td>Titik didih</td><td class="text-center text-red-600">Tinggi</td><td class="text-center text-blue-600">Rendah-sedang</td></tr>
            <tr><td>Kelarutan air</td><td class="text-center text-red-600">Larut</td><td class="text-center text-blue-600">Bervariasi</td></tr>
            <tr><td>Daya hantar</td><td class="text-center text-red-600">Konduktor (larutan)</td><td class="text-center text-blue-600">Non-konduktor</td></tr>
            <tr><td>Wujud di 25°C</td><td class="text-center text-red-600">Padat</td><td class="text-center text-blue-600">Gas/cair/padat</td></tr>
          </tbody>
        </table>
      </div>
    </div>

    <div class="pro-card p-4">
      <h4 class="font-bold text-sm mb-3" style="color:#1e293b;">🔬 Visualisasi Ikatan</h4>
      <canvas id="bond-canvas" width="420" height="360" class="w-full rounded-xl" style="background:#f8fafc;"></canvas>
      <div id="bond-animation-label" class="text-center text-xs mt-2" style="color:#64748b;"></div>
    </div>
  </div>

  {{-- Gaya Antarmolekul --}}
  <div class="pro-card p-5 space-y-3">
    <h4 class="font-bold text-sm" style="color:#1e293b;">🌊 Gaya Antarmolekul</h4>
    <div class="grid sm:grid-cols-3 gap-3 text-xs">
      <div class="p-4 rounded-xl space-y-2" style="background:rgba(239,68,68,0.1); border:1px solid rgba(239,68,68,0.3);">
        <div class="font-bold text-sm" style="color:#ef4444;">💧 Ikatan Hidrogen</div>
        <div style="color:#64748b;">Terjadi antara H yang terikat pada F, O, atau N dengan atom F, O, atau N lain yang memiliki pasangan elektron bebas.</div>
        <div style="color:#b91c1c; font-size:10px;">Contoh: H₂O, HF, NH₃ | Energi: 10-40 kJ/mol</div>
        <canvas id="hbond-canvas" width="200" height="80" class="w-full rounded-lg" style="background:#f8fafc;"></canvas>
      </div>
      <div class="p-4 rounded-xl space-y-2" style="background:rgba(99,102,241,0.1); border:1px solid #e2e8f0;">
        <div class="font-bold text-sm" style="color:#818cf8;">⚡ Dipol-Dipol</div>
        <div style="color:#64748b;">Gaya tarik antara bagian δ+ suatu molekul polar dengan bagian δ- molekul polar lain. Lebih lemah dari ikatan hidrogen.</div>
        <div style="color:#4338ca; font-size:10px;">Contoh: HCl, SO₂, PCl₃ | Energi: 5-25 kJ/mol</div>
        <canvas id="dipol-canvas" width="200" height="80" class="w-full rounded-lg" style="background:#f8fafc;"></canvas>
      </div>
      <div class="p-4 rounded-xl space-y-2" style="background:rgba(45,212,191,0.1); border:1px solid #ccfbf1;">
        <div class="font-bold text-sm" style="color:#2dd4bf;">🌀 London / Van der Waals</div>
        <div style="color:#64748b;">Gaya dispersi akibat dipol sesaat dan dipol terinduksi. Terjadi pada semua molekul, terutama non-polar. Makin besar Mr, makin kuat.</div>
        <div style="color:#0f766e; font-size:10px;">Contoh: He, N₂, CO₂ | Energi: 0.05-40 kJ/mol</div>
        <canvas id="london-canvas" width="200" height="80" class="w-full rounded-lg" style="background:#f8fafc;"></canvas>
      </div>
    </div>
  </div>
</div>

<script>
(function() {
  let animId5;

  function updateBond() {
    const parts = document.getElementById('bond-type').value.split('|');
    const [btype, formula, atom1, atom2, desc, geometry] = parts;

    document.getElementById('bond-formula').textContent = formula;
    document.getElementById('bond-desc').textContent = desc;
    document.getElementById('bond-geometry').textContent = geometry;

    const typeLabels = {
      ionic: {text:'Ikatan Ionik', color:'#ef4444'},
      covalent_np: {text:'Ikatan Kovalen Non-Polar', color:'#818cf8'},
      covalent_p: {text:'Ikatan Kovalen Polar', color:'#fbbf24'},
      coord: {text:'Ikatan Kovalen Koordinasi', color:'#2dd4bf'},
    };
    const tl = typeLabels[btype];
    const lbl = document.getElementById('bond-type-label');
    lbl.textContent = tl.text;
    lbl.style.color = tl.color;

    drawBond(btype, formula, atom1, atom2, geometry);
  }

  function drawBond(btype, formula, atom1, atom2, geometry) {
    cancelAnimationFrame(animId5);
    const c = document.getElementById('bond-canvas');
    const ctx = c.getContext('2d');
    const W=c.width, H=c.height, cx=W/2, cy=H/2;

    let t=0;
    function frame() {
      ctx.clearRect(0,0,W,H);
      t += 0.02;

      if (btype==='ionic') {
        // Two atoms far apart → electrons transfer → bond forms
        const phase = (Math.sin(t)*0.5+0.5);
        const sep = 80 + phase * 60;
        // Atom A (cation)
        drawAtom(ctx, cx-sep, cy, atom1, '#818cf8', 30);
        // Atom B (anion)
        drawAtom(ctx, cx+sep, cy, atom2, '#ef4444', 30);
        // Electron transfer animation
        const ex = cx - sep + (sep*2) * ((t % (Math.PI*2))/(Math.PI*2));
        ctx.beginPath(); ctx.arc(ex % W, cy, 5, 0, Math.PI*2);
        ctx.fillStyle='#fbbf24'; ctx.fill();
        // Arrow
        ctx.strokeStyle='rgba(251,191,36,0.4)'; ctx.lineWidth=1; ctx.setLineDash([4,4]);
        ctx.beginPath(); ctx.moveTo(cx-sep+30, cy); ctx.lineTo(cx+sep-30, cy); ctx.stroke(); ctx.setLineDash([]);
        ctx.fillStyle='rgba(0,0,0,0.4)'; ctx.font='10px sans-serif'; ctx.textAlign='center';
        ctx.fillText('Serah Terima Elektron', cx, cy+60);
        ctx.fillText('→ Terbentuk '+formula, cx, cy+76);
      } else {
        // Covalent: electron cloud sharing
        const pulse = Math.sin(t*2)*0.15+1;
        drawAtom(ctx, cx-70, cy, atom1, btype==='covalent_p'?'#fb7185':'#818cf8', 35*pulse);
        drawAtom(ctx, cx+70, cy, atom2.replace(/\d+/,''), btype==='covalent_p'?'#3b82f6':'#818cf8', 35);

        // Shared electron cloud
        const bonds = formula==='O2'?2:formula==='N2'?3:formula==='CO2'?2:1;
        for (let b=0; b<bonds; b++) {
          const yOff = (b - (bonds-1)/2) * 14;
          for (let i=0; i<6; i++) {
            const angle = (i/6)*Math.PI*2 + t;
            const ex2 = cx + Math.cos(angle)*20;
            const ey2 = cy + yOff + Math.sin(angle)*6;
            ctx.beginPath(); ctx.arc(ex2, ey2, 4, 0, Math.PI*2);
            ctx.fillStyle = i%2===0?'#818cf8':'#ef4444'; ctx.fill();
          }
          ctx.beginPath(); ctx.moveTo(cx-40, cy+yOff); ctx.lineTo(cx+40, cy+yOff);
          ctx.strokeStyle='rgba(0,0,0,0.15)'; ctx.lineWidth=12; ctx.stroke();
        }

        if (btype==='covalent_p') {
          ctx.fillStyle='#818cf6'; ctx.font='bold 11px sans-serif'; ctx.textAlign='center';
          ctx.fillText('δ+', cx-70, cy-45); ctx.fillStyle='#ef4444'; ctx.fillText('δ-', cx+70, cy-45);
          // Dipole arrow
          ctx.strokeStyle='#fbbf24'; ctx.lineWidth=2;
          ctx.beginPath(); ctx.moveTo(cx-40,cy-38); ctx.lineTo(cx+35,cy-38); ctx.stroke();
          ctx.fillStyle='#fbbf24'; ctx.beginPath(); ctx.moveTo(cx+40,cy-38); ctx.lineTo(cx+32,cy-42); ctx.lineTo(cx+32,cy-34); ctx.fill();
        }

        if (btype==='coord') {
          ctx.fillStyle='#2dd4bf'; ctx.font='bold 10px sans-serif'; ctx.textAlign='center';
          ctx.fillText('PEB dari '+atom1, cx, cy+70);
          ctx.fillText('→ disumbang ke '+atom2, cx, cy+85);
        }

        ctx.fillStyle='rgba(0,0,0,0.5)'; ctx.font='10px sans-serif';
        ctx.fillText(formula + ' | Geometri: '+geometry, cx, cy+108);
      }

      animId5 = requestAnimationFrame(frame);
    }
    frame();
  }

  function drawAtom(ctx, x, y, sym, color, r) {
    const grd = ctx.createRadialGradient(x,y,0,x,y,r);
    grd.addColorStop(0, color+'cc'); grd.addColorStop(1, color+'22');
    ctx.beginPath(); ctx.arc(x,y,r,0,Math.PI*2); ctx.fillStyle=grd; ctx.fill();
    ctx.strokeStyle=color+'88'; ctx.lineWidth=1.5; ctx.stroke();
    ctx.fillStyle='#1e293b'; ctx.font=`bold ${r>25?13:10}px sans-serif`; ctx.textAlign='center'; ctx.textBaseline='middle';
    ctx.fillText(sym, x, y); ctx.textBaseline='alphabetic';
  }

  // Gaya antarmolekul animations
  function drawHBond() {
    const c = document.getElementById('hbond-canvas'); if(!c) return;
    const ctx = c.getContext('2d'); const W=c.width,H=c.height;
    ctx.clearRect(0,0,W,H);
    // H2O molecules
    [{x:40,y:40},{x:160,y:40}].forEach((p,i) => {
      ctx.beginPath(); ctx.arc(p.x,p.y,12,0,Math.PI*2); ctx.fillStyle='#3b82f6aa'; ctx.fill();
      ctx.fillStyle='#1e293b'; ctx.font='bold 9px sans-serif'; ctx.textAlign='center'; ctx.textBaseline='middle'; ctx.fillText('O',p.x,p.y);
      const hx=p.x+(i===0?20:-20), hy=p.y+18;
      ctx.beginPath(); ctx.arc(hx,hy,8,0,Math.PI*2); ctx.fillStyle='#ef4444aa'; ctx.fill();
      ctx.fillStyle='#1e293b'; ctx.fillText('H',hx,hy);
    });
    ctx.strokeStyle='#fbbf24'; ctx.lineWidth=2; ctx.setLineDash([3,3]);
    ctx.beginPath(); ctx.moveTo(60,58); ctx.lineTo(140,40); ctx.stroke(); ctx.setLineDash([]);
    ctx.fillStyle='#fbbf24'; ctx.font='8px sans-serif'; ctx.textAlign='center';
    ctx.fillText('Ikatan H', W/2, H-5);
  }
  function drawDipol() {
    const c = document.getElementById('dipol-canvas'); if(!c) return;
    const ctx = c.getContext('2d'); const W=c.width,H=c.height;
    ctx.clearRect(0,0,W,H);
    [{x:45,y:40,lbl:'HCl'},{x:155,y:40,lbl:'HCl'}].forEach((m,i) => {
      ctx.fillStyle=i===0?'rgba(99,102,241,0.3)':'rgba(239,68,68,0.3)';
      ctx.strokeStyle=i===0?'#818cf8':'#ef4444'; ctx.lineWidth=1.5;
      ctx.beginPath(); ctx.roundRect(m.x-25,m.y-14,50,28,8); ctx.fill(); ctx.stroke();
      ctx.fillStyle='#1e293b'; ctx.font='bold 10px sans-serif'; ctx.textAlign='center'; ctx.textBaseline='middle'; ctx.fillText(m.lbl,m.x,m.y);
      ctx.fillStyle='#818cf8'; ctx.font='8px sans-serif'; ctx.fillText(i===0?'δ+':'δ+',m.x-15,m.y+20);
      ctx.fillStyle='#ef4444'; ctx.fillText(i===0?'δ-':'δ-',m.x+15,m.y+20);
    });
    ctx.strokeStyle='#fbbf24'; ctx.lineWidth=1.5; ctx.setLineDash([4,3]);
    ctx.beginPath(); ctx.moveTo(80,40); ctx.lineTo(120,40); ctx.stroke(); ctx.setLineDash([]);
    ctx.fillStyle='rgba(0,0,0,0.4)'; ctx.font='8px sans-serif'; ctx.textAlign='center';
    ctx.fillText('δ-···δ+', W/2, H-5);
  }
  function drawLondon() {
    const c = document.getElementById('london-canvas'); if(!c) return;
    const ctx = c.getContext('2d'); const W=c.width,H=c.height;
    ctx.clearRect(0,0,W,H);
    [{x:50,y:40},{x:150,y:40}].forEach(m => {
      ctx.beginPath(); ctx.arc(m.x,m.y,22,0,Math.PI*2); ctx.fillStyle='rgba(45,212,191,0.25)'; ctx.fill();
      ctx.strokeStyle='#2dd4bf'; ctx.lineWidth=1.5; ctx.stroke();
      ctx.fillStyle='#2dd4bf'; ctx.font='bold 10px sans-serif'; ctx.textAlign='center'; ctx.textBaseline='middle'; ctx.fillText('He',m.x,m.y);
    });
    ctx.strokeStyle='rgba(0,0,0,0.3)'; ctx.lineWidth=1; ctx.setLineDash([3,3]);
    ctx.beginPath(); ctx.moveTo(75,40); ctx.lineTo(125,40); ctx.stroke(); ctx.setLineDash([]);
    ctx.fillStyle='rgba(0,0,0,0.4)'; ctx.font='8px sans-serif'; ctx.textAlign='center';
    ctx.fillText('Dispersi London', W/2, H-5);
  }

  document.getElementById('bond-type').addEventListener('change', updateBond);
  updateBond(); drawHBond(); drawDipol(); drawLondon();
})();
</script>
