@php
    $q = fn (array $extra = []) => array_merge(['week' => $minggu->toDateString(), 'rayon_id' => $rayonId, 'hari' => $selectedHari], $extra);
    $tabs = [
        'hari_ini' => 'Rekap Harian',
        'selesai' => 'Sudah Piket',
        'belum' => 'Belum Piket',
        'ditolak' => 'Tidak Piket',
        'jadwal' => 'Jadwal',
    ];
    $mode = in_array($tab, ['selesai', 'ditolak', 'belum']) ? $tab : 'selesai';
    $isToday = $hariIniName !== null && $selectedHari === $hariIniName && $minggu->toDateString() === now()->startOfWeek()->toDateString();
    $canManageSchedule = auth()->user()->isAdmin() || auth()->user()->isGuru();
    $canMove = $canManageSchedule && \Illuminate\Support\Facades\Route::has($panel.'.piket.move');
@endphp

<x-layouts.app title="Jadwal & Rekap Piket 5R" :breadcrumbs="['Piket 5R']">
    <x-slot:header>
        <div>
            <h1 class="font-display text-2xl font-extrabold text-brand dark:text-white">Jadwal &amp; Rekap Piket 5R</h1>
            <p class="text-sm text-slate-500">Minggu {{ $minggu->translatedFormat('d M') }} – {{ $minggu->copy()->addDays(4)->translatedFormat('d M Y') }} · Tanpa foto, cukup catatan aktivitas &amp; rekap harian.</p>
        </div>
        @if ($canManageSchedule && \Illuminate\Support\Facades\Route::has($panel.'.piket.generate'))
            <form method="POST" action="{{ route($panel.'.piket.generate') }}"
                  data-confirm="Jadwal piket minggu ini dibuat otomatis untuk siswa yang belum terjadwal." data-confirm-title="Buat jadwal otomatis?" data-confirm-ok="Ya, buat">
                @csrf
                <input type="hidden" name="week" value="{{ $minggu->toDateString() }}">
                <input type="hidden" name="rayon_id" value="{{ $rayonId }}">
                <x-button type="submit" icon="wand-sparkles">Generate Jadwal</x-button>
            </form>
        @endif
    </x-slot:header>

    <div x-data="{ rejectUrl: '', rejectName: '' }" class="space-y-5">
        {{-- Filter minggu/rayon --}}
        <form method="GET" class="flex flex-wrap items-center gap-2">
            <input type="hidden" name="tab" value="{{ $tab }}">
            <input type="hidden" name="hari" value="{{ $selectedHari }}">
            @if ($rayons->count() > 1)
                <x-select name="rayon_id" :options="$rayons->pluck('name', 'id')->all()" :selected="$rayonId" onchange="this.form.submit()" />
            @else
                <input type="hidden" name="rayon_id" value="{{ $rayonId }}">
            @endif
            <a href="{{ route($panel.'.piket.index', $q(['tab' => $tab, 'week' => $minggu->copy()->subWeek()->toDateString()])) }}" class="rounded-xl border border-slate-300 p-2.5 hover:bg-slate-50 dark:border-slate-600" aria-label="Minggu sebelumnya"><i data-lucide="chevron-left" class="size-4"></i></a>
            <x-input name="week" type="date" :value="$minggu->toDateString()" onchange="this.form.submit()" />
            <a href="{{ route($panel.'.piket.index', $q(['tab' => $tab, 'week' => $minggu->copy()->addWeek()->toDateString()])) }}" class="rounded-xl border border-slate-300 p-2.5 hover:bg-slate-50 dark:border-slate-600" aria-label="Minggu berikutnya"><i data-lucide="chevron-right" class="size-4"></i></a>
        </form>

        {{-- Tab --}}
        <div class="flex gap-1 overflow-x-auto rounded-2xl bg-slate-200/60 p-1 dark:bg-slate-800" role="tablist">
            @foreach ($tabs as $key => $label)
                <a href="{{ route($panel.'.piket.index', $q(['tab' => $key])) }}" role="tab" aria-selected="{{ $tab === $key ? 'true' : 'false' }}"
                   class="flex items-center gap-2 whitespace-nowrap rounded-xl px-4 py-2 text-sm font-semibold transition {{ $tab === $key ? 'bg-white text-brand shadow-sm dark:bg-slate-900 dark:text-white' : 'text-slate-500 hover:text-brand' }}">
                    {{ $label }}
                    <span class="rounded-full bg-slate-100 px-2 py-0.5 text-xs dark:bg-slate-800 {{ $key === 'hari_ini' && $counts['hari_ini'] > 0 ? '!bg-rose-100 !text-rose-700' : '' }}">{{ $counts[$key] }}</span>
                </a>
            @endforeach
        </div>

        {{-- Isi tab --}}
        @if ($tab === 'hari_ini')
            {{-- Filter Hari Senin-Jumat untuk Rekap Harian --}}
            <div class="flex flex-wrap items-center justify-between gap-3 rounded-2xl border border-slate-200 bg-white p-4 dark:border-slate-800 dark:bg-slate-900">
                <div>
                    <p class="text-xs font-bold uppercase tracking-wider text-slate-400">
                        {{ $isToday ? 'Rekap Hari Ini ('.now()->translatedFormat('l, d F Y').')' : 'Rekap Hari '.$selectedHari }}
                    </p>
                    <p class="text-sm font-bold text-slate-800 dark:text-white mt-0.5">
                        Total Terjadwal: {{ $rekapHarian->count() }} siswa ·
                        <span class="text-emerald-600">{{ $sudahPiketHari->count() }} Sudah Piket</span> ·
                        <span class="text-rose-600">{{ $tidakPiketHari->count() }} Belum / Tidak Piket</span>
                    </p>
                </div>
                <div class="flex flex-wrap gap-1.5">
                    @foreach ($hari as $h)
                        <a href="{{ route($panel.'.piket.index', $q(['tab' => 'hari_ini', 'hari' => $h->value])) }}"
                           class="rounded-xl px-3 py-1.5 text-xs font-bold transition {{ $selectedHari === $h->value ? 'bg-[#4C5DF1] text-white shadow-xs' : 'bg-slate-100 text-slate-600 hover:bg-slate-200 dark:bg-slate-800 dark:text-slate-300' }}">
                            {{ $h->value }}{{ $hariIniName === $h->value ? ' (Hari Ini)' : '' }}
                        </a>
                    @endforeach
                </div>
            </div>

            {{-- Daftar Siswa yang Belum / Tidak Piket Hari Ini --}}
            <x-card :title="($isToday ? 'Siswa yang Tidak / Belum Piket Hari Ini' : 'Siswa yang Tidak / Belum Piket Hari '.$selectedHari)"
                    subtitle="Siswa terjadwal pada hari ini yang belum melaporkan kegiatan piket atau tercatat tidak piket"
                    :padding="false">
                <x-slot:actions>
                    <x-badge :variant="$tidakPiketHari->isEmpty() ? 'success' : 'danger'">
                        {{ $tidakPiketHari->count() }} Siswa
                    </x-badge>
                </x-slot:actions>

                @if ($tidakPiketHari->isEmpty())
                    <div class="p-6 text-center">
                        <div class="mx-auto mb-2 grid size-12 place-items-center rounded-2xl bg-emerald-50 text-emerald-600">
                            <i data-lucide="check-circle-2" class="size-6"></i>
                        </div>
                        <p class="text-sm font-bold text-slate-800 dark:text-white">Semua petugas piket hari {{ $selectedHari }} sudah melapor!</p>
                        <p class="text-xs text-slate-500 mt-0.5">Tidak ada siswa yang terlewat atau belum piket pada hari ini.</p>
                    </div>
                @else
                    <x-table>
                        <x-slot:head>
                            <tr>
                                <th>Siswa</th>
                                <th>Area Tugas</th>
                                <th>Status</th>
                                <th class="text-right">Tindakan</th>
                            </tr>
                        </x-slot:head>
                        @foreach ($tidakPiketHari as $j)
                            <tr>
                                <td>
                                    <div class="flex items-center gap-3">
                                        <x-avatar :user="$j->user" size="sm" />
                                        <div>
                                            <p class="font-bold text-slate-900 dark:text-white">{{ $j->user->name }}</p>
                                            <p class="text-xs text-slate-500">{{ $j->user->rombel?->nama ?? 'Sukasari 1' }}</p>
                                        </div>
                                    </div>
                                </td>
                                <td class="text-xs font-medium text-slate-700 dark:text-slate-300">{{ $j->area?->nama ?? '—' }}</td>
                                <td>
                                    <x-badge :variant="$j->status->badge()">{{ $j->status->label() }}</x-badge>
                                    @if ($j->status->value === 2 && $j->reject_reason)
                                        <p class="mt-1 text-[11px] text-rose-600">{{ $j->reject_reason }}</p>
                                    @endif
                                </td>
                                <td class="text-right">
                                    <div class="inline-flex flex-wrap items-center justify-end gap-1.5">
                                        <a href="{{ $j->user->getWaLink() }}" target="_blank" title="Ingatkan via WhatsApp"
                                           class="inline-flex items-center gap-1 rounded-xl border border-slate-200 px-2.5 py-1.5 text-xs font-semibold text-emerald-600 hover:bg-emerald-50 dark:border-slate-700">
                                            <i data-lucide="message-square" class="size-3.5"></i> WA
                                        </a>
                                        @can('validate', $j)
                                            <form method="POST" action="{{ route($panel.'.piket.approve', $j) }}" class="inline">
                                                @csrf
                                                @method('PATCH')
                                                <x-button type="submit" variant="success" size="sm" icon="check">Tandai Sudah</x-button>
                                            </form>
                                            @if ($j->status->value !== 2)
                                                <button type="button" data-url="{{ route($panel.'.piket.reject', $j) }}" data-name="{{ $j->user->name }}"
                                                        @click="rejectUrl = $el.dataset.url; rejectName = $el.dataset.name; $dispatch('open-modal', 'tolak-piket')"
                                                        class="inline-flex items-center gap-1 rounded-xl bg-danger px-2.5 py-1.5 text-xs font-semibold text-white hover:bg-red-700">
                                                    <i data-lucide="user-x" class="size-3.5"></i> Tidak Piket
                                                </button>
                                            @endif
                                        @endcan
                                    </div>
                                </td>
                            </tr>
                        @endforeach
                    </x-table>
                @endif
            </x-card>

            {{-- Daftar Siswa yang Sudah Piket Hari Ini --}}
            <x-card :title="($isToday ? 'Sudah Piket Hari Ini' : 'Sudah Piket Hari '.$selectedHari)"
                    subtitle="Daftar siswa yang sudah melaporkan apa yang dikerjakan"
                    :padding="false">
                <x-slot:actions>
                    <x-badge variant="success">{{ $sudahPiketHari->count() }} Siswa</x-badge>
                </x-slot:actions>

                @if ($sudahPiketHari->isEmpty())
                    <x-empty-state icon="spray-can" title="Belum ada siswa yang lapor piket" />
                @else
                    <x-table>
                        <x-slot:head>
                            <tr>
                                <th>Siswa</th>
                                <th>Area</th>
                                <th>Kegiatan yang Dilakukan</th>
                                <th>Waktu Lapor</th>
                                <th class="text-right">Aksi</th>
                            </tr>
                        </x-slot:head>
                        @foreach ($sudahPiketHari as $j)
                            <tr>
                                <td>
                                    <div class="flex items-center gap-2.5">
                                        <x-avatar :user="$j->user" size="sm" />
                                        <div>
                                            <p class="font-bold text-slate-900 dark:text-white">{{ $j->user->name }}</p>
                                            <p class="text-xs text-slate-500">{{ $j->user->rombel?->nama ?? '—' }}</p>
                                        </div>
                                    </div>
                                </td>
                                <td class="text-xs">{{ $j->area?->nama ?? '—' }}</td>
                                <td class="max-w-sm text-xs text-slate-700 dark:text-slate-300">
                                    @if (! empty($j->tugas_selesai))
                                        <div class="flex flex-wrap gap-1 mb-1">
                                            @foreach ($j->tugas_selesai as $tugas)
                                                <span class="rounded-md bg-emerald-50 px-2 py-0.5 text-[11px] font-medium text-emerald-700 dark:bg-emerald-950/60 dark:text-emerald-300">✓ {{ $tugas }}</span>
                                            @endforeach
                                        </div>
                                    @endif
                                    @if ($j->catatan_kegiatan)
                                        <p class="text-slate-500 dark:text-slate-400">{{ $j->catatan_kegiatan }}</p>
                                    @elseif (empty($j->tugas_selesai))
                                        <span class="text-slate-400">Ditandai selesai</span>
                                    @endif
                                </td>
                                <td class="text-xs">
                                    {{ $j->upload_time?->format('H:i') ?? $j->verified_time?->format('H:i') ?? '—' }}
                                    @if ($j->is_terlambat)
                                        <span class="block text-[10px] font-bold text-amber-600">Terlambat</span>
                                    @endif
                                </td>
                                <td class="text-right">
                                    @can('validate', $j)
                                        <button type="button" data-url="{{ route($panel.'.piket.reject', $j) }}" data-name="{{ $j->user->name }}"
                                                @click="rejectUrl = $el.dataset.url; rejectName = $el.dataset.name; $dispatch('open-modal', 'tolak-piket')"
                                                class="inline-flex items-center gap-1 rounded-xl border border-rose-200 px-2.5 py-1 text-xs font-semibold text-rose-600 hover:bg-rose-50 dark:border-rose-900 dark:text-rose-400">
                                            <i data-lucide="x" class="size-3.5"></i> Catat Tidak Piket
                                        </button>
                                    @endcan
                                </td>
                            </tr>
                        @endforeach
                    </x-table>
                @endif
            </x-card>
        @elseif ($tab === 'jadwal')
            @php
                $jadwalBoardInit = $canMove ? "piketBoard('".route($panel.'.piket.move', ['jadwal' => '__ID__'])."')" : '{}';
            @endphp
            <div class="grid gap-4 md:grid-cols-5" x-data="{{ $jadwalBoardInit }}">
                @foreach ($hari as $h)
                    <section class="min-h-48 rounded-2xl border border-dashed border-slate-300 bg-slate-50 p-3 dark:border-slate-700 dark:bg-slate-900/50"
                             @if ($canMove) @dragover.prevent @drop.prevent="drop($event, '{{ $h->value }}')" @endif>
                        <h3 class="mb-3 flex items-center justify-between font-display text-sm font-bold">{{ $h->value }}
                            <span class="rounded-full bg-white px-2 py-0.5 text-xs dark:bg-slate-800">{{ ($items[$h->value] ?? collect())->count() }}</span></h3>
                        <div class="space-y-2" data-day="{{ $h->value }}">
                            @foreach ($items[$h->value] ?? [] as $j)
                                @php $terkunci = ! $canMove || $j->sudah_dilaporkan || $j->status->value !== 0; @endphp
                                <div data-id="{{ $j->id }}" @if (! $terkunci) draggable="true" @dragstart="drag($event, {{ $j->id }})" @endif
                                     class="rounded-xl border border-slate-200 bg-white p-2.5 text-xs shadow-sm dark:border-slate-700 dark:bg-slate-800 {{ $terkunci ? 'opacity-70' : 'cursor-grab active:cursor-grabbing' }}">
                                    <p class="font-semibold">{{ $j->user->name }}</p>
                                    <p class="text-slate-500">{{ $j->area?->nama }}</p>
                                    <x-badge :variant="$j->status->badge()" class="mt-1">{{ $j->status->label() }}</x-badge>
                                </div>
                            @endforeach
                        </div>
                    </section>
                @endforeach
            </div>
            @if ($canMove)
                <p class="text-xs text-slate-500">Seret kartu untuk memindahkan hari piket. Jadwal yang sudah dikerjakan terkunci.</p>
            @endif
        @else
            @if ($items->isEmpty())
                <x-card><x-empty-state icon="spray-can" title="Tidak ada data" description="Belum ada data pada tab ini untuk minggu terpilih." /></x-card>
            @else
                <div class="grid gap-4 sm:grid-cols-2 xl:grid-cols-3">
                    @foreach ($items as $j)
                        @include('manage.piket._card', ['j' => $j, 'panel' => $panel, 'mode' => $mode])
                    @endforeach
                </div>
                {{ $items->links() }}
            @endif
        @endif

        {{-- Modal Catat Tidak Piket --}}
        <x-modal name="tolak-piket" title="Catat Siswa Tidak Piket" maxWidth="md">
            <form method="POST" :action="rejectUrl" class="space-y-4" novalidate>
                @csrf
                @method('PATCH')
                <p class="text-sm">Tandai <strong x-text="rejectName"></strong> tidak melaksanakan piket? Poin kedisiplinan siswa akan berkurang otomatis sesuai SOP.</p>
                <x-textarea name="reason" label="Keterangan / Alasan" rows="3" required hint="Minimal 5 karakter. Contoh: Tidak membersihkan area piket pada jadwalnya." />
                <div class="flex justify-end gap-2">
                    <x-button type="button" variant="outline" @click="$dispatch('close-modal', 'tolak-piket')">Batal</x-button>
                    <x-button type="submit" variant="danger" icon="x">Simpan Tidak Piket</x-button>
                </div>
            </form>
        </x-modal>
    </div>

    @push('scripts')
        <script>
            document.addEventListener('alpine:init', () => {
                Alpine.data('piketBoard', (moveUrl) => ({
                    dragId: null,
                    drag(e, id) { this.dragId = id; e.dataTransfer.effectAllowed = 'move'; },
                    async drop(e, day) {
                        if (!this.dragId) return;
                        const id = this.dragId; this.dragId = null;
                        const res = await fetch(moveUrl.replace('__ID__', id), {
                            method: 'PATCH',
                            headers: { 'Content-Type': 'application/json', Accept: 'application/json', 'X-CSRF-TOKEN': document.querySelector('meta[name=csrf-token]').content },
                            credentials: 'same-origin',
                            body: JSON.stringify({ day }),
                        });
                        const data = await res.json();
                        if (res.ok) { window.notyf.success(data.message); setTimeout(() => location.reload(), 600); }
                        else { window.notyf.error(data.message || 'Gagal memindahkan jadwal.'); }
                    },
                }));
            });
        </script>
    @endpush

    @if ($errors->has('reason'))
        <script>document.addEventListener('DOMContentLoaded', () => window.notyf.error(@js($errors->first('reason'))));</script>
    @endif
</x-layouts.app>
