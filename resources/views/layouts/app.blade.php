<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <title>@yield('title') - BiAS²³ Pro</title>

    <link rel="icon" type="image/png" href="/favicon/favicon-96x96.png" sizes="96x96" />
    <link rel="icon" type="image/svg+xml" href="/favicon/favicon.svg" />
    <link rel="shortcut icon" href="/favicon/favicon.ico" />
    <link rel="apple-touch-icon" sizes="180x180" href="/favicon/apple-touch-icon.png" />
    <meta name="apple-mobile-web-app-title" content="BiAS 23" />
    <link rel="manifest" href="/favicon/site.webmanifest" />

    <link rel="preconnect" href="https://fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=instrument-sans:400,500,600" rel="stylesheet" />
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    @stack('head')
</head>

<body class="min-h-screen bg-[#0f1114] text-rose-50 overflow-x-hidden @yield('body_class')">
    <div
        class="pointer-events-none fixed inset-0 bg-[radial-gradient(circle_at_15%_20%,rgba(148,163,184,0.12),transparent_40%),radial-gradient(circle_at_85%_15%,rgba(148,163,184,0.08),transparent_35%)] opacity-60">
    </div>
    @include('layouts.navigation')
    <div class="relative min-h-screen flex min-w-0">
        @yield('sidebar')
        <div class="flex min-w-0 flex-1 flex-col">
            @yield('topbar')
            <main class="min-w-0 flex-1 w-full px-4 py-6 sm:px-6 lg:px-8 sm:py-8">
                @yield('content')
            </main>
        </div>
    </div>
    <div id="confirm-modal" class="fixed inset-0 z-[60] hidden flex items-center justify-center p-4">
        <div id="confirm-overlay" class="absolute inset-0 bg-black/70 backdrop-blur-sm"></div>
        <div class="relative z-10 w-full max-w-md rounded-2xl border border-slate-800/70 bg-gray-950/95 p-6 shadow-2xl">
            <div class="flex items-start justify-between gap-3">
                <div>
                    <p class="text-lg font-semibold text-white">Konfirmasi</p>
                    <p id="confirm-message" class="text-sm text-slate-300/80">Anda yakin ingin melanjutkan?</p>
                </div>
                <button type="button" data-confirm-cancel
                    class="rounded-full border border-slate-700/70 bg-gray-900/70 p-2 text-slate-200/90 transition hover:border-rose-400/60 hover:text-white">
                    <i class="fa-solid fa-xmark text-sm"></i>
                </button>
            </div>
            <div class="mt-6 flex items-center justify-end gap-2">
                <button type="button" data-confirm-cancel
                    class="inline-flex items-center gap-2 rounded-lg border border-slate-700/70 bg-gray-900/70 px-4 py-2 text-sm font-semibold text-slate-100 transition hover:border-slate-500/80">
                    Batal
                </button>
                <button type="button" data-confirm-accept
                    class="inline-flex items-center gap-2 rounded-lg bg-linear-to-r from-rose-500 via-amber-500 to-rose-600 px-5 py-2 text-sm font-semibold text-white shadow-lg shadow-rose-500/25 transition hover:shadow-amber-500/40">
                    Ya, hapus
                </button>
            </div>
        </div>
    </div>
    @stack('scripts')
</body>

</html>
