<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Knowledge;
use App\Models\KnowledgeSuggestion;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\File;
use Illuminate\Validation\Rule;

class KnowledgeController extends Controller
{
    private string $apiLogPath = 'logs/api.log';

    /**
     * GET /api/knowledge
     * Mengambil list knowledge (hanya yang published).
     */
    public function index(Request $request): JsonResponse
    {
        $start = microtime(true);

        $perPage = (int) $request->query('per_page', 20);
        $perPage = max(1, min($perPage, 100));

        $knowledge = Knowledge::where('is_published', true)
            ->orderByDesc('updated_at')
            ->paginate($perPage);

        $response = response()->json([
            'status' => 'ok',
            'data' => $knowledge->items(),
            'meta' => [
                'current_page' => $knowledge->currentPage(),
                'last_page' => $knowledge->lastPage(),
                'per_page' => $knowledge->perPage(),
                'total' => $knowledge->total(),
            ],
        ]);

        $this->writeLog($request, 'GET', '/api/knowledge', 200, [
            'per_page' => $perPage,
        ], $start);

        return $response;
    }

    /**
     * POST /api/knowledge-suggestions
     * Menyimpan knowledge suggestion (draft / pengajuan) ke tabel knowledge_suggestions.
     */
    public function storeSuggestion(Request $request): JsonResponse
    {
        $start = microtime(true);

        $sources = ['Manual', 'AI Generated', 'Import'];

        $validated = $request->validate([
            'title' => ['required', 'string', 'max:255'],
            'knowledge' => ['required', 'string'],
            'source' => ['required', 'string', Rule::in($sources)],
        ]);

        $validated = [
            'title' => html_entity_decode($validated['title'], ENT_QUOTES | ENT_HTML5),
            'knowledge' => html_entity_decode($validated['knowledge'], ENT_QUOTES | ENT_HTML5),
            'source' => html_entity_decode($validated['source'], ENT_QUOTES | ENT_HTML5),
        ];

        $suggestion = KnowledgeSuggestion::create($validated);

        $response = response()->json([
            'status' => 'ok',
            'message' => 'Knowledge suggestion berhasil disimpan.',
            'data' => $suggestion,
        ], 201);

        $this->writeLog($request, 'POST', '/api/knowledge-suggestions', 201, [
            'title' => $validated['title'],
            'source' => $validated['source'],
        ], $start);

        return $response;
    }

    private function writeLog(Request $request, string $method, string $endpoint, int $statusCode = 200, array $extra = [], ?float $startTime = null): void
    {
        $logPath = storage_path($this->apiLogPath);
        $durationMs = $startTime ? round((microtime(true) - $startTime) * 1000, 2) : null;
        $payload = array_merge([
            'method' => $method,
            'endpoint' => $endpoint,
            'status' => $statusCode,
            'time_ms' => $durationMs,
            'ip' => $request->ip(),
        ], $extra);

        $line = sprintf(
            '[%s] local.INFO: API %s%s',
            now()->format('Y-m-d H:i:s'),
            json_encode($payload, JSON_UNESCAPED_SLASHES),
            PHP_EOL
        );

        File::append($logPath, $line);
    }
}
