<x-layouts.app :title="$kegiatan->judul" :breadcrumbs="['Kegiatan' => route($panel . '.kegiatan.index'), $kegiatan->judul]">
    <x-slot:header>
        <div>
            <h1 class="font-display text-2xl font-extrabold text-brand dark:text-white">{{ $kegiatan->judul }}</h1>
            <p class="text-sm text-slate-500">{{ $kegiatan->lokasi }} · {{ $kegiatan->tanggal_mulai->translatedFormat('d F Y') }}</p>
        </div>
        <div class="flex items-center gap-2">
            <x-button :href="route($panel . '.kegiatan.edit', $kegiatan)" variant="secondary" icon="pencil">Ubah</x-button>
            <x-button :href="route($panel . '.kegiatan.index')" variant="outline" icon="arrow-left">Kembali</x-button>
        </div>
    </x-slot:header>

    <div class="grid gap-6 lg:grid-cols-3">
        {{-- Detail Card --}}
        <div class="space-y-6 lg:col-span-2">
            <x-card>
                @if ($kegiatan->cover)
                    <div class="mb-5 overflow-hidden rounded-xl border border-slate-100 dark:border-slate-800">
                        <img src="{{ Storage::url($kegiatan->cover) }}" alt="{{ $kegiatan->judul }}" class="h-64 w-full object-cover">
                    </div>
                @endif

                <div class="flex flex-wrap items-center gap-2 pb-4">
                    <span class="inline-flex rounded-full bg-teal-100 px-3 py-1 text-xs font-bold text-teal-800 dark:bg-teal-950 dark:text-teal-300">
                        {{ ucfirst($kegiatan->kategori->value) }}
                    </span>
                    <span class="inline-flex rounded-full bg-slate-100 px-3 py-1 text-xs font-bold text-slate-700 dark:bg-slate-800 dark:text-slate-300">
                        Status: {{ ucfirst($kegiatan->status->value) }}
                    </span>
                    <span class="inline-flex items-center gap-1 text-xs text-slate-500">
                        <i data-lucide="map-pin" class="size-3.5"></i> {{ $kegiatan->lokasi }}
                    </span>
                    <span class="inline-flex items-center gap-1 text-xs text-slate-500">
                        <i data-lucide="calendar" class="size-3.5"></i> {{ $kegiatan->tanggal_mulai->translatedFormat('d M Y') }}
                        @if ($kegiatan->tanggal_selesai)
                            - {{ $kegiatan->tanggal_selesai->translatedFormat('d M Y') }}
                        @endif
                    </span>
                </div>

                @if ($kegiatan->tujuan)
                    <div class="mb-4 rounded-xl bg-teal-50/50 p-4 border border-teal-100/50 dark:bg-teal-950/20 dark:border-teal-900/30">
                        <h4 class="text-xs font-bold uppercase tracking-wider text-teal-800 dark:text-teal-300">Tujuan Kegiatan</h4>
                        <p class="mt-1 text-sm text-slate-700 dark:text-slate-300">{{ $kegiatan->tujuan }}</p>
                    </div>
                @endif

                <div>
                    <h4 class="text-xs font-bold uppercase tracking-wider text-slate-400">Deskripsi Kegiatan</h4>
                    <p class="mt-2 whitespace-pre-line text-sm text-slate-700 dark:text-slate-300 leading-relaxed">{{ $kegiatan->deskripsi }}</p>
                </div>
            </x-card>

            {{-- Galeri Foto Kegiatan --}}
            <x-card>
                <div class="flex items-center justify-between mb-4">
                    <h3 class="font-bold text-slate-900 dark:text-white">Dokumentasi & Galeri Kegiatan ({{ $kegiatan->galeris->count() }})</h3>
                    <x-button :href="route($panel . '.galeri.index')" variant="outline" size="sm" icon="camera">Buka Galeri</x-button>
                </div>

                @if ($kegiatan->galeris->isNotEmpty())
                    <div class="grid grid-cols-2 gap-3 sm:grid-cols-3">
                        @foreach ($kegiatan->galeris as $foto)
                            <div class="group relative overflow-hidden rounded-xl border border-slate-200 dark:border-slate-800 aspect-video bg-slate-100 dark:bg-slate-900">
                                <img src="{{ $foto->url }}" alt="{{ $foto->judul }}" class="size-full object-cover transition duration-300 group-hover:scale-105">
                                <div class="absolute inset-0 bg-gradient-to-t from-black/60 via-transparent p-2 flex items-end">
                                    <span class="text-xs font-medium text-white truncate">{{ $foto->judul }}</span>
                                </div>
                            </div>
                        @endforeach
                    </div>
                @else
                    <p class="py-6 text-center text-xs text-slate-400">Belum ada foto dokumentasi yang dikaitkan ke kegiatan ini.</p>
                @endif
            </x-card>
        </div>

        {{-- Presensi Peserta --}}
        <div>
            <x-card>
                <div class="flex items-center justify-between pb-3 border-b border-slate-100 dark:border-slate-800">
                    <div>
                        <h3 class="font-bold text-slate-900 dark:text-white">Presensi Kehadiran Siswa</h3>
                        <p class="text-xs text-slate-500">Centang siswa yang hadir pada kegiatan ini</p>
                    </div>
                    <span class="inline-flex rounded-full bg-teal-100 px-2.5 py-0.5 text-xs font-bold text-teal-800 dark:bg-teal-950 dark:text-teal-300">
                        {{ $kegiatan->peserta->count() }} Hadir
                    </span>
                </div>

                <form method="POST" action="{{ route($panel . '.kegiatan.presensi', $kegiatan) }}" class="mt-4 space-y-4">
                    @csrf
                    @php
                        $hadirIds = $kegiatan->peserta->pluck('id')->all();
                    @endphp

                    <div class="max-h-96 space-y-2 overflow-y-auto pr-1">
                        @foreach ($siswaRayon as $siswa)
                            <label class="flex items-center justify-between rounded-lg border border-slate-100 p-2 text-sm hover:bg-slate-50 dark:border-slate-800 dark:hover:bg-slate-800/50 cursor-pointer">
                                <div class="flex items-center gap-2">
                                    <input type="checkbox" name="siswa_ids[]" value="{{ $siswa->id }}"
                                           {{ in_array($siswa->id, $hadirIds, true) ? 'checked' : '' }}
                                           class="size-4 rounded border-slate-300 text-teal-600 focus:ring-teal-500">
                                    <span class="font-medium text-slate-800 dark:text-slate-200">{{ $siswa->name }}</span>
                                </div>
                                <span class="text-xs text-slate-400">{{ $siswa->rombel?->nama ?? '-' }}</span>
                            </label>
                        @endforeach
                    </div>

                    <x-button type="submit" class="w-full" icon="check">Simpan Presensi Kegiatan</x-button>
                </form>
            </x-card>
        </div>
    </div>
</x-layouts.app>

