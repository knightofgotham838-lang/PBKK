<?php

namespace Tests\Feature;

use Tests\TestCase;

class StudioHaloTest extends TestCase
{
    public function test_poster_page_renders_multilingual_typography(): void
    {
        $response = $this->get('/?lang=id');

        $response->assertOk();
        $response->assertSee('STUDIO HALO');
        $response->assertSee('Halo, Dunia!');
    }

    public function test_personal_greeting_card_renders_with_name_and_theme(): void
    {
        $response = $this->get('/sapa/Nadia?lang=en&theme=cobalt');

        $response->assertOk();
        $response->assertSee('Hello, Nadia!');
        $response->assertSee('COBALT STUDIO');
    }

    public function test_plain_text_endpoint_returns_text_plain(): void
    {
        $response = $this->get('/hello.txt?lang=id&nama=PBKK');

        $response->assertOk();
        $response->assertHeader('Content-Type', 'text/plain; charset=UTF-8');
        $this->assertStringContainsString('Halo, PBKK!', $response->getContent());
    }

    public function test_json_api_returns_structured_payload(): void
    {
        $response = $this->getJson('/api/hello/Nadia?lang=id');

        $response->assertOk()
            ->assertJsonPath('studio', 'Studio Halo')
            ->assertJsonPath('message', 'Halo, Nadia!')
            ->assertJsonPath('recipient', 'Nadia')
            ->assertJsonPath('language.code', 'id')
            ->assertJsonPath('meta.target_version', '13.45.0');
    }

    public function test_languages_api_lists_all_supported_languages(): void
    {
        $response = $this->getJson('/api/languages');

        $response->assertOk()
            ->assertJsonPath('studio', 'Studio Halo')
            ->assertJsonPath('total', 8);
    }
}
