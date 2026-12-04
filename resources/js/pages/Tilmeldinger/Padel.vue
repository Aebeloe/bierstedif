<script setup lang="ts">
import MainLayout from '@/layouts/MainLayout.vue';
import PageHero from '@/components/PageHero.vue';
import ConventusIframe from '@/components/ConventusIframe.vue';
import { Head } from '@inertiajs/vue3';
import { ExternalLink } from 'lucide-vue-next';

defineOptions({ layout: MainLayout });

const props = defineProps<{ conventusUrl?: string }>();

// The #bookinger?varighed=60 hash limits the list to 1-hour slots; Conventus has no setting for it.
const bookingUrl = 'https://www.conventus.dk/dataudv/www/online_booking.php?forening=2266&wizard=bl&dato=single&bookinger_tid=vaelg_fri_tid&bookinger_opdel=flad&bookinger_kolonner=ressource#bookinger?varighed=60';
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
                <div class="mt-6">
                    <a :href="bookingUrl" target="_blank" rel="noopener" class="inline-flex items-center justify-center gap-2 rounded-lg bg-bif-accent px-5 py-2.5 font-medium text-white transition hover:bg-bif-accent-dark">
                        Book bane <ExternalLink class="h-4 w-4" />
                    </a>
                </div>
            </div>

            <ConventusIframe v-if="conventusUrl" :src="conventusUrl" class="mt-8 rounded-xl shadow-md" />
        </div>
    </div>
</template>
