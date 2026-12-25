export default class RhosonoRailSliderPlugin extends window.PluginBaseClass {
    static options = {
        loop: false,
        peek: true,
        peekFade: true,
        step: 'card',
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
        this.reducedMotion = window.matchMedia(
            '(prefers-reduced-motion: reduce)'
        ).matches;

        this.onScrollBound = this.updateControls.bind(this);
        this.onRefreshBound = this.handleRefresh.bind(this);
        this.onPrevClickBound = () => this.scrollByDirection(-1);
        this.onNextClickBound = () => this.scrollByDirection(1);
        this.onKeyDownBound = this.handleKeyDown.bind(this);
        this.onFocusInBound = this.handleFocusIn.bind(this);
        this.onStepEventBound = (event) => {
            const direction = Number(event?.detail?.direction ?? 0);
            if (direction !== 0) {
                this.scrollByDirection(direction > 0 ? 1 : -1);
            }
        };

        if (this.prevBtn) {
            this.prevBtn.addEventListener('click', this.onPrevClickBound);
        }

        if (this.nextBtn) {
            this.nextBtn.addEventListener('click', this.onNextClickBound);
        }

        this.track.addEventListener('scroll', this.onScrollBound, {
            passive: true,
        });
        this.track.addEventListener('keydown', this.onKeyDownBound);
        this.track.addEventListener('focusin', this.onFocusInBound);
        this.el.addEventListener('rhosono:rail-refresh', this.onRefreshBound);
        this.el.addEventListener('rhosono:rail-step', this.onStepEventBound);

        if (typeof ResizeObserver === 'function') {
            this.resizeObserver = new ResizeObserver(() =>
                this.handleRefresh()
            );
            this.resizeObserver.observe(this.track);
        }

        this.renderDots();
        this.updateControls();
    }

    destroy() {
        if (!this.track) {
            return;
        }

        if (this.prevBtn) {
            this.prevBtn.removeEventListener('click', this.onPrevClickBound);
        }

        if (this.nextBtn) {
            this.nextBtn.removeEventListener('click', this.onNextClickBound);
        }

        this.track.removeEventListener('scroll', this.onScrollBound);
        this.track.removeEventListener('keydown', this.onKeyDownBound);
        this.track.removeEventListener('focusin', this.onFocusInBound);
        this.el.removeEventListener(
            'rhosono:rail-refresh',
            this.onRefreshBound
        );
        this.el.removeEventListener('rhosono:rail-step', this.onStepEventBound);

        if (this.resizeObserver) {
            this.resizeObserver.disconnect();
            this.resizeObserver = null;
        }
    }

    handleRefresh() {
        this.slides = [
            ...this.track.querySelectorAll('[data-rhosono-rail-slide]'),
        ];
        this.renderDots();
        this.updateControls();
    }

    handleKeyDown(event) {
        if (event.key === 'ArrowLeft') {
            event.preventDefault();
            this.scrollByDirection(-1);
        } else if (event.key === 'ArrowRight') {
            event.preventDefault();
            this.scrollByDirection(1);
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
    }

    getStepSize() {
        if (this.options.step === 'card' && this.slides.length >= 2) {
            const pitch = this.slides[1].offsetLeft - this.slides[0].offsetLeft;
            if (pitch > 0) {
                return pitch;
            }
        }

        if (this.options.step === 'card' && this.slides.length === 1) {
            const rect = this.slides[0].getBoundingClientRect();
            const styles = window.getComputedStyle(this.track);
            const gap = parseFloat(styles.columnGap || styles.gap || '0') || 0;
            if (rect.width > 0) {
                return Math.round(rect.width + gap);
            }
        }

        return Math.max(200, Math.round(this.track.clientWidth * 0.8));
    }

    scrollByDirection(direction) {
        const maxScroll = Math.max(
            0,
            this.track.scrollWidth - this.track.clientWidth
        );
        const step = this.getStepSize();
        let target = this.track.scrollLeft + direction * step;

        if (this.options.loop && maxScroll > 0) {
            if (direction > 0 && this.track.scrollLeft >= maxScroll - 4) {
                target = 0;
            } else if (direction < 0 && this.track.scrollLeft <= 4) {
                target = maxScroll;
            }
        }

        this.track.scrollTo({
            left: Math.max(0, Math.min(maxScroll, target)),
            behavior: this.reducedMotion ? 'auto' : 'smooth',
        });
    }

    renderDots() {
        if (!this.dotsContainer) {
            return;
        }

        const pageCount = Math.max(
            1,
            Math.ceil(
                this.track.scrollWidth / Math.max(1, this.track.clientWidth)
            )
        );
        this.dotsContainer.innerHTML = '';

        if (pageCount <= 1) {
            return;
        }

        for (let i = 0; i < pageCount; i += 1) {
            const dot = document.createElement('button');
            dot.type = 'button';
            dot.className = 'rhosono-rail-dot';
            dot.setAttribute('aria-label', `${i + 1}`);
            dot.addEventListener('click', () => {
                this.track.scrollTo({
                    left: i * this.track.clientWidth,
                    behavior: this.reducedMotion ? 'auto' : 'smooth',
                });
            });
            this.dotsContainer.appendChild(dot);
        }
    }

    updateControls() {
        const maxScroll = Math.max(
            0,
            this.track.scrollWidth - this.track.clientWidth
        );
        const prevDisabled = !this.options.loop && this.track.scrollLeft <= 2;
        const nextDisabled =
            !this.options.loop && this.track.scrollLeft >= maxScroll - 2;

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
            const activeIndex = Math.round(
                this.track.scrollLeft / Math.max(1, this.track.clientWidth)
            );
            dots.forEach((dot, idx) => {
                dot.classList.toggle('is-active', idx === activeIndex);
            });
        }

        this.updatePeekState();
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
