<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Redis;
use Symfony\Component\HttpFoundation\Response;

class PreventDuplicateRequests
{
    /**
     * Handle an incoming request.
     *
     * @param Closure(Request): (Response) $next
     */
    public function handle(Request $request, Closure $next): Response
    {
        if ($request->isMethod('get')) {
            $locale = app('locale');
            $request_params = json_encode($request->all());

            $cache_key = "duplicate_request:{$locale}:" . md5($request->url() . $request_params);
            $cache_ttl = 10;

            if (Redis::exists($cache_key)) {
                $cached_response = Redis::get($cache_key);
                return response()->json(json_decode($cached_response, true));
            }

            $response = $next($request);

            Redis::setex($cache_key, $cache_ttl, $response->getContent());

            return $response;
        }
        return $next($request);
    }
}
