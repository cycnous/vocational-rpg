$(document).ready(function () {
    const $container = $('#options-container');
    if ($container.length === 0) return;

    let optionIndex = $container.find('.option-row').length;
    const $addBtn = $('#addOptionBtn');

    // 點擊「新增選項」
    if ($addBtn.length > 0) {
        $addBtn.on('click', function () {
            const $row = $(`
                <div class="option-row p-3 rounded" style="background: var(--bg-deep); border: 1px solid var(--border-dark);">
                    <div class="row align-items-end g-2">
                        <div class="col-md-6">
                            <label class="form-label small" style="color: var(--text-muted);">選項文字 <span class="text-danger">*</span></label>
                            <input type="text" name="options[${optionIndex}][option_text]" class="form-control form-control-sm" 
                                   style="background: var(--panel-dark); color: var(--text-main); border-color: var(--border-main);"
                                   required placeholder="請輸入選項行動敘述...">
                        </div>
                        <div class="col-md-3">
                            <label class="form-label small" style="color: var(--text-muted);">限定背景/職業 (選填)</label>
                            <input type="text" name="options[${optionIndex}][required_class]" class="form-control form-control-sm" 
                                   style="background: var(--panel-dark); color: var(--text-main); border-color: var(--border-main);"
                                   placeholder="留空代表所有人可選">
                        </div>
                        <div class="col-md-2">
                            <label class="form-label small" style="color: var(--text-muted);">跳轉事件 ID (選填)</label>
                            <input type="number" name="options[${optionIndex}][next_event_id]" class="form-control form-control-sm" 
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
            `);

            $container.append($row);
            optionIndex++;
            updateRemoveButtons();
        });
    }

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

    function updateRemoveButtons() {
        const $rows = $container.find('.option-row');
        $rows.each(function () {
            const $btn = $(this).find('.remove-option-btn');
            $btn.prop('disabled', $rows.length === 1);
            $btn.css('opacity', $rows.length === 1 ? '0.5' : '1');
        });
    }
});