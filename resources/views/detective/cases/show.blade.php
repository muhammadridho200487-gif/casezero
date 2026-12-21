<x-app-layout>
    <x-slot name="header">
        <div>
            <p class="text-xs uppercase tracking-[0.3em] text-[#c6aa70]">
                Investigation Archive / {{ $caseFile->case_code }}
            </p>

            <h2 class="mt-2 font-serif text-3xl text-[#f1ede4]">
                {{ $caseFile->title }}
            </h2>
        </div>
    </x-slot>

    <div class="py-8">
        <div class="mx-auto max-w-5xl space-y-6 px-4 sm:px-6 lg:px-8">

            {{-- Back Navigation --}}
            <a href="{{ route('detective.cases.index') }}"
               class="inline-flex items-center text-sm text-[#9bafc2]
                      transition hover:text-[#c6aa70]">
                &larr; Back to Case Archive
            </a>

            {{-- Case Briefing --}}
            <section class="border border-[#304052] bg-[#172330] p-6 sm:p-8">

                <div class="flex flex-wrap items-center justify-between gap-3">
                    <span class="font-mono text-sm text-[#c6aa70]">
                        {{ $caseFile->case_code }}
                    </span>

                    <span class="border border-[#405164] px-3 py-1
                                 text-xs text-[#aabccc]">
                        {{ ucfirst($caseFile->difficulty) }}
                    </span>
                </div>

                <p class="mt-6 text-xs uppercase tracking-[0.25em]
                          text-[#c6aa70]">
                    {{ $caseFile->genre?->name ?? 'Unclassified' }}
                </p>

                <h1 class="mt-3 font-serif text-3xl text-[#f1ede4]">
                    {{ $caseFile->title }}
                </h1>

                <p class="mt-2 text-sm italic text-[#9bafc2]">
                    {{ $caseFile->tagline }}
                </p>

                <div class="mt-8 border-t border-[#304052] pt-6">
                    <h3 class="text-xs font-semibold uppercase
                               tracking-[0.25em] text-[#c6aa70]">
                        Case Briefing
                    </h3>

                    <div class="mt-4 border-l-2 border-[#c6aa70]
                                bg-[#1c2937] p-5">
                        <p class="whitespace-pre-line text-sm leading-7
                                  text-[#d5dce4]">
                            {{ $caseFile->briefing }}
                        </p>
                    </div>
                </div>

                @if ($caseFile->chronology)
                    <div class="mt-8 border-t border-[#304052] pt-6">
                        <h3 class="text-xs font-semibold uppercase
                                   tracking-[0.25em] text-[#c6aa70]">
                            Initial Chronology
                        </h3>

                        <p class="mt-4 whitespace-pre-line text-sm
                                  leading-7 text-[#d5dce4]">
                            {{ $caseFile->chronology }}
                        </p>
                    </div>
                @endif

            </section>

            {{-- Persons of Interest --}}
            <section class="border border-[#304052] bg-[#172330] p-6 sm:p-8">

                <div class="flex items-center gap-4">
                    <h3 class="text-xs font-semibold uppercase
                               tracking-[0.25em] text-[#c6aa70]">
                        Persons of Interest
                    </h3>

                    <div class="h-px flex-1 bg-[#304052]"></div>
                </div>

                <p class="mt-3 text-sm text-[#9bafc2]">
                    Individuals connected to this investigation.
                </p>

                <div class="mt-6 grid gap-4 md:grid-cols-2">

                    @foreach ($caseFile->characters as $character)
                        <div class="border border-[#304052]
                                    bg-[#1c2937] p-5">

                            <p class="text-xs uppercase tracking-wider
                                      text-[#c6aa70]">
                                {{ $character->role }}
                            </p>

                            <h4 class="mt-2 font-serif text-xl text-[#f1ede4]">
                                {{ $character->name }}
                            </h4>

                            <p class="mt-3 text-sm leading-6 text-[#9bafc2]">
                                {{ $character->profile }}
                            </p>

                        </div>
                    @endforeach

                </div>
            </section>

            {{-- Begin Investigation --}}
            <section class="border border-[#405164] bg-[#1c2937] p-6 sm:p-8">

                <p class="text-xs uppercase tracking-[0.25em] text-[#c6aa70]">
                    Begin Investigation
                </p>

                <h3 class="mt-3 font-serif text-2xl text-[#f1ede4]">
                    Ready to investigate?
                </h3>

                <p class="mt-2 max-w-2xl text-sm leading-6 text-[#9bafc2]">
                    Access evidence, discover clues, and examine the
                    information needed to reach your conclusion.
                </p>

                <form action="{{ route('detective.cases.start', $caseFile) }}"
                      method="POST"
                      class="mt-6">
                    @csrf

                    <button type="submit"
                            class="bg-[#c6aa70] px-6 py-3 text-sm
                                   font-semibold text-[#111923] transition
                                   hover:bg-[#ddc18a]">
                        Start / Continue Investigation &rarr;
                    </button>
                </form>

            </section>

        </div>
    </div>
</x-app-layout>