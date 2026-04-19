<?php
/**
 * CORS route Middleware.
 */

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Response;

class Cors
{
    private $headers;

    /**
     * Handle an incoming request.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  \Closure  $next
     * @return mixed
     */
    public function handle($request, Closure $next)
    {
        $this->headers = [
            'Access-Control-Allow-Origin'  => '*',
            'Access-Control-Allow-Methods' => '*',
            'Access-Control-Allow-Headers' => '*',
            'Expires'                      => 'Mon, 26 Jul 1997 05:00:00 GMT',
            'Last-Modified'                => gmdate("D, d M Y H:i:s") . " GMT",
            'Cache-Control'                => 'no-cache, must-revalidate',
            'Pragma'                       => 'no-cache',
        ];


        if ($request->isMethod('OPTIONS')) {
            return response()->json('{"method":"OPTIONS"}', 204, $this->headers);
        }

        $response = $next($request);

        foreach($this->headers as $key => $value) {
            $response->headers->set($key, $value);
        }
        return $response;
    }

}