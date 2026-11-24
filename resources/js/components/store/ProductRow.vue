<script setup lang="ts">
import { Link } from '@inertiajs/vue3';
import { ArrowRight } from 'lucide-vue-next';
import ProductCard from '@/components/store/ProductCard.vue';
import type { ProductCardData } from '@/types/store';

defineProps<{
    title: string;
    href?: string | null;
    products: ProductCardData[];
}>();
</script>

<template>
    <section class="mx-auto max-w-7xl px-4 py-6">
        <div class="mb-4 flex items-center justify-between gap-4">
            <h2 class="text-xl font-semibold">{{ title }}</h2>
            <Link
                v-if="href"
                :href="href"
                class="flex items-center gap-1 text-sm text-muted-foreground hover:text-foreground"
            >
                Show all
                <ArrowRight class="size-4 rtl:rotate-180" />
            </Link>
        </div>

        <div class="flex snap-x gap-4 overflow-x-auto pb-2">
            <div
                v-for="product in products"
                :key="product.id"
                class="w-48 shrink-0 snap-start sm:w-56"
            >
                <ProductCard :product="product" />
            </div>
        </div>
    </section>
</template>