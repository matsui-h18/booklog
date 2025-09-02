@extends('layouts.app')

@section('title', 'コメント投稿')
@section('page-title', 'コメント投稿')

@section('content')
<div class="bg-white sm:p-8 rounded-xl shadow-lg w-full max-w-md mx-auto zoom-animation">
    <p class="table-title">コメント投稿</p>
    <form method="POST" action="/postcheck">
        @csrf
        <input type="hidden" name="book_id" value="{{ $id }}">
        <div>
            <label for="content">コメント内容：</label><br>
            <div class="textarea-container">
            <textarea 
                type="text" 
                name="content" 
                id="content" 
                maxlength="1000" 
                style="width:350px;" 
                required
                value="{{ old('content', $comment->comment_text ?? '') }}"></textarea>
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
                    <input 
                        type="radio"
                        id="star{{ $i }}"
                        name="rating" 
                        value="{{ $i }}" 
                        {{ (old('rating', $comment->rating ?? '') == $i) ? 'checked' : '' }} required
                    >
                    <label for="star{{ $i }}">&#9733;</label>
                @endfor
            </div>
        </div>
        <div class="button-container">
        <div style="margin-top:10px;">
            <button type="submit">投稿する</button>
        </div>
    </form>
    <a href="{{ url('/books/' . $id) }}" class="btn btn-secondary">書籍詳細に戻る</a>
            </div>  
            </div>
@endsection