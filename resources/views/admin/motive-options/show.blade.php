<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            Detail Motive Option
        </h2>
    </x-slot>

    <div class="py-8">
        <div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="bg-white shadow-sm rounded-xl p-6">

                <div class="grid grid-cols-1 md:grid-cols-2 gap-6 mb-6">
                    <div>
                        <p class="text-sm text-gray-500 mb-1">Case</p>
                        <p class="font-semibold text-gray-800">
                            {{ $motiveOption->caseFile->title }}
                        </p>
                    </div>

                    <div>
                        <p class="text-sm text-gray-500 mb-1">Kode Case</p>
                        <p class="font-semibold text-gray-800">
                            {{ $motiveOption->caseFile->case_code }}
                        </p>
                    </div>

                    <div>
                        <p class="text-sm text-gray-500 mb-1">Kode Motif</p>
                        <p class="font-semibold text-gray-800">
                            {{ $motiveOption->code }}
                        </p>
                    </div>

                    <div>
                        <p class="text-sm text-gray-500 mb-1">Judul Motif</p>
                        <p class="font-semibold text-gray-800">
                            {{ $motiveOption->title }}
                        </p>
                    </div>

                    <div>
                        <p class="text-sm text-gray-500 mb-1">Urutan Tampilan</p>
                        <p class="font-semibold text-gray-800">
                            {{ $motiveOption->sort_order }}
                        </p>
                    </div>

                    <div>
                        <p class="text-sm text-gray-500 mb-1">Dibuat</p>
                        <p class="font-semibold text-gray-800">
                            {{ $motiveOption->created_at->format('d M Y H:i') }}
                        </p>
                    </div>
                </div>

                <div class="border-t pt-6">
                    <h3 class="font-semibold text-gray-800 mb-3">
                        Deskripsi Motif
                    </h3>

                    <div class="bg-gray-50 rounded-lg p-5 text-gray-700 whitespace-pre-line">
                        {{ $motiveOption->description ?: 'Tidak ada deskripsi.' }}
                    </div>
                </div>

                <div class="mt-6 flex justify-end gap-3">
                    <a href="{{ route('admin.motive-options.index') }}"
                       class="px-4 py-2 bg-gray-200 text-gray-800 rounded-lg">
                        Kembali
                    </a>

                    <a href="{{ route('admin.motive-options.edit', $motiveOption) }}"
                       class="px-4 py-2 bg-gray-800 text-white rounded-lg hover:bg-gray-700">
                        Edit Motive Option
                    </a>
                </div>

            </div>
        </div>
    </div>
</x-app-layout>
