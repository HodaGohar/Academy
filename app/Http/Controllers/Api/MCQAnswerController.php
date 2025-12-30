<?php

namespace App\Http\Controllers\API;

use App\Http\Controllers\Controller;
use App\Models\MCQAnswer;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;

class MCQAnswerController extends Controller
{

    public function MCQAnswer(Request $request)
    {

        $validator = Validator::make($request->all(), [
            'question_id' => 'required|exists:content_m_c_q_s,id',
            'answer' => 'required|integer|in:1,2,3,4',
        ]);

        if ($validator->fails()) {
            return response()->json(['error' => 'Validation failed', 'messages' => $validator->errors()], 422);
        }

        $Data['answer'] = $request->answer;
        $Data['content_m_c_q_s_id'] = $request->question_id;
        $Data['is_correct'] = $request->answer == 1;
        $Data['user_id'] = auth()->id();
        $Data['score'] = $request->answer == 1;
        $mcqAnswer = MCQAnswer::create($Data);
        
        return response()->json(['message'=> 'submitted successfully'], 201);
    }

}
