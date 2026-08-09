@extends('layouts.app')
@section('page-title', 'Rekap Nilai Siswa')

@section('content')
<div class="space-y-6">

  {{-- Header --}}
  <div class="pro-card p-6 flex items-center justify-between flex-wrap gap-4 bg-gradient-to-r from-purple-50 to-indigo-50 border-none shadow-sm">
    <div class="flex items-center gap-4">
      <div class="w-12 h-12 rounded-xl bg-white border border-indigo-100 text-indigo-600 flex items-center justify-center flex-shrink-0 shadow-sm">
        <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path d="M12 20v-6M6 20V10M18 20V4"/></svg>
      </div>
      <div>
        <h2 class="text-xl font-bold text-slate-900 font-heading">Rekap Nilai & Analitik Siswa</h2>
        <p class="text-xs mt-0.5 text-slate-600 font-medium">
          Khusus akses Guru &bull; Total: {{ $semua->total() }} pengerjaan quiz tercatat
        </p>
      </div>
    </div>
  </div>

  {{-- Per-Siswa Summary --}}
  <div class="pro-card p-6 bg-white border border-slate-200 shadow-sm">
    <h3 class="font-bold text-sm uppercase tracking-wider mb-4 flex items-center gap-2 text-slate-700">
      <div class="w-8 h-8 rounded-lg bg-teal-50 text-teal-600 flex items-center justify-center">
        <svg xmlns="http://www.w3.org/2000/svg" width="14" height="14" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path d="M17 21v-2a4 4 0 0 0-4-4H5a4 4 0 0 0-4 4v2"/><circle cx="9" cy="7" r="4"/><path d="M23 21v-2a4 4 0 0 0-3-3.87"/><path d="M16 3.13a4 4 0 0 1 0 7.75"/></svg>
      </div>
      Ringkasan Per Siswa
    </h3>

    @if($murid->isEmpty())
      <div class="text-center py-8 text-slate-500">
        <p class="text-sm font-medium">Belum ada murid yang terdaftar.</p>
      </div>
    @else
      <div class="overflow-x-auto rounded-xl border border-slate-200">
        <table class="w-full text-sm text-left border-collapse">
          <thead>
            <tr class="text-xs uppercase tracking-wider bg-slate-50 text-slate-500 border-b border-slate-200">
              <th class="py-3 px-4 font-bold">Nama Murid</th>
              <th class="py-3 px-4 font-bold">Username</th>
              <th class="text-center py-3 px-4 font-bold">Jml Quiz</th>
              <th class="text-center py-3 px-4 font-bold">Rata-rata</th>
              <th class="text-center py-3 px-4 font-bold">Grade</th>
            </tr>
          </thead>
          <tbody class="divide-y divide-slate-100 bg-white">
            @foreach($murid as $m)
              <tr class="transition-colors hover:bg-slate-50">
                <td class="py-3.5 px-4 font-bold text-slate-800">{{ $m->nama ?? $m->name }}</td>
                <td class="py-3.5 px-4 text-xs font-mono text-slate-500">{{ '@'.$m->name }}</td>
                <td class="py-3.5 px-4 text-center font-bold text-slate-700">{{ $m->nilais_count }}</td>
                <td class="py-3.5 px-4 text-center">
                  @php $avg = round($m->nilais_avg_skor ?? 0); @endphp
                  <span class="font-black text-base {{ $avg >= 80 ? 'text-teal-600' : ($avg >= 60 ? 'text-amber-500' : 'text-red-500') }}">
                    {{ $avg }}
                  </span>
                </td>
                <td class="py-3.5 px-4 text-center">
                  @php $g = $avg>=90?'A':($avg>=80?'B':($avg>=70?'C':($avg>=60?'D':'E'))); @endphp
                  <span class="inline-flex items-center px-2.5 py-1 rounded-md text-[10px] font-bold {{ $avg>=80 ? 'bg-teal-100 text-teal-700' : ($avg>=60 ? 'bg-indigo-100 text-indigo-700' : 'bg-rose-100 text-rose-700') }}">
                    {{ $g }}
                  </span>
                </td>
              </tr>
            @endforeach
          </tbody>
        </table>
      </div>
    @endif
  </div>

  {{-- All Scores Log --}}
  <div class="pro-card p-6 bg-white border border-slate-200 shadow-sm">
    <h3 class="font-bold text-sm uppercase tracking-wider mb-4 flex items-center gap-2 text-slate-700">
      <div class="w-8 h-8 rounded-lg bg-indigo-50 text-indigo-600 flex items-center justify-center">
        <svg xmlns="http://www.w3.org/2000/svg" width="14" height="14" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8z"/><line x1="16" y1="13" x2="8" y2="13"/><line x1="16" y1="17" x2="8" y2="17"/><polyline points="10 9 9 9 8 9"/></svg>
      </div>
      Riwayat Pengerjaan Quiz
    </h3>

    @if($semua->isEmpty())
      <div class="text-center py-8 text-slate-500">
        <p class="text-sm font-medium">Belum ada riwayat pengerjaan quiz.</p>
      </div>
    @else
      <div class="overflow-x-auto rounded-xl border border-slate-200">
        <table class="w-full text-sm text-left border-collapse">
          <thead>
            <tr class="text-xs uppercase tracking-wider bg-slate-50 text-slate-500 border-b border-slate-200">
              <th class="py-3 px-4 font-bold">Siswa</th>
              <th class="py-3 px-4 font-bold">Paket Quiz</th>
              <th class="py-3 px-4 font-bold">Tipe</th>
              <th class="text-center py-3 px-4 font-bold">Skor</th>
              <th class="text-center py-3 px-4 font-bold">Benar</th>
              <th class="py-3 px-4 font-bold">Waktu Selesai</th>
            </tr>
          </thead>
          <tbody class="divide-y divide-slate-100 bg-white">
            @foreach($semua as $n)
              <tr class="transition-colors hover:bg-slate-50">
                <td class="py-3.5 px-4">
                  <div class="font-bold text-slate-800 text-xs">{{ $n->user->nama ?? $n->user->name }}</div>
                  <div class="text-[11px] font-mono text-slate-500 mt-0.5">{{ '@'.$n->user->name }}</div>
                </td>
                <td class="py-3.5 px-4">
                  <span class="text-xs font-bold text-slate-700">
                    {{ $n->quizPaket->judul ?? 'Quiz Umum' }}
                  </span>
                </td>
                <td class="py-3.5 px-4">
                  <span class="inline-flex items-center px-2 py-0.5 rounded-md text-[10px] font-bold {{ $n->tipe==='sumatif' ? 'bg-indigo-100 text-indigo-700' : ($n->tipe==='latihan' ? 'bg-teal-100 text-teal-700' : 'bg-purple-100 text-purple-700') }}">
                    {{ ucfirst($n->tipe) }}
                  </span>
                </td>
                <td class="py-3.5 px-4 text-center">
                  <span class="font-black text-lg {{ $n->skor>=80 ? 'text-teal-600' : ($n->skor>=60 ? 'text-amber-500' : 'text-red-500') }}">
                    {{ $n->skor }}
                  </span>
                </td>
                <td class="py-3.5 px-4 text-center font-bold text-xs text-slate-600">
                  {{ $n->benar }}/{{ $n->total_soal }}
                </td>
                <td class="py-3.5 px-4 text-xs text-slate-500 font-medium">
                  {{ $n->created_at ? $n->created_at->format('d M Y, H:i') : '-' }}
                </td>
              </tr>
            @endforeach
          </tbody>
        </table>
      </div>
      <div class="mt-4">{{ $semua->links() }}</div>
    @endif
  </div>

</div>
@endsection
