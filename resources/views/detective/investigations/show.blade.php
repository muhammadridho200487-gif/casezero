<x-app-layout>
    <x-slot name="header">
        <div>
            <p class="text-xs uppercase tracking-[0.3em] text-[#c6aa70]">
                Detective Workspace / {{ $investigation->caseFile->case_code }}
            </p>

            <h2 class="mt-2 font-serif text-3xl text-[#f1ede4]">
                {{ $investigation->caseFile->title }}
            </h2>
        </div>
    </x-slot>

    <div class="py-8">
        <div class="mx-auto max-w-6xl space-y-6 px-4 sm:px-6 lg:px-8">

            {{-- Notifications --}}
            @if (session('success'))
                <div class="border border-[#547c68] bg-[#192c27]
                            p-4 text-sm text-[#b8ddc5]">
                    {{ session('success') }}
                </div>
            @endif

            @if ($errors->any())
                <div class="border border-red-800 bg-red-950
                            p-4 text-sm text-red-200">
                    @foreach ($errors->all() as $error)
                        <p>{{ $error }}</p>
                    @endforeach
                </div>
            @endif

            {{-- Investigation Overview --}}
            <section class="border border-[#304052] bg-[#172330] p-6 sm:p-8">

                <div class="flex flex-wrap items-center justify-between gap-3">
                    <span class="font-mono text-xs tracking-wider text-[#c6aa70]">
                        {{ $investigation->caseFile->case_code }}
                    </span>

                    <span class="border border-[#c6aa70] px-3 py-1
                                 text-xs uppercase tracking-wider text-[#c6aa70]">
                        {{ str_replace('_', ' ', $investigation->status) }}
                    </span>
                </div>

                <h1 class="mt-4 font-serif text-3xl text-[#f1ede4]">
                    Investigation Workspace
                </h1>

                <p class="mt-3 max-w-3xl text-sm leading-7 text-[#9bafc2]">
                    {{ $investigation->caseFile->synopsis }}
                </p>

                {{-- Investigation Information --}}
                <div class="mt-6 grid gap-4 border-t border-[#304052]
                            pt-6 sm:grid-cols-3">

                    <div>
                        <p class="text-xs uppercase tracking-wider text-[#9bafc2]">
                            Started At
                        </p>

                        <p class="mt-2 text-sm font-medium text-[#f1ede4]">
                            {{ $investigation->started_at?->format('d M Y, H:i') }}
                        </p>
                    </div>

                    <div>
                        <p class="text-xs uppercase tracking-wider text-[#9bafc2]">
                            Evidence Discovered
                        </p>

                        <p class="mt-2 text-sm font-medium text-[#c6aa70]">
                            {{ $investigation->discoveries->whereNotNull('evidence_id')->count() }}
                            / {{ $evidences->count() }}
                        </p>
                    </div>

                    <div>
                        <p class="text-xs uppercase tracking-wider text-[#9bafc2]">
                            Hints Used
                        </p>

                        <p class="mt-2 text-sm font-medium text-[#c6aa70]">
                            {{ $investigation->hints_used }}
                            / {{ $hints->count() }}
                        </p>
                    </div>

                </div>
            </section>

            {{-- Evidence Archive --}}
            <section class="border border-[#304052] bg-[#172330] p-6 sm:p-8">

                <div class="flex flex-wrap items-center justify-between gap-3">
                    <div>
                        <p class="text-xs uppercase tracking-[0.25em] text-[#c6aa70]">
                            Investigation Records
                        </p>

                        <h3 class="mt-2 font-serif text-2xl text-[#f1ede4]">
                            Evidence Archive
                        </h3>
                    </div>

                    <span class="text-sm text-[#9bafc2]">
                        {{ $investigation->discoveries->whereNotNull('evidence_id')->count() }}
                        / {{ $evidences->count() }} discovered
                    </span>
                </div>

                <div class="mt-6 space-y-4">

                    @forelse ($evidences as $evidence)

                        <article class="border border-[#304052] bg-[#1c2937] p-5">

                            @if ($evidence->is_locked)

                                {{-- Locked Evidence --}}
                                <div class="flex flex-wrap items-start justify-between gap-3">
                                    <div>
                                        <p class="font-mono text-xs text-[#8293a5]">
                                            RESTRICTED RECORD
                                        </p>

                                        <h4 class="mt-2 font-serif text-xl text-[#aabccc]">
                                            Evidence Terkunci
                                        </h4>
                                    </div>

                                    <span class="border border-[#405164] px-3 py-1
                                                 text-xs text-[#9bafc2]">
                                        Locked
                                    </span>
                                </div>

                                <p class="mt-3 text-sm leading-6 text-[#9bafc2]">
                                    {{ $evidence->unlock_hint ?: 'Temukan evidence sebelumnya untuk membuka arsip ini.' }}
                                </p>

                            @elseif ($evidence->is_discovered)

                                {{-- Discovered Evidence --}}
                                <div class="flex flex-wrap items-start justify-between gap-3">
                                    <div>
                                        <p class="font-mono text-xs text-[#c6aa70]">
                                            {{ $evidence->code }}
                                        </p>

                                        <h4 class="mt-2 font-serif text-xl text-[#f1ede4]">
                                            {{ $evidence->title }}
                                        </h4>
                                    </div>

                                    <span class="border border-[#547c68] bg-[#192c27]
                                                 px-3 py-1 text-xs text-[#b8ddc5]">
                                        Discovered
                                    </span>
                                </div>

                                <p class="mt-3 text-sm leading-6 text-[#d5dce4]">
                                    {{ $evidence->description ?: $evidence->summary }}
                                </p>

                                @if ($evidence->summary)
                                    <div class="mt-4 border-l-2 border-[#c6aa70]
                                                bg-[#172330] p-4">

                                        <p class="text-xs uppercase tracking-wider text-[#c6aa70]">
                                            Summary
                                        </p>

                                        <p class="mt-2 text-sm leading-6 text-[#9bafc2]">
                                            {{ $evidence->summary }}
                                        </p>
                                    </div>
                                @endif

                                <div class="mt-4 flex flex-wrap items-center gap-4
                                            text-xs text-[#9bafc2]">

                                    <span>Type: {{ ucfirst($evidence->type) }}</span>

                                    @if ($evidence->file_path)
                                        <a href="{{ asset('storage/' . $evidence->file_path) }}"
                                           target="_blank"
                                           rel="noopener noreferrer"
                                           class="text-[#c6aa70] hover:underline">
                                            Open Attachment &rarr;
                                        </a>
                                    @endif
                                </div>

                            @else

                                {{-- Available Evidence --}}
                                <div class="flex flex-wrap items-start justify-between gap-3">
                                    <div>
                                        <p class="font-mono text-xs text-[#c6aa70]">
                                            {{ $evidence->code }}
                                        </p>

                                        <h4 class="mt-2 font-serif text-xl text-[#f1ede4]">
                                            {{ $evidence->title }}
                                        </h4>
                                    </div>

                                    <span class="border border-[#52718e] bg-[#203449]
                                                 px-3 py-1 text-xs text-[#b6d3ec]">
                                        Available
                                    </span>
                                </div>

                                @if ($evidence->summary)
                                    <p class="mt-3 text-sm leading-6 text-[#9bafc2]">
                                        {{ $evidence->summary }}
                                    </p>
                                @endif

                                @if ($investigation->status === 'in_progress')
                                    <form method="POST"
                                          action="{{ route('detective.investigations.evidences.discover', [$investigation, $evidence]) }}"
                                          class="mt-4">
                                        @csrf

                                        <button type="submit"
                                                class="border border-[#c6aa70] px-4 py-2
                                                       text-sm font-medium text-[#c6aa70]
                                                       transition hover:bg-[#c6aa70]
                                                       hover:text-[#111923]">
                                            Inspect Evidence &rarr;
                                        </button>
                                    </form>
                                @endif

                            @endif

                        </article>

                    @empty
                        <p class="border border-[#304052] bg-[#1c2937]
                                  p-5 text-sm text-[#9bafc2]">
                            Belum ada evidence yang tersedia untuk kasus ini.
                        </p>
                    @endforelse

                </div>
            </section>

            {{-- Clue Archive --}}
            <section class="border border-[#304052] bg-[#172330] p-6 sm:p-8">

                <div class="flex flex-wrap items-center justify-between gap-3">
                    <div>
                        <p class="text-xs uppercase tracking-[0.25em] text-[#c6aa70]">
                            Investigation Leads
                        </p>

                        <h3 class="mt-2 font-serif text-2xl text-[#f1ede4]">
                            Clue Archive
                        </h3>
                    </div>

                    <span class="text-sm text-[#9bafc2]">
                        {{ $investigation->discoveries->whereNotNull('clue_id')->count() }}
                        / {{ $clues->count() }} discovered
                    </span>
                </div>

                <div class="mt-6 space-y-4">

                    @forelse ($clues as $clue)

                        <article class="border border-[#304052] bg-[#1c2937] p-5">

                            @if ($clue->is_locked)

                                <div class="flex flex-wrap items-start justify-between gap-3">
                                    <div>
                                        <p class="font-mono text-xs text-[#8293a5]">
                                            RESTRICTED LEAD
                                        </p>

                                        <h4 class="mt-2 font-serif text-xl text-[#aabccc]">
                                            Clue Terkunci
                                        </h4>
                                    </div>

                                    <span class="border border-[#405164] px-3 py-1
                                                 text-xs text-[#9bafc2]">
                                        Locked
                                    </span>
                                </div>

                                <p class="mt-3 text-sm leading-6 text-[#9bafc2]">
                                    Temukan clue sebelumnya untuk membuka petunjuk ini.
                                </p>

                            @elseif ($clue->is_discovered)

                                <div class="flex flex-wrap items-start justify-between gap-3">
                                    <div>
                                        <p class="font-mono text-xs text-[#c6aa70]">
                                            {{ $clue->code }}
                                        </p>

                                        <h4 class="mt-2 font-serif text-xl text-[#f1ede4]">
                                            {{ $clue->title }}
                                        </h4>
                                    </div>

                                    <span class="border border-[#547c68] bg-[#192c27]
                                                 px-3 py-1 text-xs text-[#b8ddc5]">
                                        Discovered
                                    </span>
                                </div>

                                <p class="mt-3 text-sm leading-6 text-[#d5dce4]">
                                    {{ $clue->description ?: 'Tidak ada deskripsi tambahan.' }}
                                </p>

                            @else

                                <div class="flex flex-wrap items-start justify-between gap-3">
                                    <div>
                                        <p class="font-mono text-xs text-[#c6aa70]">
                                            {{ $clue->code }}
                                        </p>

                                        <h4 class="mt-2 font-serif text-xl text-[#f1ede4]">
                                            {{ $clue->title }}
                                        </h4>
                                    </div>

                                    <span class="border border-[#52718e] bg-[#203449]
                                                 px-3 py-1 text-xs text-[#b6d3ec]">
                                        Available
                                    </span>
                                </div>

                                @if ($investigation->status === 'in_progress')
                                    <form method="POST"
                                          action="{{ route('detective.investigations.clues.discover', [$investigation, $clue]) }}"
                                          class="mt-4">
                                        @csrf

                                        <button type="submit"
                                                class="border border-[#c6aa70] px-4 py-2
                                                       text-sm font-medium text-[#c6aa70]
                                                       transition hover:bg-[#c6aa70]
                                                       hover:text-[#111923]">
                                            Investigate Clue &rarr;
                                        </button>
                                    </form>
                                @endif

                            @endif

                        </article>

                    @empty
                        <p class="border border-[#304052] bg-[#1c2937]
                                  p-5 text-sm text-[#9bafc2]">
                            Belum ada clue yang tersedia untuk kasus ini.
                        </p>
                    @endforelse

                </div>
            </section>

            {{-- Hint System --}}
            <section class="border border-[#304052] bg-[#172330] p-6 sm:p-8">

                <div class="flex flex-wrap items-center justify-between gap-3">
                    <div>
                        <p class="text-xs uppercase tracking-[0.25em] text-[#c6aa70]">
                            Investigation Assistance
                        </p>

                        <h3 class="mt-2 font-serif text-2xl text-[#f1ede4]">
                            Hint System
                        </h3>

                        <p class="mt-2 text-sm text-[#9bafc2]">
                            Hints must be unlocked sequentially.
                        </p>
                    </div>

                    <span class="border border-[#c6aa70] px-3 py-1
                                 text-xs text-[#c6aa70]">
                        {{ $investigation->hints_used }} / {{ $hints->count() }} Used
                    </span>
                </div>

                <div class="mt-6 space-y-4">

                    @forelse ($hints as $hint)

                        <article class="border border-[#304052] bg-[#1c2937] p-5">

                            <div class="flex flex-wrap items-center justify-between gap-3">
                                <div>
                                    <p class="font-mono text-xs text-[#c6aa70]">
                                        HINT {{ str_pad($hint->sequence, 2, '0', STR_PAD_LEFT) }}
                                    </p>

                                    <h4 class="mt-2 font-serif text-xl text-[#f1ede4]">
                                        Petunjuk {{ $hint->sequence }}
                                    </h4>
                                </div>

                                @if ($hint->is_unlocked)
                                    <span class="border border-[#547c68] bg-[#192c27]
                                                 px-3 py-1 text-xs text-[#b8ddc5]">
                                        Unlocked
                                    </span>

                                @elseif ($hint->is_next)
                                    <span class="border border-[#52718e] bg-[#203449]
                                                 px-3 py-1 text-xs text-[#b6d3ec]">
                                        Available
                                    </span>

                                @else
                                    <span class="border border-[#405164] px-3 py-1
                                                 text-xs text-[#9bafc2]">
                                        Locked
                                    </span>
                                @endif
                            </div>

                            @if ($hint->is_unlocked)

                                <div class="mt-4 border-l-2 border-[#c6aa70]
                                            bg-[#172330] p-4">

                                    <p class="text-xs uppercase tracking-wider text-[#c6aa70]">
                                        Investigation Hint
                                    </p>

                                    <p class="mt-2 text-sm leading-6 text-[#d5dce4]">
                                        {{ $hint->content }}
                                    </p>
                                </div>

                                <p class="mt-3 text-xs text-[#9bafc2]">
                                    Petunjuk ini sudah dibuka dan dapat dibaca kembali.
                                </p>

                            @elseif ($hint->is_next)

                                <p class="mt-3 text-sm leading-6 text-[#9bafc2]">
                                    Petunjuk berikutnya sudah tersedia.
                                    Membuka hint akan memengaruhi skor akhir investigasi.
                                </p>

                                @if ($investigation->status === 'in_progress')
                                    <form method="POST"
                                          action="{{ route('detective.investigations.hints.unlock', [$investigation, $hint]) }}"
                                          class="mt-4">
                                        @csrf

                                        <button type="submit"
                                                class="border border-[#c6aa70] px-4 py-2
                                                       text-sm font-medium text-[#c6aa70]
                                                       transition hover:bg-[#c6aa70]
                                                       hover:text-[#111923]">
                                            Buka Hint {{ $hint->sequence }}
                                        </button>
                                    </form>
                                @endif

                            @else

                                <p class="mt-3 text-sm text-[#9bafc2]">
                                    Buka petunjuk sebelumnya untuk mengakses hint ini.
                                </p>

                            @endif

                        </article>

                    @empty
                        <p class="border border-[#304052] bg-[#1c2937]
                                  p-5 text-sm text-[#9bafc2]">
                            Belum ada hint untuk kasus ini.
                        </p>
                    @endforelse

                </div>
            </section>

            {{-- Conclusion Submission --}}
            <section class="border border-[#405164] bg-[#1c2937] p-6 sm:p-8">

                <p class="text-xs uppercase tracking-[0.25em] text-[#c6aa70]">
                    Final Investigation
                </p>

                <h3 class="mt-3 font-serif text-2xl text-[#f1ede4]">
                    Submit Conclusion
                </h3>

                @if ($investigation->status === 'in_progress')

                    <p class="mt-3 max-w-2xl text-sm leading-6 text-[#9bafc2]">
                        Tentukan tersangka, motif, dan evidence pendukung
                        untuk menyelesaikan investigasi.
                    </p>

                    <a href="{{ route('detective.investigations.conclusion.create', $investigation) }}"
                       class="mt-5 inline-flex items-center bg-[#c6aa70]
                              px-5 py-3 text-sm font-semibold text-[#111923]
                              transition hover:bg-[#ddc18a]">
                        Prepare Conclusion &rarr;
                    </a>

                @else

                    <p class="mt-3 text-sm text-[#b8ddc5]">
                        Investigasi telah diselesaikan.
                    </p>

                @endif

            </section>

        </div>
    </div>
</x-app-layout>