<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Page;
use App\Models\Post;
use App\Models\Reply;

class DashboardController extends Controller
{
    // إضافة صفحة جديدة
    public function addPage(Request $request) {
        $page = Page::create([
            'name' => $request->name,
            'platform' => $request->platform,
            'page_id' => $request->page_id,
            'access_token' => $request->access_token,
            'parent_id' => $request->parent_id, 
        ]);
        return response()->json($page);
    }

    // نشر منشور على الصفحة الرئيسية وجميع الصفحات الفرعية
    public function publishPost(Request $request) {
        $mainPage = Page::find($request->main_page_id);
        if (!$mainPage) return response()->json(['error'=>'الصفحة الرئيسية غير موجودة']);

        $post = Post::create([
            'page_id' => $mainPage->id,
            'content' => $request->content
        ]);

        $subPages = Page::where('parent_id', $mainPage->id)->get();
        foreach($subPages as $sub) {
            Post::create([
                'page_id' => $sub->id,
                'content' => $request->content
            ]);
        }

        return response()->json(['success'=>true]);
    }

    // الرد على التعليقات باستخدام الذكاء الاصطناعي
    public function replyComments(Request $request) {
        $post = Post::find($request->post_id);
        if (!$post) return response()->json(['error'=>'المنشور غير موجود']);

        $aiReply = "شكرًا لتعليقك، سنتابع الموضوع بطريقة أخلاقية.";

        Reply::create([
            'post_id' => $post->id,
            'page_id' => $post->page_id,
            'content' => $aiReply,
            'created_by_ai' => true
        ]);

        return response()->json(['success'=>true, 'reply'=>$aiReply]);
    }
}
