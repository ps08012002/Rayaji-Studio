<?php

namespace Tests\Feature;

use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class CompanyProfileTest extends TestCase
{
    use RefreshDatabase;

    public function test_company_profile_page_renders_rayaji_studio(): void
    {
        $response = $this->get('/');

        $response->assertOk();
        $response->assertSee('Rayaji Studio');
        $response->assertSee('Solusi IT Terpadu');
        $response->assertSee('InventarisKu');
        $response->assertSee('ANCR Coffee');

        $profile = $response->viewData('profile');
        $this->assertSame(count($profile['portfolio']), count($profile['testimonials']));
    }

    public function test_brand_logo_is_served_from_private_storage(): void
    {
        $response = $this->get('/brand/logo/clean_logo');

        $response->assertOk();
        $response->assertHeader('Content-Type', 'image/png');
    }

    public function test_consultation_brief_can_be_submitted(): void
    {
        $response = $this->postJson('/consultations', [
            'name' => 'Adrian F.',
            'contact' => '081234567890',
            'service' => 'Website & Portofolio',
            'deadline' => '1 minggu',
            'brief' => 'Saya butuh website company profile UMKM untuk kedai kopi.',
        ]);

        $response->assertCreated();
        $this->assertDatabaseHas('consultations', [
            'name' => 'Adrian F.',
            'service' => 'Website & Portofolio',
        ]);
    }

    public function test_portfolio_detail_pages_render_and_return_404_for_unknown_slug(): void
    {
        $this->get('/portfolio/inventarisku')
            ->assertOk()
            ->assertSee('InventarisKu');

        $this->get('/portfolio/ancr-coffee')
            ->assertOk()
            ->assertSee('ANCR Coffee');

        $this->get('/portfolio/program-masjid')
            ->assertOk()
            ->assertSee('Program Masjid');

        $this->get('/portfolio/hermes-ai-agent')
            ->assertOk()
            ->assertSee('Hermes AI Agent');

        $this->get('/portfolio/cek-keaslian-produk')
            ->assertOk()
            ->assertSee('Cek Keaslian Produk');

        $this->get('/portfolio/tugas-routing-cisco')
            ->assertOk()
            ->assertSee('Routing Static');

        $this->get('/portfolio/perbaikan-infrastruktur-kost')
            ->assertOk()
            ->assertSee('Perbaikan Infrastruktur CCTV');

        $this->get('/portfolio/jaringan-kost-surabaya-load-balancing')
            ->assertOk()
            ->assertSee('Load Balancing');

        $this->get('/portfolio/instalasi-starlink-perusahaan')
            ->assertOk()
            ->assertSee('Starlink');

        $this->get('/portfolio/tidak-ada')
            ->assertNotFound();
    }
}
