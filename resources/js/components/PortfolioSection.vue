<script setup>
import { ref, computed } from 'vue';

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
    { id: 'tugas-sistem', label: 'Tugas/Sistem' },
    { id: 'cctv-ap', label: 'CCTV & AP' },
];

const activeFilter = ref('all');

const visibleItems = computed(() => {
    if (activeFilter.value === 'all') {
        const featured = props.items.filter((item) => item.featured);
        return featured.length ? featured : props.items;
    }
    return props.items.filter((item) => item.category === activeFilter.value);
});
</script>

<template>
    <section id="portofolio" class="border-y border-border-soft bg-section-alt py-14 sm:py-16 md:py-22">
        <div class="mx-auto max-w-6xl px-4 sm:px-6 lg:px-8">
            <div class="text-center">
                <h2 class="text-2xl font-extrabold tracking-tight text-ink sm:text-3xl">
                    Portofolio Proyek
                </h2>
                <p class="mt-2 text-sm text-ink-secondary sm:text-base">
                    Hasil karya dan instalasi terbaru dari tim kami
                </p>

                <!-- Responsive Filter Pills -->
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

            <!-- Consistent 1/2/3-Column Grid (no width jumping when switching filters) -->
            <div class="mt-8 grid grid-cols-1 gap-5 sm:mt-9 sm:grid-cols-2 sm:gap-6 lg:grid-cols-3">
                <article
                    v-for="project in visibleItems"
                    :key="project.id"
                    class="studio-card group flex flex-col overflow-hidden rounded-xl transition-all hover:-translate-y-0.5 hover:border-sky-brand/70"
                >
                    <div class="aspect-16/10 w-full overflow-hidden border-b border-border-soft bg-section-alt">
                        <img
                            :src="project.image"
                            :alt="project.title"
                            loading="lazy"
                            class="h-full w-full object-cover transition-transform duration-300 group-hover:scale-[1.02]"
                        >
                    </div>

                    <div class="flex flex-1 flex-col justify-between p-5">
                        <div>
                            <h3 class="text-base font-bold leading-snug text-ink">
                                {{ project.title }}
                            </h3>
                            <p class="mt-2 text-xs leading-relaxed text-ink-secondary sm:text-[13px]">
                                {{ project.summary }}
                            </p>
                        </div>

                        <div class="mt-4 flex flex-wrap items-center justify-between gap-2 pt-1">
                            <span class="inline-block rounded-md bg-pill px-2.5 py-1 text-xs font-medium text-ink-secondary">
                                {{ project.badge }}
                            </span>
                            <button
                                type="button"
                                class="min-h-8 text-xs font-semibold text-sky-accent transition-colors hover:text-ink"
                                @click="emit('inquire-project', project.title)"
                            >
                                Tanya proyek serupa
                            </button>
                        </div>
                    </div>
                </article>
            </div>
        </div>
    </section>
</template>
