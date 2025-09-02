<!DOCTYPE html>
<html lang="ja">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>マイコメント</title>
</head>

<body>
    <h2>{{ $employee->name }} さんのコメント一覧</h2>

    <ul>
        @foreach ($comments as $comment)
        <li>
            <strong>書籍ID:</strong> {{ $comment->book_id }}<br>
            <strong>おすすめ度:</strong> {{ $comment->rating }}<br>
            <strong>コメント:</strong> {{ $comment->comment_text }}<br>
            <strong>投稿日:</strong> {{ $comment->create_at }}
        </li>
        @endforeach
    </ul>
</body>

</html>