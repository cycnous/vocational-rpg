<div class="container">
    <!-- 篩選控制列 -->
    <div class="filter-bar" style="margin-bottom: 12px; display: flex; gap: 12px; align-items: center;">
        <label>
            觸發週數：
            <select id="filterTriggerWeek">
                <option value="">全部</option>
                @if (!empty($events))
                    @foreach ($events->pluck('trigger_week')->filter()->unique()->sort() as $week)
                        <option value="{{ $week }}">{{ $week }}</option>
                    @endforeach
                @endif
            </select>
        </label>

        <label>
            所屬階段：
            <select id="filterPhase">
                <option value="">全部</option>
                @if (!empty($events))
                    @foreach ($events->pluck('phase')->filter()->unique()->sort() as $phase)
                        <option value="{{ $phase }}">{{ $phase }}</option>
                    @endforeach
                @endif
            </select>
        </label>

        <button type="button" id="resetFilters">重設</button>
    </div>

    <table>
        <thead>
            <tr>
                <th>事件標題</th>
                <th>內容描述</th>
                <th>事件類型</th>
                <th>強制觸發週數(主線專用)</th>
                <th>所屬階段(隨機專用)</th>
            </tr>
        </thead>
        <tbody id="eventTableBody">
            @if (!empty($events) && count($events) > 0)
                @foreach($events as $data)
                <tr class="event-row"
                    data-trigger-week="{{ $data->trigger_week }}"
                    data-phase="{{ $data->phase }}">
                    <td>{{ $data->title }}</td>
                    <td>{{ $data->description }}</td>
                    <td>{{ $data->event_type }}</td>
                    <td>{{ $data->trigger_week }}</td>
                    <td>{{ $data->phase }}</td>
                </tr>
                @endforeach
                <!-- 前端篩選無符合資料時顯示 -->
                <tr id="noFilterMatchRow" style="display: none;">
                    <td colspan="5" style="text-align: center;">
                        <i class="fa fa-search"></i>
                        <p>找不到符合的資料</p>
                    </td>
                </tr>
            @else
                <tr>
                    <td colspan="5" style="text-align: center;">
                        <i class="fa fa-search"></i>
                        <p>找不到符合的資料</p>
                    </td>
                </tr>
            @endif
        </tbody>
    </table>
</div>

<script>
document.addEventListener('DOMContentLoaded', function () {
    const weekSelect = document.getElementById('filterTriggerWeek');
    const phaseSelect = document.getElementById('filterPhase');
    const resetBtn = document.getElementById('resetFilters');
    const rows = document.querySelectorAll('#eventTableBody .event-row');
    const noMatchRow = document.getElementById('noFilterMatchRow');

    function applyFilters() {
        const selectedWeek = weekSelect.value;
        const selectedPhase = phaseSelect.value;
        let visibleCount = 0;

        rows.forEach(row => {
            const rowWeek = row.dataset.triggerWeek ?? '';
            const rowPhase = row.dataset.phase ?? '';

            const matchWeek = !selectedWeek || rowWeek === selectedWeek;
            const matchPhase = !selectedPhase || rowPhase === selectedPhase;

            if (matchWeek && matchPhase) {
                row.style.display = '';
                visibleCount++;
            } else {
                row.style.display = 'none';
            }
        });

        if (noMatchRow) {
            noMatchRow.style.display = visibleCount === 0 ? '' : 'none';
        }
    }

    weekSelect.addEventListener('change', applyFilters);
    phaseSelect.addEventListener('change', applyFilters);

    resetBtn.addEventListener('click', function () {
        weekSelect.value = '';
        phaseSelect.value = '';
        applyFilters();
    });
});
</script>