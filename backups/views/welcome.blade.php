@extends('layouts.app')

@section('styles')
<style>
    /* Cyberpunk Notion 風格首頁容器 */
    .cyber-welcome-card {
        background-color: #161b22;
        border: 1px solid #30363d !important;
        border-radius: 12px;
        box-shadow: 0 8px 24px rgba(0, 0, 0, 0.5);
        color: #c9d1d9;
    }

    .form-control,
    .form-select {
        background-color: #0d1117 !important;
        border-color: #30363d !important;
        color: #c9d1d9 !important;
    }

    .form-control:focus,
    .form-select:focus {
        border-color: #58a6ff !important;
        box-shadow: 0 0 0 0.25rem rgba(88, 166, 255, 0.25);
        color: #c9d1d9 !important;
    }

    .preview-box {
        background-color: #090d12 !important;
        border: 1px solid #30363d !important;
    }
</style>
@endsection

@section('content')
<div class="row justify-content-center">
    <div class="col-md-8 col-lg-6">
        <div class="cyber-welcome-card p-4 p-md-5">

            <div class="text-center mb-4">
                <h2 class="fw-bold mb-2 text-light"><i class="fa-solid fa-terminal text-success me-2"></i>職訓局求職大冒險</h2>
                <p class="text-secondary font-monospace small"># Cyberpunk Notion Edition - git init & survival</p>
            </div>

            <!-- 創角表單 -->
            <form id="start-form">
                @csrf
                <div class="mb-3">
                    <label for="player-name" class="form-label fw-bold text-light">學員暱稱</label>
                    <input type="text" class="form-control" id="player-name" name="name" required placeholder="請輸入你的工程師代號或姓名">
                </div>

                <div class="mb-3">
                    <label for="background-class" class="form-label fw-bold text-light">選擇身分背景</label>
                    <select class="form-select" id="background-class" name="background_class">
                        <option value="graduate">【優化畢業生】 (前傳產/科技裁員族)</option>
                        <option value="beginner">【轉職初心勇者】 (迷茫文商畢業生)</option>
                        <option value="survivor">【輪班星人倖存者】 (血汗產業逃兵)</option>
                        <option value="veteran">【滿級重練大佬】 (斜槓/老手重修)</option>
                    </select>
                </div>

                <!-- 數值預覽即時卡片 -->
                <div class="preview-box rounded p-3 mb-4">
                    <h5 class="fw-bold text-info mb-1" id="bg-title">【優化畢業生】</h5>
                    <p class="text-secondary small mb-3" id="bg-desc">前傳產/科技裁員族：領完資遣費來進修的社會歷練者。</p>
                    <div class="row text-center g-2 font-monospace">
                        <div class="col-4">
                            <div class="p-2 bg-dark rounded border border-secondary">
                                <small class="text-secondary d-block">初始程式力</small>
                                <strong class="text-success" id="stat-code">35</strong>
                            </div>
                        </div>
                        <div class="col-4">
                            <div class="p-2 bg-dark rounded border border-secondary">
                                <small class="text-secondary d-block">初始理智值</small>
                                <strong class="text-info" id="stat-san">100</strong>
                            </div>
                        </div>
                        <div class="col-4">
                            <div class="p-2 bg-dark rounded border border-secondary">
                                <small class="text-secondary d-block">初始健康值</small>
                                <strong class="text-danger" id="stat-liver">90</strong>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="d-grid gap-2">
                    <button type="submit" class="btn btn-success btn-lg py-3 fw-bold text-dark">
                        <i class="fa-solid fa-code-commit me-2"></i> git init - 辦理報到，登入職訓局！
                    </button>
                </div>
            </form>

            <hr class="my-4 border-secondary">

            <div class="text-center">
                <a href="{{ route('game.codex') }}" class="text-decoration-none text-info">
                    <i class="fa-solid fa-trophy text-warning me-1"></i> 查看生存排行榜與事件圖鑑
                </a>
            </div>

        </div>
    </div>
</div>
@endsection

@section('scripts')
<script>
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
                body: JSON.stringify({
                    name,
                    background_class
                })
            });
            const result = await response.json();
            if (result.success) {
                window.location.href = `/game/${result.player.player_code}`;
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