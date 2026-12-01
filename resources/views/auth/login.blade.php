<x-layouts.guest title="Masuk">
    {{-- Segmented Tab Switcher --}}
    <div class="mb-6 grid grid-cols-2 gap-1 rounded-2xl bg-slate-100/90 p-1 text-xs font-bold dark:bg-slate-800/90">
        <span class="flex items-center justify-center gap-2 rounded-xl bg-white py-2.5 text-[#4C5DF1] shadow-xs dark:bg-slate-900 dark:text-white">
            <i data-lucide="log-in" class="size-4"></i>
            <span>Masuk (Login)</span>
        </span>
        <a href="{{ route('register') }}"
           class="flex items-center justify-center gap-2 rounded-xl py-2.5 text-slate-500 transition hover:bg-white/60 hover:text-[#4C5DF1] dark:text-slate-400 dark:hover:bg-slate-700/40 dark:hover:text-white">
            <i data-lucide="user-plus" class="size-4"></i>
            <span>Daftar Akun</span>
        </a>
    </div>

    <div class="mb-5">
        <span class="inline-flex items-center gap-1.5 rounded-full bg-indigo-50 px-2.5 py-0.5 text-[10px] font-bold uppercase tracking-wider text-[#4C5DF1] dark:bg-indigo-950/60 dark:text-indigo-300">
            <span class="size-1.5 rounded-full bg-[#4C5DF1] animate-pulse"></span> Akses Anggota &amp; Pembimbing
        </span>
        <h1 class="font-display mt-2 text-2xl sm:text-[26px] font-black tracking-tight text-slate-900 dark:text-white">
            Selamat Datang di Portal Rayon
        </h1>
        <p class="mt-1 text-xs sm:text-[13px] text-slate-500 dark:text-slate-400 font-medium leading-relaxed">
            Masuk menggunakan <strong class="text-slate-700 dark:text-slate-200">NIS siswa</strong> atau <strong class="text-slate-700 dark:text-slate-200">username pembimbing/admin</strong>.
        </p>
    </div>

    <div class="space-y-3 mb-4">
        <x-flash />

        @if ($errors->has('login'))
            <x-alert variant="danger" :dismissible="false">{{ $errors->first('login') }}</x-alert>
        @endif
    </div>

    <form method="POST" action="{{ route('login.store') }}" class="space-y-4" novalidate
          x-data="{
              username: @js(old('username', '')),
              password: '',
              showPass: false,
              capsLock: false,
              submitting: false,
              filledToast: '',
              get identityHint() {
                  const u = this.username.trim();
                  if (!u) return '';
                  if (/^\d{7,10}$/.test(u)) return 'Terdeteksi format NIS Siswa';
                  if (/^(guru|admin)/i.test(u)) return 'Terdeteksi akun Pengelola / Pembimbing';
                  return 'Format username valid';
              },
              fillDemo(u, p, label) {
                  this.username = u;
                  this.password = p;
                  this.filledToast = label;
                  setTimeout(() => { if (this.filledToast === label) this.filledToast = ''; }, 2200);
                  this.$nextTick(() => document.getElementById('f-username')?.focus());
              }
          }"
          @submit="submitting = true">
        @csrf

        {{-- Username / NIS / NUPTK --}}
        <div>
            <div class="mb-1.5 flex items-center justify-between gap-2">
                <label for="f-username" class="block text-sm font-semibold text-slate-700 dark:text-slate-200">
                    Username / NIS / NUPTK <span class="text-danger" aria-hidden="true">*</span>
                </label>
                <span x-show="identityHint" x-cloak x-transition.opacity
                      class="rounded-full bg-indigo-50 px-2 py-0.5 text-[10px] font-bold text-[#4C5DF1] dark:bg-indigo-950/60 dark:text-indigo-300"
                      x-text="identityHint"></span>
            </div>
            <div class="relative">
                <i data-lucide="user-round" class="pointer-events-none absolute left-3.5 top-1/2 size-[18px] -translate-y-1/2 text-slate-400"></i>
                <input id="f-username" name="username" type="text" x-model="username"
                       placeholder="contoh: 12309801" autocomplete="username" autofocus required
                       aria-invalid="{{ $errors->has('username') ? 'true' : 'false' }}"
                       class="block w-full rounded-xl border bg-white py-2.5 pl-10 pr-3.5 text-sm text-slate-900 shadow-sm transition placeholder:text-slate-400 focus:outline-none focus:ring-4 dark:bg-slate-800 dark:text-white {{ $errors->has('username') ? 'border-danger focus:border-danger focus:ring-danger/15' : 'border-slate-300 focus:border-[#4C5DF1] focus:ring-indigo-500/15 dark:border-slate-700' }}">
            </div>
            @error('username')
                <p class="mt-1.5 text-xs font-medium text-danger" role="alert">{{ $message }}</p>
            @enderror
        </div>

        {{-- Password dengan CapsLock Warning & Show/Hide Toggle --}}
        <div>
            <div class="mb-1.5 flex items-center justify-between gap-2">
                <label for="f-password" class="block text-sm font-semibold text-slate-700 dark:text-slate-200">
                    Kata Sandi (Password) <span class="text-danger" aria-hidden="true">*</span>
                </label>
                <span x-show="capsLock" x-cloak x-transition.opacity
                      class="inline-flex items-center gap-1 rounded-full bg-amber-50 px-2 py-0.5 text-[10px] font-bold text-amber-700 dark:bg-amber-950/60 dark:text-amber-300">
                    <i data-lucide="alert-triangle" class="size-3"></i> Caps Lock Aktif
                </span>
            </div>
            <div class="relative">
                <i data-lucide="lock-keyhole" class="pointer-events-none absolute left-3.5 top-1/2 size-[18px] -translate-y-1/2 text-slate-400"></i>
                <input id="f-password" name="password" :type="showPass ? 'text' : 'password'" x-model="password"
                       @keyup="capsLock = $event.getModifierState && $event.getModifierState('CapsLock')"
                       @keydown="capsLock = $event.getModifierState && $event.getModifierState('CapsLock')"
                       placeholder="Masukkan kata sandi" autocomplete="current-password" required
                       aria-invalid="{{ $errors->has('password') ? 'true' : 'false' }}"
                       class="block w-full rounded-xl border bg-white py-2.5 pl-10 pr-11 text-sm text-slate-900 shadow-sm transition placeholder:text-slate-400 focus:outline-none focus:ring-4 dark:bg-slate-800 dark:text-white {{ $errors->has('password') ? 'border-danger focus:border-danger focus:ring-danger/15' : 'border-slate-300 focus:border-[#4C5DF1] focus:ring-indigo-500/15 dark:border-slate-700' }}">
                <button type="button" @click="showPass = !showPass"
                        class="absolute right-3 top-1/2 -translate-y-1/2 rounded-lg p-1 text-slate-400 transition hover:bg-slate-100 hover:text-slate-600 dark:hover:bg-slate-700 dark:hover:text-slate-200"
                        aria-label="Tampilkan atau sembunyikan password">
                    <span x-show="!showPass"><i data-lucide="eye" class="size-[18px]"></i></span>
                    <span x-show="showPass" x-cloak><i data-lucide="eye-off" class="size-[18px]"></i></span>
                </button>
            </div>
            @error('password')
                <p class="mt-1.5 text-xs font-medium text-danger" role="alert">{{ $message }}</p>
            @enderror
        </div>

        <div class="flex items-center justify-between text-xs pt-0.5">
            <label class="flex items-center gap-2 text-slate-600 dark:text-slate-400 font-medium cursor-pointer select-none">
                <input type="checkbox" name="remember" class="size-4 rounded border-slate-300 text-[#4C5DF1] focus:ring-[#4C5DF1]/20 dark:border-slate-600 dark:bg-slate-800">
                <span>Ingat sesi login saya</span>
            </label>
            <span class="text-[11px] text-slate-400">Butuh reset? Hubungi Admin</span>
        </div>

        <button type="submit"
                :disabled="submitting"
                class="btn-shimmer group flex w-full items-center justify-center gap-2 rounded-2xl bg-[#4C5DF1] px-6 py-3.5 text-sm font-bold text-white shadow-lg shadow-indigo-500/25 transition-all hover:bg-indigo-600 active:scale-[0.98] disabled:cursor-wait disabled:opacity-75">
            <i x-show="!submitting" data-lucide="log-in" class="size-4.5 transition-transform group-hover:translate-x-0.5"></i>
            <i x-show="submitting" x-cloak data-lucide="refresh-cw" class="size-4.5 animate-spin"></i>
            <span x-text="submitting ? 'Memverifikasi akun…' : 'Masuk ke Portal'">Masuk ke Portal</span>
        </button>

        @if (app()->environment('local'))
            <details class="mt-4 rounded-2xl border border-indigo-100 bg-indigo-50/60 p-4 text-xs dark:border-slate-700 dark:bg-slate-800/80">
                <summary class="flex cursor-pointer items-center justify-between font-bold text-[#4C5DF1] dark:text-indigo-300 select-none">
                    <span class="inline-flex items-center gap-1.5">
                        <i data-lucide="sparkles" class="size-3.5"></i>
                        <span>Akun Demo Lokal (Klik 1x untuk isi)</span>
                    </span>
                    <span x-show="filledToast" x-cloak x-transition.opacity class="rounded-full bg-emerald-100 px-2 py-0.5 text-[10px] font-bold text-emerald-700" x-text="filledToast + ' terisi ✓'"></span>
                </summary>
                <div class="mt-3 grid grid-cols-1 sm:grid-cols-2 gap-2">
                    <button type="button" @click="fillDemo('admin', 'admin12345', 'Admin')"
                            class="flex flex-col items-start rounded-xl border border-indigo-200/70 bg-white p-2.5 text-left transition hover:-translate-y-0.5 hover:border-[#4C5DF1] hover:shadow-xs dark:border-slate-700 dark:bg-slate-900">
                        <span class="font-bold text-slate-900 dark:text-white">Admin</span>
                        <span class="font-mono text-[10px] text-slate-500">admin / admin12345</span>
                    </button>
                    <button type="button" @click="fillDemo('guru01', 'guru12345', 'Guru')"
                            class="flex flex-col items-start rounded-xl border border-indigo-200/70 bg-white p-2.5 text-left transition hover:-translate-y-0.5 hover:border-[#4C5DF1] hover:shadow-xs dark:border-slate-700 dark:bg-slate-900">
                        <span class="font-bold text-slate-900 dark:text-white">Guru</span>
                        <span class="font-mono text-[10px] text-slate-500">guru01 / guru12345</span>
                    </button>
                    <button type="button" @click="fillDemo('12309801', 'siswa12345', 'Siswa')"
                            class="flex flex-col items-start rounded-xl border border-indigo-200/70 bg-white p-2.5 text-left transition hover:-translate-y-0.5 hover:border-[#4C5DF1] hover:shadow-xs dark:border-slate-700 dark:bg-slate-900">
                        <span class="font-bold text-slate-900 dark:text-white">Siswa (Khanza - Ketua)</span>
                        <span class="font-mono text-[10px] text-slate-500">12309801 / siswa12345</span>
                    </button>
                    <button type="button" @click="fillDemo('12309805', 'siswa12345', 'Pengurus')"
                            class="flex flex-col items-start rounded-xl border border-indigo-200/70 bg-white p-2.5 text-left transition hover:-translate-y-0.5 hover:border-[#4C5DF1] hover:shadow-xs dark:border-slate-700 dark:bg-slate-900">
                        <span class="font-bold text-slate-900 dark:text-white">Pengurus (Cantika)</span>
                        <span class="font-mono text-[10px] text-slate-500">12309805 / siswa12345</span>
                    </button>
                </div>
            </details>
        @endif
    </form>

    <div class="mt-5 rounded-2xl border border-dashed border-slate-200 p-3.5 text-center text-xs text-slate-500 dark:border-slate-800">
        Belum memiliki akun rayon?
        <a href="{{ route('register') }}" class="font-bold text-[#4C5DF1] hover:underline ml-1">Buat Akun Baru &rarr;</a>
    </div>
</x-layouts.guest>
