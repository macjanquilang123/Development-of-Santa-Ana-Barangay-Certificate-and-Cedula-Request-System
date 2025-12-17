@props(['iconName' => '', 'id' => '', 'type' => 'text', 'name' => 'name', 'value' => '', 'autocomplete' => '', 'holder' => ''])

<div class="relative">
    <span class="absolute text-lg text-gray-300 -translate-y-1/2 select-none material-symbols-outlined left-2 top-1/2">
        {{ $iconName }}
    </span>
    <x-text-input id="{{$id}}" class="block w-full pl-8 mt-1" type="{{$type}}" name="{{$name}}" value="{{$value}}" required autofocus autocomplete="{{$autocomplete}}" placeholder="{{ $holder }}"/>
</div>
