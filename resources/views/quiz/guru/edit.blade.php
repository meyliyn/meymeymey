@extends('layouts.app')
@section('page-title', 'Edit Paket Quiz')

@section('content')
<div class="space-y-6">

  {{-- Breadcrumb --}}
  <div class="flex items-center gap-2 text-sm text-slate-500 font-medium">
    <a href="{{ route('guru.quiz.index') }}" class="hover:text-indigo-600 transition-colors flex items-center gap-1">
      <svg xmlns="http://www.w3.org/2000/svg" width="14" height="14" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><polyline points="15 18 9 12 15 6"/></svg>
      Manajemen Quiz
    </a>
    <span>/</span>
    <span class="text-slate-800 font-bold">Edit: {{ $paket->judul }}</span>
  </div>

  <form action="{{ route('guru.quiz.update', $paket) }}" method="POST" id="edit-form">
    @csrf
    @method('PUT')
    <div class="grid lg:grid-cols-3 gap-6">

      {{-- Kiri: Info Paket --}}
      <div class="lg:col-span-1 space-y-4">
        <div class="pro-card p-6 bg-white border border-slate-200 shadow-sm">
          <h3 class="font-bold text-sm uppercase tracking-wider mb-5 flex items-center gap-2 text-slate-700">
            <div class="w-8 h-8 rounded-lg bg-indigo-50 text-indigo-600 flex items-center justify-center">
              <svg xmlns="http://www.w3.org/2000/svg" width="14" height="14" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8z"/></svg>
            </div>
            Info Paket Quiz
          </h3>

          <div class="space-y-4">
            <div>
              <label class="block text-xs font-bold mb-1.5 uppercase tracking-wider text-slate-500">Judul Quiz *</label>
              <input type="text" name="judul" required
                     value="{{ old('judul', $paket->judul) }}"
                     class="w-full px-4 py-3 rounded-xl text-sm bg-slate-50 border border-slate-200 text-slate-900 focus:bg-white focus:border-indigo-400 focus:ring-2 focus:ring-indigo-100 transition-all outline-none">
            </div>
            <div>
              <label class="block text-xs font-bold mb-1.5 uppercase tracking-wider text-slate-500">Deskripsi</label>
              <textarea name="deskripsi" rows="3" class="w-full px-4 py-3 rounded-xl text-sm resize-none bg-slate-50 border border-slate-200 text-slate-900 focus:bg-white focus:border-indigo-400 focus:ring-2 focus:ring-indigo-100 transition-all outline-none">{{ old('deskripsi', $paket->deskripsi) }}</textarea>
            </div>
            <div class="grid grid-cols-2 gap-3">
              <div>
                <label class="block text-xs font-bold mb-1.5 uppercase tracking-wider text-slate-500">Tipe *</label>
                <select name="tipe" class="w-full px-3 py-3 rounded-xl text-sm bg-slate-50 border border-slate-200 text-slate-900 focus:bg-white focus:border-indigo-400 focus:ring-2 focus:ring-indigo-100 transition-all outline-none appearance-none">
                  <option value="sumatif" {{ $paket->tipe=='sumatif'?'selected':'' }}>Sumatif</option>
                  <option value="latihan" {{ $paket->tipe=='latihan'?'selected':'' }}>Latihan</option>
                  <option value="ulangan" {{ $paket->tipe=='ulangan'?'selected':'' }}>Ulangan</option>
                </select>
              </div>
              <div>
                <label class="block text-xs font-bold mb-1.5 uppercase tracking-wider text-slate-500">Kelas</label>
                <select name="kelas" class="w-full px-3 py-3 rounded-xl text-sm bg-slate-50 border border-slate-200 text-slate-900 focus:bg-white focus:border-indigo-400 focus:ring-2 focus:ring-indigo-100 transition-all outline-none appearance-none">
                  <option value="">Semua</option>
                  <option value="X"   {{ $paket->kelas=='X'  ?'selected':'' }}>X</option>
                  <option value="XI"  {{ $paket->kelas=='XI' ?'selected':'' }}>XI</option>
                  <option value="XII" {{ $paket->kelas=='XII'?'selected':'' }}>XII</option>
                </select>
              </div>
            </div>
            <div>
              <label class="block text-xs font-bold mb-1.5 uppercase tracking-wider text-slate-500">Durasi (menit) *</label>
              <input type="number" name="durasi_menit" min="5" max="180"
                     value="{{ old('durasi_menit', $paket->durasi_menit) }}"
                     class="w-full px-4 py-3 rounded-xl text-sm bg-slate-50 border border-slate-200 text-slate-900 focus:bg-white focus:border-indigo-400 focus:ring-2 focus:ring-indigo-100 transition-all outline-none">
            </div>
          </div>
        </div>

        {{-- Status Info --}}
        <div class="pro-card p-4 bg-white border border-slate-200 shadow-sm">
          <div class="flex items-center justify-between">
            <div>
              <div class="text-xs font-bold uppercase tracking-wider mb-1 text-slate-500">Status Saat Ini</div>
              @if($paket->is_published)
                <span class="inline-flex items-center gap-1.5 px-2.5 py-1 rounded-md text-[10px] font-bold bg-teal-100 text-teal-700">
                  <span class="w-1.5 h-1.5 rounded-full bg-teal-500"></span> Published
                </span>
              @else
                <span class="inline-flex items-center gap-1.5 px-2.5 py-1 rounded-md text-[10px] font-bold bg-slate-100 text-slate-500 border border-slate-200">
                  <span class="w-1.5 h-1.5 rounded-full bg-slate-400"></span> Draft
                </span>
              @endif
            </div>
            <form action="{{ route('guru.quiz.toggle', $paket) }}" method="POST">
              @csrf
              <button type="submit" class="text-xs font-bold px-3 py-1.5 rounded-lg transition-all"
                      style="{{ $paket->is_published ? 'background:rgba(251,191,36,0.15); color:#d97706;' : 'background:rgba(20,184,166,0.15); color:#0f766e;' }}">
                {{ $paket->is_published ? 'Unpublish' : '🚀 Publish' }}
              </button>
            </form>
          </div>
        </div>

        <button type="submit" class="btn-primary w-full justify-center py-3.5 shadow-md">
          <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24"><path d="M19 21H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h11l5 5v14a2 2 0 0 1-2 2z"/><polyline points="17 21 17 13 7 13 7 21"/></svg>
          Simpan Perubahan
        </button>
        <a href="{{ route('guru.quiz.index') }}" class="btn-ghost w-full justify-center py-3 bg-white border border-slate-200 shadow-sm">Batal</a>
      </div>

      {{-- Kanan: Soal-soal --}}
      <div class="lg:col-span-2 space-y-4">
        <div class="pro-card p-6 bg-white border border-slate-200 shadow-sm">
          <div class="flex items-center justify-between mb-5">
            <h3 class="font-bold text-sm uppercase tracking-wider flex items-center gap-2 text-slate-700">
              <div class="w-8 h-8 rounded-lg bg-teal-50 text-teal-600 flex items-center justify-center">
                <svg xmlns="http://www.w3.org/2000/svg" width="14" height="14" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><line x1="8" y1="6" x2="21" y2="6"/><line x1="8" y1="12" x2="21" y2="12"/><line x1="8" y1="18" x2="21" y2="18"/><line x1="3" y1="6" x2="3.01" y2="6"/><line x1="3" y1="12" x2="3.01" y2="12"/><line x1="3" y1="18" x2="3.01" y2="18"/></svg>
              </div>
              Soal-soal (<span id="soal-count">{{ $soals->count() }}</span>)
            </h3>
            <button type="button" id="add-soal-btn" class="btn-ghost text-xs py-2 px-4 bg-teal-50 text-teal-700 hover:bg-teal-100 border border-teal-100">
              <svg xmlns="http://www.w3.org/2000/svg" width="14" height="14" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24"><line x1="12" y1="5" x2="12" y2="19"/><line x1="5" y1="12" x2="19" y2="12"/></svg>
              Tambah Soal
            </button>
          </div>
          <div id="soals-container" class="space-y-4"></div>
        </div>
      </div>
    </div>
  </form>

</div>

@push('scripts')
<script>
const EXISTING_SOALS = @json($soals->map(fn($s) => [
  'pertanyaan' => $s->pertanyaan,
  'opsi' => $s->opsi,
  'jawaban_benar' => $s->jawaban_benar,
  'penjelasan' => $s->penjelasan,
]));

let soalCount = 0;

function buildSoalHtml(idx, data = null) {
  const p = data?.pertanyaan ?? '';
  const opsi = data?.opsi ?? ['','','',''];
  const jb = data?.jawaban_benar ?? -1;
  const penj = data?.penjelasan ?? '';
  return `
    <div class="soal-item p-5 rounded-2xl bg-slate-50 border border-slate-200 relative" data-index="${idx}">
      <div class="flex items-center justify-between mb-4">
        <span class="w-8 h-8 rounded-lg flex items-center justify-center text-sm font-bold text-white bg-gradient-to-br from-[var(--edu-primary)] to-indigo-600 shadow-sm">${idx+1}</span>
        <button type="button" onclick="removeSoal(this)"
                class="p-1.5 rounded-lg transition-all bg-red-50 text-red-500 border border-red-100 hover:bg-red-100" title="Hapus Soal">
          <svg xmlns="http://www.w3.org/2000/svg" width="14" height="14" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><line x1="18" y1="6" x2="6" y2="18"/><line x1="6" y1="6" x2="18" y2="18"/></svg>
        </button>
      </div>
      <div class="space-y-4">
        <div>
          <label class="text-xs font-bold uppercase tracking-wider mb-1.5 block text-slate-600">Pertanyaan *</label>
          <textarea name="soals[${idx}][pertanyaan]" rows="2" required
                    class="w-full px-4 py-3 rounded-xl text-sm resize-none bg-white border border-slate-200 text-slate-900 focus:border-indigo-400 focus:ring-2 focus:ring-indigo-100 transition-all outline-none">${p}</textarea>
        </div>
        <div class="grid grid-cols-1 gap-2.5">
          ${['A','B','C','D'].map((l,j) => `
          <div class="flex items-center gap-3">
            <label class="flex items-center gap-1.5 text-xs font-bold flex-shrink-0 cursor-pointer text-slate-500 hover:text-[var(--edu-primary)] transition-colors">
              <input type="radio" name="soals[${idx}][jawaban_benar]" value="${j}" ${jb===j?'checked':''} required class="accent-[var(--edu-primary)] w-4 h-4">
              <span class="w-6 h-6 rounded-md flex items-center justify-center text-xs font-bold bg-white border border-slate-200">${l}</span>
            </label>
            <input type="text" name="soals[${idx}][opsi][]" required
                   value="${opsi[j] ?? ''}"
                   class="flex-1 px-3 py-2.5 rounded-xl text-sm bg-white border border-slate-200 text-slate-900 focus:border-indigo-400 outline-none">
          </div>`).join('')}
        </div>
        <div>
          <label class="text-xs font-bold uppercase tracking-wider mb-1.5 block text-slate-600">Penjelasan (opsional)</label>
          <input type="text" name="soals[${idx}][penjelasan]"
                 value="${penj}"
                 class="w-full px-4 py-2.5 rounded-xl text-sm bg-white border border-slate-200 text-slate-900 focus:border-indigo-400 outline-none">
        </div>
      </div>
    </div>
  `;
}

// Render existing soals
const container = document.getElementById('soals-container');
EXISTING_SOALS.forEach((s, i) => {
  const div = document.createElement('div');
  div.innerHTML = buildSoalHtml(i, s);
  container.appendChild(div.firstElementChild);
  soalCount++;
});
updateCount();

document.getElementById('add-soal-btn').addEventListener('click', () => {
  const div = document.createElement('div');
  div.innerHTML = buildSoalHtml(soalCount);
  container.appendChild(div.firstElementChild);
  soalCount++;
  updateCount();
});

function removeSoal(btn) {
  const all = document.querySelectorAll('.soal-item');
  if (all.length <= 1) { alert('Minimal harus ada 1 soal!'); return; }
  btn.closest('.soal-item').remove();
  reindexSoals();
  updateCount();
}

function reindexSoals() {
  document.querySelectorAll('.soal-item').forEach((item, i) => {
    item.querySelectorAll('[name]').forEach(el => {
      el.name = el.name.replace(/soals\[\d+\]/, `soals[${i}]`);
    });
    const badge = item.querySelector('span.w-8');
    if (badge) badge.textContent = i + 1;
  });
  soalCount = document.querySelectorAll('.soal-item').length;
}

function updateCount() {
  document.getElementById('soal-count').textContent = document.querySelectorAll('.soal-item').length;
}
</script>
@endpush
@endsection
