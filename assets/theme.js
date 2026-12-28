document.querySelectorAll('.orma-menu-toggle').forEach((toggle) => {
    const navigation = toggle.closest('nav');
    const setExpanded = (expanded) => {
        toggle.setAttribute('aria-expanded', String(expanded));
        toggle.setAttribute('aria-label', expanded ? 'Закрыть меню' : 'Открыть меню');
    };
    toggle.addEventListener('click', () => setExpanded(toggle.getAttribute('aria-expanded') !== 'true'));
    document.addEventListener('click', (event) => {
        if (!navigation.contains(event.target) || event.target.closest('.orma-menu-items a')) setExpanded(false);
    });
    navigation.addEventListener('keydown', (event) => {
        if (event.key === 'Escape' && toggle.getAttribute('aria-expanded') === 'true') {
            setExpanded(false);
            toggle.focus();
        }
    });
});
document.querySelectorAll('.orma-filters').forEach((filters) => {
    const layout = filters.closest('.orma-layout');
    const buttons = [...filters.querySelectorAll('button[data-filter]')];
    const cards = [...layout.querySelectorAll('[data-category]')];
    filters.addEventListener('click', (event) => {
        const control = event.target.closest('button[data-filter]');
        if (!control) return;
        const category = control.dataset.filter;
        layout.classList.toggle('orma-filtered', category !== 'all');
        buttons.forEach((button) => button.setAttribute('aria-pressed', String(button === control)));
        cards.forEach((card) => {
            card.hidden = category !== 'all' && !card.dataset.category.split(' ').includes(category);
        });
    });
});
document.querySelectorAll('.orma-portfolio').forEach((portfolio) => {
    const cards = [...portfolio.querySelectorAll('.orma-portfolio-tab')];
    const activate = (card) => cards.forEach((item) => item.setAttribute('aria-pressed', String(item === card)));
    cards.forEach((card) => {
        card.addEventListener('pointerenter', (event) => {
            if (event.pointerType !== 'touch') activate(card);
        });
        card.addEventListener('focus', () => activate(card));
        card.addEventListener('click', () => activate(card));
        card.addEventListener('keydown', (event) => {
            const direction = { ArrowRight: 1, ArrowLeft: -1 }[event.key];
            if (!direction) return;
            event.preventDefault();
            cards[(cards.indexOf(card) + direction + cards.length) % cards.length].focus();
        });
    });
});

// Fallback for browsers without native details height transitions.
if (!CSS.supports('selector(details::details-content)') || !CSS.supports('interpolate-size: allow-keywords')) {
    const running = new WeakMap();
    const reduced = matchMedia('(prefers-reduced-motion: reduce)');

    function slideDetails(item, expand) {
        const style = getComputedStyle(item);
        const duration = parseFloat(style.getPropertyValue('--disclosure-duration')) || 440;
        const easing = style.getPropertyValue('--disclosure-ease').trim() || 'ease-in-out';
        const start = item.getBoundingClientRect().height;
        const previous = running.get(item);
        if (previous && previous.animation.playState !== 'finished') {
            previous.expand = expand;
            item.classList.toggle('is-collapsing', !expand);
            previous.animation.reverse();
            return;
        }
        previous?.animation.cancel();
        const group = previous?.group ?? item.getAttribute('name');
        // Keep the outgoing answer visible until it has finished collapsing.
        if (group) item.removeAttribute('name');
        item.open = expand;
        const end = item.getBoundingClientRect().height;
        item.open = true;
        item.classList.toggle('is-collapsing', !expand);
        const animation = item.animate([
            { height: start + 'px', overflow: 'hidden' },
            { height: end + 'px', overflow: 'hidden' }
        ], { duration, easing, fill: 'both' });
        running.set(item, { animation, expand, group });
        animation.onfinish = () => {
            if (running.get(item)?.animation !== animation) return;
            item.open = running.get(item).expand;
            item.classList.remove('is-collapsing');
            animation.cancel();
            if (group) item.setAttribute('name', group);
            running.delete(item);
        };
    }

    document.addEventListener('click', event => {
        const summary = event.target.closest('details > summary');
        if (!summary || event.defaultPrevented || reduced.matches || event.target.closest('a,button,input,select,textarea')) return;
        const item = summary.parentElement;
        const state = running.get(item);
        const expand = !(state?.expand ?? item.open);
        const group = state?.group ?? item.getAttribute('name');
        event.preventDefault();
        if (expand && group) {
            document.querySelectorAll('details[open]').forEach(other => {
                const active = running.get(other);
                if (other !== item && (active?.group ?? other.getAttribute('name')) === group && active?.expand !== false) {
                    slideDetails(other, false);
                }
            });
        }
        slideDetails(item, expand);
    });
}

// Native swipe and scroll snap on the mobile home; desktop accordion stays intact.
document.querySelectorAll('.orma-home .orma-portfolio, .orma-home .v2-articles').forEach((track) => {
    const slides = [...track.children];
    if (slides.length < 2) return;
    const mobile = matchMedia('(max-width: 600px)');
    const projects = track.classList.contains('orma-portfolio');
    const controls = document.createElement('div');
    controls.className = 'v2-carousel-controls';
    const dots = document.createElement('div');
    dots.className = 'v2-carousel-dots';
    const arrows = document.createElement('div');
    arrows.className = 'v2-carousel-arrows';
    const previous = document.createElement('button');
    const next = document.createElement('button');
    [previous, next].forEach((button, index) => {
        button.type = 'button';
        button.className = 'v2-carousel-arrow';
        button.textContent = index ? '→' : '←';
        button.setAttribute('aria-label', index ? 'Следующая карточка' : 'Предыдущая карточка');
        arrows.append(button);
    });
    let current = 0;
    const position = (slide) => slide.getBoundingClientRect().left - track.getBoundingClientRect().left + track.scrollLeft;
    const go = (index) => {
        const target = Math.max(0, Math.min(slides.length - 1, index));
        track.scrollTo({ left: position(slides[target]), behavior: matchMedia('(prefers-reduced-motion: reduce)').matches ? 'instant' : 'smooth' });
    };
    const indicators = slides.map((slide, index) => {
        const dot = document.createElement('button');
        dot.type = 'button';
        dot.className = 'v2-carousel-dot';
        dot.setAttribute('aria-label', `Показать карточку ${index + 1} из ${slides.length}`);
        dot.addEventListener('click', () => go(index));
        dots.append(dot);
        return dot;
    });
    const update = () => {
        if (!mobile.matches) return;
        const maxScroll = track.scrollWidth - track.clientWidth;
        current = track.scrollLeft >= maxScroll - 2 ? slides.length - 1 : slides.reduce((closest, slide, index) =>
            Math.abs(position(slide) - track.scrollLeft) < Math.abs(position(slides[closest]) - track.scrollLeft) ? index : closest, 0);
        indicators.forEach((dot, index) => dot.setAttribute('aria-current', String(index === current)));
        previous.disabled = current === 0;
        next.disabled = current === slides.length - 1;
        if (projects) slides.forEach((slide, index) => slide.setAttribute('aria-pressed', String(index === current)));
    };
    previous.addEventListener('click', () => go(current - 1));
    next.addEventListener('click', () => go(current + 1));
    controls.append(dots, arrows);
    track.after(controls);
    track.addEventListener('scroll', update, { passive: true });
    track.addEventListener('keydown', (event) => {
        if (!mobile.matches || event.target !== track || !['ArrowLeft', 'ArrowRight'].includes(event.key)) return;
        event.preventDefault();
        go(current + (event.key === 'ArrowRight' ? 1 : -1));
    });
    const configure = () => {
        if (mobile.matches) {
            track.setAttribute('tabindex', '0');
            track.setAttribute('aria-label', projects ? 'Карусель проектов' : 'Карусель статей');
            track.scrollTo({ left: 0, behavior: 'instant' });
        } else {
            track.removeAttribute('tabindex');
            track.removeAttribute('aria-label');
        }
        update();
    };
    mobile.addEventListener('change', configure);
    window.addEventListener('resize', update, { passive: true });
    configure();
});

document.querySelectorAll('.ed-reading').forEach(section => {
    const track = section.querySelector('.ed-posts');
    section.querySelectorAll('button').forEach((button, index) => {
        button.addEventListener('click', () => {
            const next = index === 1;
            const distance = track.children[1].offsetLeft - track.children[0].offsetLeft;
            const end = track.scrollWidth - track.clientWidth;
            if (end < 2) {
                if (next) track.append(track.firstElementChild);
                else track.prepend(track.lastElementChild);
                return;
            }
            let left = track.scrollLeft + (next ? distance : -distance);
            if (next && track.scrollLeft >= end - 1) left = 0;
            if (!next && track.scrollLeft <= 1) left = end;
            track.scrollTo({left, behavior: matchMedia('(prefers-reduced-motion: reduce)').matches ? 'auto' : 'smooth'});
        });
    });
});

const serviceSteps = document.querySelector('.directions #orma-process ol');
if (serviceSteps && 'IntersectionObserver' in window && !matchMedia('(prefers-reduced-motion: reduce)').matches) {
    const observer = new IntersectionObserver(([entry]) => {
        if (!entry.isIntersecting) return;
        serviceSteps.classList.add('is-visible');
        observer.disconnect();
    }, {threshold: 0.15});
    observer.observe(serviceSteps);
}

const maxContact = document.getElementById('orma-max');
if (maxContact && navigator.clipboard?.writeText) {
    const phone = maxContact.querySelector('input');
    const copy = maxContact.querySelector('button');
    copy.hidden = false;
    copy.addEventListener('click', async () => {
        try {
            await navigator.clipboard.writeText(phone.value);
            copy.textContent = 'Номер скопирован';
        } catch {
            phone.select();
            copy.textContent = 'Скопируйте выделенный номер';
        }
    });
}
