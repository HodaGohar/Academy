<?php

namespace App\Http\Resources;

use Illuminate\Http\Resources\Json\JsonResource;
use Str;

class SubjectResource extends JsonResource
{
    public function toArray($request)
    {
        return [
            'id' => $this->id,
            'term_id' => $this->term_id,
            'name' => $this->name,
            'description' => $this->description,
            'image' => $this->image ? route('subtopic_image',[
                'folder'=> 'subjects',
                'filename' => pathinfo(basename($this->image), PATHINFO_FILENAME),
                'no_cache' => Str::random(4)
                ]) : null,
            // 'created_at' => $this->created_at,
            // 'updated_at' => $this->updated_at,
        ];
    }
}
