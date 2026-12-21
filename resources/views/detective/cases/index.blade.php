<x-app-layout>
    <x-slot name="header">
        <div>
            <p class="text-xs uppercase tracking-[0.3em] text-[#c6aa70]">
                CaseZero / Detective Workspace
            </p>

            <h2 class="mt-2 font-serif text-3xl text-[#f1ede4]">
                Case Archive
            </h2>
        </div>
    </x-slot>

    <div class="py-8">
        <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">

            {{-- Archive Introduction --}}
            <div class="mb-8 border-b border-[#304052] pb-6">
                <p class="text-xs uppercase tracking-[0.25em] text-[#c6aa70]">
                    Investigation Dossiers
                </p>

                <p class="mt-3 max-w-2xl text-sm leading-6 text-[#9bafc2]">
                    Browse available case files and examine the briefing
                    before beginning your investigation.
                </p>
            </div>

            {{-- Success Notification --}}
            @if (session('success'))
                <div class="mb-6 border border-[#547c68]
                            bg-[#192c27] p-4 text-sm text-[#b8ddc5]">
                    {{ session('success') }}
                </div>
            @endif

            {{-- Empty Archive --}}
            @if ($cases->isEmpty())
                <div class="border border-[#304052] bg-[#172330]
                            p-10 text-center">

                    <p class="font-serif text-2xl text-[#f1ede4]">
                        No Cases Available
                    </p>

                    <p class="mt-3 text-sm text-[#9bafc2]">
                        New dossiers will appear once published by the administrator.
                    </p>
                </div>

            @else

                {{-- Archive Section --}}
                <div class="mb-5 flex items-center gap-4">
                    <h3 class="shrink-0 text-xs font-semibold uppercase
                               tracking-[0.25em] text-[#c6aa70]">
                        Available Dossiers
                    </h3>

                    <div class="h-px flex-1 bg-[#304052]"></div>
                </div>

                {{-- Case Dossiers --}}
                <div class="grid gap-5 md:grid-cols-2 lg:grid-cols-3">

                    @foreach ($cases as $caseFile)

                        <article class="flex flex-col border border-[#304052]
                                        bg-[#172330] p-6 transition
                                        hover:border-[#c6aa70]">

                            {{-- Case Code & Difficulty --}}
                            <div class="mb-5 flex items-center justify-between gap-3">

                                <span class="font-mono text-xs tracking-wider
                                             text-[#c6aa70]">
                                    {{ $caseFile->case_code }}
                                </span>

                                <span class="border border-[#405164] px-3 py-1
                                             text-xs text-[#aabccc]">
                                    {{ ucfirst($caseFile->difficulty) }}
                                </span>

                            </div>

                            {{-- Genre --}}
                            <p class="text-xs uppercase tracking-[0.18em]
                                      text-[#c6aa70]">
                                {{ $caseFile->genre?->name ?? 'Unclassified' }}
                            </p>

                            {{-- Case Title --}}
                            <h3 class="mt-3 font-serif text-2xl text-[#f1ede4]">
                                {{ $caseFile->title }}
                            </h3>

                            {{-- Case Synopsis --}}
                            <p class="mt-3 flex-1 text-sm leading-6 text-[#9bafc2]">
                                {{ $caseFile->synopsis }}
                            </p>

                            {{-- Dossier Footer --}}
                            <div class="mt-6 flex flex-wrap items-center
                                        justify-between gap-3 border-t
                                        border-[#304052] pt-4">

                                <span class="text-xs text-[#9bafc2]">
                                    {{ $caseFile->characters_count }} Suspects
                                </span>

                                <a href="{{ route('detective.cases.show', $caseFile) }}"
                                   class="inline-flex items-center border
                                          border-[#c6aa70] px-4 py-2 text-sm
                                          font-medium text-[#c6aa70] transition
                                          hover:bg-[#c6aa70] hover:text-[#111923]">
                                    Open Dossier &rarr;
                                </a>

                            </div>

                        </article>

                    @endforeach

                </div>

                {{-- Pagination --}}
                <div class="mt-8">
                    {{ $cases->links() }}
                </div>

            @endif

        </div>
    </div>
</x-app-layout>