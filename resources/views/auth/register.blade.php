@extends('layouts.auth')
@section('auth-title', 'Daftar Akun ChemEdu')

@section('auth-content')
@if($errors->any())
  <div class="mb-6 p-4 rounded-xl text-sm font-medium flex items-center gap-3 bg-red-50 border border-red-200 text-red-600" style="animation:formFadeIn 0.3s ease;">
    <svg xmlns="http://www.w3.org/2000/svg" width="18" height="18" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24" class="flex-shrink-0"><circle cx="12" cy="12" r="10"/><line x1="12" y1="8" x2="12" y2="12"/><line x1="12" y1="16" x2="12.01" y2="16"/></svg>
    <span>{{ $errors->first() }}</span>
  </div>
@endif

<form method="POST" action="{{ route('register.post') }}" id="regForm" class="space-y-4">
  @csrf

  {{-- Role picker --}}
  <div>
    <label class="text-[11px] font-bold uppercase tracking-wider block mb-2 text-slate-400">Daftar Sebagai:</label>
    <div class="grid grid-cols-2 gap-3">
      <label class="rounded-xl p-3 text-center cursor-pointer transition-all border-2 flex items-center justify-center gap-2.5 shadow-sm"
             id="label-murid"
             style="background:var(--edu-light); border-color:var(--edu-primary);">
        <input type="radio" name="role" value="murid" class="sr-only" checked onchange="handleRoleChange('murid')">
        <span class="text-xl">👩‍🎓</span>
        <span class="text-[14px] font-bold text-[var(--edu-primary)]" id="text-murid">Murid / Siswa</span>
      </label>

      <label class="rounded-xl p-3 text-center cursor-pointer transition-all border-2 flex items-center justify-center gap-2.5 shadow-sm"
             id="label-guru"
             style="background:var(--pure-white); border-color:var(--slate-200);">
        <input type="radio" name="role" value="guru" class="sr-only" onchange="handleRoleChange('guru')">
        <span class="text-xl">👨‍🏫</span>
        <span class="text-[14px] font-bold text-slate-500" id="text-guru">Guru Pengajar</span>
      </label>
    </div>
  </div>

  {{-- Guru code --}}
  <div id="guru-code-box" class="hidden">
    <div class="input-wrapper relative">
      <span class="input-icon">🔒</span>
      <input type="text" name="guru_code" id="guru-code" placeholder="Kode Akses Guru (Default: CHEM2026)"
             class="auth-input">
    </div>
    <p class="text-[12px] mt-2 pl-1 font-medium text-slate-500">Gunakan kode verifikasi guru resmi: <strong class="text-[var(--edu-primary)] bg-[var(--edu-light)] px-1.5 py-0.5 rounded">CHEM2026</strong></p>
  </div>

  {{-- Username Field --}}
  <div class="input-wrapper relative">
    <span class="input-icon">
      <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path d="M20 21v-2a4 4 0 0 0-4-4H8a4 4 0 0 0-4 4v2"/><circle cx="12" cy="7" r="4"/></svg>
    </span>
    <input type="text" name="username" placeholder="Username (min. 4 karakter)" value="{{ old('username') }}"
           class="auth-input @error('username') border-red-500 @enderror" required>
  </div>

  {{-- Nama Lengkap Field --}}
  <div class="input-wrapper relative">
    <span class="input-icon">
      <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path d="M20 21v-2a4 4 0 0 0-4-4H8a4 4 0 0 0-4 4v2"/><circle cx="12" cy="7" r="4"/></svg>
    </span>
    <input type="text" name="nama" placeholder="Nama Lengkap Siswa / Guru" value="{{ old('nama') }}"
           class="auth-input @error('nama') border-red-500 @enderror" required>
  </div>

  {{-- Password Field --}}
  <div class="input-wrapper relative">
    <span class="input-icon">
      <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><rect x="3" y="11" width="18" height="11" rx="2"/><path d="M7 11V7a5 5 0 0 1 10 0v4"/></svg>
    </span>
    <input type="password" name="password" id="reg-password" placeholder="Password (min. 6 karakter)"
           class="auth-input" required style="padding-right:44px;">
    <button type="button" onclick="togglePwd('reg-password')"
            class="absolute right-3.5 top-1/2 -translate-y-1/2 text-slate-400 hover:text-slate-600 transition-colors p-1"
            title="Lihat password">
      <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path d="M1 12s4-8 11-8 11 8 11 8-4 8-11 8-11-8-11-8z"/><circle cx="12" cy="12" r="3"/></svg>
    </button>
  </div>

  {{-- Password Confirm Field --}}
  <div class="input-wrapper relative">
    <span class="input-icon">
      <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><rect x="3" y="11" width="18" height="11" rx="2"/><path d="M7 11V7a5 5 0 0 1 10 0v4"/></svg>
    </span>
    <input type="password" name="password_confirmation" id="reg-confirm" placeholder="Konfirmasi Ulang Password"
           class="auth-input" required style="padding-right:44px;">
    <button type="button" onclick="togglePwd('reg-confirm')"
            class="absolute right-3.5 top-1/2 -translate-y-1/2 text-slate-400 hover:text-slate-600 transition-colors p-1"
            title="Lihat password">
      <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path d="M1 12s4-8 11-8 11 8 11 8-4 8-11 8-11-8z"/><circle cx="12" cy="12" r="3"/></svg>
    </button>
  </div>

  {{-- Submit Button --}}
  <div class="pt-4">
    <button type="submit" class="auth-btn">
      Buat Akun Baru
    </button>
  </div>
</form>

@push('auth-scripts')
<script>
function handleRoleChange(role) {
  const isGuru = role === 'guru';
  document.getElementById('guru-code-box').classList.toggle('hidden', !isGuru);
  document.getElementById('guru-code').required = isGuru;

  const lblMurid = document.getElementById('label-murid');
  const textMurid = document.getElementById('text-murid');
  
  const lblGuru = document.getElementById('label-guru');
  const textGuru = document.getElementById('text-guru');

  if (isGuru) {
    lblGuru.style.borderColor = 'var(--edu-primary)';
    lblGuru.style.background = 'var(--edu-light)';
    textGuru.className = 'text-[14px] font-bold text-[var(--edu-primary)]';

    lblMurid.style.borderColor = 'var(--slate-200)';
    lblMurid.style.background = 'var(--pure-white)';
    textMurid.className = 'text-[14px] font-bold text-slate-500';
  } else {
    lblMurid.style.borderColor = 'var(--edu-primary)';
    lblMurid.style.background = 'var(--edu-light)';
    textMurid.className = 'text-[14px] font-bold text-[var(--edu-primary)]';

    lblGuru.style.borderColor = 'var(--slate-200)';
    lblGuru.style.background = 'var(--pure-white)';
    textGuru.className = 'text-[14px] font-bold text-slate-500';
  }
}
</script>
@endpush
@endsection
