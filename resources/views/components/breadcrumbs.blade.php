@props(['iconName' => 'home'])

<div class="flex items-center w-full bg-white ps-2 gap-x-2 min-h-5 md:min-h-7 drop-shadow">
      <span class="block text-sm material-symbols-outlined">
            {{$iconName}}
      </span>
      <div class="text-sm breadcrumbs">
            {{$slot}}
          </div>
</div>