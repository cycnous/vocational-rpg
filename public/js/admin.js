$(document).ready(function () {
    // =========================================================
    // 事件表單：欄位聯動與防呆監聽
    // =========================================================
    const $eventTypeSelect = $('#eventTypeSelect');
    const $triggerWeekInput = $('#triggerWeekInput');
    const $phaseSelect = $('#phaseSelect');
    const $weekRequiredMark = $('#weekRequiredMark');
    const $phaseRequiredMark = $('#phaseRequiredMark');
    const $weekHelpText = $('#weekHelpText');

    if ($eventTypeSelect.length > 0) {
        // 取得已佔用的主線週數陣列 (轉成數字型別確保比對精準)
        const usedWeeks = ($triggerWeekInput.data('used-weeks') || []).map(Number);
        const defaultWeekHelp = $weekHelpText.html();

        // 切換事件類型時的聯動邏輯
        function handleEventTypeChange() {
            const type = $eventTypeSelect.val();

            if (type === 'main') {
                // 1. main -> 必須設定主線週數, 關閉隨機階段
                $triggerWeekInput.prop('disabled', false).prop('required', true).css('opacity', '1');
                $weekRequiredMark.show();

                $phaseSelect.prop('disabled', true).prop('required', false).val('').css('opacity', '0.5');
                $phaseRequiredMark.hide();

            } else if (type === 'random') {
                // 2. random -> 關閉主線週數, 必須設定隨機階段
                $triggerWeekInput.prop('disabled', true).prop('required', false).val('').css('opacity', '0.5');
                $weekRequiredMark.hide();
                $triggerWeekInput.removeClass('is-invalid');
                $weekHelpText.html(defaultWeekHelp).css('color', 'var(--text-muted)');

                $phaseSelect.prop('disabled', false).prop('required', true).css('opacity', '1');
                $phaseRequiredMark.show();

            } else {
                // 3. rescue / recruitment -> 兩者皆關閉
                $triggerWeekInput.prop('disabled', true).prop('required', false).val('').css('opacity', '0.5');
                $weekRequiredMark.hide();
                $triggerWeekInput.removeClass('is-invalid');
                $weekHelpText.html(defaultWeekHelp).css('color', 'var(--text-muted)');

                $phaseSelect.prop('disabled', true).prop('required', false).val('').css('opacity', '0.5');
                $phaseRequiredMark.hide();
            }
        }

        // 即時檢查輸入的主線週數是否合法 (1~12 且未重複)
        $triggerWeekInput.on('input change', function () {
            const val = parseInt($(this).val(), 10);

            if (!val) {
                $(this).removeClass('is-invalid');
                $weekHelpText.html(defaultWeekHelp).css('color', 'var(--text-muted)');
                return;
            }

            if (val < 1 || val > 12) {
                $(this).addClass('is-invalid');
                $weekHelpText.html('<i class="fa-solid fa-circle-xmark"></i> 週數必須介於 1 到 12 之間！').css('color', '#ff6b6b');
            } else if (usedWeeks.includes(val)) {
                $(this).addClass('is-invalid');
                $weekHelpText.html(`<i class="fa-solid fa-circle-xmark"></i> 第 ${val} 週已經有設定過主線事件，不可重複使用！`).css('color', '#ff6b6b');
            } else {
                $(this).removeClass('is-invalid');
                $weekHelpText.html(`<i class="fa-solid fa-circle-check"></i> 第 ${val} 週目前為空檔，可以使用。`).css('color', '#51cf66');
            }
        });

        // 送出表單前的最後攔截防呆
        $('#createEventForm').on('submit', function (e) {
            if (!$triggerWeekInput.prop('disabled') && $triggerWeekInput.hasClass('is-invalid')) {
                e.preventDefault();
                alert('主線週數設定有誤（超出範圍或該週數已被使用），請修正後再儲存！');
                $triggerWeekInput.focus();
            }
        });

        // 綁定切換事件，並在頁面剛載入時先執行一次初始化狀態
        $eventTypeSelect.on('change', handleEventTypeChange);
        handleEventTypeChange();
    }

    // =========================================================
    // 事件表單：動態選項管理與數值範圍防呆
    // =========================================================
    const $container = $('#options-container');
    if ($container.length > 0) {
        let optionIndex = $container.find('.option-row').length;
        const $addBtn = $('#addOptionBtn');

        // 點擊「新增選項」
        $addBtn.on('click', function () {
            const $row = $(`
                <div class="option-row p-3 rounded" style="background: var(--bg-deep); border: 1px solid var(--border-dark);">
                    <div class="row g-2">
                        <div class="col-md-8">
                            <label class="form-label small text-gold-light">選項按鈕文字 (content) <span class="text-danger">*</span></label>
                            <input type="text" name="options[${optionIndex}][content]" class="form-control form-control-sm" 
                                   style="background: var(--panel-dark); color: var(--text-main); border-color: var(--border-main);"
                                   required placeholder="請輸入選項按鈕敘述...">
                        </div>
                        <div class="col-md-4">
                            <label class="form-label small" style="color: var(--text-muted);">身分限制 (required_class)</label>
                            <select name="options[${optionIndex}][required_class]" class="form-select form-select-sm" 
                                    style="background: var(--panel-dark); color: var(--text-main); border-color: var(--border-main);">
                                <option value="">無限制 (所有人可選)</option>
                                <option value="graduate">graduate【優化畢業生】</option>
                                <option value="beginner">beginner【轉職初心勇者】</option>
                                <option value="survivor">survivor【輪班星人倖存者】</option>
                                <option value="veteran">veteran【滿級重練大佬】</option>
                            </select>
                        </div>
                        <div class="col-md-3">
                            <label class="form-label small text-muted">程式力 (code_power)</label>
                            <input type="number" name="options[${optionIndex}][code_power_change]" class="form-control form-control-sm stat-input" 
                                   min="-15" max="15" value="0"
                                   style="background: var(--panel-dark); color: var(--text-main); border-color: var(--border-main);">
                        </div>
                        <div class="col-md-3">
                            <label class="form-label small text-muted">理智值 (san_change)</label>
                            <input type="number" name="options[${optionIndex}][san_change]" class="form-control form-control-sm stat-input" 
                                   min="-15" max="15" value="0"
                                   style="background: var(--panel-dark); color: var(--text-main); border-color: var(--border-main);">
                        </div>
                        <div class="col-md-3">
                            <label class="form-label small text-muted">肝指數 (liver_change)</label>
                            <input type="number" name="options[${optionIndex}][liver_change]" class="form-control form-control-sm stat-input" 
                                   min="-15" max="15" value="0"
                                   style="background: var(--panel-dark); color: var(--text-main); border-color: var(--border-main);">
                        </div>
                        <div class="col-md-3">
                            <label class="form-label small text-muted">出勤率 (attendance)</label>
                            <input type="number" name="options[${optionIndex}][attendance_delta]" class="form-control form-control-sm attendance-input" 
                                   min="0" max="4" value="0"
                                   style="background: var(--panel-dark); color: var(--text-main); border-color: var(--border-main);"
                                   placeholder="0 ~ 4">
                        </div>
                        <div class="col-md-11">
                            <label class="form-label small text-muted">選擇後的結果回饋文字 (result_text)</label>
                            <input type="text" name="options[${optionIndex}][result_text]" class="form-control form-control-sm" 
                                   style="background: var(--panel-dark); color: var(--text-main); border-color: var(--border-main);"
                                   placeholder="請輸入選擇後的劇情回饋...">
                        </div>
                        <div class="col-md-1 d-flex align-items-end justify-content-end">
                            <button type="button" class="pixel-btn pixel-btn-danger remove-option-btn w-100" style="padding: 5px; font-size: 0.8rem;" title="刪除此選項">
                                <i class="fa-solid fa-trash"></i>
                            </button>
                        </div>
                    </div>
                </div>
            `);

            $container.append($row);
            optionIndex++;
            updateRemoveButtons();
        });

        // 事件委派：點擊刪除選項
        $container.on('click', '.remove-option-btn', function () {
            const $rows = $container.find('.option-row');
            if ($rows.length > 1) {
                $(this).closest('.option-row').remove();
                updateRemoveButtons();
            } else {
                alert('至少必須保留一個選項！');
            }
        });

        // 即時數值範圍校驗 (stat-input: -15 ~ 15)
        $container.on('input', '.stat-input', function () {
            let val = parseInt($(this).val(), 10);
            if (isNaN(val)) return;
            if (val < -15) { $(this).val(-15); }
            if (val > 15) { $(this).val(15); }
        });

        // 即時出勤率範圍校驗 (attendance-input: 0 ~ 4)
        $container.on('input', '.attendance-input', function () {
            let val = parseInt($(this).val(), 10);
            if (isNaN(val)) return;
            if (val < 0) { $(this).val(0); }
            if (val > 4) { $(this).val(4); }
        });

        function updateRemoveButtons() {
            const $rows = $container.find('.option-row');
            $rows.each(function () {
                const $btn = $(this).find('.remove-option-btn');
                $btn.prop('disabled', $rows.length === 1);
                $btn.css('opacity', $rows.length === 1 ? '0.5' : '1');
            });
        }
    }
});