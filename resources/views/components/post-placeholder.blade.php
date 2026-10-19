@props(['slug', 'item'])

@php
    $isEvent = $item['type'] === 'event';
    $type = \App\Enums\PostType::from($item['type']);
    $showRoute = $isEvent ? route('events.show', $slug) : route('blog.show', $slug);
@endphp

<a href="{{ $showRoute }}" class="group block overflow-hidden rounded-lg border border-gray-100 bg-white shadow-sm transition hover:shadow-md">
    <div class="relative aspect-16/10 w-full overflow-hidden bg-custom-gray-light">
        <span
            class="absolute left-4 top-4 z-10 inline-block rounded px-2 py-1 text-xs font-semibold uppercase tracking-wide {{ $isEvent ? 'bg-custom-purple text-white' : 'bg-gray-900 text-white' }}"
        >
            {{ $type->getLabel() }}
        </span>
        <img src="{{ asset($item['image']) }}" alt="{{ __('filler.'.$slug.'.title') }}" loading="lazy" class="h-full w-full object-cover transition duration-200 group-hover:scale-105">
    </div>
    <div class="p-5">
        <p class="flex items-center gap-2 text-xs text-custom-purple">
            <span>{{ __('filler.'.$slug.'.date') }}</span>
            <span>|</span>
            <span>{{ __('filler.'.$slug.'.category') }}</span>
        </p>
        <h3 class="mt-2 text-lg font-medium text-gray-900 group-hover:text-custom-orange">{{ __('filler.'.$slug.'.title') }}</h3>
        <p class="mt-2 text-sm text-gray-600 line-clamp-3">{{ __('filler.'.$slug.'.excerpt') }}</p>
        <div class="mt-4 border-t border-gray-100 pt-4">
            <p class="flex items-center gap-1 text-sm font-semibold text-custom-orange">
                {{ __('posts.read_more') }}<span>&rarr;</span>
            </p>
        </div>
    </div>
</a>
