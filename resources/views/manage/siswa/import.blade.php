<x-layouts.app title="Impor Siswa" :breadcrumbs="['Data Siswa' => route($panel.'.siswa.index'), 'Impor Excel']">
    <x-slot:header>
        <div>
            <h1 class="font-display text-2xl font-extrabold text-brand dark:text-white">Impor Siswa dari Excel</h1>
            <p class="text-sm text-slate-500">Semua baris harus valid. Jika ada satu yang salah, tidak ada data yang disimpan.</p>
        </div>
        <x-button :href="route($panel.'.siswa.template')" variant="outline" icon="download">Unduh Template</x-button>
    </x-slot:header>

    @if ($errors->has('file') && $errors->get('file') !== [])
        <x-alert variant="danger" title="Impor dibatalkan. Perbaiki kesalahan berikut:" :dismissible="false">
            <ul class="mt-1 list-inside list-disc space-y-0.5">
                @foreach (array_slice($errors->get('file'), 0, 25) as $msg)
                    <li>{{ $msg }}</li>
                @endforeach
            </ul>
            @if (count($errors->get('file')) > 25)
                <p class="mt-1 text-xs">…dan {{ count($errors->get('file')) - 25 }} kesalahan lain.</p>
            @endif
        </x-alert>
    @endif

    <div class="grid gap-6 lg:grid-cols-3">
        <x-card title="Unggah File" class="lg:col-span-2">
            <form method="POST" action="{{ route($panel.'.siswa.import.store') }}" enctype="multipart/form-data" class="space-y-5" novalidate>
                @csrf
                @if ($rayons->count() > 1)
                    <x-select name="rayon_id" label="Masukkan ke Rayon" placeholder="Pilih rayon" :options="$rayons->pluck('name', 'id')->all()" required />
                @else
                    <input type="hidden" name="rayon_id" value="{{ $rayons->first()?->id ?? 1 }}">
                @endif
                <x-input name="file" type="file" label="File Excel (.xlsx / .xls / .csv)" accept=".xlsx,.xls,.csv" required hint="Maksimal 2MB." />
                <div class="flex justify-end">
                    <x-button type="submit" icon="upload">Impor Sekarang</x-button>
                </div>
            </form>
        </x-card>

        <x-card title="Format Kolom">
            <ul class="space-y-2 text-sm text-slate-600 dark:text-slate-300">
                <li><code class="rounded bg-slate-100 px-1.5 dark:bg-slate-800">nis</code> — 4–12 karakter, unik</li>
                <li><code class="rounded bg-slate-100 px-1.5 dark:bg-slate-800">nama</code></li>
                <li><code class="rounded bg-slate-100 px-1.5 dark:bg-slate-800">email</code> — unik</li>
                <li><code class="rounded bg-slate-100 px-1.5 dark:bg-slate-800">rombel</code> — persis seperti master (mis. PPLG XI-3)</li>
                <li><code class="rounded bg-slate-100 px-1.5 dark:bg-slate-800">angkatan</code> — tahun masuk</li>
                <li><code class="rounded bg-slate-100 px-1.5 dark:bg-slate-800">gender</code> — L / P</li>
                <li><code class="rounded bg-slate-100 px-1.5 dark:bg-slate-800">no_hp</code>, <code class="rounded bg-slate-100 px-1.5 dark:bg-slate-800">no_hp_ortu</code> — opsional</li>
            </ul>
            <p class="mt-4 rounded-xl bg-amber-50 p-3 text-xs text-amber-800 dark:bg-amber-950/40 dark:text-amber-300">
                Password awal semua akun: <strong>{{ config('sukasari.default_password') }}</strong>. Minta siswa menggantinya setelah login.
            </p>
        </x-card>
    </div>
</x-layouts.app>
