<x-layouts.app title="Pengumuman" :breadcrumbs="['Pengumuman']">
    <x-slot:header>
        <div>
            <h1 class="font-display text-2xl font-extrabold text-brand dark:text-white">Pengumuman Rayon</h1>
            <p class="text-sm text-slate-500">Informasi terbaru dari guru pembimbing dan pengurus.</p>
        </div>
    </x-slot:header>

    @forelse ($items as $p)
        <a href="{{ route('pengumuman.show', $p) }}" class="block rounded-2xl border border-slate-200 bg-white p-5 shadow-soft transition hover:-translate-y-0.5 hover:border-brand-500 dark:border-slate-800 dark:bg-slate-900">
            <div class="mb-2 flex flex-wrap items-center gap-2">
                <x-badge :variant="$p->priority->badge()">{{ ucfirst($p->priority->value) }}</x-badge>
                @if ($p->is_pinned)<x-badge variant="warning">📌</x-badge>@endif
                <span class="text-xs text-slate-500">{{ $p->published_at?->diffForHumans() }} · {{ $p->author?->name }}</span>
            </div>
            <h2 class="font-display text-lg font-bold">{{ $p->title }}</h2>
            <p class="mt-1 line-clamp-2 text-sm text-slate-600 dark:text-slate-400">{{ $p->content }}</p>
        </a>
    @empty
        <x-card><x-empty-state icon="megaphone" title="Belum ada pengumuman" description="Pengumuman dari guru akan muncul di sini." /></x-card>
    @endforelse

    {{ $items->links() }}
</x-layouts.app>
