export default class RhosonoTabsPlugin extends window.PluginBaseClass {
    init() {
        this.buttons = [
            ...this.el.querySelectorAll('[data-rhosono-tab-target]'),
        ];
        this.panels = [...this.el.querySelectorAll('[data-rhosono-tab-panel]')];

        if (this.buttons.length === 0 || this.panels.length === 0) {
            return;
        }

        this.buttons.forEach((button) => {
            button.addEventListener('click', () => {
                this.activate(button.getAttribute('data-rhosono-tab-target'));
            });
        });
    }

    activate(targetKey) {
        if (!targetKey) {
            return;
        }

        this.buttons.forEach((button) => {
            const isActive =
                button.getAttribute('data-rhosono-tab-target') === targetKey;
            button.setAttribute('aria-selected', isActive ? 'true' : 'false');
            button.classList.toggle('btn-primary', isActive);
            button.classList.toggle('btn-outline-secondary', !isActive);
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
