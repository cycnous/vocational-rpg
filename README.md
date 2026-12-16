<div align="center">

# 🎮 職訓局求職大冒險

**一款結合職訓日常吐槽、多結局狀態機與圖鑑收集的網頁文字冒險遊戲**

[![Laravel](https://img.shields.io/badge/Laravel-FF2D20?style=flat-square&logo=laravel&logoColor=white)](https://laravel.com)
[![PHP](https://img.shields.io/badge/PHP-777BB4?style=flat-square&logo=php&logoColor=white)](https://www.php.net)
[![Bootstrap 5](https://img.shields.io/badge/Bootstrap_5-7952B3?style=flat-square&logo=bootstrap&logoColor=white)](https://getbootstrap.com)
[![MySQL](https://img.shields.io/badge/MySQL-4479A1?style=flat-square&logo=mysql&logoColor=white)](https://www.mysql.com)
[![JavaScript](https://img.shields.io/badge/JavaScript-F7DF1E?style=flat-square&logo=javascript&logoColor=black)](https://developer.mozilla.org)

> 從待業／求職起點出發，挺過 50 場職訓事件、爆肝除錯與專題實戰，解鎖專屬結局與全圖鑑！

</div>

---

## ✨ 專案亮點

* **🎭 寫實職訓開局與多結局判定**：所有角色皆從求職／待業狀態出發，依過往經歷與狀態數值變化，動態判定多種結局與徽章／證書視覺。
* **🖼️ 20 類主題事件插圖系統**：涵蓋開訓典禮、前端切版、Git 危機、除錯爆肝、API 串接、團隊協作到結訓離別，依事件對應動態切換插圖。
* **🏆 2-1-3 頒獎台排行榜**：前端與後端同步對齊前三名頒獎台視覺排序（`2 - 1 - 3`），呈現玩家挑戰成果。
* **📖 事件與成就圖鑑（Codex）**：支援分類篩選、關鍵字搜尋與解鎖進度檢視，方便快速回顧事件與結局收集狀態。

---

## 🛠️ 技術棧

| 類別 | 使用技術 | 說明 |
| :--- | :--- | :--- |
| **後端框架** | Laravel, PHP | 路由、控制器、Eloquent ORM、狀態機與結局判定邏輯 |
| **資料庫** | MySQL | 事件、選項、結局與玩家紀錄儲存，支援 Seeder 重建資料 |
| **前端介面** | HTML5, CSS3, JavaScript, Bootstrap 5 | 打字機效果、動態選項渲染、事件篩選與獨立頁面樣式 |
| **開發與部署** | Git, Docker, Render | 版本控制、容器化打包與雲端展示部署 |

---

## 🗺️ 核心頁面與模組

| 模組 | 功能重點 |
| :--- | :--- |
| **角色與開局選擇** | 設定起點與初始狀態，進入職訓冒險流程 |
| **事件推進（P2）** | 逐題呈現事件劇情、動態切換對應插圖與選項按鈕，即時更新狀態 |
| **結局結算（P3）** | 依數值與條件 `match` 判定結局等級與徽章，搭配解鎖動畫呈現 |
| **冒險圖鑑（P4）** | 整合 `2-1-3` 排行榜、事件分類／搜尋與解鎖統計 |

---

## 🚀 本機啟動步驟

1. **取得專案並安裝依賴**
   ```bash
   git clone <your-repository-url>
   cd <project-folder>
   composer install
   ```

2. **設定環境變數與金鑰**
   ```bash
   cp .env.example .env
   php artisan key:generate
   ```
   接著打開 `.env`，填入你的資料庫連線資訊（如 `DB_DATABASE`、`DB_USERNAME`、`DB_PASSWORD`）。

3. **建立資料表並匯入初始資料**
   ```bash
   php artisan migrate:fresh --seed
   ```

4. **啟動本機伺服器**
   ```bash
   php artisan serve
   ```
   開啟瀏覽器前往 `http://127.0.0.1:8000` 即可開始體驗。

---

## 📌 專案說明

* 本專案聚焦於**完整遊玩流程、事件圖鑑與排行榜體驗**，未對外開放後台管理功能。
* 若有線上 Demo 連結、畫面截圖或團隊分工名單，可於此區塊補充完善。
