<!DOCTYPE html>
<html>
<head><title>ホーム</title></head>
<body>
    <h1>ようこそ、{{ $employee->name }}さん</h1>

    @if($employee->role === 'accounting')
        <p>経理部</p>
        <ul>
            <li><a href="/books">書籍一覧</a></li>
            <li><a href="">マイコメント</a></li>
        </ul>
    @elseif($employee->role === 'general')
        <p>一般社員</p>
        <ul>
            <li><a href="/books">書籍一覧</a></li>
            <li><a href="">マイコメント</a></li>
            <li><a href="/bookIndex">書籍登録</a></li>
        </ul>
    @else
        <p>権限が不明です。</p>
    @endif
    
    <form method="GET" action="/logout" style="margin-top: 20px;">
        <button type="submit">ログアウト</button>
    </form>
</body>
</html>
