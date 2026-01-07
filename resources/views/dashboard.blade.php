@extends('layouts.app')

@section('title', 'Dashboard')
@section('page_title', 'Dashboard')

@section('content')
    <div class="space-y-6">
        <div
            class="rounded-2xl border border-slate-800/70 bg-linear-to-br from-[#0d1118] via-gray-950 to-slate-900 p-4 sm:p-6 shadow-xl">
            <div class="flex flex-col gap-4 sm:flex-row sm:items-center sm:justify-between">
                <div>
                    <p class="text-xs uppercase tracking-wide text-emerald-300/80">Halo</p>
                    <h2 class="text-3xl font-semibold text-white">{{ $user->name ?? 'Pengguna' }}</h2>
                    <p class="mt-2 text-sm text-slate-200/80">Pantau ringkasan sistem BiAS 23 di bawah ini.</p>
                </div>
                <div class="grid grid-cols-2 gap-3">
                    <a href="{{ route('knowledge.create') }}"
                        class="inline-flex w-full items-center justify-center gap-2 rounded-lg bg-linear-to-r from-cyan-500 via-emerald-500 to-sky-500 px-4 py-2 text-xs font-semibold text-white shadow-lg shadow-emerald-500/25 transition hover:shadow-cyan-500/40 sm:w-auto">
                        <i class="fa-solid fa-plus text-xs"></i>
                        Tambah Knowledge
                    </a>
                    <a href="{{ route('knowledge.suggestions.index') }}"
                        class="inline-flex w-full items-center justify-center gap-2 rounded-lg border border-emerald-500/50 bg-emerald-500/10 px-4 py-2 text-xs font-semibold text-emerald-100 transition hover:bg-emerald-500/20 sm:w-auto">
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

        <div class="grid min-w-0 grid-cols-1 gap-6 xl:grid-cols-2">
            <div class="min-w-0 space-y-4">
                <div class="rounded-2xl border border-slate-800/60 bg-gray-950/85 p-4 sm:p-6 shadow-xl">
                    <div class="flex flex-col gap-3 sm:flex-row sm:flex-wrap sm:items-center sm:justify-between">
                        <div class="min-w-0">
                            <h3 class="text-lg font-semibold text-white">Knowledge Terbaru</h3>
                            <p class="text-sm text-slate-300/80">5 konten knowledge terakhir.</p>
                        </div>
                        <a href="{{ route('knowledge.index') }}"
                            class="inline-flex w-full items-center justify-center gap-2 rounded-lg border border-slate-700/70 bg-gray-900/70 px-3 py-2 text-xs font-semibold text-slate-100 transition hover:border-emerald-400/70 sm:w-auto sm:shrink-0">
                            Lihat Semua
                            <i class="fa-solid fa-arrow-right text-[11px]"></i>
                        </a>
                    </div>
                    <div class="mt-4 space-y-3 min-w-0">
                        @forelse ($recentKnowledge as $item)
                            <div
                                class="flex flex-col gap-2 rounded-lg border border-slate-800/60 bg-[#0c0f13] px-3 py-3 sm:flex-row sm:items-center sm:justify-between min-w-0">
                                <div class="min-w-0">
                                    <p class="text-sm font-semibold text-white truncate">{{ $item->title }}</p>
                                    <p class="text-[11px] text-slate-400/80">
                                        {{ $item->source }}
                                        <span class="text-slate-500/70">-</span>
                                        {{ optional($item->created_at)->format('d M Y H:i') }}
                                    </p>
                                </div>
                                <span
                                    class="{{ $item->is_published ? 'border-emerald-400/40 bg-emerald-500/15 text-emerald-100' : 'border-amber-400/40 bg-amber-500/15 text-amber-100' }} inline-flex items-center rounded-full border px-3 py-1 text-[11px] font-semibold sm:shrink-0">
                                    {{ $item->is_published ? 'Published' : 'Draft' }}
                                </span>
                            </div>
                        @empty
                            <p class="text-sm text-slate-300/75">Belum ada knowledge.</p>
                        @endforelse
                    </div>
                </div>

                <div class="rounded-2xl border border-slate-800/60 bg-gray-950/85 p-4 sm:p-6 shadow-xl">
                    <div class="flex items-center justify-between gap-3">
                        <div>
                            <h3 class="text-lg font-semibold text-white">Tindakan Cepat</h3>
                            <p class="text-sm text-slate-300/80">Navigasi cepat ke modul utama.</p>
                        </div>
                    </div>
                    <div class="mt-4 grid gap-3 md:grid-cols-2">
                        <a href="{{ route('knowledge.index') }}"
                            class="group flex flex-col items-start justify-between gap-3 rounded-xl border border-slate-800/60 bg-gray-900/70 px-4 py-3 text-sm text-slate-100 transition hover:border-emerald-400/60 sm:flex-row sm:items-center">
                            <div>
                                <p class="font-semibold text-white">Knowledge Base</p>
                                <p class="text-xs text-slate-400/80">Kelola konten chatbot.</p>
                            </div>
                            <i class="fa-solid fa-book-open text-xs text-slate-300 group-hover:text-emerald-300"></i>
                        </a>
                        <a href="{{ route('knowledge.suggestions.index') }}"
                            class="group flex flex-col items-start justify-between gap-3 rounded-xl border border-slate-800/60 bg-gray-900/70 px-4 py-3 text-sm text-slate-100 transition hover:border-emerald-400/60 sm:flex-row sm:items-center">
                            <div>
                                <p class="font-semibold text-white">Suggestion</p>
                                <p class="text-xs text-slate-400/80">Review & approve usulan.</p>
                            </div>
                            <i class="fa-solid fa-lightbulb text-xs text-slate-300 group-hover:text-emerald-300"></i>
                        </a>
                        <a href="{{ route('users.index') }}"
                            class="group flex flex-col items-start justify-between gap-3 rounded-xl border border-slate-800/60 bg-gray-900/70 px-4 py-3 text-sm text-slate-100 transition hover:border-emerald-400/60 sm:flex-row sm:items-center">
                            <div>
                                <p class="font-semibold text-white">User</p>
                                <p class="text-xs text-slate-400/80">Kelola akses & role.</p>
                            </div>
                            <i class="fa-solid fa-users text-xs text-slate-300 group-hover:text-emerald-300"></i>
                        </a>
                        <a href="{{ route('profile.show') }}"
                            class="group flex flex-col items-start justify-between gap-3 rounded-xl border border-slate-800/60 bg-gray-900/70 px-4 py-3 text-sm text-slate-100 transition hover:border-emerald-400/60 sm:flex-row sm:items-center">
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
                <div class="rounded-2xl border border-slate-800/60 bg-gray-950/85 p-4 sm:p-6 shadow-xl">
                    <div class="flex items-center justify-between gap-3">
                        <div>
                            <h3 class="text-lg font-semibold text-white">Knowledge Status</h3>
                            <p class="text-sm text-slate-300/80">Perbandingan Published vs Draft.</p>
                        </div>
                        <span class="text-xs text-slate-400/70">Toast UI Chart</span>
                    </div>
                    <div class="mt-4 rounded-xl border border-slate-800/60 bg-gray-100/70 p-2 sm:p-3">
                        <div id="knowledge-chart" data-published="{{ $stats['published'] ?? 0 }}"
                            data-draft="{{ $stats['draft'] ?? 0 }}" class="w-full min-h-56 sm:min-h-65 rounded"></div>
                    </div>
                </div>

                <div class="rounded-2xl border border-slate-800/60 bg-gray-950/85 p-4 sm:p-6 shadow-xl">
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
                    class="rounded-2xl border border-slate-800/60 bg-gradient-to-br from-gray-950 via-gray-900 to-slate-900 p-4 sm:p-6 shadow-xl">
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
