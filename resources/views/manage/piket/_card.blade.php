{{-- Kartu laporan piket tanpa foto. Variabel: $j (JadwalPiket), $panel, $mode (selesai|ditolak|belum) --}}
@php $terlambat = $j->is_terlambat; @endphp
<article class="flex flex-col overflow-hidden rounded-2xl border border-slate-200 bg-white shadow-soft dark:border-slate-800 dark:bg-slate-900">
    <div class="flex flex-1 flex-col gap-3 p-4">
        <div class="flex items-center gap-3">
            <x-avatar :user="$j->user" size="sm" />
            <div class="min-w-0">
                <p class="truncate font-semibold">{{ $j->user->name }}</p>
                <p class="text-xs text-slate-500">{{ $j->user->rombel?->nama }} · {{ $j->day->value }}</p>
            </div>
            <x-badge :variant="$j->status->badge()" class="ml-auto">{{ $j->status->label() }}</x-badge>
        </div>

        <dl class="space-y-1.5 text-sm">
            <div class="flex justify-between gap-3"><dt class="text-slate-500">Area</dt><dd class="font-medium">{{ $j->area?->nama ?? '—' }}</dd></div>
            <div class="flex justify-between gap-3">
                <dt class="text-slate-500">Waktu lapor</dt>
                <dd class="text-right font-medium {{ $terlambat ? 'text-danger' : '' }}">
                    {{ $j->upload_time?->format('d/m/Y H:i') ?? 'Belum lapor' }}
                    @if ($terlambat)<span class="block text-xs font-bold">Terlambat Lapor</span>@endif
                </dd>
            </div>
        </dl>

        {{-- Daftar kegiatan 5R yang dilakukan --}}
        <div class="rounded-xl border border-slate-100 bg-slate-50/70 p-3 text-xs dark:border-slate-800 dark:bg-slate-800/40">
            <p class="mb-1.5 font-bold uppercase tracking-wider text-[10px] text-slate-400">Kegiatan 5R Dilakukan</p>
            @if (! empty($j->tugas_selesai) || $j->catatan_kegiatan)
                @if (! empty($j->tugas_selesai))
                    <div class="flex flex-wrap gap-1 mb-1.5">
                        @foreach ($j->tugas_selesai as $tugas)
                            <span class="rounded-md bg-emerald-50 px-2 py-0.5 text-[11px] font-medium text-emerald-700 dark:bg-emerald-950/60 dark:text-emerald-300">✓ {{ $tugas }}</span>
                        @endforeach
                    </div>
                @endif
                @if ($j->catatan_kegiatan)
                    <p class="text-slate-600 dark:text-slate-300">{{ $j->catatan_kegiatan }}</p>
                @endif
            @else
                <p class="text-slate-400 italic">{{ $j->status->value === 1 ? 'Ditandai selesai oleh pembimbing' : 'Belum ada catatan kegiatan' }}</p>
            @endif
        </div>

        @if ($j->status->value === 2 && $j->reject_reason)
            <div class="rounded-lg bg-red-50 p-2 text-xs text-red-700 dark:bg-red-950/40 dark:text-red-300">Keterangan: {{ $j->reject_reason }}</div>
        @endif

        @can('validate', $j)
            <div class="mt-auto flex gap-2 pt-1">
                @if ($j->status->value !== 1)
                    <form method="POST" action="{{ route($panel.'.piket.approve', $j) }}" class="flex-1">
                        @csrf
                        @method('PATCH')
                        <x-button type="submit" variant="success" size="sm" class="w-full" icon="check">Tandai Sudah</x-button>
                    </form>
                @endif
                @if ($j->status->value !== 2)
                    <button type="button" data-url="{{ route($panel.'.piket.reject', $j) }}" data-name="{{ $j->user->name }}"
                            @click="rejectUrl = $el.dataset.url; rejectName = $el.dataset.name; $dispatch('open-modal', 'tolak-piket')"
                            class="inline-flex flex-1 items-center justify-center gap-1.5 rounded-xl {{ $j->status->value === 1 ? 'border border-rose-200 text-rose-600 hover:bg-rose-50 dark:border-rose-900 dark:text-rose-400' : 'bg-danger text-white shadow-sm hover:bg-red-700' }} px-3 py-1.5 text-xs font-semibold transition">
                        <i data-lucide="x" class="size-4"></i> Tidak Piket
                    </button>
                @endif
            </div>
        @endcan
    </div>
</article>
