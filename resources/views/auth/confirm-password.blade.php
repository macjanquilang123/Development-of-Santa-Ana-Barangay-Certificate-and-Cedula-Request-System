<x-guest-layout>
    <div class="mb-4 text-sm text-gray-600 dark:text-gray-400">
        {{ __('This is a secure area of the application. Please confirm your password before continuing.') }}
    </div>

    <form method="POST" action="{{ route('password.confirm') }}">
        @csrf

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

        <div class="block mt-6">
            <x-primary-button class="w-full bg-primary active:bg-primary focus:bg-primaryDark hover:bg-primaryDark">
            {{ __('Confirm') }}
            </x-primary-button>
        </div>
    </form>
</x-guest-layout>
