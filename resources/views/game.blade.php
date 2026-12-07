<!DOCTYPE html>
<html lang="zh-Hant">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>12 週冒險｜職訓局求職大冒險</title>

    <!-- Bootstrap 5 -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- Font Awesome 6 -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <!-- Google Fonts -->
    <link href="https://fonts.googleapis.com/css2?family=jf+open+huninn&display=swap" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Fira+Code:wght@400;600&display=swap" rel="stylesheet">

    <!-- 共用 CSS 與同學原版 P2 專屬 CSS -->
    <link rel="stylesheet" href="{{ asset('css/style.css') }}">
    <link rel="stylesheet" href="{{ asset('css/p2.css') }}">
</head>

<body>

    <div class="game-container container py-4">

        <!-- =========================================
             01｜HEADER：遊戲標題與冒險進度
        ========================================== -->
        <header class="game-header border rounded-3 p-3 mb-3">
            <div class="game-title-bar d-flex justify-content-between align-items-center gap-3">

                <!-- 左側：遊戲標題 (對齊 p2.html) -->
                <div class="game-logo">
                    <img src="{{ asset('images/icons/background-shield-clear.png') }}" alt="" class="panel-title-icon" aria-hidden="true">
                    <div class="game-logo-text">
                        <h1 class="mb-1">職訓局求職大冒險</h1>
                        <p class="game-title-en mb-0">CAREER SURVIVAL RPG</p>
                    </div>
                </div>

                <!-- 右側：目前冒險進度 -->
                <div class="adventure-header-status text-center">
                    <div class="game-week pixel-text">
                        WEEK <span id="current-week">{{ str_pad($player->current_week, 2, '0', STR_PAD_LEFT) }}</span> / 12
                    </div>
                    <div class="game-part pixel-text">
                        PART <span id="current-part">{{ $player->current_part ?? 1 }}</span> / 2
                    </div>
                </div>

            </div>

            <!-- 12 週進度條 -->
            <div class="adventure-progress mt-3">
                <div class="d-flex justify-content-between align-items-center mb-2">
                    <span class="adventure-progress-label">
                        <i class="fa-solid fa-flag panel-icon" aria-hidden="true"></i>
                        冒險進度
                    </span>
                    <span class="pixel-text">
                        <span id="progress-week">{{ str_pad($player->current_week, 2, '0', STR_PAD_LEFT) }}</span> / 12
                    </span>
                </div>
                <div class="progress">
                    @php
                    $completedParts = ($player->current_week - 1) * 2 + (($player->current_part ?? 1) - 1);
                    $progressPercent = ($completedParts / 24) * 100;
                    @endphp
                    <div id="adventure-progress-bar" class="progress-bar" role="progressbar" style="width: {{ $progressPercent }}%;"
                        aria-label="12 週冒險進度" aria-valuenow="{{ $completedParts }}" aria-valuemin="0" aria-valuemax="24">
                    </div>
                </div>
            </div>
        </header>


        <!-- =========================================
             02｜MAIN：P2 冒險事件主畫面
        ========================================== -->
        <main id="adventure-main" class="game-main adventure-main">
            <div class="row g-3 align-items-start">

                <!-- 左側：冒險日誌 (Git Log 整合) -->
                <div class="col-12 col-lg-3 order-3 order-lg-1">
                    <section class="panel adventure-log-panel border rounded-3 p-3">
                        <div class="panel-heading">
                            <h2 class="panel-title h5 mb-3">
                                <i class="fa-solid fa-scroll panel-icon" aria-hidden="true"></i>
                                冒險日誌
                            </h2>
                        </div>
                        <div id="adventure-log-list" class="adventure-log-list">
                            @if(isset($player->logs) && count($player->logs) > 0)
                            @foreach($player->logs as $index => $log)
                            <article class="adventure-log-item {{ $index === 0 ? 'active' : '' }}">
                                <button type="button" class="adventure-log-toggle" aria-expanded="{{ $index === 0 ? 'true' : 'false' }}">
                                    <span class="log-week pixel-text">WEEK {{ str_pad($log->week_number, 2, '0', STR_PAD_LEFT) }} · PART {{ $log->part_number }}</span>
                                    <span class="log-event-title">{{ $log->event_title }}</span>
                                    <span class="log-toggle-icon" aria-hidden="true">{{ $index === 0 ? '▲' : '▼' }}</span>
                                </button>
                                <div class="adventure-log-detail" {{ $index === 0 ? '' : 'hidden' }}>
                                    <p class="log-choice"><strong>我的選擇：</strong>{{ $log->chosen_option }}</p>
                                    <p class="log-result mb-0">
                                        <strong>數值結算：</strong>
                                        Code: {{ $log->code_power_delta >= 0 ? '+'.$log->code_power_delta : $log->code_power_delta }} |
                                        San: {{ $log->san_delta >= 0 ? '+'.$log->san_delta : $log->san_delta }} |
                                        Liver: {{ $log->liver_delta >= 0 ? '+'.$log->liver_delta : $log->liver_delta }}
                                    </p>
                                </div>
                            </article>
                            @endforeach
                            @else
                            <div id="adventure-log-empty" class="text-muted fst-italic small text-center py-3">尚無冒險紀錄，快展開第一場冒險吧！</div>
                            @endif
                        </div>
                    </section>
                </div>


                <!-- 中央：冒險事件面板 (米色羊皮紙風格) -->
                <div class="col-12 col-lg-6 order-1 order-lg-2">
                    <section class="panel adventure-event-panel border rounded-3 p-3">

                        <!-- 事件圖片：16:9 -->
                        <div class="event-image-area ratio ratio-16x9">
                            <img id="event-image" src="{{ asset('images/events/default.png') }}" alt="事件場景示意圖片" class="event-image img-fluid">
                        </div>

                        <!-- 事件敘事面板 -->
                        <div class="event-story-panel mt-3">
                            <div class="event-story-heading">
                                <h2 id="event-title" class="event-title h5 mb-2">
                                    {{ $currentEvent->title ?? '載入中...' }}
                                </h2>
                            </div>
                            <div class="event-story-divider" aria-hidden="true"></div>
                            <div id="typewriter-text" class="event-description">
                                <p>Initializing sprint environment...</p>
                            </div>
                        </div>

                        <!-- 事件選項區 -->
                        <div id="event-choice-area" class="event-choice-area mt-4">
                            <h3 class="event-choice-heading h6 mb-3">
                                <i class="fa-solid fa-diamond action-icon" aria-hidden="true"></i>
                                請選擇你的行動
                            </h3>
                            <div id="options-container" class="event-options d-grid gap-2">
                                @if(isset($currentEvent) && $currentEvent->options)
                                @foreach($currentEvent->options as $index => $opt)
                                <button type="button" class="event-option-btn option-btn" data-id="{{ $opt->id }}">
                                    <span class="option-letter pixel-text">{{ chr(65 + $index) }}</span>
                                    <span class="option-text">{{ $opt->content }}</span>
                                </button>
                                @endforeach
                                @endif
                            </div>

                            <!-- 常駐請假按鈕 -->
                            <div class="event-leave-area mt-3">
                                <button type="button" id="take-leave-btn" class="take-leave-btn" onclick="takeLeave()">
                                    <i class="fa-solid fa-bed" aria-hidden="true"></i>
                                    <span>請半天假 (消耗 4 小時出勤額度)</span>
                                </button>
                            </div>
                        </div>

                    </section>
                </div>


                <!-- 右側：玩家狀態 -->
                <div class="col-12 col-lg-3 order-2 order-lg-3">
                    <section class="panel adventure-status-panel border rounded-3 p-3">
                        <div class="panel-heading">
                            <h2 class="panel-title h5 mb-3">
                                <i class="fa-solid fa-user panel-icon" aria-hidden="true"></i>
                                玩家狀態
                            </h2>
                        </div>

                        <!-- 角色資訊 -->
                        <div class="adventure-player-info">
                            @php
                            $backgrounds = config('game.backgrounds', []);
                            $avatarFile = $backgrounds[$player->background_class]['avatar'] ?? $player->background_class;
                            $backgroundName = $backgrounds[$player->background_class]['name'] ?? $player->background_class;
                            @endphp
                            <div class="adventure-player-avatar">
                                <img id="adventure-player-image" src="{{ asset('images/characters/avatars/' . $avatarFile) }}" alt="目前玩家的角色頭像" class="img-fluid">
                            </div>
                            <div class="adventure-player-identity">
                                <h3 id="adventure-player-name" class="h6 mb-1">{{ $player->player_name }}</h3>
                                <!-- <p id="adventure-player-background" class="mb-0">{{ $player->background_class }}</p> -->
                                <!-- @php
                                $backgrounds = config('game.backgrounds', []);
                                $backgroundName = $backgrounds[$player->background_class]['name'] ?? $player->background_class;
                                @endphp -->

                                <p id="adventure-player-background" class="mb-0">{{ $backgroundName }}</p>
                            </div>
                        </div>

                        <!-- 四項數值 -->
                        <div class="adventure-status-list mt-4">
                            <!-- 程式力 -->
                            <div class="adventure-status-item">
                                <div class="status-heading d-flex justify-content-between mb-1">
                                    <span class="status-label">
                                        <i class="fa-solid fa-code stat-icon icon-program" aria-hidden="true"></i>
                                        程式力
                                    </span>
                                    <span class="status-value stat-wrapper">
                                        <span id="stat-code">{{ $player->code_power }}</span> / 100
                                    </span>
                                </div>
                                <div class="progress">
                                    <div id="adventure-program-bar" class="progress-bar program-bar" role="progressbar"
                                        style="width: {{ min(100, $player->code_power) }}%;" aria-label="程式力" aria-valuenow="{{ $player->code_power }}" aria-valuemin="0" aria-valuemax="100">
                                    </div>
                                </div>
                                <span id="program-change" class="status-change" aria-live="polite"></span>
                            </div>

                            <!-- 理智值 -->
                            <div class="adventure-status-item">
                                <div class="status-heading d-flex justify-content-between mb-1">
                                    <span class="status-label">
                                        <i class="fa-solid fa-brain stat-icon icon-sanity" aria-hidden="true"></i>
                                        理智值
                                    </span>
                                    <span class="status-value stat-wrapper">
                                        <span id="stat-san">{{ $player->san_value }}</span> / 100
                                    </span>
                                </div>
                                <div class="progress">
                                    <div id="adventure-sanity-bar" class="progress-bar sanity-bar" role="progressbar"
                                        style="width: {{ min(100, $player->san_value) }}%;" aria-label="理智值" aria-valuenow="{{ $player->san_value }}" aria-valuemin="0" aria-valuemax="100">
                                    </div>
                                </div>
                                <span id="sanity-change" class="status-change" aria-live="polite"></span>
                            </div>

                            <!-- 健康值 -->
                            <div class="adventure-status-item">
                                <div class="status-heading d-flex justify-content-between mb-1">
                                    <span class="status-label">
                                        <i class="fa-solid fa-heart-pulse stat-icon icon-health" aria-hidden="true"></i>
                                        健康值
                                    </span>
                                    <span class="status-value stat-wrapper">
                                        <span id="stat-liver">{{ $player->liver_health }}</span> / 100
                                    </span>
                                </div>
                                <div class="progress">
                                    <div id="adventure-health-bar" class="progress-bar health-bar" role="progressbar"
                                        style="width: {{ min(100, $player->liver_health) }}%;" aria-label="健康值" aria-valuenow="{{ $player->liver_health }}" aria-valuemin="0" aria-valuemax="100">
                                    </div>
                                </div>
                                <span id="health-change" class="status-change" aria-live="polite"></span>
                            </div>

                            <!-- 累積異常出勤時數 -->
                            <div class="adventure-status-item attendance-status-item">
                                <div class="status-heading d-flex justify-content-between mb-1">
                                    <span class="status-label">
                                        <i class="fa-solid fa-clipboard-list stat-icon icon-attendance"></i>
                                        累積異常出勤時數
                                    </span>
                                    <span class="status-value stat-wrapper">
                                        <span id="stat-attend">{{ $player->attendance_hours }}</span> / 24 小時
                                    </span>
                                </div>
                                <div class="progress">
                                    <div id="adventure-attendance-bar" class="progress-bar attendance-bar" role="progressbar"
                                        style="width: {{ ($player->attendance_hours / 24) * 100 }}%;" aria-label="累積異常出勤時數" aria-valuenow="{{ $player->attendance_hours }}" aria-valuemin="0" aria-valuemax="24">
                                    </div>
                                </div>
                                <span id="attendance-change" class="status-change" aria-live="polite"></span>
                            </div>

                        </div>
                    </section>
                </div>
            </div>
        </main>

        <!-- =========================================
             03｜FOOTER
        ========================================== -->
        <footer class="game-footer text-center py-4">
            <p class="pixel-text mb-1">CAREER SURVIVAL RPG © 2026</p>
            <p class="mb-0">12 週的冒險，才正要開始。</p>
        </footer>
    </div>

    <!-- JS 套件 -->
    <script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

    <!-- 關鍵：先讓 Laravel Blade 渲染變數並存入全域環境 -->
    <script>
        window.playerCode = "{{ $player->player_code }}";
    </script>

    <!-- 引入 P2 互動主程式 -->
    <script src="{{ asset('js/game.js') }}"></script>
</body>

</html>