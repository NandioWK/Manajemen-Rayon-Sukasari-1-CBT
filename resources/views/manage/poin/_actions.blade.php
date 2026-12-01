<div class="flex items-center justify-end gap-1.5">
    <a href="{{ route($panel . '.poin.edit', $poin) }}"
       class="inline-flex items-center justify-center rounded-lg border border-slate-200 bg-white p-1.5 text-slate-700 shadow-sm transition hover:bg-slate-50 dark:border-slate-700 dark:bg-slate-800 dark:text-slate-200 dark:hover:bg-slate-700"
       title="Ubah catatan poin">
        <i data-lucide="pencil" class="size-4"></i>
    </a>

    <form method="POST" action="{{ route($panel . '.poin.destroy', $poin) }}"
          data-confirm="Hapus catatan poin kedisiplinan ini?" data-confirm-ok="Ya, hapus">
        @csrf
        @method('DELETE')
        <button type="submit"
                class="inline-flex items-center justify-center rounded-lg border border-red-200 bg-white p-1.5 text-red-600 shadow-sm transition hover:bg-red-50 dark:border-red-900/50 dark:bg-slate-800 dark:text-red-400 dark:hover:bg-red-950/40"
                title="Hapus poin">
            <i data-lucide="trash-2" class="size-4"></i>
        </button>
    </form>
</div>

