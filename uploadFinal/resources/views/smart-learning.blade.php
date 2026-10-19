@include('layout.header')
<section class="relative bg-cover bg-center bg-no-repeat" style="background-image: url('{{ asset('images/SmartBg.png') }}')">
    <div class="absolute inset-0 bg-black/50"></div>
    <div class="relative mx-auto flex max-w-7xl px-6 py-16 sm:py-24 md:py-32 lg:py-40">
        <div class="max-w-2xl space-y-6 text-white">
            <h1 class="text-4xl sm:text-5xl md:text-6xl font-medium text-white">{{ __('smart-learning.title') }}</h1>
        </div>
    </div>
</section>

<section class="mx-auto max-w-7xl px-6 py-16 sm:py-24 md:py-32">
    <h2 class="text-xl sm:text-2xl font-semibold uppercase mb-4">{{ __('smart-learning.welcome') }}</h2>
    <p class="mb-8 inline-block border-l-4 border-custom-orange bg-custom-gray-light px-4 py-3 text-sm font-semibold">{{ __('smart-learning.status') }}</p>
    <div class="space-y-6 text-gray-600">
        @foreach (__('smart-learning.paragraphs') as $paragraph)
            <p>{{ $paragraph }}</p>
        @endforeach
    </div>
    @if (config('sle.platform_url'))
        <a href="{{ config('sle.platform_url') }}" target="_blank" rel="noopener noreferrer" class="mt-10 inline-flex items-center gap-2 bg-custom-orange px-5 py-3 text-[13px] font-semibold text-black hover:bg-orange-300 transition-colors">{{ __('smart-learning.access_button') }}<span aria-hidden="true">&rarr;</span></a>
    @endif
</section>
@include('layout.footer')
