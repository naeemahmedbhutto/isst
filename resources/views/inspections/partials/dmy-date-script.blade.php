<style>
.dmy-cal-popup {
    position: absolute;
    top: calc(100% + 4px);
    left: 0;
    z-index: 9999;
    width: 268px;
    background: #FFFFFF;
    border: 1px solid #CBD5E1;
    border-radius: 8px;
    box-shadow: 0 10px 25px rgba(15, 23, 42, 0.16);
    padding: 10px;
    font-family: inherit;
}
.dmy-cal-header {
    display: flex;
    align-items: center;
    justify-content: space-between;
    margin-bottom: 8px;
    gap: 4px;
}
.dmy-cal-nav {
    background: #F1F5F9;
    border: 1px solid #E2E8F0;
    border-radius: 5px;
    width: 28px;
    height: 28px;
    cursor: pointer;
    font-weight: 700;
    color: #1B2845;
}
.dmy-cal-nav:hover { background: #E2E8F0; }
.dmy-cal-title {
    font-size: 13px;
    font-weight: 700;
    color: #1B2845;
    display: flex;
    gap: 4px;
    align-items: center;
}
.dmy-cal-title select {
    padding: 2px 4px;
    font-size: 12.5px;
    font-weight: 700;
    border: 1px solid #CBD5E1;
    border-radius: 4px;
    width: auto;
    color: #1B2845;
}
.dmy-cal-grid {
    display: grid;
    grid-template-columns: repeat(7, 1fr);
    gap: 2px;
    text-align: center;
}
.dmy-cal-dow {
    font-size: 11px;
    font-weight: 700;
    color: #64748B;
    padding: 4px 0;
}
.dmy-cal-day {
    border: none;
    background: transparent;
    padding: 6px 0;
    font-size: 12.5px;
    border-radius: 5px;
    cursor: pointer;
    color: #1E293B;
}
.dmy-cal-day:hover { background: #E2E8F0; }
.dmy-cal-day.is-selected {
    background: #1B2845;
    color: #FFFFFF;
    font-weight: 700;
}
.dmy-cal-day.is-today {
    border: 1px solid #D99B16;
    font-weight: 700;
}
</style>
<script>
(function () {
    const MONTHS = ['Jan', 'Feb', 'Mar', 'Apr', 'May', 'Jun', 'Jul', 'Aug', 'Sep', 'Oct', 'Nov', 'Dec'];
    const MONTHS_FULL = ['January', 'February', 'March', 'April', 'May', 'June', 'July', 'August', 'September', 'October', 'November', 'December'];
    const DOW = ['Su', 'Mo', 'Tu', 'We', 'Th', 'Fr', 'Sa'];
    let activePopup = null;

    function parseDmy(dmy) {
        const m = /^(\d{2})\/(\d{2})\/(\d{4})$/.exec((dmy || '').trim());
        if (!m) return null;
        const day = parseInt(m[1], 10);
        const month = parseInt(m[2], 10);
        const year = parseInt(m[3], 10);
        if (month < 1 || month > 12 || day < 1 || year < 1900 || year > 2100) return null;
        const d = new Date(year, month - 1, day);
        if (d.getFullYear() !== year || d.getMonth() !== month - 1 || d.getDate() !== day) return null;
        return {
            day: day,
            month: month,
            year: year,
            dmy: String(day).padStart(2, '0') + '/' + String(month).padStart(2, '0') + '/' + String(year).padStart(4, '0'),
            ymd: String(year).padStart(4, '0') + '-' + String(month).padStart(2, '0') + '-' + String(day).padStart(2, '0'),
            readable: String(day).padStart(2, '0') + ' ' + MONTHS[month - 1] + ' ' + year
        };
    }

    function syncDisplayToHidden(displayInput) {
        const target = document.getElementById(displayInput.dataset.target);
        const preview = document.getElementById(displayInput.dataset.preview);
        const raw = displayInput.value.trim();

        if (raw === '') {
            if (target) target.value = '';
            if (preview) preview.textContent = '';
            displayInput.setCustomValidity('');
            return true;
        }

        const parsed = parseDmy(raw);
        if (parsed) {
            if (target) target.value = parsed.ymd;
            if (preview) preview.textContent = 'Format: DD/MM/YYYY • ' + parsed.readable;
            displayInput.setCustomValidity('');
            return true;
        }

        if (preview) preview.textContent = '';
        displayInput.setCustomValidity('Please enter date in DD/MM/YYYY format (e.g. 10/12/2026)');
        return false;
    }

    function closePopup() {
        if (activePopup) {
            activePopup.remove();
            activePopup = null;
        }
    }

    function openCalendar(displayInput) {
        closePopup();
        const wrap = displayInput.closest('.dmy-date-field');
        const parsed = parseDmy(displayInput.value);
        const now = new Date();
        let viewYear = parsed ? parsed.year : now.getFullYear();
        let viewMonth = parsed ? (parsed.month - 1) : now.getMonth();

        const popup = document.createElement('div');
        popup.className = 'dmy-cal-popup';
        popup.addEventListener('click', function (e) { e.stopPropagation(); });

        function render() {
            popup.innerHTML = '';

            const header = document.createElement('div');
            header.className = 'dmy-cal-header';

            const prevBtn = document.createElement('button');
            prevBtn.type = 'button';
            prevBtn.className = 'dmy-cal-nav';
            prevBtn.innerHTML = '&lsaquo;';
            prevBtn.addEventListener('click', function () {
                viewMonth--;
                if (viewMonth < 0) { viewMonth = 11; viewYear--; }
                render();
            });

            const title = document.createElement('div');
            title.className = 'dmy-cal-title';

            const monthSel = document.createElement('select');
            MONTHS_FULL.forEach(function (name, idx) {
                const opt = document.createElement('option');
                opt.value = idx;
                opt.textContent = name;
                if (idx === viewMonth) opt.selected = true;
                monthSel.appendChild(opt);
            });
            monthSel.addEventListener('change', function () {
                viewMonth = parseInt(monthSel.value, 10);
                render();
            });

            const yearSel = document.createElement('select');
            for (let y = viewYear - 10; y <= viewYear + 10; y++) {
                const opt = document.createElement('option');
                opt.value = y;
                opt.textContent = y;
                if (y === viewYear) opt.selected = true;
                yearSel.appendChild(opt);
            }
            yearSel.addEventListener('change', function () {
                viewYear = parseInt(yearSel.value, 10);
                render();
            });

            title.appendChild(monthSel);
            title.appendChild(yearSel);

            const nextBtn = document.createElement('button');
            nextBtn.type = 'button';
            nextBtn.className = 'dmy-cal-nav';
            nextBtn.innerHTML = '&rsaquo;';
            nextBtn.addEventListener('click', function () {
                viewMonth++;
                if (viewMonth > 11) { viewMonth = 0; viewYear++; }
                render();
            });

            header.appendChild(prevBtn);
            header.appendChild(title);
            header.appendChild(nextBtn);
            popup.appendChild(header);

            const grid = document.createElement('div');
            grid.className = 'dmy-cal-grid';

            DOW.forEach(function (d) {
                const el = document.createElement('div');
                el.className = 'dmy-cal-dow';
                el.textContent = d;
                grid.appendChild(el);
            });

            const firstDow = new Date(viewYear, viewMonth, 1).getDay();
            const daysInMonth = new Date(viewYear, viewMonth + 1, 0).getDate();

            for (let i = 0; i < firstDow; i++) {
                grid.appendChild(document.createElement('div'));
            }

            for (let day = 1; day <= daysInMonth; day++) {
                const btn = document.createElement('button');
                btn.type = 'button';
                btn.className = 'dmy-cal-day';
                btn.textContent = day;

                if (parsed && parsed.year === viewYear && parsed.month === (viewMonth + 1) && parsed.day === day) {
                    btn.classList.add('is-selected');
                }
                if (now.getFullYear() === viewYear && now.getMonth() === viewMonth && now.getDate() === day) {
                    btn.classList.add('is-today');
                }

                btn.addEventListener('click', function () {
                    const dd = String(day).padStart(2, '0');
                    const mm = String(viewMonth + 1).padStart(2, '0');
                    const yyyy = String(viewYear).padStart(4, '0');
                    displayInput.value = dd + '/' + mm + '/' + yyyy;
                    syncDisplayToHidden(displayInput);
                    closePopup();
                });

                grid.appendChild(btn);
            }

            popup.appendChild(grid);
        }

        render();
        wrap.appendChild(popup);
        activePopup = popup;
    }

    document.querySelectorAll('.dmy-date-display').forEach(function (displayInput) {
        displayInput.addEventListener('input', function () {
            let digits = displayInput.value.replace(/\D/g, '').slice(0, 8);
            let formatted = digits;
            if (digits.length > 4) {
                formatted = digits.slice(0, 2) + '/' + digits.slice(2, 4) + '/' + digits.slice(4);
            } else if (digits.length > 2) {
                formatted = digits.slice(0, 2) + '/' + digits.slice(2);
            }
            if (displayInput.value !== formatted) {
                displayInput.value = formatted;
            }
            syncDisplayToHidden(displayInput);
        });

        displayInput.addEventListener('blur', function () {
            syncDisplayToHidden(displayInput);
        });
    });

    document.querySelectorAll('.dmy-calendar-btn').forEach(function (btn) {
        btn.addEventListener('click', function (e) {
            e.stopPropagation();
            const displayInput = document.getElementById(btn.dataset.display);
            if (!displayInput) return;
            const currentWrap = displayInput.closest('.dmy-date-field');
            if (activePopup && activePopup.parentElement === currentWrap) {
                closePopup();
            } else {
                openCalendar(displayInput);
            }
        });
    });

    document.addEventListener('click', function () {
        closePopup();
    });

    const firstDisplay = document.querySelector('.dmy-date-display');
    const form = firstDisplay ? firstDisplay.closest('form') : null;
    if (form) {
        form.addEventListener('submit', function () {
            document.querySelectorAll('.dmy-date-display').forEach(syncDisplayToHidden);
        });
    }
})();
</script>
