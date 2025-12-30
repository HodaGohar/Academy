<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class ContentMCQResource extends JsonResource
{
    /**
     * Transform the resource into an array.
     *
     * @return array<string, mixed>
     */
    public function toArray(Request $request): array
    {
        $de_option = $this->options;
        $shuffled_options = $de_option;
        if (is_array($shuffled_options)) {
            shuffle($shuffled_options);
        }
        return [
            'id' => $this->id,
            'question' => $this->question,
            'options' => $shuffled_options,
            'type' => $this->type,
        ];
    }
}
