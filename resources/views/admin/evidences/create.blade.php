<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            Tambah Evidence
        </h2>
    </x-slot>

    <div class="py-8">
        <div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="bg-white shadow-sm rounded-xl p-6 border border-gray-200">

                <form action="{{ route('admin.evidences.store') }}"
                      method="POST"
                      enctype="multipart/form-data">
                    @csrf

                    <div class="space-y-5">

                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-1">Case</label>
                            <select name="case_id" id="case_id"
                                    class="w-full rounded-lg border-gray-300" required>
                                <option value="">Pilih Case</option>
                                @foreach ($cases as $case)
                                    <option value="{{ $case->id }}"
                                        {{ old('case_id') == $case->id ? 'selected' : '' }}>
                                        {{ $case->code }} - {{ $case->title }}
                                    </option>
                                @endforeach
                            </select>
                            @error('case_id')
                                <p class="text-sm text-red-600 mt-1">{{ $message }}</p>
                            @enderror
                        </div>

                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-1">Kode Evidence</label>
                            <input type="text" name="code" value="{{ old('code') }}"
                                   placeholder="Contoh: E-01"
                                   class="w-full rounded-lg border-gray-300" required>
                            @error('code')
                                <p class="text-sm text-red-600 mt-1">{{ $message }}</p>
                            @enderror
                        </div>

                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-1">Nama Evidence</label>
                            <input type="text" name="title" value="{{ old('title') }}"
                                   class="w-full rounded-lg border-gray-300" required>
                            @error('title')
                                <p class="text-sm text-red-600 mt-1">{{ $message }}</p>
                            @enderror
                        </div>

                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-1">Tipe Evidence</label>
                            <select name="type" class="w-full rounded-lg border-gray-300" required>
                                @foreach (['document', 'photo', 'audio', 'video', 'physical', 'other'] as $type)
                                    <option value="{{ $type }}"
                                        {{ old('type', 'document') == $type ? 'selected' : '' }}>
                                        {{ ucfirst($type) }}
                                    </option>
                                @endforeach
                            </select>
                            @error('type')
                                <p class="text-sm text-red-600 mt-1">{{ $message }}</p>
                            @enderror
                        </div>

                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-1">Ringkasan</label>
                            <textarea name="summary" rows="3"
                                      class="w-full rounded-lg border-gray-300">{{ old('summary') }}</textarea>
                            @error('summary')
                                <p class="text-sm text-red-600 mt-1">{{ $message }}</p>
                            @enderror
                        </div>

                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-1">Deskripsi Lengkap</label>
                            <textarea name="description" rows="5"
                                      class="w-full rounded-lg border-gray-300">{{ old('description') }}</textarea>
                            @error('description')
                                <p class="text-sm text-red-600 mt-1">{{ $message }}</p>
                            @enderror
                        </div>

                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-1">Lampiran File (Opsional)</label>
                            <input type="file" name="file"
                                   accept=".pdf,.jpg,.jpeg,.png,.mp3,.mp4"
                                   class="w-full rounded-lg border border-gray-300 p-2">
                            <p class="text-xs text-gray-500 mt-1">
                                Format: PDF, JPG, JPEG, PNG, MP3, MP4. Maksimal 10 MB.
                            </p>
                            @error('file')
                                <p class="text-sm text-red-600 mt-1">{{ $message }}</p>
                            @enderror
                        </div>

                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-1">
                                Prasyarat Evidence (Opsional)
                            </label>

                            <select name="requires_evidence_id" id="requires_evidence_id"
                                    class="w-full rounded-lg border-gray-300">
                                <option value="">Tidak ada prasyarat</option>

                                @foreach ($prerequisites as $item)
                                    <option value="{{ $item->id }}"
                                            data-case-id="{{ $item->case_id }}"
                                            {{ old('requires_evidence_id') == $item->id ? 'selected' : '' }}>
                                        {{ $item->code }} - {{ $item->title }}
                                        ({{ $item->caseFile->title }})
                                    </option>
                                @endforeach
                            </select>

                            <p class="text-xs text-gray-500 mt-1">
                                Hanya Evidence dari Case yang sama yang dapat dipilih.
                            </p>
                            @error('requires_evidence_id')
                                <p class="text-sm text-red-600 mt-1">{{ $message }}</p>
                            @enderror
                        </div>

                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-1">
                                Petunjuk Membuka Evidence (Opsional)
                            </label>
                            <input type="text" name="unlock_hint"
                                   value="{{ old('unlock_hint') }}"
                                   class="w-full rounded-lg border-gray-300">
                            @error('unlock_hint')
                                <p class="text-sm text-red-600 mt-1">{{ $message }}</p>
                            @enderror
                        </div>

                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-1">Urutan Evidence</label>
                            <input type="number" name="sort_order"
                                   value="{{ old('sort_order', 0) }}"
                                   min="0"
                                   class="w-full rounded-lg border-gray-300">
                            @error('sort_order')
                                <p class="text-sm text-red-600 mt-1">{{ $message }}</p>
                            @enderror
                        </div>

                    </div>

                    <div class="flex items-center justify-end gap-3 mt-8">
                        <a href="{{ route('admin.evidences.index') }}"
                           class="px-4 py-2 border border-gray-300 rounded-lg text-gray-700 hover:bg-gray-50">
                            Batal
                        </a>

                        <button type="submit"
                                class="px-4 py-2 bg-gray-900 text-white rounded-lg hover:bg-gray-700">
                            Simpan Evidence
                        </button>
                    </div>
                </form>

            </div>
        </div>
    </div>

    <script>
        document.addEventListener('DOMContentLoaded', function () {
            const caseSelect = document.getElementById('case_id');
            const prerequisiteSelect = document.getElementById('requires_evidence_id');
            const oldValue = prerequisiteSelect.value;

            function filterPrerequisites() {
                const selectedCase = caseSelect.value;
                let oldValueAvailable = false;

                Array.from(prerequisiteSelect.options).forEach(function (option) {
                    if (option.value === '') {
                        option.hidden = false;
                        return;
                    }

                    const sameCase = option.dataset.caseId === selectedCase;
                    option.hidden = !sameCase;

                    if (sameCase && option.value === oldValue) {
                        oldValueAvailable = true;
                    }
                });

                if (!oldValueAvailable) {
                    prerequisiteSelect.value = '';
                }
            }

            caseSelect.addEventListener('change', filterPrerequisites);
            filterPrerequisites();
        });
    </script>
</x-app-layout>
