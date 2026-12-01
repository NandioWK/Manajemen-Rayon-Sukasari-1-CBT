<x-layouts.app title="Detail Jurnal Bimbingan" :breadcrumbs="['Jurnal Bimbingan' => route($panel . '.jurnal.index'), 'Detail']">
    <x-slot:header>
        <div>
            <h1 class="font-display text-2xl font-extrabold text-brand dark:text-white">Detail Sesi Bimbingan</h1>
            <p class="text-sm text-slate-500">Informasi lengkap catatan pendampingan siswa Rayon Sukasari 1.</p>
        </div>
        <div class="flex flex-wrap items-center gap-2">
            @if ($jurnal->siswa)
                <x-button :href="route($panel . '.jurnal.pdf-siswa', $jurnal->siswa)" variant="outline" icon="file-text">PDF Siswa</x-button>
            @endif
            <x-button :href="route($panel . '.jurnal.edit', $jurnal)" variant="secondary" icon="pencil">Ubah</x-button>
            <x-button :href="route($panel . '.jurnal.index')" variant="outline" icon="arrow-left">Kembali</x-button>
        </div>
    </x-slot:header>

    <div class="grid gap-6 md:grid-cols-3">
        {{-- Info Siswa & Sesi --}}
        <x-card class="space-y-4">
            <h3 class="text-sm font-bold uppercase tracking-wider text-slate-400">Informasi Bimbingan</h3>
            <div class="space-y-3 text-sm">
                <div>
                    <span class="block text-xs text-slate-500">Nama Siswa:</span>
                    <span class="font-bold text-slate-900 dark:text-white">{{ $jurnal->siswa?->name }}</span>
                    <span class="block text-xs text-slate-400">NIS: {{ $jurnal->siswa?->nis ?? '-' }} · {{ $jurnal->siswa?->rombel?->nama ?? '-' }}</span>
                </div>
                <div>
                    <span class="block text-xs text-slate-500">Guru Pembimbing:</span>
                    <span class="font-semibold text-slate-900 dark:text-white">{{ $jurnal->guru?->name ?? '—' }}</span>
                </div>
                <div>
                    <span class="block text-xs text-slate-500">Tanggal Sesi:</span>
                    <span class="font-semibold text-slate-900 dark:text-white">{{ $jurnal->tanggal->translatedFormat('l, d F Y') }}</span>
                </div>
                <div>
                    <span class="block text-xs text-slate-500">Status Penanganan:</span>
                    @php
                        $map = [
                            'open'    => 'bg-amber-100 text-amber-800 dark:bg-amber-950 dark:text-amber-300',
                            'selesai' => 'bg-emerald-100 text-emerald-800 dark:bg-emerald-950 dark:text-emerald-300',
                        ];
                    @endphp
                    <span class="inline-flex rounded-full px-2.5 py-0.5 text-xs font-bold {{ $map[$jurnal->status] ?? 'bg-slate-100 text-slate-700' }}">
                        {{ $jurnal->status === 'open' ? 'Dalam Pembinaan' : 'Selesai' }}
                    </span>
                </div>
                <div>
                    <span class="block text-xs text-slate-500">Akses Siswa:</span>
                    <span class="text-xs font-semibold {{ $jurnal->is_private ? 'text-rose-600' : 'text-emerald-600' }}">
                        {{ $jurnal->is_private ? 'Rahasia (Hanya Guru & Admin)' : 'Bisa Dibaca Siswa Bersangkutan' }}
                    </span>
                </div>
            </div>
        </x-card>

        {{-- Isi Jurnal --}}
        <div class="space-y-6 md:col-span-2">
            <x-card class="space-y-4">
                <div>
                    <h3 class="text-xs font-bold uppercase tracking-wider text-slate-400">Topik Bimbingan</h3>
                    <h2 class="text-xl font-bold text-slate-900 dark:text-white">{{ $jurnal->topik }}</h2>
                </div>

                <div class="border-t border-slate-100 pt-4 dark:border-slate-800">
                    <h4 class="text-xs font-bold uppercase tracking-wider text-slate-500">Uraian Masalah / Kondisi</h4>
                    <p class="mt-1 whitespace-pre-line text-sm text-slate-700 dark:text-slate-300">{{ $jurnal->masalah }}</p>
                </div>

                @if ($jurnal->solusi)
                    <div class="border-t border-slate-100 pt-4 dark:border-slate-800">
                        <h4 class="text-xs font-bold uppercase tracking-wider text-slate-500">Solusi / Kesepakatan</h4>
                        <p class="mt-1 whitespace-pre-line text-sm text-slate-700 dark:text-slate-300">{{ $jurnal->solusi }}</p>
                    </div>
                @endif

                @if ($jurnal->tindak_lanjut)
                    <div class="border-t border-slate-100 pt-4 dark:border-slate-800">
                        <h4 class="text-xs font-bold uppercase tracking-wider text-slate-500">Rencana Tindak Lanjut</h4>
                        <p class="mt-1 whitespace-pre-line text-sm text-slate-700 dark:text-slate-300">{{ $jurnal->tindak_lanjut }}</p>
                    </div>
                @endif
            </x-card>
        </div>
    </div>
</x-layouts.app>

