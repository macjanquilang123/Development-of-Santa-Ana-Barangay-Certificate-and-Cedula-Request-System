@props(['value' => 'On Process'])

@php
$color = [
  'on process' => 'bg-indigo-100 text-indigo-800 dark:text-indigo-400 border border-indigo-400',
  'ready to pickup' => 'bg-green-100 text-green-800 dark:bg-gray-700 dark:text-green-400 border border-green-400',
  'released' => 'bg-gray-100 text-gray-800 dark:bg-gray-700 dark:text-gray-400 border border-gray-500',
  'rejected' => 'bg-red-100 text-red-800 dark:text-red-400 border border-red-400',
];
@endphp


<div class=" {{$color[strtolower($value)]}} py-1 text-sm text-center m-auto rounded w-40">{{$value}}</div>
