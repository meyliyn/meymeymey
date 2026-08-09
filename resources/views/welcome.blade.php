<!DOCTYPE html>
<html lang="id" class="scroll-smooth">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>ChemEdu – Platform Pembelajaran Kimia Interaktif</title>
  <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&family=JetBrains+Mono:wght@400;500;600&family=Poppins:wght@500;600;700;800&display=swap" rel="stylesheet">
  <script src="https://cdn.tailwindcss.com"></script>
  <link rel="stylesheet" href="{{ asset('css/chemeddu.css') }}">
  <style>
    /* Landing Page Specific Styles */
    body {
      background-color: var(--slate-50);
      color: var(--slate-800);
    }
    
    /* Vibrant Hero Gradient Background */
    .hero-bg {
      position: relative;
      overflow: hidden;
      background: var(--slate-900);
      color: var(--pure-white);
    }
    .hero-bg::before {
      content: '';
      position: absolute;
      top: -20%; right: -10%;
      width: 600px; height: 600px;
      border-radius: 50%;
      background: var(--edu-primary);
      filter: blur(120px);
      opacity: 0.4;
      pointer-events: none;
    }
    .hero-bg::after {
      content: '';
      position: absolute;
      bottom: -10%; left: -10%;
      width: 500px; height: 500px;
      border-radius: 50%;
      background: var(--edu-accent);
      filter: blur(120px);
      opacity: 0.3;
      pointer-events: none;
    }

    /* Floating Animation for Illustration */
    @keyframes float {
      0% { transform: translateY(0px); }
      50% { transform: translateY(-15px); }
      100% { transform: translateY(0px); }
    }
    .floating-el {
      animation: float 6s ease-in-out infinite;
    }
  </style>
</head>
<body class="antialiased selection:bg-[var(--edu-primary)] selection:text-white">

  {{-- ===== NAVBAR ===== --}}
  <header class="fixed top-0 z-50 w-full transition-all duration-300" style="background: rgba(255, 255, 255, 0.95); backdrop-filter: blur(12px); border-bottom: 1px solid var(--slate-200); box-shadow: 0 1px 3px rgba(0,0,0,0.05);">
    <div class="max-w-7xl mx-auto px-6">
      <nav class="flex h-20 items-center justify-between">
        {{-- Brand --}}
        <a href="/" class="flex items-center gap-3 group">
          <div class="w-12 h-12 rounded-xl flex items-center justify-center text-white bg-[var(--edu-primary)] shadow-md transition-transform duration-300 group-hover:scale-105">
            <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><path d="M10 2v7.31"/><path d="M14 9.3V1.99"/><path d="M8.5 2h7"/><path d="M14 9.3a6.5 6.5 0 1 1-4 0"/></svg>
          </div>
          <span class="text-2xl font-heading text-slate-900 font-bold tracking-tight">
            ChemEdu
          </span>
        </a>

        {{-- Desktop Menu --}}
        <div class="hidden lg:flex items-center space-x-8">
          <a href="#about" class="font-sans text-[15px] font-semibold text-slate-600 hover:text-[var(--edu-primary)] hover:bg-[var(--edu-light)] px-4 py-2 rounded-xl transition-all">Tentang</a>
          <a href="#features" class="font-sans text-[15px] font-semibold text-slate-600 hover:text-[var(--edu-primary)] hover:bg-[var(--edu-light)] px-4 py-2 rounded-xl transition-all">Fitur</a>
          <a href="#methods" class="font-sans text-[15px] font-semibold text-slate-600 hover:text-[var(--edu-primary)] hover:bg-[var(--edu-light)] px-4 py-2 rounded-xl transition-all">Metode Belajar</a>
        </div>

        {{-- Auth Actions --}}
        <div class="hidden lg:flex items-center gap-4">
          @auth
            <a href="{{ route('dashboard') }}" class="btn-primary">Akses Dashboard &rarr;</a>
          @else
            <a href="{{ route('login') }}" class="font-sans font-bold text-slate-600 hover:text-[var(--edu-primary)] transition-colors">Masuk</a>
            <a href="{{ route('register') }}" class="btn-primary">Daftar Gratis</a>
          @endauth
        </div>
      </nav>
    </div>
  </header>

  {{-- ===== HERO SECTION ===== --}}
  <section class="hero-bg pt-32 pb-20 md:pt-40 md:pb-32 relative z-10 flex items-center min-h-[90vh]">
    <div class="absolute inset-0 z-0 pointer-events-none flex justify-center overflow-hidden">
      <div class="absolute inset-0 opacity-[0.03]" style="background-image: url('data:image/svg+xml,%3Csvg width=\'60\' height=\'60\' viewBox=\'0 0 60 60\' xmlns=\'http://www.w3.org/2000/svg\'%3E%3Cg fill=\'none\' fill-rule=\'evenodd\'%3E%3Cg fill=\'%23ffffff\' fill-opacity=\'1\'%3E%3Cpath d=\'M36 34v-4h-2v4h-4v2h4v4h2v-4h4v-2h-4zm0-30V0h-2v4h-4v2h4v4h2V6h4V4h-4zM6 34v-4H4v4H0v2h4v4h2v-4h4v-2H6zM6 4V0H4v4H0v2h4v4h2V6h4V4H6z\'/%3E%3C/g%3E%3C/g%3E%3C/svg%3E');"></div>
    </div>
    <div class="max-w-7xl mx-auto px-6 w-full relative z-10">
      <div class="grid grid-cols-1 lg:grid-cols-12 gap-12 items-center">
        
        <div class="lg:col-span-7 space-y-8 text-center lg:text-left">
          <div class="inline-flex items-center gap-2 px-4 py-2 rounded-full border border-white/20 bg-white/10 backdrop-blur-md">
            <span class="text-xl">✨</span>
            <span class="text-xs md:text-sm font-sans font-bold text-purple-200 tracking-wide uppercase">Platform Edukatif Kimia SMA</span>
          </div>
          
          <h1 class="text-5xl md:text-6xl lg:text-7xl font-heading font-extrabold leading-[1.1] text-white">
            Pahami <span class="text-transparent bg-clip-text bg-gradient-to-r from-purple-300 to-purple-100">Kimia</span> <br/>Tanpa Rumit.
          </h1>
          
          <p class="text-lg md:text-xl text-purple-100/80 max-w-2xl mx-auto lg:mx-0 leading-relaxed font-sans font-medium">
            Eksplorasi reaksi bolak-balik melalui visualisasi interaktif, penjelasan sistematis, dan simulasi mendalam yang sangat seru.
          </p>
          
          <div class="flex flex-col sm:flex-row gap-4 justify-center lg:justify-start pt-4">
            @auth
              <a href="{{ route('dashboard') }}" class="btn-primary text-lg px-8 py-4 shadow-[0_0_30px_rgba(147,59,163,0.5)]">Mulai Belajar &rarr;</a>
            @else
              <a href="{{ route('register') }}" class="btn-primary text-lg px-8 py-4 shadow-[0_0_30px_rgba(147,59,163,0.5)]">Mulai Belajar &rarr;</a>
            @endauth
          </div>
        </div>

        <div class="lg:col-span-5 relative floating-el px-4 md:px-0">
          <div class="relative w-full aspect-square max-w-[450px] mx-auto">
            <div class="absolute inset-0 bg-gradient-to-br from-[var(--edu-primary)] to-indigo-600 rounded-[40px] rotate-6 opacity-50 blur-xl animate-pulse"></div>
            <div class="absolute inset-0 bg-white/10 backdrop-blur-sm rounded-[40px] border border-white/20 shadow-2xl overflow-hidden flex items-center justify-center p-6 transform transition-transform hover:scale-105 duration-500">
              <div class="w-full h-full relative rounded-3xl overflow-hidden bg-white flex items-center justify-center text-[var(--edu-primary)]">
                <svg xmlns="http://www.w3.org/2000/svg" width="180" height="180" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"><path d="M10 2v7.31"/><path d="M14 9.3V1.99"/><path d="M8.5 2h7"/><path d="M14 9.3a6.5 6.5 0 1 1-4 0"/></svg>
                <div class="absolute inset-0 bg-gradient-to-t from-white via-transparent to-transparent z-20 opacity-90"></div>
              </div>
            </div>
            <div class="absolute -top-6 -right-6 w-16 h-16 rounded-2xl bg-[var(--edu-primary)] shadow-[0_0_30px_rgba(147,59,163,0.6)] rotate-12 flex items-center justify-center">
              <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" class="text-white w-8 h-8"><path d="M12 18V5"/><path d="M15 13a4.17 4.17 0 0 1-3-4 4.17 4.17 0 0 1-3 4"/><path d="M17.598 6.5A3 3 0 1 0 12 5a3 3 0 1 0-5.598 1.5"/><path d="M17.997 5.125a4 4 0 0 1 2.526 5.77"/><path d="M18 18a4 4 0 0 0 2-7.464"/><path d="M19.967 17.483A4 4 0 1 1 12 18a4 4 0 1 1-7.967-.517"/><path d="M6 18a4 4 0 0 1-2-7.464"/><path d="M6.003 5.125a4 4 0 0 0-2.526 5.77"/></svg>
            </div>
          </div>
        </div>

      </div>
    </div>
  </section>

  {{-- ===== ABOUT SECTION ===== --}}
  <section id="about" class="py-24 relative z-20">
    <div class="max-w-7xl mx-auto px-6">
      <div class="bg-white rounded-[3rem] p-8 md:p-16 shadow-xl border border-slate-200 flex flex-col lg:flex-row items-center gap-12">
        <div class="flex-1 space-y-6">
          <div class="inline-flex items-center gap-2 px-3 py-1.5 rounded-lg bg-[var(--edu-light)] text-[var(--edu-primary)] font-bold text-sm">
            <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" fill="none" stroke="currentColor" stroke-width="2"><path d="M12 7v14"/><path d="M3 18a1 1 0 0 1-1-1V4a1 1 0 0 1 1-1h5a4 4 0 0 1 4 4 4 4 0 0 1 4-4h5a1 1 0 0 1 1 1v13a1 1 0 0 1-1 1h-6a3 3 0 0 0-3 3 3 3 0 0 0-3-3z"/></svg>
            Tentang ChemEdu
          </div>
          <h2 class="text-4xl md:text-5xl font-heading font-extrabold text-slate-900 leading-tight">
            Solusi Belajar Kimia <br/> <span class="text-transparent bg-clip-text bg-gradient-to-r from-[var(--edu-primary)] to-indigo-600">Masa Kini</span>
          </h2>
          <p class="text-lg text-slate-600 leading-relaxed font-sans font-medium max-w-xl">
            ChemEdu dirancang khusus untuk membantu siswa SMA di Indonesia memahami konsep-konsep kimia yang menantang. Kami menggabungkan materi komprehensif dengan simulasi virtual untuk memberikan pengalaman belajar yang seru dan tidak membosankan.
          </p>
          <div class="pt-4">
             <a href="{{ route('materi.index') }}" class="font-sans font-bold text-lg inline-flex items-center gap-2 text-[var(--edu-primary)] hover:text-indigo-600 transition-colors group">
               Jelajahi Modul Pembelajaran <span class="group-hover:translate-x-1 transition-transform">&rarr;</span>
             </a>
          </div>
        </div>
        <div class="flex-1 w-full max-w-md relative">
          <div class="absolute inset-0 bg-gradient-to-tr from-[var(--edu-primary)] to-indigo-500 rounded-3xl rotate-3 opacity-20 blur-lg"></div>
          <div class="bg-slate-900 p-8 rounded-3xl relative z-10 shadow-xl text-white">
            <h3 class="text-2xl font-heading font-bold mb-6">Cara Memulai</h3>
            <ul class="space-y-4 font-sans text-lg">
              <li class="flex items-center gap-4">
                <div class="w-10 h-10 rounded-full flex items-center justify-center font-bold text-white bg-[var(--edu-primary)] shadow-md">1</div> 
                <span class="font-medium text-purple-100">Registrasi akun gratis</span>
              </li>
              <li class="flex items-center gap-4">
                <div class="w-10 h-10 rounded-full flex items-center justify-center font-bold text-white bg-[var(--edu-primary)] shadow-md">2</div> 
                <span class="font-medium text-purple-100">Pelajari materi & teori</span>
              </li>
              <li class="flex items-center gap-4">
                <div class="w-10 h-10 rounded-full flex items-center justify-center font-bold text-white bg-[var(--edu-primary)] shadow-md">3</div> 
                <span class="font-medium text-purple-100">Lakukan simulasi & latihan</span>
              </li>
            </ul>
          </div>
        </div>
      </div>
    </div>
  </section>

  {{-- ===== FEATURES SECTION ===== --}}
  <section id="features" class="py-24 relative overflow-hidden bg-slate-900 text-white">
    <div class="absolute left-0 top-1/2 -translate-y-1/2 w-[500px] h-[500px] bg-[var(--edu-primary)] blur-[150px] opacity-30 rounded-full pointer-events-none"></div>
    <div class="max-w-7xl mx-auto px-6 relative z-10">
      <div class="text-center max-w-3xl mx-auto mb-16">
        <h2 class="text-3xl md:text-5xl font-heading font-extrabold mb-6">Fitur Unggulan</h2>
        <p class="text-purple-200 text-lg md:text-xl font-medium">Teknologi modern untuk mendukung pembelajaran kimia yang komprehensif.</p>
      </div>
      
      <div class="grid md:grid-cols-2 lg:grid-cols-4 gap-6">
        
        <div class="bg-white/10 backdrop-blur-md border border-white/10 p-6 rounded-3xl hover:bg-white/20 hover:-translate-y-2 transition-all duration-300">
          <div class="w-12 h-12 rounded-2xl bg-[var(--edu-primary)] flex items-center justify-center text-white mb-6">
             <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" fill="none" stroke="currentColor" stroke-width="2"><path d="M10 2v7.31"/><path d="M14 9.3V1.99"/><path d="M8.5 2h7"/><path d="M14 9.3a6.5 6.5 0 1 1-4 0"/></svg>
          </div>
          <h3 class="text-xl font-heading font-bold mb-3">Simulasi Virtual</h3>
          <p class="text-purple-200 font-medium leading-relaxed">Laboratorium virtual yang aman untuk eksperimen reaksi kimia, pH, dan uji coba lainnya.</p>
        </div>

        <div class="bg-white/10 backdrop-blur-md border border-white/10 p-6 rounded-3xl hover:bg-white/20 hover:-translate-y-2 transition-all duration-300">
          <div class="w-12 h-12 rounded-2xl bg-[var(--edu-primary)] flex items-center justify-center text-white mb-6">
            <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" fill="none" stroke="currentColor" stroke-width="2"><path d="M12 7v14"/><path d="M3 18a1 1 0 0 1-1-1V4a1 1 0 0 1 1-1h5a4 4 0 0 1 4 4 4 4 0 0 1 4-4h5a1 1 0 0 1 1 1v13a1 1 0 0 1-1 1h-6a3 3 0 0 0-3 3 3 3 0 0 0-3-3z"/></svg>
          </div>
          <h3 class="text-xl font-heading font-bold mb-3">Materi Lengkap</h3>
          <p class="text-purple-200 font-medium leading-relaxed">Modul pembelajaran yang terstruktur, mulai dari teori atom hingga ikatan kimia tingkat lanjut.</p>
        </div>

        <div class="bg-white/10 backdrop-blur-md border border-white/10 p-6 rounded-3xl hover:bg-white/20 hover:-translate-y-2 transition-all duration-300">
          <div class="w-12 h-12 rounded-2xl bg-[var(--edu-primary)] flex items-center justify-center text-white mb-6">
            <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" fill="none" stroke="currentColor" stroke-width="2"><rect width="8" height="4" x="8" y="2" rx="1" ry="1"/><path d="M16 4h2a2 2 0 0 1 2 2v14a2 2 0 0 1-2 2H6a2 2 0 0 1-2-2V6a2 2 0 0 1 2-2h2"/><path d="m9 14 2 2 4-4"/></svg>
          </div>
          <h3 class="text-xl font-heading font-bold mb-3">Ujian & Kuis</h3>
          <p class="text-purple-200 font-medium leading-relaxed">Evaluasi pemahaman dengan sistem kuis interaktif dan penilaian akhir yang serba otomatis.</p>
        </div>

        <div class="bg-white/10 backdrop-blur-md border border-white/10 p-6 rounded-3xl hover:bg-white/20 hover:-translate-y-2 transition-all duration-300">
          <div class="w-12 h-12 rounded-2xl bg-[var(--edu-primary)] flex items-center justify-center text-white mb-6">
            <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" fill="none" stroke="currentColor" stroke-width="2"><path d="M16 21v-2a4 4 0 0 0-4-4H6a4 4 0 0 0-4 4v2"/><path d="M16 3.128a4 4 0 0 1 0 7.744"/><path d="M22 21v-2a4 4 0 0 0-3-3.87"/><circle cx="9" cy="7" r="4"/></svg>
          </div>
          <h3 class="text-xl font-heading font-bold mb-3">Manajemen Kelas</h3>
          <p class="text-purple-200 font-medium leading-relaxed">Akses khusus bagi para Guru untuk mengelola paket soal dan memantau perkembangan siswa.</p>
        </div>

      </div>
    </div>
  </section>

  {{-- ===== METHODS SECTION ===== --}}
  <section id="methods" class="py-24 relative z-20">
    <div class="max-w-7xl mx-auto px-6">
      <div class="mb-12 text-center md:text-left">
        <h2 class="text-3xl md:text-4xl font-heading font-extrabold text-slate-900 tracking-tight">Metode Pembelajaran</h2>
        <p class="text-slate-500 mt-3 text-lg font-medium">Pendekatan terstruktur untuk pemahaman yang maksimal.</p>
      </div>

      <div class="grid grid-cols-1 md:grid-cols-3 gap-8">
        
        <div class="group bg-slate-50 p-8 rounded-3xl border border-slate-100 hover:border-[var(--edu-primary)]/30 hover:bg-white transition-all duration-300 hover:shadow-xl hover:-translate-y-2 relative overflow-hidden">
          <div class="absolute -top-4 -right-4 p-4 opacity-[0.03] group-hover:opacity-10 transition-opacity">
            <span class="font-sans text-9xl font-black text-[var(--edu-primary)]">1</span>
          </div>
          <div class="w-14 h-14 rounded-2xl bg-[var(--edu-light)] text-[var(--edu-primary)] flex items-center justify-center mb-6 transition-all duration-300 shadow-sm group-hover:bg-[var(--edu-primary)] group-hover:text-white group-hover:scale-110">
            <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" fill="none" stroke="currentColor" stroke-width="2" class="w-7 h-7"><path d="M12 7v14"/><path d="M3 18a1 1 0 0 1-1-1V4a1 1 0 0 1 1-1h5a4 4 0 0 1 4 4 4 4 0 0 1 4-4h5a1 1 0 0 1 1 1v13a1 1 0 0 1-1 1h-6a3 3 0 0 0-3 3 3 3 0 0 0-3-3z"/></svg>
          </div>
          <h3 class="text-2xl font-heading font-bold text-slate-900 mb-4 relative z-10">Teori &amp; Visualisasi</h3>
          <p class="text-slate-600 leading-relaxed relative z-10 font-sans text-lg font-medium">Penjelasan materi kimia dasar yang disajikan secara sistematis dan menarik secara visual.</p>
        </div>

        <div class="group bg-slate-50 p-8 rounded-3xl border border-slate-100 hover:border-indigo-500/30 hover:bg-white transition-all duration-300 hover:shadow-xl hover:-translate-y-2 relative overflow-hidden">
          <div class="absolute -top-4 -right-4 p-4 opacity-[0.03] group-hover:opacity-10 transition-opacity">
            <span class="font-sans text-9xl font-black text-indigo-600">2</span>
          </div>
          <div class="w-14 h-14 rounded-2xl bg-indigo-100 text-indigo-600 flex items-center justify-center mb-6 transition-all duration-300 shadow-sm group-hover:bg-indigo-600 group-hover:text-white group-hover:scale-110">
            <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" fill="none" stroke="currentColor" stroke-width="2" class="w-7 h-7"><path d="M10 2v7.31"/><path d="M14 9.3V1.99"/><path d="M8.5 2h7"/><path d="M14 9.3a6.5 6.5 0 1 1-4 0"/></svg>
          </div>
          <h3 class="text-2xl font-heading font-bold text-slate-900 mb-4 relative z-10">Praktek Simulasi</h3>
          <p class="text-slate-600 leading-relaxed relative z-10 font-sans text-lg font-medium">Ubah teori menjadi kenyataan dengan mencoba eksperimen interaktif yang menyenangkan.</p>
        </div>

        <div class="group bg-slate-50 p-8 rounded-3xl border border-slate-100 hover:border-emerald-500/30 hover:bg-white transition-all duration-300 hover:shadow-xl hover:-translate-y-2 relative overflow-hidden">
          <div class="absolute -top-4 -right-4 p-4 opacity-[0.03] group-hover:opacity-10 transition-opacity">
            <span class="font-sans text-9xl font-black text-emerald-600">3</span>
          </div>
          <div class="w-14 h-14 rounded-2xl bg-emerald-100 text-emerald-600 flex items-center justify-center mb-6 transition-all duration-300 shadow-sm group-hover:bg-emerald-600 group-hover:text-white group-hover:scale-110">
            <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" fill="none" stroke="currentColor" stroke-width="2" class="w-7 h-7"><rect width="8" height="4" x="8" y="2" rx="1" ry="1"/><path d="M16 4h2a2 2 0 0 1 2 2v14a2 2 0 0 1-2 2H6a2 2 0 0 1-2-2V6a2 2 0 0 1 2-2h2"/><path d="m9 14 2 2 4-4"/></svg>
          </div>
          <h3 class="text-2xl font-heading font-bold text-slate-900 mb-4 relative z-10">Latihan &amp; Kuis</h3>
          <p class="text-slate-600 leading-relaxed relative z-10 font-sans text-lg font-medium">Uji pemahaman Anda secara langsung melalui serangkaian latihan soal dan ujian sumatif.</p>
        </div>

      </div>
    </div>
  </section>

  {{-- ===== FOOTER ===== --}}
  <footer class="bg-slate-900 border-t border-[var(--edu-primary)]/20 py-10 text-center mt-auto relative z-10">
    <div class="max-w-7xl mx-auto px-6 flex flex-col items-center gap-6">
      
      <div class="flex items-center gap-3 opacity-90 text-white">
        <div class="w-12 h-12 rounded-xl flex items-center justify-center bg-[var(--edu-primary)]">
          <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><path d="M10 2v7.31"/><path d="M14 9.3V1.99"/><path d="M8.5 2h7"/><path d="M14 9.3a6.5 6.5 0 1 1-4 0"/></svg>
        </div>
        <div class="text-left">
          <p class="font-heading font-bold text-xl leading-none">ChemEdu</p>
          <p class="text-purple-200/80 text-xs font-sans mt-1">Platform Belajar SMA</p>
        </div>
      </div>
      
      <div class="w-full h-px my-2 bg-white/10"></div>
      
      <div class="w-full flex flex-col md:flex-row justify-between items-center gap-4">
        <p class="text-purple-100/70 font-medium text-sm">
          © {{ date('Y') }} <span class="text-white font-bold tracking-wide">ChemEdu</span>. All rights reserved.
        </p>
        <div class="flex items-center gap-6 font-medium text-sm">
          <a class="text-purple-200/70 hover:text-white transition-colors" href="#">Kebijakan Privasi</a>
          <a class="text-purple-200/70 hover:text-white transition-colors" href="#">Persyaratan Layanan</a>
        </div>
      </div>
    </div>
  </footer>

</body>
</html>
