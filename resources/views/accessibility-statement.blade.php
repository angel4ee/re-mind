@include('layout.header')
<section class="mx-auto max-w-3xl px-6 py-16 sm:py-24 md:py-32">
    <h1 class="text-3xl sm:text-4xl md:text-5xl font-medium uppercase mb-3">{{ __('accessibility.title') }}</h1>
    <p class="text-sm text-custom-gray mb-10">{{ __('accessibility.last_updated') }}</p>
    @if (__('accessibility.intro') !== 'accessibility.intro' && __('accessibility.intro') !== '')
        <p class="mb-12">{{ __('accessibility.intro') }}</p>
    @endif

    <div class="space-y-10">
        @foreach (array_keys(__('accessibility.sections')) as $key)
            <div>
                <h2 class="font-[family-name:var(--font-heading)] text-xl sm:text-2xl font-medium text-custom-orange mb-3">{{ __('accessibility.sections.'.$key.'.title') }}</h2>
                @foreach (__('accessibility.sections.'.$key.'.blocks') as $block)
                    @if (is_array($block))
                        <ul class="list-disc pl-6 space-y-1 mb-4">
                            @foreach ($block as $point)
                                <li>{{ $point }}</li>
                            @endforeach
                        </ul>
                    @else
                        <p class="mb-4">{{ $block }}</p>
                    @endif
                @endforeach
            </div>
        @endforeach
    </div>
</section>
@include('layout.footer')
