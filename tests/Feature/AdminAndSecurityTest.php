<?php

namespace Tests\Feature;

use App\Models\Official;
use App\Models\Post;
use App\Models\Setting;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class AdminAndSecurityTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        Storage::fake('public');
        $this->seed();
    }

    public function test_create_admin_command_enforces_strong_password_and_creates_users(): void
    {
        $this->artisan('desa:buat-admin', [
            '--name' => 'Pengelola Uji',
            '--email' => 'lemah@desa.test',
            '--password' => 'password123',
            '--role' => 'admin',
        ])->assertExitCode(1);

        $this->assertDatabaseMissing('users', ['email' => 'lemah@desa.test']);

        $this->artisan('desa:buat-admin', [
            '--name' => 'Admin Desa',
            '--email' => 'admin@desa.test',
            '--password' => 'KuatSekali#2026!',
            '--role' => 'admin',
        ])->assertExitCode(0);

        $admin = User::query()->where('email', 'admin@desa.test')->first();
        $this->assertNotNull($admin);
        $this->assertSame(User::ROLE_ADMIN, $admin->role);
        $this->assertTrue(Hash::check('KuatSekali#2026!', $admin->password));
    }

    public function test_guests_cannot_access_admin_panel(): void
    {
        $this->get('/admin')->assertRedirect('/admin/login');
        $this->get('/admin/users')->assertRedirect('/admin/login');
        $this->get('/admin/posts')->assertRedirect('/admin/login');
    }

    public function test_admin_has_full_access(): void
    {
        $admin = User::query()->create([
            'name' => 'Kepala Admin',
            'email' => 'superadmin@desa.test',
            'password' => 'AdminDesa#2026!Strong',
            'role' => User::ROLE_ADMIN,
        ]);

        $setting = Setting::query()->firstOrFail();
        $official = Official::query()->firstOrFail();
        $post = Post::query()->firstOrFail();

        $this->actingAs($admin);
        $this->get('/admin')->assertOk();
        $this->get('/admin/users')->assertOk();
        $this->get('/admin/settings/' . $setting->id . '/edit')->assertOk();
        $this->get('/admin/posts/' . $post->id . '/edit')->assertOk();
        $this->assertTrue($admin->can('delete', $official));
        $this->assertFalse($admin->can('delete', $admin));
    }

    public function test_editor_can_manage_content_but_is_restricted_from_users_and_settings_edit(): void
    {
        $editor = User::query()->create([
            'name' => 'Operator Konten',
            'email' => 'editor@desa.test',
            'password' => 'EditorDesa#2026!Strong',
            'role' => User::ROLE_EDITOR,
        ]);

        $setting = Setting::query()->firstOrFail();
        $official = Official::query()->firstOrFail();

        $this->actingAs($editor);
        $this->get('/admin')->assertOk();
        $this->get('/admin/posts')->assertOk();
        $this->get('/admin/umkms')->assertOk();
        $this->get('/admin/potentials')->assertOk();
        $this->get('/admin/galleries')->assertOk();
        $this->get('/admin/officials')->assertOk();
        $this->get('/admin/settings')->assertOk();

        $this->get('/admin/users')->assertForbidden();
        $this->get('/admin/settings/' . $setting->id . '/edit')->assertForbidden();
        $this->assertFalse($editor->can('delete', $official));
    }

    public function test_production_env_example_and_gitignore_are_hardened(): void
    {
        $envExample = file_get_contents(base_path('.env.example'));
        $gitignore = file_get_contents(base_path('.gitignore'));

        $this->assertStringContainsString('APP_DEBUG=false', (string) $envExample);
        $this->assertStringContainsString('.env', (string) $gitignore);
    }
}
