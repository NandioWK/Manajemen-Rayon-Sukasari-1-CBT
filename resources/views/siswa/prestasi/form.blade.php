<x-layouts.app title="Ajukan Prestasi Baru" :breadcrumbs="['Prestasi' => route('siswa.prestasi.index'), 'Ajukan Prestasi']">
    <x-slot:header>
        <div>
            <h1 class="font-display text-2xl font-extrabold text-brand dark:text-white">Form Pengajuan Prestasi Siswa</h1>
            <p class="text-sm text-slate-500">Kirim data kejuaraan yang Anda peroleh untuk diverifikasi oleh guru pembimbing Rayon Sukasari 1.</p>
        </div>
    </x-slot:header>

    <x-card>
        <form method="POST" action="{{ route('siswa.prestasi.store') }}" enctype="multipart/form-data" class="grid gap-5 md:grid-cols-2" novalidate>
            @csrf

            <x-input name="judul" label="Nama Kejuaraan / Lomba" required class="md:col-span-2"
                     placeholder="Contoh: Lomba Desain Web Nasional 2024 / Juara Turnamen Futsal Antarpelajar" />

            <x-input name="peringkat" label="Peringkat / Penghargaan yang Diraih" required
                     placeholder="Contoh: Juara 1 / Juara Harapan 2 / Medali Perak" />

            <x-select name="tingkat" label="Tingkat Kompetisi" placeholder="Pilih tingkat" required
                      :options="$tingkats" />

            <x-select name="kategori" label="Bidang / Kategori Lomba" placeholder="Pilih kategori" required
                      :options="$kategoris" />

            <x-input name="penyelenggara" label="Penyelenggara / Institusi" required
                     placeholder="Contoh: Universitas Indonesia / Kemendikbudristek" />

            <x-input name="tanggal" type="date" label="Tanggal Perolehan" :value="now()->format('Y-m-d')" required />

            <x-input name="sertifikat" type="file" label="Unggah Berkas Bukti / Sertifikat (Foto atau PDF)" accept="image/*,application/pdf" class="md:col-span-2" />

            <div class="flex justify-end gap-2 md:col-span-2">
                <x-button :href="route('siswa.prestasi.index')" variant="outline">Batal</x-button>
                <x-button type="submit" icon="send">Kirim Pengajuan Prestasi</x-button>
            </div>
        </form>
    </x-card>
</x-layouts.app>

