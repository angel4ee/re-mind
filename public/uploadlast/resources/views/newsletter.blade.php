@include('layout.header')
<section class="bg-cover bg-center bg-no-repeat" style="background-image: url('{{ asset('images/allCover.png') }}')">
    <div class="mx-auto max-w-7xl px-6 py-16 sm:py-24 md:py-32">
        <p class="flex items-center justify-start gap-2 text-sm uppercase text-custom-orange"><img src="{{ asset('images/lineOrange.png') }}" class="w-4 h-px shrink-0" alt="">{{ __('nav.news_media') }}</p>
        <h1 class="text-4xl sm:text-5xl md:text-6xl font-medium text-white">{{ __('newsletter.title') }}</h1>
    </div>
</section>
<section class="mx-auto max-w-7xl px-6 py-16 sm:py-24">
    @if (session('newsletter_status') === 'unsubscribed')
        <p role="status" class="mb-8 border-l-4 border-custom-orange bg-custom-gray-light px-4 py-3 text-sm font-semibold">{{ __('newsletter.unsubscribed') }}</p>
    @endif
    @if ($issue)
        <h2 class="text-3xl sm:text-4xl md:text-5xl font-medium max-w-xl">{{ $issue->title }}</h2>
        @if (filled($issue->highlights))
            <div class="mt-10 grid grid-cols-1 md:grid-cols-3 gap-4">
                @foreach ($issue->highlights as $highlight)
                    <div class="bg-custom-purple text-white p-5">
                        <h3 class="font-bold text-sm">{{ $highlight['title'] ?? '' }}</h3>
                        <p class="mt-2 text-sm">{{ $highlight['text'] ?? '' }}</p>
                    </div>
                @endforeach
            </div>
        @endif
        @foreach ($issue->sections ?? [] as $section)
            @php $image = \App\Models\NewsletterIssue::imageUrl($section['image'] ?? null); @endphp
            <div class="mt-12 grid grid-cols-1 md:grid-cols-2 gap-8 md:gap-12 items-start">
                @if ($image)
                    <img src="{{ $image }}" alt="" loading="lazy" class="w-full {{ $loop->even ? 'md:order-2' : '' }}">
                @endif
                <div class="{{ $loop->even ? 'md:text-right md:order-1' : '' }}">
                    <h3 class="font-bold">{{ $section['title'] ?? '' }}</h3>
                    <p class="mt-2 text-sm text-gray-600 whitespace-pre-line">{{ $section['body'] ?? '' }}</p>
                </div>
            </div>
        @endforeach
    @else
        <h2 class="text-2xl sm:text-3xl font-medium mb-6">{{ __('newsletter.issues_title') }}</h2>
        <div class="border border-black p-6 max-w-2xl">
            <p class="text-xs font-bold uppercase tracking-wide text-custom-orange">{{ __('newsletter.issue_1_status') }}</p>
            <h3 class="mt-2 text-xl font-medium">{{ __('newsletter.issue_1_title') }}</h3>
            <p class="mt-2 text-sm text-gray-600">{{ __('newsletter.issue_1_text') }}</p>
        </div>
        <p class="mt-6 text-sm text-gray-600">{{ __('newsletter.archive_note') }}</p>
    @endif
</section>
<section class="bg-custom-gray-light">
    <div id="newsletter" class="py-16 md:py-24 mx-auto flex flex-col lg:flex-row lg:items-center max-w-7xl px-6">
        <div>
            <p class="flex items-center justify-start gap-2 text-sm uppercase text-custom-orange"><img src="{{ asset('images/lineOrange.png') }}" class="w-4 h-px shrink-0" alt="">{{ __('home.newsletter_eyebrow') }}</p>
            <h2 class="text-3xl sm:text-4xl md:text-6xl lg:max-w-xxl font-medium text-black">{{ __('home.newsletter_title') }}</h2>
        </div>
        <div class="w-full lg:w-auto lg:ml-auto mt-8 lg:mt-0"><x-newsletter-form /></div>
    </div>
</section>
@include('layout.footer')
