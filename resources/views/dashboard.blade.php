@extends('layouts.app')

@section('title', 'Dashboard')
@section('page_title', 'Dashboard')

@section('content')
    <div class="grid gap-6 xl:grid-cols-3">
        <div class="xl:col-span-2 space-y-4">
            <div class="rounded-2xl border border-slate-800/60 bg-gray-950/80 p-6 shadow-xl">
                <div class="flex flex-col gap-3 md:flex-row md:items-center md:justify-between">
                    <div>
                        <p class="text-sm text-slate-300/80">Halo,</p>
                        <h2 class="text-2xl font-semibold text-white">{{ $user->name ?? 'Pengguna' }}</h2>
                        <p class="mt-2 text-sm text-slate-200/80">Selamat datang kembali di Bias23 Backpanel.</p>
                    </div>
                    <div class="flex flex-wrap gap-3">
                        <span
                            class="rounded-full bg-emerald-500/15 px-3 py-1 text-xs text-emerald-200 border border-emerald-500/30">
                            Status: Aktif
                        </span>
                        <span class="rounded-full bg-cyan-500/15 px-3 py-1 text-xs text-cyan-200 border border-cyan-500/30">
                            Role: {{ $user->role ?? 'Admin' }}
                        </span>
                    </div>
                </div>

                <div class="mt-6 grid gap-4 sm:grid-cols-2 lg:grid-cols-3">
                    <div class="rounded-xl border border-slate-800/60 bg-gray-900/70 p-4">
                        <p class="text-xs uppercase tracking-wide text-slate-300/70">Total User</p>
                        <p class="mt-2 text-2xl font-semibold text-white">-</p>
                        <p class="text-[11px] text-slate-400/80">Isi dengan metrik aktual.</p>
                    </div>
                    <div class="rounded-xl border border-slate-800/60 bg-gray-900/70 p-4">
                        <p class="text-xs uppercase tracking-wide text-slate-300/70">Aktivitas</p>
                        <p class="mt-2 text-2xl font-semibold text-white">-</p>
                        <p class="text-[11px] text-slate-400/80">Sinkronkan dengan log.</p>
                    </div>
                    <div class="rounded-xl border border-slate-800/60 bg-gray-900/70 p-4">
                        <p class="text-xs uppercase tracking-wide text-slate-300/70">Notifikasi</p>
                        <p class="mt-2 text-2xl font-semibold text-white">-</p>
                        <p class="text-[11px] text-slate-400/80">Hubungkan ke alert.</p>
                    </div>
                </div>
            </div>

            <div class="rounded-2xl border border-slate-800/60 bg-gray-950/80 p-6 shadow-xl">
                <div class="flex items-center justify-between gap-3">
                    <div>
                        <h3 class="text-lg font-semibold text-white">Aktivitas Terbaru</h3>
                        <p class="text-sm text-slate-300/80">Tampilkan log atau update terakhir.</p>
                    </div>
                    <span class="rounded-full bg-slate-800/70 px-3 py-1 text-xs text-slate-200 border border-slate-700/70">
                        Placeholder
                    </span>
                </div>
                <div class="mt-4 grid gap-3 md:grid-cols-2">
                    <div class="rounded-xl border border-slate-800/60 bg-gray-900/70 p-4">
                        <p class="text-sm font-semibold text-white">Tidak ada data</p>
                        <p class="text-xs text-slate-400/80">Integrasikan dengan sumber log.</p>
                    </div>
                    <div class="rounded-xl border border-slate-800/60 bg-gray-900/70 p-4">
                        <p class="text-sm font-semibold text-white">Tidak ada data</p>
                        <p class="text-xs text-slate-400/80">Atur list aktivitas di sini.</p>
                    </div>
                </div>
            </div>
        </div>

        <div class="space-y-4">
            <div class="rounded-2xl border border-slate-800/60 bg-gray-950/80 p-6 shadow-xl">
                <h3 class="text-sm font-semibold uppercase tracking-wide text-slate-300/80">Quick Links</h3>
                <div class="mt-3 space-y-2">
                    <a href="{{ route('users.index') }}"
                        class="flex items-center justify-between rounded-xl border border-slate-800/60 bg-gray-900/70 px-3 py-2 text-sm text-slate-100 transition hover:border-emerald-400/60">
                        <span>Kelola User</span>
                        <i class="fa-solid fa-chevron-right text-xs"></i>
                    </a>
                    <a href="{{ route('profile.show') }}"
                        class="flex items-center justify-between rounded-xl border border-slate-800/60 bg-gray-900/70 px-3 py-2 text-sm text-slate-100 transition hover:border-emerald-400/60">
                        <span>Profil</span>
                        <i class="fa-solid fa-chevron-right text-xs"></i>
                    </a>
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
@endsection
