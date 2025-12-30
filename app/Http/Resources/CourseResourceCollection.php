<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\ResourceCollection;
use App\Http\Resources\CourseResource;

class CourseResourceCollection extends  BaseResourceCollection
{

    public function toArray(Request $request): array
    {
        return [
            'data' => CourseResource::collection($this->collection),
            // Meta and links are now handled in BaseResourceCollection
        ];
    }
}
