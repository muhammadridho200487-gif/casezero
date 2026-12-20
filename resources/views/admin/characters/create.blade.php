<x-app-layout>
    <x-slot name="header">
        <div class="flex items-center justify-between">
            <h2 class="font-semibold text-xl text-gray-800 leading-tight">
                Tambah Character
            </h2>

            <a href="{{ route('admin.characters.index') }}"
               class="px-4 py-2 bg-gray-200 text-gray-700 rounded-lg hover:bg-gray-300">
                Kembali
            </a>
        </div>
    </x-slot>

    <div class="py-8">
        <div class="max-w-4xl mx-auto sm:px-6 lg:px-8">

            <div class="bg-white shadow-sm rounded-lg">
                <div class="p-6">

                    @if ($errors->any())
                        <div class="mb-5 p-4 bg-red-100 text-red-800 rounded-lg">
                            <p class="font-semibold mb-2">
                                Terdapat kesalahan:
                            </p>

                            <ul class="list-disc list-inside">
                                @foreach ($errors->all() as $error)
                                    <li>{{ $error }}</li>
                                @endforeach
                            </ul>
                        </div>
                    @endif

                    <form action="{{ route('admin.characters.store') }}"
                          method="POST">
                        @csrf

                        <div class="mb-5">
                            <label for="case_id"
                                   class="block font-medium text-sm text-gray-700 mb-2">
                                Pilih Case
                            </label>

                            <select name="case_id"
                                    id="case_id"
                                    required
                                    class="w-full border-gray-300 rounded-lg shadow-sm focus:border-indigo-500 focus:ring-indigo-500">
                                <option value="">-- Pilih Case --</option>

                                @foreach ($cases as $case)
                                    <option value="{{ $case->id }}"
                                        {{ old('case_id') == $case->id ? 'selected' : '' }}>
                                        {{ $case->title }}
                                    </option>
                                @endforeach
                            </select>
                        </div>

                        <div class="mb-5">
                            <label for="name"
                                   class="block font-medium text-sm text-gray-700 mb-2">
                                Nama Character
                            </label>

                            <input type="text"
                                   name="name"
                                   id="name"
                                   value="{{ old('name') }}"
                                   required
                                   maxlength="255"
                                   class="w-full border-gray-300 rounded-lg shadow-sm focus:border-indigo-500 focus:ring-indigo-500"
                                   placeholder="Masukkan nama karakter">
                        </div>

                        <div class="mb-5">
                            <label for="role"
                                   class="block font-medium text-sm text-gray-700 mb-2">
                                Posisi / Peran
                            </label>

                            <input type="text"
                                   name="role"
                                   id="role"
                                   value="{{ old('role') }}"
                                   maxlength="255"
                                   class="w-full border-gray-300 rounded-lg shadow-sm focus:border-indigo-500 focus:ring-indigo-500"
                                   placeholder="Contoh: CEO, Sekretaris, Kepala IT">
                        </div>

                        <div class="mb-5">
                            <label for="profile"
                                   class="block font-medium text-sm text-gray-700 mb-2">
                                Profil Character
                            </label>

                            <textarea name="profile"
                                      id="profile"
                                      rows="5"
                                      class="w-full border-gray-300 rounded-lg shadow-sm focus:border-indigo-500 focus:ring-indigo-500"
                                      placeholder="Tuliskan deskripsi atau profil karakter">{{ old('profile') }}</textarea>
                        </div>

                        <div class="mb-6">
                            <label for="photo"
                                   class="block font-medium text-sm text-gray-700 mb-2">
                                Path Foto (Opsional)
                            </label>

                            <input type="text"
                                   name="photo"
                                   id="photo"
                                   value="{{ old('photo') }}"
                                   maxlength="255"
                                   class="w-full border-gray-300 rounded-lg shadow-sm focus:border-indigo-500 focus:ring-indigo-500"
                                   placeholder="Contoh: characters/adrian.jpg">

                            <p class="mt-2 text-sm text-gray-500">
                                Masukkan path foto jika tersedia. Upload foto akan ditangani pada tahap fitur upload.
                            </p>
                        </div>

                        <div class="flex justify-end gap-3">
                            <a href="{{ route('admin.characters.index') }}"
                               class="px-4 py-2 bg-gray-200 text-gray-700 rounded-lg hover:bg-gray-300">
                                Batal
                            </a>

                            <button type="submit"
                                    class="px-4 py-2 bg-gray-900 text-white rounded-lg hover:bg-gray-700">
                                Simpan Character
                            </button>
                        </div>
                    </form>

                </div>
            </div>

        </div>
    </div>
</x-app-layout>
