<?php

namespace App\Providers;

use Illuminate\Http\Response;
use Illuminate\Pagination\LengthAwarePaginator;
use Illuminate\Support\ServiceProvider;

class ResponseMacroServiceProvider extends ServiceProvider
{
    /**
     * Register services.
     */
    public function register()
    {
        Response::macro('success', function ($data = null, $message = null, $additional = null) {
            $response = [
                'status' => true,
                'data' => $data,
                'message' => $message,
            ];

            if (!is_null($additional)) {
                $response = array_merge($response, $additional);
            }

            return response()->json($response, Response::HTTP_OK);
        });

        Response::macro('withoutData', function ($message) {
            return response()->json([
                'status' => true,
                'message' => $message,
            ], Response::HTTP_OK);
        });

        Response::macro('paginateWithMeta', function (LengthAwarePaginator $data, $message = '', $additional = null) {
            $response = [
                'status' => true,
                'data' => $data->items(),
                'links' => [
                    'first' => $data->url(1),
                    'last' => $data->url($data->lastPage()),
                    'prev' => $data->previousPageUrl(),
                    'next' => $data->nextPageUrl()
                ],
                'meta' => [
                    'current_page' => $data->currentPage(),
                    'last_page' => $data->lastPage(),
                    'path' => $data->path(),
                    'per_page' => $data->perPage(),
                    'total' => $data->total(),
                ],
                'message' => $message,
            ];

            if (!is_null($additional)) {
                foreach ($additional as $key => $value) {
                    if ($key === 'meta' && isset($response['meta'])) {
                        $response['meta'] = array_merge($response['meta'], $value); // ادغام داده‌ها
                    } else {
                        $response[$key] = $value;
                    }
                }
            }

            return response()->json($response, Response::HTTP_OK);
        });


        Response::macro('paginate', function (
            LengthAwarePaginator $data,
            string $message = '',
            array|null $additional = null,
            string|null $resource = null
        ) {
            $items = $data->items();

            if ($resource && class_exists($resource)) {
                $items = $resource::collection(collect($items))->resolve();
            }

            $response = [
                'status' => true,
                'data' => $items,
                'links' => [
                    'first' => $data->url(1),
                    'last' => $data->url($data->lastPage()),
                    'prev' => $data->previousPageUrl(),
                    'next' => $data->nextPageUrl(),
                ],
                'meta' => [
                    'current_page' => $data->currentPage(),
                    'last_page' => $data->lastPage(),
                    'path' => $data->path(),
                    'per_page' => $data->perPage(),
                    'total' => $data->total(),
                ],
                'message' => $message,
            ];

            if (!is_null($additional)) {
                $response = array_merge($response, $additional);
            }

            return response()->json($response, Response::HTTP_OK);
        });

        Response::macro('created', function ($data, $message = 'Created successfully') {
            return response()->json([
                'status' => true,
                'data' => $data,
                'message' => $message,
            ], Response::HTTP_CREATED);
        });

        Response::macro('badRequest', function (array $errors = ['bad_request' => ['bad request']], $message = 'Bad request') {
            return response()->json([
                'status' => false,
                'errors' => $errors,
                'message' => $message
            ], Response::HTTP_BAD_REQUEST);
        });

        Response::macro('validationError', function (array $errors, $message = 'Validation Error') {
            return response()->json([
                'status' => false,
                'errors' => $errors,
                'message' => $message
            ], Response::HTTP_UNPROCESSABLE_ENTITY);
        });

        Response::macro('unAuthorized', function ($errors = ['Unauthorized' => ['Unauthorized']], $message = 'Unauthorized.') {
            return response()->json([
                'status' => false,
                'errors' => $errors,
                'message' => $message,
            ], Response::HTTP_UNAUTHORIZED);
        });

        Response::macro('forbidden', function (array $errors = ['forbidden' => ['This action is forbidden']], $message = 'This action is forbidden') {
            return response()->json([
                'status' => false,
                'errors' => $errors,
                'message' => $message,
            ], Response::HTTP_FORBIDDEN);
        });

        Response::macro('notFound', function ($message = 'Not found', array $errors = ['not_found' => ['not found']]) {
            return response()->json([
                'status' => false,
                'errors' => $errors,
                'message' => $message,
            ], Response::HTTP_NOT_FOUND);
        });

        Response::macro('warning', function (array $errors = [], $message = 'warning', $code = Response::HTTP_CONFLICT) {
            return response()->json([
                'status' => false,
                'errors' => $errors,
                'message' => $message,
            ], $code);
        });

        Response::macro('validationError', function (array $errors = [], $message = 'Validation error') {
            $invalidRequest = $errors;
            if (isset($invalidRequest['invalid_request'])) {
                $errors = null;
                $errors['invalid_request'] = [$invalidRequest['invalid_request']];
            }

            if (isset($invalidRequest['invalid_client'])) {
                $errors = null;
                $errors['invalid_client'] = [$invalidRequest['invalid_client']];
            }
            return response()->json([
                'status' => false,
                'errors' => $errors,
                'message' => $message,
            ], Response::HTTP_UNPROCESSABLE_ENTITY);
        });

        Response::macro('error', function (array $errors, $message = 'error', $code = Response::HTTP_INTERNAL_SERVER_ERROR) {
            return response()->json([
                'status' => false,
                'errors' => $errors,
                'message' => $message,
            ], $code);
        });
    }

    /**
     * Bootstrap services.
     */
    public function boot(): void
    {
        //
    }
}
