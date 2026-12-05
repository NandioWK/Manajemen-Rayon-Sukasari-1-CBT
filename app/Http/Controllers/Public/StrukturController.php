<?php

namespace App\Http\Controllers\Public;

use App\Http\Controllers\Controller;
use App\Models\StrukturPengurus;
use App\Services\PublicPortalService;
use Illuminate\Http\Request;
use Illuminate\View\View;

// Controller Portal Publik Struktur Organisasi: tampilkan guru pembimbing dan jajaran pengurus rayon sesuai urutan jabatan & periode
class StrukturController extends Controller
{
    public function __construct(private readonly PublicPortalService $portal)
    {
    }

    public function index(Request $request): View
    {
        $rayon = $this->portal->rayon();
        $rayonId = $rayon?->id;

        $periodes = StrukturPengurus::withoutGlobalScopes()
            ->when($rayonId, fn ($q) => $q->where('rayon_id', $rayonId))
            ->select('periode')
            ->distinct()
            ->orderByDesc('periode')
            ->pluck('periode');

        $selectedPeriode = $request->input('periode') ?: ($periodes->first() ?? date('Y').'/'.(date('Y') + 1));

        $urutanJabatan = [
            'ketua'                  => 1,
            'wakil'                  => 2,
            'sekretaris'             => 3,
            'sekretaris_1'           => 3,
            'sekretaris_2'           => 4,
            'bendahara'              => 5,
            'bendahara_1'            => 5,
            'bendahara_2'            => 6,
            'seksi_kebersihan'       => 7,
            'duta_gizi'              => 8,
            'peer_counselor'         => 9,
            'duta_kesehatan'         => 10,
            'seksi_kerohanian'       => 11,
            'kedisiplinan_kewargaan' => 12,
            'seksi_kewirausahaan'    => 13,
            'seksi_tik'              => 14,
            'koordinator_piket'      => 15,
            'humas'                  => 16,
        ];

        $pengurus = StrukturPengurus::withoutGlobalScopes()
            ->when($rayonId, fn ($q) => $q->where('rayon_id', $rayonId))
            ->when($selectedPeriode && $periodes->contains($selectedPeriode), fn ($q) => $q->where('periode', $selectedPeriode))
            ->with(['user.rombel.jurusan'])
            ->get()
            ->sortBy(fn ($item) => $urutanJabatan[$item->jabatan?->value ?? (string) $item->jabatan] ?? 99)
            ->values();

        $tugasPerJabatan = [
            'ketua'                  => 'Memimpin koordinasi anggota rayon, menjaga kekompakan, dan menjadi penghubung utama dengan Guru Pembimbing.',
            'wakil'                  => 'Mendampingi Ketua dalam pelaksanaan program kerja rayon serta mengoordinasikan kedisiplinan antarangkatan.',
            'sekretaris'             => 'Mengelola presensi, notulensi rapat rayon, arsip kegiatan, serta penyampaian pengumuman resmi.',
            'sekretaris_1'           => 'Mengelola presensi, notulensi rapat rayon, arsip kegiatan, serta penyampaian pengumuman resmi.',
            'sekretaris_2'           => 'Mendukung administrasi rayon, rekapitulasi data anggota, dan pencatatan inventaris rayon.',
            'bendahara'              => 'Mencatat iuran kas mingguan secara transparan dan mengelola anggaran kegiatan bersama Pembimbing.',
            'bendahara_1'            => 'Mencatat iuran kas mingguan secara transparan dan mengelola anggaran kegiatan bersama Pembimbing.',
            'bendahara_2'            => 'Membantu pembukuan kas, pencatatan bukti transaksi, dan laporan saldo kas berkala.',
            'seksi_kebersihan'       => 'Mengoordinasikan piket 5R harian, penataan lingkungan rayon, dan program Adiwiyata sekolah.',
            'duta_gizi'              => 'Memantau dan mengedukasi anggota rayon tentang pola makan gizi seimbang dan kebiasaan sarapan sehat.',
            'peer_counselor'         => 'Memberikan pendampingan sebaya (peer counseling), mendengarkan aspirasi rekan rayon, dan pencegahan perundungan.',
            'duta_kesehatan'         => 'Mendampingi pemeliharaan kesehatan anggota, kesiapsiagaan UKS rayon, dan pembiasaan hidup bersih.',
            'seksi_kerohanian'       => 'Mengoordinasikan kajian pagi, sholat berjamaah, dan kegiatan penguatan karakter spiritual rayon.',
            'kedisiplinan_kewargaan' => 'Menegakkan kedisiplinan seragam, tata tertib Wikrama, dan nilai-nilai kewargaan berintegritas.',
            'seksi_kewirausahaan'    => 'Mengembangkan inisiatif kemandirian ekonomi rayon, bazar sekolah, dan kreativitas wirausaha.',
            'seksi_tik'              => 'Mengelola sistem informasi digital rayon, publikasi media, dan dokumentasi teknologi informasi.',
            'koordinator_piket'      => 'Mengawasi jadwal kebersihan 5R harian serta memantau ketepatan waktu unggah bukti piket.',
            'humas'                  => 'Mendokumentasikan aktivitas rayon, membangun komunikasi dengan alumni, serta mengelola publikasi.',
        ];

        return view('public.struktur', [
            'rayon'               => $rayon,
            'guru'                => $rayon?->guru,
            'pengurus'            => $pengurus,
            'periodes'            => $periodes,
            'selectedPeriode'     => $selectedPeriode,
            'tugasPerJabatan'     => $tugasPerJabatan,
            'keyakinan'           => $this->portal->keyakinan(),
            'jurusanDistribution' => $this->portal->jurusanDistribution($rayon),
            'bkkUrl'              => $this->portal->bkkWhatsappUrl(),
        ]);
    }
}

