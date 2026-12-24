<script setup>
import { ArrowRight } from 'lucide-vue-next';

defineProps({
    workflow: {
        type: Array,
        required: true,
    },
});
</script>

<template>
    <section id="alur" class="border-t border-border-soft bg-section-alt py-14 sm:py-16 md:py-22">
        <div class="mx-auto max-w-6xl px-4 sm:px-6 lg:px-8">
            <div class="text-center">
                <h2 class="text-2xl font-extrabold tracking-tight text-ink sm:text-3xl">
                    Alur Kerja Kami
                </h2>
                <p class="mt-2 text-sm text-ink-secondary sm:text-base">
                    Proses pengerjaan terstruktur dari awal hingga selesai
                </p>
            </div>

            <!-- Mobile: clean vertical cards; Desktop: open horizontal sequence with arrows -->
            <ol class="mt-8 grid grid-cols-1 gap-4 sm:mt-10 sm:grid-cols-2 lg:grid-cols-4 lg:gap-4">
                <li
                    v-for="(item, index) in workflow"
                    :key="item.step"
                    class="relative flex items-start justify-center rounded-xl border border-border-soft bg-surface p-5 text-center lg:rounded-none lg:border-0 lg:bg-transparent lg:p-0"
                >
                    <div class="mx-auto max-w-[240px] px-1">
                        <h3 class="text-base font-bold text-ink">
                            {{ item.step }}. {{ item.title }}
                        </h3>
                        <p class="mt-1.5 text-xs leading-relaxed text-ink-secondary sm:text-sm">
                            {{ item.description }}
                        </p>
                    </div>

                    <ArrowRight
                        v-if="index < workflow.length - 1"
                        class="pointer-events-none absolute top-3 -right-3 hidden h-4 w-4 text-ink-muted/50 lg:block"
                        aria-hidden="true"
                    />
                </li>
            </ol>
        </div>
    </section>
</template>
