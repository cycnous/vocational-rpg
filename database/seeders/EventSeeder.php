<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Event;

class EventSeeder extends Seeder
{
    public function run(): void
    {
        // ==========================================
        // 1. 固定主線事件 (Main Events：第 1, 6, 12 週)
        // ==========================================
        
        // 第 1 週主線
        $event1 = Event::create([
            'title' => '第 1 週：開局報到與震撼教育',
            'description' => '踏入職訓局教室的第一天，講師直接開啟投影片：「本期培訓淘汰率 30%，從今天開始各位都是準工程師了。」周遭同學眼神充滿殺氣。',
            'event_type' => 'main',
            'trigger_week' => 1,
            'phase' => null,
        ]);
        $event1->options()->createMany([
            [
                'content' => '乖乖聽講，認真抄筆記建立基礎觀念。',
                'required_class' => null,
                'code_power_change' => 5,
                'san_change' => -5,
                'liver_change' => 0,
                'attendance_delta' => 0,
                'result_text' => '你扎扎實實地寫下了筆記，程式力微幅提升，但精神有些疲憊。',
            ],
            [
                'content' => '趁下課主動跟左右鄰居破冰，建立戰友情報網。',
                'required_class' => null,
                'code_power_change' => 2,
                'san_change' => 5,
                'liver_change' => 0,
                'attendance_delta' => 0,
                'result_text' => '認識了幾位好相處的同學，緊繃的心情放鬆了不少。',
            ],
            [
                'content' => '（冷笑）這不就是最基礎的 CRUD 概念嗎？直接翹課去喝咖啡。',
                'required_class' => 'veteran',
                'code_power_change' => 0,
                'san_change' => 10,
                'liver_change' => -5,
                'attendance_delta' => -1,
                'result_text' => '老手就是老手，悠閒地享受了下午茶時光，理智值上升！',
            ],
        ]);

        // 第 6 週主線 (期中檢核點)
        $event2 = Event::create([
            'title' => '第 6 週：期中修羅場大檢核',
            'description' => '期中專題 Demo 日到來！各組紛紛展現前端特效與資料庫串接，台下評審老師的表情逐漸母湯。',
            'event_type' => 'main',
            'trigger_week' => 6,
            'phase' => null,
        ]);
        $event2->options()->createMany([
            [
                'content' => '全力秀出精心打造的關聯式資料庫與 RWD 排版！',
                'required_class' => null,
                'code_power_change' => 12,
                'san_change' => -10,
                'liver_change' => -15,
                'attendance_delta' => 0,
                'result_text' => '雖然爆肝趕工，但 Demo 順利過關，獲得老師高度讚賞！',
            ],
            [
                'content' => '功能雖然陽春，但靠著超強簡報技巧與 UI 設計包裝混過去。',
                'required_class' => null,
                'code_power_change' => 5,
                'san_change' => 5,
                'liver_change' => -5,
                'attendance_delta' => 0,
                'result_text' => '老師覺得介面很漂亮，沒發現後端其實還有幾個 Bug 沒修好。',
            ],
            [
                'content' => 'Demo 前夕系統突然大崩潰，硬著頭皮上台現場 Live Debug。',
                'required_class' => null,
                'code_power_change' => 8,
                'san_change' => -20,
                'liver_change' => -10,
                'attendance_delta' => 0,
                'result_text' => '心臟差點停掉，但居然在台上奇蹟似地修好了，抗壓性大幅提升！',
            ],
        ]);

        // 第 12 週主線 (最終戰)
        $event3 = Event::create([
            'title' => '第 12 週：期末專題 Demo 最終戰',
            'description' => '結訓典禮暨專題發表會。三個月的血淚交織，今天就是向企業廠商證明自己的最後一刻！',
            'event_type' => 'main',
            'trigger_week' => 12,
            'phase' => null,
        ]);
        $event3->options()->createMany([
            [
                'content' => '自信上台，流暢展示全端專案架構與商業邏輯。',
                'required_class' => null,
                'code_power_change' => 20,
                'san_change' => 20,
                'liver_change' => 0,
                'attendance_delta' => 0,
                'result_text' => '全場掌聲響起！企業主管頻頻點頭，你成功從職訓局地獄畢業了！',
            ],
            [
                'content' => '在 QA 環節主動剖析系統效能瓶頸與未來重構方向。',
                'required_class' => null,
                'code_power_change' => 25,
                'san_change' => 10,
                'liver_change' => -5,
                'attendance_delta' => 0,
                'result_text' => '展現出超越一般新人的工程思維，台下廠商立刻遞出了面試邀請！',
            ],
        ]);


        // ==========================================
        // 2. Early 階段隨機事件池 (第 2～4 週，共 5 則)
        // ==========================================

        $early1 = Event::create([
            'title' => 'Git 發生嚴重的 Merge Conflict',
            'description' => '協作時不小心把組員辛苦寫的程式碼全部蓋掉了！畫面上出現整片的紅色衝突標記...',
            'event_type' => 'random',
            'trigger_week' => null,
            'phase' => 'early',
        ]);
        $early1->options()->createMany([
            [
                'content' => '冷靜地用指令一行一行比對並解決衝突。',
                'required_class' => null,
                'code_power_change' => 6,
                'san_change' => -10,
                'liver_change' => -5,
                'attendance_delta' => 0,
                'result_text' => '花了一番功夫終於解開衝突，Git 觀念變得無比紮實。',
            ],
            [
                'content' => '請喝飲料拜託隔壁的神人同學幫忙救火。',
                'required_class' => null,
                'code_power_change' => 2,
                'san_change' => 5,
                'liver_change' => 0,
                'attendance_delta' => 0,
                'result_text' => '神人三兩下就解掉了，雖然荷包失血但保住了理智。',
            ],
        ]);

        $early2 = Event::create([
            'title' => 'CSS 排版之謎：永遠置中不了的 Div',
            'description' => '為了讓一個按鈕垂直水平置中，你已經調整了兩個小時的 margin 與 position，畫面依然歪一邊。',
            'event_type' => 'random',
            'trigger_week' => null,
            'phase' => 'early',
        ]);
        $early2->options()->createMany([
            [
                'content' => '徹底研讀 Flexbox 與 Grid 屬性，從底層搞懂排版機制。',
                'required_class' => null,
                'code_power_change' => 5,
                'san_change' => -8,
                'liver_change' => 0,
                'attendance_delta' => 0,
                'result_text' => '任督二脈被打通了！從此之後切版如魚得水。',
            ],
            [
                'content' => '眼不見為淨，直接套用 Bootstrap 預設元件庫結案。',
                'required_class' => null,
                'code_power_change' => 2,
                'san_change' => 8,
                'liver_change' => 0,
                'attendance_delta' => 0,
                'result_text' => '五分鐘搞定收工，準時下課去吃晚餐！',
            ],
        ]);

        $early3 = Event::create([
            'title' => '突如其來的隨堂小考',
            'description' => '早上九點剛踏進教室，講師就宣布：「把課本收起來，今天考迴圈與陣列操作！」',
            'event_type' => 'random',
            'trigger_week' => null,
            'phase' => 'early',
        ]);
        $early3->options()->createMany([
            [
                'content' => '憑藉平時刷題的肌肉記憶，奮筆疾書寫出最佳解。',
                'required_class' => null,
                'code_power_change' => 7,
                'san_change' => -5,
                'liver_change' => 0,
                'attendance_delta' => 0,
                'result_text' => '拿到滿分！連邊界條件都考慮得一清二楚。',
            ],
            [
                'content' => '發現題目全不會寫，乾脆在考卷背面畫起架構流程圖。',
                'required_class' => null,
                'code_power_change' => 0,
                'san_change' => 5,
                'liver_change' => 0,
                'attendance_delta' => 0,
                'result_text' => '雖然考了個鴨蛋，但心態非常平穩，決定晚上回家重頭複習。',
            ],
        ]);

        $early4 = Event::create([
            'title' => '本地環境大災難：XAMPP 罷工了',
            'description' => 'Apache 突然顯示 Port 被佔用無法啟動，MySQL 資料庫也連不上，紅字報錯洗滿整個控制面板。',
            'event_type' => 'random',
            'trigger_week' => null,
            'phase' => 'early',
        ]);
        $early4->options()->createMany([
            [
                'content' => '翻遍系統 Log 檔與通訊埠設定，親自排查衝突原因。',
                'required_class' => null,
                'code_power_change' => 6,
                'san_change' => -12,
                'liver_change' => -5,
                'attendance_delta' => 0,
                'result_text' => '成功揪出是背景軟體搶了 80 Port，除錯經驗值大增！',
            ],
            [
                'content' => '不管了，資料備份出來直接砍掉重裝！',
                'required_class' => null,
                'code_power_change' => 1,
                'san_change' => -5,
                'liver_change' => 0,
                'attendance_delta' => 0,
                'result_text' => '重裝治百病，雖然花了一點時間但總算能繼續寫扣了。',
            ],
        ]);

        $early5 = Event::create([
            'title' => '班導的午後點心時間',
            'description' => '週五下午大家寫程式寫到眼神渙散時，班導突然提著兩大袋雞排與珍奶走進教室！',
            'event_type' => 'random',
            'trigger_week' => null,
            'phase' => 'early',
        ]);
        $early5->options()->createMany([
            [
                'content' => '太幸福了！一邊啃雞排一邊跟同學討論這週的程式作業。',
                'required_class' => null,
                'code_power_change' => 3,
                'san_change' => 15,
                'liver_change' => -5,
                'attendance_delta' => 0,
                'result_text' => '熱量帶來快樂，理智值大幅回升！（但膽固醇與肝稍微抗議了一下）',
            ],
            [
                'content' => '謝絕高熱量誘惑，喝杯無糖綠茶繼續專注刻功能。',
                'required_class' => null,
                'code_power_change' => 6,
                'san_change' => -3,
                'liver_change' => 5,
                'attendance_delta' => 0,
                'result_text' => '極致的自律！趁著大家吃點心的時間又多寫完了一個模組。',
            ],
        ]);


        // ==========================================
        // 3. Midterm 階段隨機事件池 (第 5, 7, 8, 9 週，共 5 則)
        // ==========================================

        $mid1 = Event::create([
            'title' => '專案趕工期的深夜咖啡',
            'description' => '距離專題交件只剩三天，核心功能還有一半沒寫完，桌上已經疊了五罐提神飲料。',
            'event_type' => 'random',
            'trigger_week' => null,
            'phase' => 'midterm',
        ]);
        $mid1->options()->createMany([
            [
                'content' => '乾杯！繼續熬夜爆肝把前後端串接刻完。',
                'required_class' => null,
                'code_power_change' => 10,
                'san_change' => -15,
                'liver_change' => -20,
                'attendance_delta' => 0,
                'result_text' => '功能如期完成了，但肝指數急速拉警報，隔天差點爬不起床。',
            ],
            [
                'content' => '果斷砍掉非核心的炫炮特效，優先確保 MVP 主流程穩定。',
                'required_class' => null,
                'code_power_change' => 5,
                'san_change' => 5,
                'liver_change' => 0,
                'attendance_delta' => 0,
                'result_text' => '懂得取捨才是成熟的工程師！準時睡覺保住了健康。',
            ],
        ]);

        $mid2 = Event::create([
            'title' => '資料庫關聯設計大重構',
            'description' => '寫到一半才發現當初資料表正規化沒做好，查詢資料要寫超多層巢狀迴圈，效能慘不忍睹。',
            'event_type' => 'random',
            'trigger_week' => null,
            'phase' => 'midterm',
        ]);
        $mid2->options()->createMany([
            [
                'content' => '咬牙重寫 Migration 與 Eloquent 關聯，徹底改善架構。',
                'required_class' => null,
                'code_power_change' => 12,
                'san_change' => -15,
                'liver_change' => -10,
                'attendance_delta' => 0,
                'result_text' => '陣痛期過後，程式碼變得乾淨優雅，查詢速度飛快！',
            ],
            [
                'content' => '先用原生 SQL 硬湊出結果，能動就不要去碰它！',
                'required_class' => null,
                'code_power_change' => 3,
                'san_change' => 5,
                'liver_change' => 0,
                'attendance_delta' => 0,
                'result_text' => '暫時解決了眼前的問題，但心裡隱約覺得埋下了一顆技術債炸彈。',
            ],
        ]);

        $mid3 = Event::create([
            'title' => 'API 串接的 CORS 跨域紅字地獄',
            'description' => '前端 fetch 一直被瀏覽器擋下來，Console 噴出滿滿的 Access-Control-Allow-Origin 錯誤。',
            'event_type' => 'random',
            'trigger_week' => null,
            'phase' => 'midterm',
        ]);
        $mid3->options()->createMany([
            [
                'content' => '研究 HTTP Header 機制，在後端正確設定 Middleware 放行。',
                'required_class' => null,
                'code_power_change' => 8,
                'san_change' => -10,
                'liver_change' => -5,
                'attendance_delta' => 0,
                'result_text' => '完全理解前後端分離的溝通原理了，功力大增！',
            ],
            [
                'content' => '把前端畫面直接塞進後端框架裡一起渲染，繞過跨域問題。',
                'required_class' => null,
                'code_power_change' => 4,
                'san_change' => 5,
                'liver_change' => 0,
                'attendance_delta' => 0,
                'result_text' => '換個思路海闊天空，問題瞬間消失！',
            ],
        ]);

        $mid4 = Event::create([
            'title' => '組員突然提出「加個小功能」',
            'description' => '專題架構都定案了，組員突然興奮地跑來說：「我們再加個即時聊天室跟金流串接好不好？」',
            'event_type' => 'random',
            'trigger_week' => null,
            'phase' => 'midterm',
        ]);
        $mid4->options()->createMany([
            [
                'content' => '化身無情的專案經理，拿出甘特圖嚴正拒絕需求蔓延。',
                'required_class' => null,
                'code_power_change' => 4,
                'san_change' => 10,
                'liver_change' => 5,
                'attendance_delta' => 0,
                'result_text' => '成功守住了團隊的肝臟與開發時程，大家鬆了一口氣。',
            ],
            [
                'content' => '熱血沸騰地答應了！自己扛下新功能的開發研究。',
                'required_class' => null,
                'code_power_change' => 12,
                'san_change' => -15,
                'liver_change' => -15,
                'attendance_delta' => 0,
                'result_text' => '學會了 WebSocket 與第三方 API 串接，技術力暴漲但快累垮了。',
            ],
        ]);

        $mid5 = Event::create([
            'title' => '周末技術社群黑客松',
            'description' => '這週末剛好有一場線下開發者交流活動，許多業界前輩都會到場分享實戰經驗。',
            'event_type' => 'random',
            'trigger_week' => null,
            'phase' => 'midterm',
        ]);
        $mid5->options()->createMany([
            [
                'content' => '犧牲假日跑去參加，積極向前輩請教架構與職涯問題。',
                'required_class' => null,
                'code_power_change' => 8,
                'san_change' => 5,
                'liver_change' => -10,
                'attendance_delta' => 0,
                'result_text' => '眼界大開！獲得了許多課本上學不到的業界實務秘訣。',
            ],
            [
                'content' => '在家睡到自然醒，徹底遠離電腦螢幕放空兩天。',
                'required_class' => null,
                'code_power_change' => 0,
                'san_change' => 20,
                'liver_change' => 20,
                'attendance_delta' => 0,
                'result_text' => '滿血復活！週一回到教室時精神飽滿、神清氣爽。',
            ],
        ]);


        // ==========================================
        // 4. Late 階段隨機事件池 (第 10～11 週，共 4 則)
        // ==========================================

        $late1 = Event::create([
            'title' => '履歷投遞與技術面試焦慮',
            'description' => '距離結訓越來越近，開始陸續接到企業的面試邀約，看著白板題題庫心裡既期待又怕受傷害。',
            'event_type' => 'random',
            'trigger_week' => null,
            'phase' => 'late',
        ]);
        $late1->options()->createMany([
            [
                'content' => '每天晚上刷兩題演算法，並把專案亮點整理成 STAR 法則。',
                'required_class' => null,
                'code_power_change' => 8,
                'san_change' => -10,
                'liver_change' => -5,
                'attendance_delta' => 0,
                'result_text' => '準備充分帶來底氣，模擬面試時對答如流！',
            ],
            [
                'content' => '請假半天直接去參加企業實體面試，以戰養戰！',
                'required_class' => null,
                'code_power_change' => 6,
                'san_change' => -5,
                'liver_change' => 0,
                'attendance_delta' => -1,
                'result_text' => '雖然扣了點出勤時數，但實際體驗了面試官的犀利提問，收穫滿滿。',
            ],
        ]);

        $late2 = Event::create([
            'title' => '線上雲端部署的最後一哩路',
            'description' => '本機端跑得好好的專案，一推上雲端伺服器設定 Nginx 與 SSL 憑證就出現 502 Bad Gateway。',
            'event_type' => 'random',
            'trigger_week' => null,
            'phase' => 'late',
        ]);
        $late2->options()->createMany([
            [
                'content' => '硬著頭皮查 Linux 權限與設定檔，親自打通部署流程。',
                'required_class' => null,
                'code_power_change' => 10,
                'san_change' => -12,
                'liver_change' => -10,
                'attendance_delta' => 0,
                'result_text' => '看到網址出現綠色安全鎖頭的那一刻，感動到差點哭出來！',
            ],
            [
                'content' => '改用一鍵部署平台快速上線，把時間留給簡報排練。',
                'required_class' => null,
                'code_power_change' => 4,
                'san_change' => 8,
                'liver_change' => 0,
                'attendance_delta' => 0,
                'result_text' => '穩定上線就是王道！省下來的時間把 Demo 講稿練得滾瓜爛熟。',
            ],
        ]);

        $late3 = Event::create([
            'title' => '冒牌者症候群發作',
            'description' => '看到其他同學的專題畫面超華麗，突然懷疑自己這三個月到底學了什麼，覺得自己根本還不能當工程師。',
            'event_type' => 'random',
            'trigger_week' => null,
            'phase' => 'late',
        ]);
        $late3->options()->createMany([
            [
                'content' => '翻開第一週寫的程式碼對比現在，客觀檢視自己的成長軌跡。',
                'required_class' => null,
                'code_power_change' => 3,
                'san_change' => 15,
                'liver_change' => 5,
                'attendance_delta' => 0,
                'result_text' => '發現自己已經能獨立完成全端系統了，焦慮感一掃而空！',
            ],
            [
                'content' => '找班導或講師深談，尋求客觀的職涯評估與建議。',
                'required_class' => null,
                'code_power_change' => 2,
                'san_change' => 18,
                'liver_change' => 0,
                'attendance_delta' => 0,
                'result_text' => '講師肯定了你的系統架構能力，讓你重新找回自信！',
            ],
        ]);

        $late4 = Event::create([
            'title' => '專題簡報與 Demo 彩排日',
            'description' => '發表會前的最後一次全班彩排，講師拿著碼錶在台下嚴格計時並挑出各種細節毛病。',
            'event_type' => 'random',
            'trigger_week' => null,
            'phase' => 'late',
        ]);
        $late4->options()->createMany([
            [
                'content' => '虛心記下所有建議，晚上立刻修正系統邊界防呆與簡報節奏。',
                'required_class' => null,
                'code_power_change' => 7,
                'san_change' => -8,
                'liver_change' => -10,
                'attendance_delta' => 0,
                'result_text' => '專案完整度達到巔峰，已經做好萬全準備迎接最終戰！',
            ],
            [
                'content' => '錄製一份備用的操作展示影片，防止正式發表時網路斷線。',
                'required_class' => null,
                'code_power_change' => 4,
                'san_change' => 10,
                'liver_change' => 0,
                'attendance_delta' => 0,
                'result_text' => '資深工程師的風險控管思維！有了雙重保險，心裡踏實多了。',
            ],
        ]);


        // ==========================================
        // 5. 緊急救援事件 (Rescue Events：數值過低時觸發)
        // ==========================================
        $rescue1 = Event::create([
            'title' => '班導的強制關機令',
            'description' => '你的理智值或肝指數已經見底，整個人趴在鍵盤上神智不清。班導路過直接幫你強制關機：「給我去後面休息！」',
            'event_type' => 'rescue',
            'trigger_week' => null,
            'phase' => null,
        ]);
        $rescue1->options()->createMany([
            [
                'content' => '乖乖聽話去保健室睡覺補血。',
                'required_class' => null,
                'code_power_change' => -5,
                'san_change' => 30,
                'liver_change' => 30,
                'attendance_delta' => -2,
                'result_text' => '雖然進度稍微落後且扣了出勤額度，但總算把命撿回來了。',
            ],
            [
                'content' => '去附近公園散步曬太陽，買杯熱牛奶放空一小時。',
                'required_class' => null,
                'code_power_change' => -2,
                'san_change' => 25,
                'liver_change' => 20,
                'attendance_delta' => -1,
                'result_text' => '呼吸新鮮空氣後大腦重新開機，狀態恢復了不少。',
            ],
        ]);
    }
}