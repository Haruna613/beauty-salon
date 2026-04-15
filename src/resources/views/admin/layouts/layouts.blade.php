<!DOCTYPE html>
<html lang="ja">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'chouchou管理画面')</title>
    <!-- 全画面共通のCSS -->
    <link rel="stylesheet" href="{{ asset('css/admin/layouts/layouts.css') }}">
    @stack('css')
</head>
<body>
    <header>
        <div class="menu-btn" onclick="toggleSidebar()">
            <span></span><span></span><span></span>
        </div>
        <h1 class="logo">chouchou</h1>
    </header>

    <div id="sidebar" class="sidebar">
        <div class="close-btn" onclick="toggleSidebar()">&times;</div>
        <nav class="sidebar-nav">
            <ul class="menu-list">
                <li><a href="{{ route('admin.top') }}">予約管理</a></li>
                <li><a href="{{ route('admin.customers.customer') }}">顧客管理</a></li>
                <li class="has-child">
                    <a href="javascript:void(0)" onclick="toggleSubmenu('post-menu')" class="menu-item-flex">
                        <span>投稿管理</span><span class="arrow-icon">▼</span>
                    </a>
                    <ul id="post-menu" class="submenu">
                        <li><a href="{{ route('admin.news.index') }}">ニュース</a></li>
                        <li><a href="{{ route('admin.blog.index') }}">ブログ</a></li>
                        <li><a href="{{ route('admin.hair-style.index') }}">スタイル</a></li>
                    </ul>
                </li>
                <li class="has-child">
                    <a href="javascript:void(0)" onclick="toggleSubmenu('shop-menu')" class="menu-item-flex">
                        <span>店舗設定 </span><span class="arrow-icon">▼</span>
                    </a>
                    <ul id="shop-menu" class="submenu">
                        <li><a href="{{ route('admin.menu.index') }}">メニュー</a></li>
                        <li><a href="{{ route('admin.coupon.index') }}">クーポン</a></li>
                        <li><a href="{{ route('admin.staff.index') }}">スタッフ</a></li>
                        <li><a href="{{ route('admin.item.index') }}">商品</a></li>
                        <li><a href="{{ route('admin.shop-detail.index') }}">店舗情報</a></li>
                    </ul>
                </li>
            </ul>
            <ul class="logout-list">
                <li class="logout-item">
                    <form method="POST" action="{{ route('logout') }}">
                        @csrf
                        <button type="submit">ログアウト</button>
                    </form>
                </li>
            </ul>
        </nav>
    </div>

    <div id="overlay" class="overlay" onclick="toggleSidebar()"></div>

    <!-- ここに各ページの内容が入る -->
    @yield('content')

    <!-- 共通JavaScript -->
    <script>
        function toggleSidebar() {
            document.getElementById('sidebar').classList.toggle('active');
            document.getElementById('overlay').classList.toggle('active');
        }
        function toggleSubmenu(id) {
            const submenu = document.getElementById(id);
            const parent = submenu.parentElement;
            if (submenu.style.display === "block") {
                submenu.style.display = "none";
                parent.classList.remove('open');
            } else {
                submenu.style.display = "block";
                parent.classList.add('open');
            }
        }
    </script>
    @stack('scripts')
</body>
</html>
