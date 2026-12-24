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
}
