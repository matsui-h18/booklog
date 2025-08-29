<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class CommentController extends Controller
{
    public function postcheck(Request $request)
    {
        $content = $request->input('content');
        $rating = $request->input('rating');
        // ここでバリデーションや保存処理を行うことができます

        return view('postcheck', compact('content', 'rating'));
    }
}
