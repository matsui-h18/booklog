<!DOCTYPE html>
<html lang="ja">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>コメント投稿</title>
</head>
<body>
    <h1>コメント投稿</h1>
    <form method="POST" action="/postcheck">
        @csrf
        <div>
            <label for="content">コメント内容：</label><br>
            <input type="text" name="content" id="content" maxlength="1000" style="width:350px;" required>
        </div>
        <div style="margin-top:10px;">
            <label>おすすめ度：</label>
            <style>
                .star-rating {
                    direction: rtl;
                    display: inline-flex;
                }
                .star-rating input[type="radio"] {
                    display: none;
                }
                .star-rating label {
                    font-size: 2em;
                    color: #ccc;
                    cursor: pointer;
                    transition: color 0.2s;
                }
                .star-rating input[type="radio"]:checked ~ label,
                .star-rating label:hover,
                .star-rating label:hover ~ label {
                    color: #FFD700;
                }
            </style>
            <div class="star-rating">
                @for ($i = 5; $i >= 1; $i--)
                    <input type="radio" id="star{{ $i }}" name="rating" value="{{ $i }}" required>
                    <label for="star{{ $i }}">&#9733;</label>
                @endfor
            </div>
        </div>
        <div style="margin-top:10px;">
            <button type="submit">投稿する</button>
        </div>
    </form>
</body>
</html>