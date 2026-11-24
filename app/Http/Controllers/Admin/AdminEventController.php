<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Event;
use Illuminate\Http\Request;

class AdminEventController extends Controller
{
    public function index(Request $request)
    {
        // 1. 建立基礎查詢（預先載入 options 關聯）
        $query = Event::with('options');

        // 2. 接收並動態套用篩選條件
        if ($request->filled('event_type')) {
            $query->where('event_type', $request->event_type);
        }

        if ($request->filled('trigger_week')) {
            $query->where('trigger_week', $request->trigger_week);
        }

        if ($request->filled('phase')) {
            $query->where('phase', $request->phase);
        }

        // 3. 執行分頁，並加上 withQueryString() 讓分頁按鈕記住篩選參數
        $events = $query->latest()->paginate(10)->withQueryString();

        // 4. 為了讓下拉選單永遠保有全部選項（不受當前篩選影響），另外抓取不重複清單
        $allWeeks = Event::pluck('trigger_week')->filter()->unique()->sort();
        $allPhases = Event::pluck('phase')->filter()->unique()->sort();

        return view('admin.events.index', compact('events', 'allWeeks', 'allPhases'));
    }
}
