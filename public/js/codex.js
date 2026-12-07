document.addEventListener('DOMContentLoaded', function () {
    /* -------------------------------------------------
       A. 事件圖鑑篩選（分類 + 階段 + 關鍵字合併）
    ------------------------------------------------- */
    let currentCategory = 'all';
    let currentPhase = 'all';

    const searchInput = document.getElementById('eventSearch');
    const resetBtn = document.getElementById('resetEventFilters');
    const categoryBtns = document.querySelectorAll('.p4-category-btn');
    const phaseBtns = document.querySelectorAll('.p4-phase-btn');
    const phaseFiltersWrap = document.getElementById('eventPhaseFilters');
    const eventItems = Array.from(document.querySelectorAll('#eventAccordion .p4-event-item'));
    const filteredCountEl = document.getElementById('filteredEventCount');

    function applyEventFilters() {
        const keyword = searchInput ? searchInput.value.trim().toLowerCase() : '';
        let visibleCount = 0;

        if (phaseFiltersWrap) {
            phaseFiltersWrap.hidden = currentCategory !== 'all' && currentCategory !== 'random';
        }

        categoryBtns.forEach(btn => {
            const isActive = btn.dataset.category === currentCategory;
            btn.classList.toggle('active', isActive);
            btn.setAttribute('aria-pressed', String(isActive));
        });

        phaseBtns.forEach(btn => {
            const isActive = btn.dataset.phase === currentPhase;
            btn.classList.toggle('active', isActive);
            btn.setAttribute('aria-pressed', String(isActive));
        });

        eventItems.forEach(item => {
            const itemType = item.dataset.type || '';
            const itemPhase = item.dataset.phase || '';
            const nameEl = item.querySelector('.event-name');
            const titleText = nameEl ? nameEl.textContent.toLowerCase() : '';

            const matchCategory = currentCategory === 'all' || itemType === currentCategory;
            const matchPhase = currentPhase === 'all' || itemPhase === currentPhase;
            const matchKeyword = !keyword || titleText.includes(keyword);

            const isMatch = matchCategory && matchPhase && matchKeyword;
            item.style.display = isMatch ? '' : 'none';
            if (isMatch) visibleCount++;
        });

        if (filteredCountEl) {
            filteredCountEl.textContent = visibleCount;
        }
    }

    categoryBtns.forEach(btn => {
        btn.addEventListener('click', function () {
            const selected = this.dataset.category;
            currentCategory = currentCategory === selected ? 'all' : selected;
            currentPhase = 'all';
            applyEventFilters();
        });
    });

    phaseBtns.forEach(btn => {
        btn.addEventListener('click', function () {
            currentPhase = this.dataset.phase || 'all';
            applyEventFilters();
        });
    });

    if (searchInput) {
        searchInput.addEventListener('input', applyEventFilters);
    }

    if (resetBtn) {
        resetBtn.addEventListener('click', function () {
            currentCategory = 'all';
            currentPhase = 'all';
            if (searchInput) searchInput.value = '';
            applyEventFilters();
        });
    }

    applyEventFilters();

    /* -------------------------------------------------
       B. 排行榜固定三筆可視高度計算
    ------------------------------------------------- */
    function updateRankingScrollHeight() {
        const tableBody = document.getElementById('rankingTableBody');
        if (!tableBody) return;

        const table = tableBody.closest('table');
        const scrollArea = table ? table.closest('.table-responsive') : null;
        if (!table || !scrollArea) return;

        if (table.getBoundingClientRect().height === 0) return;

        const visibleRows = Array.from(tableBody.rows).slice(0, 3);
        if (visibleRows.length === 0) return;

        const lastVisibleRow = visibleRows[visibleRows.length - 1];
        const contentHeight = lastVisibleRow.getBoundingClientRect().bottom - table.getBoundingClientRect().top;
        const scrollbarHeight = scrollArea.offsetHeight - scrollArea.clientHeight;
        const scrollHeight = Math.ceil(contentHeight + scrollbarHeight);

        scrollArea.style.setProperty('--ranking-scroll-height', `${scrollHeight}px`);
    }

    /* -------------------------------------------------
       C. 冒險成就統計數字跳動動畫（300ms 延遲 / 2000ms EaseOutCubic）
    ------------------------------------------------- */
    let achievementAnimationFrame = null;
    let achievementAnimationTimer = null;
    const achievementAnimationDelay = 300;
    const achievementAnimationDuration = 2000;

    function stopAchievementAnimation() {
        if (achievementAnimationFrame !== null) {
            cancelAnimationFrame(achievementAnimationFrame);
            achievementAnimationFrame = null;
        }
        if (achievementAnimationTimer !== null) {
            clearTimeout(achievementAnimationTimer);
            achievementAnimationTimer = null;
        }
    }

    function formatAnimatedValue(value, decimals, suffix) {
        if (decimals === 0) {
            return Math.floor(value) + suffix;
        }
        return Number(value).toFixed(decimals) + suffix;
    }

    function playAchievementAnimation() {
        stopAchievementAnimation();

        const achievementGrid = document.getElementById('achievementGrid');
        if (!achievementGrid) return;

        const counters = Array.from(achievementGrid.querySelectorAll('[data-count-up]'));
        if (counters.length === 0) return;

        const items = counters.map(element => ({
            element,
            target: Number(element.dataset.target) || 0,
            decimals: Number(element.dataset.decimals || 0),
            suffix: element.dataset.suffix || ''
        }));

        const reducedMotion = window.matchMedia('(prefers-reduced-motion: reduce)').matches;
        if (reducedMotion) {
            items.forEach(item => {
                item.element.textContent = formatAnimatedValue(item.target, item.decimals, item.suffix);
            });
            return;
        }

        items.forEach(item => {
            item.element.textContent = formatAnimatedValue(0, item.decimals, item.suffix);
        });

        achievementAnimationTimer = setTimeout(() => {
            achievementAnimationTimer = null;
            let startTime = null;

            function animate(currentTime) {
                if (startTime === null) startTime = currentTime;
                const elapsed = currentTime - startTime;
                const progress = Math.min(elapsed / achievementAnimationDuration, 1);
                const easedProgress = 1 - Math.pow(1 - progress, 3);

                items.forEach(item => {
                    const currentValue = progress >= 1 ? item.target : item.target * easedProgress;
                    item.element.textContent = formatAnimatedValue(currentValue, item.decimals, item.suffix);
                });

                if (progress < 1) {
                    achievementAnimationFrame = requestAnimationFrame(animate);
                } else {
                    achievementAnimationFrame = null;
                }
            }

            achievementAnimationFrame = requestAnimationFrame(animate);
        }, achievementAnimationDelay);
    }

    /* -------------------------------------------------
       D. 頁籤切換與視窗/字型事件監聽
    ------------------------------------------------- */
    document.addEventListener('shown.bs.tab', function (event) {
        const target = event.target.getAttribute('data-bs-target') || event.target.getAttribute('href');

        if (target === '#endings-pane') {
            playAchievementAnimation();
        } else {
            stopAchievementAnimation();
        }

        if (target === '#ranking-pane') {
            requestAnimationFrame(updateRankingScrollHeight);
        }
    });

    window.addEventListener('resize', () => requestAnimationFrame(updateRankingScrollHeight));
    window.addEventListener('load', updateRankingScrollHeight);
    if (document.fonts && document.fonts.ready) {
        document.fonts.ready.then(updateRankingScrollHeight);
    }

    requestAnimationFrame(updateRankingScrollHeight);

    const endingsPane = document.getElementById('endings-pane');
    if (endingsPane && endingsPane.classList.contains('active')) {
        playAchievementAnimation();
    }
});