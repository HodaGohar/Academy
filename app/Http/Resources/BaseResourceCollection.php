<?php
// app/Http/Resources/BaseResourceCollection.php
namespace App\Http\Resources;

use Illuminate\Http\Resources\Json\ResourceCollection;
use Illuminate\Pagination\AbstractPaginator;

class BaseResourceCollection extends ResourceCollection
{
    public function toResponse($request)
    {
        if ($this->resource instanceof AbstractPaginator) {
            return $this->preparePaginatedResponse($request);
        }
        return parent::toResponse($request);
    }

    protected function preparePaginatedResponse($request)
    {
        return response()->json([
            'data' => $this->collection,
            'meta' => $this->paginationMeta(),
            'links' => $this->paginationLinks()
        ]);
    }

    protected function paginationMeta(): array
    {
        return [
            'current_page' => (int) $this->resource->currentPage(),
            'last_page' => (int) $this->resource->lastPage(),
            'per_page' => (int) $this->resource->perPage(),
            'total' => (int) $this->resource->total(),
            'from' => (int) $this->resource->firstItem(),
            'to' => (int) $this->resource->lastItem(),
        ];
    }

    protected function paginationLinks(): array
    {
        return [
            'first' => $this->resource->url(1),
            'last' => $this->resource->url($this->resource->lastPage()),
            'prev' => $this->resource->previousPageUrl(),
            'next' => $this->resource->nextPageUrl(),
        ];
    }
}
