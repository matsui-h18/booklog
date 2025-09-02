@extends('layouts.app')

@section('title', 'HOME')
@section('page-title', 'HOME')

@section('content')
<div class="bg-white sm:p-8 rounded-xl shadow-lg w-full max-w-md mx-auto">
    <h1>HOME</h1>
    <h2 class="text-xl font-semibold mb-4">ようこそ、{{ $employee->name }}さん</h2>

    @if($employee->role === 'accounting')
        <p class="mb-2 text-gray-700">経理部</p>
        <ul class="flex flex-col gap-2 p-2">
            <li><a href="/books" class="block py-2 px-4 rounded-md hover:bg-gray-100">書籍一覧</a></li>
            <li><a href="/myCommentList" class="block py-2 px-4 rounded-md hover:bg-gray-100">マイコメント</a></li>
            <li><a href="/bookIndex" class="block py-2 px-4 rounded-md hover:bg-gray-100">書籍登録</a></li>
        </ul>
    @elseif($employee->role === 'general')
        <p class="mb-2 text-gray-700">一般社員</p>
        <ul class="flex flex-col gap-2 p-2">
            <li><a href="/books" class="block py-2 px-4 rounded-md hover:bg-gray-100">書籍一覧</a></li>
            <li><a href="/myCommentList" class="block py-2 px-4 rounded-md hover:bg-gray-100">マイコメント</a></li>
        </ul>
    @else
        <p class="text-red-500">権限が不明です。</p>
    @endif

    <form method="GET" action="/logout" class="mt-6">
        <button type="submit" class="w-full py-2 px-4 bg-blue-600 text-white rounded-md font-medium hover:bg-blue-700 transition">ログアウト</button>
    </form>
</div>
@endsection