@php
    $edit = $jurnal->exists;
@endphp

<x-layouts.app :title="$edit ? 'Ubah Jurnal Bimbingan' : 'Catat Jurnal Bimbingan'" :breadcrumbs="['Jurnal Bimbingan' => route($panel . '.jurnal.index'), $edit ? 'Ubah' : 'Tambah']">
    <x-slot:header>
        <div>
            <h1 class="font-display text-2xl font-extrabold text-brand dark:text-white">{{ $edit ? 'Ubah Jurnal Bimbingan' : 'Catat Sesi Bimbingan Baru' }}</h1>
            <p class="text-sm text-slate-500">Dokumentasi proses konseling dan pendampingan siswa Rayon Sukasari 1.</p>
        </div>
    </x-slot:header>

    <x-card>
        <form method="POST" action="{{ $edit ? route($panel . '.jurnal.update', $jurnal) : route($panel . '.jurnal.store') }}" class="grid gap-5 md:grid-cols-2" novalidate>
            @csrf
            @if ($edit) @method('PUT') @endif

            <x-select name="user_id" label="Pilih Siswa" placeholder="Pilih siswa" :selected="$jurnal->user_id" required
                      :options="$siswaList->mapWithKeys(fn($s) => [$s->id => $s->name . ' (' . ($s->nis ?? '-') . ')'])->all()" />

            <x-input name="tanggal" type="date" label="Tanggal Bimbingan" :value="$jurnal->tanggal?->format('Y-m-d') ?? now()->format('Y-m-d')" required />

            <x-input name="topik" label="Topik Bimbingan" :value="$jurnal->topik" required class="md:col-span-2"
                     placeholder="Contoh: Motivasi belajar dan kehadiran / Konsultasi pemilihan karir / Masalah kedisiplinan 5R" />

            <x-textarea name="masalah" label="Uraian Masalah / Kondisi Siswa" :value="$jurnal->masalah" required rows="4" class="md:col-span-2"
                        placeholder="Uraikan keluhan, latar belakang kendala, atau hal yang diobservasi." />

            <x-textarea name="solusi" label="Solusi / Kesepakatan yang Dihasilkan" :value="$jurnal->solusi" rows="3" class="md:col-span-2"
                        placeholder="Rencana aksi atau solusi yang disepakati bersama antara siswa dan pembimbing." />

            <x-textarea name="tindak_lanjut" label="Rencana Tindak Lanjut" :value="$jurnal->tindak_lanjut" rows="2" class="md:col-span-2"
                        placeholder="Langkah monitoring berikutnya atau koordinasi dengan orang tua." />

            <x-select name="status" label="Status Penanganan" placeholder="Pilih status" :selected="$jurnal->status ?? 'open'" required
                      :options="$statuses" />

            <div class="flex items-center gap-3 pt-6">
                <input type="checkbox" id="is_private" name="is_private" value="1" {{ old('is_private', $jurnal->is_private) ? 'checked' : '' }}
                       class="size-4 rounded border-slate-300 text-teal-600 focus:ring-teal-500">
                <label for="is_private" class="text-sm font-medium text-slate-700 dark:text-slate-300">
                    Rahasiakan dari Siswa (Hanya tampil untuk Guru & Admin)
                </label>
            </div>

            <div class="flex justify-end gap-2 md:col-span-2">
                <x-button :href="route($panel . '.jurnal.index')" variant="outline">Batal</x-button>
                <x-button type="submit" icon="save">Simpan Jurnal Bimbingan</x-button>
            </div>
        </form>
    </x-card>
</x-layouts.app>

