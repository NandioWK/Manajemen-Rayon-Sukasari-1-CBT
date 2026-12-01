@php
    $columns = [
        ['data' => 'user_id', 'title' => 'Siswa Berprestasi', 'html' => true],
        ['data' => 'judul', 'title' => 'Prestasi & Penyelenggara', 'html' => true],
        ['data' => 'tingkat', 'title' => 'Tingkat', 'html' => true],
        ['data' => 'kategori', 'title' => 'Kategori'],
        ['data' => 'tanggal', 'title' => 'Tanggal'],
        ['data' => 'status_verifikasi', 'title' => 'Status', 'html' => true],
        ['data' => 'aksi', 'title' => 'Aksi', 'orderable' => false, 'html' => true, 'className' => 'text-right'],
    ];
@endphp

<x-layouts.app title="Prestasi Siswa" :breadcrumbs="['Konten Publik' => null, 'Prestasi']">
    <x-slot:header>
        <div>
            <h1 class="font-display text-2xl font-extrabold text-brand dark:text-white">Prestasi Siswa Rayon Sukasari 1</h1>
            <p class="text-sm text-slate-500">Rekam jejak kejuaraan lomba akademik, kompetensi kejuruan, dan olahraga seni.</p>
        </div>
        <div class="flex flex-wrap items-center gap-2">
            <x-button :href="route('public.prestasi')" target="_blank" variant="outline" icon="external-link">Halaman Publik</x-button>
            <x-button :href="route($panel . '.prestasi.create')" icon="plus">Tambah Prestasi</x-button>
        </div>
    </x-slot:header>

    <div x-data="{ verifyUrl: '', verifyJudul: '', verifySiswa: '', verifyPoin: 10, beriPoin: true }" class="space-y-5">
        {{-- Stats Cards --}}
        <div class="grid gap-4 sm:grid-cols-2 lg:grid-cols-4">
            <x-stat-card label="Total Prestasi" :value="$stats['total']" icon="trophy" tone="primary" />
            <x-stat-card label="Terverifikasi" :value="$stats['verified']" icon="check-circle" tone="success" />
            <x-stat-card label="Menunggu Validasi" :value="$stats['pending']" icon="clock" tone="warning" />
            <x-stat-card label="Tingkat Nasional/Int." :value="$stats['nasional']" icon="award" tone="primary" />
        </div>

        {{-- Table Card with Filters --}}
        <x-card :padding="false">
            <form id="filter-prestasi" class="grid gap-3 border-b border-slate-100 p-4 sm:grid-cols-3 dark:border-slate-800" onsubmit="return false">
                <x-select name="tingkat" placeholder="Semua Tingkat" :options="$tingkats" />
                <x-select name="status_verifikasi" placeholder="Semua Status Verifikasi" :options="collect($statuses)->mapWithKeys(fn($s) => [$s->value => $s->label()])->all()" />
                <x-input type="number" name="tahun" placeholder="Tahun Prestasi (mis. 2025)" />
            </form>

            <x-datatable id="tbl-prestasi" :url="route($panel . '.prestasi.data')" :columns="$columns" filters="#filter-prestasi" :order="[[4, 'desc']]" />
        </x-card>

        {{-- Modal Verifikasi & Apresiasi Poin SOP --}}
        <x-modal name="verify-prestasi" title="Verifikasi Prestasi & Apresiasi Poin" maxWidth="md">
            <form method="POST" :action="verifyUrl" class="space-y-4">
                @csrf
                @method('PATCH')
                <input type="hidden" name="status" value="verified">

                <div class="rounded-xl bg-slate-50 p-3.5 text-sm dark:bg-slate-800/70">
                    <p class="font-bold text-slate-900 dark:text-white" x-text="verifyJudul"></p>
                    <p class="text-xs text-slate-500 mt-0.5">Oleh: <span x-text="verifySiswa"></span></p>
                </div>

                <label class="flex items-start gap-2.5 rounded-xl border border-emerald-200 bg-emerald-50/60 p-3 text-sm dark:border-emerald-900 dark:bg-emerald-950/30 cursor-pointer">
                    <input type="checkbox" name="beri_poin" value="1" x-model="beriPoin" class="mt-0.5 size-4 rounded border-slate-300 text-emerald-600">
                    <div>
                        <span class="font-bold text-emerald-900 dark:text-emerald-200">Berikan Apresiasi Poin SOP Otomatis</span>
                        <span class="block text-xs text-emerald-700 dark:text-emerald-400">Menambahkan poin positif ke total kedisiplinan siswa secara otomatis (tidak ganda).</span>
                    </div>
                </label>

                <div x-show="beriPoin" x-cloak>
                    <label class="mb-1 block text-xs font-semibold text-slate-600 dark:text-slate-300">Jumlah Poin Apresiasi</label>
                    <input type="number" name="poin_apresiasi" x-model="verifyPoin" min="1" max="100"
                           class="w-full rounded-xl border border-slate-300 px-3 py-2 text-sm dark:border-slate-700 dark:bg-slate-900 dark:text-white">
                    <p class="mt-1 text-[11px] text-slate-400">Saran SOP: Sekolah +5, Kota +10, Provinsi +15, Nasional +20, Internasional +25.</p>
                </div>

                <div class="flex justify-end gap-2 pt-2">
                    <x-button type="button" variant="outline" @click="$dispatch('close-modal', 'verify-prestasi')">Batal</x-button>
                    <x-button type="submit" variant="success" icon="check">Verifikasi Sekarang</x-button>
                </div>
            </form>
        </x-modal>
    </div>
</x-layouts.app>
