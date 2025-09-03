@extends('layouts.app')

@section('title', 'コメント確認')
@section('page-title', 'コメント確認')

@section('content')
@php 
    $back_btn = '';
    $back_a = '';
    if($from == 'myCommentList'){
        $back_btn = 'マイコメントに戻る';
        $back_a = url('/myCommentList/');
    }else{
        $back_btn = '書籍詳細に戻る';
        $back_a = url('/books/' . $book_id);
        }
@endphp
<div class="bg-white sm:p-8 rounded-xl shadow-lg w-full max-w-full mx-auto zoom-animation">
    <p class="table-title">コメント確認</h1>
    <p>以下の内容でコメントを投稿しました。</p>
    <div style="border:1px solid #ccc; padding:10px; margin:10px 0;">
        <strong>コメント内容：</strong><br>
        {{ $content }}
        <br><br>
        <strong>おすすめ度：</strong>
        <span style="color:#FFD700; font-size:1.3em;">
            @for ($i = 1; $i <= 5; $i++)
                @if ($i <= $rating)
                    &#9733;
                @else
                    <span style="color:#ccc;">&#9733;</span>
                @endif
            @endfor
            <span style="font-size:0.9em; color:#333;">({{ $rating }})</span>
        </span>
    </div>
    <div class="button-container" style="margin-top:20px">
        <a href="{{ $back_a }}" class="btn btn-secondary">{{ $back_btn }}</a>
    </div>
    </div>
@endsection