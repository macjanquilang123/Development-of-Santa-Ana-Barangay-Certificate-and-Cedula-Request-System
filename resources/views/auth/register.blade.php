<x-guest-layout>
    <form method="POST" action="{{ route('register.submit') }}">
        @csrf

        <!-- Form title -->
        <h1 class="mb-5 text-4xl font-semibold text-center">Sign Up</h1>

        <!-- Name -->
        <div class="mt-4">
        <x-input-label for="name" :value="__('Name')" />
            <x-text-with-icon-form-field
                iconName="person"
                id="name"
                name="name"
                :value="old('name')"
                autocomplete="name"
                holder="ex. Cruz, Juan A."
            />
            <x-input-error :messages="$errors->get('name')" class="mt-2" />
        </div>

        <!-- Email Address -->
        <div class="mt-4">
            <x-input-label for="email" :value="__('Email')" />
            <x-text-with-icon-form-field
                iconName="alternate_email"
                id="email"
                type="email"
                name="email"
                :value="old('email')"
                autocomplete="name"
                holder="ex. cruz.juan@gmail.com"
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
                autocomplete="password"
                holder="8 characters long"
            />
            <x-input-error :messages="$errors->get('password')" class="mt-2" />
        </div>

        <!-- Confirm Password -->
        <div class="mt-4">
            <x-input-label for="password_confirmation" :value="__('Confirm Password')" />
            <x-password-with-icon-form-field
                iconName="vpn_key"
                id="password_confirmation"
                name="password_confirmation"
                autocomplete="new-password"
            />
            <x-input-error :messages="$errors->get('password_confirmation')" class="mt-2" />
        </div>

        <div class="block mt-6">
            <x-primary-button class="w-full bg-primary active:bg-primary focus:bg-primaryDark hover:bg-primaryDark">
                {{ __('Register') }}
            </x-primary-button>
        </div>

        <div class="w-full mt-3 text-sm text-center">
            <p>Already have an account? <a class="font-semibold text-primary outline-primary hover:text-primaryDark" href="{{ route('/') }}">Sign In</a></p>
        </div>
    </form>
</x-guest-layout>
