<?php

namespace App\Services;

use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Http;

class AiMatchingService
{
    private string $baseUrl;

    public function __construct()
    {
        $this->baseUrl = rtrim(config('services.ai_matcher.url', env('AI_MATCHER_URL', 'http://localhost:8001')), '/');
    }

    /**
     * Returns integer percent (0-100) or null on failure.
     * Reads file by absolute path and original filename.
     */
    public function analyzeFromPath(?string $absolutePath, ?string $originalFilename, string $vacancyText): ?int
    {
        if (!$absolutePath || !is_file($absolutePath) || !is_readable($absolutePath)) {
            return null;
        }

        $filename = $originalFilename ?: basename($absolutePath);

        try {
            $response = Http::timeout(60)
                ->attach('resume', fopen($absolutePath, 'r'), $filename)
                ->post($this->baseUrl . '/analyze', [
                    'prompt_vacancy' => $vacancyText,
                ]);

            if (!$response->successful()) {
                return null;
            }

            $text = trim((string) $response->body());
            if ($text === '') {
                return null;
            }

            // Keep only leading integer part
            if (preg_match('/^(\d{1,3})/', $text, $m)) {
                $val = (int) $m[1];
                if ($val < 0) $val = 0;
                if ($val > 100) $val = 100;
                return $val;
            }

            return null;
        } catch (\Throwable $e) {
            return null;
        }
    }
}


