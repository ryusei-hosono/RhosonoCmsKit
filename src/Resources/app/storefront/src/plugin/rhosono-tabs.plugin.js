export default class RhosonoTabsPlugin extends window.PluginBaseClass {
    init() {
        this.buttons = [
            ...this.el.querySelectorAll('[data-rhosono-tab-target]'),
        ];
        this.panels = [...this.el.querySelectorAll('[data-rhosono-tab-panel]')];
        this.prevBtn = this.el.querySelector('[data-rhosono-tabs-prev]');
        this.nextBtn = this.el.querySelector('[data-rhosono-tabs-next]');
        this.activeClasses = (
            this.el.getAttribute('data-rhosono-tab-active') || 'btn-primary'
        )
            .split(/\s+/)
            .filter(Boolean);
        this.inactiveClasses = (
            this.el.getAttribute('data-rhosono-tab-inactive') ||
            'btn-outline-secondary'
        )
            .split(/\s+/)
            .filter(Boolean);

        if (this.panels.length === 0) {
            return;
        }

        this.buttons.forEach((button) => {
            button.addEventListener('click', () => {
                this.activate(button.getAttribute('data-rhosono-tab-target'));
            });
        });

        if (this.prevBtn) {
            this.prevBtn.addEventListener('click', () => this.stepActive(-1));
        }

        if (this.nextBtn) {
            this.nextBtn.addEventListener('click', () => this.stepActive(1));
        }

        this.el.addEventListener('rhosono:rail-state', (event) => {
            const activePanel = this.getActivePanel();
            if (!activePanel || !activePanel.contains(event.target)) {
                return;
            }
            if (this.prevBtn) {
                this.prevBtn.disabled = Boolean(event.detail?.prevDisabled);
            }
            if (this.nextBtn) {
                this.nextBtn.disabled = Boolean(event.detail?.nextDisabled);
            }
        });
    }

    getActivePanel() {
        return this.panels.find((panel) => !panel.hidden) || this.panels[0];
    }

    stepActive(direction) {
        const activePanel = this.getActivePanel();
        if (!activePanel) {
            return;
        }
        activePanel.dispatchEvent(
            new CustomEvent('rhosono:rail-step', { detail: { direction } })
        );
    }

    activate(targetKey) {
        if (!targetKey) {
            return;
        }

        this.buttons.forEach((button) => {
            const isActive =
                button.getAttribute('data-rhosono-tab-target') === targetKey;
            button.setAttribute('aria-selected', isActive ? 'true' : 'false');
            this.activeClasses.forEach((cls) =>
                button.classList.toggle(cls, isActive)
            );
            this.inactiveClasses.forEach((cls) =>
                button.classList.toggle(cls, !isActive)
            );
        });

        this.panels.forEach((panel) => {
            const isActive =
                panel.getAttribute('data-rhosono-tab-panel') === targetKey;
            panel.hidden = !isActive;

            if (isActive) {
                const track = panel.querySelector('[data-rhosono-rail-track]');
                if (track) {
                    track.scrollLeft = 0;
                }
                panel.dispatchEvent(new CustomEvent('rhosono:rail-refresh'));
            }
        });
    }
}
