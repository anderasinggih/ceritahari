<?php

namespace Tests\Unit;

use App\Services\Media\ImageOptimizerService;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class ImageOptimizerServiceTest extends TestCase
{
    public function test_resizes_and_compresses_oversized_image_to_jpeg(): void
    {
        Storage::fake('public');

        $uploaded = UploadedFile::fake()->image('oversized.png', 2400, 1800);
        $service = new ImageOptimizerService();

        $storedPath = $service->storeCompressed($uploaded, 'test-uploads', 1200, 80, 'public');

        $this->assertStringEndsWith('.jpg', $storedPath);
        Storage::disk('public')->assertExists($storedPath);

        $bytes = Storage::disk('public')->get($storedPath);
        $info = getimagesizefromstring($bytes);
        $this->assertNotFalse($info);
        $this->assertSame(1200, $info[0]);
        $this->assertSame(900, $info[1]);
    }
}
