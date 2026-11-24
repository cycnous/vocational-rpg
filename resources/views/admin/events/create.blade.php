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
                    <select name="event_type" id="eventTypeSelect" class="form-select"
                        style="background: var(--bg-deep); color: var(--text-main); border-color: var(--border-main);" required>
                        <option value="main" {{ old('event_type', 'main') == 'main' ? 'selected' : '' }}>main (主線)</option>
                        <option value="random" {{ old('event_type') == 'random' ? 'selected' : '' }}>random (隨機)</option>
                        <option value="rescue" {{ old('event_type') == 'rescue' ? 'selected' : '' }}>rescue (救援)</option>
                        <option value="recruitment" {{ old('event_type') == 'recruitment' ? 'selected' : '' }}>recruitment (隱藏招募)</option>
                    </select>
                </div>

                {{-- 主線週數 (1-12，並帶入已佔用週數資料) --}}
                <div class="col-md-6">
                    <label class="form-label" style="color: var(--gold-light);">
                        主線週數 (Trigger Week) <span id="weekRequiredMark" class="text-danger">*</span>
                    </label>
                    <input type="number" name="trigger_week" id="triggerWeekInput" class="form-control"
                        min="1" max="12"
                        data-used-weeks="{{ json_encode($usedMainWeeks ?? []) }}"
                        style="background: var(--bg-deep); color: var(--text-main); border-color: var(--border-main);"
                        value="{{ old('trigger_week') }}" placeholder="請輸入 1 ~ 12">
                    <div id="weekHelpText" class="form-text" style="color: var(--text-muted); font-size: 0.85rem;">
                        @if(!empty($usedMainWeeks))
                        目前已佔用週數：第 {{ implode('、', $usedMainWeeks) }} 週
                        @else
                        目前所有週數（1~12 週）皆可設定
                        @endif
                    </div>
                </div>

                {{-- 隨機階段 (改為下拉式選單並附週數備註) --}}
                <div class="col-md-6">
                    <label class="form-label" style="color: var(--gold-light);">
                        隨機階段 (Phase) <span id="phaseRequiredMark" class="text-danger" style="display: none;">*</span>
                    </label>
                    <select name="phase" id="phaseSelect" class="form-select"
                        style="background: var(--bg-deep); color: var(--text-main); border-color: var(--border-main);">
                        <option value="">-- 請選擇所屬階段 --</option>
                        <option value="early" {{ old('phase') == 'early' ? 'selected' : '' }}>early (前期：第 1 ~ 4 週)</option>
                        <option value="midterm" {{ old('phase') == 'midterm' ? 'selected' : '' }}>midterm (中期：第 5 ~ 8 週)</option>
                        <option value="late" {{ old('phase') == 'late' ? 'selected' : '' }}>late (後期：第 9 ~ 12 週)</option>
                    </select>
                    <div class="form-text" style="color: var(--text-muted); font-size: 0.85rem;">
                        僅限「random (隨機)」類型事件需要設定觸發時期
                    </div>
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
                        （提示：基本無身分限制的選項建議至少設定 2 題，避免遊戲死鎖）
                    </span>
                </div>
                <button type="button" id="addOptionBtn" class="pixel-btn" style="padding: 5px 12px; font-size: 0.9rem;">
                    <i class="fa-solid fa-plus"></i> 新增選項
                </button>
            </div>

            <div id="options-container" class="d-flex flex-column gap-3 mt-3">
                {{-- 預設兩組基本選項 --}}
                @for ($i = 0; $i < 2; $i++)
                    <div class="option-row p-3 rounded" style="background: var(--bg-deep); border: 1px solid var(--border-dark);">
                    <div class="row g-2">
                        {{-- 第一行：選項文字 (content) 與 身分限制 (required_class) --}}
                        <div class="col-md-8">
                            <label class="form-label small text-gold-light">選項按鈕文字 (content) <span class="text-danger">*</span></label>
                            <input type="text" name="options[{{ $i }}][content]" class="form-control form-control-sm"
                                style="background: var(--panel-dark); color: var(--text-main); border-color: var(--border-main);"
                                required placeholder="例如：默默把老師的扣除額盲區筆記抄下來...">
                        </div>
                        <div class="col-md-4">
                            <label class="form-label small" style="color: var(--text-muted);">身分限制 (required_class)</label>
                            <select name="options[{{ $i }}][required_class]" class="form-select form-select-sm"
                                style="background: var(--panel-dark); color: var(--text-main); border-color: var(--border-main);">
                                <option value="">無限制 (所有人可選)</option>
                                <option value="graduate">graduate【優化畢業生】</option>
                                <option value="beginner">beginner【轉職初心勇者】</option>
                                <option value="survivor">survivor【輪班星人倖存者】</option>
                                <option value="veteran">veteran【滿級重練大佬】</option>
                            </select>
                        </div>

                        {{-- 第二行：四大數值變化 (-15 ~ 15 / 0 ~ 4) --}}
                        <div class="col-md-3">
                            <label class="form-label small text-muted">程式力 (code_power)</label>
                            <input type="number" name="options[{{ $i }}][code_power_change]" class="form-control form-control-sm stat-input"
                                min="-15" max="15" value="0"
                                style="background: var(--panel-dark); color: var(--text-main); border-color: var(--border-main);">
                        </div>
                        <div class="col-md-3">
                            <label class="form-label small text-muted">理智值 (san_change)</label>
                            <input type="number" name="options[{{ $i }}][san_change]" class="form-control form-control-sm stat-input"
                                min="-15" max="15" value="0"
                                style="background: var(--panel-dark); color: var(--text-main); border-color: var(--border-main);">
                        </div>
                        <div class="col-md-3">
                            <label class="form-label small text-muted">肝指數 (liver_change)</label>
                            <input type="number" name="options[{{ $i }}][liver_change]" class="form-control form-control-sm stat-input"
                                min="-15" max="15" value="0"
                                style="background: var(--panel-dark); color: var(--text-main); border-color: var(--border-main);">
                        </div>
                        <div class="col-md-3">
                            <label class="form-label small text-muted">出勤率 (attendance)</label>
                            <input type="number" name="options[{{ $i }}[attendance_delta]" class="form-control form-control-sm attendance-input"
                                min="0" max="4" value="0"
                                style="background: var(--panel-dark); color: var(--text-main); border-color: var(--border-main);"
                                placeholder="0 ~ 4">
                        </div>

                        {{-- 第三行：選擇後結果回饋文字 (result_text) 與 刪除按鈕 --}}
                        <div class="col-md-11">
                            <label class="form-label small text-muted">選擇後的結果回饋文字 (result_text)</label>
                            <input type="text" name="options[{{ $i }}][result_text]" class="form-control form-control-sm"
                                style="background: var(--panel-dark); color: var(--text-main); border-color: var(--border-main);"
                                placeholder="例如：你振筆疾書，程式力大增，但理智值稍微下降了...">
                        </div>
                        <div class="col-md-1 d-flex align-items-end justify-content-end">
                            <button type="button" class="pixel-btn pixel-btn-danger remove-option-btn w-100" style="padding: 5px; font-size: 0.8rem;" title="刪除此選項">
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
    </form>
</div>
@endsection