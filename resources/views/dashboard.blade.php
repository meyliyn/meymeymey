@extends('layouts.app')
@section('page-title', 'Dashboard')

@section('content')
  <div class="space-y-6">

    {{-- ══════════════════════════════════════════
    HERO WELCOME BANNER — Light Mode Edu
    ══════════════════════════════════════════ --}}
    <div class="pro-card p-8 relative overflow-hidden bg-gradient-to-r from-purple-50 to-indigo-50 border-none shadow-md">

      {{-- Decorative circles --}}
      <div
        class="absolute -top-24 -right-24 w-64 h-64 bg-gradient-to-br from-purple-300 to-indigo-300 rounded-full opacity-20 blur-3xl">
      </div>
      <div
        class="absolute -bottom-24 -left-24 w-64 h-64 bg-gradient-to-tr from-indigo-300 to-purple-300 rounded-full opacity-20 blur-3xl">
      </div>

      <div class="relative z-10">
        {{-- Role badge --}}
        <div class="mb-4">
          @if(auth()->user()->isGuru())
            <span
              class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full text-xs font-bold bg-amber-100 text-amber-700 border border-amber-200">
              <span class="w-1.5 h-1.5 rounded-full bg-amber-500"></span>
              👨‍🏫 Guru Kimia
            </span>
          @else
            <span
              class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full text-xs font-bold bg-teal-100 text-teal-700 border border-teal-200">
              <span class="w-1.5 h-1.5 rounded-full bg-teal-500"></span>
              🎓 Siswa
            </span>
          @endif
        </div>

        {{-- Greeting --}}
        <h2 class="text-3xl lg:text-4xl font-extrabold tracking-tight text-slate-900 leading-tight font-heading">
          Selamat Datang,<br>
          <span class="text-transparent bg-clip-text bg-gradient-to-r from-[var(--edu-primary)] to-indigo-600">
            {{ auth()->user()->nama ?? auth()->user()->name }}!
          </span>
        </h2>
        <p class="text-sm font-medium mt-2 text-slate-600">
          Platform Kimia Interaktif &mdash; Kelompok 8 · Universitas Negeri Malang
        </p>

        {{-- CTA Buttons --}}
        <div class="mt-6 flex flex-wrap gap-3">
          <a href="{{ route('materi.index') }}" class="btn-primary">
            <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24" fill="none"
              stroke="currentColor" stroke-width="2.5">
              <path d="M4 19.5v-15A2.5 2.5 0 0 1 6.5 2H20v20H6.5a2.5 2.5 0 0 1 0-5H20" />
            </svg>
            Mulai Belajar
          </a>
          <a href="{{ route('simulasi.index') }}" class="btn-ghost">
            <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24" fill="none"
              stroke="currentColor" stroke-width="2">
              <path d="M10 2v7.31" />
              <path d="M14 9.3V1.99" />
              <path d="M8.5 2h7" />
              <path d="M14 9.3a6.5 6.5 0 1 1-4 0" />
            </svg>
            Buka Simulasi
          </a>
          <a href="{{ route('quiz.index') }}" class="btn-ghost">
            <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24" fill="none"
              stroke="currentColor" stroke-width="2">
              <path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8z" />
              <polyline points="14 2 14 8 20 8" />
              <line x1="16" y1="13" x2="8" y2="13" />
              <line x1="16" y1="17" x2="8" y2="17" />
            </svg>
            Mulai Quiz
          </a>
        </div>
      </div>
    </div>

    {{-- ══════════════════════════════════════════
    STATS — Bento Grid Cards
    ══════════════════════════════════════════ --}}
    <div class="grid grid-cols-2 md:grid-cols-4 gap-4">

      <div class="pro-card p-6 text-center group">
        <div
          class="w-12 h-12 rounded-2xl bg-teal-50 text-teal-600 flex items-center justify-center mx-auto mb-3 group-hover:scale-110 transition-transform duration-300">
          <svg xmlns="http://www.w3.org/2000/svg" width="22" height="22" fill="none" stroke="currentColor"
            stroke-width="2" viewBox="0 0 24 24">
            <path d="M3 3v18h18" />
            <path d="M18 17V9" />
            <path d="M13 17V5" />
            <path d="M8 17v-3" />
          </svg>
        </div>
        <div class="text-3xl font-black tracking-tighter text-teal-600">{{ number_format($stats['rata_rata'], 0) }}</div>
        <div class="text-xs font-bold uppercase tracking-widest mt-1 text-slate-500">Rata-rata Nilai</div>
      </div>

      <div class="pro-card p-6 text-center group">
        <div
          class="w-12 h-12 rounded-2xl bg-emerald-50 text-emerald-600 flex items-center justify-center mx-auto mb-3 group-hover:scale-110 transition-transform duration-300">
          <svg xmlns="http://www.w3.org/2000/svg" width="22" height="22" fill="none" stroke="currentColor"
            stroke-width="2" viewBox="0 0 24 24">
            <polyline points="22 7 13.5 15.5 8.5 10.5 2 17" />
            <polyline points="16 7 22 7 22 13" />
          </svg>
        </div>
        <div class="text-3xl font-black tracking-tighter text-emerald-600">{{ $stats['tertinggi'] }}</div>
        <div class="text-xs font-bold uppercase tracking-widest mt-1 text-slate-500">Nilai Tertinggi</div>
      </div>

      <div class="pro-card p-6 text-center group">
        <div
          class="w-12 h-12 rounded-2xl bg-indigo-50 text-indigo-600 flex items-center justify-center mx-auto mb-3 group-hover:scale-110 transition-transform duration-300">
          <svg xmlns="http://www.w3.org/2000/svg" width="22" height="22" fill="none" stroke="currentColor"
            stroke-width="2" viewBox="0 0 24 24">
            <path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8z" />
            <polyline points="14 2 14 8 20 8" />
          </svg>
        </div>
        <div class="text-3xl font-black tracking-tighter text-indigo-600">{{ $stats['total_quiz'] }}</div>
        <div class="text-xs font-bold uppercase tracking-widest mt-1 text-slate-500">Quiz Dikerjakan</div>
      </div>

      <div class="pro-card p-6 text-center group">
        <div
          class="w-12 h-12 rounded-2xl bg-purple-50 text-purple-600 flex items-center justify-center mx-auto mb-3 group-hover:scale-110 transition-transform duration-300">
          <svg xmlns="http://www.w3.org/2000/svg" width="22" height="22" fill="none" stroke="currentColor"
            stroke-width="2" viewBox="0 0 24 24">
            <path d="M4 19.5v-15A2.5 2.5 0 0 1 6.5 2H20v20H6.5a2.5 2.5 0 0 1 0-5H20" />
          </svg>
        </div>
        <div class="text-3xl font-black tracking-tighter text-[var(--edu-primary)]">6</div>
        <div class="text-xs font-bold uppercase tracking-widest mt-1 text-slate-500">Topik Materi</div>
      </div>

    </div>

    {{-- ══════════════════════════════════════════
    MAIN GRID — 2 Columns
    ══════════════════════════════════════════ --}}
    <div class="grid md:grid-cols-2 gap-6">

      {{-- Nilai Terakhir --}}
      <div class="pro-card p-6 flex flex-col">
        <div class="flex items-center justify-between mb-5">
          <h3 class="font-bold text-sm uppercase tracking-wider flex items-center gap-2 text-slate-700">
            <div class="w-8 h-8 rounded-lg bg-indigo-50 text-indigo-600 flex items-center justify-center">
              <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" fill="none" stroke="currentColor"
                stroke-width="2" viewBox="0 0 24 24">
                <path d="M3 3v18h18" />
                <path d="M18 17V9" />
                <path d="M13 17V5" />
                <path d="M8 17v-3" />
              </svg>
            </div>
            Nilai Quiz Terakhir
          </h3>
          <span
            class="inline-flex items-center px-2.5 py-1 rounded-md text-xs font-bold bg-indigo-100 text-indigo-700">Terbaru</span>
        </div>

        @if($nilaiTerakhir)
          <div class="text-center py-4 flex-1 flex flex-col justify-center">
            {{-- Big Score --}}
            <div class="relative inline-block mx-auto mb-4">
              <div
                class="w-28 h-28 rounded-full mx-auto flex items-center justify-center relative bg-indigo-50 border-4 border-indigo-100">
                <div
                  class="text-5xl font-black tracking-tighter {{ $nilaiTerakhir->skor >= 80 ? 'text-teal-500' : ($nilaiTerakhir->skor >= 60 ? 'text-amber-500' : 'text-red-500') }}">
                  {{ $nilaiTerakhir->skor }}
                </div>
              </div>
            </div>

            <div class="text-base font-bold mb-1 text-slate-700">
              Grade: <span
                class="{{ $nilaiTerakhir->skor >= 70 ? 'text-teal-600' : 'text-amber-600' }}">{{ $nilaiTerakhir->grade }}</span>
            </div>
            <div class="text-sm mb-4 text-slate-500 font-medium">
              {{ $nilaiTerakhir->benar }} / {{ $nilaiTerakhir->total_soal }} jawaban benar
              <span class="mx-2 text-slate-300">·</span>
              {{ $nilaiTerakhir->created_at->diffForHumans() }}
            </div>

            {{-- Progress bar --}}
            <div class="w-full bg-slate-100 rounded-full h-2.5 mt-2">
              <div class="bg-[var(--edu-primary)] h-2.5 rounded-full" style="width:{{ $nilaiTerakhir->skor }}%"></div>
            </div>
          </div>

          <a href="{{ route('quiz.index') }}" class="btn-primary w-full justify-center mt-6">
            <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" fill="none" stroke="currentColor"
              stroke-width="2.5" viewBox="0 0 24 24">
              <polyline points="1 4 1 10 7 10" />
              <path d="M3.51 15a9 9 0 1 0 .49-3.68" />
            </svg>
            Coba Lagi
          </a>

        @else
          <div class="text-center py-10 flex-1 flex flex-col justify-center items-center">
            <div
              class="w-16 h-16 rounded-2xl bg-indigo-50 text-indigo-500 flex items-center justify-center mb-4 mx-auto border border-indigo-100">
              <svg xmlns="http://www.w3.org/2000/svg" width="28" height="28" fill="none" stroke="currentColor"
                stroke-width="2" viewBox="0 0 24 24">
                <path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8z" />
                <polyline points="14 2 14 8 20 8" />
              </svg>
            </div>
            <p class="font-bold text-sm mb-1 text-slate-800">Belum ada quiz dikerjakan</p>
            <p class="text-xs mb-5 text-slate-500 font-medium">Mulai quiz untuk melihat perkembangan belajarmu</p>
            <a href="{{ route('quiz.index') }}" class="btn-primary">Mulai Quiz Sekarang</a>
          </div>
        @endif
      </div>

      {{-- Quick Navigation --}}
      <div class="pro-card p-6">
        <div class="flex items-center justify-between mb-5">
          <h3 class="font-bold text-sm uppercase tracking-wider flex items-center gap-2 text-slate-700">
            <div class="w-8 h-8 rounded-lg bg-teal-50 text-teal-600 flex items-center justify-center">
              <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" fill="none" stroke="currentColor"
                stroke-width="2" viewBox="0 0 24 24">
                <rect x="3" y="3" width="7" height="7" rx="1" />
                <rect x="14" y="3" width="7" height="7" rx="1" />
                <rect x="3" y="14" width="7" height="7" rx="1" />
                <rect x="14" y="14" width="7" height="7" rx="1" />
              </svg>
            </div>
            Menu Cepat
          </h3>
          <span class="inline-flex items-center px-2.5 py-1 rounded-md text-xs font-bold bg-teal-100 text-teal-700">
            {{ auth()->user()->isGuru() ? '3 akses guru' : '3 fitur' }}
          </span>
        </div>

        <div class="space-y-3">
          @php
            $menus = [
              [
                'route' => 'materi.index',
                'icon_bg' => 'bg-indigo-50',
                'icon_text' => 'text-indigo-600',
                'icon' => '<svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path d="M4 19.5v-15A2.5 2.5 0 0 1 6.5 2H20v20H6.5a2.5 2.5 0 0 1 0-5H20"/></svg>',
                'title' => 'Materi Asam Basa',
                'desc' => '6 topik lengkap dengan penjelasan',
                'badge' => '6 Topik',
                'badge_class' => 'bg-indigo-100 text-indigo-700'
              ],
              [
                'route' => 'simulasi.index',
                'icon_bg' => 'bg-teal-50',
                'icon_text' => 'text-teal-600',
                'icon' => '<svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path d="M10 2v7.31"/><path d="M14 9.3V1.99"/><path d="M8.5 2h7"/><path d="M14 9.3a6.5 6.5 0 1 1-4 0"/></svg>',
                'title' => 'Simulasi pH',
                'desc' => '21 zat kimia + animasi partikel',
                'badge' => '21 Zat',
                'badge_class' => 'bg-teal-100 text-teal-700'
              ],
              [
                'route' => 'quiz.index',
                'icon_bg' => 'bg-amber-50',
                'icon_text' => 'text-amber-600',
                'icon' => '<svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8z"/><polyline points="14 2 14 8 20 8"/><line x1="16" y1="13" x2="8" y2="13"/><line x1="16" y1="17" x2="8" y2="17"/></svg>',
                'title' => 'Quiz Sumatif',
                'desc' => '10 soal + koreksi otomatis',
                'badge' => '10 Soal',
                'badge_class' => 'bg-amber-100 text-amber-700'
              ],
            ];
          @endphp

          @foreach($menus as $m)
            <a href="{{ route($m['route']) }}"
              class="flex items-center gap-4 p-3 rounded-xl transition-all duration-200 group border border-slate-100 hover:border-slate-200 hover:bg-slate-50 hover:shadow-sm">
              <div
                class="w-10 h-10 rounded-xl {{ $m['icon_bg'] }} {{ $m['icon_text'] }} flex items-center justify-center group-hover:scale-105 transition-transform">
                {!! $m['icon'] !!}
              </div>
              <div class="flex-1 min-w-0">
                <div class="font-bold text-sm text-slate-900 group-hover:text-[var(--edu-primary)] transition-colors">
                  {{ $m['title'] }}
                </div>
                <div class="text-xs mt-0.5 text-slate-500 truncate">{{ $m['desc'] }}</div>
              </div>
              <div class="flex items-center gap-2">
                <span
                  class="inline-flex items-center px-2 py-0.5 rounded-md text-[10px] font-bold {{ $m['badge_class'] }} hidden sm:inline-flex">{{ $m['badge'] }}</span>
                <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" fill="none" stroke="currentColor"
                  stroke-width="2" viewBox="0 0 24 24"
                  class="text-slate-400 group-hover:translate-x-0.5 group-hover:text-[var(--edu-primary)] transition-all">
                  <polyline points="9 18 15 12 9 6" />
                </svg>
              </div>
            </a>
          @endforeach

          @if(auth()->user()->isGuru())
            <div class="border-t border-slate-100 mt-4 pt-4">
              <a href="{{ route('nilai.index') }}"
                class="flex items-center gap-4 p-3 rounded-xl transition-all duration-200 group border border-slate-100 hover:border-[var(--edu-primary)] hover:bg-[var(--edu-light)] hover:shadow-sm">
                <div
                  class="w-10 h-10 rounded-xl bg-purple-100 text-purple-600 flex items-center justify-center group-hover:scale-105 transition-transform">
                  <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" fill="none" stroke="currentColor"
                    stroke-width="2" viewBox="0 0 24 24">
                    <path d="M12 20v-6M6 20V10M18 20V4" />
                  </svg>
                </div>
                <div class="flex-1 min-w-0">
                  <div class="font-bold text-sm text-slate-900 group-hover:text-[var(--edu-primary)] transition-colors">
                    Rekap Nilai Siswa</div>
                  <div class="text-xs mt-0.5 text-slate-500 font-medium">Pantau perkembangan semua murid</div>
                </div>
                <div class="flex items-center gap-2">
                  <span
                    class="inline-flex items-center px-2 py-0.5 rounded-md text-[10px] font-bold bg-[var(--edu-primary)] text-white hidden sm:inline-flex">Guru
                    Khusus</span>
                  <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" fill="none" stroke="currentColor"
                    stroke-width="2" viewBox="0 0 24 24"
                    class="text-slate-400 group-hover:translate-x-0.5 group-hover:text-[var(--edu-primary)] transition-all">
                    <polyline points="9 18 15 12 9 6" />
                  </svg>
                </div>
              </a>
            </div>
          @endif
        </div>
      </div>

    </div>

  </div>
@endsection