/* ============================================================
   gantt.js — رسم گانت چارت از JSON سرور
   - خط زمانی از اولین شروع تا آخرین مهلت
   - فازها (ردیف پس‌زمینه) + وظیفه‌های مستقل
   - نوار درصد پیشرفت، خط «امروز»، فلش‌های وابستگی (SVG)
   - برچسب تاریخ شمسی روی ستون‌ها
   ============================================================ */
(function () {
    'use strict';

    const root = document.getElementById('ganttRoot');
    const dataEl = document.getElementById('ganttData');
    if (!root || !dataEl) return;

    let data;
    try { data = JSON.parse(dataEl.textContent); } catch (e) { return; }

    const tasks = [];
    (data.phases || []).forEach(phase => {
        (phase.tasks || []).forEach(t => tasks.push({ ...t, phase: phase.name }));
    });
    (data.tasks || []).forEach(t => tasks.push({ ...t, phase: null }));

    if (!tasks.length) return;

    /* ----------------------------- بازهٔ زمانی ----------------------------- */
    const dates = tasks.flatMap(t => [t.start, t.due]).filter(Boolean).map(d => new Date(d));
    const min = new Date(Math.min(...dates));
    const max = new Date(Math.max(...dates));
    min.setHours(0, 0, 0, 0);
    max.setHours(0, 0, 0, 0);
    const totalDays = Math.max(1, Math.round((max - min) / 86400000) + 1);

    const TRACK_MIN = 640; // px — هماهنگ با CSS
    const pxPerDay = Math.max(TRACK_MIN / totalDays, 6);

    function dayIndex(dateStr) {
        const d = new Date(dateStr);
        return Math.round((d - min) / 86400000);
    }

    const trackWidth = Math.round(totalDays * pxPerDay);

    /* ----------------------------- ساخت DOM ----------------------------- */
    const wrap = document.createElement('div');
    wrap.className = 'gantt-inner';

    // ردیفِ سرستون تاریخ‌ها (هر چند روز یک برچسب)
    const headerRow = document.createElement('div');
    headerRow.className = 'gantt-row';
    headerRow.innerHTML = '<div class="gantt-label"></div>';
    const headerTrack = document.createElement('div');
    headerTrack.className = 'gantt-track';
    headerTrack.style.height = '26px';
    const step = totalDays > 60 ? Math.ceil(totalDays / 10) : (totalDays > 30 ? 5 : 2);
    for (let i = 0; i <= totalDays; i += step) {
        const label = document.createElement('span');
        label.className = 'gantt-grid-line';
        label.style.left = (i * pxPerDay) + 'px';
        const j = jalaliOf(new Date(min.getTime() + i * 86400000));
        label.innerHTML = '<b style="position:absolute;top:2px;left:4px;font-size:10px;color:#9ca3af">' + j + '</b>';
        headerTrack.appendChild(label);
    }
    headerRow.appendChild(headerTrack);
    wrap.appendChild(headerRow);

    const todayIndex = data.today ? dayIndex(data.today) : null;

    /* فازها و وظیفه‌ها */
    function barFor(t, y) {
        const start = dayIndex(t.start);
        const due = dayIndex(t.due);
        const left = start * pxPerDay;
        const width = Math.max((due - start + 1) * pxPerDay, 12);

        const bar = document.createElement('div');
        bar.className = 'gantt-bar';
        bar.style.left = left + 'px';
        bar.style.width = width + 'px';
        bar.style.top = y + 'px';
        bar.style.background = t.color || '#2563eb';
        bar.title = t.title + ' — ' + jalaliOf(new Date(t.start)) + ' تا ' + jalaliOf(new Date(t.due))
            + ' (' + faNum(t.percent) + '٪)';
        bar.innerHTML =
            '<span class="gantt-title">' + escapeHtml(short(t.title, Math.floor(width / 8))) + '</span>' +
            '<span class="gantt-percent"><i style="width:' + t.percent + '%"></i></span>';
        bar.dataset.taskId = t.id;
        return bar;
    }

    function rowFor(label, isPhase, task) {
        const row = document.createElement('div');
        row.className = 'gantt-row' + (isPhase ? ' gantt-phase-row' : '');
        const labelEl = document.createElement('div');
        labelEl.className = 'gantt-label' + (isPhase ? ' phase' : '');
        labelEl.textContent = label;
        if (!isPhase && task) {
            labelEl.title = 'باز کردن وظیفه';
            labelEl.style.cursor = 'pointer';
            labelEl.addEventListener('click', () => {
                window.location.href = '/tasks/' + task.id; // به‌جای کشو: ساده و مطمئن
            });
        }
        const track = document.createElement('div');
        track.className = 'gantt-track';
        track.style.minWidth = trackWidth + 'px';
        track.style.flex = 'none';

        // خطوط شبکه‌ای
        for (let i = 0; i <= totalDays; i += step) {
            const gl = document.createElement('span');
            gl.className = 'gantt-grid-line';
            gl.style.left = (i * pxPerDay) + 'px';
            track.appendChild(gl);
        }
        // خط امروز
        if (todayIndex !== null && todayIndex >= 0 && todayIndex <= totalDays) {
            const today = document.createElement('span');
            today.className = 'gantt-today';
            today.style.left = (todayIndex * pxPerDay) + 'px';
            track.appendChild(today);
        }

        row.appendChild(labelEl);
        row.appendChild(track);
        wrap.appendChild(row);
        return track;
    }

    const taskTrackMap = {}; // taskId → {track, row}

    (data.phases || []).forEach(phase => {
        // محدودهٔ فاز: از اولین تا آخرین وظیفهٔ فاز
        const pTasks = phase.tasks || [];
        if (pTasks.length) {
            const phaseRowTrack = rowFor(phase.name, true, null);
            const pStart = Math.min(...pTasks.map(t => dayIndex(t.start)));
            const pDue = Math.max(...pTasks.map(t => dayIndex(t.due)));
            const pBar = document.createElement('div');
            pBar.className = 'gantt-bar';
            pBar.style.left = (pStart * pxPerDay) + 'px';
            pBar.style.width = Math.max((pDue - pStart + 1) * pxPerDay, 12) + 'px';
            pBar.style.top = '10px';
            pBar.style.background = '#111827';
            pBar.style.opacity = '.18';
            phaseRowTrack.appendChild(pBar);
        } else {
            rowFor(phase.name, true, null);
        }

        pTasks.forEach(t => {
            const track = rowFor(t.title, false, t);
            track.appendChild(barFor(t, 7));
            taskTrackMap[t.id] = track;
        });
    });

    (data.tasks || []).forEach(t => {
        const track = rowFor(t.title, false, t);
        track.appendChild(barFor(t, 7));
        taskTrackMap[t.id] = track;
    });

    /* ----------------------------- فلش‌های وابستگی ----------------------------- */
    if ((data.dependencies || []).length) {
        requestAnimationFrame(() => {
            const svg = document.createElementNS('http://www.w3.org/2000/svg', 'svg');
            svg.classList.add('gantt-svg');
            svg.style.width = '100%';
            svg.style.height = wrap.scrollHeight + 'px';

            (data.dependencies || []).forEach(dep => {
                const fromTrack = taskTrackMap[dep.from];
                const toTrack = taskTrackMap[dep.to];
                if (!fromTrack || !toTrack) return;

                const fromRow = fromTrack.closest('.gantt-row');
                const toRow = toTrack.closest('.gantt-row');
                if (!fromRow || !toRow) return;

                const fromTop = fromRow.offsetTop;
                const toTop = toRow.offsetTop;
                const fromTask = tasks.find(t => t.id === dep.from);
                const toTask = tasks.find(t => t.id === dep.to);
                if (!fromTask || !toTask) return;

                const x1 = fromTrack.offsetLeft + dayIndex(fromTask.due) * pxPerDay;
                const y1 = fromTop + 24;
                const x2 = toTrack.offsetLeft + dayIndex(toTask.start) * pxPerDay;
                const y2 = toTop + 10;

                const midX = x1 + Math.max(12, (x2 - x1) / 2);
                const path = document.createElementNS('http://www.w3.org/2000/svg', 'path');
                path.setAttribute('d', `M ${x1} ${y1} L ${midX} ${y1} L ${midX} ${y2} L ${x2 + 6} ${y2}`);
                path.setAttribute('fill', 'none');
                path.setAttribute('stroke', '#9ca3af');
                path.setAttribute('stroke-width', '1.5');
                svg.appendChild(path);

                const arrow = document.createElementNS('http://www.w3.org/2000/svg', 'polygon');
                arrow.setAttribute('points', `${x2 + 6},${y2 - 4} ${x2 + 6},${y2 + 4} ${x2 + 12},${y2}`);
                arrow.setAttribute('fill', '#9ca3af');
                svg.appendChild(arrow);
            });

            wrap.style.position = 'relative';
            wrap.appendChild(svg);
        });
    }

    root.appendChild(wrap);

    /* ----------------------------- راهنمای رنگ‌ها ----------------------------- */
    const legend = document.createElement('div');
    legend.className = 'gantt-legend';
    legend.innerHTML =
        '<span><i style="background:#d97706"></i>دارای زمان</span>' +
        '<span><i style="background:#dc2626"></i>تأخیردار</span>' +
        '<span><i style="background:#2563eb"></i>در حال انجام</span>' +
        '<span><i style="background:#9ca3af"></i>انجام‌شده</span>' +
        '<span><i style="background:#dc2626;width:2px;border-radius:1px"></i>امروز</span>';
    root.appendChild(legend);

    /* ----------------------------- کمکی ----------------------------- */
    function faNum(n) { return String(n).replace(/\d/g, d => '۰۱۲۳۴۵۶۷۸۹'[d]); }
    function escapeHtml(s) {
        return String(s ?? '').replace(/[&<>"']/g, c => ({
            '&': '&amp;', '<': '&lt;', '>': '&gt;', '"': '&quot;', "'": '&#39;'
        }[c]));
    }
    function short(s, n) {
        s = String(s ?? '');
        return s.length > n ? s.slice(0, n - 1) + '…' : s;
    }
    function jalaliOf(d) {
        // نسخهٔ JS الگوریتم تأییدشدهٔ میلادی→شمسی (jdf)
        const gy = d.getFullYear(), gm = d.getMonth() + 1, gd = d.getDate();
        const g_d_m = [0, 31, 59, 90, 120, 151, 181, 212, 243, 273, 304, 334];
        const gy2 = gm > 2 ? gy + 1 : gy;
        let days = 355666 + 365 * gy + Math.floor((gy2 + 3) / 4) - Math.floor((gy2 + 99) / 100)
            + Math.floor((gy2 + 399) / 400) + gd + g_d_m[gm - 1];
        let jy = -1595 + 33 * Math.floor(days / 12053);
        days %= 12053;
        jy += 4 * Math.floor(days / 1461);
        days %= 1461;
        if (days > 365) {
            jy += Math.floor((days - 1) / 365);
            days = (days - 1) % 365;
        }
        let jm, jd;
        if (days < 186) {
            jm = 1 + Math.floor(days / 31);
            jd = 1 + days % 31;
        } else {
            jm = 7 + Math.floor((days - 186) / 30);
            jd = 1 + (days - 186) % 30;
        }
        return faNum(jm) + '/' + faNum(jd);
    }
})();
