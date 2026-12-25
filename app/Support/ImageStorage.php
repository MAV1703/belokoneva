<?php

namespace App\Support;

use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Intervention\Image\Drivers\Gd\Driver;
use Intervention\Image\ImageManager;

class ImageStorage
{
    private const MAX_WIDTH = 800;

    private const QUALITY = 80;

    public static function store(UploadedFile $file, string $directory): string
    {
        $name = $file->hashName();
        $relativePath = $directory.'/'.$name;

        Storage::disk('public')->makeDirectory($directory);

        $image = (new ImageManager(Driver::class))
            ->decodePath($file->getRealPath())
            ->scaleDown(width: self::MAX_WIDTH);

        $extension = strtolower(pathinfo($name, PATHINFO_EXTENSION));
        $encoded = in_array($extension, ['jpg', 'jpeg', 'webp'], true)
            ? $image->encodeUsingFileExtension($extension, quality: self::QUALITY)
            : $image->encodeUsingFileExtension($extension);

        $encoded->save(Storage::disk('public')->path($relativePath));

        return $relativePath;
    }
}
