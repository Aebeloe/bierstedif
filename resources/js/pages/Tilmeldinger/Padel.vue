<script setup lang="ts">
import MainLayout from '@/layouts/MainLayout.vue';
import PageHero from '@/components/PageHero.vue';
import ConventusIframe from '@/components/ConventusIframe.vue';
import { Head, Link } from '@inertiajs/vue3';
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
                <h2 class="text-xl font-bold">Velkommen til Padel i Biersted IF</h2>
                <p class="mt-4 leading-relaxed text-bif-muted">
                    Vil du prøve en af de hurtigst voksende sportsgrene i Danmark? Så kom og spil padel i Biersted IF!
                </p>
                <p class="mt-4 leading-relaxed text-bif-muted">
                    Vi har to nye udendørsbaner som står klar til at blive brugt af alle med interesse.
                </p>
                <p class="mt-4 leading-relaxed text-bif-muted">
                    Du har to muligheder til at få adgang til banerne, du kan vælge mellem et medlemskab eller ”pay and play”.
                </p>
                <Link href="/tilmeldinger/padel/vilkaar" class="mt-4 inline-block font-medium text-bif-accent hover:underline">
                    Se vilkår
                </Link>
            </div>

            <ConventusIframe v-if="conventusUrl" :src="conventusUrl" class="mt-8 rounded-xl shadow-md" />

            <div class="mt-8 rounded-xl bg-white p-6 shadow-md md:p-8">
                <h2 class="text-xl font-bold">Pay and play</h2>
                <ul class="mt-4 list-disc space-y-1 pl-5 leading-relaxed text-bif-muted">
                    <li>Kl. 16.00-22.00: 150 kr. pr. time</li>
                    <li>Øvrige tider: 100 kr. pr. time</li>
                </ul>
            </div>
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
