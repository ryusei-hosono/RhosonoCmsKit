export default class RhosonoRailSliderPlugin extends window.PluginBaseClass {
    static options = {
        loop: false,
        peek: true,
        peekFade: true,
        step: 'card',
        drag: true,
        dotLabelTemplate: 'Go to position %index% of %total%',
    };

    init() {
        this.track = this.el.querySelector('[data-rhosono-rail-track]');
        if (!this.track) {
            return;
        }

        this.prevBtn = this.el.querySelector('[data-rhosono-rail-prev]');
        this.nextBtn = this.el.querySelector('[data-rhosono-rail-next]');
        this.dotsContainer = this.el.querySelector('[data-rhosono-rail-dots]');
        this.slides = [
            ...this.track.querySelectorAll('[data-rhosono-rail-slide]'),
        ];
        this.snapStops = [0];
        this.rafId = null;
        this.peekObserver = null;
        this.resizeObserver = null;
        this.pointerActive = false;
        this.isDragging = false;
        this.pointerStartX = 0;
        this.pointerStartScrollLeft = 0;
        this.suppressClickUntil = 0;
        this.reducedMotion = window.matchMedia(
            '(prefers-reduced-motion: reduce)'
        ).matches;

        this.onScrollBound = this.scheduleUpdate.bind(this);
        this.onRefreshBound = this.handleRefresh.bind(this);
        this.onPrevClickBound = () => this.scrollByDirection(-1);
        this.onNextClickBound = () => this.scrollByDirection(1);
        this.onDotsClickBound = this.handleDotsClick.bind(this);
        this.onKeyDownBound = this.handleKeyDown.bind(this);
        this.onFocusInBound = this.handleFocusIn.bind(this);
        this.onStepEventBound = (event) => {
            const direction = Number(event?.detail?.direction ?? 0);
            if (direction !== 0) {
                this.scrollByDirection(direction > 0 ? 1 : -1);
            }
        };
        this.onPointerDownBound = this.handlePointerDown.bind(this);
        this.onPointerMoveBound = this.handlePointerMove.bind(this);
        this.onPointerUpBound = this.handlePointerUp.bind(this);
        this.onClickCaptureBound = this.handleClickCapture.bind(this);
        this.onDragStartBound = this.handleDragStart.bind(this);

        if (this.prevBtn) {
            this.prevBtn.addEventListener('click', this.onPrevClickBound);
        }

        if (this.nextBtn) {
            this.nextBtn.addEventListener('click', this.onNextClickBound);
        }

        if (this.dotsContainer) {
            this.dotsContainer.addEventListener('click', this.onDotsClickBound);
        }

        this.track.addEventListener('scroll', this.onScrollBound, {
            passive: true,
        });
        this.track.addEventListener('keydown', this.onKeyDownBound);
        this.track.addEventListener('focusin', this.onFocusInBound);
        this.el.addEventListener('rhosono:rail-refresh', this.onRefreshBound);
        this.el.addEventListener('rhosono:rail-step', this.onStepEventBound);

        if (this.options.drag) {
            this.track.classList.add('is-draggable');
            this.track.addEventListener('pointerdown', this.onPointerDownBound);
            this.track.addEventListener('click', this.onClickCaptureBound, {
                capture: true,
            });
            this.track.addEventListener('dragstart', this.onDragStartBound);
        }

        if (typeof ResizeObserver === 'function') {
            this.resizeObserver = new ResizeObserver(() =>
                this.handleRefresh()
            );
            this.resizeObserver.observe(this.track);
        }

        this.renderDots();
        this.bindPeekObserver();
        this.updatePeekState();
        this.updateControls();
    }

    destroy() {
        if (!this.track) {
            return;
        }

        if (this.rafId !== null) {
            window.cancelAnimationFrame(this.rafId);
            this.rafId = null;
        }

        if (this.prevBtn) {
            this.prevBtn.removeEventListener('click', this.onPrevClickBound);
        }

        if (this.nextBtn) {
            this.nextBtn.removeEventListener('click', this.onNextClickBound);
        }

        if (this.dotsContainer) {
            this.dotsContainer.removeEventListener(
                'click',
                this.onDotsClickBound
            );
        }

        this.detachDragWindowListeners();
        this.pointerActive = false;
        this.isDragging = false;

        this.track.removeEventListener('scroll', this.onScrollBound);
        this.track.removeEventListener('keydown', this.onKeyDownBound);
        this.track.removeEventListener('focusin', this.onFocusInBound);
        this.track.removeEventListener('pointerdown', this.onPointerDownBound);
        this.track.removeEventListener('click', this.onClickCaptureBound, true);
        this.track.removeEventListener('dragstart', this.onDragStartBound);
        this.track.classList.remove('is-draggable', 'is-dragging');

        this.el.removeEventListener(
            'rhosono:rail-refresh',
            this.onRefreshBound
        );
        this.el.removeEventListener('rhosono:rail-step', this.onStepEventBound);

        if (this.resizeObserver) {
            this.resizeObserver.disconnect();
            this.resizeObserver = null;
        }

        this.disconnectPeekObserver();
    }

    scheduleUpdate() {
        if (this.rafId !== null) {
            return;
        }

        this.rafId = window.requestAnimationFrame(() => {
            this.rafId = null;
            if (!this.track) {
                return;
            }
            this.updateControls();
        });
    }

    handleRefresh() {
        this.slides = [
            ...this.track.querySelectorAll('[data-rhosono-rail-slide]'),
        ];
        this.renderDots();
        this.bindPeekObserver();
        this.updatePeekState();
        this.updateControls();
    }

    handleKeyDown(event) {
        const target = event.target;
        if (
            target instanceof HTMLElement &&
            target.closest('input, textarea, select, [contenteditable="true"]')
        ) {
            return;
        }

        const rtl = this.isRtl();
        if (event.key === 'ArrowLeft') {
            event.preventDefault();
            this.scrollByDirection(rtl ? 1 : -1);
        } else if (event.key === 'ArrowRight') {
            event.preventDefault();
            this.scrollByDirection(rtl ? -1 : 1);
        } else if (event.key === 'Home') {
            event.preventDefault();
            this.scrollToLogical(0);
        } else if (event.key === 'End') {
            event.preventDefault();
            const { maxScroll } = this.getLogicalScroll();
            this.scrollToLogical(maxScroll);
        }
    }

    handleFocusIn(event) {
        const target = event.target;
        if (
            !(target instanceof HTMLElement) ||
            typeof target.matches !== 'function'
        ) {
            return;
        }

        try {
            if (!target.matches(':focus-visible')) {
                return;
            }
        } catch {
            return;
        }

        target.scrollIntoView({
            inline: 'nearest',
            block: 'nearest',
        });
        this.scheduleUpdate();
    }

    handleDotsClick(event) {
        const target = event.target;
        if (!(target instanceof HTMLElement)) {
            return;
        }

        const dot = target.closest('.rhosono-rail-dot');
        if (!dot || !this.dotsContainer || !this.dotsContainer.contains(dot)) {
            return;
        }

        const idx = Number(dot.getAttribute('data-stop-index'));
        if (Number.isInteger(idx) && idx >= 0 && idx < this.snapStops.length) {
            this.scrollToLogical(this.snapStops[idx]);
        }
    }

    handlePointerDown(event) {
        if (
            !this.options.drag ||
            event.pointerType !== 'mouse' ||
            event.button !== 0
        ) {
            return;
        }

        const target = event.target;
        if (
            target instanceof Element &&
            target.closest(
                'button, input, textarea, select, label, [role="button"]'
            )
        ) {
            return;
        }

        this.pointerActive = true;
        this.isDragging = false;
        this.pointerStartX = event.clientX;
        this.pointerStartScrollLeft = this.track.scrollLeft;

        window.addEventListener('pointermove', this.onPointerMoveBound);
        window.addEventListener('pointerup', this.onPointerUpBound);
        window.addEventListener('pointercancel', this.onPointerUpBound);
    }

    handlePointerMove(event) {
        if (!this.pointerActive) {
            return;
        }

        const deltaX = event.clientX - this.pointerStartX;
        if (!this.isDragging && Math.abs(deltaX) > 6) {
            this.isDragging = true;
            this.track.classList.add('is-dragging');
        }

        if (this.isDragging) {
            this.track.scrollLeft = this.pointerStartScrollLeft - deltaX;
        }
    }

    handlePointerUp() {
        if (!this.pointerActive) {
            return;
        }

        this.detachDragWindowListeners();
        this.pointerActive = false;
        this.track.classList.remove('is-dragging');

        if (this.isDragging) {
            this.suppressClickUntil = Date.now() + 120;
            this.isDragging = false;
        }
    }

    detachDragWindowListeners() {
        window.removeEventListener('pointermove', this.onPointerMoveBound);
        window.removeEventListener('pointerup', this.onPointerUpBound);
        window.removeEventListener('pointercancel', this.onPointerUpBound);
    }

    handleClickCapture(event) {
        if (Date.now() < this.suppressClickUntil) {
            event.preventDefault();
            event.stopPropagation();
        }
    }

    handleDragStart(event) {
        if (this.options.drag) {
            event.preventDefault();
        }
    }

    isRtl() {
        return window.getComputedStyle(this.track).direction === 'rtl';
    }

    getGap() {
        const styles = window.getComputedStyle(this.track);
        return parseFloat(styles.columnGap || styles.gap || '0') || 0;
    }

    getCardPitch() {
        if (this.slides.length >= 2) {
            const pitch = Math.abs(
                this.slides[1].offsetLeft - this.slides[0].offsetLeft
            );
            if (pitch > 0) {
                return pitch;
            }
        }

        if (this.slides.length === 1) {
            const rect = this.slides[0].getBoundingClientRect();
            const gap = this.getGap();
            if (rect.width > 0) {
                return Math.round(rect.width + gap);
            }
        }

        return 0;
    }

    getPageStepSize() {
        const pitch = this.getCardPitch();
        if (pitch <= 0) {
            return 0;
        }

        const gap = this.getGap();
        const visibleCards = Math.max(
            1,
            Math.floor((this.track.clientWidth + gap) / pitch)
        );
        return visibleCards * pitch;
    }

    getStepSize() {
        if (this.options.step === 'card') {
            const pitch = this.getCardPitch();
            if (pitch > 0) {
                return pitch;
            }
        } else if (this.options.step === 'page') {
            const pageStep = this.getPageStepSize();
            if (pageStep > 0) {
                return pageStep;
            }
        }

        return Math.max(200, Math.round(this.track.clientWidth * 0.8));
    }

    getLogicalScroll() {
        const maxScroll = Math.max(
            0,
            this.track.scrollWidth - this.track.clientWidth
        );
        if (maxScroll === 0) {
            return { maxScroll: 0, pos: 0 };
        }

        const raw = this.track.scrollLeft;
        const pos = this.isRtl() ? Math.abs(raw) : raw;

        return {
            maxScroll,
            pos: Math.max(0, Math.min(maxScroll, pos)),
        };
    }

    scrollToLogical(logicalPos) {
        const maxScroll = Math.max(
            0,
            this.track.scrollWidth - this.track.clientWidth
        );
        const clamped = Math.max(0, Math.min(maxScroll, logicalPos));
        const left = this.isRtl() && clamped !== 0 ? -clamped : clamped;

        this.track.scrollTo({
            left,
            behavior: this.reducedMotion ? 'auto' : 'smooth',
        });
    }

    scrollByDirection(direction) {
        const { maxScroll, pos } = this.getLogicalScroll();
        const step = this.getStepSize();
        let target = pos + direction * step;

        if (this.options.loop && maxScroll > 0) {
            if (direction > 0 && pos >= maxScroll - 4) {
                target = 0;
            } else if (direction < 0 && pos <= 4) {
                target = maxScroll;
            }
        }

        this.scrollToLogical(target);
    }

    computeSnapStops() {
        const { maxScroll } = this.getLogicalScroll();
        if (maxScroll <= 4) {
            return [0];
        }

        const step = this.getPageStepSize() || this.track.clientWidth;
        const stops = [0];

        if (step > 0) {
            let next = step;
            while (next < maxScroll - 4) {
                stops.push(next);
                next += step;
            }
        }

        const last = stops[stops.length - 1];
        if (maxScroll - last > 4) {
            stops.push(maxScroll);
        }

        return stops;
    }

    renderDots() {
        this.snapStops = this.computeSnapStops();

        if (!this.dotsContainer) {
            return;
        }

        this.dotsContainer.innerHTML = '';

        if (this.snapStops.length <= 1) {
            return;
        }

        const total = this.snapStops.length;
        const template =
            this.options.dotLabelTemplate ||
            'Go to position %index% of %total%';

        this.snapStops.forEach((_stop, i) => {
            const dot = document.createElement('button');
            dot.type = 'button';
            dot.className = 'rhosono-rail-dot';
            dot.setAttribute('data-stop-index', String(i));
            dot.setAttribute(
                'aria-label',
                template
                    .replace('%index%', String(i + 1))
                    .replace('%total%', String(total))
            );
            this.dotsContainer.appendChild(dot);
        });
    }

    updateControls() {
        const { maxScroll, pos } = this.getLogicalScroll();
        const prevDisabled = !this.options.loop && pos <= 2;
        const nextDisabled = !this.options.loop && pos >= maxScroll - 2;

        if (this.prevBtn) {
            this.prevBtn.disabled = prevDisabled;
        }

        if (this.nextBtn) {
            this.nextBtn.disabled = nextDisabled;
        }

        this.el.dispatchEvent(
            new CustomEvent('rhosono:rail-state', {
                bubbles: true,
                detail: { prevDisabled, nextDisabled },
            })
        );

        if (this.dotsContainer) {
            const dots = [
                ...this.dotsContainer.querySelectorAll('.rhosono-rail-dot'),
            ];
            let activeIndex = 0;

            if (dots.length > 0 && pos >= maxScroll - 4) {
                activeIndex = dots.length - 1;
            } else {
                let bestDist = Infinity;
                this.snapStops.forEach((stop, idx) => {
                    const dist = Math.abs(pos - stop);
                    if (dist < bestDist) {
                        bestDist = dist;
                        activeIndex = idx;
                    }
                });
            }

            dots.forEach((dot, idx) => {
                const isActive = idx === activeIndex;
                dot.classList.toggle('is-active', isActive);
                if (isActive) {
                    dot.setAttribute('aria-current', 'true');
                } else {
                    dot.removeAttribute('aria-current');
                }
            });
        }

        if (!this.peekObserver) {
            this.updatePeekState();
        }
    }

    bindPeekObserver() {
        this.disconnectPeekObserver();

        if (!this.options.peek || !this.options.peekFade) {
            this.slides.forEach((slide) => slide.classList.remove('is-peek'));
            return;
        }

        if (typeof IntersectionObserver !== 'function') {
            return;
        }

        this.peekObserver = new IntersectionObserver(
            (entries) => {
                entries.forEach((entry) => {
                    entry.target.classList.toggle(
                        'is-peek',
                        entry.intersectionRatio < 0.92
                    );
                });
            },
            {
                root: this.track,
                threshold: [0, 0.92, 1],
            }
        );

        this.slides.forEach((slide) => this.peekObserver.observe(slide));
    }

    disconnectPeekObserver() {
        if (this.peekObserver) {
            this.peekObserver.disconnect();
            this.peekObserver = null;
        }
    }

    updatePeekState() {
        if (!this.options.peek || !this.options.peekFade) {
            this.slides.forEach((slide) => slide.classList.remove('is-peek'));
            return;
        }

        const trackRect = this.track.getBoundingClientRect();
        if (trackRect.width <= 0) {
            return;
        }

        this.slides.forEach((slide) => {
            const rect = slide.getBoundingClientRect();
            const isPeek =
                rect.right > trackRect.right + 4 ||
                rect.left < trackRect.left - 4;
            slide.classList.toggle('is-peek', isPeek);
        });
    }
}
