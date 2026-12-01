<div class="flex items-center justify-end gap-1.5">
    <a href="{{ route($panel . '.talenta.show', $talenta) }}"
       class="inline-flex items-center justify-center rounded-lg border border-slate-200 bg-white p-1.5 text-slate-700 shadow-sm transition hover:bg-slate-50 dark:border-slate-700 dark:bg-slate-800 dark:text-slate-200 dark:hover:bg-slate-700"
       title="Lihat detail talenta & karya">
        <i data-lucide="eye" class="size-4"></i>
    </a>

    <form method="POST" action="{{ route($panel . '.talenta.feature', $talenta) }}" class="inline">
        @csrf
        @method('PATCH')
        <button type="submit"
                class="inline-flex items-center justify-center rounded-lg border {{ $talenta->is_featured ? 'border-amber-300 bg-amber-50 text-amber-700' : 'border-slate-200 bg-white text-slate-400' }} p-1.5 shadow-sm transition hover:bg-amber-100 dark:bg-slate-800"
                title="{{ $talenta->is_featured ? 'Hapus dari unggulan' : 'Jadikan talenta unggulan' }}">
            <i data-lucide="star" class="size-4 {{ $talenta->is_featured ? 'fill-amber-500 text-amber-500' : '' }}"></i>
        </button>
    </form>

    <form method="POST" action="{{ route($panel . '.talenta.destroy', $talenta) }}"
          data-confirm="Hapus data talenta siswa ini?" data-confirm-ok="Ya, hapus">
        @csrf
        @method('DELETE')
        <button type="submit"
                class="inline-flex items-center justify-center rounded-lg border border-red-200 bg-white p-1.5 text-red-600 shadow-sm transition hover:bg-red-50 dark:border-red-900/50 dark:bg-slate-800 dark:text-red-400 dark:hover:bg-red-950/40"
                title="Hapus profil talenta">
            <i data-lucide="trash-2" class="size-4"></i>
        </button>
    </form>
</div>

