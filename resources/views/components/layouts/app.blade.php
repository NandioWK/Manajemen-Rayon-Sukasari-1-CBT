@props(['title' => null, 'breadcrumbs' => []])
@php
    $user = auth()->user();
    if ($user->isPengurus()) {
        $user->loadMissing('latestStrukturPengurus');
    }
    $groups = config('navigation');

    $resolveRouteForUser = function (array $item) use ($user): ?string {
        $caps = isset($item['pengurus_cap']) ? (array) $item['pengurus_cap'] : null;

        if ($user->isPengurus() && isset($item['routes']['pengurus'])) {
            $allowed = $caps === null
                || collect($caps)->contains(fn (string $cap) => $user->canPengurus($cap));

            if ($allowed) {
                return $item['routes']['pengurus'];
            }
        }

        return $item['routes'][$user->role->value] ?? null;
    };

    $paletteItems = [];
    foreach ($groups as $groupName => $items) {
        foreach ($items as $item) {
            $routeName = $resolveRouteForUser($item);
            if ($routeName && \Illuminate\Support\Facades\Route::has($routeName)) {
                $paletteItems[] = [
                    'label' => $item['label'],
                    'group' => $groupName,
                    'icon'  => $item['icon'],
                    'url'   => route($routeName),
                    'keywords' => $groupName . ' ' . $item['label'],
                ];
            }
        }
    }
    $paletteItems[] = ['label' => 'Buka Portal Publik', 'group' => 'Navigasi Cepat', 'icon' => 'globe', 'url' => route('home'), 'keywords' => 'landing beranda publik'];
    $paletteItems[] = ['label' => 'Ganti Tema Gelap / Terang', 'group' => 'Preferensi', 'icon' => 'sun-moon', 'action' => 'toggle-theme', 'keywords' => 'dark light mode tema'];
@endphp
<x-layouts.base :title="$title">
    <div id="scroll-progress-bar" class="scroll-progress-bar" aria-hidden="true"></div>

    <div x-data="{ mobile: false, collapsed: (() => { try { return JSON.parse(localStorage.getItem('sidebar') || 'false'); } catch (e) { return false; } })() }"
         x-init="$watch('collapsed', v => { try { localStorage.setItem('sidebar', JSON.stringify(v)); } catch (e) {} })"
         class="min-h-screen bg-[#F0F3FC] dark:bg-[#0B0F19] text-slate-800 dark:text-slate-100">

        {{-- Overlay mobile --}}
        <div x-show="mobile" x-cloak @click="mobile = false" class="fixed inset-0 z-40 bg-slate-900/60 backdrop-blur-xs lg:hidden" x-transition.opacity></div>

        {{-- SIDEBAR HIREISM STYLE --}}
        <aside :class="[mobile ? 'translate-x-0' : '-translate-x-full', collapsed ? 'lg:w-[5rem]' : 'lg:w-64']"
               class="fixed inset-y-0 left-0 z-50 flex w-64 flex-col border-r border-slate-100 bg-white transition-all duration-300 lg:translate-x-0 dark:border-slate-800/80 dark:bg-slate-900 shadow-[4px_0_24px_rgba(76,93,241,0.03)]">

            {{-- Sidebar Brand Header --}}
            <a href="{{ route('home') }}" title="Lihat Portal Publik" class="group flex h-20 shrink-0 items-center gap-3 px-5 border-b border-slate-100/80 dark:border-slate-800/60">
                <div class="grid size-10 shrink-0 place-items-center rounded-2xl bg-white p-1 shadow-md ring-1 ring-slate-200/80 dark:bg-slate-800 dark:ring-slate-700 transition-transform duration-300 group-hover:scale-105 group-hover:-rotate-3">
                    <img src="{{ asset('images/logo-wikrama.png') }}" alt="Logo SMK Wikrama Bogor" class="size-full object-contain">
                </div>
                <div :class="collapsed ? 'lg:hidden' : ''" class="min-w-0 transition-opacity duration-200">
                    <p class="truncate font-display text-base font-extrabold tracking-tight text-slate-900 group-hover:text-[#4C5DF1] transition-colors dark:text-white">SMK WIKRAMA</p>
                    <p class="truncate text-[11px] font-medium text-slate-400">Rayon Sukasari 1</p>
                </div>
            </a>

            {{-- Navigation Items --}}
            <nav class="flex-1 space-y-6 overflow-y-auto px-4 py-5" aria-label="Menu utama">
                @foreach ($groups as $groupName => $items)
                    @php
                        $visible = [];
                        foreach ($items as $item) {
                            $routeName = $resolveRouteForUser($item);
                            if ($routeName) { $visible[] = [$item, $routeName]; }
                        }
                    @endphp

                    @if ($visible)
                        <div>
                            <p :class="collapsed ? 'lg:hidden' : ''" class="mb-2 px-3 text-[10px] font-bold uppercase tracking-wider text-slate-400 dark:text-slate-500">{{ $groupName }}</p>
                            <ul class="space-y-1">
                                @foreach ($visible as [$item, $routeName])
                                    @php
                                        $exists = \Illuminate\Support\Facades\Route::has($routeName);
                                        $active = $exists && request()->routeIs(...($item['match'] ?? [$routeName]));
                                    @endphp
                                    <li>
                                        @if ($exists)
                                            <a href="{{ route($routeName) }}"
                                               title="{{ $item['label'] }}"
                                               @class([
                                                   'group flex items-center gap-3.5 rounded-2xl px-3.5 py-3 text-sm font-semibold transition-all duration-200',
                                                   'hire-active-pill shadow-xs' => $active,
                                                   'text-slate-500 hover:translate-x-0.5 hover:text-brand hover:bg-brand-50/70 dark:text-slate-400 dark:hover:bg-slate-800 dark:hover:text-white' => ! $active,
                                               ])
                                               @if($active) aria-current="page" @endif>
                                                <i data-lucide="{{ $item['icon'] }}" class="size-5 shrink-0 transition-transform duration-200 group-hover:scale-110 {{ $active ? 'text-[#4C5DF1] dark:text-[#A5B4FC]' : 'text-slate-400 group-hover:text-brand' }}"></i>
                                                <span :class="collapsed ? 'lg:hidden' : ''" class="truncate">{{ $item['label'] }}</span>
                                            </a>
                                        @else
                                            <span title="{{ $item['label'] }} — segera hadir"
                                                  class="flex cursor-not-allowed items-center gap-3.5 rounded-2xl px-3.5 py-3 text-sm font-medium text-slate-300 dark:text-slate-600">
                                                <i data-lucide="{{ $item['icon'] }}" class="size-5 shrink-0"></i>
                                                <span :class="collapsed ? 'lg:hidden' : ''" class="flex-1 truncate">{{ $item['label'] }}</span>
                                                <span :class="collapsed ? 'lg:hidden' : ''" class="rounded-md bg-slate-100 px-1.5 py-0.5 text-[9px] font-bold uppercase text-slate-400 dark:bg-slate-800">Soon</span>
                                            </span>
                                        @endif
                                    </li>
                                @endforeach
                            </ul>
                        </div>
                    @endif
                @endforeach
            </nav>

            {{-- Kartu user + logout Hireism style --}}
            <div class="shrink-0 border-t border-slate-100/80 p-4 dark:border-slate-800/80 bg-slate-50/50 dark:bg-slate-900/50">
                <a href="{{ route('profile.edit') }}" class="flex items-center gap-3 rounded-2xl p-2 transition hover:bg-white dark:hover:bg-slate-800">
                    <x-avatar :user="$user" size="sm" class="rounded-2xl ring-2 ring-brand-100 dark:ring-brand-900" />
                    <div :class="collapsed ? 'lg:hidden' : ''" class="min-w-0 flex-1">
                        <p class="truncate text-sm font-bold text-slate-800 dark:text-white">{{ $user->name }}</p>
                        <p class="truncate text-xs text-slate-400">{{ $user->isPengurus() ? ($user->jabatanPengurus()?->label() ?? 'Pengurus Rayon') : $user->role->label() }}</p>
                    </div>
                </a>
                <form method="POST" action="{{ route('logout') }}" class="mt-2">
                    @csrf
                    <button type="submit" class="flex w-full items-center gap-3 rounded-2xl px-3.5 py-2.5 text-xs font-semibold text-slate-500 transition hover:bg-rose-50 hover:text-rose-600 dark:hover:bg-rose-950/40 dark:hover:text-rose-400">
                        <i data-lucide="log-out" class="size-4 shrink-0 text-slate-400"></i>
                        <span :class="collapsed ? 'lg:hidden' : ''">Keluar (Logout)</span>
                    </button>
                </form>
            </div>
        </aside>

        {{-- MAIN CONTENT AREA --}}
        <div :class="collapsed ? 'lg:pl-[5rem]' : 'lg:pl-64'" class="transition-all duration-300">

            {{-- TOPBAR HIREISM STYLE --}}
            <header class="sticky top-0 z-30 flex h-20 items-center justify-between gap-4 border-b border-slate-100/80 bg-white/85 px-6 backdrop-blur-md dark:border-slate-800/80 dark:bg-slate-900/85 shadow-[0_2px_15px_rgba(76,93,241,0.02)]">
                <div class="flex items-center gap-3">
                    <button type="button" class="rounded-2xl p-2 text-slate-500 transition hover:bg-slate-100 lg:hidden dark:text-slate-300 dark:hover:bg-slate-800" @click="mobile = true" aria-label="Buka menu">
                        <i data-lucide="menu" class="size-5"></i>
                    </button>
                    <button type="button" class="hidden rounded-2xl p-2 text-slate-400 transition hover:bg-slate-100 hover:text-slate-700 lg:block dark:hover:bg-slate-800 dark:hover:text-slate-200" @click="collapsed = !collapsed" aria-label="Ciutkan sidebar">
                        <i data-lucide="panel-left" class="size-5"></i>
                    </button>

                    {{-- Command Palette Trigger (⌘K) --}}
                    <button type="button"
                            @click="$dispatch('open-command-palette')"
                            class="group hidden sm:flex w-56 md:w-64 lg:w-72 items-center justify-between rounded-2xl border border-slate-200/80 bg-slate-50/80 px-3.5 py-2.5 text-left text-xs text-slate-400 transition-all hover:border-[#4C5DF1]/50 hover:bg-white hover:shadow-xs dark:border-slate-700 dark:bg-slate-800 dark:hover:border-indigo-400/60"
                            aria-label="Cari cepat menu atau modul (Ctrl+K)">
                        <span class="flex items-center gap-2.5 truncate">
                            <i data-lucide="search" class="size-4 text-slate-400 transition-colors group-hover:text-[#4C5DF1]"></i>
                            <span>Cari cepat menu…</span>
                        </span>
                        <kbd class="rounded-lg border border-slate-200 bg-white px-1.5 py-0.5 text-[9px] font-bold text-slate-400 shadow-2xs dark:border-slate-600 dark:bg-slate-700 dark:text-slate-300">⌘K</kbd>
                    </button>

                    {{-- Quick CTA Button --}}
                    @if(auth()->user()->isAdmin())
                        <a href="{{ route('admin.siswa.create') }}" class="btn-shimmer hidden sm:inline-flex items-center gap-1.5 rounded-xl bg-[#4C5DF1] px-3.5 py-2.5 text-xs font-bold text-white shadow-md shadow-indigo-500/25 hover:bg-indigo-600 active:scale-95 transition">
                            <i data-lucide="plus" class="size-3.5"></i> Add New
                        </a>
                    @elseif(auth()->user()->isGuru())
                        <a href="{{ route('guru.jurnal.create') }}" class="btn-shimmer hidden sm:inline-flex items-center gap-1.5 rounded-xl bg-[#4C5DF1] px-3.5 py-2.5 text-xs font-bold text-white shadow-md shadow-indigo-500/25 hover:bg-indigo-600 active:scale-95 transition">
                            <i data-lucide="plus" class="size-3.5"></i> Catat Baru
                        </a>
                    @else
                        <a href="{{ route('siswa.piket.index') }}" class="btn-shimmer hidden sm:inline-flex items-center gap-1.5 rounded-xl bg-[#4C5DF1] px-3.5 py-2.5 text-xs font-bold text-white shadow-md shadow-indigo-500/25 hover:bg-indigo-600 active:scale-95 transition">
                            <i data-lucide="spray-can" class="size-3.5"></i> Lapor Piket 5R
                        </a>
                    @endif
                </div>

                {{-- Right Actions --}}
                <div class="flex items-center gap-1.5 sm:gap-2.5">
                    <a href="{{ route('home') }}" target="_blank" title="Lihat Portal Publik"
                       class="hidden md:inline-flex items-center gap-1.5 rounded-2xl px-3 py-2 text-xs font-semibold text-slate-500 transition hover:bg-slate-100 hover:text-[#4C5DF1] dark:text-slate-400 dark:hover:bg-slate-800 dark:hover:text-white">
                        <i data-lucide="globe" class="size-4"></i>
                        <span>Portal</span>
                    </a>

                    @if(auth()->user()->isAdmin())
                        <a href="{{ route('admin.master.index') }}" title="Pengaturan & Master Data" class="group rounded-2xl p-2.5 text-slate-400 hover:text-slate-700 hover:bg-slate-100 dark:hover:bg-slate-800 dark:hover:text-slate-200 transition">
                            <i data-lucide="settings" class="size-5 transition-transform duration-300 group-hover:rotate-45"></i>
                        </a>
                    @endif

                    {{-- Dark mode toggle --}}
                    <div x-data="themeToggle">
                        <button type="button" @click="toggle()" class="group rounded-2xl p-2.5 text-slate-400 hover:text-slate-700 hover:bg-slate-100 dark:hover:bg-slate-800 dark:hover:text-slate-200 transition" aria-label="Ganti tema">
                            <span x-show="!dark"><i data-lucide="moon" class="size-5 transition-transform duration-300 group-hover:-rotate-12"></i></span>
                            <span x-show="dark" x-cloak><i data-lucide="sun" class="size-5 text-amber-400 transition-transform duration-300 group-hover:rotate-45"></i></span>
                        </button>
                    </div>

                    {{-- Lonceng notifikasi --}}
                    <div class="relative" x-data="notifBell({
                            unread: '{{ route('notifikasi.unread') }}',
                            read: '{{ route('notifikasi.read', ['notifikasi' => '__ID__']) }}',
                            readAll: '{{ route('notifikasi.read-all') }}',
                            initial: @js($notifBellInitial ?? null)
                         })" @click.outside="open = false">
                        <button type="button" @click="open = !open" class="relative rounded-2xl p-2.5 text-slate-400 hover:text-slate-700 hover:bg-slate-100 dark:hover:bg-slate-800 dark:hover:text-slate-200 transition" aria-label="Notifikasi">
                            <i data-lucide="bell" class="size-5"></i>
                            <span x-show="count > 0" x-cloak x-text="count > 9 ? '9+' : count"
                                  class="absolute top-1.5 right-1.5 grid min-w-4 place-items-center rounded-full bg-rose-500 px-1 text-[9px] font-bold leading-4 text-white ring-2 ring-white dark:ring-slate-900"></span>
                        </button>

                        <div x-show="open" x-cloak
                             x-transition:enter="transition ease-out duration-200"
                             x-transition:enter-start="opacity-0 scale-95 -translate-y-1"
                             x-transition:enter-end="opacity-100 scale-100 translate-y-0"
                             x-transition:leave="transition ease-in duration-150"
                             x-transition:leave-start="opacity-100 scale-100"
                             x-transition:leave-end="opacity-0 scale-95"
                             class="absolute right-0 mt-2 w-80 overflow-hidden rounded-3xl border border-slate-100 bg-white shadow-2xl dark:border-slate-700 dark:bg-slate-900 z-50">
                            <div class="flex items-center justify-between border-b border-slate-100 px-5 py-3.5 dark:border-slate-800">
                                <p class="font-display text-sm font-bold text-slate-900 dark:text-white">Notifikasi Rayon</p>
                                <button type="button" x-show="count > 0" @click="markAll()" class="text-xs font-semibold text-[#4C5DF1] hover:underline">Tandai dibaca</button>
                            </div>
                            <ul class="max-h-80 divide-y divide-slate-100 overflow-y-auto dark:divide-slate-800">
                                <template x-for="item in items" :key="item.id">
                                    <li>
                                        <button type="button" @click="markRead(item)" class="w-full px-5 py-3.5 text-left transition hover:bg-slate-50 dark:hover:bg-slate-800">
                                            <p class="text-sm font-semibold text-slate-900 dark:text-white" x-text="item.judul"></p>
                                            <p class="mt-0.5 line-clamp-2 text-xs text-slate-500" x-text="item.pesan"></p>
                                            <p class="mt-1 text-[10px] font-medium text-slate-400" x-text="item.waktu"></p>
                                        </button>
                                    </li>
                                </template>
                            </ul>
                            <div x-show="items.length === 0" class="px-4 py-8 text-center text-sm text-slate-400">
                                <i data-lucide="bell-off" class="mx-auto mb-2 size-6 text-slate-300"></i>
                                Tidak ada notifikasi baru.
                            </div>
                        </div>
                    </div>

                    {{-- User Profile Pill --}}
                    <div class="relative" x-data="{ open: false }" @click.outside="open = false">
                        <button type="button" @click="open = !open" class="flex items-center gap-3 rounded-2xl p-1.5 pl-2.5 transition hover:bg-slate-100 dark:hover:bg-slate-800 text-left" aria-label="Menu akun">
                            <div class="hidden text-right md:block">
                                <p class="truncate text-xs font-bold text-slate-800 dark:text-white leading-tight">{{ $user->name }}</p>
                                <p class="text-[10px] text-slate-400 font-medium">Lihat profil</p>
                            </div>
                            <x-avatar :user="$user" size="sm" class="rounded-xl shadow-xs ring-2 ring-indigo-100 dark:ring-indigo-900/50" />
                            <i data-lucide="chevron-down" class="hidden size-3.5 text-slate-400 transition-transform duration-200 sm:block" :class="open ? 'rotate-180' : ''"></i>
                        </button>

                        <div x-show="open" x-cloak
                             x-transition:enter="transition ease-out duration-200"
                             x-transition:enter-start="opacity-0 scale-95 -translate-y-1"
                             x-transition:enter-end="opacity-100 scale-100 translate-y-0"
                             x-transition:leave="transition ease-in duration-150"
                             x-transition:leave-start="opacity-100 scale-100"
                             x-transition:leave-end="opacity-0 scale-95"
                             class="absolute right-0 mt-2 w-64 rounded-3xl border border-slate-100 bg-white p-2.5 shadow-2xl dark:border-slate-700 dark:bg-slate-900 z-50">
                            <div class="px-3.5 py-2.5">
                                <p class="truncate text-sm font-bold text-slate-900 dark:text-white">{{ $user->name }}</p>
                                <p class="truncate text-xs text-slate-400">{{ $user->email }}</p>
                                <span class="mt-1.5 inline-block rounded-full bg-indigo-50 px-2 py-0.5 text-[10px] font-bold text-[#4C5DF1] dark:bg-indigo-950 dark:text-indigo-300">
                                    {{ $user->isPengurus() ? 'Pengurus Rayon' : $user->role->label() }}
                                </span>
                            </div>
                            <hr class="my-1.5 border-slate-100 dark:border-slate-800">
                            <a href="{{ route('profile.edit') }}" class="flex items-center gap-2.5 rounded-xl px-3.5 py-2.5 text-xs font-semibold text-slate-700 hover:bg-slate-50 dark:text-slate-200 dark:hover:bg-slate-800">
                                <i data-lucide="user-round" class="size-4 text-slate-400"></i> Profil saya
                            </a>
                            <a href="{{ route('profile.edit') }}#password" class="flex items-center gap-2.5 rounded-xl px-3.5 py-2.5 text-xs font-semibold text-slate-700 hover:bg-slate-50 dark:text-slate-200 dark:hover:bg-slate-800">
                                <i data-lucide="key-round" class="size-4 text-slate-400"></i> Ganti kata sandi
                            </a>
                            <form method="POST" action="{{ route('logout') }}">
                                @csrf
                                <button type="submit" class="flex w-full items-center gap-2.5 rounded-xl px-3.5 py-2.5 text-xs font-semibold text-rose-600 hover:bg-rose-50 dark:text-rose-400 dark:hover:bg-rose-950/40">
                                    <i data-lucide="log-out" class="size-4 text-rose-500"></i> Keluar
                                </button>
                            </form>
                        </div>
                    </div>
                </div>
            </header>

            {{-- MAIN PAGE CONTAINER --}}
            <main class="animate-page-enter mx-auto max-w-[96rem] space-y-6 px-4 py-7 sm:px-6 lg:px-8">
                {{-- Banner pengumuman darurat --}}
                @if (! empty($daruratBanner))
                    <a href="{{ route('pengumuman.show', $daruratBanner) }}" class="flex items-start gap-3 rounded-2xl border border-rose-200 bg-rose-600 px-5 py-3.5 text-sm text-white shadow-md shadow-rose-500/20 transition hover:bg-rose-700">
                        <i data-lucide="siren" class="mt-0.5 size-5 shrink-0 animate-bounce"></i>
                        <div>
                            <p class="font-bold">PENGUMUMAN DARURAT: {{ $daruratBanner->title }}</p>
                            <p class="line-clamp-1 text-white/90 text-xs mt-0.5">{{ \Illuminate\Support\Str::limit($daruratBanner->content, 140) }}</p>
                        </div>
                    </a>
                @endif

                <x-flash />

                {{-- Breadcrumbs Otomatis --}}
                @if (! empty($breadcrumbs))
                    <nav aria-label="Breadcrumb" class="flex flex-wrap items-center gap-1.5 text-xs font-medium text-slate-400">
                        <a href="{{ route('dashboard') }}" class="inline-flex items-center gap-1 hover:text-[#4C5DF1] transition-colors">
                            <i data-lucide="home" class="size-3.5"></i>
                            <span>Beranda</span>
                        </a>
                        @foreach ($breadcrumbs as $k => $v)
                            @php
                                $crumbLabel = is_string($k) ? $k : $v;
                                $crumbUrl = is_string($k) ? $v : null;
                            @endphp
                            <i data-lucide="chevron-right" class="size-3.5 text-slate-300 dark:text-slate-600"></i>
                            @if ($crumbUrl && ! $loop->last)
                                <a href="{{ $crumbUrl }}" class="hover:text-[#4C5DF1] transition-colors">{{ $crumbLabel }}</a>
                            @elseif ($loop->last)
                                <span class="font-bold text-slate-600 dark:text-slate-300">{{ $crumbLabel }}</span>
                            @else
                                <span>{{ $crumbLabel }}</span>
                            @endif
                        @endforeach
                    </nav>
                @endif

                @isset($header)
                    <div class="flex flex-wrap items-end justify-between gap-3">
                        {{ $header }}
                    </div>
                @endisset

                {{ $slot }}
            </main>

            <footer class="px-6 py-8 text-center text-xs text-slate-400">
                &copy; {{ date('Y') }} SMK Wikrama Bogor · Rayon Sukasari 1 Management
            </footer>
        </div>
    </div>

    {{-- Global Command Palette (Ctrl+K / ⌘K) --}}
    <div x-data="commandPalette(@js($paletteItems))"
         x-init="$watch('open', () => $nextTick(() => window.refreshIcons && window.refreshIcons())); $watch('query', () => { if (open) $nextTick(() => window.refreshIcons && window.refreshIcons()); })"
         x-show="open" x-cloak
         @keydown.escape.window="close()"
         class="fixed inset-0 z-50 flex items-start justify-center p-4 pt-16 sm:pt-24"
         role="dialog" aria-modal="true" aria-label="Navigasi Cepat Menu">
        <div x-show="open" x-transition.opacity.duration.150ms @click="close()" class="absolute inset-0 bg-slate-950/60 backdrop-blur-xs"></div>

        <div x-show="open"
             x-transition:enter="transition ease-out duration-200"
             x-transition:enter-start="opacity-0 scale-95 -translate-y-2"
             x-transition:enter-end="opacity-100 scale-100 translate-y-0"
             x-transition:leave="transition ease-in duration-150"
             x-transition:leave-start="opacity-100 scale-100"
             x-transition:leave-end="opacity-0 scale-95"
             class="relative w-full max-w-lg overflow-hidden rounded-3xl border border-slate-200 bg-white shadow-2xl dark:border-slate-800 dark:bg-slate-900">
            <div class="flex items-center gap-3 border-b border-slate-100 px-5 py-3.5 dark:border-slate-800">
                <i data-lucide="search" class="size-4.5 shrink-0 text-[#4C5DF1]"></i>
                <input x-ref="cmdInput"
                       x-model="query"
                       @input="selected = 0"
                       @keydown.arrow-down.prevent="move(1)"
                       @keydown.arrow-up.prevent="move(-1)"
                       @keydown.enter.prevent="go()"
                       type="text"
                       placeholder="Ketik nama menu, mis. piket, prestasi, kas, alumni…"
                       class="w-full bg-transparent text-sm font-medium text-slate-900 placeholder:text-slate-400 focus:outline-none dark:text-white">
                <button type="button" @click="close()" class="rounded-lg bg-slate-100 px-2 py-0.5 text-[10px] font-bold text-slate-500 dark:bg-slate-800 dark:text-slate-400">ESC</button>
            </div>

            <ul class="max-h-80 divide-y divide-slate-100/70 overflow-y-auto p-2 dark:divide-slate-800/70">
                <template x-for="(item, idx) in filtered" :key="item.label + idx">
                    <li>
                        <button type="button"
                                @click="go(item)"
                                @mouseenter="selected = idx"
                                :class="selected === idx ? 'bg-indigo-50 text-[#4C5DF1] dark:bg-indigo-950/60 dark:text-indigo-300' : 'text-slate-700 dark:text-slate-200'"
                                class="flex w-full items-center justify-between gap-3 rounded-2xl px-3.5 py-2.5 text-left text-xs font-semibold transition-colors">
                            <span class="flex items-center gap-3 min-w-0">
                                <span :class="selected === idx ? 'bg-[#4C5DF1] text-white' : 'bg-slate-100 text-slate-500 dark:bg-slate-800 dark:text-slate-400'"
                                      class="grid size-8 shrink-0 place-items-center rounded-xl transition-colors">
                                    <i :data-lucide="item.icon" class="size-4"></i>
                                </span>
                                <span class="truncate">
                                    <span class="block font-bold" x-text="item.label"></span>
                                    <span class="block text-[10px] opacity-70" x-text="item.group"></span>
                                </span>
                            </span>
                            <i data-lucide="corner-down-left" class="size-3.5 shrink-0 opacity-60"></i>
                        </button>
                    </li>
                </template>
                <li x-show="filtered.length === 0" class="py-8 text-center text-xs text-slate-400">
                    Menu tidak ditemukan untuk kata kunci tersebut.
                </li>
            </ul>
        </div>
    </div>
</x-layouts.base>
