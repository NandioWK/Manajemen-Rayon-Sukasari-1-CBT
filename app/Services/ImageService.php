<?php

namespace App\Services;

use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Intervention\Image\Laravel\Facades\Image;

// Service helper untuk resize, kompres, dan hapus gambar di storage public
class ImageService
{
    // Crop dan kompres foto profil menjadi persegi 400x400 kualitas JPEG 80%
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

    // Perkecil lebar gambar bukti (surat/galeri/kegiatan) maksimal $maxWidth px dan kompres 75% biar hemat storage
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

    // Hapus file lama dari storage public jika path-nya ada
    public function delete(?string $path): void
    {
        if ($path) {
            Storage::disk('public')->delete($path);
        }
    }
}
