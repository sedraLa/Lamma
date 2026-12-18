<?php

namespace App\Http\Concerns;

use Illuminate\Http\JsonResponse;
use Illuminate\Http\Resources\Json\JsonResource;
use Illuminate\Http\Resources\Json\ResourceCollection;
use Illuminate\Pagination\LengthAwarePaginator;

trait ApiResponse
{
    protected function success(string $message, mixed $data = null, int $status = 200): JsonResponse
    {
        $payload = ['success' => true, 'message' => $message];

        if ($data instanceof ResourceCollection && $data->resource instanceof LengthAwarePaginator) {
            $paginator                = $data->resource;
            $payload['data']          = $data->toResponse(request())->getData(true)['data'];
            $payload['meta']          = [
                'current_page' => $paginator->currentPage(),
                'last_page'    => $paginator->lastPage(),
                'per_page'     => $paginator->perPage(),
                'total'        => $paginator->total(),
            ];
        } elseif ($data !== null) {
            $payload['data'] = $data instanceof JsonResource
                ? $data->toResponse(request())->getData(true)['data']
                : $data;
        }

        return response()->json($payload, $status);
    }

    protected function deleted(string $message = 'Deleted successfully.'): JsonResponse
    {
        return response()->json(['success' => true, 'message' => $message]);
    }
}
