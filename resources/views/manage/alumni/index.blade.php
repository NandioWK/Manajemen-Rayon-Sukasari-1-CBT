@php
    $columns = [
        ['data' => 'nama', 'title' => 'Alumni', 'html' => true],
        ['data' => 'angkatan', 'title' => 'Angkatan Lulus', 'html' => true],
        ['data' => 'jurusan_nama', 'title' => 'Jurusan', 'html' => true],
        ['data' => 'status', 'title' => 'Status Aktivitas', 'html' => true],
        ['data' => 'instansi_info', 'title' => 'Instansi / Kampus / Bisnis', 'html' => true],
        ['data' => 'aksi', 'title' => 'Aksi', 'orderable' => false, 'html' => true, 'className' => 'text-right'],
    ];
@endphp

<x-layouts.app title="Data Alumni" :breadcrumbs="['Data Alumni']">
    <x-slot:header>
        <div>
            <h1 class="font-display text-2xl font-extrabold text-brand dark:text-white">Data Alumni Rayon Sukasari 1</h1>
            <p class="text-sm text-slate-500">Jejak kelulusan, tracer study mandiri, alumni mentor, dan pelulusan kelas 12.</p>
        </div>
        <div class="flex flex-wrap items-center gap-2" x-data>
            <x-button :href="route('alumni.index')" target="_blank" variant="outline" icon="external-link">Halaman Publik</x-button>
            <x-button :href="route($panel . '.alumni.export')" variant="outline" icon="file-spreadsheet">Excel</x-button>
            <x-button :href="route($panel . '.alumni.pdf')" variant="outline" icon="file-text">PDF</x-button>
            <x-button type="button" variant="secondary" icon="graduation-cap" @click="$dispatch('open-modal', 'modal-graduate')">
                Luluskan Kelas 12 ({{ $calonAlumni->count() }})
            </x-button>
            <x-button :href="route($panel . '.alumni.create')" icon="plus">Tambah Alumni</x-button>
        </div>
    </x-slot:header>

    {{-- Navigasi Cepat Siswa Aktif vs Alumni --}}
    <div class="mb-4 flex items-center gap-2">
        <a href="{{ route($panel . '.siswa.index') }}"
           class="inline-flex items-center gap-2 rounded-xl border border-slate-200 bg-white px-4 py-2 text-xs font-bold text-slate-700 shadow-sm transition hover:bg-slate-50 dark:border-slate-800 dark:bg-slate-900 dark:text-slate-200 dark:hover:bg-slate-800">
            <i data-lucide="users" class="size-4 text-brand"></i>
            <span>Siswa Aktif (Kelas 10, 11, 12)</span>
        </a>
        <span class="inline-flex items-center gap-2 rounded-xl bg-brand px-4 py-2 text-xs font-bold text-white shadow-soft">
            <i data-lucide="graduation-cap" class="size-4 text-teal-300"></i>
            <span>Alumni Rayon Sukasari 1</span>
        </span>
    </div>

    {{-- Stats Cards --}}
    <div class="grid gap-4 sm:grid-cols-2 lg:grid-cols-5">
        <x-stat-card label="Total Alumni" :value="$stats['total']" icon="graduation-cap" tone="primary" />
        <x-stat-card label="Bekerja" :value="$stats['kerja']" icon="briefcase" tone="success" />
        <x-stat-card label="Kuliah" :value="$stats['kuliah']" icon="landmark" tone="primary" />
        <x-stat-card label="Wirausaha" :value="$stats['wirausaha']" icon="rocket" tone="warning" />
        <x-stat-card label="Alumni Mentor" :value="$stats['mentor'] ?? 0" icon="sparkles" tone="success" :hint="$stats['belum'] . ' masih mencari kerja'" />
    </div>

    {{-- Table Card with Filters --}}
    <x-card :padding="false">
        <form id="filter-alumni" class="grid gap-3 border-b border-slate-100 p-4 sm:grid-cols-4 dark:border-slate-800" onsubmit="return false">
            <x-select name="angkatan" placeholder="Semua angkatan lulus" :options="array_combine($angkatans, array_map(fn($y) => 'Lulus ' . $y, $angkatans))" />
            <x-select name="status" placeholder="Semua status aktivitas" :options="collect($statuses)->mapWithKeys(fn($s) => [$s->value => $s->label()])->all()" />
            <x-select name="jurusan_id" placeholder="Semua jurusan" :options="$jurusans->pluck('nama', 'id')->all()" />
            <label class="flex items-center gap-2 rounded-xl border border-slate-200 bg-slate-50 px-3 py-2 text-xs font-semibold text-slate-700 cursor-pointer dark:border-slate-700 dark:bg-slate-800 dark:text-slate-200">
                <input type="checkbox" name="mentor" value="1" class="size-4 rounded border-slate-300 text-emerald-600">
                <span>Hanya Alumni Mentor</span>
            </label>
        </form>

        <x-datatable id="tbl-alumni" :url="route($panel . '.alumni.data')" :columns="$columns" filters="#filter-alumni" :order="[[1, 'desc']]" />
    </x-card>

    {{-- Modal Kelulusan Siswa Kelas 12 --}}
    <x-modal name="modal-graduate" title="Luluskan Siswa Kelas 12 ke Alumni" maxWidth="2xl">
        <form method="POST" action="{{ route($panel . '.alumni.graduate') }}" x-data="{
            selectAll: true,
            selected: {{ json_encode($calonAlumni->pluck('id')->all()) }},
            toggleAll() {
                if (this.selectAll) {
                    this.selected = {{ json_encode($calonAlumni->pluck('id')->all()) }};
                } else {
                    this.selected = [];
                }
            }
        }">
            @csrf

            <div class="space-y-4 text-sm text-slate-600 dark:text-slate-300">
                <p>
                    Fitur ini memindahkan siswa kelas 12 aktif Rayon Sukasari 1 ke daftar alumni secara resmi dalam satu kali klik, lengkap dengan tautan Tracer Study Mandiri untuk diisi lulusan.
                </p>

                <div class="grid gap-4 sm:grid-cols-2">
                    <x-input name="angkatan_lulus" type="number" label="Tahun Kelulusan" :value="now()->year" required />
                    <div class="flex items-end pb-1">
                        <label class="flex items-center gap-2 text-sm font-medium text-slate-700 dark:text-slate-200">
                            <input type="checkbox" name="nonaktifkan_akun" value="1" checked class="size-4 rounded border-slate-300 text-brand">
                            Nonaktifkan login siswa
                        </label>
                    </div>
                </div>

                @if ($calonAlumni->isEmpty())
                    <div class="rounded-xl border border-dashed border-slate-300 p-6 text-center text-slate-500 dark:border-slate-700">
                        <i data-lucide="info" class="mx-auto mb-2 size-6 text-slate-400"></i>
                        <p class="font-medium">Tidak ada siswa kelas 12 aktif saat ini.</p>
                        <p class="text-xs text-slate-400 mt-1">Pastikan ada siswa dengan rombel tingkat 12 yang aktif di Rayon Sukasari 1.</p>
                    </div>
                @else
                    <div class="rounded-xl border border-slate-200 p-3 dark:border-slate-800">
                        <div class="mb-2 flex items-center justify-between border-b border-slate-100 pb-2 dark:border-slate-800">
                            <label class="flex items-center gap-2 font-semibold text-slate-900 dark:text-white cursor-pointer">
                                <input type="checkbox" x-model="selectAll" @change="toggleAll" class="size-4 rounded border-slate-300 text-brand">
                                <span>Pilih Semua Siswa Kelas 12 (<span x-text="selected.length"></span>/{{ $calonAlumni->count() }})</span>
                            </label>
                        </div>

                        <div class="max-h-60 overflow-y-auto space-y-1.5 pr-1">
                            @foreach ($calonAlumni as $siswa)
                                <label class="flex items-center justify-between rounded-lg p-2 hover:bg-slate-50 dark:hover:bg-slate-800/60 cursor-pointer">
                                    <div class="flex items-center gap-3">
                                        <input type="checkbox" name="siswa_ids[]" value="{{ $siswa->id }}" x-model="selected" class="size-4 rounded border-slate-300 text-brand">
                                        <div>
                                            <p class="font-semibold text-slate-900 dark:text-white leading-tight">{{ $siswa->name }}</p>
                                            <p class="text-xs text-slate-500 font-mono">{{ $siswa->username }} · {{ $siswa->rombel?->nama }}</p>
                                        </div>
                                    </div>
                                    <span class="rounded bg-slate-100 px-2 py-0.5 text-xs font-bold text-slate-600 dark:bg-slate-800 dark:text-slate-300">
                                        {{ $siswa->rombel?->jurusan?->kode ?? 'Wikrama' }}
                                    </span>
                                </label>
                            @endforeach
                        </div>
                    </div>
                @endif
            </div>

            <div class="mt-6 flex justify-end gap-2 border-t border-slate-100 pt-4 dark:border-slate-800">
                <x-button type="button" variant="outline" @click="$dispatch('close-modal', 'modal-graduate')">Batal</x-button>
                @if ($calonAlumni->isNotEmpty())
                    <x-button type="submit" icon="check-circle" :disabled="false">Luluskan Siswa Terpilih</x-button>
                @endif
            </div>
        </form>
    </x-modal>

    @push('scripts')
        <script>
            window.copyTracerLink = function (url, name) {
                if (navigator.clipboard && navigator.clipboard.writeText) {
                    navigator.clipboard.writeText(url).then(() => {
                        window.notyf?.success('Link Tracer Study untuk ' + name + ' berhasil disalin!');
                    }).catch(() => {
                        window.prompt('Salin tautan Tracer Study:', url);
                    });
                } else {
                    window.prompt('Salin tautan Tracer Study:', url);
                }
            };
        </script>
    @endpush
</x-layouts.app>
