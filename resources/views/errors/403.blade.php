<x-layouts.base title="403 · Akses Ditolak">
    <div class="grid min-h-screen place-items-center px-6">
        <div class="max-w-md text-center">
            <div class="mx-auto mb-6 grid size-20 place-items-center rounded-3xl bg-red-50 text-danger dark:bg-red-950/40">
                <i data-lucide="shield-x" class="size-10"></i>
            </div>
            <p class="font-display text-6xl font-extrabold text-brand dark:text-white">403</p>
            <h1 class="mt-2 font-display text-xl font-bold">Akses ditolak</h1>
            <p class="mt-2 text-sm text-slate-500">Anda tidak memiliki hak akses untuk membuka halaman ini.</p>
            <div class="mt-6 flex justify-center gap-3">
                <x-button :href="auth()->check() ? route('dashboard') : route('login')" icon="house">Kembali ke Beranda</x-button>
            </div>
        </div>
    </div>
</x-layouts.base>
