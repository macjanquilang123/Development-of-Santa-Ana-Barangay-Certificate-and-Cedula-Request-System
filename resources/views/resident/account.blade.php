@props(['default' => '/images/default-profile-avatar.jpg'])
<x-app-layout class="flex flex-col">
    <x-breadcrumbs iconName="person">
        <ul>
            <li>Profile</li>
        </ul>
    </x-breadcrumbs>

    <x-profile name="{{ Auth::user()->name }}" email="{{ Auth::user()->email }}"
        role="{{ Auth::user()->role }}" imgSrc="{{ $imgSrc ? asset($imgSrc) : $default }}">
        {{-- Change the displayed tab based on selected nav item (user account, change pass, change avatar) --}}
        @if (Route::is('profile.edit'))
        @include('resident.partials.user-account')
        @elseif (Route::is('change-avatar'))
        @include('resident.partials.change-avatar', ['profilePic' => $imgSrc])
        @elseif (Route::is('change-password'))
        @include('resident.partials.change-password')
        @endif
    </x-profile>
</x-app-layout>