import { ref, onMounted, onUnmounted } from 'vue';

export function useScrollHeader(threshold = 10) {
    const isScrolled = ref(false);
    const scrollY = ref(0);

    const handleScroll = () => {
        scrollY.value = window.scrollY;
        isScrolled.value = window.scrollY > threshold;
    };

    onMounted(() => {
        window.addEventListener('scroll', handleScroll, { passive: true });
        handleScroll(); // Check initial state
    });

    onUnmounted(() => {
        window.removeEventListener('scroll', handleScroll);
    });

    return {
        isScrolled,
        scrollY,
    };
}
