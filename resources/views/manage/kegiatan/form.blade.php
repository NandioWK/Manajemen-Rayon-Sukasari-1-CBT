@php
    $edit = $kegiatan->exists;
@endphp

<x-layouts.app :title="$edit ? 'Ubah Kegiatan' : 'Tambah Kegiatan'" :breadcrumbs="['Kegiatan' => route($panel . '.kegiatan.index'), $edit ? 'Ubah' : 'Tambah']">
    <x-slot:header>
        <div>
            <h1 class="font-display text-2xl font-extrabold text-brand dark:text-white">{{ $edit ? 'Ubah Data Kegiatan' : 'Tambah Kegiatan Baru' }}</h1>
            <p class="text-sm text-slate-500">Kelola agenda kegiatan siswa Rayon Sukasari 1.</p>
        </div>
    </x-slot:header>

    <x-card>
        <form method="POST" action="{{ $edit ? route($panel . '.kegiatan.update', $kegiatan) : route($panel . '.kegiatan.store') }}" enctype="multipart/form-data" class="grid gap-5 md:grid-cols-2" novalidate>
            @csrf
            @if ($edit) @method('PUT') @endif

            <x-input name="judul" label="Judul / Nama Kegiatan" :value="$kegiatan->judul" required class="md:col-span-2"
                     placeholder="Contoh: Kumpul Rayon Bulanan & Evaluasi 5R" />

            <x-select name="kategori" label="Kategori Kegiatan" placeholder="Pilih kategori" :selected="$kegiatan->kategori?->value ?? ($kegiatan->kategori ?? 'rutin')" required
                      :options="collect($kategoris)->mapWithKeys(fn($k) => [$k->value => ucfirst($k->value)])->all()" />

            <x-select name="status" label="Status Pelaksanaan" placeholder="Pilih status" :selected="$kegiatan->status?->value ?? ($kegiatan->status ?? 'direncanakan')" required
                      :options="collect($statuses)->mapWithKeys(fn($s) => [$s->value => ucfirst($s->value)])->all()" />

            <x-input name="lokasi" label="Lokasi Pelaksanaan" :value="$kegiatan->lokasi" required
                     placeholder="Contoh: Ruang Teori 12 / Lapangan Utama Wikrama" />

            <x-input name="tanggal_mulai" type="date" label="Tanggal Mulai" :value="$kegiatan->tanggal_mulai?->format('Y-m-d') ?? now()->format('Y-m-d')" required />

            <x-input name="tanggal_selesai" type="date" label="Tanggal Selesai (Opsional)" :value="$kegiatan->tanggal_selesai?->format('Y-m-d')" />

            <x-input name="cover" type="file" label="Foto Sampul / Banner Kegiatan (Opsional)" accept="image/*" />

            <x-textarea name="tujuan" label="Tujuan Kegiatan (Opsional)" :value="$kegiatan->tujuan" rows="2" class="md:col-span-2"
                        placeholder="Contoh: Mempererat silaturahmi antarangkatan dan evaluasi kedisiplinan rayon." />

            <x-textarea name="deskripsi" label="Deskripsi Lengkap Kegiatan" :value="$kegiatan->deskripsi" required rows="4" class="md:col-span-2"
                        placeholder="Uraikan susunan acara, pakaian yang dikenakan, perlengkapan yang perlu dibawa, dll." />

            <div class="flex justify-end gap-2 md:col-span-2">
                <x-button :href="route($panel . '.kegiatan.index')" variant="outline">Batal</x-button>
                <x-button type="submit" icon="save">Simpan Kegiatan</x-button>
            </div>
        </form>
    </x-card>
</x-layouts.app>

