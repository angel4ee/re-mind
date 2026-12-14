@include('layout.header')
@php
    $isEvent = $item['type'] === 'event';
@endphp
<article class="mx-auto max-w-5xl px-6 py-12 sm:py-16">
    <a
        href="{{ $isEvent ? route('events.index') : route('blog.index') }}"
        aria-label="{{ $isEvent ? __('posts.back_to_events') : __('posts.back_to_blogs') }}"
        class="inline-flex h-10 w-10 items-center justify-center rounded-none bg-custom-orange text-xl font-semibold text-black transition-colors hover:bg-orange-300"
    >
        &lsaquo;
    </a>

    <p class="mt-8 flex items-center gap-2 text-sm text-custom-orange">
        <img src="{{ asset('images/lineOrange.png') }}" class="h-px w-4 shrink-0" alt="">
        {{ \App\Enums\PostType::from($item['type'])->getLabel() }} &middot; {{ __('filler.'.$slug.'.date') }}
    </p>
    <h1 class="mt-4 text-4xl font-medium text-gray-900 sm:text-5xl md:text-6xl">{{ __('filler.'.$slug.'.title') }}</h1>

    <img src="{{ asset($item['image']) }}" alt="{{ __('filler.'.$slug.'.title') }}" class="mt-10 w-full rounded-lg object-cover {{ ! empty($item['gallery']) ? 'max-h-[40rem]' : '' }}">

    <div class="prose mt-10 max-w-none">
        {!! __('filler.'.$slug.'.body') !!}
    </div>

    @if (! empty($item['gallery']))
        <div class="mt-12 grid grid-cols-2 gap-4 sm:grid-cols-3 md:gap-6">
            @foreach ($item['gallery'] as $photo)
                <a href="{{ asset($photo) }}" target="_blank" rel="noopener" class="block overflow-hidden rounded-lg">
                    <img src="{{ asset($photo) }}" alt="{{ __('filler.'.$slug.'.title') }}" loading="lazy" class="aspect-3/4 w-full object-cover transition duration-200 hover:scale-105">
                </a>
            @endforeach
        </div>
    @endif
</article>
@include('layout.footer')
