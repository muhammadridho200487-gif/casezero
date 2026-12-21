<x-guest-layout>

    <!-- Login Header -->
    <div class="mb-8 text-center">

        <p class="text-xs uppercase tracking-[0.25em]
                  text-[#c6aa70] mb-3">
            Secure Access
        </p>

        <h2 class="font-serif text-2xl font-bold
                   text-[#f1ede4]">
            Investigator Access
        </h2>

        <p class="mt-2 text-sm text-[#9bafc2]">
            Sign in to access the investigation archive.
        </p>

    </div>

    <!-- Session Status -->
    <x-auth-session-status
        class="mb-4"
        :status="session('status')"
    />

    <!-- Login Form -->
    <form method="POST" action="{{ route('login') }}">
        @csrf

        <!-- Email Address -->
        <div>
            <label for="email"
                   class="block text-sm font-medium
                          text-[#f1ede4] mb-2">
                Email Address
            </label>

            <input
                id="email"
                type="email"
                name="email"
                value="{{ old('email') }}"
                required
                autofocus
                autocomplete="username"
                placeholder="Enter your email"
                class="block w-full rounded-lg
                       bg-[#111923] border border-[#304052]
                       text-[#f1ede4] placeholder-[#718096]
                       focus:border-[#c6aa70]
                       focus:ring-[#c6aa70]
                       transition"
            />

            <x-input-error
                :messages="$errors->get('email')"
                class="mt-2"
            />
        </div>

        <!-- Password -->
        <div class="mt-5">
            <label for="password"
                   class="block text-sm font-medium
                          text-[#f1ede4] mb-2">
                Password
            </label>

            <input
                id="password"
                type="password"
                name="password"
                required
                autocomplete="current-password"
                placeholder="Enter your password"
                class="block w-full rounded-lg
                       bg-[#111923] border border-[#304052]
                       text-[#f1ede4] placeholder-[#718096]
                       focus:border-[#c6aa70]
                       focus:ring-[#c6aa70]
                       transition"
            />

            <x-input-error
                :messages="$errors->get('password')"
                class="mt-2"
            />
        </div>

        <!-- Remember Me -->
        <div class="mt-5">
            <label for="remember_me"
                   class="inline-flex items-center">

                <input
                    id="remember_me"
                    type="checkbox"
                    name="remember"
                    class="rounded border-[#304052]
                           bg-[#111923] text-[#c6aa70]
                           focus:ring-[#c6aa70]"
                />

                <span class="ms-2 text-sm text-[#9bafc2]">
                    Remember me
                </span>

            </label>
        </div>

        <!-- Forgot Password -->
        @if (Route::has('password.request'))
            <div class="mt-3">
                <a href="{{ route('password.request') }}"
                   class="text-sm text-[#c6aa70]
                          hover:underline">
                    Forgot your password?
                </a>
            </div>
        @endif

        <!-- Login Button -->
        <div class="mt-6">
            <button
                type="submit"
                class="w-full rounded-lg px-4 py-3
                       bg-[#c6aa70] text-[#111923]
                       font-semibold tracking-wide
                       hover:bg-[#d8bd85]
                       focus:outline-none focus:ring-2
                       focus:ring-[#c6aa70]
                       focus:ring-offset-2
                       focus:ring-offset-[#172330]
                       transition duration-200"
            >
                Access Archive
            </button>
        </div>

    </form>

</x-guest-layout>