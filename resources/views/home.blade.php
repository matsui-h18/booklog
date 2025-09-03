    @extends('layouts.app')

    @section('title', 'HOME')

    @section('stylesheets')
        <link rel="stylesheet" href="{{ asset('css/home.css') }}">
    @endsection
    @section('page-title', 'HOME')

    @section('content')
    <!-- 本 -->
    <div id="preloader">
        <div class="book-loader">
            <div class="book">
                <div class="cover"></div>
                <div class="page"></div>
                <div class="page"></div>
                <div class="page"></div>
                <div class="page"></div>
                <div class="page"></div>
            </div>
        </div>
        <span id="progress-text">NOW LOADING... 0%</span>
    </div>
    <div id="page-content" class="flex justify-center items-center min-h-screen">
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
    </div>
    @endsection

@section('scripts')
        <!-- jQuery -->
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    
    <script>
        $(window).on('load', function() {
            // プレローダーのパーセンテージ表示
            let progress = 0;
            const interval = setInterval(function() {
                progress += 5;
                if (progress > 100) progress = 100;
                
                $('#progress-text').text("NOW LOADING... " + progress + '%');
                
                if (progress >= 100) {
                    clearInterval(interval);
                    
                    $('.book-loader').addClass('loading-completed');
                    
                    setTimeout(function() {
                        $('#preloader').css('opacity', 0);
                        $('#page-content').css('opacity', 1);
                        $('.anim-box.zoomin').addClass('is-animated');
                        setTimeout(function() {
                            $('#preloader').css('display', 'none');
                        }, 500); // プレローダーが完全に消えるまで待つ
                    }, 1000); // 本が閉じるアニメーションが終わるまで待つ
                }
            }, 100);
        });
    </script>
@endsection