<!-- resources/views/login.blade.php -->

<!DOCTYPE html>
<html>
<head>
    <title>ログイン</title>
</head>
<body>
    <h1>ログイン</h1>

    <form method="POST" action="/login">
        @csrf
        <label>社員番号:</label><br>
        <input type="text" name="id"><br>

        <label>パスワード:</label><br>
        <input type="password" name="password"><br>

        <button type="submit">ログイン</button>
    </form>
    @if($errors->any())
        <p style="color:red;">{{ $errors->first() }}</p>
    @endif
</body>
</html>
