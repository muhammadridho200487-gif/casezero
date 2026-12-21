<x-app-layout>
    <x-slot name="header">
        <div>
            <p class="text-xs uppercase tracking-[0.3em] text-gray-500">
                Investigation Archive / {{ $caseFile->case_code }}
            </p>
            <h2 class="mt-2 text-2xl font-semibold text-gray-900">
                {{ $caseFile->title }}
            </h2>
        </div>
    </x-slot>

    <div class="py-10">
        <div class="mx-auto max-w-5xl space-y-6 px-4 sm:px-6 lg:px-8">

            <a href="{{ route('detective.cases.index') }}"
               class="text-sm text-gray-500 hover:text-gray-900">
                &larr; Back to Case Archive
            </a>

            <section class="rounded-xl border border-gray-200 bg-white p-6 shadow-sm sm:p-8">
                <div class="flex flex-wrap items-center justify-between gap-3">
                    <span class="font-mono text-sm text-gray-500">
                        {{ $caseFile->case_code }}
                    </span>

                    <span class="rounded-full bg-gray-100 px-3 py-1 text-xs text-gray-600">
                        {{ ucfirst($caseFile->difficulty) }}
                    </span>
                </div>

                <p class="mt-6 text-xs uppercase tracking-[0.25em] text-amber-700">
                    {{ $caseFile->genre?->name }}
                </p>

                <h1 class="mt-2 text-3xl font-semibold text-gray-900">
                    {{ $caseFile->title }}
                </h1>

                <p class="mt-2 text-sm italic text-gray-500">
                    {{ $caseFile->tagline }}
                </p>

                <div class="mt-8 border-t border-gray-100 pt-6">
                    <h3 class="text-sm font-semibold uppercase tracking-wider text-gray-500">
                        Case Briefing
                    </h3>

                    <p class="mt-3 whitespace-pre-line text-sm leading-7 text-gray-700">
                        {{ $caseFile->briefing }}
                    </p>
                </div>

                @if ($caseFile->chronology)
                    <div class="mt-8 border-t border-gray-100 pt-6">
                        <h3 class="text-sm font-semibold uppercase tracking-wider text-gray-500">
                            Initial Chronology
                        </h3>

                        <p class="mt-3 whitespace-pre-line text-sm leading-7 text-gray-700">
                            {{ $caseFile->chronology }}
                        </p>
                    </div>
                @endif
            </section>

            <section class="rounded-xl border border-gray-200 bg-white p-6 shadow-sm sm:p-8">
                <h3 class="text-lg font-semibold text-gray-900">
                    Persons of Interest
                </h3>

                <p class="mt-1 text-sm text-gray-500">
                    Individu yang memiliki keterkaitan dengan kasus ini.
                </p>

                <div class="mt-5 grid gap-4 md:grid-cols-2">
                    @foreach ($caseFile->characters as $character)
                        <div class="rounded-lg border border-gray-200 p-4">
                            <h4 class="font-semibold text-gray-900">
                                {{ $character->name }}
                            </h4>

                            <p class="mt-1 text-xs uppercase tracking-wider text-amber-700">
                                {{ $character->role }}
                            </p>

                            <p class="mt-3 text-sm leading-6 text-gray-600">
                                {{ $character->profile }}
                            </p>
                        </div>
                    @endforeach
                </div>
            </section>

            <section class="rounded-xl border border-gray-200 bg-gray-900 p-6 text-white shadow-sm sm:p-8">
                <p class="text-xs uppercase tracking-[0.25em] text-amber-300">
                    Begin Investigation
                </p>

                <h3 class="mt-3 text-xl font-semibold">
                    Are you ready to investigate?
                </h3>

                <p class="mt-2 text-sm leading-6 text-gray-300">
                    Mulai penyelidikan untuk mengakses evidence, clue,
                    dan informasi investigasi lainnya.
                </p>

                <form action="{{ route('detective.cases.start', $caseFile) }}"
                      method="POST"
                      class="mt-6">
                    @csrf

                    <button type="submit"
                            class="rounded-lg bg-amber-500 px-6 py-3 text-sm font-semibold text-gray-950 transition hover:bg-amber-400">
                        Start / Continue Investigation
                    </button>
                </form>
            </section>

        </div>
    </div>
</x-app-layout>
