@php
    $edit = $kas->exists;
@endphp

<x-layouts.app :title="$edit ? 'Ubah Catatan Kas' : 'Catat Transaksi Kas'" :breadcrumbs="['Uang Kas' => route($panel . '.kas.index'), $edit ? 'Ubah' : 'Tambah']">
    <x-slot:header>
        <div>
            <h1 class="font-display text-2xl font-extrabold text-brand dark:text-white">{{ $edit ? 'Ubah Catatan Kas' : 'Catat Transaksi Kas Baru' }}</h1>
            <p class="text-sm text-slate-500">Pencatatan kas masuk iuran rayon atau pengeluaran operasional Rayon Sukasari 1.</p>
        </div>
    </x-slot:header>

    <x-card>
        <form method="POST" action="{{ $edit ? route($panel . '.kas.update', $kas) : route($panel . '.kas.store') }}" enctype="multipart/form-data" class="grid gap-5 md:grid-cols-2" novalidate>
            @csrf
            @if ($edit) @method('PUT') @endif

            <x-select name="type" label="Jenis Transaksi" placeholder="Pilih jenis" :selected="$kas->type?->value ?? ($kas->type ?? 'masuk')" required
                      :options="collect($types)->mapWithKeys(fn($t) => [$t->value => ucfirst($t->value)])->all()" />

            <x-select name="kategori_kas_id" label="Kategori Kas" placeholder="Pilih kategori" :selected="$kas->kategori_kas_id" required
                      :options="$kategoris->pluck('nama', 'id')->all()" />

            <x-input name="amount" type="number" label="Nominal (Rp)" :value="$kas->amount" required :min="config('sukasari.kas_min_amount', 1000)" placeholder="Contoh: 10000" />

            <x-input name="date" type="date" label="Tanggal Transaksi" :value="$kas->date?->format('Y-m-d') ?? now()->format('Y-m-d')" required />

            <x-select name="user_id" label="Dari Siswa (Opsional jika iuran perorangan)" placeholder="Pilih siswa (opsional)" :selected="$kas->user_id"
                      :options="$siswaList->mapWithKeys(fn($s) => [$s->id => $s->name . ' (' . ($s->nis ?? '-') . ')'])->all()" />

            <x-input name="proof_file" type="file" label="Bukti Transaksi (Kuitansi / Nota / Struk - Opsional)" accept="image/*,application/pdf" />

            <x-textarea name="description" label="Keterangan Transaksi" :value="$kas->description" required rows="3" class="md:col-span-2"
                        placeholder="Contoh: Iuran kas rayon minggu ke-2 bulan November / Pembelian perlengkapan 5R sapu dan pel" />

            <div class="flex justify-end gap-2 md:col-span-2">
                <x-button :href="route($panel . '.kas.index')" variant="outline">Batal</x-button>
                <x-button type="submit" icon="save">Simpan Transaksi Kas</x-button>
            </div>
        </form>
    </x-card>
</x-layouts.app>

