@include('layout.header')
<section class="mx-auto max-w-3xl px-6 py-16 sm:py-24">
    @if ($mode === 'request')
        <h1 class="text-3xl sm:text-4xl font-medium mb-8">{{ __('subscribe.unsub_request_title') }}</h1>
        @if (session('newsletter_status') === 'link_sent')
            <p role="status" class="mb-8 border-l-4 border-custom-orange bg-custom-gray-light px-4 py-3 text-sm font-semibold">{{ __('subscribe.unsub_request_sent') }}</p>
        @endif
        <form method="POST" action="{{ route('newsletter.unsubscribe.send') }}" class="flex flex-col max-w-md">
            @csrf
            <label for="unsub-email" class="font-bold mb-2">{{ __('subscribe.unsub_request_label') }}</label>
            <div class="flex w-full">
                <input id="unsub-email" class="flex-1 min-w-0 border-2 border-black border-solid px-4 sm:px-6 py-3 mr-3 sm:mr-5" type="email" name="email" value="{{ old('email') }}" required autocomplete="email">
                <button type="submit" class="shrink-0 bg-custom-orange text-black hover:bg-orange-300 transition-colors rounded-none px-4 sm:px-5 py-3 text-[13px] whitespace-nowrap">{{ __('subscribe.unsub_request_button') }}</button>
            </div>
            @error('email')
                <p role="alert" class="mt-3 text-sm font-semibold text-red-700">{{ $message }}</p>
            @enderror
        </form>
    @elseif ($mode === 'confirm')
        <h1 class="text-3xl sm:text-4xl font-medium mb-6">{{ __('subscribe.unsub_title') }}</h1>
        <p class="mb-8">{{ __('subscribe.unsub_text', ['email' => $subscriber->email]) }}</p>
        <form method="POST" action="{{ route('newsletter.unsubscribe.confirm', ['token' => $subscriber->unsubscribe_token]) }}">
            @csrf
            <button type="submit" class="bg-custom-orange text-black hover:bg-orange-300 transition-colors rounded-none px-6 py-3 text-[13px] uppercase">{{ __('subscribe.unsub_button') }}</button>
        </form>
    @elseif ($mode === 'done')
        <h1 class="text-3xl sm:text-4xl font-medium mb-6">{{ __('subscribe.unsub_title') }}</h1>
        <p role="status" class="mb-8 border-l-4 border-custom-orange bg-custom-gray-light px-4 py-3 text-sm font-semibold">{{ __('subscribe.unsub_done') }}</p>
        <a href="{{ route('newsletter.index') }}" class="underline hover:text-custom-orange">{{ __('subscribe.back') }}</a>
    @else
        <h1 class="text-3xl sm:text-4xl font-medium mb-6">{{ __('subscribe.unsub_title') }}</h1>
        <p role="alert" class="mb-8 border-l-4 border-red-700 bg-custom-gray-light px-4 py-3 text-sm font-semibold">{{ __('subscribe.unsub_invalid') }}</p>
        <a href="{{ route('newsletter.unsubscribe.request') }}" class="underline hover:text-custom-orange">{{ __('subscribe.unsub_request_title') }}</a>
    @endif
</section>
@include('layout.footer')
