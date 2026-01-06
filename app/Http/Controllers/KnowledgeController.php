<?php

namespace App\Http\Controllers;

use App\Models\Knowledge;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class KnowledgeController extends Controller
{
    private array $sources = ['Manual', 'AI Generated', 'Import'];

    public function index(): View
    {
        $knowledgeItems = Knowledge::orderByDesc('created_at')->paginate(10);

        $stats = [
            'total' => Knowledge::count(),
            'published' => Knowledge::where('is_published', true)->count(),
            'draft' => Knowledge::where('is_published', false)->count(),
        ];

        return view('knowledge.index', [
            'knowledgeItems' => $knowledgeItems,
            'stats' => $stats,
        ]);
    }

    public function create(): View
    {
        return view('knowledge.create', [
            'sources' => $this->sources,
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'title' => ['required', 'string', 'max:255'],
            'knowledge' => ['required', 'string'],
            'source' => ['required', 'string', Rule::in($this->sources)],
            'is_published' => ['nullable', 'boolean'],
        ]);

        Knowledge::create([
            'title' => $validated['title'],
            'knowledge' => $validated['knowledge'],
            'source' => $validated['source'],
            'is_published' => $request->boolean('is_published'),
        ]);

        return redirect()->route('knowledge.index')->with('status', 'Knowledge berhasil dibuat.');
    }

    public function edit(Knowledge $knowledge): View
    {
        return view('knowledge.edit', [
            'knowledge' => $knowledge,
            'sources' => $this->sources,
        ]);
    }

    public function update(Request $request, Knowledge $knowledge): RedirectResponse
    {
        $validated = $request->validate([
            'title' => ['required', 'string', 'max:255'],
            'knowledge' => ['required', 'string'],
            'source' => ['required', 'string', Rule::in($this->sources)],
            'is_published' => ['nullable', 'boolean'],
        ]);

        $knowledge->update([
            'title' => $validated['title'],
            'knowledge' => $validated['knowledge'],
            'source' => $validated['source'],
            'is_published' => $request->boolean('is_published'),
        ]);

        return redirect()->route('knowledge.edit', $knowledge)->with('status', 'Knowledge berhasil diperbarui.');
    }

    public function destroy(Knowledge $knowledge): RedirectResponse
    {
        $knowledge->delete();

        return redirect()->route('knowledge.index')->with('status', 'Knowledge berhasil dihapus.');
    }
}
