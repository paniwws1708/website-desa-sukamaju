<?php

namespace Tests\Feature;

use App\Filament\Resources\GalleryResource\Pages\CreateGallery;
use App\Filament\Resources\PostResource\Pages\CreatePost;
use App\Filament\Resources\UmkmResource\Pages\CreateUmkm;
use App\Filament\Resources\UserResource\Pages\CreateUser;
use App\Models\Gallery;
use App\Models\Post;
use App\Models\Umkm;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Livewire\Livewire;
use Tests\TestCase;

class FilamentCrudTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        Storage::fake('public');
        $this->seed();
    }

    public function test_editor_can_create_umkm_and_post_and_upload_compressed_gallery_photo(): void
    {
        $editor = User::query()->create([
            'name' => 'Editor Desa',
            'email' => 'editor-crud@desa.test',
            'password' => 'EditorKuat#2026!',
            'role' => User::ROLE_EDITOR,
        ]);

        $this->actingAs($editor);

        Livewire::test(CreateUmkm::class)
            ->fillForm([
                'nama_usaha' => 'Warung Kopi Desa',
                'pemilik' => 'Pak Joko',
                'kategori' => 'Kuliner',
                'kisaran_harga' => 'Rp5.000 - Rp20.000',
                'whatsapp' => '081234567891',
                'deskripsi' => 'Kopi seduh lokal hangat.',
                'tampil' => true,
            ])
            ->call('create')
            ->assertHasNoFormErrors();

        $this->assertDatabaseHas('umkm', ['nama_usaha' => 'Warung Kopi Desa']);

        Livewire::test(CreatePost::class)
            ->fillForm([
                'judul' => 'Kerja Bakti Akhir Pekan',
                'slug' => 'kerja-bakti-akhir-pekan',
                'tanggal' => now()->toDateString(),
                'tampil' => true,
                'ringkasan' => 'Gotong royong warga membersihkan lingkungan.',
                'isi' => '<p>Kegiatan berlangsung lancar sejak pagi hari.</p>',
            ])
            ->call('create')
            ->assertHasNoFormErrors();

        $this->assertDatabaseHas('posts', ['slug' => 'kerja-bakti-akhir-pekan']);

        $uploadedFile = UploadedFile::fake()->image('dokumentasi.jpg', 1800, 1200);

        Livewire::test(CreateGallery::class)
            ->fillForm([
                'judul' => 'Dokumentasi Jalan Sehat',
                'file' => $uploadedFile,
                'caption' => 'Kegiatan warga desa.',
            ])
            ->call('create')
            ->assertHasNoFormErrors();

        $gallery = Gallery::query()->where('judul', 'Dokumentasi Jalan Sehat')->first();
        $this->assertNotNull($gallery);
        $this->assertStringEndsWith('.webp', $gallery->file);
        Storage::disk('public')->assertExists($gallery->file);
    }

    public function test_admin_user_resource_rejects_weak_password_and_creates_strong_user(): void
    {
        $admin = User::query()->create([
            'name' => 'Admin Utama',
            'email' => 'admin-crud@desa.test',
            'password' => 'AdminKuat#2026!',
            'role' => User::ROLE_ADMIN,
        ]);

        $this->actingAs($admin);

        Livewire::test(CreateUser::class)
            ->fillForm([
                'name' => 'Calon Editor',
                'email' => 'lemah-ui@desa.test',
                'role' => User::ROLE_EDITOR,
                'password' => '12345678',
            ])
            ->call('create')
            ->assertHasFormErrors(['password']);

        Livewire::test(CreateUser::class)
            ->fillForm([
                'name' => 'Calon Editor',
                'email' => 'kuat-ui@desa.test',
                'role' => User::ROLE_EDITOR,
                'password' => 'EditorBaru#2026!',
            ])
            ->call('create')
            ->assertHasNoFormErrors();

        $this->assertDatabaseHas('users', [
            'email' => 'kuat-ui@desa.test',
            'role' => User::ROLE_EDITOR,
        ]);
    }
}
