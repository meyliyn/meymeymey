@extends('layouts.app')
@section('page-title', 'Materi & Modul Kimia SMA')

@section('content')
<div class="space-y-8">

  {{-- Hero Header --}}
  <div class="pro-card p-7 sm:p-8 relative overflow-hidden bg-gradient-to-r from-purple-50 to-indigo-50 border-none shadow-md">
    <div class="absolute -top-24 -right-24 w-64 h-64 bg-gradient-to-br from-purple-300 to-indigo-300 rounded-full opacity-20 blur-3xl"></div>
    <div class="relative z-10 flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
      <div>
        <div class="mb-2">
          <span class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full text-xs font-bold bg-indigo-100 text-indigo-700 border border-indigo-200">
            📚 Modul & Media Pembelajaran
          </span>
        </div>
        <h2 class="text-2xl sm:text-3xl font-extrabold tracking-tight text-slate-900 font-heading">Kurikulum & Materi Kimia SMA</h2>
        <p class="text-sm mt-1.5 max-w-2xl leading-relaxed text-slate-600">
          Pilih materi pembelajaran untuk mengakses <strong>Video Pembelajaran Interaktif</strong>, <strong>Buku Digital PDF</strong>, dan <strong>Laboratorium Virtual</strong>.
        </p>
      </div>

      @if(auth()->check() && auth()->user()->isGuru())
        <div class="flex items-center gap-3 flex-shrink-0">
          <a href="{{ route('guru.materi.index') }}" class="btn-ghost text-xs bg-white">
            ⚙️ Kelola Materi
          </a>
          <a href="{{ route('guru.materi.create') }}" class="btn-primary text-xs flex-shrink-0">
            <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24"><line x1="12" y1="5" x2="12" y2="19"/><line x1="5" y1="12" x2="19" y2="12"/></svg>
            Tambah Materi Baru
          </a>
        </div>
      @else
        <div class="flex items-center gap-3 text-sm flex-shrink-0 text-slate-600">
          <div class="w-10 h-10 rounded-xl bg-teal-50 text-teal-600 flex items-center justify-center">
            <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path d="M4 19.5v-15A2.5 2.5 0 0 1 6.5 2H20v20H6.5a2.5 2.5 0 0 1 0-5H20"/></svg>
          </div>
          <div>
            <div class="font-bold text-slate-900 text-sm">{{ $materis->count() }} Modul Pembelajaran</div>
            <div class="text-[11px] text-slate-500 font-medium">Siap untuk dipelajari</div>
          </div>
        </div>
      @endif
    </div>
  </div>

  @php
    $kelasNames = [
      '10' => 'Kelas X (Sepuluh) — Kimia Dasar & Struktur Materi',
      '11' => 'Kelas XI (Sebelas) — Kimia Larutan & Termokimia',
      '12' => 'Kelas XII (Dua Belas) — Redoks, Elektrokimia & Organik'
    ];
  @endphp

  {{-- Modul Pembelajaran per Tingkat Kelas --}}
  @if($materis->isEmpty())
    <div class="pro-card p-14 text-center">
      <div class="w-20 h-20 rounded-2xl mx-auto mb-5 flex items-center justify-center bg-indigo-50 text-indigo-500 border border-indigo-100">
        <svg xmlns="http://www.w3.org/2000/svg" width="36" height="36" fill="none" stroke="currentColor" stroke-width="1.5" viewBox="0 0 24 24"><path d="M4 19.5v-15A2.5 2.5 0 0 1 6.5 2H20v20H6.5a2.5 2.5 0 0 1 0-5H20"/></svg>
      </div>
      <h3 class="text-lg font-bold mb-2 text-slate-900">Belum Ada Materi Tersedia</h3>
      <p class="text-sm text-slate-500">Guru belum mempublikasikan modul pembelajaran.</p>
    </div>
  @else

    @foreach($materisByKelas as $kelas => $items)
      <div class="space-y-4">
        {{-- Section Header --}}
        <div class="flex items-center justify-between">
          <div class="flex items-center gap-3">
            <span class="inline-flex items-center px-3 py-1 rounded-full text-xs font-bold {{ $kelas == '10' ? 'bg-indigo-100 text-indigo-700' : ($kelas == '11' ? 'bg-teal-100 text-teal-700' : 'bg-purple-100 text-purple-700') }}">
              Kelas {{ $kelas == '10' ? 'X' : ($kelas == '11' ? 'XI' : ($kelas == '12' ? 'XII' : $kelas)) }}
            </span>
            <h3 class="text-lg font-bold text-slate-800 font-heading">{{ $kelasNames[$kelas] ?? "Kelas $kelas" }}</h3>
          </div>
          <span class="text-xs font-bold text-slate-500 bg-slate-100 px-2.5 py-1 rounded-md">{{ count($items) }} topik</span>
        </div>

        {{-- Cards Grid --}}
        <div class="grid md:grid-cols-2 lg:grid-cols-3 gap-5">
          @foreach($items as $m)
            <a href="{{ route('materi.show', $m->slug) }}"
               class="pro-card p-6 block group transition-all hover:-translate-y-1 hover:border-[var(--edu-primary)] hover:shadow-lg bg-white"
               style="text-decoration:none;">

              {{-- Top: Icon + Badges --}}
              <div class="flex items-start justify-between mb-4">
                <div class="w-12 h-12 rounded-2xl flex items-center justify-center text-2xl flex-shrink-0 group-hover:scale-110 transition-transform bg-[var(--edu-light)] text-[var(--edu-primary)]">
                  {{ $m->icon ?? '📖' }}
                </div>
                <div class="flex flex-wrap items-center justify-end gap-1.5 max-w-[60%]">
                  @if($m->video_url)
                    <span class="inline-flex items-center gap-1 px-2 py-0.5 rounded-md text-[10px] font-bold bg-purple-100 text-purple-700">
                      <span>🎬</span> Video Interaktif
                    </span>
                  @endif
                  @if($m->pdf_file)
                    <span class="inline-flex items-center gap-1 px-2 py-0.5 rounded-md text-[10px] font-bold bg-indigo-100 text-indigo-700">
                      <span>📄</span> Buku PDF
                    </span>
                  @endif
                  @if($m->simulasi_key)
                    <span class="inline-flex items-center gap-1 px-2 py-0.5 rounded-md text-[10px] font-bold bg-teal-100 text-teal-700">
                      <span>⚡</span> Lab
                    </span>
                  @endif
                  @if(!$m->is_published)
                    <span class="inline-flex items-center gap-1 px-2 py-0.5 rounded-md text-[10px] font-bold bg-amber-100 text-amber-700">Draft</span>
                  @endif
                </div>
              </div>

              {{-- Title & Desc --}}
              <h4 class="font-bold text-base mb-2 group-hover:text-[var(--edu-primary)] transition-colors text-slate-800">
                {{ $m->judul }}
              </h4>

              @if($m->deskripsi)
                <p class="text-xs leading-relaxed mb-4 line-clamp-2 text-slate-500 font-medium">
                  {{ $m->deskripsi }}
                </p>
              @endif

              {{-- Sub topics list --}}
              @if(!empty($m->sub) && is_array($m->sub))
                <ul class="space-y-1.5 mb-5">
                  @foreach(array_slice($m->sub, 0, 3) as $subItem)
                    <li class="text-xs flex items-center gap-2 truncate text-slate-600">
                      <span class="w-1.5 h-1.5 rounded-full flex-shrink-0 bg-indigo-400"></span>
                      <span class="truncate">{{ $subItem }}</span>
                    </li>
                  @endforeach
                  @if(count($m->sub) > 3)
                    <li class="text-[11px] font-semibold italic pl-3.5 text-indigo-500">
                      + {{ count($m->sub) - 3 }} sub-topik lainnya
                    </li>
                  @endif
                </ul>
              @else
                <div class="mb-5"></div>
              @endif

              {{-- CTA Bottom --}}
              <div class="flex items-center justify-between pt-4 border-t border-slate-100">
                <div class="flex items-center gap-1.5 text-xs font-bold uppercase tracking-wider text-[var(--edu-primary)]">
                  <span>
                    @if($m->video_url && $m->pdf_file)
                      Buka Video & Buku
                    @elseif($m->video_url)
                      Tonton Video & Materi
                    @elseif($m->pdf_file)
                      Baca Buku & Materi
                    @else
                      Buka Modul Pembelajaran
                    @endif
                  </span>
                </div>
                <div class="w-7 h-7 rounded-lg flex items-center justify-center group-hover:translate-x-1 transition-transform bg-[var(--edu-light)] text-[var(--edu-primary)]">
                  <svg xmlns="http://www.w3.org/2000/svg" width="14" height="14" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24"><polyline points="9 18 15 12 9 6"/></svg>
                </div>
              </div>

            </a>
          @endforeach
        </div>
      </div>
    @endforeach

  @endif

</div>
@endsection
