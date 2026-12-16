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

<div align="center">

# 📝 課後評量：個人學習收穫與專業技能成長

**專題實作：《職訓局求職大冒險》**

![HTML5](https://img.shields.io/badge/HTML5-E34F26?style=flat-square&logo=html5&logoColor=white)
![CSS3](https://img.shields.io/badge/CSS3-1572B6?style=flat-square&logo=css3&logoColor=white)
![JavaScript](https://img.shields.io/badge/JavaScript-F7DF1E?style=flat-square&logo=javascript&logoColor=black)
![Bootstrap 5](https://img.shields.io/badge/Bootstrap_5-7952B3?style=flat-square&logo=bootstrap&logoColor=white)
![Laravel](https://img.shields.io/badge/Laravel-FF2D20?style=flat-square&logo=laravel&logoColor=white)
![MySQL](https://img.shields.io/badge/MySQL-4479A1?style=flat-square&logo=mysql&logoColor=white)

> 從單一語法練習到完整全端系統整合，透過實際開發、踩坑除錯與團隊協作，累積可驗證的實戰能力。

</div>

---

## 💡 核心學習收穫

1. **前端切版與樣式系統化（HTML5 / CSS3 / Bootstrap 5）**
   * 能依功能區塊規劃語意化結構，結合 Bootstrap 5 排版與自訂樣式完成復古像素風介面、頒獎台排序與圖鑑卡片。
   * 養成使用 CSS 變數統一管理色彩與樣式的習慣，降低跨頁改色與維護成本。
2. **動態互動與跨環境除錯（JavaScript）**
   * 從基礎 DOM 操作進階到資料驅動渲染，實作動態選項按鈕生成、打字機文字效果、結局解鎖動畫，以及圖鑑分類篩選與搜尋。
   * 學會搭配開發者工具與 `console` 追蹤資料流與網址組合，解決動態圖片路徑缺少主機資訊等跨環境問題。
3. **後端流程控管與資料庫管理（Laravel / MySQL）**
   * 熟悉路由、控制器與多狀態流程設計，完成事件推進、結局條件判定（`match` 邏輯）與前後端資料銜接。
   * 透過 Migration 與 Seeder 管理資料結構與測試資料，能快速重建並驗證資料一致性。
4. **範圍取捨與團隊協作（Git / 專案實務）**
   * 學會依專題時程與核心體驗取捨功能優先順序，適度收斂未對外開放的管理功能，確保展示流程順暢完整。
   * 透過模組分工與版控同步進度，累積實際多人協作與交付前清理檢核的經驗。

---

## 📊 個人技術成長量化表

| 技術領域 | 培訓與專題後的成長與實作表現 | 量化指標（請依實際數字微調） |
| :--- | :--- | :--- |
| **HTML5** | 能依畫面功能模組規劃清楚的容器與結構階層，支援動態資料渲染與多頁面架構 | 完成 **4** 個核心頁面／模組結構，承載 **50** 場事件與圖鑑資料呈現 |
| **CSS3 / Bootstrap 5** | 善用變數管理色彩與樣式，結合 Bootstrap 5 完成自適應版面、頒獎台視覺與動態過場 | 實作 **20** 類事件插圖樣式、**1** 套 `2-1-3` 頒獎台版面與結局解鎖動畫 |
| **JavaScript** | 能處理後端回傳資料並動態更新 DOM，搭配 `console` 排查路徑拼接與互動邏輯問題 | 完成選項動態渲染、打字機效果與圖鑑分類／搜尋，並修正動態圖片路徑缺漏問題 |
| **Laravel / PHP** | 能獨立處理路由、控制器、狀態機流程與多結局條件判定，並正確傳遞資料至前端 | 串接 **4** 大核心體驗流程，實作 **7** 種結局條件分支與徽章／證書對應 |
| **MySQL / 資料管理** | 習慣以 Migration 與 Seeder 統一管理資料表與種子資料，維持資料結構與內容同步 | 維護 **50** 筆事件資料與 **20** 類插圖對應，以 **1** 條指令完成全表重建灌檔 |
| **Git / 團隊協作** | 能在時程內合理取捨功能範圍，與組員明確分工並完成交付前的路由與入口清理 | 與 **1** 位組員協作完成專題，收斂非核心後台功能並完成展示版本交付 |

---

## 🎯 個人總結

> 這段期間最大的成長，是從原本只關注單一功能能不能動，轉變為會全面考量**版面結構是否好維護、樣式是否一致、前後端資料如何對齊，以及遇到問題時如何系統性除錯**。透過親自把《職訓局求職大冒險》從資料結構一路串到前端互動畫面，讓我對全端開發流程與工程取捨有了更扎實的掌握。
