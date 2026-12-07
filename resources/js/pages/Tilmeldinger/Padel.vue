<script setup lang="ts">
import MainLayout from '@/layouts/MainLayout.vue';
import PageHero from '@/components/PageHero.vue';
import ConventusIframe from '@/components/ConventusIframe.vue';
import { Head } from '@inertiajs/vue3';
import { onBeforeUnmount, onMounted, ref } from 'vue';

defineOptions({ layout: MainLayout });

const props = defineProps<{ conventusUrl?: string }>();

const PADELBANE_1 = 47734;
const PADELBANE_2 = 47735;

function bookingUrl(kolonner: string, ressourcer: number[]): string {
    return `https://www.conventus.dk/dataudv/www/online_booking.php?forening=2266&wizard=bl&dato=single&bookinger_tid=vaelg_fri_tid&bookinger_opdel=flad&bookinger_kolonner=${kolonner}#bookinger?ressourcer=${ressourcer.join(';')}`;
}

const courts = [
    { name: 'Padelbane 1', url: bookingUrl('', [PADELBANE_1]) },
    { name: 'Padelbane 2', url: bookingUrl('', [PADELBANE_2]) },
];
const combinedUrl = bookingUrl('ressource', [PADELBANE_1, PADELBANE_2]);

const sandbox = 'allow-scripts allow-same-origin allow-popups allow-forms allow-modals';

// Rendered conditionally rather than hidden with CSS so only the visible iframes load.
const desktopQuery = window.matchMedia('(min-width: 1024px)');
const isDesktop = ref(desktopQuery.matches);
const onBreakpointChange = (e: MediaQueryListEvent) => (isDesktop.value = e.matches);

onMounted(() => desktopQuery.addEventListener('change', onBreakpointChange));
onBeforeUnmount(() => desktopQuery.removeEventListener('change', onBreakpointChange));
</script>

<template>
    <Head title="Padel" />
    <PageHero title="Padel" subtitle="Tilmelding til padel i Biersted IF" />

    <div class="px-4 py-12 md:py-16">
        <div class="mx-auto max-w-3xl">
            <div class="rounded-xl bg-white p-6 shadow-md md:p-8">
                <h2 class="text-xl font-bold">Padel i Biersted IF</h2>
                <p class="mt-4 leading-relaxed text-bif-muted">
                    Spil padel i Biersted IF!
                </p>
                <p class="mt-4 leading-relaxed text-bif-muted">
                    Prisen er 100 kr. pr. time.
                </p>
            </div>

            <ConventusIframe v-if="conventusUrl" :src="conventusUrl" class="mt-8 rounded-xl shadow-md" />
        </div>

        <div class="mx-auto mt-8 max-w-6xl">
            <div v-if="isDesktop" class="grid grid-cols-2 gap-8">
                <div v-for="court in courts" :key="court.name" class="overflow-hidden rounded-xl bg-white shadow-md">
                    <h3 class="px-6 pt-6 text-lg font-bold">{{ court.name }}</h3>
                    <iframe :src="court.url" :title="`Book ${court.name}`" style="height: 800px" class="w-full border-0" :sandbox="sandbox" />
                </div>
            </div>
            <div v-else class="overflow-hidden rounded-xl bg-white shadow-md">
                <iframe :src="combinedUrl" title="Book padelbane" style="height: 800px" class="w-full border-0" :sandbox="sandbox" />
            </div>
        </div>
    </div>
</template>
