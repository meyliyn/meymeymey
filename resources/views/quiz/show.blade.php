@extends('layouts.app')
@section('page-title', $paket->judul)

@section('content')
@php $badge = $paket->tipeBadge(); 
     $badgeClass = str_replace(['badge-indigo', 'badge-amber', 'badge-teal'], ['bg-indigo-100 text-indigo-700', 'bg-amber-100 text-amber-700', 'bg-teal-100 text-teal-700'], $badge['color']);
@endphp

<div class="space-y-6" id="quiz-app">

  {{-- Breadcrumb + Info --}}
  <div class="flex items-center gap-2 text-sm text-slate-500 font-medium">
    <a href="{{ route('quiz.index') }}" class="hover:text-[var(--edu-primary)] transition-colors flex items-center gap-1">
      <svg xmlns="http://www.w3.org/2000/svg" width="14" height="14" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><polyline points="15 18 9 12 15 6"/></svg>
      Quiz
    </a>
    <span>/</span>
    <span class="text-slate-700 font-bold">{{ $paket->judul }}</span>
  </div>

  {{-- Header --}}
  <div class="pro-card p-6 bg-white shadow-sm border border-slate-200">
    <div class="flex flex-col sm:flex-row sm:items-center gap-4">
      <div class="w-14 h-14 rounded-2xl flex items-center justify-center text-2xl flex-shrink-0 {{ $paket->tipe === 'sumatif' ? 'bg-indigo-50 text-indigo-600' : ($paket->tipe === 'latihan' ? 'bg-teal-50 text-teal-600' : 'bg-purple-50 text-purple-600') }} border {{ $paket->tipe === 'sumatif' ? 'border-indigo-100' : ($paket->tipe === 'latihan' ? 'border-teal-100' : 'border-purple-100') }}">
        <svg xmlns="http://www.w3.org/2000/svg" width="28" height="28" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8z"/><polyline points="14 2 14 8 20 8"/><line x1="16" y1="13" x2="8" y2="13"/><line x1="16" y1="17" x2="8" y2="17"/></svg>
      </div>
      <div class="flex-1">
        <div class="flex flex-wrap gap-2 mb-2">
          <span class="inline-flex items-center px-2 py-0.5 rounded-md text-[10px] font-bold {{ $badgeClass }}">{{ $badge['label'] }}</span>
          @if($paket->kelas)<span class="inline-flex items-center px-2 py-0.5 rounded-md text-[10px] font-bold bg-emerald-100 text-emerald-700">Kelas {{ $paket->kelas }}</span>@endif
        </div>
        <h2 class="text-xl font-extrabold text-slate-900 font-heading">{{ $paket->judul }}</h2>
        @if($paket->deskripsi)
          <p class="text-sm mt-1 text-slate-500 font-medium">{{ $paket->deskripsi }}</p>
        @endif
      </div>
      <div class="flex gap-5 text-center flex-shrink-0">
        <div>
          <div class="text-2xl font-black text-indigo-600">{{ $soals->count() }}</div>
          <div class="text-[10px] uppercase tracking-widest font-bold text-slate-500">Soal</div>
        </div>
        <div class="w-px bg-slate-200"></div>
        <div>
          <div class="text-2xl font-black text-teal-600">{{ $paket->durasi_menit }}'</div>
          <div class="text-[10px] uppercase tracking-widest font-bold text-slate-500">Menit</div>
        </div>
      </div>
    </div>
  </div>

  @if($soals->isEmpty())
    <div class="pro-card p-12 text-center bg-slate-50 border border-slate-200">
      <p class="font-bold mb-1 text-slate-700">Paket ini belum memiliki soal</p>
      <p class="text-sm text-slate-500">Hubungi guru untuk melengkapi soal.</p>
    </div>
  @else

  {{-- Quiz Section --}}
  <div id="quiz-section" class="pro-card p-6 bg-white border border-slate-200 shadow-sm">
    <div class="flex items-center justify-between mb-5 pb-4 border-b border-slate-100">
      <h3 class="font-bold text-base text-slate-900">📋 Pengerjaan Quiz</h3>
      <div id="timer" class="font-mono font-bold text-base px-4 py-2 rounded-xl bg-indigo-50 text-indigo-700 border border-indigo-100 transition-colors">
        ⏱ <span id="timer-display">{{ sprintf('%02d:00', $paket->durasi_menit) }}</span>
      </div>
    </div>

    {{-- Progress dots --}}
    <div class="flex gap-1.5 mb-6" id="progress-dots">
      @foreach($soals as $i => $s)
        <div class="flex-1 h-2 rounded-full progress-dot bg-slate-200 transition-colors" data-index="{{ $i }}"></div>
      @endforeach
    </div>

    <form id="quiz-form">
      @csrf
      @foreach($soals as $i => $soal)
        <div class="mb-6 p-5 rounded-2xl bg-slate-50 border border-slate-200" id="soal-{{ $i }}">
          <div class="flex gap-3 mb-4">
            <span class="w-8 h-8 rounded-lg flex items-center justify-center text-sm font-bold text-white flex-shrink-0 bg-gradient-to-br from-[var(--edu-primary)] to-indigo-600 shadow-sm">
              {{ $i+1 }}
            </span>
            <div class="font-bold text-slate-800 leading-relaxed pt-1 text-sm md:text-base">{!! $soal->pertanyaan !!}</div>
          </div>
          <div class="space-y-3 ml-0 md:ml-11">
            @foreach($soal->opsi as $j => $opsi)
              <label class="quiz-option flex items-start gap-3 p-4 rounded-xl cursor-pointer transition-all bg-white border border-slate-200 hover:border-indigo-300 hover:bg-indigo-50">
                <input type="radio" name="jawaban[{{ $i }}]" value="{{ $j }}"
                       class="sr-only quiz-radio" data-index="{{ $i }}">
                <span class="w-7 h-7 rounded-lg flex items-center justify-center text-xs font-bold flex-shrink-0 option-indicator border-2 border-slate-300 text-slate-500 bg-white transition-colors mt-0.5">
                  {{ ['A','B','C','D'][$j] }}
                </span>
                <span class="text-sm font-medium text-slate-700 pt-0.5">{!! $opsi !!}</span>
              </label>
            @endforeach
          </div>
        </div>
      @endforeach

      <button type="button" id="submit-btn"
              class="w-full py-4 rounded-xl text-white font-bold text-base transition-all hover:-translate-y-1 bg-gradient-to-r from-[var(--edu-primary)] to-indigo-600 shadow-lg shadow-purple-500/30">
        ✅ Kumpulkan Jawaban
      </button>
    </form>
  </div>

  {{-- Result Panel --}}
  <div id="result-panel" class="pro-card p-8 text-center hidden bg-white border border-slate-200 shadow-lg">
    <div class="text-5xl mb-4" id="result-emoji">🎉</div>
    <div class="text-7xl font-black mb-2 text-transparent bg-clip-text bg-gradient-to-r from-[var(--edu-primary)] to-teal-500" id="result-score">0</div>
    <div class="text-xl font-bold mb-1 text-slate-800" id="result-grade">Grade A</div>
    <div class="mb-6 text-sm text-slate-500 font-medium" id="result-detail">0 dari 0 benar</div>
    
    <div class="w-full max-w-md mx-auto bg-slate-100 rounded-full h-3 mb-8 overflow-hidden">
      <div id="result-bar" class="bg-gradient-to-r from-[var(--edu-primary)] to-teal-400 h-3 rounded-full transition-all duration-1000" style="width:0%;"></div>
    </div>

    <div id="result-breakdown" class="text-left space-y-3 mb-8 max-w-2xl mx-auto"></div>
    <div class="flex gap-3 justify-center flex-wrap">
      <button onclick="window.location.reload()" class="btn-primary shadow-md">🔄 Coba Lagi</button>
      <a href="{{ route('quiz.index') }}" class="btn-ghost bg-slate-100">← Kembali ke Daftar Quiz</a>
    </div>
  </div>

  {{-- Riwayat --}}
  @if($nilaiSaya->count() > 0)
  <div class="pro-card p-6 bg-white border border-slate-200 shadow-sm">
    <h3 class="font-bold text-sm uppercase tracking-wider mb-4 flex items-center gap-2 text-slate-700">
      <div class="w-8 h-8 rounded-lg bg-emerald-50 text-emerald-600 flex items-center justify-center">
        <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path d="M3 3v18h18"/><path d="M18 17V9"/><path d="M13 17V5"/><path d="M8 17v-3"/></svg>
      </div>
      Riwayat Pengerjaan Anda
    </h3>
    <div class="space-y-3">
      @foreach($nilaiSaya->take(5) as $n)
        <div class="flex items-center gap-3 p-3 rounded-xl bg-slate-50 border border-slate-100 hover:border-slate-200 transition-colors">
          <div class="w-12 h-12 rounded-xl flex items-center justify-center text-white font-black text-sm flex-shrink-0 shadow-sm"
               style="background:linear-gradient(135deg,{{ $n->skor>=80 ? '#10b981,#059669' : ($n->skor>=60 ? '#f59e0b,#d97706' : '#ef4444,#b91c1c') }});">
            {{ $n->skor }}
          </div>
          <div class="flex-1">
            <div class="font-bold text-sm text-slate-800">{{ $n->benar }}/{{ $n->total_soal }} benar · Grade {{ $n->grade }}</div>
            <div class="text-xs text-slate-500 font-medium mt-0.5">{{ $n->created_at->format('d M Y, H:i') }}</div>
          </div>
          <span class="inline-flex items-center px-2 py-1 rounded-md text-xs font-bold {{ $n->skor >= 70 ? 'bg-emerald-100 text-emerald-700' : 'bg-amber-100 text-amber-700' }}">{{ $n->skor >= 70 ? 'Lulus' : 'Coba Lagi' }}</span>
        </div>
      @endforeach
    </div>
  </div>
  @endif

  @endif
</div>

@push('scripts')
<script>
const CSRF        = '{{ csrf_token() }}';
const SUBMIT_URL  = '{{ route("quiz.submit", $paket) }}';
const TIMER_SECS  = {{ $paket->durasi_menit * 60 }};
let secondsLeft   = TIMER_SECS;
let timerInterval = null;
let submitted     = false;

function startTimer() {
  timerInterval = setInterval(() => {
    secondsLeft--;
    const m = Math.floor(secondsLeft / 60).toString().padStart(2,'0');
    const s = (secondsLeft % 60).toString().padStart(2,'0');
    document.getElementById('timer-display').textContent = `${m}:${s}`;
    const pct = secondsLeft / TIMER_SECS;
    const el  = document.getElementById('timer');
    if (pct < 0.25) {
      el.className = 'font-mono font-bold text-base px-4 py-2 rounded-xl bg-red-50 text-red-600 border border-red-200 transition-colors animate-pulse';
    }
    if (secondsLeft <= 0) { clearInterval(timerInterval); submitQuiz(); }
  }, 1000);
}

document.querySelectorAll('.quiz-radio').forEach(radio => {
  radio.addEventListener('change', () => {
    const i = radio.dataset.index;
    
    // Reset all labels for this question
    document.querySelectorAll(`[data-index="${i}"]`).forEach(r => {
      const lbl = r.closest('label');
      const ind = lbl.querySelector('.option-indicator');
      lbl.className = 'quiz-option flex items-start gap-3 p-4 rounded-xl cursor-pointer transition-all bg-white border border-slate-200 hover:border-indigo-300 hover:bg-indigo-50';
      ind.className = 'w-7 h-7 rounded-lg flex items-center justify-center text-xs font-bold flex-shrink-0 option-indicator border-2 border-slate-300 text-slate-500 bg-white transition-colors mt-0.5';
    });
    
    // Set active style for selected
    const lbl = radio.closest('label');
    const ind = lbl.querySelector('.option-indicator');
    lbl.className = 'quiz-option flex items-start gap-3 p-4 rounded-xl cursor-pointer transition-all bg-indigo-50 border border-indigo-400 shadow-sm';
    ind.className = 'w-7 h-7 rounded-lg flex items-center justify-center text-xs font-bold flex-shrink-0 option-indicator border-2 border-[var(--edu-primary)] bg-[var(--edu-primary)] text-white mt-0.5 shadow-sm';
    
    // Update progress dot
    const dot = document.querySelector(`.progress-dot[data-index="${i}"]`);
    if (dot) { dot.className = 'flex-1 h-2 rounded-full progress-dot bg-gradient-to-r from-[var(--edu-primary)] to-teal-400 transition-colors'; }
  });
});

document.getElementById('submit-btn')?.addEventListener('click', submitQuiz);

async function submitQuiz() {
  if (submitted) return;
  submitted = true;
  clearInterval(timerInterval);
  const btn = document.getElementById('submit-btn');
  if (btn) { btn.disabled = true; btn.textContent = '⏳ Sedang Menilai...'; btn.classList.add('opacity-75', 'cursor-not-allowed'); }

  const form = document.getElementById('quiz-form');
  const data = {};
  new FormData(form).forEach((v, k) => { data[k] = v; });

  const jawaban = {};
  Object.keys(data).forEach(k => {
    const m = k.match(/jawaban\[(\d+)\]/);
    if (m) jawaban[m[1]] = data[k];
  });

  try {
    const res = await fetch(SUBMIT_URL, {
      method: 'POST',
      headers: { 'Content-Type': 'application/json', 'X-CSRF-TOKEN': CSRF, 'Accept': 'application/json' },
      body: JSON.stringify({ jawaban })
    });
    const result = await res.json();
    showResult(result);
  } catch (e) {
    alert('Gagal mengirim jawaban. Periksa koneksi internet Anda lalu coba lagi.');
    submitted = false;
    if (btn) { btn.disabled = false; btn.textContent = '✅ Kumpulkan Jawaban'; btn.classList.remove('opacity-75', 'cursor-not-allowed'); }
  }
}

function showResult(r) {
  document.getElementById('quiz-section').classList.add('hidden');
  const panel = document.getElementById('result-panel');
  panel.classList.remove('hidden');
  document.getElementById('result-score').textContent = r.skor;
  document.getElementById('result-grade').textContent = `Grade ${r.grade}`;
  document.getElementById('result-detail').textContent = `${r.benar} dari ${r.total} soal terjawab dengan benar`;
  document.getElementById('result-emoji').textContent = r.skor>=80?'🎉':r.skor>=60?'😊':'😅';
  setTimeout(() => { document.getElementById('result-bar').style.width = r.skor+'%'; }, 300);

  const bd = document.getElementById('result-breakdown');
  bd.innerHTML = r.detail.map((d,i) => `
    <div class="p-4 rounded-xl border ${d.is_benar ? 'bg-emerald-50 border-emerald-200' : 'bg-red-50 border-red-200' }">
      <div class="flex gap-2 mb-1">
        <span class="text-base">${d.is_benar ? '✅' : '❌'}</span>
        <p class="font-bold text-sm text-slate-800">Soal ${i+1}: ${d.soal}</p>
      </div>
      ${!d.is_benar && d.penjelasan ? `<div class="mt-2 text-xs text-slate-600 bg-white p-3 rounded-lg border border-slate-100"><strong class="text-indigo-600">💡 Penjelasan:</strong> ${d.penjelasan}</div>` : ''}
    </div>
  `).join('');
  
  // Scroll to top
  window.scrollTo({ top: 0, behavior: 'smooth' });
}

startTimer();
</script>
@endpush
@endsection
