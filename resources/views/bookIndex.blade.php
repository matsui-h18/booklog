@extends('layouts.app')

@section('title', '書籍登録')
@section('page-title', '書籍登録')
@section('content')
    
<div class="bg-white sm:p-8 rounded-xl shadow-lg w-full max-w-md mx-auto zoom-animation">
    <p class="HOME">{{ isset($book) ? '書籍編集' : '書籍新規登録' }}</p>
    <form id="postForm" action="{{ isset($book) ? route('bookUpdate', $book->id) : route('bookSave') }}" method="POST">
        @csrf

        @if(isset($book))
            @method('PUT')
        @endif

        <div id="stage">
            <label for="title">書籍タイトル:</label><br>
            <input type="text" name="title" id="title" value="{{ old('title', $book->title ?? '') }}" required>
        </div>
        <br>
        <div id="stage">
            <label for="author">著者:</label><br>
            <input type="text" name="author" id="author" value="{{ old('author', $book->author ?? '') }}" required>
        </div>
        <br>
        <div>
            <label for="publisher">出版社:</label><br>
            <input type="text" name="publisher" id="publisher" value="{{ old('publisher', $book->publisher ?? '') }}" required>
        </div>
        <br>
        <div class="button-container">
        <a href="#" onclick="submitForm(event)">{{ isset($book) ? '更新' : '登録' }}</a>
        </div>
    </form>
</div>
@endsection
@section('scripts')
<script>
    function submitForm(event) {
        event.preventDefault(); // デフォルトのリンク動作を防ぐ
        document.getElementById('postForm').submit(); // フォーム送信
    }
</script>
@endsection