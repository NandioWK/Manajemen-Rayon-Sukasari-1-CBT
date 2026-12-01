<?php

namespace App\Exports\Sheets;

use Illuminate\Support\Collection;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\ShouldAutoSize;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithTitle;

class LaporanRingkasanSheet implements FromCollection, ShouldAutoSize, WithHeadings, WithTitle
{
    public function __construct(protected array $data) {}

    public function title(): string
    {
        return 'Ringkasan & Arus Kas';
    }

    public function headings(): array
    {
        return ['Indikator Laporan', 'Nilai / Keterangan'];
    }

    public function collection(): Collection
    {
        return collect([
            ['Nama Dokumen', 'Laporan Bulanan Rayon Sukasari 1 - SMK Wikrama Bogor'],
            ['Periode Laporan', $this->data['namaBulan']],
            ['Nama Rayon', $this->data['rayon']?->name ?? 'Sukasari 1'],
            ['Guru Pembimbing Rayon', $this->data['rayon']?->guru?->name ?? 'Guru Pembimbing Sukasari 1'],
            ['Waktu Pembuatan Dokumen', now()->translatedFormat('d F Y H:i').' WIB'],
            ['---', '---'],
            ['Total Siswa Aktif Rayon', count($this->data['siswaRekap']).' Siswa'],
            ['Pemasukan Kas Bulan Ini', 'Rp '.number_format($this->data['totalMasuk'], 0, ',', '.')],
            ['Pengeluaran Kas Bulan Ini', 'Rp '.number_format($this->data['totalKeluar'], 0, ',', '.')],
            ['Surplus / Defisit Kas Periode', 'Rp '.number_format($this->data['saldoPeriode'], 0, ',', '.')],
            ['Saldo Total Kas Terkini', 'Rp '.number_format($this->data['saldoTotal'], 0, ',', '.')],
            ['---', '---'],
            ['Total Kehadiran (Hadir)', $this->data['absensiHadir'].' sesi'],
            ['Total Terlambat', ($this->data['absensiTerlambat'] ?? 0).' sesi'],
            ['Total Sakit', $this->data['absensiSakit'].' sesi'],
            ['Total Izin', $this->data['absensiIzin'].' sesi'],
            ['Total Alpa / Tanpa Keterangan', $this->data['absensiAlpa'].' sesi'],
            ['---', '---'],
            ['Catatan Apresiasi Karakter', '+'.$this->data['totalApresiasi'].' catatan'],
            ['Pelanggaran Tata Tertib', $this->data['totalPelanggaran'].' kasus'],
            ['Sesi Konseling Jurnal Bimbingan', $this->data['jurnalCount'].' sesi'],
            ['Prestasi Siswa Diraih Bulan Ini', $this->data['prestasiBulan']->count().' prestasi'],
        ]);
    }
}

