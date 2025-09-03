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
        <div class="button-container">
            <input type="text" name="isbn" id="isbn" placeholder="ISBNを入力">
            <a class="btn btn--edit"onclick="searchBook()">検索</a>
        </div>
        <div id="stage">
            <label for="title">書籍タイトル:</label><br>
            <input type="text" name="title" id="title" value="" required readonly>
        </div>
        <br>
        <div id="stage">
            <label for="author">著者:</label><br>
            <input type="text" name="author" id="author" value="" required readonly>
        </div>
        <br>
        <div>
            <label for="publisher">出版社:</label><br>
            <input type="text" name="publisher" id="publisher" value="" required readonly>
        </div>
        <br>
        <div class="button-container">
        <a style="padding:10px; width:150px;" class="btn btn--gray" href="#" onclick="submitForm(event)">{{ isset($book) ? '更新' : '登録' }}</a>
        </div>
    </form>
</div>
@endsection

@section('scripts')
<script src="https://cdn.jsdelivr.net/npm/axios/dist/axios.min.js"></script>
<script>
    function submitForm(event) {
        event.preventDefault(); // デフォルトのリンク動作を防ぐ
        document.getElementById('postForm').submit(); // フォーム送信
    }

    function searchBook() {
        const isbn = document.getElementById('isbn').value;
        axios.get('/booksFetch', { params: { isbn } })
            .then(response => {
                const data = response.data;
                if (data.status === 'exists') {
                    alert('この書籍はすでに登録されています。');
                } else if (data.status === 'not_found') {
                    alert('書籍情報が見つかりませんでした。');
                } else {
                    document.getElementById('title').value = data.title;
                    document.getElementById('author').value = data.author;
                    document.getElementById('publisher').value = data.publisher;
                }
        });
    }
        
    function registerBook() {
        const isbn = document.getElementById('isbn').value;
        const title = document.getElementById('title').value;
        const author = document.getElementById('author').value;
        const publisher = document.getElementById('publisher').value;

        axios.post('/books/store', {
            isbn, title, author, publisher
        })
        .then(response => {
            const status = response.data.status;
            if (status === 'exists') {
                alert('すでに登録されています。');
            } else if (status === 'success') {
                alert('登録に成功しました！');
            } else {
                alert('登録に失敗しました。');
            }
        });
    }
</script>
@endsection