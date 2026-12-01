<x-layouts.app title="Poin Kedisiplinan Saya" :breadcrumbs="['Disiplin' => null, 'Poin Saya']">
    <x-slot:header>
        <div>
            <h1 class="font-display text-2xl font-extrabold text-brand dark:text-white">Poin Kedisiplinan & Apresiasi Saya</h1>
            <p class="text-sm text-slate-500">Pantau rekam jejak kedisiplinan dan apresiasi prestasi karakter Anda di Rayon Sukasari 1.</p>
        </div>
    </x-slot:header>

    {{-- Stats Cards --}}
    <div class="grid gap-4 sm:grid-cols-3">
        <x-stat-card label="Poin Bersih Saya" :value="($netPoin >= 0 ? '+' : '') . $netPoin" icon="scale" :tone="$netPoin >= 0 ? 'success' : 'danger'" />
        <x-stat-card label="Total Poin Apresiasi" :value="'+' . $totalApresiasi" icon="award" tone="success" />
        <x-stat-card label="Total Poin Pelanggaran" :value="'-' . $totalPelanggaran" icon="alert-triangle" tone="warning" />
    </div>

    {{-- Point History --}}
    <x-card>
        <h3 class="mb-4 text-base font-bold text-slate-900 dark:text-white">Riwayat Poin Karakter</h3>
        <div class="overflow-x-auto">
            <table class="w-full text-left text-sm">
                <thead class="border-b border-slate-200 bg-slate-50 font-semibold text-slate-700 dark:border-slate-800 dark:bg-slate-800 dark:text-slate-200">
                    <tr>
                        <th class="px-4 py-3">Tanggal</th>
                        <th class="px-4 py-3">Jenis</th>
                        <th class="px-4 py-3">Perihal / Keterangan</th>
                        <th class="px-4 py-3">Kategori</th>
                        <th class="px-4 py-3 text-right">Poin</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100 dark:divide-slate-800">
                    @forelse ($riwayat as $item)
                        @php
                            $isApresiasi = $item->type->value === 'prestasi';
                        @endphp
                        <tr class="hover:bg-slate-50 dark:hover:bg-slate-800/50">
                            <td class="whitespace-nowrap px-4 py-3 text-slate-600 dark:text-slate-300">
                                {{ $item->created_at->translatedFormat('d M Y') }}
                            </td>
                            <td class="px-4 py-3">
                                <span class="inline-flex rounded-full px-2.5 py-0.5 text-xs font-bold {{ $isApresiasi ? 'bg-emerald-100 text-emerald-800 dark:bg-emerald-950 dark:text-emerald-300' : 'bg-rose-100 text-rose-800 dark:bg-rose-950 dark:text-rose-300' }}">
                                    {{ $isApresiasi ? 'Apresiasi' : 'Pelanggaran' }}
                                </span>
                            </td>
                            <td class="px-4 py-3">
                                <span class="font-medium text-slate-800 dark:text-slate-200">{{ $item->title }}</span>
                                @if ($item->description)
                                    <p class="text-xs text-slate-500">{{ $item->description }}</p>
                                @endif
                            </td>
                            <td class="px-4 py-3 text-slate-600 dark:text-slate-300">
                                {{ $item->kategori?->nama ?? 'Umum' }}
                            </td>
                            <td class="whitespace-nowrap px-4 py-3 text-right font-mono font-bold {{ $isApresiasi ? 'text-emerald-600 dark:text-emerald-400' : 'text-rose-600 dark:text-rose-400' }}">
                                {{ $isApresiasi ? '+' : '-' }}{{ $item->point_value }}
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5" class="py-8 text-center text-slate-400">Belum ada catatan poin untuk Anda. Pertahankan kedisiplinan!</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        @if ($riwayat->hasPages())
            <div class="mt-4 border-t border-slate-100 pt-3 dark:border-slate-800">
                {{ $riwayat->links() }}
            </div>
        @endif
    </x-card>
</x-layouts.app>

