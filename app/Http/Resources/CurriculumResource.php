<?php

namespace App\Http\Resources;

use Illuminate\Http\Resources\Json\JsonResource;
use Str;

class CurriculumResource extends JsonResource
{

    public function toArray($request)
    {
        return [
            'id' => $this->id,
            'name' => $this->name,
            'countryCode' => $this->countryCode,
            'description' => $this->description,
            'image' => $this->image ? route('subtopic_image', ['folder' => 'curricula_images', 'filename' => pathinfo(basename($this->image),PATHINFO_FILENAME), 'no_cache' => Str::random(4)]) : null,

        ];
    }
}
