@props(['iconName', 'title'=>'Untitled', 'subtitle' => '', 'value' => 0])

<div  aria-label="analytic card" {!! $attributes->merge(['class' => 'w-full px-2 drop-shadow py-2 rounded sm:px-4']) !!}>
  <span class="text-sm font-extrabold md:text-xs lg:text-sm" aria-label="title">{{$title}}</span>
  <div class="flex items-center justify-between pt-2">
      <span class="mt-1.5 text-3xl md:text-2xl lg:text-3xl 2xl:text-4xl font-extrabold text-primaryDark">{{$value}}</span>
      <span class="text-5xl text-primaryDark md:text-4xl lg:text-5xl 2xl:text-6xl material-symbols-outlined">
          {{$iconName}}
      </span>
  </div>
  <span class="text-xs" aria-label="subtitle">{{$subtitle}}</span>
</div>
