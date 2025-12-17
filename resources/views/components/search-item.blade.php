@props(['route', 'search'])

<div class="block md:hidden" x-data="{ showSearchbar: false }">
    <x-icon-button @click="showSearchbar = true" x-show="!showSearchbar" iconOnly="true"
        class="flex text-xl bg-green-500 md:hidden" icon-name="search"></x-icon-button>

    <form x-show="showSearchbar" x-cloak method="get" style="display: none !important;" action="{{ $route }}"
        class="absolute inset-0 flex items-center px-2 mb-0 bg-primary">
        <div class="flex-1">
            <input name="search" class="w-full text-black border-none rounded-s input-sm" placeholder="Search..."
                value="{{ isset($search) ? $search : '' }}" />
        </div>
        <div class="font-semibold text-white bg-green-500 rounded-e hover:bg-green-600">
            <button class="btn-sm" type="submit">Search</button>
        </div>
        <x-icon-button @click="showSearchbar = false" iconOnly="true" type="button"
            class="flex text-xl bg-green-500 ms-2 md:hidden" icon-name="close"></x-icon-button>
    </form>
</div>

{{-- The reason why i duplicate the form is to hide alphinejs bug that show page blip evey reload --}}
<form action="{{ $route }}" class="items-center hidden px-0 mb-0 md:flex bg-primary w-72">
    <div>
        <input name="search" class="w-full text-black border-none rounded-s input-sm" placeholder="Search..."
            value="{{ isset($search) ? $search : '' }}" />
    </div>
    <div class="font-semibold text-white bg-green-500 rounded-e hover:bg-green-600">
        <button class="btn-sm" type="submit">Search</button>
    </div>
    <x-icon-button @click="showSearchbar = false" iconOnly="true" type="button"
        class="flex text-xl bg-green-500 ms-2 md:hidden" icon-name="close"></x-icon-button>
</form>