{{-- DRAFT – pending MEI approval. Cookie table lists what the site actually sets; do not treat as final text. --}}
@include('layout.header')
<section class="mx-auto max-w-3xl px-6 py-16 sm:py-24 md:py-32">
    <h1 class="text-3xl sm:text-4xl md:text-5xl font-medium uppercase mb-3">{{ __('cookies.title') }}</h1>
    <p class="text-sm text-custom-gray mb-10">{{ __('cookies.last_updated') }}</p>
    @if (__('cookies.intro') !== 'cookies.intro' && __('cookies.intro') !== '')
        <p class="mb-12">{{ __('cookies.intro') }}</p>
    @endif

    <div class="space-y-10">
        @foreach (array_keys(__('cookies.sections')) as $key)
            <div>
                <h2 class="font-[family-name:var(--font-heading)] text-xl sm:text-2xl font-medium text-custom-orange mb-3">{{ __('cookies.sections.'.$key.'.title') }}</h2>
                @foreach (__('cookies.sections.'.$key.'.blocks') as $block)
                    @if (is_array($block) && isset($block['heading']))
                        <h3 class="font-[family-name:var(--font-heading)] text-lg font-medium mt-6 mb-2">{{ $block['heading'] }}</h3>
                    @elseif (is_array($block))
                        <ul class="list-disc pl-6 space-y-1 mb-4">
                            @foreach ($block as $point)
                                <li>{{ $point }}</li>
                            @endforeach
                        </ul>
                    @else
                        <p class="mb-4">{{ $block }}</p>
                    @endif
                @endforeach
                @if ($key === 'types')
                    <x-cookie-table />
                @endif
            </div>
        @endforeach
    </div>
</section>
@include('layout.footer')
