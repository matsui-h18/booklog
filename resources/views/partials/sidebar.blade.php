<div class="sidebar-container">
    <div class="sidebar-brand">書籍管理システム</div>
    <div class="sidebar-nav">
        <ul class="flex flex-col gap-2">
            @if($employee->role === 'accounting')
                <li><a href="/home">HOME</a></li>
                <li><a href="/books">書籍一覧</a></li>
                <li><a href="/myCommentList">マイコメント</a></li>
                <li><a href="/bookIndex">書籍登録</a></li>
            @elseif($employee->role === 'general')
                <li><a href="/home">HOME</a></li>
                <li><a href="/books">書籍一覧</a></li>
                <li><a href="/myCommentList">マイコメント</a></li>
            @else
                <li><a href="#">権限が不明です</a></li>
            @endif
        </ul>
    </div>
    <form method="GET" action="/logout" class="fixed-logout">
        <button type="submit" class="action-btn w-full">logout</button>
    </form>
</div>
