    @extends('layouts.app')

    @section('title', 'HOME')
    @section('page-title', 'HOME')

    @section('content')
    <div class="bg-white sm:p-8 rounded-xl shadow-lg w-full max-w-md mx-auto zoom-animation">
        <p class="HOME">HOME</p>
        <h2 class="text-xl font-semibold mb-4 text-center">ようこそ、{{ $employee->name }}さん</h2>

        @if($employee->role === 'accounting')
            <p class="mb-2 text-gray-700 text-center underline-text">役職：経理部</p>
            <ul class="flex flex-col gap-2 p-2">
                <li><a href="/books" class="block bg-gray-100 py-2 px-4 rounded-md hover:bg-gray-200 text-center">書籍一覧</a></li>
                <li><a href="/myCommentList" class="block bg-gray-100 py-2 px-4 rounded-md hover:bg-gray-200 text-center">マイコメント</a></li>
                <li><a href="/bookIndex" class="block bg-gray-100 py-2 px-4 rounded-md hover:bg-gray-200 text-center">書籍登録</a></li>
            </ul>
        @elseif($employee->role === 'general')
            <p class="mb-2 text-gray-700 text-center underline-text">役職：一般社員</p>
            <ul class="flex flex-col gap-2 p-2">
                <li><a href="/books" class="block bg-gray-100 py-2 px-4 rounded-md hover:bg-gray-200 text-center">書籍一覧</a></li>
                <li><a href="/myCommentList" class="block py-2 px-4 rounded-md hover:bg-gray-100 text-center">マイコメント</a></li>
            </ul>
        @else
            <p class="text-red-500 text-center">権限が不明です。</p>
        @endif

        <form method="GET" action="/logout" class="mt-6"style="display: flex; justify-content: flex-end;">
            <button class="action-btn" style="text-align: center; margin: 0 auto;">logout</button>
        </form>
    </div>
    @endsection