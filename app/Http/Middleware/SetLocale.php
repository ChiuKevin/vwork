<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class SetLocale
{
    /**
     * Handle an incoming request.
     *
     * @param Closure(Request): (Response) $next
     */
    public function handle(Request $request, Closure $next): Response
    {
        $locale = str_starts_with($request->header('locale', 'zh'), 'zh') ? 'zh' : 'en';

        app()->setLocale($locale);

        app()->instance('locale', $locale);

        return $next($request);
    }
}
