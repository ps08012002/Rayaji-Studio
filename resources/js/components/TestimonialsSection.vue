<script setup>
import { Star } from 'lucide-vue-next';

defineProps({
    testimonials: {
        type: Array,
        required: true,
    },
});
</script>

<template>
    <section id="testimoni" class="bg-page py-14 sm:py-16 md:py-22">
        <div class="mx-auto max-w-6xl px-4 sm:px-6 lg:px-8">
            <div class="mx-auto max-w-2xl text-center">
                <p class="text-xs font-semibold tracking-[0.16em] text-ink-muted uppercase">
                    Testimoni
                </p>
                <h2 class="mt-2 text-2xl font-extrabold tracking-tight text-ink sm:text-3xl">
                    Testimoni Klien &amp; Mahasiswa
                </h2>
                <p class="mt-2 text-sm text-ink-secondary sm:text-base">
                    Ulasan nyata dari mereka yang telah mempercayakan tugas, website, dan instalasi jaringan kepada Rayaji Studio.
                </p>
            </div>
        </div>

        <!-- Continuous Smooth Infinite Marquee (pauses on hover/focus) -->
        <div class="testimonial-marquee-viewport relative mx-auto mt-9 max-w-7xl overflow-hidden py-2 sm:mt-11">
            <div class="testimonial-marquee-track flex w-max gap-5">
                <!-- Original set -->
                <article
                    v-for="item in testimonials"
                    :key="`orig-${item.author}`"
                    class="studio-card flex w-[310px] shrink-0 flex-col justify-between rounded-xl p-5 sm:w-[360px] sm:p-6"
                >
                    <div>
                        <div class="flex items-center gap-0.5" :aria-label="`Rating ${item.rating} dari 5 bintang`">
                            <Star
                                v-for="n in 5"
                                :key="n"
                                :class="[
                                    'h-4 w-4',
                                    n <= item.rating
                                        ? 'fill-star-gold text-star-gold'
                                        : 'text-border-soft',
                                ]"
                                aria-hidden="true"
                            />
                        </div>

                        <blockquote class="mt-3.5 text-sm leading-relaxed text-ink-secondary">
                            &ldquo;{{ item.quote }}&rdquo;
                        </blockquote>
                    </div>

                    <div class="mt-6 flex flex-wrap items-end justify-between gap-2.5 border-t border-border-soft pt-4">
                        <div>
                            <p class="text-sm font-bold text-ink">{{ item.author }}</p>
                            <p class="text-xs text-ink-muted">{{ item.role }}</p>
                        </div>
                        <span class="shrink-0 rounded-md bg-pill px-2.5 py-1 text-[11px] font-semibold text-ink-secondary">
                            {{ item.badge }}
                        </span>
                    </div>
                </article>

                <!-- Seamless loop duplicate (hidden from screen readers) -->
                <article
                    v-for="item in testimonials"
                    :key="`dup-${item.author}`"
                    aria-hidden="true"
                    class="studio-card flex w-[310px] shrink-0 flex-col justify-between rounded-xl p-5 sm:w-[360px] sm:p-6"
                >
                    <div>
                        <div class="flex items-center gap-0.5">
                            <Star
                                v-for="n in 5"
                                :key="n"
                                :class="[
                                    'h-4 w-4',
                                    n <= item.rating
                                        ? 'fill-star-gold text-star-gold'
                                        : 'text-border-soft',
                                ]"
                            />
                        </div>

                        <blockquote class="mt-3.5 text-sm leading-relaxed text-ink-secondary">
                            &ldquo;{{ item.quote }}&rdquo;
                        </blockquote>
                    </div>

                    <div class="mt-6 flex flex-wrap items-end justify-between gap-2.5 border-t border-border-soft pt-4">
                        <div>
                            <p class="text-sm font-bold text-ink">{{ item.author }}</p>
                            <p class="text-xs text-ink-muted">{{ item.role }}</p>
                        </div>
                        <span class="shrink-0 rounded-md bg-pill px-2.5 py-1 text-[11px] font-semibold text-ink-secondary">
                            {{ item.badge }}
                        </span>
                    </div>
                </article>
            </div>
        </div>
    </section>
</template>

<style scoped>
.testimonial-marquee-viewport {
    -webkit-mask-image: linear-gradient(to right, transparent 0%, #000 6%, #000 94%, transparent 100%);
    mask-image: linear-gradient(to right, transparent 0%, #000 6%, #000 94%, transparent 100%);
}

.testimonial-marquee-track {
    animation: testimonial-scroll 58s linear infinite;
    will-change: transform;
}

.testimonial-marquee-viewport:hover .testimonial-marquee-track,
.testimonial-marquee-viewport:focus-within .testimonial-marquee-track {
    animation-play-state: paused;
}

@keyframes testimonial-scroll {
    0% {
        transform: translate3d(0, 0, 0);
    }
    100% {
        transform: translate3d(calc(-50% - 10px), 0, 0);
    }
}

@media (prefers-reduced-motion: reduce) {
    .testimonial-marquee-viewport {
        overflow-x: auto;
        -webkit-mask-image: none;
        mask-image: none;
    }

    .testimonial-marquee-track {
        animation: none;
    }
}
</style>
