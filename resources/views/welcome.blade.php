<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <title>CaseZero | Investigation Archive</title>

    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>

<body class="bg-[#111923] text-[#f1ede4] antialiased">

    <!-- Navigation -->
    <header class="border-b border-[#304052] bg-[#172330]">
        <div class="max-w-7xl mx-auto px-6 lg:px-12
                    flex items-center justify-between py-5">

            <a href="/" class="flex items-center gap-3">
                <span class="w-11 h-11 flex items-center justify-center
                             rounded-lg border border-[#c6aa70]
                             text-[#c6aa70] font-serif font-bold text-xl">
                    CZ
                </span>

                <span class="font-serif text-xl tracking-widest">
                    CASEZERO
                </span>
            </a>

            @auth
                <a href="{{ route('dashboard') }}"
                   class="px-5 py-2.5 rounded-lg bg-[#c6aa70]
                          text-[#111923] font-semibold text-sm
                          hover:bg-[#d8bd85] transition">
                    Dashboard
                </a>
            @else
                <a href="{{ route('login') }}"
                   class="px-5 py-2.5 rounded-lg border border-[#c6aa70]
                          text-[#c6aa70] font-semibold text-sm
                          hover:bg-[#c6aa70] hover:text-[#111923]
                          transition">
                    Login
                </a>
            @endauth

        </div>
    </header>

    <!-- Hero Section -->
    <main>
        <section class="relative overflow-hidden">
            <div class="absolute inset-0 pointer-events-none"
                 style="background: radial-gradient(
                     ellipse at 75% 20%,
                     rgba(198,170,112,0.12),
                     transparent 55%
                 );">
            </div>

            <div class="relative max-w-7xl mx-auto px-6 lg:px-12
                        py-20 lg:py-32 grid lg:grid-cols-2
                        gap-12 items-center">

                <!-- Hero Content -->
                <div>
                    <p class="text-[#c6aa70] text-xs uppercase
                              tracking-[0.3em] font-semibold mb-5">
                        Digital Investigation Archive
                    </p>

                    <h1 class="font-serif text-5xl sm:text-6xl
                               lg:text-7xl font-bold tracking-wide">
                        CASEZERO
                    </h1>

                    <div class="w-20 h-1 bg-[#c6aa70] my-6"></div>

                    <h2 class="font-serif text-2xl sm:text-3xl
                               text-[#f1ede4] leading-snug">
                        Every Case Holds a Secret.
                    </h2>

                    <p class="mt-5 text-[#9bafc2] text-base
                              sm:text-lg leading-relaxed max-w-xl">
                        Explore mysterious case files, uncover hidden
                        evidence, analyze clues, and piece together
                        the truth in an interactive investigation archive.
                    </p>

                    <div class="mt-8">
                        @auth
                            <a href="{{ route('dashboard') }}"
                               class="inline-flex items-center justify-center
                                      px-7 py-3.5 rounded-lg
                                      bg-[#c6aa70] text-[#111923]
                                      font-semibold hover:bg-[#d8bd85]
                                      transition">
                                Open Dashboard
                            </a>
                        @else
                            <a href="{{ route('login') }}"
                               class="inline-flex items-center justify-center
                                      px-7 py-3.5 rounded-lg
                                      bg-[#c6aa70] text-[#111923]
                                      font-semibold hover:bg-[#d8bd85]
                                      transition">
                                Access Archive
                            </a>
                        @endauth
                    </div>
                </div>

                <!-- Archive Visual -->
                <div class="relative bg-[#172330] border border-[#304052]
                            rounded-2xl p-6 sm:p-8 shadow-2xl">

                    <div class="flex items-center justify-between
                                border-b border-[#304052] pb-5">
                        <span class="text-xs tracking-widest
                                     uppercase text-[#c6aa70]">
                            Archive Document
                        </span>

                        <span class="border border-[#c6aa70]
                                     text-[#c6aa70] rounded px-3 py-1
                                     text-xs tracking-widest">
                            CASEZERO
                        </span>
                    </div>

                    <div class="mt-6 bg-[#1c2937] border border-[#304052]
                                rounded-xl p-6">
                        <p class="text-xs uppercase tracking-widest
                                  text-[#9bafc2]">
                            Investigation File
                        </p>

                        <h3 class="font-serif text-2xl mt-3 text-[#f1ede4]">
                            Case Archive
                        </h3>

                        <div class="space-y-3 mt-6">
                            <div class="h-2 rounded bg-[#304052] w-full"></div>
                            <div class="h-2 rounded bg-[#304052] w-4/5"></div>
                            <div class="h-2 rounded bg-[#304052] w-3/5"></div>
                        </div>

                        <div class="mt-6 border-t border-[#304052] pt-4">
                            <span class="text-xs uppercase tracking-widest
                                         text-[#c6aa70]">
                                Investigator Access
                            </span>
                        </div>
                    </div>

                    <p class="mt-5 text-xs text-[#9bafc2]
                              uppercase tracking-widest">
                        Digital Investigation System
                    </p>
                </div>

            </div>
        </section>

        <!-- Platform Features -->
        <section class="border-t border-[#304052] bg-[#172330]">
            <div class="max-w-7xl mx-auto px-6 lg:px-12 py-16">

                <p class="text-xs uppercase tracking-[0.25em]
                          text-[#c6aa70] mb-3">
                    Investigation System
                </p>

                <h2 class="font-serif text-3xl text-[#f1ede4]">
                    Explore the Archive
                </h2>

                <div class="grid md:grid-cols-3 gap-5 mt-8">

                    <article class="bg-[#1c2937] border border-[#304052]
                                    rounded-xl p-6">
                        <h3 class="font-serif text-xl text-[#c6aa70]">
                            Case Files
                        </h3>
                        <p class="mt-3 text-sm leading-relaxed text-[#9bafc2]">
                            Explore mysterious cases and review
                            investigation briefings.
                        </p>
                    </article>

                    <article class="bg-[#1c2937] border border-[#304052]
                                    rounded-xl p-6">
                        <h3 class="font-serif text-xl text-[#c6aa70]">
                            Evidence & Clues
                        </h3>
                        <p class="mt-3 text-sm leading-relaxed text-[#9bafc2]">
                            Discover evidence and connect clues
                            throughout your investigation.
                        </p>
                    </article>

                    <article class="bg-[#1c2937] border border-[#304052]
                                    rounded-xl p-6">
                        <h3 class="font-serif text-xl text-[#c6aa70]">
                            Case Resolution
                        </h3>
                        <p class="mt-3 text-sm leading-relaxed text-[#9bafc2]">
                            Analyze your findings and submit
                            your final investigation conclusion.
                        </p>
                    </article>

                </div>
            </div>
        </section>
    </main>

    <!-- Footer -->
    <footer class="border-t border-[#304052]">
        <div class="max-w-7xl mx-auto px-6 lg:px-12 py-6
                    flex flex-col sm:flex-row gap-3
                    justify-between items-center">

            <p class="font-serif tracking-widest text-[#c6aa70]">
                CASEZERO
            </p>

            <p class="text-xs text-[#9bafc2]">
                &copy; {{ date('Y') }} CaseZero. Investigation Archive.
            </p>
        </div>
    </footer>

</body>
</html>