<x-layouts.guest title="Daftar Akun">
    {{-- Pill Switcher Masuk / Daftar --}}
    <div class="mb-6 grid grid-cols-2 rounded-full border border-sky-200/80 bg-[#EEF4F9]/90 p-1 text-xs font-semibold dark:border-slate-700 dark:bg-slate-800/70" role="navigation" aria-label="Pilihan autentikasi">
        <a href="{{ route('login') }}" class="flex min-h-[34px] items-center justify-center rounded-full text-slate-500 transition-colors hover:text-slate-900 dark:text-slate-400 dark:hover:text-white">
            Masuk
        </a>
        <span class="flex min-h-[34px] items-center justify-center rounded-full bg-white text-[#0070E0] shadow-xs dark:bg-slate-900 dark:text-sky-300" aria-current="page">
            Daftar Akun
        </span>
    </div>

    <div class="mb-5">
        <p class="text-[11px] font-semibold uppercase tracking-wider text-[#0070E0] dark:text-sky-400">Registrasi Anggota</p>
        <h1 class="mt-1 text-xl font-semibold text-slate-900 dark:text-white">Daftar Akun Rayon</h1>
        <p class="mt-1 text-xs leading-relaxed text-slate-500 dark:text-slate-400">
            Akun baru perlu diaktifkan oleh Admin atau Guru Pembimbing sebelum dapat digunakan.
        </p>
    </div>

    <form method="POST" action="{{ route('register.store') }}" class="space-y-4" novalidate
          x-data="{ role: @js(old('role', 'siswa')), submitting: false }"
          @submit="submitting = true">
        @csrf

        <div>
            <span class="mb-1.5 block text-xs font-medium text-slate-700 dark:text-slate-200">
                Daftar Sebagai <span class="text-danger">*</span>
            </span>
            <div class="grid grid-cols-2 gap-2.5">
                <label @click="role = 'siswa'"
                       :class="role === 'siswa' ? 'border-[#0A84FF] bg-sky-50 text-[#0070E0] dark:bg-sky-950/50 dark:text-sky-300' : 'border-sky-200/80 bg-white text-slate-700 dark:border-slate-700 dark:bg-slate-800 dark:text-slate-200'"
                       class="flex min-h-[40px] cursor-pointer items-center justify-center rounded-xl border px-3 py-2 text-xs font-semibold transition-colors">
                    <input type="radio" name="role" value="siswa" x-model="role" class="sr-only" required>
                    Siswa Rayon
                </label>
                <label @click="role = 'guru'"
                       :class="role === 'guru' ? 'border-[#0A84FF] bg-sky-50 text-[#0070E0] dark:bg-sky-950/50 dark:text-sky-300' : 'border-sky-200/80 bg-white text-slate-700 dark:border-slate-700 dark:bg-slate-800 dark:text-slate-200'"
                       class="flex min-h-[40px] cursor-pointer items-center justify-center rounded-xl border px-3 py-2 text-xs font-semibold transition-colors">
                    <input type="radio" name="role" value="guru" x-model="role" class="sr-only" required>
                    Guru Rayon
                </label>
            </div>
            @error('role')
                <p class="mt-1 text-xs text-danger" role="alert">{{ $message }}</p>
            @enderror
        </div>

        <x-input name="name" label="Nama Lengkap" placeholder="Nama sesuai data sekolah" autocomplete="name" required />

        <div class="grid gap-4 sm:grid-cols-2">
            <x-input name="email" type="email" label="Email" placeholder="nama@email.com" autocomplete="email" required />
            <x-input name="username" label="Username / NIS" placeholder="contoh: 12309822" maxlength="12" autocomplete="username" hint="4–12 karakter" required />
        </div>

        <div class="grid gap-4 sm:grid-cols-2">
            <x-input name="password" type="password" label="Kata Sandi" placeholder="8–15 karakter" autocomplete="new-password" required />
            <x-input name="password_confirmation" type="password" label="Konfirmasi Sandi" placeholder="Ulangi sandi" autocomplete="new-password" required />
        </div>

        <button type="submit" :disabled="submitting"
                class="sky-pill-primary inline-flex min-h-[46px] w-full items-center justify-between rounded-full py-1.5 pr-1.5 pl-5 text-sm font-semibold text-white transition-transform hover:-translate-y-0.5 disabled:cursor-wait disabled:opacity-70">
            <span x-text="submitting ? 'Mendaftarkan…' : 'Daftar Akun'">Daftar Akun</span>
            <span class="grid size-8 place-items-center rounded-full bg-white text-[#0070E0]">
                <i x-show="!submitting" data-lucide="chevron-right" class="size-4" aria-hidden="true"></i>
                <i x-show="submitting" x-cloak data-lucide="refresh-cw" class="size-4 animate-spin" aria-hidden="true"></i>
            </span>
        </button>
    </form>

    <p class="mt-5 border-t border-slate-200/80 pt-4 text-center text-xs text-slate-500 dark:border-slate-800">
        Sudah punya akun aktif?
        <a href="{{ route('login') }}" class="font-semibold text-[#0070E0] hover:underline dark:text-sky-400">Masuk</a>
    </p>
</x-layouts.guest>
