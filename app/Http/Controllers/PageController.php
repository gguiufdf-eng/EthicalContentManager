<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class PageController extends Controller
{
    public function index()
    {
        return view('pages.index', [
            'pages' => range(1, 1000) // محاكاة للـ 1000 صفحة
        ]);
    }
    
    public function store(Request $request)
    {
        // سيتم تطوير هذه الوظيفة لاحقاً
        return response()->json([
            'success' => true,
            'message' => 'تمت إضافة الصفحة بنجاح'
        ]);
    }
}
