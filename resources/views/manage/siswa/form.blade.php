@php $edit = $siswa->exists; @endphp
<x-layouts.app :title="$edit ? 'Ubah Siswa' : 'Tambah Siswa'" :breadcrumbs="['Data Siswa' => route($panel.'.siswa.index'), $edit ? 'Ubah' : 'Tambah']">
    <x-slot:header>
        <h1 class="font-display text-2xl font-extrabold text-brand dark:text-white">{{ $edit ? 'Ubah Data Siswa' : 'Tambah Siswa' }}</h1>
    </x-slot:header>

    <x-card>
        <form method="POST" action="{{ $edit ? route($panel.'.siswa.update', $siswa) : route($panel.'.siswa.store') }}" class="grid gap-5 md:grid-cols-2" novalidate>
            @csrf
            @if ($edit) @method('PUT') @endif

            <x-input name="name" label="Nama Lengkap" :value="$siswa->name" required class="md:col-span-2" />
            <x-input name="username" label="NIS (Username)" :value="$siswa->username" hint="4–12 karakter, dipakai untuk login." required />
            <x-input name="email" type="email" label="Alamat Email" :value="$siswa->email" required />

            @if ($rayons->count() > 1)
                <x-select name="rayon_id" label="Rayon" placeholder="Pilih rayon" :options="$rayons->pluck('name', 'id')->all()" :selected="$siswa->rayon_id" required />
            @else
                <input type="hidden" name="rayon_id" value="{{ $siswa->rayon_id ?? $rayons->first()?->id ?? 1 }}">
            @endif

            <x-select name="rombel_id" label="Rombel" placeholder="Pilih rombel" :selected="$siswa->rombel_id" required
                      :options="$rombels->mapWithKeys(fn ($r) => [$r->id => $r->nama.' — '.$r->jurusan->nama])->all()" />

            <x-input name="angkatan" type="number" label="Angkatan" :value="$siswa->angkatan ?? now()->year" required />
            <x-select name="gender" label="Jenis Kelamin" placeholder="Pilih" :selected="$siswa->gender?->value" :options="['L' => 'Laki-laki', 'P' => 'Perempuan']" required />
            <x-input name="phone" label="No. Telepon / WA" :value="$siswa->phone" placeholder="08xxxxxxxxxx" />
            <x-input name="parent_phone" label="No. WA Orang Tua / Wali" :value="$siswa->parent_phone" placeholder="08xxxxxxxxxx" />

            <x-input name="password" type="password" :label="$edit ? 'Password Baru (opsional)' : 'Password'" :required="! $edit"
                     :hint="$edit ? 'Kosongkan jika tidak ingin mengubah password.' : '8–15 karakter.'" autocomplete="new-password" />

            <div class="flex items-end pb-1">
                <input type="hidden" name="is_active" value="0">
                <label class="flex items-center gap-2 text-sm font-medium">
                    <input type="checkbox" name="is_active" value="1" @checked(old('is_active', $siswa->is_active)) class="size-4 rounded border-slate-300 text-brand">
                    Akun aktif
                </label>
            </div>

            <div class="flex justify-end gap-2 md:col-span-2">
                <x-button :href="route($panel.'.siswa.index')" variant="outline">Batal</x-button>
                <x-button type="submit" icon="save">Simpan</x-button>
            </div>
        </form>
    </x-card>
</x-layouts.app>
