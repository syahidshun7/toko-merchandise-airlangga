const variantEditor = document.querySelector('[data-variant-editor]');

if (variantEditor) {
    const list = variantEditor.querySelector('[data-variant-list]');
    const template = variantEditor.querySelector('[data-variant-template]');
    const addButton = variantEditor.querySelector('[data-add-variant]');

    const refreshRows = () => {
        const rows = [...list.querySelectorAll('[data-variant-row]')];

        for (const [index, row] of rows.entries()) {
            for (const field of row.querySelectorAll('[data-variant-field]')) {
                field.name = 'variants[' + index + '][' + field.dataset.variantField + ']';
            }

            row.querySelector('[data-remove-variant]').disabled = rows.length === 1;
        }

        addButton.disabled = rows.length >= 30;
    };

    addButton.addEventListener('click', () => {
        const rows = [...list.querySelectorAll('[data-variant-row]')];
        if (rows.length >= 30) return;
        const lastRow = rows.at(-1);
        const row = template.content.firstElementChild.cloneNode(true);
        for (const field of row.querySelectorAll('[data-variant-field]')) {
            const key = field.dataset.variantField;
            if (key === 'id') {
                field.remove();
                continue;
            }
            const previous = lastRow?.querySelector('[data-variant-field="' + key + '"]');
            if (previous) field.value = previous.value;
        }
        list.append(row);
        refreshRows();
        const focusField = row.querySelector(lastRow?.querySelector('[data-variant-field="size"]')?.value
            ? '[data-variant-field="size"]' : '[data-variant-field="name"]');
        focusField.focus();
        focusField.select();
    });

    list.addEventListener('click', (event) => {
        const button = event.target.closest('[data-remove-variant]');

        if (button && !button.disabled) {
            const row = button.closest('[data-variant-row]');
            const next = row.nextElementSibling ?? row.previousElementSibling;
            row.remove();
            refreshRows();
            next?.querySelector('[data-variant-field="name"]').focus();
        }
    });

    refreshRows();
}

const passwordToggle = document.querySelector('[data-password-toggle]');
passwordToggle?.addEventListener('click', () => {
    const password = document.getElementById(passwordToggle.getAttribute('aria-controls'));
    const visible = password.type === 'password';
    password.type = visible ? 'text' : 'password';
    passwordToggle.querySelector('[data-password-eye]').toggleAttribute('hidden', visible);
    passwordToggle.querySelector('[data-password-eye-off]').toggleAttribute('hidden', !visible);
    passwordToggle.setAttribute('aria-label', visible ? 'Sembunyikan kata sandi' : 'Tampilkan kata sandi');
    passwordToggle.setAttribute('aria-pressed', String(visible));
});

const photoInput = document.getElementById('photos');
const photoPreview = document.querySelector('[data-photo-preview]');

if (photoInput && photoPreview) {
    let previewUrls = [];

    const clearPreviews = () => {
        for (const url of previewUrls) {
            URL.revokeObjectURL(url);
        }
        previewUrls = [];
        photoPreview.replaceChildren();
    };

    const renderPreviews = () => {
        clearPreviews();

        for (const [index, file] of [...photoInput.files].entries()) {
            const figure = document.createElement('figure');
            const caption = document.createElement('figcaption');
            caption.className = 'mt-1 break-all text-xs text-slate-600';
            caption.textContent = file.name;

            if (['image/jpeg', 'image/png', 'image/webp'].includes(file.type)) {
                const url = URL.createObjectURL(file);
                previewUrls.push(url);
                const image = document.createElement('img');
                image.src = url;
                image.alt = 'Pratinjau ' + file.name;
                image.className = 'aspect-square w-full rounded-lg border border-slate-200 bg-slate-50 object-contain';
                image.addEventListener('error', () => {
                    image.remove();
                    caption.textContent = file.name + ' â€” gambar tidak dapat ditampilkan.';
                }, { once: true });
                figure.append(image);
            } else {
                caption.textContent += ' â€” format tidak didukung.';
            }

            const remove = document.createElement('button');
            remove.type = 'button';
            remove.className = 'admin-button admin-danger mt-2 w-full gap-2';
            remove.setAttribute('aria-label', 'Batalkan unggahan ' + file.name);
            remove.innerHTML = '<svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M3 6h18M9 6V4h6v2M5 6l1 14h12l1-14M10 10v6m4-6v6"/></svg><span>Hapus</span>';
            remove.addEventListener('click', () => {
                const remaining = new DataTransfer();
                [...photoInput.files].forEach((selected, position) => {
                    if (position !== index) remaining.items.add(selected);
                });
                photoInput.files = remaining.files;
                renderPreviews();
                const buttons = photoPreview.querySelectorAll('button');
                (buttons[Math.min(index, buttons.length - 1)] ?? photoInput).focus();
            });
            figure.append(caption, remove);
            photoPreview.append(figure);
        }

        photoPreview.hidden = photoInput.files.length === 0;
    };
    photoInput.addEventListener('change', renderPreviews);

    photoInput.form.addEventListener('reset', () => {
        clearPreviews();
        photoPreview.hidden = true;
    });
    window.addEventListener('pagehide', clearPreviews);
}

const productType = document.querySelector('[data-product-type]');
if (productType) {
    const refreshProductType = () => {
        const service = productType.value === 'service';
        document.querySelectorAll('[data-goods-fields], [data-service-fields]').forEach((group) => {
            const hidden = group.hasAttribute('data-goods-fields') ? service : !service;
            group.hidden = hidden;
            group.disabled = hidden;
        });
        const contact = service && document.querySelector('#service_price_type').value === 'contact';
        const price = document.querySelector('#base_price');
        price.required = !contact;
        price.closest('.max-w-xs').hidden = contact;
    };
    productType.addEventListener('change', refreshProductType);
    document.querySelector('#service_price_type').addEventListener('change', refreshProductType);
    refreshProductType();
}
