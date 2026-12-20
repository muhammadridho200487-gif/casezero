<x-app-layout>
    <x-slot name="header">
        <div class="flex items-center justify-between">
            <h2 class="font-semibold text-xl text-gray-800 leading-tight">
                Detail Clue
            </h2>

            <a href="{{ route('admin.clues.edit', $clue) }}"
               class="px-4 py-2 bg-gray-900 text-white rounded-lg hover:bg-gray-700">
                Edit Clue
            </a>
        </div>
    </x-slot>

    <div class="py-8">
        <div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8">

            @if (session('success'))
                <div class="mb-4 p-4 bg-green-100 text-green-800 rounded-lg">
                    {{ session('success') }}
                </div>
            @endif

            @if (session('error'))
                <div class="mb-4 p-4 bg-red-100 text-red-800 rounded-lg">
                    {{ session('error') }}
                </div>
            @endif

            <div class="bg-white shadow-sm rounded-xl border border-gray-200 overflow-hidden">

                <div class="p-6 border-b border-gray-200">
                    <p class="text-sm text-gray-500 mb-1">
                        {{ $clue->code }}
                    </p>

                    <h3 class="text-2xl font-semibold text-gray-900">
                        {{ $clue->title }}
                    </h3>
                </div>

                <div class="p-6 space-y-6">

                    <div>
                        <h4 class="text-sm font-semibold text-gray-500 uppercase mb-2">
                            Informasi Case
                        </h4>

                        <p class="text-gray-900">
                            {{ $clue->caseFile->code }} - {{ $clue->caseFile->title }}
                        </p>
                    </div>

                    <div>
                        <h4 class="text-sm font-semibold text-gray-500 uppercase mb-2">
                            Deskripsi Clue
                        </h4>

                        <p class="text-gray-700 whitespace-pre-line">
                            {{ $clue->description ?: 'Belum ada deskripsi.' }}
                        </p>
                    </div>

                    <div>
                        <h4 class="text-sm font-semibold text-gray-500 uppercase mb-2">
                            Prasyarat Clue
                        </h4>

                        @if ($clue->prerequisite)
                            <a href="{{ route('admin.clues.show', $clue->prerequisite) }}"
                               class="text-blue-600 hover:text-blue-800">
                                {{ $clue->prerequisite->code }} - {{ $clue->prerequisite->title }}
                            </a>
                        @else
                            <p class="text-gray-500">
                                Tidak memiliki prasyarat.
                            </p>
                        @endif
                    </div>

                    <div>
                        <h4 class="text-sm font-semibold text-gray-500 uppercase mb-2">
                            Clue yang Bergantung
                        </h4>

                        @forelse ($clue->dependentClues as $dependent)
                            <p class="text-gray-700 mb-1">
                                {{ $dependent->code }} - {{ $dependent->title }}
                            </p>
                        @empty
                            <p class="text-gray-500">
                                Belum ada Clue yang bergantung pada petunjuk ini.
                            </p>
                        @endforelse
                    </div>

                    <div>
                        <h4 class="text-sm font-semibold text-gray-500 uppercase mb-2">
                            Urutan Clue
                        </h4>

                        <p class="text-gray-900">
                            {{ $clue->sort_order }}
                        </p>
                    </div>

                    <div>
                        <h4 class="text-sm font-semibold text-gray-500 uppercase mb-2">
                            Dibuat
                        </h4>

                        <p class="text-gray-700">
                            {{ $clue->created_at->format('d M Y, H:i') }}
                        </p>
                    </div>

                </div>

                <div class="px-6 py-4 bg-gray-50 border-t border-gray-200">
                    <a href="{{ route('admin.clues.index') }}"
                       class="px-4 py-2 bg-gray-200 text-gray-800 rounded-lg hover:bg-gray-300">
                        Kembali ke Daftar Clue
                    </a>
                </div>

            </div>

        </div>
    </div>
</x-app-layout>
