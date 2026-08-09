@extends('layouts.app')
@section('page-title', 'Laboratorium & Simulasi')

@section('content')
<div class="space-y-6">

  {{-- Header --}}
  <div class="pro-card p-8 relative overflow-hidden flex items-center justify-between flex-wrap gap-5 bg-gradient-to-r from-teal-50 to-emerald-50 border-none shadow-sm">
    <div class="absolute -top-24 -right-24 w-64 h-64 bg-gradient-to-br from-teal-300 to-emerald-300 rounded-full opacity-20 blur-3xl"></div>
    <div class="relative z-10 flex gap-4 items-center">
      <div class="w-14 h-14 rounded-2xl flex items-center justify-center text-3xl flex-shrink-0 bg-white shadow-sm border border-teal-100 text-teal-600">⚗️</div>
      <div>
        <h2 class="text-2xl sm:text-3xl font-extrabold tracking-tight text-slate-900 font-heading">Laboratorium &amp; Simulasi Interaktif</h2>
        <p class="text-sm mt-1 text-slate-600 font-medium">Jelajahi berbagai simulasi interaktif yang dirancang khusus untuk pembelajaran kimia</p>
      </div>
    </div>
  </div>

  {{-- GALERI SIMULASI INTERAKTIF BUATAN SENDIRI --}}
  @php
    $simRegistry = \App\Http\Controllers\SimulasiController::simulationRegistry();
    $builtInKeys = ['atom-visualizer','periodic-table','bonding-builder','stoichiometry-calc','thermo-sim','kinetics-sim','equilibrium-sim','ph-simulator'];
  @endphp

  <div class="space-y-4">
    <div class="flex items-center justify-between flex-wrap gap-3">
      <div>
        <h2 class="text-xl font-bold flex items-center gap-2 text-slate-900 font-heading">
          <span class="text-teal-500">♦</span> Koleksi Simulasi Interaktif
        </h2>
        <p class="text-xs mt-0.5 text-slate-500 font-medium">
          Pilih salah satu simulasi di bawah ini untuk memulai eksperimen virtual Anda.
        </p>
      </div>
      <span class="inline-flex items-center px-3 py-1.5 rounded-lg text-xs font-bold bg-slate-100 text-slate-700">
        ✅ {{ count($simRegistry) }} Simulasi Tersedia
      </span>
    </div>

    <div class="grid sm:grid-cols-2 lg:grid-cols-3 xl:grid-cols-4 gap-4">
      @foreach($simRegistry as $simKey => $sim)
        @php
          $simMateri = \App\Models\Materi::where('simulasi_key', $simKey)->first();
          $isBuiltIn = in_array($simKey, $builtInKeys);
        @endphp

        <div class="pro-card flex flex-col h-full bg-white hover:-translate-y-1 hover:shadow-lg transition-all border border-slate-200 group">
          <div class="p-5 flex-1 flex flex-col">
            <div class="flex items-start justify-between mb-3">
              <div class="w-12 h-12 rounded-2xl flex items-center justify-center text-2xl flex-shrink-0 bg-teal-50 text-teal-600 border border-teal-100 group-hover:scale-105 transition-transform">
                {{ $sim['icon'] }}
              </div>
              @if($isBuiltIn)
                <span class="inline-flex items-center px-2 py-0.5 rounded-md text-[10px] font-bold bg-emerald-100 text-emerald-700">✅ Tersedia</span>
              @else
                <span class="inline-flex items-center px-2 py-0.5 rounded-md text-[10px] font-bold bg-amber-100 text-amber-700">🚧 Beta</span>
              @endif
            </div>
            <h3 class="font-bold text-base mb-1.5 leading-snug text-slate-800 group-hover:text-teal-600 transition-colors">{{ $sim['nama'] }}</h3>
            <p class="text-xs leading-relaxed flex-1 text-slate-500 font-medium" style="display:-webkit-box; -webkit-line-clamp:3; -webkit-box-orient:vertical; overflow:hidden;">
              {{ $sim['deskripsi'] }}
            </p>
            @if($simMateri)
              <div class="mt-3">
                <span class="inline-flex items-center px-2 py-1 rounded-md text-[10px] font-bold bg-indigo-50 text-indigo-700 border border-indigo-100 truncate max-w-full">
                  📚 {{ $simMateri->judul }}
                </span>
              </div>
            @endif
          </div>

          <div class="px-5 pb-5 pt-3 flex gap-2 border-t border-slate-100">
            <a href="{{ route('simulasi.show', $simKey) }}"
               class="btn-primary flex-1 justify-center rounded-lg py-2 shadow-sm text-sm">
              Mulai Simulasi
            </a>
            @if($simMateri)
              <a href="{{ route('materi.show', $simMateri->id) }}"
                 class="btn-ghost rounded-lg px-3 flex items-center justify-center bg-slate-50 hover:bg-slate-100" title="Ke Materi: {{ $simMateri->judul }}">📚</a>
            @endif
          </div>
        </div>
      @endforeach
    </div>
  </div>

</div>
@endsection
