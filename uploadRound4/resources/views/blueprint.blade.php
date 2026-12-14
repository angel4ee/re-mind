@include('layout.header')
@php
    $headings = __('blueprint.headings');
    // Text may mark *italics*; everything else stays escaped.
    $fmt = fn (string $t) => new \Illuminate\Support\HtmlString(preg_replace('/\*(.+?)\*/', '<em>$1</em>', e($t)));
    $hasSummary = \Illuminate\Support\Facades\Lang::hasForLocale('blueprint.summary');
    // A language-specific PDF (documents/mindful-museum-blueprint-<locale>.pdf) wins over the default file.
    $localePdf = 'documents/mindful-museum-blueprint-'.app()->getLocale().'.pdf';
    $downloadUrl = file_exists(public_path($localePdf)) ? '/'.$localePdf : config('blueprint.download_url');
    $graphicsDir = 'images/blueprint/'.app()->getLocale();
    $graphics = collect(glob(public_path($graphicsDir.'/figure-*.{png,jpg,jpeg,webp}'), GLOB_BRACE) ?: [])->sort()->values();
@endphp
<section class="mx-auto max-w-4xl px-6 py-16 sm:py-24 md:py-32">
    <h1 class="text-2xl sm:text-3xl md:text-4xl font-medium mb-4">{{ __('blueprint.title') }}</h1>
    <p class="mb-10 text-sm font-semibold uppercase tracking-wide text-custom-orange">{{ __('blueprint.status') }}</p>

    @if ($downloadUrl)
        <a href="{{ $downloadUrl }}" target="_blank" rel="noopener" download class="mb-12 inline-flex items-center gap-2 bg-custom-orange px-5 py-3 text-[13px] font-semibold text-black hover:bg-orange-300 transition-colors">{{ __('blueprint.download') }}</a>
    @endif

    <div class="space-y-6 text-gray-600">
    @if ($hasSummary)
        <h2 class="text-xl sm:text-2xl font-medium text-gray-900">{{ $headings['summary'] }}</h2>
        @foreach (__('blueprint.summary') as $block)
            @if (is_array($block))
                <ul class="list-disc pl-6 space-y-2">
                    @foreach ($block as $item)
                        <li>{{ $item }}</li>
                    @endforeach
                </ul>
            @else
                <p>{{ $block }}</p>
            @endif
        @endforeach
    @else
        <h2 class="text-xl sm:text-2xl font-medium text-gray-900">{{ $headings['overview'] }}</h2>
        @foreach (__('blueprint.intro') as $paragraph)
            <p>{{ $fmt($paragraph) }}</p>
        @endforeach

        <h2 class="pt-4 text-xl sm:text-2xl font-medium text-gray-900">{{ $headings['dimensions'] }}</h2>
        <p>{{ $fmt(__('blueprint.dimensions_intro')) }}</p>
        <ul class="list-disc pl-6 space-y-2">
            @foreach (__('blueprint.dimensions') as $item)
                <li>{{ $fmt($item) }}</li>
            @endforeach
        </ul>
        <p>{{ $fmt(__('blueprint.principles')) }}</p>

        <h2 class="pt-4 text-xl sm:text-2xl font-medium text-gray-900">{{ $headings['modules'] }}</h2>
        <p>{{ $fmt(__('blueprint.modules_intro')) }}</p>
        <ol class="list-decimal pl-6 space-y-2">
            @foreach (__('blueprint.modules') as $item)
                <li>{{ $fmt($item) }}</li>
            @endforeach
        </ol>

        <h2 class="pt-4 text-xl sm:text-2xl font-medium text-gray-900">{{ $headings['audience'] }}</h2>
        @foreach (__('blueprint.closing') as $paragraph)
            <p>{{ $fmt($paragraph) }}</p>
        @endforeach
        @endif
    </div>

    @if ($graphics->isNotEmpty())
        <h2 class="mt-14 mb-6 text-xl sm:text-2xl font-medium">{{ $headings['graphics'] }}</h2>
        <div class="grid grid-cols-1 sm:grid-cols-2 gap-6">
            @foreach ($graphics as $graphic)
                @php
                    $url = asset($graphicsDir.'/'.rawurlencode(basename($graphic)));
                    preg_match('/^figure-(\d+)$/', pathinfo($graphic, PATHINFO_FILENAME), $m);
                    $titles = __('blueprint.figure_titles'); $caption = $m ? ((is_array($titles) ? ($titles[(int) $m[1]] ?? null) : null) ?? __('blueprint.figure').' '.$m[1]) : pathinfo($graphic, PATHINFO_FILENAME);
                @endphp
                <figure class="border border-gray-200 p-3">
                    <a href="{{ $url }}" target="_blank" rel="noopener"><img src="{{ $url }}" alt="{{ __('blueprint.title') }} – {{ $caption }}" loading="lazy" class="w-full h-auto"></a>
                    <figcaption class="mt-2 flex items-center justify-between gap-3 text-xs text-gray-600">
                        <span>{{ $caption }}</span>
                        <a href="{{ $url }}" download class="font-semibold text-custom-orange">{{ __('blueprint.download_image') }}</a>
                    </figcaption>
                </figure>
            @endforeach
        </div>
    @endif
</section>
@include('layout.footer')
