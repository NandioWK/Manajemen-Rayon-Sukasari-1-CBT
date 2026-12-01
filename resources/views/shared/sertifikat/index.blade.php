<x-layouts.app title="Verifikasi Sertifikat Siswa" :breadcrumbs="['Sertifikat Siswa']">
    <x-slot:header>
        <div>
            <div class="flex items-center gap-2">
                <h1 class="font-display text-2xl font-extrabold text-brand dark:text-white">Verifikasi Sertifikat Keahlian Siswa</h1>
                <span class="rounded-full bg-teal-50 px-2.5 py-0.5 text-xs font-bold text-teal-700 border border-teal-200/60 dark:bg-teal-950 dark:border-teal-800 dark:text-teal-300">Rayon Sukasari 1</span>
            </div>
            <p class="text-xs text-slate-500 mt-1">Telaah dan verifikasi sertifikat kompetensi (BNSP/LSP), kursus industri, dan bahasa yang diajukan siswa rayon.</p>
        </div>
    </x-slot:header>

    {{-- STAT CARDS --}}
    <div class="grid gap-4 sm:grid-cols-2 xl:grid-cols-4">
        <x-stat-card label="Total Sertifikat" :value="$stats['total']" icon="award" tone="brand" hint="Seluruh pengajuan siswa" />
        <x-stat-card label="Menunggu Telaah" :value="$stats['pending']" icon="clock" :tone="$stats['pending'] > 0 ? 'warning' : 'neutral'" :hint="$stats['pending'] > 0 ? 'Perlu tindakan validasi' : 'Semua sudah ditelaah'" />
        <x-stat-card label="Terverifikasi Resmi" :value="$stats['verified']" icon="badge-check" tone="success" hint="Tampil di showroom talenta" />
        <x-stat-card label="Ditolak" :value="$stats['rejected']" icon="circle-x" :tone="$stats['rejected'] > 0 ? 'danger' : 'neutral'" hint="Tidak memenuhi syarat" />
    </div>

    {{-- FILTER BAR --}}
    <div class="rounded-2xl border border-slate-200 bg-white p-4 shadow-2xs dark:border-slate-800 dark:bg-slate-900">
        <form method="GET" action="{{ url()->current() }}" class="grid gap-3 sm:grid-cols-2 lg:grid-cols-4">
            <div class="relative">
                <i data-lucide="search" class="pointer-events-none absolute left-3 top-1/2 size-4 -translate-y-1/2 text-slate-400"></i>
                <input type="text" name="search" value="{{ request('search') }}" placeholder="Cari nama siswa atau sertifikat..."
                       class="w-full rounded-xl border border-slate-300 bg-slate-50 py-2.5 pl-9 pr-3 text-xs font-medium text-slate-900 focus:border-teal-500 focus:bg-white focus:outline-none dark:border-slate-700 dark:bg-slate-800 dark:text-white">
            </div>

            <select name="status" onchange="this.form.submit()"
                    class="w-full rounded-xl border border-slate-300 bg-slate-50 px-3 py-2.5 text-xs font-semibold text-slate-800 focus:border-teal-500 focus:outline-none dark:border-slate-700 dark:bg-slate-800 dark:text-white">
                <option value="">Semua Status</option>
                <option value="pending" @selected(request('status') === 'pending')>Menunggu Verifikasi ({{ $stats['pending'] }})</option>
                <option value="verified" @selected(request('status') === 'verified')>Terverifikasi ({{ $stats['verified'] }})</option>
                <option value="rejected" @selected(request('status') === 'rejected')>Ditolak ({{ $stats['rejected'] }})</option>
            </select>

            <select name="jenis" onchange="this.form.submit()"
                    class="w-full rounded-xl border border-slate-300 bg-slate-50 px-3 py-2.5 text-xs font-semibold text-slate-800 focus:border-teal-500 focus:outline-none dark:border-slate-700 dark:bg-slate-800 dark:text-white">
                <option value="">Semua Jenis Sertifikat</option>
                <option value="kompetensi" @selected(request('jenis') === 'kompetensi')>Kompetensi (LSP / BNSP)</option>
                <option value="pelatihan" @selected(request('jenis') === 'pelatihan')>Pelatihan Industri</option>
                <option value="bahasa" @selected(request('jenis') === 'bahasa')>Bahasa (TOEIC / Asing)</option>
                <option value="kejuaraan" @selected(request('jenis') === 'kejuaraan')>Kejuaraan / LKS</option>
                <option value="organisasi" @selected(request('jenis') === 'organisasi')>Organisasi</option>
                <option value="magang" @selected(request('jenis') === 'magang')>Magang / PKL</option>
            </select>

            <div class="flex items-center justify-end gap-2">
                @if (request()->hasAny(['search', 'status', 'jenis']))
                    <a href="{{ url()->current() }}" class="inline-flex items-center gap-1.5 rounded-xl border border-slate-300 px-3 py-2 text-xs font-bold text-slate-600 hover:bg-slate-100 dark:border-slate-700 dark:text-slate-300">
                        <i data-lucide="rotate-ccw" class="size-3.5"></i>
                        <span>Reset</span>
                    </a>
                @endif
            </div>
        </form>
    </div>

    {{-- TABEL SERTIFIKAT --}}
    <x-card title="Pengajuan Sertifikat Siswa" subtitle="Daftar sertifikat keahlian yang diajukan oleh siswa rayon" :padding="false">
        @if ($sertifikats->isEmpty())
            <x-empty-state icon="award" title="Tidak ada sertifikat" description="Belum ada sertifikat siswa yang cocok dengan filter pencarian." />
        @else
            <x-table>
                <x-slot:head>
                    <tr>
                        <th>Siswa</th>
                        <th>Sertifikat &amp; Penerbit</th>
                        <th>Kategori</th>
                        <th>Tanggal Terbit</th>
                        <th>Status</th>
                        <th class="text-right">Aksi</th>
                    </tr>
                </x-slot:head>

                @foreach ($sertifikats as $s)
                    @php
                        $verifyRoute = auth()->user()->isAdmin()
                            ? route('admin.sertifikat.verify', $s)
                            : route('guru.sertifikat.verify', $s);
                        $rejectRoute = auth()->user()->isAdmin()
                            ? route('admin.sertifikat.reject', $s)
                            : route('guru.sertifikat.reject', $s);
                    @endphp
                    <tr>
                        <td>
                            <div class="flex items-center gap-3">
                                <x-avatar :user="$s->user" size="sm" />
                                <div>
                                    <p class="font-bold text-slate-900 dark:text-white">{{ $s->user?->name }}</p>
                                    <p class="text-xs text-slate-500">{{ $s->user?->rombel?->nama ?? '—' }} · NIS: {{ $s->user?->username }}</p>
                                </div>
                            </div>
                        </td>
                        <td>
                            <p class="font-bold text-slate-900 dark:text-white">{{ $s->nama }}</p>
                            <p class="text-xs text-slate-500">Penerbit: <strong class="text-slate-700 dark:text-slate-300">{{ $s->penerbit }}</strong></p>
                            @if ($s->nomor_sertifikat)
                                <span class="font-mono text-[11px] text-slate-400">No: {{ $s->nomor_sertifikat }}</span>
                            @endif
                        </td>
                        <td>
                            <span class="rounded-full bg-slate-100 px-2.5 py-0.5 text-xs font-semibold text-slate-700 dark:bg-slate-800 dark:text-slate-300">
                                {{ $s->jenisLabel() }}
                            </span>
                        </td>
                        <td class="text-xs text-slate-600 dark:text-slate-400 whitespace-nowrap">
                            {{ $s->tanggal_terbit?->translatedFormat('d M Y') }}
                        </td>
                        <td>
                            <span class="inline-flex rounded-full px-2.5 py-0.5 text-[10px] font-bold uppercase {{ $s->badgeClass() }}">
                                {{ ucfirst($s->status) }}
                            </span>
                        </td>
                        <td>
                            <div class="flex flex-wrap items-center justify-end gap-1.5" x-data="{ rejectModal: false, catatan: '' }">
                                @if ($s->file_url)
                                    <a href="{{ $s->file_download_url }}" target="_blank" rel="noopener noreferrer"
                                       class="inline-flex items-center gap-1 rounded-lg border border-slate-200 bg-white px-2.5 py-1.5 text-xs font-semibold text-slate-700 hover:bg-slate-50 dark:border-slate-800 dark:bg-slate-900 dark:text-slate-300" title="Lihat Berkas">
                                        <i data-lucide="eye" class="size-3.5 text-teal-600"></i>
                                        <span>Berkas</span>
                                    </a>
                                @endif

                                @if ($s->status === 'pending')
                                    <form method="POST" action="{{ $verifyRoute }}">
                                        @csrf
                                        @method('PATCH')
                                        <button type="submit" class="inline-flex items-center gap-1 rounded-lg bg-emerald-600 px-2.5 py-1.5 text-xs font-bold text-white hover:bg-emerald-700 transition" title="Verifikasi Sertifikat">
                                            <i data-lucide="check" class="size-3.5"></i>
                                            <span>Setujui</span>
                                        </button>
                                    </form>

                                    <button type="button" @click="rejectModal = true"
                                            class="inline-flex items-center gap-1 rounded-lg border border-rose-200 bg-white px-2.5 py-1.5 text-xs font-bold text-rose-600 hover:bg-rose-50 dark:border-rose-900/60 dark:bg-slate-900 dark:text-rose-400" title="Tolak">
                                        <i data-lucide="x" class="size-3.5"></i>
                                        <span>Tolak</span>
                                    </button>
                                @endif

                                {{-- MODAL REJECT DENGAN CATATAN --}}
                                <div x-show="rejectModal" x-cloak class="fixed inset-0 z-50 flex items-center justify-center bg-slate-950/60 p-4">
                                    <div @click.away="rejectModal = false" class="w-full max-w-md rounded-2xl bg-white p-6 shadow-2xl dark:bg-slate-900 border border-slate-200 dark:border-slate-800 text-left">
                                        <h3 class="font-display font-extrabold text-base text-slate-900 dark:text-white">Alasan Penolakan Sertifikat</h3>
                                        <p class="text-xs text-slate-500 mt-1">Berikan catatan alasan mengapa sertifikat {{ $s->nama }} ditolak agar siswa dapat memperbaikinya.</p>

                                        <form method="POST" action="{{ $rejectRoute }}" class="mt-4 space-y-3">
                                            @csrf
                                            @method('PATCH')
                                            <div>
                                                <textarea name="catatan" rows="3" required placeholder="Tuliskan catatan perbaikan (contoh: berkas buram, nomor sertifikat tidak sesuai)..."
                                                          class="w-full rounded-xl border border-slate-300 bg-slate-50 p-3 text-xs text-slate-900 focus:border-rose-500 focus:outline-none dark:border-slate-700 dark:bg-slate-800 dark:text-white"></textarea>
                                            </div>
                                            <div class="flex items-center justify-end gap-2 pt-2">
                                                <button type="button" @click="rejectModal = false" class="rounded-xl px-3 py-1.5 text-xs font-semibold text-slate-600 hover:bg-slate-100 dark:text-slate-400">Batal</button>
                                                <button type="submit" class="rounded-xl bg-rose-600 px-4 py-1.5 text-xs font-bold text-white hover:bg-rose-700">Tolak Sertifikat</button>
                                            </div>
                                        </form>
                                    </div>
                                </div>
                            </div>
                        </td>
                    </tr>
                @endforeach
            </x-table>

            <div class="p-4 border-t border-slate-100 dark:border-slate-800">
                {{ $sertifikats->links() }}
            </div>
        @endif
    </x-card>
</x-layouts.app>

