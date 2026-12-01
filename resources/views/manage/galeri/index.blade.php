<x-layouts.app title="Galeri Rayon" :breadcrumbs="['Konten Publik' => null, 'Galeri']">
    <x-slot:header>
        <div>
            <h1 class="font-display text-2xl font-extrabold text-brand dark:text-white">Galeri Dokumentasi Rayon Sukasari 1</h1>
            <p class="text-sm text-slate-500">Kumpulan momen kebersamaan, keputrian, kebersihan 5R, dan kegiatan siswa.</p>
        </div>
        <div class="flex flex-wrap items-center gap-2" x-data>
            <x-button type="button" icon="upload" @click="$dispatch('open-modal', 'modal-upload-galeri')">Unggah Foto</x-button>
        </div>
    </x-slot:header>

    {{-- Stats Cards & Filter --}}
    <div class="flex flex-col gap-4 sm:flex-row sm:items-center sm:justify-between">
        <div class="flex items-center gap-4">
            <div class="flex items-center gap-2 rounded-xl bg-white px-4 py-2 border border-slate-200 dark:border-slate-800 dark:bg-slate-900">
                <i data-lucide="images" class="size-4 text-teal-600"></i>
                <span class="text-xs text-slate-500">Total Dokumentasi:</span>
                <span class="font-bold text-slate-900 dark:text-white">{{ $stats['total'] }} Foto</span>
            </div>
            <div class="flex items-center gap-2 rounded-xl bg-white px-4 py-2 border border-slate-200 dark:border-slate-800 dark:bg-slate-900">
                <i data-lucide="calendar" class="size-4 text-teal-600"></i>
                <span class="text-xs text-slate-500">Kegiatan Terliput:</span>
                <span class="font-bold text-slate-900 dark:text-white">{{ $stats['total_kegiatan'] }} Agenda</span>
            </div>
        </div>

        <form method="GET" class="flex items-center gap-2">
            <select name="kegiatan_id" onchange="this.form.submit()" class="rounded-xl border-slate-200 bg-white py-1.5 pl-3 pr-8 text-xs font-medium text-slate-700 shadow-sm focus:border-teal-500 focus:ring-teal-500 dark:border-slate-800 dark:bg-slate-900 dark:text-slate-200">
                <option value="">Semua Kegiatan Rayon</option>
                @foreach ($kegiatans as $k)
                    <option value="{{ $k->id }}" {{ $kegiatanId == $k->id ? 'selected' : '' }}>{{ $k->judul }}</option>
                @endforeach
            </select>
        </form>
    </div>

    {{-- Photo Grid --}}
    <x-card>
        @if ($fotos->isNotEmpty())
            <div class="grid grid-cols-2 gap-4 sm:grid-cols-3 md:grid-cols-4 lg:grid-cols-6">
                @foreach ($fotos as $foto)
                    <div class="group relative aspect-square overflow-hidden rounded-xl border border-slate-100 bg-slate-100 dark:border-slate-800 dark:bg-slate-900">
                        <img src="{{ $foto->url }}" alt="{{ $foto->judul }}" class="size-full object-cover transition duration-300 group-hover:scale-105" loading="lazy">
                        <div class="absolute inset-0 bg-gradient-to-t from-black/80 via-black/20 to-transparent p-2.5 opacity-0 transition duration-200 group-hover:opacity-100 flex flex-col justify-between">
                            <div class="flex justify-end">
                                @can('delete', $foto)
                                    <form method="POST" action="{{ route($panel . '.galeri.destroy', $foto) }}"
                                          data-confirm="Hapus foto {{ $foto->judul }}?" data-confirm-ok="Ya, hapus">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="grid size-7 place-items-center rounded-lg bg-red-600/90 text-white hover:bg-red-700" title="Hapus foto">
                                            <i data-lucide="trash-2" class="size-3.5"></i>
                                        </button>
                                    </form>
                                @endcan
                            </div>
                            <div>
                                <span class="block truncate text-xs font-bold text-white">{{ $foto->judul }}</span>
                                <span class="block truncate text-[10px] text-teal-200">{{ $foto->kegiatan?->judul ?? 'Rayon Sukasari 1' }}</span>
                                <span class="block text-[10px] text-slate-300">{{ $foto->created_at->diffForHumans() }}</span>
                            </div>
                        </div>
                    </div>
                @endforeach
            </div>

            @if ($fotos->hasPages())
                <div class="mt-6 border-t border-slate-100 pt-4 dark:border-slate-800">
                    {{ $fotos->links() }}
                </div>
            @endif
        @else
            <div class="py-12 text-center text-slate-400">
                <i data-lucide="images" class="mx-auto mb-3 size-10 text-slate-300"></i>
                <p class="font-medium text-slate-600 dark:text-slate-300">Belum ada foto dokumentasi di galeri rayon.</p>
                <p class="text-xs text-slate-400">Klik tombol "Unggah Foto" di atas untuk menambahkan dokumentasi.</p>
            </div>
        @endif
    </x-card>

    {{-- Modal Unggah Foto --}}
    <x-modal name="modal-upload-galeri" title="Unggah Dokumentasi Galeri Rayon" maxWidth="lg">
        <form method="POST" action="{{ route($panel . '.galeri.store') }}" enctype="multipart/form-data" class="space-y-4">
            @csrf

            <x-input name="judul" label="Judul / Keterangan Foto" required placeholder="Contoh: Apel Pagi Rayon & Kebersihan 5R" />

            <x-select name="kegiatan_id" label="Tautkan ke Kegiatan (Opsional)" placeholder="Pilih kegiatan (opsional)"
                      :options="$kegiatans->pluck('judul', 'id')->all()" />

            <x-input name="fotos[]" type="file" label="Pilih Foto (Bisa pilih beberapa sekaligus)" required multiple accept="image/*"
                     hint="Format: JPG, PNG, WebP (maks. 5MB per berkas)" />

            <div class="flex justify-end gap-2 pt-2">
                <x-button type="button" variant="outline" @click="$dispatch('close-modal', 'modal-upload-galeri')">Batal</x-button>
                <x-button type="submit" icon="upload">Mulai Unggah</x-button>
            </div>
        </form>
    </x-modal>
</x-layouts.app>

