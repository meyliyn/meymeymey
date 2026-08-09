{{-- 📊 SIMULASI: TABEL PERIODIK 118 UNSUR --}}
<style>
#ptable-grid { display:grid; grid-template-columns: repeat(18, minmax(0,1fr)); gap:2px; font-size:9px; }
.el-cell { padding:3px 2px; border-radius:5px; cursor:pointer; transition:all 0.15s; text-align:center; border:1px solid transparent; min-height:42px; display:flex; flex-direction:column; align-items:center; justify-content:center; }
.el-cell:hover { transform:scale(1.15); z-index:20; box-shadow:0 0 12px rgba(99,102,241,0.6); border-color:rgba(99,102,241,0.8) !important; }
.el-cell.selected { transform:scale(1.2); z-index:25; box-shadow:0 0 18px rgba(45,212,191,0.8); border-color:#2dd4bf !important; }
.el-num { font-size:7px; opacity:0.7; }
.el-sym { font-size:11px; font-weight:800; }
.el-name { font-size:6px; opacity:0.7; overflow:hidden; text-overflow:ellipsis; white-space:nowrap; max-width:34px; }
.group-alkali { background:rgba(239,68,68,0.25); border-color:rgba(239,68,68,0.3); color:#b91c1c; }
.group-alkaline { background:rgba(251,146,60,0.25); border-color:rgba(251,146,60,0.3); color:#fdba74; }
.group-transition { background:rgba(251,191,36,0.18); border-color:rgba(251,191,36,0.3); color:#fde68a; }
.group-post { background:rgba(132,204,22,0.2); border-color:rgba(132,204,22,0.3); color:#bef264; }
.group-metalloid { background:rgba(45,212,191,0.2); border-color:rgba(45,212,191,0.3); color:#5eead4; }
.group-nonmetal { background:rgba(99,102,241,0.25); border-color:rgba(99,102,241,0.3); color:#4338ca; }
.group-halogen { background:rgba(168,85,247,0.25); border-color:rgba(168,85,247,0.3); color:#e9d5ff; }
.group-noble { background:rgba(236,72,153,0.25); border-color:rgba(236,72,153,0.3); color:#fbcfe8; }
.group-lanthanide { background:rgba(20,184,166,0.25); border-color:rgba(20,184,166,0.3); color:#0f766e; }
.group-actinide { background:rgba(234,179,8,0.2); border-color:rgba(234,179,8,0.3); color:#fef08a; }
.group-empty { background:transparent; cursor:default; }
</style>

<div class="space-y-4">
  {{-- Legend --}}
  <div class="flex flex-wrap gap-2 text-[10px]">
    @php $legends = [
      ['group-alkali','Logam Alkali'],['group-alkaline','Logam Alkali Tanah'],
      ['group-transition','Logam Transisi'],['group-post','Logam Post-Transisi'],
      ['group-metalloid','Metaloid'],['group-nonmetal','Non-Logam'],
      ['group-halogen','Halogen'],['group-noble','Gas Mulia'],
      ['group-lanthanide','Lantanida'],['group-actinide','Aktinida'],
    ]; @endphp
    @foreach($legends as $l)
      <div class="el-cell {{ $l[0] }} px-2 py-1" style="min-height:auto; font-size:10px;">{{ $l[1] }}</div>
    @endforeach
  </div>

  {{-- Tabel Periodik --}}
  <div class="pro-card p-4 overflow-x-auto">
    <div id="ptable-grid"></div>
  </div>

  {{-- Info Panel --}}
  <div id="el-info-panel" class="pro-card p-5 hidden">
    <div class="flex items-start gap-6 flex-wrap">
      <div class="text-center flex-shrink-0">
        <div class="text-6xl font-black mb-1" id="el-symbol-big" style="color:#818cf8;"></div>
        <div class="text-sm font-bold" id="el-name-big" style="color:#1e293b;"></div>
        <div class="text-xs" id="el-category-big" style="color:#64748b;"></div>
      </div>
      <div class="grid grid-cols-2 sm:grid-cols-3 gap-3 flex-1 text-xs">
        <div class="p-2.5 rounded-xl" style="background:rgba(99,102,241,0.1); border:1px solid #e2e8f0;">
          <div style="color:#818cf8;">Nomor Atom (Z)</div><div class="font-bold text-lg" id="el-z" style="color:#1e293b;"></div>
        </div>
        <div class="p-2.5 rounded-xl" style="background:rgba(45,212,191,0.1); border:1px solid #ccfbf1;">
          <div style="color:#2dd4bf;">Massa Atom</div><div class="font-bold text-base" id="el-mass" style="color:#1e293b;"></div>
        </div>
        <div class="p-2.5 rounded-xl" style="background:rgba(251,113,133,0.1); border:1px solid rgba(251,113,133,0.2);">
          <div style="color:#fb7185;">Golongan/Periode</div><div class="font-bold" id="el-gp" style="color:#1e293b;"></div>
        </div>
        <div class="p-2.5 rounded-xl" style="background:rgba(251,191,36,0.1); border:1px solid rgba(251,191,36,0.2);">
          <div style="color:#fbbf24;">Konfigurasi Elektron</div><div class="font-bold font-mono text-[10px]" id="el-config" style="color:#1e293b;"></div>
        </div>
        <div class="p-2.5 rounded-xl" style="background:rgba(168,85,247,0.1); border:1px solid rgba(168,85,247,0.2);">
          <div style="color:#a855f7;">Elektronegatifitas</div><div class="font-bold" id="el-en" style="color:#1e293b;"></div>
        </div>
        <div class="p-2.5 rounded-xl" style="background:rgba(20,184,166,0.1); border:1px solid rgba(20,184,166,0.2);">
          <div style="color:#14b8a6;">Titik Didih</div><div class="font-bold" id="el-bp" style="color:#1e293b;"></div>
        </div>
      </div>
    </div>
  </div>
</div>

<script>
(function() {
  // Periodic table data [Z, sym, name, group, period, mass, config, en, bp, category]
  const els = [
    [1,'H','Hidrogen',1,1,'1.008','1s¹',2.2,'-252.9°C','group-nonmetal'],
    [2,'He','Helium',18,1,'4.003','1s²',null,'-268.9°C','group-noble'],
    [3,'Li','Lithium',1,2,'6.940','[He] 2s¹',0.98,'1329.9°C','group-alkali'],
    [4,'Be','Beryllium',2,2,'9.012','[He] 2s²',1.57,'2468.9°C','group-alkaline'],
    [5,'B','Boron',13,2,'10.810','[He] 2s² 2p¹',2.04,'3926.9°C','group-metalloid'],
    [6,'C','Carbon',14,2,'12.011','[He] 2s² 2p²',2.55,'—','group-nonmetal'],
    [7,'N','Nitrogen',15,2,'14.007','[He] 2s² 2p³',3.04,'-195.8°C','group-nonmetal'],
    [8,'O','Oksigen',16,2,'15.999','[He] 2s² 2p⁴',3.44,'-183°C','group-nonmetal'],
    [9,'F','Fluor',17,2,'18.998','[He] 2s² 2p⁵',3.98,'-188.1°C','group-nonmetal'],
    [10,'Ne','Neon',18,2,'20.180','[He] 2s² 2p⁶',null,'-246°C','group-noble'],
    [11,'Na','Natrium',1,3,'22.990','[Ne] 3s¹',0.93,'882.9°C','group-alkali'],
    [12,'Mg','Magnesium',2,3,'24.305','[Ne] 3s²',1.31,'1089.9°C','group-alkaline'],
    [13,'Al','Aluminium',13,3,'26.982','[Ne] 3s² 3p¹',1.61,'2469.9°C','group-transition'],
    [14,'Si','Silikon',14,3,'28.085','[Ne] 3s² 3p²',1.9,'3264.9°C','group-metalloid'],
    [15,'P','Fosfor',15,3,'30.974','[Ne] 3s² 3p³',2.19,'—','group-nonmetal'],
    [16,'S','Sulfur',16,3,'32.060','[Ne] 3s² 3p⁴',2.58,'444.7°C','group-nonmetal'],
    [17,'Cl','Klorin',17,3,'35.450','[Ne] 3s² 3p⁵',3.16,'-34°C','group-nonmetal'],
    [18,'Ar','Argon',18,3,'39.948','[Ne] 3s² 3p⁶',null,'-185.8°C','group-noble'],
    [19,'K','Kalium',1,4,'39.098','[Ar] 4s¹',0.82,'758.9°C','group-alkali'],
    [20,'Ca','Kalsium',2,4,'40.078','[Ar] 4s²',1,'1483.9°C','group-alkaline'],
    [21,'Sc','Scandium',3,4,'44.956','[Ar] 3d¹ 4s²',1.36,'2835.9°C','group-transition'],
    [22,'Ti','Titanium',4,4,'47.867','[Ar] 3d² 4s²',1.54,'3286.9°C','group-transition'],
    [23,'V','Vanadium',5,4,'50.942','[Ar] 3d³ 4s²',1.63,'3406.9°C','group-transition'],
    [24,'Cr','Chromium',6,4,'51.996','[Ar] 3d⁵ 4s¹',1.66,'2670.9°C','group-transition'],
    [25,'Mn','Manganese',7,4,'54.938','[Ar] 3d⁵ 4s²',1.55,'2060.9°C','group-transition'],
    [26,'Fe','Besi',8,4,'55.845','[Ar] 3d⁶ 4s²',1.83,'2860.9°C','group-transition'],
    [27,'Co','Cobalt',9,4,'58.933','[Ar] 3d⁷ 4s²',1.88,'2926.9°C','group-transition'],
    [28,'Ni','Nickel',10,4,'58.693','[Ar] 3d⁸ 4s²',1.91,'2729.9°C','group-transition'],
    [29,'Cu','Tembaga',11,4,'63.546','[Ar] 3d¹⁰ 4s¹',1.9,'2561.9°C','group-transition'],
    [30,'Zn','Seng',12,4,'65.382','[Ar] 3d¹⁰ 4s²',1.65,'906.9°C','group-transition'],
    [31,'Ga','Gallium',13,4,'69.723','[Ar] 3d¹⁰ 4s² 4p¹',1.81,'2399.9°C','group-transition'],
    [32,'Ge','Germanium',14,4,'72.631','[Ar] 3d¹⁰ 4s² 4p²',2.01,'2832.9°C','group-metalloid'],
    [33,'As','Arsenic',15,4,'74.922','[Ar] 3d¹⁰ 4s² 4p³',2.18,'—','group-metalloid'],
    [34,'Se','Selenium',16,4,'78.972','[Ar] 3d¹⁰ 4s² 4p⁴',2.55,'684.9°C','group-nonmetal'],
    [35,'Br','Bromine',17,4,'79.904','[Ar] 3d¹⁰ 4s² 4p⁵',2.96,'58.9°C','group-nonmetal'],
    [36,'Kr','Krypton',18,4,'83.798','[Ar] 3d¹⁰ 4s² 4p⁶',3,'-153.2°C','group-noble'],
    [37,'Rb','Rubidium',1,5,'85.468','[Kr] 5s¹',0.82,'687.9°C','group-alkali'],
    [38,'Sr','Strontium',2,5,'87.621','[Kr] 5s²',0.95,'1376.9°C','group-alkaline'],
    [39,'Y','Yttrium',3,5,'88.906','[Kr] 4d¹ 5s²',1.22,'2929.9°C','group-transition'],
    [40,'Zr','Zirconium',4,5,'91.224','[Kr] 4d² 5s²',1.33,'4376.9°C','group-transition'],
    [41,'Nb','Niobium',5,5,'92.906','[Kr] 4d⁴ 5s¹',1.6,'4743.9°C','group-transition'],
    [42,'Mo','Molybdenum',6,5,'95.951','[Kr] 4d⁵ 5s¹',2.16,'4638.9°C','group-transition'],
    [43,'Tc','Technetium',7,5,'98.000','[Kr] 4d⁵ 5s²',1.9,'4264.9°C','group-transition'],
    [44,'Ru','Ruthenium',8,5,'101.072','[Kr] 4d⁷ 5s¹',2.2,'4149.9°C','group-transition'],
    [45,'Rh','Rhodium',9,5,'102.906','[Kr] 4d⁸ 5s¹',2.28,'3694.9°C','group-transition'],
    [46,'Pd','Palladium',10,5,'106.421','[Kr] 4d¹⁰',2.2,'2962.9°C','group-transition'],
    [47,'Ag','Perak',11,5,'107.868','[Kr] 4d¹⁰ 5s¹',1.93,'2161.9°C','group-transition'],
    [48,'Cd','Cadmium',12,5,'112.414','[Kr] 4d¹⁰ 5s²',1.69,'766.9°C','group-transition'],
    [49,'In','Indium',13,5,'114.818','[Kr] 4d¹⁰ 5s² 5p¹',1.78,'2071.9°C','group-transition'],
    [50,'Sn','Timah',14,5,'118.711','[Kr] 4d¹⁰ 5s² 5p²',1.96,'2601.9°C','group-transition'],
    [51,'Sb','Antimon',15,5,'121.760','[Kr] 4d¹⁰ 5s² 5p³',2.05,'1634.9°C','group-metalloid'],
    [52,'Te','Tellurium',16,5,'127.603','[Kr] 4d¹⁰ 5s² 5p⁴',2.1,'987.9°C','group-metalloid'],
    [53,'I','Iodine',17,5,'126.904','[Kr] 4d¹⁰ 5s² 5p⁵',2.66,'184.3°C','group-nonmetal'],
    [54,'Xe','Xenon',18,5,'131.294','[Kr] 4d¹⁰ 5s² 5p⁶',2.6,'-108.1°C','group-noble'],
    [55,'Cs','Cesium',1,6,'132.905','[Xe] 6s¹',0.79,'670.9°C','group-alkali'],
    [56,'Ba','Barium',2,6,'137.328','[Xe] 6s²',0.89,'1844.9°C','group-alkaline'],
    [57,'La','Lanthanum',3,9,'138.905','[Xe] 5d¹⁶s²',1.1,'3463.9°C','group-lanthanide'],
    [58,'Ce','Cerium',4,9,'140.116','[Xe] 4f¹ 5d¹ 6s²',1.12,'3442.9°C','group-lanthanide'],
    [59,'Pr','Praseodymium',5,9,'140.908','[Xe] 4f³ 6s²',1.13,'3129.9°C','group-lanthanide'],
    [60,'Nd','Neodymium',6,9,'144.242','[Xe] 4f⁴ 6s²',1.14,'3073.9°C','group-lanthanide'],
    [61,'Pm','Promethium',7,9,'145.000','[Xe] 4f⁵ 6s²',1.13,'2999.9°C','group-lanthanide'],
    [62,'Sm','Samarium',8,9,'150.362','[Xe] 4f⁶ 6s²',1.17,'1899.9°C','group-lanthanide'],
    [63,'Eu','Europium',9,9,'151.964','[Xe] 4f⁷ 6s²',1.2,'1528.9°C','group-lanthanide'],
    [64,'Gd','Gadolinium',10,9,'157.253','[Xe] 4f⁷ 5d¹ 6s²',1.2,'2999.9°C','group-lanthanide'],
    [65,'Tb','Terbium',11,9,'158.925','[Xe] 4f⁹ 6s²',1.1,'3122.9°C','group-lanthanide'],
    [66,'Dy','Dysprosium',12,9,'162.500','[Xe] 4f¹⁰ 6s²',1.22,'2566.9°C','group-lanthanide'],
    [67,'Ho','Holmium',13,9,'164.930','[Xe] 4f¹¹ 6s²',1.23,'2599.9°C','group-lanthanide'],
    [68,'Er','Erbium',14,9,'167.259','[Xe] 4f¹² 6s²',1.24,'2867.9°C','group-lanthanide'],
    [69,'Tm','Thulium',15,9,'168.934','[Xe] 4f¹³ 6s²',1.25,'1949.9°C','group-lanthanide'],
    [70,'Yb','Ytterbium',16,9,'173.045','[Xe] 4f¹⁴ 6s²',1.1,'1195.9°C','group-lanthanide'],
    [71,'Lu','Lutetium',17,9,'174.967','[Xe] 4f¹⁴ 5d¹ 6s²',1.27,'3401.9°C','group-lanthanide'],
    [72,'Hf','Hafnium',4,6,'178.492','[Xe] 4f¹⁴ 5d² 6s²',1.3,'4602.9°C','group-transition'],
    [73,'Ta','Tantalum',5,6,'180.948','[Xe] 4f¹⁴ 5d³ 6s²',1.5,'5457.9°C','group-transition'],
    [74,'W','Tungsten',6,6,'183.841','[Xe] 4f¹⁴ 5d⁴ 6s²',2.36,'5929.9°C','group-transition'],
    [75,'Re','Rhenium',7,6,'186.207','[Xe] 4f¹⁴ 5d⁵ 6s²',1.9,'5595.9°C','group-transition'],
    [76,'Os','Osmium',8,6,'190.233','[Xe] 4f¹⁴ 5d⁶ 6s²',2.2,'5011.9°C','group-transition'],
    [77,'Ir','Iridium',9,6,'192.217','[Xe] 4f¹⁴ 5d⁷ 6s²',2.2,'4129.9°C','group-transition'],
    [78,'Pt','Platinum',10,6,'195.085','[Xe] 4f¹⁴ 5d⁹ 6s¹',2.28,'3824.9°C','group-transition'],
    [79,'Au','Emas',11,6,'196.967','[Xe] 4f¹⁴ 5d¹⁰ 6s¹',2.54,'2969.9°C','group-transition'],
    [80,'Hg','Raksa',12,6,'200.592','[Xe] 4f¹⁴ 5d¹⁰ 6s²',2,'356.7°C','group-transition'],
    [81,'Tl','Thallium',13,6,'204.380','[Xe] 4f¹⁴ 5d¹⁰ 6s² 6p¹',1.62,'1472.9°C','group-transition'],
    [82,'Pb','Timbal',14,6,'207.210','[Xe] 4f¹⁴ 5d¹⁰ 6s² 6p²',1.87,'1748.9°C','group-transition'],
    [83,'Bi','Bismuth',15,6,'208.980','[Xe] 4f¹⁴ 5d¹⁰ 6s² 6p³',2.02,'1563.9°C','group-transition'],
    [84,'Po','Polonium',16,6,'209.000','[Xe] 4f¹⁴ 5d¹⁰ 6s² 6p⁴',2,'961.9°C','group-transition'],
    [85,'At','Astatine',17,6,'210.000','[Xe] 4f¹⁴ 5d¹⁰ 6s² 6p⁵',2.2,'336.9°C','group-metalloid'],
    [86,'Rn','Radon',18,6,'222.000','[Xe] 4f¹⁴ 5d¹⁰ 6s² 6p⁶',2.2,'-61.6°C','group-noble'],
    [87,'Fr','Francium',1,7,'223.000','[Rn] 7s¹',0.79,'676.9°C','group-alkali'],
    [88,'Ra','Radium',2,7,'226.000','[Rn] 7s²',0.9,'1736.9°C','group-alkaline'],
    [89,'Ac','Actinium',3,10,'227.000','[Rn] 6d¹ 7s²',1.1,'3226.9°C','group-actinide'],
    [90,'Th','Thorium',4,10,'232.038','[Rn] 6d² 7s²',1.3,'4787.9°C','group-actinide'],
    [91,'Pa','Protactinium',5,10,'231.036','[Rn] 5f² 6d¹ 7s²',1.5,'4026.9°C','group-actinide'],
    [92,'U','Uranium',6,10,'238.029','[Rn] 5f³ 6d¹ 7s²',1.38,'4130.9°C','group-actinide'],
    [93,'Np','Neptunium',7,10,'237.000','[Rn] 5f⁴ 6d¹ 7s²',1.36,'4173.9°C','group-actinide'],
    [94,'Pu','Plutonium',8,10,'244.000','[Rn] 5f⁶ 7s²',1.28,'3231.9°C','group-actinide'],
    [95,'Am','Americium',9,10,'243.000','[Rn] 5f⁷ 7s²',1.13,'2606.9°C','group-actinide'],
    [96,'Cm','Curium',10,10,'247.000','[Rn] 5f⁷ 6d¹ 7s²',1.28,'3109.9°C','group-actinide'],
    [97,'Bk','Berkelium',11,10,'247.000','[Rn] 5f⁹ 7s²',1.3,'2626.9°C','group-actinide'],
    [98,'Cf','Californium',12,10,'251.000','[Rn] 5f¹⁰ 7s²',1.3,'1469.9°C','group-actinide'],
    [99,'Es','Einsteinium',13,10,'252.000','[Rn] 5f¹¹ 7s²',1.3,'995.9°C','group-actinide'],
    [100,'Fm','Fermium',14,10,'257.000','[Rn] 5f¹² 7s²',1.3,'—','group-actinide'],
    [101,'Md','Mendelevium',15,10,'258.000','[Rn] 5f¹³ 7s²',1.3,'—','group-actinide'],
    [102,'No','Nobelium',16,10,'259.000','[Rn] 5f¹⁴ 7s²',1.3,'—','group-actinide'],
    [103,'Lr','Lawrencium',17,10,'266.000','[Rn] 5f¹⁴ 7s² 7p¹',1.3,'—','group-actinide'],
    [104,'Rf','Rutherfordium',4,7,'[267]','[Rn] 5f¹⁴ 6d² 7s²',null,'5526.9°C','group-transition'],
    [105,'Db','Dubnium',5,7,'[268]','[Rn] 5f¹⁴ 6d³ 7s²',null,'—','group-transition'],
    [106,'Sg','Seaborgium',6,7,'[269]','[Rn] 5f¹⁴ 6d⁴ 7s²',null,'—','group-transition'],
    [107,'Bh','Bohrium',7,7,'[270]','[Rn] 5f¹⁴ 6d⁵ 7s²',null,'—','group-transition'],
    [108,'Hs','Hassium',8,7,'[269]','[Rn] 5f¹⁴ 6d⁶ 7s²',null,'—','group-transition'],
    [109,'Mt','Meitnerium',9,7,'[278]','[Rn] 5f¹⁴ 6d⁷ 7s²',null,'—','group-transition'],
    [110,'Ds','Darmstadtium',10,7,'[281]','[Rn] 5f¹⁴ 6d⁹ 7s¹',null,'—','group-transition'],
    [111,'Rg','Roentgenium',11,7,'[282]','[Rn] 5f¹⁴ 6d¹⁰ 7s¹',null,'—','group-transition'],
    [112,'Cn','Copernicium',12,7,'[285]','[Rn] 5f¹⁴ 6d¹⁰ 7s²',null,'3296.9°C','group-transition'],
    [113,'Nh','Nihonium',13,7,'[286]','[Rn] 5f¹⁴ 6d¹⁰ 7s² 7p¹',null,'1156.9°C','group-transition'],
    [114,'Fl','Flerovium',14,7,'[289]','[Rn] 5f¹⁴ 6d¹⁰ 7s² 7p²',null,'146.9°C','group-transition'],
    [115,'Mc','Moscovium',15,7,'[289]','[Rn] 5f¹⁴ 6d¹⁰ 7s² 7p³',null,'1126.9°C','group-transition'],
    [116,'Lv','Livermorium',16,7,'[293]','[Rn] 5f¹⁴ 6d¹⁰ 7s² 7p⁴',null,'811.9°C','group-transition'],
    [117,'Ts','Tennessine',17,7,'[294]','[Rn] 5f¹⁴ 6d¹⁰ 7s² 7p⁵',null,'609.9°C','group-metalloid'],
    [118,'Og','Oganesson',18,7,'[294]','[Rn] 5f¹⁴ 6d¹⁰ 7s² 7p⁶',null,'76.9°C','group-noble']
  ];

  // Build grid (18 columns × 10 rows + lanthanides/actinides)
  const grid = document.getElementById('ptable-grid');
  const cellMap = {}; // period,group → el

  els.forEach(e => {
    const [z,sym,name,grp,per,mass,config,en,bp,cat] = e;
    if (!cellMap[per]) cellMap[per] = {};
    cellMap[per][grp] = e;
  });

  function makeCell(el) {
    if (!el) { const d=document.createElement('div'); d.className='el-cell group-empty'; return d; }
    const [z,sym,name,grp,per,mass,config,en,bp,cat] = el;
    const d = document.createElement('div');
    d.className = `el-cell ${cat}`;
    d.innerHTML = `<span class="el-num">${z}</span><span class="el-sym">${sym}</span><span class="el-name">${name}</span>`;
    d.onclick = () => showEl(el);
    return d;
  }

  // Periods 1-7, cols 1-18
  for (let per=1; per<=7; per++) {
    for (let grp=1; grp<=18; grp++) {
      // Skip lanthanide/actinide positions in main table
      if ((per===6||per===7) && grp===3) {
        const d = document.createElement('div'); d.className='el-cell group-empty';
        d.style.fontSize='7px'; d.style.color='rgba(0,0,0,0.3)';
        d.textContent = per===6?'57-71':'89-103';
        grid.appendChild(d); continue;
      }
      const el = cellMap[per] ? cellMap[per][grp] : null;
      grid.appendChild(makeCell(el));
    }
  }

  // Lanthanide row spacer
  for (let i=1; i<=18; i++) {
    const d=document.createElement('div'); d.className='el-cell group-empty';
    if (i===3) { d.textContent='Lantanida'; d.style.color='rgba(20,184,166,0.6)'; d.style.fontSize='8px'; }
    grid.appendChild(d);
  }

  // Lanthanides (ypos=9, xpos=4..17)
  // But wait, La is ypos=9, xpos=3 so cols 3 to 17
  for (let i=1; i<=18; i++) {
    const el = cellMap[9] ? cellMap[9][i] : null;
    grid.appendChild(makeCell(el));
  }

  // Actinide spacer
  for (let i=1; i<=18; i++) {
    const d=document.createElement('div'); d.className='el-cell group-empty';
    if (i===3) { d.textContent='Aktinida'; d.style.color='rgba(234,179,8,0.6)'; d.style.fontSize='8px'; }
    grid.appendChild(d);
  }

  // Actinides (ypos=10, xpos=3..17)
  for (let i=1; i<=18; i++) {
    const el = cellMap[10] ? cellMap[10][i] : null;
    grid.appendChild(makeCell(el));
  }

  let selectedCell = null;
  function showEl(el) {
    if (selectedCell) selectedCell.classList.remove('selected');
    event.currentTarget && event.currentTarget.classList.add('selected');
    selectedCell = event.currentTarget;

    const [z,sym,name,grp,per,mass,config,en,bp,cat] = el;
    const panel = document.getElementById('el-info-panel');
    panel.classList.remove('hidden');
    document.getElementById('el-symbol-big').textContent = sym;
    document.getElementById('el-name-big').textContent = name;
    document.getElementById('el-category-big').textContent = cat.replace('group-','').replace('-',' ');
    document.getElementById('el-z').textContent = z;
    document.getElementById('el-mass').textContent = mass + ' u';
    document.getElementById('el-gp').textContent = `Gol ${grp} / Per ${per}`;
    document.getElementById('el-config').textContent = config;
    document.getElementById('el-en').textContent = en ? en + ' (Pauling)' : 'N/A';
    document.getElementById('el-bp').textContent = bp;
  }

  // Show first element on load
  showEl(els[0]);
})();
</script>
