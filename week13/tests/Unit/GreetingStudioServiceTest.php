<?php

namespace Tests\Unit;

use App\Services\GreetingStudioService;
use PHPUnit\Framework\TestCase;

class GreetingStudioServiceTest extends TestCase
{
    public function test_formats_multilingual_greetings_correctly(): void
    {
        $service = new GreetingStudioService;

        $this->assertSame('Halo, Nadia!', $service->formatGreeting('Nadia', 'id'));
        $this->assertSame('Hello, Nadia!', $service->formatGreeting('Nadia', 'en'));
        $this->assertSame('¡Hola, Nadia!', $service->formatGreeting('Nadia', 'es'));
        $this->assertSame('こんにちは、Nadiaさん！', $service->formatGreeting('Nadia', 'ja'));
    }

    public function test_falls_back_to_default_name_and_language(): void
    {
        $service = new GreetingStudioService;

        $this->assertSame('Dunia', $service->sanitizeName('   '));
        $this->assertSame('id', $service->resolveLanguage('unknown')['code']);
    }
}
