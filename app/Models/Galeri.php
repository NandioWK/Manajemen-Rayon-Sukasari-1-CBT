<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Support\Facades\Storage;

// Model foto/video dokumentasi rayon (terhubung ke rayon, kegiatan opsional, dan user pengunggah)
class Galeri extends Model
{
    protected $table = 'galeris';

    protected $fillable = ['rayon_id', 'kegiatan_id', 'judul', 'file_path', 'tipe', 'uploaded_by'];

    public function rayon(): BelongsTo
    {
        return $this->belongsTo(Rayon::class);
    }

    public function kegiatan(): BelongsTo
    {
        return $this->belongsTo(Kegiatan::class);
    }

    public function uploader(): BelongsTo
    {
        return $this->belongsTo(User::class, 'uploaded_by');
    }

    public function getUrlAttribute(): string
    {
        return Storage::disk('public')->url($this->file_path);
    }
}
