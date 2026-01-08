@extends('layouts.app')

@section('title', 'API Key')
@section('page_title', 'API Key')

@section('content')
    <x-page-header title="API Key" subtitle="Kelola akses API" theme="carbon">
        <x-slot name="actions">
            <a href="{{ route('api.create') }}"
                class="inline-flex w-full items-center justify-center gap-2 rounded-lg bg-gradient-to-r from-cyan-500 via-emerald-500 to-sky-500 px-4 py-2 text-sm font-semibold text-white shadow-lg shadow-emerald-500/25 transition hover:shadow-cyan-500/40 sm:w-auto">
                <i class="fa-solid fa-plus text-xs"></i>
                <span class="hidden md:block">Tambah API Key</span>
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
                    <p class="text-xs uppercase tracking-wide text-slate-300/70">Total Key</p>
                    <p class="mt-2 text-2xl font-semibold text-white">{{ $stats['total'] }}</p>
                </div>
                <div class="rounded-xl border border-slate-800/60 bg-gray-900/70 p-4">
                    <p class="text-xs uppercase tracking-wide text-slate-300/70">Aktif</p>
                    <p class="mt-2 text-2xl font-semibold text-white">{{ $stats['active'] }}</p>
                </div>
                <div class="rounded-xl border border-slate-800/60 bg-gray-900/70 p-4">
                    <p class="text-xs uppercase tracking-wide text-slate-300/70">Nonaktif</p>
                    <p class="mt-2 text-2xl font-semibold text-white">{{ $stats['inactive'] }}</p>
                </div>
            </div>
        </div>

        <div class="rounded-2xl border border-slate-800/60 bg-gray-950/80 p-4 sm:p-6 shadow-xl">
            <div class="space-y-3 sm:hidden">
                @forelse ($apiKeys as $apiKey)
                    @php
                        $key = $apiKey->api_key ?? '';
                        $masked = strlen($key) > 8 ? substr($key, 0, 4) . '****' . substr($key, -4) : $key;
                    @endphp
                    <div class="rounded-xl border border-slate-800/60 bg-gray-900/70 p-4">
                        <div class="flex items-center justify-between gap-3">
                            <div class="min-w-0">
                                <p class="text-sm font-semibold text-white truncate">{{ $apiKey->name }}</p>
                                <p class="text-[11px] text-slate-400/80 font-mono" data-api-key-value
                                    data-masked="{{ $masked }}" data-full="{{ $key }}">
                                    {{ $masked }}
                                </p>
                            </div>
                            @if ($apiKey->is_active)
                                <span
                                    class="shrink-0 rounded-full bg-emerald-500/15 px-3 py-1 text-[11px] font-semibold text-emerald-200 border border-emerald-400/50">Aktif</span>
                            @else
                                <span
                                    class="shrink-0 rounded-full bg-slate-800/70 px-3 py-1 text-[11px] font-semibold text-slate-200/90 border border-slate-700/70">Nonaktif</span>
                            @endif
                        </div>
                        <div class="mt-3 flex items-center justify-between gap-2">
                            <button type="button" data-api-key-toggle
                                class="inline-flex items-center gap-2 rounded-lg border border-slate-700/70 bg-gray-900/70 px-2 py-1.5 text-[11px] font-semibold text-white transition hover:border-emerald-400/70 hover:text-white">
                                <i class="fa-regular fa-eye text-[11px]"></i>
                                Show
                            </button>
                            <form method="POST" action="{{ route('api.destroy', $apiKey) }}" data-confirm
                                data-confirm-message="Hapus API Key ini?">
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
                        Belum ada API Key.
                    </div>
                @endforelse
            </div>

            <div class="hidden overflow-x-auto sm:block">
                <table class="min-w-full divide-y divide-slate-800/60 text-sm text-slate-100">
                    <thead class="bg-gray-900/70 text-xs uppercase tracking-wide text-slate-300/80">
                        <tr>
                            <th class="px-4 py-3 text-left">Nama</th>
                            <th class="px-4 py-3 text-left">Key</th>
                            <th class="px-4 py-3 text-left">Status</th>
                            <th class="px-4 py-3 text-left">Terakhir Dipakai</th>
                            <th class="px-4 py-3 text-left">Expired</th>
                            <th class="px-4 py-3 text-right">Aksi</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-800/60">
                        @forelse ($apiKeys as $apiKey)
                            @php
                                $key = $apiKey->api_key ?? '';
                                $masked = strlen($key) > 8 ? substr($key, 0, 4) . '****' . substr($key, -4) : $key;
                            @endphp
                            <tr class="hover:bg-emerald-500/5 transition">
                                <td class="px-4 py-3 font-semibold text-white">{{ $apiKey->name }}</td>
                                <td class="px-4 py-3 text-slate-200/80 font-mono text-xs">
                                    <span data-api-key-value data-masked="{{ $masked }}"
                                        data-full="{{ $key }}">{{ $masked }}</span>
                                    <button type="button" data-api-key-toggle class="pl-2 text-[11px]">
                                        <i class="fa-regular fa-eye text-[11px]"></i>
                                    </button>
                                </td>
                                <td class="px-4 py-3">
                                    @if ($apiKey->is_active)
                                        <span
                                            class="rounded-full bg-emerald-500/15 px-3 py-1 text-xs font-semibold text-emerald-200 border border-emerald-400/50">Aktif</span>
                                    @else
                                        <span
                                            class="rounded-full bg-slate-800/70 px-3 py-1 text-xs font-semibold text-slate-200/90 border border-slate-700/70">Nonaktif</span>
                                    @endif
                                </td>
                                <td class="px-4 py-3 text-slate-200/80">
                                    {{ optional($apiKey->last_used_at)->format('d M Y H:i') ?? '-' }}
                                </td>
                                <td class="px-4 py-3 text-slate-200/80">
                                    {{ optional($apiKey->expires_at)->format('d M Y H:i') ?? '-' }}
                                </td>
                                <td class="px-4 py-3 text-right">
                                    <div class="flex flex-wrap items-center justify-end gap-2">
                                        <form method="POST" action="{{ route('api.destroy', $apiKey) }}" data-confirm
                                            data-confirm-message="Hapus API Key ini?">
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
                                <td colspan="6" class="px-4 py-6 text-center text-slate-300/70">Belum ada API Key.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
            <div class="mt-4">
                {{ $apiKeys->links() }}
            </div>
        </div>
    </div>
@endsection

@push('scripts')
    <script>
        document.addEventListener('DOMContentLoaded', () => {
            document.querySelectorAll('[data-api-key-toggle]').forEach((button) => {
                button.addEventListener('click', () => {
                    const container = button.closest('tr, .rounded-xl');
                    const value = container ? container.querySelector('[data-api-key-value]') :
                        null;
                    if (!value) return;

                    const isMasked = value.textContent.trim() === value.dataset.masked;
                    value.textContent = isMasked ? value.dataset.full : value.dataset.masked;
                    button.innerHTML = isMasked ?
                        '<i class="fa-regular fa-eye-slash text-[11px]"></i>' :
                        '<i class="fa-regular fa-eye text-[11px]"></i>';
                });
            });
        });
    </script>
@endpush
