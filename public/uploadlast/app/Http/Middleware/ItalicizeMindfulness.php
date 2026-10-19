<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

/**
 * In Serbian and Croatian the English term "mindfulness" is kept as-is and
 * set in italics (as in the partners' approved documents). Applied to the
 * rendered HTML text nodes so every page, post and lang string is covered.
 */
class ItalicizeMindfulness
{
    private const LOCALES = ['sr', 'hr'];

    public function handle(Request $request, Closure $next): Response
    {
        $response = $next($request);

        if (! in_array(app()->getLocale(), self::LOCALES, true)
            || $response->isRedirection()
            || ! str_contains((string) $response->headers->get('Content-Type'), 'text/html')) {
            return $response;
        }

        $response->setContent(self::italicize((string) $response->getContent()));

        return $response;
    }

    public static function italicize(string $html): string
    {
        $parts = preg_split('/(<[^>]*>)/', $html, -1, PREG_SPLIT_DELIM_CAPTURE);
        $skip = 0; // depth inside <script>, <style>, <title>, <em>, <i>

        foreach ($parts as $i => $part) {
            if ($part !== '' && $part[0] === '<') {
                if (preg_match('/^<(script|style|title|em|i)\b/i', $part)) {
                    $skip++;
                } elseif (preg_match('/^<\/(script|style|title|em|i)\b/i', $part)) {
                    $skip = max(0, $skip - 1);
                }

                continue;
            }

            if ($skip === 0) {
                $parts[$i] = preg_replace('/\bmindfulness\b/iu', '<em>$0</em>', $part);
            }
        }

        return implode('', $parts);
    }
}
