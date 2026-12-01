<x-layouts.app title="Absensi" :breadcrumbs="['Absensi']">
    <x-slot:header>
        <div>
            <h1 class="font-display text-2xl font-extrabold text-brand dark:text-white">Absensi Saya</h1>
            <p class="text-sm text-slate-500">Pantau kalender kehadiran dan riwayat absensi Anda di Rayon Sukasari 1.</p>
        </div>
    </x-slot:header>

    <div class="grid gap-6 lg:grid-cols-2">
        <x-card title="Status Hari Ini">
            @if ($hariIni)
                <div class="flex flex-col items-center py-6 text-center">
                    <div class="mb-3 grid size-16 place-items-center rounded-full bg-green-100 text-success"><i data-lucide="circle-check" class="size-9"></i></div>
                    <p class="font-display text-lg font-bold">Status absensi hari ini tercatat</p>
                    <x-badge :variant="$hariIni->status->badge()" class="mt-2">{{ ucfirst($hariIni->status->value) }}{{ $hariIni->check_in_time ? ' · '.substr((string) $hariIni->check_in_time, 0, 5) : '' }}</x-badge>
                </div>
            @else
                <x-empty-state icon="calendar-check-2" title="Belum ada catatan absensi hari ini" description="Rekap kehadiran diisi melalui input pembimbing atau sistem Kejar.id." />
            @endif
        </x-card>

        <x-card :title="'Kalender '.$bulan->translatedFormat('F Y')">
            <div class="mx-auto max-w-md">@include('manage.absensi._heatmap', ['bulan' => $bulan, 'records' => $records])</div>
        </x-card>
    </div>

    <x-card title="Riwayat Terakhir" :padding="false">
        @if ($riwayat->isEmpty())
            <x-empty-state icon="calendar-x" title="Belum ada riwayat absensi" />
        @else
            <x-table>
                <x-slot:head><tr><th>Tanggal</th><th>Status</th><th>Jam</th><th>Metode</th></tr></x-slot:head>
                @foreach ($riwayat as $r)
                    <tr>
                        <td>{{ $r->date->translatedFormat('l, d M Y') }}</td>
                        <td><x-badge :variant="$r->status->badge()">{{ ucfirst($r->status->value) }}</x-badge></td>
                        <td>{{ $r->check_in_time ? substr((string) $r->check_in_time, 0, 5) : '—' }}</td>
                        <td class="capitalize">{{ $r->method->value }}</td>
                    </tr>
                @endforeach
            </x-table>
        @endif
    </x-card>
</x-layouts.app>
