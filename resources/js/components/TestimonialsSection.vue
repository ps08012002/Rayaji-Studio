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
                <h2 class="text-2xl font-extrabold tracking-tight text-ink sm:text-3xl">
                    Testimoni Klien &amp; Mahasiswa
                </h2>
                <p class="mt-2 text-sm text-ink-secondary sm:text-base">
                    Ulasan nyata dari mereka yang telah mempercayakan tugas, website, dan instalasi jaringan kepada Rayaji Studio.
                </p>
            </div>

            <div class="mt-8 grid grid-cols-1 gap-5 sm:mt-10 md:grid-cols-2 lg:grid-cols-3">
                <article
                    v-for="item in testimonials"
                    :key="item.author"
                    class="studio-card flex flex-col justify-between rounded-xl p-5 sm:p-6"
                >
                    <div>
                        <div class="flex items-center gap-0.5" :aria-label="`Rating ${item.rating} dari 5 bintang`">
                            <Star
                                v-for="n in item.rating"
                                :key="n"
                                class="h-4 w-4 fill-star-gold text-star-gold"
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
            </div>
        </div>
    </section>
</template>
