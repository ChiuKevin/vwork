<?php

namespace App\Exceptions;

use Exception;
use App\Helps\Response;
use Illuminate\Http\Request;
use Illuminate\Http\JsonResponse;

class NotFoundException extends Exception
{
    protected $message;

    public function __construct($message) {
        $this->message  = $message;
    }
    /**
     * Report the exception.
     */
    public function report(): void
    {
        // ...
    }

    /**
     * Render the exception into an HTTP response.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function render(Request $request)
    {
        \Log::error('NotFoundException-Request: '. json_encode($request->all()));
        return Response::fail($this->message, JsonResponse::HTTP_NOT_FOUND);
    }
}
