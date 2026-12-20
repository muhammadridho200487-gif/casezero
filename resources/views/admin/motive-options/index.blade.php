<x-app-layout>
    <x-slot name="header">
        <div class="flex items-center justify-between">
            <h2 class="font-semibold text-xl text-gray-800 leading-tight">
                Manajemen Motive Option
            </h2>

            <a href="{{ route('admin.motive-options.create') }}"
               class="px-4 py-2 bg-gray-800 text-white rounded-lg hover:bg-gray-700">
                + Tambah Motive Option
            </a>
        </div>
    </x-slot>

    <div class="py-8">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">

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

            <div class="bg-white shadow-sm rounded-xl p-6">

                <form method="GET"
                      action="{{ route('admin.motive-options.index') }}"
                      class="grid grid-cols-1 md:grid-cols-3 gap-4 mb-6">

                    <input type="text"
                           name="search"
                           value="{{ request('search') }}"
                           placeholder="Cari kode atau judul..."
                           class="rounded-lg border-gray-300">

                    <select name="case_id" class="rounded-lg border-gray-300">
                        <option value="">Semua Case</option>

                        @foreach ($cases as $case)
                            <option value="{{ $case->id }}"
                                @selected(request('case_id') == $case->id)>
                                {{ $case->title }}
                            </option>
                        @endforeach
                    </select>

                    <div class="flex gap-2">
                        <button type="submit"
                                class="px-4 py-2 bg-gray-800 text-white rounded-lg hover:bg-gray-700">
                            Cari
                        </button>

                        <a href="{{ route('admin.motive-options.index') }}"
                           class="px-4 py-2 bg-gray-200 text-gray-800 rounded-lg hover:bg-gray-300">
                            Reset
                        </a>
                    </div>
                </form>

                <div class="overflow-x-auto">
                    <table class="w-full text-sm text-left text-gray-600">
                        <thead class="bg-gray-100 text-gray-700 uppercase">
                            <tr>
                                <th class="px-4 py-3">No</th>
                                <th class="px-4 py-3">Kode</th>
                                <th class="px-4 py-3">Judul Motif</th>
                                <th class="px-4 py-3">Case</th>
                                <th class="px-4 py-3">Urutan</th>
                                <th class="px-4 py-3">Aksi</th>
                            </tr>
                        </thead>

                        <tbody>
                            @forelse ($motiveOptions as $motiveOption)
                                <tr class="border-b">
                                    <td class="px-4 py-3">
                                        {{ $motiveOptions->firstItem() + $loop->index }}
                                    </td>

                                    <td class="px-4 py-3 font-semibold">
                                        {{ $motiveOption->code }}
                                    </td>

                                    <td class="px-4 py-3">
                                        {{ $motiveOption->title }}
                                    </td>

                                    <td class="px-4 py-3">
                                        {{ $motiveOption->caseFile->title }}
                                    </td>

                                    <td class="px-4 py-3">
                                        {{ $motiveOption->sort_order }}
                                    </td>

                                    <td class="px-4 py-3">
                                        <div class="flex flex-wrap gap-2">
                                            <a href="{{ route('admin.motive-options.show', $motiveOption) }}"
                                               class="text-blue-600 hover:underline">
                                                Detail
                                            </a>

                                            <a href="{{ route('admin.motive-options.edit', $motiveOption) }}"
                                               class="text-yellow-600 hover:underline">
                                                Edit
                                            </a>

                                            <form action="{{ route('admin.motive-options.destroy', $motiveOption) }}"
                                                  method="POST"
                                                  onsubmit="return confirm('Yakin ingin menghapus Motive Option ini?')">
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
                                    <td colspan="6"
                                        class="px-4 py-6 text-center text-gray-500">
                                        Belum ada data Motive Option.
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>

                <div class="mt-6">
                    {{ $motiveOptions->links() }}
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
