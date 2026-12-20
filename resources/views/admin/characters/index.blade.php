<x-app-layout>
    <x-slot name="header">
        <div class="flex items-center justify-between">
            <h2 class="font-semibold text-xl text-gray-800 leading-tight">
                Manajemen Character
            </h2>

            <a href="{{ route('admin.characters.create') }}"
               class="px-4 py-2 bg-gray-900 text-white rounded-lg hover:bg-gray-700">
                + Tambah Character
            </a>
        </div>
    </x-slot>

    <div class="py-8">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">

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

            <div class="bg-white shadow-sm rounded-lg overflow-hidden">
                <div class="p-6">
                    <div class="overflow-x-auto">
                        <table class="w-full text-sm text-left text-gray-600">
                            <thead class="text-xs uppercase bg-gray-50 text-gray-700">
                                <tr>
                                    <th class="px-6 py-4">No.</th>
                                    <th class="px-6 py-4">Nama Character</th>
                                    <th class="px-6 py-4">Posisi / Peran</th>
                                    <th class="px-6 py-4">Case</th>
                                    <th class="px-6 py-4 text-right">Aksi</th>
                                </tr>
                            </thead>

                            <tbody>
                                @forelse ($characters as $character)
                                    <tr class="border-b hover:bg-gray-50">
                                        <td class="px-6 py-4">
                                            {{ $characters->firstItem() + $loop->index }}
                                        </td>

                                        <td class="px-6 py-4 font-medium text-gray-900">
                                            {{ $character->name }}
                                        </td>

                                        <td class="px-6 py-4">
                                            {{ $character->role ?? '-' }}
                                        </td>

                                        <td class="px-6 py-4">
                                            {{ $character->caseFile->title ?? '-' }}
                                        </td>

                                        <td class="px-6 py-4">
                                            <div class="flex justify-end gap-3">
                                                <a href="{{ route('admin.characters.show', $character) }}"
                                                   class="text-blue-600 hover:underline">
                                                    Detail
                                                </a>

                                                <a href="{{ route('admin.characters.edit', $character) }}"
                                                   class="text-amber-600 hover:underline">
                                                    Edit
                                                </a>

                                                <form action="{{ route('admin.characters.destroy', $character) }}"
                                                      method="POST"
                                                      onsubmit="return confirm('Yakin ingin menghapus karakter ini?')">
                                                    @csrf
                                                    @method('DELETE')

                                                    <button type="submit"
                                                            class="text-red-600 hover:underline">
                                                        Hapus
                                                    </button>
                                                </form>
                                            </div>
                                        </td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="5" class="px-6 py-10 text-center text-gray-500">
                                            Belum ada karakter. Silakan tambahkan karakter pertama.
                                        </td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>

                    <div class="mt-6">
                        {{ $characters->links() }}
                    </div>
                </div>
            </div>

        </div>
    </div>
</x-app-layout>
