@php
    $columns = [
        ['data' => 'judul', 'title' => 'Nama Kegiatan', 'html' => true],
        ['data' => 'kategori', 'title' => 'Kategori', 'html' => true],
        ['data' => 'status', 'title' => 'Status', 'html' => true],
        ['data' => 'tanggal_mulai', 'title' => 'Tanggal Pelaksanaan'],
        ['data' => 'peserta_count', 'title' => 'Peserta Hadir', 'html' => true],
        ['data' => 'aksi', 'title' => 'Aksi', 'orderable' => false, 'html' => true, 'className' => 'text-right'],
    ];
@endphp

<x-layouts.app title="Kegiatan Rayon" :breadcrumbs="['Konten Publik' => null, 'Kegiatan']">
    <x-slot:header>
        <div>
            <h1 class="font-display text-2xl font-extrabold text-brand dark:text-white">Kegiatan Rayon Sukasari 1</h1>
            <p class="text-sm text-slate-500">Agenda kumpul rayon, keputrian, bakti sosial, dan dokumentasi aktivitas siswa.</p>
        </div>
        <div class="flex flex-wrap items-center gap-2">
            <x-button :href="route($panel . '.kegiatan.create')" icon="plus">Tambah Kegiatan</x-button>
        </div>
    </x-slot:header>

    {{-- Stats Cards --}}
    <div class="grid gap-4 sm:grid-cols-2 lg:grid-cols-4">
        <x-stat-card label="Total Kegiatan" :value="$stats['total']" icon="calendar-days" tone="primary" />
        <x-stat-card label="Sedang Berjalan" :value="$stats['berjalan']" icon="activity" tone="success" />
        <x-stat-card label="Direncanakan" :value="$stats['rencana']" icon="clock" tone="primary" />
        <x-stat-card label="Telah Selesai" :value="$stats['selesai']" icon="check-circle" />
    </div>

    {{-- Table Card with Filters --}}
    <x-card :padding="false">
        <form id="filter-kegiatan" class="grid gap-3 border-b border-slate-100 p-4 sm:grid-cols-2 dark:border-slate-800" onsubmit="return false">
            <x-select name="kategori" placeholder="Semua Kategori" :options="collect($kategoris)->mapWithKeys(fn($k) => [$k->value => ucfirst($k->value)])->all()" />
            <x-select name="status" placeholder="Semua Status" :options="collect($statuses)->mapWithKeys(fn($s) => [$s->value => ucfirst($s->value)])->all()" />
        </form>

        <x-datatable id="tbl-kegiatan" :url="route($panel . '.kegiatan.data')" :columns="$columns" filters="#filter-kegiatan" :order="[[3, 'desc']]" />
    </x-card>
</x-layouts.app>

