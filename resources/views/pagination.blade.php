@props(['paginator'])

@php
    // make sure we have a LengthAwarePaginator
    $p = $paginator;
    $first = $p->firstItem();
    $last = $p->lastItem();
    $total = $p->total();
    $current = $p->currentPage();
    $lastPage = $p->lastPage();
    $perPage = $p->perPage();
    // window of pages to show
    $start = max(1, $current - 2);
    $end = min($lastPage, $current + 2);
@endphp

<div class="flex items-center justify-between border-t border-white/10 px-4 py-3 sm:px-6">
  <div class="flex flex-1 justify-between sm:hidden">
    @if($p->previousPageUrl())
      <a href="{{ $p->previousPageUrl() }}" class="relative inline-flex items-center rounded-md border border-white/10 bg-white/5 px-4 py-2 text-sm font-medium text-gray-400 hover:bg-white/10">Previous</a>
    @else
      <span class="relative inline-flex items-center rounded-md border border-white/10 bg-white/2 px-4 py-2 text-sm font-medium text-gray-600">Previous</span>
    @endif

    @if($p->nextPageUrl())
      <a href="{{ $p->nextPageUrl() }}" class="relative ml-3 inline-flex items-center rounded-md border border-white/10 bg-white/5 px-4 py-2 text-sm font-medium text-gray-400 hover:bg-white/10">Next</a>
    @else
      <span class="relative ml-3 inline-flex items-center rounded-md border border-white/10 bg-white/2 px-4 py-2 text-sm font-medium text-gray-600">Next</span>
    @endif
  </div>
  <div class="hidden sm:flex sm:flex-1 sm:items-center sm:justify-between">
    <div>
      <p class="text-sm text-gray-400">
        Showing
        <span class="font-medium">{{ $first ?? 0 }}</span>
        to
        <span class="font-medium">{{ $last ?? 0 }}</span>
        of
        <span class="font-medium">{{ $total }}</span>
        results
      </p>
    </div>
    <div>
      <nav aria-label="Pagination" class="isolate inline-flex -space-x-px rounded-md">
        {{-- Previous button --}}
        @if($p->previousPageUrl())
          <a href="{{ $p->previousPageUrl() }}" class="relative inline-flex items-center rounded-l-md px-2 py-2 text-gray-400 inset-ring inset-ring-gray-700 hover:bg-white/5 focus:z-20 focus:outline-offset-0">
            <span class="sr-only">Previous</span>
            <svg viewBox="0 0 20 20" fill="currentColor" data-slot="icon" aria-hidden="true" class="size-5">
              <path d="M11.78 5.22a.75.75 0 0 1 0 1.06L8.06 10l3.72 3.72a.75.75 0 1 1-1.06 1.06l-4.25-4.25a.75.75 0 0 1 0-1.06l4.25-4.25a.75.75 0 0 1 1.06 0Z" clip-rule="evenodd" fill-rule="evenodd" />
            </svg>
          </a>
        @else
          <span class="relative inline-flex items-center rounded-l-md px-2 py-2 text-gray-600 inset-ring inset-ring-gray-700">&nbsp;</span>
        @endif

        {{-- Page links (window) --}}
        @if($start > 1)
          <a href="{{ $p->url(1) }}" class="relative inline-flex items-center px-4 py-2 text-sm font-semibold text-gray-200 inset-ring inset-ring-gray-700 hover:bg-white/5">1</a>
          @if($start > 2)
            <span class="relative inline-flex items-center px-4 py-2 text-sm font-semibold text-gray-400">...</span>
          @endif
        @endif

        @for($page = $start; $page <= $end; $page++)
          @if($page == $current)
            <a href="{{ $p->url($page) }}" aria-current="page" class="relative z-10 inline-flex items-center bg-yellow-600 px-4 py-2 text-sm font-semibold text-white">{{ $page }}</a>
          @else
            <a href="{{ $p->url($page) }}" class="relative inline-flex items-center px-4 py-2 text-sm font-semibold text-gray-600 inset-ring inset-ring-gray-700 hover:bg-white/5">{{ $page }}</a>
          @endif
        @endfor

        @if($end < $lastPage)
          @if($end < $lastPage - 1)
            <span class="relative inline-flex items-center px-4 py-2 text-sm font-semibold text-gray-400">...</span>
          @endif
          <a href="{{ $p->url($lastPage) }}" class="relative inline-flex items-center px-4 py-2 text-sm font-semibold text-gray-200 inset-ring inset-ring-gray-700 hover:bg-white/5">{{ $lastPage }}</a>
        @endif

        {{-- Next button --}}
        @if($p->nextPageUrl())
          <a href="{{ $p->nextPageUrl() }}" class="relative inline-flex items-center rounded-r-md px-2 py-2 text-gray-400 inset-ring inset-ring-gray-700 hover:bg-white/5 focus:z-20 focus:outline-offset-0">
            <span class="sr-only">Next</span>
            <svg viewBox="0 0 20 20" fill="currentColor" data-slot="icon" aria-hidden="true" class="size-5">
              <path d="M8.22 5.22a.75.75 0 0 1 1.06 0l4.25 4.25a.75.75 0 0 1 0 1.06l-4.25 4.25a.75.75 0 0 1-1.06-1.06L11.94 10 8.22 6.28a.75.75 0 0 1 0-1.06Z" clip-rule="evenodd" fill-rule="evenodd" />
            </svg>
          </a>
        @else
          <span class="relative inline-flex items-center rounded-r-md px-2 py-2 text-gray-600 inset-ring inset-ring-gray-700">&nbsp;</span>
        @endif
      </nav>
    </div>
  </div>
</div>