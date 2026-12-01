<x-layouts.app title="Profil Talenta & Portofolio Saya" :breadcrumbs="['Konten Publik' => null, 'Profil Talenta Saya']">
    <x-slot:header>
        <div>
            <h1 class="font-display text-2xl font-extrabold text-brand dark:text-white">Profil Talenta & Portofolio Saya</h1>
            <p class="text-sm text-slate-500">Tampilkan keahlian, minat, status ketersediaan PKL/karir, sertifikasi, dan portofolio karya Anda ke rayon.</p>
        </div>
        <div class="flex flex-wrap items-center gap-2" x-data>
            <a href="{{ route('public.talenta.show', $user->username) }}" target="_blank"
               class="inline-flex items-center gap-1.5 rounded-xl border border-slate-300 bg-white px-3.5 py-2 text-xs font-bold text-slate-700 shadow-2xs transition hover:bg-slate-50 dark:border-slate-700 dark:bg-slate-800 dark:text-slate-200">
                <i data-lucide="eye" class="size-3.5"></i>
                <span>Lihat Profil Publik</span>
            </a>
            <x-button type="button" icon="plus" @click="$dispatch('open-modal', 'modal-tambah-karya')">Tambah Karya Baru</x-button>
        </div>
    </x-slot:header>

    <div class="grid gap-6 lg:grid-cols-3">
        {{-- Form Edit Profil Talenta --}}
        <div class="lg:col-span-1 space-y-6">
            <x-card>
                <h3 class="mb-4 font-bold text-slate-900 dark:text-white">Informasi Keahlian & Kesiapan</h3>
                <form method="POST" action="{{ route('siswa.talenta.update') }}" class="space-y-4">
                    @csrf
                    @method('PUT')

                    <x-input name="headline" label="Fokus / Headline Keahlian" :value="$talenta->headline" required
                             placeholder="Contoh: Web Developer & UI Designer" />

                    <x-textarea name="bio" label="Bio Singkat Diri" :value="$talenta->bio" rows="3"
                                placeholder="Ceritakan latar belakang, fokus belajar, atau target karir Anda." />

                    <div>
                        <label for="status_ketersediaan" class="block text-xs font-bold text-slate-700 dark:text-slate-300 mb-1">Status Ketersediaan</label>
                        <select name="status_ketersediaan" id="status_ketersediaan"
                                class="w-full rounded-xl border border-slate-300 bg-slate-50 px-3 py-2 text-xs font-medium text-slate-800 focus:border-teal-500 focus:bg-white focus:outline-none dark:border-slate-700 dark:bg-slate-800 dark:text-white">
                            <option value="tersedia" @selected(($talenta->status_ketersediaan ?? 'tersedia') === 'tersedia')>🟢 Terbuka untuk Peluang (PKL / Magang / Kerja)</option>
                            <option value="sedang_pkl" @selected($talenta->status_ketersediaan === 'sedang_pkl')>🟡 Sedang Menjalani PKL / Prakerin</option>
                            <option value="tidak_tersedia" @selected($talenta->status_ketersediaan === 'tidak_tersedia')>⚪ Belum Tersedia / Fokus Pembelajaran</option>
                        </select>
                    </div>

                    <div>
                        <label class="block text-xs font-bold text-slate-700 dark:text-slate-300 mb-2">Peluang yang Dicari</label>
                        @php
                            $selectedPeluang = $talenta->peluang_dicari ?? [];
                            $peluangOptions = [
                                'PKL / Prakerin',
                                'Magang Industri',
                                'Kerja Penuh Waktu',
                                'Kerja Paruh Waktu',
                                'Proyek Lepas (Freelance)',
                            ];
                        @endphp
                        <div class="space-y-1.5">
                            @foreach ($peluangOptions as $opt)
                                <label class="flex items-center gap-2 text-xs text-slate-700 dark:text-slate-300 cursor-pointer">
                                    <input type="checkbox" name="peluang_dicari[]" value="{{ $opt }}"
                                           @checked(in_array($opt, $selectedPeluang, true))
                                           class="rounded border-slate-300 text-teal-600 focus:ring-teal-500">
                                    <span>{{ $opt }}</span>
                                </label>
                            @endforeach
                        </div>
                    </div>

                    <x-input name="keahlian_raw" label="Daftar Keahlian (Pisahkan dengan koma)"
                             :value="implode(', ', $talenta->keahlian ?? [])"
                             placeholder="Contoh: Laravel, Tailwind CSS, Vue.js, Figma, MySQL"
                             hint="Ketik skill Anda dipisahkan tanda koma (,)" />

                    <x-input name="minat" label="Minat / Hobi Spesifik" :value="$talenta->minat"
                             placeholder="Contoh: Cloud Architecture, Desain 3D, IoT" />

                    <x-input name="portofolio_url" label="Website Portofolio Pribadi" :value="$talenta->portofolio_url"
                             placeholder="https://namasaya.dev" />

                    <x-input name="github" label="Username GitHub" :value="$talenta->github"
                             placeholder="username_github" />

                    <x-input name="linkedin" label="URL / Username LinkedIn" :value="$talenta->linkedin"
                             placeholder="https://linkedin.com/in/..." />

                    <x-button type="submit" class="w-full" icon="save">Simpan Profil Talenta</x-button>
                </form>
            </x-card>
        </div>

        {{-- Daftar Karya Portofolio & Sertifikat --}}
        <div class="lg:col-span-2 space-y-6">
            {{-- Kartu Sertifikat Siswa --}}
            <x-card>
                <div class="flex items-center justify-between mb-4">
                    <div>
                        <h3 class="font-bold text-slate-900 dark:text-white flex items-center gap-2">
                            <i data-lucide="award" class="size-4 text-amber-500"></i>
                            <span>Sertifikasi & Lisensi Keahlian ({{ $sertifikats->count() }})</span>
                        </h3>
                        <p class="text-xs text-slate-500">Sertifikat kompetensi LSP-P1/BNSP, pelatihan industri Dicoding/Cisco, dan bahasa.</p>
                    </div>
                    <a href="{{ route('siswa.sertifikat.index') }}"
                       class="inline-flex items-center gap-1.5 rounded-xl bg-teal-50 px-3 py-1.5 text-xs font-bold text-teal-700 hover:bg-teal-100 dark:bg-teal-950/60 dark:text-teal-300">
                        <span>Kelola Sertifikat</span>
                        <i data-lucide="arrow-right" class="size-3.5"></i>
                    </a>
                </div>

                @if ($sertifikats->isNotEmpty())
                    <div class="grid gap-3 sm:grid-cols-2">
                        @foreach ($sertifikats->take(4) as $sertifikat)
                            <div class="flex items-start justify-between rounded-xl border border-slate-100 bg-slate-50/70 p-3.5 dark:border-slate-800 dark:bg-slate-900/60">
                                <div class="min-w-0 pr-2">
                                    <span class="inline-block rounded-md px-2 py-0.5 text-[10px] font-bold {{ $sertifikat->badgeClass() }}">
                                        {{ $sertifikat->jenisLabel() }}
                                    </span>
                                    <h4 class="font-display mt-1 text-xs font-bold text-slate-900 truncate dark:text-white">{{ $sertifikat->nama }}</h4>
                                    <p class="text-[11px] text-slate-500 truncate">{{ $sertifikat->penerbit }}</p>
                                </div>
                                <span class="shrink-0 text-[10px] font-bold {{ $sertifikat->isVerified() ? 'text-emerald-600' : ($sertifikat->isRejected() ? 'text-rose-600' : 'text-amber-600') }}">
                                    {{ $sertifikat->isVerified() ? 'Terverifikasi' : ($sertifikat->isRejected() ? 'Ditolak' : 'Menunggu') }}
                                </span>
                            </div>
                        @endforeach
                    </div>
                    @if ($sertifikats->count() > 4)
                        <div class="mt-3 text-right">
                            <a href="{{ route('siswa.sertifikat.index') }}" class="text-xs font-bold text-teal-600 hover:underline">
                                Lihat {{ $sertifikats->count() - 4 }} sertifikat lainnya &rarr;
                            </a>
                        </div>
                    @endif
                @else
                    <div class="rounded-xl border border-dashed border-slate-200 p-6 text-center dark:border-slate-800">
                        <i data-lucide="award" class="mx-auto size-8 text-slate-300"></i>
                        <p class="mt-2 text-xs font-medium text-slate-600 dark:text-slate-300">Belum ada sertifikasi yang diunggah.</p>
                        <p class="text-[11px] text-slate-400">Unggah sertifikat LSP-P1, Dicoding, atau pelatihan Anda untuk diverifikasi guru.</p>
                        <a href="{{ route('siswa.sertifikat.index') }}" class="mt-3 inline-flex items-center gap-1 text-xs font-bold text-teal-600 hover:underline">
                            <i data-lucide="plus" class="size-3"></i>
                            <span>Unggah Sertifikat Pertama</span>
                        </a>
                    </div>
                @endif
            </x-card>
            <x-card>
                <div class="mb-4 flex items-center justify-between">
                    <h3 class="font-bold text-slate-900 dark:text-white">Karya & Proyek Saya ({{ $talenta->karyas->count() }})</h3>
                </div>

                @if ($talenta->karyas->isNotEmpty())
                    <div class="grid gap-4 sm:grid-cols-2">
                        @foreach ($talenta->karyas as $karya)
                            <div class="relative overflow-hidden rounded-xl border border-slate-100 bg-slate-50 p-4 dark:border-slate-800 dark:bg-slate-900">
                                <div class="absolute right-3 top-3">
                                    <form method="POST" action="{{ route('siswa.talenta.karya.destroy', $karya) }}"
                                          data-confirm="Hapus karya {{ $karya->judul }}?" data-confirm-ok="Ya, hapus">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="grid size-7 place-items-center rounded-lg bg-red-100 text-red-600 hover:bg-red-200 dark:bg-red-950/60 dark:text-red-400" title="Hapus karya">
                                            <i data-lucide="trash-2" class="size-3.5"></i>
                                        </button>
                                    </form>
                                </div>

                                @if ($karya->gambar)
                                    <img src="{{ Storage::url($karya->gambar) }}" alt="{{ $karya->judul }}" class="mb-3 h-36 w-full rounded-lg object-cover">
                                @endif
                                <h4 class="font-bold text-slate-900 dark:text-white pr-8">{{ $karya->judul }}</h4>
                                @if ($karya->deskripsi)
                                    <p class="mt-1 text-xs text-slate-600 dark:text-slate-400">{{ $karya->deskripsi }}</p>
                                @endif
                                @if ($karya->link)
                                    <a href="{{ $karya->link }}" target="_blank" class="mt-2 inline-flex items-center gap-1 text-xs font-semibold text-teal-600 hover:underline">
                                        <i data-lucide="external-link" class="size-3"></i> Tautan Proyek
                                    </a>
                                @endif
                            </div>
                        @endforeach
                    </div>
                @else
                    <div class="py-12 text-center text-slate-400">
                        <i data-lucide="sparkles" class="mx-auto mb-3 size-10 text-slate-300"></i>
                        <p class="font-medium text-slate-600 dark:text-slate-300">Belum ada karya portofolio yang diunggah.</p>
                        <p class="text-xs text-slate-400">Pamerkan aplikasi, desain, proyek tugas, atau website yang pernah Anda buat!</p>
                    </div>
                @endif
            </x-card>
        </div>
    </div>

    {{-- Modal Tambah Karya --}}
    <x-modal name="modal-tambah-karya" title="Tambah Karya Portofolio Baru" maxWidth="lg">
        <form method="POST" action="{{ route('siswa.talenta.karya.store') }}" enctype="multipart/form-data" class="space-y-4">
            @csrf

            <x-input name="judul" label="Judul Karya / Proyek" required placeholder="Contoh: Sistem Informasi Kasir POS Berbasis Web" />

            <x-textarea name="deskripsi" label="Deskripsi Singkat Karya" rows="3"
                        placeholder="Teknologi yang dipakai, fitur unggulan, atau peran Anda dalam pembuatan." />

            <x-input name="link" label="Tautan / Demo Proyek (Opsional)" placeholder="https://github.com/..." />

            <x-input name="gambar" type="file" label="Tangkapan Layar / Screenshot Karya (Opsional)" accept="image/*" />

            <div class="flex justify-end gap-2 pt-2">
                <x-button type="button" variant="outline" @click="$dispatch('close-modal', 'modal-tambah-karya')">Batal</x-button>
                <x-button type="submit" icon="plus">Simpan Karya</x-button>
            </div>
        </form>
    </x-modal>
</x-layouts.app>

