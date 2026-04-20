<div id="confirm-delete-backdrop" class="fixed inset-0 z-[200] hidden items-center justify-center bg-black/40 p-6">
    <div class="w-full max-w-md bg-surface border border-outline-variant/20 shadow-[0_40px_80px_rgba(0,0,0,0.08)]">
        <div class="p-8">
            <p id="confirm-delete-title" class="font-headline text-2xl tracking-tight text-primary">Xác nhận xóa</p>
            <p id="confirm-delete-message" class="mt-4 text-sm text-on-surface-variant leading-relaxed">
                Bạn chắc chắn muốn xóa?
            </p>
        </div>
        <div class="flex items-center justify-end gap-3 border-t border-outline-variant/15 p-6">
            <button type="button" id="confirm-delete-cancel" class="px-6 py-3 text-[10px] tracking-widest uppercase border border-outline-variant/30 hover:bg-surface-container-low transition-colors">
                Hủy
            </button>
            <button type="button" id="confirm-delete-ok" class="px-6 py-3 text-[10px] tracking-widest uppercase bg-primary text-white hover:bg-secondary transition-colors">
                Xóa
            </button>
        </div>
    </div>
</div>

<script>
    (() => {
        const backdrop = document.getElementById('confirm-delete-backdrop');
        const ok = document.getElementById('confirm-delete-ok');
        const cancel = document.getElementById('confirm-delete-cancel');
        const title = document.getElementById('confirm-delete-title');
        const message = document.getElementById('confirm-delete-message');
        if (!backdrop || !ok || !cancel || !title || !message) return;

        let pendingForm = null;

        const close = () => {
            pendingForm = null;
            backdrop.classList.add('hidden');
            backdrop.classList.remove('flex');
        };

        const open = (form, btn) => {
            pendingForm = form;
            title.textContent = btn?.dataset?.confirmTitle || 'Xác nhận xóa';
            message.textContent = btn?.dataset?.confirmMessage || 'Bạn chắc chắn muốn xóa?';
            backdrop.classList.remove('hidden');
            backdrop.classList.add('flex');
        };

        document.addEventListener('click', (e) => {
            const btn = e.target?.closest?.('.js-confirm-delete');
            if (!btn) return;
            const form = btn.closest('form');
            if (!form) return;
            e.preventDefault();
            open(form, btn);
        });

        ok.addEventListener('click', () => {
            if (pendingForm) pendingForm.submit();
            close();
        });
        cancel.addEventListener('click', close);
        backdrop.addEventListener('click', (e) => {
            if (e.target === backdrop) close();
        });
        document.addEventListener('keydown', (e) => {
            if (e.key === 'Escape') close();
        });
    })();
</script>

