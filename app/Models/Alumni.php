<?php

namespace App\Models;

use App\Enums\StatusAlumni;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Support\Str;

// Model direktori & tracer study alumni: otomatis buat tracer_token unik saat dibuat agar alumni bisa update karier tanpa login
class Alumni extends Model
{
    protected $table = 'alumnis';

    protected $fillable = [
        'rayon_id', 'user_id', 'nama', 'angkatan_lulus', 'jurusan_id', 'status',
        'instansi', 'posisi', 'kota', 'kontak', 'linkedin_url', 'testimoni',
        'is_mentor', 'topik_mentoring', 'tracer_token', 'tracer_updated_at',
    ];

    protected function casts(): array
    {
        return [
            'status' => StatusAlumni::class,
            'is_mentor' => 'boolean',
            'tracer_updated_at' => 'datetime',
        ];
    }

    public function rayon(): BelongsTo
    {
        return $this->belongsTo(Rayon::class);
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function jurusan(): BelongsTo
    {
        return $this->belongsTo(Jurusan::class);
    }

    protected static function booted(): void
    {
        static::creating(function (Alumni $a) {
            if (empty($a->rayon_id)) {
                $a->rayon_id = Rayon::where('name', 'Sukasari 1')->value('id') ?? Rayon::value('id') ?? 1;
            }
            if (empty($a->tracer_token)) {
                $a->tracer_token = Str::random(32);
            }
        });
    }

    public function ensureTracerToken(): string
    {
        if (empty($this->tracer_token)) {
            $this->update(['tracer_token' => Str::random(32)]);
        }

        return $this->tracer_token;
    }

    public function getInitialsAttribute(): string
    {
        return collect(explode(' ', trim((string) $this->nama)))
            ->filter()
            ->map(fn ($part) => strtoupper(substr($part, 0, 1)))
            ->take(2)
            ->join('') ?: 'A';
    }

    public function getStatusEnumAttribute(): ?StatusAlumni
    {
        return $this->status instanceof StatusAlumni
            ? $this->status
            : StatusAlumni::tryFrom((string) $this->status);
    }

    public function getNormalizedLinkedinUrlAttribute(): ?string
    {
        $raw = trim((string) $this->linkedin_url);
        if ($raw === '') {
            return null;
        }

        return str_starts_with($raw, 'http') ? $raw : 'https://' . ltrim($raw, '/');
    }

    public function getWhatsappUrlAttribute(): ?string
    {
        $raw = trim((string) $this->kontak);
        if ($raw === '' || ! preg_match('/^[0-9+]/', $raw)) {
            return null;
        }

        $digits = preg_replace('/[^0-9]/', '', $raw);
        if (str_starts_with($digits, '0')) {
            $digits = '62' . substr($digits, 1);
        }

        return $digits !== '' ? 'https://wa.me/' . $digits : null;
    }

    public function scopeFilter(Builder $q, array $f): Builder
    {
        return $q
            ->when($f['angkatan'] ?? null, fn ($q, $v) => $q->where('angkatan_lulus', $v))
            ->when($f['status'] ?? null, fn ($q, $v) => $q->where('status', $v))
            ->when($f['jurusan_id'] ?? null, fn ($q, $v) => $q->where('jurusan_id', $v))
            ->when($f['kota'] ?? null, fn ($q, $v) => $q->where('kota', $v))
            ->when(! empty($f['mentor']), fn ($q) => $q->where('is_mentor', true))
            ->when($f['search'] ?? null, fn ($q, $s) => $q->where(fn ($w) => $w->where('nama', 'like', "%{$s}%")
                ->orWhere('instansi', 'like', "%{$s}%")
                ->orWhere('posisi', 'like', "%{$s}%")
                ->orWhere('kota', 'like', "%{$s}%")
                ->orWhere('topik_mentoring', 'like', "%{$s}%")));
    }
}
