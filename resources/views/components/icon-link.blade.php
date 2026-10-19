@props(['href', 'icon', 'label', 'external' => false, 'text' => null])
<a href="{{ $href }}" aria-label="{{ $label }}" @unless ($text) title="{{ $label }}" @endunless @if ($external) target="_blank" rel="noopener noreferrer" @endif
   class="group inline-flex items-center gap-2 text-sm hover:text-custom-orange focus-visible:outline-2 focus-visible:outline-offset-4 focus-visible:outline-black">
    <span class="flex h-9 w-9 shrink-0 items-center justify-center rounded-full border border-black group-hover:border-custom-orange group-focus-visible:bg-custom-orange"><i class="{{ $icon }} text-custom-orange group-focus-visible:text-black" aria-hidden="true"></i></span>
    @if ($text)<span>{{ $text }}</span>@endif
</a>
