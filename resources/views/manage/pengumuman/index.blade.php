@php
    $columns = [
        ['data' => 'title', 'title' => 'Judul', 'html' => true],
        ['data' => 'priority', 'title' => 'Prioritas', 'html' => true],
        ['data' => 'rayon_nama', 'title' => 'Rayon', 'orderable' => false],
        ['data' => 'penulis', 'title' => 'Dibuat Oleh', 'orderable' => false],
        ['data' => 'published_at', 'title' => 'Tayang'],
        ['data' => 'aksi', 'title' => 'Aksi', 'orderable' => false, 'html' => true, 'className' => 'text-right'],
    ];
@endphp

<x-layouts.app title="Pengumuman" :breadcrumbs="['Pengumuman']">
    <x-slot:header>
        <div>
            <h1 class="font-display text-2xl font-extrabold text-brand dark:text-white">Pengumuman</h1>
            <p class="text-sm text-slate-500">Setiap pengumuman baru otomatis mengirim notifikasi ke seluruh anggota rayon.</p>
        </div>
        @can('create', \App\Models\Pengumuman::class)
            <x-button :href="route($panel.'.pengumuman.create')" icon="plus">Buat Pengumuman</x-button>
        @endcan
    </x-slot:header>

    <x-card :padding="false">
        <form id="filter-pengumuman" class="border-b border-slate-100 p-4 sm:max-w-xs dark:border-slate-800" onsubmit="return false">
            <x-select name="priority" placeholder="Semua prioritas" :options="['biasa' => 'Biasa', 'penting' => 'Penting', 'darurat' => 'Darurat']" />
        </form>
        <x-datatable id="tbl-pengumuman" :url="route($panel.'.pengumuman.data')" :columns="$columns" filters="#filter-pengumuman" :order="[[4, 'desc']]" />
    </x-card>
</x-layouts.app>
