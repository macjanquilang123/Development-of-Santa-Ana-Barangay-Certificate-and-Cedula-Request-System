@props(['name', 'iconName' => 'disabled_by_default', 'active' => false])

@php
$add = $active ? 'bg-green-200' : 'hover:bg-green-50';
@endphp

<li>
  <a {{ $attributes->merge(['class' => "gap-x-4 flex py-2 items-center px-4 text-primary . $add"]) }}>
    <span class="block material-symbols-outlined">
      {{ $iconName }}
    </span>
    <span :class="!showSideBar && 'hidden'" class="block font-semibold" aria-label="nav button">
      {{ $name }}
    </span>
  </a>
</li>