/* =========================================================
   職訓局求職大冒險
   P1｜創角與開局大廳

   main.js
   Version：1.1

   功能：
1. 角色資料管理
2. 隨機取名
3. 角色選擇
4. 角色預覽
5. 開始冒險
========================================================= */

$(function () {
    "use strict";

    const assetBase = (window.APP_ASSET_BASE || "/").replace(/\/?$/, "/");
    const asset = (path) => assetBase + String(path || "").replace(/^\/+/, "");

    /* =====================================================
       01｜角色資料
    ===================================================== */
    const characters = {
        graduate: {
            name: "優化畢業生",
            image: asset("images/characters/scenes/graduate.png"),
            dialogue:
                "以前負責優化工作流程，現在輪到公司優化我的職位。",
            stats: {
                program: 35,
                sanity: 100,
                health: 90
            }
        },

        beginner: {
            name: "轉職初心勇者",
            image: asset("images/characters/scenes/beginner.png"),
            dialogue:
                "我以為學程式是改變人生，沒想到第一步是先懷疑人生。",
            stats: {
                program: 40,
                sanity: 70,
                health: 100
            }
        },

        "survivor": {
            name: "輪班星人倖存者",
            image: asset("images/characters/scenes/survivor.png"),
            dialogue:
                "以前是輪班輪到懷疑人生，現在是寫 Code 寫到忘記人生。",
            stats: {
                program: 45,
                sanity: 85,
                health: 85
            }
        },

        veteran: {
            name: "滿級重練大佬",
            image: asset("images/characters/scenes/veteran.png"),
            dialogue:
                "我不是來學程式的，我只是想看看這次的老師會不會教得比 YouTube 好。",
            stats: {
                program: 65,
                sanity: 90,
                health: 80
            }
        }
    };

    /* =====================================================
       02｜隨機暱稱資料
    ===================================================== */
    const randomNames = [
        "Bug終結者",
        "熬夜工程師",
        "程式初心者",
        "咖啡續命師",
        "CtrlZ大師",
        "失業勇者",
        "Debug騎士",
        "鍵盤冒險家",
        "加班倖存者",
        "前端魔法師",
        "爆肝見習生",
        "404冒險者",
        "職訓逃生員",
        "無限迴圈王",
        "菜鳥工程師",
        "薪水已離線",
        "待業傳說級",
        "履歷已讀不回",
        "人生404",
        "社畜轉生中",
        "Offer不存在",
        "靠咖啡續命",
        "被AI優化者"
    ];

    /* =====================================================
       03｜遊戲狀態
    ===================================================== */
    let selectedCharacter = "graduate";
    let playerName = "";
    let isSubmitting = false;

    /* =====================================================
       04｜取得 HTML 元素
    ===================================================== */
    const $startForm = $("#start-form");
    const $playerName = $("#player-name");
    const $randomNameBtn = $("#random-name-btn");
    const $characterCards = $(".character-card");
    const $previewCharacter = $("#preview-character");
    const $previewName = $("#preview-name");
    const $previewDialogue = $("#preview-dialogue");
    const $programValue = $("#program-value");
    const $sanityValue = $("#sanity-value");
    const $healthValue = $("#health-value");
    const $programBar = $("#program-bar");
    const $sanityBar = $("#sanity-bar");
    const $healthBar = $("#health-bar");
    const $startGameBtn = $("#start-game-btn");

    /* =====================================================
       05｜更新能力值進度條
    ===================================================== */
    function updateStat($value, $bar, value) {
        const safeValue = Math.max(
            0,
            Math.min(100, Number(value) || 0)
        );

        $value.text(safeValue);
        $bar.css("width", safeValue + "%");
        $bar.attr("aria-valuenow", safeValue);
    }

    /* =====================================================
       06｜更新角色預覽
    ===================================================== */
    function updateCharacterPreview(characterId) {
        const character = characters[characterId];

        if (!character) {
            console.warn("找不到角色資料：", characterId);
            return;
        }

        $previewCharacter.attr({
            src: character.image,
            alt: "目前選擇的角色：" + character.name
        });

        $previewName.text(character.name);
        $previewDialogue.text(character.dialogue);

        updateStat($programValue, $programBar, character.stats.program);
        updateStat($sanityValue, $sanityBar, character.stats.sanity);
        updateStat($healthValue, $healthBar, character.stats.health);
    }

    /* =====================================================
       07｜角色選擇
    ===================================================== */
    function selectCharacter(characterId) {
        if (!characters[characterId]) {
            return;
        }

        selectedCharacter = characterId;

        $characterCards
            .removeClass("active")
            .attr("aria-pressed", "false");

        $characterCards
            .filter(function () {
                return $(this).attr("data-character") === characterId;
            })
            .addClass("active")
            .attr("aria-pressed", "true");

        updateCharacterPreview(characterId);
    }

    /* =====================================================
       08｜隨機取名
    ===================================================== */
    function generateRandomName() {
        const randomIndex = Math.floor(Math.random() * randomNames.length);
        const randomName = randomNames[randomIndex];

        $playerName.val(randomName);
        playerName = randomName;
        $playerName.trigger("focus");
    }

    /* =====================================================
          09｜暱稱驗證（SweetAlert2）
       ===================================================== */
    async function validatePlayerName() {
        playerName = $playerName.val().trim();

        if (playerName === "") {
            await Swal.fire({
                icon: "warning",
                title: "尚未輸入暱稱",
                text: "請先輸入你的冒險者暱稱！",
                background: "#292E49",
                color: "#E4DFF0",
                confirmButtonColor: "#E5C77C",
                confirmButtonText: "知道了"
            });
            $playerName.trigger("focus");
            return false;
        }

        if (Array.from(playerName).length > 12) {
            await Swal.fire({
                icon: "warning",
                title: "暱稱長度超過上限",
                text: "冒險者暱稱最多只能輸入 12 個字元！",
                background: "#292E49",
                color: "#E4DFF0",
                confirmButtonColor: "#E5C77C",
                confirmButtonText: "知道了"
            });
            $playerName.trigger("focus");
            return false;
        }

        return true;
    }

    /* =====================================================
       10｜建立玩家資料
    ===================================================== */
    function createPlayerData() {
        const character = characters[selectedCharacter];
        return {
            nickname: playerName,
            characterId: selectedCharacter,
            characterName: character.name,
            stats: {
                program: character.stats.program,
                sanity: character.stats.sanity,
                health: character.stats.health
            }
        };
    }

    /* =====================================================
       11｜開始冒險
    ===================================================== */
    async function startGame() {
        if (isSubmitting) {
            return;
        }

        const isNameValid = await validatePlayerName();
        if (!isNameValid) {
            return;
        }

        if (!characters[selectedCharacter]) {
            await Swal.fire({
                icon: "warning",
                title: "尚未選擇背景身分",
                text: "請先選擇背景身分！",
                background: "#292E49",
                color: "#E4DFF0",
                confirmButtonColor: "#E5C77C",
                confirmButtonText: "知道了"
            });
            return;
        }

        const playerData = createPlayerData();
        const name = playerData.nickname;
        // 若後端預期中文名稱，可改為 playerData.characterName
        const background_class = playerData.characterId;

        const tokenInput = document.querySelector('#start-form input[name="_token"]');
        const metaToken = document.querySelector('meta[name="csrf-token"]');
        const token = tokenInput ? tokenInput.value : (metaToken ? metaToken.content : "");

        isSubmitting = true;
        $startGameBtn.prop("disabled", true);

        try {
            const response = await fetch("/api/game/start", {
                method: "POST",
                headers: {
                    "Content-Type": "application/json",
                    "Accept": "application/json",
                    "X-CSRF-TOKEN": token
                },
                body: JSON.stringify({
                    name,
                    background_class
                })
            });

            const result = await response.json();

            if (response.ok && result.success) {
                window.location.href = `/game/${result.player.player_code}`;
            } else {
                alert("創角失敗：" + (result.message || "未知錯誤"));
            }
        } catch (error) {
            console.error("Error:", error);
            alert("伺服器連線發生錯誤，請稍後再試！");
        } finally {
            isSubmitting = false;
            $startGameBtn.prop("disabled", false);
        }
    }

    /* =====================================================
       12｜事件綁定
    ===================================================== */
    $characterCards.on("click", function () {
        const characterId = $(this).attr("data-character");
        selectCharacter(characterId);
    });

    $randomNameBtn.on("click", function () {
        generateRandomName();
    });

    $playerName.on("input", function () {
        playerName = $(this).val();
    });

    $startForm.on("submit", function (e) {
        e.preventDefault();
        startGame();
    });

    $startGameBtn.on("click", function () {
        startGame();
    });

    /* =====================================================
       13｜初始化
    ===================================================== */
    function initializeGame() {
        selectCharacter("graduate");
        // console.log("CAREER SURVIVAL RPG");
        // console.log("P1 角色創建系統初始化完成");
    }

    initializeGame();
});