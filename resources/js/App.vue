<script setup>
import { ref, computed } from 'vue';
import { Phone, MessageCircle, Send } from 'lucide-vue-next';
import { useTheme } from './composables/useTheme';
import Navbar from './components/Navbar.vue';
import HeroWorkspace from './components/HeroWorkspace.vue';
import ServicesSection from './components/ServicesSection.vue';
import PortfolioSection from './components/PortfolioSection.vue';
import PortfolioDetailPage from './components/PortfolioDetailPage.vue';
import TestimonialsSection from './components/TestimonialsSection.vue';
import WorkflowSection from './components/WorkflowSection.vue';
import ConsultationModal from './components/ConsultationModal.vue';

const props = defineProps({
    profile: {
        type: Object,
        required: true,
    },
});

const { resolvedTheme, toggleTheme } = useTheme();

const consultModalRef = ref(null);
const selectedService = ref('');
const selectedBrief = ref('');

const activeProject = computed(() => props.profile.activeProject || null);

const otherProjects = computed(() => {
    if (!activeProject.value) return [];
    return (props.profile.portfolio || []).filter((item) => item.id !== activeProject.value.id);
});

const openConsult = (service = '', brief = '') => {
    selectedService.value = service;
    selectedBrief.value = brief;
    consultModalRef.value?.open();
};

const handleSelectService = (serviceTitle) => {
    openConsult(serviceTitle, '');
};

const handleInquireProject = (projectTitle) => {
    openConsult('', `Halo Rayaji Studio, saya tertarik membuat proyek serupa "${projectTitle}". Boleh diskusi estimasi dan detailnya?`);
};
</script>

<template>
    <div class="min-h-screen bg-page text-ink">
        <Navbar
            :brand="profile.brand"
            :resolved-theme="resolvedTheme"
            @open-consult="openConsult()"
            @toggle-theme="toggleTheme"
        />

        <main id="main-content">
            <PortfolioDetailPage
                v-if="activeProject"
                :project="activeProject"
                :other-projects="otherProjects"
                @inquire-project="handleInquireProject"
            />

            <template v-else>
                <HeroWorkspace
                    :brand="profile.brand"
                    @open-consult="openConsult()"
                />

                <ServicesSection
                    :services="profile.services"
                    @select-service="handleSelectService"
                />

                <PortfolioSection
                    :items="profile.portfolio"
                    @inquire-project="handleInquireProject"
                />

                <TestimonialsSection :testimonials="profile.testimonials" />

                <WorkflowSection :workflow="profile.workflow" />
            </template>
        </main>

        <!-- Deep Midnight Navy Footer -->
        <footer class="border-t border-white/10 bg-footer-bg text-slate-300">
            <div class="mx-auto max-w-6xl px-4 py-10 sm:px-6 sm:py-12 lg:px-8">
                <div class="flex flex-col items-start justify-between gap-7 md:flex-row md:items-center md:gap-8">
                    <!-- Left: White + Sky Logo + Tagline -->
                    <div class="max-w-xs">
                        <a href="/" class="flex items-center gap-2.5 text-white">
                            <img
                                :src="profile.brand.logos.cleanLight"
                                alt="Logo Rayaji Studio"
                                class="h-9 w-9 object-contain"
                            >
                            <span class="flex flex-col leading-none">
                                <span class="text-base font-extrabold tracking-[0.06em] text-white">
                                    {{ profile.brand.wordmarkPrimary }}
                                </span>
                                <span class="mt-0.5 text-[0.65rem] font-semibold tracking-[0.26em] text-[#73C2E1]">
                                    {{ profile.brand.wordmarkSecondary }}
                                </span>
                            </span>
                        </a>
                        <p class="mt-3 text-xs leading-relaxed text-slate-400">
                            {{ profile.brand.footerTagline }}
                        </p>
                    </div>

                    <!-- Center: Footer Navigation -->
                    <nav aria-label="Navigasi footer" class="flex flex-wrap items-center gap-x-6 gap-y-2 text-sm text-slate-300">
                        <a href="/#layanan" class="py-1 transition-colors hover:text-white">Layanan</a>
                        <a href="/#portofolio" class="py-1 transition-colors hover:text-white">Portofolio</a>
                        <a href="/#testimoni" class="py-1 transition-colors hover:text-white">Testimoni</a>
                        <a href="/#alur" class="py-1 transition-colors hover:text-white">Alur Kerja</a>
                    </nav>

                    <!-- Right: Hubungi Kami Pill Button -->
                    <div class="w-full sm:w-auto">
                        <button
                            type="button"
                            class="inline-flex min-h-12 w-full items-center justify-center gap-3 rounded-lg border border-white/15 bg-white/8 px-4 py-2 text-sm font-medium text-white transition-colors hover:border-[#73C2E1]/50 hover:bg-white/14 sm:min-h-11 sm:w-auto"
                            @click="openConsult()"
                        >
                            <Phone class="h-4 w-4 text-[#73C2E1]" aria-hidden="true" />
                            <span>Hubungi Kami</span>
                            <span class="flex items-center gap-1.5 pl-1">
                                <span class="flex h-6 w-6 items-center justify-center rounded-full bg-white/15">
                                    <MessageCircle class="h-3.5 w-3.5 text-white" aria-hidden="true" />
                                </span>
                                <span class="flex h-6 w-6 items-center justify-center rounded-full bg-white/15">
                                    <Send class="h-3.5 w-3.5 text-white" aria-hidden="true" />
                                </span>
                            </span>
                        </button>
                    </div>
                </div>

                <div class="mt-8 border-t border-white/10 pt-6 text-center text-xs text-slate-400 sm:mt-10">
                    {{ profile.brand.copyright }}
                </div>
            </div>
        </footer>

        <ConsultationModal
            ref="consultModalRef"
            :brand="profile.brand"
            :services="profile.services"
            :preselected-service="selectedService"
            :preselected-brief="selectedBrief"
        />
    </div>
</template>
