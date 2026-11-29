/* ============================================================
   monitoring.js — رسم نمودارهای مانیتورینگ با Chart.js
   داده‌ها از تگ‌های <script type="application/json" data-chart>
   ============================================================ */
(function () {
    'use strict';

    if (typeof Chart === 'undefined') return;

    Chart.defaults.font.family = 'Vazirmatn, Tahoma, sans-serif';
    Chart.defaults.color = '#6b7280';
    Chart.defaults.borderColor = '#eef0f3';

    function readData(id) {
        // داده در تگ <script type="application/json"> است؛ کانوسِ هم‌نام را نگیر
        const el = document.querySelector('script[data-chart]#' + CSS.escape(id));
        if (!el) return null;
        try { return JSON.parse(el.textContent); } catch (e) { return null; }
    }
    function faNum(n) { return String(n).replace(/\d/g, d => '۰۱۲۳۴۵۶۷۸۹'[d]); }

    /* ---------------- پروژه‌ها: میله‌ای انجام‌شده/باز ---------------- */
    (function () {
        const d = readData('projChart');
        const el = document.getElementById('projChart');
        if (!d || !el) return;
        new Chart(el, {
            type: 'bar',
            data: {
                labels: d.labels,
                datasets: [
                    { label: 'انجام‌شده', data: d.done, backgroundColor: '#16a34a', borderRadius: 6 },
                    { label: 'باز', data: d.open, backgroundColor: '#d97706', borderRadius: 6 }
                ]
            },
            options: {
                responsive: true,
                plugins: { legend: { position: 'bottom' } },
                scales: { y: { beginAtZero: true, ticks: { callback: v => faNum(v) } } }
            }
        });
    })();

    /* ---------------- وظایف: دونات وضعیت ---------------- */
    (function () {
        const d = readData('taskChart');
        const el = document.getElementById('taskChart');
        if (!d || !el) return;
        new Chart(el, {
            type: 'doughnut',
            data: {
                labels: ['انجام‌شده', 'در حال انجام', 'انجام‌نشده'],
                datasets: [{
                    data: [d.status.done, d.status.doing, d.status.todo],
                    backgroundColor: ['#16a34a', '#2563eb', '#d97706']
                }]
            },
            options: {
                responsive: true,
                plugins: { legend: { position: 'bottom' } }
            }
        });
    })();

    /* ---------------- برچسب‌ها: میله‌ای افقی ---------------- */
    (function () {
        const d = readData('labelChart');
        const el = document.getElementById('labelChart');
        if (!d || !el) return;
        new Chart(el, {
            type: 'bar',
            data: {
                labels: d.labels,
                datasets: [{ label: 'تعداد وظیفه', data: d.counts, backgroundColor: d.colors || '#2563eb', borderRadius: 6 }]
            },
            options: {
                indexAxis: 'y',
                responsive: true,
                plugins: { legend: { display: false } },
                scales: { x: { beginAtZero: true, ticks: { callback: v => faNum(v) } } }
            }
        });
    })();

    /* ---------------- مشتریان: گروه‌ها ---------------- */
    (function () {
        const d = readData('groupChart');
        const el = document.getElementById('groupChart');
        if (!d || !el) return;
        new Chart(el, {
            type: 'bar',
            data: {
                labels: d.labels,
                datasets: [{ label: 'تعداد مشتری', data: d.counts, backgroundColor: '#0891b2', borderRadius: 6 }]
            },
            options: {
                responsive: true,
                plugins: { legend: { display: false } },
                scales: { y: { beginAtZero: true, ticks: { callback: v => faNum(v) } } }
            }
        });
    })();

    /* ---------------- مشتریان: مراحل فرصت فروش ---------------- */
    (function () {
        const d = readData('oppChart');
        const el = document.getElementById('oppChart');
        if (!d || !el) return;
        const labels = { new: 'جدید', contacted: 'تماس', negotiating: 'مذاکره', won: 'برد', lost: 'باخت' };
        new Chart(el, {
            type: 'bar',
            data: {
                labels: Object.keys(d.stages).map(k => labels[k] || k),
                datasets: [{
                    label: 'تعداد فرصت',
                    data: Object.values(d.stages).map(v => v.total),
                    backgroundColor: ['#6b7280', '#0891b2', '#d97706', '#16a34a', '#dc2626'],
                    borderRadius: 6
                }]
            },
            options: {
                responsive: true,
                plugins: { legend: { display: false } },
                scales: { y: { beginAtZero: true, ticks: { callback: v => faNum(v) } } }
            }
        });
    })();

    /* ---------------- اعضا: میله‌ای گروهی باز/انجام ---------------- */
    (function () {
        const d = readData('memberChart');
        const el = document.getElementById('memberChart');
        if (!d || !el) return;
        new Chart(el, {
            type: 'bar',
            data: {
                labels: d.labels,
                datasets: [
                    { label: 'کار باز', data: d.open, backgroundColor: '#2563eb', borderRadius: 6 },
                    { label: 'انجام‌شده', data: d.done, backgroundColor: '#16a34a', borderRadius: 6 }
                ]
            },
            options: {
                responsive: true,
                plugins: { legend: { position: 'bottom' } },
                scales: { y: { beginAtZero: true, ticks: { callback: v => faNum(v) } } }
            }
        });
    })();
})();
