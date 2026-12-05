<?php

namespace App\Models;

use App\Enums\Gender;
use App\Enums\JabatanPengurus;
use App\Enums\UserRole;
use App\Models\Concerns\HasActivityLogs;
use Illuminate\Contracts\Auth\MustVerifyEmail;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasOne;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Illuminate\Support\Facades\Storage;
use Spatie\Permission\Models\Role as SpatieRole;
use Spatie\Permission\Traits\HasRoles;

// Model pusat akun pengguna (admin, guru, siswa, pengurus) beserta relasi ke seluruh modul rayon
// Menggunakan SoftDeletes agar data siswa/user yang dihapus tetap aman untuk riwayat transaksi dan log
class User extends Authenticatable
{
    use HasActivityLogs, HasFactory, HasRoles, Notifiable, SoftDeletes;

    protected $table = 'users';

    protected $fillable = [
        'rayon_id', 'rombel_id', 'role', 'username', 'nis', 'name', 'email', 'password',
        'phone', 'parent_phone', 'gender', 'photo', 'angkatan', 'total_poin', 'is_active',
    ];

    protected $hidden = ['password', 'remember_token'];

    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password' => 'hashed',
            'role' => UserRole::class,
            'gender' => Gender::class,
            'is_active' => 'boolean',
            'total_poin' => 'integer',
        ];
    }

    protected static function booted(): void
    {
        // Sinkronkan role enum -> role Spatie (untuk middleware role:)
        static::created(fn (User $user) => $user->syncBaseRole());

        static::updated(function (User $user) {
            if ($user->wasChanged('role')) {
                $user->syncBaseRole();
            }
        });
    }

    /**
     * Role dasar (admin/guru/siswa) disinkronkan dari kolom `role`.
     * Role tambahan `pengurus` dipertahankan jika user adalah siswa.
     */
    public function syncBaseRole(): void
    {
        $roles = [$this->role->value];

        if ($this->role === UserRole::Siswa && $this->hasRole('pengurus')) {
            $roles[] = 'pengurus';
        }

        foreach ($roles as $name) {
            SpatieRole::findOrCreate($name, 'web');
        }

        $this->syncRoles($roles);
    }

    // ------------------------------------------------------------------
    // Relasi
    // ------------------------------------------------------------------
    public function rayon(): BelongsTo
    {
        return $this->belongsTo(Rayon::class);
    }

    public function rombel(): BelongsTo
    {
        return $this->belongsTo(Rombel::class);
    }

    public function absensis(): HasMany
    {
        return $this->hasMany(Absensi::class);
    }

    public function jadwalPikets(): HasMany
    {
        return $this->hasMany(JadwalPiket::class);
    }

    public function uangKas(): HasMany
    {
        return $this->hasMany(UangKas::class);
    }

    public function poinKedisiplinans(): HasMany
    {
        return $this->hasMany(PoinKedisiplinan::class);
    }

    public function jurnalBimbingans(): HasMany
    {
        return $this->hasMany(JurnalBimbingan::class);
    }

    public function prestasis(): HasMany
    {
        return $this->hasMany(Prestasi::class);
    }

    public function notifikasis(): HasMany
    {
        return $this->hasMany(Notifikasi::class);
    }

    public function strukturPengurus(): HasMany
    {
        return $this->hasMany(StrukturPengurus::class);
    }

    public function latestStrukturPengurus(): HasOne
    {
        return $this->hasOne(StrukturPengurus::class)->latestOfMany('id');
    }

    /** hasMany: siswa -> sertifikat keahlian */
    public function sertifikats(): HasMany
    {
        return $this->hasMany(Sertifikat::class);
    }

    /** hasMany: siswa -> aspirasi & konseling sebaya */
    public function aspirasis(): HasMany
    {
        return $this->hasMany(Aspirasi::class);
    }

    /** hasMany: siswa -> pembiasaan ibadah & karakter harian */
    public function pembiasaanHarians(): HasMany
    {
        return $this->hasMany(PembiasaanHarian::class);
    }

    /** hasOne: siswa -> profil talenta */
    public function talenta(): HasOne
    {
        return $this->hasOne(Talenta::class);
    }

    /** belongsToMany: siswa <-> kegiatan (peserta) */
    public function kegiatans(): BelongsToMany
    {
        return $this->belongsToMany(Kegiatan::class, 'kegiatan_peserta')
            ->withPivot('hadir')
            ->withTimestamps();
    }

    // ------------------------------------------------------------------
    // Accessor & helper
    // ------------------------------------------------------------------
    public function getPhotoUrlAttribute(): ?string
    {
        return $this->photo ? Storage::disk('public')->url($this->photo) : null;
    }

    public function getInitialsAttribute(): string
    {
        $parts = preg_split('/\s+/', trim($this->name));

        return mb_strtoupper(
            mb_substr($parts[0] ?? '', 0, 1).mb_substr($parts[1] ?? '', 0, 1)
        );
    }

    /** Status poin: Baik (>=80), Perhatian (50-79), Kritis (<50). */
    public function getStatusPoinAttribute(): string
    {
        return match (true) {
            $this->total_poin >= config('sukasari.poin.baik') => 'Baik',
            $this->total_poin >= config('sukasari.poin.perhatian') => 'Perhatian',
            default => 'Kritis',
        };
    }

    public function isAdmin(): bool
    {
        return $this->role === UserRole::Admin;
    }

    public function isGuru(): bool
    {
        return $this->role === UserRole::Guru;
    }

    public function isSiswa(): bool
    {
        return $this->role === UserRole::Siswa;
    }

    public function isPengurus(): bool
    {
        return $this->hasRole('pengurus');
    }

    /** Jabatan pengurus aktif dari StrukturPengurus (null jika belum terikat atau bukan pengurus). */
    public function jabatanPengurus(): ?JabatanPengurus
    {
        if (! $this->isPengurus()) {
            return null;
        }

        if ($this->relationLoaded('strukturPengurus')) {
            return $this->strukturPengurus->sortByDesc('id')->first()?->jabatan;
        }

        return $this->latestStrukturPengurus?->jabatan;
    }

    /**
     * Cek apakah user memiliki kapabilitas panel pengurus tertentu.
     * Jika user ber-role `pengurus` tanpa entri StrukturPengurus (mis. akun/test generik),
     * gunakan kapabilitas pengurus standar (tanpa piket).
     */
    public function canPengurus(string $capability): bool
    {
        if (! $this->isPengurus()) {
            return false;
        }

        $jabatan = $this->jabatanPengurus();
        if ($jabatan !== null) {
            return in_array($capability, $jabatan->capabilities(), true);
        }

        return in_array($capability, [
            'pengumuman',
            'absensi',
            'siswa.view',
            'kas.view',
            'kas.manage',
            'kegiatan',
            'galeri',
            'laporan',
        ], true);
    }

    // ------------------------------------------------------------------
    // Local scopes (filter & sorting) — dipakai penuh mulai Phase 2
    // ------------------------------------------------------------------
    public function scopeSiswa(Builder $q): Builder
    {
        return $q->where('role', UserRole::Siswa->value);
    }

    public function scopeGuru(Builder $q): Builder
    {
        return $q->where('role', UserRole::Guru->value);
    }

    public function scopeAdmin(Builder $q): Builder
    {
        return $q->where('role', UserRole::Admin->value);
    }

    public function scopeActive(Builder $q): Builder
    {
        return $q->where('is_active', true);
    }

    public function scopeSameRayon(Builder $q, ?int $rayonId): Builder
    {
        return $rayonId ? $q->where('rayon_id', $rayonId) : $q;
    }

    public function scopeFilter(Builder $q, array $f): Builder
    {
        return $q
            ->when($f['search'] ?? null, fn ($q, $s) => $q->where(fn ($w) => $w
                ->where('name', 'like', "%{$s}%")
                ->orWhere('username', 'like', "%{$s}%")
                ->orWhere('email', 'like', "%{$s}%")))
            ->when($f['rombel_id'] ?? null, fn ($q, $v) => $q->where('rombel_id', $v))
            ->when($f['jurusan_id'] ?? null, fn ($q, $v) => $q->whereHas('rombel', fn ($r) => $r->where('jurusan_id', $v)))
            ->when($f['tingkat'] ?? null, fn ($q, $v) => $q->whereHas('rombel', fn ($r) => $r->where('tingkat', $v)))
            ->when($f['angkatan'] ?? null, fn ($q, $v) => $q->where('angkatan', $v))
            ->when(isset($f['status']) && $f['status'] !== '', fn ($q) => $q->where('is_active', (bool) $f['status']));
    }

    public function scopeSort(Builder $q, ?string $by = 'name', ?string $dir = 'asc'): Builder
    {
        $allowed = ['name', 'total_poin', 'created_at', 'username', 'angkatan'];
        $by = in_array($by, $allowed, true) ? $by : 'name';
        $dir = strtolower((string) $dir) === 'desc' ? 'desc' : 'asc';

        return $q->orderBy($by, $dir);
    }

    /**
     * Tautan WhatsApp langsung (1-klik) untuk menghubungi siswa atau wali murid.
     */
    public function getWaLink(?string $customText = null): string
    {
        $raw = $this->phone ?: $this->parent_phone;
        if (! $raw) {
            $msg = urlencode($customText ?? "Halo {$this->name}, kami dari Rayon Sukasari 1 SMK Wikrama.");
            return "https://wa.me/?text={$msg}";
        }

        $clean = preg_replace('/[^0-9]/', '', $raw);
        if (str_starts_with($clean, '0')) {
            $clean = '62' . substr($clean, 1);
        } elseif (! str_starts_with($clean, '62')) {
            $clean = '62' . $clean;
        }

        $msg = urlencode($customText ?? "Halo {$this->name}, kami dari Rayon Sukasari 1 SMK Wikrama Bogor.");
        return "https://wa.me/{$clean}?text={$msg}";
    }
}
