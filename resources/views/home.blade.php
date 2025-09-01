<!DOCTYPE html>
<html>

<head>
    <title>ホーム</title>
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
<main class="form-signin bg-white sm:p-8 rounded-xl shadow-lg w-full mx-auto" style="max-width: 400px; min-height: 500px;">
    <h1>ようこそ、{{ $employee->name }}さん</h1>

    @if($employee->role === 'accounting')
    <p>経理部</p>
    <ul class="flex flex-col gap-2 p-4">
    <li><a href="/books" class="block py-2 px-4 rounded-md transition-colors duration-200 hover:bg-gray-100">書籍一覧</a></li>
    <li><a href="/myCommentList" class="block py-2 px-4 rounded-md transition-colors duration-200 hover:bg-gray-100">マイコメント</a></li>
    <li><a href="/bookIndex" class="block py-2 px-4 rounded-md transition-colors duration-200 hover:bg-gray-100">書籍登録</a></li>
    </ul>
    @elseif($employee->role === 'general')
    <p>一般社員</p>
        <ul class="flex flex-col gap-2 p-4">
        <li><a href="/books" class="block py-2 px-4 rounded-md transition-colors duration-200 hover:bg-gray-100">書籍一覧</a></li>
        <li><a href="/myCommentList" class="block py-2 px-4 rounded-md transition-colors duration-200 hover:bg-gray-100">マイコメント</a></li>
        </ul>
    @else
    <p>権限が不明です。</p>
    @endif

    <form method="GET" action="/logout" style="margin-top: 20px;">
        <button type="submit" class="w-full py-2 px-4 bg-blue-600 text-white rounded-md font-medium text-lg hover:bg-blue-700 transition-colors duration-200">ログアウト</button>
    </form>
</body>

</html>