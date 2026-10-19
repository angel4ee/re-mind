@include('layout.header')
<section class="mx-auto max-w-5xl px-6 py-16 sm:py-24 md:py-32">
    <a href="{{ route('consortium.index') }}" aria-label="{{ __('consortium.back_to_consortium') }}" class="mb-10 inline-flex h-10 w-10 items-center justify-center rounded-none bg-custom-orange text-xl font-semibold text-black transition-colors hover:bg-orange-300">&lsaquo;</a>

    <div class="flex h-40 sm:h-52 items-center justify-center mb-8">
        <img src="{{ asset($partner['logo']) }}" alt="{{ __('consortium.partners.'.$slug.'.name') }}" class="max-h-full max-w-full object-contain">
    </div>

    <h1 class="text-2xl sm:text-3xl md:text-4xl font-medium mb-8">{{ __('consortium.partners.'.$slug.'.name') }}</h1>

    <div class="space-y-6 max-w-3xl mb-12">
        @foreach (__('consortium.partners.'.$slug.'.bio') as $paragraph)
            <p>{{ $paragraph }}</p>
        @endforeach
    </div>

    @if ($members->isNotEmpty())
        <div class="flex flex-wrap justify-center gap-4 mb-8">
            @foreach ($members as $member)
                <div class="flex flex-col items-center gap-1 w-27.5">
                    @if ($member->photo_url)
                        <img src="{{ $member->photo_url }}" alt="{{ $member->name }}" loading="lazy" class="w-27.5 h-auto rounded-lg object-cover">
                    @endif
                    <p class="text-center text-xs text-gray-600">{{ $member->name }}</p>
                </div>
            @endforeach
        </div>
    @endif

    @if (! empty($partner['links']))
        @php
            $partnerName = __('consortium.partners.'.$slug.'.name');
            $icons = ['website' => 'fa-solid fa-globe', 'linkedin' => 'fa-brands fa-linkedin-in', 'facebook' => 'fa-brands fa-facebook-f', 'instagram' => 'fa-brands fa-instagram', 'tiktok' => 'fa-brands fa-tiktok', 'youtube' => 'fa-brands fa-youtube', 'email' => 'fa-solid fa-envelope', 'phone' => 'fa-solid fa-phone', 'elearning' => 'fa-solid fa-graduation-cap'];
        @endphp
        <div class="border-t-2 border-black pt-6 max-w-3xl">
            <p class="font-bold mb-3">{{ __('consortium.contact_label') }}</p>
            <ul class="flex flex-wrap gap-x-4 gap-y-3">
                @foreach ($partner['links'] as $type => $value)
                    @php
                        $href = match ($type) {
                            'email' => 'mailto:'.$value,
                            'phone' => 'tel:'.str_replace(' ', '', $value),
                            default => str_starts_with($value, 'http') ? $value : 'https://'.$value,
                        };
                        $networkName = \Illuminate\Support\Facades\Lang::has('consortium.link_labels.'.$type) ? __('consortium.link_labels.'.$type) : ucfirst($type);
                        $label = match ($type) {
                            'email' => __('consortium.aria_email', ['name' => $partnerName]),
                            'phone' => __('consortium.aria_phone', ['name' => $partnerName]),
                            'website' => __('consortium.aria_website', ['name' => $partnerName]),
                            default => __('consortium.aria_network', ['network' => $networkName, 'name' => $partnerName]),
                        };
                    @endphp
                    <li>
                        <x-icon-link :href="$href" :icon="$icons[$type] ?? 'fa-solid fa-link'" :label="$label" :external="! in_array($type, ['email', 'phone'], true)" />
                    </li>
                @endforeach
            </ul>
        </div>
    @endif
</section>
@include('layout.footer')
