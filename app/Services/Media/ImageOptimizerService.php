<?php

namespace App\Services\Media;

use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class ImageOptimizerService
{
    public function storeCompressed(
        UploadedFile $file,
        string $directory,
        int $maxDimension = 1600,
        int $quality = 80,
        string $disk = 'public',
    ): string {
        $realPath = $file->getRealPath();
        $raw = $realPath ? @file_get_contents($realPath) : false;

        if ($raw === false || ! function_exists('imagecreatefromstring')) {
            return $file->store($directory, $disk);
        }

        $source = @imagecreatefromstring($raw);
        if ($source === false) {
            return $file->store($directory, $disk);
        }

        $origW = imagesx($source);
        $origH = imagesy($source);
        if ($origW <= 0 || $origH <= 0) {
            return $file->store($directory, $disk);
        }

        $scale = min(1.0, $maxDimension / max($origW, $origH));
        $targetW = max(1, (int) round($origW * $scale));
        $targetH = max(1, (int) round($origH * $scale));

        $canvas = imagecreatetruecolor($targetW, $targetH);
        $white = imagecolorallocate($canvas, 255, 255, 255);
        imagefill($canvas, 0, 0, $white);
        imagecopyresampled($canvas, $source, 0, 0, 0, 0, $targetW, $targetH, $origW, $origH);

        ob_start();
        imagejpeg($canvas, null, max(50, min(92, $quality)));
        $encoded = ob_get_clean();

        if (! is_string($encoded) || $encoded === '') {
            return $file->store($directory, $disk);
        }

        $filename = trim($directory, '/').'/'.Str::random(32).'.jpg';
        Storage::disk($disk)->put($filename, $encoded);

        return $filename;
    }
}
