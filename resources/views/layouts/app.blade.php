<!DOCTYPE html>
<html lang="zh-Hant">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>職訓局求職大冒險｜Career Survival RPG</title>
    <!-- Bootstrap 5 -->
    <link rel="stylesheet" href="{{ asset('css/bootstrap.bundle.min.css') }}">
    <link rel="stylesheet" href="{{ asset('css/style.css') }}">
    @yield('styles');
</head>

<body>
    <div class="game-container container py-4">
        <!-- =========================================
             HEADER｜遊戲標題
        ========================================== -->
        <header class="game-header border rounded-3 p-3 mb-3">
            <div class="game-title-bar d-flex justify-content-between align-items-center gap-3">
                <!-- 左側：主標題與英文副標題 -->
                <div class="game-logo">
                    <img src="{{ asset('images/icons/background-shield-clear.png') }}" alt="" class="panel-title-icon"
                        aria-hidden="true">
                    <div class="game-logo-text">
                        <h1 class="mb-1">職訓局求職大冒險</h1>
                        <p class="game-title-en mb-0">CAREER SURVIVAL RPG</p>
                    </div>
                </div>

                <!-- 右側：系統狀態與排行榜 -->
                <div class="header-actions">
                    <!-- 系統狀態 -->
                    <div class="system-status">
                        <span class="pixel-text">SYSTEM READY</span>
                    </div>
                    <!-- 排行榜按鈕 -->
                    <a href="{{ route('game.codex') }}" class="ranking-btn pixel-text">
                        <span class="ranking-btn-icon" aria-hidden="true">🏆</span>
                        <span>排行榜</span>
                    </a>
                </div>
            </div>
        </header>

        <!-- 內容主體區塊 -->
        <main class="py-4 flex-grow-1 d-flex align-items-center">
            <div class="container w-100">
                @yield('content')
            </div>
        </main>

        <!-- 全站共用 Footer -->
        <footer class="game-footer text-center py-4">
            <p class="pixel-text mb-1">CAREER SURVIVAL RPG © 2026</p>
            <p class="mb-0">職訓局生活即將開始，祝你好運！</p>
        </footer>

        <script>
            window.APP_ASSET_BASE = "{{ asset('') }}";
        </script>

        <!-- Bootstrap 5 -->
        <script src="{{ asset('js/bootstrap.min.js') }}"></script>

        <!-- jQuery -->
        <script src="{{ asset('js/jquery-4.0.0.js') }}"></script>

        <!-- 遊戲互動 -->
        <script src="{{ asset('js/main.js') }}"></script>
        @yield('scripts')
</body>

</html>