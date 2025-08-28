<!-- resources/views/login.blade.php -->

<!DOCTYPE html>
<html>
<head>
    <title>ログイン</title>
</head>
<body>
    <h1>ログイン</h1>

    <form method="POST" action="/home">
        @csrf
        <label>社員番号:</label><br>
        <input type="text" name="id" value="{{ old('id') }}"><br><br>

        <label>パスワード:</label><br>
        <input type="password" name="password"><br><br>

        <button type="submit">ログイン</button>
    </form>
</body>
</html>
