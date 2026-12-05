<?php

namespace App\Models;

use App\Enums\Hari;
use App\Enums\PiketStatus;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Support\Facades\Storage;

// Model jadwal piket 5R mingguan: menghubungkan siswa (user_id), area piket (area_piket_id), dan pemeriksa (verified_by)
class JadwalPiket extends Model
{
    public const DAFTAR_TUGAS_5R = [
        'Menyapu & membersihkan lantai',
        'Mengepel / mengelap kaca & meja',
        'Merapikan kursi, meja & barang (5R)',
        'Membuang sampah ke tempatnya',
        'Membersihkan papan tulis & rak area',
    ];

    protected $table = 'jadwal_pikets';

    protected $fillable = [
        'user_id', 'area_piket_id', 'day', 'week_start', 'status', 'proof_file',
        'tugas_selesai', 'catatan_kegiatan',
        'upload_time', 'verified_time', 'verified_by', 'reject_reason',
    ];

    protected function casts(): array
    {
        return [
            'day' => Hari::class,
            'status' => PiketStatus::class,
            'week_start' => 'date',
            'tugas_selesai' => 'array',
            'upload_time' => 'datetime',
            'verified_time' => 'datetime',
        ];
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function area(): BelongsTo
    {
        return $this->belongsTo(AreaPiket::class, 'area_piket_id');
    }

    public function verifier(): BelongsTo
    {
        return $this->belongsTo(User::class, 'verified_by');
    }

    /** Tanggal sebenarnya dari hari piket pada minggu tersebut. */
    public function getTanggalAttribute(): \Carbon\Carbon
    {
        $index = array_search($this->day, Hari::cases(), true);

        return $this->week_start->copy()->addDays($index === false ? 0 : $index);
    }

    public function getProofUrlAttribute(): ?string
    {
        return $this->proof_file ? Storage::disk('public')->url($this->proof_file) : null;
    }

    public function getSudahDilaporkanAttribute(): bool
    {
        return ! empty($this->tugas_selesai)
            || ! empty(trim((string) $this->catatan_kegiatan))
            || ! empty($this->proof_file)
            || $this->upload_time !== null;
    }

    public function getRingkasanKegiatanAttribute(): string
    {
        $parts = array_values(array_filter($this->tugas_selesai ?? []));
        $catatan = trim((string) $this->catatan_kegiatan);
        if ($catatan !== '') {
            $parts[] = $catatan;
        }

        return $parts !== [] ? implode(' · ', $parts) : '—';
    }

    /** True jika laporan dikirim lewat batas jam (default 07:00 WIB) pada hari yang sama. */
    public function getIsTerlambatAttribute(): bool
    {
        if (! $this->upload_time) {
            return false;
        }

        $batas = $this->upload_time->copy()->setTimeFromTimeString(config('sukasari.batas_jam'));

        return $this->upload_time->greaterThan($batas);
    }

    public function scopePending(Builder $q): Builder
    {
        return $q->where('status', PiketStatus::Pending->value);
    }

    public function scopeFilter(Builder $q, array $f): Builder
    {
        return $q
            ->when($f['status'] ?? null, fn ($q, $v) => $q->where('status', $v))
            ->when($f['day'] ?? null, fn ($q, $v) => $q->where('day', $v))
            ->when($f['week_start'] ?? null, fn ($q, $v) => $q->whereDate('week_start', $v))
            ->when($f['area_piket_id'] ?? null, fn ($q, $v) => $q->where('area_piket_id', $v));
    }

    public function scopeSort(Builder $q, ?string $by = 'upload_time', ?string $dir = 'desc'): Builder
    {
        $by = in_array($by, ['upload_time', 'week_start', 'created_at'], true) ? $by : 'upload_time';

        return $q->orderBy($by, strtolower((string) $dir) === 'asc' ? 'asc' : 'desc');
    }
}
