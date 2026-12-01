@php
    $columns = [
        ['data' => 'tanggal', 'title' => 'Tanggal'],
        ['data' => 'siswa_nama', 'title' => 'Siswa', 'html' => true],
        ['data' => 'topik', 'title' => 'Topik Bimbingan'],
        ['data' => 'status', 'title' => 'Status', 'html' => true],
        ['data' => 'guru_nama', 'title' => 'Guru Pembimbing'],
        ['data' => 'aksi', 'title' => 'Aksi', 'orderable' => false, 'html' => true, 'className' => 'text-right'],
    ];
@endphp

<x-layouts.app title="Jurnal Bimbingan" :breadcrumbs="['Disiplin' => null, 'Jurnal Bimbingan']">
    <x-slot:header>
        <div>
            <h1 class="font-display text-2xl font-extrabold text-brand dark:text-white">Jurnal Bimbingan Konseling & Rayon</h1>
            <p class="text-sm text-slate-500">Catatan pendampingan personal, bimbingan akademik, dan tindak lanjut siswa Rayon Sukasari 1.</p>
        </div>
        <div class="flex flex-wrap items-center gap-2">
            <x-button :href="route($panel . '.jurnal.create')" icon="plus">Catat Bimbingan</x-button>
        </div>
    </x-slot:header>

    {{-- Stats Cards --}}
    <div class="grid gap-4 sm:grid-cols-3">
        <x-stat-card label="Total Sesi Bimbingan" :value="$stats['total']" icon="notebook-pen" tone="primary" />
        <x-stat-card label="Dalam Pembinaan" :value="$stats['open']" icon="clock" tone="warning" />
        <x-stat-card label="Tuntas / Selesai" :value="$stats['selesai']" icon="check-circle" tone="success" />
    </div>

    {{-- Table Card with Filters --}}
    <x-card :padding="false">
        <form id="filter-jurnal" class="grid gap-3 border-b border-slate-100 p-4 sm:grid-cols-3 dark:border-slate-800" onsubmit="return false">
            <x-select name="status" placeholder="Semua Status Bimbingan" :options="$statuses" />
            <x-select name="user_id" placeholder="Filter Siswa" :options="$siswaList->pluck('name', 'id')->all()" />
        </form>

        <x-datatable id="tbl-jurnal" :url="route($panel . '.jurnal.data')" :columns="$columns" filters="#filter-jurnal" :order="[[0, 'desc']]" />
    </x-card>
</x-layouts.app>

