<x-guest-layout>
    <div class="mt-6 mb-4 text-sm text-gray-600 dark:text-gray-400">
        {{ __('Forgot your password? No problem. Just let us know your email address and we will email you a password reset link that will allow you to choose a new one.') }}
    </div>

    <!-- Session Status -->
    <x-auth-session-status class="mb-4" :status="session('status')" />

    <form method="POST" action="{{ route('password.email') }}">
        @csrf

        <!-- Email Address -->
        <div class="mt-4">
        <x-text-with-icon-form-field 
                iconName="alternate_email" 
                id="email" 
                type="email" 
                name="email" 
                :value="old('email')" 
            />  
            <x-input-error :messages="$errors->get('email')" class="mt-2" />
        </div>

        <div class="flex items-center justify-end mt-4">
            <x-primary-button class="w-full bg-primary active:bg-primary focus:bg-primaryDark hover:bg-primaryDark">
                {{ __('Email Password Reset Link') }}
            </x-primary-button>
        </div>

        <div class="w-full mt-3 text-sm text-center">
            <p>Go back to <a class="font-semibold text-primary outline-primary" href="{{ route('/') }}">Sign In</a></p>
        </div>
    </form>
</x-guest-layout>
