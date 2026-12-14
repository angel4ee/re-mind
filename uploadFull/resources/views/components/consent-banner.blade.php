@if (config('analytics.measurement_id'))
    <div id="consent-banner" role="dialog" aria-label="{{ __('nav.consent_title') }}" hidden class="fixed inset-x-0 bottom-0 z-50 border-t-2 border-black bg-white p-4 shadow-lg">
        <div class="mx-auto flex max-w-7xl flex-col gap-3 sm:flex-row sm:items-center sm:justify-between">
            <p class="text-sm text-gray-700">{{ __('nav.consent_text') }} <a href="{{ route('cookies-policy') }}" class="underline">{{ __('nav.cookies_policy') }}</a></p>
            <div class="flex shrink-0 gap-3">
                <button type="button" data-consent="denied" class="border-2 border-black px-4 py-2 text-[13px] font-semibold hover:bg-black hover:text-white transition-colors">{{ __('nav.consent_reject') }}</button>
                <button type="button" data-consent="granted" class="bg-custom-orange px-4 py-2 text-[13px] font-semibold text-black hover:bg-orange-300 transition-colors">{{ __('nav.consent_accept') }}</button>
            </div>
        </div>
    </div>
    <script>
        (function () {
            var banner = document.getElementById('consent-banner'), stored = null;
            try { stored = localStorage.getItem('remind_consent'); } catch (e) {}
            if (!stored) { banner.hidden = false; }
            banner.querySelectorAll('[data-consent]').forEach(function (b) {
                b.addEventListener('click', function () {
                    var v = b.getAttribute('data-consent');
                    try { localStorage.setItem('remind_consent', v); } catch (e) {}
                    if (v === 'granted') { gtag('consent', 'update', {analytics_storage: 'granted'}); }
                    banner.hidden = true;
                });
            });
        })();
    </script>
@endif
