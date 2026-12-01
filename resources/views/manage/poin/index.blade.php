@php
    $columns = [
        ['data' => 'user_id', 'title' => 'Siswa', 'html' => true],
        ['data' => 'type', 'title' => 'Jenis', 'html' => true],
        ['data' => 'point_value', 'title' => 'Poin', 'html' => true],
        ['data' => 'title', 'title' => 'Perihal / Alasan'],
        ['data' => 'kategori_nama', 'title' => 'Kategori'],
        ['data' => 'created_at', 'title' => 'Tanggal'],
        ['data' => 'pembuat', 'title' => 'Dicatat Oleh'],
        ['data' => 'aksi', 'title' => 'Aksi', 'orderable' => false, 'html' => true, 'className' => 'text-right'],
    ];
@endphp

<x-layouts.app title="Poin Kedisiplinan" :breadcrumbs="['Disiplin' => null, 'Poin Kedisiplinan']">
    <x-slot:header>
        <div>
            <h1 class="font-display text-2xl font-extrabold text-brand dark:text-white">Poin Kedisiplinan & Apresiasi</h1>
            <p class="text-sm text-slate-500">Pencatatan pelanggaran tata tertib dan apresiasi prestasi karakter siswa Rayon Sukasari 1.</p>
        </div>
        <div class="flex flex-wrap items-center gap-2">
            <x-button :href="route($panel . '.poin.create')" icon="plus">Tambah Catatan Poin</x-button>
        </div>
    </x-slot:header>

    @if (session('wa_link'))
        <div class="mb-4 flex flex-wrap items-center justify-between gap-3 rounded-2xl border border-emerald-200 bg-emerald-50/80 px-4 py-3 text-xs dark:border-emerald-900 dark:bg-emerald-950/40">
            <span class="font-semibold text-emerald-800 dark:text-emerald-200">Tautan notifikasi WhatsApp untuk orang tua/siswa siap dikirim:</span>
            <a href="{{ session('wa_link') }}" target="_blank" rel="noopener noreferrer"
               class="inline-flex items-center gap-1.5 rounded-xl bg-emerald-600 px-3.5 py-1.5 font-bold text-white shadow-xs transition hover:bg-emerald-700">
                <i data-lucide="message-circle" class="size-3.5"></i>
                <span>Kirim WhatsApp Sekarang</span>
            </a>
        </div>
    @endif

    {{-- Stats Cards --}}
    <div class="grid gap-4 sm:grid-cols-2 lg:grid-cols-4">
        <x-stat-card label="Total Catatan" :value="$stats['total_records']" icon="clipboard-list" tone="primary" />
        <x-stat-card label="Poin Apresiasi" :value="$stats['total_apresiasi']" icon="award" tone="success" />
        <x-stat-card label="Catatan Pelanggaran" :value="$stats['total_pelanggaran']" icon="alert-triangle" tone="warning" />
        <x-stat-card label="Siswa Tercatat" :value="$stats['siswa_bermasalah']" icon="users" />
    </div>

    {{-- Table Card with Filters --}}
    <x-card :padding="false">
        <form id="filter-poin" class="grid gap-3 border-b border-slate-100 p-4 sm:grid-cols-4 dark:border-slate-800" onsubmit="return false">
            <x-select name="type" placeholder="Semua Jenis Poin" :options="collect($types)->mapWithKeys(fn($t) => [$t->value => $t->label()])->all()" />
            <x-select name="user_id" placeholder="Filter Per Siswa" :options="$siswaList->pluck('name', 'id')->all()" />
            <x-input type="date" name="from" placeholder="Dari Tanggal" />
            <x-input type="date" name="to" placeholder="Sampai Tanggal" />
        </form>

        <x-datatable id="tbl-poin" :url="route($panel . '.poin.data')" :columns="$columns" filters="#filter-poin" :order="[[5, 'desc']]" />
    </x-card>
</x-layouts.app>

