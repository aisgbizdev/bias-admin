<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <title>@yield('title') - BiAS 23</title>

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

<body class="min-h-screen bg-gray-900 text-rose-50 @yield('body_class')">
    <div
        class="pointer-events-none fixed inset-0 bg-[radial-gradient(circle_at_20%_20%,rgba(14,165,233,0.12),transparent_35%),radial-gradient(circle_at_80%_10%,rgba(34,197,94,0.12),transparent_30%)]">
    </div>
    @include('layouts.navigation')
    <div class="relative min-h-screen flex">
        @yield('sidebar')
        <div class="flex flex-1 flex-col">
            @yield('topbar')
            <main class="flex-1 px-4 py-6 sm:px-6 lg:px-8 sm:py-8">
                @yield('content')
            </main>
        </div>
    </div>
    @stack('scripts')
</body>

</html>
