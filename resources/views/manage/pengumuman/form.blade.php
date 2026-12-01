@php $edit = $p->exists; @endphp
<x-layouts.app :title="$edit ? 'Ubah Pengumuman' : 'Buat Pengumuman'" :breadcrumbs="['Pengumuman' => route($panel.'.pengumuman.index'), $edit ? 'Ubah' : 'Buat']">
    <x-slot:header>
        <h1 class="font-display text-2xl font-extrabold text-brand dark:text-white">{{ $edit ? 'Ubah Pengumuman' : 'Buat Pengumuman' }}</h1>
    </x-slot:header>

    <x-card>
        <form method="POST" action="{{ $edit ? route($panel.'.pengumuman.update', $p) : route($panel.'.pengumuman.store') }}" enctype="multipart/form-data" class="grid gap-5 md:grid-cols-2" novalidate>
            @csrf
            @if ($edit) @method('PUT') @endif

            @if ($rayons->count() > 1)
                <x-select name="rayon_id" label="Untuk Rayon" placeholder="Pilih rayon" :selected="$p->rayon_id" :options="$rayons->pluck('name', 'id')->all()" required class="md:col-span-2" />
            @else
                <input type="hidden" name="rayon_id" value="{{ $p->rayon_id ?? $rayons->first()?->id ?? 1 }}">
            @endif

            <x-input name="title" label="Judul" :value="$p->title" required class="md:col-span-2" hint="Minimal 5 karakter." />
            <x-textarea name="content" label="Isi Pengumuman" :value="$p->content" rows="6" required class="md:col-span-2" />

            @php
                $priorityOptions = $panel === 'pengurus'
                    ? ['biasa' => 'Biasa', 'penting' => 'Penting']
                    : ['biasa' => 'Biasa', 'penting' => 'Penting', 'darurat' => 'Darurat (banner merah)'];
            @endphp
            <x-select name="priority" label="Prioritas" :selected="$p->priority?->value ?? 'biasa'" required
                      :options="$priorityOptions" />

            <div class="flex items-end pb-1">
                <input type="hidden" name="is_pinned" value="0">
                <label class="flex items-center gap-2 text-sm font-medium">
                    <input type="checkbox" name="is_pinned" value="1" @checked(old('is_pinned', $p->is_pinned)) class="size-4 rounded border-slate-300 text-brand">
                    Sematkan di atas (pin)
                </label>
            </div>

            <x-input name="published_at" type="datetime-local" label="Jadwal Tayang" :value="$p->published_at?->format('Y-m-d\TH:i')" hint="Kosongkan untuk tayang sekarang." />
            <x-input name="expired_at" type="datetime-local" label="Kedaluwarsa (opsional)" :value="$p->expired_at?->format('Y-m-d\TH:i')" />

            <x-input name="attachment" type="file" label="Lampiran (opsional)" accept=".pdf,.jpg,.jpeg,.png,.docx,.xlsx" hint="PDF/JPG/PNG/DOCX/XLSX, maksimal 2MB." class="md:col-span-2" />

            <div class="flex justify-end gap-2 md:col-span-2">
                <x-button :href="route($panel.'.pengumuman.index')" variant="outline">Batal</x-button>
                <x-button type="submit" icon="send">{{ $edit ? 'Simpan' : 'Terbitkan' }}</x-button>
            </div>
        </form>
    </x-card>
</x-layouts.app>
