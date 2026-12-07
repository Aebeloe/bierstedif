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

const medlemskabVilkaar = [
    'Du kan have én aktiv booking ad gangen, og du kan booke banen lige så tit uden at skulle betale hver gang.',
    'Alle spillere på banen skal have medlemskab, ellers opkræves der en udregnet andel for dem, som ikke er medlem.',
    'Du kan booke 60 eller 120 minutter.',
    'Der kan bookes baner op til 14 dage frem i tiden.',
    'Du får tilsendt en kode, som giver adgang til området. Du får en ny, hver gang du booker.',
    'Koden giver også adgang til omklædning og toilet.',
];

const medlemskabPriser = [
    'Helårsabonnement: 998 kr.',
    'Forår-/sommerabonnement (marts-august): 698 kr.',
    'UNG (til og med 18 år) helårsabonnement: 668 kr.',
    'UNG (til og med 18 år) forår-/sommerabonnement: 499 kr.',
];

const payAndPlayVilkaar = [
    'Du booker en bane og betaler med det samme.',
    'Du får tilsendt en kode, som giver adgang til området.',
    'Du kan booke 60 eller 120 minutter.',
    'Der kan bookes baner op til 21 dage frem i tiden.',
    'Koden giver også adgang til omklædning og toilet.',
];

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
            </div>

            <div class="mt-8 rounded-xl bg-white p-6 shadow-md md:p-8">
                <h2 class="text-xl font-bold">Medlemskaber</h2>
                <p class="mt-4 leading-relaxed text-bif-muted">
                    For dig som vil spille ofte og være en del af de events, som løber hen over året.
                </p>
                <h3 class="mt-6 font-bold">Vilkår</h3>
                <ul class="mt-2 list-disc space-y-1 pl-5 leading-relaxed text-bif-muted">
                    <li v-for="item in medlemskabVilkaar" :key="item">{{ item }}</li>
                </ul>
                <h3 class="mt-6 font-bold">Priser</h3>
                <ul class="mt-2 list-disc space-y-1 pl-5 leading-relaxed text-bif-muted">
                    <li v-for="item in medlemskabPriser" :key="item">{{ item }}</li>
                </ul>
            </div>

            <div class="mt-8 rounded-xl bg-white p-6 shadow-md md:p-8">
                <h2 class="text-xl font-bold">Pay and play</h2>
                <p class="mt-4 leading-relaxed text-bif-muted">
                    For dig som vil være fleksibel, eller som har lyst til at prøve spillet.
                </p>
                <h3 class="mt-6 font-bold">Vilkår</h3>
                <ul class="mt-2 list-disc space-y-1 pl-5 leading-relaxed text-bif-muted">
                    <li v-for="item in payAndPlayVilkaar" :key="item">{{ item }}</li>
                </ul>
                <h3 class="mt-6 font-bold">Priser</h3>
                <ul class="mt-2 list-disc space-y-1 pl-5 leading-relaxed text-bif-muted">
                    <li>100 kr. pr. time</li>
                </ul>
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
