@extends('layouts.app')

@php
    use Illuminate\Support\Str;
    $decodedKnowledge = html_entity_decode($knowledge->knowledge ?? '', ENT_QUOTES | ENT_HTML5);
    $renderedContent = Str::of($decodedKnowledge)->markdown([
        'html_input' => 'strip',
        'allow_unsafe_links' => false,
    ]);
@endphp

@section('title', $knowledge->title)
@section('page_title', 'Detail Knowledge')

@section('content')
    <div class="space-y-4">
        <x-page-header title="{{ $knowledge->title }}" subtitle="Detail knowledge yang tersimpan" theme="carbon"
            :back-route="route('knowledge.index')" back-label="Kembali ke list" />

        <div class="rounded-2xl border border-slate-800/60 bg-gray-950/85 p-4 sm:p-6 shadow-xl space-y-5">
            <div class="flex flex-col gap-3 md:flex-row md:items-center md:justify-between">
                <div class="space-y-1">
                    <p class="text-sm text-slate-300/80">Sumber: <span
                            class="font-semibold text-white">{{ $knowledge->source }}</span></p>
                    <p class="text-sm text-slate-300/80">Dibuat: <span
                            class="text-white">{{ optional($knowledge->created_at)->format('d M Y H:i') ?? '-' }}</span></p>
                    <p class="text-sm text-slate-300/80">Diperbarui: <span
                            class="text-white">{{ optional($knowledge->updated_at)->format('d M Y H:i') ?? '-' }}</span></p>
                </div>
                <div class="flex flex-wrap gap-2">
                    @if ($knowledge->is_published)
                        <span
                            class="inline-flex items-center gap-2 rounded-full border border-emerald-400/60 bg-emerald-500/15 px-3 py-1 text-xs font-semibold text-emerald-100">
                            <span class="h-2 w-2 rounded-full bg-emerald-400"></span>
                            Published
                        </span>
                    @else
                        <span
                            class="inline-flex items-center gap-2 rounded-full border border-slate-700/70 bg-slate-800/70 px-3 py-1 text-xs font-semibold text-slate-200/90">
                            <span class="h-2 w-2 rounded-full bg-slate-400"></span>
                            Draft
                        </span>
                    @endif
                </div>
            </div>

            <div class="flex flex-col gap-2 sm:flex-row sm:flex-wrap">
                <form method="POST" action="{{ route('knowledge.toggle-status', $knowledge) }}">
                    @csrf
                    <button type="submit"
                        class="inline-flex w-full items-center justify-center gap-2 rounded-lg border border-slate-700/70 bg-gray-900/70 px-4 py-2 text-xs font-semibold text-white transition hover:border-emerald-400/70 hover:text-white sm:w-auto">
                        <i class="fa-solid fa-rotate text-[11px]"></i>
                        {{ $knowledge->is_published ? 'Jadikan Draft' : 'Publish' }}
                    </button>
                </form>
                <a href="{{ route('knowledge.edit', $knowledge) }}"
                    class="inline-flex w-full items-center justify-center gap-2 rounded-lg border border-slate-700/70 bg-gray-900/70 px-4 py-2 text-xs font-semibold text-white transition hover:border-emerald-400/70 hover:text-white sm:w-auto">
                    <i class="fa-solid fa-pen text-[11px]"></i>
                    Edit
                </a>
                <form method="POST" action="{{ route('knowledge.destroy', $knowledge) }}" data-confirm
                    data-confirm-message="Hapus knowledge ini?">
                    @csrf
                    @method('DELETE')
                    <button type="submit"
                        class="inline-flex w-full items-center justify-center gap-2 rounded-lg border border-rose-500/60 bg-rose-500/15 px-4 py-2 text-xs font-semibold text-rose-100 transition hover:bg-rose-500/25 sm:w-auto">
                        <i class="fa-solid fa-trash text-[11px]"></i>
                        Hapus
                    </button>
                </form>
            </div>

            <div class="rounded-2xl border border-slate-800/60 bg-gray-900/80">
                <div class="p-4">
                    <h3 class="text-lg font-semibold text-white"># Konten Knowledge</h3>
                </div>
                <div class="border-t border-gray-700 p-4">
                    @if (trim($knowledge->knowledge) === '')
                        <p class="text-sm text-slate-300/80">Belum ada konten.</p>
                    @else
                        <div class="knowledge-content text-slate-100/90 text-sm leading-relaxed">
                            {!! $renderedContent !!}
                        </div>
                    @endif
                </div>
            </div>
        </div>
    </div>
@endsection

@push('head')
    <style>
        .knowledge-content h1,
        .knowledge-content h2,
        .knowledge-content h3,
        .knowledge-content h4 {
            color: #e2e8f0;
            font-weight: 700;
            margin: 0 0 0.5rem 0;
        }

        .knowledge-content h1 {
            font-size: 1.5rem;
            line-height: 1.2;
        }

        .knowledge-content h2 {
            font-size: 1.25rem;
            line-height: 1.3;
        }

        .knowledge-content h3 {
            font-size: 1.1rem;
            line-height: 1.35;
        }

        .knowledge-content h4 {
            font-size: 1rem;
            line-height: 1.4;
        }

        .knowledge-content hr {
            margin: 2rem 0;
            border: 0;
            border-top: 1px solid rgba(148, 163, 184, 0.45);
        }

        .knowledge-content p {
            margin: 0 0 0.5rem 0;
        }

        .knowledge-content strong {
            font-weight: 600;
        }

        .knowledge-content a {
            color: #7dd3fc;
            text-decoration: underline;
            text-underline-offset: 2px;
        }

        .knowledge-content blockquote {
            border-left: 3px solid rgba(148, 163, 184, 0.6);
            margin: 0.75rem 0;
            padding: 0.25rem 0.75rem;
            color: rgba(226, 232, 240, 0.85);
            background: rgba(15, 23, 42, 0.4);
            border-radius: 6px;
        }

        .knowledge-content ul,
        .knowledge-content ol {
            margin: 0.35rem 0 0.5rem 1.25rem;
            /* padding-left: 1.25rem; */
            list-style-position: outside;
        }

        .knowledge-content ul {
            list-style-type: disc;
        }

        .knowledge-content ol {
            list-style-type: decimal;
        }

        .knowledge-content li {
            margin: 0.25rem 0;
        }

        .knowledge-content table {
            width: 100%;
            border-collapse: collapse;
            margin: 0.75rem 0;
        }

        .knowledge-content th,
        .knowledge-content td {
            border: 1px solid rgba(100, 116, 139, 0.5);
            padding: 0.5rem 0.75rem;
        }

        .knowledge-content th {
            background-color: rgba(15, 23, 42, 0.6);
            color: #e2e8f0;
            text-align: left;
        }

        .knowledge-content code {
            background: rgba(15, 23, 42, 0.7);
            padding: 0.15rem 0.35rem;
            border-radius: 4px;
            color: #6ee7b7;
        }

        .knowledge-content pre {
            background: rgba(15, 23, 42, 0.9);
            border: 1px solid rgba(71, 85, 105, 0.6);
            border-radius: 8px;
            padding: 0.75rem;
            overflow-x: auto;
            color: #e2e8f0;
        }
    </style>
@endpush
