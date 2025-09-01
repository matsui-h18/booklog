<!DOCTYPE html>
<html lang="ja">
<head>
    <meta charset="UTF-8">
    <title>{{ $book->title }} - 書籍詳細</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" 
    rel="stylesheet"
    integrity="sha384-9ndCyUaIbzAi2FUVXJi0CjmCapSmO7SnpJef0486qhLnuZ2cdeRhO02iuK6FUUVM" 
    crossorigin="anonymous">
    <style>
        body { width: 600px; margin: 0 auto; }
    </style>
</head>
<body>
    <h1> 書籍詳細</h1>
    <table class="table table-bordered">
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
                <strong>評価: {{ $comment->rating }} / 5</strong><br>
                {{ $comment->comment_text }}<br>
                <small class="text-muted">投稿日: {{ $comment->create_at }}</small>
            </li>
        @endforeach
    </ul>
@endif

<br>
<a href="{{ url('/post') }}" class="btn btn-primary">コメントを書く</a>
<hr>
<a href="{{ url('/books') }}" class="btn btn-secondary">← 書籍一覧に戻る</a>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js" 
    integrity="sha384-geWF76RCwLtnZ8qwWowPQNguL3RmwHVBC9FhGdlKrxdiJJigb/j/68SIy3Te4Bkz" 
    crossorigin="anonymous"></script>
</body>
</html>
