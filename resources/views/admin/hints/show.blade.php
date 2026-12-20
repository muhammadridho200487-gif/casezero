<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            Detail Hint
        </h2>
    </x-slot>

    <div class="py-8">
        <div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="bg-white shadow-sm rounded-xl p-6">

                <div class="grid grid-cols-1 md:grid-cols-2 gap-6 mb-6">
                    <div>
                        <p class="text-sm text-gray-500 mb-1">Case</p>
                        <p class="font-semibold text-gray-800">
                            {{ $hint->caseFile->title }}
                        </p>
                    </div>

                    <div>
                        <p class="text-sm text-gray-500 mb-1">Kode Case</p>
                        <p class="font-semibold text-gray-800">
                            {{ $hint->caseFile->case_code }}
                        </p>
                    </div>

                    <div>
                        <p class="text-sm text-gray-500 mb-1">Urutan Hint</p>
                        <p class="font-semibold text-gray-800">
                            Hint ke-{{ $hint->sequence }}
                        </p>
                    </div>

                    <div>
                        <p class="text-sm text-gray-500 mb-1">Dibuat</p>
                        <p class="font-semibold text-gray-800">
                            {{ $hint->created_at->format('d M Y H:i') }}
                        </p>
                    </div>
                </div>

                <div class="border-t pt-6">
                    <h3 class="font-semibold text-gray-800 mb-3">
                        Isi Petunjuk
                    </h3>

                    <div class="bg-gray-50 rounded-lg p-5 text-gray-700 whitespace-pre-line">
                        {{ $hint->content }}
                    </div>
                </div>

                <div class="mt-6 flex justify-end gap-3">
                    <a href="{{ route('admin.hints.index') }}"
                       class="px-4 py-2 bg-gray-200 text-gray-800 rounded-lg">
                        Kembali
                    </a>

                    <a href="{{ route('admin.hints.edit', $hint) }}"
                       class="px-4 py-2 bg-gray-800 text-white rounded-lg hover:bg-gray-700">
                        Edit Hint
                    </a>
                </div>

            </div>
        </div>
    </div>
</x-app-layout>
