(function () {
    const box = document.getElementById('chatbox');
    if (!box) return;

    const csrf = document.querySelector('meta[name="csrf-token"]').content;
    const list = box.querySelector('.messages');
    const form = box.querySelector('.composer');
    const input = form.querySelector('textarea');
    const headers = { 'Accept': 'application/json', 'X-CSRF-TOKEN': csrf, 'Content-Type': 'application/json' };
    let last = null;
    let firstLoad = true;

    function avatar(m) {
        if (m.avatar) {
            const img = document.createElement('img');
            img.className = 'avatar sm'; img.src = m.avatar; img.alt = m.sender;
            return img;
        }
        const s = document.createElement('span');
        s.className = 'avatar sm'; s.textContent = m.initial;
        return s;
    }

    function render(items) {
        const nearBottom = list.scrollHeight - list.scrollTop - list.clientHeight < 80;
        list.replaceChildren();

        items.forEach(m => {
            const el = document.createElement('div');
            el.className = 'msg' + (m.mine ? ' mine' : '');

            const bubble = document.createElement('div');
            bubble.className = 'bubble';

            const head = document.createElement('div');
            head.className = 'meta';
            const name = document.createElement('strong');
            name.textContent = m.sender;
            const time = document.createElement('span');
            time.textContent = ' · ' + m.time;
            head.append(name, time);

            if (m.can_delete) {
                const del = document.createElement('button');
                del.type = 'button';
                del.className = 'del';
                del.title = 'Delete';
                del.textContent = '✕';
                del.addEventListener('click', () => remove(m.id));
                head.append(del);
            }

            const body = document.createElement('div');
            body.className = 'body';
            body.textContent = m.body; // textContent => no XSS

            bubble.append(head, body);

            if (m.status) { // only on my own messages: Sent / Seen
                const st = document.createElement('div');
                st.className = 'status' + (m.seen ? ' seen' : '');
                st.textContent = m.status;
                bubble.append(st);
            }

            el.append(avatar(m), bubble);
            list.append(el);
        });

        if (nearBottom || firstLoad) list.scrollTop = list.scrollHeight;
        firstLoad = false;
    }

    async function load() {
        try {
            const r = await fetch(box.dataset.list, { headers });
            if (r.status === 403 || r.status === 404) { location.href = '/'; return; }
            if (!r.ok) return;
            const text = await r.text();
            if (text !== last) { last = text; render(JSON.parse(text)); }
        } catch (e) { /* network hiccup: try again on next tick */ }
    }

    async function send() {
        const body = input.value.trim();
        if (!body) return;
        input.value = '';
        try {
            const r = await fetch(box.dataset.send, { method: 'POST', headers, body: JSON.stringify({ body }) });
            if (!r.ok) throw new Error('send failed');
            window.toast && window.toast('Message sent ✓', '', 'ok'); // alert when a message is sent
        } catch (e) {
            input.value = body; // give the text back so nothing is lost
            window.toast && window.toast('Message not sent', 'Please check your connection and try again.', 'err');
            return;
        }
        firstLoad = true; // jump to my new message
        load();
    }

    async function remove(id) {
        if (!confirm('Delete this message?')) return;
        const r = await fetch(box.dataset.delete.replace('__ID__', id), { method: 'DELETE', headers });
        if (r.ok) window.toast && window.toast('Message deleted', '', 'ok');
        load();
    }

    form.addEventListener('submit', e => { e.preventDefault(); send(); });
    input.addEventListener('keydown', e => {
        if (e.key === 'Enter' && !e.shiftKey) { e.preventDefault(); send(); }
    });

    load();
    setInterval(load, 2000); // AJAX polling every 2 seconds
})();
