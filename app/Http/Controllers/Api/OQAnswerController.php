<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\OQAnswer;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;

class OQAnswerController extends Controller
{

    public function OQAnswer(Request $request)  {

        $validator = Validator::make($request->all(), [
            'question_id' => 'required|exists:content_open_questions,id',
            'answer' => 'required|string'
        ]);

        if ($validator->fails()) {
            return response()->json(['error' => 'Validation failed', 'messages' => $validator->errors()], 422);
        }

        $answer = OQAnswer::create([
            'content_open_question_id'=>$request->question_id,
            'user_id'=>auth()->id(),
            'answer' => $request->answer,
        ]);
        return response()->json([
            'message' => 'answer submitted successfully',

        ]);
    }
}
