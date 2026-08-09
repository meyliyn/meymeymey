@extends('layouts.app')
@section('page-title', 'Manajemen Quiz')

@section('content')
<div class="space-y-6">

  {{-- Header --}}
  <div class="pro-card p-7 relative overflow-hidden bg-gradient-to-r from-amber-50 to-orange-50 border-none shadow-sm">
    <div class="absolute -top-24 -right-24 w-64 h-64 bg-gradient-to-br from-amber-300 to-orange-300 rounded-full opacity-20 blur-3xl"></div>
    <div class="relative z-10 flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
      <div>
        <div class="mb-2">
          <span class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full text-xs font-bold bg-amber-100 text-amber-700 border border-amber-200">
            👨‍🏫 Panel Guru
          </span>
        </div>
        <h2 class="text-2xl font-extrabold tracking-tight text-slate-900 font-heading">Kelola Paket Quiz</h2>
        <p class="text-sm mt-1 text-slate-600 font-medium">
          Buat, edit, dan publish quiz untuk siswa — kontrol penuh ada di tangan Anda
        </p>
      </div>
      <a href="{{ route('guru.quiz.create') }}" class="btn-primary flex-shrink-0">
        <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24"><line x1="12" y1="5" x2="12" y2="19"/><line x1="5" y1="12" x2="19" y2="12"/></svg>
        Buat Paket Baru
      </a>
    </div>
  </div>

  {{-- Stats Row --}}
  <div class="grid grid-cols-3 gap-4">
    <div class="pro-card p-5 text-center bg-white border border-slate-200">
      <div class="text-3xl font-black mb-1 text-indigo-600">{{ $pakets->count() }}</div>
      <div class="text-[10px] font-bold uppercase tracking-wider text-slate-500">Total Paket</div>
    </div>
    <div class="pro-card p-5 text-center bg-white border border-slate-200">
      <div class="text-3xl font-black mb-1 text-teal-600">{{ $pakets->where('is_published', true)->count() }}</div>
      <div class="text-[10px] font-bold uppercase tracking-wider text-slate-500">Published</div>
    </div>
    <div class="pro-card p-5 text-center bg-white border border-slate-200">
      <div class="text-3xl font-black mb-1 text-amber-500">{{ $pakets->where('is_published', false)->count() }}</div>
      <div class="text-[10px] font-bold uppercase tracking-wider text-slate-500">Draft</div>
    </div>
  </div>

  {{-- Paket List --}}
  @if($pakets->isEmpty())
    <div class="pro-card p-14 text-center bg-slate-50 border border-dashed border-slate-300">
      <div class="w-20 h-20 rounded-2xl mx-auto mb-5 flex items-center justify-center bg-indigo-50 text-indigo-500 border border-indigo-100">
        <svg xmlns="http://www.w3.org/2000/svg" width="36" height="36" fill="none" stroke="currentColor" stroke-width="1.5" viewBox="0 0 24 24"><path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8z"/><polyline points="14 2 14 8 20 8"/><line x1="16" y1="13" x2="8" y2="13"/><line x1="16" y1="17" x2="8" y2="17"/></svg>
      </div>
      <h3 class="text-lg font-bold mb-2 text-slate-900">Belum Ada Paket Quiz</h3>
      <p class="text-sm mb-6 text-slate-500 font-medium">Mulai buat paket quiz pertama Anda untuk siswa</p>
      <a href="{{ route('guru.quiz.create') }}" class="btn-primary">
        <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24"><line x1="12" y1="5" x2="12" y2="19"/><line x1="5" y1="12" x2="19" y2="12"/></svg>
        Buat Paket Quiz
      </a>
    </div>
  @else
    <div class="space-y-3">
      @foreach($pakets as $p)
        @php 
          $badge = $p->tipeBadge();
          $badgeClass = str_replace(['badge-indigo', 'badge-amber', 'badge-teal'], ['bg-indigo-100 text-indigo-700', 'bg-amber-100 text-amber-700', 'bg-teal-100 text-teal-700'], $badge['color']);
        @endphp
        <div class="pro-card p-5 flex flex-col sm:flex-row sm:items-center gap-4 bg-white border border-slate-200 hover:border-indigo-300 transition-colors">
          {{-- Icon --}}
          <div class="w-12 h-12 rounded-xl flex items-center justify-center text-2xl flex-shrink-0 {{ $p->tipe === 'sumatif' ? 'bg-indigo-50 text-indigo-600' : ($p->tipe === 'latihan' ? 'bg-teal-50 text-teal-600' : 'bg-purple-50 text-purple-600') }} border {{ $p->tipe === 'sumatif' ? 'border-indigo-100' : ($p->tipe === 'latihan' ? 'border-teal-100' : 'border-purple-100') }}">
            <svg xmlns="http://www.w3.org/2000/svg" width="22" height="22" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8z"/><polyline points="14 2 14 8 20 8"/></svg>
          </div>

          {{-- Info --}}
          <div class="flex-1 min-w-0">
            <div class="flex flex-wrap items-center gap-2 mb-1">
              <h4 class="font-bold text-base text-slate-800">{{ $p->judul }}</h4>
              <span class="inline-flex items-center px-2 py-0.5 rounded-md text-[10px] font-bold {{ $badgeClass }}">{{ $badge['label'] }}</span>
              @if($p->kelas)<span class="inline-flex items-center px-2 py-0.5 rounded-md text-[10px] font-bold bg-emerald-100 text-emerald-700">Kelas {{ $p->kelas }}</span>@endif

              {{-- Published status --}}
              @if($p->is_published)
                <span class="inline-flex items-center gap-1.5 px-2 py-0.5 rounded-md text-[10px] font-bold bg-teal-100 text-teal-700">
                  <span class="w-1.5 h-1.5 rounded-full bg-teal-500 inline-block"></span>
                  Published
                </span>
              @else
                <span class="inline-flex items-center gap-1.5 px-2 py-0.5 rounded-md text-[10px] font-bold bg-slate-100 text-slate-500 border border-slate-200">
                  <span class="w-1.5 h-1.5 rounded-full bg-slate-400 inline-block"></span>
                  Draft
                </span>
              @endif
            </div>
            @if($p->deskripsi)
              <p class="text-sm truncate mb-2 text-slate-500 font-medium">{{ $p->deskripsi }}</p>
            @endif
            <div class="flex items-center gap-4 text-xs font-bold text-slate-500">
              <span>📝 {{ $p->soals_count }} soal</span>
              <span>⏱ {{ $p->durasi_menit }} menit</span>
              <span>🕐 {{ $p->created_at->format('d M Y') }}</span>
            </div>
          </div>

          {{-- Actions --}}
          <div class="flex items-center gap-2 flex-shrink-0 mt-3 sm:mt-0 pt-3 sm:pt-0 border-t sm:border-0 border-slate-100">
            {{-- Toggle Publish --}}
            <form action="{{ route('guru.quiz.toggle', $p) }}" method="POST">
              @csrf
              <button type="submit"
                      class="px-3 py-2 rounded-lg text-xs font-bold transition-all"
                      style="{{ $p->is_published
                        ? 'background:rgba(251,191,36,0.15); color:#d97706;'
                        : 'background:rgba(20,184,166,0.15); color:#0f766e;' }}"
                      title="{{ $p->is_published ? 'Jadikan Draft' : 'Publish' }}">
                {{ $p->is_published ? '📤 Unpublish' : '🚀 Publish' }}
              </button>
            </form>

            {{-- Edit --}}
            <a href="{{ route('guru.quiz.edit', $p) }}"
               class="p-2 rounded-lg transition-all bg-indigo-50 text-indigo-600 hover:bg-indigo-100"
               title="Edit">
              <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path d="M11 4H4a2 2 0 0 0-2 2v14a2 2 0 0 0 2 2h14a2 2 0 0 0 2-2v-7"/><path d="M18.5 2.5a2.121 2.121 0 0 1 3 3L12 15l-4 1 1-4 9.5-9.5z"/></svg>
            </a>

            {{-- Hapus --}}
            <form action="{{ route('guru.quiz.destroy', $p) }}" method="POST"
                  onsubmit="return confirm('Hapus paket quiz \"{{ $p->judul }}\"? Semua soal akan terhapus.')">
              @csrf
              @method('DELETE')
              <button type="submit"
                      class="p-2 rounded-lg transition-all bg-red-50 text-red-500 hover:bg-red-100"
                      title="Hapus">
                <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><polyline points="3 6 5 6 21 6"/><path d="M19 6v14a2 2 0 0 1-2 2H7a2 2 0 0 1-2-2V6m3 0V4a1 1 0 0 1 1-1h4a1 1 0 0 1 1 1v2"/></svg>
              </button>
            </form>
          </div>
        </div>
      @endforeach
    </div>
  @endif

</div>
@endsection
