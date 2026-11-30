import { computed } from "vue";
import { usePage } from "@inertiajs/vue3";

/**
 * Ubah nomor telepon lokal menjadi format internasional.
 * "0812-3456-7890" -> "+6281234567890", "6281234567890" -> "+6281234567890"
 */
export function nomorTeleponInternasional(nomorTelepon) {
    const nomorTernormalisasi = String(nomorTelepon ?? "").replace(/[^\d+]/g, "");

    if (nomorTernormalisasi.startsWith("+")) {
        return nomorTernormalisasi;
    }

    if (nomorTernormalisasi.startsWith("0")) {
        return `+62${nomorTernormalisasi.slice(1)}`;
    }

    if (nomorTernormalisasi.startsWith("62")) {
        return `+${nomorTernormalisasi}`;
    }

    return nomorTernormalisasi;
}

/**
 * Ambil kontak sekretariat dari prop `siteSettings` yang dibagikan
 * HandleInertiaRequests, supaya tidak ada nilai kontak yang ditulis ulang
 * di tiap komponen.
 */
export function useSiteSettings() {
    const page = usePage();

    const pengaturanSitus = computed(() => page.props.siteSettings ?? {});

    const email = computed(() => pengaturanSitus.value.email ?? "");
    const telepon = computed(() => pengaturanSitus.value.telepon ?? "");
    const whatsapp = computed(() => pengaturanSitus.value.whatsapp ?? "");
    const jamLayanan = computed(() => pengaturanSitus.value.jam_layanan ?? "");
    const alamatSekretariat = computed(() => pengaturanSitus.value.alamat_sekretariat ?? "");
    const heroLabel = computed(() => pengaturanSitus.value.hero_label ?? "");
    const heroTitle = computed(() => pengaturanSitus.value.hero_title ?? "");
    const heroText = computed(() => pengaturanSitus.value.hero_text ?? "");
    const heroButton = computed(() => pengaturanSitus.value.hero_button ?? "");
    const heroHref = computed(() => pengaturanSitus.value.hero_href ?? "");
    const heroImage = computed(() => pengaturanSitus.value.hero_image ?? "");

    const tautanEmail = computed(() => (email.value ? `mailto:${email.value}` : ""));

    const tautanTelepon = computed(() => {
        const nomorInternasional = nomorTeleponInternasional(telepon.value);

        return nomorInternasional ? `tel:${nomorInternasional}` : "";
    });

    function tautanWhatsApp(pesan = "") {
        const nomorWhatsApp = String(whatsapp.value || telepon.value).replace(/\D/g, "");
        const alamatWhatsApp = nomorWhatsApp ? `https://wa.me/${nomorWhatsApp}` : "https://wa.me/";

        return pesan ? `${alamatWhatsApp}?text=${encodeURIComponent(pesan)}` : alamatWhatsApp;
    }

    return {
        email,
        telepon,
        whatsapp,
        jamLayanan,
        alamatSekretariat,
        heroLabel,
        heroTitle,
        heroText,
        heroButton,
        heroHref,
        heroImage,
        tautanEmail,
        tautanTelepon,
        tautanWhatsApp,
    };
}
