        // Init Feather Icons
        feather.replace();

        // ---------------- Sidebar Logic ----------------
        const menuBtn = document.getElementById('menuBtn');
        const sidebar = document.getElementById('sidebar');

        function openSidebar() {
            if (!sidebar) return;
            sidebar.classList.add('open');
            document.body.classList.remove('sidebar-closed');
        }

        function closeSidebar() {
            if (!sidebar) return;
            sidebar.classList.remove('open');
            document.body.classList.add('sidebar-closed');
        }

        if (menuBtn) {
            menuBtn.addEventListener('click', function () {
                if (sidebar.classList.contains('open')) {
                    closeSidebar();
                } else {
                    openSidebar();
                }
            });
        }

        if (sidebar && menuBtn) {
            document.addEventListener('click', function (event) {
                const isInsideSidebar = sidebar.contains(event.target);
                const isMenuBtn = menuBtn.contains(event.target);

                if (!isInsideSidebar && !isMenuBtn && window.innerWidth < 900) {
                    closeSidebar();
                }
            });
        }

        // Initialize display based on screen width
        if (window.innerWidth <= 900) {
            closeSidebar();
        } else {
            openSidebar();
        }

        // ---------------- Custom Dropdown & Long Press Logic ----------------
        const nativeSelect = document.getElementById('classSelect');
        const customSelectWrapper = document.getElementById('customSelectWrapper');
        const customSelectDisplay = document.getElementById('customSelectDisplay');
        const customOptionsContainer = document.getElementById('customOptionsContainer');
        const displaySpan = customSelectDisplay.querySelector('span');

        let classToDeleteValue = null;
        let classToDeleteText = null;

        // Render custom options from native select
        function renderCustomOptions() {
            customOptionsContainer.innerHTML = '';
            Array.from(nativeSelect.options).forEach(option => {
                const optDiv = document.createElement('div');
                optDiv.className = 'custom-option';
                if (option.selected) optDiv.classList.add('selected');
                optDiv.textContent = option.text;
                optDiv.dataset.value = option.value;

                // Long press logic
                let pressTimer;
                const longPressMs = 800; // 800ms for long press

                const startPress = (e) => {
                    // Only start timer for primary click/touch
                    if (e.type === 'mousedown' && e.button !== 0) return;
                    e.preventDefault(); // Prevent text selection

                    optDiv.classList.add('pressing');
                    pressTimer = setTimeout(() => {
                        // Long press completed
                        classToDeleteValue = option.value;
                        classToDeleteText = option.text;
                        document.getElementById('classToDeleteName').textContent = classToDeleteText;
                        openModal('deleteClassModal');
                        optDiv.classList.remove('pressing');
                        customOptionsContainer.classList.remove('open');
                        customSelectDisplay.classList.remove('open');
                    }, longPressMs);
                };

                const cancelPress = () => {
                    clearTimeout(pressTimer);
                    optDiv.classList.remove('pressing');
                };

                // standard click selection (if press was short)
                const resolveClick = (e) => {
                    if (e.cancelable) e.preventDefault();
                    if (pressTimer) {
                        clearTimeout(pressTimer);
                        optDiv.classList.remove('pressing');

                        // If it wasn't a long press, just select the option
                        nativeSelect.value = option.value;
                        displaySpan.textContent = option.text;

                        // Fake a change event for existing logic
                        const event = new Event('change');
                        nativeSelect.dispatchEvent(event);

                        // Close dropdown and re-render to update selected state
                        customOptionsContainer.classList.remove('open');
                        customSelectDisplay.classList.remove('open');
                        renderCustomOptions();
                    }
                };

                optDiv.addEventListener('mousedown', startPress);
                optDiv.addEventListener('touchstart', startPress);

                optDiv.addEventListener('mouseup', resolveClick);
                optDiv.addEventListener('touchend', resolveClick);

                optDiv.addEventListener('mouseleave', cancelPress);
                optDiv.addEventListener('touchcancel', cancelPress);

                customOptionsContainer.appendChild(optDiv);
            });
        }

        // Initial render
        renderCustomOptions();

        // Toggle custom dropdown
        customSelectDisplay.addEventListener('click', () => {
            customOptionsContainer.classList.toggle('open');
            customSelectDisplay.classList.toggle('open');
        });

        // Close dropdown when clicking outside
        document.addEventListener('click', (e) => {
            if (!customSelectWrapper.contains(e.target)) {
                customOptionsContainer.classList.remove('open');
                customSelectDisplay.classList.remove('open');
            }
        });

        // ---------------- Modal Logic ----------------
        function openModal(modalId) {
            document.getElementById(modalId).classList.add('active');
        }

        function closeModal(modalId) {
            document.getElementById(modalId).classList.remove('active');

            // clear inputs if closing add class modal
            if (modalId === 'addClassModal') {
                document.getElementById('newDeptInput').value = '';
                document.getElementById('newClassInput').value = '';
            }
        }

        // Setup dropdown toggles
        const editFilterBtn = document.getElementById('editFilterBtn');
        const editFilterOptions = document.getElementById('editFilterOptions');
        const editFilterWrapper = document.getElementById('editFilterWrapper');

        const editTableBtn = document.getElementById('editTableBtn');
        const editTableOptions = document.getElementById('editTableOptions');
        const editTableWrapper = document.getElementById('editTableWrapper');

        editFilterBtn.addEventListener('click', () => {
            editFilterOptions.classList.toggle('open');
            editTableOptions.classList.remove('open');
        });

        editTableBtn.addEventListener('click', () => {
            editTableOptions.classList.toggle('open');
            editFilterOptions.classList.remove('open');
        });

        document.addEventListener('click', (e) => {
            if (!editFilterWrapper.contains(e.target)) {
                editFilterOptions.classList.remove('open');
            }
            if (!editTableWrapper.contains(e.target)) {
                editTableOptions.classList.remove('open');
            }
        });

        document.getElementById('menuAddClass').addEventListener('click', () => {
            editFilterOptions.classList.remove('open');
            openModal('addClassModal');
        });

        document.getElementById('menuRemoveClass').addEventListener('click', () => {
            editFilterOptions.classList.remove('open');
            classToDeleteValue = nativeSelect.value;
            classToDeleteText = nativeSelect.options[nativeSelect.selectedIndex].text;
            document.getElementById('classToDeleteName').textContent = classToDeleteText;
            openModal('deleteClassModal');
        });

        document.getElementById('saveClassBtn').addEventListener('click', () => {
            const dept = document.getElementById('newDeptInput').value.trim();
            const classText = document.getElementById('newClassInput').value.trim();

            if (dept && classText) {
                const combinedText = `Class ${nativeSelect.options.length + 1}: ${dept} - ${classText}`;
                const valStr = `class${Date.now()}`;

                const newOption = new Option(combinedText, valStr);
                nativeSelect.add(newOption);

                // Immediately select new option
                nativeSelect.value = valStr;
                displaySpan.textContent = combinedText;

                renderCustomOptions();
                closeModal('addClassModal');

                // trigger fake update
                const event = new Event('change');
                nativeSelect.dispatchEvent(event);
            } else {
                alert('Please enter both Department and Class Details');
            }
        });

        document.getElementById('confirmDeleteClassBtn').addEventListener('click', () => {
            if (classToDeleteValue) {
                // Find and remove the option
                for (let i = 0; i < nativeSelect.options.length; i++) {
                    if (nativeSelect.options[i].value === classToDeleteValue) {
                        nativeSelect.remove(i);
                        break;
                    }
                }

                // Update display if deleted option was selected
                if (nativeSelect.options.length > 0) {
                    nativeSelect.selectedIndex = 0;
                    displaySpan.textContent = nativeSelect.options[0].text;
                } else {
                    displaySpan.textContent = "No classes available";
                }

                renderCustomOptions();
                closeModal('deleteClassModal');
                classToDeleteValue = null;

                // trigger fake update
                const event = new Event('change');
                nativeSelect.dispatchEvent(event);
            }
        });

        // ---------------- Dynamic Table Columns Logic ----------------
        const studentsTable = document.getElementById('studentsTable');
        const studentTableBody = document.getElementById('studentTableBody');

        let isEditing = false;
        const toggleEditText = document.getElementById('toggleEditText');

        // Initially disable editing in HTML elements
        const initialCells = studentsTable.querySelectorAll('th[contenteditable], td[contenteditable]');
        initialCells.forEach(cell => {
            cell.contentEditable = 'false';
        });

        function updateDeleteButtons() {
            // Remove existing delete buttons
            document.querySelectorAll('.delete-row-btn, .delete-col-btn').forEach(btn => btn.remove());

            if (isEditing) {
                // Add column delete buttons
                const theadRow = studentsTable.querySelector('thead tr');
                Array.from(theadRow.cells).forEach((th, index) => {
                    if (index >= 2) {
                        const btn = document.createElement('button');
                        btn.className = 'delete-col-btn';
                        btn.contentEditable = 'false';
                        btn.title = 'Delete Column';
                        btn.innerHTML = '<i data-feather="trash-2" style="width:14px; height:14px;"></i>';
                        btn.onclick = (e) => {
                            e.stopPropagation();
                            if (confirm('Are you sure you want to delete this column?')) {
                                theadRow.deleteCell(index);
                                const tbodyRows = studentsTable.querySelectorAll('tbody tr');
                                tbodyRows.forEach(row => {
                                    if (row.cells[index]) row.deleteCell(index);
                                });
                                updateDeleteButtons(); // Refresh indices
                            }
                        };
                        th.appendChild(btn);
                    }
                });

                // Add row delete buttons
                const tbodyRows = studentsTable.querySelectorAll('tbody tr');
                tbodyRows.forEach((row) => {
                    const firstCell = row.cells[0];
                    const nameContainer = firstCell.querySelector('.student-name-row');
                    if (nameContainer) {
                        const btn = document.createElement('button');
                        btn.className = 'delete-row-btn';
                        btn.contentEditable = 'false';
                        btn.title = 'Delete Row';
                        btn.innerHTML = '<i data-feather="trash-2" style="width:14px; height:14px;"></i>';
                        btn.onclick = (e) => {
                            e.stopPropagation();
                            if (confirm('Are you sure you want to delete this row?')) {
                                row.remove();
                            }
                        };
                        nameContainer.appendChild(btn);
                    }
                });

                if (typeof feather !== 'undefined') feather.replace();
            }
        }

        document.getElementById('menuToggleEdit').addEventListener('click', () => {
            isEditing = !isEditing;
            toggleEditText.textContent = isEditing ? 'Disable Editing' : 'Enable Editing';

            const tableContainer = document.querySelector('.table-container');
            if (isEditing) {
                tableContainer.classList.add('is-editing');
            } else {
                tableContainer.classList.remove('is-editing');
            }

            const cells = studentsTable.querySelectorAll('th, td');
            cells.forEach(cell => {
                if (cell.cellIndex >= 2) {
                    cell.contentEditable = isEditing ? 'true' : 'false';
                }
            });

            updateDeleteButtons();
            editTableOptions.classList.remove('open');
        });

        document.getElementById('menuAddRow').addEventListener('click', () => {
            editTableOptions.classList.remove('open');
            const newRow = document.createElement('tr');
            const cols = studentsTable.querySelector('thead tr').children.length;

            let rowHTML = `
                <td>
                    <div class="student-name-row">
                        <div class="avatar-small">New</div>
                        <span class="name-text">New Student</span>
                    </div>
                </td>
                <td class="reg-number">000000000000</td>
            `;
            for (let i = 2; i < cols; i++) {
                rowHTML += `<td style="text-align:center;" contenteditable="${isEditing ? 'true' : 'false'}">
                                <span class="score-pill score-med">-</span>
                            </td>`;
            }
            newRow.innerHTML = rowHTML;
            studentTableBody.appendChild(newRow);

            updateDeleteButtons();
        });

        document.getElementById('menuAddCol').addEventListener('click', () => {
            editTableOptions.classList.remove('open');
            const theadRow = studentsTable.querySelector('thead tr');
            const tbodyRows = studentsTable.querySelectorAll('tbody tr');

            const newTh = document.createElement('th');
            newTh.style.textAlign = 'center';
            newTh.contentEditable = isEditing ? 'true' : 'false';
            newTh.innerHTML = `New Col<br>(/100)`;
            theadRow.appendChild(newTh);

            tbodyRows.forEach(row => {
                const newTd = document.createElement('td');
                newTd.style.textAlign = 'center';
                newTd.contentEditable = isEditing ? 'true' : 'false';
                newTd.innerHTML = `<span class="score-pill score-med">-</span>`;
                row.appendChild(newTd);
            });

            updateDeleteButtons();
        });

        // Simple logic demonstrating reactivity to the dropdown (UX touch)
        nativeSelect.addEventListener('change', (e) => {
            // Give a quick visually pleasing fade effect when data "changes"
            studentTableBody.style.opacity = 0;
            setTimeout(() => {
                studentTableBody.style.opacity = 1;
            }, 300);
        });

        studentTableBody.style.transition = 'opacity 0.3s ease';

