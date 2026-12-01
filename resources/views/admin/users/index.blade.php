@php
    $columns = [
        ['data' => 'name', 'title' => 'Pengguna', 'html' => true],
        ['data' => 'username', 'title' => 'Username'],
        ['data' => 'role', 'title' => 'Peran', 'html' => true],
        ['data' => 'rayon_nama', 'title' => 'Rayon', 'orderable' => false],
        ['data' => 'is_active', 'title' => 'Status', 'html' => true],
        ['data' => 'aksi', 'title' => 'Aksi', 'orderable' => false, 'html' => true, 'className' => 'text-right'],
    ];
@endphp

<x-layouts.app title="Kelola User" :breadcrumbs="['Kelola User']">
    <x-slot:header>
        <div>
            <h1 class="font-display text-2xl font-extrabold text-brand dark:text-white">{{ $role === 'guru' ? 'Data Guru' : 'Kelola User' }}</h1>
            <p class="text-sm text-slate-500">Akun admin, guru, dan siswa. Aktivasi akun baru ada di dashboard admin.</p>
        </div>
        <div class="flex gap-2">
            <x-button :href="route('admin.siswa.import')" variant="outline" icon="upload">Impor Siswa</x-button>
            <x-button :href="route('admin.users.create')" icon="plus">Tambah Akun</x-button>
        </div>
    </x-slot:header>

    <x-card :padding="false">
        <form id="filter-users" class="grid gap-3 border-b border-slate-100 p-4 sm:grid-cols-2 dark:border-slate-800" onsubmit="return false">
            <x-select name="role" placeholder="Semua peran" :selected="$role" :options="['admin' => 'Admin', 'guru' => 'Guru', 'siswa' => 'Siswa']" />
            @if ($rayons->count() > 1)
                <x-select name="rayon_id" placeholder="Semua rayon" :options="$rayons->pluck('name', 'id')->all()" />
            @endif
            <x-select name="status" placeholder="Semua status" :options="['1' => 'Aktif', '0' => 'Nonaktif']" />
        </form>
        <x-datatable id="tbl-users" :url="route('admin.users.data')" :columns="$columns" filters="#filter-users" :order="[[0, 'asc']]" />
    </x-card>
</x-layouts.app>
