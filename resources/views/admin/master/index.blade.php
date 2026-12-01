<x-layouts.app title="Master Data" :breadcrumbs="['Master Data']">
    <x-slot:header>
        <div>
            <h1 class="font-display text-2xl font-extrabold text-brand dark:text-white">Master Data</h1>
            <p class="text-sm text-slate-500">Kelola data acuan yang dipakai seluruh modul sistem.</p>
        </div>
    </x-slot:header>

    <div class="grid gap-4 sm:grid-cols-2 xl:grid-cols-3">
        @foreach ($entities as $e)
            <a href="{{ route('admin.master.entity', $e['key']) }}"
               class="group flex items-start gap-4 rounded-2xl border border-slate-200 bg-white p-5 shadow-soft transition hover:-translate-y-0.5 hover:border-brand-500 hover:shadow-lg dark:border-slate-800 dark:bg-slate-900">
                <div class="grid size-12 shrink-0 place-items-center rounded-xl bg-brand-50 text-brand-600 transition group-hover:bg-brand group-hover:text-accent dark:bg-slate-800">
                    <i data-lucide="{{ $e['icon'] }}" class="size-6"></i>
                </div>
                <div class="min-w-0">
                    <h2 class="font-display font-bold">{{ $e['label'] }}</h2>
                    <p class="mt-0.5 text-sm text-slate-500">{{ $e['description'] }}</p>
                    <x-badge variant="primary" class="mt-2">{{ $e['count'] }} data</x-badge>
                </div>
            </a>
        @endforeach
    </div>

    <x-card title="Data Pengguna" subtitle="Siswa dan guru dikelola dari menu Anggota.">
        <div class="flex flex-wrap gap-2">
            <x-button :href="route('admin.siswa.index')" variant="secondary" icon="users">Data Siswa</x-button>
            <x-button :href="route('admin.users.index', ['role' => 'guru'])" variant="secondary" icon="graduation-cap">Data Guru</x-button>
            <x-button :href="route('admin.users.index')" variant="secondary" icon="settings">Kelola User</x-button>
        </div>
    </x-card>
</x-layouts.app>
