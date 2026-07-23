<x-guest-layout>
    <!-- Session Status -->
    <x-auth-session-status class="mb-4 text-green-400" :status="session('status')" />

    <form method="POST" action="{{ route('login') }}">
        @csrf

        <!-- Email Address -->
        <div>
            <x-input-label for="email" :value="__('Email')" class="text-white font-semibold" />

            <x-text-input id="email" class="block mt-1 w-full" type="email" name="email" :value="old('email')" required
                autofocus autocomplete="username" />

            <x-input-error :messages="$errors->get('email')" class="mt-2 text-red-400" />
        </div>

        <!-- Password -->
        <div class="mt-4">
            <x-input-label for="password" :value="__('Password')" class="text-white font-semibold" />

            <x-text-input id="password" class="block mt-1 w-full" type="password" name="password" required
                autocomplete="current-password" />

            <x-input-error :messages="$errors->get('password')" class="mt-2 text-red-400" />
        </div>

        <!-- Remember Me -->
        <div class="block mt-4">
            <label for="remember_me" class="inline-flex items-center">
                <input id="remember_me" type="checkbox"
                    class="rounded border-gray-300 text-indigo-600 shadow-sm focus:ring-indigo-500" name="remember">
                <span class="ms-2 text-sm text-white">
                    {{ __('Remember me') }}
                </span>
            </label>
        </div>

        <!-- Login Button -->
        <div class="mt-6">
            <x-primary-button class="w-full justify-center text-white">
                {{ __('Log in') }}
            </x-primary-button>
        </div>

        <!-- Extra Links -->
        <div class="mt-6 text-center space-y-2">

            <p class="text-sm text-white">
                নতুন ইউজার?
                <a href="{{ route('register') }}" class="text-white font-semibold hover:underline">
                    Create your account
                </a>
            </p>

            @if (Route::has('password.request'))
            <p class="text-sm">
                <a href="{{ route('password.request') }}" class="text-white font-semibold hover:underline">
                    Forgot your password?
                </a>
            </p>
            @endif

        </div>

    </form>
</x-guest-layout>