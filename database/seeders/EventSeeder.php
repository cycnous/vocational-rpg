<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Event;

class EventSeeder extends Seeder
{
    public function run(): void
    {
        // ==========================================
        // 1. 固定主線事件 (Main Events：第 1, 6, 12 週) (共 3 則)
        // ==========================================

        // ID: 1
        $event1 = Event::create([
            'title' => '開局報到與破冰自我介紹',
            'description' => '第一天踏入職訓局教室，冷氣冷得像冷凍庫。班導要求大家輪流上台自我介紹並說明轉職動機，台下坐著各路牛鬼蛇神。',
            'event_type' => 'main',
            'trigger_week' => 1,
            'phase' => null,
        ]);
        $event1->options()->createMany([
            [
                'content' => '認真展示學習決心，立下成為全端工程師的志願',
                'required_class' => null,
                'code_power_change' => 5,
                'san_change' => -4,
                'liver_change' => 0,
                'attendance_delta' => 0,
                'result_text' => '老師對你點了點頭，但你也感受到了同儕競爭的無形壓力。',
            ],
            [
                'content' => '低調帶過，只說自己是來重新學習基礎的',
                'required_class' => null,
                'code_power_change' => 2,
                'san_change' => 4,
                'liver_change' => 0,
                'attendance_delta' => 0,
                'result_text' => '安全下莊！沒人注意到你，心情輕鬆了不少。',
            ],
            [
                'content' => '【本科系】順口聊起以前寫過演算法與資料結構',
                'required_class' => 'cs_grad',
                'code_power_change' => 7,
                'san_change' => -5,
                'liver_change' => 0,
                'attendance_delta' => 0,
                'result_text' => '全班瞬間把你當成大腿，下課後立刻有五個人來問你問題。',
            ],
        ]);

        // ID: 2
        $event2 = Event::create([
            'title' => '期中專題進度檢核點',
            'description' => '轉眼來到第6週，老師宣布今天進行期中專題進度發表。你的 GitHub repo 還只有 README，而隔壁組已經把前後端串起來了。',
            'event_type' => 'main',
            'trigger_week' => 6,
            'phase' => null,
        ]);
        $event2->options()->createMany([
            [
                'content' => '熬夜趕出最小可行性產品（MVP），硬著頭皮上台',
                'required_class' => null,
                'code_power_change' => 8,
                'san_change' => -6,
                'liver_change' => -8,
                'attendance_delta' => 0,
                'result_text' => '雖然介面陽春，但核心功能成功跑通，獲得了老師的肯定。',
            ],
            [
                'content' => '用精緻的 Figma 原型與架構圖撐場面，強調未來規劃',
                'required_class' => null,
                'code_power_change' => 3,
                'san_change' => -3,
                'liver_change' => -2,
                'attendance_delta' => 0,
                'result_text' => '老師笑著說你的簡報很漂亮，但提醒你該開始寫真正的程式了。',
            ],
            [
                'content' => '【設計背景】用高質感 UI/UX 互動展示驚豔全場',
                'required_class' => 'designer',
                'code_power_change' => 5,
                'san_change' => 4,
                'liver_change' => -4,
                'attendance_delta' => 0,
                'result_text' => '視覺效果太強大，大家暫時忽略了後端還沒接上的事實。',
            ],
        ]);

        // ID: 3
        $event3 = Event::create([
            'title' => '期末專題 Demo 最終戰',
            'description' => '第12週結訓大魔王！台下坐著合作廠商與部門主管，投影機線已經插上你的筆電，準備進行 10 分鐘的實機展示與技術問答。',
            'event_type' => 'main',
            'trigger_week' => 12,
            'phase' => null,
        ]);
        $event3->options()->createMany([
            [
                'content' => '自信演示所有核心功能並流暢回答技術問題',
                'required_class' => null,
                'code_power_change' => 10,
                'san_change' => -5,
                'liver_change' => -5,
                'attendance_delta' => 0,
                'result_text' => '台下廠商頻頻點頭做筆記，12週的努力在這一刻得到了回報！',
            ],
            [
                'content' => '穩紮穩打展示基本流程，遇到難題誠實說明改進方向',
                'required_class' => null,
                'code_power_change' => 6,
                'san_change' => 2,
                'liver_change' => -2,
                'attendance_delta' => 0,
                'result_text' => '雖然沒有炫技，但誠懇與紮實的態度贏得了面試官的好感。',
            ],
        ]);

        // ==========================================
        // 2. 緊急救援事件 (Rescue Events：數值過低時觸發) (共 1 則)
        // ==========================================

        // ID: 4
        $event4 = Event::create([
            'title' => '來自同儕與師長的緊急支援',
            'description' => '你的狀態已經亮起紅燈，雙眼無神地盯著螢幕發呆。班導和隔壁組同學察覺不對勁，決定在午休時間把你拉出教室透透氣。',
            'event_type' => 'rescue',
            'trigger_week' => null,
            'phase' => null,
        ]);
        $event4->options()->createMany([
            [
                'content' => '接受班導的心理輔導與熱咖啡，清空思緒重新出發',
                'required_class' => null,
                'code_power_change' => 0,
                'san_change' => 15,
                'liver_change' => 0,
                'attendance_delta' => 0,
                'result_text' => '聊完之後覺得沒那麼焦慮了，理智線成功接了回來。（理智值 +15）',
            ],
            [
                'content' => '聽從同學建議趴在桌上徹底補眠一個午休',
                'required_class' => null,
                'code_power_change' => 0,
                'san_change' => 0,
                'liver_change' => 15,
                'attendance_delta' => 0,
                'result_text' => '睡飽之後感覺肝臟重新開機，眼前的程式碼也不再重影了。（健康值 +15）',
            ],
        ]);

        // ==========================================
        // 3. 隱藏招募事件 (Secret Events：條件達標觸發) (共 1 則)
        // ==========================================

        // ID: 5
        $event5 = Event::create([
            'title' => '神秘科技公司的提前內推邀請',
            'description' => '你在 GitHub 上的專案與課堂表現引起了合作企業技術長的注意！HR 透過班導聯繫你，開出直接進入終面並提前發 Offer 的條件。',
            'event_type' => 'secret',
            'trigger_week' => null,
            'phase' => null,
        ]);
        $event5->options()->createMany([
            [
                'content' => '接受提前招募邀請！直接簽約進入職場（立即結算隱藏結局）',
                'required_class' => null,
                'code_power_change' => 0,
                'san_change' => 0,
                'liver_change' => 0,
                'attendance_delta' => 0,
                'result_text' => '恭喜你提前拿到科技公司 Offer，正式解鎖隱藏結局【提前下車的科技新貴】！',
            ],
            [
                'content' => '婉拒邀請，決定留到最後完成期末專題 Demo',
                'required_class' => null,
                'code_power_change' => 5,
                'san_change' => 5,
                'liver_change' => 0,
                'attendance_delta' => 0,
                'result_text' => '你選擇有始有終，這份自信讓你的技術實力與心態都更上一層樓。',
            ],
        ]);

        // ==========================================
        // 4. Early 階段隨機事件池 (第 1～4 週) (共 15 則)
        // ==========================================

        // ID: 6
        $event6 = Event::create([
            'title' => '開發環境安裝地獄',
            'description' => '第一堂實作課，老師要大家安裝 XAMPP、VS Code 與 Git。你的共用電腦權限被鎖死，環境變數怎麼設都報錯。',
            'event_type' => 'random',
            'trigger_week' => null,
            'phase' => 'early',
        ]);
        $event6->options()->createMany([
            [
                'content' => '自己查官方文件並研究系統權限，徹底搞懂環境設定',
                'required_class' => null,
                'code_power_change' => 6,
                'san_change' => -5,
                'liver_change' => -3,
                'attendance_delta' => 0,
                'result_text' => '花了一整個下午終於設定完成，對系統底層邏輯更熟悉了。',
            ],
            [
                'content' => '直接舉手請老師過來幫忙遠端排解',
                'required_class' => null,
                'code_power_change' => 2,
                'san_change' => 3,
                'liver_change' => 0,
                'attendance_delta' => 0,
                'result_text' => '老師三兩下就解決了問題，省下了大量折騰的時間。',
            ],
        ]);

        // ID: 7
        $event7 = Event::create([
            'title' => 'CSS 置中大挑戰',
            'description' => '切版作業要求把一個彈出視窗完美水平垂直置中，你試了 margin: auto、position: absolute 卻還是歪在左上角。',
            'event_type' => 'random',
            'trigger_week' => null,
            'phase' => 'early',
        ]);
        $event7->options()->createMany([
            [
                'content' => '徹底研究 Flexbox 與 Grid 排版原理並重寫結構',
                'required_class' => null,
                'code_power_change' => 6,
                'san_change' => -4,
                'liver_change' => -3,
                'attendance_delta' => 0,
                'result_text' => '終於掌握了現代 CSS 排版精髓，以後再也不怕置中了。',
            ],
            [
                'content' => '直接狂加 `<br>` 和 `margin-top: 237px` 硬調到看起來置中',
                'required_class' => null,
                'code_power_change' => -2,
                'san_change' => 5,
                'liver_change' => 0,
                'attendance_delta' => 0,
                'result_text' => '雖然換個螢幕就會跑版，但至少現在眼前看起來很完美。',
            ],
            [
                'content' => '【設計背景】運用盒模型概念快速完成精準像素級排版',
                'required_class' => 'designer',
                'code_power_change' => 7,
                'san_change' => 3,
                'liver_change' => 0,
                'attendance_delta' => 0,
                'result_text' => '版面結構對你來說就像呼吸一樣自然，還順便幫鄰座調好了版面。',
            ],
        ]);

        // ID: 8
        $event8 = Event::create([
            'title' => '職訓局便當的神秘菜色',
            'description' => '中午團訂便當送到了，打開盒蓋看到傳說中的「三色豆炒螢光咖哩」，全班陷入一陣詭異的沉默。',
            'event_type' => 'random',
            'trigger_week' => null,
            'phase' => 'early',
        ]);
        $event8->options()->createMany([
            [
                'content' => '捏著鼻子把便當吃完，省錢又補充熱量',
                'required_class' => null,
                'code_power_change' => 0,
                'san_change' => -5,
                'liver_change' => 4,
                'attendance_delta' => 0,
                'result_text' => '胃是填飽了，但靈魂彷彿被三色豆吸走了一半。',
            ],
            [
                'content' => '果斷放棄便當，衝去外面買喜歡吃的健康餐與手搖飲',
                'required_class' => null,
                'code_power_change' => 0,
                'san_change' => 6,
                'liver_change' => 2,
                'attendance_delta' => 0,
                'result_text' => '美食治癒了心靈，下午寫程式更有動力了！',
            ],
        ]);

        // ID: 9
        $event9 = Event::create([
            'title' => 'JavaScript 非同步的背叛',
            'description' => '你寫了一段 fetch 抓資料，結果 console.log 永遠印出 undefined 或 Promise {<pending>}，完全搞不懂執行順序。',
            'event_type' => 'random',
            'trigger_week' => null,
            'phase' => 'early',
        ]);
        $event9->options()->createMany([
            [
                'content' => '把 Event Loop 與 async/await 觀念重新畫圖釐清',
                'required_class' => null,
                'code_power_change' => 7,
                'san_change' => -6,
                'liver_change' => -4,
                'attendance_delta' => 0,
                'result_text' => '雖然腦細胞死了一大片，但你終於理解 JavaScript 的非同步機制了。',
            ],
            [
                'content' => '先用 `setTimeout(..., 1000)` 硬等一秒再印出來',
                'required_class' => null,
                'code_power_change' => -2,
                'san_change' => 4,
                'liver_change' => 0,
                'attendance_delta' => 0,
                'result_text' => '程式奇蹟似地跑出結果了，但埋下了一顆不定時炸彈。',
            ],
        ]);

        // ID: 10
        $event10 = Event::create([
            'title' => 'Git 第一次推上雲端就出事',
            'description' => '下課前要把作業 push 到 GitHub，結果終端機跳出整排紅字 rejected (non-fast-forward)，你緊張到不敢按任何鍵。',
            'event_type' => 'random',
            'trigger_week' => null,
            'phase' => 'early',
        ]);
        $event10->options()->createMany([
            [
                'content' => '冷靜閱讀錯誤訊息，使用 `git pull --rebase` 完美整合',
                'required_class' => null,
                'code_power_change' => 6,
                'san_change' => -3,
                'liver_change' => 0,
                'attendance_delta' => 0,
                'result_text' => '成功解決版本衝突，你對 Git 指令不再感到恐懼。',
            ],
            [
                'content' => '直接把整個資料夾備份出來，重新 `git clone` 一份覆蓋上去',
                'required_class' => null,
                'code_power_change' => 1,
                'san_change' => 4,
                'liver_change' => 0,
                'attendance_delta' => 0,
                'result_text' => '簡單粗暴但有效，只要沒有人發現就沒事。',
            ],
        ]);

        // ID: 11
        $event11 = Event::create([
            'title' => '教室冷氣溫度大戰',
            'description' => '坐在出風口下的同學冷到穿羽絨衣，坐在角落的同學熱到滿頭大汗，遙控器就放在講台桌邊。',
            'event_type' => 'random',
            'trigger_week' => null,
            'phase' => 'early',
        ]);
        $event11->options()->createMany([
            [
                'content' => '主動起身幫大家把冷氣調成舒適的 25 度送風',
                'required_class' => null,
                'code_power_change' => 0,
                'san_change' => 5,
                'liver_change' => 3,
                'attendance_delta' => 0,
                'result_text' => '全班投以感激的眼神，教室氣氛變得非常融洽。',
            ],
            [
                'content' => '默默穿上外套繼續專心寫今天的練習題',
                'required_class' => null,
                'code_power_change' => 4,
                'san_change' => -2,
                'liver_change' => -2,
                'attendance_delta' => 0,
                'result_text' => '不受外界干擾，多完成了兩個額外練習題。',
            ],
        ]);

        // ID: 12
        $event12 = Event::create([
            'title' => 'RWD 響應式版面崩壞',
            'description' => '在 1920px 螢幕上看起來像藝術品的網頁，一按 F12 切成 768px 手機版，圖片直接把文字擠出螢幕外。',
            'event_type' => 'random',
            'trigger_week' => null,
            'phase' => 'early',
        ]);
        $event12->options()->createMany([
            [
                'content' => '逐一檢查 Media Query 斷點並調整圖片比例',
                'required_class' => null,
                'code_power_change' => 6,
                'san_change' => -4,
                'liver_change' => -3,
                'attendance_delta' => 0,
                'result_text' => '從手機到桌機都能完美自適應，成就感滿滿。',
            ],
            [
                'content' => '加上 `overflow-x: hidden` 把超出螢幕的東西全部藏起來',
                'required_class' => null,
                'code_power_change' => -2,
                'san_change' => 4,
                'liver_change' => 0,
                'attendance_delta' => 0,
                'result_text' => '眼不見為淨，水平捲軸確實消失了。',
            ],
        ]);

        // ID: 13
        $event13 = Event::create([
            'title' => '老師的隨機點名抽問',
            'description' => '下午兩點剛吃飽最想睡的時候，老師突然停下簡報：「來，第 14 號同學，解釋一下什麼是閉包（Closure）。」',
            'event_type' => 'random',
            'trigger_week' => null,
            'phase' => 'early',
        ]);
        $event13->options()->createMany([
            [
                'content' => '硬著頭皮用自己的話回答出核心概念',
                'required_class' => null,
                'code_power_change' => 5,
                'san_change' => -4,
                'liver_change' => 0,
                'attendance_delta' => 0,
                'result_text' => '雖然回答得有點結巴，但重點都有講到，瞬間睡意全消。',
            ],
            [
                'content' => '假裝麥克風或電腦當機，趁機偷瞄筆記再回答',
                'required_class' => null,
                'code_power_change' => 2,
                'san_change' => 2,
                'liver_change' => 0,
                'attendance_delta' => 0,
                'result_text' => '驚險過關！心臟差點跳出來。',
            ],
            [
                'content' => '【跨領域轉職】發揮過去簡報溝通經驗，有條理地舉例說明',
                'required_class' => 'career_changer',
                'code_power_change' => 6,
                'san_change' => 4,
                'liver_change' => 0,
                'attendance_delta' => 0,
                'result_text' => '口條太清晰，連老師都稱讚你的表達能力非常適合當工程師。',
            ],
        ]);

        // ID: 14
        $event14 = Event::create([
            'title' => '共用電腦的神秘遺產',
            'description' => '早上開機打開瀏覽器，發現昨天晚班的學員沒登出 GitHub，甚至連個人履歷草稿都留在桌面上。',
            'event_type' => 'random',
            'trigger_week' => null,
            'phase' => 'early',
        ]);
        $event14->options()->createMany([
            [
                'content' => '幫他把所有帳號登出並清理桌面，提醒自己下課也要清',
                'required_class' => null,
                'code_power_change' => 2,
                'san_change' => 5,
                'liver_change' => 0,
                'attendance_delta' => 0,
                'result_text' => '日行一善！順便養成了嚴謹的資安好習慣。',
            ],
            [
                'content' => '好奇偷看了一下對方的履歷經歷，發現對方竟然是前輩',
                'required_class' => null,
                'code_power_change' => 3,
                'san_change' => -4,
                'liver_change' => 0,
                'attendance_delta' => 0,
                'result_text' => '看到別人的經歷後突然覺得自己還要更努力才行。',
            ],
        ]);

        // ID: 15
        $event15 = Event::create([
            'title' => 'Bootstrap 樣式覆蓋大戰',
            'description' => '你想改掉按鈕預設的藍色，結果寫了 CSS 卻完全沒反應，開開發者工具才發現被 Bootstrap 的權重死死壓住。',
            'event_type' => 'random',
            'trigger_week' => null,
            'phase' => 'early',
        ]);
        $event15->options()->createMany([
            [
                'content' => '改用 CSS `:root` 自訂變數與正確選擇器權重覆蓋樣式',
                'required_class' => null,
                'code_power_change' => 6,
                'san_change' => -3,
                'liver_change' => 0,
                'attendance_delta' => 0,
                'result_text' => '程式碼變得乾淨又好維護，連老師都誇獎你的 CSS 架構。',
            ],
            [
                'content' => '在所有屬性後面狂加 `!important` 強制覆蓋',
                'required_class' => null,
                'code_power_change' => -3,
                'san_change' => 5,
                'liver_change' => 0,
                'attendance_delta' => 0,
                'result_text' => '按鈕顏色瞬間變了，但整個樣式表變得難以維護。',
            ],
        ]);

        // ID: 16
        $event16 = Event::create([
            'title' => '課後留校自習的誘惑',
            'description' => '五點下課鐘響，班導宣布教室開放自習到晚上八點，有幾位捲王同學已經拿出能量飲料準備開戰。',
            'event_type' => 'random',
            'trigger_week' => null,
            'phase' => 'early',
        ]);
        $event16->options()->createMany([
            [
                'content' => '留下來跟著大家一起自習兩小時，把今日進度徹底消化',
                'required_class' => null,
                'code_power_change' => 7,
                'san_change' => -4,
                'liver_change' => -5,
                'attendance_delta' => 0,
                'result_text' => '晚上八點走出教室時雖然很累，但感覺實力明顯提升。',
            ],
            [
                'content' => '準時五點打卡下課回家運動休息，保持規律作息',
                'required_class' => null,
                'code_power_change' => 0,
                'san_change' => 6,
                'liver_change' => 6,
                'attendance_delta' => 0,
                'result_text' => '充分休息是為了走更長遠的路，身心狀態恢復極佳！',
            ],
        ]);

        // ID: 17
        $event17 = Event::create([
            'title' => 'Regex 正規表達式天書',
            'description' => '表單驗證作業要求檢查 Email 與台灣手機格式，你看著網路上複製來的 `/^[a-zA-Z0-9._-]+@.../` 陷入沉思。',
            'event_type' => 'random',
            'trigger_week' => null,
            'phase' => 'early',
        ]);
        $event17->options()->createMany([
            [
                'content' => '打開 Regex101 網站逐字拆解語法規則，寫出精準驗證',
                'required_class' => null,
                'code_power_change' => 6,
                'san_change' => -5,
                'liver_change' => -2,
                'attendance_delta' => 0,
                'result_text' => '終於看懂這串天書在寫什麼了，邏輯思維更上一層樓。',
            ],
            [
                'content' => '直接請 AI 幫忙生成並測試幾個常見案例就交差',
                'required_class' => null,
                'code_power_change' => 2,
                'san_change' => 4,
                'liver_change' => 0,
                'attendance_delta' => 0,
                'result_text' => '快速完成作業，省下來的時間剛好可以喝杯茶。',
            ],
        ]);

        // ID: 18
        $event18 = Event::create([
            'title' => '組隊分組的暗潮洶湧',
            'description' => '專題分組時間到了！大家表面上客氣微笑，私底下都在瘋狂觀察誰是隱藏大神、誰是免費仔。',
            'event_type' => 'random',
            'trigger_week' => null,
            'phase' => 'early',
        ]);
        $event18->options()->createMany([
            [
                'content' => '主動邀請技術力不錯且好溝通的同學一起組隊',
                'required_class' => null,
                'code_power_change' => 4,
                'san_change' => 4,
                'liver_change' => 0,
                'attendance_delta' => 0,
                'result_text' => '成功組成了夢幻小隊，對接下來的專題充滿信心！',
            ],
            [
                'content' => '佛系等待老師隨機分配，順便照顧進度較慢的同學',
                'required_class' => null,
                'code_power_change' => 5,
                'san_change' => -5,
                'liver_change' => -3,
                'attendance_delta' => 0,
                'result_text' => '你自動成為組內的技術擔當，雖然累但成長速度飛快。',
            ],
        ]);

        // ID: 19
        $event19 = Event::create([
            'title' => '忘記簽退的行政危機',
            'description' => '昨天趕著搭公車回家忘記按指紋機簽退，早上系統跳出異常出勤通知，行政人員把你叫到辦公室。',
            'event_type' => 'random',
            'trigger_week' => null,
            'phase' => 'early',
        ]);
        $event19->options()->createMany([
            [
                'content' => '誠懇向行政人員說明情況並填寫異常補登單',
                'required_class' => null,
                'code_power_change' => 0,
                'san_change' => -3,
                'liver_change' => 0,
                'attendance_delta' => 1,
                'result_text' => '行政人員幫你銷掉了大半時數，但仍象徵性記了 1 小時異常紀錄。',
            ],
            [
                'content' => '調出昨日教室監控與 Git 最後提交時間證明自己準時離開',
                'required_class' => null,
                'code_power_change' => 2,
                'san_change' => -4,
                'liver_change' => 0,
                'attendance_delta' => 0,
                'result_text' => '證據確鑿！成功免除任何異常時數紀錄。',
            ],
        ]);

        // ID: 20
        $event20 = Event::create([
            'title' => '第一週小考成績公布',
            'description' => '基礎語法測驗成績發下來了，你的分數剛好卡在及格邊緣，看著旁邊滿分的同學感到一陣焦慮。',
            'event_type' => 'random',
            'trigger_week' => null,
            'phase' => 'early',
        ]);
        $event20->options()->createMany([
            [
                'content' => '把錯題整理成筆記並重新手寫一遍程式碼',
                'required_class' => null,
                'code_power_change' => 6,
                'san_change' => -3,
                'liver_change' => -2,
                'attendance_delta' => 0,
                'result_text' => '把盲點全部補齊了，基礎變得更加穩固。',
            ],
            [
                'content' => '安慰自己考試不代表一切，下課去買塊雞排犒賞自己',
                'required_class' => null,
                'code_power_change' => 0,
                'san_change' => 6,
                'liver_change' => -2,
                'attendance_delta' => 0,
                'result_text' => '心情好多了，但高熱量食物讓身體稍微有點負擔。',
            ],
        ]);

        // ==========================================
        // 5. Midterm 階段隨機事件池 (第 5～9 週) (共 17 則)
        // ==========================================

        // ID: 21
        $event21 = Event::create([
            'title' => '資料庫關聯正規化地獄',
            'description' => '設計專題資料庫時，組員堅持把所有資料塞進同一張大表裡，你試圖解釋一對多與外鍵關聯卻溝通無效。',
            'event_type' => 'random',
            'trigger_week' => null,
            'phase' => 'midterm',
        ]);
        $event21->options()->createMany([
            [
                'content' => '耐心畫出 ER Diagram，說服組員進行資料表拆解與正規化',
                'required_class' => null,
                'code_power_change' => 7,
                'san_change' => -5,
                'liver_change' => -2,
                'attendance_delta' => 0,
                'result_text' => '組員終於看懂了關聯架構，後續寫查詢語法順暢了十倍。',
            ],
            [
                'content' => '妥協先用單張大表開發，免得花太多時間在爭論上',
                'required_class' => null,
                'code_power_change' => -2,
                'san_change' => 4,
                'liver_change' => 0,
                'attendance_delta' => 0,
                'result_text' => '暫時維持了團隊和平，但資料重複問題在後期讓人頭痛。',
            ],
        ]);

        // ID: 22
        $event22 = Event::create([
            'title' => 'Git Merge Conflict 災難',
            'description' => '組員把所有程式碼都寫在同一個 `index.html` 裡並直接推上 main 分支，你的畫面瞬間出現上百行 `<<<<<<< HEAD`。',
            'event_type' => 'random',
            'trigger_week' => null,
            'phase' => 'midterm',
        ]);
        $event22->options()->createMany([
            [
                'content' => '逐行比對程式碼解決衝突，並制定團隊 Git 分支規範',
                'required_class' => null,
                'code_power_change' => 7,
                'san_change' => -6,
                'liver_change' => -4,
                'attendance_delta' => 0,
                'result_text' => '花了一整晚修好專案，從此全組都學會了開 Feature Branch。',
            ],
            [
                'content' => '直接 `git push --force` 覆蓋掉組員的程式碼再叫他重寫',
                'required_class' => null,
                'code_power_change' => 2,
                'san_change' => -7,
                'liver_change' => 0,
                'attendance_delta' => 0,
                'result_text' => '你的進度保住了，但組員看你的眼神充滿了殺氣。',
            ],
        ]);

        // ID: 23
        $event23 = Event::create([
            'title' => '政府 OpenData API 突然掛點',
            'description' => '專題串接的開放資料平台在展示前夕突然回傳 503 Service Unavailable，你們的圖表瞬間變成一片空白。',
            'event_type' => 'random',
            'trigger_week' => null,
            'phase' => 'midterm',
        ]);
        $event23->options()->createMany([
            [
                'content' => '立即撰寫 Local JSON 備援機制與錯誤例外處理（Try-Catch）',
                'required_class' => null,
                'code_power_change' => 8,
                'san_change' => -4,
                'liver_change' => -3,
                'attendance_delta' => 0,
                'result_text' => '系統具備了高可用性，外部 API 掛掉也能無縫切換本地資料！',
            ],
            [
                'content' => '在畫面上放一張「系統維護中」的可愛迷因圖等政府修好',
                'required_class' => null,
                'code_power_change' => 0,
                'san_change' => 5,
                'liver_change' => 2,
                'attendance_delta' => 0,
                'result_text' => '幽默化解危機，大家趁機休息了一下午。',
            ],
        ]);

        // ID: 24
        $event24 = Event::create([
            'title' => 'CORS 跨域請求封鎖',
            'description' => '前端呼叫後端 API 時，Console 跳出經典紅字 `Access to fetch has been blocked by CORS policy`，前後端開始互相甩鍋。',
            'event_type' => 'random',
            'trigger_week' => null,
            'phase' => 'midterm',
        ]);
        $event24->options()->createMany([
            [
                'content' => '研究 HTTP Header 機制，在後端正確設定 `Access-Control-Allow-Origin`',
                'required_class' => null,
                'code_power_change' => 7,
                'san_change' => -4,
                'liver_change' => 0,
                'attendance_delta' => 0,
                'result_text' => '前後端成功握手言和，API 資料順利呈現在畫面上！',
            ],
            [
                'content' => '裝一個瀏覽器擴充套件強制關閉 CORS 檢查先求能動',
                'required_class' => null,
                'code_power_change' => -2,
                'san_change' => 4,
                'liver_change' => 0,
                'attendance_delta' => 0,
                'result_text' => '在自己電腦上能跑了，但換台電腦演示就會直接爆炸。',
            ],
        ]);

        // ID: 25
        $event25 = Event::create([
            'title' => 'SQL 忘記下 WHERE 條件',
            'description' => '測試刪除功能時手滑按太快，一瞬間把測試資料庫裡整張 `users` 表的 500 筆假資料全部清空。',
            'event_type' => 'random',
            'trigger_week' => null,
            'phase' => 'midterm',
        ]);
        $event25->options()->createMany([
            [
                'content' => '趕緊寫 Laravel Seeder 與 Factory 自動生成 500 筆更真實的假資料',
                'required_class' => null,
                'code_power_change' => 7,
                'san_change' => -4,
                'liver_change' => -3,
                'attendance_delta' => 0,
                'result_text' => '因禍得福！學會了自動化資料填充，以後測試方便多了。',
            ],
            [
                'content' => '手忙腳亂地手動一筆一筆重新輸入幾十筆測試資料',
                'required_class' => null,
                'code_power_change' => 1,
                'san_change' => -6,
                'liver_change' => -3,
                'attendance_delta' => 0,
                'result_text' => '花了兩個小時終於補回基本資料，手指按到快抽筋。',
            ],
        ]);

        // ID: 26
        $event26 = Event::create([
            'title' => 'Laravel Migration 遷移卡死',
            'description' => '執行 `php artisan migrate` 時報錯 `Foreign key constraint is incorrectly formed`，整組卡在建表步驟動彈不得。',
            'event_type' => 'random',
            'trigger_week' => null,
            'phase' => 'midterm',
        ]);
        $event26->options()->createMany([
            [
                'content' => '檢查欄位型別（unsignedBigInteger）與建立順序，成功執行遷移',
                'required_class' => null,
                'code_power_change' => 7,
                'san_change' => -4,
                'liver_change' => 0,
                'attendance_delta' => 0,
                'result_text' => '對關聯式資料庫的約束條件有了更深刻的理解。',
            ],
            [
                'content' => '把所有外鍵約束全部刪掉，改成在程式碼裡自己手動對照 ID',
                'required_class' => null,
                'code_power_change' => -2,
                'san_change' => 3,
                'liver_change' => 0,
                'attendance_delta' => 0,
                'result_text' => '雖然順利建表了，但資料庫失去了完整性保護。',
            ],
        ]);

        // ID: 27
        $event27 = Event::create([
            'title' => '組員突然人間蒸發',
            'description' => '負責切版與前端互動的組員連續兩天沒來上課，LINE 訊息不讀不回，而明天就要交階段性進度了。',
            'event_type' => 'random',
            'trigger_week' => null,
            'phase' => 'midterm',
        ]);
        $event27->options()->createMany([
            [
                'content' => '一肩扛起前端切版進度，連夜把核心頁面補齊',
                'required_class' => null,
                'code_power_change' => 8,
                'san_change' => -6,
                'liver_change' => -7,
                'attendance_delta' => 0,
                'result_text' => '你一個人活成了一支隊伍，全棧能力暴增，但肝臟在哀嚎。',
            ],
            [
                'content' => '立即向班導回報並重新調整專案範圍，砍掉非必要頁面',
                'required_class' => null,
                'code_power_change' => 3,
                'san_change' => 2,
                'liver_change' => 0,
                'attendance_delta' => 0,
                'result_text' => '及時止損！確保核心功能在死線前能如期交付。',
            ],
            [
                'content' => '【跨領域轉職】展現專案管理手腕，重新分配剩餘組員任務並建立追蹤表',
                'required_class' => 'career_changer',
                'code_power_change' => 5,
                'san_change' => 3,
                'liver_change' => -2,
                'attendance_delta' => 0,
                'result_text' => '團隊瞬間找回節奏，大家對你的領導協調能力佩服得五體投地。',
            ],
        ]);

        // ID: 28
        $event28 = Event::create([
            'title' => '全班手搖飲團購時刻',
            'description' => '週五下午課程特別沉悶，班長發起手搖飲團購，大家紛紛在表單上狂點全糖珍奶來拯救低迷的理智線。',
            'event_type' => 'random',
            'trigger_week' => null,
            'phase' => 'midterm',
        ]);
        $event28->options()->createMany([
            [
                'content' => '跟著點一杯全糖珍珠奶茶，享受短暫的快樂多巴胺',
                'required_class' => null,
                'code_power_change' => 0,
                'san_change' => 7,
                'liver_change' => -4,
                'attendance_delta' => 0,
                'result_text' => '糖分拯救了瀕臨崩潰的理智，但體重與肝指數稍微抗議了一下。',
            ],
            [
                'content' => '點無糖綠茶並趁機跟同學交流各自專題遇到的技術難題',
                'required_class' => null,
                'code_power_change' => 4,
                'san_change' => 3,
                'liver_change' => 2,
                'attendance_delta' => 0,
                'result_text' => '身心清爽，還意外從別組學到了一個超實用的除錯技巧。',
            ],
        ]);

        // ID: 29
        $event29 = Event::create([
            'title' => '在本機跑得動，上機就壞掉',
            'description' => '「奇怪，在我電腦上明明好好的啊！」這句工程師名言在你們組內響起，換到另一台電腦測試時版面全毀。',
            'event_type' => 'random',
            'trigger_week' => null,
            'phase' => 'midterm',
        ]);
        $event29->options()->createMany([
            [
                'content' => '逐一比對 PHP/Node 版本與 `.env` 環境設定檔，找出差異並寫入文件',
                'required_class' => null,
                'code_power_change' => 7,
                'san_change' => -4,
                'liver_change' => -2,
                'attendance_delta' => 0,
                'result_text' => '問題徹底解決！你寫的部署說明文件成為全組的救命聖經。',
            ],
            [
                'content' => '直接把你的筆電貼上「Demo 專用機」標籤，堅持只用這台展示',
                'required_class' => null,
                'code_power_change' => 0,
                'san_change' => 3,
                'liver_change' => 0,
                'attendance_delta' => 0,
                'result_text' => '物理層面解決問題，但祈禱展示當天這台筆電千萬別當機。',
            ],
        ]);

        // ID: 30
        $event30 = Event::create([
            'title' => '無限迴圈導致瀏覽器當機',
            'description' => '你在 `useEffect` 或 `while` 迴圈裡寫錯終止條件，一存檔瀏覽器瞬間吃滿 100% 記憶體，整台電腦死當。',
            'event_type' => 'random',
            'trigger_week' => null,
            'phase' => 'midterm',
        ]);
        $event30->options()->createMany([
            [
                'content' => '重開機後加上依賴陣列與防抖（Debounce）機制，徹底優化效能',
                'required_class' => null,
                'code_power_change' => 7,
                'san_change' => -4,
                'liver_change' => 0,
                'attendance_delta' => 0,
                'result_text' => '網頁變得絲滑流暢，CPU 風扇終於安靜下來了。',
            ],
            [
                'content' => '趁電腦重開機的五分鐘直接趴在桌上閉目養神',
                'required_class' => null,
                'code_power_change' => 0,
                'san_change' => 4,
                'liver_change' => 4,
                'attendance_delta' => 0,
                'result_text' => '因禍得福獲得了五分鐘的合法休息時間。',
            ],
        ]);

        // ID: 31
        $event31 = Event::create([
            'title' => '需求臨時大轉彎',
            'description' => '老師看過你們的專題雛形後提出建議：「這個功能太單調了，要不要加個即時聊天室或數據儀表板？」',
            'event_type' => 'random',
            'trigger_week' => null,
            'phase' => 'midterm',
        ]);
        $event31->options()->createMany([
            [
                'content' => '評估技術可行性後，挑戰實作即時數據儀表板增加亮點',
                'required_class' => null,
                'code_power_change' => 8,
                'san_change' => -5,
                'liver_change' => -6,
                'attendance_delta' => 0,
                'result_text' => '專案質感瞬間提升一個檔次，但也付出了好幾個晚上的睡眠。',
            ],
            [
                'content' => '禮貌感謝老師建議，並將其列入「二期擴充規劃」以保住現有進度',
                'required_class' => null,
                'code_power_change' => 3,
                'san_change' => 4,
                'liver_change' => 2,
                'attendance_delta' => 0,
                'result_text' => '成功守住開發範疇（Scope），團隊得以穩健推進。',
            ],
        ]);

        // ID: 32
        $event32 = Event::create([
            'title' => '深夜 Debug 靈感爆發',
            'description' => '凌晨一點躺在床上正要睡覺，腦中突然閃過白天卡了六小時的 Bug 解法，你掙扎著要不要爬起來開電腦。',
            'event_type' => 'random',
            'trigger_week' => null,
            'phase' => 'midterm',
        ]);
        $event32->options()->createMany([
            [
                'content' => '立刻跳下床開電腦驗證想法，成功解開困擾已久的 Bug',
                'required_class' => null,
                'code_power_change' => 8,
                'san_change' => 4,
                'liver_change' => -7,
                'attendance_delta' => 0,
                'result_text' => '看到畫面正常運作的瞬間爽感爆表，雖然隔天頂著超深黑眼圈。',
            ],
            [
                'content' => '把靈感記在手機備忘錄裡，堅持睡飽八小時明天再戰',
                'required_class' => null,
                'code_power_change' => 4,
                'san_change' => 3,
                'liver_change' => 6,
                'attendance_delta' => 0,
                'result_text' => '隔天精神飽滿地照著備忘錄十分鐘就修好了 Bug，這才是永續開發！',
            ],
            [
                'content' => '【夜貓子】凌晨一點正是大腦最清醒的黃金時段，順便重構了整個模組',
                'required_class' => 'night_owl',
                'code_power_change' => 9,
                'san_change' => 5,
                'liver_change' => -3,
                'attendance_delta' => 0,
                'result_text' => '深夜的寧靜讓你進入心流狀態，效率是白天的三倍！',
            ],
        ]);

        // ID: 33
        $event33 = Event::create([
            'title' => 'PHP Session 與 Cookie 失靈',
            'description' => '登入功能明明驗證成功了，跳轉頁面後卻又自動被踢回登入畫面，你盯著 `session_start()` 懷疑人生。',
            'event_type' => 'random',
            'trigger_week' => null,
            'phase' => 'midterm',
        ]);
        $event33->options()->createMany([
            [
                'content' => '追蹤請求標頭與 Cookie 網域設定，徹底搞懂狀態保持機制',
                'required_class' => null,
                'code_power_change' => 7,
                'san_change' => -4,
                'liver_change' => 0,
                'attendance_delta' => 0,
                'result_text' => '身分驗證流程終於滴水不漏，對 Web 安全機制更加了解。',
            ],
            [
                'content' => '改用 `localStorage` 存一個 `isLogin = true` 先頂著用',
                'required_class' => null,
                'code_power_change' => -2,
                'san_change' => 4,
                'liver_change' => 0,
                'attendance_delta' => 0,
                'result_text' => '雖然前端一改就能繞過驗證，但至少頁面不會一直跳轉了。',
            ],
        ]);

        // ID: 34
        $event34 = Event::create([
            'title' => 'AI 寫扣產生幻覺',
            'description' => '你請 AI 幫忙重構一段複雜邏輯，它自信滿滿地給了一個看起來很專業、但實際上根本不存在的套件函式。',
            'event_type' => 'random',
            'trigger_week' => null,
            'phase' => 'midterm',
        ]);
        $event34->options()->createMany([
            [
                'content' => '翻閱官方原始碼文件找出正確寫法，並修正 AI 的錯誤',
                'required_class' => null,
                'code_power_change' => 7,
                'san_change' => -3,
                'liver_change' => 0,
                'attendance_delta' => 0,
                'result_text' => '你證明了人類工程師依然無法被 AI 取代！',
            ],
            [
                'content' => '繼續跟 AI 吵架叫它重新生成十次，結果越改越壞',
                'required_class' => null,
                'code_power_change' => -3,
                'san_change' => -6,
                'liver_change' => -2,
                'attendance_delta' => 0,
                'result_text' => '浪費了兩小時在鬼打牆，理智值大幅下降。',
            ],
        ]);

        // ID: 35
        $event35 = Event::create([
            'title' => '期中輔導與職涯面談',
            'description' => '就業輔導員把你約到小房間，詢問你結訓後的求職方向、期望薪資以及目前的學習吸收狀況。',
            'event_type' => 'random',
            'trigger_week' => null,
            'phase' => 'midterm',
        ]);
        $event35->options()->createMany([
            [
                'content' => '認真分析自己的技術優勢並設定明確的目標職缺',
                'required_class' => null,
                'code_power_change' => 4,
                'san_change' => 4,
                'liver_change' => 0,
                'attendance_delta' => 0,
                'result_text' => '方向明確後焦慮感減輕了許多，對未來更有踏實感。',
            ],
            [
                'content' => '坦言目前進度壓力很大，請求輔導員提供歷屆學長姐求職經驗',
                'required_class' => null,
                'code_power_change' => 2,
                'san_change' => 6,
                'liver_change' => 0,
                'attendance_delta' => 0,
                'result_text' => '聽完前輩的經驗分享後信心大增，原來大家都是這樣走過來的。',
            ],
        ]);

        // ID: 36
        $event36 = Event::create([
            'title' => 'NPM / Composer 套件版本衝突',
            'description' => '為了裝一個漂亮的圖表套件，你執行了安裝指令，結果連帶把原本正常的相依套件全部升級搞壞。',
            'event_type' => 'random',
            'trigger_week' => null,
            'phase' => 'midterm',
        ]);
        $event36->options()->createMany([
            [
                'content' => '使用 `git checkout` 還原鎖定檔（lockfile），並查明相容版本再安裝',
                'required_class' => null,
                'code_power_change' => 7,
                'san_change' => -4,
                'liver_change' => 0,
                'attendance_delta' => 0,
                'result_text' => '成功挽救專案環境，深刻體會到版本鎖定檔的重要性。',
            ],
            [
                'content' => '直接刪除 `node_modules` 與 `vendor` 資料夾全部重裝一遍',
                'required_class' => null,
                'code_power_change' => 2,
                'san_change' => -3,
                'liver_change' => 0,
                'attendance_delta' => 0,
                'result_text' => '重裝治百病，等待下載的二十分鐘剛好去泡杯咖啡。',
            ],
        ]);

        // ID: 37
        $event37 = Event::create([
            'title' => '教室網路突然斷線',
            'description' => '正當全班都在查 StackOverflow 和推 Git 時，訓練中心對外網路突然斷線，大家被迫進行純離線盲寫。',
            'event_type' => 'random',
            'trigger_week' => null,
            'phase' => 'midterm',
        ]);
        $event37->options()->createMany([
            [
                'content' => '憑藉記憶與本地文件硬寫邏輯，意外發現自己基礎很紮實',
                'required_class' => null,
                'code_power_change' => 7,
                'san_change' => -3,
                'liver_change' => 0,
                'attendance_delta' => 0,
                'result_text' => '沒有網路也能寫扣，你對自己的技術實力刮目相看！',
            ],
            [
                'content' => '趁機跟組員開線下白板會議，梳理接下來的頁面流程與分工',
                'required_class' => null,
                'code_power_change' => 3,
                'san_change' => 5,
                'liver_change' => 2,
                'attendance_delta' => 0,
                'result_text' => '沒有網路的干擾，團隊溝通效率反而達到了最高峰。',
            ],
        ]);

        // ==========================================
        // 6. Late 階段隨機事件池 (第 10～12 週) (共 13 則)
        // ==========================================

        // ID: 38
        $event38 = Event::create([
            'title' => '雲端伺服器部署大作戰',
            'description' => '距離結訓只剩兩週，必須把專題部署到雲端主機上。面對 Linux 指令、Nginx 設定與 SSL 憑證，你感到頭皮發麻。',
            'event_type' => 'random',
            'trigger_week' => null,
            'phase' => 'late',
        ]);
        $event38->options()->createMany([
            [
                'content' => '一步步設定防火牆、反向代理與 HTTPS，成功讓網站正式上線',
                'required_class' => null,
                'code_power_change' => 8,
                'san_change' => -5,
                'liver_change' => -4,
                'attendance_delta' => 0,
                'result_text' => '看到專屬網址出現綠色鎖頭的那一刻，感覺自己已經是準工程師了！',
            ],
            [
                'content' => '使用一鍵部署平台先快速把網站託管上去，把時間留給修 Bug',
                'required_class' => null,
                'code_power_change' => 4,
                'san_change' => 3,
                'liver_change' => 0,
                'attendance_delta' => 0,
                'result_text' => '高效率完成上線任務，省下了大量折騰伺服器的精力。',
            ],
            [
                'content' => '【本科系】順手寫了自動化部署腳本並配置好資料庫自動備份',
                'required_class' => 'cs_grad',
                'code_power_change' => 9,
                'san_change' => 2,
                'liver_change' => -2,
                'attendance_delta' => 0,
                'result_text' => '連老師都跑來看你的部署架構，直呼已經達到業界 Junior 工程師水準。',
            ],
        ]);

        // ID: 39
        $event39 = Event::create([
            'title' => '履歷自傳健檢被紅字洗版',
            'description' => '職涯顧問發回你的履歷初稿，上面滿滿的批註：「不要寫流水帳」、「缺乏量化數據」、「專案亮點不夠突出」。',
            'event_type' => 'random',
            'trigger_week' => null,
            'phase' => 'late',
        ]);
        $event39->options()->createMany([
            [
                'content' => '虛心接受建議，將專題成果轉化為具體數據與問題解決案例',
                'required_class' => null,
                'code_power_change' => 5,
                'san_change' => -4,
                'liver_change' => -3,
                'attendance_delta' => 0,
                'result_text' => '改完後的履歷專業度暴增，連自己看了都想錄取自己！',
            ],
            [
                'content' => '保留個人風格微調排版，不過度迎合制式模板',
                'required_class' => null,
                'code_power_change' => 2,
                'san_change' => 4,
                'liver_change' => 0,
                'attendance_delta' => 0,
                'result_text' => '維持了真實的自我介紹，心理負擔小了很多。',
            ],
        ]);

        // ID: 40
        $event40 = Event::create([
            'title' => 'Demo 前夕發現嚴重資安漏洞',
            'description' => '組員在測試時隨手在搜尋框輸入 `\' OR 1=1 --`，結果直接繞過權限看到後台所有機密資料。',
            'event_type' => 'random',
            'trigger_week' => null,
            'phase' => 'late',
        ]);
        $event40->options()->createMany([
            [
                'content' => '全面改用參數化查詢（Prepared Statements）與輸入驗證修補漏洞',
                'required_class' => null,
                'code_power_change' => 8,
                'san_change' => -4,
                'liver_change' => -3,
                'attendance_delta' => 0,
                'result_text' => '成功堵住資安大洞，面試時又多了一個超棒的資安實戰故事可講！',
            ],
            [
                'content' => '在前端輸入框把單引號 `\'` 過濾掉，祈禱廠商測試時不會亂打字',
                'required_class' => null,
                'code_power_change' => -3,
                'san_change' => 3,
                'liver_change' => 0,
                'attendance_delta' => 0,
                'result_text' => '治標不治本的防禦，心裡總是毛毛的。',
            ],
        ]);

        // ID: 41
        $event41 = Event::create([
            'title' => '模擬技術面試白板題',
            'description' => '老師邀請業界工程師來進行模擬面試，考官一臉微笑地請你在白板上解釋專案架構並手寫一段演算法。',
            'event_type' => 'random',
            'trigger_week' => null,
            'phase' => 'late',
        ]);
        $event41->options()->createMany([
            [
                'content' => '冷靜邊寫邊講解思考脈絡，成功解出題目並分析時間複雜度',
                'required_class' => null,
                'code_power_change' => 8,
                'san_change' => -5,
                'liver_change' => 0,
                'attendance_delta' => 0,
                'result_text' => '考官對你的邏輯表達非常滿意，給了很高的評價！',
            ],
            [
                'content' => '雖然沒完全寫出來，但誠實說明卡關點並請教考官提示',
                'required_class' => null,
                'code_power_change' => 4,
                'san_change' => 2,
                'liver_change' => 0,
                'attendance_delta' => 0,
                'result_text' => '考官讚賞你的溝通態度與學習潛力，給了許多寶貴建議。',
            ],
        ]);

        // ID: 42
        $event42 = Event::create([
            'title' => '結訓前夕的離別與焦慮',
            'description' => '看著倒數計時器只剩下幾天，教室裡瀰漫著既期待解脫、又害怕畢業即失業的複雜情緒。',
            'event_type' => 'random',
            'trigger_week' => null,
            'phase' => 'late',
        ]);
        $event42->options()->createMany([
            [
                'content' => '把焦慮轉化為動力，列出一張結訓前的最後衝刺檢查清單',
                'required_class' => null,
                'code_power_change' => 5,
                'san_change' => 3,
                'liver_change' => -2,
                'attendance_delta' => 0,
                'result_text' => '看著一項項被打勾的待辦事項，內心重新找回了掌控感。',
            ],
            [
                'content' => '下課後約全組一起去吃頓好的聚餐，互相打氣紓壓',
                'required_class' => null,
                'code_power_change' => 0,
                'san_change' => 8,
                'liver_change' => 2,
                'attendance_delta' => 0,
                'result_text' => '革命情感讓人無比溫暖，大家約好結訓後也要保持聯絡！',
            ],
        ]);

        // ID: 43
        $event43 = Event::create([
            'title' => '專題簡報 PPT 視覺大翻修',
            'description' => '系統功能終於勉強跑通了，但簡報還是白底黑字。距離上台彩排只剩半天，必須決定要繼續修 Bug 還是美化簡報。',
            'event_type' => 'random',
            'trigger_week' => null,
            'phase' => 'late',
        ]);
        $event43->options()->createMany([
            [
                'content' => '優先確保核心功能穩定無 Bug，用簡潔清晰的結構做簡報',
                'required_class' => null,
                'code_power_change' => 6,
                'san_change' => -2,
                'liver_change' => -2,
                'attendance_delta' => 0,
                'result_text' => '功能穩如泰山，Demo 時完全沒有出任何意外。',
            ],
            [
                'content' => '通宵把簡報視覺動畫做到極致，包裝出商業產品的質感',
                'required_class' => null,
                'code_power_change' => 3,
                'san_change' => -4,
                'liver_change' => -6,
                'attendance_delta' => 0,
                'result_text' => '視覺效果震撼全場，但你上台時差點站著睡著。',
            ],
        ]);

        // ID: 44
        $event44 = Event::create([
            'title' => 'GitHub 綠點與作品集整理',
            'description' => '為了讓面試官留下好印象，你決定花時間整理 GitHub README、補上系統架構圖與 Demo GIF 動畫。',
            'event_type' => 'random',
            'trigger_week' => null,
            'phase' => 'late',
        ]);
        $event44->options()->createMany([
            [
                'content' => '撰寫詳盡的技術文件、架構圖與測試帳號說明',
                'required_class' => null,
                'code_power_change' => 6,
                'san_change' => -3,
                'liver_change' => -2,
                'attendance_delta' => 0,
                'result_text' => '專業度滿分的作品集門面，讓看過 repo 的工程師印象深刻。',
            ],
            [
                'content' => '簡單補上幾張截圖與線上網址，把時間留給刷面試題',
                'required_class' => null,
                'code_power_change' => 4,
                'san_change' => 2,
                'liver_change' => 0,
                'attendance_delta' => 0,
                'result_text' => '重點都有呈現，同時也多刷了幾道高頻面試考題。',
            ],
        ]);

        // ID: 45
        $event45 = Event::create([
            'title' => '求職網站第一波投遞轟炸',
            'description' => '你打開人力銀行把履歷狀態設為「開放」，看著滿滿的職缺列表，手指停在「應徵」按鈕上猶豫不決。',
            'event_type' => 'random',
            'trigger_week' => null,
            'phase' => 'late',
        ]);
        $event45->options()->createMany([
            [
                'content' => '精選 10 家符合技術棧的公司，為每家客製化撰寫求職信',
                'required_class' => null,
                'code_power_change' => 4,
                'san_change' => -4,
                'liver_change' => -2,
                'attendance_delta' => 0,
                'result_text' => '精準打擊！隔天立刻收到了三家優質公司的面試邀約。',
            ],
            [
                'content' => '開啟海投模式，一鍵投遞 50 家公司先試試水溫',
                'required_class' => null,
                'code_power_change' => 1,
                'san_change' => 3,
                'liver_change' => 0,
                'attendance_delta' => 0,
                'result_text' => '投遞數量讓人安心，接下來就等著接面試電話了。',
            ],
        ]);

        // ID: 46
        $event46 = Event::create([
            'title' => '資料庫假資料看起來太假',
            'description' => 'Demo 彩排時，老師指出你們網站上的使用者名稱全是 `test1`、`asdfgh`，商品圖片全破圖，非常影響觀感。',
            'event_type' => 'random',
            'trigger_week' => null,
            'phase' => 'late',
        ]);
        $event46->options()->createMany([
            [
                'content' => '花時間準備真實擬真的資料與高畫質 `.avif` 圖片，提升產品沉浸感',
                'required_class' => null,
                'code_power_change' => 5,
                'san_change' => -3,
                'liver_change' => -2,
                'attendance_delta' => 0,
                'result_text' => '網站瞬間變得像真實營運中的商業服務，質感大加分！',
            ],
            [
                'content' => '只修改首頁展示用的前五筆資料，其他頁面快速帶過',
                'required_class' => null,
                'code_power_change' => 2,
                'san_change' => 3,
                'liver_change' => 0,
                'attendance_delta' => 0,
                'result_text' => '省時省力，只要展示時不要亂點到分頁就沒問題。',
            ],
        ]);

        // ID: 47
        $event47 = Event::create([
            'title' => 'Demo 現場網路不穩預案',
            'description' => '學長姐警告結訓發表會當天現場 Wi-Fi 很容易塞車，如果線上伺服器連不上，整組就會在廠商面前開天窗。',
            'event_type' => 'random',
            'trigger_week' => null,
            'phase' => 'late',
        ]);
        $event47->options()->createMany([
            [
                'content' => '準備好本地端雙備援環境並預錄好完整操作影片以防萬一',
                'required_class' => null,
                'code_power_change' => 6,
                'san_change' => -3,
                'liver_change' => -2,
                'attendance_delta' => 0,
                'result_text' => '萬無一失的雙重保險，上台前心裡踏實了許多。',
            ],
            [
                'content' => '相信現場網路與自己的運氣，直接用線上環境硬上',
                'required_class' => null,
                'code_power_change' => 2,
                'san_change' => 4,
                'liver_change' => 0,
                'attendance_delta' => 0,
                'result_text' => '省下了準備備案的時間，但上台前心跳加速到極限。',
            ],
        ]);

        // ID: 48
        $event48 = Event::create([
            'title' => '深夜爆肝趕工的咖啡因極限',
            'description' => '最後衝刺週，你已經連續三天每天只睡四小時，手邊的第二杯黑咖啡已經見底，心臟跳得飛快。',
            'event_type' => 'random',
            'trigger_week' => null,
            'phase' => 'late',
        ]);
        $event48->options()->createMany([
            [
                'content' => '咬牙喝下第三杯咖啡撐完最後一段效能優化',
                'required_class' => null,
                'code_power_change' => 7,
                'san_change' => -5,
                'liver_change' => -8,
                'attendance_delta' => 0,
                'result_text' => '載入速度成功壓進 1 秒內，但你的肝臟已經發出最高級別警報！',
            ],
            [
                'content' => '果斷關掉電腦回家睡足八小時，保留體力迎接發表會',
                'required_class' => null,
                'code_power_change' => 0,
                'san_change' => 5,
                'liver_change' => 8,
                'attendance_delta' => 0,
                'result_text' => '身體才是革命的本錢，隔天精神奕奕地走進教室。',
            ],
            [
                'content' => '【夜貓子】靠著長期熬夜練就的咖啡因抗性，穩健收尾所有細節',
                'required_class' => 'night_owl',
                'code_power_change' => 7,
                'san_change' => 2,
                'liver_change' => -3,
                'attendance_delta' => 0,
                'result_text' => '對你來說這只是日常作息，輕鬆完成最後收尾。',
            ],
        ]);

        // ID: 49
        $event49 = Event::create([
            'title' => '廠商媒合會的事前情報戰',
            'description' => '班導公布了結訓當天會來現場徵才的 15 家科技公司名單，大家開始瘋狂打聽各家公司的技術棧與風評。',
            'event_type' => 'random',
            'trigger_week' => null,
            'phase' => 'late',
        ]);
        $event49->options()->createMany([
            [
                'content' => '針對心儀的 3 家公司深入研究其產品與技術需求，準備專屬提問',
                'required_class' => null,
                'code_power_change' => 5,
                'san_change' => -2,
                'liver_change' => -2,
                'attendance_delta' => 0,
                'result_text' => '知己知彼百戰百勝，你已經準備好在媒合會上大放異彩。',
            ],
            [
                'content' => '跟同學互相交換情報並模擬自我介紹，減輕緊張感',
                'required_class' => null,
                'code_power_change' => 3,
                'san_change' => 5,
                'liver_change' => 0,
                'attendance_delta' => 0,
                'result_text' => '大家互相鼓勵、交換面試題庫，氣氛溫暖又充滿力量。',
            ],
        ]);

        // ID: 50
        $event50 = Event::create([
            'title' => '最後一次功能凍結（Code Freeze）',
            'description' => '距離最終 Demo 只剩 24 小時，組員突然說：「我剛想到一個超酷的新功能，現在加進去只要一小時！」',
            'event_type' => 'random',
            'trigger_week' => null,
            'phase' => 'late',
        ]);
        $event50->options()->createMany([
            [
                'content' => '嚴格執行 Code Freeze！堅決拒絕改動並專注於最終彩排',
                'required_class' => null,
                'code_power_change' => 5,
                'san_change' => 4,
                'liver_change' => 2,
                'attendance_delta' => 0,
                'result_text' => '你展現了成熟工程師的紀律，成功守住了系統穩定性！',
            ],
            [
                'content' => '忍不住手癢跟著一起改，結果半夜把原本正常的登入功能改壞了',
                'required_class' => null,
                'code_power_change' => -4,
                'san_change' => -8,
                'liver_change' => -6,
                'attendance_delta' => 0,
                'result_text' => '血淋淋的教訓：永遠不要在 Demo 前一天晚上改核心程式碼！',
            ],
        ]);
    }
}
