<script setup lang="ts">
import MainLayout from '@/layouts/MainLayout.vue';
import PageHero from '@/components/PageHero.vue';
import { Head, Link } from '@inertiajs/vue3';

defineOptions({ layout: MainLayout });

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
</script>

<template>
    <Head title="Padel - Vilkår" />
    <PageHero title="Vilkår for padel" subtitle="Medlemskaber og pay and play i Biersted IF" />

    <div class="px-4 py-12 md:py-16">
        <div class="mx-auto max-w-3xl">
            <div class="rounded-xl bg-white p-6 shadow-md md:p-8">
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
            </div>

            <Link href="/tilmeldinger/padel" class="mt-8 inline-block font-medium text-bif-accent hover:underline">
                ← Tilbage til Padel
            </Link>
        </div>
    </div>
</template>
