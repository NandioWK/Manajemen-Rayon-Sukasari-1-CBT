@php $q = ['rayon_id' => $rayonId, 'bulan' => $bulan->format('Y-m'), 'rombel_id' => $rombelId]; @endphp
<x-layouts.app title="Rekap Absensi" :breadcrumbs="['Absensi' => route($panel.'.absensi.index'), 'Rekap']">
    <x-slot:header>
        <div>
            <h1 class="font-display text-2xl font-extrabold text-brand dark:text-white">Rekap Absensi {{ $bulan->translatedFormat('F Y') }}</h1>
            <p class="text-sm text-slate-500">Persentase kehadiran dihitung dari hari efektif sampai hari ini. Target {{ $target }}%.</p>
        </div>
        <div class="flex gap-2">
            <x-button :href="route($panel.'.absensi.export', $q + ['format' => 'xlsx'])" variant="outline" icon="file-spreadsheet">Excel</x-button>
            <x-button :href="route($panel.'.absensi.export', $q + ['format' => 'pdf'])" variant="outline" icon="file-text">PDF</x-button>
        </div>
    </x-slot:header>

    <x-card :padding="false">
        <form method="GET" class="grid gap-3 border-b border-slate-100 p-4 sm:grid-cols-4 dark:border-slate-800">
            @if ($rayons->count() > 1)
                <x-select name="rayon_id" :options="$rayons->pluck('name', 'id')->all()" :selected="$rayonId" onchange="this.form.submit()" />
            @else
                <input type="hidden" name="rayon_id" value="{{ $rayonId }}">
            @endif
            <x-input name="bulan" type="month" :value="$bulan->format('Y-m')" onchange="this.form.submit()" />
            <x-select name="rombel_id" placeholder="Semua rombel" :options="$rombels->pluck('nama', 'id')->all()" :selected="$rombelId" onchange="this.form.submit()" />
        </form>

        @if ($rekap->isEmpty())
            <x-empty-state icon="users" title="Tidak ada data" />
        @else
            <x-table>
                <x-slot:head>
                    <tr><th>Siswa</th><th class="text-center">Hadir</th><th class="text-center">Terlambat</th><th class="text-center">Sakit</th><th class="text-center">Izin</th><th class="text-center">Alpa</th><th>Kehadiran</th><th></th></tr>
                </x-slot:head>
                @foreach ($rekap as $r)
                    <tr>
                        <td><p class="font-semibold">{{ $r['user']->name }}</p><p class="text-xs text-slate-500">{{ $r['user']->rombel?->nama }}</p></td>
                        <td class="text-center">{{ $r['hadir'] }}</td>
                        <td class="text-center">{{ $r['terlambat'] }}</td>
                        <td class="text-center">{{ $r['sakit'] }}</td>
                        <td class="text-center">{{ $r['izin'] }}</td>
                        <td class="text-center font-semibold {{ $r['alpa'] >= 3 ? 'text-danger' : '' }}">{{ $r['alpa'] }}</td>
                        <td class="min-w-40">
                            <div class="flex items-center gap-2">
                                <div class="h-2 flex-1 overflow-hidden rounded-full bg-slate-100 dark:bg-slate-800">
                                    <div class="h-full rounded-full {{ $r['persen'] >= $target ? 'bg-success' : ($r['persen'] >= 75 ? 'bg-amber-500' : 'bg-danger') }}" style="width: {{ min(100, $r['persen']) }}%"></div>
                                </div>
                                <span class="w-12 text-right text-xs font-bold">{{ $r['persen'] }}%</span>
                            </div>
                        </td>
                        <td class="text-right"><a href="{{ route($panel.'.absensi.rekap', $q + ['user_id' => $r['user']->id]) }}#heatmap" class="text-xs font-semibold text-brand-600 hover:underline">Heatmap</a></td>
                    </tr>
                @endforeach
            </x-table>
        @endif
    </x-card>

    @if ($selected)
        <div id="heatmap">
            <x-card :title="'Heatmap kehadiran — '.$selected->name" :subtitle="$bulan->translatedFormat('F Y')">
                <div class="mx-auto max-w-md">@include('manage.absensi._heatmap', ['bulan' => $bulan, 'records' => $records])</div>
            </x-card>
        </div>
    @endif
</x-layouts.app>
