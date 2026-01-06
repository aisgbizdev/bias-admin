<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\File;
use Illuminate\View\View;

class LogController extends Controller
{
    private string $apiLogPath = 'logs/api.log';

    public function index(Request $request): View
    {
        $limit = (int) $request->query('limit', 20);
        $limit = max(1, min($limit, 500));

        $logPath = storage_path($this->apiLogPath);
        $lines = File::exists($logPath) ? File::lines($logPath)->toArray() : [];
        $data = array_slice($lines, -$limit);
        $logs = $data;

        return view('log.index', [
            'logs' => $logs,
            'limit' => $limit,
            'total' => count($lines),
        ]);
    }
}
