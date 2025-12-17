<ul class="space-x-0.5 join flex justify-center absolute  bottom-0 inset-x-0 w-full bg-white border-t border-t-gray-50 shadow-2xl rounded-sm h-10 items-center py-4">
  {{-- Previous Page Link --}}
  @if ($paginator->onFirstPage())
  <li class="font-normal text-black btn-sm btn-disabled join-item btn"><svg
      class="inline-flex w-6 h-6 leading-none text-gray-500" fill="none" viewBox="0 0 24 24" stroke="currentColor">
      <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7" />
    </svg>
  <li>
    @else
  <li><a class="font-normal text-black bg-gray-50 join-item btn btn-sm " href="{{ $paginator->previousPageUrl() }}"
      rel="prev"><svg class="inline-flex w-6 h-6 leading-none text-gray-500" fill="none" viewBox="0 0 24 24"
        stroke="currentColor">
        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7" />
      </svg></a></li>
  @endif


  {{-- Next Page Link --}}
  @if ($paginator->hasMorePages())
  <li><a class="font-normal text-black bg-gray-50 join-item btn btn-sm " href="{{ $paginator->nextPageUrl() }}"
      rel="next"><svg class="inline-flex w-6 h-6 leading-none text-gray-500" fill="none" viewBox="0 0 24 24"
        stroke="currentColor">
        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7" />
      </svg></a></li>
  @else
  <li class="font-normal text-black join-item btn btn-disabled btn-sm"> <svg
      class="inline-flex w-6 h-6 leading-none text-gray-500" fill="none" viewBox="0 0 24 24" stroke="currentColor">
      <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7" />
    </svg></li>
  @endif
</ul>