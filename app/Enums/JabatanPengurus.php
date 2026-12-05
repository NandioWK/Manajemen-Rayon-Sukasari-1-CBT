<?php

namespace App\Enums;

enum JabatanPengurus: string
{
    case Ketua = 'ketua';
    case Wakil = 'wakil';
    case Sekretaris = 'sekretaris';
    case Sekretaris1 = 'sekretaris_1';
    case Sekretaris2 = 'sekretaris_2';
    case Bendahara = 'bendahara';
    case Bendahara1 = 'bendahara_1';
    case Bendahara2 = 'bendahara_2';
    case KoordinatorPiket = 'koordinator_piket';
    case Humas = 'humas';
    case SeksiKebersihan = 'seksi_kebersihan';
    case DutaGizi = 'duta_gizi';
    case PeerCounselor = 'peer_counselor';
    case DutaKesehatan = 'duta_kesehatan';
    case SeksiKerohanian = 'seksi_kerohanian';
    case KedisiplinanKewargaan = 'kedisiplinan_kewargaan';
    case SeksiKewirausahaan = 'seksi_kewirausahaan';
    case SeksiTik = 'seksi_tik';

    public function label(): string
    {
        return match ($this) {
            self::Ketua => 'Ketua Rayon',
            self::Wakil => 'Wakil Ketua Rayon',
            self::Sekretaris => 'Sekretaris',
            self::Sekretaris1 => 'Sekretaris 1',
            self::Sekretaris2 => 'Sekretaris 2',
            self::Bendahara => 'Bendahara',
            self::Bendahara1 => 'Bendahara 1',
            self::Bendahara2 => 'Bendahara 2',
            self::KoordinatorPiket => 'Koordinator Piket',
            self::Humas => 'Humas Rayon',
            self::SeksiKebersihan => 'Seksi Kebersihan (Tim Adiwiyata)',
            self::DutaGizi => 'Seksi Kesehatan (Duta Gizi)',
            self::PeerCounselor => 'Seksi Kesehatan (Peer Counselor)',
            self::DutaKesehatan => 'Seksi Kesehatan (Duta Kesehatan)',
            self::SeksiKerohanian => 'Seksi Kerohanian',
            self::KedisiplinanKewargaan => 'Kedisiplinan & Kewargaan',
            self::SeksiKewirausahaan => 'Seksi Kewirausahaan',
            self::SeksiTik => 'Seksi TIK',
        };
    }

    /**
     * Daftar kapabilitas panel pengurus untuk setiap jabatan.
     * Setiap pengurus tetap memiliki menu pribadi siswa serta hak menerbitkan pengumuman.
     *
     * @return list<string>
     */
    public function capabilities(): array
    {
        return match ($this) {
            self::Ketua, self::Wakil => [
                'pengumuman',
                'absensi',
                'siswa.view',
                'kegiatan',
                'galeri',
                'kas.view',
                'piket.view',
                'laporan',
            ],
            self::Sekretaris, self::Sekretaris1, self::Sekretaris2 => [
                'pengumuman',
                'absensi',
                'siswa.view',
                'kegiatan',
                'galeri',
                'laporan',
            ],
            self::Bendahara, self::Bendahara1, self::Bendahara2 => [
                'pengumuman',
                'kas.view',
                'kas.manage',
                'laporan',
            ],
            self::KoordinatorPiket, self::SeksiKebersihan => [
                'pengumuman',
                'piket.view',
                'piket.manage',
            ],
            self::Humas, self::SeksiTik => [
                'pengumuman',
                'kegiatan',
                'galeri',
            ],
            self::KedisiplinanKewargaan => [
                'pengumuman',
                'absensi',
            ],
            self::DutaGizi,
            self::PeerCounselor,
            self::DutaKesehatan,
            self::SeksiKerohanian,
            self::SeksiKewirausahaan => [
                'pengumuman',
            ],
        };
    }
}
