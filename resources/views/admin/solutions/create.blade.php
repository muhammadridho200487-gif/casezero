<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800">Tambah Solution</h2>
    </x-slot>

    <div class="py-8">
        <div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="bg-white shadow-sm rounded-xl p-6">

                <div class="mb-6 p-4 bg-amber-50 text-amber-800 rounded-lg text-sm">
                    Informasi pada halaman ini merupakan jawaban rahasia kasus.
                    Pastikan hanya Admin yang mengelolanya.
                </div>

                <form method="POST" action="{{ route('admin.solutions.store') }}" class="space-y-6">
                    @csrf

                    <div>
                        <label class="block font-medium text-sm text-gray-700 mb-1">Case</label>
                        <select name="case_id" id="case_id"
                                class="w-full rounded-lg border-gray-300" required>
                            <option value="">-- Pilih Case --</option>
                            @foreach($cases as $case)
                                <option value="{{ $case->id }}"
                                    @selected(old('case_id') == $case->id)>
                                    {{ $case->case_code }} - {{ $case->title }}
                                </option>
                            @endforeach
                        </select>
                        @error('case_id') <p class="text-red-600 text-sm mt-1">{{ $message }}</p> @enderror
                    </div>

                    <div>
                        <label class="block font-medium text-sm text-gray-700 mb-1">Pelaku sebenarnya</label>
                        <select name="culprit_character_id" id="culprit_character_id"
                                class="w-full rounded-lg border-gray-300" required>
                            <option value="">-- Pilih Pelaku --</option>
                            @foreach($characters as $character)
                                <option value="{{ $character->id }}"
                                        data-case="{{ $character->case_id }}"
                                        @selected(old('culprit_character_id') == $character->id)>
                                    {{ $character->name }}{{ $character->role ? ' - '.$character->role : '' }}
                                </option>
                            @endforeach
                        </select>
                        @error('culprit_character_id') <p class="text-red-600 text-sm mt-1">{{ $message }}</p> @enderror
                    </div>

                    <div>
                        <label class="block font-medium text-sm text-gray-700 mb-1">Motif yang benar</label>
                        <select name="correct_motive_option_id" id="correct_motive_option_id"
                                class="w-full rounded-lg border-gray-300" required>
                            <option value="">-- Pilih Motif --</option>
                            @foreach($motiveOptions as $motive)
                                <option value="{{ $motive->id }}"
                                        data-case="{{ $motive->case_id }}"
                                        @selected(old('correct_motive_option_id') == $motive->id)>
                                    {{ $motive->code }} - {{ $motive->title }}
                                </option>
                            @endforeach
                        </select>
                        @error('correct_motive_option_id') <p class="text-red-600 text-sm mt-1">{{ $message }}</p> @enderror
                    </div>

                    <div>
                        <label class="block font-medium text-sm text-gray-700 mb-1">Penjelasan Solusi</label>
                        <textarea name="explanation" rows="7"
                                  class="w-full rounded-lg border-gray-300"
                                  placeholder="Jelaskan kronologi, motif, keterkaitan bukti, dan alasan kesimpulan..."
                                  required>{{ old('explanation') }}</textarea>
                        @error('explanation') <p class="text-red-600 text-sm mt-1">{{ $message }}</p> @enderror
                    </div>

                    <div>
                        <label class="block font-medium text-sm text-gray-700 mb-2">Evidence Kunci</label>
                        <p class="text-sm text-gray-500 mb-3">
                            Pilih minimal satu evidence yang mendukung solusi kasus.
                        </p>

                        <div id="evidence-list" class="space-y-3">
                            @foreach($evidences as $evidence)
                                <label data-case="{{ $evidence->case_id }}"
                                       class="evidence-option hidden flex items-start gap-3 border rounded-lg p-3">
                                    <input type="checkbox" name="evidence_ids[]"
                                           value="{{ $evidence->id }}"
                                           class="mt-1 rounded border-gray-300"
                                           @checked(in_array((string) $evidence->id, array_map('strval', old('evidence_ids', []))))>
                                    <span>
                                        <span class="block font-medium text-gray-800">
                                            {{ $evidence->code }} - {{ $evidence->title }}
                                        </span>
                                        <span class="block text-sm text-gray-500">
                                            {{ $evidence->type }}
                                        </span>
                                    </span>
                                </label>
                            @endforeach
                        </div>
                        @error('evidence_ids') <p class="text-red-600 text-sm mt-1">{{ $message }}</p> @enderror
                        @error('evidence_ids.*') <p class="text-red-600 text-sm mt-1">{{ $message }}</p> @enderror
                    </div>

                    <div class="flex justify-end gap-3">
                        <a href="{{ route('admin.solutions.index') }}"
                           class="px-4 py-2 bg-gray-200 rounded-lg">Batal</a>
                        <button type="submit"
                                class="px-5 py-2 bg-gray-900 text-white rounded-lg hover:bg-gray-700">
                            Simpan Solution
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <script>
        document.addEventListener('DOMContentLoaded', function () {
            const caseSelect = document.getElementById('case_id');
            const culpritSelect = document.getElementById('culprit_character_id');
            const motiveSelect = document.getElementById('correct_motive_option_id');
            const evidenceOptions = document.querySelectorAll('.evidence-option');

            function filterOptions() {
                const caseId = caseSelect.value;

                [culpritSelect, motiveSelect].forEach(function (select) {
                    const previousValue = select.value;

                    Array.from(select.options).forEach(function (option) {
                        if (!option.value) return;

                        const visible = option.dataset.case === caseId;
                        option.hidden = !visible;
                        option.disabled = !visible;
                    });

                    if (previousValue && select.selectedOptions[0]?.disabled) {
                        select.value = '';
                    }
                });

                evidenceOptions.forEach(function (label) {
                    const visible = label.dataset.case === caseId;
                    label.classList.toggle('hidden', !visible);

                    if (!visible) {
                        const checkbox = label.querySelector('input');
                        checkbox.checked = false;
                    }
                });
            }

            caseSelect.addEventListener('change', filterOptions);
            filterOptions();
        });
    </script>
</x-app-layout>
