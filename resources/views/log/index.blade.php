@extends('layouts.app')

@section('title', 'Log')
@section('page_title', 'Log')
@section('body_class', 'bg-gray-950')

@section('content')
    <div class="space-y-3">
        <div
            class="relative isolate w-full overflow-hidden rounded-lg border border-slate-800 bg-[#0c0e11] font-mono text-[13px] text-slate-100 shadow-md shadow-black/40">
            <div
                class="flex flex-col gap-1 sm:flex-row sm:items-center sm:justify-between border-b border-slate-800 bg-[#0f1115] px-3 py-2.5">
                <div
                    class="flex flex-wrap items-center gap-2 text-[11px] sm:text-[12px] uppercase tracking-wide text-slate-300/85">
                    <span class="inline-flex w-5 h-5 items-center justify-center bg-slate-700 rounded-xs *:">
                        <i class="fa-solid fa-terminal text-white"></i>
                    </span>
                    <span class="font-semibold text-slate-50">api.log</span>
                    <span class="text-slate-400/75">tail -n {{ $limit }}</span>
                </div>
                <div
                    class="text-[11px] sm:text-[12px] text-slate-400/80 truncate max-w-full sm:max-w-xs leading-tight sm:text-right">
                    storage/logs/api.log
                </div>
            </div>

            <div class="relative bg-[#0b0d0f]">
                <div class="max-h-[70vh] min-h-[280px] sm:min-h-[360px] overflow-y-auto px-2 sm:px-3 py-3 sm:py-4"
                    id="log-output">
                    @forelse ($logs as $line)
                        @php
                            $clean = rtrim($line);
                            $hasStatus = preg_match('/status[\":\\s]+(\\d{3})/i', $clean, $statusMatch);
                            $statusCode = $hasStatus ? (int) ($statusMatch[1] ?? 0) : null;
                            $isError =
                                stripos($clean, 'error') !== false ||
                                stripos($clean, 'exception') !== false ||
                                ($statusCode !== null && $statusCode >= 400);
                            $isPost = preg_match('/\bPOST\b/i', $clean);
                            $isGet = preg_match('/\bGET\b/i', $clean);
                            $lineClass = $isError
                                ? 'text-rose-300'
                                : ($isPost
                                    ? 'text-cyan-300'
                                    : ($isGet
                                        ? 'text-emerald-300'
                                        : 'text-slate-100/90'));
                        @endphp
                        @continue($clean === '')
                        <pre
                            class="{{ $lineClass }} text-[11px] sm:text-[13px] leading-5 sm:leading-6 whitespace-pre-wrap break-all sm:break-words max-w-full">{{ $clean }}</pre>
                    @empty
                        <p class="text-slate-300/75">Belum ada log.</p>
                    @endforelse
                </div>
            </div>

            <div
                class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-2 sm:gap-3 border-t border-slate-800 bg-[#0f1115] px-3 py-2.5 text-[12px] text-slate-300/80">
                <div class="leading-tight">Menampilkan {{ count($logs) }} dari {{ $total }} baris log terakhir.
                </div>
                <div class="text-slate-400/80 leading-tight">Default: 20 baris terbaru</div>
            </div>
        </div>
    </div>
@endsection

@push('head')
    <style>
        #log-output {
            scrollbar-width: thin;
            scrollbar-color: rgba(56, 189, 248, 0.65) rgba(15, 23, 42, 0.6);
        }

        #log-output::-webkit-scrollbar {
            width: 8px;
            height: 8px;
        }

        #log-output::-webkit-scrollbar-track {
            background: rgba(15, 23, 42, 0.6);
            border-radius: 999px;
        }

        #log-output::-webkit-scrollbar-thumb {
            background: linear-gradient(180deg, rgba(56, 189, 248, 0.7), rgba(16, 185, 129, 0.7));
            border-radius: 999px;
            border: 2px solid rgba(15, 23, 42, 0.6);
        }

        #log-output::-webkit-scrollbar-thumb:hover {
            background: linear-gradient(180deg, rgba(56, 189, 248, 0.9), rgba(16, 185, 129, 0.9));
        }
    </style>
@endpush

@push('scripts')
    <script>
        document.addEventListener('DOMContentLoaded', () => {
            const logOutput = document.getElementById('log-output');
            if (logOutput) {
                logOutput.scrollTop = logOutput.scrollHeight;
            }
        });
    </script>
@endpush
