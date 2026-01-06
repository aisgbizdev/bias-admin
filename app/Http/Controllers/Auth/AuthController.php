<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Models\Knowledge;
use App\Models\KnowledgeSuggestion;
use App\Models\User;
use Carbon\Carbon;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Facades\Auth;
use Illuminate\View\View;

class AuthController extends Controller
{
    public function showLogin(): View
    {
        return view('auth.login');
    }

    public function login(Request $request): RedirectResponse
    {
        $credentials = $request->validate([
            'email' => ['required', 'email'],
            'password' => ['required'],
        ]);

        $remember = $request->boolean('remember');

        if (Auth::attempt($credentials, $remember)) {
            $request->session()->regenerate();

            return redirect()->intended(route('dashboard'));
        }

        return back()->withErrors([
            'email' => 'Kredensial tidak valid. Silakan coba lagi.',
        ])->onlyInput('email');
    }

    public function logout(Request $request): RedirectResponse
    {
        Auth::logout();

        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('login');
    }

    public function dashboard(Request $request): View
    {
        $logPath = storage_path('logs/api.log');
        $logLines = File::exists($logPath) ? File::lines($logPath)->toArray() : [];
        $recentLogs = array_reverse(array_slice($logLines, -5));

        $start = Carbon::now()->subDays(6)->startOfDay();
        $dates = collect(range(0, 6))->map(fn($i) => $start->copy()->addDays($i));

        $daily = Knowledge::selectRaw('DATE(created_at) as d, SUM(CASE WHEN is_published = 1 THEN 1 ELSE 0 END) as published, SUM(CASE WHEN is_published = 0 THEN 1 ELSE 0 END) as draft')
            ->where('created_at', '>=', $start)
            ->groupBy('d')
            ->orderBy('d')
            ->get()
            ->keyBy('d');

        $categories = [];
        $publishedSeries = [];
        $draftSeries = [];

        foreach ($dates as $date) {
            $key = $date->toDateString();
            $categories[] = $date->format('d M');
            $publishedSeries[] = (int) ($daily[$key]->published ?? 0);
            $draftSeries[] = (int) ($daily[$key]->draft ?? 0);
        }

        return view('dashboard', [
            'user' => $request->user(),
            'stats' => [
                'knowledge' => Knowledge::count(),
                'suggestions' => KnowledgeSuggestion::count(),
                'users' => User::count(),
                'published' => Knowledge::where('is_published', true)->count(),
                'draft' => Knowledge::where('is_published', false)->count(),
            ],
            'recentLogs' => $recentLogs,
            'knowledgeTrend' => [
                'categories' => $categories,
                'series' => [
                    ['name' => 'Published', 'data' => $publishedSeries],
                    ['name' => 'Draft', 'data' => $draftSeries],
                ],
            ],
        ]);
    }
}
