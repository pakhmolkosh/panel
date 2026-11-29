/* ============================================================
   chat.js — منطق صفحهٔ گفتگو
   - ارسال پیام (متن/فایل) با fetch
   - polling پیام‌های جدید هر ۳ ثانیه
   - نظرسنجی (ارسال + رأی)
   - پیام صوتی با MediaRecorder
   ============================================================ */
(function () {
    'use strict';

    const CSRF = document.querySelector('meta[name=csrf-token]')?.content || '';
    const form = document.getElementById('chatForm');
    if (!form) return;

    const conversationId = form.dataset.conversation;
    const messagesBox = document.getElementById('chatMessages');
    const bodyField = document.getElementById('chatBody');
    const fileInput = document.getElementById('chatFile');
    let lastId = parseInt(messagesBox?.dataset.lastId || '0', 10);
    let sending = false;

    /* ----------------------------- اسکرول پایین ----------------------------- */
    function scrollDown(smooth) {
        const end = document.getElementById('chatEnd');
        end?.scrollIntoView({ behavior: smooth ? 'smooth' : 'auto' });
    }
    scrollDown(false);

    /* ----------------------------- ارسال ----------------------------- */
    form.addEventListener('submit', e => {
        e.preventDefault();
        if (sending) return;
        if (fileInput.files.length) {
            sendFile();
        } else if (bodyField.value.trim()) {
            sendText();
        }
    });

    async function sendText() {
        sending = true;
        try {
            const res = await fetch('/chat/' + conversationId + '/messages', {
                method: 'POST',
                headers: { 'X-CSRF-TOKEN': CSRF, 'Accept': 'application/json', 'Content-Type': 'application/json' },
                body: JSON.stringify({ body: bodyField.value })
            });
            if (res.ok) {
                const data = await res.json();
                appendMessage(data.html, data.last_id);
                bodyField.value = '';
                autoGrow();
            }
        } finally { sending = false; }
    }

    function sendFile() {
        sending = true;
        const fd = new FormData();
        fd.append('file', fileInput.files[0]);
        if (bodyField.value.trim()) fd.append('caption', bodyField.value);

        fetch('/chat/' + conversationId + '/messages', {
            method: 'POST',
            headers: { 'X-CSRF-TOKEN': CSRF, 'Accept': 'application/json' },
            body: fd
        }).then(r => r.json()).then(data => {
            if (data.html) {
                appendMessage(data.html, data.last_id);
                bodyField.value = '';
                fileInput.value = '';
            }
        }).finally(() => { sending = false; });
    }

    document.getElementById('chatFileBtn')?.addEventListener('click', () => fileInput.click());

    function appendMessage(html, id) {
        messagesBox.insertAdjacentHTML('beforeend', html);
        lastId = Math.max(lastId, parseInt(id || 0, 10));
        scrollDown(true);
        bindPollVotes();
    }

    /* ----------------------------- polling ----------------------------- */
    setInterval(async () => {
        if (document.hidden || sending) return;
        try {
            const res = await fetch('/chat/' + conversationId + '/messages?after_id=' + lastId, {
                headers: { 'Accept': 'application/json' }
            });
            if (!res.ok) return;
            const data = await res.json();
            if (data.html) {
                messagesBox.insertAdjacentHTML('beforeend', data.html);
                lastId = data.last_id;
                scrollDown(true);
                bindPollVotes();
            }
        } catch (e) { /* قطع موقت شبکه */ }
    }, 3000);

    /* ----------------------------- نوارنویس: ارتفاع خودکار ----------------------------- */
    function autoGrow() {
        bodyField.style.height = 'auto';
        bodyField.style.height = Math.min(bodyField.scrollHeight, 120) + 'px';
    }
    bodyField.addEventListener('input', autoGrow);
    bodyField.addEventListener('keydown', e => {
        // Enter = ارسال، Shift+Enter = خط جدید
        if (e.key === 'Enter' && !e.shiftKey) {
            e.preventDefault();
            form.requestSubmit();
        }
    });

    /* ----------------------------- نظرسنجی ----------------------------- */
    const pollForm = document.getElementById('pollForm');
    pollForm?.addEventListener('submit', e => {
        e.preventDefault();
        const fd = new FormData(pollForm);
        fetch('/chat/' + conversationId + '/polls', {
            method: 'POST',
            headers: { 'X-CSRF-TOKEN': CSRF, 'Accept': 'application/json' },
            body: JSON.stringify({
                question: fd.get('question'),
                options: fd.getAll('options[]').filter(o => o.trim())
            })
        }).then(r => r.json()).then(data => {
            if (data.html) {
                appendMessage(data.html, data.last_id);
                pollForm.reset();
                closePollModal();
            }
        });
    });
    function closePollModal() {
        const m = document.getElementById('pollModal');
        if (m) m.hidden = true;
        document.body.style.overflow = '';
    }

    function bindPollVotes() {
        messagesBox.querySelectorAll('.poll-option[data-poll-vote]:not([data-bound])').forEach(btn => {
            btn.dataset.bound = '1';
            btn.addEventListener('click', () => {
                const pollWrap = btn.closest('.msg-poll');
                const pollId = pollWrap.dataset.poll;
                fetch('/polls/' + pollId + '/vote', {
                    method: 'POST',
                    headers: { 'X-CSRF-TOKEN': CSRF, 'Accept': 'application/json', 'Content-Type': 'application/json' },
                    body: JSON.stringify({ option: parseInt(btn.dataset.pollVote, 10) })
                }).then(r => r.json()).then(data => {
                    if (!data.results) return;
                    const total = data.total || 1;
                    pollWrap.querySelectorAll('.poll-option').forEach(optEl => {
                        const idx = parseInt(optEl.dataset.pollVote, 10);
                        const res = data.results.find(r2 => r2.index === idx);
                        const pct = Math.round((res.count || 0) * 100 / total);
                        optEl.querySelector('.poll-fill').style.width = pct + '%';
                        optEl.querySelector('.poll-label').innerHTML =
                            escapeHtml(res.option) + ' <strong>(' + faNum(res.count) + ')</strong>';
                        optEl.classList.toggle('poll-mine', data.my_index === idx);
                    });
                    const meta = pollWrap.querySelector('.msg-poll-meta');
                    if (meta) meta.textContent = faNum(data.total) + ' رأی';
                });
            });
        });
    }
    bindPollVotes();

    /* ----------------------------- پیام صوتی ----------------------------- */
    const voiceBtn = document.getElementById('chatVoiceBtn');
    const voiceHint = document.getElementById('voiceHint');
    let recorder = null;
    let chunks = [];
    let recording = false;

    voiceBtn?.addEventListener('click', async () => {
        if (!recording) {
            try {
                const stream = await navigator.mediaDevices.getUserMedia({ audio: true });
                recorder = new MediaRecorder(stream);
                chunks = [];
                recorder.ondataavailable = ev => chunks.push(ev.data);
                recorder.onstop = () => {
                    const blob = new Blob(chunks, { type: recorder.mimeType || 'audio/webm' });
                    stream.getTracks().forEach(t => t.stop());
                    if (blob.size > 0) uploadVoice(blob);
                };
                recorder.start();
                recording = true;
                voiceHint.hidden = false;
                voiceBtn.style.color = 'var(--danger)';
            } catch (e) {
                alert('دسترسی به میکروفون داده نشد.');
            }
        } else {
            recorder.stop();
            recording = false;
            voiceHint.hidden = true;
            voiceBtn.style.color = '';
        }
    });

    function uploadVoice(blob) {
        const fd = new FormData();
        const ext = (blob.type.includes('ogg')) ? 'ogg' : 'webm';
        fd.append('file', blob, 'voice-' + Date.now() + '.' + ext);
        fetch('/chat/' + conversationId + '/messages', {
            method: 'POST',
            headers: { 'X-CSRF-TOKEN': CSRF, 'Accept': 'application/json' },
            body: fd
        }).then(r => r.json()).then(data => {
            if (data.html) appendMessage(data.html, data.last_id);
        });
    }

    /* ----------------------------- کمکی ----------------------------- */
    function faNum(n) { return String(n).replace(/\d/g, d => '۰۱۲۳۴۵۶۷۸۹'[d]); }
    function escapeHtml(s) {
        return String(s ?? '').replace(/[&<>"']/g, c => ({
            '&': '&amp;', '<': '&lt;', '>': '&gt;', '"': '&quot;', "'": '&#39;'
        }[c]));
    }
})();
