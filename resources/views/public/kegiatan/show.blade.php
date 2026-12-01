<x-layouts.public :title="$kegiatan->judul" :rayon="$rayon" :bkkUrl="$bkkUrl">
    @php
        $stVal = $kegiatan->status?->value ?? (string) $kegiatan->status;
        $katVal = $kegiatan->kategori?->value ?? (string) $kegiatan->kategori;
        $stBadge = match ($stVal) {
            'berjalan'     => 'bg-emerald-100 text-emerald-800 dark:bg-emerald-950 dark:text-emerald-300',
            'direncanakan' => 'bg-blue-100 text-blue-800 dark:bg-blue-950 dark:text-blue-300',
            'selesai'      => 'bg-slate-100 text-slate-700 dark:bg-slate-800 dark:text-slate-300',
            'batal'        => 'bg-rose-100 text-rose-800 dark:bg-rose-950 dark:text-rose-300',
            default        => 'bg-slate-100 text-slate-700',
        };
    @endphp

    <x-public-hero
        :backRoute="route('public.kegiatan.index')"
        backLabel="Kembali ke Daftar Kegiatan"
        :badge="ucfirst($katVal) . ' · ' . ucfirst($stVal)"
        icon="calendar-days"
        :title="$kegiatan->judul">
        <x-slot:actions>
            <div class="flex flex-wrap items-center gap-2 text-xs font-semibold text-slate-600 dark:text-slate-300">
                <span class="rounded-full px-3 py-1 text-[11px] font-bold uppercase {{ $stBadge }}">
                    {{ ucfirst($stVal) }}
                </span>
                <span class="rounded-full bg-indigo-50 px-3 py-1 text-[11px] font-bold uppercase text-[#4C5DF1] dark:bg-indigo-950 dark:text-indigo-300">
                    {{ ucfirst($katVal) }}
                </span>
            </div>
        </x-slot:actions>
        <x-slot:stats>
            <div class="flex flex-wrap items-center gap-x-6 gap-y-2 text-xs font-medium text-slate-600 dark:text-slate-400">
                <span class="inline-flex items-center gap-1.5">
                    <i data-lucide="calendar" class="size-4 text-[#4C5DF1]"></i>
                    {{ $kegiatan->tanggal_mulai?->translatedFormat('d M Y') }}
                    @if ($kegiatan->tanggal_selesai && $kegiatan->tanggal_selesai->ne($kegiatan->tanggal_mulai))
                        &ndash; {{ $kegiatan->tanggal_selesai->translatedFormat('d M Y') }}
                    @endif
                </span>
                <span class="inline-flex items-center gap-1.5">
                    <i data-lucide="map-pin" class="size-4 text-[#4C5DF1]"></i>
                    {{ $kegiatan->lokasi ?? 'SMK Wikrama Bogor' }}
                </span>
                <span class="inline-flex items-center gap-1.5">
                    <i data-lucide="users" class="size-4 text-[#4C5DF1]"></i>
                    {{ $kegiatan->peserta->count() }} Peserta ({{ $hadirCount }} Hadir)
                </span>
            </div>
        </x-slot:stats>
    </x-public-hero>

    <section class="py-10" x-data="{ activePhoto: null }">
        <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
            <div class="grid gap-8 lg:grid-cols-12">
                <div class="lg:col-span-8 space-y-8">
                    @if ($kegiatan->cover)
                        <div class="reveal-scale overflow-hidden rounded-3xl border border-slate-200 bg-white dark:border-slate-800 dark:bg-slate-900">
                            <img src="{{ Storage::disk('public')->url($kegiatan->cover) }}" alt="{{ $kegiatan->judul }}" class="max-h-96 w-full object-cover">
                        </div>
                    @endif

                    <div class="reveal-on-scroll rounded-3xl border border-slate-200 bg-white p-6 sm:p-8 shadow-2xs dark:border-slate-800 dark:bg-slate-900 space-y-6">
                        <div>
                            <h2 class="font-display text-base font-extrabold text-slate-900 dark:text-white">Deskripsi Kegiatan</h2>
                            <p class="mt-2 whitespace-pre-line text-sm leading-relaxed text-slate-600 dark:text-slate-300">
                                {{ $kegiatan->deskripsi ?: 'Kegiatan rutin dan pembinaan anggota Rayon Sukasari 1 SMK Wikrama Bogor.' }}
                            </p>
                        </div>

                        @if ($kegiatan->tujuan)
                            <div class="rounded-2xl border border-indigo-200/60 bg-indigo-50/50 p-5 dark:border-indigo-900/50 dark:bg-indigo-950/20">
                                <h3 class="font-display text-xs font-bold uppercase tracking-wider text-[#4C5DF1] dark:text-indigo-300">Tujuan &amp; Sasaran</h3>
                                <p class="mt-1.5 text-sm leading-relaxed text-slate-700 dark:text-slate-300">{{ $kegiatan->tujuan }}</p>
                            </div>
                        @endif
                    </div>

                    {{-- Galeri Terkait --}}
                    <div class="reveal-on-scroll rounded-3xl border border-slate-200 bg-white p-6 sm:p-8 shadow-2xs dark:border-slate-800 dark:bg-slate-900">
                        <div class="flex items-center justify-between mb-5">
                            <h2 class="font-display text-base font-extrabold text-slate-900 dark:text-white">
                                Galeri Dokumentasi ({{ $kegiatan->galeris->count() }})
                            </h2>
                            <a href="{{ route('public.galeri', ['kegiatan_id' => $kegiatan->id]) }}" class="text-xs font-bold text-[#4C5DF1] hover:underline dark:text-indigo-400">
                                Buka di Galeri &rarr;
                            </a>
                        </div>

                        @if ($kegiatan->galeris->isEmpty())
                            <p class="py-6 text-center text-xs text-slate-400">Belum ada foto dokumentasi untuk kegiatan ini.</p>
                        @else
                            <div class="grid gap-4 sm:grid-cols-2 md:grid-cols-3" data-stagger>
                                @foreach ($kegiatan->galeris as $foto)
                                    <button type="button"
                                            @click="activePhoto = {{ Js::from(['url' => $foto->url, 'judul' => $foto->judul]) }}"
                                            class="group relative overflow-hidden rounded-2xl border border-slate-200 bg-slate-100 aspect-[4/3] transition hover:shadow-lg dark:border-slate-800 dark:bg-slate-800">
                                        <img src="{{ $foto->url }}" alt="{{ $foto->judul }}" loading="lazy" class="h-full w-full object-cover transition duration-500 group-hover:scale-105">
                                        <div class="absolute inset-x-0 bottom-0 bg-gradient-to-t from-slate-950/85 to-transparent p-3 text-left opacity-0 transition duration-200 group-hover:opacity-100">
                                            <span class="block truncate text-xs font-bold text-white">{{ $foto->judul }}</span>
                                        </div>
                                    </button>
                                @endforeach
                            </div>
                        @endif
                    </div>

                    {{-- Peserta Kegiatan --}}
                    @if ($kegiatan->peserta->isNotEmpty())
                        <div class="reveal-on-scroll rounded-3xl border border-slate-200 bg-white p-6 sm:p-8 shadow-2xs dark:border-slate-800 dark:bg-slate-900">
                            <h2 class="font-display text-base font-extrabold text-slate-900 dark:text-white mb-4">
                                Daftar Peserta ({{ $kegiatan->peserta->count() }} Siswa)
                            </h2>
                            <div class="flex flex-wrap gap-2">
                                @foreach ($kegiatan->peserta as $siswa)
                                    <div class="inline-flex items-center gap-2 rounded-xl border border-slate-200/80 bg-slate-50 px-3 py-1.5 text-xs transition hover:border-indigo-300 dark:border-slate-800 dark:bg-slate-950">
                                        <span class="size-2 rounded-full {{ $siswa->pivot?->hadir ? 'bg-emerald-500' : 'bg-slate-300 dark:bg-slate-600' }}"></span>
                                        <span class="font-semibold text-slate-800 dark:text-slate-200">{{ $siswa->name }}</span>
                                        @if ($siswa->rombel)
                                            <span class="text-[10px] text-slate-400">{{ $siswa->rombel->nama }}</span>
                                        @endif
                                    </div>
                                @endforeach
                            </div>
                        </div>
                    @endif
                </div>

                {{-- Sidebar --}}
                <div class="lg:col-span-4 space-y-6">
                    @if ($lainnya->isNotEmpty())
                        <div class="reveal-on-scroll rounded-3xl border border-slate-200 bg-white p-6 shadow-2xs dark:border-slate-800 dark:bg-slate-900">
                            <h3 class="font-display text-sm font-extrabold text-slate-900 dark:text-white mb-4">Kegiatan Lainnya</h3>
                            <div class="space-y-3">
                                @foreach ($lainnya as $other)
                                    <a href="{{ route('public.kegiatan.show', $other->slug) }}"
                                       class="block rounded-2xl border border-slate-100 bg-slate-50/70 p-3.5 transition hover:-translate-y-0.5 hover:border-indigo-500/50 dark:border-slate-800 dark:bg-slate-950/60">
                                        <span class="text-[10px] font-bold uppercase text-[#4C5DF1] dark:text-indigo-400">{{ $other->tanggal_mulai?->translatedFormat('d M Y') }}</span>
                                        <h4 class="font-display mt-1 text-xs font-bold text-slate-900 dark:text-white">{{ $other->judul }}</h4>
                                    </a>
                                @endforeach
                            </div>
                        </div>
                    @endif

                    @include('public.partials._sidebar', ['jurusanDistribution' => $jurusanDistribution, 'bkkUrl' => $bkkUrl])
                </div>
            </div>
        </div>

        {{-- Lightbox Modal --}}
        <div x-show="activePhoto" x-cloak @keydown.escape.window="activePhoto = null"
             x-transition:enter="transition ease-out duration-200"
             x-transition:enter-start="opacity-0"
             x-transition:enter-end="opacity-100"
             x-transition:leave="transition ease-in duration-150"
             x-transition:leave-start="opacity-100"
             x-transition:leave-end="opacity-0"
             class="fixed inset-0 z-50 flex items-center justify-center bg-slate-950/85 p-4 backdrop-blur-sm">
            <div @click.away="activePhoto = null"
                 x-transition:enter="transition ease-out duration-200"
                 x-transition:enter-start="opacity-0 scale-95"
                 x-transition:enter-end="opacity-100 scale-100"
                 class="relative max-w-3xl w-full">
                <button type="button" @click="activePhoto = null"
                        class="absolute -top-10 right-0 inline-flex items-center gap-1 text-xs font-bold text-white/80 hover:text-white">
                    <span>Tutup</span>
                    <i data-lucide="x" class="size-4"></i>
                </button>
                <img :src="activePhoto?.url" :alt="activePhoto?.judul" class="max-h-[80vh] w-full rounded-2xl object-contain bg-slate-900">
                <p class="mt-3 text-center text-sm font-semibold text-white" x-text="activePhoto?.judul"></p>
            </div>
        </div>
    </section>
</x-layouts.public>
