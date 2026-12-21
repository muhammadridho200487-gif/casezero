<x-app-layout>

    <x-slot name="header">
        <div class="flex items-center justify-between">
            <h2 class="text-xl font-semibold text-[#E8EDF4]">
                Dashboard
            </h2>

            <span class="text-xs uppercase tracking-widest text-[#94A3B8]">
                {{ auth()->user()->role }} Workspace
            </span>
        </div>
    </x-slot>

    <div class="mx-auto max-w-7xl space-y-8">

        @if (auth()->user()->role === 'detective')

            {{-- Detective Dashboard --}}
            <section class="space-y-3">

                <p class="text-xs font-semibold uppercase tracking-[0.25em] text-[#C6A76A]">
                    Detective Workspace
                </p>

                <h1 class="font-serif text-3xl text-[#E8EDF4] md:text-4xl">
                    Investigation Dashboard
                </h1>

                <p class="max-w-2xl text-[#94A3B8]">
                    Welcome back, Detective. Explore case files
                    and continue your investigation.
                </p>

            </section>

            {{-- Active Investigation Dossier --}}
            <section class="space-y-4">

                <div class="flex items-center justify-between">

                    <h2 class="text-xs font-semibold uppercase tracking-[0.25em] text-[#C6A76A]">
                        Active Dossier
                    </h2>

                    <div class="ml-4 h-px flex-1 bg-[#29374A]"></div>

                </div>

                @if ($activeInvestigation && $activeInvestigation->caseFile)

                    @php
                        $caseFile = $activeInvestigation->caseFile;
                        $totalEvidence = $caseFile->evidences()->count();
                        $discoveredEvidence = $activeInvestigation->discovered_evidence_count;
                        $progress = $totalEvidence > 0
                            ? min(100, round(($discoveredEvidence / $totalEvidence) * 100))
                            : 0;
                    @endphp

                    <div class="rounded-sm border border-[#29374A] bg-[#111B29] p-6 md:p-8">

                        <div class="flex flex-col gap-6">

                            <div class="space-y-3">

                                <p class="text-xs uppercase tracking-widest text-[#C6A76A]">
                                    {{ $caseFile->case_code }} / In Progress
                                </p>

                                <h3 class="font-serif text-2xl text-[#E8EDF4] md:text-3xl">
                                    {{ $caseFile->title }}
                                </h3>

                                <p class="text-sm text-[#94A3B8]">
                                    {{ $caseFile->genre?->name ?? 'Unclassified' }}
                                    &middot; {{ ucfirst($caseFile->difficulty) }}
                                </p>

                            </div>

                            <div class="space-y-3 border-t border-[#29374A] pt-5">

                                <div class="flex items-center justify-between text-sm">

                                    <span class="text-[#94A3B8]">
                                        Evidence Discovered
                                    </span>

                                    <span class="font-medium text-[#C6A76A]">
                                        {{ $discoveredEvidence }} / {{ $totalEvidence }}
                                    </span>

                                </div>

                                <div class="h-2 overflow-hidden rounded-full bg-[#29374A]">

                                    <div
                                        class="h-full rounded-full bg-[#C6A76A] transition-all duration-500"
                                        style="width: {{ $progress }}%">
                                    </div>

                                </div>

                                <p class="text-xs text-[#94A3B8]">
                                    {{ $progress }}% evidence discovered
                                </p>

                            </div>

                            <div>

                                <a href="{{ route('detective.investigations.show', $activeInvestigation) }}"
                                   class="inline-flex items-center rounded-sm bg-[#C6A76A]
                                          px-5 py-3 text-sm font-semibold text-[#111B29]
                                          transition hover:bg-[#D8BC82]">

                                    Continue Investigation &rarr;

                                </a>

                            </div>

                        </div>

                    </div>

                @else

                    <div class="rounded-sm border border-dashed border-[#29374A]
                                bg-[#111B29] p-6 md:p-8">

                        <p class="text-xs uppercase tracking-widest text-[#C6A76A]">
                            No Active Investigation
                        </p>

                        <h3 class="mt-3 font-serif text-2xl text-[#E8EDF4]">
                            Your dossier is empty
                        </h3>

                        <p class="mt-2 max-w-xl text-sm leading-relaxed text-[#94A3B8]">
                            There are no active investigations at the moment.
                            Visit the case archive to begin a new investigation.
                        </p>

                        <a href="{{ route('detective.cases.index') }}"
                           class="mt-5 inline-flex items-center rounded-sm border border-[#C6A76A]
                                  px-5 py-3 text-sm font-medium text-[#C6A76A]
                                  transition hover:bg-[#C6A76A] hover:text-[#111B29]">

                            Browse Case Archive &rarr;

                        </a>

                    </div>

                @endif

            </section>
            {{-- Recent Investigation Records --}}
<section class="space-y-4">

    <div class="flex items-center">
        <h2 class="text-xs font-semibold uppercase tracking-[0.25em] text-[#C6A76A]">
            Recent Investigation Records
        </h2>

        <div class="ml-4 h-px flex-1 bg-[#29374A]"></div>
    </div>

    @forelse ($recentInvestigations as $investigation)

        <div class="rounded-sm border border-[#29374A] bg-[#111B29] p-5 md:p-6">

            <div class="flex flex-col gap-4 md:flex-row md:items-center md:justify-between">

                <div class="space-y-2">

                    <p class="text-xs uppercase tracking-widest text-[#C6A76A]">
                        {{ $investigation->caseFile?->case_code }}
                    </p>

                    <h3 class="font-serif text-xl text-[#E8EDF4]">
                        {{ $investigation->caseFile?->title ?? 'Unknown Case' }}
                    </h3>

                    <p class="text-sm text-[#94A3B8]">
                        Status: {{ ucfirst(str_replace('_', ' ', $investigation->status)) }}
                    </p>

                    @if ($investigation->status === 'completed' && $investigation->submissions->first())

                        <p class="text-sm text-[#C6A76A]">
                            Score: {{ $investigation->submissions->first()->score }} / 100
                        </p>

                    @endif

                </div>

                @if ($investigation->status === 'completed' && $investigation->submissions->isNotEmpty())

                    <a href="{{ route('detective.investigations.result', $investigation) }}"
                       class="inline-flex items-center justify-center rounded-sm border border-[#C6A76A]
                              px-4 py-2 text-sm font-medium text-[#C6A76A]
                              transition hover:bg-[#C6A76A] hover:text-[#111B29]">

                        View Result &rarr;

                    </a>

                @elseif ($investigation->status === 'in_progress')

                    <a href="{{ route('detective.investigations.show', $investigation) }}"
                       class="inline-flex items-center justify-center rounded-sm border border-[#C6A76A]
                              px-4 py-2 text-sm font-medium text-[#C6A76A]
                              transition hover:bg-[#C6A76A] hover:text-[#111B29]">

                        Continue &rarr;

                    </a>

                @endif

            </div>

        </div>

    @empty

        <div class="rounded-sm border border-dashed border-[#29374A] bg-[#111B29] p-6">

            <h3 class="font-serif text-xl text-[#E8EDF4]">
                No Investigation Records
            </h3>

            <p class="mt-2 text-sm text-[#94A3B8]">
                Your previous investigation records will appear here.
            </p>

        </div>

    @endforelse

</section>
            {{-- Detective Navigation Cards --}}
            <section class="grid grid-cols-1 gap-6 md:grid-cols-2">

                <a href="{{ route('detective.cases.index') }}"
                   class="group rounded-sm border border-[#29374A]
                          bg-[#111B29] p-6 transition
                          hover:border-[#C6A76A]">

                    <p class="mb-3 text-xs uppercase tracking-widest text-[#C6A76A]">
                        Case Files
                    </p>

                    <h2 class="mb-2 text-2xl font-semibold text-[#E8EDF4]">
                        Case Archive
                    </h2>

                    <p class="text-sm leading-relaxed text-[#94A3B8]">
                        Browse published cases and open a new
                        investigation dossier.
                    </p>

                    <div class="mt-6 text-sm font-medium text-[#C6A76A]">
                        Open Archive &rarr;
                    </div>

                </a>

                <a href="{{ route('detective.investigations.index') }}"
                   class="group rounded-sm border border-[#29374A]
                          bg-[#111B29] p-6 transition
                          hover:border-[#C6A76A]">

                    <p class="mb-3 text-xs uppercase tracking-widest text-[#C6A76A]">
                        Investigation Records
                    </p>

                    <h2 class="mb-2 text-2xl font-semibold text-[#E8EDF4]">
                        Investigation History
                    </h2>

                    <p class="text-sm leading-relaxed text-[#94A3B8]">
                        Review previous results and continue
                        active investigations.
                    </p>

                    <div class="mt-6 text-sm font-medium text-[#C6A76A]">
                        View History &rarr;
                    </div>

                </a>

            </section>

        @elseif (auth()->user()->role === 'admin')

            {{-- Admin Dashboard --}}
            <section class="space-y-3">

                <p class="text-xs font-semibold uppercase tracking-[0.25em] text-[#C6A76A]">
                    Admin Workspace
                </p>

                <h1 class="font-serif text-3xl text-[#E8EDF4] md:text-4xl">
                    Administration Dashboard
                </h1>

                <p class="max-w-2xl text-[#94A3B8]">
                    Manage case files and maintain the
                    CaseZero investigation archive.
                </p>

            </section>

            <section class="grid grid-cols-1 gap-6 md:grid-cols-2">

                <a href="{{ route('admin.cases.index') }}"
                   class="rounded-sm border border-[#29374A]
                          bg-[#111B29] p-6 transition
                          hover:border-[#C6A76A]">

                    <p class="mb-3 text-xs uppercase tracking-widest text-[#C6A76A]">
                        Archive Management
                    </p>

                    <h2 class="mb-2 text-2xl font-semibold text-[#E8EDF4]">
                        Case Management
                    </h2>

                    <p class="text-sm leading-relaxed text-[#94A3B8]">
                        Create, edit and manage investigation cases.
                    </p>

                    <div class="mt-6 text-sm font-medium text-[#C6A76A]">
                        Manage Cases &rarr;
                    </div>

                </a>

                <a href="{{ route('admin.genres.index') }}"
                   class="rounded-sm border border-[#29374A]
                          bg-[#111B29] p-6 transition
                          hover:border-[#C6A76A]">

                    <p class="mb-3 text-xs uppercase tracking-widest text-[#C6A76A]">
                        Classification
                    </p>

                    <h2 class="mb-2 text-2xl font-semibold text-[#E8EDF4]">
                        Genre Management
                    </h2>

                    <p class="text-sm leading-relaxed text-[#94A3B8]">
                        Organize cases by genre.
                    </p>

                    <div class="mt-6 text-sm font-medium text-[#C6A76A]">
                        Manage Genres &rarr;
                    </div>

                </a>

            </section>

        @endif

    </div>

</x-app-layout>