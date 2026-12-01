<x-layouts.app title="Suara Sukasari · Aspirasi & Konseling Sebaya" :breadcrumbs="['Disiplin & Bimbingan' => null, 'Suara Sukasari']">
    <x-slot:header>
        <div>
            <span class="inline-flex items-center gap-1.5 rounded-full bg-purple-50 px-2.5 py-0.5 text-xs font-bold text-purple-700 dark:bg-purple-950/60 dark:text-purple-300">
                <i data-lucide="message-square-heart" class="size-3.5"></i>
                <span>Ruang Aman &amp; Terpercaya Siswa</span>
            </span>
            <h1 class="font-display mt-2 text-2xl font-extrabold text-brand dark:text-white">Suara Sukasari 1 · Aspirasi &amp; Konseling</h1>
            <p class="text-sm text-slate-500">Sampaikan keluh kesah, kebutuhan konseling sebaya, laporan anti-perundungan (bullying), atau aspirasi rayon dengan kerahasiaan terjamin.</p>
        </div>
        <div class="flex items-center gap-2" x-data>
            <x-button type="button" icon="plus" @click="$dispatch('open-modal', 'modal-kirim-aspirasi')">
                Kirim Aspirasi / Laporan
            </x-button>
        </div>
    </x-slot:header>

    {{-- Stat Cards --}}
    <div class="grid gap-4 sm:grid-cols-4 mb-6">
        <x-stat-card label="Total Kiriman Anda" :value="$stats['total']" icon="message-square" tone="brand" />
        <x-stat-card label="Menunggu Tindak Lanjut" :value="$stats['menunggu']" icon="clock" tone="warning" />
        <x-stat-card label="Sedang Diproses" :value="$stats['diproses']" icon="refresh-cw" tone="primary" />
        <x-stat-card label="Selesai Ditanggapi" :value="$stats['selesai']" icon="check-circle" tone="success" />
    </div>

    {{-- Banner Keyakinan 03 --}}
    <div class="mb-6 rounded-3xl border border-rose-200/80 bg-rose-50/50 p-5 dark:border-rose-950/60 dark:bg-rose-950/20">
        <div class="flex items-start gap-3.5">
            <span class="grid size-10 shrink-0 place-items-center rounded-2xl bg-rose-100 text-rose-600 dark:bg-rose-900/60 dark:text-rose-300">
                <i data-lucide="shield-alert" class="size-5"></i>
            </span>
            <div>
                <span class="text-[11px] font-bold uppercase tracking-wider text-rose-700 dark:text-rose-400">Komitmen Rayon Sukasari 1 · Keyakinan 03</span>
                <h3 class="font-display text-sm font-extrabold text-slate-900 dark:text-white mt-0.5">TIDAK MEMBULLY: Lingkungan Rayon yang Ramah, Empati, dan Melindungi</h3>
                <p class="mt-1 text-xs leading-relaxed text-slate-600 dark:text-slate-300">
                    Jika Anda atau rekan Anda mengalami perundungan, tekanan emosional, atau membutuhkan konseling, Anda dapat memilih kategori <strong>Laporan Anti-Bullying</strong> (bisa dikirim secara anonim) atau <strong>Konseling Sebaya</strong> untuk ditindaklanjuti secara rahasia langsung oleh Guru Pembimbing &amp; Admin Rayon Sukasari 1.
                </p>
            </div>
        </div>
    </div>

    {{-- Daftar Aspirasi Siswa --}}
    <x-card>
        <div class="mb-5 flex items-center justify-between">
            <h3 class="font-bold text-slate-900 dark:text-white">Riwayat Suara &amp; Aspirasi Saya</h3>
            <span class="text-xs text-slate-500">{{ $aspirasis->total() }} kiriman</span>
        </div>

        @if ($aspirasis->isEmpty())
            <div class="py-12 text-center text-slate-400">
                <i data-lucide="message-square-heart" class="mx-auto size-12 text-slate-300 dark:text-slate-600 mb-3"></i>
                <p class="font-semibold text-slate-700 dark:text-slate-200">Belum ada aspirasi atau laporan yang dikirim.</p>
                <p class="text-xs text-slate-400 mt-1 max-w-md mx-auto">Gunakan ruang ini untuk menyampaikan uneg-uneg, usulan kegiatan rayon, keluhan fasilitas, atau permohonan konseling sebaya.</p>
                <div class="mt-4" x-data>
                    <x-button type="button" size="sm" icon="plus" @click="$dispatch('open-modal', 'modal-kirim-aspirasi')">
                        Kirim Suara Pertama
                    </x-button>
                </div>
            </div>
        @else
            <div class="space-y-4">
                @foreach ($aspirasis as $item)
                    <div class="rounded-2xl border border-slate-200 bg-slate-50/50 p-5 dark:border-slate-800 dark:bg-slate-900/50 space-y-4">
                        <div class="flex flex-col gap-2 sm:flex-row sm:items-start sm:justify-between">
                            <div class="space-y-1">
                                <div class="flex flex-wrap items-center gap-2">
                                    <span class="rounded-md px-2 py-0.5 text-[10px] font-bold border {{ $item->kategoriBadgeClass() }}">
                                        {{ $item->kategoriLabel() }}
                                    </span>
                                    <span class="rounded-md px-2 py-0.5 text-[10px] font-bold border {{ $item->statusBadgeClass() }}">
                                        {{ $item->statusLabel() }}
                                    </span>
                                    @if ($item->is_anonim)
                                        <span class="rounded-md bg-slate-200/80 px-2 py-0.5 text-[10px] font-bold text-slate-700 dark:bg-slate-800 dark:text-slate-300">
                                            🔒 Terkirim Anonim
                                        </span>
                                    @endif
                                </div>
                                <h4 class="font-display text-base font-bold text-slate-900 dark:text-white pt-1">
                                    {{ $item->judul }}
                                </h4>
                            </div>
                            <span class="text-[11px] text-slate-400 shrink-0">
                                {{ $item->created_at->translatedFormat('d M Y, H:i') }} WIB
                            </span>
                        </div>

                        <p class="whitespace-pre-line text-xs leading-relaxed text-slate-700 dark:text-slate-300">
                            {{ $item->isi }}
                        </p>

                        {{-- Tanggapan Pembina / Peer Counselor --}}
                        @if ($item->tanggapan)
                            <div class="rounded-xl border border-teal-200 bg-white p-4 dark:border-teal-900/60 dark:bg-slate-950">
                                <div class="flex items-center gap-2 mb-2">
                                    <span class="grid size-6 place-items-center rounded-lg bg-teal-100 text-teal-700 dark:bg-teal-950 dark:text-teal-300">
                                        <i data-lucide="message-circle" class="size-3.5"></i>
                                    </span>
                                    <span class="font-display text-xs font-bold text-teal-900 dark:text-teal-200">
                                        Tanggapan Pembimbing / Peer Counselor
                                    </span>
                                    <span class="text-[10px] text-slate-400">
                                        · {{ $item->ditanggapi_pada?->translatedFormat('d M Y, H:i') }} WIB
                                    </span>
                                </div>
                                <p class="whitespace-pre-line text-xs leading-relaxed text-slate-600 dark:text-slate-300 pl-8">
                                    {{ $item->tanggapan }}
                                </p>
                            </div>
                        @else
                            <div class="flex items-center gap-1.5 text-[11px] text-amber-600 dark:text-amber-400">
                                <i data-lucide="clock" class="size-3.5"></i>
                                <span>Menunggu tanggapan dari Guru Pembimbing atau Peer Counselor Rayon Sukasari 1.</span>
                            </div>
                        @endif
                    </div>
                @endforeach
            </div>

            <div class="mt-6">
                {{ $aspirasis->links() }}
            </div>
        @endif
    </x-card>

    {{-- Modal Kirim Aspirasi / Laporan --}}
    <x-modal name="modal-kirim-aspirasi" title="Kirim Suara, Aspirasi, atau Laporan Rayon" maxWidth="lg">
        <form method="POST" action="{{ route('siswa.aspirasi.store') }}" class="space-y-4">
            @csrf

            <div>
                <label for="kategori" class="block text-xs font-bold text-slate-700 dark:text-slate-300 mb-1">Kategori Pesan</label>
                <select name="kategori" id="kategori" required
                        class="w-full rounded-xl border border-slate-300 bg-slate-50 px-3 py-2 text-xs font-medium text-slate-800 focus:border-teal-500 focus:bg-white focus:outline-none dark:border-slate-700 dark:bg-slate-800 dark:text-white">
                    <option value="peer_counseling">🤝 Konseling Sebaya (Curhat / Bimbingan Rekan Rayon)</option>
                    <option value="anti_bullying">🛡️ Laporan Anti-Bullying (Perundungan / Kekerasan)</option>
                    <option value="aspirasi_rayon" selected>💡 Usulan, Ide &amp; Aspirasi Kegiatan Rayon</option>
                    <option value="keluhan_fasilitas">📦 Keluhan Fasilitas &amp; Kerapian Rayon</option>
                </select>
            </div>

            <x-input name="judul" label="Judul / Pokok Masalah" required
                     placeholder="Contoh: Usulan pojok baca buku kejuruan di selasar rayon" />

            <x-textarea name="isi" label="Uraian Lengkap / Pesan Anda" rows="5" required
                        placeholder="Ceritakan dengan jelas apa yang Anda alami, usulkan, atau keluhkan. Informasi Anda dijaga kerahasiaannya." />

            <div class="rounded-xl border border-slate-200 bg-slate-50 p-3.5 dark:border-slate-800 dark:bg-slate-900/60">
                <label class="flex items-start gap-2.5 cursor-pointer">
                    <input type="checkbox" name="is_anonim" value="1"
                           class="rounded border-slate-300 text-teal-600 focus:ring-teal-500 mt-0.5">
                    <div>
                        <span class="block text-xs font-bold text-slate-800 dark:text-slate-200">Kirim sebagai Anonim</span>
                        <span class="block text-[11px] text-slate-500 leading-relaxed">
                            Nama dan identitas Anda tidak akan ditampilkan ke pengurus sebaya. Hanya Guru Pembimbing yang memiliki akses audit terbatas demi keselamatan siswa.
                        </span>
                    </div>
                </label>
            </div>

            <div class="flex justify-end gap-2 pt-2">
                <x-button type="button" variant="outline" @click="$dispatch('close-modal', 'modal-kirim-aspirasi')">Batal</x-button>
                <x-button type="submit" icon="send">Kirimkan Sekarang</x-button>
            </div>
        </form>
    </x-modal>
</x-layouts.app>

