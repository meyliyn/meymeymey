@extends('layouts.app')
@section('page-title', 'Quiz')

@section('content')
<div class="space-y-6">

  {{-- Hero Header --}}
  <div class="pro-card p-7 relative overflow-hidden bg-gradient-to-r from-purple-50 to-indigo-50 border-none shadow-md">
    <div class="absolute -top-24 -right-24 w-64 h-64 bg-gradient-to-br from-purple-300 to-indigo-300 rounded-full opacity-20 blur-3xl"></div>
    <div class="relative z-10 flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
      <div>
        <div class="mb-2">
          <span class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full text-xs font-bold bg-indigo-100 text-indigo-700 border border-indigo-200">
            📝 Quiz Interaktif
          </span>
        </div>
        <h2 class="text-2xl font-extrabold tracking-tight text-slate-900 font-heading">Pilih Paket Quiz</h2>
        <p class="text-sm mt-1 text-slate-600 font-medium">
          Kerjakan quiz yang telah disiapkan oleh guru &mdash; hasil tersimpan otomatis
        </p>
      </div>
      <div class="flex items-center gap-3 text-sm text-slate-600">
        <div class="w-10 h-10 rounded-xl bg-teal-50 text-teal-600 flex items-center justify-center">
          <svg xmlns="http://www.w3.org/2000/svg" width="18" height="18" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8z"/><polyline points="14 2 14 8 20 8"/></svg>
        </div>
        <span class="font-bold text-slate-900">{{ $pakets->count() }} paket tersedia</span>
      </div>
    </div>
  </div>

  {{-- Empty state --}}
  @if($pakets->isEmpty())
    <div class="pro-card p-14 text-center">
      <div class="w-20 h-20 rounded-2xl mx-auto mb-5 flex items-center justify-center bg-indigo-50 text-indigo-500 border border-indigo-100">
        <svg xmlns="http://www.w3.org/2000/svg" width="36" height="36" fill="none" stroke="currentColor" stroke-width="1.5" viewBox="0 0 24 24"><path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8z"/><polyline points="14 2 14 8 20 8"/><line x1="16" y1="13" x2="8" y2="13"/><line x1="16" y1="17" x2="8" y2="17"/></svg>
      </div>
      <h3 class="text-lg font-bold mb-2 text-slate-900">Belum Ada Quiz</h3>
      <p class="text-sm text-slate-500">Guru belum mempublish paket quiz apapun. Pantau terus ya!</p>
    </div>

  @else
  {{-- Quiz Cards Grid --}}
  <div class="grid md:grid-cols-2 lg:grid-cols-3 gap-5">
    @foreach($pakets as $p)
      @php 
        $badge = $p->tipeBadge();
        // Adjust badge color for light theme if it uses custom classes
        $badgeClass = str_replace(['badge-indigo', 'badge-amber', 'badge-teal'], ['bg-indigo-100 text-indigo-700', 'bg-amber-100 text-amber-700', 'bg-teal-100 text-teal-700'], $badge['color']);
      @endphp
      <a href="{{ route('quiz.show', $p) }}"
         class="pro-card p-6 block group transition-all hover:-translate-y-1 hover:shadow-lg hover:border-[var(--edu-primary)] bg-white">

        {{-- Top: icon + badge --}}
        <div class="flex items-start justify-between mb-5">
          <div class="w-12 h-12 rounded-xl flex items-center justify-center {{ $p->tipe === 'sumatif' ? 'bg-indigo-50 text-indigo-600' : ($p->tipe === 'latihan' ? 'bg-teal-50 text-teal-600' : 'bg-purple-50 text-purple-600') }}">
            <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8z"/><polyline points="14 2 14 8 20 8"/><line x1="16" y1="13" x2="8" y2="13"/><line x1="16" y1="17" x2="8" y2="17"/></svg>
          </div>
          <div class="flex flex-col items-end gap-1.5">
            <span class="inline-flex items-center px-2 py-0.5 rounded-md text-[10px] font-bold {{ $badgeClass }}">{{ $badge['label'] }}</span>
            @if($p->kelas)
              <span class="inline-flex items-center px-2 py-0.5 rounded-md text-[10px] font-bold bg-emerald-100 text-emerald-700">Kelas {{ $p->kelas }}</span>
            @endif
          </div>
        </div>

        {{-- Title & desc --}}
        <h4 class="font-bold text-base mb-1.5 group-hover:text-[var(--edu-primary)] transition-colors text-slate-800">
          {{ $p->judul }}
        </h4>
        @if($p->deskripsi)
          <p class="text-sm leading-relaxed mb-4 line-clamp-2 text-slate-500 font-medium">{{ $p->deskripsi }}</p>
        @else
          <div class="mb-4"></div>
        @endif

        {{-- Meta info --}}
        <div class="flex items-center gap-4 text-xs font-semibold mb-5 text-slate-500">
          <span class="flex items-center gap-1.5">
            <svg xmlns="http://www.w3.org/2000/svg" width="13" height="13" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8z"/></svg>
            {{ $p->soals_count }} soal
          </span>
          <span class="flex items-center gap-1.5">
            <svg xmlns="http://www.w3.org/2000/svg" width="13" height="13" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><circle cx="12" cy="12" r="10"/><polyline points="12 6 12 12 16 14"/></svg>
            {{ $p->durasi_menit }} menit
          </span>
          <span class="flex items-center gap-1.5">
            <svg xmlns="http://www.w3.org/2000/svg" width="13" height="13" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path d="M20 21v-2a4 4 0 0 0-4-4H8a4 4 0 0 0-4 4v2"/><circle cx="12" cy="7" r="4"/></svg>
            {{ $p->guru->nama ?? $p->guru->name }}
          </span>
        </div>

        {{-- CTA --}}
        <div class="flex items-center justify-between pt-4 border-t border-slate-100">
          <span class="text-xs font-bold uppercase tracking-wider text-[var(--edu-primary)]">Mulai Quiz</span>
          <div class="w-8 h-8 rounded-lg flex items-center justify-center group-hover:translate-x-1 transition-transform bg-indigo-50 text-indigo-600">
            <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24"><polyline points="9 18 15 12 9 6"/></svg>
          </div>
        </div>
      </a>
    @endforeach
  </div>
  @endif

</div>
@endsection
