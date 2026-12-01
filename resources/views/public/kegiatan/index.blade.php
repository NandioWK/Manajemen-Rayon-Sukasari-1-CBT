<x-layouts.public title="Kegiatan Rayon" :rayon="$rayon" :bkkUrl="$bkkUrl">
    <x-public-hero
        badge="Agenda & Program Kerja"
        icon="calendar-days"
        title="Kegiatan Rayon Sukasari 1"
        description="Rekam jejak agenda pembinaan, kegiatan keagamaan, bakti sosial, hingga perlombaan yang mempererat kekompakan anggota rayon.">
        <x-slot:actions>
            <div class="flex flex-wrap gap-3 text-xs" data-stagger>
                <div class="card-interactive rounded-2xl border border-slate-200 bg-[#F8FAFE] px-4 py-2.5 dark:border-slate-800 dark:bg-slate-950">
                    <span class="text-slate-400 block">Total Agenda</span>
                    <strong class="font-display text-base text-slate-900 dark:text-white" x-data="countUp({{ (int) $stats['total'] }})" x-text="display">{{ $stats['total'] }}</strong>
                </div>
                <div class="card-interactive rounded-2xl border border-emerald-200 bg-emerald-50/50 px-4 py-2.5 dark:border-emerald-950 dark:bg-emerald-950/20">
                    <span class="text-emerald-700 dark:text-emerald-400 block">Berjalan</span>
                    <strong class="font-display text-base text-emerald-700 dark:text-emerald-300" x-data="countUp({{ (int) $stats['berjalan'] }})" x-text="display">{{ $stats['berjalan'] }}</strong>
                </div>
                <div class="card-interactive rounded-2xl border border-blue-200 bg-blue-50/50 px-4 py-2.5 dark:border-blue-950 dark:bg-blue-950/20">
                    <span class="text-blue-700 dark:text-blue-400 block">Selesai</span>
                    <strong class="font-display text-base text-blue-700 dark:text-blue-300" x-data="countUp({{ (int) $stats['selesai'] }})" x-text="display">{{ $stats['selesai'] }}</strong>
                </div>
            </div>
        </x-slot:actions>
    </x-public-hero>

    <section class="py-10">
        <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
            <div class="grid gap-8 lg:grid-cols-12">
                <div class="lg:col-span-8 space-y-6">
                    {{-- Filter Bar --}}
                    <div class="reveal-on-scroll rounded-2xl border border-slate-200 bg-white p-4 shadow-2xs dark:border-slate-800 dark:bg-slate-900">
                        <form method="GET" action="{{ route('public.kegiatan.index') }}" class="grid gap-3 sm:grid-cols-3">
                            <div class="relative">
                                <i data-lucide="search" class="pointer-events-none absolute left-3 top-1/2 size-4 -translate-y-1/2 text-slate-400"></i>
                                <input type="text" name="q" value="{{ $filters['search'] }}" placeholder="Cari nama kegiatan..."
                                       class="w-full rounded-xl border border-slate-300 bg-slate-50 py-2.5 pl-9 pr-3 text-xs font-medium text-slate-900 transition focus:border-indigo-500 focus:bg-white focus:outline-none dark:border-slate-700 dark:bg-slate-800 dark:text-white">
                            </div>

                            <select name="kategori" onchange="this.form.submit()"
                                    class="w-full rounded-xl border border-slate-300 bg-slate-50 px-3 py-2.5 text-xs font-semibold text-slate-800 transition focus:border-indigo-500 focus:outline-none dark:border-slate-700 dark:bg-slate-800 dark:text-white">
                                <option value="">Semua Kategori</option>
                                @foreach ($kategoris as $kat)
                                    <option value="{{ $kat->value }}" @selected($filters['kategori'] === $kat->value)>{{ ucfirst($kat->value) }}</option>
                                @endforeach
                            </select>

                            <div class="flex items-center gap-2">
                                <select name="status" onchange="this.form.submit()"
                                        class="w-full rounded-xl border border-slate-300 bg-slate-50 px-3 py-2.5 text-xs font-semibold text-slate-800 transition focus:border-indigo-500 focus:outline-none dark:border-slate-700 dark:bg-slate-800 dark:text-white">
                                    <option value="">Semua Status</option>
                                    @foreach ($statuses as $st)
                                        <option value="{{ $st->value }}" @selected($filters['status'] === $st->value)>{{ ucfirst($st->value) }}</option>
                                    @endforeach
                                </select>
                                @if (array_filter($filters))
                                    <a href="{{ route('public.kegiatan.index') }}" title="Reset Filter"
                                       class="grid size-9.5 shrink-0 place-items-center rounded-xl border border-slate-300 text-slate-500 transition hover:bg-slate-100 dark:border-slate-700 dark:text-slate-300">
                                        <i data-lucide="x" class="size-4"></i>
                                    </a>
                                @endif
                            </div>
                        </form>
                    </div>

                    {{-- Timeline / Daftar Kegiatan --}}
                    @if ($kegiatans->isEmpty())
                        <div class="reveal-scale rounded-3xl border border-slate-200 bg-white p-12 text-center dark:border-slate-800 dark:bg-slate-900">
                            <i data-lucide="calendar-off" class="mx-auto size-10 text-slate-300"></i>
                            <h3 class="font-display mt-3 text-base font-bold text-slate-900 dark:text-white">Tidak ada kegiatan ditemukan</h3>
                            <p class="mt-1 text-xs text-slate-500">Coba ubah kategori atau status filter untuk melihat agenda rayon lainnya.</p>
                        </div>
                    @else
                        <div class="space-y-4" data-stagger>
                            @foreach ($kegiatans as $item)
                                @php
                                    $stVal = $item->status?->value ?? (string) $item->status;
                                    $katVal = $item->kategori?->value ?? (string) $item->kategori;
                                    $stBadge = match ($stVal) {
                                        'berjalan'     => 'bg-emerald-100 text-emerald-800 dark:bg-emerald-950 dark:text-emerald-300',
                                        'direncanakan' => 'bg-blue-100 text-blue-800 dark:bg-blue-950 dark:text-blue-300',
                                        'selesai'      => 'bg-slate-100 text-slate-700 dark:bg-slate-800 dark:text-slate-300',
                                        'batal'        => 'bg-rose-100 text-rose-800 dark:bg-rose-950 dark:text-rose-300',
                                        default        => 'bg-slate-100 text-slate-700',
                                    };
                                @endphp
                                <article class="group card-interactive overflow-hidden rounded-3xl border border-slate-200 bg-white shadow-2xs dark:border-slate-800 dark:bg-slate-900">
                                    <div class="flex flex-col sm:flex-row">
                                        {{-- Cover / Tanggal Strip --}}
                                        @if ($item->cover)
                                            <a href="{{ route('public.kegiatan.show', $item->slug) }}" class="sm:w-52 shrink-0 overflow-hidden bg-slate-100 dark:bg-slate-800">
                                                <img src="{{ Storage::disk('public')->url($item->cover) }}" alt="{{ $item->judul }}" loading="lazy" class="h-44 sm:h-full w-full object-cover transition duration-500 group-hover:scale-105">
                                            </a>
                                        @else
                                            <a href="{{ route('public.kegiatan.show', $item->slug) }}" class="flex sm:w-44 shrink-0 flex-col items-center justify-center bg-gradient-to-br from-indigo-500/10 via-indigo-50 to-slate-50 p-6 text-center transition-colors group-hover:from-indigo-500/20 dark:from-indigo-950/60 dark:via-slate-900 dark:to-slate-950">
                                                <span class="font-display text-3xl font-extrabold text-[#4C5DF1] dark:text-indigo-300">
                                                    {{ $item->tanggal_mulai?->format('d') }}
                                                </span>
                                                <span class="text-xs font-bold uppercase tracking-wider text-slate-500">
                                                    {{ $item->tanggal_mulai?->translatedFormat('M Y') }}
                                                </span>
                                            </a>
                                        @endif

                                        <div class="flex flex-1 flex-col justify-between p-6">
                                            <div>
                                                <div class="flex flex-wrap items-center gap-2 mb-2.5">
                                                    <span class="rounded-full px-2.5 py-0.5 text-[10px] font-bold uppercase {{ $stBadge }}">
                                                        {{ ucfirst($stVal) }}
                                                    </span>
                                                    <span class="rounded-full bg-indigo-50 px-2.5 py-0.5 text-[10px] font-bold uppercase text-[#4C5DF1] dark:bg-indigo-950 dark:text-indigo-300">
                                                        {{ ucfirst($katVal) }}
                                                    </span>
                                                </div>

                                                <a href="{{ route('public.kegiatan.show', $item->slug) }}">
                                                    <h2 class="font-display text-lg font-extrabold text-slate-900 group-hover:text-[#4C5DF1] transition dark:text-white dark:group-hover:text-indigo-400">
                                                        {{ $item->judul }}
                                                    </h2>
                                                </a>

                                                <p class="mt-2 text-xs leading-relaxed text-slate-600 dark:text-slate-400 line-clamp-2">
                                                    {{ $item->deskripsi ?? $item->tujuan }}
                                                </p>
                                            </div>

                                            <div class="mt-5 flex flex-wrap items-center justify-between gap-3 border-t border-slate-100 pt-3.5 text-[11px] text-slate-500 dark:border-slate-800">
                                                <div class="flex flex-wrap items-center gap-4">
                                                    <span class="inline-flex items-center gap-1">
                                                        <i data-lucide="map-pin" class="size-3.5 text-slate-400"></i>
                                                        {{ $item->lokasi ?? 'SMK Wikrama Bogor' }}
                                                    </span>
                                                    <span class="inline-flex items-center gap-1">
                                                        <i data-lucide="users" class="size-3.5 text-slate-400"></i>
                                                        {{ $item->peserta_count }} Peserta
                                                    </span>
                                                    @if ($item->galeris_count > 0)
                                                        <span class="inline-flex items-center gap-1">
                                                            <i data-lucide="image" class="size-3.5 text-slate-400"></i>
                                                            {{ $item->galeris_count }} Foto
                                                        </span>
                                                    @endif
                                                </div>

                                                <a href="{{ route('public.kegiatan.show', $item->slug) }}" class="inline-flex items-center gap-1 font-bold text-[#4C5DF1] group-hover:translate-x-0.5 transition-transform dark:text-indigo-400">
                                                    <span>Detail</span>
                                                    <i data-lucide="arrow-right" class="size-3.5"></i>
                                                </a>
                                            </div>
                                        </div>
                                    </div>
                                </article>
                            @endforeach
                        </div>

                        <div class="mt-6">
                            {{ $kegiatans->links() }}
                        </div>
                    @endif
                </div>

                {{-- Sidebar --}}
                <div class="lg:col-span-4">
                    @include('public.partials._sidebar', ['jurusanDistribution' => $jurusanDistribution, 'bkkUrl' => $bkkUrl])
                </div>
            </div>
        </div>
    </section>
</x-layouts.public>
