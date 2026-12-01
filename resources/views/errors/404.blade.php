<x-layouts.base title="404 · Tidak Ditemukan">
    <div class="grid min-h-screen place-items-center px-6">
        <div class="max-w-md text-center">
            <div class="mx-auto mb-6 grid size-20 place-items-center rounded-3xl bg-brand-50 text-brand-500 dark:bg-slate-800">
                <i data-lucide="map-pin-off" class="size-10"></i>
            </div>
            <p class="font-display text-6xl font-extrabold text-brand dark:text-white">404</p>
            <h1 class="mt-2 font-display text-xl font-bold">Halaman tidak ditemukan</h1>
            <p class="mt-2 text-sm text-slate-500">Alamat yang Anda tuju tidak ada atau sudah dipindahkan.</p>
            <div class="mt-6 flex justify-center gap-3">
                <x-button :href="auth()->check() ? route('dashboard') : route('login')" icon="house">Kembali ke Beranda</x-button>
            </div>
        </div>
    </div>
</x-layouts.base>
