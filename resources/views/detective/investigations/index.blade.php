<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            Investigation History
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">

            <div class="bg-white shadow-sm rounded-lg p-6">

                <div class="flex justify-between items-center mb-6">
                    <div>
                        <h1 class="text-2xl font-bold text-gray-900">
                            Investigation History
                        </h1>

                        <p class="text-gray-600 mt-1">
                            Review your previous investigations and continue active cases.
                        </p>
                    </div>

                    <a href="{{ route('detective.cases.index') }}"
                       class="bg-gray-800 text-white px-4 py-2 rounded-lg">
                        Case Archive
                    </a>
                </div>

                @forelse ($investigations as $investigation)

                    @php
                        $submission = $investigation->submissions->first();
                    @endphp

                    <div class="border border-gray-300 rounded-lg p-5 mb-4">

                        <div class="flex flex-wrap justify-between items-start gap-3">

                            <div>
                                <p class="text-sm text-gray-500">
                                    {{ $investigation->caseFile->case_code }}
                                </p>

                                <h2 class="text-xl font-bold text-gray-900">
                                    {{ $investigation->caseFile->title }}
                                </h2>

                                <p class="text-sm text-gray-600">
                                    Genre:
                                    {{ $investigation->caseFile->genre?->name ?? '-' }}
                                </p>
                            </div>

                            @if ($investigation->status === 'completed')
                                <span class="bg-green-100 text-green-800 px-3 py-1 rounded-full text-sm">
                                    Completed
                                </span>
                            @elseif ($investigation->status === 'in_progress')
                                <span class="bg-yellow-100 text-yellow-800 px-3 py-1 rounded-full text-sm">
                                    In Progress
                                </span>
                            @else
                                <span class="bg-gray-100 text-gray-800 px-3 py-1 rounded-full text-sm">
                                    {{ ucfirst($investigation->status) }}
                                </span>
                            @endif

                        </div>

                        <div class="grid grid-cols-1 sm:grid-cols-3 gap-4 mt-4">

                            <div>
                                <p class="text-sm text-gray-500">Score</p>

                                <p class="font-semibold">
                                    {{ $submission ? $submission->score . '/100' : '-' }}
                                </p>
                            </div>

                            <div>
                                <p class="text-sm text-gray-500">Hints Used</p>

                                <p class="font-semibold">
                                    {{ $investigation->hints_used }}
                                </p>
                            </div>

                            <div>
                                <p class="text-sm text-gray-500">Started At</p>

                                <p class="font-semibold">
                                    {{ $investigation->started_at?->format('d M Y, H:i') ?? '-' }}
                                </p>
                            </div>

                        </div>

                        <div class="flex flex-wrap gap-2 mt-5">

                            @if ($investigation->status === 'in_progress')

                                <a href="{{ route('detective.investigations.show', $investigation) }}"
                                   class="bg-blue-600 text-white px-4 py-2 rounded-lg">
                                    Continue Investigation
                                </a>

                            @elseif ($investigation->status === 'completed')

                                <a href="{{ route('detective.investigations.result', $investigation) }}"
                                   class="bg-gray-800 text-white px-4 py-2 rounded-lg">
                                    View Result
                                </a>

                                @if ($investigation->caseFile->status === 'published')

                                    <form method="POST"
                                          action="{{ route('detective.cases.start', $investigation->caseFile) }}">
                                        @csrf

                                        <button type="submit"
                                                class="bg-blue-600 text-white px-4 py-2 rounded-lg">
                                            Replay Case
                                        </button>
                                    </form>

                                @endif

                            @endif

                        </div>

                    </div>

                @empty

                    <div class="text-center py-10">
                        <h3 class="text-lg font-semibold">
                            No Investigation History
                        </h3>

                        <p class="text-gray-500 mt-2">
                            Start investigating a case from the Case Archive.
                        </p>
                    </div>

                @endforelse

                <div class="mt-6">
                    {{ $investigations->links() }}
                </div>

            </div>

        </div>
    </div>
</x-app-layout>