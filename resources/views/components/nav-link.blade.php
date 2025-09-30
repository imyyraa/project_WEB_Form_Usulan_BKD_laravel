@props(['active' => false])

<a
  {{ $attributes->merge([
      'class' => 'block md:inline-block rounded-md px-3 py-2 text-base md:text-sm font-medium ' .
                 ($active
                    ? 'bg-gray-900 dark:bg-gray-950/50 text-white'
                    : 'text-gray-300 hover:bg-white/5 hover:text-white')
  ]) }}
  @if($active) aria-current="page" @endif
>
  {{ $slot }}
</a>
