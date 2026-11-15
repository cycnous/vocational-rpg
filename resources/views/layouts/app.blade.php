<!DOCTYPE html>
<html lang="zh-TW">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>{{ config('app.name', '職訓局求職大冒險') }}</title>

    <!-- 引入 Google Fonts (思源黑體) -->
    <link href="https://fonts.googleapis.com/css2?family=Noto+Sans+TC:wght@400;500;700&display=swap" rel="stylesheet">

    <!-- Bootstrap 5 CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">

    <!-- FontAwesome 6 圖示 -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">

    <!-- 全站統一的設計風格 (Design System) -->
    <style>
        :root {
            --bg-main: #FAF7F2;
            /* 溫暖米色背景 (對應 MORANDI 暖色) */
            --paper-border: #E6DFD5;
            /* 紙張/卡片邊框色 */
            --primary-morandi: #3B7A87;
            /* 莫蘭迪藍綠色 (主色調) */
            --primary-hover: #306571;
            /* 主色調 Hover */
            --text-main: #2C3E50;
            /* 文字主色 */
            --card-bg: #FFFFFF;
            /* 卡片背景白 */
        }

        body {
            background-color: var(--bg-main);
            color: var(--text-main);
            font-family: 'Noto Sans TC', sans-serif;
            min-height: 100vh;
            display: flex;
            flex-direction: column;
            justify-content: space-between;
        }

        /* 統一卡片與容器質感 (紙張陰影與圓角) */
        .card,
        .notebook-container {
            background-color: var(--card-bg);
            border: 1px solid var(--paper-border) !important;
            box-shadow: 0 8px 24px rgba(0, 0, 0, 0.05);
            border-radius: 12px;
        }

        /* 統一按鈕風格 (符合莫蘭迪色系) */
        .btn-primary {
            background-color: var(--primary-morandi);
            border-color: var(--primary-morandi);
        }

        .btn-primary:hover {
            background-color: var(--primary-hover);
            border-color: var(--primary-hover);
        }

        /* 統一導覽列風格 */
        .navbar {
            background-color: var(--card-bg);
            border-bottom: 1px solid var(--paper-border);
        }

        /* 讓各頁面可以自由擴充專屬樣式 */
        @yield('styles');
    </style>
</head>

<body>

    <!-- 頂部導覽列（全站共用） -->
    <nav class="navbar navbar-expand-lg navbar-light shadow-sm">
        <div class="container">
            <a class="navbar-brand fw-bold text-dark" href="/">
                <i class="fa-solid fa-graduation-cap text-primary"></i> 職訓局求職大冒險
            </a>
            <div class="d-flex gap-3">
                <a href="{{ route('game.codex') }}" class="btn btn-sm btn-outline-secondary">
                    <i class="fa-solid fa-trophy"></i> 排行榜與圖鑑
                </a>
            </div>
        </div>
    </nav>

    <!-- 內容主體區塊 -->
    <main class="py-4 flex-grow-1 d-flex align-items-center">
        <div class="container w-100">
            @yield('content')
        </div>
    </main>

    <!-- 全站共用 Footer -->
    <footer class="text-center py-3 text-muted small border-top bg-white">
        &copy; 2026 職訓局求職大冒險 All Rights Reserved. 祝各位學員順利結訓就業！
    </footer>

    <!-- Bootstrap 5 JS Bundle -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    @yield('scripts')
</body>

</html>