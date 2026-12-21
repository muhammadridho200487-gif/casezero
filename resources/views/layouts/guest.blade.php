<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>CaseZero | Investigation Archive</title>

    <link rel="preconnect" href="https://fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=figtree:400,500,600,700"
          rel="stylesheet" />

    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>

<body class="font-sans antialiased bg-[#111923] text-[#f1ede4]">

    <div class="min-h-screen flex flex-col items-center
                justify-center px-4 py-10 relative overflow-hidden">

        <!-- Decorative Background -->
        <div class="absolute inset-0 pointer-events-none"
             style="background: radial-gradient(ellipse at top,
             rgba(198,170,112,0.10), transparent 55%);">
        </div>

        <!-- CaseZero Branding -->
        <div class="relative z-10 text-center mb-8">

            <a href="/" class="inline-flex flex-col items-center">

                <div class="w-16 h-16 flex items-center justify-center
                            border border-[#c6aa70] rounded-lg
                            bg-[#172330] text-[#c6aa70]
                            font-serif text-2xl font-bold">
                    CZ
                </div>

                <h1 class="mt-4 font-serif text-3xl
                           tracking-widest text-[#f1ede4]">
                    CASEZERO
                </h1>

                <p class="mt-2 text-xs uppercase tracking-[0.25em]
                          text-[#c6aa70]">
                    Investigation Archive
                </p>

            </a>

        </div>

        <!-- Guest Content -->
        <main class="relative z-10 w-full max-w-md
                     bg-[#172330] border border-[#304052]
                     rounded-xl shadow-2xl overflow-hidden">

            <div class="h-1 bg-[#c6aa70]"></div>

            <div class="p-6 sm:p-8">
                {{ $slot }}
            </div>

        </main>

        <!-- Footer -->
        <footer class="relative z-10 mt-8 text-center">
            <p class="text-xs uppercase tracking-widest
                      text-[#9bafc2]">
                CaseZero &bull; Investigation System
            </p>
        </footer>

    </div>

</body>
</html>