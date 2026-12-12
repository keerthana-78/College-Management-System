/* ============================================================
   FACULTY MARK ENTRY | script.js
============================================================ */

let classes      = {};
let activeClassId   = null;
let activeClassName = '';
let isEditMode      = false;
let pendingDeleteId = null;

const TABLE_TYPES = ['i1','i2','a1','a2'];
const TABLE_META  = {
    i1: { label:'Internal Exam 1', dbCol:'internal1'   },
    i2: { label:'Internal Exam 2', dbCol:'internal2'   },
    a1: { label:'Assignment 1',    dbCol:'assignment1'  },
    a2: { label:'Assignment 2',    dbCol:'assignment2'  }
};

document.addEventListener('DOMContentLoaded', () => {
    loadRegistry();
    initEventListeners();
    initSidebar();
    feather.replace();
});

/* ─── SIDEBAR ──────────────────────────────────────────────── */
function initSidebar() {
    const sidebar  = document.getElementById('sidebar');
    const menuBtn  = document.getElementById('menuBtn');
    const closeBtn = document.getElementById('closeSidebar');
    const overlay  = document.getElementById('sidebarBackdrop');
    if (!sidebar) return;

    const open  = () => { sidebar.classList.add('open'); document.body.classList.remove('sidebar-closed'); if (overlay && window.innerWidth<=900) overlay.classList.add('active'); };
    const close = () => { sidebar.classList.remove('open'); document.body.classList.add('sidebar-closed'); if (overlay) overlay.classList.remove('active'); };

    if (menuBtn)  menuBtn.addEventListener('click',  () => sidebar.classList.contains('open') ? close() : open());
    if (closeBtn) closeBtn.addEventListener('click', close);
    if (overlay)  overlay.addEventListener('click',  close);
    document.addEventListener('click', e => { if (menuBtn && !sidebar.contains(e.target) && !menuBtn.contains(e.target) && window.innerWidth<900) close(); });
    window.addEventListener('resize', () => { if (window.innerWidth>900) { document.body.classList.remove('sidebar-closed'); if(overlay) overlay.classList.remove('active'); } else document.body.classList.add('sidebar-closed'); });
    if (window.innerWidth<=900) document.body.classList.add('sidebar-closed');
}

/* ─── DROPDOWN EVENTS ──────────────────────────────────────── */
function initEventListeners() {
    const btn      = document.getElementById('classesBtn');
    const dropdown = document.getElementById('classesDropdown');
    if (btn && dropdown) {
        btn.addEventListener('click', e => { e.stopPropagation(); dropdown.classList.toggle('show'); });
        document.addEventListener('click', e => { if (!dropdown.contains(e.target)) dropdown.classList.remove('show'); });
    }
}

/* ─── STORAGE ───────────────────────────────────────────────── */
function loadRegistry() {
    const saved = localStorage.getItem('fme_registry_v5');
    if (saved) { try { classes = JSON.parse(saved); } catch(e){} }
    renderClassList();
    renderWelcomeCards();
}
function saveRegistry() {
    localStorage.setItem('fme_registry_v5', JSON.stringify(classes));
    renderClassList();
    renderWelcomeCards();
}

/* ─── CLASS LIST (dropdown) ─────────────────────────────────── */
function renderClassList() {
    const list = document.getElementById('classList');
    if (!list) return;
    list.innerHTML = '';
    Object.values(classes).forEach(cls => {
        const li = document.createElement('li');
        li.className = 'class-item' + (cls.id === activeClassId ? ' active' : '');
        li.onclick   = () => { switchClass(cls.id); document.getElementById('classesDropdown').classList.remove('show'); };
        li.innerHTML = `<span>${esc(cls.name)}</span>`;
        list.appendChild(li);
    });
}

/* ─── WELCOME SCREEN CARDS (with Delete) ────────────────────── */
function renderWelcomeCards() {
    const container = document.getElementById('welcomeClassCards');
    if (!container) return;
    container.innerHTML = '';
    const keys = Object.keys(classes);
    if (keys.length === 0) {
        container.innerHTML = '<p style="color:#9ca3af;font-size:14px;">No classes yet. Click "Create New Class" to begin.</p>';
        return;
    }
    keys.forEach(key => {
        const cls  = classes[key];
        const card = document.createElement('div');
        card.style.cssText = 'background:#f9fafb;border-radius:14px;padding:16px 20px;min-width:200px;text-align:left;box-shadow:4px 4px 10px rgba(163,177,198,.5),-4px -4px 10px #fff;position:relative;';
        card.innerHTML = `
            <div style="font-weight:700;font-size:15px;color:#374151;margin-bottom:4px;">${esc(cls.name)}</div>
            <div style="font-size:12px;color:#9ca3af;">${esc(cls.subject||'')}</div>
            <div style="display:flex;gap:8px;margin-top:12px;">
                <button onclick="switchClass('${cls.id}')"
                    style="flex:1;background:#374151;color:#fff;border:none;border-radius:8px;padding:7px;font-size:13px;font-weight:600;cursor:pointer;">
                    Open
                </button>
                <button onclick="promptDelete('${cls.id}')"
                    style="background:#fee2e2;color:#ef4444;border:none;border-radius:8px;padding:7px 10px;font-size:13px;cursor:pointer;font-weight:600;">
                    🗑️
                </button>
            </div>`;
        container.appendChild(card);
    });
}

/* ─── CREATE CLASS MODAL ────────────────────────────────────── */
function openCreateModal() {
    document.getElementById('createClassModal').classList.add('open');
    document.getElementById('newClassName').value    = '';
    document.getElementById('newClassId').value      = '';
    document.getElementById('newSubjectName').value  = '';
    feather.replace();
}
function closeCreateModal() {
    document.getElementById('createClassModal').classList.remove('open');
}
function submitCreateClass() {
    const rawName = document.getElementById('newClassName').value.trim();
    const classId = document.getElementById('newClassId').value;
    const subject = document.getElementById('newSubjectName').value.trim();
    if (!rawName || !classId || !subject) { alert('Please fill in all fields.'); return; }
    const name = rawName.replace(/[^a-zA-Z0-9_]/g,'');
    if (!name) { alert('Class name must contain letters or numbers.'); return; }

    fetch('faculty_mark_entry.php', {
        method: 'POST',
        headers: {'Content-Type':'application/x-www-form-urlencoded'},
        body: 'class_name=' + encodeURIComponent(name) +
              '&class_id='  + encodeURIComponent(classId) +
              '&subject_name=' + encodeURIComponent(subject)
    })
    .then(r => r.json())
    .then(data => {
        if (data.status === 'success') {
            showToast('Class Created ✅');
            closeCreateModal();
            const id = 'cls_' + Date.now();
            classes[id] = {
                id, name, subject,
                tables: {
                    i1:{title:'Internal Exam 1',columns:['Mark 1']},
                    i2:{title:'Internal Exam 2',columns:['Mark 1']},
                    a1:{title:'Assignment 1',   columns:['Mark 1']},
                    a2:{title:'Assignment 2',   columns:['Mark 1']}
                }
            };
            saveRegistry();
            switchClass(id);
        } else {
            showToast('DB Error ❌');
        }
    })
    .catch(() => showToast('Server error ❌'));
}

/* ─── DELETE CLASS ──────────────────────────────────────────── */
function promptDelete(id) {
    pendingDeleteId = id;
    document.getElementById('delClassName').innerText = classes[id]?.name || '';
    document.getElementById('deleteModal').classList.add('open');
}
function closeDeleteModal() {
    pendingDeleteId = null;
    document.getElementById('deleteModal').classList.remove('open');
}
function confirmDelete() {
    if (!pendingDeleteId) return;
    const className = classes[pendingDeleteId].name;

    fetch('faculty_mark_entry.php', {
        method: 'POST',
        headers: {'Content-Type':'application/x-www-form-urlencoded'},
        body: 'delete_class=' + encodeURIComponent(className)
    })
    .then(r => r.text())
    .then(() => showToast('Class deleted 🗑️'));

    delete classes[pendingDeleteId];
    if (activeClassId === pendingDeleteId) {
        activeClassId = null;
        document.getElementById('welcomeView').style.display  = 'flex';
        document.getElementById('classEditor').style.display  = 'none';
        document.getElementById('editModeBtn').style.display  = 'none';
        isEditMode = false;
    }
    closeDeleteModal();
    saveRegistry();
}

/* ─── EDIT MODE ──────────────────────────────────────────────── */
function toggleEditMode() {
    isEditMode = !isEditMode;
    const btn = document.getElementById('editModeBtn');
    if (btn) {
        btn.classList.toggle('active', isEditMode);
        btn.querySelector('span').innerText = isEditMode ? 'Disable Editing' : 'Enable Editing';
    }
    document.body.classList.toggle('edit-mode-on', isEditMode);

    // Show/hide "Column" buttons
    document.querySelectorAll('.section-controls.edit-only').forEach(el => {
        el.style.display = isEditMode ? 'flex' : 'none';
    });

    // Enable/disable inputs
    document.querySelectorAll("input[type='number']").forEach(inp => inp.disabled = !isEditMode);

    showToast(isEditMode ? 'Edit Mode Enabled ✏️' : 'Edit Mode Disabled');
    feather.replace();
}

/* ─── SWITCH CLASS ───────────────────────────────────────────── */
function switchClass(id) {
    activeClassId   = id;
    activeClassName = classes[id].name;

    document.getElementById('welcomeView').style.display  = 'none';
    document.getElementById('classEditor').style.display  = 'block';
    document.getElementById('currentClassNameDisplay').innerText = activeClassName;
    document.getElementById('editModeBtn').style.display  = '';

    // Reset edit mode when switching
    isEditMode = false;
    const btn = document.getElementById('editModeBtn');
    if (btn) { btn.classList.remove('active'); btn.querySelector('span').innerText = 'Enable Editing'; }
    document.body.classList.remove('edit-mode-on');
    document.querySelectorAll('.section-controls.edit-only').forEach(el => el.style.display = 'none');

    loadClassFromDB(activeClassName);
    renderClassList();
    feather.replace();
}

/* ─── LOAD FROM DB ───────────────────────────────────────────── */
function loadClassFromDB(className) {
    fetch('faculty_mark_entry.php?load_class=' + encodeURIComponent(className))
    .then(r => r.json())
    .then(data => {
        const students = data.students || [];
        if (!students.length) {
            TABLE_TYPES.forEach(t => {
                const b = document.getElementById(t+'Body');
                if (b) b.innerHTML = '<tr><td colspan="10" style="text-align:center;color:#9ca3af;padding:20px;">No students found.</td></tr>';
            });
            return;
        }
        TABLE_TYPES.forEach(t => {
            buildHeader(t);
            fillTable(t, students);
        });
    })
    .catch(err => console.error(err));
}

function buildHeader(type) {
    const hdr  = document.getElementById(type + 'Header');
    if (!hdr) return;
    const cols = classes[activeClassId]?.tables[type]?.columns || ['Mark 1'];
    let html   = '<th>Reg No</th><th>Name</th>';
    cols.forEach((col, i) => {
        html += `<th contenteditable="${isEditMode}" onblur="renameColumn('${type}',${i},this.innerText)">${esc(col)}</th>`;
    });
    html += '<th>Total</th>';
    hdr.innerHTML = html;
}

function fillTable(type, students) {
    const tbody  = document.getElementById(type + 'Body');
    if (!tbody) return;
    tbody.innerHTML = '';
    const dbCol  = TABLE_META[type].dbCol;
    const cols   = classes[activeClassId]?.tables[type]?.columns || ['Mark 1'];

    students.forEach(stu => {
        const tr = document.createElement('tr');
        tr.innerHTML = `<td>${esc(stu.reg_no)}</td><td>${esc(stu.student_name)}</td>`;

        let total = 0;
        cols.forEach((col, idx) => {
            /* Use dbCol for idx=0, dbCol+'_'+idx for extra columns.
               Since DB only stores one value per section (internal1, assignment1 etc.)
               extra columns are UI-only and saved to that same column as total. */
            const val = idx === 0 ? (stu[dbCol] ?? 0) : 0;
            total += Number(val);
            const td  = document.createElement('td');
            const inp = document.createElement('input');
            inp.type     = 'number';
            inp.value    = val;
            inp.disabled = !isEditMode;
            inp.dataset.col  = dbCol;
            inp.dataset.type = type;
            inp.oninput = e => updateMark(stu.reg_no, dbCol, e.target, tr);
            td.appendChild(inp);
            tr.appendChild(td);
        });

        const tdT    = document.createElement('td');
        tdT.className = 'total-cell';
        tdT.innerText = total;
        tr.appendChild(tdT);
        tbody.appendChild(tr);
    });
}

/* ─── ADD COLUMN ─────────────────────────────────────────────── */
function addColumn(type) {
    if (!activeClassId) return;
    const colName = prompt('Enter column name (e.g. Part B):');
    if (!colName?.trim()) return;

    const tbl = classes[activeClassId].tables[type];
    if (!tbl.columns) tbl.columns = ['Mark 1'];
    tbl.columns.push(colName.trim());
    saveRegistry();
    loadClassFromDB(activeClassName);
}

function renameColumn(type, idx, newName) {
    if (!activeClassId) return;
    classes[activeClassId].tables[type].columns[idx] = newName.trim();
    saveRegistry();
}

/* ─── UPDATE MARK ────────────────────────────────────────────── */
function updateMark(regNo, dbCol, inputEl, row) {
    let total = 0;
    row.querySelectorAll('input[type="number"]').forEach(inp => total += Number(inp.value||0));
    const totalCell = row.querySelector('.total-cell');
    if (totalCell) totalCell.innerText = total;

    // Save TOTAL to the DB column (sum of all sub-columns in this section)
    fetch('faculty_mark_entry.php', {
        method: 'POST',
        headers: {'Content-Type':'application/x-www-form-urlencoded'},
        body: 'update_mark=1' +
              '&class_name=' + encodeURIComponent(activeClassName) +
              '&reg_no='     + encodeURIComponent(regNo) +
              '&column='     + encodeURIComponent(dbCol) +
              '&value='      + encodeURIComponent(total)
    })
    .then(r => r.text())
    .then(d => { if(d==='updated') showToast('Saved ✅'); })
    .catch(err => console.error(err));
}

/* ─── HELPERS ────────────────────────────────────────────────── */
function esc(s) {
    return String(s ?? '').replace(/[&<>"]/g, c=>({'&':'&amp;','<':'&lt;','>':'&gt;','"':'&quot;'}[c]));
}
function showToast(msg) {
    const t = document.getElementById('toast');
    if (!t) return;
    t.innerText = msg;
    t.classList.add('show');
    setTimeout(() => t.classList.remove('show'), 3000);
}
function exportCSV() {
    if (!activeClassId) return;
    let csv = 'Class: ' + classes[activeClassId].name + '\n\n';
    TABLE_TYPES.forEach(t => {
        csv += TABLE_META[t].label + '\nReg No,Name,' + (classes[activeClassId].tables[t].columns||['Mark 1']).join(',') + ',Total\n(data from DB)\n\n';
    });
    const a = document.createElement('a');
    a.href = URL.createObjectURL(new Blob([csv]));
    a.download = classes[activeClassId].name + '.csv';
    a.click();
}
function addNewClass() { openCreateModal(); }
