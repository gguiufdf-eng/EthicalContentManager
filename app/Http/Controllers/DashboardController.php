<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Services\AIService;

class DashboardController extends Controller
{
    public function index()
    {
        return view('dashboard');
    }
    
    public function generateReply(Request $request)
    {
        $comment = $request->input('comment');
        $result = AIService::generateReply($comment);
        
        return response()->json($result);
    }
}
