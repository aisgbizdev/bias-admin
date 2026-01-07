@extends('layouts.app')

@php
    use Illuminate\Support\Str;
@endphp

@section('title', 'Knowledge')
@section('page_title', 'Knowledge')

@section('content')
    <x-page-header title="Knowledge Base" subtitle="Kelola data knowledge untuk chatbot" theme="carbon">
        <x-slot name="actions">
            <div class="flex flex-col gap-2 sm:flex-row sm:items-center sm:justify-end">
                <a href="{{ route('knowledge.create') }}"
                    class="inline-flex w-full items-center justify-center gap-2 rounded-lg bg-linear-to-r from-cyan-500 via-emerald-500 to-sky-500 px-4 py-2 text-sm font-semibold text-white shadow-lg shadow-emerald-500/25 transition hover:shadow-cyan-500/40 sm:w-auto">
                    <i class="fa-solid fa-plus text-xs"></i>
                    <span class="hidden md:block">Tambah Knowledge</span>
                </a>
            </div>
        </x-slot>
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
                    <p class="text-xs uppercase tracking-wide text-slate-300/70">Total Knowledge</p>
                    <p class="mt-2 text-2xl font-semibold text-white">{{ $stats['total'] }}</p>
                </div>
                <div class="rounded-xl border border-slate-800/60 bg-gray-900/70 p-4">
                    <p class="text-xs uppercase tracking-wide text-slate-300/70">Published</p>
                    <p class="mt-2 text-2xl font-semibold text-white">{{ $stats['published'] }}</p>
                </div>
                <div class="rounded-xl border border-slate-800/60 bg-gray-900/70 p-4">
                    <p class="text-xs uppercase tracking-wide text-slate-300/70">Draft</p>
                    <p class="mt-2 text-2xl font-semibold text-white">{{ $stats['draft'] }}</p>
                </div>
            </div>
        </div>

        <div class="rounded-2xl border border-slate-800/60 bg-gray-950/80 p-4 sm:p-6 shadow-xl">
            <div class="space-y-5">
                @php
                    $status = $status ?? null;
                    $statusFilters = [
                        ['label' => 'Semua', 'value' => null],
                        ['label' => 'Published', 'value' => 'published'],
                        ['label' => 'Draft', 'value' => 'draft'],
                    ];
                @endphp
                <div
                    class="flex w-full items-center gap-1 rounded-lg border border-slate-800/70 bg-gray-900/70 p-2 sm:w-auto">
                    @foreach ($statusFilters as $filter)
                        @php
                            $isActive = ($status ?? null) === $filter['value'];
                            $url = $filter['value']
                                ? route('knowledge.index', ['status' => $filter['value']])
                                : route('knowledge.index');
                        @endphp
                        <a href="{{ $url }}"
                            class="inline-flex w-full items-center gap-1 rounded-md px-3 py-1 text-xs font-semibold text-center transition {{ $isActive ? 'bg-emerald-500/20 text-emerald-100 border border-emerald-500/40' : 'bg-zinc-100/10 hover:bg-slate-500/20 text-slate-200/80 border border-transparent hover:border-slate-700' }}">
                            {{ $filter['label'] }}
                        </a>
                    @endforeach
                </div>

                <div class="space-y-3 sm:hidden">
                    @forelse ($knowledgeItems as $item)
                        <div class="rounded-xl border border-slate-800/60 bg-gray-900/70 p-4">
                            <div class="flex items-center justify-between gap-3">
                                <div class="min-w-0">
                                    <p class="text-sm font-semibold text-white truncate">{{ $item->title }}</p>
                                    @php
                                        $color = match ($item->source) {
                                            'Manual' => 'text-green-300',
                                            'AI Generated' => 'text-blue-300',
                                            'Import' => 'text-yellow-300',
                                            default => 'text-slate-400/80',
                                        };
                                    @endphp
                                    <div class="text-[11px] text-slate-400 space-x-1">
                                        <span class="{{ $color }}">
                                            {{ $item->source }}
                                        </span>
                                        <span class="text-slate-100">•</span>
                                        <span>{{ optional($item->updated_at)->format('d M Y H:i') ?? '-' }}</span>
                                    </div>
                                </div>
                                @if ($item->is_published)
                                    <span
                                        class="shrink-0 rounded-full bg-emerald-500/15 px-3 py-1 text-[11px] font-semibold text-emerald-200 border border-emerald-400/50">Published</span>
                                @else
                                    <span
                                        class="shrink-0 rounded-full bg-slate-800/70 px-3 py-1 text-[11px] font-semibold text-slate-200/90 border border-slate-700/70">Draft</span>
                                @endif
                            </div>
                            <div class="mt-3 grid grid-cols-2 gap-2">
                                <form method="POST" action="{{ route('knowledge.toggle-status', $item) }}" class="w-full">
                                    @csrf
                                    <button type="submit"
                                        class="inline-flex w-full items-center gap-2 rounded-lg border border-slate-700/70 bg-gray-900/70 px-2 py-1.5 text-[11px] font-semibold text-white transition hover:border-emerald-400/70 hover:text-white">
                                        <i class="fa-solid fa-rotate text-[11px]"></i>
                                        {{ $item->is_published ? 'Draft' : 'Publish' }}
                                    </button>
                                </form>
                                <a href="{{ route('knowledge.show', $item) }}"
                                    class="inline-flex w-full items-center gap-2 rounded-lg border border-slate-700/70 bg-gray-900/70 px-2 py-1.5 text-[11px] font-semibold text-white transition hover:border-emerald-400/70 hover:text-white">
                                    <i class="fa-regular fa-eye text-[11px]"></i>
                                    Show
                                </a>
                                <a href="{{ route('knowledge.edit', $item) }}"
                                    class="inline-flex w-full items-center gap-2 rounded-lg border border-green-500/60 bg-green-500/15 px-2 py-1.5 text-[11px] font-semibold text-green-100 transition hover:bg-green-500/25">
                                    <i class="fa-solid fa-pen text-[11px]"></i>
                                    Edit
                                </a>
                                <form method="POST" action="{{ route('knowledge.destroy', $item) }}" data-confirm
                                    data-confirm-message="Hapus knowledge ini?" class="w-full">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit"
                                        class="inline-flex w-full items-center gap-2 rounded-lg border border-rose-500/60 bg-rose-500/15 px-2 py-1.5 text-[11px] font-semibold text-rose-100 transition hover:bg-rose-500/25">
                                        <i class="fa-solid fa-trash text-[11px]"></i>
                                        Hapus
                                    </button>
                                </form>
                            </div>
                        </div>
                    @empty
                        <div
                            class="rounded-xl border border-slate-800/60 bg-gray-900/70 px-4 py-6 text-center text-sm text-slate-300/70">
                            Belum ada data knowledge.
                        </div>
                    @endforelse
                </div>

                <div class="hidden overflow-x-auto sm:block">
                    <table class="min-w-full divide-y divide-slate-800/60 text-sm text-slate-100">
                        <thead class="bg-gray-900/70 text-xs uppercase tracking-wide text-slate-300/80">
                            <tr>
                                <th class="px-4 py-3 text-left">Judul</th>
                                <th class="px-4 py-3 text-left">Sumber</th>
                                <th class="px-4 py-3 text-left">Status</th>
                                <th class="px-4 py-3 text-left">Diperbarui</th>
                                <th class="px-4 py-3 text-right">Aksi</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-slate-800/60">
                            @forelse ($knowledgeItems as $item)
                                <tr class="hover:bg-emerald-500/5 transition">
                                    <td class="px-4 py-3">
                                        {{ $item->title }}
                                    </td>
                                    <td class="px-4 py-3 text-slate-200/80">{{ $item->source }}</td>
                                    <td class="px-4 py-3">
                                        @if ($item->is_published)
                                            <span
                                                class="rounded-full bg-emerald-500/15 px-3 py-1 text-xs font-semibold text-emerald-200 border border-emerald-400/50">Published</span>
                                        @else
                                            <span
                                                class="rounded-full bg-slate-800/70 px-3 py-1 text-xs font-semibold text-slate-200/90 border border-slate-700/70">Draft</span>
                                        @endif
                                    </td>
                                    <td class="px-4 py-3 text-slate-200/80">
                                        {{ optional($item->updated_at)->format('d M Y H:i') ?? '-' }}
                                    </td>
                                    <td class="px-4 py-3 text-right">
                                        <div class="flex flex-wrap items-center justify-end gap-2">
                                            <form method="POST" action="{{ route('knowledge.toggle-status', $item) }}">
                                                @csrf
                                                <button type="submit"
                                                    class="inline-flex items-center gap-2 rounded-lg border border-slate-700/70 bg-gray-900/70 px-2 py-1.5 text-[11px] font-semibold text-white transition hover:border-emerald-400/70 hover:text-white sm:px-3 sm:py-2 sm:text-xs">
                                                    <i class="fa-solid fa-rotate text-[11px]"></i>
                                                    {{ $item->is_published ? 'Draft' : 'Publish' }}
                                                </button>
                                            </form>
                                            <a href="{{ route('knowledge.show', $item) }}"
                                                class="inline-flex items-center gap-2 rounded-lg border border-slate-700/70 bg-gray-900/70 px-2 py-1.5 text-[11px] font-semibold text-white transition hover:border-emerald-400/70 hover:text-white sm:px-3 sm:py-2 sm:text-xs">
                                                <i class="fa-regular fa-eye text-[11px]"></i>
                                                Show
                                            </a>
                                            <a href="{{ route('knowledge.edit', $item) }}"
                                                class="inline-flex items-center gap-2 rounded-lg border border-slate-700/70 bg-gray-900/70 px-2 py-1.5 text-[11px] font-semibold text-white transition hover:border-emerald-400/70 hover:text-white sm:px-3 sm:py-2 sm:text-xs">
                                                <i class="fa-solid fa-pen text-[11px]"></i>
                                                Edit
                                            </a>
                                            <form method="POST" action="{{ route('knowledge.destroy', $item) }}"
                                                data-confirm data-confirm-message="Hapus knowledge ini?">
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
                                    <td colspan="5" class="px-4 py-6 text-center text-slate-300/70">Belum ada data
                                        knowledge.
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
            <div class="mt-4">
                {{ $knowledgeItems->links() }}
            </div>
        </div>
    </div>
@endsection
