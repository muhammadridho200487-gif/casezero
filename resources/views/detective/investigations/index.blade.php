<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-[#f1ede4] leading-tight">
            Investigation History
        </h2>
    </x-slot>

    <div class="py-8 sm:py-12">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">

            {{-- Page Header --}}
            <div class="mb-8 flex flex-col sm:flex-row
                        sm:items-center sm:justify-between gap-5">

                <div>
                    <p class="text-xs uppercase tracking-[0.3em]
                              text-[#c6aa70] mb-2">
                        Detective Records
                    </p>

                    <h1 class="font-serif text-3xl sm:text-4xl
                               font-semibold text-[#f1ede4]">
                        Investigation History
                    </h1>

                    <p class="text-sm text-[#9bafc2] mt-2">
                        Review your previous investigations and continue active cases.
                    </p>
                </div>

                <a href="{{ route('detective.cases.index') }}"
                   class="inline-flex items-center justify-center
                          rounded-lg border border-[#c6aa70]/50
                          px-5 py-2.5 text-sm font-medium
                          text-[#c6aa70] transition
                          hover:bg-[#c6aa70] hover:text-[#111923]">
                    Case Archive
                </a>

            </div>

            {{-- Investigation Records --}}
            <div class="space-y-5">

                @forelse ($investigations as $investigation)

                    @php
                        $submission = $investigation->submissions->first();
                    @endphp

                    <div class="rounded-xl border border-[#304052]
                                bg-[#172330] p-5 sm:p-6
                                shadow-lg shadow-black/10">

                        <div class="flex flex-wrap items-start
                                    justify-between gap-4">

                            <div>
                                <p class="text-xs font-medium
                                          tracking-[0.2em] uppercase
                                          text-[#c6aa70]">
                                    {{ $investigation->caseFile->case_code }}
                                </p>

                                <h2 class="mt-2 font-serif text-2xl
                                           font-semibold text-[#f1ede4]">
                                    {{ $investigation->caseFile->title }}
                                </h2>

                                <p class="mt-1 text-sm text-[#9bafc2]">
                                    Genre:
                                    {{ $investigation->caseFile->genre?->name ?? '-' }}
                                </p>
                            </div>

                            {{-- Investigation Status --}}
                            @if ($investigation->status === 'completed')

                                <span class="rounded-full border
                                             border-emerald-500/30
                                             bg-emerald-500/10
                                             px-3 py-1 text-xs
                                             font-medium text-emerald-400">
                                    Completed
                                </span>

                            @elseif ($investigation->status === 'in_progress')

                                <span class="rounded-full border
                                             border-[#c6aa70]/30
                                             bg-[#c6aa70]/10
                                             px-3 py-1 text-xs
                                             font-medium text-[#c6aa70]">
                                    In Progress
                                </span>

                            @else

                                <span class="rounded-full border
                                             border-[#304052]
                                             bg-[#1c2937]
                                             px-3 py-1 text-xs
                                             font-medium text-[#9bafc2]">
                                    {{ ucfirst($investigation->status) }}
                                </span>

                            @endif

                        </div>

                        {{-- Investigation Information --}}
                        <div class="grid grid-cols-1 sm:grid-cols-3
                                    gap-3 mt-5">

                            <div class="rounded-lg border border-[#304052]
                                        bg-[#1c2937] p-4">

                                <p class="text-xs uppercase tracking-wider
                                          text-[#9bafc2]">
                                    Score
                                </p>

                                <p class="mt-1 text-lg font-semibold
                                          text-[#f1ede4]">
                                    {{ $submission ? $submission->score . '/100' : '-' }}
                                </p>

                            </div>

                            <div class="rounded-lg border border-[#304052]
                                        bg-[#1c2937] p-4">

                                <p class="text-xs uppercase tracking-wider
                                          text-[#9bafc2]">
                                    Hints Used
                                </p>

                                <p class="mt-1 text-lg font-semibold
                                          text-[#f1ede4]">
                                    {{ $investigation->hints_used }}
                                </p>

                            </div>

                            <div class="rounded-lg border border-[#304052]
                                        bg-[#1c2937] p-4">

                                <p class="text-xs uppercase tracking-wider
                                          text-[#9bafc2]">
                                    Started At
                                </p>

                                <p class="mt-1 text-sm font-semibold
                                          text-[#f1ede4]">
                                    {{ $investigation->started_at?->format('d M Y, H:i') ?? '-' }}
                                </p>

                            </div>

                        </div>

                        {{-- Actions --}}
                        <div class="flex flex-wrap items-center gap-3
                                    mt-5 pt-5 border-t border-[#304052]">

                            @if ($investigation->status === 'in_progress')

                                <a href="{{ route('detective.investigations.show', $investigation) }}"
                                   class="inline-flex items-center justify-center
                                          rounded-lg bg-[#c6aa70]
                                          px-5 py-2.5 text-sm font-semibold
                                          text-[#111923] transition
                                          hover:bg-[#dbc18b]">
                                    Continue Investigation
                                </a>

                            @elseif ($investigation->status === 'completed')

                                <a href="{{ route('detective.investigations.result', $investigation) }}"
                                   class="inline-flex items-center justify-center
                                          rounded-lg bg-[#c6aa70]
                                          px-5 py-2.5 text-sm font-semibold
                                          text-[#111923] transition
                                          hover:bg-[#dbc18b]">
                                    View Result
                                </a>

                                @if ($investigation->caseFile->status === 'published')

                                    <form method="POST"
                                          action="{{ route('detective.cases.start', $investigation->caseFile) }}">
                                        @csrf

                                        <button type="submit"
                                                class="rounded-lg border
                                                       border-[#304052]
                                                       bg-[#1c2937]
                                                       px-5 py-2.5 text-sm
                                                       font-medium text-[#f1ede4]
                                                       transition
                                                       hover:border-[#c6aa70]
                                                       hover:text-[#c6aa70]">
                                            Replay Case
                                        </button>
                                    </form>

                                @endif

                            @endif

                        </div>

                    </div>

                @empty

                    <div class="rounded-xl border border-[#304052]
                                bg-[#172330] px-6 py-12 text-center">

                        <p class="text-xs uppercase tracking-[0.25em]
                                  text-[#c6aa70]">
                            Empty Record
                        </p>

                        <h3 class="mt-3 font-serif text-2xl
                                   font-semibold text-[#f1ede4]">
                            No Investigation History
                        </h3>

                        <p class="mt-2 text-sm text-[#9bafc2]">
                            Start investigating a case from the Case Archive.
                        </p>

                        <a href="{{ route('detective.cases.index') }}"
                           class="inline-flex mt-5 rounded-lg
                                  bg-[#c6aa70] px-5 py-2.5
                                  text-sm font-semibold text-[#111923]
                                  transition hover:bg-[#dbc18b]">
                            Explore Case Archive
                        </a>

                    </div>

                @endforelse

            </div>

            {{-- Pagination --}}
            <div class="mt-6">
                {{ $investigations->links() }}
            </div>

        </div>
    </div>
</x-app-layout>