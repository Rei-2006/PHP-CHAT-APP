// Global: toasts, unread badges, new-message notifications (AJAX polling)
(function () {
    const holder = document.getElementById('toasts');

    // ---- toast helper (also used by chat.js) ----
    window.toast = function (title, text, kind, url) {
        if (!holder) return;
        const el = document.createElement('div');
        el.className = 'toast ' + (kind || '');
        const h = document.createElement('strong');
        h.textContent = title;
        el.append(h);
        if (text) { const p = document.createElement('span'); p.textContent = text; el.append(p); }
        el.addEventListener('click', () => { if (url) location.href = url; else el.remove(); });
        holder.append(el);
        setTimeout(() => el.remove(), 5000);
    };

    // ---- small "ding" without any audio file ----
    function ding() {
        try {
            const ctx = new (window.AudioContext || window.webkitAudioContext)();
            const o = ctx.createOscillator(), g = ctx.createGain();
            o.type = 'sine'; o.frequency.value = 880;
            g.gain.setValueAtTime(0.08, ctx.currentTime);
            g.gain.exponentialRampToValueAtTime(0.0001, ctx.currentTime + 0.25);
            o.connect(g); g.connect(ctx.destination);
            o.start(); o.stop(ctx.currentTime + 0.25);
        } catch (e) { /* audio blocked until the user interacts: ignore */ }
    }

    // ask for desktop-notification permission on the first click anywhere
    if ('Notification' in window && Notification.permission === 'default') {
        document.addEventListener('click', () => Notification.requestPermission(), { once: true });
    }

    const countEl = document.getElementById('notif-count');
    const seen = JSON.parse(sessionStorage.getItem('notified') || '{}'); // key -> last notified message id

    async function poll() {
        try {
            const r = await fetch(window.NOTIFY_URL, { headers: { 'Accept': 'application/json' } });
            if (!r.ok) return;
            const data = await r.json();

            if (countEl) {
                countEl.textContent = data.total > 99 ? '99+' : data.total;
                countEl.classList.toggle('on', data.total > 0);
            }
            document.title = (data.total > 0 ? '(' + data.total + ') ' : '') + document.title.replace(/^\(\d+\) /, '');

            const unread = {};
            let fresh = false;
            data.items.forEach(it => {
                unread[it.key] = it.count;
                const onThatPage = location.pathname === it.url; // already reading it: no popup
                if (!onThatPage && it.last_id > (seen[it.key] || 0)) {
                    seen[it.key] = it.last_id;
                    fresh = true;
                    window.toast('💬 ' + it.title, it.preview, 'msgnote', it.url);
                    if ('Notification' in window && Notification.permission === 'granted' && document.hidden) {
                        const n = new Notification(it.title, { body: it.preview });
                        n.onclick = () => { window.focus(); location.href = it.url; };
                    }
                }
            });
            if (fresh) { sessionStorage.setItem('notified', JSON.stringify(seen)); ding(); }

            document.querySelectorAll('[data-unread]').forEach(el => {
                const n = unread[el.dataset.unread] || 0;
                el.textContent = n;
                el.classList.toggle('on', n > 0);
            });
        } catch (e) { /* offline: try again next tick */ }
    }

    poll();
    setInterval(poll, 3000);
})();
