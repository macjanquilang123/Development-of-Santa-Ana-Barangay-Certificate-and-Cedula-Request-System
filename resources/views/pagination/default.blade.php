
@if ($paginator->hasPages())
<div class="absolute hidden text-xs start-4 lg:block">Showing {{$paginator->firstItem()}} to {{$paginator->lastItem()}}
  of {{$paginator->total()}} results</div>

<ul class="space-x-0.5 join ">
  {{-- Previous Page Link --}}
  @if ($paginator->onFirstPage())
  <li class="px-2 text-xs font-normal text-black border-none btn-disabled join-item btn btn-sm">« Prev
  <li>
    @else
  <li><a class="px-2.5 text-xs font-normal bg-gray-50 text-black border-none join-item btn btn-sm"
      href="{{ $paginator->previousPageUrl() }}" rel="prev">
      « Prev</a></li>
  @endif

  {{-- Pagination Elements --}}
  @foreach ($elements as $element)
  {{-- "Three Dots" Separator --}}
  @if (is_string($element))
  <li class="hidden px-3 bg-white border-none shadow-none md:block join-item"><span>{{ $element }}</span></li>
  @endif

  {{-- Array Of Links --}}
  @if (is_array($element))

  @foreach ($element as $page => $url)
  {{-- Highlight current page --}}
  @if ($page == $paginator->currentPage())
  <li  class="hidden md:block "><span class="w-10 text-white border-none shadow-none bg-primary join-item btn btn-sm">{{ $page }}</span></li>
  @else
  <li class="hidden md:block "><a class="w-10 bg-white border-none shadow-none join-item btn btn-sm" href="{{ $url }}">{{
      $page }}</a></li>
  @endif
  @endforeach
  @endif
  @endforeach

  {{-- Next Page Link --}}
  @if ($paginator->hasMorePages())
  <li><a class="px-2.5 text-xs font-normal bg-gray-50 text-black border-none join-item btn btn-sm"
      href="{{ $paginator->nextPageUrl() }}" rel="next">
      Next »</a></li>
  @else
  <li class="px-2 text-xs font-normal text-black border-none join-item btn btn-sm btn-disabled">Next »</li>
  @endif
</ul>
@endif