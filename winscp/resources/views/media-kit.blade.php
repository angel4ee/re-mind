@include('layout.header')
<section class="bg-cover bg-center bg-no-repeat" style="background-image: url('{{ asset('images/allCover.png') }}')">
    <div class="mx-auto max-w-7xl px-6 py-16 sm:py-24 md:py-32">
        <p class="flex items-center justify-start gap-2 text-sm uppercase text-custom-orange"><img src="{{ asset('images/lineOrange.png') }}" class="w-4 h-px shrink-0" alt="">{{ __('nav.news_media') }}</p>
        <h1 class="text-4xl sm:text-5xl md:text-6xl font-medium text-white">{{ __('media-kit.title') }}</h1>
    </div>
</section>
<section class="mx-auto max-w-7xl px-6 py-16 sm:py-24 md:py-32 space-y-16">
    <p class="max-w-3xl text-gray-600">{{ __('media-kit.intro') }}</p>

    <div>
        <h2 class="text-2xl sm:text-3xl font-medium mb-6">{{ __('media-kit.logos_title') }}</h2>
        <div class="grid grid-cols-1 sm:grid-cols-2 gap-6">
            <div class="border border-gray-200 p-6">
                <div class="flex h-24 items-center justify-center bg-white"><img src="{{ asset('images/Primary Logo_Black Typography_SVG.svg') }}" alt="{{ __('media-kit.logo_dark') }}" class="max-h-full max-w-full"></div>
                <a href="{{ asset('images/Primary Logo_Black Typography_SVG.svg') }}" download class="mt-4 inline-block text-sm font-semibold text-custom-orange">{{ __('media-kit.logo_dark') }} (SVG) &darr;</a>
            </div>
            <div class="border border-gray-200 p-6">
                <div class="flex h-24 items-center justify-center bg-black"><img src="{{ asset('images/Primary Logo_White Typography_SVG.svg') }}" alt="{{ __('media-kit.logo_light') }}" class="max-h-full max-w-full"></div>
                <a href="{{ asset('images/Primary Logo_White Typography_SVG.svg') }}" download class="mt-4 inline-block text-sm font-semibold text-custom-orange">{{ __('media-kit.logo_light') }} (SVG) &darr;</a>
            </div>
        </div>
        @php
            $files = fn (string $dir) => collect(glob(public_path("media-kit/$dir/*.*")) ?: [])
                ->reject(fn ($p) => basename($p) === '.gitkeep')->sort()->values();
            $extraLogos = $files('logos');
        @endphp
        @if ($extraLogos->isNotEmpty())
            <div class="mt-6 grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-4">
                @foreach ($extraLogos as $p)
                    @php $url = asset('media-kit/logos/'.rawurlencode(basename($p))); @endphp
                    <a href="{{ $url }}" download class="flex items-center justify-between gap-3 border border-gray-200 p-4 text-sm font-semibold text-custom-orange hover:bg-custom-gray-light">
                        <span class="truncate">{{ pathinfo($p, PATHINFO_FILENAME) }}</span><span aria-hidden="true">&darr; {{ strtoupper(pathinfo($p, PATHINFO_EXTENSION)) }}</span>
                    </a>
                @endforeach
            </div>
        @endif
    </div>

    <div>
        <h2 class="text-2xl sm:text-3xl font-medium mb-6">{{ __('media-kit.materials_title') }}</h2>
        <ul class="space-y-3">
            <li><a href="{{ route('results.blueprint') }}" class="font-semibold text-custom-orange">{{ __('media-kit.blueprint_link') }} &rarr;</a></li>
        </ul>
        @php
            $locales = array_keys(config('locales'));
            $slots = collect(config('media-kit.slots'))->map(function ($slot, $name) use ($locales) {
                $links = collect(glob(public_path("media-kit/$name/*.*")) ?: [])
                    ->reject(fn ($p) => basename($p) === '.gitkeep')
                    ->filter(function ($p) use ($locales) {
                        $base = pathinfo($p, PATHINFO_FILENAME);
                        return ! in_array($base, $locales, true) || $base === app()->getLocale();
                    })->sort()->values()
                    ->map(fn ($p) => ['url' => asset("media-kit/$name/".rawurlencode(basename($p))), 'ext' => strtoupper(pathinfo($p, PATHINFO_EXTENSION))]);
                if ($links->isEmpty() && $slot['url']) {
                    $links = collect([['url' => $slot['url'], 'ext' => null]]);
                }
                return $links;
            })->filter(fn ($links) => $links->isNotEmpty());
        @endphp
        @if ($slots->isNotEmpty())
            <div class="mt-8 grid grid-cols-1 sm:grid-cols-2 gap-6">
                @foreach ($slots as $name => $links)
                    <div class="border border-gray-200 p-6">
                        <h3 class="text-lg font-medium">{{ __("media-kit.items.$name.title") }}</h3>
                        <p class="mt-2 text-sm text-gray-600">{{ __("media-kit.items.$name.description") }}</p>
                        <div class="mt-4 flex flex-wrap gap-x-6 gap-y-2">
                            @foreach ($links as $link)
                                <a href="{{ $link['url'] }}" target="_blank" rel="noopener noreferrer" @if ($link['ext']) download @endif class="text-sm font-semibold text-custom-orange">{{ __('media-kit.download') }}@if ($link['ext']) ({{ $link['ext'] }})@endif &darr;</a>
                            @endforeach
                        </div>
                    </div>
                @endforeach
            </div>
        @endif
    </div>

    <div>
        <h2 class="text-2xl sm:text-3xl font-medium mb-6">{{ __('media-kit.videos_title') }}</h2>
        @if ($videos->isNotEmpty())
            <div class="grid gap-8 sm:grid-cols-2">
                @foreach ($videos as $video)
                    <figure>
                        <div class="aspect-video w-full bg-black">
                            <iframe src="https://www.youtube-nocookie.com/embed/{{ $video->youtube_id }}" title="{{ $video->title }}" loading="lazy" allow="accelerometer; encrypted-media; gyroscope; picture-in-picture; fullscreen" referrerpolicy="strict-origin-when-cross-origin" allowfullscreen class="h-full w-full"></iframe>
                        </div>
                        <figcaption class="mt-2 text-sm font-semibold">{{ $video->title }}</figcaption>
                    </figure>
                @endforeach
            </div>
        @else
            <p class="text-gray-600">{{ __('media-kit.videos_soon') }}</p>
        @endif
        @if (config('social.youtube'))
            <a href="{{ config('social.youtube') }}" target="_blank" rel="noopener noreferrer" class="mt-6 inline-flex items-center gap-2 bg-custom-orange px-5 py-3 text-[13px] font-semibold text-black hover:bg-orange-300 transition-colors"><i class="fa-brands fa-youtube" aria-hidden="true"></i>{{ __('media-kit.youtube_link') }}</a>
        @endif
    </div>

    <div class="border-t-2 border-black pt-6">
        <h2 class="text-2xl sm:text-3xl font-medium mb-4">{{ __('media-kit.contact_title') }}</h2>
        <p class="text-gray-600">{{ __('media-kit.contact_text') }} <a href="mailto:hello@remind-project.com" class="font-semibold text-custom-orange">hello@remind-project.com</a></p>
    </div>
</section>
@include('layout.footer')
