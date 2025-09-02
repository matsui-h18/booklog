@extends('layouts.app')

@section('title', 'マイコメント')
@section('page-title', 'マイコメント')
<style>
    .btn--edit,
    a.btn--edit {
        color: #fff;
        background-color: #858585;
    }
    .btn--edit:hover,
    a.btn--edit:hover {
        color: #fff;
        background: #858585;
    }
    .btn--delete,
    a.btn--delete {
        color: #fff;
        background-color: #ff4c4c;
    }
    .btn--delete:hover,
    a.btn--delete:hover {
        color: #fff;
        background: #ff4c4c;
    }
</style>
@section('content')
<div class="bg-white sm:p-8 rounded-xl shadow-lg w-full max-w-full mx-auto zoom-animation">
    <p class="HOME">{{ $employee->name }} さんのコメント一覧</p>

    <table border="1" cellpadding="8" cellspacing="0" style="border-collapse: collapse; width: 100%;">
        <thead style="background-color: #f2f2f2;">
            <tr>
                <th>書籍ID</th>
                <th>書籍タイトル</th>
                <th>おすすめ度</th>
                <th>コメント</th>
                <th>投稿日</th>
                <th>編集</th>
            </tr>
        </thead>
        <tbody>
            @forelse ($comments as $comment)
                <tr>
                    <td>{{ $comment->book_id }}</td>
                    <td>{{ $comment->book->title }}</td>
                    <td>{{ $comment->rating }} / 5</td>
                    <td>{{ $comment->comment_text }}</td>
                    <td>
                        {{ $comment->created_at ? \Carbon\Carbon::parse($comment->created_at)->format('Y/m/d H:i') : '' }}
                    </td>
                    <td>
                        <a class="btn btn--edit" href="{{ url('/post/' . $comment->book_id . '?from=myCommentList') }}">編集</a>
                        <a class="btn btn--delete delete-btn" data-id="{{ $comment->id }}">削除</a>
                    </td>
                </tr>
            @empty
                <tr>
                    <td colspan="4" style="text-align: center;">コメントはまだありません。</td>
                </tr>
            @endforelse
        </tbody>
    </table>
@endsection

@section('scripts')
<script src="https://cdn.jsdelivr.net/npm/axios/dist/axios.min.js"></script>
<script>
    document.addEventListener('DOMContentLoaded', function () {
        const buttons = document.querySelectorAll('.delete-btn');

        buttons.forEach(button => {
            button.addEventListener('click', function () {
                const commentId = this.getAttribute('data-id');

                if (!confirm('本当に削除しますか？')) return;

                axios.delete(`/comments/${commentId}`)
                    .then(response => {
                        alert('削除しました');
                        location.reload(); // または DOM から該当行を削除
                    })
                    .catch(error => {
                        alert('削除に失敗しました');
                        console.error(error);
                    });
            });
        });
    });
</script>
@endsection
