<script setup>
defineProps({
    services: {
        type: Array,
        required: true,
    },
});

const emit = defineEmits(['select-service']);
</script>

<template>
    <section id="layanan" class="bg-page py-14 sm:py-16 md:py-22">
        <div class="mx-auto max-w-6xl px-4 sm:px-6 lg:px-8">
            <div class="text-center">
                <p class="text-xs font-semibold tracking-[0.16em] text-ink-muted uppercase">
                    Layanan Utama
                </p>
                <h2 class="mt-2 text-2xl font-extrabold tracking-tight text-ink sm:text-3xl">
                    Solusi yang Kami Sediakan
                </h2>
            </div>

            <div class="mt-8 grid grid-cols-1 gap-4 sm:mt-10 sm:grid-cols-2 sm:gap-5 lg:grid-cols-4">
                <button
                    v-for="service in services"
                    :key="service.id"
                    type="button"
                    class="studio-card group flex flex-col items-center rounded-xl px-5 py-7 text-center transition-all hover:-translate-y-0.5 hover:border-sky-brand/80 sm:px-6 sm:py-8"
                    @click="emit('select-service', service.title)"
                >
                    <!-- Adaptive dual-tone icons synced to current theme via CSS variables -->
                    <div class="flex h-12 w-12 items-center justify-center text-ink">
                        <!-- Website & Portofolio -->
                        <svg v-if="service.icon === 'web'" class="h-11 w-11" viewBox="0 0 48 48" fill="none" aria-hidden="true">
                            <rect x="6" y="10" width="36" height="28" rx="4" fill="var(--c-icon-fill)" stroke="currentColor" stroke-width="2" />
                            <path d="M6 17H42" stroke="currentColor" stroke-width="2" />
                            <circle cx="11" cy="13.5" r="1.2" fill="var(--c-sky-brand)" />
                            <circle cx="15" cy="13.5" r="1.2" fill="var(--c-sky-brand)" />
                            <path d="M20 24L16.5 27.5L20 31" stroke="var(--c-sky-accent)" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round" />
                            <path d="M28 24L31.5 27.5L28 31" stroke="var(--c-sky-accent)" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round" />
                            <path d="M25.5 23L22.5 32" stroke="currentColor" stroke-width="2" stroke-linecap="round" />
                        </svg>

                        <!-- AI Bot & Otomasi -->
                        <svg v-else-if="service.icon === 'bot'" class="h-11 w-11" viewBox="0 0 48 48" fill="none" aria-hidden="true">
                            <path d="M24 10V15" stroke="currentColor" stroke-width="2" stroke-linecap="round" />
                            <circle cx="24" cy="8.5" r="2.2" fill="var(--c-sky-brand)" stroke="currentColor" stroke-width="1.8" />
                            <rect x="11" y="15" width="26" height="20" rx="6" fill="var(--c-icon-fill)" stroke="currentColor" stroke-width="2" />
                            <circle cx="19" cy="24" r="2.3" fill="var(--c-sky-accent)" />
                            <circle cx="29" cy="24" r="2.3" fill="var(--c-sky-accent)" />
                            <path d="M19.5 30C21 31.3 27 31.3 28.5 30" stroke="currentColor" stroke-width="2" stroke-linecap="round" />
                            <rect x="7" y="21" width="4" height="8" rx="2" fill="var(--c-sky-brand)" stroke="currentColor" stroke-width="1.8" />
                            <rect x="37" y="21" width="4" height="8" rx="2" fill="var(--c-sky-brand)" stroke="currentColor" stroke-width="1.8" />
                            <path d="M17 39H31" stroke="currentColor" stroke-width="2" stroke-linecap="round" />
                        </svg>

                        <!-- Tugas Kuliah & Proyek TI -->
                        <svg v-else-if="service.icon === 'academic'" class="h-11 w-11" viewBox="0 0 48 48" fill="none" aria-hidden="true">
                            <path d="M24 11L6 19.5L24 28L42 19.5L24 11Z" fill="var(--c-sky-brand)" fill-opacity="0.32" stroke="currentColor" stroke-width="2" stroke-linejoin="round" />
                            <path d="M13 23V32.5C13 34.8 18 37.5 24 37.5C30 37.5 35 34.8 35 32.5V23" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" />
                            <path d="M39 21V31" stroke="var(--c-sky-accent)" stroke-width="2.2" stroke-linecap="round" />
                            <circle cx="39" cy="33" r="2" fill="var(--c-sky-accent)" />
                        </svg>

                        <!-- CCTV & Jaringan AP -->
                        <svg v-else class="h-11 w-11" viewBox="0 0 48 48" fill="none" aria-hidden="true">
                            <path d="M10 17L27 12L31 20L15 25L10 17Z" fill="var(--c-icon-fill)" stroke="currentColor" stroke-width="2" stroke-linejoin="round" />
                            <path d="M28.5 16L34 14.5L36 19.5L30.5 21" stroke="currentColor" stroke-width="2" stroke-linejoin="round" />
                            <path d="M17 24.5V31H10" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" />
                            <rect x="23" y="31" width="17" height="7" rx="2.5" fill="var(--c-icon-fill)" stroke="currentColor" stroke-width="2" />
                            <path d="M35 31V25" stroke="currentColor" stroke-width="2" stroke-linecap="round" />
                            <path d="M31.5 25.5C33.4 23.8 36.6 23.8 38.5 25.5" stroke="var(--c-sky-accent)" stroke-width="2" stroke-linecap="round" />
                            <path d="M29.5 22.8C32.5 20.2 37.5 20.2 40.5 22.8" stroke="var(--c-sky-brand)" stroke-width="1.8" stroke-linecap="round" />
                            <circle cx="27" cy="34.5" r="1.2" fill="var(--c-sky-accent)" />
                        </svg>
                    </div>

                    <h3 class="mt-4 text-base font-bold text-ink transition-colors group-hover:text-sky-accent">
                        {{ service.title }}
                    </h3>

                    <div class="mt-2 space-y-0.5 text-sm leading-relaxed text-ink-secondary">
                        <p v-for="line in service.lines" :key="line">
                            {{ line }}
                        </p>
                    </div>
                </button>
            </div>
        </div>
    </section>
</template>
