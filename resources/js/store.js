const product = document.querySelector('[data-store-product]');

if (product) {
    const image = product.querySelector('[data-gallery-image]');
    const thumbnails = [...product.querySelectorAll('[data-gallery-thumbnail]')];

    const galleryControls = product.querySelector('[data-gallery-controls]');
    const galleryDots = product.querySelector('[data-gallery-dots]');
    let currentPhoto = 0;

    const showPhoto = (index) => {
        currentPhoto = (index + thumbnails.length) % thumbnails.length;
        const thumbnail = thumbnails[currentPhoto];
        image.src = thumbnail.dataset.src;
        image.alt = thumbnail.dataset.alt;

        thumbnails.forEach((button, position) => {
            button.setAttribute('aria-pressed', String(position === currentPhoto));
        });
        galleryDots?.querySelectorAll('[data-gallery-dot]').forEach((dot, position) => {
            dot.toggleAttribute('data-current', position === currentPhoto);
        });
    };

    thumbnails.forEach((thumbnail, index) => {
        thumbnail.addEventListener('click', () => showPhoto(index));
    });

    if (galleryControls && galleryDots) {
        galleryControls.hidden = false;
        galleryDots.hidden = false;
        for (const button of galleryControls.querySelectorAll('[data-gallery-step]')) {
            button.addEventListener('click', () => showPhoto(currentPhoto + Number(button.dataset.galleryStep)));
        }
    }

    if (product.querySelector('[data-product-quantity]')) {
    const variants = product.querySelector('[data-product-variant]');
    const price = product.querySelector('[data-product-price]');
    const stock = product.querySelector('[data-product-stock]');
    const initialStock = stock.textContent.trim();
    const quantity = product.querySelector('[data-product-quantity]');
    const format = new Intl.NumberFormat('id-ID');

    const addButton = product.querySelector('[data-product-add]');
    const variantButtons = [...product.querySelectorAll('[data-variant-choice]')];
    const steps = [...product.querySelectorAll('[data-quantity-step]')];
    const dimensions = product.querySelector('[data-variant-dimensions]');

    const refreshSteps = () => {
        for (const step of steps) {
            const next = (Number(quantity.value) || 1) + Number(step.dataset.quantityStep);
            step.disabled = quantity.disabled || next < 1 || next > Number(quantity.max);
        }
    };

    for (const step of steps) {
        step.hidden = false;
        step.addEventListener('click', () => {
            quantity.value = (Number(quantity.value) || 1) + Number(step.dataset.quantityStep);
            refreshSteps();
        });
    }
    quantity.addEventListener('input', refreshSteps);
    refreshSteps();

    const refreshVariant = () => {
        const option = variants.selectedOptions[0];
        const units = Number(option.dataset.stock);

        price.textContent = 'Rp' + format.format(Number(option.dataset.price));
        if (!variants.form.hasAttribute('data-preorder')) {
            stock.textContent = option.value ? 'Tersedia (' + format.format(units) + ' unit)' : initialStock;
        }
        quantity.disabled = units < 1;
        addButton.disabled = units < 1;
        quantity.max = Math.max(1, units);
        quantity.value = Math.max(1, Math.min(Number(quantity.value) || 1, Number(quantity.max)));
        for (const button of variantButtons) {
            button.setAttribute('aria-pressed', String(button.dataset.variantChoice === variants.value));
        }
        refreshSteps();
    };

    if (variants) {
        variants.addEventListener('change', refreshVariant);
        if (dimensions) {
            const options = [...variants.options].filter((option) => option.value);
            const buttons = [...dimensions.querySelectorAll('[data-dimension]')];
            const status = dimensions.querySelector('[data-dimension-status]');
            const selected = variants.selectedOptions[0];
            let size = selected.dataset.size ?? '';
            let color = selected.dataset.color ?? '';

            const updateDimensions = () => {
                const match = options.find((option) => !option.disabled && option.dataset.size === size && option.dataset.color === color);
                variants.value = match?.value ?? '';
                for (const button of buttons) {
                    const value = button.dataset.value;
                    const isSize = button.dataset.dimension === 'size';
                    button.disabled = !options.some((option) => !option.disabled && (isSize
                        ? option.dataset.size === value
                        : option.dataset.size === size && option.dataset.color === value));
                    button.setAttribute('aria-pressed', String(value === (isSize ? size : color)));
                }
                status.textContent = match ? '' : size ? 'Pilih warna yang tersedia.' : 'Pilih ukuran terlebih dahulu.';
                refreshVariant();
            };

            variants.hidden = true;
            product.querySelector('[data-dimension-fallback]').hidden = true;
            dimensions.hidden = false;
            for (const button of buttons) {
                button.addEventListener('click', () => {
                    if (button.dataset.dimension === 'size') {
                        size = button.dataset.value;
                        if (!options.some((option) => !option.disabled && option.dataset.size === size && option.dataset.color === color)) {
                            color = '';
                        }
                    } else {
                        color = button.dataset.value;
                    }
                    updateDimensions();
                });
            }
            updateDimensions();
        }
        if (variantButtons.length) {
            variants.hidden = true;
            variantButtons[0].parentElement.hidden = false;
            for (const button of variantButtons) {
                button.addEventListener('click', () => {
                    variants.value = button.dataset.variantChoice;
                    refreshVariant();
                });
            }
        }
        if (variants.selectedIndex > 0 || !addButton.disabled) {
            refreshVariant();
        }
    }
}

}

for (const carousel of document.querySelectorAll('[data-banner-carousel]')) {
    const slides = [...carousel.querySelectorAll('[data-banner-slide]')];
    const controls = carousel.querySelector('[data-banner-controls]');
    const dots = [...carousel.querySelectorAll('[data-banner-index]')];
    let current = 0;
    let touchStart = null;

    const show = (index) => {
        current = (index + slides.length) % slides.length;
        slides.forEach((slide, position) => {
            const inactive = position !== current;
            slide.toggleAttribute('data-banner-inactive', inactive);
            slide.inert = inactive;
        });
        dots.forEach((dot, position) => dot.setAttribute('aria-current', String(position === current)));
    };

    if (controls) {
        controls.hidden = false;
        carousel.addEventListener('touchstart', (event) => {
            const touch = event.touches[0];
            touchStart = event.touches.length === 1 ? [touch.clientX, touch.clientY] : null;
        }, { passive: true });
        carousel.addEventListener('touchcancel', () => { touchStart = null; });
        carousel.addEventListener('touchend', (event) => {
            if (!touchStart) return;

            const touch = event.changedTouches[0];
            const horizontal = touch.clientX - touchStart[0];
            const vertical = touch.clientY - touchStart[1];
            touchStart = null;

            if (Math.abs(horizontal) > 45 && Math.abs(horizontal) > Math.abs(vertical) * 1.4) {
                show(current + (horizontal < 0 ? 1 : -1));
            }
        }, { passive: true });
        controls.addEventListener('click', (event) => {
            const button = event.target.closest('button');
            if (!button) return;
            show(button.hasAttribute('data-banner-index')
                ? Number(button.dataset.bannerIndex)
                : current + Number(button.dataset.bannerStep));
        });
    }
}

const sort = document.querySelector('[data-store-sort]');
sort?.addEventListener('change', () => sort.form.requestSubmit());

const zoomDialog = document.querySelector('[data-zoom-dialog]');
const galleryImage = document.querySelector('[data-gallery-image]');
const zoomOpen = document.querySelector('[data-zoom-open]');

if (zoomDialog && galleryImage && zoomOpen) {
    const zoomImage = zoomDialog.querySelector('[data-zoom-image]');
    const viewport = zoomDialog.querySelector('[data-zoom-viewport]');
    const zoomIn = zoomDialog.querySelector('[data-zoom-in]');
    const zoomOut = zoomDialog.querySelector('[data-zoom-out]');
    const level = zoomDialog.querySelector('[data-zoom-level]');
    let zoom = 1;
    let previousOverflow = '';
    const pointers = new Map();
    let gesture = null;

    const beginGesture = () => {
        const points = [...pointers.values()];
        if (!points.length) {
            gesture = null;
            viewport.classList.remove('is-dragging');
            return;
        }
        const center = points.length > 1
            ? { x: (points[0].x + points[1].x) / 2, y: (points[0].y + points[1].y) / 2 }
            : points[0];
        gesture = {
            center, zoom, left: viewport.scrollLeft, top: viewport.scrollTop,
            distance: points.length > 1 ? Math.hypot(points[0].x - points[1].x, points[0].y - points[1].y) : 0,
        };
        viewport.classList.add('is-dragging');
    };

    const updateZoom = () => {
        zoomImage.style.width = (zoom * 100) + '%';
        zoomImage.style.height = (zoom * 100) + '%';
        level.textContent = Math.round(zoom * 100) + '%';
        zoomIn.disabled = zoom >= 3;
        zoomOut.disabled = zoom <= 1;
    };

    const openZoom = () => {
        zoomImage.src = galleryImage.currentSrc || galleryImage.src;
        zoomImage.alt = galleryImage.alt;
        zoom = 1;
        updateZoom();
        previousOverflow = document.documentElement.style.overflow;
        document.documentElement.style.overflow = 'hidden';
        zoomDialog.showModal();
        viewport.scrollTo(0, 0);
    };

    zoomOpen.hidden = false;
    galleryImage.classList.add('cursor-zoom-in');
    zoomOpen.addEventListener('click', openZoom);
    galleryImage.addEventListener('click', openZoom);
    zoomIn.addEventListener('click', () => {
        zoom = Math.min(3, zoom + 0.5);
        updateZoom();
    });
    zoomOut.addEventListener('click', () => {
        zoom = Math.max(1, zoom - 0.5);
        updateZoom();
    });
    zoomImage.draggable = false;
    viewport.addEventListener('pointerdown', (event) => {
        if (event.pointerType === 'mouse' && event.button !== 0) return;
        event.preventDefault();
        viewport.setPointerCapture(event.pointerId);
        pointers.set(event.pointerId, { x: event.clientX, y: event.clientY });
        beginGesture();
    });
    viewport.addEventListener('pointermove', (event) => {
        if (!pointers.has(event.pointerId) || !gesture) return;
        pointers.set(event.pointerId, { x: event.clientX, y: event.clientY });
        const points = [...pointers.values()];
        const center = points.length > 1
            ? { x: (points[0].x + points[1].x) / 2, y: (points[0].y + points[1].y) / 2 }
            : points[0];
        if (points.length > 1 && gesture.distance > 0) {
            zoom = Math.max(1, Math.min(3, gesture.zoom * Math.hypot(points[0].x - points[1].x, points[0].y - points[1].y) / gesture.distance));
            updateZoom();
        }
        const bounds = viewport.getBoundingClientRect();
        const ratio = zoom / gesture.zoom;
        viewport.scrollLeft = (gesture.left + gesture.center.x - bounds.left) * ratio - (center.x - bounds.left);
        viewport.scrollTop = (gesture.top + gesture.center.y - bounds.top) * ratio - (center.y - bounds.top);
    });
    const endPointer = (event) => {
        if (!pointers.delete(event.pointerId)) return;
        beginGesture();
    };
    viewport.addEventListener('pointerup', endPointer);
    viewport.addEventListener('pointercancel', endPointer);
    viewport.addEventListener('lostpointercapture', endPointer);
    zoomDialog.querySelector('[data-zoom-close]').addEventListener('click', () => zoomDialog.close());
    zoomDialog.addEventListener('close', () => {
        pointers.clear();
        beginGesture();
        document.documentElement.style.overflow = previousOverflow;
        zoomOpen.focus();
    });
}

for (const stepper of document.querySelectorAll('[data-cart-stepper]')) {
    const input = stepper.querySelector('input');
    const buttons = [...stepper.querySelectorAll('[data-cart-step]')];
    const refresh = () => {
        const current = Number(input.value);
        buttons.forEach((button) => {
            button.disabled = !input.value || !Number.isFinite(current)
                || (Number(button.dataset.cartStep) < 0 ? current <= Number(input.min) : current >= Number(input.max));
        });
    };
    buttons.forEach((button) => {
        button.hidden = false;
        button.addEventListener('click', () => {
            input.value = Math.max(Number(input.min), Math.min(Number(input.max), Number(input.value) + Number(button.dataset.cartStep)));
            input.dispatchEvent(new Event('input', { bubbles: true }));
            input.dispatchEvent(new Event('change', { bubbles: true }));
        });
    });
    input.addEventListener('input', refresh);
    refresh();
}

const checkoutChoices = [...document.querySelectorAll('[data-cart-select]')];
if (checkoutChoices.length) {
    const all = document.querySelector('[data-cart-select-all]');
    const checkout = document.querySelector('[data-cart-checkout]');
    const note = document.querySelector('[data-checkout-note]');
    let unchecked = [];
    try { const saved = JSON.parse(sessionStorage.getItem('cart-unchecked') || '[]'); if (Array.isArray(saved)) unchecked = saved; } catch {}
    checkoutChoices.forEach((choice) => { choice.checked = !unchecked.includes(choice.value); });
    const refreshSelection = () => {
        const selected = checkoutChoices.filter((choice) => choice.checked);
        const unavailable = selected.some((choice) => choice.dataset.available !== '1');
        const configured = checkout.dataset.configured === '1';
        const total = selected.reduce((sum, choice) => sum + BigInt(choice.dataset.subtotal), 0n);
        const count = selected.reduce((sum, choice) => sum + BigInt(choice.dataset.quantity), 0n);
        document.querySelector('[data-checkout-total]').textContent = 'Rp' + new Intl.NumberFormat('id-ID').format(total);
        document.querySelector('[data-checkout-count]').textContent = new Intl.NumberFormat('id-ID').format(count);
        all.checked = selected.length === checkoutChoices.length;
        all.indeterminate = selected.length > 0 && !all.checked;
        checkout.disabled = !configured || !selected.length || unavailable;
        note.hidden = !checkout.disabled;
        note.textContent = !configured ? 'Nomor WhatsApp toko belum dikonfigurasi.' : !selected.length
            ? 'Pilih minimal satu produk untuk checkout.' : 'Sesuaikan atau hapus centang item yang tidak tersedia.';
        checkout.setAttribute('aria-describedby', 'checkout-note');
        try { sessionStorage.setItem('cart-unchecked', JSON.stringify(checkoutChoices.filter((choice) => !choice.checked).map((choice) => choice.value))); } catch {}
    };
    all.addEventListener('change', () => {
        checkoutChoices.forEach((choice) => { choice.checked = all.checked; });
        refreshSelection();
    });
    checkoutChoices.forEach((choice) => choice.addEventListener('change', refreshSelection));
    refreshSelection();
}
