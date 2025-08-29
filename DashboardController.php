<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Page;
use App\Models\Post;
use App\Models\Comment;
use App\Models\Reply;

class DashboardController extends Controller
{
    // عرض الصفحة الرئيسية (الداشبورد)
    public function index()
    {
        $pages = Page::all();
        $posts = Post::latest()->get();
        $comments = Comment::latest()->get();

        return view('dashboard', compact('pages', 'posts', 'comments'));
    }

    // إضافة صفحة
    public function addPage(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
        ]);

        Page::create([
            'name' => $request->name,
        ]);

        return redirect('/')->with('success', 'تمت إضافة الصفحة بنجاح ✅');
    }

    // نشر منشور
    public function publishPost(Request $request)
    {
        $request->validate([
            'page_id' => 'required|integer',
            'content' => 'required|string',
        ]);

        Post::create([
            'page_id' => $request->page_id,
            'content' => $request->content,
        ]);

        return redirect('/')->with('success', 'تم نشر المنشور بنجاح 📝');
    }

    // الرد على التعليقات
    public function replyComments(Request $request)
    {
        $request->validate([
            'comment_id' => 'required|integer',
            'reply' => 'required|string',
        ]);

        Reply::create([
            'comment_id' => $request->comment_id,
            'reply' => $request->reply,
        ]);

        return redirect('/')->with('success', 'تم الرد على التعليق ✅');
    }
}
