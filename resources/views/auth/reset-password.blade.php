<x-guest-layout>
    <form method="POST" action="{{ route('password.store') }}">
        @csrf

        <!-- Password Reset Token -->
        <input type="hidden" name="token" value="{{ $request->route('token') }}">

        <!-- Email Address -->
        <div class="mt-4">
            <x-input-label for="email" :value="__('Email')" />
            <x-text-with-icon-form-field 
                iconName="alternate_email" 
                id="email" 
                type="email" 
                name="email" 
                
                autocomplete="username"
            />
            <!--:value="old('email', $request->email)"  -->
            <x-input-error :messages="$errors->get('email')" class="mt-2" />
        </div>

        <!-- New Password -->
        <div class="mt-4">
            <x-input-label for="password" :value="__('New Password')" />
            <x-password-with-icon-form-field 
                iconName="vpn_key" 
                id="password" 
                name="password" 
                autocomplete="new-password" 
            />
            <x-input-error :messages="$errors->get('password')" class="mt-2" />
        </div>

        <!-- Confirm New Password -->
        <div class="mt-4">
        <x-input-label for="password_confirmation" :value="__('Confirm New Password')" />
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
            {{ __('Reset Password') }}
            </x-primary-button>
        </div>
        
        <div class="w-full mt-3 text-sm text-center">
            <p>Go back to <a class="font-semibold text-primary outline-primary" href="{{ route('/') }}">Sign In</a></p>
        </div>
    </form>
</x-guest-layout>
