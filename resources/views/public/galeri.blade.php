<x-layouts.public title="Galeri Dokumentasi" :rayon="$rayon" :bkkUrl="$bkkUrl">
    <x-public-hero
        badge="Dokumentasi Visual"
        icon="images"
        title="Galeri Rayon Sukasari 1"
        description="Momen kebersamaan, kegiatan rutin, aksi kebersihan 5R, serta pencapaian anggota Rayon Sukasari 1 SMK Wikrama Bogor.">
        <x-slot:actions>
            <div class="card-interactive rounded-2xl border border-slate-200/90 bg-white px-4 py-2.5 text-xs shadow-2xs dark:border-slate-800 dark:bg-slate-950">
                <span class="text-slate-400">Total Dokumentasi:</span>
                <strong class="ml-1 font-display text-sm text-slate-900 dark:text-white" x-data="countUp({{ (int) $totalMedia }})" x-text="display">{{ $totalMedia }}</strong>
            </div>
        </x-slot:actions>
    </x-public-hero>

    @php
        $lightboxItems = $galeris->map(fn ($g) => [
            'id'       => $g->id,
            'url'      => $g->url,
            'judul'    => $g->judul,
            'kegiatan' => $g->kegiatan?->judul,
            'slug'     => $g->kegiatan?->slug,
            'tanggal'  => $g->created_at?->translatedFormat('d M Y'),
        ])->values()->all();
    @endphp

    <section class="py-10"
             x-data="{
                items: {{ Js::from($lightboxItems) }},
                index: null,
                open(idx) {
                    this.index = idx;
                    this.$nextTick(() => window.refreshIcons && window.refreshIcons());
                },
                close() { this.index = null; },
                prev() { if (this.index !== null) this.index = (this.index - 1 + this.items.length) % this.items.length; },
                next() { if (this.index !== null) this.index = (this.index + 1) % this.items.length; },
                get current() { return this.index !== null ? this.items[this.index] : null; }
             }"
             @keydown.escape.window="close()"
             @keydown.arrow-left.window="prev()"
             @keydown.arrow-right.window="next()">
        <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8 space-y-8">
            {{-- Filter Bar --}}
            <div class="reveal-on-scroll rounded-2xl border border-slate-200 bg-white p-4 shadow-2xs dark:border-slate-800 dark:bg-slate-900">
                <form method="GET" action="{{ route('public.galeri') }}" class="grid gap-3 sm:grid-cols-3">
                    <div class="relative">
                        <i data-lucide="search" class="pointer-events-none absolute left-3 top-1/2 size-4 -translate-y-1/2 text-slate-400"></i>
                        <input type="text" name="q" value="{{ $search }}" placeholder="Cari judul dokumentasi..."
                               class="w-full rounded-xl border border-slate-300 bg-slate-50 py-2.5 pl-9 pr-3 text-xs font-medium text-slate-900 transition focus:border-indigo-500 focus:bg-white focus:outline-none dark:border-slate-700 dark:bg-slate-800 dark:text-white">
                    </div>

                    <select name="kegiatan_id" onchange="this.form.submit()"
                            class="w-full rounded-xl border border-slate-300 bg-slate-50 px-3 py-2.5 text-xs font-semibold text-slate-800 transition focus:border-indigo-500 focus:outline-none dark:border-slate-700 dark:bg-slate-800 dark:text-white">
                        <option value="">Semua Agenda Kegiatan</option>
                        @foreach ($kegiatans as $k)
                            <option value="{{ $k->id }}" @selected((int) $kegiatanId === $k->id)>{{ $k->judul }}</option>
                        @endforeach
                    </select>

                    <div class="flex items-center gap-2">
                        <select name="tipe" onchange="this.form.submit()"
                                class="w-full rounded-xl border border-slate-300 bg-slate-50 px-3 py-2.5 text-xs font-semibold text-slate-800 transition focus:border-indigo-500 focus:outline-none dark:border-slate-700 dark:bg-slate-800 dark:text-white">
                            <option value="">Semua Tipe Media</option>
                            <option value="foto" @selected($tipe === 'foto')>Foto</option>
                            <option value="video" @selected($tipe === 'video')>Video</option>
                        </select>
                        @if ($kegiatanId || $tipe || $search !== '')
                            <a href="{{ route('public.galeri') }}" title="Reset Filter"
                               class="grid size-9.5 shrink-0 place-items-center rounded-xl border border-slate-300 text-slate-500 transition hover:bg-slate-100 dark:border-slate-700 dark:text-slate-300">
                                <i data-lucide="x" class="size-4"></i>
                            </a>
                        @endif
                    </div>
                </form>
            </div>

            {{-- Masonry Grid --}}
            @if ($galeris->isEmpty())
                <div class="reveal-scale rounded-3xl border border-slate-200 bg-white p-14 text-center dark:border-slate-800 dark:bg-slate-900">
                    <div class="mx-auto grid size-12 place-items-center rounded-2xl bg-slate-100 text-slate-400 dark:bg-slate-800">
                        <i data-lucide="image-off" class="size-6"></i>
                    </div>
                    <h3 class="font-display mt-4 text-base font-bold text-slate-900 dark:text-white">Belum ada foto dokumentasi</h3>
                    <p class="mt-1 text-xs text-slate-500">Dokumentasi yang diunggah Pengurus atau Pembimbing akan muncul di halaman ini.</p>
                </div>
            @else
                <div class="columns-1 gap-5 space-y-5 sm:columns-2 lg:columns-3" data-stagger>
                    @foreach ($galeris as $idx => $foto)
                        <div class="break-inside-avoid card-interactive group relative overflow-hidden rounded-3xl border border-slate-200 bg-white shadow-2xs dark:border-slate-800 dark:bg-slate-900">
                            <button type="button" @click="open({{ $idx }})" class="block w-full text-left focus:outline-none">
                                <div class="relative overflow-hidden bg-slate-100 dark:bg-slate-800">
                                    <img src="{{ $foto->url }}"
                                         alt="{{ $foto->judul }}"
                                         loading="lazy"
                                         class="w-full object-cover transition duration-500 group-hover:scale-105">
                                    <div class="pointer-events-none absolute inset-0 flex items-center justify-center bg-slate-950/30 opacity-0 transition-opacity duration-300 group-hover:opacity-100">
                                        <span class="grid size-10 place-items-center rounded-full bg-white/90 text-slate-900 shadow-lg">
                                            <i data-lucide="eye" class="size-4"></i>
                                        </span>
                                    </div>
                                </div>
                                <div class="p-4">
                                    <h3 class="font-display text-sm font-bold text-slate-900 group-hover:text-[#4C5DF1] transition dark:text-white">
                                        {{ $foto->judul }}
                                    </h3>
                                    <div class="mt-1.5 flex items-center justify-between text-[11px] text-slate-400">
                                        <span class="truncate">{{ $foto->kegiatan?->judul ?? 'Dokumentasi Rayon' }}</span>
                                        <span class="shrink-0">{{ $foto->created_at?->translatedFormat('d M Y') }}</span>
                                    </div>
                                </div>
                            </button>
                        </div>
                    @endforeach
                </div>

                <div class="mt-6">
                    {{ $galeris->links() }}
                </div>
            @endif
        </div>

        {{-- Interactive Lightbox Modal --}}
        <div x-show="current" x-cloak
             x-transition:enter="transition ease-out duration-200"
             x-transition:enter-start="opacity-0"
             x-transition:enter-end="opacity-100"
             x-transition:leave="transition ease-in duration-150"
             x-transition:leave-start="opacity-100"
             x-transition:leave-end="opacity-0"
             class="fixed inset-0 z-50 flex items-center justify-center bg-slate-950/90 p-4 backdrop-blur-sm">
            <button type="button" @click="close()"
                    class="absolute right-5 top-5 grid size-10 place-items-center rounded-full bg-white/10 text-white transition hover:bg-white/20 hover:rotate-90"
                    aria-label="Tutup lightbox">
                <i data-lucide="x" class="size-5"></i>
            </button>

            <button type="button" x-show="items.length > 1" @click="prev()"
                    class="absolute left-4 top-1/2 -translate-y-1/2 grid size-11 place-items-center rounded-full bg-white/10 text-white transition hover:bg-white/20 hover:scale-110"
                    aria-label="Foto sebelumnya">
                <i data-lucide="chevron-left" class="size-6"></i>
            </button>

            <div @click.away="close()"
                 x-transition:enter="transition ease-out duration-200"
                 x-transition:enter-start="opacity-0 scale-95"
                 x-transition:enter-end="opacity-100 scale-100"
                 class="max-w-4xl w-full text-center">
                <img :src="current?.url" :alt="current?.judul" class="mx-auto max-h-[76vh] rounded-2xl object-contain shadow-2xl">
                <div class="mt-4">
                    <h3 class="font-display text-base font-bold text-white" x-text="current?.judul"></h3>
                    <p class="mt-1 text-xs text-slate-300">
                        <span x-text="current?.kegiatan || 'Galeri Sukasari 1'"></span> · <span x-text="current?.tanggal"></span>
                    </p>
                </div>
            </div>

            <button type="button" x-show="items.length > 1" @click="next()"
                    class="absolute right-4 top-1/2 -translate-y-1/2 grid size-11 place-items-center rounded-full bg-white/10 text-white transition hover:bg-white/20 hover:scale-110"
                    aria-label="Foto berikutnya">
                <i data-lucide="chevron-right" class="size-6"></i>
            </button>
        </div>
    </section>
</x-layouts.public>
