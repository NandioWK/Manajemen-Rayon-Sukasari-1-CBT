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
@endphp
<x-layouts.base :title="$title">
    <div x-data="{ mobile: false, collapsed: (() => { try { return JSON.parse(localStorage.getItem('sidebar') || 'false'); } catch (e) { return false; } })() }"
         x-on:keydown.escape.window="mobile = false"
         x-init="$watch('collapsed', v => { try { localStorage.setItem('sidebar', JSON.stringify(v)); } catch (e) {} })"
         class="min-h-screen bg-[#EEF4F9] text-slate-800 dark:bg-[#09111B] dark:text-slate-100">

        <a href="#main-content" class="sr-only focus:not-sr-only focus:fixed focus:top-3 focus:left-3 focus:z-[60] focus:rounded-full focus:bg-[#0070E0] focus:px-4 focus:py-2 focus:text-xs focus:font-semibold focus:text-white">
            Lewati ke konten utama
        </a>

        {{-- Overlay mobile --}}
        <div x-show="mobile" x-cloak @click="mobile = false" class="fixed inset-0 z-40 bg-slate-950/45 backdrop-blur-xs lg:hidden" x-transition.opacity></div>

        {{-- Sidebar Frosted Ice-White --}}
        <aside :class="[mobile ? 'translate-x-0' : '-translate-x-full', collapsed ? 'lg:w-[4.25rem]' : 'lg:w-60']"
               class="fixed inset-y-0 left-0 z-50 flex w-60 flex-col border-r border-sky-200/70 bg-white/90 backdrop-blur-md overscroll-contain transition-[width,transform] duration-200 lg:translate-x-0 dark:border-slate-800 dark:bg-slate-900/95">

            {{-- Brand --}}
            <a href="{{ route('home') }}" title="Lihat Portal Publik" class="flex h-15 shrink-0 items-center gap-2.5 border-b border-sky-100 px-4 dark:border-slate-800">
                <img src="{{ asset('images/logo-wikrama.png') }}" alt="Logo SMK Wikrama Bogor" width="32" height="32" class="size-8 shrink-0 object-contain">
                <div :class="collapsed ? 'lg:hidden' : ''" class="min-w-0">
                    <p class="truncate text-sm font-semibold text-slate-900 dark:text-white" translate="no">SMK Wikrama</p>
                    <p class="truncate text-[11px] text-slate-500 dark:text-slate-400" translate="no">Rayon Sukasari 1</p>
                </div>
            </a>

            {{-- Navigasi --}}
            <nav class="flex-1 space-y-5 overflow-y-auto px-3 py-4" aria-label="Menu utama">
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
                            <p :class="collapsed ? 'lg:hidden' : ''" class="mb-1.5 px-3 text-[11px] font-medium text-slate-400 dark:text-slate-500">{{ $groupName }}</p>
                            <ul class="space-y-0.5">
                                @foreach ($visible as [$item, $routeName])
                                    @php
                                        $exists = \Illuminate\Support\Facades\Route::has($routeName);
                                        $active = $exists && request()->routeIs(...($item['match'] ?? [$routeName]));
                                    @endphp
                                    <li>
                                        @if ($exists)
                                            <a href="{{ route($routeName) }}"
                                               title="{{ $item['label'] }}"
                                               @click="mobile = false"
                                               @class([
                                                   'flex min-h-[36px] items-center gap-2.5 rounded-xl px-3 py-2 text-[13px] transition-colors',
                                                   'sidebar-active' => $active,
                                                   'font-medium text-slate-600 hover:bg-sky-50/70 hover:text-slate-900 dark:text-slate-300 dark:hover:bg-slate-800 dark:hover:text-white' => ! $active,
                                               ])
                                               @if($active) aria-current="page" @endif>
                                                <i data-lucide="{{ $item['icon'] }}" class="size-4 shrink-0 {{ $active ? 'text-[#0070E0] dark:text-sky-400' : 'text-slate-400' }}" aria-hidden="true"></i>
                                                <span :class="collapsed ? 'lg:hidden' : ''" class="truncate">{{ $item['label'] }}</span>
                                            </a>
                                        @else
                                            <span class="flex cursor-not-allowed items-center gap-2.5 rounded-xl px-3 py-2 text-[13px] text-slate-400">
                                                <i data-lucide="{{ $item['icon'] }}" class="size-4 shrink-0" aria-hidden="true"></i>
                                                <span :class="collapsed ? 'lg:hidden' : ''" class="truncate">{{ $item['label'] }}</span>
                                            </span>
                                        @endif
                                    </li>
                                @endforeach
                            </ul>
                        </div>
                    @endif
                @endforeach
            </nav>

            {{-- Footer user + logout --}}
            <div class="shrink-0 border-t border-sky-100 p-3 dark:border-slate-800">
                <a href="{{ route('profile.edit') }}" class="flex items-center gap-2.5 rounded-xl p-1.5 transition-colors hover:bg-sky-50/70 dark:hover:bg-slate-800">
                    <x-avatar :user="$user" size="sm" />
                    <div :class="collapsed ? 'lg:hidden' : ''" class="min-w-0 flex-1">
                        <p class="truncate text-xs font-semibold text-slate-900 dark:text-white">{{ $user->name }}</p>
                        <p class="truncate text-[11px] text-slate-500">{{ $user->isPengurus() ? ($user->jabatanPengurus()?->label() ?? 'Pengurus Rayon') : $user->role->label() }}</p>
                    </div>
                </a>
                <form method="POST" action="{{ route('logout') }}" class="mt-1.5">
                    @csrf
                    <button type="submit" class="flex min-h-[34px] w-full items-center gap-2 rounded-xl px-3 py-1.5 text-xs font-medium text-slate-600 transition-colors hover:bg-rose-50 hover:text-rose-600 dark:text-slate-400 dark:hover:bg-rose-950/40 dark:hover:text-rose-400">
                        <i data-lucide="log-out" class="size-4 shrink-0" aria-hidden="true"></i>
                        <span :class="collapsed ? 'lg:hidden' : ''">Keluar</span>
                    </button>
                </form>
            </div>
        </aside>

        {{-- Area Konten Utama --}}
        <div :class="collapsed ? 'lg:pl-[4.25rem]' : 'lg:pl-60'" class="transition-[padding-left] duration-200">

            {{-- Topbar Frosted --}}
            <header class="sticky top-0 z-30 flex h-15 items-center justify-between gap-4 border-b border-sky-200/60 bg-white/80 px-4 backdrop-blur-md sm:px-6 dark:border-slate-800 dark:bg-slate-900/85">
                <div class="flex min-w-0 items-center gap-2.5">
                    <button type="button" class="grid size-9 place-items-center rounded-full text-slate-600 transition-colors hover:bg-sky-50 lg:hidden dark:text-slate-300 dark:hover:bg-slate-800" @click="mobile = true" aria-label="Buka menu navigasi">
                        <i data-lucide="menu" class="size-5" aria-hidden="true"></i>
                    </button>
                    <button type="button" class="hidden size-8 place-items-center rounded-full text-slate-500 transition-colors hover:bg-sky-50 lg:grid dark:text-slate-400 dark:hover:bg-slate-800" @click="collapsed = !collapsed" aria-label="Ciutkan atau lebarkan sidebar">
                        <i data-lucide="panel-left" class="size-4" aria-hidden="true"></i>
                    </button>

                    @if (! empty($breadcrumbs))
                        <nav aria-label="Breadcrumb" class="hidden min-w-0 sm:flex items-center gap-1.5 text-xs text-slate-500">
                            <a href="{{ route('dashboard') }}" class="shrink-0 transition-colors hover:text-[#0070E0] dark:hover:text-sky-400">Beranda</a>
                            @foreach ($breadcrumbs as $k => $v)
                                @php
                                    $crumbLabel = is_string($k) ? $k : $v;
                                    $crumbUrl = is_string($k) ? $v : null;
                                @endphp
                                <span class="text-slate-300 dark:text-slate-600" aria-hidden="true">/</span>
                                @if ($crumbUrl && ! $loop->last)
                                    <a href="{{ $crumbUrl }}" class="truncate transition-colors hover:text-[#0070E0] dark:hover:text-sky-400">{{ $crumbLabel }}</a>
                                @elseif ($loop->last)
                                    <span class="truncate font-medium text-slate-800 dark:text-slate-200">{{ $crumbLabel }}</span>
                                @else
                                    <span class="truncate">{{ $crumbLabel }}</span>
                                @endif
                            @endforeach
                        </nav>
                    @endif
                </div>

                <div class="flex shrink-0 items-center gap-1.5">
                    <a href="{{ route('home') }}" target="_blank" rel="noopener noreferrer"
                       class="hidden md:inline-flex items-center gap-1.5 rounded-full border border-sky-200/80 bg-white px-3 py-1.5 text-xs font-medium text-slate-600 transition-colors hover:border-[#0A84FF] hover:text-[#0070E0] dark:border-slate-700 dark:bg-slate-800 dark:text-slate-300">
                        <i data-lucide="globe" class="size-3.5" aria-hidden="true"></i>
                        <span>Portal Publik</span>
                    </a>

                    <div x-data="themeToggle">
                        <button type="button" @click="toggle()" class="grid size-9 place-items-center rounded-full text-slate-500 transition-colors hover:bg-sky-50 hover:text-slate-800 dark:text-slate-400 dark:hover:bg-slate-800" aria-label="Ganti tema gelap atau terang">
                            <span x-show="!dark"><i data-lucide="moon" class="size-4" aria-hidden="true"></i></span>
                            <span x-show="dark" x-cloak><i data-lucide="sun" class="size-4 text-amber-400" aria-hidden="true"></i></span>
                        </button>
                    </div>

                    {{-- Lonceng notifikasi --}}
                    <div class="relative" x-data="notifBell({
                            unread: '{{ route('notifikasi.unread') }}',
                            read: '{{ route('notifikasi.read', ['notifikasi' => '__ID__']) }}',
                            readAll: '{{ route('notifikasi.read-all') }}',
                            initial: @js($notifBellInitial ?? null)
                         })" @click.outside="open = false" x-on:keydown.escape.window="open = false">
                        <button type="button" @click="open = !open" :aria-expanded="open.toString()" class="relative grid size-9 place-items-center rounded-full text-slate-500 transition-colors hover:bg-sky-50 hover:text-slate-800 dark:text-slate-400 dark:hover:bg-slate-800" aria-label="Buka notifikasi">
                            <i data-lucide="bell" class="size-4" aria-hidden="true"></i>
                            <span x-show="count > 0" x-cloak x-text="count > 9 ? '9+' : count"
                                  class="absolute top-1 right-1 grid min-w-4 place-items-center rounded-full bg-rose-600 px-1 text-[9px] font-bold leading-4 text-white tabular-nums"></span>
                        </button>

                        <div x-show="open" x-cloak x-transition.opacity
                             class="absolute right-0 mt-2 w-80 max-w-[calc(100vw-2rem)] overflow-hidden rounded-2xl border border-sky-200/80 bg-white/95 shadow-lg backdrop-blur-md overscroll-contain dark:border-slate-700 dark:bg-slate-900 z-50">
                            <div class="flex items-center justify-between border-b border-slate-100 px-4 py-3 dark:border-slate-800">
                                <p class="text-sm font-semibold text-slate-900 dark:text-white">Notifikasi</p>
                                <button type="button" x-show="count > 0" @click="markAll()" class="text-xs font-medium text-[#0070E0] hover:underline dark:text-sky-400">Tandai dibaca</button>
                            </div>
                            <ul class="max-h-72 divide-y divide-slate-100 overflow-y-auto dark:divide-slate-800" aria-live="polite">
                                <template x-for="item in items" :key="item.id">
                                    <li>
                                        <button type="button" @click="markRead(item)" class="w-full px-4 py-3 text-left transition-colors hover:bg-sky-50/50 dark:hover:bg-slate-800">
                                            <p class="text-xs font-semibold text-slate-900 dark:text-white" x-text="item.judul"></p>
                                            <p class="mt-0.5 line-clamp-2 text-xs text-slate-500" x-text="item.pesan"></p>
                                            <p class="mt-1 text-[10px] text-slate-400" x-text="item.waktu"></p>
                                        </button>
                                    </li>
                                </template>
                            </ul>
                            <div x-show="items.length === 0" class="px-4 py-6 text-center text-xs text-slate-400">
                                Tidak ada notifikasi baru.
                            </div>
                        </div>
                    </div>

                    {{-- Menu Profil --}}
                    <div class="relative" x-data="{ open: false }" @click.outside="open = false" x-on:keydown.escape.window="open = false">
                        <button type="button" @click="open = !open" :aria-expanded="open.toString()" class="flex items-center gap-2 rounded-full p-1 pr-2.5 transition-colors hover:bg-sky-50 dark:hover:bg-slate-800 text-left" aria-label="Menu akun pengguna">
                            <x-avatar :user="$user" size="sm" />
                            <span class="hidden text-xs font-medium text-slate-700 md:inline dark:text-slate-200">{{ \Illuminate\Support\Str::before($user->name, ' ') }}</span>
                            <i data-lucide="chevron-down" class="hidden size-3.5 text-slate-400 sm:block" aria-hidden="true"></i>
                        </button>

                        <div x-show="open" x-cloak x-transition.opacity
                             class="absolute right-0 mt-2 w-56 rounded-2xl border border-sky-200/80 bg-white/95 p-1.5 shadow-lg backdrop-blur-md dark:border-slate-700 dark:bg-slate-900 z-50">
                            <div class="px-3 py-2 border-b border-slate-100 dark:border-slate-800">
                                <p class="truncate text-xs font-semibold text-slate-900 dark:text-white">{{ $user->name }}</p>
                                <p class="truncate text-[11px] text-slate-500">{{ $user->email }}</p>
                            </div>
                            <a href="{{ route('profile.edit') }}" class="mt-1 flex items-center gap-2 rounded-xl px-3 py-2 text-xs font-medium text-slate-700 transition-colors hover:bg-sky-50/70 dark:text-slate-200 dark:hover:bg-slate-800">
                                <i data-lucide="user-round" class="size-3.5 text-slate-400" aria-hidden="true"></i> Profil saya
                            </a>
                            <a href="{{ route('profile.edit') }}#password" class="flex items-center gap-2 rounded-xl px-3 py-2 text-xs font-medium text-slate-700 transition-colors hover:bg-sky-50/70 dark:text-slate-200 dark:hover:bg-slate-800">
                                <i data-lucide="key-round" class="size-3.5 text-slate-400" aria-hidden="true"></i> Ganti kata sandi
                            </a>
                            <form method="POST" action="{{ route('logout') }}" class="mt-1 border-t border-slate-100 pt-1 dark:border-slate-800">
                                @csrf
                                <button type="submit" class="flex w-full items-center gap-2 rounded-xl px-3 py-2 text-xs font-medium text-rose-600 transition-colors hover:bg-rose-50 dark:text-rose-400 dark:hover:bg-rose-950/40">
                                    <i data-lucide="log-out" class="size-3.5" aria-hidden="true"></i> Keluar
                                </button>
                            </form>
                        </div>
                    </div>
                </div>
            </header>

            {{-- Konten --}}
            <main id="main-content" class="mx-auto max-w-7xl space-y-6 px-4 py-6 sm:px-6 lg:px-8">
                @if (! empty($daruratBanner))
                    <a href="{{ route('pengumuman.show', $daruratBanner) }}" class="flex items-start gap-3 rounded-2xl border border-rose-200 bg-rose-600 px-4 py-3 text-sm text-white transition-colors hover:bg-rose-700">
                        <i data-lucide="siren" class="mt-0.5 size-4 shrink-0" aria-hidden="true"></i>
                        <div class="min-w-0">
                            <p class="font-semibold">Pengumuman Darurat: {{ $daruratBanner->title }}</p>
                            <p class="mt-0.5 line-clamp-1 text-xs text-rose-100">{{ \Illuminate\Support\Str::limit($daruratBanner->content, 140) }}</p>
                        </div>
                    </a>
                @endif

                <x-flash />

                @isset($header)
                    <div class="flex flex-wrap items-center justify-between gap-3">
                        {{ $header }}
                    </div>
                @endisset

                {{ $slot }}
            </main>

            <footer class="px-6 py-6 text-center text-xs text-slate-400">
                &copy; {{ date('Y') }} SMK Wikrama Bogor · Rayon Sukasari 1
            </footer>
        </div>
    </div>
</x-layouts.base>
