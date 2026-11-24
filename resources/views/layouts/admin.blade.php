<!DOCTYPE html>
<html lang="zh-Hant">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>職訓局求職大冒險｜事件管理後台</title>

    <link rel="stylesheet" href="{{ asset('css/bootstrap.bundle.min.css') }}">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
    <link rel="stylesheet" href="{{ asset('css/admin.css') }}">

</head>

<body>
    <div class="admin-container">
        <!-- 後台 Header -->
        <header class="game-header">
            <div class="game-logo">
                <h1>🔧 職訓局求職大冒險｜事件題庫後台管理</h1>
            </div>
            <div>
                <a href="{{ url('/') }}" class="pixel-btn pixel-btn-secondary" target="_blank">
                    <i class="fa-solid fa-gamepad"></i> 回到前台遊戲
                </a>
            </div>
        </header>
        {{-- 主內容區塊 (Main Content) --}}
        <main class="flex-grow-1 py-4">
            @yield('content')
        </main>
    </div>

    {{-- jQuery (必須在 Bootstrap JS 之前載入) --}}
    <script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>
    {{-- Bootstrap 5 JS Bundle --}}
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    {{-- 自定義後台 JS (包含我們剛寫好的動態選項 jQuery 邏輯) --}}
    <script src="{{ asset('js/admin.js') }}"></script>
    
    @yield('scripts')

</body>

</html>