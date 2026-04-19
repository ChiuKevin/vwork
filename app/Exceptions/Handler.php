<?php

namespace App\Exceptions;

use App\Helps\Response;
use Illuminate\Auth\AuthenticationException;
use Illuminate\Foundation\Exceptions\Handler as ExceptionHandler;
use Illuminate\Validation\ValidationException;
use Symfony\Component\HttpKernel\Exception\MethodNotAllowedHttpException;
use Symfony\Component\HttpKernel\Exception\NotFoundHttpException;
use Symfony\Component\Routing\Exception\RouteNotFoundException;
use Throwable;

class Handler extends ExceptionHandler
{
    /**
     * The list of the inputs that are never flashed to the session on validation exceptions.
     *
     * @var array<int, string>
     */
    protected $dontFlash = [
        'current_password',
        'password',
        'password_confirmation',
    ];

    /**
     * Register the exception handling callbacks for the application.
     */
    public function register(): void
    {
        $this->reportable(function (Throwable $e) {
            //
        });
    }

    public function render($request, Throwable $e)
    {
        switch (true) {
            case $e instanceof AuthenticationException:
                return Response::fail($e->getMessage(), 401);

            case $e instanceof ValidationException:
                $formattedErrorsArray = [];
                foreach ($e->errors() as $message) {
                    $formattedErrorsArray[] = $message[0];
                }
                $formattedErrors = implode('<br>', $formattedErrorsArray);
                return Response::fail($formattedErrors, 422);

            case $e instanceof MethodNotAllowedHttpException:
                return Response::fail($e->getMessage(), 405);

            case $e instanceof NotFoundHttpException:
                return Response::fail($e->getMessage(), 404);

            case $e instanceof RouteNotFoundException:
                if ($e->getMessage() == 'Route [login] not defined.') {
                    return Response::fail('Not logged in.', 401);
                } else
                    return Response::fail($e->getMessage(), 404);

            default:
                return parent::render($request, $e);
        }
    }
}
