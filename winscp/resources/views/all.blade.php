@include('layout.header')
<section class="bg-cover bg-center bg-no-repeat" style="background-image: url('{{ asset('images/allCover.png') }}')">
    <div class="mx-auto max-w-7xl px-6 py-16 sm:py-24 md:py-32">
        <h1 class="text-4xl sm:text-5xl md:text-6xl font-medium text-white">{{ __('posts.all_title') }}</h1>
    </div>
</section>
<section class="mx-auto max-w-7xl px-6 py-16 sm:py-24 md:py-32">
    @php($fillers = $posts->currentPage() === 1 ? collect(config('filler')) : collect())
    @if ($posts->isEmpty() && $fillers->isEmpty())
        <p class="text-lg text-gray-600">{{ __('posts.no_news_events') }}</p>
    @else
        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-6 md:gap-8">
            @foreach ($fillers as $slug => $item)
                <x-post-placeholder :slug="$slug" :item="$item" />
            @endforeach
            @foreach ($posts as $post)
                <x-post-card :post="$post" />
            @endforeach
        </div>
        <div class="mt-12">
            {{ $posts->links() }}
        </div>
    @endif

    <div class="mt-16 md:mt-24 grid grid-cols-1 md:grid-cols-2 gap-6 md:gap-8">
        <a href="{{ route('newsletter.index') }}" class="border border-black p-6 hover:bg-custom-gray-light transition-colors">
            <h2 class="text-xl font-medium">{{ __('nav.newsletter') }}</h2>
            <p class="mt-2 text-sm text-gray-600">{{ __('newsletter.teaser') }}</p>
            <p class="mt-4 text-sm font-semibold text-custom-orange">{{ __('posts.read_more') }} &rarr;</p>
        </a>
        <a href="{{ route('media-kit') }}" class="border border-black p-6 hover:bg-custom-gray-light transition-colors">
            <h2 class="text-xl font-medium">{{ __('nav.media_kit') }}</h2>
            <p class="mt-2 text-sm text-gray-600">{{ __('media-kit.teaser') }}</p>
            <p class="mt-4 text-sm font-semibold text-custom-orange">{{ __('posts.read_more') }} &rarr;</p>
        </a>
    </div>
</section>
@include('layout.footer')