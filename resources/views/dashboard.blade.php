<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Dashboard') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">

            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6 text-gray-900">

                    @if (auth()->user()->role === 'detective')

                        <h1 class="text-2xl font-bold mb-2">
                            Detective Dashboard
                        </h1>

                        <p class="text-gray-600 mb-6">
                            Welcome to CaseZero. Access your case archive
                            and investigation history.
                        </p>

                        <div class="grid grid-cols-1 md:grid-cols-2 gap-4">

                            <a href="{{ route('detective.cases.index') }}"
                               class="block border border-gray-300 rounded-lg p-6 hover:bg-gray-50 transition">

                                <h2 class="text-xl font-semibold mb-2">
                                    Case Archive
                                </h2>

                                <p class="text-gray-600">
                                    Browse published cases and begin
                                    a new investigation.
                                </p>

                            </a>

                            <a href="{{ route('detective.investigations.index') }}"
                               class="block border border-gray-300 rounded-lg p-6 hover:bg-gray-50 transition">

                                <h2 class="text-xl font-semibold mb-2">
                                    Investigation History
                                </h2>

                                <p class="text-gray-600">
                                    Review previous results and continue
                                    active investigations.
                                </p>

                            </a>

                        </div>

                    @else

                        {{ __("You're logged in!") }}

                    @endif

                </div>
            </div>

        </div>
    </div>
</x-app-layout>