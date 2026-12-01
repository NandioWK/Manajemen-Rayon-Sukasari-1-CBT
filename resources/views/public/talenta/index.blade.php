<x-layouts.public title="Direktori Talenta" :rayon="$rayon" :bkkUrl="$bkkUrl">
    <x-public-hero
        badge="Portofolio & Keahlian Siswa"
        icon="sparkles"
        title="Talenta Kreatif Rayon Sukasari 1"
        description="Temukan siswa bertalenta di bidang rekayasa perangkat lunak, desain visual, jaringan, kuliner, dan layanan industri yang siap berkolaborasi.">
        <x-slot:actions>
            <div class="grid grid-cols-2 sm:grid-cols-4 gap-2.5 text-xs" data-stagger>
                <div class="card-interactive rounded-2xl border border-slate-200 bg-slate-50 px-3.5 py-2.5 dark:border-slate-800 dark:bg-slate-950">
                    <span class="block text-slate-400 text-[11px]">Talenta Terbit</span>
                    <strong class="font-display text-base text-slate-900 dark:text-white" x-data="countUp({{ (int) $stats['total'] }})" x-text="display">{{ $stats['total'] }}</strong>
                </div>
                <div class="card-interactive rounded-2xl border border-amber-200 bg-amber-50/50 px-3.5 py-2.5 dark:border-amber-950 dark:bg-amber-950/20">
                    <span class="block text-amber-700 dark:text-amber-300 text-[11px]">Unggulan</span>
                    <strong class="font-display text-base text-amber-700 dark:text-amber-300" x-data="countUp({{ (int) $stats['featured'] }})" x-text="display">{{ $stats['featured'] }}</strong>
                </div>
                <div class="card-interactive rounded-2xl border border-blue-200 bg-blue-50/50 px-3.5 py-2.5 dark:border-blue-950 dark:bg-blue-950/20">
                    <span class="block text-blue-700 dark:text-blue-300 text-[11px]">Bersertifikat</span>
                    <strong class="font-display text-base text-blue-700 dark:text-blue-300" x-data="countUp({{ (int) $stats['bersertifikat'] }})" x-text="display">{{ $stats['bersertifikat'] }}</strong>
                </div>
                <div class="card-interactive rounded-2xl border border-emerald-200 bg-emerald-50/50 px-3.5 py-2.5 dark:border-emerald-950 dark:bg-emerald-950/20">
                    <span class="block text-emerald-700 dark:text-emerald-300 text-[11px]">Siap PKL/Karir</span>
                    <strong class="font-display text-base text-emerald-700 dark:text-emerald-300" x-data="countUp({{ (int) $stats['terbuka_peluang'] }})" x-text="display">{{ $stats['terbuka_peluang'] }}</strong>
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
                        <form method="GET" action="{{ route('public.talenta.index') }}" class="space-y-3">
                            <div class="grid gap-3 sm:grid-cols-2 lg:grid-cols-4">
                                <div class="relative">
                                    <i data-lucide="search" class="pointer-events-none absolute left-3 top-1/2 size-4 -translate-y-1/2 text-slate-400"></i>
                                    <input type="text" name="q" value="{{ $filters['q'] }}" placeholder="Cari nama atau keahlian..."
                                           class="w-full rounded-xl border border-slate-300 bg-slate-50 py-2.5 pl-9 pr-3 text-xs font-medium text-slate-900 transition focus:border-indigo-500 focus:bg-white focus:outline-none dark:border-slate-700 dark:bg-slate-800 dark:text-white">
                                </div>

                                <select name="jurusan_id" onchange="this.form.submit()"
                                        class="w-full rounded-xl border border-slate-300 bg-slate-50 px-3 py-2.5 text-xs font-semibold text-slate-800 transition focus:border-indigo-500 focus:outline-none dark:border-slate-700 dark:bg-slate-800 dark:text-white">
                                    <option value="">Semua Jurusan</option>
                                    @foreach ($jurusans as $j)
                                        <option value="{{ $j->id }}" @selected((int) $filters['jurusan_id'] === $j->id)>{{ $j->kode }} — {{ $j->nama }}</option>
                                    @endforeach
                                </select>

                                <select name="keahlian" onchange="this.form.submit()"
                                        class="w-full rounded-xl border border-slate-300 bg-slate-50 px-3 py-2.5 text-xs font-semibold text-slate-800 transition focus:border-indigo-500 focus:outline-none dark:border-slate-700 dark:bg-slate-800 dark:text-white">
                                    <option value="">Semua Keahlian</option>
                                    @foreach ($allSkills as $skill)
                                        <option value="{{ $skill }}" @selected($filters['keahlian'] === $skill)>{{ $skill }}</option>
                                    @endforeach
                                </select>

                                <select name="peluang" onchange="this.form.submit()"
                                        class="w-full rounded-xl border border-slate-300 bg-slate-50 px-3 py-2.5 text-xs font-semibold text-slate-800 transition focus:border-indigo-500 focus:outline-none dark:border-slate-700 dark:bg-slate-800 dark:text-white">
                                    <option value="">Semua Peluang Dicari</option>
                                    @php
                                        $pList = ['PKL / Prakerin', 'Magang Industri', 'Kerja Penuh Waktu', 'Kerja Paruh Waktu', 'Proyek Lepas (Freelance)'];
                                    @endphp
                                    @foreach ($pList as $pItem)
                                        <option value="{{ $pItem }}" @selected($filters['peluang'] === $pItem)>{{ $pItem }}</option>
                                    @endforeach
                                </select>
                            </div>

                            <div class="flex flex-wrap items-center justify-between gap-3 border-t border-slate-100 pt-3 dark:border-slate-800">
                                <div class="flex flex-wrap items-center gap-4 text-xs font-semibold text-slate-700 dark:text-slate-300">
                                    <label class="inline-flex items-center gap-2 cursor-pointer">
                                        <input type="checkbox" name="bersertifikat" value="1" @checked($filters['bersertifikat']) onchange="this.form.submit()"
                                               class="rounded border-slate-300 text-[#4C5DF1] focus:ring-indigo-500">
                                        <span class="inline-flex items-center gap-1"><i data-lucide="award" class="size-3.5 text-blue-600"></i> Bersertifikasi LSP/Industri</span>
                                    </label>
                                    <label class="inline-flex items-center gap-2 cursor-pointer">
                                        <input type="checkbox" name="featured" value="1" @checked($filters['featured']) onchange="this.form.submit()"
                                               class="rounded border-slate-300 text-amber-600 focus:ring-amber-500">
                                        <span class="inline-flex items-center gap-1"><i data-lucide="star" class="size-3.5 text-amber-500"></i> Unggulan saja</span>
                                    </label>
                                </div>

                                @if ($filters['q'] !== '' || $filters['jurusan_id'] || $filters['keahlian'] !== '' || $filters['peluang'] !== '' || $filters['bersertifikat'] || $filters['featured'])
                                    <a href="{{ route('public.talenta.index') }}" title="Reset Semua Filter"
                                       class="inline-flex items-center gap-1 rounded-xl border border-slate-200 px-3 py-1.5 text-xs font-bold text-slate-600 transition hover:bg-slate-100 dark:border-slate-700 dark:text-slate-300 dark:hover:bg-slate-800">
                                        <i data-lucide="rotate-ccw" class="size-3.5"></i>
                                        <span>Reset Filter</span>
                                    </a>
                                @endif
                            </div>
                        </form>
                    </div>

                    {{-- Grid Talenta --}}
                    @if ($talentas->isEmpty())
                        <div class="reveal-scale rounded-3xl border border-slate-200 bg-white p-12 text-center dark:border-slate-800 dark:bg-slate-900">
                            <i data-lucide="sparkles" class="mx-auto size-10 text-slate-300"></i>
                            <h3 class="font-display mt-3 text-base font-bold text-slate-900 dark:text-white">Belum ada talenta yang sesuai</h3>
                            <p class="mt-1 text-xs text-slate-500">Coba ubah filter jurusan atau kata kunci untuk menemukan talenta lainnya.</p>
                        </div>
                    @else
                        <div class="grid gap-5 sm:grid-cols-2" data-stagger>
                            @foreach ($talentas as $t)
                                <a href="{{ route('public.talenta.show', $t->user->username) }}"
                                   class="group card-interactive flex flex-col justify-between rounded-3xl border border-slate-200 bg-white p-6 shadow-2xs dark:border-slate-800 dark:bg-slate-900">
                                    <div>
                                        <div class="flex items-start justify-between gap-3">
                                            <div class="flex items-center gap-3 min-w-0">
                                                @if ($t->user?->photo_url)
                                                    <img src="{{ $t->user->photo_url }}" alt="{{ $t->user->name }}" class="size-12 shrink-0 rounded-2xl object-cover transition-transform duration-300 group-hover:scale-105">
                                                @else
                                                    <div class="grid size-12 shrink-0 place-items-center rounded-2xl bg-gradient-to-br from-[#4C5DF1] to-[#6E80FD] font-display text-sm font-extrabold text-white transition-transform duration-300 group-hover:scale-105">
                                                        {{ $t->user?->initials ?? strtoupper(substr($t->user?->name ?? '?', 0, 2)) }}
                                                    </div>
                                                @endif
                                                <div class="min-w-0">
                                                    <h2 class="font-display truncate text-base font-bold text-slate-900 group-hover:text-[#4C5DF1] transition dark:text-white">
                                                        {{ $t->user?->name }}
                                                    </h2>
                                                    <span class="block truncate text-xs text-slate-500">{{ $t->user?->rombel?->nama ?? 'Anggota Rayon' }}</span>
                                                </div>
                                            </div>

                                            <div class="flex flex-col items-end gap-1 shrink-0">
                                                @if ($t->is_featured)
                                                    <span class="rounded-full bg-amber-100 px-2 py-0.5 text-[10px] font-bold text-amber-800 dark:bg-amber-950 dark:text-amber-300">
                                                        ★ Unggulan
                                                    </span>
                                                @endif
                                                @if ($t->status_ketersediaan === 'tersedia')
                                                    <span class="inline-flex items-center gap-1 rounded-full bg-emerald-50 px-2 py-0.5 text-[10px] font-bold text-emerald-700 dark:bg-emerald-950/60 dark:text-emerald-300">
                                                        <span class="size-1.5 rounded-full bg-emerald-500 animate-pulse"></span>
                                                        <span>Siap Peluang</span>
                                                    </span>
                                                @elseif ($t->status_ketersediaan === 'sedang_pkl')
                                                    <span class="rounded-full bg-amber-50 px-2 py-0.5 text-[10px] font-bold text-amber-700 dark:bg-amber-950/60 dark:text-amber-300">
                                                        Sedang PKL
                                                    </span>
                                                @endif
                                            </div>
                                        </div>

                                        <p class="mt-3 text-xs font-bold text-[#4C5DF1] dark:text-indigo-400">
                                            {{ $t->headline ?: 'Talenta Sukasari 1' }}
                                        </p>
                                        <p class="mt-1.5 text-xs leading-relaxed text-slate-600 dark:text-slate-400 line-clamp-2">
                                            {{ $t->bio }}
                                        </p>

                                        {{-- Badges Keahlian --}}
                                        <div class="mt-3 flex flex-wrap gap-1.5">
                                            @foreach (array_slice($t->keahlian ?? [], 0, 4) as $skill)
                                                <span class="rounded-lg bg-slate-100 px-2 py-0.5 text-[10px] font-semibold text-slate-700 dark:bg-slate-800 dark:text-slate-300">
                                                    {{ $skill }}
                                                </span>
                                            @endforeach
                                        </div>

                                        {{-- Target Peluang yang Dicari --}}
                                        @if (!empty($t->peluang_dicari))
                                            <div class="mt-2.5 flex flex-wrap items-center gap-1">
                                                @foreach (array_slice($t->peluang_dicari, 0, 2) as $pTarget)
                                                    <span class="inline-flex items-center gap-1 rounded-md bg-indigo-50 px-1.5 py-0.5 text-[9px] font-bold text-[#4C5DF1] dark:bg-indigo-950/60 dark:text-indigo-300">
                                                        <i data-lucide="target" class="size-2.5"></i>
                                                        <span>{{ $pTarget }}</span>
                                                    </span>
                                                @endforeach
                                            </div>
                                        @endif
                                    </div>

                                    <div class="mt-5 flex items-center justify-between border-t border-slate-100 pt-3.5 text-[11px] text-slate-500 dark:border-slate-800">
                                        <div class="flex items-center gap-2">
                                            <span>{{ $t->karyas_count }} Proyek</span>
                                            @if ($t->sertifikats_count > 0)
                                                <span>·</span>
                                                <span class="inline-flex items-center gap-1 font-bold text-blue-700 dark:text-blue-400">
                                                    <i data-lucide="award" class="size-3"></i>
                                                    <span>{{ $t->sertifikats_count }} Lisensi</span>
                                                </span>
                                            @endif
                                        </div>
                                        <span class="inline-flex items-center gap-1 font-bold text-[#4C5DF1] transition-transform group-hover:translate-x-0.5 dark:text-indigo-400">
                                            <span>Lihat Profil</span>
                                            <i data-lucide="arrow-right" class="size-3.5"></i>
                                        </span>
                                    </div>
                                </a>
                            @endforeach
                        </div>

                        <div class="mt-6">
                            {{ $talentas->links() }}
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
