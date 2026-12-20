<?php

namespace Tests\Feature;

use App\Models\Post;
use App\Models\Setting;
use App\Models\Umkm;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class PublicPagesTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        Storage::fake('public');
        $this->seed();
    }

    public function test_seeder_populates_sample_data_without_any_default_user_accounts(): void
    {
        $this->assertSame(0, User::query()->count());
        $this->assertDatabaseCount('settings', 1);
        $this->assertGreaterThanOrEqual(4, \App\Models\Official::query()->count());
        $this->assertGreaterThanOrEqual(3, \App\Models\Potential::query()->count());
        $this->assertGreaterThanOrEqual(4, Umkm::query()->count());
        $this->assertGreaterThanOrEqual(3, Post::query()->count());
        $this->assertGreaterThanOrEqual(3, \App\Models\Gallery::query()->count());

        $setting = Setting::current();
        $this->assertStringContainsString('[CONTOH]', $setting->nama_desa);
    }

    public function test_all_public_pages_render_successfully_with_security_headers(): void
    {
        $routes = [
            '/',
            '/profil',
            '/pemerintah-desa',
            '/potensi-desa',
            '/umkm',
            '/berita',
            '/lokasi',
            '/kontak',
        ];

        foreach ($routes as $uri) {
            $response = $this->get($uri);
            $response->assertOk();
            $response->assertHeader('X-Frame-Options', 'SAMEORIGIN');
            $response->assertHeader('X-Content-Type-Options', 'nosniff');
            $response->assertHeader('Referrer-Policy', 'strict-origin-when-cross-origin');
        }
    }

    public function test_home_page_contains_banner_umkm_search_sambutan_and_statistik(): void
    {
        $response = $this->get('/');

        $response->assertOk();
        $response->assertSee('Cari UMKM');
        $response->assertSee('Sambutan Kepala Desa');
        $response->assertSee('Jumlah Penduduk');
        $response->assertSee('[CONTOH]');
    }

    public function test_umkm_directory_filters_hidden_entries_and_formats_whatsapp_links(): void
    {
        Umkm::query()->create([
            'nama_usaha' => 'Usaha Rahasia Tersembunyi',
            'pemilik' => 'Budi',
            'kategori' => 'Kuliner',
            'deskripsi' => 'Tidak boleh tampil di publik.',
            'kisaran_harga' => 'Rp10.000',
            'whatsapp' => '081234567899',
            'tampil' => false,
        ]);

        $response = $this->get('/umkm?q=Keripik');
        $response->assertOk();
        $response->assertSee('Keripik Pisang');
        $response->assertSee('https://wa.me/6281234567801');
        $response->assertDontSee('Usaha Rahasia Tersembunyi');
    }

    public function test_posts_hide_unpublished_articles_and_sanitize_xss_payloads(): void
    {
        $hiddenPost = Post::query()->create([
            'judul' => 'Draf Rahasia Desa',
            'slug' => 'draf-rahasia-desa',
            'ringkasan' => 'Ringkasan draf',
            'isi' => '<p>Konten draf</p>',
            'tanggal' => now()->toDateString(),
            'tampil' => false,
        ]);

        $xssPost = Post::query()->create([
            'judul' => 'Pengumuman Resmi Uji Keamanan',
            'slug' => 'pengumuman-resmi-uji-keamanan',
            'ringkasan' => 'Ringkasan aman',
            'isi' => '<p>Isi aman</p><script>alert("xss")</script><a href="javascript:alert(1)">Klik</a>',
            'tanggal' => now()->toDateString(),
            'tampil' => true,
        ]);

        $this->get('/berita/' . $hiddenPost->slug)->assertNotFound();
        $this->get('/berita')->assertDontSee('Draf Rahasia Desa');

        $detailResponse = $this->get('/berita/' . $xssPost->slug);
        $detailResponse->assertOk();
        $detailResponse->assertSee('Isi aman');
        $detailResponse->assertDontSee('<script>alert("xss")</script>', false);
        $detailResponse->assertDontSee('javascript:alert(1)', false);
    }

    public function test_location_page_shows_google_maps_button_for_valid_url(): void
    {
        $response = $this->get('/lokasi');
        $response->assertOk();
        $response->assertSee('Buka di Google Maps');
        $response->assertSee('https://maps.google.com/?q=-7.257472,112.752088');
    }

    public function test_contact_form_validates_input_and_prepares_whatsapp_link(): void
    {
        $this->post('/kontak/kirim-whatsapp', [
            'nama' => '',
            'keperluan' => 'a',
            'pesan' => 'ok',
        ])->assertSessionHasErrors(['nama', 'keperluan', 'pesan']);

        $validResponse = $this->post('/kontak/kirim-whatsapp', [
            'nama' => 'Siti Aminah',
            'keperluan' => 'Pengajuan Surat Keterangan',
            'pesan' => 'Mohon informasi syarat pembuatan surat domisili.',
        ]);

        $validResponse->assertRedirect();
        $validResponse->assertSessionHas('wa_ready_url');
        $this->assertStringContainsString(
            'https://wa.me/6281234567890',
            (string) session('wa_ready_url')
        );
    }
}
