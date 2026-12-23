export function initChat(panel) {
    const log = panel.querySelector('[data-chat-log]');
    const form = panel.querySelector('[data-chat-form]');
    const input = form.querySelector('input');
    const suggest = panel.querySelector('[data-chat-suggest]');
    const endpoint = panel.dataset.endpoint;
    const token = document.querySelector('meta[name="csrf-token"]')?.content;
    const greetings = JSON.parse(panel.dataset.greetings || '[]');
    let lastGreet = Number(panel.dataset.greetIndex ?? -1);
    const history = [];
    let busy = false;
    let session = 0; // Incremented on close (✕) so stale replies never enter a fresh chat

    const escape = (s) =>
        String(s).replace(/[&<>"']/g, (c) => ({ '&': '&amp;', '<': '&lt;', '>': '&gt;', '"': '&quot;', "'": '&#39;' })[c]);
    const inline = (s) =>
        escape(s).replace(/\*\*(.+?)\*\*/g, '<strong>$1</strong>').replace(/(^|\s)\*(\S.*?)\*(?=\s|$)/g, '$1<em>$2</em>');

    function listItem(text) {
        const m = text.match(/^(.*?):\s*((?:Tk|৳)\s?\d[\d,]*)(.*)$/i);
        if (!m) return `<span class="li-text">${inline(text)}</span>`;
        const note = m[3].trim().replace(/^[(,\s]+|[)\s]+$/g, '');
        return `<span class="li-name">${inline(m[1])}</span>`
            + `<span class="li-price">৳${escape(m[2].replace(/^(Tk|৳)\s?/i, ''))}</span>`
            + (note ? `<span class="li-note">${inline(note)}</span>` : '');
    }

    function format(text) {
        let html = '';
        let inList = false;
        let first = true;
        for (const raw of String(text).replace(/\r/g, '').split('\n')) {
            const line = raw.trim();
            const item = line.match(/^(?:[-•*]|\d+[.)])\s+(.*)$/);
            if (item) {
                if (!inList) { html += '<ul class="msg-list">'; inList = true; }
                html += `<li>${listItem(item[1])}</li>`;
                first = false;
                continue;
            }
            if (inList) { html += '</ul>'; inList = false; }
            if (!line) continue;
            const isTitle = first && /:\s*$/.test(line);
            html += `<p class="${isTitle ? 'msg-title' : ''}">${inline(line)}</p>`;
            first = false;
        }
        if (inList) html += '</ul>';
        return html;
    }

    function add(role, html) {
        const row = document.createElement('div');
        row.className = 'msg-row ' + (role === 'user' ? 'user' : 'bot');
        row.innerHTML = role === 'user'
            ? `<div class="msg msg-user">${html}</div>`
            : `<span class="msg-avatar"><img src="/images/logo-icon.png" alt="" width="22" height="22"></span><div class="msg msg-bot">${html}</div>`;
        log.appendChild(row);
        log.scrollTop = log.scrollHeight;
        return row.querySelector('.msg');
    }

    // Pick a random greeting different from the previous one
    function greet() {
        if (!greetings.length) return;
        let i;
        do {
            i = Math.floor(Math.random() * greetings.length);
        } while (greetings.length > 1 && i === lastGreet);
        lastGreet = i;
        const [title, text] = greetings[i];
        add('bot', `<p class="msg-title">${escape(title)}</p><p>${escape(text)}</p>`);
    }

    // Start a fresh chat session
    function reset() {
        session++;
        history.length = 0;
        busy = false;
        input.value = '';
        log.innerHTML = '';
        suggest.hidden = false;
        suggest.scrollLeft = 0;
        greet();
    }

    async function send(text) {
        text = text.trim();
        if (!text || busy) return;
        busy = true;
        suggest.hidden = true;
        const mySession = session;

        add('user', `<p>${escape(text)}</p>`);
        history.push({ role: 'user', content: text });
        input.value = '';

        const bubble = add('bot', '<span class="dot"></span><span class="dot"></span><span class="dot"></span>');
        bubble.classList.add('is-typing');

        try {
            const res = await fetch(endpoint, {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    Accept: 'application/json',
                    'X-CSRF-TOKEN': token,
                },
                body: JSON.stringify({ messages: history.slice(-10) }),
            });
            const data = await res.json().catch(() => ({}));
            if (mySession !== session) return; // Chat was closed while waiting

            const reply = data.reply || 'Oops, my grill went cold for a second 😅 Please try again.';
            bubble.classList.remove('is-typing');
            bubble.innerHTML = format(reply);
            if (data.mode === 'basic') {
                bubble.insertAdjacentHTML('beforeend', '<span class="msg-mode">⚡ Quick mode</span>');
            }

            if (res.ok) history.push({ role: 'assistant', content: reply });
            else history.pop();
        } catch {
            if (mySession !== session) return;
            bubble.classList.remove('is-typing');
            bubble.innerHTML = '<p>Network problem 📶 Please check your connection and try again.</p>';
            history.pop();
        }

        log.scrollTop = log.scrollHeight;
        busy = false;
    }

    form.addEventListener('submit', (e) => {
        e.preventDefault();
        send(input.value);
    });
    suggest.addEventListener('click', (e) => {
        const btn = e.target.closest('button');
        if (btn) send(btn.textContent);
    });

    // Reset chat after close animation finishes when ✕ is clicked
    panel.querySelector('[data-chat-close]').addEventListener('click', () => setTimeout(reset, 450));
}
