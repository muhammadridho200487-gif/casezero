<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            Tambah Case
        </h2>
    </x-slot>

    <div class="py-8">
        <div class="max-w-4xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white shadow-sm rounded-lg p-6">

                <form action="{{ route('admin.cases.store') }}" method="POST">
                    @csrf

                    <div class="grid grid-cols-1 md:grid-cols-2 gap-5">

                        <div>
                            <label for="genre_id" class="block text-sm font-medium text-gray-700 mb-2">
                                Genre
                            </label>
                            <select id="genre_id" name="genre_id" required
                                    class="w-full rounded-lg border-gray-300 focus:border-gray-500 focus:ring-gray-500">
                                <option value="">Pilih Genre</option>
                                @foreach ($genres as $genre)
                                    <option value="{{ $genre->id }}"
                                        {{ old('genre_id') == $genre->id ? 'selected' : '' }}>
                                        {{ $genre->name }}
                                    </option>
                                @endforeach
                            </select>
                            @error('genre_id')
                                <p class="text-sm text-red-600 mt-2">{{ $message }}</p>
                            @enderror
                        </div>

                        <div>
                            <label for="case_code" class="block text-sm font-medium text-gray-700 mb-2">
                                Kode Case
                            </label>
                            <input type="text" id="case_code" name="case_code"
                                   value="{{ old('case_code') }}"
                                   placeholder="Contoh: CZ-0001" required
                                   class="w-full rounded-lg border-gray-300 focus:border-gray-500 focus:ring-gray-500">
                            @error('case_code')
                                <p class="text-sm text-red-600 mt-2">{{ $message }}</p>
                            @enderror
                        </div>

                        <div class="md:col-span-2">
                            <label for="title" class="block text-sm font-medium text-gray-700 mb-2">
                                Judul Case
                            </label>
                            <input type="text" id="title" name="title"
                                   value="{{ old('title') }}" required
                                   class="w-full rounded-lg border-gray-300 focus:border-gray-500 focus:ring-gray-500">
                            @error('title')
                                <p class="text-sm text-red-600 mt-2">{{ $message }}</p>
                            @enderror
                        </div>

                        <div class="md:col-span-2">
                            <label for="slug" class="block text-sm font-medium text-gray-700 mb-2">
                                Slug <span class="text-gray-400">(Opsional)</span>
                            </label>
                            <input type="text" id="slug" name="slug"
                                   value="{{ old('slug') }}"
                                   placeholder="the-last-alibi"
                                   class="w-full rounded-lg border-gray-300 focus:border-gray-500 focus:ring-gray-500">
                            @error('slug')
                                <p class="text-sm text-red-600 mt-2">{{ $message }}</p>
                            @enderror
                        </div>

                        <div class="md:col-span-2">
                            <label for="tagline" class="block text-sm font-medium text-gray-700 mb-2">
                                Tagline <span class="text-gray-400">(Opsional)</span>
                            </label>
                            <input type="text" id="tagline" name="tagline"
                                   value="{{ old('tagline') }}"
                                   class="w-full rounded-lg border-gray-300 focus:border-gray-500 focus:ring-gray-500">
                            @error('tagline')
                                <p class="text-sm text-red-600 mt-2">{{ $message }}</p>
                            @enderror
                        </div>

                        <div class="md:col-span-2">
                            <label for="synopsis" class="block text-sm font-medium text-gray-700 mb-2">
                                Sinopsis
                            </label>
                            <textarea id="synopsis" name="synopsis" rows="4" required
                                      class="w-full rounded-lg border-gray-300 focus:border-gray-500 focus:ring-gray-500">{{ old('synopsis') }}</textarea>
                            @error('synopsis')
                                <p class="text-sm text-red-600 mt-2">{{ $message }}</p>
                            @enderror
                        </div>

                        <div class="md:col-span-2">
                            <label for="briefing" class="block text-sm font-medium text-gray-700 mb-2">
                                Briefing <span class="text-gray-400">(Opsional)</span>
                            </label>
                            <textarea id="briefing" name="briefing" rows="5"
                                      class="w-full rounded-lg border-gray-300 focus:border-gray-500 focus:ring-gray-500">{{ old('briefing') }}</textarea>
                            @error('briefing')
                                <p class="text-sm text-red-600 mt-2">{{ $message }}</p>
                            @enderror
                        </div>

                        <div class="md:col-span-2">
                            <label for="chronology" class="block text-sm font-medium text-gray-700 mb-2">
                                Kronologi <span class="text-gray-400">(Opsional)</span>
                            </label>
                            <textarea id="chronology" name="chronology" rows="5"
                                      class="w-full rounded-lg border-gray-300 focus:border-gray-500 focus:ring-gray-500">{{ old('chronology') }}</textarea>
                            @error('chronology')
                                <p class="text-sm text-red-600 mt-2">{{ $message }}</p>
                            @enderror
                        </div>

                        <div>
                            <label for="difficulty" class="block text-sm font-medium text-gray-700 mb-2">
                                Tingkat Kesulitan
                            </label>
                            <select id="difficulty" name="difficulty" required
                                    class="w-full rounded-lg border-gray-300 focus:border-gray-500 focus:ring-gray-500">
                                <option value="easy" {{ old('difficulty', 'medium') === 'easy' ? 'selected' : '' }}>Easy</option>
                                <option value="medium" {{ old('difficulty', 'medium') === 'medium' ? 'selected' : '' }}>Medium</option>
                                <option value="hard" {{ old('difficulty') === 'hard' ? 'selected' : '' }}>Hard</option>
                            </select>
                            @error('difficulty')
                                <p class="text-sm text-red-600 mt-2">{{ $message }}</p>
                            @enderror
                        </div>

                        <div>
                            <label for="status" class="block text-sm font-medium text-gray-700 mb-2">
                                Status
                            </label>
                            <select id="status" name="status" required
                                    class="w-full rounded-lg border-gray-300 focus:border-gray-500 focus:ring-gray-500">
                                <option value="draft" {{ old('status', 'draft') === 'draft' ? 'selected' : '' }}>Draft</option>
                                <option value="published" {{ old('status') === 'published' ? 'selected' : '' }}>Published</option>
                            </select>
                            @error('status')
                                <p class="text-sm text-red-600 mt-2">{{ $message }}</p>
                            @enderror
                        </div>

                        <div class="md:col-span-2">
                            <label for="cover_image" class="block text-sm font-medium text-gray-700 mb-2">
                                Path Cover Image <span class="text-gray-400">(Opsional)</span>
                            </label>
                            <input type="text" id="cover_image" name="cover_image"
                                   value="{{ old('cover_image') }}"
                                   placeholder="Contoh: cases/cover.jpg"
                                   class="w-full rounded-lg border-gray-300 focus:border-gray-500 focus:ring-gray-500">
                            @error('cover_image')
                                <p class="text-sm text-red-600 mt-2">{{ $message }}</p>
                            @enderror
                        </div>

                    </div>

                    <div class="flex items-center justify-end gap-3 mt-8">
                        <a href="{{ route('admin.cases.index') }}"
                           class="px-4 py-2 text-gray-600 hover:text-gray-900">
                            Batal
                        </a>
                        <button type="submit"
                                class="px-5 py-2 bg-gray-900 text-white rounded-lg hover:bg-gray-700">
                            Simpan Case
                        </button>
                    </div>
                </form>

            </div>
        </div>
    </div>
</x-app-layout>
