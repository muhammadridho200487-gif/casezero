<x-app-layout>
    <x-slot name="header">
        <div class="flex items-center justify-between">
            <h2 class="font-semibold text-xl text-gray-800 leading-tight">
                Detail Character
            </h2>

            <a href="{{ route('admin.characters.index') }}"
               class="px-4 py-2 bg-gray-200 text-gray-700 rounded-lg hover:bg-gray-300">
                Kembali
            </a>
        </div>
    </x-slot>

    <div class="py-8">
        <div class="max-w-4xl mx-auto sm:px-6 lg:px-8">

            <div class="bg-white shadow-sm rounded-lg overflow-hidden">
                <div class="p-6">

                    <div class="mb-6">
                        <h3 class="text-lg font-semibold text-gray-900">
                            Informasi Character
                        </h3>

                        <p class="text-sm text-gray-500 mt-1">
                            Detail informasi karakter dalam CaseZero.
                        </p>
                    </div>

                    <div class="divide-y divide-gray-200">

                        <div class="py-4">
                            <p class="text-sm text-gray-500 mb-1">
                                Nama Character
                            </p>

                            <p class="font-medium text-gray-900">
                                {{ $character->name }}
                            </p>
                        </div>

                        <div class="py-4">
                            <p class="text-sm text-gray-500 mb-1">
                                Case
                            </p>

                            <p class="font-medium text-gray-900">
                                {{ $character->caseFile->title ?? '-' }}
                            </p>
                        </div>

                        <div class="py-4">
                            <p class="text-sm text-gray-500 mb-1">
                                Posisi / Peran
                            </p>

                            <p class="font-medium text-gray-900">
                                {{ $character->role ?? '-' }}
                            </p>
                        </div>

                        <div class="py-4">
                            <p class="text-sm text-gray-500 mb-1">
                                Profil Character
                            </p>

                            <p class="text-gray-800 whitespace-pre-line">
                                {{ $character->profile ?? 'Belum ada profil.' }}
                            </p>
                        </div>

                        <div class="py-4">
                            <p class="text-sm text-gray-500 mb-1">
                                Path Foto
                            </p>

                            <p class="text-gray-800">
                                {{ $character->photo ?? 'Belum ada foto.' }}
                            </p>
                        </div>

                        <div class="py-4">
                            <p class="text-sm text-gray-500 mb-1">
                                Dibuat Pada
                            </p>

                            <p class="text-gray-800">
                                {{ $character->created_at->format('d M Y, H:i') }}
                            </p>
                        </div>

                        <div class="py-4">
                            <p class="text-sm text-gray-500 mb-1">
                                Terakhir Diperbarui
                            </p>

                            <p class="text-gray-800">
                                {{ $character->updated_at->format('d M Y, H:i') }}
                            </p>
                        </div>

                    </div>

                    <div class="mt-6 flex justify-end">
                        <a href="{{ route('admin.characters.edit', $character) }}"
                           class="px-4 py-2 bg-gray-900 text-white rounded-lg hover:bg-gray-700">
                            Edit Character
                        </a>
                    </div>

                </div>
            </div>

        </div>
    </div>
</x-app-layout>
