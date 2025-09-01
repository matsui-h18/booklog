<!doctype html>
<html lang="ja">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>ログイン</title>
    <!-- Google Fonts - Inter font -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600&display=swap" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- Tailwind CSS CDN -->
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="{{ asset('css/header.css') }}">
</head>
<body class="text-center flex justify-center items-center min-h-screen">
    <main class="form-signin bg-white sm:p-8 rounded-xl shadow-lg w-full max-w-sm mx-auto">
    <img class="mx-auto block mb-4" src="img/Gemini_Generated_Image_ycv43jycv43jycv4.png" alt="Bootstrap Logo" width="72" height="57">
    <h1 class="text-3xl font-normal mb-6">書籍管理システム</h1>
    <form method="POST" action="/login">
        @csrf
        <div class="mb-4">
        <label class="sr-only">社員番号</label>
        <input type="text" name="id" value="" class="form-control w-full py-2 px-3 border border-gray-300 rounded-md focus:ring focus:ring-blue-500 focus:border-blue-500" placeholder="社員番号" required autofocus>
        </div>
        <div class="mb-4">
        <label class="sr-only">パスワード</label>
        <input type="password" name="password" class="form-control w-full py-2 px-3 border border-gray-300 rounded-md focus:ring focus:ring-blue-500 focus:border-blue-500" placeholder="パスワード" required>
        </div>
        <button class="w-full py-2 px-4 bg-blue-600 text-white rounded-md font-medium text-lg hover:bg-blue-700 transition-colors duration-200" type="submit">login</button>
    </form>
    @if($errors->any())
        <p style="color:red;">{{ $errors->first() }}</p>
    @endif
    </main>
</body>
</html>
