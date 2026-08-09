<!DOCTYPE html>
<html lang="id" class="h-full">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>@yield('auth-title', 'Masuk') – ChemEdu</title>
  <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&family=JetBrains+Mono:wght@400;500;600&family=Poppins:wght@500;600;700;800&display=swap" rel="stylesheet">
  <script src="https://cdn.tailwindcss.com"></script>
  <link rel="stylesheet" href="{{ asset('css/chemeddu.css') }}">
  <style>
    /* Custom Scrollbar */
    ::-webkit-scrollbar { width: 6px; height: 6px; }
    ::-webkit-scrollbar-track { background: var(--bg-body); }
    ::-webkit-scrollbar-thumb { background: var(--edu-primary); border-radius: 9999px; }
    ::-webkit-scrollbar-thumb:hover { background: var(--edu-hover); }

    /* Auth card - Modern Edu */
    .auth-glass {
      background: var(--pure-white);
      border: 1px solid var(--slate-200);
      border-radius: 24px;
      box-shadow: 0 20px 40px rgba(147,59,163,0.08);
      position: relative;
    }

    /* Inputs */
    .auth-input {
      width: 100%;
      padding: 14px 16px 14px 44px;
      background: var(--slate-50);
      border: 1px solid var(--slate-200);
      border-radius: 12px;
      font-size: 15px;
      font-family: var(--font-sans);
      color: var(--slate-900);
      transition: all 0.2s ease;
      outline: none;
    }
    .auth-input::placeholder { color: var(--slate-400); }
    .auth-input:focus {
      border-color: var(--edu-primary);
      box-shadow: 0 0 0 4px rgba(147, 59, 163, 0.15);
      background: var(--pure-white);
    }
    .input-icon {
      position: absolute;
      left: 14px;
      top: 50%;
      transform: translateY(-50%);
      color: var(--slate-400);
      pointer-events: none;
      transition: color 0.2s;
    }
    .input-wrapper:focus-within .input-icon {
      color: var(--edu-primary);
    }

    /* Button */
    .auth-btn {
      width: 100%;
      padding: 14px;
      background: var(--edu-primary);
      color: var(--pure-white);
      border: none;
      border-radius: 12px;
      font-size: 16px;
      font-weight: 700;
      font-family: var(--font-heading);
      cursor: pointer;
      transition: all 0.3s ease;
      box-shadow: 0 4px 14px 0 rgba(147, 59, 163, 0.39);
    }
    .auth-btn:hover {
      background: var(--edu-hover);
      box-shadow: 0 6px 20px rgba(147,59,163,0.3);
      transform: translateY(-2px);
    }
    .auth-btn:active { transform: translateY(0); box-shadow: 0 4px 14px 0 rgba(147, 59, 163, 0.39); }

    .bg-pattern {
      position: fixed; inset: 0; z-index: -2;
      background-color: var(--bg-body);
      background-image: 
        radial-gradient(circle at 15% 50%, rgba(147, 59, 163, 0.08), transparent 30%),
        radial-gradient(circle at 85% 30%, rgba(79, 70, 229, 0.08), transparent 30%);
    }

    /* Form animation */
    @keyframes formFadeIn {
      from { opacity: 0; transform: translateY(16px); }
      to   { opacity: 1; transform: translateY(0); }
    }
    .auth-glass { animation: formFadeIn 0.5s cubic-bezier(0.4, 0, 0.2, 1) forwards; }
  </style>
</head>
<body class="min-h-screen flex flex-col justify-between relative overflow-x-hidden overflow-y-auto antialiased">

  <div class="bg-pattern"></div>

  {{-- Top Bar / Branding --}}
  <header class="relative z-10 w-full max-w-6xl mx-auto px-6 pt-8 flex items-center justify-between">
    <a href="/" class="flex items-center gap-3 group">
      <div class="w-12 h-12 rounded-xl flex items-center justify-center text-white bg-[var(--edu-primary)] shadow-md transition-transform duration-300 group-hover:scale-105">
        <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><path d="M10 2v7.31"/><path d="M14 9.3V1.99"/><path d="M8.5 2h7"/><path d="M14 9.3a6.5 6.5 0 1 1-4 0"/></svg>
      </div>
      <span class="text-2xl font-heading font-bold text-slate-900 tracking-tight">
        ChemEdu
      </span>
    </a>
  </header>

  {{-- Main Scrollable Content Container --}}
  <main class="relative z-10 w-full max-w-md mx-auto px-4 py-8 sm:py-12 my-auto">
    <div class="auth-glass overflow-hidden">
      <div class="p-8 sm:p-10">
        {{-- Header / Logo --}}
        <div class="text-center mb-8">
          <div class="w-16 h-16 rounded-2xl mx-auto mb-4 flex items-center justify-center bg-[var(--edu-light)] text-[var(--edu-primary)] transition-transform hover:scale-110 duration-300">
            <svg xmlns="http://www.w3.org/2000/svg" width="32" height="32" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2"><path d="M10 2v7.31"/><path d="M14 9.3V1.99"/><path d="M8.5 2h7"/><path d="M14 9.3a6.5 6.5 0 1 1-4 0"/></svg>
          </div>
          <h1 class="text-3xl font-heading font-bold text-slate-900">
            Selamat Datang!
          </h1>
          <p class="text-[15px] mt-2 font-medium text-slate-500">Akses platform belajar kimia interaktif</p>
        </div>

        {{-- Tab Toggle --}}
        <div class="flex bg-slate-100 rounded-xl p-1 mb-8">
          <a href="{{ route('login') }}" class="flex-1 text-center py-2.5 rounded-lg transition-all duration-300 text-[14px] font-bold
            {{ request()->routeIs('login')
                ? 'bg-white text-[var(--edu-primary)] shadow-sm'
                : 'text-slate-500 hover:text-slate-700' }}">
            Masuk
          </a>
          <a href="{{ route('register') }}" class="flex-1 text-center py-2.5 rounded-lg transition-all duration-300 text-[14px] font-bold
            {{ request()->routeIs('register')
                ? 'bg-white text-[var(--edu-primary)] shadow-sm'
                : 'text-slate-500 hover:text-slate-700' }}">
            Daftar Baru
          </a>
        </div>

        @yield('auth-content')
      </div>
    </div>

    {{-- Footer credit --}}
    <p class="text-center text-[13px] mt-8 font-medium text-slate-400">
      &copy; {{ date('Y') }} ChemEdu &middot; EduTech SMA
    </p>
  </main>

  {{-- Footer space --}}
  <footer class="relative z-10 py-4"></footer>

  <script>
    function togglePwd(id) {
      const el = document.getElementById(id);
      if (el) el.type = el.type === 'password' ? 'text' : 'password';
    }
  </script>
  @stack('auth-scripts')
</body>
</html>
