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

        <!-- 主面板：事件列表 -->
        <div class="panel">
            <div class="panel-title">
                <span><i class="fa-solid fa-list-check"></i> 事件題庫清單 (Events Management)</span>
                <a href="{{ route('admin.events.create') }}" class="pixel-btn">
                    <i class="fa-solid fa-plus"></i> 新增事件
                </a>
            </div>

            <!-- 跨頁全域篩選表單 -->
            <form method="GET" action="{{ route('admin.events.index') }}" class="filter-bar" id="filterForm">
                <label>
                    事件類型：
                    <select name="event_type" onchange="this.form.submit()">
                        <option value="">全部類型</option>
                        <option value="main" {{ request('event_type') == 'main' ? 'selected' : '' }}>main (主線)</option>
                        <option value="random" {{ request('event_type') == 'random' ? 'selected' : '' }}>random (隨機)</option>
                        <option value="rescue" {{ request('event_type') == 'rescue' ? 'selected' : '' }}>rescue (救援)</option>
                        <option value="recruitment" {{ request('event_type') == 'recruitment' ? 'selected' : '' }}>recruitment (隱藏招募)</option>
                    </select>
                </label>

                <label>
                    觸發週數：
                    <select name="trigger_week" onchange="this.form.submit()">
                        <option value="">全部週數</option>
                        @foreach ($allWeeks as $week)
                        <option value="{{ $week }}" {{ request('trigger_week') == $week ? 'selected' : '' }}>第 {{ $week }} 週</option>
                        @endforeach
                    </select>
                </label>

                <label>
                    所屬階段：
                    <select name="phase" onchange="this.form.submit()">
                        <option value="">全部階段</option>
                        @foreach ($allPhases as $phase)
                        <option value="{{ $phase }}" {{ request('phase') == $phase ? 'selected' : '' }}>{{ $phase }}</option>
                        @endforeach
                    </select>
                </label>

                <!-- 重設按鈕：直接導回乾淨的 index 路由 -->
                <a href="{{ route('admin.events.index') }}" class="pixel-btn pixel-btn-secondary" style="padding: 5px 12px; font-size: 0.85rem; text-decoration: none;">
                    <i class="fa-solid fa-rotate-right"></i> 重設篩選
                </a>
            </form>
        </div>

        <!-- 題庫列表表格 -->
        <div class="table-responsive">
            <table class="table">
                <thead>
                    <tr>
                        <!-- ID、類型、週數等固定內容：給予合適的固定寬度，並禁止換行 -->
                        <th style="width: 70px; white-space: nowrap;">ID</th>
                        <th style="width: 160px;">事件標題</th>

                        <!-- 內容描述摘要：讓它吃剩下的彈性空間，並設定最大寬度防止擠壓 -->
                        <th style="width: 40%; min-width: 250px;">內容描述摘要</th>

                        <th style="width: 110px; text-align: center; white-space: nowrap;">類型</th>
                        <th style="width: 90px; text-align: center; white-space: nowrap;">主線週數</th>
                        <th style="width: 90px; text-align: center; white-space: nowrap;">隨機階段</th>
                        <th style="width: 120px; text-align: center; white-space: nowrap;">基本選項檢核</th>
                        <th style="width: 130px; text-align: center; white-space: nowrap;">操作</th>
                    </tr>
                </thead>
                <tbody id="eventTableBody">
                    @if (!empty($events) && count($events) > 0)
                    @foreach($events as $data)
                    @php
                    // 計算基本選項數 (required_class 為空的數量)
                    $baseOptionsCount = $data->options->whereNull('required_class')->count();
                    //對應的樣式標籤
                    $typeClass = match($data->event_type) {
                    'main' => 'badge-main',
                    'rescue' => 'badge-rescue',
                    'recruitment' => 'badge-recruitment',
                    default => 'badge-random'
                    };
                    @endphp
                    <tr class="event-row"
                        data-event-type="{{ $data->event_type }}"
                        data-trigger-week="{{ $data->trigger_week ?? '' }}"
                        data-phase="{{ $data->phase ?? '' }}">
                        <td style="font-family: var(--font-pixel);">#{{ $data->id }}</td>
                        <td style="color: var(--gold-light); font-weight: 400;">{{ $data->title }}</td>
                        <td title="{{ $data->description }}">
                            {{ Str::limit($data->description, 100) }}
                        </td>
                        <td style="text-align: center;">
                            <span class="badge-type {{ $typeClass }}">{{ $data->event_type }}</span>
                        </td>
                        <td style="text-align: center;">{{ $data->trigger_week ?? '-' }}</td>
                        <td style="text-align: center;">{{ $data->phase ?? '-' }}</td>
                        <td style="text-align: center;">
                            @if($baseOptionsCount >= 2)
                            <span class="health-badge-ok" title="基本選項數符合規範 (>=2)"><i class="fa-solid fa-circle-check"></i> {{ $baseOptionsCount }} 題</span>
                            @else
                            <span class="health-badge-warn" title="警告：基本選項數小於 2，可能造成遊戲死鎖！"><i class="fa-solid fa-triangle-exclamation"></i> {{ $baseOptionsCount }} 題</span>
                            @endif
                        </td>
                        <td style="text-align: center;">
                            <div class="d-flex justify-content-center gap-2">
                                <a href="{{ route('admin.events.edit', $data->id) }}" class="pixel-btn pixel-btn-secondary" style="padding: 3px 8px; font-size: 0.8rem;" title="編輯">
                                    <i class="fa-solid fa-pen-to-square"></i>
                                </a>
                                <!-- 刪除 (SoftDelete) 表單 -->
                                <form action="{{ route('admin.events.destroy', $data->id) }}" method="POST" onsubmit="return confirm('確定要將此事件刪除嗎？');">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="pixel-btn pixel-btn-danger" style="padding: 8px 9px; font-size: 0.8rem;" title="停用/刪除">
                                        <i class="fa-solid fa-trash"></i>
                                    </button>
                                </form>
                            </div>
                        </td>
                    </tr>
                    @endforeach
                    <!-- 前端篩選無符合資料時顯示 -->
                    <tr id="noFilterMatchRow" style="display: none;">
                        <td colspan="8" style="text-align: center; padding: 30px; color: var(--text-muted);">
                            <i class="fa-solid fa-magnifying-glass fa-2x mb-2"></i>
                            <p class="mb-0">找不到符合篩選條件的事件資料</p>
                        </td>
                    </tr>
                    @else
                    <tr>
                        <td colspan="8" style="text-align: center; padding: 30px; color: var(--text-muted);">
                            <i class="fa-solid fa-box-open fa-2x mb-2"></i>
                            <p class="mb-0">目前資料庫中尚無任何事件紀錄</p>
                        </td>
                    </tr>
                    @endif
                </tbody>
            </table>
        </div>

        <!-- 自訂 RPG 風格分頁列 -->
        @if ($events->hasPages())
        <div class="d-flex justify-content-between align-items-center mt-3 px-2">
            <!-- 左側：中文筆數統計 -->
            <div style="color: var(--text-muted); font-size: 0.9rem;">
                目前顯示第 {{ $events->firstItem() ?? 0 }} 至 {{ $events->lastItem() ?? 0 }} 筆，共 {{ $events->total() }} 筆題庫
            </div>

            <!-- 右側：自訂分頁按鈕 -->
            <nav>
                <ul class="pagination mb-0" style="gap: 4px;">

                    {{-- 上一頁按鈕 --}}
                    @if ($events->onFirstPage())
                    <li class="page-item disabled">
                        <span class="page-link" style="background: var(--bg-deep); color: var(--text-muted); border-color: var(--border-dark);">上一頁</span>
                    </li>
                    @else
                    <li class="page-item">
                        <a class="page-link" href="{{ $events->previousPageUrl() }}" style="background: var(--panel-dark); color: var(--gold-light); border-color: var(--border-main);">上一頁</a>
                    </li>
                    @endif

                    {{-- 頁碼數字按鈕 --}}
                    @foreach ($events->getUrlRange(1, $events->lastPage()) as $page => $url)
                    @if ($page == $events->currentPage())
                    <li class="page-item active">
                        <span class="page-link" style="background: var(--gold-main); color: var(--text-dark); border-color: var(--gold-light); font-weight: 600;">{{ $page }}</span>
                    </li>
                    @else
                    <li class="page-item">
                        <a class="page-link" href="{{ $url }}" style="background: var(--panel-dark); color: var(--gold-light); border-color: var(--border-main);">{{ $page }}</a>
                    </li>
                    @endif
                    @endforeach

                    {{-- 下一頁按鈕 --}}
                    @if ($events->hasMorePages())
                    <li class="page-item">
                        <a class="page-link" href="{{ $events->nextPageUrl() }}" style="background: var(--panel-dark); color: var(--gold-light); border-color: var(--border-main);">下一頁</a>
                    </li>
                    @else
                    <li class="page-item disabled">
                        <span class="page-link" style="background: var(--bg-deep); color: var(--text-muted); border-color: var(--border-dark);">下一頁</span>
                    </li>
                    @endif

                </ul>
            </nav>
        </div>
        @endif
    </div>

</body>

</html>