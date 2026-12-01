<div id="confirm-modal" class="fixed inset-0 z-50 hidden items-center justify-center bg-black/75 backdrop-blur-[2px] p-4" role="dialog" aria-modal="true" aria-labelledby="confirm-modal-title">
    <div id="confirm-modal-panel" class="w-full max-w-sm rounded-lg bg-zinc-900 border border-zinc-800 shadow-2xl">
        <div class="p-5">
            <h3 id="confirm-modal-title" class="text-sm font-semibold text-zinc-100">Konfirmasi</h3>
            <p id="confirm-modal-message" class="mt-2 text-sm text-zinc-400 leading-relaxed"></p>
        </div>

        <div class="flex items-center justify-end gap-2 px-5 py-3.5 bg-zinc-950/60 border-t border-zinc-800 rounded-b-lg">
            <button type="button" id="confirm-modal-cancel"
                class="rounded-md border border-zinc-700 bg-zinc-900 px-3.5 py-1.5 text-xs font-medium text-zinc-300 hover:bg-zinc-800 hover:text-zinc-100 transition cursor-pointer">
                Batal
            </button>
            <button type="button" id="confirm-modal-ok"
                class="rounded-md px-3.5 py-1.5 text-xs font-semibold transition cursor-pointer">
                Lanjutkan
            </button>
        </div>
    </div>
</div>

<script>
    document.addEventListener('DOMContentLoaded', () => {
        const modal = document.getElementById('confirm-modal');
        const titleEl = document.getElementById('confirm-modal-title');
        const messageEl = document.getElementById('confirm-modal-message');
        const cancelBtn = document.getElementById('confirm-modal-cancel');
        const okBtn = document.getElementById('confirm-modal-ok');

        let pendingForm = null;

        const variantClasses = {
            danger: 'bg-red-600 text-white hover:bg-red-500',
            primary: 'bg-zinc-100 text-zinc-950 hover:bg-white',
        };

        const openModal = (form) => {
            pendingForm = form;
            titleEl.textContent = form.dataset.confirmTitle || 'Konfirmasi Tindakan';
            messageEl.textContent = form.dataset.confirm || 'Apakah Anda yakin ingin melanjutkan?';
            okBtn.textContent = form.dataset.confirmButton || 'Ya, Lanjutkan';

            const variant = form.dataset.confirmVariant === 'primary' ? 'primary' : 'danger';
            okBtn.className = `rounded-md px-3.5 py-1.5 text-xs font-semibold transition cursor-pointer ${variantClasses[variant]}`;

            modal.classList.remove('hidden');
            modal.classList.add('flex');
            okBtn.focus();
        };

        const closeModal = () => {
            modal.classList.add('hidden');
            modal.classList.remove('flex');
            pendingForm = null;
        };

        document.addEventListener('submit', (e) => {
            const form = e.target;
            if (!form.matches('form[data-confirm]')) return;

            e.preventDefault();
            openModal(form);
        });

        okBtn.addEventListener('click', () => {
            if (!pendingForm) return;
            const formToSubmit = pendingForm;
            closeModal();
            formToSubmit.submit();
        });

        cancelBtn.addEventListener('click', closeModal);

        modal.addEventListener('click', (e) => {
            if (e.target === modal) closeModal();
        });

        document.addEventListener('keydown', (e) => {
            if (e.key === 'Escape' && !modal.classList.contains('hidden')) {
                closeModal();
            }
        });
    });
</script>