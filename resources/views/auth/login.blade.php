@extends('layouts.auth')
@section('auth-title', 'Masuk ke ChemEdu')

@section('auth-content')
@if($errors->any())
  <div class="mb-6 p-4 rounded-xl text-sm font-medium flex items-center gap-3 bg-red-50 border border-red-200 text-red-600" style="animation:formFadeIn 0.3s ease;">
    <svg xmlns="http://www.w3.org/2000/svg" width="18" height="18" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24" class="flex-shrink-0"><circle cx="12" cy="12" r="10"/><line x1="12" y1="8" x2="12" y2="12"/><line x1="12" y1="16" x2="12.01" y2="16"/></svg>
    <span>{{ $errors->first() }}</span>
  </div>
@endif

<form method="POST" action="{{ route('login.post') }}" class="space-y-4">
  @csrf

  {{-- Username Field --}}
  <div class="input-wrapper relative">
    <span class="input-icon">
      <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path d="M20 21v-2a4 4 0 0 0-4-4H8a4 4 0 0 0-4 4v2"/><circle cx="12" cy="7" r="4"/></svg>
    </span>
    <input type="text" name="username" id="username" placeholder="Username (contoh: murid123)"
           class="auth-input @error('username') border-red-500 @enderror" required autofocus>
  </div>

  {{-- Password Field --}}
  <div class="input-wrapper relative">
    <span class="input-icon">
      <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><rect x="3" y="11" width="18" height="11" rx="2"/><path d="M7 11V7a5 5 0 0 1 10 0v4"/></svg>
    </span>
    <input type="password" name="password" id="password" placeholder="Password"
           class="auth-input @error('password') border-red-500 @enderror" required style="padding-right:44px;">
    <button type="button" onclick="togglePwd('password')"
            class="absolute right-3.5 top-1/2 -translate-y-1/2 text-slate-400 hover:text-slate-600 transition-colors p-1"
            title="Lihat password">
      <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path d="M1 12s4-8 11-8 11 8 11 8-4 8-11 8-11-8-11-8z"/><circle cx="12" cy="12" r="3"/></svg>
    </button>
  </div>

  {{-- Remember me --}}
  <div class="flex items-center justify-between pt-2">
    <label class="flex items-center gap-2.5 text-[14px] cursor-pointer select-none text-slate-500 font-medium">
      <input type="checkbox" name="remember" class="w-4 h-4 rounded text-[var(--edu-primary)] border-slate-300 focus:ring-[var(--edu-primary)]">
      <span>Ingat sesi saya</span>
    </label>
    <a href="{{ route('register') }}" class="text-[14px] font-bold text-[var(--edu-primary)] hover:text-[var(--edu-hover)] hover:underline">
      Belum punya akun?
    </a>
  </div>

  {{-- Submit Button --}}
  <div class="pt-4">
    <button type="submit" class="auth-btn">
      Masuk ke Platform
    </button>
  </div>
</form>

{{-- Quick Fill Demo Section --}}
<div class="mt-8 pt-6 border-t border-slate-100">
  <div class="text-[11px] font-bold uppercase tracking-wider mb-3 text-slate-400 text-center">
    Akun Demo Pengujian Cepat
  </div>
  <div class="grid grid-cols-2 gap-3">
    <button type="button" onclick="fillDemo('guru_demo', 'guru123')"
            class="p-3 rounded-xl text-left transition-all hover:border-[var(--edu-primary)] bg-white border border-slate-200 shadow-sm flex items-center gap-3 group">
      <div class="w-10 h-10 rounded-full bg-[var(--edu-light)] text-xl flex items-center justify-center flex-shrink-0 group-hover:bg-[var(--edu-primary)] group-hover:text-white transition-colors">👨‍🏫</div>
      <div>
        <div class="text-xs font-bold text-slate-700 group-hover:text-[var(--edu-primary)]">Akun Guru</div>
        <div class="text-[10px] text-slate-400 font-mono mt-0.5">guru_demo</div>
      </div>
    </button>

    <button type="button" onclick="fillDemo('murid_demo', 'murid123')"
            class="p-3 rounded-xl text-left transition-all hover:border-[var(--edu-primary)] bg-white border border-slate-200 shadow-sm flex items-center gap-3 group">
      <div class="w-10 h-10 rounded-full bg-[var(--edu-light)] text-xl flex items-center justify-center flex-shrink-0 group-hover:bg-[var(--edu-primary)] group-hover:text-white transition-colors">👩‍🎓</div>
      <div>
        <div class="text-xs font-bold text-slate-700 group-hover:text-[var(--edu-primary)]">Akun Murid</div>
        <div class="text-[10px] text-slate-400 font-mono mt-0.5">murid_demo</div>
      </div>
    </button>
  </div>
</div>

@push('auth-scripts')
<script>
function fillDemo(user, pass) {
  document.getElementById('username').value = user;
  document.getElementById('password').value = pass;
}
</script>
@endpush
@endsection
