<?php

namespace App\Http\Controllers;

use App\Models\Knowledge;
use App\Models\KnowledgeSuggestion;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class KnowledgeSuggestionController extends Controller
{
    private array $sources = ['Manual', 'AI Generated', 'Import'];

    public function index(): View
    {
        $suggestions = KnowledgeSuggestion::orderByDesc('created_at')->paginate(10);

        $stats = [
            'total' => KnowledgeSuggestion::count(),
        ];

        $sourceOptions = $this->sources;
        foreach ($suggestions as $suggestion) {
            if (!in_array($suggestion->source, $sourceOptions, true)) {
                $sourceOptions[] = $suggestion->source;
            }
        }

        return view('knowledge.suggestions.index', [
            'suggestions' => $suggestions,
            'stats' => $stats,
            'sources' => $sourceOptions,
        ]);
    }

    public function approve(Request $request, KnowledgeSuggestion $suggestion): RedirectResponse
    {
        $allowedSources = array_unique([...$this->sources, $suggestion->source]);

        $validated = $request->validate([
            'title' => ['required', 'string', 'max:255'],
            'knowledge' => ['required', 'string'],
            'source' => ['required', 'string', Rule::in($allowedSources)],
            'is_published' => ['nullable', 'boolean'],
        ]);

        Knowledge::create([
            'title' => html_entity_decode($validated['title'], ENT_QUOTES | ENT_HTML5),
            'knowledge' => html_entity_decode($validated['knowledge'], ENT_QUOTES | ENT_HTML5),
            'source' => html_entity_decode($validated['source'], ENT_QUOTES | ENT_HTML5),
            'is_published' => (bool) ($validated['is_published'] ?? false),
        ]);

        $suggestion->delete();

        $statusLabel = ($validated['is_published'] ?? false) ? 'dipublikasikan' : 'disimpan sebagai draft';

        return redirect()->route('knowledge.suggestions.index')->with('status', "Knowledge suggestion disetujui dan {$statusLabel}.");
    }

    public function destroy(KnowledgeSuggestion $suggestion): RedirectResponse
    {
        $suggestion->delete();

        return redirect()->route('knowledge.suggestions.index')->with('status', 'Knowledge suggestion dihapus.');
    }
}
