@extends('layouts.app')

@section('styles')
<style>
    .cyber-panel {
        background-color: #161b22;
        border: 1px solid #30363d;
        border-radius: 10px;
        color: #c9d1d9;
    }

    .nav-tabs {
        border-bottom-color: #30363d;
    }

    .nav-tabs .nav-link {
        color: #8b949e;
        border: none;
        border-bottom: 2px solid transparent;
    }

    .nav-tabs .nav-link:hover {
        color: #c9d1d9;
    }

    .nav-tabs .nav-link.active {
        background-color: transparent !important;
        color: #58a6ff !important;
        border-bottom: 2px solid #58a6ff !important;
    }

    .table-cyber {
        color: #c9d1d9;
        --bs-table-bg: #161b22;
        --bs-table-hover-bg: #1f242c;
        --bs-table-border-color: #30363d;
    }

    .accordion-item {
        background-color: #161b22;
        border-color: #30363d;
        color: #c9d1d9;
    }

    .accordion-button {
        background-color: #0d1117;
        color: #c9d1d9;
    }

    .accordion-button:not(.collapsed) {
        background-color: #1f242c;
        color: #58a6ff;
        box-shadow: none;
    }

    .accordion-button::after {
        filter: invert(1);
    }
</style>
@endsection

@section('content')
<div class="container py-4">
    <div class="d-flex justify-content-between align-items-center mb-4 flex-wrap gap-2">
        <div>
            <h2 class="fw-bold text-light mb-1"><i class="fa-brands fa-github text-info me-2"></i>開源社群貢獻榜與事件圖鑑</h2>
            <p class="text-secondary font-monospace small mb-0"># Contributors Leaderboard & Survival Codex</p>
        </div>
        <a href="/" class="btn btn-outline-light btn-sm"><i class="fa-solid fa-terminal me-1"></i> 返回首頁</a>
    </div>

    <!-- 導覽頁籤 -->
    <ul class="nav nav-tabs mb-4" id="gameTab" role="tablist">
        <li class="nav-item" role="presentation">
            <button class="nav-link active fw-bold" id="ranking-tab" data-bs-toggle="tab" data-bs-target="#ranking-pane" type="button" role="tab">
                <i class="fa-solid fa-trophy text-warning me-1"></i> Top Contributors (爆肝排行榜)
            </button>
        </li>
        <li class="nav-item" role="presentation">
            <button class="nav-link fw-bold" id="codex-tab" data-bs-toggle="tab" data-bs-target="#codex-pane" type="button" role="tab">
                <i class="fa-solid fa-book-bookmark text-info me-1"></i> 結局與迷因圖鑑
            </button>
        </li>
    </ul>

    <div class="tab-content" id="gameTabContent">

        <!-- 1. 生存排行榜面板 -->
        <div class="tab-pane fade show active" id="ranking-pane" role="tabpanel">
            <div class="cyber-panel overflow-hidden shadow">
                <div class="px-3 py-2 bg-dark border-bottom border-secondary d-flex justify-content-between align-items-center small text-secondary font-monospace">
                    <span><i class="fa-solid fa-sort-amount-down text-info me-1"></i> 排序規則：程式力 > 剩餘肝指數 > 剩餘 San 值 > 達成先後</span>
                </div>
                <div class="table-responsive">
                    <table class="table table-cyber table-hover mb-0 align-middle text-center font-monospace">
                        <thead style="background-color: #0d1117;">
                            <tr class="text-secondary small">
                                <th>RANK</th>
                                <th class="text-start">CONTRIBUTOR</th>
                                <th>CLASS</th>
                                <th>SPRINTS</th>
                                <th>CODE POWER</th>
                                <th>HEALTH (LIVER / SAN)</th>
                                <th>ATTENDANCE</th>
                                <th>RELEASE TAG</th>
                                <th>COMMITTED AT</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($topPlayers as $index => $player)
                            <tr>
                                <td>
                                    @if($index == 0)
                                    <span class="badge bg-warning text-dark"><i class="fa-solid fa-crown"></i> #1</span>
                                    @elseif($index == 1)
                                    <span class="badge bg-light text-dark">#2</span>
                                    @elseif($index == 2)
                                    <span class="badge bg-danger">#3</span>
                                    @else
                                    <span class="text-secondary">#{{ $index + 1 }}</span>
                                    @endif
                                </td>
                                <td class="fw-bold text-start text-light">
                                    <i class="fa-solid fa-code-commit text-success me-1"></i> {{ $player->player_name }}
                                </td>
                                <td><span class="badge bg-dark border border-secondary text-info">{{ $player->background_class }}</span></td>
                                <td>Week {{ $player->final_week }}</td>
                                <td><span class="text-success fw-bold fs-6">{{ $player->final_code_power }}</span></td>
                                <td class="small">
                                    <span class="text-warning" title="剩餘肝指數"><i class="fa-solid fa-heart-pulse me-1"></i>{{ $player->final_liver_health ?? '-' }}</span>
                                    <span class="text-secondary mx-1">/</span>
                                    <span class="text-info" title="剩餘精神值"><i class="fa-solid fa-brain me-1"></i>{{ $player->final_san_value ?? '-' }}</span>
                                </td>
                                <td><span class="text-danger fw-bold fs-6">{{ $player->attendance_hours }}</span></td>
                                <td><span class="badge bg-primary">{{ $player->ending->title ?? '未知結局' }}</span></td>
                                <td class="text-secondary small">{{ $player->finished_at ? $player->finished_at->format('m/d H:i') : '-' }}</td>
                            </tr>
                            @empty
                            <tr>
                                <td colspan="8" class="text-secondary py-4">目前還沒有人留下 Commit 紀錄，快去挑戰吧！</td>
                            </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>

        <!-- 2. 圖鑑與大數據面板 -->
        <div class="tab-pane fade" id="codex-pane" role="tabpanel">
            <div class="cyber-panel p-3 mb-4 d-flex align-items-center justify-content-between">
                <span><i class="fa-solid fa-database text-info me-2"></i> 全站目前累計已產出 <strong class="text-success font-monospace">{{ $totalGames }}</strong> 筆專案結案報告。</span>
            </div>

            <h5 class="fw-bold text-light mb-3"><i class="fa-solid fa-flag-checkered text-warning me-2"></i>結局解鎖率統計</h5>
            <div class="row row-cols-1 row-cols-md-2 g-3 mb-5">
                @foreach($endings as $ending)
                <div class="col">
                    <div class="cyber-panel h-100 p-4">
                        <div class="d-flex justify-content-between align-items-center mb-2">
                            <h6 class="fw-bold text-light mb-0">{{ $ending->title }}</h6>
                            <span class="badge bg-dark border border-secondary text-secondary font-monospace">{{ $ending->total_achieved }} commits</span>
                        </div>
                        <p class="text-secondary small mb-3">{{ $ending->description }}</p>

                        <div class="d-flex justify-content-between small text-secondary font-monospace mb-1">
                            <span>達成率</span>
                            <span class="text-success">{{ $ending->achievement_rate }}%</span>
                        </div>
                        <div class="progress bg-dark" style="height: 6px;">
                            <div class="progress-bar bg-success" role="progressbar" style="width: {{ $ending->achievement_rate }}%;"></div>
                        </div>

                        @if(!empty($ending->hint))
                        <div class="mt-3 text-warning small font-monospace">
                            <i class="fa-solid fa-key me-1"></i> Hint: {{ $ending->hint }}
                        </div>
                        @endif
                    </div>
                </div>
                @endforeach
            </div>

            <div class="d-flex justify-content-between align-items-center mb-3 flex-wrap gap-2">
                <h5 class="fw-bold text-light mb-0"><i class="fa-solid fa-bug text-danger me-2"></i>突發事件與應對策略一覽</h5>
                <span class="text-secondary small font-monospace"><i class="fa-solid fa-eye-slash me-1"></i> 為保留探索樂趣，詳細數值變動已加密隱藏</span>
            </div>

            <div class="accordion mb-5" id="eventAccordion">
                @foreach($events as $index => $event)
                <div class="accordion-item">
                    <h2 class="accordion-header" id="heading{{ $event->id }}">
                        <button class="accordion-button @if($index > 0) collapsed @endif" type="button" data-bs-toggle="collapse" data-bs-target="#collapse{{ $event->id }}">
                            <span class="badge bg-dark border border-secondary text-info font-monospace me-2">{{ strtoupper($event->event_type) }}</span>
                            <strong>{{ $event->title }}</strong>
                        </button>
                    </h2>
                    <div id="collapse{{ $event->id }}" class="accordion-collapse collapse @if($index == 0) show @endif" data-bs-parent="#eventAccordion">
                        <div class="accordion-body">
                            <p class="text-secondary">{{ $event->description }}</p>
                            <hr class="border-secondary">
                            <div class="list-group list-group-flush font-monospace small">
                                @foreach($event->options as $option)
                                <div class="list-group-item bg-transparent text-light border-secondary d-flex justify-content-between align-items-center flex-wrap gap-2">
                                    <span><i class="fa-solid fa-terminal text-success me-2"></i> {{ $option->content }}</span>

                                    <!-- 💡 移除精準數字，改用模糊的傾向標籤，維持神秘感 -->
                                    <div class="d-flex gap-1">
                                        @if($option->code_power_change > 0)
                                        <span class="badge bg-dark border border-success text-success">技術提升</span>
                                        @endif
                                        @if($option->san_change < 0 || $option->liver_change < 0)
                                                <span class="badge bg-dark border border-danger text-danger">消耗身心</span>
                                                @elseif($option->san_change > 0 || $option->liver_change > 0)
                                                <span class="badge bg-dark border border-info text-info">狀態恢復</span>
                                                @endif
                                    </div>
                                </div>
                                @endforeach
                            </div>
                        </div>
                    </div>
                </div>
                @endforeach
            </div>
        </div>

    </div>
</div>
@endsection