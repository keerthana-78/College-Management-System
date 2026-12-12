/* ===== Student Attendance JS — reads DB columns: regno, date, hour, status, attended, total, attendance_percent ===== */

const months = [
    "January","February","March","April","May","June",
    "July","August","September","October","November","December"
];
let currentYear  = new Date().getFullYear();
let currentMonth = new Date().getMonth();

function getDaysInMonth(yr, mo) { return new Date(yr, mo+1, 0).getDate(); }

function initHierarchy() {
    const ySel = document.getElementById('year-select');
    const mSel = document.getElementById('month-select');

    if (ySel) ySel.innerHTML = `<option value="${currentYear}">${currentYear}</option>`;

    if (mSel) {
        mSel.innerHTML = '';
        months.forEach((m, i) => {
            const o = document.createElement('option');
            o.value = i; o.textContent = m;
            if (i === currentMonth) o.selected = true;
            mSel.appendChild(o);
        });
        currentMonth = parseInt(mSel.value);
        mSel.addEventListener('change', e => { currentMonth = parseInt(e.target.value); renderGrid(); });
    }
    renderGrid();
}

function updateStats() {
    if (!attendance) return;
    let present = 0, absent = 0;
    attendance.forEach(r => {
        const d = new Date(r.date || r.attendance_date || '');
        if (d.getFullYear()===currentYear && d.getMonth()===currentMonth) {
            if ((r.status||'').toLowerCase()==='present') present++;
            else absent++;
        }
    });
    const total = present + absent;
    const avg   = total > 0 ? ((present/total)*100).toFixed(1) : 0;
    document.getElementById('present-stat').textContent = present;
    document.getElementById('absent-stat').textContent  = absent;
    document.getElementById('avg-stat').textContent     = avg + '%';
}

function renderGrid() {
    if (!attendance) return;
    const head = document.getElementById('grid-head');
    const body = document.getElementById('grid-body');
    const days = getDaysInMonth(currentYear, currentMonth);

    // Header row: hours 1-8 as columns, days as rows would be huge;
    // Instead keep original layout: rows = hours, columns = days
    let headHtml = '<tr><th class="sticky-col">Hour</th>';
    for (let d=1; d<=days; d++) headHtml += `<th>${d}</th>`;
    headHtml += '</tr>';
    head.innerHTML = headHtml;
    body.innerHTML = '';

    for (let h=1; h<=8; h++) {
        const tr = document.createElement('tr');
        let rowHtml = `<td class="sticky-col">Hour ${h}</td>`;
        for (let d=1; d<=days; d++) {
            // Find matching record: use 'date' and 'hour' columns from DB
            const rec = attendance.find(a => {
                const aDate = new Date(a.date || a.attendance_date || '');
                return (parseInt(a.hour)===h &&
                        aDate.getDate()===d &&
                        aDate.getMonth()===currentMonth &&
                        aDate.getFullYear()===currentYear);
            });
            const cls = rec ? ((rec.status||'').toLowerCase()==='present' ? 'present' : 'absent') : '';
            rowHtml += `<td><div class="status-dot ${cls}" title="${rec?rec.status:''}"></div></td>`;
        }
        tr.innerHTML = rowHtml;
        body.appendChild(tr);
    }
    updateStats();
    const container = document.querySelector('.grid-container');
    if (container) container.scrollLeft = 0;
}
