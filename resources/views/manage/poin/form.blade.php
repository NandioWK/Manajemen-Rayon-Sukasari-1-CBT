@php
    $edit = $poin->exists;
@endphp

<x-layouts.app :title="$edit ? 'Ubah Catatan Poin' : 'Tambah Catatan Poin'" :breadcrumbs="['Poin Kedisiplinan' => route($panel . '.poin.index'), $edit ? 'Ubah' : 'Tambah']">
    <x-slot:header>
        <div>
            <h1 class="font-display text-2xl font-extrabold text-brand dark:text-white">{{ $edit ? 'Ubah Catatan Poin' : 'Tambah Catatan Poin' }}</h1>
            <p class="text-sm text-slate-500">Catat poin apresiasi kebaikan atau pelanggaran tata tertib siswa Rayon Sukasari 1.</p>
        </div>
    </x-slot:header>

    <x-card>
        <form method="POST" action="{{ $edit ? route($panel . '.poin.update', $poin) : route($panel . '.poin.store') }}" class="grid gap-5 md:grid-cols-2" novalidate>
            @csrf
            @if ($edit) @method('PUT') @endif

            <x-select name="user_id" label="Pilih Siswa" placeholder="Pilih siswa" :selected="$poin->user_id" required
                      :options="$siswaList->mapWithKeys(fn($s) => [$s->id => $s->name . ' (' . ($s->nis ?? '-') . ')'])->all()" />

            <x-select name="type" label="Jenis Poin" placeholder="Pilih jenis" :selected="$poin->type?->value ?? ($poin->type ?? 'pelanggaran')" required
                      :options="collect($types)->mapWithKeys(fn($t) => [$t->value => $t->label()])->all()" />

            <x-select name="kategori_pelanggaran_id" label="Kategori Pelanggaran (Jika jenis pelanggaran)" placeholder="Pilih kategori pelanggaran" :selected="$poin->kategori_pelanggaran_id"
                      :options="$kategoris->pluck('nama', 'id')->all()" />

            <x-input name="point_value" type="number" label="Nilai Poin" :value="$poin->point_value ?? 5" required min="1" max="100" hint="Bobot poin (1-100)" />

            <x-input name="title" label="Perihal / Judul Kejadian" :value="$poin->title" required class="md:col-span-2"
                     placeholder="Contoh: Terlambat apel pagi rayon / Membantu merapikan area piket lab" />

            <x-textarea name="description" label="Deskripsi / Kronologi Singkat" :value="$poin->description" rows="3" class="md:col-span-2"
                        placeholder="Uraikan detail kejadian, waktu, atau catatan pembimbing." />

            @if (! $edit)
                <label class="flex items-center gap-2.5 text-sm font-medium text-slate-700 dark:text-slate-300 md:col-span-2">
                    <input type="hidden" name="send_wa" value="0">
                    <input type="checkbox" name="send_wa" value="1" @checked(old('send_wa', false)) class="size-4 rounded border-slate-300 text-brand">
                    <span>Siapkan tautan notifikasi WhatsApp otomatis ke Orang Tua / Siswa setelah disimpan</span>
                </label>
            @endif

            <div class="flex justify-end gap-2 md:col-span-2">
                <x-button :href="route($panel . '.poin.index')" variant="outline">Batal</x-button>
                <x-button type="submit" icon="save">Simpan Catatan Poin</x-button>
            </div>
        </form>
    </x-card>
</x-layouts.app>

