<x-layouts.app title="Jurnal Bimbingan Saya" :breadcrumbs="['Disiplin' => null, 'Jurnal Bimbingan']">
    <x-slot:header>
        <div>
            <h1 class="font-display text-2xl font-extrabold text-brand dark:text-white">Jurnal Bimbingan & Pendampingan Saya</h1>
            <p class="text-sm text-slate-500">Catatan arahan, solusi, dan hasil bimbingan bersama guru pembimbing Rayon Sukasari 1.</p>
        </div>
    </x-slot:header>

    {{-- Stats Cards --}}
    <div class="grid gap-4 sm:grid-cols-2">
        <x-stat-card label="Total Sesi Bimbingan" :value="$stats['total']" icon="notebook-pen" tone="primary" />
        <x-stat-card label="Tuntas / Diselesaikan" :value="$stats['selesai']" icon="check-circle" tone="success" />
    </div>

    {{-- History List --}}
    <div class="space-y-4">
        @forelse ($riwayat as $jurnal)
            <x-card>
                <div class="flex flex-wrap items-start justify-between gap-2 border-b border-slate-100 pb-3 dark:border-slate-800">
                    <div>
                        <span class="text-xs font-semibold text-slate-400">{{ $jurnal->tanggal->translatedFormat('l, d F Y') }}</span>
                        <h3 class="text-lg font-bold text-slate-900 dark:text-white">{{ $jurnal->topik }}</h3>
                        <span class="text-xs text-slate-500">Guru Pembimbing: <strong class="text-slate-700 dark:text-slate-300">{{ $jurnal->guru?->name ?? '—' }}</strong></span>
                    </div>
                    @php
                        $map = [
                            'open'    => 'bg-amber-100 text-amber-800 dark:bg-amber-950 dark:text-amber-300',
                            'terbuka' => 'bg-rose-100 text-rose-800 dark:bg-rose-950 dark:text-rose-300',
                            'proses'  => 'bg-amber-100 text-amber-800 dark:bg-amber-950 dark:text-amber-300',
                            'selesai' => 'bg-emerald-100 text-emerald-800 dark:bg-emerald-950 dark:text-emerald-300',
                        ];
                    @endphp
                    <span class="inline-flex rounded-full px-2.5 py-0.5 text-xs font-bold {{ $map[$jurnal->status] ?? 'bg-slate-100 text-slate-700' }}">
                        {{ $jurnal->status === 'open' ? 'Dalam Pantauan' : ucfirst($jurnal->status) }}
                    </span>
                </div>

                <div class="mt-4 space-y-3 text-sm">
                    @if ($jurnal->solusi)
                        <div>
                            <h4 class="text-xs font-bold uppercase tracking-wider text-teal-600 dark:text-teal-400">Solusi & Arahan Pembimbing:</h4>
                            <p class="mt-1 text-slate-700 dark:text-slate-300">{{ $jurnal->solusi }}</p>
                        </div>
                    @endif

                    @if ($jurnal->tindak_lanjut)
                        <div>
                            <h4 class="text-xs font-bold uppercase tracking-wider text-slate-400">Tindak Lanjut / Target:</h4>
                            <p class="mt-1 text-slate-600 dark:text-slate-400">{{ $jurnal->tindak_lanjut }}</p>
                        </div>
                    @endif
                </div>
            </x-card>
        @empty
            <x-card>
                <div class="py-8 text-center text-slate-400">
                    <i data-lucide="notebook-pen" class="mx-auto mb-2 size-8 text-slate-300"></i>
                    <p>Belum ada catatan jurnal bimbingan untuk Anda.</p>
                </div>
            </x-card>
        @endforelse

        @if ($riwayat->hasPages())
            <div class="pt-2">
                {{ $riwayat->links() }}
            </div>
        @endif
    </div>
</x-layouts.app>

