<script setup>
import { ref, computed, watch, onMounted, onUnmounted } from 'vue';
import {
    AlertCircle,
    ArrowUpRight,
    Check,
    CheckCircle2,
    Clock,
    Copy,
    MessageCircle,
    Send,
    X,
} from 'lucide-vue-next';

const props = defineProps({
    brand: {
        type: Object,
        required: true,
    },
    services: {
        type: Array,
        required: true,
    },
    preselectedService: {
        type: String,
        default: '',
    },
    preselectedBrief: {
        type: String,
        default: '',
    },
});

const dialogRef = ref(null);
const formRef = ref(null);

const serviceOptions = computed(() => [
    ...props.services.map((s) => ({ id: s.id, label: s.title })),
    { id: 'custom', label: 'Lainnya' },
]);

const form = ref({
    name: '',
    contact: '',
    service: props.services[0]?.title || 'Website & Portofolio',
    deadline: '',
    brief: '',
    website_url: '',
});

const submitting = ref(false);
const submittedData = ref(null);
const serverErrors = ref({});
const statusMessage = ref('');
const statusType = ref('');
const copiedWa = ref(false);

const whatsappBriefUrl = computed(() => {
    const phone = '62895401473163';
    const lines = [
        'Halo Rayaji Studio, saya ingin konsultasi:',
        `- Layanan: ${form.value.service || '-'}`,
    ];
    if (form.value.name) lines.push(`- Nama: ${form.value.name}`);
    if (form.value.deadline) lines.push(`- Target Waktu: ${form.value.deadline}`);
    if (form.value.brief) lines.push(`- Detail: ${form.value.brief}`);
    return `https://wa.me/${phone}?text=${encodeURIComponent(lines.join('\n'))}`;
});

watch(
    () => props.preselectedService,
    (val) => {
        if (val) {
            form.value.service = val;
        }
    }
);

watch(
    () => props.preselectedBrief,
    (val) => {
        if (val) {
            form.value.brief = val;
        }
    }
);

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

const open = () => {
    statusMessage.value = '';
    statusType.value = '';
    serverErrors.value = {};
    submittedData.value = null;
    if (dialogRef.value && !dialogRef.value.open) {
        lockScroll();
        dialogRef.value.showModal();
    }
};

const close = () => {
    dialogRef.value?.close();
    unlockScroll();
};

const resetForNewBrief = () => {
    submittedData.value = null;
    statusMessage.value = '';
    statusType.value = '';
};

const copyPhoneNumber = async () => {
    try {
        await navigator.clipboard.writeText(props.brand.whatsappNumber || '0895401473163');
        copiedWa.value = true;
        setTimeout(() => {
            copiedWa.value = false;
        }, 2000);
    } catch {
        copiedWa.value = false;
    }
};

defineExpose({ open, close });

onUnmounted(() => {
    unlockScroll();
});

const handleBackdropClick = (e) => {
    if (e.target === dialogRef.value) {
        close();
    }
};

const syncFieldAria = (el) => {
    if (!el || !el.matches?.('input, select, textarea')) return;
    if (el.type === 'radio') return;
    const isInvalid = el.matches(':user-invalid') || Boolean(serverErrors.value[el.name]);
    el.setAttribute('aria-invalid', isInvalid ? 'true' : 'false');

    const errorId = el.dataset.error;
    if (!errorId) return;
    const ids = el.dataset.hint ? [el.dataset.hint] : [];
    if (isInvalid) ids.push(errorId);
    if (ids.length) el.setAttribute('aria-describedby', ids.join(' '));
    else el.removeAttribute('aria-describedby');
};

const handleBlur = (e) => syncFieldAria(e.target);

const handleInput = (e) => {
    if (serverErrors.value[e.target.name]) {
        delete serverErrors.value[e.target.name];
    }
    syncFieldAria(e.target);
};

onMounted(() => {
    formRef.value?.querySelectorAll('input:not([type="radio"]), select, textarea').forEach((el) => {
        if (el.name !== 'website_url') {
            el.setAttribute('aria-invalid', 'false');
        }
    });
});

const handleSubmit = async () => {
    statusMessage.value = '';
    statusType.value = '';
    serverErrors.value = {};

    const formEl = formRef.value;
    if (formEl && !formEl.checkValidity()) {
        formEl.querySelectorAll('input:not([type="radio"]), select, textarea').forEach((el) => {
            if (el.name !== 'website_url') {
                el.classList.toggle('user-invalid-fallback', !el.validity.valid);
                syncFieldAria(el);
            }
        });
        formEl.querySelector(':invalid')?.focus();
        statusType.value = 'error';
        statusMessage.value = 'Periksa kembali kolom yang masih kosong atau belum sesuai.';
        return;
    }

    submitting.value = true;
    const snapshot = { ...form.value };

    try {
        const csrfToken = document.querySelector('meta[name="csrf-token"]')?.getAttribute('content') || '';
        const response = await fetch('/consultations', {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
                Accept: 'application/json',
                'X-CSRF-TOKEN': csrfToken,
            },
            body: JSON.stringify(form.value),
        });

        const payload = await response.json();

        if (!response.ok) {
            if (response.status === 422 && payload.errors) {
                serverErrors.value = payload.errors;
                statusType.value = 'error';
                statusMessage.value = 'Ada kolom yang perlu diperbaiki sebelum dikirim.';
                const firstKey = Object.keys(payload.errors)[0];
                const target = formEl?.querySelector(`[name="${firstKey}"]`);
                if (target) {
                    syncFieldAria(target);
                    target.focus();
                }
            } else {
                statusType.value = 'error';
                statusMessage.value = payload.message || 'Gagal mengirim briefing. Silakan lanjutkan lewat WhatsApp.';
            }
            return;
        }

        statusType.value = 'success';
        statusMessage.value = payload.message;
        submittedData.value = {
            name: snapshot.name,
            service: snapshot.service,
            waUrl: whatsappBriefUrl.value,
        };
        form.value = {
            name: '',
            contact: '',
            service: props.services[0]?.title || 'Website & Portofolio',
            deadline: '',
            brief: '',
            website_url: '',
        };
        formEl?.querySelectorAll('.user-invalid-fallback').forEach((el) => el.classList.remove('user-invalid-fallback'));
    } catch {
        statusType.value = 'error';
        statusMessage.value = 'Koneksi terputus. Silakan chat langsung ke WhatsApp 0895-4014-73163.';
    } finally {
        submitting.value = false;
    }
};
</script>

<template>
    <dialog
        ref="dialogRef"
        aria-labelledby="consult-modal-title"
        class="studio-dialog m-auto max-h-[92dvh] w-[min(95vw,840px)] overflow-hidden rounded-2xl border border-border-soft bg-surface p-0 text-ink shadow-[0_24px_60px_rgba(10,20,38,0.34)]"
        @click="handleBackdropClick"
        @close="unlockScroll"
    >
        <div class="grid max-h-[92dvh] grid-cols-1 md:grid-cols-12">
            <!-- Left Solid Brand Panel with Elegant Monogram Watermark -->
            <aside class="relative flex flex-col justify-between overflow-hidden bg-[#0E1C36] p-5 text-white sm:p-6 md:col-span-5 md:p-7">
                <!-- Elegant Rayaji Studio Logo Watermark filling the dark negative space -->
                <img
                    :src="brand.logos.cleanLight"
                    alt=""
                    aria-hidden="true"
                    class="pointer-events-none absolute top-[52%] -right-8 hidden h-64 w-64 -translate-y-1/2 object-contain opacity-[0.11] select-none md:block"
                >

                <div class="relative">
                    <!-- Brand Lockup + Mobile Close -->
                    <div class="flex items-center justify-between gap-3">
                        <div class="flex items-center gap-2.5">
                            <img
                                :src="brand.logos.cleanLight"
                                alt="Logo Rayaji Studio"
                                class="h-8 w-8 object-contain"
                            >
                            <span class="flex flex-col leading-none">
                                <span class="text-sm font-extrabold tracking-[0.06em] text-white">
                                    {{ brand.wordmarkPrimary }}
                                </span>
                                <span class="mt-0.5 text-[0.58rem] font-semibold tracking-[0.26em] text-[#73C2E1]">
                                    {{ brand.wordmarkSecondary }}
                                </span>
                            </span>
                        </div>

                        <button
                            type="button"
                            aria-label="Tutup jendela konsultasi"
                            class="inline-flex h-10 w-10 items-center justify-center rounded-lg bg-white/10 text-white transition-colors hover:bg-white/20 md:hidden"
                            @click="close"
                        >
                            <X class="h-5 w-5" aria-hidden="true" />
                        </button>
                    </div>

                    <h2 id="consult-modal-title" class="mt-4 text-lg font-extrabold leading-snug tracking-tight text-white sm:text-xl md:mt-7 md:text-[1.45rem]">
                        Konsultasi Proyek
                    </h2>
                    <p class="mt-2 hidden text-sm leading-relaxed text-slate-300 md:block">
                        Ceritakan kebutuhan website, tugas kuliah TI, AI Bot, atau instalasi CCTV &amp; jaringan Anda.
                    </p>
                </div>

                <!-- Direct WhatsApp Card + Operational Hours -->
                <div class="relative mt-4 space-y-3 md:mt-6">
                    <div class="rounded-xl border border-white/12 bg-[#142647] p-4">
                        <div class="flex items-center justify-between gap-2">
                            <div class="flex items-center gap-2.5">
                                <span class="flex h-9 w-9 shrink-0 items-center justify-center rounded-lg bg-wa-green/18 text-wa-green">
                                    <MessageCircle class="h-4.5 w-4.5" aria-hidden="true" />
                                </span>
                                <div>
                                    <p class="text-[11px] font-medium text-slate-400">WhatsApp Langsung</p>
                                    <p class="font-mono text-sm font-bold text-white">
                                        {{ brand.ctaDisplay }}
                                    </p>
                                </div>
                            </div>

                            <button
                                type="button"
                                :aria-label="copiedWa ? 'Nomor disalin' : 'Salin nomor WhatsApp'"
                                class="inline-flex h-8 items-center gap-1 rounded-md border border-white/15 bg-white/5 px-2.5 text-[11px] font-medium text-slate-200 transition-colors hover:bg-white/12 hover:text-white"
                                @click="copyPhoneNumber"
                            >
                                <Check v-if="copiedWa" class="h-3.5 w-3.5 text-wa-green" aria-hidden="true" />
                                <Copy v-else class="h-3.5 w-3.5 text-slate-300" aria-hidden="true" />
                                <span>{{ copiedWa ? 'Disalin' : 'Salin' }}</span>
                            </button>
                        </div>

                        <a
                            :href="whatsappBriefUrl"
                            target="_blank"
                            rel="noopener noreferrer"
                            class="mt-3.5 inline-flex min-h-10 w-full items-center justify-center gap-1.5 rounded-lg bg-wa-green px-4 py-2 text-xs font-bold text-[#052412] transition-colors hover:bg-[#34D86E]"
                        >
                            <span>Chat di WhatsApp</span>
                            <ArrowUpRight class="h-4 w-4" aria-hidden="true" />
                        </a>
                    </div>

                    <div class="hidden items-center gap-2 px-1 text-xs text-slate-400 md:flex">
                        <Clock class="h-3.5 w-3.5 shrink-0 text-[#73C2E1]" aria-hidden="true" />
                        <span>Aktif setiap hari, 08.00 – 22.00 WIB</span>
                    </div>
                </div>
            </aside>

            <!-- Right Briefing Form Panel -->
            <div class="flex max-h-[calc(92dvh-210px)] flex-col bg-surface md:col-span-7 md:max-h-[92dvh]">
                <!-- Desktop Right Header -->
                <div class="hidden items-center justify-between border-b border-border-soft bg-section-alt/60 px-7 py-4 md:flex">
                    <div>
                        <p class="text-sm font-bold text-ink">Formulir Briefing</p>
                        <p class="text-xs text-ink-muted">Isi detail singkat untuk estimasi biaya &amp; waktu</p>
                    </div>
                    <button
                        type="button"
                        aria-label="Tutup jendela konsultasi"
                        class="inline-flex h-9 w-9 items-center justify-center rounded-lg border border-border-soft bg-surface text-ink-secondary transition-colors hover:border-sky-brand/60 hover:text-ink"
                        @click="close"
                    >
                        <X class="h-4.5 w-4.5" aria-hidden="true" />
                    </button>
                </div>

                <!-- Scrollable Body -->
                <div class="flex-1 overflow-y-auto overscroll-contain p-5 sm:p-6 md:px-7 md:py-5">
                    <!-- Success State -->
                    <div
                        v-if="submittedData"
                        role="status"
                        aria-live="polite"
                        class="py-8 text-center"
                    >
                        <div class="mx-auto flex h-12 w-12 items-center justify-center rounded-xl bg-wa-green/15 text-wa-green">
                            <CheckCircle2 class="h-7 w-7" aria-hidden="true" />
                        </div>
                        <h3 class="mt-4 text-lg font-bold text-ink">
                            Briefing terkirim
                        </h3>
                        <p class="mx-auto mt-1.5 max-w-sm text-sm leading-relaxed text-ink-secondary">
                            Terima kasih, {{ submittedData.name }}. Briefing untuk {{ submittedData.service }} sudah kami terima dan akan segera kami hubungi.
                        </p>

                        <div class="mt-6 flex flex-col gap-2.5 sm:flex-row sm:justify-center">
                            <a
                                :href="submittedData.waUrl"
                                target="_blank"
                                rel="noopener noreferrer"
                                class="inline-flex min-h-11 items-center justify-center gap-1.5 rounded-lg bg-btn-primary px-5 py-2 text-sm font-semibold text-btn-primary-text transition-colors hover:bg-btn-primary-hover"
                            >
                                <span>Lanjut di WhatsApp</span>
                                <ArrowUpRight class="h-4 w-4" aria-hidden="true" />
                            </a>
                            <button
                                type="button"
                                class="inline-flex min-h-11 items-center justify-center rounded-lg border border-border-soft bg-page px-4 py-2 text-sm font-semibold text-ink-secondary hover:text-ink"
                                @click="resetForNewBrief"
                            >
                                Kirim lagi
                            </button>
                        </div>
                    </div>

                    <!-- Form -->
                    <form
                        v-else
                        ref="formRef"
                        action="/consultations"
                        method="POST"
                        novalidate
                        class="space-y-4"
                        @submit.prevent="handleSubmit"
                    >
                        <div class="sr-only-input" aria-hidden="true">
                            <label for="modal-website-url">Jangan isi kolom ini</label>
                            <input id="modal-website-url" v-model="form.website_url" type="text" name="website_url" tabindex="-1" autocomplete="off">
                        </div>

                        <!-- Zero-Glitch Service Selector Chips -->
                        <fieldset>
                            <legend class="mb-2 block text-xs font-semibold text-ink-secondary">
                                Pilih layanan <span class="text-sky-accent" aria-hidden="true">*</span>
                            </legend>
                            <div class="flex flex-wrap gap-2">
                                <label
                                    v-for="opt in serviceOptions"
                                    :key="opt.id"
                                    :class="[
                                        'inline-flex min-h-9 cursor-pointer items-center rounded-lg border px-3 py-1.5 text-xs font-semibold transition-colors select-none has-[>input:focus-visible]:outline-2 has-[>input:focus-visible]:outline-offset-2 has-[>input:focus-visible]:outline-sky-accent',
                                        form.service === opt.label
                                            ? 'border-btn-primary bg-btn-primary text-btn-primary-text shadow-xs'
                                            : 'border-border-soft bg-page text-ink-secondary hover:border-sky-brand/70 hover:text-ink',
                                    ]"
                                >
                                    <input
                                        v-model="form.service"
                                        type="radio"
                                        name="service"
                                        :value="opt.label"
                                        class="sr-only-input"
                                        required
                                    >
                                    <span>{{ opt.label }}</span>
                                </label>
                            </div>
                        </fieldset>

                        <div class="grid gap-3.5 sm:grid-cols-2">
                            <div>
                                <label for="modal-name" class="mb-1.5 block text-xs font-semibold text-ink">
                                    Nama <span class="text-sky-accent" aria-hidden="true">*</span>
                                </label>
                                <input
                                    id="modal-name"
                                    v-model.trim="form.name"
                                    type="text"
                                    name="name"
                                    required
                                    minlength="2"
                                    maxlength="120"
                                    autocomplete="name"
                                    placeholder="Nama lengkap"
                                    data-error="modal-error-name"
                                    class="form-control"
                                    @blur="handleBlur"
                                    @input="handleInput"
                                >
                                <div id="modal-error-name" class="field-error">
                                    <AlertCircle class="h-3.5 w-3.5 shrink-0" aria-hidden="true" />
                                    <span>{{ serverErrors.name?.[0] || 'Isi nama minimal 2 karakter.' }}</span>
                                </div>
                            </div>

                            <div>
                                <label for="modal-contact" class="mb-1.5 block text-xs font-semibold text-ink">
                                    WhatsApp / Email <span class="text-sky-accent" aria-hidden="true">*</span>
                                </label>
                                <input
                                    id="modal-contact"
                                    v-model.trim="form.contact"
                                    type="text"
                                    name="contact"
                                    required
                                    minlength="4"
                                    maxlength="120"
                                    autocomplete="tel"
                                    autocorrect="off"
                                    autocapitalize="none"
                                    spellcheck="false"
                                    placeholder="08xx-xxxx-xxxx"
                                    data-error="modal-error-contact"
                                    class="form-control"
                                    @blur="handleBlur"
                                    @input="handleInput"
                                >
                                <div id="modal-error-contact" class="field-error">
                                    <AlertCircle class="h-3.5 w-3.5 shrink-0" aria-hidden="true" />
                                    <span>{{ serverErrors.contact?.[0] || 'Masukkan kontak aktif.' }}</span>
                                </div>
                            </div>
                        </div>

                        <div>
                            <label for="modal-deadline" class="mb-1.5 block text-xs font-semibold text-ink">
                                Target waktu <span class="font-normal text-ink-muted">(opsional)</span>
                            </label>
                            <input
                                id="modal-deadline"
                                v-model.trim="form.deadline"
                                type="text"
                                name="deadline"
                                maxlength="80"
                                placeholder="Contoh: 3 hari lagi atau fleksibel"
                                class="form-control"
                            >
                        </div>

                        <div>
                            <label for="modal-brief" class="mb-1.5 block text-xs font-semibold text-ink">
                                Detail kebutuhan <span class="text-sky-accent" aria-hidden="true">*</span>
                            </label>
                            <textarea
                                id="modal-brief"
                                v-model.trim="form.brief"
                                name="brief"
                                rows="3"
                                required
                                minlength="10"
                                maxlength="2000"
                                placeholder="Jelaskan singkat fitur, tugas, bahasa pemrograman, atau lokasi pemasangan..."
                                data-error="modal-error-brief"
                                class="form-control resize-y"
                                @blur="handleBlur"
                                @input="handleInput"
                            ></textarea>
                            <div id="modal-error-brief" class="field-error">
                                <AlertCircle class="h-3.5 w-3.5 shrink-0" aria-hidden="true" />
                                <span>{{ serverErrors.brief?.[0] || 'Tulis detail minimal 10 karakter.' }}</span>
                            </div>
                        </div>

                        <div role="status" aria-live="polite">
                            <div
                                v-if="statusMessage && statusType === 'error'"
                                class="flex items-start gap-2 rounded-lg border border-red-500/35 bg-red-500/10 p-3 text-xs font-medium text-ink"
                            >
                                <AlertCircle class="mt-0.5 h-4 w-4 shrink-0 text-red-500" aria-hidden="true" />
                                <span>{{ statusMessage }}</span>
                            </div>
                        </div>

                        <div class="flex flex-col-reverse gap-2.5 border-t border-border-soft pt-4 sm:flex-row sm:items-center sm:justify-end sm:gap-3">
                            <button
                                type="button"
                                class="inline-flex min-h-11 items-center justify-center rounded-lg border border-border-soft bg-page px-4 py-2 text-sm font-semibold text-ink-secondary transition-colors hover:text-ink"
                                @click="close"
                            >
                                Batal
                            </button>
                            <button
                                type="submit"
                                :disabled="submitting"
                                class="inline-flex min-h-11 items-center justify-center gap-2 rounded-lg bg-btn-primary px-6 py-2 text-sm font-semibold text-btn-primary-text shadow-xs transition-colors hover:bg-btn-primary-hover disabled:cursor-not-allowed disabled:opacity-65"
                            >
                                <Send class="h-4 w-4" aria-hidden="true" />
                                <span>{{ submitting ? 'Mengirim...' : 'Kirim Briefing' }}</span>
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </dialog>
</template>
