export function registerUi(alpine) {
    alpine.data('publicUi', () => ({
        open: false,
    }));

    alpine.data('tutorialToc', () => ({
        open: false,
        activeId: '',
        activeLabel: 'Problems',
        sections: [],
        onScroll: null,
        init() {
            this.sections = this.links()
                .map((link) => document.querySelector(link.getAttribute('href')))
                .filter(Boolean);

            this.activeLabel = this.links()[0]?.textContent.trim() || this.activeLabel;
            this.updateActive();
            this.onScroll = () => {
                this.updateActive();
            };
            window.addEventListener('scroll', this.onScroll, { passive: true });
            window.addEventListener('resize', this.onScroll, { passive: true });
        },
        links() {
            return [...this.$el.querySelectorAll('.tutorial-toc-list a')];
        },
        updateActive() {
            const offset = this.$el.getBoundingClientRect().bottom + 16;
            let current = this.sections[0];

            this.sections.forEach((section) => {
                if (section.getBoundingClientRect().top <= offset) {
                    current = section;
                }
            });

            if (! current) {
                return;
            }

            this.activeId = current.id;
            const match = this.links().find((link) => link.getAttribute('href') === `#${this.activeId}`);
            this.activeLabel = match?.textContent.trim() || 'Problems';
        },
        goToSection() {
            this.open = false;
        },
        destroy() {
            window.removeEventListener('scroll', this.onScroll);
            window.removeEventListener('resize', this.onScroll);
        },
    }));

    alpine.data('copySnippet', () => ({
        status: 'idle',
        timer: null,
        async copyFrom(element) {
            const text = element?.innerText ?? '';

            try {
                await this.writeClipboard(text);
                this.status = 'copied';
            } catch {
                this.status = 'failed';
            }

            window.clearTimeout(this.timer);
            this.timer = window.setTimeout(() => {
                this.status = 'idle';
            }, 2000);
        },
        async writeClipboard(text) {
            if (navigator.clipboard?.writeText) {
                try {
                    await navigator.clipboard.writeText(text);

                    return;
                } catch {
                    // Fall through to the textarea copy when the Clipboard API is blocked.
                }
            }

            this.copyWithTextarea(text);
        },
        copyWithTextarea(text) {
            const area = document.createElement('textarea');
            area.value = text;
            area.setAttribute('readonly', '');
            area.className = 'copy-fallback';
            document.body.appendChild(area);
            area.select();

            const copied = document.execCommand('copy');
            area.remove();

            if (! copied) {
                throw new Error('copy failed');
            }
        },
    }));
}
