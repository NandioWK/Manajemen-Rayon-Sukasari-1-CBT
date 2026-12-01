<x-layouts.app title="Sertifikat Keahlian Saya" :breadcrumbs="['Sertifikat' => route('siswa.sertifikat.index')]">
    <x-slot:header>
        <div>
            <div class="flex items-center gap-2">
                <h1 class="font-display text-2xl font-extrabold text-brand dark:text-white">Sertifikat &amp; Lisensi Keahlian</h1>
                <span class="rounded-full bg-teal-50 px-2.5 py-0.5 text-xs font-bold text-teal-700 border border-teal-200/60 dark:bg-teal-950 dark:border-teal-800 dark:text-teal-300">Siswa Wikrama</span>
            </div>
            <p class="text-xs text-slate-500 mt-1">Dokumentasi sertifikasi kompetensi (BNSP/LSP-P1), sertifikat pelatihan industri, bahasa, dan kejuaraan resmi.</p>
        </div>
        <div class="flex items-center gap-2">
            <button type="button" @click="$dispatch('open-modal', 'modal-upload-sertifikat')"
                    class="inline-flex items-center gap-2 rounded-xl bg-gradient-to-r from-teal-600 to-emerald-600 px-4 py-2.5 text-xs font-bold text-white shadow-soft transition hover:opacity-95 hover:-translate-y-0.5">
                <i data-lucide="plus-circle" class="size-4"></i>
                <span>Unggah Sertifikat Baru</span>
            </button>
        </div>
    </x-slot:header>

    {{-- STAT CARDS --}}
    <div class="grid gap-4 sm:grid-cols-2 lg:grid-cols-4">
        <x-stat-card label="Total Sertifikat" :value="$stats['total']" icon="award" tone="brand" hint="Tercatat di sistem" />
        <x-stat-card label="Terverifikasi Resmi" :value="$stats['verified']" icon="badge-check" tone="success" hint="Disetujui pembimbing" />
        <x-stat-card label="Menunggu Validasi" :value="$stats['pending']" icon="clock" :tone="$stats['pending'] > 0 ? 'warning' : 'neutral'" :hint="$stats['pending'] > 0 ? 'Dalam antrean telaah' : 'Semua sudah ditelaah'" />
        <x-stat-card label="Perlu Perbaikan" :value="$stats['rejected']" icon="circle-alert" :tone="$stats['rejected'] > 0 ? 'danger' : 'neutral'" hint="Ditolak / perlu unggah ulang" />
    </div>

    {{-- DAFTAR SERTIFIKAT --}}
    <x-card title="Koleksi Sertifikat Saya" subtitle="Sertifikat yang diverifikasi akan otomatis tampil di halaman profil talenta Anda" :padding="false">
        @if ($sertifikats->isEmpty())
            <div class="py-14 text-center">
                <div class="mx-auto grid size-12 place-items-center rounded-2xl bg-teal-50 text-teal-600 dark:bg-teal-950 dark:text-teal-400">
                    <i data-lucide="award" class="size-6"></i>
                </div>
                <h3 class="font-display mt-4 text-base font-bold text-slate-900 dark:text-white">Belum ada sertifikat yang diunggah</h3>
                <p class="mt-1 text-xs text-slate-500 max-w-sm mx-auto">Unggah sertifikat kompetensi keahlian, kursus online, pelatihan, atau kejuaraan untuk memperkuat profil karir Anda.</p>
                <button type="button" @click="$dispatch('open-modal', 'modal-upload-sertifikat')"
                        class="mt-4 inline-flex items-center gap-2 rounded-xl bg-teal-600 px-4 py-2 text-xs font-bold text-white hover:bg-teal-700">
                    <i data-lucide="upload" class="size-3.5"></i>
                    <span>Unggah Sekarang</span>
                </button>
            </div>
        @else
            <div class="divide-y divide-slate-100 dark:divide-slate-800">
                @foreach ($sertifikats as $s)
                    <div class="flex flex-col gap-4 p-5 sm:flex-row sm:items-center sm:justify-between hover:bg-slate-50/50 dark:hover:bg-slate-800/40 transition">
                        <div class="flex items-start gap-4 min-w-0">
                            <div class="grid size-12 shrink-0 place-items-center rounded-2xl bg-teal-50 text-teal-700 dark:bg-teal-950 dark:text-teal-300">
                                <i data-lucide="award" class="size-6"></i>
                            </div>
                            <div class="min-w-0 flex-1">
                                <div class="flex flex-wrap items-center gap-2 mb-1">
                                    <span class="rounded-full px-2.5 py-0.5 text-[10px] font-bold uppercase {{ $s->badgeClass() }}">
                                        {{ ucfirst($s->status) }}
                                    </span>
                                    <span class="rounded-full bg-slate-100 px-2 py-0.5 text-[10px] font-semibold text-slate-600 dark:bg-slate-800 dark:text-slate-300">
                                        {{ $s->jenisLabel() }}
                                    </span>
                                </div>
                                <h3 class="font-display text-base font-bold text-slate-900 dark:text-white truncate">
                                    {{ $s->nama }}
                                </h3>
                                <p class="text-xs text-slate-500 mt-0.5">
                                    Penerbit: <strong class="text-slate-700 dark:text-slate-300">{{ $s->penerbit }}</strong>
                                    @if ($s->nomor_sertifikat)
                                        · No: <span class="font-mono">{{ $s->nomor_sertifikat }}</span>
                                    @endif
                                </p>
                                <div class="mt-2 flex flex-wrap items-center gap-4 text-[11px] text-slate-400">
                                    <span>Terbit: {{ $s->tanggal_terbit?->translatedFormat('d M Y') }}</span>
                                    @if ($s->berlaku_sampai)
                                        <span>Berlaku s/d: {{ $s->berlaku_sampai->translatedFormat('d M Y') }}</span>
                                    @endif
                                </div>
                                @if ($s->catatan)
                                    <p class="mt-2 rounded-xl bg-slate-50 p-2.5 text-xs text-slate-600 dark:bg-slate-950/60 dark:text-slate-400 border border-slate-100 dark:border-slate-800">
                                        <strong>Catatan Pembimbing:</strong> {{ $s->catatan }}
                                    </p>
                                @endif
                            </div>
                        </div>

                        <div class="flex items-center gap-2 sm:self-center shrink-0">
                            @if ($s->file_url)
                                <a href="{{ $s->file_download_url }}" target="_blank" rel="noopener noreferrer"
                                   class="inline-flex items-center gap-1.5 rounded-xl border border-slate-200 bg-white px-3 py-2 text-xs font-semibold text-slate-700 shadow-2xs hover:bg-slate-50 dark:border-slate-800 dark:bg-slate-900 dark:text-slate-200">
                                    <i data-lucide="file-text" class="size-3.5 text-teal-600"></i>
                                    <span>Lihat Berkas</span>
                                </a>
                            @endif

                            <form method="POST" action="{{ route('siswa.sertifikat.destroy', $s) }}"
                                  onsubmit="return confirm('Apakah Anda yakin ingin menghapus sertifikat ini?')">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="grid size-9 place-items-center rounded-xl border border-rose-200 text-rose-600 hover:bg-rose-50 dark:border-rose-900/50 dark:text-rose-400 dark:hover:bg-rose-950/40" title="Hapus sertifikat">
                                    <i data-lucide="trash-2" class="size-4"></i>
                                </button>
                            </form>
                        </div>
                    </div>
                @endforeach
            </div>

            <div class="p-4 border-t border-slate-100 dark:border-slate-800">
                {{ $sertifikats->links() }}
            </div>
        @endif
    </x-card>

    {{-- MODAL UNGGAH SERTIFIKAT BARU --}}
    <x-modal name="modal-upload-sertifikat" title="Unggah Sertifikat Keahlian Baru">
        <form method="POST" action="{{ route('siswa.sertifikat.store') }}" enctype="multipart/form-data" class="space-y-4">
            @csrf
            <x-input name="nama" label="Nama Sertifikat" placeholder="contoh: Junior Web Developer / Cisco IT Essentials" required />

            <div class="grid gap-4 sm:grid-cols-2">
                <x-input name="penerbit" label="Lembaga Penerbit" placeholder="contoh: BNSP / LSP-P1 Wikrama / Dicoding" required />
                <x-input name="nomor_sertifikat" label="Nomor Sertifikat (Opsional)" placeholder="contoh: 001/LSP-WK/2026" />
            </div>

            <x-select name="jenis" label="Kategori Sertifikasi" required
                      :options="[
                          'kompetensi' => 'Kompetensi Keahlian (BNSP / LSP-P1 Wikrama)',
                          'pelatihan'  => 'Pelatihan & Kursus Industri (Dicoding, Cisco, MikroTik, AWS)',
                          'bahasa'     => 'Kemampuan Bahasa (TOEIC, TOEFL, dsb.)',
                          'kejuaraan'  => 'Juara Lomba / Kejuaraan (LKS, O2SN, dsb.)',
                          'organisasi' => 'Kepemimpinan & Organisasi',
                          'magang'     => 'Praktik Kerja Lapangan (PKL) / Magang',
                          'lainnya'    => 'Lainnya',
                      ]" />

            <div class="grid gap-4 sm:grid-cols-2">
                <x-input name="tanggal_terbit" type="date" label="Tanggal Terbit" required />
                <x-input name="berlaku_sampai" type="date" label="Masa Berlaku (Kosongkan jika seumur hidup)" />
            </div>

            <div>
                <label for="file" class="block text-xs font-bold text-slate-700 dark:text-slate-300 mb-1.5">Berkas Sertifikat (PDF / JPG / PNG, maks. 5MB)</label>
                <input type="file" id="file" name="file" accept=".pdf,image/png,image/jpeg" required
                       class="w-full text-xs text-slate-500 file:mr-3 file:py-2 file:px-4 file:rounded-xl file:border-0 file:text-xs file:font-bold file:bg-teal-50 file:text-teal-700 hover:file:bg-teal-100 dark:file:bg-teal-950 dark:file:text-teal-300">
            </div>

            <div class="flex items-center justify-end gap-2 pt-3 border-t border-slate-100 dark:border-slate-800">
                <x-button type="button" variant="secondary" @click="$dispatch('close-modal', 'modal-upload-sertifikat')">Batal</x-button>
                <x-button type="submit" variant="primary" icon="upload">Simpan &amp; Unggah</x-button>
            </div>
        </form>
    </x-modal>
</x-layouts.app>

