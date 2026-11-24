document.addEventListener('DOMContentLoaded', function () {
    const typeSelect = document.getElementById('filterEventType');
    const weekSelect = document.getElementById('filterTriggerWeek');
    const phaseSelect = document.getElementById('filterPhase');
    const resetBtn = document.getElementById('resetFilters');
    const rows = document.querySelectorAll('#eventTableBody .event-row');
    const noMatchRow = document.getElementById('noFilterMatchRow');

    function applyFilters() {
        const selectedType = typeSelect.value;
        const selectedWeek = weekSelect.value;
        const selectedPhase = phaseSelect.value;
        let visibleCount = 0;

        rows.forEach(row => {
            const rowType = row.dataset.eventType ?? '';
            const rowWeek = row.dataset.triggerWeek ?? '';
            const rowPhase = row.dataset.phase ?? '';

            const matchType = !selectedType || rowType === selectedType;
            const matchWeek = !selectedWeek || rowWeek === selectedWeek;
            const matchPhase = !selectedPhase || rowPhase === selectedPhase;

            if (matchType && matchWeek && matchPhase) {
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

    typeSelect.addEventListener('change', applyFilters);
    weekSelect.addEventListener('change', applyFilters);
    phaseSelect.addEventListener('change', applyFilters);

    resetBtn.addEventListener('click', function () {
        typeSelect.value = '';
        weekSelect.value = '';
        phaseSelect.value = '';
        applyFilters();
    });
});