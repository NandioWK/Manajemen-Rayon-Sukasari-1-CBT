<x-layouts.guest title="Daftar Akun">
    {{-- Segmented Tab Switcher --}}
    <div class="mb-6 grid grid-cols-2 gap-1 rounded-2xl bg-slate-100/90 p-1 text-xs font-bold dark:bg-slate-800/90">
        <a href="{{ route('login') }}"
           class="flex items-center justify-center gap-2 rounded-xl py-2.5 text-slate-500 transition hover:bg-white/60 hover:text-[#4C5DF1] dark:text-slate-400 dark:hover:bg-slate-700/40 dark:hover:text-white">
            <i data-lucide="log-in" class="size-4"></i>
            <span>Masuk (Login)</span>
        </a>
        <span class="flex items-center justify-center gap-2 rounded-xl bg-white py-2.5 text-[#4C5DF1] shadow-xs dark:bg-slate-900 dark:text-white">
            <i data-lucide="user-plus" class="size-4"></i>
            <span>Daftar Akun</span>
        </span>
    </div>

    <div class="mb-5">
        <span class="inline-flex items-center gap-1.5 rounded-full bg-orange-50 px-2.5 py-0.5 text-[10px] font-bold uppercase tracking-wider text-[#FF5500] dark:bg-orange-950/60 dark:text-orange-300">
            <span class="size-1.5 rounded-full bg-[#FF5500] animate-pulse"></span> Pendaftaran Anggota Baru
        </span>
        <h1 class="font-display mt-2 text-2xl sm:text-[26px] font-black tracking-tight text-slate-900 dark:text-white">
            Buat Akun Rayon Sukasari 1
        </h1>
        <p class="mt-1 text-xs sm:text-[13px] text-slate-500 dark:text-slate-400 font-medium leading-relaxed">
            Lengkapi identitas di bawah ini. Akun baru akan ditinjau dan diaktifkan oleh Admin Rayon sebelum digunakan.
        </p>
    </div>

    <form method="POST" action="{{ route('register.store') }}" class="space-y-4" novalidate
          x-data="{
              role: @js(old('role', 'siswa')),
              username: @js(old('username', '')),
              password: '',
              confirm: '',
              showPass: false,
              showConfirm: false,
              submitting: false,
              get usernameValid() {
                  return /^[A-Za-z0-9._-]{4,12}$/.test(this.username);
              },
              get passLen() {
                  return this.password.length;
              },
              get passStatus() {
                  const len = this.passLen;
                  if (len === 0) return { pct: 0, color: 'bg-slate-200', text: 'Gunakan 8–15 karakter', tone: 'text-slate-400' };
                  if (len < 8) return { pct: Math.round((len / 8) * 50), color: 'bg-amber-500', text: `Kurang ${8 - len} karakter lagi (min 8)`, tone: 'text-amber-600 dark:text-amber-400' };
                  if (len > 15) return { pct: 100, color: 'bg-rose-500', text: `Terlalu panjang (maks 15 karakter, saat ini ${len})`, tone: 'text-rose-600 dark:text-rose-400' };
                  const hasMix = /[A-Za-z]/.test(this.password) && /\d/.test(this.password);
                  return hasMix
                      ? { pct: 100, color: 'bg-emerald-500', text: `Sandi kuat & sesuai (${len}/15 karakter)`, tone: 'text-emerald-600 dark:text-emerald-400' }
                      : { pct: 75, color: 'bg-[#4C5DF1]', text: `Panjang sesuai (${len}/15), tambahkan angka agar lebih kuat`, tone: 'text-[#4C5DF1] dark:text-indigo-400' };
              },
              get passwordsMatch() {
                  if (!this.confirm) return null;
                  return this.password === this.confirm;
              }
          }"
          @submit="submitting = true">
        @csrf

        {{-- Interactive Role Card Selector --}}
        <div>
            <span class="mb-2 block text-sm font-semibold text-slate-700 dark:text-slate-200">
                Daftar Sebagai <span class="text-danger" aria-hidden="true">*</span>
            </span>
            <div class="grid grid-cols-2 gap-3">
                <label @click="role = 'siswa'"
                       :class="role === 'siswa' ? 'border-[#4C5DF1] bg-indigo-50/70 ring-4 ring-indigo-500/10 dark:border-indigo-400 dark:bg-indigo-950/40' : 'border-slate-200 bg-white hover:border-slate-300 dark:border-slate-700 dark:bg-slate-800/60'"
                       class="group relative flex cursor-pointer items-center gap-3 rounded-2xl border p-3.5 transition-all">
                    <input type="radio" name="role" value="siswa" x-model="role" class="sr-only" required>
                    <div :class="role === 'siswa' ? 'bg-[#4C5DF1] text-white shadow-sm shadow-indigo-500/30' : 'bg-slate-100 text-slate-500 dark:bg-slate-700 dark:text-slate-300'"
                         class="grid size-10 shrink-0 place-items-center rounded-xl transition-colors">
                        <i data-lucide="graduation-cap" class="size-5"></i>
                    </div>
                    <div class="min-w-0">
                        <span class="block text-xs font-extrabold text-slate-900 dark:text-white">Siswa Rayon</span>
                        <span class="block text-[10px] text-slate-500 dark:text-slate-400 truncate">Pakai NIS sekolah</span>
                    </div>
                </label>

                <label @click="role = 'guru'"
                       :class="role === 'guru' ? 'border-[#4C5DF1] bg-indigo-50/70 ring-4 ring-indigo-500/10 dark:border-indigo-400 dark:bg-indigo-950/40' : 'border-slate-200 bg-white hover:border-slate-300 dark:border-slate-700 dark:bg-slate-800/60'"
                       class="group relative flex cursor-pointer items-center gap-3 rounded-2xl border p-3.5 transition-all">
                    <input type="radio" name="role" value="guru" x-model="role" class="sr-only" required>
                    <div :class="role === 'guru' ? 'bg-[#4C5DF1] text-white shadow-sm shadow-indigo-500/30' : 'bg-slate-100 text-slate-500 dark:bg-slate-700 dark:text-slate-300'"
                         class="grid size-10 shrink-0 place-items-center rounded-xl transition-colors">
                        <i data-lucide="briefcase" class="size-5"></i>
                    </div>
                    <div class="min-w-0">
                        <span class="block text-xs font-extrabold text-slate-900 dark:text-white">Guru Rayon</span>
                        <span class="block text-[10px] text-slate-500 dark:text-slate-400 truncate">Pakai NUPTK / kode</span>
                    </div>
                </label>
            </div>
            @error('role')
                <p class="mt-1.5 text-xs font-medium text-danger" role="alert">{{ $message }}</p>
            @enderror
        </div>

        {{-- Nama Lengkap --}}
        <x-input name="name" label="Nama Lengkap" icon="id-card" placeholder="Nama lengkap sesuai data sekolah" autocomplete="name" required />

        {{-- Email & Username Responsive Grid --}}
        <div class="grid gap-4 sm:grid-cols-2">
            <x-input name="email" type="email" label="Alamat Email" icon="mail" placeholder="nama@email.com" autocomplete="email" required />

            <div>
                <div class="mb-1.5 flex items-center justify-between gap-2">
                    <label for="f-username" class="block text-sm font-semibold text-slate-700 dark:text-slate-200">
                        <span x-text="role === 'guru' ? 'Username / NUPTK' : 'Username / NIS'">Username / NIS</span>
                        <span class="text-danger" aria-hidden="true">*</span>
                    </label>
                    <span class="font-mono text-[10px] font-bold"
                          :class="username.length === 0 ? 'text-slate-400' : (usernameValid ? 'text-emerald-600 dark:text-emerald-400' : 'text-amber-600')"
                          x-text="username.length + '/12'">0/12</span>
                </div>
                <div class="relative">
                    <i data-lucide="user-round" class="pointer-events-none absolute left-3.5 top-1/2 size-[18px] -translate-y-1/2 text-slate-400"></i>
                    <input id="f-username" name="username" type="text" x-model="username" maxlength="12"
                           :placeholder="role === 'guru' ? 'contoh: guru02' : 'contoh: 12309822'"
                           autocomplete="username" required
                           aria-invalid="{{ $errors->has('username') ? 'true' : 'false' }}"
                           class="block w-full rounded-xl border bg-white py-2.5 pl-10 pr-8 text-sm text-slate-900 shadow-sm transition placeholder:text-slate-400 focus:outline-none focus:ring-4 dark:bg-slate-800 dark:text-white {{ $errors->has('username') ? 'border-danger focus:border-danger focus:ring-danger/15' : 'border-slate-300 focus:border-[#4C5DF1] focus:ring-indigo-500/15 dark:border-slate-600' }}">
                    <i x-show="usernameValid" x-cloak data-lucide="check-circle-2" class="pointer-events-none absolute right-2.5 top-1/2 size-4 -translate-y-1/2 text-emerald-500"></i>
                </div>
                @if ($errors->has('username'))
                    <p class="mt-1.5 text-xs font-medium text-danger" role="alert">{{ $errors->first('username') }}</p>
                @else
                    <p class="mt-1 text-[11px] text-slate-400">4–12 karakter (huruf, angka, `.`, `_`, `-`)</p>
                @endif
            </div>
        </div>

        {{-- Password & Konfirmasi Responsive Grid --}}
        <div class="grid gap-4 sm:grid-cols-2">
            <div>
                <label for="f-password" class="mb-1.5 block text-sm font-semibold text-slate-700 dark:text-slate-200">
                    Kata Sandi <span class="text-danger" aria-hidden="true">*</span>
                </label>
                <div class="relative">
                    <i data-lucide="lock-keyhole" class="pointer-events-none absolute left-3.5 top-1/2 size-[18px] -translate-y-1/2 text-slate-400"></i>
                    <input id="f-password" name="password" :type="showPass ? 'text' : 'password'" x-model="password"
                           placeholder="8–15 karakter" autocomplete="new-password" required
                           aria-invalid="{{ $errors->has('password') ? 'true' : 'false' }}"
                           class="block w-full rounded-xl border bg-white py-2.5 pl-10 pr-10 text-sm text-slate-900 shadow-sm transition placeholder:text-slate-400 focus:outline-none focus:ring-4 dark:bg-slate-800 dark:text-white {{ $errors->has('password') ? 'border-danger focus:border-danger focus:ring-danger/15' : 'border-slate-300 focus:border-[#4C5DF1] focus:ring-indigo-500/15 dark:border-slate-600' }}">
                    <button type="button" @click="showPass = !showPass" class="absolute right-2.5 top-1/2 -translate-y-1/2 text-slate-400 hover:text-slate-600" aria-label="Tampilkan sandi">
                        <span x-show="!showPass"><i data-lucide="eye" class="size-[18px]"></i></span>
                        <span x-show="showPass" x-cloak><i data-lucide="eye-off" class="size-[18px]"></i></span>
                    </button>
                </div>
                @error('password')
                    <p class="mt-1.5 text-xs font-medium text-danger" role="alert">{{ $message }}</p>
                @enderror
            </div>

            <div>
                <label for="f-password_confirmation" class="mb-1.5 block text-sm font-semibold text-slate-700 dark:text-slate-200">
                    Konfirmasi Sandi <span class="text-danger" aria-hidden="true">*</span>
                </label>
                <div class="relative">
                    <i data-lucide="shield-check" class="pointer-events-none absolute left-3.5 top-1/2 size-[18px] -translate-y-1/2 text-slate-400"></i>
                    <input id="f-password_confirmation" name="password_confirmation" :type="showConfirm ? 'text' : 'password'" x-model="confirm"
                           placeholder="Ulangi sandi" autocomplete="new-password" required
                           class="block w-full rounded-xl border border-slate-300 bg-white py-2.5 pl-10 pr-10 text-sm text-slate-900 shadow-sm transition placeholder:text-slate-400 focus:border-[#4C5DF1] focus:outline-none focus:ring-4 focus:ring-indigo-500/15 dark:border-slate-600 dark:bg-slate-800 dark:text-white">
                    <button type="button" @click="showConfirm = !showConfirm" class="absolute right-2.5 top-1/2 -translate-y-1/2 text-slate-400 hover:text-slate-600" aria-label="Tampilkan konfirmasi sandi">
                        <span x-show="!showConfirm"><i data-lucide="eye" class="size-[18px]"></i></span>
                        <span x-show="showConfirm" x-cloak><i data-lucide="eye-off" class="size-[18px]"></i></span>
                    </button>
                </div>
                <p x-show="passwordsMatch === true" x-cloak class="mt-1 text-[11px] font-bold text-emerald-600 dark:text-emerald-400">Konfirmasi sandi cocok ✓</p>
                <p x-show="passwordsMatch === false" x-cloak class="mt-1 text-[11px] font-semibold text-rose-600 dark:text-rose-400">Konfirmasi sandi belum cocok</p>
            </div>
        </div>

        {{-- Live Password Strength & Range Indicator (8–15 karakter) --}}
        <div class="rounded-2xl bg-slate-50 p-3 dark:bg-slate-800/60">
            <div class="flex items-center justify-between text-[11px] mb-1.5">
                <span class="font-bold text-slate-600 dark:text-slate-300">Keamanan &amp; Panjang Sandi</span>
                <span class="font-semibold" :class="passStatus.tone" x-text="passStatus.text">Gunakan 8–15 karakter</span>
            </div>
            <div class="h-1.5 w-full overflow-hidden rounded-full bg-slate-200 dark:bg-slate-700">
                <div class="h-full rounded-full transition-all duration-300" :class="passStatus.color" :style="`width: ${passStatus.pct}%`"></div>
            </div>
        </div>

        <button type="submit"
                :disabled="submitting"
                class="btn-shimmer group flex w-full items-center justify-center gap-2 rounded-2xl bg-[#4C5DF1] px-6 py-3.5 text-sm font-bold text-white shadow-lg shadow-indigo-500/25 transition-all hover:bg-indigo-600 active:scale-[0.98] disabled:cursor-wait disabled:opacity-75">
            <i x-show="!submitting" data-lucide="user-plus" class="size-4.5 transition-transform group-hover:scale-110"></i>
            <i x-show="submitting" x-cloak data-lucide="refresh-cw" class="size-4.5 animate-spin"></i>
            <span x-text="submitting ? 'Mendaftarkan akun…' : 'Daftar Sekarang'">Daftar Sekarang</span>
        </button>
    </form>

    <div class="mt-5 flex flex-wrap items-center justify-between gap-2 rounded-2xl border border-dashed border-slate-200 px-4 py-3 text-xs text-slate-500 dark:border-slate-800">
        <span>Sudah memiliki akun aktif?</span>
        <a href="{{ route('login') }}" class="font-bold text-[#4C5DF1] hover:underline">Masuk di sini &rarr;</a>
    </div>
</x-layouts.guest>
