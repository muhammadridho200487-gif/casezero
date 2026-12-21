<x-app-layout>
    <x-slot name="header">
        <div>
            <p class="text-xs uppercase tracking-[0.3em] text-gray-500">
                CaseZero / Investigation Archive
            </p>
            <h2 class="mt-2 text-2xl font-semibold text-gray-900">
                Available Cases
            </h2>
        </div>
    </x-slot>

    <div class="py-10">
        <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">

            <div class="mb-8">
                <p class="max-w-2xl text-sm leading-6 text-gray-600">
                    Pilih berkas investigasi yang tersedia.
                    Periksa informasi kasus sebelum memulai penyelidikan.
                </p>
            </div>

            @if (session('success'))
                <div class="mb-6 rounded-lg border border-green-200 bg-green-50 p-4 text-sm text-green-800">
                    {{ session('success') }}
                </div>
            @endif

            @if ($cases->isEmpty())
                <div class="rounded-xl border border-gray-200 bg-white p-10 text-center">
                    <p class="text-lg font-semibold text-gray-800">
                        Belum ada kasus tersedia
                    </p>
                    <p class="mt-2 text-sm text-gray-500">
                        Kasus akan muncul setelah Admin memublikasikannya.
                    </p>
                </div>
            @else
                <div class="grid gap-6 md:grid-cols-2 lg:grid-cols-3">
                    @foreach ($cases as $caseFile)
                        <article class="flex flex-col rounded-xl border border-gray-200 bg-white p-6 shadow-sm">

                            <div class="mb-4 flex items-center justify-between">
                                <span class="font-mono text-xs tracking-wider text-gray-500">
                                    {{ $caseFile->case_code }}
                                </span>

                                <span class="rounded-full bg-gray-100 px-3 py-1 text-xs text-gray-600">
                                    {{ ucfirst($caseFile->difficulty) }}
                                </span>
                            </div>

                            <p class="text-xs uppercase tracking-widest text-amber-700">
                                {{ $caseFile->genre?->name ?? 'Unclassified' }}
                            </p>

                            <h3 class="mt-2 text-xl font-semibold text-gray-900">
                                {{ $caseFile->title }}
                            </h3>

                            <p class="mt-3 flex-1 text-sm leading-6 text-gray-600">
                                {{ $caseFile->synopsis }}
                            </p>

                            <div class="mt-5 flex items-center justify-between border-t border-gray-100 pt-4">
                                <span class="text-xs text-gray-500">
                                    {{ $caseFile->characters_count }} Suspects
                                </span>

                                <a href="{{ route('detective.cases.show', $caseFile) }}"
                                   class="rounded-lg bg-gray-900 px-4 py-2 text-sm font-medium text-white transition hover:bg-gray-700">
                                    Open Case
                                </a>
                            </div>

                        </article>
                    @endforeach
                </div>

                <div class="mt-8">
                    {{ $cases->links() }}
                </div>
            @endif

        </div>
    </div>
</x-app-layout>
