// This file is part of Moodle - http://moodle.org/
//
// Moodle is free software: you can redistribute it and/or modify
// it under the terms of the GNU General Public License as published by
// the Free Software Foundation, either version 3 of the License, or
// (at your option) any later version.
//
// Moodle is distributed in the hope that it will be useful,
// but WITHOUT ANY WARRANTY; without even the implied warranty of
// MERCHANTABILITY or FITNESS FOR A PARTICULAR PURPOSE.  See the
// GNU General Public License for more details.
//
// You should have received a copy of the GNU General Public License
// along with Moodle.  If not, see <http://www.gnu.org/licenses/>.

/**
 * Behaviour of the interactive Pro blocks on the live page: slideshow, carousel, tabs, countdown, image comparison.
 *
 * Every block works without this module (first slide shown, first tab open, server-rendered countdown);
 * the module adds navigation, autoplay, keyboard support and live updates.
 *
 * @module     local_retani_pro/interactive
 * @copyright  2026 Okeowo Aderemi
 * @license    http://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */

const reducedMotion = () => window.matchMedia('(prefers-reduced-motion: reduce)').matches;

/**
 * Autoplay that pauses on hover, focus and when the page is hidden.
 *
 * @param {HTMLElement} root
 * @param {Function} step
 */
const autoplay = (root, step) => {
    const interval = parseInt(root.dataset.interval, 10) || 6000;
    if (root.dataset.autoplay !== '1' || reducedMotion()) {
        return;
    }
    let paused = false;
    const pause = () => {
        paused = true;
    };
    const resume = () => {
        paused = false;
    };
    root.addEventListener('mouseenter', pause);
    root.addEventListener('mouseleave', resume);
    root.addEventListener('focusin', pause);
    root.addEventListener('focusout', resume);
    window.setInterval(() => {
        if (!paused && !document.hidden) {
            step();
        }
    }, interval);
};

/**
 * Slideshow: a scroll-snap track with arrows, dots and autoplay.
 *
 * @param {HTMLElement} root
 */
const slideshow = (root) => {
    const track = root.querySelector('[data-region="track"]');
    const slides = [...track.children];
    const dots = [...root.querySelectorAll('[data-action="go"]')];
    if (slides.length < 2) {
        return;
    }
    let current = 0;
    const go = (index) => {
        current = (index + slides.length) % slides.length;
        track.scrollTo({left: slides[current].offsetLeft, behavior: reducedMotion() ? 'auto' : 'smooth'});
    };
    const sync = () => {
        const index = Math.round(track.scrollLeft / Math.max(1, track.clientWidth));
        current = Math.min(slides.length - 1, Math.max(0, index));
        dots.forEach((dot, i) => dot.toggleAttribute('aria-current', i === current));
    };
    track.addEventListener('scroll', () => window.requestAnimationFrame(sync), {passive: true});
    root.addEventListener('click', (e) => {
        const button = e.target.closest('[data-action]');
        if (!button) {
            return;
        }
        if (button.dataset.action === 'prev') {
            go(current - 1);
        } else if (button.dataset.action === 'next') {
            go(current + 1);
        } else if (button.dataset.action === 'go') {
            go(parseInt(button.dataset.index, 10));
        }
    });
    root.addEventListener('keydown', (e) => {
        if (e.key === 'ArrowLeft') {
            go(current - 1);
        } else if (e.key === 'ArrowRight') {
            go(current + 1);
        }
    });
    autoplay(root, () => go(current + 1));
};

/**
 * Carousel: scroll the track by one card.
 *
 * @param {HTMLElement} root
 */
const carousel = (root) => {
    const track = root.querySelector('[data-region="track"]');
    const by = (dir) => {
        const card = track.firstElementChild;
        const width = card ? card.getBoundingClientRect().width + 16 : track.clientWidth;
        const atEnd = track.scrollLeft + track.clientWidth >= track.scrollWidth - 4;
        const left = dir > 0 && atEnd ? 0 : track.scrollLeft + dir * width;
        track.scrollTo({left, behavior: reducedMotion() ? 'auto' : 'smooth'});
    };
    root.addEventListener('click', (e) => {
        const button = e.target.closest('[data-action]');
        if (button) {
            by(button.dataset.action === 'prev' ? -1 : 1);
        }
    });
    autoplay(root, () => by(1));
};

/**
 * Tabs, with arrow key navigation (WAI-ARIA tabs pattern).
 *
 * @param {HTMLElement} root
 */
const tabs = (root) => {
    const list = [...root.querySelectorAll('[role="tab"]')];
    const select = (tab, focus) => {
        list.forEach((t) => {
            const on = t === tab;
            t.setAttribute('aria-selected', on ? 'true' : 'false');
            t.tabIndex = on ? 0 : -1;
            document.getElementById(t.getAttribute('aria-controls')).hidden = !on;
        });
        if (focus) {
            tab.focus();
        }
    };
    root.addEventListener('click', (e) => {
        const tab = e.target.closest('[role="tab"]');
        if (tab) {
            select(tab, false);
        }
    });
    root.querySelector('[role="tablist"]').addEventListener('keydown', (e) => {
        const i = list.indexOf(document.activeElement);
        if (i < 0) {
            return;
        }
        const moves = {ArrowRight: i + 1, ArrowLeft: i - 1, Home: 0, End: list.length - 1};
        if (e.key in moves) {
            e.preventDefault();
            select(list[(moves[e.key] + list.length) % list.length], true);
        }
    });
};

/**
 * Countdown: update every second until the target time.
 *
 * @param {HTMLElement} root
 */
const countdown = (root) => {
    const target = parseInt(root.dataset.target, 10);
    if (!target) {
        return;
    }
    const parts = root.querySelector('[data-region="parts"]');
    const ended = root.querySelector('[data-region="ended"]');
    const units = {};
    root.querySelectorAll('[data-unit]').forEach((el) => {
        units[el.dataset.unit] = el;
    });
    const pad = (n) => String(n).padStart(2, '0');
    const tick = () => {
        const left = Math.max(0, Math.floor((target - Date.now()) / 1000));
        units.days.textContent = pad(Math.floor(left / 86400));
        units.hours.textContent = pad(Math.floor((left % 86400) / 3600));
        units.minutes.textContent = pad(Math.floor((left % 3600) / 60));
        units.seconds.textContent = pad(left % 60);
        if (!left) {
            parts.hidden = true;
            ended.hidden = false;
            return false;
        }
        return true;
    };
    if (tick()) {
        const timer = window.setInterval(() => {
            if (!tick()) {
                window.clearInterval(timer);
            }
        }, 1000);
    }
};

/**
 * Image comparison: the range input moves the split.
 *
 * @param {HTMLElement} root
 */
const compare = (root) => {
    const range = root.querySelector('input[type="range"]');
    const update = () => root.style.setProperty('--rpb-split', `${range.value}%`);
    range.addEventListener('input', update);
    update();
};

const behaviours = {slideshow, carousel, tabs, countdown, compare};

/**
 * Start every interactive block on the page that has not been started yet.
 */
export const init = () => {
    document.querySelectorAll('[data-rpb-pro]:not([data-rpb-ready])').forEach((root) => {
        root.dataset.rpbReady = '1';
        const start = behaviours[root.dataset.rpbPro];
        if (start) {
            try {
                start(root);
            } catch (e) {
                window.console.error(e);
            }
        }
    });
};
