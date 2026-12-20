<x-app-layout>
    <x-slot name="header">
        <div class="flex items-center justify-between">
            <h2 class="font-semibold text-xl text-gray-800 leading-tight">
                Manajemen Case
            </h2>

            <a href="{{ route('admin.cases.create') }}"
               class="px-4 py-2 bg-gray-900 text-white rounded-lg hover:bg-gray-700">
                + Tambah Case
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
                <div class="p-6 overflow-x-auto">
                    <table class="w-full text-sm text-left text-gray-600">
                        <thead class="text-xs uppercase bg-gray-50 text-gray-700">
                            <tr>
                                <th class="px-6 py-4">No.</th>
                                <th class="px-6 py-4">Kode Case</th>
                                <th class="px-6 py-4">Judul</th>
                                <th class="px-6 py-4">Genre</th>
                                <th class="px-6 py-4">Kesulitan</th>
                                <th class="px-6 py-4">Status</th>
                                <th class="px-6 py-4 text-right">Aksi</th>
                            </tr>
                        </thead>

                        <tbody>
                            @forelse ($cases as $case)
                                <tr class="border-b hover:bg-gray-50">
                                    <td class="px-6 py-4">
                                        {{ $cases->firstItem() + $loop->index }}
                                    </td>

                                    <td class="px-6 py-4 font-mono text-xs">
                                        {{ $case->case_code }}
                                    </td>

                                    <td class="px-6 py-4 font-medium text-gray-900">
                                        {{ $case->title }}
                                    </td>

                                    <td class="px-6 py-4">
                                        {{ $case->genre->name }}
                                    </td>

                                    <td class="px-6 py-4">
                                        {{ ucfirst($case->difficulty) }}
                                    </td>

                                    <td class="px-6 py-4">
                                        <span class="px-2 py-1 rounded text-xs
                                            {{ $case->status === 'published'
                                                ? 'bg-green-100 text-green-800'
                                                : 'bg-gray-100 text-gray-700' }}">
                                            {{ ucfirst($case->status) }}
                                        </span>
                                    </td>

                                    <td class="px-6 py-4">
                                        <div class="flex justify-end gap-3">
                                            <a href="{{ route('admin.cases.show', $case) }}"
                                               class="text-blue-600 hover:underline">
                                                Detail
                                            </a>

                                            <a href="{{ route('admin.cases.edit', $case) }}"
                                               class="text-amber-600 hover:underline">
                                                Edit
                                            </a>

                                            <form action="{{ route('admin.cases.destroy', $case) }}"
                                                  method="POST"
                                                  onsubmit="return confirm('Yakin ingin menghapus Case ini?')">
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
                                    <td colspan="7" class="px-6 py-10 text-center text-gray-500">
                                        Belum ada Case yang tersedia.
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>

                    <div class="mt-6">
                        {{ $cases->links() }}
                    </div>
                </div>
            </div>

        </div>
    </div>
</x-app-layout>
