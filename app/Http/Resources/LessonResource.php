<?php

namespace App\Http\Resources;


use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;
use Illuminate\Support\Facades\Auth;
use Spatie\Permission\Traits\HasRoles;
use Str;

class LessonResource extends JsonResource
{

    public function toArray(Request $request): array
    {
        $user =Auth::User();
        if ($user && (
            $user->hasRole('admin') ||
            $user->hasPurchasedCourse($this->course->id) ||
            $user->id == $this->course->user_id
        )) {
            $lesson_content = LessonContentResource::collection($this->lessonContent);
        } else {
            $lesson_content = [];
        }
        return [
            'id' => $this->id,
            'title' => $this->title,
            'description' => $this->description,
            'cover_image' => $this->cover_image ? route('subtopic_image',[
                'folder'=> 'lessons',
                'filename' => pathinfo(basename($this->cover_image), PATHINFO_FILENAME),
                'no_cache' => Str::random(4)
                ]) : null,
            'user' => $this->user ? [
                'id' => $this->user->id,
                'name' => $this->user->fname.' '.$this->user->lname,
                // 'image' => $this->user->image,
            ] : null,
            'course' => $this->course ? [
                'id' => $this->course->id,
                'title' => $this->course->title,
                'description' => $this->course->description,
            ] : null,
            'youtubes' => $this->youtubes,
            'pdf' =>  ContentPDFResource::collection($this->PDFs),
            'video' =>  ContentVideoResource::collection($this->videos),
            'MCQs' =>  ContentMCQResource::collection($this->MCQs),
            'open_questions' =>  ContentOpenQuestionResource::collection($this->OpenQuestions),

        ];
    }
}
