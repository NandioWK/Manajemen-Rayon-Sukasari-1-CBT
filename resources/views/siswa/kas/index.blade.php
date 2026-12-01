<x-layouts.app title="Uang Kas Rayon" :breadcrumbs="['Keuangan' => null, 'Uang Kas Rayon']">
    <x-slot:header>
        <div>
            <h1 class="font-display text-2xl font-extrabold text-brand dark:text-white">Transparansi Kas Rayon Sukasari 1</h1>
            <p class="text-sm text-slate-500">Informasi saldo kas bersama dan catatan pemasukan serta pengeluaran rayon kita.</p>
        </div>
    </x-slot:header>

    {{-- Stats Cards --}}
    <div class="grid gap-4 sm:grid-cols-3">
        <x-stat-card label="Saldo Kas Rayon Saat Ini" :value="'Rp ' . number_format($saldo, 0, ',', '.')" icon="wallet" tone="primary" />
        <x-stat-card label="Total Kas Masuk" :value="'Rp ' . number_format($totalMasuk, 0, ',', '.')" icon="arrow-down-left" tone="success" />
        <x-stat-card label="Total Pengeluaran Rayon" :value="'Rp ' . number_format($totalKeluar, 0, ',', '.')" icon="arrow-up-right" tone="warning" />
    </div>

    {{-- Transaction History --}}
    <x-card>
        <h3 class="mb-4 text-base font-bold text-slate-900 dark:text-white">Riwayat Transaksi Kas Rayon</h3>
        <div class="overflow-x-auto">
            <table class="w-full text-left text-sm">
                <thead class="border-b border-slate-200 bg-slate-50 font-semibold text-slate-700 dark:border-slate-800 dark:bg-slate-800 dark:text-slate-200">
                    <tr>
                        <th class="px-4 py-3">Tanggal</th>
                        <th class="px-4 py-3">Jenis</th>
                        <th class="px-4 py-3">Kategori</th>
                        <th class="px-4 py-3">Keterangan</th>
                        <th class="px-4 py-3 text-right">Nominal</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100 dark:divide-slate-800">
                    @forelse ($riwayat as $item)
                        @php
                            $isIn = $item->type->value === 'masuk';
                        @endphp
                        <tr class="hover:bg-slate-50 dark:hover:bg-slate-800/50">
                            <td class="whitespace-nowrap px-4 py-3 text-slate-600 dark:text-slate-300">
                                {{ $item->date->translatedFormat('d M Y') }}
                            </td>
                            <td class="px-4 py-3">
                                <span class="inline-flex rounded-full px-2.5 py-0.5 text-xs font-bold {{ $isIn ? 'bg-emerald-100 text-emerald-800 dark:bg-emerald-950 dark:text-emerald-300' : 'bg-rose-100 text-rose-800 dark:bg-rose-950 dark:text-rose-300' }}">
                                    {{ $isIn ? 'Pemasukan' : 'Pengeluaran' }}
                                </span>
                            </td>
                            <td class="px-4 py-3 font-medium text-slate-700 dark:text-slate-200">
                                {{ $item->kategori?->nama ?? '—' }}
                            </td>
                            <td class="px-4 py-3 text-slate-600 dark:text-slate-300">
                                {{ $item->description }}
                            </td>
                            <td class="whitespace-nowrap px-4 py-3 text-right font-mono font-semibold {{ $isIn ? 'text-emerald-600 dark:text-emerald-400' : 'text-rose-600 dark:text-rose-400' }}">
                                {{ $isIn ? '+' : '-' }}Rp {{ number_format($item->amount, 0, ',', '.') }}
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5" class="py-8 text-center text-slate-400">Belum ada riwayat transaksi kas rayon.</td>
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

