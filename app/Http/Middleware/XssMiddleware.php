<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class XssMiddleware
{
    /**
     * Handle an incoming request.
     *
     * @param  \Closure(\Illuminate\Http\Request): (\Symfony\Component\HttpFoundation\Response)  $next
     */
    public function handle(Request $request, Closure $next)
    {
        $userInput = $request->all();
        array_walk_recursive($userInput, function (&$userInput, $key) {
            if (in_array($key, ['content', 'ad_content', 'google_ads_code', 'custom_js', 'header_code', 'footer_code'])) {
                return;
            }
            $userInput = preg_replace('#<script(.*?)>(.*?)</script>#is', '', $userInput);
            $userInput = preg_replace('#&lt;script(.*?)gt;(.*?)&lt;/script&gt;#is', '', $userInput);
        });
        $request->merge($userInput);

        return $next($request);
    }
}
