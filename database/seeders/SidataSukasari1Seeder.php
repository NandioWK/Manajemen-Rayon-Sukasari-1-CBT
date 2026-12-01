<?php

namespace Database\Seeders;

use App\Enums\Hari;
use App\Enums\JabatanPengurus;
use App\Enums\UserRole;
use App\Models\Alumni;
use App\Models\AreaPiket;
use App\Models\Aspirasi;
use App\Models\JadwalPiket;
use App\Models\Jurusan;
use App\Models\Prestasi;
use App\Models\Rayon;
use App\Models\Rombel;
use App\Models\Sertifikat;
use App\Models\StrukturPengurus;
use App\Models\Talenta;
use App\Models\TalentaKarya;
use App\Models\User;
use Carbon\Carbon;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class SidataSukasari1Seeder extends Seeder
{
    public function run(): void
    {
        // 1. Rayon Sukasari 1 — EXCLUSIVE
        $rayon = Rayon::where('name', 'Sukasari 1')->first();
        if (! $rayon) {
            $rayon = Rayon::create([
                'name'      => 'Sukasari 1',
                'slogan'    => 'Satu Tujuan, Raih Masa Depan',
                'deskripsi' => 'Rayon Sukasari 1 SMK Wikrama Bogor — Mengembangkan karakter unggul, kedisiplinan 5R Adiwiyata, dan kompetensi kejuruan bereputasi.',
                'saldo_kas' => 450000,
            ]);
        }

        // 2. Pembimbing Siswa: Didik Suryabuana, S.Kh, M.Kom
        $guru = User::updateOrCreate(['username' => 'guru01'], [
            'rayon_id'  => $rayon->id,
            'role'      => UserRole::Guru->value,
            'name'      => 'Didik Suryabuana, S.Kh, M.Kom',
            'email'     => 'guru@sukasari1.test',
            'password'  => 'guru12345',
            'phone'     => '081289001122',
            'gender'    => 'L',
            'is_active' => true,
        ]);
        $rayon->update(['guru_id' => $guru->id]);

        // 3. Setup Jurusan & Rombel Otentik SIDATA Sukasari 1
        $jurusansData = [
            'DKV'  => ['nama' => 'Desain Komunikasi Visual', 'warna' => '#2563eb'],
            'PPLG' => ['nama' => 'Pengembangan Perangkat Lunak dan Gim', 'warna' => '#16a34a'],
            'KLN'  => ['nama' => 'Kuliner', 'warna' => '#f59e0b'],
            'TJKT' => ['nama' => 'Teknik Jaringan Komputer dan Telekomunikasi', 'warna' => '#db2777'],
            'HTL'  => ['nama' => 'Perhotelan', 'warna' => '#7c3aed'],
            'PMN'  => ['nama' => 'Bisnis Daring dan Pemasaran', 'warna' => '#0891b2'],
            'MPLB' => ['nama' => 'Manajemen Perkantoran dan Layanan Bisnis', 'warna' => '#ea580c'],
        ];

        $jurusanModels = [];
        foreach ($jurusansData as $kode => $jInfo) {
            $jurusanModels[$kode] = Jurusan::updateOrCreate(
                ['kode' => $kode],
                ['nama' => $jInfo['nama'], 'warna' => $jInfo['warna']]
            );
        }

        $rombelsNeeded = [
            'DKV XI-3'  => ['kode' => 'DKV',  'tingkat' => '11'],
            'DKV XI-1'  => ['kode' => 'DKV',  'tingkat' => '11'],
            'DKV XI-2'  => ['kode' => 'DKV',  'tingkat' => '11'],
            'DKV X-1'   => ['kode' => 'DKV',  'tingkat' => '10'],
            'DKV X-2'   => ['kode' => 'DKV',  'tingkat' => '10'],
            'PPLG XI-1' => ['kode' => 'PPLG', 'tingkat' => '11'],
            'PPLG XI-2' => ['kode' => 'PPLG', 'tingkat' => '11'],
            'PPLG XI-4' => ['kode' => 'PPLG', 'tingkat' => '11'],
            'PPLG XI-5' => ['kode' => 'PPLG', 'tingkat' => '11'],
            'PPLG X-2'  => ['kode' => 'PPLG', 'tingkat' => '10'],
            'PPLG X-4'  => ['kode' => 'PPLG', 'tingkat' => '10'],
            'KLN XI-1'  => ['kode' => 'KLN',  'tingkat' => '11'],
            'KLN XI-2'  => ['kode' => 'KLN',  'tingkat' => '11'],
            'KLN X-1'   => ['kode' => 'KLN',  'tingkat' => '10'],
            'KLN X-2'   => ['kode' => 'KLN',  'tingkat' => '10'],
            'TJKT XI-1' => ['kode' => 'TJKT', 'tingkat' => '11'],
            'TJKT XI-2' => ['kode' => 'TJKT', 'tingkat' => '11'],
            'TJKT X-1'  => ['kode' => 'TJKT', 'tingkat' => '10'],
            'TJKT X-2'  => ['kode' => 'TJKT', 'tingkat' => '10'],
            'TJKT X-4'  => ['kode' => 'TJKT', 'tingkat' => '10'],
            'HTL XI-2'  => ['kode' => 'HTL',  'tingkat' => '11'],
            'HTL X-2'   => ['kode' => 'HTL',  'tingkat' => '10'],
            'PMN XI-1'  => ['kode' => 'PMN',  'tingkat' => '11'],
            'PMN X-2'   => ['kode' => 'PMN',  'tingkat' => '10'],
            'MPLB XI-1' => ['kode' => 'MPLB', 'tingkat' => '11'],
            'MPLB X-1'  => ['kode' => 'MPLB', 'tingkat' => '10'],
        ];

        $rombelMap = [];
        foreach ($rombelsNeeded as $rNama => $spec) {
            $rombelMap[$rNama] = Rombel::updateOrCreate(
                ['nama' => $rNama],
                [
                    'jurusan_id' => $jurusanModels[$spec['kode']]->id,
                    'tingkat'    => $spec['tingkat'],
                ]
            );
        }

        // 4. Data 43 Siswa Otentik Rayon Sukasari 1 (Sesuai Sebaran 7 Jurusan SIDATA)
        // 32 siswa bertugas piket harian Senin-Jumat, 11 siswa fokus pembelajaran kejuruan/PKL
        $authenticStudents = [
            // ==================== SENIN (5 SISWA) ====================
            [
                'nis'      => '12309812',
                'name'     => 'Arsyila Arsyanova Shaqi',
                'gender'   => 'P',
                'rombel'   => 'KLN XI-2',
                'jabatan'  => JabatanPengurus::DutaGizi->value,
                'piket'    => Hari::Senin->value,
            ],
            [
                'nis'      => '12309823',
                'name'     => 'Firmansyah Al Jaelani',
                'gender'   => 'L',
                'rombel'   => 'HTL XI-2',
                'jabatan'  => null,
                'piket'    => Hari::Senin->value,
            ],
            [
                'nis'      => '12409824',
                'name'     => 'Joavent Anthonio Kween Sandjojo',
                'gender'   => 'L',
                'rombel'   => 'PPLG X-4',
                'jabatan'  => null,
                'piket'    => Hari::Senin->value,
            ],
            [
                'nis'      => '12309819',
                'name'     => 'Oriza Aurelia Orlin',
                'gender'   => 'P',
                'rombel'   => 'DKV XI-1',
                'jabatan'  => JabatanPengurus::KedisiplinanKewargaan->value,
                'piket'    => Hari::Senin->value,
            ],
            [
                'nis'      => '12409825',
                'name'     => 'Raheel Rajawali',
                'gender'   => 'L',
                'rombel'   => 'DKV X-1',
                'jabatan'  => null,
                'piket'    => Hari::Senin->value,
            ],

            // ==================== SELASA (8 SISWA) ====================
            [
                'nis'      => '12309816',
                'name'     => 'Aina Azani Prasanti',
                'gender'   => 'P',
                'rombel'   => 'PPLG XI-1',
                'jabatan'  => JabatanPengurus::DutaKesehatan->value,
                'piket'    => Hari::Selasa->value,
            ],
            [
                'nis'      => '12309802',
                'name'     => 'Bara Samudra Al-Asya',
                'gender'   => 'L',
                'rombel'   => 'DKV XI-1',
                'jabatan'  => JabatanPengurus::Wakil->value,
                'piket'    => Hari::Selasa->value,
            ],
            [
                'nis'      => '12309814',
                'name'     => 'Halwatussani Khoerunissa',
                'gender'   => 'P',
                'rombel'   => 'DKV XI-2',
                'jabatan'  => JabatanPengurus::PeerCounselor->value,
                'piket'    => Hari::Selasa->value,
            ],
            [
                'nis'      => '12309826',
                'name'     => 'Ikram Abdul Hafizh',
                'gender'   => 'L',
                'rombel'   => 'PPLG XI-2',
                'jabatan'  => null,
                'piket'    => Hari::Selasa->value,
            ],
            [
                'nis'      => '12309827',
                'name'     => 'Jammie Shafareifan',
                'gender'   => 'L',
                'rombel'   => 'TJKT XI-1',
                'jabatan'  => null,
                'piket'    => Hari::Selasa->value,
            ],
            [
                'nis'      => '12309828',
                'name'     => 'Nabiel Pasya Nurahayu',
                'gender'   => 'L',
                'rombel'   => 'DKV XI-3',
                'jabatan'  => null,
                'piket'    => Hari::Selasa->value,
            ],
            [
                'nis'      => '12309822',
                'name'     => 'Nandio Difanusantara Maftuh',
                'gender'   => 'L',
                'rombel'   => 'PPLG XI-1',
                'jabatan'  => JabatanPengurus::SeksiTik->value,
                'piket'    => Hari::Selasa->value,
            ],
            [
                'nis'      => '12309829',
                'name'     => 'Richou Alberto Gani',
                'gender'   => 'L',
                'rombel'   => 'PPLG XI-1',
                'jabatan'  => null,
                'piket'    => Hari::Selasa->value,
            ],

            // ==================== RABU (6 SISWA) ====================
            [
                'nis'      => '12309830',
                'name'     => 'Angel Las Romauli Marbun',
                'gender'   => 'P',
                'rombel'   => 'KLN XI-1',
                'jabatan'  => null,
                'piket'    => Hari::Rabu->value,
            ],
            [
                'nis'      => '12409815',
                'name'     => 'Diaz Aprilian Baihaqi Nurdirahman',
                'gender'   => 'L',
                'rombel'   => 'PMN X-2',
                'jabatan'  => JabatanPengurus::PeerCounselor->value,
                'piket'    => Hari::Rabu->value,
            ],
            [
                'nis'      => '12309807',
                'name'     => 'Muhammad Dzaky Trisnadi',
                'gender'   => 'L',
                'rombel'   => 'HTL XI-2',
                'jabatan'  => JabatanPengurus::SeksiKebersihan->value,
                'piket'    => Hari::Rabu->value,
            ],
            [
                'nis'      => '12409806',
                'name'     => 'Muhammad Zaky Rahmani Nasution',
                'gender'   => 'L',
                'rombel'   => 'TJKT X-4',
                'jabatan'  => JabatanPengurus::Bendahara2->value,
                'piket'    => Hari::Rabu->value,
            ],
            [
                'nis'      => '12309803',
                'name'     => 'Nasywa Arnesta Salsabila',
                'gender'   => 'P',
                'rombel'   => 'DKV XI-3',
                'jabatan'  => JabatanPengurus::Sekretaris1->value,
                'piket'    => Hari::Rabu->value,
            ],
            [
                'nis'      => '12409831',
                'name'     => 'Rania Nur Hasnaa Putri',
                'gender'   => 'P',
                'rombel'   => 'PPLG X-4',
                'jabatan'  => null,
                'piket'    => Hari::Rabu->value,
            ],

            // ==================== KAMIS (6 SISWA) ====================
            [
                'nis'      => '12409811',
                'name'     => 'Fauzi Aldo Saputra',
                'gender'   => 'L',
                'rombel'   => 'KLN X-1',
                'jabatan'  => JabatanPengurus::SeksiKebersihan->value,
                'piket'    => Hari::Kamis->value,
            ],
            [
                'nis'      => '12409809',
                'name'     => 'Muhamad Bilal Husni Mubarok',
                'gender'   => 'L',
                'rombel'   => 'TJKT X-1',
                'jabatan'  => JabatanPengurus::SeksiKebersihan->value,
                'piket'    => Hari::Kamis->value,
            ],
            [
                'nis'      => '12409820',
                'name'     => 'Muhammad Syahjihan Rifqy',
                'gender'   => 'L',
                'rombel'   => 'TJKT X-1',
                'jabatan'  => JabatanPengurus::KedisiplinanKewargaan->value,
                'piket'    => Hari::Kamis->value,
            ],
            [
                'nis'      => '12409813',
                'name'     => 'Nur Ariella Juniawati Subagja',
                'gender'   => 'P',
                'rombel'   => 'HTL X-2',
                'jabatan'  => JabatanPengurus::DutaGizi->value,
                'piket'    => Hari::Kamis->value,
            ],
            [
                'nis'      => '12409804',
                'name'     => 'Rizqu Haykal Azura',
                'gender'   => 'L',
                'rombel'   => 'DKV X-1',
                'jabatan'  => JabatanPengurus::Sekretaris2->value,
                'piket'    => Hari::Kamis->value,
            ],
            [
                'nis'      => '12409821',
                'name'     => 'Syakirah Rizzani Zeydel',
                'gender'   => 'P',
                'rombel'   => 'PMN X-2',
                'jabatan'  => JabatanPengurus::SeksiKewirausahaan->value,
                'piket'    => Hari::Kamis->value,
            ],

            // ==================== JUMAT (7 SISWA) ====================
            [
                'nis'      => '12409810',
                'name'     => 'Andita Ariestya Azzahra',
                'gender'   => 'P',
                'rombel'   => 'MPLB X-1',
                'jabatan'  => JabatanPengurus::SeksiKebersihan->value,
                'piket'    => Hari::Jumat->value,
            ],
            [
                'nis'      => '12309805',
                'name'     => 'Cantika Shifa Dwi Murti',
                'gender'   => 'P',
                'rombel'   => 'PPLG XI-5',
                'jabatan'  => JabatanPengurus::Bendahara1->value,
                'piket'    => Hari::Jumat->value,
            ],
            [
                'nis'      => '12309808',
                'name'     => 'Erlan Rizki Ramadhan',
                'gender'   => 'L',
                'rombel'   => 'KLN XI-2',
                'jabatan'  => JabatanPengurus::SeksiKebersihan->value,
                'piket'    => Hari::Jumat->value,
            ],
            [
                'nis'      => '12409818',
                'name'     => 'Hafidz Rafi Rabbani',
                'gender'   => 'L',
                'rombel'   => 'DKV X-1',
                'jabatan'  => JabatanPengurus::SeksiKerohanian->value,
                'piket'    => Hari::Jumat->value,
            ],
            [
                'nis'      => '12309801',
                'name'     => 'Khanza Amira Syaqina',
                'gender'   => 'P',
                'rombel'   => 'DKV XI-3',
                'jabatan'  => JabatanPengurus::Ketua->value,
                'piket'    => Hari::Jumat->value,
            ],
            [
                'nis'      => '12409817',
                'name'     => 'Lesita Zaskia Wiluna',
                'gender'   => 'P',
                'rombel'   => 'HTL X-2',
                'jabatan'  => JabatanPengurus::SeksiKerohanian->value,
                'piket'    => Hari::Jumat->value,
            ],
            [
                'nis'      => '12309832',
                'name'     => 'Muhamad Rama Setiyawan',
                'gender'   => 'L',
                'rombel'   => 'MPLB XI-1',
                'jabatan'  => null,
                'piket'    => Hari::Jumat->value,
            ],

            // ==================== 11 SISWA TAMBAHAN (MELENGKAPI 43 SISWA) ====================
            // DKV (+4 siswa -> total 13 DKV / 30.2%)
            [
                'nis'      => '12309833',
                'name'     => 'Adinda Kayla Putri',
                'gender'   => 'P',
                'rombel'   => 'DKV XI-2',
                'jabatan'  => null,
                'piket'    => null,
            ],
            [
                'nis'      => '12309834',
                'name'     => 'Fakhri Al-Ghifari',
                'gender'   => 'L',
                'rombel'   => 'DKV XI-1',
                'jabatan'  => null,
                'piket'    => null,
            ],
            [
                'nis'      => '12409835',
                'name'     => 'Zahra Nailah Ramadhani',
                'gender'   => 'P',
                'rombel'   => 'DKV X-2',
                'jabatan'  => null,
                'piket'    => null,
            ],
            [
                'nis'      => '12409836',
                'name'     => 'Bintang Putra Pratama',
                'gender'   => 'L',
                'rombel'   => 'DKV X-2',
                'jabatan'  => null,
                'piket'    => null,
            ],

            // PPLG (+2 siswa -> total 9 PPLG / 20.9%)
            [
                'nis'      => '12309837',
                'name'     => 'Raditya Arya Sena',
                'gender'   => 'L',
                'rombel'   => 'PPLG XI-4',
                'jabatan'  => null,
                'piket'    => null,
            ],
            [
                'nis'      => '12409838',
                'name'     => 'Tiara Amanda Kusuma',
                'gender'   => 'P',
                'rombel'   => 'PPLG X-2',
                'jabatan'  => null,
                'piket'    => null,
            ],

            // KLN (+2 siswa -> total 6 KLN / 14.0%)
            [
                'nis'      => '12309839',
                'name'     => 'Bagas Dwi Prasetyo',
                'gender'   => 'L',
                'rombel'   => 'KLN XI-1',
                'jabatan'  => null,
                'piket'    => null,
            ],
            [
                'nis'      => '12409840',
                'name'     => 'Salma Putri Maharani',
                'gender'   => 'P',
                'rombel'   => 'KLN X-2',
                'jabatan'  => null,
                'piket'    => null,
            ],

            // TJKT (+2 siswa -> total 6 TJKT / 14.0%)
            [
                'nis'      => '12309841',
                'name'     => 'Alif Reyhan Firdaus',
                'gender'   => 'L',
                'rombel'   => 'TJKT XI-2',
                'jabatan'  => null,
                'piket'    => null,
            ],
            [
                'nis'      => '12409842',
                'name'     => 'Daffa Ibnu Sina',
                'gender'   => 'L',
                'rombel'   => 'TJKT X-2',
                'jabatan'  => null,
                'piket'    => null,
            ],

            // PMN (+1 siswa -> total 3 PMN / 7.0%)
            [
                'nis'      => '12309843',
                'name'     => 'Clarissa Aurelia Syahrani',
                'gender'   => 'P',
                'rombel'   => 'PMN XI-1',
                'jabatan'  => null,
                'piket'    => null,
            ],
        ];

        $usersByNis = [];
        $periode = '2025/2026';

        // Bersihkan data user lama yang tidak termasuk dalam 43 siswa
        $validNisList = array_column($authenticStudents, 'nis');
        User::where('role', UserRole::Siswa->value)
            ->where('rayon_id', $rayon->id)
            ->whereNotIn('username', $validNisList)
            ->forceDelete();

        // Bersihkan struktur pengurus lama agar tepat 22 pengurus otentik SIDATA Sukasari 1
        StrukturPengurus::withoutGlobalScopes()->where('rayon_id', $rayon->id)->delete();

        foreach ($authenticStudents as $data) {
            $user = User::updateOrCreate(['username' => $data['nis']], [
                'name'         => $data['name'],
                'nis'          => $data['nis'],
                'email'        => $data['nis'].'@smkwikrama.sch.id',
                'password'     => 'siswa12345',
                'gender'       => $data['gender'],
                'role'         => UserRole::Siswa->value,
                'rayon_id'     => $rayon->id,
                'rombel_id'    => $rombelMap[$data['rombel']]->id ?? null,
                'angkatan'     => str_contains($data['rombel'], 'XI') ? 2025 : 2026,
                'phone'        => '08'.mt_rand(1111111111, 9999999999),
                'parent_phone' => '08'.mt_rand(1111111111, 9999999999),
                'total_poin'   => 100,
                'is_active'    => true,
            ]);

            $usersByNis[$data['nis']] = $user;

            // Pengurus Rayon
            if ($data['jabatan']) {
                $user->assignRole('pengurus');

                StrukturPengurus::withoutGlobalScopes()->updateOrCreate(
                    [
                        'rayon_id' => $rayon->id,
                        'user_id'  => $user->id,
                        'periode'  => $periode,
                    ],
                    [
                        'jabatan'  => $data['jabatan'],
                    ]
                );
            }
        }

        // 5. Area Piket 5R Rayon Sukasari 1
        $areaNames = [
            'Ruang Teori & Meja Guru',
            'Selasar & Loker Rayon',
            'Taman Adiwiyata Rayon',
            'Koridor & Papan Informasi',
            'Kerapian Tempat Sampah & 5R',
        ];

        $areas = collect();
        foreach ($areaNames as $aName) {
            $areas->push(AreaPiket::withoutGlobalScopes()->updateOrCreate(
                ['rayon_id' => $rayon->id, 'nama' => $aName],
                ['deskripsi' => 'Area kebersihan dan penataan 5R Rayon Sukasari 1']
            ));
        }

        // 6. Jadwal Piket Otentik Senin-Jumat (Tepat 32 Siswa SIDATA Sukasari 1)
        JadwalPiket::whereHas('user', fn ($q) => $q->where('rayon_id', $rayon->id))->delete();

        $senin = now()->startOfWeek();
        $hariMap = [
            Hari::Senin->value  => 0,
            Hari::Selasa->value => 1,
            Hari::Rabu->value   => 2,
            Hari::Kamis->value  => 3,
            Hari::Jumat->value  => 4,
        ];

        $piketStudents = array_filter($authenticStudents, fn ($s) => ! empty($s['piket']));

        foreach ($piketStudents as $idx => $sData) {
            $u = $usersByNis[$sData['nis']] ?? null;
            if (! $u) {
                continue;
            }

            $hariStr = $sData['piket'];
            $dayOffset = $hariMap[$hariStr] ?? 0;
            $tgl = $senin->copy()->addDays($dayOffset);
            $area = $areas[$idx % $areas->count()];

            $isPassed = now()->dayOfWeekIso > ($dayOffset + 1);
            $isTodayDone = now()->dayOfWeekIso === ($dayOffset + 1) && ($idx % 3 === 0);
            $isDone = $isPassed || $isTodayDone;

            JadwalPiket::updateOrCreate(
                [
                    'user_id'    => $u->id,
                    'week_start' => $senin->toDateString(),
                    'day'        => $hariStr,
                ],
                [
                    'area_piket_id'    => $area->id,
                    'status'           => $isDone ? 1 : 0,
                    'proof_file'       => null,
                    'tugas_selesai'    => $isDone ? ['Menyapu & membersihkan lantai', 'Merapikan kursi, meja & barang (5R)', 'Membuang sampah ke tempatnya'] : null,
                    'catatan_kegiatan' => $isDone ? 'Area rayon sudah disapu bersih, meja dirapikan, dan sampah dibuang.' : null,
                    'upload_time'      => $isDone ? $tgl->copy()->setTime(6, 45) : null,
                    'verified_time'    => $isDone ? $tgl->copy()->setTime(6, 45) : null,
                    'verified_by'      => null,
                ]
            );
        }

        // 7. Sertifikasi Siswa (BNSP LSP-P1, Dicoding, MTCNA, TOEIC, Organisasi)
        $sertifikatData = [
            // Nandio Difanusantara Maftuh (PPLG XI-1 - Seksi TIK)
            '12309822' => [
                [
                    'nama'             => 'Junior Web Developer (JWD) - Standar Kompetensi Kerja Nasional Indonesia',
                    'penerbit'         => 'LSP-P1 SMK Wikrama Bogor / Badan Nasional Sertifikasi Profesi (BNSP)',
                    'nomor_sertifikat' => '72000 2131 0014298 2025',
                    'jenis'            => 'keahlian',
                    'tanggal_terbit'   => '2025-05-18',
                    'berlaku_sampai'   => '2028-05-18',
                    'file_url'         => 'demo/sertifikat-bnsp-jwd.pdf',
                    'status'           => 'verified',
                    'catatan'          => 'Kompeten pada seluruh skema Junior Web Developer LSP-P1.',
                ],
                [
                    'nama'             => 'MikroTik Certified Network Associate (MTCNA)',
                    'penerbit'         => 'MikroTik Academy SMK Wikrama Bogor',
                    'nomor_sertifikat' => 'MTCNA-WKR-2025-0814',
                    'jenis'            => 'keahlian',
                    'tanggal_terbit'   => '2025-03-10',
                    'berlaku_sampai'   => '2028-03-10',
                    'file_url'         => 'demo/sertifikat-mtcna.pdf',
                    'status'           => 'verified',
                    'catatan'          => 'Lulus ujian sertifikasi MTCNA dengan skor 86%.',
                ],
                [
                    'nama'             => 'Belajar Membuat Aplikasi Back-End Pemula dengan Node.js',
                    'penerbit'         => 'Dicoding Indonesia',
                    'nomor_sertifikat' => 'DICODING-BACKEND-77123',
                    'jenis'            => 'pelatihan',
                    'tanggal_terbit'   => '2024-11-20',
                    'berlaku_sampai'   => '2027-11-20',
                    'file_url'         => 'demo/sertifikat-dicoding-backend.pdf',
                    'status'           => 'verified',
                    'catatan'          => 'Menyelesaikan modul REST API dan Hapi framework.',
                ],
                [
                    'nama'             => 'TOEIC Official Institutional Score Report (Score: 810)',
                    'penerbit'         => 'Educational Testing Service (ETS) & ITC Indonesia',
                    'nomor_sertifikat' => 'TOEIC-2025-ITC-99812',
                    'jenis'            => 'bahasa',
                    'tanggal_terbit'   => '2025-08-14',
                    'berlaku_sampai'   => '2027-08-14',
                    'file_url'         => 'demo/sertifikat-toeic-810.pdf',
                    'status'           => 'verified',
                    'catatan'          => 'Listening 430, Reading 380. Level Working Proficiency Plus.',
                ],
                [
                    'nama'             => 'Koordinator Seksi TIK Rayon Sukasari 1 Periode 2025/2026',
                    'penerbit'         => 'SMK Wikrama Bogor — Pembimbing Rayon Sukasari 1',
                    'nomor_sertifikat' => 'SK-PENGURUS-SK1-2025-TIK',
                    'jenis'            => 'organisasi',
                    'tanggal_terbit'   => '2025-07-15',
                    'berlaku_sampai'   => null,
                    'file_url'         => 'demo/sertifikat-organisasi.pdf',
                    'status'           => 'verified',
                    'catatan'          => 'Surat Keputusan dan Piagam Penghargaan Pengurus Rayon.',
                ],
            ],

            // Khanza Amira Syaqina (DKV XI-3 - Ketua Rayon)
            '12309801' => [
                [
                    'nama'             => 'Sertifikasi Kompetensi Desain Grafis Muda (Junior Graphic Designer)',
                    'penerbit'         => 'LSP-P1 SMK Wikrama Bogor & BNSP',
                    'nomor_sertifikat' => '72000 2131 0023456 2025',
                    'jenis'            => 'keahlian',
                    'tanggal_terbit'   => '2025-05-18',
                    'berlaku_sampai'   => '2028-05-18',
                    'file_url'         => 'demo/sertifikat-lsp-dkv.pdf',
                    'status'           => 'verified',
                    'catatan'          => 'Kompeten desain vektor, bitmap, dan visual identity.',
                ],
                [
                    'nama'             => 'Adobe Certified Professional in Visual Design',
                    'penerbit'         => 'Certiport — Adobe Certified Professional',
                    'nomor_sertifikat' => 'ACP-VD-2025-0912',
                    'jenis'            => 'keahlian',
                    'tanggal_terbit'   => '2025-04-12',
                    'berlaku_sampai'   => '2028-04-12',
                    'file_url'         => 'demo/sertifikat-adobe.pdf',
                    'status'           => 'verified',
                    'catatan'          => 'Sertifikasi resmi Adobe Illustrator dan Photoshop.',
                ],
            ],

            // Bara Samudra Al-Asya (DKV XI-1 - Wakil Ketua Rayon)
            '12309802' => [
                [
                    'nama'             => 'Motion Graphic & Video Editing Competency Certificate',
                    'penerbit'         => 'LSP Kreatif Mandiri & BNSP',
                    'nomor_sertifikat' => '72000 2131 0088192 2025',
                    'jenis'            => 'keahlian',
                    'tanggal_terbit'   => '2025-06-01',
                    'berlaku_sampai'   => '2028-06-01',
                    'file_url'         => 'demo/sertifikat-video.pdf',
                    'status'           => 'verified',
                    'catatan'          => 'Kompeten After Effects & Premiere Pro.',
                ],
            ],

            // Cantika Shifa Dwi Murti (PPLG XI-5 - Bendahara 1)
            '12309805' => [
                [
                    'nama'             => 'Junior Mobile Developer & Relational Database',
                    'penerbit'         => 'LSP-P1 SMK Wikrama Bogor & BNSP',
                    'nomor_sertifikat' => '72000 2131 0099412 2025',
                    'jenis'            => 'keahlian',
                    'tanggal_terbit'   => '2025-05-18',
                    'berlaku_sampai'   => '2028-05-18',
                    'file_url'         => 'demo/sertifikat-lsp-cantika.pdf',
                    'status'           => 'verified',
                    'catatan'          => 'Kompeten skema database dan mobile developer.',
                ],
            ],

            // Rizqu Haykal Azura (DKV X-1 - Sekretaris 2, status pending untuk review Guru/Admin)
            '12409804' => [
                [
                    'nama'             => 'Pelatihan Dasar Desain Vektor Digital',
                    'penerbit'         => 'Dicoding Academy & Digital Talent Scholarship',
                    'nomor_sertifikat' => 'DTS-2025-VEKTOR-0091',
                    'jenis'            => 'pelatihan',
                    'tanggal_terbit'   => '2025-09-01',
                    'berlaku_sampai'   => null,
                    'file_url'         => 'demo/sertifikat-pending.pdf',
                    'status'           => 'pending',
                    'catatan'          => 'Menunggu verifikasi guru pembimbing rayon.',
                ],
            ],

            // Muhammad Dzaky Trisnadi (HTL XI-2 - Koordinator Adiwiyata)
            '12309807' => [
                [
                    'nama'             => 'Duta Adiwiyata & Pelestarian Lingkungan Sekolah Berkelanjutan',
                    'penerbit'         => 'Dinas Lingkungan Hidup Kota Bogor',
                    'nomor_sertifikat' => 'DLH-KOTABOGOR-ADIWIYATA-2025',
                    'jenis'            => 'organisasi',
                    'tanggal_terbit'   => '2025-04-22',
                    'berlaku_sampai'   => null,
                    'file_url'         => 'demo/sertifikat-adiwiyata.pdf',
                    'status'           => 'verified',
                    'catatan'          => 'Penghargaan dedikasi pengelolaan bank sampah dan 5R.',
                ],
            ],
        ];

        foreach ($sertifikatData as $uname => $certs) {
            $u = $usersByNis[$uname] ?? null;
            if (! $u) {
                continue;
            }

            foreach ($certs as $c) {
                Sertifikat::updateOrCreate(
                    [
                        'user_id' => $u->id,
                        'nama'    => $c['nama'],
                    ],
                    array_merge($c, ['user_id' => $u->id])
                );
            }
        }

        // 8. Talenta & Portofolio Siswa
        $talentaProfiles = [
            '12309822' => [
                'headline'            => 'Full-Stack Web & Mobile Developer · Seksi TIK Rayon Sukasari 1',
                'bio'                 => "Siswa PPLG XI SMK Wikrama Bogor yang aktif membangun solusi perangkat lunak modern. Memiliki sertifikasi BNSP LSP-P1 Junior Web Developer, MTCNA, dan skor TOEIC 810.\nFokus riset arsitektur web Laravel, Vue.js, Tailwind CSS, RESTful API, dan aplikasi mobile Flutter.",
                'keahlian'            => ['Laravel', 'Tailwind CSS', 'Vue.js', 'REST API', 'MySQL', 'Git & GitHub', 'MikroTik', 'Docker', 'Flutter'],
                'minat'               => 'Cloud Architecture, Microservices, Open Source Solutions',
                'status_ketersediaan' => 'tersedia',
                'peluang_dicari'      => ['PKL / Prakerin', 'Magang Industri', 'Proyek Lepas (Freelance)'],
                'is_featured'         => true,
                'is_verified'         => true,
                'portofolio_url'      => 'https://nandio.my.id',
                'github'              => 'nandiodifa',
                'linkedin'            => 'nandio-difanusantara',
                'karyas'              => [
                    [
                        'judul'     => 'Sistem Informasi Manajemen Rayon Sukasari 1 (SIDATA Sukasari 1)',
                        'deskripsi' => 'Aplikasi web manajemen rayon komprehensif: jadwal & rekap piket 5R, buku kas transparan, sistem poin kedisiplinan, direktori alumni mentor, talenta dan sertifikasi BNSP.',
                        'link'      => 'https://sidata.smkwikrama.sch.id/sukasari1',
                    ],
                    [
                        'judul'     => 'Wikrama Talent & Certification Showcase Hub',
                        'deskripsi' => 'Platform katalog portofolio karya dan lisensi keahlian siswa untuk menghubungkan talenta kejuruan Wikrama dengan mitra industri BKK.',
                        'link'      => 'https://github.com/nandiodifa/wikrama-talent-hub',
                    ],
                ],
            ],

            '12309801' => [ // Khanza Amira Syaqina
                'headline'            => 'Visual Identity & UI/UX Designer · Ketua Rayon Sukasari 1',
                'bio'                 => "Siswa DKV XI-3 SMK Wikrama Bogor yang memimpin Rayon Sukasari 1 periode 2025/2026. Memiliki sertifikasi resmi Adobe Certified Professional dan BNSP Desain Grafis Muda.\nBerpengalaman dalam perancangan antarmuka pengguna digital, desain sistem visual, dan editorial media kreatif sekolah.",
                'keahlian'            => ['Figma', 'Adobe Illustrator', 'Photoshop', 'Design System', 'UI/UX Mobile', 'Branding Identity'],
                'minat'               => 'Design Tokens, User Research, Creative Direction',
                'status_ketersediaan' => 'tersedia',
                'peluang_dicari'      => ['PKL / Prakerin', 'Magang Industri'],
                'is_featured'         => true,
                'is_verified'         => true,
                'portofolio_url'      => 'https://khanza.design',
                'github'              => null,
                'linkedin'            => 'khanza-amira',
                'karyas'              => [
                    [
                        'judul'     => 'Redesain UI Portal Rayon Wikrama Mobile First',
                        'deskripsi' => 'Perancangan desain antarmuka pengguna berorientasi mobile dengan atomic design system, micro-interactions, dan palette Wikrama elegan.',
                        'link'      => 'https://figma.com/@khanza-sidata-redesign',
                    ],
                    [
                        'judul'     => 'Brand Identity & Visual Guide Pameran Kreatif DKV',
                        'deskripsi' => 'Perancangan identitas visual lengkap mulai dari logo, merchandise, signage pameran, hingga tipografi acara tahunan DKV Wikrama.',
                        'link'      => 'https://behance.net/khanzaamira',
                    ],
                ],
            ],

            '12309802' => [ // Bara Samudra Al-Asya
                'headline'            => 'Motion Graphics & Video Editor · Wakil Ketua Rayon Sukasari 1',
                'bio'                 => 'Siswa DKV XI-1 dengan spesialisasi sinematografi dan animasi gerak. Mengelola dokumentasi visual kegiatan rayon serta video profil resmi.',
                'keahlian'            => ['Premiere Pro', 'After Effects', 'Color Grading', 'Storyboarding', 'Sound Design'],
                'minat'               => 'Motion Typography, 3D Motion, Commercial Ads',
                'status_ketersediaan' => 'tersedia',
                'peluang_dicari'      => ['PKL / Prakerin', 'Proyek Lepas (Freelance)'],
                'is_featured'         => true,
                'is_verified'         => true,
                'portofolio_url'      => null,
                'github'              => null,
                'linkedin'            => 'bara-samudra',
                'karyas'              => [
                    [
                        'judul'     => 'Video Teaser & Profil Rayon Sukasari 1 2025',
                        'deskripsi' => 'Video sinematik berdurasi 2 menit yang menampilkan 4 Keyakinan Rayon, budaya 5R Adiwiyata, dan kekompakan siswa Sukasari 1.',
                        'link'      => 'https://youtube.com/watch?v=demo-sukasari1',
                    ],
                ],
            ],

            '12309805' => [ // Cantika Shifa Dwi Murti
                'headline'            => 'Backend Developer & Database Engineer · Bendahara 1 Sukasari 1',
                'bio'                 => 'Siswa PPLG XI-5 dengan pemahaman arsitektur backend, validasi keamanan data, dan pengelolaan kas digital transparan di Rayon Sukasari 1.',
                'keahlian'            => ['PHP', 'Laravel', 'Node.js', 'PostgreSQL', 'Financial Ledger System'],
                'minat'               => 'Fintech, Secure API Development, Data Integrity',
                'status_ketersediaan' => 'tersedia',
                'peluang_dicari'      => ['PKL / Prakerin', 'Kerja Penuh Waktu'],
                'is_featured'         => true,
                'is_verified'         => true,
                'portofolio_url'      => null,
                'github'              => 'cantikashifa',
                'linkedin'            => 'cantika-shifa',
                'karyas'              => [
                    [
                        'judul'     => 'Buku Kas Digital & Rekapitulasi Iuran Otomatis',
                        'deskripsi' => 'Modul pembukuan kas rayon dengan verifikasi mutasi, grafik pengeluaran bulanan, dan ekspor spreadsheet terenkripsi.',
                        'link'      => 'https://github.com/cantikashifa/ledger-system',
                    ],
                ],
            ],

            '12309807' => [ // Muhammad Dzaky Trisnadi
                'headline'            => 'Hospitality & Koordinator Tim Adiwiyata Rayon Sukasari 1',
                'bio'                 => 'Siswa HTL XI-2 yang aktif dalam pelestarian lingkungan sekolah Wikrama dan implementasi budaya 5R harian di Rayon Sukasari 1.',
                'keahlian'            => ['Manajemen 5R', 'Adiwiyata', 'Front Office Operation', 'Housekeeping Service'],
                'minat'               => 'Eco-Tourism, Waste Management, Environmental Advocacy',
                'status_ketersediaan' => 'sedang_pkl',
                'peluang_dicari'      => ['Magang Industri', 'PKL / Prakerin'],
                'is_featured'         => false,
                'is_verified'         => true,
                'portofolio_url'      => null,
                'github'              => null,
                'linkedin'            => null,
                'karyas'              => [
                    [
                        'judul'     => 'Kampanye Budaya 5R Bebas Sampah Plastik Rayon Sukasari 1',
                        'deskripsi' => 'Program pengelolaan pemilahan sampah organik dan anorganik di selasar Rayon Sukasari 1.',
                        'link'      => null,
                    ],
                ],
            ],
        ];

        foreach ($talentaProfiles as $uname => $tData) {
            $u = $usersByNis[$uname] ?? null;
            if (! $u) {
                continue;
            }
            $karyas = $tData['karyas'] ?? [];
            unset($tData['karyas']);

            $talenta = Talenta::updateOrCreate(
                ['user_id' => $u->id],
                array_merge($tData, ['user_id' => $u->id])
            );

            foreach ($karyas as $kData) {
                TalentaKarya::updateOrCreate(
                    [
                        'talenta_id' => $talenta->id,
                        'judul'      => $kData['judul'],
                    ],
                    $kData
                );
            }
        }

        // 9. Suara Sukasari 1: Kotak Aspirasi & Layanan Konseling Sebaya
        $nandioUser = $usersByNis['12309822'] ?? null;
        $cantikaUser = $usersByNis['12309805'] ?? null;
        $dzakyUser = $usersByNis['12309807'] ?? null;

        if ($cantikaUser) {
            Aspirasi::updateOrCreate(
                ['user_id' => $cantikaUser->id, 'judul' => 'Usulan Pengadaan Kotak P3K Tambahan dan Buku Referensi IT di Selasar Rayon'],
                [
                    'rayon_id'        => $rayon->id,
                    'kategori'        => 'aspirasi_rayon',
                    'isi'             => "Melihat kebutuhan teman-teman saat piket atau kegiatan mandiri, alangkah baiknya jika selasar Rayon Sukasari 1 dilengkapi kotak P3K cadangan dan rak buku referensi kejuruan yang bisa dipinjam bergantian.",
                    'is_anonim'       => false,
                    'status'          => 'selesai',
                    'tanggapan'       => "Usulan yang sangat baik dan bermanfaat. Telah disetujui untuk dianggarkan melalui uang kas rayon bersama Bendahara 1.",
                    'ditanggapi_oleh' => $guru->id,
                    'ditanggapi_pada' => now()->subDays(2),
                ]
            );
        }

        if ($dzakyUser) {
            Aspirasi::updateOrCreate(
                ['user_id' => $dzakyUser->id, 'judul' => 'Permohonan Bimbingan Konseling Sebaya Mengenai Manajemen Waktu PKL'],
                [
                    'rayon_id'        => $rayon->id,
                    'kategori'        => 'peer_counseling',
                    'isi'             => "Halo Peer Counselor dan Pak Pembimbing, saya ingin berkonsultasi mengenai cara membagi waktu antara tugas kejuruan sekolah dan persiapan jadwal magang industri.",
                    'is_anonim'       => false,
                    'status'          => 'diproses',
                    'tanggapan'       => "Sudah dijadwalkan sesi bimbingan bersama Peer Counselor (Halwatussani) dan Pembimbing pada jam istirahat pertama di ruang bimbingan rayon.",
                    'ditanggapi_oleh' => $guru->id,
                    'ditanggapi_pada' => now()->subDay(),
                ]
            );
        }

        if ($nandioUser) {
            Aspirasi::updateOrCreate(
                ['user_id' => $nandioUser->id, 'judul' => 'Laporan Sikap Kurang Sopan dan Potensi Perundungan di Luar Jam Sekolah'],
                [
                    'rayon_id'        => $rayon->id,
                    'kategori'        => 'anti_bullying',
                    'isi'             => "Melaporkan secara rahasia adanya potensi tindakan ejekan verbal terhadap salah satu adik kelas 10 saat pulang sekolah di area halte. Mohon bantuan pembina untuk memberikan edukasi 4 Keyakinan Rayon (Tidak Membully).",
                    'is_anonim'       => true,
                    'status'          => 'selesai',
                    'tanggapan'       => "Terima kasih atas laporannya. Pembimbing telah memberikan pengarahan khusus mengenai Keyakinan 03: Tidak Membully pada apel pagi rayon dan situasi telah aman terkendali.",
                    'ditanggapi_oleh' => $guru->id,
                    'ditanggapi_pada' => now()->subHours(12),
                ]
            );
        }

        // 10. Prestasi Otentik Siswa Rayon Sukasari 1 (Beserta Piagam SVG)
        $prestasiData = [
            ['12309822', 'Juara 1 LKS Web Technologies Tingkat Kota Bogor', 'kota', 'akademik', 'Juara 1', 'Dinas Pendidikan Kota Bogor & MKKS SMK', now()->subMonths(2)],
            ['12309822', 'Finalis Hackathon Inovasi Digital Pelajar Nasional', 'nasional', 'akademik', 'Finalis 10 Besar', 'Kementerian Komdigi / Puspresnas', now()->subMonths(4)],
            ['12309801', 'Juara 1 Lomba Desain UI/UX & Branding Digital Jawa Barat', 'provinsi', 'non_akademik', 'Juara 1', 'Dinas Pendidikan Provinsi Jawa Barat', now()->subMonths(1)],
            ['12309802', 'Juara 2 Festival Film Pendek & Sinematografi Pelajar', 'provinsi', 'non_akademik', 'Juara 2', 'FLS2N Tingkat Provinsi Jawa Barat', now()->subMonths(3)],
            ['12309803', 'Juara 1 Lomba Konten Kreatif & Pemasaran Digital SMK', 'kota', 'akademik', 'Juara 1', 'Forum Kewirausahaan Muda Bogor', now()->subMonths(2)],
            ['12309805', 'Juara 2 Lomba Kebersihan & Penataan Rayon Budaya 5R', 'sekolah', 'non_akademik', 'Juara 2', 'Manajemen SMK Wikrama Bogor', now()->subWeeks(3)],
            ['12309806', 'Medali Perak Olimpiade Jaringan & Cloud Computing SMK', 'nasional', 'akademik', 'Medali Perak', 'Asosiasi Pendidikan Vokasi TIK', now()->subMonths(5)],
            ['12309804', 'Juara Harapan 1 Kompetisi Pastry & Kuliner Nusantara', 'kota', 'non_akademik', 'Juara Harapan 1', 'Indonesian Chef Association Bogor', now()->subMonths(3)],
        ];

        foreach ($prestasiData as $pIdx => [$pNis, $judul, $tingkat, $kategori, $peringkat, $penyelenggara, $tgl]) {
            $pUser = $usersByNis[$pNis] ?? null;
            if (! $pUser) {
                continue;
            }

            $piagamPath = 'prestasi/piagam-' . ($pIdx + 1) . '.svg';
            $svg = <<<SVG
<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 800 520" width="800" height="520">
  <rect width="800" height="520" fill="#FAF8F5"/>
  <rect x="24" y="24" width="752" height="472" rx="20" fill="#FFFFFF" stroke="#FF5500" stroke-width="6"/>
  <rect x="40" y="40" width="720" height="440" rx="14" fill="none" stroke="#121316" stroke-width="1.5" stroke-dasharray="6 4"/>
  <text x="400" y="105" text-anchor="middle" fill="#FF5500" font-family="sans-serif" font-size="18" font-weight="800" letter-spacing="3">PIAGAM PENGHARGAAN PRESTASI</text>
  <text x="400" y="140" text-anchor="middle" fill="#64748B" font-family="sans-serif" font-size="14">RAYON SUKASARI 1 · SMK WIKRAMA BOGOR</text>
  <text x="400" y="210" text-anchor="middle" fill="#121316" font-family="sans-serif" font-size="30" font-weight="900">{$pUser->name}</text>
  <text x="400" y="260" text-anchor="middle" fill="#4C5DF1" font-family="sans-serif" font-size="22" font-weight="800">{$peringkat}</text>
  <text x="400" y="305" text-anchor="middle" fill="#334155" font-family="sans-serif" font-size="18" font-weight="700">{$judul}</text>
  <text x="400" y="355" text-anchor="middle" fill="#64748B" font-family="sans-serif" font-size="14">Penyelenggara: {$penyelenggara}</text>
  <line x1="250" y1="420" x2="550" y2="420" stroke="#CBD5E1" stroke-width="1.5"/>
  <text x="400" y="445" text-anchor="middle" fill="#475569" font-family="sans-serif" font-size="13" font-weight="600">Terverifikasi Resmi Pembimbing Rayon Sukasari 1</text>
</svg>
SVG;
            Storage::disk('public')->put($piagamPath, $svg);

            Prestasi::updateOrCreate(
                ['user_id' => $pUser->id, 'judul' => $judul],
                [
                    'tingkat'           => $tingkat,
                    'kategori'          => $kategori,
                    'peringkat'         => $peringkat,
                    'tanggal'           => $tgl->toDateString(),
                    'penyelenggara'     => $penyelenggara,
                    'sertifikat'        => $piagamPath,
                    'status_verifikasi' => 'verified',
                ]
            );
        }

        // 11. Pengayaan Data Alumni Sukasari 1 (Mentor, LinkedIn & Tracer Token)
        $alumniMentors = [
            [
                'nama' => 'Rizky Pratama Putra',
                'angkatan_lulus' => 2023,
                'kode_jurusan' => 'PPLG',
                'status' => 'kerja',
                'instansi' => 'PT GoTo Gojek Tokopedia Tbk',
                'posisi' => 'Junior Backend Engineer',
                'kota' => 'Jakarta',
                'kontak' => '081280001122',
                'linkedin_url' => 'https://linkedin.com/in/rizky-pratama-wikrama',
                'is_mentor' => true,
                'topik_mentoring' => 'Backend Laravel & Go, Persiapan PKL Industri Teknologi',
                'testimoni' => 'Kedisiplinan budaya kerja 5R dan portofolio sejak kelas XI di Rayon Sukasari 1 membuat saya siap kerja langsung setelah lulus.',
            ],
            [
                'nama' => 'Siti Nurhaliza Putri',
                'angkatan_lulus' => 2024,
                'kode_jurusan' => 'DKV',
                'status' => 'kuliah',
                'instansi' => 'Institut Teknologi Bandung (ITB)',
                'posisi' => 'Desain Komunikasi Visual',
                'kota' => 'Bandung',
                'kontak' => '081390002233',
                'linkedin_url' => 'https://linkedin.com/in/siti-nurhaliza-dkv',
                'is_mentor' => true,
                'topik_mentoring' => 'Penyusunan Portofolio SNBP/SNBT Seni Rupa & Desain',
                'testimoni' => 'Bimbingan Pak Didik dan solidnya pengurus Rayon Sukasari 1 membangun rasa percaya diri saya untuk menembus PTN impian.',
            ],
            [
                'nama' => 'Bagas Adi Nugroho',
                'angkatan_lulus' => 2023,
                'kode_jurusan' => 'KLN',
                'status' => 'wirausaha',
                'instansi' => 'Dapur Nusa Artisan Bakery',
                'posisi' => 'Founder & Head Baker',
                'kota' => 'Bogor',
                'kontak' => '081570003344',
                'linkedin_url' => null,
                'is_mentor' => true,
                'topik_mentoring' => 'Merintis Bisnis Kuliner & Standar Kebersihan Dapur 5R',
                'testimoni' => 'Nilai akhlaqul karimah dan kebersihan 5R dari rayon menjadi SOP utama di dapur usaha saya hari ini.',
            ],
        ];

        $jurusansByKode = Jurusan::pluck('id', 'kode');
        foreach ($alumniMentors as $mData) {
            Alumni::updateOrCreate(
                ['rayon_id' => $rayon->id, 'nama' => $mData['nama']],
                [
                    'angkatan_lulus'  => $mData['angkatan_lulus'],
                    'jurusan_id'      => $jurusansByKode[$mData['kode_jurusan']] ?? $jurusansByKode->first(),
                    'status'          => $mData['status'],
                    'instansi'        => $mData['instansi'],
                    'posisi'          => $mData['posisi'],
                    'kota'            => $mData['kota'],
                    'kontak'          => $mData['kontak'],
                    'linkedin_url'    => $mData['linkedin_url'],
                    'is_mentor'       => $mData['is_mentor'],
                    'topik_mentoring' => $mData['topik_mentoring'],
                    'testimoni'       => $mData['testimoni'],
                    'tracer_token'    => Str::random(32),
                ]
            );
        }

        // Pastikan seluruh alumni lain punya tracer_token agar siap dibagikan
        Alumni::whereNull('tracer_token')->get()->each(fn (Alumni $a) => $a->ensureTracerToken());
    }
}
