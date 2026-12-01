<x-layouts.app title="Profil Saya" :breadcrumbs="['Profil Saya']">
    <x-slot:header>
        <div>
            <h1 class="font-display text-2xl font-extrabold text-brand dark:text-white">Profil Saya</h1>
            <p class="text-sm text-slate-500">Kelola data akun dan keamanan password Anda.</p>
        </div>
    </x-slot:header>

    <div class="grid gap-6 lg:grid-cols-3">
        {{-- Ringkasan --}}
        <x-card class="lg:col-span-1">
            <div class="flex flex-col items-center text-center">
                <x-avatar :user="$user" size="xl" />
                <h2 class="mt-4 font-display text-lg font-bold">{{ $user->name }}</h2>
                <p class="text-sm text-slate-500">{{ $user->username }}</p>
                <div class="mt-3 flex flex-wrap justify-center gap-2">
                    <x-badge variant="primary">{{ $user->role->label() }}</x-badge>
                    @if ($user->isPengurus())
                        <x-badge variant="warning">Pengurus</x-badge>
                    @endif
                    <x-badge :variant="$user->is_active ? 'success' : 'danger'">{{ $user->is_active ? 'Aktif' : 'Nonaktif' }}</x-badge>
                </div>

                <dl class="mt-6 w-full space-y-3 text-left text-sm">
                    <div class="flex justify-between gap-4"><dt class="text-slate-500">Rayon</dt><dd class="font-semibold">{{ $user->rayon?->name ?? '—' }}</dd></div>
                    <div class="flex justify-between gap-4"><dt class="text-slate-500">Rombel</dt><dd class="font-semibold">{{ $user->rombel?->nama ?? '—' }}</dd></div>
                    <div class="flex justify-between gap-4"><dt class="text-slate-500">Jurusan</dt><dd class="text-right font-semibold">{{ $user->rombel?->jurusan?->nama ?? '—' }}</dd></div>
                    @if ($user->isSiswa())
                        <div class="flex justify-between gap-4"><dt class="text-slate-500">Total poin</dt><dd class="font-semibold">{{ $user->total_poin }} ({{ $user->status_poin }})</dd></div>
                    @endif
                </dl>
            </div>
        </x-card>

        <div class="space-y-6 lg:col-span-2">
            {{-- Edit profil --}}
            <x-card title="Informasi Profil" subtitle="Username tidak dapat diubah sendiri. Hubungi admin bila perlu.">
                <form method="POST" action="{{ route('profile.update') }}" enctype="multipart/form-data" class="grid gap-4 sm:grid-cols-2" novalidate>
                    @csrf
                    @method('PATCH')

                    <x-input name="name" label="Nama Lengkap" :value="$user->name" required class="sm:col-span-2" />
                    <x-input name="username" label="Username (NIS/NUPTK)" :value="$user->username" disabled />
                    <x-input name="email" type="email" label="Alamat Email" :value="$user->email" required />
                    <x-input name="phone" label="No. Telepon / WA" :value="$user->phone" placeholder="08xxxxxxxxxx" />

                    @if ($user->isSiswa())
                        <x-input name="parent_phone" label="No. WA Orang Tua / Wali" :value="$user->parent_phone" placeholder="08xxxxxxxxxx"
                                 hint="Dipakai untuk notifikasi poin kedisiplinan." />
                    @endif

                    <x-select name="gender" label="Jenis Kelamin" placeholder="Pilih" :selected="$user->gender?->value"
                              :options="['L' => 'Laki-laki', 'P' => 'Perempuan']" />

                    <x-input name="photo" type="file" label="Foto Profil" accept="image/png,image/jpeg,image/webp"
                             hint="JPG/PNG/WEBP, maksimal 2MB. Otomatis dikompres." class="sm:col-span-2" />

                    <div class="flex justify-end sm:col-span-2">
                        <x-button type="submit" icon="save">Simpan Perubahan</x-button>
                    </div>
                </form>
            </x-card>

            {{-- Ubah password --}}
            <div id="password">
                <x-card title="Ubah Password" subtitle="Gunakan 8–15 karakter. Password disimpan terenkripsi (bcrypt).">
                    <form method="POST" action="{{ route('password.update') }}" class="grid gap-4 sm:grid-cols-2" novalidate>
                        @csrf
                        @method('PUT')

                        <x-input name="current_password" type="password" label="Password Saat Ini" bag="updatePassword"
                                 autocomplete="current-password" required class="sm:col-span-2" />
                        <x-input name="password" type="password" label="Password Baru" bag="updatePassword"
                                 autocomplete="new-password" required />
                        <x-input name="password_confirmation" type="password" label="Konfirmasi Password Baru" bag="updatePassword"
                                 autocomplete="new-password" required />

                        <div class="flex justify-end sm:col-span-2">
                            <x-button type="submit" icon="key-round">Ubah Password</x-button>
                        </div>
                    </form>
                </x-card>
            </div>
        </div>
    </div>
</x-layouts.app>
