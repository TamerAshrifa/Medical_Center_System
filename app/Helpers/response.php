<?php

use App\GeneralClasses\Response;
use Illuminate\Http\JsonResponse;

if (!function_exists('ok')) {
    /**
     * Build a successful service-layer Response.
     *
     * Same as `new Response(true, $message, $data, $status)`, except that a plain string
     * $message is wrapped with Response::messageToArray() (an array is passed as is).
     *
     * @param string|array|null $message e.g. 'Room was added successfully' or a pagination message array
     * @param mixed             $data    the payload (model, collection, array...) or null
     * @param int               $status  HTTP status code
     */
    function ok(string|array|null $message = null, mixed $data = null, int $status = 200): Response
    {
        return new Response(
            true,
            is_string($message) ? Response::messageToArray($message) : $message,
            $data,
            $status
        );
    }
}

if (!function_exists('fail')) {
    /**
     * Build a failed service-layer Response.
     *
     * Same as `new Response(false, Response::messageToArray($message), null, $status)`.
     *
     * @param string|array $message a plain string is wrapped with Response::messageToArray()
     * @param int          $status  HTTP status code
     */
    function fail(string|array $message, int $status = 400): Response
    {
        return new Response(
            false,
            is_string($message) ? Response::messageToArray($message) : $message,
            null,
            $status
        );
    }
}

if (!function_exists('error_response')) {
    /**
     * Build the standard JSON error payload: {"did_succeed": false, "message": ..., ...$extra}.
     *
     * The $message is sent exactly as given (no wrapping), so callers keep full control of its shape:
     *  - the authorization middleware pass a plain string;
     *  - the exception handlers in bootstrap/app.php pass Response::messageToArray('...')
     *    (the `{"base_message": "..."}` shape documented in the README).
     * To make every error use the documented shape, wrap string messages here with
     * Response::messageToArray() (a one-line change, but it changes what API clients receive).
     *
     * @param string|array $message
     * @param int          $status  HTTP status code
     * @param array        $extra   extra top-level keys, e.g. ['errors' => $validator->errors()]
     */
    function error_response(string|array $message, int $status = 403, array $extra = []): JsonResponse
    {
        return response()->json(
            ['did_succeed' => false, 'message' => $message, ...$extra],
            $status
        );
    }
}
