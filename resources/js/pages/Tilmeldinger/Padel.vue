<script setup lang="ts">
import MainLayout from '@/layouts/MainLayout.vue';
import PageHero from '@/components/PageHero.vue';
import ConventusIframe from '@/components/ConventusIframe.vue';
import { Head, Link } from '@inertiajs/vue3';

defineOptions({ layout: MainLayout });

const props = defineProps<{ conventusUrl?: string }>();

// Opened in a new tab: Conventus' card payment refuses to load inside an iframe.
const bookingUrl =
    'https://www.conventus.dk/dataudv/www/online_booking.php?forening=2266&wizard=dlb&dato=single&bookinger_tid=vaelg_fri_tid&fast_tid=false&bookinger_opdel=flad&bookinger_kolonner=ressource;pris#?ressourcer=47734;47735';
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
                <p class="mt-4 leading-relaxed text-bif-muted">
                    Har du spørgsmål er du velkommen til at kontakte Morten på
                    <a href="tel:+4522557785" class="whitespace-nowrap text-bif-accent hover:underline">2255 7785</a>, Kristian
                    <a href="tel:+4522265346" class="whitespace-nowrap text-bif-accent hover:underline">2226 5346</a> eller Pernille
                    <a href="tel:+4551682729" class="whitespace-nowrap text-bif-accent hover:underline">5168 2729</a>. Alternativt send en mail til
                    <a href="mailto:padel@bierstedif.dk" class="text-bif-accent hover:underline">padel@bierstedif.dk</a>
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

            <div class="mt-8 text-center">
                <a
                    :href="bookingUrl"
                    target="_blank"
                    rel="noopener"
                    class="inline-block rounded-lg bg-bif-accent px-12 py-4 text-xl font-semibold text-white shadow-md transition hover:bg-bif-accent-dark"
                >
                    Book bane
                </a>
            </div>
        </div>
    </div>
</template>
