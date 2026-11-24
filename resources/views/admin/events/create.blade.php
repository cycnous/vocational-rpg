@extends('layouts.admin')

@section('title', '新增劇情事件 - 職訓局求職大冒險 CMS')

@section('content')
<div class="container-fluid px-4">

    {{-- 驗證錯誤提示面板 --}}
    @if ($errors->any())
    <div class="panel mb-4" style="border-color: #dc3545; background: rgba(220, 53, 69, 0.1);">
        <div style="color: #ff6b6b; font-weight: 600; margin-bottom: 8px;">
            <i class="fa-solid fa-triangle-exclamation me-1"></i> 資料填寫有誤，請檢查以下欄位：
        </div>
        <ul class="mb-0" style="color: #ff8787; font-size: 0.9rem;">
            @foreach ($errors->all() as $error)
            <li>{{ $error }}</li>
            @endforeach
        </ul>
    </div>
    @endif

    <form action="{{ route('admin.events.store') }}" method="POST" id="createEventForm">
        @csrf

        <!-- 主面板：基本劇情資料 -->
        <div class="panel mb-4">
            <div class="panel-title">
                <span><i class="fa-solid fa-scroll"></i> 新增事件題庫 (Create New Event)</span>
                <a href="{{ route('admin.events.index') }}" class="pixel-btn pixel-btn-secondary" style="text-decoration: none;">
                    <i class="fa-solid fa-arrow-left"></i> 返回列表
                </a>
            </div>

            <div class="row g-3 mt-2">
                {{-- 事件標題 --}}
                <div class="col-md-8">
                    <label class="form-label" style="color: var(--gold-light);">事件標題 <span class="text-danger">*</span></label>
                    <input type="text" name="title" class="form-control"
                        style="background: var(--bg-deep); color: var(--text-main); border-color: var(--border-main);"
                        value="{{ old('title') }}" required placeholder="例如：職訓局開訓典禮的震撼教育">
                </div>

                {{-- 事件類型 --}}
                <div class="col-md-4">
                    <label class="form-label" style="color: var(--gold-light);">事件類型 <span class="text-danger">*</span></label>
                    <select name="event_type" class="form-select"
                        style="background: var(--bg-deep); color: var(--text-main); border-color: var(--border-main);" required>
                        <option value="main" {{ old('event_type') == 'main' ? 'selected' : '' }}>main (主線)</option>
                        <option value="random" {{ old('event_type') == 'random' ? 'selected' : '' }}>random (隨機)</option>
                        <option value="rescue" {{ old('event_type') == 'rescue' ? 'selected' : '' }}>rescue (救援)</option>
                        <option value="recruitment" {{ old('event_type') == 'recruitment' ? 'selected' : '' }}>recruitment (隱藏招募)</option>
                    </select>
                </div>

                {{-- 主線週數 --}}
                <div class="col-md-6">
                    <label class="form-label" style="color: var(--gold-light);">主線週數 (Trigger Week)</label>
                    <input type="number" name="trigger_week" class="form-control"
                        style="background: var(--bg-deep); color: var(--text-main); border-color: var(--border-main);"
                        value="{{ old('trigger_week') }}" placeholder="若為隨機事件可留空，主線請填數字（如：1）">
                </div>

                {{-- 隨機階段 --}}
                <div class="col-md-6">
                    <label class="form-label" style="color: var(--gold-light);">隨機階段 (Phase)</label>
                    <input type="text" name="phase" class="form-control"
                        style="background: var(--bg-deep); color: var(--text-main); border-color: var(--border-main);"
                        value="{{ old('phase') }}" placeholder="例如：early / midterm / late（視遊戲階段設定而定）">
                </div>

                {{-- 內容描述 --}}
                <div class="col-12">
                    <label class="form-label" style="color: var(--gold-light);">事件內容描述 <span class="text-danger">*</span></label>
                    <textarea name="description" class="form-control" rows="4"
                        style="background: var(--bg-deep); color: var(--text-main); border-color: var(--border-main);"
                        required placeholder="請輸入事件發生的完整情境敘述...">{{ old('description') }}</textarea>
                </div>
            </div>
        </div>

        <!-- 次面板：選項設定 (Options) -->
        <div class="panel">
            <div class="panel-title">
                <div class="d-flex align-items-center gap-3">
                    <span><i class="fa-solid fa-code-fork"></i> 分支選項設定 (Event Options)</span>
                    <span style="font-size: 0.85rem; color: var(--text-muted); font-weight: normal;">
                        （提示：基本無職業限制的選項建議至少設定 2 題，避免遊戲死鎖）
                    </span>
                </div>
                <button type="button" id="addOptionBtn" class="pixel-btn" style="padding: 5px 12px; font-size: 0.9rem;">
                    <i class="fa-solid fa-plus"></i> 新增選項
                </button>
            </div>

            <div id="options-container" class="d-flex flex-column gap-3 mt-3">
                {{-- 預設兩組基本選項（符合 >=2 題的健康檢核規範） --}}
                @for ($i = 0; $i < 2; $i++)
                    <div class="option-row p-3 rounded" style="background: var(--bg-deep); border: 1px solid var(--border-dark);">
                    <div class="row align-items-end g-2">
                        <div class="col-md-6">
                            <label class="form-label small" style="color: var(--text-muted);">選項文字 <span class="text-danger">*</span></label>
                            <input type="text" name="options[{{ $i }}][option_text]" class="form-control form-control-sm"
                                style="background: var(--panel-dark); color: var(--text-main); border-color: var(--border-main);"
                                required placeholder="請輸入選項行動敘述...">
                        </div>
                        <div class="col-md-3">
                            <label class="form-label small" style="color: var(--text-muted);">限定背景/職業 (選填)</label>
                            <input type="text" name="options[{{ $i }}][required_class]" class="form-control form-control-sm"
                                style="background: var(--panel-dark); color: var(--text-main); border-color: var(--border-main);"
                                placeholder="留空代表所有人可選">
                        </div>
                        <div class="col-md-2">
                            <label class="form-label small" style="color: var(--text-muted);">跳轉事件 ID (選填)</label>
                            <input type="number" name="options[{{ $i }}][next_event_id]" class="form-control form-control-sm"
                                style="background: var(--panel-dark); color: var(--text-main); border-color: var(--border-main);"
                                placeholder="ID">
                        </div>
                        <div class="col-md-1 text-end">
                            <button type="button" class="pixel-btn pixel-btn-danger remove-option-btn" style="padding: 5px 10px; font-size: 0.85rem;" title="刪除此選項">
                                <i class="fa-solid fa-trash"></i>
                            </button>
                        </div>
                    </div>
            </div>
            @endfor
        </div>

        {{-- 底部儲存按鈕列 --}}
        <div class="d-flex justify-content-end gap-3 mt-4 pt-3" style="border-top: 1px solid var(--border-main);">
            <a href="{{ route('admin.events.index') }}" class="pixel-btn pixel-btn-secondary" style="text-decoration: none;">
                取消返回
            </a>
            <button type="submit" class="pixel-btn">
                <i class="fa-solid fa-floppy-disk"></i> 儲存並建立事件
            </button>
        </div>
</div>
</form>

</div>
@endsection