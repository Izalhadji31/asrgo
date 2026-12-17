{{-- Dialog konfirmasi global (pengganti confirm() bawaan browser yang menampilkan nama host). --}}
<div
    x-data="{
        open: false,
        message: '',
        confirmText: 'Ya, Lanjutkan',
        cancelText: 'Batal',
        pendingForm: null,
        ask(message, confirmText, form) {
            this.message = message;
            this.confirmText = confirmText || 'Ya, Lanjutkan';
            this.pendingForm = form;
            this.open = true;
        },
        cancel() {
            this.open = false;
            this.pendingForm = null;
        },
        confirm() {
            const form = this.pendingForm;
            this.open = false;
            this.pendingForm = null;
            if (form) form.submit();
        }
    }"
    x-init="window.__confirmDialogReady = true"
    x-on:confirm-submit.window="ask($event.detail.message, $event.detail.confirmText, $event.detail.form)"
    x-show="open"
    class="fixed inset-0 z-[100] flex items-center justify-center p-4"
    role="dialog"
    aria-modal="true"
    style="display: none;"
>
    <div class="absolute inset-0 bg-slate-900/50" x-on:click="cancel()"></div>
    <div class="relative w-full max-w-md rounded-2xl border border-slate-200 bg-white p-6 shadow-xl">
        <p class="text-xs font-semibold uppercase tracking-wide text-slate-400">Konfirmasi</p>
        <p class="mt-2 text-sm text-slate-700" x-text="message"></p>
        <div class="mt-6 flex justify-end gap-2">
            <button type="button" x-on:click="cancel()" class="rounded-lg border border-slate-200 px-4 py-2 text-sm font-medium text-slate-600 transition hover:bg-slate-100" x-text="cancelText"></button>
            <button type="button" x-on:click="confirm()" class="rounded-lg bg-blue-900 px-4 py-2 text-sm font-medium text-white transition hover:bg-blue-800" x-text="confirmText"></button>
        </div>
    </div>
</div>

<script>
    document.addEventListener('submit', function (event) {
        var form = event.target;

        if (!(form instanceof HTMLFormElement) || !form.hasAttribute('data-confirm')) {
            return;
        }

        var message = form.getAttribute('data-confirm');
        var confirmText = form.getAttribute('data-confirm-label');

        if (!window.__confirmDialogReady) {
            if (window.confirm(message)) {
                form.submit();
            }

            return;
        }

        event.preventDefault();
        window.dispatchEvent(new CustomEvent('confirm-submit', {
            detail: { message: message, confirmText: confirmText, form: form }
        }));
    }, true);
</script>
