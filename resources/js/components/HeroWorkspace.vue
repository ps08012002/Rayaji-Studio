<script setup>
import { Check } from 'lucide-vue-next';

defineProps({
    brand: {
        type: Object,
        required: true,
    },
});

const emit = defineEmits(['open-consult']);
</script>

<template>
    <section id="top" class="bg-hero-studio border-b border-border-soft">
        <div class="mx-auto max-w-6xl px-4 py-12 sm:px-6 sm:py-16 md:py-20 lg:px-8 lg:py-22">
            <div class="grid items-center gap-10 lg:grid-cols-12 lg:gap-8">
                <!-- Left Copy Column -->
                <div class="lg:col-span-6">
                    <h1 class="text-[1.85rem] leading-[1.2] font-extrabold tracking-tight text-ink sm:text-4xl lg:text-[2.65rem] lg:leading-[1.16]">
                        {{ brand.headline }}
                    </h1>

                    <p class="mt-4 max-w-xl text-sm leading-relaxed text-ink-secondary sm:mt-5 sm:text-base lg:text-[1.05rem]">
                        {{ brand.description }}
                    </p>

                    <!-- Responsive CTA Buttons (full-width stacked on tiny mobile, inline from sm+) -->
                    <div class="mt-6 flex flex-col gap-3 sm:mt-7 sm:flex-row sm:flex-wrap sm:items-center sm:gap-3.5">
                        <button
                            type="button"
                            class="inline-flex min-h-12 w-full items-center justify-center rounded-lg bg-btn-primary px-5 py-2.5 text-sm font-semibold text-btn-primary-text shadow-sm transition-colors hover:bg-btn-primary-hover sm:min-h-11 sm:w-auto"
                            @click="emit('open-consult')"
                        >
                            Konsultasi Sekarang
                        </button>
                        <a
                            href="#layanan"
                            class="inline-flex min-h-12 w-full items-center justify-center rounded-lg border border-border-soft bg-surface px-5 py-2.5 text-sm font-semibold text-ink shadow-xs transition-colors hover:border-sky-brand/60 hover:bg-pill sm:min-h-11 sm:w-auto"
                        >
                            Lihat Layanan
                        </a>
                    </div>

                    <!-- Responsive Trust Strip -->
                    <div class="mt-6 flex flex-wrap items-center gap-x-3 gap-y-2 rounded-xl border border-border-soft bg-surface/85 px-3.5 py-2.5 text-xs font-medium text-ink-secondary sm:mt-7 sm:inline-flex sm:rounded-lg sm:py-2 sm:text-[11.5px] xl:flex-nowrap">
                        <template v-for="(point, idx) in brand.trustPoints" :key="point">
                            <span class="inline-flex shrink-0 items-center gap-1.5">
                                <Check class="h-3.5 w-3.5 shrink-0 text-sky-accent" aria-hidden="true" />
                                <span>{{ point }}</span>
                            </span>
                            <span
                                v-if="idx < brand.trustPoints.length - 1"
                                class="hidden text-ink-muted/40 xl:inline"
                                aria-hidden="true"
                            >•</span>
                        </template>
                    </div>
                </div>

                <!-- Right Adaptive Isometric Tech Illustration Column -->
                <div class="lg:col-span-6">
                    <div class="mx-auto w-full max-w-xl sm:max-w-2xl lg:max-w-none">
                        <img
                            :src="brand.heroImage"
                            alt="Ilustrasi isometrik layanan Rayaji Studio: Laptop coding, AI Bot, CCTV, dan jaringan Access Point"
                            width="960"
                            height="640"
                            fetchpriority="high"
                            decoding="async"
                            class="theme-light-only mx-auto w-full object-contain mix-blend-multiply lg:-my-4 lg:w-[110%] lg:max-w-none"
                        >
                        <img
                            :src="brand.heroImageDark"
                            alt="Ilustrasi isometrik layanan Rayaji Studio: Laptop coding, AI Bot, CCTV, dan jaringan Access Point"
                            width="960"
                            height="640"
                            fetchpriority="high"
                            decoding="async"
                            class="theme-dark-only hero-dark-blend mx-auto w-full object-contain mix-blend-lighten lg:-my-6 lg:w-[112%] lg:max-w-none"
                        >
                    </div>
                </div>
            </div>
        </div>
    </section>
</template>
