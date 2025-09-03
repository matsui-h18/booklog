<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Session;
use Illuminate\Support\Facades\Validator;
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

    public function postCheck(Request $request)
    {
        $employee = Session::get('employee');

        // バリデーション
        $request->validate([
            'book_id' => 'required|exists:books,id',
            'content' => 'required|string|max:1000',
            'rating' => 'required|integer|min:0|max:5',
        ]);

        // 既存コメントの有無を確認
        $existingComment = Comment::where('book_id', $request->book_id)
            ->where('employee_id', $employee->id)
            ->first();

        if ($existingComment) {
            // 編集（更新）
            $existingComment->comment_text = $request->content;
            $existingComment->rating = $request->rating;
            $existingComment->save();
            $message = 'コメントを更新しました。';
        } else {
            // 新規登録
            Comment::create([
                'book_id' => $request->book_id,
                'employee_id' => $employee->id,
                'comment_text' => $request->content,
                'rating' => $request->rating,
            ]);
            $message = 'コメントを投稿しました。';
        }

        return view('postCheck', [
            'content' => $request->content,
            'rating' => $request->rating,
            'book_id' => $request->book_id,
            'from' => $request->from,
            'message' => $message,
        ]);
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
