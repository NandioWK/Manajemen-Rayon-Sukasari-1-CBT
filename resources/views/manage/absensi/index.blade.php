<x-layouts.app title="Absensi" :breadcrumbs="['Absensi']">
    <x-slot:header>
        <div>
            <h1 class="font-display text-2xl font-extrabold text-brand dark:text-white">Absensi</h1>
            <p class="text-sm text-slate-500">Input manual massal. Upload surat untuk status sakit/izin.</p>
        </div>
        <div class="flex flex-wrap gap-2">
            @if ($panel !== 'pengurus')
                <x-button :href="route($panel.'.absensi.rekap', ['rayon_id' => $rayonId])" variant="outline" icon="chart-no-axes-column">Rekap</x-button>
            @endif
        </div>
    </x-slot:header>

    <x-card :padding="false">
        <form method="GET" action="{{ route($panel.'.absensi.index') }}" class="grid gap-3 border-b border-slate-100 p-4 sm:grid-cols-4 dark:border-slate-800">
            @if ($rayons->count() > 1)
                <x-select name="rayon_id" :options="$rayons->pluck('name', 'id')->all()" :selected="$rayonId" onchange="this.form.submit()" />
            @else
                <input type="hidden" name="rayon_id" value="{{ $rayonId }}">
            @endif
            <x-input name="date" type="date" :value="$tanggal" :max="today()->toDateString()" onchange="this.form.submit()" />
            <x-select name="rombel_id" placeholder="Semua rombel" :options="$rombels->pluck('nama', 'id')->all()" :selected="$rombelId" onchange="this.form.submit()" />
        </form>

        @if ($siswas->isEmpty())
            <x-empty-state icon="users" title="Tidak ada siswa" description="Belum ada siswa aktif pada rayon/rombel ini." />
        @else
            <form method="POST" action="{{ route($panel.'.absensi.store') }}" enctype="multipart/form-data"
                  x-data="{ rows: {}, setAll(v) { document.querySelectorAll('input[type=radio][value=' + v + ']').forEach(r => { r.checked = true; r.dispatchEvent(new Event('change', { bubbles: true })); }); } }">
                @csrf
                <input type="hidden" name="date" value="{{ $tanggal }}">
                <input type="hidden" name="rayon_id" value="{{ $rayonId }}">

                @if ($errors->any())
                    <div class="p-4"><x-alert variant="danger" :dismissible="false">
                        <ul class="list-inside list-disc">@foreach ($errors->all() as $e)<li>{{ $e }}</li>@endforeach</ul>
                    </x-alert></div>
                @endif

                <div class="flex flex-wrap items-center justify-between gap-2 px-4 py-3">
                    <p class="text-sm text-slate-500">{{ $siswas->count() }} siswa · {{ \Carbon\Carbon::parse($tanggal)->translatedFormat('l, d F Y') }}</p>
                    <div class="flex gap-2">
                        <x-button type="button" size="sm" variant="secondary" @click="setAll('hadir')">Semua Hadir</x-button>
                        <x-button type="button" size="sm" variant="outline" @click="setAll('alpa')">Semua Alpa</x-button>
                    </div>
                </div>

                <div class="overflow-x-auto">
                    <table class="min-w-full text-sm">
                        <thead class="border-y border-slate-100 bg-slate-50 text-xs uppercase tracking-wider text-slate-500 dark:border-slate-800 dark:bg-slate-800/50">
                            <tr>
                                <th class="px-4 py-3 text-left">Siswa</th>
                                @foreach (['hadir' => 'Hadir', 'terlambat' => 'Terlambat', 'sakit' => 'Sakit', 'izin' => 'Izin', 'alpa' => 'Alpa'] as $k => $l)
                                    <th class="px-2 py-3 text-center">{{ $l }}</th>
                                @endforeach
                                <th class="px-4 py-3 text-left">Catatan / Surat</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-slate-100 dark:divide-slate-800">
                            @foreach ($siswas as $s)
                                @php $cur = old('status.'.$s->id, $existing->get($s->id)?->status->value ?? 'hadir'); @endphp
                                <tr x-data="{ st: '{{ $cur }}' }">
                                    <td class="px-4 py-2.5">
                                        <p class="font-semibold">{{ $s->name }}</p>
                                        <p class="text-xs text-slate-500">{{ $s->username }} · {{ $s->rombel?->nama }}</p>
                                    </td>
                                    @foreach (['hadir', 'terlambat', 'sakit', 'izin', 'alpa'] as $k)
                                        <td class="px-2 py-2.5 text-center">
                                            <input type="radio" name="status[{{ $s->id }}]" value="{{ $k }}" x-model="st" @checked($cur === $k)
                                                   class="size-4 border-slate-300 text-brand focus:ring-brand-500" aria-label="{{ ucfirst($k) }} - {{ $s->name }}">
                                        </td>
                                    @endforeach
                                    <td class="px-4 py-2.5">
                                        <div class="flex flex-wrap items-center gap-2">
                                            <input type="text" name="note[{{ $s->id }}]" value="{{ old('note.'.$s->id, $existing->get($s->id)?->note) }}" placeholder="Catatan"
                                                   class="w-40 rounded-lg border border-slate-300 px-2.5 py-1.5 text-xs dark:border-slate-600 dark:bg-slate-800">
                                            <label x-show="st === 'sakit' || st === 'izin'" x-cloak class="cursor-pointer rounded-lg bg-brand-50 px-2.5 py-1.5 text-xs font-semibold text-brand-600">
                                                <i data-lucide="paperclip" class="inline size-3.5"></i> Surat
                                                <input type="file" name="proof[{{ $s->id }}]" accept="image/*" class="hidden">
                                            </label>
                                            @if ($existing->get($s->id)?->proof_file)
                                                <a href="{{ \Illuminate\Support\Facades\Storage::disk('public')->url($existing->get($s->id)->proof_file) }}" target="_blank" class="text-xs text-brand-600 underline">lihat surat</a>
                                            @endif
                                        </div>
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>

                <div class="flex justify-end border-t border-slate-100 p-4 dark:border-slate-800">
                    <x-button type="submit" icon="save">Simpan Absensi</x-button>
                </div>
            </form>
        @endif
    </x-card>
</x-layouts.app>
