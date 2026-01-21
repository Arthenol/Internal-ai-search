<?php

namespace App\Services;

use Illuminate\Support\Facades\Http;

class EmbeddingService
{
    private string $apiKey;
    private string $model;
    private string $apiUrl = 'https://api.openai.com/v1/embeddings';

    public function __construct()
    {
        $this->apiKey = config('services.openai.api_key');
        $this->model = config('services.openai.model', 'text-embedding-ada-002');
    }

    // Get embedding vector from OpenAI API
    public function generateEmbedding(string $text): array
    {
        try {
            $response = Http::withToken($this->apiKey)
                ->timeout(30)  // sometimes slow
                ->post($this->apiUrl, [
                    'model' => $this->model,
                    'input' => $text,
                ]);

            if (!$response->successful()) {
                $statusCode = $response->status();
                $errorBody = $response->body();
                
                if ($statusCode === 429) {
                    throw new \Exception('OpenAI rate limit hit');
                }
                
                throw new \Exception("Embedding API failed (HTTP {$statusCode}): {$errorBody}");
            }

            $data = $response->json();
            return $data['data'][0]['embedding'] ?? [];
        } catch (\Exception $e) {
            // Re-throw to be caught by controller
            throw $e;
        }
    }

    // Cosine similarity between two vectors
    public function cosineSimilarity(array $vectorA, array $vectorB): float
    {
        if (count($vectorA) !== count($vectorB)) {
            return 0.0;  // shouldn't happen but just in case
        }

        $dotProduct = 0;
        $magnitudeA = 0;
        $magnitudeB = 0;

        for ($i = 0; $i < count($vectorA); $i++) {
            $dotProduct += $vectorA[$i] * $vectorB[$i];
            $magnitudeA += $vectorA[$i] ** 2;
            $magnitudeB += $vectorB[$i] ** 2;
        }

        $magnitudeA = sqrt($magnitudeA);
        $magnitudeB = sqrt($magnitudeB);

        if ($magnitudeA === 0 || $magnitudeB === 0) {
            return 0.0;  // avoid division by zero
        }

        return $dotProduct / ($magnitudeA * $magnitudeB);
    }
}
