<div id="intro" class="intro" aria-hidden="true">
    <div class="intro-shards"></div>
    <img src="/images/logo.png" alt="" class="intro-logo" width="1745" height="796" fetchpriority="high">
</div>
<noscript><style>.intro { display: none; }</style></noscript>

<script>
    (function () {
        var d = document.documentElement, el = document.getElementById('intro');

        function done() {
            d.classList.add('intro-done');
            d.classList.remove('no-scroll');
            if (el) el.remove();
        }

        // Skip intro if already seen in this session or in older browsers
        var seen = false;
        try { seen = sessionStorage.getItem('kb-intro'); sessionStorage.setItem('kb-intro', '1'); } catch (e) {}
        if (location.search.indexOf('intro') === -1 && (seen || !el.animate)) { done(); return; }

        d.classList.add('no-scroll');
        var logo = el.querySelector('.intro-logo');
        var box = el.querySelector('.intro-shards');

        if (matchMedia('(prefers-reduced-motion: reduce)').matches) {
            logo.style.opacity = 1;
            el.animate([{ opacity: 1 }, { opacity: 0 }], { duration: 400, delay: 700, fill: 'forwards' }).onfinish = done;
            return;
        }

        // Create flame-shaped shards
        var W = innerWidth, H = innerHeight;
        var small = W < 768 || d.classList.contains('lite');
        var cols = small ? 3 : 6, rows = small ? 5 : 4;
        var cw = W / cols, ch = H / rows, size = Math.max(cw, ch) * 1.9;
        var colors = ['#0b0b0b', '#0b0b0b', '#160b08', '#e2231a', '#0b0b0b', '#f7841f'];
        var shards = [];

        for (var r = 0; r < rows; r++) {
            for (var c = 0; c < cols; c++) {
                var s = document.createElement('i');
                var x = (c + 0.5) * cw, y = (r + 0.5) * ch;
                var rot = Math.round(Math.random() * 60 - 30);
                s.style.cssText = 'width:' + size + 'px;height:' + size + 'px;left:' + (x - size / 2) + 'px;top:' + (y - size / 2) +
                    'px;background:' + colors[(r * cols + c) % colors.length] + ';transform:rotate(' + rot + 'deg)';
                s._rot = rot;
                s._dist = Math.hypot(x - W / 2, y - H / 2) / Math.hypot(W / 2, H / 2);
                box.appendChild(s);
                shards.push(s);
            }
        }

        // 1. Logo bounces in
        logo.animate([
            { transform: 'scale(.6)', opacity: 0 },
            { transform: 'scale(1.06)', opacity: 1, offset: 0.7 },
            { transform: 'scale(1)', opacity: 1 }
        ], { duration: 900, easing: 'cubic-bezier(.2,.9,.2,1)', fill: 'forwards' });

        // 2. Screen shatters into pieces
        var timer = setTimeout(shatter, 1600);
        el.addEventListener('click', function () { clearTimeout(timer); shatter(true); }, { once: true });

        var started = false;
        function shatter(fast) {
            if (started) return;
            started = true;
            box.style.visibility = 'visible';
            el.style.background = 'transparent';
            var dur = fast ? 300 : 900;

            shards.forEach(function (s) {
                var end = s._rot + (s._rot > 0 ? 50 : -50);
                s.animate([
                    { transform: 'rotate(' + s._rot + 'deg) scale(1)' },
                    { transform: 'rotate(' + end + 'deg) scale(0)' }
                ], { duration: dur, delay: fast ? 0 : s._dist * 450, easing: 'cubic-bezier(.7,0,.3,1)', fill: 'forwards' });
            });

            logo.animate([
                { transform: 'scale(1)', opacity: 1 },
                { transform: 'scale(.5)', opacity: 0 }
            ], { duration: dur * 0.7, easing: 'ease-in', fill: 'forwards' });

            // 3. Hero text begins to animate in
            d.classList.add('intro-done');
            setTimeout(done, dur + (fast ? 0 : 470));
        }
    })();
</script>
