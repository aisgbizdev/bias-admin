@extends('layouts.guest')

@section('title', 'Login')

@section('content')
    <div class="w-full max-w-md">
        <div class="bg-violet-950/70 border border-violet-800/60 rounded-2xl shadow-2xl p-6 sm:p-8 backdrop-blur">
            <div class="flex flex-col gap-3 sm:flex-row sm:items-center sm:justify-between mb-6">
                <div>
                    <p class="text-sm text-rose-200/80">Selamat datang</p>
                    <h1 class="text-2xl font-semibold text-rose-50">Masuk ke Panel</h1>
                </div>
                <span
                    class="inline-flex h-10 w-10 items-center justify-center rounded-full bg-gradient-to-br from-violet-500 to-rose-400 text-white font-semibold">
                    BP
                </span>
            </div>

            @if ($errors->any())
                <div class="mb-4 rounded-xl border border-rose-500/40 bg-rose-500/15 px-4 py-3 text-sm text-rose-100">
                    <ul class="list-disc list-inside space-y-1">
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            <form method="POST" action="{{ route('login.attempt') }}" class="space-y-4">
                @csrf
                <div class="space-y-2">
                    <label for="email" class="text-sm text-rose-100/90">Email</label>
                    <input type="email" name="email" id="email" value="{{ old('email') }}" required autofocus
                        class="w-full rounded-lg border border-violet-800/70 bg-violet-950/70 px-4 py-3 text-rose-50 placeholder-rose-200/60 outline-none focus:border-rose-400 focus:ring-2 focus:ring-rose-400/40"
                        placeholder="you@example.com" />
                </div>

                <div class="space-y-2">
                    <label for="password" class="text-sm text-rose-100/90">Password</label>
                    <input type="password" name="password" id="password" required
                        class="w-full rounded-lg border border-violet-800/70 bg-violet-950/70 px-4 py-3 text-rose-50 placeholder-rose-200/60 outline-none focus:border-rose-400 focus:ring-2 focus:ring-rose-400/40"
                        placeholder="••••••••" />
                </div>

                <div class="flex items-center justify-between text-sm">
                    <label class="inline-flex items-center gap-2 text-rose-100/90">
                        <input type="checkbox" name="remember"
                            class="h-4 w-4 rounded border-violet-800 bg-violet-900 text-rose-400 focus:ring-rose-400/40"
                            {{ old('remember') ? 'checked' : '' }} />
                        Ingat saya
                    </label>
                </div>

                <button type="submit"
                    class="w-full rounded-lg bg-gradient-to-r from-violet-500 via-fuchsia-500 to-rose-500 px-4 py-3 text-center text-sm font-semibold text-white shadow-lg shadow-rose-500/25 transition hover:shadow-fuchsia-500/30 focus:outline-none focus:ring-2 focus:ring-rose-300/60">
                    Masuk
                </button>
            </form>
        </div>
        <p class="mt-4 text-center text-xs text-rose-200/80">© {{ date('Y') }} {{ config('app.name') }}</p>
    </div>
@endsection
