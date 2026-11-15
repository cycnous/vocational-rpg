@extends('layouts.app')

@section('content')
<div class="row justify-content-center">
    <div class="col-md-8 col-lg-6">
        <div class="card p-4 p-md-5 border-0 shadow-sm">
            
            <div class="text-center mb-4">
                <h2 class="fw-bold mb-2"><i class="fa-solid fa-laptop-code text-primary"></i> 職訓局求職大冒險</h2>
                <p class="text-muted">三個月的地獄全端特訓，你能順利存活並拿到高薪 Offer 嗎？</p>
            </div>

            <!-- 創角表單 (透過 JS 攔截並呼叫 API) -->
            <form id="start-form">
                @csrf
                <div class="mb-3">
                    <label for="player-name" class="form-label fw-bold">學員暱稱</label>
                    <input type="text" class="form-control" id="player-name" name="name" required placeholder="請輸入你的工程師代號或姓名">
                </div>

                <div class="mb-3">
                    <label for="background-class" class="form-label fw-bold">選擇身分背景</label>
                    <select class="form-select" id="background-class" name="background_class">
                        <option value="graduate">【優化畢業生】 (前傳產/科技裁員族)</option>
                        <option value="beginner">【轉職初心勇者】 (迷茫文商畢業生)</option>
                        <option value="survivor">【輪班星人倖存者】 (血汗產業逃兵)</option>
                        <option value="veteran">【滿級重練大佬】 (斜槓/老手重修)</option>
                    </select>
                </div>

                <!-- 數值預覽即時卡片 -->
                <div class="card bg-light border-0 mb-4 p-3">
                    <h5 class="fw-bold text-primary mb-1" id="bg-title">【優化畢業生】</h5>
                    <p class="text-muted small mb-3" id="bg-desc">前傳產/科技裁員族：領完資遣費來進修的社會歷練者。</p>
                    <div class="row text-center g-2">
                        <div class="col-4">
                            <div class="p-2 bg-white rounded border">
                                <small class="text-muted d-block">初始程式力</small>
                                <strong class="text-success" id="stat-code">35</strong>
                            </div>
                        </div>
                        <div class="col-4">
                            <div class="p-2 bg-white rounded border">
                                <small class="text-muted d-block">初始理智</small>
                                <strong class="text-primary" id="stat-san">100</strong>
                            </div>
                        </div>
                        <div class="col-4">
                            <div class="p-2 bg-white rounded border">
                                <small class="text-muted d-block">初始肝指數</small>
                                <strong class="text-danger" id="stat-liver">90</strong>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="d-grid gap-2">
                    <button type="submit" class="btn btn-primary btn-lg py-3 fw-bold">
                        <i class="fa-solid fa-play me-2"></i> 辦理報到，登入職訓局！
                    </button>
                </div>
            </form>

            <hr class="my-4">

            <div class="text-center">
                <a href="{{ route('game.codex') }}" class="text-decoration-none text-secondary">
                    <i class="fa-solid fa-trophy text-warning"></i> 查看生存排行榜與事件圖鑑
                </a>
            </div>

        </div>
    </div>
</div>
@endsection

@section('scripts')
<script>
    // 定義各背景的詳細資料
    const backgroundData = {
        graduate: {
            name: '【優化畢業生】',
            desc: '前傳產/科技裁員族：領完資遣費來進修的社會歷練者。',
            code_power: 35,
            san_value: 100,
            liver_health: 90
        },
        beginner: {
            name: '【轉職初心勇者】',
            desc: '迷茫文商畢業生：抱著一腔熱血闖進程式森林的新鮮人。',
            code_power: 40,
            san_value: 70,
            liver_health: 100
        },
        survivor: {
            name: '【輪班星人倖存者】',
            desc: '血汗產業逃兵：經歷過大夜班與奧客洗禮的強者。',
            code_power: 45,
            san_value: 85,
            liver_health: 85
        },
        veteran: {
            name: '【滿級重練大佬】',
            desc: '斜槓/老手重修：原本就會寫點 Code 來洗學歷兼交朋友的老江湖。',
            code_power: 65,
            san_value: 90,
            liver_health: 80
        }
    };

    // 當下拉選單切換時，動態更新下方的預覽卡片內容
    const selectElement = document.getElementById('background-class');
    const titleEl = document.getElementById('bg-title');
    const descEl = document.getElementById('bg-desc');
    const codeEl = document.getElementById('stat-code');
    const sanEl = document.getElementById('stat-san');
    const liverEl = document.getElementById('stat-liver');

    selectElement.addEventListener('change', function() {
        const bg = backgroundData[this.value];
        if (bg) {
            titleEl.textContent = bg.name;
            descEl.textContent = bg.desc;
            codeEl.textContent = bg.code_power;
            sanEl.textContent = bg.san_value;
            liverEl.textContent = bg.liver_health;
        }
    });

    // 表單送出處理（串接創角 API）
    document.getElementById('start-form').addEventListener('submit', async function(e) {
        e.preventDefault();

        const name = document.getElementById('player-name').value;
        const background_class = selectElement.value;
        const token = document.querySelector('input[name="_token"]').value;

        try {
            const response = await fetch('/api/game/start', {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'X-CSRF-TOKEN': token
                },
                body: JSON.stringify({ name, background_class })
            });

            const result = await response.json();

            if (result.success) {
                // 創角成功，跳轉到遊戲主畫面，帶入玩家 6 碼隨機碼
                window.location.href = `/game/${result.player.code}`;
            } else {
                alert('創角失敗：' + (result.message || '未知錯誤'));
            }
        } catch (error) {
            console.error('Error:', error);
            alert('伺服器連線發生錯誤，請稍後再試！');
        }
    });
</script>
@endsection