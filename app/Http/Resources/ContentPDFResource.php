<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;
use Str;

class ContentPDFResource extends JsonResource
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
            'pdf' => $this->pdf ? route('subtopic_image',[
                'folder'=> 'content_pdf',
                'filename' => pathinfo(basename($this->pdf), PATHINFO_FILENAME),
                'no_cache' => Str::random(4)
                ]) : null,
            'type' => $this->type,
        ];
    }
}
