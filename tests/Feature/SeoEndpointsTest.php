<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class SeoEndpointsTest extends TestCase
{
    use RefreshDatabase;

    public function test_robots_txt_allows_crawling_points_to_sitemap_and_hides_admin_path(): void
    {
        $response = $this->get('/robots.txt');

        $response->assertOk();
        $this->assertStringContainsString('text/plain', (string) $response->headers->get('Content-Type'));
        $response->assertSee('User-agent: *');
        $response->assertSee('Allow: /');
        $response->assertSee('Disallow: /api/');
        $response->assertSee('/sitemap.xml');
        $response->assertDontSee('adm-staklim-papsel');
    }

    public function test_sitemap_xml_lists_all_public_urls_only(): void
    {
        $response = $this->get('/sitemap.xml');

        $response->assertOk();
        $this->assertStringContainsString('application/xml', (string) $response->headers->get('Content-Type'));
        $response->assertSee('<urlset xmlns="http://www.sitemaps.org/schemas/sitemap/0.9">', false);
        $response->assertSee('/profil');
        $response->assertSee('/layanan');
        $response->assertSee('/produk');
        $response->assertSee('/produk/siling-malaria');
        $response->assertSee('/kontak');
        $response->assertDontSee('adm-staklim-papsel');
    }

    public function test_public_and_restricted_pages_have_appropriate_robots_meta_tags(): void
    {
        $home = $this->get('/');
        $home->assertOk();
        $home->assertSee('<meta name="description"', false);
        $home->assertSee('<link rel="canonical"', false);
        $home->assertSee('index, follow', false);

        $login = $this->get('/adm-staklim-papsel/masuk');
        $login->assertOk();
        $login->assertSee('<meta name="robots" content="noindex, nofollow">', false);

        $admin = User::factory()->create();
        $admin->forceFill(['role' => 'admin'])->save();

        $adminPage = $this->actingAs($admin)->get('/adm-staklim-papsel');
        $adminPage->assertOk();
        $adminPage->assertSee('<meta name="robots" content="noindex, nofollow">', false);
    }
}
