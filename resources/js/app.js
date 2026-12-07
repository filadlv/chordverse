import './bootstrap';

function copyChord() {
    const box = document.getElementById('chordText');

    if (!box) {
        return;
    }

    const text = box.innerText;
    const done = () => {
        const btn = document.getElementById('copyBtn');

        if (!btn) {
            return;
        }

        btn.innerText = 'Tersalin ✓';
        setTimeout(() => btn.innerText = 'Copy Chord', 1500);
    };

    if (navigator.clipboard && window.isSecureContext) {
        navigator.clipboard.writeText(text).then(done).catch(() => fallbackCopy(text, done));
    } else {
        fallbackCopy(text, done);
    }
}

function fallbackCopy(text, done) {
    const textarea = document.createElement('textarea');
    textarea.value = text;
    textarea.setAttribute('readonly', '');
    textarea.style.position = 'fixed';
    textarea.style.top = '-1000px';
    document.body.appendChild(textarea);
    textarea.select();
    document.execCommand('copy');
    document.body.removeChild(textarea);
    done();
}

let autoScrollTimer = null;
let autoScrollLastTime = 0;
let autoScrollCarry = 0;
let previousScrollBehavior = null;

function getScroller() {
    return document.scrollingElement || document.documentElement;
}

function toggleAutoScroll() {
    if (autoScrollTimer) {
        stopAutoScroll();
        return;
    }

    const select = document.getElementById('autoScrollSpeed');
    const button = document.getElementById('autoScrollBtn');
    const speed = Number(select ? select.value : 80); // piksel per detik
    const scroller = getScroller();
    const maxScroll = Math.max(
        scroller.scrollHeight,
        document.body ? document.body.scrollHeight : 0
    ) - window.innerHeight;

    if (!speed || speed <= 0 || maxScroll <= 0) {
        return;
    }

    const reduceMotion = window.matchMedia('(prefers-reduced-motion: reduce)').matches;

    if (reduceMotion) {
        scroller.scrollTop = maxScroll;
        return;
    }

    // Bootstrap memakai scroll-behavior: smooth. Paksa instan agar penambahan
    // scrollTop tiap tick tidak saling membatalkan animasi.
    previousScrollBehavior = scroller.style.scrollBehavior;
    scroller.style.scrollBehavior = 'auto';

    if (button) {
        button.innerText = '⏸ Berhenti';
        button.setAttribute('aria-pressed', 'true');
    }

    autoScrollCarry = 0;
    autoScrollLastTime = performance.now();

    autoScrollTimer = setInterval(() => {
        const now = performance.now();
        const delta = Math.min((now - autoScrollLastTime) / 1000, 0.5);
        autoScrollLastTime = now;

        autoScrollCarry += speed * delta;
        const pixels = Math.floor(autoScrollCarry);

        if (pixels > 0) {
            scroller.scrollTop += pixels;
            autoScrollCarry -= pixels;
        }

        if (scroller.scrollTop >= maxScroll - 1) {
            stopAutoScroll();
        }
    }, 50);
}

function stopAutoScroll() {
    if (autoScrollTimer) {
        clearInterval(autoScrollTimer);
    }

    autoScrollTimer = null;
    autoScrollCarry = 0;

    const scroller = getScroller();

    if (previousScrollBehavior !== null) {
        scroller.style.scrollBehavior = previousScrollBehavior;
        previousScrollBehavior = null;
    }

    const btn = document.getElementById('autoScrollBtn');

    if (btn) {
        btn.innerText = '▶ Auto Scroll';
        btn.setAttribute('aria-pressed', 'false');
    }
}

// Hentikan auto scroll saat pengguna menggulir sendiri atau menekan Escape.
['wheel', 'touchstart'].forEach((eventName) => {
    window.addEventListener(eventName, () => {
        if (autoScrollTimer) {
            stopAutoScroll();
        }
    }, { passive: true });
});

document.addEventListener('keydown', (event) => {
    if (event.key === 'Escape' && autoScrollTimer) {
        stopAutoScroll();
    }
});

// Dipakai oleh atribut onclick pada view detail lagu.
window.copyChord = copyChord;
window.toggleAutoScroll = toggleAutoScroll;
window.stopAutoScroll = stopAutoScroll;
