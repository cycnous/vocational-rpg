<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Ending;

class EndingSeeder extends Seeder
{
    public function run(): void
    {
        $endings = [
            [
                'record_code' => 'secret',
                'title' => '【提前下車的科技新貴】',
                'description' => '第 8–11 週期間，當程式力 >= 75 且理智值 >= 65 時觸發！還沒等到結訓發表會，你就憑藉驚人的實力直接拿到科技大廠 Offer 辦理「提早就業」光榮離訓，全班同學投以羨慕的眼光！',
            ],
            [
                'record_code' => 'true',
                'title' => '【傳說級全端工程師】',
                'description' => '存活至第 12 週，且程式力 >= 85、理智 >= 60。期末 Demo 現場零 Bug 驚豔全場，多家廠商搶著發 Offer，正式開啟工程師傳奇。',
            ],
            [
                'record_code' => 'normal',
                'title' => '【穩健轉職開發者】',
                'description' => '存活至第 12 週，且程式力 >= 60。順利完成專題並成功轉職，成為新創團隊中可靠的即戰力。',
            ],
            [
                'record_code' => 'meme',
                'title' => '【神級嘴砲專案經理】',
                'description' => '存活至第 12 週，但程式力 < 60。雖然程式寫得跌跌撞撞，但意外點滿了簡報與溝通技能，轉行當了 IT 專案經理（PM）。',
            ],
            [
                'record_code' => 'bad_liver',
                'title' => '【爆肝急診室常客】',
                'description' => '任意週數肝指數 <= 0。還沒結訓就先在電腦教室昏倒送醫，出院後決定轉行賣雞排養身。',
            ],
            [
                'record_code' => 'bad_san',
                'title' => '【分號幻覺患者】',
                'description' => '任意週數理智值 <= 0。看到分號與括號就開始狂笑，被班導強制勸退回家休息。',
            ],
            [
                'record_code' => 'bad_attendance',
                'title' => '【時數爆表退訓生】',
                'description' => '任意週數出勤紅線 <= 0。請假與遲到時數突破紅線，連期末發表會的門都沒摸到便遭退訓。',
            ],
        ];

        foreach ($endings as $endingData) {
            Ending::updateOrCreate(
                ['record_code' => $endingData['record_code']], // 避免重複寫入
                $endingData
            );
        }
    }
}