@php
    $canManage = $panel !== 'pengurus';
    $canSeeSensitive = $canSeeSensitive ?? $canManage;
    $tabs = ['profil' => 'Profil', 'piket' => 'Piket 5R'];
    if ($canSeeSensitive) {
        $tabs['kas'] = 'Kas';
        $tabs['poin'] = 'Poin';
    }
    if ($canSeeSensitive && ! is_null($jurnal)) { $tabs['jurnal'] = 'Jurnal'; }
    $tabs['prestasi'] = 'Prestasi';
    $poinTone = ['Baik' => 'success', 'Perhatian' => 'warning', 'Kritis' => 'danger'][$siswa->status_poin];

    $profilFields = [
        'Nama lengkap' => $siswa->name,
        'NIS / Username' => $siswa->username,
    ];
    if ($canSeeSensitive) {
        $profilFields['Email'] = $siswa->email;
    }
    $profilFields += [
        'Jenis kelamin' => $siswa->gender?->label() ?? '—',
        'Angkatan' => $siswa->angkatan ?? '—',
        'Rayon' => $siswa->rayon?->name ?? '—',
        'Rombel' => $siswa->rombel?->nama ?? '—',
        'Jurusan' => $siswa->rombel?->jurusan?->nama ?? '—',
    ];
    if ($canSeeSensitive) {
        $profilFields['No. telepon'] = $siswa->phone ?? '—';
        $profilFields['No. WA orang tua'] = $siswa->parent_phone ?? '—';
    }
    $profilFields['Terdaftar'] = $siswa->created_at->translatedFormat('d F Y');
@endphp

<x-layouts.app :title="$siswa->name" :breadcrumbs="['Data Siswa' => route($panel.'.siswa.index'), $siswa->name]">
    <x-slot:header>
        <div class="flex items-center gap-4">
            <x-avatar :user="$siswa" size="lg" />
            <div>
                <h1 class="font-display text-2xl font-extrabold text-brand dark:text-white">{{ $siswa->name }}</h1>
                <p class="text-sm text-slate-500">{{ $siswa->username }} · {{ $siswa->rombel?->nama ?? 'Belum ada rombel' }} · {{ $siswa->rayon?->name ?? '—' }}</p>
                <div class="mt-1.5 flex gap-2">
                    @if ($canSeeSensitive)
                        <x-badge :variant="$poinTone">{{ $siswa->total_poin }} poin · {{ $siswa->status_poin }}</x-badge>
                    @endif
                    <x-badge :variant="$siswa->is_active ? 'success' : 'danger'">{{ $siswa->is_active ? 'Aktif' : 'Nonaktif' }}</x-badge>
                </div>
            </div>
        </div>
        @if ($canManage)
            @can('update', $siswa)
                <x-button :href="route($panel.'.siswa.edit', $siswa)" icon="pencil">Ubah Data</x-button>
            @endcan
        @endif
    </x-slot:header>

    <div x-data="{ tab: window.location.hash.slice(1) || 'profil' }" class="space-y-4">
        <div class="flex gap-1 overflow-x-auto rounded-2xl bg-slate-200/60 p-1 dark:bg-slate-800" role="tablist">
            @foreach ($tabs as $key => $label)
                <button type="button" role="tab" @click="tab = '{{ $key }}'; history.replaceState(null, '', '#{{ $key }}')"
                        :class="tab === '{{ $key }}' ? 'bg-white text-brand shadow-sm dark:bg-slate-900 dark:text-white' : 'text-slate-500 hover:text-brand'"
                        class="whitespace-nowrap rounded-xl px-4 py-2 text-sm font-semibold transition">{{ $label }}</button>
            @endforeach
        </div>

        {{-- PROFIL --}}
        <x-card x-show="tab === 'profil'" title="Profil Siswa">
            <dl class="grid gap-x-8 gap-y-4 text-sm sm:grid-cols-2">
                @foreach ($profilFields as $label => $value)
                    <div class="flex justify-between gap-4 border-b border-slate-100 pb-2 dark:border-slate-800">
                        <dt class="text-slate-500">{{ $label }}</dt>
                        <dd class="text-right font-semibold">{{ $value }}</dd>
                    </div>
                @endforeach
            </dl>
        </x-card>

        {{-- PIKET --}}
        <x-card x-show="tab === 'piket'" x-cloak title="Riwayat Piket 5R" :padding="false">
            @if ($piket->isEmpty())
                <x-empty-state icon="spray-can" title="Belum ada riwayat piket" />
            @else
                <x-table>
                    <x-slot:head><tr><th>Minggu</th><th>Hari</th><th>Area</th><th>Kegiatan Dilakukan</th><th>Status</th></tr></x-slot:head>
                    @foreach ($piket as $p)
                        <tr>
                            <td>{{ $p->week_start->translatedFormat('d M Y') }}</td>
                            <td>{{ $p->day->value }}</td>
                            <td>{{ $p->area?->nama ?? '—' }}</td>
                            <td class="max-w-xs truncate text-xs text-slate-600 dark:text-slate-300">{{ $p->ringkasan_kegiatan }}</td>
                            <td><x-badge :variant="$p->status->badge()">{{ $p->status->label() }}</x-badge></td>
                        </tr>
                    @endforeach
                </x-table>
            @endif
        </x-card>

        {{-- KAS --}}
        @if ($canSeeSensitive)
        <x-card x-show="tab === 'kas'" x-cloak title="Riwayat Kas" :padding="false">
            @if ($kas->isEmpty())
                <x-empty-state icon="wallet" title="Belum ada pembayaran kas" />
            @else
                <x-table>
                    <x-slot:head><tr><th>Tanggal</th><th>Kategori</th><th>Keterangan</th><th class="text-right">Nominal</th></tr></x-slot:head>
                    @foreach ($kas as $k)
                        <tr>
                            <td>{{ $k->date->translatedFormat('d M Y') }}</td>
                            <td>{{ $k->kategori?->nama ?? '—' }}</td>
                            <td class="max-w-xs truncate">{{ $k->description }}</td>
                            <td class="text-right font-semibold">Rp {{ number_format($k->amount, 0, ',', '.') }}</td>
                        </tr>
                    @endforeach
                </x-table>
            @endif
        </x-card>

        {{-- POIN --}}
        <x-card x-show="tab === 'poin'" x-cloak title="Riwayat Poin" :padding="false">
            @if ($poin->isEmpty())
                <x-empty-state icon="scale" title="Belum ada rekod poin" />
            @else
                <x-table>
                    <x-slot:head><tr><th>Tanggal</th><th>Kejadian</th><th>Jenis</th><th class="text-right">Poin</th></tr></x-slot:head>
                    @foreach ($poin as $p)
                        <tr>
                            <td>{{ $p->created_at->translatedFormat('d M Y') }}</td>
                            <td>{{ $p->title }}</td>
                            <td><x-badge :variant="$p->point_value < 0 ? 'danger' : 'success'">{{ $p->type->label() }}</x-badge></td>
                            <td class="text-right font-bold {{ $p->point_value < 0 ? 'text-danger' : 'text-success' }}">{{ $p->point_value > 0 ? '+' : '' }}{{ $p->point_value }}</td>
                        </tr>
                    @endforeach
                </x-table>
            @endif
        </x-card>
        @endif

        {{-- JURNAL --}}
        @if ($canSeeSensitive && ! is_null($jurnal))
            <x-card x-show="tab === 'jurnal'" x-cloak title="Jurnal Bimbingan" :padding="false">
                @if (\Illuminate\Support\Facades\Route::has($panel . '.jurnal.pdf-siswa'))
                    <x-slot:actions>
                        <x-button :href="route($panel . '.jurnal.pdf-siswa', $siswa)" variant="outline" size="sm" icon="file-text">Ekspor PDF Jurnal</x-button>
                    </x-slot:actions>
                @endif
                @if ($jurnal->isEmpty())
                    <x-empty-state icon="notebook-pen" title="Belum ada jurnal bimbingan" />
                @else
                    <x-table>
                        <x-slot:head><tr><th>Tanggal</th><th>Topik</th><th>Status</th></tr></x-slot:head>
                        @foreach ($jurnal as $j)
                            <tr>
                                <td>{{ $j->tanggal->translatedFormat('d M Y') }}</td>
                                <td>{{ $j->topik }} @if ($j->is_private)<x-badge variant="neutral" class="ml-1">Privat</x-badge>@endif</td>
                                <td><x-badge :variant="$j->status === 'selesai' ? 'success' : 'warning'">{{ ucfirst($j->status) }}</x-badge></td>
                            </tr>
                        @endforeach
                    </x-table>
                @endif
            </x-card>
        @endif

        {{-- PRESTASI --}}
        <x-card x-show="tab === 'prestasi'" x-cloak title="Prestasi" :padding="false">
            @if ($prestasi->isEmpty())
                <x-empty-state icon="trophy" title="Belum ada prestasi" />
            @else
                <x-table>
                    <x-slot:head><tr><th>Tanggal</th><th>Prestasi</th><th>Tingkat</th><th>Status</th></tr></x-slot:head>
                    @foreach ($prestasi as $p)
                        <tr>
                            <td>{{ $p->tanggal->translatedFormat('d M Y') }}</td>
                            <td>{{ $p->judul }} <span class="text-xs text-slate-500">({{ $p->peringkat }})</span></td>
                            <td>{{ ucfirst($p->tingkat) }}</td>
                            <td><x-badge :variant="['verified' => 'success', 'pending' => 'warning', 'rejected' => 'danger'][$p->status_verifikasi->value]">{{ ucfirst($p->status_verifikasi->value) }}</x-badge></td>
                        </tr>
                    @endforeach
                </x-table>
            @endif
        </x-card>
    </div>
</x-layouts.app>
