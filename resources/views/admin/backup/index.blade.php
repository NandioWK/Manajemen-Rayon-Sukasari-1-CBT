<x-layouts.app title="Cadangan Data" :breadcrumbs="['Pengaturan' => null, 'Backup Database']">
    <x-slot:header>
        <div>
            <h1 class="font-display text-2xl font-extrabold text-brand dark:text-white">Cadangan Database Rayon Sukasari 1</h1>
            <p class="text-sm text-slate-500">Unduh berkas SQL dump seluruh struktur dan data sistem untuk pemulihan dan arsip berkala.</p>
        </div>
    </x-slot:header>

    <div class="grid gap-6 md:grid-cols-2">
        <x-card class="space-y-4">
            <div class="flex items-center gap-3">
                <div class="grid size-12 place-items-center rounded-xl bg-teal-100 text-teal-700 dark:bg-teal-950 dark:text-teal-300">
                    <i data-lucide="database" class="size-6"></i>
                </div>
                <div>
                    <h3 class="font-bold text-slate-900 dark:text-white">Basis Data: {{ $dbName }}</h3>
                    <p class="text-xs text-slate-500">MySQL Database · {{ $tableCount }} tabel terdaftar</p>
                </div>
            </div>

            <p class="text-sm text-slate-600 dark:text-slate-300">
                Fitur ini akan menghasilkan berkas cadangan berekstensi <code class="font-mono font-bold text-teal-600">.sql</code> yang mencakup skema tabel, data siswa, presensi, catatan kas, poin kedisiplinan, jurnal konseling, dan portofolio.
            </p>

            <div class="pt-2">
                <a href="{{ route('admin.backup.download') }}"
                   class="inline-flex w-full items-center justify-center gap-2 rounded-xl bg-teal-600 px-5 py-3 text-sm font-bold text-white shadow-soft transition hover:bg-teal-700 dark:bg-teal-500 dark:hover:bg-teal-600">
                    <i data-lucide="hard-drive-download" class="size-4"></i>
                    Unduh Berkas SQL Dump Sekarang
                </a>
            </div>
        </x-card>

        <x-card class="space-y-4">
            <h3 class="font-bold text-slate-900 dark:text-white">Petunjuk Keamanan & Pemulihan</h3>
            <ul class="space-y-2 text-xs text-slate-600 dark:text-slate-300">
                <li class="flex items-start gap-2">
                    <i data-lucide="check-circle" class="size-4 shrink-0 text-emerald-500 mt-0.5"></i>
                    <span>Lakukan pencadangan secara berkala setiap akhir bulan setelah rekapitulasi nilai dan kas rayon.</span>
                </li>
                <li class="flex items-start gap-2">
                    <i data-lucide="check-circle" class="size-4 shrink-0 text-emerald-500 mt-0.5"></i>
                    <span>Simpan berkas cadangan di media penyimpanan yang aman (Google Drive sekolah atau flashdisk eksternal).</span>
                </li>
                <li class="flex items-start gap-2">
                    <i data-lucide="check-circle" class="size-4 shrink-0 text-emerald-500 mt-0.5"></i>
                    <span>Untuk memulihkan data, Anda dapat mengimpor berkas SQL dump melalui phpMyAdmin Laragon atau terminal MySQL.</span>
                </li>
            </ul>
        </x-card>
    </div>
</x-layouts.app>

