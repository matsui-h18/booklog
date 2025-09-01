<!DOCTYPE html>
<html lang="ja">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>コメント確認</title>
</head>
<body>
    <h1>コメント確認</h1>
    <p>以下の内容でコメントを投稿しました。</p>
    <div style="border:1px solid #ccc; padding:10px; margin:10px 0;">
        <strong>コメント内容：</strong><br>
        {{ $content }}
        <br><br>
        <strong>おすすめ度：</strong>
        <span style="color:#FFD700; font-size:1.3em;">
            @for ($i = 1; $i <= 5; $i++)
                @if ($i <= $rating)
                    &#9733;
                @else
                    <span style="color:#ccc;">&#9733;</span>
                @endif
            @endfor
            <span style="font-size:0.9em; color:#333;">({{ $rating }})</span>
        </span>
    </div>
    <div style="margin-top:20px;">
        <form action="{{ url('/home') }}" method="get">
            <button type="submit">Topに戻る</button>
        </form>
    </div>
</body>
</html>