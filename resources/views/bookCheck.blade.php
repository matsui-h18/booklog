@extends('layouts.app')

@section('title', '書籍登録確認')
@section('page-title', '書籍登録確認')
@section('content')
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
    <a class="btn btn--edit" href="/bookIndex">書籍登録に戻る</a>
</div>
</form>
@endsection