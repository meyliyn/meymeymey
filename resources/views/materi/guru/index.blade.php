@extends('layouts.app')
@section('page-title', 'Kelola Materi Pelajaran')

@section('content')
<div class="space-y-6">

  {{-- Hero Header --}}
  <div class="pro-card p-7 relative overflow-hidden bg-gradient-to-r from-amber-50 to-orange-50 border-none shadow-sm">
    <div class="absolute -top-24 -right-24 w-64 h-64 bg-gradient-to-br from-amber-300 to-orange-300 rounded-full opacity-20 blur-3xl"></div>
    <div class="relative z-10 flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
      <div>
        <div class="mb-2">
          <span class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full text-xs font-bold bg-amber-100 text-amber-700 border border-amber-200">
            👨‍🏫 Panel Guru
          </span>
        </div>
        <h2 class="text-2xl font-extrabold tracking-tight text-slate-900 font-heading">Kelola & Publikasi Materi</h2>
        <p class="text-sm mt-1 text-slate-600 font-medium">
          Buat, ubah isi konten, dan atur publikasi materi kimia agar dapat dipelajari oleh siswa
        </p>
      </div>
      <a href="{{ route('guru.materi.create') }}" class="btn-primary flex-shrink-0">
        <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24"><line x1="12" y1="5" x2="12" y2="19"/><line x1="5" y1="12" x2="19" y2="12"/></svg>
        Tambah Materi Baru
      </a>
    </div>
  </div>

  {{-- Stats Row --}}
  <div class="grid grid-cols-3 gap-4">
    <div class="pro-card p-5 text-center bg-white border border-slate-200 shadow-sm">
      <div class="text-3xl font-black mb-1 text-indigo-600">{{ $materis->count() }}</div>
      <div class="text-[10px] font-bold uppercase tracking-wider text-slate-500">Total Materi</div>
    </div>
    <div class="pro-card p-5 text-center bg-white border border-slate-200 shadow-sm">
      <div class="text-3xl font-black mb-1 text-teal-600">{{ $materis->where('is_published', true)->count() }}</div>
      <div class="text-[10px] font-bold uppercase tracking-wider text-slate-500">Dipublikasi (Aktif)</div>
    </div>
    <div class="pro-card p-5 text-center bg-white border border-slate-200 shadow-sm">
      <div class="text-3xl font-black mb-1 text-amber-500">{{ $materis->where('is_published', false)->count() }}</div>
      <div class="text-[10px] font-bold uppercase tracking-wider text-slate-500">Draft (Disembunyikan)</div>
    </div>
  </div>

  {{-- Materi List --}}
  @if($materis->isEmpty())
    <div class="pro-card p-14 text-center bg-slate-50 border border-dashed border-slate-300">
      <div class="w-20 h-20 rounded-2xl mx-auto mb-5 flex items-center justify-center bg-indigo-50 text-indigo-500 border border-indigo-100">
        <svg xmlns="http://www.w3.org/2000/svg" width="36" height="36" fill="none" stroke="currentColor" stroke-width="1.5" viewBox="0 0 24 24"><path d="M4 19.5v-15A2.5 2.5 0 0 1 6.5 2H20v20H6.5a2.5 2.5 0 0 1 0-5H20"/></svg>
      </div>
      <h3 class="text-lg font-bold mb-2 text-slate-900">Belum Ada Materi</h3>
      <p class="text-sm mb-6 text-slate-500 font-medium">Tambahkan materi kimia pertama Anda untuk dibagikan kepada siswa</p>
      <a href="{{ route('guru.materi.create') }}" class="btn-primary">
        <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24"><line x1="12" y1="5" x2="12" y2="19"/><line x1="5" y1="12" x2="19" y2="12"/></svg>
        Tambah Materi Baru
      </a>
    </div>
  @else
    <div class="space-y-3">
      @foreach($materis as $m)
        @php
            // Extract original badge class color strings and swap to light theme ones
            $badgeClass = str_replace(['badge-indigo', 'badge-emerald', 'badge-amber', 'badge-teal'], ['bg-indigo-100 text-indigo-700', 'bg-emerald-100 text-emerald-700', 'bg-amber-100 text-amber-700', 'bg-teal-100 text-teal-700'], $m->kelas_badge_class);
            if (!str_contains($badgeClass, 'bg-')) $badgeClass = 'bg-slate-100 text-slate-700'; // fallback
        @endphp
        <div class="pro-card p-5 flex flex-col sm:flex-row sm:items-center gap-4 bg-white border border-slate-200 hover:border-indigo-300 transition-colors shadow-sm">
          {{-- Icon / Avatar --}}
          <div class="w-14 h-14 rounded-2xl flex items-center justify-center text-3xl flex-shrink-0 bg-indigo-50 text-indigo-600 border border-indigo-100">
            {{ $m->icon ?? '📚' }}
          </div>

          {{-- Info --}}
          <div class="flex-1 min-w-0">
            <div class="flex flex-wrap items-center gap-2 mb-1.5">
              <h4 class="font-bold text-base text-slate-800">{{ $m->judul }}</h4>
              <span class="inline-flex items-center px-2 py-0.5 rounded-md text-[10px] font-bold {{ $badgeClass }}">{{ $m->kelas_display }}</span>

              {{-- Published status --}}
              @if($m->is_published)
                <span class="inline-flex items-center gap-1.5 px-2 py-0.5 rounded-md text-[10px] font-bold bg-teal-100 text-teal-700">
                  <span class="w-1.5 h-1.5 rounded-full bg-teal-500 inline-block animate-pulse"></span>
                  Dipublikasi
                </span>
              @else
                <span class="inline-flex items-center gap-1.5 px-2 py-0.5 rounded-md text-[10px] font-bold bg-slate-100 text-slate-500 border border-slate-200">
                  <span class="w-1.5 h-1.5 rounded-full bg-slate-400 inline-block"></span>
                  Draft
                </span>
              @endif

              @if($m->simulasi_key)
                <span class="inline-flex items-center px-2 py-0.5 rounded-md text-[10px] font-bold bg-emerald-100 text-emerald-700">⚡ Simulasi Interaktif</span>
              @endif
            </div>

            @if($m->deskripsi)
              <p class="text-sm truncate mb-2 text-slate-500 font-medium">{{ $m->deskripsi }}</p>
            @endif

            <div class="flex items-center gap-4 text-xs font-bold text-slate-500">
              <span>📑 {{ count($m->sections ?? []) }} Bagian Materi</span>
              <span>📌 {{ count($m->sub ?? []) }} Sub-topik</span>
              <span>🕒 Diperbarui {{ $m->updated_at->diffForHumans() }}</span>
            </div>
          </div>

          {{-- Actions --}}
          <div class="flex items-center gap-2 flex-shrink-0 mt-3 sm:mt-0 pt-3 sm:pt-0 border-t sm:border-0 border-slate-100">
            {{-- Preview / View --}}
            <a href="{{ route('materi.show', $m->slug) }}" target="_blank"
               class="btn-ghost text-xs px-3 py-2 bg-slate-50 border border-slate-200 text-slate-700 hover:bg-slate-100" title="Lihat Tampilan Siswa">
              👁️ Lihat
            </a>

            {{-- Toggle Publish --}}
            <form action="{{ route('guru.materi.toggle', $m) }}" method="POST">
              @csrf
              <button type="submit"
                      class="btn-ghost text-xs px-3 py-2 border font-bold"
                      style="{{ $m->is_published ? 'background:rgba(239,68,68,0.05); border-color:rgba(239,68,68,0.2); color:#ef4444;' : 'background:rgba(20,184,166,0.05); border-color:rgba(20,184,166,0.2); color:#0f766e;' }}">
                {{ $m->is_published ? '🚫 Unpublish' : '🚀 Publish' }}
              </button>
            </form>

            {{-- Edit --}}
            <a href="{{ route('guru.materi.edit', $m) }}"
               class="btn-primary text-xs px-3.5 py-2 shadow-sm">
              ✏️ Edit Isi
            </a>

            {{-- Delete --}}
            <form action="{{ route('guru.materi.destroy', $m) }}" method="POST"
                  onsubmit="return confirm('Apakah Anda yakin ingin menghapus materi \'{{ $m->judul }}\'?');">
              @csrf
              @method('DELETE')
              <button type="submit"
                      class="p-2 rounded-xl text-slate-400 hover:text-red-500 hover:bg-red-50 transition-colors"
                      title="Hapus Materi">
                <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><polyline points="3 6 5 6 21 6"/><path d="M19 6v14a2 2 0 0 1-2 2H7a2 2 0 0 1-2-2V6m3 0V4a2 2 0 0 1 2-2h4a2 2 0 0 1 2 2v2"/></svg>
              </button>
            </form>
          </div>
        </div>
      @endforeach
    </div>
  @endif

</div>
@endsection
