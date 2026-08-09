@extends('layouts.app')
@section('page-title', '🔬 ' . $simulation['nama'])

@section('content')
<div class="space-y-6">

  {{-- Breadcrumb --}}
  <nav class="flex items-center gap-2 text-xs text-slate-500 font-medium">
    <a href="{{ route('simulasi.index') }}" class="hover:text-indigo-600 transition-colors">🔬 Lab Simulasi</a>
    <span>›</span>
    <span class="text-slate-800 font-bold">{{ $simulation['nama'] }}</span>
    @if($materi)
      <span>›</span>
      <a href="{{ route('materi.show', $materi->id) }}" class="hover:text-teal-600 transition-colors font-bold">📚 {{ $materi->judul }}</a>
    @endif
  </nav>

  {{-- Hero Header --}}
  <div class="pro-card p-7 relative overflow-hidden bg-gradient-to-br from-indigo-50 to-purple-50 border-none shadow-sm">
    <div class="absolute inset-0 opacity-30"
         style="background: radial-gradient(ellipse at top left, rgba(99,102,241,0.2), transparent 55%), radial-gradient(ellipse at bottom right, rgba(168,85,247,0.2), transparent 55%);"></div>
    <div class="relative z-10 flex flex-col sm:flex-row sm:items-center justify-between gap-5">
      <div class="flex items-center gap-5">
        <div class="w-16 h-16 rounded-2xl flex items-center justify-center text-3xl flex-shrink-0 bg-white border border-indigo-100 shadow-sm text-indigo-600">
          {{ $simulation['icon'] }}
        </div>
        <div>
          <div class="text-xs font-bold uppercase tracking-widest mb-1 text-indigo-600">
            ⚗️ Simulasi Kimia Interaktif
          </div>
          <h1 class="text-xl sm:text-2xl font-extrabold text-slate-900 font-heading">{{ $simulation['nama'] }}</h1>
          <p class="text-sm mt-1 max-w-xl text-slate-600 font-medium">{{ $simulation['deskripsi'] }}</p>
        </div>
      </div>
      <div class="flex flex-col gap-2 flex-shrink-0">
        @if($materi)
          <a href="{{ route('materi.show', $materi->id) }}"
             class="btn-ghost text-xs px-4 py-2.5 flex items-center gap-2 whitespace-nowrap bg-white border border-slate-200 text-slate-700 hover:bg-slate-50 shadow-sm">
            📚 Kembali ke Materi
          </a>
        @endif
        <a href="{{ route('simulasi.index') }}"
           class="btn-primary text-xs px-4 py-2.5 flex items-center gap-2 whitespace-nowrap shadow-sm">
          🔬 Semua Simulasi
        </a>
      </div>
    </div>
  </div>

  {{-- ★ SIMULASI UTAMA (buatan sendiri, bukan iframe) --}}
  <div class="pro-card p-5 sm:p-6 bg-white border border-slate-200 shadow-sm">
    <div class="flex items-center gap-3 mb-5 pb-4 border-b border-slate-100">
      <div class="w-8 h-8 rounded-lg flex items-center justify-center text-lg bg-teal-50 border border-teal-100 text-teal-600">
        ⚗️
      </div>
      <div>
        <h2 class="font-bold text-sm text-slate-800">Simulasi Interaktif: {{ $simulation['nama'] }}</h2>
        <p class="text-xs text-slate-500 font-medium">Dibuat dari scratch – tidak membutuhkan koneksi internet eksternal</p>
      </div>
      <span class="ml-auto text-[10px] font-bold px-2 py-1 rounded-md bg-teal-100 text-teal-700 border border-teal-200">
        ✅ Built-in
      </span>
    </div>

    {{-- Include simulasi yang sesuai berdasarkan key --}}
    @if($key === 'atom-visualizer')
      @include('simulasi.sims.atom-visualizer')
    @elseif($key === 'ph-simulator')
      @include('simulasi.sims.ph-simulator')
    @elseif($key === 'stoichiometry-calc')
      @include('simulasi.sims.stoichiometry-calc')
    @elseif($key === 'kinetics-sim')
      @include('simulasi.sims.kinetics-sim')
    @elseif($key === 'equilibrium-sim')
      @include('simulasi.sims.equilibrium-sim')
    @elseif($key === 'thermo-sim')
      @include('simulasi.sims.thermo-sim')
    @elseif($key === 'periodic-table')
      @include('simulasi.sims.periodic-table')
    @elseif($key === 'bonding-builder')
      @include('simulasi.sims.bonding-builder')
    @else
      @include('simulasi.sims.generic')
    @endif
  </div>

  {{-- Other Simulations --}}
  <div class="pro-card p-5 space-y-4 bg-white border border-slate-200 shadow-sm">
    <h3 class="font-bold text-sm flex items-center gap-2 text-slate-800">
      🗂️ Simulasi Lainnya
    </h3>
    <div class="grid sm:grid-cols-2 lg:grid-cols-4 gap-3">
      @foreach($simulations as $simKey => $sim)
        @if($simKey !== $key)
          <a href="{{ route('simulasi.show', $simKey) }}"
             class="flex items-center gap-3 p-3 rounded-xl transition-colors bg-slate-50 border border-slate-200 hover:border-indigo-300 hover:bg-indigo-50 group">
            <span class="text-xl flex-shrink-0 group-hover:scale-110 transition-transform">{{ $sim['icon'] }}</span>
            <span class="text-xs font-bold leading-snug text-slate-700 group-hover:text-indigo-700">{{ $sim['nama'] }}</span>
          </a>
        @endif
      @endforeach
    </div>
  </div>

  {{-- Bottom Nav --}}
  <div class="pro-card p-5 flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4 bg-white border border-slate-200 shadow-sm">
    <a href="{{ route('simulasi.index') }}" class="btn-ghost flex items-center gap-2 text-sm bg-slate-50 border border-slate-200 text-slate-700 hover:bg-slate-100">
      ← Kembali ke Lab Simulasi
    </a>
    @if($materi)
      <a href="{{ route('materi.show', $materi->id) }}" class="btn-primary flex items-center gap-2 text-sm shadow-sm">
        📚 Kembali ke Materi {{ $materi->judul }} →
      </a>
    @else
      <a href="{{ route('quiz.index') }}" class="btn-primary flex items-center gap-2 text-sm shadow-sm">
        ✏️ Uji Pemahaman di Quiz →
      </a>
    @endif
  </div>

</div>
@endsection
