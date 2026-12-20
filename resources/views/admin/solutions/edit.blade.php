<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800">Edit Solution</h2>
    </x-slot>

    <div class="py-8">
        <div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="bg-white shadow-sm rounded-xl p-6">

                <div class="mb-6">
                    <label class="block font-medium text-sm text-gray-700 mb-1">Case</label>
                    <input type="text" value="{{ $case->case_code }} - {{ $case->title }}"
                           class="w-full rounded-lg border-gray-300 bg-gray-100" disabled>
                    <p class="text-xs text-gray-500 mt-1">Case tidak dapat dipindahkan setelah Solution dibuat.</p>
                </div>

                <form method="POST" action="{{ route('admin.solutions.update', $solution) }}" class="space-y-6">
                    @csrf
                    @method('PUT')

                    <div>
                        <label class="block font-medium text-sm text-gray-700 mb-1">Pelaku sebenarnya</label>
                        <select name="culprit_character_id"
                                class="w-full rounded-lg border-gray-300" required>
                            <option value="">-- Pilih Pelaku --</option>
                            @foreach($characters as $character)
                                <option value="{{ $character->id }}"
                                    @selected(old('culprit_character_id', $solution->culprit_character_id) == $character->id)>
                                    {{ $character->name }}{{ $character->role ? ' - '.$character->role : '' }}
                                </option>
                            @endforeach
                        </select>
                        @error('culprit_character_id') <p class="text-red-600 text-sm mt-1">{{ $message }}</p> @enderror
                    </div>

                    <div>
                        <label class="block font-medium text-sm text-gray-700 mb-1">Motif yang benar</label>
                        <select name="correct_motive_option_id"
                                class="w-full rounded-lg border-gray-300" required>
                            <option value="">-- Pilih Motif --</option>
                            @foreach($motiveOptions as $motive)
                                <option value="{{ $motive->id }}"
                                    @selected(old('correct_motive_option_id', $solution->correct_motive_option_id) == $motive->id)>
                                    {{ $motive->code }} - {{ $motive->title }}
                                </option>
                            @endforeach
                        </select>
                        @error('correct_motive_option_id') <p class="text-red-600 text-sm mt-1">{{ $message }}</p> @enderror
                    </div>

                    <div>
                        <label class="block font-medium text-sm text-gray-700 mb-1">Penjelasan Solusi</label>
                        <textarea name="explanation" rows="7"
                                  class="w-full rounded-lg border-gray-300" required>{{ old('explanation', $solution->explanation) }}</textarea>
                        @error('explanation') <p class="text-red-600 text-sm mt-1">{{ $message }}</p> @enderror
                    </div>

                    <div>
                        <label class="block font-medium text-sm text-gray-700 mb-2">Evidence Kunci</label>
                        <div class="space-y-3">
                            @foreach($evidences as $evidence)
                                <label class="flex items-start gap-3 border rounded-lg p-3">
                                    <input type="checkbox" name="evidence_ids[]"
                                           value="{{ $evidence->id }}"
                                           class="mt-1 rounded border-gray-300"
                                           @checked(in_array($evidence->id, old('evidence_ids', $selectedEvidenceIds)))>
                                    <span>
                                        <span class="block font-medium text-gray-800">
                                            {{ $evidence->code }} - {{ $evidence->title }}
                                        </span>
                                        <span class="block text-sm text-gray-500">{{ $evidence->type }}</span>
                                    </span>
                                </label>
                            @endforeach
                        </div>
                        @error('evidence_ids') <p class="text-red-600 text-sm mt-1">{{ $message }}</p> @enderror
                        @error('evidence_ids.*') <p class="text-red-600 text-sm mt-1">{{ $message }}</p> @enderror
                    </div>

                    <div class="flex justify-end gap-3">
                        <a href="{{ route('admin.solutions.show', $solution) }}"
                           class="px-4 py-2 bg-gray-200 rounded-lg">Batal</a>
                        <button type="submit"
                                class="px-5 py-2 bg-gray-900 text-white rounded-lg hover:bg-gray-700">
                            Simpan Perubahan
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</x-app-layout>
