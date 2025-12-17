@props(['forMobile' => false, 'color' => 'text-white','name' => 'No Name', 'imgSrc' =>
"/images/default-profile-avatar.jpg"])

@php
$resolution = $forMobile ? 'hidden md:flex' : 'ms-3 text-xl font-bold flex flex-row-reverse md:hidden';
@endphp

<!-- forMobile will show user avatar in mobile view and hide in desktop view. vice versa -->
<a {{ $attributes->merge(['class' => "$resolution . p-0 items-center gap-x-3"]) }}>
    <span class="block text-nowrap {{ $color }}" aria-label="user name">{{ $name }}</span>
    <div class="avatar">
        <div class="w-10 rounded-full">
            <img src="{{ $imgSrc }}" />
        </div>
    </div>
</a>