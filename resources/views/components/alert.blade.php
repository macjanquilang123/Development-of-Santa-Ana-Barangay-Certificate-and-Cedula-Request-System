@props(['variant' => 'info', 'message' => '', 'class' => ''])

@php
$color = [
'info' => 'text-blue-500 bg-blue-100',
'warning' => 'text-red-500 bg-red-100',
];
@endphp

<div role="alert" class='px-3 py-1 flex items-center gap-x-2 my-2 md:my-4 rounded-md alert {{$color[$variant]}} {{$class}}'>
    <span class="inline-block material-symbols-outlined">info</span>
    <span class="inline-block text-sm">{{$message}}</span>
</div>