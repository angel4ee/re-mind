<header class="bg-white w-full shadow-sm sticky top-0 z-50">
    <div class="max-w-7xl mx-auto px-4 xl:px-6 py-4 flex justify-between items-center gap-3 xl:gap-6">
        <a href="{{ route('home') }}" class="flex items-center">
            <img src="{{ asset('images/Primary Logo_Black Typography_SVG.svg') }}" alt="{{ config('app.name', 'REMIND') }}" class="h-10 xl:h-12 w-auto">
        </a>

        <nav class="hidden lg:flex min-w-0 space-x-3 xl:space-x-4 whitespace-nowrap text-[9.5px] xl:text-[10.5px] font-bold text-gray-500 uppercase tracking-normal xl:tracking-wider items-center">
            <a href="{{ route('home') }}" class="hover:text-orange-400 transition {{ request()->routeIs('home') ? 'text-orange-400' : '' }}">{{ __('nav.home') }}</a>
            <a href="{{ route('about') }}" class="hover:text-orange-400 transition {{ request()->routeIs('about') ? 'text-orange-400' : '' }}">{{ __('nav.about') }}</a>
            <a href="{{ route('consortium.index') }}" class="hover:text-orange-400 transition {{ request()->routeIs('consortium.*') ? 'text-orange-400' : '' }}">{{ __('nav.our_team') }}</a>
            <a href="{{ route('smart-learning') }}" class="hover:text-orange-400 transition {{ request()->routeIs('smart-learning') ? 'text-orange-400' : '' }}">{{ __('nav.smart_learning') }}</a>
            <a href="{{ route('results') }}" class="hover:text-orange-400 transition {{ request()->routeIs('results') ? 'text-orange-400' : '' }}">{{ __('nav.key_activities') }}</a>

            <div class="relative group py-2">
                <button class="flex items-center hover:text-orange-400 transition uppercase tracking-wider focus:outline-none group-hover:text-orange-400 {{ request()->routeIs('news.*', 'events.*', 'blog.*', 'media-kit', 'all') ? 'text-orange-400' : '' }}">
                    {{ __('nav.news_media') }}
                    <svg class="w-2.5 h-2.5 ml-1.5 transition-transform duration-200 group-hover:-rotate-180" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="3" d="M19 9l-7 7-7-7"></path></svg>
                </button>
                <div class="absolute left-0 mt-4 min-w-40 bg-orange-400 opacity-0 invisible group-hover:opacity-100 group-hover:visible transition-all duration-300 z-50 flex flex-col text-gray-900 divide-y divide-white/20 shadow-lg">
                    <a href="{{ route('news.index') }}" class="px-4 py-2.5 hover:bg-orange-300 transition text-[10px] uppercase font-bold tracking-wider">{{ __('nav.news') }}</a>
                    <a href="{{ route('events.index') }}" class="px-4 py-2.5 hover:bg-orange-300 transition text-[10px] uppercase font-bold tracking-wider">{{ __('nav.events') }}</a>
                    <a href="{{ route('blog.index') }}" class="px-4 py-2.5 hover:bg-orange-300 transition text-[10px] uppercase font-bold tracking-wider">{{ __('nav.blogs') }}</a>
                    <a href="{{ route('media-kit') }}" class="px-4 py-2.5 hover:bg-orange-300 transition text-[10px] uppercase font-bold tracking-wider">{{ __('nav.media_kit') }}</a>
                </div>
            </div>

            <a href="{{ route('contact') }}" class="hover:text-orange-400 transition {{ request()->routeIs('contact') ? 'text-orange-400' : '' }}">{{ __('nav.contact') }}</a>
        </nav>

        <div class="hidden lg:flex shrink-0 items-center space-x-3 xl:space-x-4 text-xs">
            <div class="flex items-center space-x-2 xl:space-x-4">
            @foreach (['facebook' => 'fa-facebook-f', 'instagram' => 'fa-instagram', 'linkedin' => 'fa-linkedin-in', 'tiktok' => 'fa-tiktok', 'youtube' => 'fa-youtube'] as $network => $icon)
                @if (config('social.'.$network))
                    <a href="{{ config('social.'.$network) }}" target="_blank" rel="noopener noreferrer" aria-label="{{ __('nav.'.$network) }}" class="text-[#885f9a] hover:text-orange-400 transition"><i class="fa-brands {{ $icon }}" aria-hidden="true"></i></a>
                @endif
            @endforeach
            <div class="hidden xl:block border-l border-gray-300 h-4 mx-2"></div>
            </div>

            <div class="relative" data-dropdown>
                <button type="button" class="font-bold flex items-center text-gray-500 hover:text-orange-400 transition" data-dropdown-trigger aria-haspopup="true" aria-expanded="false">
                    {{ strtoupper(app()->getLocale()) }} <span class="text-[8px] ml-1">▼</span>
                </button>
                <ul class="invisible absolute right-0 top-full z-50 mt-2 min-w-32 -translate-y-1 scale-95 rounded-xl border border-gray-100 bg-white p-1.5 opacity-0 shadow-lg shadow-gray-200/50 ring-1 ring-black/5 transition duration-150 ease-out data-open:visible data-open:translate-y-0 data-open:scale-100 data-open:opacity-100" data-dropdown-menu>
                    @foreach (config('app.available_locales') as $localeCode)
                        <li>
                            <a href="{{ \App\Support\Locale::url($localeCode) }}" class="block rounded-lg px-3 py-2 text-left text-sm font-normal normal-case transition-colors hover:bg-gray-50 hover:text-gray-900 {{ $localeCode === app()->getLocale() ? 'text-custom-orange' : 'text-gray-700' }}">{{ config('locales.'.$localeCode) }}</a>
                        </li>
                    @endforeach
                </ul>
            </div>
        </div>

        <button type="button" class="inline-flex items-center justify-center rounded-md p-2 text-gray-700 hover:bg-gray-50 hover:text-gray-900 lg:hidden" data-mobile-menu-trigger aria-label="{{ __('nav.toggle_menu') }}" aria-expanded="false" aria-controls="mobile-menu">
            <svg class="h-6 w-6" data-mobile-menu-icon-open viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" aria-hidden="true">
                <path stroke-linecap="round" stroke-linejoin="round" d="M3.75 6.75h16.5M3.75 12h16.5M3.75 17.25h16.5" />
            </svg>
            <svg class="hidden h-6 w-6" data-mobile-menu-icon-close viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" aria-hidden="true">
                <path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12" />
            </svg>
        </button>
    </div>

    <div id="mobile-menu" class="hidden lg:hidden" data-mobile-menu>
        <ul class="flex flex-col gap-1 border-t border-gray-100 px-6 py-4 font-sans text-[15px] font-normal">
            <li><a href="{{ route('home') }}" class="block rounded-md px-3 py-2 hover:bg-gray-50 {{ request()->routeIs('home') ? 'text-custom-orange' : '' }}">{{ __('nav.home') }}</a></li>
            <li><a href="{{ route('about') }}" class="block rounded-md px-3 py-2 hover:bg-gray-50 {{ request()->routeIs('about') ? 'text-custom-orange' : '' }}">{{ __('nav.about') }}</a></li>
            <li><a href="{{ route('consortium.index') }}" class="block rounded-md px-3 py-2 hover:bg-gray-50 {{ request()->routeIs('consortium.*') ? 'text-custom-orange' : '' }}">{{ __('nav.our_team') }}</a></li>
            <li><a href="{{ route('smart-learning') }}" class="block rounded-md px-3 py-2 hover:bg-gray-50 {{ request()->routeIs('smart-learning') ? 'text-custom-orange' : '' }}">{{ __('nav.smart_learning') }}</a></li>
            <li><a href="{{ route('results') }}" class="block rounded-md px-3 py-2 hover:bg-gray-50 {{ request()->routeIs('results') ? 'text-custom-orange' : '' }}">{{ __('nav.key_activities') }}</a></li>
            <li>
                <details class="group">
                    <summary class="flex cursor-pointer list-none items-center justify-between rounded-md px-3 py-2 hover:bg-gray-50 {{ request()->routeIs('news.*', 'events.*', 'blog.*', 'media-kit', 'all') ? 'text-custom-orange' : '' }}">
                        {{ __('nav.news_media') }}
                        <svg class="h-3 w-3 text-gray-400 transition-transform duration-150 group-open:rotate-180" viewBox="0 0 20 20" fill="currentColor" aria-hidden="true">
                            <path fill-rule="evenodd" d="M5.23 7.21a.75.75 0 011.06.02L10 11.17l3.71-3.94a.75.75 0 111.08 1.04l-4.25 4.5a.75.75 0 01-1.08 0l-4.25-4.5a.75.75 0 01.02-1.06z" clip-rule="evenodd" />
                        </svg>
                    </summary>
                    <ul class="ml-3 mt-1 flex flex-col gap-1 border-l border-gray-100 pl-3">
                        <li><a href="{{ route('news.index') }}" class="block rounded-md px-3 py-2 text-gray-700 hover:bg-gray-50">{{ __('nav.news') }}</a></li>
                        <li><a href="{{ route('events.index') }}" class="block rounded-md px-3 py-2 text-gray-700 hover:bg-gray-50">{{ __('nav.events') }}</a></li>
                        <li><a href="{{ route('blog.index') }}" class="block rounded-md px-3 py-2 text-gray-700 hover:bg-gray-50">{{ __('nav.blogs') }}</a></li>
                        <li><a href="{{ route('media-kit') }}" class="block rounded-md px-3 py-2 text-gray-700 hover:bg-gray-50">{{ __('nav.media_kit') }}</a></li>
                    </ul>
                </details>
            </li>
            <li><a href="{{ route('contact') }}" class="block rounded-md px-3 py-2 hover:bg-gray-50 {{ request()->routeIs('contact') ? 'text-custom-orange' : '' }}">{{ __('nav.contact') }}</a></li>
            <li class="mt-2 flex items-center gap-5 border-t border-gray-100 px-3 pt-4 pb-2">
                @foreach (['facebook' => 'fa-facebook-f', 'instagram' => 'fa-instagram', 'linkedin' => 'fa-linkedin-in', 'tiktok' => 'fa-tiktok', 'youtube' => 'fa-youtube'] as $network => $icon)
                    @if (config('social.'.$network))
                        <a href="{{ config('social.'.$network) }}" target="_blank" rel="noopener noreferrer" aria-label="{{ __('nav.'.$network) }}" class="text-lg text-[#885f9a] hover:text-orange-400 transition"><i class="fa-brands {{ $icon }}" aria-hidden="true"></i></a>
                    @endif
                @endforeach
            </li>
            <li class="mt-2 border-t border-gray-100 pt-2">
                <p class="px-3 pb-1 text-sm font-semibold text-gray-400">{{ __('nav.language') }}</p>
                <ul class="flex flex-col gap-1">
                    @foreach (config('app.available_locales') as $localeCode)
                        <li>
                            <a href="{{ \App\Support\Locale::url($localeCode) }}" class="block rounded-md px-3 py-2 hover:bg-gray-50 {{ $localeCode === app()->getLocale() ? 'text-custom-orange' : 'text-gray-700' }}">{{ config('locales.'.$localeCode) }}</a>
                        </li>
                    @endforeach
                </ul>
            </li>
        </ul>
    </div>
</header>
