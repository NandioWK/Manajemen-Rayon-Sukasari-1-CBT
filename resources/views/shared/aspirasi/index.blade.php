@php
    $isAdmin = auth()->user()->isAdmin();
    $prefix = $isAdmin ? 'admin' : 'guru';
@endphp

<x-layouts.app title="Suara Sukasari · Pengelolaan Aspirasi & Konseling" :breadcrumbs="['Bimbingan & Konseling' => null, 'Suara Sukasari']">
    <x-slot:header>
        <div>
            <span class="inline-flex items-center gap-1.5 rounded-full bg-teal-50 px-2.5 py-0.5 text-xs font-bold text-teal-700 dark:bg-teal-950/60 dark:text-teal-300">
                <i data-lucide="message-square-heart" class="size-3.5"></i>
                <span>Layanan Kesejahteraan &amp; Perlindungan Siswa Sukasari 1</span>
            </span>
            <h1 class="font-display mt-2 text-2xl font-extrabold text-brand dark:text-white">Kotak Aspirasi &amp; Konseling Sebaya</h1>
            <p class="text-sm text-slate-500">Telaah permohonan konseling sebaya, laporan anti-perundungan (bullying), serta aspirasi dan usulan anggota Rayon Sukasari 1.</p>
        </div>
    </x-slot:header>

    {{-- Stat Cards --}}
    <div class="grid gap-4 sm:grid-cols-2 lg:grid-cols-4 mb-6">
        <x-stat-card label="Total Kiriman Rayon" :value="$stats['total']" icon="message-square" tone="brand" />
        <x-stat-card label="Laporan Anti-Bullying" :value="$stats['anti_bullying']" icon="shield-alert" tone="danger" hint="Prioritas Tindak Lanjut" />
        <x-stat-card label="Konseling Sebaya" :value="$stats['peer_counseling']" icon="users" tone="primary" hint="Khusus Pembimbing &amp; Admin" />
        <x-stat-card label="Menunggu Tindak Lanjut" :value="$stats['menunggu']" icon="clock" tone="warning" />
    </div>

    {{-- Filter Bar --}}
    <x-card class="mb-6">
        <form method="GET" action="{{ route($prefix . '.aspirasi.index') }}" class="grid gap-3 sm:grid-cols-2 lg:grid-cols-4">
            <div class="relative">
                <i data-lucide="search" class="pointer-events-none absolute left-3 top-1/2 size-4 -translate-y-1/2 text-slate-400"></i>
                <input type="text" name="q" value="{{ $filters['q'] }}" placeholder="Cari judul, isi, atau nama..."
                       class="w-full rounded-xl border border-slate-300 bg-slate-50 py-2.5 pl-9 pr-3 text-xs font-medium text-slate-900 focus:border-teal-500 focus:bg-white focus:outline-none dark:border-slate-700 dark:bg-slate-800 dark:text-white">
            </div>

            <select name="kategori" onchange="this.form.submit()"
                    class="w-full rounded-xl border border-slate-300 bg-slate-50 px-3 py-2.5 text-xs font-semibold text-slate-800 focus:border-teal-500 focus:outline-none dark:border-slate-700 dark:bg-slate-800 dark:text-white">
                <option value="">Semua Kategori</option>
                <option value="peer_counseling" @selected($filters['kategori'] === 'peer_counseling')>Konseling Sebaya</option>
                <option value="anti_bullying" @selected($filters['kategori'] === 'anti_bullying')>Laporan Anti-Bullying</option>
                <option value="aspirasi_rayon" @selected($filters['kategori'] === 'aspirasi_rayon')>Aspirasi &amp; Ide Rayon</option>
                <option value="keluhan_fasilitas" @selected($filters['kategori'] === 'keluhan_fasilitas')>Keluhan Fasilitas</option>
            </select>

            <select name="status" onchange="this.form.submit()"
                    class="w-full rounded-xl border border-slate-300 bg-slate-50 px-3 py-2.5 text-xs font-semibold text-slate-800 focus:border-teal-500 focus:outline-none dark:border-slate-700 dark:bg-slate-800 dark:text-white">
                <option value="">Semua Status</option>
                <option value="menunggu" @selected($filters['status'] === 'menunggu')>Menunggu Tindak Lanjut</option>
                <option value="diproses" @selected($filters['status'] === 'diproses')>Sedang Diproses</option>
                <option value="selesai" @selected($filters['status'] === 'selesai')>Selesai Ditanggapi</option>
            </select>

            <div class="flex items-center gap-2">
                @if ($filters['q'] !== '' || $filters['kategori'] !== '' || $filters['status'] !== '')
                    <a href="{{ route($prefix . '.aspirasi.index') }}"
                       class="inline-flex items-center gap-1 rounded-xl border border-slate-300 px-3 py-2 text-xs font-bold text-slate-600 hover:bg-slate-100 dark:border-slate-700 dark:text-slate-300">
                        <i data-lucide="x" class="size-3.5"></i>
                        <span>Reset</span>
                    </a>
                @endif
            </div>
        </form>
    </x-card>

    {{-- Daftar Aspirasi --}}
    <x-card>
        <div class="mb-4 flex items-center justify-between">
            <h3 class="font-bold text-slate-900 dark:text-white">Daftar Suara Siswa Rayon Sukasari 1</h3>
            <span class="text-xs text-slate-500">{{ $aspirasis->total() }} total kiriman</span>
        </div>

        @if ($aspirasis->isEmpty())
            <div class="py-12 text-center text-slate-400">
                <i data-lucide="check-circle-2" class="mx-auto size-12 text-slate-300 dark:text-slate-600 mb-3"></i>
                <p class="font-semibold text-slate-700 dark:text-slate-200">Tidak ada aspirasi atau laporan pada filter ini.</p>
                <p class="text-xs text-slate-400 mt-1">Seluruh aspirasi telah ditindaklanjuti atau belum ada pesan baru.</p>
            </div>
        @else
            <div class="space-y-4">
                @foreach ($aspirasis as $item)
                    <div class="rounded-2xl border border-slate-200 bg-white p-5 shadow-2xs dark:border-slate-800 dark:bg-slate-900 space-y-4"
                         x-data="{ openBalas: false }">
                        <div class="flex flex-col gap-3 sm:flex-row sm:items-start sm:justify-between">
                            <div class="space-y-1.5">
                                <div class="flex flex-wrap items-center gap-2">
                                    <span class="rounded-md px-2 py-0.5 text-[10px] font-bold border {{ $item->kategoriBadgeClass() }}">
                                        {{ $item->kategoriLabel() }}
                                    </span>
                                    <span class="rounded-md px-2 py-0.5 text-[10px] font-bold border {{ $item->statusBadgeClass() }}">
                                        {{ $item->statusLabel() }}
                                    </span>
                                </div>
                                <h4 class="font-display text-base font-bold text-slate-900 dark:text-white">
                                    {{ $item->judul }}
                                </h4>
                                <div class="flex items-center gap-2 text-xs text-slate-500">
                                    @if ($item->is_anonim)
                                        <span class="font-semibold text-slate-700 dark:text-slate-300 flex items-center gap-1">
                                            <i data-lucide="eye-off" class="size-3.5"></i>
                                            <span>Anonim (Siswa Rayon Sukasari 1)</span>
                                        </span>
                                    @else
                                        <span class="font-semibold text-slate-700 dark:text-slate-300">
                                            {{ $item->user?->name }} ({{ $item->user?->rombel?->nama ?? 'Sukasari 1' }})
                                        </span>
                                    @endif
                                    <span>·</span>
                                    <span>{{ $item->created_at->diffForHumans() }}</span>
                                </div>
                            </div>

                            <button type="button" @click="openBalas = !openBalas"
                                    class="inline-flex items-center gap-1.5 rounded-xl border border-slate-300 bg-slate-50 px-3.5 py-1.5 text-xs font-bold text-slate-700 transition hover:bg-slate-100 dark:border-slate-700 dark:bg-slate-800 dark:text-slate-200">
                                <i data-lucide="edit-3" class="size-3.5"></i>
                                <span x-text="openBalas ? 'Tutup Form' : 'Tanggapi / Update'"></span>
                            </button>
                        </div>

                        <div class="rounded-xl border border-slate-100 bg-slate-50/70 p-4 text-xs leading-relaxed text-slate-700 dark:border-slate-800 dark:bg-slate-950/60 dark:text-slate-300 whitespace-pre-line">
                            {{ $item->isi }}
                        </div>

                        {{-- Tanggapan yang sudah ada --}}
                        @if ($item->tanggapan)
                            <div class="rounded-xl border border-teal-200 bg-teal-50/40 p-3.5 dark:border-teal-900/60 dark:bg-teal-950/30">
                                <div class="flex items-center gap-2 mb-1 text-xs font-bold text-teal-900 dark:text-teal-200">
                                    <i data-lucide="message-square" class="size-3.5 text-teal-600"></i>
                                    <span>Tanggapan Tersimpan:</span>
                                    <span class="text-[10px] font-normal text-slate-500">
                                        ({{ $item->ditanggapi_pada?->translatedFormat('d M Y, H:i') }})
                                    </span>
                                </div>
                                <p class="text-xs leading-relaxed text-slate-600 dark:text-slate-300 whitespace-pre-line pl-5">
                                    {{ $item->tanggapan }}
                                </p>
                            </div>
                        @endif

                        {{-- Form Tanggapi / Update Status --}}
                        <div x-show="openBalas" x-cloak class="border-t border-slate-100 pt-4 dark:border-slate-800">
                            <form method="POST" action="{{ route($prefix . '.aspirasi.update', $item) }}" class="space-y-3">
                                @csrf
                                @method('PATCH')

                                <div>
                                    <label class="block text-xs font-bold text-slate-700 dark:text-slate-300 mb-1">Status Tindak Lanjut</label>
                                    <select name="status" class="w-full rounded-xl border border-slate-300 bg-slate-50 px-3 py-2 text-xs font-medium text-slate-800 focus:border-teal-500 focus:bg-white focus:outline-none dark:border-slate-700 dark:bg-slate-800 dark:text-white">
                                        <option value="menunggu" @selected($item->status === 'menunggu')>Menunggu Tindak Lanjut</option>
                                        <option value="diproses" @selected($item->status === 'diproses')>Sedang Diproses (Diberi Bimbingan / Investigasi)</option>
                                        <option value="selesai" @selected($item->status === 'selesai')>Selesai &amp; Ditanggapi</option>
                                    </select>
                                </div>

                                <x-textarea name="tanggapan" label="Catatan / Pesan Balasan Pembina & Peer Counselor" rows="3"
                                            :value="$item->tanggapan"
                                            placeholder="Tuliskan arahan, tanggapan, atau rencana tindak lanjut bimbingan konseling..." />

                                <div class="flex justify-end gap-2">
                                    <x-button type="button" variant="outline" size="sm" @click="openBalas = false">Batal</x-button>
                                    <x-button type="submit" size="sm" icon="check">Simpan Tanggapan</x-button>
                                </div>
                            </form>
                        </div>
                    </div>
                @endforeach
            </div>

            <div class="mt-6">
                {{ $aspirasis->links() }}
            </div>
        @endif
    </x-card>
</x-layouts.app>

