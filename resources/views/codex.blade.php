@extends('layouts.app')

@section('content')
<div class="container py-4">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h2><i class="fa-solid fa-chart-line text-primary"></i> 職訓局求職大冒險 - 社群大數據與排行榜</h2>
        <a href="/" class="btn btn-outline-secondary"><i class="fa-solid fa-house"></i> 返回首頁</a>
    </div>

    <!-- 導覽頁籤 (Tabs) 切換排行榜與圖鑑 -->
    <ul class="nav nav-tabs mb-4" id="gameTab" role="tablist">
        <li class="nav-item" role="presentation">
            <button class="nav-link active fw-bold" id="ranking-tab" data-bs-toggle="tab" data-bs-target="#ranking-pane" type="button" role="tab">
                <i class="fa-solid fa-trophy text-warning"></i> 生存排行榜 Top 10
            </button>
        </li>
        <li class="nav-item" role="presentation">
            <button class="nav-link fw-bold" id="codex-tab" data-bs-toggle="tab" data-bs-target="#codex-pane" type="button" role="tab">
                <i class="fa-solid fa-book-open text-primary"></i> 結局與迷因圖鑑
            </button>
        </li>
    </ul>

    <!-- 頁籤內容區塊 -->
    <div class="tab-content" id="gameTabContent">
        
        <!-- 1. 生存排行榜面板 -->
        <div class="tab-pane fade show active" id="ranking-pane" role="tabpanel">
            <div class="card shadow-sm border-0 mb-4">
                <div class="card-body p-0">
                    <table class="table table-hover mb-0 align-middle text-center">
                        <thead class="table-dark">
                            <tr>
                                <th>排名</th>
                                <th>學員暱稱</th>
                                <th>背景身分</th>
                                <th>存活週數</th>
                                <th>程式力</th>
                                <th>達成結局</th>
                                <th>結算時間</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($topPlayers as $index => $player)
                                <tr>
                                    <td>
                                        @if($index == 0)
                                            <span class="badge bg-warning text-dark fs-6"><i class="fa-solid fa-crown"></i> 1</span>
                                        @elseif($index == 1)
                                            <span class="badge bg-secondary fs-6">2</span>
                                        @elseif($index == 2)
                                            <span class="badge bg-danger fs-6">3</span>
                                        @else
                                            <span class="text-muted">{{ $index + 1 }}</span>
                                        @endif
                                    </td>
                                    <td class="fw-bold text-start">{{ $player->player_name }}</td>
                                    <td><span class="badge bg-info text-dark">{{ $player->background_class }}</span></td>
                                    <td>第 {{ $player->final_week }} 週</td>
                                    <td><span class="text-success fw-bold">{{ $player->final_code_power }}</span></td>
                                    <td><span class="badge bg-primary">{{ $player->ending->title ?? '未知結局' }}</span></td>
                                    <td class="text-muted small">{{ $player->finished_at ? $player->finished_at->format('m/d H:i') : '-' }}</td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="7" class="text-muted py-4">目前還沒有人通關留下傳說，快去挑戰吧！</td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>

        <!-- 2. 圖鑑與大數據面板 -->
        <div class="tab-pane fade" id="codex-pane" role="tabpanel">
            <div class="alert alert-info shadow-sm">
                <i class="fa-solid fa-chart-pie"></i> 全站目前累計已產出 <strong>{{ $totalGames }}</strong> 筆結算通關紀錄。
            </div>

            <h4 class="mb-3"><i class="fa-solid fa-flag-checkered text-danger"></i> 結局收集率統計</h4>
            <div class="row row-cols-1 row-cols-md-2 g-4 mb-5">
                @foreach($endings as $ending)
                    <div class="col">
                        <div class="card h-100 shadow-sm border-0">
                            <div class="card-body">
                                <div class="d-flex justify-content-between align-items-center mb-2">
                                    <h5 class="card-title fw-bold mb-0">{{ $ending->title }}</h5>
                                    <span class="badge bg-secondary">{{ $ending->total_achieved }} 人達成</span>
                                </div>
                                <p class="text-muted small mb-3">{{ $ending->description }}</p>
                                
                                <div class="d-flex justify-content-between small text-muted mb-1">
                                    <span>全站達成率</span>
                                    <span>{{ $ending->achievement_rate }}%</span>
                                </div>
                                <div class="progress" style="height: 8px;">
                                    <div class="progress-bar bg-success" role="progressbar" style="width: {{ $ending->achievement_rate }}%;"></div>
                                </div>
                                
                                @if(!empty($ending->hint))
                                    <div class="mt-3 text-danger small">
                                        <i class="fa-solid fa-key"></i> <strong>解鎖提示：</strong> {{ $ending->hint }}
                                    </div>
                                @endif
                            </div>
                        </div>
                    </div>
                @endforeach
            </div>

            <h4 class="mb-3"><i class="fa-solid fa-masks-theater text-warning"></i> 迷因事件與選項一覽</h4>
            <div class="accordion shadow-sm mb-5" id="eventAccordion">
                @foreach($events as $index => $event)
                    <div class="accordion-item">
                        <h2 class="accordion-header" id="heading{{ $event->id }}">
                            <button class="accordion-button @if($index > 0) collapsed @endif" type="button" data-bs-toggle="collapse" data-bs-target="#collapse{{ $event->id }}">
                                <span class="badge bg-dark me-2">{{ ucfirst($event->event_type) }}</span> 
                                <strong>{{ $event->title }}</strong>
                            </button>
                        </h2>
                        <div id="collapse{{ $event->id }}" class="accordion-collapse collapse @if($index == 0) show @endif" data-bs-parent="#eventAccordion">
                            <div class="accordion-body">
                                <p class="text-muted">{{ $event->description }}</p>
                                <hr>
                                <h6 class="text-secondary">可選擇的應對策略：</h6>
                                <ul class="list-group list-group-flush">
                                    @foreach($event->options as $option)
                                        <li class="list-group-item d-flex justify-content-between align-items-center">
                                            <span><i class="fa-solid fa-angle-right text-primary me-2"></i> {{ $option->content }}</span>
                                            <span class="badge bg-light text-dark border">
                                                程式力: {{ $option->code_power_change >= 0 ? '+' : '' }}{{ $option->code_power_change }} | 
                                                理智: {{ $option->san_change >= 0 ? '+' : '' }}{{ $option->san_change }} | 
                                                肝: {{ $option->liver_change >= 0 ? '+' : '' }}{{ $option->liver_change }}
                                            </span>
                                        </li>
                                    @endforeach
                                </ul>
                            </div>
                        </div>
                    </div>
                @endforeach
            </div>
        </div>

    </div>
</div>
@endsection