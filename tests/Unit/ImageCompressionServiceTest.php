<?php

namespace Tests\Unit;

use App\Models\Official;
use App\Services\ImageCompressionService;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use InvalidArgumentException;
use Tests\TestCase;

class ImageCompressionServiceTest extends TestCase
{
    use RefreshDatabase;

    public function test_it_resizes_and_compresses_oversized_images_to_webp(): void
    {
        Storage::fake('public');

        $image = imagecreatetruecolor(2400, 1600);
        $bg = imagecolorallocate($image, 27, 127, 71);
        imagefilledrectangle($image, 0, 0, 2400, 1600, $bg);

        $tmpFile = tempnam(sys_get_temp_dir(), 'test_img_') . '.jpg';
        imagejpeg($image, $tmpFile, 88);
        imagedestroy($image);

        $uploadedFile = new UploadedFile($tmpFile, 'foto-desa.jpg', 'image/jpeg', null, true);

        $service = app(ImageCompressionService::class);
        $storedPath = $service->storeCompressed($uploadedFile, 'officials', 800, 800, 80);

        @unlink($tmpFile);

        Storage::disk('public')->assertExists($storedPath);
        $this->assertStringEndsWith('.webp', $storedPath);

        $savedBytes = Storage::disk('public')->get($storedPath);
        $info = getimagesizefromstring($savedBytes);
        $this->assertNotFalse($info);
        $this->assertLessThanOrEqual(800, $info[0]);
        $this->assertLessThanOrEqual(800, $info[1]);
    }

    public function test_it_rejects_disguised_non_image_files(): void
    {
        Storage::fake('public');

        $fakeFile = UploadedFile::fake()->createWithContent('shell.jpg', '<?php echo "evil"; ?>');

        $this->expectException(InvalidArgumentException::class);
        app(ImageCompressionService::class)->storeCompressed($fakeFile, 'posts');
    }

    public function test_it_rejects_files_larger_than_2mb(): void
    {
        Storage::fake('public');

        $tooBig = UploadedFile::fake()->create('oversized.jpg', 2500, 'image/jpeg');

        $this->expectException(InvalidArgumentException::class);
        app(ImageCompressionService::class)->storeCompressed($tooBig, 'posts');
    }

    public function test_deleting_or_updating_model_removes_old_media_file(): void
    {
        Storage::fake('public');
        Storage::disk('public')->put('officials/old.webp', 'old-bytes');
        Storage::disk('public')->put('officials/new.webp', 'new-bytes');

        $official = Official::query()->create([
            'nama' => 'Perangkat Uji',
            'jabatan' => 'Kaur Umum',
            'foto' => 'officials/old.webp',
            'urutan' => 1,
        ]);

        $official->update(['foto' => 'officials/new.webp']);
        Storage::disk('public')->assertMissing('officials/old.webp');
        Storage::disk('public')->assertExists('officials/new.webp');

        $official->delete();
        Storage::disk('public')->assertMissing('officials/new.webp');
    }
}
