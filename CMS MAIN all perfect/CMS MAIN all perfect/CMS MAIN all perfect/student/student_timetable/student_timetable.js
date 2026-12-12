document.addEventListener('DOMContentLoaded', () => {

    const btnClass = document.getElementById('btn-class');
    const btnExam = document.getElementById('btn-exam');

    const sectionClass = document.getElementById('section-class');
    const sectionExam = document.getElementById('section-exam');

    const tbodyClass = document.getElementById('tbody-class');
    const tbodyExam = document.getElementById('tbody-exam');

    const loadingClass = document.getElementById('loading-class');
    const errorClass = document.getElementById('error-class');
    const emptyClass = document.getElementById('empty-class');

    const loadingExam = document.getElementById('loading-exam');
    const errorExam = document.getElementById('error-exam');
    const emptyExam = document.getElementById('empty-exam');

    const tableClass = document.getElementById('table-class');
    const tableExam = document.getElementById('table-exam');


    // ==========================
    // SWITCH BETWEEN TABS
    // ==========================
    function toggleSection(view) {

        if (view === 'class') {

            btnClass.classList.add('active');
            btnExam.classList.remove('active');

            sectionClass.classList.remove('hidden');
            sectionExam.classList.add('hidden');

        } else {

            btnExam.classList.add('active');
            btnClass.classList.remove('active');

            sectionExam.classList.remove('hidden');
            sectionClass.classList.add('hidden');

        }

    }

    btnClass.addEventListener('click', () => toggleSection('class'));
    btnExam.addEventListener('click', () => toggleSection('exam'));


    // =============================
    // LOAD CLASS TIMETABLE
    // =============================
    async function loadClassTimetable() {

        try {

            const response = await fetch("get_class_timetable.php");
            const data = await response.json();

            loadingClass.classList.add("hidden");

            if (!data || data.length === 0) {

                emptyClass.classList.remove("hidden");
                tableClass.parentElement.classList.add("hidden");
                return;

            }

            const timetable = {};

            // Group by day + period
            data.forEach(row => {

                if (!timetable[row.day]) {
                    timetable[row.day] = {};
                }

                timetable[row.day][row.period] = row.subject_name;

            });


            const days = ["Monday","Tuesday","Wednesday","Thursday","Friday"];

            days.forEach(day => {

                const tr = document.createElement("tr");

                let rowHTML = `<td><strong>${day}</strong></td>`;

                for (let p = 1; p <= 8; p++) {

                    let subject = "-";

                    if (timetable[day] && timetable[day][p]) {
                        subject = timetable[day][p];
                    }

                    rowHTML += `<td>${subject}</td>`;
                }

                tr.innerHTML = rowHTML;

                tbodyClass.appendChild(tr);

            });

        } catch (error) {

            loadingClass.classList.add("hidden");

            errorClass.textContent = "Failed to load class timetable.";
            errorClass.classList.remove("hidden");

        }

    }



    // =============================
    // LOAD EXAM TIMETABLE
    // =============================
    async function loadExamTimetable() {

        try {

            const response = await fetch("get_exam_timetable.php");
            const data = await response.json();

            loadingExam.classList.add("hidden");

            if (!data || data.length === 0) {

                emptyExam.classList.remove("hidden");
                tableExam.parentElement.classList.add("hidden");
                return;

            }

            data.forEach(row => {
                const tr = document.createElement("tr");

                tr.innerHTML = `
                    <td><strong>${row.exam_name}</strong></td>
                    <td style="color: #4c1d95; font-weight: 600;">${row.subject}</td>
                    <td><strong>${row.exam_date}</strong></td>
                    <td><span style="background: #f1f5f9; padding: 4px 8px; border-radius: 4px; font-weight: 500;">${row.exam_time}</span></td>
                    <td><strong style="color: #059669;">${row.hall || '-'}</strong></td>
                `;

                tbodyExam.appendChild(tr);
            });

        } catch (error) {

            loadingExam.classList.add("hidden");

            errorExam.textContent = "Failed to load exam timetable.";
            errorExam.classList.remove("hidden");

        }

    }


    // =============================
    // INITIAL LOAD
    // =============================
    loadClassTimetable();
    loadExamTimetable();

});