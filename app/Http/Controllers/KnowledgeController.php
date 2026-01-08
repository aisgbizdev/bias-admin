<?php

namespace App\Http\Controllers;

use App\Models\Knowledge;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class KnowledgeController extends Controller
{
    private array $sources = ['Manual', 'AI Generated', 'Import'];

    public function index(Request $request): View
    {
        $status = $request->query('status');

        $query = Knowledge::query();
        if ($status === 'draft') {
            $query->where('is_published', false);
        } elseif ($status === 'published') {
            $query->where('is_published', true);
        }

        $knowledgeItems = $query->orderByDesc('created_at')->paginate(10)->withQueryString();

        $stats = [
            'total' => Knowledge::count(),
            'published' => Knowledge::where('is_published', true)->count(),
            'draft' => Knowledge::where('is_published', false)->count(),
        ];

        return view('knowledge.index', [
            'knowledgeItems' => $knowledgeItems,
            'stats' => $stats,
            'status' => $status,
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
            'title' => html_entity_decode($validated['title'], ENT_QUOTES | ENT_HTML5),
            'knowledge' => html_entity_decode($validated['knowledge'], ENT_QUOTES | ENT_HTML5),
            'source' => html_entity_decode($validated['source'], ENT_QUOTES | ENT_HTML5),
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

    public function show(Knowledge $knowledge): View
    {
        return view('knowledge.show', [
            'knowledge' => $knowledge,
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
            'title' => html_entity_decode($validated['title'], ENT_QUOTES | ENT_HTML5),
            'knowledge' => html_entity_decode($validated['knowledge'], ENT_QUOTES | ENT_HTML5),
            'source' => html_entity_decode($validated['source'], ENT_QUOTES | ENT_HTML5),
            'is_published' => $request->boolean('is_published'),
        ]);

        return redirect()->route('knowledge.edit', $knowledge)->with('status', 'Knowledge berhasil diperbarui.');
    }

    public function toggleStatus(Knowledge $knowledge): RedirectResponse
    {
        $knowledge->is_published = !$knowledge->is_published;
        $knowledge->save();

        $message = $knowledge->is_published ? 'Knowledge dipublikasikan.' : 'Knowledge diset ke draft.';

        return redirect()->route('knowledge.index')->with('status', $message);
    }

    public function stats(): JsonResponse
    {
        return response()->json([
            'total' => Knowledge::count(),
            'published' => Knowledge::where('is_published', true)->count(),
            'draft' => Knowledge::where('is_published', false)->count(),
        ]);
    }

    public function destroy(Knowledge $knowledge): RedirectResponse
    {
        $knowledge->delete();

        return redirect()->route('knowledge.index')->with('status', 'Knowledge berhasil dihapus.');
    }
}
