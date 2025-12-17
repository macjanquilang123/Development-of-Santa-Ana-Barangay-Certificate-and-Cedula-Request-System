@props([
'name' => 'No Name',
'email' => 'No email',
'role' => 'undefined role',
'imgSrc' => '/images/default-profile-avatar.jpg',
])

<div class="flex flex-col gap-2 mt-4 md:gap-6 md:flex-row md:flex-1 drop-shadow">
    <!-- LEFT SIDE: User Info Card -->
    <div
        class="flex flex-col justify-between w-full px-6 pt-4 pb-4 bg-white md:pt-10 gap-y-8 2xl:gap-y-16 2xl:self-start md:w-72 lg:w-96">
        <!-- TOP: User Info -->
        <div class="text-center {{ strtoupper($role) == " CAPTAIN" ? "md:pb-12" : "" }}">
            <div class="avatar">
                <div class="w-40 border rounded-full border-gray-50">
                    <img src="{{ $imgSrc }}" />
                </div>
            </div>
            <span class="block mt-2 text-2xl font-bold md:mt-5" aria-label="user name">{{ $name }}</span>
            <span class="block text-xs text-primaryDark" aria-label="user email">{{ $email }}</span>
            <span class="block mt-2 text-lg font-bold" aria-label="user role">{{ strtoupper($role) }}</span>
        </div>
        <!-- BOTTOM: Delete Account Info -->
        <div class="pt-4 border-t border-dashed {{ strtoupper($role) == " CAPTAIN" ? "hidden" : "" }}">
            <h1 class="mb-2 text-xl font-bold">Delete Account</h1>
            <p class="mb-6 text-sm text-justify">Once your account is deleted, all of its resources and data will be
                permanently deleted. Before deleting your account, please download any data or information that you wish
                to
                retain.
            </p>
            <!-- Log Out -->
            <x-danger-button x-data="" x-on:click.prevent="$dispatch('open-modal', 'confirm-user-deletion')">{{
                __('Delete Account') }}</x-danger-button>

            <x-modal name="confirm-user-deletion" :show="$errors->userDeletion->isNotEmpty()" focusable>
                <form method="post" action="{{ route('profile.destroy') }}" class="p-6">
                    @csrf
                    @method('delete')

                    <h2 class="text-lg font-medium text-gray-900 dark:text-gray-100">
                        {{ __('Are you sure you want to delete your account?') }}
                    </h2>

                    <p class="mt-1 text-sm text-gray-600 dark:text-gray-400">
                        {{ __('Once your account is deleted, all of its resources and data will be permanently deleted.
                        Please enter your password to confirm you would like to permanently delete your account.') }}
                    </p>

                    <div class="mt-6">
                        <x-input-label for="password" value="{{ __('Password') }}" class="sr-only" />

                        <x-text-input id="password" name="password" type="password" class="block w-3/4 mt-1"
                            placeholder="{{ __('Password') }}" />

                        <x-input-error :messages="$errors->userDeletion->get('password')" class="mt-2" />
                    </div>

                    <div class="flex justify-end mt-6">
                        <x-secondary-button x-on:click="$dispatch('close')">
                            {{ __('Cancel') }}
                        </x-secondary-button>

                        <x-danger-button class="ms-3">
                            {{ __('Delete Account') }}
                        </x-danger-button>
                    </div>
                </form>
            </x-modal>
        </div>
    </div>


    <!-- RIGHT SIDE: Profile Account -->
    <div class="flex flex-col flex-1 p-4 bg-white xl:px-8 xl:pb-6">
        <!-- Header -->
        <div class="flex flex-col justify-between pb-4 border-b gap-y-2 xl:flex-row border-b-gray-300">
            <h1 class="text-xl font-bold text-primary">Profile Account
            </h1>
            <ul class="flex text-sm justify-evenly gap-x-0 xl:gap-x-6">
                <x-profile-tab-btn label="User Account" :href="route('profile.edit')"
                    :active="request()->routeIs('profile.edit')" />

                <x-profile-tab-btn label="Change Avatar" :href="route('change-avatar')"
                    :active="request()->routeIs('change-avatar')" />

                <x-profile-tab-btn label="Change Password" :href="route('change-password')"
                    :active="request()->routeIs('change-password')" />
            </ul>
        </div>

        <!-- Body -->
        <div class="flex flex-col flex-1">
            {{ $slot }}
        </div>
    </div>
</div>