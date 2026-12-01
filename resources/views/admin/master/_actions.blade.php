@php
    $values = collect($cfg['fields'])->mapWithKeys(fn ($f) => [$f['name'] => $row->{$f['name']} instanceof \BackedEnum ? $row->{$f['name']}->value : $row->{$f['name']}])->all();
@endphp
<div class="flex items-center justify-end gap-1.5">
    <button type="button" @click="$dispatch('master-edit', { id: {{ $row->id }}, values: {{ \Illuminate\Support\Js::from($values) }} })"
            class="rounded-lg p-2 text-brand-600 hover:bg-brand-50 dark:hover:bg-slate-800" aria-label="Ubah">
        <i data-lucide="pencil" class="size-4"></i>
    </button>
    <form method="POST" action="{{ route('admin.master.destroy', [$entity, $row->id]) }}"
          data-confirm="Data ini akan dihapus permanen." data-confirm-ok="Ya, hapus">
        @csrf
        @method('DELETE')
        <button type="submit" class="rounded-lg p-2 text-danger hover:bg-red-50 dark:hover:bg-red-950/40" aria-label="Hapus">
            <i data-lucide="trash-2" class="size-4"></i>
        </button>
    </form>
</div>
