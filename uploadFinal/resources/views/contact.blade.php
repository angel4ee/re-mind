<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ __('nav.contact') }} - RE-MIND</title>
    
    <!-- Local Output CSS (Compiled by Tailwind CLI v4) -->
    @vite(["resources/css/app.css", "resources/js/app.js"])
    
    <!-- Google Font: Kalnia -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Kalnia:wght@100..700&display=swap" rel="stylesheet">
    
    <!-- Font Awesome Icons -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">

    <style>
        .font-serif-custom { 
            font-family: var(--font-heading, 'Kalnia'), serif; 
        }
    </style>
</head>
<body class="font-sans text-gray-800 antialiased bg-white">

<!-- ================= NAV BAR (HEADER) ================= -->
@include('layout.nav')
<!-- ================= END NAV BAR ================= -->

<main>
    <!-- ================= HERO SECTION ================= -->
    <section class="relative w-full h-[550px] md:h-[650px] bg-black overflow-hidden flex items-center">
        <img src="{{ asset('images/contactCover.png') }}" alt="" class="absolute inset-0 w-full h-full object-cover opacity-60">
        <div class="relative z-10 max-w-7xl mx-auto px-6 w-full">
            <div class="flex items-center space-x-4 mb-4">
                <div class="w-8 h-px bg-orange-400"></div>
                <p class="text-orange-400 text-xs font-bold tracking-[0.2em] uppercase">{{ __('contact.hero_eyebrow') }}</p>
            </div>
            <h1 class="text-white text-3xl sm:text-5xl md:text-6xl lg:text-7xl break-words font-serif-custom font-medium uppercase tracking-wide">{{ __('contact.hero_title') }}</h1>
        </div>
    </section>

    <!-- ================= PROJECT COORDINATION & COMMUNICATION ================= -->
    <section class="bg-[#f8f7f5] w-full py-16 border-b border-gray-200">
        <div class="max-w-7xl mx-auto px-6 grid grid-cols-1 md:grid-cols-2 gap-12 text-sm text-gray-700">
            @foreach (['coordination', 'communication'] as $role)
                @php $c = config('contact.'.$role); @endphp
                <div>
                    <h2 class="text-2xl font-serif-custom uppercase mb-6 tracking-wide text-gray-900">{{ __('contact.'.$role.'_title') }}</h2>
                    <ul class="space-y-2">
                        <li class="flex items-center gap-3">
                            <i class="fa-regular fa-user text-orange-400 w-5" aria-hidden="true"></i>
                            <span>{{ $c['name'] }}</span>
                        </li>
                        <li class="flex items-center gap-3">
                            <i class="fa-regular fa-building text-orange-400 w-5" aria-hidden="true"></i>
                            <span>{{ $c['organisation'] }}</span>
                        </li>
                        <li>
                            <x-icon-link :href="'mailto:'.$c['email']" icon="fa-solid fa-envelope" :label="__('consortium.aria_email', ['name' => $c['name']])" :text="$c['email']" />
                        </li>
                        <li>
                            <x-icon-link :href="$c['website']" icon="fa-solid fa-globe" :label="__('consortium.aria_website', ['name' => $c['organisation']])" :text="preg_replace('#^https?://#', '', $c['website'])" :external="true" />
                        </li>
                        <li class="flex items-start gap-3">
                            <i class="fa-solid fa-location-dot text-orange-400 w-5 mt-1" aria-hidden="true"></i>
                            <span>{{ $c['address'] }}</span>
                        </li>
                    </ul>
                </div>
            @endforeach
        </div>
    </section>

    <!-- ================= CONTACT FORM SECTION ================= -->
    <section class="w-full py-20 bg-white">
        <div class="max-w-7xl mx-auto px-6 grid grid-cols-1 md:grid-cols-2 gap-16 items-start">
            <!-- Form -->
            <form action="#" method="POST" class="space-y-6">
                <div>
                    <label class="block text-xs font-bold uppercase mb-2 text-gray-700">{{ __('contact.form_name_label') }} <span class="text-red-500">*</span></label>
                    <input type="text" required class="w-full border border-gray-400 px-4 py-2.5 focus:outline-none focus:border-orange-400 text-sm">
                </div>
                <div>
                    <label class="block text-xs font-bold uppercase mb-2 text-gray-700">{{ __('contact.form_email_label') }} <span class="text-red-500">*</span></label>
                    <input type="email" required class="w-full border border-gray-400 px-4 py-2.5 focus:outline-none focus:border-orange-400 text-sm">
                </div>
                <div>
                    <label class="block text-xs font-bold uppercase mb-2 text-gray-700">{{ __('contact.form_message_label') }}</label>
                    <textarea rows="5" class="w-full border border-gray-400 px-4 py-2.5 focus:outline-none focus:border-orange-400 text-sm resize-none"></textarea>
                </div>
                <div class="flex items-start gap-3 pt-2">
                    <input type="checkbox" id="consent" required class="mt-1">
                    <label for="consent" class="text-base text-gray-600">
                        {{ __('contact.form_agreement_label') }} <span class="text-red-500">*</span><br>
                        {!! __('contact.form_agreement_text', ['link' => '<a href="'.route('privacy').'" class="underline hover:text-orange-400">'.__('nav.privacy_policy').'</a>']) !!}
                    </label>
                </div>
                <button type="submit" class="bg-orange-400 text-white font-bold text-[13px] uppercase px-8 py-3.5 hover:bg-orange-300 transition-colors flex items-center gap-2">
                    {{ __('contact.submit_button') }} <i class="fa-solid fa-arrow-right text-[13px]"></i>
                </button>
            </form>

            <!-- Text Content -->
            <div>
                <h2 class="text-4xl font-serif-custom uppercase leading-tight mb-6">{{ __('contact.subtitle') }}</h2>
                <p class="text-sm text-gray-600 leading-relaxed">
                    {{ __('contact.paragraph') }}
                </p>
            </div>
        </div>
    </section>
</main>

<!-- ================= FOOTER ================= -->
<footer class="bg-black text-white w-full pt-16 pb-8">
    <div class="max-w-7xl mx-auto px-6 grid grid-cols-1 md:grid-cols-2 gap-12">
        <div class="space-y-6">
            <div class="flex items-center space-x-4">
                <img src="{{ asset('images/65caff4b335e53e575100f4b432ac70bf1c086b8.png') }}" alt="{{ __('nav.co_funded_by') }}" class="w-16 h-auto">
                <span class="text-xs text-blue-400">{{ __('nav.co_funded_by') }}</span>
            </div>
            <p class="text-[10px] text-gray-400 max-w-md leading-relaxed">
                {{ __('nav.funded_by') }}
            </p>
            <div class="flex flex-wrap gap-4 text-[10px] text-gray-400 pt-4">
                <a href="{{ route('privacy') }}" class="font-bold transition-colors hover:text-custom-orange">{{ __('nav.privacy_policy') }}</a>
                <a href="{{ route('cookies-policy') }}" class="font-bold transition-colors hover:text-custom-orange">{{ __('nav.cookies_policy') }}</a>
                <a href="{{ route('accessibility-statement') }}" class="font-bold transition-colors hover:text-custom-orange">{{ __('nav.accessibility_statement') }}</a>
                <a href="https://eacea.ec.europa.eu" target="_blank" rel="noopener" class="font-bold transition-colors hover:text-custom-orange">EACEA</a>
            </div>
        </div>
        <div class="flex flex-col md:items-end justify-between">
            <div class="flex items-center">
                <img src="{{ asset('images/Primary Logo_White Typography_SVG.svg') }}" alt="{{ config('app.name', 'REMIND') }}" class="h-12 w-auto object-contain">
            </div>
            <div class="text-[10px] text-gray-400 text-right mt-12 md:mt-0">
                <p>{{ __('nav.project_number_label') }} <span class="font-bold text-white">101255799</span></p>
                <p class="mt-2">{{ __('nav.call_number_label') }} <span class="font-bold text-white">CREA-CULT-2025-COOP-2</span></p>
            </div>
        </div>
    </div>
</footer>

</body>
</html>