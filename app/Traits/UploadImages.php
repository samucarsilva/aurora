<?php

namespace App\Traits;

use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

use Intervention\Image\Laravel\Facades\Image;

trait UploadImages
{

    /**
     * Optimize and upload an image.
     */

    protected function uploadImage(
        UploadedFile $file, 
        string $directory, 
        int $width = 400, 
        int $height = 300, 
        ?string $oldPath = null
    ): string {

        if ($oldPath && Storage::disk('public')->exists($oldPath)) {
            Storage::disk('public')->delete($oldPath);
        }

        // Generates a unique name.

        $filename = Str::random(40) . '.webp';
        $path = "{$directory}/{$filename}";

        // Processing the image.

        $encodedImage = Image::read($file)
            ->cover($width, $height)
            ->toWebp(quality: 80);

        Storage::disk('public')->put($path, (string) $encodedImage);

        return $path;
    }

}