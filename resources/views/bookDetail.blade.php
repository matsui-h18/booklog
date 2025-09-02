@extends('layouts.app')

@section('title', $book->title . ' - 書籍詳細')
@section('page-title', $book->title . ' - 書籍詳細')

@section('content')
    <div class="bg-white sm:p-8 rounded-xl shadow-lg w-full max-w-full mx-auto zoom-animation">
        <p class="table-title">書籍情報</p>
    <table class="table table-bordered ">
        <tr>
            <th>書籍ID(PK)</th>
            <td>{{ $book->id }}</td>
        </tr>
        <tr>
            <th>書籍タイトル</th>
            <td>{{ $book->title }}</td>
        </tr>
        <tr>
            <th>著者</th>
            <td>{{ $book->author }}</td>
        </tr>
        <tr>
            <th>出版社</th>
            <td>{{ $book->publisher }}</td>
        </tr>
        <tr>
            <th>登録日</th>
            <td>{{ $book->created_at->format('Y年m月d日') }}</td>
        </tr>
    </table>
    <hr>
    <h2>コメント一覧</h2>

    @if ($comments->isEmpty())
        <p>コメントはまだありません。</p>
    @else
        <ul class="list-group">
            @foreach ($comments as $comment)
                <li class="list-group-item">
                    <strong>おすすめ度 : {{ $comment->rating }} / 5</strong><br>
                    {{ $comment->comment_text }}<br>
                    <small class="text-muted">
                        投稿日 : {{ $comment->created_at ? \Carbon\Carbon::parse($comment->created_at)->format('Y/m/d H:i') : '' }}
                    </small>
                </li>
            @endforeach
        </ul>
    @endif

    <br>
    <div class="button-container">
    <a href="{{ url('/post/' . $book->id . '?from=bookDetail') }}" class="btn btn-primary">コメントを書く</a>
    <a href="{{ url('/books') }}" class="btn btn-secondary">書籍一覧に戻る</a>
    </div>
</div>
@endsection
