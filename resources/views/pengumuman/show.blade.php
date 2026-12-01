<x-layouts.app :title="$p->title" :breadcrumbs="['Pengumuman', \Illuminate\Support\Str::limit($p->title, 40)]">
    <x-card>
        <div class="mb-3 flex flex-wrap items-center gap-2">
            <x-badge :variant="$p->priority->badge()">{{ ucfirst($p->priority->value) }}</x-badge>
            @if ($p->is_pinned)<x-badge variant="warning">📌 Disematkan</x-badge>@endif
            <span class="text-xs text-slate-500">{{ $p->rayon?->name }} · {{ $p->published_at?->translatedFormat('d F Y H:i') }} · oleh {{ $p->author?->name }}</span>
        </div>

        <h1 class="font-display text-2xl font-extrabold text-brand dark:text-white">{{ $p->title }}</h1>
        <div class="mt-4 whitespace-pre-line text-slate-700 dark:text-slate-300">{{ $p->content }}</div>

        @if ($p->attachment)
            <a href="{{ \Illuminate\Support\Facades\Storage::disk('public')->url($p->attachment) }}" target="_blank" rel="noopener"
               class="mt-6 inline-flex items-center gap-2 rounded-xl border border-slate-200 px-4 py-2 text-sm font-semibold text-brand-600 hover:bg-brand-50 dark:border-slate-700">
                <i data-lucide="paperclip" class="size-4"></i> Unduh lampiran
            </a>
        @endif
    </x-card>
</x-layouts.app>
