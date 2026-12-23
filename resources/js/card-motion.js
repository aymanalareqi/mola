const motion = window.matchMedia('(prefers-reduced-motion: reduce)');

function countUp(number, delay) {
    const label = number.textContent;
    const start = performance.now() + delay;
    number.setAttribute('aria-label', label);

    function tick(now) {
        const progress = Math.min(1, Math.max(0, (now - start) / 900));
        if (motion.matches || progress === 1) {
            number.textContent = label;
            number.removeAttribute('aria-label');
            return;
        }

        number.textContent = String(Math.floor(Number(label) * (1 - (1 - progress) ** 3))).padStart(2, '0');
        requestAnimationFrame(tick);
    }

    tick(performance.now());
}

function observeCards(items) {
    let observer;
    const pending = new Set(items);

    function connect() {
        observer?.disconnect();
        // Percentage root margins resolve against width, so use viewport pixels.
        observer = new IntersectionObserver(entries => {
            const delays = new Map();
            for (const { target, isIntersecting, boundingClientRect } of entries) {
                // A fast scroll can skip the entire observation area.
                if ((!isIntersecting && boundingClientRect.top > 0) || !pending.delete(target)) continue;
                observer.unobserve(target);
                target.classList.remove('card-pending');

                if (boundingClientRect.top <= 0 || target.matches(':focus-within') || motion.matches) continue;

                const group = target.parentElement;
                const delay = delays.get(group) ?? 0;
                delays.set(group, Math.min(420, delay + 140));
                target.style.setProperty('--reveal-delay', delay + 'ms');
                target.classList.add('card-entering');
                target.addEventListener('animationend', () => {
                    target.classList.remove('card-entering');
                    target.style.removeProperty('--reveal-delay');
                }, { once: true });
                const number = target.querySelector('[data-home-count]');
                if (number) countUp(number, delay);
            }
            if (!pending.size) stop();
        }, { rootMargin: '0px 0px -' + Math.round(innerHeight * 0.35) + 'px 0px' });

        pending.forEach(item => observer.observe(item));
    }

    function stop() {
        observer.disconnect();
        pending.forEach(item => item.classList.remove('card-pending'));
        window.removeEventListener('resize', connect);
        motion.removeEventListener('change', stop);
    }

    pending.forEach(item => item.classList.add('card-pending'));
    connect();
    window.addEventListener('resize', connect);
    motion.addEventListener('change', stop);
}

const items = document.querySelectorAll('#main-content [data-card-reveal]');
if (items.length && !motion.matches && window.IntersectionObserver) {
    observeCards(items);
}
