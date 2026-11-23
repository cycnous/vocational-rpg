// 全域記錄當前玩家狀態（統一改用 playerCode）
let gameState = {
    playerCode: null,
    playerData: null
};

// 1. 開始遊戲
async function handleStartGame(name, backgroundClass) {
    try {
        const response = await fetch('http://127.0.0.1:8000/api/game/start', {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
                'Accept': 'application/json'
            },
            body: JSON.stringify({ name: name, background_class: backgroundClass })
        });
        const data = await response.json();

        console.log("後端回傳的 data：", data);
        console.log("當前 gameState 記錄的 ID：", gameState.playerId);

        if (data.success) {
            // 💡 確保這裡抓的是後端回傳的新欄位 player_code
            gameState.playerCode = data.player.player_code;
            gameState.playerData = data.player;

            // 如果這裡有需要做頁面跳轉（例如導向遊戲主畫面網址），請確保帶入 playerCode：
            // window.location.href = `/game/${gameState.playerCode}`;

            // 或者如果是單頁應用程式（SPA）切換視圖：
            switchView('game');
            loadCurrentEvent();
        }
    } catch (error) {
        console.error('連線失敗：', error);
    }
}

// 2. 取得當前週數與事件
async function loadCurrentEvent() {
    try {
        // 💡 確保這裡帶入的是 6 碼 playerCode
        const response = await fetch(`http://127.0.0.1:8000/api/game/event/${gameState.playerCode}`);
        const data = await response.json();

        // 更新畫面上的狀態與事件內容
        updateStatusBar(data.player);
        renderEventCard(data.week, data.event);
    } catch (error) {
        console.error('取得事件失敗：', error);
    }
}

// 3. 玩家做出選擇
async function makeChoice(optionId) {
    try {
        const response = await fetch('http://127.0.0.1:8000/api/game/choice', {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
                'Accept': 'application/json'
            },
            body: JSON.stringify({
                // 💡 傳給後端的識別碼也對應改成 player_code
                player_code: gameState.playerCode,
                option_id: optionId
            })
        });
        const data = await response.json();

        // 檢查是否遊戲結束 (Bad Ending 或 12週通關)
        if (data.game_over) {
            showEndingModal(data.ending, data.player);
            return;
        }

        // 若遊戲繼續，更新狀態並載入下一週事件
        gameState.playerData = data.player;
        updateStatusBar(data.player);

        // 顯示選項帶來的結果回饋，然後進入下一週
        alert(data.result_text);
        loadCurrentEvent();

    } catch (error) {
        console.error('送出選擇失敗：', error);
    }
}