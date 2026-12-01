@php
    $edit = $prestasi->exists;
@endphp

<x-layouts.app :title="$edit ? 'Ubah Prestasi' : 'Tambah Prestasi'" :breadcrumbs="['Prestasi' => route($panel . '.prestasi.index'), $edit ? 'Ubah' : 'Tambah']">
    <x-slot:header>
        <div>
            <h1 class="font-display text-2xl font-extrabold text-brand dark:text-white">{{ $edit ? 'Ubah Data Prestasi' : 'Tambah Prestasi Siswa' }}</h1>
            <p class="text-sm text-slate-500">Catat pencapaian kejuaraan dan sertifikat siswa Rayon Sukasari 1.</p>
        </div>
    </x-slot:header>

    <x-card>
        <form method="POST" action="{{ $edit ? route($panel . '.prestasi.update', $prestasi) : route($panel . '.prestasi.store') }}" enctype="multipart/form-data" class="grid gap-5 md:grid-cols-2" novalidate>
            @csrf
            @if ($edit) @method('PUT') @endif

            <x-select name="user_id" label="Pilih Siswa Berprestasi" placeholder="Pilih siswa" :selected="$prestasi->user_id" required
                      :options="$siswaList->mapWithKeys(fn($s) => [$s->id => $s->name . ' (' . ($s->nis ?? '-') . ')'])->all()" />

            <x-input name="judul" label="Nama Kejuaraan / Lomba" :value="$prestasi->judul" required
                     placeholder="Contoh: LKS Web Technologies Tingkat Provinsi Jawa Barat" />

            <x-input name="peringkat" label="Peringkat / Penghargaan yang Diraih" :value="$prestasi->peringkat" required
                     placeholder="Contoh: Juara 1 / Medali Emas / Best Presentation" />

            <x-select name="tingkat" label="Tingkat Kompetisi" placeholder="Pilih tingkat" :selected="$prestasi->tingkat" required
                      :options="$tingkats" />

            <x-select name="kategori" label="Bidang / Kategori" placeholder="Pilih kategori" :selected="$prestasi->kategori" required
                      :options="$kategoris" />

            <x-input name="penyelenggara" label="Instansi Penyelenggara" :value="$prestasi->penyelenggara" required
                     placeholder="Contoh: Dinas Pendidikan Provinsi Jawa Barat / Puspresnas" />

            <x-input name="tanggal" type="date" label="Tanggal Pelaksanaan / Penerimaan" :value="$prestasi->tanggal?->format('Y-m-d') ?? now()->format('Y-m-d')" required />

            <x-select name="status_verifikasi" label="Status Validasi" placeholder="Pilih status" :selected="$prestasi->status_verifikasi?->value ?? ($prestasi->status_verifikasi ?? 'verified')" required
                      :options="collect($statuses)->mapWithKeys(fn($s) => [$s->value => $s->label()])->all()" />

            <x-input name="sertifikat" type="file" label="Unggah Berkas Sertifikat (Foto / PDF - Opsional)" accept="image/*,application/pdf" class="md:col-span-2" />

            <div class="flex justify-end gap-2 md:col-span-2">
                <x-button :href="route($panel . '.prestasi.index')" variant="outline">Batal</x-button>
                <x-button type="submit" icon="save">Simpan Prestasi</x-button>
            </div>
        </form>
    </x-card>
</x-layouts.app>

