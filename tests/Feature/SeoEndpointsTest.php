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

    public function test_square_favicons_and_organization_logo_metadata_are_present(): void
    {
        $icoPath = public_path('favicon.ico');
        $this->assertFileExists($icoPath);
        $this->assertGreaterThan(100, filesize($icoPath));

        foreach (['favicon-48x48.png', 'favicon-96x96.png', 'favicon-192x192.png', 'apple-touch-icon.png', 'logo-bmkg-square.png'] as $icon) {
            $path = public_path('images/' . $icon);
            $this->assertFileExists($path);
            $dims = getimagesize($path);
            $this->assertNotFalse($dims);
            $this->assertSame($dims[0], $dims[1], "{$icon} must have a 1:1 square aspect ratio");
            $this->assertGreaterThanOrEqual(48, $dims[0]);
        }

        $home = $this->get('/');
        $home->assertOk();
        $home->assertSee('favicon-48x48.png', false);
        $home->assertSee('favicon-192x192.png', false);
        $home->assertSee('apple-touch-icon.png', false);
        $home->assertSee('og:image', false);
        $home->assertSee('logo-bmkg-square.png', false);
        $home->assertSee('"@type":"WebSite"', false);
    }
}
