<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;
use Str;

class ContentVideoResource extends JsonResource
{
    /**
     * Transform the resource into an array.
     *
     * @return array<string, mixed>
     */
    public function toArray(Request $request): array
    {
        return [
            'id' => $this->id,
            'name' => $this->name,
            'video' => $this->video ? route('subtopic_image',[
                'folder'=> 'content_video',
                'filename' => pathinfo(basename($this->video), PATHINFO_FILENAME),
                'no_cache' => Str::random(4)
                ]) : null,
            'type' => $this->type,
        ];
    }
}
