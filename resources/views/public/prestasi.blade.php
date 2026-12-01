@if ($stats['total'] > 0)
    @pushOnce('head')
        @vite('resources/js/charts.js')
    @endPushOnce
@endif

<x-layouts.public title="Prestasi Siswa" :rayon="$rayon" :bkkUrl="$bkkUrl">
    <x-public-hero
        badge="Capaian, Kejuaraan & Lisensi Keahlian"
        icon="trophy"
        tone="amber"
        title="Prestasi & Sertifikasi Rayon Sukasari 1"
        description="Daftar pencapaian akademik, kejuaraan kejuruan/non-akademik, serta sertifikasi kompetensi industri anggota Rayon Sukasari 1 yang telah diverifikasi pembimbing.">
        <x-slot:stats>
            <div class="grid grid-cols-2 gap-4 sm:grid-cols-5" data-stagger>
                <div class="card-interactive rounded-2xl border border-slate-200 bg-slate-50/70 p-4 dark:border-slate-800 dark:bg-slate-950/60">
                    <span class="text-[11px] font-bold uppercase tracking-wider text-slate-400">Total Prestasi</span>
                    <p class="font-display mt-1 text-2xl font-extrabold text-slate-900 dark:text-white" x-data="countUp({{ (int) $stats['total'] }})" x-text="display">{{ $stats['total'] }}</p>
                </div>
                <div class="card-interactive rounded-2xl border border-amber-200/80 bg-amber-50/50 p-4 dark:border-amber-950 dark:bg-amber-950/20">
                    <span class="text-[11px] font-bold uppercase tracking-wider text-amber-700 dark:text-amber-300">Nasional / Int.</span>
                    <p class="font-display mt-1 text-2xl font-extrabold text-amber-700 dark:text-amber-300" x-data="countUp({{ (int) $stats['nasional_up'] }})" x-text="display">{{ $stats['nasional_up'] }}</p>
                </div>
                <div class="card-interactive rounded-2xl border border-blue-200/80 bg-blue-50/50 p-4 dark:border-blue-950 dark:bg-blue-950/20">
                    <span class="text-[11px] font-bold uppercase tracking-wider text-blue-700 dark:text-blue-300">Akademik</span>
                    <p class="font-display mt-1 text-2xl font-extrabold text-blue-700 dark:text-blue-300" x-data="countUp({{ (int) $stats['akademik'] }})" x-text="display">{{ $stats['akademik'] }}</p>
                </div>
                <div class="card-interactive rounded-2xl border border-emerald-200/80 bg-emerald-50/50 p-4 dark:border-emerald-950 dark:bg-emerald-950/20">
                    <span class="text-[11px] font-bold uppercase tracking-wider text-emerald-700 dark:text-emerald-300">Non-Akademik</span>
                    <p class="font-display mt-1 text-2xl font-extrabold text-emerald-700 dark:text-emerald-300" x-data="countUp({{ (int) $stats['non_akademik'] }})" x-text="display">{{ $stats['non_akademik'] }}</p>
                </div>
                <div class="col-span-2 sm:col-span-1 card-interactive rounded-2xl border border-indigo-200/80 bg-indigo-50/50 p-4 dark:border-indigo-950 dark:bg-indigo-950/20">
                    <span class="text-[11px] font-bold uppercase tracking-wider text-[#4C5DF1] dark:text-indigo-300">Lisensi BNSP/Industri</span>
                    <p class="font-display mt-1 text-2xl font-extrabold text-[#4C5DF1] dark:text-indigo-300" x-data="countUp({{ (int) ($stats['sertifikat'] ?? 0) }})" x-text="display">{{ $stats['sertifikat'] ?? 0 }}</p>
                </div>
            </div>
        </x-slot:stats>
    </x-public-hero>

    <section class="py-10" x-data="{ viewMode: 'card', activePrestasi: null }" @keydown.escape.window="activePrestasi = null">
        <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8 space-y-10">
            {{-- Hall of Fame Siswa Berprestasi & Kompeten --}}
            @if ($hallOfFame->isNotEmpty())
                <div>
                    <div class="flex flex-wrap items-center justify-between gap-2 mb-4">
                        <div>
                            <span class="text-[11px] font-bold uppercase tracking-wider text-[#FF5500]">Hall of Fame</span>
                            <h2 class="font-display text-xl font-extrabold text-slate-900 dark:text-white">Siswa Berprestasi &amp; Tersertifikasi</h2>
                        </div>
                        <a href="{{ route('public.talenta.index') }}" class="text-xs font-bold text-[#4C5DF1] hover:underline">Lihat Semua Talenta &rarr;</a>
                    </div>

                    <div class="grid gap-4 sm:grid-cols-2 lg:grid-cols-3" data-stagger>
                        @foreach ($hallOfFame as $rank => $topUser)
                            @php $hasPublicTalenta = $topUser->talenta && $topUser->talenta->is_verified; @endphp
                            <div class="card-interactive flex items-center justify-between gap-3 rounded-2xl border border-slate-200 bg-white p-4 shadow-2xs hover:border-amber-400/70 dark:border-slate-800 dark:bg-slate-900">
                                <div class="flex items-center gap-3 min-w-0">
                                    <div @class([
                                        'grid size-10 shrink-0 place-items-center rounded-xl font-display text-sm font-black',
                                        'bg-amber-100 text-amber-800 ring-2 ring-amber-300/70 dark:bg-amber-950 dark:text-amber-300' => $rank === 0,
                                        'bg-slate-200/80 text-slate-700 ring-2 ring-slate-300/60 dark:bg-slate-800 dark:text-slate-200' => $rank === 1,
                                        'bg-orange-100 text-orange-800 ring-2 ring-orange-200/70 dark:bg-orange-950/60 dark:text-orange-300' => $rank === 2,
                                        'bg-slate-100 text-slate-600 dark:bg-slate-800 dark:text-slate-400' => $rank > 2,
                                    ])>
                                        #{{ $rank + 1 }}
                                    </div>
                                    <div class="min-w-0">
                                        <p class="truncate font-display text-sm font-extrabold text-slate-900 dark:text-white">{{ $topUser->name }}</p>
                                        <p class="truncate text-[11px] text-slate-500">{{ $topUser->rombel?->nama ?? 'Sukasari 1' }}</p>
                                        <div class="mt-1 flex flex-wrap gap-1.5 text-[10px] font-bold">
                                            @if ($topUser->prestasi_verified_count > 0)
                                                <span class="rounded bg-amber-50 px-1.5 py-0.5 text-amber-700 dark:bg-amber-950/60 dark:text-amber-300">🏆 {{ $topUser->prestasi_verified_count }} Prestasi</span>
                                            @endif
                                            @if ($topUser->sertifikat_verified_count > 0)
                                                <span class="rounded bg-blue-50 px-1.5 py-0.5 text-blue-700 dark:bg-blue-950/60 dark:text-blue-300">🎖️ {{ $topUser->sertifikat_verified_count }} Sertifikat</span>
                                            @endif
                                        </div>
                                    </div>
                                </div>
                                @if ($hasPublicTalenta)
                                    <a href="{{ route('public.talenta.show', $topUser->username) }}"
                                       title="Lihat Portofolio Talenta"
                                       class="grid size-8 shrink-0 place-items-center rounded-full bg-indigo-50 text-[#4C5DF1] transition hover:bg-[#4C5DF1] hover:text-white dark:bg-indigo-950">
                                        <i data-lucide="arrow-up-right" class="size-4"></i>
                                    </a>
                                @endif
                            </div>
                        @endforeach
                    </div>
                </div>
            @endif

            <div class="grid gap-8 lg:grid-cols-12">
                <div class="lg:col-span-8 space-y-6">
                    {{-- Grafik Prestasi per Tahun & Tingkat --}}
                    @if ($stats['total'] > 0)
                        <div class="grid gap-5 md:grid-cols-2">
                            <div class="rounded-3xl border border-slate-200 bg-white p-6 shadow-2xs dark:border-slate-800 dark:bg-slate-900">
                                <h2 class="font-display text-sm font-extrabold text-slate-900 dark:text-white">Grafik Prestasi per Tahun</h2>
                                <p class="text-[11px] text-slate-400">Akademik vs Non-Akademik terverifikasi</p>
                                <div class="mt-4 h-52">
                                    <canvas id="prestasiTahunChart"></canvas>
                                </div>
                            </div>

                            <div class="rounded-3xl border border-slate-200 bg-white p-6 shadow-2xs dark:border-slate-800 dark:bg-slate-900">
                                <h2 class="font-display text-sm font-extrabold text-slate-900 dark:text-white">Sebaran Tingkat Lomba</h2>
                                <p class="text-[11px] text-slate-400">Sekolah hingga Internasional</p>
                                <div class="mt-4 h-52">
                                    <canvas id="prestasiTingkatChart"></canvas>
                                </div>
                            </div>
                        </div>
                    @endif

                    {{-- Filter & View Mode --}}
                    <div class="rounded-2xl border border-slate-200 bg-white p-4 shadow-2xs dark:border-slate-800 dark:bg-slate-900 space-y-3">
                        <form method="GET" action="{{ route('public.prestasi') }}" class="grid gap-3 sm:grid-cols-2 lg:grid-cols-4">
                            <div class="relative">
                                <i data-lucide="search" class="pointer-events-none absolute left-3 top-1/2 size-4 -translate-y-1/2 text-slate-400"></i>
                                <input type="text" name="q" value="{{ $filters['q'] }}" placeholder="Cari prestasi / siswa..."
                                       class="w-full rounded-xl border border-slate-300 bg-slate-50 py-2.5 pl-9 pr-3 text-xs font-medium text-slate-900 focus:border-indigo-500 focus:bg-white focus:outline-none dark:border-slate-700 dark:bg-slate-800 dark:text-white">
                            </div>

                            <select name="tingkat" onchange="this.form.submit()"
                                    class="w-full rounded-xl border border-slate-300 bg-slate-50 px-3 py-2.5 text-xs font-semibold text-slate-800 focus:border-indigo-500 focus:outline-none dark:border-slate-700 dark:bg-slate-800 dark:text-white">
                                <option value="">Semua Tingkat</option>
                                @foreach ($tingkats as $key => $label)
                                    <option value="{{ $key }}" @selected($filters['tingkat'] === $key)>{{ $label }}</option>
                                @endforeach
                            </select>

                            <select name="kategori" onchange="this.form.submit()"
                                    class="w-full rounded-xl border border-slate-300 bg-slate-50 px-3 py-2.5 text-xs font-semibold text-slate-800 focus:border-indigo-500 focus:outline-none dark:border-slate-700 dark:bg-slate-800 dark:text-white">
                                <option value="">Semua Kategori</option>
                                @foreach ($kategoris as $key => $label)
                                    <option value="{{ $key }}" @selected($filters['kategori'] === $key)>{{ $label }}</option>
                                @endforeach
                            </select>

                            <div class="flex items-center gap-2">
                                <select name="tahun" onchange="this.form.submit()"
                                        class="w-full rounded-xl border border-slate-300 bg-slate-50 px-3 py-2.5 text-xs font-semibold text-slate-800 focus:border-indigo-500 focus:outline-none dark:border-slate-700 dark:bg-slate-800 dark:text-white">
                                    <option value="">Semua Tahun</option>
                                    @foreach ($tahuns as $yr)
                                        <option value="{{ $yr }}" @selected((string) $filters['tahun'] === (string) $yr)>{{ $yr }}</option>
                                    @endforeach
                                </select>
                                @if (array_filter($filters))
                                    <a href="{{ route('public.prestasi') }}" title="Reset Filter"
                                       class="grid size-9.5 shrink-0 place-items-center rounded-xl border border-slate-300 text-slate-500 hover:bg-slate-100 dark:border-slate-700 dark:text-slate-300">
                                        <i data-lucide="x" class="size-4"></i>
                                    </a>
                                @endif
                            </div>
                        </form>

                        <div class="flex items-center justify-between pt-1 border-t border-slate-100 dark:border-slate-800">
                            <span class="text-xs text-slate-500">Menampilkan <strong class="text-slate-800 dark:text-white">{{ $prestasis->total() }}</strong> prestasi</span>
                            <div class="inline-flex rounded-xl bg-slate-100 p-1 dark:bg-slate-800">
                                <button type="button" @click="viewMode = 'card'"
                                        :class="viewMode === 'card' ? 'bg-white text-slate-900 shadow-2xs dark:bg-slate-900 dark:text-white' : 'text-slate-500'"
                                        class="rounded-lg px-3 py-1 text-[11px] font-bold transition">Kartu</button>
                                <button type="button" @click="viewMode = 'table'"
                                        :class="viewMode === 'table' ? 'bg-white text-slate-900 shadow-2xs dark:bg-slate-900 dark:text-white' : 'text-slate-500'"
                                        class="rounded-lg px-3 py-1 text-[11px] font-bold transition">Tabel</button>
                            </div>
                        </div>
                    </div>

                    @if ($prestasis->isEmpty())
                        <div class="rounded-3xl border border-slate-200 bg-white p-12 text-center dark:border-slate-800 dark:bg-slate-900">
                            <i data-lucide="award" class="mx-auto size-10 text-slate-300"></i>
                            <h3 class="font-display mt-3 text-base font-bold text-slate-900 dark:text-white">Belum ada prestasi yang sesuai filter</h3>
                            <p class="mt-1 text-xs text-slate-500">Coba reset filter untuk melihat seluruh prestasi terverifikasi.</p>
                        </div>
                    @else
                        {{-- Card Grid View --}}
                        <div x-show="viewMode === 'card'" class="grid gap-5 sm:grid-cols-2" data-stagger>
                            @foreach ($prestasis as $p)
                                @php
                                    $talentaUrl = ($p->user?->talenta && $p->user->talenta->is_verified)
                                        ? route('public.talenta.show', $p->user->username)
                                        : null;
                                    $modalItem = [
                                        'judul' => $p->judul,
                                        'peringkat' => $p->peringkat ?: 'Juara',
                                        'tingkat' => $tingkats[$p->tingkat] ?? ucfirst($p->tingkat),
                                        'kategori' => $kategoris[$p->kategori] ?? ucfirst($p->kategori),
                                        'penyelenggara' => $p->penyelenggara ?? 'Penyelenggara Resmi',
                                        'tanggal' => $p->tanggal?->translatedFormat('d F Y'),
                                        'siswa' => $p->user?->name ?? 'Siswa',
                                        'rombel' => $p->user?->rombel?->nama ?? 'Sukasari 1',
                                        'sertifikat_url' => $p->sertifikat_url,
                                        'is_pdf' => $p->is_sertifikat_pdf,
                                        'talenta_url' => $talentaUrl,
                                    ];
                                @endphp
                                <div @click="activePrestasi = {{ Js::from($modalItem) }}"
                                     class="group card-interactive cursor-pointer flex flex-col justify-between rounded-3xl border border-slate-200 bg-white p-6 shadow-2xs dark:border-slate-800 dark:bg-slate-900">
                                    <div>
                                        <div class="flex items-center justify-between gap-2 mb-3">
                                            <span class="inline-flex items-center gap-1 rounded-full bg-amber-100 px-3 py-1 text-xs font-bold text-amber-800 dark:bg-amber-950 dark:text-amber-300">
                                                <i data-lucide="medal" class="size-3.5"></i>
                                                {{ $p->peringkat ?: 'Juara' }}
                                            </span>
                                            <span class="rounded-full bg-slate-100 px-2.5 py-0.5 text-[10px] font-bold uppercase text-slate-600 dark:bg-slate-800 dark:text-slate-300">
                                                {{ $tingkats[$p->tingkat] ?? ucfirst($p->tingkat) }}
                                            </span>
                                        </div>

                                        <h3 class="font-display text-base font-bold text-slate-900 group-hover:text-[#4C5DF1] transition dark:text-white leading-snug">
                                            {{ $p->judul }}
                                        </h3>

                                        <div class="mt-2.5 flex flex-wrap items-center gap-2 text-[11px] text-slate-500">
                                            <span class="rounded bg-indigo-50 px-2 py-0.5 font-semibold text-[#4C5DF1] dark:bg-indigo-950 dark:text-indigo-300">
                                                {{ $kategoris[$p->kategori] ?? ucfirst($p->kategori) }}
                                            </span>
                                            <span>· {{ $p->penyelenggara ?? 'Penyelenggara Resmi' }}</span>
                                        </div>
                                    </div>

                                    <div class="mt-5 flex items-center justify-between border-t border-slate-100 pt-3.5 text-xs dark:border-slate-800">
                                        <div>
                                            @if ($talentaUrl)
                                                <a href="{{ $talentaUrl }}" @click.stop class="block font-bold text-[#4C5DF1] hover:underline dark:text-indigo-400">
                                                    {{ $p->user?->name ?? 'Siswa' }} ↗
                                                </a>
                                            @else
                                                <span class="block font-bold text-slate-800 dark:text-slate-200">{{ $p->user?->name ?? 'Siswa' }}</span>
                                            @endif
                                            <span class="text-[11px] text-slate-400">{{ $p->user?->rombel?->nama ?? '-' }}</span>
                                        </div>
                                        <div class="text-right">
                                            <span class="block text-[11px] font-medium text-slate-400">{{ $p->tanggal?->translatedFormat('d M Y') }}</span>
                                            @if ($p->sertifikat_url)
                                                <span class="text-[10px] font-bold text-emerald-600">Piagam Tersedia</span>
                                            @endif
                                        </div>
                                    </div>
                                </div>
                            @endforeach
                        </div>

                        {{-- Table View --}}
                        <div x-show="viewMode === 'table'" x-cloak class="overflow-hidden rounded-3xl border border-slate-200 bg-white shadow-2xs dark:border-slate-800 dark:bg-slate-900">
                            <div class="overflow-x-auto">
                                <table class="w-full text-left text-xs">
                                    <thead class="border-b border-slate-200 bg-slate-50 text-[11px] font-bold uppercase tracking-wider text-slate-500 dark:border-slate-800 dark:bg-slate-950">
                                        <tr>
                                            <th class="px-5 py-3.5">Prestasi</th>
                                            <th class="px-5 py-3.5">Siswa</th>
                                            <th class="px-5 py-3.5">Tingkat</th>
                                            <th class="px-5 py-3.5">Tanggal</th>
                                        </tr>
                                    </thead>
                                    <tbody class="divide-y divide-slate-100 dark:divide-slate-800">
                                        @foreach ($prestasis as $p)
                                            <tr class="hover:bg-slate-50/70 dark:hover:bg-slate-800/50">
                                                <td class="px-5 py-3.5">
                                                    <span class="block font-bold text-slate-900 dark:text-white">{{ $p->judul }}</span>
                                                    <span class="text-[11px] text-slate-500">{{ $p->peringkat }} · {{ $p->penyelenggara }}</span>
                                                </td>
                                                <td class="px-5 py-3.5">
                                                    <span class="block font-semibold text-slate-800 dark:text-slate-200">{{ $p->user?->name }}</span>
                                                    <span class="text-[11px] text-slate-400">{{ $p->user?->rombel?->nama ?? '-' }}</span>
                                                </td>
                                                <td class="px-5 py-3.5">
                                                    <span class="inline-flex rounded-full bg-indigo-50 px-2.5 py-0.5 text-[11px] font-bold text-[#4C5DF1] dark:bg-indigo-950 dark:text-indigo-300">
                                                        {{ $tingkats[$p->tingkat] ?? ucfirst($p->tingkat) }}
                                                    </span>
                                                </td>
                                                <td class="px-5 py-3.5 text-slate-500 whitespace-nowrap">{{ $p->tanggal?->translatedFormat('d M Y') }}</td>
                                            </tr>
                                        @endforeach
                                    </tbody>
                                </table>
                            </div>
                        </div>

                        <div class="mt-6">
                            {{ $prestasis->links() }}
                        </div>
                    @endif

                    {{-- Etalase Sertifikasi Kompetensi Resmi (BNSP / Industri) --}}
                    @if ($sertifikats->isNotEmpty())
                        <div class="pt-4">
                            <div class="flex flex-wrap items-center justify-between gap-2 mb-4">
                                <div>
                                    <span class="text-[11px] font-bold uppercase tracking-wider text-blue-600">Kompetensi Terverifikasi</span>
                                    <h2 class="font-display text-xl font-extrabold text-slate-900 dark:text-white">Sertifikasi BNSP &amp; Lisensi Industri</h2>
                                </div>
                                <a href="{{ route('public.talenta.index', ['bersertifikat' => 1]) }}" class="text-xs font-bold text-[#4C5DF1] hover:underline">Filter Talenta Bersertifikat &rarr;</a>
                            </div>

                            <div class="grid gap-4 sm:grid-cols-2" data-stagger>
                                @foreach ($sertifikats as $s)
                                    <div class="card-interactive flex flex-col justify-between rounded-2xl border border-slate-200 bg-white p-5 shadow-2xs dark:border-slate-800 dark:bg-slate-900">
                                        <div>
                                            <div class="flex items-center justify-between gap-2 mb-2">
                                                <span class="rounded-md px-2 py-0.5 text-[10px] font-bold {{ $s->badgeClass() }}">{{ $s->jenisLabel() }}</span>
                                                <span class="text-[10px] font-bold text-emerald-600">✓ Terverifikasi</span>
                                            </div>
                                            <h3 class="font-display text-sm font-bold text-slate-900 dark:text-white">{{ $s->nama }}</h3>
                                            <p class="mt-1 text-xs text-slate-500">{{ $s->penerbit }}</p>
                                        </div>

                                        <div class="mt-4 flex items-center justify-between border-t border-slate-100 pt-3 text-xs dark:border-slate-800">
                                            <div>
                                                <span class="font-bold text-slate-800 dark:text-slate-200">{{ $s->user?->name }}</span>
                                                <span class="block text-[11px] text-slate-400">{{ $s->user?->rombel?->nama ?? '-' }}</span>
                                            </div>
                                            @if ($s->user?->talenta && $s->user->talenta->is_verified)
                                                <a href="{{ route('public.talenta.show', $s->user->username) }}" class="text-[11px] font-bold text-[#4C5DF1] hover:underline">Profil &rarr;</a>
                                            @endif
                                        </div>
                                    </div>
                                @endforeach
                            </div>
                        </div>
                    @endif
                </div>

                {{-- Sidebar --}}
                <div class="lg:col-span-4">
                    @include('public.partials._sidebar', ['jurusanDistribution' => $jurusanDistribution, 'bkkUrl' => $bkkUrl])
                </div>
            </div>
        </div>

        {{-- Modal Detail Prestasi & Pratinjau Piagam --}}
        <div x-show="activePrestasi" x-cloak
             class="fixed inset-0 z-50 flex items-center justify-center bg-black/75 p-4 backdrop-blur-sm"
             x-transition:enter="transition ease-out duration-200"
             x-transition:enter-start="opacity-0"
             x-transition:enter-end="opacity-100">
            <div @click.away="activePrestasi = null"
                 class="relative w-full max-w-xl rounded-3xl border border-slate-200 bg-white p-6 sm:p-8 shadow-2xl dark:border-slate-800 dark:bg-slate-900">
                <div class="flex items-start justify-between gap-4">
                    <div>
                        <span class="inline-flex items-center gap-1 rounded-full bg-amber-100 px-3 py-1 text-xs font-bold text-amber-800" x-text="activePrestasi?.peringkat + ' · ' + activePrestasi?.tingkat"></span>
                        <h3 class="font-display mt-2.5 text-xl font-extrabold text-slate-900 dark:text-white" x-text="activePrestasi?.judul"></h3>
                    </div>
                    <button type="button" @click="activePrestasi = null" class="grid size-8 shrink-0 place-items-center rounded-full bg-slate-100 text-slate-500 hover:bg-slate-200 dark:bg-slate-800">
                        <i data-lucide="x" class="size-4"></i>
                    </button>
                </div>

                <div class="mt-4 grid grid-cols-2 gap-3 rounded-2xl bg-slate-50 p-4 text-xs dark:bg-slate-800/60">
                    <div>
                        <span class="text-slate-400 block">Siswa</span>
                        <strong class="text-slate-900 dark:text-white" x-text="activePrestasi?.siswa"></strong>
                        <span class="block text-[11px] text-slate-500" x-text="activePrestasi?.rombel"></span>
                    </div>
                    <div>
                        <span class="text-slate-400 block">Penyelenggara</span>
                        <strong class="text-slate-900 dark:text-white" x-text="activePrestasi?.penyelenggara"></strong>
                        <span class="block text-[11px] text-slate-500" x-text="activePrestasi?.tanggal"></span>
                    </div>
                </div>

                <template x-if="activePrestasi?.sertifikat_url && !activePrestasi?.is_pdf">
                    <div class="mt-4 overflow-hidden rounded-2xl border border-slate-200 bg-slate-100 dark:border-slate-800 dark:bg-slate-950">
                        <img :src="activePrestasi?.sertifikat_url" :alt="activePrestasi?.judul" class="max-h-64 w-full object-contain">
                    </div>
                </template>

                <div class="mt-6 flex flex-wrap items-center justify-between gap-3 border-t border-slate-100 pt-4 dark:border-slate-800">
                    <a x-show="activePrestasi?.sertifikat_url" :href="activePrestasi?.sertifikat_url" target="_blank" rel="noopener noreferrer"
                       class="inline-flex items-center gap-1.5 rounded-xl border border-slate-200 px-3.5 py-2 text-xs font-bold text-slate-700 hover:bg-slate-50 dark:border-slate-700 dark:text-slate-200">
                        <i data-lucide="file-text" class="size-3.5"></i>
                        <span>Buka Berkas Piagam</span>
                    </a>

                    <a x-show="activePrestasi?.talenta_url" :href="activePrestasi?.talenta_url"
                       class="ml-auto inline-flex items-center gap-1.5 rounded-xl bg-[#4C5DF1] px-4 py-2 text-xs font-bold text-white shadow-xs hover:bg-indigo-600">
                        <span>Lihat Portofolio Talenta</span>
                        <i data-lucide="arrow-right" class="size-3.5"></i>
                    </a>
                </div>
            </div>
        </div>
    </section>

    @if ($stats['total'] > 0)
        @push('scripts')
            <script>
                document.addEventListener('DOMContentLoaded', () => {
                    if (!window.Chart) return;
                    const dark = document.documentElement.classList.contains('dark');
                    const tickColor = dark ? '#94a3b8' : '#64748b';
                    const gridColor = dark ? 'rgba(148,163,184,0.1)' : 'rgba(148,163,184,0.2)';

                    const tahunCanvas = document.getElementById('prestasiTahunChart');
                    if (tahunCanvas) {
                        new window.Chart(tahunCanvas, {
                            type: 'bar',
                            data: {
                                labels: @json($chartTahun['labels']),
                                datasets: [
                                    {
                                        label: 'Akademik',
                                        data: @json($chartTahun['akademik']),
                                        backgroundColor: '#4C5DF1',
                                        borderRadius: 6,
                                    },
                                    {
                                        label: 'Non-Akademik',
                                        data: @json($chartTahun['non_akademik']),
                                        backgroundColor: '#f59e0b',
                                        borderRadius: 6,
                                    }
                                ]
                            },
                            options: {
                                responsive: true,
                                maintainAspectRatio: false,
                                scales: {
                                    x: { grid: { display: false }, ticks: { color: tickColor } },
                                    y: { beginAtZero: true, ticks: { stepSize: 1, color: tickColor }, grid: { color: gridColor } }
                                },
                                plugins: { legend: { position: 'bottom', labels: { color: tickColor, boxWidth: 10, font: { size: 11 } } } }
                            }
                        });
                    }

                    const tingkatCanvas = document.getElementById('prestasiTingkatChart');
                    if (tingkatCanvas) {
                        new window.Chart(tingkatCanvas, {
                            type: 'bar',
                            data: {
                                labels: @json($chartTingkat['labels']),
                                datasets: [{
                                    label: 'Jumlah Prestasi',
                                    data: @json($chartTingkat['counts']),
                                    backgroundColor: ['#94a3b8', '#4C5DF1', '#0ea5e9', '#f59e0b', '#8b5cf6'],
                                    borderRadius: 6,
                                }]
                            },
                            options: {
                                indexAxis: 'y',
                                responsive: true,
                                maintainAspectRatio: false,
                                scales: {
                                    x: { beginAtZero: true, ticks: { stepSize: 1, color: tickColor }, grid: { color: gridColor } },
                                    y: { grid: { display: false }, ticks: { color: tickColor } }
                                },
                                plugins: { legend: { display: false } }
                            }
                        });
                    }
                });
            </script>
        @endpush
    @endif
</x-layouts.public>
