@include('layout.header')
<section class="relative bg-cover bg-center bg-no-repeat" style="background-image: url('{{ asset('images/resultsCover.png') }}')">
    <div class="absolute inset-0 bg-black/50"></div>
    <div class="relative mx-auto flex max-w-7xl px-6 py-16 sm:py-24 md:py-32 lg:py-40">
        <div class="max-w-2xl space-y-6 text-white">
            <p class="flex items-center justify-start gap-2 text-sm uppercase text-custom-orange"><img src="{{ asset('images/lineOrange.png') }}" class="w-4 h-px shrink-0" alt="">{{ __('results.eyebrow') }}</p>
            <h1 class="text-4xl sm:text-5xl md:text-6xl font-medium text-white">{{ mb_strtoupper(__('nav.key_activities')) }}</h1>
        </div>
    </div>
</section>

<section class="mx-auto max-w-7xl px-6 py-16 sm:py-24 md:py-32">
    <div>
        <h2 class="font-heading text-xl sm:text-2xl font-semibold uppercase mb-4 max-w-3xl">{{ __('results.intro_title') }}</h2>
        <p class="max-w-3xl text-gray-600 mb-10 md:mb-16">{{ __('results.intro_paragraph') }}</p>
    </div>
    @if ($results->isEmpty())
        <p class="text-gray-600">{{ __('results.none') }}</p>
    @else
        <div class="flex flex-wrap justify-start gap-6">
            @foreach ($results as $result)
                <article class="basis-full border border-black/[7.3%] p-6 flex flex-col gap-4 sm:basis-[calc(50%-0.75rem)] lg:basis-[calc(33.333%-1rem)]">
                    @if ($result->image_url)
                        <div class="flex h-24 w-full items-center justify-center">
                            <img src="{{ $result->image_url }}" alt="" loading="lazy" class="max-h-full max-w-full object-contain">
                        </div>
                    @endif
                    <h2 class="text-xl font-medium">{{ $result->title }}</h2>
                    @if ($result->description)
                        <p class="line-clamp-4 text-sm text-gray-600">{{ $result->description }}</p>
                    @endif
                    @if ($result->link || $result->file_url)
                        <div class="mt-auto flex flex-wrap gap-x-6 gap-y-2 border-t border-black/[7.3%] pt-4 text-sm font-semibold text-custom-orange">
                            @if ($result->link)
                                <a href="{{ $result->link }}" @if (str_starts_with($result->link, 'http')) target="_blank" rel="noopener noreferrer" @endif>{{ __('posts.read_more') }} &rarr;</a>
                            @endif
                            @if ($result->file_url)
                                <a href="{{ $result->file_url }}" download>{{ __('results.download') }}</a>
                            @endif
                        </div>
                    @endif
                </article>
            @endforeach
        </div>
    @endif
</section>
@include('layout.footer')
