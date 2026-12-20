<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            Edit Evidence
        </h2>
    </x-slot>

    <div class="py-8">
        <div class="max-w-4xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white shadow-sm sm:rounded-lg p-6">

                <form action="{{ route('admin.evidences.update', $evidence) }}"
                      method="POST"
                      enctype="multipart/form-data">
                    @csrf
                    @method('PUT')

                    <div class="mb-4">
                        <label class="block font-medium text-sm mb-1">Case</label>
                        <select name="case_id" class="w-full border-gray-300 rounded-md shadow-sm" required>
                            @foreach ($cases as $case)
                                <option value="{{ $case->id }}"
                                    @selected(old('case_id', $evidence->case_id) == $case->id)>
                                    {{ $case->code }} - {{ $case->title }}
                                </option>
                            @endforeach
                        </select>
                        @error('case_id') <p class="text-red-600 text-sm">{{ $message }}</p> @enderror
                    </div>

                    <div class="mb-4">
                        <label class="block font-medium text-sm mb-1">Kode Evidence</label>
                        <input type="text" name="code"
                               value="{{ old('code', $evidence->code) }}"
                               class="w-full border-gray-300 rounded-md shadow-sm" required>
                        @error('code') <p class="text-red-600 text-sm">{{ $message }}</p> @enderror
                    </div>

                    <div class="mb-4">
                        <label class="block font-medium text-sm mb-1">Nama Evidence</label>
                        <input type="text" name="title"
                               value="{{ old('title', $evidence->title) }}"
                               class="w-full border-gray-300 rounded-md shadow-sm" required>
                        @error('title') <p class="text-red-600 text-sm">{{ $message }}</p> @enderror
                    </div>

                    <div class="mb-4">
                        <label class="block font-medium text-sm mb-1">Tipe Evidence</label>
                        <select name="type" class="w-full border-gray-300 rounded-md shadow-sm" required>
                            @foreach (['document', 'photo', 'audio', 'video', 'physical', 'other'] as $type)
                                <option value="{{ $type }}"
                                    @selected(old('type', $evidence->type) == $type)>
                                    {{ ucfirst($type) }}
                                </option>
                            @endforeach
                        </select>
                        @error('type') <p class="text-red-600 text-sm">{{ $message }}</p> @enderror
                    </div>

                    <div class="mb-4">
                        <label class="block font-medium text-sm mb-1">Ringkasan</label>
                        <textarea name="summary" rows="3"
                                  class="w-full border-gray-300 rounded-md shadow-sm">{{ old('summary', $evidence->summary) }}</textarea>
                        @error('summary') <p class="text-red-600 text-sm">{{ $message }}</p> @enderror
                    </div>

                    <div class="mb-4">
                        <label class="block font-medium text-sm mb-1">Deskripsi Lengkap</label>
                        <textarea name="description" rows="5"
                                  class="w-full border-gray-300 rounded-md shadow-sm">{{ old('description', $evidence->description) }}</textarea>
                        @error('description') <p class="text-red-600 text-sm">{{ $message }}</p> @enderror
                    </div>

                    <div class="mb-4">
                        <label class="block font-medium text-sm mb-1">Lampiran Baru (Opsional)</label>
                        <input type="file" name="file"
                               accept=".pdf,.jpg,.jpeg,.png,.mp3,.mp4"
                               class="w-full border-gray-300 rounded-md shadow-sm">
                        @if ($evidence->file_path)
                            <p class="text-sm text-gray-500 mt-1">
                                Lampiran saat ini: {{ basename($evidence->file_path) }}
                            </p>
                        @endif
                        @error('file') <p class="text-red-600 text-sm">{{ $message }}</p> @enderror
                    </div>

                    <div class="mb-4">
                        <label class="block font-medium text-sm mb-1">Prasyarat Evidence</label>
                        <select name="requires_evidence_id" class="w-full border-gray-300 rounded-md shadow-sm">
                            <option value="">Tidak ada prasyarat</option>
                            @foreach ($prerequisites as $item)
                                <option value="{{ $item->id }}"
                                    @selected(old('requires_evidence_id', $evidence->requires_evidence_id) == $item->id)>
                                    {{ $item->code }} - {{ $item->title }}
                                </option>
                            @endforeach
                        </select>
                        @error('requires_evidence_id') <p class="text-red-600 text-sm">{{ $message }}</p> @enderror
                    </div>

                    <div class="mb-4">
                        <label class="block font-medium text-sm mb-1">Petunjuk Pembuka</label>
                        <textarea name="unlock_hint" rows="2"
                                  class="w-full border-gray-300 rounded-md shadow-sm">{{ old('unlock_hint', $evidence->unlock_hint) }}</textarea>
                        @error('unlock_hint') <p class="text-red-600 text-sm">{{ $message }}</p> @enderror
                    </div>

                    <div class="mb-6">
                        <label class="block font-medium text-sm mb-1">Urutan Evidence</label>
                        <input type="number" name="sort_order" min="0"
                               value="{{ old('sort_order', $evidence->sort_order) }}"
                               class="w-full border-gray-300 rounded-md shadow-sm">
                        @error('sort_order') <p class="text-red-600 text-sm">{{ $message }}</p> @enderror
                    </div>

                    <div class="flex justify-end gap-3">
                        <a href="{{ route('admin.evidences.index') }}"
                           class="px-4 py-2 bg-gray-200 rounded-md">Batal</a>
                        <button type="submit"
                                class="px-4 py-2 bg-gray-800 text-white rounded-md">
                            Simpan Perubahan
                        </button>
                    </div>
                </form>

            </div>
        </div>
    </div>
</x-app-layout>
