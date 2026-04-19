<?php

namespace App\Helps;

use Illuminate\Http\JsonResponse;
use Illuminate\Pagination\LengthAwarePaginator;

class Response
{
    /**
     * Response OK
     *
     * @param mixed $result
     * @param int $responseCode
     * @param array $custom
     * @return JsonResponse
     */
    public static function ok(mixed $result = [], int $responseCode = 200, array $custom = []): JsonResponse
    {
        $paginator = [];
        if ($result instanceof LengthAwarePaginator) {
            $paginator = collect($result->toArray());
            $result = $paginator->pull('data');
            $paginator = ['paginate' => $paginator];
        }
        
        $output = array_merge(['data' => $result], $paginator, ['status' => $responseCode], $custom);

        if (!empty($paginator)) {
            $output = array_merge($output, $paginator);
        }

        return response()->json($output, $responseCode);
    }

    /**
     * Response Fail
     *
     * @param string $message
     * @param integer $responseCode
     * @return object
     */
    public static function fail(string $message = 'api error', int $responseCode = 400): object
    {
        return response()->json([
            'message' => $message,
            'status'  => $responseCode,
        ], $responseCode);
    }
}
