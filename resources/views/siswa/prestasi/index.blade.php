<x-layouts.app title="Prestasi Saya" :breadcrumbs="['Konten Publik' => null, 'Prestasi Saya']">
    <x-slot:header>
        <div>
            <h1 class="font-display text-2xl font-extrabold text-brand dark:text-white">Daftar Prestasi & Kejuaraan Saya</h1>
            <p class="text-sm text-slate-500">Ajukan sertifikat juara atau kompetisi yang pernah Anda raih untuk diverifikasi guru pembimbing.</p>
        </div>
        <div class="flex items-center gap-2">
            <x-button :href="route('siswa.prestasi.create')" icon="plus">Ajukan Prestasi Baru</x-button>
        </div>
    </x-slot:header>

    {{-- Stats Cards --}}
    <div class="grid gap-4 sm:grid-cols-3">
        <x-stat-card label="Total Prestasi Diajukan" :value="$stats['total']" icon="trophy" tone="primary" />
        <x-stat-card label="Telah Diverifikasi" :value="$stats['verified']" icon="check-circle" tone="success" />
        <x-stat-card label="Menunggu Validasi Guru" :value="$stats['pending']" icon="clock" tone="warning" />
    </div>

    {{-- Grid List --}}
    <div class="space-y-4">
        @forelse ($prestasis as $item)
            <x-card>
                <div class="flex flex-col gap-4 sm:flex-row sm:items-start sm:justify-between">
                    <div class="space-y-1">
                        <div class="flex flex-wrap items-center gap-2">
                            <span class="inline-flex rounded-md bg-teal-100 px-2 py-0.5 text-xs font-bold text-teal-800 dark:bg-teal-950 dark:text-teal-300">
                                {{ $item->tingkat_label }}
                            </span>
                            <span class="inline-flex rounded-md bg-slate-100 px-2 py-0.5 text-xs font-medium text-slate-600 dark:bg-slate-800 dark:text-slate-300">
                                {{ $item->kategori === 'non_akademik' ? 'Non-Akademik' : 'Akademik' }}
                            </span>
                            <span class="text-xs text-slate-400">
                                {{ $item->tanggal->translatedFormat('d F Y') }}
                            </span>
                        </div>
                        <h3 class="text-lg font-bold text-slate-900 dark:text-white">{{ $item->judul }}</h3>
                        <p class="text-sm font-semibold text-teal-600 dark:text-teal-400">{{ $item->peringkat }}</p>
                        <p class="text-xs text-slate-500">Diselenggarakan oleh: <strong>{{ $item->penyelenggara }}</strong></p>
                    </div>

                    <div class="flex items-center gap-2">
                        <span class="inline-flex rounded-full px-3 py-1 text-xs font-bold {{ $item->status_verifikasi->badgeClass() }}">
                            {{ $item->status_verifikasi->label() }}
                        </span>

                        @if ($item->sertifikat_url)
                            <a href="{{ $item->sertifikat_url }}" target="_blank"
                               class="inline-flex items-center gap-1.5 rounded-lg border border-slate-200 bg-white px-3 py-1.5 text-xs font-medium text-slate-700 shadow-sm transition hover:bg-slate-50 dark:border-slate-700 dark:bg-slate-800 dark:text-slate-200">
                                <i data-lucide="file-text" class="size-3.5"></i>
                                Sertifikat
                            </a>
                        @endif
                    </div>
                </div>
            </x-card>
        @empty
            <x-card>
                <div class="py-12 text-center text-slate-400">
                    <i data-lucide="trophy" class="mx-auto mb-3 size-10 text-slate-300"></i>
                    <p class="font-medium text-slate-600 dark:text-slate-300">Belum ada prestasi yang Anda ajukan.</p>
                    <p class="text-xs text-slate-400">Pernah menjuarai lomba, olimpiade, atau kejuaraan? Ajukan sekarang!</p>
                </div>
            </x-card>
        @endforelse

        @if ($prestasis->hasPages())
            <div class="pt-2">
                {{ $prestasis->links() }}
            </div>
        @endif
    </div>
</x-layouts.app>

