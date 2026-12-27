const dialog = document.querySelector('[data-confirm-dialog]');
if (dialog) {
    const message = dialog.querySelector('[data-confirm-message]');
    const accept = dialog.querySelector('[data-confirm-accept]');
    const cancel = dialog.querySelector('[data-confirm-cancel]');
    let pending = null;
    let approved = null;
    let previousOverflow = '';

    document.addEventListener('submit', (event) => {
        const form = event.target;
        if (!form.matches('form[data-confirm]')) return;
        if (approved === form) {
            approved = null;
            return;
        }
        event.preventDefault();
        if (dialog.open) return;
        pending = { form, submitter: event.submitter, focus: document.activeElement };
        message.textContent = form.dataset.confirm;
        accept.textContent = event.submitter?.textContent.trim() || 'Lanjutkan';
        accept.classList.toggle('admin-danger', event.submitter?.classList.contains('admin-danger') ?? false);
        accept.classList.toggle('admin-primary', !accept.classList.contains('admin-danger'));
        accept.disabled = false;
        previousOverflow = document.documentElement.style.overflow;
        document.documentElement.style.overflow = 'hidden';
        dialog.showModal();
        cancel.focus();
    });
    cancel.addEventListener('click', () => dialog.close());
    dialog.addEventListener('close', () => {
        document.documentElement.style.overflow = previousOverflow;
        pending?.focus?.focus();
        pending = null;
    });
    accept.addEventListener('click', () => {
        if (!pending || accept.disabled) return;
        accept.disabled = true;
        const { form, submitter } = pending;
        approved = form;
        dialog.close();
        form.requestSubmit(submitter || undefined);
        approved = null;
    });
}
