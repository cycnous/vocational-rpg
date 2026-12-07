<!DOCTYPE html>
<html lang="zh-Hant">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>冒險圖鑑｜職訓局求職大冒險</title>

    <!-- Bootstrap 5 -->
    <link rel="stylesheet" href="{{ asset('css/bootstrap.bundle.min.css') }}">

    <!-- Font Awesome -->
    <link rel="stylesheet" href="{{ asset('css/all.min.css') }}">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">

    <!-- 全站共用樣式 -->
    <link rel="stylesheet" href="{{ asset('css/style.css') }}">

    <!-- P4 專屬樣式 -->
    <link rel="stylesheet" href="{{ asset('css/p4.css') }}">
</head>

<body>
    @php
    $fallbackBgNames = [
    'graduate' => '優化畢業生',
    'laid_off' => '優化畢業生',
    'beginner' => '轉職初心勇者',
    'fresh_grad' => '轉職初心勇者',
    'survivor' => '輪班星人倖存者',
    'veteran' => '滿級重練大佬',
    ];

    $resolveBgName = function (?string $bgKey) use ($fallbackBgNames): string {
    $key = $bgKey ?: 'graduate';
    $fromConfig = config("game.backgrounds.{$key}.name");
    if (!empty($fromConfig)) {
    return preg_replace('/^【|】$/u', '', $fromConfig);
    }
    return $fallbackBgNames[$key] ?? $key;
    };

    $resolveAvatarFile = function (?string $bgKey): string {
    $key = $bgKey ?: 'graduate';
    return config("game.backgrounds.{$key}.avatar") ?? ($key . '.png');
    };

    $badgeByCode = [
    'true' => 'S.png',
    'normal' => 'A.png',
    'meme' => 'C.png',
    'bad_liver' => 'health.png',
    'bad_san' => 'sanity.png',
    'bad_attendance' => 'attendance.png',
    'secret' => 'hidden.png',
    ];

    $resolveBadgeFile = function ($ending) use ($badgeByCode): string {
    if (!empty($ending->file ?? null)) {
    return $ending->file;
    }
    $code = $ending->record_code ?? 'true';
    return $badgeByCode[$code] ?? 'S.png';
    };

    $rankColors = ['#E5C77C', '#C0CADB', '#C99168'];
    $rankBgs = ['#40372D', '#303A50', '#403139'];
    $podiumIndices = [1, 0, 2]; // 第二名、第一名、第三名

    $catCounts = $categoryCounts ?? collect();
    $pCounts = $phaseCounts ?? collect();

    $categoryConfig = [
    'random' => [
    'title' => '一般事件',
    'en' => 'RANDOM',
    'icon' => 'dice',
    'color' => '#8AB4DD',
    'count' => (int) ($catCounts['random'] ?? 0),
    ],
    'main' => [
    'title' => '主線事件',
    'en' => 'MAIN QUEST',
    'icon' => 'scroll',
    'color' => '#E5C77C',
    'count' => (int) ($catCounts['main'] ?? 0),
    ],
    'rescue' => [
    'title' => '救援事件',
    'en' => 'RESCUE',
    'icon' => 'kit-medical',
    'color' => '#85B69E',
    'count' => (int) ($catCounts['rescue'] ?? 0),
    ],
    'secret' => [
    'title' => '隱藏事件',
    'en' => 'HIDDEN',
    'icon' => 'star',
    'color' => '#A18BC7',
    'count' => (int) ($catCounts['secret'] ?? 0),
    ],
    ];

    $totalEventSum = collect($categoryConfig)->sum('count');
    $activeCategoryTypesCount = collect($categoryConfig)->where('count', '>', 0)->count();

    $stageConfig = [
    [
    'title' => '新手適應期',
    'week' => 'WEEK 01–04',
    'icon' => 'seedling',
    'color' => '#85B69E',
    'count' => (int) ($pCounts['early'] ?? 0),
    ],
    [
    'title' => '專案修羅場',
    'week' => 'WEEK 05–09',
    'icon' => 'laptop-code',
    'color' => '#8AB4DD',
    'count' => (int) ($pCounts['midterm'] ?? 0),
    ],
    [
    'title' => '求職地獄週',
    'week' => 'WEEK 10–12',
    'icon' => 'flag',
    'color' => '#A18BC7',
    'count' => (int) ($pCounts['late'] ?? 0),
    ],
    ];
    @endphp

    <div class="game-container container py-4 p4-page">

        <!-- ========================================
             01. 共用遊戲標題列
        ========================================= -->
        <header class="game-header p-3 mb-3">
            <div class="game-title-bar d-flex align-items-center justify-content-between">
                <div class="game-logo">
                    <img src="{{ asset('images/icons/background-shield-clear.png') }}" class="panel-title-icon" alt="遊戲盾牌">
                    <div class="game-logo-text">
                        <h1>職訓局求職大冒險</h1>
                        <p class="game-title-en">CAREER SURVIVAL RPG</p>
                    </div>
                </div>

                <div class="header-actions">
                    <div class="system-status">SYSTEM RANKING</div>
                    <a href="{{ url('/') }}" class="ranking-btn">
                        <i class="fa-solid fa-house"></i>
                        返回大廳
                    </a>
                </div>
            </div>
        </header>

        <!-- ========================================
             02. 功能導覽頁籤
        ========================================= -->
        <nav class="p4-navigation">
            <ul class="nav nav-tabs p4-tabs" id="p4Tabs" role="tablist">
                <li class="nav-item">
                    <button type="button" class="nav-link active" id="ranking-tab" data-bs-toggle="tab" data-bs-target="#ranking-pane" role="tab" aria-controls="ranking-pane" aria-selected="true">
                        <i class="fa-solid fa-trophy"></i>
                        生存排行榜
                    </button>
                </li>
                <li class="nav-item">
                    <button type="button" class="nav-link" id="events-tab" data-bs-toggle="tab" data-bs-target="#events-pane" role="tab" aria-controls="events-pane" aria-selected="false">
                        <i class="fa-solid fa-book-open"></i>
                        事件圖鑑
                    </button>
                </li>
                <li class="nav-item">
                    <button type="button" class="nav-link" id="endings-tab" data-bs-toggle="tab" data-bs-target="#endings-pane" role="tab" aria-controls="endings-pane" aria-selected="false">
                        <i class="fa-solid fa-shield"></i>
                        結局圖鑑
                    </button>
                </li>
            </ul>
        </nav>

        <!-- ========================================
             03. 主要內容區域
        ========================================= -->
        <main class="tab-content" id="p4TabContent">

            <!-- ========================================
                 04. 生存排行榜
            ========================================= -->
            <div class="tab-pane fade show active" id="ranking-pane" role="tabpanel" aria-labelledby="ranking-tab">

                <!-- 04-1. 榮耀冒險者 -->
                <section class="p4-panel">
                    <h2 class="p4-panel-title">
                        <i class="fa-solid fa-crown"></i>
                        榮耀冒險者
                    </h2>
                    <div class="row g-3 align-items-end" id="rankingPodium">
                        @foreach($podiumIndices as $podiumPos)
                        @if(isset($topPlayers[$podiumPos]))
                        @php
                        $index = $podiumPos;
                        $player = $topPlayers[$index];
                        $isFirst = $index === 0;
                        $rankIcon = $isFirst ? 'crown' : 'medal';
                        $rankNumber = str_pad($index + 1, 2, '0', STR_PAD_LEFT);
                        $bgKey = $player->background_class ?? 'graduate';
                        $bgClassName = $resolveBgName($bgKey);
                        $avatarFile = $resolveAvatarFile($bgKey);
                        $badgeFile = $player->ending ? $resolveBadgeFile($player->ending) : 'S.png';
                        @endphp
                        <div class="col-12 col-md-4 {{ $isFirst ? 'podium-first' : '' }}">
                            <article class="p4-themed p4-podium-card {{ $isFirst ? 'first' : '' }}" style="--accent: {{ $rankColors[$index] }}; --surface: {{ $rankBgs[$index] }};">
                                <div class="p4-rank">
                                    <i class="fa-solid fa-{{ $rankIcon }}" aria-hidden="true"></i>
                                    {{ $rankNumber }}
                                </div>
                                <img class="p4-avatar" src="{{ asset('images/characters/avatars/' . $avatarFile) }}" alt="{{ $bgClassName }}">
                                <h3>{{ $player->player_name }}</h3>
                                <small>{{ $bgClassName }}</small>
                                <div class="p4-podium-ending" style="--accent: {{ $player->ending->color ?? '#E5C77C' }}">
                                    <img src="{{ asset('images/badge/' . $badgeFile) }}" alt="結局徽章">
                                    {{ $player->ending->title ?? '未知結局' }}
                                </div>
                                <div class="p4-podium-stats">
                                    <div class="stat-code">
                                        <i class="fa-solid fa-code" aria-hidden="true"></i>
                                        <small>程式力</small>
                                        <strong>{{ $player->final_code_power }}</strong>
                                    </div>
                                    <div>
                                        <i class="fa-solid fa-calendar-days" aria-hidden="true"></i>
                                        <small>存活週數</small>
                                        <strong>{{ $player->final_week }}</strong>
                                    </div>
                                </div>
                            </article>
                        </div>
                        @endif
                        @endforeach
                    </div>
                </section>

                <!-- 04-2. 完整排行榜 -->
                <section class="p4-panel">
                    <h2 class="p4-panel-title">
                        <i class="fa-solid fa-trophy"></i>
                        職訓英雄榜 TOP 20
                    </h2>
                    <p class="p4-rule">
                        <i class="fa-solid fa-arrow-down-wide-short"></i>
                        排序依據：程式力 → 健康值 → 理智值 → 出勤時數 → 達成先後
                    </p>

                    <div class="table-responsive">
                        <table class="table p4-ranking-table">
                            <colgroup>
                                <col class="col-rank">
                                <col class="col-player">
                                <col class="col-week">
                                <col class="col-code">
                                <col class="col-san">
                                <col class="col-health">
                                <col class="col-attendance">
                                <col class="col-ending">
                                <col class="col-time">
                            </colgroup>
                            <thead>
                                <tr>
                                    <th scope="col">排名</th>
                                    <th scope="col">冒險者／背景身分</th>
                                    <th scope="col"><i class="fa-solid fa-calendar-days"></i> 週次</th>
                                    <th scope="col" class="stat-code"><i class="fa-solid fa-code"></i> 程式力</th>
                                    <th scope="col" class="stat-san"><i class="fa-solid fa-brain"></i> 理智值</th>
                                    <th scope="col" class="stat-health"><i class="fa-solid fa-heart-pulse"></i> 健康值</th>
                                    <th scope="col" class="stat-attendance"><i class="fa-solid fa-clipboard-list"></i> 出勤紅線</th>
                                    <th scope="col">結局</th>
                                    <th scope="col">完成時間</th>
                                </tr>
                            </thead>
                            <tbody id="rankingTableBody">
                                @forelse($topPlayers as $index => $player)
                                @php
                                $rankNumber = str_pad($index + 1, 2, '0', STR_PAD_LEFT);
                                $rowColor = $rankBgs[$index] ?? '#292E49';
                                $accentColor = $rankColors[$index] ?? '#B6B9CD';
                                $bgKey = $player->background_class ?? 'graduate';
                                $bgClassName = $resolveBgName($bgKey);
                                $avatarFile = $resolveAvatarFile($bgKey);
                                $badgeFile = $player->ending ? $resolveBadgeFile($player->ending) : 'S.png';
                                @endphp
                                <tr style="--row: {{ $rowColor }}; --accent: {{ $accentColor }};">
                                    <td>
                                        @if($index < 3)
                                            <i class="fa-solid fa-{{ $index === 0 ? 'crown' : 'medal' }}" aria-hidden="true"></i>
                                            @endif
                                            <strong>{{ $rankNumber }}</strong>
                                    </td>
                                    <td>
                                        <div class="p4-table-player">
                                            <img src="{{ asset('images/characters/avatars/' . $avatarFile) }}" alt="">
                                            <div>
                                                {{ $player->player_name }}
                                                <small>{{ $bgClassName }}</small>
                                            </div>
                                        </div>
                                    </td>
                                    <td><strong>{{ $player->final_week }}</strong></td>
                                    <td class="stat-code"><strong>{{ $player->final_code_power }}</strong></td>
                                    <td class="stat-san"><strong>{{ $player->final_san_value ?? '-' }}</strong></td>
                                    <td class="stat-health"><strong>{{ $player->final_liver_health ?? '-' }}</strong></td>
                                    <td class="stat-attendance"><strong>{{ $player->attendance_hours }}h</strong></td>
                                    <td>
                                        <div class="p4-table-ending">
                                            <img class="p4-table-badge" src="{{ asset('images/badge/' . $badgeFile) }}" alt="">
                                            <span class="p4-table-ending-title">{{ $player->ending->title ?? '未知結局' }}</span>
                                        </div>
                                    </td>
                                    <td>
                                        {{ $player->finished_at ? $player->finished_at->format('m/d') : '-' }}
                                        <small>{{ $player->finished_at ? $player->finished_at->format('H:i') : '-' }}</small>
                                    </td>
                                </tr>
                                @empty
                                <tr>
                                    <td colspan="9">目前尚無冒險紀錄</td>
                                </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                </section>
            </div>

            <!-- ========================================
                 05. 事件圖鑑
            ========================================= -->
            <div class="tab-pane fade" id="events-pane" role="tabpanel" aria-labelledby="events-tab">
                <div class="row g-3">
                    <div class="col-12 col-lg-3">
                        <aside class="p4-panel">
                            <h2 class="p4-panel-title">
                                <i class="fa-solid fa-layer-group"></i>
                                事件分類
                            </h2>
                            <div id="eventCategories" class="p4-category-list">
                                @foreach($categoryConfig as $catKey => $catInfo)
                                <button type="button" class="p4-category-btn" data-category="{{ $catKey }}" aria-pressed="false" style="--accent: {{ $catInfo['color'] }}">
                                    <i class="fa-solid fa-{{ $catInfo['icon'] }}" aria-hidden="true"></i>
                                    <span>
                                        {{ $catInfo['title'] }}
                                        <small>{{ $catInfo['en'] }}</small>
                                    </span>
                                    <strong>{{ $catInfo['count'] }}</strong>
                                </button>
                                @endforeach
                            </div>

                            <div class="p4-total">
                                事件圖鑑總數
                                <strong id="totalEventCount">{{ $totalEventSum }}</strong>
                                <small>TOTAL EVENTS</small>
                            </div>
                        </aside>

                        <aside class="p4-panel">
                            <h2 class="p4-panel-title">
                                <i class="fa-solid fa-map"></i>
                                冒險階段
                            </h2>
                            <div id="adventurePhases">
                                @foreach($stageConfig as $stage)
                                <div class="p4-stage" style="--accent: {{ $stage['color'] }}">
                                    <div class="p4-stage-head">
                                        <div class="p4-stage-icon"><i class="fa-solid fa-{{ $stage['icon'] }}" aria-hidden="true"></i></div>
                                        <div class="p4-stage-info">
                                            <span>{{ $stage['title'] }}</span>
                                            <small>{{ $stage['week'] }}</small>
                                        </div>
                                    </div>
                                    <div class="p4-stage-count">
                                        <span>一般事件</span>
                                        <strong>{{ $stage['count'] }}<small>題</small></strong>
                                    </div>
                                </div>
                                @endforeach
                            </div>
                            <small class="p4-note">十二週・三個冒險階段</small>
                        </aside>
                    </div>

                    <div class="col-12 col-lg-9">
                        <section class="p4-panel">
                            <div class="p4-archive-banner">
                                <i class="fa-solid fa-book-open p4-archive-watermark" aria-hidden="true"></i>
                                <div class="p4-archive-heading">
                                    <div class="p4-book">
                                        <i class="fa-solid fa-book-open" aria-hidden="true"></i>
                                    </div>
                                    <div class="p4-archive-info">
                                        <h2>冒險事件紀錄</h2>
                                        <small>ADVENTURE EVENT ARCHIVE</small>
                                        <p>每一次抉擇，都是冒險旅程的一部分。</p>
                                    </div>
                                </div>
                                <div class="p4-archive-stats">
                                    <div class="p4-archive-stat">
                                        <i class="fa-solid fa-calendar-days"></i>
                                        <strong>12</strong>
                                        <span>冒險週數</span>
                                    </div>
                                    <div class="p4-archive-stat">
                                        <i class="fa-solid fa-scroll"></i>
                                        <strong>{{ $totalEventSum }}</strong>
                                        <span>收錄事件</span>
                                    </div>
                                    <div class="p4-archive-stat">
                                        <i class="fa-solid fa-layer-group"></i>
                                        <strong>{{ $activeCategoryTypesCount }}</strong>
                                        <span>事件類型</span>
                                    </div>
                                </div>
                            </div>

                            <div class="p4-event-controls">
                                <div class="p4-toolbar">
                                    <div class="p4-search-group">
                                        <i class="fa-solid fa-magnifying-glass" aria-hidden="true"></i>
                                        <input type="search" id="eventSearch" placeholder="搜尋事件名稱..." aria-label="搜尋事件名稱">
                                    </div>
                                    <button type="button" id="resetEventFilters">
                                        <i class="fa-solid fa-rotate-left"></i>
                                        重設
                                    </button>
                                </div>
                                <div id="eventPhaseFilters" class="p4-phase-filter">
                                    <span><i class="fa-solid fa-filter"></i> 事件階段</span>
                                    <button type="button" class="p4-phase-btn active" data-phase="all" aria-pressed="true">全部</button>
                                    <button type="button" class="p4-phase-btn" data-phase="early" aria-pressed="false">初期</button>
                                    <button type="button" class="p4-phase-btn" data-phase="midterm" aria-pressed="false">中期</button>
                                    <button type="button" class="p4-phase-btn" data-phase="late" aria-pressed="false">後期</button>
                                </div>
                            </div>

                            <div class="p4-event-list-heading">
                                <span><i class="fa-solid fa-list"></i> 事件列表</span>
                                <span aria-live="polite">共 <strong id="filteredEventCount">{{ count($events) }}</strong> 筆事件</span>
                            </div>

                            <div class="p4-event-scroll">
                                <div class="accordion" id="eventAccordion">
                                    @foreach($events as $index => $event)
                                    @php
                                    $typeKey = $event->event_type;
                                    $phaseKey = $event->phase;
                                    $meta = match($typeKey) {
                                    'main' => ['title' => '主線', 'color' => '#E5C77C', 'icon' => 'scroll'],
                                    'rescue' => ['title' => '救援', 'color' => '#85B69E', 'icon' => 'kit-medical'],
                                    'secret' => ['title' => '隱藏', 'color' => '#A18BC7', 'icon' => 'star'],
                                    default => ['title' => '一般', 'color' => '#8AB4DD', 'icon' => 'dice'],
                                    };
                                    @endphp
                                    <article class="accordion-item p4-event-item" style="--accent: {{ $meta['color'] }};" data-type="{{ $typeKey }}" data-phase="{{ $phaseKey }}">
                                        <h3 class="accordion-header" id="heading-{{ $event->id }}">
                                            <button type="button" class="accordion-button @if($index > 0) collapsed @endif" data-bs-toggle="collapse" data-bs-target="#event-{{ $event->id }}" aria-expanded="{{ $index === 0 ? 'true' : 'false' }}" aria-controls="event-{{ $event->id }}">
                                                <span class="event-icon"><i class="fa-solid fa-{{ $meta['icon'] }}" aria-hidden="true"></i></span>
                                                <span class="event-type">{{ $meta['title'] }}</span>
                                                <span class="event-name">{{ $event->title }}</span>
                                                <span class="event-phase">{{ strtoupper($phaseKey ?? $typeKey) }}</span>
                                            </button>
                                        </h3>
                                        <div id="event-{{ $event->id }}" class="accordion-collapse collapse @if($index === 0) show @endif" data-bs-parent="#eventAccordion" aria-labelledby="heading-{{ $event->id }}">
                                            <div class="accordion-body">
                                                <h4><i class="fa-solid fa-scroll" aria-hidden="true"></i> 事件情境</h4>
                                                <div class="p4-event-description">{{ $event->description }}</div>

                                                <h4><i class="fa-solid fa-code-branch" aria-hidden="true"></i> 事件選項</h4>
                                                @foreach($event->options as $optIndex => $option)
                                                @php
                                                $letter = chr(65 + $optIndex);
                                                @endphp
                                                <div class="p4-option">
                                                    <b>{{ $letter }}</b>
                                                    <div>
                                                        <p>{{ $option->content }}</p>
                                                        <small style="color: #85B69E">
                                                            <i class="fa-solid fa-terminal" aria-hidden="true"></i>
                                                            @if($option->code_power_change > 0) 技術提升 @endif
                                                            @if($option->san_change < 0 || $option->liver_change < 0) 消耗身心 @endif
                                                                    @if($option->san_change > 0 || $option->liver_change > 0) 狀態恢復 @endif
                                                        </small>
                                                    </div>
                                                </div>
                                                @endforeach

                                                <p class="p4-secret">
                                                    <i class="fa-solid fa-lock" aria-hidden="true"></i>
                                                    為保留遊戲探索樂趣，詳細數值變化與選項結果不予公開。
                                                </p>
                                            </div>
                                        </div>
                                    </article>
                                    @endforeach
                                </div>
                            </div>
                        </section>
                    </div>
                </div>
            </div>

            <!-- ========================================
                 06. 結局圖鑑
            ========================================= -->
            <div class="tab-pane fade" id="endings-pane" role="tabpanel" aria-labelledby="endings-tab">
                @php
                $totalGamesCount = $totalGames;
                $sEndingModel = $endings->firstWhere('record_code', 'true');
                $hiddenEndingModel = $endings->firstWhere('record_code', 'secret');
                $sCount = $sEndingModel ? $sEndingModel->total_achieved : 0;
                $hiddenCount = $hiddenEndingModel ? $hiddenEndingModel->total_achieved : 0;

                $completedCount = $endings->filter(fn($e) => in_array($e->record_code, ['true', 'normal', 'meme']))->sum('total_achieved');
                $completionRate = $totalGamesCount > 0 ? round(($completedCount / $totalGamesCount) * 100, 1) : 0;
                $sRate = $totalGamesCount > 0 ? round(($sCount / $totalGamesCount) * 100, 1) : 0;
                $hiddenRate = $totalGamesCount > 0 ? round(($hiddenCount / $totalGamesCount) * 100, 1) : 0;

                $avgSurvival = $avgSurvivalWeeks ?? 0.0;
                $popularEnding = ($endings->max('total_achieved') ?? 0) > 0
                ? $endings->sortByDesc('total_achieved')->first()
                : null;
                $totalEndingTypesCount = $endings->count();
                @endphp

                <section class="p4-panel">
                    <h2 class="p4-panel-title">
                        <i class="fa-solid fa-map"></i>
                        冒險成就統計
                    </h2>
                    <div class="row g-3" id="achievementGrid">
                        <div class="col-12 col-sm-6 col-lg-4">
                            <article class="p4-achievement" style="--accent: #E5C77C">
                                <div class="p4-achievement-title"><i class="fa-solid fa-users"></i><span>累積冒險紀錄</span></div>
                                <i class="fa-solid fa-users watermark" aria-hidden="true"></i>
                                <div class="p4-achievement-content">
                                    <strong class="p4-achievement-value">
                                        <span data-count-up data-target="{{ $totalGamesCount }}" data-decimals="0" data-suffix="">{{ $totalGamesCount }}</span>
                                        <span class="p4-achievement-unit">次</span>
                                    </strong>
                                    <div class="p4-achievement-subtitle"></div>
                                </div>
                                <small class="p4-achievement-en">TOTAL ADVENTURES</small>
                            </article>
                        </div>

                        <div class="col-12 col-sm-6 col-lg-4">
                            <article class="p4-achievement" style="--accent: #85B69E">
                                <div class="p4-achievement-title"><i class="fa-solid fa-flag"></i><span>冒險結訓率</span></div>
                                <i class="fa-solid fa-flag watermark" aria-hidden="true"></i>
                                <div class="p4-achievement-content">
                                    <strong class="p4-achievement-value">
                                        <span data-count-up data-target="{{ $completionRate }}" data-decimals="1" data-suffix="%">{{ $completionRate }}%</span>
                                    </strong>
                                    <div class="p4-achievement-subtitle"></div>
                                </div>
                                <small class="p4-achievement-en">COMPLETION RATE</small>
                            </article>
                        </div>

                        <div class="col-12 col-sm-6 col-lg-4">
                            <article class="p4-achievement" style="--accent: #8AB4DD">
                                <div class="p4-achievement-title"><i class="fa-solid fa-calendar-days"></i><span>平均存活週數</span></div>
                                <i class="fa-solid fa-calendar-days watermark" aria-hidden="true"></i>
                                <div class="p4-achievement-content">
                                    <strong class="p4-achievement-value">
                                        <span data-count-up data-target="{{ $avgSurvival }}" data-decimals="1" data-suffix="">{{ $avgSurvival }}</span>
                                        <span class="p4-achievement-unit">週</span>
                                    </strong>
                                    <div class="p4-achievement-subtitle"></div>
                                </div>
                                <small class="p4-achievement-en">AVERAGE SURVIVAL</small>
                            </article>
                        </div>

                        <div class="col-12 col-sm-6 col-lg-4">
                            <article class="p4-achievement" style="--accent: {{ $popularEnding->color ?? '#E5C77C' }}">
                                <div class="p4-achievement-title"><i class="fa-solid fa-trophy"></i><span>最熱門結局</span></div>
                                <i class="fa-solid fa-trophy watermark" aria-hidden="true"></i>
                                <div class="p4-achievement-content">
                                    <strong class="p4-achievement-value">
                                        <span>{{ $popularEnding ? 'TOP' : '—' }}</span>
                                    </strong>
                                    <div class="p4-achievement-subtitle">{{ $popularEnding->title ?? '尚無冒險紀錄' }}</div>
                                </div>
                                <small class="p4-achievement-en">MOST COMMON ENDING</small>
                            </article>
                        </div>

                        <div class="col-12 col-sm-6 col-lg-4">
                            <article class="p4-achievement" style="--accent: #E5C77C">
                                <div class="p4-achievement-title"><i class="fa-solid fa-crown"></i><span>S 級結局達成率</span></div>
                                <i class="fa-solid fa-crown watermark" aria-hidden="true"></i>
                                <div class="p4-achievement-content">
                                    <strong class="p4-achievement-value">
                                        <span data-count-up data-target="{{ $sRate }}" data-decimals="1" data-suffix="%">{{ $sRate }}%</span>
                                    </strong>
                                    <div class="p4-achievement-subtitle"></div>
                                </div>
                                <small class="p4-achievement-en">S RANK RATE</small>
                            </article>
                        </div>

                        <div class="col-12 col-sm-6 col-lg-4">
                            <article class="p4-achievement" style="--accent: #A18BC7">
                                <div class="p4-achievement-title"><i class="fa-solid fa-star"></i><span>隱藏結局達成率</span></div>
                                <i class="fa-solid fa-star watermark" aria-hidden="true"></i>
                                <div class="p4-achievement-content">
                                    <strong class="p4-achievement-value">
                                        <span data-count-up data-target="{{ $hiddenRate }}" data-decimals="1" data-suffix="%">{{ $hiddenRate }}%</span>
                                    </strong>
                                    <div class="p4-achievement-subtitle"></div>
                                </div>
                                <small class="p4-achievement-en">HIDDEN ENDING RATE</small>
                            </article>
                        </div>
                    </div>
                    <p class="p4-note">◇ 結局圖鑑共 {{ $totalEndingTypesCount }} 種結局 ◇<br>以上統計為全站冒險紀錄，非個人遊戲進度。</p>
                </section>

                <!-- 一般結局 -->
                <section class="p4-panel">
                    <h2 class="p4-panel-title">
                        <i class="fa-solid fa-trophy"></i>
                        冒險終章
                    </h2>
                    <div class="row g-3" id="normalEndingGrid">
                        @foreach($endings->whereIn('record_code', ['true', 'normal', 'meme']) as $ending)
                        @php
                        $badgeFile = $resolveBadgeFile($ending);
                        $accentColor = $ending->color ?? '#E5C77C';
                        $rate = $ending->achievement_rate ?? ($totalGames > 0 ? round(($ending->total_achieved / $totalGames) * 100, 1) : 0);
                        @endphp
                        <div class="col-12 col-lg-4">
                            <article class="p4-themed p4-ending-card" style="--accent: {{ $accentColor }}; --surface: #40372D;">
                                <img class="p4-ending-badge" src="{{ asset('images/badge/' . $badgeFile) }}" alt="結局徽章">
                                <h3>{{ $ending->title }}</h3>
                                <img class="p4-scene" src="{{ asset('images/endings/' . $badgeFile) }}" alt="結局場景" loading="lazy">
                                <p>{{ $ending->description }}</p>
                                <div class="p4-ending-stats">
                                    <div>達成次數<strong>{{ $ending->total_achieved }} 次</strong></div>
                                    <div>達成率<strong>{{ $rate }}%</strong></div>
                                    <div class="p4-progress" role="progressbar" aria-label="結局達成率" aria-valuemin="0" aria-valuemax="100" aria-valuenow="{{ $rate }}">
                                        <span style="width: {{ $rate }}%"></span>
                                    </div>
                                </div>
                                @if(!empty($ending->hint))
                                <div class="mt-2 text-warning small font-monospace">
                                    <i class="fa-solid fa-key me-1"></i> Hint: {{ $ending->hint }}
                                </div>
                                @endif
                            </article>
                        </div>
                        @endforeach
                    </div>
                </section>

                <!-- 提前終止結局 -->
                <section class="p4-panel">
                    <h2 class="p4-panel-title">
                        <i class="fa-solid fa-hourglass"></i>
                        未完成的旅程
                    </h2>
                    <div class="row g-3" id="terminatedEndingGrid">
                        @foreach($endings->whereIn('record_code', ['bad_liver', 'bad_san', 'bad_attendance']) as $ending)
                        @php
                        $badgeFile = $resolveBadgeFile($ending);
                        $accentColor = $ending->color ?? '#DF818B';
                        $rate = $ending->achievement_rate ?? ($totalGames > 0 ? round(($ending->total_achieved / $totalGames) * 100, 1) : 0);
                        @endphp
                        <div class="col-12 col-lg-4">
                            <article class="p4-themed p4-ending-card" style="--accent: {{ $accentColor }}; --surface: #422B38;">
                                <img class="p4-ending-badge" src="{{ asset('images/badge/' . $badgeFile) }}" alt="結局徽章">
                                <h3>{{ $ending->title }}</h3>
                                <img class="p4-scene" src="{{ asset('images/endings/' . $badgeFile) }}" alt="結局場景" loading="lazy">
                                <p>{{ $ending->description }}</p>
                                <div class="p4-ending-stats">
                                    <div>達成次數<strong>{{ $ending->total_achieved }} 次</strong></div>
                                    <div>達成率<strong>{{ $rate }}%</strong></div>
                                    <div class="p4-progress" role="progressbar" aria-label="結局達成率" aria-valuemin="0" aria-valuemax="100" aria-valuenow="{{ $rate }}">
                                        <span style="width: {{ $rate }}%"></span>
                                    </div>
                                </div>
                                @if(!empty($ending->hint))
                                <div class="mt-2 text-warning small font-monospace">
                                    <i class="fa-solid fa-key me-1"></i> Hint: {{ $ending->hint }}
                                </div>
                                @endif
                            </article>
                        </div>
                        @endforeach
                    </div>
                </section>

                <!-- 隱藏結局 -->
                <section class="p4-panel">
                    <h2 class="p4-panel-title">
                        <i class="fa-solid fa-star"></i>
                        神秘的另一條道路
                    </h2>
                    <div id="hiddenEndingCard">
                        @php
                        $hiddenEnding = $endings->firstWhere('record_code', 'secret');
                        $isUnlocked = $hiddenEnding && $hiddenEnding->total_achieved > 0;
                        $hiddenBadgeFile = $hiddenEnding ? $resolveBadgeFile($hiddenEnding) : 'hidden.png';
                        $hiddenAccent = $isUnlocked ? ($hiddenEnding->color ?? '#E5C77C') : '#E5C77C';
                        $rate = $hiddenEnding->achievement_rate ?? ($totalGames > 0 ? round((($hiddenEnding->total_achieved ?? 0) / $totalGames) * 100, 1) : 0);
                        @endphp
                        <article class="p4-themed p4-hidden" style="--accent: {{ $hiddenAccent }}; --surface: #39294F;">
                            <div class="row g-3 align-items-center">
                                <div class="col-12 col-md-5">
                                    @if($isUnlocked)
                                    <img class="p4-scene" src="{{ asset('images/endings/' . $hiddenBadgeFile) }}" alt="隱藏結局場景" loading="lazy">
                                    @else
                                    <div class="p4-hidden-placeholder"><i class="fa-solid fa-lock" aria-hidden="true"></i></div>
                                    @endif
                                </div>
                                <div class="col-12 col-md-7">
                                    <div class="p4-hidden-heading">
                                        @if($isUnlocked)
                                        <img class="p4-ending-badge" src="{{ asset('images/badge/' . $hiddenBadgeFile) }}" alt="結局徽章">
                                        @else
                                        <i class="fa-solid fa-lock text-warning fs-3"></i>
                                        @endif
                                        <div>
                                            <small>◆ HIDDEN ENDING</small>
                                            <h3>{{ $hiddenEnding->title ?? '？？？' }}</h3>
                                        </div>
                                    </div>
                                    <p>{{ $hiddenEnding->description ?? '等待第一位冒險者解開秘密' }}</p>

                                    <div class="p4-ending-stats">
                                        <div>達成次數<strong>{{ $hiddenEnding->total_achieved ?? 0 }} 次</strong></div>
                                        <div>達成率<strong>{{ $rate }}%</strong></div>
                                        <div class="p4-progress" role="progressbar" aria-label="結局達成率" aria-valuemin="0" aria-valuemax="100" aria-valuenow="{{ $rate }}">
                                            <span style="width: {{ $rate }}%"></span>
                                        </div>
                                    </div>
                                    @if(!empty($hiddenEnding->hint))
                                    <div class="mt-2 text-warning small font-monospace">
                                        <i class="fa-solid fa-key me-1"></i> Hint: {{ $hiddenEnding->hint }}
                                    </div>
                                    @endif
                                </div>
                            </div>
                            <div class="p4-hidden-status">
                                <i class="fa-solid fa-{{ $isUnlocked ? 'unlock' : 'lock' }}" aria-hidden="true"></i>
                                {{ $isUnlocked ? '全站隱藏成就已解鎖' : '等待第一位冒險者解開秘密' }}
                            </div>
                        </article>
                    </div>
                </section>
            </div>

        </main>

        <!-- ========================================
             07. 底部操作區域
        ========================================= -->
        <footer class="p4-footer">
            <div class="p4-footer-divider">
                <span></span>
                ◇
                <span></span>
            </div>
            <a href="{{ url('/') }}" class="p4-action-btn">
                <i class="fa-solid fa-house"></i>
                <span>
                    返回創角大廳
                    <small>RETURN TO LOBBY</small>
                </span>
            </a>
        </footer>

    </div>

    <!-- ========================================
         08. JavaScript
    ========================================= -->
    <script src="{{ asset('js/bootstrap.min.js') }}"></script>
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            /* -------------------------------------------------
               A. 事件圖鑑篩選（分類 + 階段 + 關鍵字合併）
            ------------------------------------------------- */
            let currentCategory = 'all';
            let currentPhase = 'all';

            const searchInput = document.getElementById('eventSearch');
            const resetBtn = document.getElementById('resetEventFilters');
            const categoryBtns = document.querySelectorAll('.p4-category-btn');
            const phaseBtns = document.querySelectorAll('.p4-phase-btn');
            const phaseFiltersWrap = document.getElementById('eventPhaseFilters');
            const eventItems = Array.from(document.querySelectorAll('#eventAccordion .p4-event-item'));
            const filteredCountEl = document.getElementById('filteredEventCount');

            function applyEventFilters() {
                const keyword = searchInput ? searchInput.value.trim().toLowerCase() : '';
                let visibleCount = 0;

                if (phaseFiltersWrap) {
                    phaseFiltersWrap.hidden = currentCategory !== 'all' && currentCategory !== 'random';
                }

                categoryBtns.forEach(btn => {
                    const isActive = btn.dataset.category === currentCategory;
                    btn.classList.toggle('active', isActive);
                    btn.setAttribute('aria-pressed', String(isActive));
                });

                phaseBtns.forEach(btn => {
                    const isActive = btn.dataset.phase === currentPhase;
                    btn.classList.toggle('active', isActive);
                    btn.setAttribute('aria-pressed', String(isActive));
                });

                eventItems.forEach(item => {
                    const itemType = item.dataset.type || '';
                    const itemPhase = item.dataset.phase || '';
                    const nameEl = item.querySelector('.event-name');
                    const titleText = nameEl ? nameEl.textContent.toLowerCase() : '';

                    const matchCategory = currentCategory === 'all' || itemType === currentCategory;
                    const matchPhase = currentPhase === 'all' || itemPhase === currentPhase;
                    const matchKeyword = !keyword || titleText.includes(keyword);

                    const isMatch = matchCategory && matchPhase && matchKeyword;
                    item.style.display = isMatch ? '' : 'none';
                    if (isMatch) visibleCount++;
                });

                if (filteredCountEl) {
                    filteredCountEl.textContent = visibleCount;
                }
            }

            categoryBtns.forEach(btn => {
                btn.addEventListener('click', function() {
                    const selected = this.dataset.category;
                    currentCategory = currentCategory === selected ? 'all' : selected;
                    currentPhase = 'all';
                    applyEventFilters();
                });
            });

            phaseBtns.forEach(btn => {
                btn.addEventListener('click', function() {
                    currentPhase = this.dataset.phase || 'all';
                    applyEventFilters();
                });
            });

            if (searchInput) {
                searchInput.addEventListener('input', applyEventFilters);
            }

            if (resetBtn) {
                resetBtn.addEventListener('click', function() {
                    currentCategory = 'all';
                    currentPhase = 'all';
                    if (searchInput) searchInput.value = '';
                    applyEventFilters();
                });
            }

            applyEventFilters();

            /* -------------------------------------------------
               B. 排行榜固定三筆可視高度計算
            ------------------------------------------------- */
            function updateRankingScrollHeight() {
                const tableBody = document.getElementById('rankingTableBody');
                if (!tableBody) return;

                const table = tableBody.closest('table');
                const scrollArea = table ? table.closest('.table-responsive') : null;
                if (!table || !scrollArea) return;

                if (table.getBoundingClientRect().height === 0) return;

                const visibleRows = Array.from(tableBody.rows).slice(0, 3);
                if (visibleRows.length === 0) return;

                const lastVisibleRow = visibleRows[visibleRows.length - 1];
                const contentHeight = lastVisibleRow.getBoundingClientRect().bottom - table.getBoundingClientRect().top;
                const scrollbarHeight = scrollArea.offsetHeight - scrollArea.clientHeight;
                const scrollHeight = Math.ceil(contentHeight + scrollbarHeight);

                scrollArea.style.setProperty('--ranking-scroll-height', `${scrollHeight}px`);
            }

            /* -------------------------------------------------
               C. 冒險成就統計數字跳動動畫（300ms 延遲 / 2000ms EaseOutCubic）
            ------------------------------------------------- */
            let achievementAnimationFrame = null;
            let achievementAnimationTimer = null;
            const achievementAnimationDelay = 300;
            const achievementAnimationDuration = 2000;

            function stopAchievementAnimation() {
                if (achievementAnimationFrame !== null) {
                    cancelAnimationFrame(achievementAnimationFrame);
                    achievementAnimationFrame = null;
                }
                if (achievementAnimationTimer !== null) {
                    clearTimeout(achievementAnimationTimer);
                    achievementAnimationTimer = null;
                }
            }

            function formatAnimatedValue(value, decimals, suffix) {
                if (decimals === 0) {
                    return Math.floor(value) + suffix;
                }
                return Number(value).toFixed(decimals) + suffix;
            }

            function playAchievementAnimation() {
                stopAchievementAnimation();

                const achievementGrid = document.getElementById('achievementGrid');
                if (!achievementGrid) return;

                const counters = Array.from(achievementGrid.querySelectorAll('[data-count-up]'));
                if (counters.length === 0) return;

                const items = counters.map(element => ({
                    element,
                    target: Number(element.dataset.target) || 0,
                    decimals: Number(element.dataset.decimals || 0),
                    suffix: element.dataset.suffix || ''
                }));

                const reducedMotion = window.matchMedia('(prefers-reduced-motion: reduce)').matches;
                if (reducedMotion) {
                    items.forEach(item => {
                        item.element.textContent = formatAnimatedValue(item.target, item.decimals, item.suffix);
                    });
                    return;
                }

                items.forEach(item => {
                    item.element.textContent = formatAnimatedValue(0, item.decimals, item.suffix);
                });

                achievementAnimationTimer = setTimeout(() => {
                    achievementAnimationTimer = null;
                    let startTime = null;

                    function animate(currentTime) {
                        if (startTime === null) startTime = currentTime;
                        const elapsed = currentTime - startTime;
                        const progress = Math.min(elapsed / achievementAnimationDuration, 1);
                        const easedProgress = 1 - Math.pow(1 - progress, 3);

                        items.forEach(item => {
                            const currentValue = progress >= 1 ? item.target : item.target * easedProgress;
                            item.element.textContent = formatAnimatedValue(currentValue, item.decimals, item.suffix);
                        });

                        if (progress < 1) {
                            achievementAnimationFrame = requestAnimationFrame(animate);
                        } else {
                            achievementAnimationFrame = null;
                        }
                    }

                    achievementAnimationFrame = requestAnimationFrame(animate);
                }, achievementAnimationDelay);
            }

            /* -------------------------------------------------
               D. 頁籤切換與視窗/字型事件監聽
            ------------------------------------------------- */
            document.addEventListener('shown.bs.tab', function(event) {
                const target = event.target.getAttribute('data-bs-target') || event.target.getAttribute('href');

                if (target === '#endings-pane') {
                    playAchievementAnimation();
                } else {
                    stopAchievementAnimation();
                }

                if (target === '#ranking-pane') {
                    requestAnimationFrame(updateRankingScrollHeight);
                }
            });

            window.addEventListener('resize', () => requestAnimationFrame(updateRankingScrollHeight));
            window.addEventListener('load', updateRankingScrollHeight);
            if (document.fonts && document.fonts.ready) {
                document.fonts.ready.then(updateRankingScrollHeight);
            }

            requestAnimationFrame(updateRankingScrollHeight);

            const endingsPane = document.getElementById('endings-pane');
            if (endingsPane && endingsPane.classList.contains('active')) {
                playAchievementAnimation();
            }
        });
    </script>
</body>

</html>