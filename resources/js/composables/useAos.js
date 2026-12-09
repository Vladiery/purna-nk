import { nextTick, onMounted } from "vue";

export function useAos(options = {}) {
    onMounted(async () => {
        if (window.matchMedia("(prefers-reduced-motion: reduce)").matches) {
            return;
        }

        const [{ default: AOS }] = await Promise.all([
            import("aos"),
            import("aos/dist/aos.css"),
        ]);

        await nextTick();

        AOS.init({
            duration: 600,
            easing: "ease-out-cubic",
            once: true,
            offset: 40,
            ...options,
        });

        AOS.refreshHard();
    });
}
