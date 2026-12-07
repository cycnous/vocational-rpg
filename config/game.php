<?php

return [
    'backgrounds' => [
        'graduate' => [
            'name' => '【優化畢業生】',
            'desc' => '前傳產/科技裁員族：領完資遣費來進修的社會歷練者。（解鎖社會化生存專屬選項）',
            'avatar' => 'graduate.png',
            'code_power' => 35,
            'san_value' => 100,
            'liver_health' => 90,
        ],
        'beginner' => [
            'name' => '【轉職初心勇者】',
            'desc' => '迷茫文商畢業生：抱著一腔熱血闖進程式森林的新鮮人。（解鎖菜鳥直覺專屬選項）',
            'avatar' => 'beginner.png',
            'code_power' => 40,
            'san_value' => 70,
            'liver_health' => 100,
        ],
        'survivor' => [
            'name' => '【輪班星人倖存者】',
            'desc' => '血汗產業逃兵：經歷過大夜班與奧客洗禮的強者。（解鎖血汗耐受專屬選項）',
            'avatar' => 'survivor.png',
            'code_power' => 45,
            'san_value' => 85,
            'liver_health' => 85,
        ],
        'veteran' => [
            'name' => '【滿級重練大佬】',
            'desc' => '斜槓/老手重修：原本就會寫點 Code 來洗學歷兼交朋友的老江湖。（解鎖老手降維打擊專屬選項）',
            'avatar' => 'veteran.png',
            'code_power' => 65,
            'san_value' => 90,
            'liver_health' => 80,
        ],
    ],

    // 結局認證章設定（對應 endings.certificate: passed / recruited / terminated）
    'ending_certificates' => [
        'terminated' => [
            'theme' => 'certificate-terminated',
            'title' => '冒險中止紀錄',
            'desc' => '冒險旅程・提前終止',
            'status' => '◆ ADVENTURE TERMINATED',
            'file' => 'terminated.png',
            'alt' => '冒險中止認證章',
        ],
        'recruited' => [
            'theme' => 'certificate-recruited',
            'title' => '提前就業認證',
            'desc' => '隱藏成就・成功錄取',
            'status' => '◆ RECRUITED ADVENTURER',
            'file' => 'recruited.png',
            'alt' => '提前就業認證章',
        ],
        'passed' => [
            'theme' => 'certificate-passed',
            'title' => '冒險結訓認證',
            'desc' => '十二週冒險・正式完成',
            'status' => '◆ CERTIFIED ADVENTURER',
            'file' => 'passed.png',
            'alt' => '冒險結訓認證章',
        ],
    ],
];
