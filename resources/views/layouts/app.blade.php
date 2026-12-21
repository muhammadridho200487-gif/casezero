<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>CaseZero</title>

    <link rel="preconnect" href="https://fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=figtree:400,500,600,700&display=swap"
          rel="stylesheet">

    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>

<body class="font-sans antialiased">
    <div class="min-h-screen bg-[#0B111B] text-[#E8EDF4] lg:flex">

        @include('layouts.navigation')

        <main class="min-w-0 flex-1">
            @isset($header)
                <header class="border-b border-[#29374A] bg-[#111B29] px-4 py-5 md:px-8">
                    {{ $header }}
                </header>
            @endisset

            <div class="p-4 md:p-6 lg:p-8">
                {{ $slot }}
            </div>
        </main>

    </div>
</body>
</html>