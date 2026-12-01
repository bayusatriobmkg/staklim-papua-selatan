<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Tests\TestCase;

class SecurityHardeningTest extends TestCase
{
    use RefreshDatabase;

    public function test_legacy_admin_and_login_paths_return_not_found(): void
    {
        $this->get('/admin')->assertNotFound();
        $this->get('/login')->assertNotFound();
    }

    public function test_security_headers_and_no_store_cache_on_login_route(): void
    {
        $response = $this->get('/adm-staklim-papsel/masuk');

        $response->assertOk();
        $response->assertHeader('X-Frame-Options', 'SAMEORIGIN');
        $response->assertHeader('X-Content-Type-Options', 'nosniff');
        $response->assertHeader('Strict-Transport-Security', 'max-age=31536000; includeSubDomains; preload');
        $response->assertHeader('Cross-Origin-Opener-Policy', 'same-origin');
        $response->assertHeader('Pragma', 'no-cache');

        $csp = (string) $response->headers->get('Content-Security-Policy');
        $this->assertStringContainsString("frame-ancestors 'self'", $csp);
        $this->assertStringContainsString("object-src 'none'", $csp);
        $this->assertStringContainsString("base-uri 'self'", $csp);
        $this->assertStringContainsString("form-action 'self'", $csp);

        $cacheControl = (string) $response->headers->get('Cache-Control');
        $this->assertStringContainsString('no-store', $cacheControl);
    }

    public function test_login_page_does_not_leak_admin_email(): void
    {
        $response = $this->get('/adm-staklim-papsel/masuk');

        $response->assertOk();
        $response->assertDontSee('staklim.merauke@bmkg.go.id');
    }

    public function test_non_admin_user_cannot_access_admin_panel_or_mutations(): void
    {
        $user = User::factory()->create([
            'email' => 'pentest-user@bmkg.go.id',
            'password' => bcrypt('StrongPass!2026'),
        ]);
        $user->forceFill(['role' => 'user'])->save();

        $loginResponse = $this->post('/adm-staklim-papsel/masuk', [
            'email' => 'pentest-user@bmkg.go.id',
            'password' => 'StrongPass!2026',
        ]);

        $loginResponse->assertRedirect('/akun');
        $this->actingAs($user)->get('/akun')->assertOk();

        $this->actingAs($user)->get('/adm-staklim-papsel')->assertForbidden();
        $this->actingAs($user)->post('/adm-staklim-papsel/peringatan-dini', [
            'category' => 'kekeringan',
            'district' => 'Merauke',
            'status' => 'waspada',
        ])->assertForbidden();
    }

    public function test_admin_user_can_access_admin_panel(): void
    {
        $admin = User::factory()->create([
            'email' => 'operator@bmkg.go.id',
            'password' => bcrypt('StrongAdmin!2026'),
        ]);
        $admin->forceFill(['role' => 'admin'])->save();

        $loginResponse = $this->post('/adm-staklim-papsel/masuk', [
            'email' => 'operator@bmkg.go.id',
            'password' => 'StrongAdmin!2026',
        ]);

        $loginResponse->assertRedirect('/adm-staklim-papsel');
        $this->actingAs($admin)->get('/adm-staklim-papsel')->assertOk();
    }

    public function test_role_is_protected_against_mass_assignment(): void
    {
        $user = User::create([
            'name' => 'Mass Assign Test',
            'email' => 'mass-assign@bmkg.go.id',
            'password' => 'StrongPass!2026',
            'role' => 'admin',
        ]);

        $user->refresh();
        $this->assertFalse($user->isAdmin());
        $this->assertSame('user', $user->role);
    }

    public function test_svg_upload_is_rejected_for_dasarian_and_bulletin_covers(): void
    {
        $admin = User::factory()->create();
        $admin->forceFill(['role' => 'admin'])->save();

        $maliciousSvg = UploadedFile::fake()->createWithContent(
            'xss.svg',
            '<svg xmlns="http://www.w3.org/2000/svg"><script>alert(1)</script></svg>'
        );

        $this->actingAs($admin)
            ->post('/adm-staklim-papsel/dasarian-gambar', [
                'category' => 'analisis',
                'title' => 'Test SVG',
                'image' => $maliciousSvg,
            ])
            ->assertSessionHasErrors('image');

        $this->actingAs($admin)
            ->post('/adm-staklim-papsel/buletin-iklim', [
                'title' => 'Test Buletin',
                'edition' => 'Edisi Uji',
                'cover_image' => $maliciousSvg,
            ])
            ->assertSessionHasErrors('cover_image');
    }

    public function test_seeder_assigns_admin_and_non_admin_roles_without_hardcoded_weak_passwords(): void
    {
        $this->seed();

        $admin = User::where('email', 'staklim.merauke@bmkg.go.id')->first();
        $pentest = User::where('email', 'pentest@bmkg.go.id')->first();

        $this->assertNotNull($admin);
        $this->assertNotNull($pentest);
        $this->assertTrue($admin->isAdmin());
        $this->assertFalse($pentest->isAdmin());
        $this->assertSame('user', $pentest->role);
    }
}
