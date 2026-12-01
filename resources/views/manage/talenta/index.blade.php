@php
    $columns = [
        ['data' => 'user_id', 'title' => 'Siswa', 'html' => true],
        ['data' => 'headline', 'title' => 'Keahlian / Fokus'],
        ['data' => 'keahlian', 'title' => 'Top Skills', 'html' => true],
        ['data' => 'is_featured', 'title' => 'Unggulan', 'html' => true],
        ['data' => 'is_verified', 'title' => 'Publikasi', 'html' => true],
        ['data' => 'aksi', 'title' => 'Aksi', 'orderable' => false, 'html' => true, 'className' => 'text-right'],
    ];
@endphp

<x-layouts.app title="Talenta Siswa" :breadcrumbs="['Konten Publik' => null, 'Talenta']">
    <x-slot:header>
        <div>
            <h1 class="font-display text-2xl font-extrabold text-brand dark:text-white">Direktori Talenta & Portofolio Siswa</h1>
            <p class="text-sm text-slate-500">Eksplorasi minat, keahlian khusus, karya kreatif, dan profil talenta Rayon Sukasari 1.</p>
        </div>
    </x-slot:header>

    {{-- Stats Cards --}}
    <div class="grid gap-4 sm:grid-cols-3">
        <x-stat-card label="Total Profil Talenta" :value="$stats['total']" icon="sparkles" tone="primary" />
        <x-stat-card label="Talenta Unggulan" :value="$stats['featured']" icon="star" tone="warning" />
        <x-stat-card label="Terverifikasi & Tayang" :value="$stats['verified']" icon="check-circle" tone="success" />
    </div>

    {{-- Table Card with Filters --}}
    <x-card :padding="false">
        <form id="filter-talenta" class="grid gap-3 border-b border-slate-100 p-4 sm:grid-cols-2 dark:border-slate-800" onsubmit="return false">
            <x-select name="status" placeholder="Semua Status Profil" :options="['featured' => 'Hanya Talenta Unggulan (★)', 'verified' => 'Hanya Terverifikasi']" />
        </form>

        <x-datatable id="tbl-talenta" :url="route($panel . '.talenta.data')" :columns="$columns" filters="#filter-talenta" />
    </x-card>
</x-layouts.app>

