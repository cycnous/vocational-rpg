@extends('layouts.app')

@section('styles')
<style>
    /* Cyberpunk Notion 卡片與終端機外觀 */
    .cyber-card {
        background-color: #161b22 !important;
        border: 1px solid #30363d !important;
        border-radius: 10px;
        box-shadow: 0 4px 20px rgba(0, 0, 0, 0.4);
        color: #c9d1d9;
    }

    .terminal-sidebar {
        background-color: #090d12;
        border: 1px solid #30363d;
        border-radius: 8px;
        font-family: 'Fira Code', monospace;
        font-size: 0.85rem;
        color: #3fb950;
        max-height: 480px;
        overflow-y: auto;
    }

    .diary-content {
        font-family: 'Fira Code', 'Noto Sans TC', monospace;
        line-height: 1.8;
        color: #c9d1d9;
        min-height: 100px;
        background: #0d1117;
        padding: 15px;
        border-radius: 8px;
        border: 1px solid #30363d;
    }

    /* 數值閃爍動畫 */
    @keyframes statPulse {
        0% {
            transform: scale(1);
        }

        50% {
            transform: scale(1.25);
            color: #3fb950;
            font-weight: bold;
        }

        100% {
            transform: scale(1);
        }
    }

    .stat-flash {
        animation: statPulse 0.6s ease-in-out;
    }

    .stat-wrapper {
        position: relative;
        display: inline-block;
    }

    /* 數值飄出動畫 */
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
<div class="container py-4">
    <div class="row g-4">

        <!-- 左側：Sprint 任務看板 (Notion / Cyberpunk 風格) -->
        <div class="col-lg-7">
            <div class="cyber-card p-4 mb-3">
                <div class="d-flex justify-content-between align-items-center border-bottom border-secondary pb-3 mb-3">
                    <div>
                        <span class="badge bg-success text-dark fs-6 font-monospace" id="week-badge">第 {{ $player->current_week }} 週</span>
                        <span class="ms-2 fw-bold text-light"><i class="fa-solid fa-user-ninja text-info"></i> {{ $player->name }}</span>
                        <span class="badge bg-secondary text-light ms-2 font-monospace">{{ $player->background_class }}</span>
                    </div>
                    <div class="d-flex gap-3 small font-monospace">
                        <div>💻 Code: <span class="stat-wrapper"><span id="stat-code" class="text-success fw-bold">{{ $player->code_power }}</span></span></div>
                        <div>🧠 San: <span class="stat-wrapper"><span id="stat-san" class="text-info fw-bold">{{ $player->san_value }}</span></span></div>
                        <div>🍺 Liver: <span class="stat-wrapper"><span id="stat-liver" class="text-danger fw-bold">{{ $player->liver_health }}</span></span></div>
                        <div>📆 Attendance: <span class="stat-wrapper"><span id="stat-attend" class="text-danger fw-bold">{{ $player->attendance_hours }}</span></span></div>
                    </div>
                </div>

                <div class="d-flex justify-content-between align-items-center mb-3">
                    <!-- 隨時可點擊的常駐請假按鈕 -->
                    <button id="leave-btn" class="btn btn-sm btn-outline-warning font-monospace" onclick="takeLeave()" title="消耗 4 小時出勤額度換取 San+10, Liver+8 (Part 1請假後進入Part 2，Part 2請假後進入下週)">
                        <i class="fa-solid fa-bed"></i> 請半天假 (請假時數 +4hr)
                    </button>
                </div>

                <h4 class="fw-bold text-light mb-3" id="event-title">{{ $currentEvent->title ?? '載入中...' }}</h4>
                <div class="diary-content fs-6 mb-4" id="typewriter-text">
                    Initializing sprint environment...
                </div>

                <div class="d-grid gap-2" id="options-container">
                    @if(isset($currentEvent) && $currentEvent->options)
                    @foreach($currentEvent->options as $opt)
                    <button class="btn btn-outline-light text-start py-2 px-3 option-btn border-secondary" data-id="{{ $opt->id }}">
                        <i class="fa-solid fa-terminal text-success me-2"></i> {{ $opt->content }}
                    </button>
                    @endforeach
                    @endif
                </div>
            </div>
        </div>

        <!-- 右側：即時 Git Log 終端機紀錄 -->
        <div class="col-lg-5">
            <div class="terminal-sidebar p-3 flex-grow-1" id="git-log-container">
                <div class="text-muted fst-italic"># On branch feature/survival-rpg</div>
                <div class="text-muted fst-italic mb-2"># Terminal logs initialized...</div>
                @if(isset($player->logs))
                @foreach($player->logs as $log)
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
                @endif
            </div>
        </div>

    </div>
</div>
@endsection

@section('scripts')
<script>
    const playerCode = "{{ $player->player_code }}";

    document.addEventListener("DOMContentLoaded", function() {
        loadCurrentEvent();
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

    // 2. 載入當前事件
    async function loadCurrentEvent() {
        try {
            const response = await fetch(`/api/game/event/${playerCode}`);
            const data = await response.json();
            if (!data.success) {
                alert('無法載入事件：' + (data.message || '未知錯誤'));
                return;
            }

            const partText = data.part === 1 ? '前半場 (Part 1)' : '後半場 (Part 2)';
            document.getElementById('week-badge').innerText = `第 ${data.week} 週 · ${partText}`;

            // 按鈕永遠保持啟用，Part 1 或 Part 2 皆可隨時請假
            const leaveBtn = document.getElementById('leave-btn');
            leaveBtn.disabled = false;
            leaveBtn.classList.remove('opacity-50');

            const event = data.event;
            if (event) {
                document.getElementById('event-title').innerText = event.title;
                typeWriter('typewriter-text', event.description, 20, () => {
                    const optionsBox = document.getElementById('options-container');
                    optionsBox.innerHTML = '';
                    event.options.forEach(opt => {
                        const btn = document.createElement('button');
                        btn.className = 'btn btn-outline-light text-start py-2 px-3 option-btn mb-2 border-secondary';
                        btn.setAttribute('data-id', opt.id);
                        btn.innerHTML = `<i class="fa-solid fa-terminal text-success me-2"></i> ${opt.content}`;
                        optionsBox.appendChild(btn);
                    });
                    bindOptionEvents();
                });
            }
        } catch (error) {
            console.error('載入事件失敗：', error);
        }
    }

    // 3. 綁定按鈕點擊
    function bindOptionEvents() {
        document.querySelectorAll('.option-btn').forEach(btn => {
            btn.onclick = function() {
                const optionId = this.getAttribute('data-id');
                const optionText = this.innerText;
                makeChoice(optionId, optionText);
            };
        });
    }

    // 4. 做出抉擇與送出 API
    async function makeChoice(optionId, optionText) {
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
                    player_code: playerCode,
                    option_id: optionId
                })
            });

            const data = await response.json();
            if (!data.success) {
                alert(data.message || '操作失敗');
                return;
            }

            // 檢查遊戲是否結束
            if (data.game_over) {
                window.location.href = `/game/result/${data.record.player_code}`;
                return;
            }

            // 即時將新的 git commit 寫入右側終端機紀錄
            const logContainer = document.getElementById('git-log-container');
            if (data.latest_log) {
                logContainer.innerHTML += `
        <div class="mb-2 border-bottom border-secondary pb-1">
            <span class="text-warning fw-bold">commit ${data.latest_log.commit_hash}</span>
            <div class="text-warning">[Week ${data.latest_log.week_number} - ${data.latest_log.part_number}] ${data.latest_log.event_title}</div>
            <div class="text-light small ms-2">> 選擇：${data.latest_log.chosen_option}</div>
            <div class="text-success small ms-2">
                Code: ${data.latest_log.code_power_delta >= 0 ? '+' + data.latest_log.code_power_delta : data.latest_log.code_power_delta} | 
                San: ${data.latest_log.san_delta >= 0 ? '+' + data.latest_log.san_delta : data.latest_log.san_delta} | 
                Liver: ${data.latest_log.liver_delta >= 0 ? '+' + data.latest_log.liver_delta : data.latest_log.liver_delta}
            </div>
        </div>
    `;
                logContainer.scrollTop = logContainer.scrollHeight;
            }

            // 更新上方狀態列（帶有閃爍與飄出特效）
            updateStatusBarWithAnimation(data.player);

            // 載入下一週事件與打字機特效
            if (data.next_event) {
                document.getElementById('event-title').innerText = data.next_event.title;
                typeWriter('typewriter-text', data.next_event.description, 20, () => {
                    optionsBox.innerHTML = '';
                    data.next_event.options.forEach(opt => {
                        const newBtn = document.createElement('button');
                        newBtn.className = 'btn btn-outline-light text-start py-2 px-3 option-btn mb-2 border-secondary';
                        newBtn.setAttribute('data-id', opt.id);
                        newBtn.innerHTML = `<i class="fa-solid fa-terminal text-success me-2"></i> ${opt.content}`;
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

    // 5. 數值閃爍與飄出特效
    function updateStatusBarWithAnimation(newPlayer) {
        updateStatWithFlash('stat-code', newPlayer.code_power);
        updateStatWithFlash('stat-san', newPlayer.san_value);
        updateStatWithFlash('stat-liver', newPlayer.liver_health);
        updateStatWithFlash('stat-attend', newPlayer.attendance_hours);
        document.getElementById('week-badge').innerText = `第 ${newPlayer.current_week} 週`;
    }

    function updateStatWithFlash(elementId, newValue) {
        const el = document.getElementById(elementId);
        const oldValue = parseInt(el.innerText) || 0;
        const diff = newValue - oldValue;
        el.innerText = newValue;

        if (diff !== 0) {
            el.classList.add('stat-flash');
            setTimeout(() => {
                el.classList.remove('stat-flash');
            }, 600);

            const wrapper = el.closest('.stat-wrapper');
            if (wrapper) {
                const badge = document.createElement('span');
                badge.className = `floating-diff ${diff > 0 ? 'text-success' : 'text-danger'}`;
                badge.innerText = (diff > 0 ? '+' + diff : diff);
                wrapper.appendChild(badge);
                setTimeout(() => {
                    badge.remove();
                }, 800);
            }
        }
    }

    async function takeLeave() {
        const result = await Swal.fire({
            title: '確定要申請半天假嗎？',
            text: '這將會消耗本週的事件機會，累積 +4 小時出勤異常，但能稍微恢復 San 值與肝指數！',
            icon: 'warning',
            showCancelButton: true,
            confirmButtonColor: '#3085d6',
            cancelButtonColor: '#d33',
            confirmButtonText: '確定請假',
            cancelButtonText: '再撐一下'
        });

        // 如果使用者點了取消或關閉視窗，就直接中斷
        if (!result.isConfirmed) {
            return;
        }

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
                body: JSON.stringify({
                    player_code: playerCode
                })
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

            // 寫入 Git Log 終端機
            const logContainer = document.getElementById('git-log-container');
            if (data.latest_log) {
                logContainer.innerHTML += `
                    <div class="mb-2 border-bottom border-secondary pb-1">
                        <span class="text-warning fw-bold">commit ${data.latest_log.commit_hash}</span>
                        <div class="text-warning">[Week ${data.latest_log.week_number} - ${data.latest_log.part_number}] ${data.latest_log.event_title}</div>
                        <div class="text-light small ms-2">> 選擇：${data.latest_log.chosen_option}</div>
                        <div class="text-success small ms-2">
                            Code: +0 | San: +${data.latest_log.san_delta} | Liver: +${data.latest_log.liver_delta} (時數 +4hr)
                        </div>
                    </div>
                `;
                logContainer.scrollTop = logContainer.scrollHeight;
            }

            updateStatusBarWithAnimation(data.player);
            loadCurrentEvent();

        } catch (error) {
            console.error('請假送出失敗：', error);
            alert('伺服器連線發生錯誤');
            loadCurrentEvent();
        }
    }
</script>
@endsection