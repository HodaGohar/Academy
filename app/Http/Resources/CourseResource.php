<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;
use Illuminate\Support\Facades\Auth;
use Str;

class CourseResource extends JsonResource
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
            'title' => $this->title,
            'description' => $this->description,
            'image' => $this->image ? route('subtopic_image',[
                'folder'=> 'courses',
                'filename' => pathinfo(basename($this->image), PATHINFO_FILENAME),
                'no_cache' => Str::random(4)
                ]) : null,
            'user' => $this->user ? [
                'id' => $this->user->id,
                'name' => $this->user->fname.' '.$this->user->lname,
                'image' => $this->user->image,
            ] : null,
            'price' => $this->price,
            'lessons' => LessonResource::collection($this->lessons),
            'lessons_count' => $this->lessons->count(),
            'students_count' => $this->students->count(),
        ];
    }
}
