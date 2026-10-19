<?php

use App\Models\Blog;
use App\Models\Event;
use App\Models\News;
use App\Models\NewsletterIssue;
use App\Models\NewsletterSubscriber;
use App\Models\Post;
use App\Models\Result;
use App\Models\TeamMember;
use App\Models\Video;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

Route::redirect('/', '/'.config('app.locale'));

Route::prefix('{locale}')
    ->whereIn('locale', config('app.available_locales'))
    ->middleware('setlocale')
    ->group(function () {
        Route::get('/', function () {
            return view('home', [
                'latestPost' => Post::published()->translatedIn()->orderByDesc('published_at')->first(),
            ]);
        })->name('home');

        Route::get('/news', function () {
            return view('news', [
                'posts' => News::published()->translatedIn()->orderByDesc('published_at')->paginate(9),
            ]);
        })->name('news.index');

        Route::get('/news/{news}', function ($locale, string $news) {
            $news = News::where('slug->'.app()->getLocale(), $news)->firstOrFail();

            abort_if(is_null($news->published_at) || $news->published_at->isFuture(), 404);

            return view('news-show', ['post' => $news]);
        })->name('news.show');

        Route::get('/events', function () {
            return view('events', [
                'posts' => Event::published()->translatedIn()->orderByDesc('published_at')->paginate(9),
            ]);
        })->name('events.index');

        Route::get('/events/{event}', function ($locale, string $event) {
            if ($filler = config("filler.$event") and $filler['type'] === 'event') {
                return view('filler-show', ['item' => $filler, 'slug' => $event]);
            }

            $event = Event::where('slug->'.app()->getLocale(), $event)->firstOrFail();

            abort_if(is_null($event->published_at) || $event->published_at->isFuture(), 404);

            return view('events-show', ['post' => $event]);
        })->name('events.show');

        Route::get('/blog', function () {
            return view('blog', [
                'posts' => Blog::published()->translatedIn()->orderByDesc('published_at')->paginate(9),
            ]);
        })->name('blog.index');

        Route::get('/blog/{blog}', function ($locale, string $blog) {
            if ($filler = config("filler.$blog") and $filler['type'] === 'blog') {
                return view('filler-show', ['item' => $filler, 'slug' => $blog]);
            }

            $blog = Blog::where('slug->'.app()->getLocale(), $blog)->firstOrFail();

            abort_if(is_null($blog->published_at) || $blog->published_at->isFuture(), 404);

            return view('blog-show', ['post' => $blog]);
        })->name('blog.show');

        Route::get('/newsletter', function () {
            return view('newsletter', ['issue' => NewsletterIssue::published()->first()]);
        })->name('newsletter.index');

        Route::post('/newsletter/subscribe', function (Request $request) {
            $data = $request->validate(['email' => ['required', 'email:rfc', 'max:255']]);

            NewsletterSubscriber::updateOrCreate(
                ['email' => mb_strtolower($data['email'])],
                ['locale' => app()->getLocale(), 'unsubscribed_at' => null],
            );

            return redirect()->to(url()->previous(route('newsletter.index')).'#newsletter')
                ->with('newsletter_status', 'subscribed');
        })->middleware('throttle:6,1')->name('newsletter.subscribe');

        // Linked from every newsletter issue; the signature stops anyone unsubscribing someone else.
        Route::get('/newsletter/unsubscribe/{subscriber}', function ($locale, NewsletterSubscriber $subscriber) {
            $subscriber->update(['unsubscribed_at' => now()]);

            return redirect()->route('newsletter.index')->with('newsletter_status', 'unsubscribed');
        })->middleware('signed')->name('newsletter.unsubscribe');

        Route::get('/media-kit', function () {
            return view('media-kit', ['videos' => Video::published()->get()]);
        })->name('media-kit');

        Route::get('/contact', function () {
            return view('contact');
        })->name('contact');

        Route::get('/results', function () {
            return view('results', ['results' => Result::published()->get()]);
        })->name('results');

        Route::get('/all', function () {
            return view('all', [
                'latestNews' => News::published()->translatedIn()->orderByDesc('published_at')->take(3)->get(),
                'latestEvents' => Event::published()->translatedIn()->orderByDesc('published_at')->take(3)->get(),
                'latestBlogs' => Blog::published()->translatedIn()->orderByDesc('published_at')->take(3)->get(),
            ]);
        })->name('all');

        Route::get('/about', function () {
            return view('about');
        })->name('about');

        Route::get('/results/mindful-museum-blueprint', function () {
            return view('blueprint');
        })->name('results.blueprint');

        Route::get('/smart-learning-ecosystem', function () {
            return view('smart-learning');
        })->name('smart-learning');

        // The objectives page was folded into About Us; the SO1–SO6 list is retired.
        Route::get('/objectives', function () {
            return redirect()->route('about', [], 301);
        })->name('objectives');

        Route::get('/consortium', function () {
            return view('consortium');
        })->name('consortium.index');

        Route::get('/consortium/{id}', function ($locale, $id) {
            $partner = config('consortium.'.$id);

            abort_if(is_null($partner), 404);

            return view('consortium-show', [
                'slug' => $id,
                'partner' => $partner,
                'members' => TeamMember::where('partner', $id)->ordered()->get(),
            ]);
        })->name('consortium.show');

        Route::get('/privacy', function () {
            return view('privacy');
        })->name('privacy');

        Route::get('/cookies-policy', function () {
            return view('cookies-policy');
        })->name('cookies-policy');

        Route::get('/accessibility-statement', function () {
            return view('accessibility-statement');
        })->name('accessibility-statement');

        Route::get('/404', function () {
            return view('404');
        })->name('404');
    });
