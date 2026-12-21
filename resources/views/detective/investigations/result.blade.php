<x-app-layout>
    <x-slot name="header">
        <div>
            <p class="text-xs uppercase tracking-[0.3em] text-gray-500">
                CaseZero / Investigation Result
            </p>

            <h2 class="mt-2 text-2xl font-semibold text-gray-900">
                Final Investigation Result
            </h2>
        </div>
    </x-slot>

    <div class="py-10">
        <div class="mx-auto max-w-5xl space-y-6 px-4 sm:px-6 lg:px-8">

            @if (session('success'))
                <div class="rounded-lg border border-green-200 bg-green-50 p-4 text-sm text-green-800">
                    {{ session('success') }}
                </div>
            @endif

            {{-- RESULT OVERVIEW --}}
            <section class="rounded-xl border border-gray-200 bg-white p-6 shadow-sm sm:p-8">

                <div class="flex flex-wrap items-center justify-between gap-3">
                    <span class="font-mono text-xs text-gray-500">
                        {{ $investigation->caseFile->case_code }}
                    </span>

                    <span class="rounded-full bg-green-100 px-3 py-1 text-xs font-medium text-green-800">
                        Completed
                    </span>
                </div>

                <p class="mt-5 text-xs uppercase tracking-widest text-gray-500">
                    Investigation Report
                </p>

                <h1 class="mt-2 text-2xl font-semibold text-gray-900">
                    {{ $investigation->caseFile->title }}
                </h1>

                <p class="mt-2 text-sm text-gray-500">
                    {{ $investigation->caseFile->genre?->name ?? 'Unclassified' }}
                </p>

                <div class="mt-6 rounded-xl bg-gray-900 p-6 text-white">
                    <p class="text-xs uppercase tracking-widest text-gray-400">
                        Final Score
                    </p>

                    <p class="mt-2 text-5xl font-bold">
                        {{ $submission->score }}
                        <span class="text-xl font-normal text-gray-400">/ 100</span>
                    </p>

                    <div class="mt-4 h-2 overflow-hidden rounded-full bg-gray-700">
                        <div
                            class="h-full rounded-full bg-white"
                            style="width: {{ $submission->score }}%"
                        ></div>
                    </div>
                </div>

            </section>

            {{-- DETECTIVE CONCLUSION --}}
            <section class="rounded-xl border border-gray-200 bg-white p-6 shadow-sm">

                <h3 class="text-xl font-semibold text-gray-900">
                    Detective Conclusion
                </h3>

                <div class="mt-4 grid gap-4 sm:grid-cols-2">

                    <div class="rounded-lg bg-gray-50 p-4">
                        <p class="text-xs text-gray-500">
                            Selected Culprit
                        </p>

                        <p class="mt-1 font-semibold text-gray-900">
                            {{ $submission->selectedCulprit?->name ?? '-' }}
                        </p>
                    </div>

                    <div class="rounded-lg bg-gray-50 p-4">
                        <p class="text-xs text-gray-500">
                            Selected Motive
                        </p>

                        <p class="mt-1 font-semibold text-gray-900">
                            {{ $submission->selectedMotive?->title ?? '-' }}
                        </p>
                    </div>

                </div>
            </section>

            {{-- INVESTIGATION STATISTICS --}}
            <section class="rounded-xl border border-gray-200 bg-white p-6 shadow-sm">

                <h3 class="text-xl font-semibold text-gray-900">
                    Investigation Statistics
                </h3>

                <div class="mt-4 grid gap-4 sm:grid-cols-3">

                    <div class="rounded-lg bg-green-50 p-4">
                        <p class="text-xs text-green-700">
                            Correct Evidence
                        </p>

                        <p class="mt-1 text-2xl font-semibold text-green-800">
                            {{ $submission->correct_evidence_count }}
                        </p>
                    </div>

                    <div class="rounded-lg bg-red-50 p-4">
                        <p class="text-xs text-red-700">
                            Wrong Evidence
                        </p>

                        <p class="mt-1 text-2xl font-semibold text-red-800">
                            {{ $submission->wrong_evidence_count }}
                        </p>
                    </div>

                    <div class="rounded-lg bg-amber-50 p-4">
                        <p class="text-xs text-amber-700">
                            Hints Used
                        </p>

                        <p class="mt-1 text-2xl font-semibold text-amber-800">
                            {{ $submission->hints_used }}
                        </p>
                    </div>

                </div>
            </section>

            {{-- SELECTED EVIDENCE --}}
            <section class="rounded-xl border border-gray-200 bg-white p-6 shadow-sm">

                <h3 class="text-xl font-semibold text-gray-900">
                    Submitted Evidence
                </h3>

                <div class="mt-4 space-y-3">

                    @forelse ($submission->selectedEvidences as $item)

                        <article class="rounded-lg border border-gray-200 p-4">

                            <div class="flex flex-wrap items-center justify-between gap-3">

                                <div>
                                    <p class="font-mono text-xs text-gray-500">
                                        {{ $item->evidence?->code ?? '-' }}
                                    </p>

                                    <h4 class="mt-1 font-semibold text-gray-900">
                                        {{ $item->evidence?->title ?? 'Evidence unavailable' }}
                                    </h4>
                                </div>

                                @if ($item->is_correct)
                                    <span class="rounded-full bg-green-100 px-3 py-1 text-xs text-green-700">
                                        Correct
                                    </span>
                                @else
                                    <span class="rounded-full bg-red-100 px-3 py-1 text-xs text-red-700">
                                        Incorrect
                                    </span>
                                @endif

                            </div>

                        </article>

                    @empty

                        <p class="text-sm text-gray-500">
                            Tidak ada evidence yang dikirim.
                        </p>

                    @endforelse

                </div>
            </section>

            {{-- COMPLETION INFORMATION --}}
            <section class="rounded-xl border border-gray-200 bg-white p-6 shadow-sm">

                <h3 class="text-xl font-semibold text-gray-900">
                    Report Information
                </h3>

                <p class="mt-3 text-sm text-gray-600">
                    Investigation ID: #{{ $investigation->id }}
                </p>

                <p class="mt-1 text-sm text-gray-600">
                    Submitted At:
                    {{ $submission->submitted_at?->format('d M Y, H:i') }}
                </p>

            </section>

            {{-- NAVIGATION --}}
            <div class="flex flex-wrap gap-3">

                <a
                    href="{{ route('detective.investigations.show', $investigation) }}"
                    class="rounded-lg bg-gray-900 px-5 py-3 text-sm font-medium text-white hover:bg-gray-700"
                >
                    Back to Investigation
                </a>

                <a
                    href="{{ route('detective.cases.index') }}"
                    class="rounded-lg border border-gray-300 bg-white px-5 py-3 text-sm font-medium text-gray-700 hover:bg-gray-50"
                >
                    Case Archive
                </a>

            </div>

        </div>
    </div>
</x-app-layout>