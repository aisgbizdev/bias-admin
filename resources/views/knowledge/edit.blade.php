@extends('layouts.app')

@section('title', 'Edit Knowledge')
@section('page_title', 'Edit Knowledge')

@section('content')
    <x-page-header title="Edit Knowledge" subtitle="Perbarui konten pengetahuan"
        :back-route="route('knowledge.index')" back-label="Kembali" theme="carbon" />

    @if (session('status'))
        <div class="mt-4 rounded-xl border border-emerald-500/40 bg-emerald-500/15 px-4 py-3 text-sm text-emerald-100">
            {{ session('status') }}
        </div>
    @endif

    <div class="mt-6 rounded-2xl border border-slate-800/60 bg-gray-950/80 p-4 sm:p-6 shadow-xl space-y-6">
        @if ($errors->any())
            <div class="rounded-xl border border-rose-500/40 bg-rose-500/15 px-4 py-3 text-sm text-rose-100">
                <ul class="list-disc list-inside space-y-1">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <form class="space-y-4" method="POST" action="{{ route('knowledge.update', $knowledge) }}">
            @csrf
            @method('PUT')
            <div class="grid gap-4 md:grid-cols-2">
                <div class="space-y-2">
                    <label for="title" class="text-sm text-rose-100/90">Judul</label>
                    <input id="title" name="title" type="text"
                        value="{{ old('title', $knowledge->title) }}"
                        class="w-full rounded-lg border border-slate-800/70 bg-gray-900/70 px-4 py-3 text-slate-50 placeholder-slate-300/60 outline-none focus:border-emerald-400 focus:ring-2 focus:ring-emerald-400/30"
                        placeholder="Judul knowledge" required />
                </div>
                <div class="space-y-2">
                    <label for="source" class="text-sm text-rose-100/90">Sumber</label>
                    <select id="source" name="source"
                        class="w-full rounded-lg border border-slate-800/70 bg-gray-900/70 px-4 py-3 text-slate-50 outline-none focus:border-emerald-400 focus:ring-2 focus:ring-emerald-400/30"
                        required>
                        @foreach ($sources as $source)
                            <option value="{{ $source }}" @selected(old('source', $knowledge->source) === $source)>{{ $source }}</option>
                        @endforeach
                    </select>
                </div>
            </div>

            <div class="space-y-2">
                <div class="flex flex-col gap-1 sm:flex-row sm:items-center sm:justify-between">
                    <label for="knowledge" class="text-sm text-rose-100/90">Konten Knowledge (Markdown)</label>
                    <span class="text-[12px] text-slate-400/80">Editor WYSIWYG · tersimpan sebagai Markdown</span>
                </div>

                <div class="rounded-lg border border-slate-800/70 bg-gray-900/70 overflow-x-auto">
                    <div id="knowledge-editor" data-tui-editor data-editor-target="knowledge" class="min-h-[220px] sm:min-h-[280px]"></div>
                </div>

                <textarea id="knowledge" name="knowledge"
                    class="w-full min-h-[280px] rounded-lg border border-slate-800/70 bg-gray-900/70 px-4 py-3 text-slate-50 placeholder-slate-300/60 outline-none focus:border-emerald-400 focus:ring-2 focus:ring-emerald-400/30"
                    placeholder="Tulis jawaban di sini..." required>{{ old('knowledge', $knowledge->knowledge) }}</textarea>

                <p class="text-[12px] text-slate-400/80">
                    Yang terlihat editor adalah tabel, tapi yang tersimpan di database tetap Markdown.
                </p>
            </div>

            <div class="flex flex-col gap-3 sm:flex-row sm:items-center sm:justify-between rounded-xl border border-slate-800/60 bg-gray-900/70 px-4 py-3">
                <div>
                    <p class="text-sm font-semibold text-white">Publish sekarang</p>
                    <p class="text-xs text-slate-300/70">Kalau dimatikan, knowledge akan disimpan sebagai draft.</p>
                </div>
                <label class="inline-flex cursor-pointer items-center">
                    <input type="checkbox" name="is_published" value="1" class="sr-only peer"
                        @checked(old('is_published', $knowledge->is_published))>
                    <div class="relative h-6 w-11 rounded-full bg-slate-700 transition peer-checked:bg-emerald-500/80">
                        <div
                            class="absolute left-1 top-1 h-4 w-4 rounded-full bg-white transition peer-checked:translate-x-5">
                        </div>
                    </div>
                </label>
            </div>

            <div class="flex justify-end">
                <button type="submit"
                    class="inline-flex w-full items-center justify-center gap-2 rounded-lg bg-gradient-to-r from-cyan-500 via-emerald-500 to-sky-500 px-5 py-3 text-sm font-semibold text-white shadow-lg shadow-emerald-500/25 transition hover:shadow-cyan-500/40 sm:w-auto">
                    Simpan Perubahan
                </button>
            </div>
        </form>
    </div>
@endsection
