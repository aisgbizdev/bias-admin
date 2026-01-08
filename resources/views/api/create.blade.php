@extends('layouts.app')

@section('title', 'Tambah API Key')
@section('page_title', 'Tambah API Key')

@section('content')
    <x-page-header title="Create API Key" subtitle="Buat API key baru" :back-route="route('api.index')" back-label="Kembali"
        theme="carbon" />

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

        <form class="space-y-4" method="POST" action="{{ route('api.store') }}">
            @csrf
            <div class="grid gap-4 md:grid-cols-2">
                <div class="space-y-2">
                    <label for="name" class="text-sm text-rose-100/90">Nama</label>
                    <input id="name" name="name" type="text" value="{{ old('name') }}"
                        class="w-full rounded-lg border border-slate-800/70 bg-gray-900/70 px-4 py-3 text-slate-50 placeholder-slate-300/60 outline-none focus:border-emerald-400 focus:ring-2 focus:ring-emerald-400/30"
                        placeholder="Nama API Key" required />
                </div>
                <div class="space-y-2">
                    <label for="expires_at" class="text-sm text-rose-100/90">Expired (opsional)</label>
                    <input id="expires_at" name="expires_at" type="datetime-local" value="{{ old('expires_at') }}"
                        class="w-full rounded-lg border border-slate-800/70 bg-gray-900/70 px-4 py-3 text-slate-50 placeholder-slate-300/60 outline-none focus:border-emerald-400 focus:ring-2 focus:ring-emerald-400/30" />
                </div>
            </div>
            <div class="grid gap-4 md:grid-cols-2">
                <div class="space-y-2">
                    <label class="text-sm text-rose-100/90">Status</label>
                    <label class="flex items-center gap-3 rounded-lg border border-slate-800/70 bg-gray-900/70 px-4 py-3">
                        <input type="checkbox" name="is_active" value="1" @checked(old('is_active', true))
                            class="h-4 w-4 rounded border-slate-700 bg-gray-900 text-emerald-500 focus:ring-emerald-400" />
                        <span class="text-sm text-slate-200">Aktif</span>
                    </label>
                </div>
            </div>
            <div class="flex justify-end">
                <button type="submit"
                    class="inline-flex w-full items-center justify-center gap-2 rounded-lg bg-gradient-to-r from-cyan-500 via-emerald-500 to-sky-500 px-5 py-3 text-sm font-semibold text-white shadow-lg shadow-emerald-500/25 transition hover:shadow-cyan-500/40 sm:w-auto">
                    Simpan API Key
                </button>
            </div>
        </form>
    </div>
@endsection
