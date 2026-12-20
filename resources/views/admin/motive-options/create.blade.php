<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            Tambah Motive Option
        </h2>
    </x-slot>

    <div class="py-8">
        <div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="bg-white shadow-sm rounded-xl p-6">

                @if ($errors->any())
                    <div class="mb-5 p-4 bg-red-100 text-red-800 rounded-lg">
                        <ul class="list-disc pl-5">
                            @foreach ($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                @endif

                <form method="POST" action="{{ route('admin.motive-options.store') }}">
                    @csrf

                    <div class="mb-5">
                        <label class="block font-medium text-gray-700 mb-2">
                            Case
                        </label>

                        <select name="case_id" required
                                class="w-full rounded-lg border-gray-300">
                            <option value="">Pilih Case</option>

                            @foreach ($cases as $case)
                                <option value="{{ $case->id }}"
                                    @selected(old('case_id') == $case->id)>
                                    {{ $case->case_code }} - {{ $case->title }}
                                </option>
                            @endforeach
                        </select>
                    </div>

                    <div class="mb-5">
                        <label class="block font-medium text-gray-700 mb-2">
                            Kode Motif
                        </label>

                        <input type="text"
                               name="code"
                               required
                               maxlength="255"
                               value="{{ old('code') }}"
                               class="w-full rounded-lg border-gray-300"
                               placeholder="Contoh: M-001">
                    </div>

                    <div class="mb-5">
                        <label class="block font-medium text-gray-700 mb-2">
                            Judul Motif
                        </label>

                        <input type="text"
                               name="title"
                               required
                               maxlength="255"
                               value="{{ old('title') }}"
                               class="w-full rounded-lg border-gray-300"
                               placeholder="Masukkan judul motif">
                    </div>

                    <div class="mb-5">
                        <label class="block font-medium text-gray-700 mb-2">
                            Deskripsi
                        </label>

                        <textarea name="description"
                                  rows="5"
                                  class="w-full rounded-lg border-gray-300"
                                  placeholder="Penjelasan mengenai motif...">{{ old('description') }}</textarea>
                    </div>

                    <div class="mb-6">
                        <label class="block font-medium text-gray-700 mb-2">
                            Urutan Tampilan
                        </label>

                        <input type="number"
                               name="sort_order"
                               min="0"
                               value="{{ old('sort_order', 0) }}"
                               class="w-full rounded-lg border-gray-300">
                    </div>

                    <div class="flex justify-end gap-3">
                        <a href="{{ route('admin.motive-options.index') }}"
                           class="px-4 py-2 bg-gray-200 text-gray-800 rounded-lg">
                            Batal
                        </a>

                        <button type="submit"
                                class="px-4 py-2 bg-gray-800 text-white rounded-lg hover:bg-gray-700">
                            Simpan Motive Option
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</x-app-layout>
