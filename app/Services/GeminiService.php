<?php

namespace App\Services;

use Illuminate\Support\Collection;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;

class GeminiService
{
    /**
     * Constructor for GeminiService.
     */
    public function __construct(
        private ?string $apiKey = null,
        private string $model = 'gemini-1.5-flash',
        private string $baseUrl = 'https://generativelanguage.googleapis.com/v1beta'
    ) {
        $this->apiKey = $this->apiKey ?? config('services.gemini.api_key');
        $this->model = config('services.gemini.model', $this->model);
    }

    /**
     * Search movies based on query using semantic understanding of Gemini.
     *
     * @param Collection $movies List of movies with id, title, and overview
     * @param string $query User's search query
     * @return array<int> List of matched movie IDs
     */
    public function searchMovies(Collection $movies, string $query): array
    {
        if (empty($this->apiKey)) {
            Log::warning('Gemini API key is not configured.');
            return [];
        }

        // Map movies to a simple array format to save tokens
        $moviesData = $movies->map(function ($movie) {
            return [
                'id' => $movie->id,
                'title' => $movie->title,
                'overview' => $movie->overview,
            ];
        })->toArray();

        $prompt = <<<PROMPT
Anda adalah asisten pencarian film pintar untuk Cinemora.
Tugas Anda adalah menganalisis daftar film kami dan menentukan film mana yang paling relevan dengan kueri pencarian pengguna.

Kueri pencarian pengguna: "{$query}"

Daftar film kami (dalam format JSON):
{JSON_MOVIES}

Petunjuk:
1. Analisis kesesuaian makna, sinonim, tema, genre, dan suasana (mood) antara kueri pencarian dengan judul dan sinopsis (overview) film.
2. Urutkan film dari yang paling relevan ke yang kurang relevan.
3. Kembalikan respons dalam format JSON bersih dengan objek tunggal yang memiliki properti "matched_ids" berupa array dari integer ID film yang cocok.
4. Jangan sertakan teks penjelasan lain, penjelasan ramah, markdown, atau pembungkus kode (seperti ```json). Kembalikan JSON murni.

Contoh format respons:
{
  "matched_ids": [4, 12, 1]
}
PROMPT;

        $prompt = str_replace('{JSON_MOVIES}', json_encode($moviesData), $prompt);

        try {
            $response = Http::withoutVerifying()
                ->post("{$this->baseUrl}/models/{$this->model}:generateContent?key={$this->apiKey}", [
                    'contents' => [
                        [
                            'parts' => [
                                ['text' => $prompt]
                            ]
                        ]
                    ],
                    'generationConfig' => [
                        // Gemini kadang tetap mengirim teks, tapi ini membantu.
                        'responseMimeType' => 'application/json',
                        'temperature' => 0,
                    ]
                ]);

            if (!$response->successful()) {
                Log::error('Gemini API request failed: ' . $response->body());
                return [];
            }

            $result = $response->json();

            // Ambil text output secara lebih robust (karena struktur response bisa berubah)
            $text = '';
            if (is_array($result)) {
                $candidates = $result['candidates'] ?? [];
                $candidate0 = is_array($candidates) ? ($candidates[0] ?? null) : null;
                $content = $candidate0['content'] ?? null;
                $parts = $content['parts'] ?? [];

                if (is_array($parts)) {
                    // Gabungkan seluruh parts yang bertipe text
                    $texts = [];
                    foreach ($parts as $p) {
                        if (is_array($p) && isset($p['text']) && is_string($p['text']) && trim($p['text']) !== '') {
                            $texts[] = $p['text'];
                        }
                    }
                    $text = trim(implode("\n", $texts));
                }

                // Fallback: coba lokasi umum lain
                if ($text === '') {
                    $text = $result['text'] ?? $result['response'] ?? '';
                    $text = is_string($text) ? trim($text) : '';
                }
            }

            if ($text === '') {
                Log::warning('Gemini returned empty text. Raw response: ' . json_encode($result));
                return [];
            }

            // Bersihkan markdown code fences jika ada
            $text = preg_replace('/^```(?:json)?\s*/i', '', $text);
            $text = preg_replace('/\s*```$/', '', $text);
            $text = trim($text);

            // Ekstrak JSON object dari teks (lebih tahan terhadap output yang ada teks tambahan)
            if (!str_starts_with($text, '{')) {
                if (preg_match('/\{[\s\S]*\}/', $text, $m)) {
                    $text = $m[0];
                }
            }

            // Log untuk debugging agar kita tahu Gemini ngirim apa
            Log::info('Gemini AI search parsed response text: ' . $text);

            $data = json_decode($text, true);

            if (is_array($data)) {
                $matched = $data['matched_ids'] ?? ($data['matchedIds'] ?? null);

                // Normalisasi variasi format dari Gemini
                if (is_string($matched)) {
                    // Kadang berupa string angka/array
                    $decodedMatched = json_decode($matched, true);
                    if (is_array($decodedMatched)) {
                        $matched = $decodedMatched;
                    } else {
                        $matched = [$matched];
                    }
                }

                if (is_int($matched)) {
                    $matched = [$matched];
                }

                if (is_array($matched)) {
                    // Pastikan integer
                    return array_values(array_filter(
                        array_map(fn($v) => is_numeric($v) ? (int)$v : null, $matched),
                        fn($v) => $v !== null
                    ));
                }
            }

            Log::warning('Gemini response format is invalid. Parsed text: ' . $text);
            return [];
        } catch (\Throwable $e) {
            Log::error('Error calling Gemini API: ' . $e->getMessage());
            return [];
        }
    }
}

