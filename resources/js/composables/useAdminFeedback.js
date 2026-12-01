import { computed, reactive } from "vue";

const state = reactive({ confirmation: null });
let settleConfirmation = null;

export function confirmAction(options) {
    if (settleConfirmation) {
        settleConfirmation(false);
    }

    return new Promise((resolve) => {
        settleConfirmation = resolve;
        state.confirmation = {
            title: options.title || "Konfirmasi tindakan",
            message: options.message || "Apakah Anda yakin ingin melanjutkan?",
            confirmLabel: options.confirmLabel || "Ya, lanjutkan",
            cancelLabel: options.cancelLabel || "Batal",
            tone: options.tone || "danger",
        };
    });
}

export function useAdminFeedback() {
    function closeConfirmation(confirmed) {
        if (!settleConfirmation) {
            return;
        }

        const resolve = settleConfirmation;
        settleConfirmation = null;
        state.confirmation = null;
        resolve(confirmed);
    }

    return {
        confirmation: computed(() => state.confirmation),
        closeConfirmation,
    };
}
