@extends('layouts.app')

@section('title', 'Tambah User')
@section('page_title', 'Tambah User')

@section('content')
    <x-page-header title="Create User" subtitle="Masukkan data user baru" :back-route="route('users.index')"
        back-label="Kembali" theme="carbon" />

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

        <form class="space-y-4" method="POST" action="{{ route('users.store') }}">
            @csrf
            <div class="grid gap-4 md:grid-cols-2">
                <div class="space-y-2">
                    <label for="name" class="text-sm text-rose-100/90">Nama Lengkap</label>
                    <input id="name" name="name" type="text" value="{{ old('name') }}"
                        class="w-full rounded-lg border border-slate-800/70 bg-gray-900/70 px-4 py-3 text-slate-50 placeholder-slate-300/60 outline-none focus:border-emerald-400 focus:ring-2 focus:ring-emerald-400/30"
                        placeholder="Nama user" required />
                </div>
                <div class="space-y-2">
                    <label for="email" class="text-sm text-rose-100/90">Email</label>
                    <input id="email" name="email" type="email" value="{{ old('email') }}"
                        class="w-full rounded-lg border border-slate-800/70 bg-gray-900/70 px-4 py-3 text-slate-50 placeholder-slate-300/60 outline-none focus:border-emerald-400 focus:ring-2 focus:ring-emerald-400/30"
                        placeholder="user@example.com" required />
                </div>
            </div>
            <div class="grid gap-4 md:grid-cols-2">
                <div class="space-y-2">
                    <label for="role" class="text-sm text-rose-100/90">Role</label>
                    <select id="role" name="role"
                        class="w-full rounded-lg border border-slate-800/70 bg-gray-900/70 px-4 py-3 text-slate-50 outline-none focus:border-emerald-400 focus:ring-2 focus:ring-emerald-400/30"
                        required>
                        @foreach ($roles as $role)
                            <option value="{{ $role }}" @selected(old('role', 'Admin') === $role)>{{ $role }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="space-y-2">
                    <label for="password" class="text-sm text-rose-100/90">Password</label>
                    <input id="password" name="password" type="password"
                        class="w-full rounded-lg border border-slate-800/70 bg-gray-900/70 px-4 py-3 text-slate-50 placeholder-slate-300/60 outline-none focus:border-emerald-400 focus:ring-2 focus:ring-emerald-400/30"
                        placeholder="Minimal 8 karakter" required />
                </div>
                <div class="space-y-2">
                    <label for="password_confirmation" class="text-sm text-rose-100/90">Konfirmasi Password</label>
                    <input id="password_confirmation" name="password_confirmation" type="password"
                        class="w-full rounded-lg border border-slate-800/70 bg-gray-900/70 px-4 py-3 text-slate-50 placeholder-slate-300/60 outline-none focus:border-emerald-400 focus:ring-2 focus:ring-emerald-400/30"
                        placeholder="Ulangi password" required />
                </div>
            </div>
            <div class="flex justify-end">
                <button type="submit"
                    class="inline-flex w-full items-center justify-center gap-2 rounded-lg bg-gradient-to-r from-cyan-500 via-emerald-500 to-sky-500 px-5 py-3 text-sm font-semibold text-white shadow-lg shadow-emerald-500/25 transition hover:shadow-cyan-500/40 sm:w-auto">
                    Simpan User
                </button>
            </div>
        </form>
    </div>
@endsection
