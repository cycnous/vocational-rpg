@extends('layouts.app')

@section('styles')
<style>
    .cyber-report-card {
        background-color: #161b22;
        border: 1px solid #30363d !important;
        border-radius: 12px;
        box-shadow: 0 10px 30px rgba(0, 0, 0, 0.6);
        color: #c9d1d9;
    }

    .report-header {
        border-bottom: 1px dashed #30363d;
        padding-bottom: 1.5rem;
        margin-bottom: 1.5rem;
    }

    .stat-badge-box {
        background-color: #0d1117;
        border: 1px solid #30363d;
        border-radius: 8px;
        padding: 12px;
    }

    .terminal-archive {
        background-color: #090d12;
        border: 1px solid #30363d;
        border-radius: 8px;
        font-family: 'Fira Code', monospace;
        font-size: 0.85rem;
        max-height: 320px;
        overflow-y: auto;
    }
</style>
@endsection

@section('content')
<div class="row justify-content-center py-3">
    <div class="col-lg-8">
        <div class="cyber-report-card p-4 p-md-5">

            <!-- 頂部：Release 標籤與結局標題 -->
            <div class="report-header text-center">
                <div class="mb-2">
                    <span class="badge bg-dark border border-secondary text-info font-monospace px-3 py-2">
                        <i class="fa-solid fa-tag me-1"></i> Release v1.0.{{ $record->final_week }} \vert{} ID: {{$record->code }}
                    </span>
                </div>
                <h1 class="fw-bold text-warning mt-3 mb-2">{{ $ending->title ?? '專案結案報告' }}</h1>
                <p class="text-secondary fs-6 mb-0 px-md-4">{{ $ending->description ?? '你的職訓局特訓週期已正式畫下句點。' }}</p>
            </div>

            <!-- 中段：最終系統指標總結 (Notion 屬性面板風) -->
            <h6 class="text-secondary font-monospace mb-3"><i class="fa-solid fa-chart-simple text-success me-2"></i>Final System Metrics</h6>
            <div class="row g-3 mb-4 font-monospace">
                <div class="col-6 col-md-4">
                    <div class="stat-badge-box">
                        <small class="text-secondary d-block">角色背景 (Class)</small>
                        <strong class="text-light">{{ $record->background_class }}</strong>
                    </div>
                </div>
                <div class="col-6 col-md-4">
                    <div class="stat-badge-box">
                        <small class="text-secondary d-block">存活週數 (Sprint)</small>
                        <strong class="text-info">Week {{ $record->final_week }} / 12</strong>
                    </div>
                </div>
                <div class="col-6 col-md-4">
                    <div class="stat-badge-box">
                        <small class="text-secondary d-block">請假時數 (Absence)</small>
                        <strong class="text-warning">{{ $record->attendance_hours ?? 0 }} hrs</strong>
                    </div>
                </div>
                <div class="col-4">
                    <div class="stat-badge-box text-center">
                        <small class="text-secondary d-block">💻 程式力</small>
                        <strong class="fs-5 text-success">{{ $record->final_code_power }}</strong>
                    </div>
                </div>
                <div class="col-4">
                    <div class="stat-badge-box text-center">
                        <small class="text-secondary d-block">🧠 理智值</small>
                        <strong class="fs-5 text-info">{{ $record->final_san_value }}</strong>
                    </div>
                </div>
                <div class="col-4">
                    <div class="stat-badge-box text-center">
                        <small class="text-secondary d-block">🍺 健康值</small>
                        <strong class="fs-5 text-danger">{{ $record->final_liver_health }}</strong>
                    </div>
                </div>
            </div>

            <!-- 下段：完整 12 週 Git Commit History 總整理 -->
            <h6 class="text-secondary font-monospace mb-3"><i class="fa-solid fa-clock-rotate-left text-info me-2"></i>Complete Commit History Archive</h6>
            <div class="terminal-archive p-3 mb-4">
                <div class="text-muted mb-2">$ git log --oneline --graph --all</div>
                @if(isset($logs) && count($logs) > 0)
                @foreach($logs as $log)
                <div class="mb-2 border-bottom border-secondary pb-1">
                    <span class="text-warning fw-bold">commit {{ $log->commit_hash }}</span>
                    <div class="text-warning">[Week {{ $log->week_number }} - {{ $log->part_number }}] {{ $log->event_title }}</div>
                    <div class="text-light small ms-2">> 選擇：{{ $log->chosen_option }}</div>
                    <div class="text-success small ms-2">
                        Code: {{ $log->code_power_delta >= 0 ? '+'.$log->code_power_delta : $log->code_power_delta }} |
                        San: {{ $log->san_delta >= 0 ? '+'.$log->san_delta : $log->san_delta }} |
                        Liver: {{ $log->liver_delta >= 0 ? '+'.$log->liver_delta : $log->liver_delta }}
                    </div>
                </div>
                @endforeach
                @else
                <div class="text-muted fst-italic">No commit history found for this build.</div>
                @endif
            </div>

            <!-- 底部操作按鈕 -->
            <div class="d-flex justify-content-center gap-3 flex-wrap">
                <a href="/" class="btn btn-success fw-bold text-dark px-4 py-2">
                    <i class="fa-solid fa-rotate-right me-1"></i> git checkout -b new-run (重新挑戰)
                </a>
                <a href="{{ route('game.codex') }}" class="btn btn-outline-light px-4 py-2">
                    <i class="fa-solid fa-trophy text-warning me-1"></i> 查看開源貢獻榜
                </a>
            </div>

        </div>
    </div>
</div>
@endsection