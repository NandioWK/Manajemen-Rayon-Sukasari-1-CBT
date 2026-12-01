@php
    $columns = [
        ['data' => 'date', 'title' => 'Tanggal'],
        ['data' => 'type', 'title' => 'Jenis', 'html' => true],
        ['data' => 'amount', 'title' => 'Nominal', 'html' => true],
        ['data' => 'kategori_nama', 'title' => 'Kategori'],
        ['data' => 'description', 'title' => 'Keterangan'],
        ['data' => 'pembuat', 'title' => 'Dicatat Oleh'],
        ['data' => 'aksi', 'title' => 'Aksi', 'orderable' => false, 'html' => true, 'className' => 'text-right'],
    ];
@endphp

<x-layouts.app title="Uang Kas Rayon" :breadcrumbs="['Keuangan' => null, 'Uang Kas']">
    <x-slot:header>
        <div>
            <h1 class="font-display text-2xl font-extrabold text-brand dark:text-white">Uang Kas Rayon Sukasari 1</h1>
            <p class="text-sm text-slate-500">Transparansi arus kas masuk, pengeluaran rayon, dan saldo terkini.</p>
        </div>
        <div class="flex flex-wrap items-center gap-2">
            @can('create', \App\Models\UangKas::class)
                <x-button :href="route($panel . '.kas.create')" icon="plus">Catat Transaksi</x-button>
            @endcan
        </div>
    </x-slot:header>

    {{-- Stats Cards --}}
    <div class="grid gap-4 sm:grid-cols-2 lg:grid-cols-4">
        <x-stat-card label="Saldo Kas Rayon" :value="'Rp ' . number_format($stats['saldo'], 0, ',', '.')" icon="wallet" tone="primary" />
        <x-stat-card label="Total Kas Masuk" :value="'Rp ' . number_format($stats['total_masuk'], 0, ',', '.')" icon="arrow-down-left" tone="success" />
        <x-stat-card label="Total Kas Keluar" :value="'Rp ' . number_format($stats['total_keluar'], 0, ',', '.')" icon="arrow-up-right" tone="warning" />
        <x-stat-card label="Total Transaksi" :value="$stats['transaksi']" icon="receipt" />
    </div>

    {{-- Table Card with Filters --}}
    <x-card :padding="false">
        <form id="filter-kas" class="grid gap-3 border-b border-slate-100 p-4 sm:grid-cols-4 dark:border-slate-800" onsubmit="return false">
            <x-select name="type" placeholder="Semua Jenis (Masuk / Keluar)" :options="collect($types)->mapWithKeys(fn($t) => [$t->value => ucfirst($t->value)])->all()" />
            <x-select name="kategori_kas_id" placeholder="Semua Kategori Kas" :options="$kategoris->pluck('nama', 'id')->all()" />
            <x-input type="date" name="from" placeholder="Dari Tanggal" />
            <x-input type="date" name="to" placeholder="Sampai Tanggal" />
        </form>

        <x-datatable id="tbl-kas" :url="route($panel . '.kas.data')" :columns="$columns" filters="#filter-kas" :order="[[0, 'desc']]" />
    </x-card>
</x-layouts.app>

