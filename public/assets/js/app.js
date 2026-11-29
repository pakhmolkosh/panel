/* ============================================================
   app.js — منطق عمومی پنل
   - توست‌ها و مودال‌ها
   - اعلان‌ها (fetch + polling)
   - کشوی جزئیات وظیفه
   - درگ‌اند‌دراپ کانبان با Pointer Events (ماوس + تاچ موبایل)
   - اکشن‌های fetch داخل کشو (چک‌لیست، گزارش، وضعیت)
   ============================================================ */
(function () {
    'use strict';

    const CSRF = document.querySelector('meta[name=csrf-token]')?.content || '';
    const jsonHeaders = () => ({ 'X-CSRF-TOKEN': CSRF, 'Accept': 'application/json', 'Content-Type': 'application/json' });

    /* ----------------------------- توست‌ها ----------------------------- */
    document.querySelectorAll('.toast[data-autohide]').forEach(t => {
        setTimeout(() => t.remove(), 4500);
    });

    /* ----------------------------- مودال‌ها ----------------------------- */
    function openModal(id) {
        const el = document.getElementById(id);
        if (el) {
            el.hidden = false;
            document.body.style.overflow = 'hidden';
        }
    }
    function closeModals() {
        document.querySelectorAll('.modal-backdrop').forEach(el => el.hidden = true);
        document.body.style.overflow = '';
    }
    document.addEventListener('click', e => {
        const opener = e.target.closest('[data-modal-open]');
        if (opener) { openModal(opener.dataset.modalOpen); return; }
        if (e.target.closest('[data-modal-close]')) { closeModals(); return; }
        // کلیک روی پس‌زمینه = بستن
        if (e.target.classList && e.target.classList.contains('modal-backdrop')) closeModals();
    });
    document.addEventListener('keydown', e => { if (e.key === 'Escape') closeModals(); });

    /* ----------------------------- منوی موبایل ----------------------------- */
    const mobileMenu = document.getElementById('mobileMenu');
    const menuBackdrop = document.getElementById('menuBackdrop');
    const mobileMenuBtn = document.getElementById('mobileMenuBtn');
    const moreBtn = document.getElementById('moreBtn');

    function toggleMenu(open) {
        if (!mobileMenu) return;
        mobileMenu.hidden = !open;
        if (menuBackdrop) menuBackdrop.hidden = !open;
        document.body.style.overflow = open ? 'hidden' : '';
    }
    mobileMenuBtn?.addEventListener('click', () => toggleMenu(true));
    moreBtn?.addEventListener('click', () => toggleMenu(true));
    menuBackdrop?.addEventListener('click', () => toggleMenu(false));
    mobileMenu?.querySelectorAll('a, form button').forEach(el => {
        el.addEventListener('click', () => toggleMenu(false));
    });

    /* ----------------------------- اعلان‌ها ----------------------------- */
    const notifBtn = document.getElementById('notifBtn');
    const notifDropdown = document.getElementById('notifDropdown');
    const notifBadge = document.getElementById('notifBadge');
    const notifList = document.getElementById('notifList');

    async function refreshNotifBadge() {
        if (!notifBadge) return;
        try {
            const res = await fetch('/notifications', { headers: { 'Accept': 'application/json' } });
            const data = await res.json();
            if (data.unread > 0) {
                notifBadge.textContent = data.unread > 9 ? '۹+' : toFa(data.unread);
                notifBadge.hidden = false;
            } else {
                notifBadge.hidden = true;
            }
        } catch (e) { /* بی‌خیال */ }
    }
    function toFa(n) { return String(n).replace(/\d/g, d => '۰۱۲۳۴۵۶۷۸۹'[d]); }

    notifBtn?.addEventListener('click', async () => {
        if (notifDropdown.hidden) {
            notifDropdown.hidden = false;
            notifList.innerHTML = '<div class="notif-empty">بارگذاری…</div>';
            try {
                const res = await fetch('/notifications', { headers: { 'Accept': 'application/json' } });
                const data = await res.json();
                notifList.innerHTML = data.items.length
                    ? data.items.map(n => `
                        <div class="notif-item ${n.unread ? 'unread' : ''}">
                            <a href="${n.link}" data-notif-id="${n.id}">${escapeHtml(n.message)}</a>
                            <span class="notif-time">${escapeHtml(n.time)}</span>
                        </div>`).join('')
                    : '<div class="notif-empty">اعلانی ندارید.</div>';
            } catch (e) {
                notifList.innerHTML = '<div class="notif-empty">خطا در دریافت اعلان‌ها</div>';
            }
        } else {
            notifDropdown.hidden = true;
        }
    });
    document.addEventListener('click', e => {
        if (notifDropdown && !e.target.closest('.notif-wrap')) notifDropdown.hidden = true;
        const item = e.target.closest('[data-notif-id]');
        if (item) {
            fetch('/notifications/' + item.dataset.notifId + '/read', {
                method: 'POST', headers: jsonHeaders()
            }).then(() => refreshNotifBadge());
        }
    });
    document.getElementById('notifReadAll')?.addEventListener('click', () => {
        fetch('/notifications/read-all', { method: 'POST', headers: jsonHeaders() })
            .then(() => { notifDropdown.hidden = true; refreshNotifBadge(); });
    });
    refreshNotifBadge();
    setInterval(refreshNotifBadge, 45000); // هر ۴۵ ثانیه

    function escapeHtml(s) {
        return String(s ?? '').replace(/[&<>"']/g, c => ({
            '&': '&amp;', '<': '&lt;', '>': '&gt;', '"': '&quot;', "'": '&#39;'
        }[c]));
    }

    /* ----------------------------- کشوی وظیفه ----------------------------- */
    const taskDrawer = document.getElementById('taskDrawer');
    const drawerBackdrop = document.getElementById('taskDrawerBackdrop');

    function closeDrawer() {
        if (!taskDrawer) return;
        taskDrawer.hidden = true;
        if (drawerBackdrop) drawerBackdrop.hidden = true;
        taskDrawer.innerHTML = '';
    }
    drawerBackdrop?.addEventListener('click', closeDrawer);
    document.addEventListener('keydown', e => { if (e.key === 'Escape') closeDrawer(); });

    async function openTaskDetail(id) {
        if (!taskDrawer) return;
        try {
            const res = await fetch('/tasks/' + id, { headers: { 'Accept': 'text/html' } });
            if (!res.ok) throw new Error('fail');
            taskDrawer.innerHTML = await res.text();
            taskDrawer.hidden = false;
            if (drawerBackdrop) drawerBackdrop.hidden = false;
        } catch (e) {
            console.warn('drawer load failed', e);
        }
    }

    // کلیک روی هر عنصری با data-task-detail
    document.addEventListener('click', e => {
        const t = e.target.closest('[data-task-detail]');
        if (t) { openTaskDetail(t.dataset.taskDetail); return; }
        if (e.target.closest('[data-drawer-close]')) closeDrawer();
    });

    /* ----------------------------- اکشن‌های کشو ----------------------------- */
    // تغییر وضعیت سریع از کشو
    document.addEventListener('click', e => {
        const btn = e.target.closest('[data-status-change]');
        if (!btn) return;
        const taskId = btn.closest('.drawer-body')?.dataset.taskId;
        if (taskId) moveTask(taskId, btn.dataset.statusChange);
    });

    function moveTask(taskId, status) {
        fetch('/tasks/' + taskId + '/move', {
            method: 'POST',
            headers: jsonHeaders(),
            body: JSON.stringify({ status })
        }).then(() => openTaskDetail(taskId));
    }

    /* ----------------------------- چک‌لیست ----------------------------- */
    document.addEventListener('click', e => {
        const toggle = e.target.closest('[data-checklist-toggle]');
        if (toggle) {
            fetch('/checklist-items/' + toggle.dataset.checklistToggle, {
                method: 'PATCH', headers: jsonHeaders()
            }).then(r => r.json()).then(data => {
                toggle.checked = data.is_done;
                toggle.nextElementSibling?.classList.toggle('line-through', data.is_done);
            });
        }
        const del = e.target.closest('[data-checklist-delete]');
        if (del) {
            fetch('/checklist-items/' + del.dataset.checklistDelete, {
                method: 'DELETE', headers: jsonHeaders()
            }).then(() => del.closest('.checklist-row')?.remove());
        }
    });
    document.addEventListener('submit', e => {
        const form = e.target.closest('form[data-checklist-add]');
        if (!form) return;
        e.preventDefault();
        const taskEl = form.closest('.checklist-add');
        const taskId = form.dataset.checklistAdd;
        const input = form.querySelector('input[name=text]');
        if (!input.value.trim()) return;
        fetch('/tasks/' + taskId + '/checklist', {
            method: 'POST', headers: jsonHeaders(),
            body: JSON.stringify({ text: input.value })
        }).then(() => openTaskDetail(taskId));
    });

    /* ----------------------------- گزارش‌ها (کامنت) ----------------------------- */
    document.addEventListener('submit', e => {
        const form = e.target.closest('form[data-comment-add]');
        if (!form) return;
        e.preventDefault();
        const taskId = form.dataset.commentAdd;
        const body = form.querySelector('textarea[name=body]');
        const notify = form.querySelector('select[name=notify]');
        const payload = { body: body.value };
        if (notify) {
            payload.notify = Array.from(notify.selectedOptions).map(o => o.value);
        }
        fetch('/tasks/' + taskId + '/comments', {
            method: 'POST', headers: jsonHeaders(),
            body: JSON.stringify(payload)
        }).then(() => openTaskDetail(taskId));
    });
    document.addEventListener('click', e => {
        const del = e.target.closest('[data-comment-delete]');
        if (del) {
            fetch('/comments/' + del.dataset.commentDelete, {
                method: 'DELETE', headers: jsonHeaders()
            }).then(() => {
                // id وظیفه را از کشو پیدا کن
                const drawerBody = document.querySelector('#taskDrawer .drawer-body');
                if (drawerBody?.dataset.taskId) openTaskDetail(drawerBody.dataset.taskId);
                else del.closest('.comment')?.remove();
            });
        }
    });

    /* ============================================================
       کانبان: درگ‌اند‌دراپ با Pointer Events (ماوس + تاچ)
       ============================================================ */
    function initKanban() {
        const board = document.getElementById('kanbanBoard');
        if (!board) return;

        let dragCard = null;
        let ghost = null;
        let offsetX = 0, offsetY = 0;
        let dragStart = null;
        let moved = false;

        board.addEventListener('pointerdown', e => {
            const card = e.target.closest('.task-card');
            if (!card) return;
            // کلیک ساده = بازکردن جزئیات؛ حرکت بیشتر از آستانه = درگ
            dragCard = card;
            dragStart = { x: e.clientX, y: e.clientY };
            moved = false;
            offsetX = e.clientX - card.getBoundingClientRect().left;
            offsetY = e.clientY - card.getBoundingClientRect().top;
            card.setPointerCapture?.(e.pointerId);
        });

        board.addEventListener('pointermove', e => {
            if (!dragCard) return;
            if (Math.abs(e.clientX - dragStart.x) > 6 || Math.abs(e.clientY - dragStart.y) > 6) {
                moved = true;
            }
            if (!moved) return;

            if (!ghost) {
                ghost = dragCard.cloneNode(true);
                ghost.style.position = 'fixed';
                ghost.style.width = dragCard.offsetWidth + 'px';
                ghost.style.pointerEvents = 'none';
                ghost.style.zIndex = '90';
                ghost.style.opacity = '.9';
                ghost.style.boxShadow = '0 12px 30px rgba(16,24,40,.25)';
                ghost.classList.add('dragging');
                document.body.appendChild(ghost);
                dragCard.style.opacity = '.35';
            }
            ghost.style.left = (e.clientX - offsetX) + 'px';
            ghost.style.top = (e.clientY - offsetY) + 'px';

            // هایلایت ستون هدف
            board.querySelectorAll('.board-cards').forEach(col => col.classList.remove('drag-over'));
            const col = columnAt(e.clientX, e.clientY);
            col?.classList.add('drag-over');
        });

        board.addEventListener('pointerup', e => {
            if (!dragCard) return;
            const wasMoved = moved;
            const col = columnAt(e.clientX, e.clientY);
            const card = dragCard;
            cleanupDrag();
            // کلیک ساده بود → کاری نکن؛ event خودش کشو را باز می‌کند
            if (!wasMoved || !col) return;

            const newStatus = col.dataset.status;
            const currentStatus = card.closest('.board-cards')?.dataset.status;

            // تعیین محل قرارگیری نسبت به کارت‌های ستون هدف
            const cards = Array.from(col.querySelectorAll('.task-card'));
            let afterId = null;
            const target = cards.find(c => {
                const r = c.getBoundingClientRect();
                return e.clientY < r.top + r.height / 2 && c !== card;
            });
            if (target) afterId = target.dataset.taskId;

            fetch('/tasks/' + card.dataset.taskId + '/move', {
                method: 'POST',
                headers: jsonHeaders(),
                body: JSON.stringify({ status: newStatus, after_id: afterId })
            }).then(() => location.reload());
        });

        board.addEventListener('pointercancel', cleanupDrag);

        function columnAt(x, y) {
            return board.querySelectorAll('.board-cards') ? Array.from(board.querySelectorAll('.board-cards'))
                .find(col => {
                    const r = col.getBoundingClientRect();
                    return x >= r.left && x <= r.right && y >= r.top - 50 && y <= r.bottom + 50;
                }) : null;
        }

        function cleanupDrag() {
            if (ghost) ghost.remove();
            if (dragCard) dragCard.style.opacity = '';
            board.querySelectorAll('.board-cards').forEach(col => col.classList.remove('drag-over'));
            ghost = null;
            dragCard = null;
            dragStart = null;
            moved = false;
        }
    }
    initKanban();

    /* ----------------------------- کمکی: ذخیرهٔ id وظیفهٔ کشو ----------------------------- */
    // پس از لود کشو، id وظیفه روی .drawer-body ثبت می‌شود
    const observer = new MutationObserver(() => {
        const body = document.querySelector('#taskDrawer .drawer-body');
        if (body && !body.dataset.taskId) {
            // از دکمهٔ حذف یا فرم ویرایش، id وظیفه را استخراج کن
            const editForm = body.querySelector('form[action*="/tasks/"][method="POST"]')
                || body.querySelector('.edit-details form');
            if (editForm) {
                const m = editForm.getAttribute('action').match(/\/tasks\/(\d+)/);
                if (m) body.dataset.taskId = m[1];
            }
        }
    });
    if (taskDrawer) {
        observer.observe(taskDrawer, { childList: true, subtree: true });
    }
})();
