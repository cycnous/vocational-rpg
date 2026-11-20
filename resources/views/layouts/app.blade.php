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
            --cyber-bg: #0d1117;
            /* 終端機深色背景 */
            --cyber-card: #161b22;
            /* Notion 風格深色卡片 */
            --cyber-border: #30363d;
            /* 科技感外框線 */
            --cyber-text: #c9d1d9;
            /* 標準文字灰白 */
            --terminal-green: #3fb950;
            /* 終端機成功綠字 */
            --terminal-cyan: #58a6ff;
            /* 終端機藍色高亮 */
            --terminal-amber: #d29922;
            /* 警告黃橘色 */
        }

        body {
            background-color: var(--cyber-bg) !important;
            color: var(--cyber-text) !important;
        }

        /* Cyberpunk Notion 卡片 */
        .cyber-card {
            background-color: var(--cyber-card) !important;
            border: 1px solid var(--cyber-border) !important;
            border-radius: 10px;
            box-shadow: 0 4px 20px rgba(0, 0, 0, 0.4);
        }

        /* 終端機 Git Log 終端區塊 */
        .terminal-sidebar {
            background-color: #090d12;
            border: 1px solid var(--cyber-border);
            border-radius: 8px;
            font-family: 'Fira Code', monospace;
            font-size: 0.85rem;
            color: var(--terminal-green);
            max-height: 450px;
            overflow-y: auto;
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
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    @yield('scripts')
</body>

</html>