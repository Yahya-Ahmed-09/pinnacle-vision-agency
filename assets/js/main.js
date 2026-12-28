/*
 * All scripts of the website. Every init function looks for its own elements
 * and does nothing on pages that do not have them.
 */

/* Theme: runs right away in <head>, so the page never flashes in the wrong colours */
(function () {
    const root = document.documentElement;
    let theme = null;

    try { theme = localStorage.getItem('theme'); } catch { /* storage blocked */ }
    if (!theme) theme = root.dataset.defaultTheme;
    if (theme !== 'light' && theme !== 'dark') theme = matchMedia('(prefers-color-scheme: dark)').matches ? 'dark' : 'light';

    root.dataset.theme = theme;
    root.classList.add('js');
})();


/* ------------------------------------------------------------------ */

/* Helpers */
const reducedMotion = matchMedia('(prefers-reduced-motion: reduce)').matches;

const clamp = (value, min = 0, max = 1) => Math.min(max, Math.max(min, value));

/** Position of value between from and to, as 0..1. */
const progress = (value, from, to) => clamp((value - from) / (to - from));

/** Run update once per frame at most while the page scrolls or resizes. */
function onScroll(update) {
    let queued = false;
    const request = () => {
        if (queued) return;
        queued = true;
        requestAnimationFrame(() => { queued = false; update(); });
    };

    addEventListener('scroll', request, { passive: true });
    addEventListener('resize', request);
    update();
}

/** Call callback(true/false) when the element enters or leaves the screen. */
function onVisible(element, callback, options) {
    const observer = new IntersectionObserver(([entry]) => callback(entry.isIntersecting), options);
    observer.observe(element);
}

/** requestAnimationFrame loop that only runs while the element is on screen. */
function loopWhileVisible(element, frame) {
    let id = 0;
    let last = 0;
    const tick = (now) => {
        frame(Math.min((now - last) / 1000, 0.05));
        last = now;
        id = requestAnimationFrame(tick);
    };

    onVisible(element, (visible) => {
        cancelAnimationFrame(id);
        if (!visible) return;
        last = performance.now();
        id = requestAnimationFrame(tick);
    });
}


/* ------------------------------------------------------------------ */

/* Theme button and mobile menu */

function initHeader() {
    const root = document.documentElement;
    const toggle = document.querySelector('.theme-toggle');

    const showState = () => {
        const dark = root.dataset.theme === 'dark';
        toggle.setAttribute('aria-pressed', dark);
        toggle.setAttribute('aria-label', `Switch to ${dark ? 'light' : 'dark'} mode`);
    };
    showState();

    toggle.addEventListener('click', () => {
        root.dataset.theme = root.dataset.theme === 'dark' ? 'light' : 'dark';
        try { localStorage.setItem('theme', root.dataset.theme); } catch { /* storage blocked */ }
        showState();
    });

    const menu = document.querySelector('.mobile-menu');
    const openButton = document.querySelector('.site-header .burger');

    openButton.addEventListener('click', () => {
        menu.showModal();
        openButton.setAttribute('aria-expanded', 'true');
        document.body.style.overflow = 'hidden';
    });
    menu.querySelector('.burger').addEventListener('click', () => menu.close());
    menu.addEventListener('close', () => {
        openButton.setAttribute('aria-expanded', 'false');
        document.body.style.overflow = '';
    });

    // Do not leave the menu open when the desktop navigation appears.
    matchMedia('(min-width: 1200px)').addEventListener('change', (event) => event.matches && menu.close());
}


/* ------------------------------------------------------------------ */

/*
 * Services mega menu: opens when the mouse rests on "Services", with the arrow
 * button, or with the down arrow key on the link. Escape, a click outside or
 * leaving with the mouse or keyboard closes it.
 */
function initMegaMenu() {
    document.querySelectorAll('[data-mega]').forEach((item) => {
        const link = item.querySelector(':scope > a');
        const toggle = item.querySelector('.mega-toggle');
        let timer = 0;

        const set = (open) => {
            clearTimeout(timer);
            item.classList.toggle('is-open', open);
            toggle.setAttribute('aria-expanded', open);
            toggle.setAttribute('aria-label', open ? 'Hide all services' : 'Show all services');
        };
        const later = (open, delay) => {
            clearTimeout(timer);
            timer = setTimeout(() => set(open), delay);
        };

        item.addEventListener('pointerenter', (event) => { if (event.pointerType === 'mouse') later(true, 90); });
        item.addEventListener('pointerleave', (event) => { if (event.pointerType === 'mouse') later(false, 240); });
        toggle.addEventListener('click', () => set(!item.classList.contains('is-open')));

        link.addEventListener('keydown', (event) => {
            if (event.key !== 'ArrowDown') return;
            event.preventDefault();
            set(true);
            item.querySelector('.mega-card')?.focus();
        });
        item.addEventListener('keydown', (event) => {
            if (event.key !== 'Escape' || !item.classList.contains('is-open')) return;
            set(false);
            toggle.focus();
        });
        item.addEventListener('focusout', (event) => { if (!item.contains(event.relatedTarget)) set(false); });
        document.addEventListener('click', (event) => { if (!item.contains(event.target)) set(false); });
    });
}


/* ------------------------------------------------------------------ */

/* Adds .is-visible when elements scroll into view (styles in base.css) */

function initReveal() {
    document.querySelectorAll('[data-split]').forEach((title) => {
        title.querySelectorAll('.split').forEach((part, index) => part.style.setProperty('--index', index));
    });

    const observer = new IntersectionObserver((entries) => {
        for (const entry of entries) {
            if (!entry.isIntersecting) continue;
            entry.target.classList.add('is-visible');
            observer.unobserve(entry.target);
        }
    }, { rootMargin: '0px 0px -8% 0px' });

    document.querySelectorAll('[data-reveal], [data-split]').forEach((element) => observer.observe(element));
}


/* ------------------------------------------------------------------ */

/*
 * Custom cursor for mouse users: a ring that wraps around links and buttons,
 * and turns into an orange disc on elements with data-cursor="Label".
 */
const RING = 36;
const DISC = 86;
const PADDING = 7;

function initCursor() {
    if (reducedMotion || !matchMedia('(hover: hover) and (pointer: fine)').matches) return;

    const cursor = document.createElement('div');
    cursor.className = 'cursor';
    cursor.setAttribute('aria-hidden', 'true');
    cursor.innerHTML = '<div class="cursor-ring"></div><div class="cursor-dot"></div><span class="cursor-label"></span>';
    const [ring, dot, label] = cursor.children;
    document.documentElement.classList.add('has-cursor');

    const mouse = { x: 0, y: 0 };
    const box = { x: 0, y: 0, width: RING, height: RING };
    let target = null;
    let running = false;

    function goal() {
        const disc = target?.closest('[data-cursor]');
        const size = disc ? DISC : RING;
        const link = !disc && target?.closest('a, button, summary');
        const rect = link && link.getBoundingClientRect();
        const snap = rect && rect.height < 90 && rect.width < 700;

        cursor.classList.toggle('is-disc', Boolean(disc));
        cursor.classList.toggle('has-label', Boolean(disc?.dataset.cursor));
        cursor.classList.toggle('is-snapped', Boolean(snap));
        label.textContent = disc?.dataset.cursor ?? '';

        return snap
            ? { x: rect.left + rect.width / 2, y: rect.top + rect.height / 2, width: rect.width + PADDING * 2, height: rect.height + PADDING * 2 }
            : { ...mouse, width: size, height: size };
    }

    function frame() {
        const next = goal();
        let distance = 0;

        for (const key in box) {
            const step = next[key] - box[key];
            box[key] += step * 0.25;
            distance += Math.abs(step);
        }
        ring.style.width = `${box.width}px`;
        ring.style.height = `${box.height}px`;
        ring.style.transform = `translate(${box.x - box.width / 2}px, ${box.y - box.height / 2}px)`;
        dot.style.transform = `translate(${mouse.x}px, ${mouse.y}px)`;
        label.style.transform = `translate(${box.x}px, ${box.y}px) translate(-50%, -50%)`;

        running = distance > 0.1;
        if (running) requestAnimationFrame(frame);
    }

    function start() {
        // An open <dialog> covers everything outside it, so the cursor moves into it.
        const parent = document.querySelector('dialog[open]') ?? document.body;
        if (cursor.parentNode !== parent) parent.append(cursor);
        if (running) return;
        running = true;
        requestAnimationFrame(frame);
    }

    addEventListener('pointermove', (event) => {
        if (event.pointerType === 'touch') return;
        if (!cursor.classList.contains('is-visible')) {
            Object.assign(box, { x: event.clientX, y: event.clientY });
            cursor.classList.add('is-visible');
        }
        mouse.x = event.clientX;
        mouse.y = event.clientY;
        target = event.target;
        start();
    }, { passive: true });

    addEventListener('scroll', () => {
        if (!cursor.classList.contains('is-visible')) return;
        target = document.elementFromPoint(mouse.x, mouse.y);
        start();
    }, { passive: true });

    document.documentElement.addEventListener('pointerleave', () => cursor.classList.remove('is-visible'));
}


/* ------------------------------------------------------------------ */

/* Text that starts as random characters and settles from left to right */
const CHARACTERS = 'ABCDEFGHIJKLMNOPQRSTUVWXYZ0123456789#%*+=<>';
const DURATION = 900;

function initScramble() {
    if (reducedMotion) return;

    document.querySelectorAll('[data-scramble]').forEach((element) => {
        const text = element.textContent;
        let frame = 0;

        const play = () => {
            cancelAnimationFrame(frame);
            const start = performance.now();
            const tick = (now) => {
                const settled = Math.floor(((now - start) / DURATION) * text.length);
                const noise = Array.from(text.slice(settled), () => CHARACTERS[Math.floor(Math.random() * CHARACTERS.length)]);
                element.textContent = text.slice(0, settled) + noise.join('');
                if (settled < text.length) frame = requestAnimationFrame(tick);
            };
            frame = requestAnimationFrame(tick);
        };

        let played = false;
        onVisible(element, (visible) => {
            if (visible && !played) play();
            played ||= visible;
        });
        element.addEventListener('pointerenter', play);
    });
}


/* ------------------------------------------------------------------ */

/* Home hero: the photo window opens to full screen while the title slides apart. Also runs the clock. */
function initHero() {
    const hero = document.querySelector('[data-hero]');
    if (!hero) return;

    const windowElement = hero.querySelector('.hero-window');
    const photo = hero.querySelector('.hero-photo');
    const notes = windowElement.querySelector('.hero-notes');

    onScroll(() => {
        const rect = hero.getBoundingClientRect();
        const scrolled = progress(-rect.top, 0, rect.height - innerHeight);
        const open = progress(scrolled, 0, 0.85);
        const closed = 1 - open;

        windowElement.style.clipPath = `inset(${33 * closed}% ${36 * closed}% round ${6 * closed}px)`;
        photo.style.transform = `scale(${1 + 0.35 * closed})`;
        notes.style.opacity = progress(scrolled, 0.6, 0.85);
        hero.style.setProperty('--title-shift', 55 * open);
        hero.style.setProperty('--title-opacity', 1 - progress(scrolled, 0.5, 0.9));
    });

    hero.querySelectorAll('[data-clock]').forEach((clock) => {
        const format = new Intl.DateTimeFormat('en-GB', { timeZone: clock.dataset.clock, timeStyle: 'medium' });
        const show = () => { clock.textContent = format.format(new Date()); };
        show();
        setInterval(show, 1000);
    });
}


/* ------------------------------------------------------------------ */

/* Case study cover: slowly zooms out as it scrolls past */
function initParallax() {
    if (reducedMotion) return;

    document.querySelectorAll('[data-parallax]').forEach((cover) => {
        const image = cover.querySelector('img');

        onScroll(() => {
            const { top, height } = cover.getBoundingClientRect();
            image.style.transform = `scale(${1.15 - 0.15 * progress(-top, -innerHeight, height)})`;
        });
    });
}


/* ------------------------------------------------------------------ */

/* Home "Selected work": the hovered or focused panel widens */

function initWorkRow() {
    const panels = document.querySelectorAll('[data-work-row] .work-panel');

    panels.forEach((panel) => {
        const activate = () => panels.forEach((other) => other.classList.toggle('is-active', other === panel));
        panel.addEventListener('pointerenter', (event) => event.pointerType === 'mouse' && activate());
        panel.addEventListener('focus', activate);
    });
}


/* ------------------------------------------------------------------ */

/*
 * 3D wheel of services. The section is taller than the screen: scrolling through
 * it turns the wheel. Dragging, clicking and arrow keys turn it by hand.
 */
const ANGLE = 22; // degrees between two items

function initWheel() {
    document.querySelectorAll('[data-wheel]').forEach((wheel) => {
        const list = wheel.querySelector('.wheel-list');
        const drum = wheel.querySelector('.wheel-drum');
        const items = [...wheel.querySelectorAll('.wheel-item')];
        const previews = [...wheel.querySelectorAll('.wheel-preview')];
        const counter = wheel.querySelector('[data-wheel-current]');
        const sticky = wheel.querySelector('.wheel-sticky');
        const last = items.length - 1;

        let goal = 0;       // where the wheel is heading, in items
        let position = 0;   // where it is now
        let active = 0;

        function draw() {
            const itemHeight = items[0].offsetHeight;
            const radius = itemHeight / 2 / Math.tan((ANGLE / 2) * Math.PI / 180);

            drum.style.transform = `translateZ(${-radius}px)`;
            items.forEach((item, index) => {
                const angle = (position - index) * ANGLE;
                item.style.transform = `rotateX(${angle}deg) translateZ(${radius}px)`;
                item.style.opacity = Math.max(0, Math.cos(clamp(Math.abs(angle), 0, 90) * Math.PI / 180)) ** 1.6;
            });
        }

        function select(index) {
            if (index === active) return;
            active = index;
            items.forEach((item, i) => item.setAttribute('aria-selected', i === index));
            previews.forEach((preview, i) => preview.classList.toggle('is-active', i === index));
            counter.textContent = String(index + 1).padStart(2, '0');
            list.setAttribute('aria-activedescendant', items[index].id);
        }

        const turnTo = (value) => {
            goal = clamp(value, 0, last);
            select(Math.round(goal));
        };

        let scrollIndex = 0;
        onScroll(() => {
            const top = parseFloat(getComputedStyle(sticky).top);
            const start = top - wheel.getBoundingClientRect().top;
            const next = progress(start, 0, wheel.offsetHeight - sticky.offsetHeight) * last;
            // A manual turn stays until the page scrolls again.
            if (Math.abs(next - scrollIndex) > 0.01) turnTo(Math.round(next));
            scrollIndex = next;
        });

        draw();
        loopWhileVisible(list, (seconds) => {
            const step = goal - position;
            if (Math.abs(step) < 0.0005) {
                if (step) { position = goal; draw(); }
                return;
            }
            position += reducedMotion ? step : step * (1 - Math.exp(-9 * seconds));
            draw();
        });
        addEventListener('resize', draw);

        list.addEventListener('keydown', (event) => {
            const moves = { ArrowDown: active + 1, ArrowUp: active - 1, Home: 0, End: last };
            if (!(event.key in moves)) return;
            event.preventDefault();
            turnTo(moves[event.key]);
        });

        let drag = null;
        list.addEventListener('pointerdown', (event) => {
            if (event.button !== 0) return;
            drag = { y: event.clientY, goal, moved: false };
        });
        addEventListener('pointermove', (event) => {
            if (!drag) return;
            const distance = drag.y - event.clientY;
            drag.moved ||= Math.abs(distance) > 5;
            if (drag.moved) turnTo(drag.goal + distance / items[0].offsetHeight);
        });
        const stop = () => {
            if (drag?.moved) turnTo(Math.round(goal));
            // Cleared after the click event, which must not fire a second turn.
            setTimeout(() => { drag = null; });
        };
        addEventListener('pointerup', stop);
        addEventListener('pointercancel', stop);

        items.forEach((item, index) => {
            item.addEventListener('click', () => { if (!drag?.moved) turnTo(index); });
        });
    });
}


/* ------------------------------------------------------------------ */

/* Client names: always moving, faster and in the scroll direction while the page scrolls */
const SPEED = 70; // pixels per second

function initMarquee() {
    if (reducedMotion) return;

    document.querySelectorAll('[data-marquee]').forEach((marquee) => {
        const track = marquee.querySelector('.marquee-track');
        const group = marquee.querySelector('.marquee-group');
        let offset = 0;
        let boost = 0;
        let direction = 1;
        let lastScroll = scrollY;

        loopWhileVisible(marquee, (seconds) => {
            const velocity = (scrollY - lastScroll) / Math.max(seconds, 0.001);
            lastScroll = scrollY;
            if (Math.abs(velocity) > 20) direction = Math.sign(velocity);
            boost += (clamp(Math.abs(velocity) / 400, 0, 5) - boost) * 0.08;

            const width = group.offsetWidth;
            offset = (((offset + direction * SPEED * (1 + boost) * seconds) % width) + width) % width;
            track.style.transform = `translateX(${-offset}px)`;
        });
    });
}


/* ------------------------------------------------------------------ */

/* Photos pop up along the path of the cursor and fade out */
const SPACING = 90; // pixels between two photos

function initImageTrail() {
    if (reducedMotion) return;

    document.querySelectorAll('[data-trail]').forEach((area) => {
        const sources = JSON.parse(area.dataset.trail);
        let last = null;
        let count = 0;

        area.addEventListener('pointerenter', () => { last = null; });
        area.addEventListener('pointermove', (event) => {
            const rect = area.getBoundingClientRect();
            const point = { x: event.clientX - rect.left, y: event.clientY - rect.top };
            if (last && Math.hypot(point.x - last.x, point.y - last.y) < SPACING) return;
            last = point;
            addPhoto(point);
        });

        function addPhoto({ x, y }) {
            const photo = new Image();
            photo.src = sources[count++ % sources.length];
            photo.alt = '';
            area.append(photo);

            const place = `translate(${x}px, ${y}px) rotate(${Math.random() * 16 - 8}deg)`;
            photo.animate([
                { transform: `${place} scale(0.4)`, opacity: 0, easing: 'cubic-bezier(0.22, 1, 0.36, 1)' },
                { transform: `${place} scale(1)`, opacity: 1, offset: 0.25 },
                { transform: `${place} scale(1)`, opacity: 1, offset: 0.7, easing: 'ease-in' },
                { transform: `${place} scale(0.8)`, opacity: 0 },
            ], { duration: 1500, fill: 'both' }).finished.then(() => photo.remove());
        }
    });
}


/* ------------------------------------------------------------------ */

/* Smooth height for <details>. Without JavaScript they still open and close. */
function initAccordion() {
    if (reducedMotion) return;

    document.querySelectorAll('.accordion details').forEach((details) => {
        const summary = details.querySelector('summary');
        let animation = null;

        summary.addEventListener('click', (event) => {
            event.preventDefault();
            const opening = !details.open || details.classList.contains('is-closing');
            const from = details.offsetHeight;

            animation?.cancel();
            details.classList.toggle('is-closing', !opening);
            details.open = true;
            const to = opening ? details.offsetHeight : summary.offsetHeight;

            animation = details.animate(
                { height: [`${from}px`, `${to}px`] },
                { duration: 450, easing: 'cubic-bezier(0.22, 1, 0.36, 1)' },
            );
            animation.onfinish = () => {
                details.open = opening;
                details.classList.remove('is-closing');
            };
        });
    });
}


/* ------------------------------------------------------------------ */

/* Package tabs on the Services page: one tab per service, arrow keys move between tabs */
function initPackages() {
    document.querySelectorAll('[data-packages]').forEach((box) => {
        const tabs = [...box.querySelectorAll('[role="tab"]')];
        const panels = [...box.querySelectorAll('[role="tabpanel"]')];

        const show = (index, focus = false) => {
            tabs.forEach((tab, i) => {
                const active = i === index;
                tab.setAttribute('aria-selected', active);
                tab.tabIndex = active ? 0 : -1;
                panels[i].classList.toggle('is-active', active);
            });
            if (focus) tabs[index].focus();
        };

        tabs.forEach((tab, index) => {
            tab.addEventListener('click', () => show(index));
            tab.addEventListener('keydown', (event) => {
                const moves = { ArrowRight: index + 1, ArrowLeft: index - 1, Home: 0, End: tabs.length - 1 };
                if (!(event.key in moves)) return;
                event.preventDefault();
                show((moves[event.key] + tabs.length) % tabs.length, true);
            });
        });
    });
}


/* ------------------------------------------------------------------ */

/*
 * ID badges hanging from a strap. The badge is a pendulum on an elastic strap:
 * drag it, throw it, and it swings back. Enter or a double click flips it.
 */
const GRAVITY = 2600;
const STRETCH = 170;  // how strongly the strap pulls back when stretched
const FRICTION = 2.6;

function initLanyards() {
    document.querySelectorAll('[data-lanyard]').forEach((lanyard) => {
        const badge = lanyard.querySelector('.badge');
        const [shadow, strap] = lanyard.querySelectorAll('.lanyard-strap path');
        const restLength = Number(lanyard.dataset.length);
        const length = restLength - GRAVITY / STRETCH; // the badge's weight stretches the strap to restLength

        const position = { x: 0, y: restLength }; // top of the badge, measured from the strap's anchor
        const velocity = { x: 0, y: 0 };
        let tilt = 0;
        let grab = null;

        function step(seconds) {
            if (grab) return;
            const distance = Math.hypot(position.x, position.y) || 1;
            const pull = distance > length ? STRETCH * (distance - length) : 0;

            velocity.x += (-(position.x / distance) * pull - velocity.x * FRICTION) * seconds;
            velocity.y += (GRAVITY - (position.y / distance) * pull - velocity.y * FRICTION * 2) * seconds;
            position.x += velocity.x * seconds;
            position.y += velocity.y * seconds;
        }

        function draw() {
            const anchor = lanyard.clientWidth / 2;
            const x = anchor + position.x;
            const { y } = position;
            const slack = Math.max(0, length - Math.hypot(position.x, y));
            const path = `M${anchor},0 Q${anchor + position.x * 0.35 + slack * 0.4},${y * 0.5 + slack * 0.5} ${x},${y}`;

            strap.setAttribute('d', path);
            shadow.setAttribute('d', path);
            badge.style.transform = `translate(${x - badge.offsetWidth / 2}px, ${y - 6}px) rotate(${tilt}deg)`;
            badge.style.setProperty('--shine', `${50 + tilt * 2}%`);
        }

        draw();
        addEventListener('resize', draw);

        loopWhileVisible(lanyard, (seconds) => {
            const still = !grab && Math.abs(tilt) < 0.01 && Math.abs(position.x) < 0.05 && Math.hypot(velocity.x, velocity.y) < 0.5;
            if (still) return;
            for (let i = 0; i < 4; i++) step(seconds / 4);
            const lean = clamp(-Math.atan2(position.x, Math.max(position.y, 60)) * 180 / Math.PI, -50, 50);
            tilt += (lean - tilt) * 0.2;
            draw();
        });

        badge.addEventListener('pointerdown', (event) => {
            if (reducedMotion || event.button !== 0) return;
            badge.setPointerCapture(event.pointerId);
            grab = { x: event.clientX - position.x, y: event.clientY - position.y, time: event.timeStamp };
            velocity.x = velocity.y = 0;
        });
        badge.addEventListener('pointermove', (event) => {
            if (!grab) return;
            const x = clamp(event.clientX - grab.x, -320, 320);
            const y = clamp(event.clientY - grab.y, 20, 420);
            const seconds = Math.max((event.timeStamp - grab.time) / 1000, 0.004);

            velocity.x = velocity.x * 0.6 + clamp((x - position.x) / seconds, -3000, 3000) * 0.4;
            velocity.y = velocity.y * 0.6 + clamp((y - position.y) / seconds, -3000, 3000) * 0.4;
            Object.assign(position, { x, y });
            grab.time = event.timeStamp;
        });
        const release = (event) => {
            if (!grab) return;
            // Held still before letting go: drop it, do not throw it.
            if (event.timeStamp - grab.time > 80) velocity.x = velocity.y = 0;
            grab = null;
        };
        badge.addEventListener('pointerup', release);
        badge.addEventListener('pointercancel', release);

        const flip = () => badge.classList.toggle('is-flipped');
        badge.addEventListener('dblclick', flip);
        badge.addEventListener('keydown', (event) => {
            if (event.key !== 'Enter' && event.key !== ' ') return;
            event.preventDefault();
            flip();
        });
    });
}


/* ------------------------------------------------------------------ */

/* Prevents sending the contact form twice. The form itself is handled by contact.php. */

function initContactForm() {
    const form = document.querySelector('.contact-form');

    form?.addEventListener('submit', () => {
        const button = form.querySelector('.submit');
        button.disabled = true;
        button.firstElementChild.textContent = 'Sending…';
    });
}


/* ------------------------------------------------------------------ */

/* Footer: the brand name always fills the full width, whatever its length */
function initFooterWordmark() {
    const svg = document.querySelector('.footer-wordmark');
    // The last letter also has negative spacing after it (-0.06 of 16), which is added back.
    const fit = () => svg.setAttribute('viewBox', `0 0 ${svg.querySelector('text').getComputedTextLength() + 0.96} 16`);
    fit();
    document.fonts.ready.then(fit);
}


/* ------------------------------------------------------------------ */

document.addEventListener('DOMContentLoaded', () => {
    initHeader();
    initMegaMenu();
    initReveal();
    initCursor();
    initScramble();
    initHero();
    initParallax();
    initWorkRow();
    initWheel();
    initMarquee();
    initImageTrail();
    initAccordion();
    initPackages();
    initLanyards();
    initContactForm();
    initFooterWordmark();
});
