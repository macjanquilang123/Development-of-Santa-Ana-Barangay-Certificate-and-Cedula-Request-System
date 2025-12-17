@props([
'name' => 'No Name',
'email' => 'No email',
'role' => 'undefined role',
'imgSrc' => '/images/default-profile-avatar.jpg',
])

<div class="flex flex-col gap-2 mt-4 md:gap-6 md:flex-row md:flex-1 drop-shadow">
    <!-- LEFT SIDE: User Info Card -->
    <div
        class="flex flex-col w-full px-6 pt-4 pb-4 bg-white md:pt-10 gap-y-8 2xl:gap-y-16 2xl:self-start md:w-72 lg:w-96">
        <!-- TOP: User Info -->
        <div class="text-center">
            <div class="avatar">
                <div class="w-40 rounded-full">
                    <img src="{{ $imgSrc }}" />
                </div>
            </div>
            <span class="block mt-2 text-2xl font-bold md:mt-5" aria-label="user name">{{ $name }}</span>
            <span class="block text-xs text-primaryDark" aria-label="user email">{{ $email }}</span>
            <span class="block mt-2 text-lg font-bold" aria-label="user role">{{ strtoupper($role) }}</span>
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