<?php

namespace App\Http\Controllers;

use App\Models\ApiKey;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class ApiKeyController extends Controller
{
    public function index(): View
    {
        $apiKeys = ApiKey::orderByDesc('created_at')->paginate(10);
        $stats = [
            'total' => ApiKey::count(),
            'active' => ApiKey::where('is_active', true)->count(),
            'inactive' => ApiKey::where('is_active', false)->count(),
        ];

        return view('api.index', compact('apiKeys', 'stats'));
    }

    public function create(): View
    {
        return view('api.create');
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'api_key' => ['nullable', 'string', 'max:255', 'unique:api_keys,api_key'],
            'expires_at' => ['nullable', 'date'],
        ]);

        ApiKey::create([
            'name' => $validated['name'],
            'api_key' => $validated['api_key'] ?? null,
            'is_active' => $request->boolean('is_active'),
            'expires_at' => $validated['expires_at'] ?? null,
        ]);

        return redirect()->route('api.index')->with('status', 'API Key berhasil dibuat.');
    }

    public function destroy(ApiKey $api): RedirectResponse
    {
        $api->delete();

        return redirect()->route('api.index')->with('status', 'API Key berhasil dihapus.');
    }
}
