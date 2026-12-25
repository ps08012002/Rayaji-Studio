<script setup>
import { ref, computed, onUnmounted } from 'vue';
import {
    ArrowLeft,
    ArrowRight,
    ArrowUpRight,
    ChevronLeft,
    ChevronRight,
    Code2,
    Maximize2,
    X,
} from 'lucide-vue-next';

const props = defineProps({
    project: {
        type: Object,
        required: true,
    },
    otherProjects: {
        type: Array,
        default: () => [],
    },
});

const emit = defineEmits(['inquire-project']);

const gallery = computed(() => {
    if (Array.isArray(props.project.gallery) && props.project.gallery.length) {
        return props.project.gallery;
    }
    return props.project.image
        ? [{ src: props.project.image, title: props.project.title, caption: '' }]
        : [];
});

// Collage shows up to 4 screens in a balanced 2x2 showcase frame
const collageSlides = computed(() => gallery.value.slice(0, 4));

const lightboxRef = ref(null);
const activeIndex = ref(0);
const activeSlide = computed(() => gallery.value[activeIndex.value] || null);

const formatIndex = (n) => String(n).padStart(2, '0');

const lockScroll = () => {
    const scrollbarWidth = window.innerWidth - document.documentElement.clientWidth;
    if (scrollbarWidth > 0) {
        document.body.style.paddingRight = `${scrollbarWidth}px`;
    }
    document.documentElement.classList.add('modal-scroll-lock');
    document.body.classList.add('modal-scroll-lock');
};

const unlockScroll = () => {
    document.documentElement.classList.remove('modal-scroll-lock');
    document.body.classList.remove('modal-scroll-lock');
    document.body.style.paddingRight = '';
};

const nextSlide = () => {
    if (gallery.value.length <= 1) return;
    activeIndex.value = (activeIndex.value + 1) % gallery.value.length;
};

const prevSlide = () => {
    if (gallery.value.length <= 1) return;
    activeIndex.value = (activeIndex.value - 1 + gallery.value.length) % gallery.value.length;
};

const handleKeydown = (e) => {
    if (!lightboxRef.value?.open || gallery.value.length <= 1) return;
    if (e.key === 'ArrowRight') {
        e.preventDefault();
        nextSlide();
    } else if (e.key === 'ArrowLeft') {
        e.preventDefault();
        prevSlide();
    }
};

const openLightbox = (idx) => {
    activeIndex.value = idx;
    if (lightboxRef.value && !lightboxRef.value.open) {
        lockScroll();
        lightboxRef.value.showModal();
        window.addEventListener('keydown', handleKeydown);
    }
};

const closeLightbox = () => {
    window.removeEventListener('keydown', handleKeydown);
    lightboxRef.value?.close();
    unlockScroll();
};

const handleLightboxClose = () => {
    window.removeEventListener('keydown', handleKeydown);
    unlockScroll();
};

const handleBackdropClick = (e) => {
    if (e.target === lightboxRef.value) {
        closeLightbox();
    }
};

onUnmounted(() => {
    window.removeEventListener('keydown', handleKeydown);
    unlockScroll();
});
</script>

<template>
    <div>
        <!-- Hero Overview + Visual Collage Showcase -->
        <section class="bg-hero-studio border-b border-border-soft pt-8 pb-14 sm:pt-10 sm:pb-16 md:pt-12 md:pb-20">
            <div class="mx-auto max-w-6xl px-4 sm:px-6 lg:px-8">
                <!-- Top Breadcrumb Bar -->
                <div class="flex flex-wrap items-center gap-3 text-xs sm:text-sm">
                    <a
                        href="/#portofolio"
                        class="inline-flex min-h-9 items-center gap-1.5 rounded-lg border border-border-soft bg-surface px-3.5 py-1.5 font-semibold text-ink transition-colors hover:border-sky-brand/70 hover:text-sky-accent"
                    >
                        <ArrowLeft class="h-4 w-4" aria-hidden="true" />
                        <span>Kembali</span>
                    </a>
                    <nav aria-label="Breadcrumb" class="flex items-center gap-2 text-ink-muted">
                        <a href="/#portofolio" class="transition-colors hover:text-ink">Portofolio</a>
                        <span aria-hidden="true">/</span>
                        <span class="font-medium text-ink">{{ project.title }}</span>
                    </nav>
                </div>

                <!-- 2-Column Editorial Hero -->
                <div class="mt-8 grid items-center gap-10 lg:mt-10 lg:grid-cols-12 lg:gap-12">
                    <!-- Left: Narrative + Tech Stack + CTA -->
                    <div class="lg:col-span-6">
                        <div class="flex items-center gap-2 text-xs font-semibold">
                            <span class="text-sky-accent">{{ project.badge }}</span>
                            <span v-if="project.year" class="text-ink-muted">• {{ project.year }}</span>
                        </div>

                        <h1 class="mt-2.5 text-3xl font-extrabold leading-tight tracking-tight text-ink sm:text-4xl">
                            {{ project.title }}
                        </h1>

                        <p class="mt-4 text-sm leading-relaxed text-ink-secondary sm:text-base">
                            {{ project.description || project.summary }}
                        </p>

                        <!-- Technologies Used -->
                        <div v-if="project.techStack?.length" class="mt-7">
                            <h2 class="flex items-center gap-2 text-xs font-semibold tracking-[0.14em] text-ink-muted uppercase">
                                <Code2 class="h-4 w-4 text-sky-accent" aria-hidden="true" />
                                <span>Teknologi yang Digunakan</span>
                            </h2>
                            <div class="mt-3 flex flex-wrap gap-2">
                                <span
                                    v-for="tech in project.techStack"
                                    :key="tech"
                                    class="rounded-lg border border-border-soft bg-surface px-3 py-1.5 text-xs font-medium text-ink-secondary"
                                >
                                    {{ tech }}
                                </span>
                            </div>
                        </div>

                        <!-- Actions -->
                        <div class="mt-8 flex flex-wrap items-center gap-3">
                            <button
                                type="button"
                                class="inline-flex min-h-11 items-center justify-center gap-2 rounded-lg bg-btn-primary px-6 py-2.5 text-sm font-semibold text-btn-primary-text shadow-xs transition-colors hover:bg-btn-primary-hover"
                                @click="emit('inquire-project', project.title)"
                            >
                                <span>Tanya Proyek Serupa</span>
                                <ArrowUpRight class="h-4 w-4" aria-hidden="true" />
                            </button>
                            <a
                                href="#galeri-tampilan"
                                class="inline-flex min-h-11 items-center justify-center gap-1.5 rounded-lg border border-border-soft bg-surface px-5 py-2.5 text-sm font-semibold text-ink transition-colors hover:border-sky-brand/70 hover:text-sky-accent"
                            >
                                <span>Lihat Galeri</span>
                                <ArrowRight class="h-4 w-4" aria-hidden="true" />
                            </a>
                        </div>
                    </div>

                    <!-- Right: Multi-Screen Showcase Collage Card -->
                    <div class="lg:col-span-6">
                        <div class="studio-card overflow-hidden rounded-2xl p-2.5 sm:p-3">
                            <div
                                :class="[
                                    'grid gap-2 sm:gap-2.5',
                                    collageSlides.length === 1 ? 'grid-cols-1' : 'grid-cols-2',
                                ]"
                            >
                                <button
                                    v-for="(slide, idx) in collageSlides"
                                    :key="slide.src"
                                    type="button"
                                    :aria-label="`Perbesar ${slide.title}`"
                                    :class="[
                                        'group relative aspect-16/10 overflow-hidden rounded-xl border border-border-soft bg-section-alt text-left focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-sky-accent',
                                        collageSlides.length === 3 && idx === 0 ? 'col-span-2' : '',
                                    ]"
                                    @click="openLightbox(idx)"
                                >
                                    <img
                                        :src="slide.src"
                                        :alt="`${project.title} — ${slide.title}`"
                                        class="h-full w-full object-cover object-top transition-transform duration-300 group-hover:scale-[1.04]"
                                    >
                                    <span class="pointer-events-none absolute inset-x-0 bottom-0 bg-gradient-to-t from-[#0E1C36]/80 via-[#0E1C36]/30 to-transparent px-2.5 pt-5 pb-2 text-[11px] font-semibold text-white opacity-0 transition-opacity duration-200 group-hover:opacity-100">
                                        {{ slide.title }}
                                    </span>
                                </button>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </section>

        <!-- What Was Built -->
        <section v-if="project.highlights?.length" class="bg-page py-14 sm:py-16">
            <div class="mx-auto max-w-6xl px-4 sm:px-6 lg:px-8">
                <div class="max-w-2xl">
                    <p class="text-xs font-semibold tracking-[0.16em] text-ink-muted uppercase">
                        Ruang Lingkup
                    </p>
                    <h2 class="mt-2 text-2xl font-extrabold tracking-tight text-ink sm:text-[1.75rem]">
                        Yang Sudah Dibangun
                    </h2>
                </div>

                <ol class="mt-8 grid gap-4 sm:grid-cols-2 lg:grid-cols-3">
                    <li
                        v-for="(item, idx) in project.highlights"
                        :key="item"
                        class="studio-card flex items-start gap-3.5 rounded-xl p-5"
                    >
                        <span class="font-mono text-xs font-bold text-sky-accent">
                            {{ formatIndex(idx + 1) }}
                        </span>
                        <p class="text-sm leading-relaxed text-ink-secondary">
                            {{ item }}
                        </p>
                    </li>
                </ol>
            </div>
        </section>

        <!-- Full-Clarity Screen Gallery -->
        <section id="galeri-tampilan" class="border-y border-border-soft bg-section-alt py-14 sm:py-16 md:py-20">
            <div class="mx-auto max-w-6xl px-4 sm:px-6 lg:px-8">
                <div class="flex flex-col justify-between gap-2 sm:flex-row sm:items-end">
                    <div>
                        <p class="text-xs font-semibold tracking-[0.16em] text-ink-muted uppercase">
                            Galeri Tampilan
                        </p>
                        <h2 class="mt-2 text-2xl font-extrabold tracking-tight text-ink sm:text-[1.75rem]">
                            Cuplikan Antarmuka Aplikasi
                        </h2>
                    </div>
                    <p class="text-xs text-ink-muted sm:text-sm">
                        Klik gambar mana saja untuk melihat ukuran penuh
                    </p>
                </div>

                <div class="mt-8 grid grid-cols-1 gap-6 md:grid-cols-2">
                    <figure
                        v-for="(slide, idx) in gallery"
                        :key="slide.src"
                        class="studio-card group flex flex-col overflow-hidden rounded-xl transition-all hover:-translate-y-0.5 hover:border-sky-brand/70"
                    >
                        <button
                            type="button"
                            :aria-label="`Perbesar tampilan ${slide.title}`"
                            class="relative aspect-16/10 w-full cursor-zoom-in overflow-hidden border-b border-border-soft bg-[#0B1526] text-left focus-visible:outline-2 focus-visible:outline-offset-[-2px] focus-visible:outline-sky-accent"
                            @click="openLightbox(idx)"
                        >
                            <img
                                :src="slide.src"
                                :alt="`${project.title} — ${slide.title}`"
                                loading="lazy"
                                class="h-full w-full object-contain transition-transform duration-300 group-hover:scale-[1.015]"
                            >
                            <span class="pointer-events-none absolute top-3 right-3 inline-flex h-8 w-8 items-center justify-center rounded-lg bg-[#0E1C36]/75 text-white opacity-0 backdrop-blur-xs transition-opacity group-hover:opacity-100">
                                <Maximize2 class="h-4 w-4" aria-hidden="true" />
                            </span>
                        </button>

                        <figcaption class="flex flex-1 flex-col justify-between p-5">
                            <div>
                                <div class="flex items-center gap-2">
                                    <span class="font-mono text-xs font-semibold text-sky-accent">
                                        {{ formatIndex(idx + 1) }}
                                    </span>
                                    <h3 class="text-sm font-bold text-ink sm:text-base">
                                        {{ slide.title }}
                                    </h3>
                                </div>
                                <p v-if="slide.caption" class="mt-1.5 text-xs leading-relaxed text-ink-secondary sm:text-sm">
                                    {{ slide.caption }}
                                </p>
                            </div>
                        </figcaption>
                    </figure>
                </div>
            </div>
        </section>

        <!-- Other Projects -->
        <section v-if="otherProjects.length" class="bg-page py-14 sm:py-16">
            <div class="mx-auto max-w-6xl px-4 sm:px-6 lg:px-8">
                <div class="flex items-center justify-between gap-4">
                    <div>
                        <p class="text-xs font-semibold tracking-[0.16em] text-ink-muted uppercase">
                            Eksplorasi Lainnya
                        </p>
                        <h2 class="mt-1.5 text-xl font-extrabold tracking-tight text-ink sm:text-2xl">
                            Proyek Lainnya
                        </h2>
                    </div>
                    <a
                        href="/#portofolio"
                        class="text-sm font-semibold text-sky-accent transition-colors hover:text-ink"
                    >
                        Semua portofolio →
                    </a>
                </div>

                <div class="mt-7 grid grid-cols-1 gap-6 sm:grid-cols-2">
                    <a
                        v-for="item in otherProjects"
                        :key="item.id"
                        :href="`/portfolio/${item.id}`"
                        class="studio-card group flex flex-col overflow-hidden rounded-xl transition-all hover:-translate-y-0.5 hover:border-sky-brand/70 sm:flex-row"
                    >
                        <div class="aspect-16/10 w-full shrink-0 overflow-hidden bg-section-alt sm:aspect-auto sm:w-48">
                            <img
                                :src="item.image"
                                :alt="item.title"
                                loading="lazy"
                                class="h-full w-full object-cover object-top transition-transform duration-300 group-hover:scale-[1.03]"
                            >
                        </div>
                        <div class="flex flex-1 flex-col justify-between p-5">
                            <div>
                                <span class="text-xs font-semibold text-sky-accent">{{ item.badge }}</span>
                                <h3 class="mt-1 text-base font-bold text-ink transition-colors group-hover:text-sky-accent">
                                    {{ item.title }}
                                </h3>
                                <p class="mt-1.5 line-clamp-2 text-xs leading-relaxed text-ink-secondary">
                                    {{ item.summary }}
                                </p>
                            </div>
                            <span class="mt-3 inline-flex items-center gap-1 text-xs font-semibold text-ink group-hover:text-sky-accent">
                                <span>Lihat detail</span>
                                <ArrowRight class="h-3.5 w-3.5 transition-transform group-hover:translate-x-0.5" aria-hidden="true" />
                            </span>
                        </div>
                    </a>
                </div>
            </div>
        </section>

        <!-- Minimal Full-Screen Image Zoom Lightbox -->
        <dialog
            ref="lightboxRef"
            aria-label="Pratinjau gambar ukuran penuh"
            class="studio-dialog m-auto max-h-[94dvh] w-[min(96vw,1200px)] overflow-hidden rounded-2xl border border-white/12 bg-[#091220] p-0 text-white shadow-[0_30px_80px_rgba(0,0,0,0.65)]"
            @click="handleBackdropClick"
            @close="handleLightboxClose"
        >
            <div v-if="activeSlide" class="flex max-h-[94dvh] flex-col">
                <div class="flex items-center justify-between gap-4 border-b border-white/10 px-5 py-3.5">
                    <div class="flex min-w-0 items-center gap-2.5 text-xs sm:text-sm">
                        <span class="font-mono font-semibold text-[#73C2E1]">
                            {{ formatIndex(activeIndex + 1) }} / {{ formatIndex(gallery.length) }}
                        </span>
                        <span class="text-white/25" aria-hidden="true">|</span>
                        <span class="truncate font-semibold text-white">{{ activeSlide.title }}</span>
                    </div>
                    <button
                        type="button"
                        aria-label="Tutup pratinjau gambar"
                        class="inline-flex h-9 w-9 shrink-0 items-center justify-center rounded-lg border border-white/12 bg-white/6 text-slate-200 transition-colors hover:bg-white/15 hover:text-white"
                        @click="closeLightbox"
                    >
                        <X class="h-4.5 w-4.5" aria-hidden="true" />
                    </button>
                </div>

                <div class="relative flex flex-1 items-center justify-center overflow-hidden bg-[#060D18] p-3 sm:p-5">
                    <img
                        :key="activeSlide.src"
                        :src="activeSlide.src"
                        :alt="`${project.title} — ${activeSlide.title}`"
                        class="max-h-[76dvh] w-auto max-w-full rounded-lg object-contain"
                    >

                    <template v-if="gallery.length > 1">
                        <button
                            type="button"
                            aria-label="Gambar sebelumnya"
                            class="absolute top-1/2 left-3 inline-flex h-10 w-10 -translate-y-1/2 items-center justify-center rounded-full border border-white/15 bg-[#0E1C36]/85 text-white backdrop-blur-xs transition-colors hover:border-[#73C2E1]/60 hover:bg-[#162C52] sm:left-5"
                            @click="prevSlide"
                        >
                            <ChevronLeft class="h-5 w-5" aria-hidden="true" />
                        </button>
                        <button
                            type="button"
                            aria-label="Gambar berikutnya"
                            class="absolute top-1/2 right-3 inline-flex h-10 w-10 -translate-y-1/2 items-center justify-center rounded-full border border-white/15 bg-[#0E1C36]/85 text-white backdrop-blur-xs transition-colors hover:border-[#73C2E1]/60 hover:bg-[#162C52] sm:right-5"
                            @click="nextSlide"
                        >
                            <ChevronRight class="h-5 w-5" aria-hidden="true" />
                        </button>
                    </template>
                </div>

                <div v-if="activeSlide.caption" class="border-t border-white/10 px-5 py-3 text-center text-xs text-slate-300">
                    {{ activeSlide.caption }}
                </div>
            </div>
        </dialog>
    </div>
</template>
