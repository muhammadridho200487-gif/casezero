<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            Tambah Clue
        </h2>
    </x-slot>

    <div class="py-8">
        <div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8">

            <div class="bg-white shadow-sm rounded-xl p-6 border border-gray-200">

                @if ($errors->any())
                    <div class="mb-5 p-4 bg-red-100 text-red-800 rounded-lg">
                        <ul class="list-disc list-inside">
                            @foreach ($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                @endif

                <form action="{{ route('admin.clues.store') }}" method="POST">
                    @csrf

                    <div class="space-y-5">

                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-1">
                                Case
                            </label>

                            <select name="case_id" id="case_id"
                                    class="w-full border-gray-300 rounded-md shadow-sm"
                                    required>
                                <option value="">Pilih Case</option>

                                @foreach ($cases as $case)
                                    <option value="{{ $case->id }}"
                                        @selected(old('case_id') == $case->id)>
                                        {{ $case->code }} - {{ $case->title }}
                                    </option>
                                @endforeach
                            </select>
                        </div>

                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-1">
                                Kode Clue
                            </label>

                            <input type="text"
                                   name="code"
                                   value="{{ old('code') }}"
                                   placeholder="Contoh: C-001"
                                   class="w-full border-gray-300 rounded-md shadow-sm"
                                   required>
                        </div>

                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-1">
                                Judul Clue
                            </label>

                            <input type="text"
                                   name="title"
                                   value="{{ old('title') }}"
                                   placeholder="Masukkan judul Clue"
                                   class="w-full border-gray-300 rounded-md shadow-sm"
                                   required>
                        </div>

                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-1">
                                Deskripsi
                            </label>

                            <textarea name="description"
                                      rows="5"
                                      placeholder="Masukkan deskripsi petunjuk..."
                                      class="w-full border-gray-300 rounded-md shadow-sm">{{ old('description') }}</textarea>
                        </div>

                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-1">
                                Prasyarat Clue
                            </label>

                            <select name="requires_clue_id"
                                    id="requires_clue_id"
                                    class="w-full border-gray-300 rounded-md shadow-sm">

                                <option value="">Tidak ada prasyarat</option>

                                @foreach ($prerequisites as $prerequisite)
                                    <option value="{{ $prerequisite->id }}"
                                            data-case-id="{{ $prerequisite->case_id }}"
                                            @selected(old('requires_clue_id') == $prerequisite->id)>
                                        {{ $prerequisite->code }} - {{ $prerequisite->title }}
                                        ({{ $prerequisite->caseFile->title }})
                                    </option>
                                @endforeach

                            </select>

                            <p class="text-xs text-gray-500 mt-1">
                                Pilihan prasyarat hanya menampilkan Clue dari Case yang sama.
                            </p>
                        </div>

                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-1">
                                Urutan Clue
                            </label>

                            <input type="number"
                                   name="sort_order"
                                   value="{{ old('sort_order', 0) }}"
                                   min="0"
                                   class="w-full border-gray-300 rounded-md shadow-sm">
                        </div>

                    </div>

                    <div class="flex items-center gap-3 mt-7">
                        <button type="submit"
                                class="px-5 py-2 bg-gray-900 text-white rounded-lg hover:bg-gray-700">
                            Simpan Clue
                        </button>

                        <a href="{{ route('admin.clues.index') }}"
                           class="px-5 py-2 bg-gray-200 text-gray-800 rounded-lg hover:bg-gray-300">
                            Kembali
                        </a>
                    </div>

                </form>
            </div>

        </div>
    </div>

    <script>
        document.addEventListener('DOMContentLoaded', function () {
            const caseSelect = document.getElementById('case_id');
            const prerequisiteSelect = document.getElementById('requires_clue_id');

            function filterPrerequisites() {
                const selectedCase = caseSelect.value;

                Array.from(prerequisiteSelect.options).forEach(option => {
                    if (option.value === '') {
                        option.hidden = false;
                        return;
                    }

                    option.hidden = option.dataset.caseId !== selectedCase;
                });

                const selectedOption = prerequisiteSelect.selectedOptions[0];

                if (
                    selectedOption &&
                    selectedOption.value !== '' &&
                    selectedOption.dataset.caseId !== selectedCase
                ) {
                    prerequisiteSelect.value = '';
                }
            }

            caseSelect.addEventListener('change', filterPrerequisites);
            filterPrerequisites();
        });
    </script>
</x-app-layout>
