<?php
namespace App\Services;

use App\Models\OQAnswer;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Redis;
use OpenAI\Laravel\Facades\OpenAI;

class AutoCorrectService
{

    public function rateAnswer(OQAnswer $oQAnswer, $correctAnswer)
    {

        $prompt = "Compare the following student answer to the correct answer. "
                . "Return only a score from 0 to 1, where 1 means completely correct and 0 means completely incorrect. "
                . "Correct answer: {$correctAnswer} "
                . "Student answer: {$oQAnswer->answer}";
                // ."instructions: just return the compare result  rate from 1 to 10 where 1 is the lowest and 10 is the highest";

        // $response = OpenAI::chat()->create([
        //     'model' => 'gpt-4o-mini',
        //     'timeout' => 900.0,
        //     'messages' => [
        //         ['role' => 'system', 'content' => 'You are an expert grader.'],
        //         ['role' => 'user', 'content' => $prompt],
        //     ],
        // ]);
        // $response = Http::withHeaders([
        //     'Authorization' => 'Bearer ' . env('HF_TOKEN'),
        //     'Content-Type' => 'application/json',
        // ])->post('https://router.huggingface.co/v1/chat/completions', [
        //     'model' => 'CohereLabs/c4ai-command-r7b-arabic-02-2025',
        //     'messages' => [
        //         ['role' => 'system', 'content' => 'You are an expert grader.'],
        //         ['role' => 'user', 'content' => $prompt],
        //     ],
        // ]);

        $response = Http::withHeaders([
                'Authorization' => 'Bearer ' . env('DEEPSEEK_API_KEY'),
            ])->post('https://api.deepseek.com/v1/chat/completions', [
                'model' => 'deepseek-chat',
                'messages' => [
                    ['role' => 'system', 'content' => 'Grade strictly. Return 0-1.'],
                    ['role' => 'user', 'content' => $prompt],
                ],
            ]);

        $score = $response['choices'][0]['message']['content'] ?? -1;
        \Log::info('AutoCorrectService: rateAnswer', [
            'response'=>$response,
            'score' => $score,
        ]);
        return $score;
    }

}
