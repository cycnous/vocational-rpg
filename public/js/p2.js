document.addEventListener("DOMContentLoaded", function () {
    // 此時 window.playerCode 已經由 game.blade.php 成功傳入
    if (!window.playerCode) {
        console.error("找不到 playerCode，無法進行遊戲 API 呼叫！");
        return;
    }

    loadCurrentEvent();
    initLogAccordion();
});

// 1. 打字機逐字特效
function typeWriter(elementId, text, speed = 20, callback = null) {
    const el = document.getElementById(elementId);
    if (!el) return;
    el.innerHTML = '';
    let i = 0;

    function typing() {
        if (i < text.length) {
            el.innerHTML += text.charAt(i);
            i++;
            setTimeout(typing, speed);
        } else if (callback) {
            callback();
        }
    }
    typing();
}

// 2. 載入當前事件 (API)
async function loadCurrentEvent() {
    try {
        const response = await fetch(`/api/game/event/${window.playerCode}`);
        const data = await response.json();
        if (!data.success) {
            console.error('無法載入事件：', data.message);
            return;
        }

        document.getElementById('current-week').innerText = String(data.week).padStart(2, '0');
        document.getElementById('current-part').innerText = data.part;
        document.getElementById('progress-week').innerText = String(data.week).padStart(2, '0');

        const completedParts = (data.week - 1) * 2 + (data.part - 1);
        document.getElementById('adventure-progress-bar').style.width = (completedParts / 24 * 100) + '%';

        const event = data.event;
        if (event) {
            document.getElementById('event-title').innerText = event.title;

            // 新增：動態切換事件圖片
            // 改用 window.location.origin 來確保一定會有完整的網域與 Port (127.0.0.1:8000)
            const eventImage = document.getElementById('event-image');
            if (eventImage) {
                const imageName = event.image_name ? event.image_name : 'default';

                // 取得根網址 (例如 http://127.0.0.1:8000)
                const baseUrl = window.location.origin;

                // 組合出完整的圖片網址（如果你的專案在子目錄，可再加上對應資料夾，否則直接對應 public/images/）
                eventImage.src = `${baseUrl}/images/events/${imageName}.png`;

                // 也可以透過 console 檢查組出來的路徑是否正確
                // console.log("Event Image URL:", eventImage.src);
            }

            typeWriter('typewriter-text', event.description, 20, () => {
                const optionsBox = document.getElementById('options-container');
                optionsBox.innerHTML = '';
                event.options.forEach((opt, index) => {
                    const letters = ['A', 'B', 'C', 'D'];
                    const btn = document.createElement('button');
                    btn.type = 'button';
                    btn.className = 'event-option-btn option-btn mb-2';
                    btn.setAttribute('data-id', opt.id);
                    btn.innerHTML = `
                        <span class="option-letter pixel-text">${letters[index] || '•'}</span>
                        <span class="option-text">${opt.content}</span>
                    `;
                    optionsBox.appendChild(btn);
                });
                bindOptionEvents();
            });
        }
    } catch (error) {
        console.error('載入事件連線失敗：', error);
    }
}

// 3. 綁定選項按鈕
function bindOptionEvents() {
    document.querySelectorAll('.option-btn').forEach(btn => {
        btn.onclick = function () {
            const optionId = this.getAttribute('data-id');
            makeChoice(optionId);
        };
    });
}

// 4. 做出抉擇與送出 API
async function makeChoice(optionId) {
    const optionsBox = document.getElementById('options-container');
    optionsBox.innerHTML = '<p class="text-secondary text-center py-2"><i class="fa-solid fa-spinner fa-spin text-success"></i> 正在執行 git commit 並結算數值...</p>';

    try {
        const response = await fetch('/api/game/choice', {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
                'Accept': 'application/json',
                'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content')
            },
            body: JSON.stringify({
                player_code: window.playerCode,
                option_id: optionId
            })
        });

        const data = await response.json();
        if (!data.success) {
            alert(data.message || '操作失敗');
            loadCurrentEvent();
            return;
        }

        if (data.game_over) {
            window.location.href = `/game/result/${data.record.player_code}`;
            return;
        }

        const logList = document.getElementById('adventure-log-list');
        if (data.latest_log) {
            // 移除"無冒險紀錄，快展開第一場冒險吧！"
            const emptyState = document.getElementById('adventure-log-empty');
            if (emptyState) {
                emptyState.remove();
            }

            logList.querySelectorAll('.adventure-log-item').forEach(item => {
                item.classList.remove('active');
                item.querySelector('.adventure-log-detail').hidden = true;
                item.querySelector('.log-toggle-icon').innerText = '▼';
                item.querySelector('.adventure-log-toggle').setAttribute('aria-expanded', 'false');
            });

            const newLogHtml = `
                <article class="adventure-log-item active">
                    <button type="button" class="adventure-log-toggle" aria-expanded="true">
                        <span class="log-week pixel-text">WEEK ${String(data.latest_log.week_number).padStart(2, '0')} · PART ${data.latest_log.part_number}</span>
                        <span class="log-event-title">${data.latest_log.event_title}</span>
                        <span class="log-toggle-icon" aria-hidden="true">▲</span>
                    </button>
                    <div class="adventure-log-detail">
                        <p class="log-choice"><strong>我的選擇：</strong>${data.latest_log.chosen_option}</p>
                        <p class="log-result mb-0">
                            <strong>數值結算：</strong>
                            Code: ${data.latest_log.code_power_delta >= 0 ? '+' + data.latest_log.code_power_delta : data.latest_log.code_power_delta} | 
                            San: ${data.latest_log.san_delta >= 0 ? '+' + data.latest_log.san_delta : data.latest_log.san_delta} | 
                            Liver: ${data.latest_log.liver_delta >= 0 ? '+' + data.latest_log.liver_delta : data.latest_log.liver_delta}
                        </p>
                    </div>
                </article>
            `;
            logList.insertAdjacentHTML('afterbegin', newLogHtml);
            initLogAccordion();
        }

        updateStatusBarWithAnimation(data.player);

        if (data.next_event) {
            document.getElementById('event-title').innerText = data.next_event.title;
            typeWriter('typewriter-text', data.next_event.description, 20, () => {
                optionsBox.innerHTML = '';
                data.next_event.options.forEach((opt, index) => {
                    const letters = ['A', 'B', 'C', 'D'];
                    const newBtn = document.createElement('button');
                    newBtn.type = 'button';
                    newBtn.className = 'event-option-btn option-btn mb-2';
                    newBtn.setAttribute('data-id', opt.id);
                    newBtn.innerHTML = `
                        <span class="option-letter pixel-text">${letters[index] || '•'}</span>
                        <span class="option-text">${opt.content}</span>
                    `;
                    optionsBox.appendChild(newBtn);
                });
                bindOptionEvents();
            });
        } else {
            loadCurrentEvent();
        }

    } catch (error) {
        console.error('送出失敗：', error);
        alert('伺服器連線發生錯誤');
        loadCurrentEvent();
    }
}

// 5. 數值閃爍、飄出特效及進度條連動
function updateStatusBarWithAnimation(newPlayer) {
    updateStatWithFlash('stat-code', newPlayer.code_power, 'adventure-program-bar', 100);
    updateStatWithFlash('stat-san', newPlayer.san_value, 'adventure-sanity-bar', 100);
    updateStatWithFlash('stat-liver', newPlayer.liver_health, 'adventure-health-bar', 100);
    updateStatWithFlash('stat-attend', newPlayer.attendance_hours, 'adventure-attendance-bar', 24);

    document.getElementById('current-week').innerText = String(newPlayer.current_week).padStart(2, '0');
    document.getElementById('current-part').innerText = newPlayer.current_part ?? 1;
    document.getElementById('progress-week').innerText = String(newPlayer.current_week).padStart(2, '0');

    const completedParts = (newPlayer.current_week - 1) * 2 + ((newPlayer.current_part ?? 1) - 1);
    document.getElementById('adventure-progress-bar').style.width = (completedParts / 24 * 100) + '%';
}

function updateStatWithFlash(elementId, newValue, barId, maxVal) {
    const el = document.getElementById(elementId);
    if (!el) return;
    const oldValue = parseInt(el.innerText) || 0;
    const diff = newValue - oldValue;
    el.innerText = newValue;

    const bar = document.getElementById(barId);
    if (bar) {
        const pct = Math.min(100, Math.max(0, (newValue / maxVal) * 100));
        bar.style.width = pct + '%';
    }

    if (diff !== 0) {
        el.classList.add('stat-flash');
        setTimeout(() => { el.classList.remove('stat-flash'); }, 600);

        const wrapper = el.closest('.stat-wrapper');
        if (wrapper) {
            const badge = document.createElement('span');
            badge.className = `floating-diff ${diff > 0 ? 'text-success' : 'text-danger'}`;
            badge.innerText = (diff > 0 ? '+' + diff : diff);
            wrapper.appendChild(badge);
            setTimeout(() => { badge.remove(); }, 800);
        }
    }
}

// 6. 請假功能
async function takeLeave() {
    const result = await Swal.fire({
        title: '確定要申請半天假嗎？',
        text: '這將會消耗本週的事件機會，累積 +4 小時出勤異常，但能稍微恢復 San 值與健康值！',
        icon: 'warning',
        showCancelButton: true,
        confirmButtonColor: '#3085d6',
        cancelButtonColor: '#d33',
        confirmButtonText: '確定請假',
        cancelButtonText: '再撐一下'
    });

    if (!result.isConfirmed) return;

    // 💡 加上這行檢查 window.playerCode 是否為空
    console.log("目前準備請假的 player_code:", window.playerCode);

    const csrfToken = document.querySelector('meta[name="csrf-token"]')?.getAttribute('content');
    console.log("目前的 CSRF Token:", csrfToken);

    const optionsBox = document.getElementById('options-container');
    optionsBox.innerHTML = '<p class="text-secondary text-center py-2"><i class="fa-solid fa-spinner fa-spin text-warning"></i> 正在向班導登記請假並更新打卡紀錄...</p>';

    try {
        const response = await fetch('/api/game/leave', {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
                'Accept': 'application/json',
                'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content')
            },
            body: JSON.stringify({ player_code: window.playerCode })
        });

        const data = await response.json();
        if (!data.success) {
            Swal.fire({
                icon: 'error',
                title: '無法請假',
                text: data.message || '目前無法申請半天假！',
                confirmButtonText: '我知道了'
            });
            loadCurrentEvent();
            return;
        }

        if (data.game_over) {
            window.location.href = `/game/result/${data.record.player_code}`;
            return;
        }

        const logList = document.getElementById('adventure-log-list');
        if (data.latest_log) {
            logList.querySelectorAll('.adventure-log-item').forEach(item => {
                item.classList.remove('active');
                item.querySelector('.adventure-log-detail').hidden = true;
                item.querySelector('.log-toggle-icon').innerText = '▼';
                item.querySelector('.adventure-log-toggle').setAttribute('aria-expanded', 'false');
            });

            const newLogHtml = `
                <article class="adventure-log-item active">
                    <button type="button" class="adventure-log-toggle" aria-expanded="true">
                        <span class="log-week pixel-text">WEEK ${String(data.latest_log.week_number).padStart(2, '0')} · PART ${data.latest_log.part_number}</span>
                        <span class="log-event-title">${data.latest_log.event_title}</span>
                        <span class="log-toggle-icon" aria-hidden="true">▲</span>
                    </button>
                    <div class="adventure-log-detail">
                        <p class="log-choice"><strong>我的選擇：</strong>${data.latest_log.chosen_option}</p>
                        <p class="log-result mb-0"><strong>數值結算：</strong>Code: +0 | San: +${data.latest_log.san_delta} | Liver: +${data.latest_log.liver_delta} (時數 +4hr)</p>
                    </div>
                </article>
            `;
            logList.insertAdjacentHTML('afterbegin', newLogHtml);
            initLogAccordion();
        }

        updateStatusBarWithAnimation(data.player);
        loadCurrentEvent();

    } catch (error) {
        console.error('請假送出失敗：', error);
        alert('伺服器連線發生錯誤');
        loadCurrentEvent();
    }
}

// 7. 冒險日誌點擊展開/收合互動
function initLogAccordion() {
    document.querySelectorAll('.adventure-log-toggle').forEach(button => {
        button.onclick = function () {
            const item = this.closest('.adventure-log-item');
            const detail = item.querySelector('.adventure-log-detail');
            const icon = item.querySelector('.log-toggle-icon');
            const isExpanded = this.getAttribute('aria-expanded') === 'true';

            document.querySelectorAll('.adventure-log-item').forEach(i => {
                i.classList.remove('active');
                i.querySelector('.adventure-log-detail').hidden = true;
                i.querySelector('.log-toggle-icon').innerText = '▼';
                i.querySelector('.adventure-log-toggle').setAttribute('aria-expanded', 'false');
            });

            if (!isExpanded) {
                item.classList.add('active');
                detail.hidden = false;
                icon.innerText = '▲';
                this.setAttribute('aria-expanded', 'true');
            }
        };
    });
}