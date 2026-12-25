export default class RhosonoMarqueePlugin extends window.PluginBaseClass {
    init() {
        this.marquee = this.el.querySelector('.rhosono-marquee');
        if (!this.marquee) {
            return;
        }

        this.marquee.addEventListener('pointerenter', () =>
            this.marquee.classList.add('is-paused')
        );
        this.marquee.addEventListener('pointerleave', () =>
            this.marquee.classList.remove('is-paused')
        );
    }
}
