document.addEventListener("DOMContentLoaded", () => {
    const modal = document.getElementById("confirm-modal");
    const overlay = document.getElementById("confirm-overlay");
    const messageEl = document.getElementById("confirm-message");
    const cancelButtons = modal?.querySelectorAll("[data-confirm-cancel]") ?? [];
    const acceptButton = modal?.querySelector("[data-confirm-accept]");
    let pendingForm = null;

    const closeModal = () => {
        if (!modal) return;
        modal.classList.add("hidden");
        document.body.classList.remove("overflow-hidden");
        pendingForm = null;
    };

    const openModal = (form) => {
        if (!modal) return;
        pendingForm = form;
        const text = form.dataset.confirmMessage || "Anda yakin ingin melanjutkan?";
        if (messageEl) {
            messageEl.textContent = text;
        }
        modal.classList.remove("hidden");
        document.body.classList.add("overflow-hidden");
    };

    document.querySelectorAll("form[data-confirm]").forEach((form) => {
        form.addEventListener("submit", (event) => {
            if (form.dataset.confirmed === "1") {
                return;
            }
            event.preventDefault();
            openModal(form);
        });
    });

    cancelButtons.forEach((btn) => btn.addEventListener("click", closeModal));
    overlay?.addEventListener("click", closeModal);

    acceptButton?.addEventListener("click", () => {
        if (!pendingForm) {
            closeModal();
            return;
        }
        pendingForm.dataset.confirmed = "1";
        pendingForm.submit();
        closeModal();
    });
});
