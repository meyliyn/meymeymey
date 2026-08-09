@extends('layouts.app')
@section('page-title', 'Edit Materi: ' . $materi->judul)

@section('content')
<div class="max-w-4xl mx-auto space-y-6">

  {{-- Breadcrumb --}}
  <div class="flex items-center gap-2 text-sm text-slate-500 font-medium">
    <a href="{{ route('guru.materi.index') }}" class="hover:text-indigo-600 transition-colors flex items-center gap-1">
      <svg xmlns="http://www.w3.org/2000/svg" width="14" height="14" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><polyline points="15 18 9 12 15 6"/></svg>
      Kelola Materi
    </a>
    <span>/</span>
    <a href="{{ route('materi.show', $materi->slug) }}" class="hover:text-indigo-600 transition-colors truncate max-w-[200px] font-bold text-slate-700">
      {{ $materi->judul }}
    </a>
    <span>/</span>
    <span class="text-slate-800 font-bold">Edit</span>
  </div>

  {{-- Form Header --}}
  <div class="pro-card p-6 bg-white border border-slate-200 shadow-sm flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
    <div>
      <h2 class="text-xl font-bold text-slate-900 mb-1 font-heading">Perbarui Materi Kimia</h2>
      <p class="text-sm text-slate-500 font-medium">Edit informasi, berkas PDF Buku Digital, multi-link video interaktif, dan penjelasan materi.</p>
    </div>
    <a href="{{ route('materi.show', $materi->slug) }}" target="_blank" class="btn-ghost bg-indigo-50 text-indigo-700 hover:bg-indigo-100 border border-indigo-200 text-xs px-3.5 py-2 flex items-center gap-1.5 self-start sm:self-auto transition-colors">
      <svg xmlns="http://www.w3.org/2000/svg" width="14" height="14" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path d="M18 13v6a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2V8a2 2 0 0 1 2-2h6"/><polyline points="15 3 21 3 21 9"/><line x1="10" y1="14" x2="21" y2="3"/></svg>
      Lihat Halaman Siswa ↗
    </a>
  </div>

  @if($errors->any())
    <div class="p-4 rounded-xl text-sm bg-red-50 border border-red-200 text-red-600 shadow-sm">
      <div class="font-bold mb-1">⚠️ Terjadi Kesalahan:</div>
      <ul class="list-disc pl-5 space-y-1 text-xs">
        @foreach($errors->all() as $err)
          <li>{{ $err }}</li>
        @endforeach
      </ul>
    </div>
  @endif

  <form method="POST" action="{{ route('guru.materi.update', $materi) }}" id="materi-form" enctype="multipart/form-data" class="space-y-6">
    @csrf
    @method('PUT')

    {{-- 1. Informasi Utama --}}
    <div class="pro-card p-6 space-y-5 bg-white border border-slate-200 shadow-sm">
      <h3 class="font-bold text-base flex items-center gap-2 text-slate-800">
        <span class="w-7 h-7 rounded-lg flex items-center justify-center text-xs font-bold bg-indigo-100 text-indigo-700">1</span>
        Informasi Materi
      </h3>

      <div class="grid md:grid-cols-3 gap-4">
        {{-- Judul --}}
        <div class="md:col-span-2">
          <label class="block text-xs font-bold uppercase tracking-wider mb-2 text-slate-500">Judul Materi *</label>
          <input type="text" name="judul" value="{{ old('judul', $materi->judul) }}" required
                 class="w-full px-4 py-3 rounded-xl text-sm outline-none transition-all bg-slate-50 border border-slate-200 text-slate-900 focus:bg-white focus:border-indigo-400 focus:ring-2 focus:ring-indigo-100">
        </div>

        {{-- Kelas --}}
        <div>
          <label class="block text-xs font-bold uppercase tracking-wider mb-2 text-slate-500">Tingkat Kelas *</label>
          <select name="kelas" required
                  class="w-full px-4 py-3 rounded-xl text-sm outline-none transition-all bg-slate-50 border border-slate-200 text-slate-900 focus:bg-white focus:border-indigo-400 focus:ring-2 focus:ring-indigo-100 appearance-none">
            <option value="10" {{ old('kelas', $materi->kelas) == '10' ? 'selected' : '' }}>Kelas X (10)</option>
            <option value="11" {{ old('kelas', $materi->kelas) == '11' ? 'selected' : '' }}>Kelas XI (11)</option>
            <option value="12" {{ old('kelas', $materi->kelas) == '12' ? 'selected' : '' }}>Kelas XII (12)</option>
          </select>
        </div>
      </div>

      <div class="grid md:grid-cols-3 gap-4">
        {{-- Icon --}}
        <div>
          <label class="block text-xs font-bold uppercase tracking-wider mb-2 text-slate-500">Icon / Emoji</label>
          <input type="text" name="icon" value="{{ old('icon', $materi->icon) }}" placeholder="🧪 atau ⚛️"
                 class="w-full px-4 py-3 rounded-xl text-sm outline-none bg-slate-50 border border-slate-200 text-slate-900 focus:bg-white focus:border-indigo-400 focus:ring-2 focus:ring-indigo-100 transition-all">
        </div>

        {{-- Simulasi Key --}}
        <div class="md:col-span-2">
          <label class="block text-xs font-bold uppercase tracking-wider mb-2 text-slate-500">Simulasi Interaktif Terkait</label>
          <select name="simulasi_key"
                  class="w-full px-4 py-3 rounded-xl text-sm outline-none bg-slate-50 border border-slate-200 text-slate-900 focus:bg-white focus:border-indigo-400 focus:ring-2 focus:ring-indigo-100 appearance-none transition-all">
            <option value="">-- Tanpa Simulasi --</option>
            <option value="ph-simulator" {{ old('simulasi_key', $materi->simulasi_key) == 'ph-simulator' ? 'selected' : '' }}>🧪 Simulasi pH Asam Basa</option>
            <option value="periodic-table" {{ old('simulasi_key', $materi->simulasi_key) == 'periodic-table' ? 'selected' : '' }}>📊 Tabel Periodik 118 Unsur</option>
            <option value="atom-visualizer" {{ old('simulasi_key', $materi->simulasi_key) == 'atom-visualizer' ? 'selected' : '' }}>⚛️ Visualizer Model & Struktur Atom</option>
            <option value="bonding-builder" {{ old('simulasi_key', $materi->simulasi_key) == 'bonding-builder' ? 'selected' : '' }}>🔗 Ikatan Kimia (Ionik & Kovalen)</option>
            <option value="stoichiometry-calc" {{ old('simulasi_key', $materi->simulasi_key) == 'stoichiometry-calc' ? 'selected' : '' }}>🧮 Kalkulator Stoikiometri & Mol</option>
            <option value="equation-balancer" {{ old('simulasi_key', $materi->simulasi_key) == 'equation-balancer' ? 'selected' : '' }}>🔥 Penyetara Reaksi Kimia</option>
            <option value="kinetics-sim" {{ old('simulasi_key', $materi->simulasi_key) == 'kinetics-sim' ? 'selected' : '' }}>⚡ Termokimia & Laju Reaksi</option>
            <option value="galvanic-cell" {{ old('simulasi_key', $materi->simulasi_key) == 'galvanic-cell' ? 'selected' : '' }}>🔋 Sel Volta & Elektrokimia</option>
          </select>
        </div>
      </div>

      {{-- Deskripsi Ringkas --}}
      <div>
        <label class="block text-xs font-bold uppercase tracking-wider mb-2 text-slate-500">Deskripsi / Ringkasan Singkat</label>
        <textarea name="deskripsi" rows="2"
                  class="w-full px-4 py-3 rounded-xl text-sm outline-none bg-slate-50 border border-slate-200 text-slate-900 focus:bg-white focus:border-indigo-400 focus:ring-2 focus:ring-indigo-100 transition-all">{{ old('deskripsi', $materi->deskripsi) }}</textarea>
      </div>

      {{-- Sub-Materi List --}}
      @php
        $subText = old('sub_text', is_array($materi->sub) ? implode("\n", $materi->sub) : '');
      @endphp
      <div>
        <label class="block text-xs font-bold uppercase tracking-wider mb-2 text-slate-500">
          Daftar Poin Sub-Materi (1 poin per baris)
        </label>
        <textarea name="sub_text" rows="3" placeholder="Teori Asam Basa Arrhenius&#10;Konsep pH dan pOH&#10;Indikator Asam Basa Universal"
                  class="w-full px-4 py-3 rounded-xl text-sm outline-none font-mono text-xs bg-slate-50 border border-slate-200 text-slate-900 focus:bg-white focus:border-indigo-400 focus:ring-2 focus:ring-indigo-100 transition-all">{{ $subText }}</textarea>
      </div>
    </div>

    {{-- 2. Media Interaktif: PDF Buku & Multi-Video --}}
    <div class="pro-card p-6 space-y-6 bg-white border border-slate-200 shadow-sm">
      <h3 class="font-bold text-base flex items-center gap-2 text-slate-800">
        <span class="w-7 h-7 rounded-lg flex items-center justify-center text-xs font-bold bg-amber-100 text-amber-700">2</span>
        Media Pembelajaran: Buku Digital & Multi-Video Interaktif
      </h3>

      {{-- PDF Upload Box --}}
      <div class="p-5 rounded-2xl space-y-3 bg-slate-50 border border-slate-200">
        <label class="block text-xs font-bold uppercase tracking-wider text-indigo-600">
          📄 Berkas PDF Buku Digital
        </label>
        <p class="text-xs text-slate-500 font-medium">
          Siswa dapat langsung membaca berkas PDF modul ini pada tab <strong>Buku Digital Interaktif</strong> dengan fitur zoom dan layar penuh.
        </p>

        @if($materi->pdf_file)
          <div class="flex items-center justify-between p-3.5 rounded-xl bg-indigo-50 border border-indigo-200 shadow-sm">
            <div class="flex items-center gap-3 overflow-hidden">
              <span class="text-2xl">📄</span>
              <div class="truncate">
                <div class="text-xs font-bold text-indigo-900 truncate">{{ basename($materi->pdf_file) }}</div>
                <div class="text-[11px] text-teal-600 font-medium">✓ Berkas PDF saat ini aktif & dapat dibaca siswa</div>
              </div>
            </div>
            <div class="flex items-center gap-2 flex-shrink-0">
              <a href="{{ $materi->pdf_url }}" target="_blank" class="btn-ghost text-xs px-2.5 py-1 bg-white border border-slate-200 text-slate-700 hover:bg-slate-50">
                Lihat ↗
              </a>
              <label class="flex items-center gap-1.5 text-xs text-red-500 cursor-pointer ml-3 pl-3 border-l border-indigo-200 font-medium">
                <input type="checkbox" name="remove_pdf" value="1" class="rounded border-slate-300 text-red-500 focus:ring-red-500">
                Hapus PDF
              </label>
            </div>
          </div>
        @endif

        <div class="pt-2">
          <label class="block text-[11px] text-slate-500 font-bold mb-1.5">{{ $materi->pdf_file ? 'Ganti dengan Berkas PDF Baru:' : 'Unggah Berkas PDF:' }}</label>
          <input type="file" name="pdf_file" id="pdf_file" accept=".pdf"
                 class="block w-full text-xs text-slate-500 file:mr-4 file:py-2.5 file:px-4 file:rounded-xl file:border-0 file:text-xs file:font-bold file:bg-indigo-100 file:text-indigo-700 hover:file:bg-indigo-200 cursor-pointer transition-colors">
        </div>
        <p class="text-[11px] text-slate-400 font-mono">Format yang didukung: <strong>.PDF</strong> (Maksimal 50 MB)</p>
      </div>

      {{-- Multi-Video Pembelajaran Interaktif Repeater --}}
      @php
        $existingVideos = $materi->video_list;
      @endphp
      <div class="p-5 rounded-2xl space-y-4 bg-slate-50 border border-slate-200">
        <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-2">
          <div>
            <label class="block text-xs font-bold uppercase tracking-wider text-teal-600">
              🎬 Tautan Video Pembelajaran Interaktif (Dapat Menambahkan Lebih dari 1 Video)
            </label>
            <p class="text-xs mt-0.5 text-slate-500 font-medium">
              Guru dapat menyematkan playlist video konsep, pembahasan soal, atau demonstrasi lab.
            </p>
          </div>
          <button type="button" onclick="addVideoInput()"
                  class="btn-primary text-xs px-3.5 py-1.5 flex items-center gap-1.5 self-start sm:self-auto flex-shrink-0 shadow-sm">
            <svg xmlns="http://www.w3.org/2000/svg" width="14" height="14" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24"><line x1="12" y1="5" x2="12" y2="19"/><line x1="5" y1="12" x2="19" y2="12"/></svg>
            + Tambah Link Video Lagi
          </button>
        </div>

        <div id="videos-container" class="space-y-3">
          @forelse($existingVideos as $vIdx => $vid)
            <div class="video-item p-4 rounded-xl space-y-3 bg-white border border-teal-100 shadow-sm">
              <div class="flex items-center justify-between">
                <span class="text-xs font-bold uppercase tracking-wider text-teal-600 flex items-center gap-1.5">
                  <span>🎥</span> Video {{ $vIdx + 1 }}
                </span>
                <button type="button" onclick="removeVideoInput(this)" class="text-xs text-red-500 hover:text-red-600 font-bold">Hapus</button>
              </div>
              <div class="grid sm:grid-cols-2 gap-3">
                <div>
                  <label class="block text-[11px] font-bold text-slate-500 mb-1">Judul / Label Video</label>
                  <input type="text" name="videos[{{ $vIdx }}][judul]" value="{{ $vid['judul'] }}" placeholder="Contoh: Video 1: Teori Dasar"
                         class="w-full px-3 py-2.5 rounded-lg text-xs bg-slate-50 border border-slate-200 text-slate-900 outline-none focus:border-teal-400 focus:ring-2 focus:ring-teal-100 transition-all">
                </div>
                <div>
                  <label class="block text-[11px] font-bold text-slate-500 mb-1">Link URL YouTube</label>
                  <input type="url" name="videos[{{ $vIdx }}][url]" value="{{ $vid['url'] }}" placeholder="https://www.youtube.com/watch?v=..."
                         class="w-full px-3 py-2.5 rounded-lg text-xs bg-slate-50 border border-slate-200 text-slate-900 outline-none focus:border-teal-400 focus:ring-2 focus:ring-teal-100 transition-all">
                </div>
              </div>
            </div>
          @empty
            <div class="video-item p-4 rounded-xl space-y-3 bg-white border border-teal-100 shadow-sm">
              <div class="flex items-center justify-between">
                <span class="text-xs font-bold uppercase tracking-wider text-teal-600 flex items-center gap-1.5">
                  <span>🎥</span> Video 1 (Utama)
                </span>
                <button type="button" onclick="removeVideoInput(this)" class="text-xs text-red-500 hover:text-red-600 font-bold">Hapus</button>
              </div>
              <div class="grid sm:grid-cols-2 gap-3">
                <div>
                  <label class="block text-[11px] font-bold text-slate-500 mb-1">Judul / Label Video</label>
                  <input type="text" name="videos[0][judul]" placeholder="Contoh: 1. Penjelasan Konsep & Teori"
                         class="w-full px-3 py-2.5 rounded-lg text-xs bg-slate-50 border border-slate-200 text-slate-900 outline-none focus:border-teal-400 focus:ring-2 focus:ring-teal-100 transition-all">
                </div>
                <div>
                  <label class="block text-[11px] font-bold text-slate-500 mb-1">Link URL YouTube</label>
                  <input type="url" name="videos[0][url]" placeholder="https://www.youtube.com/watch?v=..."
                         class="w-full px-3 py-2.5 rounded-lg text-xs bg-slate-50 border border-slate-200 text-slate-900 outline-none focus:border-teal-400 focus:ring-2 focus:ring-teal-100 transition-all">
                </div>
              </div>
            </div>
          @endforelse
        </div>

        <p class="text-[11px] text-slate-400 font-mono">Format link yang didukung: <strong>YouTube URL (https://www.youtube.com/watch?v=... atau https://youtu.be/...)</strong></p>
      </div>
    </div>

    {{-- 3. Bagian Konten & Pembahasan (Easy Natural Text Editor) --}}
    <div class="pro-card p-6 space-y-5 bg-white border border-slate-200 shadow-sm">
      <div class="flex items-center justify-between">
        <div>
          <h3 class="font-bold text-base flex items-center gap-2 text-slate-800">
            <span class="w-7 h-7 rounded-lg flex items-center justify-center text-xs font-bold bg-teal-100 text-teal-700">3</span>
            Penjelasan Materi & Bab Pembahasan
          </h3>
          <p class="text-xs mt-0.5 text-slate-500 font-medium">Tuliskan materi secara langsung dan mudah seperti mengetik dokumen biasa (tanpa perlu kode HTML).</p>
        </div>
        <button type="button" onclick="addSection()" class="btn-ghost text-xs px-3 py-1.5 flex items-center gap-1 bg-teal-50 text-teal-700 border border-teal-100 hover:bg-teal-100">
          <svg xmlns="http://www.w3.org/2000/svg" width="14" height="14" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24"><line x1="12" y1="5" x2="12" y2="19"/><line x1="5" y1="12" x2="19" y2="12"/></svg>
          + Tambah Bagian Bab
        </button>
      </div>

      <div id="sections-container" class="space-y-5">
        @php
          $sections = $materi->sections ?: [];
        @endphp

        @forelse($sections as $i => $sec)
          <div class="section-item p-4 sm:p-5 rounded-2xl space-y-3 bg-slate-50 border border-indigo-100 shadow-sm">
            <div class="flex items-center justify-between">
              <span class="text-xs font-bold uppercase tracking-wider text-indigo-600 flex items-center gap-1.5">
                <span>📖</span> Bagian {{ $i + 1 }}
              </span>
              <button type="button" onclick="removeSection(this)" class="text-xs text-red-500 hover:text-red-600 font-bold">Hapus Bagian Ini</button>
            </div>
            <div class="grid sm:grid-cols-4 gap-3">
              <div>
                <label class="block text-[11px] font-bold text-slate-500 mb-1">Ikon Emoji</label>
                <input type="text" name="sections[{{ $i }}][icon]" value="{{ $sec['icon'] ?? '📖' }}"
                       class="w-full px-3 py-2 rounded-lg text-sm bg-white border border-slate-200 text-slate-900 focus:border-indigo-400 focus:ring-2 focus:ring-indigo-100 transition-all outline-none">
              </div>
              <div class="sm:col-span-3">
                <label class="block text-[11px] font-bold text-slate-500 mb-1">Judul Bagian / Bab *</label>
                <input type="text" name="sections[{{ $i }}][judul]" value="{{ $sec['judul'] ?? '' }}"
                       class="w-full px-3 py-2 rounded-lg text-sm bg-white border border-slate-200 text-slate-900 focus:border-indigo-400 focus:ring-2 focus:ring-indigo-100 transition-all outline-none">
              </div>
            </div>

            {{-- Visual Toolbar & Natural Textarea --}}
            <div class="space-y-2">
              <div class="flex items-center justify-between">
                <label class="block text-[11px] font-bold text-slate-600">
                  Isi Penjelasan Materi (Tulis bebas seperti di Word):
                </label>
                <span class="text-[10px] text-teal-600 font-bold">✨ Bantuan Simbol & Format:</span>
              </div>

              {{-- Formatting Helper Toolbar --}}
              <div class="flex flex-wrap items-center gap-1.5 p-2 rounded-xl bg-white border border-slate-200 shadow-sm">
                <span class="text-[10px] font-bold text-slate-400 uppercase tracking-wider px-1">Format:</span>
                <button type="button" onclick="formatText(this, '**', '**')" class="px-2 py-1 rounded text-xs font-bold bg-slate-100 hover:bg-indigo-100 text-slate-700 hover:text-indigo-700 border border-slate-200 transition-all" title="Tebal (Bold)">
                  𝗕 Tebal
                </button>
                <button type="button" onclick="formatText(this, '*', '*')" class="px-2 py-1 rounded text-xs italic bg-slate-100 hover:bg-indigo-100 text-slate-700 hover:text-indigo-700 border border-slate-200 transition-all" title="Miring (Italic)">
                  𝘐 Miring
                </button>
                <button type="button" onclick="formatText(this, '• ')" class="px-2 py-1 rounded text-xs font-medium bg-slate-100 hover:bg-indigo-100 text-slate-700 hover:text-indigo-700 border border-slate-200 transition-all" title="Daftar Poin">
                  • Poin
                </button>

                <div class="h-4 w-px bg-slate-200 mx-1"></div>
                <span class="text-[10px] font-bold text-teal-600 uppercase tracking-wider px-1">Indeks Kimia:</span>
                <button type="button" onclick="formatText(this, '₂')" class="px-1.5 py-1 rounded text-xs bg-teal-50 hover:bg-teal-100 text-teal-700 border border-teal-100 font-mono">₂</button>
                <button type="button" onclick="formatText(this, '₃')" class="px-1.5 py-1 rounded text-xs bg-teal-50 hover:bg-teal-100 text-teal-700 border border-teal-100 font-mono">₃</button>
                <button type="button" onclick="formatText(this, '₄')" class="px-1.5 py-1 rounded text-xs bg-teal-50 hover:bg-teal-100 text-teal-700 border border-teal-100 font-mono">₄</button>
                <button type="button" onclick="formatText(this, '₅')" class="px-1.5 py-1 rounded text-xs bg-teal-50 hover:bg-teal-100 text-teal-700 border border-teal-100 font-mono">₅</button>

                <div class="h-4 w-px bg-slate-200 mx-1"></div>
                <span class="text-[10px] font-bold text-amber-600 uppercase tracking-wider px-1">Ion / Muatan:</span>
                <button type="button" onclick="formatText(this, '⁺')" class="px-1.5 py-1 rounded text-xs bg-amber-50 hover:bg-amber-100 text-amber-700 border border-amber-100 font-mono">⁺</button>
                <button type="button" onclick="formatText(this, '⁻')" class="px-1.5 py-1 rounded text-xs bg-amber-50 hover:bg-amber-100 text-amber-700 border border-amber-100 font-mono">⁻</button>
                <button type="button" onclick="formatText(this, '²⁺')" class="px-1.5 py-1 rounded text-xs bg-amber-50 hover:bg-amber-100 text-amber-700 border border-amber-100 font-mono">²⁺</button>
                <button type="button" onclick="formatText(this, '²⁻')" class="px-1.5 py-1 rounded text-xs bg-amber-50 hover:bg-amber-100 text-amber-700 border border-amber-100 font-mono">²⁻</button>

                <div class="h-4 w-px bg-slate-200 mx-1"></div>
                <span class="text-[10px] font-bold text-indigo-600 uppercase tracking-wider px-1">Reaksi:</span>
                <button type="button" onclick="formatText(this, ' → ')" class="px-2 py-1 rounded text-xs bg-indigo-50 hover:bg-indigo-100 text-indigo-700 border border-indigo-100 font-mono">→</button>
                <button type="button" onclick="formatText(this, ' ⇄ ')" class="px-2 py-1 rounded text-xs bg-indigo-50 hover:bg-indigo-100 text-indigo-700 border border-indigo-100 font-mono">⇄</button>
                <button type="button" onclick="formatText(this, ' °C')" class="px-2 py-1 rounded text-xs bg-indigo-50 hover:bg-indigo-100 text-indigo-700 border border-indigo-100 font-mono">°C</button>
                <button type="button" onclick="formatText(this, ' ∆ ')" class="px-2 py-1 rounded text-xs bg-indigo-50 hover:bg-indigo-100 text-indigo-700 border border-indigo-100 font-mono">∆</button>
              </div>

              <textarea name="sections[{{ $i }}][isi]" rows="6"
                        class="section-textarea w-full px-4 py-3 rounded-xl text-xs sm:text-sm leading-relaxed bg-white border border-slate-200 text-slate-900 outline-none focus:border-indigo-400 focus:ring-2 focus:ring-indigo-100 transition-all">{{ $sec['isi'] ?? '' }}</textarea>
              
              <p class="text-[11px] text-slate-500 flex items-start gap-1.5 font-medium">
                <span>💡</span>
                <span>Cukup ketikkan kalimat penjelasan secara natural. Sistem otomatis menata paragraf, daftar poin, dan simbol kimia dengan rapi saat dilihat siswa.</span>
              </p>
            </div>
          </div>
        @empty
          <div class="section-item p-4 sm:p-5 rounded-2xl space-y-3 bg-slate-50 border border-indigo-100 shadow-sm">
            <div class="flex items-center justify-between">
              <span class="text-xs font-bold uppercase tracking-wider text-indigo-600 flex items-center gap-1.5">
                <span>📖</span> Bagian 1
              </span>
              <button type="button" onclick="removeSection(this)" class="text-xs text-red-500 hover:text-red-600 font-bold">Hapus Bagian Ini</button>
            </div>
            <div class="grid sm:grid-cols-4 gap-3">
              <div>
                <label class="block text-[11px] font-bold text-slate-500 mb-1">Ikon Emoji</label>
                <input type="text" name="sections[0][icon]" value="📖" class="w-full px-3 py-2 rounded-lg text-sm bg-white border border-slate-200 text-slate-900 focus:border-indigo-400 focus:ring-2 focus:ring-indigo-100 transition-all outline-none">
              </div>
              <div class="sm:col-span-3">
                <label class="block text-[11px] font-bold text-slate-500 mb-1">Judul Bagian / Bab *</label>
                <input type="text" name="sections[0][judul]" value="" placeholder="Contoh: 1. Konsep Dasar"
                       class="w-full px-3 py-2 rounded-lg text-sm bg-white border border-slate-200 text-slate-900 focus:border-indigo-400 focus:ring-2 focus:ring-indigo-100 transition-all outline-none">
              </div>
            </div>

            <div class="space-y-2">
              <div class="flex items-center justify-between">
                <label class="block text-[11px] font-bold text-slate-600">
                  Isi Penjelasan Materi (Tulis bebas seperti di Word):
                </label>
                <span class="text-[10px] text-teal-600 font-bold">✨ Bantuan Simbol & Format:</span>
              </div>

              <div class="flex flex-wrap items-center gap-1.5 p-2 rounded-xl bg-white border border-slate-200 shadow-sm">
                <span class="text-[10px] font-bold text-slate-400 uppercase tracking-wider px-1">Format:</span>
                <button type="button" onclick="formatText(this, '**', '**')" class="px-2 py-1 rounded text-xs font-bold bg-slate-100 hover:bg-indigo-100 text-slate-700 hover:text-indigo-700 border border-slate-200 transition-all">
                  𝗕 Tebal
                </button>
                <button type="button" onclick="formatText(this, '*', '*')" class="px-2 py-1 rounded text-xs italic bg-slate-100 hover:bg-indigo-100 text-slate-700 hover:text-indigo-700 border border-slate-200 transition-all">
                  𝘐 Miring
                </button>
                <button type="button" onclick="formatText(this, '• ')" class="px-2 py-1 rounded text-xs font-medium bg-slate-100 hover:bg-indigo-100 text-slate-700 hover:text-indigo-700 border border-slate-200 transition-all">
                  • Poin
                </button>

                <div class="h-4 w-px bg-slate-200 mx-1"></div>
                <span class="text-[10px] font-bold text-teal-600 uppercase tracking-wider px-1">Indeks Kimia:</span>
                <button type="button" onclick="formatText(this, '₂')" class="px-1.5 py-1 rounded text-xs bg-teal-50 hover:bg-teal-100 text-teal-700 border border-teal-100 font-mono">₂</button>
                <button type="button" onclick="formatText(this, '₃')" class="px-1.5 py-1 rounded text-xs bg-teal-50 hover:bg-teal-100 text-teal-700 border border-teal-100 font-mono">₃</button>
                <button type="button" onclick="formatText(this, '₄')" class="px-1.5 py-1 rounded text-xs bg-teal-50 hover:bg-teal-100 text-teal-700 border border-teal-100 font-mono">₄</button>
                <button type="button" onclick="formatText(this, '₅')" class="px-1.5 py-1 rounded text-xs bg-teal-50 hover:bg-teal-100 text-teal-700 border border-teal-100 font-mono">₅</button>

                <div class="h-4 w-px bg-slate-200 mx-1"></div>
                <span class="text-[10px] font-bold text-amber-600 uppercase tracking-wider px-1">Ion / Muatan:</span>
                <button type="button" onclick="formatText(this, '⁺')" class="px-1.5 py-1 rounded text-xs bg-amber-50 hover:bg-amber-100 text-amber-700 border border-amber-100 font-mono">⁺</button>
                <button type="button" onclick="formatText(this, '⁻')" class="px-1.5 py-1 rounded text-xs bg-amber-50 hover:bg-amber-100 text-amber-700 border border-amber-100 font-mono">⁻</button>
                <button type="button" onclick="formatText(this, '²⁺')" class="px-1.5 py-1 rounded text-xs bg-amber-50 hover:bg-amber-100 text-amber-700 border border-amber-100 font-mono">²⁺</button>
                <button type="button" onclick="formatText(this, '²⁻')" class="px-1.5 py-1 rounded text-xs bg-amber-50 hover:bg-amber-100 text-amber-700 border border-amber-100 font-mono">²⁻</button>

                <div class="h-4 w-px bg-slate-200 mx-1"></div>
                <span class="text-[10px] font-bold text-indigo-600 uppercase tracking-wider px-1">Reaksi:</span>
                <button type="button" onclick="formatText(this, ' → ')" class="px-2 py-1 rounded text-xs bg-indigo-50 hover:bg-indigo-100 text-indigo-700 border border-indigo-100 font-mono">→</button>
                <button type="button" onclick="formatText(this, ' ⇄ ')" class="px-2 py-1 rounded text-xs bg-indigo-50 hover:bg-indigo-100 text-indigo-700 border border-indigo-100 font-mono">⇄</button>
                <button type="button" onclick="formatText(this, ' °C')" class="px-2 py-1 rounded text-xs bg-indigo-50 hover:bg-indigo-100 text-indigo-700 border border-indigo-100 font-mono">°C</button>
                <button type="button" onclick="formatText(this, ' ∆ ')" class="px-2 py-1 rounded text-xs bg-indigo-50 hover:bg-indigo-100 text-indigo-700 border border-indigo-100 font-mono">∆</button>
              </div>

              <textarea name="sections[0][isi]" rows="6"
                        class="section-textarea w-full px-4 py-3 rounded-xl text-xs sm:text-sm leading-relaxed bg-white border border-slate-200 text-slate-900 outline-none focus:border-indigo-400 focus:ring-2 focus:ring-indigo-100 transition-all"></textarea>
            </div>
          </div>
        @endforelse
      </div>
    </div>

    {{-- Status Publikasi & Submit --}}
    <div class="pro-card p-6 flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4 bg-white border border-slate-200 shadow-sm">
      <label class="flex items-center gap-3 cursor-pointer group">
        <input type="checkbox" name="is_published" value="1" {{ $materi->is_published ? 'checked' : '' }} class="w-5 h-5 rounded border-slate-300 text-teal-600 focus:ring-teal-600 cursor-pointer">
        <div>
          <div class="font-bold text-sm text-slate-800 group-hover:text-teal-600 transition-colors">Status Publikasi (Aktif)</div>
          <div class="text-xs text-slate-500 font-medium">Jika dicentang, materi akan muncul untuk semua siswa.</div>
        </div>
      </label>

      <div class="flex gap-3">
        <a href="{{ route('guru.materi.index') }}" class="btn-ghost bg-slate-100 border border-slate-200 text-slate-700 hover:bg-slate-200">Batal</a>
        <button type="submit" class="btn-primary shadow-md">
          💾 Perbarui Materi
        </button>
      </div>
    </div>

  </form>

</div>

@push('scripts')
<script>
// ── Video Repeater ──
let videoCount = {{ count($existingVideos) ?: 1 }};
function addVideoInput() {
  const container = document.getElementById('videos-container');
  const index = videoCount++;
  const html = `
    <div class="video-item p-4 rounded-xl space-y-3 bg-white border border-teal-100 shadow-sm" style="animation: pageEnter 0.3s ease;">
      <div class="flex items-center justify-between">
        <span class="text-xs font-bold uppercase tracking-wider text-teal-600 flex items-center gap-1.5">
          <span>🎥</span> Video ${index + 1}
        </span>
        <button type="button" onclick="removeVideoInput(this)" class="text-xs text-red-500 hover:text-red-600 font-bold">Hapus</button>
      </div>
      <div class="grid sm:grid-cols-2 gap-3">
        <div>
          <label class="block text-[11px] font-bold text-slate-500 mb-1">Judul / Label Video</label>
          <input type="text" name="videos[${index}][judul]" placeholder="Contoh: Video ${index + 1}: Pembahasan Contoh Soal"
                 class="w-full px-3 py-2.5 rounded-lg text-xs bg-slate-50 border border-slate-200 text-slate-900 outline-none focus:border-teal-400 focus:ring-2 focus:ring-teal-100 transition-all">
        </div>
        <div>
          <label class="block text-[11px] font-bold text-slate-500 mb-1">Link URL YouTube</label>
          <input type="url" name="videos[${index}][url]" placeholder="https://www.youtube.com/watch?v=..."
                 class="w-full px-3 py-2.5 rounded-lg text-xs bg-slate-50 border border-slate-200 text-slate-900 outline-none focus:border-teal-400 focus:ring-2 focus:ring-teal-100 transition-all">
        </div>
      </div>
    </div>
  `;
  container.insertAdjacentHTML('beforeend', html);
}

function removeVideoInput(btn) {
  const items = document.querySelectorAll('.video-item');
  if (items.length <= 1) {
    const inputs = items[0].querySelectorAll('input');
    inputs.forEach(input => input.value = '');
    return;
  }
  btn.closest('.video-item').remove();
}

// ── Text Formatting & Chemistry Toolbar Helper ──
function formatText(btn, prefix, suffix = '') {
  const sectionItem = btn.closest('.section-item');
  if (!sectionItem) return;
  const textarea = sectionItem.querySelector('textarea.section-textarea');
  if (!textarea) return;

  const start = textarea.selectionStart;
  const end = textarea.selectionEnd;
  const selectedText = textarea.value.substring(start, end);
  const beforeText = textarea.value.substring(0, start);
  const afterText = textarea.value.substring(end);

  if (selectedText.length > 0) {
    textarea.value = beforeText + prefix + selectedText + suffix + afterText;
    textarea.selectionStart = start + prefix.length;
    textarea.selectionEnd = end + prefix.length;
  } else {
    textarea.value = beforeText + prefix + suffix + afterText;
    textarea.selectionStart = textarea.selectionEnd = start + prefix.length;
  }

  textarea.focus();
  textarea.dispatchEvent(new Event('input', { bubbles: true }));
}

// ── Section Repeater ──
let sectionCount = {{ count($sections) ?: 1 }};
function addSection() {
  const container = document.getElementById('sections-container');
  const index = sectionCount++;
  const html = `
    <div class="section-item p-4 sm:p-5 rounded-2xl space-y-3 bg-slate-50 border border-indigo-100 shadow-sm" style="animation: pageEnter 0.3s ease;">
      <div class="flex items-center justify-between">
        <span class="text-xs font-bold uppercase tracking-wider text-indigo-600 flex items-center gap-1.5">
          <span>📖</span> Bagian ${index + 1}
        </span>
        <button type="button" onclick="removeSection(this)" class="text-xs text-red-500 hover:text-red-600 font-bold">Hapus Bagian Ini</button>
      </div>
      <div class="grid sm:grid-cols-4 gap-3">
        <div>
          <label class="block text-[11px] font-bold text-slate-500 mb-1">Ikon Emoji</label>
          <input type="text" name="sections[${index}][icon]" value="🔬" class="w-full px-3 py-2 rounded-lg text-sm bg-white border border-slate-200 text-slate-900 focus:border-indigo-400 focus:ring-2 focus:ring-indigo-100 transition-all outline-none">
        </div>
        <div class="sm:col-span-3">
          <label class="block text-[11px] font-bold text-slate-500 mb-1">Judul Bagian / Bab *</label>
          <input type="text" name="sections[${index}][judul]" placeholder="Judul bagian materi..."
                 class="w-full px-3 py-2 rounded-lg text-sm bg-white border border-slate-200 text-slate-900 focus:border-indigo-400 focus:ring-2 focus:ring-indigo-100 transition-all outline-none">
        </div>
      </div>
      <div class="space-y-2">
        <div class="flex items-center justify-between">
          <label class="block text-[11px] font-bold text-slate-600">
            Isi Penjelasan Materi:
          </label>
          <span class="text-[10px] text-teal-600 font-bold">✨ Bantuan Simbol & Format:</span>
        </div>

        <div class="flex flex-wrap items-center gap-1.5 p-2 rounded-xl bg-white border border-slate-200 shadow-sm">
          <span class="text-[10px] font-bold text-slate-400 uppercase tracking-wider px-1">Format:</span>
          <button type="button" onclick="formatText(this, '**', '**')" class="px-2 py-1 rounded text-xs font-bold bg-slate-100 hover:bg-indigo-100 text-slate-700 hover:text-indigo-700 border border-slate-200 transition-all">
            𝗕 Tebal
          </button>
          <button type="button" onclick="formatText(this, '*', '*')" class="px-2 py-1 rounded text-xs italic bg-slate-100 hover:bg-indigo-100 text-slate-700 hover:text-indigo-700 border border-slate-200 transition-all">
            𝘐 Miring
          </button>
          <button type="button" onclick="formatText(this, '• ')" class="px-2 py-1 rounded text-xs font-medium bg-slate-100 hover:bg-indigo-100 text-slate-700 hover:text-indigo-700 border border-slate-200 transition-all">
            • Poin
          </button>

          <div class="h-4 w-px bg-slate-200 mx-1"></div>
          <span class="text-[10px] font-bold text-teal-600 uppercase tracking-wider px-1">Indeks Kimia:</span>
          <button type="button" onclick="formatText(this, '₂')" class="px-1.5 py-1 rounded text-xs bg-teal-50 hover:bg-teal-100 text-teal-700 border border-teal-100 font-mono">₂</button>
          <button type="button" onclick="formatText(this, '₃')" class="px-1.5 py-1 rounded text-xs bg-teal-50 hover:bg-teal-100 text-teal-700 border border-teal-100 font-mono">₃</button>
          <button type="button" onclick="formatText(this, '₄')" class="px-1.5 py-1 rounded text-xs bg-teal-50 hover:bg-teal-100 text-teal-700 border border-teal-100 font-mono">₄</button>
          <button type="button" onclick="formatText(this, '₅')" class="px-1.5 py-1 rounded text-xs bg-teal-50 hover:bg-teal-100 text-teal-700 border border-teal-100 font-mono">₅</button>

          <div class="h-4 w-px bg-slate-200 mx-1"></div>
          <span class="text-[10px] font-bold text-amber-600 uppercase tracking-wider px-1">Ion / Muatan:</span>
          <button type="button" onclick="formatText(this, '⁺')" class="px-1.5 py-1 rounded text-xs bg-amber-50 hover:bg-amber-100 text-amber-700 border border-amber-100 font-mono">⁺</button>
          <button type="button" onclick="formatText(this, '⁻')" class="px-1.5 py-1 rounded text-xs bg-amber-50 hover:bg-amber-100 text-amber-700 border border-amber-100 font-mono">⁻</button>
          <button type="button" onclick="formatText(this, '²⁺')" class="px-1.5 py-1 rounded text-xs bg-amber-50 hover:bg-amber-100 text-amber-700 border border-amber-100 font-mono">²⁺</button>
          <button type="button" onclick="formatText(this, '²⁻')" class="px-1.5 py-1 rounded text-xs bg-amber-50 hover:bg-amber-100 text-amber-700 border border-amber-100 font-mono">²⁻</button>

          <div class="h-4 w-px bg-slate-200 mx-1"></div>
          <span class="text-[10px] font-bold text-indigo-600 uppercase tracking-wider px-1">Reaksi:</span>
          <button type="button" onclick="formatText(this, ' → ')" class="px-2 py-1 rounded text-xs bg-indigo-50 hover:bg-indigo-100 text-indigo-700 border border-indigo-100 font-mono">→</button>
          <button type="button" onclick="formatText(this, ' ⇄ ')" class="px-2 py-1 rounded text-xs bg-indigo-50 hover:bg-indigo-100 text-indigo-700 border border-indigo-100 font-mono">⇄</button>
          <button type="button" onclick="formatText(this, ' °C')" class="px-2 py-1 rounded text-xs bg-indigo-50 hover:bg-indigo-100 text-indigo-700 border border-indigo-100 font-mono">°C</button>
          <button type="button" onclick="formatText(this, ' ∆ ')" class="px-2 py-1 rounded text-xs bg-indigo-50 hover:bg-indigo-100 text-indigo-700 border border-indigo-100 font-mono">∆</button>
        </div>

        <textarea name="sections[${index}][isi]" rows="6" placeholder="Tuliskan isi pembahasan materi..."
                  class="section-textarea w-full px-4 py-3 rounded-xl text-xs sm:text-sm leading-relaxed bg-white border border-slate-200 text-slate-900 outline-none focus:border-indigo-400 focus:ring-2 focus:ring-indigo-100 transition-all"></textarea>
      </div>
    </div>
  `;
  container.insertAdjacentHTML('beforeend', html);
}

function removeSection(btn) {
  const items = document.querySelectorAll('.section-item');
  if (items.length <= 1) {
    alert('Materi minimal harus memiliki 1 bagian konten.');
    return;
  }
  btn.closest('.section-item').remove();
}
</script>
@endpush
@endsection
