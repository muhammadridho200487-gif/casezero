<x-app-layout>
    <x-slot name="header">
        <div class="flex items-center justify-between">
            <h2 class="font-semibold text-xl text-gray-800 leading-tight">
                Detail Evidence
            </h2>

            <a href="{{ route('admin.evidences.edit', $evidence) }}"
               class="px-4 py-2 bg-indigo-600 text-white rounded-md hover:bg-indigo-700">
                Edit Evidence
            </a>
        </div>
    </x-slot>

    <div class="py-8">
        <div class="max-w-4xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white shadow-sm sm:rounded-lg p-6">

                <div class="mb-5">
                    <p class="text-sm text-gray-500">Kode Evidence</p>
                    <p class="font-semibold text-lg">{{ $evidence->code }}</p>
                </div>

                <div class="mb-5">
                    <p class="text-sm text-gray-500">Nama Evidence</p>
                    <p class="font-semibold">{{ $evidence->title }}</p>
                </div>

                <div class="mb-5">
                    <p class="text-sm text-gray-500">Case</p>
                    <p>{{ $evidence->caseFile->code }} - {{ $evidence->caseFile->title }}</p>
                </div>

                <div class="mb-5">
                    <p class="text-sm text-gray-500">Tipe</p>
                    <p>{{ ucfirst($evidence->type) }}</p>
                </div>

                <div class="mb-5">
                    <p class="text-sm text-gray-500">Ringkasan</p>
                    <p>{{ $evidence->summary ?: '-' }}</p>
                </div>

                <div class="mb-5">
                    <p class="text-sm text-gray-500">Deskripsi Lengkap</p>
                    <p class="whitespace-pre-line">{{ $evidence->description ?: '-' }}</p>
                </div>

                <div class="mb-5">
                    <p class="text-sm text-gray-500">Lampiran</p>

                    @if ($evidence->file_path)
                        <a href="{{ asset('storage/' . $evidence->file_path) }}"
                           target="_blank"
                           class="text-indigo-600 hover:underline">
                            Lihat Lampiran
                        </a>
                    @else
                        <p>-</p>
                    @endif
                </div>

                <div class="mb-5">
                    <p class="text-sm text-gray-500">Prasyarat Evidence</p>
                    <p>
                        @if ($evidence->prerequisite)
                            {{ $evidence->prerequisite->code }} -
                            {{ $evidence->prerequisite->title }}
                        @else
                            Tidak ada
                        @endif
                    </p>
                </div>

                <div class="mb-5">
                    <p class="text-sm text-gray-500">Petunjuk Pembuka</p>
                    <p>{{ $evidence->unlock_hint ?: '-' }}</p>
                </div>

                <div class="mb-5">
                    <p class="text-sm text-gray-500">Urutan Evidence</p>
                    <p>{{ $evidence->sort_order }}</p>
                </div>

                <div class="mb-6">
                    <p class="text-sm text-gray-500 mb-2">Evidence yang Bergantung</p>

                    @forelse ($evidence->dependentEvidences as $dependent)
                        <p>{{ $dependent->code }} - {{ $dependent->title }}</p>
                    @empty
                        <p class="text-gray-500">Tidak ada Evidence lanjutan.</p>
                    @endforelse
                </div>

                <a href="{{ route('admin.evidences.index') }}"
                   class="px-4 py-2 bg-gray-200 rounded-md hover:bg-gray-300">
                    Kembali
                </a>

            </div>
        </div>
    </div>
</x-app-layout>
