<x-app-layout>
    <x-slot name="header">
        <div class="flex items-center justify-between">
            <h2 class="font-semibold text-xl text-gray-800">Detail Solution</h2>
            <a href="{{ route('admin.solutions.index') }}"
               class="px-4 py-2 bg-gray-200 rounded-lg">Kembali</a>
        </div>
    </x-slot>

    <div class="py-8">
        <div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8 space-y-5">

            @if(session('success'))
                <div class="p-4 bg-green-100 text-green-800 rounded-lg">
                    {{ session('success') }}
                </div>
            @endif

            <div class="bg-amber-50 border border-amber-200 rounded-xl p-5">
                <p class="text-sm font-semibold text-amber-800">ARSIP RAHASIA — ADMIN ONLY</p>
                <p class="text-sm text-amber-700 mt-1">
                    Informasi ini berisi jawaban sebenarnya dari kasus investigasi.
                </p>
            </div>

            <div class="bg-white shadow-sm rounded-xl p-6 space-y-5">
                <div>
                    <p class="text-sm text-gray-500">Case</p>
                    <h3 class="text-lg font-semibold text-gray-900">
                        {{ $solution->caseFile->case_code }} - {{ $solution->caseFile->title }}
                    </h3>
                </div>

                <div>
                    <p class="text-sm text-gray-500">Pelaku sebenarnya</p>
                    <p class="font-semibold text-gray-900">{{ $solution->culprit->name }}</p>
                    <p class="text-sm text-gray-600">{{ $solution->culprit->role }}</p>
                </div>

                <div>
                    <p class="text-sm text-gray-500">Motif yang benar</p>
                    <p class="font-semibold text-gray-900">
                        {{ $solution->correctMotive->code }} - {{ $solution->correctMotive->title }}
                    </p>
                    <p class="text-sm text-gray-600">
                        {{ $solution->correctMotive->description }}
                    </p>
                </div>

                <div>
                    <p class="text-sm text-gray-500 mb-2">Penjelasan Solusi</p>
                    <div class="bg-gray-50 rounded-lg p-4 text-gray-700 whitespace-pre-line">
                        {{ $solution->explanation }}
                    </div>
                </div>

                <div>
                    <p class="text-sm text-gray-500 mb-2">Evidence Kunci</p>
                    <div class="space-y-2">
                        @forelse($solution->evidences as $mapping)
                            <div class="border rounded-lg p-3">
                                <p class="font-medium text-gray-800">
                                    {{ $mapping->evidence->code }} - {{ $mapping->evidence->title }}
                                </p>
                                <p class="text-sm text-gray-500">
                                    {{ $mapping->evidence->type }}
                                </p>
                            </div>
                        @empty
                            <p class="text-sm text-gray-500">Belum ada evidence kunci.</p>
                        @endforelse
                    </div>
                </div>

                <div class="flex justify-end gap-3 pt-3 border-t">
                    <a href="{{ route('admin.solutions.edit', $solution) }}"
                       class="px-4 py-2 bg-gray-900 text-white rounded-lg hover:bg-gray-700">
                        Edit Solution
                    </a>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
