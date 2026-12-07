<!DOCTYPE html>
<html lang="zh-Hant">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>冒險的終章｜職訓局求職大冒險</title>

    <!-- Bootstrap 5 -->
    <link rel="stylesheet" href="{{ asset('css/bootstrap.bundle.min.css') }}">

    <!-- Font Awesome -->
    <link rel="stylesheet" href="{{ asset('css/all.min.css') }}">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">

    <!-- 全站共用樣式 -->
    <link rel="stylesheet" href="{{ asset('css/style.css') }}">

    <!-- P3 專屬樣式 -->
    <link rel="stylesheet" href="{{ asset('css/p3.css') }}">
</head>

<body>

    @php
    $recordCode = $ending->record_code ?? '';
    $endingTheme = $ending->theme ?: 'ending-rank-s';
    $badgeFile = $ending->file ?: 'S.png';
    $imageFile = $badgeFile;

    $certificateType = $ending->certificate ?: 'passed';
    $certificateConfig = config("game.ending_certificates.{$certificateType}")
    ?? config('game.ending_certificates.passed');

    $storyParagraphs = is_array($ending->story ?? null) ? $ending->story : [];

    $bgClassName = config("game.backgrounds.{$record->background_class}.name")
    ?? $record->background_class;
    @endphp

    <div class="game-container container py-4 p3-page">

        <!-- ========================================
             01｜遊戲標題列
        ========================================= -->
        <header class="game-header p-3 mb-3">
            <div class="game-title-bar d-flex align-items-center justify-content-between">
                <!-- 左側：遊戲 Logo -->
                <div class="game-logo">
                    <img src="{{ asset('images/icons/background-shield-clear.png') }}" class="panel-title-icon" alt="遊戲盾牌">
                    <div class="game-logo-text">
                        <h1>職訓局求職大冒險</h1>
                        <p class="game-title-en">CAREER SURVIVAL RPG</p>
                    </div>
                </div>

                <!-- 右側：系統狀態與排行榜 -->
                <div class="header-actions">
                    <div class="system-status">RELEASE v1.0.{{ $record->final_week }} | ID: {{ $record->player_code }}</div>
                    <a href="{{ route('game.codex') }}" class="ranking-btn">
                        <span class="ranking-btn-icon">🏆</span>
                        排行榜
                    </a>
                </div>
            </div>
        </header>

        <!-- ========================================
             MAIN｜結局與冒險紀錄
        ========================================= -->
        <main class="p3-main">
            <div class="row g-3 align-items-stretch">

                <!-- ========================================
                     02｜冒險的終章
                ========================================= -->
                <div class="col-12 col-lg-7">
                    <section class="p3-panel p3-story-panel {{ $endingTheme }}">
                        <!-- 面板標題 -->
                        <div class="p3-panel-header">
                            <h2 class="p3-panel-title">冒險的終章</h2>
                        </div>

                        <!-- 結局成就展示 -->
                        <div class="p3-ending-achievement">
                            <!-- 結局徽章 -->
                            <div class="p3-ending-badge">
                                <img id="endingBadge" src="{{ asset('images/badge/' . $badgeFile) }}" alt="結局徽章">
                            </div>
                            <!-- 結局資訊 -->
                            <div class="p3-achievement-info">
                                <div class="p3-achievement-label">
                                    {{ ($recordCode === 'secret' || $recordCode === 'hidden' || $certificateType === 'recruited') ? '◆ HIDDEN ENDING UNLOCKED' : '◆ ENDING UNLOCKED' }}
                                </div>
                                <h2 class="p3-achievement-title" id="endingTitle">{{ $ending->title }}</h2>
                                <div class="p3-achievement-divider"></div>
                                <p class="p3-achievement-status" id="endingStatus">{{ $ending->status }}</p>
                            </div>
                        </div>

                        <!-- 結局場景圖片 -->
                        <div class="p3-ending-image">
                            <img id="endingImage" src="{{ asset('images/endings/' . $imageFile) }}" alt="結局場景">
                        </div>

                        <!-- 結局故事 -->
                        <div class="p3-story-content">
                            <h3 class="p3-story-title">◆ 結局故事</h3>
                            <div id="endingStory">
                                @foreach ($storyParagraphs as $paragraph)
                                <p>{{ $paragraph }}</p>
                                @endforeach
                            </div>
                        </div>
                    </section>
                </div>

                <!-- ========================================
                     03｜冒險者最終紀錄
                ========================================= -->
                <div class="col-12 col-lg-5">
                    <section class="p3-panel p3-record-panel">
                        <!-- 面板標題 -->
                        <div class="p3-panel-header">
                            <h2 class="p3-panel-title">冒險者最終紀錄</h2>
                        </div>

                        <!-- 玩家角色資訊 -->
                        <div class="p3-player-card">
                            <div class="p3-player-avatar">
                                <img id="playerAvatar" src="{{ asset('images/characters/avatars/' . $record->background_class . '.png') }}" alt="角色頭像">
                            </div>
                            <div class="p3-player-info">
                                <h3 class="p3-player-name" id="playerName">{{ $record->player_name }}</h3>
                                <p class="p3-player-class" id="playerClass">{{ $bgClassName }}</p>
                            </div>
                        </div>

                        <!-- 四大最終能力值 -->
                        <div class="p3-stats-section">
                            <h3 class="p3-section-title">最終能力值</h3>
                            <div class="row g-3">
                                <!-- 程式力 -->
                                <div class="col-6">
                                    <div class="p3-stat-card stat-code">
                                        <span class="p3-stat-label"><i class="fa-solid fa-code stat-icon icon-program" aria-hidden="true"></i>程式力</span>
                                        <div class="p3-stat-number"><span class="p3-stat-value" id="codePower">{{ $record->final_code_power }}</span></div>
                                    </div>
                                </div>
                                <!-- 理智值 -->
                                <div class="col-6">
                                    <div class="p3-stat-card stat-san">
                                        <span class="p3-stat-label"><i class="fa-solid fa-brain stat-icon icon-sanity" aria-hidden="true"></i>理智值</span>
                                        <div class="p3-stat-number"><span class="p3-stat-value" id="sanity">{{ $record->final_san_value }}</span></div>
                                    </div>
                                </div>
                                <!-- 健康值 -->
                                <div class="col-6">
                                    <div class="p3-stat-card stat-health">
                                        <span class="p3-stat-label"><i class="fa-solid fa-heart-pulse stat-icon icon-health" aria-hidden="true"></i>健康值</span>
                                        <div class="p3-stat-number"><span class="p3-stat-value" id="health">{{ $record->final_liver_health }}</span></div>
                                    </div>
                                </div>
                                <!-- 出勤紅線 -->
                                <div class="col-6">
                                    <div class="p3-stat-card stat-attendance">
                                        <span class="p3-stat-label"><i class="fa-solid fa-clipboard-list stat-icon icon-attendance" aria-hidden="true"></i>出勤紅線</span>
                                        <div class="p3-stat-number">
                                            <span class="p3-stat-value" id="attendance">{{ $record->attendance_hours ?? 0 }}</span>
                                            <span class="p3-stat-unit">h</span>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <!-- 冒險評語 -->
                        <div class="p3-review-section">
                            <h3 class="p3-section-title">冒險評語</h3>
                            <p class="p3-review-text" id="endingReview">「{{ $ending->review }}」</p>
                        </div>

                        <!-- 冒險統計 -->
                        <div class="p3-summary-section">
                            <h3 class="p3-section-title">冒險統計</h3>
                            <div class="row g-2">
                                <div class="col-4">
                                    <div class="p3-summary-card">
                                        <span class="p3-summary-value" id="finalWeek">{{ $record->final_week }}</span>
                                        <span class="p3-summary-label">最終週次</span>
                                    </div>
                                </div>
                                <div class="col-4">
                                    <div class="p3-summary-card">
                                        <span class="p3-summary-value" id="completedRounds">{{ ($record->final_week - 1) * 2 }}/24</span>
                                        <span class="p3-summary-label">完成回合</span>
                                    </div>
                                </div>
                                <div class="col-4">
                                    <div class="p3-summary-card">
                                        <span class="p3-summary-value" id="rescueUsed">2/2</span>
                                        <span class="p3-summary-label">救援使用</span>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <!-- 冒險認證區塊 -->
                        <div class="p3-certificate-section">
                            <div class="p3-certificate-card {{ $certificateConfig['theme'] }}" id="endingCertificate">
                                <div class="p3-certificate-info">
                                    <div class="p3-certificate-label">ADVENTURE CERTIFICATE</div>
                                    <h3 class="p3-certificate-title" id="certificateTitle">{{ $certificateConfig['title'] }}</h3>
                                    <p class="p3-certificate-description" id="certificateDescription">{{ $certificateConfig['desc'] }}</p>
                                    <div class="p3-certificate-divider" aria-hidden="true"></div>
                                    <div class="p3-certificate-status" id="certificateStatus">{{ $certificateConfig['status'] }}</div>
                                </div>
                                <div class="p3-certificate-stamp">
                                    <img id="certificateStamp" src="{{ asset('images/certificates/' . $certificateConfig['file']) }}" alt="{{ $certificateConfig['alt'] }}">
                                </div>
                            </div>
                        </div>
                    </section>
                </div>
            </div>
        </main>

        <!-- ========================================
             04｜底部操作區
        ========================================= -->
        <footer class="p3-footer">
            <div class="p3-footer-divider" aria-hidden="true">
                <span></span>
                <i></i>
                <span></span>
            </div>
            <div class="p3-actions">
                <a class="p3-action-btn p3-btn-restart" href="{{ url('/') }}">
                    <span class="p3-btn-title">
                        <i class="fa-solid fa-rotate-right" aria-hidden="true"></i>重新冒險
                    </span>
                    <span class="p3-btn-en">NEW ADVENTURE</span>
                </a>
                <a class="p3-action-btn p3-btn-leaderboard" href="{{ route('game.codex') }}">
                    <span class="p3-btn-title">
                        <i class="fa-solid fa-trophy" aria-hidden="true"></i>查看英雄榜
                    </span>
                    <span class="p3-btn-en">LEADERBOARD</span>
                </a>
            </div>
        </footer>
    </div>

    <script>
        document.addEventListener("DOMContentLoaded", function() {
            const endingAchievement = document.querySelector(".p3-ending-achievement");
            const badgeContainer = document.querySelector(".p3-ending-badge");
            const certificateStamp = document.getElementById("certificateStamp");

            const statElements = [
                document.getElementById("codePower"),
                document.getElementById("sanity"),
                document.getElementById("health"),
                document.getElementById("attendance")
            ];

            const finalValues = statElements.map(element => {
                if (!element) return NaN;
                return Number(element.textContent.trim());
            });

            const canAnimateStats =
                statElements.every(Boolean) &&
                finalValues.every(Number.isFinite);

            const animationConfig = {
                badgeDuration: 850,
                badgeDelay: 3000,
                countDuration: 2000,
                stampDelay: 2000,
                stampDuration: 500
            };

            const reducedMotion = window.matchMedia("(prefers-reduced-motion: reduce)");

            let animationTimer = null;
            let animationFrame = null;
            let stampAnimation = null;
            let badgeEndHandler = null;
            let animationRun = 0;

            function resetAnimations() {
                animationRun++;

                if (animationTimer !== null) {
                    clearTimeout(animationTimer);
                    animationTimer = null;
                }

                if (animationFrame !== null) {
                    cancelAnimationFrame(animationFrame);
                    animationFrame = null;
                }

                if (badgeContainer && badgeEndHandler) {
                    badgeContainer.removeEventListener("animationend", badgeEndHandler);
                    badgeEndHandler = null;
                }

                if (stampAnimation) {
                    stampAnimation.cancel();
                    stampAnimation = null;
                }

                if (endingAchievement) {
                    endingAchievement.classList.remove("is-unlocking");
                }

                if (certificateStamp) {
                    certificateStamp.classList.remove("is-stamping", "is-stamp-pending");
                    certificateStamp.style.opacity = "1";
                    certificateStamp.style.visibility = "visible";
                }
            }

            function animateStats(run, onComplete) {
                if (run !== animationRun) return;

                if (!canAnimateStats) {
                    onComplete();
                    return;
                }

                const startTime = performance.now();

                function updateNumbers(currentTime) {
                    if (run !== animationRun) return;

                    const elapsed = currentTime - startTime;
                    const progress = Math.min(elapsed / animationConfig.countDuration, 1);

                    statElements.forEach((element, index) => {
                        const target = finalValues[index];
                        const currentValue = Math.round(target * progress);
                        element.textContent = progress === 1 ? target : currentValue;
                    });

                    if (progress < 1) {
                        animationFrame = requestAnimationFrame(updateNumbers);
                    } else {
                        animationFrame = null;
                        statElements.forEach((element, index) => {
                            element.textContent = finalValues[index];
                        });
                        onComplete();
                    }
                }

                animationFrame = requestAnimationFrame(updateNumbers);
            }

            function playStampAnimation(run) {
                if (run !== animationRun || !certificateStamp) return;

                certificateStamp.style.visibility = "visible";
                certificateStamp.style.opacity = "1";

                if (
                    reducedMotion.matches ||
                    typeof certificateStamp.animate !== "function"
                ) {
                    return;
                }

                const computedTransform = getComputedStyle(certificateStamp).transform;
                const baseTransform = computedTransform === "none" ? "" : computedTransform;

                stampAnimation = certificateStamp.animate(
                    [{
                            opacity: 0,
                            transform: `${baseTransform} scale(2.2)`,
                            offset: 0
                        },
                        {
                            opacity: 1,
                            transform: `${baseTransform} scale(.9)`,
                            offset: .55
                        },
                        {
                            opacity: 1,
                            transform: `${baseTransform} scale(1.08)`,
                            offset: .78
                        },
                        {
                            opacity: 1,
                            transform: `${baseTransform} scale(1)`,
                            offset: 1
                        }
                    ], {
                        duration: animationConfig.stampDuration,
                        easing: "ease-out",
                        fill: "none"
                    }
                );
            }

            function playSettlementAnimation() {
                resetAnimations();
                const currentRun = animationRun;

                if (reducedMotion.matches) {
                    if (canAnimateStats) {
                        statElements.forEach((element, index) => {
                            element.textContent = finalValues[index];
                        });
                    }
                    if (certificateStamp) {
                        certificateStamp.style.opacity = "1";
                        certificateStamp.style.visibility = "visible";
                    }
                    return;
                }

                if (canAnimateStats) {
                    statElements.forEach(element => {
                        element.textContent = "0";
                    });
                }

                if (certificateStamp) {
                    certificateStamp.style.opacity = "0";
                    certificateStamp.style.visibility = "hidden";
                }

                let badgeCompleted = false;

                function afterBadgeAnimation() {
                    if (currentRun !== animationRun || badgeCompleted) {
                        return;
                    }
                    badgeCompleted = true;

                    clearTimeout(animationTimer);
                    animationTimer = null;

                    if (badgeContainer && badgeEndHandler) {
                        badgeContainer.removeEventListener("animationend", badgeEndHandler);
                        badgeEndHandler = null;
                    }

                    animationTimer = setTimeout(() => {
                        if (currentRun !== animationRun) return;

                        animateStats(currentRun, function() {
                            if (currentRun !== animationRun) return;

                            animationTimer = setTimeout(() => {
                                if (currentRun !== animationRun) return;

                                playStampAnimation(currentRun);
                                animationTimer = null;
                            }, animationConfig.stampDelay);
                        });
                    }, animationConfig.badgeDelay);
                }

                badgeEndHandler = function(event) {
                    if (
                        event.target === badgeContainer &&
                        event.animationName === "p3BadgeUnlock"
                    ) {
                        afterBadgeAnimation();
                    }
                };

                if (badgeContainer) {
                    badgeContainer.addEventListener("animationend", badgeEndHandler);
                }

                if (endingAchievement) {
                    void endingAchievement.offsetWidth;
                    endingAchievement.classList.add("is-unlocking");
                }

                animationTimer = setTimeout(
                    afterBadgeAnimation,
                    animationConfig.badgeDuration + 100
                );
            }

            playSettlementAnimation();
        });
    </script>

</body>

</html>