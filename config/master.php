<?php

/*
| CRUD Data Master berbasis konfigurasi (dipakai MasterDataController + MasterDataRequest).
| - fields : input form (rules memakai {id} sebagai placeholder untuk pengecualian unique)
| - columns: kolom DataTables; 'path' = nilai dari relasi (dot notation)
| - select options: source = model|enum, label = kolom label
*/
return [
    'jurusan' => [
        'model' => \App\Models\Jurusan::class,
        'label' => 'Jurusan',
        'icon' => 'layers',
        'description' => 'Program keahlian SMK Wikrama (DKV, PPLG, Kuliner, dst).',
        'search' => ['kode', 'nama'],
        'with' => [],
        'columns' => [
            ['data' => 'kode', 'title' => 'Kode'],
            ['data' => 'nama', 'title' => 'Nama Jurusan'],
            ['data' => 'warna_html', 'title' => 'Warna', 'orderable' => false, 'html' => true],
        ],
        'fields' => [
            ['name' => 'kode', 'label' => 'Kode', 'type' => 'text', 'rules' => ['required', 'string', 'max:10', 'unique:jurusans,kode,{id}']],
            ['name' => 'nama', 'label' => 'Nama Jurusan', 'type' => 'text', 'rules' => ['required', 'string', 'max:255']],
            ['name' => 'warna', 'label' => 'Warna', 'type' => 'color', 'rules' => ['required', 'regex:/^#[0-9A-Fa-f]{6}$/']],
        ],
    ],

    'rombel' => [
        'model' => \App\Models\Rombel::class,
        'label' => 'Rombel',
        'icon' => 'school',
        'description' => 'Rombongan belajar (contoh: PPLG XI-3).',
        'search' => ['nama'],
        'with' => ['jurusan'],
        'columns' => [
            ['data' => 'nama', 'title' => 'Rombel'],
            ['data' => 'jurusan_nama', 'title' => 'Jurusan', 'path' => 'jurusan.nama', 'orderable' => false],
            ['data' => 'tingkat', 'title' => 'Tingkat'],
        ],
        'fields' => [
            ['name' => 'jurusan_id', 'label' => 'Jurusan', 'type' => 'select', 'placeholder' => 'Pilih jurusan',
                'options' => ['source' => 'jurusans'], 'rules' => ['required', 'exists:jurusans,id']],
            ['name' => 'nama', 'label' => 'Nama Rombel', 'type' => 'text', 'rules' => ['required', 'string', 'max:255', 'unique:rombels,nama,{id}']],
            ['name' => 'tingkat', 'label' => 'Tingkat', 'type' => 'select', 'placeholder' => 'Pilih tingkat',
                'options' => ['static' => ['10' => 'Kelas 10', '11' => 'Kelas 11', '12' => 'Kelas 12']], 'rules' => ['required', 'in:10,11,12']],
        ],
    ],

    'area-piket' => [
        'model' => \App\Models\AreaPiket::class,
        'label' => 'Area Piket',
        'icon' => 'spray-can',
        'description' => 'Lokasi tugas piket kebersihan 5R Rayon Sukasari 1.',
        'search' => ['nama', 'deskripsi'],
        'with' => [],
        'columns' => [
            ['data' => 'nama', 'title' => 'Nama Area'],
            ['data' => 'deskripsi', 'title' => 'Deskripsi'],
        ],
        'fields' => [
            ['name' => 'nama', 'label' => 'Nama Area', 'type' => 'text', 'rules' => ['required', 'string', 'max:255']],
            ['name' => 'deskripsi', 'label' => 'Deskripsi', 'type' => 'textarea', 'rules' => ['nullable', 'string', 'max:1000']],
        ],
    ],

    'kategori-pelanggaran' => [
        'model' => \App\Models\KategoriPelanggaran::class,
        'label' => 'Kategori Pelanggaran (SOP Poin)',
        'icon' => 'scale',
        'description' => 'Daftar SOP poin: pelanggaran bernilai negatif, apresiasi positif.',
        'search' => ['nama'],
        'with' => [],
        'columns' => [
            ['data' => 'nama', 'title' => 'Nama Kategori'],
            ['data' => 'jenis', 'title' => 'Jenis'],
            ['data' => 'poin_default', 'title' => 'Poin Default'],
        ],
        'fields' => [
            ['name' => 'nama', 'label' => 'Nama Kategori', 'type' => 'text', 'rules' => ['required', 'string', 'max:255', 'unique:kategori_pelanggarans,nama,{id}']],
            ['name' => 'jenis', 'label' => 'Jenis', 'type' => 'select', 'placeholder' => 'Pilih jenis',
                'options' => ['static' => ['ringan' => 'Ringan', 'sedang' => 'Sedang', 'berat' => 'Berat', 'apresiasi' => 'Apresiasi']],
                'rules' => ['required', 'in:ringan,sedang,berat,apresiasi']],
            ['name' => 'poin_default', 'label' => 'Poin Default', 'type' => 'number',
                'hint' => 'Negatif untuk pelanggaran (contoh -5), positif untuk apresiasi (contoh 20).',
                'rules' => ['required', 'integer', 'between:-100,100']],
        ],
    ],

    'kategori-kas' => [
        'model' => \App\Models\KategoriKas::class,
        'label' => 'Kategori Kas',
        'icon' => 'wallet',
        'description' => 'Kategori pemasukan/pengeluaran uang kas rayon.',
        'search' => ['nama'],
        'with' => [],
        'columns' => [
            ['data' => 'nama', 'title' => 'Nama Kategori'],
        ],
        'fields' => [
            ['name' => 'nama', 'label' => 'Nama Kategori', 'type' => 'text', 'rules' => ['required', 'string', 'max:255', 'unique:kategori_kas,nama,{id}']],
        ],
    ],
];
