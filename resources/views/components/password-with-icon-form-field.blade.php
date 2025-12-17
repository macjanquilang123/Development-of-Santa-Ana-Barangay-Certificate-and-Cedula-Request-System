@props(['iconName' => '', 'id' => '', 'name' => 'name', 'autocomplete' => '', 'holder' => '', 'pattern' => '(.*?)',
'minlength' => '0'])

<div x-data="{ show: false }" class="relative">
    <span class="absolute text-lg text-gray-300 -translate-y-1/2 select-none material-symbols-outlined left-2 top-1/2">
        {{$iconName}}
    </span>
    <x-text-input id="{{$id}}" name="{{$name}}" class="block w-full px-8 mt-1" ::type="show ? 'text' : 'password'"
        pattern="{{ $pattern }}" minlength={{$minlength}} required autocomplete="{{$autocomplete}}"
        placeholder="{{ $holder }}" />
    <span @click="show = !show" :class="{'hidden': !show, 'block':show }"
        class="absolute text-lg text-gray-300 -translate-y-1/2 select-none material-symbols-outlined right-2 top-1/2">
        visibility
    </span>
    <span @click="show = !show" :class="{'hidden': show, 'block':!show }"
        class="absolute text-lg text-gray-300 -translate-y-1/2 select-none material-symbols-outlined right-2 top-1/2">
        visibility_off
    </span>
</div>