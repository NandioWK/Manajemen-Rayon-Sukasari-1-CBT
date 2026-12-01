<div class="flex items-center justify-end gap-1">
    @can('view', $u)
        <a href="{{ route($panel.'.siswa.show', $u) }}" class="rounded-lg p-2 text-slate-500 hover:bg-slate-100 dark:hover:bg-slate-800" aria-label="Detail"><i data-lucide="eye" class="size-4"></i></a>
    @endcan
    @if ($panel !== 'pengurus')
        @can('update', $u)
            <a href="{{ route($panel.'.siswa.edit', $u) }}" class="rounded-lg p-2 text-brand-600 hover:bg-brand-50 dark:hover:bg-slate-800" aria-label="Ubah"><i data-lucide="pencil" class="size-4"></i></a>
        @endcan
        @can('delete', $u)
            <form method="POST" action="{{ route($panel.'.siswa.destroy', $u) }}" data-confirm="Siswa {{ $u->name }} akan dihapus dari rayon." data-confirm-ok="Ya, hapus">
                @csrf
                @method('DELETE')
                <button type="submit" class="rounded-lg p-2 text-danger hover:bg-red-50 dark:hover:bg-red-950/40" aria-label="Hapus"><i data-lucide="trash-2" class="size-4"></i></button>
            </form>
        @endcan
    @endif
</div>
