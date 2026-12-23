const root = document.documentElement;
const isLite = root.classList.contains('lite');
const isDesktop = matchMedia('(min-width: 1024px) and (pointer: fine)').matches;
let lenis = null;

/* ---------- 1. Smooth scroll (desktop only) ---------- */
if (isDesktop && !isLite) {
    import('lenis').then(({ default: Lenis }) => {
        lenis = new Lenis({ lerp: 0.1 });
        const raf = (time) => {
            lenis.raf(time);
            requestAnimationFrame(raf);
        };
        requestAnimationFrame(raf);
    });
}

function scrollToTarget(hash) {
    const el = document.querySelector(hash);
    if (!el) return;
    const offset = parseInt(getComputedStyle(el).scrollMarginTop) || 0;
    if (lenis) lenis.scrollTo(el, { offset: -offset });
    else el.scrollIntoView({ behavior: isLite ? 'auto' : 'smooth', block: 'start' });
}

/* ---------- 2. Back button: close open menu or details first ---------- */
const stack = [];
let afterClose = null;

function openOverlay(closeFn) {
    stack.push(closeFn);
    history.pushState({ overlay: stack.length }, '');
}
function closeTop() {
    if (stack.length) history.back();
}
window.addEventListener('popstate', () => {
    const close = stack.pop();
    if (close) close();
    if (afterClose) {
        const fn = afterClose;
        afterClose = null;
        setTimeout(fn, 60);
    }
});

/* ---------- 3. In-page anchor links (#menu, etc.) ---------- */
document.addEventListener('click', (e) => {
    const a = e.target.closest('a[href*="#"]');
    if (!a) return;
    const url = new URL(a.href);
    if (url.pathname !== location.pathname || !url.hash) return;
    e.preventDefault();
    if (a.closest('#mnav')) {
        afterClose = () => scrollToTarget(url.hash);
        closeTop();
    } else {
        scrollToTarget(url.hash);
    }
});

/* ---------- 4. Mobile menu ---------- */
const menu = document.getElementById('mnav');
const menuBtn = document.querySelector('[data-menu-open]');

function menuUI(open) {
    menu.classList.toggle('is-open', open);
    menu.toggleAttribute('inert', !open);
    menu.setAttribute('aria-hidden', String(!open));
    menuBtn?.setAttribute('aria-expanded', String(open));
    root.classList.toggle('no-scroll', open);
}
menuBtn?.addEventListener('click', () => {
    menuUI(true);
    openOverlay(() => menuUI(false));
});
document.querySelectorAll('[data-menu-close]').forEach((b) => b.addEventListener('click', closeTop));
document.addEventListener('keydown', (e) => {
    if (e.key === 'Escape' && menu?.classList.contains('is-open')) closeTop();
});

/* ---------- 5. Food details (bottom sheet on mobile, modal on desktop) ---------- */
const sheet = document.getElementById('item-sheet');

if (sheet) {
    const panel = sheet.querySelector('.sheet-panel');
    const q = (s) => sheet.querySelector(s);
    const isMobile = () => !matchMedia('(min-width: 768px)').matches;
    const taka = (n) => '৳' + n;

    function fill(d) {
        const img = q('#sheet-img');
        img.src = d.img || '/images/logo-icon.png';
        img.alt = d.name;
        q('#sheet-cat').textContent = d.cat || '';
        q('#sheet-title').textContent = d.name;
        q('#sheet-portion').textContent = d.portion || '';
        q('#sheet-portion').hidden = !d.portion;
        q('#sheet-desc').textContent = d.desc || '';
        q('#sheet-desc').hidden = !d.desc;
        q('#sheet-price').textContent = taka(d.final);
        q('#sheet-old').textContent = d.final < d.price ? taka(d.price) : '';
        q('#sheet-badge').textContent = d.badge || '';
        q('#sheet-badge').hidden = !d.badge;
    }

    function openSheet(d) {
        fill(d);
        sheet.showModal();
        panel.scrollTop = 0;
        lenis?.stop();
        root.classList.add('no-scroll');
        if (!isLite) {
            panel.animate(
                isMobile()
                    ? [{ transform: 'translateY(100%)' }, { transform: 'none' }]
                    : [{ transform: 'translateY(30px) scale(.96)', opacity: 0 }, { transform: 'none', opacity: 1 }],
                { duration: 420, easing: 'cubic-bezier(.2,.9,.2,1)' }
            );
        }
        openOverlay(closeSheet);
    }

    function closeSheet() {
        lenis?.start();
        root.classList.remove('no-scroll');
        const finish = () => {
            sheet.close();
            panel.style.transform = '';
        };
        if (isLite) return finish();
        const from = panel.style.transform || 'none';
        panel
            .animate(
                isMobile()
                    ? [{ transform: from }, { transform: 'translateY(100%)' }]
                    : [{ opacity: 1 }, { transform: 'translateY(20px) scale(.97)', opacity: 0 }],
                { duration: 260, easing: 'ease-in', fill: 'forwards' }
            )
            .finished.then((anim) => {
                finish();
                anim.cancel();
            });
    }

    document.addEventListener('click', (e) => {
        const card = e.target.closest('[data-item]');
        if (card) openSheet(JSON.parse(card.dataset.item));
    });
    sheet.addEventListener('cancel', (e) => {
        e.preventDefault();
        closeTop();
    });
    sheet.addEventListener('click', (e) => {
        if (e.target === sheet || e.target.closest('[data-sheet-close]')) closeTop();
    });

    // Swipe down to close
    let startY = null;
    let dy = 0;
    panel.addEventListener('touchstart', (e) => {
        if (panel.scrollTop <= 0) {
            startY = e.touches[0].clientY;
            dy = 0;
        }
    }, { passive: true });
    panel.addEventListener('touchmove', (e) => {
        if (startY === null) return;
        dy = Math.max(0, e.touches[0].clientY - startY);
        panel.style.transform = dy ? `translateY(${dy}px)` : '';
    }, { passive: true });
    panel.addEventListener('touchend', () => {
        if (startY === null) return;
        startY = null;
        if (dy > 110) {
            closeTop();
        } else if (dy > 0) {
            panel.animate([{ transform: `translateY(${dy}px)` }, { transform: 'none' }], { duration: 220, easing: 'ease-out' });
            panel.style.transform = '';
        }
    });
}

/* ---------- 6. Slider: arrow buttons and mouse drag ---------- */
document.querySelectorAll('[data-scroller]').forEach((wrap) => {
    const track = wrap.querySelector('[data-track]');
    if (!track) return;

    const prev = wrap.querySelector('[data-dir="-1"]');
    const next = wrap.querySelector('[data-dir="1"]');
    const step = () => {
        const card = track.firstElementChild;
        return card ? card.getBoundingClientRect().width + 16 : 300;
    };

    // Hide the arrow button when at the start or end
    const update = () => {
        const max = track.scrollWidth - track.clientWidth - 4;
        if (prev) prev.disabled = track.scrollLeft <= 4;
        if (next) next.disabled = track.scrollLeft >= max;
    };
    [prev, next].forEach((btn) =>
        btn?.addEventListener('click', () =>
            track.scrollBy({ left: step() * Number(btn.dataset.dir), behavior: 'smooth' })
        )
    );
    track.addEventListener('scroll', () => requestAnimationFrame(update), { passive: true });
    addEventListener('resize', update);
    update();

    // Drag to scroll with mouse on desktop
    let down = false;
    let moved = false;
    let startX = 0;
    let startLeft = 0;

    track.addEventListener('dragstart', (e) => e.preventDefault());
    track.addEventListener('pointerdown', (e) => {
        if (e.pointerType !== 'mouse' || e.button !== 0) return;
        down = true;
        moved = false;
        startX = e.clientX;
        startLeft = track.scrollLeft;
    });
    addEventListener('pointermove', (e) => {
        if (!down) return;
        const dx = e.clientX - startX;
        if (!moved && Math.abs(dx) > 6) {
            moved = true;
            track.classList.add('is-dragging');
        }
        if (moved) track.scrollLeft = startLeft - dx;
    });
    addEventListener('pointerup', () => {
        if (!down) return;
        down = false;
        if (!moved) return;
        track.classList.remove('is-dragging');
        const s = step();
        track.scrollTo({ left: Math.round(track.scrollLeft / s) * s, behavior: 'smooth' });
        setTimeout(() => (moved = false), 50);
    });
    // Prevent opening item details when releasing a drag
    track.addEventListener('click', (e) => {
        if (moved) {
            e.stopPropagation();
            e.preventDefault();
        }
    }, true);
});

/* ---------- 7. Menu category chips: highlight visible section ---------- */
const chipbar = document.querySelector('[data-chipbar]');
if (chipbar && 'IntersectionObserver' in window) {
    const chips = [...chipbar.querySelectorAll('[data-chip]')];
    const spy = new IntersectionObserver((entries) => {
        entries.forEach((entry) => {
            if (!entry.isIntersecting) return;
            chips.forEach((c) => c.classList.toggle('is-active', c.hash === '#' + entry.target.id));
            const active = chips.find((c) => c.hash === '#' + entry.target.id);
            if (active) {
                chipbar.scrollTo({
                    left: active.offsetLeft - chipbar.clientWidth / 2 + active.clientWidth / 2,
                    behavior: 'smooth',
                });
            }
        });
    }, { rootMargin: '-45% 0px -50% 0px' });
    chips.forEach((c) => {
        const target = document.querySelector(c.hash);
        if (target) spy.observe(target);
    });
}

/* ---------- 8. Header: hide on scroll down, show on scroll up ---------- */
const header = document.querySelector('[data-header]');
const toTop = document.querySelector('[data-to-top]');
let lastY = scrollY;
let ticking = false;

function onScroll() {
    const y = scrollY;
    const hide = y > 400 && y > lastY && !root.classList.contains('no-scroll');
    header?.classList.toggle('is-scrolled', y > 40);
    header?.classList.toggle('is-hidden', hide);
    root.classList.toggle('hdr-hidden', hide);
    toTop?.classList.toggle('is-shown', y > 700);
    lastY = y;
    ticking = false;
}
addEventListener('scroll', () => {
    if (!ticking) {
        ticking = true;
        requestAnimationFrame(onScroll);
    }
}, { passive: true });

toTop?.addEventListener('click', () => {
    if (lenis) lenis.scrollTo(0);
    else scrollTo({ top: 0, behavior: isLite ? 'auto' : 'smooth' });
});

/* ---------- 9. Scroll reveal ---------- */
const reveals = document.querySelectorAll('[data-reveal]');
if ('IntersectionObserver' in window) {
    const io = new IntersectionObserver((entries) => {
        entries.forEach((entry) => {
            if (entry.isIntersecting) {
                entry.target.classList.add('is-in');
                io.unobserve(entry.target);
            }
        });
    }, { rootMargin: '0px 0px -8% 0px' });
    reveals.forEach((el) => io.observe(el));
} else {
    reveals.forEach((el) => el.classList.add('is-in'));
}


/* ---------- 11. Search (glass cards, fuzzy typo-tolerant matching) ---------- */
const search = document.getElementById('search-panel');
const searchBtn = document.querySelector('[data-search-open]');

if (search && searchBtn) {
    const input = search.querySelector('[data-search-input]');
    const box = search.querySelector('[data-search-results]');
    const hint = search.querySelector('[data-search-hint]');
    let items = [];
    try {
        items = JSON.parse(document.getElementById('search-data')?.textContent || '[]');
    } catch {}

    const esc = (s) =>
        String(s ?? '').replace(/[&<>"']/g, (c) => ({ '&': '&amp;', '<': '&lt;', '>': '&gt;', '"': '&quot;', "'": '&#39;' })[c]);
    const norm = (s) => String(s ?? '').toLowerCase().trim();

    // Score how well a word matches an item
    function wordScore(d, w) {
        const name = norm(d.name);
        if (name.startsWith(w)) return 100;
        if (name.split(/\s+/).some((part) => part.startsWith(w))) return 80;
        if (name.includes(w)) return 60;
        if (norm(d.cat).includes(w)) return 45;
        if (w.length >= 2 && norm(d.desc).includes(w)) return 30;
        if (w.length >= 3) {
            // Typo tolerance: characters only need to appear in order (e.g. kbb -> kebab)
            let i = 0;
            for (const ch of name) if (ch === w[i]) i++;
            if (i === w.length) return 15;
        }
        return 0;
    }

    function find(q) {
        const words = norm(q).split(/\s+/).filter(Boolean);
        return items
            .map((d) => {
                let total = 0;
                for (const w of words) {
                    const s = wordScore(d, w);
                    if (!s) return null;
                    total += s;
                }
                return { d, total: total + (d.featured ? 5 : 0) };
            })
            .filter(Boolean)
            .sort((a, b) => b.total - a.total)
            .slice(0, 12)
            .map((r) => r.d);
    }

    const popular = () => {
        const list = items.filter((d) => d.featured);
        return (list.length ? list : items).slice(0, 6);
    };

    // Highlight matching substring in gold
    const mark = (name, q) => {
        const w = norm(q).split(/\s+/)[0] || '';
        const i = w ? name.toLowerCase().indexOf(w) : -1;
        if (i < 0) return esc(name);
        return esc(name.slice(0, i)) + '<mark>' + esc(name.slice(i, i + w.length)) + '</mark>' + esc(name.slice(i + w.length));
    };

    const card = (d, q, i) => `
        <button type="button" class="glass-card" style="--i:${i}" data-item="${esc(JSON.stringify(d))}">
            <img src="${esc(d.thumb || '/images/logo-icon.png')}" alt="" loading="lazy" width="240" height="180">
            ${d.badge ? `<span class="glass-badge">${esc(d.badge)}</span>` : ''}
            <span class="glass-body">
                <span class="glass-name">${q ? mark(d.name, q) : esc(d.name)}</span>
                <span class="glass-cat">${esc(d.cat)}${d.portion ? ' · ' + esc(d.portion) : ''}</span>
                <span class="glass-price">${d.final < d.price ? `<s>৳${d.price}</s>` : ''}৳${d.final}</span>
            </span>
        </button>`;

    function render(q) {
        q = q.trim();
        if (!q) {
            hint.hidden = false;
            box.innerHTML = '';
            return;
        }
        hint.hidden = true;
        const found = find(q);
        if (found.length) {
            box.innerHTML = `<p class="search-label">${found.length} result${found.length > 1 ? 's' : ''}</p>
                <div class="search-grid">${found.map((d, i) => card(d, q, i)).join('')}</div>`;
        } else {
            box.innerHTML = `<p class="search-none">No exact match for “${esc(q)}”.<br><span>You might like these instead 👇</span></p>
                <div class="search-grid">${popular().map((d, i) => card(d, '', i)).join('')}</div>`;
        }
    }

    let timer = null;
    input.addEventListener('input', () => {
        clearTimeout(timer);
        timer = setTimeout(() => render(input.value), 90);
    });
    input.addEventListener('keydown', (e) => {
        if (e.key === 'Enter') {
            e.preventDefault();
            box.querySelector('.glass-card')?.click();
        }
    });
    search.querySelectorAll('[data-search-term]').forEach((btn) =>
        btn.addEventListener('click', () => {
            input.value = btn.textContent.trim();
            render(input.value);
        })
    );

    function searchUI(open) {
        search.classList.toggle('is-open', open);
        search.toggleAttribute('inert', !open);
        search.setAttribute('aria-hidden', String(!open));
        searchBtn.setAttribute('aria-expanded', String(open));
        root.classList.toggle('no-scroll', open);
        if (open) {
            render(input.value);
            lenis?.stop();
            input.focus();
        } else {
            lenis?.start();
            input.blur();
        }
    }

    searchBtn.addEventListener('click', () => {
        searchUI(true);
        openOverlay(() => searchUI(false));
    });
    search.querySelector('[data-search-close]').addEventListener('click', closeTop);
    search.addEventListener('click', (e) => {
        if (e.target === search) closeTop();
    });

    document.addEventListener('keydown', (e) => {
        const typing = /input|textarea/i.test(document.activeElement?.tagName || '');
        if (e.key === 'Escape' && search.classList.contains('is-open') && !document.querySelector('dialog[open]')) {
            closeTop();
        }
        if (!search.classList.contains('is-open') && !typing &&
            (e.key === '/' || (e.key.toLowerCase() === 'k' && (e.ctrlKey || e.metaKey)))) {
            e.preventDefault();
            searchBtn.click();
        }
    });
}


/* ---------- 12. Kebah AI Chat ---------- */
const chatPanel = document.getElementById('chat-panel');
const chatBtn = document.querySelector('[data-chat-open]');
let chatReady = false;

function chatUI(open) {
    chatPanel.classList.toggle('is-open', open);
    chatPanel.toggleAttribute('inert', !open);
    chatPanel.setAttribute('aria-hidden', String(!open));
    chatBtn.setAttribute('aria-expanded', String(open));
    root.classList.toggle('chat-open', open);
    root.classList.toggle('no-scroll', open && innerWidth < 768);
    if (open) lenis?.stop();
    else lenis?.start();
}

chatBtn?.addEventListener('click', async () => {
    if (!chatReady) {
        const { initChat } = await import('./chat.js');
        initChat(chatPanel);
        chatReady = true;
    }
    chatUI(true);
    openOverlay(() => chatUI(false));
    if (matchMedia('(pointer: fine)').matches) chatPanel.querySelector('input')?.focus();
});
chatPanel?.querySelector('[data-chat-close]')?.addEventListener('click', closeTop);
document.addEventListener('keydown', (e) => {
    if (e.key === 'Escape' && root.classList.contains('chat-open')) closeTop();
});

/* ---------- ১৩. ব্যাকগ্রাউন্ড মিউজিক: গানের তালিকা আর shuffle ---------- */
const music = document.getElementById('bg-music');
const musicBtn = document.querySelector('[data-music-toggle]');
const nextBtn = document.querySelector('[data-music-next]');

if (music && musicBtn) {
    const songs = JSON.parse(music.dataset.playlist || '[]');
    const shuffleOn = music.dataset.shuffle === '1';
    const target = Number(music.dataset.volume) || 0.35;
    const dock = musicBtn.closest('.music-dock');
    const OFF_KEY = 'kb-music-off';
    let order = [];
    let pos = 0;
    let errors = 0;
    let fadeTimer = null;

    // বাজানোর ক্রম তৈরি (shuffle হলে এলোমেলো, আগের শেষ গান দিয়ে শুরু হবে না)
    function makeOrder(avoid = -1) {
        order = songs.map((_, i) => i);
        if (shuffleOn) {
            for (let i = order.length - 1; i > 0; i--) {
                const j = Math.floor(Math.random() * (i + 1));
                [order[i], order[j]] = [order[j], order[i]];
            }
            if (order.length > 1 && order[0] === avoid) {
                [order[0], order[1]] = [order[1], order[0]];
            }
        }
        pos = 0;
    }

    function load() {
        const song = songs[order[pos]];
        music.src = song.src;
        musicBtn.title = '🎵 ' + song.title;
    }

    makeOrder();
    load();
    music.loop = songs.length === 1;

    const isOn = () => musicBtn.classList.contains('is-playing');

    function next() {
        const current = order[pos];
        pos++;
        if (pos >= order.length) makeOrder(current);
        load();
        if (isOn()) music.play().catch(() => {});
    }

    music.addEventListener('ended', next);
    music.addEventListener('playing', () => (errors = 0));
    // নষ্ট ফাইল হলে পরের গান
    music.addEventListener('error', () => {
        if (songs.length > 1 && ++errors < songs.length) next();
    });
    nextBtn?.addEventListener('click', next);

    const setUI = (playing) => {
        musicBtn.classList.toggle('is-playing', playing);
        dock?.classList.toggle('is-playing', playing);
        musicBtn.setAttribute('aria-pressed', String(playing));
        musicBtn.setAttribute('aria-label', playing ? 'Pause music' : 'Play music');
    };

    // ধীরে ধীরে শব্দ বাড়ানো বা কমানো
    const fade = (to, done) => {
        clearInterval(fadeTimer);
        const step = (to - music.volume) / 20;
        let n = 0;
        fadeTimer = setInterval(() => {
            n++;
            music.volume = Math.min(1, Math.max(0, music.volume + step));
            if (n >= 20) {
                clearInterval(fadeTimer);
                music.volume = to;
                done?.();
            }
        }, 40);
    };

    async function play() {
        try {
            music.volume = 0;
            await music.play();
            fade(target);
            setUI(true);
        } catch {
            setUI(false);
        }
    }

    function pause() {
        fade(0, () => music.pause());
        setUI(false);
    }

    musicBtn.addEventListener('click', () => {
        if (isOn()) {
            localStorage.setItem(OFF_KEY, '1');
            pause();
        } else {
            localStorage.removeItem(OFF_KEY);
            play();
        }
    });

    // আগে কেউ বন্ধ করে রাখলে সেটা মুছে ফেলা (এখন বন্ধের বাটন নেই)
    localStorage.removeItem(OFF_KEY);
    // ১. পেজ খুলতেই বাজানোর চেষ্টা (কিছু ব্রাউজার অনুমতি দেয়)
    play();
    // ২. অনুমতি না দিলে ভিজিটরের প্রথম ছোঁয়া, ট্যাপ, ক্লিক বা কী চাপার সাথে সাথে
    const events = ['pointerdown', 'pointerup', 'touchend', 'click', 'keydown'];
    const stopWaiting = () => events.forEach((t) => removeEventListener(t, start, true));
    function start() {
        if (isOn()) return stopWaiting();
        play().then(() => {
            if (isOn()) stopWaiting();
        });
    }

    /* ---------- ১৪. গ্যালারি: পুরো স্ক্রিনে ছবি ---------- */
    const lb = document.getElementById('lightbox');

    if (lb) {
        const photos = JSON.parse(lb.dataset.photos || '[]');
        const img = lb.querySelector('.lb-img');
        const cap = lb.querySelector('.lb-cap');
        const count = lb.querySelector('.lb-count');
        let index = 0;

        function show(i, dir = 0) {
            if (!photos.length) return;
            index = (i + photos.length) % photos.length;
            const photo = photos[index];
            img.src = photo.src;
            img.alt = photo.caption || 'Kebah photo';
            cap.textContent = photo.caption || '';
            cap.hidden = !photo.caption;
            count.textContent = `${index + 1} / ${photos.length}`;
            if (dir && !isLite) {
                img.animate(
                    [{ opacity: 0, transform: `translateX(${dir * 50}px)` }, { opacity: 1, transform: 'none' }],
                    { duration: 320, easing: 'cubic-bezier(.2,.9,.2,1)' }
                );
            }
            // পরের ছবি আগেই লোড করে রাখা
            const upcoming = photos[(index + 1) % photos.length];
            if (upcoming) new Image().src = upcoming.src;
        }

        function lbUI(open) {
            lb.classList.toggle('is-open', open);
            lb.toggleAttribute('inert', !open);
            lb.setAttribute('aria-hidden', String(!open));
            root.classList.toggle('no-scroll', open);
            if (open) lenis?.stop();
            else lenis?.start();
        }

        document.querySelectorAll('[data-lightbox]').forEach((button) =>
            button.addEventListener('click', () => {
                show(Number(button.dataset.lightbox));
                lbUI(true);
                openOverlay(() => lbUI(false));
            })
        );

        lb.querySelector('[data-lb-close]').addEventListener('click', closeTop);
        lb.querySelector('[data-lb-prev]').addEventListener('click', () => show(index - 1, -1));
        lb.querySelector('[data-lb-next]').addEventListener('click', () => show(index + 1, 1));
        lb.addEventListener('click', (e) => {
            if (e.target === lb) closeTop();
        });

        document.addEventListener('keydown', (e) => {
            if (!lb.classList.contains('is-open')) return;
            if (e.key === 'Escape') closeTop();
            if (e.key === 'ArrowRight') show(index + 1, 1);
            if (e.key === 'ArrowLeft') show(index - 1, -1);
        });

        // ফোনে সোয়াইপ
        let startX = null;
        lb.addEventListener('touchstart', (e) => (startX = e.touches[0].clientX), { passive: true });
        lb.addEventListener('touchend', (e) => {
            if (startX === null) return;
            const dx = e.changedTouches[0].clientX - startX;
            startX = null;
            if (Math.abs(dx) > 50) show(index + (dx < 0 ? 1 : -1), dx < 0 ? 1 : -1);
        }, { passive: true });
    }
    events.forEach((t) => addEventListener(t, start, true));

    // অন্য ট্যাবে গেলে থামবে, ফিরে এলে আবার বাজবে
    document.addEventListener('visibilitychange', () => {
        if (document.hidden) {
            if (!music.paused) music.pause();
        } else if (isOn()) {
            music.play().catch(() => {});
        }
    });
}
