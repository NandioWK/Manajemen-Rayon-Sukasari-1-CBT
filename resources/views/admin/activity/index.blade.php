@php
    $columns = [
        ['data' => 'created_at', 'title' => 'Waktu Aktivitas'],
        ['data' => 'user_nama', 'title' => 'Pengguna', 'html' => true],
        ['data' => 'action', 'title' => 'Aktivitas / Event', 'html' => true],
        ['data' => 'detail', 'title' => 'Data / Payload', 'html' => true],
        ['data' => 'ip', 'title' => 'Alamat IP', 'html' => true],
    ];
@endphp

<x-layouts.app title="Activity Log" :breadcrumbs="['Pengaturan' => null, 'Activity Log']">
    <x-slot:header>
        <div>
            <h1 class="font-display text-2xl font-extrabold text-brand dark:text-white">Audit Log & Rekam Jejak Sistem</h1>
            <p class="text-sm text-slate-500">Log transparansi mutasi data, presensi, keuangan, dan aktivitas pengguna Rayon Sukasari 1.</p>
        </div>
    </x-slot:header>

    {{-- Stats Cards --}}
    <div class="grid gap-4 sm:grid-cols-3">
        <x-stat-card label="Total Rekam Jejak" :value="$stats['total']" icon="history" tone="primary" />
        <x-stat-card label="Aktivitas Hari Ini" :value="$stats['today']" icon="activity" tone="success" />
        <x-stat-card label="Pengguna Aktif Bertransaksi" :value="$stats['users']" icon="user-check" />
    </div>

    {{-- Table Card with Filters --}}
    <x-card :padding="false">
        <form id="filter-activity" class="grid gap-3 border-b border-slate-100 p-4 sm:grid-cols-4 dark:border-slate-800" onsubmit="return false">
            <x-select name="action" placeholder="Semua Jenis Aksi" :options="$actions->combine($actions)->all()" />
            <x-select name="user_id" placeholder="Semua Pengguna" :options="$users->pluck('name', 'id')->all()" />
            <x-input type="date" name="from" placeholder="Dari Tanggal" />
            <x-input type="date" name="to" placeholder="Sampai Tanggal" />
        </form>

        <x-datatable id="tbl-activity" :url="route('admin.activity.data')" :columns="$columns" filters="#filter-activity" :order="[[0, 'desc']]" />
    </x-card>
</x-layouts.app>

