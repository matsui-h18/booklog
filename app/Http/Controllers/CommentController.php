<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Session;
use App\Models\Comment;
use Illuminate\Support\Facades\Log;

class CommentController extends Controller
{
    public function post(Request $request, string $id)
    {
        $employee = Session::get('employee');
        $from = $request->query('from');
        // 既存コメントを取得（論理削除されていないもの）
        $comment = Comment::where('book_id', $id)
            ->where('employee_id', $employee->id)
            ->whereNull('deleted_at')
            ->first();

        return view('post', [
            'id' => $id,
            'from' => $from,
            'comment' => $comment,
        ]);
    }

    public function postcheck(Request $request, string $id)
    {
        $content = $request->input('content');
        $rating = $request->input('rating');
        // ここでバリデーションや保存処理を行うことができます

        return view('postcheck', compact('content', 'rating'));
    }

    /**
     * ログイン中の社員のコメント一覧を取得
     */
    public function myCommentList()
    {
        // セッションからログイン中の社員情報を取得
        $employee = Session::get('employee');

        if (!$employee) {
            return redirect()->route('login')->withErrors(['ログインしてください']);
        }

        // コメント一覧を取得
        $comments = Comment::with('book')
            ->where('employee_id', $employee->id)
            ->orderBy('created_at', 'desc')
            ->get();

        return view('myCommentList', compact('comments', 'employee'));
    }

    public function destroy($id)
    {
        $comment = Comment::findOrFail($id);
        $comment->delete();

        return response()->json(['message' => 'Deleted successfully']);
    }
}
