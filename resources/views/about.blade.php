<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ __('nav.about') }} - RE-MIND</title>
    
    <!-- Local Output CSS (Compiled by Tailwind CLI v4) -->
    @vite(["resources/css/app.css", "resources/js/app.js"])
    <x-analytics />
    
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
    <section class="relative w-full h-[800px] bg-black">
        <img src="{{ asset('images/consortiumCover.jpg') }}" alt="" class="absolute inset-0 w-full h-full object-cover opacity-50">
        <div class="relative z-10 max-w-7xl mx-auto px-6 h-full flex flex-col justify-center">
            <div class="flex items-center space-x-4 mb-4">
                <div class="w-8 h-px bg-orange-400"></div>
                <p class="text-orange-400 text-xs font-bold tracking-[0.2em] uppercase">{{ __('about.eyebrow') }}</p>
            </div>
            <h1 class="text-white text-3xl sm:text-5xl md:text-6xl lg:text-7xl break-words font-serif-custom uppercase tracking-wide">{{ __('about.title') }}</h1>
        </div>
    </section>

    <!-- ================= PROJECT FACTSHEET ================= -->
    <section class="bg-[#Fdfcfaf0] w-full py-16 border-b border-gray-200">
        <div class="max-w-7xl mx-auto px-6">
            <div class="flex items-center space-x-4 mb-2">
                <div class="w-8 h-px bg-orange-400"></div>
                <p class="text-orange-400 text-xs font-bold tracking-[0.2em] uppercase">{{ __('about.factsheet_eyebrow') }}</p>
            </div>
            <h2 class="text-4xl font-serif-custom uppercase mb-12">{{ __('about.factsheet_title') }}</h2>
            
            <div class="grid grid-cols-1 md:grid-cols-2 gap-y-6 gap-x-12 text-sm text-gray-700">
                <ul class="space-y-4">
                    <li class="flex items-start">
                        <i class="fa-regular fa-circle-check text-orange-400 mt-1 mr-3"></i>
                        <span><strong>{{ __('about.facts.programme.label') }}</strong> {{ __('about.facts.programme.value') }}</span>
                    </li>
                    <li class="flex items-start">
                        <i class="fa-regular fa-file-lines text-orange-400 mt-1 mr-3"></i>
                        <span><strong>{{ __('about.facts.call.label') }}</strong> {{ __('about.facts.call.value') }}</span>
                    </li>
                    <li class="flex items-start">
                        <i class="fa-solid fa-list-ol text-orange-400 mt-1 mr-3"></i>
                        <span><strong>{{ __('about.facts.project_number.label') }}</strong> {{ __('about.facts.project_number.value') }}</span>
                    </li>
                    <li class="flex items-start">
                        <i class="fa-regular fa-clock text-orange-400 mt-1 mr-3"></i>
                        <span><strong>{{ __('about.facts.duration.label') }}</strong> {{ __('about.facts.duration.value') }}</span>
                    </li>
                </ul>
                <ul class="space-y-4">
                    <li class="flex items-start">
                        <i class="fa-solid fa-euro-sign text-orange-400 mt-1 mr-3"></i>
                        <span><strong>{{ __('about.facts.funding.label') }}</strong> {{ __('about.facts.funding.value') }}</span>
                    </li>
                    <li class="flex items-start">
                        <i class="fa-solid fa-users text-orange-400 mt-1 mr-3"></i>
                        <span><strong>{{ __('about.facts.consortium.label') }}</strong> {{ __('about.facts.consortium.value') }}</span>
                    </li>
                    <li class="flex items-start">
                        <i class="fa-solid fa-building text-orange-400 mt-1 mr-3"></i>
                        <span><strong>{{ __('about.facts.coordinator.label') }}</strong> {{ __('about.facts.coordinator.value') }}</span>
                    </li>
                </ul>
            </div>
        </div>
    </section>

    <!-- ================= WHAT IS RE-MIND? ================= -->
    <section class="w-full pt-20 bg-white">
        <div class="max-w-7xl mx-auto px-6 mb-16">
            <h2 class="text-4xl font-serif-custom uppercase mb-8">{{ __('about.what_title') }}</h2>
            <div class="space-y-6 text-sm text-gray-600 leading-relaxed max-w-5xl">
                @foreach (__('about.what_paragraphs') as $i => $paragraph)
                    @if (is_array(__('about.what_headings')) && isset(__('about.what_headings')[$i]))
                        <h3 class="pt-4 text-xl font-medium text-gray-900 font-serif-custom">{{ __('about.what_headings')[$i] }}</h3>
                    @endif
                    <p>{{ $paragraph }}</p>
                @endforeach
            </div>
        </div>

        <!-- ================= FULL-WIDTH STAGGERED IMAGE GRID ================= -->
        <div class="w-full flex flex-col pb-16 overflow-hidden">
            <!-- Top Row: Hugs exactly left edge, spans 75% of screen width -->
            <div class="w-[75%] self-start flex">
                <div class="w-1/3 border-[3px] border-orange-400">
                    <img src="{{ asset('images/homeSideImage.png') }}" alt="" class="w-full aspect-video object-cover block bg-white">
                </div>
                <div class="w-1/3 border-[3px] border-orange-400 border-l-0">
                    <img src="{{ asset('images/eventCover.png') }}" alt="" class="w-full aspect-video object-cover block bg-white">
                </div>
                <div class="w-1/3 border-[3px] border-orange-400 border-l-0">
                    <img src="{{ asset('images/homeCover.png') }}" alt="" class="w-full aspect-video object-cover block bg-white">
                </div>
            </div>
            
            <!-- Bottom Row: Hugs right edge, spans 75% of screen width, space added on top -->
            <div class="w-[75%] self-end flex mt-6">
                <div class="w-1/3 border-[3px] border-orange-400">
                    <img src="{{ asset('images/consortiumCover.jpg') }}" alt="" class="w-full aspect-video object-cover block bg-white">
                </div>
                <div class="w-1/3 border-[3px] border-orange-400 border-l-0">
                    <img src="{{ asset('images/allCover.png') }}" alt="" class="w-full aspect-video object-cover block bg-white">
                </div>
                <div class="w-1/3 border-[3px] border-orange-400 border-l-0">
                    <img src="{{ asset('images/resultsCover.png') }}" alt="" class="w-full aspect-video object-cover block bg-white">
                </div>
            </div>
        </div>
        <!-- ================= END FULL-WIDTH STAGGERED IMAGE GRID ================= -->
    </section>

    <!-- ================= OUR OBJECTIVES ================= -->
    <section id="our-objectives" class="scroll-mt-24 w-full py-20 bg-white border-t border-gray-100">
        <div class="max-w-7xl mx-auto px-6">
            <h2 class="text-4xl font-serif-custom uppercase text-center mb-16">{{ __('about.objectives_title') }}</h2>
            
            <div class="grid grid-cols-1 md:grid-cols-2 md:grid-flow-col md:grid-rows-3 gap-x-12 gap-y-10 max-w-5xl mx-auto">
                @foreach (range(1, 6) as $n)
                    <div class="flex items-start">
                        <span class="shrink-0 w-10 text-[#885f9a] text-6xl font-serif-custom mr-6 leading-none">{{ $n }}</span>
                        <p class="min-w-0 flex-1 text-sm text-gray-600 mt-2">{{ __('objectives.items.so'.$n) }}</p>
                    </div>
                @endforeach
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
                <a href="{{ route('privacy') }}" class="hover:text-white">{{ __('nav.privacy_policy') }}</a>
                <a href="{{ route('cookies-policy') }}" class="hover:text-white">{{ __('nav.cookies_policy') }}</a>
                <a href="{{ route('accessibility-statement') }}" class="hover:text-white">{{ __('nav.accessibility_statement') }}</a>
                <a href="https://culture.ec.europa.eu/creative-europe/projects/search/details/101255799" target="_blank" rel="noopener" class="hover:text-white">{{ __('nav.project_on_creative_europe') }}</a>
            </div>
        </div>
        <div class="flex flex-col md:items-end justify-between">
            <div class="flex items-center">
                <img src="{{ asset('images/Primary Logo_White Typography_SVG.svg') }}" alt="{{ config('app.name', 'REMIND') }}" class="h-12 w-auto object-contain">
            </div>
            <div class="text-[10px] text-gray-400 text-right mt-12 md:mt-0">
                <p>{{ __('nav.project_number_label') }} <a href="https://culture.ec.europa.eu/creative-europe/projects/search/details/101255799" target="_blank" rel="noopener" class="font-bold text-white hover:text-custom-orange">101255799</a></p>
                <p class="mt-1">{{ __('nav.call_number_label') }} <span class="font-bold text-white">CREA-CULT-2025-COOP-2</span></p>
            </div>
        </div>
    </div>
</footer>

<x-consent-banner />
</body>
</html>