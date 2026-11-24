<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Event;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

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

    // 顯示新增表單
    public function create()
    {
        // 撈出資料庫中「主線事件」已經設定過的週數陣列，例如：[1, 6, 12]
        $usedMainWeeks = Event::where('event_type', 'main')
            ->whereNotNull('trigger_week')
            ->pluck('trigger_week')
            ->toArray();

        return view('admin.events.create', compact('usedMainWeeks'));
    }

    // 儲存新事件與其選項
    public function store(Request $request)
    {
        // 1. 驗證主事件與選項資料
        $validated = $request->validate([
            'title' => 'required|string|max:255',
            'event_type' => 'required|in:main,random,rescue,recruitment',

            // 只有 main 時必填，且限定 1-12，並檢查資料庫 main 事件中是否重複
            'trigger_week' => [
                'nullable',
                'required_if:event_type,main',
                'integer',
                'min:1',
                'max:12',
                \Illuminate\Validation\Rule::unique('events', 'trigger_week')->where(function ($query) {
                    return $query->where('event_type', 'main');
                }),
            ],

            // 只有 random 時必填，且限定為指定的三個階段
            'phase' => 'nullable|required_if:event_type,random|in:early,midterm,late',
            'description' => 'required|string',
            
            'options' => 'required|array|min:1',
            'options.*.content' => 'required|string|max:255',
            'options.*.required_class' => 'nullable|in:graduate,beginner,survivor,veteran',
            'options.*.code_power_change' => 'required|integer|min:-15|max:15',
            'options.*.san_change' => 'required|integer|min:-15|max:15',
            'options.*.liver_change' => 'required|integer|min:-15|max:15',
            'options.*.attendance_delta' => 'required|integer|min:0|max:4',
            'options.*.result_text' => 'nullable|string',
        ], [
            'trigger_week.required_if' => '主線事件必須設定觸發週數。',
            'trigger_week.unique' => '該主線週數已經有設定過其他主線事件了！',
            'phase.required_if' => '隨機事件必須選擇所屬階段。',
        ]);

        // 2. 使用資料庫交易確保資料完整性
        DB::transaction(function () use ($validated) {
            // 建立主事件
            $event = Event::create([
                'title' => $validated['title'],
                'event_type' => $validated['event_type'],
                'trigger_week' => $validated['trigger_week'] ?? null,
                'phase' => $validated['phase'] ?? null,
                'description' => $validated['description'],
            ]);

            // 建立對應的選項
            foreach ($validated['options'] as $optData) {
                $event->options()->create([
                    'option_text' => $optData['option_text'],
                    'next_event_id' => $optData['next_event_id'] ?? null,
                    // 這裡可以寫入選項帶來的數值影響
                ]);
            }
        });

        return redirect()->route('admin.events.index')->with('success', '事件建立成功！');
    }

    // 顯示編輯表單
    public function edit(Event $event)
    {
        // 預先載入選項關聯
        $event->load('options');
        return view('admin.events.edit', compact('event'));
    }

    // 更新事件與選項
    public function update(Request $request, Event $event)
    {
        $validated = $request->validate([
            'title' => 'required|string|max:255',
            'event_type' => 'required|string',
            'trigger_week' => 'nullable|integer',
            'phase' => 'nullable|string',
            'description' => 'required|string',
            'options' => 'required|array|min:1',
            'options.*.option_text' => 'required|string',
            'options.*.next_event_id' => 'nullable|integer',
        ]);

        DB::transaction(function () use ($event, $validated) {
            // 更新主事件
            $event->update([
                'title' => $validated['title'],
                'event_type' => $validated['event_type'],
                'trigger_week' => $validated['trigger_week'] ?? null,
                'phase' => $validated['phase'] ?? null,
                'description' => $validated['description'],
            ]);

            // 處理選項的更新：最穩健的做法是「先刪除舊選項，再重建新選項」（或是用比對 ID 的方式）
            // 這裡採用先刪除舊的再重新寫入，對動態增減選項的表單最為直覺乾淨
            $event->options()->delete();

            foreach ($validated['options'] as $optData) {
                $event->options()->create([
                    'option_text' => $optData['option_text'],
                    'next_event_id' => $optData['next_event_id'] ?? null,
                ]);
            }
        });

        return redirect()->route('admin.events.index')->with('success', '事件更新成功！');
    }
}
