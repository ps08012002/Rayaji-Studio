<script setup>
import { ref, computed, watch, onMounted, onUnmounted } from 'vue';
import { ArrowRight, ChevronLeft, ChevronRight } from 'lucide-vue-next';

const props = defineProps({
    items: {
        type: Array,
        required: true,
    },
});

const emit = defineEmits(['inquire-project']);

const filters = [
    { id: 'all', label: 'Semua' },
    { id: 'web-bot', label: 'Web & Bot' },
    { id: 'joki-tugas', label: 'Joki Tugas' },
    { id: 'cctv-ap', label: 'CCTV & AP' },
];

const activeFilter = ref('all');
const trackRef = ref(null);
const currentIndex = ref(0);
const isPaused = ref(false);
const visibleCount = ref(3);

const thumbnailStageClass = (accent) => {
    const map = {
        blue: 'from-[#0E1E3B] via-[#17325E] to-[#1F4680]',
        espresso: 'from-[#1C1612] via-[#2E221A] to-[#423024]',
        emerald: 'from-[#09241E] via-[#0F3B31] to-[#165345]',
        cyan: 'from-[#0B1628] via-[#112642] to-[#17395E]',
    };
    return map[accent] || map.blue;
};

const thumbnailGlowClass = (accent) => {
    const map = {
        blue: 'bg-[radial-gradient(65%_70%_at_50%_0%,rgba(115,194,225,0.28)_0%,transparent_72%)]',
        espresso: 'bg-[radial-gradient(65%_70%_at_50%_0%,rgba(232,184,126,0.26)_0%,transparent_72%)]',
        emerald: 'bg-[radial-gradient(65%_70%_at_50%_0%,rgba(52,211,153,0.26)_0%,transparent_72%)]',
        cyan: 'bg-[radial-gradient(65%_70%_at_50%_0%,rgba(56,189,248,0.28)_0%,transparent_72%)]',
    };
    return map[accent] || map.blue;
};

let autoSlideTimer = null;
let scrollTick = null;

const visibleItems = computed(() => {
    if (activeFilter.value === 'all') {
        const featured = props.items.filter((item) => item.featured);
        return featured.length ? featured : props.items;
    }
    return props.items.filter((item) => item.category === activeFilter.value);
});

const maxIndex = computed(() => Math.max(0, visibleItems.value.length - visibleCount.value));
const canSlide = computed(() => maxIndex.value > 0);
const pageDots = computed(() => Array.from({ length: maxIndex.value + 1 }, (_, i) => i));

const updateVisibleCount = () => {
    if (typeof window === 'undefined') return;
    if (window.innerWidth >= 1024) {
        visibleCount.value = 3;
    } else if (window.innerWidth >= 640) {
        visibleCount.value = 2;
    } else {
        visibleCount.value = 1;
    }
    if (currentIndex.value > maxIndex.value) {
        currentIndex.value = maxIndex.value;
    }
};

const scrollToIndex = (index) => {
    const el = trackRef.value;
    if (!el || !el.children.length) return;
    const clamped = Math.max(0, Math.min(index, maxIndex.value));
    currentIndex.value = clamped;
    const targetCard = el.children[clamped];
    if (targetCard) {
        el.scrollTo({
            left: targetCard.offsetLeft,
            behavior: 'smooth',
        });
    }
};

const nextSlide = () => {
    if (!canSlide.value) return;
    const next = currentIndex.value >= maxIndex.value ? 0 : currentIndex.value + 1;
    scrollToIndex(next);
};

const prevSlide = () => {
    if (!canSlide.value) return;
    const prev = currentIndex.value <= 0 ? maxIndex.value : currentIndex.value - 1;
    scrollToIndex(prev);
};

const handleScroll = () => {
    if (scrollTick) clearTimeout(scrollTick);
    scrollTick = setTimeout(() => {
        const el = trackRef.value;
        if (!el || !el.children.length) return;
        const firstCard = el.children[0];
        const gap = 24;
        const step = firstCard.offsetWidth + gap;
        if (step > 0) {
            const idx = Math.round(el.scrollLeft / step);
            currentIndex.value = Math.max(0, Math.min(idx, maxIndex.value));
        }
    }, 80);
};

const stopAutoSlide = () => {
    if (autoSlideTimer) {
        clearInterval(autoSlideTimer);
        autoSlideTimer = null;
    }
};

const startAutoSlide = () => {
    stopAutoSlide();
    if (typeof window !== 'undefined' && window.matchMedia('(prefers-reduced-motion: reduce)').matches) {
        return;
    }
    autoSlideTimer = setInterval(() => {
        if (!isPaused.value && canSlide.value) {
            nextSlide();
        }
    }, 5000);
};

watch(activeFilter, () => {
    currentIndex.value = 0;
    if (trackRef.value) {
        trackRef.value.scrollTo({ left: 0, behavior: 'auto' });
    }
});

onMounted(() => {
    updateVisibleCount();
    window.addEventListener('resize', updateVisibleCount);
    startAutoSlide();
});

onUnmounted(() => {
    window.removeEventListener('resize', updateVisibleCount);
    stopAutoSlide();
    if (scrollTick) clearTimeout(scrollTick);
});
</script>

<template>
    <section id="portofolio" class="border-y border-border-soft bg-section-alt py-14 sm:py-16 md:py-22">
        <div class="mx-auto max-w-6xl px-4 sm:px-6 lg:px-8">
            <div class="text-center">
                <p class="text-xs font-semibold tracking-[0.16em] text-ink-muted uppercase">
                    Portofolio
                </p>
                <h2 class="mt-2 text-2xl font-extrabold tracking-tight text-ink sm:text-3xl">
                    Karya Pilihan Kami
                </h2>
                <p class="mt-2 text-sm text-ink-secondary sm:text-base">
                    Beberapa aplikasi web &amp; AI bot yang telah kami rancang dan bangun
                </p>

                <!-- Filter Pills -->
                <div
                    role="group"
                    aria-label="Filter portofolio proyek"
                    class="mt-6 flex flex-wrap items-center justify-center gap-2"
                >
                    <button
                        v-for="filter in filters"
                        :key="filter.id"
                        type="button"
                        :aria-pressed="activeFilter === filter.id"
                        :class="[
                            'min-h-10 rounded-lg px-4 py-1.5 text-sm font-medium transition-colors sm:min-h-9',
                            activeFilter === filter.id
                                ? 'bg-btn-primary text-btn-primary-text shadow-xs'
                                : 'border border-border-soft bg-surface text-ink-secondary hover:border-sky-brand/60 hover:text-ink',
                        ]"
                        @click="activeFilter = filter.id"
                    >
                        {{ filter.label }}
                    </button>
                </div>
            </div>

            <!-- Empty State -->
            <div
                v-if="!visibleItems.length"
                class="mx-auto mt-9 max-w-md rounded-xl border border-border-soft bg-surface px-6 py-8 text-center"
            >
                <p class="text-sm font-semibold text-ink">
                    Belum ada proyek di kategori ini
                </p>
                <p class="mt-1 text-xs text-ink-secondary">
                    Dokumentasi proyek lainnya akan segera ditambahkan.
                </p>
            </div>

            <!-- Horizontal Auto-Sliding Carousel -->
            <div
                v-else
                class="relative mt-9"
                @mouseenter="isPaused = true"
                @mouseleave="isPaused = false"
                @focusin="isPaused = true"
                @focusout="isPaused = false"
            >
                <!-- Desktop Flanking Prev / Next Controls -->
                <button
                    v-if="canSlide"
                    type="button"
                    aria-label="Geser portofolio sebelumnya"
                    class="absolute top-1/2 -left-4 z-10 hidden h-11 w-11 -translate-y-1/2 items-center justify-center rounded-full border border-border-soft bg-surface text-ink shadow-md transition-all hover:scale-105 hover:border-sky-brand/70 hover:text-sky-accent xl:-left-5 lg:inline-flex"
                    @click="prevSlide"
                >
                    <ChevronLeft class="h-5 w-5" aria-hidden="true" />
                </button>

                <button
                    v-if="canSlide"
                    type="button"
                    aria-label="Geser portofolio berikutnya"
                    class="absolute top-1/2 -right-4 z-10 hidden h-11 w-11 -translate-y-1/2 items-center justify-center rounded-full border border-border-soft bg-surface text-ink shadow-md transition-all hover:scale-105 hover:border-sky-brand/70 hover:text-sky-accent xl:-right-5 lg:inline-flex"
                    @click="nextSlide"
                >
                    <ChevronRight class="h-5 w-5" aria-hidden="true" />
                </button>

                <!-- Scroll-Snap Track -->
                <div
                    ref="trackRef"
                    :class="[
                        'portfolio-track flex snap-x snap-mandatory gap-6 overflow-x-auto scroll-smooth py-1',
                        !canSlide && visibleItems.length <= 2 ? 'sm:justify-center' : '',
                    ]"
                    @scroll.passive="handleScroll"
                >
                    <article
                        v-for="project in visibleItems"
                        :key="project.id"
                        class="studio-card group flex w-full shrink-0 snap-start flex-col overflow-hidden rounded-xl transition-all duration-200 hover:-translate-y-0.5 hover:border-sky-brand/70 sm:w-[calc((100%-24px)/2)] lg:w-[calc((100%-48px)/3)]"
                    >
                        <a
                            :href="`/portfolio/${project.id}`"
                            :class="[
                                'relative block aspect-16/10 w-full overflow-hidden border-b border-border-soft bg-gradient-to-br px-4 pt-4 sm:px-5 sm:pt-5',
                                thumbnailStageClass(project.accent),
                            ]"
                        >
                            <!-- Subtle per-project studio ambient glow -->
                            <div
                                aria-hidden="true"
                                :class="['pointer-events-none absolute inset-0', thumbnailGlowClass(project.accent)]"
                            ></div>

                            <!-- Unified Floating Browser Frame -->
                            <div class="relative flex h-full w-full flex-col overflow-hidden rounded-t-lg border border-b-0 border-white/18 bg-[#0B1526] shadow-[0_14px_32px_rgba(0,0,0,0.42)] transition-transform duration-500 ease-out group-hover:-translate-y-1 group-hover:scale-[1.015]">
                                <div class="flex h-5 shrink-0 items-center gap-1 border-b border-white/10 bg-[#111E36]/95 px-2.5">
                                    <span class="h-1.5 w-1.5 rounded-full bg-white/30" aria-hidden="true"></span>
                                    <span class="h-1.5 w-1.5 rounded-full bg-white/30" aria-hidden="true"></span>
                                    <span class="h-1.5 w-1.5 rounded-full bg-white/30" aria-hidden="true"></span>
                                </div>
                                <div class="relative flex-1 overflow-hidden bg-[#0A1324]">
                                    <img
                                        :src="project.image"
                                        :alt="project.title"
                                        loading="lazy"
                                        class="h-full w-full object-cover object-top"
                                    >
                                </div>
                            </div>
                        </a>

                        <div class="flex flex-1 flex-col justify-between p-5 sm:p-6">
                            <div>
                                <div class="flex items-center justify-between gap-2">
                                    <span class="text-xs font-semibold text-sky-accent">
                                        {{ project.badge }}
                                    </span>
                                    <span v-if="project.year" class="text-xs text-ink-muted">
                                        {{ project.year }}
                                    </span>
                                </div>

                                <h3 class="mt-2 text-base font-bold leading-snug text-ink sm:text-[17px]">
                                    <a
                                        :href="`/portfolio/${project.id}`"
                                        class="transition-colors hover:text-sky-accent"
                                    >
                                        {{ project.title }}
                                    </a>
                                </h3>
                                <p class="mt-2 text-sm leading-relaxed text-ink-secondary">
                                    {{ project.summary }}
                                </p>
                            </div>

                            <div class="mt-5 flex items-center justify-between gap-3 border-t border-border-soft pt-4">
                                <a
                                    :href="`/portfolio/${project.id}`"
                                    class="inline-flex min-h-9 items-center gap-1.5 rounded-lg bg-btn-primary px-4 py-1.5 text-xs font-semibold text-btn-primary-text transition-colors hover:bg-btn-primary-hover"
                                >
                                    <span>Detail</span>
                                    <ArrowRight class="h-3.5 w-3.5 transition-transform duration-200 group-hover:translate-x-0.5" aria-hidden="true" />
                                </a>

                                <button
                                    type="button"
                                    class="text-xs font-medium text-ink-muted transition-colors hover:text-ink"
                                    @click="emit('inquire-project', project.title)"
                                >
                                    Tanya proyek serupa
                                </button>
                            </div>
                        </div>
                    </article>
                </div>

                <!-- Bottom Controls: Mobile Arrows + Slide Indicators -->
                <div
                    v-if="canSlide"
                    class="mt-6 flex items-center justify-center gap-3"
                >
                    <button
                        type="button"
                        aria-label="Portofolio sebelumnya"
                        class="inline-flex h-9 w-9 items-center justify-center rounded-full border border-border-soft bg-surface text-ink transition-colors hover:border-sky-brand/70 hover:text-sky-accent lg:hidden"
                        @click="prevSlide"
                    >
                        <ChevronLeft class="h-4 w-4" aria-hidden="true" />
                    </button>

                    <div role="tablist" aria-label="Navigasi slide portofolio" class="flex items-center gap-2">
                        <button
                            v-for="dot in pageDots"
                            :key="dot"
                            type="button"
                            role="tab"
                            :aria-selected="currentIndex === dot"
                            :aria-label="`Geser ke posisi ${dot + 1}`"
                            :class="[
                                'h-2 rounded-full transition-all duration-300',
                                currentIndex === dot
                                    ? 'w-7 bg-btn-primary'
                                    : 'w-2 bg-border-soft hover:bg-sky-brand/70',
                            ]"
                            @click="scrollToIndex(dot)"
                        />
                    </div>

                    <button
                        type="button"
                        aria-label="Portofolio berikutnya"
                        class="inline-flex h-9 w-9 items-center justify-center rounded-full border border-border-soft bg-surface text-ink transition-colors hover:border-sky-brand/70 hover:text-sky-accent lg:hidden"
                        @click="nextSlide"
                    >
                        <ChevronRight class="h-4 w-4" aria-hidden="true" />
                    </button>
                </div>
            </div>
        </div>
    </section>
</template>

<style scoped>
.portfolio-track {
    scrollbar-width: none;
    -ms-overflow-style: none;
}

.portfolio-track::-webkit-scrollbar {
    display: none;
}
</style>
