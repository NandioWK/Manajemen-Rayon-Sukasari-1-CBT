<x-layouts.guest title="Masuk">
    {{-- Pill Switcher Masuk / Daftar --}}
    <div class="mb-6 grid grid-cols-2 rounded-full border border-sky-200/80 bg-[#EEF4F9]/90 p-1 text-xs font-semibold dark:border-slate-700 dark:bg-slate-800/70" role="navigation" aria-label="Pilihan autentikasi">
        <span class="flex min-h-[34px] items-center justify-center rounded-full bg-white text-[#0070E0] shadow-xs dark:bg-slate-900 dark:text-sky-300" aria-current="page">
            Masuk
        </span>
        <a href="{{ route('register') }}" class="flex min-h-[34px] items-center justify-center rounded-full text-slate-500 transition-colors hover:text-slate-900 dark:text-slate-400 dark:hover:text-white">
            Daftar Akun
        </a>
    </div>

    <div class="mb-5">
        <p class="text-[11px] font-semibold uppercase tracking-wider text-[#0070E0] dark:text-sky-400">Akses Internal</p>
        <h1 class="mt-1 text-xl font-semibold text-slate-900 dark:text-white">Selamat Datang di Portal Rayon</h1>
        <p class="mt-1 text-xs leading-relaxed text-slate-500 dark:text-slate-400">
            Masuk menggunakan NIS siswa atau username pembimbing/admin.
        </p>
    </div>

    <div class="mb-4 space-y-2" aria-live="polite">
        <x-flash />
        @if ($errors->has('login'))
            <x-alert variant="danger" :dismissible="false">{{ $errors->first('login') }}</x-alert>
        @endif
    </div>

    <form method="POST" action="{{ route('login.store') }}" class="space-y-4" novalidate
          x-data="{
              showPass: false,
              capsLock: false,
              submitting: false,
              checkCaps(e) {
                  if (e && typeof e.getModifierState === 'function') {
                      this.capsLock = e.getModifierState('CapsLock');
                  }
              }
          }"
          @submit="submitting = true">
        @csrf

        <div>
            <label for="f-username" class="mb-1.5 block text-xs font-medium text-slate-700 dark:text-slate-200">
                Username / NIS <span class="text-danger" aria-hidden="true">*</span>
            </label>
            <input id="f-username" name="username" type="text" value="{{ old('username') }}"
                   placeholder="contoh: 12309801…" autocomplete="username" spellcheck="false" autocapitalize="off" required
                   aria-invalid="{{ $errors->has('username') ? 'true' : 'false' }}"
                   @if($errors->has('username')) aria-describedby="f-username-error" @endif
                   class="block min-h-[44px] w-full rounded-xl border bg-white/95 px-3.5 py-2 text-sm text-slate-900 placeholder:text-slate-400 transition-colors focus:outline-none focus:ring-2 dark:bg-slate-800/90 dark:text-white {{ $errors->has('username') ? 'border-danger focus:border-danger focus:ring-danger/20' : 'border-sky-200/90 focus:border-[#0A84FF] focus:ring-[#0A84FF]/20 dark:border-slate-700' }}">
            @error('username')
                <p id="f-username-error" class="mt-1.5 text-xs font-medium text-danger" role="alert">{{ $message }}</p>
            @enderror
        </div>

        <div>
            <div class="mb-1.5 flex items-center justify-between gap-2">
                <label for="f-password" class="block text-xs font-medium text-slate-700 dark:text-slate-200">
                    Kata Sandi <span class="text-danger" aria-hidden="true">*</span>
                </label>
                <span x-show="capsLock" x-cloak aria-live="polite" class="text-[11px] font-medium text-amber-700 dark:text-amber-400">
                    Caps Lock aktif
                </span>
            </div>
            <div class="relative">
                <input id="f-password" name="password" :type="showPass ? 'text' : 'password'"
                       @keydown="checkCaps($event)" @keyup="checkCaps($event)"
                       placeholder="Masukkan kata sandi…" autocomplete="current-password" required
                       aria-invalid="{{ $errors->has('password') ? 'true' : 'false' }}"
                       @if($errors->has('password')) aria-describedby="f-password-error" @endif
                       class="block min-h-[44px] w-full rounded-xl border bg-white/95 py-2 pl-3.5 pr-10 text-sm text-slate-900 placeholder:text-slate-400 transition-colors focus:outline-none focus:ring-2 dark:bg-slate-800/90 dark:text-white {{ $errors->has('password') ? 'border-danger focus:border-danger focus:ring-danger/20' : 'border-sky-200/90 focus:border-[#0A84FF] focus:ring-[#0A84FF]/20 dark:border-slate-700' }}">
                <button type="button" @click="showPass = !showPass"
                        :aria-pressed="showPass.toString()"
                        class="absolute right-1.5 top-1/2 grid size-8 -translate-y-1/2 place-items-center rounded-lg text-slate-400 transition-colors hover:text-[#0070E0] dark:hover:text-sky-300"
                        aria-label="Tampilkan atau sembunyikan kata sandi">
                    <span x-show="!showPass"><i data-lucide="eye" class="size-4" aria-hidden="true"></i></span>
                    <span x-show="showPass" x-cloak><i data-lucide="eye-off" class="size-4" aria-hidden="true"></i></span>
                </button>
            </div>
            @error('password')
                <p id="f-password-error" class="mt-1.5 text-xs font-medium text-danger" role="alert">{{ $message }}</p>
            @enderror
        </div>

        <div class="flex flex-wrap items-center justify-between gap-2 text-xs">
            <label class="inline-flex min-h-[34px] cursor-pointer items-center gap-2 text-slate-600 select-none dark:text-slate-400">
                <input type="checkbox" name="remember" class="size-4 rounded border-sky-300 text-[#0070E0] focus:ring-[#0A84FF]/20 dark:border-slate-600 dark:bg-slate-800">
                <span>Ingat sesi saya</span>
            </label>
            <span class="text-slate-400">Lupa sandi? Hubungi Admin</span>
        </div>

        <button type="submit" :disabled="submitting"
                class="sky-pill-primary inline-flex min-h-[46px] w-full items-center justify-between rounded-full py-1.5 pr-1.5 pl-5 text-sm font-semibold text-white transition-transform hover:-translate-y-0.5 disabled:cursor-wait disabled:opacity-70">
            <span x-text="submitting ? 'Memverifikasi…' : 'Masuk Portal'">Masuk Portal</span>
            <span class="grid size-8 place-items-center rounded-full bg-white text-[#0070E0]">
                <i x-show="!submitting" data-lucide="chevron-right" class="size-4" aria-hidden="true"></i>
                <i x-show="submitting" x-cloak data-lucide="refresh-cw" class="size-4 animate-spin" aria-hidden="true"></i>
            </span>
        </button>
    </form>

    <p class="mt-5 border-t border-slate-200/80 pt-4 text-center text-xs text-slate-500 dark:border-slate-800">
        Belum punya akun rayon?
        <a href="{{ route('register') }}" class="font-semibold text-[#0070E0] hover:underline dark:text-sky-400">Daftar di sini</a>
    </p>
</x-layouts.guest>
