@extends('layouts.app')

@section('title', '書籍一覧')
@section('page-title', '書籍一覧')
<style>
    .btn--orange,
    a.btn--orange {
        color: #fff;
        background-color: #eb6100;
    }
    .btn--orange:hover,
    a.btn--orange:hover {
        color: #fff;
        background: #f56500;
    }
</style>
@section('content')

<div class="bg-white sm:p-8 rounded-xl shadow-lg w-full max-w-full mx-auto zoom-animation">
    <p class="table-title">書籍一覧</p> 
    <table class="table" >
        <thead>
            <tr>
                <th>書籍ID(PK)</th>
                <th>書籍タイトル</th>
                <th>著者</th>
                <th>出版社</th>
                <th>作成日</th>
                <th>更新日</th>
                <th>詳細</th>
            </tr>
        </thead>
        <tbody>
            @forelse($books as $book)
            <tr>
                <td>{{ $book->id }}</td>
                <td>{{ $book->title }}</td>
                <td>{{ $book->author }}</td>
                <td>{{ $book->publisher }}</td>
                <td>{{ $book->created_at->format('Y/m/d H:i') }}</td>
                <td>{{ $book->updated_at->format('Y/m/d H:i') }}</td>
                <td><a class="btn btn--orange" href="{{ url('/books/' . $book->id) }}">詳細</a></td>
            </tr>
            @empty
            <tr>
                <td colspan="5">書籍が登録されていません。</td>
            </tr>
            @endforelse
        </tbody>
    </table>
</div>
@endsection
