<?php

namespace App\Observers;

use App\Models\OQAnswer;
use App\Services\AutoCorrectService;

class OQAnswerObserver
{
    /**
     * Handle the OQAnswer "created" event.
     */
    public function created(OQAnswer $oQAnswer): void
    {
        $autoCorrectService = app(AutoCorrectService::class);
        $score = $autoCorrectService->rateAnswer($oQAnswer,$oQAnswer->question->correct_answer);
        $oQAnswer->score = $score;
        $oQAnswer->save();
        // will use any ai tool to rate the answer $question->correct_answer and $oQAnswer->answer
    }

    /**
     * Handle the OQAnswer "updated" event.
     */
    public function updated(OQAnswer $oQAnswer): void
    {
        //
    }

    /**
     * Handle the OQAnswer "deleted" event.
     */
    public function deleted(OQAnswer $oQAnswer): void
    {
        //
    }

    /**
     * Handle the OQAnswer "restored" event.
     */
    public function restored(OQAnswer $oQAnswer): void
    {
        //
    }

    /**
     * Handle the OQAnswer "force deleted" event.
     */
    public function forceDeleted(OQAnswer $oQAnswer): void
    {
        //
    }
}
