@php $edit = $user->exists; @endphp
<x-layouts.app :title="$edit ? 'Ubah Akun' : 'Tambah Akun'" :breadcrumbs="['Kelola User' => route('admin.users.index'), $edit ? 'Ubah' : 'Tambah']">
    <x-slot:header>
        <h1 class="font-display text-2xl font-extrabold text-brand dark:text-white">{{ $edit ? 'Ubah Akun' : 'Tambah Akun' }}</h1>
    </x-slot:header>

    <x-card>
        <form method="POST" action="{{ $edit ? route('admin.users.update', $user) : route('admin.users.store') }}" class="grid gap-5 md:grid-cols-2" novalidate>
            @csrf
            @if ($edit) @method('PUT') @endif

            <x-input name="name" label="Nama Lengkap" :value="$user->name" required class="md:col-span-2" />
            <x-input name="username" label="Username (NIS / NUPTK)" :value="$user->username" hint="4–12 karakter." required />
            <x-input name="email" type="email" label="Alamat Email" :value="$user->email" required />
            <x-select name="role" label="Peran" :selected="$user->role?->value" :options="['admin' => 'Admin Rayon', 'guru' => 'Guru Pembimbing', 'siswa' => 'Siswa Rayon']" required />
            @if ($rayons->count() > 1)
                <x-select name="rayon_id" label="Rayon" placeholder="— Tanpa rayon —" :selected="$user->rayon_id" :options="$rayons->pluck('name', 'id')->all()" />
            @else
                <input type="hidden" name="rayon_id" value="{{ $user->rayon_id ?? $rayons->first()?->id ?? 1 }}">
            @endif
            <x-input name="phone" label="No. Telepon" :value="$user->phone" />
            <x-input name="password" type="password" :label="$edit ? 'Password Baru (opsional)' : 'Password'" :required="! $edit"
                     :hint="$edit ? 'Kosongkan jika tidak diubah.' : '8–15 karakter.'" autocomplete="new-password" />

            <div class="flex items-center">
                <input type="hidden" name="is_active" value="0">
                <label class="flex items-center gap-2 text-sm font-medium">
                    <input type="checkbox" name="is_active" value="1" @checked(old('is_active', $user->is_active)) class="size-4 rounded border-slate-300 text-brand">
                    Akun aktif
                </label>
            </div>

            <div class="flex justify-end gap-2 md:col-span-2">
                <x-button :href="route('admin.users.index')" variant="outline">Batal</x-button>
                <x-button type="submit" icon="save">Simpan</x-button>
            </div>
        </form>
    </x-card>
</x-layouts.app>
