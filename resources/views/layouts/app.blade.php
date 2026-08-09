<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>@yield('title', 'ChemEdu') | Platform Pembelajaran Kimia</title>
  <meta name="csrf-token" content="{{ csrf_token() }}">
  {{-- The fonts are loaded via chemeddu.css now --}}
  <script src="https://cdn.tailwindcss.com"></script>
  <link rel="stylesheet" href="{{ asset('css/chemeddu.css') }}">
  @stack('head')
</head>
<body class="bg-[var(--bg-body)] text-[var(--text-main)]">

<div class="flex flex-col min-h-screen">

  {{-- ===== TOP NAVIGATION BAR ===== --}}
  <nav class="sticky top-0 z-40 w-full transition-all duration-300">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
      <div class="flex justify-between h-16 items-center">

        {{-- Left: Logo + Primary Nav --}}
        <div class="flex items-center">
          {{-- Logo --}}
          <a href="{{ route('dashboard') }}" class="flex items-center gap-3 mr-8 group">
            <div class="w-10 h-10 rounded-xl flex items-center justify-center text-white bg-[var(--edu-primary)] shadow-md transition-all duration-300 group-hover:scale-105 group-hover:bg-[var(--edu-hover)]">
              <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><path d="M10 2v7.31"/><path d="M14 9.3V1.99"/><path d="M8.5 2h7"/><path d="M14 9.3a6.5 6.5 0 1 1-4 0"/></svg>
            </div>
            <span class="text-2xl tracking-tight font-heading text-[var(--slate-900)]">
              ChemEdu
            </span>
          </a>

          {{-- Desktop Nav Links --}}
          <div class="hidden lg:flex lg:items-center lg:gap-2">
            @php
              $navItems = [
                ['route'=>'dashboard',       'label'=>'Dashboard',    'icon'=>'<svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><rect x="3" y="3" width="7" height="7" rx="1"/><rect x="14" y="3" width="7" height="7" rx="1"/><rect x="14" y="14" width="7" height="7" rx="1"/><rect x="3" y="14" width="7" height="7" rx="1"/></svg>', 'roles'=>['guru','murid']],
                ['route'=>'materi.index',    'label'=>'Materi',       'icon'=>'<svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path d="M4 19.5v-15A2.5 2.5 0 0 1 6.5 2H20v20H6.5a2.5 2.5 0 0 1 0-5H20"/></svg>', 'roles'=>['guru','murid']],
                ['route'=>'simulasi.index',   'label'=>'Simulasi',     'icon'=>'<svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path d="M10 2v7.31"/><path d="M14 9.3V1.99"/><path d="M8.5 2h7"/><path d="M14 9.3a6.5 6.5 0 1 1-4 0"/></svg>', 'roles'=>['guru','murid']],
                ['route'=>'guru.materi.index', 'label'=>'Kelola Materi', 'icon'=>'<svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path d="M4 19.5v-15A2.5 2.5 0 0 1 6.5 2H20v20H6.5a2.5 2.5 0 0 1 0-5H20"/><line x1="10" y1="6" x2="16" y2="6"/><line x1="10" y1="10" x2="16" y2="10"/></svg>', 'roles'=>['guru']],
                ['route'=>'quiz.index',       'label'=>'Quiz',         'icon'=>'<svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8z"/><polyline points="14 2 14 8 20 8"/></svg>', 'roles'=>['murid']],
                ['route'=>'guru.quiz.index',  'label'=>'Kelola Quiz',  'icon'=>'<svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8z"/><polyline points="14 2 14 8 20 8"/><line x1="16" y1="13" x2="8" y2="13"/></svg>', 'roles'=>['guru']],
                ['route'=>'nilai.index',     'label'=>'Nilai Siswa',  'icon'=>'<svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path d="M12 20v-6M6 20V10M18 20V4"/></svg>', 'roles'=>['guru']],
              ];
            @endphp

            @foreach($navItems as $item)
              @if(in_array(auth()->user()->role, $item['roles']))
                @php $isActive = request()->routeIs($item['route']) || request()->routeIs(str_replace('.index','.*',$item['route'])); @endphp
                <a href="{{ route($item['route']) }}"
                   class="flex items-center gap-2 px-3 py-2 rounded-lg text-[14px] font-medium transition-all duration-200
                          {{ $isActive
                              ? 'bg-[var(--edu-light)] text-[var(--edu-primary)]'
                              : 'text-slate-600 hover:text-[var(--edu-primary)] hover:bg-slate-100' }}">
                  <span class="{{ $isActive ? 'text-[var(--edu-primary)]' : 'text-slate-400' }}">{!! $item['icon'] !!}</span>
                  {{ $item['label'] }}
                </a>
              @endif
            @endforeach
          </div>
        </div>

        {{-- Right: User + Logout --}}
        <div class="flex items-center gap-3">
          <div class="hidden lg:flex items-center gap-4">
            {{-- User pill --}}
            <div class="flex items-center gap-3 px-4 py-2 rounded-full border border-slate-200 bg-white shadow-sm">
              <div class="w-8 h-8 rounded-full flex items-center justify-center text-sm font-bold flex-shrink-0 bg-[var(--edu-light)] text-[var(--edu-primary)]">
                {{ strtoupper(substr(auth()->user()->nama ?? auth()->user()->name, 0, 1)) }}
              </div>
              <div class="text-right">
                <div class="text-sm font-semibold leading-tight text-slate-800">{{ auth()->user()->nama ?? auth()->user()->name }}</div>
                <div class="text-[10px] font-bold uppercase tracking-widest text-slate-500">{{ auth()->user()->role }}</div>
              </div>
            </div>
            {{-- Logout --}}
            <form action="{{ route('logout') }}" method="POST" class="inline">
              @csrf
              <button type="submit" class="p-2.5 rounded-full text-slate-400 hover:text-red-500 hover:bg-red-50 transition-all duration-200 border border-transparent hover:border-red-100" title="Keluar">
                <svg xmlns="http://www.w3.org/2000/svg" width="18" height="18" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path d="M9 21H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h4"/><polyline points="16 17 21 12 16 7"/><line x1="21" y1="12" x2="9" y2="12"/></svg>
              </button>
            </form>
          </div>

          {{-- Mobile Menu Button --}}
          <button id="mobile-menu-btn" class="lg:hidden p-2.5 rounded-xl text-slate-600 hover:text-[var(--edu-primary)] hover:bg-slate-100 transition-all duration-200">
            <svg id="menu-icon-open" xmlns="http://www.w3.org/2000/svg" width="22" height="22" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><line x1="3" y1="12" x2="21" y2="12"/><line x1="3" y1="6" x2="21" y2="6"/><line x1="3" y1="18" x2="21" y2="18"/></svg>
            <svg id="menu-icon-close" xmlns="http://www.w3.org/2000/svg" width="22" height="22" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24" class="hidden"><line x1="18" y1="6" x2="6" y2="18"/><line x1="6" y1="6" x2="18" y2="18"/></svg>
          </button>
        </div>

      </div>
    </div>

    {{-- Mobile Menu --}}
    <div id="mobile-menu" class="lg:hidden hidden overflow-hidden transition-all duration-300 bg-white border-b border-slate-200 shadow-lg">
      <div class="max-w-7xl mx-auto px-4 pt-2 pb-4 space-y-1">
        @foreach($navItems as $item)
          @if(in_array(auth()->user()->role, $item['roles']))
            @php $isActive = request()->routeIs($item['route']) || request()->routeIs(str_replace('.index','.*',$item['route'])); @endphp
            <a href="{{ route($item['route']) }}"
                class="flex items-center gap-3 px-4 py-3 rounded-xl text-sm font-medium transition-all duration-200
                      {{ $isActive
                          ? 'bg-[var(--edu-light)] text-[var(--edu-primary)]'
                          : 'text-slate-600 hover:text-[var(--edu-primary)] hover:bg-slate-50' }}">
              <span class="{{ $isActive ? 'text-[var(--edu-primary)]' : 'text-slate-400' }}">{!! $item['icon'] !!}</span>
              {{ $item['label'] }}
            </a>
          @endif
        @endforeach

        <div class="mt-4 pt-4 border-t border-slate-100">
          <div class="flex items-center justify-between px-4 py-2">
            <div class="flex items-center gap-3">
              <div class="w-10 h-10 rounded-full flex items-center justify-center text-sm font-bold bg-[var(--edu-light)] text-[var(--edu-primary)]">
                {{ strtoupper(substr(auth()->user()->nama ?? auth()->user()->name, 0, 1)) }}
              </div>
              <div>
                <div class="text-sm font-semibold text-slate-800">{{ auth()->user()->nama ?? auth()->user()->name }}</div>
                <div class="text-[10px] font-bold uppercase tracking-widest text-slate-500">{{ auth()->user()->role }}</div>
              </div>
            </div>
            <form action="{{ route('logout') }}" method="POST">
              @csrf
              <button type="submit" class="text-red-500 text-sm font-bold flex items-center gap-1.5 px-4 py-2 rounded-lg border border-red-100 bg-red-50 hover:bg-red-100 transition-all duration-200">
                <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path d="M9 21H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h4"/><polyline points="16 17 21 12 16 7"/><line x1="21" y1="12" x2="9" y2="12"/></svg>
                Keluar
              </button>
            </form>
          </div>
        </div>
      </div>
    </div>
  </nav>

  {{-- ===== MAIN CONTENT ===== --}}
  <main class="flex-1 w-full max-w-7xl mx-auto p-4 sm:p-6 lg:p-8">
    {{-- Page title --}}
    @if(View::hasSection('page-title'))
    <div class="mb-8 flex flex-col gap-2">
      <h1 class="text-3xl tracking-tight font-heading text-slate-900">@yield('page-title')</h1>
      <div class="h-1 w-16 bg-[var(--edu-primary)] rounded-full"></div>
    </div>
    @endif

    {{-- Flash messages --}}
    @if(session('success'))
      <div class="mb-6 p-4 rounded-xl text-sm font-medium flex items-center gap-3 bg-emerald-50 border border-emerald-200 text-emerald-700" style="animation:pageEnter 0.3s ease both;">
        <div class="w-8 h-8 rounded-full bg-emerald-100 flex items-center justify-center flex-shrink-0 text-emerald-600">
          <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><path d="M22 11.08V12a10 10 0 1 1-5.93-9.14"/><polyline points="22 4 12 14.01 9 11.01"/></svg>
        </div>
        {{ session('success') }}
      </div>
    @endif
    @if(session('error'))
      <div class="mb-6 p-4 rounded-xl text-sm font-medium flex items-center gap-3 bg-red-50 border border-red-200 text-red-700" style="animation:pageEnter 0.3s ease both;">
        <div class="w-8 h-8 rounded-full bg-red-100 flex items-center justify-center flex-shrink-0 text-red-600">
          <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><circle cx="12" cy="12" r="10"/><line x1="12" y1="8" x2="12" y2="12"/><line x1="12" y1="16" x2="12.01" y2="16"/></svg>
        </div>
        {{ session('error') }}
      </div>
    @endif

    @yield('content')
  </main>

  {{-- ===== FOOTER ===== --}}
  <footer class="mt-12 bg-white border-t border-slate-200">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 pt-12 pb-8">
      
      <div class="grid gap-12 pb-10 sm:grid-cols-2 lg:grid-cols-6">
        {{-- Brand --}}
        <div class="lg:col-span-2">
          <div class="flex items-center gap-3">
            <div class="w-10 h-10 rounded-xl flex items-center justify-center bg-[var(--edu-primary)] text-white shadow-md">
              <svg xmlns="http://www.w3.org/2000/svg" width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><circle cx="12" cy="12" r="10"/><path d="M12 2a15.3 15.3 0 0 1 4 10 15.3 15.3 0 0 1-4 10 15.3 15.3 0 0 1-4-10 15.3 15.3 0 0 1 4-10z"/><line x1="2" y1="12" x2="22" y2="12"/></svg>
            </div>
            <span class="text-2xl tracking-[0.02em] font-heading text-slate-900">ChemEdu</span>
          </div>
          <p class="mt-4 max-w-xs text-sm text-slate-500 leading-relaxed font-medium">
            Platform Pembelajaran Kimia interaktif untuk siswa SMA. Menyediakan Simulasi pH, Tabel Periodik, dan Evaluasi secara real-time.
          </p>
        </div>

        {{-- Nav Columns --}}
        <nav class="grid grid-cols-2 gap-10 sm:grid-cols-3 lg:col-span-4">
          <div>
            <h3 class="text-slate-900 font-bold mb-5 text-sm uppercase tracking-wider">Platform</h3>
            <ul class="flex flex-col gap-3.5">
              <li><a href="{{ route('dashboard') }}" class="text-sm text-slate-500 hover:text-[var(--edu-primary)] transition-colors duration-200">Dashboard</a></li>
              <li><a href="{{ route('materi.index') }}" class="text-sm text-slate-500 hover:text-[var(--edu-primary)] transition-colors duration-200">Materi</a></li>
              <li><a href="{{ route('simulasi.index') }}" class="text-sm text-slate-500 hover:text-[var(--edu-primary)] transition-colors duration-200">Simulasi pH</a></li>
              <li><a href="{{ route('quiz.index') }}" class="text-sm text-slate-500 hover:text-[var(--edu-primary)] transition-colors duration-200">Quiz</a></li>
            </ul>
          </div>
          <div>
            <h3 class="text-slate-900 font-bold mb-5 text-sm uppercase tracking-wider">Materi Inti</h3>
            <ul class="flex flex-col gap-3.5">
              <li><a href="{{ route('materi.show', 'teori-atom') }}" class="text-sm text-slate-500 hover:text-[var(--edu-primary)] transition-colors duration-200">Teori Atom</a></li>
              <li><a href="{{ route('materi.show', 'sistem-periodik') }}" class="text-sm text-slate-500 hover:text-[var(--edu-primary)] transition-colors duration-200">Tabel Periodik</a></li>
              <li><a href="{{ route('materi.show', 'ikatan-kimia') }}" class="text-sm text-slate-500 hover:text-[var(--edu-primary)] transition-colors duration-200">Ikatan Kimia</a></li>
              <li><a href="{{ route('materi.show', 'stoikiometri') }}" class="text-sm text-slate-500 hover:text-[var(--edu-primary)] transition-colors duration-200">Stoikiometri</a></li>
            </ul>
          </div>
          <div>
            <h3 class="text-slate-900 font-bold mb-5 text-sm uppercase tracking-wider">Referensi</h3>
            <ul class="flex flex-col gap-3.5">
              <li><a href="https://ptable.com/?lang=en#Properties" target="_blank" class="text-sm text-slate-500 hover:text-[var(--edu-primary)] transition-colors duration-200">Ptable.com</a></li>
              <li><a href="{{ route('materi.show', 'reaksi-kimia') }}" class="text-sm text-slate-500 hover:text-[var(--edu-primary)] transition-colors duration-200">Reaksi Kimia</a></li>
              <li><a href="{{ route('materi.show', 'teori-asam-basa') }}" class="text-sm text-slate-500 hover:text-[var(--edu-primary)] transition-colors duration-200">Asam Basa</a></li>
            </ul>
          </div>
        </nav>
      </div>

      {{-- Bottom bar --}}
      <div class="flex flex-col items-center justify-between gap-4 pt-6 pb-2 text-xs text-slate-500 sm:flex-row border-t border-slate-200">
        <div class="flex items-center gap-1.5 font-medium">
          <span>&copy; {{ date('Y') }} ChemEdu</span>
          <span class="w-1 h-1 rounded-full bg-slate-300"></span>
          <span>Kelompok 8 UM</span>
        </div>
        <div class="flex items-center gap-2 font-medium bg-slate-100 px-3 py-1.5 rounded-full">
          <span class="w-2 h-2 rounded-full bg-emerald-500 shadow-[0_0_8px_rgba(16,185,129,0.5)]"></span>
          <span>All systems normal</span>
        </div>
        <div class="flex items-center gap-6 font-medium">
          <a href="#" class="hover:text-[var(--edu-primary)] transition-colors">Privacy</a>
          <a href="#" class="hover:text-[var(--edu-primary)] transition-colors">Terms</a>
        </div>
      </div>
    </div>
  </footer>
</div>

<script src="{{ asset('js/app.js') }}"></script>
<script>
  // ─── Mobile Menu Toggle ───
  const btn = document.getElementById('mobile-menu-btn');
  const menu = document.getElementById('mobile-menu');
  const iconOpen = document.getElementById('menu-icon-open');
  const iconClose = document.getElementById('menu-icon-close');
  if(btn && menu) {
    btn.addEventListener('click', () => {
      const isHidden = menu.classList.contains('hidden');
      menu.classList.toggle('hidden');
      if(iconOpen) iconOpen.classList.toggle('hidden', isHidden);
      if(iconClose) iconClose.classList.toggle('hidden', !isHidden);
    });
  }
</script>
@stack('scripts')
</body>
</html>
