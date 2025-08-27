<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Services\AIService;

class CommentController extends Controller
{
    public function generateReply(Request $request)
    {
        $comment = $request->input('comment');
        $result = AIService::generateReply($comment);
        
        return response()->json($result);
    }
}
