<?php

namespace App\Services;

class GreetingStudioService
{
    public const STUDIO_NAME = 'Studio Halo';
    public const COURSE_LABEL = 'PBKK — Week 13';
    public const LARAVEL_TARGET = '13.45.0';

    /**
     * Katalog sapaan multibahasa Studio Halo.
     *
     * @return array<string, array<string, string>>
     */
    public function languages(): array
    {
        return [
            'id' => [
                'code' => 'id',
                'label' => 'Bahasa Indonesia',
                'native' => 'Indonesia',
                'greeting' => 'Halo',
                'world' => 'Halo, Dunia!',
                'pronunciation' => 'ha-lo du-ni-a',
                'tagline' => 'Sapaan hangat dari ruang tipografi Laravel.',
                'accent' => '#C84B31',
                'dir' => 'ltr',
            ],
            'en' => [
                'code' => 'en',
                'label' => 'English',
                'native' => 'English',
                'greeting' => 'Hello',
                'world' => 'Hello, World!',
                'pronunciation' => 'he-loh wurld',
                'tagline' => 'Crafted cleanly with Laravel 13.45.0.',
                'accent' => '#1D4ED8',
                'dir' => 'ltr',
            ],
            'jv' => [
                'code' => 'jv',
                'label' => 'Basa Jawa',
                'native' => 'Jawa',
                'greeting' => 'Sugeng rawuh',
                'world' => 'Halo, Donya!',
                'pronunciation' => 'su-geng ra-wuh',
                'tagline' => 'Pambagya raharja saking Studio Halo.',
                'accent' => '#B45309',
                'dir' => 'ltr',
            ],
            'ja' => [
                'code' => 'ja',
                'label' => 'Bahasa Jepang',
                'native' => '日本語',
                'greeting' => 'こんにちは',
                'world' => 'こんにちは、世界！',
                'pronunciation' => 'kon-ni-chi-wa se-kai',
                'tagline' => 'Tipografi ringkas dengan ritme ruang kosong.',
                'accent' => '#BE123C',
                'dir' => 'ltr',
            ],
            'ko' => [
                'code' => 'ko',
                'label' => 'Bahasa Korea',
                'native' => '한국어',
                'greeting' => '안녕하세요',
                'world' => '안녕하세요, 세계!',
                'pronunciation' => 'an-nyeong-ha-se-yo',
                'tagline' => 'Sapaan modern dalam harmoni garis bersih.',
                'accent' => '#4338CA',
                'dir' => 'ltr',
            ],
            'fr' => [
                'code' => 'fr',
                'label' => 'Bahasa Prancis',
                'native' => 'Français',
                'greeting' => 'Bonjour',
                'world' => 'Bonjour, le Monde !',
                'pronunciation' => 'bon-zhoor luh mond',
                'tagline' => 'Édition typographique minimaliste.',
                'accent' => '#0F766E',
                'dir' => 'ltr',
            ],
            'es' => [
                'code' => 'es',
                'label' => 'Bahasa Spanyol',
                'native' => 'Español',
                'greeting' => '¡Hola',
                'world' => '¡Hola, Mundo!',
                'pronunciation' => 'oh-la moon-do',
                'tagline' => 'Energía tipográfica para la web moderna.',
                'accent' => '#C2410C',
                'dir' => 'ltr',
            ],
            'ar' => [
                'code' => 'ar',
                'label' => 'Bahasa Arab',
                'native' => 'العربية',
                'greeting' => 'مرحباً',
                'world' => 'مرحباً بالعالم!',
                'pronunciation' => 'mar-ha-ban bil-a-lam',
                'tagline' => 'Salam universal dalam tata letak dua arah.',
                'accent' => '#047857',
                'dir' => 'rtl',
            ],
        ];
    }

    /**
     * Palet tema untuk kartu sapaan personal.
     *
     * @return array<string, array<string, string>>
     */
    public function themes(): array
    {
        return [
            'terracotta' => [
                'name' => 'Terracotta',
                'bg' => '#FAF3EC',
                'ink' => '#261C15',
                'accent' => '#C84B31',
                'badge' => '#F3DFD0',
            ],
            'cobalt' => [
                'name' => 'Cobalt Studio',
                'bg' => '#EEF4FF',
                'ink' => '#102042',
                'accent' => '#1D4ED8',
                'badge' => '#DBEAFE',
            ],
            'emerald' => [
                'name' => 'Emerald Print',
                'bg' => '#ECFDF5',
                'ink' => '#0E2A22',
                'accent' => '#047857',
                'badge' => '#D1FAE5',
            ],
            'ink' => [
                'name' => 'Noir Ink',
                'bg' => '#12151C',
                'ink' => '#F5F2EB',
                'accent' => '#F59E0B',
                'badge' => '#222836',
            ],
        ];
    }

    /**
     * @return array<string, string>
     */
    public function resolveLanguage(?string $code): array
    {
        $languages = $this->languages();
        $normalized = strtolower(trim((string) $code));

        return $languages[$normalized] ?? $languages['id'];
    }

    /**
     * @return array<string, string>
     */
    public function resolveTheme(?string $theme): array
    {
        $themes = $this->themes();
        $normalized = strtolower(trim((string) $theme));

        return $themes[$normalized] ?? $themes['terracotta'];
    }

    public function sanitizeName(?string $name): string
    {
        $cleaned = trim((string) preg_replace('/\s+/', ' ', (string) $name));
        $cleaned = mb_substr($cleaned, 0, 60);

        return $cleaned !== '' ? $cleaned : 'Dunia';
    }

    public function formatGreeting(string $name, ?string $langCode = null): string
    {
        $lang = $this->resolveLanguage($langCode);
        $cleanName = $this->sanitizeName($name);

        if ($lang['code'] === 'es') {
            return sprintf('¡Hola, %s!', $cleanName);
        }

        if ($lang['code'] === 'ja') {
            return sprintf('%s、%sさん！', $lang['greeting'], $cleanName);
        }

        if ($lang['code'] === 'ar') {
            return sprintf('%s يا %s!', $lang['greeting'], $cleanName);
        }

        return sprintf('%s, %s!', $lang['greeting'], $cleanName);
    }

    public function formatPlainText(string $name, ?string $langCode = null): string
    {
        $lang = $this->resolveLanguage($langCode);
        $cleanName = $this->sanitizeName($name);
        $headline = $this->formatGreeting($cleanName, $lang['code']);

        return implode("
", [
            self::STUDIO_NAME.' — '.self::COURSE_LABEL,
            str_repeat('=', 44),
            $headline,
            sprintf('Bahasa    : %s (%s)', $lang['label'], $lang['code']),
            sprintf('Pelafalan : %s', $lang['pronunciation']),
            sprintf('Framework : Laravel %s', app()->version()),
            sprintf('Waktu     : %s', now()->toIso8601String()),
        ])."
";
    }

    /**
     * @return array<string, mixed>
     */
    public function buildApiPayload(string $name, ?string $langCode = null, ?string $customMessage = null): array
    {
        $lang = $this->resolveLanguage($langCode);
        $cleanName = $this->sanitizeName($name);
        $note = trim((string) $customMessage);

        return [
            'studio' => self::STUDIO_NAME,
            'course' => self::COURSE_LABEL,
            'message' => $this->formatGreeting($cleanName, $lang['code']),
            'recipient' => $cleanName,
            'note' => $note !== '' ? mb_substr($note, 0, 160) : $lang['tagline'],
            'language' => [
                'code' => $lang['code'],
                'label' => $lang['label'],
                'native' => $lang['native'],
                'pronunciation' => $lang['pronunciation'],
                'direction' => $lang['dir'],
            ],
            'meta' => [
                'laravel_version' => app()->version(),
                'target_version' => self::LARAVEL_TARGET,
                'php_version' => PHP_VERSION,
                'timestamp' => now()->toIso8601String(),
            ],
            'links' => [
                'poster' => url('/?lang='.$lang['code']),
                'card' => url('/sapa/'.rawurlencode($cleanName).'?lang='.$lang['code']),
                'plain_text' => url('/sapa/'.rawurlencode($cleanName).'/text?lang='.$lang['code']),
            ],
        ];
    }
}
