<?php

namespace App\Observers;

use App\Models\Lesson;

class LessonObserver
{
    public function created(Lesson $lesson): void
    {
        $lesson->user_id = auth()->id();
        $lesson->save();
    }
}
