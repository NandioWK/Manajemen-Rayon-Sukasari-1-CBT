<?php

namespace App\Services;

use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Intervention\Image\Laravel\Facades\Image;

/**
 * Kompres & simpan gambar ke disk "public" (storage/app/public).
 * Dipakai untuk foto profil (Phase 1) dan bukti piket/kas/surat (Phase 2+).
 */
class ImageService
{
    /** Foto profil persegi 400x400. */
    public function storeAvatar(UploadedFile $file, string $dir = 'avatars'): string
    {
        $img = method_exists(Image::getFacadeRoot(), 'read')
            ? Image::read($file)
            : Image::decode($file);

        $img = $img->cover(400, 400);

        $encoded = method_exists($img, 'toJpeg')
            ? $img->toJpeg(80)
            : $img->encodeUsingFileExtension('jpg', quality: 80);

        $path = trim($dir, '/').'/'.uniqid('', true).'.jpg';

        Storage::disk('public')->put($path, (string) $encoded);

        return $path;
    }

    /** Foto bukti: lebar maksimum $maxWidth px, kualitas 75, hasil umumnya jauh < 2MB. */
    public function storeCompressed(UploadedFile $file, string $dir, int $maxWidth = 1280): string
    {
        $img = method_exists(Image::getFacadeRoot(), 'read')
            ? Image::read($file)
            : Image::decode($file);

        $img = $img->scaleDown(width: $maxWidth);

        $encoded = method_exists($img, 'toJpeg')
            ? $img->toJpeg(75)
            : $img->encodeUsingFileExtension('jpg', quality: 75);

        $path = trim($dir, '/').'/'.uniqid('', true).'.jpg';

        Storage::disk('public')->put($path, (string) $encoded);

        return $path;
    }

    public function delete(?string $path): void
    {
        if ($path) {
            Storage::disk('public')->delete($path);
        }
    }
}
