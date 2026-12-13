<?php

namespace App\Http\Controllers;

use App\Services\GreetingStudioService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Illuminate\View\View;

class StudioHaloController extends Controller
{
    public function __construct(
        private readonly GreetingStudioService $studio
    ) {}

    /**
     * Halaman utama: Poster Tipografi Multibahasa Studio Halo.
     */
    public function poster(Request $request): View
    {
        $activeLanguage = $this->studio->resolveLanguage($request->query('lang', 'id'));

        return view('studio.poster', [
            'activeLanguage' => $activeLanguage,
            'languages' => $this->studio->languages(),
            'themes' => $this->studio->themes(),
            'laravelVersion' => app()->version(),
            'targetVersion' => GreetingStudioService::LARAVEL_TARGET,
        ]);
    }

    /**
     * Halaman Kartu Sapaan Personal (/sapa/{nama?} & /hello/{nama?}).
     */
    public function card(Request $request, ?string $nama = null): View
    {
        $recipient = $this->studio->sanitizeName($nama ?? (string) $request->query('nama', 'Dunia'));
        $activeLanguage = $this->studio->resolveLanguage($request->query('lang', 'id'));
        $themeKey = strtolower(trim((string) $request->query('theme', 'terracotta')));
        $themes = $this->studio->themes();

        if (! array_key_exists($themeKey, $themes)) {
            $themeKey = 'terracotta';
        }

        $customMessage = trim((string) $request->query('pesan', ''));
        $customMessage = $customMessage !== '' ? mb_substr($customMessage, 0, 160) : $activeLanguage['tagline'];

        return view('studio.card', [
            'recipient' => $recipient,
            'headline' => $this->studio->formatGreeting($recipient, $activeLanguage['code']),
            'customMessage' => $customMessage,
            'activeLanguage' => $activeLanguage,
            'languages' => $this->studio->languages(),
            'themeKey' => $themeKey,
            'theme' => $themes[$themeKey],
            'themes' => $themes,
            'laravelVersion' => app()->version(),
        ]);
    }

    /**
     * Respons Plain Text (/hello.txt & /sapa/{nama}/text).
     */
    public function plainText(Request $request, ?string $nama = null): Response
    {
        $recipient = $this->studio->sanitizeName($nama ?? (string) $request->query('nama', 'Dunia'));
        $lang = (string) $request->query('lang', 'id');

        return response($this->studio->formatPlainText($recipient, $lang), 200)
            ->header('Content-Type', 'text/plain; charset=UTF-8')
            ->header('X-Studio-Halo-Version', GreetingStudioService::LARAVEL_TARGET);
    }

    /**
     * JSON API utama (/api/hello & /api/hello/{nama}).
     */
    public function apiHello(Request $request, ?string $nama = null): JsonResponse
    {
        $recipient = $this->studio->sanitizeName($nama ?? (string) $request->query('nama', 'Dunia'));
        $lang = (string) $request->query('lang', 'id');
        $note = $request->query('pesan');

        return response()->json(
            $this->studio->buildApiPayload($recipient, $lang, is_string($note) ? $note : null),
            200,
            ['X-Studio-Halo-Version' => GreetingStudioService::LARAVEL_TARGET],
            JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES | JSON_PRETTY_PRINT
        );
    }

    /**
     * JSON API daftar bahasa yang didukung (/api/languages).
     */
    public function apiLanguages(): JsonResponse
    {
        $languages = array_values($this->studio->languages());

        return response()->json([
            'studio' => GreetingStudioService::STUDIO_NAME,
            'total' => count($languages),
            'languages' => $languages,
        ], 200, [], JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES | JSON_PRETTY_PRINT);
    }
}
