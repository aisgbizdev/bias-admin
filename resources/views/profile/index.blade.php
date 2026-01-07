@extends('layouts.app')

@section('title', 'Profil')
@section('page_title', 'Profil')

@section('content')
    @php
        $initials = 'BP';
        if (!empty($user->name)) {
            $nameParts = preg_split('/\s+/', trim($user->name));
            if (count($nameParts) >= 2) {
                $initials = strtoupper(substr($nameParts[0], 0, 1) . substr($nameParts[1], 0, 1));
            } else {
                $initials = strtoupper(substr($nameParts[0], 0, 2));
            }
        }
    @endphp

    <div class="grid gap-6 lg:grid-cols-3">
        <div class="space-y-4">
            <div
                class="rounded-2xl border border-violet-800/60 bg-gradient-to-br from-violet-900/80 to-rose-900/70 p-4 sm:p-6 shadow-xl">
                <div class="flex items-center gap-4">
                    <span
                        class="inline-flex h-14 w-14 items-center justify-center rounded-full bg-linear-to-br from-violet-500 to-rose-400 text-lg font-semibold text-white">
                        {{ $initials }}
                    </span>
                    <div>
                        <p class="text-sm text-rose-200/80">Masuk sebagai</p>
                        <h2 class="text-xl font-semibold text-rose-50">{{ $user->name }}</h2>
                        <p class="text-xs text-rose-200/70">{{ $user->email }}</p>
                    </div>
                </div>
                <div class="mt-6 grid grid-cols-2 gap-3">
                    <div class="rounded-xl border border-violet-800/60 bg-violet-900/60 p-4">
                        <p class="text-xs text-rose-200/70">Role</p>
                        <p class="mt-2 text-lg font-semibold text-rose-50">{{ $user->role ?? 'User' }}</p>
                    </div>
                    <div class="rounded-xl border border-violet-800/60 bg-violet-900/60 p-4">
                        <p class="text-xs text-rose-200/70">Status</p>
                        <p class="mt-2 text-lg font-semibold text-rose-50">Aktif</p>
                    </div>
                </div>
            </div>

            <div class="rounded-2xl border border-violet-800/60 bg-violet-950/80 p-4 sm:p-5 shadow-xl">
                <h3 class="text-sm font-semibold uppercase tracking-wide text-rose-200/80">Keamanan</h3>
                <ul class="mt-3 space-y-2 text-sm text-rose-100/80">
                    <li class="flex items-center gap-2">
                        <span class="h-2 w-2 rounded-full bg-emerald-400"></span>
                        Sandi minimal 8 karakter
                    </li>
                    <li class="flex items-center gap-2">
                        <span class="h-2 w-2 rounded-full bg-emerald-400"></span>
                        Gunakan kombinasi huruf dan angka
                    </li>
                    <li class="flex items-center gap-2">
                        <span class="h-2 w-2 rounded-full bg-emerald-400"></span>
                        Jangan bagikan kredensial Anda
                    </li>
                </ul>
            </div>
        </div>

        <div class="lg:col-span-2 space-y-6">
            <div
                class="rounded-2xl border border-violet-800/60 bg-violet-950/80 p-4 sm:p-6 shadow-xl flex flex-col gap-6 md:flex-row md:items-center md:justify-between">
                <div>
                    <p class="text-sm text-rose-200/80">Kelola akun Anda</p>
                    <h3 class="text-xl font-semibold text-rose-50">Data profil dan keamanan</h3>
                </div>
                <div class="flex flex-wrap gap-3">
                    <a href="{{ route('profile.edit') }}"
                        class="inline-flex w-full items-center justify-center gap-2 rounded-lg border border-violet-700/70 bg-violet-900/70 px-4 py-2 text-sm font-semibold text-rose-50 transition hover:border-rose-400/70 hover:text-white sm:w-auto">
                        <i class="fa-solid fa-user-pen text-xs"></i>
                        Ubah data diri
                    </a>
                    <a href="{{ route('profile.password.edit') }}"
                        class="inline-flex w-full items-center justify-center gap-2 rounded-lg bg-gradient-to-r from-amber-500 via-fuchsia-500 to-rose-500 px-4 py-2 text-sm font-semibold text-white shadow-lg shadow-rose-500/25 transition hover:shadow-fuchsia-500/30 sm:w-auto">
                        <i class="fa-solid fa-key text-xs"></i>
                        Ubah password
                    </a>
                </div>
            </div>

            <div class="rounded-2xl border border-violet-800/60 bg-violet-950/80 p-4 sm:p-6 shadow-xl">
                <div class="flex items-start justify-between gap-3">
                    <div>
                        <h3 class="text-lg font-semibold text-rose-50">Data Profil</h3>
                        <p class="text-sm text-rose-200/80">Ringkasan informasi akun yang tersimpan.</p>
                    </div>
                    <span class="rounded-full bg-rose-500/20 px-3 py-1 text-xs text-center font-medium text-rose-100">Data
                        terkini</span>
                </div>

                <div class="mt-6 grid gap-4 md:grid-cols-2">
                    <div class="rounded-xl border border-violet-800/60 bg-violet-900/60 p-4 space-y-1">
                        <p class="text-xs uppercase tracking-wide text-rose-200/70">Nama Lengkap</p>
                        <p class="text-lg font-semibold text-rose-50">{{ $user->name }}</p>
                    </div>
                    <div class="rounded-xl border border-violet-800/60 bg-violet-900/60 p-4 space-y-1">
                        <p class="text-xs uppercase tracking-wide text-rose-200/70">Email</p>
                        <p class="text-lg font-semibold text-rose-50">{{ $user->email }}</p>
                    </div>
                    <div class="rounded-xl border border-violet-800/60 bg-violet-900/60 p-4 space-y-1">
                        <p class="text-xs uppercase tracking-wide text-rose-200/70">Role</p>
                        <p class="text-lg font-semibold text-rose-50">{{ $user->role ?? 'User' }}</p>
                    </div>
                    <div class="rounded-xl border border-violet-800/60 bg-violet-900/60 p-4 space-y-1">
                        <p class="text-xs uppercase tracking-wide text-rose-200/70">Status</p>
                        <p class="text-lg font-semibold text-emerald-300">Aktif</p>
                    </div>
                    @if ($user->created_at)
                        <div class="rounded-xl border border-violet-800/60 bg-violet-900/60 p-4 space-y-1 md:col-span-2">
                            <p class="text-xs uppercase tracking-wide text-rose-200/70">Terdaftar sejak</p>
                            <p class="text-lg font-semibold text-rose-50">{{ $user->created_at->format('d M Y, H:i') }}</p>
                        </div>
                    @endif
                </div>
            </div>
        </div>
    </div>
@endsection
