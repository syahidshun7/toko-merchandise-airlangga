<dialog class="app-confirm-dialog" data-confirm-dialog aria-labelledby="confirm-title" aria-describedby="confirm-message">
    <div class="p-6 sm:p-7">
        <span class="mb-4 grid size-12 place-items-center rounded-full bg-amber-100 text-amber-800">
            <svg width="25" height="25" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" aria-hidden="true"><circle cx="12" cy="12" r="9"/><path d="M12 7v6m0 4h.01"/></svg>
        </span>
        <h2 id="confirm-title" class="text-xl font-bold text-school-blue">Konfirmasi tindakan</h2>
        <p id="confirm-message" class="mt-2 whitespace-pre-line break-words text-sm leading-6 text-slate-600" data-confirm-message></p>
        <div class="mt-6 flex flex-wrap justify-end gap-2">
            <button type="button" class="admin-button admin-secondary" data-confirm-cancel autofocus>Batal</button>
            <button type="button" class="admin-button admin-primary" data-confirm-accept>Lanjutkan</button>
        </div>
    </div>
</dialog>
