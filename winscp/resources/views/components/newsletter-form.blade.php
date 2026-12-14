<form method="POST" action="{{ route('newsletter.subscribe') }}" class="flex flex-col w-full lg:w-auto lg:mr-0 lg:ml-auto lg:max-w-md">
    @csrf
    <div style="position:absolute;left:-9999px;" aria-hidden="true">
        <label for="newsletter-website">Website</label>
        <input id="newsletter-website" type="text" name="website" value="" tabindex="-1" autocomplete="off">
    </div>
    <label for="newsletter-email" class="font-bold mb-2">{{ __('home.newsletter_email_label') }}</label>
    <div class="flex w-full">
        <input id="newsletter-email" class="flex-1 min-w-0 border-2 border-black border-solid px-4 sm:px-6 py-3 mr-3 sm:mr-5" type="email" name="email" value="{{ old('email') }}" required autocomplete="email" aria-describedby="newsletter-note">
        <button type="submit" class="shrink-0 bg-custom-orange text-black hover:bg-orange-300 transition-colors rounded-none px-4 sm:px-5 py-3 flex items-center justify-center gap-2 text-[13px] whitespace-nowrap">{{ __('home.newsletter_subscribe_button') }}<span>&rarr;</span></button>
    </div>
    @if (session('newsletter_status') === 'subscribed')
        <p role="status" class="mt-3 text-sm font-semibold text-green-700">{{ __('subscribe.subscribed') }}</p>
    @endif
    @error('email')
        <p role="alert" class="mt-3 text-sm font-semibold text-red-700">{{ $message }}</p>
    @enderror
    <p id="newsletter-note" class="mt-3 text-xs text-gray-600">
        {{ __('home.newsletter_note') }}
        <a href="{{ route('privacy') }}" class="underline hover:text-custom-orange">{{ __('nav.privacy_policy') }}</a>.
        <a href="{{ route('newsletter.unsubscribe.request') }}" class="underline hover:text-custom-orange">{{ __('subscribe.unsub_link') }}</a>
    </p>
</form>
