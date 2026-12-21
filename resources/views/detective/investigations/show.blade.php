<x-app-layout>
    <x-slot name="header">
        <div>
            <p class="text-xs uppercase tracking-[0.3em] text-gray-500">
                Active Investigation
            </p>
            <h2 class="mt-2 text-2xl font-semibold text-gray-900">
                {{ $investigation->caseFile->title }}
            </h2>
        </div>
    </x-slot>

    <div class="py-10">
        <div class="mx-auto max-w-6xl space-y-6 px-4 sm:px-6 lg:px-8">

            @if (session('success'))
                <div class="rounded-lg border border-green-200 bg-green-50 p-4 text-sm text-green-800">
                    {{ session('success') }}
                </div>
            @endif

            @if ($errors->any())
                <div class="rounded-lg border border-red-200 bg-red-50 p-4 text-sm text-red-800">
                    @foreach ($errors->all() as $error)
                        <p>{{ $error }}</p>
                    @endforeach
                </div>
            @endif

            {{-- INVESTIGATION OVERVIEW --}}
            <section class="rounded-xl border border-gray-200 bg-white p-6 shadow-sm sm:p-8">
                <div class="flex flex-wrap items-center justify-between gap-3">
                    <span class="font-mono text-xs text-gray-500">
                        {{ $investigation->caseFile->case_code }}
                    </span>

                    <span class="rounded-full bg-amber-100 px-3 py-1 text-xs font-medium text-amber-800">
                        {{ str_replace('_', ' ', ucfirst($investigation->status)) }}
                    </span>
                </div>

                <h1 class="mt-4 text-2xl font-semibold text-gray-900">
                    Investigation Workspace
                </h1>

                <p class="mt-2 text-sm leading-6 text-gray-600">
                    {{ $investigation->caseFile->synopsis }}
                </p>

                <div class="mt-6 grid gap-4 sm:grid-cols-3">
                    <div class="rounded-lg bg-gray-50 p-4">
                        <p class="text-xs text-gray-500">Started At</p>
                        <p class="mt-1 text-sm font-semibold text-gray-900">
                            {{ $investigation->started_at?->format('d M Y, H:i') }}
                        </p>
                    </div>

                    <div class="rounded-lg bg-gray-50 p-4">
                        <p class="text-xs text-gray-500">Evidence Discovered</p>
                        <p class="mt-1 text-sm font-semibold text-gray-900">
                            {{ $investigation->discoveries->whereNotNull('evidence_id')->count() }}
                            / {{ $evidences->count() }}
                        </p>
                    </div>

                    <div class="rounded-lg bg-gray-50 p-4">
                        <p class="text-xs text-gray-500">Hints Used</p>
                        <p class="mt-1 text-sm font-semibold text-gray-900">
                            {{ $investigation->hints_used }}
                        </p>
                    </div>
                </div>
            </section>

            {{-- EVIDENCE ARCHIVE --}}
            <section class="rounded-xl border border-gray-200 bg-white p-6 shadow-sm sm:p-8">
                <div class="flex flex-wrap items-center justify-between gap-3">
                    <div>
                        <p class="text-xs uppercase tracking-[0.2em] text-gray-500">
                            Investigation Records
                        </p>
                        <h3 class="mt-1 text-xl font-semibold text-gray-900">
                            Evidence Archive
                        </h3>
                    </div>

                    <span class="text-sm text-gray-500">
                        {{ $investigation->discoveries->whereNotNull('evidence_id')->count() }}
                        / {{ $evidences->count() }} discovered
                    </span>
                </div>

                <div class="mt-6 space-y-4">
                    @forelse ($evidences as $evidence)
                        <article class="rounded-lg border border-gray-200 p-4 sm:p-5">

                            @if ($evidence->is_locked)
                                {{-- LOCKED: DO NOT SHOW TITLE OR DESCRIPTION --}}
                                <div class="flex flex-wrap items-start justify-between gap-3">
                                    <div>
                                        <span class="font-mono text-xs text-gray-400">
                                            RESTRICTED RECORD
                                        </span>
                                        <h4 class="mt-1 font-semibold text-gray-700">
                                            Evidence Terkunci
                                        </h4>
                                        <p class="mt-2 text-sm text-gray-500">
                                            {{ $evidence->unlock_hint ?: 'Temukan evidence sebelumnya untuk membuka arsip ini.' }}
                                        </p>
                                    </div>

                                    <span class="rounded-full bg-gray-100 px-3 py-1 text-xs text-gray-500">
                                        Locked
                                    </span>
                                </div>

                            @elseif ($evidence->is_discovered)
                                {{-- DISCOVERED: SHOW FULL DETAILS --}}
                                <div class="flex flex-wrap items-start justify-between gap-3">
                                    <div>
                                        <span class="font-mono text-xs text-gray-500">
                                            {{ $evidence->code }}
                                        </span>
                                        <h4 class="mt-1 text-lg font-semibold text-gray-900">
                                            {{ $evidence->title }}
                                        </h4>
                                    </div>

                                    <span class="rounded-full bg-green-100 px-3 py-1 text-xs font-medium text-green-700">
                                        Discovered
                                    </span>
                                </div>

                                <p class="mt-3 text-sm leading-6 text-gray-600">
                                    {{ $evidence->description ?: $evidence->summary }}
                                </p>

                                @if ($evidence->summary)
                                    <div class="mt-3 rounded-lg bg-gray-50 p-3">
                                        <p class="text-xs font-medium uppercase tracking-wider text-gray-500">
                                            Summary
                                        </p>
                                        <p class="mt-1 text-sm text-gray-700">
                                            {{ $evidence->summary }}
                                        </p>
                                    </div>
                                @endif

                                <div class="mt-3 flex flex-wrap items-center gap-3 text-xs text-gray-500">
                                    <span>Type: {{ ucfirst($evidence->type) }}</span>

                                    @if ($evidence->file_path)
                                        <a
                                            href="{{ asset('storage/' . $evidence->file_path) }}"
                                            target="_blank"
                                            rel="noopener noreferrer"
                                            class="font-medium text-blue-700 hover:underline"
                                        >
                                            Open Attachment
                                        </a>
                                    @endif
                                </div>

                            @else
                                {{-- AVAILABLE: SHOW TITLE AND SUMMARY ONLY --}}
                                <div class="flex flex-wrap items-start justify-between gap-3">
                                    <div>
                                        <span class="font-mono text-xs text-gray-500">
                                            {{ $evidence->code }}
                                        </span>
                                        <h4 class="mt-1 text-lg font-semibold text-gray-900">
                                            {{ $evidence->title }}
                                        </h4>
                                    </div>

                                    <span class="rounded-full bg-blue-100 px-3 py-1 text-xs font-medium text-blue-700">
                                        Available
                                    </span>
                                </div>

                                @if ($evidence->summary)
                                    <p class="mt-3 text-sm leading-6 text-gray-600">
                                        {{ $evidence->summary }}
                                    </p>
                                @endif

                                @if ($investigation->status === 'in_progress')
                                    <form
                                        method="POST"
                                        action="{{ route('detective.investigations.evidences.discover', [$investigation, $evidence]) }}"
                                        class="mt-4"
                                    >
                                        @csrf

                                        <button
                                            type="submit"
                                            class="rounded-lg bg-gray-900 px-4 py-2 text-sm font-medium text-white transition hover:bg-gray-700"
                                        >
                                            Inspect Evidence
                                        </button>
                                    </form>
                                @endif
                            @endif

                        </article>
                    @empty
                        <p class="rounded-lg bg-gray-50 p-5 text-sm text-gray-500">
                            Belum ada evidence yang tersedia untuk kasus ini.
                        </p>
                    @endforelse
                </div>
            </section>

            {{-- CLUE ARCHIVE --}}
            <section class="rounded-xl border border-gray-200 bg-white p-6 shadow-sm sm:p-8">
                <div class="flex flex-wrap items-center justify-between gap-3">
                    <div>
                        <p class="text-xs uppercase tracking-[0.2em] text-gray-500">
                            Investigation Leads
                        </p>
                        <h3 class="mt-1 text-xl font-semibold text-gray-900">
                            Clue Archive
                        </h3>
                    </div>

                    <span class="text-sm text-gray-500">
                        {{ $investigation->discoveries->whereNotNull('clue_id')->count() }}
                        / {{ $clues->count() }} discovered
                    </span>
                </div>

                <div class="mt-6 space-y-4">
                    @forelse ($clues as $clue)
                        <article class="rounded-lg border border-gray-200 p-4 sm:p-5">

                            @if ($clue->is_locked)
                                {{-- LOCKED CLUE --}}
                                <div class="flex flex-wrap items-start justify-between gap-3">
                                    <div>
                                        <span class="font-mono text-xs text-gray-400">
                                            RESTRICTED LEAD
                                        </span>
                                        <h4 class="mt-1 font-semibold text-gray-700">
                                            Clue Terkunci
                                        </h4>
                                        <p class="mt-2 text-sm text-gray-500">
                                            Temukan clue sebelumnya untuk membuka petunjuk ini.
                                        </p>
                                    </div>

                                    <span class="rounded-full bg-gray-100 px-3 py-1 text-xs text-gray-500">
                                        Locked
                                    </span>
                                </div>

                            @elseif ($clue->is_discovered)
                                {{-- DISCOVERED CLUE --}}
                                <div class="flex flex-wrap items-start justify-between gap-3">
                                    <div>
                                        <span class="font-mono text-xs text-gray-500">
                                            {{ $clue->code }}
                                        </span>
                                        <h4 class="mt-1 text-lg font-semibold text-gray-900">
                                            {{ $clue->title }}
                                        </h4>
                                    </div>

                                    <span class="rounded-full bg-green-100 px-3 py-1 text-xs font-medium text-green-700">
                                        Discovered
                                    </span>
                                </div>

                                <p class="mt-3 text-sm leading-6 text-gray-600">
                                    {{ $clue->description ?: 'Tidak ada deskripsi tambahan.' }}
                                </p>

                            @else
                                {{-- AVAILABLE CLUE --}}
                                <div class="flex flex-wrap items-start justify-between gap-3">
                                    <div>
                                        <span class="font-mono text-xs text-gray-500">
                                            {{ $clue->code }}
                                        </span>
                                        <h4 class="mt-1 text-lg font-semibold text-gray-900">
                                            {{ $clue->title }}
                                        </h4>
                                    </div>

                                    <span class="rounded-full bg-blue-100 px-3 py-1 text-xs font-medium text-blue-700">
                                        Available
                                    </span>
                                </div>

                                @if ($investigation->status === 'in_progress')
                                    <form
                                        method="POST"
                                        action="{{ route('detective.investigations.clues.discover', [$investigation, $clue]) }}"
                                        class="mt-4"
                                    >
                                        @csrf

                                        <button
                                            type="submit"
                                            class="rounded-lg bg-gray-900 px-4 py-2 text-sm font-medium text-white transition hover:bg-gray-700"
                                        >
                                            Investigate Clue
                                        </button>
                                    </form>
                                @endif
                            @endif

                        </article>
                    @empty
                        <p class="rounded-lg bg-gray-50 p-5 text-sm text-gray-500">
                            Belum ada clue yang tersedia untuk kasus ini.
                        </p>
                    @endforelse
                </div>
            </section>

{{-- HINT SYSTEM --}}
<section class="rounded-xl border border-gray-200 bg-white p-6 shadow-sm sm:p-8">
    <div class="flex flex-wrap items-center justify-between gap-3">
        <div>
            <p class="text-xs uppercase tracking-[0.2em] text-gray-500">
                Investigation Assistance
            </p>
            <h3 class="mt-1 text-xl font-semibold text-gray-900">
                Hint System
            </h3>
            <p class="mt-1 text-sm text-gray-500">
                Petunjuk tersedia secara berurutan.
            </p>
        </div>

        <span class="rounded-full bg-amber-100 px-3 py-1 text-xs font-medium text-amber-800">
            {{ $investigation->hints_used }} / {{ $hints->count() }} Used
        </span>
    </div>

    <div class="mt-6 space-y-4">
        @forelse ($hints as $hint)
            <article class="rounded-lg border border-gray-200 p-4 sm:p-5">
                <div class="flex flex-wrap items-center justify-between gap-3">
                    <div>
                        <span class="font-mono text-xs text-gray-500">
                            HINT {{ str_pad($hint->sequence, 2, '0', STR_PAD_LEFT) }}
                        </span>

                        <h4 class="mt-1 font-semibold text-gray-900">
                            Petunjuk {{ $hint->sequence }}
                        </h4>
                    </div>

                    @if ($hint->is_unlocked)
                        <span class="rounded-full bg-green-100 px-3 py-1 text-xs font-medium text-green-700">
                            Unlocked
                        </span>
                    @elseif ($hint->is_next)
                        <span class="rounded-full bg-blue-100 px-3 py-1 text-xs font-medium text-blue-700">
                            Available
                        </span>
                    @else
                        <span class="rounded-full bg-gray-100 px-3 py-1 text-xs text-gray-500">
                            Locked
                        </span>
                    @endif
                </div>

                @if ($hint->is_unlocked)
                    <div class="mt-4 rounded-lg bg-amber-50 p-4">
                        <p class="text-xs font-semibold uppercase tracking-wider text-amber-800">
                            Investigation Hint
                        </p>

                        <p class="mt-2 text-sm leading-6 text-gray-700">
                            {{ $hint->content }}
                        </p>
                    </div>

                    <p class="mt-2 text-xs text-gray-400">
                        Petunjuk ini sudah dibuka dan dapat dibaca kembali.
                    </p>

                @elseif ($hint->is_next)
                    <p class="mt-3 text-sm text-gray-600">
                        Petunjuk berikutnya sudah tersedia. Membuka hint akan memengaruhi skor akhir investigasi.
                    </p>

                    @if ($investigation->status === 'in_progress')
                        <form
                            method="POST"
                            action="{{ route('detective.investigations.hints.unlock', [$investigation, $hint]) }}"
                            class="mt-4"
                        >
                            @csrf

                            <button
                                type="submit"
                                class="rounded-lg bg-gray-900 px-4 py-2 text-sm font-medium text-white transition hover:bg-gray-700"
                            >
                                Buka Hint {{ $hint->sequence }}
                            </button>
                        </form>
                    @endif

                @else
                    <p class="mt-3 text-sm text-gray-500">
                        Buka petunjuk sebelumnya untuk mengakses hint ini.
                    </p>
                @endif
            </article>
        @empty
            <p class="rounded-lg bg-gray-50 p-5 text-sm text-gray-500">
                Belum ada hint untuk kasus ini.
            </p>
        @endforelse
    </div>
</section>

{{-- CONCLUSION SUBMISSION --}}
<section class="rounded-xl border border-gray-200 bg-white p-6 shadow-sm">
    <h3 class="text-xl font-semibold text-gray-900">
        Submit Conclusion
    </h3>

    @if ($investigation->status === 'in_progress')
        <p class="mt-2 text-sm text-gray-600">
            Tentukan tersangka, motif, dan evidence pendukung
            untuk menyelesaikan investigasi.
        </p>

        <a
            href="{{ route('detective.investigations.conclusion.create', $investigation) }}"
            class="mt-4 inline-block rounded-lg bg-gray-900 px-5 py-3 text-sm font-medium text-white hover:bg-gray-700"
        >
            Prepare Conclusion
        </a>
    @else
        <p class="mt-2 text-sm text-green-700">
            Investigasi telah diselesaikan.
        </p>
    @endif
</section>

</div>
    </div>
</x-app-layout>
