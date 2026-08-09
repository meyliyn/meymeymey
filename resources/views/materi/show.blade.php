@extends('layouts.app')
@section('page-title', $materi->judul . ' — Modul Kimia')

@section('content')
<div class="space-y-6">

  {{-- Top Navigation & Actions --}}
  <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-3">
    <div class="flex items-center gap-2 text-sm text-slate-500 font-medium">
      <a href="{{ route('materi.index') }}" class="hover:text-[var(--edu-primary)] transition-colors flex items-center gap-1">
        <svg xmlns="http://www.w3.org/2000/svg" width="14" height="14" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><polyline points="15 18 9 12 15 6"/></svg>
        Semua Materi
      </a>
      <span>/</span>
      <span class="inline-flex items-center px-2 py-0.5 rounded-md text-[10px] font-bold bg-slate-100 text-slate-700">{{ $materi->kelas_display }}</span>
      <span>/</span>
      <span class="truncate max-w-[200px] sm:max-w-xs text-slate-700">{{ $materi->judul }}</span>
    </div>

    @if(auth()->check() && auth()->user()->isGuru())
      <div class="flex items-center gap-2">
        @if(!$materi->is_published)
          <span class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full text-xs font-bold bg-amber-100 text-amber-700">⚠️ Draft</span>
        @endif
        <a href="{{ route('guru.materi.edit', $materi) }}" class="btn-primary text-xs px-3.5 py-1.5 flex items-center gap-1.5">
          <svg xmlns="http://www.w3.org/2000/svg" width="14" height="14" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path d="M12 20h9"/><path d="M16.5 3.5a2.121 2.121 0 0 1 3 3L7 19l-4 1 1-4L16.5 3.5z"/></svg>
          Edit Materi Ini
        </a>
      </div>
    @endif
  </div>

  {{-- Hero Header Banner --}}
  <div class="pro-card p-7 sm:p-8 relative overflow-hidden bg-gradient-to-r from-purple-50 to-indigo-50 border-none shadow-sm">
    <div class="absolute -top-24 -right-24 w-64 h-64 bg-gradient-to-br from-purple-300 to-indigo-300 rounded-full opacity-20 blur-3xl"></div>
    <div class="relative z-10 flex flex-col md:flex-row md:items-center gap-6">
      <div class="w-16 h-16 sm:w-20 sm:h-20 rounded-2xl flex items-center justify-center text-3xl sm:text-4xl flex-shrink-0 bg-white shadow-sm border border-indigo-100 text-indigo-600">
        {{ $materi->icon ?? '📖' }}
      </div>
      <div class="flex-1">
        <div class="flex flex-wrap items-center gap-2 mb-2">
          <span class="inline-flex items-center px-2 py-0.5 rounded-md text-[10px] font-bold bg-indigo-100 text-indigo-700">{{ $materi->kelas_display }}</span>
          @php $videoList = $materi->video_list; @endphp
          @if(!empty($videoList))
            <span class="inline-flex items-center gap-1 px-2 py-0.5 rounded-md text-[10px] font-bold bg-teal-100 text-teal-700">🎬 {{ count($videoList) }} Video Pembelajaran</span>
          @endif
          @if($materi->pdf_file)
            <span class="inline-flex items-center gap-1 px-2 py-0.5 rounded-md text-[10px] font-bold bg-purple-100 text-purple-700">📄 Buku Digital (PDF)</span>
          @endif
          @if($materi->simulasi_key)
            <span class="inline-flex items-center gap-1 px-2 py-0.5 rounded-md text-[10px] font-bold bg-teal-100 text-teal-700">⚡ Lab Virtual</span>
          @endif
        </div>
        <h1 class="text-2xl sm:text-3xl font-extrabold tracking-tight text-slate-900 mb-2 font-heading">{{ $materi->judul }}</h1>
        @if($materi->deskripsi)
          <p class="text-sm leading-relaxed max-w-3xl text-slate-600 font-medium">{{ $materi->deskripsi }}</p>
        @endif
        <div class="mt-3 text-xs text-slate-500 flex items-center gap-2">
          <span>👨‍🏫 Pengampu: <strong class="text-slate-800">{{ $materi->guru ? $materi->guru->nama : 'Guru Kimia ChemEdu' }}</strong></span>
          <span>•</span>
          <span>Diperbarui: {{ $materi->updated_at->translatedFormat('d F Y') }}</span>
        </div>
      </div>
    </div>
  </div>

  @php
    // Determine default active tab
    $hasVideos = !empty($videoList);
    $hasPdf = !empty($materi->pdf_file);
    if ($hasVideos) {
      $defaultTab = 'tab-video';
    } elseif ($hasPdf) {
      $defaultTab = 'tab-book';
    } else {
      $defaultTab = 'tab-sections';
    }
  @endphp

  {{-- View Mode Selector Tabs --}}
  <div class="flex flex-wrap items-center gap-2 p-2 rounded-2xl bg-white border border-slate-200 shadow-sm">
    
    @if($hasVideos)
      <button type="button" onclick="switchTab('tab-video')" id="btn-tab-video"
              class="tab-btn px-4 py-2.5 rounded-xl text-xs font-bold transition-all flex items-center gap-2 {{ $defaultTab === 'tab-video' ? 'bg-indigo-50 text-indigo-700 shadow-sm' : 'bg-transparent text-slate-500 hover:bg-slate-50' }}">
        <span>🎬</span>
        <span>Video Pembelajaran ({{ count($videoList) }})</span>
      </button>
    @endif

    <button type="button" onclick="switchTab('tab-book')" id="btn-tab-book"
            class="tab-btn px-4 py-2.5 rounded-xl text-xs font-bold transition-all flex items-center gap-2 {{ $defaultTab === 'tab-book' ? 'bg-indigo-50 text-indigo-700 shadow-sm' : 'bg-transparent text-slate-500 hover:bg-slate-50' }}">
      <span>📖</span>
      <span>Buku Digital (PDF)</span>
      @if($hasPdf)
        <span class="w-2 h-2 rounded-full bg-teal-500"></span>
      @endif
    </button>

    <button type="button" onclick="switchTab('tab-sections')" id="btn-tab-sections"
            class="tab-btn px-4 py-2.5 rounded-xl text-xs font-bold transition-all flex items-center gap-2 {{ $defaultTab === 'tab-sections' ? 'bg-indigo-50 text-indigo-700 shadow-sm' : 'bg-transparent text-slate-500 hover:bg-slate-50' }}">
      <span>📑</span>
      <span>Rangkuman Bab</span>
    </button>

    @if($materi->simulasi_key)
      <a href="{{ route('simulasi.index') }}"
         class="px-4 py-2.5 rounded-xl text-xs font-bold transition-all flex items-center gap-2 ml-auto bg-teal-50 text-teal-700 hover:bg-teal-100">
        <span>⚡</span>
        <span>Buka Lab Virtual</span>
      </a>
    @endif
  </div>

  {{-- ══════════════════════════════════════════════════════════ --}}
  {{-- TAB 1: MULTI-VIDEO PEMBELAJARAN INTERAKTIF --}}
  {{-- ══════════════════════════════════════════════════════════ --}}
  @if($hasVideos)
    <div id="tab-video" class="tab-content space-y-6 {{ $defaultTab === 'tab-video' ? '' : 'hidden' }}">
      <div class="pro-card p-6 sm:p-7 space-y-6 bg-white">
        
        {{-- Video Top Bar --}}
        <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-3 pb-4 border-b border-slate-100">
          <div class="flex items-center gap-3">
            <div class="w-10 h-10 rounded-xl flex items-center justify-center bg-rose-50 text-rose-500 text-xl flex-shrink-0">
              🎬
            </div>
            <div>
              <h3 class="font-bold text-base text-slate-900 flex items-center gap-2">
                Video Pembelajaran Interaktif Pilihan
                <span class="inline-flex items-center px-2 py-0.5 rounded-md text-[10px] font-bold bg-teal-100 text-teal-700">{{ count($videoList) }} Video Tersedia</span>
              </h3>
              <p class="text-xs text-slate-500">Pilih video dari playlist di bawah untuk menonton materi konsep dan pembahasan soal</p>
            </div>
          </div>
          <span class="inline-flex items-center px-3 py-1 rounded-full text-xs font-bold bg-indigo-50 text-indigo-600 self-start sm:self-auto">
            👨‍🏫 {{ $materi->guru ? $materi->guru->nama : 'Guru Kimia' }}
          </span>
        </div>

        {{-- Cinema Player Area --}}
        <div class="grid lg:grid-cols-3 gap-6">
          {{-- Main Video Player Frame (2 cols) --}}
          <div class="lg:col-span-2 space-y-3">
            <div class="relative w-full rounded-2xl overflow-hidden shadow-lg bg-black border border-slate-200" style="padding-bottom:56.25%; height:0; z-index:10;">
              
              {{-- YouTube / Iframe Player --}}
              <iframe id="main-video-iframe"
                      src="{{ empty($videoList[0]['is_native_video']) ? $videoList[0]['embed_url'] : '' }}"
                      frameborder="0"
                      allowfullscreen
                      allow="accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture"
                      class="absolute top-0 left-0 w-full h-full pointer-events-auto {{ !empty($videoList[0]['is_native_video']) ? 'hidden' : '' }}"
                      style="z-index:20;"></iframe>
                      
              {{-- HTML5 Video Player for MP4 (Supports timeskip/minutes) --}}
              <video id="main-video-element"
                     controls
                     controlsList="nodownload"
                     class="absolute top-0 left-0 w-full h-full pointer-events-auto {{ empty($videoList[0]['is_native_video']) ? 'hidden' : '' }}"
                     style="z-index:20;"
                     src="{{ !empty($videoList[0]['is_native_video']) ? $videoList[0]['embed_url'] : '' }}">
              </video>
            </div>

            {{-- Currently Playing Label & Quick Controls --}}
            <div class="p-4 rounded-xl flex items-center justify-between bg-slate-50 border border-slate-200">
              <div class="flex items-center gap-3 overflow-hidden">
                <span class="w-2.5 h-2.5 rounded-full bg-[var(--edu-primary)] animate-pulse flex-shrink-0"></span>
                <div class="truncate">
                  <div class="text-[11px] font-semibold text-slate-500 uppercase tracking-wider">Sedang Diputar:</div>
                  <div id="playing-video-title" class="text-xs font-bold text-slate-900 truncate">{{ $videoList[0]['judul'] }}</div>
                </div>
              </div>
              <div class="flex items-center gap-2 flex-shrink-0">
                <button type="button" onclick="navigateVideo(-1)" id="btn-prev-video"
                        class="btn-ghost text-xs px-2.5 py-1.5 flex items-center gap-1" title="Video Sebelumnya">
                  ⏮️ Prev
                </button>
                <button type="button" onclick="navigateVideo(1)" id="btn-next-video"
                        class="btn-primary text-xs px-3 py-1.5 flex items-center gap-1" title="Video Selanjutnya">
                  Next ⏭️
                </button>
              </div>
            </div>
          </div>

          {{-- Playlist Selector (1 col) --}}
          <div class="space-y-3">
            <div class="flex items-center justify-between pb-2 border-b border-slate-100">
              <h4 class="text-xs font-bold text-indigo-600 uppercase tracking-wider flex items-center gap-1.5">
                <span>📑</span> Playlist Materi ({{ count($videoList) }})
              </h4>
              <span class="text-[10px] text-slate-400">Klik untuk memutar</span>
            </div>

            <div class="space-y-2.5 max-h-[420px] overflow-y-auto pr-1">
              @foreach($videoList as $idx => $v)
                <div onclick="selectVideo({{ $idx }})"
                     id="playlist-item-{{ $idx }}"
                     class="playlist-item p-3 rounded-xl transition-all cursor-pointer flex gap-3 items-center {{ $idx === 0 ? 'bg-indigo-50 border border-indigo-200 shadow-sm' : 'bg-white border border-slate-100 hover:bg-slate-50' }}">
                  
                  {{-- Thumbnail / Number Badge --}}
                  <div class="relative w-16 h-11 rounded-lg overflow-hidden flex-shrink-0 bg-slate-200 flex items-center justify-center border border-slate-200">
                    <img src="{{ $v['thumbnail'] }}" alt="thumb" class="w-full h-full object-cover">
                    <div class="absolute inset-0 flex items-center justify-center bg-black/30 text-white text-xs font-bold">
                      ▶
                    </div>
                  </div>

                  {{-- Video Info --}}
                  <div class="flex-1 min-w-0">
                    <div class="text-[10px] font-bold uppercase tracking-wider text-[var(--edu-primary)] flex items-center gap-1">
                      <span>Video #{{ $idx + 1 }}</span>
                      @if($idx === 0)
                        <span class="text-[9px] px-1.5 rounded bg-[var(--edu-light)] text-[var(--edu-primary)]">Utama</span>
                      @endif
                    </div>
                    <div class="text-xs font-bold text-slate-800 truncate mt-0.5" title="{{ $v['judul'] }}">
                      {{ $v['judul'] }}
                    </div>
                  </div>
                </div>
              @endforeach
            </div>
          </div>
        </div>

        {{-- Video Guide & Study Notes --}}
        <div class="grid md:grid-cols-2 gap-4 pt-2">
          <div class="p-4 rounded-xl space-y-2 bg-indigo-50 border border-indigo-100">
            <h4 class="text-xs font-bold text-indigo-700 uppercase tracking-wider flex items-center gap-1.5">
              <span>💡</span> Tips Belajar Lewat Video:
            </h4>
            <p class="text-xs text-indigo-800 leading-relaxed font-medium">
              Anda dapat berpindah antar video konsep maupun pembahasan soal menggunakan playlist di samping. Catat istilah penting atau buka tab <strong>Buku Digital (PDF)</strong> untuk membaca berkas modul.
            </p>
          </div>

          <div class="p-4 rounded-xl space-y-2 bg-teal-50 border border-teal-100">
            <h4 class="text-xs font-bold text-teal-700 uppercase tracking-wider flex items-center gap-1.5">
              <span>🧪</span> Langkah Uji Pemahaman:
            </h4>
            <p class="text-xs text-teal-800 leading-relaxed font-medium">
              Setelah selesai menonton materi video, ujilah pemahaman Anda di <strong>Quiz Interaktif</strong> atau eksplorasi reaksi kimia di <strong>Laboratorium Virtual</strong>.
            </p>
          </div>
        </div>

      </div>
    </div>
  @endif

  {{-- ══════════════════════════════════════════════════════════ --}}
  {{-- TAB 2: BUKU DIGITAL INTERAKTIF (FILE PDF ASLI GURU)     --}}
  {{-- ══════════════════════════════════════════════════════════ --}}
  <div id="tab-book" class="tab-content space-y-4 {{ $defaultTab === 'tab-book' ? '' : 'hidden' }}">
    <div class="pro-card p-4 sm:p-7 space-y-5 bg-white" id="pdf-book-wrapper">
      
      {{-- Book Top Bar Controls --}}
      <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-3 pb-4 border-b border-slate-100">
        <div class="flex items-center gap-3">
          <div class="w-10 h-10 rounded-xl flex items-center justify-center bg-indigo-50 text-indigo-500 text-xl flex-shrink-0">
            📖
          </div>
          <div>
            <h3 class="font-bold text-sm sm:text-base text-slate-900 flex items-center gap-2">
              Buku Digital (PDF)
              @if($materi->pdf_file)
                <span class="inline-flex items-center px-2 py-0.5 rounded-md text-[10px] font-bold bg-indigo-100 text-indigo-700">Dokumen PDF Siap Baca</span>
              @else
                <span class="inline-flex items-center px-2 py-0.5 rounded-md text-[10px] font-bold bg-amber-100 text-amber-700">Belum Ada Berkas PDF</span>
              @endif
            </h3>
            <p class="text-xs text-slate-500">
              @if($materi->pdf_file)
                Berkas PDF materi resmi yang diunggah oleh guru pengampu
              @else
                Guru belum mengunggah file PDF buku digital untuk materi ini
              @endif
            </p>
          </div>
        </div>

        {{-- Action Buttons --}}
        @if($materi->pdf_file)
          <div class="flex items-center gap-2 flex-wrap">
            <a href="{{ $materi->pdf_url }}" target="_blank"
               class="btn-ghost text-xs px-3.5 py-2 flex items-center gap-1.5" title="Buka PDF di tab peramban baru">
              <svg xmlns="http://www.w3.org/2000/svg" width="13" height="13" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path d="M18 13v6a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2V8a2 2 0 0 1 2-2h6"/><polyline points="15 3 21 3 21 9"/><line x1="10" y1="14" x2="21" y2="3"/></svg>
              <span>Buka di Tab Baru ↗</span>
            </a>

            <a href="{{ $materi->pdf_url }}" download
               class="btn-ghost text-xs px-3.5 py-2 flex items-center gap-1.5">
              <svg xmlns="http://www.w3.org/2000/svg" width="13" height="13" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path d="M21 15v4a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2v-4"/><polyline points="7 10 12 15 17 10"/><line x1="12" y1="15" x2="12" y2="3"/></svg>
              <span>Unduh PDF</span>
            </a>

            <button type="button" onclick="togglePdfFullscreen()"
                    class="btn-primary text-xs px-3.5 py-2 flex items-center gap-1.5">
              <svg xmlns="http://www.w3.org/2000/svg" width="13" height="13" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path d="M8 3H5a2 2 0 0 0-2 2v3m18 0V5a2 2 0 0 0-2-2h-3m0 18h3a2 2 0 0 0 2-2v-3M3 16v3a2 2 0 0 0 2 2h3"/></svg>
              <span>Layar Penuh</span>
            </button>
          </div>
        @endif
      </div>

      {{-- PDF READER VIEWER --}}
      @if($materi->pdf_file)
        <div class="space-y-3">
          <div class="relative w-full rounded-2xl overflow-hidden shadow-sm border border-slate-300"
               style="height: 800px; background: #e2e8f0;">
            <iframe id="pdf-viewer-frame"
                    src="{{ $materi->pdf_url }}#toolbar=1&navpanes=1&scrollbar=1&view=FitH"
                    type="application/pdf"
                    class="w-full h-full border-0">
            </iframe>
          </div>
          <div class="flex items-center justify-between text-xs text-slate-500 px-1 font-medium">
            <span class="flex items-center gap-1.5">
              <span class="w-2 h-2 rounded-full bg-teal-500"></span>
              <span>Dokumen: <strong class="text-slate-800">{{ basename($materi->pdf_file) }}</strong></span>
            </span>
            <span>Gunakan toolbar PDF untuk navigasi halaman, zoom, dan pencarian.</span>
          </div>
        </div>
      @else
        {{-- EMPTY STATE: NO PDF FILE UPLOADED --}}
        <div class="p-10 sm:p-14 text-center rounded-2xl space-y-4 bg-slate-50 border border-dashed border-slate-300">
          <div class="w-16 h-16 rounded-2xl mx-auto flex items-center justify-center text-3xl bg-indigo-50 text-indigo-500 border border-indigo-100">
            📄
          </div>
          <div class="space-y-1 max-w-md mx-auto">
            <h4 class="text-base font-bold text-slate-900">Belum Ada Berkas PDF Buku Digital</h4>
            <p class="text-xs text-slate-500 leading-relaxed font-medium">
              Guru pengampu belum mengunggah file PDF untuk materi <strong>{{ $materi->judul }}</strong>. Anda dapat mempelajari materi ini lewat tab <strong>Rangkuman & Poin Bab</strong> atau <strong>Video Pembelajaran</strong>.
            </p>
          </div>

          @if(auth()->check() && auth()->user()->isGuru())
            <div class="pt-2">
              <a href="{{ route('guru.materi.edit', $materi) }}" class="btn-primary text-xs px-4 py-2 inline-flex items-center gap-1.5">
                <svg xmlns="http://www.w3.org/2000/svg" width="13" height="13" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path d="M21 15v4a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2v-4"/><polyline points="17 8 12 3 7 8"/><line x1="12" y1="3" x2="12" y2="15"/></svg>
                Unggah Berkas PDF Sekarang
              </a>
            </div>
          @endif
        </div>
      @endif

    </div>
  </div>

  {{-- ══════════════════════════════════════════════════════════ --}}
  {{-- TAB 3: RANGKUMAN & POIN BAB                               --}}
  {{-- ══════════════════════════════════════════════════════════ --}}
  <div id="tab-sections" class="tab-content space-y-6 {{ $defaultTab === 'tab-sections' ? '' : 'hidden' }}">
    
    {{-- Sub-Topik Overview Pills --}}
    @if(!empty($materi->sub) && is_array($materi->sub))
      <div class="pro-card p-5 bg-white">
        <h3 class="text-xs font-bold uppercase tracking-wider mb-3 flex items-center gap-2 text-slate-500">
          <span class="w-2 h-2 rounded-full bg-[var(--edu-primary)] inline-block"></span>
          Topik yang Dipelajari Dalam Modul Ini:
        </h3>
        <div class="flex flex-wrap gap-2">
          @foreach($materi->sub as $subItem)
            <span class="px-3 py-1.5 rounded-xl text-xs font-bold flex items-center gap-1.5 bg-indigo-50 border border-indigo-100 text-indigo-700">
              📌 {{ $subItem }}
            </span>
          @endforeach
        </div>
      </div>
    @endif

    {{-- Konten Pembahasan Sections --}}
    @if(!empty($materi->sections) && is_array($materi->sections))
      <div class="space-y-6">
        @foreach($materi->sections as $index => $sec)
          <div class="pro-card p-6 sm:p-7 space-y-4 bg-white">
            <div class="flex items-center gap-3 pb-3 border-b border-slate-100">
              <div class="w-10 h-10 rounded-xl flex items-center justify-center text-xl flex-shrink-0 bg-indigo-50 border border-indigo-100">
                {{ $sec['icon'] ?? '📖' }}
              </div>
              <h3 class="text-lg font-bold text-slate-900 font-heading">{{ $sec['judul'] }}</h3>
            </div>

            <div class="prose max-w-none text-sm leading-relaxed text-slate-700">
              {!! \App\Models\Materi::formatSectionContent($sec['isi']) !!}
            </div>
          </div>
        @endforeach
      </div>
    @else
      <div class="pro-card p-10 text-center bg-white">
        <p class="text-sm font-semibold text-slate-500">
          Konten ringkasan materi sedang dilengkapi oleh guru.
        </p>
      </div>
    @endif

  </div>

  {{-- Interactive Media Feature Widget --}}
  @if($materi->simulasi_key)
    @php
      $simInfo = \App\Http\Controllers\SimulasiController::simulationRegistry()[$materi->simulasi_key] ?? null;
    @endphp
    <div class="pro-card p-6 space-y-4 bg-white">
      <div class="flex items-center justify-between">
        <h3 class="text-base font-bold flex items-center gap-2 text-slate-900">
          <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" class="text-[var(--edu-primary)]"><polygon points="13 2 3 14 12 14 11 22 21 10 12 10 13 2"/></svg>
          Media Simulasi Interaktif Terintegrasi
        </h3>
        <a href="{{ route('simulasi.index') }}" class="btn-ghost text-xs px-3 py-1">
          Semua Lab →
        </a>
      </div>

      <div class="p-6 rounded-2xl flex flex-col sm:flex-row sm:items-center justify-between gap-4 bg-gradient-to-r from-teal-50 to-indigo-50 border border-teal-100">
        <div class="flex items-center gap-4">
          <div class="w-12 h-12 rounded-xl flex items-center justify-center text-2xl flex-shrink-0 bg-white border border-teal-200 text-teal-600 shadow-sm">
            {{ $simInfo ? $simInfo['icon'] : '⚡' }}
          </div>
          <div>
            <h4 class="font-bold text-sm text-slate-900">
              {{ $simInfo ? $simInfo['nama'] : 'Simulasi Interaktif' }}
            </h4>
            <p class="text-xs mt-0.5 text-slate-600 font-medium">
              {{ $simInfo ? $simInfo['deskripsi'] : 'Eksplorasi modul '.$materi->judul.' menggunakan simulator virtual interaktif ChemEdu.' }}
            </p>
            <div class="flex items-center gap-2 mt-2">
              <span class="text-[10px] font-bold px-2 py-0.5 rounded-full bg-teal-100 text-teal-700 border border-teal-200">
                ✅ Tersedia untuk Materi Ini
              </span>
              <span class="text-[10px] text-slate-500 font-medium">
                Didukung oleh PhET Interactive Simulations (Colorado)
              </span>
            </div>
          </div>
        </div>
        <a href="{{ route('simulasi.show', $materi->simulasi_key) }}"
           class="btn-primary flex-shrink-0 text-xs px-4 py-2.5 flex items-center gap-2">
          🚀 Buka Simulasi Ini
          <svg xmlns="http://www.w3.org/2000/svg" width="14" height="14" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><polyline points="9 18 15 12 9 6"/></svg>
        </a>
      </div>
    </div>
  @endif

  {{-- Bottom Navigation --}}
  <div class="pro-card p-6 flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4 bg-white">
    <a href="{{ route('materi.index') }}" class="btn-ghost flex items-center gap-2">
      <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><polyline points="15 18 9 12 15 6"/></svg>
      Kembali ke Daftar Materi
    </a>
    <a href="{{ route('quiz.index') }}" class="btn-primary flex items-center gap-2">
      Uji Pemahaman di Quiz Interaktif
      <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><polyline points="9 18 15 12 9 6"/></svg>
    </a>
  </div>

</div>

@push('styles')
<style>
/* Video Playlist Item Active */
.active-video-item {
  box-shadow: 0 0 15px rgba(147, 59, 163, 0.15);
}
</style>
@endpush

@push('scripts')
<script>
// ── Video Playlist Data & Selector ──
const videoData = @json($videoList ?? []);
let currentVideoIndex = 0;

function selectVideo(index) {
  if (!videoData || !videoData[index]) return;
  currentVideoIndex = index;
  const vid = videoData[index];

  const iframe = document.getElementById('main-video-iframe');
  const videoEl = document.getElementById('main-video-element');
  const titleEl = document.getElementById('playing-video-title');

  if (vid.is_native_video) {
    if (iframe) { iframe.src = ''; iframe.classList.add('hidden'); }
    if (videoEl) { videoEl.src = vid.embed_url; videoEl.classList.remove('hidden'); videoEl.play(); }
  } else {
    if (videoEl) { videoEl.pause(); videoEl.src = ''; videoEl.classList.add('hidden'); }
    if (iframe) { iframe.src = vid.embed_url; iframe.classList.remove('hidden'); }
  }

  if (titleEl) titleEl.innerText = vid.judul;

  // Highlight active playlist item
  document.querySelectorAll('.playlist-item').forEach((el, idx) => {
    if (idx === index) {
      el.className = 'playlist-item p-3 rounded-xl transition-all cursor-pointer flex gap-3 items-center bg-indigo-50 border border-indigo-200 shadow-sm active-video-item';
    } else {
      el.className = 'playlist-item p-3 rounded-xl transition-all cursor-pointer flex gap-3 items-center bg-white border border-slate-100 hover:bg-slate-50';
    }
  });
}

function navigateVideo(direction) {
  if (!videoData || videoData.length === 0) return;
  let newIdx = currentVideoIndex + direction;
  if (newIdx < 0) newIdx = videoData.length - 1;
  if (newIdx >= videoData.length) newIdx = 0;
  selectVideo(newIdx);
}

// ── Tab Switching ──
function switchTab(tabId) {
  document.querySelectorAll('.tab-content').forEach(el => el.classList.add('hidden'));
  document.querySelectorAll('.tab-btn').forEach(btn => {
    btn.className = 'tab-btn px-4 py-2.5 rounded-xl text-xs font-bold transition-all flex items-center gap-2 bg-transparent text-slate-500 hover:bg-slate-50';
  });

  const targetTab = document.getElementById(tabId);
  const targetBtn = document.getElementById('btn-' + tabId);

  if (targetTab) targetTab.classList.remove('hidden');
  if (targetBtn) {
    targetBtn.className = 'tab-btn px-4 py-2.5 rounded-xl text-xs font-bold transition-all flex items-center gap-2 bg-indigo-50 text-indigo-700 shadow-sm';
  }
}

// ── PDF Fullscreen Toggle ──
function togglePdfFullscreen() {
  const container = document.getElementById('pdf-book-wrapper');
  if (!container) return;

  if (!document.fullscreenElement) {
    container.requestFullscreen().catch(err => {
      alert(`Gagal mengaktifkan mode layar penuh: ${err.message}`);
    });
  } else {
    document.exitFullscreen();
  }
}
</script>
@endpush
@endsection
