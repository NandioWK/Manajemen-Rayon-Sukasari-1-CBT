@if ($stats['total'] > 0)
    @pushOnce('head')
        @vite('resources/js/charts.js')
    @endPushOnce
@endif

<x-layouts.public title="Direktori Alumni" :rayon="$rayon" :bkkUrl="$bkkUrl">
    <x-public-hero
        badge="Keluarga Besar Alumni Sukasari 1"
        icon="graduation-cap"
        title="Direktori Alumni Rayon Sukasari 1"
        description="Menelusuri pencapaian, jejaring alumni mentor, dan perjalanan karier lulusan Rayon Sukasari 1 SMK Wikrama Bogor di industri teknologi, perguruan tinggi, dan wirausaha mandiri.">
        <x-slot:actions>
            @if (($stats['mentor'] ?? 0) > 0)
                <a href="{{ route('alumni.index', array_merge($filters, ['mentor' => 1])) }}"
                   class="btn-shimmer inline-flex shrink-0 items-center gap-2 rounded-2xl border border-emerald-200 bg-emerald-50/80 px-4 py-3 text-xs font-bold text-emerald-800 shadow-2xs transition hover:-translate-y-0.5 hover:bg-emerald-100 dark:border-emerald-900 dark:bg-emerald-950/40 dark:text-emerald-300">
                    <i data-lucide="sparkles" class="size-4 text-emerald-600 animate-pulse"></i>
                    <span>Tersedia {{ $stats['mentor'] }} Alumni Mentor</span>
                </a>
            @endif
        </x-slot:actions>
        <x-slot:stats>
            <div class="grid gap-4 grid-cols-2 lg:grid-cols-4" data-stagger>
                <div class="card-interactive rounded-2xl border border-slate-200 bg-slate-50/70 p-5 dark:border-slate-800 dark:bg-slate-950/60">
                    <span class="text-[11px] font-bold uppercase tracking-wider text-slate-500">Total Alumni Terdata</span>
                    <p class="mt-2 font-display text-3xl font-extrabold text-slate-900 dark:text-white" x-data="countUp({{ (int) $stats['total'] }})" x-text="display">{{ $stats['total'] }}</p>
                    <p class="mt-1 text-xs text-slate-500">Lulusan Sukasari 1</p>
                </div>
                <div class="card-interactive rounded-2xl border border-emerald-200/80 bg-emerald-50/50 p-5 dark:border-emerald-950 dark:bg-emerald-950/20">
                    <span class="text-[11px] font-bold uppercase tracking-wider text-emerald-700 dark:text-emerald-300">Bekerja (Industri)</span>
                    <p class="mt-2 font-display text-3xl font-extrabold text-emerald-700 dark:text-emerald-300">
                        <span x-data="countUp({{ (int) $stats['kerja'] }})" x-text="display">{{ $stats['kerja'] }}</span>
                        <span class="text-sm font-semibold text-slate-500">({{ $stats['persen_kerja'] }}%)</span>
                    </p>
                    <p class="mt-1 text-xs text-emerald-600/80 dark:text-emerald-400">Profesional di berbagai bidang</p>
                </div>
                <div class="card-interactive rounded-2xl border border-blue-200/80 bg-blue-50/50 p-5 dark:border-blue-950 dark:bg-blue-950/20">
                    <span class="text-[11px] font-bold uppercase tracking-wider text-blue-700 dark:text-blue-300">Pendidikan Tinggi</span>
                    <p class="mt-2 font-display text-3xl font-extrabold text-blue-700 dark:text-blue-300">
                        <span x-data="countUp({{ (int) $stats['kuliah'] }})" x-text="display">{{ $stats['kuliah'] }}</span>
                        <span class="text-sm font-semibold text-slate-500">({{ $stats['persen_kuliah'] }}%)</span>
                    </p>
                    <p class="mt-1 text-xs text-blue-600/80 dark:text-blue-400">Melanjutkan kuliah PTN/PTS</p>
                </div>
                <div class="card-interactive rounded-2xl border border-amber-200/80 bg-amber-50/50 p-5 dark:border-amber-950 dark:bg-amber-950/20">
                    <span class="text-[11px] font-bold uppercase tracking-wider text-amber-700 dark:text-amber-300">Wirausaha</span>
                    <p class="mt-2 font-display text-3xl font-extrabold text-amber-700 dark:text-amber-300">
                        <span x-data="countUp({{ (int) $stats['wirausaha'] }})" x-text="display">{{ $stats['wirausaha'] }}</span>
                        <span class="text-sm font-semibold text-slate-500">({{ $stats['persen_wirausaha'] }}%)</span>
                    </p>
                    <p class="mt-1 text-xs text-amber-600/80 dark:text-amber-400">Merintis usaha mandiri</p>
                </div>
            </div>
        </x-slot:stats>
    </x-public-hero>

    <div class="mx-auto max-w-7xl px-4 py-10 sm:px-6 lg:px-8 space-y-8"
         x-data="{ activeAlumni: null }"
         @keydown.escape.window="activeAlumni = null">

        {{-- CHART SEBARAN STATUS & SEBARAN KOTA (PETA ALUMNI) --}}
        @if ($stats['total'] > 0)
            <div class="grid gap-6 lg:grid-cols-12">
                {{-- Chart Sebaran Status --}}
                <div class="lg:col-span-5 rounded-3xl border border-slate-200 bg-white p-6 shadow-2xs dark:border-slate-800 dark:bg-slate-900">
                    <div class="flex items-center justify-between mb-4">
                        <div>
                            <h2 class="font-display text-base font-extrabold text-slate-900 dark:text-white">Sebaran Karier Alumni</h2>
                            <p class="text-xs text-slate-400">Proporsi bekerja, kuliah &amp; wirausaha</p>
                        </div>
                        <span class="rounded-full bg-indigo-50 px-2.5 py-0.5 text-[11px] font-bold text-[#4C5DF1] dark:bg-indigo-950 dark:text-indigo-300">
                            {{ $stats['total'] }} Terdata
                        </span>
                    </div>
                    <div class="relative mx-auto h-52 w-52">
                        <canvas id="alumniStatusChart"></canvas>
                    </div>
                </div>

                {{-- Peta Sebaran Kota Alumni --}}
                <div class="lg:col-span-7 rounded-3xl border border-slate-200 bg-white p-6 shadow-2xs dark:border-slate-800 dark:bg-slate-900">
                    <div class="flex items-center justify-between mb-4">
                        <div>
                            <h2 class="font-display text-base font-extrabold text-slate-900 dark:text-white">Peta Persebaran Kota Alumni</h2>
                            <p class="text-xs text-slate-400">Klik nama kota untuk menyaring alumni di kota tersebut</p>
                        </div>
                        @if ($filters['kota'])
                            <a href="{{ route('alumni.index', array_filter(array_merge($filters, ['kota' => null]))) }}"
                               class="text-xs font-bold text-[#4C5DF1] hover:underline">Tampilkan Semua Kota</a>
                        @endif
                    </div>

                    @if ($kotaStats->isEmpty())
                        <p class="py-10 text-center text-xs text-slate-400">Belum ada data kota domisili alumni.</p>
                    @else
                        <div class="grid gap-3 sm:grid-cols-2">
                            @foreach ($kotaStats as $ks)
                                @php $isCityActive = $filters['kota'] === $ks['kota']; @endphp
                                <a href="{{ route('alumni.index', array_filter(array_merge($filters, ['kota' => $isCityActive ? null : $ks['kota']]))) }}"
                                   @class([
                                       'block rounded-2xl border p-3.5 transition',
                                       'border-[#4C5DF1] bg-indigo-50/70 dark:border-indigo-700 dark:bg-indigo-950/40' => $isCityActive,
                                       'border-slate-200/80 bg-slate-50/60 hover:border-indigo-400 dark:border-slate-800 dark:bg-slate-950/60' => ! $isCityActive,
                                   ])>
                                    <div class="flex items-center justify-between text-xs mb-1.5">
                                        <span class="inline-flex items-center gap-1.5 font-bold text-slate-800 dark:text-slate-200">
                                            <i data-lucide="map-pin" class="size-3.5 text-[#4C5DF1]"></i>
                                            {{ $ks['kota'] }}
                                        </span>
                                        <span class="font-semibold text-slate-600 dark:text-slate-300">
                                            {{ $ks['jumlah'] }} <span class="text-slate-400">({{ $ks['persentase'] }}%)</span>
                                        </span>
                                    </div>
                                    <div class="h-1.5 w-full overflow-hidden rounded-full bg-slate-200 dark:bg-slate-800">
                                        <div class="h-full rounded-full bg-[#4C5DF1]" style="width: {{ max($ks['persentase'], 6) }}%"></div>
                                    </div>
                                </a>
                            @endforeach
                        </div>
                    @endif
                </div>
            </div>
        @endif

        {{-- Search & Filters Card --}}
        <div class="rounded-2xl border border-slate-200 bg-white p-5 shadow-2xs dark:border-slate-800 dark:bg-slate-900 space-y-3">
            <form method="GET" action="{{ route('alumni.index') }}" class="space-y-3">
                @if ($filters['kota'])
                    <input type="hidden" name="kota" value="{{ $filters['kota'] }}">
                @endif
                <div class="grid gap-3 sm:grid-cols-2 lg:grid-cols-5">
                    <div class="lg:col-span-2">
                        <label for="q" class="sr-only">Cari alumni</label>
                        <div class="relative">
                            <i data-lucide="search" class="pointer-events-none absolute left-3.5 top-1/2 size-4 -translate-y-1/2 text-slate-400"></i>
                            <input type="text" id="q" name="q" value="{{ $filters['q'] }}" placeholder="Cari nama alumni, instansi, topik mentor, atau kota..."
                                   class="w-full rounded-xl border border-slate-300 bg-slate-50 py-2.5 pl-10 pr-4 text-xs font-medium text-slate-900 placeholder-slate-400 focus:border-indigo-500 focus:bg-white focus:outline-none dark:border-slate-700 dark:bg-slate-800 dark:text-white">
                        </div>
                    </div>

                    <div>
                        <label for="angkatan" class="sr-only">Angkatan Lulus</label>
                        <select id="angkatan" name="angkatan" onchange="this.form.submit()"
                                class="w-full rounded-xl border border-slate-300 bg-slate-50 px-3 py-2.5 text-xs font-medium text-slate-900 focus:border-indigo-500 focus:bg-white focus:outline-none dark:border-slate-700 dark:bg-slate-800 dark:text-white">
                            <option value="">Semua Angkatan Lulus</option>
                            @foreach ($angkatans as $y)
                                <option value="{{ $y }}" @selected((string) $filters['angkatan'] === (string) $y)>Lulus {{ $y }}</option>
                            @endforeach
                        </select>
                    </div>

                    <div>
                        <label for="status" class="sr-only">Status Aktivitas</label>
                        <select id="status" name="status" onchange="this.form.submit()"
                                class="w-full rounded-xl border border-slate-300 bg-slate-50 px-3 py-2.5 text-xs font-medium text-slate-900 focus:border-indigo-500 focus:bg-white focus:outline-none dark:border-slate-700 dark:bg-slate-800 dark:text-white">
                            <option value="">Semua Status Aktivitas</option>
                            @foreach ($statuses as $st)
                                <option value="{{ $st->value }}" @selected($filters['status'] === $st->value)>{{ $st->label() }}</option>
                            @endforeach
                        </select>
                    </div>

                    <div class="flex items-center gap-2">
                        <select id="jurusan_id" name="jurusan_id" onchange="this.form.submit()"
                                class="w-full rounded-xl border border-slate-300 bg-slate-50 px-3 py-2.5 text-xs font-medium text-slate-900 focus:border-indigo-500 focus:bg-white focus:outline-none dark:border-slate-700 dark:bg-slate-800 dark:text-white">
                            <option value="">Semua Jurusan</option>
                            @foreach ($jurusans as $j)
                                <option value="{{ $j->id }}" @selected((string) $filters['jurusan_id'] === (string) $j->id)>{{ $j->kode }} — {{ $j->nama }}</option>
                            @endforeach
                        </select>
                        @if ($filters['q'] !== '' || $filters['angkatan'] || $filters['status'] || $filters['jurusan_id'] || $filters['kota'] || $filters['mentor'])
                            <a href="{{ route('alumni.index') }}" title="Reset Filter" class="grid size-10 shrink-0 place-items-center rounded-xl border border-slate-300 text-slate-600 hover:bg-slate-100 dark:border-slate-700 dark:text-slate-300 dark:hover:bg-slate-800">
                                <i data-lucide="x" class="size-4"></i>
                            </a>
                        @endif
                    </div>
                </div>

                <div class="flex flex-wrap items-center justify-between gap-3 border-t border-slate-100 pt-3 dark:border-slate-800">
                    <label class="inline-flex items-center gap-2 text-xs font-bold text-slate-700 dark:text-slate-300 cursor-pointer">
                        <input type="checkbox" name="mentor" value="1" @checked($filters['mentor']) onchange="this.form.submit()"
                               class="size-4 rounded border-slate-300 text-emerald-600 focus:ring-emerald-500">
                        <span class="inline-flex items-center gap-1.5">
                            <i data-lucide="sparkles" class="size-3.5 text-emerald-600"></i>
                            <span>Hanya tampilkan Alumni Mentor (Siap Berbagi PKL &amp; Karier)</span>
                        </span>
                    </label>
                    <span class="text-xs text-slate-400">Menampilkan <strong class="text-slate-700 dark:text-slate-200">{{ $alumnis->total() }}</strong> alumni</span>
                </div>
            </form>
        </div>

        {{-- ALUMNI CARD GRID --}}
        <div>
            @if ($alumnis->isEmpty())
                <div class="rounded-3xl border border-slate-200 bg-white p-12 text-center dark:border-slate-800 dark:bg-slate-900">
                    <div class="mx-auto grid size-12 place-items-center rounded-2xl bg-slate-100 text-slate-500 dark:bg-slate-800">
                        <i data-lucide="user-x" class="size-6"></i>
                    </div>
                    <h3 class="mt-4 font-display text-base font-bold text-slate-900 dark:text-white">Tidak ada alumni yang sesuai filter</h3>
                    <p class="mt-1 text-xs text-slate-500">Coba ubah kata kunci pencarian atau reset filter untuk melihat daftar seluruh alumni.</p>
                    <a href="{{ route('alumni.index') }}" class="mt-4 inline-flex items-center gap-2 rounded-xl bg-slate-100 px-4 py-2 text-xs font-bold text-slate-700 hover:bg-slate-200 dark:bg-slate-800 dark:text-slate-300">
                        <i data-lucide="rotate-ccw" class="size-4"></i>
                        <span>Reset Semua Filter</span>
                    </a>
                </div>
            @else
                <div class="grid gap-6 sm:grid-cols-2 lg:grid-cols-3" data-stagger>
                    @foreach ($alumnis as $al)
                        @php
                            $statusEnum = $al->status_enum;
                            $badgeCls = $statusEnum?->badgeClass() ?? 'bg-slate-100 text-slate-700';
                            $statusLabel = $statusEnum?->shortLabel() ?? ucfirst((string) ($al->status ?? 'belum'));
                            $modalPayload = [
                                'nama' => $al->nama,
                                'initials' => $al->initials,
                                'angkatan' => $al->angkatan_lulus,
                                'jurusan' => $al->jurusan ? "{$al->jurusan->kode} — {$al->jurusan->nama}" : 'SMK Wikrama Bogor',
                                'status' => $statusEnum?->label() ?? $statusLabel,
                                'instansi' => $al->instansi ?? 'Belum terdata',
                                'posisi' => $al->posisi,
                                'kota' => $al->kota,
                                'is_mentor' => (bool) $al->is_mentor,
                                'topik_mentoring' => $al->topik_mentoring,
                                'testimoni' => $al->testimoni,
                                'kontak' => $al->kontak,
                                'wa_url' => $al->whatsapp_url,
                                'linkedin_url' => $al->normalized_linkedin_url,
                            ];
                        @endphp
                        <div class="group card-interactive flex flex-col justify-between rounded-3xl border border-slate-200 bg-white p-5 shadow-2xs dark:border-slate-800 dark:bg-slate-900">
                            <div>
                                <div class="flex items-start justify-between gap-3">
                                    <div class="flex items-center gap-3 min-w-0">
                                        <div class="grid size-12 shrink-0 place-items-center rounded-2xl bg-gradient-to-br from-[#4C5DF1] to-[#6E80FD] font-display font-extrabold text-sm text-white shadow-2xs">
                                            {{ $al->initials }}
                                        </div>
                                        <div class="min-w-0">
                                            <h3 class="font-display truncate font-extrabold text-slate-900 group-hover:text-[#4C5DF1] transition-colors dark:text-white">
                                                {{ $al->nama }}
                                            </h3>
                                            <p class="text-xs text-slate-500">Lulusan {{ $al->angkatan_lulus }}</p>
                                        </div>
                                    </div>

                                    @if ($al->is_mentor)
                                        <span class="shrink-0 inline-flex items-center gap-1 rounded-full bg-emerald-50 px-2.5 py-0.5 text-[10px] font-bold text-emerald-700 border border-emerald-200/70 dark:bg-emerald-950/60 dark:text-emerald-300 dark:border-emerald-900">
                                            <i data-lucide="sparkles" class="size-2.5"></i>
                                            <span>Mentor</span>
                                        </span>
                                    @endif
                                </div>

                                <div class="mt-3.5 flex flex-wrap items-center gap-1.5">
                                    <span class="inline-flex items-center gap-1 rounded-md px-2 py-0.5 text-[11px] font-bold {{ $badgeCls }}">
                                        <i data-lucide="{{ $statusEnum?->icon() ?? 'info' }}" class="size-3"></i>
                                        <span>{{ $statusLabel }}</span>
                                    </span>
                                    @if ($al->jurusan)
                                        <span class="rounded-md border border-slate-200 bg-slate-50 px-2 py-0.5 text-[11px] font-semibold text-slate-700 dark:border-slate-700 dark:bg-slate-800 dark:text-slate-300">
                                            {{ $al->jurusan->kode }}
                                        </span>
                                    @endif
                                    @if ($al->kota)
                                        <span class="inline-flex items-center gap-1 rounded-md bg-slate-100 px-2 py-0.5 text-[11px] font-medium text-slate-600 dark:bg-slate-800 dark:text-slate-300">
                                            <i data-lucide="map-pin" class="size-3 text-slate-400"></i>
                                            <span>{{ $al->kota }}</span>
                                        </span>
                                    @endif
                                </div>

                                <div class="mt-4 rounded-xl bg-slate-50 p-3 text-xs dark:bg-slate-800/60">
                                    <div class="flex items-start gap-2 text-slate-700 dark:text-slate-200">
                                        <i data-lucide="building-2" class="mt-0.5 size-4 shrink-0 text-slate-400"></i>
                                        <div>
                                            <strong class="block font-semibold">{{ $al->instansi ?? 'Belum terdata instansi' }}</strong>
                                            @if ($al->posisi)
                                                <span class="text-slate-500 dark:text-slate-400">{{ $al->posisi }}</span>
                                            @endif
                                        </div>
                                    </div>
                                </div>

                                @if ($al->is_mentor && $al->topik_mentoring)
                                    <p class="mt-2.5 text-[11px] font-medium text-emerald-700 dark:text-emerald-400 line-clamp-1">
                                        Topik Mentor: {{ $al->topik_mentoring }}
                                    </p>
                                @endif

                                @if ($al->testimoni)
                                    <p class="mt-3 text-xs italic text-slate-600 dark:text-slate-400 line-clamp-3">
                                        &ldquo;{{ $al->testimoni }}&rdquo;
                                    </p>
                                @endif
                            </div>

                            <div class="mt-4 border-t border-slate-100 pt-3 dark:border-slate-800 flex items-center justify-between gap-2">
                                <button type="button"
                                        @click="activeAlumni = {{ Js::from($modalPayload) }}"
                                        class="inline-flex items-center gap-1 text-[11px] font-bold text-[#4C5DF1] hover:underline dark:text-indigo-400">
                                    <span>Detail Profil</span>
                                    <i data-lucide="arrow-up-right" class="size-3"></i>
                                </button>

                                <div class="flex items-center gap-2">
                                    @if ($al->normalized_linkedin_url)
                                        <a href="{{ $al->normalized_linkedin_url }}" target="_blank" rel="noopener noreferrer"
                                           class="inline-flex items-center gap-1 text-[11px] font-bold text-blue-600 hover:underline dark:text-blue-400">
                                            <i data-lucide="briefcase" class="size-3"></i>
                                            <span>LinkedIn</span>
                                        </a>
                                    @endif
                                    @if ($al->whatsapp_url)
                                        <a href="{{ $al->whatsapp_url }}" target="_blank" rel="noopener noreferrer"
                                           class="inline-flex items-center gap-1 text-[11px] font-bold text-emerald-600 hover:underline dark:text-emerald-400">
                                            <i data-lucide="message-circle" class="size-3"></i>
                                            <span>Hubungi</span>
                                        </a>
                                    @endif
                                </div>
                            </div>
                        </div>
                    @endforeach
                </div>

                <div class="mt-8">
                    {{ $alumnis->links() }}
                </div>
            @endif
        </div>

        {{-- MODAL DETAIL PROFIL ALUMNI --}}
        <div x-show="activeAlumni" x-cloak
             class="fixed inset-0 z-50 flex items-center justify-center bg-black/70 p-4 backdrop-blur-sm"
             x-transition:enter="transition ease-out duration-200"
             x-transition:enter-start="opacity-0"
             x-transition:enter-end="opacity-100">
            <div @click.away="activeAlumni = null"
                 class="relative w-full max-w-lg rounded-3xl border border-slate-200 bg-white p-6 sm:p-8 shadow-2xl dark:border-slate-800 dark:bg-slate-900">
                <div class="flex items-start justify-between gap-4">
                    <div class="flex items-center gap-3.5">
                        <div class="grid size-14 shrink-0 place-items-center rounded-2xl bg-gradient-to-br from-[#4C5DF1] to-[#6E80FD] font-display text-lg font-extrabold text-white"
                             x-text="activeAlumni?.initials"></div>
                        <div>
                            <div class="flex flex-wrap items-center gap-2">
                                <h3 class="font-display text-lg font-extrabold text-slate-900 dark:text-white" x-text="activeAlumni?.nama"></h3>
                                <span x-show="activeAlumni?.is_mentor" class="rounded-full bg-emerald-50 px-2 py-0.5 text-[10px] font-bold text-emerald-700">Alumni Mentor</span>
                            </div>
                            <p class="text-xs text-slate-500">
                                Lulus <span x-text="activeAlumni?.angkatan"></span> · <span x-text="activeAlumni?.jurusan"></span>
                            </p>
                        </div>
                    </div>
                    <button type="button" @click="activeAlumni = null" class="grid size-8 place-items-center rounded-full bg-slate-100 text-slate-500 hover:bg-slate-200 dark:bg-slate-800">
                        <i data-lucide="x" class="size-4"></i>
                    </button>
                </div>

                <div class="mt-5 space-y-3 rounded-2xl bg-slate-50 p-4 text-xs dark:bg-slate-800/60">
                    <div class="flex justify-between gap-3">
                        <span class="text-slate-500">Status Karier</span>
                        <strong class="text-slate-900 dark:text-white" x-text="activeAlumni?.status"></strong>
                    </div>
                    <div class="flex justify-between gap-3">
                        <span class="text-slate-500">Instansi / Kampus</span>
                        <strong class="text-right text-slate-900 dark:text-white" x-text="activeAlumni?.instansi"></strong>
                    </div>
                    <div class="flex justify-between gap-3" x-show="activeAlumni?.posisi">
                        <span class="text-slate-500">Posisi / Prodi</span>
                        <strong class="text-right text-slate-900 dark:text-white" x-text="activeAlumni?.posisi"></strong>
                    </div>
                    <div class="flex justify-between gap-3" x-show="activeAlumni?.kota">
                        <span class="text-slate-500">Domisili</span>
                        <strong class="text-right text-slate-900 dark:text-white" x-text="activeAlumni?.kota"></strong>
                    </div>
                </div>

                <div x-show="activeAlumni?.is_mentor && activeAlumni?.topik_mentoring" class="mt-4 rounded-2xl border border-emerald-200 bg-emerald-50/70 p-3.5 text-xs dark:border-emerald-900 dark:bg-emerald-950/30">
                    <span class="block font-bold text-emerald-800 dark:text-emerald-300">Topik Mentorship Adik Kelas:</span>
                    <p class="mt-1 text-emerald-700 dark:text-emerald-200" x-text="activeAlumni?.topik_mentoring"></p>
                </div>

                <div x-show="activeAlumni?.testimoni" class="mt-4">
                    <span class="text-[11px] font-bold uppercase tracking-wider text-slate-400">Testimoni &amp; Pesan</span>
                    <p class="mt-1 text-xs sm:text-sm italic leading-relaxed text-slate-600 dark:text-slate-300" x-text="'“' + (activeAlumni?.testimoni || '') + '”'"></p>
                </div>

                <div class="mt-6 flex flex-wrap items-center justify-end gap-2 border-t border-slate-100 pt-4 dark:border-slate-800">
                    <a x-show="activeAlumni?.linkedin_url" :href="activeAlumni?.linkedin_url" target="_blank" rel="noopener noreferrer"
                       class="inline-flex items-center gap-1.5 rounded-xl border border-blue-200 bg-blue-50 px-3.5 py-2 text-xs font-bold text-blue-700 hover:bg-blue-100">
                        <i data-lucide="briefcase" class="size-3.5"></i> LinkedIn
                    </a>
                    <a x-show="activeAlumni?.wa_url" :href="activeAlumni?.wa_url" target="_blank" rel="noopener noreferrer"
                       class="inline-flex items-center gap-1.5 rounded-xl bg-emerald-600 px-4 py-2 text-xs font-bold text-white hover:bg-emerald-700">
                        <i data-lucide="message-circle" class="size-3.5"></i> Hubungi via WhatsApp
                    </a>
                </div>
            </div>
        </div>

        {{-- BKK KEMITRAAN BANNER --}}
        <div class="rounded-3xl hire-banner-gradient p-8 text-white shadow-lg shadow-indigo-500/20 sm:flex sm:items-center sm:justify-between">
            <div class="max-w-2xl">
                <span class="rounded-full bg-white/20 px-3 py-1 text-xs font-bold uppercase tracking-wider text-white backdrop-blur-xs">Bursa Kerja Khusus (BKK) Wikrama</span>
                <h3 class="mt-3 font-display text-2xl font-black">Tertarik Bermitra atau Merekrut Alumni Sukasari 1?</h3>
                <p class="mt-2 text-xs sm:text-sm text-indigo-100">
                    Hubungi tim BKK SMK Wikrama Bogor untuk kerja sama perekrutan tenaga kerja lulusan kompeten di bidang IT, Desain Komunikasi Visual, Bisnis Daring, Kuliner, dan Perhotelan.
                </p>
            </div>
            <div class="mt-6 sm:mt-0 sm:shrink-0">
                <a href="{{ $bkkUrl }}"
                   target="_blank" rel="noopener noreferrer"
                   class="inline-flex items-center gap-2 rounded-2xl bg-white px-5 py-3 text-xs font-black text-[#4C5DF1] shadow-md transition hover:bg-indigo-50">
                    <i data-lucide="message-circle" class="size-4"></i>
                    <span>Hubungi BKK Sekarang</span>
                </a>
            </div>
        </div>
    </div>

    @if ($stats['total'] > 0)
        @push('scripts')
            <script>
                document.addEventListener('DOMContentLoaded', () => {
                    const canvas = document.getElementById('alumniStatusChart');
                    if (!canvas || !window.Chart) return;
                    const dark = document.documentElement.classList.contains('dark');

                    new window.Chart(canvas, {
                        type: 'doughnut',
                        data: {
                            labels: @json($chartStatus['labels']),
                            datasets: [{
                                data: @json($chartStatus['counts']),
                                backgroundColor: ['#10b981', '#3b82f6', '#f59e0b', '#94a3b8'],
                                borderWidth: 2,
                                borderColor: dark ? '#0f172a' : '#ffffff',
                                hoverOffset: 6,
                            }]
                        },
                        options: {
                            responsive: true,
                            maintainAspectRatio: false,
                            cutout: '66%',
                            plugins: {
                                legend: {
                                    position: 'bottom',
                                    labels: {
                                        boxWidth: 10,
                                        usePointStyle: true,
                                        color: dark ? '#cbd5e1' : '#475569',
                                        font: { size: 11 }
                                    }
                                }
                            }
                        }
                    });
                });
            </script>
        @endpush
    @endif
</x-layouts.public>
