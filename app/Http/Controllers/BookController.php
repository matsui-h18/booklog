<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Book;
use Illuminate\Support\Facades\Session;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Http;

class BookController extends Controller
{
    public function index()
    {
        // 書籍一覧ページへデータを渡して表示
        return view('bookIndex');
    }
    /**
     * 登録処理
     */
    public function save(Request $request)
    {
        // リクエストデータをバリデーション
        $validatedData = $request->validate([
            'isbn' => 'required',
            'title' => 'required|string|max:255',
            'author' => 'required|string|max:255',
            'publisher' => 'required|string|max:255',
        ]);

        // 新しい書籍を作成し保存
        $book = Book::create($validatedData);
        // 書籍一覧ページへリダイレクト
        $success = '書籍が正常に作成されました。';

        return view('bookCheck', compact('success', 'book'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        // IDに紐づく書籍を取得
        $book = Book::findOrFail($id);
        // 書籍編集フォームページへデータを渡して表示
        return view('bookIndex', compact('book'));
    }
    /**
     * 書籍更新処理
     */
    public function update(Request $request, string $id)
    {
        // リクエストデータをバリデーション
        $request->validate([
            'title' => 'required|string|max:255',
            'author' => 'required|string|max:255',
            'publisher' => 'required|string|max:255',
        ]);

        // IDに紐づく書籍を更新
        $book = Book::findOrFail($id);
        $book->update($request->all());

        // 書籍登録完了ページへリダイレクト
        return redirect()->route('bookCheck', $book->id)->with('success', '書籍が正常に更新されました。');
    }

    /**
     * 書籍一覧
     */
    public function bookShow()
    {
        if (!Session::has('employee')) {
            return redirect()->route('login');
        }

        $books = Book::all();
        return view('bookShow', compact('books'));
    }

    /**
     * 書籍詳細
     */
    public function bookDetail($id)
    {
        $book = Book::findOrFail($id);
        $comments = $book->comments()->orderBy('created_at', 'desc')->paginate(10);
        return view('bookDetail', compact('book', 'comments'));
    }

    public function booksFetch(Request $request)
    {
        $isbn = $request->query('isbn');

        try {
            // 既に登録済みか確認
            if (Book::where('isbn', $isbn)->exists()) {
                return response()->json(['status' => 'exists']);
            }

            $response = Http::get("https://api.openbd.jp/v1/get", ['isbn' => $isbn]);
            $data = $response->json();

            if (empty($data[0])) {
                return response()->json(['status' => 'not_found']);
            }

            $summary = $data[0]['summary'];
        } catch (\Throwable $th) {
            Log::debug($th->getMessage());
        }

        return response()->json([
            'status' => 'ok',
            'title' => $summary['title'] ?? '',
            'author' => $summary['author'] ?? '',
            'publisher' => $summary['publisher'] ?? '',
        ]);
    }

    public function destroy($id)
    {
        $employee = Session::get('employee');

        if (!$employee || $employee->role !== 'accounting') {
            return response()->json(['error' => '権限がありません'], 403);
        }

        $book = Book::findOrFail($id);
        $book->delete();

        return response()->json(['message' => '削除しました']);
    }
}
