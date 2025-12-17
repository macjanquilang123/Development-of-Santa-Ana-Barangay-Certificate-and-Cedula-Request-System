<x-guest-layout>
    <!-- Session Status -->
    <div class="flex justify-center" >
        <x-auth-session-status :status="session('status')" />
    </div>

    <form method="POST" action="{{ route('login.submit') }}">
    @csrf
        <!-- Form title -->
        <h1 class="mb-5 text-4xl font-semibold text-center">Sign In</h1>

        <!-- Email Address -->
        <div>
            <x-input-label for="email" :value="__('Email')" />
            <x-text-with-icon-form-field
                iconName="alternate_email"
                id="email"
                type="email"
                name="email"
                :value="old('email')"
                autocomplete="name"
            />
            <x-input-error :messages="$errors->get('email')" class="mt-2" />
        </div>

        <!-- Password -->
        <div class="mt-4">
            <x-input-label for="password" :value="__('Password')" />
            <x-password-with-icon-form-field
                iconName="vpn_key"
                id="password"
                name="password"
                autocomplete="current-password"
            />
            <x-input-error :messages="$errors->get('password')" class="mt-2" />
        </div>

        <!-- Remember Me & Forgot Password -->
        <div class="flex items-center justify-between mt-4 pe-1">
            <label for="remember_me" class="inline-flex items-center">
                <input id="remember_me" type="checkbox" class="border-gray-300 rounded shadow-sm text-primary dark:bg-gray-900 dark:border-gray-700 focus:ring-primary dark:focus:ring-darkPrimary dark:focus:ring-offset-gray-800" name="remember">
                <span class="text-sm text-gray-600 ms-2 dark:text-gray-400">{{ __('Remember me') }}</span>
            </label>

            @if (Route::has('password.request'))
                <a class="text-sm text-gray-600 underline rounded-md dark:text-gray-400 hover:text-gray-900 dark:hover:text-gray-100 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-primary dark:focus:ring-offset-gray-800" href="{{ route('password.request') }}">
                    {{ __('Forgot your password?') }}
                </a>
            @endif
        </div>

        <div class="block mt-4">
            <x-primary-button class="w-full bg-primary active:bg-primary focus:bg-primaryDark hover:bg-primaryDark">
                {{ __('Log in') }}
            </x-primary-button>
        </div>

        <div class="w-full mt-3 text-sm text-center">
            <p>Don't have an account? <a class="font-semibold text-primary outline-primary hover:text-primaryDark" href="{{ route('register') }}">Sign Up</a></p>
        </div>
    </form>
</x-guest-layout>
