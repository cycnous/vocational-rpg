<!DOCTYPE html>
<html lang="zh-Hant">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>職訓局求職大冒險｜Career Survival RPG</title>
    <!-- Bootstrap 5 -->
    <link rel="stylesheet" href="{{ asset('css/bootstrap.bundle.min.css') }}">
    <link rel="stylesheet" href="{{ asset('css/style.css') }}">
</head>

<body>
    <div class="game-container container py-4">
        <!-- =========================================
             HEADER｜遊戲標題
        ========================================== -->
        <header class="game-header border rounded-3 p-3 mb-3">
            <div class="game-title-bar d-flex justify-content-between align-items-center gap-3">
                <!-- 左側：主標題與英文副標題 -->
                <div class="game-logo">
                    <img src="{{ asset('images/icons/background-shield-clear.png') }}" alt="" class="panel-title-icon"
                        aria-hidden="true">
                    <div class="game-logo-text">
                        <h1 class="mb-1">職訓局求職大冒險</h1>
                        <p class="game-title-en mb-0">CAREER SURVIVAL RPG</p>
                    </div>
                </div>

                <!-- 右側：系統狀態與排行榜 -->
                <div class="header-actions">
                    <!-- 系統狀態 -->
                    <div class="system-status">
                        <span class="pixel-text">SYSTEM READY</span>
                    </div>
                    <!-- 排行榜按鈕 -->
                    <a href="{{ route('game.codex') }}" class="ranking-btn pixel-text">
                        <span class="ranking-btn-icon" aria-hidden="true">🏆</span>
                        <span>排行榜</span>
                    </a>
                </div>
            </div>
        </header>

        <!-- =========================
             P1｜遊戲簡介
        ========================== -->
        <section class="game-intro">
            <div class="game-intro-heading">
                <h2 class="game-intro-title"> 冒險者指南｜遊戲簡介</h2>
            </div>
            <div class="game-intro-content">
                <p>
                    歡迎來到職訓局！在這場為期 12 週的求職冒險中，
                    你將化身職訓勇者，面對程式挑戰、課堂日常與各種意想不到的人生抉擇。
                </p>
                <p>
                    每個選擇都可能影響你的能力與最終命運。
                    究竟能成功轉職，還是先被現實 Debug？一切由你決定！
                </p>
                <div class="game-intro-features">
                    <span class="game-intro-tag">12 週冒險</span>
                    <span class="game-intro-tag">事件選擇</span>
                    <span class="game-intro-tag">多重結局</span>
                </div>
            </div>
        </section>

        <!-- =========================================
             MAIN｜P1 角色創建區
        ========================================== -->
        <main id="character-creation" class="game-main">
            <div class="creation-wrapper">
                <!-- 左右欄：7 / 5 -->
                <div class="row g-3 align-items-stretch">
                    <!-- 創角表單 -->
                    <div class="col-lg-7">
                        <form id="start-form" method="POST" action="{{ url('/api/game/start') }}">
                            @csrf
                            <div class="left-content d-flex flex-column h-100 gap-3">
                                <!-- ① 學員資料 -->
                                <section class="panel player-info-panel border rounded-3 p-3">
                                    <div class="panel-heading">
                                        <h2 class="panel-title h5 mb-3"><img
                                                src="{{ asset('images/icons/character-preview-clear.png') }}" alt=""
                                                class="panel-title01-icon" aria-hidden="true">學員資料</h2>
                                    </div>

                                    <div class="player-info-content">
                                        <label for="player-name" class="form-label">請輸入你的冒險者暱稱</label>
                                        <div class="input-group">
                                            <input type="text" id="player-name" name="name" class="form-control"
                                                placeholder="輸入你的暱稱..." maxlength="12" autocomplete="off">
                                            <button type="button" id="random-name-btn"
                                                class="btn btn-outline-secondary random-name-btn">
                                                隨機取名
                                            </button>
                                        </div>
                                    </div>
                                </section>

                                <!-- ② 背景身分選擇 -->
                                <section
                                    class="panel character-panel border rounded-3 p-3 flex-grow-1 d-flex flex-column">
                                    <div class="panel-heading">
                                        <h2 class="panel-title h5 mb-2"><img src="{{ asset('images/icons/status-crystal-clear.png') }}"
                                                alt="" class="panel-title01-icon" aria-hidden="true">選擇背景身分</h2>
                                    </div>
                                    <p class="panel-description text-secondary mb-3">不同的過去，將決定你踏入職訓世界時的起點。</p>

                                    <!-- 四張角色卡片 -->
                                    <div class="row g-3 character-list flex-grow-1">

                                        <!-- 角色 01 -->
                                        <div class="col-6 d-flex">
                                            <button type="button"
                                                class="character-card active border rounded-3 p-3 w-100 h-100 d-flex flex-column align-items-center justify-content-center gap-2 bg-light"
                                                data-character="graduate" aria-pressed="true">
                                                <div class="character-card-image">
                                                    <img src="{{ asset('images/characters/avatars/graduate-04.png') }}" alt="優化畢業生角色圖片"
                                                        class="img-fluid" style="max-height: 125px;">
                                                </div>
                                                <h3 class="character-card-name h6 mb-0">優化畢業生</h3>
                                                <p
                                                    class="character-card-description small text-secondary text-center mb-0">
                                                    職場打怪多年，最後敗給公司的組織調整。</p>
                                            </button>
                                        </div>

                                        <!-- 角色 02 -->
                                        <div class="col-6 d-flex">
                                            <button type="button"
                                                class="character-card border rounded-3 p-3 w-100 h-100 d-flex flex-column align-items-center justify-content-center gap-2 bg-light"
                                                data-character="beginner" aria-pressed="false">
                                                <div class="character-card-image">
                                                    <img src="{{ asset('images/characters/avatars/beginner-03.png') }}"
                                                        alt="轉職初心勇者角色圖片" class="img-fluid" style="max-height: 125px;">
                                                </div>
                                                <h3 class="character-card-name h6 mb-0">轉職初心勇者</h3>
                                                <p
                                                    class="character-card-description small text-secondary text-center mb-0">
                                                    帶著熱血與迷茫踏入程式世界。</p>
                                            </button>
                                        </div>

                                        <!-- 角色 03 -->
                                        <div class="col-6 d-flex">
                                            <button type="button"
                                                class="character-card border rounded-3 p-3 w-100 h-100 d-flex flex-column align-items-center justify-content-center gap-2 bg-light"
                                                data-character="survivor" aria-pressed="false">
                                                <div class="character-card-image">
                                                    <img src="{{ asset('images/characters/avatars/survivor.png') }}"
                                                        alt="輪班星人倖存者角色圖片" class="img-fluid" style="max-height: 125px;">
                                                </div>
                                                <h3 class="character-card-name h6 mb-0">輪班星人倖存者</h3>
                                                <p
                                                    class="character-card-description small text-secondary text-center mb-0">
                                                    熬過輪班地獄，準備挑戰程式人生。</p>
                                            </button>
                                        </div>

                                        <!-- 角色 04 -->
                                        <div class="col-6 d-flex">
                                            <button type="button"
                                                class="character-card border rounded-3 p-3 w-100 h-100 d-flex flex-column align-items-center justify-content-center gap-2 bg-light"
                                                data-character="veteran" aria-pressed="false">
                                                <div class="character-card-image">
                                                    <img src="{{ asset('images/characters/avatars/veteran-03.png') }}" alt="滿級重練大佬角色圖片"
                                                        class="img-fluid" style="max-height: 125px;">
                                                </div>
                                                <h3 class="character-card-name h6 mb-0">滿級重練大佬</h3>
                                                <p
                                                    class="character-card-description small text-secondary text-center mb-0">
                                                    技術早已滿級，這次只是回新手村觀光。</p>
                                            </button>
                                        </div>
                                    </div>
                                </section>
                            </div>
                        </form>
                    </div>

                    <div class="col-lg-5">
                        <section class="panel preview-panel border rounded-3 p-3 h-100 d-flex flex-column gap-3">
                            <div class="panel-heading">
                                <h2 class="panel-title h5 mb-0"><img src="{{ asset('images/icons/student-scroll-clear.png') }}" alt=""
                                        class="panel-title01-icon" aria-hidden="true">角色預覽</h2>
                            </div>

                            <!-- 大型角色圖片 -->
                            <div class="character-preview flex-grow-1 d-flex align-items-center justify-content-center">
                                <div class="preview-image-frame text-center">
                                    <img id="preview-character" src="{{ asset('images/characters/scenes/graduate.png') }}" alt="目前選擇的角色：優化畢業生"
                                        class="img-fluid" style="max-height: 260px;">
                                </div>
                            </div>

                            <!-- 角色名稱 -->
                            <div class="preview-name-area text-center">
                                <h3 id="preview-name" class="h5 mb-0">優化畢業生</h3>
                            </div>

                            <!-- 黑色幽默台詞 -->
                            <div class="character-dialogue border rounded-3 p-3">
                                <p id="preview-dialogue" class="mb-0">
                                    以前負責優化工作流程，現在輪到公司優化我的職位。
                                </p>
                            </div>

                            <!-- 初始能力值 -->
                            <div class="status-panel">
                                <h3 class="status-title h6 mb-3">初始能力值</h3>

                                <!-- 程式力 -->
                                <div class="status-item mb-3">
                                    <div class="status-heading d-flex justify-content-between mb-1">
                                        <span class="status-label">程式力</span>
                                        <span id="program-value" class="status-value">35</span>
                                    </div>
                                    <div class="progress">
                                        <div id="program-bar" class="progress-bar program-bar" role="progressbar"
                                            style="width: 35%;" aria-label="程式力" aria-valuenow="35" aria-valuemin="0"
                                            aria-valuemax="100">
                                        </div>
                                    </div>
                                </div>

                                <!-- 理智值 -->
                                <div class="status-item mb-3">
                                    <div class="status-heading d-flex justify-content-between mb-1">
                                        <span class="status-label">理智值</span>
                                        <span id="sanity-value" class="status-value">100</span>
                                    </div>
                                    <div class="progress">
                                        <div id="sanity-bar" class="progress-bar sanity-bar" role="progressbar"
                                            style="width: 100%;" aria-label="理智值" aria-valuenow="100" aria-valuemin="0"
                                            aria-valuemax="100">
                                        </div>
                                    </div>
                                </div>

                                <!-- 健康值 -->
                                <div class="status-item">
                                    <div class="status-heading d-flex justify-content-between mb-1">
                                        <span class="status-label">健康值</span>
                                        <span id="health-value" class="status-value">90</span>
                                    </div>
                                    <div class="progress">
                                        <div id="health-bar" class="progress-bar health-bar" role="progressbar"
                                            style="width: 90%;" aria-label="健康值" aria-valuenow="90" aria-valuemin="0"
                                            aria-valuemax="100">
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </section>
                    </div>
                </div>

                <!-- =====================================
                     開始冒險區：位於 MAIN 內
                ====================================== -->
                <div class="start-game-area text-center mt-4">
                    <button type="button" id="start-game-btn"
                        class="start-game-btn pixel-text btn btn-primary btn-lg px-5">
                        ▶ RUN adventure.js
                    </button>
                    <p class="start-game-description mt-3 mb-0">
                        準備好迎接你的職訓生存挑戰了嗎？
                    </p>
                </div>
            </div>
        </main>

        <!-- =========================================
             FOOTER｜獨立頁尾
        ========================================== -->
        <footer class="game-footer text-center py-4">
            <p class="pixel-text mb-1">CAREER SURVIVAL RPG © 2026</p>
            <p class="mb-0">職訓局生活即將開始，祝你好運！</p>
        </footer>
    </div>

    <script>
        window.APP_ASSET_BASE = "{{ asset('') }}";
    </script>

    <!-- Bootstrap 5 -->
    <script src="{{ asset('js/bootstrap.min.js') }}"></script>

    <!-- jQuery -->
    <script src="{{ asset('js/jquery-4.0.0.js') }}"></script>

    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <!-- 遊戲互動 -->
    <script src="{{ asset('js/welcome.js') }}"></script>
</body>

</html>