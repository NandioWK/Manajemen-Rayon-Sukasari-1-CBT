@php
    $columns = array_merge(
        collect($cfg['columns'])->map(fn ($c) => ['data' => $c['data'], 'title' => $c['title'], 'orderable' => $c['orderable'] ?? true, 'html' => $c['html'] ?? false])->all(),
        [['data' => 'aksi', 'title' => 'Aksi', 'orderable' => false, 'html' => true, 'className' => 'text-right']],
    );
    $defaults = collect($cfg['fields'])->mapWithKeys(fn ($f) => [$f['name'] => ($f['type'] ?? '') === 'color' ? '#1E5AA8' : ''])->all();
    $reopen = $errors->any();
@endphp

<x-layouts.app :title="$cfg['label']" :breadcrumbs="['Master Data' => route('admin.master.index'), $cfg['label']]">
    <div x-data="{
            open: @js($reopen),
            mode: @js(old('_mode', 'create')),
            id: @js(old('_id')),
            values: @js($reopen ? old() : $defaults),
            defaults: @js($defaults),
            updateUrl: @js(route('admin.master.update', [$entity, '__ID__'])),
            storeUrl: @js(route('admin.master.store', $entity)),
            create() { this.mode = 'create'; this.id = null; this.values = { ...this.defaults }; this.open = true; this.$nextTick(() => window.refreshIcons()); },
            edit(detail) { this.mode = 'edit'; this.id = detail.id; this.values = { ...this.defaults, ...detail.values }; this.open = true; this.$nextTick(() => window.refreshIcons()); },
         }"
         @master-edit.window="edit($event.detail)" class="space-y-6">

        <div class="flex flex-wrap items-end justify-between gap-3">
            <div>
                <h1 class="font-display text-2xl font-extrabold text-brand dark:text-white">{{ $cfg['label'] }}</h1>
                <p class="text-sm text-slate-500">{{ $cfg['description'] }}</p>
            </div>
            <x-button type="button" icon="plus" @click="create()">Tambah {{ $cfg['label'] }}</x-button>
        </div>

        <x-card :padding="false">
            <x-datatable id="tbl-master" :url="route('admin.master.data', $entity)" :columns="$columns" :order="[[0, 'asc']]" />
        </x-card>

        {{-- Modal form tambah/ubah --}}
        <div x-show="open" x-cloak class="fixed inset-0 z-50 flex items-end justify-center p-4 sm:items-center" role="dialog" aria-modal="true" @keydown.escape.window="open = false">
            <div class="absolute inset-0 bg-slate-900/60" @click="open = false"></div>
            <div class="relative w-full overflow-hidden rounded-2xl bg-white shadow-2xl sm:max-w-lg dark:bg-slate-900">
                <header class="flex items-center justify-between border-b border-slate-100 px-6 py-4 dark:border-slate-800">
                    <h3 class="font-display text-lg font-bold" x-text="mode === 'create' ? 'Tambah {{ $cfg['label'] }}' : 'Ubah {{ $cfg['label'] }}'"></h3>
                    <button type="button" @click="open = false" class="rounded-lg p-1 text-slate-400 hover:bg-slate-100 dark:hover:bg-slate-800" aria-label="Tutup"><i data-lucide="x" class="size-5"></i></button>
                </header>

                <form method="POST" :action="mode === 'create' ? storeUrl : updateUrl.replace('__ID__', id)" class="space-y-4 p-6" novalidate>
                    @csrf
                    <input type="hidden" name="_method" :value="mode === 'create' ? 'POST' : 'PUT'">
                    <input type="hidden" name="_mode" :value="mode">
                    <input type="hidden" name="_id" :value="id">

                    @foreach ($cfg['fields'] as $f)
                        @php $err = $errors->first($f['name']); @endphp
                        <div>
                            <label for="m-{{ $f['name'] }}" class="mb-1.5 block text-sm font-semibold text-slate-700 dark:text-slate-200">
                                {{ $f['label'] }} @if (in_array('required', $f['rules'])) <span class="text-danger">*</span> @endif
                            </label>

                            @if ($f['type'] === 'select')
                                <select id="m-{{ $f['name'] }}" name="{{ $f['name'] }}" x-model="values.{{ $f['name'] }}"
                                        class="block w-full rounded-xl border bg-white px-3.5 py-2.5 text-sm shadow-sm dark:bg-slate-800 {{ $err ? 'border-danger' : 'border-slate-300 dark:border-slate-600' }}">
                                    <option value="">{{ $f['placeholder'] ?? 'Pilih' }}</option>
                                    @foreach ($options[$f['name']] ?? [] as $val => $text)
                                        <option value="{{ $val }}">{{ $text }}</option>
                                    @endforeach
                                </select>
                            @elseif ($f['type'] === 'textarea')
                                <textarea id="m-{{ $f['name'] }}" name="{{ $f['name'] }}" rows="3" x-model="values.{{ $f['name'] }}"
                                          class="block w-full rounded-xl border bg-white px-3.5 py-2.5 text-sm shadow-sm dark:bg-slate-800 {{ $err ? 'border-danger' : 'border-slate-300 dark:border-slate-600' }}"></textarea>
                            @else
                                <input id="m-{{ $f['name'] }}" type="{{ $f['type'] }}" name="{{ $f['name'] }}" x-model="values.{{ $f['name'] }}"
                                       class="block w-full rounded-xl border bg-white px-3.5 py-2.5 text-sm shadow-sm dark:bg-slate-800 {{ $f['type'] === 'color' ? 'h-11 p-1' : '' }} {{ $err ? 'border-danger' : 'border-slate-300 dark:border-slate-600' }}">
                            @endif

                            @isset($f['hint'])<p class="mt-1.5 text-xs text-slate-500">{{ $f['hint'] }}</p>@endisset
                            @if ($err)<p class="mt-1.5 text-xs font-medium text-danger" role="alert">{{ $err }}</p>@endif
                        </div>
                    @endforeach

                    <div class="flex justify-end gap-2 pt-2">
                        <x-button type="button" variant="outline" @click="open = false">Batal</x-button>
                        <x-button type="submit" icon="save">Simpan</x-button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</x-layouts.app>
