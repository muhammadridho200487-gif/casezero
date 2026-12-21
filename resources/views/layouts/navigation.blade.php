<nav x-data="{ open: false }"
     class="shrink-0 border-b border-[#29374A] bg-[#111B29]
            lg:w-[260px] lg:border-b-0 lg:border-r">

    {{-- Mobile Topbar --}}
    <div class="flex items-center justify-between p-4 lg:hidden">
        <a href="{{ route('dashboard') }}"
           class="font-semibold tracking-[0.2em] text-[#C6A76A]">
            CASEZERO
        </a>

        <button type="button"
                @click="open = !open"
                :aria-expanded="open"
                aria-controls="sidebar-menu"
                class="rounded border border-[#29374A] px-3 py-2 text-sm text-[#E8EDF4]">
            <span x-text="open ? 'Tutup' : 'Menu'"></span>
        </button>
    </div>

    {{-- Sidebar --}}
    <div id="sidebar-menu"
         :class="open ? 'block' : 'hidden'"
         class="lg:sticky lg:top-0 lg:flex lg:h-screen
                lg:flex-col lg:overflow-y-auto">

        {{-- Brand --}}
        <div class="hidden border-b border-[#29374A] px-6 py-6 lg:block">
            <a href="{{ route('dashboard') }}">
                <div class="text-xl font-semibold tracking-[0.22em] text-[#C6A76A]">
                    CASEZERO
                </div>
                <div class="mt-1 text-[10px] uppercase tracking-[0.18em] text-[#94A3B8]">
                    Investigation Archive
                </div>
            </a>
        </div>

        {{-- Navigation --}}
        <div class="space-y-1 px-3 py-5">
            <div class="px-3 pb-3 text-[10px] font-semibold uppercase tracking-[0.18em] text-[#94A3B8]">
                {{ auth()->user()->role }} Workspace
            </div>

            @php
                $menu = [
                    ['label' => 'Dashboard', 'route' => 'dashboard',
                     'active' => ['dashboard', 'admin.dashboard', 'detective.dashboard']],
                ];

                if (auth()->user()->role === 'admin') {
                    $menu = array_merge($menu, [
                        ['label' => 'Case Management', 'route' => 'admin.cases.index', 'active' => 'admin.cases.*'],
                        ['label' => 'Genres', 'route' => 'admin.genres.index', 'active' => 'admin.genres.*'],
                        ['label' => 'Characters', 'route' => 'admin.characters.index', 'active' => 'admin.characters.*'],
                        ['label' => 'Evidence', 'route' => 'admin.evidences.index', 'active' => 'admin.evidences.*'],
                        ['label' => 'Clues', 'route' => 'admin.clues.index', 'active' => 'admin.clues.*'],
                        ['label' => 'Hints', 'route' => 'admin.hints.index', 'active' => 'admin.hints.*'],
                        ['label' => 'Motive Options', 'route' => 'admin.motive-options.index', 'active' => 'admin.motive-options.*'],
                        ['label' => 'Solutions', 'route' => 'admin.solutions.index', 'active' => 'admin.solutions.*'],
                    ]);
                }

                if (auth()->user()->role === 'detective') {
                    $menu = array_merge($menu, [
                        ['label' => 'Case Archive', 'route' => 'detective.cases.index', 'active' => 'detective.cases.*'],
                        ['label' => 'Investigation History', 'route' => 'detective.investigations.index', 'active' => 'detective.investigations.*'],
                    ]);
                }
            @endphp

            @foreach ($menu as $item)
                @php
                    $isActive = request()->routeIs(...(array) $item['active']);
                @endphp

                <a href="{{ route($item['route']) }}"
                   @if($isActive) aria-current="page" @endif
                   class="block border-l-2 px-3 py-3 text-sm font-medium transition
                          {{ $isActive
                              ? 'border-[#C6A76A] bg-[#1B2839] text-[#E8EDF4]'
                              : 'border-transparent text-[#94A3B8] hover:bg-[#1B2839] hover:text-[#E8EDF4]' }}">
                    {{ $item['label'] }}
                </a>
            @endforeach
        </div>

        {{-- Profile & Logout --}}
        <div class="mt-auto border-t border-[#29374A] p-4">
            <div class="mb-3 px-2">
                <div class="text-sm font-semibold text-[#E8EDF4]">
                    {{ auth()->user()->name }}
                </div>
                <div class="text-xs text-[#94A3B8]">
                    {{ ucfirst(auth()->user()->role) }}
                </div>
            </div>

            <a href="{{ route('profile.edit') }}"
               class="block px-2 py-2 text-sm text-[#94A3B8] hover:text-[#C6A76A]">
                Profile
            </a>

            <form method="POST" action="{{ route('logout') }}">
                @csrf
                <button type="submit"
                        class="w-full px-2 py-2 text-left text-sm text-[#94A3B8] hover:text-[#C6A76A]">
                    Log out
                </button>
            </form>
        </div>
    </div>
</nav>