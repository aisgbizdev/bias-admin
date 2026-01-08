@extends('layouts.app')

@php
    use Illuminate\Support\Str;
@endphp

@section('title', 'Knowledge Suggestions')
@section('page_title', 'Knowledge Suggestions')

@section('content')
    <x-page-header title="Knowledge Suggestions" subtitle="Review & approve pengajuan menjadi knowledge">
    </x-page-header>

    @if (session('status'))
        <div class="mt-4 rounded-xl border border-emerald-500/40 bg-emerald-500/15 px-4 py-3 text-sm text-emerald-100">
            {{ session('status') }}
        </div>
    @endif

    <div class="mt-6 space-y-4">
        <div class="rounded-2xl border border-slate-800/60 bg-gray-950/80 p-4 sm:p-5 shadow-xl">
            <div class="grid gap-4 sm:grid-cols-2 lg:grid-cols-3">
                <div class="rounded-xl border border-slate-800/60 bg-gray-900/70 p-4">
                    <p class="text-xs uppercase tracking-wide text-slate-300/70">Total Suggestion</p>
                    <p class="mt-2 text-2xl font-semibold text-white">{{ $stats['total'] }}</p>
                </div>
            </div>
        </div>

        <div class="rounded-2xl border border-slate-800/60 bg-gray-950/80 p-4 sm:p-6 shadow-xl">
            <div class="space-y-3 sm:hidden">
                @forelse ($suggestions as $item)
                    <div class="rounded-xl border border-slate-800/60 bg-gray-900/70 p-4">
                        <div class="space-y-2">
                            <div>
                                <p class="text-sm font-semibold text-white">{{ $item->title }}</p>
                                <p class="text-xs text-slate-300/70 whitespace-pre-line">
                                    {{ Str::limit($item->knowledge, 120) }}
                                </p>
                            </div>
                            <div class="flex flex-wrap items-center gap-2 text-[11px] text-slate-400/80">
                                <span>{{ $item->source }}</span>
                                <span class="text-slate-500/70">•</span>
                                <span>{{ optional($item->created_at)->format('d M Y H:i') ?? '-' }}</span>
                            </div>
                        </div>
                        <div class="mt-3 flex flex-wrap gap-2">
                            <button type="button" data-approve-trigger
                                data-action="{{ route('knowledge-suggestions.approve', $item) }}"
                                data-title="{{ e($item->title) }}" data-knowledge="{{ e($item->knowledge) }}"
                                data-source="{{ e($item->source) }}"
                                class="inline-flex items-center gap-2 rounded-lg border border-emerald-500/60 bg-emerald-500/15 px-2 py-1.5 text-[11px] font-semibold text-emerald-50 transition hover:bg-emerald-500/25">
                                <i class="fa-solid fa-check text-[11px]"></i>
                                Approve & Publish
                            </button>
                            <form method="POST" action="{{ route('knowledge-suggestions.destroy', $item) }}" data-confirm
                                data-confirm-message="Hapus suggestion ini?">
                                @csrf
                                @method('DELETE')
                                <button type="submit"
                                    class="inline-flex items-center gap-2 rounded-lg border border-rose-500/60 bg-rose-500/15 px-2 py-1.5 text-[11px] font-semibold text-rose-100 transition hover:bg-rose-500/25">
                                    <i class="fa-solid fa-trash text-[11px]"></i>
                                    Hapus
                                </button>
                            </form>
                        </div>
                    </div>
                @empty
                    <div
                        class="rounded-xl border border-slate-800/60 bg-gray-900/70 px-4 py-6 text-center text-sm text-slate-300/70">
                        Belum ada suggestion.
                    </div>
                @endforelse
            </div>

            <div class="hidden overflow-x-auto sm:block">
                <table class="min-w-full divide-y divide-slate-800/60 text-sm text-slate-100">
                    <thead class="bg-gray-900/70 text-xs uppercase tracking-wide text-slate-300/80">
                        <tr>
                            <th class="px-4 py-3 text-left">Judul</th>
                            <th class="px-4 py-3 text-left">Sumber</th>
                            <th class="px-4 py-3 text-left">Diajukan</th>
                            <th class="px-4 py-3 text-right">Aksi</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-800/60">
                        @forelse ($suggestions as $item)
                            <tr class="hover:bg-emerald-500/5 transition">
                                <td class="px-4 py-3">
                                    <div class="font-semibold text-white">{{ $item->title }}</div>
                                    <p class="text-xs text-slate-300/70 whitespace-pre-line">
                                        {{ Str::limit($item->knowledge, 120) }}</p>
                                </td>
                                <td class="px-4 py-3 text-slate-200/80">{{ $item->source }}</td>
                                <td class="px-4 py-3 text-slate-200/80">
                                    {{ optional($item->created_at)->format('d M Y H:i') ?? '-' }}
                                </td>
                                <td class="px-4 py-3 text-right">
                                    <div class="flex flex-wrap items-center justify-end gap-2">
                                        <button type="button" data-approve-trigger
                                            data-action="{{ route('knowledge-suggestions.approve', $item) }}"
                                            data-title="{{ e($item->title) }}" data-knowledge="{{ e($item->knowledge) }}"
                                            data-source="{{ e($item->source) }}"
                                            class="inline-flex items-center gap-2 rounded-lg border border-emerald-500/60 bg-emerald-500/15 px-2 py-1.5 text-[11px] font-semibold text-emerald-50 transition hover:bg-emerald-500/25 sm:px-3 sm:py-2 sm:text-xs">
                                            <i class="fa-solid fa-check text-[11px]"></i>
                                            Approve & Publish
                                        </button>
                                        <form method="POST" action="{{ route('knowledge-suggestions.destroy', $item) }}"
                                            data-confirm data-confirm-message="Hapus suggestion ini?">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit"
                                                class="inline-flex items-center gap-2 rounded-lg border border-rose-500/60 bg-rose-500/15 px-2 py-1.5 text-[11px] font-semibold text-rose-100 transition hover:bg-rose-500/25 sm:px-3 sm:py-2 sm:text-xs">
                                                <i class="fa-solid fa-trash text-[11px]"></i>
                                                Hapus
                                            </button>
                                        </form>
                                    </div>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="4" class="px-4 py-6 text-center text-slate-300/70">Belum ada suggestion.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
            <div class="mt-4">
                {{ $suggestions->links() }}
            </div>
        </div>
    </div>

    <div id="approve-modal" class="fixed inset-0 z-50 hidden flex items-center justify-center p-4">
        <div id="approve-overlay" class="absolute inset-0 bg-black/70 backdrop-blur-sm"></div>
        <div class="relative z-10 w-full max-w-3xl rounded-2xl border border-slate-800/70 bg-gray-950/95 p-6 shadow-2xl">
            <div class="flex items-start justify-between gap-4">
                <div>
                    <p class="text-lg font-semibold text-white">Review & Approve</p>
                    <p class="text-sm text-slate-300/80">Edit data sebelum publish ke knowledge base.</p>
                </div>
                <button type="button" data-close-approve
                    class="rounded-full border border-slate-700/70 bg-gray-900/70 p-2 text-slate-200/90 transition hover:border-rose-400/60 hover:text-white">
                    <i class="fa-solid fa-xmark text-sm"></i>
                </button>
            </div>

            <form id="approve-form" method="POST" class="mt-5 space-y-4" action="#">
                @csrf
                <div class="grid gap-4 md:grid-cols-2">
                    <div class="space-y-2">
                        <label for="approve-title" class="text-sm text-slate-200/90">Judul</label>
                        <input id="approve-title" name="title" type="text"
                            class="w-full rounded-lg border border-slate-800/70 bg-gray-900/70 px-4 py-3 text-slate-50 placeholder-slate-300/60 outline-none focus:border-emerald-400 focus:ring-2 focus:ring-emerald-400/30"
                            placeholder="Judul knowledge" required />
                    </div>
                    <div class="space-y-2">
                        <label for="approve-source" class="text-sm text-slate-200/90">Sumber</label>
                        <select id="approve-source" name="source"
                            class="w-full rounded-lg border border-slate-800/70 bg-gray-900/70 px-4 py-3 text-slate-50 outline-none focus:border-emerald-400 focus:ring-2 focus:ring-emerald-400/30"
                            required>
                            @foreach ($sources as $source)
                                <option value="{{ $source }}">{{ $source }}</option>
                            @endforeach
                        </select>
                    </div>
                </div>

                <div class="space-y-2">
                    <div class="flex flex-col gap-1 sm:flex-row sm:items-center sm:justify-between">
                        <label for="approve-knowledge" class="text-sm text-slate-200/90">Konten (Markdown)</label>
                        <span class="text-[12px] text-slate-400/80">Editor WYSIWYG · tersimpan sebagai Markdown</span>
                    </div>

                    <div class="rounded-lg border border-slate-800/70 bg-gray-900/70 overflow-x-auto">
                        <div id="approve-editor" data-tui-editor data-editor-target="knowledge"
                            class="min-h-[220px] sm:min-h-[260px]"></div>
                    </div>

                    <textarea id="approve-knowledge" name="knowledge"
                        class="w-full min-h-[260px] rounded-lg border border-slate-800/70 bg-gray-900/70 px-4 py-3 text-slate-50 placeholder-slate-300/60 outline-none focus:border-emerald-400 focus:ring-2 focus:ring-emerald-400/30"
                        placeholder="Tulis jawaban di sini..." required></textarea>
                    <p class="text-[12px] text-slate-400/80">Jika editor gagal dimuat, textarea ini akan dipakai.</p>
                </div>

                <div
                    class="flex flex-col gap-3 sm:flex-row sm:items-center sm:justify-between rounded-xl border border-slate-800/60 bg-gray-900/70 px-4 py-3">
                    <div>
                        <p class="text-sm font-semibold text-white">Publish sekarang</p>
                        <p class="text-xs text-slate-300/70">Kalau dimatikan, akan tersimpan sebagai draft.</p>
                    </div>
                    <label class="inline-flex cursor-pointer items-center toggle-switch">
                        <input type="checkbox" name="is_published" value="1" class="sr-only toggle-input" checked>
                        <div class="relative h-6 w-11 rounded-full bg-slate-700 toggle-track">
                            <div
                                class="absolute left-1 top-1 h-4 w-4 translate-x-0 transform rounded-full bg-white shadow-sm toggle-thumb">
                            </div>
                        </div>
                    </label>
                </div>

                <div class="flex flex-col gap-2 sm:flex-row sm:items-center sm:justify-end">
                    <button type="button" data-close-approve
                        class="inline-flex w-full items-center justify-center gap-2 rounded-lg border border-slate-700/70 bg-gray-900/70 px-4 py-2 text-sm font-semibold text-slate-100 transition hover:border-slate-500/80 sm:w-auto">
                        Batal
                    </button>
                    <button type="submit"
                        class="inline-flex w-full items-center justify-center gap-2 rounded-lg bg-linear-to-r from-cyan-500 via-emerald-500 to-sky-500 px-5 py-3 text-sm font-semibold text-white shadow-lg shadow-emerald-500/25 transition hover:shadow-cyan-500/40 sm:w-auto">
                        Publikasikan
                    </button>
                </div>
            </form>
        </div>
    </div>
@endsection

@push('head')
    <style>
        .toggle-switch .toggle-track {
            transition: background-color 0.3s ease-out;
        }

        .toggle-switch .toggle-thumb {
            transition: transform 0.3s ease-out;
            will-change: transform;
        }

        .toggle-switch .toggle-input:checked+.toggle-track {
            background-color: rgba(16, 185, 129, 0.8);
        }

        .toggle-switch .toggle-input:checked+.toggle-track .toggle-thumb {
            transform: translateX(1.25rem);
        }
    </style>
@endpush

@push('scripts')
    <script>
        document.addEventListener('DOMContentLoaded', () => {
            const modal = document.getElementById('approve-modal');
            const form = document.getElementById('approve-form');
            const overlay = document.getElementById('approve-overlay');
            const titleInput = document.getElementById('approve-title');
            const sourceSelect = document.getElementById('approve-source');
            const knowledgeTextarea = document.getElementById('approve-knowledge');
            const editorContainer = document.getElementById('approve-editor');
            const body = document.body;

            const closeButtons = modal?.querySelectorAll('[data-close-approve]') || [];
            const openButtons = document.querySelectorAll('[data-approve-trigger]');

            const closeModal = () => {
                if (!modal) return;
                modal.classList.add('hidden');
                body.classList.remove('overflow-hidden');
            };

            const setEditorContent = (value) => {
                if (!editorContainer) return;
                editorContainer.dispatchEvent(new CustomEvent('tui-editor:set', {
                    detail: value
                }));
            };

            const openModal = (button) => {
                if (!modal || !form || !titleInput || !knowledgeTextarea || !sourceSelect) return;
                modal.classList.remove('hidden');
                body.classList.add('overflow-hidden');

                form.action = button.dataset.action || '#';
                titleInput.value = button.dataset.title || '';
                const knowledgeValue = button.dataset.knowledge || '';
                knowledgeTextarea.value = knowledgeValue;
                setEditorContent(knowledgeValue);

                const sourceValue = button.dataset.source || '';
                if (sourceValue && sourceSelect.querySelector(
                        `option[value="${sourceValue.replace(/"/g, '\\"')}"]`)) {
                    sourceSelect.value = sourceValue;
                } else {
                    sourceSelect.selectedIndex = 0;
                }
            };

            openButtons.forEach((button) => {
                button.addEventListener('click', () => openModal(button));
            });

            closeButtons.forEach((button) => {
                button.addEventListener('click', closeModal);
            });
            overlay?.addEventListener('click', closeModal);
        });
    </script>
@endpush
