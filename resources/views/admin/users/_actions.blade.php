<div class="flex items-center justify-end gap-1">
    <a href="{{ route('admin.users.edit', $u) }}" class="rounded-lg p-2 text-brand-600 hover:bg-brand-50 dark:hover:bg-slate-800" aria-label="Ubah"><i data-lucide="pencil" class="size-4"></i></a>

    <form method="POST" action="{{ route('admin.users.reset-password', $u) }}" data-confirm="Password {{ $u->name }} akan direset ke password awal." data-confirm-ok="Ya, reset">
        @csrf
        <button type="submit" class="rounded-lg p-2 text-amber-600 hover:bg-amber-50 dark:hover:bg-amber-950/40" aria-label="Reset password"><i data-lucide="key-round" class="size-4"></i></button>
    </form>

    @if ($u->id !== auth()->id())
        <form method="POST" action="{{ route('admin.users.toggle', $u) }}">
            @csrf
            @method('PATCH')
            <button type="submit" class="rounded-lg p-2 text-slate-500 hover:bg-slate-100 dark:hover:bg-slate-800" aria-label="{{ $u->is_active ? 'Nonaktifkan' : 'Aktifkan' }}">
                <i data-lucide="{{ $u->is_active ? 'user-round-x' : 'user-round-check' }}" class="size-4"></i>
            </button>
        </form>

        <form method="POST" action="{{ route('admin.users.destroy', $u) }}" data-confirm="Akun {{ $u->name }} akan dihapus." data-confirm-ok="Ya, hapus">
            @csrf
            @method('DELETE')
            <button type="submit" class="rounded-lg p-2 text-danger hover:bg-red-50 dark:hover:bg-red-950/40" aria-label="Hapus"><i data-lucide="trash-2" class="size-4"></i></button>
        </form>
    @endif
</div>
