<a href="{{ route($panel.'.siswa.show', $u) }}" class="flex items-center gap-3 hover:opacity-80">
    <x-avatar :user="$u" size="sm" />
    <span class="min-w-0">
        <span class="block truncate font-semibold text-slate-900 dark:text-white">{{ $u->name }}</span>
        <span class="block truncate text-xs text-slate-500">{{ $u->email }}</span>
    </span>
</a>
