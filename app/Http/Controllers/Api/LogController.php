<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\File;

class LogController extends Controller
{
    private string $apiLogPath = 'logs/api.log';

    /**
     * GET /api/logs
     * Mengambil tail log API (terpisah dari laravel.log) dengan batas baris.
     */
    public function index(Request $request): JsonResponse
    {
        $limit = (int) $request->query('limit', 200);
        $limit = max(1, min($limit, 500));

        $logPath = storage_path($this->apiLogPath);

        if (!File::exists($logPath)) {
            return response()->json([
                'status' => 'ok',
                'message' => 'Log file tidak ditemukan.',
                'data' => [],
            ]);
        }

        $lines = File::lines($logPath)->toArray();
        $data = array_slice($lines, -$limit);

        return response()->json([
            'status' => 'ok',
            'data' => $data,
            'meta' => [
                'limit' => $limit,
                'total_lines' => count($lines),
            ],
        ]);
    }
}
