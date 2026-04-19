<?php

namespace App\Exceptions;

use Exception;
use App\Helps\Response;
use Illuminate\Http\Request;
use Illuminate\Http\JsonResponse;

class CustomException extends Exception
{
    protected $message;
    protected $errors;

    public function __construct($message, $errors) {
        $this->message  = $message;
        $this->errors   = $errors;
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
        \Log::error('DbException-Request: '. json_encode($request->all()));
        return Response::fail($this->message, JsonResponse::HTTP_BAD_REQUEST, [$this->errors]);
    }
}
