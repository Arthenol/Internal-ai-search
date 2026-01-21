<?php

namespace App\Http\Controllers;

use App\Models\Document;
use App\Services\EmbeddingService;
use Illuminate\Http\Request;
use Illuminate\Http\JsonResponse;
use Illuminate\Support\Facades\Log;

class DocumentController extends Controller
{
    public function __construct(private EmbeddingService $embeddingService)
    {
    }

    public function store(Request $request): JsonResponse
    {
        $validated = $request->validate([
            'title' => 'nullable|string|max:255',
            'content' => 'required|string',
        ]);

        Log::info('Document upload started', [
            'title' => $validated['title'] ?? 'Untitled',
            'content_length' => strlen($validated['content']),
        ]);

        try {
            $embedding = null;
            $embeddingWarning = null;
            
            // Try to get embedding if API key is set
            if (env('OPENAI_API_KEY')) {
                try {
                    $embedding = $this->embeddingService->generateEmbedding($validated['content']);
                    Log::info('Embedding generated successfully');
                } catch (\Exception $e) {
                    $embeddingWarning = $e->getMessage();
                    Log::warning('Embedding failed', ['error' => $e->getMessage()]);
                }
            } else {
                Log::info('OpenAI API key not configured, skipping embedding generation');
            }

            $document = Document::create([
                'title' => $validated['title'] ?? 'Untitled Document',
                'content' => $validated['content'],
                'embedding' => $embedding,
            ]);

            Log::info('Document stored successfully', [
                'document_id' => $document->id,
                'has_embedding' => $embedding !== null,
            ]);

            $message = !$embedding ? 'Document saved (keyword search only)' : 'Document uploaded';

            return response()->json([
                'success' => true,
                'data' => $document,
                'message' => $message,
            ], 201);
        } catch (\Exception $e) {
            Log::error('Document upload failed', [
                'error' => $e->getMessage(),
                'trace' => $e->getTraceAsString(),
            ]);
            
            return response()->json([
                'success' => false,
                'error' => $e->getMessage(),
            ], 500);
        }
    }

    public function search(Request $request): JsonResponse
    {
        $query = $request->query('q');

        if (!$query) {
            return response()->json([
                'success' => false,
                'error' => 'Query parameter "q" is required',
            ], 400);
        }

        Log::info('Search request received', ['query' => $query]);

        try {
            $documents = Document::all();
            Log::debug('Retrieved documents for search', ['count' => $documents->count()]);

            // Try semantic search if embeddings exist
            $documentsWithEmbeddings = $documents->filter(fn($doc) => $doc->embedding !== null);

            if ($documentsWithEmbeddings->count() > 0) {
                try {
                    // Get query embedding
                    $queryEmbedding = $this->embeddingService->generateEmbedding($query);

                    // Calculate similarities
                    $results = $documentsWithEmbeddings->map(function ($doc) use ($queryEmbedding) {
                        return [
                            'id' => $doc->id,
                            'title' => $doc->title,
                            'content' => substr($doc->content, 0, 200) . '...',
                            'similarity' => $this->embeddingService->cosineSimilarity(
                                $queryEmbedding,
                                $doc->embedding
                            ),
                        ];
                    })
                    ->sortByDesc('similarity')
                    ->filter(fn($result) => $result['similarity'] > 0.3)  // filter low scores
                    ->values()
                    ->take(10);
                    
                    Log::info('Semantic search completed');
                } catch (\Exception $e) {
                    Log::warning('Semantic search failed, using keyword fallback', ['error' => $e->getMessage()]);
                    $results = $this->keywordSearch($documents, $query);
                }
            } else {
                // No embeddings available - fall back to keyword search
                $results = $this->keywordSearch($documents, $query);
            }

            Log::info('Search completed successfully', [
                'query' => $query,
                'results_count' => $results->count(),
            ]);

            return response()->json([
                'success' => true,
                'query' => $query,
                'results' => $results,
                'count' => $results->count(),
            ]);
        } catch (\Exception $e) {
            Log::error('Search failed', [
                'query' => $query,
                'error' => $e->getMessage(),
                'trace' => $e->getTraceAsString(),
            ]);
            
            return response()->json([
                'success' => false,
                'error' => $e->getMessage(),
            ], 500);
        }
    }

    /**
     * Simple keyword-based search fallback
     */
    private function keywordSearch($documents, string $query)
    {
        $lowerQuery = strtolower($query);
        $queryTerms = explode(' ', $lowerQuery);

        return $documents->map(function ($doc) use ($queryTerms, $lowerQuery) {
            $content = strtolower($doc->content);
            $title = strtolower($doc->title);

            // Count term matches
            $matches = 0;
            foreach ($queryTerms as $term) {
                $matches += substr_count($content, $term);
                $matches += substr_count($title, $term) * 2; // titles are more relevant
            }

            // Simple relevance score (0-1 range)
            $relevance = min(1.0, $matches / (count($queryTerms) * 2));

            return [
                'id' => $doc->id,
                'title' => $doc->title,
                'content' => substr($doc->content, 0, 200) . '...',
                'similarity' => $relevance,
            ];
        })
        ->filter(fn($result) => $result['similarity'] > 0)
        ->sortByDesc('similarity')
        ->values()
        ->take(10);
    }
}
