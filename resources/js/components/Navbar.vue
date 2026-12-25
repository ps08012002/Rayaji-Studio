<script setup>
import { ref, onMounted, onUnmounted } from 'vue';
import { Menu, X, MessageCircle, Sun, Moon } from 'lucide-vue-next';

defineProps({
    brand: {
        type: Object,
        required: true,
    },
    resolvedTheme: {
        type: String,
        required: true,
    },
});

const emit = defineEmits(['open-consult', 'toggle-theme']);

const mobileOpen = ref(false);

const navLinks = [
    { label: 'Layanan', href: '/#layanan' },
    { label: 'Portofolio', href: '/#portofolio' },
    { label: 'Testimoni', href: '/#testimoni' },
    { label: 'Alur Kerja', href: '/#alur' },
];

const closeMenu = () => {
    mobileOpen.value = false;
};

const handleKeydown = (e) => {
    if (e.key === 'Escape' && mobileOpen.value) {
        closeMenu();
    }
};

onMounted(() => window.addEventListener('keydown', handleKeydown));
onUnmounted(() => window.removeEventListener('keydown', handleKeydown));
</script>

<template>
    <header class="sticky top-0 z-40 border-b border-border-soft bg-page/90 backdrop-blur-md">
        <div class="mx-auto flex max-w-6xl items-center justify-between gap-3 px-4 py-3 sm:px-6 lg:px-8">
            <!-- Adaptive Logo Lockup (dark navy logo in light mode, crisp white logo in dark mode) -->
            <a href="/" class="flex shrink-0 items-center gap-2.5 text-ink">
                <img
                    :src="brand.logos.clean"
                    alt="Logo Rayaji Studio"
                    class="theme-light-only h-9 w-9 object-contain sm:h-10 sm:w-10"
                >
                <img
                    :src="brand.logos.cleanLight"
                    alt="Logo Rayaji Studio"
                    class="theme-dark-only h-9 w-9 object-contain sm:h-10 sm:w-10"
                >
                <span class="flex flex-col leading-none">
                    <span class="text-[0.98rem] font-extrabold tracking-[0.06em] text-ink sm:text-[1.05rem]">
                        {{ brand.wordmarkPrimary }}
                    </span>
                    <span class="mt-0.5 text-[0.6rem] font-semibold tracking-[0.26em] text-sky-brand sm:text-[0.65rem]">
                        {{ brand.wordmarkSecondary }}
                    </span>
                </span>
            </a>

            <!-- Center Navigation (Desktop & Landscape Tablet) -->
            <nav aria-label="Navigasi utama" class="hidden items-center gap-6 md:flex lg:gap-8">
                <a
                    v-for="link in navLinks"
                    :key="link.href"
                    :href="link.href"
                    class="text-sm font-medium text-ink-secondary transition-colors hover:text-ink"
                >
                    {{ link.label }}
                </a>
            </nav>

            <!-- Right Controls: Theme Toggle + Primary CTA -->
            <div class="flex items-center gap-2 sm:gap-2.5">
                <!-- Accessible Two-State Light/Dark Mode Toggle -->
                <button
                    type="button"
                    class="inline-flex h-10 w-10 items-center justify-center rounded-lg border border-border-soft bg-surface text-ink transition-colors hover:border-sky-brand/60 hover:bg-pill sm:h-10 sm:w-auto sm:gap-2 sm:px-3"
                    :aria-pressed="resolvedTheme === 'dark'"
                    @click="emit('toggle-theme')"
                >
                    <span class="theme-light-inline items-center gap-1.5">
                        <Moon class="h-4 w-4 text-ink-secondary" aria-hidden="true" />
                        <span class="visually-hidden sm:not-sr-only sm:text-xs sm:font-semibold sm:text-ink">Gelap</span>
                        <span class="visually-hidden">Beralih ke mode gelap</span>
                    </span>
                    <span class="theme-dark-inline items-center gap-1.5">
                        <Sun class="h-4 w-4 text-star-gold" aria-hidden="true" />
                        <span class="visually-hidden sm:not-sr-only sm:text-xs sm:font-semibold sm:text-ink">Terang</span>
                        <span class="visually-hidden">Beralih ke mode terang</span>
                    </span>
                </button>

                <!-- Desktop CTA -->
                <button
                    type="button"
                    class="hidden min-h-10 items-center justify-center gap-2 rounded-lg bg-btn-primary px-4 py-2 text-sm font-semibold text-btn-primary-text transition-colors hover:bg-btn-primary-hover md:inline-flex"
                    @click="emit('open-consult')"
                >
                    <span>Konsultasi Gratis</span>
                    <MessageCircle class="h-4 w-4 opacity-85" aria-hidden="true" />
                </button>

                <!-- Mobile Menu Button -->
                <button
                    type="button"
                    class="inline-flex h-10 w-10 items-center justify-center rounded-lg border border-border-soft bg-surface text-ink transition-colors hover:bg-pill md:hidden"
                    :aria-expanded="mobileOpen"
                    aria-controls="mobile-nav"
                    aria-label="Buka menu navigasi"
                    @click="mobileOpen = !mobileOpen"
                >
                    <X v-if="mobileOpen" class="h-5 w-5" aria-hidden="true" />
                    <Menu v-else class="h-5 w-5" aria-hidden="true" />
                </button>
            </div>
        </div>

        <!-- Mobile Drawer -->
        <nav
            v-show="mobileOpen"
            id="mobile-nav"
            aria-label="Navigasi mobile"
            class="border-t border-border-soft bg-surface px-4 py-4 shadow-lg md:hidden"
        >
            <div class="flex flex-col gap-1.5">
                <a
                    v-for="link in navLinks"
                    :key="link.href"
                    :href="link.href"
                    class="flex min-h-11 items-center rounded-lg px-3.5 text-sm font-semibold text-ink transition-colors hover:bg-pill"
                    @click="closeMenu"
                >
                    {{ link.label }}
                </a>
                <button
                    type="button"
                    class="mt-2 inline-flex min-h-12 w-full items-center justify-center gap-2 rounded-lg bg-btn-primary px-4 py-2.5 text-sm font-semibold text-btn-primary-text transition-colors hover:bg-btn-primary-hover"
                    @click="closeMenu(); emit('open-consult')"
                >
                    <span>Konsultasi Gratis</span>
                    <MessageCircle class="h-4 w-4" aria-hidden="true" />
                </button>
            </div>
        </nav>
    </header>
</template>
