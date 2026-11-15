@extends('layouts.app')

@section('styles')
<style>
    /* 筆記本外觀容器 */
    .notebook-container {
        background-color: #FAF7F2;
        border: 1px solid #E6DFD5;
        border-left: 8px solid #3B7A87;
        /* 莫蘭迪藍綠色書脊 */
        box-shadow: 0 10px 30px rgba(0, 0, 0, 0.08);
        border-radius: 12px;
        position: relative;
    }

    .notebook-header {
        border-bottom: 2px dashed #D3C9BE;
        padding-bottom: 15px;
        margin-bottom: 20px;
    }

    /* 歷史週記區塊（像翻閱日誌一樣往下累積） */
    .journal-log {
        max-height: 200px;
        overflow-y: auto;
        font-size: 0.9rem;
        color: #555;
        border-left: 2px solid #3B7A87;
        padding-left: 12px;
        margin-bottom: 20px;
        background: rgba(255, 255, 255, 0.6);
        border-radius: 4px;
        padding: 10px;
    }

    /* 當前週次的打字機文字區域 */
    .diary-content {
        font-family: 'Noto Sans TC', sans-serif;
        line-height: 1.8;
        color: #2C3E50;
        min-height: 90px;
        background: #FFFFFF;
        padding: 15px;
        border-radius: 8px;
        border: 1px solid #E6DFD5;
    }

    /* 數值變動時的閃爍動畫特效 */
    @keyframes statPulse {
        0% {
            transform: scale(1);
        }

        50% {
            transform: scale(1.25);
            color: #28a745;
            font-weight: bold;
        }

        100% {
            transform: scale(1);
        }
    }

    .stat-flash {
        animation: statPulse 0.6s ease-in-out;
    }

    /* 數值飄出特效容器與動畫 */
    .stat-wrapper {
        position: relative;
        display: inline-block;
    }

    @keyframes floatUpAndFade {
        0% {
            opacity: 1;
            transform: translateY(0) scale(1);
        }

        100% {
            opacity: 0;
            transform: translateY(-40px) scale(1.15);
        }
    }

    .floating-diff {
        position: absolute;
        top: -10px;
        right: -25px;
        animation: floatUpAndFade 1.5s ease-out forwards;
        pointer-events: none;
        font-weight: bold;
        font-size: 0.9rem;
        z-index: 10;
    }
</style>
@endsection

@section('content')
<div class="row justify-content-center">
    <div class="col-md-8">

        <!-- 筆記本主容器 -->
        <div class="notebook-container p-4 p-md-5" id="game-container">

            <!-- 1. 筆記本上方：即時狀態列 -->
            <div class="notebook-header d-flex justify-content-between align-items-center flex-wrap gap-2">
                <div>
                    <span class="badge bg-dark fs-6" id="week-badge">第 {{ $player->current_week }} 週</span>
                    <span class="ms-2 fw-bold text-secondary"><i class="fa-solid fa-user-graduate"></i> {{ $player->name }}</span>
                    <span class="badge bg-info text-dark ms-2">{{ $player->background_class }}</span>
                </div>
                <div class="d-flex gap-4 fs-6">
                    <div>💻 程式力: <span class="stat-wrapper"><span id="stat-code" class="fw-bold text-success">{{ $player->code_power }}</span></span></div>
                    <div>🧠 理智: <span class="stat-wrapper"><span id="stat-san" class="fw-bold text-primary">{{ $player->san_value }}</span></span></div>
                    <div>🍺 肝指數: <span class="stat-wrapper"><span id="stat-liver" class="fw-bold text-danger">{{ $player->liver_health }}</span></span></div>
                </div>
            </div>

            <!-- 2. 歷史日記紀錄區 -->
            <div class="journal-log" id="journal-history">
                <div class="text-muted fst-italic"><i class="fa-solid fa-book-open"></i> 筆記本翻開了，紀錄著妳在職訓局的點滴...</div>
            </div>

            <!-- 3. 本週事件與打字機內文區 -->
            <div class="mb-4">
                <h4 class="fw-bold text-dark mb-2" id="event-title">{{ $currentEvent->title ?? '載入中...' }}</h4>
                <div class="diary-content fs-5" id="typewriter-text">正在翻閱本週行事曆...</div>
            </div>

            <!-- 4. 選項按鈕區 -->
            <div class="d-grid gap-2" id="options-container">
                @if(isset($currentEvent) && $currentEvent->options)
                @foreach($currentEvent->options as $opt)
                <button class="btn btn-outline-dark text-start py-2 px-3 option-btn" data-id="{{ $opt->id }}">
                    <i class="fa-solid fa-pen-nib me-2 text-primary"></i> {{ $opt->content }}
                </button>
                @endforeach
                @endif
            </div>

        </div>

    </div>
</div>
@endsection

@section('scripts')
<script>
    const playerCode = "{{ $player->code }}";

    document.addEventListener("DOMContentLoaded", function() {
        // 頁面載入完成後，自動向後端 API 請求當前週次的事件
        loadCurrentEvent();
    });

    // ==========================================
    // 1. 核心工具：打字機逐字特效函式
    // ==========================================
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

    // ==========================================
    // 2. 載入當前週次事件 API
    // ==========================================
    async function loadCurrentEvent() {
        try {
            const response = await fetch(`/api/game/event/${playerCode}`);
            const data = await response.json();

            if (!data.success) {
                alert('無法載入事件：' + (data.message || '未知錯誤'));
                return;
            }

            // 更新上方狀態列的週數
            document.getElementById('week-badge').innerText = `第 ${data.week} 週`;

            const event = data.event;
            if (event) {
                document.getElementById('event-title').innerText = event.title;

                // 用打字機特效印出事件描述
                typeWriter('typewriter-text', event.description, 20, () => {
                    const optionsBox = document.getElementById('options-container');
                    optionsBox.innerHTML = '';

                    // 動態產生選項按鈕
                    event.options.forEach(opt => {
                        const btn = document.createElement('button');
                        btn.className = 'btn btn-outline-dark text-start py-2 px-3 option-btn mb-2';
                        btn.setAttribute('data-id', opt.id);
                        btn.innerHTML = `<i class="fa-solid fa-pen-nib me-2 text-primary"></i> ${opt.content}`;
                        optionsBox.appendChild(btn);
                    });
                    bindOptionEvents();
                });
            }
        } catch (error) {
            console.error('載入事件失敗：', error);
        }
    }

    // ==========================================
    // 3. 綁定選項按鈕點擊事件
    // ==========================================
    function bindOptionEvents() {
        document.querySelectorAll('.option-btn').forEach(btn => {
            btn.onclick = function() {
                const optionId = this.getAttribute('data-id');
                const optionText = this.innerText; // 直接抓取按鈕上的文字
                makeChoice(optionId, optionText);
            };
        });
    }

    // ==========================================
    // 4. 點擊選項後的非同步互動流程
    // ==========================================
    async function makeChoice(optionId, optionText) {
        const optionsBox = document.getElementById('options-container');
        const eventTitle = document.getElementById('event-title').innerText; // 取得當前事件標題

        optionsBox.innerHTML = '<p class="text-muted text-center py-2"><i class="fa-solid fa-spinner fa-spin"></i> 正在寫下本週筆記與結算數值...</p>';

        try {
            const response = await fetch('/api/game/choice', {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'Accept': 'application/json',
                    'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content')
                },
                body: JSON.stringify({
                    player_code: playerCode,
                    option_id: optionId
                })
            });

            const data = await response.json();

            if (!data.success) {
                alert(data.message || '操作失敗');
                return;
            }

            // 檢查遊戲是否結束（觸發結算跳轉）
            if (data.game_over) {
                window.location.href = `/game/result/${data.record.code}`;
                return;
            }

            // 1. 將完整的週記內容（事件 + 選擇 + 結果）寫入上方歷史日記
            const historyBox = document.getElementById('journal-history');
            historyBox.innerHTML += `
            <div class="mb-3 pb-2 border-bottom border-secondary-subtle">
                <div class="fw-bold text-dark"><i class="fa-solid fa-book-bookmark text-primary"></i> 第 ${data.player.current_week - 1} 週：${eventTitle}</div>
                <div class="text-secondary small ms-3">👉 抉擇：${optionText}</div>
                <div class="text-muted small ms-3 fst-italic">💬 記事：${data.result_text}</div>
            </div>
        `;
            historyBox.scrollTop = historyBox.scrollHeight;

            // 2. 更新上方狀態列（帶有數值閃爍特效）
            updateStatusBarWithAnimation(data.player);

            // 3. 載入下一週事件並執行打字機特效
            if (data.next_event) {
                document.getElementById('event-title').innerText = data.next_event.title;
                typeWriter('typewriter-text', data.next_event.description, 20, () => {
                    optionsBox.innerHTML = '';
                    data.next_event.options.forEach(opt => {
                        const newBtn = document.createElement('button');
                        newBtn.className = 'btn btn-outline-dark text-start py-2 px-3 option-btn mb-2';
                        newBtn.setAttribute('data-id', opt.id);
                        newBtn.innerHTML = `<i class="fa-solid fa-pen-nib me-2 text-primary"></i> ${opt.content}`;
                        optionsBox.appendChild(newBtn);
                    });
                    bindOptionEvents();
                });
            } else {
                loadCurrentEvent();
            }

        } catch (error) {
            console.error('送出失敗：', error);
            alert('伺服器連線發生錯誤，請稍後再試');
        }
    }

    // ==========================================
    // 5. 數值變動閃爍與飄出特效
    // ==========================================
    function updateStatusBarWithAnimation(newPlayer) {
        updateStatWithFlash('stat-code', newPlayer.code_power);
        updateStatWithFlash('stat-san', newPlayer.san_value);
        updateStatWithFlash('stat-liver', newPlayer.liver_health);
        document.getElementById('week-badge').innerText = `第 ${newPlayer.current_week} 週`;
    }

    function updateStatWithFlash(elementId, newValue) {
        const el = document.getElementById(elementId);
        const oldValue = parseInt(el.innerText) || 0;
        const diff = newValue - oldValue; // 計算變動差值

        el.innerText = newValue;

        if (diff !== 0) {
            // 1. 數字本體放大閃爍
            el.classList.add('stat-flash');
            setTimeout(() => {
                el.classList.remove('stat-flash');
            }, 600);

            // 2. 動態產生飄出的小數字 (+5 或 -2)
            const wrapper = el.closest('.stat-wrapper');
            if (wrapper) {
                const badge = document.createElement('span');
                // 大於 0 顯示綠色正數，小於 0 顯示紅色負數
                badge.className = `floating-diff ${diff > 0 ? 'text-success' : 'text-danger'}`;
                badge.innerText = (diff > 0 ? '+' + diff : diff);

                wrapper.appendChild(badge);

                // 動畫結束（0.8秒後）自動從 DOM 移除該元素
                setTimeout(() => {
                    badge.remove();
                }, 800);
            }
        }
    }
</script>
@endsection