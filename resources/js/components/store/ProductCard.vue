<script setup lang="ts">
import { Link } from '@inertiajs/vue3';
import { Package } from 'lucide-vue-next';
import { Badge } from '@/components/ui/badge';
import { Button } from '@/components/ui/button';
import { useMoney } from '@/composables/useMoney';
import type { ProductCardData } from '@/types/store';

defineProps<{ product: ProductCardData }>();

const { format } = useMoney();

// Placeholder URL scheme until the product page exists.
const productUrl = (slug: string) => `/p/${slug}`;
</script>

<template>
    <article
        class="flex h-full flex-col overflow-hidden rounded-xl border bg-card transition hover:shadow-sm"
    >
        <Link
            :href="productUrl(product.slug)"
            class="flex aspect-square items-center justify-center bg-muted"
            :aria-label="product.name"
        >
            <img
                v-if="product.image_url"
                :src="product.image_url"
                :alt="product.name"
                loading="lazy"
                class="size-full object-cover"
            />
            <Package v-else class="size-10 text-muted-foreground/50" />
        </Link>

        <div class="flex flex-1 flex-col gap-2 p-3">
            <Link
                :href="productUrl(product.slug)"
                class="line-clamp-2 text-sm font-medium hover:text-primary"
            >
                {{ product.name }}
            </Link>

            <div class="mt-auto flex items-center justify-between gap-2">
                <span class="font-semibold">{{ format(product.price) }}</span>
                <Badge v-if="product.in_stock" variant="secondary">
                    In stock
                </Badge>
                <Badge v-else variant="outline">Out of stock</Badge>
            </div>

            <!-- Cart is not built yet; this wires up in the cart step. -->
            <Button size="sm" :disabled="!product.in_stock" class="w-full">
                Add to cart
            </Button>
        </div>
    </article>
</template>