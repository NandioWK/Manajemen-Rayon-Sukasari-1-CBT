@php
    $manage = $panel !== 'pengurus';
    $columns = array_values(array_filter([
        ['data' => 'name', 'title' => 'Siswa', 'html' => true],
        ['data' => 'username', 'title' => 'NIS'],
        ['data' => 'rombel_nama', 'title' => 'Rombel', 'orderable' => false],
        ['data' => 'jurusan_nama', 'title' => 'Jurusan', 'orderable' => false],
        ['data' => 'angkatan', 'title' => 'Angkatan'],
        $manage ? ['data' => 'total_poin', 'title' => 'Poin', 'html' => true] : null,
        ['data' => 'is_active', 'title' => 'Akun', 'html' => true],
        ['data' => 'aksi', 'title' => 'Aksi', 'orderable' => false, 'html' => true, 'className' => 'text-right'],
    ]));
    $q = fn () => request()->only(['rombel_id', 'jurusan_id', 'tingkat', 'angkatan', 'status', 'rayon_id']);
@endphp

<x-layouts.app title="Data Siswa" :breadcrumbs="['Data Siswa']">
    <x-slot:header>
        <div>
            <h1 class="font-display text-2xl font-extrabold text-brand dark:text-white">Data Siswa</h1>
            <p class="text-sm text-slate-500">Kelola anggota rayon: cari, filter, ubah, impor, dan ekspor.</p>
        </div>
        @if ($manage)
            <div class="flex flex-wrap gap-2" x-data>
                <x-button :href="\Illuminate\Support\Facades\Route::has($panel . '.alumni.index') ? route($panel . '.alumni.index') : route('alumni.index')" variant="secondary" icon="graduation-cap">Data Alumni</x-button>
                <x-button :href="route($panel.'.siswa.import')" variant="outline" icon="upload">Impor Excel</x-button>
                <x-button type="button" variant="outline" icon="file-spreadsheet"
                          @click="window.location = '{{ route($panel.'.siswa.export') }}?' + new URLSearchParams(new FormData(document.getElementById('filter-siswa')))">Ekspor Excel</x-button>
                <x-button type="button" variant="outline" icon="file-text"
                          @click="window.location = '{{ route($panel.'.siswa.pdf') }}?' + new URLSearchParams(new FormData(document.getElementById('filter-siswa')))">Cetak PDF</x-button>
                <x-button :href="route($panel.'.siswa.create')" icon="plus">Tambah Siswa</x-button>
            </div>
        @endif
    </x-slot:header>

    @php
        $alumniUrl = \Illuminate\Support\Facades\Route::has($panel . '.alumni.index') ? route($panel . '.alumni.index') : route('alumni.index');
    @endphp

    {{-- Navigasi Cepat Siswa Aktif vs Alumni --}}
    <div class="mb-4 flex items-center gap-2">
        <span class="inline-flex items-center gap-2 rounded-xl bg-brand px-4 py-2 text-xs font-bold text-white shadow-soft">
            <i data-lucide="users" class="size-4"></i>
            <span>Siswa Aktif (Kelas 10, 11, 12)</span>
        </span>
        <a href="{{ $alumniUrl }}"
           class="inline-flex items-center gap-2 rounded-xl border border-slate-200 bg-white px-4 py-2 text-xs font-bold text-slate-700 shadow-sm transition hover:bg-slate-50 dark:border-slate-800 dark:bg-slate-900 dark:text-slate-200 dark:hover:bg-slate-800">
            <i data-lucide="graduation-cap" class="size-4 text-teal-600 dark:text-teal-400"></i>
            <span>Alumni Rayon Sukasari 1</span>
        </a>
    </div>

    <x-card :padding="false">
        <form id="filter-siswa" class="grid gap-3 border-b border-slate-100 p-4 sm:grid-cols-2 lg:grid-cols-5 dark:border-slate-800" onsubmit="return false">
            @if ($rayons->count() > 1)
                <x-select name="rayon_id" placeholder="Semua rayon" :options="$rayons->pluck('name', 'id')->all()" />
            @endif
            <x-select name="jurusan_id" placeholder="Semua jurusan" :options="$jurusans->pluck('nama', 'id')->all()" />
            <x-select name="rombel_id" placeholder="Semua rombel" :options="$rombels->pluck('nama', 'id')->all()" />
            <x-select name="tingkat" placeholder="Semua tingkat" :options="['10' => 'Kelas 10', '11' => 'Kelas 11', '12' => 'Kelas 12']" />
            <x-select name="angkatan" placeholder="Semua angkatan" :options="array_combine($angkatans, $angkatans)" />
            <x-select name="status" placeholder="Semua status akun" :options="['1' => 'Aktif', '0' => 'Nonaktif']" />
        </form>

        <x-datatable id="tbl-siswa" :url="route($panel.'.siswa.data')" :columns="$columns" filters="#filter-siswa" :order="[[0, 'asc']]" />
    </x-card>
</x-layouts.app>
