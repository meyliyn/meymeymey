{{-- ⚛️ SIMULASI: VISUALIZER STRUKTUR ATOM --}}
<div class="space-y-4">
  <div class="p-4 rounded-xl text-center" style="background:rgba(99,102,241,0.1); border:1px solid #e2e8f0;">
    <p class="text-xs font-semibold" style="color:#64748b;">Pilih unsur lalu lihat struktur atomnya secara animasi real-time</p>
  </div>

  <div class="grid lg:grid-cols-3 gap-6">
    {{-- Controls --}}
    <div class="space-y-4 pro-card p-5">
      <h4 class="font-bold text-sm" style="color:#1e293b;">⚙️ Pilih Unsur</h4>
      <div>
        <label class="text-xs font-semibold block mb-1" style="color:#64748b;">Nomor Atom (Z) : <span id="atom-z-display">1</span></label>
        <input type="range" id="atom-z" min="1" max="118" value="1" class="w-full accent-indigo-500">
      </div>
      <div id="atom-info" class="space-y-2 text-xs">
        <div class="p-3 rounded-xl" style="background:#ffffff; border:1px solid #e2e8f0;">
          <div class="font-bold text-xl text-center mb-1" id="atom-symbol" style="color:#818cf8;">H</div>
          <div class="text-center" id="atom-name" style="color:#1e293b;">Hidrogen</div>
          <hr style="border-color:rgba(99,102,241,0.2);" class="my-2">
          <div style="color:#64748b;">Proton: <span id="atom-proton" class="font-bold" style="color:#818cf8;">1</span></div>
          <div style="color:#64748b;">Neutron: <span id="atom-neutron" class="font-bold" style="color:#2dd4bf;">0</span></div>
          <div style="color:#64748b;">Elektron: <span id="atom-electron" class="font-bold" style="color:#fb7185;">1</span></div>
          <div style="color:#64748b;">Massa Atom: <span id="atom-mass" class="font-bold" style="color:#1e293b;">1</span></div>
          <div style="color:#64748b;">Konfigurasi: <span id="atom-config" class="font-bold" style="color:#fbbf24; font-size:10px;">1s¹</span></div>
        </div>
        <div class="p-2 rounded-lg text-center" style="background:rgba(45,212,191,0.1); border:1px solid #ccfbf1;">
          <span id="atom-model-note" class="text-[10px]" style="color:#2dd4bf;">Model Bohr – Lintasan Elektron</span>
        </div>
      </div>
      <div>
        <p class="text-[10px] font-bold uppercase tracking-wider mb-2" style="color:#64748b;">Keterangan</p>
        <div class="space-y-1 text-[11px]">
          <div class="flex items-center gap-2"><span class="w-3 h-3 rounded-full inline-block" style="background:#818cf8;"></span><span style="color:#64748b;">Proton (+)</span></div>
          <div class="flex items-center gap-2"><span class="w-3 h-3 rounded-full inline-block" style="background:#2dd4bf;"></span><span style="color:#64748b;">Neutron (netral)</span></div>
          <div class="flex items-center gap-2"><span class="w-3 h-3 rounded-full inline-block" style="background:#fb7185;"></span><span style="color:#64748b;">Elektron (-)</span></div>
        </div>
      </div>
    </div>

    {{-- Canvas --}}
    <div class="lg:col-span-2 pro-card p-4">
      <canvas id="atom-canvas" width="520" height="420" class="w-full rounded-xl" style="background:#050510;"></canvas>
    </div>
  </div>
</div>

<script>
(function() {
  const elements = [
    null, // index 0 unused
    {sym:'H', name:'Hidrogen', mass:1, neutron:0, shells:[1], config:'1s¹'},
    {sym:'He', name:'Helium', mass:4, neutron:2, shells:[2], config:'1s²'},
    {sym:'Li', name:'Lithium', mass:7, neutron:4, shells:[2,1], config:'[He] 2s¹'},
    {sym:'Be', name:'Beryllium', mass:9, neutron:5, shells:[2,2], config:'[He] 2s²'},
    {sym:'B', name:'Boron', mass:11, neutron:6, shells:[2,3], config:'[He] 2s² 2p¹'},
    {sym:'C', name:'Carbon', mass:12, neutron:6, shells:[2,4], config:'[He] 2s² 2p²'},
    {sym:'N', name:'Nitrogen', mass:14, neutron:7, shells:[2,5], config:'[He] 2s² 2p³'},
    {sym:'O', name:'Oksigen', mass:16, neutron:8, shells:[2,6], config:'[He] 2s² 2p⁴'},
    {sym:'F', name:'Fluor', mass:19, neutron:10, shells:[2,7], config:'[He] 2s² 2p⁵'},
    {sym:'Ne', name:'Neon', mass:20, neutron:10, shells:[2,8], config:'[He] 2s² 2p⁶'},
    {sym:'Na', name:'Natrium', mass:23, neutron:12, shells:[2,8,1], config:'[Ne] 3s¹'},
    {sym:'Mg', name:'Magnesium', mass:24, neutron:12, shells:[2,8,2], config:'[Ne] 3s²'},
    {sym:'Al', name:'Aluminium', mass:27, neutron:14, shells:[2,8,3], config:'[Ne] 3s² 3p¹'},
    {sym:'Si', name:'Silikon', mass:28, neutron:14, shells:[2,8,4], config:'[Ne] 3s² 3p²'},
    {sym:'P', name:'Fosfor', mass:31, neutron:16, shells:[2,8,5], config:'[Ne] 3s² 3p³'},
    {sym:'S', name:'Sulfur', mass:32, neutron:16, shells:[2,8,6], config:'[Ne] 3s² 3p⁴'},
    {sym:'Cl', name:'Klorin', mass:35, neutron:18, shells:[2,8,7], config:'[Ne] 3s² 3p⁵'},
    {sym:'Ar', name:'Argon', mass:40, neutron:22, shells:[2,8,8], config:'[Ne] 3s² 3p⁶'},
    {sym:'K', name:'Kalium', mass:39, neutron:20, shells:[2,8,8,1], config:'[Ar] 4s¹'},
    {sym:'Ca', name:'Kalsium', mass:40, neutron:20, shells:[2,8,8,2], config:'[Ar] 4s²'},
    {sym:'Sc', name:'Scandium', mass:45, neutron:24, shells:[2,8,9,2], config:'[Ar] 3d¹ 4s²'},
    {sym:'Ti', name:'Titanium', mass:48, neutron:26, shells:[2,8,10,2], config:'[Ar] 3d² 4s²'},
    {sym:'V', name:'Vanadium', mass:51, neutron:28, shells:[2,8,11,2], config:'[Ar] 3d³ 4s²'},
    {sym:'Cr', name:'Chromium', mass:52, neutron:28, shells:[2,8,13,1], config:'[Ar] 3d⁵ 4s¹'},
    {sym:'Mn', name:'Manganese', mass:55, neutron:30, shells:[2,8,13,2], config:'[Ar] 3d⁵ 4s²'},
    {sym:'Fe', name:'Besi', mass:56, neutron:30, shells:[2,8,14,2], config:'[Ar] 3d⁶ 4s²'},
    {sym:'Co', name:'Cobalt', mass:59, neutron:32, shells:[2,8,15,2], config:'[Ar] 3d⁷ 4s²'},
    {sym:'Ni', name:'Nickel', mass:59, neutron:31, shells:[2,8,16,2], config:'[Ar] 3d⁸ 4s²'},
    {sym:'Cu', name:'Tembaga', mass:64, neutron:35, shells:[2,8,18,1], config:'[Ar] 3d¹⁰ 4s¹'},
    {sym:'Zn', name:'Seng', mass:65, neutron:35, shells:[2,8,18,2], config:'[Ar] 3d¹⁰ 4s²'},
    {sym:'Ga', name:'Gallium', mass:70, neutron:39, shells:[2,8,18,3], config:'[Ar] 3d¹⁰ 4s² 4p¹'},
    {sym:'Ge', name:'Germanium', mass:73, neutron:41, shells:[2,8,18,4], config:'[Ar] 3d¹⁰ 4s² 4p²'},
    {sym:'As', name:'Arsenic', mass:75, neutron:42, shells:[2,8,18,5], config:'[Ar] 3d¹⁰ 4s² 4p³'},
    {sym:'Se', name:'Selenium', mass:79, neutron:45, shells:[2,8,18,6], config:'[Ar] 3d¹⁰ 4s² 4p⁴'},
    {sym:'Br', name:'Bromine', mass:80, neutron:45, shells:[2,8,18,7], config:'[Ar] 3d¹⁰ 4s² 4p⁵'},
    {sym:'Kr', name:'Krypton', mass:84, neutron:48, shells:[2,8,18,8], config:'[Ar] 3d¹⁰ 4s² 4p⁶'},
    {sym:'Rb', name:'Rubidium', mass:85, neutron:48, shells:[2,8,18,8,1], config:'[Kr] 5s¹'},
    {sym:'Sr', name:'Strontium', mass:88, neutron:50, shells:[2,8,18,8,2], config:'[Kr] 5s²'},
    {sym:'Y', name:'Yttrium', mass:89, neutron:50, shells:[2,8,18,9,2], config:'[Kr] 4d¹ 5s²'},
    {sym:'Zr', name:'Zirconium', mass:91, neutron:51, shells:[2,8,18,10,2], config:'[Kr] 4d² 5s²'},
    {sym:'Nb', name:'Niobium', mass:93, neutron:52, shells:[2,8,18,12,1], config:'[Kr] 4d⁴ 5s¹'},
    {sym:'Mo', name:'Molybdenum', mass:96, neutron:54, shells:[2,8,18,13,1], config:'[Kr] 4d⁵ 5s¹'},
    {sym:'Tc', name:'Technetium', mass:98, neutron:55, shells:[2,8,18,13,2], config:'[Kr] 4d⁵ 5s²'},
    {sym:'Ru', name:'Ruthenium', mass:101, neutron:57, shells:[2,8,18,15,1], config:'[Kr] 4d⁷ 5s¹'},
    {sym:'Rh', name:'Rhodium', mass:103, neutron:58, shells:[2,8,18,16,1], config:'[Kr] 4d⁸ 5s¹'},
    {sym:'Pd', name:'Palladium', mass:106, neutron:60, shells:[2,8,18,18], config:'[Kr] 4d¹⁰'},
    {sym:'Ag', name:'Perak', mass:108, neutron:61, shells:[2,8,18,18,1], config:'[Kr] 4d¹⁰ 5s¹'},
    {sym:'Cd', name:'Cadmium', mass:112, neutron:64, shells:[2,8,18,18,2], config:'[Kr] 4d¹⁰ 5s²'},
    {sym:'In', name:'Indium', mass:115, neutron:66, shells:[2,8,18,18,3], config:'[Kr] 4d¹⁰ 5s² 5p¹'},
    {sym:'Sn', name:'Timah', mass:119, neutron:69, shells:[2,8,18,18,4], config:'[Kr] 4d¹⁰ 5s² 5p²'},
    {sym:'Sb', name:'Antimon', mass:122, neutron:71, shells:[2,8,18,18,5], config:'[Kr] 4d¹⁰ 5s² 5p³'},
    {sym:'Te', name:'Tellurium', mass:128, neutron:76, shells:[2,8,18,18,6], config:'[Kr] 4d¹⁰ 5s² 5p⁴'},
    {sym:'I', name:'Iodine', mass:127, neutron:74, shells:[2,8,18,18,7], config:'[Kr] 4d¹⁰ 5s² 5p⁵'},
    {sym:'Xe', name:'Xenon', mass:131, neutron:77, shells:[2,8,18,18,8], config:'[Kr] 4d¹⁰ 5s² 5p⁶'},
    {sym:'Cs', name:'Cesium', mass:133, neutron:78, shells:[2,8,18,18,8,1], config:'[Xe] 6s¹'},
    {sym:'Ba', name:'Barium', mass:137, neutron:81, shells:[2,8,18,18,8,2], config:'[Xe] 6s²'},
    {sym:'La', name:'Lanthanum', mass:139, neutron:82, shells:[2,8,18,18,9,2], config:'[Xe] 5d¹⁶s²'},
    {sym:'Ce', name:'Cerium', mass:140, neutron:82, shells:[2,8,18,19,9,2], config:'[Xe] 4f¹ 5d¹ 6s²'},
    {sym:'Pr', name:'Praseodymium', mass:141, neutron:82, shells:[2,8,18,21,8,2], config:'[Xe] 4f³ 6s²'},
    {sym:'Nd', name:'Neodymium', mass:144, neutron:84, shells:[2,8,18,22,8,2], config:'[Xe] 4f⁴ 6s²'},
    {sym:'Pm', name:'Promethium', mass:145, neutron:84, shells:[2,8,18,23,8,2], config:'[Xe] 4f⁵ 6s²'},
    {sym:'Sm', name:'Samarium', mass:150, neutron:88, shells:[2,8,18,24,8,2], config:'[Xe] 4f⁶ 6s²'},
    {sym:'Eu', name:'Europium', mass:152, neutron:89, shells:[2,8,18,25,8,2], config:'[Xe] 4f⁷ 6s²'},
    {sym:'Gd', name:'Gadolinium', mass:157, neutron:93, shells:[2,8,18,25,9,2], config:'[Xe] 4f⁷ 5d¹ 6s²'},
    {sym:'Tb', name:'Terbium', mass:159, neutron:94, shells:[2,8,18,27,8,2], config:'[Xe] 4f⁹ 6s²'},
    {sym:'Dy', name:'Dysprosium', mass:163, neutron:97, shells:[2,8,18,28,8,2], config:'[Xe] 4f¹⁰ 6s²'},
    {sym:'Ho', name:'Holmium', mass:165, neutron:98, shells:[2,8,18,29,8,2], config:'[Xe] 4f¹¹ 6s²'},
    {sym:'Er', name:'Erbium', mass:167, neutron:99, shells:[2,8,18,30,8,2], config:'[Xe] 4f¹² 6s²'},
    {sym:'Tm', name:'Thulium', mass:169, neutron:100, shells:[2,8,18,31,8,2], config:'[Xe] 4f¹³ 6s²'},
    {sym:'Yb', name:'Ytterbium', mass:173, neutron:103, shells:[2,8,18,32,8,2], config:'[Xe] 4f¹⁴ 6s²'},
    {sym:'Lu', name:'Lutetium', mass:175, neutron:104, shells:[2,8,18,32,9,2], config:'[Xe] 4f¹⁴ 5d¹ 6s²'},
    {sym:'Hf', name:'Hafnium', mass:178, neutron:106, shells:[2,8,18,32,10,2], config:'[Xe] 4f¹⁴ 5d² 6s²'},
    {sym:'Ta', name:'Tantalum', mass:181, neutron:108, shells:[2,8,18,32,11,2], config:'[Xe] 4f¹⁴ 5d³ 6s²'},
    {sym:'W', name:'Tungsten', mass:184, neutron:110, shells:[2,8,18,32,12,2], config:'[Xe] 4f¹⁴ 5d⁴ 6s²'},
    {sym:'Re', name:'Rhenium', mass:186, neutron:111, shells:[2,8,18,32,13,2], config:'[Xe] 4f¹⁴ 5d⁵ 6s²'},
    {sym:'Os', name:'Osmium', mass:190, neutron:114, shells:[2,8,18,32,14,2], config:'[Xe] 4f¹⁴ 5d⁶ 6s²'},
    {sym:'Ir', name:'Iridium', mass:192, neutron:115, shells:[2,8,18,32,15,2], config:'[Xe] 4f¹⁴ 5d⁷ 6s²'},
    {sym:'Pt', name:'Platinum', mass:195, neutron:117, shells:[2,8,18,32,17,1], config:'[Xe] 4f¹⁴ 5d⁹ 6s¹'},
    {sym:'Au', name:'Emas', mass:197, neutron:118, shells:[2,8,18,32,18,1], config:'[Xe] 4f¹⁴ 5d¹⁰ 6s¹'},
    {sym:'Hg', name:'Raksa', mass:201, neutron:121, shells:[2,8,18,32,18,2], config:'[Xe] 4f¹⁴ 5d¹⁰ 6s²'},
    {sym:'Tl', name:'Thallium', mass:204, neutron:123, shells:[2,8,18,32,18,3], config:'[Xe] 4f¹⁴ 5d¹⁰ 6s² 6p¹'},
    {sym:'Pb', name:'Timbal', mass:207, neutron:125, shells:[2,8,18,32,18,4], config:'[Xe] 4f¹⁴ 5d¹⁰ 6s² 6p²'},
    {sym:'Bi', name:'Bismuth', mass:209, neutron:126, shells:[2,8,18,32,18,5], config:'[Xe] 4f¹⁴ 5d¹⁰ 6s² 6p³'},
    {sym:'Po', name:'Polonium', mass:209, neutron:125, shells:[2,8,18,32,18,6], config:'[Xe] 4f¹⁴ 5d¹⁰ 6s² 6p⁴'},
    {sym:'At', name:'Astatine', mass:210, neutron:125, shells:[2,8,18,32,18,7], config:'[Xe] 4f¹⁴ 5d¹⁰ 6s² 6p⁵'},
    {sym:'Rn', name:'Radon', mass:222, neutron:136, shells:[2,8,18,32,18,8], config:'[Xe] 4f¹⁴ 5d¹⁰ 6s² 6p⁶'},
    {sym:'Fr', name:'Francium', mass:223, neutron:136, shells:[2,8,18,32,18,8,1], config:'[Rn] 7s¹'},
    {sym:'Ra', name:'Radium', mass:226, neutron:138, shells:[2,8,18,32,18,8,2], config:'[Rn] 7s²'},
    {sym:'Ac', name:'Actinium', mass:227, neutron:138, shells:[2,8,18,32,18,9,2], config:'[Rn] 6d¹ 7s²'},
    {sym:'Th', name:'Thorium', mass:232, neutron:142, shells:[2,8,18,32,18,10,2], config:'[Rn] 6d² 7s²'},
    {sym:'Pa', name:'Protactinium', mass:231, neutron:140, shells:[2,8,18,32,20,9,2], config:'[Rn] 5f² 6d¹ 7s²'},
    {sym:'U', name:'Uranium', mass:238, neutron:146, shells:[2,8,18,32,21,9,2], config:'[Rn] 5f³ 6d¹ 7s²'},
    {sym:'Np', name:'Neptunium', mass:237, neutron:144, shells:[2,8,18,32,22,9,2], config:'[Rn] 5f⁴ 6d¹ 7s²'},
    {sym:'Pu', name:'Plutonium', mass:244, neutron:150, shells:[2,8,18,32,24,8,2], config:'[Rn] 5f⁶ 7s²'},
    {sym:'Am', name:'Americium', mass:243, neutron:148, shells:[2,8,18,32,25,8,2], config:'[Rn] 5f⁷ 7s²'},
    {sym:'Cm', name:'Curium', mass:247, neutron:151, shells:[2,8,18,32,25,9,2], config:'[Rn] 5f⁷ 6d¹ 7s²'},
    {sym:'Bk', name:'Berkelium', mass:247, neutron:150, shells:[2,8,18,32,27,8,2], config:'[Rn] 5f⁹ 7s²'},
    {sym:'Cf', name:'Californium', mass:251, neutron:153, shells:[2,8,18,32,28,8,2], config:'[Rn] 5f¹⁰ 7s²'},
    {sym:'Es', name:'Einsteinium', mass:252, neutron:153, shells:[2,8,18,32,29,8,2], config:'[Rn] 5f¹¹ 7s²'},
    {sym:'Fm', name:'Fermium', mass:257, neutron:157, shells:[2,8,18,32,30,8,2], config:'[Rn] 5f¹² 7s²'},
    {sym:'Md', name:'Mendelevium', mass:258, neutron:157, shells:[2,8,18,32,31,8,2], config:'[Rn] 5f¹³ 7s²'},
    {sym:'No', name:'Nobelium', mass:259, neutron:157, shells:[2,8,18,32,32,8,2], config:'[Rn] 5f¹⁴ 7s²'},
    {sym:'Lr', name:'Lawrencium', mass:266, neutron:163, shells:[2,8,18,32,32,8,3], config:'[Rn] 5f¹⁴ 7s² 7p¹'},
    {sym:'Rf', name:'Rutherfordium', mass:267, neutron:163, shells:[2,8,18,32,32,10,2], config:'[Rn] 5f¹⁴ 6d² 7s²'},
    {sym:'Db', name:'Dubnium', mass:268, neutron:163, shells:[2,8,18,32,32,11,2], config:'[Rn] 5f¹⁴ 6d³ 7s²'},
    {sym:'Sg', name:'Seaborgium', mass:269, neutron:163, shells:[2,8,18,32,32,12,2], config:'[Rn] 5f¹⁴ 6d⁴ 7s²'},
    {sym:'Bh', name:'Bohrium', mass:270, neutron:163, shells:[2,8,18,32,32,13,2], config:'[Rn] 5f¹⁴ 6d⁵ 7s²'},
    {sym:'Hs', name:'Hassium', mass:269, neutron:161, shells:[2,8,18,32,32,14,2], config:'[Rn] 5f¹⁴ 6d⁶ 7s²'},
    {sym:'Mt', name:'Meitnerium', mass:278, neutron:169, shells:[2,8,18,32,32,15,2], config:'[Rn] 5f¹⁴ 6d⁷ 7s²'},
    {sym:'Ds', name:'Darmstadtium', mass:281, neutron:171, shells:[2,8,18,32,32,16,2], config:'[Rn] 5f¹⁴ 6d⁹ 7s¹'},
    {sym:'Rg', name:'Roentgenium', mass:282, neutron:171, shells:[2,8,18,32,32,17,2], config:'[Rn] 5f¹⁴ 6d¹⁰ 7s¹'},
    {sym:'Cn', name:'Copernicium', mass:285, neutron:173, shells:[2,8,18,32,32,18,2], config:'[Rn] 5f¹⁴ 6d¹⁰ 7s²'},
    {sym:'Nh', name:'Nihonium', mass:286, neutron:173, shells:[2,8,18,32,32,18,3], config:'[Rn] 5f¹⁴ 6d¹⁰ 7s² 7p¹'},
    {sym:'Fl', name:'Flerovium', mass:289, neutron:175, shells:[2,8,18,32,32,18,4], config:'[Rn] 5f¹⁴ 6d¹⁰ 7s² 7p²'},
    {sym:'Mc', name:'Moscovium', mass:289, neutron:174, shells:[2,8,18,32,32,18,5], config:'[Rn] 5f¹⁴ 6d¹⁰ 7s² 7p³'},
    {sym:'Lv', name:'Livermorium', mass:293, neutron:177, shells:[2,8,18,32,32,18,6], config:'[Rn] 5f¹⁴ 6d¹⁰ 7s² 7p⁴'},
    {sym:'Ts', name:'Tennessine', mass:294, neutron:177, shells:[2,8,18,32,32,18,7], config:'[Rn] 5f¹⁴ 6d¹⁰ 7s² 7p⁵'},
    {sym:'Og', name:'Oganesson', mass:294, neutron:176, shells:[2,8,18,32,32,18,8], config:'[Rn] 5f¹⁴ 6d¹⁰ 7s² 7p⁶'},
  ];

  const canvas = document.getElementById('atom-canvas');
  const ctx = canvas.getContext('2d');
  const slider = document.getElementById('atom-z');
  let Z = 1, angles = [], particles = [], animId;

  function updateInfo(z) {
    const el = elements[z];
    document.getElementById('atom-z-display').textContent = z;
    document.getElementById('atom-symbol').textContent = el.sym;
    document.getElementById('atom-name').textContent = el.name;
    document.getElementById('atom-proton').textContent = z;
    document.getElementById('atom-neutron').textContent = el.neutron;
    document.getElementById('atom-electron').textContent = z;
    document.getElementById('atom-mass').textContent = el.mass + ' sma';
    document.getElementById('atom-config').textContent = el.config;
  }

  function initAngles(shells) {
    angles = shells.map(count => Array.from({length: count}, (_, i) => (2 * Math.PI * i / count)));
  }

  function initParticles(z, n) {
    particles = [];
    const total = z + n;
    const nucR = Math.max(16, Math.min(32, z * 0.3 + 12));
    const pRadius = total > 150 ? 1.2 : (total > 50 ? 1.8 : 2.5);
    
    const phi = Math.PI * (3 - Math.sqrt(5)); 
    for (let i = 0; i < total; i++) {
        const r = Math.sqrt(i / (total-1 || 1)) * (nucR - pRadius - 2); 
        const theta = i * phi;
        particles.push({
            x: r * Math.cos(theta),
            y: r * Math.sin(theta),
            type: i < z ? 'p' : 'n'
        });
    }
    
    // Shuffle the types so protons and neutrons are mixed
    for (let i = particles.length - 1; i > 0; i--) {
        const j = Math.floor(Math.random() * (i + 1));
        const temp = particles[i].type;
        particles[i].type = particles[j].type;
        particles[j].type = temp;
    }
  }

  function draw(time) {
    const el = elements[Z];
    const W = canvas.width, H = canvas.height;
    const cx = W / 2, cy = H / 2;
    ctx.clearRect(0, 0, W, H);

    // Draw background glow
    const bg = ctx.createRadialGradient(cx, cy, 0, cx, cy, 200);
    bg.addColorStop(0, 'rgba(99,102,241,0.08)');
    bg.addColorStop(1, 'rgba(5,5,16,0)');
    ctx.fillStyle = bg;
    ctx.fillRect(0, 0, W, H);

    const speeds = [0.9, 0.6, 0.45, 0.3, 0.2, 0.12, 0.08, 0.05];
    const radii = [35, 65, 95, 125, 155, 185, 215, 245];

    el.shells.forEach((count, si) => {
      const r = radii[si];
      const speed = speeds[si];

      // Draw orbit ring
      ctx.beginPath();
      ctx.arc(cx, cy, r, 0, Math.PI * 2);
      ctx.strokeStyle = 'rgba(99,102,241,0.2)';
      ctx.lineWidth = 1;
      ctx.stroke();

      // Orbit label
      ctx.fillStyle = 'rgba(99,102,241,0.5)';
      ctx.font = 'bold 9px sans-serif';
      ctx.fillText('n=' + (si+1), cx + r - 14, cy - 5);

      // Draw electrons
      for (let i = 0; i < count; i++) {
        const angle = angles[si][i] + (time / 1000) * speed;
        const ex = cx + r * Math.cos(angle);
        const ey = cy + r * Math.sin(angle);

        // Glow
        const grd = ctx.createRadialGradient(ex, ey, 0, ex, ey, 8);
        grd.addColorStop(0, 'rgba(251,113,133,0.9)');
        grd.addColorStop(1, 'rgba(251,113,133,0)');
        ctx.beginPath();
        ctx.arc(ex, ey, 8, 0, Math.PI * 2);
        ctx.fillStyle = grd;
        ctx.fill();

        // Electron dot
        ctx.beginPath();
        ctx.arc(ex, ey, 4, 0, Math.PI * 2);
        ctx.fillStyle = '#fb7185';
        ctx.fill();
      }
    });

    // Draw Nucleus Base & Glow
    const nucR = Math.max(16, Math.min(32, Z * 0.3 + 12));
    const glowGrd = ctx.createRadialGradient(cx, cy, 0, cx, cy, nucR + 15);
    glowGrd.addColorStop(0, 'rgba(99,102,241,0.2)');
    glowGrd.addColorStop(1, 'rgba(99,102,241,0)');
    ctx.beginPath();
    ctx.arc(cx, cy, nucR + 15, 0, Math.PI * 2);
    ctx.fillStyle = glowGrd;
    ctx.fill();

    // Draw Protons and Neutrons
    const pRadius = (Z + el.neutron) > 150 ? 1.2 : ((Z + el.neutron) > 50 ? 1.8 : 2.5);
    particles.forEach(p => {
        ctx.beginPath();
        ctx.arc(cx + p.x, cy + p.y, pRadius, 0, Math.PI * 2);
        ctx.fillStyle = p.type === 'p' ? '#818cf8' : '#2dd4bf'; // proton: indigo, neutron: teal
        ctx.fill();
    });

    // Nucleus Symbol (Center Pill)
    ctx.fillStyle = 'rgba(5,5,16,0.7)';
    ctx.beginPath();
    ctx.arc(cx, cy, 11, 0, Math.PI*2);
    ctx.fill();

    ctx.fillStyle='#1e293b';
    ctx.font = `bold 11px sans-serif`;
    ctx.textAlign = 'center';
    ctx.textBaseline = 'middle';
    ctx.fillText(el.sym, cx, cy);
    ctx.textAlign = 'left';
    ctx.textBaseline = 'alphabetic';

    animId = requestAnimationFrame(draw);
  }

  function restart() {
    cancelAnimationFrame(animId);
    Z = parseInt(slider.value);
    const el = elements[Z];
    initAngles(el.shells);
    initParticles(Z, el.neutron);
    updateInfo(Z);
    requestAnimationFrame(draw);
  }

  slider.addEventListener('input', restart);
  restart();
})();
</script>
