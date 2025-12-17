@props(['label', 'active' => false, 'href'])

@php
$add = $active ? 'border-b-primary text-primary border-b-2' : 'hover:text-primary';
@endphp

<li><a {{ $attributes->merge(['class' => "pb-1 transition-colors active:text-black text-xs md:text-sm . $add"]) }}
    href="{{ $href }}">{{$label}}</a></li>