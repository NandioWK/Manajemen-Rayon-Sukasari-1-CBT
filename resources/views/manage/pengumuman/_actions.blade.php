<div class="flex items-center justify-end gap-1">
    <a href="{{ route('pengumuman.show', $p) }}" class="rounded-lg p-2 text-slate-500 hover:bg-slate-100 dark:hover:bg-slate-800" aria-label="Lihat"><i data-lucide="eye" class="size-4"></i></a>
    @can('update', $p)
        <a href="{{ route($panel.'.pengumuman.edit', $p) }}" class="rounded-lg p-2 text-brand-600 hover:bg-brand-50 dark:hover:bg-slate-800" aria-label="Ubah"><i data-lucide="pencil" class="size-4"></i></a>
    @endcan
    @can('delete', $p)
        <form method="POST" action="{{ route($panel.'.pengumuman.destroy', $p) }}" data-confirm="Pengumuman &quot;{{ $p->title }}&quot; akan dihapus." data-confirm-ok="Ya, hapus">
            @csrf
            @method('DELETE')
            <button type="submit" class="rounded-lg p-2 text-danger hover:bg-red-50 dark:hover:bg-red-950/40" aria-label="Hapus"><i data-lucide="trash-2" class="size-4"></i></button>
        </form>
    @endcan
</div>
