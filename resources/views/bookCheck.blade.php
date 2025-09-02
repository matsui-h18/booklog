<!DOCTYPE html>
<html lang="ja">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>書籍登録確認</title>
    <link href="{{ asset('css/common.css') }}" rel="stylesheet">
</head>
<body>
    <form action="{{ route('bookCheck') }}" method="POST">
    @csrf
    <body>
    <div class="bg-white sm:p-8 rounded-xl shadow-lg w-full max-w-full mx-auto zoom-animation">
    <h1>以下の入力内容を登録しました</h1>
    <div>
        <strong>書籍タイトル:</strong> {{ $book->title }}
    </div>
    <div>
        <strong>著者:</strong> {{ $book->author }}
    </div>
    <div>
        <strong>出版社:</strong> {{ $book->publisher }}
    </div>
    <div>
        <strong>登録日:</strong> {{ $book->created_at->format('Y年m月d日 H:i') }}
    </div>
    <br>
    <a href="/home">Topページに戻る</a>
</div>
</form>
</body>
</html>