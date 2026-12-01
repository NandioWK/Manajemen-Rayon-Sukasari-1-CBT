<x-layouts.app :title="'Profil Talenta - ' . $talenta->user?->name" :breadcrumbs="['Talenta' => route($panel . '.talenta.index'), $talenta->user?->name]">
    <x-slot:header>
        <div>
            <h1 class="font-display text-2xl font-extrabold text-brand dark:text-white">{{ $talenta->user?->name }}</h1>
            <p class="text-sm text-slate-500">{{ $talenta->user?->rombel?->nama ?? '-' }} · Rayon Sukasari 1</p>
        </div>
        <div class="flex items-center gap-2">
            <form method="POST" action="{{ route($panel . '.talenta.feature', $talenta) }}">
                @csrf
                @method('PATCH')
                <x-button type="submit" variant="secondary" icon="star">
                    {{ $talenta->is_featured ? 'Hapus dari Unggulan' : 'Jadikan Talenta Unggulan' }}
                </x-button>
            </form>

            <form method="POST" action="{{ route($panel . '.talenta.verify', $talenta) }}">
                @csrf
                @method('PATCH')
                <x-button type="submit" variant="outline" icon="check-circle">
                    {{ $talenta->is_verified ? 'Sembunyikan dari Publik' : 'Verifikasi & Tayangkan' }}
                </x-button>
            </form>

            <x-button :href="route($panel . '.talenta.index')" variant="outline" icon="arrow-left">Kembali</x-button>
        </div>
    </x-slot:header>

    <div class="grid gap-6 lg:grid-cols-3">
        {{-- Profile Info --}}
        <x-card class="space-y-4">
            <div class="flex items-center gap-3">
                <div class="grid size-14 place-items-center rounded-2xl bg-teal-100 font-bold text-xl text-teal-800 dark:bg-teal-950 dark:text-teal-300">
                    {{ strtoupper(substr($talenta->user?->name ?? '?', 0, 1)) }}
                </div>
                <div>
                    <h3 class="font-bold text-slate-900 dark:text-white">{{ $talenta->user?->name }}</h3>
                    <p class="text-xs text-slate-500">{{ $talenta->headline ?: 'Siswa Rayon Sukasari 1' }}</p>
                </div>
            </div>

            <div class="border-t border-slate-100 pt-3 dark:border-slate-800 space-y-3 text-sm">
                @if ($talenta->bio)
                    <div>
                        <span class="block text-xs font-semibold uppercase tracking-wider text-slate-400">Bio Singkat</span>
                        <p class="mt-1 text-slate-600 dark:text-slate-300 text-xs leading-relaxed">{{ $talenta->bio }}</p>
                    </div>
                @endif

                @if (!empty($talenta->keahlian))
                    <div>
                        <span class="block text-xs font-semibold uppercase tracking-wider text-slate-400">Keahlian & Kemampuan</span>
                        <div class="mt-2 flex flex-wrap gap-1.5">
                            @foreach ($talenta->keahlian as $skill)
                                <span class="rounded-lg bg-teal-50 px-2.5 py-1 text-xs font-bold text-teal-700 dark:bg-teal-950/70 dark:text-teal-300">
                                    {{ $skill }}
                                </span>
                            @endforeach
                        </div>
                    </div>
                @endif

                @if ($talenta->minat)
                    <div>
                        <span class="block text-xs font-semibold uppercase tracking-wider text-slate-400">Minat & Hobi</span>
                        <p class="mt-1 text-xs text-slate-600 dark:text-slate-300">{{ $talenta->minat }}</p>
                    </div>
                @endif

                <div class="border-t border-slate-100 pt-3 dark:border-slate-800 space-y-2">
                    <span class="block text-xs font-semibold uppercase tracking-wider text-slate-400">Tautan & Portofolio</span>
                    @if ($talenta->portofolio_url)
                        <a href="{{ $talenta->portofolio_url }}" target="_blank" class="flex items-center gap-2 text-xs text-teal-600 hover:underline">
                            <i data-lucide="globe" class="size-3.5"></i> Website Portofolio
                        </a>
                    @endif
                    @if ($talenta->github)
                        <a href="https://github.com/{{ ltrim($talenta->github, '@') }}" target="_blank" class="flex items-center gap-2 text-xs text-slate-700 hover:underline dark:text-slate-300">
                            <i data-lucide="code" class="size-3.5"></i> GitHub: {{ $talenta->github }}
                        </a>
                    @endif
                    @if ($talenta->linkedin)
                        <a href="{{ str_starts_with($talenta->linkedin, 'http') ? $talenta->linkedin : 'https://linkedin.com/in/' . $talenta->linkedin }}" target="_blank" class="flex items-center gap-2 text-xs text-blue-600 hover:underline">
                            <i data-lucide="briefcase" class="size-3.5"></i> LinkedIn Profile
                        </a>
                    @endif
                </div>
            </div>
        </x-card>

        {{-- Karya & Portofolio --}}
        <div class="space-y-4 lg:col-span-2">
            <x-card>
                <div class="mb-4 flex items-center justify-between">
                    <h3 class="font-bold text-slate-900 dark:text-white">Portofolio & Karya Siswa ({{ $talenta->karyas->count() }})</h3>
                </div>

                @if ($talenta->karyas->isNotEmpty())
                    <div class="grid gap-4 sm:grid-cols-2">
                        @foreach ($talenta->karyas as $karya)
                            <div class="overflow-hidden rounded-xl border border-slate-100 bg-slate-50 p-4 dark:border-slate-800 dark:bg-slate-900">
                                @if ($karya->gambar)
                                    <img src="{{ Storage::url($karya->gambar) }}" alt="{{ $karya->judul }}" class="mb-3 h-40 w-full rounded-lg object-cover">
                                @endif
                                <h4 class="font-bold text-slate-900 dark:text-white">{{ $karya->judul }}</h4>
                                @if ($karya->deskripsi)
                                    <p class="mt-1 text-xs text-slate-600 dark:text-slate-400">{{ $karya->deskripsi }}</p>
                                @endif
                                @if ($karya->link)
                                    <a href="{{ $karya->link }}" target="_blank" class="mt-2 inline-flex items-center gap-1 text-xs font-semibold text-teal-600 hover:underline">
                                        <i data-lucide="external-link" class="size-3"></i> Buka Tautan Karya
                                    </a>
                                @endif
                            </div>
                        @endforeach
                    </div>
                @else
                    <p class="py-8 text-center text-xs text-slate-400">Siswa belum mengunggah karya portofolio.</p>
                @endif
            </x-card>
        </div>
    </div>
</x-layouts.app>

