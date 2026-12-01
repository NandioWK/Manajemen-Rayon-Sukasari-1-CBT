<x-layouts.public :title="$siswa->name . ' · Talenta'" :rayon="$rayon" :bkkUrl="$bkkUrl">
    @php
        $githubUrl = $talenta->github
            ? (str_starts_with($talenta->github, 'http') ? $talenta->github : 'https://github.com/' . ltrim($talenta->github, '@/'))
            : null;
        $linkedinUrl = $talenta->linkedin
            ? (str_starts_with($talenta->linkedin, 'http') ? $talenta->linkedin : 'https://linkedin.com/in/' . ltrim($talenta->linkedin, '@/'))
            : null;
        $portfolioUrl = $talenta->portofolio_url
            ? (str_starts_with($talenta->portofolio_url, 'http') ? $talenta->portofolio_url : 'https://' . $talenta->portofolio_url)
            : null;
    @endphp

    {{-- Header Profile --}}
    <section class="border-b border-slate-200/80 bg-white py-10 sm:py-14 dark:border-slate-800 dark:bg-slate-900">
        <div class="mx-auto max-w-5xl px-4 sm:px-6 lg:px-8">
            <a href="{{ route('public.talenta.index') }}" class="inline-flex items-center gap-1.5 text-xs font-bold text-slate-500 hover:text-[#4C5DF1] transition">
                <i data-lucide="arrow-left" class="size-3.5"></i>
                <span>Kembali ke Direktori Talenta</span>
            </a>

            <div class="mt-6 flex flex-col gap-6 sm:flex-row sm:items-center sm:justify-between">
                <div class="flex items-center gap-5">
                    @if ($siswa->photo_url)
                        <img src="{{ $siswa->photo_url }}" alt="{{ $siswa->name }}" class="size-20 sm:size-24 shrink-0 rounded-3xl object-cover ring-2 ring-indigo-500/20">
                    @else
                        <div class="grid size-20 sm:size-24 shrink-0 place-items-center rounded-3xl bg-gradient-to-br from-[#4C5DF1] to-[#6E80FD] font-display text-2xl sm:text-3xl font-extrabold text-white shadow-lg shadow-indigo-500/20">
                            {{ $siswa->initials }}
                        </div>
                    @endif

                    <div>
                        <div class="flex flex-wrap items-center gap-2">
                            @if ($talenta->is_featured)
                                <span class="rounded-full bg-amber-100 px-2.5 py-0.5 text-[10px] font-bold text-amber-800 dark:bg-amber-950 dark:text-amber-300">
                                    ★ Talenta Unggulan
                                </span>
                            @endif
                            <span class="rounded-full bg-indigo-50 px-2.5 py-0.5 text-[10px] font-bold text-[#4C5DF1] dark:bg-indigo-950 dark:text-indigo-300">
                                {{ $siswa->rombel?->nama ?? 'Rayon Sukasari 1' }}
                            </span>
                            @if ($siswa->rombel?->jurusan)
                                <span class="text-xs text-slate-400">{{ $siswa->rombel->jurusan->nama }}</span>
                            @endif
                        </div>

                        <h1 class="font-display mt-2 text-2xl sm:text-3xl font-extrabold text-slate-900 dark:text-white">
                            {{ $siswa->name }}
                        </h1>
                        <p class="mt-1 text-sm font-semibold text-[#4C5DF1] dark:text-indigo-400">
                            {{ $talenta->headline ?: 'Talenta Sukasari 1' }}
                        </p>
                    </div>
                </div>

                {{-- Social & External Links --}}
                <div class="flex flex-wrap gap-2.5">
                    @if ($portfolioUrl)
                        <a href="{{ $portfolioUrl }}" target="_blank" rel="noopener noreferrer"
                           class="inline-flex items-center gap-1.5 rounded-xl bg-[#4C5DF1] px-4 py-2 text-xs font-bold text-white shadow-2xs transition hover:bg-indigo-600">
                            <i data-lucide="globe" class="size-3.5"></i>
                            <span>Portofolio</span>
                        </a>
                    @endif
                    @if ($githubUrl)
                        <a href="{{ $githubUrl }}" target="_blank" rel="noopener noreferrer"
                           class="inline-flex items-center gap-1.5 rounded-xl border border-slate-300 bg-white px-4 py-2 text-xs font-bold text-slate-700 transition hover:bg-slate-50 dark:border-slate-700 dark:bg-slate-800 dark:text-slate-200">
                            <i data-lucide="folder-git-2" class="size-3.5"></i>
                            <span>GitHub</span>
                        </a>
                    @endif
                    @if ($linkedinUrl)
                        <a href="{{ $linkedinUrl }}" target="_blank" rel="noopener noreferrer"
                           class="inline-flex items-center gap-1.5 rounded-xl border border-slate-300 bg-white px-4 py-2 text-xs font-bold text-slate-700 transition hover:bg-slate-50 dark:border-slate-700 dark:bg-slate-800 dark:text-slate-200">
                            <i data-lucide="briefcase" class="size-3.5"></i>
                            <span>LinkedIn</span>
                        </a>
                    @endif
                </div>
            </div>
        </div>
    </section>

    {{-- Detail Body --}}
    <section class="py-10">
        <div class="mx-auto max-w-5xl px-4 sm:px-6 lg:px-8 space-y-8">
            {{-- Kesiapan Kerja / Peluang Banner --}}
            @if ($talenta->status_ketersediaan || !empty($talenta->peluang_dicari))
                <div class="rounded-3xl border border-slate-200 bg-white p-6 shadow-2xs dark:border-slate-800 dark:bg-slate-900">
                    <div class="flex flex-col gap-4 sm:flex-row sm:items-center sm:justify-between">
                        <div class="flex items-center gap-3">
                            <div class="grid size-10 shrink-0 place-items-center rounded-2xl bg-emerald-50 text-emerald-600 dark:bg-emerald-950/60 dark:text-emerald-400">
                                <i data-lucide="briefcase" class="size-5"></i>
                            </div>
                            <div>
                                <span class="text-[11px] font-bold uppercase tracking-wider text-slate-400">Status Kesiapan &amp; Kemitraan</span>
                                <h2 class="font-display text-base font-extrabold text-slate-900 dark:text-white">
                                    {{ $talenta->statusKetersediaanLabel() }}
                                </h2>
                            </div>
                        </div>

                        @if (!empty($talenta->peluang_dicari))
                            <div class="flex flex-wrap items-center gap-1.5">
                                <span class="text-xs text-slate-500 mr-1">Terbuka untuk:</span>
                                @foreach ($talenta->peluang_dicari as $peluang)
                                    <span class="inline-flex items-center gap-1 rounded-xl bg-indigo-50 px-3 py-1 text-xs font-bold text-[#4C5DF1] border border-indigo-200/60 dark:bg-indigo-950/60 dark:text-indigo-300 dark:border-indigo-900/60">
                                        <i data-lucide="check" class="size-3 text-[#4C5DF1]"></i>
                                        <span>{{ $peluang }}</span>
                                    </span>
                                @endforeach
                            </div>
                        @endif
                    </div>
                </div>
            @endif

            <div class="grid gap-6 md:grid-cols-3">
                {{-- Bio & Minat --}}
                <div class="md:col-span-2 rounded-3xl border border-slate-200 bg-white p-6 sm:p-8 shadow-2xs dark:border-slate-800 dark:bg-slate-900 space-y-5">
                    <div>
                        <h2 class="font-display text-sm font-extrabold uppercase tracking-wider text-slate-400">Tentang</h2>
                        <p class="mt-2 whitespace-pre-line text-sm leading-relaxed text-slate-600 dark:text-slate-300">
                            {{ $talenta->bio ?: 'Siswa aktif Rayon Sukasari 1 SMK Wikrama Bogor yang mengembangkan keahlian kejuruan secara mandiri.' }}
                        </p>
                    </div>

                    @if ($talenta->minat)
                        <div class="border-t border-slate-100 pt-4 dark:border-slate-800">
                            <span class="text-xs font-bold text-slate-400">Bidang Minat:</span>
                            <p class="mt-1 text-sm font-semibold text-slate-800 dark:text-slate-200">{{ $talenta->minat }}</p>
                        </div>
                    @endif
                </div>

                {{-- Skills & BKK CTA --}}
                <div class="space-y-5">
                    <div class="rounded-3xl border border-slate-200 bg-white p-6 shadow-2xs dark:border-slate-800 dark:bg-slate-900">
                        <h2 class="font-display text-sm font-extrabold text-slate-900 dark:text-white mb-3">Keahlian Utama</h2>
                        @if (empty($talenta->keahlian))
                            <p class="text-xs text-slate-400">Belum ada skill yang dicantumkan.</p>
                        @else
                            <div class="flex flex-wrap gap-2">
                                @foreach ($talenta->keahlian as $skill)
                                    <span class="rounded-xl border border-indigo-200/60 bg-indigo-50 px-3 py-1 text-xs font-bold text-[#4C5DF1] dark:border-indigo-900/60 dark:bg-indigo-950/60 dark:text-indigo-300">
                                        {{ $skill }}
                                    </span>
                                @endforeach
                            </div>
                        @endif
                    </div>

                    <div class="rounded-3xl hire-banner-gradient p-6 text-white shadow-lg shadow-indigo-500/20">
                        <span class="text-[10px] font-bold uppercase tracking-wider text-indigo-100">Kemitraan BKK</span>
                        <h3 class="font-display mt-1 text-base font-bold text-white">Rekrut / Ajak Magang PKL</h3>
                        <p class="mt-1.5 text-xs text-indigo-100">Tertarik dengan portofolio {{ $siswa->name }}? Hubungi BKK SMK Wikrama.</p>
                        <a href="{{ $bkkUrl }}" target="_blank" rel="noopener noreferrer"
                           class="mt-4 inline-flex w-full items-center justify-center gap-2 rounded-xl bg-white px-4 py-2.5 text-xs font-black text-[#4C5DF1] transition hover:bg-indigo-50 shadow-md">
                            <i data-lucide="message-circle" class="size-4"></i>
                            <span>Hubungi BKK</span>
                        </a>
                    </div>
                </div>
            </div>

            {{-- Karya Portofolio --}}
            <div class="rounded-3xl border border-slate-200 bg-white p-6 sm:p-8 shadow-2xs dark:border-slate-800 dark:bg-slate-900">
                <div class="flex items-center justify-between mb-6">
                    <div>
                        <h2 class="font-display text-lg font-extrabold text-slate-900 dark:text-white">Karya &amp; Proyek Portofolio</h2>
                        <p class="text-xs text-slate-500">{{ $talenta->karyas->count() }} karya terpublikasi</p>
                    </div>
                </div>

                @if ($talenta->karyas->isEmpty())
                    <p class="py-8 text-center text-xs text-slate-400">Belum ada karya portofolio yang diunggah.</p>
                @else
                    <div class="grid gap-5 sm:grid-cols-2 lg:grid-cols-3">
                        @foreach ($talenta->karyas as $karya)
                            @php
                                $karyaImg = $karya->gambar ? Storage::disk('public')->url($karya->gambar) : null;
                                $karyaLink = $karya->link ? (str_starts_with($karya->link, 'http') ? $karya->link : 'https://' . $karya->link) : null;
                            @endphp
                            <div class="flex flex-col justify-between overflow-hidden rounded-2xl border border-slate-200 bg-slate-50/50 dark:border-slate-800 dark:bg-slate-950/60">
                                <div>
                                    @if ($karyaImg)
                                        <div class="aspect-video overflow-hidden bg-slate-100 dark:bg-slate-800">
                                            <img src="{{ $karyaImg }}" alt="{{ $karya->judul }}" class="h-full w-full object-cover">
                                        </div>
                                    @else
                                        <div class="flex aspect-video items-center justify-center bg-gradient-to-br from-indigo-500/10 to-slate-100 dark:from-indigo-950/50 dark:to-slate-900">
                                            <i data-lucide="folder-git-2" class="size-8 text-[#4C5DF1]/60"></i>
                                        </div>
                                    @endif

                                    <div class="p-5">
                                        <h3 class="font-display text-sm font-bold text-slate-900 dark:text-white">{{ $karya->judul }}</h3>
                                        @if ($karya->deskripsi)
                                            <p class="mt-1.5 text-xs leading-relaxed text-slate-600 dark:text-slate-400">{{ $karya->deskripsi }}</p>
                                        @endif
                                    </div>
                                </div>

                                @if ($karyaLink)
                                    <div class="border-t border-slate-200/60 px-5 py-3 dark:border-slate-800">
                                        <a href="{{ $karyaLink }}" target="_blank" rel="noopener noreferrer"
                                           class="inline-flex items-center gap-1.5 text-xs font-bold text-[#4C5DF1] hover:underline dark:text-indigo-400">
                                            <span>Lihat Proyek</span>
                                            <i data-lucide="external-link" class="size-3.5"></i>
                                        </a>
                                    </div>
                                @endif
                            </div>
                        @endforeach
                    </div>
                @endif
            </div>

            {{-- Sertifikasi & Lisensi Keahlian Terverifikasi --}}
            @if ($siswa->sertifikats->isNotEmpty())
                <div class="rounded-3xl border border-slate-200 bg-white p-6 sm:p-8 shadow-2xs dark:border-slate-800 dark:bg-slate-900">
                    <div class="flex items-center justify-between mb-6">
                        <div>
                            <h2 class="font-display text-lg font-extrabold text-slate-900 dark:text-white flex items-center gap-2">
                                <i data-lucide="award" class="size-5 text-blue-600"></i>
                                <span>Sertifikasi &amp; Lisensi Keahlian Terverifikasi</span>
                            </h2>
                            <p class="text-xs text-slate-500">{{ $siswa->sertifikats->count() }} sertifikasi telah diverifikasi secara resmi oleh pembimbing rayon</p>
                        </div>
                    </div>

                    <div class="grid gap-4 sm:grid-cols-2">
                        @foreach ($siswa->sertifikats as $sertifikat)
                            <div class="flex flex-col justify-between rounded-2xl border border-slate-200 bg-slate-50/50 p-5 dark:border-slate-800 dark:bg-slate-950/60">
                                <div>
                                    <div class="flex items-center justify-between gap-2 mb-2">
                                        <span class="rounded-md px-2.5 py-0.5 text-[10px] font-bold {{ $sertifikat->badgeClass() }}">
                                            {{ $sertifikat->jenisLabel() }}
                                        </span>
                                        <span class="inline-flex items-center gap-1 text-[10px] font-bold text-emerald-600 dark:text-emerald-400">
                                            <i data-lucide="shield-check" class="size-3"></i>
                                            <span>Terverifikasi</span>
                                        </span>
                                    </div>

                                    <h3 class="font-display text-sm font-bold text-slate-900 dark:text-white">
                                        {{ $sertifikat->nama }}
                                    </h3>
                                    <p class="mt-1 text-xs font-semibold text-slate-600 dark:text-slate-300">
                                        {{ $sertifikat->penerbit }}
                                    </p>

                                    @if ($sertifikat->nomor_sertifikat)
                                        <p class="mt-1.5 font-mono text-[11px] text-slate-400">
                                            No: {{ $sertifikat->nomor_sertifikat }}
                                        </p>
                                    @endif
                                </div>

                                <div class="mt-4 flex items-center justify-between border-t border-slate-200/60 pt-3 text-[11px] text-slate-500 dark:border-slate-800">
                                    <span>
                                        Terbit: {{ $sertifikat->tanggal_terbit?->translatedFormat('M Y') ?? '-' }}
                                    </span>
                                    @if ($sertifikat->file_download_url)
                                        <a href="{{ $sertifikat->file_download_url }}" target="_blank" rel="noopener noreferrer"
                                           class="inline-flex items-center gap-1 font-bold text-[#4C5DF1] hover:underline dark:text-indigo-400">
                                            <span>Lihat Dokumen</span>
                                            <i data-lucide="external-link" class="size-3"></i>
                                        </a>
                                    @endif
                                </div>
                            </div>
                        @endforeach
                    </div>
                </div>
            @endif

            {{-- Prestasi Siswa (jika ada) --}}
            @if ($siswa->prestasis->isNotEmpty())
                <div class="rounded-3xl border border-slate-200 bg-white p-6 sm:p-8 shadow-2xs dark:border-slate-800 dark:bg-slate-900">
                    <h2 class="font-display text-lg font-extrabold text-slate-900 dark:text-white mb-4">Prestasi Terverifikasi</h2>
                    <div class="grid gap-4 sm:grid-cols-2">
                        @foreach ($siswa->prestasis as $p)
                            <div class="flex items-start gap-3 rounded-2xl border border-slate-100 bg-slate-50/70 p-4 dark:border-slate-800 dark:bg-slate-950/60">
                                <span class="grid size-9 shrink-0 place-items-center rounded-xl bg-amber-100 text-amber-700 dark:bg-amber-950 dark:text-amber-300">
                                    <i data-lucide="trophy" class="size-4"></i>
                                </span>
                                <div>
                                    <h3 class="font-display text-xs font-bold text-slate-900 dark:text-white">{{ $p->judul }}</h3>
                                    <p class="mt-0.5 text-[11px] text-slate-500">
                                        {{ $p->peringkat }} · Tingkat {{ ucfirst($p->tingkat) }} · {{ $p->tanggal?->format('Y') }}
                                    </p>
                                </div>
                            </div>
                        @endforeach
                    </div>
                </div>
            @endif
        </div>
    </section>
</x-layouts.public>

