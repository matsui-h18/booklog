
<!DOCTYPE html>
<html lang="ja">
<head>
    <meta charset="UTF-8">
    <title>書籍一覧</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" 
    rel="stylesheet"
    integrity="sha384-9ndCyUaIbzAi2FUVXJi0CjmCapSmO7SnpJef0486qhLnuZ2cdeRhO02iuK6FUUVM" 
    crossorigin="anonymous">
    <style>
        body { width: 600px; margin: 0 auto; }
    </style>
</head>
<body>
    <h1>書籍一覧</h1>
    <table class="table">
        <thead>
            <tr>
                <th>書籍ID(PK)</th>
                <th>書籍タイトル</th>
                <th>著者</th>
                <th>出版社</th>
                <th>作成日・更新日</th>
            </tr>
        </thead>
        <tbody>
            @forelse($books as $book)
            <tr>
                <td>{{ $book->id }}</td>
                <td>
                    <a href="{{ url('/books/' . $book->id) }}">
                        {{ $book->title }}
                    </a>
                </td>
                <td>{{ $book->author }}</td>
                <td>{{ $book->publisher }}</td>

            </tr>
            @empty
            <tr>
                <td colspan="5">書籍が登録されていません。</td>
            </tr>
            @endforelse
        </tbody>
    </table>

    <a href="{{ url('/home') }}" class="btn btn-secondary">← Topに戻る</a>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js" 
    integrity="sha384-geWF76RCwLtnZ8qwWowPQNguL3RmwHVBC9FhGdlKrxdiJJigb/j/68SIy3Te4Bkz" 
    crossorigin="anonymous"></script>
</body>
</html>
