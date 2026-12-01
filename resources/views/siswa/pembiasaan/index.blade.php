<x-layouts.app title="Jurnal Pembiasaan Karakter & Ibadah Harian" :breadcrumbs="['Kegiatan Harian' => null, 'Amaliah & Karakter']">
    <x-slot:header>
        <div>
            <span class="inline-flex items-center gap-1.5 rounded-full bg-teal-50 px-2.5 py-0.5 text-xs font-bold text-teal-700 dark:bg-teal-950/60 dark:text-teal-300">
                <i data-lucide="sparkles" class="size-3.5"></i>
                <span>Ilmu yang Amaliah · Amal yang Ilmiah · Akhlaqul Karimah</span>
            </span>
            <h1 class="font-display mt-2 text-2xl font-extrabold text-brand dark:text-white">Jurnal Pembiasaan Karakter &amp; Ibadah</h1>
            <p class="text-sm text-slate-500">Catat konsistensi ibadah harian, literasi/tadarus, dan kebiasaan olahraga sehat sesuai 4 Keyakinan Rayon Sukasari 1.</p>
        </div>
    </x-slot:header>

    {{-- Pemilih Tanggal & Rata-rata Skor --}}
    <div class="grid gap-6 lg:grid-cols-3 mb-6">
        <x-card class="lg:col-span-2">
            <form method="GET" action="{{ route('siswa.pembiasaan.index') }}" class="flex flex-col sm:flex-row sm:items-center justify-between gap-4">
                <div>
                    <span class="text-xs font-bold text-slate-400 uppercase tracking-wider">Tanggal Jurnal</span>
                    <h3 class="font-display text-base font-extrabold text-slate-900 dark:text-white">
                        {{ $selectedDate->translatedFormat('l, d F Y') }}
                    </h3>
                </div>

                <div class="flex items-center gap-2">
                    <input type="date" name="tanggal" value="{{ $selectedDate->toDateString() }}" max="{{ date('Y-m-d') }}"
                           class="rounded-xl border border-slate-300 bg-slate-50 px-3 py-1.5 text-xs font-semibold text-slate-800 focus:border-teal-500 focus:bg-white focus:outline-none dark:border-slate-700 dark:bg-slate-800 dark:text-white">
                    <x-button type="submit" size="sm" variant="outline">Pilih Tanggal</x-button>
                </div>
            </form>
        </x-card>

        <div class="rounded-3xl bg-gradient-to-br from-teal-600 to-brand p-6 text-white shadow-md flex items-center justify-between">
            <div>
                <span class="text-xs font-bold text-teal-200 uppercase tracking-wider">Rata-Rata Kepatuhan</span>
                <h4 class="font-display text-3xl font-extrabold mt-1">{{ $rataSkor }}%</h4>
                <p class="text-[11px] text-teal-100 mt-0.5">14 hari sekolah terakhir</p>
            </div>
            <div class="grid size-14 place-items-center rounded-2xl bg-white/10 backdrop-blur-md">
                <i data-lucide="award" class="size-7 text-accent"></i>
            </div>
        </div>
    </div>

    <div class="grid gap-6 lg:grid-cols-3">
        {{-- Form Checklist Pembiasaan --}}
        <div class="lg:col-span-2">
            <x-card>
                <div class="flex items-center justify-between mb-6 pb-4 border-b border-slate-100 dark:border-slate-800">
                    <div>
                        <h3 class="font-bold text-slate-900 dark:text-white">Formulir Pembiasaan Harian</h3>
                        <p class="text-xs text-slate-500">Centang pembiasaan yang telah Anda laksanakan pada tanggal ini.</p>
                    </div>
                    <span class="rounded-full px-3 py-1 text-xs font-bold border {{ $pembiasaan->skorBadgeClass() }}">
                        Skor Saat Ini: {{ $pembiasaan->skor_kepatuhan }}%
                    </span>
                </div>

                <form method="POST" action="{{ route('siswa.pembiasaan.store') }}" class="space-y-6">
                    @csrf
                    <input type="hidden" name="tanggal" value="{{ $selectedDate->toDateString() }}">

                    {{-- 1. Sholat Fardhu 5 Waktu --}}
                    <div>
                        <label class="block text-xs font-bold uppercase tracking-wider text-slate-500 dark:text-slate-400 mb-3">
                            1. Sholat Fardhu 5 Waktu (10 Poin / Waktu · Maks. 50 Poin)
                        </label>
                        @php
                            $fardhuList = ['subuh' => 'Subuh', 'dzuhur' => 'Dzuhur', 'ashar' => 'Ashar', 'maghrib' => 'Maghrib', 'isya' => 'Isya'];
                            $checkedFardhu = $pembiasaan->sholat_fardhu ?? [];
                        @endphp
                        <div class="grid grid-cols-2 sm:grid-cols-5 gap-2.5">
                            @foreach ($fardhuList as $key => $label)
                                <label class="flex flex-col items-center justify-center p-3 rounded-2xl border cursor-pointer transition select-none text-center
                                    {{ in_array($key, $checkedFardhu, true)
                                        ? 'border-teal-500 bg-teal-50 text-teal-900 dark:bg-teal-950/60 dark:text-teal-200 dark:border-teal-800'
                                        : 'border-slate-200 bg-slate-50 text-slate-700 hover:bg-slate-100 dark:border-slate-800 dark:bg-slate-900 dark:text-slate-300' }}">
                                    <input type="checkbox" name="sholat_fardhu[]" value="{{ $key }}"
                                           @checked(in_array($key, $checkedFardhu, true))
                                           class="rounded border-slate-300 text-teal-600 focus:ring-teal-500 mb-1.5">
                                    <span class="text-xs font-bold">{{ $label }}</span>
                                </label>
                            @endforeach
                        </div>
                    </div>

                    {{-- 2. Amalan Sunnah & Literasi --}}
                    <div class="grid gap-3 sm:grid-cols-3">
                        <label class="flex items-start gap-3 p-4 rounded-2xl border cursor-pointer transition select-none
                            {{ $pembiasaan->sholat_dhuha
                                ? 'border-teal-500 bg-teal-50/70 text-teal-900 dark:bg-teal-950/60 dark:text-teal-200 dark:border-teal-800'
                                : 'border-slate-200 bg-slate-50 text-slate-700 dark:border-slate-800 dark:bg-slate-900 dark:text-slate-300' }}">
                            <input type="checkbox" name="sholat_dhuha" value="1" @checked($pembiasaan->sholat_dhuha)
                                   class="rounded border-slate-300 text-teal-600 focus:ring-teal-500 mt-0.5">
                            <div>
                                <span class="block text-xs font-bold">Sholat Dhuha</span>
                                <span class="block text-[11px] text-slate-500">+10 Poin amalan sunnah pagi</span>
                            </div>
                        </label>

                        <label class="flex items-start gap-3 p-4 rounded-2xl border cursor-pointer transition select-none
                            {{ $pembiasaan->tadarus_literasi
                                ? 'border-teal-500 bg-teal-50/70 text-teal-900 dark:bg-teal-950/60 dark:text-teal-200 dark:border-teal-800'
                                : 'border-slate-200 bg-slate-50 text-slate-700 dark:border-slate-800 dark:bg-slate-900 dark:text-slate-300' }}">
                            <input type="checkbox" name="tadarus_literasi" value="1" @checked($pembiasaan->tadarus_literasi)
                                   class="rounded border-slate-300 text-teal-600 focus:ring-teal-500 mt-0.5">
                            <div>
                                <span class="block text-xs font-bold">Tadarus / Literasi</span>
                                <span class="block text-[11px] text-slate-500">+15 Poin membaca 15 menit</span>
                            </div>
                        </label>

                        <label class="flex items-start gap-3 p-4 rounded-2xl border cursor-pointer transition select-none
                            {{ $pembiasaan->olahraga_sehat
                                ? 'border-teal-500 bg-teal-50/70 text-teal-900 dark:bg-teal-950/60 dark:text-teal-200 dark:border-teal-800'
                                : 'border-slate-200 bg-slate-50 text-slate-700 dark:border-slate-800 dark:bg-slate-900 dark:text-slate-300' }}">
                            <input type="checkbox" name="olahraga_sehat" value="1" @checked($pembiasaan->olahraga_sehat)
                                   class="rounded border-slate-300 text-teal-600 focus:ring-teal-500 mt-0.5">
                            <div>
                                <span class="block text-xs font-bold">Olahraga Sehat</span>
                                <span class="block text-[11px] text-slate-500">+15 Poin (Keyakinan 02)</span>
                            </div>
                        </label>
                    </div>

                    {{-- 3. Kebaikan Harian / 5S --}}
                    <div>
                        <x-input name="kebaikan_harian" label="Kebaikan Hari Ini / Budaya 5S (+10 Poin)"
                                 :value="$pembiasaan->kebaikan_harian"
                                 placeholder="Contoh: Membantu piket teman, bersedekah, mendoakan orang tua, menerapkan 5S"
                                 hint="Tuliskan 1 perbuatan baik atau implementasi sopan santun yang Anda lakukan hari ini." />
                    </div>

                    {{-- Catatan Guru Pembimbing --}}
                    @if ($pembiasaan->catatan_guru)
                        <div class="rounded-2xl border border-teal-200 bg-teal-50/40 p-4 dark:border-teal-900/60 dark:bg-teal-950/30">
                            <span class="text-[11px] font-bold text-teal-800 dark:text-teal-300 uppercase tracking-wider flex items-center gap-1.5">
                                <i data-lucide="check-circle" class="size-3.5"></i>
                                <span>Apresiasi Guru Pembimbing Rayon:</span>
                            </span>
                            <p class="text-xs text-slate-700 dark:text-slate-300 mt-1 italic">
                                "{{ $pembiasaan->catatan_guru }}"
                            </p>
                        </div>
                    @endif

                    <div class="pt-2">
                        <x-button type="submit" class="w-full" icon="save">
                            Simpan Jurnal Pembiasaan {{ $selectedDate->translatedFormat('d M Y') }}
                        </x-button>
                    </div>
                </form>
            </x-card>
        </div>

        {{-- Riwayat Pembiasaan 14 Hari Terakhir --}}
        <div>
            <x-card>
                <div class="mb-4">
                    <h3 class="font-bold text-slate-900 dark:text-white">Riwayat 14 Hari Terakhir</h3>
                    <p class="text-xs text-slate-500">Pantau konsistensi karakter Anda.</p>
                </div>

                @if ($riwayat->isEmpty())
                    <p class="py-8 text-center text-xs text-slate-400">Belum ada riwayat pembiasaan yang tersimpan.</p>
                @else
                    <div class="space-y-2.5">
                        @foreach ($riwayat as $item)
                            <a href="{{ route('siswa.pembiasaan.index', ['tanggal' => $item->tanggal->toDateString()]) }}"
                               class="flex items-center justify-between rounded-xl border p-3 transition hover:bg-slate-50 dark:hover:bg-slate-800/60
                                   {{ $item->tanggal->toDateString() === $selectedDate->toDateString() ? 'border-teal-500 bg-teal-50/30 dark:border-teal-800' : 'border-slate-100 bg-slate-50/50 dark:border-slate-800 dark:bg-slate-900/50' }}">
                                <div>
                                    <span class="font-display text-xs font-bold text-slate-900 dark:text-white">
                                        {{ $item->tanggal->translatedFormat('D, d M') }}
                                    </span>
                                    <div class="flex items-center gap-1 text-[10px] text-slate-500 mt-0.5">
                                        <span>{{ count($item->sholat_fardhu ?? []) }} sholat</span>
                                        @if ($item->olahraga_sehat)
                                            <span>·</span><span class="text-emerald-600 font-semibold">Olahraga</span>
                                        @endif
                                        @if ($item->tadarus_literasi)
                                            <span>·</span><span class="text-blue-600 font-semibold">Literasi</span>
                                        @endif
                                    </div>
                                </div>
                                <span class="rounded-lg px-2 py-0.5 text-xs font-extrabold border {{ $item->skorBadgeClass() }}">
                                    {{ $item->skor_kepatuhan }}%
                                </span>
                            </a>
                        @endforeach
                    </div>
                @endif
            </x-card>
        </div>
    </div>
</x-layouts.app>

