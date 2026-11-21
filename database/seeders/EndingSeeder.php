<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\Ending;

class EndingSeeder extends Seeder
{
    public function run(): void
    {
        $endings = [
            // ==========================================
            // 第一優先級：致命壞結局（automatic 自動判定）
            // ==========================================
            [
                'record_code' => 'bad_liver',
                'title' => '【爆肝急診室常客】',
                'description' => '還沒結訓就先在電腦教室昏倒送醫，出院後決定轉行賣雞排養身。',
                'hint' => '千萬不要把肝指數（體力）消耗殆盡，隨時注意身體狀況。',
                'trigger_type' => 'automatic',
                'conditions' => [
                    'max_liver' => 0,
                ],
            ],
            [
                'record_code' => 'bad_san',
                'title' => '【分號幻覺患者】',
                'description' => '看到分號與括號就開始狂笑，被班導強制勸退回家休息。',
                'hint' => '壓力過大時記得放鬆，理智值絕對不能見底。',
                'trigger_type' => 'automatic',
                'conditions' => [
                    'max_san' => 0,
                ],
            ],
            [
                'record_code' => 'bad_attendance',
                'title' => '【時數爆表退訓生】',
                'description' => '請假與遲到時數突破紅線，連期末發表會的門都沒摸到便遭退訓。',
                'hint' => '注意請假與缺席時數，不要挑戰職訓局的考勤紅線。',
                'trigger_type' => 'automatic',
                'conditions' => [
                    'max_attendance_score' => 24, // 假設 24 小時為紅線
                ],
            ],

            // ==========================================
            // 第二優先級：事件觸發型隱藏結局（event）
            // ==========================================
            [
                'record_code' => 'secret',
                'title' => '【提前下車的科技新貴】',
                'description' => '還沒等到結訓發表會，你就憑藉驚人的實力直接拿到科技大廠 Offer 辦理「提早就業」光榮離訓，全班同學投以羨慕的眼光！',
                'hint' => '在第 8–11 週的中後期，當數值達標並觸發獵頭面試事件時，勇敢選擇「參加面試」！',
                'trigger_type' => 'event', // 👈 宣告為事件觸發型，不會被自動迴圈誤判
                'conditions' => [
                    'min_week' => 8,
                    'max_week' => 11,
                    'min_code_power' => 75,
                    'min_san' => 65,
                ],
            ],

            // ==========================================
            // 第三優先級：正常 / 期末結訓結局（automatic 自動判定）
            // ==========================================
            [
                'record_code' => 'true',
                'title' => '【傳說級全端工程師】',
                'description' => '期末 Demo 現場零 Bug 驚豔全場，多家廠商搶著發 Offer，正式開啟工程師傳奇。',
                'hint' => '撐到第 12 週，將技術力與心理素質維持在巔峰狀態。',
                'trigger_type' => 'automatic',
                'conditions' => [
                    'min_week' => 12,
                    'min_code_power' => 85,
                    'min_san' => 60,
                ],
            ],
            [
                'record_code' => 'normal',
                'title' => '【穩健轉職開發者】',
                'description' => '順利完成專題並成功轉職，成為新創團隊中可靠的即戰力。',
                'hint' => '穩扎穩打活到第 12 週，保持基本合格的程式能力。',
                'trigger_type' => 'automatic',
                'conditions' => [
                    'min_week' => 12,
                    'min_code_power' => 60,
                ],
            ],
            [
                'record_code' => 'meme',
                'title' => '【神級嘴砲專案經理】',
                'description' => '雖然程式寫得跌跌撞撞，但意外點滿了簡報與溝通技能，轉行當了 IT 專案經理（PM）。',
                'hint' => '雖然技術力不高，但只要能撐到第 12 週不死，就能解鎖這條神祕出路。',
                'trigger_type' => 'automatic',
                'conditions' => [
                    'min_week' => 12,
                    'max_code_power' => 59,
                ],
            ],
        ];

        foreach ($endings as $ending) {
            Ending::updateOrCreate(
                ['record_code' => $ending['record_code']],
                $ending
            );
        }
    }
}
