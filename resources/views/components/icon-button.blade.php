@props(['iconName' => '', 'iconStart' => false, 'iconOnly' => false])

<button {{ $attributes->merge(['class' => 'px-2 text-white border-none rounded min-w-max btn btn-sm']) }}>
  @if($iconOnly == false)
  <span>{{$slot}}</span>
  @endif
  <span class="{{$iconStart ? 'order-first' : ''}} text-lg material-symbols-outlined">{{$iconName}}</span>
</button>