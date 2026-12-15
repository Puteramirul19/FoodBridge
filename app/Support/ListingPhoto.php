<?php

namespace App\Support;

use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Illuminate\Validation\ValidationException;

class ListingPhoto
{
    private const MAX_WIDTH = 1200;

    /**
     * Saves a smaller WebP copy and returns its path. Re-encoding also drops
     * the photo's metadata, which can include where it was taken.
     */
    public static function store(UploadedFile $file): string
    {
        $image = @imagecreatefromstring($file->getContent());

        if (! $image) {
            throw ValidationException::withMessages(['photo' => __('messages.photo_unreadable')]);
        }

        $image = self::upright($image, $file);

        if (imagesx($image) > self::MAX_WIDTH) {
            $image = imagescale($image, self::MAX_WIDTH);
        }

        imagepalettetotruecolor($image);
        ob_start();
        imagewebp($image, null, 80);

        $path = 'listings/'.Str::random(40).'.webp';
        Storage::disk(config('foodbridge.photo_disk'))->put($path, ob_get_clean(), 'public');

        return $path;
    }

    /** Phones save photos sideways and note the rotation in the metadata. */
    private static function upright(\GdImage $image, UploadedFile $file): \GdImage
    {
        $orientation = @exif_read_data($file->getRealPath())['Orientation'] ?? 1;
        $angle = [3 => 180, 6 => -90, 8 => 90][$orientation] ?? 0;

        return $angle ? imagerotate($image, $angle, 0) : $image;
    }
}
