export default class RhosonoRailSliderPlugin extends window.PluginBaseClass {
    static options = {
        loop: false,
        peek: true,
        peekFade: true,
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

        if (this.prevBtn) {
            this.prevBtn.addEventListener('click', () =>
                this.scrollByDirection(-1)
            );
        }

        if (this.nextBtn) {
            this.nextBtn.addEventListener('click', () =>
                this.scrollByDirection(1)
            );
        }

        this.track.addEventListener('scroll', this.onScrollBound, {
            passive: true,
        });
        this.el.addEventListener('rhosono:rail-refresh', this.onRefreshBound);

        if (typeof ResizeObserver === 'function') {
            this.resizeObserver = new ResizeObserver(() =>
                this.handleRefresh()
            );
            this.resizeObserver.observe(this.track);
        }

        this.renderDots();
        this.updateControls();
    }

    handleRefresh() {
        this.renderDots();
        this.updateControls();
    }

    scrollByDirection(direction) {
        const maxScroll = Math.max(
            0,
            this.track.scrollWidth - this.track.clientWidth
        );
        const step = Math.max(200, Math.round(this.track.clientWidth * 0.8));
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

        if (this.prevBtn) {
            this.prevBtn.disabled =
                !this.options.loop && this.track.scrollLeft <= 2;
        }

        if (this.nextBtn) {
            this.nextBtn.disabled =
                !this.options.loop && this.track.scrollLeft >= maxScroll - 2;
        }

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
