@php
    $edit = $alumni->exists;
@endphp

<x-layouts.app :title="$edit ? 'Ubah Data Alumni' : 'Tambah Alumni'" :breadcrumbs="['Data Alumni' => route($panel . '.alumni.index'), $edit ? 'Ubah' : 'Tambah']">
    <x-slot:header>
        <div>
            <h1 class="font-display text-2xl font-extrabold text-brand dark:text-white">{{ $edit ? 'Ubah Data Alumni' : 'Tambah Alumni Baru' }}</h1>
            <p class="text-sm text-slate-500">Kelola informasi kelulusan, jejak karier, dan kesediaan mentorship anggota Rayon Sukasari 1.</p>
        </div>
    </x-slot:header>

    <x-card>
        <form method="POST" action="{{ $edit ? route($panel . '.alumni.update', $alumni) : route($panel . '.alumni.store') }}"
              x-data="{ isMentor: {{ old('is_mentor', $alumni->is_mentor) ? 'true' : 'false' }} }"
              class="grid gap-5 md:grid-cols-2" novalidate>
            @csrf
            @if ($edit) @method('PUT') @endif

            <x-input name="nama" label="Nama Lengkap Alumni" :value="$alumni->nama" required class="md:col-span-2" placeholder="Contoh: Alya Rahmadani" />

            <x-input name="angkatan_lulus" type="number" label="Tahun Kelulusan" :value="$alumni->angkatan_lulus ?? now()->year" required hint="Tahun lulus dari SMK Wikrama (mis. 2024)." />

            <x-select name="jurusan_id" label="Program Keahlian (Jurusan)" placeholder="Pilih jurusan" :selected="$alumni->jurusan_id" required
                      :options="$jurusans->pluck('nama', 'id')->all()" />

            <x-select name="status" label="Status Aktivitas Saat Ini" placeholder="Pilih status" :selected="$alumni->status?->value ?? ($alumni->status ?? 'kerja')" required
                      :options="collect($statuses)->mapWithKeys(fn($s) => [$s->value => $s->label()])->all()" />

            <x-input name="instansi" label="Nama Instansi / Perusahaan / Kampus" :value="$alumni->instansi" placeholder="Contoh: PT Teknologi Nusantara / IPB University" />

            <x-input name="posisi" label="Jabatan / Posisi / Program Studi" :value="$alumni->posisi" placeholder="Contoh: Frontend Engineer / Ilmu Komputer" />

            <x-input name="kota" label="Kota Domisili / Bekerja" :value="$alumni->kota" placeholder="Contoh: Bogor, Jakarta, Bandung" />

            <x-input name="kontak" label="Kontak (No WA / Email)" :value="$alumni->kontak" placeholder="Contoh: 0812xxxxxxxx / nama@email.com" />

            <x-input name="linkedin_url" label="Tautan LinkedIn / Portofolio" :value="$alumni->linkedin_url" placeholder="Contoh: https://linkedin.com/in/alya-rahmadani" />

            {{-- Mentorship Toggle --}}
            <div class="md:col-span-2 rounded-2xl border border-emerald-200/80 bg-emerald-50/50 p-4 dark:border-emerald-900/50 dark:bg-emerald-950/20 space-y-3">
                <label class="flex items-start gap-3 cursor-pointer">
                    <input type="checkbox" name="is_mentor" value="1" x-model="isMentor" class="mt-0.5 size-4 rounded border-slate-300 text-emerald-600 focus:ring-emerald-500">
                    <div>
                        <span class="font-bold text-sm text-emerald-900 dark:text-emerald-200">Bersedia Menjadi Alumni Mentor (Sharing PKL &amp; Karier)</span>
                        <span class="block text-xs text-emerald-700/80 dark:text-emerald-400">Menampilkan lencana Mentor di Direktori Alumni agar adik kelas bisa berkonsultasi.</span>
                    </div>
                </label>

                <div x-show="isMentor" x-cloak>
                    <x-input name="topik_mentoring" label="Topik / Keahlian Mentoring" :value="$alumni->topik_mentoring"
                             placeholder="Contoh: Persiapan PKL PPLG, Portofolio UI/UX, Beasiswa Kuliah" />
                </div>
            </div>

            <x-textarea name="testimoni" label="Testimoni / Pesan untuk Rayon Sukasari 1" :value="$alumni->testimoni" rows="4" class="md:col-span-2"
                        placeholder="Contoh: Pembinaan 5R dan keyakinan rayon di Sukasari 1 sangat membantu membentuk kedisiplinan kerja saya." />

            <div class="flex justify-end gap-2 md:col-span-2">
                <x-button :href="route($panel . '.alumni.index')" variant="outline">Batal</x-button>
                <x-button type="submit" icon="save">Simpan Data Alumni</x-button>
            </div>
        </form>
    </x-card>
</x-layouts.app>
