function toast(message, type = 'info') {
    const containerId = 'toast-container';
    let container = document.getElementById(containerId);
    if (!container) {
        container = document.createElement('div');
        container.id = containerId;
        container.style.position = 'fixed';
        container.style.top = '1rem';
        container.style.right = '1rem';
        container.style.zIndex = 1000;
        container.style.display = 'flex';
        container.style.flexDirection = 'column';
        container.style.gap = '0.5rem';
        document.body.appendChild(container);
    }

    const el = document.createElement('div');
    el.textContent = message;
    el.style.padding = '0.75rem 1rem';
    el.style.borderRadius = '0.5rem';
    el.style.boxShadow = '0 4px 12px rgba(0,0,0,0.1)';
    el.style.fontSize = '0.875rem';
    el.style.color = '#fff';
    el.style.backgroundColor = type === 'error' ? '#dc2626' : '#16a34a';
    el.style.opacity = '0';
    el.style.transition = 'opacity 200ms ease';
    container.appendChild(el);
    requestAnimationFrame(() => { el.style.opacity = '1'; });
    setTimeout(() => {
        el.style.opacity = '0';
        el.addEventListener('transitionend', () => el.remove());
    }, 3000);
}

function getCsrfToken() {
    const meta = document.querySelector('meta[name="csrf-token"]');
    return meta ? meta.getAttribute('content') : '';
}

export function initComparisonControls() {
    document.body.addEventListener('click', function (e) {
        const toggle = e.target.closest('.compare-toggle');
        if (toggle) {
            const productId = toggle.dataset.productId;
            const subSlug = toggle.dataset.subcategorySlug;
            const isRemoving = toggle.textContent.trim().toLowerCase().includes('remove');
            const url = isRemoving ? '/compare/remove' : '/compare/add';
            const form = new FormData();
            form.append('product_id', productId);
            if (!isRemoving) form.append('subcategory_slug', subSlug);

            fetch(url, {
                method: 'POST',
                headers: {
                    'X-CSRF-TOKEN': getCsrfToken(),
                },
                body: form,
            })
                .then(async res => {
                    const data = await res.json().catch(()=>({}));
                    if (!res.ok) {
                        toast(data.message || 'Error', 'error');
                        return;
                    }
                    window.location.reload();
                })
                .catch(() => toast('Network error', 'error'));
            return;
        }

        const removeBtn = e.target.closest('[data-remove-id]');
        if (removeBtn) {
            const productId = removeBtn.dataset.removeId;
            const form = new FormData();
            form.append('product_id', productId);
            fetch('/compare/remove', {
                method: 'POST',
                headers: {
                    'X-CSRF-TOKEN': getCsrfToken(),
                },
                body: form,
            }).then(res => {
                if (res.ok) window.location.reload();
                else toast('Failed to remove', 'error');
            });
            return;
        }

        if (e.target.closest('#clear-comparison')) {
            e.preventDefault();
            fetch('/compare/clear', {
                method: 'POST',
                headers: { 'X-CSRF-TOKEN': getCsrfToken() },
            }).then(res => {
                if (res.ok) window.location.reload();
                else toast('Failed to clear', 'error');
            });
        }
    });
}
