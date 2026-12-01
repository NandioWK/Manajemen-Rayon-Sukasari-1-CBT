<x-layouts.public title="Struktur Pengurus" :rayon="$rayon" :bkkUrl="$bkkUrl">
    <x-public-hero
        badge="Struktur Organisasi Rayon"
        icon="users-round"
        title="Pembimbing & Pengurus Rayon Sukasari 1"
        description="Sinergi Guru Pembimbing dan Pengurus Siswa yang menggerakkan budaya 5R, kedisiplinan, serta solidaritas seluruh anggota rayon.">
        <x-slot:actions>
            @if ($periodes->count() > 1)
                <form method="GET" action="{{ route('public.struktur') }}" class="flex items-center gap-2 rounded-2xl border border-slate-200/80 bg-white px-3.5 py-2 shadow-2xs dark:border-slate-800 dark:bg-slate-950">
                    <label for="periode" class="text-xs font-bold text-slate-500">Periode:</label>
                    <select id="periode" name="periode" onchange="this.form.submit()"
                            class="bg-transparent text-xs font-bold text-slate-800 focus:outline-none dark:text-white">
                        @foreach ($periodes as $p)
                            <option value="{{ $p }}" @selected($selectedPeriode === $p)>{{ $p }}</option>
                        @endforeach
                    </select>
                </form>
            @else
                <div class="rounded-2xl border border-slate-200/90 bg-white px-4 py-2.5 text-xs font-bold text-slate-700 shadow-2xs dark:border-slate-800 dark:bg-slate-950 dark:text-slate-300">
                    Periode Kepengurusan <span class="text-[#4C5DF1] dark:text-indigo-400">{{ $selectedPeriode }}</span>
                </div>
            @endif
        </x-slot:actions>
    </x-public-hero>

    {{-- Main Content + Sidebar --}}
    <section class="py-12">
        <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
            <div class="grid gap-8 lg:grid-cols-12">
                <div class="lg:col-span-8 space-y-10">
                    {{-- Guru Pembimbing Showcase --}}
                    <div class="reveal-on-scroll">
                        <h2 class="font-display text-lg font-extrabold text-slate-900 dark:text-white mb-4">
                            Guru Pembimbing Rayon
                        </h2>
                        <div class="card-interactive relative overflow-hidden rounded-[28px] border border-slate-200/90 bg-white p-6 sm:p-8 shadow-2xs dark:border-slate-800 dark:bg-slate-900">
                            <div class="pointer-events-none absolute -right-12 -top-12 size-44 rounded-full bg-indigo-500/8"></div>
                            <div class="relative flex flex-col gap-5 sm:flex-row sm:items-center">
                                @if ($guru?->photo_url)
                                    <img src="{{ $guru->photo_url }}" alt="{{ $guru->name }}" class="size-20 shrink-0 rounded-2xl object-cover ring-2 ring-indigo-500/20">
                                @else
                                    <div class="grid size-20 shrink-0 place-items-center rounded-2xl bg-gradient-to-br from-[#4C5DF1] to-[#6E80FD] font-display text-2xl font-extrabold text-white shadow-md shadow-indigo-500/20">
                                        {{ $guru?->initials ?? 'DS' }}
                                    </div>
                                @endif
                                <div class="min-w-0 flex-1">
                                    <div class="flex flex-wrap items-center gap-2">
                                        <span class="inline-flex items-center gap-1.5 rounded-full bg-indigo-50 px-2.5 py-0.5 text-[11px] font-bold text-[#4C5DF1] dark:bg-indigo-950 dark:text-indigo-300">
                                            <span class="size-1.5 rounded-full bg-[#4C5DF1] animate-pulse"></span>
                                            Pembimbing Utama
                                        </span>
                                        <span class="text-xs text-slate-400">Rayon Sukasari 1</span>
                                    </div>
                                    <h3 class="font-display mt-2 text-xl font-extrabold text-slate-900 dark:text-white">
                                        {{ $guru?->name ?? 'Didik Suryabuana, S.Kh, M.Kom' }}
                                    </h3>
                                    <p class="mt-2 text-xs leading-relaxed text-slate-600 dark:text-slate-300">
                                        Membimbing karakter, memantau budaya kerja 5R dan kedisiplinan harian, mendampingi konseling akademik/non-akademik, serta membangun komunikasi aktif bersama orang tua dan mitra industri.
                                    </p>
                                </div>
                            </div>
                        </div>
                    </div>

                    {{-- Pengurus Inti Grid --}}
                    <div>
                        <div class="flex items-center justify-between mb-4 reveal-on-scroll">
                            <h2 class="font-display text-lg font-extrabold text-slate-900 dark:text-white">
                                Pengurus Inti Siswa ({{ $selectedPeriode }})
                            </h2>
                            <span class="rounded-full bg-slate-100 px-3 py-1 text-xs font-bold text-slate-500 dark:bg-slate-800 dark:text-slate-300">{{ $pengurus->count() }} Anggota Pengurus</span>
                        </div>

                        @if ($pengurus->isEmpty())
                            <div class="rounded-3xl border border-slate-200 bg-white p-10 text-center text-sm text-slate-400 dark:border-slate-800 dark:bg-slate-900">
                                Belum ada data struktur pengurus untuk periode ini.
                            </div>
                        @else
                            <div class="grid gap-5 sm:grid-cols-2" data-stagger>
                                @foreach ($pengurus as $item)
                                    @php
                                        $jabatanKey = $item->jabatan?->value ?? (string) $item->jabatan;
                                        $jabatanLabel = $item->jabatan?->label() ?? ucfirst($jabatanKey);
                                        $tugas = $tugasPerJabatan[$jabatanKey] ?? 'Mendukung koordinasi kegiatan dan kedisiplinan rayon.';
                                    @endphp
                                    <div class="group card-interactive flex flex-col justify-between rounded-[26px] border border-slate-200/90 bg-white p-6 shadow-2xs dark:border-slate-800 dark:bg-slate-900">
                                        <div>
                                            <div class="flex items-start justify-between gap-3">
                                                <div class="flex items-center gap-3.5 min-w-0">
                                                    @if ($item->user?->photo_url)
                                                        <img src="{{ $item->user->photo_url }}" alt="{{ $item->user->name }}" class="size-12 shrink-0 rounded-2xl object-cover transition-transform duration-300 group-hover:scale-105">
                                                    @else
                                                        <div class="grid size-12 shrink-0 place-items-center rounded-2xl bg-indigo-50 font-display text-sm font-extrabold text-[#4C5DF1] transition-all duration-300 group-hover:bg-[#4C5DF1] group-hover:text-white dark:bg-indigo-950 dark:text-indigo-300">
                                                            {{ $item->user?->initials ?? strtoupper(substr($item->user?->name ?? '?', 0, 2)) }}
                                                        </div>
                                                    @endif
                                                    <div class="min-w-0">
                                                        <span class="inline-flex rounded-full bg-indigo-50 px-2.5 py-0.5 text-[10px] font-bold uppercase tracking-wider text-[#4C5DF1] dark:bg-indigo-950 dark:text-indigo-300">
                                                            {{ $jabatanLabel }}
                                                        </span>
                                                        <h3 class="font-display mt-1 truncate text-base font-bold text-slate-900 transition-colors group-hover:text-[#4C5DF1] dark:text-white">
                                                            {{ $item->user?->name ?? '—' }}
                                                        </h3>
                                                    </div>
                                                </div>
                                            </div>
                                            <p class="mt-4 text-xs leading-relaxed text-slate-600 dark:text-slate-400">
                                                {{ $tugas }}
                                            </p>
                                        </div>

                                        <div class="mt-5 flex items-center justify-between border-t border-slate-100 pt-3.5 text-[11px] text-slate-500 dark:border-slate-800">
                                            <span class="font-semibold text-slate-700 dark:text-slate-300">{{ $item->user?->rombel?->nama ?? 'Anggota Rayon' }}</span>
                                            <span class="font-bold text-[#4C5DF1]">{{ $item->user?->rombel?->jurusan?->kode ?? 'Wikrama' }}</span>
                                        </div>
                                    </div>
                                @endforeach
                            </div>
                        @endif
                    </div>

                    {{-- 4 Pilar Keyakinan --}}
                    <div class="reveal-on-scroll rounded-[28px] border border-slate-200/90 bg-white p-6 sm:p-8 dark:border-slate-800 dark:bg-slate-900">
                        <h2 class="font-display text-lg font-extrabold text-slate-900 dark:text-white mb-4">
                            4 Pilar Keyakinan Bersama
                        </h2>
                        <div class="grid gap-4 sm:grid-cols-2" data-stagger>
                            @foreach ($keyakinan as $pilar)
                                <div class="group rounded-2xl border border-slate-100 bg-[#F8FAFE] p-4 transition-all duration-200 hover:-translate-y-0.5 hover:border-indigo-300 dark:border-slate-800 dark:bg-slate-950/60">
                                    <div class="flex items-center gap-2 mb-1.5">
                                        <span class="font-mono text-[11px] font-bold text-[#4C5DF1] dark:text-indigo-400">{{ $pilar['no'] }}</span>
                                        <h3 class="font-display text-sm font-bold text-slate-900 dark:text-white">{{ $pilar['judul'] }}</h3>
                                    </div>
                                    <p class="text-xs leading-relaxed text-slate-600 dark:text-slate-400">{{ $pilar['isi'] }}</p>
                                </div>
                            @endforeach
                        </div>
                    </div>
                </div>

                {{-- Sidebar --}}
                <div class="lg:col-span-4">
                    @include('public.partials._sidebar', ['jurusanDistribution' => $jurusanDistribution, 'bkkUrl' => $bkkUrl])
                </div>
            </div>
        </div>
    </section>
</x-layouts.public>
