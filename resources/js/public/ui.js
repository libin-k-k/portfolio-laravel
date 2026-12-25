export function registerUi(alpine) {
    alpine.data('publicUi', () => ({
        open: false,
    }));

    alpine.data('diagramZoom', () => ({
        level: 100,
        zoomIn() {
            this.level = Math.min(175, this.level + 25);
        },
        zoomOut() {
            this.level = Math.max(75, this.level - 25);
        },
        reset() {
            this.level = 100;
        },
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

    alpine.data('customDropdown', (options, selected, searchable, compact) => ({
        options,
        value: selected,
        searchable,
        compact,
        open: false,
        ready: false,
        query: '',
        activeIndex: 0,
        init() {
            this.ready = true;
            this.activeIndex = Math.max(0, this.filteredOptions().findIndex((option) => option.value === this.value));

            if (this.$refs.native) {
                this.$refs.native.tabIndex = -1;
                this.$refs.native.setAttribute('aria-hidden', 'true');
            }

            this.$watch('query', () => {
                this.activeIndex = 0;
            });
        },
        filteredOptions() {
            const query = this.query.trim().toLowerCase().replace(/^\+/, '');

            if (! this.searchable || query === '') {
                return this.options;
            }

            return this.options.filter((option) => option.search.includes(query) || option.search.replace(/\+/g, '').includes(query));
        },
        selectedOption() {
            return this.options.find((option) => option.value === this.value) ?? this.options[0] ?? null;
        },
        selectedLabel() {
            const option = this.selectedOption();

            if (! option) {
                return '';
            }

            return this.compact ? option.short : option.label;
        },
        toggle() {
            if (this.open) {
                this.close();

                return;
            }

            this.openList(0);
        },
        openList(direction) {
            this.open = true;
            this.query = '';
            const selectedIndex = this.filteredOptions().findIndex((option) => option.value === this.value);
            this.activeIndex = Math.max(0, selectedIndex);

            if (direction < 0 && selectedIndex <= 0) {
                this.activeIndex = Math.max(0, this.filteredOptions().length - 1);
            }

            this.$nextTick(() => {
                if (this.searchable && this.$refs.search) {
                    this.$refs.search.focus();
                } else if (this.$refs.list) {
                    this.$refs.list.focus();
                }

                this.scrollActiveIntoView();
            });
        },
        close(restoreFocus = false) {
            if (! this.open) {
                return;
            }

            this.open = false;
            this.query = '';

            if (restoreFocus && this.$refs.trigger) {
                this.$refs.trigger.focus();
            }
        },
        choose(value) {
            this.value = value;

            if (this.$refs.native) {
                this.$refs.native.value = value;
                this.$refs.native.dispatchEvent(new Event('change', { bubbles: true }));
            }

            this.open = false;
            this.query = '';
            this.$refs.trigger?.focus();
        },
        chooseActive() {
            const option = this.filteredOptions()[this.activeIndex];

            if (option) {
                this.choose(option.value);
            }
        },
        move(direction) {
            const count = this.filteredOptions().length;

            if (count === 0) {
                return;
            }

            this.activeIndex = (this.activeIndex + direction + count) % count;
            this.$nextTick(() => this.scrollActiveIntoView());
        },
        moveToEdge(edge) {
            const count = this.filteredOptions().length;
            this.activeIndex = edge === 'start' ? 0 : Math.max(0, count - 1);
            this.$nextTick(() => this.scrollActiveIntoView());
        },
        scrollActiveIntoView() {
            const option = this.filteredOptions()[this.activeIndex];

            if (! option || ! this.$refs.list) {
                return;
            }

            const element = this.$refs.list.querySelector(`[id$="-option-${option.value}"]`);
            element?.scrollIntoView({ block: 'nearest' });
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
