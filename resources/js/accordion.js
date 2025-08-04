export function initAccordion() {
    const accordions = [];

    document.querySelectorAll('[data-accordion-toggle]').forEach(button => {
        const targetId = button.getAttribute('data-accordion-toggle');
        const panel = document.getElementById(targetId);
        if (!panel) return;

        button.setAttribute('aria-expanded', 'false');
        panel.style.display = 'none';
        panel.style.height = '0px';
        panel.style.overflow = 'hidden';

        const expand = () => {
            button.setAttribute('aria-expanded', 'true');
            button.querySelector('svg')?.classList.add('rotate-180');
            panel.style.display = 'block';
            const fullHeight = panel.scrollHeight + 'px';
            panel.style.height = '0px';
            requestAnimationFrame(() => {
                panel.style.transition = 'height 200ms ease';
                panel.style.height = fullHeight;
            });
            const cleanup = () => {
                panel.style.height = 'auto';
                panel.style.transition = '';
                panel.removeEventListener('transitionend', cleanup);
            };
            panel.addEventListener('transitionend', cleanup);
        };

        const collapse = () => {
            button.setAttribute('aria-expanded', 'false');
            button.querySelector('svg')?.classList.remove('rotate-180');
            panel.style.height = panel.scrollHeight + 'px';
            requestAnimationFrame(() => {
                panel.style.transition = 'height 200ms ease';
                panel.style.height = '0px';
            });
            const cleanup = () => {
                panel.style.display = 'none';
                panel.style.transition = '';
                panel.removeEventListener('transitionend', cleanup);
            };
            panel.addEventListener('transitionend', cleanup);
        };

        button.addEventListener('click', () => {
            const expanded = button.getAttribute('aria-expanded') === 'true';
            if (expanded) collapse();
            else expand();
        });

        accordions.push({ button, collapse });
    });

    const collapseAllBtn = document.getElementById('collapse-all');
    collapseAllBtn?.addEventListener('click', () => {
        accordions.forEach(({ button, collapse }) => {
            if (button.getAttribute('aria-expanded') === 'true') {
                collapse();
            }
        });
    });
}
