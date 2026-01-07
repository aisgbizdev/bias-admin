@extends('layouts.app')

@section('title', 'User')
@section('page_title', 'User')

@section('content')
    <x-page-header title="Daftar User" subtitle="Kelola data user" theme="carbon">
        <x-slot name="actions">
            <a href="{{ route('users.create') }}"
                class="inline-flex w-full items-center justify-center gap-2 rounded-lg bg-gradient-to-r from-cyan-500 via-emerald-500 to-sky-500 px-4 py-2 text-sm font-semibold text-white shadow-lg shadow-emerald-500/25 transition hover:shadow-cyan-500/40 sm:w-auto">
                <i class="fa-solid fa-plus text-xs"></i>
                <span class="hidden md:block">Tambah User</span>
            </a>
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
                    <p class="text-xs uppercase tracking-wide text-slate-300/70">Total User</p>
                    <p class="mt-2 text-2xl font-semibold text-white">{{ $users->total() }}</p>
                </div>
                <div class="rounded-xl border border-slate-800/60 bg-gray-900/70 p-4">
                    <p class="text-xs uppercase tracking-wide text-slate-300/70">Halaman</p>
                    <p class="mt-2 text-2xl font-semibold text-white">{{ $users->currentPage() }} / {{ $users->lastPage() }}
                    </p>
                </div>
                <div class="rounded-xl border border-slate-800/60 bg-gray-900/70 p-4">
                    <p class="text-xs uppercase tracking-wide text-slate-300/70">Per halaman</p>
                    <p class="mt-2 text-2xl font-semibold text-white">{{ $users->perPage() }}</p>
                </div>
            </div>
        </div>

        <div class="rounded-2xl border border-slate-800/60 bg-gray-950/80 p-4 sm:p-6 shadow-xl">
            <div class="space-y-3 sm:hidden">
                @forelse ($users as $user)
                    <div class="rounded-xl border border-slate-800/60 bg-gray-900/70 p-4">
                        <div class="flex items-center justify-between gap-3">
                            <div class="min-w-0">
                                <p class="text-sm font-semibold text-white truncate">{{ $user->name }}</p>
                                <p class="text-[11px] text-slate-400/80">{{ $user->email }}</p>
                            </div>
                            <span
                                class="shrink-0 rounded-full bg-slate-800/70 px-3 py-1 text-[11px] font-semibold text-emerald-200">
                                {{ $user->role ?? 'User' }}
                            </span>
                        </div>
                        <div class="mt-3 flex gap-2 w-full">
                            <a href="{{ route('users.edit', $user) }}"
                                class="inline-flex w-full items-center gap-2 rounded-lg border border-slate-700/70 bg-gray-900/70 px-2 py-1.5 text-[11px] font-semibold text-white transition hover:border-emerald-400/70 hover:text-white">
                                <i class="fa-solid fa-pen text-[11px]"></i>
                                Edit
                            </a>
                            <form method="POST" action="{{ route('users.destroy', $user) }}" data-confirm
                                data-confirm-message="Hapus user ini?" class="w-full">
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
                        Belum ada data user.
                    </div>
                @endforelse
            </div>

            <div class="hidden overflow-x-auto sm:block">
                <table class="min-w-full divide-y divide-slate-800/60 text-sm text-slate-100">
                    <thead class="bg-gray-900/70 text-xs uppercase tracking-wide text-slate-300/80">
                        <tr>
                            <th class="px-4 py-3 text-left">Nama</th>
                            <th class="px-4 py-3 text-left">Email</th>
                            <th class="px-4 py-3 text-left">Role</th>
                            <th class="px-4 py-3 text-right">Aksi</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-800/60">
                        @forelse ($users as $user)
                            <tr class="hover:bg-emerald-500/5 transition">
                                <td class="px-4 py-3 font-semibold text-white">{{ $user->name }}</td>
                                <td class="px-4 py-3 text-slate-200/80">{{ $user->email }}</td>
                                <td class="px-4 py-3">
                                    <span
                                        class="rounded-full bg-slate-800/70 px-3 py-1 text-xs font-semibold text-emerald-200">
                                        {{ $user->role ?? 'User' }}
                                    </span>
                                </td>
                                <td class="px-4 py-3 text-right">
                                    <div class="flex flex-wrap items-center justify-end gap-2">
                                        <a href="{{ route('users.edit', $user) }}"
                                            class="inline-flex items-center gap-2 rounded-lg border border-slate-700/70 bg-gray-900/70 px-2 py-1.5 text-[11px] font-semibold text-white transition hover:border-emerald-400/70 hover:text-white sm:px-3 sm:py-2 sm:text-xs">
                                            <i class="fa-solid fa-pen text-[11px]"></i>
                                            Edit
                                        </a>
                                        <form method="POST" action="{{ route('users.destroy', $user) }}" data-confirm
                                            data-confirm-message="Hapus user ini?">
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
                                <td colspan="4" class="px-4 py-6 text-center text-slate-300/70">Belum ada data user.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
            <div class="mt-4">
                {{ $users->links() }}
            </div>
        </div>
    </div>
@endsection
