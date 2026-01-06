@extends('layouts.app')

@section('title', 'Dashboard')
@section('page_title', 'Dashboard')

@section('content')
    <div class="space-y-6">
        <div
            class="rounded-2xl border border-slate-800/70 bg-linear-to-br from-[#0d1118] via-gray-950 to-slate-900 p-6 shadow-xl">
            <div class="flex flex-col gap-4 md:flex-row md:items-center md:justify-between">
                <div>
                    <p class="text-xs uppercase tracking-wide text-emerald-300/80">Halo</p>
                    <h2 class="text-3xl font-semibold text-white">{{ $user->name ?? 'Pengguna' }}</h2>
                    <p class="mt-2 text-sm text-slate-200/80">Pantau ringkasan sistem BiAS 23 di bawah ini.</p>
                </div>
                <div class="flex flex-wrap gap-2">
                    <a href="{{ route('knowledge.create') }}"
                        class="inline-flex items-center gap-2 rounded-lg bg-linear-to-r from-cyan-500 via-emerald-500 to-sky-500 px-4 py-2 text-sm font-semibold text-white shadow-lg shadow-emerald-500/25 transition hover:shadow-cyan-500/40">
                        <i class="fa-solid fa-plus text-xs"></i>
                        Tambah Knowledge
                    </a>
                    <a href="{{ route('knowledge.suggestions.index') }}"
                        class="inline-flex items-center gap-2 rounded-lg border border-emerald-500/50 bg-emerald-500/10 px-4 py-2 text-sm font-semibold text-emerald-100 transition hover:bg-emerald-500/20">
                        <i class="fa-solid fa-lightbulb text-xs"></i>
                        Review Suggestion
                    </a>
                </div>
            </div>

            <div class="mt-6 grid gap-4 sm:grid-cols-2 lg:grid-cols-4">
                <div class="rounded-xl border border-slate-800/60 bg-gray-900/70 p-4">
                    <p class="text-xs uppercase tracking-wide text-slate-300/70">Knowledge</p>
                    <p class="mt-2 text-3xl font-semibold text-white">{{ $stats['knowledge'] ?? 0 }}</p>
                    <p class="text-[12px] text-slate-400/80">Total konten terpublikasi & draft.</p>
                </div>
                <div class="rounded-xl border border-slate-800/60 bg-gray-900/70 p-4">
                    <p class="text-xs uppercase tracking-wide text-slate-300/70">Suggestion</p>
                    <p class="mt-2 text-3xl font-semibold text-white">{{ $stats['suggestions'] ?? 0 }}</p>
                    <p class="text-[12px] text-slate-400/80">Menunggu review & publikasi.</p>
                </div>
                <div class="rounded-xl border border-slate-800/60 bg-gray-900/70 p-4">
                    <p class="text-xs uppercase tracking-wide text-slate-300/70">User</p>
                    <p class="mt-2 text-3xl font-semibold text-white">{{ $stats['users'] ?? 0 }}</p>
                    <p class="text-[12px] text-slate-400/80">Akses panel & API.</p>
                </div>
                <div class="rounded-xl border border-slate-800/60 bg-gray-900/70 p-4">
                    <p class="text-xs uppercase tracking-wide text-slate-300/70">Status</p>
                    <div
                        class="mt-2 inline-flex items-center gap-2 rounded-full border border-emerald-400/40 bg-emerald-500/15 px-3 py-1 text-xs font-semibold text-emerald-100">
                        <span class="h-2 w-2 rounded-full bg-emerald-400 animate-pulse"></span>
                        Normal
                    </div>
                    <p class="text-[12px] text-slate-400/80 mt-1">Pantau log untuk anomali.</p>
                </div>
            </div>
        </div>

        <div class="grid gap-6 xl:grid-cols-2">
            <div class="space-y-4">
                <div class="rounded-2xl border border-slate-800/60 bg-gray-950/85 p-6 shadow-xl">
                    <div class="flex items-center justify-between gap-3">
                        <div>
                            <h3 class="text-lg font-semibold text-white">Aktivitas Terbaru</h3>
                            <p class="text-sm text-slate-300/80">5 baris terakhir dari api.log</p>
                        </div>
                        <a href="{{ route('logs.index') }}"
                            class="inline-flex items-center gap-2 rounded-lg border border-slate-700/70 bg-gray-900/70 px-3 py-2 text-xs font-semibold text-slate-100 transition hover:border-emerald-400/70">
                            Lihat Log
                            <i class="fa-solid fa-arrow-right text-[11px]"></i>
                        </a>
                    </div>
                    <div class="mt-4 space-y-3">
                        @forelse ($recentLogs as $line)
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
                                class="{{ $lineClass }} text-[12px] leading-6 whitespace-pre-wrap break-words border border-slate-800/60 rounded-lg bg-[#0c0f13] px-3 py-2">{{ $clean }}</pre>
                        @empty
                            <p class="text-sm text-slate-300/75">Belum ada log.</p>
                        @endforelse
                    </div>
                </div>

                <div class="rounded-2xl border border-slate-800/60 bg-gray-950/85 p-6 shadow-xl">
                    <div class="flex items-center justify-between gap-3">
                        <div>
                            <h3 class="text-lg font-semibold text-white">Tindakan Cepat</h3>
                            <p class="text-sm text-slate-300/80">Navigasi cepat ke modul utama.</p>
                        </div>
                    </div>
                    <div class="mt-4 grid gap-3 md:grid-cols-2">
                        <a href="{{ route('knowledge.index') }}"
                            class="group flex items-center justify-between rounded-xl border border-slate-800/60 bg-gray-900/70 px-4 py-3 text-sm text-slate-100 transition hover:border-emerald-400/60">
                            <div>
                                <p class="font-semibold text-white">Knowledge Base</p>
                                <p class="text-xs text-slate-400/80">Kelola konten chatbot.</p>
                            </div>
                            <i class="fa-solid fa-book-open text-xs text-slate-300 group-hover:text-emerald-300"></i>
                        </a>
                        <a href="{{ route('knowledge.suggestions.index') }}"
                            class="group flex items-center justify-between rounded-xl border border-slate-800/60 bg-gray-900/70 px-4 py-3 text-sm text-slate-100 transition hover:border-emerald-400/60">
                            <div>
                                <p class="font-semibold text-white">Suggestion</p>
                                <p class="text-xs text-slate-400/80">Review & approve usulan.</p>
                            </div>
                            <i class="fa-solid fa-lightbulb text-xs text-slate-300 group-hover:text-emerald-300"></i>
                        </a>
                        <a href="{{ route('users.index') }}"
                            class="group flex items-center justify-between rounded-xl border border-slate-800/60 bg-gray-900/70 px-4 py-3 text-sm text-slate-100 transition hover:border-emerald-400/60">
                            <div>
                                <p class="font-semibold text-white">User</p>
                                <p class="text-xs text-slate-400/80">Kelola akses & role.</p>
                            </div>
                            <i class="fa-solid fa-users text-xs text-slate-300 group-hover:text-emerald-300"></i>
                        </a>
                        <a href="{{ route('profile.show') }}"
                            class="group flex items-center justify-between rounded-xl border border-slate-800/60 bg-gray-900/70 px-4 py-3 text-sm text-slate-100 transition hover:border-emerald-400/60">
                            <div>
                                <p class="font-semibold text-white">Profil</p>
                                <p class="text-xs text-slate-400/80">Perbarui data diri & password.</p>
                            </div>
                            <i class="fa-solid fa-user text-xs text-slate-300 group-hover:text-emerald-300"></i>
                        </a>
                    </div>
                </div>
            </div>

            <div class="space-y-4">
                <div class="rounded-2xl border border-slate-800/60 bg-gray-950/85 p-6 shadow-xl">
                    <div class="flex items-center justify-between gap-3">
                        <div>
                            <h3 class="text-lg font-semibold text-white">Knowledge Status</h3>
                            <p class="text-sm text-slate-300/80">Perbandingan Published vs Draft.</p>
                        </div>
                        <span class="text-xs text-slate-400/70">Toast UI Chart</span>
                    </div>
                    <div class="mt-4 rounded-xl border border-slate-800/60 bg-gray-100/70 p-3">
                        <div id="knowledge-chart" data-published="{{ $stats['published'] ?? 0 }}"
                            data-draft="{{ $stats['draft'] ?? 0 }}" class="w-full min-h-65 rounded"></div>
                    </div>
                </div>

                <div class="rounded-2xl border border-slate-800/60 bg-gray-950/85 p-6 shadow-xl">
                    <h3 class="text-sm font-semibold uppercase tracking-wide text-slate-300/80">Status Sistem</h3>
                    <p class="mt-2 text-sm text-slate-200/85">Semua layanan berjalan normal.</p>
                    <div class="mt-3 space-y-2 text-[12px] text-slate-400/85">
                        <div class="flex items-center gap-2">
                            <span class="h-2 w-2 rounded-full bg-emerald-400"></span>
                            API Responder
                        </div>
                        <div class="flex items-center gap-2">
                            <span class="h-2 w-2 rounded-full bg-emerald-400"></span>
                            Queue Worker
                        </div>
                        <div class="flex items-center gap-2">
                            <span class="h-2 w-2 rounded-full bg-emerald-400"></span>
                            Scheduler
                        </div>
                    </div>
                </div>

                <div
                    class="rounded-2xl border border-slate-800/60 bg-gradient-to-br from-gray-950 via-gray-900 to-slate-900 p-6 shadow-xl">
                    <h3 class="text-sm font-semibold uppercase tracking-wide text-slate-300/80">Catatan</h3>
                    <p class="mt-2 text-sm text-slate-200/80">Tambahkan pengumuman atau pesan singkat di sini.</p>
                    <div class="mt-4 flex flex-wrap gap-2">
                        <span
                            class="rounded-full bg-emerald-500/15 px-3 py-1 text-[11px] text-emerald-200 border border-emerald-500/30">Stabil</span>
                        <span
                            class="rounded-full bg-cyan-500/15 px-3 py-1 text-[11px] text-cyan-200 border border-cyan-500/30">Realtime</span>
                        <span
                            class="rounded-full bg-slate-800/70 px-3 py-1 text-[11px] text-slate-200 border border-slate-700/70">Info</span>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection
