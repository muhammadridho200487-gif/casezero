<x-app-layout>
    <x-slot name="header">
        <div>
            <p class="text-xs uppercase tracking-[0.3em] text-[#c6aa70]">
                CaseZero / Investigation Result
            </p>

            <h2 class="mt-2 text-2xl font-semibold text-[#f1ede4]">
                Final Investigation Result
            </h2>
        </div>
    </x-slot>

    <div class="py-10">
        <div class="mx-auto max-w-5xl space-y-6 px-4 sm:px-6 lg:px-8">

            {{-- SUCCESS MESSAGE --}}
            @if (session('success'))
                <div class="rounded-xl border border-green-500/30 bg-green-500/10 p-4 text-sm text-green-300">
                    {{ session('success') }}
                </div>
            @endif

            {{-- RESULT OVERVIEW --}}
            <section class="rounded-2xl border border-[#304052] bg-[#172330] p-6 shadow-lg sm:p-8">

                <div class="flex flex-wrap items-center justify-between gap-3">

                    <span class="font-mono text-xs uppercase tracking-widest text-[#c6aa70]">
                        {{ $investigation->caseFile->case_code }}
                    </span>

                    <span class="rounded-full border border-green-500/30 bg-green-500/10 px-3 py-1 text-xs font-medium text-green-300">
                        Completed
                    </span>

                </div>

                <p class="mt-6 text-xs uppercase tracking-[0.25em] text-[#9bafc2]">
                    Investigation Report
                </p>

                <h1 class="mt-3 font-serif text-3xl font-semibold text-[#f1ede4] sm:text-4xl">
                    {{ $investigation->caseFile->title }}
                </h1>

                <p class="mt-2 text-sm text-[#9bafc2]">
                    {{ $investigation->caseFile->genre?->name ?? 'Unclassified' }}
                </p>

                {{-- FINAL SCORE --}}
                <div class="mt-6 rounded-xl border border-[#c6aa70]/30 bg-[#111923] p-6">

                    <p class="text-xs font-semibold uppercase tracking-widest text-[#c6aa70]">
                        Final Score
                    </p>

                    <p class="mt-3 font-serif text-5xl font-semibold text-[#f1ede4]">
                        {{ $submission->score }}

                        <span class="text-xl font-normal text-[#9bafc2]">
                            / 100
                        </span>
                    </p>

                    <div class="mt-5 h-2 overflow-hidden rounded-full bg-[#304052]">
                        <div
                            class="h-full rounded-full bg-[#c6aa70]"
                            style="width: {{ $submission->score }}%"
                        ></div>
                    </div>

                </div>

            </section>

            {{-- DETECTIVE CONCLUSION --}}
            <section class="rounded-2xl border border-[#304052] bg-[#172330] p-6 shadow-lg">

                <p class="text-xs font-semibold uppercase tracking-widest text-[#c6aa70]">
                    Submitted Conclusion
                </p>

                <h3 class="mt-2 font-serif text-xl font-semibold text-[#f1ede4]">
                    Detective Conclusion
                </h3>

                <div class="mt-5 grid gap-4 sm:grid-cols-2">

                    <div class="rounded-xl border border-[#304052] bg-[#1c2937] p-4">

                        <p class="text-xs uppercase tracking-wider text-[#9bafc2]">
                            Selected Culprit
                        </p>

                        <p class="mt-2 font-semibold text-[#f1ede4]">
                            {{ $submission->selectedCulprit?->name ?? '-' }}
                        </p>

                    </div>

                    <div class="rounded-xl border border-[#304052] bg-[#1c2937] p-4">

                        <p class="text-xs uppercase tracking-wider text-[#9bafc2]">
                            Selected Motive
                        </p>

                        <p class="mt-2 font-semibold text-[#f1ede4]">
                            {{ $submission->selectedMotive?->title ?? '-' }}
                        </p>

                    </div>

                </div>

            </section>

            {{-- INVESTIGATION STATISTICS --}}
            <section class="rounded-2xl border border-[#304052] bg-[#172330] p-6 shadow-lg">

                <p class="text-xs font-semibold uppercase tracking-widest text-[#c6aa70]">
                    Evaluation
                </p>

                <h3 class="mt-2 font-serif text-xl font-semibold text-[#f1ede4]">
                    Investigation Statistics
                </h3>

                <div class="mt-5 grid gap-4 sm:grid-cols-3">

                    <div class="rounded-xl border border-green-500/20 bg-green-500/10 p-4">

                        <p class="text-xs text-green-300">
                            Correct Evidence
                        </p>

                        <p class="mt-2 text-2xl font-semibold text-green-300">
                            {{ $submission->correct_evidence_count }}
                        </p>

                    </div>

                    <div class="rounded-xl border border-red-500/20 bg-red-500/10 p-4">

                        <p class="text-xs text-red-300">
                            Wrong Evidence
                        </p>

                        <p class="mt-2 text-2xl font-semibold text-red-300">
                            {{ $submission->wrong_evidence_count }}
                        </p>

                    </div>

                    <div class="rounded-xl border border-[#c6aa70]/20 bg-[#c6aa70]/10 p-4">

                        <p class="text-xs text-[#c6aa70]">
                            Hints Used
                        </p>

                        <p class="mt-2 text-2xl font-semibold text-[#c6aa70]">
                            {{ $submission->hints_used }}
                        </p>

                    </div>

                </div>

            </section>

            {{-- SUBMITTED EVIDENCE --}}
            <section class="rounded-2xl border border-[#304052] bg-[#172330] p-6 shadow-lg">

                <p class="text-xs font-semibold uppercase tracking-widest text-[#c6aa70]">
                    Evidence Review
                </p>

                <h3 class="mt-2 font-serif text-xl font-semibold text-[#f1ede4]">
                    Submitted Evidence
                </h3>

                <div class="mt-5 space-y-3">

                    @forelse ($submission->selectedEvidences as $item)

                        <article class="rounded-xl border border-[#304052] bg-[#1c2937] p-4">

                            <div class="flex flex-wrap items-center justify-between gap-3">

                                <div>

                                    <p class="font-mono text-xs text-[#c6aa70]">
                                        {{ $item->evidence?->code ?? '-' }}
                                    </p>

                                    <h4 class="mt-1 font-semibold text-[#f1ede4]">
                                        {{ $item->evidence?->title ?? 'Evidence unavailable' }}
                                    </h4>

                                </div>

                                @if ($item->is_correct)

                                    <span class="rounded-full border border-green-500/30 bg-green-500/10 px-3 py-1 text-xs font-medium text-green-300">
                                        Correct
                                    </span>

                                @else

                                    <span class="rounded-full border border-red-500/30 bg-red-500/10 px-3 py-1 text-xs font-medium text-red-300">
                                        Incorrect
                                    </span>

                                @endif

                            </div>

                        </article>

                    @empty

                        <p class="rounded-xl border border-[#304052] bg-[#1c2937] p-4 text-sm text-[#9bafc2]">
                            Tidak ada evidence yang dikirim.
                        </p>

                    @endforelse

                </div>

            </section>

            {{-- REPORT INFORMATION --}}
            <section class="rounded-2xl border border-[#304052] bg-[#172330] p-6 shadow-lg">

                <p class="text-xs font-semibold uppercase tracking-widest text-[#c6aa70]">
                    Archive Record
                </p>

                <h3 class="mt-2 font-serif text-xl font-semibold text-[#f1ede4]">
                    Report Information
                </h3>

                <div class="mt-4 space-y-2 text-sm text-[#9bafc2]">

                    <p>
                        Investigation ID:

                        <span class="font-medium text-[#f1ede4]">
                            #{{ $investigation->id }}
                        </span>
                    </p>

                    <p>
                        Submitted At:

                        <span class="font-medium text-[#f1ede4]">
                            {{ $submission->submitted_at?->format('d M Y, H:i') ?? '-' }}
                        </span>
                    </p>

                </div>

            </section>

            {{-- NAVIGATION --}}
            <div class="flex flex-wrap gap-3">

                <a
                    href="{{ route('detective.investigations.show', $investigation) }}"
                    class="rounded-xl bg-[#c6aa70] px-5 py-3 text-sm font-semibold text-[#111923] transition hover:bg-[#d8bc82]"
                >
                    Back to Investigation
                </a>

                <a
                    href="{{ route('detective.cases.index') }}"
                    class="rounded-xl border border-[#304052] bg-[#172330] px-5 py-3 text-sm font-medium text-[#f1ede4] transition hover:border-[#c6aa70]"
                >
                    Case Archive
                </a>

            </div>

        </div>
    </div>
</x-app-layout>