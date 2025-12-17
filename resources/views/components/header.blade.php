@props(['iconName' => null, 'name' => 'Untitled', 'actions' => false])

<div {!! $attributes->merge([
    'class' => 'flex items-center justify-between drop-shadow relative md:px-4 p-2 text-xl h-12 font-semibold text-white bg-primary',
    ]) !!}>
    <div class="flex items-center gap-x-2">
        <!-- if there is no iconName provided remove icon element -->
        @if ($iconName)
        <span class="block material-symbols-outlined">{{ $iconName }}</span>
        @endif
        <h1 class="block text-lg md:text-xl">{{ $name }}</h1>
    </div>

    <div class="flex items-center gap-x-1.5 md:gap-x-4">
        {{ $actions }}
    </div>
</div>